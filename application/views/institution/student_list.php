<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Student List', 'institution' => $institution)); ?>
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
            --radius-lg: 14px;
            --shadow-card: 0 4px 20px -2px rgba(15, 23, 42, 0.05);
            --shadow-hover: 0 10px 25px -3px rgba(15, 23, 42, 0.08);
        }

        body.dashboard-body {
            background-color: var(--bg-page);
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }

        /* Top Page Header */
        .student-page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 24px;
        }

        .student-page-title {
            font-size: 22px;
            font-weight: 800;
            color: var(--brand-dark);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .student-page-subtitle {
            font-size: 13.5px;
            color: var(--text-muted);
            margin-top: 4px;
        }

        /* KPI / Metric Stats */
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
        .stat-icon-pink { background: #fdf2f8; color: #db2777; }
        .stat-icon-emerald { background: #ecfdf5; color: #059669; }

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

        /* Filter Panel */
        .filter-panel-card {
            background: var(--card-bg);
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-soft);
            padding: 16px 20px;
            box-shadow: var(--shadow-card);
            margin-bottom: 24px;
        }

        .filter-grid {
            display: flex;
            align-items: flex-end;
            gap: 14px;
            flex-wrap: nowrap;
        }

        .filter-col-class {
            flex: 0 0 200px;
        }

        .filter-col-section {
            flex: 0 0 180px;
        }

        .filter-col-keyword {
            flex: 1 1 auto;
            min-width: 200px;
        }

        .filter-col-actions {
            flex: 0 0 auto;
            display: flex;
            gap: 8px;
        }

        @media (max-width: 991px) {
            .filter-grid {
                flex-wrap: wrap;
            }
            .filter-col-class, .filter-col-section {
                flex: 1 1 45%;
            }
            .filter-col-keyword {
                flex: 1 1 100%;
            }
            .filter-col-actions {
                flex: 1 1 100%;
                justify-content: flex-end;
            }
        }

        .field-label {
            display: block;
            font-size: 11px;
            font-weight: 800;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 6px;
        }

        .form-control-custom {
            width: 100%;
            padding: 10px 14px;
            border: 1.5px solid var(--border-soft);
            border-radius: var(--radius-md);
            font-size: 13.5px;
            color: var(--brand-dark);
            background: #ffffff;
            outline: none;
            box-sizing: border-box;
            transition: all 0.2s ease;
        }

        .form-control-custom:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3.5px rgba(245, 158, 11, 0.15);
        }

        .btn-filter-submit {
            background: #0f172a;
            color: #ffffff;
            border: none;
            padding: 11px 22px;
            border-radius: var(--radius-md);
            font-weight: 800;
            font-size: 13.5px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.2s ease;
            white-space: nowrap;
        }

        .btn-filter-submit:hover {
            background: #1e293b;
            transform: translateY(-1px);
        }

        .btn-reset {
            background: #f1f5f9;
            color: #475569;
            border: 1px solid #cbd5e1;
            padding: 11px 16px;
            border-radius: var(--radius-md);
            font-weight: 700;
            font-size: 13px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }

        .btn-reset:hover {
            background: #e2e8f0;
            color: #0f172a;
        }

        /* Action Buttons */
        .btn-top-add {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #ffffff;
            border: none;
            padding: 10px 20px;
            border-radius: var(--radius-md);
            font-weight: 800;
            font-size: 13.5px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.25);
            text-decoration: none;
            transition: all 0.2s;
        }

        .btn-top-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(245, 158, 11, 0.35);
        }

        .btn-outline-action {
            background: #ffffff;
            border: 1.5px solid var(--border-soft);
            color: #334155;
            padding: 9.5px 16px;
            border-radius: var(--radius-md);
            font-weight: 700;
            font-size: 13px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
            cursor: pointer;
        }

        .btn-outline-action:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
            color: #0f172a;
        }

        /* Students Table Card */
        .students-card {
            background: var(--card-bg);
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-soft);
            box-shadow: var(--shadow-card);
            overflow: hidden;
            margin-bottom: 40px;
        }

        .students-card-header {
            padding: 18px 24px;
            background: #ffffff;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        .custom-student-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13.5px;
        }

        .custom-student-table th {
            background: #f8fafc;
            color: #475569;
            font-size: 11.5px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 14px 18px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
            white-space: nowrap;
        }

        .custom-student-table td {
            padding: 14px 18px;
            border-bottom: 1px solid #f1f5f9;
            color: var(--text-body);
            vertical-align: middle;
            white-space: nowrap;
        }

        .custom-student-table tr:hover td {
            background: #fbfcfe;
        }

        .student-avatar {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: linear-gradient(135deg, #e2e8f0, #cbd5e1);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            color: #1e293b;
            font-size: 15px;
            overflow: hidden;
            flex-shrink: 0;
            border: 1px solid #cbd5e1;
        }

        .student-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .badge-reg {
            font-family: monospace;
            font-size: 11.5px;
            font-weight: 800;
            background: #fffbeb;
            color: #b45309;
            padding: 3px 8px;
            border-radius: 6px;
            border: 1px solid #fde68a;
            display: inline-block;
        }

        .badge-roll {
            font-family: monospace;
            font-weight: 800;
            background: #eff6ff;
            color: #1d4ed8;
            padding: 3px 8px;
            border-radius: 8px;
            border: 1px solid #bfdbfe;
            display: inline-block;
        }

        .badge-gender {
            font-size: 11px;
            font-weight: 800;
            padding: 2px 7px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .gender-male { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }
        .gender-female { background: #fdf2f8; color: #be185d; border: 1px solid #fbcfe8; }

        .badge-status {
            font-size: 11px;
            font-weight: 800;
            padding: 3px 8px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .badge-active { background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; }
        .badge-deactivated { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; }

        .btn-action-view {
            background: #eff6ff;
            color: #2563eb;
            border: 1px solid #bfdbfe;
            padding: 5.5px 11px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-action-view:hover {
            background: #2563eb;
            color: #ffffff;
            transform: translateY(-1px);
        }

        .btn-action-edit {
            background: #fffbeb;
            color: #b45309;
            border: 1px solid #fde68a;
            padding: 5.5px 11px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: all 0.2s;
        }

        .btn-action-edit:hover {
            background: #f59e0b;
            color: #ffffff;
            border-color: #f59e0b;
            transform: translateY(-1px);
        }

        .btn-action-cred {
            background: #f5f3ff;
            color: #7c3aed;
            border: 1px solid #ddd6fe;
            padding: 5.5px 11px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-action-cred:hover {
            background: #7c3aed;
            color: #ffffff;
            border-color: #7c3aed;
            transform: translateY(-1px);
        }

        .btn-action-delete {
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
            padding: 5.5px 11px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-action-delete:hover {
            background: #dc2626;
            color: #ffffff;
            border-color: #dc2626;
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(220, 38, 38, 0.25);
        }

        /* Action Dropdown */
        .action-dropdown-wrap { position: relative; display: inline-block; }
        .btn-action-trigger {
            background: #0f172a; color: #ffffff; border: none;
            padding: 7px 13px; border-radius: 8px; font-size: 12.5px; font-weight: 700;
            cursor: pointer; display: inline-flex; align-items: center; gap: 6px;
            transition: all 0.2s ease; white-space: nowrap;
        }
        .btn-action-trigger:hover { background: #1e293b; }
        .action-dropdown-menu {
            display: none; position: fixed; min-width: 165px;
            background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.16);
            padding: 6px; z-index: 9999; text-align: left;
        }
        .action-dropdown-menu.open { display: block; }
        .action-dropdown-item {
            width: 100%; display: flex; align-items: center; gap: 9px;
            padding: 8px 11px; border: none; background: transparent; border-radius: 7px;
            font-size: 12.5px; font-weight: 600; color: #334155; text-decoration: none;
            cursor: pointer; text-align: left; transition: background 0.15s;
        }
        .action-dropdown-item:hover { background: #f1f5f9; color: #0f172a; }
        .action-dropdown-item.is-danger { color: #dc2626; }
        .action-dropdown-item.is-danger:hover { background: #fef2f2; color: #991b1b; }
        .action-dropdown-item i { width: 15px; text-align: center; }

        /* View Student Modal */
        .modal {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.65);
            backdrop-filter: blur(4px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            padding: 16px;
            opacity: 0;
            visibility: hidden;
            transition: all 0.25s ease;
        }

        .modal.active {
            opacity: 1;
            visibility: visible;
        }

        .modal-content {
            background: #ffffff;
            border-radius: 18px;
            width: 100%;
            max-width: 600px;
            box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.25);
            transform: scale(0.95);
            transition: all 0.25s ease;
            overflow: hidden;
            max-height: 90vh;
            display: flex;
            flex-direction: column;
        }

        .modal.active .modal-content {
            transform: scale(1);
        }

        .modal-header {
            padding: 18px 24px;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #fcfdfe;
        }

        .modal-body {
            padding: 24px;
            overflow-y: auto;
        }

        .modal-footer {
            padding: 14px 24px;
            border-top: 1px solid #f1f5f9;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            background: #f8fafc;
        }

        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #94a3b8;
        }

        .empty-state i {
            font-size: 54px;
            color: #cbd5e1;
            margin-bottom: 14px;
        }

        /* Premium Modern Toast Notification */
        .toast-notify {
            position: fixed;
            top: 28px;
            right: 28px;
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);
            color: #ffffff;
            padding: 14px 20px;
            border-radius: 12px;
            font-size: 13.5px;
            font-weight: 600;
            box-shadow: 0 16px 36px -8px rgba(15, 23, 42, 0.4), 0 0 0 1px rgba(255, 255, 255, 0.1);
            z-index: 999999;
            display: none;
            align-items: center;
            gap: 12px;
            backdrop-filter: blur(10px);
            transform: translateY(-15px);
            opacity: 0;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .toast-notify.show {
            display: flex;
            transform: translateY(0);
            opacity: 1;
        }
        .toast-notify-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: rgba(16, 185, 129, 0.2);
            color: #10b981;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            flex-shrink: 0;
        }
        .toast-notify-content {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }
        .toast-notify-title {
            font-size: 13px;
            font-weight: 800;
            color: #f8fafc;
        }
        .toast-notify-body {
            font-size: 12px;
            color: #cbd5e1;
            font-family: monospace;
            background: rgba(255, 255, 255, 0.08);
            padding: 2px 6px;
            border-radius: 4px;
            display: inline-block;
            margin-top: 2px;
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
        <main class="main-content">
            <div class="content-container">

                <!-- Page Header -->
                <div class="student-page-header">
                    <div>
                        <div class="student-page-title">
                            <span style="width: 42px; height: 42px; border-radius: 12px; background: linear-gradient(135deg, #f59e0b, #d97706); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 19px; box-shadow: 0 4px 12px rgba(245, 158, 11, 0.25);">
                                <i class="fa-solid fa-user-graduate"></i>
                            </span>
                            <span>Student Directory</span>
                        </div>
                        <div class="student-page-subtitle">
                            All enrolled students database and profile records for <strong><?php echo htmlspecialchars(!empty($institution->school_name) ? $institution->school_name : ($institution->branch_name ?: 'Branch')); ?></strong>
                        </div>
                    </div>
                    <div style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
                        <button type="button" onclick="var b=document.querySelector('.uni-export-csv'); if(b) b.click(); else window.print();" class="btn-outline-action" style="border-color:#059669; color:#059669;" title="Export filtered students as CSV">
                            <i class="fa-solid fa-file-csv"></i> Export CSV
                        </button>
                        <button type="button" onclick="var b=document.querySelector('.uni-export-xls'); if(b) b.click(); else window.print();" class="btn-outline-action" style="border-color:#15803d; color:#15803d;" title="Export filtered students as Excel">
                            <i class="fa-solid fa-file-excel"></i> Excel
                        </button>
                        <button onclick="window.print()" class="btn-outline-action" title="Print student roster">
                            <i class="fa-solid fa-print"></i> Print Roster
                        </button>
                    </div>
                </div>

                <!-- Teacher Scope Banner (When Logged in as Teacher) -->
                <?php if (!empty($teacher_scope)): ?>
                    <div style="background: linear-gradient(135deg, #eff6ff 0%, #f0fdf4 100%); border: 1px solid #bfdbfe; border-radius: 12px; padding: 12px 18px; margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <span style="width: 32px; height: 32px; border-radius: 8px; background: #3b82f6; color: #fff; display: flex; align-items: center; justify-content: center; font-size: 14px;">
                                <i class="fa-solid fa-chalkboard-user"></i>
                            </span>
                            <div>
                                <span style="font-weight: 800; font-size: 13.5px; color: #1e3a8a;">Teacher Class Scope Active:</span>
                                <span style="font-size: 13px; color: #1e40af; margin-left: 4px;">
                                    <?php if (empty($teacher_scope['class_ids'])): ?>
                                        No classes or sections are currently assigned to you. Contact your institution administrator for class assignment.
                                    <?php else: ?>
                                        Displaying students exclusively from your assigned class(es) and section(s).
                                    <?php endif; ?>
                                </span>
                            </div>
                        </div>
                        <span style="font-size: 11.5px; font-weight: 700; background: #dbeafe; color: #1d4ed8; padding: 4px 10px; border-radius: 20px;">
                            <i class="fa-solid fa-shield-halved"></i> Teacher Assigned Scope
                        </span>
                    </div>
                <?php endif; ?>

                <!-- KPI / Stats Summary Row -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon stat-icon-amber">
                            <i class="fa-solid fa-users"></i>
                        </div>
                        <div>
                            <div class="stat-value"><?php echo intval($total_branch_students ?? count($students)); ?></div>
                            <div class="stat-label">Total Enrolled</div>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon stat-icon-blue">
                            <i class="fa-solid fa-mars"></i>
                        </div>
                        <div>
                            <div class="stat-value"><?php echo intval($male_count ?? 0); ?></div>
                            <div class="stat-label">Male Students</div>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon stat-icon-pink">
                            <i class="fa-solid fa-venus"></i>
                        </div>
                        <div>
                            <div class="stat-value"><?php echo intval($female_count ?? 0); ?></div>
                            <div class="stat-label">Female Students</div>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon stat-icon-emerald">
                            <i class="fa-solid fa-circle-check"></i>
                        </div>
                        <div>
                            <div class="stat-value"><?php echo intval($active_count ?? 0); ?></div>
                            <div class="stat-label">Active Portals</div>
                        </div>
                    </div>
                </div>

                <!-- Filter Bar -->
                <div class="filter-panel-card">
                    <form method="GET" action="<?php echo site_url('institution/student_list'); ?>">
                        <div class="filter-grid">
                            <div class="filter-col-class">
                                <label class="field-label">Target Class</label>
                                <select name="class_id" class="form-control-custom">
                                    <option value="">All Classes</option>
                                    <?php foreach ($classes as $c): ?>
                                        <option value="<?php echo $c->id; ?>" <?php echo ($class_id == $c->id) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars((string)($c->name ?? '')); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="filter-col-section">
                                <label class="field-label">Section</label>
                                <select name="section_id" class="form-control-custom">
                                    <option value="">All Sections</option>
                                    <?php foreach ($sections as $s): ?>
                                        <option value="<?php echo $s->id; ?>" data-class="<?php echo intval($s->class_id ?? 0); ?>" <?php echo ($section_id == $s->id) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars((string)($s->name ?? '')); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="filter-col-keyword">
                                <label class="field-label">Search Keyword</label>
                                <input type="text" name="q" value="<?php echo htmlspecialchars($keyword ?? ''); ?>" placeholder="Name, Roll, Register No, Phone..." class="form-control-custom">
                            </div>

                            <div class="filter-col-actions">
                                <button type="submit" class="btn-filter-submit">
                                    <i class="fa-solid fa-magnifying-glass"></i> Filter
                                </button>
                                <select name="missing" onchange="this.form.submit()" style="padding:8px 10px; border:1px solid #cbd5e1; border-radius:8px; font-size:12.5px; font-weight:600; background:#fff;">
                                    <option value="">All Data</option>
                                    <option value="dob" <?php echo ($this->input->get('missing') === 'dob') ? 'selected' : ''; ?>>Missing DOB</option>
                                    <option value="phone" <?php echo ($this->input->get('missing') === 'phone') ? 'selected' : ''; ?>>Missing Phone</option>
                                    <option value="photo" <?php echo ($this->input->get('missing') === 'photo') ? 'selected' : ''; ?>>Missing Photo</option>
                                </select>
                                <?php if (!empty($class_id) || !empty($section_id) || !empty($keyword) || !empty($this->input->get('missing'))): ?>
                                    <a href="<?php echo site_url('institution/student_list'); ?>" class="btn-reset" title="Clear Filters">
                                        <i class="fa-solid fa-rotate-left"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Students Table Card -->
                <div class="students-card">
                    <div class="students-card-header">
                        <div style="font-weight: 800; font-size: 15px; color: #0f172a; display: flex; align-items: center; gap: 10px;">
                            <span>Students Record</span>
                            <span style="font-size: 12px; background: #f1f5f9; color: #475569; padding: 2px 10px; border-radius: 12px; font-weight: 800;">
                                <?php echo count($students); ?> found
                            </span>
                        </div>
                        <div style="display:flex; align-items:center; gap:12px; flex-wrap:wrap;">
                            <div id="bulkDeleteBar" style="display:none; align-items:center; gap:8px; flex-wrap:wrap; background:#fef2f2; border:1px solid #fecaca; padding:6px 12px; border-radius:10px;">
                                <span style="font-size:12.5px; font-weight:700; color:#991b1b;"><span id="selectedStudentsCount">0</span> selected</span>
                                <form id="bulkEditForm" action="<?php echo site_url('institution/student_list'); ?>" method="POST" style="margin:0; display:inline-flex; gap:5px; align-items:center;" onsubmit="return fillSelectedStudentsInputs('bulkEditInputs');">
                                    <input type="hidden" name="action" value="bulk_edit">
                                    <div id="bulkEditInputs"></div>
                                    <select name="bulk_section_id" style="padding:4px 6px; font-size:11.5px; border:1px solid #cbd5e1; border-radius:6px;">
                                        <option value="">Section…</option>
                                        <?php foreach (($sections ?? []) as $sc): ?><option value="<?php echo $sc->id; ?>" data-class="<?php echo intval($sc->class_id ?? 0); ?>"><?php echo html_escape($sc->name); ?></option><?php endforeach; ?>
                                    </select>
                                    <select name="bulk_status" style="padding:4px 6px; font-size:11.5px; border:1px solid #cbd5e1; border-radius:6px;">
                                        <option value="">Status…</option>
                                        <option value="enrolled">Enrolled</option>
                                        <option value="active">Active</option>
                                        <option value="inactive">Inactive</option>
                                        <option value="alumni">Alumni</option>
                                    </select>
                                    <button type="submit" style="background:#2563eb; color:#fff; border:none; padding:5px 10px; border-radius:6px; font-size:11.5px; font-weight:700; cursor:pointer;">Bulk Edit</button>
                                </form>
                                <form id="bulkSmsForm" action="<?php echo site_url('institution/student_list'); ?>" method="POST" style="margin:0; display:inline-flex; gap:4px; align-items:center;" onsubmit="const m=prompt('Enter SMS message for selected students (unique guardian phones):'); if(!m||!m.trim()) return false; this.sms_message.value=m.trim(); return fillSelectedStudentsInputs('bulkSmsInputs');">
                                    <input type="hidden" name="action" value="bulk_sms">
                                    <input type="hidden" name="sms_message" value="">
                                    <div id="bulkSmsInputs"></div>
                                    <button type="submit" style="background:#059669; color:#fff; border:none; padding:5px 10px; border-radius:6px; font-size:11.5px; font-weight:700; cursor:pointer;"><i class="fa-solid fa-comment-sms"></i> SMS</button>
                                </form>
                                <form id="bulkDeleteForm" action="<?php echo site_url('institution/student_bulk_delete'); ?>" method="POST" style="margin:0;" onsubmit="return confirmBulkDeleteStudents();">
                                    <div id="bulkDeleteInputs"></div>
                                    <button type="submit" style="background:#dc2626; color:#fff; border:none; padding:6px 12px; border-radius:7px; font-size:12px; font-weight:700; cursor:pointer; display:inline-flex; align-items:center; gap:6px;">
                                        <i class="fa-solid fa-trash"></i> Delete Selected
                                    </button>
                                </form>
                            </div>
                            <div style="font-size: 12.5px; color: #64748b;">
                                Showing results for selected filters
                            </div>
                        </div>
                    </div>

                    <?php if (empty($students)): ?>
                        <div class="empty-state">
                            <i class="fa-solid fa-user-slash"></i>
                            <h3 style="font-size: 16px; font-weight: 800; color: #334155;">No Students Found</h3>
                            <p style="font-size: 13px; color: #64748b; margin-top: 4px;">No student records match your filter criteria.</p>
                            <a href="<?php echo site_url('institution/student_list'); ?>" class="btn-reset" style="margin-top: 14px; display: inline-flex;">
                                Reset All Filters
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="custom-student-table">
                                <thead>
                                    <tr>
                                        <th style="width: 38px; text-align: center;">
                                            <input type="checkbox" id="selectAllStudents" title="Select all" style="width:16px; height:16px; accent-color:#dc2626; cursor:pointer;">
                                        </th>
                                        <th>Student</th>
                                        <th>Register No</th>
                                        <th>Class & Section</th>
                                        <th>Roll No</th>
                                        <th>Gender / DOB</th>
                                        <th>Guardian & Contact</th>
                                        <th>Category</th>
                                        <th>Portal Status</th>
                                        <th style="text-align: right;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($students as $stu): ?>
                                        <tr>
                                            <td style="text-align: center;">
                                                <input type="checkbox" class="student-select-cb" value="<?php echo intval($stu->id); ?>" style="width:16px; height:16px; accent-color:#dc2626; cursor:pointer;">
                                            </td>
                                            <td>
                                                <div style="display: flex; align-items: center; gap: 12px;">
                                                    <div class="student-avatar">
                                                        <?php if (!empty($stu->photo) && file_exists(FCPATH . $stu->photo)): ?>
                                                            <img src="<?php echo base_url($stu->photo); ?>" alt="Photo">
                                                        <?php else: ?>
                                                            <span><?php echo strtoupper(substr($stu->first_name ?? 'S', 0, 1)); ?></span>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div>
                                                        <div style="font-weight: 800; color: #0f172a; font-size: 14px;">
                                                            <?php echo htmlspecialchars(trim(($stu->first_name ?? '') . ' ' . ($stu->last_name ?? ''))); ?>
                                                        </div>
                                                        <?php if (!empty($stu->first_name_bn) || !empty($stu->last_name_bn)): ?>
                                                            <div style="font-size: 12px; color: #b45309; font-weight: 600;">
                                                                <?php echo htmlspecialchars(trim(($stu->first_name_bn ?? '') . ' ' . ($stu->last_name_bn ?? ''))); ?>
                                                            </div>
                                                        <?php endif; ?>
                                                        <div style="font-size: 11.5px; color: #64748b; font-family: monospace;">
                                                            User: <?php echo htmlspecialchars(!empty($stu->username) ? $stu->username : ('std_' . $stu->id)); ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                <div>
                                                    <span class="badge-reg">
                                                        <?php echo htmlspecialchars(!empty($stu->register_no) ? $stu->register_no : ('REG-' . $stu->id)); ?>
                                                    </span>
                                                </div>
                                            </td>

                                            <td>
                                                <div style="font-weight: 800; color: #1e293b;">
                                                    <?php echo htmlspecialchars($stu->class_name ?? 'General'); ?>
                                                </div>
                                                <div style="font-size: 12px; color: #64748b;">
                                                    <?php echo !empty($stu->section_name) ? ('Sec: ' . htmlspecialchars((string)($stu->section_name ?? ''))) : 'Default Section'; ?>
                                                </div>
                                            </td>

                                            <td>
                                                <span class="badge-roll">
                                                    #<?php echo htmlspecialchars(!empty($stu->roll_no) ? $stu->roll_no : '-'); ?>
                                                </span>
                                            </td>

                                            <td>
                                                <div>
                                                    <?php if (strtolower($stu->gender ?? '') === 'female'): ?>
                                                        <span class="badge-gender gender-female">
                                                            <i class="fa-solid fa-venus"></i> Female
                                                        </span>
                                                    <?php else: ?>
                                                        <span class="badge-gender gender-male">
                                                            <i class="fa-solid fa-mars"></i> Male
                                                        </span>
                                                    <?php endif; ?>
                                                </div>
                                                <div style="font-size: 11.5px; color: #64748b; margin-top: 3px;">
                                                    <?php echo !empty($stu->dob) ? date('d M Y', strtotime($stu->dob)) : '-'; ?>
                                                </div>
                                            </td>

                                            <td>
                                                <div style="font-weight: 700; color: #1e293b;">
                                                    <?php echo htmlspecialchars(!empty($stu->guardian_name) ? $stu->guardian_name : (!empty($stu->father_name) ? $stu->father_name : '-')); ?>
                                                </div>
                                                <div style="font-size: 12px; color: #2563eb; font-family: monospace; margin-top: 2px;">
                                                    <i class="fa-solid fa-phone" style="font-size: 10px; margin-right: 3px;"></i>
                                                    <?php echo htmlspecialchars(!empty($stu->phone) ? $stu->phone : (!empty($stu->guardian_phone) ? $stu->guardian_phone : '-')); ?>
                                                </div>
                                            </td>

                                            <td>
                                                <?php if (!empty($stu->category_name)): ?>
                                                    <span style="font-size: 11.5px; font-weight: 700; background: #f1f5f9; color: #334155; padding: 2px 8px; border-radius: 6px;">
                                                        <?php echo htmlspecialchars((string)($stu->category_name ?? '')); ?>
                                                    </span>
                                                <?php else: ?>
                                                    <span style="font-size: 12px; color: #94a3b8;">General</span>
                                                <?php endif; ?>
                                            </td>

                                            <td>
                                                <?php if (($stu->login_status ?? '') === 'deactivated'): ?>
                                                    <span class="badge-status badge-deactivated">
                                                        <i class="fa-solid fa-ban" style="font-size: 9px;"></i> Deactivated
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge-status badge-active">
                                                        <i class="fa-solid fa-circle-check" style="font-size: 9px;"></i> Active
                                                    </span>
                                                <?php endif; ?>
                                            </td>

                                             <td style="text-align: right;">
                                                <div class="action-dropdown-wrap">
                                                    <button type="button" class="btn-action-trigger" onclick="toggleStudentActionMenu(event, this)">
                                                        Action <i class="fa-solid fa-chevron-down" style="font-size: 10px;"></i>
                                                    </button>
                                                    <div class="action-dropdown-menu">
                                                        <a href="<?php echo site_url('institution/student_view/' . $stu->id); ?>" class="action-dropdown-item">
                                                            <i class="fa-solid fa-eye" style="color:#2563eb;"></i> View
                                                        </a>
                                                        <a href="<?php echo site_url('institution/student_edit/' . $stu->id); ?>" class="action-dropdown-item">
                                                            <i class="fa-solid fa-pen-to-square" style="color:#d97706;"></i> Edit
                                                        </a>
                                                        <button type="button" class="action-dropdown-item" onclick='closeAllActionMenus(); openCredentialModal(<?php echo json_encode($stu, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP); ?>)'>
                                                            <i class="fa-solid fa-key" style="color:#7c3aed;"></i> Credential
                                                        </button>
                                                        <button type="button" class="action-dropdown-item is-danger" onclick="closeAllActionMenus(); confirmDeleteStudent(<?php echo $stu->id; ?>, '<?php echo htmlspecialchars(addslashes($stu->first_name . ' ' . $stu->last_name)); ?>', '<?php echo htmlspecialchars($stu->admission_no ?? '-'); ?>')">
                                                            <i class="fa-solid fa-trash-can"></i> Delete
                                                        </button>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>

            </div>
        </main>
    </div>

    <!-- Student Quick Profile View Modal -->
    <div id="studentViewModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <div style="width: 36px; height: 36px; border-radius: 10px; background: #eff6ff; color: #2563eb; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                        <i class="fa-solid fa-id-card"></i>
                    </div>
                    <div>
                        <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0;" id="m_student_name">Student Profile</h3>
                        <p style="font-size: 12px; color: #64748b; margin: 0;" id="m_student_reg">-</p>
                    </div>
                </div>
                <button type="button" onclick="closeStudentModal()" style="background: none; border: none; font-size: 20px; color: #94a3b8; cursor: pointer;">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <div class="modal-body">
                <div style="display: flex; gap: 18px; margin-bottom: 20px; align-items: center; background: #f8fafc; border: 1px solid #e2e8f0; padding: 14px 18px; border-radius: 12px;">
                    <div id="m_avatar_wrap" class="student-avatar" style="width: 54px; height: 54px; font-size: 20px;"></div>
                    <div>
                        <div style="font-size: 16px; font-weight: 800; color: #0f172a;" id="m_full_name"></div>
                        <div style="font-size: 12.5px; color: #475569; margin-top: 2px;">
                            <span id="m_class_sec" style="font-weight: 700;"></span> &bull; 
                            Roll: <strong id="m_roll"></strong>
                        </div>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; font-size: 13px;">
                    <div style="background: #ffffff; border: 1px solid #f1f5f9; padding: 10px 14px; border-radius: 8px;">
                        <span style="font-size: 11px; color: #64748b; display: block; font-weight: 700; text-transform: uppercase;">Register No</span>
                        <strong id="m_reg_no" style="font-family: monospace; color: #b45309;">-</strong>
                    </div>
                    <div style="background: #ffffff; border: 1px solid #f1f5f9; padding: 10px 14px; border-radius: 8px;">
                        <span style="font-size: 11px; color: #64748b; display: block; font-weight: 700; text-transform: uppercase;">Admission Date</span>
                        <strong id="m_adm_date">-</strong>
                    </div>
                    <div style="background: #ffffff; border: 1px solid #f1f5f9; padding: 10px 14px; border-radius: 8px;">
                        <span style="font-size: 11px; color: #64748b; display: block; font-weight: 700; text-transform: uppercase;">Gender / DOB</span>
                        <strong id="m_gender_dob">-</strong>
                    </div>
                    <div style="background: #ffffff; border: 1px solid #f1f5f9; padding: 10px 14px; border-radius: 8px;">
                        <span style="font-size: 11px; color: #64748b; display: block; font-weight: 700; text-transform: uppercase;">Category</span>
                        <strong id="m_category">-</strong>
                    </div>
                    <div style="background: #ffffff; border: 1px solid #f1f5f9; padding: 10px 14px; border-radius: 8px;">
                        <span style="font-size: 11px; color: #64748b; display: block; font-weight: 700; text-transform: uppercase;">Blood Group / Religion</span>
                        <strong id="m_bg_religion">-</strong>
                    </div>
                    <div style="background: #ffffff; border: 1px solid #f1f5f9; padding: 10px 14px; border-radius: 8px;">
                        <span style="font-size: 11px; color: #64748b; display: block; font-weight: 700; text-transform: uppercase;">Student Phone</span>
                        <strong id="m_phone" style="color: #2563eb;">-</strong>
                    </div>
                    <div style="background: #ffffff; border: 1px solid #f1f5f9; padding: 10px 14px; border-radius: 8px;">
                        <span style="font-size: 11px; color: #64748b; display: block; font-weight: 700; text-transform: uppercase;">Student Email</span>
                        <strong id="m_email" style="color: #475569;">-</strong>
                    </div>
                    <div style="background: #ffffff; border: 1px solid #f1f5f9; padding: 10px 14px; border-radius: 8px;">
                        <span style="font-size: 11px; color: #64748b; display: block; font-weight: 700; text-transform: uppercase;">Portal Status</span>
                        <strong id="m_portal_status">-</strong>
                    </div>
                    <div style="background: #ffffff; border: 1px solid #f1f5f9; padding: 10px 14px; border-radius: 8px;">
                        <span style="font-size: 11px; color: #64748b; display: block; font-weight: 700; text-transform: uppercase;">Parents Information</span>
                        <div id="m_parents_info" style="font-size: 12px; font-weight: 600; color: #334155; margin-top: 2px;">-</div>
                    </div>
                    <div style="grid-column: 1 / -1; background: #ffffff; border: 1px solid #f1f5f9; padding: 10px 14px; border-radius: 8px;">
                        <span style="font-size: 11px; color: #64748b; display: block; font-weight: 700; text-transform: uppercase;">Guardian Details</span>
                        <div id="m_guardian_info" style="font-weight: 700; margin-top: 2px;">-</div>
                    </div>
                    <div style="grid-column: 1 / -1; background: #ffffff; border: 1px solid #f1f5f9; padding: 10px 14px; border-radius: 8px;">
                        <span style="font-size: 11px; color: #64748b; display: block; font-weight: 700; text-transform: uppercase;">Address</span>
                        <div id="m_address" style="color: #475569; margin-top: 2px;">-</div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" onclick="closeStudentModal()" class="btn-reset" style="padding: 8px 16px;">Close</button>
                <a id="m_edit_btn" href="#" class="btn-action-edit" style="padding: 8px 16px; font-size: 13px;">
                    <i class="fa-solid fa-pen-to-square"></i> Edit Full Details
                </a>
            </div>
        </div>
    </div>

    <!-- Student Credential Modal -->
    <div id="credentialModal" class="modal">
        <div class="modal-content" style="max-width: 480px;">
            <div class="modal-header">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <div style="width: 36px; height: 36px; border-radius: 10px; background: #f5f3ff; color: #7c3aed; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                        <i class="fa-solid fa-key"></i>
                    </div>
                    <div>
                        <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0;">Student Portal Credentials</h3>
                        <p id="cred_student_title" style="font-size: 12px; color: #64748b; margin: 2px 0 0 0;">Manage username, password & status</p>
                    </div>
                </div>
                <button type="button" onclick="closeCredentialModal()" style="background: none; border: none; font-size: 18px; color: #94a3b8; cursor: pointer;">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            
            <form action="<?php echo site_url('institution/student_list'); ?>" method="POST" style="margin: 0;">
                <input type="hidden" name="action" value="update_credential">
                <input type="hidden" name="student_id" id="cred_student_id">

                <div class="modal-body" style="display: flex; flex-direction: column; gap: 14px; padding: 18px 20px;">
                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px 14px; display: flex; align-items: center; justify-content: space-between;">
                        <div>
                            <span style="font-size: 11px; color: #64748b; font-weight: 700; text-transform: uppercase;">Student Reg / Adm</span>
                            <div id="cred_student_reg" style="font-weight: 800; color: #0f172a; font-size: 13.5px;">-</div>
                        </div>
                        <div id="cred_current_badge"></div>
                    </div>

                    <div>
                        <label style="font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 5px; display: block;">Portal Username</label>
                        <input type="text" name="username" id="cred_username" required
                               style="width: 100%; border: 1.5px solid #cbd5e1; border-radius: 8px; padding: 9px 12px; font-size: 13.5px; font-weight: 600; color: #0f172a; outline: none; font-family: monospace;">
                    </div>

                    <!-- Current Password & Credential Display -->
                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px 14px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                            <span style="font-size: 11px; color: #64748b; font-weight: 700; text-transform: uppercase;">Current Password</span>
                            <button type="button" onclick="copyCurrentPass('cred_current_pass_text', this)" style="background: none; border: none; font-size: 11.5px; font-weight: 700; color: #2563eb; cursor: pointer; display: flex; align-items: center; gap: 4px; padding: 2px 6px; border-radius: 4px; transition: all 0.2s;">
                                <i class="fa-solid fa-copy"></i> Copy
                            </button>
                        </div>
                        <div style="display: flex; align-items: center; justify-content: space-between; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 6px; padding: 6px 10px;">
                            <span id="cred_current_pass_text" style="font-family: monospace; font-size: 13.5px; font-weight: 700; color: #0f172a; letter-spacing: 0.5px;">-</span>
                            <button type="button" onclick="togglePassVisibility('cred_current_pass_text', this)" style="background: none; border: none; font-size: 13px; color: #64748b; cursor: pointer;">
                                <i class="fa-solid fa-eye-slash"></i>
                            </button>
                        </div>
                        <div id="cred_pass_note" style="font-size: 11px; color: #94a3b8; margin-top: 4px;"></div>
                    </div>

                    <div>
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 5px;">
                            <label style="font-size: 12px; font-weight: 700; color: #334155; margin: 0;">Change / Set New Password</label>
                            <span style="font-size: 11px; color: #64748b;">(Leave blank to keep unchanged)</span>
                        </div>
                        <div style="position: relative; display: flex; align-items: center;">
                            <input type="text" name="password" id="cred_password" placeholder="Enter new password or click generate"
                                   style="width: 100%; border: 1.5px solid #cbd5e1; border-radius: 8px; padding: 9px 38px 9px 12px; font-size: 13px; color: #0f172a; outline: none; font-family: monospace;">
                            <button type="button" onclick="toggleInputVisibility('cred_password', this)" style="position: absolute; right: 10px; background: none; border: none; color: #64748b; cursor: pointer; font-size: 14px;">
                                <i class="fa-solid fa-eye"></i>
                            </button>
                        </div>
                        <div style="display: flex; gap: 8px; margin-top: 6px;">
                            <button type="button" onclick="generateRandomPass()" style="background: #f1f5f9; border: 1px solid #cbd5e1; border-radius: 6px; padding: 4px 9px; font-size: 11px; font-weight: 700; color: #475569; cursor: pointer;">
                                <i class="fa-solid fa-wand-magic-sparkles"></i> <i class="fa-solid fa-wand-magic-sparkles"></i> Generate Random Password
                            </button>
                        </div>
                    </div>

                    <div>
                        <label style="font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 5px; display: block;">Login Portal Status</label>
                        <select name="login_status" id="cred_login_status" onchange="toggleDeactivateNote(this.value)"
                                style="width: 100%; border: 1.5px solid #cbd5e1; border-radius: 8px; padding: 9px 12px; font-size: 13.5px; font-weight: 700; color: #0f172a; outline: none; background: #fff;">
                            <option value="active">Active (Can Login)</option>
                            <option value="deactivated">Deactivated (Blocked / Suspended)</option>
                        </select>
                    </div>

                    <div id="cred_deactivate_box" style="display: none;">
                        <label style="font-size: 12px; font-weight: 700; color: #dc2626; margin-bottom: 5px; display: block;">Deactivation Reason / Note</label>
                        <textarea name="deactivate_note" id="cred_deactivate_note" rows="2" placeholder="e.g. Fees overdue, Disciplinary action, Left school..."
                                  style="width: 100%; border: 1.5px solid #fca5a5; border-radius: 8px; padding: 8px 12px; font-size: 12.5px; color: #0f172a; outline: none; resize: vertical;"></textarea>
                    </div>
                </div>

                <div class="modal-footer" style="padding: 12px 20px;">
                    <button type="button" onclick="closeCredentialModal()" class="btn-reset" style="padding: 8px 16px;">Cancel</button>
                    <button type="submit" class="btn-filter" style="padding: 8px 18px; background: #7c3aed; border: none; color: #fff;">
                        <i class="fa-solid fa-check"></i> Save Credentials
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Student Permanent Delete Confirmation Modal -->
    <div id="studentDeleteModal" class="modal">
        <div class="modal-content" style="max-width: 480px; border-radius: 14px; overflow: hidden;">
            <div class="modal-header" style="background: #fef2f2; border-bottom: 1px solid #fecaca; padding: 18px 22px;">
                <div style="display: flex; align-items: center; gap: 12px;">
                    <div style="width: 40px; height: 40px; border-radius: 10px; background: #fee2e2; color: #dc2626; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0;">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                    </div>
                    <div>
                        <h3 style="font-size: 16px; font-weight: 800; color: #991b1b; margin: 0;">Delete Student Permanently</h3>
                        <p style="font-size: 11.5px; color: #b91c1c; margin: 2px 0 0 0;">Permanent Cascade Delete Confirmation</p>
                    </div>
                </div>
                <button type="button" onclick="closeDeleteModal()" style="background: none; border: none; font-size: 18px; color: #991b1b; cursor: pointer;">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            
            <form action="<?php echo site_url('institution/student_delete'); ?>" method="POST" style="margin: 0;">
                <input type="hidden" name="id" id="delete_student_id">

                <div class="modal-body" style="padding: 20px 22px; font-size: 13.5px; color: #334155; line-height: 1.55;">
                    <p style="margin-top: 0; font-size: 14px;">
                        Are you sure you want to permanently delete student <strong id="delete_student_name" style="color: #0f172a;"></strong> (Admission No: <code id="delete_student_adm" style="font-weight: 700; color: #dc2626;"></code>)?
                    </p>

                    <div style="background: #fff1f2; border: 1px solid #fecdd3; border-radius: 10px; padding: 12px 14px; margin-top: 12px;">
                        <div style="font-weight: 800; color: #9f1239; font-size: 12px; margin-bottom: 6px; display: flex; align-items: center; gap: 6px;">
                            <i class="fa-solid fa-circle-exclamation"></i> The following associated records will be permanently removed:
                        </div>
                        <ul style="margin: 0; padding-left: 20px; font-size: 12px; color: #881337;">
                            <li>Daily attendance and subject-wise attendance records</li>
                            <li>All term exam marks and results</li>
                            <li>All fee invoices and offline payment transactions</li>
                            <li>Library book issues and fine records</li>
                            <li>Homework evaluations and live class records</li>
                            <li>Student portal login credentials & parent account (if no other enrolled student)</li>
                        </ul>
                    </div>

                    <p style="margin-bottom: 0; margin-top: 14px; font-size: 12.5px; color: #64748b; font-weight: 600;">
                        ⚠️ <span style="color: #dc2626;">Warning:</span> This action is irreversible.
                    </p>
                </div>

                <div class="modal-footer" style="padding: 14px 22px; background: #f8fafc; border-top: 1px solid #e2e8f0; display: flex; justify-content: flex-end; gap: 10px;">
                    <button type="button" onclick="closeDeleteModal()" class="btn-reset" style="padding: 9px 18px;">Cancel</button>
                    <button type="submit" style="padding: 9px 20px; background: #dc2626; color: #ffffff; border: none; border-radius: 8px; font-weight: 800; font-size: 13px; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);">
                        <i class="fa-solid fa-trash-can"></i> Yes, Delete
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function confirmDeleteStudent(id, name, admNo) {
            document.getElementById('delete_student_id').value = id;
            document.getElementById('delete_student_name').innerText = name;
            document.getElementById('delete_student_adm').innerText = admNo;
            document.getElementById('studentDeleteModal').classList.add('active');
        }

        function closeDeleteModal() {
            document.getElementById('studentDeleteModal').classList.remove('active');
        }
        function viewStudentDetails(stu) {
            const modal = document.getElementById('studentViewModal');
            document.getElementById('m_student_name').innerText = (stu.first_name || '') + ' ' + (stu.last_name || '');
            document.getElementById('m_student_reg').innerText = (stu.register_no || stu.admission_no || '');
            document.getElementById('m_full_name').innerText = (stu.first_name || '') + ' ' + (stu.last_name || '');
            document.getElementById('m_class_sec').innerText = (stu.class_name || 'Class') + (stu.section_name ? (' - Sec ' + stu.section_name) : '');
            document.getElementById('m_roll').innerText = stu.roll_no ? ('#' + stu.roll_no) : '-';
            document.getElementById('m_reg_no').innerText = (stu.register_no && stu.register_no !== '') ? stu.register_no : '-';
            document.getElementById('m_adm_date').innerText = stu.admission_date || '-';
            document.getElementById('m_gender_dob').innerText = (stu.gender ? stu.gender.toUpperCase() : '-') + (stu.dob ? (' / ' + stu.dob) : '');
            document.getElementById('m_category').innerText = stu.category_name || 'General';
            
            const blood = stu.blood_group ? ('Blood: ' + stu.blood_group) : '';
            const rel = stu.religion ? ('Religion: ' + stu.religion) : '';
            document.getElementById('m_bg_religion').innerText = [blood, rel].filter(Boolean).join(' • ') || '-';

            document.getElementById('m_phone').innerText = stu.phone || '-';
            document.getElementById('m_email').innerText = stu.email || '-';
            document.getElementById('m_portal_status').innerText = (stu.login_status === 'deactivated') ? 'Deactivated' : 'Active';
            
            const fName = stu.father_name ? ('Father: ' + stu.father_name) : '';
            const mName = stu.mother_name ? ('Mother: ' + stu.mother_name) : '';
            document.getElementById('m_parents_info').innerText = [fName, mName].filter(Boolean).join(' | ') || 'Not specified';

            const gName = stu.guardian_name || stu.father_name || 'Not provided';
            const gPhone = stu.guardian_phone ? (' (📞 ' + stu.guardian_phone + ')') : '';
            const gRel = stu.guardian_relation ? (' [' + stu.guardian_relation + ']') : '';
            document.getElementById('m_guardian_info').innerText = gName + gRel + gPhone;
            document.getElementById('m_address').innerText = stu.current_address || stu.permanent_address || 'Not specified';

            const avatarWrap = document.getElementById('m_avatar_wrap');
            if (stu.photo) {
                avatarWrap.innerHTML = '<img src="<?php echo base_url(); ?>' + stu.photo + '" alt="Photo">';
            } else {
                avatarWrap.innerText = (stu.first_name ? stu.first_name.charAt(0).toUpperCase() : 'S');
            }

            document.getElementById('m_edit_btn').href = '<?php echo site_url("institution/student_edit/"); ?>/' + stu.id;
            modal.classList.add('active');
        }

        function closeStudentModal() {
            document.getElementById('studentViewModal').classList.remove('active');
        }

        let currentStudentPlainPass = '';

        function openCredentialModal(stu) {
            const modal = document.getElementById('credentialModal');
            document.getElementById('cred_student_id').value = stu.id || '';
            const studentName = ((stu.first_name || '') + ' ' + (stu.last_name || '')).trim();
            document.getElementById('cred_student_title').innerText = studentName ? ('Student: ' + studentName) : 'Manage username, password & status';
            document.getElementById('cred_student_reg').innerText = (stu.register_no || stu.admission_no || ('ID #' + stu.id));
            
            const defaultUser = stu.username || ('std_' + stu.id);
            document.getElementById('cred_username').value = defaultUser;
            document.getElementById('cred_password').value = '';

            // Handle current password
            currentStudentPlainPass = stu.plain_password || '';
            const passElem = document.getElementById('cred_current_pass_text');
            const passNote = document.getElementById('cred_pass_note');
            
            if (currentStudentPlainPass) {
                passElem.dataset.realpass = currentStudentPlainPass;
                passElem.innerText = currentStudentPlainPass; // visible by default
                passElem.style.color = '#0f172a';
                passNote.innerText = 'Active password is saved in plain text for convenience.';
            } else if (stu.password) {
                passElem.dataset.realpass = '';
                passElem.innerText = '•••••••• (Encrypted Hash)';
                passElem.style.color = '#64748b';
                passNote.innerText = 'Password was hashed previously. Enter a new password below to reset.';
            } else {
                passElem.dataset.realpass = '';
                passElem.innerText = 'Not Set Yet';
                passElem.style.color = '#94a3b8';
                passNote.innerText = 'No password has been configured yet. Generate or enter one below.';
            }
            
            const isDeactivated = (stu.login_status === 'deactivated');
            document.getElementById('cred_login_status').value = isDeactivated ? 'deactivated' : 'active';
            document.getElementById('cred_deactivate_note').value = stu.deactivate_note || '';
            toggleDeactivateNote(isDeactivated ? 'deactivated' : 'active');

            const badgeWrap = document.getElementById('cred_current_badge');
            if (isDeactivated) {
                badgeWrap.innerHTML = '<span class="badge-status badge-deactivated"><i class="fa-solid fa-ban" style="font-size: 9px;"></i> Deactivated</span>';
            } else {
                badgeWrap.innerHTML = '<span class="badge-status badge-active"><i class="fa-solid fa-circle-check" style="font-size: 9px;"></i> Active</span>';
            }

            modal.classList.add('active');
        }

        function togglePassVisibility(elemId, btn) {
            const elem = document.getElementById(elemId);
            const realPass = elem.dataset.realpass;
            if (!realPass) return;

            if (elem.innerText === realPass) {
                elem.innerText = '••••••••';
                btn.innerHTML = '<i class="fa-solid fa-eye"></i>';
            } else {
                elem.innerText = realPass;
                btn.innerHTML = '<i class="fa-solid fa-eye-slash"></i>';
            }
        }

        function toggleInputVisibility(inputId, btn) {
            const input = document.getElementById(inputId);
            if (input.type === 'password') {
                input.type = 'text';
                btn.innerHTML = '<i class="fa-solid fa-eye-slash"></i>';
            } else {
                input.type = 'password';
                btn.innerHTML = '<i class="fa-solid fa-eye"></i>';
            }
        }

        function showToastNotification(title, message, isSuccess = true) {
            let toast = document.getElementById('toastNotification');
            if (!toast) {
                toast = document.createElement('div');
                toast.id = 'toastNotification';
                toast.className = 'toast-notify';
                document.body.appendChild(toast);
            }
            const iconHtml = isSuccess 
                ? '<div class="toast-notify-icon"><i class="fa-solid fa-circle-check"></i></div>' 
                : '<div class="toast-notify-icon" style="background: rgba(239, 68, 68, 0.2); color: #ef4444;"><i class="fa-solid fa-circle-exclamation"></i></div>';

            toast.innerHTML = iconHtml + 
                '<div class="toast-notify-content">' +
                    '<div class="toast-notify-title">' + title + '</div>' +
                    (message ? '<div class="toast-notify-body">' + message + '</div>' : '') +
                '</div>';

            toast.classList.add('show');

            if (window._toastTimeout) {
                clearTimeout(window._toastTimeout);
            }
            window._toastTimeout = setTimeout(() => {
                toast.classList.remove('show');
            }, 3200);
        }

        function copyCurrentPass(elemId, btn) {
            const elem = document.getElementById(elemId);
            const textToCopy = elem.dataset.realpass || elem.innerText;
            if (!textToCopy || textToCopy === '-' || textToCopy === 'Not Set Yet') {
                showToastNotification('Notice', 'No password available to copy!', false);
                return;
            }

            const targetBtn = btn || event?.currentTarget;
            const originalHtml = targetBtn ? targetBtn.innerHTML : '';

            const onCopySuccess = () => {
                if (targetBtn) {
                    targetBtn.innerHTML = '<i class="fa-solid fa-check" style="color: #10b981;"></i> <span style="color: #10b981;">Copied!</span>';
                    setTimeout(() => {
                        targetBtn.innerHTML = originalHtml;
                    }, 2000);
                }
                showToastNotification('Password Copied!', textToCopy, true);
            };

            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(textToCopy).then(onCopySuccess).catch(() => {
                    fallbackCopy(textToCopy, onCopySuccess);
                });
            } else {
                fallbackCopy(textToCopy, onCopySuccess);
            }
        }

        function fallbackCopy(text, callback) {
            const tempInput = document.createElement('input');
            tempInput.value = text;
            tempInput.style.position = 'fixed';
            tempInput.style.opacity = '0';
            document.body.appendChild(tempInput);
            tempInput.focus();
            tempInput.select();
            try {
                document.execCommand('copy');
                if (callback) callback();
            } catch (err) {
                showToastNotification('Copy Failed', 'Please select and copy manually', false);
            }
            document.body.removeChild(tempInput);
        }

        function closeCredentialModal() {
            document.getElementById('credentialModal').classList.remove('active');
        }

        function toggleDeactivateNote(status) {
            const box = document.getElementById('cred_deactivate_box');
            if (status === 'deactivated') {
                box.style.display = 'block';
            } else {
                box.style.display = 'none';
            }
        }

        function generateRandomPass() {
            const chars = 'abcdefghjkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789@#$';
            let pass = '';
            for (let i = 0; i < 8; i++) {
                pass += chars.charAt(Math.floor(Math.random() * chars.length));
            }
            document.getElementById('cred_password').value = pass;
        }

        window.addEventListener('click', function(e) {
            const modal = document.getElementById('studentViewModal');
            const credModal = document.getElementById('credentialModal');
            const delModal = document.getElementById('studentDeleteModal');
            if (e.target === modal) closeStudentModal();
            if (e.target === credModal) closeCredentialModal();
            if (e.target === delModal) closeDeleteModal();
        });

        // Bulk Select & Delete Students
        function updateBulkDeleteBar() {
            const checked = document.querySelectorAll('.student-select-cb:checked');
            const allCbs = document.querySelectorAll('.student-select-cb');
            const bar = document.getElementById('bulkDeleteBar');
            const countEl = document.getElementById('selectedStudentsCount');
            const selectAll = document.getElementById('selectAllStudents');
            if (countEl) countEl.textContent = checked.length;
            if (bar) bar.style.display = checked.length > 0 ? 'flex' : 'none';
            if (selectAll && allCbs.length > 0) {
                selectAll.checked = checked.length === allCbs.length;
                selectAll.indeterminate = checked.length > 0 && checked.length < allCbs.length;
            }
        }

        function confirmBulkDeleteStudents() {
            const checked = document.querySelectorAll('.student-select-cb:checked');
            if (checked.length === 0) {
                alert('Please select at least one student to delete.');
                return false;
            }
            if (!confirm('Are you sure you want to permanently delete ' + checked.length + ' selected student(s) and all their related records (Attendance, Exams, Fees, Library, etc.)?')) {
                return false;
            }
            const container = document.getElementById('bulkDeleteInputs');
            container.innerHTML = '';
            checked.forEach(cb => {
                const inp = document.createElement('input');
                inp.type = 'hidden';
                inp.name = 'student_ids[]';
                inp.value = cb.value;
                container.appendChild(inp);
            });
            return true;
        }

        const selectAllStudentsCb = document.getElementById('selectAllStudents');
        if (selectAllStudentsCb) {
            selectAllStudentsCb.addEventListener('change', function() {
                document.querySelectorAll('.student-select-cb').forEach(cb => {
                    cb.checked = selectAllStudentsCb.checked;
                });
                updateBulkDeleteBar();
            });
        }
        document.querySelectorAll('.student-select-cb').forEach(cb => {
            cb.addEventListener('change', updateBulkDeleteBar);
        });

        // Row Action Dropdown Menu
        function closeAllActionMenus() {
            document.querySelectorAll('.action-dropdown-menu.open').forEach(m => m.classList.remove('open'));
        }
        function toggleStudentActionMenu(e, btn) {
            e.stopPropagation();
            const menu = btn.nextElementSibling;
            const wasOpen = menu.classList.contains('open');
            closeAllActionMenus();
            if (!wasOpen) {
                const rect = btn.getBoundingClientRect();
                menu.classList.add('open');
                const menuHeight = menu.offsetHeight || 160;
                const spaceBelow = window.innerHeight - rect.bottom;
                const top = spaceBelow >= menuHeight + 8 ? rect.bottom + 6 : Math.max(8, rect.top - menuHeight - 6);
                menu.style.top = top + 'px';
                menu.style.left = Math.max(8, rect.right - menu.offsetWidth) + 'px';
            }
        }
        document.addEventListener('click', closeAllActionMenus);
        window.addEventListener('scroll', closeAllActionMenus, true);
        window.addEventListener('resize', closeAllActionMenus);
    </script>
<script>
function fillSelectedStudentsInputs(containerId) {
    const cbs = document.querySelectorAll('.student-select-cb:checked');
    if (!cbs.length) { alert('Select at least one student.'); return false; }
    const box = document.getElementById(containerId);
    if (!box) return false;
    box.innerHTML = '';
    cbs.forEach(cb => {
        const inp = document.createElement('input');
        inp.type = 'hidden'; inp.name = 'student_ids[]'; inp.value = cb.value;
        box.appendChild(inp);
    });
    return true;
}
</script>
</body>
</html>
