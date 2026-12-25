<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class JoinedCandidateRegistrationExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $collection;
    protected $sno = 1;

    public function __construct($collection)
    {
        $this->collection = $collection;
    }

    public function collection()
    {
        return $this->collection;
    }

    public function headings(): array
    {
        return [
            'S.No',
            'Candidate Name',
            'Contact Number',
            'Position Name',
            'Location',
            'Stage',
            'Joining Date',
            'Recruiter Name',
            'Team Leader / Manager',
            'Registration Code',
            'Code Status',
        ];
    }

    public function map($row): array
    {
        $candidateName = $row->candidate->name ?? 'N/A';
        $contactNumber = $row->candidate->mobile ?? 'N/A';
        $positionName = $row->position->position_name ?? 'N/A';
        $location = $row->position->city ?? $row->position->locations ?? $row->candidate->city ?? $row->candidate->current_location ?? 'N/A';
        $stage = 'Joined';
        $joiningDate = $row->joining_date ? date('d-m-Y', strtotime($row->joining_date)) : ($row->created_at ? $row->created_at->format('d-m-Y') : 'N/A');
        $recruiter = $row->pco->name ?? 'N/A';
        $teamLeader = $row->pco->realparent->name ?? 'N/A';
        $registrationCode = $row->registration_code ?? '';
        $codeStatus = !empty($row->registration_code) ? 'Registered' : 'Pending';

        return [
            $this->sno++,
            $candidateName,
            $contactNumber,
            $positionName,
            $location,
            $stage,
            $joiningDate,
            $recruiter,
            $teamLeader,
            $registrationCode,
            $codeStatus,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF'],
                ],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '2563EB'],
                ],
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                ],
            ],
        ];
    }
}
