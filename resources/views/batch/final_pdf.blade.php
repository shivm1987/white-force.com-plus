<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>White Force Batch Header</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Noto+Sans+KR:wght@100;300;400;500;700;900&display=swap"
      rel="stylesheet"
    />

    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/brands.min.css"
      integrity="sha512-8RxmFOVaKQe/xtg6lbscU9DU0IRhURWEuiI0tXevv+lXbAHfkpamD4VKFQRto9WgfOJDwOZ74c/s9Yesv3VvIQ=="
      crossorigin="anonymous"
      referrerpolicy="no-referrer"
    />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
      crossorigin="anonymous"
    />
    <style>
      * {
        padding: 0;
        margin: 0;
      }
      p {
        margin: 0 !important;
        font-size: 15px;
      }
      body {
        width: 100%;
        font-family: "Noto Sans KR", sans-serif;
        height: 297mm;
        color: #1d1d1d;
      }
      h4 {
        font-size: 18px;
        margin-bottom: 0;
      }
      table {
        border-collapse: collapse;
        width: 100%;
      }

      th,
      td {
        padding: 10px 0px 10px 40px;
        text-align: left;
        /* border-bottom: 1px solid #c7c7c7; */
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
      }

      tr {
        cursor: grab;
      }

      th {
        resize: horizontal;
        /* Makes the cell resizable */
      }

      th::-webkit-resizer {
        background-color: transparent;
        padding: 20px;
      }

      thead tr {
        cursor: auto;
        /* Disable dragging on the header row */
      }

      .topDiv {
        /* background: #0039ff0d; */
        /* background: linear-gradient(to right, #2657eb, #de6161); */
        width: 100%;
        height: 480px;
        text-align: center;
      }

      .topDiv img {
        padding-top: 62px;
        width: 85px;
        height: auto;
      }

      .topDiv h5 {
        margin-top: 8px;
        font-size: 20px;
        color: #023e8a;
        font-weight: bold;
        letter-spacing: 0.4px;
      }

      .topDiv p {
        font-size: 16px;
        /* color: white; */
        font-weight: 300;
        letter-spacing: 0.4px;
      }

      .bottomDiv {
        position: absolute;
        top: 196px;
        left: 0;
        right: 0;
        /* background: #fcfcfd; */
        width: 92%;
        /* height: 570px; */
        margin: auto;
        border-radius: 10px;
        /* box-shadow: rgba(100, 100, 111, 0.2) 0px 7px 29px 0px; */
      }

      .footerDiv {
        position: absolute;
        width: 100%;
        bottom: 33px;
        left: 0;
        right: 0;
        text-align: center;
      }

      .footerDiv a {
        text-decoration: none;
        color: #023e8a;
        font-weight: bold;
      }

      .footerDiv p {
        text-decoration: none;
        color: #838383;
        font-weight: normal;
      }
    </style>
    <style>
      .sideIcon {
        position: absolute;
        right: -14px;
        top: -7px;
        /* top: -15px; */
        /* height: 100%; */
        border-radius: 50%;
        width: 100px;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 14px;
        background-color: #ffd2a042;
        /* aspect-ratio: 1 / 1; */
        height: 100px;
      }
      svg {
        scale: 2.5;
        color: #a28101a3;
      }
      .card {
        margin: 7px;
        height: 81px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        justify-content: space-around;
        box-shadow: rgb(50 50 93 / 0%) 0px 30px 60px -12px inset,
          rgb(0 0 0 / 29%) 0px 18px 36px -18px inset;
      }
    </style>
    <style>
      .card:nth-child(2n + 1) {
        width: 46% !important;
        flex-grow: 1;

        padding: 8px 90px 8px 24px !important;
      }
      .card:nth-child(2n) {
        padding: 8px 24px 8px 90px !important;

        /* text-align: right; */
      }
      .card:nth-child(2n) .sideIcon {
        left: -14px;
      }
    </style>
  </head>
  <body>
    @php
        $formatter = new NumberFormatter('en_IN', NumberFormatter::CURRENCY);            
    @endphp
    <div
      style="
        width: 100%;
        height: 100%;
        margin: 0 auto;
        box-shadow: rgba(100, 100, 111, 0.2) 0px 7px 29px 0px;
        position: relative;
        /* background: linear-gradient(to right, #eef2f3, #ffd30057); */
        background: linear-gradient(to right, #eef2f3, #ffd300);
      "
    >
      <div class="topDiv">
        <img
          src="https://white-force.com/plus/login_page/images/whiteforcelogo_portrait_color.png"
          alt=""
        />
        <h5><b>Candidate Resume</b></h5>
        <p style="margin-top: 0px">
          &#169; White Force Outsouricng Private Limited
        </p>
      </div>
      <div class="bottomDiv">
        <div
          class="container mx-auto p-2 h-full"
          style="display: flex; flex-wrap: wrap"
        >
          <div class="card p-2 px-4 bg-white rounded">
            <h4>Name -</h4>
            <p>{{ ucwords($candidate->name ?? '-') }}</p>
            <div class="sideIcon">
              <img
                style="height: 40px; width: 40px"
                src="https://white-force.com/plus/batch-header-icons/user.png"
              />
            </div>
          </div>
          <div class="card p-2 px-4 bg-white rounded" style="width: 50%">
            <h4>Sourced For -</h4>
            <p>{{ ucwords($candidate->position ?? '-') }}</p>
            <div class="sideIcon">
              <img
                style="height: 40px; width: 40px"
                src="https://white-force.com/plus/batch-header-icons/user-tie.png"
              />
            </div>
          </div>
          <div class="card p-2 px-4 bg-white rounded">
            <h4>Current Location -</h4>
            <p>{{ ucwords($candidate->current_location ?? '-') }}</p>
            <div class="sideIcon">
              <img
                style="height: 40px; width: 40px"
                src="https://white-force.com/plus/batch-header-icons/location-crosshairs.png"
              />
            </div>
          </div>
          <div class="card p-2 px-4 bg-white rounded" style="width: 50%">
            <h4>Age -</h4>
            <p>{{ \Carbon\Carbon::parse($candidate->date_of_birth)->age }} Years</p>
            <div class="sideIcon">
              <img
                style="height: 40px; width: 40px"
                src="https://white-force.com/plus/batch-header-icons/hashtag.png"
              />
            </div>
          </div>
          <div class="card p-2 px-4 bg-white rounded">
            <h4>Language -</h4>
            <p>{{ ucwords($candidate->languages ?? '-') }}</p>
            <div class="sideIcon">
              <img
                style="height: 40px; width: 40px"
                src="https://white-force.com/plus/batch-header-icons/language.png"
              />
            </div>
          </div>
          <div class="card p-2 px-4 bg-white rounded" style="width: 50%">
            <h4>Gender -</h4>
            <p>{{ ucwords($candidate->gender) }}</p>
            <div class="sideIcon">
              <img
                style="height: 40px; width: 40px"
                src="https://white-force.com/plus/batch-header-icons/venus-mars.png"
              />
            </div>
          </div>
          <div class="card p-2 px-4 bg-white rounded">
            <h4>Current Company -</h4>
            <p>{{ ucwords($candidate->current_company ?? '-') }}</p>
            <div class="sideIcon">
              <img
                style="height: 40px; width: 40px"
                src="https://white-force.com/plus/batch-header-icons/building.png"
              />
            </div>
          </div>
          <div class="card p-2 px-4 bg-white rounded" style="width: 50%">
            <h4>Position -</h4>
            <p>{{ ucwords($candidate->position ?? '-') }}</p>
            <div class="sideIcon">
              <img
                style="height: 40px; width: 40px"
                src="https://white-force.com/plus/batch-header-icons/building.png"
              />
            </div>
          </div>
          <div class="card p-2 px-4 bg-white rounded">
            <h4>Current Salary -</h4>
            <p>{{ explode('.',$formatter->formatCurrency($candidate->current_salary ?? 0, 'INR'))[0] }} PA</p>
            <div class="sideIcon">
              <img
                style="height: 40px; width: 40px"
                src="https://white-force.com/plus/batch-header-icons/indian-rupee-sign.png"
              />
            </div>
          </div>
          <div class="card p-2 px-4 bg-white rounded" style="width: 50%">
            <h4>Expected Salary -</h4>
            <p>{{ explode('.',$formatter->formatCurrency($candidate->expected_salary ?? 0, 'INR'))[0] }} PA</p>
            <div class="sideIcon">
              <img
                style="height: 40px; width: 40px"
                src="https://white-force.com/plus/batch-header-icons/indian-rupee-sign.png"
              />
            </div>
          </div>
          <div class="card p-2 px-4 bg-white rounded">
            <h4>Total Experience -</h4>
            <p>{{ ucwords($candidate->total_experience ?? '-') }}Year{{(float)$candidate->total_experience > 1 ? 's' : ''}}</p>
            <div class="sideIcon">
              <img
                style="height: 40px; width: 40px"
                src="https://white-force.com/plus/batch-header-icons/quote-left.png"
              />
            </div>
          </div>
          <div class="card p-2 px-4 bg-white rounded" style="width: 50%">
            <h4>Notice Period -</h4>
            <p>{{ ucwords($candidate->notice_period ?? '0') }} day{{(int)$candidate->notice_period > 1 ? 's':''}}</p>
            <div class="sideIcon">
              <img
                style="height: 40px; width: 40px"
                src="https://white-force.com/plus/batch-header-icons/calendar-days.png"
              />
            </div>
          </div>
          <div class="card p-2 px-4 bg-white rounded">
            <h4>Degree -</h4>
            <p>{{ ucwords($candidate->highest_qualification ?? '-') }}</p>
            <div class="sideIcon">
              <img
                style="height: 40px; width: 40px"
                src="https://white-force.com/plus/batch-header-icons/building-un.png"
              />
            </div>
          </div>
          <div class="card p-2 px-4 bg-white rounded" style="width: 50%">
            <h4>Year of Graduation -</h4>
            <p>{{ ucwords($candidate->highest_qualification_year ?? '-') }}</p>
            <div class="sideIcon">
              <img
                style="height: 40px; width: 40px"
                src="https://white-force.com/plus/batch-header-icons/calendar.png"
              />
            </div>
          </div>
          <div class="card p-2 px-4 bg-white rounded">
            <h4>Recruiter Rating -</h4>
            <p>
              <img
                src="https://white-force.com/plus/batch-header-icons/star.png"
                style="height: 20px; margin-left: 1px"
              />
              <img
                src="https://white-force.com/plus/batch-header-icons/star.png"
                style="height: 20px; margin-left: 10px"
              />
              <img
                src="https://white-force.com/plus/batch-header-icons/star.png"
                style="height: 20px; margin-left: 10px"
              />
              <img
                src="https://white-force.com/plus/batch-header-icons/star.png"
                style="height: 20px; margin-left: 10px"
              />
              <img
                src="https://white-force.com/plus/batch-header-icons/star.png"
                style="height: 20px; margin-left: 10px"
              />
            </p>

            <div class="sideIcon">
              <img
                style="height: 40px; width: 40px"
                src="https://white-force.com/plus/batch-header-icons/fingerprint.png"
              />
            </div>
          </div>
          <div class="card p-2 px-4 bg-white rounded" style="width: 50%">
            <h4>AI Rating -</h4>
            <p>
              <img
                src="https://white-force.com/plus/batch-header-icons/star.png"
                style="height: 20px; margin-left: 1px"
              />
              <img
                src="https://white-force.com/plus/batch-header-icons/star.png"
                style="height: 20px; margin-left: 10px"
              />
              <img
                src="https://white-force.com/plus/batch-header-icons/star.png"
                style="height: 20px; margin-left: 10px"
              />
              <img
                src="https://white-force.com/plus/batch-header-icons/star.png"
                style="height: 20px; margin-left: 10px"
              />
              <img
                src="https://white-force.com/plus/batch-header-icons/star.png"
                style="height: 20px; margin-left: 10px"
              />
            </p>
            <div class="sideIcon">
              <img
                style="height: 40px; width: 40px"
                src="https://white-force.com/plus/batch-header-icons/robot.png"
              />
            </div>
          </div>
        </div>

        <div align="center">
          <br />
          <p style="color: #838383">
            Note: This AI rating is based on <b>Job Description </b> and
            <b>Candidate Resume </b>.
          </p>
        </div>
      </div>
      <div class="footerDiv">
        <a href="https://www.white-force.com">www.white-force.com</a>
        <p style="margin-top: 0px">
          &#169; White Force Outsouricng Private Limited
        </p>
      </div>
    </div>

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL"
      crossorigin="anonymous"
    ></script>
    <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/js/all.min.js" integrity="sha512-GWzVrcGlo0TxTRvz9ttioyYJ+Wwk9Ck0G81D+eO63BaqHaJ3YZX9wuqjwgfcV/MrB2PhaVX9DkYVhbFpStnqpQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script> -->
  </body>
</html>
