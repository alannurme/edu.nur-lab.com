<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Exam Hall Attendance', 'institution' => $institution)); ?>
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

        /* Candidate Cell Profile */
        .candidate-cell {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .candidate-avatar {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: linear-gradient(135deg, #fef3c7, #fde68a);
            color: #b45309;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 13.5px;
            flex-shrink: 0;
            border: 1px solid #fcd34d;
            overflow: hidden;
        }

        .candidate-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .candidate-name {
            font-weight: 800;
            color: var(--brand-dark);
            line-height: 1.3;
        }

        .candidate-meta {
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
                            <i class="fa-solid fa-clipboard-check" style="color: #f59e0b; font-size: 19px;"></i>
                        </span>
                        Exam Hall & Invigilation Attendance
                    </h1>
                    <p class="page-subtitle">
                        Candidate verification, admit roll checking & hall attendance verification for <strong><?php echo htmlspecialchars(!empty($institution->school_name) ? $institution->school_name : ($institution->branch_name ?: 'Branch')); ?></strong>
                    </p>
                </div>
                <div class="header-actions">
                    <?php if (!empty($exam_schedules)): ?>
                        <select onchange="if(this.value) window.location.href=this.value;" class="btn-action-outline" style="max-width:260px;">
                            <option value="">Load from Exam Schedule…</option>
                            <?php foreach ($exam_schedules as $es):
                                $es_url = site_url('institution/attendance_exam?exam_id=' . intval($es->exam_id) . '&class_id=' . intval($es->class_id) . '&subject_id=' . intval($es->subject_id));
                                $es_lbl = trim(($es->exam_name ?: 'Exam') . ' • ' . ($es->class_name ?: '') . ' • ' . ($es->subject_name ?: '') . (!empty($es->exam_date) ? ' (' . date('d M', strtotime($es->exam_date)) . ')' : ''));
                            ?>
                                <option value="<?php echo htmlspecialchars($es_url); ?>"><?php echo htmlspecialchars($es_lbl); ?></option>
                            <?php endforeach; ?>
                        </select>
                    <?php endif; ?>
                    <button type="button" onclick="printExamAbsentList()" class="btn-action-outline" style="background:#fef2f2; color:#dc2626; border-color:#fecaca;">
                        <i class="fa-solid fa-print"></i> Print Absent List
                    </button>
                    <button type="button" onclick="window.print()" class="btn-action-outline">
                        <i class="fa-solid fa-print"></i> Print Exam Sheet
                    </button>
                    <a href="<?php echo site_url('institution/exam_schedule'); ?>" class="btn-action-outline">
                        <i class="fa-regular fa-calendar-days"></i> Exam Routine
                    </a>
                </div>
            </div>

            <?php 
                // Precalculate KPI Metrics
                $total_stu = count($students);
                $present_cnt = 0;
                $absent_cnt = 0;

                foreach ($students as $s) {
                    $st = isset($attendance_logs[$s->id]) ? $attendance_logs[$s->id]->status : 'present';
                    if ($st === 'absent') $absent_cnt++;
                    else $present_cnt++;
                }

                $attendance_rate = ($total_stu > 0) ? round(($present_cnt / $total_stu) * 100, 1) : 0;
            ?>

            <!-- KPI Metric Cards Grid -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon stat-icon-amber">
                        <i class="fa-solid fa-user-graduate"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo $total_stu; ?></div>
                        <div class="stat-label">Total Candidates</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-emerald">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo $present_cnt; ?></div>
                        <div class="stat-label">Present in Hall</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-rose">
                        <i class="fa-solid fa-circle-xmark"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo $absent_cnt; ?></div>
                        <div class="stat-label">Absent / Expelled</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-blue">
                        <i class="fa-solid fa-chart-pie"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo $attendance_rate; ?>%</div>
                        <div class="stat-label">Hall Turnout Rate</div>
                    </div>
                </div>
            </div>

            <!-- Filter Controls Panel -->
            <div class="filter-panel">
                <form method="GET" action="<?php echo site_url('institution/attendance_exam'); ?>">
                    <div class="filter-grid">
                        <div>
                            <label class="form-label"><i class="fa-solid fa-file-signature text-amber-500 mr-1"></i> Select Examination *</label>
                            <select name="exam_id" class="form-control" required onchange="this.form.submit()">
                                <?php foreach ($exams as $ex): ?>
                                    <option value="<?php echo $ex->id; ?>" <?php echo ($exam_id == $ex->id) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars((string)($ex->name ?? '')); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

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

                        <div class="filter-actions">
                            <button type="submit" class="btn-filter">
                                <i class="fa-solid fa-magnifying-glass"></i> Manage Hall Sheet
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Exam Attendance Form & Table -->
            <form method="POST" action="<?php echo site_url('institution/attendance_exam'); ?>">
                <input type="hidden" name="action" value="mark_exam_attendance">
                <input type="hidden" name="exam_id" value="<?php echo htmlspecialchars($exam_id); ?>">
                <input type="hidden" name="class_id" value="<?php echo htmlspecialchars($class_id); ?>">
                <input type="hidden" name="subject_id" value="<?php echo htmlspecialchars($subject_id); ?>">
                <input type="hidden" name="attendance_date" value="<?php echo date('Y-m-d'); ?>">

                <div class="card-main">
                    <div class="card-header-bar">
                        <div style="display: flex; align-items: center; gap: 14px; flex-wrap: wrap;">
                            <h2 class="card-header-title">
                                <i class="fa-solid fa-clipboard-user text-amber-500"></i>
                                Examination Invigilator Roster
                            </h2>
                            <span style="font-size: 12px; font-weight: 700; color: #475569; background: #f1f5f9; padding: 4px 10px; border-radius: 12px; display: inline-flex; align-items: center; gap: 6px;">
                                <i class="fa-solid fa-door-open text-amber-500"></i> Hall: Hall 101
                            </span>
                        </div>

                        <div style="display: flex; align-items: center; gap: 12px;">
                            <div class="search-box-wrap">
                                <i class="fa-solid fa-search"></i>
                                <input type="text" id="examSearchInput" class="search-box-input" placeholder="Search candidate, roll..." onkeyup="filterExamTable()">
                            </div>
                            <?php if (!empty($students)): ?>
                                <button type="submit" class="btn-save-attendance">
                                    <i class="fa-solid fa-check-double"></i> Save Exam Attendance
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
                                    <span>Quick Mark All Candidates:</span>
                                </div>
                                <div class="bulk-btn-group">
                                    <button type="button" class="btn-bulk-chip btn-bulk-present" onclick="markAllStatus('present')">
                                        <i class="fa-solid fa-check mr-1"></i> Mark All Present
                                    </button>
                                    <button type="button" class="btn-bulk-chip btn-bulk-absent" onclick="markAllStatus('absent')">
                                        <i class="fa-solid fa-xmark mr-1"></i> Mark All Absent
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="table-responsive">
                        <table class="custom-table" id="examAttendanceTable">
                            <thead>
                                <tr>
                                    <th style="width: 120px;">Admit Roll</th>
                                    <th>Candidate Details</th>
                                    <th>Hall / Room</th>
                                    <th>Exam Status</th>
                                    <th>Invigilator Remarks</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($students)): ?>
                                    <tr>
                                        <td colspan="5">
                                            <div class="empty-state">
                                                <i class="fa-solid fa-users-slash"></i>
                                                <h4>No Candidates Found for this Exam & Class</h4>
                                                <p>Please select another exam or class, or register candidates from Admissions.</p>
                                            </div>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($students as $stu): 
                                        $curr_st = isset($attendance_logs[$stu->id]) ? $attendance_logs[$stu->id]->status : 'present';
                                        $curr_rem = isset($attendance_logs[$stu->id]) ? $attendance_logs[$stu->id]->remarks : '';
                                        
                                        $full_name = trim(($stu->first_name ?? '') . ' ' . ($stu->last_name ?? ''));
                                        if (empty($full_name)) {
                                            $full_name = !empty($stu->student_name) ? $stu->student_name : ('Student #' . $stu->id);
                                        }

                                        $roll_display = !empty($stu->roll_no) ? $stu->roll_no : $stu->id;
                                        $reg_no = !empty($stu->reg_no) ? $stu->reg_no : ('REG-' . $stu->id);
                                    ?>
                                        <tr class="stu-row">
                                            <td style="font-weight: 800; color: #0f172a;">
                                                <span style="font-family: monospace; background: #fffbeb; border: 1px solid #fde68a; padding: 4px 10px; border-radius: 6px; font-size: 13px; color: #b45309;">
                                                    #<?php echo htmlspecialchars($roll_display); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <div class="candidate-cell">
                                                    <div class="candidate-avatar">
                                                        <?php if (!empty($stu->photo) && file_exists(FCPATH . $stu->photo)): ?>
                                                            <img src="<?php echo base_url($stu->photo); ?>" alt="Photo">
                                                        <?php else: ?>
                                                            <span><?php echo strtoupper(substr($full_name, 0, 1)); ?></span>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div>
                                                        <div class="candidate-name"><?php echo htmlspecialchars($full_name); ?></div>
                                                        <div class="candidate-meta">
                                                            <span>Reg: <?php echo htmlspecialchars($reg_no); ?></span>
                                                            <?php if (!empty($stu->phone)): ?>
                                                                <span style="margin-left: 8px;"><i class="fa-solid fa-phone" style="font-size: 10px;"></i> <?php echo htmlspecialchars((string)($stu->phone ?? '')); ?></span>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span style="display: inline-flex; align-items: center; gap: 6px; font-weight: 700; color: #334155; background: #f8fafc; padding: 5px 12px; border-radius: 8px; border: 1px solid #e2e8f0; font-size: 12px;">
                                                    <i class="fa-solid fa-door-open text-amber-500"></i> Hall 101
                                                </span>
                                            </td>
                                            <td>
                                                <div class="status-radio-group">
                                                    <label class="radio-chip chip-present">
                                                        <input type="radio" name="attendance[<?php echo $stu->id; ?>]" value="present" <?php echo ($curr_st === 'present') ? 'checked' : ''; ?>>
                                                        <i class="fa-solid fa-check" style="font-size: 11px;"></i> Present
                                                    </label>
                                                    <label class="radio-chip chip-absent">
                                                        <input type="radio" name="attendance[<?php echo $stu->id; ?>]" value="absent" <?php echo ($curr_st === 'absent') ? 'checked' : ''; ?>>
                                                        <i class="fa-solid fa-xmark" style="font-size: 11px;"></i> Absent / Expelled
                                                    </label>
                                                </div>
                                            </td>
                                            <td>
                                                <input type="text" name="remarks[<?php echo $stu->id; ?>]" class="form-control" style="padding: 7px 12px; font-size: 12.5px; max-width: 250px;" placeholder="Invigilator note / signature..." value="<?php echo htmlspecialchars($curr_rem); ?>">
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <?php if (!empty($students)): ?>
                        <div style="padding: 16px 24px; border-top: 1px solid var(--border-soft); background: #f8fafc; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
                            <span style="font-size: 13px; color: #64748b; font-weight: 600;">
                                Total Candidates: <strong><?php echo count($students); ?></strong>
                            </span>
                            <button type="submit" class="btn-save-attendance">
                                <i class="fa-solid fa-check-double"></i> Save Exam Attendance
                            </button>
                        </div>
                    <?php endif; ?>
                </div>
            </form>

        </main>
    </div>

    <script>
        // Quick Bulk Mark Status for All Candidates
        function markAllStatus(status) {
            const radioButtons = document.querySelectorAll(`input[type="radio"][value="${status}"]`);
            radioButtons.forEach(radio => {
                radio.checked = true;
            });
        }

        // Live Table Search Filter
        function filterExamTable() {
            const query = document.getElementById('examSearchInput').value.toLowerCase();
            const rows = document.querySelectorAll('#examAttendanceTable tbody tr.stu-row');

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
<style>
@media print {
    body.printing-exam-absent tr.exam-row-present { display: none !important; }
}
</style>
<script>
function printExamAbsentList() {
    var rows = document.querySelectorAll('table tbody tr');
    rows.forEach(function(r) {
        var abs = r.querySelector('input[type="radio"][value="absent"]');
        if (!abs) return;
        if (abs.checked) {
            r.classList.remove('exam-row-present');
        } else {
            r.classList.add('exam-row-present');
        }
    });
    document.body.classList.add('printing-exam-absent');
    window.print();
    setTimeout(function() {
        document.body.classList.remove('printing-exam-absent');
        rows.forEach(function(r) { r.classList.remove('exam-row-present'); });
    }, 300);
}
</script>
<?php $this->load->view('institution/includes/footer'); ?>
</body>
</html>
