<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Exam Management - Exam Master', 'institution' => $institution)); ?>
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

        .btn-schedule-link {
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

        .btn-schedule-link:hover {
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
        .exam-cell {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .exam-badge-icon {
            width: 40px;
            height: 40px;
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
            font-size: 14px;
            line-height: 1.3;
        }

        .exam-desc-text {
            font-size: 12px;
            color: var(--text-muted);
            margin-top: 2px;
            max-width: 280px;
            line-height: 1.4;
        }

        .term-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #f8fafc;
            border: 1px solid var(--border-soft);
            padding: 4px 10px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 12px;
            color: #475569;
        }

        .session-pill {
            display: inline-block;
            background: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #dbeafe;
            padding: 3px 10px;
            border-radius: 6px;
            font-weight: 700;
            font-size: 12px;
        }

        .date-period {
            font-size: 12.5px;
            font-weight: 600;
            color: var(--text-heading);
            display: flex;
            align-items: center;
            gap: 6px;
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

        .badge-active { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
        .badge-completed { background: #f1f5f9; color: #64748b; border: 1px solid #e2e8f0; }
        .badge-upcoming { background: #e0f2fe; color: #0284c7; border: 1px solid #bae6fd; }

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
            max-width: 580px;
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
                        <i class="fa-solid fa-file-signature text-amber-500"></i>
                        Exam Management
                    </h1>
                    <p class="page-subtitle">Configure examination masters, sessions, terms, and date intervals for <strong><?php echo htmlspecialchars(!empty($institution->school_name) ? $institution->school_name : ($institution->branch_name ?: 'Branch')); ?></strong></p>
                </div>
                <div class="header-actions">
                    <a href="<?php echo site_url('institution/exam_schedule'); ?>" class="btn-schedule-link">
                        <i class="fa-regular fa-calendar-days text-amber-500"></i> Exam Schedule
                    </a>
                    <button type="button" class="btn-top-add" onclick="openAddModal()">
                        <i class="fa-solid fa-plus"></i> Add New Exam
                    </button>
                </div>
            </div>

            <!-- KPI Metric Summary Cards -->
            <?php 
                $total_exams = count($exams);
                $active_count = 0;
                $upcoming_count = 0;
                $completed_count = 0;

                foreach ($exams as $ex) {
                    $st = $ex->status ?? 'active';
                    if ($st === 'active') $active_count++;
                    elseif ($st === 'upcoming') $upcoming_count++;
                    elseif ($st === 'completed') $completed_count++;
                }
            ?>
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon stat-icon-amber">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo $total_exams; ?></div>
                        <div class="stat-label">Total Exams</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-emerald">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo $active_count; ?></div>
                        <div class="stat-label">Active / Ongoing</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-blue">
                        <i class="fa-solid fa-hourglass-start"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo $upcoming_count; ?></div>
                        <div class="stat-label">Upcoming Exams</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-purple">
                        <i class="fa-solid fa-flag-checkered"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo $completed_count; ?></div>
                        <div class="stat-label">Completed Exams</div>
                    </div>
                </div>
            </div>

            <!-- Filter Controls Panel -->
            <div class="filter-panel">
                <form method="GET" action="<?php echo site_url('institution/exam_list'); ?>">
                    <div class="filter-grid">
                        <div>
                            <label class="form-label"><i class="fa-regular fa-calendar text-amber-500 mr-1"></i> Academic Session</label>
                            <input type="text" name="session" class="form-control" placeholder="e.g. 2026" value="<?php echo htmlspecialchars($session_filter ?? ''); ?>">
                        </div>

                        <div>
                            <label class="form-label"><i class="fa-solid fa-bookmark text-amber-500 mr-1"></i> Exam Term</label>
                            <select name="term" class="form-control">
                                <option value="">All Terms (Show All)</option>
                                <option value="1st Term" <?php echo ($term_filter === '1st Term') ? 'selected' : ''; ?>>1st Term</option>
                                <option value="Mid Term" <?php echo ($term_filter === 'Mid Term') ? 'selected' : ''; ?>>Mid Term</option>
                                <option value="Final Term" <?php echo ($term_filter === 'Final Term') ? 'selected' : ''; ?>>Final Term</option>
                                <option value="Annual Exam" <?php echo ($term_filter === 'Annual Exam') ? 'selected' : ''; ?>>Annual Exam</option>
                            </select>
                        </div>

                        <div style="display: flex; gap: 8px;">
                            <button type="submit" class="btn-filter">
                                <i class="fa-solid fa-filter"></i> Filter
                            </button>
                            <?php if (!empty($session_filter) || !empty($term_filter)): ?>
                                <a href="<?php echo site_url('institution/exam_list'); ?>" class="btn-reset" title="Reset Filters">
                                    <i class="fa-solid fa-rotate-left"></i> Reset
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Exams Directory Table Card -->
            <div class="card-main">
                <div class="card-header-bar">
                    <h2 class="card-header-title">
                        <i class="fa-solid fa-list-ul text-amber-500"></i>
                        Exams Directory
                        <span style="font-size: 12px; font-weight: 700; color: #64748b; background: #f1f5f9; padding: 2px 8px; border-radius: 12px;">
                            <?php echo count($exams); ?> Registered
                        </span>
                    </h2>
                    <div class="search-box-wrap">
                        <i class="fa-solid fa-search"></i>
                        <input type="text" id="examSearchInput" class="search-box-input" placeholder="Search exam name, term, session..." onkeyup="filterExamTable()">
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="custom-table" id="examTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Exam Name & Details</th>
                                <th>Term / Type</th>
                                <th>Academic Session</th>
                                <th>Schedule Period</th>
                                <th>Status</th>
                                <th style="text-align: right;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($exams)): ?>
                                <tr>
                                    <td colspan="7">
                                        <div class="empty-state">
                                            <i class="fa-solid fa-file-signature"></i>
                                            <h4>No Exams Found</h4>
                                            <p>No exams have been scheduled yet. Click <strong>+ Add New Exam</strong> to create one.</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($exams as $idx => $ex): ?>
                                    <tr>
                                        <td style="font-weight: 700; color: #94a3b8; width: 40px;"><?php echo $idx + 1; ?></td>
                                        <td>
                                            <div class="exam-cell">
                                                <div class="exam-badge-icon">
                                                    <i class="fa-solid fa-pen-nib"></i>
                                                </div>
                                                <div>
                                                    <div class="exam-title-text"><?php echo htmlspecialchars((string)($ex->name ?? '')); ?></div>
                                                    <?php if (!empty($ex->description)): ?>
                                                        <div class="exam-desc-text"><?php echo htmlspecialchars((string)($ex->description ?? '')); ?></div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="term-pill">
                                                <i class="fa-solid fa-bookmark text-amber-500" style="font-size: 11px;"></i>
                                                <?php echo htmlspecialchars((string)($ex->term ?? '')); ?>
                                            </div>
                                            <?php $in_final = (!isset($ex->include_in_final) || intval($ex->include_in_final) === 1); ?>
                                            <div style="margin-top:4px;">
                                                <?php if ($in_final): ?>
                                                    <span style="display:inline-flex; align-items:center; gap:4px; font-size:10.5px; font-weight:700; color:#047857; background:#ecfdf5; border:1px solid #a7f3d0; padding:2px 7px; border-radius:999px;">
                                                        <i class="fa-solid fa-check-circle"></i> Final Result
                                                    </span>
                                                <?php else: ?>
                                                    <span style="display:inline-flex; align-items:center; gap:4px; font-size:10.5px; font-weight:700; color:#64748b; background:#f1f5f9; border:1px solid #cbd5e1; padding:2px 7px; border-radius:999px;">
                                                        <i class="fa-solid fa-ban"></i> Excluded (Monthly)
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="session-pill"><?php echo htmlspecialchars((string)($ex->academic_session ?? '')); ?></span>
                                        </td>
                                        <td>
                                            <div class="date-period">
                                                <i class="fa-regular fa-calendar-days text-amber-500"></i>
                                                <span><?php echo date('d M, Y', strtotime($ex->start_date)); ?> &mdash; <?php echo date('d M, Y', strtotime($ex->end_date)); ?></span>
                                            </div>
                                        </td>
                                        <td>
                                            <?php 
                                            $st = $ex->status ?? 'active';
                                            $badge_cls = 'badge-active';
                                            $icon_cls = 'fa-circle-check';
                                            if ($st === 'completed') {
                                                $badge_cls = 'badge-completed';
                                                $icon_cls = 'fa-flag-checkered';
                                            } elseif ($st === 'upcoming') {
                                                $badge_cls = 'badge-upcoming';
                                                $icon_cls = 'fa-clock';
                                            }
                                            ?>
                                            <span class="badge-status <?php echo $badge_cls; ?>">
                                                <i class="fa-solid <?php echo $icon_cls; ?>"></i>
                                                <?php echo ucfirst($st); ?>
                                            </span>
                                            <?php if (!empty($ex->is_locked)): ?>
                                                <span class="badge-status" style="background:#fef2f2; color:#dc2626; margin-left:4px;">
                                                    <i class="fa-solid fa-lock"></i> Locked
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="text-align: right;">
                                            <div class="action-btn-group">
                                                <form method="POST" action="<?php echo site_url('institution/exam_list'); ?>" style="display:inline-block; margin:0;">
                                                    <input type="hidden" name="action" value="toggle_final">
                                                    <input type="hidden" name="id" value="<?php echo intval($ex->id); ?>">
                                                    <input type="hidden" name="include_in_final" value="<?php echo $in_final ? '0' : '1'; ?>">
                                                    <button type="submit" class="action-btn" style="background:<?php echo $in_final ? '#ecfdf5; color:#059669;' : '#f1f5f9; color:#64748b;'; ?>" title="<?php echo $in_final ? 'Exclude from Final Combined Result' : 'Include in Final Combined Result'; ?>">
                                                        <i class="fa-solid <?php echo $in_final ? 'fa-award' : 'fa-minus-circle'; ?>"></i>
                                                    </button>
                                                </form>
                                                <button type="button" class="action-btn" style="background:#eff6ff; color:#1d4ed8;" title="Clone Exam" onclick="openCloneExamModal(<?php echo intval($ex->id); ?>, '<?php echo htmlspecialchars(addslashes($ex->name ?? 'Exam')); ?>')">
                                                    <i class="fa-solid fa-copy"></i>
                                                </button>
                                                <form method="POST" action="<?php echo site_url('institution/exam_list'); ?>" style="display:inline-block; margin:0;" onsubmit="return confirm('<?php echo !empty($ex->is_locked) ? 'Unlock this exam for marks editing?' : 'Publish & Lock this exam? Marks entry will be locked.'; ?>');">
                                                    <input type="hidden" name="action" value="toggle_lock">
                                                    <input type="hidden" name="id" value="<?php echo intval($ex->id); ?>">
                                                    <input type="hidden" name="is_locked" value="<?php echo !empty($ex->is_locked) ? '0' : '1'; ?>">
                                                    <button type="submit" class="action-btn" style="background:<?php echo !empty($ex->is_locked) ? '#dcfce7; color:#15803d;' : '#fef3c7; color:#b45309;'; ?>" title="<?php echo !empty($ex->is_locked) ? 'Unlock Exam' : 'Publish &amp; Lock Exam'; ?>">
                                                        <i class="fa-solid <?php echo !empty($ex->is_locked) ? 'fa-lock-open' : 'fa-lock'; ?>"></i>
                                                    </button>
                                                </form>
                                                <button type="button" class="action-btn edit-btn" title="Edit Exam" onclick='openEditModal(<?php echo json_encode($ex, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP); ?>)'>
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </button>
                                                <form method="POST" action="<?php echo site_url('institution/exam_list'); ?>" style="display: inline-block; margin: 0;" onsubmit="return confirm('Are you sure you want to delete this exam master? All schedules under it might be affected.');">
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
                    <i class="fa-solid fa-file-circle-plus text-amber-500"></i> Add New Exam
                </h3>
                <button type="button" class="custom-modal-close" onclick="closeModal()">&times;</button>
            </div>
            <form method="POST" action="<?php echo site_url('institution/exam_list'); ?>">
                <input type="hidden" name="action" id="formAction" value="add">
                <input type="hidden" name="id" id="examId" value="">

                <div class="custom-modal-body">
                    <div style="margin-bottom: 16px;">
                        <label class="form-label">Exam Title *</label>
                        <input type="text" name="name" id="examName" class="form-control" required placeholder="e.g. Annual Final Examination 2026">
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                        <div>
                            <label class="form-label">Term / Type</label>
                            <input type="text" name="term" id="examTerm" class="form-control" placeholder="e.g. Final Term" value="Final Term">
                        </div>
                        <div>
                            <label class="form-label">Academic Session</label>
                            <input type="text" name="academic_session" id="examSession" class="form-control" placeholder="e.g. 2026" value="2026">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                        <div>
                            <label class="form-label">Start Date *</label>
                            <input type="date" name="start_date" id="examStartDate" class="form-control" required value="<?php echo date('Y-m-d'); ?>">
                        </div>
                        <div>
                            <label class="form-label">End Date *</label>
                            <input type="date" name="end_date" id="examEndDate" class="form-control" required value="<?php echo date('Y-m-d', strtotime('+10 days')); ?>">
                        </div>
                    </div>

                    <div style="margin-bottom: 16px;">
                        <label class="form-label">Exam Status</label>
                        <select name="status" id="examStatus" class="form-control">
                            <option value="active">Active (Ongoing)</option>
                            <option value="upcoming">Upcoming</option>
                            <option value="completed">Completed</option>
                        </select>
                    </div>

                    <div style="margin-bottom: 16px; padding: 12px 14px; border: 1px solid #e2e8f0; border-radius: 10px; background: #f8fafc;">
                        <label style="display:flex; align-items:flex-start; gap:10px; cursor:pointer; margin:0;">
                            <input type="hidden" name="include_in_final" value="0">
                            <input type="checkbox" name="include_in_final" id="examIncludeFinal" value="1" checked style="width:17px; height:17px; margin-top:2px; accent-color:#059669;">
                            <span>
                                <strong style="display:block; font-size:13px; color:#0f172a;">Include in Final Combined Result</strong>
                                <span style="display:block; font-size:11.5px; color:#64748b; margin-top:2px;">মাসিক পরীক্ষার জন্য এটি Uncheck করুন — তাহলে Exam Schedule-এ থাকবে, কিন্তু Final Combined Result-এ যুক্ত হবে না।</span>
                            </span>
                        </label>
                    </div>

                    <div>
                        <label class="form-label">Description / Instructions</label>
                        <textarea name="description" id="examDesc" rows="3" class="form-control" placeholder="Provide guidelines, pass marks notes, or instructions..."></textarea>
                    </div>
                </div>

                <div class="custom-modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeModal()">Cancel</button>
                    <button type="submit" class="btn-submit">
                        <i class="fa-solid fa-check mr-1"></i> Save Exam
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openAddModal() {
            document.getElementById('modalTitle').innerHTML = '<i class="fa-solid fa-file-circle-plus text-amber-500"></i> Add New Exam';
            document.getElementById('formAction').value = 'add';
            document.getElementById('examId').value = '';
            document.getElementById('examName').value = '';
            document.getElementById('examTerm').value = 'Final Term';
            document.getElementById('examSession').value = '2026';
            document.getElementById('examStartDate').value = '<?php echo date('Y-m-d'); ?>';
            document.getElementById('examEndDate').value = '<?php echo date('Y-m-d', strtotime('+10 days')); ?>';
            document.getElementById('examStatus').value = 'active';
            document.getElementById('examIncludeFinal').checked = true;
            document.getElementById('examDesc').value = '';
            document.getElementById('examModalBackdrop').style.display = 'flex';
        }

        function openEditModal(ex) {
            document.getElementById('modalTitle').innerHTML = '<i class="fa-solid fa-pen-to-square text-amber-500"></i> Edit Exam Master';
            document.getElementById('formAction').value = 'edit';
            document.getElementById('examId').value = ex.id;
            document.getElementById('examName').value = ex.name || '';
            document.getElementById('examTerm').value = ex.term || 'Final Term';
            document.getElementById('examSession').value = ex.academic_session || '2026';
            document.getElementById('examStartDate').value = ex.start_date || '';
            document.getElementById('examEndDate').value = ex.end_date || '';
            document.getElementById('examStatus').value = ex.status || 'active';
            document.getElementById('examIncludeFinal').checked = (ex.include_in_final === undefined || ex.include_in_final === null || String(ex.include_in_final) === '1');
            document.getElementById('examDesc').value = ex.description || '';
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

        function filterExamTable() {
            var input = document.getElementById("examSearchInput");
            var filter = input.value.toLowerCase();
            var table = document.getElementById("examTable");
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
<!-- Clone Exam Modal (with Term Presets: First / Second / Final) -->
<div id="cloneExamModal" style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.65); z-index:99999; align-items:center; justify-content:center; padding:20px;">
    <div style="background:#fff; width:100%; max-width:460px; border-radius:14px; overflow:hidden; box-shadow:0 25px 50px -12px rgba(15,23,42,0.25);">
        <div style="padding:16px 20px; border-bottom:1px solid #e2e8f0; display:flex; align-items:center; justify-content:space-between; background:#f8fafc;">
            <h3 style="margin:0; font-size:15.5px; font-weight:800; color:#0f172a;"><i class="fa-solid fa-copy" style="color:#2563eb;"></i> Clone Exam</h3>
            <button type="button" onclick="document.getElementById('cloneExamModal').style.display='none'" style="background:none; border:none; font-size:20px; color:#64748b; cursor:pointer;">&times;</button>
        </div>
        <form method="POST" action="<?php echo site_url('institution/exam_list'); ?>" style="padding:20px;">
            <input type="hidden" name="action" value="clone_exam">
            <input type="hidden" name="source_exam_id" id="cloneExamSrcId" value="">
            <div id="cloneExamSrcLabel" style="font-size:12.5px; font-weight:700; color:#1e40af; background:#eff6ff; padding:8px 12px; border-radius:8px; margin-bottom:12px;"></div>
            <div style="margin-bottom:12px;">
                <label style="display:block; font-size:12px; font-weight:700; margin-bottom:4px;">New Exam Name *</label>
                <input type="text" name="new_name" id="cloneExamNewName" required style="width:100%; padding:9px 12px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;">
            </div>
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px; margin-bottom:12px;">
                <div>
                    <label style="display:block; font-size:12px; font-weight:700; margin-bottom:4px;">Term Preset</label>
                    <select name="new_term" style="width:100%; padding:9px 10px; border:1px solid #cbd5e1; border-radius:8px;">
                        <option value="First Term">First Term</option>
                        <option value="Second Term">Second Term</option>
                        <option value="Final Term">Final Term</option>
                    </select>
                </div>
                <div>
                    <label style="display:block; font-size:12px; font-weight:700; margin-bottom:4px;">Session</label>
                    <input type="text" name="new_session" value="<?php echo date('Y'); ?>" style="width:100%; padding:9px 12px; border:1px solid #cbd5e1; border-radius:8px; box-sizing:border-box;">
                </div>
            </div>
            <label style="display:inline-flex; align-items:center; gap:7px; font-size:12.5px; font-weight:700; color:#334155; margin-bottom:16px; cursor:pointer;">
                <input type="checkbox" name="copy_schedules" value="1" checked style="width:15px; height:15px;">
                Also copy all Exam Schedules
            </label>
            <div style="display:flex; justify-content:flex-end; gap:8px;">
                <button type="button" onclick="document.getElementById('cloneExamModal').style.display='none'" style="padding:8px 16px; border:1px solid #cbd5e1; background:#fff; border-radius:8px; font-weight:600; cursor:pointer;">Cancel</button>
                <button type="submit" style="padding:8px 18px; border:none; background:#f59e0b; color:#fff; border-radius:8px; font-weight:700; cursor:pointer;">Clone Exam</button>
            </div>
        </form>
    </div>
</div>
<script>
function openCloneExamModal(id, name) {
    document.getElementById('cloneExamSrcId').value = id;
    document.getElementById('cloneExamSrcLabel').textContent = 'Cloning from: ' + name;
    document.getElementById('cloneExamNewName').value = name + ' (Copy)';
    document.getElementById('cloneExamModal').style.display = 'flex';
}
</script>
</body>
</html>
