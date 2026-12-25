<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class NsdcCandidateDataImport implements ToCollection, WithHeadingRow, WithChunkReading
{
    public $importedCount = 0;
    public $skippedCount = 0;
    private $userId;

    public function __construct($userId = null)
    {
        $this->userId = $userId ?: (Auth::id() ?? 1);
    }

    public function chunkSize(): int
    {
        return 1000;
    }

    private function getField(array $row, array $keys, $default = null)
    {
        foreach ($keys as $k) {
            if (array_key_exists($k, $row) && $row[$k] !== null && trim((string)$row[$k]) !== '') {
                return trim((string)$row[$k]);
            }
        }
        return $default;
    }

    public function collection(Collection $rows)
    {
        $records = [];
        $now = date('Y-m-d H:i:s');

        foreach ($rows as $row) {
            $rowArr = $row->toArray();

            $code = $this->getField($rowArr, ['code', 'candidate_code', 'candidatecode', 'id_code']);
            $name = $this->getField($rowArr, ['name', 'candidate_name', 'candidatename', 'full_name', 'fullname']);
            $ekyc = $this->getField($rowArr, ['ekyc_completed', 'ekyc', 'ekyccompleted', 'e_kyc_completed', 'e_kyc']);
            $email = $this->getField($rowArr, ['email', 'email_id', 'emailid', 'mail']);
            $mobile = $this->getField($rowArr, ['mobile', 'mobile_no', 'mobileno', 'contact', 'contact_no', 'phone', 'phone_no', 'phone_number']);
            $gender = $this->getField($rowArr, ['gender', 'sex']);
            $age = $this->getField($rowArr, ['age']);
            $beneficiaryStatus = $this->getField($rowArr, ['beneficiary_id_status', 'beneficiary_status', 'beneficiaryidstatus', 'beneficiary_id', 'beneficiarystatus']);
            $state = $this->getField($rowArr, ['state']);
            $district = $this->getField($rowArr, ['district']);
            $city = $this->getField($rowArr, ['city', 'location']);
            $address = $this->getField($rowArr, ['address', 'full_address', 'candidate_address']);
            $pincode = $this->getField($rowArr, ['pincode', 'pin_code', 'pin', 'postal_code', 'postalcode']);
            $profileCompletion = $this->getField($rowArr, ['profile_completion', 'profile_completion_can_be_incompletecomplete', 'profilecompletion', 'completion_status', 'profile_status']);
            $eduType = $this->getField($rowArr, ['education_type', 'educationtype', 'edu_type', 'education']);
            $eduName = $this->getField($rowArr, ['education_name', 'educationname', 'edu_name', 'course', 'qualification', 'degree']);

            $cleanMobile = preg_replace('/[^0-9]/', '', (string)$mobile);
            $standardMobile = strlen($cleanMobile) >= 10 ? substr($cleanMobile, -10) : $cleanMobile;

            // Skip if completely empty row or no contact
            if (empty($code) && empty($name) && empty($standardMobile)) {
                $this->skippedCount++;
                continue;
            }

            // Duplicate prevention by mobile or code
            $isDuplicate = false;
            if (!empty($standardMobile)) {
                if (isset($seenMobiles[$standardMobile])) {
                    $isDuplicate = true;
                } else {
                    $seenMobiles[$standardMobile] = true;
                    $existsInDb = DB::table('nsdc_candidate_data')
                        ->where('mobile', 'LIKE', '%' . $standardMobile)
                        ->exists();
                    if ($existsInDb) {
                        $isDuplicate = true;
                    }
                }
            } elseif (!empty($code)) {
                if (isset($seenCodes[$code])) {
                    $isDuplicate = true;
                } else {
                    $seenCodes[$code] = true;
                    $existsInDb = DB::table('nsdc_candidate_data')->where('code', $code)->exists();
                    if ($existsInDb) {
                        $isDuplicate = true;
                    }
                }
            }

            if ($isDuplicate) {
                $this->skippedCount++;
                continue;
            }

            $records[] = [
                'code' => $code,
                'name' => $name,
                'ekyc_completed' => $ekyc,
                'email' => $email,
                'mobile' => $standardMobile ?: $mobile,
                'gender' => $gender,
                'age' => $age,
                'beneficiary_id_status' => $beneficiaryStatus,
                'state' => $state,
                'district' => $district,
                'city' => $city,
                'address' => $address,
                'pincode' => $pincode,
                'profile_completion' => $profileCompletion,
                'education_type' => $eduType,
                'education_name' => $eduName,
                'created_by' => $this->userId,
                'created_at' => $now,
                'updated_at' => $now,
            ];

            $this->importedCount++;
        }

        if (! empty($records)) {
            // High-speed chunk insert into database (500 rows per batch)
            foreach (array_chunk($records, 500) as $chunk) {
                DB::table('nsdc_candidate_data')->insert($chunk);
            }
        }
    }
}
