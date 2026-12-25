<style>
    /* ═══════════════════════════════════════════
   PERFORMANCE MODULE — SHARED DESIGN SYSTEM
   Bootstrap 4 compatible, no external deps
═══════════════════════════════════════════ */

    .perf-page {
        background: #f0f2f8;
        min-height: calc(100vh - 60px);
        padding: 24px 20px;
    }

    .perf-page-title {
        font-size: 20px;
        font-weight: 700;
        color: #111827;
        margin: 0 0 3px;
        letter-spacing: -.3px;
    }

    .perf-page-sub {
        font-size: 12.5px;
        color: #6b7280;
        margin: 0;
    }

    /* ── Stat cards ── */
    .perf-stat-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 14px;
        margin-bottom: 20px;
    }

    .perf-stat-card {
        background: #fff;
        border-radius: 12px;
        border: 1px solid #e5e7eb;
        padding: 16px 18px;
        display: flex;
        align-items: center;
        gap: 14px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, .05);
        transition: box-shadow .18s, transform .18s;
    }

    .perf-stat-card:hover {
        box-shadow: 0 4px 14px rgba(0, 0, 0, .09);
        transform: translateY(-1px);
    }

    .perf-stat-icon {
        width: 46px;
        height: 46px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }

    .perf-stat-icon.purple {
        background: #ede9fe;
        color: #7c3aed;
    }

    .perf-stat-icon.green {
        background: #ecfdf5;
        color: #059669;
    }

    .perf-stat-icon.red {
        background: #fef2f2;
        color: #dc2626;
    }

    .perf-stat-icon.orange {
        background: #fff7ed;
        color: #ea580c;
    }

    .perf-stat-val {
        font-size: 26px;
        font-weight: 800;
        line-height: 1;
        color: #111827;
        letter-spacing: -.5px;
    }

    .perf-stat-lbl {
        font-size: 11px;
        color: #6b7280;
        margin-top: 3px;
        text-transform: uppercase;
        letter-spacing: .5px;
        font-weight: 600;
    }

    /* ── Cards ── */
    .perf-card {
        background: #fff;
        border-radius: 12px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 1px 3px rgba(0, 0, 0, .06);
        overflow: hidden;
    }

    .perf-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 13px 18px;
        background: #f8faff;
        border-bottom: 1px solid #e9ecf5;
        font-size: 13.5px;
        font-weight: 600;
        color: #1e293b;
    }

    .perf-hdr-icon {
        width: 28px;
        height: 28px;
        border-radius: 7px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        margin-right: 8px;
    }

    .perf-hdr-icon.blue {
        background: #eef2ff;
        color: #4f46e5;
    }

    .perf-hdr-icon.gold {
        background: #fef9c3;
        color: #b45309;
    }

    .perf-hdr-icon.green {
        background: #ecfdf5;
        color: #059669;
    }

    .perf-hdr-icon.purple {
        background: #ede9fe;
        color: #7c3aed;
    }

    /* ── Tab buttons ── */
    .perf-tabs {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
    }

    .perf-tab {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 500;
        color: #4b5563;
        background: #fff;
        border: 1px solid #d1d5db;
        text-decoration: none;
        transition: all .15s;
    }

    .perf-tab:hover {
        border-color: #a5b4fc;
        color: #4f46e5;
        background: #eef2ff;
        text-decoration: none;
    }

    .perf-tab.act-all {
        background: #eef2ff;
        color: #4f46e5;
        border-color: #a5b4fc;
    }

    .perf-tab.act-green {
        background: #ecfdf5;
        color: #059669;
        border-color: #6ee7b7;
    }

    .perf-tab.act-red {
        background: #fef2f2;
        color: #dc2626;
        border-color: #fca5a5;
    }

    .perf-tab .tc {
        background: rgba(0, 0, 0, .08);
        border-radius: 20px;
        padding: 1px 7px;
        font-size: 11px;
        font-weight: 700;
    }

    /* ── Filter bar ── */
    .perf-filter-bar {
        background: #fff;
        border-radius: 12px;
        border: 1px solid #e5e7eb;
        padding: 14px 18px;
        margin-bottom: 20px;
        display: flex;
        align-items: flex-end;
        gap: 12px;
        flex-wrap: wrap;
        box-shadow: 0 1px 3px rgba(0, 0, 0, .05);
    }

    .pf-label {
        font-size: 11px;
        font-weight: 600;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: .4px;
        margin-bottom: 5px;
        display: block;
    }

    .perf-filter-bar select,
    .perf-filter-bar input[type="number"] {
        height: 34px;
        font-size: 13px;
        border-radius: 7px;
        border: 1px solid #d1d5db;
        padding: 0 10px;
        color: #1f2937;
        background: #f9fafb;
        outline: none;
        transition: border-color .15s;
    }

    .perf-filter-bar select:focus,
    .perf-filter-bar input[type="number"]:focus {
        border-color: #6366f1;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, .1);
    }

    .perf-btn {
        height: 34px;
        padding: 0 16px;
        border-radius: 7px;
        background: #4f46e5;
        color: #fff;
        font-size: 13px;
        font-weight: 500;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: background .15s;
    }

    .perf-btn:hover {
        background: #4338ca;
        color: #fff;
    }

    /* ── Table ── */
    .perf-table-wrap {
        overflow-x: auto;
    }

    .perf-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
    }

    .perf-table thead tr {
        background: #f8faff;
        border-bottom: 2px solid #e9ecf5;
    }

    .perf-table thead th {
        padding: 11px 16px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .6px;
        color: #6b7280;
        white-space: nowrap;
        border: none;
    }

    .perf-table tbody tr {
        border-bottom: 1px solid #f3f4f6;
        transition: background .12s;
    }

    .perf-table tbody tr:last-child {
        border-bottom: none;
    }

    .perf-table tbody tr:hover {
        background: #f8faff;
    }

    .perf-table tbody td {
        padding: 11px 16px;
        vertical-align: middle;
        color: #1f2937;
        border: none;
    }

    .perf-table .sub-th {
        background: #f3f4f6 !important;
        padding-top: 4px !important;
        padding-bottom: 4px !important;
    }

    /* ── Avatar ── */
    .perf-av {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 12px;
        flex-shrink: 0;
    }

    .perf-av.ind {
        background: #eef2ff;
        color: #4f46e5;
    }

    .perf-av.gld {
        background: #fef9c3;
        color: #b45309;
    }

    .perf-av.grn {
        background: #ecfdf5;
        color: #059669;
    }

    .perf-av.prp {
        background: #ede9fe;
        color: #7c3aed;
    }

    .perf-av.lg {
        width: 40px;
        height: 40px;
        font-size: 15px;
    }

    /* ── Rank ── */
    .perf-rank {
        display: inline-flex;
        width: 26px;
        height: 26px;
        border-radius: 50%;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: 800;
        flex-shrink: 0;
    }

    .perf-rank.r1 {
        background: #fef9c3;
        color: #78350f;
        box-shadow: 0 0 0 2px #fde68a;
    }

    .perf-rank.r2 {
        background: #f1f5f9;
        color: #475569;
        box-shadow: 0 0 0 2px #cbd5e1;
    }

    .perf-rank.r3 {
        background: #fef3c7;
        color: #92400e;
        box-shadow: 0 0 0 2px #fcd34d;
    }

    .perf-rank.rn {
        background: transparent;
        color: #9ca3af;
        font-size: 13px;
        box-shadow: none;
    }

    /* ── Pills ── */
    .pp {
        display: inline-block;
        border-radius: 6px;
        padding: 3px 10px;
        font-size: 12px;
        font-weight: 600;
        line-height: 1.4;
    }

    .pp.blue {
        background: #eef2ff;
        color: #4338ca;
    }

    .pp.green {
        background: #ecfdf5;
        color: #059669;
    }

    .pp.red {
        background: #fef2f2;
        color: #dc2626;
    }

    .pp.gray {
        background: #f3f4f6;
        color: #374151;
    }

    .pp.orange {
        background: #fff7ed;
        color: #c2410c;
    }

    .pp.purple {
        background: #ede9fe;
        color: #7c3aed;
    }

    /* ── Status badges ── */
    .sb {
        display: inline-block;
        border-radius: 5px;
        padding: 2px 9px;
        font-size: 11.5px;
        font-weight: 500;
        background: #f3f4f6;
        color: #6b7280;
    }

    .sb.joined {
        background: #ecfdf5;
        color: #059669;
    }

    .sb.shortlist {
        background: #eef2ff;
        color: #4f46e5;
    }

    .sb.selected {
        background: #f0fdf4;
        color: #16a34a;
    }

    .sb.rejected {
        background: #fef2f2;
        color: #dc2626;
    }

    .sb.interview {
        background: #fff7ed;
        color: #ea580c;
    }

    .sb.hold {
        background: #fef9c3;
        color: #b45309;
    }

    /* ── Status summary chips ── */
    .perf-chip-row {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 18px;
    }

    .perf-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 20px;
        padding: 4px 12px;
        font-size: 12.5px;
        color: #374151;
    }

    .perf-chip .dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        flex-shrink: 0;
        background: #9ca3af;
    }

    .perf-chip .dot.joined {
        background: #059669;
    }

    .perf-chip .dot.shortlist {
        background: #4f46e5;
    }

    .perf-chip .dot.selected {
        background: #16a34a;
    }

    .perf-chip .dot.rejected {
        background: #dc2626;
    }

    .perf-chip .dot.interview {
        background: #ea580c;
    }

    .perf-chip .dot.hold {
        background: #b45309;
    }

    /* ── Candidate spotlight header ── */
    .perf-cand-bar {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 18px;
        background: #ede9fe;
        border-bottom: 1px solid #ddd6fe;
    }

    /* ── Pagination ── */
    .perf-pagi {
        padding: 12px 18px;
        border-top: 1px solid #f3f4f6;
    }

    /* ── Empty ── */
    .perf-empty {
        text-align: center;
        padding: 52px 20px;
        color: #9ca3af;
    }

    .perf-empty i {
        font-size: 38px;
        display: block;
        margin-bottom: 10px;
        opacity: .35;
    }

    .perf-empty p {
        font-size: 13.5px;
        margin: 0;
    }

    /* ── Responsive ── */
    @media (max-width: 768px) {
        .perf-stat-grid {
            grid-template-columns: 1fr 1fr;
        }

        .perf-page {
            padding: 14px 12px;
        }

        .perf-table thead th,
        .perf-table tbody td {
            padding: 9px 10px;
        }
    }

    @media (max-width: 480px) {
        .perf-stat-grid {
            grid-template-columns: 1fr;
        }

        .perf-tabs {
            gap: 4px;
        }

        .perf-tab {
            padding: 5px 10px;
            font-size: 12px;
        }
    }
</style>
