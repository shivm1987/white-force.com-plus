<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AiCallController;
use App\Http\Controllers\AnalyseController;
use App\Http\Controllers\ApiController;
use App\Http\Controllers\InboundWiraReportController;
use App\Http\Controllers\BatchController;
use App\Http\Controllers\BulkWhatsappController;
use App\Http\Controllers\CanadaJobController;
use App\Http\Controllers\CandidateController;
use App\Http\Controllers\CandidateMasterController;
use App\Http\Controllers\CandidateResponseController;
use App\Http\Controllers\ChromeExtensionController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\CloneOldDataController;
use App\Http\Controllers\CommonController;
use App\Http\Controllers\DataManagementController;
use App\Http\Controllers\EmailController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\EsslAttendanceController;
use App\Http\Controllers\EventsController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\HrController;
use App\Http\Controllers\incentiveController;
use App\Http\Controllers\Integrations\ConfigrationController;
use App\Http\Controllers\InvestmentController;
use App\Http\Controllers\JobDescriptionController;
use App\Http\Controllers\JobPostingController;
use App\Http\Controllers\JoiningCandidateController;
use App\Http\Controllers\LeaderboardController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\MomController;
use App\Http\Controllers\MonsterController;
use App\Http\Controllers\MonthlyTargetController;
use App\Http\Controllers\NewJobPostingController;
use App\Http\Controllers\NewPositionController;
use App\Http\Controllers\NewSendMailController;
use App\Http\Controllers\NewsRoomController;
use App\Http\Controllers\NotAttendController;
use App\Http\Controllers\NsdcController;
use App\Http\Controllers\PipelineController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\PositionControllerOld;
use App\Http\Controllers\PosterController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RelatedCandidateController;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\RescheduleNotAttendController;
use App\Http\Controllers\ResumeParserController;
use App\Http\Controllers\SheetController;
use App\Http\Controllers\ShineController;
use App\Http\Controllers\ShineTestController;
use App\Http\Controllers\SocialController;
use App\Http\Controllers\TargetController;
use App\Http\Controllers\TimesjobController;
use App\Http\Controllers\TrackerController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WeeklyAchivementController;
use App\Http\Controllers\WiraAiCallController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\InterviewScheduleController;
use App\Http\Controllers\ReferralController;
use App\Http\Controllers\PartnerAllocationController;
use App\Http\Controllers\PartnerPaymentController;
use App\Http\Controllers\PartnerRechargeController;
use App\Http\Controllers\WorkHistoryController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\JobSitemapController;
use App\Http\Controllers\NsdcCandidateDataController;
use App\Http\Controllers\JoinedCandidateRegistrationController;
use App\Http\Controllers\MonthlyRequirementController;
use App\Http\Controllers\NaukriResponseImportController;
use App\Http\Controllers\WhiteforcePosterController;
use App\Http\Controllers\ShineDataController;
use App\Http\Controllers\NewUpdateController;
use App\Http\Controllers\NapsDataController;
use App\Http\Controllers\PipelineAutoShiftReportController;
use Illuminate\Support\Facades\DB;

date_default_timezone_set('Asia/kolkata');

Auth::routes(['register' => false]);

// Public Referral Link Redirection Route
Route::get('/refer/{referral_code}', [ReferralController::class, 'handleReferral']);

Route::group(['middleware' => 'auth'], function () {
    Route::post('wira-ai/initiate-call', [WiraAiCallController::class, 'initiateCall'])->name('wira.ai.initiate');
    Route::get('wira-ai/call-details/{callId}', [WiraAiCallController::class, 'getCallDetails'])->name('wira.ai.details');
    Route::get('wira-ai/refresh-status/{callId}', [WiraAiCallController::class, 'refreshCallStatus'])->name('wira.ai.refresh');
    Route::get('wira-ai/position-data/{id}', [WiraAiCallController::class, 'getPositionData'])->name('wira.ai.position_data');
    Route::post('wira-ai/initiate-bulk-call', [WiraAiCallController::class, 'initiateBulkCall'])->name('wira.ai.initiate_bulk');
    Route::get('wira-ai/reports', [WiraAiCallController::class, 'reportPage'])->name('wira.ai.reports');
    Route::get('wira-ai/reports/export-interested', [WiraAiCallController::class, 'exportInterestedCandidates'])->name('wira.ai.reports.export_interested');
    Route::post('wira-ai/add-to-pipeline', [WiraAiCallController::class, 'addToPipeline'])->name('wira.ai.add_to_pipeline');
    Route::post('wira-ai/create-candidate-and-add-pipeline', [WiraAiCallController::class, 'createCandidateAndAddToPipeline'])->name('wira.ai.create_and_add_pipeline');
    Route::post('wira-ai/send-whatsapp', [WiraAiCallController::class, 'sendManualWhatsapp'])->name('wira.ai.send_whatsapp');
    Route::post('wira-ai/save-remark', [WiraAiCallController::class, 'saveRemark'])->name('wira.ai.save_remark');
    Route::post('wira-ai/second-call/send', [WiraAiCallController::class, 'sendSecondCall'])->name('wira.ai.second_call.send');

    Route::post('wira-ai/update-resume', [WiraAiCallController::class, 'updateCandidateResume'])->name('wira.ai.update_resume');


    Route::match(['get', 'post'], 'wira-ai/reinitiate-today-failed-calls', [WiraAiCallController::class, 'reinitiateTodayFailedCalls'])->name('wira.ai.reinitiate_today_failed');
    Route::get('wira-ai/count-initiated-calls', [WiraAiCallController::class, 'countInitiatedCalls'])->name('wira.ai.count_initiated_calls');
    Route::match(['get', 'post'], 'wira-ai/reinitiate-initiated-calls', [WiraAiCallController::class, 'reinitiateInitiatedCalls'])->name('wira.ai.reinitiate_initiated_calls');
    Route::get('wira-ai/sync-pending-calls', [WiraAiCallController::class, 'syncPendingCallsAsync'])->name('wira.ai.sync_pending_calls');
    Route::get('wira-ai/recruiter-calls/{userId}', [WiraAiCallController::class, 'getRecruiterCalls'])->name('wira.ai.recruiter_calls');
    Route::post('agree-extension-update', [HomeController::class, 'agreeExtensionUpdate']);
    Route::get('show-database-matched-candidate', [CandidateController::class, 'showDBMatchedCandidate']);

    route::get('welcome', function () {
        Cache::forget('dashboard_view_cache_' . Auth::user()->id);
        Cache::forget('position_list_cache_' . Auth::user()->id);

        return redirect(Auth::user()->software_category == 'social-media' ? 'social/list' : 'dashboard');
    });

    Route::get('refresh-cache/{param}', [HomeController::class, 'refreshCache']);
    // Redirect To Welcome and Home
    route::get('/', function () {
        Cache::forget('dashboard_view_cache_' . Auth::user()->id);
        Cache::forget('position_list_cache_' . Auth::user()->id);

        return redirect('dashboard');
    });
    route::get('v2/login', function () {
        return view('pages.login');
    });

    route::get('/home', function () {
        Cache::forget('dashboard_view_cache_' . Auth::user()->id);
        Cache::forget('position_list_cache_' . Auth::user()->id);

        return redirect('dashboard');
    });

    //logout User
    route::get('logout', [HomeController::class, 'logOut']);

    //Change Admin Category
    route::get('change-admin-category', [HomeController::class, 'changeAdminCategory']);
    Route::get('profileSetting/{id}', [ProfileController::class, 'ProfileSetting']);
    Route::post('updateprofile/{id}', [ProfileController::class, 'updateProfile']);
    Route::get('changepassword/{id}', [ProfileController::class, 'ChangePassword']);
    Route::Any('updatepassword/{id}', [ProfileController::class, 'UpdatePassword']);
    Route::view('signature', 'sig');
    Route::view('signature-old', 'sig_old');
    // Dashboard Section
    Route::prefix('dashboard')->group(function () {
        route::get('/', [HomeController::class, 'index']);
        route::get('company-count', [HomeController::class, 'companyCount']);
        route::get('position-count', [HomeController::class, 'positionCount']);
        route::get('candidate-count', [HomeController::class, 'candidateCount']);
        route::get('open-close-position', [HomeController::class, 'openClosePosition']);
        route::get('candidate-stats', [HomeController::class, 'candidateStats']);
        route::get('joined-stats', [HomeController::class, 'joinedStats']);
        route::get('target-stats', [HomeController::class, 'targetStats']);
    });

    route::get('/email-section', [HomeController::class, 'emailSection']);

    route::get('position_report', [HomeController::class, 'positionReport']);
    route::get('company_report', [HomeController::class, 'companyReport']);
    route::get('offered_report', [HomeController::class, 'offeredReport']);
    route::get('interview_report', [HomeController::class, 'interviewReport']);
    route::get('manager_vise_interview', [HomeController::class, 'getInterview']);
    route::get('manager_vise_offered', [HomeController::class, 'getOffered']);

    // Admin Can Login Any User
    Route::get('login-as-user/{userId}', [AdminController::class, 'loginAsUser'])->name('login_as_user');
    Route::get('back-to-admin', [AdminController::class, 'backToAdmin'])->name('back_to_admin');

    // User Create Section
    Route::resource('user', UserController::class);

    // Web Routes for Social Posting
    Route::prefix('social')->group(function () {
        Route::get('/change-company/{name}', [SocialController::class, 'change_company']);
        Route::get('create', [SocialController::class, 'create']);
        Route::get('edit/{id}', [SocialController::class, 'edit'])->name('social.edit');
        Route::post('update', [SocialController::class, 'update'])->name('social.update');
        Route::get('delete/{id}', [SocialController::class, 'delete']);
        Route::post('store', [SocialController::class, 'store'])->name('social.store');
        Route::get('list', [SocialController::class, 'list']);
        Route::get('upload/{siteName}/{id}', [SocialController::class, 'upload']);
        Route::match(['post', 'get'], 'search-resumes', [ResumeParserController::class, 'searchResume']);

        Route::post('contact-status-change', [ResumeParserController::class, 'contactStatusChange']);
    });

    // Route::get('batch-header', [BatchController::class, 'load']);
    // Route::get('load-batch-header-image', [BatchController::class, 'convertToImage']);
    Route::get('load_poster/{id}', [PosterController::class, 'loadHtml']);

    Route::get('edit-profile', [UserController::class, 'editProfile']);
    Route::get('left-resion/{id}', [UserController::class, 'leftResion']);
    Route::get('get-parent-user', [UserController::class, 'getParentUser']);
    Route::get('user-designation/{id}', [UserController::class, 'designation']);
    Route::post('user-designation-update/{id}', [UserController::class, 'designationUpdate']);
    Route::get('user-toggle-status/{id}', [UserController::class, 'toggleStatus'])->name('user.toggle_status');
    Route::post('user-update-wira-limit/{id}', [UserController::class, 'updateWiraLimit'])->name('user.update_wira_limit');
    Route::get('user-ai-call-settings', [UserController::class, 'aiCallSettings'])->name('user.ai_call_settings');

    Route::get('candidate-source-report', [\App\Http\Controllers\CandidateSourceReportController::class, 'index'])->name('candidate.source.report');
    Route::get('candidate-source-report/export', [\App\Http\Controllers\CandidateSourceReportController::class, 'export'])->name('candidate.source.report.export');
    //User Target Section
    // Route::get('target', [TargetController::class, 'userTarget']);
    // Route::get('manager-team-target/{manager}', [TargetController::class, 'managerTeamTarget']);
    // Route::get('manager-team-target-edit/{manager}', [TargetController::class, 'managerTeamTargetEdit']);
    // Route::post('save-user-target', [TargetController::class, 'saveUserTarget']);
    // Route::post('update-user-target', [TargetController::class, 'updateUserTarget']);


    Route::get('target', [MonthlyTargetController::class, 'target']);
    Route::get('team-target/{manager}', [MonthlyTargetController::class, 'teamTarget']);
    Route::post('save-user-monthly-target', [MonthlyTargetController::class, 'saveUserTarget']);

    //Target section
    Route::get('assinge-target', [TargetController::class, 'assingeTarget']);

    // Client Section kapil//
    Route::resource('client', ClientController::class);
    Route::post('allotOldClients', [ClientController::class, 'allotOldClients']);
    Route::get(' mark-as-important/{client_id}/{status}', [ClientController::class, 'mark_as_important']);

    // Hr Section
    Route::resource('hr', HrController::class);

    //Position SectionPosition

    Route::resource('position', PositionController::class);
    Route::get('add-new-position', [PositionControllerOld::class, 'addNewPosition']);
    Route::post('store-new-position', [PositionControllerOld::class, 'storeNewPosition']);

    Route::get('search-position', [PositionController::class, 'searchPosition']);
    Route::get('position-client-fee/{clientId}', [PositionController::class, 'clientLastFee']);
    Route::get('get-portal-form', [PositionController::class, 'getPortalForm']);
    Route::get('position-mark-global', [PositionController::class, 'positionMarkGlobal']);

    Route::get('position-hold/{positionId}', [PositionController::class, 'positionhold']);
    Route::get('position-unhold/{positionId}', [PositionController::class, 'positionunhold']);
    Route::get('position-resume/{positionId}', [PositionController::class, 'positionunhold']);
    Route::get('position-close/{positionId}', [PositionController::class, 'positionclose']);
    Route::get('position-open/{positionId}', [PositionController::class, 'positionopen']);
    // Route::get('stagechange', [PositionController::class, 'stagechange']);
    Route::get('applied-candidate/{positionId}', [PositionController::class, 'appliedCandidate']);
    // Route::get('share-position/{positionId}', [PositionController::class, 'sharePosition'])->name('Position.sharePosition');
    // Route::Post('position-shared-to/{positionId}', [PositionController::class, 'sharePositionTo'])->name('Position.sharePositionTo');
    Route::get('job-postion-report/{positionId}', [PositionController::class, 'jobPostingReport'])->name('Position.jobPostingReport');
    Route::any('changestage/{id?}/{stageName?}', [PositionController::class, 'changestage']);
    Route::Post('position-search/{id?}', [PositionController::class, 'positionSearch']);
    Route::get('show-job-posting-full-report', [PositionController::class, 'jobPostingReport']);
    Route::get('get-job-template', [PositionController::class, 'getTemplate']);

    // Show created template in add postion form
    Route::get('position/position/create/{id}', [PositionController::class, 'getDescription']);
    Route::get('job-posting-reports', [PositionController::class, 'jobPostingReports']);
    Route::get('position-details/{id}', [PositionController::class, 'positionInfo']);

    Route::get('position-closed', [PositionController::class, 'closedPosition']);
    Route::get('position-hold', [PositionController::class, 'holdPosition']);
    Route::get('global-position', [PositionController::class, 'globalPosition']);

    Route::get('show-managerlist', [PositionController::class, 'showManagerList']);
    Route::post('sharedmanager', [PositionController::class, 'sharedmanager']);
    Route::get('get-specilization', [PositionController::class, 'getSpecilization']);


    Route::get('position-requirement-masters', [\App\Http\Controllers\PositionRequirementController::class, 'masterPositions']); // ACTUAL-REQ

    //Shine
    Route::get('getShineCity', [ShineController::class, 'getShineCity']);
    Route::get('getShineEducationStream', [ShineController::class, 'getShineEducationStream']);
    Route::get('findShineCity', [ShineController::class, 'findShineCity']);
    Route::get('findShineEducationStream', [ShineController::class, 'findShineEducationStream']);

    // Monster
    Route::get('getCategoryRole', [MonsterController::class, 'getCategoryRole']);
    Route::get('getMonsterEducationStream', [MonsterController::class, 'getMonsterEducationStream']);
    Route::get('getnoukriugspec', [MonsterController::class, 'getNoukriugspec']);
    Route::get('getnoukripgspec', [MonsterController::class, 'getNoukripgspec']);
    Route::get('noukri_functional_role', [MonsterController::class, 'noukri_functional_role']);
    Route::get('getIndustryCategoryFunction', [MonsterController::class, 'getIndustryCategoryFunction']);

    //Times Job Controller
    Route::any('sendTotimesjobs_test', [TimesjobController::class, 'sendTotimesjobs_test']);
    Route::any('times_farea', [TimesjobController::class, 'times_farea']);
    route::any('timesjob-candidate', [TimesjobController::class, 'timesjobCandidateResponse']);
    Route::any('authenticate', [TimesjobController::class, 'authenticate']);
    Route::any('sendapijobs', [TimesjobController::class, 'call_cURL']);
    Route::any('times_jobs_text', [TimesjobController::class, 'times_jobs_text']);
    Route::get('times_greduation', [TimesjobController::class, 'times_greduation']);
    Route::get('times_post_greduation', [TimesjobController::class, 'times_post_greduation']);
    Route::any('sendTotimesjobs', [TimesjobController::class, 'sendTotimesjobs']);

    //candidate Section
    Route::resource('candidate', CandidateController::class);
    Route::post('candidate/details', [CandidateController::class, 'candidateDetails']);
    Route::get('candidate/view-resume/{id}', [CandidateController::class, 'viewResume'])->name('candidate.view_resume');
    Route::post('interview-form/{id}/{positionId}', [CandidateController::class, 'interviewForm']);
    Route::post('get-candidate-owner', [CandidateController::class, 'get_candidate_owner']);
    Route::get('send_mail_to_candidate', [CandidateController::class, 'sendMail']);

    // Job template create edit delete controller
    Route::resource('job_description', JobDescriptionController::class);
    //Route::post('set-interview', [CandidateController::class, 'set_interview']);
    Route::post('set-interview', [NewSendMailController::class, 'set_interview']);
    //Route::post('set-interview-multiple', [CandidateController::class, 'set_interview_multiple']);
    Route::post('set-interview-multiple', [NewSendMailController::class, 'set_interview_multiple']);
    Route::post('set-offer-detail', [CandidateController::class, 'setOfferDetail']);
    Route::get('sendbirthday/{hr}', [CandidateController::class, 'sendbirthdaymail']);

    //Hr investment Section //
    Route::resource('investment', InvestmentController::class);
    Route::get('gift-details/{id}', [InvestmentController::class, 'giftDetail']);
    Route::post('save-investment/{id}', [InvestmentController::class, 'saveInvestment']);
    Route::get('delete-investment/{id}', [InvestmentController::class, 'deleteInvestment']);
    Route::get('edit-investment/{id}', [InvestmentController::class, 'editInvestment']);
    Route::post('update-gift-investment/{id}', [InvestmentController::class, 'updateInvestment']);
    Route::get('show-investment/{id}', [InvestmentController::class, 'showInvestment']);
    Route::get('consolidated-investment', [InvestmentController::class, 'hrConsolidate']);
    Route::post('search-consolidate', [InvestmentController::class, 'searchConsolidate']);
    Route::post('search-investment', [InvestmentController::class, 'searchInvestment']);

    // Candidate section
    Route::resource('candidate', CandidateController::class);
    Route::get('bh', [CandidateController::class, 'bh']);
    Route::get('batch', [CandidateController::class, 'createBatchHeader']);

    Route::post('get-position-list', [CandidateController::class, 'getPositionList']);
    Route::post('add-candidate-to-multiple-pipeline', [CandidateController::class, 'addToMultiplePipeline']);
    Route::post('get-candidate-history', [CandidateController::class, 'getHistory']);

    Route::get('candidate-reapproach-list', [CandidateController::class, 'reapproachList']);
    Route::post('get-reapproach-positions', [CandidateController::class, 'getReapproachPositions']);
    Route::post('add-reapproach-pipeline', [CandidateController::class, 'addReapproachPipeline']);

    // Candidate response section //
    Route::get('all_responses/{job_id}/{portal}/{data}', [CandidateResponseController::class, 'allResponses'])->name('all_responses');
    Route::get('linkedin-applied-candidates', [CandidateResponseController::class, 'linkedinAppliedCandidates']);
    // Route::get('revert-candidate-add',[CandidateResponseController::class, 'getPositionList']);

    Route::get('global_serch', function () {
        return view('pages.candidate.global_serch');
    });

    // New Position Controller
    Route::post('newPositionStore/{id}', [NewPositionController::class, 'sendToShine']);

    //Sheet Section //

    Route::get('sheet_view', [SheetController::class, 'sheet_view']);
    Route::get('sheet/{id}', [SheetController::class, 'sheet']);
    Route::post('importExcel', [SheetController::class, 'importExcel']);
    Route::post('calling-sheet-delete/{id}', [SheetController::class, 'callingSheetDelete']);
    Route::post('delete_excel/{id}', [SheetController::class, 'deleteExcel']);
    Route::get('bulk_delete/', [SheetController::class, 'bulkDelete']);
    Route::get('bulk_delete_sheetdata/', [SheetController::class, 'bulkDeleteSheet']);
    Route::any('add_manager_remark/{id}', [SheetController::class, 'addManagerRemark']);
    Route::get('add_gm_remark/{id}', [SheetController::class, 'addGMRemark']);
    Route::post('update-sheet-candidate-status/{id}', [SheetController::class, 'updateCandidateStatus'])->name('sheet.update_candidate_status');
    Route::get('download-calling-sheet-sample', [SheetController::class, 'downloadSampleExcel']);

    //Pipeline-
    Route::get('position/pipeline/{id}', [PipelineController::class, 'index']);
    Route::get('add-candidate-to-pipeline/{id}', [PipelineController::class, 'addCandidateToPipeline']);
    Route::get('remove-candidate-from-pipeline', [PipelineController::class, 'removeCandidateFromPipeline']);
    Route::get('assign_to_pipeline', [PipelineController::class, 'assignToPipeline']);
    Route::get('get-candidate-by-query', [PipelineController::class, 'getCandidateByQuery']);
    Route::get('candidate-move-to-stage', [PipelineController::class, 'candidateMoveToStage']);
    Route::get('open-schedule-interview-modal/{pipeline}', [PipelineController::class, 'openInterviewScheduleForm']);
    Route::get('reject-by-manager-model/{pipeline}', [PipelineController::class, 'rejectByManager']);
    Route::get('pipeline-interview-reminder-calls/{pipeline}', [PipelineController::class, 'interviewReminderCalls']);
    Route::post('reject-candidate-by-manager', [PipelineController::class, 'rejectCandidateByManager']);
    Route::get('open-schedule-interview-modal-multiple', [PipelineController::class, 'openInterviewScheduleFormMultiple']);
    Route::get('open-offerd-interview-modal/{pipeline}', [PipelineController::class, 'openOfferedForm']);
    Route::get('open-joined-modal/{pipeline}', [PipelineController::class, 'openJoinedForm']);
    Route::post('saved-joined-details', [PipelineController::class, 'savedJoinedDetails']);
    Route::get('send-whatsapp-to-not-attend', [NotAttendController::class, 'sendWhatsappToNotAttend']);

    Route::get('get-candidate-accroding-stage', [PipelineController::class, 'getCandidateAccrodingStage']);
    Route::get('pipeline-stage-update', [PipelineController::class, 'pipelineStageUpdate']);

    Route::get('candidate-batch-header/{pipeline_id}/{position_id}/{candidate_id}', [PipelineController::class, 'candidateBatchHeader']);
    Route::post('download-bulk-batch-header', [PipelineController::class, 'downloadBulkBatchHeader']);
    Route::get('download-single-batch-header/{filename}', [PipelineController::class, 'downloadSingleBatchHeader']);
    Route::get('matching-percentage', [PipelineController::class, 'matching_percentage']);
    Route::get('deleteBatchHeader', [PipelineController::class, 'deleteBatchHeader']);
    Route::post('store-pipeline-chat', [PipelineController::class, 'store_pipeline_chat']);
    Route::post('delete-pipeline-chat', [PipelineController::class, 'delete_pipeline_chat']);
    Route::get('pipeline-previous-chat', [PipelineController::class, 'pipeline_previous_chat']);
    Route::post('bulk-stage-change', [PipelineController::class, 'bulk_stage_change']);
    Route::post('send-to-hrMark', [PipelineController::class, 'send_to_hrMark']);
    Route::post('bulk-send-to-hr', [PipelineController::class, 'bulk_send_to_hr']);

    //created by shanki add country state city

    route::get('getstate/{country}', [LocationController::class, 'state_List']);
    route::get('getcity/{state}', [LocationController::class, 'city_List']);

    Route::get('addCountry', [LocationController::class, 'addCountry']);
    Route::post('storeCountry', [LocationController::class, 'storeCountry']);
    Route::any('editCountry/{id}', [LocationController::class, 'EditCountry']);
    Route::any('updateCountry/{id}', [LocationController::class, 'UpdateCountry']);
    Route::any('deleteCountry/{id}', [LocationController::class, 'deleteCountry']);

    Route::get('addState', [LocationController::class, 'AddState']);
    Route::post('storeState', [LocationController::class, 'storeState']);
    Route::any('/select-state/{id}', [LocationController::class, 'getState']);
    Route::any('statelist', [LocationController::class, 'getStateList']);
    Route::any('editState/{id}', [LocationController::class, 'EditState']);
    Route::any('updateState/{id}', [LocationController::class, 'UpdateState']);
    Route::any('deleteState/{id}', [LocationController::class, 'deleteState']);

    Route::get('addCity', [LocationController::class, 'AddCity']);
    Route::post('storecity', [LocationController::class, 'storeCity']);
    Route::any('editCity/{id}', [LocationController::class, 'EditCity']);
    Route::any('updateCity/{id}', [LocationController::class, 'UpdateCity']);
    Route::any('deleteCity/{id}', [LocationController::class, 'deleteCity']);

    //Related Candidate
    //  Route::post('send-related-candidate-mail', [RelatedCandidateController::class, 'send_related_candidate_mail']);
    Route::post('send-related-candidate-mail', [NewSendMailController::class, 'send_related_candidate_mail']);
    Route::get('related_candidate/{position_id}', [RelatedCandidateController::class, 'related_candidate'])->name('related_candidate');
    Route::get('related-candidate-match-status/{position_id}', [RelatedCandidateController::class, 'relatedCandidateMatchStatus'])->name('related_candidate.match_status');
    Route::get('related-candidate-state-cities', [RelatedCandidateController::class, 'relatedCandidateStateCities'])->name('related_candidate.state_cities');

    Route::get('related_candidate/view-mail-revert/{position_id}', [RelatedCandidateController::class, 'view_mail_revert']);
    Route::post('related_candidate/view-mail-revert-search', [RelatedCandidateController::class, 'view_mail_revert_search']);
    Route::get('all-mail-reverts', [RelatedCandidateController::class, 'all_mail_reverts']);
    Route::post('all-mail-reverts/update-remark', [RelatedCandidateController::class, 'update_mail_revert_remark']);
    Route::get('test', [RelatedCandidateController::class, 'test'])->name('test');

    //Reports Section
    Route::get('getChildrenRollWiseWithParent/{id}', [ReportsController::class, 'getChildrenRollWiseWithParent']);
    Route::post('send-related-candidate-whatsappSms', [NewSendMailController::class, 'sendRelatedCandidateWwhatsAppSms']);

    Route::prefix('reports')->group(function () {
        Route::get('/', [ReportsController::class, 'index']);

        Route::get('/social/list', [ReportsController::class, 'social_list_report'])->middleware('checkFranchies');
        Route::post('/social/list', [ReportsController::class, 'social_list_report_data']);
        Route::get('chrome-extension-excel', [ReportsController::class, 'chrome_extension_excel']);
        Route::post('chrome-extension-excel', [ReportsController::class, 'chrome_extension_excel_data']);
        Route::get('/monthly-target-report', [ReportsController::class, 'monthly_target_report']);
        Route::post('/monthly-target-report', [ReportsController::class, 'monthly_target_report_data']);

        Route::get('/month-wise-report', [ReportsController::class, 'month_wise_report']);
        Route::post('/month-wise-report', [ReportsController::class, 'month_wise_report_data']);

        Route::get('/quarter-wise-report', [ReportsController::class, 'quarter_wise_report']);
        Route::post('/quarter-wise-report', [ReportsController::class, 'quarter_wise_report_data']);
        Route::post('/quarter-wise-report-full-view', [ReportsController::class, 'quarter_wise_report_data_full_view']);

        Route::get('/interview-pannel-report', [ReportsController::class, 'interview_pannel_report']);

        Route::post('/interview-pannel-report', [ReportsController::class, 'interview_pannel_report_data']);
        Route::get('/inbound-calls', [InboundWiraReportController::class, 'index'])->name('reports.inbound_calls');
        Route::get('/inbound-calls/export', [InboundWiraReportController::class, 'export'])->name('reports.inbound_calls.export');

        Route::post('/inbound-calls/approach', [InboundWiraReportController::class, 'saveApproach'])->name('reports.inbound_calls.approach');
        Route::get('/inbound-calls/remarks/{callKey}', [InboundWiraReportController::class, 'remarkHistory'])->where('callKey', '[A-Za-z0-9\-_]+')->name('reports.inbound_calls.remarks');
        Route::get('/inbound-calls/create-candidate/{callKey}', [InboundWiraReportController::class, 'createCandidateForm'])->where('callKey', '[A-Za-z0-9\-_]+')->name('reports.inbound_calls.create_candidate');
        Route::post('/inbound-calls/create-candidate/{callKey}', [InboundWiraReportController::class, 'createCandidateStore'])->where('callKey', '[A-Za-z0-9\-_]+')->name('reports.inbound_calls.store_candidate');
        Route::post('/inbound-calls/add-to-pipeline', [InboundWiraReportController::class, 'addToPipeline'])->name('reports.inbound_calls.add_to_pipeline');

        Route::get('/interview-reminder-report', [\App\Http\Controllers\InterviewReminderReportController::class, 'index'])->name('reports.interviewReminderReport');

        Route::get('/interview-reminder-review', [\App\Http\Controllers\InterviewReminderReviewController::class, 'popup'])->name('reports.interviewReminderReview');
        Route::post('/interview-reminder-review/remark', [\App\Http\Controllers\InterviewReminderReviewController::class, 'saveRemark'])->name('reports.interviewReminderReview.remark');
        Route::post('/interview-reminder-review/snooze', [\App\Http\Controllers\InterviewReminderReviewController::class, 'snooze'])->name('reports.interviewReminderReview.snooze');

        Route::any('/hr_birthdays', [ReportsController::class, 'hr_birthdays'])->middleware('checkFranchies');

        Route::get('/calling-sheet-report', [ReportsController::class, 'calling_sheet_report']);
        Route::post('/calling-sheet-report', [ReportsController::class, 'calling_sheet_report_data']);
        Route::get('/not-interested-calling-report', [ReportsController::class, 'notInterestedCallingReport'])->name('reports.notInterestedCallingReport');
        Route::post('/not-interested-calling-report', [ReportsController::class, 'notInterestedCallingReportData'])->name('reports.notInterestedCallingReportData');
        Route::post('/send-bulk-whatsapp-report', [ReportsController::class, 'sendBulkWhatsappReport'])->name('reports.sendBulkWhatsappReport');
        Route::post('/reapproach-candidate', [ReportsController::class, 'reapproachCandidate'])->name('reports.reapproachCandidate');
        Route::get('/my-reapproaches', [ReportsController::class, 'myReapproaches'])->name('reports.myReapproaches');
        Route::post('/update-reapproach-status', [ReportsController::class, 'updateReapproachStatus'])->name('reports.updateReapproachStatus');
        Route::get('/reapproach-report', [ReportsController::class, 'reapproachReport'])->name('reports.reapproachReport');
        Route::post('/reapproach-report', [ReportsController::class, 'reapproachReportData'])->name('reports.reapproachReportData');
        Route::get('/resume-matching-report', [ReportsController::class, 'resume_matching_report']);
        Route::post('/resume-matching-report', [ReportsController::class, 'resume_matching_report_data']);
        Route::get('/ get-calling-detail', [ReportsController::class, 'get_calling_detail']);
        //new reports
        Route::get('/candidate-rejoin-report', [ReportsController::class, 'candidate_rejoin_report']);
        Route::post('/candidate-rejoin-report-data', [ReportsController::class, 'candidate_rejoin_report_data']);

        Route::get('/company-report', [ReportsController::class, 'company_report'])->middleware('checkFranchies');
        Route::post('/company-report', [ReportsController::class, 'company_report_data']);
        Route::post('company-report-export', [ReportsController::class, 'company_report_export']);
        Route::get('/daily-lineup-report', [ReportsController::class, 'daily_lineup_report']);
        Route::post('/daily-lineup-report', [ReportsController::class, 'daily_lineup_report_data']);
        Route::post('/get-lineup-report', [ReportsController::class, 'get_lineup_report_data']);
        Route::post('/export-lineup-report', [ReportsController::class, 'export_lineup_report']);
        Route::post('/export-lineup-count', [ReportsController::class, 'exportLineupCount']);
        Route::post('/get-user-child', [ReportsController::class, 'get_user_child']);
        Route::post('/pipeline-report', [ReportsController::class, 'pipeline_report_data']);
        Route::get('/pipeline-report', [ReportsController::class, 'pipeline_report']);
        Route::get('/client-portal-jobs', [ReportsController::class, 'client_portal_jobs']);
        Route::get('/applied-candidate-report', [ReportsController::class, 'applied_candidate_report'])->middleware('checkFranchies');
        Route::post('/applied-candidate-report-data', [ReportsController::class, 'applied_candidate_report_data']);
        Route::get('/rejected-candidate-by-manager-report', [ReportsController::class, 'rejected_candidate_by_manager_report'])->middleware('checkFranchies');
        Route::post('/rejected-candidate-by-manager-report-data', [ReportsController::class, 'rejected_candidate_by_manager_report_data']);
        //LeaderBoard
        route::get('leader-board', [LeaderboardController::class, 'leaderBoard'])->middleware('checkFranchies');

        Route::get('/chrome-extension-report', [ReportsController::class, 'chrome_extension_report']);
        Route::post('/chrome-extension-report', [ReportsController::class, 'chrome_extension_report_data']);
        Route::post('/get-extension-data', [ReportsController::class, 'get_extension_data']);
        Route::post('/verify-by-manager', [ReportsController::class, 'verify_by_manager']);

        Route::get('/joining-report', [ReportsController::class, 'joining_report'])->middleware('checkFranchies');
        Route::post('/joining-report', [ReportsController::class, 'joining_report_data']);
        Route::get('/joining-report-export', [ReportsController::class, 'export_joining_report']);

        Route::get('/joining-consolidate-report', [ReportsController::class, 'consolidate_report'])->middleware('checkFranchies');
        Route::post('/joining-consolidate-report', [ReportsController::class, 'consolidate_report_data']);

        Route::get('/requirement-report', [ReportsController::class, 'requirement_report']);
        Route::post('/requirement-report', [ReportsController::class, 'requirement_report_data']);

        Route::get('/month-joining-report', [ReportsController::class, 'month_joining_report']);
        Route::post('/month-joining-report', [ReportsController::class, 'month_joining_report_data']);

        Route::get('/job-analysis-report', [ReportsController::class, 'job_analysis_report']);
        Route::post('/job-analysis-report', [ReportsController::class, 'job_analysis_report_data']);
        Route::get('/job-analysis-report-multiple', [ReportsController::class, 'job_analysis_report_miltiple']);
        Route::post('/job-analysis-report-multiple', [ReportsController::class, 'job_analysis_report_multiple_data']);

        Route::get('/client-allotment-report', [ReportsController::class, 'client_allotment_report'])->middleware('checkFranchies');
        Route::post('/client-allotment-report', [ReportsController::class, 'client_allotment_report_data']);
        Route::get('/client-previous-chat', [ReportsController::class, 'client_previous_chat']);
        Route::post('/store-company-chat', [ReportsController::class, 'store_company_chat']);
        Route::get('/achivement', [WeeklyAchivementController::class, 'weeklyAchivement']);
        Route::get('/get-hr-data', [ReportsController::class, 'getHrDataSevenDays']);

        Route::get('/payroll-report', [ReportsController::class, 'payrollReport']);
        Route::post('/payroll-report', [ReportsController::class, 'payrollReportData']);
        Route::post('/get-payroll-user-list', [ReportsController::class, 'getPayrollUserList']);
        //shiv bhiya
        Route::get('website-enquiry', [ReportsController::class, 'websiteEnquiry']);
        Route::match(['get', 'post'], 'enquiry-report-data', [ReportsController::class, 'enquiryReportData']);
        Route::get('email-whatsapp-report', [ReportsController::class, 'emailWhatsappReport']);
        Route::post('email-whatsapp-report-data', [ReportsController::class, 'emailWhatsappReportDate']);

        Route::get('consolidated-pipeline-report', [ReportsController::class, 'consolidatedPipelineReport']);
        Route::post('consolidated-pipeline-report', [ReportsController::class, 'consolidatedPipelineReportData']);
        Route::get('get-positions-by-user/{user_id}', [ReportsController::class, 'getPositionsByUser']);
        Route::get('send-to-hr-candidaite-details', [ReportsController::class, 'sendToHrCandidaiteDetails']);

        Route::get('bulk-email-report', [EmailController::class, 'bulkEmailToHrReport']);
        Route::post('bulk-email-report-data', [EmailController::class, 'bulkEmailToHrReportData']);
        Route::get('show-pipeline-candidate', [EmailController::class, 'showCandidate']);

        //reshedule interview report
        Route::get('reschedule-report', [ReportsController::class, 'rescheduleReport']);
        Route::post('reschedule-report-data', [ReportsController::class, 'rescheduleReportData']);
    });

    // Job Match With Resume
    // Route::get('analyse', [AnalyseController::class, 'analyse']);
    Route::post('get-match-result', [AnalyseController::class, 'getMatchResult']);
    Route::post('show-result', [AnalyseController::class, 'showResult']);
    Route::get('delete_sync_request/{id}', [AnalyseController::class, 'delete_sync_request']);

    //email attachment syncing
    Route::get('sync_email_attachments', [AnalyseController::class, 'sync_email_attachments']);
    Route::post('sync_email_attachments', [AnalyseController::class, 'sync_email_attachments_store']);
    Route::get('checkemail', [AnalyseController::class, 'checkemail']);

    //Multiple resume matching
    Route::get('multiple_resume_matching_list', [AnalyseController::class, 'multiple_resume_matching_list']);
    Route::get('multiple_resume_matching', [AnalyseController::class, 'multiple_resume_matching']);
    Route::post('multiple_resume_matching', [AnalyseController::class, 'multiple_resume_matching_result']);
    Route::get('multiple_resume_matching/view_analysed_result/{id}', [AnalyseController::class, 'view_analysed_result']);
    Route::get('multiple_resume_matching/reanalysed/{id}', [AnalyseController::class, 'reanalysed_matching_request']);

    Route::get('merge-old-happiest-data', [CloneOldDataController::class, 'mergeOldHappiestData']);

    Route::prefix('candidate-master')->group(function () {
        //shainki
        Route::get('generate-api-key', [CandidateMasterController::class, 'generateApiKeyPage']);
        //end shainki
        Route::get('/search-contact', [ResumeParserController::class, 'searchContact']);
        Route::get('dashboard', [CandidateMasterController::class, 'dashboard']);
        Route::get('upload_bulk_resume', [ResumeParserController::class, 'upload_bulk_resume']);
        Route::post('store_bulk_resume', [ResumeParserController::class, 'store_bulk_resume']);
        Route::post('store-single-resume', [ResumeParserController::class, 'store_single_resume']);
        Route::get('check-batch-status/{batch_id}', [ResumeParserController::class, 'check_batch_status'])->name('check.batch.status');
        Route::get('uploaded_resume_list', [ResumeParserController::class, 'uploaded_resume_list']);
        Route::match(['post', 'get'], 'not-edited-resume', [ResumeParserController::class, 'notEditedResume']);
        Route::get('get-all-candidate-count', [CandidateMasterController::class, 'getAllCandidateCount']);
        Route::get('get-all-onrole-count', [CandidateMasterController::class, 'onroleAllCandidateCount']);
        Route::get('get-all-offrole-count', [CandidateMasterController::class, 'offroleAllCandidateCount']);
        Route::get('get-all-franchise-count', [CandidateMasterController::class, 'franchiseAllCandidateCount']);
        Route::get('get-all-happiest-count', [CandidateMasterController::class, 'happiestAllCandidateCount']);
        Route::get('get-all-extension-count', [CandidateMasterController::class, 'totalExtensionCandidateCount']);
        Route::get('get-onrole-extension-count', [CandidateMasterController::class, 'onroleExtensionCandidateCount']);
        Route::get('get-offrole-extension-count', [CandidateMasterController::class, 'offroleExtensionCandidateCount']);
        Route::get('get-franchise-extension-count', [CandidateMasterController::class, 'franchiseExtensionCandidateCount']);
        Route::get('get-all-emailsync-count', [CandidateMasterController::class, 'totalEmailSyncCandidateCount']);
        Route::get('get-onrole-emailsync-count', [CandidateMasterController::class, 'onroleEmailSyncCandidateCount']);
        Route::get('get-offrole-emailsync-count', [CandidateMasterController::class, 'offroleEmailSyncCandidateCount']);
        Route::get('get-franchise-emailsync-count', [CandidateMasterController::class, 'franchiseEmailSyncCandidateCount']);
        Route::get('chrome-extension-report', [CandidateMasterController::class, 'extensionReport']);
        Route::get('clients', [CandidateMasterController::class, 'allClientsView']);
        Route::match(['post', 'get'], 'search-resumes', [ResumeParserController::class, 'searchResume']);
        Route::get('contact-enquiry', [ResumeParserController::class, 'contactEnquiry']);

        Route::get('get-quarter-wise-candidate-count/{quarter}', [CandidateMasterController::class, 'getQuarterWiseCandidateCount']);

        Route::get('/member-profile-create', [MemberController::class, 'memberProfileCreate'])->name('member-profile-create');
        Route::post('/store-profile', [MemberController::class, 'storeProfile'])->name('store-profile');
        Route::get('manage-order', [MemberController::class, 'manageOrder']);
        Route::post('manage-order', [MemberController::class, 'manageOrderSave']);
        Route::get('edit-profile/{id}/{page}', [MemberController::class, 'editProfile']);
        Route::get('profile-delete/{id}', [MemberController::class, 'ProfileDelete']);
        Route::post('update-profile/{id}', [MemberController::class, 'updateProfile']);
        Route::get('/get-response', [MemberController::class, 'getResponse']);
        Route::Post('search-category', [MemberController::class, 'searchCatagory']);
        Route::Get('serialno-check', [MemberController::class, 'serialnoCheck']);
        Route::post('search-name', [MemberController::class, 'searchName']);

        Route::get('finacial-Report', [InvestmentController::class, 'finacialReport']);
        Route::get('create-investment', [InvestmentController::class, 'createInvestment']);
        Route::post('store-investment', [InvestmentController::class, 'storeInvestment']);
        Route::get('investment-edit/{id}', [InvestmentController::class, 'investmentEdit']);
        Route::post('update-investment/{id}', [InvestmentController::class, 'updateInvestmentSave']);
        Route::get('/get-parents', [InvestmentController::class, 'getParents'])->name('get-parents');

        Route::get('candidate-list', [CandidateMasterController::class, 'candidateList']);
        Route::get('delete-financial-report/{id}', [InvestmentController::class, 'deleteFinancialReport'])->name('delete-financial-report');

        //shiv bhiya changes investor section
        Route::get('investor-updates', [InvestmentController::class, 'investorUpdateSection']);
        Route::post('update-section-store', [InvestmentController::class, 'updateSectionStore']);

        Route::post('add-section', [InvestmentController::class, 'addSection']);

        Route::get('section-list', [InvestmentController::class, 'sectionList']);
        Route::get('uploade-document', [InvestmentController::class, 'uploadeDocument']);
        Route::post('uploade-document/{id}', [InvestmentController::class, 'uploadeDocumentSave']);
        Route::get('investor-Delete/{id}', [InvestmentController::class, 'investorDelete']);
        Route::get('investor-update-edit/{id}', [InvestmentController::class, 'investorUpdateEdit']);
        Route::post('update-section-edit/{id}', [InvestmentController::class, 'investorUpdateEditStore']);
        Route::get('investor-doc-edit/{id}', [InvestmentController::class, 'investorDocEdit']);
        Route::get('investor-doc-list', [InvestmentController::class, 'investorDocList']);
        Route::post('investor-document-store/{id}', [InvestmentController::class, 'investorDocumentStore']);
        Route::get('investor-doc-Delete/{id}', [InvestmentController::class, 'investorDocDelete']);

        //New Import Candidte
        Route::get('new-import-candidate', [CandidateController::class, 'newImportCandidate']);
        Route::post('new-import-candidate', [CandidateController::class, 'newImportCandidateStore']);
        //Naukri Response Import (Candidate Master only)
        Route::get('naukri-import-candidate', [NaukriResponseImportController::class, 'index']);
        Route::post('naukri-import-candidate', [NaukriResponseImportController::class, 'import']);
        Route::get('download-naukri-sample', [NaukriResponseImportController::class, 'downloadSample']);
        // NSDC Candidate Data
        Route::get('nsdc-candidate-data', [NsdcCandidateDataController::class, 'index']);
        Route::post('nsdc-candidate-data/import', [NsdcCandidateDataController::class, 'import']);
        Route::get('nsdc-candidate-data/sample-download', [NsdcCandidateDataController::class, 'downloadSample']);
        Route::delete('nsdc-candidate-data/{id}', [NsdcCandidateDataController::class, 'destroy']);
        Route::post('nsdc-candidate-data/bulk-delete', [NsdcCandidateDataController::class, 'bulkDelete']);
    });


    Route::get('wira-ai/lead-remarks/{id}', [WiraAiCallController::class, 'leadRemarks'])->name('wira.ai.lead_remarks');
    Route::post('wira-ai/lead-remarks/{id}', [WiraAiCallController::class, 'storeLeadRemark'])->name('wira.ai.lead_remarks.store');
});

//Events
Route::any('add-events', [EventsController::class, 'index']);
Route::any('store-emp-event', [EventsController::class, 'StoreEvent']);
Route::any('delete-event/{id}', [EventsController::class, 'DeleteEvent']);
Route::get('/compareJsonToTable', [RelatedCandidateController::class, 'compareJsonToTable']);
Route::get('saveClientData', [ClientController::class, 'saveClientData']);

//Candidate Reponse
Route::get('apply_candidate_form/{id}/{portal}', [CandidateResponseController::class, 'appliedCandidate']);
Route::post('applied_candidate', [CandidateResponseController::class, 'candidateFromPortal']);
Route::get('facebook/{id}', [CommonController::class, 'sendToFacebookGroup']);

//preescreening form
Route::get('prescreening', [RelatedCandidateController::class, 'prescreening']);
Route::post('prescreening/store-data/{id}', [RelatedCandidateController::class, 'prescreeningStoreData']);
Route::get('prescreening/thank-you', function () {
    return view('pages.related_candidate.prescreening.thankyou_page');
});

// Tracker
Route::post('download-tracker', [TrackerController::class, 'exportToExcel']);
Route::get('cloneCandidateData', [CandidateController::class, 'cloneCandidateData']);

//Check
Route::get('test', [CandidateController::class, 'test']);

Route::get('download/{path}', [CandidateController::class, 'download']);

//Client Purposes Only
Route::prefix('showcase/v2/sushma')->group(function () {
    Route::get('integration', [ConfigrationController::class, 'integration']);
    Route::post('add-integration-details', [ConfigrationController::class, 'add_integration']);
    Route::get('add-team-member/{id}', [ConfigrationController::class, 'add_member']);
    Route::post('store-member-details', [ConfigrationController::class, 'store_member']);
});

// shine job posting test
Route::get('shine-job-test', [ShineTestController::class, 'shineForm']);
Route::post('get-shine-details', [ShineTestController::class, 'shineFormSubmit']);

// new job posting test routes

Route::get('jobisite', [NewJobPostingController::class, 'jobisite']);
Route::post('send-to-jobisite', [NewJobPostingController::class, 'sendToJobisite']);
Route::get('greenhouse', [NewJobPostingController::class, 'greenhouse']);
Route::post('send-to-greenhouse', [NewJobPostingController::class, 'sendToGreenhouse']);
Route::get('monster', [NewJobPostingController::class, 'monster']);
Route::post('send-to-monster', [NewJobPostingController::class, 'sendToMonster']);
Route::get('learn4good', [NewJobPostingController::class, 'learn4good']);
Route::post('send-to-learn4good', [NewJobPostingController::class, 'sendToLearn4good']);
Route::get('eluta', [NewJobPostingController::class, 'eluta']);
Route::post('send-to-eluta', [NewJobPostingController::class, 'sendToEluta']);
Route::get('jobgrin', [NewJobPostingController::class, 'jobgrin']);
Route::post('send-to-jobgrin', [NewJobPostingController::class, 'sendToJobgrin']);
Route::get('jobinventory', [NewJobPostingController::class, 'jobinventory']);
Route::post('send-to-jobinventory', [NewJobPostingController::class, 'sendToJobinventory']);
Route::get('careerbliss', [NewJobPostingController::class, 'careerbliss']);
Route::post('send-to-careerbliss', [NewJobPostingController::class, 'sendToCareerbliss']);
Route::get('jobswype', [NewJobPostingController::class, 'jobswype']);
Route::post('send-to-jobswype', [NewJobPostingController::class, 'sendToJobswype']);
Route::get('clickIndia', [NewJobPostingController::class, 'clickIndia']);
Route::post('send-to-clickIndia', [NewJobPostingController::class, 'sendToClickIndia']);
Route::get('new-monster', [NewJobPostingController::class, 'newMonster']);
Route::get('getIndustry', [NewJobPostingController::class, 'getIndustry']);
Route::post('send-to-newmonster', [NewJobPostingController::class, 'sendToNewMonster']);
Route::get('talent', [NewJobPostingController::class, 'talent']);
Route::get('reed', [NewJobPostingController::class, 'reed']);
Route::post('send-to-reed', [NewJobPostingController::class, 'sendToReed']);

// existing job posting route whiteforce
Route::post('add-position', [JobPostingController::class, 'position']);
Route::get('job-is-job', [JobPostingController::class, 'jobisjob']);
Route::get('new-monster', [JobPostingController::class, 'newMonster']);
Route::get('getIndustry', [PositionController::class, 'getIndustry']);
Route::post('send-to-newmonster', [JobPostingController::class, 'sendToNewMonster']);
Route::get('userTxt', [NewJobPostingController::class, 'user']);
Route::get('getshine/{id}', [NewJobPostingController::class, 'shine']);

Route::get('xml', [NewJobPostingController::class, 'xml']);
Route::get('xml', [NewJobPostingController::class, 'xml']);

Route::get('show-question-answer', [PositionController::class, 'showQuestionAnswer']);
Route::get('show-posting-status', [PositionController::class, 'show_posting_status']);
Route::post('save-questionAndAnswer', [PositionController::class, 'saveQuestionAndAnswer']);

/*****Joining Form Formalities******/
Route::get('joining-form/basic-details', [JoiningCandidateController::class, 'basicDetails']);
Route::post('store-basic-details', [JoiningCandidateController::class, 'storeBasicDetails']);

// step -2
Route::get('joining-form/education', [JoiningCandidateController::class, 'education']);
Route::post('store-education', [JoiningCandidateController::class, 'storeEducation']);

//step -3
Route::get('joining-form/bank-details', [JoiningCandidateController::class, 'bankDetails']);
Route::post('store-bank-details', [JoiningCandidateController::class, 'storeBankDetails']);

//step -4
Route::get('joining-form/work-experience', [JoiningCandidateController::class, 'workExperience']);
Route::post('store-work-experience', [JoiningCandidateController::class, 'storeWorkExperience']);

//step -5
Route::get('joining-form/skills', [JoiningCandidateController::class, 'skills']);
Route::any('store-skills', [JoiningCandidateController::class, 'storeSkills']);

//step -6
Route::get('joining-form/thankyou', [JoiningCandidateController::class, 'thankyou']);
Route::get('approved-newjoinee', [JoiningCandidateController::class, 'approvedNewjoinee']);
Route::any('approvedNewjoinee', [ApiController::class, 'approvedNewjoinee']);
Route::get('candidateapproval/{id}', [JoiningCandidateController::class, 'candidateapproval']);

Route::get('join', [JoiningCandidateController::class, 'join']);
Route::post('sendjoiningform', [JoiningCandidateController::class, 'sendjoinform']);
Route::get('newjoinee', [JoiningCandidateController::class, 'newjoinee']);
Route::get('receiver-list', [JoiningCandidateController::class, 'receiverEmail']);
Route::get('newjoineefulldetail/{id}', [JoiningCandidateController::class, 'newjoineefulldetail']);
Route::any('getstate/{country}', [JoiningCandidateController::class, 'get_state']);
Route::any('getcity/{state}', [JoiningCandidateController::class, 'get_city']);

// All of these read or change the logged-in user's data (Auth::user()), so they need a session
Route::group(['middleware' => 'auth'], function () {
    Route::any('add-update-popup', [HomeController::class, 'addUpdate']);
    Route::post('save-software-update', [HomeController::class, 'saveSoftwareUpdate']);
    Route::get('delete-software-update/{id}', [HomeController::class, 'deleteSoftwareUpdate']);
    Route::any('show-popup-user', [HomeController::class, 'showPopupUser']);
    Route::any('close-popup-user', [HomeController::class, 'closePopupUser']);
    Route::get('latest-updates', [HomeController::class, 'latestUpdates']);
    Route::get('check-prescreening-reverts', [HomeController::class, 'checkPrescreeningReverts']);
});

Route::post('dismiss-prescreening-popup', [HomeController::class, 'dismissPrescreeningPopup']);
Route::get('scheduleInterview', [NewSendMailController::class, 'scheduleInterview']);
Route::post('send-jd/{id}', [NewSendMailController::class, 'send_jd']);
Route::get('generate-app-password', [NewSendMailController::class, 'generate_app_password']);
Route::post('store-app-password', [NewSendMailController::class, 'store_app_password']);

/*****Joining Form Formalities******/

Route::get('testAsdf', [ResumeParserController::class, 'testing']);
Route::post('recreate-same-position', [PositionController::class, 'recreate_position']);

Route::get('mpdf-batch-header', [BatchController::class, 'mpdfBatchHeader']);
Route::get('mview-batch-header', [BatchController::class, 'batchHeaderView']);
Route::get('python-batch-header', [BatchController::class, 'pythonBatchHeader']);

Route::post('quicker-candidate-import', [CandidateController::class, 'quickerCandidateImport']);
Route::post('naukri-candidate-import', [NaukriResponseImportController::class, 'import']);

Route::get('getParentRoll/{id}', [CandidateMasterController::class, 'getSoftwareCategoryParent']);
Route::get('getChildrenRoll/{id}', [CandidateMasterController::class, 'getSoftwareCategoryChild']);
Route::post('get-master-extension-data', [CandidateMasterController::class, 'extension_report_data']);
// Route::get('export', [CandidateMasterController::class, 'export']);

Route::get('testing-matching-resume', [AnalyseController::class, 'testingMatchingResume']);

route::get('get-state/{country}', [LocationController::class, 'stateList']);
route::get('get-city/{state}', [LocationController::class, 'cityList']);

Route::get('incentive-create', [incentiveController::class, 'incentiveCreate']);
Route::post('incentive-store', [incentiveController::class, 'incentiveStore']);
Route::match(['get', 'post'], 'incentive-list', [incentiveController::class, 'incentiveList']);
Route::get('edit-incentive/{id}', [incentiveController::class, 'editIncentive']);
Route::post('edit-incentive/{id}', [incentiveController::class, 'editIncentiveSave']);
Route::get('delete-incentive/{id}', [incentiveController::class, 'deleteIncentive']);
Route::post('check-incentive', [IncentiveController::class, 'checkIncentive']);
Route::match(['get', 'post'], 'search-progress', [IncentiveController::class, 'searchProgress']);
Route::get('show-mom-form', [WeeklyAchivementController::class, 'momForm']);
Route::post('save-meeting-tasks', [WeeklyAchivementController::class, 'momSave']);
Route::get('get-mom-tasks', [WeeklyAchivementController::class, 'momTasks']);
Route::post('mark-task-complete', [WeeklyAchivementController::class, 'momTasksComplete']);

Route::prefix('nsdc')->group(function () {
    Route::get('approch-list/{contact}', [NsdcController::class, 'approchList']);
    Route::get('nsdc-dashboard', [NsdcController::class, 'nsdcDashboard']);
    Route::get('add-user', [NsdcController::class, 'addUser']);
    Route::post('store', [NsdcController::class, 'nsdcEnqueryStore'])->name('nsdc.store');
    Route::post('nsdc-import', [NsdcController::class, 'nsdcImport'])->name('nsdc-import');

    Route::get('nsdc-enquiry-list', [NsdcController::class, 'nsdcEnquiryList']);
    Route::Match(['GET', 'POST'], 'search-nsdc', [NsdcController::class, 'searchNsdc']);
    Route::Match(['GET', 'POST'], 'search-nsdc-wati', [BulkWhatsappController::class, 'searchNsdcWati']);
    Route::get('edit-nsdc-enq/{id}', [NsdcController::class, 'editNsdcEnq'])->name('edit-nsdc-enq');
    Route::get('delete-nsdc-enq/{id}', [NsdcController::class, 'deleteNsdcEnq'])->name('delete-nsdc-enq');
    Route::Post('nsdc-edit-save/{id}', [NsdcController::class, 'nsdcEditSaveData'])->name('nsdc-edit-save');
    Route::get('nsdc-remark/{id}', [NsdcController::class, 'nsdcRemark']);
    Route::Post('remark-save/{id}', [NsdcController::class, 'nsdcRemarkSave']);
    Route::post('nsdc-status-change', [NsdcController::class, 'nsdcStatusChange']);
    Route::get('/daily-lineup-report', [NsdcController::class, 'daily_lineup_report']);
    Route::post('/daily-lineup-report', [NsdcController::class, 'daily_lineup_report_data']);
    // new shiv
    Route::get('nsdc-calling-sheet', [NsdcController::class, 'nsdcCallingSheet']);
    route::post('nsdc-import-excel', [NsdcController::class, 'nsdcCallingSheetData']);
    Route::post('nsdc-calling-sheet-import', [NsdcController::class, 'nsdcCallingSheetImport']);
    Route::get('nsdc-sheet/{id}', [NsdcController::class, 'nsdcSheet']);
    Route::get('nsdc-bulk-delete/', [NsdcController::class, 'nsdcBulkDelete']);
    Route::match(['get', 'post'], 'nsdc-delete-excel/{id}', [NsdcController::class, 'nsdcDeleteExcel']);


    Route::get('promotional-message', [NsdcCandidateDataController::class, 'promotionalMessage']);
    Route::post('promotional-message', [NsdcCandidateDataController::class, 'promotionalMessagePost']);
    Route::get('promotional-message-report', [NsdcCandidateDataController::class, 'indexR']);

    // NAPS Data (Jabalpur NSDC candidate data for NSDC users)
    Route::middleware('auth')->group(function () {
        Route::get('naps-data', [NapsDataController::class, 'index']);
        Route::post('naps-data/{id}/approach', [NapsDataController::class, 'saveApproach']);
        Route::post('naps-data/{id}/convert', [NapsDataController::class, 'convertToEnquiry']);
        Route::get('naps-data/{id}/remarks', [NapsDataController::class, 'remarkHistory']);
    });
});

Route::get('remove-email', [PipelineController::class, 'removeEmail']);

Route::get('job-grin.xml', [CanadaJobController::class, 'jobGrin']);
Route::get('canada-jobs.xml', [CanadaJobController::class, 'canadaJobsFeed']);

Route::post('reports/interview-pannel-report-export', [ReportsController::class, 'exportInterviewReport'])->name('interview.report.export');

Route::get('/send-email', [EmailController::class, 'sendEmail']);
Route::get('bulk-email-to-hr', [EmailController::class, 'bulkEmailToHr']);
Route::post('bulk-email-to-hr', [EmailController::class, 'bulkEmailToHrData']);
Route::post('get-link-batch-header', [EmailController::class, 'batchHeaderGet']);
Route::get('bulk-email-to-hr-sidebar', [EmailController::class, 'bulkEmailToHrSidebar']);
Route::get('bulk-batch-header-update', [EmailController::class, 'bulkBatchHeaderUpdate']);
Route::get('batch/header-url', [EmailController::class, 'headerUrl']);
Route::post('batch/header-upload', [EmailController::class, 'uploadHeader']);

Route::get('/pipeline/exports/download', function (Request $request) {
    if (! $request->hasValidSignature()) {
        abort(403);
    }
    $path = $request->query('path'); // from signedRoute param

    if (! Storage::exists($path)) {
        abort(404);
    }
    $fullPath = storage_path('app/' . $path);

    return response()->download($fullPath);
})->name('pipeline.exports.download');
//New + exsting export  Candidate
Route::get('get-candidate-data', [CandidateController::class, 'getCandidateData']);
Route::get('export-new-candidate-data', [CandidateController::class, 'exportNewCandidateData']);
Route::get('/get-roles-by-location', [CandidateController::class, 'getRolesByLocation']);
Route::get('get-location-by-candidate_type', [CandidateController::class, 'getLocationByCandidateType']);

Route::get('bulk-email-to-hr', [EmailController::class, 'bulkEmailToHr']);
Route::post('bulk-email-to-hr', [EmailController::class, 'sendTrackerAndBatchHeader']);

Route::match(['get', 'post'], 'manager-wise-candidate', [EmailController::class, 'managerWiseCandidate']);
Route::get('search-candidates', [EmailController::class, 'searchCandidates'])->name('search-candidates');
Route::get('check-bulk-email-status', [EmailController::class, 'checkBulkEmailStatus']);
Route::get('bulk-emails', [EmailController::class, 'bulkEmails']);

// MOM (Minutes of Meeting) Routes
Route::prefix('accounts-user')->group(function () {
    Route::get('create-mom', [MomController::class, 'createMom']);
    Route::post('store-mom', [MomController::class, 'storeMom']);
    Route::get('view-mom/{id}', [MomController::class, 'viewMom']);
    Route::post('mom-comment/{id}', [MomController::class, 'storeComment']);
    Route::post('delete-mom/{id}', [MomController::class, 'deleteMom']);
    Route::post('update-task-status/{id}', [MomController::class, 'updateTaskStatus']);
});
Route::post('/export-calling-sheet', [ReportsController::class, 'export_calling_sheet']);
Route::get('applied-candidate-list', [CandidateResponseController::class, 'appliedCandidateList']);

Route::get('enquiry-change-status', [EnquiryController::class, 'enquiryChangeStatus']);
Route::post('/enquiry-change-status-save', [EnquiryController::class, 'saveStatus']);
Route::post('store-remark', [EnquiryController::class, 'storeRemark']);

Route::prefix('news-room')->group(function () {
    Route::get('news-room', [NewsRoomController::class, 'newsRoom']);
    Route::post('store-news-room', [NewsRoomController::class, 'storeStoreRoom']);
    Route::get('show-news_room', [NewsRoomController::class, 'showNewsRoom']);
    Route::get('edit-news_room/{id}', [NewsRoomController::class, 'editNewsRoom']);
    Route::post('update-news_room/{id}', [NewsRoomController::class, 'updateNewsRoom']);
    Route::get('delete-news_room/{id}', [NewsRoomController::class, 'deleteNewsRoom']);
});
//wf attendance
Route::get('import-employee-attendance', [EsslAttendanceController::class, 'importEmployeeAttendance'])->name('attendance.import');
Route::post('/attendance/holiday/store', [EsslAttendanceController::class, 'storeHoliday'])->name('attendance.holiday.store');
Route::get('/attendance/holiday/delete/{id}', [EsslAttendanceController::class, 'deleteHoliday'])->name('attendance.holiday.delete');
Route::get('/attendance/holiday/list', [EsslAttendanceController::class, 'getHolidays'])->name('attendance.holiday.list');

Route::get(
    '/attendance/export-absent-summary',
    [EsslAttendanceController::class, 'exportAbsentSummary']
)->name('attendance.export.absent.summary');
Route::post('import-employee-attendance', [EsslAttendanceController::class, 'importEmployeeAttendanceStore'])->name('attendance.import.store');
Route::post('import-biometric-attendance', [EsslAttendanceController::class, 'importBiometricAttendanceStore'])->name('attendance.import.biometric.store');
Route::get('export-user-attendance', [EsslAttendanceController::class, 'exportUserAttendance'])->name('attendance.export.user');
Route::get('/attendance/employee-monthly', [EsslAttendanceController::class, 'employeeMonthlyAjax']);
Route::get('/attendance/export-excel', [EsslAttendanceController::class, 'exportAttendanceExcel'])
    ->name('attendance.export.excel');
Route::get('/attendance/export-detailed-excel', [EsslAttendanceController::class, 'exportDetailedAttendanceExcel'])
    ->name('attendance.export.detailed');
Route::get('/attendance/export-essl-matrix', [EsslAttendanceController::class, 'exportEsslMatrixExcel'])
    ->name('attendance.export.essl_matrix');
Route::get('add-to-pipeline', [PipelineController::class, 'addToPipelineFromAppliedCandidate'])->name('add.to.pipeline');

Route::get(
    '/emp-mapping',
    [EsslAttendanceController::class, 'empMapping']
);
Route::post(
    '/upload-emp-mapping',
    [EsslAttendanceController::class, 'uploadEmpMapping']
)->name('emp.mapping.upload');
Route::get(
    '/attendance/recalculate',
    [EsslAttendanceController::class, 'recalculateAttendance']
)->name('attendance.recalculate');

// wati morris sir
Route::get('/bulk-whatsapp', [BulkWhatsappController::class, 'importContactsPage']);
Route::post('/import-contacts', [BulkWhatsappController::class, 'importContacts']);
Route::get('search-positions', [CandidateController::class, 'searchPosition']);

//q&a
Route::post('generate-questionAndAnswer', [PositionController::class, 'generateAndSaveQna']);

Route::get('/clear-project-cache', function () {

    Artisan::call('cache:clear');
    Artisan::call('config:clear');
    Artisan::call('route:clear');
    Artisan::call('view:clear');
    Artisan::call('optimize:clear');

    return response()->json([
        'status' => true,
        'message' => 'Project cache cleared successfully',
    ]);
});
Route::get('pipeline-candidate-remark', [ReportsController::class, 'pipelineCandidateRemark']);
Route::post('pipeline-report-remark-data', [ReportsController::class, 'pipelineReportRemarkData']);

//temprary campaign routes for sending  whatsApp to candidates
Route::get('position-wise-sent', [NotAttendController::class, 'positionWiseReport']);
Route::match(['get', 'post'], 'search-position-wise', [NotAttendController::class, 'searchPosition']);
Route::get('candidate-for-message', [NotAttendController::class, 'positionWiseReportData']);
Route::get('show-report-wati', [NotAttendController::class, 'showReportWati']);
Route::get('add-candidate-from-position', [CandidateController::class, 'addCandidateFromPosition']);
// Route::get(
//     '/export-position-wise-candidates',
//     [NotAttendController::class, 'exportPositionWiseCandidates']
// )->name('export.position.candidates');

// add candidate from position to pipeline
Route::get('add-new-candidate-model', [CandidateController::class, 'addNewCandidateModel']);
Route::post('candidate-store-from-position', [CandidateController::class, 'candidateStoreFromPosition'])->name('candidate.store.from.position');
//email sync
Route::post('new_sync_email_attachments', [AnalyseController::class, 'new_sync_email_attachments']);

Route::get('/start-ai-call', [AiCallController::class, 'start']);
Route::post('/ai-call-flow', [AiCallController::class, 'flow'])->name('ai.call.flow');

Route::prefix('batch-header')->group(function () {
    Route::get(
        'generate-new/{pipeline_id}/{position_id}/{candidate_id}',
        [PipelineController::class, 'generateNewBatchHeader']
    );
    Route::get(
        'download-new/{filename}',
        [PipelineController::class, 'downloadNewBatchHeader']
    );
    Route::post(
        'download-bulk-new',
        [PipelineController::class, 'downloadBulkNewBatchHeader']
    );
});
Route::get('new_related_candidate/{position_id}', [RelatedCandidateController::class, 'new_related_candidate']);

Route::post('/send-sms', [BulkWhatsappController::class, 'sendSms'])->name('send.sms');

Route::post('send-bulk-email-nsdc', [BulkWhatsappController::class, 'sendBulkEmailNsdc']);
Route::get('/nsdc/email-log-report', [BulkWhatsappController::class, 'nsdcEmailLogReport'])->name('nsdc.email.log.report');

Route::get('/nsdc-enquiry-list-for-wati', [BulkWhatsappController::class, 'nsdcEnquiryListForWati'])->name('nsdc.enquiry.list.for.wati');
Route::get('/wati-sms-report', [BulkWhatsappController::class, 'watiSmsReport'])->name('wati.sms.report');
Route::get('nsdc-status-history/{enquiry_id}', [NsdcController::class, 'nsdcStatusHistory'])->name('nsdc.status.history');

Route::get('total-count', [ReportsController::class, 'totalCount'])->name('total.count');

// Reschedule Not Attend Candidates
Route::middleware(['auth'])->group(function () {
    Route::get('not-attend-reschedule', [RescheduleNotAttendController::class, 'index']);
    Route::get('not-attend-reschedule/search-positions', [RescheduleNotAttendController::class, 'searchPositions']);
    Route::post('not-attend-reschedule/get-candidates', [RescheduleNotAttendController::class, 'getCandidates']);
    Route::post('not-attend-reschedule/process', [RescheduleNotAttendController::class, 'rescheduleCandidates']);

    // WhatsApp monitoring report routes
    Route::get('whatsapp-monitoring-report', [ReportsController::class, 'whatsappMonitoringReport'])->name('whatsapp.monitoring.report');
    Route::get('whatsapp-monitoring-report/metrics', [ReportsController::class, 'whatsappMonitoringMetrics'])->name('whatsapp.monitoring.metrics');
    Route::get('whatsapp-monitoring-report/conversation/{phone}', [ReportsController::class, 'whatsappConversationTimeline']);
});
Route::get('test-auto-mails', [RelatedCandidateController::class, 'testAutoMails']);
Route::get('automated-mails-report', [RelatedCandidateController::class, 'automatedMailsReport'])->name('automated_mails_report');

//shiv changes

Route::get('related-candidate-whatsapp-message-report', [RelatedCandidateController::class, 'relatedCandidateWhatsappMessageReport'])->name('related.candidate.whatsapp.message.report');
Route::get('related-candidate-report/detail', [RelatedCandidateController::class, 'relatedCandidateReportDetail'])->name('related.candidate.report.detail');
Route::post('related-candidate-position-list', [RelatedCandidateController::class, 'relatedCandidatePositionList'])
    ->name('related-candidate-position-list');

Route::get('/mail-status-report', [ReportsController::class, 'mailStatusReport']);
Route::post('test-app-password', [NewSendMailController::class, 'testAppPassword']);

//shiv changes

Route::match(['get', 'post'], '/interview-schedule-report', [InterviewScheduleController::class, 'interviewScheduleReport'])->name('interview.schedule.report');

Route::get('prescreening-new', [InterviewScheduleController::class, 'prescreeningNew'])->name('prescreening.new');

Route::post('validate-aadhar', [PipelineController::class, 'validateAadhar']);

Route::post('wira-ai/webhook', [WiraAiCallController::class, 'handleWebhook'])->name('wira.ai.webhook');
Route::get('wira-ai/debug-logs', [WiraAiCallController::class, 'debugLogs'])->name('wira.ai.debug_logs');
Route::match(['get', 'post'], 'wira-ai/sync-software-categories', [WiraAiCallController::class, 'syncSoftwareCategories'])->name('wira.ai.sync_software_categories');
Route::post('wira-ai/add-to-pipeline', [WiraAiCallController::class, 'addToPipeline'])->name('wira.ai.add_to_pipeline');

Route::get('/job-sitemap.xml', [JobSitemapController::class, 'index'])->name('job.sitemap');

@include('partner.php');

Route::get('wira-ai/cost-analysis', [WiraAiCallController::class, 'costAnalysisReport'])->name('wira.ai.cost_analysis');
Route::match(['get', 'post'], 'wira-ai/reinitiate-calls-by-date', [WiraAiCallController::class, 'reinitiateCallsByDate'])->name('wira.ai.reinitiate_by_date');

Route::get('/clear-api-cache', function () {
    Cache::forget('job-sitemap.xml');
    return response()->json([
        'success' => true,
        'message' => 'API cache cleared successfully'
    ]);
});

Route::match(['get', 'post'], 'api/public/debug-related-candidates/{position_id}', [\App\Http\Controllers\RelatedCandidateController::class, 'apiDebugRelatedCandidates']);

Route::match(['get', 'post'], 'wira-ai/sync-realtime-api-history', [WiraAiCallController::class, 'syncRealtimeApiHistory'])->name('wira.ai.sync_realtime_api');

Route::get('get-candidates/{id}', [CandidateController::class, 'getCandidatesByID']);

Route::get('/batch-header/download-new-2026/{filename}', [PipelineController::class, 'downloadNewBatchHeader2026']);


// Monthly Position Requirement Report & Import
Route::get('/reports/monthly-requirement', [MonthlyRequirementController::class, 'index'])->name('monthly.requirement.report');
Route::get('/reports/monthly-requirement/download-sample', [MonthlyRequirementController::class, 'downloadSample'])->name('monthly.requirement.download_sample');
Route::post('/reports/monthly-requirement/import', [MonthlyRequirementController::class, 'importExcel'])->name('monthly.requirement.import');
Route::post('/reports/monthly-requirement/store', [MonthlyRequirementController::class, 'store'])->name('monthly.requirement.store');
Route::put('/reports/monthly-requirement/{id}', [MonthlyRequirementController::class, 'update'])->name('monthly.requirement.update');
Route::delete('/reports/monthly-requirement/{id}', [MonthlyRequirementController::class, 'destroy'])->name('monthly.requirement.destroy');
Route::get('/reports/monthly-requirement/export', [MonthlyRequirementController::class, 'exportReport'])->name('monthly.requirement.export');

// Joined Candidate Registration Code Management
Route::get('/reports/joined-candidate-registration', [JoinedCandidateRegistrationController::class, 'index'])->name('joined.candidate.registration');
Route::post('/reports/joined-candidate-registration/save-code', [JoinedCandidateRegistrationController::class, 'saveRegistrationCode'])->name('joined.candidate.save_code');
Route::post('/reports/joined-candidate-registration/unlock', [JoinedCandidateRegistrationController::class, 'unlockCandidate'])->name('joined.candidate.unlock');
Route::post('/reports/joined-candidate-registration/lock', [JoinedCandidateRegistrationController::class, 'lockCandidate'])->name('joined.candidate.lock');
Route::get('/reports/joined-candidate-registration/export', [JoinedCandidateRegistrationController::class, 'export'])->name('joined.candidate.export');
Route::post('/reports/joined-candidate-registration/sync-payroll', [JoinedCandidateRegistrationController::class, 'syncPayrollCodes'])->name('joined.candidate.sync_payroll');
Route::post('/reports/joined-candidate-registration/sync-single', [JoinedCandidateRegistrationController::class, 'syncSingleCandidate'])->name('joined.candidate.sync_single');



// Online Incentive Claim Management Routes
Route::middleware(['auth'])->group(function () {
    Route::get('incentive-claim/admin-formats', [\App\Http\Controllers\IncentiveClaimController::class, 'adminFormats'])->name('incentive.admin_formats');
    Route::post('incentive-claim/store-format', [\App\Http\Controllers\IncentiveClaimController::class, 'storeFormat'])->name('incentive.store_format');
    Route::post('incentive-claim/save-slab', [\App\Http\Controllers\IncentiveClaimController::class, 'saveSlab'])->name('incentive.save_slab');
    Route::get('incentive-claim/delete-slab/{id}', [\App\Http\Controllers\IncentiveClaimController::class, 'deleteSlab'])->name('incentive.delete_slab');
    Route::post('incentive-claim/update-user-hierarchy', [\App\Http\Controllers\IncentiveClaimController::class, 'updateUserHierarchy'])->name('incentive.update_user_hierarchy');

    Route::get('incentive-claim/apply', [\App\Http\Controllers\IncentiveClaimController::class, 'recruiterClaimForm'])->name('incentive.claim_form');
    Route::post('incentive-claim/update-pipeline-invoice', [\App\Http\Controllers\IncentiveClaimController::class, 'updatePipelineInvoice'])->name('incentive.update_pipeline_invoice');
    Route::post('incentive-claim/calculate', [\App\Http\Controllers\IncentiveClaimController::class, 'calculateClaim'])->name('incentive.calculate');

    Route::post('incentive-claim/store', [\App\Http\Controllers\IncentiveClaimController::class, 'storeClaim'])->name('incentive.store_claim');
    Route::get('incentive-claim/my-claims', [\App\Http\Controllers\IncentiveClaimController::class, 'myClaims'])->name('incentive.my_claims');

    Route::get('incentive-claim/accounts-panel', [\App\Http\Controllers\IncentiveClaimController::class, 'accountsPanel'])->name('incentive.accounts_panel');
    Route::post('incentive-claim/approve/{id}', [\App\Http\Controllers\IncentiveClaimController::class, 'approveClaim'])->name('incentive.approve');
    // Admin: onrole payout settings (60% abhi / 30 din baad) save karna. Is change mein naya hai.
    Route::post('incentive-claim/format-settings', [\App\Http\Controllers\IncentiveClaimController::class, 'saveFormatSettings'])->name('incentive.save_format_settings');

    Route::post('incentive-claim/recheck-candidate', [\App\Http\Controllers\IncentiveClaimController::class, 'recheckCandidate'])->name('incentive.recheck_candidate');

    Route::post('incentive-claim/set-candidate-type', [\App\Http\Controllers\IncentiveClaimController::class, 'setCandidateType'])->name('incentive.set_candidate_type');

    Route::get('incentive-claim/my-slabs', [\App\Http\Controllers\IncentiveClaimController::class, 'mySlabs'])->name('incentive.my_slabs');

    Route::get('/reports/whatsapp-pipeline', [App\Http\Controllers\WhatsappPipelineReportController::class, 'index'])
        ->name('reports.whatsapp.pipeline');
});


// Whiteforce Facebook Posters Explorer
Route::middleware(['auth'])->group(function () {
    Route::get('whiteforce-posters', [WhiteforcePosterController::class, 'index'])->name('whiteforce.posters');
    Route::get('whiteforce-posters/download', [WhiteforcePosterController::class, 'downloadPoster'])->name('whiteforce.posters.download');
    Route::get('/candidate-whatsapp-report', [ChromeExtensionController::class, 'whatsappReport'])->name('candidate.whatsapp.report');
});

Route::group([], function () {
    Route::get('/fill-data/{enc_id}', [ShineDataController::class, 'shineData'])->where('enc_id', '[A-Za-z0-9\-_]+')->name('shine_data.show');
    Route::post('/fill-data/{enc_id}/parse', [ShineDataController::class, 'parse'])->where('enc_id', '[A-Za-z0-9\-_]+')->middleware('throttle:10,1')->name('shine_data.parse');
    Route::post('/fill-data/{enc_id}/save', [ShineDataController::class, 'save'])->where('enc_id', '[A-Za-z0-9\-_]+')->middleware('throttle:20,1')->name('shine_data.save');
    Route::post('/lookup', [ShineDataController::class, 'lookup'])->name('candidate_profile.lookup');
});


Route::get('/new-updates', [NewUpdateController::class, 'listUpdates']);
Route::get('/new-updates/add', [NewUpdateController::class, 'addUpdate']);
Route::post('/new-updates/store', [NewUpdateController::class, 'storeUpdate']);
Route::get('/new-updates/edit/{id}', [NewUpdateController::class, 'edit']);
Route::post('/new-updates/update/{id}', [NewUpdateController::class, 'update']);
Route::get('/new-updates/delete/{id}', [NewUpdateController::class, 'delete']);


Route::middleware(['auth'])->group(function () {
    Route::get('/sixmonth-candidates-report', [DataManagementController::class, 'index'])->name('sixmonth.candidates.report');
    Route::post('whatsapp-report/remark', [ReportsController::class, 'storeWhatsappRemark'])->name('whatsapp.remark.store');
    Route::get('whatsapp-report/remarks', [ReportsController::class, 'whatsappRemarks'])->name('whatsapp.remark.list');
    Route::get('pipeline-auto-shift-report', [PipelineAutoShiftReportController::class, 'index'])->name('pipeline.auto.shift.report');
});

include('xmllinks.php');
