<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Target;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Pipeline;
use App\Models\MinutesOfMeeting;

class WeeklyAchivementController extends Controller
{
   public function weeklyAchivement(){
    try{
        $month = Carbon::now()->month;
        // $month = 11;
        $year = Carbon::now()->year;
        $days = Carbon::now()->daysInMonth;
        $week =  floor($days / 7);
        $poorWeek = floor($days % 7);
        $parent = User::find(Auth::user()->id);

        $allChilds = $parent->descendantIds();
        array_unshift($allChilds, (int)$parent->id);

        $targetSum = Target::whereIn('user_id', $allChilds)->where('month',$month)->where('year',$year)->where('software_category',Auth::user()->software_category)->sum('target');

        $perDaytarget = floor($targetSum / $days);

        $perWeekTarget = floor($targetSum / $week);
        $poorWeekTarget = floor($targetSum % $week);

        $now = Carbon::now();
        $currentWeekStart = $now->startOfWeek(Carbon::MONDAY)->copy(); // Current week start (Monday)
        $currentWeekEnd = $now->endOfWeek(Carbon::SUNDAY)->copy();
        $weekDates = [];
        $currentWeekJoined = [];
        $currentDate = $currentWeekStart->copy();

        while ($currentDate->lte($currentWeekEnd)) {
            $weekDates[] = $currentDate->toDateString(); // Add all dates of the current week
            $currentDate->addDay();
        }

        $filteredCandidates = Pipeline::whereIn('created_by', $allChilds)
            ->where('software_category', Auth::user()->software_category)
            ->where('stage', 'joined')
            ->whereBetween('joining_date', [$currentWeekStart, $currentWeekEnd])
            ->whereMonth('joining_date', $month);

        if (Auth::user()->software_category == 'onrole') {
            $currentWeekJoined = $filteredCandidates->sum('offerd_ctc');
        } else {
            $currentWeekJoined = $filteredCandidates->count();
        }

        return response()->json([
            "month" => $month,
            "weekTarget" => $perDaytarget * 7,
            "poorWeek" => $poorWeekTarget,
            "weekDates" => $weekDates,
            "targetAll" => $targetSum,
            "currentWeekJoined" => $currentWeekJoined,
        ]);
    }catch(\Exception $e){
        return response()->json(["error"=>$e->getMessage()]);
    }
   }

   public function momForm(Request $request){
    try{
        $user = Auth::user()->id;
        $allParents = getAllParentRollWise();
        return view('pages.monthly_target.mom',get_defined_vars());
    }catch(\Exception $e){
        return response()->json(["error"=>$e->getMessage()]);
    }
   }

   public function momSave(Request $request){
    try{
        foreach($request->tasks as $task){
            $meeting = new MinutesOfMeeting();
            $meeting->created_by = $request->user ?? '';
            $meeting->tasks = $task ?? '';
            $meeting->assign_ids = $request->manager ?? '';
            $meeting->month = Carbon::now()->month;
            $meeting->year = Carbon::now()->year;
            $meeting->save();
        }
        return back()->with('success','Tasks Saved Successfully');
    }catch(\Exception $e){
        return response()->json(["error"=>$e->getMessage()]);
    }
   }

   public function momTasks(Request $request){
    try{
        $tasks = MinutesOfMeeting::orderBy('id','DESC')->where('month',Carbon::now()->month)->where('year',Carbon::now()->year);
        if(Auth::user()->role == 'admin'){
            $tasks = $tasks->get();
        }else{
            $tasks = $tasks->where('assign_ids',Auth::user()->id)->get();
        }
        return response()->json(["tasks"=>$tasks]);
    }catch(\Exception $e){
        return response()->json(["error"=>$e->getMessage()]);
    }
   }


   public function momTasksComplete(Request $request){
    try{
        $tasks = MinutesOfMeeting::find($request->id);
        $tasks->is_complete = 1;
        $tasks->save();
        return response()->json(["success" =>"completed"]);
    }catch(\Exception $e){
        return response()->json(["error"=>$e->getMessage()]);
    }
   }
}
