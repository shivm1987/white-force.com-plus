@extends('partner_master.master')
@section('title', 'Analyse Job')
@section('content')


    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&display=swap">
    <style>
        :root {
            --op-primary: #3F3EED;
            --op-teal: #33B89F;
            --op-amber: #F6A609;
            --op-navy: #083A5E;
            --op-body: #5A6574;
            --op-border: #E8E8FA;
            --op-soft: #F7F7FF;
            --op-danger: #FF4C61;
            --op-radius: 16px;
            --op-shadow: 0 14px 36px -26px rgba(8, 58, 94, .55);
        }

        .op-rb,
        .op-rb * {
            font-family: "Space Grotesk", sans-serif !important;
        }

        .op-rb {
            padding: 6rem 4px 40px;
            color: var(--op-body);
            background:
                radial-gradient(circle at 1px 1px, rgba(63, 62, 237, .05) 1px, transparent 0) 0 0 / 26px 26px,
                #fbfbff;
            min-height: 100vh;
        }

        /* entrance animation */
        @keyframes opFade {
            from {
                opacity: 0;
                transform: translateY(18px);
            }

            to {
                opacity: 1;
                transform: none;
            }
        }

        .op-anim {
            opacity: 0;
            animation: opFade .6s cubic-bezier(.2, .7, .3, 1) forwards;
        }

        @keyframes opFloat {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-8px);
            }
        }

        .heading-resume {
            max-width: 1040px;
            margin: 0 auto;
            margin-left: 15%;
        }

        /* ---------- page header ---------- */
        .op-rb-head {
            position: relative;
            overflow: hidden;
            border-radius: 20px;
            padding: 28px 34px;
            margin-bottom: 24px;
            text-align: left;
            background:
                radial-gradient(120% 160% at 100% 0%, #5b5bff 0%, transparent 50%),
                linear-gradient(115deg, #2b2ad6 0%, #3F3EED 60%, #6a6aff 100%);
            box-shadow: 0 24px 48px -28px rgba(63, 62, 237, .8);
        }

        .op-rb-head::after {
            content: "";
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(255, 255, 255, .10) 1px, transparent 1px);
            background-size: 16px 16px;
            opacity: .5;
            mix-blend-mode: overlay;
        }

        .op-rb-head h2 {
            color: #fff;
            margin: 0 0 4px;
            font-size: 24px;
            font-weight: 600;
            position: relative;
            z-index: 2;
        }

        .op-rb-head p {
            color: rgba(255, 255, 255, .85);
            margin: 0;
            font-size: 13.5px;
            position: relative;
            z-index: 2;
        }

        /* ---------- two upload cards ---------- */
        .two-cards {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 22px;
            margin-bottom: 22px;
        }

        .first-card,
        .second-card {
            background: #fff;
            border: 1.5px dashed #cfd0f7;
            border-radius: var(--op-radius);
            padding: 30px 26px 24px;
            text-align: center;
            transition: .3s;
            box-shadow: var(--op-shadow);
        }

        .first-card:hover,
        .second-card:hover {
            border-color: var(--op-primary);
            transform: translateY(-4px);
            box-shadow: 0 26px 50px -28px rgba(8, 58, 94, .5);
        }

        .first-card img,
        .second-card img {
            height: 96px;
            object-fit: contain;
            margin-bottom: 14px;
            animation: opFloat 5s ease-in-out infinite;
        }

        .second-card img {
            animation-delay: .8s;
        }

        .first-card h3,
        .second-card h3 {
            color: var(--op-navy);
            font-size: 17px;
            font-weight: 600;
            margin-bottom: 18px;
        }

        .resume-upload {
            display: flex;
            justify-content: center;
        }

        .gh-widget-upload {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            cursor: pointer;
            background: rgba(63, 62, 237, .08);
            color: var(--op-primary);
            border: 1px solid rgba(63, 62, 237, .25);
            border-radius: 10px;
            padding: 11px 22px;
            font-size: 14px;
            font-weight: 600;
            transition: .25s;
            margin: 0;
        }

        .gh-widget-upload:hover {
            background: var(--op-primary);
            color: #fff;
            border-color: var(--op-primary);
            transform: translateY(-2px);
        }

        .gh-widget-upload i {
            font-size: 14px;
        }

        .attach-files,
        .attacher-files {
            width: 100%;
            padding-inline: 6px;
            margin-top: 16px;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
            justify-content: center;
            min-height: 8px;
        }

        /* file badges (injected by JS) */
        .fileName {
            display: inline-flex;
            align-items: center;
            background: rgba(246, 166, 9, .12);
            border: 1px solid rgba(246, 166, 9, .45);
            color: #b8780a;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12.5px;
            font-weight: 600;
            animation: opFade .35s ease forwards;
        }

        .fileNameClose {
            width: 11px;
            margin-left: 8px;
            fill: currentColor;
            cursor: pointer;
            transition: .2s;
        }

        .fileNameClose:hover {
            fill: var(--op-danger);
            transform: scale(1.2);
        }

        /* ---------- job title + submit ---------- */
        .op-title-row {
            margin-bottom: 18px;
        }

        .op-title-row label {
            color: var(--op-navy);
            font-weight: 600;
            font-size: 14px;
            display: block;
            margin-bottom: 8px;
        }

        .op-title-row label small {
            color: var(--op-body);
            font-weight: 400;
        }

        .op-title-row .form-control {
            width: 100%;
            height: 48px;
            border: 1px solid var(--op-border);
            border-radius: 12px;
            padding: 0 16px;
            font-size: 14px;
            color: var(--op-navy);
            background: #fff;
            outline: none;
            transition: .2s;
        }

        .op-title-row .form-control:focus {
            border-color: var(--op-primary);
            box-shadow: 0 0 0 4px rgba(63, 62, 237, .12);
        }

        .op-submit {
            width: 100%;
            border: none;
            border-radius: 12px;
            padding: 15px;
            font-size: 15px;
            font-weight: 600;
            color: #fff;
            cursor: pointer;
            transition: .3s;
            background: linear-gradient(115deg, #2b2ad6, #3F3EED 60%, #6a6aff);
            box-shadow: 0 16px 30px -16px rgba(63, 62, 237, .85);
        }

        .op-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 22px 38px -16px rgba(63, 62, 237, .9);
        }

        /* ---------- loader modal ---------- */
        .click {
            height: auto;
            min-height: 430px;
            border: 1px solid var(--op-border);
            border-radius: 18px;
            width: 90%;
            max-width: 560px;
            background: #fff;
            box-shadow: 0 30px 70px -30px rgba(8, 58, 94, .6);
            z-index: 999;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            padding: 18px;
        }

        .click::before {
            content: "";
            position: fixed;
            inset: 0;
            background: rgba(8, 58, 94, .35);
            backdrop-filter: blur(3px);
            z-index: -1;
        }

        .up {
            color: var(--op-navy);
            padding: .5rem;
            border-radius: 8px;
            text-align: center;
            font-size: 21px;
            font-weight: 600;
            margin: 22px auto 8px;
            width: 82%;
        }

        .gif {
            text-align: center;
        }

        .gif img {
            max-height: 15rem;
            left: 0 !important;
            position: static !important;
            margin: 0 auto;
        }

        #star {
            background-color: rgba(246, 166, 9, .28);
            border: 1px solid var(--op-border);
            border-radius: 8px;
            height: 40px;
            width: 40px;
        }

        @media (max-width: 767px) {
            .two-cards {
                grid-template-columns: 1fr;
            }

            .op-rb {
                padding-top: 5rem;
            }
        }
    </style>
    <section class="resume-bulk op-rb">
        <div class="heading-resume">
            <div class="op-rb-head op-anim" style="animation-delay:.02s">
                <h2>Resume Matching</h2>
                <p>Upload a job description and multiple resumes to analyse the best matches.</p>
            </div>

            <form id="matchingForm" action="{{ url('multiple_resume_matching_partner') }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                <div class="two-cards">
                    {{-- ---------- JD card ---------- --}}
                    <div class="first-card op-anim" style="animation-delay:.08s">
                        <img src="{{ url('assets/resumeparsingassets/img/cv-1.png') }}" alt="">
                        <h3>Upload Job Description</h3>
                        <div class="resume-upload">
                            <input id="attach" type="file" style="display:none;" accept=".pdf" name="jd">
                            <label for="attach" class="gh-widget-upload"><i class="fa-solid fa-upload"></i> Attach
                                JD</label>
                        </div>
                        <div class="attach-files"></div>
                    </div>

                    {{-- ---------- Resumes card ---------- --}}
                    <div class="second-card op-anim" style="animation-delay:.14s">
                        <img src="{{ url('assets/resumeparsingassets/img/free_cv_upload01.png') }}" alt="">
                        <h3>Upload Multiple Resumes</h3>
                        <div class="cont-multi-files">
                            <div class="resume-upload">
                                <input id="attacher" type="file" name="resumes[]" multiple multiple accept=".pdf"
                                    style="display:none;">
                                <label for="attacher" class="gh-widget-upload"><i class="fa-solid fa-upload"></i> Attach CV
                                    / Resume</label>
                            </div>
                        </div>
                        <div class="attacher-files"></div>
                    </div>
                </div>

                {{-- ---------- job title ---------- --}}
                <div class="op-title-row op-anim" style="animation-delay:.2s">
                    <label for="name">Add Job Title <small>(for tracking your request)</small></label>
                    <input type="text" name="name" id="name" required class="form-control"
                        placeholder="e.g. Senior Java Developer — Q2 batch">
                </div>

                <button type="submit" class="op-submit op-anim" style="animation-delay:.26s">
                    Create Resume Matching Request
                </button>
            </form>
        </div>
    </section>

    {{-- ===================== PROCESSING LOADER ===================== --}}

    <div class="click" id="viewLoader" style="display:none;">
        <div id="carouselExampleAutoplaying" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <h2 class="up">Server is working on your request</h2>
                    <div class="gif">
                        <img src="https://media1.giphy.com/media/3o7btQ0NH6Kl8CxCfK/giphy.gif?cid=6c09b952v30fwzmsv1yy5az6nkb73r8d8rnmcj0epze4h9nd&ep=v1_internal_gif_by_id&rid=giphy.gif&ct=g"
                            alt="" />
                    </div>
                </div>
                <div class="carousel-item">
                    <h2 class="up">Your request is processing in queue</h2>
                    <div class="gif">
                        <img src="https://media.tenor.com/q-zZSTX6jSIAAAAC/mail-download.gif" alt="" />
                    </div>
                </div>
                <div class="carousel-item">
                    <h2 class="up">Till then you can continue your work</h2>
                    <div class="gif">
                        <img src="https://user-images.githubusercontent.com/69011963/137184767-79a13ec7-1bb3-4341-a6da-3a149c9c159a.gif"
                            alt="" />
                    </div>
                </div>
            </div>
        </div>
    </div>



    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://kit.fontawesome.com/66f2518709.js" crossorigin="anonymous"></script>

    <script>
        $('#matchingForm').submit(function(e) {
            e.preventDefault();
            if ($('#attach')[0].files.length == 0) {
                errorMsg("Please select JD");
                return;
            }

            if ($('#attacher')[0].files.length == 0) {
                errorMsg("Please select Resume");
                return;
            }

            $('#viewLoader').fadeIn();
            let formData = new FormData(this);
            $.ajax({
                url: $(this).attr('action'),
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(res) {
                    $('#viewLoader').fadeOut();
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: res.message
                    });
                    $('#matchingForm')[0].reset();
                    $('.attach-files').html('');
                    $('.attacher-files').html('');
                },

                error: function(xhr) {
                    $('#viewLoader').fadeOut();
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: xhr.responseJSON?.message ?? 'Something went wrong.'
                    });
                }
            });
        });
    </script>


    <script>
        var selectedFileCount = 0;
        document.getElementById('attach').addEventListener('change', (e) => handleFileSelect(e, "attach"));
        document.getElementById('attacher').addEventListener('change', (e) => handleFileSelect(e, "attacher"));
        document.getElementById('matchingForm').addEventListener('submit', (e) => handleSubmit(e));
        const fileContainers = {
            attachFiles: document.querySelector('.attach-files'),
            attacherFiles: document.querySelector('.attacher-files')
        }
        const handleSubmit = (e) => {
            if (document.getElementById('attach').files.length === 0 || document.getElementById('attacher').files
                .length == 0) {
                e.preventDefault();
                errorMsg("Select both JD and Resume.")
            }
        }
        const getDislayFileName = (name) => {
            if (name.length < 17) return name
            let displayName = "";
            displayName = name.substring(0, 7);
            displayName += "...";
            displayName += name.substring(name.length - 7, name.length);
            return displayName;
        }
        const getFileBadgeHTML = (name, id) => {
            return `<span style="" class="fileName" id="${id}">
                                ${getDislayFileName(name)}
                                <svg onclick="deleteFile('${id}', '${name}')" class="fileNameClose" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512"><!--!Font Awesome Free 6.5.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.--><path d="M376.6 84.5c11.3-13.6 9.5-33.8-4.1-45.1s-33.8-9.5-45.1 4.1L192 206 56.6 43.5C45.3 29.9 25.1 28.1 11.5 39.4S-3.9 70.9 7.4 84.5L150.3 256 7.4 427.5c-11.3 13.6-9.5 33.8 4.1 45.1s33.8 9.5 45.1-4.1L192 306 327.4 468.5c11.3 13.6 31.5 15.4 45.1 4.1s15.4-31.5 4.1-45.1L233.7 256 376.6 84.5z"/></svg>
                            </span>`
        }

        function handleFileSelect(e, who) {
            let files = (e.target.files);
            fileContainers[who + "Files"].innerHTML = ""

            if (files.length > 10) {
                document.getElementById(who).value = '';
                errorMsg('Select upto 10 files only');
                return;
            }

            for (let i = 0; i < files.length; i++) {
                fileContainers[who + "Files"].innerHTML += getFileBadgeHTML(files[i].name, i + "_" + who);
            }
        }

        function deleteFile(id, name) {
            let input = document.getElementById(id.split("_")[1]);
            let files = input.files;
            let index = +id.split("_")[0];

            const dt = new DataTransfer()

            for (let i = 0; i < files.length; i++) {
                const file = files[i]
                if (name !== file.name) dt.items.add(file)
            }

            input.files = dt.files // Assign the updated list
            document.getElementById(id).remove();
        }
    </script>

@endsection
