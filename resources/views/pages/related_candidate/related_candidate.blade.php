@extends('master.master')
@section('title', 'AI Related Candidates')
@section('content')

    <!-- Outfit Font & FontAwesome for Modern Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">

    <style>
        /* Premium Modern Design System */
        .related-candidates-wrapper {
            font-family: 'Outfit', sans-serif !important;
            background-color: #f8fafc;
            padding-top: 15px;
        }

        .premium-card {
            background: #ffffff;
            border-radius: 20px;
            border: 1px solid #f1f5f9;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .premium-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.05);
        }

        .glass-header {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            padding: 24px;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .glass-header h4 {
            color: #ffffff;
            font-weight: 700;
            margin: 0;
            font-size: 20px;
        }

        /* Filter Controls Styling */
        .filter-section-title {
            font-size: 14px;
            font-weight: 600;
            color: #475569;
            margin-bottom: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 6px;
        }

        .filter-label {
            font-weight: 500;
            color: #1e293b;
            font-size: 13px;
            margin-bottom: 4px;
        }

        /* Modern Slider style */
        .slider-container {
            position: relative;
            margin-bottom: 16px;
        }

        .modern-slider {
            -webkit-appearance: none;
            width: 100%;
            height: 6px;
            border-radius: 999px;
            background: #cbd5e1;
            outline: none;
            margin-top: 8px;
        }

        .modern-slider::-webkit-slider-thumb {
            -webkit-appearance: none;
            appearance: none;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: #3b82f6;
            cursor: pointer;
            border: 2px solid #ffffff;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
            transition: transform 0.1s ease-in-out;
        }

        .modern-slider::-webkit-slider-thumb:hover {
            transform: scale(1.2);
        }

        .slider-value-badge {
            font-size: 12px;
            font-weight: 600;
            color: #3b82f6;
            background: #eff6ff;
            padding: 2px 8px;
            border-radius: 999px;
            float: right;
        }

        /* iOS Style Switch */
        .ios-switch-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 8px 12px;
            background: #f8fafc;
            border-radius: 10px;
            border: 1px solid #f1f5f9;
            margin-bottom: 10px;
            transition: background 0.2s;
        }

        .ios-switch-container:hover {
            background: #f1f5f9;
        }

        .switch-label-text {
            font-size: 13px;
            font-weight: 500;
            color: #334155;
        }

        .ios-switch {
            position: relative;
            display: inline-block;
            width: 40px;
            height: 22px;
            margin-bottom: 0;
        }

        .ios-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .ios-slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #cbd5e1;
            transition: .3s cubic-bezier(0.4, 0, 0.2, 1);
            border-radius: 22px;
        }

        .ios-slider:before {
            position: absolute;
            content: "";
            height: 16px;
            width: 16px;
            left: 3px;
            bottom: 3px;
            background-color: white;
            transition: .3s cubic-bezier(0.4, 0, 0.2, 1);
            border-radius: 50%;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.15);
        }

        .ios-switch input:checked+.ios-slider {
            background-color: #3b82f6;
        }

        .ios-switch input:checked+.ios-slider:before {
            transform: translateX(18px);
        }

        /* Job Metadata timeline styling */
        .meta-timeline-item {
            border-left: 2px solid #e2e8f0;
            padding-left: 16px;
            padding-bottom: 12px;
            position: relative;
        }

        .meta-timeline-item::before {
            content: '';
            position: absolute;
            left: -6px;
            top: 4px;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background-color: #3b82f6;
        }

        .meta-timeline-item.success::before {
            background-color: #10b981;
        }

        .meta-timeline-item.warning::before {
            background-color: #f59e0b;
        }

        .meta-timeline-item.info::before {
            background-color: #06b6d4;
        }

        .meta-timeline-item.danger::before {
            background-color: #ef4444;
        }

        .meta-timeline-item.dark::before {
            background-color: #1e293b;
        }

        /* Custom Checkbox */
        .checkbox-wrapper {
            display: flex;
            align-items: center;
            margin-right: 14px;
        }

        .custom-checkbox-container {
            display: inline-block;
            position: relative;
            cursor: pointer;
            user-select: none;
            width: 22px;
            height: 22px;
        }

        .custom-checkbox-container input {
            position: absolute;
            opacity: 0;
            cursor: pointer;
            height: 0;
            width: 0;
        }

        .checkmark {
            position: absolute;
            top: 0;
            left: 0;
            height: 22px;
            width: 22px;
            background-color: #ffffff;
            border: 2px solid #cbd5e1;
            border-radius: 6px;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .custom-checkbox-container:hover input~.checkmark {
            border-color: #94a3b8;
        }

        .custom-checkbox-container input:checked~.checkmark {
            background-color: #3b82f6;
            border-color: #3b82f6;
        }

        .checkmark:after {
            content: "";
            position: absolute;
            display: none;
        }

        .custom-checkbox-container input:checked~.checkmark:after {
            display: block;
        }

        .custom-checkbox-container .checkmark:after {
            left: 7px;
            top: 3px;
            width: 5px;
            height: 9px;
            border: solid white;
            border-width: 0 2px 2px 0;
            transform: rotate(45deg);
        }

        /* Ultra-Premium Candidate Card Redesign with Fixed Alignment Grid */
        .candidate-card-container {
            margin-bottom: 20px;
        }

        .premium-candidate-card {
            background: #ffffff;
            border: 1px solid #f1f5f9;
            border-radius: 20px;
            box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.02), 0 2px 4px -2px rgb(0 0 0 / 0.02);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            padding: 22px 28px;
            position: relative;
            overflow: hidden;
        }

        .premium-candidate-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 16px 24px -5px rgb(0 0 0 / 0.06), 0 8px 8px -6px rgb(0 0 0 / 0.06);
            border-color: #e2e8f0;
        }

        .premium-candidate-card::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 5px;
            background: var(--match-accent-color);
            transition: width 0.2s ease;
        }

        .premium-candidate-card:hover::before {
            width: 8px;
        }

        /* Strict Alignment Columns Layout */
        .candidate-flex-layout {
            display: flex;
            flex-direction: row;
            align-items: center;
            justify-content: space-between;
            gap: 30px;
            width: 100%;
        }

        @media (max-width: 1200px) {
            .candidate-flex-layout {
                flex-direction: column;
                align-items: stretch;
                gap: 24px;
            }
        }

        .candidate-left-col {
            flex: 1 1 35%;
            min-width: 290px;
            display: flex;
            align-items: center;
            justify-content: flex-start;
        }

        .candidate-middle-col {
            flex: 1 1 40%;
            min-width: 320px;
            border-left: 1px solid #f1f5f9;
            border-right: 1px solid #f1f5f9;
            padding: 0 28px;
        }

        @media (max-width: 1200px) {
            .candidate-middle-col {
                border-left: none;
                border-right: none;
                padding: 0;
            }
        }

        .candidate-right-col {
            flex: 0 0 25%;
            min-width: 240px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        /* Custom Initial Monogram Avatar */
        .avatar-badge {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 18px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.03);
        }

        .candidate-name {
            font-size: 16.5px;
            font-weight: 700;
            color: #0f172a;
            margin: 0 0 3px 0;
            line-height: 1.2;
        }

        .candidate-title {
            font-size: 13px;
            font-weight: 600;
            color: #4f46e5;
            margin: 0 0 8px 0;
            line-height: 1.2;
            letter-spacing: 0.1px;
        }

        .contact-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12.5px;
            color: #475569;
            margin-bottom: 4px;
            transition: color 0.2s;
        }

        .contact-item i {
            color: #94a3b8;
            width: 16px;
            text-align: center;
        }

        .contact-item:hover {
            color: #0f172a;
        }

        /* Radial SVG Progress Gauge */
        .radial-gauge-container {
            position: relative;
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.02));
        }

        .radial-gauge {
            width: 100%;
            height: 100%;
            transform: rotate(-90deg);
        }

        .circle-bg {
            fill: none;
            stroke: #f1f5f9;
            stroke-width: 4;
        }

        .circle {
            fill: none;
            stroke-width: 4;
            stroke-linecap: round;
            transition: stroke-dasharray 1.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .radial-percentage {
            position: absolute;
            font-size: 13.5px;
            font-weight: 800;
            color: #0f172a;
        }

        .gauge-label {
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #94a3b8;
            margin-top: 4px;
            text-align: center;
        }

        /* Custom Progress Bars Grid */
        .criteria-bars-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px 20px;
        }

        .progress-bar-container {
            display: flex;
            flex-direction: column;
        }

        .progress-bar-label {
            display: flex;
            justify-content: space-between;
            font-size: 11px;
            font-weight: 600;
            color: #475569;
            margin-bottom: 5px;
        }

        .progress-bar-label i {
            color: #94a3b8;
            margin-right: 4px;
            font-size: 11px;
        }

        .custom-progress-track {
            height: 7px;
            background: #f1f5f9;
            border-radius: 999px;
            overflow: hidden;
        }

        .custom-progress-bar {
            height: 100%;
            border-radius: 999px;
            transition: width 1s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Compact Preferences Details List (Resolves alignment and card height stretching) */
        .pref-details-list {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .pref-item {
            display: flex;
            align-items: center;
            font-size: 12.5px;
            color: #475569;
            line-height: 1.5;
            min-width: 0;
        }

        .pref-item i {
            color: #6366f1;
            width: 18px;
            font-size: 12px;
            flex-shrink: 0;
        }

        .pref-item span {
            margin-right: 4px;
            color: #64748b;
        }

        .pref-item strong {
            color: #0f172a;
        }

        /* Left-Aligned Buttons Block to match details list above */
        .actions-flex {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            justify-content: flex-start;
            align-items: center;
        }

        .action-badge-btn {
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 11.5px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s;
            border: 1px solid transparent;
            cursor: pointer;
        }

        .action-badge-btn:hover {
            transform: translateY(-1.5px);
        }

        .action-btn-email {
            background-color: rgba(6, 182, 212, 0.08);
            color: #0891b2;
            border-color: rgba(6, 182, 212, 0.1);
        }

        .action-btn-email:hover {
            background-color: #06b6d4;
            color: #ffffff;
        }

        .action-btn-whatsapp {
            background-color: rgba(37, 211, 102, 0.08);
            color: #20ba5a;
            border-color: rgba(37, 211, 102, 0.1);
        }

        .action-btn-whatsapp:hover {
            background-color: #25d366;
            color: #ffffff;
        }

        /* Status Communications pill */
        .status-pill {
            font-size: 10.5px;
            padding: 3px 8px;
            border-radius: 999px;
            font-weight: 600;
            border: 1px solid transparent;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .status-pill-whatsapp {
            background-color: rgba(37, 211, 102, 0.08) !important;
            color: #20ba5a !important;
            border-color: rgba(37, 211, 102, 0.2) !important;
        }

        .status-pill-email {
            background-color: rgba(6, 182, 212, 0.08) !important;
            color: #0891b2 !important;
            border-color: rgba(6, 182, 212, 0.2) !important;
        }

        /* Floating Toolbar Styling */
        .floating-toolbar {
            position: fixed;
            bottom: 24px;
            left: 50%;
            transform: translate(-50%, 120px);
            background: rgba(15, 23, 42, 0.95);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 999px;
            padding: 12px 28px;
            z-index: 1000;
            transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .floating-toolbar.active {
            transform: translate(-50%, 0);
        }

        .toolbar-badge {
            background: #3b82f6;
            color: white;
            font-weight: 700;
            font-size: 13px;
            width: 26px;
            height: 26px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Live Search block */
        .search-bar-container {
            border-radius: 14px;
            overflow: hidden;
            border: 1px solid #e2e8f0;
            background: #fff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.01);
            transition: all 0.2s;
        }

        .search-bar-container:focus-within {
            border-color: #3b82f6;
            box-shadow: 0 4px 20px rgba(59, 130, 246, 0.06);
        }

        /* Premium Quick Action Buttons Redesigns with Specific Gradients */
        .quick-action-btn {
            border-radius: 12px !important;
            font-weight: 600 !important;
            letter-spacing: 0.3px !important;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1) !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.06), 0 2px 4px -2px rgba(0, 0, 0, 0.06) !important;
            border: none !important;
            color: #ffffff !important;
            padding: 10px 20px !important;
            cursor: pointer !important;
            text-decoration: none !important;
        }

        .quick-action-btn:hover {
            transform: translateY(-2px) !important;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -4px rgba(0, 0, 0, 0.1) !important;
            opacity: 0.95 !important;
            color: #ffffff !important;
        }

        .quick-action-btn:active {
            transform: translateY(0) !important;
        }

        .quick-action-btn i,
        .quick-action-btn span {
            color: #ffffff !important;
        }

        .btn-sm.quick-action-btn {
            padding: 6px 12px !important;
            font-size: 12px !important;
            border-radius: 8px !important;
        }

        /* Green Gradient for Select All */
        .btn-select-all {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
            color: #ffffff !important;
        }

        .btn-select-all:hover {
            background: linear-gradient(135deg, #059669 0%, #047857 100%) !important;
        }

        /* Red Gradient for Deselect All */
        .btn-deselect-all {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%) !important;
            color: #ffffff !important;
        }

        .btn-deselect-all:hover {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%) !important;
        }

        /* Blue/Indigo Gradient for Send Mail */
        .btn-email-theme {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%) !important;
            color: #ffffff !important;
        }

        .btn-email-theme:hover {
            background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%) !important;
        }

        /* WhatsApp Emerald/Teal Gradient for Send WhatsApp */
        .btn-whatsapp-theme {
            background: linear-gradient(135deg, #25d366 0%, #128c7e 100%) !important;
            color: #ffffff !important;
        }

        .btn-whatsapp-theme:hover {
            background: linear-gradient(135deg, #128c7e 0%, #075e54 100%) !important;
        }

        /* Purple/Amethyst Gradient for Reverts */
        .btn-reverts {
            background: linear-gradient(135deg, #8b5cf6 0%, #6d28d9 100%) !important;
            color: #ffffff !important;
        }

        .btn-reverts:hover {
            background: linear-gradient(135deg, #6d28d9 0%, #5b21b6 100%) !important;
        }

        /* Warm Orange Gradient for Apply Advanced Filters */
        .btn-apply-filters {
            background: linear-gradient(135deg, #f97316 0%, #ea580c 100%) !important;
            color: #ffffff !important;
        }

        .btn-apply-filters:hover {
            background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%) !important;
        }

        /* Slate Grey Gradient for Reset Filters */
        .btn-reset-filters {
            background: linear-gradient(135deg, #64748b 0%, #475569 100%) !important;
            color: #ffffff !important;
        }

        .btn-reset-filters:hover {
            background: linear-gradient(135deg, #475569 0%, #334155 100%) !important;
        }

        /* Green success override for action-badge-btn */
        .action-badge-btn.btn-success {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
            border-color: #059669 !important;
            color: #ffffff !important;
        }

        /* Override list action badge buttons for premium UI styling */
        .action-badge-btn.btn-outline-primary {
            background-color: rgba(59, 130, 246, 0.06) !important;
            color: #3b82f6 !important;
            border: 1px solid rgba(59, 130, 246, 0.15) !important;
        }

        .action-badge-btn.btn-outline-primary:hover {
            background-color: #3b82f6 !important;
            color: #ffffff !important;
            border-color: #3b82f6 !important;
        }

        .action-badge-btn.btn-outline-secondary {
            background-color: rgba(139, 92, 246, 0.06) !important;
            color: #8b5cf6 !important;
            border: 1px solid rgba(139, 92, 246, 0.15) !important;
        }

        .action-badge-btn.btn-outline-secondary:hover {
            background-color: #8b5cf6 !important;
            color: #ffffff !important;
            border-color: #8b5cf6 !important;
        }

        .action-badge-btn.action-btn-email {
            background-color: rgba(6, 182, 212, 0.08) !important;
            color: #0891b2 !important;
            border: 1px solid rgba(6, 182, 212, 0.15) !important;
        }

        .action-badge-btn.action-btn-email:hover {
            background-color: #06b6d4 !important;
            color: #ffffff !important;
            border-color: #06b6d4 !important;
        }

        .action-badge-btn.action-btn-whatsapp {
            background-color: rgba(37, 211, 102, 0.08) !important;
            color: #20ba5a !important;
            border: 1px solid rgba(37, 211, 102, 0.15) !important;
        }

        .action-badge-btn.action-btn-whatsapp:hover {
            background-color: #25d366 !important;
            color: #ffffff !important;
            border-color: #25d366 !important;
        }

        .select2-container--default .select2-selection--multiple {
            border-radius: 10px !important;
            border: 1px solid #cbd5e1 !important;
            min-height: 42px !important;
            padding: 2px 6px !important;
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice {
            background-color: #3b82f6 !important;
            color: #ffffff !important;
            border: none !important;
            border-radius: 6px !important;
            padding: 3px 10px !important;
            font-size: 12px !important;
            font-weight: 600 !important;
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
            color: #ffffff !important;
            margin-right: 6px !important;
            border: none !important;
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover {
            background: transparent !important;
            color: #f1f5f9 !important;
        }

        .modern-input-field {
            border-radius: 10px !important;
            border: 1px solid #cbd5e1 !important;
            padding: 8px 12px !important;
            font-size: 13px !important;
            height: 40px !important;
            background-color: #ffffff !important;
            color: #1e293b !important;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.03) !important;
            transition: all 0.2s ease !important;
        }

        .modern-input-field:focus {
            border-color: #4f46e5 !important;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15) !important;
            outline: none !important;
        }

        .btn-apply-filters {
            background: linear-gradient(135deg, #f97316 0%, #ea580c 100%) !important;
            color: #ffffff !important;
            height: 42px !important;
            border-radius: 12px !important;
            font-weight: 600 !important;
            box-shadow: 0 4px 10px rgba(249, 115, 22, 0.25) !important;
        }

        .btn-apply-filters:hover {
            background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%) !important;
            transform: translateY(-1px) !important;
            color: #ffffff !important;
        }

        .btn-reset-filters {
            background: #475569 !important;
            color: #ffffff !important;
            height: 42px !important;
            border-radius: 12px !important;
            font-weight: 600 !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
        }

        .btn-reset-filters:hover {
            background: #334155 !important;
            color: #ffffff !important;
        }
    </style>

    <div class="content-body related-candidates-wrapper">
        <div class="container-fluid">

            <!-- TOP ACTIONS & DETAILS DASHBOARD -->
            <div class="row">

                <!-- Left Side: Position Profile Card -->
                <div class="col-xl-6 col-lg-12 d-flex">
                    <div class="premium-card w-100 flex-column d-flex">
                        <div class="glass-header">
                            <div>
                                <h4><i class="fa fa-briefcase me-2"></i>Related Candidate List</h4>
                                <span style="font-size: 13px; opacity: 0.85;">Details for matched job position
                                    profile</span>
                            </div>
                            <div class="d-flex gap-2">
                                <span class="badge bg-white text-primary px-3 py-2 font-w600"
                                    style="font-size: 12px; border-radius: 999px; color: #1d4ed8 !important;">
                                    <i class="fa fa-building me-1"></i>
                                    {{ $position->findClientGet->name ?? ($position->clientname ?? 'White Force') }}
                                </span>
                                @if (!empty($position->openings))
                                    <span class="badge bg-light text-dark px-3 py-2 font-w600"
                                        style="font-size: 12px; border-radius: 999px;">
                                        <i class="fa fa-users me-1"></i> {{ $position->openings }} Openings
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="card-body p-4 flex-grow-1 d-flex flex-column justify-content-between">
                            <div>
                                <!-- 6-Tile Metadata Grid -->
                                <div class="row g-3 mb-3">
                                    <div class="col-md-6">
                                        <div class="p-3 border rounded-3 bg-light h-100">
                                            <span class="d-block text-muted text-uppercase font-w600 fs-11 mb-1"><i
                                                    class="fa fa-user-tie me-1 text-primary"></i> Position Title</span>
                                            <h6 class="mb-0 font-w700 text-dark">
                                                {{ ucwords(strtolower($position->position_name)) }}</h6>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="p-3 border rounded-3 bg-light h-100">
                                            <span class="d-block text-muted text-uppercase font-w600 fs-11 mb-1"><i
                                                    class="fa fa-clock me-1 text-info"></i> Experience Range</span>
                                            <h6 class="mb-0 font-w700 text-dark">{{ $position->min_year_exp }} -
                                                {{ $position->max_year_exp }} Years</h6>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="p-3 border rounded-3 bg-light h-100">
                                            <span class="d-block text-muted text-uppercase font-w600 fs-11 mb-1"><i
                                                    class="fa fa-location-dot me-1 text-danger"></i> Target Locations</span>
                                            <h6 class="mb-0 font-w700 text-dark">
                                                {{ $position->locations ?? ($position->city ?? 'N/A') }}</h6>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="p-3 border rounded-3 bg-light h-100">
                                            <span class="d-block text-muted text-uppercase font-w600 fs-11 mb-1"><i
                                                    class="fa fa-indian-rupee-sign me-1 text-success"></i> Salary
                                                Range</span>
                                            <h6 class="mb-0 font-w700 text-dark">
                                                @if (!empty($position->min_salary) || !empty($position->max_salary))
                                                    ₹ {{ $position->min_salary ?? '0' }} -
                                                    {{ $position->max_salary ?? 'N/A' }}
                                                @else
                                                    Not Specified
                                                @endif
                                            </h6>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="p-3 border rounded-3 bg-light h-100">
                                            <span class="d-block text-muted text-uppercase font-w600 fs-11 mb-1"><i
                                                    class="fa fa-industry me-1 text-warning"></i> Industry</span>
                                            <h6 class="mb-0 font-w700 text-dark" style="font-size: 13px;">
                                                {{ $position->industry ?? 'N/A' }}</h6>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="p-3 border rounded-3 bg-light h-100">
                                            <span class="d-block text-muted text-uppercase font-w600 fs-11 mb-1"><i
                                                    class="fa fa-graduation-cap me-1 text-primary"></i> Required
                                                Education</span>
                                            <h6 class="mb-0 font-w700 text-dark" style="font-size: 13px;">
                                                {{ $position->edu_qualification ?? 'N/A' }}</h6>
                                        </div>
                                    </div>
                                </div>

                                <!-- Required Skills Section -->
                                <div class="p-3 border rounded-3 bg-light mb-3">
                                    <span class="d-block text-muted text-uppercase font-w600 fs-11 mb-2"><i
                                            class="fa fa-list-check me-1 text-indigo"></i> Required Skills &
                                        Competencies</span>
                                    <div class="d-flex flex-wrap gap-1">
                                        @php
                                            $rawPosSkills = $position->skill_set ?? 'N/A';
                                            if (str_starts_with(trim($rawPosSkills), '[')) {
                                                $decoded = json_decode($rawPosSkills, true);
                                                if (is_array($decoded)) {
                                                    $rawPosSkills = implode(', ', $decoded);
                                                }
                                            }
                                            $skillArr = array_filter(array_map('trim', explode(',', $rawPosSkills)));
                                        @endphp
                                        @if (count($skillArr) > 0)
                                            @foreach ($skillArr as $sk)
                                                <span class="badge bg-white text-dark font-w600 border px-2 py-1"
                                                    style="font-size: 12px; border-radius: 6px;">{{ $sk }}</span>
                                            @endforeach
                                        @else
                                            <span class="text-muted fs-12">N/A</span>
                                        @endif
                                    </div>
                                </div>

                                <!-- Job Description Overview Box -->
                                {{-- <div class="p-3 border-0 rounded-3 shadow-sm" style="background: #eff6ff; border-left: 4px solid #3b82f6 !important;">
                                    <strong class="d-block text-primary mb-1" style="font-size: 13px;"><i class="fa fa-file-alt me-1"></i> Job Description Summary:</strong>
                                    <p class="mb-0 text-dark leading-relaxed" style="font-size: 12.5px; line-height: 1.5; max-height: 75px; overflow-y: auto;">
                                        {{ !empty($position->job_description) ? \Illuminate\Support\Str::limit(strip_tags(html_entity_decode($position->job_description)), 280) : 'Full job screening parameters and candidate criteria configured for active recruitment pipeline.' }}
                                    </p>
                                </div> --}}
                            </div>

                            <!-- Bulk Actions Block -->
                            <div
                                class="mt-4 pt-3 border-top d-flex flex-wrap align-items-center justify-content-between gap-3">
                                <div>
                                    <span class="text-muted" style="font-size: 13px;">Selected:</span>
                                    <strong class="text-primary ms-1" id="selection-count">0</strong>
                                </div>

                                <div class="d-flex gap-2">
                                    <button class="btn btn-select-all btn-sm quick-action-btn" id="selectAll"
                                        onclick="selectAllCandidate()">
                                        <i class="fa fa-check-double me-1"></i> Select All
                                    </button>

                                    <form action="" method="POST" style="display: none;" id="bulkActionForm">
                                        @csrf
                                        <input type="hidden" name="selectedCandidate[]" id="selectedCandidate">
                                        <input type="hidden" name="positionId" id="positionId"
                                            value="{{ $position->id }}">
                                    </form>

                                    <button type="button" class="btn btn-email-theme btn-sm quick-action-btn"
                                        onclick="sendBulkMail()">
                                        <i class="fa fa-envelope me-1"></i> Send Mail
                                    </button>

                                    <button type="button" class="btn btn-whatsapp-theme btn-sm quick-action-btn"
                                        onclick="sendWhatsApp()">
                                        <i class="fa-brands fa-whatsapp me-1"></i> Send WhatsApp
                                    </button>


                                    @if (optional(Auth::user())->is_wira_call_allowed == 1)
                                        <button type="button"
                                            class="btn btn-outline-primary btn-sm quick-action-btn text-primary"
                                            onclick="openBulkWiraCallModal()"
                                            style="background-color: rgba(8, 8, 8, 0.06) !important; border: 1px solid rgba(59, 130, 246, 0.15) !important;">
                                            <i class="fa fa-phone me-1"></i> Bulk AI Call
                                        </button>
                                    @endif

                                    <a class="btn btn-reverts btn-sm quick-action-btn"
                                        href="{{ url('related_candidate/view-mail-revert/') . '/' . $position->id }}"
                                        target="_blank">
                                        <i class="fa fa-eye me-1"></i> Reverts
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Side: Advanced Control Panel & Filters -->
                <div class="col-xl-6 col-lg-12 d-flex">
                    <div class="premium-card w-100 flex-column d-flex">
                        <div class="glass-header" style="background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);">
                            <div>
                                <h4><i class="fa fa-sliders me-2"></i>Advanced AI Matching Filter</h4>
                                <span style="font-size: 13px; opacity: 0.85;">Filter candidates using computed score ranges
                                    & qualifications</span>
                            </div>
                            <div>
                                <span class="badge bg-white text-indigo px-3 py-2 font-w600"
                                    style="font-size: 12px; border-radius: 999px; color: #4f46e5 !important;">
                                    Found: {{ $total_candidate_count ?? 0 }}
                                </span>
                            </div>
                        </div>

                        <div class="card-body p-4 flex-grow-1">
                            <form method="GET" action="">
                                <input type="hidden" name="search_keyword" id="filter_search_keyword"
                                    value="{{ request('search_keyword') }}">

                                <div class="row g-3 mb-3">
                                    <div class="col-md-6">
                                        <label class="filter-label"><i class="fa fa-briefcase me-1 text-primary"></i>
                                            Designation / Title Search <small class="text-muted fw-normal"
                                                style="font-size: 11px;">(Select 1 or multiple profiles)</small></label>
                                        @php
                                            $reqSearch = request('search_title');
                                            $selectedTitlesArr = [];
                                            if (is_array($reqSearch)) {
                                                $selectedTitlesArr = array_map(
                                                    'strtolower',
                                                    array_map('trim', $reqSearch),
                                                );
                                            } elseif ($reqSearch) {
                                                $selectedTitlesArr = array_map(
                                                    'strtolower',
                                                    array_map('trim', explode(',', $reqSearch)),
                                                );
                                            }
                                            if (empty($selectedTitlesArr)) {
                                                $selectedTitlesArr = [strtolower(trim($position->position_name))];
                                            }
                                        @endphp
                                        <select name="search_title[]" id="search_title_multi"
                                            class="form-control modern-input-field select2-multi" multiple="multiple"
                                            style="width: 100%;">
                                            @if (isset($relatedPositionTitles) && count($relatedPositionTitles) > 0)
                                                @foreach ($relatedPositionTitles as $titleOpt)
                                                    <option value="{{ $titleOpt }}"
                                                        {{ in_array(strtolower(trim($titleOpt)), $selectedTitlesArr) ? 'selected' : '' }}>
                                                        {{ ucwords(strtolower($titleOpt)) }}
                                                    </option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="filter-label"><i class="fa fa-location-dot me-1 text-danger"></i>
                                            Target City / Location</label>
                                        <input type="text" name="filter_location"
                                            class="form-control modern-input-field"
                                            placeholder="e.g. Mumbai, Delhi, Remote..."
                                            value="{{ request('filter_location') }}">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="filter-label"><i class="fa fa-industry me-1 text-info"></i> Industry
                                            Filter</label>
                                        <input type="text" name="filter_industry"
                                            class="form-control modern-input-field"
                                            placeholder="e.g. IT, Logistics, Retail..."
                                            value="{{ request('filter_industry') }}">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="filter-label"><i class="fa fa-clock me-1 text-warning"></i> Exp
                                            Range (Years)</label>
                                        <div class="d-flex align-items-center gap-1">
                                            <input type="number" name="min_exp"
                                                class="form-control modern-input-field text-center" placeholder="Min"
                                                min="0" value="{{ request('min_exp') }}">
                                            <span class="text-muted font-w600">-</span>
                                            <input type="number" name="max_exp"
                                                class="form-control modern-input-field text-center" placeholder="Max"
                                                min="0" value="{{ request('max_exp') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="filter-label"><i class="fa fa-phone me-1 text-success"></i> Wira AI
                                            Call Status</label>
                                        <select name="call_status" class="form-control modern-input-field">
                                            <option value="">All Candidates</option>
                                            <option value="not_called"
                                                {{ request('call_status') == 'not_called' ? 'selected' : '' }}>Not Called
                                                Yet</option>
                                            <option value="initiated"
                                                {{ request('call_status') == 'initiated' ? 'selected' : '' }}>Initiated /
                                                Pending</option>
                                            <option value="completed"
                                                {{ request('call_status') == 'completed' ? 'selected' : '' }}>Completed /
                                                Answered</option>
                                            <option value="interested"
                                                {{ request('call_status') == 'interested' ? 'selected' : '' }}>Interested
                                                Candidates</option>
                                            <option value="busy"
                                                {{ request('call_status') == 'busy' ? 'selected' : '' }}>Busy Candidates
                                            </option>
                                            <option value="failed"
                                                {{ request('call_status') == 'failed' ? 'selected' : '' }}>Failed / No
                                                Answer</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="row">
                                    <!-- Switch Filters -->
                                    <div class="col-md-6">
                                        <div class="filter-section-title">Match Criteria Switches</div>

                                        <div class="ios-switch-container">
                                            <span class="switch-label-text"><i
                                                    class="fa fa-location-dot me-2 text-primary"></i> Preferred
                                                Location</span>
                                            <label class="ios-switch">
                                                <input type="checkbox" id="pref_location" name="pref_location"
                                                    value="1" {{ !empty($request->pref_location) ? 'checked' : '' }}>
                                                <span class="ios-slider"></span>
                                            </label>
                                        </div>

                                        <div class="ios-switch-container">
                                            <span class="switch-label-text"><i class="fa fa-map-pin me-2 text-danger"></i>
                                                Current Location</span>
                                            <label class="ios-switch">
                                                <input type="checkbox" id="current_location" name="current_location"
                                                    value="1"
                                                    {{ !empty($request->current_location) ? 'checked' : '' }}>
                                                <span class="ios-slider"></span>
                                            </label>
                                        </div>

                                        <div class="ios-switch-container">
                                            <span class="switch-label-text"><i
                                                    class="fa fa-graduation-cap me-2 text-warning"></i> Matches
                                                Education</span>
                                            <label class="ios-switch">
                                                <input type="checkbox" id="education" name="education" value="1"
                                                    {{ !empty($request->education) ? 'checked' : '' }}>
                                                <span class="ios-slider"></span>
                                            </label>
                                        </div>

                                        <div class="ios-switch-container">
                                            <span class="switch-label-text"><i
                                                    class="fa fa-indian-rupee-sign me-2 text-success"></i> Matches Budget
                                                Range</span>
                                            <label class="ios-switch">
                                                <input type="checkbox" id="expected_salary" name="expected_salary"
                                                    value="1"
                                                    {{ !empty($request->expected_salary) ? 'checked' : '' }}>
                                                <span class="ios-slider"></span>
                                            </label>
                                        </div>
                                    </div>

                                    <!-- Range Slider & Dropdown Filters -->
                                    <div class="col-md-6">
                                        <div class="filter-section-title">Score Ranges & Rating Dropdown</div>

                                        <div class="mb-3">
                                            <label class="filter-label"><i class="fa fa-star me-1 text-warning"></i>
                                                Minimum Score Cutoff</label>
                                            <select name="score_min" id="score_min_select"
                                                class="form-control modern-input-field"
                                                onchange="if(this.value){ document.getElementById('overall-slider-input').value = this.value; document.getElementById('overall-val').innerText = this.value + '%'; }">
                                                <option value="">All Scores</option>
                                                <option value="90"
                                                    {{ request('score_min') == '90' ? 'selected' : '' }}>90%+ Match Score
                                                </option>
                                                <option value="80"
                                                    {{ request('score_min') == '80' ? 'selected' : '' }}>80%+ Match Score
                                                </option>
                                                <option value="70"
                                                    {{ request('score_min') == '70' ? 'selected' : '' }}>70%+ Match Score
                                                </option>
                                                <option value="60"
                                                    {{ request('score_min') == '60' ? 'selected' : '' }}>60%+ Match Score
                                                </option>
                                                <option value="50"
                                                    {{ request('score_min') == '50' ? 'selected' : '' }}>50%+ Match Score
                                                </option>
                                                <option value="40"
                                                    {{ request('score_min') == '40' ? 'selected' : '' }}>40%+ Match Score
                                                </option>
                                            </select>
                                        </div>

                                        <div class="slider-container">
                                            <label class="filter-label">Overall Percentage Match
                                                <span class="slider-value-badge"
                                                    id="overall-val">{{ !empty($request->score_min) ? $request->score_min : (!empty($request->overall_percentage) ? $request->overall_percentage : '30') }}%</span>
                                            </label>
                                            <input type="range" id="overall-slider-input" name="overall_percentage"
                                                class="modern-slider" min="30" max="100"
                                                value="{{ !empty($request->score_min) ? $request->score_min : (!empty($request->overall_percentage) ? $request->overall_percentage : '30') }}"
                                                oninput="document.getElementById('overall-val').innerText = this.value + '%';">
                                        </div>
                                    </div>
                                </div>

                                <div class="row mt-4 pt-2">
                                    <div class="col-md-8">
                                        <button type="submit"
                                            class="btn btn-apply-filters btn-block quick-action-btn py-2">
                                            <i class="fa fa-search me-1"></i> Apply Advanced Filters
                                        </button>
                                    </div>
                                    <div class="col-md-4">
                                        <a href="{{ url('related_candidate/' . $position->id) }}"
                                            class="btn btn-reset-filters btn-block quick-action-btn py-2">
                                            Reset Filters
                                        </a>
                                    </div>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>

            </div>

            <!-- QUICK GLOBAL & LIVE SEARCH INPUT CONTAINER -->
            <div class="row mb-4">
                <div class="col-12">
                    <form method="GET" action="{{ url('related_candidate/' . $position->id) }}"
                        id="candidateSearchForm">
                        <!-- Preserve current filter parameters -->
                        @if (request('call_status'))
                            <input type="hidden" name="call_status" value="{{ request('call_status') }}">
                        @endif
                        @if (request('score_min'))
                            <input type="hidden" name="score_min" value="{{ request('score_min') }}">
                        @endif
                        @if (request('overall_percentage'))
                            <input type="hidden" name="overall_percentage" value="{{ request('overall_percentage') }}">
                        @endif
                        @if (request('pref_location'))
                            <input type="hidden" name="pref_location" value="{{ request('pref_location') }}">
                        @endif
                        @if (request('current_location'))
                            <input type="hidden" name="current_location" value="{{ request('current_location') }}">
                        @endif
                        @if (request('education'))
                            <input type="hidden" name="education" value="{{ request('education') }}">
                        @endif
                        @if (request('expected_salary'))
                            <input type="hidden" name="expected_salary" value="{{ request('expected_salary') }}">
                        @endif
                        @if (request('min_exp'))
                            <input type="hidden" name="min_exp" value="{{ request('min_exp') }}">
                        @endif
                        @if (request('max_exp'))
                            <input type="hidden" name="max_exp" value="{{ request('max_exp') }}">
                        @endif
                        @if (request('filter_industry'))
                            <input type="hidden" name="filter_industry" value="{{ request('filter_industry') }}">
                        @endif
                        @if (request('filter_location'))
                            <input type="hidden" name="filter_location" value="{{ request('filter_location') }}">
                        @endif
                        @if (request('search_title'))
                            @if (is_array(request('search_title')))
                                @foreach (request('search_title') as $st)
                                    <input type="hidden" name="search_title[]" value="{{ $st }}">
                                @endforeach
                            @else
                                <input type="hidden" name="search_title" value="{{ request('search_title') }}">
                            @endif
                        @endif

                        <div class="input-group search-bar-container p-1 shadow-sm d-flex align-items-center"
                            style="background: #fff; border-radius: 12px; border: 1px solid #e2e8f0;">
                            <span class="input-group-text bg-transparent border-0"><i class="fa fa-search text-primary"
                                    style="font-size: 17px;"></i></span>
                            <input type="text" id="candidateSearchInput" name="search_keyword"
                                class="form-control border-0 bg-transparent"
                                placeholder="Type name, title, preferred location, phone, or specific skills to search across all pages..."
                                value="{{ request('search_keyword') }}" onkeyup="liveFilterByScores();"
                                style="font-size: 14px; box-shadow: none;">
                            <button type="submit" class="btn btn-primary px-4 py-2 me-1 font-w600"
                                style="border-radius: 8px; font-size: 13px;">
                                <i class="fa fa-search me-1"></i> Search
                            </button>
                            @if (request('search_keyword'))
                                <a href="{{ url('related_candidate/' . $position->id . '?' . http_build_query(request()->except(['search_keyword', 'page']))) }}"
                                    class="btn btn-outline-danger px-3 py-2 me-1 font-w600"
                                    style="border-radius: 8px; font-size: 13px;" title="Clear Search">
                                    <i class="fa fa-times me-1"></i> Clear
                                </a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            <!-- CANDIDATES LISTING ROW -->
            <div class="row" id="candidates-list-container">

                @if ($searched_candidate->isEmpty())
                    <div class="col-12" id="no-candidates-card">
                        <div class="premium-card text-center p-5">
                            <i class="fa-solid fa-folder-open text-muted mb-3" style="font-size: 48px;"></i>
                            <h5>No candidates found matching the selected filters.</h5>
                            <p class="text-muted">Try adjusting the match score sliders or toggling the locations switches.
                            </p>
                        </div>
                    </div>
                @endif

                @foreach ($searched_candidate as $candidate)
                    <div class="col-xl-12 col-lg-12 candidate-card-container animate__animated animate__fadeInUp"
                        data-id="{{ $candidate->id }}" data-name="{{ $candidate->name }}"
                        data-title="{{ $candidate->current_title ?? 'Software Professional' }}"
                        data-locations="{{ ($candidate->preferred_location ?? '') . ' ' . ($candidate->current_location ?? '') }}"
                        data-skills="{{ $candidate->skills ?? '' }}" data-overall="{{ $candidate->overall_percentage }}"
                        data-skills-pct="{{ $candidate->skills_percentage }}">

                        @php
                            // Dynamic accent colors based on overall match percentage
                            $accentColor = '#64748b'; // standard gray
                            $avatarBg = 'linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%)';
                            $avatarColor = '#475569';

                            if ($candidate->overall_percentage >= 75) {
                                $accentColor = '#10b981'; // emerald green
                                $avatarBg = 'linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%)';
                                $avatarColor = '#065f46';
                            } elseif ($candidate->overall_percentage >= 60) {
                                $accentColor = '#3b82f6'; // blue
                                $avatarBg = 'linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%)';
                                $avatarColor = '#1e40af';
                            } elseif ($candidate->overall_percentage >= 45) {
                                $accentColor = '#f59e0b'; // amber/orange
                                $avatarBg = 'linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%)';
                                $avatarColor = '#92400e';
                            }

                            // Create name monogram initials
                            $monogram = 'C';
                            if (!empty($candidate->name)) {
                                $words = explode(' ', trim($candidate->name));
                                $monogram = strtoupper(substr($words[0], 0, 1));
                                if (count($words) > 1 && !empty($words[count($words) - 1])) {
                                    $monogram .= strtoupper(substr($words[count($words) - 1], 0, 1));
                                }
                            }
                        @endphp

                        <div class="premium-candidate-card" style="--match-accent-color: {{ $accentColor }}">
                            <div class="candidate-flex-layout">

                                <!-- Left Section: Selection, Monogram & Info -->
                                <div class="candidate-left-col">
                                    <div class="d-flex align-items-center w-100">

                                        <!-- Custom Checkbox -->
                                        <div class="checkbox-wrapper">
                                            <label class="custom-checkbox-container mb-0">
                                                <input type="checkbox" class="candidateForSearch"
                                                    value="{{ $candidate->id }}__{{ $candidate->overall_percentage }}"
                                                    name="checkAllCandidate" onchange="selectedCandidate(this)">
                                                <span class="checkmark"></span>
                                            </label>
                                        </div>

                                        <!-- Initials Monogram Badge -->
                                        <div class="avatar-badge me-3"
                                            style="background: {{ $avatarBg }}; color: {{ $avatarColor }}; flex-shrink: 0;">
                                            {{ $monogram }}
                                        </div>

                                        <!-- Candidate Primary Info -->
                                        <div class="candidate-info-block" style="min-width: 0;">
                                            <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                                                <h5 class="candidate-name text-truncate" title="{{ $candidate->name }}"
                                                    style="margin: 0;">{{ ucwords(strtolower($candidate->name)) }}</h5>

                                                <!-- Campaign Sent Badges -->
                                                @if (!empty($candidate->last_whatsapp_sent))
                                                    <span class="status-pill status-pill-whatsapp"
                                                        title="Last WhatsApp send date"><i
                                                            class="fa-brands fa-whatsapp"></i>
                                                        {{ $candidate->last_whatsapp_sent }}</span>
                                                @endif
                                                @if (!empty($candidate->last_mail_sent))
                                                    <span class="status-pill status-pill-email"
                                                        title="Last Email send date"><i class="fa fa-envelope"></i>
                                                        {{ $candidate->last_mail_sent }}</span>
                                                @endif
                                            </div>
                                            <div class="candidate-title text-truncate"
                                                title="{{ $candidate->current_title ?? 'Software Developer' }}">
                                                {{ ucwords(strtolower($candidate->current_title ?? 'Software Developer')) }}
                                            </div>

                                            <div class="contact-details-row">
                                                <a href="mailto:{{ $candidate->email }}"
                                                    class="contact-item text-truncate" title="{{ $candidate->email }}">
                                                    <i class="fa-regular fa-envelope"></i>
                                                    <span>{{ $candidate->email ?? 'N/A' }}</span>
                                                </a>
                                                <a href="tel:{{ $candidate->mobile }}" class="contact-item text-truncate"
                                                    title="{{ $candidate->mobile }}">
                                                    <i class="fa-solid fa-mobile-screen-button"></i>
                                                    <span>{{ $candidate->mobile ?? 'N/A' }}</span>
                                                </a>
                                            </div>
                                        </div>

                                    </div>
                                </div>

                                <!-- Middle Section: AI Radial Score & Criteria Bars -->
                                <div class="candidate-middle-col">
                                    <div class="d-flex align-items-center gap-4">

                                        <!-- Glow radial circular score ring -->
                                        <div class="d-flex flex-column align-items-center justify-content-center pe-4 border-end"
                                            style="border-color: #f1f5f9 !important; min-width: 85px; flex-shrink: 0;">
                                            <div class="radial-gauge-container">
                                                <svg class="radial-gauge" viewBox="0 0 36 36">
                                                    <path class="circle-bg"
                                                        d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                                                    <path class="circle" stroke="{{ $accentColor }}"
                                                        stroke-dasharray="{{ $candidate->overall_percentage }}, 100"
                                                        d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                                                </svg>
                                                <div class="radial-percentage">{{ $candidate->overall_percentage }}%</div>
                                            </div>
                                            <div class="gauge-label">Match Score</div>
                                        </div>

                                        <!-- Progress Bars grid -->
                                        <div class="flex-grow-1">
                                            <div class="criteria-bars-grid">

                                                <!-- Position Match -->
                                                <div class="progress-bar-container">
                                                    <div class="progress-bar-label">
                                                        <span><i class="fa fa-briefcase"></i> Role</span>
                                                        <strong>{{ $candidate->position_percentage }}%</strong>
                                                    </div>
                                                    <div class="custom-progress-track">
                                                        <div class="custom-progress-bar"
                                                            style="width: {{ $candidate->position_percentage }}%; background: linear-gradient(90deg, #3b82f6 0%, #60a5fa 100%);">
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Skills Match -->
                                                <div class="progress-bar-container">
                                                    <div class="progress-bar-label">
                                                        <span><i class="fa fa-code"></i> Skills</span>
                                                        <strong>{{ $candidate->skills_percentage }}%</strong>
                                                    </div>
                                                    <div class="custom-progress-track">
                                                        <div class="custom-progress-bar"
                                                            style="width: {{ $candidate->skills_percentage }}%; background: linear-gradient(90deg, #8b5cf6 0%, #a78bfa 100%);">
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Location Match -->
                                                <div class="progress-bar-container">
                                                    <div class="progress-bar-label">
                                                        <span><i class="fa fa-location-dot"></i> Location</span>
                                                        <strong>{{ $candidate->location_percentage }}%</strong>
                                                    </div>
                                                    <div class="custom-progress-track">
                                                        <div class="custom-progress-bar"
                                                            style="width: {{ $candidate->location_percentage }}%; background: linear-gradient(90deg, #f59e0b 0%, #fbbf24 100%);">
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Experience Match -->
                                                <div class="progress-bar-container">
                                                    <div class="progress-bar-label">
                                                        <span><i class="fa fa-hourglass-half"></i> Exp</span>
                                                        <strong>{{ $candidate->experience_percentage }}%</strong>
                                                    </div>
                                                    <div class="custom-progress-track">
                                                        <div class="custom-progress-bar"
                                                            style="width: {{ $candidate->experience_percentage }}%; background: linear-gradient(90deg, #10b981 0%, #34d399 100%);">
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>

                                    </div>
                                </div>

                                <!-- Right Section: Preferences & Left Aligned Action Buttons -->
                                <div class="candidate-right-col">
                                    <div class="d-flex flex-column h-100 justify-content-between">

                                        <!-- Compact Info Details List -->
                                        <div class="pref-details-list mb-3">
                                            <div class="pref-item text-truncate"
                                                title="Preferred Location: {{ $candidate->preferred_location ?? 'Anywhere' }}">
                                                <i class="fa-regular fa-paper-plane text-primary"></i>
                                                <span class="text-truncate">Pref:
                                                    <strong>{{ Str::limit($candidate->preferred_location ?? 'Anywhere', 24) }}</strong></span>
                                            </div>
                                            <div class="pref-item text-truncate"
                                                title="Current Location: {{ $candidate->current_location ?? 'N/A' }}">
                                                <i class="fa-solid fa-map-location-dot text-danger"></i>
                                                <span class="text-truncate">Curr:
                                                    <strong>{{ Str::limit($candidate->current_location ?? 'N/A', 24) }}</strong></span>
                                            </div>
                                            <div class="pref-item text-truncate"
                                                title="Expected Salary: {{ $candidate->expected_salary ?? 'N/A' }}">
                                                <i class="fa-solid fa-indian-rupee-sign text-success"></i>
                                                <span class="text-truncate">Expected:
                                                    <strong>{{ $candidate->expected_salary ?? 'N/A' }}</strong></span>
                                            </div>
                                        </div>

                                        <!-- Left Aligned Action Buttons -->
                                        <div class="actions-flex border-top pt-2">

                                            <button class="action-badge-btn btn-outline-primary" data-toggle="modal"
                                                data-target="#candidates" onclick="openDetails('{{ $candidate->id }}');"
                                                title="View details profile">
                                                <i class="fa-regular fa-id-card"></i> Profile
                                            </button>

                                            <button class="action-badge-btn btn-outline-secondary"
                                                id="addToPipelineLink-{{ $candidate->id }}"
                                                onclick="addCandidateToPipeline('{{ $candidate->id }}', this)"
                                                title="Add to Candidate Pipeline">
                                                <i class="fa fa-plus"></i> Pipeline
                                            </button>

                                            <!-- Campaign mail quick button -->
                                            <button class="action-badge-btn action-btn-email"
                                                onclick="sendIndividualMail('{{ $candidate->id }}', {{ $candidate->overall_percentage }}, this)"
                                                title="Send Email Shortlist Invite">
                                                <i class="fa-regular fa-envelope"></i>
                                            </button>

                                            <!-- Campaign whatsapp quick button -->
                                            <button class="action-badge-btn action-btn-whatsapp"
                                                onclick="sendIndividualWhatsApp('{{ $candidate->id }}', {{ $candidate->overall_percentage }}, this)"
                                                title="Send WhatsApp Shortlist Invite">
                                                <i class="fa-brands fa-whatsapp"></i>
                                            </button>

                                            @if (optional(Auth::user())->is_wira_call_allowed == 1)
                                                @php
                                                    $latestCall = $candidate->wiraCalls->sortByDesc('id')->first();
                                                @endphp
                                                <div id="wira-call-cell-{{ $candidate->id }}"
                                                    data-call-id="{{ $latestCall ? $latestCall->call_id : '' }}"
                                                    data-candidate-id="{{ $candidate->id }}"
                                                    class="d-inline-block wira-call-container">
                                                    @if ($latestCall)
                                                        @php
                                                            $statusBadgeClass = 'badge-secondary';
                                                            if ($latestCall->status === 'initiated') {
                                                                $statusBadgeClass = 'badge-warning text-dark';
                                                            } elseif (
                                                                in_array($latestCall->status, [
                                                                    'in_progress',
                                                                    'finalizing',
                                                                ])
                                                            ) {
                                                                $statusBadgeClass = 'badge-info';
                                                            } elseif ($latestCall->status === 'completed') {
                                                                $statusBadgeClass = 'badge-success';
                                                            } elseif ($latestCall->status === 'failed') {
                                                                $statusBadgeClass = 'badge-danger';
                                                            } elseif ($latestCall->status === 'no_answer') {
                                                                $statusBadgeClass = 'badge-dark';
                                                            }
                                                        @endphp
                                                        <div class="d-flex align-items-center gap-1 ms-2">
                                                            <span class="badge {{ $statusBadgeClass }} cursor-pointer"
                                                                onclick="viewWiraCallDetails('{{ $latestCall->call_id }}')"
                                                                style="font-size: 11px; padding: 6px 10px;"
                                                                title="Click to view call details">
                                                                {{ ucwords(str_replace('_', ' ', $latestCall->status)) }}
                                                            </span>
                                                            @if (in_array($latestCall->status, ['initiated', 'in_progress', 'finalizing']))
                                                                <button class="btn btn-xxs btn-light p-1 shadow-none"
                                                                    onclick="refreshWiraCallStatus('{{ $latestCall->call_id }}', {{ $candidate->id }})"
                                                                    title="Refresh status"
                                                                    style="padding: 2px 4px !important; font-size: 10px; border: 1px solid #ccc; line-height: 1;">
                                                                    <i class="fa fa-refresh"></i>
                                                                </button>
                                                            @endif
                                                            @if (in_array($latestCall->status, ['completed', 'failed', 'no_answer']))
                                                                <button class="action-badge-btn btn-outline-success ms-2"
                                                                    onclick="openWiraCallModal({{ $candidate->id }}, '{{ addslashes($candidate->name) }}', '{{ $candidate->mobile }}')"
                                                                    title="Call again to re-screen candidate">
                                                                    <i class="fa fa-redo"></i> Call Again
                                                                </button>
                                                            @endif
                                                        </div>
                                                    @else
                                                        <button class="action-badge-btn btn-outline-success ms-2"
                                                            onclick="openWiraCallModal({{ $candidate->id }}, '{{ addslashes($candidate->name) }}', '{{ $candidate->mobile }}')"
                                                            title="Initiate AI Voice Screening Call">
                                                            <i class="fa fa-phone"></i> AI Call
                                                        </button>
                                                    @endif
                                                </div>
                                            @endif

                                        </div>

                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                @endforeach

                <div class="col-12 d-flex justify-content-center mt-3">
                    <div class="pagination-gutter" style="background: none; border: none;">
                        @if ($searched_candidate instanceof \Illuminate\Pagination\AbstractPaginator)
                            {{ $searched_candidate->withQueryString()->links() }}
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Floating Bulk Actions Toolbar (Slide-in) -->
    <div id="floating-actions-toolbar" class="floating-toolbar shadow-lg">
        <div class="d-flex align-items-center justify-content-between gap-4">
            <div class="d-flex align-items-center gap-2">
                <span class="toolbar-badge" id="toolbar-selection-count">0</span>
                <span class="text-white font-w600" style="font-size: 13.5px; letter-spacing: 0.2px;">Candidates
                    Selected</span>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-email-theme btn-sm font-w600 px-3 py-2 quick-action-btn" onclick="sendBulkMail()">
                    <i class="fa fa-envelope me-1"></i> Send Mail
                </button>
                <button class="btn btn-whatsapp-theme btn-sm font-w600 px-3 py-2 quick-action-btn"
                    onclick="sendWhatsApp()">
                    <i class="fa-brands fa-whatsapp me-1"></i> Send WhatsApp
                </button>
                @if (optional(Auth::user())->is_wira_call_allowed == 1)
                    <button class="btn btn-outline-primary btn-sm font-w600 px-3 py-2 quick-action-btn text-white"
                        style="background-color: rgba(59, 130, 246, 0.2) !important; border: 1px solid rgba(59, 130, 246, 0.4) !important;"
                        onclick="openBulkWiraCallModal()">
                        <i class="fa fa-phone me-1"></i> Bulk AI Call
                    </button>
                @endif

                <button class="btn btn-outline-light btn-sm font-w500 px-3 py-2 quick-action-btn"
                    style="border-color: rgba(255,255,255,0.3);" onclick="deselectAllCandidates()">
                    Cancel
                </button>
            </div>
        </div>
    </div>

    <script>
        // Initialize array of Selected Candidate tokens
        let count = 1;
        var arrayOfIds = new Array();

        function selectedCandidate(checkbox) {
            if (checkbox.checked == true) {
                // Check if it's already there
                if (!arrayOfIds.includes(checkbox.value)) {
                    arrayOfIds.push(checkbox.value);
                }
            } else {
                arrayOfIds = arrayOfIds.filter(item => item !== checkbox.value);
            }
            updateSelectedInputs();
        }

        function updateSelectedInputs() {
            $('#selectedCandidate').val(arrayOfIds.join(','));
            $('#selection-count').text(arrayOfIds.length);
            $('#toolbar-selection-count').text(arrayOfIds.length);

            if (arrayOfIds.length > 0) {
                $('#floating-actions-toolbar').addClass('active');
            } else {
                $('#floating-actions-toolbar').removeClass('active');
            }
        }

        function selectAllCandidate() {
            var checkboxes = document.getElementsByClassName('candidateForSearch');

            if (count == 1) {
                document.getElementById("selectAll").innerHTML = '<i class="fa fa-times me-1"></i> Deselect All';
                document.getElementById("selectAll").classList.remove('btn-select-all');
                document.getElementById("selectAll").classList.add('btn-deselect-all');

                arrayOfIds = [];
                for (var i = 0; i < checkboxes.length; i++) {
                    if (checkboxes[i].type == 'checkbox') {
                        checkboxes[i].checked = true;
                        if (checkboxes[i].value && !arrayOfIds.includes(checkboxes[i].value)) {
                            arrayOfIds.push(checkboxes[i].value);
                        }
                    }
                }
                count = 0;
            } else {
                deselectAllCandidates();
            }
            updateSelectedInputs();
        }

        function deselectAllCandidates() {
            // Uncheck all checkboxes on screen
            var checkboxes = document.getElementsByClassName('candidateForSearch');
            for (var i = 0; i < checkboxes.length; i++) {
                if (checkboxes[i].type == 'checkbox') {
                    checkboxes[i].checked = false;
                }
            }

            // Reset bulk selection controls
            var selectBtn = document.getElementById("selectAll");
            if (selectBtn) {
                selectBtn.innerHTML = '<i class="fa fa-check-double me-1"></i> Select All';
                selectBtn.classList.remove('btn-deselect-all');
                selectBtn.classList.add('btn-select-all');
            }

            arrayOfIds = [];
            count = 1;
            updateSelectedInputs();
        }

        /* High-Performance Client-Side Live Filter System */
        function liveFilterByScores() {
            var minOverall = parseInt(document.getElementById('overall-slider-input').value) || 0;
            var minSkill = parseInt(document.getElementById('skills-slider-input').value) || 0;
            var query = document.getElementById('candidateSearchInput').value.toLowerCase();

            var cards = document.getElementsByClassName('candidate-card-container');
            var visibleCount = 0;

            for (var i = 0; i < cards.length; i++) {
                var card = cards[i];
                var cardOverall = parseInt(card.getAttribute('data-overall')) || 0;
                var cardSkill = parseInt(card.getAttribute('data-skills-pct')) || 0;

                var queryMatch = true;
                if (query) {
                    var name = (card.getAttribute('data-name') || '').toLowerCase();
                    var title = (card.getAttribute('data-title') || '').toLowerCase();
                    var locations = (card.getAttribute('data-locations') || '').toLowerCase();
                    var skills = (card.getAttribute('data-skills') || '').toLowerCase();
                    queryMatch = name.includes(query) || title.includes(query) || locations.includes(query) || skills
                        .includes(query);
                }

                if (cardOverall >= minOverall && cardSkill >= minSkill && queryMatch) {
                    card.style.display = "";
                    card.style.opacity = "1";
                    visibleCount++;
                } else {
                    card.style.display = "none";
                    card.style.opacity = "0";
                }
            }

            // Show/hide empty state placeholder card dynamically
            var placeholder = document.getElementById('no-candidates-card');
            if (visibleCount === 0) {
                if (!placeholder) {
                    var container = document.getElementById('candidates-list-container');
                    var emptyHtml = `
                    <div class="col-12" id="no-candidates-card">
                        <div class="premium-card text-center p-5">
                            <i class="fa-solid fa-folder-open text-muted mb-3" style="font-size: 48px;"></i>
                            <h5>No candidates match the current filters.</h5>
                            <p class="text-muted">Try moving the ranges sliders down or refining your keyword search.</p>
                        </div>
                    </div>`;
                    container.insertAdjacentHTML('afterbegin', emptyHtml);
                } else {
                    placeholder.style.display = "";
                }
            } else {
                if (placeholder) {
                    placeholder.style.display = "none";
                }
            }
        }

        function addCandidateToPipeline(candidateId, btn) {
            var positionIds = ['{{ $position->id }}'];
            var originalContent = btn.innerHTML;
            btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Adding';
            btn.style.pointerEvents = 'none';
            btn.style.opacity = '0.7';

            $.ajax({
                type: 'POST',
                url: "{{ url('add-candidate-to-multiple-pipeline') }}",
                data: {
                    '_token': "{{ csrf_token() }}",
                    candidateId: candidateId,
                    positionIds: positionIds
                },
                success: function(response) {
                    btn.innerHTML = '<i class="fa fa-check"></i> Added';
                    btn.className = "action-badge-btn btn-success quick-action-btn";
                    successMsg("Added To Pipeline successfully");
                },
                error: function() {
                    btn.innerHTML = originalContent;
                    btn.style.pointerEvents = 'auto';
                    btn.style.opacity = '1';
                    errorMsg("Failed to add candidate to pipeline.");
                }
            });
        }

        function openDetails(candidate_id) {
            $.ajax({
                type: 'POST',
                url: "{{ url('candidate/details') }}",
                data: {
                    _token: "{{ csrf_token() }}",
                    candidate_id: candidate_id,
                    display_action_button: 1
                },
                success: function(response) {
                    $('#modal-section').html(response);
                    $('#rightModal').modal('show');
                }
            });
        }

        // Load SweetAlert2 dynamically if missing
        if (typeof Swal === 'undefined') {
            var script = document.createElement('script');
            script.src = "https://cdn.jsdelivr.net/npm/sweetalert2@11";
            document.head.appendChild(script);
        }

        // Bulk actions
        function sendBulkMail() {
            var positionId = $('#positionId').val();
            var selectedCandidate = $('#selectedCandidate').val();
            if (!selectedCandidate || selectedCandidate.length <= 0) {
                errorMsg("Please select candidate");
                return false;
            }

            Swal.fire({
                title: 'Sending Mails',
                text: 'Mails are being queued for delivery. Please wait...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            $.ajax({
                type: 'POST',
                url: "{{ url('send-related-candidate-mail') }}",
                data: {
                    positionId: positionId,
                    selectedCandidate: selectedCandidate,
                    '_token': "{{ csrf_token() }}"
                },
                success: function(response) {
                    Swal.close();
                    if (response == 1 || response.status === 'success') {
                        successMsg("Mails shortlisting campaigns launched successfully.");
                    } else if (response.error_type === 'app_password_missing' || response.error_type ===
                        'app_password_invalid') {
                        Swal.fire({
                            title: 'Email Setup Required',
                            text: response.message,
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#3085d6',
                            cancelButtonColor: '#d33',
                            confirmButtonText: 'Update App Password'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = "{{ url('generate-app-password') }}";
                            }
                        });
                    } else {
                        errorMsg(response.message || response);
                    }
                },
                error: function(xhr) {
                    Swal.close();
                    var errMsg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message :
                        "Mail dispatch failed. Please try again.";
                    errorMsg(errMsg);
                }
            });
        }

        function sendWhatsApp() {
            var positionId = $('#positionId').val();
            var selectedCandidate = $('#selectedCandidate').val();

            if (!selectedCandidate || selectedCandidate.length <= 0) {
                errorMsg("Please select candidate");
                return false;
            }

            Swal.fire({
                title: 'Sending WhatsApp Messages',
                text: 'Sending messages via WATI API. Please wait...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            $.ajax({
                type: 'POST',
                url: "{{ url('send-related-candidate-whatsappSms') }}",
                data: {
                    positionId: positionId,
                    selectedCandidate: selectedCandidate,
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    Swal.close();
                    successMsg("WhatsApp Campaign launched successfully.");
                },
                error: function(xhr) {
                    Swal.close();
                    console.error(xhr.responseText);
                    var errMsg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message :
                        "Failed to dispatch WhatsApp campaign.";
                    errorMsg(errMsg);
                }
            });
        }

        // Individual Quick Actions
        function sendIndividualMail(candidateId, percentage, btn) {
            var positionId = $('#positionId').val();
            var originalText = btn.innerHTML;
            btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i>';
            btn.disabled = true;

            $.ajax({
                type: 'POST',
                url: "{{ url('send-related-candidate-mail') }}",
                data: {
                    positionId: positionId,
                    selectedCandidate: candidateId + '__' + percentage,
                    '_token': "{{ csrf_token() }}"
                },
                success: function(response) {
                    if (response == 1 || response.status === 'success') {
                        btn.innerHTML = '<i class="fa fa-check"></i>';
                        btn.className = "action-badge-btn btn-success quick-action-btn";
                        successMsg("Mail Sent Successfully");
                    } else if (response.error_type === 'app_password_missing' || response.error_type ===
                        'app_password_invalid') {
                        btn.innerHTML = originalText;
                        btn.disabled = false;
                        Swal.fire({
                            title: 'Email Setup Required',
                            text: response.message,
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#3085d6',
                            cancelButtonColor: '#d33',
                            confirmButtonText: 'Update App Password'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = "{{ url('generate-app-password') }}";
                            }
                        });
                    } else {
                        btn.innerHTML = originalText;
                        btn.disabled = false;
                        errorMsg(response.message || response);
                    }
                },
                error: function(xhr) {
                    btn.innerHTML = originalText;
                    btn.disabled = false;
                    var errMsg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message :
                        "Failed to send email. Please try again.";
                    errorMsg(errMsg);
                }
            });
        }

        function sendIndividualWhatsApp(candidateId, percentage, btn) {
            var positionId = $('#positionId').val();
            var originalText = btn.innerHTML;
            btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i>';
            btn.disabled = true;

            $.ajax({
                type: 'POST',
                url: "{{ url('send-related-candidate-whatsappSms') }}",
                data: {
                    positionId: positionId,
                    selectedCandidate: candidateId + '__' + percentage,
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    btn.innerHTML = '<i class="fa fa-check"></i>';
                    btn.className = "action-badge-btn btn-success quick-action-btn";
                    successMsg("WhatsApp Message Sent Successfully");
                },
                error: function(xhr) {
                    btn.innerHTML = originalText;
                    btn.disabled = false;
                    console.error(xhr.responseText);
                    errorMsg("Failed to dispatch WhatsApp message.");
                }
            });
        }
    </script>

    @if (optional(Auth::user())->is_wira_call_allowed == 1)
        <!-- Wira AI Modals -->
        <div class="modal fade" id="wiraCallModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="fa fa-phone text-primary me-2"></i>Configure Outbound AI Call
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form id="wiraCallForm">
                        @csrf
                        <input type="hidden" name="source" value="candidate">
                        <input type="hidden" name="sheet_id" id="wira_sheet_id">
                        <div class="modal-body text-start">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label font-w600 text-dark">Candidate Name</label>
                                    <input type="text" name="candidate_name" id="wira_candidate_name"
                                        class="form-control" required readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label font-w600 text-dark">Phone Number (E.164)</label>
                                    <input type="text" name="mobile" id="wira_mobile" class="form-control" required
                                        readonly>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label font-w600 text-dark">Position / Job Title</label>
                                    <input type="text" name="position" id="wira_position" class="form-control"
                                        readonly required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label font-w600 text-dark">Company Name</label>
                                    <input type="text" name="company_name" id="wira_company_name"
                                        class="form-control" readonly required value="White Force">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label font-w600 text-dark">Screening Language</label>
                                @php
                                    $userCatSingle = optional(Auth::user())->software_category ?? 'offrole';
                                    $defLangSingle = $userCatSingle === 'onrole' ? 'en' : 'hi';
                                @endphp
                                <select name="language" id="wira_language" class="form-control" required>
                                    <option value="hi" {{ $defLangSingle == 'hi' ? 'selected' : '' }}>Hindi (हिन्दी)
                                    </option>
                                    <option value="en" {{ $defLangSingle == 'en' ? 'selected' : '' }}>English
                                    </option>
                                    <option value="bn">Bengali (বাংলা)</option>
                                    <option value="gu">Gujarati (ગુજરાતી)</option>
                                    <option value="kn">Kannada (ಕನ್ನಡ)</option>
                                    <option value="ml">Malayalam (മലയാളം)</option>
                                    <option value="mr">Marathi (मराठी)</option>
                                    <option value="or">Oriya (ଓଡ଼ିଆ)</option>
                                    <option value="pa">Punjabi (ਪੰਜਾਬੀ)</option>
                                    <option value="ta">Tamil (தமிழ்)</option>
                                    <option value="te">Telugu (తెలుగు)</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label font-w600 text-dark">Opening Greeting / Intro Speech (Hindi /
                                    English)</label>
                                <textarea name="intro" id="wira_intro" class="form-control" rows="3" required readonly></textarea>
                                <small class="text-muted">Use <code>${name}</code>, <code>${jobTitle}</code>, and
                                    <code>${companyName}</code> placeholders. They will be auto-substituted by the
                                    AI.</small>
                            </div>
                            <div class="mb-3">
                                <label class="form-label font-w600 text-dark">Job Description (JD)</label>
                                <textarea name="job_description" id="wira_jd" class="form-control" rows="4" required></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary" id="wiraSubmitBtn">Initiate Call</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="bulkWiraCallModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="fa fa-phone text-primary me-2"></i>Configure Bulk Outbound AI
                            Call</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form id="bulkWiraCallForm">
                        @csrf
                        <input type="hidden" name="source" value="candidate">
                        <input type="hidden" name="position_id" value="{{ $position->id }}">
                        <div id="bulk_sheet_ids_container"></div>
                        <div class="modal-body text-start">
                            <div class="alert alert-info p-2 mb-3">
                                <strong>Selected Candidates:</strong> <span id="bulk_candidate_count">0</span> candidates.
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label font-w600 text-dark">Position / Job Title</label>
                                    <input type="text" class="form-control" value="{{ $position->position_name }}"
                                        readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label font-w600 text-dark">Company Name</label>
                                    <input type="text" name="company_name" id="bulk_wira_company_name"
                                        class="form-control" value="White Force" readonly>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label font-w600 text-dark">Screening Language</label>
                                @php
                                    $userCategory = optional(Auth::user())->software_category ?? 'offrole';
                                    $defaultLang = $userCategory === 'onrole' ? 'en' : 'hi';
                                @endphp
                                <select name="language" id="bulk_wira_language" class="form-control" required>
                                    <option value="hi" {{ $defaultLang == 'hi' ? 'selected' : '' }}>Hindi (हिन्दी)
                                    </option>
                                    <option value="en" {{ $defaultLang == 'en' ? 'selected' : '' }}>English</option>
                                    <option value="bn">Bengali (বাংলা)</option>
                                    <option value="gu">Gujarati (ગુજરાતી)</option>
                                    <option value="kn">Kannada (ಕನ್ನಡ)</option>
                                    <option value="ml">Malayalam (മലയാളം)</option>
                                    <option value="mr">Marathi (मराठी)</option>
                                    <option value="or">Oriya (ଓଡ଼ିଆ)</option>
                                    <option value="pa">Punjabi (ਪੰਜਾਬੀ)</option>
                                    <option value="ta">Tamil (தமிழ்)</option>
                                    <option value="te">Telugu (తెలుగు)</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label font-w600 text-dark">Opening Greeting / Intro Speech (Hindi /
                                    English)</label>
                                <textarea name="intro" id="bulk_wira_intro" class="form-control" rows="3" required></textarea>
                                <small class="text-muted">Use <code>${name}</code>, <code>${jobTitle}</code>, and
                                    <code>${companyName}</code> placeholders. They will be auto-substituted for each
                                    candidate.</small>
                            </div>
                            <div class="mb-3">
                                <label class="form-label font-w600 text-dark">Job Description (JD)</label>
                                <textarea name="job_description" id="bulk_wira_jd" class="form-control" rows="4" required></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary" id="bulkWiraSubmitBtn">Initiate Bulk
                                Call</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="wiraCallDetailsModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="fa fa-history text-primary me-2"></i>AI Voice Call Details</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-start" id="wiraCallDetailsBody">
                        <div class="text-center my-4 py-4" id="wiraCallDetailsLoader">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="mt-2 text-muted">Fetching latest call details and transcript...</p>
                        </div>

                        <div class="d-none" id="wiraCallDetailsContent">
                            <div class="row mb-4 text-center">
                                <div class="col-sm-4 border-end">
                                    <span class="d-block text-muted text-uppercase font-w500 fs-13 mb-1">Status</span>
                                    <h4 class="mb-0 font-w600" id="detail_status">-</h4>
                                </div>
                                <div class="col-sm-4 border-end">
                                    <span class="d-block text-muted text-uppercase font-w500 fs-13 mb-1">Interest
                                        Level</span>
                                    <h4 class="mb-0 font-w600" id="detail_interest">-</h4>
                                </div>
                                <div class="col-sm-4">
                                    <span class="d-block text-muted text-uppercase font-w500 fs-13 mb-1">AI Score</span>
                                    <h4 class="mb-0 font-w600" id="detail_score">-</h4>
                                </div>
                            </div>

                            <div class="card bg-light border-0 mb-4">
                                <div class="card-body p-3">
                                    <div class="row align-items-center">
                                        <div class="col-md-6 mb-2 mb-md-0">
                                            <strong>Duration:</strong> <span id="detail_duration">-</span> seconds
                                        </div>
                                        <div class="col-md-6 text-md-end" id="recording_container">
                                            <!-- Player will be added here -->
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <h5 class="font-w600 mb-3"><i class="fa fa-comments text-info me-2"></i>Call Transcript</h5>
                            <div class="border rounded p-3 bg-white" style="max-height: 350px; overflow-y: auto;"
                                id="detail_transcript">
                                <!-- Transcripts go here -->
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        <script>
            const WIRA_LOCALIZED_INTROS = {
                hi: "हेलो, मैं वीरा बात कर रही हूँ व्हाइट फोर्स की तरफ से। मैं आपसे एक जॉब के बारे में बात करना चाहती हूँ।",
                en: "Hello, I am Wira speaking from White Force. I would like to talk to you about a job opportunity.",
                bn: "হ্যালো, আমি হোয়াইট ফোর্সের পক্ষ থেকে ভিরা বলছি। আমি আপনার সাথে একটি চাকরি সম্পর্কে কথা বলতে চাই।",
                gu: "હેલો, હું વ્હાઇટ ફોર્સ તરફથી વીરા વાત કરી રહી છું. હું તમારી સાથે એક નોકરી વિશે વાત કરવા માંગુ છું.",
                kn: "ಹಲೋ, ನಾನು ವೈಟ್ ಫೋರ್ಸ್ ಕಡೆಯಿಂದ ವೀರಾ ಮಾತನಾಡುತ್ತಿದ್ದೇನೆ. ನಾನು ನಿಮ್ಮೊಂದಿಗೆ ಕೆಲಸದ ಬಗ್ಗೆ ಮಾತನಾಡಲು ಬಯಸುತ್ತೇನೆ.",
                ml: "ഹലോ, വൈറ്റ് ഫോഴ്‌സിൽ നിന്ന് വീരയാണ് സംസാരിക്കുന്നത്. ഒരു ജോലിയെക്കുറിച്ച് നിങ്ങളോട് സംസാരിക്കാൻ ഞാൻ ആഗ്രഹിക്കുന്നു.",
                mr: "हॅलो, मी व्हाईट फोर्स तर्फे वीरा बोलत आहे. मला तुमच्याशी एका नोकरीबद्दल बोलायचे आहे.",
                or: "ହାଲୋ, ମୁଁ ହ୍ୱାଇଟ୍ ଫୋର୍ସ ପକ୍ଷରୁ ଭିରା କହୁଛି। ମୁଁ ଆପଣଙ୍କ ସହିତ ଗୋଟିଏ ଚାକିରି ବିଷୟରେ କଥା ହେବାକୁ ଚାହୁଁଛି।",
                pa: "ਹੈਲੋ, ਮੈਂ ਵਾਈਟ ਫੋਰਸ ਵੱਲੋਂ ਵੀਰਾ ਬੋਲ ਰਹੀ ਹਾਂ। ਮੈਂ ਤੁਹਾਡੇ ਨਾਲ ਇੱਕ ਨੌਕਰੀ ਬਾਰੇ ਗੱਲ ਕਰਨਾ ਚਾਹੁੰਦੀ ਹਾਂ।",
                ta: "ஹலோ, நான் வொயிட் ஃபோர்ஸ் சார்பாக வீரா பேசுகிறேன். உங்களோடு ஒரு வேலை வாய்ப்பு பற்றி பேச விரும்புகிறேன்.",
                te: "హలో, నేను వైట్ ఫోర్స్ తరపున వీరా మాట్లాడుతున్నాను. నేను మీతో ఒక ఉద్యోగం గురించి మాట్లాడాలనుకుంటున్నాను."
            };

            function getWiraLocalizedIntro(lang) {
                return WIRA_LOCALIZED_INTROS[lang] || WIRA_LOCALIZED_INTROS['hi'];
            }

            $(document).on('change', '#wira_language', function() {
                var lang = $(this).val();
                $('#wira_intro').val(getWiraLocalizedIntro(lang));
            });

            $(document).on('change', '#bulk_wira_language', function() {
                var lang = $(this).val();
                $('#bulk_wira_intro').val(getWiraLocalizedIntro(lang));
            });

            function openWiraCallModal(candidateId, name, mobile) {
                $('#wira_sheet_id').val(candidateId);
                $('#wira_candidate_name').val(name);
                $('#wira_mobile').val(mobile);

                // Prefill positions info
                $('#wira_position').val("{{ $position->position_name }}");
                $('#wira_company_name').val("White Force");

                var currentLang = $('#wira_language').val() || "{{ $defLangSingle }}";
                $('#wira_intro').val(getWiraLocalizedIntro(currentLang));

                @php
                    $location = $position->locations ?? ($position->city ?? 'N/A');
                    $experience = '';
                    if ($position->min_year_exp !== null && $position->max_year_exp !== null) {
                        $experience = $position->min_year_exp . ' to ' . $position->max_year_exp . ' Years';
                    } elseif ($position->min_year_exp !== null) {
                        $experience = $position->min_year_exp . '+ Years';
                    } else {
                        $experience = 'N/A';
                    }

                    $salary = '';
                    if ($position->min_salary !== null && $position->max_salary !== null) {
                        $salary = $position->min_salary . ' - ' . $position->max_salary;
                    } else {
                        $salary = 'N/A';
                    }

                    $edu = $position->edu_qualification ?? 'N/A';
                    $skills = $position->skill_set ?? 'N/A';

                    $rawJd = strip_tags(html_entity_decode($position->job_description ?? ''));
                    $rawJd = trim(preg_replace('/\s+/', ' ', $rawJd));

                    $cleanJd = 'Job Title: ' . $position->position_name . "\n" . 'Location: ' . $location . "\n" . 'Experience Required: ' . $experience . "\n" . 'Salary Range: ' . $salary . "\n" . 'Education Qualification: ' . $edu . "\n" . 'Skills Required: ' . $skills . "\n" . "Job Description:\n" . $rawJd;
                @endphp
                var jdText = {!! json_encode($cleanJd) !!};
                $('#wira_jd').val(jdText);

                $('#wiraCallModal').modal('show');
            }

            function openBulkWiraCallModal() {
                if (arrayOfIds.length === 0) {
                    toastr.warning("Please select at least one candidate using checkboxes.");
                    return;
                }

                var cleanIds = arrayOfIds.map(function(val) {
                    return val.split('__')[0];
                });

                $('#bulk_candidate_count').text(cleanIds.length);

                var container = $('#bulk_sheet_ids_container');
                container.empty();
                // Explicitly send source=candidate so backend processes both candidates and new_import_candidates
                container.append('<input type="hidden" name="source" value="candidate">');
                cleanIds.forEach(function(id) {
                    container.append('<input type="hidden" name="ids[]" value="' + id + '">');
                    container.append('<input type="hidden" name="sheet_ids[]" value="' + id + '">');
                });

                var currentLang = $('#bulk_wira_language').val() || 'hi';
                $('#bulk_wira_intro').val(getWiraLocalizedIntro(currentLang));

                @php
                    $location = $position->locations ?? ($position->city ?? 'N/A');
                    $experience = '';
                    if ($position->min_year_exp !== null && $position->max_year_exp !== null) {
                        $experience = $position->min_year_exp . ' to ' . $position->max_year_exp . ' Years';
                    } elseif ($position->min_year_exp !== null) {
                        $experience = $position->min_year_exp . '+ Years';
                    } else {
                        $experience = 'N/A';
                    }

                    $salary = '';
                    if ($position->min_salary !== null && $position->max_salary !== null) {
                        $salary = $position->min_salary . ' - ' . $position->max_salary;
                    } else {
                        $salary = 'N/A';
                    }

                    $edu = $position->edu_qualification ?? 'N/A';
                    $skills = $position->skill_set ?? 'N/A';

                    $rawJd = strip_tags(html_entity_decode($position->job_description ?? ''));
                    $rawJd = trim(preg_replace('/\s+/', ' ', $rawJd));

                    $cleanJd = 'Job Title: ' . $position->position_name . "\n" . 'Location: ' . $location . "\n" . 'Experience Required: ' . $experience . "\n" . 'Salary Range: ' . $salary . "\n" . 'Education Qualification: ' . $edu . "\n" . 'Skills Required: ' . $skills . "\n" . "Job Description:\n" . $rawJd;
                @endphp
                var jdText = {!! json_encode($cleanJd) !!};
                $('#bulk_wira_jd').val(jdText);

                $('#bulkWiraCallModal').modal('show');
            }

            $('#wiraCallForm').on('submit', function(e) {
                e.preventDefault();
                var submitBtn = $('#wiraSubmitBtn');
                submitBtn.prop('disabled', true).html(
                    '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Initiating...'
                );

                $.ajax({
                    url: "{{ route('wira.ai.initiate') }}",
                    type: "POST",
                    data: $(this).serialize(),
                    success: function(response) {
                        if (response.success) {
                            $('#wiraCallModal').modal('hide');
                            toastr.success(response.message || "Call initiated successfully!");
                            setTimeout(function() {
                                location.reload();
                            }, 1000);
                        } else {
                            toastr.error(response.message || "Failed to initiate call.");
                            submitBtn.prop('disabled', false).text('Initiate Call');
                        }
                    },
                    error: function(xhr) {
                        var msg = xhr.responseJSON ? xhr.responseJSON.message : "An error occurred.";
                        toastr.error(msg);
                        submitBtn.prop('disabled', false).text('Initiate Call');
                    }
                });
            });

            $('#bulkWiraCallForm').on('submit', function(e) {
                e.preventDefault();
                var submitBtn = $('#bulkWiraSubmitBtn');
                submitBtn.prop('disabled', true).html(
                    '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Initiating...'
                );

                $.ajax({
                    url: "{{ route('wira.ai.initiate_bulk') }}",
                    type: "POST",
                    data: $(this).serialize(),
                    success: function(response) {
                        if (response.success) {
                            $('#bulkWiraCallModal').modal('hide');
                            toastr.success(response.message || "Bulk calls initiated successfully!");
                            setTimeout(function() {
                                location.reload();
                            }, 1500);
                        } else {
                            toastr.error(response.message || "Failed to initiate bulk calls.");
                            submitBtn.prop('disabled', false).text('Initiate Bulk Call');
                        }
                    },
                    error: function(xhr) {
                        var msg = xhr.responseJSON ? xhr.responseJSON.message : "An error occurred.";
                        toastr.error(msg);
                        submitBtn.prop('disabled', false).text('Initiate Bulk Call');
                    }
                });
            });

            function refreshWiraCallStatus(callId, candidateId) {
                var cell = $('#wira-call-cell-' + candidateId);
                var originalHtml = cell.html();
                cell.html(
                    '<div class="spinner-border spinner-border-sm text-primary" role="status"><span class="visually-hidden">Loading...</span></div>'
                );

                $.ajax({
                    url: "{{ url('wira-ai/refresh-status') }}/" + callId,
                    type: "GET",
                    success: function(response) {
                        if (response.success) {
                            toastr.success("Status synced successfully!");
                            setTimeout(function() {
                                location.reload();
                            }, 500);
                        } else {
                            toastr.error(response.message || "Failed to refresh status.");
                            cell.html(originalHtml);
                        }
                    },
                    error: function() {
                        toastr.error("An error occurred while refreshing status.");
                        cell.html(originalHtml);
                    }
                });
            }

            function viewWiraCallDetails(callId) {
                $('#wiraCallDetailsLoader').removeClass('d-none');
                $('#wiraCallDetailsContent').addClass('d-none');
                $('#wiraCallDetailsModal').modal('show');

                $.ajax({
                    url: "{{ url('wira-ai/call-details') }}/" + callId,
                    type: "GET",
                    success: function(response) {
                        if (response.success) {
                            var call = response.data;

                            var statusText = call.status.toUpperCase().replace('_', ' ');
                            $('#detail_status').text(statusText);
                            $('#detail_interest').text(call.interest ? call.interest.toUpperCase() : 'N/A');
                            $('#detail_score').text(call.score !== null ? call.score : 'N/A');
                            $('#detail_duration').text(call.duration !== null ? call.duration : '0');

                            var recContainer = $('#recording_container');
                            recContainer.empty();
                            if (call.recording_url) {
                                recContainer.html(
                                    '<audio controls class="w-100" style="height: 32px;"><source src="' + call
                                    .recording_url +
                                    '" type="audio/mpeg">Your browser does not support the audio element.</audio>'
                                );
                            } else {
                                recContainer.html('<span class="text-muted fs-13">Recording not available</span>');
                            }

                            var transBox = $('#detail_transcript');
                            transBox.empty();
                            if (call.transcript && call.transcript.length > 0) {
                                call.transcript.forEach(function(item) {
                                    var roleLabel = item.role === 'assistant' ? 'AI Assistant' :
                                        'Candidate';
                                    var alertClass = item.role === 'assistant' ? 'alert-info' :
                                        'alert-secondary';
                                    transBox.append('<div class="alert ' + alertClass +
                                        ' p-2 mb-2"><strong class="d-block mb-1 fs-12 text-primary">' +
                                        roleLabel + ':</strong>' + item.content + '</div>');
                                });
                            } else {
                                transBox.html(
                                    '<div class="text-center text-muted my-3">No transcript available for this call state.</div>'
                                );
                            }

                            $('#wiraCallDetailsLoader').addClass('d-none');
                            $('#wiraCallDetailsContent').removeClass('d-none');
                        } else {
                            toastr.error(response.message || "Failed to load call details.");
                            $('#wiraCallDetailsModal').modal('hide');
                        }
                    },
                    error: function() {
                        toastr.error("An error occurred while fetching details.");
                        $('#wiraCallDetailsModal').modal('hide');
                    }
                });
            }

            // Connect to real-time call status WebSocket
            $(document).ready(function() {
                var pingInterval = null;

                function initWiraWebSocket() {
                    var socketUrl = "wss://astro-buddy.in/AI/real-time-call-viewer";
                    var ws = new WebSocket(socketUrl);

                    ws.addEventListener("open", function() {
                        console.log("Connected to Wira AI WebSocket Server.");
                        if (pingInterval) clearInterval(pingInterval);
                        pingInterval = setInterval(function() {
                            if (ws.readyState === WebSocket.OPEN) {
                                ws.send(JSON.stringify({
                                    type: "ping"
                                }));
                            }
                        }, 20000);
                    });

                    ws.addEventListener("message", function(event) {
                        try {
                            var message = JSON.parse(event.data);
                            if (message.type === "call_updated" && message.data) {
                                var call = message.data;
                                var jobId = call.id; // e.g. "103" (jobId)
                                var callId = call.callId; // e.g. Plivo UUID
                                var status = call.status;

                                console.log("Real-time call update received:", call);

                                // Find cell by callId or jobId
                                var badgeContainer = $('.wira-call-container[data-call-id="' + callId + '"]');
                                if (badgeContainer.length === 0 && jobId) {
                                    badgeContainer = $('.wira-call-container[data-call-id="' + jobId + '"]');
                                }

                                if (badgeContainer.length > 0) {
                                    var candidateId = badgeContainer.data('candidate-id');
                                    var statusBadgeClass = "badge-secondary";
                                    if (status === "initiated") statusBadgeClass = "badge-warning text-dark";
                                    else if (status === "in_progress" || status === "finalizing")
                                        statusBadgeClass =
                                        "badge-info";
                                    else if (status === "completed") statusBadgeClass = "badge-success";
                                    else if (status === "failed") statusBadgeClass = "badge-danger";
                                    else if (status === "no_answer") statusBadgeClass = "badge-dark";

                                    var statusText = status.toUpperCase().replace("_", " ");

                                    var badgeHtml = '<div class="d-flex align-items-center gap-2 ms-2">' +
                                        '<span class="badge ' + statusBadgeClass +
                                        ' cursor-pointer" onclick="viewWiraCallDetails(\'' + callId +
                                        '\')" style="font-size: 11px; padding: 6px 10px;">' +
                                        statusText +
                                        '</span>';

                                    if (["initiated", "in_progress", "finalizing"].includes(status)) {
                                        badgeHtml +=
                                            '<button class="btn btn-xxs btn-light p-1 shadow-none" onclick="refreshWiraCallStatus(\'' +
                                            callId + '\', ' + candidateId +
                                            ')" title="Refresh status" style="padding: 2px 4px !important; font-size: 10px; border: 1px solid #ccc; line-height: 1;">' +
                                            '<i class="fa fa-refresh"></i>' +
                                            '</button>';
                                    }
                                    if (["completed", "failed", "no_answer"].includes(status)) {
                                        badgeHtml +=
                                            '<button class="action-badge-btn btn-outline-success ms-2" onclick="openWiraCallModal(' +
                                            candidateId + ', \'' + call.name + '\', \'' + call.fromPhone +
                                            '\')" title="Call Again" style="padding: 1px 4px !important; font-size: 10px; line-height: 1;">' +
                                            '<i class="fa fa-redo"></i> Call Again' +
                                            '</button>';
                                    }

                                    badgeHtml += '</div>';

                                    badgeContainer.html(badgeHtml);

                                    // Update data-call-id so that next WebSocket messages match the new UUID
                                    if (callId && badgeContainer.attr('data-call-id') !== callId) {
                                        badgeContainer.attr('data-call-id', callId);
                                    }

                                    if (["completed", "failed", "no_answer"].includes(status)) {
                                        toastr.info("Call status updated to: " + statusText);
                                        $.ajax({
                                            url: "{{ url('wira-ai/call-details') }}/" + callId,
                                            type: "GET"
                                        });
                                    }
                                }
                            }
                        } catch (e) {
                            console.error("Error processing WebSocket message:", e);
                        }
                    });

                    ws.addEventListener("close", function() {
                        if (pingInterval) clearInterval(pingInterval);
                        console.log("WebSocket connection closed. Reconnecting silently in 10 seconds...");
                        setTimeout(function() {
                            initWiraWebSocket();
                        }, 10000);
                    });

                    ws.addEventListener("error", function(err) {
                        console.error("WebSocket error:", err);
                    });
                }

                initWiraWebSocket();
            });
        </script>
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script>
            $(document).ready(function() {
                if ($.fn.select2) {
                    $('#search_title_multi').select2({
                        placeholder: "Select Designation / Title(s)",
                        allowClear: true,
                        width: '100%'
                    });
                }
            });
        </script>
    @endif
@endsection
