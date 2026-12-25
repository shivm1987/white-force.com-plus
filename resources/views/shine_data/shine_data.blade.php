<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="robots" content="noindex,nofollow" />
    <title>Candidate Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" />

    <style>
        a {
            text-decoration: none;
        }

        /* user profile ------------------------------------------------------------ */
        .user-profile-header {
            background: linear-gradient(90deg,
                    rgb(0 69 170) 0%,
                    rgba(87, 199, 133, 1) 50%,
                    rgba(83, 237, 186, 1) 100%);
            border-radius: 80px;
        }

        .user-profile-logo {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            /* overflow: hidden; */
            padding: 5px;
            border: 2px solid white;
            position: relative;
        }

        .user-profile-logo img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
        }

        .user-profile-name h3 {
            margin: 0;
            font-size: 1.3rem;
            font-weight: 500;
            color: white;
        }

        .user-profile-name p {
            margin: 0;
            font-size: 0.9rem;
            font-weight: 400;
            color: white;
        }

        .edit-btn {
            background: #ffffff;
            color: #000000 !important;
            font-size: 0.9rem;
            padding: 10px 30px;
            border: 1px solid #10101000;
            border-radius: 31px;
            font-weight: 600;
        }

        .edit-profile {
            position: absolute;
            z-index: 99999;
            top: -10%;
            right: -10%;
            background: #ffffff;
            width: 25px;
            height: 25px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 50%;
        }

        /* ── RESUME SECTION ── */
        .resume-section,
        .details-section,
        .company-section,
        .education-section,
        .skills-section,
        .location-section {
            display: flex;
            flex-direction: column;
            gap: 12px;
            padding: 20px;
            position: relative;
        }

        .profile-label {
            background: #1a1a1a;
            color: #fff;
            font-size: 13px;
            font-weight: 600;
            padding: 8px 30px;
            border-radius: 20px;
            font-family: "Inter", sans-serif;
            white-space: nowrap;
            width: max-content;
        }

        .resume-card {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #f8f9ff;
            border: 1px solid #e8eaf6;
            border-radius: 10px;
            padding: 10px 14px;
            flex: 1;
            min-width: 0;
        }

        .resume-icon {
            width: 38px;
            height: 44px;
            background: #4051b5;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .resume-icon span {
            color: #fff;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .resume-info {
            min-width: 0;
        }

        .resume-name {
            font-size: 13px;
            font-weight: 600;
            color: #1a1a2e;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            font-family: "Inter", sans-serif;
        }

        .resume-meta {
            font-size: 11px;
            color: #9ca3af;
            margin-top: 2px;
            font-family: "Inter", sans-serif;
        }

        .resume-edit-btn,
        .company-add-btn,
        .education-add-btn {
            /* width: 34px;
     height: 34px; */
            border-radius: 10px;
            border: 1.5px solid #e5e7eb;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: #6b7280;
            font-size: 13px;
            flex-shrink: 0;
            transition: all 0.2s;
            overflow: hidden;
        }

        .resume-edit-btn button,
        .company-add-btn button,
        .education-add-btn button {
            padding: 8px 20px;
            border: 1px solid #e8eaf6;
        }

        .resume-edit-btn:hover {
            border-color: #000000;
            color: #000000;
            background: #eff6ff;
        }

        .company-add-btn:hover {
            border-color: #000000;
            color: #000000;
            background: #eff6ff;
        }

        .details-row {
            width: 31%;
            margin: 10px 10px;
        }

        .details-label {
            padding: 0px 15px;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .details-value {
            border: none;
            border-bottom: 1px solid #000000;
            width: 100%;
            padding: 10px 15px;
            font-size: 0.9rem;
            outline: none;
        }

        .details-value:focus-visible {
            border: none;
            border-bottom: 1px solid #000000 !important;
        }

        /* ── COMPANY POPUP ── */
        .company-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.45);
            z-index: 999999;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
            opacity: 0;
            visibility: hidden;
            transition:
                opacity 0.25s ease,
                visibility 0.25s ease;
        }

        .company-overlay.show {
            opacity: 1;
            visibility: visible;
        }

        .company-popup {
            background: #fff;
            border-radius: 16px;
            width: 100%;
            max-width: 480px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.18);
            display: flex;
            flex-direction: column;
            transform: translateY(12px);
            transition: transform 0.25s ease;
            font-family: "Inter", sans-serif;
        }

        .company-overlay.show .company-popup {
            transform: translateY(0);
        }

        .company-popup-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 20px;
            border-bottom: 1px solid #d3d3d3;
        }

        .company-popup-header h4 {
            font-size: 16px;
            font-weight: 700;
            color: #111827;
            margin: 0;
        }

        .company-popup-close {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            border: 1px solid #e5e7eb;
            background: #f9fafb;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: #6b7280;
            font-size: 14px;
            transition: background 0.2s;
        }

        .company-popup-close:hover {
            background: #f3f4f6;
            color: #111;
        }

        .company-popup-body {
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 14px;
            max-height: 60vh;
            overflow-y: auto;
        }

        .company-popup-body::-webkit-scrollbar {
            width: 4px;
        }

        .company-popup-body::-webkit-scrollbar-thumb {
            background: #e5e7eb;
            border-radius: 4px;
        }

        .cp-field {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .cp-field label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #000000;
            /* text-transform: uppercase; */
            letter-spacing: 0.6px;
        }

        .cp-field input[type="text"],
        .cp-field input[type="month"] {
            padding: 9px 12px;
            border-bottom: 1px solid #000000 !important;
            /* border-radius: 9px; */
            font-size: 13.5px;
            color: #111827;
            font-family: "Inter", sans-serif;
            outline: none;
            transition: border-color 0.2s;
            background: #ffffff;
            border: none;
        }

        .cp-field input:focus {
            border-color: #1e56d0;
            background: #fff;
        }

        .cp-field input:disabled {
            background: #f3f4f6;
            color: #9ca3af;
            cursor: not-allowed;
        }

        .cp-checkbox-label {
            display: flex !important;
            flex-direction: row !important;
            align-items: center;
            gap: 8px;
            font-size: 13.5px !important;
            color: #374151 !important;
            text-transform: none !important;
            letter-spacing: 0 !important;
            cursor: pointer;
        }

        .cp-checkbox-label input[type="checkbox"] {
            width: 16px;
            height: 16px;
            accent-color: #1e56d0;
            cursor: pointer;
        }

        .cp-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .company-popup-footer {
            padding: 16px 20px;
            border-top: 1px solid #f3f4f6;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .cp-delete-btn {
            padding: 9px 18px;
            border: 1.5px solid #fee2e2;
            border-radius: 9px;
            background: #fff;
            color: white;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            font-family: "Inter", sans-serif;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: background 0.2s;
            margin-right: auto;
            background: black;
        }

        .cp-delete-btn:hover {
            background: #fef2f2;
        }

        .cp-save-btn {
            padding: 9px 24px;
            border: none;
            border-radius: 9px;
            background: #234b9b;
            color: #fff;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            font-family: "Inter", sans-serif;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: background 0.2s;
        }

        .cp-save-btn:hover {
            background: #193e86;
        }

        .company-card,
        .education-card {
            padding: 15px 20px;
            border: 1px solid gray;
            width: 48%;
            align-items: flex-start !important;
            border-radius: 10px;
        }

        .company-designation,
        .education-degree {
            font-size: 1rem;
            font-weight: 600;
        }

        .company-card p,
        .education-card p {
            margin: 0;
            font-size: 0.85rem;
        }

        /* ── SKILLS ── */
        .skills-chips {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 12px;
        }

        .skill-chip {
            background: #eff6ff;
            color: #0045a9;
            border: 1.5px solid #bfdbfe;
            border-radius: 20px;
            padding: 5px 14px;
            font-size: 13px;
            font-weight: 500;
            font-family: "Inter", sans-serif;
        }

        /* Popup skill chips with delete */
        .skills-popup-chips {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 8px;
            min-height: 40px;
        }

        .skill-popup-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #eff6ff;
            color: #1e56d0;
            border: 1.5px solid #bfdbfe;
            border-radius: 20px;
            padding: 5px 12px;
            font-size: 13px;
            font-weight: 500;
            font-family: "Inter", sans-serif;
        }

        .skill-popup-chip .skill-del {
            cursor: pointer;
            color: #93c5fd;
            font-size: 11px;
            line-height: 1;
            transition: color 0.2s;
        }

        .skill-popup-chip .skill-del:hover {
            color: #ef4444;
        }

        /* Add skill row */
        .skill-input-row {
            display: flex;
            gap: 8px;
        }

        .skill-input-row input {
            flex: 1;
            padding: 9px 12px;
            border: 1.5px solid #e5e7eb;
            /* border-radius: 9px; */
            font-size: 13.5px;
            font-family: "Inter", sans-serif;
            outline: none;
            transition: border-color 0.2s;
        }

        .skill-input-row input:focus {
            border-color: #1e56d0;
        }

        .skill-add-btn {
            padding: 9px 16px;
            background: #1e56d0;
            color: #fff;
            border: none;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            font-family: "Inter", sans-serif;
            display: flex;
            align-items: center;
            gap: 5px;
            white-space: nowrap;
            transition: background 0.2s;
        }

        .skill-add-btn:hover {
            background: #1a4ab8;
        }

        .skills-empty {
            font-size: 13px;
            color: #9ca3af;
            margin-top: 8px;
        }

        .setting-wrapper {
            position: relative;
        }

        .setting-dropdown {
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            width: 240px;
            background: #ffffff;
            border: 1px solid #eeeeee;
            border-radius: 10px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
            padding: 6px;
            z-index: 9999;
            display: none;
            animation: settingDropdownShow 0.2s ease;
        }

        /* Show dropdown */

        .setting-dropdown.show {
            display: block;
        }

        /* ── SETTING DROPDOWN ITEMS ── */
        .setting-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 7px;
            cursor: pointer;
            color: #374151;
            font-size: 14px;
            font-family: "Inter", sans-serif;
            transition: background 0.15s;
            text-decoration: none;
        }

        .setting-item:hover {
            background: #f3f4f6;
            color: #111827;
        }

        .setting-arrow {
            margin-left: auto;
            font-size: 11px;
            color: #9ca3af;
        }

        /* ── SETTING MODAL ── */
        .setting-modal {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.45);
            z-index: 9999999;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
            opacity: 0;
            visibility: hidden;
            transition:
                opacity 0.25s ease,
                visibility 0.25s ease;
        }

        .setting-modal.show {
            opacity: 1;
            visibility: visible;
        }

        .setting-modal-box {
            background: #fff;
            border-radius: 16px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.18);
            font-family: "Inter", sans-serif;
        }

        .setting-modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 20px;
            border-bottom: 1px solid #e5e7eb;
        }

        .setting-modal-header h4 {
            font-size: 16px;
            font-weight: 700;
            color: #111827;
            margin: 0;
        }

        .setting-modal-body {
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .setting-modal-footer {
            padding: 16px 20px;
            border-top: 1px solid #f3f4f6;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .sm-input-group {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .sm-input-group label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #374151;
        }

        .sm-input-wrap {
            position: relative;
        }

        .sm-input-wrap input {
            width: 100%;
            padding: 9px 40px 9px 12px;
            border: none;
            border-bottom: 1px solid #000;
            font-size: 13.5px;
            outline: none;
            font-family: "Inter", sans-serif;
            background: #fff;
        }

        .sm-eye {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #9ca3af;
            font-size: 14px;
        }

        .sm-cancel-btn {
            padding: 9px 18px;
            border: 1.5px solid #e5e7eb;
            border-radius: 9px;
            background: #fff;
            color: #374151;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            font-family: "Inter", sans-serif;
        }

        .sm-save-btn {
            padding: 9px 24px;
            border: none;
            border-radius: 9px;
            background: #234b9b;
            color: #fff;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            font-family: "Inter", sans-serif;
        }

        .sm-logout-text {
            font-size: 14px;
            color: #374151;
            line-height: 1.6;
        }

        .sm-logout-btn {
            padding: 9px 24px;
            border: none;
            border-radius: 9px;
            background: #dc2626;
            color: #fff;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            font-family: "Inter", sans-serif;
        }

        /* ── DETAILS SAVE BTN ── */
        .details-save-btn {
            padding: 7px 18px;
            background: #234b9b;
            color: #fff;
            border: none;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            font-family: "Inter", sans-serif;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        /* ── EMPTY NOTE ── */
        .empty-note {
            display: none;
            font-size: 13px;
            color: #9ca3af;
            padding: 8px 0;
            font-family: "Inter", sans-serif;
        }

        /* ── RESUME LOADER ── */
        .resume-loader {
            display: none;
            margin-top: 8px;
            font-size: 13px;
            color: #6b7280;
            font-family: "Inter", sans-serif;
            align-items: center;
            gap: 8px;
        }

        /* ── SUCCESS TOAST ── */
        .success-toast {
            position: fixed;
            bottom: 24px;
            right: 24px;
            background: #111827;
            color: #fff;
            padding: 12px 20px;
            border-radius: 10px;
            font-size: 13px;
            font-family: "Inter", sans-serif;
            font-weight: 500;
            z-index: 99999999;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
            transform: translateY(80px);
            opacity: 0;
            transition:
                transform 0.3s ease,
                opacity 0.3s ease;
            pointer-events: none;
        }

        .success-toast.show {
            transform: translateY(0);
            opacity: 1;
        }

        /* ── RESUME POPUP ── */
        .resume-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.45);
            z-index: 999999;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
            opacity: 0;
            visibility: hidden;
            transition:
                opacity 0.25s ease,
                visibility 0.25s ease;
        }

        .resume-overlay.show {
            opacity: 1;
            visibility: visible;
        }

        .resume-popup-box {
            background: #fff;
            border-radius: 16px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.18);
            font-family: "Inter", sans-serif;
            transform: translateY(12px);
            transition: transform 0.25s ease;
        }

        .resume-overlay.show .resume-popup-box {
            transform: translateY(0);
        }

        .resume-drop-zone {
            border: 2px dashed #bfdbfe;
            border-radius: 10px;
            padding: 30px 20px;
            text-align: center;
            cursor: pointer;
            transition: border-color 0.2s;
        }

        .resume-drop-zone:hover {
            border-color: #1e56d0;
        }

        .resume-drop-zone i {
            font-size: 2rem;
            color: #1e56d0;
            margin-bottom: 10px;
        }

        .resume-drop-zone p {
            margin: 0;
            font-size: 13px;
            color: #6b7280;
        }

        .resume-drop-zone span {
            color: #1e56d0;
            font-weight: 600;
        }

        .apply-btn {
            background: #101010;
            color: white !important;
            font-size: 0.9rem;
            padding: 4px 30px;
            border: 1px solid #101010;
            border-radius: 4px;
        }

        .apply-btn-div {
            border: 1px solid #101010;
            padding: 5px;
            border-radius: 30px;
        }

        /* Resume Popup Overlay */
        .resume-modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(12, 20, 35, 0.55);
            backdrop-filter: blur(3px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            z-index: 99999;
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transition: opacity 0.25s ease, visibility 0.25s ease;
        }

        .resume-modal-overlay.show {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
        }

        /* Popup Card */
        .resume-modal {
            width: 100%;
            max-width: 430px;
            background: #fff;
            border-radius: 16px;
            padding: 32px 28px 28px;
            position: relative;
            text-align: center;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
            transform: translateY(12px) scale(0.98);
            transition: transform 0.25s ease;
        }

        .resume-modal-overlay.show .resume-modal {
            transform: translateY(0) scale(1);
        }

        /* Close */
        .resume-modal-close {
            position: absolute;
            top: 12px;
            right: 15px;
            border: 0;
            background: transparent;
            color: #444;
            font-size: 27px;
            line-height: 1;
            cursor: pointer;
        }

        /* Icon */
        .resume-modal-icon {
            width: 62px;
            height: 62px;
            margin: 0 auto 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #edf3ff;
            color: #2454a6;
            font-size: 27px;
        }

        .warning-icon {
            background: #fff4dc;
            color: #c58a12;
        }

        /* Text */
        .resume-modal h3 {
            font-size: 21px;
            font-weight: 700;
            color: #172033;
            margin: 0 0 10px;
        }

        .resume-modal-description {
            color: #697386;
            font-size: 14px;
            line-height: 1.65;
            margin: 0 0 24px;
            overflow-wrap: anywhere;
        }

        .resume-modal-description strong {
            color: #263b61;
        }

        /* Buttons */
        .resume-modal-actions {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .resume-modal-actions button {
            width: 100%;
            min-height: 45px;
            padding: 12px 16px;
            border-radius: 7px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s ease, border-color 0.2s ease;
        }

        .resume-change-btn {
            background: #2454a6;
            color: #fff;
            border: 1px solid #2454a6;
        }

        .resume-change-btn:hover {
            background: #193f85;
            border-color: #193f85;
        }

        .resume-keep-btn {
            background: #fff;
            color: #344054;
            border: 1px solid #d5dae3;
        }

        .resume-keep-btn:hover {
            background: #f5f7fa;
        }

        .resume-modal-actions i {
            margin-right: 7px;
        }


        .logo {
            width: 200px;
        }

        .logo img {
            width: 100%;
            height: auto;
        }

        .logo2 {
            display: none;
            width: 70px;
        }

        .logo2 img {
            width: 100%;
            height: auto;
        }


        @media (max-width: 480px) {
            .resume-modal {
                max-width: 350px;
                padding: 28px 20px 22px;
            }

            .resume-modal h3 {
                font-size: 19px;
            }
        }

        /* ══════════════════════════════════════
        RESPONSIVE — add at bottom of <style>
        ══════════════════════════════════════ */

        /* Tablet (max 768px) */
        @media (max-width: 768px) {
            .user-profile-header {
                border-radius: 20px;
                align-items: flex-start !important;
                gap: 12px;
                padding: 16px !important;
                align-items: center !important;
            }

            .edit-btn {
                padding: 8px 20px;
                font-size: 0.85rem;
            }

            .details-row {
                width: 48%;
                margin: 8px 5px;
            }

            .company-card,
            .education-card {
                width: 100%;
                margin-bottom: 10px;
            }

            .company-cards,
            .education-cards {
                flex-direction: column !important;
            }

            .cp-row {
                grid-template-columns: 1fr;
            }

            .company-popup {
                max-width: 100%;
                border-radius: 14px;
            }

            .setting-text {
                display: none;
            }
        }

        /* Mobile (max 480px) */
        @media (max-width: 480px) {
            .user-profile-header {
                border-radius: 16px;
                padding: 14px !important;
                flex-direction: row;
                align-items: center !important;
            }

            .user-profile-logo {
                width: 55px;
                height: 55px;
            }

            .user-profile-name h3 {
                font-size: 1.1rem;
            }

            .user-profile-name p {
                font-size: 0.8rem;
            }

            .edit-btn {
                padding: 7px 16px;
                font-size: 0.8rem;
            }

            .details-row {
                width: 100%;
                margin: 6px 0;
            }

            .resume-section,
            .details-section,
            .company-section,
            .education-section,
            .skills-section,
            .location-section {
                padding: 14px 12px;
            }

            .profile-label {
                font-size: 12px;
                padding: 6px 20px;
            }

            .resume-edit-btn button,
            .company-add-btn button,
            .education-add-btn button {
                padding: 6px 14px;
                font-size: 12px;
            }

            .company-popup-body {
                max-height: 55vh;
            }

            .apply-btn {
                padding: 8px 50px !important;
                font-size: 0.85rem;
            }

            .setting-text {
                display: none;
            }

            .logo {
                display: none;
            }

            .logo2 {
                display: block;
            }
        }

        /* Small Mobile (max 360px) */
        @media (max-width: 360px) {
            .user-profile-name h3 {
                font-size: 1rem;
            }

            .details-row {
                width: 100%;
                margin: 5px 0;
            }

            .skill-chip {
                font-size: 12px;
                padding: 4px 10px;
            }

            .profile-label {
                font-size: 11px;
                padding: 5px 16px;
            }
        }
    </style>
</head>

<body>
    @php
        $val = function ($key) use ($prefill) {
            return old($key, $prefill[$key] ?? '');
        };
        $sel = function ($key, $option) use ($val) {
            return strtolower(trim((string) $val($key))) === strtolower($option) ? 'selected' : '';
        };
        $noticePeriod = trim(str_replace(' days', '', (string) $val('notice_period')));
        $selectedRange = old('experience_range', $experienceRange);
        $profileLocation = implode(', ', array_filter([$prefill['city'] ?? '', $prefill['state'] ?? '']));

        // Validation fail hone par reload ke baad bhi cards wapas aayein
        $pageExperience = $experienceList;
        $pageEducation = $educationList;
        $pageSkills = $skillsList;

        if (old('experience_details') !== null) {
            $decoded = json_decode(old('experience_details'), true);
            $pageExperience = is_array($decoded) ? $decoded : [];
        }
        if (old('education_details') !== null) {
            $decoded = json_decode(old('education_details'), true);
            $pageEducation = is_array($decoded) ? $decoded : [];
        }
        if (old('skills') !== null) {
            $pageSkills = array_values(array_filter(array_map('trim', explode(',', old('skills')))));
        }

        // Validation fail hone par reload ke baad bhi cards wapas aayein
        $pageExperience = $experienceList;
        $pageEducation = $educationList;
        $pageSkills = $skillsList;

        if (old('experience_details') !== null) {
            $decoded = json_decode(old('experience_details'), true);
            $pageExperience = is_array($decoded) ? $decoded : [];
        }
        if (old('education_details') !== null) {
            $decoded = json_decode(old('education_details'), true);
            $pageEducation = is_array($decoded) ? $decoded : [];
        }
        if (old('skills') !== null) {
            $pageSkills = array_values(array_filter(array_map('trim', explode(',', old('skills')))));
        }
    @endphp

    <div class="container mt-4 mb-5">
        @if (session('success'))
            <div class="alert alert-success"><i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('shine_data.save', $enc_id) }}" enctype="multipart/form-data"
            id="candForm">
            @csrf
            <input type="hidden" name="experience_details" id="experienceDetailsInput" />
            <input type="hidden" name="education_details" id="educationDetailsInput" />
            <input type="hidden" name="skills" id="skillsInput" />

            <div class="user-profile-header d-flex align-items-center justify-content-between px-4 py-3">
                <div class="user-profile-title d-flex align-items-center gap-3">
                    <div class="user-profile-logo">
                        <img src="{{ $prefill['image'] ?: 'https://static.vecteezy.com/system/resources/thumbnails/067/451/114/small/avatar-default-user-profile-icon-gender-neutral-silhouette-simple-flat-profile-picture-symbol-user-account-dp-sign-best-for-social-media-icons-web-and-app-design-illustration-vector.jpg' }}"
                            id="profileImg" alt="Profile photo" />

                        <input type="file" name="image" id="profileImage" accept="image/jpeg,image/png,image/webp"
                            style="display: none" onchange="changeProfileImage(event)" />

                        <div class="edit-profile" onclick="document.getElementById('profileImage').click()">
                            <i class="fa-solid fa-pencil" style="color: #000000; font-size: 0.8rem"></i>
                        </div>
                    </div>
                    <div class="user-profile-name">
                        <h3 id="profileName">{{ $val('name') }}</h3>
                        <p id="profileLocation">{{ $profileLocation }}</p>
                    </div>
                </div>
                <div class="logo">
                    <img src="{{ asset('assets/images/blue_logo.png') }}" alt="White Force Logo">
                </div>
                <div class="logo2">
                    <img src="{{ asset('assets/images/blue_logo2.png') }}" alt="White Force Logo">
                </div>
            </div>
            <!-- Resume Upload Section -->
            <div class="resume-section">
                <div class="d-flex align-items-center gap-3 justify-content-between">
                    <div class="profile-label">Resume</div>
                    <div class="resume-edit-btn">
                        <button type="button" onclick="openResumePopup()">
                            Edit Resume <i class="fa-solid fa-pen"></i>
                        </button>
                    </div>
                </div>
                <div>
                    <div class="resume-card" id="resumeCard">
                        <div class="resume-icon">
                            <span
                                id="resumeType">{{ $resume ? strtoupper(pathinfo($resume['name'], PATHINFO_EXTENSION)) : 'PDF' }}</span>
                        </div>
                        <div class="resume-info">
                            <div class="resume-name" id="resumeName">{{ $resume['name'] ?? 'No resume uploaded' }}</div>
                            <div class="resume-meta" id="resumeMeta">
                                {{ $resume['meta'] ?? 'Upload your resume to fill this form automatically' }}
                            </div>
                        </div>
                    </div>
                    <div class="resume-loader" id="resumeLoader">
                        <i class="fa-solid fa-spinner fa-spin"></i>
                        <span>Reading your resume, please wait...</span>
                    </div>
                    <input type="file" id="resumeInput" accept=".pdf,.doc,.docx" style="display: none"
                        onchange="changeResume(event)" />
                </div>
            </div>
            <!-- Basic Details Section -->
            <div class="details-section">
                <div class="d-flex align-items-center gap-3 justify-content-between">
                    <div class="profile-label">Basic Details</div>
                    <button type="button" class="details-save-btn" onclick="saveDetails()" style="display: none">
                        <i class="fa-solid fa-check"></i> Save
                    </button>
                </div>
                <div>
                    <div class="details-card d-flex flex-wrap justify-content-between">
                        <div class="details-row">
                            <div class="details-label">Full Name</div>
                            <input type="text" name="name" value="{{ $val('name') }}" class="details-value"
                                required />
                        </div>

                        <div class="details-row">
                            <div class="details-label">Email</div>
                            <input type="email" name="email" value="{{ $val('email') }}" class="details-value" />
                        </div>

                        <div class="details-row">
                            <div class="details-label">Phone</div>
                            <input type="tel" name="mobile" value="{{ $val('mobile') }}" class="details-value"
                                inputmode="numeric" maxlength="15" required />
                        </div>

                        <div class="details-row">
                            <div class="details-label">Notice Period</div>
                            <select class="details-value details-select" name="notice_period">
                                <option value="">Select</option>
                                <option value="0" {{ $noticePeriod === '0' ? 'selected' : '' }}>Immediate
                                </option>
                                <option value="7" {{ $noticePeriod === '7' ? 'selected' : '' }}>1 Week</option>
                                <option value="14" {{ $noticePeriod === '14' ? 'selected' : '' }}>2 Weeks</option>
                                <option value="30" {{ $noticePeriod === '30' ? 'selected' : '' }}>1 Month</option>
                                <option value="60" {{ $noticePeriod === '60' ? 'selected' : '' }}>2 Months
                                </option>
                                <option value="90" {{ $noticePeriod === '90' ? 'selected' : '' }}>3 Months
                                </option>
                            </select>
                        </div>

                        <div class="details-row">
                            <div class="details-label">Experience</div>
                            <select class="details-value details-select" name="experience_range">
                                <option value="">Select</option>
                                @foreach (['fresher' => 'Fresher', '0-1' => '0–1 year', '1-2' => '1–2 years', '2-3' => '2–3 years', '3-5' => '3–5 years', '5-8' => '5–8 years', '8-10' => '8–10 years', '10+' => '10+ years'] as $rangeValue => $rangeLabel)
                                    <option value="{{ $rangeValue }}"
                                        {{ $selectedRange === $rangeValue ? 'selected' : '' }}>{{ $rangeLabel }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="details-row">
                            <div class="details-label">Designation</div>
                            <input class="details-value details-input" type="text" name="current_title"
                                value="{{ $val('current_title') }}" placeholder="e.g. Software Engineer" />
                        </div>
                        <div class="details-row">
                            <div class="details-label">Current CTC</div>
                            <input class="details-value details-input" type="text" name="current_salary_in_lakh"
                                value="{{ $val('current_salary_in_lakh') }}" placeholder="e.g. 5 LPA" />
                        </div>
                    </div>
                </div>
            </div>
            <!-- Company Details Section -->
            <div class="company-section">
                <div class="d-flex align-items-center gap-3 justify-content-between">
                    <div class="profile-label">Company Details</div>
                    <div class="company-add-btn" onclick="addCompany()">
                        <button type="button">Add <i class="fa-solid fa-plus"></i></button>
                    </div>
                </div>
                <div class="company-cards d-flex align-items-center justify-content-between flex-wrap gap-2"></div>
                <p class="empty-note" id="companyEmpty">No company details added yet.</p>
            </div>
            <!-- Education Details Section -->
            <div class="education-section">
                <div class="d-flex align-items-center gap-3 justify-content-between">
                    <div class="profile-label">Education Details</div>
                    <div class="education-add-btn" onclick="addEducation()">
                        <button type="button">Add <i class="fa-solid fa-plus"></i></button>
                    </div>
                </div>
                <div class="education-cards d-flex align-items-center justify-content-between flex-wrap gap-2"></div>
                <p class="empty-note" id="educationEmpty">No education details added yet.</p>
            </div>
            <!-- personal Details Section -->
            <div class="details-section">
                <div class="d-flex align-items-center gap-3 justify-content-between">
                    <div class="profile-label">Personal Details</div>
                    <button type="button" class="details-save-btn" onclick="saveDetails()" style="display: none">
                        <i class="fa-solid fa-check"></i> Save
                    </button>
                </div>
                <div>
                    <div class="details-card d-flex flex-wrap">
                        <div class="details-row">
                            <div class="details-label">Gender</div>
                            <select class="details-value details-select" name="gender">
                                <option value="">Select</option>
                                <option value="male" {{ $sel('gender', 'male') }}>Male</option>
                                <option value="female" {{ $sel('gender', 'female') }}>Female</option>
                            </select>
                        </div>
                        <div class="details-row">
                            <div class="details-label">Marital Status</div>
                            <select class="details-value details-select" name="marital_status">
                                <option value="">Select</option>
                                <option value="married" {{ $sel('marital_status', 'married') }}>Married</option>
                                <option value="unmarried" {{ $sel('marital_status', 'unmarried') }}>Unmarried</option>
                                <option value="divorced" {{ $sel('marital_status', 'divorced') }}>Divorced</option>
                                <option value="widowed" {{ $sel('marital_status', 'widowed') }}>Widowed</option>
                            </select>
                        </div>
                        <div class="details-row">
                            <div class="details-label">Willing to Relocate</div>
                            <select class="details-value details-select" name="is_relocate">
                                <option value="">Select</option>
                                <option value="yes" {{ $sel('is_relocate', 'yes') }}>Yes</option>
                                <option value="no" {{ $sel('is_relocate', 'no') }}>No</option>
                            </select>
                        </div>
                        <div class="details-row">
                            <div class="details-label">Communication</div>
                            <select class="details-value details-select" name="communication">
                                <option value="">Select</option>
                                <option value="excellent" {{ $sel('communication', 'excellent') }}>Excellent</option>
                                <option value="good" {{ $sel('communication', 'good') }}>Good</option>
                                <option value="average" {{ $sel('communication', 'average') }}>Average</option>
                                <option value="poor" {{ $sel('communication', 'poor') }}>Poor</option>
                            </select>
                        </div>
                        <div class="details-row">
                            <div class="details-label">Date of Birth</div>
                            <input value="{{ $val('date_of_birth') }}" type="date"
                                class="details-value details-input" name="date_of_birth"
                                max="{{ date('Y-m-d') }}" />
                        </div>
                    </div>
                </div>
            </div>
            <!-- Skills Section -->
            <div class="skills-section">
                <div class="d-flex align-items-center gap-3 justify-content-between">
                    <div class="profile-label">Skills</div>
                    <div class="company-add-btn" onclick="openSkillsPopup()">
                        <button type="button">Edit <i class="fa-solid fa-pen"></i></button>
                    </div>
                </div>
                <!-- Selected skills chips -->
                <div class="skills-chips" id="skillsDisplay"></div>
            </div>
            <!-- location Section -->
            <div class="location-section">
                <div class="d-flex align-items-center gap-3 justify-content-between">
                    <div class="profile-label">Location Details</div>
                </div>
                <div>
                    <div class="details-card d-flex flex-wrap">
                        <div class="details-row">
                            <div class="details-label">Country</div>
                            <input class="details-value details-input" type="text" name="country"
                                value="{{ $val('country') }}" placeholder="india" />
                        </div>
                        <div class="details-row">
                            <div class="details-label">State</div>
                            <input class="details-value details-input" type="text" name="state"
                                value="{{ $val('state') }}" placeholder="MP , UP" />
                        </div>
                        <div class="details-row">
                            <div class="details-label">City</div>
                            <input class="details-value details-input" type="text" name="city"
                                value="{{ $val('city') }}" placeholder="Jabalpur" />
                        </div>
                        <div class="details-row">
                            <div class="details-label">Address</div>
                            <input class="details-value details-input" type="text" name="address"
                                value="{{ $val('address') }}" placeholder="Jabalpur, Madhya Pradesh, India" />
                        </div>
                        <div class="details-row">
                            <div class="details-label">Pin code</div>
                            <input class="details-value details-input" type="text" name="pin_code"
                                value="{{ $val('pin_code') }}" placeholder="483053" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="d-flex align-items-center justify-content-center mt-3 mb-5">
                <div class="apply-btn-div">
                    <button type="submit" id="saveChangesBtn" class="apply-btn"
                        style="padding: 8px 90px; border-radius: 30px">
                        Save Changes
                    </button>
                </div>
            </div>
        </form>
    </div>
    <!-- ══ ADD/EDIT COMPANY POPUP ══ -->
    <div class="company-overlay" id="companyOverlay" onclick="closeCompanyPopup(event)">
        <div class="company-popup" onclick="event.stopPropagation()">
            <div class="company-popup-header">
                <h4 id="companyPopupTitle">Add Company</h4>
                <div class="company-popup-close" onclick="closeCompanyPopupDirect()">
                    <i class="fa-solid fa-xmark"></i>
                </div>
            </div>

            <div class="company-popup-body">
                <div class="cp-field">
                    <label>Company Name</label>
                    <input type="text" id="cpCompanyName" placeholder="e.g. White Force" />
                </div>

                <div class="cp-field">
                    <label>Designation</label>
                    <input type="text" id="cpDesignation" placeholder="e.g. Frontend Developer" />
                </div>

                <div class="cp-row">
                    <div class="cp-field">
                        <label>Starting Date</label>
                        <input type="month" id="cpStartDate" />
                    </div>
                    <div class="cp-field">
                        <label>End Date</label>
                        <input type="month" id="cpEndDate" />
                    </div>
                </div>

                <div class="cp-field">
                    <label class="cp-checkbox-label">
                        <input type="checkbox" id="cpCurrentlyWorking" onchange="toggleEndDate()" />
                        Currently working here
                    </label>
                </div>

                <div class="cp-field">
                    <label>Location</label>
                    <input type="text" id="cpLocation" placeholder="e.g. Mumbai" />
                </div>

                <div class="cp-field">
                    <label>Annual Salary (LPA)</label>
                    <input type="text" id="cpSalary" placeholder="e.g. 5 LPA" />
                </div>
            </div>

            <div class="company-popup-footer">
                <button class="cp-delete-btn" id="cpDeleteBtn" onclick="deleteCompany()" style="display: none">
                    <i class="fa-solid fa-trash"></i> Delete
                </button>
                <button class="cp-save-btn" onclick="saveCompany()">
                    <i class="fa-solid fa-check"></i> Save
                </button>
            </div>
        </div>
    </div>

    <!-- ══ ADD/EDIT EDUCATION POPUP ══ -->
    <div class="company-overlay" id="educationOverlay" onclick="closeEducationPopupOutside(event)">
        <div class="company-popup" onclick="event.stopPropagation()">
            <div class="company-popup-header">
                <h4 id="educationPopupTitle">Add Education</h4>
                <div class="company-popup-close" onclick="closeEducationPopup()">
                    <i class="fa-solid fa-xmark"></i>
                </div>
            </div>

            <div class="company-popup-body">
                <div class="cp-field">
                    <label>Degree</label>
                    <input type="text" id="epDegree" placeholder="e.g. B.Tech, MBA" />
                </div>

                <div class="cp-field">
                    <label>University / Institute</label>
                    <input type="text" id="epUniversity" placeholder="e.g. RGPV" />
                </div>

                <div class="cp-row">
                    <div class="cp-field">
                        <label>Starting Date</label>
                        <input type="month" id="epStartDate" />
                    </div>
                    <div class="cp-field">
                        <label>End Date</label>
                        <input type="month" id="epEndDate" />
                    </div>
                </div>

                <div class="cp-field">
                    <label class="cp-checkbox-label">
                        <input type="checkbox" id="epCurrentlyStudying" onchange="toggleEducationEndDate()" />
                        Currently studying here
                    </label>
                </div>

                <div class="cp-field">
                    <label>Location</label>
                    <input type="text" id="epLocation" placeholder="e.g. Jabalpur" />
                </div>
            </div>

            <div class="company-popup-footer">
                <button class="cp-delete-btn" id="epDeleteBtn" onclick="deleteEducation()" style="display: none">
                    <i class="fa-solid fa-trash"></i> Delete
                </button>
                <button class="cp-save-btn" onclick="saveEducation()">
                    <i class="fa-solid fa-check"></i> Save
                </button>
            </div>
        </div>
    </div>

    <!-- ══ SKILLS POPUP ══ -->
    <div class="company-overlay" id="skillsOverlay" onclick="closeSkillsOutside(event)">
        <div class="company-popup" onclick="event.stopPropagation()">
            <div class="company-popup-header">
                <h4>Edit Skills</h4>
                <div class="company-popup-close" onclick="closeSkillsPopup()">
                    <i class="fa-solid fa-xmark"></i>
                </div>
            </div>
            <div class="company-popup-body">
                <!-- Add skill input -->
                <div class="cp-field">
                    <label>Add Skill</label>
                    <div class="skill-input-row">
                        <input type="text" id="skillInput" placeholder="e.g. React, Laravel, Python"
                            onkeydown="if (event.key === 'Enter') addSkill();" />
                        <button class="skill-add-btn" onclick="addSkill()">
                            <i class="fa-solid fa-plus"></i> Add
                        </button>
                    </div>
                </div>
                <!-- Skills in popup -->
                <div class="cp-field">
                    <label>Your Skills</label>
                    <div class="skills-popup-chips" id="skillsPopupList"></div>
                    <p class="skills-empty" id="skillsEmpty" style="display: none">
                        No skills added yet.
                    </p>
                </div>
            </div>
            <div class="company-popup-footer">
                <button class="cp-save-btn" onclick="saveSkills()">
                    <i class="fa-solid fa-check"></i> Save
                </button>
            </div>
        </div>
    </div>

    @if (!empty($showAccountMenu))
        <!-- ══ setting-modal ══ -->
        <div class="setting-modal" id="passwordModal">
            <div class="setting-modal-box">
                <div class="setting-modal-header">
                    <h3>Change Password</h3>
                    <button onclick="closeSettingModal('passwordModal')">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <div class="setting-modal-body">
                    <!-- Current Password -->
                    <div class="setting-input">
                        <label>Current Password</label>
                        <div class="password-input-wrapper">
                            <input type="password" id="currentPassword" placeholder="Enter current password" />
                            <i class="fa-solid fa-eye password-eye" onclick="togglePassword('currentPassword', this)">
                            </i>
                        </div>
                    </div>

                    <!-- New Password -->
                    <div class="setting-input">
                        <label>New Password</label>
                        <div class="password-input-wrapper">
                            <input type="password" id="newPassword" placeholder="Enter new password" />
                            <i class="fa-solid fa-eye password-eye" onclick="togglePassword('newPassword', this)">
                            </i>
                        </div>
                    </div>

                    <!-- Confirm Password -->
                    <div class="setting-input">
                        <label>Confirm Password</label>
                        <div class="password-input-wrapper">
                            <input type="password" id="confirmPassword" placeholder="Confirm new password" />
                            <i class="fa-solid fa-eye password-eye" onclick="togglePassword('confirmPassword', this)">
                            </i>
                        </div>
                    </div>
                </div>
                <div class="setting-modal-footer">
                    <button class="setting-cancel-btn" onclick="closeSettingModal('passwordModal')">
                        Cancel
                    </button>
                    <button class="setting-save-btn"
                        onclick="
              (closeSettingModal('passwordModal'),
                showSuccessToast('Password saved successfully'))
            ">
                        Save Password
                    </button>
                </div>
            </div>
        </div>

        <div class="setting-modal" id="logoutModal">
            <div class="setting-modal-box logout-box">
                <div class="setting-modal-header">
                    <h3>Logout</h3>
                    <button onclick="closeSettingModal('logoutModal')">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
                <div class="setting-modal-body">
                    <div class="logout-icon">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i>
                    </div>
                    <p class="logout-text">Are you sure you want to logout?</p>
                </div>
                <div class="setting-modal-footer">
                    <button class="setting-cancel-btn" onclick="closeSettingModal('logoutModal')">
                        Cancel
                    </button>
                    <button class="logout-confirm-btn" onclick="closeSettingModal('logoutModal')">
                        Logout
                    </button>
                </div>
            </div>
        </div>
    @endif

    <div class="success-toast" id="successToast">
        <i class="fa-solid fa-circle-check"></i>
        <span id="successToastMessage">Saved successfully</span>
    </div>

    <!-- Edit Resume Confirmation Popup -->
    <div class="resume-modal-overlay" id="resumeModal">
        <div class="resume-modal" role="dialog" aria-modal="true" aria-labelledby="resumeModalTitle">
            <button type="button" class="resume-modal-close" onclick="closeResumePopup()" aria-label="Close">
                &times;
            </button>

            <h3 id="resumeModalTitle">Manage Your Resume</h3>

            <p class="resume-modal-description">
                Would you like to replace your current resume? Your existing resume
                will remain unchanged unless you confirm a replacement.
            </p>

            <div class="resume-modal-actions">
                <button type="button" class="resume-change-btn" onclick="chooseNewResume()">
                    <i class="fa-solid fa-upload"></i>
                    Change Resume
                </button>

                <button type="button" class="resume-keep-btn" onclick="closeResumePopup()">
                    <i class="fa-solid fa-shield-halved"></i>
                    Keep Current Resume
                </button>
            </div>
        </div>
    </div>

    <!-- Confirm Resume Replacement -->
    <div class="resume-modal-overlay" id="resumeConfirmModal">
        <div class="resume-modal resume-confirm-modal" role="dialog" aria-modal="true"
            aria-labelledby="resumeConfirmTitle">
            <button type="button" class="resume-modal-close" onclick="cancelResumeReplacement()"
                aria-label="Close">
                &times;
            </button>

            <div class="resume-modal-icon warning-icon">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>

            <h3 id="resumeConfirmTitle">Replace Your Resume?</h3>

            <p class="resume-modal-description">
                Are you sure you want to replace your current resume with
                <strong id="pendingResumeName"></strong>? This action will update the
                resume displayed on your profile.
            </p>

            <div class="resume-modal-actions">
                <button type="button" class="resume-keep-btn" onclick="cancelResumeReplacement()">
                    Cancel
                </button>

                <button type="button" class="resume-change-btn" onclick="confirmResumeReplacement()">
                    Yes, Replace
                </button>
            </div>
        </div>
    </div>

    <script>
        let pendingResumeFile = null;
        let resumeUploading = false;

        // Server se aaya page data
        const PAGE_DATA = {
            parseUrl: @json(route('shine_data.parse', $enc_id)),
            hasResume: @json(!empty($resume)),
            experience: @json($pageExperience),
            education: @json($pageEducation),
            skills: @json($pageSkills),

        };

        function openResumePopup() {
            // Pehli baar resume daal rahe hain to seedha file picker
            if (!PAGE_DATA.hasResume) {
                document.getElementById("resumeInput").click();
                return;
            }
            document.getElementById("resumeModal").classList.add("show");
        }

        function closeResumePopup() {
            document.getElementById("resumeModal").classList.remove("show");
        }

        function chooseNewResume() {
            closeResumePopup();

            // Open the file picker only after the user chooses Change Resume.
            document.getElementById("resumeInput").click();
        }

        function changeResume(event) {
            const file = event.target.files[0];

            if (!file) return;

            // Validate file type.
            const allowedExtensions = /\.(pdf|doc|docx)$/i;

            if (!allowedExtensions.test(file.name)) {
                alert("Please select a PDF, DOC, or DOCX file.");
                event.target.value = "";
                return;
            }

            // Optional: enforce a 5 MB upload limit.
            if (file.size > 5 * 1024 * 1024) {
                alert("Resume size must not exceed 5 MB.");
                event.target.value = "";
                return;
            }

            // First resume: no replacement to confirm.
            if (!PAGE_DATA.hasResume) {
                uploadResume(file);
                return;
            }

            // Do not replace the current resume yet.
            pendingResumeFile = file;

            document.getElementById("pendingResumeName").textContent = file.name;
            document.getElementById("resumeConfirmModal").classList.add("show");
        }

        function cancelResumeReplacement() {
            pendingResumeFile = null;

            // Reset the file input so the same file can be selected again.
            document.getElementById("resumeInput").value = "";

            document.getElementById("resumeConfirmModal").classList.remove("show");
        }

        function confirmResumeReplacement() {
            if (!pendingResumeFile) return;

            const file = pendingResumeFile;

            pendingResumeFile = null;
            document.getElementById("resumeConfirmModal").classList.remove("show");

            uploadResume(file);
        }

        // Close a popup by clicking its background.
        document
            .getElementById("resumeModal")
            .addEventListener("click", function(event) {
                if (event.target === this) closeResumePopup();
            });

        document
            .getElementById("resumeConfirmModal")
            .addEventListener("click", function(event) {
                if (event.target === this) cancelResumeReplacement();
            });

        // Close with Escape.
        document.addEventListener("keydown", function(event) {
            if (event.key === "Escape") {
                if (
                    document
                    .getElementById("resumeConfirmModal")
                    .classList.contains("show")
                ) {
                    cancelResumeReplacement();
                } else {
                    closeResumePopup();
                }
            }
        });
    </script>

    <script>
        function changeProfileImage(e) {
            const file = e.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = (ev) => {
                document.getElementById("profileImg").src = ev.target.result;
            };
            reader.readAsDataURL(file);
        }

        let editingCompanyId = null;
        let companyIdCounter = 0;

        // ===============================
        // ADD COMPANY
        // ===============================
        function addCompany() {
            editingCompanyId = null;

            document.getElementById("companyPopupTitle").textContent =
                "Add Company";
            document.getElementById("cpDeleteBtn").style.display = "none";

            // Clear fields
            document.getElementById("cpCompanyName").value = "";
            document.getElementById("cpDesignation").value = "";
            document.getElementById("cpStartDate").value = "";
            document.getElementById("cpEndDate").value = "";
            document.getElementById("cpLocation").value = "";
            document.getElementById("cpSalary").value = "";

            document.getElementById("cpCurrentlyWorking").checked = false;
            document.getElementById("cpEndDate").disabled = false;

            // Open popup
            document.getElementById("companyOverlay").classList.add("show");
            document.body.style.overflow = "hidden";
        }

        // ===============================
        // EDIT COMPANY
        // ===============================
        function editCompany(btn) {
            const card = btn.closest(".company-card");

            editingCompanyId = card.dataset.id;

            document.getElementById("companyPopupTitle").textContent =
                "Edit Company";
            document.getElementById("cpDeleteBtn").style.display = "flex";

            // Fill popup with card data
            document.getElementById("cpCompanyName").value =
                card.dataset.company || "";

            document.getElementById("cpDesignation").value =
                card.dataset.designation || "";

            document.getElementById("cpStartDate").value = card.dataset.start || "";

            document.getElementById("cpEndDate").value = card.dataset.end || "";

            document.getElementById("cpLocation").value =
                card.dataset.location || "";

            document.getElementById("cpSalary").value = card.dataset.salary || "";

            const current = card.dataset.current === "true";

            document.getElementById("cpCurrentlyWorking").checked = current;

            document.getElementById("cpEndDate").disabled = current;

            // Open popup
            document.getElementById("companyOverlay").classList.add("show");
            document.body.style.overflow = "hidden";
        }

        // ===============================
        // CURRENTLY WORKING
        // ===============================
        function toggleEndDate() {
            const checked = document.getElementById("cpCurrentlyWorking").checked;

            const endDate = document.getElementById("cpEndDate");

            endDate.disabled = checked;

            if (checked) {
                endDate.value = "";
            }
        }

        // ===============================
        // SAVE COMPANY
        // ===============================
        function saveCompany() {
            const companyName = document
                .getElementById("cpCompanyName")
                .value.trim();

            const designation = document
                .getElementById("cpDesignation")
                .value.trim();

            const startDate = document.getElementById("cpStartDate").value;

            const endDate = document.getElementById("cpEndDate").value;

            const currentlyWorking =
                document.getElementById("cpCurrentlyWorking").checked;

            const location = document.getElementById("cpLocation").value.trim();

            const salary = document.getElementById("cpSalary").value.trim();

            // ===============================
            // VALIDATION
            // ===============================
            if (!companyName || !designation || !startDate) {
                alert("Please fill the required fields.");
                return;
            }

            // ===============================
            // EDIT EXISTING CARD
            // ===============================
            if (editingCompanyId) {
                const card = document.querySelector(
                    `.company-card[data-id="${editingCompanyId}"]`,
                );

                if (card) {
                    updateCompanyCard(
                        card,
                        companyName,
                        designation,
                        startDate,
                        endDate,
                        currentlyWorking,
                        location,
                        salary,
                    );
                }
            }

            // ===============================
            // ADD NEW CARD
            // ===============================
            else {
                companyIdCounter++;

                const newId = companyIdCounter;

                const card = createCompanyCard(
                    newId,
                    companyName,
                    designation,
                    startDate,
                    endDate,
                    currentlyWorking,
                    location,
                    salary,
                );

                document.querySelector(".company-cards").appendChild(card);
            }

            toggleEmptyNotes();
            showSuccessToast("Company details saved successfully");
            // Close popup
            closeCompanyPopupDirect();
        }

        // ===============================
        // CREATE NEW CARD
        // ===============================
        function createCompanyCard(
            id,
            companyName,
            designation,
            startDate,
            endDate,
            currentlyWorking,
            location,
            salary,
        ) {
            const card = document.createElement("div");

            card.className =
                "company-card d-flex align-items-center justify-content-between";

            card.dataset.id = id;
            card.dataset.company = companyName;
            card.dataset.designation = designation;
            card.dataset.start = startDate;
            card.dataset.end = currentlyWorking ? "" : endDate;
            card.dataset.current = currentlyWorking;
            card.dataset.location = location;
            card.dataset.salary = salary;

            const dateText = companyDateText(startDate, endDate, currentlyWorking);

            card.innerHTML = `
        <div>

            <h3 class="company-designation">
                ${escapeHTML(designation)}
            </h3>

            <p>
                Company Name :
                <span class="company-name">
                    ${escapeHTML(companyName)}
                </span>
            </p>

            <p class="company-date">
                ${dateText}
            </p>

        </div>

        <div class="resume-edit-btn">
            <button type="button" onclick="editCompany(this)">
                Edit <i class="fa-solid fa-pen"></i>
            </button>
        </div>
    `;
            return card;
        }

        // ===============================
        // UPDATE EXISTING CARD
        // ===============================
        function updateCompanyCard(
            card,
            companyName,
            designation,
            startDate,
            endDate,
            currentlyWorking,
            location,
            salary,
        ) {
            // Update data
            card.dataset.company = companyName;
            card.dataset.designation = designation;
            card.dataset.start = startDate;
            card.dataset.end = currentlyWorking ? "" : endDate;
            card.dataset.current = currentlyWorking;
            card.dataset.location = location;
            card.dataset.salary = salary;

            // Update visible content
            card.querySelector(".company-designation").textContent = designation;

            card.querySelector(".company-name").textContent = companyName;

            card.querySelector(".company-date").textContent = companyDateText(
                startDate,
                endDate,
                currentlyWorking,
            );
        }

        // ===============================
        // FORMAT DATE
        // ===============================
        function companyDateText(startDate, endDate, currentlyWorking) {
            const startText = formatCompanyDate(startDate);
            const endText = currentlyWorking ?
                "Present" :
                formatCompanyDate(endDate);

            return [startText, endText].filter(Boolean).join(" - ");
        }

        function formatCompanyDate(dateValue) {
            if (!dateValue) {
                return "";
            }

            const date = new Date(dateValue + "-01");

            return date.toLocaleDateString("en-US", {
                month: "short",
                year: "numeric",
            });
        }

        // ===============================
        // DELETE COMPANY
        // ===============================
        function deleteCompany() {
            if (!editingCompanyId) {
                return;
            }

            const card = document.querySelector(
                `.company-card[data-id="${editingCompanyId}"]`,
            );

            if (card) {
                card.remove();
            }
            toggleEmptyNotes();
            showSuccessToast("Company details deleted successfully");
            closeCompanyPopupDirect();
        }

        // ===============================
        // CLOSE POPUP
        // ===============================
        function closeCompanyPopupDirect() {
            document.getElementById("companyOverlay").classList.remove("show");

            document.body.style.overflow = "";
        }

        function closeCompanyPopup(e) {
            if (e.target === document.getElementById("companyOverlay")) {
                closeCompanyPopupDirect();
            }
        }

        // ===============================
        // HTML SECURITY
        // ===============================
        function escapeHTML(value) {
            const div = document.createElement("div");

            div.textContent = value;

            return div.innerHTML;
        }

        // ==========================================
        // EDUCATION
        // ==========================================
        let editingEducationId = null;
        let educationIdCounter = 0;

        // ==========================================
        // ADD EDUCATION
        // ==========================================

        function addEducation() {
            editingEducationId = null;

            document.getElementById("educationPopupTitle").textContent =
                "Add Education";

            document.getElementById("epDeleteBtn").style.display = "none";

            // Clear all fields
            document.getElementById("epDegree").value = "";
            document.getElementById("epUniversity").value = "";
            document.getElementById("epStartDate").value = "";
            document.getElementById("epEndDate").value = "";
            document.getElementById("epLocation").value = "";

            document.getElementById("epCurrentlyStudying").checked = false;

            document.getElementById("epEndDate").disabled = false;

            // Open popup
            document.getElementById("educationOverlay").classList.add("show");

            document.body.style.overflow = "hidden";
        }

        // ==========================================
        // EDIT EDUCATION
        // ==========================================
        function editEducation(btn) {
            const card = btn.closest(".education-card");

            if (!card) {
                return;
            }

            // Get card ID
            editingEducationId = card.dataset.id;

            // Change popup title
            document.getElementById("educationPopupTitle").textContent =
                "Edit Education";

            // Show delete button
            document.getElementById("epDeleteBtn").style.display = "flex";

            // Fill popup fields
            document.getElementById("epDegree").value = card.dataset.degree || "";

            document.getElementById("epUniversity").value =
                card.dataset.university || "";

            document.getElementById("epStartDate").value = card.dataset.start || "";

            document.getElementById("epEndDate").value = card.dataset.end || "";

            document.getElementById("epLocation").value =
                card.dataset.location || "";

            // Currently studying
            const currentlyStudying = card.dataset.current === "true";

            document.getElementById("epCurrentlyStudying").checked =
                currentlyStudying;

            // Disable end date if currently studying
            document.getElementById("epEndDate").disabled = currentlyStudying;

            // Open popup
            document.getElementById("educationOverlay").classList.add("show");

            document.body.style.overflow = "hidden";
        }

        // ==========================================
        // CURRENTLY STUDYING TOGGLE
        // ==========================================

        function toggleEducationEndDate() {
            const checkbox = document.getElementById("epCurrentlyStudying");

            const endDate = document.getElementById("epEndDate");

            if (checkbox.checked) {
                endDate.disabled = true;
                endDate.value = "";
            } else {
                endDate.disabled = false;
            }
        }

        // ==========================================
        // SAVE EDUCATION
        // ==========================================
        function saveEducation() {
            const degree = document.getElementById("epDegree").value.trim();

            const university = document.getElementById("epUniversity").value.trim();

            const startDate = document.getElementById("epStartDate").value;

            const endDate = document.getElementById("epEndDate").value;

            const location = document.getElementById("epLocation").value.trim();

            const currentlyStudying = document.getElementById(
                "epCurrentlyStudying",
            ).checked;

            // ======================================
            // VALIDATION
            // ======================================

            if (!degree) {
                alert("Please enter your degree.");

                return;
            }

            if (!university) {
                alert("Please enter your university.");

                return;
            }

            if (!startDate) {
                alert("Please select your start date.");

                return;
            }

            // ======================================
            // EDIT EXISTING EDUCATION
            // ======================================

            if (editingEducationId) {
                const card = document.querySelector(
                    `.education-card[data-id="${editingEducationId}"]`,
                );

                if (card) {
                    updateEducationCard(
                        card,
                        degree,
                        university,
                        startDate,
                        endDate,
                        currentlyStudying,
                        location,
                    );
                }
            }

            // ======================================
            // ADD NEW EDUCATION
            // ======================================
            else {
                // Generate new ID
                educationIdCounter++;

                const newId = educationIdCounter;

                // Create card
                const newCard = createEducationCard(
                    newId,
                    degree,
                    university,
                    startDate,
                    endDate,
                    currentlyStudying,
                    location,
                );

                // Find card container
                const container = document.querySelector(".education-cards");

                if (container) {
                    container.appendChild(newCard);
                } else {
                    console.error("Education container (.education-cards) not found.");

                    return;
                }
            }

            toggleEmptyNotes();
            showSuccessToast("Education details saved successfully");
            // Close popup
            closeEducationPopup();
        }

        // ==========================================
        // CREATE EDUCATION CARD
        // ==========================================

        function createEducationCard(
            id,
            degree,
            university,
            startDate,
            endDate,
            currentlyStudying,
            location,
            year = "",
        ) {
            const card = document.createElement("div");

            // Card classes
            card.className =
                "education-card d-flex align-items-center justify-content-between";

            // ======================================
            // DATA ATTRIBUTES
            // ======================================

            card.dataset.id = id;

            card.dataset.degree = degree;

            card.dataset.university = university;

            card.dataset.start = startDate;

            card.dataset.end = currentlyStudying ? "" : endDate;

            card.dataset.current = currentlyStudying ? "true" : "false";

            card.dataset.location = location;

            card.dataset.year = year;

            // ======================================
            // FORMAT DATE
            // ======================================

            const startText = formatEducationDate(startDate);

            let endText = "";

            if (currentlyStudying) {
                endText = "Present";
            } else {
                endText = formatEducationDate(endDate) || year;
            }

            // ======================================
            // CARD HTML
            // ======================================

            card.innerHTML = `

        <div>

            <h3 class="education-degree">
                ${escapeHTML(degree)}
            </h3>

            <p>
                University :
                <span class="education-university">
                    ${escapeHTML(university)}
                </span>
            </p>

            <p class="education-date">
                ${[startText, endText].filter(Boolean).join(" - ")}
            </p>

        </div>


        <div class="resume-edit-btn">

            <button type="button"
                    onclick="editEducation(this)">

                Edit
                <i class="fa-solid fa-pen"></i>

            </button>

        </div>

    `;
            return card;
        }

        // ==========================================
        // UPDATE EXISTING EDUCATION CARD
        // ==========================================
        function updateEducationCard(
            card,
            degree,
            university,
            startDate,
            endDate,
            currentlyStudying,
            location,
        ) {
            // ======================================
            // UPDATE DATA ATTRIBUTES
            // ======================================

            card.dataset.degree = degree;

            card.dataset.university = university;

            card.dataset.start = startDate;

            card.dataset.end = currentlyStudying ? "" : endDate;

            card.dataset.current = currentlyStudying ? "true" : "false";

            card.dataset.location = location;

            card.dataset.year = "";

            // ======================================
            // UPDATE VISIBLE CONTENT
            // ======================================

            const degreeElement = card.querySelector(".education-degree");

            const universityElement = card.querySelector(".education-university");

            const dateElement = card.querySelector(".education-date");

            if (degreeElement) {
                degreeElement.textContent = degree;
            }

            if (universityElement) {
                universityElement.textContent = university;
            }

            // ======================================
            // UPDATE DATE
            // ======================================

            const startText = formatEducationDate(startDate);

            let endText = "";

            if (currentlyStudying) {
                endText = "Present";
            } else {
                endText = formatEducationDate(endDate);
            }

            if (dateElement) {
                dateElement.textContent = [startText, endText]
                    .filter(Boolean)
                    .join(" - ");
            }
        }

        // ==========================================
        // DELETE EDUCATION
        // ==========================================

        function deleteEducation() {
            if (!editingEducationId) {
                return;
            }

            const card = document.querySelector(
                `.education-card[data-id="${editingEducationId}"]`,
            );

            if (card) {
                card.remove();
            }

            editingEducationId = null;

            toggleEmptyNotes();
            showSuccessToast("Education deleted successfully");
            // Close popup
            closeEducationPopup();
        }

        // ==========================================
        // FORMAT EDUCATION DATE
        // ==========================================
        function formatEducationDate(dateValue) {
            if (!dateValue) {
                return "";
            }

            const date = new Date(dateValue + "-01");

            if (isNaN(date.getTime())) {
                return dateValue;
            }

            return date.toLocaleDateString("en-US", {
                month: "short",
                year: "numeric",
            });
        }

        // ==========================================
        // CLOSE EDUCATION POPUP
        // ==========================================

        function closeEducationPopup() {
            const overlay = document.getElementById("educationOverlay");

            if (overlay) {
                overlay.classList.remove("show");
            }

            document.body.style.overflow = "";

            editingEducationId = null;
        }

        // ==========================================
        // CLOSE WHEN CLICKING OUTSIDE POPUP
        // ==========================================
        function closeEducationPopupOutside(e) {
            const overlay = document.getElementById("educationOverlay");

            if (overlay && e.target === overlay) {
                closeEducationPopup();
            }
        }

        // Current skills list
        let skillsList = [...PAGE_DATA.skills];

        function openSkillsPopup() {
            // Render popup chips from current list
            renderPopupSkills();
            document.getElementById("skillInput").value = "";
            document.getElementById("skillsOverlay").classList.add("show");
            document.body.style.overflow = "hidden";
        }

        function closeSkillsPopup() {
            document.getElementById("skillsOverlay").classList.remove("show");
            document.body.style.overflow = "";

            // Bina Save kiye band karne par unsaved changes hata do
            skillsList = getDisplayedSkills();
        }

        function closeSkillsOutside(e) {
            if (e.target === document.getElementById("skillsOverlay")) {
                closeSkillsPopup();
            }
        }

        function renderPopupSkills() {
            const container = document.getElementById("skillsPopupList");
            const empty = document.getElementById("skillsEmpty");
            container.innerHTML = "";

            if (skillsList.length === 0) {
                empty.style.display = "block";
                return;
            }

            empty.style.display = "none";

            skillsList.forEach((skill, index) => {
                const chip = document.createElement("div");
                chip.className = "skill-popup-chip";
                chip.innerHTML = `
            <span>${escapeHTML(skill)}</span>
            <span class="skill-del" onclick="removeSkill(${index})">✕</span>
        `;
                container.appendChild(chip);
            });
        }

        function addSkill() {
            const input = document.getElementById("skillInput");
            const val = input.value.trim();

            if (!val) return;

            // Duplicate check
            if (
                skillsList.map((s) => s.toLowerCase()).includes(val.toLowerCase())
            ) {
                input.style.borderColor = "#ef4444";
                setTimeout(() => (input.style.borderColor = ""), 1000);
                return;
            }

            skillsList.push(val);
            input.value = "";
            renderPopupSkills();
        }

        function removeSkill(index) {
            skillsList.splice(index, 1);
            showSuccessToast("Skills deleted successfully");
            renderPopupSkills();
        }

        function renderDisplayedSkills() {
            const display = document.getElementById("skillsDisplay");
            display.innerHTML = "";

            if (skillsList.length === 0) {
                display.innerHTML =
                    '<span style="color:#9ca3af;font-size:13px;">No skills added</span>';
            } else {
                skillsList.forEach((skill) => {
                    const chip = document.createElement("span");
                    chip.className = "skill-chip";
                    chip.textContent = skill;
                    display.appendChild(chip);
                });
            }
        }

        function getDisplayedSkills() {
            return Array.from(document.querySelectorAll("#skillsDisplay .skill-chip")).map(
                (chip) => chip.textContent,
            );
        }

        function saveSkills() {
            renderDisplayedSkills();
            showSuccessToast("Skills saved successfully");
            closeSkillsPopup();
        }

        // ==========================================
        // OPEN / CLOSE SETTING DROPDOWN
        // ==========================================
        function OpenSettingPopup() {
            const dropdown = document.getElementById("settingDropdown");
            dropdown.classList.toggle("show");
        }

        // ==========================================
        // OPEN INDIVIDUAL SETTING POPUP
        // ==========================================
        function openSettingModal(modalId) {
            // Close dropdown
            const dropdown = document.getElementById("settingDropdown");
            dropdown.classList.remove("show");

            // Open selected modal
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.classList.add("show");
                document.body.style.overflow = "hidden";
            }
        }

        // ==========================================
        // CLOSE INDIVIDUAL SETTING POPUP
        // ==========================================
        function closeSettingModal(modalId) {
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.classList.remove("show");
            }
            document.body.style.overflow = "";
        }

        // ==========================================
        // CLICK OUTSIDE DROPDOWN
        // ==========================================
        document.addEventListener("click", function(event) {
            const wrapper = document.querySelector(".setting-wrapper");
            const dropdown = document.getElementById("settingDropdown");
            if (wrapper && dropdown && !wrapper.contains(event.target)) {
                dropdown.classList.remove("show");
            }
        });

        // ==========================================
        // CLICK OUTSIDE MODAL
        // ==========================================
        document.addEventListener("click", function(event) {
            if (event.target.classList.contains("setting-modal")) {
                event.target.classList.remove("show");
                document.body.style.overflow = "";
            }
        });

        function togglePassword(inputId, icon) {
            const input = document.getElementById(inputId);

            if (!input) return;

            if (input.type === "password") {
                input.type = "text";

                icon.classList.remove("fa-eye");
                icon.classList.add("fa-eye-slash");
            } else {
                input.type = "password";

                icon.classList.remove("fa-eye-slash");
                icon.classList.add("fa-eye");
            }
        }

        let toastTimer;

        function showSuccessToast(message = "Saved successfully") {
            const toast = document.getElementById("successToast");
            const messageElement = document.getElementById("successToastMessage");

            messageElement.textContent = message;

            toast.classList.add("show");

            clearTimeout(toastTimer);

            toastTimer = setTimeout(function() {
                toast.classList.remove("show");
            }, 4000);
        }

        // ==========================================
        // CARDS FROM SERVER / RESUME DATA
        // ==========================================
        function renderCompanies(list) {
            const container = document.querySelector(".company-cards");
            container.innerHTML = "";
            companyIdCounter = 0;

            list.forEach((row) => {
                companyIdCounter++;
                container.appendChild(
                    createCompanyCard(
                        companyIdCounter,
                        row.company_name || "",
                        row.designation || "",
                        row.start_date || "",
                        row.end_date || "",
                        Boolean(row.is_current_company),
                        row.location || "",
                        row.current_salary || "",
                    ),
                );
            });

            toggleEmptyNotes();
        }

        function renderEducations(list) {
            const container = document.querySelector(".education-cards");
            container.innerHTML = "";
            educationIdCounter = 0;

            list.forEach((row) => {
                educationIdCounter++;
                container.appendChild(
                    createEducationCard(
                        educationIdCounter,
                        row.education_name || "",
                        row.university || "",
                        row.start_date || "",
                        row.end_date || "",
                        Boolean(row.is_current),
                        row.location || "",
                        row.education_year || "",
                    ),
                );
            });

            toggleEmptyNotes();
        }

        function toggleEmptyNotes() {
            document.getElementById("companyEmpty").style.display =
                document.querySelector(".company-card") ? "none" : "block";
            document.getElementById("educationEmpty").style.display =
                document.querySelector(".education-card") ? "none" : "block";
        }

        // ==========================================
        // RESUME UPLOAD -> PARSE -> AUTOFILL
        // ==========================================
        async function uploadResume(file) {
            const loader = document.getElementById("resumeLoader");
            const saveBtn = document.getElementById("saveChangesBtn");
            const formData = new FormData();

            formData.append("resume", file);
            formData.append("_token", document.querySelector('#candForm input[name="_token"]').value);

            resumeUploading = true;
            loader.style.display = "flex";
            saveBtn.disabled = true;

            try {
                const response = await fetch(PAGE_DATA.parseUrl, {
                    method: "POST",
                    headers: {
                        Accept: "application/json"
                    },
                    body: formData,
                });

                const result = await response.json().catch(() => null);

                if (!response.ok || !result || !result.status) {
                    throw new Error(resumeErrorMessage(response.status, result));
                }

                updateResumeCard(result.resume);
                PAGE_DATA.hasResume = true;

                if (!result.parsed) {
                    showSuccessToast(result.message);
                    return;
                }

                fillFormFromResume(result.data);

                showSuccessToast(
                    result.data._needs_review ?
                    "Resume uploaded. Please review the details below carefully." :
                    "Resume uploaded and details filled successfully",
                );
            } catch (error) {
                alert(error.message || "Resume could not be uploaded. Please try again.");
            } finally {
                resumeUploading = false;
                loader.style.display = "none";
                saveBtn.disabled = false;
                document.getElementById("resumeInput").value = "";
            }
        }

        function resumeErrorMessage(status, result) {
            if (status === 429) {
                return "Too many attempts. Please wait a minute and try again.";
            }
            if (status === 419) {
                return "This page has expired. Please refresh and try again.";
            }
            if (status === 422 && result && result.errors && result.errors.resume) {
                return result.errors.resume[0];
            }
            return (result && result.message) || "Resume could not be uploaded. Please try again.";
        }

        function updateResumeCard(resume) {
            if (!resume) {
                return;
            }
            document.getElementById("resumeName").textContent = resume.name;
            document.getElementById("resumeMeta").textContent = resume.meta;
            document.getElementById("resumeType").textContent = resume.name.split(".").pop().toUpperCase();
        }

        function fillFormFromResume(data) {
            const form = document.getElementById("candForm");

            [
                "name", "email", "mobile", "current_title", "experience_range", "gender",
                "marital_status", "date_of_birth", "country", "state", "city", "address", "pin_code",
            ].forEach((field) => {
                const element = form.elements[field];
                const value = data[field];

                if (!element || value === undefined || value === null || value === "") {
                    return;
                }

                // Select me wahi value set hogi jo option me maujood hai
                if (element.tagName === "SELECT" &&
                    !Array.from(element.options).some((option) => option.value === value)) {
                    return;
                }

                element.value = value;
            });

            if (data.experience_list) {
                renderCompanies(data.experience_list);
            }
            if (data.education_list) {
                renderEducations(data.education_list);
            }
            if (data.skills_list) {
                skillsList = [...data.skills_list];
                renderDisplayedSkills();
            }

            refreshProfileHeader();
            form.dispatchEvent(new Event("input", {
                bubbles: true
            }));
        }

        function refreshProfileHeader() {
            const form = document.getElementById("candForm");

            document.getElementById("profileName").textContent = form.elements.name.value;
            document.getElementById("profileLocation").textContent = [
                form.elements.city.value,
                form.elements.state.value,
            ].filter(Boolean).join(", ");
        }

        // ==========================================
        // SAVE
        // ==========================================
        function saveDetails() {
            document.getElementById("candForm").requestSubmit();
        }

        function serializeCards() {
            const companies = Array.from(document.querySelectorAll(".company-card")).map((card) => ({
                company_name: card.dataset.company,
                designation: card.dataset.designation,
                start_date: card.dataset.start,
                end_date: card.dataset.end,
                is_current_company: card.dataset.current === "true",
                location: card.dataset.location,
                current_salary: card.dataset.salary,
            }));

            const educations = Array.from(document.querySelectorAll(".education-card")).map((card) => ({
                education_name: card.dataset.degree,
                university: card.dataset.university,
                start_date: card.dataset.start,
                end_date: card.dataset.end,
                is_current: card.dataset.current === "true",
                location: card.dataset.location,
                education_year: card.dataset.year,
            }));

            document.getElementById("experienceDetailsInput").value = JSON.stringify(companies);
            document.getElementById("educationDetailsInput").value = JSON.stringify(educations);
            document.getElementById("skillsInput").value = getDisplayedSkills().join(", ");
        }

        document.getElementById("candForm").addEventListener("submit", function(event) {
            if (resumeUploading) {
                event.preventDefault();
                return;
            }

            serializeCards();
            document.getElementById("saveChangesBtn").disabled = true;
        });

        // Section me change hote hi uska Save button dikhao
        document.getElementById("candForm").addEventListener("input", function(event) {
            const section = event.target.closest && event.target.closest(".details-section");
            const button = section && section.querySelector(".details-save-btn");

            if (button) {
                button.style.display = "inline-flex";
            }

            if (["name", "city", "state"].includes(event.target.name)) {
                refreshProfileHeader();
            }
        });

        // Page load
        renderCompanies(PAGE_DATA.experience);
        renderEducations(PAGE_DATA.education);
        renderDisplayedSkills();
    </script>
</body>

</html>
