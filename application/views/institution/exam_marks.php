<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Student Marks - Exam Master', 'institution' => $institution)); ?>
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
        }

        .btn-top-add {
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
            text-decoration: none;
        }

        .btn-top-add:hover {
            transform: translateY(-1.5px);
            box-shadow: 0 6px 18px rgba(245, 158, 11, 0.4);
            color: #ffffff;
        }

        .btn-action-outline {
            background: #ffffff;
            color: var(--text-body);
            border: 1px solid var(--border-soft);
            padding: 9px 16px;
            border-radius: var(--radius-md);
            font-weight: 600;
            font-size: 13px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s ease;
            text-decoration: none;
        }

        .btn-action-outline:hover {
            background: #f1f5f9;
            color: var(--brand-dark);
        }

        /* KPI Metric Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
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
        .stat-icon-emerald { background: #ecfdf5; color: #059669; }
        .stat-icon-blue { background: #eff6ff; color: #2563eb; }
        .stat-icon-rose { background: #fff1f2; color: #e11d48; }

        .stat-value {
            font-size: 22px;
            font-weight: 800;
            color: var(--brand-dark);
            line-height: 1.2;
        }

        .stat-label {
            font-size: 12px;
            font-weight: 600;
            color: var(--text-muted);
            margin-top: 3px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Filter Controls Panel */
        .filter-panel {
            background: var(--card-bg);
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-lg);
            padding: 20px 24px;
            margin-bottom: 24px;
            box-shadow: var(--shadow-card);
        }

        .filter-panel form {
            width: 100%;
        }

        .filter-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr)) auto;
            gap: 16px;
            align-items: flex-end;
            width: 100%;
        }

        .filter-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            white-space: nowrap;
        }

        @media (max-width: 992px) {
            .filter-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .filter-actions {
                grid-column: span 2;
            }
        }

        @media (max-width: 640px) {
            .filter-grid {
                grid-template-columns: 1fr;
            }
            .filter-actions {
                grid-column: span 1;
            }
        }

        .form-label {
            display: block;
            font-size: 12.5px;
            font-weight: 700;
            color: var(--text-heading);
            margin-bottom: 8px;
        }

        .form-control {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-md);
            font-size: 13.5px;
            color: var(--text-heading);
            outline: none;
            transition: all 0.2s ease;
            box-sizing: border-box;
            background: #ffffff;
        }

        .form-control:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
        }

        .btn-filter {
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
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.25);
            transition: all 0.2s ease;
        }

        .btn-filter:hover {
            transform: translateY(-1.5px);
            box-shadow: 0 6px 16px rgba(245, 158, 11, 0.35);
        }

        .btn-reset {
            background: #f1f5f9;
            color: #475569;
            border: 1px solid var(--border-soft);
            padding: 10px 18px;
            border-radius: var(--radius-md);
            font-weight: 600;
            font-size: 13.5px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s ease;
            text-decoration: none;
        }

        .btn-reset:hover {
            background: #e2e8f0;
            color: var(--brand-dark);
        }

        /* Content Card / Table */
        .card-main {
            background: var(--card-bg);
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-soft);
            box-shadow: var(--shadow-card);
            overflow: hidden;
            margin-bottom: 28px;
        }

        .card-header-bar {
            padding: 18px 24px;
            border-bottom: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 14px;
            background: #ffffff;
        }

        .card-header-title {
            font-size: 16px;
            font-weight: 700;
            color: var(--brand-dark);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .search-box-wrap {
            position: relative;
            min-width: 260px;
        }

        .search-box-wrap i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 13px;
        }

        .search-box-input {
            width: 100%;
            padding: 8px 14px 8px 36px;
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-md);
            font-size: 13px;
            outline: none;
            transition: all 0.2s;
            box-sizing: border-box;
        }

        .search-box-input:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.12);
        }

        /* Custom Table Styling */
        .table-responsive {
            overflow-x: auto;
        }

        .custom-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        .custom-table th {
            background: #f8fafc;
            color: #475569;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            padding: 14px 18px;
            border-bottom: 1px solid var(--border-soft);
            text-align: left;
            white-space: nowrap;
        }

        .custom-table td {
            padding: 16px 18px;
            border-bottom: 1px solid #f1f5f9;
            color: var(--text-body);
            font-size: 13.5px;
            vertical-align: middle;
        }

        .custom-table tr:hover td {
            background: #fafaf9;
        }

        .custom-table tr:last-child td {
            border-bottom: none;
        }

        /* Student Identity Profile */
        .student-cell {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .student-avatar {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: linear-gradient(135deg, #fef3c7, #fde68a);
            color: #b45309;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 13px;
            flex-shrink: 0;
            border: 1px solid #fcd34d;
        }

        .student-name {
            font-weight: 800;
            color: var(--brand-dark);
            line-height: 1.3;
        }

        .student-roll {
            font-size: 11.5px;
            font-weight: 700;
            color: #3b82f6;
            margin-top: 2px;
        }

        .subject-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-weight: 700;
            color: #0284c7;
            background: #e0f2fe;
            border: 1px solid #bae6fd;
            padding: 3px 10px;
            border-radius: 8px;
            font-size: 12px;
        }

        .marks-val {
            font-size: 15px;
            font-weight: 800;
            color: var(--brand-dark);
        }

        /* Grade Badges */
        .badge-grade {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11.5px;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .badge-grade-aplus { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
        .badge-grade-a { background: #e0f2fe; color: #0284c7; border: 1px solid #bae6fd; }
        .badge-grade-b { background: #fef3c7; color: #b45309; border: 1px solid #fde68a; }
        .badge-grade-fail { background: #fee2e2; color: #dc2626; border: 1px solid #fecaca; }

        /* Action Buttons */
        .action-btn-group {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 6px;
        }

        .action-btn {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
            font-size: 12.5px;
            text-decoration: none;
        }

        .edit-btn { background: #fef3c7; color: #d97706; }
        .edit-btn:hover { background: #fde68a; color: #b45309; }
        .delete-btn { background: #fee2e2; color: #dc2626; }
        .delete-btn:hover { background: #fecaca; color: #b91c1c; }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #94a3b8;
        }

        .empty-state i {
            font-size: 48px;
            margin-bottom: 14px;
            opacity: 0.4;
            color: #f59e0b;
        }

        .empty-state h4 {
            font-size: 16px;
            font-weight: 700;
            color: var(--text-heading);
            margin: 0 0 6px 0;
        }

        .empty-state p {
            font-size: 13.5px;
            margin: 0;
        }

        /* Modal */
        .custom-modal-backdrop {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(4px);
            z-index: 9999;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .custom-modal {
            background: #ffffff;
            border-radius: 20px;
            width: 100%;
            max-width: 600px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            overflow: hidden;
            animation: modalFadeIn 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes modalFadeIn {
            from { opacity: 0; transform: scale(0.95) translateY(10px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }

        .custom-modal-header {
            padding: 20px 24px;
            background: #f8fafc;
            border-bottom: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .custom-modal-title {
            font-size: 17px;
            font-weight: 800;
            color: var(--brand-dark);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .custom-modal-close {
            background: none;
            border: none;
            font-size: 20px;
            color: #94a3b8;
            cursor: pointer;
            padding: 4px;
            line-height: 1;
            transition: color 0.2s;
        }

        .custom-modal-close:hover { color: #0f172a; }

        .custom-modal-body {
            padding: 24px;
            max-height: 75vh;
            overflow-y: auto;
        }

        .custom-modal-footer {
            padding: 16px 24px;
            background: #f8fafc;
            border-top: 1px solid var(--border-soft);
            display: flex;
            justify-content: flex-end;
            gap: 12px;
        }

        .btn-cancel {
            background: #f1f5f9;
            color: #475569;
            border: none;
            padding: 10px 20px;
            border-radius: var(--radius-md);
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-cancel:hover { background: #e2e8f0; }

        .btn-submit {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #ffffff;
            border: none;
            padding: 10px 24px;
            border-radius: var(--radius-md);
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.25);
            transition: all 0.2s;
        }

        .btn-submit:hover {
            box-shadow: 0 6px 16px rgba(245, 158, 11, 0.35);
        }

        @media print {
            .page-header-wrap .header-actions,
            .filter-panel,
            .search-box-wrap,
            .action-btn-group,
            th:last-child,
            td:last-child,
            .sidebar,
            header {
                display: none !important;
            }
            .card-main {
                box-shadow: none !important;
                border: 1px solid #ccc !important;
            }
            body {
                background: #ffffff !important;
            }
        }
    </style>
</head>
<body class="dashboard-body">
    <!-- Institution Sidebar Navigation -->
    <?php $this->load->view('institution/includes/sidebar', array('institution' => $institution)); ?>

    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <!-- Top Header Bar -->
        <?php $this->load->view('institution/includes/header', array('institution' => $institution)); ?>

        <!-- Main Content -->
        <main class="content-container">
            
            <!-- Notification Alert -->
            <?php if (!empty($success)): ?>
                <div style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; padding: 14px 18px; border-radius: var(--radius-md); margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-circle-check text-emerald-600"></i>
                    <span style="font-weight: 600;"><?php echo htmlspecialchars($success); ?></span>
                </div>
            <?php endif; ?>

            <?php if (!empty($error)): ?>
                <div style="background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 14px 18px; border-radius: var(--radius-md); margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-circle-exclamation text-rose-600"></i>
                    <span style="font-weight: 600;"><?php echo htmlspecialchars($error); ?></span>
                </div>
            <?php endif; ?>

            <!-- Page Header -->
            <div class="page-header-wrap">
                <div>
                    <h1 class="page-title">
                        <i class="fa-solid fa-award text-amber-500"></i>
                        Student Exam Marks Register
                    </h1>
                    <p class="page-subtitle">Record and analyze exam marks, calculate GPA & letter grades for <strong><?php echo htmlspecialchars(!empty($institution->school_name) ? $institution->school_name : ($institution->branch_name ?: 'Branch')); ?></strong></p>
                </div>
                <div class="header-actions">
                    <a href="<?php echo site_url('institution/exam_schedule'); ?>" class="btn-action-outline">
                        <i class="fa-regular fa-calendar-days text-amber-500"></i> Exam Routine
                    </a>
                    <button type="button" onclick="window.print()" class="btn-action-outline">
                        <i class="fa-solid fa-print"></i> Print Register
                    </button>
                    <button type="button" class="btn-top-add" onclick="focusBulkGridOrFilter()">
                        <i class="fa-solid fa-table-cells"></i> Bulk Marks Entry
                    </button>
                </div>
            </div>

            <?php if (!empty($grid_students) && !empty($exam_id) && !empty($class_id) && !empty($subject_id)): ?>
                <div style="background:#ffffff; border:1px solid #e2e8f0; border-radius:14px; margin-bottom:20px; overflow:hidden; box-shadow:0 4px 16px -4px rgba(15,23,42,0.06);">
                    <div style="padding:14px 20px; background:<?php echo !empty($active_exam_locked) ? '#fef2f2' : '#fffbeb'; ?>; border-bottom:1px solid <?php echo !empty($active_exam_locked) ? '#fecaca' : '#fde68a'; ?>; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px;">
                        <div>
                            <h3 style="margin:0; font-size:15px; font-weight:800; color:<?php echo !empty($active_exam_locked) ? '#991b1b' : '#92400e'; ?>;">
                                <i class="fa-solid <?php echo !empty($active_exam_locked) ? 'fa-lock' : 'fa-keyboard'; ?>"></i>
                                Fast Bulk Marks Entry (Max: <?php echo floatval($active_subject_max ?? 100); ?>)
                                <?php if (!empty($active_exam_locked)): ?> — LOCKED (Published)<?php endif; ?>
                            </h3>
                            <div style="font-size:12px; color:#475569; margin-top:3px; font-weight:700;">
                                Progress: <?php echo intval($grid_entered ?? 0); ?> / <?php echo intval($grid_total ?? 0); ?> students entered (<strong><?php echo floatval($grid_pct ?? 0); ?>%</strong>)
                                <span style="display:inline-block; width:120px; height:7px; background:#e2e8f0; border-radius:999px; margin-left:8px; vertical-align:middle; overflow:hidden;">
                                    <span style="display:block; height:100%; width:<?php echo min(100, floatval($grid_pct ?? 0)); ?>%; background:#10b981;"></span>
                                </span>
                            </div>
                        </div>
                        <?php if (empty($active_exam_locked)): ?>
                            <form method="POST" action="<?php echo site_url('institution/exam_marks'); ?>" enctype="multipart/form-data" style="display:flex; align-items:center; gap:6px; margin:0;">
                                <input type="hidden" name="action" value="import_marks_csv">
                                <input type="hidden" name="exam_id" value="<?php echo intval($exam_id); ?>">
                                <input type="hidden" name="class_id" value="<?php echo intval($class_id); ?>">
                                <input type="hidden" name="section_id" value="<?php echo intval($section_id ?? 0); ?>">
                                <input type="hidden" name="subject_id" value="<?php echo intval($subject_id); ?>">
                                <input type="file" name="csv_file" accept=".csv" required style="font-size:11.5px; max-width:170px;">
                                <button type="submit" style="padding:6px 11px; border:1px solid #bfdbfe; background:#eff6ff; color:#1d4ed8; border-radius:7px; font-size:12px; font-weight:700; cursor:pointer;"><i class="fa-solid fa-file-import"></i> Import CSV</button>
                            </form>
                        <?php endif; ?>
                    </div>
                    <form method="POST" action="<?php echo site_url('institution/exam_marks'); ?>">
                        <input type="hidden" name="action" value="bulk_save_marks">
                        <input type="hidden" name="exam_id" value="<?php echo intval($exam_id); ?>">
                        <input type="hidden" name="class_id" value="<?php echo intval($class_id); ?>">
                        <input type="hidden" name="section_id" value="<?php echo intval($section_id ?? 0); ?>">
                        <input type="hidden" name="subject_id" value="<?php echo intval($subject_id); ?>">
                        <div style="overflow-x:auto;">
                            <table class="no-auto-enhance" style="width:100%; border-collapse:collapse; font-size:12.5px;">
                                <thead>
                                    <tr style="background:#f8fafc; border-bottom:1px solid #e2e8f0;">
                                        <th style="padding:9px 12px; width:70px;">Roll</th>
                                        <th style="padding:9px 12px; text-align:left;">Student</th>
                                        <th style="padding:9px 12px; width:130px;">Marks (0–<?php echo floatval($active_subject_max ?? 100); ?>)</th>
                                        <th style="padding:9px 12px; width:90px;">Absent</th>
                                        <th style="padding:9px 12px; width:120px;">Grade / GPA</th>
                                        <th style="padding:9px 12px; text-align:left;">Remarks</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($grid_students as $gi => $gs):
                                        $gm = $grid_marks[intval($gs->id)] ?? null;
                                        $gm_val = $gm ? floatval($gm->obtained_marks) : '';
                                        $gm_abs = ($gm && !empty($gm->is_absent));
                                        $gm_rem = $gm ? (string)($gm->remarks ?? '') : '';
                                    ?>
                                        <tr style="border-bottom:1px solid #f1f5f9;">
                                            <td style="padding:7px 12px; text-align:center; font-weight:700;"><?php echo htmlspecialchars((string)($gs->roll_no ?: '-')); ?></td>
                                            <td style="padding:7px 12px; font-weight:700; color:#0f172a;"><?php echo htmlspecialchars(trim(($gs->first_name ?? '') . ' ' . ($gs->last_name ?? ''))); ?></td>
                                            <td style="padding:7px 12px; text-align:center;">
                                                <input type="number" step="0.5" min="0" max="<?php echo floatval($active_subject_max ?? 100); ?>" name="rows[<?php echo intval($gs->id); ?>][obtained_marks]" id="bm_<?php echo intval($gs->id); ?>" class="bulk-mark-inp" data-idx="<?php echo $gi; ?>" data-sid="<?php echo intval($gs->id); ?>" value="<?php echo $gm_abs ? '' : htmlspecialchars((string)$gm_val); ?>" <?php echo ($gm_abs || !empty($active_exam_locked)) ? 'disabled' : ''; ?> style="width:92px; padding:5px 8px; border:1px solid #cbd5e1; border-radius:6px; font-weight:700; text-align:center;" oninput="calcBulkMarkGrade(<?php echo intval($gs->id); ?>)" onkeydown="bulkMarkKeyNav(event, <?php echo $gi; ?>)">
                                            </td>
                                            <td style="padding:7px 12px; text-align:center;">
                                                <input type="checkbox" name="rows[<?php echo intval($gs->id); ?>][is_absent]" id="ba_<?php echo intval($gs->id); ?>" value="1" <?php echo $gm_abs ? 'checked' : ''; ?> <?php echo !empty($active_exam_locked) ? 'disabled' : ''; ?> onchange="toggleBulkMarkAbsent(<?php echo intval($gs->id); ?>)" style="width:16px; height:16px; cursor:pointer;">
                                            </td>
                                            <td style="padding:7px 12px; text-align:center; font-weight:800;" id="bg_<?php echo intval($gs->id); ?>">
                                                <?php echo $gm ? htmlspecialchars(($gm->grade ?? '') . ' (' . number_format(floatval($gm->gpa ?? 0), 2) . ')') : '—'; ?>
                                            </td>
                                            <td style="padding:7px 12px;">
                                                <input type="text" name="rows[<?php echo intval($gs->id); ?>][remarks]" value="<?php echo htmlspecialchars($gm_rem); ?>" <?php echo !empty($active_exam_locked) ? 'disabled' : ''; ?> placeholder="Optional" style="width:100%; max-width:200px; padding:5px 8px; border:1px solid #e2e8f0; border-radius:6px; font-size:12px;">
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php if (empty($active_exam_locked)): ?>
                            <div style="padding:12px 20px; border-top:1px solid #e2e8f0; background:#f8fafc; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px;">
                                <span style="font-size:12px; color:#64748b; font-weight:600;">Tip: Press <strong>Enter</strong> or <strong>Tab</strong> to move to the next student row. CSV format: <code>roll_no, marks, absent(0/1), remarks</code></span>
                                <button type="submit" style="padding:9px 22px; border:none; border-radius:9px; background:#f59e0b; color:#fff; font-size:13px; font-weight:700; cursor:pointer;"><i class="fa-solid fa-floppy-disk"></i> Save All Marks</button>
                            </div>
                        <?php endif; ?>
                    </form>
                </div>
            <?php else: ?>
                <div id="bulkGridPromptBanner" style="background:linear-gradient(135deg,#fffbeb,#fef3c7); border:1.5px solid #f59e0b; border-radius:14px; padding:14px 20px; margin-bottom:20px; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px;">
                    <div style="display:flex; align-items:center; gap:12px;">
                        <div style="width:40px; height:40px; border-radius:10px; background:#f59e0b; color:#fff; display:flex; align-items:center; justify-content:center; font-size:18px; flex-shrink:0;">
                            <i class="fa-solid fa-keyboard"></i>
                        </div>
                        <div>
                            <div style="font-size:14.5px; font-weight:800; color:#78350f;">Bulk Marks Entry Grid</div>
                            <div style="font-size:12.5px; color:#92400e;">নিচের ফিল্টারে <strong>Exam + Class + Section + Subject</strong> বাছাই করে Apply চাপলে ওই section-এর সব student রোল অনুযায়ী এক টেবিলে চলে আসবে।</div>
                        </div>
                    </div>
                    <button type="button" onclick="focusBulkGridOrFilter()" style="background:#d97706; color:#fff; border:none; padding:8px 16px; border-radius:8px; font-size:12.5px; font-weight:700; cursor:pointer;">
                        <i class="fa-solid fa-arrow-down"></i> Select Filter &amp; Open Grid
                    </button>
                </div>
            <?php endif; ?>

            <!-- KPI Metric Summary Cards -->
            <?php 
                $total_entries = count($marks_list);
                $passed_count = 0;
                $failed_count = 0;
                $total_score = 0;

                foreach ($marks_list as $mk) {
                    $total_score += floatval($mk->obtained_marks);
                    if ($mk->grade === 'F' || floatval($mk->obtained_marks) < 33) {
                        $failed_count++;
                    } else {
                        $passed_count++;
                    }
                }

                $avg_score = $total_entries > 0 ? round($total_score / $total_entries, 1) : 0;
                $pass_rate = $total_entries > 0 ? round(($passed_count / $total_entries) * 100, 1) : 0;
            ?>
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon stat-icon-amber">
                        <i class="fa-solid fa-file-lines"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo $total_entries; ?></div>
                        <div class="stat-label">Evaluated Entries</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-emerald">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo $pass_rate; ?>%</div>
                        <div class="stat-label">Pass Rate (<?php echo $passed_count; ?> Passed)</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-blue">
                        <i class="fa-solid fa-chart-line"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo $avg_score; ?> <span style="font-size: 13px; color: #94a3b8; font-weight: 600;">/ 100</span></div>
                        <div class="stat-label">Average Score</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-rose">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo $failed_count; ?></div>
                        <div class="stat-label">Needs Improvement (Fail)</div>
                    </div>
                </div>
            </div>

            <!-- Filter Controls Panel -->
            <div class="filter-panel">
                <form method="GET" action="<?php echo site_url('institution/exam_marks'); ?>">
                    <div class="filter-grid">
                        <div>
                            <label class="form-label"><i class="fa-solid fa-file-lines text-amber-500 mr-1"></i> Select Exam</label>
                            <select name="exam_id" class="form-control">
                                <option value="">All Exams (Show All)</option>
                                <?php foreach ($exams as $ex): ?>
                                    <option value="<?php echo $ex->id; ?>" <?php echo ($exam_id == $ex->id) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars((string)($ex->name ?? '')); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div>
                            <label class="form-label"><i class="fa-solid fa-graduation-cap text-amber-500 mr-1"></i> Select Class</label>
                            <select name="class_id" class="form-control">
                                <option value="">All Classes (Show All)</option>
                                <?php foreach ($classes as $c): ?>
                                    <option value="<?php echo $c->id; ?>" <?php echo ($class_id == $c->id) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars((string)($c->name ?? '')); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div>
                            <label class="form-label"><i class="fa-solid fa-layer-group text-amber-500 mr-1"></i> Select Section</label>
                            <select name="section_id" class="form-control">
                                <option value="">All Sections</option>
                                <?php if (!empty($sections)): ?>
                                    <?php foreach ($sections as $sec): ?>
                                        <option value="<?php echo intval($sec->id); ?>" data-class="<?php echo intval($sec->class_id); ?>" <?php echo (intval($section_id ?? 0) === intval($sec->id)) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars((string)($sec->name ?? '')); ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>

                        <div>
                            <label class="form-label"><i class="fa-solid fa-book text-amber-500 mr-1"></i> Select Subject</label>
                            <select name="subject_id" class="form-control">
                                <option value="">All Subjects (Show All)</option>
                                <?php foreach ($subjects as $s): ?>
                                    <option value="<?php echo $s->id; ?>" data-class="<?php echo intval($s->class_id); ?>" <?php echo ($subject_id == $s->id) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars((string)($s->name ?? '')); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="filter-actions">
                            <button type="submit" class="btn-filter">
                                <i class="fa-solid fa-filter"></i> Filter
                            </button>
                            <?php if (!empty($exam_id) || !empty($class_id) || !empty($subject_id)): ?>
                                <a href="<?php echo site_url('institution/exam_marks'); ?>" class="btn-reset" title="Reset Filters">
                                    <i class="fa-solid fa-rotate-left"></i> Reset
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Marks Register Table Card -->
            <div class="card-main">
                <div class="card-header-bar">
                    <h2 class="card-header-title">
                        <i class="fa-solid fa-clipboard-check text-amber-500"></i>
                        Student Marks Register
                        <span style="font-size: 12px; font-weight: 700; color: #64748b; background: #f1f5f9; padding: 2px 8px; border-radius: 12px;">
                            <?php echo count($marks_list); ?> Results
                        </span>
                    </h2>
                    <div class="search-box-wrap">
                        <i class="fa-solid fa-search"></i>
                        <input type="text" id="marksSearchInput" class="search-box-input" placeholder="Search student name, roll, subject..." onkeyup="filterMarksTable()">
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="custom-table" id="marksTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Student Information</th>
                                <th>Class & Section</th>
                                <th>Subject</th>
                                <th>Exam Master</th>
                                <th>Obtained Marks</th>
                                <th>Grade & GPA</th>
                                <th>Remarks</th>
                                <th style="text-align: right;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($marks_list)): ?>
                                <tr>
                                    <td colspan="9">
                                        <div class="empty-state">
                                            <i class="fa-solid fa-clipboard-list"></i>
                                            <h4>No Marks Records Found</h4>
                                            <p>No evaluation records match your filter criteria. Click <strong>+ Record Marks</strong> to enter grades.</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($marks_list as $idx => $mk): ?>
                                    <?php 
                                        $full_name = trim(($mk->first_name ?? '') . ' ' . ($mk->last_name ?? ''));
                                        if (empty($full_name)) {
                                            $full_name = !empty($mk->student_name) ? $mk->student_name : 'Student #' . $mk->student_id;
                                        }
                                        $initials = strtoupper(substr($full_name, 0, 1));
                                    ?>
                                    <tr>
                                        <td style="font-weight: 700; color: #94a3b8; width: 40px;"><?php echo $idx + 1; ?></td>
                                        <td>
                                            <div class="student-cell">
                                                <div class="student-avatar"><?php echo $initials; ?></div>
                                                <div>
                                                    <div class="student-name"><?php echo htmlspecialchars($full_name); ?></div>
                                                    <div class="student-roll">Roll No: #<?php echo htmlspecialchars($mk->roll_no ?? 'N/A'); ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div style="font-weight: 700; color: #1e293b;"><?php echo htmlspecialchars($mk->class_name ?? 'Class #' . $mk->class_id); ?></div>
                                        </td>
                                        <td>
                                            <span class="subject-pill">
                                                <i class="fa-solid fa-book-open"></i>
                                                <?php echo htmlspecialchars($mk->subject_name ?? 'Subject #' . $mk->subject_id); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div style="font-weight: 600; color: #475569; font-size: 13px;"><?php echo htmlspecialchars($mk->exam_name ?? 'Exam #' . $mk->exam_id); ?></div>
                                        </td>
                                        <td>
                                            <div class="marks-val">
                                                <?php echo number_format(floatval($mk->obtained_marks ?? 0), 1); ?> <span style="font-size: 11.5px; font-weight: 600; color: #94a3b8;">/ 100</span>
                                            </div>
                                        </td>
                                        <td>
                                            <?php 
                                            $gr = $mk->grade ?? 'A+';
                                            $badge_cls = 'badge-grade-aplus';
                                            if (strpos($gr, 'A') === 0) $badge_cls = 'badge-grade-a';
                                            elseif (strpos($gr, 'B') === 0 || strpos($gr, 'C') === 0 || strpos($gr, 'D') === 0) $badge_cls = 'badge-grade-b';
                                            elseif ($gr === 'F') $badge_cls = 'badge-grade-fail';
                                            ?>
                                            <div style="display: flex; align-items: center; gap: 6px;">
                                                <span class="badge-grade <?php echo $badge_cls; ?>">
                                                    <?php echo htmlspecialchars($gr); ?>
                                                </span>
                                                <span style="font-weight: 700; font-size: 12px; color: #64748b;">(<?php echo number_format(floatval($mk->gpa ?? 0), 2); ?>)</span>
                                            </div>
                                        </td>
                                        <td>
                                            <span style="font-size: 12.5px; color: #64748b; font-style: italic;">
                                                <?php echo htmlspecialchars($mk->remarks ?? 'Evaluated'); ?>
                                            </span>
                                        </td>
                                        <td style="text-align: right;">
                                            <div class="action-btn-group">
                                                <button type="button" class="action-btn edit-btn" title="Edit Marks" onclick='openEditModal(<?php echo json_encode($mk, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP); ?>)'>
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </button>
                                                <form method="POST" action="<?php echo site_url('institution/exam_marks'); ?>" style="display: inline-block; margin: 0;" onsubmit="return confirm('Are you sure you want to delete this marks entry?');">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="id" value="<?php echo $mk->id; ?>">
                                                    <button type="submit" class="action-btn delete-btn" title="Delete Entry">
                                                        <i class="fa-solid fa-trash-can"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>

    <!-- Add / Edit Modal -->
    <div id="marksModalBackdrop" class="custom-modal-backdrop">
        <div class="custom-modal">
            <div class="custom-modal-header">
                <h3 class="custom-modal-title" id="modalTitle">
                    <i class="fa-solid fa-pen-to-square text-amber-500"></i> Record Student Marks
                </h3>
                <button type="button" class="custom-modal-close" onclick="closeModal()">&times;</button>
            </div>
            <form method="POST" action="<?php echo site_url('institution/exam_marks'); ?>">
                <input type="hidden" name="action" id="formAction" value="add">
                <input type="hidden" name="id" id="marksId" value="">

                <div class="custom-modal-body">
                    <div id="addFieldsGroup">
                        <div style="margin-bottom: 16px;">
                            <label class="form-label">Select Exam *</label>
                            <select name="exam_id" id="mkExamId" class="form-control" required>
                                <?php foreach ($exams as $ex): ?>
                                    <option value="<?php echo $ex->id; ?>"><?php echo htmlspecialchars((string)($ex->name ?? '')); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 14px; margin-bottom: 16px;">
                            <div>
                                <label class="form-label">Class *</label>
                                <select name="class_id" id="mkClassId" class="form-control" required>
                                    <?php foreach ($classes as $c): ?>
                                        <option value="<?php echo $c->id; ?>"><?php echo htmlspecialchars((string)($c->name ?? '')); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div>
                                <label class="form-label">Section *</label>
                                <select name="section_id" id="mkSectionId" class="form-control">
                                    <option value="">All Sections</option>
                                    <?php foreach ($sections as $sec): ?>
                                        <option value="<?php echo intval($sec->id); ?>" data-class="<?php echo intval($sec->class_id ?? 0); ?>"><?php echo htmlspecialchars((string)($sec->name ?? '')); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div>
                                <label class="form-label">Subject *</label>
                                <select name="subject_id" id="mkSubjectId" class="form-control" required>
                                    <?php foreach ($subjects as $sub): ?>
                                        <option value="<?php echo $sub->id; ?>" data-class="<?php echo intval($sub->class_id); ?>"><?php echo htmlspecialchars((string)($sub->name ?? '')); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div style="margin-bottom: 16px;">
                            <label class="form-label">Select Student *</label>
                            <select name="student_id" id="mkStudentId" class="form-control" required>
                                <?php foreach ($students as $stu): ?>
                                    <?php 
                                        $s_name = trim(($stu->first_name ?? '') . ' ' . ($stu->last_name ?? ''));
                                        if (empty($s_name)) $s_name = 'Student #' . $stu->id;
                                    ?>
                                    <option value="<?php echo $stu->id; ?>" data-class="<?php echo intval($stu->class_id ?? 0); ?>" data-section="<?php echo intval($stu->section_id ?? 0); ?>"><?php echo htmlspecialchars($s_name); ?> (Roll: <?php echo htmlspecialchars($stu->roll_no ?? 'N/A'); ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 12px; margin-bottom: 16px;">
                        <div>
                            <label class="form-label">Obtained Marks *</label>
                            <input type="number" step="0.5" name="obtained_marks" id="mkObtained" class="form-control" placeholder="e.g. 85" required oninput="calcGradeGpa(this.value)">
                        </div>
                        <div>
                            <label class="form-label">Grade</label>
                            <input type="text" name="grade" id="mkGrade" class="form-control" placeholder="A+">
                        </div>
                        <div>
                            <label class="form-label">GPA</label>
                            <input type="number" step="0.01" name="gpa" id="mkGpa" class="form-control" placeholder="5.00">
                        </div>
                    </div>

                    <div>
                        <label class="form-label">Teacher Assessment Remarks</label>
                        <input type="text" name="remarks" id="mkRemarks" class="form-control" placeholder="e.g. Excellent conceptual grasp" value="Good performance">
                    </div>
                </div>

                <div class="custom-modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeModal()">Cancel</button>
                    <button type="submit" class="btn-submit">
                        <i class="fa-solid fa-check mr-1"></i> Save Marks
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function calcGradeGpa(val) {
            const m = parseFloat(val);
            let gr = 'F', gpa = 0.00;
            if (m >= 80) { gr = 'A+'; gpa = 5.00; }
            else if (m >= 70) { gr = 'A'; gpa = 4.00; }
            else if (m >= 60) { gr = 'A-'; gpa = 3.50; }
            else if (m >= 50) { gr = 'B'; gpa = 3.00; }
            else if (m >= 40) { gr = 'C'; gpa = 2.00; }
            else if (m >= 33) { gr = 'D'; gpa = 1.00; }
            
            if (!isNaN(m)) {
                document.getElementById('mkGrade').value = gr;
                document.getElementById('mkGpa').value = gpa.toFixed(2);
            }
        }

        function openAddModal() {
            document.getElementById('modalTitle').innerHTML = '<i class="fa-solid fa-pen-to-square text-amber-500"></i> Record Student Marks';
            document.getElementById('formAction').value = 'add';
            document.getElementById('marksId').value = '';
            document.getElementById('addFieldsGroup').style.display = 'block';
            document.getElementById('mkObtained').value = '';
            document.getElementById('mkGrade').value = '';
            document.getElementById('mkGpa').value = '';
            document.getElementById('mkRemarks').value = 'Good performance';
            document.getElementById('marksModalBackdrop').style.display = 'flex';
        }

        function openEditModal(mk) {
            document.getElementById('modalTitle').innerHTML = '<i class="fa-solid fa-pen-nib text-amber-500"></i> Edit Student Marks';
            document.getElementById('formAction').value = 'edit';
            document.getElementById('marksId').value = mk.id;
            document.getElementById('addFieldsGroup').style.display = 'none';
            document.getElementById('mkObtained').value = mk.obtained_marks || '';
            document.getElementById('mkGrade').value = mk.grade || '';
            document.getElementById('mkGpa').value = mk.gpa || '';
            document.getElementById('mkRemarks').value = mk.remarks || '';
            document.getElementById('marksModalBackdrop').style.display = 'flex';
        }

        function closeModal() {
            document.getElementById('marksModalBackdrop').style.display = 'none';
        }

        window.onclick = function(e) {
            const modal = document.getElementById('marksModalBackdrop');
            if (e.target === modal) {
                closeModal();
            }
        };

        function filterMarksTable() {
            var input = document.getElementById("marksSearchInput");
            var filter = input.value.toLowerCase();
            var table = document.getElementById("marksTable");
            var trs = table.getElementsByTagName("tr");

            for (var i = 1; i < trs.length; i++) {
                var row = trs[i];
                var text = row.textContent || row.innerText;
                if (text.toLowerCase().indexOf(filter) > -1) {
                    row.style.display = "";
                } else {
                    row.style.display = "none";
                }
            }
        }
    </script>
<script>
var BM_MAX = <?php echo floatval($active_subject_max ?? 100); ?>;
function calcBulkMarkGrade(sid) {
    var inp = document.getElementById('bm_' + sid);
    var out = document.getElementById('bg_' + sid);
    if (!inp || !out) return;
    if (inp.value === '') { out.textContent = '—'; inp.style.borderColor = '#cbd5e1'; return; }
    var v = parseFloat(inp.value);
    if (isNaN(v) || v < 0 || v > BM_MAX) {
        inp.style.borderColor = '#dc2626';
        out.innerHTML = '<span style="color:#dc2626;">Max ' + BM_MAX + '!</span>';
        return;
    }
    inp.style.borderColor = '#cbd5e1';
    var pct = BM_MAX > 0 ? (v / BM_MAX) * 100 : 0;
    var g = 'F', gpa = '0.00';
    if (pct >= 80) { g = 'A+'; gpa = '5.00'; }
    else if (pct >= 70) { g = 'A'; gpa = '4.00'; }
    else if (pct >= 60) { g = 'A-'; gpa = '3.50'; }
    else if (pct >= 50) { g = 'B'; gpa = '3.00'; }
    else if (pct >= 40) { g = 'C'; gpa = '2.00'; }
    else if (pct >= 33) { g = 'D'; gpa = '1.00'; }
    out.textContent = g + ' (' + gpa + ')';
}
function toggleBulkMarkAbsent(sid) {
    var cb = document.getElementById('ba_' + sid);
    var inp = document.getElementById('bm_' + sid);
    var out = document.getElementById('bg_' + sid);
    if (!cb || !inp || !out) return;
    if (cb.checked) {
        inp.value = '';
        inp.disabled = true;
        out.innerHTML = '<span style="color:#dc2626;">AB (0.00)</span>';
    } else {
        inp.disabled = false;
        out.textContent = '—';
        inp.focus();
    }
}
function bulkMarkKeyNav(e, idx) {
    if (e.key === 'Enter') {
        e.preventDefault();
        var next = document.querySelector('.bulk-mark-inp[data-idx="' + (idx + 1) + '"]:not(:disabled)');
        if (next) { next.focus(); next.select(); }
    }
}
</script>
<?php $this->load->view('institution/includes/footer'); ?>
<script>
function focusBulkGridOrFilter() {
    var firstInp = document.querySelector('.bulk-mark-inp:not(:disabled)');
    if (firstInp) {
        firstInp.scrollIntoView({ behavior: 'smooth', block: 'center' });
        setTimeout(function() { firstInp.focus(); firstInp.select(); }, 250);
        return;
    }
    var panel = document.querySelector('.filter-panel');
    if (panel) {
        panel.scrollIntoView({ behavior: 'smooth', block: 'center' });
        panel.style.transition = 'box-shadow 0.3s ease';
        panel.style.boxShadow = '0 0 0 4px rgba(245, 158, 11, 0.35)';
        setTimeout(function() { panel.style.boxShadow = ''; }, 1800);
        var sel = panel.querySelector('select[name="exam_id"]');
        if (sel) sel.focus();
    }
}
document.addEventListener('DOMContentLoaded', function() {
    const clsSel = document.getElementById('mkClassId');
    const secSel = document.getElementById('mkSectionId');
    const subSel = document.getElementById('mkSubjectId');
    const stuSel = document.getElementById('mkStudentId');

    const masterSecs = secSel ? Array.from(secSel.options).map(o => ({ value: o.value, text: o.text, classId: o.dataset.class || '' })) : [];
    const masterSubs = subSel ? Array.from(subSel.options).map(o => ({ value: o.value, text: o.text, classId: o.dataset.class || '' })) : [];
    const masterStus = stuSel ? Array.from(stuSel.options).map(o => ({ value: o.value, text: o.text, classId: o.dataset.class || '', sectionId: o.dataset.section || '' })) : [];

    function rebuildStudents() {
        if (!stuSel) return;
        const cid = clsSel ? String(clsSel.value || '') : '';
        const sid = secSel ? String(secSel.value || '') : '';
        const prev = stuSel.value;
        stuSel.innerHTML = '';
        const filtered = masterStus.filter(o => {
            if (cid && o.classId !== cid) return false;
            if (sid && o.sectionId !== sid) return false;
            return true;
        });
        if (!filtered.length) {
            const opt = document.createElement('option');
            opt.value = '';
            opt.textContent = 'No students in this class/section';
            stuSel.appendChild(opt);
            return;
        }
        filtered.forEach(o => {
            const opt = document.createElement('option');
            opt.value = o.value;
            opt.textContent = o.text;
            opt.dataset.class = o.classId;
            opt.dataset.section = o.sectionId;
            stuSel.appendChild(opt);
        });
        if (filtered.some(o => o.value === prev)) stuSel.value = prev;
    }

    function rebuildByClass() {
        const cid = clsSel ? String(clsSel.value || '') : '';
        if (secSel) {
            const prevSec = secSel.value;
            secSel.innerHTML = '<option value="">All Sections</option>';
            masterSecs.filter(o => o.value !== '' && (!cid || o.classId === cid)).forEach(o => {
                const opt = document.createElement('option');
                opt.value = o.value;
                opt.textContent = o.text;
                opt.dataset.class = o.classId;
                secSel.appendChild(opt);
            });
            if (Array.from(secSel.options).some(o => o.value === prevSec)) secSel.value = prevSec;
        }
        if (subSel) {
            const prevSub = subSel.value;
            subSel.innerHTML = '';
            masterSubs.filter(o => !cid || o.classId === cid).forEach(o => {
                const opt = document.createElement('option');
                opt.value = o.value;
                opt.textContent = o.text;
                opt.dataset.class = o.classId;
                subSel.appendChild(opt);
            });
            if (Array.from(subSel.options).some(o => o.value === prevSub)) subSel.value = prevSub;
        }
        rebuildStudents();
    }

    if (clsSel) clsSel.addEventListener('change', rebuildByClass);
    if (secSel) secSel.addEventListener('change', rebuildStudents);
    rebuildByClass();
});
</script>
</body>
</html>
