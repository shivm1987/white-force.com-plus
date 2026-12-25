@extends('master.master')
@section('title', 'Posting Lists')
@section('content')

    @php
        $company = session('company') ?? 'whiteforce';
        $pageIDMap = [
            'HAPPIEST' => ['instagram' => '17841427309305300', 'facebook' => '178414273093053', 'linkedin' => 0],
            'WHITEFORCE' => ['instagram' => '17841427309305300', 'facebook' => '178414273093053', 'linkedin' => 'whiteFORCE'],
            'PETRO' => ['instagram' => 0, 'facebook' => '178414273093053', 'linkedin' => 0],
            'HOMES' => ['instagram' => '17841448664555782', 'facebook' => '104049285249125', 'linkedin' => 0],
        ];
    @endphp

    <style>
        th:nth-child(2),
        td:nth-child(2) {
            min-width: 100px !important;
        }

        th:nth-child(4),
        td:nth-child(4) {
            max-width: 120px !important;
        }

        th:nth-child(5),
        td:nth-child(5) {
            min-width: 170px !important;
        }

        table.admin th:nth-child(7),
        table.admin td:nth-child(7) {
            min-width: 250px !important;
        }

        table.admin th:nth-child(8),
        table.admin td:nth-child(8) {
            min-width: 150px !important;
        }

        table:not(.admin) th:nth-child(6),
        table:not(.admin) td:nth-child(6) {
            min-width: 250px !important;
        }

        table:not(.admin) th:nth-child(7),
        table:not(.admin) td:nth-child(7) {
            min-width: 150px !important;
        }

        .client_logoDiv {
            width: 85px;
            height: 85px;
            background: #f1f1f1;
            border-radius: 10px;
            margin: 0;
            text-align: center;
            display: flex;
            justify-content: center;
            align-items: center;
            border: 1px dashed #00000049;
            padding: 8px;
        }

        .client_logoDiv img {
            max-width: 100%;
            max-height: 100%;
            border-radius: 10px;
        }

        th {
            text-align: center;
            padding: 10px;
            font-size: 15px !important;
            color: black;
        }

        td {
            text-align: center;
            font-weight: 500 !important;
            font-size: 14px !important;
            color: black;
        }

        table.table tr {
            border-top: 1px solid #cfcfcf !important;
            border-bottom: 1px solid #cfcfcf !important;
        }

        table.table tr>td,
        table.table tr>th {
            border: 1px solid #cfcfcf !important;
        }
    </style>
    <div class="content-body">
        <div class="container-fluid">
            <div class="col-xl-12 col-lg-12">
                <div class="card alljobPortals">
                    <div class="card-header bg-primary">
                        <h4 class="card-title" style="color: #fff;">Posting List {{ isset($report) ? 'Report' : '' }}</h4>
                    </div>
                    <div class="card-body">

                        <style>
                            #loader-container {
                                position: fixed;
                                top: 0;
                                left: 0;
                                right: 0;
                                bottom: 0;
                                background-color: rgba(0, 0, 0, 0.5);
                                z-index: 9999;
                                display: flex;
                                justify-content: center;
                                align-items: center;
                                backdrop-filter: blur(8px);
                            }

                            .three-bounce {
                                margin: 0;
                                width: 100%;
                                height: 100%;
                                text-align: center;
                            }

                            .three-bounce .sk-child {
                                position: relative;
                                top: 50%;
                                transform: translateY(-50%);
                                width: 20px;
                                height: 20px;
                                background-color: var(--primary);
                                border-radius: 100%;
                                display: inline-block;
                                -webkit-animation: sk-three-bounce 1.4s ease-in-out 0s infinite both;
                                animation: sk-three-bounce 1.4s ease-in-out 0s infinite both;
                            }

                            .three-bounce .sk-bounce1 {
                                -webkit-animation-delay: -0.32s;
                                animation-delay: -0.32s;
                            }

                            .three-bounce .sk-bounce2 {
                                -webkit-animation-delay: -0.16s;
                                animation-delay: -0.16s;
                            }
                        </style>
                        <div id="loader-container" style="display:none;">
                            <div class="three-bounce">
                                <div class="sk-child sk-bounce1"></div>
                                <div class="sk-child sk-bounce2"></div>
                                <div class="sk-child sk-bounce3"></div>
                            </div>
                        </div>
                        <div class="row col-md-12">
                            @if (isset($report))
                                <div class="col-md-3">
                                    <label for="">Select User</label>
                                    <select name="parent_id" id="user_id" class="form-control">
                                        <option value="">Select</option>
                                        @foreach ($allUsers as $id => $user)
                                            <option value="{{ $id }}">{{ $user->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif
                            <div class="col-md-3">
                                <label for="">Select Company</label>
                                <select name="company" id="company" class="form-control"
                                    placeholder="Enter the company for the Job Post...">
                                    <option {{ $company === 'whiteforce' ? 'selected' : '' }} value="whiteforce">
                                        White Force</option>
                                    <option {{ $company === 'happiest' ? 'selected' : '' }} value="happiest">
                                        Happiest Resume</option>
                                    <option {{ $company === 'homes' ? 'selected' : '' }} value="homes">Rajpal
                                        Homes
                                    </option>
                                    <option {{ $company === 'petro' ? 'selected' : '' }} value="petro">Rajpal
                                        Petroleum</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="">From Date</label>
                                <input type="date" name="startDate" id="startDate" class="form-control" value="">
                            </div>

                            <div class="col-md-3">
                                <label for="">To Date</label>
                                <input type="date" name="endDate" id="endDate" class="form-control" value="">
                            </div>
                            <div class="col-md-2">
                                <label for=""></label>
                                <button class="btn btn-info col-md-12" onclick="getReport()">Search</button>
                            </div>
                        </div>
                        <hr>
                        @if (isset($report))
                            <div class="table-responsive card" id="social_report">
                                @include('master.404')
                            </div>
                        @else
                            <div class="table-responsive" id="social_report">
                                @if (count($posts) === 0)
                                    @include('master.404')
                                @else
                                    <table id="monthly_target_table"
                                        class="{{ $admin ? 'admin' : '' }} table table-bordered table-striped"
                                        style="min-width: 845px" role="grid">
                                        <thead>
                                            <tr role="row">
                                                <th><strong>S. No.</strong></th>
                                                <th><strong>Name</strong></th>
                                                <th><strong>Contact</strong></th>
                                                <th><strong>Email</strong></th>
                                                @if ($admin)
                                                    <th><strong>Created By</strong></th>
                                                @endif
                                                <th><strong>Title</strong></th>
                                                <th><strong>Caption</strong></th>
                                                <th><strong>Tags</strong></th>
                                                <th><strong>Image</strong></th>
                                                @if ($pageIDMap[strtoupper($company)]['instagram'] !== 0)
                                                    <th><strong>Instagram</strong></th>
                                                @endif
                                                @if ($pageIDMap[strtoupper($company)]['facebook'] !== 0)
                                                    <th><strong>Facebook</strong></th>
                                                @endif
                                                @if ($pageIDMap[strtoupper($company)]['linkedin'] !== 0)
                                                    <th><strong>LinkedIn</strong></th>
                                                @endif
                                                @if (!$admin)
                                                    <th><strong>Action</strong></th>
                                                @endif
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($posts as $index => $post)
                                                <tr role="row">
                                                    <td>{{ $index + 1 }}.</td>
                                                    <td>{{ $post->name ?? '-' }}</td>
                                                    <td>{{ $post->contact ?? '-' }}</td>
                                                    <td>{{ $post->email ?? '-' }}</td>
                                                    @if ($admin)
                                                        <td>{{ $post->createdBy->name ?? '-' }}</td>
                                                    @endif
                                                    <td>{{ $post->title ?? '-' }}</td>
                                                    <td>{{ substr($post->caption, 0, 75) . (strlen($post->caption) > 75 ? '...' : '') ?? '-' }}
                                                    </td>
                                                    <td>{{ $post->hashtags ?? '-' }}
                                                    </td>
                                                    <td><img style="object-fit: cover; object-position: center"
                                                            src="{{ $post->img_link }}" alt="{{ $post->title }}"
                                                            height="75" width="75"></td>
                                                    @if ($pageIDMap[strtoupper($company)]['instagram'] !== 0)
                                                        <td>
                                                            @if ($post->instagram === 0)
                                                                <button id="instagram_{{ $post->id }}"
                                                                    class="btn btn-primary py-1 px-3"
                                                                    onclick="uploadToSocialMedia('{{ $post->id }}', 'instagram')">Post</button>
                                                            @else
                                                                <span class="badge badge-secondary">Posted</span>
                                                            @endif
                                                        </td>
                                                    @endif
                                                    @if ($pageIDMap[strtoupper($company)]['facebook'] !== 0)
                                                        <td>
                                                            @if ($post->facebook === 0)
                                                                <button id="facebook_{{ $post->id }}"
                                                                    class="btn btn-primary py-1 px-3"
                                                                    onclick="uploadToSocialMedia('{{ $post->id }}', 'facebook')">Post</button>
                                                            @else
                                                                <span class="badge badge-secondary">Posted</span>
                                                            @endif
                                                        </td>
                                                    @endif
                                                    @if ($pageIDMap[strtoupper($company)]['linkedin'] !== 0)
                                                        <td>
                                                            @if ($post->linkedin === 0)
                                                                <button id="linkedin_{{ $post->id }}"
                                                                    class="btn btn-primary py-1 px-3"
                                                                    onclick="uploadToSocialMedia('{{ $post->id }}', 'linkedin')">Post</button>
                                                            @else
                                                                <span class="badge badge-secondary">Posted</span>
                                                            @endif
                                                        </td>
                                                    @endif
                                                    <td>
                                                        <div style="display: flex;height:100%; gap:12px;">
                                                            <span
                                                                onclick="(()=>{window.location.href = '{{ url('social/edit', $post->id) }}'})()"
                                                                style="min-width:70px; display:flex;align-items:center;gap:12px;"
                                                                class="btn btn-warning py-1 px-3"><i
                                                                    class="fa-regular fa-pen-to-square"></i>Edit</span>
                                                            <span
                                                                onclick="(()=>{window.location.href = '{{ url('social/delete', $post->id) }}'})()"
                                                                style="min-width:70px; display:flex;align-items:center;gap:12px;"
                                                                class="btn btn-danger py-1 px-3"><i
                                                                    class="fa-solid fa-trash"></i>Delete</span>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const loader = $("#loader-container");

        function showLoading() {
            loader.attr('style', 'display: block;');
        }

        function stopLoading() {
            loader.attr('style', 'display: none;');
        }

        function getReport() {
            showLoading()
        }
        company.addEventListener("change", function(e) {
            $.ajax({
                type: 'GET',
                url: "{{ url('social/change-company') }}/" + e.target.value,
                success: function(response) {
                    stopLoading()
                    window.location.reload();
                },
                error: function(response) {
                    stopLoading();
                    console.log(response);
                }
            })

        })
    </script>
    <script>
        async function uploadToSocialMedia(id, socialMedia) {
            console.log(id, socialMedia);
            const uploadBtn = document.querySelector(`#${socialMedia}_` + id).parentElement;

            try {
                uploadBtn.innerHTML =
                    `<span class="badge badge-primary px-3 py-2"><i class="fa-2x fa-solid fa-spinner fa-spin-pulse"></i></span>`;

                const data = await fetch("{{ url('/social/upload') }}/" + socialMedia + "/" + id, {
                    method: "GET",
                });
                const response = await data.json();

                console.log(response);
                if (response.success) {
                    successMsg(response.message);
                    uploadBtn.innerHTML = `<span class="badge badge-secondary">Posted</span>`;
                } else {
                    errorMsg(response.message)
                    uploadBtn.innerHTML =
                        `<button id="${socialMedia}_${id}" class="btn btn-primary py-1 px-3"
                                                        onclick="uploadToSocialMedia('${id}','${socialMedia}')">Post</button>`
                }

            } catch (e) {
                errorMsg(e.message)
                uploadBtn.innerHTML =
                    `<button id="${socialMedia}_${id}" class="btn btn-primary py-1 px-3"
                                                        onclick="uploadToSocialMedia('${id}','${socialMedia}')">Post</button>`
                console.log(e.message);
                console.trace("Error Occured here");
            }


        }
    </script>

@endsection
