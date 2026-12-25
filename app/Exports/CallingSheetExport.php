<?php

namespace App\Exports;

use App\Models\User;
use App\Models\Sheet;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Auth;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Conditional;
use PhpOffice\PhpSpreadsheet\Style\Color;

class CallingSheetExport implements FromCollection, WithHeadings, WithEvents, WithStyles
{
    protected $req;

    public function __construct($request)
    {
        $this->req = $request;
    }

    public function headings(): array
    {
        $start = Carbon::parse($this->req->start_date);
        $end = Carbon::parse($this->req->end_date);

        $dates = [];
        while ($start->lte($end)) {
            $dates[] = $start->format('d-M');
            $start->addDay();
        }

        return array_merge(['Manager', 'Recruiter'], $dates);
    }

    public function collection()
    {
        $req = $this->req;
        $start = Carbon::parse($req->start_date);
        $end = Carbon::parse($req->end_date);
        $datesRaw = [];
        while ($start->lte($end)) {
            $datesRaw[] = $start->format('Y-m-d');
            $start->addDay();
        }
        $businessHead = User::find($req->parent_id);
        $allUsers = $businessHead->descendantIds();
        $allSheets = Sheet::whereIn('created_by', $allUsers)
            ->whereBetween('created_at', [
                $datesRaw[0] . ' 00:00:00',
                end($datesRaw) . ' 23:59:59'
            ])
            ->where('software_category', Auth::user()->software_category)
            ->select('created_by', 'created_at')
            ->get()
            ->groupBy('created_by');
        $managers = User::whereIn('id', $allUsers)
            ->where('role', 'manager')
            ->get();
        $export = new Collection();
        $grandTotals = array_fill(0, count($datesRaw), 0);
        foreach ($managers as $manager) {
            $export->push(
                array_merge(
                    ['Manager : ' . $manager->name, ''],
                    array_fill(0, count($datesRaw), '')
                )
            );
            $team = $manager->descendantIds();
            $managerTotals = array_fill(0, count($datesRaw), 0);
            foreach ($team as $userId) {
                $user = User::find($userId);
                if (!$user)
                    continue;
                $userSheets = $allSheets[$userId] ?? collect([]);
                $row = [];
                $row[] = ''; 
                $row[] = $user->name;
                foreach ($datesRaw as $i => $date) {
                    $count = $userSheets->filter(
                        fn($s) =>
                        Carbon::parse($s->created_at)->format('Y-m-d') === $date
                    )->count();
                    $row[] = $count;
                    $managerTotals[$i] += $count;
                    $grandTotals[$i] += $count;
                }
                $export->push($row);
            }
            $export->push(
                array_merge(
                    [$manager->name . ' Total', ''],
                    $managerTotals
                )
            );
        }
        $export->push(
            array_merge(
                ['GRAND TOTAL', ''],
                $grandTotals
            )
        );
        return $export;
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true],
                'alignment' => [
                    'horizontal' => 'center',
                    'vertical' => 'center'
                ],
                'fill' => [
                    'fillType' => 'solid',
                    'color' => ['rgb' => '92D050']
                ]
            ]
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet->getDelegate();
                $lastRow = $sheet->getHighestRow();
                $lastCol = $sheet->getHighestColumn();
                $sheet->freezePane('C2');
                $sheet->getStyle("A1:{$lastCol}{$lastRow}")->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => 'thin',
                            'color' => ['rgb' => '000000']
                        ]
                    ]
                ]);
                $sheet->getStyle("A1:{$lastCol}{$lastRow}")
                    ->getAlignment()->setWrapText(true);
                $sheet->getColumnDimension('A')->setWidth(30);
                $sheet->getColumnDimension('B')->setWidth(25);
                $red = new Conditional();
                $red->setConditionType(Conditional::CONDITION_CELLIS)
                    ->setOperatorType(Conditional::OPERATOR_LESSTHAN)
                    ->addCondition(20);
                $red->getStyle()->getFont()->getColor()->setARGB(Color::COLOR_RED);
                $green = new Conditional();
                $green->setConditionType(Conditional::CONDITION_CELLIS)
                    ->setOperatorType(Conditional::OPERATOR_GREATERTHAN)
                    ->addCondition(50);
                $green->getStyle()->getFont()->getColor()->setARGB(Color::COLOR_DARKGREEN);
                $sheet->getStyle("C2:{$lastCol}{$lastRow}")
                    ->setConditionalStyles([$red, $green]);
                for ($r = 2; $r <= $lastRow; $r++) {
                    $val = $sheet->getCell("A{$r}")->getValue();
                    if (str_contains($val, 'Manager :')) {
                        $sheet->getStyle("A{$r}:{$lastCol}{$r}")->applyFromArray([
                            'font' => ['bold' => true],
                            'fill' => [
                                'fillType' => 'solid',
                                'color' => ['rgb' => 'E2F0D9']
                            ]
                        ]);
                    }
                    if (str_contains($val, 'Total')) {
                        $sheet->getStyle("A{$r}:{$lastCol}{$r}")->applyFromArray([
                            'font' => ['bold' => true],
                            'fill' => [
                                'fillType' => 'solid',
                                'color' => ['rgb' => 'D9E1F2']
                            ]
                        ]);
                    }
                }
            }
        ];
    }
}
