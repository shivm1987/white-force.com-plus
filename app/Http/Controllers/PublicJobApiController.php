<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class PublicJobApiController extends Controller
{
    public function getPositionList(Request $request)
    {
        try {
            $page = (int) $request->get('page', 1);
            $limit = (int) $request->get('limit', 50);
            // ---- Filters ----
            $positionName = $request->get('position_name', '');
            $states = $request->get('states', '');
            $city = $request->get('city', '');
            // ---- Base Query ----
            $query = \DB::table('positions')
                ->select(
                    'position_name',
                    'openings',
                    'countries AS country',
                    'states',
                    'city',
                    'job_description',
                    'skill_set',
                    'min_year_exp',
                    'max_year_exp',
                    'edu_qualification',
                    'specification',
                    'min_salary',
                    'max_salary',
                    'salary_type',
                    'job_type',
                    'industry'
                )
                ->where('is_active', 1)
                ->where('is_close', 0)->where('is_hold', 0);
            // ---- Individual Filters ----
            if ($positionName !== '') {
                $query->where('position_name', 'LIKE', "%{$positionName}%");
            }

            if ($states !== '') {
                $query->where('states', 'LIKE', "%{$states}%");
            }

            if ($city !== '') {
                $query->where('city', 'LIKE', "%{$city}%");
            }

            // ---- Total Count ----
            $total = $query->count();

            // ---- Pagination ----
            $positions = $query->orderBy('created_at', 'desc')
                ->skip(($page - 1) * $limit)
                ->take($limit)
                ->get();

            // ---- Response Data ----
            $data = [
                'positions' => $positions,
                'pagination' => [
                    'current_page' => $page,
                    'per_page' => $limit,
                    'total' => $total,
                    'last_page' => ceil($total / $limit),
                ],
            ];
            return response()->json([
                'status' => true,
                'message' => 'Position list retrieved successfully',
                'data' => $data
            ], 200);
            // return $this->successResponse($data, 'Position list retrieved successfully');

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to get position list',
                'error' => $e->getMessage()
            ], 500);
            // return $this->errorResponse('Failed to get position list', $e->getMessage());
        }
    }
    public function generateApiKey(Request $request)
    {
        $request->validate([
            'client_name' => 'required|string'
        ]);
        $key = Str::random(40);
        $apiKey = DB::table('job_api_authorization')->insert([
            'client_name' => $request->client_name ,
            'api_key' => $key,
            'is_active' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        return response()->json([
            'status' => true,
            'message' => 'API Key Generated Successfully',
            'api_key' => $key
        ]);
    }

}
