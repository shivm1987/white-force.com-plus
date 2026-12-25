<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>White Force Batch Header</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+KR:wght@100;300;400;500;700;900&display=swap"
        rel="stylesheet" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/brands.min.css"
        integrity="sha512-8RxmFOVaKQe/xtg6lbscU9DU0IRhURWEuiI0tXevv+lXbAHfkpamD4VKFQRto9WgfOJDwOZ74c/s9Yesv3VvIQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous"> -->

    <style>
        table,
        table tr,
        table tr td,
        table tr td p,
        table tr td h4 {
            font-family: "Noto Sans KR", sans-serif !important;
        }

        table,
        table tr,
        table tr td,
        table tr td p {
            font-weight: bold !important;
            color: #141414;
            font-size: 17px
        }
        table tr td p {
            /* border-top: 5px solid white; */
        }
        
        .head {
            font-weight: 300 !important;
            color: #585858;
            font-size: 13px
        }
    </style>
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
            position: relative;
            min-width: 10px;
            background: white;
        }

        table tr td.gap {
            background: #ffd91e;
            width: 20px;
        }

        #photo p {
            margin: 0 !important;
            /* font-size: 15px; */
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

        #photo th>div,
        #photo td>div {
            text-align: left;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        #photo tr {
            cursor: grab;
        }

        #photo th {
            resize: horizontal;
        }

        #photo th::-webkit-resizer {
            background-color: transparent;
            padding: 20px;
        }

        #photo thead tr {
            cursor: auto;
        }

        #photo .topDiv {
            width: 100%;
            margin-bottom: 20px;
            text-align: center;
        }

        #photo .topDiv img {
            width: 85px;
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
            font-weight: 300;
            letter-spacing: 0.4px;
        }

        #photo .bottomDiv {
            position: relative;
            width: 88%;
            margin: auto;
            border-radius: 10px;
        }

        #photo .footerDiv {
            width: 100%;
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
            padding-top: 14px;
            padding-bottom: 14px;
            padding-left: 14px;
            padding-right: 14px;
            width: max-content;
            /* border: 1px solid black; */
            /* text-align: center */
        }

        #photo .sideIcon img {
            height: 40px !important;
        }

        #photo svg {
            /* height: 2em !important;
            width: 2em !important; */
            color: #a28101a3;
        }

        #photo td {
            position: relative;
        }

        #photo td.td {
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
        #photo td:nth-child(2n)>div .sideIcon svg {
            transform: translateX(12px);
        }

        #photo td:nth-child(2n + 1)>div {
            /* width: 46% !important;
        flex-grow: 1; */

            /* padding: 8px 90px 8px 24px !important; */
        }

        #photo td:nth-child(2n)>div {
            /* padding: 8px 24px 8px 90px !important; */

            /* text-align: right; */
        }

        #photo td:nth-child(2n)>div .sideIcon {
            right: 78%;
        }
    </style>
</head>

<body>
    <div class="modal-body custom-modal-body" style="max-width: 716px;">
        @php
            $formatter = new NumberFormatter('en_IN', NumberFormatter::CURRENCY);            
        @endphp
        <div class="body p-3">
            <div style="
          width: 100%;
          transform: scale(1);
          transform-origin: 0 0;
          margin-inline: auto;
          max-height: calc(297mm * 0.86);
        "
                class="parent">
                <div class="batch-header"
                    style="
            width: 100%;
            height: max-content;
            position: relative;
            background: linear-gradient(to right, #fff8d6, #ffd502, #fff8d6);
            padding-top: 15px;
            padding-bottom: 15px;
            height: 100%;
          "
                    id="photo">
                    <div class="topDiv">

                        {{-- <img src="https://white-force.com/plus/logo/whiteforcelogo_portrait_color_dark.png" --}}
                        <img src="https://white-force.com/plus/logo/whiteforcelogo_portrait_white.png"
                            alt="" style="width:85px" />
                        <h5><b>Candidate Resume</b></h5>
                        <p style="margin-top: 0px">
                            &#169; White Force Outsouricng Private Limited
                        </p>
                    </div>
                    <div class="bottomDiv">
                        <table class="mx-auto p-2 h-full">
                            <tbody>
                                <tr>
                                    <td class="td">
                                        <div>
                                            <p class="head" style="width: 100%;border-left:10px solid white;">
                                                Name -
                                            </p>
                                            <p style="color:white;height:10px;font-size:5px;">asdfsdfsafasdf</p>
                                            <p style="width: 100%;border-left:10px solid white">
                                                {{ ucwords($candidate->name ?? '-') }}
                                            </p>

                                        </div>
                                    </td>
                                    <td align="center">
                                        <div class="sideIcon">
                                            <img style="height: 40px;width: 40px;"
                                                src="https://white-force.com/plus/batch-header-icons/user.png" />
                                        </div>
                                    </td>
                                    <td class="gap"></td>

                                    <td align="center">
                                        <div class="sideIcon">
                                            <img style="height: 40px;width: 40px;"
                                                src="https://white-force.com/plus/batch-header-icons/user-tie.png" />
                                        </div>
                                    </td>
                                    <td class="td">
                                        <div>
                                            <p class="head" style="width: 100%;">
                                                Sourced For -
                                            </p>
                                            <p style="color:white;height:10px;font-size:5px;">asdfsdfsafasdf</p>
                                            <p style="width: 100%;">
                                                {{ ucwords($candidate->position ?? '-') }}</p>

                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="5"
                                        style="color: transparent;height:15px; min-height: 10px; background: transparent ">

                                    </td>
                                </tr>
                                <tr>
                                    <td class="td">
                                        <div>
                                            <p class="head" style="width: 100%;border-left:10px solid white;">
                                                Current Location -
                                            </p>
                                            <p style="color:white;height:10px;font-size:5px;">asdfsdfsafasdf</p>
                                            <p style="width: 100%;border-left:10px solid white;">
                                                {{ ucwords($candidate->current_location ?? '-') }}
                                            </p>

                                        </div>
                                    </td>
                                    <td align="center">
                                        <div style="height: 40px;width: 40px;" class="sideIcon">
                                            <img style="height: 40px;width: 40px;"
                                                src="https://white-force.com/plus/batch-header-icons/location-crosshairs.png" />
                                        </div>
                                    </td>
                                    <td class="gap"></td>

                                    <td align="center">
                                        <div style="height: 40px;width: 40px;" class="sideIcon">
                                            <img style="height: 40px;width: 40px;"
                                                src="https://white-force.com/plus/batch-header-icons/hashtag.png" />
                                        </div>
                                    </td>
                                    <td class="td">
                                        <div>
                                            <p class="head" style="width: 100%;">
                                                Age -
                                            </p>
                                            <p style="color:white;height:10px;font-size:5px;">asdfsdfsafasdf</p>
                                            <p style="width: 100%;">
                                                {{ \Carbon\Carbon::parse($candidate->date_of_birth)->age }} Years
                                            </p>

                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="5"
                                        style="color: transparent;height:15px; min-height: 10px; background: transparent ">

                                    </td>
                                </tr>
                                <tr>
                                    <td class="td">
                                        <div>
                                            <p class="head" style="width: 100%;border-left:10px solid white;">
                                                Language -
                                            </p>
                                            <p style="color:white;height:10px;font-size:5px;">asdfsdfsafasdf</p>
                                            <p style="width: 100%;border-left:10px solid white;">
                                                {{ ucwords($candidate->languages ?? '-') }}
                                            </p>

                                        </div>
                                    </td>
                                    <td align="center">
                                        <div class="sideIcon">
                                            <img style="height: 40px;width: 40px;"
                                                src="https://white-force.com/plus/batch-header-icons/language.png" />
                                        </div>
                                    </td>
                                    <td class="gap"></td>

                                    <td align="center">
                                        <div class="sideIcon">
                                            <img style="height: 40px;width: 40px;"
                                                src="https://white-force.com/plus/batch-header-icons/venus-mars.png" />
                                        </div>
                                    </td>
                                    <td class="td">
                                        <div>
                                            <p class="head" style="width: 100%;">
                                                Gender -
                                            </p>
                                            <p style="color:white;height:10px;font-size:5px;">asdfsdfsafasdf</p>
                                            <p style="width: 100%;">
                                                {{ ucwords($candidate->gender) }}</p>

                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="5"
                                        style="color: transparent;height:15px; min-height: 10px; background: transparent ">

                                    </td>
                                </tr>
                                <tr>
                                    <td class="td">
                                        <div>
                                            <p class="head" style="width: 100%;border-left:10px solid white;">
                                                Current Company -
                                            </p>
                                            <p style="color:white;height:10px;font-size:5px;">asdfsdfsafasdf</p>
                                            <p style="width: 100%;border-left:10px solid white;">
                                                {{ ucwords($candidate->current_company ?? '-') }}
                                            </p>

                                        </div>
                                    </td>
                                    <td align="center">
                                        <div class="sideIcon">
                                            <img style="height: 40px;width: 40px;"
                                                src="https://white-force.com/plus/batch-header-icons/building.png" />
                                        </div>
                                    </td>
                                    <td class="gap"></td>

                                    <td align="center">
                                        <div class="sideIcon">
                                            <img style="height: 40px;width: 40px;"
                                                src="https://white-force.com/plus/batch-header-icons/building.png" />
                                        </div>
                                    </td>
                                    <td class="td">
                                        <div>
                                            <p class="head" style="width: 100%;">
                                                Position -
                                            </p>
                                            <p style="color:white;height:10px;font-size:5px;">asdfsdfsafasdf</p>
                                            <p style="width: 100%;">
                                                {{ ucwords($candidate->position ?? '-') }}</p>

                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="5"
                                        style="color: transparent;height:15px; min-height: 10px; background: transparent ">

                                    </td>
                                </tr>
                                <tr>
                                    <td class="td">
                                        <div>
                                            <p class="head" style="width: 100%;border-left:10px solid white;">
                                                Current Salary -
                                            </p>
                                            <p style="color:white;height:10px;font-size:5px;">asdfsdfsafasdf</p>
                                            <p style="width: 100%;border-left:10px solid white;">
                                                {{ explode('.',$formatter->formatCurrency($candidate->current_salary ?? 0, 'INR'))[0] }} PA
                                            </p>

                                        </div>
                                    </td>
                                    <td align="center">
                                        <div class="sideIcon">
                                            <img style="height: 40px;width: 40px;"
                                                src="https://white-force.com/plus/batch-header-icons/indian-rupee-sign.png" />
                                        </div>
                                    </td>
                                    <td class="gap"></td>

                                    <td align="center">
                                        <div class="sideIcon">
                                            <img style="height: 40px;width: 40px;"
                                                src="https://white-force.com/plus/batch-header-icons/indian-rupee-sign.png" />
                                        </div>
                                    </td>
                                    <td class="td">
                                        <div>
                                            <p class="head" style="width: 100%;">
                                                Expected Salary -
                                            </p>
                                            <p style="color:white;height:10px;font-size:5px;">asdfsdfsafasdf</p>
                                            <p style="width: 100%;">
                                                {{ explode('.',$formatter->formatCurrency($candidate->expected_salary ?? 0, 'INR'))[0] }} PA
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="5"
                                        style="color: transparent;height:15px; min-height: 10px; background: transparent ">

                                    </td>
                                </tr>
                                <tr>
                                    <td class="td">
                                        <div>
                                            <p class="head" style="width: 100%;border-left:10px solid white;">
                                                Total Experience -
                                            </p>
                                            <p style="color:white;height:10px;font-size:5px;">asdfsdfsafasdf</p>
                                            <p style="width: 100%;border-left:10px solid white;">
                                                {{ ucwords($candidate->total_experience ?? '-') }}Year{{(float)$candidate->total_experience > 1 ? 's' : ''}}
                                            </p>

                                        </div>
                                    </td>
                                    <td align="center">
                                        <div class="sideIcon">
                                            <img style="height: 40px;width: 40px;"
                                                src="https://white-force.com/plus/batch-header-icons/quote-left.png" />
                                        </div>
                                    </td>
                                    <td class="gap"></td>

                                    <td align="center">
                                        <div class="sideIcon">
                                            <img style="height: 40px;width: 40px;"
                                                src="https://white-force.com/plus/batch-header-icons/calendar-days.png" />
                                        </div>
                                    </td>
                                    <td class="td">
                                        <div>
                                            <p class="head" style="width: 100%;">
                                                Notice Period -
                                            </p>
                                            <p style="color:white;height:10px;font-size:5px;">asdfsdfsafasdf</p>
                                            <p style="width: 100%;">
                                                {{ ucwords($candidate->notice_period ?? '0') }} day{{(int)$candidate->notice_period > 1 ? 's':''}}</p>

                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="5"
                                        style="color: transparent;height:15px; min-height: 10px; background: transparent ">

                                    </td>
                                </tr>
                                <tr>
                                    <td class="td">
                                        <div>
                                            <p class="head" style="width: 100%;border-left:10px solid white;">
                                                Degree -
                                            </p>
                                            <p style="color:white;height:10px;font-size:5px;">asdfsdfsafasdf</p>
                                            <p style="width: 100%;border-left:10px solid white;">
                                                {{ ucwords($candidate->highest_qualification ?? '-') }}
                                            </p>

                                        </div>
                                    </td>
                                    <td align="center">
                                        <div class="sideIcon">
                                            <img style="height: 40px;width: 40px;"
                                                src="https://white-force.com/plus/batch-header-icons/building-un.png" />
                                        </div>
                                    </td>
                                    <td class="gap"></td>

                                    <td align="center">
                                        <div class="sideIcon">
                                            <img style="height: 40px;width: 40px;"
                                                src="https://white-force.com/plus/batch-header-icons/calendar.png" />
                                        </div>
                                    </td>
                                    <td class="td">
                                        <div>
                                            <p class="head" style="width: 100%;">
                                                Year of Graduation -
                                            </p>
                                            <p style="color:white;height:10px;font-size:5px;">asdfsdfsafasdf</p>
                                            <p style="width: 100%;">
                                                {{ ucwords($candidate->highest_qualification_year ?? '-') }}</p>

                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="5"
                                        style="color: transparent;height:15px; min-height: 10px; background: transparent ">

                                    </td>
                                </tr>
                                <tr>
                                    <td class="td">
                                        <div>
                                            <p class="head" style="width: 100%;border-left:10px solid white;">
                                                Recruiter Rating -
                                            </p>
                                            <p style="color:white;height:10px;font-size:5px;">asdfsdfsafasdf</p>
                                            <p
                                                style="margin-top:8px !important;width: 100%;">
                                                <span>&nbsp;&nbsp;</span>
                                                <img src="https://white-force.com/plus/batch-header-icons/star.png"
                                                    style="height: 20px;margin-left: 1px;"></img>
                                                <img src="https://white-force.com/plus/batch-header-icons/star.png"
                                                    style="height: 20px;margin-left: 10px;"></img>
                                                <img src="https://white-force.com/plus/batch-header-icons/star.png"
                                                    style="height: 20px;margin-left: 10px;"></img>
                                                <img src="https://white-force.com/plus/batch-header-icons/star.png"
                                                    style="height: 20px;margin-left: 10px;"></img>
                                                <img src="https://white-force.com/plus/batch-header-icons/star.png"
                                                    style="height: 20px;margin-left: 10px;"></img>
                                            </p>

                                        </div>
                                    </td>
                                    <td align="center">
                                        <div class="sideIcon">
                                            <img style="height: 40px;width: 40px;"
                                                src="https://white-force.com/plus/batch-header-icons/fingerprint.png" />
                                        </div>
                                    </td>
                                    <td class="gap"></td>

                                    <td align="center">
                                        <div class="sideIcon">
                                            <img style="height: 40px;width: 40px;"
                                                src="https://white-force.com/plus/batch-header-icons/robot.png" />
                                        </div>
                                    </td>
                                    <td class="td">
                                        <div>
                                            <p class="head" style="width: 100%;">
                                                AI Rating -
                                            </p>
                                            <p style="color:white;height:10px;font-size:5px;">asdfsdfsafasdf</p>
                                            <p style="margin-top:8px !important;width: 100%;">
                                                <img src="https://white-force.com/plus/batch-header-icons/star.png"
                                                    style="height: 20px;margin-left: 1px;"></img>
                                                <img src="https://white-force.com/plus/batch-header-icons/star.png"
                                                    style="height: 20px;margin-left: 10px;"></img>
                                                <img src="https://white-force.com/plus/batch-header-icons/star.png"
                                                    style="height: 20px;margin-left: 10px;"></img>
                                                <img src="https://white-force.com/plus/batch-header-icons/star.png"
                                                    style="height: 20px;margin-left: 10px;"></img>
                                                <img src="https://white-force.com/plus/batch-header-icons/star.png"
                                                    style="height: 20px;margin-left: 10px;"></img>

                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="5"
                                        style="color: transparent;height:15px; min-height: 10px; background: transparent ">

                                    </td>
                                </tr>

                            </tbody>
                        </table>

                        <div style="text-align:center;">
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

</body>

</html>
