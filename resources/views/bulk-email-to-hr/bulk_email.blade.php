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

        .email-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 16px;
            color: white;
            flex-shrink: 0;
            text-transform: uppercase;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.12);
        }

        /* Avatar colors based on first letter */
        .email-avatar.avatar-a { background: #ea4335; }
        .email-avatar.avatar-b { background: #fbbc04; }
        .email-avatar.avatar-c { background: #34a853; }
        .email-avatar.avatar-d { background: #4285f4; }
        .email-avatar.avatar-e { background: #ea4335; }
        .email-avatar.avatar-f { background: #fbbc04; }
        .email-avatar.avatar-g { background: #34a853; }
        .email-avatar.avatar-h { background: #4285f4; }
        .email-avatar.avatar-i { background: #ea4335; }
        .email-avatar.avatar-j { background: #fbbc04; }
        .email-avatar.avatar-k { background: #34a853; }
        .email-avatar.avatar-l { background: #4285f4; }
        .email-avatar.avatar-m { background: #ea4335; }
        .email-avatar.avatar-n { background: #fbbc04; }
        .email-avatar.avatar-o { background: #34a853; }
        .email-avatar.avatar-p { background: #4285f4; }
        .email-avatar.avatar-q { background: #ea4335; }
        .email-avatar.avatar-r { background: #fbbc04; }
        .email-avatar.avatar-s { background: #34a853; }
        .email-avatar.avatar-t { background: #4285f4; }
        .email-avatar.avatar-u { background: #ea4335; }
        .email-avatar.avatar-v { background: #fbbc04; }
        .email-avatar.avatar-w { background: #34a853; }
        .email-avatar.avatar-x { background: #4285f4; }
        .email-avatar.avatar-y { background: #ea4335; }
        .email-avatar.avatar-z { background: #fbbc04; }
        .email-avatar.avatar-0 { background: #34a853; }
        .email-avatar.avatar-1 { background: #4285f4; }
        .email-avatar.avatar-2 { background: #ea4335; }
        .email-avatar.avatar-3 { background: #fbbc04; }
        .email-avatar.avatar-4 { background: #34a853; }
        .email-avatar.avatar-5 { background: #4285f4; }
        .email-avatar.avatar-6 { background: #ea4335; }
        .email-avatar.avatar-7 { background: #fbbc04; }
        .email-avatar.avatar-8 { background: #34a853; }
        .email-avatar.avatar-9 { background: #4285f4; }

        .email-sender {
            min-width: 200px;
            font-size: 14px;
            color: #202124;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            margin-right: 16px;
        }

        .email-content {
            flex: 1;
            display: flex;
            align-items: center;
            gap: 8px;
            min-width: 0;
            overflow: hidden;
        }

        .email-line {
            font-size: 14px;
            color: #202124;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            flex: 1;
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

        .label-faild {
            background: #ea4335;
            color: #fff;
        }

        @media (max-width: 768px) {
            .email-sender {
                min-width: 120px;
                margin-right: 12px;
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

            /* Email Preview Modal Responsive */
            .email-preview-modal {
                width: 95%;
                max-height: 95vh;
            }

            .email-preview-modal-header {
                padding: 16px 20px;
            }

            .email-preview-modal-body {
                padding: 16px;
            }

            .email-preview-subject {
                font-size: 18px;
            }

            .attachment-item {
                flex: 1 1 100%;
                min-width: 0;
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
            max-height: 90vh;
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

        .email-attachments-section {
            margin-top: 24px;
            padding-top: 16px;
            border-top: 1px solid rgba(0, 0, 0, 0.08);
        }

        .attachments-title {
            font-size: 13px;
            font-weight: 600;
            color: #5f6368;
            margin-bottom: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .attachments-list {
            display: flex;
            flex-direction: row;
            gap: 8px;
            flex-wrap: wrap;
        }

        .attachment-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            background: rgba(0, 0, 0, 0.02);
            border: 1px solid rgba(0, 0, 0, 0.08);
            border-radius: 8px;
            transition: all 0.2s ease;
            flex: 0 0 calc(33.333% - 6px);
            text-align: center;
            min-width: 150px;
        }

        .attachment-item:hover {
            background: rgba(102, 126, 234, 0.05);
            border-color: #667eea;
            box-shadow: 0 2px 8px rgba(102, 126, 234, 0.15);
        }

        .attachment-icon {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #FF6B6B 0%, #FF8E72 100%);
            border-radius: 6px;
            color: white;
            font-size: 18px;
            flex-shrink: 0;
        }

        .attachment-details {
            flex: 1;
            min-width: 0;
        }

        .attachment-name {
            font-size: 13px;
            font-weight: 500;
            color: #202124;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .attachment-size {
            font-size: 11px;
            color: #5f6368;
            margin-top: 2px;
        }

        .attachment-action {
            display: none;
            gap: 8px;
            flex-shrink: 0;
        }

        .attachment-btn {
            padding: 6px 12px;
            border: 1px solid #dadce0;
            background: white;
            border-radius: 4px;
            font-size: 12px;
            cursor: pointer;
            transition: all 0.2s ease;
            color: #1a73e8;
            font-weight: 500;
            text-decoration: none;
            display: none;
            align-items: center;
            gap: 4px;
        }

        .attachment-btn:hover {
            background: #f8f9fa;
            border-color: #1a73e8;
        }

        .attachment-btn.preview {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-color: transparent;
        }

        .attachment-btn.preview:hover {
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        }

        .pdf-preview-modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.8);
            z-index: 2000;
            justify-content: center;
            align-items: center;
        }

        .pdf-preview-modal-overlay.show {
            display: flex;
        }

        .pdf-preview-modal {
            background: white;
            border-radius: 12px;
            width: 95%;
            height: 95vh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
        }

        .pdf-preview-header {
            padding: 16px 24px;
            border-bottom: 1px solid #dadce0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #f8f9fa;
        }

        .pdf-preview-title {
            font-size: 14px;
            font-weight: 500;
            color: #202124;
            flex: 1;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .pdf-preview-actions {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .pdf-preview-btn {
            padding: 8px 16px;
            border: 1px solid #dadce0;
            background: white;
            border-radius: 4px;
            cursor: pointer;
            font-size: 13px;
            transition: all 0.2s ease;
            color: #1a73e8;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .pdf-preview-btn:hover {
            background: #f1f3f4;
            border-color: #1a73e8;
        }

        .pdf-preview-close {
            background: none;
            border: none;
            cursor: pointer;
            color: #5f6368;
            font-size: 24px;
            padding: 0;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 4px;
            transition: background 0.2s ease;
        }

        .pdf-preview-close:hover {
            background: #dadce0;
        }

        .pdf-preview-body {
            flex: 1;
            overflow: auto;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fafafa;
        }

        .pdf-preview-frame {
            width: 100%;
            height: 100%;
            border: none;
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
                            <!-- <i class="fas fa-plus"></i> -->
                            <span>HR Emails</span>
                        </button>
                        <div class="search-box">
                            <input type="text" placeholder="Search in emails" id="emailSearch">
                            <i class="fas fa-search"></i>
                        </div>
                    </div>
                    <!-- <div class="email-filters">
                        <button class="filter-btn" data-filter="all">All</button>
                        <button class="filter-btn" data-filter="today">Today</button>
                        <button class="filter-btn" data-filter="yesterday">Yesterday</button>
                        <button class="filter-btn" data-filter="last7days">Last 7 days</button>
                        <button class="filter-btn" data-filter="last30days">Last 30 days</button>
                    </div> -->
                </div>

                <!-- Email List -->
                <div class="email-list" id="emailList">
                    @if(isset($bulkEmails) && $bulkEmails->count())
                        @foreach($bulkEmails as $bulkemail)
                            @php
                                $created = \Carbon\Carbon::parse($bulkemail->created_at);
                                $now = \Carbon\Carbon::now();
                                $diffDays = $created->diffInDays($now);
                                if ($diffDays == 0) { $dateClass = 'today'; }
                                elseif ($diffDays == 1) { $dateClass = 'yesterday'; }
                                elseif ($diffDays <= 7) { $dateClass = 'last7days'; }
                                else { $dateClass = 'last30days'; }
                                $toList = array_filter(array_map('trim', explode(',', $bulkemail->to_email ?? '')));
                                $ccList = array_filter(array_map('trim', explode(',', $bulkemail->cc ?? '')));
                                $pipelineIds = array_filter(explode(',', $bulkemail->pipeline_ids ?? ''));
                                $batchHeaderFiles = [];
                                if (!empty($pipelineIds)) {
                                    $batchHeaderFiles = \App\Models\Pipeline::whereIn('id', $pipelineIds)
                                        ->whereNotNull('batch_header_file')
                                        ->pluck('batch_header_file')
                                        ->toArray();
                                }
                                $batchHeaderFilesJson = json_encode(array_filter($batchHeaderFiles));
                            @endphp
                            <div class="email-item" data-date="{{ $dateClass }}" data-actual-date="{{ $created->toDateString() }}" data-sender="{{ $bulkemail->from_email }}" data-subject="{{ e($bulkemail->subject) }}" data-date-full="{{ $created->format('d M Y H:i') }}" data-body="{{ e($bulkemail->body) }}" data-to-email="{{ $bulkemail->to_email }}" data-cc="{{ $bulkemail->cc }}" data-attachments="{{ e($batchHeaderFilesJson) }}">
                                @php
                                    $firstTo = $toList[0] ?? ($bulkemail->to_email ?? '-');
                                    $toMore = count($toList) > 1;
                                    $avatarLetter = strtoupper(substr($firstTo, 0, 1));
                                    $avatarClass = 'avatar-' . strtolower($avatarLetter);
                                @endphp
                                <div class="email-avatar {{ $avatarClass }}" title="{{ $firstTo }}">{{ $avatarLetter }}</div>
                                @php
                                    $bodyText = trim(strip_tags($bulkemail->body ?? ''));
                                    $bodySnippet = \Illuminate\Support\Str::words($bodyText, 10, '...');
                                    $statusMap = [0 => 'Pending', 1 => 'In progress', 2 => 'Success', 3 => 'Failed'];
                                    $lableClassMap = [0 => 'label-primary', 1 => 'label-updates', 2 => 'label-social', 3 => 'label-faild'];
                                    $statusText = isset($statusMap[$bulkemail->status]) ? $statusMap[$bulkemail->status] : (ucfirst($bulkemail->status ?? 'pending'));
                                    $labelClass = isset($lableClassMap[$bulkemail->status]) ? $lableClassMap[$bulkemail->status] : 'label-primary';
                                @endphp
                                <div class="email-sender">{{ $firstTo }}@if($toMore)...@endif</div>
                                <div class="email-content">
                                    <span class="email-line">{{ $bulkemail->subject }} - {{ $bodySnippet }}</span>
                                    <div class="email-labels">
                                        @if($bulkemail->status == 3)
                                        <span class="email-label {{$labelClass}}" data-bs-toggle="tooltip" title="{{ $bulkemail->error_message ?? 'An error occurred while sending the email.' }}">{{ $statusText }}</span>
                                        @else
                                        <span class="email-label {{$labelClass}}">{{ $statusText }}</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="email-date">{{ $created->format('d M Y') }}</div>
                            </div>
                        @endforeach
                    @else
                        <div style="padding: 20px; text-align: center; color: #5f6368;">No bulk emails found.</div>
                    @endif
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
                    <div style="display: flex; gap: 8px; margin-bottom: 8px;">
                        <div style="font-size: 12px; color: #5f6368; font-weight: 600; min-width: 50px;">From:</div>
                        <div class="email-preview-sender" id="previewSender" style="font-size: 13px; color: #202124;"></div>
                    </div>
                    <div class="email-preview-date" id="previewDate" style="font-size: 12px; color: #5f6368;"></div>
                </div>
                <div style="margin-top: 16px;">
                    <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: flex-start;">
                        <div style="font-size: 12px; color: #5f6368; font-weight: 600; min-width: 50px; padding-top: 6px;">To:</div>
                        <div id="previewTo" style="display: flex; flex-wrap: wrap; gap: 8px; flex: 1;"></div>
                    </div>
                    <div id="previewCcWrapper" style="display: none; margin-top: 12px;">
                        <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: flex-start;">
                            <div style="font-size: 12px; color: #5f6368; font-weight: 600; min-width: 50px; padding-top: 6px;">Cc:</div>
                            <div id="previewCcContent" style="display: flex; flex-wrap: wrap; gap: 8px; flex: 1;"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="email-preview-modal-body">
                <div id="previewBody"></div>
                <div id="attachmentsSection" class="email-attachments-section" style="display: none;">
                    <div class="attachments-title">Batch Headers</div>
                    <div class="attachments-list" id="attachmentsList"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- PDF Preview Modal -->
    <div class="pdf-preview-modal-overlay" id="pdfPreviewModal">
        <div class="pdf-preview-modal">
            <div class="pdf-preview-header">
                <div class="pdf-preview-title" id="pdfPreviewTitle"></div>
                <div class="pdf-preview-actions">
                    <button class="pdf-preview-close" id="closePdfPreview">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
            <div class="pdf-preview-body">
                <iframe class="pdf-preview-frame" id="pdfPreviewFrame"></iframe>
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

        // Email Preview Modal Functionality
        const emailPreviewModal = document.getElementById('emailPreviewModal');
        const closeEmailPreview = document.getElementById('closeEmailPreview');
        const previewSubject = document.getElementById('previewSubject');
        const previewSender = document.getElementById('previewSender');
        const previewDate = document.getElementById('previewDate');
        const previewBody = document.getElementById('previewBody');
        const previewTo = document.getElementById('previewTo');
        const previewCcWrapper = document.getElementById('previewCcWrapper');
        const previewCcContent = document.getElementById('previewCcContent');
        const attachmentsSection = document.getElementById('attachmentsSection');
        const attachmentsList = document.getElementById('attachmentsList');
        const pdfPreviewModal = document.getElementById('pdfPreviewModal');
        const closePdfPreview = document.getElementById('closePdfPreview');
        const pdfPreviewFrame = document.getElementById('pdfPreviewFrame');
        const pdfPreviewTitle = document.getElementById('pdfPreviewTitle');
        const pdfDownloadBtn = document.getElementById('pdfDownloadBtn');

        function openPdfPreview(filename, fileUrl) {
            pdfPreviewTitle.textContent = filename;
            pdfPreviewFrame.src = fileUrl;
            pdfPreviewModal.classList.add('show');
        }

        closePdfPreview.addEventListener('click', function() {
            pdfPreviewModal.classList.remove('show');
            pdfPreviewFrame.src = '';
        });

        pdfPreviewModal.addEventListener('click', function(e) {
            if (e.target === pdfPreviewModal) {
                pdfPreviewModal.classList.remove('show');
                pdfPreviewFrame.src = '';
            }
        });

        window.openPdfPreview = openPdfPreview;

        function showEmailPreview(emailItem) {
            const sender = emailItem.getAttribute('data-sender') || emailItem.querySelector('.email-sender').textContent;
            const subject = emailItem.getAttribute('data-subject') || emailItem.querySelector('.email-subject').textContent;
            const date = emailItem.getAttribute('data-date-full') || emailItem.querySelector('.email-date').textContent;
            const body = emailItem.getAttribute('data-body') || emailItem.querySelector('.email-snippet').textContent;
            const toEmail = emailItem.getAttribute('data-to-email') || '';
            const ccEmail = emailItem.getAttribute('data-cc') || '';
            const attachmentsData = emailItem.getAttribute('data-attachments') || '[]';
            
            console.log('Email Data:', { sender, subject, toEmail, ccEmail, attachmentsData });

            previewSender.textContent = sender;
            previewSubject.textContent = subject;
            previewDate.textContent = date;
            
            // Decode HTML entities and display as formatted HTML
            const textarea = document.createElement('textarea');
            textarea.innerHTML = body || 'No content available.';
            const decodedBody = textarea.value;
            previewBody.innerHTML = decodedBody;

            // Parse and display To emails as badges
            const toList = toEmail.split(',').map(email => email.trim()).filter(email => email);
            previewTo.innerHTML = toList.map(email => 
                `<span style="display: inline-block; padding: 6px 12px; background: #e8f0fe; color: #1a73e8; border-radius: 16px; font-size: 12px; font-weight: 500; max-width: 100%; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="${email}">${email}</span>`
            ).join('');

            // Parse and display Cc emails as badges
            const ccList = ccEmail.split(',').map(email => email.trim()).filter(email => email);
            if (ccList.length > 0) {
                previewCcWrapper.style.display = 'block';
                previewCcContent.innerHTML = ccList.map(email => 
                    `<span style="display: inline-block; padding: 6px 12px; background: #f3e5f5; color: #7b1fa2; border-radius: 16px; font-size: 12px; font-weight: 500; max-width: 100%; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="${email}">${email}</span>`
                ).join('');
            } else {
                previewCcWrapper.style.display = 'none';
            }

            // Parse and display attachments (batch header files)
            try {
                // Decode HTML entities in attachments data
                const textArea = document.createElement('textarea');
                textArea.innerHTML = attachmentsData;
                const decodedAttachmentsData = textArea.value;
                
                const attachments = JSON.parse(decodedAttachmentsData);
                console.log('Parsed attachments:', attachments);
                if (attachments && attachments.length > 0) {
                    attachmentsList.innerHTML = attachments.map(filename => {
                        const s3Url = `https://<your-s3-bucket>.s3.<region>.amazonaws.com/candidate_batch_header/${encodeURIComponent(filename)}`;
                        return `
                            <div class="attachment-item">
                                <div class="attachment-icon">
                                    <i class="fas fa-file-pdf"></i>
                                </div>
                                <div class="attachment-details">
                                    <div class="attachment-name" title="${filename}">${filename}</div>
                                </div>
                                <div class="attachment-action">
                                    <button class="attachment-btn preview" onclick="openPdfPreview('${filename}', '${s3Url}')">
                                        <i class="fas fa-eye"></i>
                                        Preview
                                    </button>
                                </div>
                            </div>
                        `;
                    }).join('');
                    attachmentsSection.style.display = 'block';
                    console.log('Attachments section shown');
                } else {
                    console.log('No attachments found');
                    attachmentsSection.style.display = 'none';
                }
            } catch (e) {
                console.error('Error parsing attachments:', e);
                console.error('Attachments data:', attachmentsData);
                attachmentsSection.style.display = 'none';
            }

            // Show preview modal
            emailPreviewModal.classList.add('show');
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

        // Initialize tooltips
        $('[data-bs-toggle="tooltip"]').tooltip();
    </script>

@endsection
