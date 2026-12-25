<?php

namespace App\Exports;
use App\Models\Pipeline;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
// class InterviewPanelReportExport implements FromCollection, WithHeadings
// {
//     protected $request;

//     public function __construct(Request $request)
//     {
//         $this->request = $request;
//     }

//     public function collection()
//     {
//         $request = $this->request;

//         if (empty($request->team)) {
//             $parent = User::find($request->parent);
//             $user_ids = $parent->descendantIds();
//             array_unshift($user_ids, $request->parent);
//         } else {
//             $user_ids = [$request->team];
//         }

//         $interviews = Pipeline::select(
//             'positions.position_name',
//             'positions.locations',
//             'candidates.name AS candidate_name',
//             'candidates.mobile AS candidate_mobile',
//             'clients.name AS client_name',
//             'pipelines.stage',
//             'pipelines.interview_date',
//             'u1.name AS created_by_name',
//             'u2.name AS owner_name'
//         )
//             ->leftJoin('positions', 'pipelines.position_id', '=', 'positions.id')
//             ->leftJoin('clients', 'positions.client_id', '=', 'clients.id')
//             ->leftJoin('candidates', 'pipelines.candidate_id', '=', 'candidates.id')
//             ->leftJoin('users AS u1', 'pipelines.created_by', '=', 'u1.id')
//             ->leftJoin('users AS u2', 'pipelines.owner', '=', 'u2.id')
//             ->whereBetween('pipelines.interview_date', [$request->from_date, $request->to_date])
//             ->whereIn('pipelines.created_by', $user_ids);
//         if (!empty($request->stage)) {
//             $interviews->where('pipelines.stage', $request->stage);
//         }
//         if (!empty($request->client)) {
//             $interviews->where('clients.name', 'like', '%' . $request->client . '%');
//         }
//         return $interviews->get();
//     }

//     public function headings(): array
//     {
//         return [
//             'Position Name',
//             'Locations',
//             'Candidate Name',
//             'Candidate Mobile',
//             'Client Name',
//             'Stage',
//             'Interview Date',
//             'Created By',
//             'Sourced By'
//         ];
//     }

//     public function registerEvents(): array
//     {
//         return [
//             AfterSheet::class => function (AfterSheet $event) {
//                 $event->sheet->styleCells(
//                     'A1:J1',
//                     [
//                         'borders' => [
//                             'allBorders' => [
//                                 'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
//                                 'color' => ['argb' => '00000'],
//                             ],
//                         ],
//                         'fill' => [
//                             'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_PATTERN_MEDIUMGRAY,

//                             'color' => [
//                                 'argb' => 'ffd200',
//                             ],
//                         ],
//                         'font' => [
//                             'bold' => true,
//                             'type' => 'text',
//                             'color' => ['argb' => '00000'],
//                             'size' => 13,
//                         ],
//                         'alignment' => [
//                             'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
//                             'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
//                         ],

//                     ]
//                 );
//                 // $event->sheet->freezePane('F2');
//                 $event->sheet->styleCells(
//                     'A2:J500',
//                     [
//                         'borders' => [
//                             'allBorders' => [
//                                 'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
//                                 'color' => ['argb' => '00000'],

//                             ],
//                         ],
//                         'fill' => [
//                             'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_PATTERN_MEDIUMGRAY,

//                             'color' => [
//                                 'argb' => 'f8f9fa',
//                             ],

//                         ],
//                         'font' => [
//                             'bold' => false,
//                             'type' => 'text',
//                             'color' => ['argb' => '0000'],
//                             'size' => 12,
//                         ],
//                         'alignment' => [
//                             'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
//                             'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
//                         ],

//                     ]
//                 );
//                 $event->sheet->getStyle('A' . $this->totalRowIndex . ':J' . $this->totalRowIndex)->applyFromArray([
//                     'font' => [
//                         'bold' => true,
//                         'color' => ['argb' => '000000'],
//                         'size' => 12,
//                     ],
//                     'fill' => [
//                         'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
//                         'color' => ['argb' => 'FFFACD'],
//                     ],
//                 ]);

//             },
//         ];
//     }
// }


class InterviewPanelReportExport implements FromQuery, WithHeadings, WithChunkReading, WithEvents
{
    protected $request;

    public function __construct($request)
    {
        $this->request = $request;
    }

    public function query()
    {
        $request = $this->request;
        if (empty($request->team)) {
            $parent = User::findOrFail($request->parent);
            $user_ids = $parent->descendantIds();
            array_unshift($user_ids, $request->parent);
        } else {
            $user_ids = [(int) $request->team];
        }
        $query = Pipeline::query()
            ->select(
                'positions.position_name',
                'positions.locations',
                'candidates.name AS candidate_name',
                'candidates.mobile AS candidate_mobile',
                'candidates.aadhar_card AS candidate_aadhar',
                'clients.name AS client_name',
                'pipelines.stage',
                'pipelines.interview_date',
                'u1.name AS created_by_name',
                'u2.name AS owner_name'
            )
            ->leftJoin('positions', 'pipelines.position_id', '=', 'positions.id')
            ->leftJoin('clients', 'positions.client_id', '=', 'clients.id')
            ->leftJoin('candidates', 'pipelines.candidate_id', '=', 'candidates.id')
            ->leftJoin('users AS u1', 'pipelines.created_by', '=', 'u1.id')
            ->leftJoin('users AS u2', 'pipelines.owner', '=', 'u2.id')
            ->whereBetween('pipelines.interview_date', [
                $request->from_date,
                $request->to_date
            ])
            ->whereIn('pipelines.created_by', $user_ids);
        if (!empty($request->stage)) {
            $query->where('pipelines.stage', $request->stage);
        }

        if (!empty($request->client)) {
            $query->where('clients.name', 'like', '%' . $request->client . '%');
        }

        return $query->orderBy('pipelines.interview_date');
    }

    public function headings(): array
    {
        return [
            'Position Name',
            'Locations',
            'Candidate Name',
            'Candidate Mobile',
            'Candidate Aadhaar',
            'Client Name',
            'Stage',
            'Interview Date',
            'Created By',
            'Sourced By',
        ];
    }

    public function chunkSize(): int
    {
        return 1000; 
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $highestRow = $event->sheet->getHighestRow();
                $event->sheet->getStyle("A1:J1")->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 12,
                    ],
                    'alignment' => [
                        'horizontal' => 'center',
                        'vertical' => 'center',
                    ],
                ]);
                $event->sheet->getStyle("A1:J{$highestRow}")
                    ->getAlignment()
                    ->setHorizontal('center');
            },
        ];
    }
}
