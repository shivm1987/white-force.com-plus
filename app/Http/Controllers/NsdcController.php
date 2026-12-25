<?php

namespace App\Http\Controllers;

use App\Imports\NSDCDataImport;
use App\Models\AddedFrom;
use App\Models\Degree;
use App\Models\NsdcCourse;
use App\Models\NsdcEnquiry;
use App\Models\Remark;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Intervention\Image\Facades\Image;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;
use App\Models\Sheet;
use App\Models\NsdcExcelSheets;
use App\Imports\NsdcCallingSheetImport;
use App\Models\ContactQuery;
use App\Models\NsdcCallingSheets;
use App\Models\NsdcStatus;
use App\Models\NsdcStatusHistory;
use Illuminate\Support\Facades\Storage;

class NsdcController extends Controller
{

    public function addUser()
    {
        $courses = NsdcCourse::get();
        $educations = Degree::get();
        return view('pages.nsdc.create', compact('courses', 'educations'));
    }

    public function nsdcEnquiryList(Request $request)
    {
        $currentMonth = now()->month;
        $currentYear = now()->year;

        $users = User::where('software_category', Auth::user()->software_category)->where('is_active', 1)->get();
        $nsdcenquirys = NsdcEnquiry::query();

        if (in_array($request->status, ['0', '1', '2', '3', '4'])) {
            $nsdcenquirys->where('status', $request->status);
        }


        if ($request->status === 'monthlyHot') {
            $nsdcenquirys->whereMonth('created_at', $currentMonth)
                ->whereYear('created_at', $currentYear)
                ->where('status', 4);
        } elseif ($request->status === 'monthlyProgress') {
            $nsdcenquirys->whereMonth('created_at', $currentMonth)
                ->whereYear('created_at', $currentYear)
                ->where('status', 1);
        } elseif ($request->status === 'monthlyOnBoarded') {
            $nsdcenquirys->whereMonth('created_at', $currentMonth)
                ->whereYear('created_at', $currentYear)
                ->where('status', 2);
        } elseif ($request->status === 'monthlyTotal') {
            $nsdcenquirys->whereMonth('created_at', $currentMonth)
                ->whereYear('created_at', $currentYear);
        }

        if (!in_array(Auth::user()->role, ['admin', 'business_head'])) {
            $nsdcenquirys->where('added_by', Auth::user()->id);
        }


        $nsdcenquirys = $nsdcenquirys->orderByDesc('id', 'desc')->paginate(25);
        $addedfroms = AddedFrom::all();
        $nsdc_status = NsdcStatus::where('is_active', 1)->get();

        return view('pages.nsdc.nsdc-enq-list', compact('nsdcenquirys', 'users', 'addedfroms', 'nsdc_status'));
    }

    public function searchNsdc(Request $request)
    {
        $query = NsdcEnquiry::query();

        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        if ($request->filled('email')) {
            $query->where('email', 'like', '%' . $request->email . '%');
        }

        if ($request->filled('contact')) {
            $query->where('contact', 'like', '%' . $request->contact . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('enquiry_from')) {
            $query->where('enquiry_from', $request->enquiry_from);
        }

        if ($request->filled('added_by') && $request->added_by != 0) {
            $query->where('added_by', $request->added_by);
        }

        if ($request->filled('date_range')) {
            $dates = explode(' - ', $request->date_range);
            if (count($dates) === 2) {
                try {
                    $start_date = \Carbon\Carbon::createFromFormat('d/m/Y', trim($dates[0]))->startOfDay();
                    $end_date = \Carbon\Carbon::createFromFormat('d/m/Y', trim($dates[1]))->endOfDay();
                    $query->whereBetween('created_at', [$start_date, $end_date]);
                } catch (\Exception $e) {
                }
            }
        }

        $nsdcenquirys = $query->orderByDesc('id', 'desc')->paginate(25)->appends($request->all());

        if ($request->ajax()) {
            $nsdc_status = NsdcStatus::where('is_active', 1)->get();
            return view('pages.nsdc.card', compact('nsdcenquirys', 'nsdc_status'))->render();
        }

        $users = User::all();
        $addedfroms = AddedFrom::all();
        $nsdc_status = NsdcStatus::where('is_active', 1)->get();
        return view('pages.nsdc.nsdc-enq-list', compact('nsdcenquirys', 'users', 'addedfroms', 'nsdc_status'));
    }

    public function uploadImageWithBase64WithOutThumb($fileName, $path = 'incentive_image')
    {
        $defaultImage = "default.png";
        if (!$fileName) {
            return $defaultImage;
        }
        $time = time();
        list(, $image) = explode(',', $fileName);
        $file = base64_decode($image);
        $name = $time . '.png';

        $directory = public_path($path);
        if (!file_exists($directory)) {
            mkdir($directory, 0777, true);
        }
        $filePath = $directory . '/' . $name;
        Image::make($file)
            ->resize(800, null, function ($constraint) {
                $constraint->aspectRatio();
            })
            ->save($filePath);
        return $name;
    }

    public function nsdcEnqueryStore(Request $request)
    {

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'contact' => 'required|string|max:15',
            'education' => 'nullable|string|max:255',
            'course' => 'nullable|string|max:255',
        ]);

        $nsdc = new NsdcEnquiry();
        $nsdc->name = $request->name;
        $nsdc->contact = $request->contact;
        $nsdc->email = $request->email;
        $nsdc->course = $request->course;
        $nsdc->education = $request->education;
        $nsdc->enquiry_from = 'software';
        $nsdc->added_by = Auth()->user()->id;
        $nsdc->save();
        $line1 = "Want to switch to HR but confused where to start? 🤔";
        $line2 = "Stop wasting time scrolling job portals without direction.";
        $line3 = "You don’t lack potential, you just need the right guidance 💡";
        $line4 = "HR Generalist Program will help you: Learn HR from scratch, Gain real industry exposure, Build confidence for job roles, Start your career with clarity. No more confusion. Just the right path 🔥";
        $data = [
            'name' => $nsdc->name,
            'whatsappNumber' => $nsdc->contact,
            'line1' => $line1,
            'line2' => $line2,
            'line3' => $line3,
            'line4' => $line4,
            'contact' => auth()->user()->contact,
            'email' => auth()->user()->email,
        ];
        sendWhatsappNscdMessage1((object) $data);
        return redirect('nsdc/nsdc-enquiry-list')->with('success', 'NSDC enquiry saved successfully');
    }
    public function nsdcImport(Request $request)
    {
        if ($request->hasFile('file')) {
            try {
                Excel::import(new NSDCDataImport, $request->file('file'));
                return redirect('nsdc/nsdc-enquiry-list')->with('success', 'File imported successfully');
            } catch (\Exception $e) {
                return response()->json(['error' => 'Error importing file: ' . $e->getMessage()], 500);
            }
        }
    }

    public function editNsdcEnq($id)
    {
        $nsdc = NsdcEnquiry::find($id);
        $courses = NsdcCourse::get();
        $educations = Degree::get();
        return view('pages.nsdc.edit', compact('courses', 'educations', 'nsdc'));
    }

    public function deleteNsdcEnq($id)
    {
        $nsdc = NsdcEnquiry::find($id);
        if (!$nsdc) {
            return redirect()->back()->with('error', 'Nsdc Enquiry not found.');
        }
        $nsdc->delete();
        return redirect()->back()->with('success', 'Nsdc Enquiry Deleted Successfully');
    }

    public function nsdcEditSaveData(Request $request, $id)
    {
        $nsdc = NsdcEnquiry::find($id);
        $nsdc->enquiry_from = 'software';
        $nsdc->name = $request->name;
        $nsdc->email = $request->email;
        $nsdc->contact = $request->contact;
        $nsdc->education = $request->education;
        $nsdc->course = $request->course;

        if ($request->imageBaseString) {
            $basePath = "nsdc_image/";
            $imageName = $this->uploadImageWithBase64WithOutThumb($request->imageBaseString, $basePath);
            $nsdc->image = $basePath . $imageName;
        }
        $nsdc->save();
        return redirect('nsdc/nsdc-enquiry-list')->with('success', 'NSDC enquiry saved successfully');
    }

    public function nsdcRemark(Request $request, $id)
    {
        $nsdcEnquiryId = $id;
        $remarks = Remark::where('nsdc_enquiry_id', $id)->get();
        $nsdc_status = NsdcStatus::where('is_active', 1)->get();
        return view('pages.nsdc.remark', compact('remarks', 'nsdcEnquiryId', 'nsdc_status'));
    }
    public function nsdcRemarkSave(Request $request, $nsdcEnquiryId)
    {
        $imagePaths = [];
        $imageUrls  = [];

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path         = $image->store('nsdc_remarks', 's3');
                $imagePaths[] = $path;
                $imageUrls[]  = Storage::disk('s3')->temporaryUrl($path, now()->addMinutes(5));
            }
        }

        $remark = Remark::create([
            'nsdc_enquiry_id' => $nsdcEnquiryId,
            'nsdc_user_id'    => Auth::id(),
            'remark'          => $request->remark ?? '',
            'images'          => !empty($imagePaths) ? json_encode($imagePaths) : null,
        ]);

        return response()->json([
            'status'     => true,
            'remark'     => $remark,
            'image_urls' => $imageUrls,
        ]);
    }



    public function nsdcStatusChange(Request $request)
    {
        $remark = NsdcEnquiry::find($request->EnqId);
        if ($request->status == 4) {
            $remark->status = $request->status;
            $remark->hot_date = now();
        } else {
            $remark->status = $request->status;
            $remark->hot_date = null;
        }
        $remark->save();
        // $statusHistory = new NsdcStatusHistory();
        // $statusHistory->enquiry_id = $request->EnqId;
        // $statusHistory->status_id = $request->status;
        // $statusHistory->created_by = Auth::id();
        // $statusHistory->save();

        return response()->json([
            'message' => 'Status changed successfully!',
        ]);
    }

    public function nsdcDashboard()
    {

        $user = auth()->user();
        $isAdmin = $user->role === 'admin';

        $query = NsdcEnquiry::query();

        if (!in_array($user->role, ['admin', 'business_head'])) {
            $query->where('added_by', $user->id);
        }


        $nsdcCandidate = $query->get();
        $pendingNsdc = (clone $query)->where('status', 0)->get();
        $inprogressNsdc = (clone $query)->where('status', 1)->get();
        $onboardedNsdc = (clone $query)->where('status', 2)->get();
        $notintrestedNsdc = (clone $query)->where('status', 3)->get();
        $hotNsdc = (clone $query)->where('status', 4)->get();

        $currentMonth = now()->month;
        $currentYear = now()->year;

        $monthlyQuery = NsdcEnquiry::query()
            ->whereMonth('updated_at', $currentMonth)
            ->whereYear('updated_at', $currentYear);

        if (!$isAdmin) {
            $monthlyQuery->where('added_by', $user->id);
        }

        $hotNsdcMonthly = (clone $monthlyQuery)->where('status', 4)->get();
        $inprogressNsdcMonthly = (clone $monthlyQuery)->where('status', 1)->get();
        $onboardedNsdcMonthly = (clone $monthlyQuery)->where('status', 2)->get();
        $notintrestedNsdcMonthly = (clone $monthlyQuery)->where('status', 3)->get();
        $totalMonthly = $monthlyQuery->get();

        $softerEnquirys = NsdcEnquiry::query()
            ->when(!$isAdmin, fn($q) => $q->where('added_by', $user->id))
            ->where('enquiry_from', 'software')
            ->paginate(25);

        $websiteEnquirys = NsdcEnquiry::query()
            ->when(!$isAdmin, fn($q) => $q->where('added_by', $user->id))
            ->where('enquiry_from', 'website')
            ->paginate(25);

        return view('pages.nsdc.nsdc-dashboard', compact(
            'totalMonthly',
            'hotNsdc',
            'hotNsdcMonthly',
            'inprogressNsdcMonthly',
            'onboardedNsdcMonthly',
            'notintrestedNsdcMonthly',
            'pendingNsdc',
            'inprogressNsdc',
            'onboardedNsdc',
            'notintrestedNsdc',
            'nsdcCandidate',
            'softerEnquirys',
            'websiteEnquirys'
        ));
    }

    public function daily_lineup_report()
    {
        $currentUser = Auth::user()->id;
        $date = Carbon::now();
        $currentDate = $date->format('Y-m-d');
        $pastDate = $date->subDays(6);
        $start = $pastDate;
        $pastDate = $pastDate->format('Y-m-d');
        $end = Carbon::now();

        $dates = [];
        while ($start->lte($end)) {
            $dates[] = $start->format('d M');
            $start->addDay(); // Increment the date by one day
        }
        $allParents = User::where('software_category', 'nsdc')->get();
        return view('pages.nsdc.daily_lineup_report', compact('allParents', 'currentDate', 'pastDate', 'dates'));
    }

    public function daily_lineup_report_data(Request $request)
    {
        $startDate = $request->start_date;
        $endDate   = $request->end_date;
        $start     = Carbon::parse($startDate);
        $end       = Carbon::parse($endDate);

        $manager_id = $request->parent_id ?? Auth::user()->id;

        // Build date range
        $dates = [];
        while ($start->lte($end)) {
            $dates[] = $start->format('Y-m-d');
            $start->addDay();
        }

        // Fetch children IDs and prepend manager
        if (auth::user()->role == 'admin' || auth::user()->role == 'business_head') {
            $childIds = User::where('software_category', Auth::user()->software_category)->pluck('id')->toArray();
        } else {
            $childIds = User::where('parent_id', Auth::user()->id)->where('software_category', Auth::user()->software_category)->pluck('id')->toArray();
        }
        // Avoid duplicate if manager is already in list
        $allChilds = array_unique(array_merge([(int) $manager_id], $childIds));

        // Fetch users preserving order via FIELD()
        $escapedIds = implode(',', array_map('intval', $allChilds)); // safe integer list
        $users = User::whereIn('id', $allChilds)
            ->orderByRaw("FIELD(id, {$escapedIds})")
            ->get(['id', 'name'])          // ← fetch both id and name together
            ->keyBy('id');                 // ← key by ID so lookup is safe

        $combine = [];
        foreach ($allChilds as $id) {
            // Guard: skip if user not found
            if (!isset($users[$id])) {
                continue;
            }

            $countsRow = [];
            foreach ($dates as $i => $date) {
                $countsRow[$i] = NsdcEnquiry::where('added_by', $id)
                    ->whereDate('created_at', $date)
                    ->count();             // no need for orderBy on a COUNT
            }

            $combine[] = [
                'id'     => $id,
                'name'   => $users[$id]->name,   // ← safe lookup by ID, no key mismatch
                'counts' => $countsRow,
                'total'  => array_sum($countsRow), // ← cleaner than manual loop
            ];
        }

        return view('pages.nsdc.daily_lineup_report_data', compact('dates', 'combine'));
    }

    //new shiv 13-11-25

    public function nsdcCallingSheet(Request $request)
    {
        $query = NsdcCallingSheets::orderBy('id', 'desc');

        // Search by name or contact
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('contact', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by lead_type
        if ($request->filled('lead_type')) {
            $query->where('lead_type', $request->lead_type);
        }

        // Filter by date range
        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        // ✅ FIX: whereDate → where, correct column name
        if ($request->filled('user')) {
            $query->where('created_by', $request->user);
        }

        $sheets = $query->paginate(20);
        $teamId = User::where('id', Auth::user()->id)->orWhere('parent_id', Auth::user()->id)->pluck('id')->toArray();
        $users = User::whereIn('id', $teamId)->where('is_active', 1)->where('software_category', 'nsdc')->get();

        return view('pages.nsdc.sheet.nsdc_calling_sheet_view', compact('sheets', 'users'));
    }

    // public function nsdcCallingSheet()
    // {
    //     $currentUser = Auth::user()->id;
    //     $currentUser = User::find($currentUser);
    //     $childUsers = $currentUser->descendantIds();
    //     array_unshift($childUsers, $currentUser->id);
    //     $users = User::whereIn('id', $childUsers)->get();

    //     $excelSheet = NsdcExcelSheets::with('GetUser')->whereIn('created_by', $childUsers)->orderBy('id', 'desc')->where('software_category', Auth::user()->software_category)->paginate(20);
    //     $count = NsdcExcelSheets::with('GetUser')->whereIn('created_by', $childUsers)->orderBy('id', 'desc')->where('software_category', Auth::user()->software_category)->count();
    //     $currentUser = Auth::user()->role;

    //     return view('pages.nsdc.sheet.calling-sheet', compact('excelSheet', 'currentUser', 'count'));
    // }

    public function nsdcCallingSheetImport(Request $request)
    {
        $request->validate([
            'file' => 'required'
        ]);
        $file = $request->file('file');
        $fileName = $file->getClientOriginalName();
        $excelSheet = new NsdcExcelSheets();
        $excelSheet->name = $fileName;
        $excelSheet->software_category = Auth::user()->software_category ?? 'NSDC';
        $excelSheet->created_by = Auth::user()->id;
        $excelSheet->save();
        $excel_id = $excelSheet->id;
        Excel::import(new NsdcCallingSheetImport($excel_id), $file);

        return redirect('nsdc/nsdc-calling-sheet')->with('success', 'File imported successfully.');
    }

    public function nsdcSheet($sheetId)
    {

        $sheetName = NsdcExcelSheets::where('id', $sheetId)->where('software_category', Auth::user()->software_category)->first();
        $sheetName = $sheetName->name ?? "Not Found";
        $sheet = NsdcCallingSheets::with('GetUser')->where('excel_id', $sheetId)->where('software_category', Auth::user()->software_category)->orderBy('id', 'desc')->paginate(100);

        return view('pages.nsdc.sheet.sheet', compact('sheet', 'sheetName'));
    }

    public function nsdcBulkDelete(Request $request)
    {
        if ($request->id) {
            $ids = explode(",", $request->id);
            foreach ($ids as $id) {
                $excelSheet = NsdcExcelSheets::where('id', $id)->first();
                $excelSheet->delete();
            }
            return back()->with('success', 'Calling Sheet Bulk Delete Successfully');
        } else {
            return back();
        }
    }

    public function nsdcDeleteExcel(Request $request, $id)
    {

        $id = request()->id;
        if (!$id) {
            return redirect()->back()->with('error', 'No sheet id provided.');
        }

        $sheet = NsdcExcelSheets::where('id', $id)
            ->where('software_category', Auth::user()->software_category)
            ->first();

        if (!$sheet) {
            return redirect()->back()->with('error', 'Sheet not found.');
        }

        $user = Auth::user();
        if ($user->role !== 'admin' && $sheet->created_by != $user->id) {
            return redirect()->back()->with('error', 'Unauthorized to delete this sheet.');
        }

        try {
            \DB::transaction(function () use ($sheet) {
                NsdcCallingSheets::where('excel_id', $sheet->id)->delete();
                $sheet->delete();
            });

            return redirect()->back()->with('success', 'Excel sheet deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error deleting sheet: ' . $e->getMessage());
        }
    }

    public function nsdcStatusHistory(Request $request, $enquiry_id)
    {
        $status = NsdcEnquiry::where('id', $enquiry_id)->first();
        $statusHistory = NsdcStatusHistory::where('enquiry_id', $enquiry_id)->where('created_by', Auth::user()->id)->get();
        return view('pages.nsdc.status_history', compact('statusHistory', 'status'));
    }
}
