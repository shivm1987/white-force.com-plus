<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\BulkWhatsapp;
use App\Models\NsdcSmsReport;
use App\Models\NsdcEnquiry;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ContactImportWati;
use App\Models\AddedFrom;
use App\Models\NsdcEmailLog;
use App\Models\NsdcStatus;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class BulkWhatsappController extends Controller
{


    public function importContactsPage()
    {
        $templates = [
            'delivery_bikers1' => 'delivery_bikers1',
            'delivery_bikers_eng' => 'delivery_bikers_eng',
        ];
        $users = \App\Models\User::where('software_category', 'offrole')->get();
        $contactList = BulkWhatsapp::where('status', 'sent')->orderBy('id', 'desc')->paginate(10);
        return view('wati.bulk_whatsapp', compact('templates', 'users', 'contactList'));
    }
    public function importContacts(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls',
            'user_id' => 'required|integer',
            'template_name' => 'required|string',
        ]);


        try {
            Excel::import(
                new ContactImportWati(
                    $request->user_id,
                    $request->template_name
                ),
                $request->file('file')
            );
            return redirect()->back()->with('success', 'Contacts imported and messages sent successfully.');
            // return response()->json(['status' => 'success', 'message' => 'Contacts imported and messages sent successfully.']);
        } catch (\Throwable $th) {
            return response()->json(['status' => 'error', 'message' => 'Import failed: ' . $th->getMessage()], 500);
        }
    }


    public function sendSms(Request $request)
    {
        $ids = $request->ids;

        if (!empty($ids)) {
            $sentCount = 0;
            $limitReached = false;

            foreach ($ids as $id) {
                $enq = NsdcEnquiry::find($id);

                if (!$enq) {
                    continue;
                }

                $response = sendWhatsappNscdMessage([
                    'whatsappNumber' => $enq->contact,
                    'name' => $enq->name,
                ]);

                if (!empty($response['status']) && $response['status'] == true) {
                    $enq->is_wati = 1;
                    $enq->save();
                    $report = new NsdcSmsReport();
                    $report->enquiry_id = $id;
                    $report->created_by = auth()->id();
                    $report->name = $enq->name;
                    $report->message_response = json_encode($response['response'] ?? []);
                    $report->save();
                    $sentCount++;
                } elseif (isset($response['message']) && str_contains($response['message'], 'limit of 250')) {
                    $limitReached = true;
                    break;
                }
            }

            if ($limitReached) {
                return response()->json([
                    'status' => false,
                    'message' => 'Daily WhatsApp limit of 250 messages per user reached! Sent ' . $sentCount . ' messages.'
                ]);
            }
        }

        return response()->json([
            'status' => true,
            'message' => 'SMS sent successfully'
        ]);
    }
    public function nsdcEnquiryListForWati()
    {
        $nsdcenquirys = NsdcEnquiry::orderBy('id', 'desc')->where('is_wati', 0)->paginate(20);
        $addedfroms = AddedFrom::all();
        $nsdc_status = NsdcStatus::where('is_active', 1)->get();
        $users = User::where('software_category', Auth::user()->software_category)->where('is_active', 1)->get();
        return view('pages.nsdc.enquiry_list_for_wati', compact('nsdcenquirys', 'addedfroms', 'users', 'nsdc_status'));
    }
    public function searchNsdcWati(Request $request)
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
            return view('pages.nsdc.check_box_card', compact('nsdcenquirys', 'nsdc_status'))->render();
        }
        $users = User::all();
        $addedfroms = AddedFrom::all();
        $nsdc_status = NsdcStatus::where('is_active', 1)->get();
        return view('pages.nsdc.enquiry_list_for_wati', compact('nsdcenquirys', 'users', 'addedfroms', 'nsdc_status'));
    }

    public function watiSmsReport()
    {
        $reports = NsdcSmsReport::where('created_by', auth()->user()->id)->orderBy('id', 'desc')->paginate(20);
        return view('pages.nsdc.sms_report', compact('reports'));
    }

    public function sendBulkEmailNsdc(Request $request)
    {
        $ids =  $request->ids;

        if (empty($ids)) {
            return response()->json(['status' => false, 'message' => 'No records selected']);
        }

        $authUser  = Auth::user();
        $smtpCreds = DB::table('email_app_password')->where('user_id', $authUser->id)->where('is_verified', 1)->first();

        if (!$smtpCreds) {
            return response()->json([
                'status'  => false,
                'message' => 'No verified email account found. Please add an app password first.',
            ]);
        }

        $smtpHost = $smtpCreds->account_type === 'gmail' ? 'smtp.gmail.com' : 'smtp.zoho.in';
        $fromName = $smtpCreds->user_name ?? $authUser->name;
        $fromMail = $smtpCreds->email_address;
        $password = $smtpCreds->app_password;

        // ── Dynamic mailer — Laravel 9+ compatible ────────────────────
        config([
            'mail.mailers.nsdc_smtp' => [
                'transport'  => 'smtp',
                'host'       => $smtpHost,
                'port'       => 587,
                'encryption' => 'tls',
                'username'   => $fromMail,
                'password'   => $password,
                'timeout'    => null,
            ],
        ]);

        $successCount = 0;
        $failCount    = 0;

        foreach ($ids as $id) {
            $enq = NsdcEnquiry::find($id);

            if (!$enq || empty($enq->email)) {
                $failCount++;
                DB::table('nsdc_email_logs')->insert([
                    'user_id'    => $authUser->id,
                    'name'       => $enq->name ?? null,
                    'email'      => $enq->email ?? 'N/A',
                    'status'     => 'failed',
                    'error'      => 'Missing or invalid email address',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                continue;
            }

            try {
                Mail::mailer('nsdc_smtp')
                    ->send([], [], function ($message) use ($enq, $fromMail, $fromName) {
                        $message
                            ->from($fromMail, $fromName)
                            ->to($enq->email, $enq->name ?? '')
                            ->subject('Want to Switch to HR? Join our AI HR Generalist Program')
                            ->html(view('emails.hr_program')->with(['name' => $enq->name ?? 'there'])->render());
                    });

                DB::table('nsdc_email_logs')->insert([
                    'user_id'    => $authUser->id,
                    'name'       => $enq->name,
                    'email'      => $enq->email,
                    'status'     => 'sent',
                    'error'      => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $successCount++;
            } catch (\Exception $e) {
                \Log::error("NSDC email failed for id {$id}: " . $e->getMessage());

                DB::table('nsdc_email_logs')->insert([
                    'user_id'    => $authUser->id,
                    'name'       => $enq->name,
                    'email'      => $enq->email,
                    'status'     => 'failed',
                    'error'      => $e->getMessage(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $failCount++;
            }
        }

        return response()->json([
            'status'  => true,
            'message' => "Email sent to {$successCount} candidate(s)" . ($failCount ? ", {$failCount} failed." : '.'),
        ]);
    }

    public function nsdcEmailLogReport(Request $request)
    {
        $query = NsdcEmailLog::orderBy('created_at', 'desc');
        //DB::table('nsdc_email_logs')->orderBy('created_at', 'desc');

        // ── Filters ───────────────────────────────────────────────────
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // ── Counts (unfiltered total + status wise) ───────────────────
        $totalCount   = DB::table('nsdc_email_logs')->count();
        $sentCount    = DB::table('nsdc_email_logs')->where('status', 'sent')->count();
        $failedCount  = DB::table('nsdc_email_logs')->where('status', 'failed')->count();

        $logs = $query->paginate(25)->withQueryString();

        $authUser = Auth::user();
        if (in_array($authUser->role, ['admin', 'business_head', 'general_manager', 'senior_manager'])) {
            $teamIds = User::where('software_category', $authUser->software_category)->pluck('id')->toArray();
        } elseif ($authUser->role === 'manager') {
            $teamIds = array_unique([$authUser->parent->id, $authUser->id, ...$authUser->descendantIds()]);
        } elseif ($authUser->role === 'assistant_manager') {
            $manager = getParent($authUser->id, 1);
            $teamIds = array_unique([$manager->parent->id, $manager->id, ...$manager->descendantIds()]);
        } elseif ($authUser->role === 'talent_acquisition') {
            $manager = getParent($authUser->id, 2);
            $teamIds = array_unique([$manager->parent->id, $manager->id, ...$manager->descendantIds()]);
        } else {
            $teamIds = array_unique([$authUser->id, ...$authUser->descendantIds()]);
        }

        $users = User::whereIn('id', $teamIds)->where('software_category', $authUser->software_category)->get();

        return view('pages.nsdc.email_log_report', compact('logs', 'totalCount', 'sentCount', 'failedCount', 'users'));
    }
}
