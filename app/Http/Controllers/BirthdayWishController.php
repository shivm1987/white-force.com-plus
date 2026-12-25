<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Crypt;

class BirthdayWishController extends Controller
{

    private function isOperator(): bool
    {
        return in_array((int) Auth::id(), config('birthday.operators', []), true);
    }

    private function guard(): void
    {
        abort_unless($this->isOperator(), 403, 'You are not allowed to access Birthday Wishes.');
    }

    private function hrBase()
    {
        return DB::table('hrs')
            ->where('hrs.software_category', 'franchise-onrole')
            ->whereNotExists(function ($s) {
                $s->select(DB::raw(1))
                    ->from('users')
                    ->whereRaw('LOWER(users.email) = LOWER(hrs.email)');
            });
    }

    /* ---------------------------------------------------------------
     |  Pages
     * ------------------------------------------------------------- */
    public function index(Request $request)
    {
        $this->guard();

        $window = (int) config('birthday.missed_window_days', 2);
        $rows   = $this->collect($window, 30);

        $todayRows    = $rows->where('diff', 0)->values();
        $missedRows   = $rows->where('diff', '<', 0)->where('wished', false)->values();
                        $upcomingRows = $rows->where('diff', '>', 0)->values();
        $wishedRows   = $this->wishedRows();
        $wishedRows   = $this->wishedRows();

        $stats = [
            'today'    => $todayRows->count(),
            'missed'   => $missedRows->count(),
            'upcoming' => $rows->where('diff', '>', 0)->where('diff', '<=', 7)->count(),
            'wished'   => $rows->where('diff', '<=', 0)->where('wished', true)->count(),
        ];


        $tab = in_array($request->get('tab'), ['today', 'missed', 'upcoming', 'wished'], true)
            ? $request->get('tab')
            : ($missedRows->count() ? 'missed' : 'today');

        return view('partner.birthday.index', [
            'todayRows'    => $todayRows,
            'missedRows'   => $missedRows,
            'upcomingRows' => $upcomingRows,
            'wishedRows'   => $wishedRows,
            'stats'        => $stats,
            'tab'          => $tab,
            'focus'        => $request->get('focus'),
            'window'       => $window,
        ]);
    }

    /** Popup data (called by _popup partial on every page for operators). */
    public function reminders()
    {
        if (!$this->isOperator() || session('bw_popup_dismissed')) {
            return response()->json(['show' => false, 'items' => []]);
        }

        $window = (int) config('birthday.missed_window_days', 2);

        $items = $this->collect($window, 0)
            ->where('wished', false)
            ->values()
            ->map(function ($r) {
                return [
                    'name'   => $r['name'],
                    'org'    => $r['org'],
                    'type'   => $r['type'],
                    'diff'   => $r['diff'],
                    'date'   => $r['date_label'],
                    'when'   => $r['diff'] === 0 ? 'Today' : ($r['diff'] === -1 ? 'Yesterday' : abs($r['diff']) . ' days ago'),
                    'link'   => route('birthday.index', [
                        'tab'   => $r['diff'] === 0 ? 'today' : 'missed',
                        'focus' => $r['key'],
                    ]),
                ];
            });

        return response()->json([
            'show'  => $items->isNotEmpty(),
            'items' => $items,
            'all'   => route('birthday.index'),
        ]);
    }

    public function dismissPopup()
    {
        session(['bw_popup_dismissed' => true]);
        return response()->json(['ok' => true]);
    }

    /* ---------------------------------------------------------------
     |  Send wishes (email + WhatsApp)
     * ------------------------------------------------------------- */
    public function send(Request $request)
    {
        $this->guard();

        $data = $request->validate([
            'type'   => 'required|in:hr,user',
            'id'     => 'required|integer',
            'date'   => 'required|date_format:Y-m-d',
            'resend' => 'nullable|boolean',
        ]);

        $window = (int) config('birthday.missed_window_days', 2);
        $row = $this->collect($window, 0)->first(function ($r) use ($data) {
            return $r['key'] === $data['type'] . '-' . $data['id'] && $r['date'] === $data['date'];
        });

        if (!$row) {
            return response()->json(['ok' => false, 'message' => 'This birthday is outside the wishing window.'], 422);
        }

        if ($row['wished'] && !$request->boolean('resend')) {
            return response()->json(['ok' => false, 'message' => 'Already wished. Use resend to send again.'], 409);
        }

        $errors = [];

        // ---- Email
        $emailStatus = 'skipped';
        if (!empty($row['email']) && filter_var($row['email'], FILTER_VALIDATE_EMAIL)) {
            try {
                $acc = $this->operatorMailAccount();
                if (!$acc) {
                    throw new \RuntimeException('Your email account is not set up in email_app_password.');
                }
                $html = view('partner.birthday.email', ['name' => $row['name']])->render();
                Mail::mailer($acc['mailer'])->html($html, function ($m) use ($row, $acc) {
                    $m->from($acc['from'], $acc['from_name'])
                        ->to($row['email'])
                        ->subject('Happy Birthday, ' . $row['name'] . '! 🎉');
                });
                $emailStatus = 'sent';
            } catch (\Throwable $e) {
                $emailStatus = 'failed';
                $errors[]    = 'Email: ' . $e->getMessage();
                Log::error('Birthday email failed', ['person' => $row['key'], 'error' => $e->getMessage()]);
            }
        }

        // ---- WhatsApp
        [$waStatus, $waError] = $this->sendWhatsApp($row['mobile'], $row['name']);
        if ($waError) {
            $errors[] = 'WhatsApp: ' . $waError;
        }

        // ---- Log
        $logKey = [
            'person_type' => $row['type'],
            'person_id'   => $row['id'],
            'wish_year'   => $row['year'],
        ];
        $values = [
            'birthday_date'   => $row['date'],
            'email_status'    => $emailStatus,
            'whatsapp_status' => $waStatus,
            'error_message'   => $errors ? implode(' | ', $errors) : null,
            'sent_by'         => Auth::id(),
            'sent_at'         => now(),
            'updated_at'      => now(),
        ];
        $exists = DB::table('birthday_wish_logs')->where($logKey)->exists();
        if ($exists) {
            DB::table('birthday_wish_logs')->where($logKey)->update($values);
        } else {
            DB::table('birthday_wish_logs')->insert($logKey + $values + ['created_at' => now()]);
        }

        $ok = $emailStatus === 'sent' || $waStatus === 'sent';

        return response()->json([
            'ok'       => $ok,
            'email'    => $emailStatus,
            'whatsapp' => $waStatus,
            'message'  => $ok
                ? 'Wishes sent to ' . $row['name'] . '.'
                : 'Could not send wishes to ' . $row['name'] . '. ' . implode(' ', $errors),
        ], $ok ? 200 : 422);
    }

    /** Builds a mailer from the logged-in user's row in email_app_password. */
    private function operatorMailAccount(): ?array
    {
        $acc = DB::table('email_app_password')
            ->where('user_id', Auth::id())
            ->orderByDesc('is_verified')
            ->orderByDesc('id')
            ->first();

        if (!$acc || empty($acc->email_address) || empty($acc->app_password)) {
            return null;
        }

        $smtp = config('birthday.smtp.' . strtolower(trim((string) $acc->account_type)));
        if (!$smtp) {
            return null;
        }

        try {
            $password = Crypt::decryptString($acc->app_password);
        } catch (\Throwable $e) {
            $password = $acc->app_password; // stored as plain text
        }

        $mailer = 'bw_user_' . Auth::id();
        config(["mail.mailers.{$mailer}" => [
            'transport'  => 'smtp',
            'host'       => $smtp['host'],
            'port'       => $smtp['port'],
            'encryption' => $smtp['encryption'],
            'username'   => $acc->email_address,
            'password'   => str_replace(' ', '', $password),
            'timeout'    => 30,
        ]]);

        $name = trim((string) $acc->user_name);

        return [
            'mailer'    => $mailer,
            'from'      => $acc->email_address,
            'from_name' => ($name !== '' && strpos($name, '@') === false) ? $name : config('mail.from.name'),
        ];
    }

    /** @return array [status, error] */
    private function sendWhatsApp(?string $mobile, string $name): array
    {
        $cfg = config('birthday.whatsapp');

        if (empty($cfg['enabled'])) {
            return ['skipped', null];
        }

        $digits = preg_replace('/\D+/', '', (string) $mobile);
        if (strlen($digits) === 10) {
            $digits = '91' . $digits;
        } elseif (strlen($digits) === 11 && $digits[0] === '0') {
            $digits = '91' . substr($digits, 1);
        }
        if (strlen($digits) < 11 || strlen($digits) > 15) {
            return ['skipped', null]; // no valid mobile
        }

        if (empty($cfg['token']) || empty($cfg['phone_number_id'])) {
            return ['failed', 'WhatsApp credentials are not configured.'];
        }

        try {
            $res = Http::withToken($cfg['token'])
                ->timeout(20)
                ->post("https://graph.facebook.com/{$cfg['api_version']}/{$cfg['phone_number_id']}/messages", [
                    'messaging_product' => 'whatsapp',
                    'to'                => $digits,
                    'type'              => 'template',
                    'template'          => [
                        'name'       => $cfg['template'],
                        'language'   => ['code' => $cfg['language']],
                        'components' => [[
                            'type'       => 'body',
                            'parameters' => [['type' => 'text', 'text' => $name]],
                        ]],
                    ],
                ]);

            if ($res->successful()) {
                return ['sent', null];
            }

            $msg = data_get($res->json(), 'error.message', 'HTTP ' . $res->status());
            Log::error('Birthday WhatsApp failed', ['to' => $digits, 'response' => $res->body()]);
            return ['failed', $msg];
        } catch (\Throwable $e) {
            Log::error('Birthday WhatsApp exception', ['error' => $e->getMessage()]);
            return ['failed', $e->getMessage()];
        }
    }

    /* ---------------------------------------------------------------
     |  HR contacts (insert into `hrs`) + franchise users DOB
     * ------------------------------------------------------------- */
    public function hrIndex(Request $request)
    {
        $this->guard();

        $col = $this->clientNameColumn();
        $q   = trim((string) $request->get('q', ''));

        $hrs = $this->hrBase()
            ->leftJoin('clients', 'clients.id', '=', 'hrs.client_id')
            ->when($q !== '', function ($b) use ($q) {
                $b->where(function ($w) use ($q) {
                    $w->where('hrs.name', 'like', "%{$q}%")
                        ->orWhere('hrs.email', 'like', "%{$q}%")
                        ->orWhere('hrs.mobile', 'like', "%{$q}%");
                });
            })
            ->select(
                'hrs.id',
                'hrs.name',
                'hrs.email',
                'hrs.mobile',
                'hrs.dob',
                'hrs.designation',
                'hrs.location',
                'hrs.is_active',
                DB::raw("clients.`{$col}` as client_name")
            )
            ->orderByDesc('hrs.id')
            ->paginate(25)
            ->withQueryString();

        $clients = DB::table('clients')
            ->select('id', DB::raw("`{$col}` as name"))
            ->orderBy($col)
            ->get();

        $franchiseUsers = DB::table('users')
            ->where('software_category', 'franchise-onrole')
            ->select('id', 'name', 'email', 'dob')
            ->orderBy('name')
            ->get();

        $stats = [
            'hr_total'     => $this->hrBase()->count(),
            'hr_with_dob'  => $this->hrBase()->whereNotNull('hrs.dob')->count(),
            'users_total'  => $franchiseUsers->count(),
            'users_no_dob' => $franchiseUsers->whereNull('dob')->count(),
        ];

        return view('partner.birthday.hr', compact('hrs', 'clients', 'franchiseUsers', 'stats', 'q'));
    }

    public function hrStore(Request $request)
    {
        $this->guard();

        $v = $request->validate([
            'client_id'   => 'required|integer|exists:clients,id',
            'name'        => 'required|string|max:150',
            'email'       => 'required|email|max:190|unique:hrs,email',
            'mobile'      => ['nullable', 'regex:/^[0-9+\-\s]{8,15}$/'],
            'dob'         => 'required|date|before:today',
            'location'    => 'nullable|string|max:150',
            'designation' => 'nullable|string|max:150',
        ], [
            'client_id.required' => 'Please select a client.',
            'email.unique'       => 'An HR contact with this email already exists.',
            'mobile.regex'       => 'Enter a valid mobile number.',
            'dob.before'         => 'Date of birth must be in the past.',
        ]);

        DB::table('hrs')->insert([
            'client_id'         => $v['client_id'],
            'name'              => trim($v['name']),
            'email'             => strtolower(trim($v['email'])),
            'mobile'            => $v['mobile'] ?? null,
            'dob'               => $v['dob'],
            'location'          => $v['location'] ?? null,
            'designation'       => $v['designation'] ?? null,
            'is_local'          => 1,
            'software_category' => optional(Auth::user())->software_category ?? 'partner',
            'is_active'         => 1,
            'created_at'        => now(),
            'updated_at'        => now(),
        ]);

        return redirect()->route('birthday.hr')->with('bw_success', 'HR contact added successfully.');
    }

    public function userDobStore(Request $request)
    {
        $this->guard();

        $v = $request->validate([
            'user_id' => 'required|integer',
            'dob'     => 'required|date|before:today',
        ]);

        $updated = DB::table('users')
            ->where('is_active', 1)
            ->where('id', $v['user_id'])
            ->where('software_category', 'franchise-onrole')
            ->update(['dob' => $v['dob']]);

        return response()->json([
            'ok'      => $updated > 0,
            'message' => $updated > 0 ? 'Date of birth saved.' : 'Nothing changed (user not found or same date).',
        ]);
    }

    /* ---------------------------------------------------------------
     |  Core: who has a birthday in [today - back, today + ahead]
     * ------------------------------------------------------------- */
    private function clientNameColumn(): string
    {
        return preg_replace('/[^A-Za-z0-9_]/', '', (string) config('birthday.client_name_column', 'name')) ?: 'name';
    }

    private function userMobileColumn(): ?string
    {
        $col = preg_replace('/[^A-Za-z0-9_]/', '', (string) config('birthday.user_mobile_column', 'mobile'));
        return $col && Schema::hasColumn('users', $col) ? $col : null;
    }

    private function collect(int $daysBack, int $daysAhead)
    {
        $today = Carbon::today();
        $map   = [];

        for ($i = -$daysBack; $i <= $daysAhead; $i++) {
            $d = $today->copy()->addDays($i);
            $map[$d->format('m-d')] = ['date' => $d, 'diff' => $i];

            // 29 Feb birthdays are wished on 28 Feb in non-leap years
            if ($d->format('m-d') === '02-28' && !$d->isLeapYear()) {
                $map['02-29'] = ['date' => $d, 'diff' => $i];
            }
        }
        $mds  = array_keys($map);
        $rows = collect();

        // ---- Client HRs
        $col = $this->clientNameColumn();
        $hrs = DB::table('hrs')
            ->leftJoin('clients', 'clients.id', '=', 'hrs.client_id')
            ->whereNotNull('hrs.dob')
            ->where('hrs.is_active', 1)
            ->whereNotExists(function ($s) {
                $s->select(DB::raw(1))
                    ->from('users')
                    ->whereRaw('LOWER(users.email) = LOWER(hrs.email)');
            })
            ->whereIn(DB::raw("DATE_FORMAT(hrs.dob, '%m-%d')"), $mds)
            ->select(
                'hrs.id',
                'hrs.name',
                'hrs.email',
                'hrs.mobile',
                'hrs.dob',
                'hrs.designation',
                DB::raw("clients.`{$col}` as client_name")
            )
            ->get();

        foreach ($hrs as $h) {
            $rows->push($this->makeRow(
                'hr',
                $h->id,
                $h->name,
                $h->email,
                $h->mobile,
                $h->dob,
                $h->client_name ?: 'Client HR',
                $h->designation ?: 'HR',
                $map
            ));
        }

        // ---- Franchise users
        $mobileCol = $this->userMobileColumn();
        $users = DB::table('users')->where('is_active', 1)
            ->where('software_category', 'franchise-onrole')
            ->whereNotNull('dob')
            ->whereIn(DB::raw("DATE_FORMAT(dob, '%m-%d')"), $mds)
            ->get();

        foreach ($users as $u) {
            $rows->push($this->makeRow(
                'user',
                $u->id,
                $u->name,
                $u->email,
                $mobileCol ? ($u->{$mobileCol} ?? null) : null,
                $u->dob,
                'Franchise Partner',
                'Franchise User',
                $map
            ));
        }

        if ($rows->isEmpty()) {
            return $rows;
        }

        // ---- Attach wish log status
        $logs = DB::table('birthday_wish_logs')
            ->whereIn('wish_year', $rows->pluck('year')->unique()->all())
            ->get()
            ->keyBy(function ($l) {
                return $l->person_type . '-' . $l->person_id . '-' . $l->wish_year;
            });

        return $rows->map(function ($r) use ($logs) {
            $l = $logs->get($r['key'] . '-' . $r['year']);
            if ($l) {
                $r['email_status']    = $l->email_status;
                $r['whatsapp_status'] = $l->whatsapp_status;
                $r['wished']          = $l->email_status === 'sent' || $l->whatsapp_status === 'sent';
                $r['sent_at']         = $l->sent_at ? Carbon::parse($l->sent_at)->format('d M, h:i A') : null;
            }
            return $r;
        })->sortBy([['diff', 'asc'], ['name', 'asc']])->values();
    }

    private function makeRow($type, $id, $name, $email, $mobile, $dob, $org, $designation, array $map): array
    {
        $dobC = Carbon::parse($dob);
        $hit  = $map[$dobC->format('m-d')];
        $date = $hit['date'];
        $age  = $date->year - $dobC->year;

        return [
            'key'             => "{$type}-{$id}",
            'type'            => $type,
            'id'              => (int) $id,
            'name'            => trim((string) $name) !== '' ? trim((string) $name) : 'Unnamed',
            'email'           => $email,
            'mobile'          => $mobile,
            'org'             => $org,
            'designation'     => $designation,
            'date'            => $date->format('Y-m-d'),
            'date_label'      => $date->format('d M Y'),
            'diff'            => $hit['diff'],
            'age'             => ($age >= 18 && $age <= 75) ? $age : null,
            'year'            => $date->year,
            'wished'          => false,
            'email_status'    => null,
            'whatsapp_status' => null,
            'sent_at'         => null,
        ];
    }

    public function updateHrDob(Request $request)
    {
        $this->guard();
        $data = $request->validate([
            'hr_id' => 'required|integer|exists:hrs,id',
            'dob'   => 'required|date|before:today',
        ]);

        DB::table('hrs')->where('id', $data['hr_id'])->update([
            'dob'        => $data['dob'],
            'updated_at' => now(),
        ]);

        return response()->json(['ok' => true, 'message' => 'HR date of birth saved.']);
    }

    /** All people already wished (from logs), newest first. Same row shape as makeRow(). */
    private function wishedRows()
    {
        $logs = DB::table('birthday_wish_logs')
            ->where(function ($q) {
                $q->where('email_status', 'sent')->orWhere('whatsapp_status', 'sent');
            })
            ->orderByDesc('sent_at')
            ->get();

        if ($logs->isEmpty()) {
            return collect();
        }

        $col       = $this->clientNameColumn();
        $mobileCol = $this->userMobileColumn();

        $hrs = DB::table('hrs')
            ->leftJoin('clients', 'clients.id', '=', 'hrs.client_id')
            ->whereIn('hrs.id', $logs->where('person_type', 'hr')->pluck('person_id')->unique()->all())
            ->select('hrs.id', 'hrs.name', 'hrs.email', 'hrs.mobile', 'hrs.dob', 'hrs.designation',
                DB::raw("clients.`{$col}` as client_name"))
            ->get()->keyBy('id');

        $users = DB::table('users')
            ->whereIn('id', $logs->where('person_type', 'user')->pluck('person_id')->unique()->all())
            ->get()->keyBy('id');

        $today = Carbon::today();

        return $logs->map(function ($l) use ($hrs, $users, $mobileCol, $today) {
            if ($l->person_type === 'hr') {
                $p = $hrs->get($l->person_id);
                if (!$p) return null;
                $org    = $p->client_name ?: 'Client HR';
                $role   = $p->designation ?: 'HR';
                $mobile = $p->mobile;
            } else {
                $p = $users->get($l->person_id);
                if (!$p) return null;
                $org    = 'Franchise Partner';
                $role   = 'Franchise User';
                $mobile = $mobileCol ? ($p->{$mobileCol} ?? null) : null;
            }

            $bday = $l->birthday_date ? Carbon::parse($l->birthday_date) : $today->copy();
            $age  = $p->dob ? $bday->year - Carbon::parse($p->dob)->year : null;

            return [
                'key'             => "{$l->person_type}-{$l->person_id}",
                'type'            => $l->person_type,
                'id'              => (int) $l->person_id,
                'name'            => trim((string) $p->name) !== '' ? trim((string) $p->name) : 'Unnamed',
                'email'           => $p->email,
                'mobile'          => $mobile,
                'org'             => $org,
                'designation'     => $role,
                'date'            => $bday->format('Y-m-d'),
                'date_label'      => $bday->format('d M Y'),
                'diff'            => (int) $today->diffInDays($bday->copy()->startOfDay(), false),
                'age'             => ($age && $age >= 18 && $age <= 75) ? $age : null,
                'year'            => (int) $l->wish_year,
                'wished'          => true,
                'email_status'    => $l->email_status,
                'whatsapp_status' => $l->whatsapp_status,
                'sent_at'         => $l->sent_at ? Carbon::parse($l->sent_at)->format('d M, h:i A') : null,
            ];
        })->filter()->values();
    }

}
