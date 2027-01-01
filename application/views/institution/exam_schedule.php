<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Exam Schedule - Exam Master', 'institution' => $institution)); ?>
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
        .stat-icon-purple { background: #faf5ff; color: #7c3aed; }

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

        /* Schedule Cell Profile */
        .exam-badge-tag {
            font-weight: 800;
            color: var(--brand-dark);
            font-size: 13.5px;
            line-height: 1.3;
        }

        .class-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-weight: 700;
            color: #1e293b;
            font-size: 13px;
        }

        .section-tag {
            font-size: 11.5px;
            color: #64748b;
            font-weight: 600;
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
            padding: 4px 12px;
            border-radius: 8px;
            font-size: 12.5px;
        }

        .timing-box {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .timing-date {
            font-weight: 700;
            color: var(--brand-dark);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .timing-hours {
            font-size: 11.5px;
            color: #64748b;
            font-weight: 600;
        }

        .room-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-weight: 600;
            color: #334155;
            background: #f8fafc;
            padding: 4px 10px;
            border-radius: 6px;
            border: 1px solid #e2e8f0;
            font-size: 12.5px;
        }

        .marks-tag {
            font-size: 12.5px;
            font-weight: 600;
            color: #1e293b;
        }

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
                        <i class="fa-solid fa-calendar-days text-amber-500"></i>
                        Exam Schedule Management
                    </h1>
                    <p class="page-subtitle">Manage examination timetables, room allocation, and marks distribution for <strong><?php echo htmlspecialchars(!empty($institution->school_name) ? $institution->school_name : ($institution->branch_name ?: 'Branch')); ?></strong></p>
                </div>
                <div class="header-actions">
                    <button type="button" class="btn-action-outline" style="background:#fffbeb; border-color:#fde68a; color:#92400e;" onclick="document.getElementById('bulkExamSchedModal').style.display='flex'; buildBulkExamRows();">
                        <i class="fa-solid fa-table-cells"></i> Bulk Schedule Grid
                    </button>
                    <button type="button" class="btn-action-outline" onclick="document.getElementById('copyExamSchedModal').style.display='flex'">
                        <i class="fa-solid fa-copy"></i> Copy to Class
                    </button>
                    <a href="<?php echo site_url('institution/exam_list'); ?>" class="btn-action-outline">
                        <i class="fa-solid fa-file-signature text-amber-500"></i> Exam Masters
                    </a>
                    <button type="button" onclick="window.print()" class="btn-action-outline">
                        <i class="fa-solid fa-print"></i> Print Routine
                    </button>
                    <button type="button" class="btn-top-add" onclick="openAddModal()">
                        <i class="fa-solid fa-plus"></i> Add Schedule
                    </button>
                </div>
            </div>

            <!-- KPI Metric Summary Cards -->
            <?php 
                $total_slots = count($schedules);
                $unique_classes = array();
                $unique_subjects = array();
                $unique_rooms = array();

                foreach ($schedules as $sch) {
                    if (!empty($sch->class_id)) $unique_classes[$sch->class_id] = true;
                    if (!empty($sch->subject_id)) $unique_subjects[$sch->subject_id] = true;
                    if (!empty($sch->room_no)) $unique_rooms[trim((string)($sch->room_no ?? ''))] = true;
                }
            ?>
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon stat-icon-amber">
                        <i class="fa-solid fa-clipboard-check"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo $total_slots; ?></div>
                        <div class="stat-label">Scheduled Exams</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-emerald">
                        <i class="fa-solid fa-chalkboard"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo count($unique_classes); ?></div>
                        <div class="stat-label">Assigned Classes</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-blue">
                        <i class="fa-solid fa-book-bookmark"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo count($unique_subjects); ?></div>
                        <div class="stat-label">Exam Subjects</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-purple">
                        <i class="fa-solid fa-door-open"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo count($unique_rooms); ?></div>
                        <div class="stat-label">Exam Halls / Rooms</div>
                    </div>
                </div>
            </div>

            <!-- Filter Controls Panel -->
            <div class="filter-panel">
                <form method="GET" action="<?php echo site_url('institution/exam_schedule'); ?>">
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
                                <a href="<?php echo site_url('institution/exam_schedule'); ?>" class="btn-reset" title="Reset Filters">
                                    <i class="fa-solid fa-rotate-left"></i> Reset
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Examination Timetable Table Card -->
            <div class="card-main">
                <div class="card-header-bar">
                    <h2 class="card-header-title">
                        <i class="fa-solid fa-table-list text-amber-500"></i>
                        Examination Timetable Routine
                        <span style="font-size: 12px; font-weight: 700; color: #64748b; background: #f1f5f9; padding: 2px 8px; border-radius: 12px;">
                            <?php echo count($schedules); ?> Exam Slots
                        </span>
                    </h2>
                    <div class="search-box-wrap">
                        <i class="fa-solid fa-search"></i>
                        <input type="text" id="scheduleSearchInput" class="search-box-input" placeholder="Search subject, class, room..." onkeyup="filterScheduleTable()">
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="custom-table" id="scheduleTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Exam Name</th>
                                <th>Class & Section</th>
                                <th>Subject</th>
                                <th>Date & Timing</th>
                                <th>Hall / Room</th>
                                <th>Marks Criteria</th>
                                <th style="text-align: right;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($schedules)): ?>
                                <tr>
                                    <td colspan="8">
                                        <div class="empty-state">
                                            <i class="fa-solid fa-calendar-xmark"></i>
                                            <h4>No Exam Schedules Found</h4>
                                            <p>No examination timetable matches your query. Click <strong>+ Add Schedule</strong> to set one.</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($schedules as $idx => $sch): ?>
                                    <tr>
                                        <td style="font-weight: 700; color: #94a3b8; width: 40px;"><?php echo $idx + 1; ?></td>
                                        <td>
                                            <div class="exam-badge-tag"><?php echo htmlspecialchars($sch->exam_name ?? 'Exam #' . $sch->exam_id); ?></div>
                                        </td>
                                        <td>
                                            <div class="class-pill">
                                                <i class="fa-solid fa-graduation-cap text-amber-500"></i>
                                                <?php echo htmlspecialchars($sch->class_name ?? 'Class #' . $sch->class_id); ?>
                                            </div>
                                            <div class="section-tag">
                                                Section: <?php echo htmlspecialchars(!empty($sch->section_name) ? $sch->section_name : 'All Sections'); ?>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="subject-pill">
                                                <i class="fa-solid fa-book-open"></i>
                                                <?php echo htmlspecialchars($sch->subject_name ?? 'Subject #' . $sch->subject_id); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="timing-box">
                                                <div class="timing-date">
                                                    <i class="fa-regular fa-calendar-check text-amber-500"></i>
                                                    <?php echo date('d M, Y', strtotime($sch->exam_date)); ?>
                                                </div>
                                                <div class="timing-hours">
                                                    <i class="fa-regular fa-clock mr-1"></i>
                                                    <?php echo date('h:i A', strtotime($sch->start_time)); ?> &mdash; <?php echo date('h:i A', strtotime($sch->end_time)); ?>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="room-pill">
                                                <i class="fa-solid fa-door-open text-amber-500"></i>
                                                <?php echo htmlspecialchars((string)($sch->room_no ?? '')); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="marks-tag">
                                                Full: <strong><?php echo number_format(floatval($sch->full_marks ?? 0), 0); ?></strong> 
                                                <span style="color: #94a3b8; margin: 0 4px;">|</span> 
                                                Pass: <span style="color: #dc2626; font-weight: 700;"><?php echo number_format(floatval($sch->pass_marks ?? 0), 0); ?></span>
                                            </div>
                                        </td>
                                        <td style="text-align: right;">
                                            <div class="action-btn-group">
                                                <button type="button" class="action-btn edit-btn" title="Edit Schedule" onclick='openEditModal(<?php echo json_encode($sch, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP); ?>)'>
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </button>
                                                <form method="POST" action="<?php echo site_url('institution/exam_schedule'); ?>" style="display: inline-block; margin: 0;" onsubmit="return confirm('Are you sure you want to delete this schedule slot?');">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="id" value="<?php echo $sch->id; ?>">
                                                    <button type="submit" class="action-btn delete-btn" title="Delete Schedule">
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
    <div id="scheduleModalBackdrop" class="custom-modal-backdrop">
        <div class="custom-modal">
            <div class="custom-modal-header">
                <h3 class="custom-modal-title" id="modalTitle">
                    <i class="fa-solid fa-calendar-plus text-amber-500"></i> Add Exam Schedule
                </h3>
                <button type="button" class="custom-modal-close" onclick="closeModal()">&times;</button>
            </div>
            <form method="POST" action="<?php echo site_url('institution/exam_schedule'); ?>">
                <input type="hidden" name="action" id="formAction" value="add">
                <input type="hidden" name="id" id="scheduleId" value="">

                <div class="custom-modal-body">
                    <div style="margin-bottom: 16px;">
                        <label class="form-label">Select Exam *</label>
                        <select name="exam_id" id="schedExamId" class="form-control" required>
                            <?php foreach ($exams as $ex): ?>
                                <option value="<?php echo $ex->id; ?>"><?php echo htmlspecialchars((string)($ex->name ?? '')); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                        <div>
                            <label class="form-label">Class *</label>
                            <select name="class_id" id="schedClassId" class="form-control" required>
                                <?php foreach ($classes as $c): ?>
                                    <option value="<?php echo $c->id; ?>"><?php echo htmlspecialchars((string)($c->name ?? '')); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Section</label>
                            <select name="section_id" id="schedSectionId" class="form-control">
                                <option value="">All Sections</option>
                                <?php foreach ($sections as $sec): ?>
                                    <option value="<?php echo $sec->id; ?>" data-class="<?php echo intval($sec->class_id); ?>"><?php echo htmlspecialchars((string)($sec->name ?? '')); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                        <div>
                            <label class="form-label">Subject *</label>
                            <select name="subject_id" id="schedSubjectId" class="form-control" required>
                                <?php foreach ($subjects as $sub): ?>
                                    <option value="<?php echo $sub->id; ?>" data-class="<?php echo intval($sub->class_id); ?>"><?php echo htmlspecialchars((string)($sub->name ?? '')); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Room / Hall No</label>
                            <input type="text" name="room_no" id="schedRoomNo" class="form-control" placeholder="e.g. Hall 101" value="Hall 101">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 12px; margin-bottom: 16px;">
                        <div>
                            <label class="form-label">Date *</label>
                            <input type="date" name="exam_date" id="schedDate" class="form-control" required value="<?php echo date('Y-m-d'); ?>">
                        </div>
                        <div>
                            <label class="form-label">Start Time</label>
                            <input type="time" name="start_time" id="schedStartTime" class="form-control" required value="10:00">
                        </div>
                        <div>
                            <label class="form-label">End Time</label>
                            <input type="time" name="end_time" id="schedEndTime" class="form-control" required value="13:00">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                        <div>
                            <label class="form-label">Full Marks</label>
                            <input type="number" step="0.5" name="full_marks" id="schedFullMarks" class="form-control" value="100.00" required>
                        </div>
                        <div>
                            <label class="form-label">Pass Marks</label>
                            <input type="number" step="0.5" name="pass_marks" id="schedPassMarks" class="form-control" value="40.00" required>
                        </div>
                    </div>
                </div>

                <div class="custom-modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeModal()">Cancel</button>
                    <button type="submit" class="btn-submit">
                        <i class="fa-solid fa-check mr-1"></i> Save Schedule
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openAddModal() {
            document.getElementById('modalTitle').innerHTML = '<i class="fa-solid fa-calendar-plus text-amber-500"></i> Add Exam Schedule';
            document.getElementById('formAction').value = 'add';
            document.getElementById('scheduleId').value = '';
            document.getElementById('schedRoomNo').value = 'Hall 101';
            document.getElementById('schedDate').value = '<?php echo date('Y-m-d'); ?>';
            document.getElementById('schedStartTime').value = '10:00';
            document.getElementById('schedEndTime').value = '13:00';
            document.getElementById('schedFullMarks').value = '100.00';
            document.getElementById('schedPassMarks').value = '40.00';
            document.getElementById('scheduleModalBackdrop').style.display = 'flex';
        }

        function openEditModal(sch) {
            document.getElementById('modalTitle').innerHTML = '<i class="fa-solid fa-pen-to-square text-amber-500"></i> Edit Exam Schedule';
            document.getElementById('formAction').value = 'edit';
            document.getElementById('scheduleId').value = sch.id;
            if (sch.exam_id) document.getElementById('schedExamId').value = sch.exam_id;
            if (sch.class_id) document.getElementById('schedClassId').value = sch.class_id;
            if (sch.section_id) document.getElementById('schedSectionId').value = sch.section_id;
            if (sch.subject_id) document.getElementById('schedSubjectId').value = sch.subject_id;
            document.getElementById('schedRoomNo').value = sch.room_no || 'Hall 101';
            document.getElementById('schedDate').value = sch.exam_date || '<?php echo date('Y-m-d'); ?>';
            document.getElementById('schedStartTime').value = sch.start_time || '10:00';
            document.getElementById('schedEndTime').value = sch.end_time || '13:00';
            document.getElementById('schedFullMarks').value = sch.full_marks || '100.00';
            document.getElementById('schedPassMarks').value = sch.pass_marks || '40.00';
            document.getElementById('scheduleModalBackdrop').style.display = 'flex';
        }

        function closeModal() {
            document.getElementById('scheduleModalBackdrop').style.display = 'none';
        }

        window.onclick = function(e) {
            const modal = document.getElementById('scheduleModalBackdrop');
            if (e.target === modal) {
                closeModal();
            }
        };

        function filterScheduleTable() {
            var input = document.getElementById("scheduleSearchInput");
            var filter = input.value.toLowerCase();
            var table = document.getElementById("scheduleTable");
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
<!-- Bulk Exam Schedule Grid Modal (auto consecutive dates skipping Friday + Invigilator conflict warning) -->
<div id="bulkExamSchedModal" style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.65); z-index:99999; align-items:center; justify-content:center; padding:16px;">
    <div style="background:#fff; width:100%; max-width:1060px; max-height:92vh; overflow:hidden; display:flex; flex-direction:column; border-radius:14px; box-shadow:0 25px 50px -12px rgba(15,23,42,0.3);">
        <div style="padding:14px 20px; border-bottom:1px solid #e2e8f0; display:flex; align-items:center; justify-content:space-between; background:#fffbeb;">
            <h3 style="margin:0; font-size:15.5px; font-weight:800; color:#92400e;"><i class="fa-solid fa-table-cells"></i> Bulk Exam Schedule Builder (Auto Dates, Skip Friday)</h3>
            <button type="button" onclick="document.getElementById('bulkExamSchedModal').style.display='none'" style="background:none; border:none; font-size:22px; color:#64748b; cursor:pointer;">&times;</button>
        </div>
        <form method="POST" action="<?php echo site_url('institution/exam_schedule'); ?>" style="display:flex; flex-direction:column; overflow:hidden; flex:1;">
            <input type="hidden" name="action" value="bulk_save_schedule">
            <div style="padding:14px 20px; border-bottom:1px solid #e2e8f0; display:flex; flex-wrap:wrap; gap:10px; align-items:end; background:#f8fafc;">
                <div>
                    <label style="display:block; font-size:11px; font-weight:700; color:#475569;">Exam *</label>
                    <select name="exam_id" required style="padding:6px 10px; border:1px solid #cbd5e1; border-radius:7px; font-size:12.5px;">
                        <?php foreach (($exams ?? []) as $ex): ?>
                            <option value="<?php echo intval($ex->id); ?>" <?php echo (intval($exam_id ?? 0) === intval($ex->id)) ? 'selected' : ''; ?>><?php echo htmlspecialchars((string)($ex->name ?? '')); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label style="display:block; font-size:11px; font-weight:700; color:#475569;">Class *</label>
                    <select name="class_id" id="bulkSchedClass" required onchange="buildBulkExamRows()" style="padding:6px 10px; border:1px solid #cbd5e1; border-radius:7px; font-size:12.5px;">
                        <?php foreach (($classes ?? []) as $cl): ?>
                            <option value="<?php echo intval($cl->id); ?>" <?php echo (intval($class_id ?? 0) === intval($cl->id)) ? 'selected' : ''; ?>><?php echo htmlspecialchars((string)($cl->name ?? '')); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label style="display:block; font-size:11px; font-weight:700; color:#475569;">Start Date (auto skips Friday)</label>
                    <input type="date" id="bulkSchedStart" value="<?php echo date('Y-m-d'); ?>" onchange="applyBulkExamDates()" style="padding:6px 10px; border:1px solid #cbd5e1; border-radius:7px; font-size:12.5px;">
                </div>
                <div>
                    <label style="display:block; font-size:11px; font-weight:700; color:#475569;">Default Time</label>
                    <input type="time" id="bulkSchedSt" value="10:00" style="padding:5px 8px; border:1px solid #cbd5e1; border-radius:7px; font-size:12px;"> –
                    <input type="time" id="bulkSchedEn" value="13:00" style="padding:5px 8px; border:1px solid #cbd5e1; border-radius:7px; font-size:12px;">
                </div>
                <button type="button" onclick="applyBulkExamDates()" style="padding:7px 12px; border:1px solid #fde68a; background:#fffbeb; color:#b45309; border-radius:7px; font-size:12px; font-weight:700; cursor:pointer;"><i class="fa-solid fa-wand-magic-sparkles"></i> Auto Dates</button>
            </div>
            <div style="overflow:auto; padding:12px 20px; flex:1;">
                <table class="no-auto-enhance" style="width:100%; border-collapse:collapse; font-size:12.5px;">
                    <thead>
                        <tr style="background:#f8fafc; border-bottom:1px solid #e2e8f0;">
                            <th style="padding:8px; text-align:left;">Subject</th>
                            <th style="padding:8px;">Date</th>
                            <th style="padding:8px;">Start</th>
                            <th style="padding:8px;">End</th>
                            <th style="padding:8px;">Room</th>
                            <th style="padding:8px;">Full</th>
                            <th style="padding:8px;">Pass</th>
                            <th style="padding:8px;">Invigilator</th>
                        </tr>
                    </thead>
                    <tbody id="bulkExamRowsBody"></tbody>
                </table>
            </div>
            <div style="padding:12px 20px; border-top:1px solid #e2e8f0; display:flex; justify-content:flex-end; gap:10px; background:#f8fafc;">
                <button type="button" onclick="document.getElementById('bulkExamSchedModal').style.display='none'" style="padding:8px 16px; border:1px solid #cbd5e1; background:#fff; border-radius:8px; font-weight:700; cursor:pointer;">Cancel</button>
                <button type="submit" style="padding:8px 20px; border:none; background:#f59e0b; color:#fff; border-radius:8px; font-weight:700; cursor:pointer;"><i class="fa-solid fa-floppy-disk"></i> Save All Schedules</button>
            </div>
        </form>
    </div>
</div>

<!-- Copy Schedule to Another Class Modal -->
<div id="copyExamSchedModal" style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.65); z-index:99999; align-items:center; justify-content:center; padding:20px;">
    <div style="background:#fff; width:100%; max-width:440px; border-radius:14px; overflow:hidden; box-shadow:0 25px 50px -12px rgba(15,23,42,0.25);">
        <div style="padding:16px 20px; border-bottom:1px solid #e2e8f0; display:flex; align-items:center; justify-content:space-between; background:#f8fafc;">
            <h3 style="margin:0; font-size:15px; font-weight:800; color:#0f172a;"><i class="fa-solid fa-copy" style="color:#2563eb;"></i> Copy Exam Schedule to Class</h3>
            <button type="button" onclick="document.getElementById('copyExamSchedModal').style.display='none'" style="background:none; border:none; font-size:20px; color:#64748b; cursor:pointer;">&times;</button>
        </div>
        <form method="POST" action="<?php echo site_url('institution/exam_schedule'); ?>" style="padding:20px;">
            <input type="hidden" name="action" value="copy_schedule">
            <div style="margin-bottom:12px;">
                <label style="display:block; font-size:12px; font-weight:700; margin-bottom:4px;">Exam *</label>
                <select name="exam_id" required style="width:100%; padding:8px 10px; border:1px solid #cbd5e1; border-radius:8px;">
                    <?php foreach (($exams ?? []) as $ex): ?>
                        <option value="<?php echo intval($ex->id); ?>"><?php echo htmlspecialchars((string)($ex->name ?? '')); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div style="margin-bottom:12px;">
                <label style="display:block; font-size:12px; font-weight:700; margin-bottom:4px;">From Class *</label>
                <select name="from_class_id" required style="width:100%; padding:8px 10px; border:1px solid #cbd5e1; border-radius:8px;">
                    <?php foreach (($classes ?? []) as $cl): ?>
                        <option value="<?php echo intval($cl->id); ?>"><?php echo htmlspecialchars((string)($cl->name ?? '')); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div style="margin-bottom:16px;">
                <label style="display:block; font-size:12px; font-weight:700; margin-bottom:4px;">To Class *</label>
                <select name="to_class_id" required style="width:100%; padding:8px 10px; border:1px solid #cbd5e1; border-radius:8px;">
                    <?php foreach (($classes ?? []) as $cl): ?>
                        <option value="<?php echo intval($cl->id); ?>"><?php echo htmlspecialchars((string)($cl->name ?? '')); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div style="display:flex; justify-content:flex-end; gap:8px;">
                <button type="button" onclick="document.getElementById('copyExamSchedModal').style.display='none'" style="padding:8px 16px; border:1px solid #cbd5e1; background:#fff; border-radius:8px; font-weight:600; cursor:pointer;">Cancel</button>
                <button type="submit" style="padding:8px 18px; border:none; background:#f59e0b; color:#fff; border-radius:8px; font-weight:700; cursor:pointer;">Copy Schedule</button>
            </div>
        </form>
    </div>
</div>

<script>
var EX_SUBS = <?php echo json_encode(array_map(function($s) { return array('id' => intval($s->id), 'class_id' => intval($s->class_id), 'name' => (string)$s->name, 'full_mark' => floatval($s->full_mark ?? 100), 'pass_mark' => floatval($s->pass_mark ?? 33)); }, $subjects ?? array())); ?>;
var EX_TEACHERS = <?php echo json_encode(array_map(function($t) { return trim(($t->first_name ?? '') . ' ' . ($t->last_name ?? '')); }, $teachers ?? array())); ?>;

function nextNonFriday(d) {
    while (d.getDay() === 5) { d.setDate(d.getDate() + 1); } // skip Friday
    return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
}

function buildBulkExamRows() {
    var cid = document.getElementById('bulkSchedClass').value;
    var body = document.getElementById('bulkExamRowsBody');
    var list = EX_SUBS.filter(function(s) { return String(s.class_id) === String(cid); });
    if (!list.length) {
        body.innerHTML = '<tr><td colspan="8" style="padding:18px; text-align:center; color:#64748b;">No subjects found for this class.</td></tr>';
        return;
    }
    var stDef = document.getElementById('bulkSchedSt').value || '10:00';
    var enDef = document.getElementById('bulkSchedEn').value || '13:00';
    var tOpts = '<option value="">-- Optional --</option>' + EX_TEACHERS.filter(Boolean).map(function(n) {
        var e = n.replace(/</g, '&lt;').replace(/"/g, '&quot;');
        return '<option value="' + e + '">' + e + '</option>';
    }).join('');
    body.innerHTML = list.map(function(s, i) {
        return '<tr style="border-bottom:1px solid #f1f5f9;">' +
            '<td style="padding:6px 8px; font-weight:700;">' + s.name.replace(/</g, '&lt;') + '<input type="hidden" name="rows[' + i + '][subject_id]" value="' + s.id + '"></td>' +
            '<td style="padding:6px 4px;"><input type="date" name="rows[' + i + '][exam_date]" class="bk-ex-date" style="padding:4px 6px; border:1px solid #cbd5e1; border-radius:6px; font-size:12px;"></td>' +
            '<td style="padding:6px 4px;"><input type="time" name="rows[' + i + '][start_time]" value="' + stDef + '" style="padding:4px 6px; border:1px solid #cbd5e1; border-radius:6px; font-size:12px;"></td>' +
            '<td style="padding:6px 4px;"><input type="time" name="rows[' + i + '][end_time]" value="' + enDef + '" style="padding:4px 6px; border:1px solid #cbd5e1; border-radius:6px; font-size:12px;"></td>' +
            '<td style="padding:6px 4px;"><input type="text" name="rows[' + i + '][room_no]" value="Room 101" style="width:90px; padding:4px 6px; border:1px solid #cbd5e1; border-radius:6px; font-size:12px;"></td>' +
            '<td style="padding:6px 4px;"><input type="number" name="rows[' + i + '][full_marks]" value="' + (s.full_mark || 100) + '" style="width:62px; padding:4px 6px; border:1px solid #cbd5e1; border-radius:6px; font-size:12px;"></td>' +
            '<td style="padding:6px 4px;"><input type="number" name="rows[' + i + '][pass_marks]" value="' + (s.pass_mark || 33) + '" style="width:62px; padding:4px 6px; border:1px solid #cbd5e1; border-radius:6px; font-size:12px;"></td>' +
            '<td style="padding:6px 4px;"><select name="rows[' + i + '][invigilator]" style="max-width:140px; padding:4px 6px; border:1px solid #cbd5e1; border-radius:6px; font-size:12px;">' + tOpts + '</select></td>' +
            '</tr>';
    }).join('');
    applyBulkExamDates();
}

function applyBulkExamDates() {
    var startStr = document.getElementById('bulkSchedStart').value;
    if (!startStr) return;
    var parts = startStr.split('-');
    var cur = new Date(parseInt(parts[0], 10), parseInt(parts[1], 10) - 1, parseInt(parts[2], 10));
    document.querySelectorAll('.bk-ex-date').forEach(function(inp) {
        inp.value = nextNonFriday(cur);
        cur.setDate(cur.getDate() + 1);
    });
}
</script>
<?php $this->load->view('institution/includes/footer'); ?>
</body>
</html>
