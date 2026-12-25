<?php

use App\Http\Controllers\Auth\PartnerLoginController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PartnerAllocationController;
use App\Http\Controllers\PartnerPaymentController;
use App\Http\Controllers\PartnerRechargeController;
use App\Http\Controllers\WorkHistoryController;
use App\Http\Controllers\PartnerHomeController;
use App\Http\Controllers\PerformanceController;
use App\Http\Controllers\jdToResumeMatchingController;
use App\Http\Controllers\PartnerSheetController;
use App\Http\Controllers\PartnerWhatsappReportController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\WiraAiCallController;
use App\Http\Controllers\BirthdayWishController;
use App\Http\Controllers\CandidateController;
use App\Http\Controllers\CvAlertController;
use App\Http\Controllers\FranchisePerformanceController;
use App\Http\Controllers\PositionNotificationController;
use App\Http\Controllers\PositionEmailReportController;
use App\Http\Controllers\PartnerPositionEmailReportController;
use App\Http\Controllers\PositionStatusReportController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\FranchiseRemarkController;
use App\Http\Controllers\PartnerResumeUploadController;
use App\Http\Controllers\PositionWorkController;
use App\Http\Controllers\OldCandidateController;

date_default_timezone_set('Asia/kolkata');

Route::resource('facilities', FacilityController::class);
Route::get('facilities-wira', [FacilityController::class, 'facilityWira'])->name('facilities.wira');
Route::get('facilities-database', [FacilityController::class, 'facilityDatabase'])->name('facilities.database');
Route::get('facilities-bulk-mailing', [FacilityController::class, 'bulkMailing'])->name('facilities.bulk-mailing');
Route::get('facilities-bulk-whatsapp', [FacilityController::class, 'facilityBulkWhatsapp'])->name('facilities.bulk-whatsapp');
Route::get('facilities-email-sync', [FacilityController::class, 'facilityEmailSync'])->name('facilities.email-sync');
Route::get('facilities-resume-matching', [FacilityController::class, 'facilityResumeMatching'])->name('facilities.resume-matching');
Route::get('facilities-govt-tenders', [FacilityController::class, 'facilityGovtTenders'])->name('facilities.govt-tenders');


Route::get('/allocate', [PartnerAllocationController::class, 'index'])->name('franchise.allocate.index');
Route::post('/allocate', [PartnerAllocationController::class, 'store'])->name('franchise.allocate.store');
Route::delete('/allocate', [PartnerAllocationController::class, 'destroy'])->name('franchise.allocate.destroy');
Route::get('/my-allocations', [PartnerAllocationController::class, 'myAllocations'])->name('franchise.my-allocations');
Route::get('/report', [PartnerAllocationController::class, 'report'])->name('franchise.report');
Route::get('/allocate/available-candidates', [PartnerAllocationController::class, 'availableCandidates'])->name('franchise.available-candidates');
Route::get('/allocate/available-positions', [PartnerAllocationController::class, 'availablePositions'])->name('franchise.available-positions');
route::get('/Work-history', [WorkHistoryController::class, 'worHistory'])->name('work-history');
route::get('get-offered', [PartnerHomeController::class, 'getOffered']);

// Public
Route::prefix('partner')->name('partner.')->group(function () {
    Route::get('/', [PartnerLoginController::class, 'showLoginForm'])->name('login');
    Route::get('/dashboard', [PartnerHomeController::class, 'index'])->name('dashboard');
    Route::get('/login', [PartnerLoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [PartnerLoginController::class, 'login'])->name('login.submit');
    Route::post('/logout', [PartnerLoginController::class, 'logout'])->name('logout');
    route::get('manager_vise_interview', [HomeController::class, 'getInterview']);
});


Route::middleware(['auth'])->group(function () {
    Route::post('/partner-recharge-store', [PartnerRechargeController::class, 'store'])->name('partner.recharge.store');
    Route::get('recharge-page', [PartnerRechargeController::class, 'rechargePage'])->name('recharge.page');
    Route::get('/package-page', [PartnerPaymentController::class, 'packagePage'])->name('package.page');
    Route::post('/razorpay/create-order', [PartnerPaymentController::class, 'createOrder'])->name('razorpay.create-order');
    Route::post('/razorpay/payment-store', [PartnerPaymentController::class, 'paymentStore'])->name('razorpay.payment-store');
    Route::get('/admin/partner-recharge-info/{partnerId}', [PartnerRechargeController::class, 'partnerRechargeInfo']);
    Route::get('/partner/reports/recharge', [PartnerRechargeController::class, 'reportIndex'])->name('partner.reports.recharge');
    Route::get('/partner/reports/recharge/export', [PartnerRechargeController::class, 'export'])->name('partner.reports.recharge.export');
    Route::get('/partner-recharge/{partner}', [PartnerRechargeController::class, 'getPartnerRecharge'])->name('partner.recharge.get');
    Route::get('/franchise-user-report', [PerformanceController::class, 'franchiseUserReport'])->name('franchise.user.report');

    Route::get('franchise-remarks/thread/{thread}', [FranchiseRemarkController::class, 'thread'])->name('franchise.remarks.thread');
    Route::post('franchise-remarks/thread/{thread}/status', [FranchiseRemarkController::class, 'status'])->name('franchise.remarks.status');
    Route::get('franchise-remarks/{position}', [FranchiseRemarkController::class, 'index'])->name('franchise.remarks.index');
    Route::post('franchise-remarks/{position}/send', [FranchiseRemarkController::class, 'send'])->name('franchise.remarks.send');
});

Route::prefix('performance')->name('performance.')->group(function () {
    Route::get('franchise-list',       [PerformanceController::class, 'franchiseList'])->name('franchise-list');
    Route::get('three-month-analysis', [PerformanceController::class, 'threeMonthAnalysis'])->name('three-month-analysis');
    Route::get('work-history',         [PerformanceController::class, 'workHistory'])->name('work-history');
    Route::get('joining-report', [PerformanceController::class, 'joiningReport']);
});

Route::post('multiple_resume_matching_partner', [jdToResumeMatchingController::class, 'multiple_resume_matching_result']);
Route::get('partner/multiple_resume_matching/view_analysed_result/{id}', [jdToResumeMatchingController::class, 'view_analysed_result']);
Route::post('/proxy/resume-parse', [jdToResumeMatchingController::class, 'proxyResumeParse']);

Route::get('/ajax/states', [PositionController::class, 'ajaxStates']);
Route::get('/ajax/cities', [PositionController::class, 'ajaxCities']);
Route::get('partner_sheet_view', [PartnerSheetController::class, 'partnerSheetView'])->name('partner_sheet_view');
Route::get('partner_sheet_view_list', [PartnerSheetController::class, 'partnerSheetViewList'])->name('partner_sheet_view_list');
route::get('delete-row/{id}', [PartnerSheetController::class, 'deleteRow'])->name('delete-row');
Route::post('/wira-ai/allote', [WiraAiCallController::class, 'alloteCall'])->name('wira.ai.allote');
Route::get('/wira-ai/alloted-calls', [WiraAiCallController::class, 'allotedList'])->name('wira.ai.alloted_calls');
Route::post('/wira-ai-alloted', [WiraAiCallController::class, 'allotedList'])->name('wira.ai.alloted');

Route::get('/position-notifications/unseen', [PositionNotificationController::class, 'unseen'])->name('position.notifications.unseen');
Route::post('/position-notifications/seen', [PositionNotificationController::class, 'markSeen'])->name('position.notifications.seen');
Route::get('/partner-whatsapp-report', [PartnerWhatsappReportController::class, 'index'])->name('partner.whatsapp.report');
Route::get('/partner-position-email-report', [PartnerPositionEmailReportController::class, 'index'])->name('partner.position.email.report');
Route::get('/position-email-report', [PositionEmailReportController::class, 'index'])->name('position.email.report');

// Route::middleware(['auth'])->prefix('partner')->group(function () {

Route::get('birthday-wishes',                [BirthdayWishController::class, 'index'])->name('birthday.index');
Route::get('birthday-wishes/reminders',      [BirthdayWishController::class, 'reminders'])->name('birthday.reminders');
Route::post('birthday-wishes/popup-dismiss', [BirthdayWishController::class, 'dismissPopup'])->name('birthday.dismiss');
Route::post('birthday-wishes/send',          [BirthdayWishController::class, 'send'])->name('birthday.send');

Route::get('birthday-wishes/hr-contacts',    [BirthdayWishController::class, 'hrIndex'])->name('birthday.hr');
Route::post('birthday-wishes/hr-contacts',   [BirthdayWishController::class, 'hrStore'])->name('birthday.hr.store');
Route::post('birthday-wishes/user-dob',      [BirthdayWishController::class, 'userDobStore'])->name('birthday.user.dob');
Route::post('/birthday/hr/dob',              [BirthdayWishController::class, 'updateHrDob'])->name('birthday.hr.dob');

Route::get('position-status-report', [PositionStatusReportController::class, 'index'])->name('position_status_report');
Route::get('position-status-report/data', [PositionStatusReportController::class, 'data'])->name('position_status_report.data');
Route::post('position-status-report/update', [PositionStatusReportController::class, 'updateStatus'])->name('position_status_report.update');

Route::middleware(['auth'])->group(function () {
    Route::get('/generate-lead', [LeadController::class, 'generateLead'])->name('generate.lead');
    Route::get('/generate-lead-store', [LeadController::class, 'generateLeadStore'])->name('generate.lead.store');

    Route::get('/user-addresses', [UserController::class, 'userAddress'])->name('user-addresses.userAddress');
    Route::post('/user-addresses/store', [UserController::class, 'userStore'])->name('user-addresses.userStore');
    Route::post('allotted_to_other', [LeadController::class, 'allottedToOther'])->name('allotted_to_other');

    Route::get('position-workers/{position}', [PositionWorkController::class, 'workers'])->name('position.workers');
    Route::get('cv-alerts/overdue', [CvAlertController::class, 'overdue'])->name('cv.alerts.overdue');
    Route::get('franchise-performance', [FranchisePerformanceController::class, 'index'])->name('franchise.performance');

    Route::post('/alloteed-add-to-pipeline', [CandidateController::class, 'allottedAddToPipeline'])->name('alloteed-add-to-pipeline');
    Route::get('/position/{id}/allotted-list', [PositionWorkController::class, 'allottedList'])->name('position.allottedList');

    Route::get('/resume-upload', [PartnerResumeUploadController::class, 'index'])->name('partner.resume_upload');
    Route::post('/resume-upload', [PartnerResumeUploadController::class, 'store'])->name('partner.resume_upload.store');

    Route::get('old-candidates/counts', [OldCandidateController::class, 'counts'])->name('old.candidates.counts');
    Route::get('old-candidates/{position}', [OldCandidateController::class, 'index'])->name('old.candidates.index');
    Route::post('old-candidates/{position}/add', [OldCandidateController::class, 'add'])->name('old.candidates.add');
});


Route::get('/test-google-indexing', function () {
    try {
        $service = new \App\Services\GoogleIndexingService();
        $result  = $service->notify(
            'https://white-force.com/job-description/32520/whiteforce',
            'URL_UPDATED'
        );
        return response()->json($result);
    } catch (\Throwable $e) {
        return response()->json(['error' => $e->getMessage()]);
    }
});


Route::get('/bulk-notify-google', function () {
    $jobs = \App\Models\Position::where('created_at', '>=', now()->subDays(30))
        ->where('is_close', '!=', '1')
        ->where('is_active', 1)
        ->select('id')
        ->get();

    $service = new \App\Services\GoogleIndexingService();
    $success = 0;
    $failed  = 0;

    foreach ($jobs as $job) {
        $url    = 'https://white-force.com/job-description/' . $job->id . '/whiteforce';
        $result = $service->notify($url, 'URL_UPDATED');
        $result['success'] ? $success++ : $failed++;
        sleep(1); // Rate limit — 200/day
    }

    return response()->json([
        'total'   => $jobs->count(),
        'success' => $success,
        'failed'  => $failed,
    ]);
});
