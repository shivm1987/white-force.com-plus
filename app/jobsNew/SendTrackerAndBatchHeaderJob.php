<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use ZipArchive;
use App\Models\Pipeline;
use App\Models\Position;
use App\Models\Client;
use App\Models\BulkEmailTohrs;
use App\Models\EmailAppPassword;
use App\Models\User;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PipelineExport;
use Carbon\Carbon;

class SendTrackerAndBatchHeaderJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $data;
    protected $userId;
    public $bulkEmailId;

    public function __construct(array $data, $userId, $bulkEmailId)
    {
        $this->data = $data;
        $this->userId = $userId;
        $this->bulkEmailId = $bulkEmailId;
    }

    public function handle()
    {
        $request = $this->data;
        $user = User::find($this->userId);

        $userEmail = EmailAppPassword::where('user_id', $this->userId)->first();


        if (!$user) {
            \Log::error('SendTrackerAndBatchHeaderJob: User not found');
            return;
        }

        $pipelineIds = is_array($request['pipeline_id']) ? $request['pipeline_id'] : explode(',', $request['pipeline_id']);
        $pipelineIds = array_filter(array_unique($pipelineIds));

        // Position and Client details
        $positionId = Pipeline::whereIn('id', $pipelineIds)->pluck('position_id')->unique()->first();
        $position = Position::select('client_id', 'position_name')->find($positionId);
        $client = Client::select('name')->find($position?->client_id);

        // Tracker data
        $pipelines = Pipeline::whereIn('id', $pipelineIds)->get();

        $all = [];
        foreach ($pipelines as $key => $tracker) {
            $record = [];
            $current_salary = '₹ ' . inc_format((int)($tracker->candidate->current_salary ?? 0));
            $expected_salary = '₹ ' . inc_format((int)($tracker->candidate->expected_salary ?? 0));
            array_push(
                $record,
                ++$key,
                date('F, d Y'),
                $tracker->position->position_name ?? 'No',
                $tracker->candidate->name ?? 'No',
                $tracker->candidate->mobile ?? 'No',
                $tracker->candidate->email ?? 'No',
                $tracker->candidate->current_location ?? 'No',
                $tracker->candidate?->total_experience
                    ? $tracker->candidate->total_experience . ' Year(s)'
                    : '0 Year(s)',
                $current_salary,
                $expected_salary,
                $tracker->candidate->notice_period ?? 'No',
                $tracker->candidate->highest_qualification ?? 'No',
                $tracker->candidate->current_title ?? 'No',
                $tracker->candidate->current_company ?? 'No',
                'No Remark'
            );

            $all[$key] = $record;
        }

        $data = [
            [
                'S.No',
                'Date',
                'Position',
                'Name of the Candidate',
                'Mobile Number',
                'Email',
                'Current Location',
                'Total Exp',
                'Current CTC',
                'Exp CTC',
                'Notice Period',
                'Education',
                'Designation',
                'Current Company',
                'REMARK'
            ],
            $all
        ];

        $time = time();
        $trackerFileName = $user->name . '_tracker_' . $time . ".xlsx";
        $trackerPath = storage_path('app/public/tracker_files/' . $trackerFileName);

        if (!file_exists(dirname($trackerPath))) {
            mkdir(dirname($trackerPath), 0777, true);
        }

        Excel::store(new \App\Exports\PipelineExport($data), 'tracker_files/' . $trackerFileName, 'public');

        $batchHeaderFiles = Pipeline::whereIn('id', $pipelineIds)
            ->whereNotNull('batch_header_file')
            ->pluck('batch_header_file')
            ->toArray();

        $batchHeaderPath = storage_path('app/public/batch_header_' . $time . '.zip');

        if (!empty($batchHeaderFiles)) {
            $zip = new ZipArchive();
            if ($zip->open($batchHeaderPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
                foreach ($batchHeaderFiles as $filename) {
                    $s3Path = 'candidate_batch_header/' . $filename;
                    if (Storage::disk('s3')->exists($s3Path)) {
                        $fileContents = Storage::disk('s3')->get($s3Path);
                        $zip->addFromString(basename($filename), $fileContents);
                    }
                }
                $zip->close();
            }
        }

        // Sender email
        $userEmail = EmailAppPassword::where('user_id', $this->userId)->first();
        if (!$userEmail || !$userEmail->email_address) {
            \Log::error('SendTrackerAndBatchHeaderJob: No sender email configured.');
            return;
        }

        // Configure mailer dynamically
        $mailHost = str_contains($userEmail->account_type, 'zoho') ? 'smtp.zoho.in' : 'smtp.gmail.com';
        app('config')->set('mail.mailers.smtp', [
            'transport' => 'smtp',
            'host' => $mailHost,
            'port' => 587,
            'encryption' => 'tls',
            'username' => $userEmail->email_address,
            'password' => $userEmail->app_password,
        ]);
        app('config')->set('mail.from', [
            'address' => $userEmail->email_address,
            'name' => $user->name ?? 'No Name',
        ]);

        // Prepare email body
        $emailBody = "<p>Hello,</p><p>Please find attached the Tracker and Batch Header files.</p><br>" . ($request['email_sms'] ?? '');

        // Send email
        Mail::send([], [], function ($message) use ($request, $emailBody, $trackerPath, $batchHeaderPath, $userEmail, $user) {
            $message->from($userEmail->email_address, $user->name ?? 'No Name')
                ->to($request['email_to'])
                ->subject($request['subject'])
                ->html($emailBody);

            if (!empty($request['cc'])) {
                $message->cc($request['cc']);
            }

            if (file_exists($trackerPath)) {
                $message->attach($trackerPath);
            }

            if (file_exists($batchHeaderPath)) {
                $message->attach($batchHeaderPath);
            }
        });


        BulkEmailTohrs::where('id', $this->bulkEmailId)->update([
            'user_id'       => $this->userId,
            'client_name'   => $client->name ?? '-',
            'position_name' => $position->position_name ?? '-',
            'from_email'    => $userEmail->email_address ?? '-',
            'email_to'      => implode(',', $request['email_to']),
            'cc'            => implode(',', $request['cc']),
            'subject'       => $request['subject'],
            'body'          => $request['email_sms'],
            'pipeline_id'   => implode(',', $pipelineIds),
            'position_id'   => $positionId,
            'atteched_file' => 'yes',
            'status'        => 2,
        ]);

        // Clean up files
        if (file_exists($trackerPath)) unlink($trackerPath);
        if (file_exists($batchHeaderPath)) unlink($batchHeaderPath);
    }
}
