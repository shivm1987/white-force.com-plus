<?php

namespace App\Exports;

use App\Models\Pipeline;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class JoiningReportExport implements FromCollection, WithHeadings
{
    protected $request;

    public function __construct($request)
    {
        $this->request = $request;
    }

    public function collection()
    {
        $request = $this->request;

        $parent = User::find($request->parent_id);
        $allChilds = $parent->descendantIds();
        array_unshift($allChilds, (int) $request->parent_id);

        $status = $request->status == 0
            ? ['joined', 'backout', 'offered']
            : [$request->status];

        $query = Pipeline::with([
            'candidate',
            'position.findClientGet',
            'pco.realparent'
        ])
            ->whereNotNull('offerd_ctc')
            ->whereBetween('joining_date', [$request->start_date . ' 00:00:00', $request->end_date . ' 23:59:59'])
            ->whereIn('stage', $status)
            ->where('software_category', Auth::user()->software_category)
            ->orderBy('id', 'DESC');

        if ($request->child_id == 0) {
            $query->whereIn('created_by', $allChilds);
        } else {
            $query->where('created_by', $request->child_id);
        }

        $data = $query->get();

        $i = 1;

        return $data->map(function ($candidate) use (&$i) {

            // 🔥 Count CTC Logic (same as Blade)
            $fee = $candidate->position->management_fee ?? '-';

            if ($fee == '-') {
                $value = 'Management Fee Not Updated';
            } else if ($fee == '0') {
                $value = $candidate->position->flat_amount ?? 0;
            } else if ($fee == '8.33') {
                $value = $candidate->actual_ctc ?? 0;
            } else {
                $value = round(($candidate->actual_ctc * $fee * 12) / 100);
            }

            return [
                'S.No' => $i++,
                'Recruiter' => $candidate->pco->name ?? '',
                'Team Leader' => $candidate->pco->realparent->name ?? '',
                'Candidate Name' => $candidate->candidate->name ?? '',
                'Aadhaar Number' => $candidate->candidate->aadhar_card ?? '—',
                'Company' => ucfirst($candidate->position->clientname ?? ''),
                'Company Type' => ucfirst($candidate->position->findClientGet->sub_type ?? '-'),
                'Job Profile' => ucfirst($candidate->position->position_name ?? ''),
                'Location' => ucfirst($candidate->position->city ?? ''),
                'Joined Date' => $candidate->joining_date
                    ? \Carbon\Carbon::parse($candidate->joining_date)->format('d F, Y')
                    : '',
                'Status' => ucfirst($candidate->stage ?? ''),
                'Company %' => $candidate->position->management_fee
                    ? $candidate->position->management_fee . ' %'
                    : '-',
                'Flat Amount' => $candidate->position->flat_amount ?? '-',
                'Offered CTC' => $candidate->actual_ctc ?? 0,
                'Count CTC' => is_numeric($value) ? number_format($value) : $value,
                'Remark' => '', // optional if you want to fetch remarks
            ];
        });
    }

    public function headings(): array
    {
        return [
            'S.No',
            'Recruiter',
            'Team Leader',
            'Candidate Name',
            'Aadhaar Number',
            'Company',
            'Company Type',
            'Job Profile',
            'Location',
            'Joined Date',
            'Status',
            'Company %',
            'Flat Amount',
            'Offered CTC',
            'Count CTC',
            'Remark',
        ];
    }
}
