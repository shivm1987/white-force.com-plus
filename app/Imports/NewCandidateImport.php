<?php

namespace App\Imports;

use App\Models\NewImportCandidate;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Maatwebsite\Excel\Concerns\WithChunkReading;

class NewCandidateImport implements ToCollection, WithStartRow, WithChunkReading
{
    public $importedCount = 0;
    public $skippedCount = 0;
    protected $userId;

    public function __construct()
    {
        $this->userId = Auth::id() ?: 1;
    }

    public function startRow(): int
    {
        return 2;
    }

    public function chunkSize(): int
    {
        return 1000;
    }

    /**
     * Process a collection of rows with high-performance bulk deduplication and insertion.
     *
     * @param Collection $rows
     */
    public function collection(Collection $rows)
    {
        $mobiles = [];
        $validRows = [];

        foreach ($rows as $row) {
            $name = isset($row[1]) ? trim((string)$row[1]) : '';
            $email = isset($row[2]) ? trim((string)$row[2]) : '';
            $mobile = isset($row[3]) ? trim((string)$row[3]) : '';
            $designation = isset($row[4]) ? trim((string)$row[4]) : '';
            $location = isset($row[5]) ? trim((string)$row[5]) : '';

            // Clean & normalize mobile to 10 digits
            $cleanDigits = preg_replace('/[^0-9]/', '', $mobile);
            $normalizedMobile = (strlen($cleanDigits) >= 10) ? substr($cleanDigits, -10) : $cleanDigits;

            if (!empty($name) && !empty($normalizedMobile) && strlen($normalizedMobile) >= 10 && !empty($designation) && !empty($location)) {
                $mobiles[] = $normalizedMobile;
                $validRows[] = [
                    'name'        => $name,
                    'email'       => $email,
                    'mobile'      => $normalizedMobile,
                    'designation' => $designation,
                    'location'    => $location,
                ];
            } else {
                $this->skippedCount++;
            }
        }

        if (empty($validRows)) {
            return;
        }

        // Single batch query to check existing mobiles in chunk
        $uniqueMobiles = array_values(array_unique($mobiles));
        
        // Match both exact 10-digit and with country code prefixes
        $existingMobiles = NewImportCandidate::where(function($query) use ($uniqueMobiles) {
                $query->whereIn('mobile', $uniqueMobiles);
                foreach (array_chunk($uniqueMobiles, 200) as $chunk) {
                    $query->orWhere(function($subQ) use ($chunk) {
                        foreach ($chunk as $mob) {
                            $subQ->orWhere('mobile', 'like', '%' . $mob);
                        }
                    });
                }
            })
            ->pluck('mobile')
            ->map(function($m) {
                $clean = preg_replace('/[^0-9]/', '', $m);
                return strlen($clean) >= 10 ? substr($clean, -10) : $clean;
            })
            ->flip()
            ->toArray();

        $now = now();
        $recordsToInsert = [];
        $seenInBatch = [];

        foreach ($validRows as $item) {
            $m = $item['mobile'];
            if (isset($existingMobiles[$m]) || isset($seenInBatch[$m])) {
                $this->skippedCount++;
                continue;
            }

            $seenInBatch[$m] = true;
            $recordsToInsert[] = [
                'name'           => $item['name'],
                'email'          => $item['email'],
                'mobile'         => $item['mobile'],
                'designation'    => $item['designation'],
                'location'       => $item['location'],
                'created_by'     => $this->userId,
                'is_amarjeet_sir'=> 1,
                'created_at'     => $now,
                'updated_at'     => $now,
            ];
        }

        if (!empty($recordsToInsert)) {
            NewImportCandidate::insert($recordsToInsert);
            $this->importedCount += count($recordsToInsert);
        }
    }
}
