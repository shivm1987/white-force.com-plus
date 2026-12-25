<div>
  <!-- <link
    href="https://fonts.googleapis.com/css2?family=Noto+Sans+KR:wght@100;300;400;500;700;900&display=swap"
    rel="stylesheet"
  />

  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/brands.min.css"
    integrity="sha512-8RxmFOVaKQe/xtg6lbscU9DU0IRhURWEuiI0tXevv+lXbAHfkpamD4VKFQRto9WgfOJDwOZ74c/s9Yesv3VvIQ=="
    crossorigin="anonymous"
    referrerpolicy="no-referrer"
  /> -->

  <style>
    table {
      width: 100%;
      table-layout: fixed;
      border-spacing: 12px;
    }
    tbody,
    tr {
      width: 100%;
    }
    table tr td {
      max-width: 60mm;
      text-wrap: wrap;
      border: 15px solid #ffd91e;
      border-radius: 7px;
    }
    #photo p {
      margin: 0 !important;
      font-size: 15px;
    }

    #photo {
      width: 100%;
      font-family: "Noto Sans KR", sans-serif;
      height: 297mm;
      color: #1d1d1d;
    }

    #photo h4 {
      font-size: 18px;
      margin-block: 0;
    }

    #photo table {
      border-collapse: collapse;
      width: 100%;
    }

    #photo th,
    #photo td {
      padding: 10px 0px 10px 40px;
      text-align: left;
      /* border-bottom: 1px solid #c7c7c7; */
      /* white-space: nowrap; */
      overflow: hidden;
      text-overflow: ellipsis;
    }

    #photo tr {
      cursor: grab;
    }

    #photo th {
      resize: horizontal;
      /* Makes the cell resizable */
    }

    #photo th::-webkit-resizer {
      background-color: transparent;
      padding: 20px;
    }

    #photo thead tr {
      cursor: auto;
      /* Disable dragging on the header row */
    }

    #photo .topDiv {
      /* background: #0039ff0d; */
      /* background: linear-gradient(to right, #2657eb, #de6161); */
      width: 100%;
      margin-bottom: 20px;
      /* height: 480px; */
      text-align: center;
    }

    #photo .topDiv img {
      /* padding-top: 62px; */
      width: 85px;
      height: auto;
    }

    #photo .topDiv h5 {
      margin-block: 8px;
      font-size: 20px;
      color: #023e8a;
      font-weight: bold;
      letter-spacing: 0.4px;
    }

    #photo .topDiv p {
      font-size: 16px;
      /* color: white; */
      font-weight: 300;
      letter-spacing: 0.4px;
    }

    #photo .bottomDiv {
      position: relative;
      /* top: 196px;
        left: 0;
        right: 0; */
      /* background: #fcfcfd; */
      width: 95%;
      /* height: 570px; */
      margin: auto;
      border-radius: 10px;
    }

    #photo .footerDiv {
      /* position: absolute; */
      width: 100%;
      /* bottom: 33px; */
      /* left: 0; */
      /* right: 0; */
      text-align: center;
    }

    #photo .footerDiv a {
      text-decoration: none;
      color: #023e8a;
      font-weight: bold;
    }

    #photo .footerDiv p {
      text-decoration: none;
      color: #838383;
      font-weight: normal;
    }
  </style>
  <style>
    #photo .sideIcon {
      position: absolute;
      right: -15%;
      top: -32px;
      /* top: -15px; */
      /* height: 100%; */
      border-radius: 50%;
      width: 100px;
      display: grid;
      place-content: center;
      padding: 14px;
      background-color: #ffe9d0;
      aspect-ratio: 1 / 1;
    }

    #photo .sideIcon svg {
      height: 2em !important;
    }

    #photo svg {
      /* height: 2em !important;
            width: 2em !important; */
      color: #a28101a3;
    }

    #photo .card {
      position: relative;
      height: 81px;
      width: 67mm;
      overflow: hidden;
      /* display: flex;
      flex-direction: column;
      justify-content: space-around; */
      box-shadow: none !important;
      background: white;
      z-index: 99999;
      margin: 0;
    }
  </style>
  <style>
    #photo .card:nth-child(2n) .sideIcon svg {
      transform: translateX(12px);
    }
    #photo .card:nth-child(2n + 1) {
      /* width: 46% !important;
        flex-grow: 1; */

      padding: 8px 90px 8px 24px !important;
    }

    #photo .card:nth-child(2n) {
      padding: 8px 24px 8px 90px !important;

      /* text-align: right; */
    }

    #photo .card:nth-child(2n) .sideIcon {
      right: 78%;
    }
  </style>

  <!-- <div
    id="loader-container-batch-header"
    style="
      display: none;
      position: absolute;
      inset: 0;
      justify-content: center;
      align-items: center;
      z-index: 9999;
    "
  >
    <div
      id="loader"
      style="
        position: fixed;
        top: 39%;
        right: 33%;
        padding: 12px;
        border-radius: 7px;
        backdrop-filter: blur(20px);
        background: #ec8a6045;
      "
    >
      <h5 style="text-align: center">
        <img
          src="{{ url('assets/images/agif.gif') }}"
          height="100px"
          width="100px"
        /><br />
        <h4 style="text-align: center; color: #fcfcfc">
          Generating Batch Header. <br />
          Please Wait...
        </h4>
      </h5>
    </div> 
  </div> -->
  <!-- <div class="modal-header custom-modal-header">
    <div class="col-sm-12">
      <h3>Batch Header</h3>
      <small>New Batch Header for Candidate</small>
    </div>
  </div> -->
  <div
    class="modal-body custom-modal-body"
    style="max-width: 716px;"
  >
    <div class="body p-3">
      <div
        style="
          width: max-content;
          transform: scale(1);
          transform-origin: 0 0;
          margin-inline: auto;
          max-height: calc(297mm * 0.86);
        "
        class="parent"
      >
        <div
          class="batch-header"
          style="
            width: 100%;
            height: max-content;
            position: relative;
            background: #ffd91e; /*  background: linear-gradient(to right, #6187de23, #6187de); */
            padding-block: 15px;
          "
          id="photo"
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
            <table
              class="container mx-auto p-2 h-full"
              style="display: flex; gap: 15px; flex-wrap: wrap"
            >
              <tbody>
                <tr>
                  <td class="card p-2 px-4 bg-white rounded">
                    <h4>Name -</h4>
                    <p>{{ ucwords($candidate->name) }}</p>
                    <div class="sideIcon">
                      <i class="fa-solid fa-user"></i>
                    </div>
                  </td>
                  <td class="card p-2 px-4 bg-white rounded">
                    <h4>Sourced For -</h4>
                    <p>{{ ucwords($position->position_name) }}</p>
                    <div class="sideIcon">
                      <i class="fa-solid fa-user-tie"></i>
                    </div>
                  </td>
                </tr>
                <tr>
                  <td class="card p-2 px-4 bg-white rounded">
                    <h4>Current Location -</h4>
                    <p>{{ ucwords($candidate->current_location) }}</p>
                    <div class="sideIcon">
                      <i class="fa-solid fa-location-crosshairs"></i>
                    </div>
                  </td>
                  <td class="card p-2 px-4 bg-white rounded">
                    <h4>Age -</h4>
                    <p>
                      {{ \Carbon\Carbon::parse($candidate->date_of_birth)->age }}
                      Years
                    </p>
                    <div class="sideIcon">
                      <i class="fa-solid fa-hashtag"></i>
                    </div>
                  </td>
                </tr>
                <tr>
                  <td class="card p-2 px-4 bg-white rounded">
                    <h4>Language -</h4>
                    <p>{{ ucwords($candidate->languages) }}</p>
                    <div class="sideIcon">
                      <i class="fa-solid fa-language"></i>
                    </div>
                  </td>
                  <td class="card p-2 px-4 bg-white rounded">
                    <h4>Gender -</h4>
                    <p>{{ ucwords($candidate->gender) }}</p>
                    <div class="sideIcon">
                      <i class="fa-solid fa-venus-mars"></i>
                    </div>
                  </td>
                </tr>
                <tr>
                  <td class="card p-2 px-4 bg-white rounded">
                    <h4>Current Company -</h4>
                    <p>{{ ucwords($candidate->current_company) }}</p>
                    <div class="sideIcon">
                      <i class="fa-solid fa-building"></i>
                    </div>
                  </td>
                  <td class="card p-2 px-4 bg-white rounded">
                    <h4>Position -</h4>
                    <p>{{ ucwords($candidate->current_company) }}</p>
                    <div class="sideIcon">
                      <i class="fa-regular fa-building"></i>
                    </div>
                  </td>
                </tr>
                <tr>
                  <td class="card p-2 px-4 bg-white rounded">
                    <h4>Current Salary -</h4>
                    <p>{{ ucwords($candidate->current_salary) }}</p>
                    <div class="sideIcon">
                      <i class="fa-solid fa-indian-rupee-sign"></i>
                    </div>
                  </td>
                  <td class="card p-2 px-4 bg-white rounded">
                    <h4>Expected Salary -</h4>
                    <p>{{ ucwords($candidate->expected_salary) }}</p>
                    <div class="sideIcon">
                      <i class="fa-solid fa-indian-rupee-sign"></i>
                    </div>
                  </td>
                </tr>
                <tr>
                  <td class="card p-2 px-4 bg-white rounded">
                    <h4>Total Experience -</h4>
                    <p>{{ ucwords($candidate->total_experience) }} Years</p>
                    <div class="sideIcon">
                      <i class="fa-solid fa-quote-left"></i>
                    </div>
                  </td>
                  <td class="card p-2 px-4 bg-white rounded">
                    <h4>Notice Period -</h4>
                    <p>{{ ucwords($candidate->notice_period) }} Days</p>
                    <div class="sideIcon">
                      <i class="fa-solid fa-calendar-days"></i>
                    </div>
                  </td>
                </tr>
                <tr>
                  <td class="card p-2 px-4 bg-white rounded">
                    <h4>Degree -</h4>
                    <p>{{ ucwords($candidate->highest_qualification) }}</p>
                    <div class="sideIcon">
                      <i class="fa-solid fa-building-un"></i>
                    </div>
                  </td>
                  <td class="card p-2 px-4 bg-white rounded">
                    <h4>Year of Graduation -</h4>
                    <p>
                      in {{ ucwords($candidate->highest_qualification_year) }}
                    </p>
                    <div class="sideIcon">
                      <i class="fa-regular fa-calendar"></i>
                    </div>
                  </td>
                </tr>
                <tr>
                  <td class="card p-2 px-4 bg-white rounded">
                    <h4>Recruiter Rating -</h4>
                    <p>
                      <i class="fa-regular fa-star" style="font-size: 20px"></i>
                      <i class="fa-regular fa-star" style="font-size: 20px"></i>
                      <i class="fa-regular fa-star" style="font-size: 20px"></i>
                      <i class="fa-regular fa-star" style="font-size: 20px"></i>
                      <i class="fa-regular fa-star" style="font-size: 20px"></i>
                    </p>

                    <div class="sideIcon">
                      <i class="fa-solid fa-fingerprint"></i>
                    </div>
                  </td>
                  <td class="card p-2 px-4 bg-white rounded">
                    <h4>AI Rating -</h4>
                    <p>
                      <i
                        class="fa-solid fa-star-of-david"
                        style="font-size: 20px"
                      ></i>
                      <i
                        class="fa-solid fa-star-of-david"
                        style="font-size: 20px"
                      ></i>
                      <i
                        class="fa-solid fa-star-of-david"
                        style="font-size: 20px"
                      ></i>
                      <i
                        class="fa-solid fa-star-of-david"
                        style="font-size: 20px"
                      ></i>
                      <i
                        class="fa-solid fa-star-of-david"
                        style="font-size: 20px"
                      ></i>
                    </p>
                    <div class="sideIcon">
                      <i class="fa-solid fa-robot"></i>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>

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
      </div>
    </div>
  </div>

  <!-- <script
    src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/js/all.min.js"
    integrity="sha512-GWzVrcGlo0TxTRvz9ttioyYJ+Wwk9Ck0G81D+eO63BaqHaJ3YZX9wuqjwgfcV/MrB2PhaVX9DkYVhbFpStnqpQ=="
    crossorigin="anonymous"
    referrerpolicy="no-referrer"
  ></script> -->
</div>
</div>
