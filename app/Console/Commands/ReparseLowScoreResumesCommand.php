<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\TempBulkParsedResume;
use App\Models\Candidate;
use App\Services\AstroResumeParserService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ReparseLowScoreResumesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'resume:reparse-low {--limit=0 : Number of records to process (0 = all)} {--max-score=50 : Max percentage threshold to reparse}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Re-parse low percentage / incomplete resumes and enrich candidate profiles';

    protected $parserService;

    public function __construct(AstroResumeParserService $parserService)
    {
        parent::__construct();
        $this->parserService = $parserService;
    }

    /**
     * Clean string for UTF-8 safety
     */
    private function cleanUtf8($str)
    {
        if (empty($str)) return null;
        if (is_array($str)) {
            return array_map([$this, 'cleanUtf8'], $str);
        }
        $str = iconv('UTF-8', 'UTF-8//IGNORE', (string)$str);
        $str = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F-\x9F]/u', ' ', $str);
        return trim(preg_replace('/\s+/', ' ', $str));
    }

    public function handle()
    {
        $limit = (int)$this->option('limit');
        $maxScore = (int)$this->option('max-score');

        $this->info("Starting Re-parsing of Low Percentage Resumes (Score <= {$maxScore}%)...");

        $totalQuery = TempBulkParsedResume::where(function ($q) use ($maxScore) {
                $q->where('parser_data_percentage', '<=', $maxScore)
                  ->orWhereNull('parser_data_percentage');
            })
            ->where(function ($q) {
                $q->where('status', 1)
                  ->orWhereNotNull('candidate_id');
            });

        $total = $totalQuery->count();
        if ($limit > 0 && $limit < $total) {
            $total = $limit;
        }

        $this->info("Total low-percentage records found: {$total}");

        if ($total === 0) {
            $this->info("No records to re-parse.");
            return 0;
        }

        $bar = $this->output->createProgressBar($total);
        $bar->start();

        $processed = 0;
        $updated = 0;
        $skipped = 0;

        $lastId = PHP_INT_MAX;
        $batchSize = 100;

        while ($processed < $total) {
            $remaining = $total - $processed;
            $currentBatchSize = min($batchSize, $remaining);

            $records = TempBulkParsedResume::where(function ($q) use ($maxScore) {
                    $q->where('parser_data_percentage', '<=', $maxScore)
                      ->orWhereNull('parser_data_percentage');
                })
                ->where(function ($q) {
                    $q->where('status', 1)
                      ->orWhereNotNull('candidate_id');
                })
                ->where('id', '<', $lastId)
                ->orderBy('id', 'desc')
                ->take($currentBatchSize)
                ->get();

            if ($records->isEmpty()) {
                break;
            }

            foreach ($records as $t) {
                $lastId = $t->id;
                $processed++;

                try {
                    $filePath = $this->parserService->resolveFilePath($t->file_name, $t->link);
                    if (!$filePath || !file_exists($filePath)) {
                        $skipped++;
                        $bar->advance();
                        continue;
                    }

                    $extracted = $this->parserService->extractDeepFromPdf($filePath, $t->file_name);
                    if (empty($extracted)) {
                        $skipped++;
                        $bar->advance();
                        continue;
                    }

                    $cand = null;
                    if (!empty($t->candidate_id)) {
                        $cand = Candidate::find($t->candidate_id);
                    }

                    if (!$cand && !empty($extracted['email'])) {
                        $cand = Candidate::where('email', $extracted['email'])->first();
                    }
                    if (!$cand && !empty($extracted['phone'])) {
                        $cand = Candidate::where('mobile', $extracted['phone'])->first();
                    }

                    if (!$cand) {
                        $cand = new Candidate();
                        $cand->source = 'Bulk Resume';
                        $cand->added_from = 'parser';
                        $cand->is_active = 1;
                    }

                    // Update / enrich candidate fields
                    if (!empty($extracted['name']) && (empty($cand->name) || strlen($cand->name) < 2)) {
                        $cand->name = substr((string)$this->cleanUtf8($extracted['name']), 0, 250);
                    }
                    if (!empty($extracted['email']) && empty($cand->email)) {
                        $cand->email = substr((string)$this->cleanUtf8($extracted['email']), 0, 250);
                    }
                    if (!empty($extracted['phone']) && empty($cand->mobile)) {
                        $cand->mobile = substr((string)$this->cleanUtf8($extracted['phone']), 0, 250);
                    }
                    if (!empty($extracted['current_title']) && empty($cand->current_title)) {
                        $cand->current_title = substr((string)$this->cleanUtf8($extracted['current_title']), 0, 250);
                    }
                    if (!empty($extracted['skills'])) {
                        $skillsStr = is_array($extracted['skills']) ? implode(', ', $extracted['skills']) : $extracted['skills'];
                        if (empty($cand->skills) || strlen($cand->skills) < strlen($skillsStr)) {
                            $cand->skills = $this->cleanUtf8($skillsStr);
                        }
                    }
                    if (!empty($extracted['total_experience']) && (empty($cand->total_experience) || $cand->total_experience == '0')) {
                        $cand->total_experience = substr((string)$extracted['total_experience'], 0, 250);
                        $cand->experience = substr((string)$extracted['total_experience'], 0, 250);
                    }
                    if (!empty($extracted['highest_qualification']) && empty($cand->highest_qualification)) {
                        $cand->highest_qualification = substr((string)$this->cleanUtf8($extracted['highest_qualification']), 0, 250);
                        if (!empty($extracted['highest_qualification_year'])) {
                            $cand->highest_qualification_year = substr((string)$extracted['highest_qualification_year'], 0, 250);
                        }
                    }
                    if (!empty($extracted['education']) && empty($cand->education_details)) {
                        $cand->education_details = json_encode($extracted['education'], JSON_UNESCAPED_UNICODE);
                    }
                    if (!empty($extracted['experience']) && empty($cand->experience_details)) {
                        $cand->experience_details = json_encode($extracted['experience'], JSON_UNESCAPED_UNICODE);
                    }
                    if (!empty($extracted['current_company']) && empty($cand->current_company)) {
                        $cand->current_company = substr((string)$this->cleanUtf8($extracted['current_company']), 0, 250);
                    }
                    if (!empty($extracted['city']) && empty($cand->city)) {
                        $cand->city = substr((string)$this->cleanUtf8($extracted['city']), 0, 250);
                    }
                    if (!empty($extracted['current_location']) && empty($cand->current_location)) {
                        $cand->current_location = substr((string)$this->cleanUtf8($extracted['current_location']), 0, 250);
                    }
                    if (!empty($extracted['summary']) && empty($cand->background_report)) {
                        $cand->background_report = $this->cleanUtf8($extracted['summary']);
                    }

                    $cand->save();

                    // Calculate accurate data percentage
                    $pct = function_exists('calculateCandidateDataPercentage') ? calculateCandidateDataPercentage($cand->id) : 0;
                    $cand->parser_data_percentage = $pct;
                    $cand->save();

                    $t->candidate_id = $cand->id;
                    $t->parser_data_percentage = $pct;
                    $t->status = 1;
                    $t->updated_at = now();
                    $t->save();

                    $updated++;
                } catch (\Exception $e) {
                    Log::error("Reparse error for Temp ID {$t->id}: " . $e->getMessage());
                }

                $bar->advance();
            }
        }

        $bar->finish();
        $this->newLine();
        $this->info("Re-parsing completed! Processed: {$processed}, Successfully Updated: {$updated}, Skipped (no file): {$skipped}");

        return 0;
    }
}
