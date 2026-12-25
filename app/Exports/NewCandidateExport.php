<?php
namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class NewCandidateExport implements FromCollection, WithHeadings
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        return collect($this->data);
    }

    public function headings(): array
    {
        return [
            'ID',
            'Name',
            'Mobile',
            'Role',
            'Location',
            'Candidate Type'
        ];
    }
}
// namespace App\Exports;
// use App\Models\NewImportCandidate;
// use App\Models\Tender;
// use Maatwebsite\Excel\Concerns\FromCollection;
// use Maatwebsite\Excel\Concerns\WithHeadings;
// use Maatwebsite\Excel\Concerns\WithMapping;
// use Maatwebsite\Excel\Concerns\WithStyles;
// use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
// use PhpOffice\PhpSpreadsheet\Style\Alignment;
// use PhpOffice\PhpSpreadsheet\Style\Fill;
// use App\Models\Pipeline;
// use Carbon\Carbon;
// use DB;
// class NewCandidateExport implements FromCollection, WithHeadings, WithMapping, WithStyles
// {
//     protected $role;
//     protected $location;
//     protected $candidate_type;
//     protected $serial = 0;

//     public function __construct($role, $location, $candidate_type)
//     {
//         $this->role   = $role;
//         $this->location = $location;
//         $this->candidate_type = $candidate_type;
//     }

//     public function collection()
//     {
//         // $query = NewImportCandidate::query()
//         //     ->select('id', 'name', 'mobile', 'designation', 'location')
//         //     ->orderBy('id', 'desc');
//         $userId = auth()->id();
//         $query = NewImportCandidate::query()
//             ->select('id', 'name', 'mobile', 'designation', 'location')->orderBy('id', 'desc');
//         $firstPipeline = Pipeline::orderBy('created_at', 'asc')->first();
//         $startYear = $firstPipeline
//             ? Carbon::parse($firstPipeline->created_at)->startOfYear()
//             : Carbon::create(2007, 1, 1)->startOfDay();
//         $endYear = Carbon::now()->subYears(1)->endOfYear();
//         $query1 = Pipeline::where('stage', 'rejected')
//             ->where('software_category', 'offrole')
//             ->whereBetween('created_at', [$startYear, $endYear])
//             ->with('candidate:id,name,mobile,current_title,city')
//             ->orderBy('id', 'desc');
//         if ($this->role && $this->location) {
//             $query->where('designation',  'like', '%' . $this->role . '%')
//                 ->where('location',  'like', '%' . $this->location . '%');
//             $query1->whereHas('candidate', function ($q) {
//                 $q->where('current_title', 'like', '%' . $this->role . '%')
//                     ->where('city', 'like', '%' . $this->location . '%');
//             });
//         }
//         $candidates1 = $query->get()->map(function ($item) {
//             return [
//                 'id' => $item->id,
//                 'name' => $item->name,
//                 'mobile' => $item->mobile,
//                 'designation' => $item->designation,
//                 'location' => $item->location,
//                 'type' => 'New candidate',
//             ];
//         });
//         $candidates2 = $query1->get()->map(function ($pipeline) {
//             $candidate = $pipeline->candidate;
//             return [
//                 'id' => $candidate->id ?? '',
//                 'name' => $candidate->name ?? '',
//                 'mobile' => $candidate->mobile ?? '',
//                 'designation' => $candidate->current_title ?? '',
//                 'location' => $candidate->city ?? '',
//                 'type' => 'Existing candidate',
//             ];
//         });
//         // if ($this->candidate_type == 'new') {
//         //     return $candidates1;
//         // } elseif ($this->candidate_type == 'existing') {
//         //     return $candidates2;
//         // } else {
//         //     $this->mergedData = collect($candidates1)->merge($candidates2);
//         //     return $this->mergedData;
//         // }
//         if ($this->candidate_type == 'new') {
//             $finalCandidates = $candidates1;
//         } elseif ($this->candidate_type == 'existing') {
//             $finalCandidates = $candidates2;
//         } else {
//             $finalCandidates = collect($candidates1)->merge($candidates2);
//         }
//         // $exportedIds = $candidates1->pluck('id')->filter()->unique()->toArray();
//         // if (!empty($exportedIds)) {
//         //     $logData = array_map(function ($candidateId) use ($userId) {
//         //         return [
//         //             'user_id' => $userId,
//         //             'candidate_id' => $candidateId,
//         //             'created_at' => now(),
//         //             'updated_at' => now(),
//         //         ];
//         //     }, $exportedIds);
//         //     DB::table('new_candidate_export_logs')->insertOrIgnore($logData);
//         // }
//         return $finalCandidates;
//     }
//     public function map($candidate): array
//     {
//         return [
//             ++$this->serial,
//             $candidate['name'],
//             $candidate['mobile'],
//             $candidate['designation'],
//             $candidate['location'],
//             $candidate['type'],
//         ];
//     }
//     public function headings(): array
//     {
//         return [
//             'S.No',
//             'Name',
//             'Contact Number',
//             'Role',
//             'Location',
//             'Candidate Type',
//         ];
//     }

//     public function styles(Worksheet $sheet)
//     {
//         $sheet->getStyle('A1:F1')->applyFromArray([
//             'font' => [
//                 'bold' => true,
//                 'color' => ['rgb' => 'FFFFFF'],
//                 'size' => 12,
//             ],
//             'fill' => [
//                 'fillType' => Fill::FILL_SOLID,
//                 'startColor' => ['rgb' => '4472C4'],
//             ],
//             'alignment' => [
//                 'horizontal' => Alignment::HORIZONTAL_CENTER,
//                 'vertical' => Alignment::VERTICAL_CENTER,
//             ],
//         ]);
//         foreach (range('A', 'F') as $col) {
//             $sheet->getColumnDimension($col)->setAutoSize(true);
//         }
//         return [];
//     }

// }
