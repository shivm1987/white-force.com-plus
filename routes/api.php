<?php

use App\Http\Controllers\ApiController;
use App\Http\Controllers\AppApiController;
use App\Http\Controllers\CanadaJobController;
use App\Http\Controllers\CandidateAuthController;
use App\Http\Controllers\CandidateResponseController;
use App\Http\Controllers\ChromeExtensionController;
use App\Http\Controllers\CommonController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InrernsalaController;
use App\Http\Controllers\InternshipApiController;
use App\Http\Controllers\NewJobPostingController;
use App\Http\Controllers\NewSendMailController;
use App\Http\Controllers\PipelineController;
use App\Http\Controllers\PrescreeningController;
use App\Http\Controllers\TimesjobController;
use App\Http\Controllers\ReferralController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WiraAiController;
use App\Http\Controllers\RelatedCandidateController;
use App\Http\Controllers\UserController;

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: X-Requested-With,Content-Type');
header('Access-Control-Allow-Methods: POST,GET,OPTIONS');

route::get('position_report', [HomeController::class, 'positionReport']);

/*********************Allot Client*************************/
Route::get('getUserList/{software_category}', [ApiController::class, 'getUserListByType']);
Route::post('allot-client-to-manager', [ApiController::class, 'allotClientManager']);
Route::get('UserName/{id}', [ApiController::class, 'UserName']);
Route::get('UserNameId/{id}', [ApiController::class, 'UserNameId']);
/*********************Allot Client*************************/

/*********************Chrome Extension*************************/
Route::post('login-from-extension', [ChromeExtensionController::class, 'userLoginFromExtension']);
Route::post('strore-candidate-profile-data', [ChromeExtensionController::class, 'storeCandidateProfileData']);
//10-06-26
Route::post('store-candidate-data-from-chrome-extention', [ChromeExtensionController::class, 'storeCandidateFromChromeExtention']);
Route::post('/upload-base64-file', [ChromeExtensionController::class, 'uploadBase64File']);

/*********************Chrome Extension*************************/

Route::post('send-to-linkedin/{id}', [CommonController::class, 'sendToLinkedin']);
Route::post('send-to-shine/{id}', [CommonController::class, 'sendToShine']);
Route::post('clickindia/{job_id}/{id}', [CommonController::class, 'sendToClickIndia']);
Route::post('facebook/{job_id}', [CommonController::class, 'sendToFacebookGroup']);
Route::post('jobsora/{job_id}', [NewJobPostingController::class, 'sendToJobsora']);
Route::post('Learn4Good/{job_id}', [NewJobPostingController::class, 'sendToLearn4Good']);
Route::post('jobgrin/{job_id}', [NewJobPostingController::class, 'sendtojobgrin']);
Route::post('careerbliss/{job_id}', [NewJobPostingController::class, 'sendToCareerBliss']);
Route::post('theindiajob/{job_id}', [NewJobPostingController::class, 'sendToTheIndiaJob']);
Route::post('jobrapido/{job_id}', [NewJobPostingController::class, 'sendToJobRapido']);
Route::post('talent/{job_id}', [NewJobPostingController::class, 'sendToTalentJob']);
Route::post('eluta/{job_id}', [NewJobPostingController::class, 'sendToEluta']);
Route::post('jobisite/{job_id}', [NewJobPostingController::class, 'sendToJobisite']);
Route::post('jobswype/{job_id}', [NewJobPostingController::class, 'sendToJobswype']);
Route::post('workcircle/{job_id}', [NewJobPostingController::class, 'sendToWorkCircle']);
Route::post('juju/{job_id}', [NewJobPostingController::class, 'sendToJuju']);
Route::post('econ/{job_id}', [NewJobPostingController::class, 'sendToEconJob']);
Route::post('cari/{job_id}', [NewJobPostingController::class, 'sendToCariJob']);
Route::post('bebee/{job_id}', [NewJobPostingController::class, 'sendToBebeeJob']);
Route::post('easyhire/{job_id}', [NewJobPostingController::class, 'sendToEasyHireJob']);
Route::post('builtin/{job_id}', [NewJobPostingController::class, 'sendToBuiltInJob']);
Route::post('jobinventory/{job_id}', [NewJobPostingController::class, 'sendToJobinventoryJob']);
Route::post('jobhelper/{job_id}', [CommonController::class, 'sendtohelper']);
Route::get('muse', [NewJobPostingController::class, 'getMuseJobs']);
Route::get('jobicy', [NewJobPostingController::class, 'getJobicyJobs']);
Route::get('jobjobjob', [NewJobPostingController::class, 'getJobjobjob']);
Route::get('jobsoid', [NewJobPostingController::class, 'getJobsoidJobs']);
Route::post('testtimejob/{job_id}', [TimesjobController::class, 'sendTotimesjobs']);
Route::get('get-times-candidate', [TimesjobController::class, 'timesjobCandidateResponse']);

Route::get('getshine', [CandidateResponseController::class, 'getresponseshine']);
Route::get('get-position-detail/{id}', [NewSendMailController::class, 'get_position_details']);

Route::post('apply_candidate_happiest', [CandidateResponseController::class, 'candidateFromHappiest']);
Route::get('get-candidate-count', [CandidateResponseController::class, 'getCandidateCount']);

Route::get('candidate-batch-header/{pipeline_id}/{position_id}/{candidate_id}', [PipelineController::class, 'candidateBatchHeaderNew']);

Route::post('get-bd-data', [PipelineController::class, 'get_bd_data']);

Route::get('get-candidate-by-name', [HomeController::class, 'getCandidateByName']);

Route::get('remotiveJobs', [ApiController::class, 'sendJobsToRemotive']);
Route::get('/canada-jobs-feed', [CanadaJobController::class, 'sendToCanadaJob']);

//shiv mehra changes
Route::get('/rejected-candidates', [PipelineController::class, 'getRejectedCandidates']);


// wf app apis
Route::post('/candidate/register', [CandidateAuthController::class, 'register']);
Route::post('/candidate/login', [CandidateAuthController::class, 'login']);
Route::post('/login-with-otp', [CandidateAuthController::class, 'loginWithOtp']);

Route::post('/save-applied-candidate', [AppApiController::class, 'saveAppliedCandidate']);
Route::get('/candidate-applied-jobs', [AppApiController::class, 'CandidateAppliedJobs']);
Route::get('/app-industries-api', [AppApiController::class, 'appIndustriesApi']);
Route::get('/app-city-api', [AppApiController::class, 'appCityApi']);
Route::post('/candidate-profile-update', [AppApiController::class, 'candidateProfileUpdate']);
Route::get('/app-degrees-api', [AppApiController::class, 'appDegreesAPi']);
Route::get('/app-country-api', [AppApiController::class, 'appCountryAPi']);
Route::get('/applied-jobs-ids', [AppApiController::class, 'appliedJobsIds']);
Route::get('/get-csc-ids', [AppApiController::class, 'getCscIds']);
Route::post('/app-password-reset', [CandidateAuthController::class, 'appPasswordReset']);
Route::post('/profile-image-save', [CandidateAuthController::class, 'appProfileImageSave']);
Route::post('/get-profile-image', [CandidateAuthController::class, 'getProfileImage']);
Route::post('/save-candidate-wishlist', [AppApiController::class, 'saveCandidateWishlist']);
Route::post('/get-candidate-wishlist', [AppApiController::class, 'getCandidateWishlist']);

//email syncronization
Route::get('/check-email-exist', [CandidateAuthController::class, 'checkEmailExist']);
Route::post('forgot-password', [CandidateAuthController::class, 'forgotPassword']);
Route::post('reset-password', [CandidateAuthController::class, 'resetPassword']);
Route::get('get-profile-data', [AppApiController::class, 'getProfileData']);
Route::get('international-jobs-count', [AppApiController::class, 'internationalJobsCount']);
Route::get('national-jobs-count', [AppApiController::class, 'nationalJobsCount']);
Route::get('job-type-count', [AppApiController::class, 'jobTypeCount']);
Route::post('app-similer-jobs', [AppApiController::class, 'appSimilerJobs']);

Route::get('pre-screening-details/{prescreeningId}', [PrescreeningController::class, 'preScreeningDetails']);

Route::post('blue-collar-jobs', [AppApiController::class, 'blueCollarJobs']);
Route::post('white-collar-jobs', [AppApiController::class, 'whiteCollarJobs']);
// payment suscription wf jobs app

Route::post('/save-payment', [AppApiController::class, 'savePayment']);
Route::post('/get-subscription-details', [AppApiController::class, 'getSubscriptionDetails']);

Route::post('/candidates-by-ids', [AppApiController::class, 'getCandidatesByIds']);
Route::post('/jobs-by-ids', [AppApiController::class, 'getJobsByIds']);
Route::get('/get-app-version', [AppApiController::class, 'getAppVersion']);

Route::post('/save-app-resume-details', [AppApiController::class, 'saveAppResumeDetails']);
Route::post('/get-app-resume-details', [AppApiController::class, 'getAppResumeDetails']);

Route::post('/ai-test-preparation', [AppApiController::class, 'aiTestPreparation']);
Route::post('/ai-prescreening-result', [AppApiController::class, 'aiPrescreeningResult']);
Route::post('/ai-prescreening-details', [AppApiController::class, 'aiPrescreeningDetails']);

//linkedin job integration applied candidatate save
Route::post('/save-linkedin-applied-candidate', [AppApiController::class, 'saveLinkedinJobAppliedCandidate']);
Route::post('/new-email-sync', [AppApiController::class, 'newEmailSync']);
Route::post('/save-candidate-tracking', [AppApiController::class, 'saveCandidateTracking']);
// Route::post('/get-linkedin-candidate-details', [AppApiController::class, 'getAppResumeDetails']);
Route::match(['get', 'post'], '/candidate-details', [AppApiController::class, 'getCandidateDetails']);
Route::match(['get', 'post'], '/position-details', [AppApiController::class, 'getPositionDetails']);

// Referral App APIs
Route::get('/candidate/referral-details', [ReferralController::class, 'getReferralDetails']);
Route::post('/candidate/track-referral', [ReferralController::class, 'trackReferralDownload']);
Route::get('/candidate/referral-stats', [ReferralController::class, 'getReferralStats']);

Route::get('/job-portals-data', [ApiController::class, 'jobPortalData']);

Route::middleware('verify.api.key')->group(function () {
    Route::post('/candidate-wishlist-ids', [WiraAiController::class, 'getCandidateWishlistIds']);
    Route::post('/candidate-applied-ids', [WiraAiController::class, 'getCandidateAppliedIds']);
    Route::post('/candidate-application-status', [WiraAiController::class, 'getCandidateApplicationStatus']);
    Route::post('/apply-jobs', [WiraAiController::class, 'applyJob']);
    Route::post('/upsert-candidate', [WiraAiController::class, 'upsertCandidate']);
    Route::post('/submit-test-result', [WiraAiController::class, 'submitTestResult']);
    Route::post('/test-result', [WiraAiController::class, 'getTestResult']);
    Route::post('/submit-screening-result', [WiraAiController::class, 'submitScreeningResult']);
    Route::post('/screening-result', [WiraAiController::class, 'getScreeningResult']);
    Route::post('/job-subscription', [WiraAiController::class, 'jobSubscription']);
    Route::post('/not-interested', [WiraAiController::class, 'markNotInterested']);
    Route::post('/interview-response', [WiraAiController::class, 'interviewResponse']);
    Route::post('/subscription-status', [WiraAiController::class, 'getSubscriptionStatus']);
    Route::post('/update-candidate-wishlist', [WiraAiController::class, 'updateCandidateWishlist']);
    Route::post('/interview-responses-status', [WiraAiController::class, 'interviewResponsesStatus']);
    Route::post('/wish-list-status', [WiraAiController::class, 'getJobWishlistStatus']);
    Route::post('wira-jobs-detail', [WiraAiController::class, 'getJobsDetail']);
    Route::post('get-profile-data', [WiraAiController::class, 'getProfileData']);
    Route::post('get-multiple-candidate-profiles', [WiraAiController::class, 'getMultipleCandidateProfiles']);
    Route::post('shortlist-candidate', [WiraAiController::class, 'shortlistCandidate']);
    //user
    Route::get('get-user-info', [UserController::class, 'getUserInfo']);
    Route::post('/get-candidates', [WiraAiController::class, 'getCandidates']);
    Route::post('/candidate-history', [WiraAiController::class, 'history']);
    Route::get('/get-candidate-by-mobile', [WiraAiController::class, 'getCandidateByMobile']);

    Route::post('internships/bulk', [InternshipApiController::class, 'bulk'])->withoutMiddleware('verify.api.key');
    Route::post('internships', [InternshipApiController::class, 'store'])->withoutMiddleware('verify.api.key');
    Route::get('internships', [InternshipApiController::class, 'show'])->withoutMiddleware('verify.api.key');
    Route::get('internship-data', [InternshipApiController::class, 'internshipData']);
});

Route::match(['get', 'post'], '/public/debug-related-candidates/{position_id}', [RelatedCandidateController::class, 'apiDebugRelatedCandidates']);
// Check candidate existence by phone or email
Route::match(['get', 'post'], '/check-candidate-exists', [WiraAiController::class, 'checkCandidateExists']);
Route::get('/get-position-weekly', [\App\Http\Controllers\PositionController::class, 'getPositionWeekly']);
Route::post('/webhook/whatsapp-status', [App\Http\Controllers\WhatsappPipelineReportController::class, 'updateStatus'])->name('webhook.whatsapp.status');

Route::post('store-candidate-data', [ChromeExtensionController::class, 'storeCandidateData']);
