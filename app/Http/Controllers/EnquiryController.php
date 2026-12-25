<?php

namespace App\Http\Controllers;

use App\Models\Enquiry;
use App\Models\EnquiryRemark;
use App\Models\EnquiryStatus;
use Illuminate\Http\Request;
use Auth;

class EnquiryController extends Controller
{

    public function enquiryChangeStatus(Request $request)
    {
        $enquiry_id = $request->id;
        $statuss = EnquiryStatus::get();
        $enquiry = Enquiry::find($enquiry_id);
        $remarks = EnquiryRemark::where('enquiry_id', $enquiry_id)->where('created_by', Auth::user()->id)->where('project_name', 'whiteforce')->get();
        return view('enquiry_remark.remark', compact('remarks', 'statuss', 'enquiry_id', 'enquiry'));
    }

    public function saveStatus(Request $request)
    {
        $request->validate([
            'id' => 'required',
            'remark' => 'required'
        ]);
        $enq =  new EnquiryRemark();
        $enq->enquiry_id = $request->id;
        $enq->created_by = Auth::user()->id;
        $enq->remark = $request->remark;
        $enq->save();
        if ($enq->save()) {
            $enquiry = Enquiry::findOrFail($request->id);
            $enquiry->status = $enquiry->status == 1 ? 0 : 1;
            $enquiry->save();
        }
        return back()->with('success', 'Status updated with remark!');
    }

    public function storeRemark(Request $request)
    {
        $remark = new EnquiryRemark();
        $remark->enquiry_id = $request->enquiry_id;
        $remark->created_by = Auth::user()->id;
        $remark->remark = $request->remark;
        $remark->project_name = 'whiteforce';
        $remark->save();

        if ($remark->save()) {
            $enquiry = Enquiry::findOrFail($request->enquiry_id);
            $enquiry->status = $request->status;
            $enquiry->save();
        }

        $image = Auth::user()->profile_image
            ? url(Auth::user()->profile_image)
            : url('default-user.jpg');

        return response()->json([
            'status' => true,
            'remark' => $request->remark,
            'user'   => Auth::user()->name,
            'time'   => now()->format('d,M Y / h:i A'),
            'image'  => $image
        ]);
    }
}
