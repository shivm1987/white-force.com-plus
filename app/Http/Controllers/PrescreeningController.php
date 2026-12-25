<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Http;

use App\Models\Position;
use App\Models\Candidate;
use Illuminate\Http\JsonResponse;

class PrescreeningController extends Controller
{
    /**
     * Success response function (200)
     *
     * @param mixed $data
     * @param string $message
     * @return JsonResponse
     */
    protected function successResponse($data = null, string $message = 'Success'): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
            'timestamp' => now()->toISOString()
        ], 200);
    }

    /**
     * Error response function (500)
     *
     * @param string $message
     * @param mixed $errors
     * @return JsonResponse
     */
    protected function errorResponse(string $message = 'Error occurred', $errors = null): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'errors' => $errors,
            'timestamp' => now()->toISOString()
        ], 500);
    }

    // public function preScreeningDetails($candidate_id, $position_id)
    // {
    //     try {
    //         $candidate_id = decrypt($candidate_id);
    //         $position_id = decrypt($position_id);
    //         $candidate = Candidate::find($candidate_id);
    //         if (!$candidate) {
    //             return $this->errorResponse('Failed to fetch pre-screening details', 'Candidate not found');
    //         }

    //         $position = Position::find($position_id);
    //         if (!$position) {
    //             return $this->errorResponse('Failed to fetch pre-screening details', 'Position not found');
    //         }
    //         if (!empty($position->jd_json)) {
    //             $jdJson = json_decode($position->jd_json, true);
    //         } else {
    //             $jdJson = [
    //                 "job_title" => $position->position_name,
    //                 "industry" => $position->industry,
    //                 "skills" => $position->skill_set ? json_decode($position->skill_set, true) : [],
    //                 "experience" => ($position->min_year_exp ?? 0) . "-" . ($position->max_year_exp ?? 0) . " years",
    //                 "education" => [
    //                     [
    //                         "education_type" => $position->edu_qualification,
    //                         "education_name" => $position->specification,
    //                     ]
    //                 ],
    //                 "location" => [
    //                     "country" => $position->countries,
    //                     "state" => $position->states,
    //                     "city" => $position->city,
    //                     "postal_code" => $position->postal_code,
    //                 ],
    //                 "job_description" => strip_tags($position->job_description),
    //                 "gender" => $position->gender,
    //             ];
    //         }
    //         if (!empty($candidate->resume_parser_json)) {
    //             $resumeJson = json_decode($candidate->resume_parser_json, true);
    //         } else {
    //             $resumeJson = [
    //                 "full_name" => $candidate->name,
    //                 "contact" => $candidate->mobile,
    //                 "email" => $candidate->email,
    //                 "experience" => $candidate->experience,
    //                 "industry" => $candidate->industry,
    //                 "skills" => $candidate->skills ? json_decode($candidate->skills, true) : [],
    //                 "experience_details" => [
    //                     [
    //                         "company_name" => $candidate->current_company,
    //                         "role" => $candidate->current_title,
    //                         "industry" => $candidate->industry,
    //                     ]
    //                 ],
    //                 "education" => [
    //                     [
    //                         "education_type" => $candidate->highest_qualification_type,
    //                         "education_name" => $candidate->highest_qualification,
    //                         "education_year" => $candidate->highest_qualification_year,
    //                     ]
    //                 ],
    //                 "location" => [
    //                     "country" => $candidate->country,
    //                     "state" => $candidate->state,
    //                     "city" => $candidate->city,
    //                     "postal_code" => $candidate->pin_code,
    //                     "address" => $candidate->address,
    //                 ]
    //             ];
    //         }
    //         $data = [
    //             'candidate_data' => $resumeJson,
    //             'position_data' => $jdJson
    //         ];
    //         return $this->successResponse($data, 'Pre-screening details retrieved successfully');
    //     } catch (\Exception $e) {
    //         return $this->errorResponse('Failed to fetch pre-screening details', $e->getMessage());
    //     }
    // }
    public function preScreeningDetails($prescreeningId)
    {
        try {
           $prescreeningId = $prescreeningId;
        //    $prescreeningId = decrypt($prescreeningId);

            $prescreeningData = \App\Models\AiPrescreening::find($prescreeningId);
            if (!$prescreeningData) {
                return $this->errorResponse('Failed to fetch AI pre-screening details', 'Pre-screening data not found');
            }

            $candidate = Candidate::find($prescreeningData->candidate_id);
            if (!$candidate) {
                return $this->errorResponse('Failed to fetch pre-screening details', 'Candidate not found');
            }

            $position = Position::find($prescreeningData->position_id);
            if (!$position) {
                return $this->errorResponse('Failed to fetch pre-screening details', 'Position not found');
            }

            // JD JSON
            if (!empty($position->jd_json)) {
                $jdJson = json_decode($position->jd_json, true);
            } else {
                $jdJson = [
                    "job_title" => $position->position_name,
                    "industry" => $position->industry,
                    "skills" => $position->skill_set ? json_decode($position->skill_set, true) : [],
                    "experience" => ($position->min_year_exp ?? 0) . "-" . ($position->max_year_exp ?? 0) . " years",
                    "education" => [
                        [
                            "education_type" => $position->edu_qualification,
                            "education_name" => $position->specification,
                        ]
                    ],
                    "location" => [
                        "country" => $position->countries,
                        "state" => $position->states,
                        "city" => $position->city,
                        "postal_code" => $position->postal_code,
                    ],
                    "job_description" => strip_tags($position->job_description),
                    "gender" => $position->gender,
                ];
            }

            // Resume JSON
            if (!empty($candidate->resume_parser_json)) {
                $resumeJson = json_decode($candidate->resume_parser_json, true);
            } else {
                $resumeJson = [
                    "full_name" => $candidate->name,
                    "contact" => $candidate->mobile,
                    "email" => $candidate->email,
                    "experience" => $candidate->experience,
                    "industry" => $candidate->industry,
                    "skills" => $candidate->skills ? json_decode($candidate->skills, true) : [],
                    "experience_details" => [
                        [
                            "company_name" => $candidate->current_company,
                            "role" => $candidate->current_title,
                            "industry" => $candidate->industry,
                        ]
                    ],
                    "education" => [
                        [
                            "education_type" => $candidate->highest_qualification_type,
                            "education_name" => $candidate->highest_qualification,
                            "education_year" => $candidate->highest_qualification_year,
                        ]
                    ],
                    "location" => [
                        "country" => $candidate->country,
                        "state" => $candidate->state,
                        "city" => $candidate->city,
                        "postal_code" => $candidate->pin_code,
                        "address" => $candidate->address,
                    ]
                ];
            }

            $data = [
                'candidate_data' => $resumeJson,
                'position_data' => $jdJson
            ];

            return $this->successResponse($data, 'Pre-screening details retrieved successfully');

        } catch (\Exception $e) {
            return $this->errorResponse('Failed to fetch AI pre-screening details', $e->getMessage());
        }
    }

}