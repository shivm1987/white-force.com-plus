<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Candidate;
use Illuminate\Support\Facades\Auth;
use App\Models\LeadGenerate;

class LeadController extends Controller
{


    public function generateLead()
    {
        return view('partner.lead.lead_generate');
    }


    public function generateLeadStore(Request $request)
    {
        $request->validate([
            'name'              => 'required|string|max:255',
            'email'             => 'required|email|max:255',
            'mobile'            => 'required|string|max:20',
            'experience'        => 'nullable',
            'current_salary'    => 'nullable',
            'expected_salary'   => 'nullable',
            'current_company'   => 'nullable|string|max:255',
            'current_title'     => 'nullable|string|max:255',
        ]);

        Candidate::create([
            'name'              => $request->name,
            'email'             => $request->email,
            'mobile'            => $request->mobile,
            'experience'        => $request->has('experience') ? 'yes' : 'no',
            'total_experience'  => $request->filled('experience') ? $request->experience : null,
            'current_salary'    => $request->filled('current_salary') ? $request->current_salary : null,
            'expected_salary'   => $request->filled('expected_salary') ? $request->expected_salary : null,
            'current_company'   => $request->filled('current_company') ? $request->current_company : null,
            'current_title'     => $request->filled('current_title') ? $request->current_title : null,
            'created_by'         => Auth::id(),
            'software_category' => Auth::user()->software_category ?? null,
            'added_from'        => 'self',
            'skills'            => $request->skills,
        ]);

        return back()->with('message', 'Lead generated successfully!');
    }


    public function allottedToOther(Request $request)
    {
        $request->validate([
            'ids'        => 'required|array|min:1',
            'ids.*'      => 'required|integer|distinct',
            'allotted_to' => 'required|integer|exists:users,id',
        ]);

        try {
            $user = Auth::user();
            foreach ($request->ids as $id) {
                LeadGenerate::create([
                    'wira_call_histories_id' => $request->wira_call_histories_id ?? null,
                    'candidate_id'           => $id,
                    'added_by'               => Auth::id(),
                    'alloted_to'             => $request->allotted_to,
                    'software_category'      => $user->software_category ?? null,
                    'lead_type'              => empty($request->wira_call_histories_id) ? 'self' : 'ai',
                ]);
            }
            return response()->json([
                'status'  => true,
                'message' => 'Candidates successfully allotted to selected user.'
            ]);
        } catch (\Exception $e) {
            \Log::error('Allotted to other error: ' . $e->getMessage());
            return response()->json([
                'status'  => false,
                'message' => 'Unable to allot candidates.',
                'redirect' => route('wira.ai.alloted_calls')
            ], 500);
        }
    }
}
