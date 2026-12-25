<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Carbon\Carbon;

class ShineDataController extends Controller
{
    public static function enc($id)
    {
        $key = substr(hash('sha256', config('services.shine_link.key')), 0, 16);
        $iv  = substr(md5(config('services.shine_link.key')), 0, 16);
        $raw = openssl_encrypt((string) $id, 'AES-128-CBC', $key, OPENSSL_RAW_DATA, $iv);
        return rtrim(strtr(base64_encode($raw), '+/', '-_'), '=');
    }

    // encrypted string -> id (galat/tampered ho to 404)
    private function dec($enc)
    {
        $key = substr(hash('sha256', config('services.shine_link.key')), 0, 16);
        $iv  = substr(md5(config('services.shine_link.key')), 0, 16);

        $b = strtr($enc, '-_', '+/');
        $b .= str_repeat('=', (4 - strlen($b) % 4) % 4);

        $id = openssl_decrypt(base64_decode($b, true) ?: '', 'AES-128-CBC', $key, OPENSSL_RAW_DATA, $iv);

        if ($id === false || !ctype_digit($id)) {
            abort(404);
        }
        return $id;
    }
    public function shineData($enc_id)
    {
        $id = $this->dec($enc_id);
        $candidate = Candidate::find($id);

        if (!$candidate) abort(404);

        if ($candidate->date_of_birth) {
            try {
                $candidate->date_of_birth = Carbon::parse($candidate->date_of_birth)->format('Y-m-d');
            } catch (\Throwable $e) {
                $candidate->date_of_birth = null;
            }
        }

        // sirf form ke fields public page par jayenge (created_by, resume_parser_json waghera nahi)
        $prefill = $candidate->only(array_merge(['id'], $this->fields));

        return view('shine_data.shine_data', compact('prefill', 'enc_id'));
    }

    public function shineData1($enc_id)
    {
        $id = $this->dec($enc_id);

        $candidates = Candidate::find($id);

        if ($candidates && $candidates->date_of_birth) {
            try {
                $candidates->date_of_birth = \Carbon\Carbon::parse($candidates->date_of_birth)->format('Y-m-d');
            } catch (\Throwable $e) {
                $candidates->date_of_birth = null;
            }
        }

        return view('shine_data.shine_data', compact('candidates'));
    }




    private $fields = [
        'name',
        'mobile',
        'email',
        'experience',
        'apply_for',
        'current_company',
        'current_title',
        'current_location',
        'preferred_location',
        'country',
        'state',
        'city',
        'address',
        'pin_code',
        'highest_qualification',
        'highest_qualification_type',
        'highest_qualification_year',
        'total_experience',
        'date_of_birth',
        'is_relocate',
        'salary_type',
        'current_salary_in_lakh',
        'current_salary_in_thousand',
        'expected_salary',
        'marital_status',
        'industry',
        'languages',
        'notice_period',
        'gender',
        'communication',
        'skills',
        'last_company',
        'last_ctc',
    ];

    private $files = ['resume_file', 'passbook', 'pan_card', 'aadhar_card', 'image'];

    // public function form()
    // {
    //     return view('candidate_profile.form');
    // }

    private function normalize($raw)
    {
        $d = $raw['data'] ?? $raw;
        $out = [];

        $out['name']  = $d['name'] ?? null;
        $out['email'] = $d['email'] ?? null;

        if (!empty($d['phone'])) {
            $out['mobile'] = substr(preg_replace('/\D+/', '', $d['phone']), -10);
        }

        // Latest experience = experience[0]
        $exp = $d['experience'][0] ?? null;
        if ($exp) {
            $out['current_title']   = $exp['title'] ?? null;
            $out['current_company'] = $exp['company'] ?? null;
        }
        if (!empty($d['experience'][1]['company'])) {
            $out['last_company'] = $d['experience'][1]['company'];
        }
        if (!empty($d['total_experience'])) {
            $out['total_experience'] = $d['total_experience'];
            $out['experience']       = $d['total_experience'];
        }

        // Latest education = education[0]
        $edu = $d['education'][0] ?? null;
        if ($edu) {
            $out['highest_qualification'] = is_array($edu) ? ($edu['degree'] ?? null) : $edu;
            if (is_array($edu) && !empty($edu['year']) && preg_match('/(\d{4})/', $edu['year'], $m)) {
                $out['highest_qualification_year'] = $m[1];
            }
        }

        if (!empty($d['skills']) && is_array($d['skills'])) {
            $out['skills'] = implode(', ', $d['skills']);
        }
        if (!empty($d['known_languages']) && is_array($d['known_languages'])) {
            $out['languages'] = implode(', ', $d['known_languages']);
        }

        if (!empty($d['candidate_address'])) {
            $out['address'] = $d['candidate_address'];
        }
        if (!empty($d['pincode_postal_code'])) {
            $out['pin_code'] = $d['pincode_postal_code'];
        }

        // DOB: DD-MM-YYYY -> Y-m-d
        if (!empty($d['date_of_birth'])) {
            try {
                $out['date_of_birth'] = Carbon::createFromFormat('d-m-Y', $d['date_of_birth'])->format('Y-m-d');
            } catch (\Throwable $e) {
                try {
                    $out['date_of_birth'] = Carbon::parse($d['date_of_birth'])->format('Y-m-d');
                } catch (\Throwable $e2) {
                }
            }
        }

        // Low confidence warning frontend ko bhejne ke liye
        $out['_needs_review'] = !empty($raw['needs_review']) || (isset($raw['parse_score']) && $raw['parse_score'] < 55);

        return array_filter($out, function ($v) {
            return $v !== null && $v !== '';
        });
    }

    // ---------- Resume parse (Laravel -> Django API) ----------
    public function parse(Request $request, $enc_id)
    {
        $request->validate(['resume' => 'required|file|mimes:pdf,doc,docx|max:10240']);

        $file = $request->file('resume');
        $cfg  = config('services.resume_parser');

        try {
            $res = Http::timeout(120)
                ->withHeaders(['x-api-key' => $cfg['key']])
                ->attach('file', file_get_contents($file->getRealPath()), $file->getClientOriginalName())
                ->post($cfg['url']);

            if (!$res->successful()) {
                return response()->json(['status' => false, 'message' => 'Parser error: ' . $res->status()], 422);
            }

            $parsed = $this->normalize($res->json());

            // ---- Resume file save ----
            $orig = $file->getClientOriginalName();
            $fname = time() . '_resume_file_' . preg_replace('/[^A-Za-z0-9._-]/', '_', $orig);
            $resumeSaved = false;
            try {
                $dir = base_path('../uploads/candidates');
                if (!is_dir($dir)) {
                    @mkdir($dir, 0775, true);
                }
                $file->move($dir, $fname);
                $resumeSaved = true;
            } catch (\Throwable $e) {
                \Log::error('Resume file save failed: ' . $e->getMessage());
            }

            // ---- Auto save (update / insert) ----
            $data = $parsed;
            if ($resumeSaved) {
                $data['resume_file'] = 'uploads/candidates/' . $fname;
            }
            $data['resume_parser_json'] = $this->legacyJson($res->json());
            if (empty($data['name'])) {
                $data['name'] = pathinfo($orig, PATHINFO_FILENAME);
            }

            $cols = \Illuminate\Support\Facades\Schema::getColumnListing('candidates');
            $data = array_intersect_key($data, array_flip($cols));
            $now  = Carbon::now();

            $cid = $this->dec($enc_id);
            if (!DB::table('candidates')->where('id', $cid)->exists()) {
                return response()->json(['status' => false, 'message' => 'Invalid link'], 404);
            }
            if (in_array('updated_at', $cols)) $data['updated_at'] = $now;
            DB::table('candidates')->where('id', $cid)->update($data);
            $mode = 'updated';

            return response()->json([
                'status'       => true,
                'data'         => $parsed,
                'candidate_id' => $cid,
                'token'        => self::enc($cid),
                'mode'         => $mode,
            ]);
        } catch (\Throwable $e) {
            return response()->json(['status' => false, 'message' => 'Parser unreachable: ' . $e->getMessage()], 500);
        }
    }




    // ---------- Existing candidate lookup (mobile / email) ----------
    public function lookup(Request $request)
    {
        $c = $this->findExisting($request->mobile, $request->email, null);
        return response()->json(['found' => (bool) $c, 'data' => $c]);
    }

    private function findExisting($mobile, $email, $id)
    {
        if ($id) {
            return DB::table('candidates')->where('id', $id)->first();
        }
        if (!$mobile && !$email) {
            return null;
        }
        return DB::table('candidates')->where(function ($q) use ($mobile, $email) {
            if ($mobile) $q->orWhere('mobile', $mobile);
            if ($email)  $q->orWhere('email', $email);
        })->first();
    }

    // ---------- Update or Insert ----------
    public function save(Request $request, $enc_id)
    {
        $request->validate([
            'name'   => 'required|string|max:255',
            'mobile' => 'required|digits_between:10,15',
            'email'  => 'nullable|email',
            'resume_file' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
            'image'       => 'nullable|image|max:3072',
            'passbook'    => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'pan_card'    => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'aadhar_card' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $data = [];
        foreach ($this->fields as $f) {
            $v = $request->input($f);
            $data[$f] = is_array($v) ? implode(', ', $v) : $v;
        }
        $data['date_of_birth'] = $data['date_of_birth'] ?: null;

        // foreach ($this->files as $f) {
        //     if ($request->hasFile($f)) {
        //         $name = time() . '_' . $f . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', $request->file($f)->getClientOriginalName());
        //         $request->file($f)->move(public_path('uploads/candidates'), $name);
        //         $data[$f] = 'uploads/candidates/' . $name;
        //     }
        // }

        $uploadWarnings = [];
        foreach ($this->files as $f) {
            if ($request->hasFile($f) && $request->file($f)->isValid()) {
                try {
                    $dir = base_path('../uploads/candidates'); // = plus/uploads/candidates
                    if (!is_dir($dir)) {
                        @mkdir($dir, 0775, true);
                    }
                    $name = time() . '_' . $f . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', $request->file($f)->getClientOriginalName());
                    $request->file($f)->move($dir, $name);
                    $data[$f] = 'uploads/candidates/' . $name;
                } catch (\Throwable $e) {
                    \Log::error('Shine data upload failed [' . $f . ']: ' . $e->getMessage());
                    $uploadWarnings[] = $f;
                }
            }
        }

        $existing = DB::table('candidates')->where('id', $this->dec($enc_id))->first();
        if (!$existing) abort(404);
        $now = Carbon::now();

        $cols = \Illuminate\Support\Facades\Schema::getColumnListing('candidates');
        $data = array_intersect_key($data, array_flip($cols));

        if ($existing) {
            $data = array_filter($data, function ($v) {
                return $v !== null && $v !== '';
            });
            $data['updated_at'] = $now;
            Candidate::where('id', $existing->id)->update($data);
            $cid = $existing->id;
            $msg = 'Candidate updated successfully (ID #' . $existing->id . ')';
        } else {
            $data['is_active']      = 1;
            $data['is_archive']     = 0;
            $data['created_by']     = Auth::id();
            $data['added_by_type']  = Auth::user()->software_category ?? null;
            $data['created_at']     = $now;
            $data['updated_at']     = $now;
            $id = DB::table('candidates')->insertGetId($data);
            $cid = $id;
            $msg = 'New candidate created (ID #' . $id . ')';
        }

        $redirect = redirect()->route('shine_data.show', $enc_id)->with('success', $msg);
        if (!empty($uploadWarnings)) {
            $redirect->with('warning', 'Data save ho gaya, lekin ye file upload nahi ho payi: ' . implode(', ', $uploadWarnings));
        }
        return $redirect;
    }



    // New parser response -> legacy resume_parser_json shape
    private function legacyJson($raw)
    {
        $d = $raw['data'] ?? $raw;

        $dob = [];
        if (!empty($d['date_of_birth'])) {
            try {
                $c = Carbon::createFromFormat('d-m-Y', $d['date_of_birth']);
                $dob = [$c->format('d-M-Y'), $c->format('d-m-Y')];
            } catch (\Throwable $e) {
                $dob = [$d['date_of_birth']];
            }
        }

        $legacy = [
            'Name'    => !empty($d['name']) ? [$d['name']] : [],
            'Email'   => !empty($d['email']) ? [$d['email']] : [],
            'Phone'   => !empty($d['phone']) ? [substr(preg_replace('/\D+/', '', $d['phone']), -10)] : [],
            'Address' => !empty($d['candidate_address']) ? [$d['candidate_address']] : [],
            'Gender'  => !empty($d['gender']) ? [$d['gender']] : [],
            'DOB'     => $dob,
        ];

        return json_encode($legacy, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
}
