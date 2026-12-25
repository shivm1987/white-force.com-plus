<?php

namespace App\Exports;

use App\Models\Pipeline;
use App\Models\Position;
use App\Models\WatiResponse;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PositionWiseCandidateExport implements FromCollection, WithHeadings, WithMapping
{
    protected $positions = ['Inside sales', 'BDA', 'Counselor'];
    protected $sentContacts;

    public function __construct()
    {
        // 🔒 Contacts jinko WhatsApp already gaya hai
        $this->sentContacts = WatiResponse::pluck('contact')->toArray();
    }

    public function collection()
    {
        $positionIds = Position::where(function ($q) {
            foreach ($this->positions as $name) {
                $q->orWhere('position_name', 'LIKE', "%{$name}%");
            }
        })->pluck('id');

        return Pipeline::whereIn('position_id', $positionIds)
            ->whereNotIn('stage', ['offered', 'joined'])
            ->with('candidate')
            ->get()
            ->filter(function ($row) {

                if (!$row->candidate?->mobile) {
                    return false;
                }

                $mobile = preg_replace('/\D/', '', $row->candidate->mobile);

                if (strlen($mobile) == 10) {
                    $mobile = '91' . $mobile;
                }

                // ✅ ONLY NOT SENT contacts
                return !in_array($mobile, $this->sentContacts);
            });
    }

    public function headings(): array
    {
        return [
            'Candidate Name',
            'Contact Number',
            'WhatsApp Sent',
        ];
    }

    public function map($row): array
    {
        $mobile = preg_replace('/\D/', '', $row->candidate->mobile);

        if (strlen($mobile) == 10) {
            $mobile = '91' . $mobile;
        }

        return [
            $row->candidate->name ?? '-',
            $mobile,
            'NO',
        ];
    }
}
