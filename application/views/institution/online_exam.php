<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Online Exam Management', 'institution' => $institution)); ?>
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
        .stat-icon-slate { background: #f1f5f9; color: #64748b; }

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
            grid-template-columns: repeat(3, 1fr) auto;
            gap: 16px;
            align-items: flex-end;
        }

        @media (max-width: 992px) {
            .filter-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 600px) {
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

        /* Exam Cell Profile */
        .exam-title-cell {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .exam-type-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: linear-gradient(135deg, #fffbeb, #fef3c7);
            color: #d97706;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
            border: 1px solid #fde68a;
        }

        .exam-title-text {
            font-weight: 800;
            color: var(--brand-dark);
            line-height: 1.3;
        }

        .exam-inst-text {
            font-size: 12px;
            color: var(--text-muted);
            margin-top: 2px;
            max-width: 260px;
            line-height: 1.3;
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

        .class-label {
            font-weight: 700;
            color: #1e293b;
            font-size: 13px;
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

        .badge-running { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
        .badge-upcoming { background: #e0f2fe; color: #0284c7; border: 1px solid #bae6fd; }
        .badge-closed { background: #f1f5f9; color: #64748b; border: 1px solid #e2e8f0; }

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
                        <i class="fa-solid fa-desktop text-amber-500"></i>
                        Online Examination
                    </h1>
                    <p class="page-subtitle">Schedule online quizzes, MCQ assessments, and virtual exams for <strong><?php echo htmlspecialchars(!empty($institution->school_name) ? $institution->school_name : ($institution->branch_name ?: 'Branch')); ?></strong></p>
                </div>
                <div class="header-actions">
                    <a href="<?php echo site_url('institution/online_question_bank'); ?>" class="btn-action-outline">
                        <i class="fa-solid fa-file-circle-question text-amber-500"></i> Question Bank
                    </a>
                    <a href="<?php echo site_url('institution/online_exam_result'); ?>" class="btn-action-outline">
                        <i class="fa-solid fa-chart-column text-amber-500"></i> Exam Results
                    </a>
                    <button type="button" class="btn-top-add" onclick="openAddModal()">
                        <i class="fa-solid fa-plus"></i> Add Online Exam
                    </button>
                </div>
            </div>

            <!-- KPI Metric Summary Cards -->
            <?php 
                $total_exams = count($exams);
                $running_count = 0;
                $upcoming_count = 0;
                $closed_count = 0;

                foreach ($exams as $ex) {
                    $st = $ex->status ?? 'upcoming';
                    if ($st === 'running') $running_count++;
                    elseif ($st === 'upcoming') $upcoming_count++;
                    elseif ($st === 'closed') $closed_count++;
                }
            ?>
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon stat-icon-amber">
                        <i class="fa-solid fa-laptop-code"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo $total_exams; ?></div>
                        <div class="stat-label">Total Online Exams</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-emerald">
                        <i class="fa-solid fa-tower-broadcast"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo $running_count; ?></div>
                        <div class="stat-label">Live / Running Now</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-blue">
                        <i class="fa-solid fa-clock"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo $upcoming_count; ?></div>
                        <div class="stat-label">Upcoming Exams</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-slate">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo $closed_count; ?></div>
                        <div class="stat-label">Completed / Closed</div>
                    </div>
                </div>
            </div>

            <!-- Filter Controls Panel -->
            <div class="filter-panel">
                <form method="GET" action="<?php echo site_url('institution/online_exam'); ?>">
                    <div class="filter-grid">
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
                                    <option value="<?php echo $s->id; ?>" <?php echo ($subject_id == $s->id) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars((string)($s->name ?? '')); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div>
                            <label class="form-label"><i class="fa-solid fa-filter text-amber-500 mr-1"></i> Status</label>
                            <select name="status" class="form-control">
                                <option value="">All Status</option>
                                <option value="running" <?php echo ($status_filter === 'running') ? 'selected' : ''; ?>>Running</option>
                                <option value="upcoming" <?php echo ($status_filter === 'upcoming') ? 'selected' : ''; ?>>Upcoming</option>
                                <option value="closed" <?php echo ($status_filter === 'closed') ? 'selected' : ''; ?>>Closed</option>
                            </select>
                        </div>

                        <div style="display: flex; gap: 8px;">
                            <button type="submit" class="btn-filter">
                                <i class="fa-solid fa-filter"></i> Filter
                            </button>
                            <?php if (!empty($class_id) || !empty($subject_id) || !empty($status_filter)): ?>
                                <a href="<?php echo site_url('institution/online_exam'); ?>" class="btn-reset" title="Reset Filters">
                                    <i class="fa-solid fa-rotate-left"></i> Reset
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Online Exams Table Card -->
            <div class="card-main">
                <div class="card-header-bar">
                    <h2 class="card-header-title">
                        <i class="fa-solid fa-list-check text-amber-500"></i>
                        Online Exams Directory
                        <span style="font-size: 12px; font-weight: 700; color: #64748b; background: #f1f5f9; padding: 2px 8px; border-radius: 12px;">
                            <?php echo count($exams); ?> Assessments
                        </span>
                    </h2>
                    <div class="search-box-wrap">
                        <i class="fa-solid fa-search"></i>
                        <input type="text" id="onlineExamSearchInput" class="search-box-input" placeholder="Search title, class, subject..." onkeyup="filterOnlineExamTable()">
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="custom-table" id="onlineExamTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Exam Title & Instructions</th>
                                <th>Class & Subject</th>
                                <th>Date & Duration</th>
                                <th>Marks Criteria</th>
                                <th>Status</th>
                                <th style="text-align: right;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($exams)): ?>
                                <tr>
                                    <td colspan="7">
                                        <div class="empty-state">
                                            <i class="fa-solid fa-laptop-code"></i>
                                            <h4>No Online Exams Found</h4>
                                            <p>No virtual exams or mock tests match your filter. Click <strong>+ Add Online Exam</strong> to create one.</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($exams as $idx => $ex): ?>
                                    <tr>
                                        <td style="font-weight: 700; color: #94a3b8; width: 40px;"><?php echo $idx + 1; ?></td>
                                        <td>
                                            <div class="exam-title-cell">
                                                <div class="exam-type-icon">
                                                    <i class="fa-solid fa-computer"></i>
                                                </div>
                                                <div>
                                                    <div class="exam-title-text"><?php echo htmlspecialchars((string)($ex->title ?? '')); ?></div>
                                                    <?php if (!empty($ex->instruction)): ?>
                                                        <div class="exam-inst-text"><?php echo htmlspecialchars((string)($ex->instruction ?? '')); ?></div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="class-label">
                                                <i class="fa-solid fa-graduation-cap text-amber-500 mr-1"></i>
                                                <?php echo htmlspecialchars($ex->class_name ?? 'Class #' . $ex->class_id); ?>
                                            </div>
                                            <div style="margin-top: 3px;">
                                                <span class="subject-pill">
                                                    <i class="fa-solid fa-book-open"></i>
                                                    <?php echo htmlspecialchars($ex->subject_name ?? 'Subject #' . $ex->subject_id); ?>
                                                </span>
                                            </div>
                                        </td>
                                        <td>
                                            <div style="font-weight: 700; color: var(--brand-dark); display: flex; align-items: center; gap: 6px;">
                                                <i class="fa-regular fa-calendar-check text-amber-500"></i>
                                                <?php echo date('d M, Y', strtotime($ex->exam_date)); ?>
                                            </div>
                                            <div style="font-size: 12px; color: #64748b; margin-top: 2px;">
                                                <i class="fa-regular fa-clock mr-1"></i>
                                                <?php echo htmlspecialchars((string)($ex->duration_minutes ?? '')); ?> Mins &bull; <?php echo date('h:i A', strtotime($ex->start_time)); ?>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="marks-tag">
                                                Total: <strong><?php echo number_format(floatval($ex->total_marks ?? 0), 0); ?></strong> 
                                                <span style="color: #94a3b8; margin: 0 4px;">|</span> 
                                                Pass: <span style="color: #dc2626; font-weight: 700;"><?php echo number_format(floatval($ex->pass_marks ?? 0), 0); ?></span>
                                            </div>
                                        </td>
                                        <td>
                                            <?php 
                                            $st = $ex->status ?? 'upcoming';
                                            $badge_cls = 'badge-upcoming';
                                            $icon_cls = 'fa-clock';
                                            if ($st === 'running') {
                                                $badge_cls = 'badge-running';
                                                $icon_cls = 'fa-tower-broadcast';
                                            } elseif ($st === 'closed') {
                                                $badge_cls = 'badge-closed';
                                                $icon_cls = 'fa-circle-check';
                                            }
                                            ?>
                                            <span class="badge-status <?php echo $badge_cls; ?>">
                                                <i class="fa-solid <?php echo $icon_cls; ?>"></i>
                                                <?php echo ucfirst($st); ?>
                                            </span>
                                        </td>
                                        <td style="text-align: right;">
                                            <div class="action-btn-group">
                                                <button type="button" class="action-btn edit-btn" title="Edit Online Exam" onclick='openEditModal(<?php echo json_encode($ex, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP); ?>)'>
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </button>
                                                <form method="POST" action="<?php echo site_url('institution/online_exam'); ?>" style="display: inline-block; margin: 0;" onsubmit="return confirm('Are you sure you want to delete this online exam?');">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="id" value="<?php echo $ex->id; ?>">
                                                    <button type="submit" class="action-btn delete-btn" title="Delete Exam">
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
    <div id="examModalBackdrop" class="custom-modal-backdrop">
        <div class="custom-modal">
            <div class="custom-modal-header">
                <h3 class="custom-modal-title" id="modalTitle">
                    <i class="fa-solid fa-laptop-code text-amber-500"></i> Add Online Exam
                </h3>
                <button type="button" class="custom-modal-close" onclick="closeModal()">&times;</button>
            </div>
            <form method="POST" action="<?php echo site_url('institution/online_exam'); ?>">
                <input type="hidden" name="action" id="formAction" value="add">
                <input type="hidden" name="id" id="examId" value="">

                <div class="custom-modal-body">
                    <div style="margin-bottom: 16px;">
                        <label class="form-label">Exam Title *</label>
                        <input type="text" name="title" id="exTitle" class="form-control" required placeholder="e.g. Science Model MCQ Test 2026">
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                        <div>
                            <label class="form-label">Class *</label>
                            <select name="class_id" id="exClassId" class="form-control" required>
                                <?php foreach ($classes as $c): ?>
                                    <option value="<?php echo $c->id; ?>"><?php echo htmlspecialchars((string)($c->name ?? '')); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Subject *</label>
                            <select name="subject_id" id="exSubjectId" class="form-control" required>
                                <?php foreach ($subjects as $s): ?>
                                    <option value="<?php echo $s->id; ?>"><?php echo htmlspecialchars((string)($s->name ?? '')); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 12px; margin-bottom: 16px;">
                        <div>
                            <label class="form-label">Date *</label>
                            <input type="date" name="exam_date" id="exDate" class="form-control" required value="<?php echo date('Y-m-d'); ?>">
                        </div>
                        <div>
                            <label class="form-label">Start Time</label>
                            <input type="time" name="start_time" id="exStartTime" class="form-control" required value="10:00">
                        </div>
                        <div>
                            <label class="form-label">Duration (Mins)</label>
                            <input type="number" name="duration_minutes" id="exDuration" class="form-control" value="60" required>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 12px; margin-bottom: 16px;">
                        <div>
                            <label class="form-label">Total Marks</label>
                            <input type="number" step="0.5" name="total_marks" id="exTotalMarks" class="form-control" value="50.00" required>
                        </div>
                        <div>
                            <label class="form-label">Pass Marks</label>
                            <input type="number" step="0.5" name="pass_marks" id="exPassMarks" class="form-control" value="20.00" required>
                        </div>
                        <div>
                            <label class="form-label">Status</label>
                            <select name="status" id="exStatus" class="form-control">
                                <option value="upcoming">Upcoming</option>
                                <option value="running">Running</option>
                                <option value="closed">Closed</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="form-label">Exam Instructions</label>
                        <textarea name="instruction" id="exInstruction" rows="3" class="form-control" placeholder="Exam rules, negative marking notes, guidelines..."></textarea>
                    </div>
                </div>

                <div class="custom-modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeModal()">Cancel</button>
                    <button type="submit" class="btn-submit">
                        <i class="fa-solid fa-check mr-1"></i> Save Online Exam
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openAddModal() {
            document.getElementById('modalTitle').innerHTML = '<i class="fa-solid fa-laptop-code text-amber-500"></i> Add Online Exam';
            document.getElementById('formAction').value = 'add';
            document.getElementById('examId').value = '';
            document.getElementById('exTitle').value = '';
            document.getElementById('exDate').value = '<?php echo date('Y-m-d'); ?>';
            document.getElementById('exStartTime').value = '10:00';
            document.getElementById('exDuration').value = '60';
            document.getElementById('exTotalMarks').value = '50.00';
            document.getElementById('exPassMarks').value = '20.00';
            document.getElementById('exStatus').value = 'upcoming';
            document.getElementById('exInstruction').value = 'Answer all questions within time limit.';
            document.getElementById('examModalBackdrop').style.display = 'flex';
        }

        function openEditModal(ex) {
            document.getElementById('modalTitle').innerHTML = '<i class="fa-solid fa-pen-to-square text-amber-500"></i> Edit Online Exam';
            document.getElementById('formAction').value = 'edit';
            document.getElementById('examId').value = ex.id;
            document.getElementById('exTitle').value = ex.title || '';
            if (ex.class_id) document.getElementById('exClassId').value = ex.class_id;
            if (ex.subject_id) document.getElementById('exSubjectId').value = ex.subject_id;
            document.getElementById('exDate').value = ex.exam_date || '<?php echo date('Y-m-d'); ?>';
            document.getElementById('exStartTime').value = ex.start_time || '10:00';
            document.getElementById('exDuration').value = ex.duration_minutes || '60';
            document.getElementById('exTotalMarks').value = ex.total_marks || '50.00';
            document.getElementById('exPassMarks').value = ex.pass_marks || '20.00';
            document.getElementById('exStatus').value = ex.status || 'upcoming';
            document.getElementById('exInstruction').value = ex.instruction || '';
            document.getElementById('examModalBackdrop').style.display = 'flex';
        }

        function closeModal() {
            document.getElementById('examModalBackdrop').style.display = 'none';
        }

        window.onclick = function(e) {
            const modal = document.getElementById('examModalBackdrop');
            if (e.target === modal) {
                closeModal();
            }
        };

        function filterOnlineExamTable() {
            var input = document.getElementById("onlineExamSearchInput");
            var filter = input.value.toLowerCase();
            var table = document.getElementById("onlineExamTable");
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
</body>
</html>
