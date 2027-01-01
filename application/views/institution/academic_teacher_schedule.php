<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Teacher Schedule Management', 'institution' => $institution)); ?>
    <style>
        :root {
            --brand-primary: #f59e0b;
            --brand-primary-hover: #d97706;
            --brand-primary-light: #fffbeb;
            --brand-primary-soft: #fef3c7;
            --brand-dark: #0f172a;
            --text-heading: #1e293b;
            --text-body: #334155;
            --text-muted: #64748b;
            --border-soft: #e2e8f0;
            --bg-page: #f8fafc;
            --card-bg: #ffffff;
            --radius-md: 10px;
            --radius-lg: 16px;
            --shadow-card: 0 4px 20px -2px rgba(15, 23, 42, 0.05);
            --shadow-hover: 0 10px 25px -3px rgba(15, 23, 42, 0.08);
        }

        body.dashboard-body {
            background-color: var(--bg-page);
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            color: var(--text-body);
        }

        /* Top Page Header */
        .page-header-wrap {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 24px;
        }

        .page-title {
            font-size: 22px;
            font-weight: 800;
            color: var(--brand-dark);
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 0;
        }

        .page-subtitle {
            font-size: 13px;
            color: var(--text-muted);
            margin: 4px 0 0 0;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn-add-schedule {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #ffffff;
            border: none;
            padding: 10px 20px;
            border-radius: var(--radius-md);
            font-weight: 700;
            font-size: 13.5px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 14px rgba(245, 158, 11, 0.3);
            transition: all 0.2s ease;
        }

        .btn-add-schedule:hover {
            transform: translateY(-1.5px);
            box-shadow: 0 6px 18px rgba(245, 158, 11, 0.4);
            color: #ffffff;
        }

        .btn-print-timetable {
            background: #ffffff;
            color: var(--brand-dark);
            border: 1px solid var(--border-soft);
            padding: 10px 16px;
            border-radius: var(--radius-md);
            font-weight: 700;
            font-size: 13px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s ease;
        }

        .btn-print-timetable:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
        }

        /* KPI Metric Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 16px;
            margin-bottom: 22px;
        }

        .stat-card {
            background: var(--card-bg);
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-lg);
            padding: 18px 20px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: var(--shadow-card);
            transition: all 0.2s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-hover);
        }

        .stat-icon {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
            flex-shrink: 0;
        }

        .stat-icon-amber { background: #fffbeb; color: #d97706; }
        .stat-icon-blue { background: #eff6ff; color: #2563eb; }
        .stat-icon-emerald { background: #ecfdf5; color: #059669; }
        .stat-icon-purple { background: #faf5ff; color: #7c3aed; }

        .stat-value {
            font-size: 22px;
            font-weight: 800;
            color: var(--brand-dark);
            line-height: 1.2;
        }

        .stat-label {
            font-size: 12px;
            font-weight: 700;
            color: var(--text-muted);
            margin-top: 2px;
        }

        /* Filter & Controls Bar */
        .content-card {
            background: var(--card-bg);
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-soft);
            box-shadow: var(--shadow-card);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .content-card-header {
            padding: 18px 22px;
            border-bottom: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 14px;
            background: #ffffff;
        }

        .card-title-group h3 {
            font-size: 16px;
            font-weight: 800;
            color: var(--brand-dark);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-title-group p {
            font-size: 12.5px;
            color: var(--text-muted);
            margin: 3px 0 0 0;
        }

        .header-filter-tools {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .filter-select {
            height: 38px;
            padding: 6px 12px;
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-md);
            font-size: 13px;
            color: var(--brand-dark);
            outline: none;
            background: #ffffff;
            transition: all 0.2s ease;
        }

        .filter-select:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.14);
        }

        .search-box-wrap {
            position: relative;
            min-width: 220px;
        }

        .search-box-wrap i {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 13px;
        }

        .search-input {
            width: 100%;
            height: 38px;
            padding: 8px 14px 8px 36px;
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-md);
            font-size: 13px;
            outline: none;
            background: #ffffff;
            transition: all 0.2s ease;
            box-sizing: border-box;
        }

        .search-input:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.14);
        }

        /* Secondary Controls Strip */
        .roster-controls-strip {
            padding: 12px 22px;
            background: #f8fafc;
            border-bottom: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }

        .group-toggle-label {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            font-size: 12.5px;
            font-weight: 700;
            color: var(--text-heading);
            cursor: pointer;
            user-select: none;
            background: #ffffff;
            border: 1px solid var(--border-soft);
            padding: 6px 12px;
            border-radius: 999px;
            transition: all 0.15s ease;
        }

        .group-toggle-label:hover {
            border-color: #cbd5e1;
        }

        .group-toggle-label.is-on {
            background: #fffbeb;
            border-color: #fcd34d;
            color: #92400e;
        }

        .group-toggle-label input {
            accent-color: #f59e0b;
            width: 15px;
            height: 15px;
            cursor: pointer;
            margin: 0;
        }

        .controls-right {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .roster-count-pill {
            font-size: 12px;
            font-weight: 700;
            color: var(--text-muted);
            margin-right: 4px;
        }

        .btn-tool-mini {
            background: #ffffff;
            border: 1px solid var(--border-soft);
            color: var(--text-heading);
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.15s ease;
        }

        .btn-tool-mini:hover {
            background: #f1f5f9;
            border-color: #cbd5e1;
        }

        /* Teacher Accordion Cards */
        .teacher-list-wrap {
            padding: 18px 22px;
            display: flex;
            flex-direction: column;
            gap: 14px;
            background: #f8fafc;
        }

        .teacher-card {
            background: #ffffff;
            border: 1px solid var(--border-soft);
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 2px 10px -2px rgba(15, 23, 42, 0.04);
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .teacher-card:hover {
            border-color: #cbd5e1;
            box-shadow: 0 6px 18px -4px rgba(15, 23, 42, 0.07);
        }

        .teacher-card.is-open {
            border-color: #fcd34d;
            box-shadow: 0 8px 24px -6px rgba(245, 158, 11, 0.16);
        }

        .teacher-card-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding: 15px 20px;
            cursor: pointer;
            user-select: none;
            background: #ffffff;
            transition: background 0.15s ease;
        }

        .teacher-card-head:hover {
            background: #fafbfc;
        }

        .teacher-card.is-open .teacher-card-head {
            background: #fffbeb;
            border-bottom: 1px solid #fde68a;
        }

        .teacher-identity {
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 0;
            flex: 1;
        }

        .teacher-avatar {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: linear-gradient(135deg, #fffbeb, #fef3c7);
            border: 1px solid #fde68a;
            color: #b45309;
            font-weight: 800;
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .teacher-meta {
            min-width: 0;
        }

        .teacher-name-row {
            display: flex;
            align-items: center;
            gap: 9px;
            flex-wrap: wrap;
        }

        .teacher-name-text {
            font-size: 15.5px;
            font-weight: 800;
            color: var(--brand-dark);
            line-height: 1.25;
        }

        .teacher-desig-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 11.5px;
            font-weight: 700;
            color: #475569;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            padding: 2px 9px;
            border-radius: 999px;
        }

        .teacher-sub-info {
            font-size: 12px;
            color: var(--text-muted);
            margin-top: 4px;
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .teacher-head-right {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            flex-shrink: 0;
        }

        .weekly-load-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1d4ed8;
            font-size: 12.5px;
            font-weight: 800;
            padding: 6px 12px;
            border-radius: 999px;
            white-space: nowrap;
        }

        .btn-card-action {
            background: #ffffff;
            border: 1px solid var(--border-soft);
            color: var(--text-heading);
            padding: 6px 11px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.15s ease;
            white-space: nowrap;
        }

        .btn-card-action:hover {
            background: #f1f5f9;
            border-color: #cbd5e1;
        }

        .btn-expand-chevron {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            border: 1px solid var(--border-soft);
            background: #ffffff;
            color: #475569;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .teacher-card.is-open .btn-expand-chevron {
            background: #f59e0b;
            border-color: #f59e0b;
            color: #ffffff;
            transform: rotate(180deg);
        }

        /* Expanded Card Body */
        .teacher-card-body {
            display: none;
            padding: 16px 20px 20px;
            background: #ffffff;
        }

        .teacher-card.is-open .teacher-card-body {
            display: block;
        }

        .day-group-block {
            border: 1px solid var(--border-soft);
            border-radius: 11px;
            overflow: hidden;
            margin-bottom: 14px;
        }

        .day-group-block:last-child {
            margin-bottom: 0;
        }

        .day-group-header {
            padding: 10px 16px;
            background: #f8fafc;
            border-bottom: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
        }

        .day-group-header.is-same-routine {
            background: #f0fdf4;
            border-bottom-color: #bbf7d0;
        }

        .day-group-label-wrap {
            display: flex;
            align-items: center;
            gap: 9px;
            flex-wrap: wrap;
        }

        .same-routine-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #dcfce7;
            border: 1px solid #86efac;
            color: #166534;
            font-size: 12px;
            font-weight: 800;
            padding: 4px 11px;
            border-radius: 8px;
        }

        .day-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-weight: 800;
            font-size: 11.5px;
            padding: 4px 10px;
            border-radius: 8px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .day-sunday { background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; }
        .day-monday { background: #e0e7ff; color: #4338ca; border: 1px solid #c7d2fe; }
        .day-tuesday { background: #fef3c7; color: #b45309; border: 1px solid #fde68a; }
        .day-wednesday { background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }
        .day-thursday { background: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0; }
        .day-friday { background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; }
        .day-saturday { background: #faf5ff; color: #7e22ce; border: 1px solid #f3e8ff; }

        .day-group-meta {
            font-size: 12px;
            font-weight: 700;
            color: var(--text-muted);
        }

        /* Period Table Inside Day Group */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        .period-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .period-table th {
            background: #ffffff;
            color: #64748b;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.45px;
            padding: 9px 16px;
            border-bottom: 1px solid #f1f5f9;
            white-space: nowrap;
        }

        .period-table td {
            padding: 11px 16px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 13px;
            color: var(--brand-dark);
            vertical-align: middle;
        }

        .period-table tr:last-child td {
            border-bottom: none;
        }

        .period-table tbody tr:hover {
            background: #fafbfc;
        }

        .time-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-weight: 800;
            color: #1e293b;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 4px 10px;
            border-radius: 7px;
            font-size: 12.5px;
            white-space: nowrap;
        }

        .class-sec-badge {
            font-weight: 800;
            color: var(--brand-dark);
            display: inline-flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
        }

        .subject-tag {
            font-weight: 800;
            color: #2563eb;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .room-pill {
            background: #f1f5f9;
            color: #475569;
            border: 1px solid #e2e8f0;
            font-size: 12px;
            font-weight: 700;
            padding: 3px 9px;
            border-radius: 6px;
            white-space: nowrap;
        }

        .btn-slot-edit {
            background: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
            padding: 5px 10px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: all 0.15s ease;
        }

        .btn-slot-edit:hover {
            background: #dbeafe;
            border-color: #93c5fd;
        }

        .btn-slot-delete {
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fee2e2;
            padding: 5px 10px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: all 0.15s ease;
        }

        .btn-slot-delete:hover {
            background: #fee2e2;
            border-color: #fca5a5;
            color: #b91c1c;
        }

        .same-days-hint {
            font-size: 11px;
            color: #64748b;
            font-weight: 600;
            margin-left: 6px;
        }

        /* Modal Dialog Styling */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(4px);
            z-index: 1050;
            align-items: center;
            justify-content: center;
            padding: 20px;
            box-sizing: border-box;
        }

        .modal-overlay.active {
            display: flex;
            animation: fadeIn 0.2s ease-out;
        }

        .modal-box {
            background: #ffffff;
            border-radius: var(--radius-lg);
            width: 100%;
            max-width: 620px;
            box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.25);
            overflow: hidden;
            animation: slideUp 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .modal-header-custom {
            padding: 20px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--border-soft);
        }

        .modal-title-custom {
            font-size: 17px;
            font-weight: 800;
            color: var(--brand-dark);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .modal-close-btn {
            background: #f1f5f9;
            border: none;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            color: #64748b;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-close-btn:hover {
            background: #e2e8f0;
            color: var(--brand-dark);
        }

        .modal-body-custom {
            padding: 22px 24px;
        }

        .modal-footer-custom {
            padding: 15px 24px;
            background: #f8fafc;
            border-top: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
        }

        .form-label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: var(--text-heading);
            margin: 0 0 6px 0;
        }

        .form-control-custom {
            width: 100%;
            height: 42px;
            padding: 8px 14px;
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-md);
            font-size: 13.5px;
            color: var(--brand-dark);
            background: #ffffff;
            box-sizing: border-box;
        }

        .form-control-custom:focus {
            outline: none;
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
        }

        .btn-cancel-modal {
            background: #ffffff;
            border: 1px solid var(--border-soft);
            color: var(--text-muted);
            padding: 9px 18px;
            border-radius: var(--radius-md);
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
        }

        .btn-cancel-modal:hover {
            background: #f1f5f9;
            color: var(--brand-dark);
        }

        .empty-state {
            padding: 50px 20px;
            text-align: center;
            background: #ffffff;
            border-radius: 12px;
            border: 1px dashed var(--border-soft);
        }

        .empty-icon {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: #fef3c7;
            color: #d97706;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            margin-bottom: 16px;
        }

        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes slideUp { from { transform: translateY(18px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }

        /* Print Container (hidden on screen) */
        #singleTeacherPrintRoot {
            display: none;
        }

        .print-all-header {
            display: none;
        }

        @media (max-width: 768px) {
            .teacher-card-head {
                flex-direction: column;
                align-items: flex-start;
            }
            .teacher-head-right {
                width: 100%;
                justify-content: flex-start;
            }
        }

        @media print {
            @page { size: A4 portrait; margin: 12mm; }
            .sidebar, .top-header, .inst-footer, .sidebar-backdrop,
            .page-header-wrap, .stats-grid, .content-card-header,
            .roster-controls-strip, .btn-card-action, .btn-expand-chevron,
            .col-action, .modal-overlay {
                display: none !important;
            }
            html, body, .main-wrapper, .content-container {
                margin: 0 !important;
                padding: 0 !important;
                width: 100% !important;
                max-width: 100% !important;
                background: #ffffff !important;
            }

            /* Normal Print All mode */
            body:not(.printing-single-teacher) .print-all-header {
                display: block !important;
                text-align: center;
                margin-bottom: 16px;
                padding-bottom: 10px;
                border-bottom: 2px solid #0f172a;
            }
            body:not(.printing-single-teacher) .print-all-header h2 { margin: 0 0 4px; font-size: 20px; color: #0f172a; }
            body:not(.printing-single-teacher) .print-all-header p { margin: 0; font-size: 12px; color: #475569; }
            body:not(.printing-single-teacher) .content-card { border: none !important; box-shadow: none !important; margin: 0 !important; }
            body:not(.printing-single-teacher) .teacher-list-wrap { padding: 0 !important; background: #ffffff !important; gap: 16px; }
            body:not(.printing-single-teacher) .teacher-card { box-shadow: none !important; border: 1px solid #94a3b8 !important; page-break-inside: avoid; }
            body:not(.printing-single-teacher) .teacher-card-body { display: block !important; padding: 12px 14px !important; }
            body:not(.printing-single-teacher) .teacher-card-head { background: #f1f5f9 !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; border-bottom: 1px solid #94a3b8 !important; }

            /* Single Teacher Print mode */
            body.printing-single-teacher .content-card,
            body.printing-single-teacher .main-wrapper > *:not(#singleTeacherPrintRoot),
            body.printing-single-teacher .sidebar,
            body.printing-single-teacher .top-header {
                display: none !important;
            }
            body.printing-single-teacher #singleTeacherPrintRoot {
                display: block !important;
                padding: 4px;
            }
            .st-print-header {
                text-align: center;
                padding-bottom: 12px;
                margin-bottom: 16px;
                border-bottom: 2px solid #0f172a;
            }
            .st-print-header h2 { margin: 0 0 4px; font-size: 20px; color: #0f172a; }
            .st-print-header .st-meta { font-size: 13px; color: #334155; font-weight: 700; margin-top: 6px; }
            .st-print-header .st-sub { font-size: 11.5px; color: #64748b; margin-top: 3px; }
            .day-group-block { border: 1px solid #94a3b8 !important; page-break-inside: avoid; }
            .period-table th, .period-table td { border-bottom: 1px solid #cbd5e1 !important; padding: 8px 12px !important; font-size: 12px !important; }
            .time-badge, .room-pill { border: none !important; background: transparent !important; padding: 0 !important; }
        }
    </style>
</head>
<body class="dashboard-body">
    <?php $this->load->view('institution/includes/sidebar'); ?>
    <div class="main-wrapper">
        <?php $this->load->view('institution/includes/header'); ?>
        <main class="content-container">

            <?php
            $day_order = array('Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday');
            $day_short = array(
                'Saturday' => 'Sat', 'Sunday' => 'Sun', 'Monday' => 'Mon',
                'Tuesday' => 'Tue', 'Wednesday' => 'Wed', 'Thursday' => 'Thu', 'Friday' => 'Fri'
            );

            // Build designation lookup from $teachers
            $teacher_meta_by_id = array();
            $teacher_meta_by_name = array();
            if (!empty($teachers)) {
                foreach ($teachers as $t) {
                    $full_name = trim(($t->first_name ?? '') . ' ' . ($t->last_name ?? ''));
                    $desig = trim((string)($t->designation_name ?? ''));
                    if ($desig === '') $desig = 'Teacher';
                    $meta = array(
                        'id'          => intval($t->id),
                        'name'        => $full_name,
                        'designation' => $desig,
                        'employee_id' => (string)($t->employee_id ?? '')
                    );
                    $teacher_meta_by_id[intval($t->id)] = $meta;
                    if ($full_name !== '') {
                        $teacher_meta_by_name[strtolower($full_name)] = $meta;
                    }
                }
            }

            // Group schedules by teacher
            $total_assignments = 0;
            $unique_subjects = array();
            $teacher_groups = array();

            if (!empty($schedules)) {
                foreach ($schedules as $ts) {
                    $total_assignments++;
                    if (!empty($ts->subject_name)) $unique_subjects[$ts->subject_name] = true;

                    $tid = intval($ts->teacher_id ?? 0);
                    $tname = trim((string)($ts->teacher_name ?? ''));
                    if ($tname === '') $tname = 'Unassigned Teacher';

                    $meta = null;
                    if ($tid > 0 && isset($teacher_meta_by_id[$tid])) {
                        $meta = $teacher_meta_by_id[$tid];
                        $gkey = 'id_' . $tid;
                    } elseif (isset($teacher_meta_by_name[strtolower($tname)])) {
                        $meta = $teacher_meta_by_name[strtolower($tname)];
                        $gkey = 'id_' . $meta['id'];
                    } else {
                        $gkey = 'name_' . strtolower($tname);
                    }

                    if (!isset($teacher_groups[$gkey])) {
                        $teacher_groups[$gkey] = array(
                            'key'         => $gkey,
                            'teacher_id'  => $meta ? $meta['id'] : $tid,
                            'name'        => $meta ? $meta['name'] : $tname,
                            'designation' => $meta ? $meta['designation'] : 'Teacher',
                            'employee_id' => $meta ? $meta['employee_id'] : '',
                            'slots'       => array()
                        );
                    }

                    $teacher_groups[$gkey]['slots'][] = array(
                        'id'           => intval($ts->id),
                        'teacher_id'   => intval($ts->teacher_id ?? 0),
                        'teacher_name' => $tname,
                        'day'          => (string)($ts->day ?? ''),
                        'class_id'     => intval($ts->class_id ?? 0),
                        'class_name'   => (string)($ts->class_name ?? ''),
                        'section_id'   => intval($ts->section_id ?? 0),
                        'section_name' => (string)($ts->section_name ?? ''),
                        'subject_id'   => intval($ts->subject_id ?? 0),
                        'subject_name' => (string)($ts->subject_name ?? ''),
                        'start_time'   => substr((string)($ts->start_time ?? ''), 0, 5),
                        'end_time'     => substr((string)($ts->end_time ?? ''), 0, 5),
                        'room_no'      => (string)($ts->room_no ?? '')
                    );
                }
            }

            // Sort teachers alphabetically
            uasort($teacher_groups, function ($a, $b) {
                return strcasecmp($a['name'], $b['name']);
            });
            $teacher_groups = array_values($teacher_groups);

            $teacher_count = count($teacher_groups);
            $avg_load = $teacher_count > 0 ? round($total_assignments / $teacher_count, 1) : 0;
            $json_flags = JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP;
            $inst_name = (string)($institution->school_name ?? 'Institution');
            ?>

            <!-- Top Header -->
            <div class="page-header-wrap">
                <div>
                    <h1 class="page-title">
                        <i class="fa-solid fa-chalkboard-user" style="color: #f59e0b;"></i>
                        Teacher Schedule Management
                    </h1>
                    <p class="page-subtitle">Grouped by teacher with weekly teaching load, expandable day-wise routines, identical-day collapsing, and individual print/export.</p>
                </div>
                <div class="header-actions">
                    <button type="button" class="btn-print-timetable" onclick="printAllSchedules()">
                        <i class="fa-solid fa-print"></i> Print All
                    </button>
                    <button type="button" class="btn-add-schedule" onclick="openScheduleModal()">
                        <i class="fa-solid fa-plus-circle"></i> Assign Teacher Schedule
                    </button>
                </div>
            </div>

            <!-- Print All Header -->
            <div class="print-all-header">
                <h2><?php echo html_escape($inst_name); ?></h2>
                <p>Faculty Weekly Teaching Schedule &bull; Printed on <?php echo date('d M Y, h:i A'); ?></p>
            </div>

            <!-- Flash Notifications -->
            <?php if (!empty($success)): ?>
                <div style="background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; padding: 14px 20px; border-radius: var(--radius-md); margin-bottom: 20px; font-weight: 700; display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-circle-check" style="font-size: 18px; color: #10b981;"></i>
                    <span><?php echo html_escape($success); ?></span>
                </div>
            <?php endif; ?>

            <?php if (!empty($error)): ?>
                <div style="background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; padding: 14px 20px; border-radius: var(--radius-md); margin-bottom: 20px; font-weight: 700; display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-triangle-exclamation" style="font-size: 18px; color: #ef4444;"></i>
                    <span><?php echo html_escape($error); ?></span>
                </div>
            <?php endif; ?>

            <!-- KPI Metrics -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon stat-icon-amber"><i class="fa-solid fa-chalkboard-teacher"></i></div>
                    <div>
                        <div class="stat-value"><?php echo $teacher_count; ?></div>
                        <div class="stat-label">Active Instructors</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon stat-icon-blue"><i class="fa-solid fa-calendar-check"></i></div>
                    <div>
                        <div class="stat-value"><?php echo number_format($total_assignments); ?></div>
                        <div class="stat-label">Total Assigned Periods</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon stat-icon-emerald"><i class="fa-solid fa-book-open"></i></div>
                    <div>
                        <div class="stat-value"><?php echo count($unique_subjects); ?></div>
                        <div class="stat-label">Covered Subjects</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon stat-icon-purple"><i class="fa-solid fa-chart-pie"></i></div>
                    <div>
                        <div class="stat-value"><?php echo $avg_load; ?></div>
                        <div class="stat-label">Avg Periods / Teacher</div>
                    </div>
                </div>
            </div>

            <!-- Grouped Teacher Schedule Card -->
            <div class="content-card">
                <div class="content-card-header">
                    <div class="card-title-group">
                        <h3>
                            <i class="fa-solid fa-users-rectangle" style="color: #f59e0b;"></i>
                            Teacher Duty Roster
                        </h3>
                        <p>Click any teacher row to expand their day-by-day class schedule</p>
                    </div>
                    <div class="header-filter-tools">
                        <select id="teacherDayFilter" class="filter-select" onchange="renderTeacherRoster()">
                            <option value="">All Days</option>
                            <?php foreach ($day_order as $d): ?>
                                <option value="<?php echo html_escape($d); ?>"><?php echo html_escape($d); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <select id="teacherClassFilter" class="filter-select" onchange="renderTeacherRoster()">
                            <option value="">All Classes</option>
                            <?php if (!empty($classes)): ?>
                                <?php foreach ($classes as $c): ?>
                                    <option value="<?php echo intval($c->id); ?>"><?php echo html_escape((string)($c->name ?? '')); ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                        <div class="search-box-wrap">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="text" id="teacherSearchInput" class="search-input" placeholder="Search teacher name..." oninput="renderTeacherRoster()">
                        </div>
                    </div>
                </div>

                <div class="roster-controls-strip">
                    <label class="group-toggle-label is-on" id="sameRoutineToggleWrap">
                        <input type="checkbox" id="groupSameDaysToggle" checked onchange="onToggleSameRoutine()">
                        <i class="fa-solid fa-layer-group"></i>
                        <span>Group identical days (e.g. Same routine Sat–Thu)</span>
                    </label>
                    <div class="controls-right">
                        <span class="roster-count-pill" id="rosterCountPill"></span>
                        <button type="button" class="btn-tool-mini" onclick="expandAllTeachers(true)">
                            <i class="fa-solid fa-angles-down"></i> Expand All
                        </button>
                        <button type="button" class="btn-tool-mini" onclick="expandAllTeachers(false)">
                            <i class="fa-solid fa-angles-up"></i> Collapse All
                        </button>
                    </div>
                </div>

                <div class="teacher-list-wrap" id="teacherRosterList"></div>
            </div>

        </main>
    </div>

    <!-- Dedicated Single-Teacher Print Target -->
    <div id="singleTeacherPrintRoot"></div>

    <!-- Hidden Delete Form (shared by period Delete buttons) -->
    <form id="deleteSlotForm" action="<?php echo site_url('institution/teacher_schedule'); ?>" method="POST" style="display:none;">
        <input type="hidden" name="action" value="delete">
        <input type="hidden" name="id" id="deleteSlotId" value="">
    </form>

    <!-- Modal: Assign / Edit Teacher Schedule -->
    <div class="modal-overlay" id="modalSchedule">
        <div class="modal-box">
            <div class="modal-header-custom">
                <h3 class="modal-title-custom">
                    <i class="fa-solid fa-chalkboard-user" style="color: #f59e0b;"></i>
                    Assign Teacher Schedule
                </h3>
                <button type="button" class="modal-close-btn" onclick="closeScheduleModal()">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <form action="<?php echo site_url('institution/teacher_schedule'); ?>" method="POST">
                <input type="hidden" name="action" id="tsModalAction" value="add">
                <input type="hidden" name="id" id="tsModalId" value="">
                <div class="modal-body-custom">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
                        <div>
                            <label class="form-label">Teacher *</label>
                            <?php if (!empty($teachers)): ?>
                                <select name="teacher_name" id="tsModalTeacher" class="form-control-custom" required>
                                    <option value="">-- Choose Teacher --</option>
                                    <?php foreach ($teachers as $t): ?>
                                        <?php $tname = trim(($t->first_name ?? '') . ' ' . ($t->last_name ?? '')); ?>
                                        <option value="<?php echo html_escape($tname); ?>">
                                            <?php echo html_escape($tname); ?>
                                            <?php if (!empty($t->employee_id)): ?> (ID: <?php echo html_escape((string)$t->employee_id); ?>)<?php endif; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            <?php else: ?>
                                <input type="text" name="teacher_name" id="tsModalTeacher" class="form-control-custom" required placeholder="Enter Teacher Name">
                            <?php endif; ?>
                        </div>
                        <div>
                            <label class="form-label">Day *</label>
                            <select name="day" id="tsModalDay" class="form-control-custom" required>
                                <?php foreach ($day_order as $d): ?>
                                    <option value="<?php echo html_escape($d); ?>"><?php echo html_escape($d); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
                        <div>
                            <label class="form-label">Class *</label>
                            <select name="class_id" id="modalTeacherClassSelect" class="form-control-custom" required onchange="filterSectionOptions('modalTeacherClassSelect', 'modalTeacherSectionSelect', 'modalTeacherSubjectSelect')">
                                <option value="">-- Choose Class --</option>
                                <?php if (!empty($classes)): ?>
                                    <?php foreach ($classes as $c): ?>
                                        <option value="<?php echo $c->id; ?>"><?php echo html_escape((string)($c->name ?? '')); ?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Section *</label>
                            <select name="section_id" id="modalTeacherSectionSelect" class="form-control-custom" required>
                                <option value="">-- Choose Section --</option>
                                <?php if (!empty($sections)): ?>
                                    <?php foreach ($sections as $sec): ?>
                                        <option value="<?php echo $sec->id; ?>" data-class="<?php echo $sec->class_id; ?>">
                                            <?php echo html_escape($sec->class_name . ' - ' . $sec->name); ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                    </div>
                    <div style="margin-bottom: 14px;">
                        <label class="form-label">Subject *</label>
                        <select name="subject_id" id="modalTeacherSubjectSelect" class="form-control-custom" required>
                            <option value="">-- Choose Subject --</option>
                            <?php if (!empty($subjects)): ?>
                                <?php foreach ($subjects as $sb): ?>
                                    <option value="<?php echo $sb->id; ?>" data-class="<?php echo $sb->class_id; ?>">
                                        <?php echo html_escape($sb->name . ' (' . $sb->class_name . ')'); ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
                        <div>
                            <label class="form-label">Start Time *</label>
                            <input type="time" name="start_time" id="tsModalStart" class="form-control-custom" required value="09:00">
                        </div>
                        <div>
                            <label class="form-label">End Time *</label>
                            <input type="time" name="end_time" id="tsModalEnd" class="form-control-custom" required value="09:45">
                        </div>
                    </div>
                    <div style="margin-bottom: 6px;">
                        <label class="form-label">Room Number</label>
                        <input type="text" name="room_no" id="tsModalRoom" class="form-control-custom" placeholder="e.g. Room 201">
                    </div>
                </div>
                <div class="modal-footer-custom">
                    <button type="button" class="btn-cancel-modal" onclick="closeScheduleModal()">Cancel</button>
                    <button type="submit" class="btn-add-schedule" id="tsModalSubmit">
                        <i class="fa-solid fa-check"></i> Save Assignment
                    </button>
                </div>
            </form>
        </div>
    </div>

    <?php $this->load->view('institution/includes/footer'); ?>

    <script>
        var TS_TEACHERS = <?php echo json_encode($teacher_groups, $json_flags); ?>;
        var TS_DAY_ORDER = <?php echo json_encode($day_order, $json_flags); ?>;
        var TS_DAY_SHORT = <?php echo json_encode($day_short, $json_flags); ?>;
        var TS_INST_NAME = <?php echo json_encode($inst_name, $json_flags); ?>;
        var TS_EXPANDED = {};
        var TS_SLOT_MAP = {};

        function tsEsc(s) {
            return String(s == null ? '' : s)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function tsInitials(name) {
            var parts = String(name || 'T').trim().split(/\s+/);
            if (parts.length >= 2) return (parts[0].charAt(0) + parts[1].charAt(0)).toUpperCase();
            return parts[0].substring(0, 2).toUpperCase();
        }

        function tsFormatTime(t) {
            if (!t) return '';
            var p = String(t).split(':');
            var h = parseInt(p[0], 10);
            var m = parseInt(p[1], 10) || 0;
            if (isNaN(h)) return t;
            var ampm = h >= 12 ? 'PM' : 'AM';
            var h12 = h % 12;
            if (h12 === 0) h12 = 12;
            return (h12 < 10 ? '0' : '') + h12 + ':' + (m < 10 ? '0' : '') + m + ' ' + ampm;
        }

        function tsTimeToMin(t) {
            if (!t) return 0;
            var p = String(t).split(':');
            return (parseInt(p[0], 10) || 0) * 60 + (parseInt(p[1], 10) || 0);
        }

        function tsFormatDayRange(days) {
            if (!days || !days.length) return '';
            var idxs = days.map(function(d) { return TS_DAY_ORDER.indexOf(d); }).sort(function(a, b) { return a - b; });
            var runs = [];
            var start = idxs[0], prev = idxs[0];
            for (var i = 1; i < idxs.length; i++) {
                if (idxs[i] === prev + 1) {
                    prev = idxs[i];
                } else {
                    runs.push([start, prev]);
                    start = idxs[i];
                    prev = idxs[i];
                }
            }
            runs.push([start, prev]);
            return runs.map(function(r) {
                var a = TS_DAY_SHORT[TS_DAY_ORDER[r[0]]] || TS_DAY_ORDER[r[0]];
                var b = TS_DAY_SHORT[TS_DAY_ORDER[r[1]]] || TS_DAY_ORDER[r[1]];
                if (r[1] - r[0] >= 2) return a + '–' + b;
                if (r[1] - r[0] === 1) return a + ', ' + b;
                return a;
            }).join(', ');
        }

        function tsBuildDayGroups(slots, collapseSameDays) {
            var byDay = {};
            slots.forEach(function(s) {
                if (!byDay[s.day]) byDay[s.day] = [];
                byDay[s.day].push(s);
            });
            var orderedDays = [];
            TS_DAY_ORDER.forEach(function(d) {
                if (byDay[d] && byDay[d].length) {
                    byDay[d].sort(function(a, b) {
                        return tsTimeToMin(a.start_time) - tsTimeToMin(b.start_time);
                    });
                    orderedDays.push(d);
                }
            });

            if (!collapseSameDays) {
                return orderedDays.map(function(d) {
                    return {
                        days: [d],
                        isSame: false,
                        periods: byDay[d].map(function(s) { return { slot: s, allDaySlots: [s] }; })
                    };
                });
            }

            // Compute signature per day to detect identical daily routines
            var sigMap = {};
            var groups = [];
            orderedDays.forEach(function(d) {
                var sig = byDay[d].map(function(s) {
                    return s.start_time + '|' + s.end_time + '|' + s.class_id + '|' + s.section_id + '|' + s.subject_id + '|' + String(s.room_no || '').trim().toLowerCase();
                }).join('||');
                if (sigMap[sig] === undefined) {
                    sigMap[sig] = groups.length;
                    groups.push({
                        days: [d],
                        dayLists: [byDay[d]],
                        isSame: false
                    });
                } else {
                    groups[sigMap[sig]].days.push(d);
                    groups[sigMap[sig]].dayLists.push(byDay[d]);
                }
            });

            return groups.map(function(g) {
                var baseList = g.dayLists[0];
                var periods = baseList.map(function(s, idx) {
                    var matching = g.dayLists.map(function(dl) { return dl[idx]; });
                    return { slot: s, allDaySlots: matching };
                });
                return {
                    days: g.days,
                    isSame: g.days.length > 1,
                    periods: periods
                };
            });
        }

        function tsRenderDayGroupsHtml(dayGroups, forPrint) {
            var html = '';
            dayGroups.forEach(function(g) {
                var dayCount = g.days.length;
                var periodCount = g.periods.length;
                html += '<div class="day-group-block">';
                html += '<div class="day-group-header' + (g.isSame ? ' is-same-routine' : '') + '">';
                html += '<div class="day-group-label-wrap">';
                if (g.isSame) {
                    var rangeLabel = tsFormatDayRange(g.days);
                    html += '<span class="same-routine-badge"><i class="fa-solid fa-layer-group"></i> Same routine ' + tsEsc(rangeLabel) + '</span>';
                    html += '<span class="day-group-meta">' + dayCount + ' days</span>';
                } else {
                    var d = g.days[0];
                    html += '<span class="day-pill day-' + tsEsc(d.toLowerCase()) + '"><i class="fa-regular fa-calendar"></i> ' + tsEsc(d) + '</span>';
                }
                html += '</div>';
                html += '<span class="day-group-meta">' + periodCount + ' period' + (periodCount === 1 ? '' : 's') + (g.isSame ? ' / day' : '') + '</span>';
                html += '</div>';

                html += '<div class="table-responsive"><table class="period-table"><thead><tr>';
                html += '<th style="width:170px;">Time</th>';
                html += '<th>Class &amp; Section</th>';
                html += '<th>Subject</th>';
                html += '<th style="width:110px; text-align:center;">Room</th>';
                if (!forPrint) {
                    html += '<th class="col-action" style="width:170px; text-align:right;">Action</th>';
                }
                html += '</tr></thead><tbody>';

                g.periods.forEach(function(p) {
                    var s = p.slot;
                    var secText = s.section_name ? ' (' + tsEsc(s.section_name) + ')' : '';
                    var subjText = (s.subject_id === 0 && !s.subject_name) ? 'Break / Tiffin' : (s.subject_name || 'N/A');
                    html += '<tr>';
                    html += '<td><span class="time-badge"><i class="fa-regular fa-clock" style="color:#64748b;"></i> ' + tsEsc(tsFormatTime(s.start_time) + ' – ' + tsFormatTime(s.end_time)) + '</span></td>';
                    html += '<td><span class="class-sec-badge"><i class="fa-solid fa-graduation-cap" style="color:#f59e0b;"></i> ' + tsEsc(s.class_name || 'TBA') + secText + '</span></td>';
                    html += '<td><span class="subject-tag"><i class="fa-solid fa-book-open"></i> ' + tsEsc(subjText) + '</span></td>';
                    html += '<td style="text-align:center;"><span class="room-pill">' + tsEsc(s.room_no || 'TBA') + '</span></td>';
                    if (!forPrint) {
                        html += '<td class="col-action" style="text-align:right; white-space:nowrap;">';
                        html += '<button type="button" class="btn-slot-edit" onclick="tsEditSlot(' + s.id + ')" title="Edit ' + tsEsc(s.day) + ' period"><i class="fa-solid fa-pencil"></i> Edit</button> ';
                        html += '<button type="button" class="btn-slot-delete" onclick="tsDeleteSlot(' + s.id + ')" title="Delete ' + tsEsc(s.day) + ' period"><i class="fa-regular fa-trash-can"></i> Delete</button>';
                        if (g.isSame) {
                            html += '<div class="same-days-hint">Edits ' + tsEsc(TS_DAY_SHORT[s.day] || s.day) + ' slot</div>';
                        }
                        html += '</td>';
                    }
                    html += '</tr>';
                });

                html += '</tbody></table></div></div>';
            });
            return html;
        }

        function onToggleSameRoutine() {
            var cb = document.getElementById('groupSameDaysToggle');
            var wrap = document.getElementById('sameRoutineToggleWrap');
            if (wrap && cb) wrap.classList.toggle('is-on', cb.checked);
            renderTeacherRoster();
        }

        function toggleTeacherCard(key) {
            TS_EXPANDED[key] = !TS_EXPANDED[key];
            var card = document.querySelector('.teacher-card[data-key="' + CSS.escape(key) + '"]');
            if (card) card.classList.toggle('is-open', !!TS_EXPANDED[key]);
        }

        function expandAllTeachers(open) {
            document.querySelectorAll('#teacherRosterList .teacher-card').forEach(function(card) {
                var key = card.getAttribute('data-key');
                TS_EXPANDED[key] = !!open;
                card.classList.toggle('is-open', !!open);
            });
        }

        function getFilteredTeachers() {
            var query = (document.getElementById('teacherSearchInput').value || '').toLowerCase().trim();
            var dayVal = document.getElementById('teacherDayFilter').value || '';
            var classVal = document.getElementById('teacherClassFilter').value || '';

            var out = [];
            TS_TEACHERS.forEach(function(t) {
                if (query) {
                    var hay = (t.name + ' ' + t.designation + ' ' + (t.employee_id || '')).toLowerCase();
                    if (hay.indexOf(query) === -1) return;
                }
                var slots = t.slots.filter(function(s) {
                    if (dayVal && s.day !== dayVal) return false;
                    if (classVal && String(s.class_id) !== String(classVal)) return false;
                    return true;
                });
                if (!slots.length) return;
                out.push({
                    key: t.key,
                    name: t.name,
                    designation: t.designation,
                    employee_id: t.employee_id,
                    totalWeekly: t.slots.length,
                    slots: slots
                });
            });
            return out;
        }

        function renderTeacherRoster() {
            TS_SLOT_MAP = {};
            TS_TEACHERS.forEach(function(t) {
                t.slots.forEach(function(s) { TS_SLOT_MAP[s.id] = s; });
            });

            var listEl = document.getElementById('teacherRosterList');
            var countPill = document.getElementById('rosterCountPill');
            var dayVal = document.getElementById('teacherDayFilter').value || '';
            var collapseSame = !!(document.getElementById('groupSameDaysToggle') && document.getElementById('groupSameDaysToggle').checked) && !dayVal;

            var filtered = getFilteredTeachers();
            if (countPill) {
                countPill.textContent = filtered.length + ' teacher' + (filtered.length === 1 ? '' : 's') + ' shown';
            }

            if (!TS_TEACHERS.length) {
                listEl.innerHTML = '<div class="empty-state">' +
                    '<div class="empty-icon"><i class="fa-solid fa-user-clock"></i></div>' +
                    '<h4 style="font-size:16px; font-weight:800; color:#1e293b; margin:0 0 6px 0;">No Teacher Schedules Configured Yet</h4>' +
                    '<p style="font-size:13px; color:#64748b; margin:0 0 16px 0;">Start assigning teaching routines to instructors above.</p>' +
                    '<button type="button" class="btn-add-schedule" onclick="openScheduleModal()"><i class="fa-solid fa-plus"></i> Assign Teacher Duty</button>' +
                    '</div>';
                return;
            }

            if (!filtered.length) {
                listEl.innerHTML = '<div class="empty-state">' +
                    '<div class="empty-icon"><i class="fa-solid fa-magnifying-glass"></i></div>' +
                    '<h4 style="font-size:15px; font-weight:800; color:#1e293b; margin:0 0 6px 0;">No Matching Teachers Found</h4>' +
                    '<p style="font-size:13px; color:#64748b; margin:0;">Try changing the search name, day, or class filter.</p>' +
                    '</div>';
                return;
            }

            var html = '';
            filtered.forEach(function(t) {
                var dayGroups = tsBuildDayGroups(t.slots, collapseSame);
                var activeDays = {};
                t.slots.forEach(function(s) { activeDays[s.day] = true; });
                var dayNum = Object.keys(activeDays).length;
                var isOpen = !!TS_EXPANDED[t.key];
                var safeKey = tsEsc(t.key);
                var showingFiltered = (t.slots.length !== t.totalWeekly);

                html += '<div class="teacher-card' + (isOpen ? ' is-open' : '') + '" data-key="' + safeKey + '">';
                html += '<div class="teacher-card-head" onclick="toggleTeacherCard(\'' + safeKey + '\')">';

                html += '<div class="teacher-identity">';
                html += '<div class="teacher-avatar">' + tsEsc(tsInitials(t.name)) + '</div>';
                html += '<div class="teacher-meta">';
                html += '<div class="teacher-name-row">';
                html += '<span class="teacher-name-text">' + tsEsc(t.name) + '</span>';
                html += '<span class="teacher-desig-badge"><i class="fa-solid fa-id-badge" style="color:#f59e0b;"></i> ' + tsEsc(t.designation) + '</span>';
                html += '</div>';
                html += '<div class="teacher-sub-info">';
                html += '<span><i class="fa-regular fa-calendar-days"></i> ' + dayNum + ' active day' + (dayNum === 1 ? '' : 's') + '</span>';
                if (t.employee_id) {
                    html += '<span><i class="fa-solid fa-hashtag"></i> ID: ' + tsEsc(t.employee_id) + '</span>';
                }
                if (collapseSame && dayGroups.some(function(g) { return g.isSame; })) {
                    html += '<span style="color:#15803d; font-weight:700;"><i class="fa-solid fa-layer-group"></i> Same days grouped</span>';
                }
                html += '</div>';
                html += '</div></div>';

                html += '<div class="teacher-head-right">';
                html += '<span class="weekly-load-pill"><i class="fa-solid fa-clock"></i> ' + (showingFiltered ? (t.slots.length + ' / ' + t.totalWeekly) : t.totalWeekly) + ' class' + (t.totalWeekly === 1 ? '' : 'es') + ' / week</span>';
                html += '<button type="button" class="btn-card-action" onclick="event.stopPropagation(); printSingleTeacher(\'' + safeKey + '\');" title="Print this teacher\'s schedule"><i class="fa-solid fa-print"></i> Print</button>';
                html += '<button type="button" class="btn-card-action" onclick="event.stopPropagation(); exportTeacherCsv(\'' + safeKey + '\');" title="Export CSV"><i class="fa-solid fa-file-csv"></i> Export</button>';
                html += '<button type="button" class="btn-expand-chevron" onclick="event.stopPropagation(); toggleTeacherCard(\'' + safeKey + '\');" title="Expand / Collapse"><i class="fa-solid fa-chevron-down"></i></button>';
                html += '</div></div>';

                html += '<div class="teacher-card-body">' + tsRenderDayGroupsHtml(dayGroups, false) + '</div>';
                html += '</div>';
            });

            listEl.innerHTML = html;
        }

        function findTeacherByKey(key) {
            for (var i = 0; i < TS_TEACHERS.length; i++) {
                if (TS_TEACHERS[i].key === key) return TS_TEACHERS[i];
            }
            return null;
        }

        function printSingleTeacher(key) {
            var t = findTeacherByKey(key);
            if (!t) return;
            var collapseSame = !!(document.getElementById('groupSameDaysToggle') && document.getElementById('groupSameDaysToggle').checked);
            var dayGroups = tsBuildDayGroups(t.slots, collapseSame);

            var root = document.getElementById('singleTeacherPrintRoot');
            root.innerHTML = '<div class="st-print-header">' +
                '<h2>' + tsEsc(TS_INST_NAME) + '</h2>' +
                '<div class="st-meta">' + tsEsc(t.name) + ' &mdash; ' + tsEsc(t.designation) + ' &bull; ' + t.slots.length + ' classes / week</div>' +
                '<div class="st-sub">Individual Teacher Weekly Schedule &bull; Printed on ' + tsEsc(new Date().toLocaleString()) + '</div>' +
                '</div>' +
                tsRenderDayGroupsHtml(dayGroups, true);

            document.body.classList.add('printing-single-teacher');
            window.print();
            setTimeout(function() {
                document.body.classList.remove('printing-single-teacher');
                root.innerHTML = '';
            }, 300);
        }

        function printAllSchedules() {
            document.body.classList.remove('printing-single-teacher');
            window.print();
        }

        function csvCell(v) {
            var s = String(v == null ? '' : v);
            if (/[",\n\r]/.test(s)) return '"' + s.replace(/"/g, '""') + '"';
            return s;
        }

        function exportTeacherCsv(key) {
            var t = findTeacherByKey(key);
            if (!t) return;
            var sorted = t.slots.slice().sort(function(a, b) {
                var da = TS_DAY_ORDER.indexOf(a.day);
                var db = TS_DAY_ORDER.indexOf(b.day);
                if (da !== db) return da - db;
                return tsTimeToMin(a.start_time) - tsTimeToMin(b.start_time);
            });
            var lines = [['Teacher', 'Designation', 'Day', 'Start Time', 'End Time', 'Class', 'Section', 'Subject', 'Room'].map(csvCell).join(',')];
            sorted.forEach(function(s) {
                lines.push([
                    t.name, t.designation, s.day,
                    tsFormatTime(s.start_time), tsFormatTime(s.end_time),
                    s.class_name, s.section_name, s.subject_name || 'Break / Tiffin', s.room_no || 'TBA'
                ].map(csvCell).join(','));
            });
            var blob = new Blob(['\uFEFF' + lines.join('\r\n')], { type: 'text/csv;charset=utf-8;' });
            var url = URL.createObjectURL(blob);
            var a = document.createElement('a');
            a.href = url;
            a.download = t.name.toLowerCase().replace(/[^a-z0-9]+/g, '_') + '_schedule.csv';
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            setTimeout(function() { URL.revokeObjectURL(url); }, 1000);
        }

        function tsEditSlot(id) {
            var s = TS_SLOT_MAP[id];
            if (!s) return;
            openEditTeacherScheduleModal(s);
        }

        function tsDeleteSlot(id) {
            if (!confirm('Are you sure you want to delete this teacher duty slot?')) return;
            document.getElementById('deleteSlotId').value = id;
            document.getElementById('deleteSlotForm').submit();
        }

        window.addEventListener('afterprint', function() {
            document.body.classList.remove('printing-single-teacher');
        });

        function openScheduleModal() {
            document.getElementById('tsModalAction').value = 'add';
            document.getElementById('tsModalId').value = '';
            document.querySelector('#modalSchedule .modal-title-custom').innerHTML = '<i class="fa-solid fa-chalkboard-user" style="color: #f59e0b;"></i> Assign Teacher Schedule';
            document.getElementById('tsModalSubmit').innerHTML = '<i class="fa-solid fa-check"></i> Save Assignment';
            document.getElementById('tsModalTeacher').value = '';
            document.getElementById('tsModalDay').value = 'Saturday';
            document.getElementById('modalTeacherClassSelect').value = '';
            document.getElementById('modalTeacherSectionSelect').value = '';
            document.getElementById('modalTeacherSubjectSelect').value = '';
            document.getElementById('tsModalStart').value = '09:00';
            document.getElementById('tsModalEnd').value = '09:45';
            document.getElementById('tsModalRoom').value = '';
            filterSectionOptions('modalTeacherClassSelect', 'modalTeacherSectionSelect', 'modalTeacherSubjectSelect');
            document.getElementById('modalSchedule').classList.add('active');
        }

        function openEditTeacherScheduleModal(ts) {
            document.getElementById('tsModalAction').value = 'edit';
            document.getElementById('tsModalId').value = ts.id || '';
            document.querySelector('#modalSchedule .modal-title-custom').innerHTML = '<i class="fa-solid fa-pencil" style="color: #f59e0b;"></i> Edit Teacher Schedule';
            document.getElementById('tsModalSubmit').innerHTML = '<i class="fa-solid fa-check"></i> Update Assignment';
            var teacherSel = document.getElementById('tsModalTeacher');
            teacherSel.value = ts.teacher_name || '';
            if (teacherSel.tagName === 'SELECT' && !teacherSel.value && ts.teacher_name) {
                var opt = document.createElement('option');
                opt.value = ts.teacher_name;
                opt.textContent = ts.teacher_name;
                teacherSel.appendChild(opt);
                teacherSel.value = ts.teacher_name;
            }
            document.getElementById('tsModalDay').value = ts.day || 'Saturday';
            document.getElementById('modalTeacherClassSelect').value = ts.class_id || '';
            filterSectionOptions('modalTeacherClassSelect', 'modalTeacherSectionSelect', 'modalTeacherSubjectSelect');
            document.getElementById('modalTeacherSectionSelect').value = ts.section_id || '';
            document.getElementById('modalTeacherSubjectSelect').value = ts.subject_id || '';
            document.getElementById('tsModalStart').value = (ts.start_time || '09:00').substring(0, 5);
            document.getElementById('tsModalEnd').value = (ts.end_time || '09:45').substring(0, 5);
            document.getElementById('tsModalRoom').value = ts.room_no || '';
            document.getElementById('modalSchedule').classList.add('active');
        }

        function closeScheduleModal() {
            document.getElementById('modalSchedule').classList.remove('active');
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeScheduleModal();
        });

        window.addEventListener('click', function(e) {
            var ms = document.getElementById('modalSchedule');
            if (e.target === ms) closeScheduleModal();
        });

        function filterSectionOptions(classSelectId, sectionSelectId, subjectSelectId) {
            var classSelect = document.getElementById(classSelectId);
            var sectionSelect = document.getElementById(sectionSelectId);
            var subjectSelect = document.getElementById(subjectSelectId);
            if (!classSelect) return;

            var selectedClassId = classSelect.value;

            if (sectionSelect) {
                sectionSelect.querySelectorAll('option').forEach(function(opt) {
                    var cId = opt.getAttribute('data-class');
                    opt.style.display = (!cId || !selectedClassId || cId === selectedClassId) ? '' : 'none';
                });
            }

            if (subjectSelect) {
                subjectSelect.querySelectorAll('option').forEach(function(opt) {
                    var cId = opt.getAttribute('data-class');
                    opt.style.display = (!cId || !selectedClassId || cId === selectedClassId) ? '' : 'none';
                });
            }
        }

        document.addEventListener('DOMContentLoaded', renderTeacherRoster);
    </script>
</body>
</html>
