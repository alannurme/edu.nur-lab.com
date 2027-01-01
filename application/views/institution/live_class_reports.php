<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Live Class Reports', 'institution' => $institution)); ?>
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

        .btn-print-report {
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

        .btn-print-report:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
        }

        .btn-view-rooms {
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
            text-decoration: none;
            box-shadow: 0 4px 14px rgba(245, 158, 11, 0.3);
            transition: all 0.2s ease;
        }

        .btn-view-rooms:hover {
            transform: translateY(-1.5px);
            box-shadow: 0 6px 18px rgba(245, 158, 11, 0.4);
            color: #ffffff;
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

        /* Filter Panel Card */
        .filter-panel-card {
            background: var(--card-bg);
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-soft);
            box-shadow: var(--shadow-card);
            padding: 18px 22px;
            margin-bottom: 24px;
        }

        .filter-form-grid {
            display: grid;
            grid-template-columns: 1fr 140px 100px;
            gap: 16px;
            align-items: flex-end;
        }

        @media (max-width: 768px) {
            .filter-form-grid {
                grid-template-columns: 1fr;
            }
        }

        .form-label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: var(--text-heading);
            margin-bottom: 6px;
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

        .btn-filter {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #ffffff;
            border: none;
            height: 42px;
            border-radius: var(--radius-md);
            font-weight: 700;
            font-size: 13.5px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.2s ease;
        }

        .btn-filter:hover {
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
        }

        .btn-reset {
            background: #f1f5f9;
            color: #475569;
            border: 1px solid var(--border-soft);
            height: 42px;
            border-radius: var(--radius-md);
            font-weight: 700;
            font-size: 13.5px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: all 0.2s ease;
        }

        .btn-reset:hover {
            background: #e2e8f0;
            color: var(--brand-dark);
        }

        /* Content Card */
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

        /* Report Table */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        .reports-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .reports-table th {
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

        .reports-table td {
            padding: 16px 20px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 13.5px;
            color: var(--brand-dark);
            vertical-align: middle;
        }

        .reports-table tr:hover {
            background-color: #fafbfc;
        }

        .student-pill {
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .student-avatar {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: #fffbeb;
            color: #d97706;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            border: 1px solid #fef3c7;
            flex-shrink: 0;
        }

        .student-name-text {
            font-weight: 800;
            color: var(--brand-dark);
            font-size: 14px;
        }

        .roll-tag {
            background: #eff6ff;
            color: #2563eb;
            border: 1px solid #bfdbfe;
            padding: 3px 8px;
            border-radius: 6px;
            font-weight: 800;
            font-size: 12px;
        }

        .duration-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #f0fdf4;
            color: #166534;
            border: 1px solid #bbf7d0;
            padding: 4px 10px;
            border-radius: 8px;
            font-weight: 800;
            font-size: 12.5px;
        }

        .time-join {
            color: #16a34a;
            font-weight: 700;
            font-size: 12.5px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .time-leave {
            color: #dc2626;
            font-weight: 700;
            font-size: 12.5px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .device-badge {
            background: #f1f5f9;
            color: #475569;
            padding: 3px 8px;
            border-radius: 6px;
            font-size: 11.5px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .empty-state {
            padding: 50px 20px;
            text-align: center;
        }

        .empty-icon {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: #fffbeb;
            color: #d97706;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            margin-bottom: 16px;
        }

        @media print {
            .page-header-wrap, .stats-grid, .filter-panel-card, #sidebar, .header-container {
                display: none !important;
            }
            .content-card {
                border: none !important;
                box-shadow: none !important;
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
            
            <!-- Page Header -->
            <div class="page-header-wrap">
                <div>
                    <h1 class="page-title">
                        <i class="fa-solid fa-chart-line" style="color: #f59e0b;"></i>
                        Live Class Attendance Reports
                    </h1>
                    <p class="page-subtitle">Detailed attendance logs, connection timestamps, participation durations, and student client device audit.</p>
                </div>
                <div class="header-actions">
                    <?php if (!empty($reports)): ?>
                        <form method="POST" action="<?php echo site_url('institution/live_class_reports'); ?>" style="display:inline; margin:0;" onsubmit="return confirm('Clear ALL live class attendance logs? This cannot be undone.');">
                            <input type="hidden" name="action" value="clear_logs">
                            <button type="submit" class="btn-print-report" style="background:#fef2f2; color:#dc2626; border-color:#fecaca;">
                                <i class="fa-solid fa-trash-can"></i> Clear Logs
                            </button>
                        </form>
                    <?php endif; ?>
                    <button type="button" class="btn-print-report" onclick="window.print()">
                        <i class="fa-solid fa-print"></i> Print Report
                    </button>
                    <a href="<?php echo site_url('institution/live_class_rooms'); ?>" class="btn-view-rooms">
                        <i class="fa-solid fa-video"></i> Manage Class Rooms
                    </a>
                </div>
            </div>

            <!-- Calculated KPI Metrics -->
            <?php
            $total_records = !empty($reports) ? count($reports) : 0;
            $unique_students = array();
            $total_duration = 0;
            $active_now = 0;
            if (!empty($reports)) {
                foreach ($reports as $rep) {
                    if (!empty($rep->student_id)) $unique_students[$rep->student_id] = true;
                    $total_duration += intval($rep->duration_minutes ?? 0);
                    if (empty($rep->leave_time)) $active_now++;
                }
            }
            $avg_duration = $total_records > 0 ? round($total_duration / $total_records) : 0;
            ?>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon stat-icon-amber">
                        <i class="fa-solid fa-clipboard-user"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo number_format($total_records); ?></div>
                        <div class="stat-label">Total Attendance Logs</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-blue">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo count($unique_students); ?></div>
                        <div class="stat-label">Attended Students</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-emerald">
                        <i class="fa-solid fa-stopwatch"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo $avg_duration; ?> Mins</div>
                        <div class="stat-label">Average Session Time</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-purple">
                        <i class="fa-solid fa-tower-broadcast"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo $active_now; ?></div>
                        <div class="stat-label">Currently in Session</div>
                    </div>
                </div>
            </div>

            <!-- Filter Controls Panel -->
            <div class="filter-panel-card">
                <form method="GET" action="<?php echo site_url('institution/live_class_reports'); ?>" class="filter-form-grid">
                    <div>
                        <label class="form-label">Select Live Class Session</label>
                        <select name="live_class_id" class="form-control-custom">
                            <option value="">All Live Classes & Sessions</option>
                            <?php if (!empty($rooms)): ?>
                                <?php foreach ($rooms as $rm): ?>
                                    <option value="<?php echo $rm->id; ?>" <?php echo ($live_class_id == $rm->id) ? 'selected' : ''; ?>>
                                        <?php echo html_escape($rm->title . ' (' . date('d M, Y', strtotime($rm->class_date)) . ')'); ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>

                    <div>
                        <button type="submit" class="btn-filter" style="width: 100%;">
                            <i class="fa-solid fa-filter"></i> Filter
                        </button>
                    </div>

                    <div>
                        <a href="<?php echo site_url('institution/live_class_reports'); ?>" class="btn-reset" style="width: 100%;">
                            <i class="fa-solid fa-rotate-left"></i> Reset
                        </a>
                    </div>
                </form>
            </div>

            <!-- Report Table Card -->
            <div class="content-card">
                <div class="content-card-header">
                    <div class="card-title-group">
                        <h3>
                            <i class="fa-solid fa-list-check" style="color: #f59e0b;"></i>
                            Live Class Participation Activity Log
                        </h3>
                        <p>Real-time audit log of student logins, durations, and client system platforms</p>
                    </div>
                    <div class="search-box-wrap">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" id="reportSearchInput" class="search-input" placeholder="Search student, roll, or class..." onkeyup="filterReports()">
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="reports-table" id="reportsTable">
                        <thead>
                            <tr>
                                <th style="width: 50px; text-align: center;">#</th>
                                <th>Student Details</th>
                                <th style="text-align: center; width: 100px;">Roll No</th>
                                <th>Live Session Title</th>
                                <th>Class & Grade</th>
                                <th>Joined At</th>
                                <th>Left At</th>
                                <th style="text-align: center;">Duration</th>
                                <th>Client Device</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($reports)): ?>
                                <?php foreach ($reports as $idx => $rep): ?>
                                    <tr class="report-row-item">
                                        <td style="text-align: center; color: #94a3b8; font-weight: 700;">
                                            <?php echo $idx + 1; ?>
                                        </td>
                                        <td>
                                            <div class="student-pill">
                                                <div class="student-avatar">
                                                    <i class="fa-solid fa-user-graduate"></i>
                                                </div>
                                                <div class="student-name-text">
                                                    <?php 
                                                    $st_name = trim(($rep->first_name ?? '') . ' ' . ($rep->last_name ?? ''));
                                                    echo html_escape(!empty($st_name) ? $st_name : 'Student'); 
                                                    ?>
                                                </div>
                                            </div>
                                        </td>
                                        <td style="text-align: center;">
                                            <span class="roll-tag">#<?php echo html_escape($rep->roll_no ?: '-'); ?></span>
                                        </td>
                                        <td style="font-weight: 700; color: #1e293b;">
                                            <?php echo html_escape($rep->class_title ?? 'Live Class'); ?>
                                        </td>
                                        <td>
                                            <span style="font-weight: 700; color: #475569; background: #f8fafc; border: 1px solid #e2e8f0; padding: 3px 8px; border-radius: 6px; font-size: 12.5px;">
                                                <i class="fa-solid fa-graduation-cap" style="color: #f59e0b; margin-right: 4px;"></i>
                                                <?php echo html_escape($rep->class_name ?? 'Class'); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="time-join">
                                                <i class="fa-regular fa-circle-check"></i>
                                                <?php echo !empty($rep->join_time) ? date('h:i:s A', strtotime($rep->join_time)) : '-'; ?>
                                            </div>
                                        </td>
                                        <td>
                                            <?php if (!empty($rep->leave_time)): ?>
                                                <div class="time-leave">
                                                    <i class="fa-regular fa-circle-xmark"></i>
                                                    <?php echo date('h:i:s A', strtotime($rep->leave_time)); ?>
                                                </div>
                                            <?php else: ?>
                                                <span style="background: #ecfdf5; color: #059669; font-weight: 800; font-size: 11.5px; padding: 2px 8px; border-radius: 6px;">
                                                    <i class="fa-solid fa-circle" style="font-size: 7px; margin-right: 4px;"></i> In Session
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="text-align: center;">
                                            <span class="duration-badge">
                                                <i class="fa-regular fa-clock"></i>
                                                <?php echo intval($rep->duration_minutes); ?> Mins
                                            </span>
                                        </td>
                                        <td>
                                            <span class="device-badge">
                                                <i class="fa-solid fa-desktop"></i>
                                                <?php echo html_escape($rep->device_type ?: 'Web Browser'); ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="9">
                                        <div class="empty-state">
                                            <div class="empty-icon">
                                                <i class="fa-solid fa-chart-line"></i>
                                            </div>
                                            <h4 style="font-size: 16px; font-weight: 800; color: #1e293b; margin: 0 0 6px 0;">No Attendance Records Found</h4>
                                            <p style="font-size: 13px; color: #64748b; margin: 0 0 16px 0;">Student participation records will appear here as learners join virtual rooms.</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
        <?php $this->load->view('institution/includes/footer'); ?>
    </div>

    <script>
        // Client-side search for live class reports
        function filterReports() {
            const query = document.getElementById('reportSearchInput').value.toLowerCase().trim();
            const rows = document.querySelectorAll('#reportsTable tbody tr.report-row-item');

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
</body>
</html>
