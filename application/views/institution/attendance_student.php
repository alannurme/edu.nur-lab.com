<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Student Daily Attendance', 'institution' => $institution)); ?>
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

        .btn-save-attendance {
            background: linear-gradient(135deg, #10b981, #059669);
            color: #ffffff;
            border: none;
            padding: 10px 24px;
            border-radius: var(--radius-md);
            font-weight: 700;
            font-size: 13.5px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 14px rgba(16, 185, 129, 0.3);
            transition: all 0.2s ease;
        }

        .btn-save-attendance:hover {
            transform: translateY(-1.5px);
            box-shadow: 0 6px 18px rgba(16, 185, 129, 0.4);
            color: #ffffff;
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
        .stat-icon-rose { background: #fff1f2; color: #e11d48; }
        .stat-icon-blue { background: #eff6ff; color: #2563eb; }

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

        .filter-grid {
            display: grid;
            grid-template-columns: 1fr 1fr auto;
            gap: 16px;
            align-items: flex-end;
        }

        @media (max-width: 768px) {
            .filter-grid {
                grid-template-columns: 1fr;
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
            padding: 10px 22px;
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

        /* Quick Bulk Marking Bar */
        .bulk-bar {
            background: #f8fafc;
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-md);
            padding: 12px 18px;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }

        .bulk-label {
            font-size: 12.5px;
            font-weight: 700;
            color: var(--text-heading);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .bulk-btn-group {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .btn-bulk-chip {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 11.5px;
            font-weight: 700;
            border: 1px solid var(--border-soft);
            background: #ffffff;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .btn-bulk-chip:hover {
            transform: translateY(-1px);
        }

        .btn-bulk-present { color: #15803d; border-color: #bbf7d0; background: #f0fdf4; }
        .btn-bulk-absent { color: #dc2626; border-color: #fecaca; background: #fef2f2; }
        .btn-bulk-late { color: #b45309; border-color: #fde68a; background: #fffbeb; }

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

        /* Student Cell Profile */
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

        .student-reg {
            font-size: 11.5px;
            font-weight: 600;
            color: #64748b;
            margin-top: 2px;
        }

        /* Radio Chip Group */
        .status-radio-group {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .radio-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            padding: 5px 12px;
            border-radius: 20px;
            border: 1px solid var(--border-soft);
            background: #ffffff;
            transition: all 0.15s ease;
            user-select: none;
        }

        .radio-chip input[type="radio"] {
            margin: 0;
            cursor: pointer;
        }

        .chip-present:has(input:checked) { background: #dcfce7; border-color: #86efac; color: #15803d; }
        .chip-late:has(input:checked) { background: #fef3c7; border-color: #fde68a; color: #b45309; }
        .chip-absent:has(input:checked) { background: #fee2e2; border-color: #fca5a5; color: #b91c1c; }
        .chip-half:has(input:checked) { background: #e0f2fe; border-color: #bae6fd; color: #0369a1; }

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

        @media print {
            .page-header-wrap .header-actions,
            .filter-panel,
            .bulk-bar,
            .search-box-wrap,
            .btn-save-attendance,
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
                        <i class="fa-solid fa-user-check text-amber-500"></i>
                        Student Daily Attendance
                    </h1>
                    <p class="page-subtitle">Record daily attendance, punctuality, and leaves for <strong><?php echo htmlspecialchars(!empty($institution->school_name) ? $institution->school_name : ($institution->branch_name ?: 'Branch')); ?></strong></p>
                </div>
                <div class="header-actions">
                    <button type="button" onclick="window.print()" class="btn-action-outline">
                        <i class="fa-solid fa-print"></i> Print Sheet
                    </button>
                </div>
            </div>

            <!-- KPI Metric Summary Cards -->
            <?php 
                $total_students = count($students);
                $present_count = 0;
                $absent_count = 0;
                $late_count = 0;
                $unmarked_count = 0;

                foreach ($students as $stu) {
                    $st = isset($attendance_logs[$stu->id]) ? $attendance_logs[$stu->id]->status : '';
                    if ($st === 'present') $present_count++;
                    elseif ($st === 'absent') $absent_count++;
                    elseif ($st === 'late' || $st === 'half_day') $late_count++;
                    else $unmarked_count++;
                }

                $marked_count = $present_count + $absent_count + $late_count;
                $present_rate = $marked_count > 0 ? round(($present_count / $marked_count) * 100, 1) : 0;
            ?>
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon stat-icon-amber">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo $total_students; ?></div>
                        <div class="stat-label">Total Students</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-emerald">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <div>
                        <div class="stat-value">
                            <?php if ($marked_count === 0): ?>
                                <span style="font-size:15px; color:#94a3b8; font-weight:700;">Not marked</span>
                            <?php else: ?>
                                <?php echo $present_count; ?> <span style="font-size: 13px; color: #94a3b8; font-weight: 600;">(<?php echo $present_rate; ?>%)</span>
                            <?php endif; ?>
                        </div>
                        <div class="stat-label">Present Today</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-rose">
                        <i class="fa-solid fa-circle-xmark"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo $absent_count; ?></div>
                        <div class="stat-label">Absent Students</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-blue">
                        <i class="fa-solid fa-clock"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo $late_count; ?></div>
                        <div class="stat-label">Late / Half Day</div>
                    </div>
                </div>
            </div>

            <!-- Filter Controls Panel -->
            <div class="filter-panel">
                <form method="GET" action="<?php echo site_url('institution/attendance_student'); ?>">
                    <div class="filter-grid">
                        <div>
                            <label class="form-label"><i class="fa-solid fa-graduation-cap text-amber-500 mr-1"></i> Select Class *</label>
                            <select name="class_id" class="form-control" required onchange="this.form.submit()">
                                <?php foreach ($classes as $c): ?>
                                    <option value="<?php echo $c->id; ?>" <?php echo ($class_id == $c->id) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars((string)($c->name ?? '')); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div>
                            <label class="form-label"><i class="fa-solid fa-layer-group text-amber-500 mr-1"></i> Section</label>
                            <select name="section_id" class="form-control" onchange="this.form.submit()">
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
                            <label class="form-label"><i class="fa-regular fa-calendar-days text-amber-500 mr-1"></i> Attendance Date *</label>
                            <input type="date" name="attendance_date" class="form-control" value="<?php echo htmlspecialchars($attendance_date); ?>" required onchange="this.form.submit()">
                        </div>

                        <div>
                            <button type="submit" class="btn-filter">
                                <i class="fa-solid fa-magnifying-glass"></i> Manage Roll
                            </button>
                        </div>

                        <div>
                            <a href="<?php echo site_url('institution/attendance_student?view=monthly&class_id=' . intval($class_id) . '&section_id=' . intval($section_id ?? 0) . '&month=' . urlencode($month ?? date('Y-m'))); ?>" class="btn-filter" style="background:#0f172a; color:#fff; text-decoration:none; display:inline-flex; align-items:center; gap:6px; justify-content:center;">
                                <i class="fa-solid fa-table-cells"></i> Monthly Register
                            </a>
                        </div>
                    </div>
                </form>
            </div>

            <?php if (($view_mode ?? 'daily') === 'monthly'): ?>
                <?php
                    $m_str = $month ?? date('Y-m');
                    $m_days = (int)date('t', strtotime($m_str . '-01'));
                    $m_label = date('F Y', strtotime($m_str . '-01'));
                ?>
                <style>
                    @media print {
                        @page { size: A4 landscape; margin: 8mm; }
                        .filter-panel, .stats-grid, .page-header-wrap .header-actions, .monthly-ctrl-bar { display: none !important; }
                    }
                    .monthly-grid-tbl th, .monthly-grid-tbl td {
                        border: 1px solid #e2e8f0;
                        padding: 4px 5px;
                        font-size: 11px;
                        text-align: center;
                        white-space: nowrap;
                    }
                    .monthly-grid-tbl thead th { background: #f8fafc; font-weight: 800; color: #334155; }
                    .mg-p { background: #dcfce7; color: #166534; font-weight: 800; }
                    .mg-a { background: #fee2e2; color: #991b1b; font-weight: 800; }
                    .mg-l { background: #fef3c7; color: #92400e; font-weight: 800; }
                    .mg-lv { background: #e0f2fe; color: #075985; font-weight: 800; }
                </style>
                <div class="card-main">
                    <div class="card-header-bar monthly-ctrl-bar" style="flex-wrap:wrap; gap:10px;">
                        <h2 class="card-header-title">
                            <i class="fa-solid fa-table-cells text-amber-500"></i>
                            Monthly Attendance Register — <?php echo htmlspecialchars($m_label); ?>
                        </h2>
                        <form method="GET" action="<?php echo site_url('institution/attendance_student'); ?>" style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
                            <input type="hidden" name="view" value="monthly">
                            <input type="hidden" name="class_id" value="<?php echo intval($class_id); ?>">
                            <input type="hidden" name="section_id" value="<?php echo intval($section_id ?? 0); ?>">
                            <input type="month" name="month" value="<?php echo htmlspecialchars($m_str); ?>" class="form-control" style="padding:6px 10px; font-size:12.5px;" onchange="this.form.submit()">
                            <button type="button" onclick="window.print()" class="btn-save-attendance" style="background:#0f172a; padding:7px 14px; font-size:12.5px;">
                                <i class="fa-solid fa-print"></i> Print Register
                            </button>
                            <a href="<?php echo site_url('institution/attendance_student?class_id=' . intval($class_id) . '&section_id=' . intval($section_id ?? 0)); ?>" class="btn-bulk-chip" style="text-decoration:none;">
                                &larr; Daily View
                            </a>
                        </form>
                    </div>
                    <div style="overflow-x:auto; padding:14px;">
                        <table class="monthly-grid-tbl no-auto-enhance" style="width:100%; border-collapse:collapse;">
                            <thead>
                                <tr>
                                    <th style="width:44px;">Roll</th>
                                    <th style="text-align:left; min-width:150px;">Student</th>
                                    <?php for ($d = 1; $d <= $m_days; $d++): ?>
                                        <th style="min-width:22px;"><?php echo $d; ?></th>
                                    <?php endfor; ?>
                                    <th>P</th>
                                    <th>A</th>
                                    <th>L</th>
                                    <th>%</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($students)): ?>
                                    <tr><td colspan="<?php echo $m_days + 6; ?>" style="padding:20px; color:#64748b;">No students found.</td></tr>
                                <?php else: foreach ($students as $ms):
                                    $ml = $monthly_logs[intval($ms->id)] ?? array();
                                    $p_cnt = 0; $a_cnt = 0; $l_cnt = 0; $tot_m = 0;
                                    $m_name = trim(($ms->first_name ?? '') . ' ' . ($ms->last_name ?? ''));
                                ?>
                                    <tr>
                                        <td style="font-weight:700;"><?php echo htmlspecialchars((string)($ms->roll_no ?: '-')); ?></td>
                                        <td style="text-align:left; font-weight:700; color:#0f172a;"><?php echo htmlspecialchars($m_name !== '' ? $m_name : ('#' . $ms->id)); ?></td>
                                        <?php for ($d = 1; $d <= $m_days; $d++):
                                            $st_d = $ml[$d] ?? '';
                                            $cls_d = ''; $lbl_d = '·';
                                            if ($st_d === 'present') { $cls_d = 'mg-p'; $lbl_d = 'P'; $p_cnt++; $tot_m++; }
                                            elseif ($st_d === 'absent') { $cls_d = 'mg-a'; $lbl_d = 'A'; $a_cnt++; $tot_m++; }
                                            elseif ($st_d === 'late') { $cls_d = 'mg-l'; $lbl_d = 'L'; $l_cnt++; $tot_m++; }
                                            elseif ($st_d === 'leave') { $cls_d = 'mg-lv'; $lbl_d = 'Lv'; $tot_m++; }
                                            elseif ($st_d === 'half_day') { $cls_d = 'mg-l'; $lbl_d = 'H'; $p_cnt++; $tot_m++; }
                                        ?>
                                            <td class="<?php echo $cls_d; ?>"><?php echo $lbl_d; ?></td>
                                        <?php endfor; ?>
                                        <td style="font-weight:800; color:#166534;"><?php echo $p_cnt; ?></td>
                                        <td style="font-weight:800; color:#991b1b;"><?php echo $a_cnt; ?></td>
                                        <td style="font-weight:800; color:#92400e;"><?php echo $l_cnt; ?></td>
                                        <td style="font-weight:800;"><?php echo $tot_m > 0 ? round((($p_cnt + $l_cnt) / $tot_m) * 100) . '%' : '—'; ?></td>
                                    </tr>
                                <?php endforeach; endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Attendance Sheet Form & Table -->
            <div style="<?php echo (($view_mode ?? 'daily') === 'monthly') ? 'display:none;' : ''; ?>">
            <form method="POST" action="<?php echo site_url('institution/attendance_student'); ?>">
                <input type="hidden" name="action" value="mark_attendance">
                <input type="hidden" name="class_id" value="<?php echo htmlspecialchars($class_id); ?>">
                <input type="hidden" name="attendance_date" value="<?php echo htmlspecialchars($attendance_date); ?>">

                <div class="card-main">
                    <div class="card-header-bar">
                        <h2 class="card-header-title">
                            <i class="fa-solid fa-clipboard-user text-amber-500"></i>
                            Attendance Roll Register
                            <span style="font-size: 12px; font-weight: 700; color: #64748b; background: #f1f5f9; padding: 2px 8px; border-radius: 12px;">
                                Date: <?php echo date('d M, Y', strtotime($attendance_date)); ?>
                            </span>
                        </h2>
                        
                        <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                            <div class="search-box-wrap">
                                <i class="fa-solid fa-search"></i>
                                <input type="text" id="attendanceSearchInput" class="search-box-input" placeholder="Search student name, roll..." onkeyup="filterAttendanceTable()">
                            </div>
                            <?php if (!empty($students)): ?>
                                <label style="display:inline-flex; align-items:center; gap:6px; font-size:12px; font-weight:700; color:#92400e; background:#fffbeb; border:1px solid #fde68a; padding:7px 10px; border-radius:8px; cursor:pointer;" title="Send SMS notification to guardian of absent/late students when saving">
                                    <input type="checkbox" name="send_absent_sms" value="1" style="width:14px; height:14px;">
                                    <i class="fa-solid fa-comment-sms"></i> SMS Absent Guardian
                                </label>
                                <button type="submit" class="btn-save-attendance">
                                    <i class="fa-solid fa-check-double"></i> Save Attendance
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php if (!empty($students)): ?>
                        <!-- Quick Bulk Marking Toolbar -->
                        <div style="padding: 16px 24px 0 24px;">
                            <div class="bulk-bar">
                                <div class="bulk-label">
                                    <i class="fa-solid fa-wand-magic-sparkles text-amber-500"></i>
                                    <span>Quick Mark All As:</span>
                                </div>
                                <div class="bulk-btn-group">
                                    <button type="button" class="btn-bulk-chip btn-bulk-present" onclick="markAllStatus('present')">
                                        <i class="fa-solid fa-check mr-1"></i> Mark All Present
                                    </button>
                                    <button type="button" class="btn-bulk-chip btn-bulk-late" onclick="markAllStatus('late')">
                                        <i class="fa-solid fa-clock mr-1"></i> Mark All Late
                                    </button>
                                    <button type="button" class="btn-bulk-chip btn-bulk-absent" onclick="markAllStatus('absent')">
                                        <i class="fa-solid fa-xmark mr-1"></i> Mark All Absent
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="table-responsive">
                        <table class="custom-table" id="attendanceTable">
                            <thead>
                                <tr>
                                    <th style="width: 70px;">Roll No</th>
                                    <th>Student Information</th>
                                    <th>Attendance Status</th>
                                    <th>Teacher Remarks / Notes</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($students)): ?>
                                    <tr>
                                        <td colspan="4">
                                            <div class="empty-state">
                                                <i class="fa-solid fa-users-slash"></i>
                                                <h4>No Students Found in this Class</h4>
                                                <p>Please select another class or add students from Admissions.</p>
                                            </div>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($students as $stu): 
                                        $curr_st = isset($attendance_logs[$stu->id]) ? $attendance_logs[$stu->id]->status : '';
                                        $curr_rem = isset($attendance_logs[$stu->id]) ? $attendance_logs[$stu->id]->remarks : '';
                                        
                                        $full_name = trim(($stu->first_name ?? '') . ' ' . ($stu->last_name ?? ''));
                                        if (empty($full_name)) {
                                            $full_name = !empty($stu->student_name) ? $stu->student_name : 'Student #' . $stu->id;
                                        }
                                        $initials = strtoupper(substr($full_name, 0, 1));
                                    ?>
                                        <tr>
                                            <td style="font-weight: 800; color: #3b82f6; font-size: 14px;">
                                                #<?php echo htmlspecialchars($stu->roll_no ?? $stu->id); ?>
                                            </td>
                                            <td>
                                                <div class="student-cell">
                                                    <div class="student-avatar"><?php echo $initials; ?></div>
                                                    <div>
                                                        <div class="student-name"><?php echo htmlspecialchars($full_name); ?></div>
                                                        <div class="student-reg">Admission No: <?php echo htmlspecialchars(!empty($stu->admission_no) ? $stu->admission_no : 'ADM-' . $stu->id); ?></div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="status-radio-group">
                                                    <label class="radio-chip chip-present">
                                                        <input type="radio" class="att-radio" name="attendance[<?php echo $stu->id; ?>]" value="present" <?php echo ($curr_st === 'present') ? 'checked' : ''; ?>>
                                                        <i class="fa-solid fa-check"></i> Present
                                                    </label>
                                                    <label class="radio-chip chip-late">
                                                        <input type="radio" class="att-radio" name="attendance[<?php echo $stu->id; ?>]" value="late" <?php echo ($curr_st === 'late') ? 'checked' : ''; ?>>
                                                        <i class="fa-solid fa-clock"></i> Late
                                                    </label>
                                                    <label class="radio-chip chip-absent">
                                                        <input type="radio" class="att-radio" name="attendance[<?php echo $stu->id; ?>]" value="absent" <?php echo ($curr_st === 'absent') ? 'checked' : ''; ?>>
                                                        <i class="fa-solid fa-xmark"></i> Absent
                                                    </label>
                                                    <label class="radio-chip chip-half">
                                                        <input type="radio" class="att-radio" name="attendance[<?php echo $stu->id; ?>]" value="half_day" <?php echo ($curr_st === 'half_day') ? 'checked' : ''; ?>>
                                                        <i class="fa-solid fa-adjust"></i> Half Day
                                                    </label>
                                                    <?php if ($curr_st === ''): ?>
                                                        <span class="att-unmarked-pill" style="font-size:11px; color:#64748b; background:#f1f5f9; border:1px solid #cbd5e1; padding:3px 8px; border-radius:20px; font-weight:700;">Not marked</span>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                            <td>
                                                <input type="text" name="remarks[<?php echo $stu->id; ?>]" class="form-control" style="padding: 7px 12px; font-size: 12.5px; max-width: 280px;" placeholder="Optional remarks, reason..." value="<?php echo htmlspecialchars($curr_rem ?? ''); ?>">
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </form>
            </div>
        </main>
    </div>

    <script>
        function markAllStatus(status) {
            var radios = document.querySelectorAll('.att-radio[value="' + status + '"]');
            radios.forEach(function(r) {
                r.checked = true;
            });
            document.querySelectorAll('.att-unmarked-pill').forEach(function(p) { p.style.display = 'none'; });
        }

        document.addEventListener('change', function(e) {
            if (e.target && e.target.classList.contains('att-radio')) {
                const grp = e.target.closest('.status-radio-group');
                if (grp) { const p = grp.querySelector('.att-unmarked-pill'); if (p) p.style.display = 'none'; }
            }
        });

        function filterAttendanceTable() {
            var input = document.getElementById("attendanceSearchInput");
            var filter = input.value.toLowerCase();
            var table = document.getElementById("attendanceTable");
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
<?php $this->load->view('institution/includes/footer'); ?>
</body>
</html>
