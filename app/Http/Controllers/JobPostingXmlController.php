<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Illuminate\Http\Request;

class JobPostingXmlController extends Controller
{
    public function jobGrinJobXMl()
    {
        try {
            $xml = Cache::remember('jobGrinJobXMl', 3600, function () {

                @ini_set('memory_limit', '512M');
                @set_time_limit(300);

                $now = now();

                // ---- Schema checks: loop ke BAHAR, sirf ek baar ----
                $hasIsActive  = Schema::hasColumn('positions', 'is_active');
                $hasStatus    = Schema::hasColumn('positions', 'status');
                $hasCloseDate = Schema::hasColumn('positions', 'close_date');

                $jobs = DB::table('send_to_jobgrin')->orderByDesc('created_at')->get();

                // ---- N+1 khatam: saare positions ek query me ----
                $jobIds = $jobs->pluck('job_id')->filter()->unique()->values()->all();
                $positions = empty($jobIds)
                    ? collect()
                    : DB::table('positions')->whereIn('id', $jobIds)->get()->keyBy('id');

                // ---- XML-safe text cleaner ----
                $clean = function ($value) {
                    $value = (string) ($value ?? '');
                    if ($value === '') {
                        return '';
                    }
                    if (!mb_check_encoding($value, 'UTF-8')) {
                        $value = mb_convert_encoding($value, 'UTF-8', 'UTF-8');
                    }
                    // XML 1.0 me allowed chars ke alawa sab hata do
                    $value = preg_replace(
                        '/[^\x{9}\x{A}\x{D}\x{20}-\x{D7FF}\x{E000}-\x{FFFD}\x{10000}-\x{10FFFF}]/u',
                        '',
                        $value
                    );
                    return $value === null ? '' : $value;
                };

                $get = function ($object, $field, $default = '') use ($clean) {
                    if (!is_object($object)) {
                        return $default;
                    }
                    return isset($object->$field) ? $clean($object->$field) : $default;
                };

                $baseUrl = rtrim((string) ($this->apply_button_url ?? ''), '/');

                $writer = new \XMLWriter();
                $writer->openMemory();
                $writer->setIndent(true);
                $writer->startDocument('1.0', 'UTF-8');
                $writer->startElement('source');
                $writer->writeElement('publisher', 'Happiest Resume');
                $writer->writeElement('publisherurl', 'https://happiestresume.com');
                $writer->writeElement(
                    'lastBuildDate',
                    $now->copy()->timezone('GMT')->format('D, d M Y H:i:s T')
                );

                foreach ($jobs as $job) {

                    if (empty($job->job_id)) {
                        continue;
                    }

                    $position = $positions->get($job->job_id);
                    if (!$position) {
                        continue;
                    }

                    if ($hasIsActive && (int) ($position->is_active ?? 0) !== 1) {
                        continue;
                    }

                    if ($hasStatus) {
                        $status = strtolower(trim((string) ($position->status ?? '')));
                        if (in_array($status, ['closed', 'expired', 'inactive', 'cancelled'], true)) {
                            continue;
                        }
                    }

                    if ($hasCloseDate && !empty($position->close_date)) {
                        try {
                            $closeDate = Carbon::parse($position->close_date);
                            if ($closeDate->lt($now)) {
                                continue;
                            }
                        } catch (\Throwable $e) {
                            // Invalid date (0000-00-00 jaisa) — skip karo, crash mat karo
                        }
                    }

                    // ---- Date ----
                    try {
                        $jobDate = !empty($job->created_at)
                            ? Carbon::parse($job->created_at)->format('Y-m-d H:i:s')
                            : $now->format('Y-m-d H:i:s');
                    } catch (\Throwable $e) {
                        $jobDate = $now->format('Y-m-d H:i:s');
                    }

                    $jobUrl = $baseUrl . '/' . rawurlencode((string) $job->job_id) . '/jobgrin';

                    // ---- Description ----
                    $description = $get($job, 'job_description');
                    $description = strip_tags($description);
                    $description = html_entity_decode($description, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                    $description = preg_replace('/[ \t]+/', ' ', (string) $description);
                    $description = preg_replace('/\s*\n\s*/', "\n", (string) $description);
                    $description = trim((string) $description);
                    $description = $clean($description);
                    $description = str_replace(']]>', ']] >', $description); // CDATA break guard

                    // ---- Salary ----
                    $minSalary = abs((int) ($job->minSalary ?? 0));
                    $maxSalary = abs((int) ($job->maxSalary ?? 0));
                    $salary    = $minSalary . '-' . $maxSalary;

                    $writer->startElement('job');
                    $writer->writeElement('referencenumber', (string) $job->job_id);
                    $writer->writeElement('title', $get($job, 'positionName'));
                    $writer->writeElement('date', $jobDate);
                    $writer->writeElement('url', $clean($jobUrl));
                    $writer->writeElement('email', $get($job, 'person_email'));
                    $writer->writeElement('companyName', 'Happiest Resume');
                    $writer->writeElement('city', $get($job, 'city'));
                    $writer->writeElement('state', $get($job, 'state'));
                    $writer->writeElement('country', $get($job, 'country'));
                    $writer->writeElement('postalcode', $get($position, 'postal_code'));

                    $writer->startElement('description');
                    $writer->writeCdata($description);
                    $writer->endElement();

                    $writer->writeElement('salary', $salary);
                    $writer->writeElement('education', $get($position, 'edu_qualification'));
                    $writer->writeElement('jobtype', $get($job, 'jobType'));
                    $writer->writeElement('category', $get($position, 'industry'));
                    $writer->writeElement('experience', $get($position, 'max_year_exp'));
                    $writer->writeElement('department', $get($position, 'department'));
                    $writer->writeElement('industry', $get($position, 'industry'));
                    $writer->writeElement('skills', $get($position, 'skills'));
                    $writer->endElement(); // job
                }

                $writer->endElement(); // source
                $writer->endDocument();

                return $writer->outputMemory();
            });

            return response($xml, 200)
                ->header('Content-Type', 'application/xml; charset=UTF-8')
                ->header('Cache-Control', 'public, max-age=3600');
        } catch (\Throwable $e) {

            Log::error('jobGrinJobXMl failed: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            // Feed kabhi 500 na de — valid empty XML return 
            $fallback = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
                . '<source>' . "\n"
                . '  <publisher>Happiest Resume</publisher>' . "\n"
                . '  <publisherurl>https://happiestresume.com</publisherurl>' . "\n"
                . '  <lastBuildDate>' . now()->timezone('GMT')->format('D, d M Y H:i:s T') . '</lastBuildDate>' . "\n"
                . '</source>';

            return response($fallback, 200)
                ->header('Content-Type', 'application/xml; charset=UTF-8')
                ->header('Cache-Control', 'no-cache');
        }
    }


    public function jobeolXml() //all field is avalable in this table than no need to new table
    {
        $xmlContent = Cache::remember('jobeol_xml', 3600, function () {
            $fromDate = now()->subMonths(3)->toDateString();
            $toDate   = now()->toDateString();

            $jobs = DB::table('send_to_jobeol')
                ->whereBetween(DB::raw('DATE(created_at)'), [$fromDate, $toDate])
                ->get();

            $xml = new \SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><jobs/>');

            foreach ($jobs as $job) {
                $jobNode = $xml->addChild('job');

                $location = trim(collect([$job->city, $job->state])->filter()->implode(', '));
                $url = 'https://white-force.com/job-description/' . urlencode($job->job_id) . '/whiteforce?job_category=full-time';

                $jobNode->addChild('title', htmlspecialchars($job->positionName, ENT_XML1, 'UTF-8'));
                $jobNode->addChild('id', htmlspecialchars($job->job_id, ENT_XML1, 'UTF-8'));
                $jobNode->addChild('company', 'White Force Outsourcing Services Limited');
                $jobNode->addChild('location', htmlspecialchars($location, ENT_XML1, 'UTF-8'));

                $cleanDesc = strip_tags(
                    mb_convert_encoding((string) ($job->job_description ?? ''), 'UTF-8', 'UTF-8'),
                    '<p><br><ul><ol><li><b><strong><em><i><h2><h3>'
                );
                $cleanDesc = preg_replace('/<(\w+)[^>]*>/', '<$1>', $cleanDesc);
                $cleanDesc = str_replace('&nbsp;', ' ', $cleanDesc);
                $cleanDesc = preg_replace('#<p>(\s|<br>)*</p>#i', '', $cleanDesc);
                $cleanDesc = str_replace(']]>', ']]]]><![CDATA[>', trim($cleanDesc));

                $description = $jobNode->addChild('description');
                $dom = dom_import_simplexml($description);
                $dom->appendChild($dom->ownerDocument->createCDATASection($cleanDesc));

                $jobNode->addChild('date', \Carbon\Carbon::parse($job->created_at)->utc()->format('Y-m-d\TH:i:s\Z'));

                // Jobeol: "apply_url (or url)" — dono daal diye
                $jobNode->addChild('apply_url', htmlspecialchars($url, ENT_XML1, 'UTF-8'));
                $jobNode->addChild('url', htmlspecialchars($url, ENT_XML1, 'UTF-8'));

                // optional extras
                $postcode = trim((string) ($job->postal_code ?? ''));
                if ($postcode !== '') {
                    $jobNode->addChild('postcode', $postcode);
                }
                $jobNode->addChild('country', $job->country ?? 'IN');
                $jobNode->addChild('remote', ((int) ($job->is_remote_work ?? 0)) === 1 ? '1' : '0');
                $jobNode->addChild('contract_type', 'permanent');
                $jobNode->addChild('contract_time', 'full_time');
            }

            return $xml->asXML();
        });

        return response($xmlContent, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function jobXoomXml()
    {
        $xmlContent = Cache::remember('jobxoom_xml', 3600, function () {
            // USD/INR rate — 24hr cache, fallback to 83 if API fails
            $usdRate = Cache::remember('usd_inr_rate', 86400, function () {
                try {
                    $response = \Illuminate\Support\Facades\Http::timeout(5)
                        ->get('https://api.exchangerate-api.com/v4/latest/INR');

                    if ($response->successful()) {
                        $data = $response->json();
                        return $data['rates']['USD'] ?? (1 / 83);
                    }
                } catch (\Exception $e) {
                }
                return 1 / 83;
            });

            $fromDate = now()->subMonths(3)->toDateString();
            $toDate   = now()->toDateString();

            $usStates = [
                'alabama',
                'alaska',
                'arizona',
                'arkansas',
                'california',
                'colorado',
                'connecticut',
                'delaware',
                'florida',
                'georgia',
                'hawaii',
                'idaho',
                'illinois',
                'indiana',
                'iowa',
                'kansas',
                'kentucky',
                'louisiana',
                'maine',
                'maryland',
                'massachusetts',
                'michigan',
                'minnesota',
                'mississippi',
                'missouri',
                'montana',
                'nebraska',
                'nevada',
                'new hampshire',
                'new jersey',
                'new mexico',
                'new york',
                'north carolina',
                'north dakota',
                'ohio',
                'oklahoma',
                'oregon',
                'pennsylvania',
                'rhode island',
                'south carolina',
                'south dakota',
                'tennessee',
                'texas',
                'utah',
                'vermont',
                'virginia',
                'washington',
                'west virginia',
                'wisconsin',
                'wyoming',
                'district of columbia',
                'al',
                'ak',
                'az',
                'ar',
                'ca',
                'co',
                'ct',
                'de',
                'fl',
                'ga',
                'hi',
                'id',
                'il',
                'in',
                'ia',
                'ks',
                'ky',
                'la',
                'me',
                'md',
                'ma',
                'mi',
                'mn',
                'ms',
                'mo',
                'mt',
                'ne',
                'nv',
                'nh',
                'nj',
                'nm',
                'ny',
                'nc',
                'nd',
                'oh',
                'ok',
                'or',
                'pa',
                'ri',
                'sc',
                'sd',
                'tn',
                'tx',
                'ut',
                'vt',
                'va',
                'wa',
                'wv',
                'wi',
                'wy',
                'dc'
            ];
            $caProvinces = [
                'alberta',
                'british columbia',
                'manitoba',
                'new brunswick',
                'newfoundland and labrador',
                'nova scotia',
                'ontario',
                'prince edward island',
                'quebec',
                'saskatchewan',
                'ab',
                'bc',
                'mb',
                'nb',
                'nl',
                'ns',
                'on',
                'pe',
                'qc',
                'sk'
            ];

            $jobs = DB::table('send_to_jobxoom')
                ->whereIn('state', array_merge($usStates, $caProvinces))
                ->whereIn('country', ['U.S', 'US', 'United States', 'Canada'])
                ->whereBetween(DB::raw('DATE(created_at)'), [$fromDate, $toDate])
                ->get();

            $xml = new \SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><jobs/>');

            foreach ($jobs as $job) {
                $stateKey = strtolower(trim((string) ($job->state ?? '')));
                if (in_array($stateKey, $usStates, true)) {
                    $country = 'US';
                } elseif (in_array($stateKey, $caProvinces, true)) {
                    $country = 'CA';
                } else {
                    continue;
                }

                $title = trim((string) ($job->positionName ?? ''));
                $jobId = trim((string) ($job->job_id ?? ''));
                if ($title === '' || $jobId === '') {
                    continue;
                }

                // closeDate (d/m/Y) nikal chuki ho to skip
                if (!empty($job->closeDate)) {
                    try {
                        $close = \Carbon\Carbon::createFromFormat('d/m/Y', trim((string) $job->closeDate))->endOfDay();
                        if ($close->isPast()) {
                            continue;
                        }
                    } catch (\Exception $e) {
                        // format alag ho to job skip nahi
                    }
                }

                $jobNode = $xml->addChild('job');

                $location = trim(
                    collect([$job->city ?? '', $job->state ?? ''])->filter()->implode(', ')
                );

                $jobNode->addChild('title', htmlspecialchars($title, ENT_XML1, 'UTF-8'));
                $jobNode->addChild('id', htmlspecialchars($jobId, ENT_XML1, 'UTF-8'));

                $cleanDesc = strip_tags(
                    mb_convert_encoding((string) ($job->job_description ?? ''), 'UTF-8', 'UTF-8'),
                    '<p><br><ul><ol><li><b><strong><em><i><h2><h3>'
                );
                $cleanDesc = preg_replace('/<(\w+)[^>]*>/', '<$1>', $cleanDesc);
                $cleanDesc = str_replace('&nbsp;', ' ', $cleanDesc);
                $cleanDesc = preg_replace('#<p>(\s|<br>)*</p>#i', '', $cleanDesc);
                $cleanDesc = str_replace(']]>', ']]]]><![CDATA[>', trim($cleanDesc));

                $description = $jobNode->addChild('description');
                $dom = dom_import_simplexml($description);
                $dom->appendChild($dom->ownerDocument->createCDATASection($cleanDesc));

                $url = 'https://white-force.com/job-description/' . urlencode($jobId) . '/whiteforce?job_category=full-time';
                $jobNode->addChild('url', htmlspecialchars($url, ENT_XML1, 'UTF-8'));
                $jobNode->addChild('apply_url', htmlspecialchars($url, ENT_XML1, 'UTF-8'));

                $jobNode->addChild('location', htmlspecialchars($location, ENT_XML1, 'UTF-8'));
                $postcode = trim((string) ($job->postal_code ?? ''));
                if ($postcode !== '') {
                    $jobNode->addChild('postcode', htmlspecialchars($postcode, ENT_XML1, 'UTF-8'));
                }
                $jobNode->addChild('country', $country);
                $jobNode->addChild('remote', ((int) ($job->is_remote_work ?? 0)) === 1 ? '1' : '0');

                // INR → USD (sirf realistic salary bhejo)
                $salaryMinUsd = (int) round(((float) ($job->minSalary ?? 0)) * $usdRate / 100) * 100;
                $salaryMaxUsd = (int) round(((float) ($job->maxSalary ?? 0)) * $usdRate / 100) * 100;
                if ($salaryMinUsd >= 10000 && $salaryMaxUsd >= $salaryMinUsd) {
                    $jobNode->addChild('salary', 'USD ' . number_format($salaryMinUsd) . ' - ' . number_format($salaryMaxUsd) . ' per annum');
                    $jobNode->addChild('salary_min', (string) $salaryMinUsd);
                    $jobNode->addChild('salary_max', (string) $salaryMaxUsd);
                    $jobNode->addChild('salary_frequency', 'year');
                    $jobNode->addChild('salary_currency', 'USD');
                }

                $jobNode->addChild('company', 'White Force Outsourcing Services Limited');
                $jobNode->addChild('contract_type', 'permanent');
                $jobNode->addChild('contract_time', 'full_time');
                $jobNode->addChild('date', \Carbon\Carbon::parse($job->created_at)->utc()->format('Y-m-d\TH:i:s\Z'));
            }

            return $xml->asXML();
        });

        return response($xmlContent, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
