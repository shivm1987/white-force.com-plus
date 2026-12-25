@extends('master.master')
@section('title', 'WhatsApp Message Monitoring Report')
@section('content')

    <!-- Google Fonts & FontAwesome -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <style>
        /* Premium Modern Typography & Global Variables */
        :root {
            --primary-font: 'Plus Jakarta Sans', sans-serif;
            --card-border-radius: 16px;
            --transition-bezier: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);

            --color-sent-start: #3b82f6;
            --color-sent-end: #1d4ed8;
            --color-delivered-start: #10b981;
            --color-delivered-end: #047857;
            --color-read-start: #22c55e;
            --color-read-end: #15803d;
            --color-replied-start: #6366f1;
            --color-replied-end: #4338ca;
            --color-failed-start: #ef4444;
            --color-failed-end: #b91c1c;
        }

        .content-body * {
            font-family: var(--primary-font);
        }

        /* Gradient Hero & Card Styles */
        .metric-card-wrapper {
            position: relative;
            overflow: hidden;
            border-radius: var(--card-border-radius);
            border: none;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
            transition: var(--transition-bezier);
            color: #fff;
            height: 100%;
            min-height: 140px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 24px;
            z-index: 1;
        }

        .metric-card-wrapper::after {
            content: '';
            position: absolute;
            width: 150px;
            height: 150px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            top: -50px;
            right: -50px;
            z-index: -1;
            transition: var(--transition-bezier);
        }

        .metric-card-wrapper:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.12);
        }

        .metric-card-wrapper:hover::after {
            transform: scale(1.2);
        }

        /* Gradients for status */
        .bg-sent {
            background: linear-gradient(135deg, var(--color-sent-start), var(--color-sent-end));
        }

        .bg-delivered {
            background: linear-gradient(135deg, var(--color-delivered-start), var(--color-delivered-end));
        }

        .bg-read {
            background: linear-gradient(135deg, var(--color-read-start), var(--color-read-end));
        }

        .bg-replied {
            background: linear-gradient(135deg, var(--color-replied-start), var(--color-replied-end));
        }

        .bg-failed {
            background: linear-gradient(135deg, var(--color-failed-start), var(--color-failed-end));
        }

        .metric-card-title {
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            opacity: 0.85;
        }

        .metric-card-value {
            font-size: 32px;
            font-weight: 800;
            line-height: 1;
            margin-top: 10px;
        }

        .metric-card-icon {
            position: absolute;
            bottom: 20px;
            right: 20px;
            font-size: 32px;
            opacity: 0.25;
        }

        /* Rate Cards (Delivery & Response rate charts) */
        .rate-card {
            background: #ffffff;
            border-radius: var(--card-border-radius);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
            padding: 24px;
            border: 1px solid #f1f5f9;
            height: 100%;
            display: flex;
            align-items: center;
            gap: 20px;
            transition: var(--transition-bezier);
        }

        .rate-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.06);
        }

        /* Circular Progress Bar */
        .circular-progress {
            position: relative;
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: conic-gradient(var(--progress-color, #3b82f6) var(--progress-degrees, 0deg), #e2e8f0 0deg);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .circular-progress::before {
            content: '';
            position: absolute;
            width: 66px;
            height: 66px;
            border-radius: 50%;
            background: #fff;
        }

        .circular-progress-value {
            position: relative;
            font-size: 15px;
            font-weight: 700;
            color: #1e293b;
        }

        /* Filters Section - Elegant Card */
        .filter-card {
            background: #ffffff;
            border-radius: var(--card-border-radius);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
            border: 1px solid #e2e8f0;
            padding: 24px;
            margin-bottom: 30px;
        }

        .filter-card-title {
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-control-custom {
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            padding: 10px 16px;
            font-size: 14px;
            font-weight: 500;
            color: #334155;
            transition: var(--transition-bezier);
            height: auto;
        }

        .form-control-custom:focus {
            background-color: #fff;
            border-color: #6366f1;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
            outline: none;
        }

        /* Custom Table Section */
        .table-card {
            background: #ffffff;
            border-radius: var(--card-border-radius);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
            border: 1px solid #e2e8f0;
            padding: 24px;
            margin-bottom: 30px;
        }

        .table-header-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .table-search-box {
            position: relative;
            min-width: 280px;
        }

        .table-search-box input {
            padding-left: 40px;
        }

        .table-search-box i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 14px;
        }

        .custom-table {
            margin-bottom: 0;
        }

        .custom-table thead th {
            background: #f8fafc;
            color: #475569;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.75px;
            padding: 16px 20px;
            border-bottom: 2px solid #e2e8f0;
            border-top: none;
        }

        .custom-table tbody tr {
            transition: var(--transition-bezier);
        }

        .custom-table tbody tr:hover {
            background-color: #f8fafc;
        }

        .custom-table tbody td {
            padding: 16px 20px;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
            color: #334155;
        }

        /* Candidate Info Badge */
        .candidate-name-link {
            font-weight: 700;
            color: #0f172a;
            transition: var(--transition-bezier);
        }

        .candidate-name-link:hover {
            color: #6366f1;
            text-decoration: underline;
        }

        /* Quick Action Copy Button */
        .btn-copy {
            background: none;
            border: none;
            color: #94a3b8;
            cursor: pointer;
            padding: 2px 6px;
            border-radius: 4px;
            transition: var(--transition-bezier);
        }

        .btn-copy:hover {
            background-color: #e2e8f0;
            color: #475569;
        }

        /* Micro Status Timeline Tracker inside table cell */
        .status-timeline-container {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .status-pipeline {
            display: flex;
            align-items: center;
            gap: 4px;
            font-size: 9px;
            text-transform: uppercase;
            font-weight: 700;
            color: #94a3b8;
        }

        .pipeline-step {
            width: 14px;
            height: 6px;
            border-radius: 10px;
            background-color: #e2e8f0;
            transition: var(--transition-bezier);
        }

        .pipeline-step.active-sent {
            background-color: var(--color-sent-start);
        }

        .pipeline-step.active-delivered {
            background-color: var(--color-delivered-start);
        }

        .pipeline-step.active-read {
            background-color: var(--color-read-start);
        }

        .pipeline-step.active-replied {
            background-color: var(--color-replied-start);
            animation: pulse-active 1.5s infinite;
        }

        @keyframes pulse-active {
            0% {
                opacity: 0.6;
            }

            50% {
                opacity: 1;
            }

            100% {
                opacity: 0.6;
            }
        }

        /* Modern Status Badge pill */
        .badge-modern {
            display: inline-block;
            padding: 6px 12px;
            font-size: 11px;
            font-weight: 700;
            border-radius: 50px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
        }

        .badge-modern-sent {
            background-color: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #dbeafe;
        }

        .badge-modern-delivered {
            background-color: #ecfdf5;
            color: #047857;
            border: 1px solid #d1fae5;
        }

        .badge-modern-read {
            background-color: #f0fdf4;
            color: #166534;
            border: 1px solid #dcfce7;
        }

        .badge-modern-replied {
            background-color: #eef2ff;
            color: #3730a3;
            border: 1px solid #e0e7ff;
            animation: pulse-border 2s infinite;
        }

        .badge-modern-failed {
            background-color: #fef2f2;
            color: #991b1b;
            border: 1px solid #fee2e2;
        }

        @keyframes pulse-border {
            0% {
                box-shadow: 0 0 0 0 rgba(99, 102, 241, 0.4);
            }

            70% {
                box-shadow: 0 0 0 6px rgba(99, 102, 241, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(99, 102, 241, 0);
            }
        }

        /* Premium Collapsible Parameter List styles */
        .param-list {
            display: flex;
            flex-direction: column;
            gap: 6px;
            max-width: 250px;
            align-items: flex-start;
        }

        .param-row {
            font-size: 12px;
            line-height: 1.4;
            display: flex;
            align-items: baseline;
            gap: 6px;
            width: 100%;
        }

        .param-key {
            font-weight: 700;
            color: #64748b;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            white-space: nowrap;
        }

        .param-val {
            color: #1e293b;
            word-break: break-all;
        }

        .param-link {
            color: #3b82f6;
            font-weight: 600;
            text-decoration: none;
            transition: var(--transition-bezier);
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .param-link:hover {
            color: #1d4ed8;
            text-decoration: underline;
        }

        /* Premium Live Chat Modal Design */
        .modal-whatsapp-header {
            background-color: #075e54;
            color: #ffffff;
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
            padding: 16px 24px;
        }

        .chat-user-avatar {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background-color: #e2e8f0;
            color: #075e54;
            font-weight: 700;
            font-size: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #fff;
        }

        .chat-header-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .modal-chat-body {
            background-color: #e5ddd5;
            background-image: url('https://user-images.githubusercontent.com/15075759/28719144-86dc0f70-73b1-11e7-911d-60d70fcded21.png');
            background-repeat: repeat;
            height: 480px;
            overflow-y: auto;
            padding: 24px;
        }

        .chat-bubble-modern {
            max-width: 75%;
            padding: 10px 14px 16px 14px;
            border-radius: 12px;
            margin-bottom: 16px;
            font-size: 14px;
            line-height: 1.5;
            position: relative;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.15);
            animation: bubble-fade-in 0.3s ease;
        }

        @keyframes bubble-fade-in {
            from {
                transform: translateY(10px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .chat-bubble-modern.outgoing {
            background-color: #d9fdd3;
            color: #111b21;
            margin-left: auto;
            border-top-right-radius: 0;
        }

        .chat-bubble-modern.incoming {
            background-color: #ffffff;
            color: #111b21;
            margin-right: auto;
            border-top-left-radius: 0;
        }

        .chat-bubble-meta-title {
            font-size: 11px;
            font-weight: 700;
            color: #128c7e;
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .chat-bubble-modern.outgoing .chat-bubble-meta-title {
            color: #075e54;
        }

        .chat-bubble-time {
            position: absolute;
            bottom: 4px;
            right: 8px;
            font-size: 9.5px;
            color: #667781;
            display: flex;
            align-items: center;
            gap: 3px;
        }

        /* WhatsApp Status Tickmarks */
        .status-tick {
            font-size: 12px;
            font-weight: normal;
        }

        .tick-sent {
            color: #8696a0;
        }

        .tick-delivered {
            color: #8696a0;
        }

        .tick-read {
            color: #53bdeb;
        }

        /* Custom Input Search for modal */
        .modal-chat-search {
            position: relative;
            margin-bottom: 15px;
        }

        .modal-chat-search input {
            border-radius: 50px;
            padding-left: 40px;
            background-color: #f0f2f5;
            border: none;
        }

        .modal-chat-search i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #667781;
        }

        .highlight-search {
            background-color: #fde047;
            font-weight: bold;
        }


        .tracking-table-wrapper {
            width: 100%;
            overflow-x: auto !important;
            overflow-y: hidden;
            -webkit-overflow-scrolling: touch;
        }

        #trackingReportTable {
            min-width: 1200px;
            white-space: nowrap;
        }

        /* Add To Pipeline column: text andar hi wrap ho, bagal wale column me na ghuse */
        #trackingReportTable td.pipeline-cell {
            white-space: normal;
            min-width: 240px;
            max-width: 260px;
        }

        .pipeline-position+.select2-container .select2-selection--single {
            height: 38px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            text-align: left;
        }

        .pipeline-position+.select2-container .select2-selection__rendered {
            line-height: 36px;
        }

        .pipeline-position+.select2-container .select2-selection__arrow {
            height: 36px;
        }

        .pipeline-msg {
            display: block;
            margin-top: 4px;
            font-size: 12px;
            line-height: 1.4;
            white-space: normal;
            word-break: break-word;
        }
    </style>
    <style>
        #waRemarkModal .modal-content {
            border: none;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 25px 60px rgba(30, 27, 75, 0.35);
        }

        .wrm-header {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            padding: 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .wrm-title {
            color: #fff;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            margin: 0;
        }

        .wrm-sub {
            color: rgba(255, 255, 255, 0.75);
            font-size: 12px;
            margin-top: 2px;
        }

        .wrm-close {
            width: 34px;
            height: 34px;
            border: none;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.22);
            color: #fff;
            font-size: 22px;
            line-height: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background 0.2s;
        }

        .wrm-close:hover {
            background: rgba(255, 255, 255, 0.35);
        }

        .wrm-body {
            background: #f5f6fb;
            padding: 22px;
            max-height: 360px;
            overflow-y: auto;
        }

        .wrm-timeline {
            position: relative;
            padding-left: 34px;
        }

        .wrm-timeline::before {
            content: '';
            position: absolute;
            left: 11px;
            top: 14px;
            bottom: 14px;
            width: 2px;
            background: #dfe2ee;
        }

        .wrm-item {
            position: relative;
            margin-bottom: 16px;
        }

        .wrm-item:last-child {
            margin-bottom: 0;
        }

        .wrm-dot {
            position: absolute;
            left: -31px;
            top: 14px;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: #fff;
            border: 2px solid #7c3aed;
        }

        .wrm-dot::after {
            content: '';
            position: absolute;
            top: 3px;
            left: 3px;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #7c3aed;
        }

        .wrm-card {
            background: #fff;
            border-left: 4px solid #7c3aed;
            border-radius: 10px;
            padding: 14px 18px;
            box-shadow: 0 4px 14px rgba(17, 24, 39, 0.06);
        }

        .wrm-card-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 6px;
        }

        .wrm-type {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #7c3aed;
        }

        .wrm-date {
            font-size: 12px;
            color: #9ca3af;
            white-space: nowrap;
        }

        .wrm-text {
            font-size: 15px;
            color: #1f2937;
            white-space: pre-wrap;
            word-break: break-word;
            margin-bottom: 4px;
        }

        .wrm-by {
            font-size: 12px;
            color: #6b7280;
        }

        .wrm-empty {
            text-align: center;
            color: #9ca3af;
            padding: 30px 0;
            font-size: 14px;
        }

        .wrm-footer {
            background: #fff;
            border-top: 1px solid #eceef5;
            padding: 16px 22px;
            display: flex;
            align-items: flex-end;
            gap: 12px;
        }

        .wrm-footer textarea {
            flex: 1;
            min-height: 100px;
            border: 1px solid #c7c9f5;
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 14px;
            resize: vertical;
        }

        .wrm-footer textarea:focus {
            outline: none;
            border-color: #7c3aed;
            box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.12);
        }

        .wrm-add {
            border: none;
            border-radius: 10px;
            padding: 11px 20px;
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            color: #fff;
            font-weight: 600;
            white-space: nowrap;
            box-shadow: 0 8px 20px rgba(79, 70, 229, 0.35);
            cursor: pointer;
        }

        .wrm-add:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }

        .wrm-msg {
            background: #fff;
            padding: 0 22px 12px;
            font-size: 12px;
        }

        .wrm-msg:empty {
            display: none;
        }
    </style>
    <div class="content-body">
        <div class="container-fluid">
            <!-- Title & Page Header -->
            <div class="row align-items-center mb-4">
                <div class="col-sm-8 col-12">
                    <h2 class="text-black font-w800 mb-1" style="letter-spacing: -0.5px;">WhatsApp Message Monitoring</h2>
                    <p class="text-muted mb-0">Track real-time candidate delivery states, replies, and timeline dispatches.
                    </p>
                </div>
                <div class="col-sm-4 col-12 text-sm-right mt-3 mt-sm-0">
                    <button onclick="exportReportToCSV()" class="btn btn-outline-success btn-rounded font-w600 shadow-sm">
                        <i class="fa fa-file-excel-o mr-1"></i> Export Filtered Logs
                    </button>
                </div>
            </div>

            <!-- Metrics & Interactive Analytics Panel -->
            <div class="row mb-4">
                <!-- Sent Box -->
                <div class="col-xl-2 col-md-4 col-sm-6 mb-3">
                    <div class="metric-card-wrapper bg-sent">
                        <div class="metric-card-title">Sent Templates</div>
                        <div class="metric-card-value" id="metric-sent">
                            <div class="spinner-border spinner-border-sm text-white" role="status"
                                style="border-width: 0.15em; width: 1.25rem; height: 1.25rem;"></div>
                        </div>
                        <i class="fa fa-paper-plane metric-card-icon"></i>
                    </div>
                </div>
                <!-- Delivered Box -->
                <div class="col-xl-2 col-md-4 col-sm-6 mb-3">
                    <div class="metric-card-wrapper bg-delivered">
                        <div class="metric-card-title">Delivered</div>
                        <div class="metric-card-value" id="metric-delivered">
                            <div class="spinner-border spinner-border-sm text-white" role="status"
                                style="border-width: 0.15em; width: 1.25rem; height: 1.25rem;"></div>
                        </div>
                        <i class="fa fa-check metric-card-icon"></i>
                    </div>
                </div>
                <!-- Read Box -->
                <div class="col-xl-2 col-md-4 col-sm-6 mb-3">
                    <div class="metric-card-wrapper bg-read">
                        <div class="metric-card-title">Read</div>
                        <div class="metric-card-value" id="metric-read">
                            <div class="spinner-border spinner-border-sm text-white" role="status"
                                style="border-width: 0.15em; width: 1.25rem; height: 1.25rem;"></div>
                        </div>
                        <i class="fa fa-check-circle metric-card-icon"></i>
                    </div>
                </div>
                <!-- Replied Box -->
                <div class="col-xl-2 col-md-4 col-sm-6 mb-3">
                    <div class="metric-card-wrapper bg-replied">
                        <div class="metric-card-title">Replied</div>
                        <div class="metric-card-value" id="metric-replied">
                            <div class="spinner-border spinner-border-sm text-white" role="status"
                                style="border-width: 0.15em; width: 1.25rem; height: 1.25rem;"></div>
                        </div>
                        <i class="fa fa-reply-all metric-card-icon"></i>
                    </div>
                </div>
                <!-- Failed Box -->
                <div class="col-xl-2 col-md-4 col-sm-6 mb-3">
                    <div class="metric-card-wrapper bg-failed">
                        <div class="metric-card-title">Failed</div>
                        <div class="metric-card-value" id="metric-failed">
                            <div class="spinner-border spinner-border-sm text-white" role="status"
                                style="border-width: 0.15em; width: 1.25rem; height: 1.25rem;"></div>
                        </div>
                        <i class="fa fa-exclamation-triangle metric-card-icon"></i>
                    </div>
                </div>

                <!-- Delivery Rate Card -->
                <div class="col-xl-2 col-md-6 col-12 mb-3">
                    <div class="rate-card">
                        <div class="circular-progress" id="gauge-delivery"
                            style="--progress-color: #10b981; --progress-degrees: 0deg;">
                            <div class="circular-progress-value" id="val-delivery">0%</div>
                        </div>
                        <div>
                            <div
                                style="font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">
                                Delivery Rate</div>
                            <div style="font-size: 16px; font-weight: 800; color: #1e293b;">Dispatched</div>
                        </div>
                    </div>
                </div>

                <!-- Response Rate Card -->
                <div class="col-xl-2 col-md-6 col-12 mb-3">
                    <div class="rate-card">
                        <div class="circular-progress" id="gauge-response"
                            style="--progress-color: #6366f1; --progress-degrees: 0deg;">
                            <div class="circular-progress-value" id="val-response">0%</div>
                        </div>
                        <div>
                            <div
                                style="font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">
                                Response Rate</div>
                            <div style="font-size: 16px; font-weight: 800; color: #1e293b;">Campaigns</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filter Form Panel -->
            <div class="filter-card">
                <div class="filter-card-title">
                    <i class="fa fa-sliders text-indigo"></i> Filter Message dispatches
                </div>
                <form method="GET" action="{{ route('whatsapp.monitoring.report') }}">
                    <div class="row align-items-end">
                        <div class="col-md-3 col-sm-6 mb-3">
                            <label class="form-label font-w600 text-dark mb-1">Select Parent</label>
                            <select name="parent_id" id="parent_id" class="form-control form-control-custom"
                                onchange="getChildRecruiters(this.value)">
                                <option value="">-- Select Parent --</option>
                                @foreach ($allParents as $role => $users)
                                    @if (count($users))
                                        <optgroup label="{{ $role }}">
                                            @foreach ($users as $id => $user)
                                                <option value="{{ $id }}"
                                                    {{ request('parent_id') == $id ? 'selected' : '' }}>{{ $user }}
                                                </option>
                                            @endforeach
                                        </optgroup>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-3">
                            <label class="form-label font-w600 text-dark mb-1">Select Child</label>
                            <select name="child_id" id="child_id" class="form-control form-control-custom">
                                <option value="0">All</option>
                                @if (!empty($dropdownChildren))
                                    @foreach ($dropdownChildren as $child)
                                        <option value="{{ $child->id }}"
                                            {{ request('child_id') == $child->id ? 'selected' : '' }}>{{ $child->name }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-3">
                            <label class="form-label font-w600 text-dark mb-1">Filter Template</label>
                            <select name="template_name" class="form-control form-control-custom">
                                <option value="">-- All Templates --</option>
                                @foreach ($templatesList as $key => $name)
                                    <option value="{{ $key }}"
                                        {{ request('template_name') == $key ? 'selected' : '' }}>{{ $name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-3">
                            <label class="form-label font-w600 text-dark mb-1">Filter Status</label>
                            <select name="status" class="form-control form-control-custom">
                                <option value="">-- All Status --</option>
                                <option value="sent" {{ request('status') == 'sent' ? 'selected' : '' }}>Sent</option>
                                <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>
                                    Delivered</option>
                                <option value="read" {{ request('status') == 'read' ? 'selected' : '' }}>Read</option>
                                <option value="replied" {{ request('status') == 'replied' ? 'selected' : '' }}>Replied
                                </option>
                                <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Failed
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="row align-items-end mt-2">
                        <div class="col-md-4 col-sm-6 mb-3">
                            <label class="form-label font-w600 text-dark mb-1">Recipient Number</label>
                            <input type="text" name="recipient_number" value="{{ request('recipient_number') }}"
                                placeholder="Enter phone digits" class="form-control form-control-custom">
                        </div>
                        <div class="col-md-4 col-sm-6 mb-3">
                            <label class="form-label font-w600 text-dark mb-1">From Date</label>
                            <input type="date" name="date_from" value="{{ request('date_from') }}"
                                class="form-control form-control-custom">
                        </div>
                        <div class="col-md-4 col-sm-6 mb-3">
                            <label class="form-label font-w600 text-dark mb-1">To Date</label>
                            <input type="date" name="date_to" value="{{ request('date_to') }}"
                                class="form-control form-control-custom">
                        </div>



                        <div class="col-md-4 mb-3">
                            <label>Pipeline</label>
                            <select name="pipeline" class="form-control">
                                <option value="">-- All --</option>
                                <option value="sourcing" {{ request('pipeline') === 'sourcing' ? 'selected' : '' }}>In
                                    Pipeline (Sourcing)</option>
                                <option value="added" {{ request('pipeline') === 'added' ? 'selected' : '' }}>In Pipeline
                                    (Any Stage)</option>
                                <option value="not_added" {{ request('pipeline') === 'not_added' ? 'selected' : '' }}>Not
                                    in Pipeline</option>
                            </select>
                        </div>


                    </div>



                    <div class="row mt-2">
                        <div class="col-12 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary btn-rounded mr-2 px-4"><i
                                    class="fa fa-filter mr-1"></i> Apply Filters</button>
                            <a href="{{ route('whatsapp.monitoring.report') }}" class="btn btn-light btn-rounded px-4"><i
                                    class="fa fa-refresh mr-1"></i> Reset</a>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Messages Log List Section -->
            <div class="table-card">
                <div class="table-header-row">
                    <h4 class="text-black font-w700 mb-0">Message Tracking Logs</h4>

                    <!-- Live Client-side search -->
                    <div class="table-search-box">
                        <i class="fa fa-search"></i>
                        <input type="text" id="liveSearchInput" onkeyup="liveFilterLogs()"
                            placeholder="Real-time filter results..." class="form-control form-control-custom">
                    </div>
                </div>

                <div class="table-responsive tracking-table-wrapper">
                    <table class="table custom-table" id="trackingReportTable">
                        <thead>
                            <tr>
                                <th>Candidate / Contact</th>
                                <th>Recruiter</th>
                                <th>WhatsApp Template</th>
                                <th>Status Badge</th>
                                <th>Sent Timestamp</th>
                                <th>Last Reply Msg</th>
                                <th class="text-center">Live Chat</th>
                                <th>Add To Pipelins</th>
                                <th>Go To Pipelins</th>
                                <th>Remark</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($reportItems as $item)
                                <tr class="log-row-item">
                                    <!-- Candidate Phone -->
                                    <td class="candidate-cell"
                                        data-val="{{ $item['candidate_name'] }} {{ $item['recipient_number'] }}">
                                        @if ($item['candidate_id'])
                                            <a href="/candidates/{{ $item['candidate_id'] }}" target="_blank"
                                                class="candidate-name-link">
                                                {{ $item['candidate_name'] }}
                                            </a>
                                        @else
                                            <strong>{{ $item['candidate_name'] }}</strong>
                                        @endif
                                        <div class="text-muted d-flex align-items-center mt-1"
                                            style="font-size: 12px; gap: 4px;">
                                            <span>+{{ $item['recipient_number'] }}</span>
                                            <button class="btn-copy"
                                                onclick="copyValue('{{ $item['recipient_number'] }}')"
                                                title="Copy Phone Number">
                                                <i class="fa fa-copy" style="font-size: 11px;"></i>
                                            </button>
                                        </div>
                                    </td>
                                    <!-- Recruiter Name -->
                                    <td class="recruiter-cell" data-val="{{ $item['sender_name'] ?? 'System' }}">
                                        <span
                                            class="badge light badge-primary">{{ $item['sender_name'] ?? 'System' }}</span>
                                    </td>
                                    <!-- Template Name -->
                                    <td class="template-cell"
                                        data-val="{{ $templatesList[$item['template_name']] ?? $item['template_name'] }}">
                                        <span class="font-w600 text-dark" style="font-size: 14px;">
                                            {{ $templatesList[$item['template_name']] ?? $item['template_name'] }}
                                        </span>
                                    </td>


                                    <!-- Status Badge Column -->
                                    <td class="status-cell" data-val="{{ $item['status'] }}">
                                        <span class="badge-modern badge-modern-{{ $item['status'] }}">
                                            @if ($item['status'] === 'replied')
                                                <i class="fa fa-reply mr-1"></i>
                                            @endif
                                            {{ $item['status'] }}
                                        </span>
                                    </td>
                                    <!-- Sent timestamp -->
                                    <td>
                                        <div class="text-black font-w600" style="font-size: 13.5px;">
                                            {{ $item['sent_at'] ? \Carbon\Carbon::parse($item['sent_at'])->timezone('Asia/Kolkata')->format('d M Y') : 'N/A' }}
                                        </div>
                                        <small class="text-muted">
                                            {{ $item['sent_at'] ? \Carbon\Carbon::parse($item['sent_at'])->timezone('Asia/Kolkata')->format('h:i A') : '' }}
                                        </small>
                                    </td>
                                    <!-- Last Reply text content -->
                                    <td>
                                        @if ($item['reply_text'])
                                            <div class="text-black font-w600"
                                                style="max-width: 250px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; font-size: 13px;"
                                                title="{{ $item['reply_text'] }}">
                                                <i class="fa fa-quote-left text-primary mr-1"
                                                    style="font-size: 11px;"></i>{{ $item['reply_text'] }}
                                            </div>
                                            <small class="text-muted">
                                                {{ $item['replied_at'] ? \Carbon\Carbon::parse($item['replied_at'])->timezone('Asia/Kolkata')->format('d M, h:i A') : '' }}
                                            </small>
                                        @elseif($item['status'] === 'replied')
                                            <span class="text-primary font-w600" style="font-size: 13px;"><i
                                                    class="fa fa-comments-o mr-1"></i>
                                                Open Chat Timeline</span>
                                        @else
                                            <span class="text-muted" style="font-size: 12px;"><i
                                                    class="fa fa-circle-thin mr-1"></i> No
                                                Response</span>
                                        @endif
                                    </td>
                                    <!-- Live chat timeline action -->
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-outline-indigo btn-rounded px-3 font-w600 shadow-sm"
                                            onclick="openChatTimeline('{{ $item['recipient_number'] }}', '{{ $item['candidate_name'] }}')">
                                            <i class="fa fa-whatsapp mr-1 text-success"></i> View Chat
                                        </button>
                                    </td>

                                    @php
                                        $sentAt = $item['sent_at'] ? \Carbon\Carbon::parse($item['sent_at']) : null;
                                        $allAdded = $item['candidate_id']
                                            ? $addedPipelines[$item['candidate_id']] ?? collect()
                                            : collect();

                                        // Dropdown ka "(Added)": pichhle 6 mahine ki koi bhi entry
                                        $addedIds = $allAdded->pluck('position_id')->all();

                                        // "Added to ..." aur Go To Pipeline: sirf message bhejne ke BAAD wali entry
                                        $added = $sentAt
                                            ? $allAdded
                                                ->filter(
                                                    fn($p) => $p->created_at &&
                                                        \Carbon\Carbon::parse($p->created_at)->gte($sentAt),
                                                )
                                                ->values()
                                            : collect();

                                        $lastAdded = $added->last();
                                    @endphp
                                    <td class="pipeline-cell">
                                        @if ($positions->isNotEmpty())
                                            <select class="form-control pipeline-position"
                                                data-candidate="{{ $item['candidate_id'] }}"
                                                data-name="{{ $item['candidate_name'] }}"
                                                {{ $item['candidate_id'] ? '' : 'disabled' }}>
                                                <option value="">-select-</option>
                                                @foreach ($positions as $position)
                                                    @php $isAdded = in_array($position->id, $addedIds); @endphp
                                                    <option value="{{ $position->id }}">
                                                        {{ $position->position_name }}{{ $isAdded ? ' (Added)' : '' }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @if (!$item['candidate_id'])
                                                <small class="pipeline-msg text-muted">Candidate not in database</small>
                                            @elseif ($added->isNotEmpty())
                                                <small class="pipeline-msg text-success">Added to
                                                    {{ $added->pluck('position_name')->unique()->implode(', ') }}</small>
                                            @else
                                                <small class="pipeline-msg"></small>
                                            @endif
                                        @else
                                            <small class="text-muted">No position allotted</small>
                                        @endif
                                    </td>

                                    <td>
                                        @if ($lastAdded)
                                            <a href="{{ url('position/pipeline', $lastAdded->position_id) }}"
                                                class="btn btn-primary btn-sm">Go To Pipeline</a>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>

                                    <td>
                                        <button type="button" class="btn btn-primary btn-sm wa-remark-open"
                                            data-lead="{{ $item['id'] }}"
                                            data-name="{{ $item['candidate_name'] }}">Add Remark</button>
                                        <small class="d-block mt-1 text-muted wa-remark-last"
                                            data-lead="{{ $item['id'] }}">{{ $lastRemarks[$item['id']] ?? '' }}</small>
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center py-5">
                                        <div class="text-muted py-4">
                                            <i class="fa fa-comments fa-4x mb-3 text-light"></i>
                                            <p style="font-size: 16px; font-weight: 600;">No WhatsApp monitoring logs found
                                                matching your
                                                criteria.</p>
                                            <a href="{{ route('whatsapp.monitoring.report') }}"
                                                class="btn btn-primary btn-sm btn-rounded mt-2 px-4">Clear All Filters</a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Custom Offset Pagination -->
                @if ($totalPages > 1)
                    <div class="d-flex justify-content-between align-items-center mt-4 flex-wrap gap-15">
                        <div class="text-muted font-w500" style="font-size: 14px;">
                            Showing page <strong>{{ $currentPage }}</strong> of <strong>{{ $totalPages }}</strong>
                            pages
                        </div>
                        <ul class="pagination pagination-circle mb-0">
                            <!-- Previous Page Link -->
                            <li class="page-item page-indicator {{ $currentPage == 1 ? 'disabled' : '' }}">
                                <a class="page-link shadow-sm"
                                    href="{{ $currentPage > 1 ? request()->fullUrlWithQuery(['page' => $currentPage - 1]) : '#' }}">
                                    <i class="la la-angle-left"></i>
                                </a>
                            </li>

                            <!-- Page Numbers -->
                            @for ($i = max(1, $currentPage - 3); $i <= min($totalPages, $currentPage + 3); $i++)
                                <li class="page-item {{ $currentPage == $i ? 'active' : '' }}">
                                    <a class="page-link shadow-sm"
                                        href="{{ request()->fullUrlWithQuery(['page' => $i]) }}">{{ $i }}</a>
                                </li>
                            @endfor

                            <!-- Next Page Link -->
                            <li class="page-item page-indicator {{ $currentPage == $totalPages ? 'disabled' : '' }}">
                                <a class="page-link shadow-sm"
                                    href="{{ $currentPage < $totalPages ? request()->fullUrlWithQuery(['page' => $currentPage + 1]) : '#' }}">
                                    <i class="la la-angle-right"></i>
                                </a>
                            </li>
                        </ul>
                    </div>
                @endif
            </div>
        </div>
    </div>


    <!-- Remark History Modal -->
    <div class="modal fade" id="waRemarkModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="wrm-header">
                    <div>
                        <h5 class="wrm-title">Remark History</h5>
                        <div class="wrm-sub" id="waRemarkName"></div>
                    </div>
                    <button type="button" class="wrm-close wa-remark-close" aria-label="Close">&times;</button>
                </div>

                <input type="hidden" id="waRemarkLead">
                <div class="wrm-body" id="waRemarkHistory"></div>

                <div class="wrm-footer">
                    <textarea id="waRemarkText" maxlength="1000" placeholder="Write what happened in this conversation ..."></textarea>
                    <button type="button" class="wrm-add" id="waRemarkSave">
                        <i class="fa fa-paper-plane"></i> Add Remark
                    </button>
                </div>
                <div class="wrm-msg" id="waRemarkMsg"></div>
            </div>
        </div>
    </div>

    <!-- Premium WhatsApp Chat Timeline Modal -->
    <div class="modal fade" id="whatsappChatModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content"
                style="border-radius: 12px; border: none; overflow: hidden; box-shadow: 0 20px 50px rgba(0,0,0,0.3);">
                <div class="modal-header modal-whatsapp-header d-flex align-items-center justify-content-between">
                    <div class="chat-header-info">
                        <div class="chat-user-avatar" id="avatarInitials">WA</div>
                        <div>
                            <h5 class="modal-title font-w700 text-white mb-0" id="chatModalCandidateName">Candidate Chat
                            </h5>
                            <small class="text-white-50 font-w500" id="recipientPhoneNumberText"></small>
                        </div>
                    </div>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close"
                        style="opacity: 0.9;">
                        <span aria-hidden="true" style="font-size: 24px;">&times;</span>
                    </button>
                </div>

                <div class="modal-body p-3 bg-light">
                    <div class="modal-chat-search">
                        <i class="fa fa-search"></i>
                        <input type="text" id="chatSearchInput" onkeyup="filterChatBubbles()"
                            placeholder="Search keywords inside this chat..." class="form-control">
                    </div>

                    <div class="modal-chat-body" id="chatTimelineArea"></div>
                </div>

                <div class="modal-footer border-0 bg-white justify-content-end p-3">
                    <button type="button" class="btn btn-secondary btn-rounded px-4" data-dismiss="modal">Close
                        Timeline</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // WhatsApp Template Definitions for chat reconstruction
        const TEMPLATES_DEFINITION = {
            'interview_schedule': {
                header: 'Interview Scheduled 📅',
                headerImage: 'https://wfadmanager.astro-buddy.in/api/media/93d565e9-44aa-44fa-baf6-3b65255d0321/preview',
                body: 'Dear @{{ name }},\n\nYour interview has been scheduled for the position of @{{ job_title }}.\n\n📅 Date: @{{ date }}\n⏰ Time: @{{ time }}\n📍 Location/Venue: @{{ location }}\n\nFor preparation material and tips, please visit:\n@{{ link }}\n\nIf you have any questions, please contact @{{ source }} at @{{ mobile }}.\n\nRegards,\nTeam White Force',
                footer: 'White Force Recruitment Services',
                buttons: [{
                    text: 'Preparation Tips',
                    url: '@{{ link }}'
                }]
            },
            'related_candidate': {
                body: 'Dear @{{ name }},\n\nWe have an exciting career opportunity for you for the position of @{{ job_title }}.\n\n🔗 Please review the details and apply here:\n@{{ link }}\n\n📞 In case of any questions, call us at: @{{ phone }}\n\nRegards,\nTeam White Force',
                footer: 'White Force Recruitment Services'
            },
            'related_candidate_4': {
                body: 'Dear @{{ name }},\n\nWe have an exciting career opportunity for you for the position of @{{ job_title }}.\n\n📞 In case of any questions, call us at: @{{ phone }}\n\nRegards,\nTeam White Force',
                footer: 'White Force Recruitment Services'
            },
            'not_atended_candidate': {
                header: 'Missed Interview Alert ⚠️',
                headerImage: 'https://wfadmanager.astro-buddy.in/api/media/83bbc263-0296-4a51-b595-a27bb8a4889f/preview',
                body: 'Dear @{{ 1 }},\n\nYou did not attend your scheduled interview for the position of @{{ 2 }} on @{{ 3 }}.\n\n📞 Please contact @{{ 4 }} at @{{ 5 }} as soon as possible to reschedule your interview.\n\nRegards,\nTeam White Force',
                footer: 'White Force Recruitment Services'
            },
            'clone_nsdc_1': {
                body: 'Dear @{{ name }},\n\n@{{ p1 }}\n\n📅 Date: @{{ date }}\n\n@{{ p2 }}\n\n@{{ p3 }}\n\n@{{ p4 }}\n\n📞 Contact: @{{ contact }}\n✉️ Email: @{{ email_link }}\n\nRegards,\n@{{ team }}',
                footer: 'White Force & NSDC Collaboration'
            },
            'nsdc_2': {
                body: 'Dear @{{ name }},\n\nThank you for your interest in NSDC Certified HR Training.\n\nOur coordinator will contact you at @{{ phone }} shortly.\n\nRegards,\nTeam White Force',
                footer: 'White Force & NSDC Collaboration'
            }
        };

        // Helper to render template messages from parameters
        function renderTemplateMessage(templateName, params) {
            const template = TEMPLATES_DEFINITION[templateName];
            if (!template) return null;

            let parsedParams = params;
            if (typeof parsedParams === 'string') {
                try {
                    parsedParams = JSON.parse(parsedParams);
                } catch (e) {}
            }

            // Normalize params to a standard key-value map
            const paramsMap = {};
            if (parsedParams) {
                if (Array.isArray(parsedParams)) {
                    parsedParams.forEach((item, idx) => {
                        if (item && typeof item === 'object' && item.name !== undefined && item.value !==
                            undefined) {
                            paramsMap[item.name] = item.value;
                        } else {
                            paramsMap[idx + 1] = item;
                            paramsMap[idx] = item;
                        }
                    });
                } else if (typeof parsedParams === 'object') {
                    Object.entries(parsedParams).forEach(([k, v]) => {
                        paramsMap[k] = v;
                    });
                }
            }

            const replacePlaceholders = (text) => {
                if (!text) return '';
                let result = text;
                Object.entries(paramsMap).forEach(([key, val]) => {
                    const rx = new RegExp('\\{\\{\\s*' + key + '\\s*\\}\\}', 'g');
                    result = result.replace(rx, val || '');
                });
                return result;
            };

            const headerText = replacePlaceholders(template.header);
            const bodyText = replacePlaceholders(template.body);
            const footerText = replacePlaceholders(template.footer);

            let renderedButtons = [];
            if (template.buttons) {
                renderedButtons = template.buttons.map(btn => {
                    return {
                        text: btn.text,
                        url: replacePlaceholders(btn.url)
                    };
                });
            }

            return {
                headerText,
                bodyText,
                footerText,
                buttons: renderedButtons
            };
        }

        // Copy to clipboard helper
        function copyValue(text) {
            navigator.clipboard.writeText(text).then(() => {
                alert('Phone number +' + text + ' copied to clipboard!');
            }).catch(err => {
                console.error('Failed to copy text: ', err);
            });
        }

        // Client-side instant live table search
        function liveFilterLogs() {
            const input = document.getElementById('liveSearchInput').value.toLowerCase();
            const rows = document.getElementsByClassName('log-row-item');

            for (let i = 0; i < rows.length; i++) {
                const candText = rows[i].getElementsByClassName('candidate-cell')[0]?.getAttribute('data-val')
                    ?.toLowerCase() || '';
                const recruiterText = rows[i].getElementsByClassName('recruiter-cell')[0]?.getAttribute('data-val')
                    ?.toLowerCase() || '';
                const tempText = rows[i].getElementsByClassName('template-cell')[0]?.getAttribute('data-val')
                    ?.toLowerCase() || '';
                const statusText = rows[i].getElementsByClassName('status-cell')[0]?.getAttribute('data-val')
                    ?.toLowerCase() || '';

                if (candText.includes(input) || recruiterText.includes(input) || tempText.includes(input) || statusText
                    .includes(input)) {
                    rows[i].style.display = "";
                } else {
                    rows[i].style.display = "none";
                }
            }
        }

        // Client-side CSV export of filtered tracking rows
        function exportReportToCSV() {
            const rows = document.querySelectorAll('#trackingReportTable tbody tr');
            let csvContent = "data:text/csv;charset=utf-8,";
            csvContent += "Candidate Name,Phone Number,Recruiter,Template,Status,Sent Date\n";

            let recordsFound = false;

            rows.forEach(row => {
                // Check if row is currently visible (respect active filter searches)
                if (row.style.display !== "none" && !row.querySelector('td[colspan]')) {
                    recordsFound = true;
                    const candidateName = row.querySelector('.candidate-cell strong')?.textContent?.trim() ||
                        row.querySelector('.candidate-name-link')?.textContent?.trim() || "";
                    const phoneNumber = row.querySelector('.candidate-cell div span')?.textContent?.trim()?.replace(
                        '+', '') || "";
                    const recruiter = row.querySelector('.recruiter-cell span')?.textContent?.trim() || "";
                    const templateName = row.querySelector('.template-cell')?.getAttribute('data-val')?.trim() ||
                        "";
                    const status = row.querySelector('.status-cell')?.getAttribute('data-val')?.trim() || "";
                    const sentTime = row.querySelector('td:nth-child(7) .text-black')?.textContent?.trim() || "";

                    // Escape double quotes in CSV fields
                    const cleanName = candidateName.replace(/"/g, '""');
                    const cleanRecruiter = recruiter.replace(/"/g, '""');
                    const cleanTemplate = templateName.replace(/"/g, '""');

                    csvContent +=
                        `"${cleanName}","${phoneNumber}","${cleanRecruiter}","${cleanTemplate}","${status}","${sentTime}"\n`;
                }
            });

            if (!recordsFound) {
                alert('No records available to export.');
                return;
            }

            const encodedUri = encodeURI(csvContent);
            const link = document.createElement("a");
            link.setAttribute("href", encodedUri);

            const timestamp = new Date().toISOString().substring(0, 10);
            link.setAttribute("download", `whatsapp_monitoring_report_${timestamp}.csv`);
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }

        // Search keywords inside modal chat bubbles
        function filterChatBubbles() {
            const searchText = document.getElementById('chatSearchInput').value.toLowerCase();
            const bubbles = document.querySelectorAll('.chat-bubble-modern');

            bubbles.forEach(bubble => {
                const bodyDiv = bubble.querySelector('.bubble-text-content');
                if (!bodyDiv) return;

                const rawText = bodyDiv.getAttribute('data-raw') || bodyDiv.textContent;

                if (searchText.trim() === '') {
                    bodyDiv.innerHTML = rawText;
                    bubble.style.display = '';
                    return;
                }

                if (rawText.toLowerCase().includes(searchText)) {
                    bubble.style.display = '';
                    // Highlight keyword
                    const regex = new RegExp(`(${searchText})`, 'gi');
                    bodyDiv.innerHTML = rawText.replace(regex, '<span class="highlight-search">$1</span>');
                } else {
                    bubble.style.display = 'none';
                }
            });
        }

        // Fetch conversation timeline and build modal
        function openChatTimeline(phone, candidateName) {
            const chatArea = document.getElementById('chatTimelineArea');
            const modalName = document.getElementById('chatModalCandidateName');
            const phoneText = document.getElementById('recipientPhoneNumberText');
            const avatarBox = document.getElementById('avatarInitials');
            const searchInput = document.getElementById('chatSearchInput');

            // Reset Search field
            searchInput.value = '';

            modalName.textContent = candidateName;
            phoneText.textContent = `+${phone}`;

            // Calculate Avatar Initials
            if (candidateName) {
                const parts = candidateName.trim().split(' ');
                avatarBox.textContent = parts.map(p => p[0]).join('').substring(0, 2).toUpperCase();
            } else {
                avatarBox.textContent = 'WA';
            }

            chatArea.innerHTML = `
            <div class="d-flex align-items-center justify-content-center h-100 flex-column text-muted" style="min-height: 300px;">
                <div class="spinner-border text-teal mb-3" role="status" style="width: 3rem; height: 3rem; color: #075e54;"></div>
                <div class="font-w600" style="color: #075e54;">Retrieving secure conversation log...</div>
            </div>
        `;

            // Trigger Modal
            $('#whatsappChatModal').modal('show');

            // Fetch Timeline from AJAX route
            fetch(`whatsapp-monitoring-report/conversation/${phone}`)
                .then(res => {
                    if (!res.ok) throw new Error('Failed to load conversation timeline');
                    return res.json();
                })
                .then(data => {
                    if (!data.success || !data.conversation || data.conversation.length === 0) {
                        chatArea.innerHTML = `
                        <div class="d-flex align-items-center justify-content-center h-100 flex-column text-muted py-5" style="min-height: 300px;">
                            <i class="fa fa-comments-o fa-4x mb-3 text-muted" style="opacity: 0.5;"></i>
                            <div class="font-w600" style="font-size: 16px;">No conversation history found.</div>
                            <small class="text-muted mt-1">This user hasn't received templates or replied yet.</small>
                        </div>
                    `;
                        return;
                    }

                    chatArea.innerHTML = ''; // clear loading state
                    const timeline = data.conversation;

                    // Sort chronological
                    timeline.sort((a, b) => new Date(a.sent_at) - new Date(b.sent_at));

                    // Map outgoing templates to show references
                    const templatesMap = {};
                    timeline.forEach(msg => {
                        if (msg.direction === 'outgoing') {
                            templatesMap[msg.message_id] = msg.template_name;
                        }
                    });

                    timeline.forEach(msg => {
                        const isOutgoing = msg.direction === 'outgoing';
                        const bubble = document.createElement('div');
                        bubble.className = `chat-bubble-modern ${isOutgoing ? 'outgoing' : 'incoming'}`;

                        let contentHtml = '';
                        const timeString = new Date(msg.sent_at).toLocaleString('en-IN', {
                            day: '2-digit',
                            month: 'short',
                            hour: '2-digit',
                            minute: '2-digit',
                            hour12: true
                        });

                        // Tick marks depending on Meta status
                        let tickIconHtml = '';
                        if (isOutgoing) {
                            const status = msg.status ? msg.status.toLowerCase() : '';
                            if (status === 'read' || status === 'replied') {
                                tickIconHtml =
                                    '<span class="status-tick tick-read"><i class="fa fa-check-circle"></i></span>';
                            } else if (status === 'delivered') {
                                tickIconHtml =
                                    '<span class="status-tick tick-delivered"><i class="fa fa-check"></i><i class="fa fa-check" style="margin-left: -6px;"></i></span>';
                            } else if (status === 'sent') {
                                tickIconHtml =
                                    '<span class="status-tick tick-sent"><i class="fa fa-check"></i></span>';
                            } else if (status === 'failed') {
                                tickIconHtml =
                                    '<span class="status-tick text-danger" title="Message Failed"><i class="fa fa-exclamation-circle"></i></span>';
                            }
                        }

                        if (isOutgoing) {
                            let params = msg.template_params_json;
                            if (typeof params === 'string') {
                                try {
                                    params = JSON.parse(params);
                                } catch (e) {}
                            }

                            const rendered = renderTemplateMessage(msg.template_name, params);

                            if (rendered) {
                                // Reconstructed Template Layout
                                contentHtml +=
                                    `<div class="chat-bubble-meta-title" style="margin-bottom: 8px;"><i class="fa fa-paper-plane"></i> Sent Template: ${msg.template_name}</div>`;

                                const templateDef = TEMPLATES_DEFINITION[msg.template_name];
                                if (templateDef && templateDef.headerImage) {
                                    contentHtml += `<div class="mb-2 overflow-hidden rounded" style="max-height: 140px; background-color: rgba(0,0,0,0.05); border: 1px solid rgba(0,0,0,0.08);">
                                    <img src="${templateDef.headerImage}" alt="Header Image" style="width: 100%; height: auto; display: block; object-fit: cover;">
                                </div>`;
                                }

                                if (rendered.headerText) {
                                    contentHtml += `<div class="font-extrabold pb-1 mb-2" style="font-size: 13.5px; font-weight: 800; color: #075e54; border-bottom: 1px solid rgba(7, 94, 84, 0.15);">
                                    ${escapeHtml(rendered.headerText)}
                                </div>`;
                                }

                                contentHtml +=
                                    `<div class="bubble-text-content mb-1" style="font-size: 13px; line-height: 1.5; white-space: pre-wrap;" data-raw="${escapeHtml(rendered.bodyText)}">${escapeHtml(rendered.bodyText)}</div>`;

                                if (rendered.footerText) {
                                    contentHtml += `<div class="text-muted italic mb-2" style="font-size: 10.5px; opacity: 0.7; margin-top: 4px;">
                                    ${escapeHtml(rendered.footerText)}
                                </div>`;
                                }

                                if (rendered.buttons && rendered.buttons.length > 0) {
                                    contentHtml +=
                                        `<div class="mt-2 pt-2 d-flex flex-wrap gap-2" style="border-top: 1px solid rgba(0,0,0,0.08);">`;
                                    rendered.buttons.forEach(btn => {
                                        if (btn.url) {
                                            contentHtml += `<a href="${escapeHtml(btn.url)}" target="_blank" class="btn btn-xs btn-white shadow-sm font-w600" style="background: #ffffff; color: #075e54; border: 1px solid #c2e2dd; font-size: 11px; border-radius: 6px; padding: 4px 8px; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;">
                                            <i class="fa fa-external-link"></i> ${escapeHtml(btn.text)}
                                        </a>`;
                                        } else {
                                            contentHtml += `<span class="badge badge-light px-2 py-1.5 border" style="font-size: 11px; border-radius: 6px; color: #475569; background-color: #f8fafc; border-color: #e2e8f0;">
                                            ${escapeHtml(btn.text)}
                                        </span>`;
                                        }
                                    });
                                    contentHtml += `</div>`;
                                }
                            } else {
                                // Fallback if template is not pre-defined
                                contentHtml +=
                                    `<div class="chat-bubble-meta-title"><i class="fa fa-paper-plane"></i> Sent Template: ${msg.template_name}</div>`;

                                let paramsText = '';
                                if (params) {
                                    paramsText +=
                                        `<div style="background-color: rgba(0,0,0,0.04); padding: 8px; border-radius: 6px; font-size: 12.5px; margin-bottom: 6px; border-left: 3px solid #075e54;">`;
                                    for (const [k, v] of Object.entries(params)) {
                                        if (v) {
                                            paramsText += `<div><strong>${k}:</strong> ${escapeHtml(v)}</div>`;
                                        }
                                    }
                                    paramsText += `</div>`;
                                }

                                contentHtml +=
                                    `<div class="bubble-text-content" data-raw="${escapeHtml(msg.template_name)}">${paramsText}</div>`;
                            }
                        } else {
                            // Incoming Reply
                            contentHtml +=
                                `<div class="chat-bubble-meta-title text-indigo"><i class="fa fa-reply"></i> Candidate Reply</div>`;

                            // Quoted/referenced template if available
                            if (msg.reply_to_message_id && templatesMap[msg.reply_to_message_id]) {
                                contentHtml += `
                                <div class="chat-reply-ref">
                                    <small><i class="fa fa-quote-left mr-1"></i> Replied to: ${templatesMap[msg.reply_to_message_id]}</small>
                                </div>
                            `;
                            }

                            const rawMsgText = msg.received_message_text || 'No text content';
                            contentHtml +=
                                `<div class="bubble-text-content" data-raw="${escapeHtml(rawMsgText)}">${rawMsgText}</div>`;
                        }

                        // Append time and ticks
                        contentHtml += `<div class="chat-bubble-time">${timeString} ${tickIconHtml}</div>`;
                        bubble.innerHTML = contentHtml;
                        chatArea.appendChild(bubble);
                    });

                    // Scroll to bottom smoothly
                    setTimeout(() => {
                        chatArea.scrollTo({
                            top: chatArea.scrollHeight,
                            behavior: 'smooth'
                        });
                    }, 150);
                })
                .catch(err => {
                    chatArea.innerHTML = `
                    <div class="d-flex align-items-center justify-content-center h-100 flex-column text-danger py-5" style="min-height: 300px;">
                        <i class="fa fa-exclamation-triangle fa-4x mb-3"></i>
                        <div class="font-w600" style="font-size: 16px;">Failed to retrieve messages</div>
                        <small class="text-muted mt-1">${err.message}</small>
                    </div>
                `;
                });
        }

        // HTML escape helper
        function escapeHtml(text) {
            return text
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;")
                .replace(/'/g, "&#039;");
        }

        // AJAX Loader for overall counts metrics
        function loadOverallMetrics() {
            const metricsUrl = '{{ route('whatsapp.monitoring.metrics') }}' + window.location.search;

            fetch(metricsUrl)
                .then(res => {
                    if (!res.ok) throw new Error('Network error fetching metrics');
                    return res.json();
                })
                .then(data => {
                    if (data.success && data.metrics) {
                        const m = data.metrics;

                        // Calculate Rates
                        const sent = m.sent || 0;
                        const delivered = m.delivered || 0;
                        const read = m.read || 0;
                        const replied = m.replied || 0;
                        const failed = m.failed || 0;

                        const totalSent = sent + delivered + read + replied + failed;
                        const totalDeliveredOrHigher = delivered + read + replied;

                        const deliveryRate = totalSent > 0 ? Math.round((totalDeliveredOrHigher / totalSent) * 100) : 0;
                        const responseRate = totalSent > 0 ? Math.round((replied / totalSent) * 100) : 0;

                        const deliveryDegrees = (deliveryRate / 100) * 360;
                        const responseDegrees = (responseRate / 100) * 360;

                        // Update Text Values
                        document.getElementById('metric-sent').innerText = totalSent;
                        document.getElementById('metric-delivered').innerText = delivered;
                        document.getElementById('metric-read').innerText = read;
                        document.getElementById('metric-replied').innerText = replied;
                        document.getElementById('metric-failed').innerText = failed;

                        // Update Gauges
                        document.getElementById('val-delivery').innerText = deliveryRate + '%';
                        document.getElementById('val-response').innerText = responseRate + '%';

                        document.getElementById('gauge-delivery').style.setProperty('--progress-degrees',
                            deliveryDegrees + 'deg');
                        document.getElementById('gauge-response').style.setProperty('--progress-degrees',
                            responseDegrees + 'deg');
                    }
                })
                .catch(err => {
                    console.error('Failed to load overall metrics:', err);
                    ['sent', 'delivered', 'read', 'replied', 'failed'].forEach(id => {
                        const el = document.getElementById('metric-' + id);
                        if (el) el.innerText = 'Error';
                    });
                });
        }

        // AJAX child recruiters loader
        function getChildRecruiters(id) {
            if (!id) {
                $('#child_id').html('<option value="0">All</option>');
                return;
            }
            $.ajax({
                type: 'POST',
                url: "reports/get-user-child",
                data: {
                    _token: "{{ csrf_token() }}",
                    parent_id: id,
                },
                success: function(response) {
                    $('#child_id').html(response);
                }
            });
        }

        // Toggle parameter tags visibility
        function toggleParams(btn) {
            const container = btn.previousElementSibling;
            if (container && container.classList.contains('extra-params-wrapper')) {
                if (container.style.display === 'none') {
                    container.style.display = 'flex';
                    btn.innerHTML = 'Show Less <i class="fa fa-chevron-up ml-1" style="font-size: 9px;"></i>';
                } else {
                    container.style.display = 'none';
                    btn.innerHTML = btn.getAttribute('data-show-more-text') +
                        ' <i class="fa fa-chevron-down ml-1" style="font-size: 9px;"></i>';
                }
            }
        }

        // Call on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadOverallMetrics();
        });
    </script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>



    <script>
        $(function() {
            $('.pipeline-position').each(function() {
                var $select = $(this);

                $select.select2({
                    width: '100%',
                    dropdownParent: $select.closest('.modal, body'),
                    sorter: function(items) {
                        var term = ($('.select2-container--open .select2-search__field')
                            .val() || '').trim().toLowerCase();
                        if (!term) return items;

                        return items.sort(function(a, b) {
                            return a.text.trim().toLowerCase().indexOf(term) - b.text
                                .trim().toLowerCase().indexOf(term);
                        });
                    }
                });
            });

            $(document).on('select2:open', '.pipeline-position', function() {
                setTimeout(function() {
                    var field = document.querySelector(
                        '.select2-container--open .select2-search__field');
                    if (field) field.focus();
                }, 0);
            });

            // Position select => candidate ko us position ki pipeline (sourcing) me add karo
            $(document).on('select2:select', '.pipeline-position', function() {
                var $select = $(this);
                var $msg = $select.closest('td').find('.pipeline-msg');
                var positionId = $select.val();
                var positionName = $select.find('option:selected').text().trim();

                $msg.text('').removeClass('text-success text-danger');
                if (!positionId) return;

                if (!confirm('Add ' + $select.data('name') + ' to "' + positionName +
                        '" pipeline (Sourcing)?')) {
                    $select.val('').trigger('change.select2');
                    return;
                }

                $select.prop('disabled', true);
                $msg.text('Adding...');

                $.get("{{ url('assign_to_pipeline') }}", {
                        position_id: positionId,
                        selectedCandidate: [$select.data('candidate')]
                    })
                    .done(function(result) {
                        if (result == 1) {
                            $msg.addClass('text-success').text('Added to Sourcing');
                        } else {
                            $select.val('').trigger('change.select2');
                            $msg.addClass('text-danger').text(
                                'Already added to this position in the last 6 months');
                        }
                    })
                    .fail(function() {
                        $select.val('').trigger('change.select2');
                        $msg.addClass('text-danger').text('Server error, please try again');
                    })
                    .always(function() {
                        $select.prop('disabled', false);
                    });
            });
        });


        var WRM_SAVE_HTML = '<i class="fa fa-paper-plane"></i> Add Remark';

        function loadWaRemarks(lead) {
            var $box = $('#waRemarkHistory');
            $box.html('<div class="wrm-empty">Loading...</div>');

            $.get("{{ route('whatsapp.remark.list') }}", {
                lead_generate_id: lead
            }, function(res) {
                var list = (res.data || []).slice().reverse(); // purana upar, naya neeche
                $box.empty();

                if (!list.length) {
                    $box.html('<div class="wrm-empty">No remarks added yet.</div>');
                    return;
                }

                var $timeline = $('<div class="wrm-timeline"></div>');

                $.each(list, function(i, r) {
                    var $card = $('<div class="wrm-card"></div>');
                    var $top = $('<div class="wrm-card-top"></div>');

                    $top.append($('<span class="wrm-type"></span>').text('WhatsApp Remark'));
                    $top.append($('<span class="wrm-date"></span>').text(r.created_at));

                    $card.append($top);
                    $card.append($('<div class="wrm-text"></div>').text(r.remark));
                    $card.append($('<div class="wrm-by"></div>').text('By ' + r.user_name));

                    $timeline.append($('<div class="wrm-item"></div>').append(
                        '<span class="wrm-dot"></span>').append($card));
                });

                $box.append($timeline);
                $box.scrollTop($box[0].scrollHeight);
            }).fail(function() {
                $box.html('<div class="wrm-empty text-danger">Could not load remarks.</div>');
            });
        }

        $(document).on('click', '.wa-remark-open', function() {
            var $btn = $(this);
            var lead = $btn.data('lead');
            var name = $.trim($btn.data('name') || '');

            $('#waRemarkLead').val(lead);
            $('#waRemarkName').text(name);
            $('#waRemarkText').val('');
            $('#waRemarkMsg').removeClass('text-danger text-success').text('');
            $('#waRemarkSave').prop('disabled', false).html(WRM_SAVE_HTML);
            $('#waRemarkModal').modal('show');

            loadWaRemarks(lead);
        });

        $(document).on('click', '.wa-remark-close', function() {
            $('#waRemarkModal').modal('hide');
        });

        // Ctrl+Enter se bhi save
        $(document).on('keydown', '#waRemarkText', function(e) {
            if (e.key === 'Enter' && (e.ctrlKey || e.metaKey)) {
                e.preventDefault();
                $('#waRemarkSave').trigger('click');
            }
        });

        $(document).on('click', '#waRemarkSave', function() {
            var $btn = $(this);
            var lead = $('#waRemarkLead').val();
            var remark = $.trim($('#waRemarkText').val());
            var $msg = $('#waRemarkMsg');

            if ($btn.prop('disabled')) {
                return;
            }

            if (!remark) {
                $msg.removeClass('text-success').addClass('text-danger').text('Please enter a remark.');
                return;
            }

            $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Saving...');

            $.ajax({
                url: "{{ route('whatsapp.remark.store') }}",
                type: 'POST',
                data: {
                    _token: "{{ csrf_token() }}",
                    lead_generate_id: lead,
                    remark: remark
                },
                success: function() {
                    $('.wa-remark-last[data-lead="' + lead + '"]').text(remark);
                    $('#waRemarkText').val('');
                    $msg.removeClass('text-danger').addClass('text-success').text(
                        'Remark saved successfully.');
                    loadWaRemarks(lead);
                },
                error: function(xhr) {
                    var err = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON
                        .message : 'Could not save remark.';
                    $msg.removeClass('text-success').addClass('text-danger').text(err);
                },
                complete: function() {
                    $btn.prop('disabled', false).html(WRM_SAVE_HTML);
                }
            });
        });
    </script>


@endsection
