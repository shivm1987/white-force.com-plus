<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class Position extends Model
{
    use HasFactory;
    protected $guarded = ['id', '_token'];

    public $stagesArr = [
        'sourcing',
        'telephonic',
        'f2f',
        'not_attend',
        'rejected',
        'hot',
        'hold',
        'selected',
        'backout',
        'offered',
        'joined',
    ];



    protected $appends = ['PipelineCount'];


    public function findClientGet()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }


    public function clientNameText(): ?string
    {
        $name = trim($this->findClientGet->name ?? '') ?: trim($this->clientname ?? '');

        return $name !== '' && $name !== '-' ? $name : null;
    }


    public function locationText(): ?string
    {
        static $cities = [], $states = [];

        $resolve = function ($value, $table, array &$cache) {
            $names = [];
            foreach (array_filter(array_map('trim', explode(',', (string) $value))) as $part) {
                if (ctype_digit($part)) {
                    if (! array_key_exists($part, $cache)) {
                        $cache[$part] = \Illuminate\Support\Facades\DB::table($table)->where('id', $part)->value('name');
                    }
                    $part = $cache[$part];
                }
                if ($part) {
                    $names[] = $part;
                }
            }
            return implode(', ', array_unique($names));
        };

        $location = implode(', ', array_filter([
            $resolve($this->city, 'cities', $cities),
            $resolve($this->states, 'states', $states),
        ]));

        if ($location === '') {
            $location = trim($this->locations ?? '') ?: trim($this->job_address ?? '');
        }

        return $location !== '' ? $location : null;
    }

    public function findUserData()
    {
        return $this->belongsTo('App\models\User', 'created_by');
    }

    public function positionShareRelation()
    {
        return $this->hasOne('App\Models\Shareposition', 'positionId');
    }

    public function jobPostingRelation()
    {
        return $this->hasOne('App\Models\JobPostingModel', 'job_id');
    }

    public function PositionWithAplyCand()
    {
        return $this->hasOne('App\Models\Applied_Candidate', 'job_id');
    }

    public function portalResponse()
    {
        return $this->hasMany('App\Models\Portalresponse', 'job_id', 'id')->orderBy('id', 'desc');
    }


    public function successPortal()
    {
        return $this->hasMany('App\Models\Portalresponse', 'job_id', 'id')->where('is_success', '=', '1');
    }

    public function failedPortal()
    {
        return $this->hasMany('App\Models\Portalresponse', 'job_id', 'id')->where('is_success', '=', '0');
    }

    public function getJobPortalResponse($portal)
    {
        return $this->portalResponse->where('portal', $portal)->first();
    }
    public function pipeline()
    {
        return $this->hasMany(Pipeline::class, 'position_id', 'id');
    }

    public function getPipelineCountAttribute()
    {
        return $this->hasMany(Pipeline::class, 'position_id', 'id')->count();
    }

    public function getFirstPipelineAttribute()
    {
        $data = $this->hasMany(Pipeline::class, 'position_id', 'id')->first();
        if ($data) {
            return modDate($data->created_at, 'F d, Y');
        }
        return '-';
    }

    // new relation
    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id')
            ->select('id', 'name', 'image');
    }

    public function portalResponses()
    {
        return $this->hasMany(Portalresponse::class, 'job_id');
    }

    public function interviewQuestions()
    {
        return $this->hasMany(InterviewQuestions::class, 'position_id');
    }

    public function pipelineRemarks()
    {
        return $this->hasMany(PipelineRemark::class, 'pipeline_id');
    }
    public function appliedCandidatesCount()
    {
        return $this->hasMany(CandidateResponse::class, 'job_id')->count();
    }

    public function getPublicUrlAttribute(): string
    {
        return url('https://white-force.com/job-description/' . $this->id . '/whiteforce');
    }

    protected static function booted()
    {
        static::created(function ($position) {
            Cache::forget('job_sitemap_xml');
            try {
                $url = 'https://white-force.com/job-description/' . $position->id . '/whiteforce';
                $service = new \App\Services\GoogleIndexingService();
                $service->notify($url, 'URL_UPDATED');
            } catch (\Throwable $e) {
                \Log::error('Indexing API error: ' . $e->getMessage());
            }
        });

        static::updated(function ($position) {
            Cache::forget('job_sitemap_xml');
            try {
                $url = 'https://white-force.com/job-description/' . $position->id . '/whiteforce';
                $service = new \App\Services\GoogleIndexingService();
                $service->notify($url, 'URL_UPDATED');
            } catch (\Throwable $e) {
                \Log::error('Indexing API error: ' . $e->getMessage());
            }
        });

        static::deleted(function ($position) {
            Cache::forget('job_sitemap_xml');
            try {
                $url = 'https://white-force.com/job-description/' . $position->id . '/whiteforce';
                $service = new \App\Services\GoogleIndexingService();
                $service->notify($url, 'URL_DELETED');
            } catch (\Throwable $e) {
                \Log::error('Indexing API error: ' . $e->getMessage());
            }
        });


        static::saved(function ($position) {
            if (
                $position->wasRecentlyCreated
                || $position->wasChanged(['position_name', 'city'])
                || ($position->wasChanged('is_close') && !$position->is_close)
            ) {
                $position->pullNotAttendCandidates();
            }
        });
    }


    public function pullNotAttendCandidates()
    {
        try {
            $name = trim((string) $this->position_name);
            $city = trim((string) $this->city);

            if ($this->is_close || $name === '' || $city === '') {
                return;
            }

            $samePositionIds = DB::table('positions')
                ->whereRaw('TRIM(position_name) = ?', [$name])
                ->whereRaw('TRIM(city) = ?', [$city])
                ->pluck('id');

            $latestIds = DB::table('pipelines')
                ->whereIn('position_id', $samePositionIds)
                ->groupBy('candidate_id')
                ->selectRaw('MAX(id) AS id')
                ->pluck('id');

            $notAttend = DB::table('pipelines')
                ->whereIn('id', $latestIds)
                ->where('stage', 'not_attend')
                ->get(['id', 'position_id', 'candidate_id', 'created_by']);

            if ($notAttend->isEmpty()) {
                return;
            }

            $sourcing  = $this->stagesArr[0];
            $now       = now();
            $createdBy = auth()->id() ?? $this->created_by;
            $category  = auth()->user()->software_category ?? $this->software_category;
            $logs      = [];

            $log = fn($pipelineId, $p, $action) => [
                'pipeline_id'       => $pipelineId,
                'candidate_id'      => $p->candidate_id,
                'from_position_id'  => $p->position_id,
                'from_pipeline_id'  => $p->id,
                'to_position_id'    => $this->id,
                'action'            => $action,
                'shifted_by'        => auth()->id(),
                'software_category' => $category,
                'created_at'        => $now,
            ];

            // Yahi position dobara open hui: purani entry ka stage badlo
            $reopened = $notAttend->where('position_id', $this->id);

            if ($reopened->isNotEmpty()) {
                DB::table('pipelines')
                    ->whereIn('id', $reopened->pluck('id'))
                    ->update([
                        'stage'             => $sourcing,
                        'created_by'        => $createdBy,
                        'software_category' => $category,
                        'updated_at'        => $now,
                    ]);

                foreach ($reopened as $p) {
                    $logs[] = $log($p->id, $p, 'reopened');
                }
            }

            // Dusri same position se: is position me nayi entry
            $already = DB::table('pipelines')->where('position_id', $this->id)->pluck('candidate_id');

            foreach ($notAttend->whereNotIn('candidate_id', $already) as $p) {
                $newId = DB::table('pipelines')->insertGetId([
                    'position_id'       => $this->id,
                    'candidate_id'      => $p->candidate_id,
                    'stage'             => $sourcing,
                    'created_by'        => $createdBy,
                    'owner'             => $this->created_by,
                    'cre_quarter'       => ceil(date('n') / 3),
                    'cre_quarter_year'  => date('Y'),
                    'software_category' => $category,
                    'created_at'        => $now,
                    'updated_at'        => $now,
                ]);

                $logs[] = $log($newId, $p, 'added');
            }

            foreach (array_chunk($logs, 500) as $chunk) {
                DB::table('pipeline_auto_shifts')->insert($chunk);
            }
        } catch (\Throwable $e) {
            report($e); // isme error aaye to bhi position save hogi
        }
    }



    // public function pullNotAttendCandidates()
    // {
    //     try {
    //         $name = trim((string) $this->position_name);
    //         $city = trim((string) $this->city);

    //         if ($this->is_close || $name === '' || $city === '') {
    //             return;
    //         }

    //         $samePositionIds = DB::table('positions')
    //             ->whereRaw('TRIM(position_name) = ?', [$name])
    //             ->whereRaw('TRIM(city) = ?', [$city])
    //             ->pluck('id');

    //         $latestIds = DB::table('pipelines')
    //             ->whereIn('position_id', $samePositionIds)
    //             ->groupBy('candidate_id')
    //             ->selectRaw('MAX(id) AS id')
    //             ->pluck('id');

    //         $notAttend = DB::table('pipelines')
    //             ->whereIn('id', $latestIds)
    //             ->where('stage', 'not_attend')
    //             ->get(['id', 'position_id', 'candidate_id', 'created_by']);

    //         if ($notAttend->isEmpty()) {
    //             return;
    //         }

    //         $sourcing  = $this->stagesArr[0];
    //         $now       = now();

    //         $createdBy = auth()->id() ?? $this->created_by;
    //         $category  = auth()->user()->software_category ?? $this->software_category;

    //         DB::table('pipelines')
    //             ->whereIn('id', $notAttend->where('position_id', $this->id)->pluck('id'))
    //             ->update([
    //                 'stage'             => $sourcing,
    //                 'created_by'        => $createdBy,
    //                 'software_category' => $category,
    //                 'updated_at'        => $now,
    //             ]);


    //         $already = DB::table('pipelines')->where('position_id', $this->id)->pluck('candidate_id');

    //         $rows = $notAttend->whereNotIn('candidate_id', $already)->map(fn($p) => [
    //             'position_id'       => $this->id,
    //             'candidate_id'      => $p->candidate_id,
    //             'stage'             => $sourcing,
    //             'created_by'        => $createdBy,
    //             'owner'             => $this->created_by,
    //             'cre_quarter'       => ceil(date('n') / 3),
    //             'cre_quarter_year'  => date('Y'),
    //             'software_category' => $category,
    //             'created_at'        => $now,
    //             'updated_at'        => $now,
    //         ])->values()->all();

    //         foreach (array_chunk($rows, 500) as $chunk) {
    //             DB::table('pipelines')->insert($chunk);
    //         }
    //     } catch (\Throwable $e) {
    //         report($e);
    //     }
    // }
}
