@extends('master.master')
@section('title', 'Analyse Job')
@section('content')
<link rel="stylesheet" href="{{ url('assets/resumeparsingassets/header.css') }}">
<section class="resume-bulk">
    <style>
        .fileNameClose{
            width: 10px;
            margin-left: 7px;
            fill: currentColor;
            cursor: pointer;
        }
        .fileName{
            border: 1px solid #ebc687;
            padding: 1px 10px;
            border-radius: 12px;
        }

    </style>
     <style>
        body {
            font-family: "poppins", sans-serif;
        }

        .click {
            /* display: none; */
            /* background-image: url(https://img.lovepik.com/free-png/20210919/lovepik-golden-light-effect-poster-background-elements-png-image_400815479_wh1200.png); */
            height: 450px;
            border: 1px solid rgba(128, 128, 128, 0.342);
            border-radius: 10px;
            width: 50%;
            background-color: white;
            margin: 55px auto;
            box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2),
                0 6px 20px 0 rgba(0, 0, 0, 0.19);
            z-index: 999;
            position:absolute;
            top: 100px;
            left:342px;
        }

        .up {
            color: rgb(100, 110, 107);
            padding: 0.5rem;
            border-radius: 5px;
            border: 1px solid rgba(197, 197, 156, 0);
            text-align: center;
            font-size: 21px;
            margin: 15px auto;
            width: 70%;
        }
        #star {
            background-color: rgba(226, 141, 43, 0.288);
            border: 1px solid rgba(0, 0, 0, 0.199);
            border-radius: 5px;
            height: 40px;
            width: 40px;
        }
    </style>

        <div class="heading-resume">
            <h2>Resume-Matching</h2>
            <div class="two-cards">
                <div class="first-card">
                    <img src="{{ url('assets/resumeparsingassets/img/cv-1.png') }}" alt="">
                    <h3>Upload Job Description</h3>
                    <div class="resume-upload" style="margin-top: -0px">
                    <form id="matchingForm" action="{{ url('multiple_resume_matching_partner') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input id="attach" type="file" style="display: none;"  accept="application/pdf,.pdf" name="jd">
                        <label for="attach" class="gh-widget-upload"><i class="fa-solid fa-upload"></i>Attach JD</label>

                    </div>
                    <div class="attach-files" style="width: 100%;padding-inline:15px;margin-bottom:12px;display:flex; flex-wrap: wrap;gap:10px;align-items:center;">

                        </div>
                </div>
                <div class="second-card">
                    <img src="{{ url('assets/resumeparsingassets/img/free_cv_upload01.png') }}" alt="">
                    <h3>Upload Multiple Resume</h3>
                    <div class="cont-multi-files">
                        <div class="resume-upload" style="margin-top: -0px">
                            <input id="attacher" type="file" id="files" name="resumes[]" multiple style="display: none;" accept="application/pdf,.pdf">
                            <label for="attacher" class="gh-widget-upload"><i class="fa-solid fa-upload"></i>Attach CV/Resume</label>
                        </div>
                    </div>
                    <div class="attacher-files" style="width: 100%;padding-inline:15px;margin-bottom:12px;display:flex; flex-wrap: wrap;gap:10px;align-items:center;">

                    </div>
                </div>
            </div>

            <div class="col-md-11" style="margin-left: -35px;margin-bottom: 11px;">
                <label for="" style="color: #d76c0e;font-weight: 600;">Add Job Title<small style="font-size:10px">(For tracking your request)</small>:</label>
                <input type="text" name="name" id="name" required class="form-control" style="width: 104%;">
            </div>

            <button class="btn btn-primary col-md-12">Create Resume Matching Request</button></form>
        </div>
</section>

    <div class="click" id="viewLoader" style="padding: 0.7rem;display:none;">
        <div
            id="carouselExampleAutoplaying"
            class="carousel slide"
            data-bs-ride="carousel"
        >
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <h2 class="up">Server is working on your request</h2>
                    <div class="gif">
                        <img
                            style="
                                height: 15rem;
                                position: relative;
                                left: 170px;
                            "
                            src="https://media1.giphy.com/media/3o7btQ0NH6Kl8CxCfK/giphy.gif?cid=6c09b952v30fwzmsv1yy5az6nkb73r8d8rnmcj0epze4h9nd&ep=v1_internal_gif_by_id&rid=giphy.gif&ct=g"
                            alt=""
                        />
                    </div>
                </div>
                <div class="carousel-item">
                    <h2 class="up">Your request is Processing in Queue</h2>
                    <div class="gif">
                        <img
                            style="
                                height: 15rem;
                                position: relative;
                                left: 210px;
                            "
                            src="https://media.tenor.com/q-zZSTX6jSIAAAAC/mail-download.gif"
                            alt=""
                        />
                    </div>
                </div>
                `
                <div class="carousel-item">
                    <h2 class="up">Till than you can continue your work</h2>
                    <div class="gif">
                        <img
                            style="
                                height: 15rem;
                                position: relative;
                                left: 180px;
                                top: 30px;
                            "
                            src="https://user-images.githubusercontent.com/69011963/137184767-79a13ec7-1bb3-4341-a6da-3a149c9c159a.gif"
                            alt=""
                        />
                    </div>
                </div>
            </div>
        </div>
    </div>


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://kit.fontawesome.com/d31220f8d2.js" crossorigin="anonymous"></script>
<script>

    function viewModal(){
        document.querySelector('#viewLoader').style.display="block";
    }

    var selectedFileCount = 0;

    document.getElementById('attach').addEventListener('change', (e) => handleFileSelect(e, "attach"));
    document.getElementById('attacher').addEventListener('change', (e) => handleFileSelect(e, "attacher"));
    document.getElementById('matchingForm').addEventListener('submit', (e) => handleSubmit(e));

    const fileContainers = {
        attachFiles : document.querySelector('.attach-files'),
        attacherFiles : document.querySelector('.attacher-files')
    }

    const handleSubmit = (e) => {
        if(document.getElementById('attach').files.length === 0 || document.getElementById('attacher').files.length == 0){
            e.preventDefault();
            errorMsg("Select both JD and Resume.")
        }
    }
    const getDislayFileName = (name) => {

        if(name.length < 17) return name
        let displayName = "";

        displayName = name.substring(0, 7);
        displayName += "...";
        displayName += name.substring(name.length - 7,name.length );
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

        if(files.length > 10 ) {
            document.getElementById(who).value = '';
            errorMsg('Select upto 10 files only'); return;
        }


        for (let i = 0; i < files.length; i++){
            fileContainers[who + "Files"].innerHTML += getFileBadgeHTML(files[i].name, i + "_" + who);
        }
    }
    function deleteFile(id, name){
        let input = document.getElementById(id.split("_")[1]);
        let files = input.files;
        let index = +id.split("_")[0];

        const dt = new DataTransfer()

        for (let i = 0; i < files.length; i++) {
            const file = files[i]
            if (name !== file.name) dt.items.add(file)
        }

        input.files = dt.files // Assign the updates list
        document.getElementById(id).remove();

    }
</script>
@endsection
