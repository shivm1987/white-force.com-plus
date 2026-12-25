@extends('master.master')
@section('title', 'Email')
@section('content')
    <link rel="stylesheet" href="{{ url('assets/css/dashboard-res.css') }}">
    <!-- Quill Editor CSS -->
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            overflow-x: hidden;
            width: 100%;
        }

        .email-container {
            display: flex;
            height: calc(100vh - 100px);
            background: transparent;
            font-family: 'Google Sans', Roboto, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            position: relative;
            overflow: hidden;
            width: 100%;
        }

        .compose-btn {
            padding: 12px 24px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 30px;
            font-size: 14px;
            font-weight: 600;
            color: #fff;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
            position: relative;
            overflow: hidden;
        }

        .compose-btn:active {
            transform: translateY(0);
        }

        .email-main {
            flex: 1;
            display: flex;
            flex-direction: column;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 20px 0 0 20px;
            box-shadow: -10px 0 30px rgba(0, 0, 0, 0.1);
            margin: 20px 0;
            overflow: hidden;
            position: relative;
            z-index: 1;
            width: 100%;
            min-width: 0;
        }

        .email-list {
            position: relative;
            z-index: 1;
        }

        .email-header {
            padding: 16px 24px;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0, 0, 0, 0.08);
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            flex-wrap: wrap;
            min-width: 0;
        }

        .email-header-left {
            display: flex;
            align-items: center;
            gap: 16px;
            flex: 1;
        }

        .email-filters {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-left: auto;
            flex-wrap: wrap;
            min-width: 0;
        }

        .filter-btn {
            padding: 8px 16px;
            border: 1px solid rgba(0, 0, 0, 0.1);
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            font-size: 13px;
            color: #5f6368;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-weight: 500;
            position: relative;
            overflow: hidden;
        }


        .filter-btn.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-color: transparent;
            color: #fff;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }


        .search-box {
            flex: 1;
            position: relative;
            min-width: 200px;
        }

        .search-box input {
            width: 100%;
            padding: 12px 48px 12px 20px;
            border: 2px solid rgba(0, 0, 0, 0.08);
            border-radius: 30px;
            font-size: 14px;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .search-box input:focus {
            outline: none;
            background: rgba(255, 255, 255, 1);
            border-color: #667eea;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.2);
        }

        .search-box i {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #5f6368;
        }


        .email-list {
            flex: 1;
            overflow-y: auto;
            position: relative;
            z-index: 1;
        }

        .email-item {
            display: flex;
            align-items: center;
            padding: 16px 20px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            cursor: pointer;
            gap: 12px;
            position: relative;
            background: rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(10px);
            min-width: 0;
            overflow: hidden;
        }


        .email-item.unread {
            background: rgba(102, 126, 234, 0.05);
            font-weight: 600;
        }

        .email-item.unread::after {
            content: '';
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            width: 8px;
            height: 8px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            box-shadow: 0 0 10px rgba(102, 126, 234, 0.5);
        }

        .email-checkbox {
            width: 20px;
            height: 20px;
            cursor: pointer;
            flex-shrink: 0;
        }

        .email-star {
            width: 20px;
            height: 20px;
            cursor: pointer;
            color: #5f6368;
            font-size: 18px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .email-star.starred {
            color: #fbbc04;
        }

        .email-sender {
            min-width: 120px;
            font-size: 14px;
            color: #202124;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .email-content {
            flex: 1;
            display: flex;
            align-items: center;
            gap: 8px;
            min-width: 0;
            overflow: hidden;
        }

        .email-subject {
            font-size: 14px;
            color: #202124;
            flex: 1;
        }

        .email-snippet {
            font-size: 14px;
            color: #5f6368;
            flex: 2;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .email-date {
            min-width: 70px;
            text-align: right;
            font-size: 12px;
            color: #5f6368;
            flex-shrink: 0;
        }

        .email-labels {
            display: flex;
            gap: 4px;
            margin-left: 8px;
        }

        .email-label {
            padding: 2px 8px;
            border-radius: 3px;
            font-size: 11px;
            font-weight: 500;
        }

        .label-primary {
            background: #1a73e8;
            color: #fff;
        }

        .label-social {
            background: #34a853;
            color: #fff;
        }

        .label-updates {
            background: #fbbc04;
            color: #202124;
        }

        @media (max-width: 768px) {
            .email-sender {
                min-width: 80px;
            }

            .email-snippet {
                display: none;
            }

            .email-header {
                padding: 12px 16px;
                gap: 12px;
            }

            .email-filters {
                width: 100%;
                margin-left: 0;
                margin-top: 12px;
            }

            .email-main {
                margin: 10px 0;
                border-radius: 10px 0 0 10px;
            }

            .compose-btn {
                padding: 10px 16px;
                font-size: 13px;
            }

            .filter-btn {
                padding: 6px 12px;
                font-size: 12px;
            }
        }

        /* Compose Modal Styles */
        .compose-modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.4);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }

        .compose-modal-overlay.show {
            display: flex;
        }

        .compose-modal {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 8px 10px 1px rgba(0, 0, 0, 0.14), 0 3px 14px 2px rgba(0, 0, 0, 0.12), 0 5px 5px -3px rgba(0, 0, 0, 0.2);
            width: 90%;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .compose-modal-header {
            padding: 12px 16px;
            border-bottom: 1px solid #e0e0e0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #fff;
        }

        .compose-modal-title {
            font-size: 14px;
            font-weight: 500;
            color: #202124;
        }

        .compose-modal-close {
            background: none;
            border: none;
            cursor: pointer;
            color: #5f6368;
            font-size: 18px;
            padding: 4px 8px;
            border-radius: 4px;
            transition: background 0.15s;
        }

        .compose-modal-close:hover {
            background: #f1f3f4;
        }

        .compose-modal-body {
            flex: 1;
            overflow-y: auto;
            padding: 0;
        }

        .compose-field {
            padding: 8px 16px;
            border-bottom: 1px solid #f1f3f4;
            display: flex;
            align-items: flex-start;
            min-height: 40px;
        }

        .compose-field-label {
            min-width: 60px;
            font-size: 13px;
            color: #5f6368;
            font-weight: 500;
            padding-top: 8px;
        }

        .compose-field-input-wrapper {
            flex: 1;
            display: flex;
            flex-wrap: wrap;
            gap: 4px;
            align-items: center;
            min-height: 32px;
            padding: 4px 0;
        }

        .email-pill {
            display: inline-flex;
            align-items: center;
            background: #e8f0fe;
            color: #1a73e8;
            padding: 4px 8px 4px 12px;
            border-radius: 16px;
            font-size: 13px;
            font-weight: 500;
            margin: 2px 0;
            max-width: 100%;
        }

        .email-pill-text {
            margin-right: 6px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .email-pill-remove {
            background: none;
            border: none;
            color: #1a73e8;
            cursor: pointer;
            padding: 0;
            margin-left: 4px;
            width: 18px;
            height: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: background 0.15s;
            flex-shrink: 0;
        }

        .email-pill-remove:hover {
            background: rgba(26, 115, 232, 0.1);
        }

        .email-pill-remove i {
            font-size: 12px;
        }

        .compose-field-input {
            flex: 1;
            border: none;
            outline: none;
            font-size: 14px;
            color: #202124;
            padding: 4px 0;
            min-width: 150px;
        }

        .compose-field-input::placeholder {
            color: #9aa0a6;
        }

        .compose-field-cc-bcc {
            display: none;
        }

        .compose-field-cc-bcc.show {
            display: flex;
        }

        .compose-body-field {
            min-height: 300px;
            padding: 16px;
        }

        .compose-body-textarea {
            width: 100%;
            min-height: 280px;
            border: none;
            outline: none;
            font-size: 14px;
            color: #202124;
            font-family: inherit;
            resize: none;
        }

        #emailEditor {
            min-height: 280px;
            font-size: 14px;
            color: #202124;
        }

        .ql-container {
            font-family: inherit;
            font-size: 14px;
        }

        .ql-editor {
            min-height: 280px;
        }

        .ql-toolbar {
            border-top: 1px solid #e0e0e0;
            border-left: none;
            border-right: none;
            padding: 8px;
        }

        .ql-container {
            border-left: none;
            border-right: none;
            border-bottom: none;
        }

        .compose-modal-footer {
            padding: 8px 16px;
            border-top: 1px solid #e0e0e0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #fff;
        }

        .compose-options {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .compose-option-btn {
            background: none;
            border: none;
            cursor: pointer;
            color: #5f6368;
            font-size: 14px;
            padding: 6px 12px;
            border-radius: 4px;
            transition: background 0.15s;
        }

        .compose-option-btn:hover {
            background: #f1f3f4;
        }

        .compose-actions {
            display: flex;
            gap: 8px;
        }

        .compose-btn-secondary {
            padding: 8px 16px;
            border: none;
            background: transparent;
            color: #5f6368;
            cursor: pointer;
            border-radius: 4px;
            font-size: 14px;
            transition: background 0.15s;
        }

        .compose-btn-secondary:hover {
            background: #f1f3f4;
        }

        .compose-btn-primary {
            padding: 8px 24px;
            border: none;
            background: #1a73e8;
            color: #fff;
            cursor: pointer;
            border-radius: 4px;
            font-size: 14px;
            font-weight: 500;
            transition: background 0.15s;
        }

        .compose-btn-primary:hover {
            background: #1557b0;
        }

        /* Email Preview Modal Styles */
        .email-preview-modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(8px);
            z-index: 1001;
            justify-content: center;
            align-items: center;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px) scale(0.95);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .email-preview-modal-overlay.show {
            display: flex;
        }

        .email-preview-modal {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3), 0 0 0 1px rgba(255, 255, 255, 0.1);
            width: 90%;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            animation: slideUp 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .email-preview-modal-header {
            padding: 24px 32px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.08);
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);
            backdrop-filter: blur(10px);
        }

        .email-preview-modal-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }

        .email-preview-subject {
            font-size: 20px;
            font-weight: 400;
            color: #202124;
            flex: 1;
        }

        .email-preview-close {
            background: none;
            border: none;
            cursor: pointer;
            color: #5f6368;
            font-size: 20px;
            padding: 4px 8px;
            border-radius: 4px;
            transition: background 0.15s;
        }

        .email-preview-close:hover {
            background: #f1f3f4;
        }

        .email-preview-meta {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 16px;
        }

        .email-preview-sender {
            font-size: 14px;
            color: #202124;
            font-weight: 500;
        }

        .email-preview-date {
            font-size: 13px;
            color: #5f6368;
        }

        .email-preview-actions {
            display: flex;
            gap: 8px;
        }

        .preview-action-btn {
            padding: 10px 20px;
            border: 2px solid rgba(102, 126, 234, 0.2);
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            font-size: 14px;
            font-weight: 500;
            color: #667eea;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .preview-action-btn:hover {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-color: transparent;
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        .email-preview-modal-body {
            flex: 1;
            overflow-y: auto;
            padding: 24px;
            font-size: 14px;
            line-height: 1.6;
            color: #202124;
        }
    </style>

    <div class=""
        style="background: white; margin-top: 0; height: 100vh; overflow-x: hidden; width: 100%; box-sizing: border-box; padding: 30px 0px 0px 80px;">
        <div class="email-container" style="padding: 20px;">
            <!-- Main Email Area -->
            <div class="email-main">
                <!-- Header with Compose Button and Search -->
                <div class="email-header">
                    <div class="email-header-left">
                        <button class="compose-btn">
                            <i class="fas fa-plus"></i>
                            <span>Compose</span>
                        </button>
                        <div class="search-box">
                            <input type="text" placeholder="Search in emails" id="emailSearch">
                            <i class="fas fa-search"></i>
                        </div>
                    </div>
                    <div class="email-filters">
                        <button class="filter-btn" data-filter="all">All</button>
                        <button class="filter-btn" data-filter="today">Today</button>
                        <button class="filter-btn" data-filter="yesterday">Yesterday</button>
                        <button class="filter-btn" data-filter="last7days">Last 7 days</button>
                        <button class="filter-btn" data-filter="last30days">Last 30 days</button>
                    </div>
                </div>

                <!-- Email List -->
                <div class="email-list" id="emailList">
                    <div class="email-item unread" data-date="today" data-actual-date="" data-sender="John Doe"
                        data-subject="Project Update - Q4 Review" data-date-full="2:30 PM"
                        data-body="Hi team,<br><br>I wanted to share the latest updates on our Q4 project. We've made significant progress in the following areas:<br><br>1. Completed the user interface redesign<br>2. Implemented the new authentication system<br>3. Fixed critical bugs in the payment module<br><br>Please review the attached documents and let me know if you have any questions.<br><br>Best regards,<br>John Doe">
                        <input type="checkbox" class="email-checkbox">
                        <i class="far fa-star email-star"></i>
                        <div class="email-sender">John Doe</div>
                        <div class="email-content">
                            <span class="email-subject">Project Update - Q4 Review</span>
                            <span class="email-snippet">- Hi team, I wanted to share the latest updates on our Q4
                                project...</span>
                            <div class="email-labels">
                                <span class="email-label label-primary">Work</span>
                            </div>
                        </div>
                        <div class="email-date">2:30 PM</div>
                    </div>

                    <div class="email-item unread" data-date="today" data-actual-date="" data-sender="Sarah Johnson"
                        data-subject="Meeting Reminder - Tomorrow 10 AM" data-date-full="1:15 PM"
                        data-body="Hi everyone,<br><br>Just a friendly reminder about our team meeting scheduled for tomorrow at 10 AM in Conference Room B.<br><br>Agenda:<br>- Q4 Performance Review<br>- Budget Planning for Q1<br>- Team Updates<br><br>Please come prepared with your reports. Looking forward to seeing you all there!<br><br>Best,<br>Sarah">
                        <input type="checkbox" class="email-checkbox">
                        <i class="fas fa-star email-star starred"></i>
                        <div class="email-sender">Sarah Johnson</div>
                        <div class="email-content">
                            <span class="email-subject">Meeting Reminder - Tomorrow 10 AM</span>
                            <span class="email-snippet">- Just a friendly reminder about our team meeting scheduled
                                for...</span>
                            <div class="email-labels">
                                <span class="email-label label-updates">Updates</span>
                            </div>
                        </div>
                        <div class="email-date">1:15 PM</div>
                    </div>

                    <div class="email-item" data-date="yesterday" data-actual-date="" data-sender="Tech Newsletter"
                        data-subject="Weekly Tech Digest - Latest Innovations" data-date-full="Yesterday"
                        data-body="<h3>This Week's Top Stories</h3><br><p><strong>AI Breakthroughs:</strong> New developments in machine learning are revolutionizing the tech industry. Researchers have achieved significant milestones in natural language processing.</p><br><p><strong>New Frameworks:</strong> Several new JavaScript frameworks have been released this week, offering improved performance and developer experience.</p><br><p><strong>Security Updates:</strong> Important security patches have been released for major platforms. Make sure to update your systems.</p><br><p>Stay tuned for more updates next week!</p>">
                        <input type="checkbox" class="email-checkbox">
                        <i class="far fa-star email-star"></i>
                        <div class="email-sender">Tech Newsletter</div>
                        <div class="email-content">
                            <span class="email-subject">Weekly Tech Digest - Latest Innovations</span>
                            <span class="email-snippet">- This week's top stories: AI breakthroughs, new
                                frameworks...</span>
                            <div class="email-labels">
                                <span class="email-label label-social">Social</span>
                            </div>
                        </div>
                        <div class="email-date">Yesterday</div>

                    </div>

                    <div class="email-item" data-date="last7days" data-actual-date="2024-12-15">
                        <input type="checkbox" class="email-checkbox">
                        <i class="far fa-star email-star"></i>
                        <div class="email-sender">Mike Chen</div>
                        <div class="email-content">
                            <span class="email-subject">Re: Budget Proposal Discussion</span>
                            <span class="email-snippet">- Thanks for the detailed proposal. I have a few
                                questions...</span>
                        </div>
                        <div class="email-date">Dec 15</div>
                    </div>

                    <div class="email-item" data-date="last7days" data-actual-date="2024-12-14">
                        <input type="checkbox" class="email-checkbox">
                        <i class="far fa-star email-star"></i>
                        <div class="email-sender">Amazon</div>
                        <div class="email-content">
                            <span class="email-subject">Your order has been shipped</span>
                            <span class="email-snippet">- Great news! Your order #12345 is on its way...</span>
                            <div class="email-labels">
                                <span class="email-label label-updates">Updates</span>
                            </div>
                        </div>
                        <div class="email-date">Dec 14</div>
                    </div>

                    <div class="email-item" data-date="last30days" data-actual-date="2024-12-13">
                        <input type="checkbox" class="email-checkbox">
                        <i class="far fa-star email-star"></i>
                        <div class="email-sender">LinkedIn</div>
                        <div class="email-content">
                            <span class="email-subject">You have 5 new connection requests</span>
                            <span class="email-snippet">- Connect with professionals in your industry...</span>
                            <div class="email-labels">
                                <span class="email-label label-social">Social</span>
                            </div>
                        </div>
                        <div class="email-date">Dec 13</div>
                    </div>

                    <div class="email-item unread" data-date="today" data-actual-date="">
                        <input type="checkbox" class="email-checkbox">
                        <i class="far fa-star email-star"></i>
                        <div class="email-sender">David Wilson</div>
                        <div class="email-content">
                            <span class="email-subject">Re: Client Presentation Feedback</span>
                            <span class="email-snippet">- I've reviewed the presentation and have some
                                suggestions...</span>
                            <div class="email-labels">
                                <span class="email-label label-primary">Work</span>
                            </div>
                        </div>
                        <div class="email-date">11:45 AM</div>
                    </div>

                    <div class="email-item" data-date="today" data-actual-date="">
                        <input type="checkbox" class="email-checkbox">
                        <i class="fas fa-star email-star starred"></i>
                        <div class="email-sender">GitHub</div>
                        <div class="email-content">
                            <span class="email-subject">Repository activity: 3 new commits</span>
                            <span class="email-snippet">- Your repository received new commits from team members...</span>
                            <div class="email-labels">
                                <span class="email-label label-updates">Updates</span>
                            </div>
                        </div>
                        <div class="email-date">10:20 AM</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Compose Modal -->
    <div class="compose-modal-overlay" id="composeModal">
        <div class="compose-modal">
            <div class="compose-modal-header">
                <div class="compose-modal-title">New Message</div>
                <button class="compose-modal-close" id="closeComposeModal">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="compose-modal-body">
                <div class="compose-field">
                    <div class="compose-field-label">To</div>
                    <div class="compose-field-input-wrapper" id="toPillsContainer">
                        <input type="text" class="compose-field-input" placeholder="Recipients" id="composeTo">
                    </div>
                </div>
                <div class="compose-field compose-field-cc-bcc" id="ccField">
                    <div class="compose-field-label">Cc</div>
                    <div class="compose-field-input-wrapper" id="ccPillsContainer">
                        <input type="text" class="compose-field-input" placeholder="Cc" id="composeCc">
                    </div>
                </div>
                <div class="compose-field compose-field-cc-bcc" id="bccField">
                    <div class="compose-field-label">Bcc</div>
                    <div class="compose-field-input-wrapper" id="bccPillsContainer">
                        <input type="text" class="compose-field-input" placeholder="Bcc" id="composeBcc">
                    </div>
                </div>
                <div class="compose-field">
                    <div class="compose-field-label">Subject</div>
                    <input type="text" class="compose-field-input" placeholder="Subject" id="composeSubject">
                </div>
                <div class="compose-body-field">
                    <div id="emailEditor"></div>
                </div>
            </div>
            <div class="compose-modal-footer">
                <div class="compose-options">
                    <button class="compose-option-btn" id="toggleCc">Cc</button>
                    <button class="compose-option-btn" id="toggleBcc">Bcc</button>
                    <button class="compose-option-btn" title="Formatting options">
                        <i class="fas fa-format-bold"></i>
                    </button>
                    <button class="compose-option-btn" title="Attach files">
                        <i class="fas fa-paperclip"></i>
                    </button>
                    <button class="compose-option-btn" title="Insert link">
                        <i class="fas fa-link"></i>
                    </button>
                    <button class="compose-option-btn" title="Insert emoji">
                        <i class="far fa-smile"></i>
                    </button>
                </div>
                <div class="compose-actions">
                    <button class="compose-btn-secondary" id="saveDraft">Save draft</button>
                    <button class="compose-btn-primary" id="sendEmail">Send</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Email Preview Modal -->
    <div class="email-preview-modal-overlay" id="emailPreviewModal">
        <div class="email-preview-modal">
            <div class="email-preview-modal-header">
                <div class="email-preview-modal-title">
                    <div class="email-preview-subject" id="previewSubject"></div>
                    <button class="email-preview-close" id="closeEmailPreview">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="email-preview-meta">
                    <div class="email-preview-sender" id="previewSender"></div>
                    <div class="email-preview-date" id="previewDate"></div>
                </div>
                <div class="email-preview-actions">
                    <button class="preview-action-btn">
                        <i class="fas fa-reply"></i> Reply
                    </button>
                    <button class="preview-action-btn">
                        <i class="fas fa-reply-all"></i> Reply All
                    </button>
                    <button class="preview-action-btn">
                        <i class="fas fa-share"></i> Forward
                    </button>
                </div>
            </div>
            <div class="email-preview-modal-body" id="previewBody"></div>
        </div>
    </div>

    <!-- Quill Editor JS -->
    <script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>

    <script>
        // Initialize Quill Editor
        let quillEditor;

        function initQuillEditor() {
            quillEditor = new Quill('#emailEditor', {
                theme: 'snow',
                modules: {
                    toolbar: [
                        [{
                            'header': [1, 2, 3, false]
                        }],
                        ['bold', 'italic', 'underline', 'strike'],
                        [{
                            'color': []
                        }, {
                            'background': []
                        }],
                        [{
                            'list': 'ordered'
                        }, {
                            'list': 'bullet'
                        }],
                        [{
                            'align': []
                        }],
                        ['link', 'image'],
                        ['clean']
                    ]
                },
                placeholder: 'Compose email...'
            });
        }

        // Initialize editor when page loads
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initQuillEditor);
        } else {
            initQuillEditor();
        }

        // Compose Modal Functionality
        const composeBtn = document.querySelector('.compose-btn');
        const composeModal = document.getElementById('composeModal');
        const closeComposeModal = document.getElementById('closeComposeModal');
        const toggleCc = document.getElementById('toggleCc');
        const toggleBcc = document.getElementById('toggleBcc');
        const ccField = document.getElementById('ccField');
        const bccField = document.getElementById('bccField');
        const sendEmailBtn = document.getElementById('sendEmail');
        const saveDraftBtn = document.getElementById('saveDraft');

        // Open compose modal
        composeBtn.addEventListener('click', function() {
            composeModal.classList.add('show');
            document.getElementById('composeTo').focus();
        });

        // Close compose modal
        closeComposeModal.addEventListener('click', function() {
            composeModal.classList.remove('show');
        });

        // Close modal when clicking overlay
        composeModal.addEventListener('click', function(e) {
            if (e.target === composeModal) {
                composeModal.classList.remove('show');
            }
        });

        // Toggle CC field
        toggleCc.addEventListener('click', function() {
            ccField.classList.toggle('show');
            if (ccField.classList.contains('show')) {
                document.getElementById('composeCc').focus();
            }
        });

        // Toggle BCC field
        toggleBcc.addEventListener('click', function() {
            bccField.classList.toggle('show');
            if (bccField.classList.contains('show')) {
                document.getElementById('composeBcc').focus();
            }
        });

        // Email pill functionality
        function isValidEmail(email) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return emailRegex.test(email.trim());
        }

        function createPill(email, container, input) {
            const trimmedEmail = email.trim();
            if (!trimmedEmail || !isValidEmail(trimmedEmail)) {
                return false;
            }

            // Check if email already exists
            const existingPills = container.querySelectorAll('.email-pill-text');
            for (let pill of existingPills) {
                if (pill.textContent === trimmedEmail) {
                    return false;
                }
            }

            const pill = document.createElement('div');
            pill.className = 'email-pill';
            pill.innerHTML = `
                <span class="email-pill-text">${trimmedEmail}</span>
                <button type="button" class="email-pill-remove" onclick="removePill(this)">
                    <i class="fas fa-times"></i>
                </button>
            `;

            // Insert pill before the input
            container.insertBefore(pill, input);
            return true;
        }

        function removePill(button) {
            const pill = button.closest('.email-pill');
            if (pill) {
                pill.remove();
            }
        }

        function setupPillInput(inputId, containerId) {
            const input = document.getElementById(inputId);
            const container = document.getElementById(containerId);

            input.addEventListener('keydown', function(e) {
                // Handle Enter, Space, or Comma
                if (e.key === 'Enter' || e.key === ' ' || e.key === ',') {
                    e.preventDefault();
                    const value = this.value.trim();

                    if (value) {
                        if (createPill(value, container, input)) {
                            this.value = '';
                        } else {
                            // Invalid email or duplicate
                            if (!isValidEmail(value)) {
                                alert('Please enter a valid email address');
                            }
                        }
                    }
                }

                // Handle Backspace when input is empty
                if (e.key === 'Backspace' && this.value === '') {
                    const pills = container.querySelectorAll('.email-pill');
                    if (pills.length > 0) {
                        const lastPill = pills[pills.length - 1];
                        lastPill.remove();
                    }
                }
            });

            // Handle paste event
            input.addEventListener('paste', function(e) {
                setTimeout(() => {
                    const value = this.value;
                    const emails = value.split(/[,\s]+/).filter(email => email.trim());

                    if (emails.length > 1) {
                        this.value = '';
                        emails.forEach(email => {
                            createPill(email, container, input);
                        });
                    }
                }, 0);
            });
        }

        // Setup pill inputs for To, CC, and BCC
        setupPillInput('composeTo', 'toPillsContainer');
        setupPillInput('composeCc', 'ccPillsContainer');
        setupPillInput('composeBcc', 'bccPillsContainer');

        // Make removePill globally accessible
        window.removePill = removePill;

        // Send email
        sendEmailBtn.addEventListener('click', function() {
            // Get all email pills
            const toPills = Array.from(document.querySelectorAll('#toPillsContainer .email-pill-text')).map(p => p
                .textContent);
            const ccPills = Array.from(document.querySelectorAll('#ccPillsContainer .email-pill-text')).map(p => p
                .textContent);
            const bccPills = Array.from(document.querySelectorAll('#bccPillsContainer .email-pill-text')).map(p => p
                .textContent);
            const toInput = document.getElementById('composeTo').value.trim();
            const ccInput = document.getElementById('composeCc').value.trim();
            const bccInput = document.getElementById('composeBcc').value.trim();

            // Combine pills and input values
            const to = [...toPills, toInput].filter(email => email && isValidEmail(email));
            const cc = [...ccPills, ccInput].filter(email => email && isValidEmail(email));
            const bcc = [...bccPills, bccInput].filter(email => email && isValidEmail(email));

            const subject = document.getElementById('composeSubject').value;
            const body = quillEditor.root.innerHTML; // Get HTML content from Quill editor

            if (to.length === 0) {
                alert('Please enter at least one recipient');
                return;
            }

            // Here you can add your AJAX call to send the email
            console.log('Sending email:', {
                to,
                cc,
                bcc,
                subject,
                body
            });

            // Close modal and reset form
            composeModal.classList.remove('show');
            document.getElementById('composeTo').value = '';
            document.getElementById('composeCc').value = '';
            document.getElementById('composeBcc').value = '';
            document.getElementById('composeSubject').value = '';
            quillEditor.setContents([]); // Clear Quill editor content

            // Clear all pills
            document.querySelectorAll(
                    '#toPillsContainer .email-pill, #ccPillsContainer .email-pill, #bccPillsContainer .email-pill')
                .forEach(pill => pill.remove());

            ccField.classList.remove('show');
            bccField.classList.remove('show');

            alert('Email sent successfully!');
        });

        // Save draft
        saveDraftBtn.addEventListener('click', function() {
            // Get all email pills
            const toPills = Array.from(document.querySelectorAll('#toPillsContainer .email-pill-text')).map(p => p
                .textContent);
            const ccPills = Array.from(document.querySelectorAll('#ccPillsContainer .email-pill-text')).map(p => p
                .textContent);
            const bccPills = Array.from(document.querySelectorAll('#bccPillsContainer .email-pill-text')).map(p => p
                .textContent);
            const toInput = document.getElementById('composeTo').value.trim();
            const ccInput = document.getElementById('composeCc').value.trim();
            const bccInput = document.getElementById('composeBcc').value.trim();

            // Combine pills and input values
            const to = [...toPills, toInput].filter(email => email && isValidEmail(email));
            const cc = [...ccPills, ccInput].filter(email => email && isValidEmail(email));
            const bcc = [...bccPills, bccInput].filter(email => email && isValidEmail(email));

            const subject = document.getElementById('composeSubject').value;
            const body = quillEditor.root.innerHTML; // Get HTML content from Quill editor

            // Here you can add your AJAX call to save the draft
            console.log('Saving draft:', {
                to,
                cc,
                bcc,
                subject,
                body
            });
            alert('Draft saved!');
        });

        // Star toggle functionality
        document.querySelectorAll('.email-star').forEach(star => {
            star.addEventListener('click', function(e) {
                e.stopPropagation();
                this.classList.toggle('starred');
                this.classList.toggle('far');
                this.classList.toggle('fas');
            });
        });

        // Email Preview Modal Functionality
        const emailPreviewModal = document.getElementById('emailPreviewModal');
        const closeEmailPreview = document.getElementById('closeEmailPreview');
        const previewSubject = document.getElementById('previewSubject');
        const previewSender = document.getElementById('previewSender');
        const previewDate = document.getElementById('previewDate');
        const previewBody = document.getElementById('previewBody');

        function showEmailPreview(emailItem) {
            const sender = emailItem.getAttribute('data-sender') || emailItem.querySelector('.email-sender').textContent;
            const subject = emailItem.getAttribute('data-subject') || emailItem.querySelector('.email-subject').textContent;
            const date = emailItem.getAttribute('data-date-full') || emailItem.querySelector('.email-date').textContent;
            const body = emailItem.getAttribute('data-body') || emailItem.querySelector('.email-snippet').textContent;

            previewSender.textContent = sender;
            previewSubject.textContent = subject;
            previewDate.textContent = date;
            previewBody.innerHTML = body || '<p>No content available.</p>';

            // Show preview modal
            emailPreviewModal.classList.add('show');

            // Mark as read
            emailItem.classList.remove('unread');
        }

        // Close email preview modal
        closeEmailPreview.addEventListener('click', function() {
            emailPreviewModal.classList.remove('show');
        });

        // Close modal when clicking overlay
        emailPreviewModal.addEventListener('click', function(e) {
            if (e.target === emailPreviewModal) {
                emailPreviewModal.classList.remove('show');
            }
        });

        // Email item click - Show preview
        document.querySelectorAll('.email-item').forEach(item => {
            item.addEventListener('click', function(e) {
                if (e.target.type !== 'checkbox' && !e.target.classList.contains('email-star') && !e.target
                    .closest('.email-pill-remove')) {
                    showEmailPreview(this);
                }
            });
        });


        // Set today's and yesterday's dates for email items
        const today = new Date();
        const yesterday = new Date(today);
        yesterday.setDate(yesterday.getDate() - 1);

        const todayStr = today.toISOString().split('T')[0];
        const yesterdayStr = yesterday.toISOString().split('T')[0];

        document.querySelectorAll('.email-item[data-date="today"]').forEach(item => {
            item.setAttribute('data-actual-date', todayStr);
        });

        document.querySelectorAll('.email-item[data-date="yesterday"]').forEach(item => {
            item.setAttribute('data-actual-date', yesterdayStr);
        });

        // Email Filter Functionality
        const filterButtons = document.querySelectorAll('.filter-btn[data-filter]');
        const emailItems = document.querySelectorAll('.email-item');
        let currentFilterType = 'all';

        function filterEmails(filterType) {
            emailItems.forEach(item => {
                const emailDate = item.getAttribute('data-date');
                let shouldShow = false;

                // Standard filter types
                switch (filterType) {
                    case 'all':
                        shouldShow = true;
                        break;
                    case 'today':
                        shouldShow = emailDate === 'today';
                        break;
                    case 'yesterday':
                        shouldShow = emailDate === 'yesterday';
                        break;
                    case 'last7days':
                        shouldShow = emailDate === 'today' || emailDate === 'yesterday' || emailDate ===
                            'last7days';
                        break;
                    case 'last30days':
                        shouldShow = emailDate === 'today' || emailDate === 'yesterday' || emailDate ===
                            'last7days' || emailDate === 'last30days';
                        break;
                    default:
                        shouldShow = true;
                }

                item.style.display = shouldShow ? '' : 'none';
            });

            // Update active filter button
            filterButtons.forEach(btn => {
                if (btn.getAttribute('data-filter') === filterType) {
                    btn.classList.add('active');
                } else {
                    btn.classList.remove('active');
                }
            });
        }

        // Add click event listeners to filter buttons
        filterButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.stopPropagation();
                currentFilterType = this.getAttribute('data-filter');
                filterEmails(currentFilterType);
            });
        });

        // Initialize with "All" filter active
        filterEmails('all');
    </script>

@endsection
