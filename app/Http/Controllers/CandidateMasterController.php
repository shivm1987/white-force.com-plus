<?php

namespace App\Http\Controllers;

use App\Models\AppUser;
use App\Models\Candidate;
use App\Models\Client;
use App\Models\Event;
use App\Models\Position;
use App\Models\Pipeline;
use App\Models\ClientAllotment;
use App\Models\TempBulkParsedResume;
use App\Models\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Source;
use App\Exports\CandidateExport;
use Maatwebsite\Excel\Facades\Excel;

class CandidateMasterController extends Controller
{
    function dashboard(){
    //    try{

    //     $rec = TempBulkParsedResume::where('status', 0)->get();

    //     return $rec;





        $currentUser = Auth::user()->id;
        $date = Carbon::now();
        $currentMonth = $date->format('F');
        $currentDate = $date->format('Y-m-d');
        $pastDate = $date->subDays(90);
        $pastDate = $pastDate->format('Y-m-d');

        // $currentUser = User::find($currentUser);
        // $childUsers = $currentUser->descendantIds();
        // $users = User::whereIn('id', $childUsers)->get();
        // array_unshift($childUsers, $currentUser->id);


        // Events

        $events = Event::whereDate('date', '=', date('Y-m-d'))->get();

        date_default_timezone_set('Asia/Kolkata'); // Set the timezone to India (Asia/Kolkata)

        $currentHour = date('G');
        if ($currentHour >= 0 && $currentHour <= 12
        ) {
            $greeting = 'Good morning!!';
        } elseif ($currentHour >= 12 && $currentHour < 16) {
            $greeting = 'Good Afternoon!!';
        } elseif ($currentHour >= 16 && $currentHour < 19) {
            $greeting = 'Good evening!!';
        } elseif ($currentHour >= 19 && $currentHour < 24){
            $greeting = 'Good night! - Tata Bye-Bye';
        }



        $totalClients = Client::where('is_active', 1)->count();

        $totalPositions = Position::where('is_active', 1)->count();

        // $totalCandidates = Candidate::count();
        // return $totalCandidates;
        // Get counts for open and close positions
        $totalClosePosition = Position::where('is_close', 1)->count();
        $totalOpenPosition = $totalPositions - $totalClosePosition;


// Return results in an associative array

        // $onroleCandidates = Candidate::where('software_category', 'onrole')->count();
        // return $onroleCandidates;
        // $offroleCandidates = Candidate::where('software_category', 'offrole')->count();
        // return $offroleCandidates;
        // $franchiseCandidates = Candidate::whereIn('software_category', ['franchise-onrole', 'franchise-offrole'])->count();
        $totalHappiestUser =  AppUser::count();
    //    return $totalHappiestUser;

        // $total_extension_candidate = Candidate::where(['added_from'=>'extension'])->count();

        // $total_email_sync = Candidate::where(['added_from'=>'email'])->count();


        // $onrole_extension_candidate = Candidate::where(['software_category'=> 'onrole','added_from'=>'extension'])->count();
        // $offrole_extension_candidate = Candidate::where(['software_category'=> 'offrole','added_from'=>'extension'])->count();
        // $franchise_extension_candidate = Candidate::where(['software_category'=> 'franchise-onrole','added_from'=>'extension'])->count();



        // $onrole_emailSync_candidate = Candidate::where(['software_category'=> 'onrole','added_from'=>'email'])->count();
        // $offrole_emailSync_candidate = Candidate::where(['software_category'=> 'offrole','added_from'=>'email'])->count();
        // $franchise_emailSync_candidate = Candidate::where(['software_category'=> 'franchise-onrole','added_from'=>'email'])->count();

        return view('candidate-master.dashboard', compact('greeting', 'currentMonth', 'events', 'currentUser', 'pastDate', 'currentDate', 'totalClients', 'totalPositions', 'totalHappiestUser','totalClosePosition','totalOpenPosition'));

    }



    public function getAllCandidateCount(){
        try{
            $totalCandidates = Candidate::count();
            return $totalCandidates;
        }
        catch(Exception $e){
            return $e->getMessage();
        }

   }
    public function onroleAllCandidateCount(){
        try{
            $onroleCandidates = DB::table('candidates')->where('software_category', 'onrole')->count();
            return $onroleCandidates;
        }
        catch(Exception $e){
            return $e->getMessage();
        }

   }
    public function offroleAllCandidateCount(){
        try{
            $offroleCandidates = DB::table('candidates')
            ->where('software_category', 'offrole')
            ->count();
            return $offroleCandidates;
        }
        catch(Exception $e){
            return $e->getMessage();
        }

   }
    public function franchiseAllCandidateCount(){
        try{
            $franchiseCandidates = candidate::whereIn('software_category', ['franchise-onrole', 'franchise-offrole'])
            ->count();

            return  $franchiseCandidates;
        }
        catch(Exception $e){
            return $e->getMessage();
        }

   }

   public function happiestAllCandidateCount(){
        try{
            $happiestCandidates = candidate::where('software_category', 'candidates-master')
            ->count();

            return  $happiestCandidates;
        }
        catch(Exception $e){
            return $e->getMessage();
        }
    }
    public function totalExtensionCandidateCount(){
       try
       {
           $total_extension_candidate = DB::table('candidates')->where('added_from','extension')->count();
           return  $total_extension_candidate;
       }
       catch(Exception $e)
       {
            return $e->getMessage();
       }
   }
    public function onroleExtensionCandidateCount(){
        try{
            $onrole_extension_candidate = DB::table('candidates')
            ->where('software_category','onrole')
            ->where('added_from','extension')
            ->count();
                      return  $onrole_extension_candidate;
           }

        catch(Exception $e){
            return $e->getMessage();
        }
    }
    public function offroleExtensionCandidateCount(){
        try{
            $offrole_extension_candidate = DB::table('candidates')
            ->where('software_category', 'offrole')
            ->where('added_from', 'extension')
            ->count();
            return  $offrole_extension_candidate;
        }
        catch(Exception $e){
            return $e->getMessage();
        }

   }
    public function franchiseExtensionCandidateCount(){
        try{
            $franchise_extension_candidate = DB::table('candidates')
            ->where('software_category', 'franchise-onrole')
            ->where('added_from', 'extension')
            ->count();
            return  $franchise_extension_candidate;
        }
        catch(Exception $e){
            return $e->getMessage();
        }

   }
    public function totalEmailSyncCandidateCount(){
        try{
            $total_email_sync = DB::table('candidates')
            ->where('added_from', 'email')
            ->count();
            return  $total_email_sync;
        }
        catch(Exception $e){
            return $e->getMessage();
        }

   }
    public function onroleEmailSyncCandidateCount(){
        try{
            $onrole_emailSync_candidate = DB::table('candidates')
            ->where('software_category', 'onrole')
            ->where('added_from', 'email')
            ->count();
            return  $onrole_emailSync_candidate;
        }
        catch(Exception $e){
            return $e->getMessage();
        }

   }
    public function offroleEmailSyncCandidateCount(){
        try{
            $offrole_emailSync_candidate = DB::table('candidates')
            ->where('software_category', 'offrole')
            ->where('added_from', 'email')
            ->count();
            return  $offrole_emailSync_candidate;
        }
        catch(Exception $e){
            return $e->getMessage();
        }

   }
    public function franchiseEmailSyncCandidateCount(){
        try{
            $franchise_emailSync_candidate = candidate::where(['software_category'=>'franchise-onrole','added_from'=> 'email']) ->count();
            //    ->where('added_from', 'email')

                return  $franchise_emailSync_candidate;
        }
        catch(Exception $e){
            return $e->getMessage();
        }

   }

   public function getQuarterWiseCandidateCount($quarter){
        try {
            $months = getQuarterMonths($quarter);
            $quarterMonths = array_flip($months);
            $quarterCandidates = Candidate::whereYear('created_at', date('Y'))
                                ->whereIn(DB::raw('MONTH(created_at)'), $quarterMonths)
                                ->count();
            return $quarterCandidates;
        }catch(Exception $e){
            return $e->getMessage();
        }
   }


   public function extensionReport(){
    $software_category = CATEGORIES();
    $allParents = ["Select Category"];
    // return getAllChildrenRollWise(56);
    $sources = Source::where('extension_created', 1)->get();
    return view('candidate-master.master_extension_report', compact('allParents', 'sources','software_category'));
   }

   public function getSoftwareCategoryParent($category = 'onrole'){
    $user = User::with('descendants')->where('software_category',$category)->get();

    $html = null;
    foreach($user as $name){
        $html .= '<option value='.$name->id.'>'.$name->name.'</option>';
    }
    return $html;
   }

   public function getSoftwareCategoryChild($category){
    $current = User::find($category);
    $user = User::where('parent_id',$category)->get();
    $user = [$current,...$user];
    $html = null;
    $html .= '<option value="null">All</option>';
    foreach($user as $name){
        $html .= '<option value='.$name->id.'>'.$name->name.'</option>';
    }
    return $html;
   }

   public function extension_report_data(Request $request)
   {


       $sources = Source::where('extension_created', 1)->get();
       $roles = allRoles();


        if ($request->team === "null") {


            $parent = User::find($request->parent);
            $user_ids = $parent->descendantIds($request->category);
            array_unshift($user_ids, $request->parent);
        } else {
           $user_ids = [$request->team];
       }
       $users = User::whereIn('id', $user_ids)->select('id', 'name', 'role')->orderByRaw("FIELD(role, '" . implode("','", array_flip($roles)) . "')")->get();
       $source_wise_candidate = [];
       $all_candidates = Candidate::select('id', 'added_from', 'source', 'created_by', 'created_at', 'software_category')->where('added_from', 'extension')->where('software_category', $request->category);
       if (!empty($request->from_date) && !empty($request->to_date)) {
           $all_candidates = $all_candidates->whereBetween('created_at', [$request->from_date . ' 00:00:00', $request->to_date . ' 23:59:59']);
       }
       $all_candidates = collect($all_candidates->get());
       foreach ($users as $user) {
           $candidatesCountBySource = $all_candidates->where('created_by', $user->id)->groupBy('source')
               ->map(function ($groupedCandidates) {
                   return $groupedCandidates->count();
               });
           if ($candidatesCountBySource->isNotEmpty()) {
               $source_wise_candidate[$user->id] = $candidatesCountBySource;
           }
       }
       $all_total = 0;
       $all_src_totals = [];
       return view('reports.chrome_extension_report_data', compact('sources', 'users', 'source_wise_candidate', 'all_total'));
   }

   public function allClientsView(Request $request){
    $showClient = true;
    $category = $request->category ?? "onrole";
    $c = $category;
        if(in_array($category, FRANCHISE_CATEGORY())){
            if(in_array(Auth::user()->role,['manager', 'assistant_manager', 'talent_acquisition'])){
                $showClient = false;
            }
        }
        if($showClient){
        }else{
            return redirect('dashboard')->with('error', 'Not Authorized');
        }



        $currentUser = User::find(Auth::user()->id);
        $childUsers = $currentUser->descendantIds();
        if (in_array(Auth::user()->role, ['manager', 'assistant_manager', 'talent_acquisition'])) {
            $getupperHierarchy = User::where('software_category', $category)->whereIn('role', ['business_head', 'general_manager'])->pluck('id')->toArray();
            array_push($getupperHierarchy, 1);
            $parentids = array_diff($currentUser->ascendantIds(), $getupperHierarchy);
            $childUsers = array_merge($childUsers, $parentids);
        }
        array_unshift($childUsers, $currentUser->id);
        $users = User::whereIn('id', $childUsers)->get();

        if (!empty($request->user)) {
            $allotted_clients = ClientAllotment::where('alloted_to', $request->user)->pluck('client_id')->toArray();
            $childUsers = [$request->user];
        } else {
            $allotted_clients = ClientAllotment::whereIn('alloted_to', $childUsers)->pluck('client_id')->toArray();
        }

        $clients = Client::where(function ($query) use ($childUsers, $allotted_clients) {
            $query->whereIn('created_by', $childUsers)
                ->orWhereIn('id', $allotted_clients);
        });

        $serch = $request->serch;
        if (!empty($serch)) {
            $clients = $clients->where('name', 'like', '%' . $serch . '%');
        }


        if($request->imp){
            $clients = $clients->where('is_imp',1);
        }

        $allClientCount =  $clients->where('software_category', $category)->count();
        $clients = $clients->where('is_active', 1)->orderBy("id", "desc")->where('software_category', $category)->with(['owner', 'hrs', 'position'])->paginate(30);
        $selectedUser = $request->user ?? '';
        $currentUser = Auth::user()->role;
        $manager_and_sm_list = getManagerAndSmList();
        $software_category = CATEGORIES();
        $date = Carbon::now();
        foreach($clients as $client){
            $position = Position::where('client_id',$client->id)->orderBy('id', 'DESC')->where('software_category', $category)->first();
            if ($position != null) {
                $lastDate = $position->created_at->format('Y-m-d') ?? '-';
                $difference = $date->diffInDays(Carbon::parse($lastDate));
                if ($difference >= 0 && $difference <= 90) {
                    $client['status'] = "hot";
                } elseif ($difference > 90 && $difference <= 180) {
                    $client['status'] = "cold";
                } elseif ($difference > 180) {
                    $client['status'] = "dead";
                }
            } else {
                $client['status'] = "dead";
            }
        }
        return view('candidate-master.master_client_list', compact('clients', 'users', 'selectedUser', 'currentUser', 'serch','childUsers','manager_and_sm_list','software_category','allClientCount','c'));
   }

   public function export()
   {
        $pipeline = Pipeline::where('stage','rejected')->pluck('candidate_id')->toArray();
       return Excel::download(new CandidateExport($pipeline), 'Rejected_candidate.xlsx');
   }

   public function candidateList(Request $request)
   {
        $all_ids = Candidate::where('is_active', 1)->orderBy('id', 'DESC')->limit(50)->pluck('id')->toArray();
        $twoDArray = array_chunk($all_ids, 10);
        $candidates = Candidate::with('createdBy')->where('is_active', 1);
       
        if ($request) {
            if (isset($request->name)) {
                $candidates = $candidates->where('name', 'LIKE', "%{$request->name}%")->get();
                return view('pages.candidate.candidate_list', compact('candidates', 'currentUser'));
            }
            if (isset($request->email)) {
                $candidates = $candidates->where('email', 'LIKE', "%{$request->email}%")->get();
                return view('pages.candidate.candidate_list', compact('candidates', 'currentUser'));
            }
            if (isset($request->designation)) {
                $candidates = $candidates->where('current_title', 'LIKE', "%{$request->designation}%")->get();
                return view('pages.candidate.candidate_list', compact('candidates', 'currentUser'));
            }

            if (isset($request->mobileNumber)) {
                $candidates = $candidates->where('mobile', 'LIKE', "%{$request->mobileNumber}%")->get();
                return view('pages.candidate.candidate_list', compact('candidates', 'currentUser'));

            }
            if (!empty($request->added_from)) {
                $candidates = $candidates->where('added_from', $request->added_from)->get();
                return view('pages.candidate.candidate_list', compact('candidates', 'currentUser'));
            }
            
            if (!empty($request->quarter)) {
                $months = getQuarterMonths($request->quarter);
                $quarterMonths = array_flip($months);
                $candidates = $candidates->whereYear('created_at', date('Y'))->whereIn(DB::raw('MONTH(created_at)'), $quarterMonths)->limit(25)->orderBy('id', 'desc')->get();
                $currentUser = Auth::user()->name ?? "";
                return view('pages.candidate.candidate_list', compact('candidates', 'currentUser'));
            }
            if($request->page){
                $collection = collect($twoDArray);
                if ($collection->has($request->page)) {
                $candidates = $candidates->orderBy('id', 'DESC')->whereIn('id',$twoDArray[$request->page])->get();
                $currentUser = Auth::user()->name;
                return view('pages.candidate.candidate_list', compact('candidates', 'currentUser'));
                }else{
                    return back();
                }
            }
            // $candidates = $candidates->orderBy('id', 'DESC')->limit(10)->get();
            $candidates = Candidate::whereIn('id', $twoDArray[0])->orderBy('id', 'desc')->get();
            $currentUser = Auth::user()->name ?? "";
            return view('pages.candidate.candidate_list', compact('candidates', 'currentUser'));
        }
   }

   public function generateApiKeyPage(){
    $apiKeys = DB::table('job_api_authorization')->where('is_active', 1)->paginate(10);
    return view('candidate-master.generate_api_key.generate_api_key', compact('apiKeys'));
   }
}
