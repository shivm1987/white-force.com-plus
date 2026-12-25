<?php

namespace App\Exports;

use App\Models\Pipeline;
use App\Models\Position;
use App\Models\User;
use Carbon\Carbon;
use Auth;
use Illuminate\Support\Collection;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LineupReportExport implements FromCollection, WithHeadings, WithStyles, WithEvents, ShouldAutoSize
{
    protected $req;

    public function __construct($request)
    {
        $this->req = $request;
    }

    public function collection()
    {
        $req = $this->req;

        $start = Carbon::parse($req->start_date);
        $end = Carbon::parse($req->end_date);

        $dates = [];
        while ($start->lte($end)) {
            $dates[] = $start->format('Y-m-d');
            $start->addDay();
        }

        $manager = $req->parent_id;

        // team
        $parent = User::find($manager);
        $allChilds = $parent->descendantIds();
        array_unshift($allChilds, $manager);
        $export = new Collection();

        foreach ($allChilds as $userId) {
            foreach ($dates as $date) {
                $candidates = Pipeline::with(['candidate', 'position', 'pco'])
                    ->where('created_by', $userId)
                    ->whereDate('created_at', $date)
                    ->where('software_category', Auth::user()->software_category)
                    ->get();

                foreach ($candidates as $c) {
                    $pipelineIds = Pipeline::where('candidate_id', $c->candidate_id)->pluck('position_id');
                    $positions = Position::whereIn('id', $pipelineIds)->pluck('position_name')->toArray();
                    $export->push([
                        'Date' => Carbon::parse($date)->format('d M Y'),
                        'Company Name' => $c->position->clientname ?? '',
                        'User Name' => $c->pco->name ?? '',
                        'Candidate Name' => $c->candidate->name ?? '',
                        'Email' => $c->candidate->email ?? '',
                        'Mobile' => $c->candidate->mobile ?? '',
                        'HR Sent' => $c->rejected_by_manager == 1
                            ? "Rejected: " . $c->rejected_reason
                            : ($c->sent_to_hr ? Carbon::parse($c->sent_to_hr)->format('d M Y') : 'Not Sent'),
                        'Positions' => implode(", ", $positions),
                        'Location' => $c->position->locations ?? '',
                    ]);
                }
            }
        }
        return $export;
    }

    public function headings(): array
    {
        return [
            "Date",
            "Company Name",
            "Created By (User)",
            "Candidate Name",
            "Email",
            "Mobile",
            "HR Sent / Rejection",
            "Position(s)",
            "Location",
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'size' => 13],
                'alignment' => ['horizontal' => 'center'],
                'fill' => [
                    'fillType' => 'solid',
                    'color' => ['rgb' => 'b7dee8'], // light blue
                ],
            ],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet->getDelegate();
                $lastRow = $sheet->getHighestRow();
                $lastCol = $sheet->getHighestColumn();
                $range = "A1:{$lastCol}{$lastRow}";
                $sheet->getStyle($range)->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => 'thin',
                            'color' => ['rgb' => '000000'],
                        ],
                    ],
                ]);
                $sheet->getStyle($range)->getAlignment()->setWrapText(true);
                $sheet->getColumnDimension('G')->setWidth(40); // Position(s)
                $sheet->getColumnDimension('F')->setWidth(25); // HR Sent
            }
        ];
    }
}
