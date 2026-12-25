<div class="modal-header custom-modal-header">
    <div class="col-sm-12">
        <h3>Position Poster</h3>
        <small>Create Poster of created jobs.</small>
    </div>
</div>

<div class="modal-body custom-modal-body p-3" id="modal-body">
    <style>
        @import url("https://fonts.googleapis.com/css2?family=Rubik:wght@600&display=swap");
        @import url("https://fonts.googleapis.com/css2?family=Preahvihear&display=swap");
        @import url("https://fonts.googleapis.com/css2?family=Poppins:wght@300;500&display=swap");

        .template1 p {
            /* font-family: 'Rubik', sans-serif; */
            font-family: "Poppins", sans-serif;
            font-weight: 500;
        }

        .template1 .h3 {
            font-family: "Preahvihear", sans-serif;
        }
    </style>
    <style>
        .template2 * {
            color: white;
            text-align: right;
        }

        .template2 p {
            font-family: "Poppins", sans-serif;
            font-weight: light;
        }
    </style>
    <style>
        .template3 * {
            color: #0b0b2f;
        }
    </style>
    <style>
        @import url("https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;800&display=swap");

        .template4 * {
            color: #cbcdc9;
            text-align: right;
            font-family: "Lexend", sans-serif;
            font-weight: 400;
        }
    </style>
    <style>
        /* Flexbox */
        .flex {
            display: flex;
        }

        .flex-grow {
            flex-grow: 1;
        }

        .flex-shrink {
            flex-shrink: 1;
        }

        .flex-col {
            flex-direction: column;
        }

        .flex-row {
            flex-direction: row;
        }

        .justify-start {
            justify-content: flex-start;
        }

        .justify-end {
            justify-content: flex-end;
        }

        .items-center {
            align-items: center;
        }

        p {
            margin-bottom: 3px !important;
        }

        /* Padding and Margin */
        .p-3 {
            padding: 0.75rem;
        }

        .px-3 {
            padding-inline: 0.75rem;
        }

        .py-3 {
            padding-block: 0.75rem;
        }

        .m-2 {
            margin: 0.5rem;
        }

        .mx-2 {
            margin-inline: 0.5rem;
        }

        .my-2 {
            margin-top: 0.5rem;
            margin-bottom: 0.5rem;
        }

        /* Font */
        .font-bold {
            font-weight: bold;
        }

        .font-semibold {
            font-weight: 700;
        }

        .font-italic {
            font-style: italic;
        }

        .text-2xl {
            font-size: 1.75rem;
        }

        .text-xl {
            font-size: 1.5rem;
        }

        .text-base {
            font-size: 1rem;
        }

        .text-right {
            text-align: right;
        }

        .tracking-wider {
            letter-spacing: 0.05em;
        }

        /* Border */
        .border {
            border-width: 1px;
            border-style: solid;
        }

        .rounded {
            border-radius: 0.25rem;
        }

        /* Positioning */
        .relative {
            position: relative;
        }

        .absolute {
            position: absolute;
        }

        .top-0 {
            top: 0;
        }

        .right-0 {
            right: 0;
        }

        .bottom-0 {
            bottom: 0;
        }

        .left-0 {
            left: 0;
        }

        /* Width and Height */
        .w-max {
            width: max-content;
        }

        .h-full {
            height: 100%;
        }

        .min-h-\[500px\] {
            min-height: 500px !important;
        }

        .h-\[500px\] {
            height: 500px !important;
        }

        /* Top position styles */
        .top-\[130px\] {
            top: 130px;
        }

        .top-\[220px\] {
            top: 200px;
        }

        .top-\[190px\] {
            top: 190px;
        }

        .top-\[270px\] {
            top: 270px;
        }

        .top-\[145px\] {
            top: 145px;
        }

        .top-\[150px\] {
            top: 150px;
        }

        .top-\[155px\] {
            top: 155px;
        }

        .top-\[120px\] {
            top: 120px;
        }

        .top-\[30px\] {
            top: 30px;
        }

        .bottom-\[20px\] {
            bottom: 20px;
        }

        .bottom-\[25px\] {
            bottom: 25px;
        }

        .bottom-\[45px\] {
            bottom: 45px;
        }

        .bottom-\[30px\] {
            bottom: 30px;
        }

        .bottom-\[130px\] {
            bottom: 130px;
        }

        /* Right position styles */
        .right-\[0px\] {
            right: 0;
        }

        .right-\[30px\] {
            right: 30px;
        }

        .right-\[25px\] {
            right: 25px;
        }

        .right-\[45px\] {
            right: 45px;
        }

        .w-\[53\%\] {
            width: 53%;
        }

        .right-0 {
            right: 0;
        }

        /* Left position styles */
        .left-\[20px\] {
            left: 20px;
        }

        .left-\[25px\] {
            left: 25px;
        }

        .left-0 {
            left: 0;
        }

        /* Background and Colors */
        .bg-black {
            background-color: #000;
        }

        .text-white {
            color: #fff;
        }

        /* Cursor */
        .cursor-pointer {
            cursor: pointer;
        }

        /* Grid */
        .grid {
            display: grid;
        }

        .grid-cols-2 {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .gap-3 {
            gap: 0.75rem;
        }

        /* Other */
        .object-contain {
            object-fit: contain;
        }

        .overflow-hidden {
            overflow: hidden;
        }

        /* Additional Styles for Specific Elements */
        /* Styles for template1 */
        #template1_position {
            position: absolute;
            top: 135px;
            /* left: 20px; */
            font-weight: bold;
            font-size: 2.2rem;
        }

        .skill {
            margin-top: 0.5rem;
        }

        .skill p {
            margin-bottom: 0.25rem;
        }

        /* Styles for template2 */
        .template2 h3 {
            position: absolute;
            top: 127px;
            left: 10px;
            font-weight: bold;
            font-size: 2.2rem;
            font-style: italic;
            text-align: right;
            margin-right: 2rem;
        }

        /* Styles for template3 */
        .template3 h3 {
            position: absolute;
            top: 190px;
            left: 25px;
            font-weight: bold;
            font-size: 1.5rem;
            width: 100%;
            letter-spacing: wider;
        }
    </style>
    <style>
        [class*='template'],
        [class*='template'] * {
            transition: all 0.25s linear;
        }

        [class*='template'] .download {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -40%);
            opacity: 0;
            z-index: 999;
        }

        [class*='template'] {
            border-radius: 0px;
            scale: 1;
            overflow: hidden;
        }

        [class*='template']:hover {
            scale: 0.98;
            transform: translateY(-4px);
            box-shadow: 5px 5px 20px -7px black;
            border-radius: 7px;
        }

        [class*='template']:hover .download {
            opacity: 1;
            transform: translate(-50%, -50%);

        }
    </style>
    <div>
        <div class="p-2 rounded border flex flex-wrap gap-3 border-black">
            <div style="margin-left: auto; margin-right: auto; width: max-content; position: relative; height: 500px; min-height: 500px; cursor: pointer;"
                class="template4">
                <span onclick="downloadImage(0)" class="btn btn-primary download">Download</span>
                <img src="{{ url('poster_images/template4.png') }}" alt=""
                    style="object-fit: contain; height: 100%; width: max-content;">
                <div style="position: absolute; right: 0; top: 0; width: 53%; padding: 0.75rem; height: 100%;"
                    class="details">
                    <h3 id="template1_position"
                        style="position: absolute; top: 135px; right: 0px;width:100%; text-align: center; font-weight: bold; font-size: 30px; letter-spacing: wider;">
                        {{ implode(' ', array_slice(explode(' ', $position->position_name), 0, 3)) }}
                    </h3>
                    <div
                        style="padding: 0.75rem; position: absolute; top: 200px; font-weight: bold; font-size: 15px; right: 0; width: 95%; padding-right: 30px;">
                        <p>Location - {{ $position->city }}</p>
                        <p>Salary - Upto {{ $position->max_salary }}</p>
                        <p>Experience - {{ $position->min_year_exp }} to {{ $position->max_year_exp }} yrs</p>
                        <p>Skills - {{ implode(', ', array_slice(explode(',', $position->skill_set), 0, 5)) }}</p>

                    </div>
                    <div class="contact"
                        style="position: absolute; bottom: 45px; font-size: 14px; font-weight: bold; right: 45px;">
                        <p>{{ explode(' ', $position->contact_person_name)[0] }} - {{ Auth::user()->contact ?? '' }}</p>
                        <p>{{ Auth::user()->email ?? '' }}</p>
                    </div>
                </div>
            </div>
            <div class="template3"
                style="margin-left: auto; margin-right: auto; width: max-content; position: relative; min-height: 500px; height: 500px; cursor: pointer;">
                <span onclick="downloadImage(1)" class="btn btn-primary download">Download</span>
                <img src="{{ url('poster_images/template3.png') }}" alt=""
                    style="object-fit: contain; height: 100%; width: max-content;">
                <div style="position: absolute; left: 0; top: 0; width: 55%; padding: 0.75rem; height: 100%;">
                    <h3>
                        {{ implode(' ', array_slice(explode(' ', $position->position_name), 0, 3)) }}
                    </h3>
                    <div style="position: absolute; top: 260px; font-weight: bold; font-size: 15px; left: 25px;"
                        class="jd">
                        <p>Location - {{ $position->city }}</p>
                        <p>Salary - {{ $position->max_salary }}</p>
                        <p>Experience - {{ $position->min_year_exp }} to {{ $position->max_year_exp }} yrs</p>
                    </div>
                    <div style="position: absolute; top: 430px; font-size: 14px; font-weight: bold; left: 15px;"
                        class="contact">
                        <p>{{ Auth::user()->email ?? '' }}</p>
                        <p>{{ Auth::user()->contact ?? '' }}</p>
                    </div>
                </div>
            </div>
            <div class="template2"
                style="margin-left: auto; margin-right: auto; width: max-content; position: relative; min-height: 500px; height: 500px; cursor: pointer;">
                <span onclick="downloadImage(2)" class="btn btn-primary download">Download</span>
                <img src="{{ url('poster_images/template2.png') }}" alt=""
                    style="object-fit: contain; height: 100%; width: max-content;" />
                <div style="position: absolute; right: 0; top: 0; width: 53%; padding: 0.75rem; height: 100%;">
                    <h3
                        style="position: absolute; top: 120px; right: 0px; font-weight: bold; font-size: 35px; font-style: italic; text-align: right; margin-right: 20px;">
                        {{ implode(' ', array_slice(explode(' ', $position->position_name), 0, 3)) }}
                    </h3>
                    <div style="position: absolute; top: 270px; text-align: right; font-size: 15px; right: 25px;"
                        class="jd">
                        <p>Location - {{ $position->city }}</p>
                        <p>Salary - Upto {{ $position->max_salary }}</p>
                        <p>Remote Job - {{ $position->is_remote_work == '0' ? 'No' : 'Yes' }}</p>
                    </div>
                    <div style="position: absolute; top: 430px; font-size: 12px; right: 25px;" class="contact">
                        <p>{{ Auth::user()->email ?? '' }}</p>
                        <p>{{ Auth::user()->contact ?? '' }}</p>
                    </div>
                </div>
            </div>
            <div class="template1"
                style="margin-left: auto; margin-right: auto; width: max-content; position: relative; min-height: 500px; height: 500px; cursor: pointer;">
                <span onclick="downloadImage(3)" class="btn btn-primary download">Download</span>
                <img src="{{ url('poster_images/template1.png') }}" alt=""
                    style="object-fit: contain; height: 100%; width: max-content;">
                <div style="position: absolute; right: 0; top: 0; width: 53%; padding: 0.75rem; height: 100%;">
                    <h3 style="position: absolute; top: 150px; left: 20px; font-weight: bold; font-size: 30px;">
                        {{ implode(' ', array_slice(explode(' ', $position->position_name), 0, 3)) }}
                    </h3>
                    <div style="position: absolute; left: 25px; font-size: 15px; top: 240px;" class="jd">
                        <p><b>Location</b> - {{ $position->city }}</p>
                        <p><b>Salary</b> - {{ $position->max_salary }}</p>
                        <p><b>Experience</b> - {{ $position->min_year_exp }}+ years</p>
                        <p><b>Skills</b> -{{ implode(', ', array_slice(explode(',', $position->skill_set), 0, 5)) }}
                        </p>
                    </div>
                    <div style="position: absolute; top: 430px; font-size: 14px; left: 25px;" class="contact">
                        <p>{{ Auth::user()->email ?? '' }}</p>
                        <p>{{ Auth::user()->contact ?? '' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <script src="https://elevenstechwebtutorials.com/demo/jquery/convert-html-to-image-using-jquery/js/html2canvas.js">
    </script>

    <script>
        function downloadImage(index) {
            const templates = document.querySelectorAll("[class*='template']");

            html2canvas(templates[index]).then((canvas) => {
                console.log("running this");
                var imgString = canvas.toDataURL("image/png");
                var a = document.createElement("a");
                a.href = imgString;
                a.download = "{{$position->position_name}}.png";
                document.body.appendChild(a);
                a.click();
                document.body.removeChild(a);
            });
        }
    </script>
</div>
