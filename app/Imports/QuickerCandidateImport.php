<?php

namespace App\Imports;
use App\Models\Candidate;
use Illuminate\Support\Collection;
// use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Facades\Auth;
use App\helper;


class QuickerCandidateImport implements ToModel{
    private $firstRow = true;

    /**
    * @param Collection $collection
    */
    public function model(array $row)
    {
        if ($this->firstRow) {
            $this->firstRow = false;
            return null;
        }
        $candidate=new Candidate([
            'name' => $row[0],
            'email' => $row[1],
            'mobile' => $row[2],
            'current_title' => $row[3],
            'current_company' => $row[4],
            'current_title' => $row[17],
            'current_location' => $row[5],
            'preferred_location' => $row[8],
            'country' => 'India',
            'city' => $row[4],
            'highest_qualification' => $row[11],
            'total_experience' => $row[19],
            'salary_type' => 'Inr',
            'current_salary	' => (int)$row[10] * 12,
            'industry' => $row[17],
            'languages' => $row[12],
            'source' => 'Quicker',
        ]);
        $candidate->created_by=Auth::user()->id;
        $candidate->software_category=Auth::user()->software_category??'onrole';
        return $candidate;
    }
}
