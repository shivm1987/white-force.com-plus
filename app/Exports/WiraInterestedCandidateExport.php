<?php

namespace App\Exports;

use App\Models\WiraCallHistory;
use App\Models\User;
use App\Models\Position;
use App\Models\Pipeline;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class WiraInterestedCandidateExport implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize
{
    protected $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function headings(): array
    {
        return [
            'S.No.',
            'Call Date',
            'Candidate Name',
            'Position Name',
            'Client Name',
            'Position Location',
            'Recruiter Name',
            'Manager Name',
            'AI Evaluation Score',
            'Interest Level',
            'Duration',
            'Pipeline Status',
            'Recruiter Feedback',
            'Remark Date & Time',
        ];
    }

    public function collection()
    {
        $request = $this->request;

        $query = WiraCallHistory::with([
            'user.parent',
            'user.realparent',
            'candidate',
            'callingSheet.position.findClientGet',
            'position.findClientGet'
        ]);

        // Own software category + user hierarchy, same as the WIRA report
        \App\Services\WiraReportScope::apply($query);

        // Parent and Child Filter
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        } elseif ($request->filled('parent_id')) {
            $parentObj = User::find($request->parent_id);
            if ($parentObj) {
                $parentChildIds = $parentObj->descendantIds();
                array_unshift($parentChildIds, (int) $parentObj->id);
                $query->whereIn('user_id', $parentChildIds);
            }
        }

        if ($request->filled('position_id')) {
            $query->where(function ($q) use ($request) {
                $q->where('position_id', $request->position_id)
                    ->orWhereHas('callingSheet', function ($sq) use ($request) {
                        $sq->where('position_id', $request->position_id);
                    });
            });
        }

        if ($request->filled('client_id')) {
            $clientPosIds = Position::where('client_id', $request->client_id)->pluck('id')->toArray();
            $query->where(function ($q) use ($clientPosIds) {
                $q->whereIn('position_id', $clientPosIds)
                    ->orWhereHas('callingSheet', function ($sq) use ($clientPosIds) {
                        $sq->whereIn('position_id', $clientPosIds);
                    });
            });
        }

        // Date-wise filtering
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [$request->start_date . ' 00:00:00', $request->end_date . ' 23:59:59']);
        } elseif ($request->filled('start_date')) {
            $query->where('created_at', '>=', $request->start_date . ' 00:00:00');
        } elseif ($request->filled('end_date')) {
            $query->where('created_at', '<=', $request->end_date . ' 23:59:59');
        }

        // Core business logic: Only Interested Candidates
        $onroleCats = function_exists('ONROLE_CATEGORY') ? ONROLE_CATEGORY() : ['onrole', 'franchise-onrole', 'onrole-franchise'];

        $query->where('status', 'completed')
              ->where('duration', '>=', 20)
              ->whereNotIn('hangup_cause', ['no_response', 'no_answer', 'candidate_busy', 'busy', 'candidate_not_interested', 'language_barrier']);

        $query->where(function ($q) {
            $q->whereNull('job_interest')
              ->orWhereNotIn('job_interest', ['LOW', 'Low', 'NOT_INTERESTED']);
        })->where(function ($q) {
            $q->whereNull('interest')
              ->orWhereNotIn('interest', ['LOW', 'Low', 'NOT_INTERESTED']);
        });

        // If specific sub-interest requested (HIGH or MED)
        $interestFilter = strtoupper(trim($request->interest ?: $request->job_interest ?: 'INTERESTED'));
        if (in_array($interestFilter, ['HIGH', 'HI', 'H'])) {
            $query->where(function ($q) {
                $q->whereIn('job_interest', ['HIGH', 'High', 'HI', 'H'])
                  ->orWhere(function ($sq) {
                      $sq->whereNull('job_interest')
                         ->whereIn('interest', ['HIGH', 'High', 'HI', 'H']);
                  });
            });
        } elseif (in_array($interestFilter, ['MED', 'MEDIUM', 'M'])) {
            $query->where(function ($q) {
                $q->whereIn('job_interest', ['MED', 'MEDIUM', 'Med', 'Medium'])
                  ->orWhere(function ($sq) {
                      $sq->whereNull('job_interest')
                         ->whereIn('interest', ['MED', 'MEDIUM', 'Med', 'Medium']);
                  });
            });
        } else {
            // All positive interested
            $query->where(function ($q) {
                $q->whereIn('job_interest', ['HIGH', 'MED', 'MEDIUM', 'High', 'Medium', 'Med'])
                  ->orWhere(function ($sq) {
                      $sq->whereNull('job_interest')
                         ->whereIn('interest', ['HIGH', 'MED', 'MEDIUM', 'High', 'Medium', 'Med']);
                  });
            });
        }

        // Category scoring rule: Onrole must have score >= 50%
        $query->where(function ($q) use ($onroleCats) {
            $q->where(function ($sq) use ($onroleCats) {
                $sq->whereIn('software_category', $onroleCats)
                   ->whereNotNull('score')
                   ->where('score', '>=', 50);
            })->orWhere(function ($sq) use ($onroleCats) {
                $sq->whereNotIn('software_category', $onroleCats)
                   ->orWhereNull('software_category');
            });
        });

        if ($request->filled('score_min')) {
            $query->where('score', '>=', (int) $request->score_min);
        }

        // Pipeline stage filter if selected
        if ($request->filled('pipeline_stage')) {
            $stageFilter = strtolower(trim($request->pipeline_stage));
            if ($stageFilter === 'in_pipeline') {
                $query->whereExists(function ($sq) {
                    $sq->select(\Illuminate\Support\Facades\DB::raw(1))
                        ->from('pipelines')
                        ->whereRaw('pipelines.candidate_id = wira_call_histories.candidate_id')
                        ->whereRaw('pipelines.position_id = wira_call_histories.position_id');
                });
            } elseif ($stageFilter === 'not_in_pipeline') {
                $query->whereNotExists(function ($sq) {
                    $sq->select(\Illuminate\Support\Facades\DB::raw(1))
                        ->from('pipelines')
                        ->whereRaw('pipelines.candidate_id = wira_call_histories.candidate_id')
                        ->whereRaw('pipelines.position_id = wira_call_histories.position_id');
                });
            } else {
                $query->whereExists(function ($sq) use ($stageFilter) {
                    $sq->select(\Illuminate\Support\Facades\DB::raw(1))
                        ->from('pipelines')
                        ->whereRaw('pipelines.candidate_id = wira_call_histories.candidate_id')
                        ->whereRaw('pipelines.position_id = wira_call_histories.position_id')
                        ->where('pipelines.stage', $stageFilter);
                });
            }
        }

        $records = $query->orderBy('created_at', 'desc')->get();

        // Preload pipeline status for all candidates
        $candIds = $records->pluck('candidate_id')->filter()->unique()->toArray();
        $pipelineMap = [];
        if (!empty($candIds)) {
            $pipes = Pipeline::whereIn('candidate_id', $candIds)
                ->select('candidate_id', 'position_id', 'stage', 'rejected_reason')
                ->get();
            foreach ($pipes as $p) {
                $pipelineMap[$p->candidate_id . '_' . $p->position_id] = $p;
            }
        }

        $exportData = [];
        $serial = 1;

        foreach ($records as $item) {
            // 1. Candidate Name (First Letter Capital)
            $candRaw = $item->candidate ? $item->candidate->name : ($item->callingSheet ? $item->callingSheet->candidate_name : 'N/A');
            $candidateName = $candRaw !== 'N/A' ? ucwords(strtolower(trim($candRaw))) : 'N/A';

            // 2. Position Name
            $pos = $item->position ?? ($item->callingSheet ? $item->callingSheet->position : null);
            $positionName = $item->job_title ?: ($pos ? $pos->position_name : 'N/A');

            // 3. Recruiter Name
            $recruiterName = $item->user ? $item->user->name : 'N/A';

            // 4. Manager Name
            $managerName = $item->user ? ($item->user->realparent ? $item->user->realparent->name : ($item->user->parent ? $item->user->parent->name : 'Admin')) : 'N/A';

            // 5. Pipeline Status
            $cId = (int) ($item->candidate_id ?? ($item->callingSheet ? $item->callingSheet->id : 0));
            $pId = (int) ($item->position_id ?? ($item->callingSheet ? $item->callingSheet->position_id : 0));
            $pipeKey = $cId . '_' . $pId;

            $pipeObj = $pipelineMap[$pipeKey] ?? null;
            if ($pipeObj) {
                $pipelineStatus = 'In Pipeline (' . ucfirst($pipeObj->stage ?? 'sourcing') . ')';
            } else {
                $pipelineStatus = 'Not in Pipeline';
            }

            // 6. Recruiter Feedback / Remark
            $recruiterFeedback = trim((string) ($item->recruiter_remark ?? ''));
            if ($recruiterFeedback === '' && $pipeObj && !empty($pipeObj->rejected_reason)) {
                $recruiterFeedback = 'Pipeline Note: ' . $pipeObj->rejected_reason;
            }

            // 7. Remark Date & Time (formatted if remark exists)
            $remarkDateTime = '-';
            if ($recruiterFeedback !== '') {
                if (!empty($item->recruiter_remark_updated_at)) {
                    $remarkDateTime = \Carbon\Carbon::parse($item->recruiter_remark_updated_at)->setTimezone('Asia/Kolkata')->format('d-M-Y h:i A');
                } elseif (!empty($item->updated_at) && $item->updated_at != $item->created_at) {
                    $remarkDateTime = \Carbon\Carbon::parse($item->updated_at)->setTimezone('Asia/Kolkata')->format('d-M-Y h:i A');
                } elseif (!empty($item->created_at)) {
                    $remarkDateTime = \Carbon\Carbon::parse($item->created_at)->setTimezone('Asia/Kolkata')->format('d-M-Y h:i A');
                }
            } else {
                $recruiterFeedback = '-';
            }

            // Client of the position (company_name is "White Force" for bulk calls, so it is only a fallback)
            // calling_sheets.position is the position name (text), not a relation
            $posModel = $pos instanceof Position ? $pos : null;
            $clientName = ($posModel ? $posModel->clientNameText() : null) ?: ($item->company_name ?: 'N/A');
            $positionLocation = ($posModel ? $posModel->locationText() : null) ?: 'N/A';

            // Duration format
            $sec = (int) ($item->duration ?? 0);
            $durationFormatted = $sec >= 60 ? (floor($sec / 60) . 'm ' . ($sec % 60) . 's') : ($sec . 's');

            // Interest
            $interestLevel = strtoupper($item->job_interest ?: ($item->interest ?: 'INTERESTED'));

            // Score
            $scoreText = $item->score !== null ? ($item->score . '%') : 'N/A';

            // Call Date
            $callDate = $item->created_at ? $item->created_at->format('d-M-Y h:i A') : 'N/A';

            $exportData[] = [
                's_no' => $serial++,
                'call_date' => $callDate,
                'candidate_name' => $candidateName,
                'position_name' => $positionName,
                'client_name' => $clientName,
                'position_location' => $positionLocation,
                'recruiter_name' => $recruiterName,
                'manager_name' => $managerName,
                'score' => $scoreText,
                'interest_level' => $interestLevel,
                'duration' => $durationFormatted,
                'pipeline_status' => $pipelineStatus,
                'recruiter_feedback' => $recruiterFeedback,
                'remark_date_time' => $remarkDateTime,
            ];
        }

        return collect($exportData);
    }

    public function styles(Worksheet $sheet)
    {
        // Header styling
        $sheet->getStyle('A1:N1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['argb' => 'FFFFFFFF'],
                'size' => 11,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['argb' => 'FF1E3A8A'], // Deep Blue
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        $sheet->getRowDimension(1)->setRowHeight(28);

        // Center align S.No. (A), Date (B), Score (I), Interest (J), Duration (K), Pipeline Status (L), Remark Date & Time (N)
        $highestRow = $sheet->getHighestRow();
        if ($highestRow > 1) {
            $sheet->getStyle('A2:A' . $highestRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('B2:B' . $highestRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('I2:L' . $highestRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('N2:N' . $highestRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            // Add thin borders to all cells
            $sheet->getStyle('A1:N' . $highestRow)->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['argb' => 'FFCBD5E1'],
                    ],
                ],
            ]);
        }

        return [];
    }
}
