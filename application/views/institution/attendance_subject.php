<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Subject Wise Attendance', 'institution' => $institution)); ?>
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
            grid-template-columns: 1fr 1fr 1fr auto;
            gap: 16px;
            align-items: flex-end;
        }

        @media (max-width: 860px) {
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
            min-width: 240px;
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
                        <i class="fa-solid fa-book-bookmark text-amber-500"></i>
                        Subject Wise Attendance
                    </h1>
                    <p class="page-subtitle">Record and monitor period-by-period course subject attendance for <strong><?php echo htmlspecialchars(!empty($institution->school_name) ? $institution->school_name : ($institution->branch_name ?: 'Branch')); ?></strong></p>
                </div>
                <div class="header-actions">
                    <a href="<?php echo site_url('institution/attendance_student'); ?>" class="btn-action-outline">
                        <i class="fa-solid fa-user-check text-amber-500"></i> Daily Attendance
                    </a>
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

                foreach ($students as $stu) {
                    $st = isset($attendance_logs[$stu->id]) ? $attendance_logs[$stu->id]->status : 'present';
                    if ($st === 'present') $present_count++;
                    elseif ($st === 'absent') $absent_count++;
                    elseif ($st === 'late') $late_count++;
                }

                $present_rate = $total_students > 0 ? round(($present_count / $total_students) * 100, 1) : 0;
            ?>
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon stat-icon-amber">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo $total_students; ?></div>
                        <div class="stat-label">Enrolled Students</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-emerald">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo $present_count; ?> <span style="font-size: 13px; color: #94a3b8; font-weight: 600;">(<?php echo $present_rate; ?>%)</span></div>
                        <div class="stat-label">Subject Present</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-rose">
                        <i class="fa-solid fa-circle-xmark"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo $absent_count; ?></div>
                        <div class="stat-label">Subject Absent</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-blue">
                        <i class="fa-solid fa-clock"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo $late_count; ?></div>
                        <div class="stat-label">Late Arrival</div>
                    </div>
                </div>
            </div>

            <!-- Filter Controls Panel -->
            <div class="filter-panel">
                <form method="GET" action="<?php echo site_url('institution/attendance_subject'); ?>">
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
                            <label class="form-label"><i class="fa-solid fa-book text-amber-500 mr-1"></i> Select Subject *</label>
                            <select name="subject_id" class="form-control" required onchange="this.form.submit()">
                                <?php foreach ($subjects as $s): ?>
                                    <option value="<?php echo $s->id; ?>" data-class="<?php echo intval($s->class_id); ?>" <?php echo ($subject_id == $s->id) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars((string)($s->name ?? '')); ?>
                                    </option>
                                <?php endforeach; ?>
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
                    </div>
                </form>
            </div>

            <!-- Attendance Sheet Form & Table -->
            <form method="POST" action="<?php echo site_url('institution/attendance_subject'); ?>">
                <input type="hidden" name="action" value="mark_subject_attendance">
                <input type="hidden" name="class_id" value="<?php echo htmlspecialchars($class_id); ?>">
                <input type="hidden" name="subject_id" value="<?php echo htmlspecialchars($subject_id); ?>">
                <input type="hidden" name="attendance_date" value="<?php echo htmlspecialchars($attendance_date); ?>">

                <div class="card-main">
                    <div class="card-header-bar">
                        <div style="display: flex; align-items: center; gap: 16px; flex-wrap: wrap;">
                            <h2 class="card-header-title">
                                <i class="fa-solid fa-book-open-reader text-amber-500"></i>
                                Subject Attendance Sheet
                                <span style="font-size: 12px; font-weight: 700; color: #64748b; background: #f1f5f9; padding: 2px 8px; border-radius: 12px;">
                                    Date: <?php echo date('d M, Y', strtotime($attendance_date)); ?>
                                </span>
                            </h2>
                            <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                                <label style="font-size: 12px; font-weight: 700; color: #475569;">Period (<?php echo htmlspecialchars($day_name ?? date('l', strtotime($attendance_date))); ?>):</label>
                                <select name="period_no" id="routinePeriodSelect" class="form-control" style="width: auto; min-width: 190px; padding: 6px 10px; font-size: 12px;" onchange="applyRoutinePeriod(this)">
                                    <?php if (!empty($routine_periods)): ?>
                                        <option value="">-- Choose from Routine --</option>
                                        <?php foreach ($routine_periods as $pi => $rp):
                                            $p_lbl = 'Period ' . ($pi + 1) . ' (' . substr((string)$rp->start_time, 0, 5) . '-' . substr((string)$rp->end_time, 0, 5) . ') — ' . ($rp->subject_name ?: 'Subject');
                                        ?>
                                            <option value="Period <?php echo $pi + 1; ?>" data-subject-id="<?php echo intval($rp->subject_id); ?>" data-teacher="<?php echo htmlspecialchars((string)($rp->teacher_name ?? '')); ?>" <?php echo (intval($subject_id) === intval($rp->subject_id)) ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($p_lbl); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <option value="Period 1">Period 1</option>
                                        <option value="Period 2">Period 2</option>
                                        <option value="Period 3">Period 3</option>
                                        <option value="Period 4">Period 4</option>
                                        <option value="Period 5">Period 5</option>
                                    <?php endif; ?>
                                </select>
                                <span id="routineTeacherBadge" style="display:none; font-size:12px; font-weight:700; color:#1d4ed8; background:#eff6ff; border:1px solid #bfdbfe; padding:4px 10px; border-radius:999px;">
                                    <i class="fa-solid fa-chalkboard-user"></i> <span id="routineTeacherName"></span>
                                </span>
                            </div>
                        </div>
                        
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <div class="search-box-wrap">
                                <i class="fa-solid fa-search"></i>
                                <input type="text" id="attendanceSearchInput" class="search-box-input" placeholder="Search student, roll..." onkeyup="filterAttendanceTable()">
                            </div>
                            <?php if (!empty($students)): ?>
                                <button type="submit" class="btn-save-attendance">
                                    <i class="fa-solid fa-check-double"></i> Save Subject Attendance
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
                                    <th>Teacher Remarks / Note</th>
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
                                        $curr_st = isset($attendance_logs[$stu->id]) ? $attendance_logs[$stu->id]->status : 'present';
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
                                                </div>
                                            </td>
                                            <td>
                                                <input type="text" name="remarks[<?php echo $stu->id; ?>]" class="form-control" style="padding: 7px 12px; font-size: 12.5px; max-width: 280px;" placeholder="Optional remarks, feedback..." value="<?php echo htmlspecialchars($curr_rem ?? ''); ?>">
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </form>

        </main>
    </div>

    <script>
        function markAllStatus(status) {
            var radios = document.querySelectorAll('.att-radio[value="' + status + '"]');
            radios.forEach(function(r) {
                r.checked = true;
            });
        }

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
<script>
function applyRoutinePeriod(sel) {
    if (!sel) return;
    var opt = sel.options[sel.selectedIndex];
    var badge = document.getElementById('routineTeacherBadge');
    var nameEl = document.getElementById('routineTeacherName');
    if (!opt) return;
    var teacher = opt.getAttribute('data-teacher') || '';
    var subId = opt.getAttribute('data-subject-id') || '';
    if (teacher && badge && nameEl) {
        nameEl.textContent = teacher;
        badge.style.display = 'inline-flex';
    } else if (badge) {
        badge.style.display = 'none';
    }
    // Sync hidden subject_id inside POST form and filter form if changed
    if (subId) {
        var postSub = document.querySelector('form input[name="action"][value="mark_subject_attendance"]')?.form?.querySelector('input[name="subject_id"]');
        var filterSub = document.querySelector('select[name="subject_id"]');
        if (filterSub && String(filterSub.value) !== String(subId)) {
            if (postSub) postSub.value = subId;
            filterSub.value = subId;
        }
    }
}
document.addEventListener('DOMContentLoaded', function() {
    var sel = document.getElementById('routinePeriodSelect');
    if (sel) applyRoutinePeriod(sel);
});
</script>
<?php $this->load->view('institution/includes/footer'); ?>
</body>
</html>
