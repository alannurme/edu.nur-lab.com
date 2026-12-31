<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Question Bank - Online Exam', 'institution' => $institution)); ?>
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

        /* Question Item Styling */
        .question-card-item {
            max-width: 380px;
        }

        .question-text-title {
            font-weight: 800;
            color: var(--brand-dark);
            font-size: 14px;
            line-height: 1.4;
        }

        .question-explanation {
            font-size: 12px;
            color: var(--text-muted);
            margin-top: 4px;
            line-height: 1.35;
        }

        .group-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-weight: 700;
            color: #475569;
            background: #f1f5f9;
            padding: 3px 10px;
            border-radius: 6px;
            font-size: 12px;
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
            margin-top: 4px;
        }

        /* Options Grid in Table */
        .options-list {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4px 10px;
            font-size: 12px;
            color: var(--text-body);
            min-width: 200px;
        }

        .option-item {
            display: flex;
            align-items: center;
            gap: 4px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .option-tag {
            font-weight: 800;
            color: #64748b;
            font-size: 11px;
            background: #f1f5f9;
            width: 18px;
            height: 18px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 4px;
            flex-shrink: 0;
        }

        .ans-badge {
            background: #ecfdf5;
            color: #047857;
            border: 1px solid #a7f3d0;
            padding: 4px 12px;
            border-radius: 8px;
            font-weight: 800;
            font-size: 12px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .marks-pill {
            background: #fffbeb;
            border: 1px solid #fef3c7;
            color: #b45309;
            padding: 3px 10px;
            border-radius: 6px;
            font-weight: 800;
            font-size: 12.5px;
            display: inline-block;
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
            max-width: 650px;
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
                        <i class="fa-solid fa-database text-amber-500"></i>
                        Question Bank
                    </h1>
                    <p class="page-subtitle">Build, categorize and manage MCQ, true/false, and subjective question repositories for <strong><?php echo htmlspecialchars(!empty($institution->school_name) ? $institution->school_name : ($institution->branch_name ?: 'Branch')); ?></strong></p>
                </div>
                <div class="header-actions">
                    <a href="<?php echo site_url('institution/online_question_group'); ?>" class="btn-action-outline">
                        <i class="fa-solid fa-layer-group text-amber-500"></i> Question Groups
                    </a>
                    <a href="<?php echo site_url('institution/online_exam'); ?>" class="btn-action-outline">
                        <i class="fa-solid fa-desktop text-amber-500"></i> Online Exams
                    </a>
                    <button type="button" class="btn-top-add" onclick="openAddModal()">
                        <i class="fa-solid fa-plus"></i> Add New Question
                    </button>
                </div>
            </div>

            <!-- KPI Metric Summary Cards -->
            <?php 
                $total_questions = count($questions);
                $unique_subjects_cnt = array();
                $unique_classes_cnt = array();
                $total_marks_sum = 0;

                foreach ($questions as $q) {
                    if (!empty($q->subject_id)) $unique_subjects_cnt[$q->subject_id] = true;
                    if (!empty($q->class_id)) $unique_classes_cnt[$q->class_id] = true;
                    $total_marks_sum += floatval($q->mark);
                }
            ?>
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon stat-icon-amber">
                        <i class="fa-solid fa-circle-question"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo $total_questions; ?></div>
                        <div class="stat-label">Total Questions</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-blue">
                        <i class="fa-solid fa-book-bookmark"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo count($unique_subjects_cnt); ?></div>
                        <div class="stat-label">Subjects Covered</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-emerald">
                        <i class="fa-solid fa-layer-group"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo count($groups); ?></div>
                        <div class="stat-label">Question Groups</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-purple">
                        <i class="fa-solid fa-star"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo number_format($total_marks_sum, 1); ?></div>
                        <div class="stat-label">Total Pool Marks</div>
                    </div>
                </div>
            </div>

            <!-- Filter Controls Panel -->
            <div class="filter-panel">
                <form method="GET" action="<?php echo site_url('institution/online_question_bank'); ?>">
                    <div class="filter-grid">
                        <div>
                            <label class="form-label"><i class="fa-solid fa-layer-group text-amber-500 mr-1"></i> Question Group</label>
                            <select name="group_id" class="form-control">
                                <option value="">All Groups (Show All)</option>
                                <?php foreach ($groups as $g): ?>
                                    <option value="<?php echo $g->id; ?>" <?php echo ($group_id == $g->id) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars((string)($g->title ?? '')); ?>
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
                                    <option value="<?php echo $s->id; ?>" <?php echo ($subject_id == $s->id) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars((string)($s->name ?? '')); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div style="display: flex; gap: 8px;">
                            <button type="submit" class="btn-filter">
                                <i class="fa-solid fa-filter"></i> Filter
                            </button>
                            <?php if (!empty($group_id) || !empty($class_id) || !empty($subject_id)): ?>
                                <a href="<?php echo site_url('institution/online_question_bank'); ?>" class="btn-reset" title="Reset Filters">
                                    <i class="fa-solid fa-rotate-left"></i> Reset
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Questions Library Table Card -->
            <div class="card-main">
                <div class="card-header-bar">
                    <h2 class="card-header-title">
                        <i class="fa-solid fa-list-ol text-amber-500"></i>
                        Questions Repository
                        <span style="font-size: 12px; font-weight: 700; color: #64748b; background: #f1f5f9; padding: 2px 8px; border-radius: 12px;">
                            <?php echo count($questions); ?> Items
                        </span>
                    </h2>
                    <div class="search-box-wrap">
                        <i class="fa-solid fa-search"></i>
                        <input type="text" id="questionSearchInput" class="search-box-input" placeholder="Search question statement, options..." onkeyup="filterQuestionTable()">
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="custom-table" id="questionTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Question Statement & Hints</th>
                                <th>Group & Subject</th>
                                <th>Options Pool</th>
                                <th>Correct Answer</th>
                                <th>Weight (Marks)</th>
                                <th style="text-align: right;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($questions)): ?>
                                <tr>
                                    <td colspan="7">
                                        <div class="empty-state">
                                            <i class="fa-solid fa-circle-question"></i>
                                            <h4>No Questions Found</h4>
                                            <p>No questions matched your filter. Click <strong>+ Add New Question</strong> to build the repository.</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($questions as $idx => $q): ?>
                                    <tr>
                                        <td style="font-weight: 700; color: #94a3b8; width: 40px;"><?php echo $idx + 1; ?></td>
                                        <td>
                                            <div class="question-card-item">
                                                <div class="question-text-title"><?php echo htmlspecialchars((string)($q->question_text ?? '')); ?></div>
                                                <?php if (!empty($q->explanation)): ?>
                                                    <div class="question-explanation">
                                                        <i class="fa-regular fa-lightbulb text-amber-500 mr-1"></i><?php echo htmlspecialchars((string)($q->explanation ?? '')); ?>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <span class="group-pill">
                                                    <i class="fa-solid fa-folder text-amber-500"></i>
                                                    <?php echo htmlspecialchars(!empty($q->group_title) ? $q->group_title : 'General Pool'); ?>
                                                </span>
                                            </div>
                                            <div>
                                                <span class="subject-pill">
                                                    <i class="fa-solid fa-book-open"></i>
                                                    <?php echo htmlspecialchars($q->subject_name ?? 'Subject'); ?>
                                                    <?php if (!empty($q->class_name)): ?>
                                                        &bull; <?php echo htmlspecialchars((string)($q->class_name ?? '')); ?>
                                                    <?php endif; ?>
                                                </span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="options-list">
                                                <div class="option-item" title="A: <?php echo htmlspecialchars($q->option_a ?? ''); ?>">
                                                    <span class="option-tag">A</span> <?php echo htmlspecialchars(!empty($q->option_a) ? $q->option_a : '-'); ?>
                                                </div>
                                                <div class="option-item" title="B: <?php echo htmlspecialchars($q->option_b ?? ''); ?>">
                                                    <span class="option-tag">B</span> <?php echo htmlspecialchars(!empty($q->option_b) ? $q->option_b : '-'); ?>
                                                </div>
                                                <div class="option-item" title="C: <?php echo htmlspecialchars($q->option_c ?? ''); ?>">
                                                    <span class="option-tag">C</span> <?php echo htmlspecialchars(!empty($q->option_c) ? $q->option_c : '-'); ?>
                                                </div>
                                                <div class="option-item" title="D: <?php echo htmlspecialchars($q->option_d ?? ''); ?>">
                                                    <span class="option-tag">D</span> <?php echo htmlspecialchars(!empty($q->option_d) ? $q->option_d : '-'); ?>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="ans-badge">
                                                <i class="fa-solid fa-check"></i>
                                                Ans: <?php echo htmlspecialchars((string)($q->correct_answer ?? '')); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="marks-pill"><?php echo number_format(floatval($q->mark ?? 0), 1); ?> pts</span>
                                        </td>
                                        <td style="text-align: right;">
                                            <div class="action-btn-group">
                                                <button type="button" class="action-btn edit-btn" title="Edit Question" onclick='openEditModal(<?php echo json_encode($q, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP); ?>)'>
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </button>
                                                <form method="POST" action="<?php echo site_url('institution/online_question_bank'); ?>" style="display: inline-block; margin: 0;" onsubmit="return confirm('Are you sure you want to delete this question?');">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="id" value="<?php echo $q->id; ?>">
                                                    <button type="submit" class="action-btn delete-btn" title="Delete Question">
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
    <div id="questionModalBackdrop" class="custom-modal-backdrop">
        <div class="custom-modal">
            <div class="custom-modal-header">
                <h3 class="custom-modal-title" id="modalTitle">
                    <i class="fa-solid fa-circle-question text-amber-500"></i> Add New Question
                </h3>
                <button type="button" class="custom-modal-close" onclick="closeModal()">&times;</button>
            </div>
            <form method="POST" action="<?php echo site_url('institution/online_question_bank'); ?>">
                <input type="hidden" name="action" id="formAction" value="add">
                <input type="hidden" name="id" id="questionId" value="">

                <div class="custom-modal-body">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                        <div>
                            <label class="form-label">Question Group</label>
                            <select name="group_id" id="qGroupId" class="form-control">
                                <option value="">None / General Pool</option>
                                <?php foreach ($groups as $g): ?>
                                    <option value="<?php echo $g->id; ?>"><?php echo htmlspecialchars((string)($g->title ?? '')); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Question Type</label>
                            <select name="question_type" id="qType" class="form-control">
                                <option value="multiple_choice">Multiple Choice (MCQ)</option>
                                <option value="true_false">True / False</option>
                                <option value="short_answer">Short Answer</option>
                            </select>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                        <div>
                            <label class="form-label">Class *</label>
                            <select name="class_id" id="qClassId" class="form-control" required>
                                <?php foreach ($classes as $c): ?>
                                    <option value="<?php echo $c->id; ?>"><?php echo htmlspecialchars((string)($c->name ?? '')); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Subject *</label>
                            <select name="subject_id" id="qSubjectId" class="form-control" required>
                                <?php foreach ($subjects as $s): ?>
                                    <option value="<?php echo $s->id; ?>"><?php echo htmlspecialchars((string)($s->name ?? '')); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div style="margin-bottom: 16px;">
                        <label class="form-label">Question Statement *</label>
                        <textarea name="question_text" id="qText" rows="3" class="form-control" required placeholder="Type the question text here..."></textarea>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                        <div>
                            <label class="form-label">Option A</label>
                            <input type="text" name="option_a" id="qOptA" class="form-control" placeholder="Option A text">
                        </div>
                        <div>
                            <label class="form-label">Option B</label>
                            <input type="text" name="option_b" id="qOptB" class="form-control" placeholder="Option B text">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                        <div>
                            <label class="form-label">Option C</label>
                            <input type="text" name="option_c" id="qOptC" class="form-control" placeholder="Option C text">
                        </div>
                        <div>
                            <label class="form-label">Option D</label>
                            <input type="text" name="option_d" id="qOptD" class="form-control" placeholder="Option D text">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                        <div>
                            <label class="form-label">Correct Answer *</label>
                            <select name="correct_answer" id="qCorrect" class="form-control" required>
                                <option value="A">Option A</option>
                                <option value="B">Option B</option>
                                <option value="C">Option C</option>
                                <option value="D">Option D</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Marks Value</label>
                            <input type="number" step="0.5" name="mark" id="qMark" class="form-control" value="2.00" required>
                        </div>
                    </div>

                    <div>
                        <label class="form-label">Explanation / Reference Hints</label>
                        <input type="text" name="explanation" id="qExp" class="form-control" placeholder="Detailed explanation or answer clue...">
                    </div>
                </div>

                <div class="custom-modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeModal()">Cancel</button>
                    <button type="submit" class="btn-submit">
                        <i class="fa-solid fa-check mr-1"></i> Save Question
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openAddModal() {
            document.getElementById('modalTitle').innerHTML = '<i class="fa-solid fa-circle-question text-amber-500"></i> Add New Question';
            document.getElementById('formAction').value = 'add';
            document.getElementById('questionId').value = '';
            document.getElementById('qText').value = '';
            document.getElementById('qOptA').value = '';
            document.getElementById('qOptB').value = '';
            document.getElementById('qOptC').value = '';
            document.getElementById('qOptD').value = '';
            document.getElementById('qCorrect').value = 'A';
            document.getElementById('qMark').value = '2.00';
            document.getElementById('qExp').value = '';
            document.getElementById('questionModalBackdrop').style.display = 'flex';
        }

        function openEditModal(q) {
            document.getElementById('modalTitle').innerHTML = '<i class="fa-solid fa-pen-to-square text-amber-500"></i> Edit Question';
            document.getElementById('formAction').value = 'edit';
            document.getElementById('questionId').value = q.id;
            if (q.group_id) document.getElementById('qGroupId').value = q.group_id;
            if (q.class_id) document.getElementById('qClassId').value = q.class_id;
            if (q.subject_id) document.getElementById('qSubjectId').value = q.subject_id;
            document.getElementById('qType').value = q.question_type || 'multiple_choice';
            document.getElementById('qText').value = q.question_text || '';
            document.getElementById('qOptA').value = q.option_a || '';
            document.getElementById('qOptB').value = q.option_b || '';
            document.getElementById('qOptC').value = q.option_c || '';
            document.getElementById('qOptD').value = q.option_d || '';
            document.getElementById('qCorrect').value = q.correct_answer || 'A';
            document.getElementById('qMark').value = q.mark || '2.00';
            document.getElementById('qExp').value = q.explanation || '';
            document.getElementById('questionModalBackdrop').style.display = 'flex';
        }

        function closeModal() {
            document.getElementById('questionModalBackdrop').style.display = 'none';
        }

        window.onclick = function(e) {
            const modal = document.getElementById('questionModalBackdrop');
            if (e.target === modal) {
                closeModal();
            }
        };

        function filterQuestionTable() {
            var input = document.getElementById("questionSearchInput");
            var filter = input.value.toLowerCase();
            var table = document.getElementById("questionTable");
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
