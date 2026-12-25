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

    public function __construct($bulkEmailId)
    {
        $this->bulkEmailId = $bulkEmailId;
    }

    public function handle()
    {
        BulkEmailTohrs::where('id', $this->bulkEmailId)->update([
            'status' => 1,
        ]);
        try {
            $bulkEmail = BulkEmailTohrs::where('id', $this->bulkEmailId)->first();
            $user = User::find($bulkEmail->user_id);
            $userEmail = EmailAppPassword::where('user_id', $bulkEmail->user_id)->first();
            if (!$userEmail || !$userEmail->email_address) {
                BulkEmailTohrs::where('id', $this->bulkEmailId)->update([
                    'status' => 3,
                    'error_message' => 'User not found or email app password not set.',
                ]);
                return;
            }

            $pipelineIds = explode(',', $bulkEmail->pipeline_ids);
            $pipelines = Pipeline::whereIn('id', $pipelineIds)->get();

            $positionId = Pipeline::whereIn('id', $pipelineIds)->pluck('position_id')->unique()->first();
            $position = Position::select('client_id', 'position_name')->find($positionId);
            $client = Client::select('name')->find($position?->client_id);

            $all = $batchHeaderFiles = [];
            foreach ($pipelines as $key => $tracker) {
                $record = [];
                $current_salary = '₹ ' . inc_format((int)($tracker->candidate->current_salary ?? 0));
                array_push(
                    $record,
                    ++$key,
                    date('F, d Y'),
                    $tracker->position->position_name ?? '-',
                    $tracker->candidate->name ?? '-',
                    $tracker->candidate->current_location ?? '-',
                    $tracker->candidate?->total_experience
                        ? $tracker->candidate->total_experience . ' Year(s)'
                        : '0 Year(s)',
                    $current_salary,
                    $tracker->candidate->expected_salary ?? '',
                    $tracker->candidate->notice_period .' Days' ?? '-',
                    $tracker->candidate->highest_qualification ?? '-',
                    $tracker->candidate->current_title ?? '-',
                    $tracker->candidate->current_company ?? '-',
                    ''
                );

                $all[$key] = $record;
                if (!empty($tracker->batch_header_file)) {
                    array_push($batchHeaderFiles, $tracker->batch_header_file);
                }
            }

            $data = [
                [
                    'S.No',
                    'Date',
                    'Position',
                    'Name of the Candidate',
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

            $batchHeaderPath = storage_path('app/public/batch_header_' . $time . '.zip');

            // if (!empty($batchHeaderFiles)) {
            //     $zip = new ZipArchive();
            //     if ($zip->open($batchHeaderPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
            //         foreach ($batchHeaderFiles as $filename) {
            //             $s3Path = 'candidate_batch_header/' . $filename;
            //             if (Storage::disk('s3')->exists($s3Path)) {
            //                 $fileContents = Storage::disk('s3')->get($s3Path);
            //                 $zip->addFromString(basename($filename), $fileContents);
            //             }
            //         }
            //         $zip->close();
            //     }
            // }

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
            $emailBody = $bulkEmail->body;
            $emailTo = !empty($bulkEmail->to_email) ? explode(',', $bulkEmail->to_email) : [];
            $cc = !empty($bulkEmail->cc) ? explode(',', $bulkEmail->cc): [];
            // Send email
            Mail::send([], [], function ($message) use ($bulkEmail, $emailBody, $trackerPath, $batchHeaderFiles, $userEmail, $user, $emailTo, $cc) {
                $message->from($userEmail->email_address, $user->name ?? 'No Name')
                    ->to($emailTo)
                    ->subject($bulkEmail->subject)
                    ->html($emailBody);

                if (!empty($cc)) {
                    $message->cc($cc);
                }

                if (file_exists($trackerPath)) {
                    $message->attach($trackerPath);
                }

                // if (file_exists($batchHeaderPath)) {
                //     $message->attach($batchHeaderPath);
                // }
                 if (!empty($batchHeaderFiles)) {
                    foreach ($batchHeaderFiles as $filename) {
                        $s3Path = 'candidate_batch_header/' . $filename;

                        if (Storage::disk('s3')->exists($s3Path)) {
                            $message->attachData(
                                Storage::disk('s3')->get($s3Path),
                                basename($filename)
                            );
                        }
                    }
                }
            });


            BulkEmailTohrs::where('id', $this->bulkEmailId)->update([
                'status' => 2,
            ]);
            Pipeline::whereIn('id', $pipelineIds)->update([
                'software_sent_to_hr' => Carbon::now(),
            ]);

            // Clean up files
            if (file_exists($trackerPath)) unlink($trackerPath);
            if (file_exists($batchHeaderPath)) unlink($batchHeaderPath);
        } catch (\Exception $e) {
            BulkEmailTohrs::where('id', $this->bulkEmailId)->update([
                'status' => 3,
                'error_message' => $e->getMessage(),
            ]);
            return;
        }
    }

    public function sendToHrCandidaiteDetails($positionId)
    {
        $pipelines = Pipeline::where('position_id', $positionId)
            ->where('software_sent_to_hr', '!=', '0000-00-00 00:00:00')
            ->with('candidate:id,name')
            ->get();
        return $pipelines;
    }
}
