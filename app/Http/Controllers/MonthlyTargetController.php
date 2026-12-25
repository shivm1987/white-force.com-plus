<?php

namespace App\Http\Controllers;

use App\Models\MonthlyTarget;
use App\Models\Target;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MonthlyTargetController extends Controller
{

    function target(Request $request){
        if(Auth::user()->role == 'admin'){
            $users = User::where(['role' => 'senior_manager', 'software_category'=> Auth::user()->software_category ??'onrole'])->where('is_active', 1)->get();
        }else{
            $users = User::where(['role' =>Auth::user()->role, 'software_category'=> Auth::user()->software_category ??'onrole','id'=>Auth::user()->id])->where('is_active', 1)->get();
        }
        return view('pages.monthly_target.userTarget', compact('users'));
    }
    function teamTarget($manager, Request $request){
        $managerId = $manager;
        $team = User::with('descendants', 'targets')->find($manager);
        $month = $request->month ?? date('m');
        $year = $request->year ?? date('Y');
        $current_user = Auth::user()->id;
        $isTarget = MonthlyTarget::where('user_id',$current_user)
        ->whereMonth('created_at', $month)
        ->whereYear('created_at', $year)
        ->orderBy('id','DESC')
        ->first();
        // return $isTarget;
        if(isset($isTarget->is_assigned)){
            $buttonShowStatus = $isTarget->is_assigned == 0 ? false : true;
        }else{
            $buttonShowStatus = false;
        }

        return view('pages.monthly_target.managerTeamTarget', compact('team', 'buttonShowStatus', 'month', 'managerId', 'year'));
    }

    function saveUserTarget(Request $request){

        $team_member = array_keys($request->all());
        $month = date('m');
        foreach ($team_member as $team) {
            $teamid = (explode("_", $team)[1]);

            if (is_numeric($teamid)) {
                $check = MonthlyTarget::where(['user_id' => $teamid, 'month' => $month])->first();
                if($check){
                    $target_one = MonthlyTarget::find($check->id);
                }else{
                    $target_one = new MonthlyTarget();
                }
                $target_one->user_id = $teamid;
                $target_one->target = $request['target_' . $teamid];
                $target_one->month = $month;
                $target_one->quarter = ceil(date('n', time()) / 3);
                $target_one->year = date('Y');
                $target_one->is_assigned = 1;
                $target_one->software_category = Auth::user()->software_category;
                $target_one->save();
            }
        }
        return back()->with('success','Target saved successfully..');
    }
}
