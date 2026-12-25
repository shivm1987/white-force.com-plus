<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

class NaukriResponseSampleExport implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize
{
    public function headings(): array
    {
        return [
            'Job Title',
            'Date of application',
            'Name',
            'Email ID',
            'Phone Number',
            'Current Location',
            'Preferred Locations',
            'Total Experience',
            'Curr. Company name',
            'Curr. Company Designation',
            'Department',
            'Role',
            'Industry',
            'Key Skills',
            'Annual Salary',
            'Notice period/ Availability to join',
            'Resume Headline',
            'Summary',
            'Under Graduation degree',
            'UG Specialization',
            'UG University/institute Name',
            'UG Graduation year',
            'Post graduation degree',
            'PG specialization',
            'PG university/institute name',
            'PG graduation year',
            'Gender',
            'Marital Status',
            'Home Town/City',
            'Pin Code',
            'Work permit for USA',
            'Date of Birth',
            'Permanent Address',
            'Source',
            'Ans:(How many years of experience do you have in EdTech?)',
            'Ans:(What is your current CTC in lacs per annum?)',
            'Ans:(What is your notice period?)',
        ];
    }

    public function collection()
    {
        return collect([
            [
                'Academic Counsellor',
                '25-Aug',
                'Nitharsan R',
                'nitharsan.sample@gmail.com',
                '9876543210',
                'Bengaluru',
                'Bengaluru, Hyderabad',
                '3 Year(s) 2 Month(s)',
                'Bhadra Tech',
                'Director Sales',
                'Sales & Business Development',
                'Area Sales Manager',
                'Education / Training',
                'Sales, Business Development, Inside Sales',
                'Rs 5 Lakhs',
                '15 Days or less',
                'Academic Counsellor with 3+ years experience',
                'Experienced counsellor in edtech sales',
                'B.Tech/B.E.',
                'Mechanical',
                'PDA College of Engineering',
                '2019',
                'MBA/PGDM',
                'Marketing',
                'VTU Belagavi',
                '2021',
                'Male',
                'Single/unmarried',
                'Gulbarga',
                '560043',
                'No',
                '22-Jan-1998',
                '123, Kalyan Nagar, Bangalore, Karnataka',
                'NA',
                '3',
                '500000',
                '15 Days',
            ],
            [
                'Academic Counsellor',
                '22-Jul',
                'Aparna Sharma',
                'aparna.sample@yahoo.com',
                '9123456780',
                'Bengaluru',
                'Bengaluru',
                '2 Year(s) 0 Month(s)',
                'Edutech Solutions',
                'Senior Counsellor',
                'Sales & Business Development',
                'Inside Sales Executive',
                'Education / Training',
                'Inside Sales, Lead Conversion, CRM',
                'Rs 4.2 Lakhs',
                '15 Days or less',
                'Inside sales professional specialized in learner admissions',
                'Enthusiastic counselor',
                'B.Com',
                'Commerce',
                'Bangalore University',
                '2021',
                'NA',
                'NA',
                'NA',
                'NA',
                'Female',
                'Single/unmarried',
                'Bangalore',
                '560001',
                'No',
                '14-Apr-2000',
                '45, Indiranagar, Bangalore, Karnataka',
                'NA',
                '2',
                '420000',
                '15 Days',
            ]
        ]);
    }

    public function styles(Worksheet $sheet)
    {
        // Header styling
        $sheet->getStyle('A1:AK1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 11,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '1D6F42'], // Excel dark green
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'CCCCCC'],
                ],
            ],
        ]);

        return [];
    }
}
