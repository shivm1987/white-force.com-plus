<?php

namespace App\Imports;

use App\Models\NsdcEnquiry;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;

class NSDCDataImport implements ToModel, WithStartRow
{
    public function startRow(): int
    {
        return 2; // Start importing from the second row
    }

    public function model(array $row)
    {

        if (empty($row[1]) || empty($row[2]) || empty($row[3])) {
            return null;
        }
       
        $exists = NsdcEnquiry::where('contact', $row[3])
            ->where('added_by', Auth::user()->id)
            ->exists();
        if ($exists) {
            return null;
        }

        if (!empty($row[1])) {
            $status = 0;
            if ($row[6] == 'Not-Interested') {
                $status = 3;
            } elseif ($row[6] == 'Hot') {
                $status = 4;
            } elseif ($row[6] == 'Close') {
                $status = 5;
            } elseif ($row[6] == 'Positive') {
                $status = 6;
            } elseif ($row[6] == 'Intrested') {
                $status = 7;
            } elseif ($row[6] == 'NotConnected') {
                $status = 8;
            } elseif ($row[6] == 'Onboarded') {
                $status = 2;
            }
            // Return the model instance

            $data = [
                'name' => $row[1],
                'whatsappNumber' => $row[3],
                'number' => auth()->user()->contact
            ];

            sendWhatsappNscdMessage($data);


            return new NsdcEnquiry([
                'name' => $row[1],
                'email' => $row[2],
                'contact' => $row[3],
                'education' => $row[4],
                'course' => $row[5],
                'status' => $status, // Use mapped status
                'enquiry_from' => $row[7],
                'added_by' => Auth::user()->id,
            ]);
        }
    }
}
