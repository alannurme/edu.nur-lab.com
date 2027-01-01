<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Homework Evaluation Report', 'institution' => $institution)); ?>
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

        /* Filter Panel */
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
            grid-template-columns: 1fr auto;
            gap: 16px;
            align-items: flex-end;
        }

        @media (max-width: 640px) {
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
            text-decoration: none;
        }

        .btn-filter:hover {
            transform: translateY(-1.5px);
            box-shadow: 0 6px 16px rgba(245, 158, 11, 0.35);
            color: #ffffff;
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

        /* Student Profile Badge */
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

        /* Status Badges */
        .badge-status {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 11.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            text-transform: capitalize;
        }

        .badge-submitted { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
        .badge-pending { background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; }
        .badge-late { background: #fef3c7; color: #b45309; border: 1px solid #fde68a; }

        .badge-eval {
            padding: 5px 12px;
            border-radius: 8px;
            font-size: 11.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .eval-excellent { background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }
        .eval-good { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }
        .eval-satisfactory { background: #fefce8; color: #a16207; border: 1px solid #fef08a; }
        .eval-needs_improvement { background: #fff1f2; color: #be123c; border: 1px solid #fecdd3; }
        .eval-not_evaluated { background: #f1f5f9; color: #64748b; border: 1px solid #e2e8f0; }

        .marks-pill {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 4px 10px;
            border-radius: 8px;
            font-weight: 800;
            color: var(--brand-dark);
            font-size: 13.5px;
            display: inline-block;
        }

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
            .search-box-wrap,
            .sidebar,
            header,
            .btn-action-outline {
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
            
            <!-- Page Header -->
            <div class="page-header-wrap">
                <div>
                    <h1 class="page-title">
                        <i class="fa-solid fa-square-poll-vertical text-amber-500"></i>
                        Homework Evaluation Report
                    </h1>
                    <p class="page-subtitle">Detailed evaluation status, teacher remarks & student marks for <strong><?php echo htmlspecialchars(!empty($institution->school_name) ? $institution->school_name : ($institution->branch_name ?: 'Branch')); ?></strong></p>
                </div>
                <div class="header-actions">
                    <a href="<?php echo site_url('institution/homework'); ?>" class="btn-action-outline">
                        <i class="fa-solid fa-book-open text-amber-500"></i> View Homework List
                    </a>
                    <button type="button" onclick="window.print()" class="btn-action-outline">
                        <i class="fa-solid fa-print"></i> Print Report
                    </button>
                </div>
            </div>

            <!-- KPI Metric Summary Cards -->
            <?php
                $total_evals = count($evaluations);
                $graded_count = 0;
                $pending_count = 0;
                $total_marks = 0;
                $marks_recorded = 0;

                foreach ($evaluations as $ev) {
                    if (!empty($ev->evaluation_status) && $ev->evaluation_status !== 'not_evaluated') {
                        $graded_count++;
                    } else {
                        $pending_count++;
                    }
                    if (isset($ev->marks) && is_numeric($ev->marks) && $ev->marks > 0) {
                        $total_marks += floatval($ev->marks);
                        $marks_recorded++;
                    }
                }
                $avg_marks = $marks_recorded > 0 ? round($total_marks / $marks_recorded, 1) : 0;
            ?>
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon stat-icon-amber">
                        <i class="fa-solid fa-clipboard-list"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo $total_evals; ?></div>
                        <div class="stat-label">Total Submissions</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-emerald">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo $graded_count; ?></div>
                        <div class="stat-label">Evaluated & Graded</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-rose">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo $pending_count; ?></div>
                        <div class="stat-label">Pending Evaluation</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-blue">
                        <i class="fa-solid fa-star-half-stroke"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo $avg_marks; ?> <span style="font-size: 13px; color: #94a3b8; font-weight: 600;">/ 10</span></div>
                        <div class="stat-label">Avg. Student Score</div>
                    </div>
                </div>
            </div>

            <!-- Filter Controls Panel -->
            <div class="filter-panel">
                <form method="GET" action="<?php echo site_url('institution/homework_evaluation'); ?>">
                    <div class="filter-grid">
                        <div>
                            <label class="form-label"><i class="fa-solid fa-filter text-amber-500 mr-1"></i> Filter By Homework Task</label>
                            <select name="homework_id" class="form-control" onchange="this.form.submit()">
                                <option value="">All Homework Tasks (Show All)</option>
                                <?php foreach ($homeworks as $hw): ?>
                                    <option value="<?php echo $hw->id; ?>" <?php echo ($homework_id == $hw->id) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($hw->title . ' (Due: ' . (!empty($hw->submission_date) ? date('d M, Y', strtotime($hw->submission_date)) : '-') . ')'); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div style="display: flex; gap: 8px;">
                            <button type="submit" class="btn-filter">
                                <i class="fa-solid fa-magnifying-glass"></i> Filter
                            </button>
                            <?php if (!empty($homework_id)): ?>
                                <a href="<?php echo site_url('institution/homework_evaluation'); ?>" class="btn-reset" title="Reset Filter">
                                    <i class="fa-solid fa-rotate-left"></i> Reset
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Table Card -->
            <div class="card-main">
                <div class="card-header-bar">
                    <h2 class="card-header-title">
                        <i class="fa-solid fa-list-check text-amber-500"></i>
                        Evaluation Records 
                        <span style="font-size: 12px; font-weight: 700; color: #64748b; background: #f1f5f9; padding: 2px 8px; border-radius: 12px;">
                            <?php echo count($evaluations); ?> Records
                        </span>
                    </h2>
                    <div class="search-box-wrap">
                        <i class="fa-solid fa-search"></i>
                        <input type="text" id="evaluationSearch" class="search-box-input" placeholder="Search student, roll, subject..." onkeyup="filterEvaluationTable()">
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="custom-table" id="evaluationTable">
                        <thead>
                            <tr>
                                <th>Student Information</th>
                                <th>Homework Details</th>
                                <th>Subject & Class</th>
                                <th>Submission Status</th>
                                <th>Submitted Date</th>
                                <th>Evaluation</th>
                                <th>Score / Marks</th>
                                <th>Evaluated By / Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($evaluations)): ?>
                                <?php foreach ($evaluations as $ev): ?>
                                    <?php 
                                        $full_name = trim(($ev->first_name ?? '') . ' ' . ($ev->last_name ?? ''));
                                        if (empty($full_name)) {
                                            $full_name = 'Student';
                                        }
                                        $initials = strtoupper(substr($full_name, 0, 1));

                                        $teacher_name = trim(($ev->teacher_first ?? '') . ' ' . ($ev->teacher_last ?? ''));
                                    ?>
                                    <tr>
                                        <td>
                                            <div class="student-cell">
                                                <div class="student-avatar"><?php echo $initials; ?></div>
                                                <div>
                                                    <div class="student-name"><?php echo htmlspecialchars($full_name); ?></div>
                                                    <div class="student-roll">Roll No: #<?php echo htmlspecialchars($ev->roll_no ?? 'N/A'); ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div style="font-weight: 700; color: var(--brand-dark);"><?php echo htmlspecialchars($ev->homework_title ?? 'Homework'); ?></div>
                                            <div style="font-size: 11.5px; color: #94a3b8; font-weight: 600; margin-top: 2px;">
                                                <i class="fa-regular fa-calendar-check mr-1"></i> Due: <?php echo !empty($ev->submission_date) ? date('d M, Y', strtotime($ev->submission_date)) : '-'; ?>
                                            </div>
                                        </td>
                                        <td>
                                            <div style="font-weight: 700; color: #334155;"><?php echo htmlspecialchars($ev->subject_name ?? 'General'); ?></div>
                                            <div style="font-size: 11.5px; color: #64748b; font-weight: 600; margin-top: 2px;">
                                                <i class="fa-solid fa-graduation-cap text-amber-500 mr-1"></i> <?php echo htmlspecialchars($ev->class_name ?? '-'); ?>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge-status badge-<?php echo !empty($ev->submission_status) ? $ev->submission_status : 'pending'; ?>">
                                                <i class="fa-solid <?php echo ($ev->submission_status == 'submitted') ? 'fa-check' : (($ev->submission_status == 'late') ? 'fa-triangle-exclamation' : 'fa-hourglass-start'); ?>"></i>
                                                <?php echo ucfirst($ev->submission_status ?? 'Pending'); ?>
                                            </span>
                                        </td>
                                        <td style="font-weight: 600; color: #64748b; font-size: 13px;">
                                            <?php echo !empty($ev->submitted_date) ? date('d M, Y', strtotime($ev->submitted_date)) : '<span style="color:#cbd5e1;">-</span>'; ?>
                                        </td>
                                        <td>
                                            <span class="badge-eval eval-<?php echo !empty($ev->evaluation_status) ? $ev->evaluation_status : 'not_evaluated'; ?>">
                                                <?php echo ucfirst(str_replace('_', ' ', $ev->evaluation_status ?? 'not_evaluated')); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="marks-pill">
                                                <?php echo isset($ev->marks) ? number_format(floatval($ev->marks ?? 0), 1) : '0.0'; ?> <span style="font-size: 11px; color: #94a3b8; font-weight: 600;">/ 10</span>
                                            </div>
                                        </td>
                                        <td style="max-width: 220px;">
                                            <?php if (!empty($teacher_name)): ?>
                                                <div style="font-size: 11px; font-weight: 700; color: #0284c7; margin-bottom: 2px;">
                                                    <i class="fa-solid fa-chalkboard-user mr-1"></i> <?php echo htmlspecialchars($teacher_name); ?>
                                                </div>
                                            <?php endif; ?>
                                            <div style="color: #64748b; font-size: 12px; line-height: 1.4; word-break: break-word;">
                                                <?php echo !empty($ev->remarks) ? htmlspecialchars((string)($ev->remarks ?? '')) : '<span style="color: #cbd5e1; font-style: italic;">No remarks added</span>'; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8">
                                        <div class="empty-state">
                                            <i class="fa-solid fa-square-poll-vertical"></i>
                                            <h4>No Evaluation Records Found</h4>
                                            <p>No student evaluation records exist matching the selected homework task.</p>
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

    <script>
        function filterEvaluationTable() {
            var input = document.getElementById("evaluationSearch");
            var filter = input.value.toLowerCase();
            var table = document.getElementById("evaluationTable");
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
document.addEventListener('DOMContentLoaded', function() {
    const tbl = document.getElementById('evaluationTable');
    if (!tbl) return;
    const bar = document.createElement('div');
    bar.style.cssText = 'display:flex;flex-wrap:wrap;gap:10px;align-items:center;justify-content:space-between;padding:10px 16px;background:#f0fdf4;border:1px solid #86efac;border-radius:10px;margin-bottom:14px;font-size:13px;';
    const hwId = <?php echo json_encode(intval($homework_id ?? 0)); ?>;
    const avg = <?php echo json_encode($class_avg ?? 0); ?>;
    bar.innerHTML = `<div><strong>Class Average Marks:</strong> <span style="color:#059669;font-weight:800;">${avg}</span></div>`
        + `<div style="display:flex;gap:8px;flex-wrap:wrap;">`
        + (hwId > 0 ? `<form method="POST" action="<?php echo site_url('institution/homework_evaluation'); ?>" style="margin:0;" onsubmit="return confirm('Mark all students as Done for this homework?');"><input type="hidden" name="action" value="mark_all_done"><input type="hidden" name="homework_id" value="${hwId}"><button type="submit" style="background:#059669;color:#fff;border:none;padding:6px 12px;border-radius:8px;font-size:12px;font-weight:700;cursor:pointer;"><i class="fa-solid fa-check-double"></i> Mark All Done</button></form>` : `<span style="font-size:11.5px;color:#64748b;">Select a homework above for "Mark All Done"</span>`)
        + `<a href="<?php echo site_url('institution/homework_evaluation?export=csv'); ?>${hwId > 0 ? '&homework_id=' + hwId : ''}" style="background:#2563eb;color:#fff;padding:6px 12px;border-radius:8px;font-size:12px;font-weight:700;text-decoration:none;"><i class="fa-solid fa-file-csv"></i> Export CSV</a>`
        + `</div>`;
    tbl.parentNode.insertBefore(bar, tbl);
});
</script>
</body>
</html>
