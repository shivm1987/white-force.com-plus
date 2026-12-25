{{--  <!DOCTYPE html>
<html lang="en">
<head>
	<title>Candidate Form</title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, minimum-scale=1">
	<link href="https://fonts.googleapis.com/css?family=Roboto" rel="stylesheet">
	<link rel="stylesheet" type="text/css" href="{{ url('assets/prescreening/jquery.convform.css') }}">
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">
	<link rel="stylesheet" type="text/css" href="{{ url('assets/prescreening/demo.css') }}">
	<link rel="stylesheet" type="text/css" href="{{ url('assets/prescreening/style.css') }}">
	<link rel="shortcut icon" href="https://white-force.com/mail_assets/whiteforcelogo.png" type="image/x-icon">
   
</head>
<body>
	<div class="logo_desktop">
        <img src="{{ url('assets/prescreening/white-force-logo29-06.png') }}" alt="">
    </div>

    <header class="forms-container header">
        <div class="chatbot-header">
            <img src="https://white-force.com/mail_assets/whiteforcelogo.png" alt="">
            <h2>Prescreening</h2>
            <i class="bi bi-chat-dots-fill"></i>
        </div>
    </header>
	<section class="forms-container">
		<div class="note">
            <!-- <marquee attribute_name = "attribute_value"....more attributes>
                <span>Note:</span> This link is valid till {{ date('d-m-Y',strtotime($candidate_data->expire_date))}}
            </marquee> -->
        </div>
		<div id="chat" class="conv-form-wrapper">
			<form action="{{ url('prescreening/store-data').'/'.$candidate_data->id }}" method="post" class="hidden" style="top:-58px; bottom: 36px;" id="submit_form">
                <!--introduction-->
                <input type="text" data-conv-question="Hello, I am {{ $candidate_data->sendBy->name }} From White-Force!! Congratulations!! 🎉🎉🎉 {{ !empty($candidate_data->candidate->name) ? ucwords(strtolower($candidate_data->candidate->name)) : ''}},  Your profile has been shortlisted for the position of {{ $candidate_data->position->position_name }}." data-no-answer="true">
                <select data-conv-question="Please answer a few questions to get your interview schedule.<br>So, Are you interested for this position?" name="is_interested" id="is_interested">
					<option value="yes">Yes</option>
					<option value="no">No</option>
				</select>

                <!--Is Experienced-->
                <select data-conv-question="Do you have work experience?" name="is_exp" id="is_exp">
					<option value="yes">Yes</option>
					<option value="no">No</option>
				</select>

                <div data-conv-fork="is_exp">
                    <div data-conv-case="yes">
                       <!--Experience year--> 
                       <select data-conv-question="How much experience you have?" name="exp_year" id="exp_year">
                            <option value="0-5">0-5 Years</option>
                            <option value="5-10">5-10 Years</option>
                            <option value="10-15">10-15 Years</option>
                            <option value="15-20">15-20 Years</option>
                            <option value="20-25">20-25 Years</option>
                            <option value="25-30">25-30 Years</option>
                            <option value="30-35">30-35 Years</option>
                            <option value="35+">35+ Years</option>
                        </select>

                        <!--Current CTC-->
                        <select data-conv-question="What is your current CTC?" name="current_ctc" id="current_ctc">
                            <option value="0-5">0-5 LPA</option>
                            <option value="5-10">5-10 LPA</option>
                            <option value="10-15">10-15 LPA</option>
                            <option value="15-20">15-20 LPA</option>
                            <option value="20-25">20-25 LPA</option>
                            <option value="25-30">25-30 LPA</option>
                            <option value="30-35">30-35 LPA</option>
                            <option value="35+">35+ LPA</option>
                        </select>

                        <!--Expected CTC-->
                        <select data-conv-question="What is your expected CTC?" name="exp_ctc" id="exp_ctc">
                            <option value="As per company norms">As per company norms</option>
                            <option value="10-20%">10-20% Hike</option>
                            <option value="20-30%">20-30% Hike</option>
                            <option value="30-40%">30-40% Hike</option>
                        </select>

                        <!--Notice period-->
                        <select data-conv-question="What is your notice period?" name="notice_period" id="notice_period">
                            <option value="10">10 Days</option>
                            <option value="15">15 Days</option>
                            <option value="30">30 Days</option>
                            <option value="45">45 Days</option>
                            <option value="60">60 Days</option>
                            <option value="Immidiate Joining">Immidiate Joining</option>
                        </select>
                    </div>
                    <div data-conv-case="no">
                        <!--Expected CTC-->
                        <select data-conv-question="What is your expected CTC?" name="exp_ctc" id="exp_ctc">
                            <option value="0-2">0-2 LPA</option>
                            <option value="2-5">2-5 LPA</option>
                            <option value="5-7">5-7 LPA</option>
                            <option value="7-10">7-10 LPA</option>
                            <option value="10+">10+ LPA</option>
                        </select>
                    </div>
                </div>
                
                <!--Relocate-->
                <select data-conv-question="Are you interested to relocate?" name="relocate" id="relocate">
                    <option value="yes">Yes</option>
                    <option value="no">No</option>
                </select>

                <!--Confirmation Mobile Number-->
                <select data-conv-question="Please confirm {{ $candidate_data->candidate->mobile  }} is your correct mobile number?" name="mobile_confirm" id="mobile_confirm">
                    <option value="yes">Yes</option>
                    <option value="no">No</option>
                </select>
                <div data-conv-fork="mobile_confirm">
                    <div data-conv-case="no">
                        <input type="number" data-conv-question="Please add correct mobile number" name="changed_mobile" id="changed_mobile">
                    </div>
                </div>

                <!--Confirmation Email-->
                <select data-conv-question="Please confirm {{ $candidate_data->candidate->email  }} is your correct email?" name="email_confirm" id="email_confirm">
                    <option value="yes">Yes</option>
                    <option value="no">No</option>
                </select>
                <div data-conv-fork="email_confirm">
                    <div data-conv-case="no">
                        <input type="email" data-conv-question="Please add correct email" name="changed_email" id="changed_email">
                    </div>
                </div>
                        
                <!--Confirm-->
                <select data-conv-question="Please confirm do you want to submit all the above details or want to reload this conversation" id="">
                    <option data-callback="submitfunction" value="yes">Confirm!</option>
                    <option data-callback="reloadfunction" value="yes">Reload!</option>
                </select>

			</form>
		</div>
    </section>
    <script>
        var user_image =  '<img src="{{ $candidate_data->sendBy->thumb() }}"/>';
        var candidate_image = '<img src="{{ $candidate_image }}"/>';
    </script>
	<script type="text/javascript" src="{{ url('assets/prescreening/jquery-1.12.3.min.js') }}"></script>
	<script type="text/javascript" src="{{ url('assets/prescreening/autosize.min.js') }}"></script>
	<script type="text/javascript" src="{{ url('assets/prescreening/jquery.convform.js') }}"></script>

	<script>
		function submitfunction(){
            $("#submit_form").submit();
		}

        function reloadfunction(){
            location.reload();
        }
		function google(stateWrapper, ready) {
			window.open("https://google.com");
			ready();
		}
		function bing(stateWrapper, ready) {
			window.open("https://bing.com");
			ready();
		}
		var rollbackTo = false;
		var originalState = false;
		function storeState(stateWrapper, ready) {
			rollbackTo = stateWrapper.current;
			console.log("storeState called: ",rollbackTo);
			ready();
		}
		function rollback(stateWrapper, ready) {
			console.log("rollback called: ", rollbackTo, originalState);
			console.log("answers at the time of user input: ", stateWrapper.answers);
			if(rollbackTo!=false) {
				if(originalState==false) {
					originalState = stateWrapper.current.next;
						console.log('stored original state');
				}
				stateWrapper.current.next = rollbackTo;
				console.log('changed current.next to rollbackTo');
			}
			ready();
		}
		function restore(stateWrapper, ready) {
			if(originalState != false) {
				stateWrapper.current.next = originalState;
				console.log('changed current.next to originalState');
			}
			ready();
		}
	</script>
	<script>
		jQuery(function($){
			convForm = $('#chat').convform({selectInputStyle: 'disable'});
			console.log(convForm);
		});
	</script>
</body>
</html>  --}}

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>Prescreening – White Force</title>
        <script
            src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js">
        </script>
        <script
            src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/CustomEase.min.js">
        </script>
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link
            href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600&display=swap"
            rel="stylesheet" />
        <link rel="shortcut icon"
            href="https://white-force.com/mail_assets/whiteforcelogo.png"
            type="image/x-icon">
        <style>
            *,
            *::before,
            *::after {
                box-sizing: border-box;
                margin: 0;
                padding: 0;
            }

            body {
                font-family: 'Inter', sans-serif;
                height: 100vh;
                overflow: hidden;
                background: linear-gradient(145deg, #1a1c25 0%, #1f1c2b 45%, #21242b 100%);
            }

            .chatbot-full {
                height: 100vh;
                overflow: hidden;
                display: flex;
                flex-direction: column;
                position: relative;
            }

            /* Noise texture overlay */
            {{--  .chatbot-full::before {
                content: "";
                z-index: 0;
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                opacity: 0.03;
                background-image: url("data:image/png;base64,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");
                pointer-events: none;
            }  --}}

            .chatbot-full::before {
            content: "";
            z-index: 0;
            background-image:
            url("data:image/png;base64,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");
            background-position: 50%;
            background-repeat: no-repeat;
            background-size: cover;
            width: 100%;
            height: 100%;
            position: absolute;
            top: 0;
            left: 0;
            opacity: 0.7;
            }
            /* ── START SCREEN ── */
            #start-screen {
                margin: auto;
                text-align: center;
                z-index: 999;
                width: 90%;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                height: 100%;
            }

            .svgAI {
                width: 280px;
                height: 280px;
                margin-top: -4%;
            }

            .svgAI svg {
                width: 100%;
                height: 100%;
                visibility: hidden;
            }

            .wfrecruit {
                font-family: 'Outfit', sans-serif;
                margin-top: -5%;
                font-size: 3rem;
                font-weight: 600;
                color: white;
                letter-spacing: -0.5px;
            }

            .job-subtitle {
                color: #a89fa0;
                font-size: 0.9rem;
                margin-top: 6px;
                margin-bottom: 0.5rem;
                font-weight: 400;
            }

            .candidate-greeting {
                color: #d2caca;
                font-size: 1rem;
                margin-top: 4px;
                font-weight: 400;
            }

            .clickStarted {
                font-family: 'Inter', sans-serif;
                border: 1px solid rgba(204, 192, 158, 0.27);
                padding: 15px 72px;
                border-radius: 38px;
                margin-top: 6%;
                color: #fff;
                cursor: pointer;
                background: transparent;
                font-size: 1rem;
                font-weight: 500;
                transition: all 400ms ease-in-out;
                letter-spacing: 0.3px;
            }

            .clickStarted:hover {
                background: #fff;
                border-color: transparent;
                color: black;
            }

            .powered-by {
                font-family: 'Outfit', sans-serif;
                color: rgba(255, 255, 255, 0.5);
                font-size: 0.85rem;
                font-weight: 400;
                position: absolute;
                bottom: 3%;
            }

            /* ── CHAT SCREEN ── */
            #chat-screen {
                display: none;
                flex-direction: column;
                flex: 1;
                min-height: 0;
                z-index: 1;
                height: 100vh;
            }

            /* ── CHAT HEADER ── */
            .chat-header {
                display: flex;
                align-items: center;
                gap: 10px;
                padding: 12px 5%;
                flex-shrink: 0;
                z-index: 10;
                border-bottom: 1px solid rgba(255, 255, 255, 0.05);
                backdrop-filter: blur(10px);
            }

            .chat-header-logo {
                width: 160px;
                height: auto;
                flex-shrink: 0;
                position: absolute;
                left: 5%;
            }

            .chat-header-logo svg {
                width: 100%;
                height: 100%;
                visibility: hidden;
            }

            .chat-header>div:nth-child(2) {
                margin-left: 11%;
            }

            .chat-header-title {
                font-family: 'Outfit', sans-serif;
                font-size: 1.15rem;
                font-weight: 500;
                color: white;
                line-height: 1.2;
            }

            .chat-header-sub {
                font-family: 'Inter', sans-serif;
                font-size: 0.72rem;
                color: #a89fa0;
                font-weight: 400;
                margin-top: 3px;
            }

            /* ── CHAT WINDOW ── */
            .chat-window {
                flex: 1;
                min-height: 0;
                width: 85%;
                margin: 10px auto;
                padding: 16px;
                display: flex;
                flex-direction: column;
                overflow-y: auto;
                overflow-x: hidden;
                scroll-behavior: smooth;
            }

            .chat-window::-webkit-scrollbar {
                display: none;
            }

            .msg {
                max-width: 75%;
                margin-bottom: 12px;
                border-radius: 14px;
                line-height: 1.5;
                white-space: pre-line;
                font-family: 'Inter', sans-serif;
                position: relative;
            }

            .msg.assistant {
                align-self: flex-start;
                background-color: rgba(50, 56, 81, 0.35);
                font-size: 1rem;
                padding: 24px 44px;
                color: white;
                margin-left: 3%;
                border: 1px solid rgba(229, 231, 235, 0.15);
                box-shadow: 4px 4px 12px rgba(31, 34, 38, 0.5);
            }

            .msg.user {
                align-self: flex-end;
                background-color: rgba(72, 87, 71, 0.22);
                font-size: 1rem;
                padding: 12px 24px;
                color: white;
                border: 1px solid rgba(229, 231, 235, 0.15);
                border-radius: 9px;
                margin-right: 3%;
                box-shadow: 4px 4px 12px rgba(31, 34, 38, 0.5);
            }

            .msg-loader {
                position: absolute;
                bottom: 0;
                left: -48px;
                width: 42px;
                height: 42px;
                display: block;
                flex-shrink: 0;
                visibility: hidden;
            }

            /* ── OPTIONS BAR ── */
            #options-bar {
                padding: 10px;
                display: flex;
                gap: 10px;
                align-items: center;
                flex-wrap: wrap;
                justify-content: center;
                margin-bottom: 2%;
                margin-bottom: 13%;
                z-index: 999;
            }

            /* ── INPUT BOX ── */
            #input-box {
                gap: 10px;
                padding: 10px;
                display: flex;
                align-items: center;
                justify-content: center;
                margin-bottom: 1%;
                z-index: 999;
            }

            #input-box input {
                padding: 16px 32px;
                width: 68%;
                background-color: rgba(48, 54, 61, 0.85);
                font-size: 1rem;
                color: white;
                border: 1px solid rgba(229, 231, 235, 0.15);
                box-shadow: 4px 4px 8px rgba(31, 34, 38, 0.5);
                margin-right: 2%;
                cursor: text;
                border-radius: 50px;
                transition: all 400ms ease-in-out;
                font-family: 'Inter', sans-serif;
            }

            #input-box input::placeholder {
                color: rgba(255, 255, 255, 0.35);
            }

            #input-box input:focus {
                outline: 0;
                background-color: transparent;
                border-color: rgba(78, 79, 92, 0.8);
            }

            #input-box button {
                padding: 15px 44px;
                background-color: rgba(48, 54, 61, 0.85);
                font-size: 1rem;
                color: white;
                border: 1px solid rgba(229, 231, 235, 0.15);
                border-radius: 40px;
                box-shadow: 4px 4px 8px rgba(31, 34, 38, 0.5);
                cursor: pointer;
                transition: all 400ms ease-in-out;
                font-family: 'Inter', sans-serif;
            }

            #input-box button:hover {
                background-color: white;
                color: black;
            }

            /* ── OPTION BUTTONS ── */
            .optionBtn {
                padding: 11px 32px;
                background-color: rgba(48, 54, 61, 0.85);
                font-size: 0.95rem;
                color: white;
                border: 1px solid rgba(229, 231, 235, 0.15);
                box-shadow: 4px 4px 8px rgba(31, 34, 38, 0.5);
                cursor: pointer;
                transition: all 400ms ease-in-out;
                font-family: 'Inter', sans-serif;
                border-radius: 8px;
            }

            .optionBtn:hover {
                background-color: white;
                color: black;
            }

            .optionBtn.danger:hover {
                background-color: #cf343a;
                color: white;
            }

            /* ── TYPING DOTS ── */
            .typing-dots span {
                display: inline-block;
                width: 6px;
                height: 6px;
                background: rgba(255, 255, 255, 0.6);
                border-radius: 50%;
                margin: 0 2px;
                animation: bounce 1.2s infinite;
            }

            .typing-dots span:nth-child(2) {
                animation-delay: 0.2s;
            }

            .typing-dots span:nth-child(3) {
                animation-delay: 0.4s;
            }

            @keyframes bounce {

                0%,
                80%,
                100% {
                    transform: translateY(0);
                }

                40% {
                    transform: translateY(-6px);
                }
            }

            /* ── THANK YOU POPUP ── */
            .popup-overlay {
                position: fixed;
                inset: 0;
                background: rgba(0, 0, 0, 0.65);
                display: flex;
                align-items: center;
                justify-content: center;
                z-index: 9999;
                visibility: hidden;
                opacity: 0;
                transition: opacity 0.3s ease;
            }

            .popup-overlay.active {
                visibility: visible;
                opacity: 1;
            }

            .popup-box {
                padding: 0 16px;
                position: relative;
                display: flex;
                overflow: hidden;
                align-items: center;
                border-radius: 22px;
                text-align: center;
                background: linear-gradient(45deg, #17191d, #201f27);
                width: 460px;
                height: 290px;
                flex-direction: column;
                padding-bottom: 25px;
                align-items: center;
                justify-content: flex-end;
                color: white;
                font-family: 'Inter', sans-serif;
                border: 1px solid rgba(255, 255, 255, 0.08);
            }

            .popup-box p {
                font-size: 0.95rem;
                font-weight: 400;
                color: #d0caca;
                margin-top: 12px;
                line-height: 1.6;
            }

            .thankuBanner {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 145px;
                background: linear-gradient(135deg, #1a1a2e 0%, #16213e 40%, #0f3460 100%);
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 2.5rem;
            }

            .popupThanku {
                padding: 10px 56px;
                background-color: #fff;
                font-size: 1rem;
                color: rgb(28, 29, 32);
                font-weight: 500;
                border-radius: 4px;
                border: none;
                margin-top: 18px;
                cursor: pointer;
                transition: all 400ms ease-in-out;
                font-family: 'Inter', sans-serif;
            }

            .popupThanku:hover {
                background-color: #1d1d1e;
                color: white;
            }

            /* ── RESPONSIVE ── */
            @media (max-width: 768px) {
                .svgAI {
                    width: 240px;
                    height: 240px;
                }

                .wfrecruit {
                    font-size: 2.4rem;
                    margin-top: -10%;
                }

                .clickStarted {
                    margin-top: 10%;
                    padding: 14px 56px;
                }

                #chat-screen {
                    height: 100svh;
                }

                .chat-header {
                    padding: 14px 4%;
                }

                .chat-header-logo {
                    width: 130px;
                    left: 2%;
                }

                .chat-header>div:nth-child(2) {
                    margin-left: 28%;
                }

                .chat-window {
                    width: 100%;
                    padding: 8px 12px;
                }

                .msg {
                    max-width: 95%;
                }

                .msg.assistant {
                    font-size: 0.87rem;
                    padding: 14px 18px;
                    margin-left: 2%;
                }

                .msg.user {
                    font-size: 0.87rem;
                    margin-right: 2%;
                }

                .msg-loader {
                    left: -28px;
                    width: 25px;
                    height: 25px;
                }

                #input-box input {
                    padding: 12px 18px;
                    width: 80%;
                    font-size: 0.87rem;
                    margin-right: 1%;
                }

                #input-box button {
                    padding: 12px 22px;
                    font-size: 0.87rem;
                }

                .optionBtn {
                    padding: 9px 20px;
                    font-size: 0.82rem;
                }

                .popup-box {
                    width: 95%;
                    border-radius: 16px;
                    height: auto;
                    padding-bottom: 20px;
                }

                .thankuBanner {
                    height: 120px;
                }

                #options-bar {
                padding: 10px;
                display: flex;
                gap: 10px;
                align-items: center;
                flex-wrap: wrap;
                justify-content: center;
                margin-bottom: 33%;
                z-index: 999;
                }
            }
        </style>
    </head>
    <body>

        <div class="chatbot-full">

            <!-- ══ START SCREEN ══ -->
            <div id="start-screen">
                <div class="svgAI">
                    <svg id="mainSVG" xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 800 600">
                        <defs>
                            <linearGradient id="aiGrad" x1="513.98" y1="290"
                                x2="479.72" y2="320"
                                gradientUnits="userSpaceOnUse">
                                <stop offset="0" stop-color="#000"
                                    stop-opacity="0" />
                                <stop offset="0.15" stop-color="#EF476F" />
                                <stop offset="0.4" stop-color="#359eee" />
                                <stop offset="0.6" stop-color="#03cea4" />
                                <stop offset="0.78" stop-color="#FFC43D" />
                                <stop offset="1" stop-color="#000"
                                    stop-opacity="0" />
                            </linearGradient>
                        </defs>
                        @for($i = 0; $i
                        < 30; $i++) <ellipse class="ell" cx="400" cy="300"
                            rx="80" ry="80" fill="none" stroke-width="2" />
                        @endfor
                        <path id="ai" opacity="0"
                            d="m417.17,323.85h-34.34c-3.69,0-6.67-2.99-6.67-6.67v-34.34c0-3.69,2.99-6.67,6.67-6.67h34.34c3.69,0,6.67,2.99,6.67,6.67v34.34c0,3.69-2.99,6.67-6.67,6.67Zm-5.25-12.92v-21.85c0-.55-.45-1-1-1h-21.85c-.55,0-1,.45-1,1v21.85c0,.55.45,1,1,1h21.85c.55,0,1-.45,1-1Zm23.08-16.29h-11.15m-47.69,0h-11.15m70,10.73h-11.15m-47.69,0h-11.15m40.37,29.63v-11.15m0-47.69v-11.15m-10.73,70v-11.15m0-47.69v-11.15"
                            stroke="url(#aiGrad)" stroke-linecap="round"
                            stroke-miterlimit="10" stroke-width="2"
                            fill="none" />
                    </svg>
                </div>
                <h2 class="wfrecruit">Wira AI Screening</h2>
                <p class="job-subtitle">{{
                    $candidate_data->position->position_name }}
                   </p>
                @if(!empty($candidate_data->candidate->name))
                <p class="candidate-greeting">Hello, {{
                    ucwords(strtolower($candidate_data->candidate->name)) }} 👋
                </p>
                @endif
                <button class="clickStarted" id="getStartedBtn">Get
                    Started</button>
                <p class="powered-by">Powered by White Force</p>
            </div>

            <!-- ══ CHAT SCREEN ══ -->
            <div id="chat-screen">
                <div class="chat-header">
                    <div class="chat-header-logo">
                        <svg id="chatHeaderSVG"
                            xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 800 600">
                            <defs>
                                <linearGradient id="aiGradH" x1="513.98"
                                    y1="290" x2="479.72" y2="320"
                                    gradientUnits="userSpaceOnUse">
                                    <stop offset="0" stop-color="#000"
                                        stop-opacity="0" />
                                    <stop offset="0.15" stop-color="#EF476F" />
                                    <stop offset="0.4" stop-color="#359eee" />
                                    <stop offset="0.6" stop-color="#03cea4" />
                                    <stop offset="0.78" stop-color="#FFC43D" />
                                    <stop offset="1" stop-color="#000"
                                        stop-opacity="0" />
                                </linearGradient>
                            </defs>
                            @for($i = 0; $i
                            < 12; $i++) <ellipse class="ellH" cx="400" cy="300"
                                rx="80" ry="80" fill="none" stroke-width="2" />
                            @endfor
                            <path id="aiH" opacity="0"
                                d="m417.17,323.85h-34.34c-3.69,0-6.67-2.99-6.67-6.67v-34.34c0-3.69,2.99-6.67,6.67-6.67h34.34c3.69,0,6.67,2.99,6.67,6.67v34.34c0,3.69-2.99,6.67-6.67,6.67Z"
                                stroke="url(#aiGradH)" stroke-linecap="round"
                                stroke-miterlimit="10" stroke-width="2"
                                fill="none" />
                        </svg>
                    </div>
                    <div>
                        <div class="chat-header-title">WF Recruit AI</div>
                        <div class="chat-header-sub">{{
                            $candidate_data->position->position_name }} ·
                            Pre-Screening</div>
                    </div>
                </div>

                <div class="chat-window" id="chatWindow"></div>
                <div id="options-bar"></div>
                <div id="input-box" style="display:none">
                    <input type="text" id="userInput"
                        placeholder="Type your answer…" />
                    <button id="sendBtn">Send</button>
                </div>
            </div>
        </div>

        <!-- ══ THANK YOU POPUP ══ -->
        <div class="popup-overlay" id="thankuPopup">
            <div class="popup-box">
                <div class="thankuBanner">🎉</div>
                <div style="margin-top:155px; padding: 0 8px;">
                    <p>Your answers have been submitted successfully.<br />Our
                        team will reach out to you soon.</p>
                    <button class="popupThanku"
                        onclick="window.location.href='/'">Go to Home</button>
                </div>
            </div>
        </div>

        <!-- Hidden Laravel form for actual submission -->
        <form
            action="{{ url('prescreening/store-data') }}/{{ $candidate_data->id }}"
            method="POST" id="submit_form" style="display:none">
            @csrf
            <input type="hidden" name="is_interested" id="f_is_interested">
            <input type="hidden" name="is_exp" id="f_is_exp">
            <input type="hidden" name="exp_year" id="f_exp_year">
            <input type="hidden" name="current_ctc" id="f_current_ctc">
            <input type="hidden" name="exp_ctc" id="f_exp_ctc">
            <input type="hidden" name="notice_period" id="f_notice_period">
            <input type="hidden" name="relocate" id="f_relocate">
            <input type="hidden" name="mobile_confirm" id="f_mobile_confirm">
            <input type="hidden" name="changed_mobile" id="f_changed_mobile">
            <input type="hidden" name="email_confirm" id="f_email_confirm">
            <input type="hidden" name="changed_email" id="f_changed_email">
        </form>

        <script>
            gsap.registerPlugin(CustomEase);

  /* ─── PHP DATA PASSED TO JS ─── */
  const CANDIDATE = {
    name: "{{ !empty($candidate_data->candidate->name) ? ucwords(strtolower($candidate_data->candidate->name)) : 'Candidate' }}",
    mobile: "{{ $candidate_data->candidate->mobile }}",
    email: "{{ $candidate_data->candidate->email }}",
    position: "{{ $candidate_data->position->position_name }}",
    sentBy: "{{ $candidate_data->sendBy->name }}"
  };

  /* ─── CONVERSATION FLOW ─── */
  /*
    Each step has:
      key       – internal field name (matches hidden input id)
      question  – bot message
      type      – "options" | "input" | "fork" | "end" | "info"
      options   – array of {label, value} for type "options"
      inputType – "text"|"number"|"email" for type "input"
      forkOn    – key of previous answer to branch on (for fork steps)
      cases     – object mapping value → array of sub-steps
  */
  const STEPS = [
    {
      key: null,
      type: "info",
      question: `Hello! 👋 I'm ${CANDIDATE.sentBy} from White Force.\n\nCongratulations, ${CANDIDATE.name}! 🎉 Your profile has been shortlisted for the position of ${CANDIDATE.position}.\n\nPlease answer a few quick questions to proceed with your interview schedule.`
    },
    {
      key: "is_interested",
      type: "options",
      question: "Are you interested in this position?",
      options: [
        { label: "Yes", value: "yes" },
        { label: "No", value: "no", danger: true }
      ]
    },
    {
      key: "is_exp",
      type: "options",
      question: "Do you have any work experience?",
      options: [
        { label: "Yes", value: "yes" },
        { label: "No", value: "no" }
      ]
    },
    {
      key: "_exp_fork",
      type: "fork",
      forkOn: "is_exp",
      cases: {
        "yes": [
          {
            key: "exp_year",
            type: "options",
            question: "How many years of experience do you have?",
            options: [
              { label: "0–5 Years", value: "0-5" },
              { label: "5–10 Years", value: "5-10" },
              { label: "10–15 Years", value: "10-15" },
              { label: "15–20 Years", value: "15-20" },
              { label: "20–25 Years", value: "20-25" },
              { label: "25+ Years", value: "25+" }
            ]
          },
          {
            key: "current_ctc",
            type: "options",
            question: "What is your current CTC?",
            options: [
              { label: "0–5 LPA", value: "0-5" },
              { label: "5–10 LPA", value: "5-10" },
              { label: "10–15 LPA", value: "10-15" },
              { label: "15–20 LPA", value: "15-20" },
              { label: "20–30 LPA", value: "20-30" },
              { label: "30+ LPA", value: "30+" }
            ]
          },
          {
            key: "exp_ctc",
            type: "options",
            question: "What is your expected CTC?",
            options: [
              { label: "As per company norms", value: "As per company norms" },
              { label: "10–20% Hike", value: "10-20%" },
              { label: "20–30% Hike", value: "20-30%" },
              { label: "30–40% Hike", value: "30-40%" }
            ]
          },
          {
            key: "notice_period",
            type: "options",
            question: "What is your notice period?",
            options: [
              { label: "Immediate", value: "Immediate Joining" },
              { label: "10 Days", value: "10" },
              { label: "15 Days", value: "15" },
              { label: "30 Days", value: "30" },
              { label: "45 Days", value: "45" },
              { label: "60 Days", value: "60" }
            ]
          }
        ],
        "no": [
          {
            key: "exp_ctc",
            type: "options",
            question: "What is your expected CTC?",
            options: [
              { label: "0–2 LPA", value: "0-2" },
              { label: "2–5 LPA", value: "2-5" },
              { label: "5–7 LPA", value: "5-7" },
              { label: "7–10 LPA", value: "7-10" },
              { label: "10+ LPA", value: "10+" }
            ]
          }
        ]
      }
    },
    {
      key: "relocate",
      type: "options",
      question: "Are you open to relocation?",
      options: [
        { label: "Yes", value: "yes" },
        { label: "No", value: "no", danger: true }
      ]
    },
    {
      key: "mobile_confirm",
      type: "options",
      question: `Is ${CANDIDATE.mobile} your correct mobile number?`,
      options: [
        { label: "Yes, that's correct", value: "yes" },
        { label: "No, I want to update it", value: "no" }
      ]
    },
    {
      key: "_mobile_fork",
      type: "fork",
      forkOn: "mobile_confirm",
      cases: {
        "no": [
          {
            key: "changed_mobile",
            type: "input",
            inputType: "number",
            question: "Please enter your correct mobile number:"
          }
        ]
      }
    },
    {
      key: "email_confirm",
      type: "options",
      question: `Is ${CANDIDATE.email} your correct email address?`,
      options: [
        { label: "Yes, that's correct", value: "yes" },
        { label: "No, I want to update it", value: "no" }
      ]
    },
    {
      key: "_email_fork",
      type: "fork",
      forkOn: "email_confirm",
      cases: {
        "no": [
          {
            key: "changed_email",
            type: "input",
            inputType: "email",
            question: "Please enter your correct email address:"
          }
        ]
      }
    },
    {
      key: null,
      type: "options",
      question: "All done! 🎉 Would you like to submit your responses or restart the conversation?",
      options: [
        { label: "Submit My Answers", value: "_submit" },
        { label: "Restart", value: "_reload", danger: true }
      ]
    }
  ];

  /* ─── STATE ─── */
  const answers = {};
  let queue = [];        // flattened steps to execute
  let isBotTyping = false;
  let chatFinished = false;
  let activeLoaderId = 0;
  const loaderTweens = {};

  /* ─── BUILD FLAT QUEUE from STEPS ─── */
  function buildQueue(steps) {
    const result = [];
    steps.forEach(step => {
      if (step.type !== "fork") {
        result.push(step);
      } else {
        // Placeholder that resolves at runtime based on answers
        result.push(step);
      }
    });
    return result;
  }

  /* ─── GSAP START SCREEN ─── */
  function initStartAnimations() {
    const svg = document.getElementById("mainSVG");
    const ellipses = svg.querySelectorAll(".ell");
    const easeMain = CustomEase.create("c1", "M0,0 C0.2,0 0.432,0.147 0.507,0.374 0.59,0.629 0.822,1 1,1");
    const easeOut  = CustomEase.create("c2", "M0,0 C0.266,0.412 0.297,0.582 0.453,0.775 0.53,0.87 0.78,1 1,1");
    const easeIn   = CustomEase.create("c3", "M0,0 C0.594,0.062 0.79,0.698 1,1");
    const colors   = gsap.utils.interpolate(["#359EEE","#FFC43D","#EF476F","#03CEA4"]);
    gsap.set(svg, { visibility: "visible" });
    ellipses.forEach((el, i) => {
      gsap.delayedCall(i / (ellipses.length - 1), () => {
        gsap.set(el, { opacity: 1 - i / ellipses.length, stroke: colors(i / ellipses.length) });
        const tl = gsap.timeline({ defaults: { ease: easeMain }, repeat: -1 });
        tl.to(el, { attr: { ry: `-=${(i+1)*2.3}`, rx: `+=${(i+1)*1.4}` }, ease: easeIn })
          .to(el, { attr: { ry: `+=${(i+1)*2.3}`, rx: `-=${(i+1)*1.4}` }, ease: easeOut })
          .to(el, { duration: 1, rotation: -180, transformOrigin: "50% 50%" }, 0)
          .timeScale(0.5);
      });
    });
    gsap.to("#aiGrad", { duration: 4, delay: 0.75, attr: { x1: "-=300", x2: "-=300" }, repeat: -1, ease: "none" });
    gsap.to("#ai", { duration: 1, scale: 1.1, transformOrigin: "50% 50%", opacity: 1, repeat: -1, yoyo: true, ease: easeMain });
  }

  function initHeaderLogoAnimation() {
    const svg = document.getElementById("chatHeaderSVG");
    const ellipses = svg.querySelectorAll(".ellH");
    const easeMain = CustomEase.create("h1", "M0,0 C0.2,0 0.432,0.147 0.507,0.374 0.59,0.629 0.822,1 1,1");
    const easeOut  = CustomEase.create("h2", "M0,0 C0.266,0.412 0.297,0.582 0.453,0.775 0.53,0.87 0.78,1 1,1");
    const easeIn   = CustomEase.create("h3", "M0,0 C0.594,0.062 0.79,0.698 1,1");
    const colors   = gsap.utils.interpolate(["#359EEE","#FFC43D","#EF476F","#03CEA4"]);
    gsap.set(svg, { visibility: "visible" });
    ellipses.forEach((el, i) => {
      gsap.delayedCall(i / (ellipses.length - 1), () => {
        gsap.set(el, { opacity: 1 - i / ellipses.length, stroke: colors(i / ellipses.length) });
        const tl = gsap.timeline({ defaults: { ease: easeMain }, repeat: -1 });
        tl.to(el, { attr: { ry: `-=${(i+1)*2.3}`, rx: `+=${(i+1)*1.4}` }, ease: easeIn })
          .to(el, { attr: { ry: `+=${(i+1)*2.3}`, rx: `-=${(i+1)*1.4}` }, ease: easeOut })
          .to(el, { duration: 1, rotation: -180, transformOrigin: "50% 50%" }, 0)
          .timeScale(0.5);
      });
    });
    gsap.to("#aiGradH", { duration: 4, delay: 0.75, attr: { x1: "-=300", x2: "-=300" }, repeat: -1, ease: "none" });
    gsap.to("#aiH", { duration: 1, scale: 1.1, opacity: 1, transformOrigin: "50% 50%", repeat: -1, yoyo: true, ease: easeMain });
  }

  /* ─── DOM HELPERS ─── */
  const chatWindow = document.getElementById("chatWindow");
  const optionsBar = document.getElementById("options-bar");
  const inputBox   = document.getElementById("input-box");
  const userInput  = document.getElementById("userInput");

  function scrollBottom() { chatWindow.scrollTop = chatWindow.scrollHeight; }

  function addUserMessage(text) {
    const div = document.createElement("div");
    div.className = "msg user";
    div.textContent = text;
    chatWindow.appendChild(div);
    scrollBottom();
  }

  function addBotMessage(text, onDone) {
    const loaderId = ++activeLoaderId;
    const div = document.createElement("div");
    div.className = "msg assistant";

    // Loader SVG (mini)
    const loaderSVG = createLoaderSVG(loaderId);
    div.appendChild(loaderSVG);

    const span = document.createElement("span");
    div.appendChild(span);
    chatWindow.appendChild(div);
    scrollBottom();
    setTimeout(() => animateLoader(loaderSVG, loaderId), 50);

    let i = 0;
    const timer = setInterval(() => {
      i++;
      span.textContent = text.slice(0, i);
      scrollBottom();
      if (i >= text.length) {
        clearInterval(timer);
        killLoader(loaderId);
        gsap.to(loaderSVG, { opacity: 0, duration: 0.3, onComplete: () => loaderSVG.remove() });
        if (onDone) onDone();
      }
    }, 20);
  }

  function renderOptions(opts) {
    optionsBar.innerHTML = "";
    opts.forEach(opt => {
      const btn = document.createElement("button");
      btn.className = "optionBtn" + (opt.danger ? " danger" : "");
      btn.textContent = opt.label;
      btn.addEventListener("click", () => handleAnswer(opt.label, opt.value));
      optionsBar.appendChild(btn);
    });
  }

  function clearOptions() { optionsBar.innerHTML = ""; }
  function showInput(show, type = "text") {
    inputBox.style.display = show ? "flex" : "none";
    if (show) { userInput.type = type; userInput.value = ""; userInput.focus(); }
  }

  /* ─── MINI LOADER SVG ─── */
  function createLoaderSVG(id) {
    const ns = "http://www.w3.org/2000/svg";
    const svg = document.createElementNS(ns, "svg");
    svg.setAttribute("viewBox", "290 190 220 220");
    svg.classList.add("msg-loader");
    svg.setAttribute("data-loader-id", id);
    const defs = document.createElementNS(ns, "defs");
    const grad = document.createElementNS(ns, "linearGradient");
    grad.setAttribute("id", `lg-${id}`);
    grad.setAttribute("x1","513.98"); grad.setAttribute("y1","290");
    grad.setAttribute("x2","479.72"); grad.setAttribute("y2","320");
    grad.setAttribute("gradientUnits","userSpaceOnUse");
    [[0,"#000",0],[0.15,"#EF476F",1],[0.4,"#359eee",1],[0.6,"#03cea4",1],[0.78,"#FFC43D",1],[1,"#000",0]].forEach(([o,c,op]) => {
      const s = document.createElementNS(ns,"stop");
      s.setAttribute("offset",o); s.setAttribute("stop-color",c);
      if(!op) s.setAttribute("stop-opacity",0);
      grad.appendChild(s);
    });
    defs.appendChild(grad); svg.appendChild(defs);
    for(let i=0;i<10;i++){
      const el = document.createElementNS(ns,"ellipse");
      el.classList.add("ell-loader");
      el.setAttribute("cx","400"); el.setAttribute("cy","300");
      el.setAttribute("rx","80"); el.setAttribute("ry","80");
      el.setAttribute("fill","none"); el.setAttribute("stroke-width","2");
      svg.appendChild(el);
    }
    return svg;
  }

  function animateLoader(svg, id) {
    const ellipses = svg.querySelectorAll(".ell-loader");
    if (!ellipses.length) return;
    const colors = gsap.utils.interpolate(["#359EEE","#FFC43D","#EF476F","#03CEA4"]);
    gsap.set(svg, { visibility: "visible" });
    const tweens = [];
    ellipses.forEach((el, i) => {
      const d = gsap.delayedCall(i/(ellipses.length-1), () => {
        gsap.set(el, { opacity: 1-i/ellipses.length, stroke: colors(i/ellipses.length) });
        const tl = gsap.timeline({ repeat: -1 });
        tl.to(el, { attr: { ry: `-=${(i+1)*2.3}`, rx: `+=${(i+1)*1.4}` } })
          .to(el, { attr: { ry: `+=${(i+1)*2.3}`, rx: `-=${(i+1)*1.4}` } })
          .to(el, { duration: 1, rotation: -180, transformOrigin: "50% 50%" }, 0)
          .timeScale(0.5);
        tweens.push(tl);
      });
      tweens.push(d);
    });
    loaderTweens[id] = tweens;
  }

  function killLoader(id) {
    if (loaderTweens[id]) { loaderTweens[id].forEach(t => t.kill()); delete loaderTweens[id]; }
  }

  /* ─── CHAT FLOW ENGINE ─── */
  let stepQueue = [];   // flat list of steps to run
  let queueIndex = 0;

  function flattenSteps(steps) {
    return steps.filter(s => s.type !== "fork" || true); // keep forks for runtime resolution
  }

  function processNextStep() {
    if (chatFinished || isBotTyping) return;
    if (queueIndex >= stepQueue.length) return;

    const step = stepQueue[queueIndex];

    // Handle fork: inject sub-steps based on previous answer
    if (step.type === "fork") {
      const prevAnswer = answers[step.forkOn];
      const subSteps = (step.cases[prevAnswer]) || [];
      // Replace this fork step with its resolved sub-steps
      stepQueue.splice(queueIndex, 1, ...subSteps);
      processNextStep(); // re-process same index
      return;
    }

    isBotTyping = true;
    clearOptions();
    showInput(false);

    addBotMessage(step.question, () => {
      isBotTyping = false;

      if (step.type === "info") {
        queueIndex++;
        setTimeout(processNextStep, 500);
        return;
      }

      if (step.type === "options") {
        renderOptions(step.options);
      } else if (step.type === "input") {
        showInput(true, step.inputType || "text");
      }
    });
  }

  function handleAnswer(label, value) {
    if (isBotTyping || chatFinished) return;

    // Special actions
    if (value === "_submit") {
      clearOptions(); showInput(false);
      addUserMessage(label);
      submitForm();
      return;
    }
    if (value === "_reload") {
      location.reload();
      return;
    }

    const step = stepQueue[queueIndex];
    if (step && step.key) {
      answers[step.key] = value;
      // Populate hidden form field
      const field = document.getElementById("f_" + step.key);
      if (field) field.value = value;
    }

    addUserMessage(label);
    clearOptions();
    showInput(false);
    queueIndex++;
    setTimeout(processNextStep, 600);
  }

  function handleTextInput() {
    const val = userInput.value.trim();
    if (!val) return;
    handleAnswer(val, val);
  }

  function submitForm() {
    chatFinished = true;
    // Show thank you popup then submit
    const popup = document.getElementById("thankuPopup");
    popup.classList.add("active");
    setTimeout(() => {
      document.getElementById("submit_form").submit();
    }, 2200);
  }

  /* ─── INIT ─── */
  initStartAnimations();

  document.getElementById("getStartedBtn").addEventListener("click", () => {
    document.getElementById("start-screen").style.display = "none";
    const chatScreen = document.getElementById("chat-screen");
    chatScreen.style.display = "flex";
    initHeaderLogoAnimation();

    stepQueue = [...STEPS]; // shallow copy
    queueIndex = 0;
    setTimeout(processNextStep, 400);
  });

  document.getElementById("sendBtn").addEventListener("click", handleTextInput);
  userInput.addEventListener("keydown", e => { if (e.key === "Enter") handleTextInput(); });
        </script>
    </body>
</html>