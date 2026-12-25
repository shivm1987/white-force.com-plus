<?php
namespace App\Exports;

use App\Models\Client;
use App\Models\ClientAllotment;
use App\Models\Position;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Carbon\Carbon;
use Auth;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Events\AfterSheet;
class CompanyReportExport implements FromCollection, WithHeadings, WithStyles, WithEvents, ShouldAutoSize
{
    protected $request;

    public function __construct($request)
    {
        $this->request = $request;
    }

    public function collection()
    {
        $request = $this->request;

        $parent = \App\Models\User::find($request->parent_id);
        $allChilds = $parent->descendantIds();
        array_unshift($allChilds, (int) $request->parent_id);

        $users = ($request->child_id == 0) ? $allChilds : [$request->child_id];

        $allotted_clients = ClientAllotment::whereIn('alloted_to', $users)->pluck('client_id')->toArray();

        $clientIds = Client::where('is_active', 1)
            ->where(function ($q) use ($users, $allotted_clients) {
                $q->whereIn('created_by', $users)
                    ->orWhereIn('id', $allotted_clients);
            })->pluck('id')->toArray();

        $date = Carbon::now();
        $latestPositions = [];
        if (!empty($clientIds)) {
            $latestPositions = \DB::table('positions')
                ->where('software_category', Auth::user()->software_category)
                ->whereIn('client_id', $clientIds)
                ->groupBy('client_id')
                ->select('client_id', \DB::raw('MAX(created_at) as last_created_at'))
                ->pluck('last_created_at', 'client_id')
                ->toArray();
        }

        $hot = $cold = $dead = [];

        foreach ($clientIds as $id) {
            if (isset($latestPositions[$id])) {
                $lastDate = substr($latestPositions[$id], 0, 10);
                $diff = $date->diffInDays(Carbon::parse($lastDate));
                if ($diff <= 90)
                    $hot[] = $id;
                elseif ($diff <= 180)
                    $cold[] = $id;
                else
                    $dead[] = $id;
            } else {
                $dead[] = $id;
            }
        }

        $statusClients = match ($request->status) {
            'hot' => $hot,
            'cold' => $cold,
            'dead' => $dead,
            default => [...$hot, ...$cold, ...$dead]
        };

        $companies = Client::with(['owner', 'getPosition'])->whereIn('id', $statusClients)->get();

        $exportData = new Collection();

        foreach ($companies as $index => $company) {

            $allotedTo = \DB::table('users')->find($company->alloted_to)->name ?? '-';

            $companyStatus = in_array($company->id, $hot) ? 'Hot'
                : (in_array($company->id, $cold) ? 'Cold' : 'Dead');

            $exportData->push([
                'S.No' => $index + 1,
                'Client Name' => $company->name,
                'Client Type' => $company->type,
                'Alloted To' => $allotedTo,
                'Client %' => str_replace("%", "", $company->percentage ?? '-'),
                'Agreement' => $company->aggrement ? 'Available' : 'No Agreement',
                'Last Requirement' => (isset($latestPositions[$company->id]) ? Carbon::parse($latestPositions[$company->id])->format('F d, Y') : '-'),
                'Status' => $companyStatus,
            ]);
        }

        return $exportData;
    }

    public function headings(): array
    {
        return [
            'S.No',
            'Client Name',
            'Client Type',
            'Alloted To',
            'Client %',
            'Agreement',
            'Last Requirement',
            'Status',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Header style
        return [
            1 => [
                'font' => ['bold' => true, 'size' => 13],
                'alignment' => ['horizontal' => 'center', 'vertical' => 'center'],
                'fill' => [
                    'fillType' => 'solid',
                    'color' => ['rgb' => 'C0C0C0'] // Light Grey
                ]
            ]
        ];
    }


    /*--------------------------------
     | WRAP TEXT, BORDER & WIDTH
    --------------------------------*/
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet->getDelegate();

                $lastRow = $sheet->getHighestRow();
                $lastColumn = $sheet->getHighestColumn();
                $cellRange = "A1:{$lastColumn}{$lastRow}";

                // Apply border to all cells
                $sheet->getStyle($cellRange)->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => 'thin',
                            'color' => ['rgb' => '000000']
                        ]
                    ],
                ]);

                // Wrap text for all cells
                $sheet->getStyle($cellRange)->getAlignment()->setWrapText(true);

                // Center Header vertically and horizontally
                $sheet->getStyle("A1:{$lastColumn}1")
                    ->getAlignment()->setHorizontal('center')
                    ->setVertical('center');

                // Set column widths manually (optional)
                $sheet->getColumnDimension('B')->setWidth(30); // Client Name
                $sheet->getColumnDimension('G')->setWidth(25); // Last Requirement
            }
        ];
    }
}

