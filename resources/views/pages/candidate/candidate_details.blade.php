<style>
    /* ============================================================
       Candidate Details Modal — Modern RC- Themed Premium Design
    ============================================================ */
    .rc-cdetail {
        --op-primary: #3F3EED;
        --op-primary-2: #6b6bff;
        --op-teal: #1f9e86;
        --op-danger: #FF4C61;
        --rc-card: #ffffff;
        --rc-card-2: #f6f7fd;
        --rc-head: #1c1f2e;
        --rc-text: #2b2e3f;
        --rc-body: #6a7180;
        --rc-border: #ecedf6;
        --rc-shadow: 0 1px 2px rgba(20, 25, 50, .04), 0 18px 40px -28px rgba(20, 25, 50, .35);
    }
    .rc-cdetail, .rc-cdetail * { font-family: "Poppins", sans-serif !important; }

    /* ---------- Header ---------- */
    .rc-cdetail.custom-modal-header {
        background: linear-gradient(135deg, var(--op-primary), var(--op-primary-2));
        padding: 20px 24px;
        border-bottom: none;
        position: relative;
        position: sticky;
        top: 0;
        z-index: 10;
    }
    .rc-cdetail .client_logoDiv {
        width: 60px; height: 60px; background: rgba(255,255,255,.18); border-radius: 14px;
        display: flex; align-items: center; justify-content: center; border: 1px solid rgba(255,255,255,.4);
        padding: 4px; flex-shrink: 0;
    }
    .rc-cdetail .client_logoDiv img { width: 100%; height: 100%; border-radius: 10px; object-fit: cover; }
    .rc-cdetail .candidate_info h5 { color: #fff; font-weight: 700; margin: 0; font-size: 18px; letter-spacing: -0.2px; }
    .rc-cdetail .candidate_info p { color: rgba(255,255,255,.9); margin: 3px 0 0; font-size: 13px; font-weight: 500; }

    .rc-cdetail .candidates_button { display: flex; align-items: center; gap: 8px; margin-right: 45px; }
    .rc-cdetail .custom-btn {
        border-radius: 10px !important; font-weight: 600; font-size: 13px; padding: 7px 16px;
        border: none !important; transition: transform .2s, filter .2s;
    }
    .rc-cdetail .btn-secondary {
        background: rgba(255,255,255,.18) !important; color: #fff !important; border: 1px solid rgba(255,255,255,.4) !important;
    }
    .rc-cdetail .btn-secondary:hover { background: rgba(255,255,255,.28) !important; transform: translateY(-2px); }
    .rc-cdetail .btn-danger {
        background: linear-gradient(135deg, #ff4c61, #ff7a8c) !important; color: #fff !important;
        box-shadow: 0 10px 20px -10px rgba(255,76,97,.7);
    }
    .rc-cdetail .btn-danger:hover { filter: brightness(1.06); transform: translateY(-2px); }

    .rc-cdetail-close {
        position: absolute; top: 50%; right: 20px; transform: translateY(-50%); width: 34px; height: 34px; border-radius: 50%;
        background: rgba(255,255,255,.18); border: 1px solid rgba(255,255,255,.4); color: #fff;
        display: flex; align-items: center; justify-content: center; cursor: pointer; transition: .2s; z-index: 5;
    }
    .rc-cdetail-close:hover { background: rgba(255,255,255,.3); transform: translateY(-50%) rotate(90deg); color:#fff; }

    /* ---------- Body / Tabs ---------- */
    .rc-cdetail.custom-modal-body { background: var(--rc-card-2); padding: 22px 26px; }

    .rc-cdetail .nav-tabs { border: none; background: #fff; padding: 5px; border-radius: 12px; gap: 4px; display: inline-flex; box-shadow: var(--rc-shadow); margin-bottom: 20px; }
    .rc-cdetail .custom-nav-modal {
        border: none !important; border-radius: 9px !important; padding: 8px 18px !important;
        color: #2c2c3e !important; font-weight: 500; font-size: 13.5px;
    }
    .rc-cdetail .custom-nav-modal:hover { background: var(--rc-card-2) !important; color: var(--op-primary) !important; }
    .rc-cdetail .custom-nav-modal.active { background: var(--op-primary) !important; color: #fff !important; box-shadow: 0 8px 18px -10px rgba(63,62,237,.8); }

    /* ---------- Detail Cards ---------- */
    .rc-cdetail .custom-card {
        background: var(--rc-card); border: 1px solid var(--rc-border); border-radius: 16px;
        box-shadow: var(--rc-shadow); margin-bottom: 18px; overflow: hidden;
    }
    .rc-cdetail .custom-card .card-header {
        background: linear-gradient(180deg, rgba(63,62,237,.03), transparent);
        border-bottom: 1px solid var(--rc-border); padding: 13px 20px;
        display: flex; align-items: center; justify-content: space-between;
    }
    .rc-cdetail .custom-card .card-header h6 {
        margin: 0; font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: .4px; color: var(--rc-head);
    }
    .rc-cdetail .custom-card .card-body { padding: 18px 20px; }

    /* Data Field Box */
    .rc-cdetail .c-field-box {
        background: var(--rc-card-2); border: 1px solid var(--rc-border); border-radius: 12px;
        padding: 10px 14px; margin-bottom: 14px; height: calc(100% - 14px);
    }
    .rc-cdetail .c-field-box h6 {
        font-size: 10.5px; text-transform: uppercase; letter-spacing: .4px; color: #264ad9;
        font-weight: 600; margin: 0 0 4px 0 !important;
    }
    .rc-cdetail .c-field-box p {
        font-size: 13.5px; color: var(--rc-text); font-weight: 500; margin: 0; word-break: break-word;
    }

    /* Sub-cards inside education & experience */
    .rc-cdetail .edu-card {
        background: #ffffff; border: 1px solid var(--rc-border); border-radius: 12px;
        padding: 14px 16px; margin-bottom: 12px; transition: box-shadow .2s;
    }
    .rc-cdetail .edu-card:hover { box-shadow: 0 4px 12px rgba(63,62,237,.08); }

    .rc-cdetail .exp-timeline-item {
        position: relative; padding-left: 20px; border-left: 2px solid var(--op-primary);
        margin-bottom: 16px;
    }
    .rc-cdetail .exp-timeline-item::before {
        content: ''; position: absolute; left: -6px; top: 4px; width: 10px; height: 10px;
        border-radius: 50%; background: var(--op-primary); box-shadow: 0 0 0 3px rgba(63,62,237,.2);
    }
    .rc-cdetail .exp-card {
        background: #ffffff; border: 1px solid var(--rc-border); border-radius: 12px;
        padding: 14px 16px;
    }

    .rc-cdetail .skill-pill {
        background: rgba(63,62,237,0.08); color: var(--op-primary); border: 1px solid rgba(63,62,237,0.2);
        border-radius: 8px; padding: 6px 14px; font-size: 12.5px; font-weight: 500; display: inline-flex; align-items: center;
    }

    .rc-cdetail iframe { border-radius: 14px; border: 1px solid var(--rc-border) !important; }
    .rc-cdetail #resume-tab-empty { color: var(--rc-body); text-align: center; padding: 40px 0; }

    @media (max-width: 620px) {
        .rc-cdetail .candidate_Information { flex-wrap: wrap; }
        .rc-cdetail .candidates_button { margin-top: 12px; margin-right: 0; }
        .rc-cdetail-close { top: 20px; transform: none; }
    }
    .modal-header {
        border-top-left-radius: 0 !important; border-top-right-radius: 0 !important;
    }
    .modal-dialog {
        min-width: 100% !important;
    }
</style>

@php
    $parsed = [];
    if (!empty($candidate?->resume_parser_json)) {
        if (is_array($candidate->resume_parser_json)) {
            $parsed = $candidate->resume_parser_json;
        } elseif (is_string($candidate->resume_parser_json)) {
            $parsed = json_decode($candidate->resume_parser_json, true) ?: [];
        }
    }

    // Fallback: Check temp_bulk_parsed_resume if resume_parser_json is empty or incomplete
    if (empty($parsed) && !empty($candidate?->id)) {
        $tempResp = \App\Models\TempBulkParsedResume::where('candidate_id', $candidate->id)
            ->whereNotNull('response')
            ->where('response', 'like', '%data%')
            ->orderBy('id', 'desc')
            ->value('response');
        if (!empty($tempResp)) {
            $parsed = json_decode($tempResp, true) ?: [];
        }
    }

    // If response was wrapped in ['data' => [...]], flatten it so all keys are accessible
    if (!empty($parsed['data']) && is_array($parsed['data'])) {
        $dataPart = $parsed['data'];
        unset($parsed['data']);
        $parsed = array_merge($dataPart, $parsed);
    }

    // Normalization helper: lowercase keys & convert scalar arrays
    $normKeys = function ($arr) use (&$normKeys) {
        $out = [];
        foreach ($arr as $k => $v) {
            $key = is_string($k) ? strtolower(trim($k)) : $k;
            if (is_array($v)) {
                $isList = array_keys($v) === range(0, count($v) - 1);
                $allScalar = count(array_filter($v, fn($x) => !is_scalar($x))) === 0;
                if (is_string($k) && ($isList || empty($v)) && $allScalar && !in_array($key, ['skills', 'education', 'experience', 'projects', 'certifications', 'internships', 'training'])) {
                    $v = implode(', ', array_unique(array_filter(array_map(fn($x) => trim((string)$x), $v), fn($x) => $x !== '')));
                } else {
                    $v = $normKeys($v);
                }
            }
            $out[$key] = $v;
        }
        return $out;
    };
    $parsed = $normKeys($parsed);

    $getVal = function ($keys, $default = 'N/A') use ($candidate, $parsed) {
        if (!is_array($keys)) {
            $keys = [$keys];
        }
        foreach ($keys as $k) {
            if (!empty($candidate?->{$k}) && is_scalar($candidate->{$k})) {
                return (string) $candidate->{$k};
            }
            if (!empty($parsed[$k])) {
                if (is_array($parsed[$k])) {
                    $scalarItems = array_filter($parsed[$k], 'is_scalar');
                    if (!empty($scalarItems)) {
                        return implode(', ', $scalarItems);
                    }
                    continue;
                }
                if (is_scalar($parsed[$k])) {
                    return (string) $parsed[$k];
                }
            }
        }
        return $default;
    };

    // 1. Work Experience & Employment History
    $toArr = function ($v) {
        if (is_string($v)) {
            $v = json_decode($v, true);
        }
        return is_array($v) ? $v : [];
    };

    $rawExp = [];
    foreach ([
        'experience_details', 'experiences', 'experience', 'work_experience',
        'work_experiences', 'employment_history', 'employment', 'work_history',
        'professional_experience', 'jobs'
    ] as $expKey) {
        if (!empty($parsed[$expKey])) {
            $rawExp = array_merge($rawExp, array_values($toArr($parsed[$expKey])));
        }
    }
    if (empty($rawExp) && !empty($candidate?->experience_details)) {
        $rawExp = array_values($toArr($candidate->experience_details));
    }

    $experienceItems = [];
    $seenExp = [];
    foreach ($rawExp as $exp) {
        if (is_string($exp)) {
            $exp = json_decode($exp, true);
        }
        if (!is_array($exp)) {
            continue;
        }

        $comp = trim((string)($exp['company'] ?? ($exp['company_name'] ?? ($exp['organization'] ?? ($exp['organisation'] ?? ($exp['work_organisation'] ?? ($exp['employer'] ?? '')))))));
        $role = trim((string)($exp['title'] ?? ($exp['role'] ?? ($exp['designation'] ?? ($exp['position'] ?? ($exp['job_title'] ?? ($exp['work_designation'] ?? ($exp['work_desgination'] ?? ''))))))));

        if ($comp === '' && stripos($role, ' at ') !== false) {
            [$role, $comp] = array_map('trim', explode(' at ', $role, 2));
        }
        if ($comp === '' && $role === '') {
            continue;
        }

        $dates = '';
        if (!empty($exp['start_date']) || !empty($exp['end_date'])) {
            $dates = trim(($exp['start_date'] ?? '') . ' - ' . ($exp['end_date'] ?? 'Present'));
        } elseif (!empty($exp['exp_date'])) {
            $dates = trim($exp['exp_date']);
        } elseif (!empty($exp['duration'])) {
            $dates = trim($exp['duration']);
        } elseif (!empty($exp['work_duration'])) {
            $dates = trim($exp['work_duration']);
        }

        $desc = $exp['description'] ?? ($exp['work_exp_summary'] ?? ($exp['work_experience'] ?? ($exp['company_description'] ?? ($exp['responsibilities'] ?? ''))));
        if (is_array($desc)) {
            $desc = implode("\n• ", array_filter($desc, 'is_scalar'));
        }

        $dupKey = strtolower(preg_replace('/\s+/', '', $comp . '|' . $role . '|' . $dates));
        if (isset($seenExp[$dupKey])) {
            continue;
        }
        $seenExp[$dupKey] = true;

        $experienceItems[] = [
            'company'     => $comp,
            'title'       => $role,
            'dates'       => $dates,
            'description' => trim((string)$desc),
            'industry'    => is_scalar($exp['industry'] ?? null) ? $exp['industry'] : '',
        ];
    }

    // 2. Education Extraction
    $rawEdu = [];
    foreach (['education', 'educations', 'education_details'] as $eduKey) {
        if (!empty($parsed[$eduKey])) {
            $rawEdu = array_merge($rawEdu, array_values($toArr($parsed[$eduKey])));
        }
    }
    if (empty($rawEdu) && !empty($candidate?->education_details)) {
        $rawEdu = array_values($toArr($candidate->education_details));
    }

    $educationItems = [];
    $seenEdu = [];
    foreach ($rawEdu as $edu) {
        if (is_string($edu)) {
            $edu = json_decode($edu, true);
        }
        if (!is_array($edu)) {
            continue;
        }

        $dDeg = trim((string)($edu['degree'] ?? ($edu['education_type'] ?? ($edu['qualification'] ?? ($edu['course'] ?? ($edu['level'] ?? ''))))));
        $dInst = trim((string)($edu['institution'] ?? ($edu['education_name'] ?? ($edu['college'] ?? ($edu['college_school'] ?? ($edu['university'] ?? ($edu['school'] ?? '')))))));
        $dYr = trim((string)($edu['year'] ?? ($edu['education_year'] ?? ($edu['education_date'] ?? ($edu['term'] ?? ($edu['duration'] ?? ''))))));
        $dScore = trim((string)($edu['score'] ?? ($edu['percentage'] ?? ($edu['cgpa'] ?? ($edu['grade'] ?? '')))));
        $dField = trim((string)($edu['field_of_study'] ?? ($edu['specialization'] ?? ($edu['stream'] ?? ''))));

        if ($dDeg === '' && $dInst === '') {
            continue;
        }

        $eduKeyStr = strtolower(preg_replace('/\s+/', '', $dDeg . '|' . $dInst . '|' . $dYr));
        if (isset($seenEdu[$eduKeyStr])) {
            continue;
        }
        $seenEdu[$eduKeyStr] = true;

        $educationItems[] = [
            'degree'         => $dDeg,
            'institution'    => $dInst,
            'year'           => $dYr,
            'score'          => $dScore,
            'specialization' => $dField,
        ];
    }
    if (empty($educationItems) && (!empty($candidate?->highest_qualification) || !empty($candidate?->highest_qualification_type))) {
        $educationItems[] = [
            'degree'         => $candidate->highest_qualification ?: 'Highest Qualification',
            'institution'    => $candidate->highest_qualification_type ?: 'Recorded Qualification',
            'year'           => $candidate->highest_qualification_year ?? null,
            'score'          => '',
            'specialization' => '',
        ];
    }

    // 3. Overall Experience Calculation
    $overallExp = 'N/A';
    if (!empty($parsed['experience']) && is_scalar($parsed['experience'])) {
        $overallExp = (string)$parsed['experience'];
    } elseif (!empty($parsed['total_experience']) && is_scalar($parsed['total_experience'])) {
        $overallExp = (string)$parsed['total_experience'];
    } elseif (!empty($candidate?->total_experience)) {
        $overallExp = (string)$candidate->total_experience;
    }
    if (is_numeric($overallExp)) {
        $overallExp = $overallExp == 1 ? '1 Year' : $overallExp . ' Years';
    }
    if ($overallExp === 'N/A' || $overallExp === '0' || empty($overallExp)) {
        if (!empty($experienceItems)) {
            $countExp = count($experienceItems);
            $overallExp = $countExp . ' ' . ($countExp > 1 ? 'Roles / Positions' : 'Role Recorded');
        }
    }

    // 4. Parsing Accuracy / Score Calculation
    $accuracy = null;
    if (!empty($parsed['accuracy'])) {
        $rawAcc = preg_replace('/[^0-9]/', '', (string)$parsed['accuracy']);
        if (!empty($rawAcc)) {
            $accuracy = (int)$rawAcc;
        }
    }
    if ($accuracy === null) {
        $score = 0;
        if (!empty($parsed['full_name']) || !empty($parsed['name']) || !empty($candidate?->name)) $score += 15;
        if (!empty($parsed['contact']) || !empty($parsed['phone']) || !empty($candidate?->mobile)) $score += 15;
        if (!empty($parsed['email']) || !empty($candidate?->email)) $score += 15;
        if (!empty($experienceItems)) $score += 20;
        if (!empty($educationItems)) $score += 15;
        if (!empty($parsed['skills']) || !empty($candidate?->skills)) $score += 10;
        $accuracy = min(100, max(35, $score));
    }

    // 5. Personal Details
    $dob = $getVal(['date_of_birth', 'dob', 'birth_date']);
    $age = $getVal(['age']);
    $gender = $getVal(['gender']);
    $maritalStatus = $getVal(['marital_status']);
    $languages = $getVal(['known_languages', 'languages_known', 'languages', 'language']);
    $communication = $getVal(['communication', 'communication_rating']);
    $industry = $getVal(['industry', 'domain']);
    $source = $getVal(['source', 'extraction_method'], 'Resume Parser');
    $fatherName = $getVal(['father_name', 'fathers_name', 'father']);
    $motherName = $getVal(['mother_name', 'mothers_name', 'mother']);
    $pan = $getVal(['pan_card', 'pan']);
    $aadhar = $getVal(['aadhar_card', 'aadhar']);

    // Location
    $locObj = $parsed['location'] ?? [];
    $address = $candidate?->address ?? ($parsed['candidate_address'] ?? ($parsed['address'] ?? ($parsed['current_location'] ?? null)));
    if (empty($address) && is_array($locObj)) {
        $address = ($locObj['address'] ?? ($locObj['city'] ?? '')) . (!empty($locObj['state']) ? ', ' . $locObj['state'] : '') . (!empty($locObj['country']) ? ', ' . $locObj['country'] : '');
    }
    $city = !empty($candidate?->city) ? $candidate->city : (is_array($locObj) ? ($locObj['city'] ?? '') : ($parsed['city'] ?? ''));
    $pincode = $candidate?->pin_code ?? ($candidate?->pincode ?? ($parsed['pincode_postal_code'] ?? ($parsed['pincode'] ?? (is_array($locObj) ? ($locObj['postal_code'] ?? ($locObj['pincode'] ?? null)) : null) ?? 'N/A')));

    // Roles & Current Company
    $firstExp = !empty($experienceItems) ? $experienceItems[0] : [];
    $currentComp = $getVal(['current_company', 'company']);
    if ($currentComp === 'N/A' && !empty($firstExp['company'])) $currentComp = $firstExp['company'];

    $currentDesig = $getVal(['current_title', 'current_designation', 'designation', 'role']);
    if ($currentDesig === 'N/A' && !empty($firstExp['title'])) $currentDesig = $firstExp['title'];

    // Additional Company & Compensation fields
    $currentSalary = $getVal(['current_salary', 'current_ctc']);
    $expectedSalary = $getVal(['expected_salary', 'expected_ctc']);
    $lastCompany = $getVal(['last_company', 'previous_company']);
    $lastCtc = $getVal(['last_ctc', 'previous_ctc']);
    $payType = $getVal(['salary_type', 'pay_type'], 'Monthly');
    $noticePeriod = $getVal(['notice_period']);
    $currentLocation = $getVal(['current_location', 'location']);
    if ($currentLocation === 'N/A' && !empty($city)) $currentLocation = $city;
    $prefLocation = $getVal(['pref_location', 'preferred_location']);

    // Skills
    $skillsList = [];
    if (!empty($parsed['skills'])) {
        $skillsList = is_array($parsed['skills']) ? $parsed['skills'] : array_map('trim', explode(',', $parsed['skills']));
    } elseif (!empty($candidate?->skills)) {
        $skillsList = is_array($candidate->skills) ? $candidate->skills : array_map('trim', explode(',', $candidate->skills));
    }
    $skillsList = array_values(array_filter(array_unique(array_map('trim', $skillsList))));

    // Summary
    $summary = $parsed['summary'] ?? ($parsed['career_objective'] ?? ($parsed['profile_summary'] ?? ($candidate?->background_report ?? null)));

    // Projects & Internships
    $projects = $parsed['projects'] ?? ($parsed['project_details'] ?? []);
    if (is_string($projects)) $projects = json_decode($projects, true) ?: [];
    if (!is_array($projects)) $projects = [];

    $internships = $parsed['internships'] ?? ($parsed['internship_details'] ?? []);
    if (is_string($internships)) $internships = json_decode($internships, true) ?: [];
    if (!is_array($internships)) $internships = [];

    // Certifications & Training
    $certifications = $parsed['certifications'] ?? ($parsed['certificates'] ?? ($parsed['training'] ?? []));
    if (is_string($certifications)) $certifications = json_decode($certifications, true) ?: [];
    if (!is_array($certifications)) $certifications = [];

    // URLs
    $linkedinUrl = $parsed['linkedin_url'] ?? ($parsed['linkedin'] ?? null);
    $otherUrls = $parsed['other_urls'] ?? ($parsed['urls'] ?? ($parsed['links'] ?? []));
    if (is_string($otherUrls)) $otherUrls = [$otherUrls];
    if (!is_array($otherUrls)) $otherUrls = [];
@endphp

<!-- MODAL HEADER (NEW RC DESIGN) -->
<div class="modal-header custom-modal-header rc-cdetail">
    <span class="rc-cdetail-close" data-bs-dismiss="modal" aria-label="Close">
        <i class="fa fa-times"></i>
    </span>
    <div class="d-flex flex-wrap align-items-center w-100 justify-content-between">
        <div class="candidate_Information d-flex align-items-center">
            <div class="client_logoDiv me-3" id="client_logoDiv">
                @if (!empty($candidate?->candidate_image))
                    <img id="client_logo_img" src="{{ asset('candidate_images/' . $candidate->candidate_image) }}" alt="Avatar" />
                @else
                    <img id="client_logo_img" src="{{ url('assets/user-placeholder.png') }}" alt="Avatar" />
                @endif
            </div>
            <div class="candidate_info">
                <div class="d-flex align-items-center flex-wrap gap-2">
                    <h5 class="m-0">{{ ucwords($candidate?->name ?? ($parsed['full_name'] ?? ($parsed['name'] ?? 'Candidate Profile'))) }}</h5>
                    <span class="badge" style="background:rgba(255,255,255,0.2); color:#fff; font-size:11px; font-weight:600; padding:4px 8px; border-radius:6px;">
                        <i class="fa fa-bullseye me-1"></i> {{ $accuracy }}% Verified
                    </span>
                    <span class="badge" style="background:rgba(255,255,255,0.2); color:#fff; font-size:11px; font-weight:600; padding:4px 8px; border-radius:6px;">
                        <i class="fa fa-clock me-1"></i> Exp: {{ $overallExp }}
                    </span>
                </div>
                <p class="m-0">
                    <span class="me-2"><i class="fa fa-briefcase me-1 opacity-75"></i> {{ $currentDesig !== 'N/A' ? $currentDesig : 'Role Not Specified' }}</span>
                    @if ($currentComp !== 'N/A')
                        <span class="opacity-90"><i class="fa fa-building me-1 opacity-75"></i> {{ $currentComp }}</span>
                    @endif
                </p>
            </div>
        </div>

        <div class="candidates_button">
            @if (!empty($display_action_button))
                <a href="{{ route('candidate.edit', $candidate->id ?? 0) }}" target="_blank" class="btn custom-btn btn-secondary">
                    <i class="fa fa-edit me-1"></i> Edit
                </a>
                @if (Auth::check() && Auth::user()->role == 'admin')
                    <form action="{{ route('candidate.destroy', $candidate->id ?? 0) }}" method="post" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <input type="submit" class="btn custom-btn btn-danger" value="Delete" onclick="return confirm('Are you sure you want to delete this candidate?');">
                    </form>
                @endif
            @endif
        </div>
    </div>
</div>

<!-- MODAL BODY (NEW RC DESIGN WITH 100% COMPREHENSIVE DATA) -->
<div class="modal-body custom-modal-body rc-cdetail">
    <div class="custom-tab-1">
        <!-- Navigation Tabs -->
        <ul class="nav nav-tabs" role="tablist">
            <li class="nav-item" role="presentation">
                <a href="#details-tab{{ $candidate?->id }}" data-bs-toggle="tab"
                    class="nav-link custom-nav-modal show active" aria-selected="true" role="tab">
                    <i class="fa fa-id-card me-1 text-primary"></i> Details
                </a>
            </li>
            <li class="nav-item" role="presentation">
                <a href="#resume-tab{{ $candidate?->id }}" data-bs-toggle="tab"
                    class="nav-link custom-nav-modal" aria-selected="false" role="tab">
                    <i class="fa fa-file-pdf me-1 text-danger"></i> Resume Document
                </a>
            </li>
            <li class="nav-item" role="presentation">
                <a href="#history-tab{{ $candidate?->id }}" data-bs-toggle="tab"
                    class="nav-link custom-nav-modal" aria-selected="false" role="tab"
                    onclick="showHistory({{ $candidate?->id ?? 0 }})">
                    <i class="fa fa-history me-1 text-secondary"></i> History
                </a>
            </li>
        </ul>

        <div class="tab-content custom-tab-content">
            <!-- TAB 1: FULL CANDIDATE DETAILS -->
            <div id="details-tab{{ $candidate?->id }}" class="tab-pane fade active show" role="tabpanel">

                <!-- 0. Career Summary / Objective (if extracted) -->
                @if (!empty($summary))
                    <div class="card custom-card" style="border-left: 4px solid var(--op-primary) !important;">
                        <div class="card-header">
                            <h6><i class="fa fa-quote-left text-primary me-2"></i> Professional Career Summary / Objective</h6>
                        </div>
                        <div class="card-body">
                            <p class="m-0" style="font-size: 13.5px; line-height: 1.6; color: var(--rc-text);">{{ $summary }}</p>
                        </div>
                    </div>
                @endif

                <!-- 1. Personal & Contact Information -->
                <div class="card custom-card">
                    <div class="card-header">
                        <h6><i class="fa fa-user-circle text-primary me-2"></i> Personal & Contact Information</h6>
                    </div>
                    <div class="card-body">
                        <div class="row g-2">
                            <div class="col-md-4 col-sm-6">
                                <div class="c-field-box">
                                    <h6>Full Name</h6>
                                    <p>{{ ucwords($candidate?->name ?? ($parsed['full_name'] ?? ($parsed['name'] ?? 'N/A'))) }}</p>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6">
                                <div class="c-field-box">
                                    <h6>Mobile Number</h6>
                                    @php $mob = $candidate?->mobile ?? ($parsed['contact'] ?? ($parsed['mobile'] ?? ($parsed['phone'] ?? 'N/A'))); @endphp
                                    <p>
                                        @if ($mob !== 'N/A')
                                            <a href="tel:{{ $mob }}" class="text-decoration-none text-dark"><i class="fa fa-phone text-success me-1"></i> {{ $mob }}</a>
                                        @else
                                            N/A
                                        @endif
                                    </p>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6">
                                <div class="c-field-box">
                                    <h6>Email Address</h6>
                                    @php $em = $candidate?->email ?? ($parsed['email'] ?? 'N/A'); @endphp
                                    <p>
                                        @if ($em !== 'N/A')
                                            <a href="mailto:{{ $em }}" class="text-decoration-none text-dark"><i class="fa fa-envelope text-danger me-1"></i> {{ $em }}</a>
                                        @else
                                            N/A
                                        @endif
                                    </p>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6">
                                <div class="c-field-box">
                                    <h6>Date of Birth / Age</h6>
                                    <p>{{ $dob }} @if ($age !== 'N/A' && $age) (Age: {{ $age }}) @endif</p>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6">
                                <div class="c-field-box">
                                    <h6>Gender</h6>
                                    <p>{{ ucwords($gender) }}</p>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6">
                                <div class="c-field-box">
                                    <h6>Marital Status</h6>
                                    <p>{{ ucwords($maritalStatus) }}</p>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6">
                                <div class="c-field-box">
                                    <h6>Languages Known</h6>
                                    <p>{{ $languages }}</p>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6">
                                <div class="c-field-box">
                                    <h6>Communication</h6>
                                    <p>{{ ucwords($communication) }}</p>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6">
                                <div class="c-field-box">
                                    <h6>Source / Platform</h6>
                                    <p>{{ $source }}</p>
                                </div>
                            </div>
                            @if ($fatherName !== 'N/A')
                                <div class="col-md-4 col-sm-6">
                                    <div class="c-field-box">
                                        <h6>Father's Name</h6>
                                        <p><i class="fa fa-user-tie text-secondary me-1"></i> {{ $fatherName }}</p>
                                    </div>
                                </div>
                            @endif
                            @if ($motherName !== 'N/A')
                                <div class="col-md-4 col-sm-6">
                                    <div class="c-field-box">
                                        <h6>Mother's Name</h6>
                                        <p><i class="fa fa-female text-secondary me-1"></i> {{ $motherName }}</p>
                                    </div>
                                </div>
                            @endif
                            @if ($pan !== 'N/A' || $aadhar !== 'N/A')
                                <div class="col-md-4 col-sm-6">
                                    <div class="c-field-box">
                                        <h6>Govt ID (PAN / Aadhar)</h6>
                                        <p>{{ $pan !== 'N/A' ? 'PAN: ' . $pan : '' }} {{ $aadhar !== 'N/A' ? 'Aadhar: ' . $aadhar : '' }}</p>
                                    </div>
                                </div>
                            @endif
                            <div class="col-md-8 col-sm-12">
                                <div class="c-field-box">
                                    <h6>Address / Location</h6>
                                    <p>{{ $address ?: 'N/A' }}</p>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-12">
                                <div class="c-field-box">
                                    <h6>Pincode / Postal Code</h6>
                                    <p>{{ $pincode }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 2. Education Qualifications (Full History: Degrees, Colleges, Years & Scores) -->
                <div class="card custom-card">
                    <div class="card-header">
                        <h6><i class="fa fa-graduation-cap text-warning me-2"></i> Education Qualifications</h6>
                        <span class="badge" style="background:#fef3c7; color:#b45309; border:1px solid #fde68a; font-size:11px; padding:4px 8px; border-radius:6px;">
                            {{ count($educationItems) }} {{ count($educationItems) === 1 ? 'Qualification' : 'Qualifications' }}
                        </span>
                    </div>
                    <div class="card-body">
                        @if (!empty($educationItems))
                            <div class="row g-3">
                                @foreach ($educationItems as $idx => $edu)
                                    @php
                                        $deg = $edu['degree'] ?: 'Degree / Qualification';
                                        $inst = $edu['institution'] ?: 'Institution / University';
                                        $yr = $edu['year'] ?? '';
                                        $score = $edu['score'] ?? '';
                                        $field = $edu['specialization'] ?? '';
                                    @endphp
                                    <div class="col-md-6">
                                        <div class="edu-card h-100">
                                            <div class="d-flex justify-content-between align-items-start mb-2">
                                                <h6 style="color:var(--rc-head); font-weight:700; font-size:13.5px; margin:0;">
                                                    {{ trim($deg) }}
                                                </h6>
                                                @if ($yr)
                                                    <span class="badge" style="background:#f1f5f9; color:#475569; border:1px solid #cbd5e1; font-size:11px;">
                                                        <i class="fa fa-calendar-alt me-1 text-secondary"></i> {{ trim($yr) }}
                                                    </span>
                                                @endif
                                            </div>
                                            @if ($inst && $inst !== 'Institution / University')
                                                <div style="color:var(--op-primary); font-size:12.5px; font-weight:600; margin-bottom:4px;">
                                                    <i class="fa fa-university me-1"></i> {{ trim($inst) }}
                                                </div>
                                            @endif
                                            @if ($field)
                                                <small class="text-secondary d-block font-11 mb-1">
                                                    <i class="fa fa-book-open me-1"></i> Specialization: {{ $field }}
                                                </small>
                                            @endif
                                            @if ($score)
                                                <span class="badge" style="background:#ecfdf5; color:#059669; border:1px solid #a7f3d0; font-size:11px; margin-top:4px;">
                                                    <i class="fa fa-award me-1"></i> Grade/Score: {{ $score }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <div class="c-field-box">
                                        <h6>Highest Qualification</h6>
                                        <p>{{ $candidate?->highest_qualification_type ?? '' }} {{ $candidate?->highest_qualification ? 'In ' . $candidate->highest_qualification : 'N/A' }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="c-field-box">
                                        <h6>Passing Year</h6>
                                        <p>{{ $candidate?->highest_qualification_year ?? 'N/A' }}</p>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- 3. Work Experience & Employment History Timeline -->
                <div class="card custom-card">
                    <div class="card-header">
                        <h6><i class="fa fa-briefcase text-info me-2"></i> Work Experience & Employment History</h6>
                        <span class="badge" style="background:var(--op-primary); color:#fff; font-size:11px; padding:4px 8px; border-radius:6px;">
                            <i class="fa fa-calendar-check me-1"></i> Total Exp: {{ $overallExp }}
                        </span>
                    </div>
                    <div class="card-body">
                        @if (!empty($experienceItems))
                            <div class="mb-3">
                                @foreach ($experienceItems as $idx => $exp)
                                    @php
                                        $comp = $exp['company'];
                                        $role = $exp['title'] ?: 'Role Not Specified';
                                        $dates = $exp['dates'];
                                        $desc = $exp['description'];
                                        $ind = $exp['industry'];
                                    @endphp
                                    <div class="exp-timeline-item">
                                        <div class="exp-card">
                                            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-1">
                                                <div>
                                                    <h6 style="color:var(--rc-head); font-weight:700; font-size:14px; margin:0;">
                                                        {{ $role }}
                                                    </h6>
                                                    @if ($comp)
                                                        <div style="color:var(--op-primary); font-weight:600; font-size:13px;">
                                                            <i class="fa fa-building me-1"></i> {{ $comp }}
                                                        </div>
                                                    @endif
                                                </div>
                                                <div>
                                                    <span class="badge" style="background:#f1f5f9; color:#475569; border:1px solid #cbd5e1; font-size:11.5px;">
                                                        <i class="fa fa-calendar-alt me-1 text-secondary"></i> {{ $dates ?: 'Tenure Not Specified' }}
                                                    </span>
                                                </div>
                                            </div>
                                            @if ($ind)
                                                <div class="mt-1">
                                                    <span class="badge" style="background:#e0f2fe; color:#0284c7; border:1px solid #bae6fd; font-size:11px;">
                                                        <i class="fa fa-tag me-1"></i> {{ $ind }}
                                                    </span>
                                                </div>
                                            @endif
                                            @if ($desc)
                                                <div class="mt-2 pt-2 border-top">
                                                    <small class="text-muted font-weight-600 d-block mb-1">Key Responsibilities & Description:</small>
                                                    <p style="font-size:12.5px; line-height:1.6; color:var(--rc-text); margin:0; white-space:pre-line;">{{ $desc }}</p>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        <!-- Company & Compensation Parameters Grid -->
                        <h6 class="text-uppercase text-secondary font-11 mb-2 mt-3" style="letter-spacing:0.4px; font-weight:700;">
                            <i class="fa fa-sliders me-1"></i> Employment & Compensation Parameters
                        </h6>
                        <div class="row g-2">
                            <div class="col-md-4 col-sm-6">
                                <div class="c-field-box">
                                    <h6>Current Company</h6>
                                    <p>{{ $currentComp }}</p>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6">
                                <div class="c-field-box">
                                    <h6>Current Designation</h6>
                                    <p>{{ $currentDesig }}</p>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6">
                                <div class="c-field-box">
                                    <h6>Total Experience</h6>
                                    <p>{{ $overallExp }}</p>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6">
                                <div class="c-field-box">
                                    <h6>Industry / Domain</h6>
                                    <p>{{ $industry }}</p>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6">
                                <div class="c-field-box">
                                    <h6>Current Salary</h6>
                                    <p>{{ $currentSalary }}</p>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6">
                                <div class="c-field-box">
                                    <h6>Expected Salary</h6>
                                    <p>{{ $expectedSalary }}</p>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6">
                                <div class="c-field-box">
                                    <h6>Last Company</h6>
                                    <p>{{ $lastCompany }}</p>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6">
                                <div class="c-field-box">
                                    <h6>Last CTC</h6>
                                    <p>{{ $lastCtc }}</p>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6">
                                <div class="c-field-box">
                                    <h6>Pay Type</h6>
                                    <p>{{ ucwords($payType) }}</p>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6">
                                <div class="c-field-box">
                                    <h6>Notice Period</h6>
                                    <p>{{ $noticePeriod }}</p>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6">
                                <div class="c-field-box">
                                    <h6>Current Location</h6>
                                    <p>{{ ucwords($currentLocation) }}</p>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6">
                                <div class="c-field-box">
                                    <h6>Preferred Location</h6>
                                    <p>{{ $prefLocation }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 4. Key Skills & Competencies -->
                <div class="card custom-card">
                    <div class="card-header">
                        <h6><i class="fa fa-tools text-success me-2"></i> Key Skills & Competencies</h6>
                        <span class="badge" style="background:#dcfce7; color:#15803d; border:1px solid #bbf7d0; font-size:11px; padding:4px 8px; border-radius:6px;">
                            {{ count($skillsList) }} {{ count($skillsList) === 1 ? 'Skill' : 'Skills' }}
                        </span>
                    </div>
                    <div class="card-body">
                        @if (!empty($skillsList))
                            <div class="d-flex flex-wrap gap-2">
                                @foreach ($skillsList as $sk)
                                    <span class="skill-pill">
                                        <i class="fa fa-check text-success me-1"></i> {{ trim($sk) }}
                                    </span>
                                @endforeach
                            </div>
                        @else
                            <p class="text-muted m-0 font-13">{{ $candidate?->skills ?: 'No skills specified in parsed document.' }}</p>
                        @endif
                    </div>
                </div>

                <!-- 5. Projects & Internships (if available) -->
                @if (!empty($projects) || !empty($internships))
                    <div class="card custom-card">
                        <div class="card-header">
                            <h6><i class="fa fa-diagram-project text-primary me-2"></i> Projects & Internships</h6>
                        </div>
                        <div class="card-body">
                            @if (!empty($projects))
                                <h6 class="text-uppercase text-secondary font-11 mb-2" style="font-weight:700;">Projects</h6>
                                <div class="row g-2 mb-3">
                                    @foreach ($projects as $proj)
                                        @php
                                            $pTitle = is_array($proj) ? ($proj['title'] ?? ($proj['name'] ?? ($proj['project_name'] ?? 'Project'))) : (string)$proj;
                                            $pDesc = is_array($proj) ? ($proj['description'] ?? ($proj['details'] ?? '')) : '';
                                        @endphp
                                        <div class="col-md-6">
                                            <div class="edu-card">
                                                <h6 style="font-size:13px; font-weight:700; color:var(--rc-head); margin-bottom:4px;">{{ $pTitle }}</h6>
                                                @if ($pDesc)
                                                    <p style="font-size:12px; color:var(--rc-body); margin:0;">{{ $pDesc }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            @if (!empty($internships))
                                <h6 class="text-uppercase text-secondary font-11 mb-2" style="font-weight:700;">Internships</h6>
                                <div class="row g-2">
                                    @foreach ($internships as $intern)
                                        @php
                                            $iRole = is_array($intern) ? ($intern['role'] ?? ($intern['title'] ?? 'Intern')) : (string)$intern;
                                            $iComp = is_array($intern) ? ($intern['company'] ?? ($intern['organization'] ?? '')) : '';
                                            $iDuration = is_array($intern) ? ($intern['duration'] ?? '') : '';
                                        @endphp
                                        <div class="col-md-6">
                                            <div class="edu-card">
                                                <h6 style="font-size:13px; font-weight:700; color:var(--rc-head); margin-bottom:2px;">{{ $iRole }}</h6>
                                                @if ($iComp)
                                                    <div style="color:var(--op-primary); font-size:12px; font-weight:600;">{{ $iComp }}</div>
                                                @endif
                                                @if ($iDuration)
                                                    <small class="text-secondary d-block font-11">{{ $iDuration }}</small>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- 6. Certifications & Courses (if available) -->
                @if (!empty($certifications))
                    <div class="card custom-card">
                        <div class="card-header">
                            <h6><i class="fa fa-certificate text-warning me-2"></i> Certifications & Courses</h6>
                        </div>
                        <div class="card-body">
                            <div class="d-flex flex-wrap gap-2">
                                @foreach ($certifications as $cert)
                                    @php
                                        $cName = is_array($cert) ? ($cert['name'] ?? ($cert['title'] ?? ($cert['certification'] ?? 'Certification'))) : (string)$cert;
                                    @endphp
                                    <span class="badge" style="background:#fef3c7; color:#b45309; border:1px solid #fde68a; padding:6px 12px; border-radius:8px; font-size:12px;">
                                        <i class="fa fa-award me-1"></i> {{ trim($cName) }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

                <!-- 7. Links & Online Profiles (if available) -->
                @if (!empty($linkedinUrl) || !empty($otherUrls))
                    <div class="card custom-card">
                        <div class="card-header">
                            <h6><i class="fa fa-link text-primary me-2"></i> Online Profiles & Links</h6>
                        </div>
                        <div class="card-body">
                            <div class="d-flex flex-wrap gap-2">
                                @if (!empty($linkedinUrl))
                                    <a href="{{ str_starts_with($linkedinUrl, 'http') ? $linkedinUrl : 'https://' . $linkedinUrl }}" target="_blank" class="btn btn-sm" style="background:#0077b5; color:#fff; border-radius:8px; font-size:12px;">
                                        <i class="fab fa-linkedin me-1"></i> LinkedIn Profile
                                    </a>
                                @endif
                                @foreach ($otherUrls as $urlItem)
                                    @php $cleanUrl = is_array($urlItem) ? ($urlItem['url'] ?? '') : (string)$urlItem; @endphp
                                    @if (!empty($cleanUrl))
                                        <a href="{{ str_starts_with($cleanUrl, 'http') ? $cleanUrl : 'https://' . $cleanUrl }}" target="_blank" class="btn btn-sm btn-outline-secondary" style="border-radius:8px; font-size:12px;">
                                            <i class="fa fa-globe me-1"></i> {{ parse_url($cleanUrl, PHP_URL_HOST) ?: 'Website Link' }}
                                        </a>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

                <!-- 8. Raw Parsed JSON Accordion -->
                @if (!empty($parsed))
                    <div class="card custom-card">
                        <div class="card-header" style="cursor: pointer;" onclick="$('#rawJsonCollapse{{ $candidate?->id }}').slideToggle();">
                            <h6 class="text-secondary"><i class="fa fa-code me-2"></i> Raw Parser Extracted Data (Click to View)</h6>
                            <i class="fa fa-chevron-down text-muted"></i>
                        </div>
                        <div id="rawJsonCollapse{{ $candidate?->id }}" class="card-body" style="display: none; background: #0f172a;">
                            <pre style="color: #38bdf8; font-size: 11.5px; max-height: 350px; overflow-y: auto; margin: 0; font-family: monospace;">{{ json_encode($parsed, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) }}</pre>
                        </div>
                    </div>
                @endif

            </div>

            <!-- TAB 2: RESUME DOCUMENT IFRAME -->
            <div id="resume-tab{{ $candidate?->id }}" class="tab-pane fade" role="tabpanel">
                @if (!empty($candidate?->resume_file) || !empty($parsed))
                    <iframe src="{{ route('candidate.view_resume', $candidate?->id ?? 0) }}"
                        frameborder="0" width="100%" height="650px" style="border-radius: 14px; border: 1px solid var(--rc-border); background:#fff;"></iframe>
                @else
                    <div class="text-center py-5 bg-white rounded border">
                        <i class="fa fa-file-alt fa-3x text-muted mb-3"></i>
                        <p class="text-muted m-0">No resume document file available for this candidate.</p>
                    </div>
                @endif
            </div>

            <!-- TAB 3: CANDIDATE HISTORY -->
            <div id="history-tab{{ $candidate?->id }}" class="tab-pane fade history" role="tabpanel">
                <div class="text-center py-4">
                    <i class="fa fa-spinner fa-spin text-primary me-2"></i> Loading candidate activity history...
                </div>
            </div>

        </div>
    </div>
</div>
