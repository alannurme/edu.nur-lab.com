<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Subject Management', 'institution' => $institution)); ?>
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

        .btn-add-subject {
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
        }

        .btn-add-subject:hover {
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

        /* Quick Form Card */
        .quick-form-card {
            background: var(--card-bg);
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-card);
            padding: 22px 24px;
            margin-bottom: 24px;
        }

        .quick-form-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
        }

        .quick-form-title {
            font-size: 16px;
            font-weight: 800;
            color: var(--brand-dark);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 16px;
            align-items: end;
        }

        .form-group-custom {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .form-label {
            font-size: 12px;
            font-weight: 700;
            color: var(--text-heading);
            margin: 0;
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

        /* Main Content & Table */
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

        .header-filter-tools {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .filter-select {
            height: 38px;
            padding: 6px 12px;
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-md);
            font-size: 13px;
            color: var(--brand-dark);
            outline: none;
            background: #ffffff;
            transition: all 0.2s ease;
        }

        .filter-select:focus {
            border-color: var(--brand-primary);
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

        /* Subjects Table */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        .subjects-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .subjects-table th {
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

        .subjects-table td {
            padding: 15px 20px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 13.5px;
            color: var(--brand-dark);
            vertical-align: middle;
        }

        .subjects-table tr:hover {
            background-color: #fafbfc;
        }

        .subject-badge-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: #eff6ff;
            color: #2563eb;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            margin-right: 12px;
            flex-shrink: 0;
            border: 1px solid #dbeafe;
        }

        .subject-name-flex {
            display: flex;
            align-items: center;
        }

        .subject-title {
            font-weight: 800;
            font-size: 14px;
            color: var(--brand-dark);
        }

        .class-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-weight: 700;
            color: #334155;
            background: #f1f5f9;
            padding: 4px 10px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            font-size: 12.5px;
        }

        .code-tag {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 3px 8px;
            border-radius: 6px;
            color: #475569;
            font-weight: 700;
            font-size: 12.5px;
        }

        .type-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            text-transform: capitalize;
            text-align: center;
        }

        .type-badge.theory { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }
        .type-badge.practical { background: #fef3c7; color: #b45309; border: 1px solid #fde68a; }
        .type-badge.mandatory { background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }
        .type-badge.optional { background: #faf5ff; color: #6d28d9; border: 1px solid #e9d5ff; }

        .mark-badge {
            font-weight: 800;
            font-size: 13.5px;
            color: var(--brand-dark);
        }

        .pass-mark-badge {
            font-weight: 800;
            font-size: 13.5px;
            color: #059669;
        }

        .btn-subject-delete {
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fee2e2;
            padding: 6px 12px;
            border-radius: var(--radius-md);
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: all 0.2s ease;
        }

        .btn-subject-delete:hover {
            background: #fee2e2;
            border-color: #fca5a5;
            color: #b91c1c;
        }

        /* Modal Dialog Styling */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(4px);
            z-index: 1050;
            align-items: center;
            justify-content: center;
            padding: 20px;
            box-sizing: border-box;
        }

        .modal-overlay.active {
            display: flex;
            animation: fadeIn 0.2s ease-out;
        }

        .modal-box {
            background: #ffffff;
            border-radius: var(--radius-lg);
            width: 100%;
            max-width: 580px;
            box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.25);
            overflow: hidden;
            animation: slideUp 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .modal-header-custom {
            padding: 20px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--border-soft);
        }

        .modal-title-custom {
            font-size: 17px;
            font-weight: 800;
            color: var(--brand-dark);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .modal-close-btn {
            background: #f1f5f9;
            border: none;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            color: #64748b;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.15s ease;
        }

        .modal-close-btn:hover {
            background: #e2e8f0;
            color: var(--brand-dark);
        }

        .modal-body-custom {
            padding: 24px;
        }

        .modal-footer-custom {
            padding: 16px 24px;
            background: #f8fafc;
            border-top: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
        }

        .btn-cancel-modal {
            background: #ffffff;
            border: 1px solid var(--border-soft);
            color: var(--text-muted);
            padding: 9px 18px;
            border-radius: var(--radius-md);
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
        }

        .btn-cancel-modal:hover {
            background: #f1f5f9;
            color: var(--brand-dark);
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideUp {
            from { transform: translateY(20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .empty-state {
            padding: 50px 20px;
            text-align: center;
        }

        .empty-icon {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: #eff6ff;
            color: #2563eb;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            margin-bottom: 16px;
        }
    </style>
</head>
<body class="dashboard-body">
    <?php $this->load->view('institution/includes/sidebar'); ?>
    <div class="main-wrapper">
        <?php $this->load->view('institution/includes/header'); ?>
        <main class="content-container">

            <!-- Top Header -->
            <div class="page-header-wrap">
                <div>
                    <h1 class="page-title">
                        <i class="fa-solid fa-book-open" style="color: #f59e0b;"></i>
                        Academic Subject Management
                    </h1>
                    <p class="page-subtitle">Configure syllabus curriculum, course codes, subject categories, and grading mark distributions per grade level.</p>
                </div>
                <div>
                    <button type="button" class="btn-add-subject" onclick="openSubjectModal()">
                        <i class="fa-solid fa-plus-circle"></i> Add New Subject
                    </button>
                </div>
            </div>

            <!-- Flash Notifications -->
            <?php if (!empty($success)): ?>
                <div style="background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; padding: 14px 20px; border-radius: var(--radius-md); margin-bottom: 22px; font-weight: 700; display: flex; align-items: center; gap: 10px; box-shadow: 0 2px 8px rgba(16, 185, 129, 0.1);">
                    <i class="fa-solid fa-circle-check" style="font-size: 18px; color: #10b981;"></i>
                    <span><?php echo html_escape($success); ?></span>
                </div>
            <?php endif; ?>

            <?php if (!empty($error)): ?>
                <div style="background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; padding: 14px 20px; border-radius: var(--radius-md); margin-bottom: 22px; font-weight: 700; display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-triangle-exclamation" style="font-size: 18px; color: #ef4444;"></i>
                    <span><?php echo html_escape($error); ?></span>
                </div>
            <?php endif; ?>

            <!-- Calculated KPI Metrics -->
            <?php
            $total_subjects = !empty($subjects) ? count($subjects) : 0;
            $theory_count = 0;
            $practical_count = 0;
            $assigned_classes = array();
            if (!empty($subjects)) {
                foreach ($subjects as $s) {
                    if ($s->type === 'theory') $theory_count++;
                    elseif ($s->type === 'practical') $practical_count++;
                    if (!empty($s->class_id)) $assigned_classes[$s->class_id] = true;
                }
            }
            $classes_covered = count($assigned_classes);
            ?>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon stat-icon-amber">
                        <i class="fa-solid fa-book-bookmark"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo number_format($total_subjects); ?></div>
                        <div class="stat-label">Total Subjects</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-blue">
                        <i class="fa-solid fa-file-lines"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo number_format($theory_count); ?></div>
                        <div class="stat-label">Theory Subjects</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-purple">
                        <i class="fa-solid fa-flask-vial"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo number_format($practical_count); ?></div>
                        <div class="stat-label">Practical / Lab</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-emerald">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo number_format($classes_covered); ?></div>
                        <div class="stat-label">Classes Covered</div>
                    </div>
                </div>
            </div>

            <!-- Copy Subjects Between Classes Bar -->
            <div style="background:#fffbeb; border:1px dashed #fcd34d; border-radius:12px; padding:12px 16px; margin-bottom:18px; display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                <span style="font-size:12.5px; font-weight:800; color:#b45309;"><i class="fa-solid fa-copy"></i> Copy Subjects:</span>
                <form action="<?php echo site_url('institution/academic_subjects'); ?>" method="POST" style="display:flex; align-items:center; gap:8px; flex-wrap:wrap; margin:0;" onsubmit="return confirm('Copy all subjects from the source class to the target class? Duplicates are skipped automatically.');">
                    <input type="hidden" name="action" value="copy_subjects">
                    <select name="from_class_id" required class="filter-select">
                        <option value="">From Class</option>
                        <?php foreach (($classes ?? []) as $c): ?>
                            <option value="<?php echo intval($c->id); ?>"><?php echo html_escape((string)($c->name ?? '')); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <span style="color:#94a3b8; font-weight:800;">&rarr;</span>
                    <select name="to_class_id" required class="filter-select">
                        <option value="">To Class</option>
                        <?php foreach (($classes ?? []) as $c): ?>
                            <option value="<?php echo intval($c->id); ?>"><?php echo html_escape((string)($c->name ?? '')); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" style="padding:7px 14px; border:none; border-radius:8px; background:#f59e0b; color:#fff; font-size:12.5px; font-weight:700; cursor:pointer;">Copy All Subjects</button>
                </form>
            </div>

            <!-- Subject Overview Table Card -->
            <div class="content-card">
                <div class="content-card-header">
                    <div class="card-title-group">
                        <h3>
                            <i class="fa-solid fa-list-check" style="color: #f59e0b;"></i>
                            Registered Academic Subjects
                        </h3>
                        <p>Complete curriculum breakdown by class, evaluation type, and passing requirements</p>
                    </div>
                    <div class="header-filter-tools">
                        <form action="<?php echo site_url('institution/academic_subjects'); ?>" method="POST" id="saveSubjectOrderForm" style="display:none; align-items:center; gap:8px;">
                            <input type="hidden" name="action" value="save_order">
                            <div id="subjectOrderInputsContainer"></div>
                            <button type="submit" onclick="prepareSubjectOrderSubmit()" style="background:#059669; color:#fff; border:none; padding:8px 14px; border-radius:var(--radius-md); font-size:12.5px; font-weight:700; cursor:pointer; display:inline-flex; align-items:center; gap:6px;">
                                <i class="fa-solid fa-arrow-down-1-9"></i> Save Order
                            </button>
                        </form>
                        <form action="<?php echo site_url('institution/academic_subjects'); ?>" method="POST" id="bulkDeleteSubjectsForm" style="display:none; align-items:center; gap:8px;" onsubmit="return confirm('Delete all selected subjects? This action cannot be undone.');">
                            <input type="hidden" name="action" value="bulk_delete">
                            <div id="bulkSubjectIdsContainer"></div>
                            <span id="bulkSubjectCount" style="font-size:12px; font-weight:700; color:#dc2626;">0 selected</span>
                            <button type="submit" style="background:#dc2626; color:#fff; border:none; padding:8px 14px; border-radius:var(--radius-md); font-size:12.5px; font-weight:700; cursor:pointer; display:inline-flex; align-items:center; gap:6px;">
                                <i class="fa-regular fa-trash-can"></i> Delete Selected
                            </button>
                        </form>
                        <select id="classFilterSelect" class="filter-select" onchange="filterSubjects()">
                            <option value="">All Classes</option>
                            <?php if (!empty($classes)): ?>
                                <?php foreach ($classes as $c): ?>
                                    <option value="<?php echo strtolower(html_escape((string)($c->name ?? ''))); ?>"><?php echo html_escape((string)($c->name ?? '')); ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                        <select id="typeFilterSelect" class="filter-select" onchange="filterSubjects()">
                            <option value="">All Types</option>
                            <option value="theory">Theory</option>
                            <option value="practical">Practical</option>
                            <option value="mandatory">Mandatory</option>
                            <option value="optional">Optional</option>
                        </select>
                        <div class="search-box-wrap">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="text" id="subjectSearchInput" class="search-input" placeholder="Search subject or code..." onkeyup="filterSubjects()">
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="subjects-table" id="subjectsTable">
                        <thead>
                            <tr>
                                <th style="width: 44px; text-align: center;">
                                    <input type="checkbox" id="selectAllSubjects" onchange="toggleSelectAllSubjects(this)" style="width:15px; height:15px; cursor:pointer;">
                                </th>
                                <th style="width: 50px; text-align: center;">#</th>
                                <th>Subject Name</th>
                                <th>Assigned Class</th>
                                <th>Subject Code</th>
                                <th style="text-align: center;">Subject Type</th>
                                <th style="width: 90px; text-align: center;">Order</th>
                                <th style="text-align: right; width: 120px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($subjects)): ?>
                                <?php foreach ($subjects as $idx => $s): ?>
                                    <tr class="subject-row-item" 
                                        data-class="<?php echo strtolower(html_escape((string)($s->class_name ?? ''))); ?>"
                                        data-type="<?php echo strtolower(html_escape((string)($s->type ?? ''))); ?>"
                                        data-name="<?php echo strtolower(html_escape($s->name . ' ' . $s->code)); ?>">
                                        <td style="text-align: center;">
                                            <input type="checkbox" class="subject-row-check" value="<?php echo $s->id; ?>" onchange="updateBulkSubjectBar()" style="width:15px; height:15px; cursor:pointer;">
                                        </td>
                                        <td style="text-align: center; color: #94a3b8; font-weight: 700;">
                                            <?php echo $idx + 1; ?>
                                        </td>
                                        <td>
                                            <div class="subject-name-flex">
                                                <div class="subject-badge-icon">
                                                    <i class="fa-solid fa-book"></i>
                                                </div>
                                                <div class="subject-title">
                                                    <?php echo html_escape((string)($s->name ?? '')); ?>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="class-pill">
                                                <i class="fa-solid fa-graduation-cap" style="color: #64748b; font-size: 11px;"></i>
                                                <?php echo html_escape($s->class_name ?: 'Unassigned'); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if (!empty($s->code)): ?>
                                                <span class="code-tag"><?php echo html_escape((string)($s->code ?? '')); ?></span>
                                            <?php else: ?>
                                                <span style="color: #94a3b8; font-size: 12px; font-style: italic;">None</span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="text-align: center;">
                                            <span class="type-badge <?php echo html_escape((string)($s->type ?? '')); ?>">
                                                <?php echo html_escape((string)($s->type ?? '')); ?>
                                            </span>
                                        </td>
                                        <td style="text-align: center;">
                                            <input type="number" class="subj-order-input" data-id="<?php echo intval($s->id); ?>" value="<?php echo intval($s->sort_order ?? 0); ?>" min="0" style="width:62px; padding:5px 7px; border:1px solid #cbd5e1; border-radius:7px; text-align:center; font-weight:700; font-size:12.5px;" onchange="markSubjectOrderDirty()">
                                        </td>
                                        <td style="text-align: right;">
                                            <div style="display: inline-flex; align-items: center; gap: 8px;">
                                                <button type="button" class="btn-subject-edit" onclick='openEditSubjectModal(<?php echo json_encode($s, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP); ?>)' style="background: #f8fafc; color: #475569; border: 1px solid #cbd5e1; padding: 7px 12px; border-radius: var(--radius-md); font-size: 12.5px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 5px; transition: all 0.2s;">
                                                    <i class="fa-solid fa-pen-to-square" style="color: #f59e0b;"></i> Edit
                                                </button>

                                                <form action="<?php echo site_url('institution/academic_subjects'); ?>" method="POST" style="display:inline;" onsubmit='return confirm(<?php echo htmlspecialchars(json_encode("Are you sure you want to delete subject '" . ($s->name ?? '') . "'?"), ENT_QUOTES, "UTF-8"); ?>);'>
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="id" value="<?php echo $s->id; ?>">
                                                    <button type="submit" class="btn-subject-delete">
                                                        <i class="fa-regular fa-trash-can"></i> Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8">
                                        <div class="empty-state">
                                            <div class="empty-icon">
                                                <i class="fa-solid fa-book-skull"></i>
                                            </div>
                                            <h4 style="font-size: 16px; font-weight: 800; color: #1e293b; margin: 0 0 6px 0;">No Subjects Registered Yet</h4>
                                            <p style="font-size: 13px; color: #64748b; margin: 0 0 16px 0;">Configure your curriculum by adding your first subject above.</p>
                                            <button type="button" class="btn-add-subject" onclick="openSubjectModal()">
                                                <i class="fa-solid fa-plus"></i> Add First Subject
                                            </button>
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

    <!-- Modal: Add New Subject -->
    <div class="modal-overlay" id="modalSubject">
        <div class="modal-box">
            <div class="modal-header-custom">
                <h3 class="modal-title-custom">
                    <i class="fa-solid fa-book-open" style="color: #f59e0b;"></i>
                    Add Academic Subject
                </h3>
                <button type="button" class="modal-close-btn" onclick="closeSubjectModal()">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <form action="<?php echo site_url('institution/academic_subjects'); ?>" method="POST">
                <input type="hidden" name="action" value="add">
                <div class="modal-body-custom">
                    <div style="margin-bottom: 16px;">
                        <label class="form-label" style="display:flex; justify-content:space-between; align-items:center;">
                            <span>Target Class(es) * <span style="font-weight:500; color:#64748b;">(select one or multiple)</span></span>
                            <label style="font-size:11.5px; font-weight:700; color:#b45309; cursor:pointer;"><input type="checkbox" onchange="document.querySelectorAll('.subj-multi-cls').forEach(cb => cb.checked = this.checked)"> Select All</label>
                        </label>
                        <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(130px, 1fr)); gap:7px; padding:10px; border:1px solid #e2e8f0; border-radius:9px; background:#f8fafc; max-height:150px; overflow-y:auto;">
                            <?php if (!empty($classes)): ?>
                                <?php foreach ($classes as $c): ?>
                                    <label style="display:flex; align-items:center; gap:6px; font-size:12.5px; font-weight:600; color:#1e293b; cursor:pointer;">
                                        <input type="checkbox" name="class_ids[]" value="<?php echo intval($c->id); ?>" class="subj-multi-cls" style="width:15px; height:15px;">
                                        <?php echo html_escape((string)($c->name ?? '')); ?>
                                    </label>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div style="margin-bottom: 16px;">
                        <label class="form-label">Subject Name *</label>
                        <input type="text" name="name" class="form-control-custom" required placeholder="e.g. Physics, Bangla, English">
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 14px; margin-bottom: 16px;">
                        <div>
                            <label class="form-label">Subject Code</label>
                            <input type="text" name="code" class="form-control-custom" placeholder="e.g. PHY-201">
                        </div>
                        <div>
                            <label class="form-label">Subject Type</label>
                            <select name="type" class="form-control-custom">
                                <option value="theory">Theory</option>
                                <option value="practical">Practical</option>
                                <option value="mandatory">Mandatory</option>
                                <option value="optional">Optional</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Display Order</label>
                            <input type="number" name="sort_order" class="form-control-custom" value="0" min="0" placeholder="e.g. 1, 2, 3">
                        </div>
                    </div>
                </div>
                <div class="modal-footer-custom">
                    <button type="button" class="btn-cancel-modal" onclick="closeSubjectModal()">Cancel</button>
                    <button type="submit" class="btn-add-subject">
                        <i class="fa-solid fa-check"></i> Create Subject
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal: Edit Subject -->
    <div class="modal-overlay" id="modalEditSubject">
        <div class="modal-box">
            <div class="modal-header-custom">
                <h3 class="modal-title-custom">
                    <i class="fa-solid fa-pen-to-square" style="color: #f59e0b;"></i>
                    Edit Academic Subject
                </h3>
                <button type="button" class="modal-close-btn" onclick="closeEditSubjectModal()">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <form action="<?php echo site_url('institution/academic_subjects'); ?>" method="POST">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" id="edit_subject_id" value="">
                <div class="modal-body-custom">
                    <div style="margin-bottom: 16px;">
                        <label class="form-label">Subject Title *</label>
                        <input type="text" name="name" id="edit_subject_name" class="form-control-custom" required placeholder="e.g. Higher Mathematics">
                    </div>
                    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 14px; margin-bottom: 16px;">
                        <div>
                            <label class="form-label">Assigned Class *</label>
                            <select name="class_id" id="edit_subject_class_id" class="form-control-custom" required>
                                <option value="">-- Choose Class --</option>
                                <?php if (!empty($classes)): ?>
                                    <?php foreach ($classes as $c): ?>
                                        <option value="<?php echo $c->id; ?>"><?php echo html_escape((string)($c->name ?? '')); ?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Subject Code</label>
                            <input type="text" name="code" id="edit_subject_code" class="form-control-custom" placeholder="e.g. 109">
                        </div>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 6px;">
                        <div>
                            <label class="form-label">Type</label>
                            <select name="type" id="edit_subject_type" class="form-control-custom">
                                <option value="theory">Theory</option>
                                <option value="practical">Practical</option>
                                <option value="optional">Optional</option>
                                <option value="mandatory">Mandatory</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Display Order</label>
                            <input type="number" name="sort_order" id="edit_subject_sort_order" class="form-control-custom" value="0" min="0" placeholder="e.g. 1, 2, 3">
                        </div>
                    </div>
                </div>
                <div class="modal-footer-custom">
                    <button type="button" class="btn-cancel-modal" onclick="closeEditSubjectModal()">Cancel</button>
                    <button type="submit" class="btn-add-subject">
                        <i class="fa-solid fa-check"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>

    <?php $this->load->view('institution/includes/footer'); ?>

    <script>
        function openSubjectModal() {
            document.getElementById('modalSubject').classList.add('active');
        }

        function closeSubjectModal() {
            document.getElementById('modalSubject').classList.remove('active');
        }

        function openEditSubjectModal(sub) {
            document.getElementById('edit_subject_id').value = sub.id;
            document.getElementById('edit_subject_name').value = sub.name || '';
            document.getElementById('edit_subject_class_id').value = sub.class_id || '';
            document.getElementById('edit_subject_code').value = sub.code || '';
            document.getElementById('edit_subject_type').value = sub.type || 'theory';
            const ordEl = document.getElementById('edit_subject_sort_order');
            if (ordEl) ordEl.value = (sub.sort_order !== undefined && sub.sort_order !== null) ? sub.sort_order : 0;
            document.getElementById('modalEditSubject').classList.add('active');
        }

        function closeEditSubjectModal() {
            document.getElementById('modalEditSubject').classList.remove('active');
        }

        // Close on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeSubjectModal();
                closeEditSubjectModal();
            }
        });

        // Close modal on clicking backdrop
        window.addEventListener('click', function(e) {
            const ms = document.getElementById('modalSubject');
            const mes = document.getElementById('modalEditSubject');
            if (e.target === ms) closeSubjectModal();
            if (e.target === mes) closeEditSubjectModal();
        });

        // Client-side search and filters
        function filterSubjects() {
            const query = document.getElementById('subjectSearchInput').value.toLowerCase().trim();
            const classVal = document.getElementById('classFilterSelect').value.toLowerCase();
            const typeVal = document.getElementById('typeFilterSelect').value.toLowerCase();
            const rows = document.querySelectorAll('#subjectsTable tbody tr.subject-row-item');

            rows.forEach(row => {
                const rowClass = (row.getAttribute('data-class') || '').toLowerCase();
                const rowType = (row.getAttribute('data-type') || '').toLowerCase();
                const rowText = row.innerText.toLowerCase();

                const matchesSearch = !query || rowText.includes(query);
                const matchesClass = !classVal || rowClass === classVal;
                const matchesType = !typeVal || rowType === typeVal;

                if (matchesSearch && matchesClass && matchesType) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        function toggleSelectAllSubjects(master) {
            document.querySelectorAll('#subjectsTable tbody tr.subject-row-item').forEach(row => {
                if (row.style.display === 'none') return;
                const cb = row.querySelector('.subject-row-check');
                if (cb) cb.checked = master.checked;
            });
            updateBulkSubjectBar();
        }

        function updateBulkSubjectBar() {
            const checks = Array.from(document.querySelectorAll('.subject-row-check:checked'));
            const form = document.getElementById('bulkDeleteSubjectsForm');
            const box = document.getElementById('bulkSubjectIdsContainer');
            const cnt = document.getElementById('bulkSubjectCount');
            const all = document.querySelectorAll('.subject-row-check');
            const master = document.getElementById('selectAllSubjects');
            if (master && all.length > 0) master.checked = (checks.length === all.length);
            box.innerHTML = '';
            checks.forEach(cb => {
                const inp = document.createElement('input');
                inp.type = 'hidden';
                inp.name = 'ids[]';
                inp.value = cb.value;
                box.appendChild(inp);
            });
            cnt.textContent = checks.length + ' selected';
            form.style.display = checks.length > 0 ? 'inline-flex' : 'none';
        }

        function markSubjectOrderDirty() {
            const form = document.getElementById('saveSubjectOrderForm');
            if (form) form.style.display = 'inline-flex';
        }

        function prepareSubjectOrderSubmit() {
            const box = document.getElementById('subjectOrderInputsContainer');
            if (!box) return;
            box.innerHTML = '';
            document.querySelectorAll('.subj-order-input').forEach(inp => {
                const sid = inp.getAttribute('data-id');
                if (!sid) return;
                const h = document.createElement('input');
                h.type = 'hidden';
                h.name = 'sort_orders[' + sid + ']';
                h.value = inp.value || '0';
                box.appendChild(h);
            });
        }
    </script>
</body>
</html>
