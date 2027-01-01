<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Class Schedule Routine', 'institution' => $institution)); ?>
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
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn-add-schedule {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #ffffff;
            border: none;
            padding: 10px 22px;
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

        .btn-print-routine {
            background: #ffffff;
            color: var(--brand-dark);
            border: 1px solid var(--border-soft);
            padding: 10px 18px;
            border-radius: var(--radius-md);
            font-weight: 700;
            font-size: 13.5px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s ease;
        }

        .btn-print-routine:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
        }

        /* KPI Metric Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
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
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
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

        /* Quick Form Card */
        .quick-form-card {
            background: var(--card-bg);
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-card);
            padding: 22px 24px;
            margin-bottom: 24px;
        }

        .quick-form-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
        }

        .quick-form-title {
            font-size: 16px;
            font-weight: 800;
            color: var(--brand-dark);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 16px;
            align-items: end;
        }

        .form-group-custom {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .form-label {
            font-size: 12px;
            font-weight: 700;
            color: var(--text-heading);
            margin: 0;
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
            transition: all 0.2s ease;
            box-sizing: border-box;
        }

        .form-control-custom:focus {
            outline: none;
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
        }

        /* Schedule Content Card */
        .content-card {
            background: var(--card-bg);
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-soft);
            box-shadow: var(--shadow-card);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .content-card-header {
            padding: 18px 24px;
            border-bottom: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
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
            gap: 12px;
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
        }

        .search-box-wrap {
            position: relative;
            min-width: 220px;
        }

        .search-box-wrap i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 13px;
        }

        .search-input {
            width: 100%;
            padding: 8px 14px 8px 36px;
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-md);
            font-size: 13px;
            outline: none;
            transition: all 0.2s ease;
            box-sizing: border-box;
        }

        .search-input:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
        }

        /* Routine Table */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        .schedule-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .schedule-table th {
            background: #f8fafc;
            color: #475569;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 14px 20px;
            border-bottom: 1px solid var(--border-soft);
            white-space: nowrap;
        }

        .schedule-table td {
            padding: 15px 20px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 13.5px;
            color: var(--brand-dark);
            vertical-align: middle;
        }

        .schedule-table tr:hover {
            background-color: #fafbfc;
        }

        .day-pill {
            display: inline-block;
            font-weight: 800;
            font-size: 12px;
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

        .time-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-weight: 800;
            color: #1e293b;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 4px 10px;
            border-radius: 8px;
            font-size: 13px;
        }

        .class-sec-badge {
            font-weight: 800;
            color: var(--brand-dark);
            display: inline-flex;
            align-items: center;
            gap: 6px;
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
            padding: 3px 8px;
            border-radius: 6px;
        }

        .teacher-box {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #475569;
            font-weight: 600;
            font-size: 13px;
        }

        .btn-schedule-delete {
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fee2e2;
            padding: 6px 12px;
            border-radius: var(--radius-md);
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: all 0.2s ease;
        }

        .btn-schedule-delete:hover {
            background: #fee2e2;
            border-color: #fca5a5;
            color: #b91c1c;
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
            transition: all 0.15s ease;
        }

        .modal-close-btn:hover {
            background: #e2e8f0;
            color: var(--brand-dark);
        }

        .modal-body-custom {
            padding: 24px;
        }

        .modal-footer-custom {
            padding: 16px 24px;
            background: #f8fafc;
            border-top: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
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

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideUp {
            from { transform: translateY(20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .empty-state {
            padding: 50px 20px;
            text-align: center;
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

        .print-header-only { display: none; }

        /* ===== Bulk Routine Builder Modal ===== */
        .modal-box.modal-box-wide {
            max-width: 1120px;
        }

        .bulk-modal-body {
            padding: 20px 24px;
            max-height: calc(100vh - 210px);
            overflow-y: auto;
        }

        .bulk-section-label {
            font-size: 11.5px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #94a3b8;
            margin: 0 0 10px 0;
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .bulk-top-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 16px;
            margin-bottom: 18px;
        }

        .bulk-card {
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-md);
            padding: 14px 16px;
            background: #ffffff;
        }

        .day-chip-wrap, .sec-chip-wrap {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
        }

        .chip-toggle {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 999px;
            border: 1px solid var(--border-soft);
            background: #ffffff;
            font-size: 12.5px;
            font-weight: 700;
            color: #475569;
            cursor: pointer;
            transition: all 0.15s ease;
            user-select: none;
        }

        .chip-toggle input { display: none; }

        .chip-toggle.on {
            background: #fffbeb;
            border-color: #f59e0b;
            color: #b45309;
            box-shadow: 0 2px 8px rgba(245, 158, 11, 0.18);
        }

        .bulk-toolbar {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            padding: 12px 14px;
            background: #f8fafc;
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-md);
            margin-bottom: 14px;
        }

        .bulk-toolbar .tb-label {
            font-size: 12px;
            font-weight: 800;
            color: #475569;
            margin-right: 2px;
        }

        .bulk-toolbar select, .bulk-toolbar input[type="time"] {
            height: 34px;
            padding: 4px 10px;
            border: 1px solid var(--border-soft);
            border-radius: 8px;
            font-size: 12.5px;
            background: #ffffff;
            color: var(--brand-dark);
            outline: none;
        }

        .btn-mini {
            height: 34px;
            padding: 0 12px;
            border-radius: 8px;
            border: 1px solid var(--border-soft);
            background: #ffffff;
            color: #334155;
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.15s ease;
        }

        .btn-mini:hover { background: #f1f5f9; }

        .btn-mini-amber {
            background: #fffbeb;
            border-color: #fde68a;
            color: #b45309;
        }

        .btn-mini-amber:hover { background: #fef3c7; }

        .btn-mini-emerald {
            background: #ecfdf5;
            border-color: #a7f3d0;
            color: #047857;
        }

        .btn-mini-emerald:hover { background: #d1fae5; }

        .bulk-rows-wrap {
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-md);
            overflow: hidden;
        }

        .bulk-row {
            display: grid;
            grid-template-columns: 34px 1.5fr 110px 110px 1.4fr 120px 40px;
            gap: 10px;
            align-items: center;
            padding: 9px 12px;
            border-bottom: 1px solid #f1f5f9;
            background: #ffffff;
        }

        .bulk-row:last-child { border-bottom: none; }

        .bulk-row.row-head {
            background: #f8fafc;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #64748b;
            padding: 10px 12px;
        }

        .bulk-row.is-break {
            background: #f0fdf4;
        }

        .bulk-row input, .bulk-row select {
            width: 100%;
            height: 36px;
            padding: 4px 9px;
            border: 1px solid var(--border-soft);
            border-radius: 8px;
            font-size: 12.5px;
            color: var(--brand-dark);
            background: #ffffff;
            box-sizing: border-box;
            outline: none;
        }

        .bulk-row input:focus, .bulk-row select:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.13);
        }

        .bulk-row .row-idx {
            font-size: 12px;
            font-weight: 800;
            color: #94a3b8;
            text-align: center;
        }

        .btn-row-del {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: 1px solid #fee2e2;
            background: #fef2f2;
            color: #dc2626;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
        }

        .btn-row-del:hover { background: #fee2e2; }

        .conflict-box {
            display: none;
            margin-top: 14px;
            padding: 12px 16px;
            border-radius: var(--radius-md);
            background: #fffbeb;
            border: 1px solid #fde68a;
            color: #92400e;
            font-size: 12.5px;
            font-weight: 600;
            line-height: 1.6;
        }

        .conflict-box.show { display: block; }

        .conflict-box ul { margin: 6px 0 0 0; padding-left: 18px; }

        .bulk-summary {
            font-size: 12.5px;
            font-weight: 700;
            color: #475569;
        }

        .bulk-summary b { color: #b45309; }

        @media (max-width: 900px) {
            .bulk-row { grid-template-columns: 30px 1fr 1fr 40px; }
            .bulk-row .col-teacher, .bulk-row .col-room { grid-column: span 2; }
            .bulk-row.row-head { display: none; }
        }

        @media print {
            @page { size: A4 landscape; margin: 12mm; }
            .sidebar, .top-header, .inst-footer, .sidebar-backdrop,
            .page-header-wrap, .stats-grid, .quick-form-card, .header-filter-tools,
            .btn-schedule-delete, .no-print, .content-card-header p,
            .schedule-table th.col-check, .schedule-table td.col-check,
            .schedule-table th.col-action, .schedule-table td.col-action {
                display: none !important;
            }
            html, body, .main-wrapper, .content-container {
                margin: 0 !important;
                padding: 0 !important;
                width: 100% !important;
                max-width: 100% !important;
                background: #ffffff !important;
            }
            .print-header-only {
                display: block !important;
                text-align: center;
                padding-bottom: 10px;
                margin-bottom: 12px;
                border-bottom: 2px solid #0f172a;
            }
            .print-header-only h2 { margin: 0 0 3px; font-size: 20px; color: #0f172a; }
            .print-header-only p { margin: 0; font-size: 12px; color: #475569; }
            .content-card { border: none !important; box-shadow: none !important; margin: 0 !important; }
            .content-card-header { padding: 4px 0 10px !important; border-bottom: none !important; }
            .schedule-table { width: 100% !important; border-collapse: collapse !important; }
            .schedule-table th, .schedule-table td {
                border: 1px solid #94a3b8 !important;
                padding: 7px 10px !important;
                font-size: 12px !important;
                color: #0f172a !important;
            }
            .schedule-table th { background: #f1f5f9 !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .day-pill, .time-badge, .room-pill {
                border: none !important;
                background: transparent !important;
                padding: 0 !important;
                color: #0f172a !important;
            }
            tr { page-break-inside: avoid; }
        }
    </style>
</head>
<body class="dashboard-body">
    <?php $this->load->view('institution/includes/sidebar'); ?>
    <div class="main-wrapper">
        <?php $this->load->view('institution/includes/header'); ?>
        <main class="content-container">

            <!-- Top Header -->
            <div class="page-header-wrap">
                <div>
                    <h1 class="page-title">
                        <i class="fa-solid fa-calendar-week" style="color: #f59e0b;"></i>
                        Class Schedule (Routine)
                    </h1>
                    <p class="page-subtitle">Configure weekly period routines, time durations, assigned teachers, and classroom allocations per grade division.</p>
                </div>
                <div class="header-actions">
                    <a href="<?php echo site_url('institution/bulk_class_schedule'); ?>" class="btn-print-routine" style="text-decoration:none;">
                        <i class="fa-solid fa-table-list"></i> Bulk Editor (All Classes)
                    </a>
                    <button type="button" class="btn-print-routine" onclick="window.print()">
                        <i class="fa-solid fa-print"></i> Print Routine
                    </button>
                    <button type="button" class="btn-add-schedule" onclick="openBulkRoutineModal()">
                        <i class="fa-solid fa-plus-circle"></i> Add Full Day Routine
                    </button>
                </div>
            </div>

            <!-- Flash Notifications -->
            <?php if (!empty($success)): ?>
                <div style="background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; padding: 14px 20px; border-radius: var(--radius-md); margin-bottom: 22px; font-weight: 700; display: flex; align-items: center; gap: 10px; box-shadow: 0 2px 8px rgba(16, 185, 129, 0.1);">
                    <i class="fa-solid fa-circle-check" style="font-size: 18px; color: #10b981;"></i>
                    <span><?php echo html_escape($success); ?></span>
                </div>
            <?php endif; ?>

            <?php if (!empty($error)): ?>
                <div style="background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; padding: 14px 20px; border-radius: var(--radius-md); margin-bottom: 22px; font-weight: 700; display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-triangle-exclamation" style="font-size: 18px; color: #ef4444;"></i>
                    <span><?php echo html_escape($error); ?></span>
                </div>
            <?php endif; ?>

            <!-- Calculated KPI Metrics -->
            <?php
            $total_slots = !empty($schedules) ? count($schedules) : 0;
            $active_days_set = array();
            $assigned_teachers_set = array();
            $rooms_set = array();
            if (!empty($schedules)) {
                foreach ($schedules as $sc) {
                    if (!empty($sc->day)) $active_days_set[$sc->day] = true;
                    if (!empty($sc->teacher_name)) $assigned_teachers_set[$sc->teacher_name] = true;
                    if (!empty($sc->room_no)) $rooms_set[$sc->room_no] = true;
                }
            }
            ?>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon stat-icon-amber">
                        <i class="fa-solid fa-calendar-days"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo number_format($total_slots); ?></div>
                        <div class="stat-label">Total Routine Slots</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-emerald">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo count($active_days_set); ?> Days</div>
                        <div class="stat-label">Active School Days</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-blue">
                        <i class="fa-solid fa-chalkboard-user"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo count($assigned_teachers_set); ?></div>
                        <div class="stat-label">Allocated Teachers</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-purple">
                        <i class="fa-solid fa-door-open"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo count($rooms_set); ?></div>
                        <div class="stat-label">Classrooms in Use</div>
                    </div>
                </div>
            </div>


            <!-- Print-only Clean Header -->
            <div class="print-header-only">
                <h2><?php echo html_escape((string)($institution->school_name ?? 'Institution')); ?></h2>
                <p>Weekly Class Schedule (Routine) &bull; Printed on <?php echo date('d M, Y'); ?></p>
            </div>

            <!-- Schedule Overview Table Card -->
            <div class="content-card">
                <div class="content-card-header">
                    <div class="card-title-group">
                        <h3>
                            <i class="fa-solid fa-list-check" style="color: #f59e0b;"></i>
                            Weekly Class Routine Directory
                        </h3>
                        <p>Complete schedule filtered by day, grade class, and period timings</p>
                    </div>
                    <div class="header-filter-tools">
                        <form action="<?php echo site_url('institution/class_schedule'); ?>" method="POST" id="bulkDeleteScheduleForm" class="no-print" style="display:none; align-items:center; gap:8px;" onsubmit="return confirm('Delete selected routine periods? Matching Teacher Schedule entries will also be removed.');">
                            <input type="hidden" name="action" value="bulk_delete">
                            <div id="bulkScheduleIdsContainer"></div>
                            <span id="bulkScheduleCount" style="font-size:12px; font-weight:700; color:#dc2626;">0 selected</span>
                            <button type="submit" style="background:#dc2626; color:#fff; border:none; padding:8px 14px; border-radius:var(--radius-md); font-size:12.5px; font-weight:700; cursor:pointer; display:inline-flex; align-items:center; gap:6px;">
                                <i class="fa-regular fa-trash-can"></i> Delete Selected
                            </button>
                        </form>
                        <select id="dayFilterSelect" class="filter-select" onchange="filterSchedules()">
                            <option value="">All Days</option>
                            <option value="sunday">Sunday</option>
                            <option value="monday">Monday</option>
                            <option value="tuesday">Tuesday</option>
                            <option value="wednesday">Wednesday</option>
                            <option value="thursday">Thursday</option>
                            <option value="friday">Friday</option>
                            <option value="saturday">Saturday</option>
                        </select>
                        <select id="classFilterSelect" class="filter-select" onchange="filterSchedules()">
                            <option value="">All Classes</option>
                            <?php if (!empty($classes)): ?>
                                <?php foreach ($classes as $c): ?>
                                    <option value="<?php echo strtolower(html_escape((string)($c->name ?? ''))); ?>"><?php echo html_escape((string)($c->name ?? '')); ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                        <div class="search-box-wrap">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="text" id="scheduleSearchInput" class="search-input" placeholder="Search teacher, room, subject..." onkeyup="filterSchedules()">
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="schedule-table" id="scheduleTable">
                        <thead>
                            <tr>
                                <th class="col-check" style="width: 42px; text-align: center;">
                                    <input type="checkbox" id="selectAllSchedules" onchange="toggleSelectAllSchedules(this)" style="width:15px; height:15px; cursor:pointer;">
                                </th>
                                <th style="width: 50px; text-align: center;">#</th>
                                <th style="width: 110px;">Day</th>
                                <th style="width: 170px;">Period Time</th>
                                <th>Class & Section</th>
                                <th>Subject</th>
                                <th style="text-align: center;">Room</th>
                                <th>Teacher In-Charge</th>
                                <th class="col-action" style="text-align: right; width: 110px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($schedules)): ?>
                                <?php foreach ($schedules as $idx => $sc): ?>
                                    <?php 
                                    $day_lower = strtolower((string)($sc->day ?? '')); 
                                    ?>
                                    <tr class="schedule-row-item" 
                                        data-day="<?php echo $day_lower; ?>"
                                        data-class="<?php echo strtolower(html_escape((string)($sc->class_name ?? ''))); ?>"
                                        data-name="<?php echo strtolower(html_escape($sc->class_name . ' ' . $sc->section_name . ' ' . $sc->subject_name . ' ' . $sc->teacher_name . ' ' . $sc->room_no)); ?>">
                                        <td class="col-check" style="text-align: center;">
                                            <input type="checkbox" class="schedule-row-check" value="<?php echo $sc->id; ?>" onchange="updateBulkScheduleBar()" style="width:15px; height:15px; cursor:pointer;">
                                        </td>
                                        <td style="text-align: center; color: #94a3b8; font-weight: 700;">
                                            <?php echo $idx + 1; ?>
                                        </td>
                                        <td>
                                            <span class="day-pill day-<?php echo $day_lower; ?>">
                                                <?php echo html_escape((string)($sc->day ?? '')); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="time-badge">
                                                <i class="fa-regular fa-clock" style="color: #64748b;"></i>
                                                <?php echo date('h:i A', strtotime($sc->start_time)) . ' - ' . date('h:i A', strtotime($sc->end_time)); ?>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="class-sec-badge">
                                                <i class="fa-solid fa-graduation-cap" style="color: #f59e0b;"></i>
                                                <span><?php echo html_escape($sc->class_name . ' (' . $sc->section_name . ')'); ?></span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="subject-tag">
                                                <i class="fa-solid fa-book-open"></i>
                                                <span><?php echo html_escape((string)($sc->subject_name ?? '')); ?></span>
                                            </div>
                                        </td>
                                        <td style="text-align: center;">
                                            <span class="room-pill">
                                                <?php echo html_escape($sc->room_no ?: 'TBA'); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="teacher-box">
                                                <i class="fa-solid fa-user-tie"></i>
                                                <span><?php echo html_escape($sc->teacher_name ?: 'Not Assigned'); ?></span>
                                            </div>
                                        </td>
                                        <td class="col-action" style="text-align: right; white-space: nowrap;">
                                            <button type="button" class="btn-schedule-delete" style="background:#eff6ff; color:#1d4ed8; border-color:#bfdbfe; margin-right:4px;" onclick='openBulkEditRoutine(<?php echo json_encode($sc, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP); ?>)'>
                                                <i class="fa-solid fa-pencil"></i> Edit
                                            </button>
                                            <form action="<?php echo site_url('institution/class_schedule'); ?>" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this routine slot?');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?php echo $sc->id; ?>">
                                                <button type="submit" class="btn-schedule-delete">
                                                    <i class="fa-regular fa-trash-can"></i> Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="9">
                                        <div class="empty-state">
                                            <div class="empty-icon">
                                                <i class="fa-solid fa-calendar-xmark"></i>
                                            </div>
                                            <h4 style="font-size: 16px; font-weight: 800; color: #1e293b; margin: 0 0 6px 0;">No Schedule Slots Configured Yet</h4>
                                            <p style="font-size: 13px; color: #64748b; margin: 0 0 16px 0;">Create your first weekly period routine entry above.</p>
                                            <button type="button" class="btn-add-schedule" onclick="openBulkRoutineModal()">
                                                <i class="fa-solid fa-plus"></i> Add Full Day Routine
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>

    <!-- Modal: Add Routine Slot -->
    <div class="modal-overlay" id="modalSchedule">
        <div class="modal-box">
            <div class="modal-header-custom">
                <h3 class="modal-title-custom">
                    <i class="fa-solid fa-calendar-plus" style="color: #f59e0b;"></i>
                    Add Class Routine Slot
                </h3>
                <button type="button" class="modal-close-btn" onclick="closeScheduleModal()">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <form action="<?php echo site_url('institution/class_schedule'); ?>" method="POST">
                <input type="hidden" name="action" id="csModalAction" value="add">
                <input type="hidden" name="id" id="csModalId" value="">
                <div class="modal-body-custom">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
                        <div>
                            <label class="form-label">Class *</label>
                            <select name="class_id" id="modalClassSelect" class="form-control-custom" required onchange="filterSectionOptions('modalClassSelect', 'modalSectionSelect', 'modalSubjectSelect')">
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
                            <select name="section_id" id="modalSectionSelect" class="form-control-custom" required>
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
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
                        <div>
                            <label class="form-label">Subject *</label>
                            <select name="subject_id" id="modalSubjectSelect" class="form-control-custom" required>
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
                        <div>
                            <label class="form-label">Day of Week *</label>
                            <select name="day" id="csModalDay" class="form-control-custom" required>
                                <option value="Sunday">Sunday</option>
                                <option value="Monday">Monday</option>
                                <option value="Tuesday">Tuesday</option>
                                <option value="Wednesday">Wednesday</option>
                                <option value="Thursday">Thursday</option>
                                <option value="Saturday">Saturday</option>
                                <option value="Friday">Friday</option>
                            </select>
                        </div>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
                        <div>
                            <label class="form-label">Start Time *</label>
                            <input type="time" name="start_time" id="csModalStart" class="form-control-custom" required value="09:00">
                        </div>
                        <div>
                            <label class="form-label">End Time *</label>
                            <input type="time" name="end_time" id="csModalEnd" class="form-control-custom" required value="09:45">
                        </div>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 6px;">
                        <div>
                            <label class="form-label">Room Number</label>
                            <input type="text" name="room_no" id="csModalRoom" class="form-control-custom" placeholder="e.g. Room 201">
                        </div>
                        <div>
                            <label class="form-label">Assigned Teacher *</label>
                            <?php if (!empty($teachers)): ?>
                                <select name="teacher_name" id="csModalTeacher" class="form-control-custom" required>
                                    <option value="">-- Choose Teacher --</option>
                                    <?php foreach ($teachers as $t): ?>
                                        <?php $tname = trim($t->first_name . ' ' . $t->last_name); ?>
                                        <option value="<?php echo html_escape($tname); ?>">
                                            <?php echo html_escape($tname); ?>
                                            <?php if (!empty($t->employee_id)): ?> (ID: <?php echo html_escape((string)($t->employee_id ?? '')); ?>)<?php endif; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            <?php else: ?>
                                <input type="text" name="teacher_name" id="csModalTeacher" class="form-control-custom" required placeholder="Enter Teacher Name">
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="modal-footer-custom">
                    <button type="button" class="btn-cancel-modal" onclick="closeScheduleModal()">Cancel</button>
                    <button type="submit" class="btn-add-schedule" id="csModalSubmit">
                        <i class="fa-solid fa-check"></i> Create Routine Slot
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal: Bulk Routine Builder (whole-day, multi-day, multi-section) -->
    <div class="modal-overlay" id="modalBulkRoutine">
        <div class="modal-box modal-box-wide">
            <div class="modal-header-custom">
                <h3 class="modal-title-custom" id="bulkModalTitle">
                    <i class="fa-solid fa-calendar-plus" style="color: #f59e0b;"></i>
                    Build Full Day Routine
                </h3>
                <button type="button" class="modal-close-btn" onclick="closeBulkRoutineModal()">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <form action="<?php echo site_url('institution/class_schedule'); ?>" method="POST" id="bulkRoutineForm" onsubmit="return submitBulkRoutine();">
                <input type="hidden" name="action" id="bulkFormAction" value="bulk_save">
                <input type="hidden" name="class_id" id="bulkClassHidden" value="" disabled>
                <input type="hidden" name="source_section_id" id="bulkSourceSection" value="" disabled>
                <div class="bulk-modal-body">

                    <div class="bulk-top-grid">
                        <div class="bulk-card">
                            <label class="form-label" style="margin-bottom:8px; display:block;">1. Class *</label>
                            <select id="bulkClassSelect" name="class_id" class="form-control-custom" required onchange="bulkOnClassChange()">
                                <option value="">-- Choose Class --</option>
                                <?php if (!empty($classes)): ?>
                                    <?php foreach ($classes as $c): ?>
                                        <option value="<?php echo $c->id; ?>"><?php echo html_escape((string)($c->name ?? '')); ?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="bulk-card">
                            <label class="form-label" style="margin-bottom:8px; display:block;">2. Days * <span style="font-weight:600; color:#94a3b8;">(multiple)</span></label>
                            <div class="day-chip-wrap" id="bulkDayChips">
                                <?php foreach (array('Sunday','Monday','Tuesday','Wednesday','Thursday','Saturday','Friday') as $d): ?>
                                    <label class="chip-toggle" onclick="setTimeout(bulkSyncChips, 0)">
                                        <input type="checkbox" name="days[]" value="<?php echo $d; ?>" <?php echo $d === 'Sunday' ? 'checked' : ''; ?>>
                                        <?php echo $d; ?>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="bulk-card">
                            <label class="form-label" style="margin-bottom:8px; display:block;">3. Sections * <span style="font-weight:600; color:#94a3b8;">(multiple)</span></label>
                            <div class="sec-chip-wrap" id="bulkSectionChips">
                                <span style="font-size:12.5px; color:#94a3b8;">Select a class first</span>
                            </div>
                        </div>
                    </div>

                    <div class="bulk-toolbar">
                        <span class="tb-label"><i class="fa-regular fa-clock"></i> Preset</span>
                        <select id="bulkDuration" onchange="bulkApplyPreset()">
                            <option value="30">30 min period</option>
                            <option value="35">35 min period</option>
                            <option value="40" selected>40 min period</option>
                            <option value="45">45 min period</option>
                        </select>
                        <span class="tb-label">First start</span>
                        <input type="time" id="bulkFirstStart" value="09:00" onchange="bulkApplyPreset()">
                        <button type="button" class="btn-mini btn-mini-amber" onclick="bulkApplyPreset()">
                            <i class="fa-solid fa-wand-magic-sparkles"></i> Auto Time
                        </button>
                        <span style="width:1px; height:22px; background:#e2e8f0;"></span>
                        <button type="button" class="btn-mini btn-mini-emerald" onclick="bulkAddBreakRow()">
                            <i class="fa-solid fa-mug-hot"></i> Add Break / Tiffin
                        </button>
                        <button type="button" class="btn-mini" onclick="bulkAddRow()">
                            <i class="fa-solid fa-plus"></i> Add Row
                        </button>
                        <span style="width:1px; height:22px; background:#e2e8f0;"></span>
                        <select id="bulkCopySource" style="max-width:230px;">
                            <option value="">Copy from another class / day…</option>
                        </select>
                        <button type="button" class="btn-mini" onclick="bulkCopyRoutine()">
                            <i class="fa-solid fa-copy"></i> Copy
                        </button>
                        <label id="bulkReplaceWrap" style="display:inline-flex; align-items:center; gap:7px; font-size:12.5px; font-weight:700; color:#475569; margin-left:auto;">
                            <input type="checkbox" id="bulkReplaceExisting" name="replace_existing" value="1" style="width:15px; height:15px; cursor:pointer;">
                            Replace existing routine of selected day/section
                        </label>
                    </div>

                    <div class="bulk-rows-wrap">
                        <div class="bulk-row row-head">
                            <div>#</div>
                            <div>Subject</div>
                            <div>Start</div>
                            <div>End</div>
                            <div>Teacher</div>
                            <div>Room</div>
                            <div></div>
                        </div>
                        <div id="bulkRowsBody"></div>
                    </div>

                    <div class="conflict-box" id="bulkConflictBox"></div>

                    <div class="bulk-summary" id="bulkSummary" style="margin-top:14px;"></div>
                </div>
                <div class="modal-footer-custom">
                    <span id="bulkFooterNote" style="margin-right:auto; font-size:12px; color:#94a3b8; font-weight:600;">
                        <i class="fa-solid fa-circle-info"></i> All rows save together for every selected day &amp; section.
                    </span>
                    <button type="button" class="btn-cancel-modal" onclick="closeBulkRoutineModal()">Cancel</button>
                    <button type="submit" class="btn-add-schedule" id="bulkSubmitBtn">
                        <i class="fa-solid fa-check"></i> Save Full Routine
                    </button>
                </div>
            </form>
        </div>
    </div>

    <?php $this->load->view('institution/includes/footer'); ?>

    <script>
        /* ================= Bulk Routine Builder ================= */
        var BULK_SECTIONS = <?php
            $sec_js = array();
            if (!empty($sections)) {
                foreach ($sections as $sec) {
                    $sec_js[] = array('id' => intval($sec->id), 'class_id' => intval($sec->class_id), 'name' => (string)$sec->name);
                }
            }
            echo json_encode($sec_js);
        ?>;
        var BULK_SUBJECTS = <?php
            $sub_js = array();
            if (!empty($subjects)) {
                foreach ($subjects as $sb) {
                    $sub_js[] = array('id' => intval($sb->id), 'class_id' => intval($sb->class_id), 'name' => (string)$sb->name);
                }
            }
            echo json_encode($sub_js);
        ?>;
        var BULK_TEACHERS = <?php
            $tch_js = array();
            if (!empty($teachers)) {
                foreach ($teachers as $t) {
                    $tch_js[] = array('id' => intval($t->id), 'name' => trim($t->first_name . ' ' . $t->last_name));
                }
            }
            echo json_encode($tch_js);
        ?>;
        var BULK_EXISTING = <?php
            $ex_js = array();
            if (!empty($schedules)) {
                foreach ($schedules as $sc) {
                    $ex_js[] = array(
                        'id'         => intval($sc->id),
                        'class_id'   => intval($sc->class_id),
                        'section_id' => intval($sc->section_id),
                        'day'        => (string)$sc->day,
                        'subject_id' => intval($sc->subject_id),
                        'is_break'   => (intval($sc->subject_id) === 0),
                        'subject'    => (string)($sc->subject_name ?? ''),
                        'start_time' => substr((string)$sc->start_time, 0, 5),
                        'end_time'   => substr((string)$sc->end_time, 0, 5),
                        'room_no'    => (string)($sc->room_no ?? ''),
                        'teacher'    => (string)($sc->teacher_name ?? '')
                    );
                }
            }
            echo json_encode($ex_js);
        ?>;

        var BULK_MODE = 'add';
        var BULK_SECTION_PRESELECT = null;

        function bulkEsc(s) {
            return String(s == null ? '' : s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#39;');
        }

        function bulkTimeToMin(t) {
            if (!t) return 0;
            var p = t.split(':');
            return parseInt(p[0], 10) * 60 + parseInt(p[1], 10);
        }

        function bulkMinToTime(m) {
            m = Math.max(0, Math.min(m, 23 * 60 + 59));
            var h = Math.floor(m / 60), mi = m % 60;
            return (h < 10 ? '0' : '') + h + ':' + (mi < 10 ? '0' : '') + mi;
        }

        function bulkSyncChips() {
            document.querySelectorAll('#bulkDayChips .chip-toggle').forEach(function(lbl) {
                var cb = lbl.querySelector('input');
                lbl.classList.toggle('on', cb && cb.checked);
            });
            document.querySelectorAll('#bulkSectionChips .chip-toggle').forEach(function(lbl) {
                var cb = lbl.querySelector('input');
                lbl.classList.toggle('on', cb && cb.checked);
            });
            bulkUpdateSummary();
        }

        function bulkRenderSections() {
            var cls = document.getElementById('bulkClassSelect').value;
            var wrap = document.getElementById('bulkSectionChips');
            wrap.innerHTML = '';
            if (!cls) {
                wrap.innerHTML = '<span style="font-size:12.5px; color:#94a3b8;">Select a class first</span>';
                return;
            }
            var found = 0;
            BULK_SECTIONS.forEach(function(s) {
                if (String(s.class_id) !== String(cls)) return;
                found++;
                var lbl = document.createElement('label');
                var isOn = (BULK_SECTION_PRESELECT === null) ? true : (BULK_SECTION_PRESELECT.indexOf(String(s.id)) !== -1);
                lbl.className = 'chip-toggle' + (isOn ? ' on' : '');
                lbl.setAttribute('onclick', 'setTimeout(bulkSyncChips, 0)');
                var cb = document.createElement('input');
                cb.type = 'checkbox';
                cb.name = 'section_ids[]';
                cb.value = s.id;
                cb.checked = isOn;
                lbl.appendChild(cb);
                lbl.appendChild(document.createTextNode(s.name));
                wrap.appendChild(lbl);
            });
            if (!found) {
                wrap.innerHTML = '<span style="font-size:12.5px; color:#dc2626;">No section found for this class. Add sections first.</span>';
            }
        }

        function bulkSubjectOptions(selectedId) {
            var cls = document.getElementById('bulkClassSelect').value;
            var html = '<option value="">-- Subject --</option>';
            var found = false;
            BULK_SUBJECTS.forEach(function(s) {
                if (cls && String(s.class_id) !== String(cls)) return;
                if (String(s.id) === String(selectedId)) found = true;
                html += '<option value="' + s.id + '"' + (String(s.id) === String(selectedId) ? ' selected' : '') + '>' + bulkEsc(s.name) + '</option>';
            });
            if (selectedId && !found) {
                html += '<option value="' + selectedId + '" selected>Subject #' + selectedId + '</option>';
            }
            return html;
        }

        function bulkTeacherOptions(selectedName) {
            var html = '<option value="">-- Teacher --</option>';
            var found = false;
            BULK_TEACHERS.forEach(function(t) {
                if (!t.name) return;
                if (t.name === selectedName) found = true;
                html += '<option value="' + bulkEsc(t.name) + '"' + (t.name === selectedName ? ' selected' : '') + '>' + bulkEsc(t.name) + '</option>';
            });
            if (selectedName && !found) {
                html += '<option value="' + bulkEsc(selectedName) + '" selected>' + bulkEsc(selectedName) + '</option>';
            }
            return html;
        }

        function bulkRowTemplate(idx) {
            return '<div class="bulk-row" data-break="0">' +
                '<div class="row-idx">' + idx + '</div>' +
                '<div><select name="rows[' + idx + '][subject_id]" class="bulk-subject">' + bulkSubjectOptions('') + '</select></div>' +
                '<div><input type="time" name="rows[' + idx + '][start_time]" class="bulk-start" value="09:00"></div>' +
                '<div><input type="time" name="rows[' + idx + '][end_time]" class="bulk-end" value="09:40"></div>' +
                '<div class="col-teacher"><select name="rows[' + idx + '][teacher_name]" class="bulk-teacher">' + bulkTeacherOptions('') + '</select></div>' +
                '<div class="col-room"><input type="text" name="rows[' + idx + '][room_no]" class="bulk-room" placeholder="Room"></div>' +
                '<div style="text-align:center;"><button type="button" class="btn-row-del" onclick="bulkRemoveRow(this)" title="Remove row"><i class="fa-solid fa-xmark"></i></button></div>' +
                '</div>';
        }

        function bulkAddRow(subjectId, startT, endT, teacher, room, isBreak) {
            var body = document.getElementById('bulkRowsBody');
            var idx = body.children.length;
            var tmp = document.createElement('div');
            tmp.innerHTML = bulkRowTemplate(idx);
            var row = tmp.firstChild;
            body.appendChild(row);
            if (isBreak) {
                row.classList.add('is-break');
                row.setAttribute('data-break', '1');
                row.querySelector('.bulk-subject').innerHTML = '<option value="0" selected>— Break / Tiffin —</option>';
            } else if (subjectId) {
                row.querySelector('.bulk-subject').value = subjectId;
            }
            if (startT) row.querySelector('.bulk-start').value = startT;
            if (endT) row.querySelector('.bulk-end').value = endT;
            if (teacher) row.querySelector('.bulk-teacher').value = teacher;
            if (room) row.querySelector('.bulk-room').value = room;
            bulkRenumber();
            return row;
        }

        function bulkAddBreakRow() {
            var rows = document.querySelectorAll('#bulkRowsBody .bulk-row');
            var startT = '10:00';
            if (rows.length) {
                var last = rows[rows.length - 1];
                startT = last.querySelector('.bulk-end').value || '10:00';
            }
            var dur = parseInt(document.getElementById('bulkDuration').value, 10) || 40;
            bulkAddRow(0, startT, bulkMinToTime(bulkTimeToMin(startT) + dur), '', '', true);
        }

        function bulkRemoveRow(btn) {
            var row = btn.closest('.bulk-row');
            if (row) row.parentNode.removeChild(row);
            bulkRenumber();
        }

        function bulkRenumber() {
            var rows = document.querySelectorAll('#bulkRowsBody .bulk-row');
            rows.forEach(function(row, i) {
                row.querySelector('.row-idx').textContent = (i + 1);
                var sel = row.querySelector('.bulk-subject');
                if (sel) sel.name = 'rows[' + i + '][subject_id]';
                row.querySelector('.bulk-start').name = 'rows[' + i + '][start_time]';
                row.querySelector('.bulk-end').name = 'rows[' + i + '][end_time]';
                row.querySelector('.bulk-teacher').name = 'rows[' + i + '][teacher_name]';
                row.querySelector('.bulk-room').name = 'rows[' + i + '][room_no]';
                var brk = row.getAttribute('data-break') === '1' ? '1' : '0';
                var hidden = row.querySelector('input.bulk-isbreak');
                if (!hidden) {
                    hidden = document.createElement('input');
                    hidden.type = 'hidden';
                    hidden.className = 'bulk-isbreak';
                    row.appendChild(hidden);
                }
                hidden.name = 'rows[' + i + '][is_break]';
                hidden.value = brk;
            });
            bulkUpdateSummary();
        }

        function bulkApplyPreset() {
            var dur = parseInt(document.getElementById('bulkDuration').value, 10) || 40;
            var cur = document.getElementById('bulkFirstStart').value || '09:00';
            var rows = document.querySelectorAll('#bulkRowsBody .bulk-row');
            if (!rows.length) {
                bulkAddRow();
                rows = document.querySelectorAll('#bulkRowsBody .bulk-row');
            }
            var t = bulkTimeToMin(cur);
            rows.forEach(function(row) {
                var st = bulkMinToTime(t);
                var en = bulkMinToTime(t + dur);
                row.querySelector('.bulk-start').value = st;
                row.querySelector('.bulk-end').value = en;
                t += dur;
            });
            bulkUpdateSummary();
        }

        function bulkOnClassChange() {
            bulkRenderSections();
            var rows = document.querySelectorAll('#bulkRowsBody .bulk-row');
            rows.forEach(function(row) {
                var sel = row.querySelector('.bulk-subject');
                if (row.getAttribute('data-break') === '1') return;
                var cur = sel.value;
                sel.innerHTML = bulkSubjectOptions(cur);
            });
            bulkBuildCopySources();
            bulkUpdateSummary();
        }

        function bulkBuildCopySources() {
            var sel = document.getElementById('bulkCopySource');
            var cls = document.getElementById('bulkClassSelect').value;
            var seen = {};
            var html = '<option value="">Copy from another class / day…</option>';
            BULK_EXISTING.forEach(function(e) {
                var key = e.class_id + '|' + e.section_id + '|' + e.day;
                if (seen[key]) return;
                seen[key] = true;
                var clsName = '';
                var clsSel = document.getElementById('bulkClassSelect');
                for (var i = 0; i < clsSel.options.length; i++) {
                    if (String(clsSel.options[i].value) === String(e.class_id)) { clsName = clsSel.options[i].text; break; }
                }
                if (!clsName) clsName = 'Class #' + e.class_id;
                var secName = '';
                BULK_SECTIONS.forEach(function(s) { if (String(s.id) === String(e.section_id)) secName = s.name; });
                html += '<option value="' + key + '">' + clsName + ' • ' + (secName || 'Sec') + ' • ' + e.day + '</option>';
            });
            sel.innerHTML = html;
        }

        function bulkCopyRoutine() {
            var val = document.getElementById('bulkCopySource').value;
            if (!val) { alert('Choose a class/section/day routine to copy from.'); return; }
            var parts = val.split('|');
            var srcClass = parts[0], srcSection = parts[1], srcDay = parts[2];
            var list = BULK_EXISTING.filter(function(e) {
                return String(e.class_id) === srcClass && String(e.section_id) === srcSection && e.day === srcDay;
            }).sort(function(a, b) { return bulkTimeToMin(a.start_time) - bulkTimeToMin(b.start_time); });
            if (!list.length) { alert('No periods found for that routine.'); return; }
            document.getElementById('bulkRowsBody').innerHTML = '';
            list.forEach(function(e) {
                var isBrk = !!(e.is_break || parseInt(e.subject_id, 10) === 0);
                bulkAddRow(e.subject_id, e.start_time, e.end_time, e.teacher, e.room_no, isBrk);
            });
            bulkRenumber();
        }

        function bulkUpdateSummary() {
            var days = document.querySelectorAll('#bulkDayChips input:checked').length;
            var secs = document.querySelectorAll('#bulkSectionChips input:checked').length;
            var rows = document.querySelectorAll('#bulkRowsBody .bulk-row').length;
            var el = document.getElementById('bulkSummary');
            if (!el) return;
            if (BULK_MODE === 'edit') {
                el.innerHTML = 'Saving will <b>replace</b> the selected routine with <b>' + rows + '</b> period row(s) across <b>' + days + '</b> day(s) × <b>' + secs + '</b> section(s). Removed rows will be deleted.';
            } else {
                el.innerHTML = '<b>' + rows + '</b> period row(s) × <b>' + days + '</b> day(s) × <b>' + secs + '</b> section(s) = <b>' + (rows * days * secs) + '</b> routine slot(s) will be created.';
            }
            bulkCheckConflicts();
        }

        function bulkCheckConflicts() {
            var box = document.getElementById('bulkConflictBox');
            var days = Array.prototype.map.call(document.querySelectorAll('#bulkDayChips input:checked'), function(c) { return c.value; });
            var cls = document.getElementById('bulkClassSelect').value;
            var msgs = [];
            var rows = document.querySelectorAll('#bulkRowsBody .bulk-row');
            rows.forEach(function(row) {
                var t = row.querySelector('.bulk-teacher').value;
                if (!t) return;
                var st = row.querySelector('.bulk-start').value;
                var en = row.querySelector('.bulk-end').value;
                if (!st || !en || en <= st) return;
                days.forEach(function(d) {
                    BULK_EXISTING.forEach(function(e) {
                        if (e.teacher !== t) return;
                        if (e.day !== d) return;
                        if (String(e.class_id) === String(cls)) return;
                        if (e.start_time < en && e.end_time > st) {
                            msgs.push(t + ' is already busy on ' + d + ' ' + e.start_time + '–' + e.end_time + ' in another class.');
                        }
                    });
                });
            });
            var uniq = msgs.filter(function(v, i) { return msgs.indexOf(v) === i; });
            if (uniq.length) {
                box.innerHTML = '<i class="fa-solid fa-triangle-exclamation"></i> <strong>Teacher conflict warning</strong><ul><li>' + uniq.slice(0, 8).join('</li><li>') + '</li></ul>';
                box.classList.add('show');
            } else {
                box.classList.remove('show');
                box.innerHTML = '';
            }
        }

        function openBulkRoutineModal() {
            BULK_MODE = 'add';
            BULK_SECTION_PRESELECT = null;
            var clsSel = document.getElementById('bulkClassSelect');
            clsSel.disabled = false;
            var clsHidden = document.getElementById('bulkClassHidden');
            clsHidden.disabled = true;
            clsHidden.value = '';
            var srcSec = document.getElementById('bulkSourceSection');
            srcSec.disabled = true;
            srcSec.value = '';
            document.getElementById('bulkFormAction').value = 'bulk_save';
            document.getElementById('bulkReplaceWrap').style.display = 'inline-flex';
            document.getElementById('bulkModalTitle').innerHTML = '<i class="fa-solid fa-calendar-plus" style="color: #f59e0b;"></i> Build Full Day Routine';
            document.getElementById('bulkSubmitBtn').innerHTML = '<i class="fa-solid fa-check"></i> Save Full Routine';
            document.getElementById('bulkFooterNote').innerHTML = '<i class="fa-solid fa-circle-info"></i> All rows save together for every selected day &amp; section.';
            document.getElementById('bulkConflictBox').classList.remove('show');
            document.getElementById('bulkConflictBox').innerHTML = '';
            document.getElementById('bulkClassSelect').value = '';
            document.getElementById('bulkRowsBody').innerHTML = '';
            document.getElementById('bulkReplaceExisting').checked = false;
            document.getElementById('bulkFirstStart').value = '09:00';
            document.getElementById('bulkDuration').value = '40';
            document.getElementById('bulkSectionChips').innerHTML = '<span style="font-size:12.5px; color:#94a3b8;">Select a class first</span>';
            document.querySelectorAll('#bulkDayChips input').forEach(function(cb) { cb.checked = (cb.value === 'Sunday'); });
            bulkSyncChips();
            bulkBuildCopySources();
            bulkAddRow();
            bulkApplyPreset();
            document.getElementById('modalBulkRoutine').classList.add('active');
        }

        function openBulkEditRoutine(sc) {
            if (!sc) return;
            BULK_MODE = 'edit';
            var cls = String(sc.class_id || '');
            var sec = String(sc.section_id || '');
            var day = sc.day || 'Sunday';
            if (!cls || !sec || !day) { alert('Cannot edit: routine slot is missing class/section/day.'); return; }

            var clsSel = document.getElementById('bulkClassSelect');
            clsSel.disabled = false;
            clsSel.value = cls;
            clsSel.disabled = true;
            var clsHidden = document.getElementById('bulkClassHidden');
            clsHidden.value = cls;
            clsHidden.disabled = false;
            var srcSec = document.getElementById('bulkSourceSection');
            srcSec.value = sec;
            srcSec.disabled = false;

            document.getElementById('bulkFormAction').value = 'bulk_update';
            document.getElementById('bulkReplaceWrap').style.display = 'none';
            document.getElementById('bulkModalTitle').innerHTML = '<i class="fa-solid fa-pen-to-square" style="color: #f59e0b;"></i> Edit Full Day Routine — ' + bulkEsc(sc.class_name || 'Class') + ' (' + bulkEsc(sc.section_name || 'Section') + ') • ' + bulkEsc(day);
            document.getElementById('bulkSubmitBtn').innerHTML = '<i class="fa-solid fa-check"></i> Update Routine';
            document.getElementById('bulkFooterNote').innerHTML = '<i class="fa-solid fa-circle-info"></i> Saving replaces the full routine for selected day(s) &amp; section(s); removed rows are deleted.';
            document.getElementById('bulkConflictBox').classList.remove('show');
            document.getElementById('bulkConflictBox').innerHTML = '';

            document.querySelectorAll('#bulkDayChips input').forEach(function(cb) { cb.checked = (cb.value === day); });
            BULK_SECTION_PRESELECT = [sec];
            bulkRenderSections();

            var list = BULK_EXISTING.filter(function(e) {
                return String(e.class_id) === cls && String(e.section_id) === sec && e.day === day;
            }).sort(function(a, b) { return bulkTimeToMin(a.start_time) - bulkTimeToMin(b.start_time); });

            document.getElementById('bulkRowsBody').innerHTML = '';
            if (list.length) {
                list.forEach(function(e) {
                    var isBrk = !!(e.is_break || parseInt(e.subject_id, 10) === 0);
                    bulkAddRow(e.subject_id, e.start_time, e.end_time, e.teacher, e.room_no, isBrk);
                });
                document.getElementById('bulkFirstStart').value = list[0].start_time || '09:00';
            } else {
                bulkAddRow();
            }
            bulkSyncChips();
            bulkRenumber();
            document.getElementById('modalBulkRoutine').classList.add('active');
        }

        function closeBulkRoutineModal() {
            document.getElementById('modalBulkRoutine').classList.remove('active');
        }

        function submitBulkRoutine() {
            var cls = document.getElementById('bulkClassSelect').value;
            if (!cls) { alert('Please select a class.'); return false; }
            if (!document.querySelectorAll('#bulkDayChips input:checked').length) { alert('Please select at least one day.'); return false; }
            if (!document.querySelectorAll('#bulkSectionChips input:checked').length) { alert('Please select at least one section.'); return false; }
            var rows = document.querySelectorAll('#bulkRowsBody .bulk-row');
            if (!rows.length) {
                if (BULK_MODE === 'edit') {
                    return confirm('No rows left. Saving will clear the routine for the selected day(s) and section(s). Continue?');
                }
                alert('Please add at least one period row.');
                return false;
            }
            var bad = false;
            rows.forEach(function(row) {
                var st = row.querySelector('.bulk-start').value;
                var en = row.querySelector('.bulk-end').value;
                if (!st || !en || en <= st) bad = true;
            });
            if (bad) { alert('Every row needs a valid start and end time (end after start).'); return false; }
            return true;
        }

        document.addEventListener('DOMContentLoaded', function() {
            var body = document.getElementById('bulkRowsBody');
            if (body) {
                body.addEventListener('change', function() { bulkUpdateSummary(); });
                body.addEventListener('input', function() { bulkUpdateSummary(); });
            }
            var dayWrap = document.getElementById('bulkDayChips');
            if (dayWrap) dayWrap.addEventListener('change', bulkSyncChips);
            var secWrap = document.getElementById('bulkSectionChips');
            if (secWrap) secWrap.addEventListener('change', bulkSyncChips);
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') closeBulkRoutineModal();
            });
            var bm = document.getElementById('modalBulkRoutine');
            if (bm) bm.addEventListener('click', function(e) { if (e.target === bm) closeBulkRoutineModal(); });
        });

        function openScheduleModal() {
            document.getElementById('csModalAction').value = 'add';
            document.getElementById('csModalId').value = '';
            document.querySelector('#modalSchedule .modal-title-custom').innerHTML = '<i class="fa-solid fa-calendar-plus" style="color: #f59e0b;"></i> Add Class Routine Slot';
            document.getElementById('csModalSubmit').innerHTML = '<i class="fa-solid fa-check"></i> Create Routine Slot';
            document.getElementById('modalClassSelect').value = '';
            document.getElementById('modalSectionSelect').value = '';
            document.getElementById('modalSubjectSelect').value = '';
            document.getElementById('csModalDay').value = 'Sunday';
            document.getElementById('csModalStart').value = '09:00';
            document.getElementById('csModalEnd').value = '09:45';
            document.getElementById('csModalRoom').value = '';
            document.getElementById('csModalTeacher').value = '';
            filterSectionOptions('modalClassSelect', 'modalSectionSelect', 'modalSubjectSelect');
            document.getElementById('modalSchedule').classList.add('active');
        }

        function openEditScheduleModal(sc) {
            document.getElementById('csModalAction').value = 'edit';
            document.getElementById('csModalId').value = sc.id || '';
            document.querySelector('#modalSchedule .modal-title-custom').innerHTML = '<i class="fa-solid fa-pencil" style="color: #f59e0b;"></i> Edit Class Routine Slot';
            document.getElementById('csModalSubmit').innerHTML = '<i class="fa-solid fa-check"></i> Update Routine Slot';
            document.getElementById('modalClassSelect').value = sc.class_id || '';
            filterSectionOptions('modalClassSelect', 'modalSectionSelect', 'modalSubjectSelect');
            document.getElementById('modalSectionSelect').value = sc.section_id || '';
            document.getElementById('modalSubjectSelect').value = sc.subject_id || '';
            document.getElementById('csModalDay').value = sc.day || 'Sunday';
            document.getElementById('csModalStart').value = (sc.start_time || '09:00').substring(0, 5);
            document.getElementById('csModalEnd').value = (sc.end_time || '09:45').substring(0, 5);
            document.getElementById('csModalRoom').value = sc.room_no || '';
            document.getElementById('csModalTeacher').value = sc.teacher_name || '';
            document.getElementById('modalSchedule').classList.add('active');
        }

        function closeScheduleModal() {
            document.getElementById('modalSchedule').classList.remove('active');
        }

        // Close on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeScheduleModal();
            }
        });

        // Close modal on clicking backdrop
        window.addEventListener('click', function(e) {
            const ms = document.getElementById('modalSchedule');
            if (e.target === ms) closeScheduleModal();
        });

        // Filter sections and subjects according to selected class
        function filterSectionOptions(classSelectId, sectionSelectId, subjectSelectId) {
            const classSelect = document.getElementById(classSelectId);
            const sectionSelect = document.getElementById(sectionSelectId);
            const subjectSelect = document.getElementById(subjectSelectId);
            if (!classSelect) return;

            const selectedClassId = classSelect.value;

            if (sectionSelect) {
                const secOptions = sectionSelect.querySelectorAll('option');
                secOptions.forEach(opt => {
                    const cId = opt.getAttribute('data-class');
                    if (!cId || !selectedClassId || cId === selectedClassId) {
                        opt.style.display = '';
                    } else {
                        opt.style.display = 'none';
                    }
                });
            }

            if (subjectSelect) {
                const subOptions = subjectSelect.querySelectorAll('option');
                subOptions.forEach(opt => {
                    const cId = opt.getAttribute('data-class');
                    if (!cId || !selectedClassId || cId === selectedClassId) {
                        opt.style.display = '';
                    } else {
                        opt.style.display = 'none';
                    }
                });
            }
        }

        // Client-side search and filters
        function filterSchedules() {
            const query = document.getElementById('scheduleSearchInput').value.toLowerCase().trim();
            const dayVal = document.getElementById('dayFilterSelect').value.toLowerCase();
            const classVal = document.getElementById('classFilterSelect').value.toLowerCase();
            const rows = document.querySelectorAll('#scheduleTable tbody tr.schedule-row-item');

            rows.forEach(row => {
                const rowDay = (row.getAttribute('data-day') || '').toLowerCase();
                const rowClass = (row.getAttribute('data-class') || '').toLowerCase();
                const rowText = row.innerText.toLowerCase();

                const matchesSearch = !query || rowText.includes(query);
                const matchesDay = !dayVal || rowDay === dayVal;
                const matchesClass = !classVal || rowClass === classVal;

                if (matchesSearch && matchesDay && matchesClass) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        function toggleSelectAllSchedules(master) {
            document.querySelectorAll('#scheduleTable tbody tr.schedule-row-item').forEach(row => {
                if (row.style.display === 'none') return;
                const cb = row.querySelector('.schedule-row-check');
                if (cb) cb.checked = master.checked;
            });
            updateBulkScheduleBar();
        }

        function updateBulkScheduleBar() {
            const checks = Array.from(document.querySelectorAll('.schedule-row-check:checked'));
            const form = document.getElementById('bulkDeleteScheduleForm');
            const box = document.getElementById('bulkScheduleIdsContainer');
            const cnt = document.getElementById('bulkScheduleCount');
            const all = document.querySelectorAll('.schedule-row-check');
            const master = document.getElementById('selectAllSchedules');
            if (master && all.length > 0) master.checked = (checks.length === all.length);
            box.innerHTML = '';
            checks.forEach(cb => {
                const inp = document.createElement('input');
                inp.type = 'hidden';
                inp.name = 'ids[]';
                inp.value = cb.value;
                box.appendChild(inp);
            });
            cnt.textContent = checks.length + ' selected';
            form.style.display = checks.length > 0 ? 'inline-flex' : 'none';
        }
    </script>
</body>
</html>
