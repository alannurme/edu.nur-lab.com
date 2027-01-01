<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Employee & Staff Attendance', 'institution' => $institution)); ?>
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
        .stat-icon-sky { background: #f0f9ff; color: #0284c7; }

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
            grid-template-columns: 320px auto 1fr;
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
        .btn-bulk-late { color: #b45309; border-color: #fde68a; background: #fffbeb; }
        .btn-bulk-leave { color: #0284c7; border-color: #bae6fd; background: #f0f9ff; }
        .btn-bulk-absent { color: #dc2626; border-color: #fecaca; background: #fef2f2; }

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

        /* Employee Cell Profile */
        .employee-cell {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .employee-avatar {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: linear-gradient(135deg, #fef3c7, #fde68a);
            color: #b45309;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 14px;
            flex-shrink: 0;
            border: 1px solid #fcd34d;
            overflow: hidden;
        }

        .employee-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .employee-name {
            font-weight: 800;
            color: var(--brand-dark);
            line-height: 1.3;
        }

        .employee-contact {
            font-size: 11.5px;
            font-weight: 600;
            color: #64748b;
            margin-top: 2px;
        }

        /* Radio Chip Group */
        .status-radio-group {
            display: flex;
            align-items: center;
            gap: 8px;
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
        .chip-leave:has(input:checked) { background: #e0f2fe; border-color: #bae6fd; color: #0284c7; }
        .chip-absent:has(input:checked) { background: #fee2e2; border-color: #fca5a5; color: #b91c1c; }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 54px 20px;
            color: var(--text-muted);
        }

        .empty-state i {
            font-size: 42px;
            color: #cbd5e1;
            margin-bottom: 14px;
        }

        .empty-state h4 {
            font-size: 16px;
            font-weight: 700;
            color: var(--brand-dark);
            margin: 0 0 6px 0;
        }

        .empty-state p {
            font-size: 13px;
            margin: 0;
        }

        /* Print formatting */
        @media print {
            .main-wrapper > header,
            .content-container > .page-header-wrap .header-actions,
            .filter-panel,
            .bulk-bar,
            .search-box-wrap,
            .btn-save-attendance,
            .sidebar-wrap,
            .sidebar-container {
                display: none !important;
            }
            .content-container {
                padding: 0 !important;
                margin: 0 !important;
            }
            .card-main {
                box-shadow: none !important;
                border: 1px solid #000 !important;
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
        <main class="content-container" style="padding: 24px 30px;">
            
            <!-- Toast Alerts -->
            <?php if (!empty($success)): ?>
                <div style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; padding: 14px 20px; border-radius: 12px; margin-bottom: 24px; display: flex; align-items: center; gap: 12px; box-shadow: 0 2px 10px rgba(16, 185, 129, 0.1);">
                    <i class="fa-solid fa-circle-check" style="font-size: 18px; color: #10b981;"></i>
                    <span style="font-weight: 600; font-size: 13.5px;"><?php echo htmlspecialchars($success); ?></span>
                </div>
            <?php endif; ?>

            <?php if (!empty($error)): ?>
                <div style="background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 14px 20px; border-radius: 12px; margin-bottom: 24px; display: flex; align-items: center; gap: 12px;">
                    <i class="fa-solid fa-circle-exclamation" style="font-size: 18px; color: #ef4444;"></i>
                    <span style="font-weight: 600; font-size: 13.5px;"><?php echo htmlspecialchars($error); ?></span>
                </div>
            <?php endif; ?>

            <!-- Page Header -->
            <div class="page-header-wrap">
                <div>
                    <h1 class="page-title">
                        <span style="display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; border-radius: 12px; background: #fffbeb; border: 1px solid #fde68a;">
                            <i class="fa-solid fa-user-tie" style="color: #f59e0b; font-size: 19px;"></i>
                        </span>
                        Staff & Employee Attendance
                    </h1>
                    <p class="page-subtitle">
                        Teachers, faculty & administrative staff attendance roster for <strong><?php echo htmlspecialchars(!empty($institution->school_name) ? $institution->school_name : ($institution->branch_name ?: 'Branch')); ?></strong>
                    </p>
                </div>
                <div class="header-actions">
                    <button type="button" onclick="window.print()" class="btn-action-outline">
                        <i class="fa-solid fa-print"></i> Print Roster
                    </button>
                    <a href="<?php echo site_url('institution/attendance_student'); ?>" class="btn-action-outline">
                        <i class="fa-solid fa-graduation-cap"></i> Student Attendance
                    </a>
                </div>
            </div>

            <?php 
                // Precalculate KPI Metrics
                $total_emp = count($employees);
                $present_cnt = 0;
                $late_cnt = 0;
                $leave_cnt = 0;
                $absent_cnt = 0;

                foreach ($employees as $e) {
                    $st = isset($attendance_logs[$e->id]) ? $attendance_logs[$e->id]->status : 'present';
                    if ($st === 'present') $present_cnt++;
                    elseif ($st === 'late') $late_cnt++;
                    elseif ($st === 'on_leave') $leave_cnt++;
                    elseif ($st === 'absent') $absent_cnt++;
                }
            ?>

            <!-- KPI Metric Cards Grid -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon stat-icon-amber">
                        <i class="fa-solid fa-users-gear"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo $total_emp; ?></div>
                        <div class="stat-label">Total Staff</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-emerald">
                        <i class="fa-solid fa-user-check"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo $present_cnt; ?></div>
                        <div class="stat-label">Present Today</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-amber">
                        <i class="fa-solid fa-user-clock"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo $late_cnt; ?></div>
                        <div class="stat-label">Late Arrival</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-sky">
                        <i class="fa-solid fa-calendar-minus"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo $leave_cnt; ?></div>
                        <div class="stat-label">On Leave</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-rose">
                        <i class="fa-solid fa-user-xmark"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo $absent_cnt; ?></div>
                        <div class="stat-label">Absent</div>
                    </div>
                </div>
            </div>

            <!-- Filter Controls Panel -->
            <div class="filter-panel">
                <form method="GET" action="<?php echo site_url('institution/attendance_employee'); ?>">
                    <div class="filter-grid">
                        <div>
                            <label class="form-label"><i class="fa-regular fa-calendar-days text-amber-500 mr-1"></i> Attendance Date *</label>
                            <input type="date" name="attendance_date" class="form-control" value="<?php echo htmlspecialchars($attendance_date); ?>" required onchange="this.form.submit()">
                        </div>

                        <div>
                            <button type="submit" class="btn-filter">
                                <i class="fa-solid fa-magnifying-glass"></i> View Log
                            </button>
                        </div>

                        <div style="text-align: right;">
                            <span style="font-size: 13px; font-weight: 700; color: #475569; background: #f1f5f9; padding: 8px 16px; border-radius: 20px; display: inline-flex; align-items: center; gap: 8px;">
                                <i class="fa-solid fa-calendar-day text-amber-600"></i> Active Log: <?php echo date('l, d F Y', strtotime($attendance_date)); ?>
                            </span>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Staff Attendance Form & Register -->
            <form method="POST" action="<?php echo site_url('institution/attendance_employee'); ?>" id="staffAttendanceForm">
                <input type="hidden" name="action" value="mark_employee_attendance">
                <input type="hidden" name="attendance_date" value="<?php echo htmlspecialchars($attendance_date); ?>">

                <div class="card-main">
                    <div class="card-header-bar">
                        <h2 class="card-header-title">
                            <i class="fa-solid fa-clipboard-user text-amber-500"></i>
                            Staff Daily Attendance Register
                            <span style="font-size: 12px; font-weight: 700; color: #64748b; background: #f1f5f9; padding: 2px 8px; border-radius: 12px;">
                                Total: <?php echo $total_emp; ?>
                            </span>
                        </h2>

                        <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                            <label style="display:inline-flex; align-items:center; gap:6px; font-size:12px; font-weight:700; color:#475569; background:#f8fafc; border:1px solid #cbd5e1; padding:5px 9px; border-radius:8px;">
                                Late after:
                                <input type="time" name="late_after" id="lateAfterTime" value="09:00" style="border:none; background:transparent; font-weight:700; font-size:12px; color:#0f172a; outline:none;">
                            </label>
                            <div class="search-box-wrap">
                                <i class="fa-solid fa-search"></i>
                                <input type="text" id="employeeSearchInput" class="search-box-input" placeholder="Search staff name, ID, role..." onkeyup="filterEmployeeTable()">
                            </div>
                            <?php if (!empty($employees)): ?>
                                <button type="submit" class="btn-save-attendance">
                                    <i class="fa-solid fa-check-double"></i> Save Staff Attendance
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php if (!empty($employees)): ?>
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
                                    <button type="button" class="btn-bulk-chip btn-bulk-leave" onclick="markAllStatus('on_leave')">
                                        <i class="fa-solid fa-calendar-minus mr-1"></i> Mark All Leave
                                    </button>
                                    <button type="button" class="btn-bulk-chip btn-bulk-absent" onclick="markAllStatus('absent')">
                                        <i class="fa-solid fa-xmark mr-1"></i> Mark All Absent
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="table-responsive">
                        <table class="custom-table" id="employeeAttendanceTable">
                            <thead>
                                <tr>
                                    <th style="width: 100px;">Staff ID</th>
                                    <th>Staff Member</th>
                                    <th>Designation &amp; Department</th>
                                    <th style="width: 170px;">In / Out Time</th>
                                    <th>Attendance Status</th>
                                    <th>Admin Remarks / Note</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($employees)): ?>
                                    <tr>
                                        <td colspan="6">
                                            <div class="empty-state">
                                                <i class="fa-solid fa-user-xmark"></i>
                                                <h4>No Employees Found in this Branch</h4>
                                                <p>Please register faculty teachers and office staff in the Human Resource module.</p>
                                            </div>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($employees as $emp): 
                                        $curr_st = isset($attendance_logs[$emp->id]) ? $attendance_logs[$emp->id]->status : 'present';
                                        $curr_rem = isset($attendance_logs[$emp->id]) ? $attendance_logs[$emp->id]->remarks : '';
                                        
                                        $full_name = trim(($emp->first_name ?? '') . ' ' . ($emp->last_name ?? ''));
                                        if (empty($full_name)) $full_name = 'Staff Member #' . $emp->id;

                                        $emp_code = !empty($emp->employee_id) ? $emp->employee_id : ('EMP-' . str_pad($emp->id, 4, '0', STR_PAD_LEFT));
                                        $designation = !empty($emp->designation_name) ? $emp->designation_name : '—';
                                        $department = !empty($emp->department_name) ? $emp->department_name : '—';
                                        $log_in = (isset($attendance_logs[$emp->id]) && !empty($attendance_logs[$emp->id]->check_in)) ? substr((string)$attendance_logs[$emp->id]->check_in, 0, 5) : '08:50';
                                        $log_out = (isset($attendance_logs[$emp->id]) && !empty($attendance_logs[$emp->id]->check_out)) ? substr((string)$attendance_logs[$emp->id]->check_out, 0, 5) : '16:00';
                                    ?>
                                        <tr class="emp-row">
                                            <td style="font-weight: 800; color: #0f172a;">
                                                <span style="font-family: monospace; background: #f8fafc; border: 1px solid #e2e8f0; padding: 4px 8px; border-radius: 6px; font-size: 12px; color: #334155;">
                                                    <?php echo htmlspecialchars($emp_code); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <div class="employee-cell">
                                                    <div class="employee-avatar">
                                                        <?php if (!empty($emp->photo) && file_exists(FCPATH . $emp->photo)): ?>
                                                            <img src="<?php echo base_url($emp->photo); ?>" alt="Photo">
                                                        <?php else: ?>
                                                            <span><?php echo strtoupper(substr($full_name, 0, 1)); ?></span>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div>
                                                        <div class="employee-name"><?php echo htmlspecialchars($full_name); ?></div>
                                                        <div class="employee-contact">
                                                            <?php if (!empty($emp->phone)): ?>
                                                                <span style="margin-right: 8px;"><i class="fa-solid fa-phone" style="font-size: 10px;"></i> <?php echo htmlspecialchars((string)($emp->phone ?? '')); ?></span>
                                                            <?php endif; ?>
                                                            <?php if (!empty($emp->email)): ?>
                                                                <span><i class="fa-solid fa-envelope" style="font-size: 10px;"></i> <?php echo htmlspecialchars((string)($emp->email ?? '')); ?></span>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div style="font-weight: 700; color: #1e293b; font-size: 13px;">
                                                    <?php echo htmlspecialchars($designation); ?>
                                                </div>
                                                <div style="font-size: 11.5px; color: #64748b; margin-top: 2px;">
                                                    <i class="fa-solid fa-building text-slate-400" style="font-size: 10px;"></i> <?php echo htmlspecialchars($department); ?>
                                                </div>
                                            </td>
                                            <td>
                                                <div style="display:flex; gap:5px; align-items:center;">
                                                    <input type="time" name="check_in[<?php echo $emp->id; ?>]" value="<?php echo htmlspecialchars($log_in); ?>" onchange="autoCalcEmpLate(<?php echo $emp->id; ?>, this.value)" style="padding:4px 6px; border:1px solid #cbd5e1; border-radius:6px; font-size:11.5px; width:82px;" title="Check-in time">
                                                    <span style="color:#94a3b8; font-size:11px;">–</span>
                                                    <input type="time" name="check_out[<?php echo $emp->id; ?>]" value="<?php echo htmlspecialchars($log_out); ?>" style="padding:4px 6px; border:1px solid #cbd5e1; border-radius:6px; font-size:11.5px; width:82px;" title="Check-out time">
                                                </div>
                                            </td>
                                            <td>
                                                <div class="status-radio-group">
                                                    <label class="radio-chip chip-present">
                                                        <input type="radio" name="attendance[<?php echo $emp->id; ?>]" value="present" <?php echo ($curr_st === 'present') ? 'checked' : ''; ?>>
                                                        <i class="fa-solid fa-check" style="font-size: 11px;"></i> Present
                                                    </label>
                                                    <label class="radio-chip chip-late">
                                                        <input type="radio" name="attendance[<?php echo $emp->id; ?>]" value="late" <?php echo ($curr_st === 'late') ? 'checked' : ''; ?>>
                                                        <i class="fa-solid fa-clock" style="font-size: 11px;"></i> Late
                                                    </label>
                                                    <label class="radio-chip chip-leave">
                                                        <input type="radio" name="attendance[<?php echo $emp->id; ?>]" value="on_leave" <?php echo ($curr_st === 'on_leave') ? 'checked' : ''; ?>>
                                                        <i class="fa-solid fa-calendar-minus" style="font-size: 11px;"></i> Leave
                                                    </label>
                                                    <label class="radio-chip chip-absent">
                                                        <input type="radio" name="attendance[<?php echo $emp->id; ?>]" value="absent" <?php echo ($curr_st === 'absent') ? 'checked' : ''; ?>>
                                                        <i class="fa-solid fa-xmark" style="font-size: 11px;"></i> Absent
                                                    </label>
                                                </div>
                                            </td>
                                            <td>
                                                <input type="text" name="remarks[<?php echo $emp->id; ?>]" class="form-control" style="padding: 7px 12px; font-size: 12.5px; max-width: 250px;" placeholder="Optional note / timing..." value="<?php echo htmlspecialchars($curr_rem); ?>">
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <?php if (!empty($employees)): ?>
                        <div style="padding: 16px 24px; border-top: 1px solid var(--border-soft); background: #f8fafc; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
                            <span style="font-size: 13px; color: #64748b; font-weight: 600;">
                                Showing <strong><?php echo count($employees); ?></strong> staff members
                            </span>
                            <button type="submit" class="btn-save-attendance">
                                <i class="fa-solid fa-check-double"></i> Save Staff Attendance
                            </button>
                        </div>
                    <?php endif; ?>
                </div>
            </form>

        </main>
    </div>

    <script>
        // Quick Bulk Mark Status for All Staff
        function markAllStatus(status) {
            const radioButtons = document.querySelectorAll(`input[type="radio"][value="${status}"]`);
            radioButtons.forEach(radio => {
                radio.checked = true;
            });
        }

        // Live Table Search Filter
        function filterEmployeeTable() {
            const query = document.getElementById('employeeSearchInput').value.toLowerCase();
            const rows = document.querySelectorAll('#employeeAttendanceTable tbody tr.emp-row');

            rows.forEach(row => {
                const text = row.innerText.toLowerCase();
                if (text.includes(query)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }
    </script>
<script>
function autoCalcEmpLate(empId, inTime) {
    var cutoff = (document.getElementById('lateAfterTime') && document.getElementById('lateAfterTime').value) || '09:00';
    if (!inTime) return;
    var presentRb = document.querySelector('input[name="attendance[' + empId + ']"][value="present"]');
    var lateRb = document.querySelector('input[name="attendance[' + empId + ']"][value="late"]');
    var absentRb = document.querySelector('input[name="attendance[' + empId + ']"][value="absent"]');
    var leaveRb = document.querySelector('input[name="attendance[' + empId + ']"][value="on_leave"]');
    if ((absentRb && absentRb.checked) || (leaveRb && leaveRb.checked)) return;
    if (inTime > cutoff) {
        if (lateRb) lateRb.checked = true;
    } else if (presentRb && lateRb && lateRb.checked) {
        presentRb.checked = true;
    }
}
</script>
</body>
</html>
