<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Employee List', 'institution' => $institution)); ?>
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
            box-shadow: 0 4px 14px rgba(245, 158, 11, 0.28);
            transition: all 0.2s ease;
            text-decoration: none;
        }

        .btn-top-add:hover {
            transform: translateY(-1.5px);
            box-shadow: 0 6px 18px rgba(245, 158, 11, 0.38);
            color: #ffffff;
        }

        /* KPI Stat Cards */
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
        .stat-icon-emerald { background: #ecfdf5; color: #059669; }
        .stat-icon-red { background: #fef2f2; color: #dc2626; }
        .stat-icon-purple { background: #f5f3ff; color: #7c3aed; }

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
            flex-wrap: wrap;
        }

        .filter-col {
            flex: 1 1 200px;
        }

        .form-label {
            font-size: 11.5px;
            font-weight: 700;
            color: var(--text-muted);
            margin-bottom: 5px;
            display: block;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-control {
            width: 100%;
            padding: 9.5px 12px;
            border: 1.5px solid var(--border-soft);
            border-radius: var(--radius-md);
            font-size: 13.5px;
            color: var(--text-heading);
            outline: none;
            transition: all 0.2s;
            box-sizing: border-box;
            background: #f8fafc;
        }

        .form-control:focus {
            background: #ffffff;
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
        }

        .btn-filter {
            background: #0f172a;
            color: #ffffff;
            border: none;
            padding: 10px 20px;
            border-radius: var(--radius-md);
            font-weight: 700;
            font-size: 13px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            transition: all 0.2s;
            white-space: nowrap;
        }

        .btn-filter:hover {
            background: #1e293b;
        }

        .btn-reset {
            background: #f1f5f9;
            color: #475569;
            border: 1px solid var(--border-soft);
            padding: 9.5px 16px;
            border-radius: var(--radius-md);
            font-weight: 700;
            font-size: 13px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s;
            white-space: nowrap;
        }

        .btn-reset:hover {
            background: #e2e8f0;
            color: #1e293b;
        }

        /* Main Table Panel */
        .table-card {
            background: var(--card-bg);
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-soft);
            box-shadow: var(--shadow-card);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .table-card-header {
            padding: 18px 24px;
            border-bottom: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }

        .custom-emp-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            text-align: left;
        }

        .custom-emp-table thead th {
            background: #f8fafc;
            color: #475569;
            font-weight: 800;
            font-size: 11.5px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 14px 18px;
            border-bottom: 1px solid var(--border-soft);
            white-space: nowrap;
        }

        .custom-emp-table tbody tr {
            border-bottom: 1px solid #f1f5f9;
            transition: background 0.15s;
        }

        .custom-emp-table tbody tr:hover {
            background: #f8fafc;
        }

        .custom-emp-table tbody td {
            padding: 14px 18px;
            vertical-align: middle;
            color: var(--text-body);
        }

        .emp-avatar {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 14px;
            flex-shrink: 0;
            overflow: hidden;
        }

        .emp-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .badge-code {
            font-family: monospace;
            font-weight: 800;
            color: #d97706;
            background: #fffbeb;
            padding: 3px 9px;
            border-radius: 6px;
            font-size: 11.5px;
            border: 1px solid #fde68a;
            display: inline-block;
        }

        .badge-status {
            padding: 3.5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .badge-active { background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; }
        .badge-deactivated { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; }

        /* Action Buttons */
        .btn-action-view {
            background: #eff6ff;
            color: #2563eb;
            border: 1px solid #bfdbfe;
            padding: 5.5px 11px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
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
            cursor: pointer;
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

        .btn-action-role {
            background: #eef2ff;
            color: #4f46e5;
            border: 1px solid #c7d2fe;
            padding: 5.5px 11px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-action-role:hover {
            background: #4f46e5;
            color: #ffffff;
            border-color: #4f46e5;
            transform: translateY(-1px);
        }

        .badge-role {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: #eef2ff;
            color: #4338ca;
            border: 1px solid #c7d2fe;
            padding: 3px 8px;
            border-radius: 6px;
            font-size: 11.5px;
            font-weight: 700;
        }

        .btn-action-del {
            background: #fff1f2;
            color: #e11d48;
            border: 1px solid #fecdd3;
            padding: 5.5px 9px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-action-del:hover {
            background: #e11d48;
            color: #ffffff;
            transform: translateY(-1px);
        }

        /* Modal Dialogs */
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
            border-radius: 16px;
            width: 100%;
            max-width: 620px;
            box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.25);
            transform: scale(0.96);
            transition: all 0.25s ease;
            max-height: 90vh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .modal.active .modal-content {
            transform: scale(1);
        }

        .modal-header {
            padding: 18px 22px;
            border-bottom: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #ffffff;
        }

        .modal-body {
            padding: 20px 22px;
            overflow-y: auto;
        }

        .modal-footer {
            padding: 14px 22px;
            border-top: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            background: #f8fafc;
        }

        .alert-box {
            padding: 14px 18px;
            border-radius: var(--radius-md);
            font-size: 13.5px;
            font-weight: 600;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .alert-success { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }

        /* Modern Centered Empty State Styling */
        .empty-state {
            text-align: center;
            padding: 65px 24px 75px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: #ffffff;
        }

        .empty-state i {
            font-size: 56px;
            color: #cbd5e1;
            margin-bottom: 18px;
            display: inline-block;
            line-height: 1;
            opacity: 0.85;
            transition: transform 0.25s ease;
        }

        .empty-state:hover i {
            transform: scale(1.08);
            color: #94a3b8;
        }

        .empty-state h3 {
            font-size: 18px !important;
            font-weight: 800 !important;
            color: #1e293b !important;
            margin: 0 0 6px 0 !important;
            letter-spacing: -0.2px;
        }

        .empty-state p {
            font-size: 13.5px !important;
            color: #64748b !important;
            margin: 0 0 18px 0 !important;
            max-width: 420px;
            line-height: 1.5;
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
        <main class="content-container">
            <div class="content-wrapper">

                <!-- Page Header -->
                <div class="page-header-wrap">
                    <div>
                        <h1 class="page-title">
                            <i class="fa-solid fa-users-gear" style="color: #f59e0b;"></i>
                            <span>Staff & Teachers Directory</span>
                        </h1>
                        <p class="page-subtitle">
                            Manage employees, designation assignments, and portal access for <strong><?php echo htmlspecialchars(!empty($institution->school_name) ? $institution->school_name : ($institution->branch_name ?: 'Branch')); ?></strong>
                        </p>
                    </div>
                    <div style="display: flex; gap: 10px; align-items: center;">
                        <a href="<?php echo site_url('institution/employee_add'); ?>" class="btn-top-add">
                            <i class="fa-solid fa-plus"></i> Add New Employee
                        </a>
                    </div>
                </div>

                <!-- Alert Messages -->
                <?php if (!empty($success)): ?>
                    <div class="alert-box alert-success">
                        <i class="fa-solid fa-circle-check" style="font-size: 16px; color: #059669;"></i>
                        <span><?php echo htmlspecialchars($success); ?></span>
                    </div>
                <?php endif; ?>
                <?php if (!empty($error)): ?>
                    <div class="alert-box alert-error">
                        <i class="fa-solid fa-circle-exclamation" style="font-size: 16px; color: #dc2626;"></i>
                        <span><?php echo htmlspecialchars($error); ?></span>
                    </div>
                <?php endif; ?>

                <?php
                $total_emp = count($employees);
                $active_emp = 0;
                $deactivated_emp = 0;
                foreach ($employees as $emp) {
                    if (($emp->login_status ?? '') === 'deactivated') {
                        $deactivated_emp++;
                    } else {
                        $active_emp++;
                    }
                }
                ?>

                <!-- KPI Metric Stats -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon stat-icon-amber">
                            <i class="fa-solid fa-user-tie"></i>
                        </div>
                        <div>
                            <div class="stat-value"><?php echo $total_emp; ?></div>
                            <div class="stat-label">Total Employees</div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon stat-icon-emerald">
                            <i class="fa-solid fa-user-check"></i>
                        </div>
                        <div>
                            <div class="stat-value"><?php echo $active_emp; ?></div>
                            <div class="stat-label">Active Staff Access</div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon stat-icon-red">
                            <i class="fa-solid fa-user-slash"></i>
                        </div>
                        <div>
                            <div class="stat-value"><?php echo $deactivated_emp; ?></div>
                            <div class="stat-label">Deactivated / Inactive</div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon stat-icon-purple">
                            <i class="fa-solid fa-building-user"></i>
                        </div>
                        <div>
                            <div class="stat-value"><?php echo count($departments ?? []); ?></div>
                            <div class="stat-label">Active Departments</div>
                        </div>
                    </div>
                </div>

                <!-- Filter & Search Toolbar -->
                <div class="filter-panel-card">
                    <form action="<?php echo site_url('institution/employee_list'); ?>" method="GET" class="filter-grid">
                        <div class="filter-col" style="flex: 0 0 180px;">
                            <label class="form-label">Department</label>
                            <select name="department_id" class="form-control">
                                <option value="">All Departments</option>
                                <?php foreach ($departments as $d): ?>
                                    <option value="<?php echo $d->id; ?>" <?php echo ($department_id == $d->id) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars((string)($d->name ?? '')); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="filter-col" style="flex: 0 0 180px;">
                            <label class="form-label">Designation</label>
                            <select name="designation_id" class="form-control">
                                <option value="">All Designations</option>
                                <?php foreach ($designations as $des): ?>
                                    <option value="<?php echo $des->id; ?>" <?php echo ($designation_id == $des->id) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars((string)($des->name ?? '')); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="filter-col" style="flex: 0 0 180px;">
                            <label class="form-label">System Role</label>
                            <select name="role_id" class="form-control">
                                <option value="">All Roles</option>
                                <?php if (!empty($roles)): foreach ($roles as $r): ?>
                                    <option value="<?php echo $r->id; ?>" <?php echo (!empty($role_id) && $role_id == $r->id) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars((string)($r->name ?? '')); ?>
                                    </option>
                                <?php endforeach; endif; ?>
                            </select>
                        </div>

                        <div class="filter-col" style="flex: 1 1 200px;">
                            <label class="form-label">Search Employee</label>
                            <input type="text" name="q" value="<?php echo htmlspecialchars($keyword ?? ''); ?>" 
                                   placeholder="Name, ID, phone, email..." 
                                   class="form-control">
                        </div>

                        <div style="display: flex; gap: 8px;">
                            <button type="submit" class="btn-filter">
                                <i class="fa-solid fa-filter"></i> Filter
                            </button>
                            <?php if (!empty($department_id) || !empty($designation_id) || !empty($role_id) || !empty($keyword)): ?>
                                <a href="<?php echo site_url('institution/employee_list'); ?>" class="btn-reset">
                                    <i class="fa-solid fa-xmark"></i> Reset
                                </a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>

                <!-- Table Card -->
                <div class="table-card">
                    <div class="table-card-header">
                        <div style="font-weight: 800; font-size: 15px; color: #0f172a; display: flex; align-items: center; gap: 10px;">
                            <span>Employees Directory</span>
                            <span style="font-size: 12px; background: #f1f5f9; color: #475569; padding: 2px 10px; border-radius: 12px; font-weight: 800;">
                                <?php echo count($employees); ?> found
                            </span>
                        </div>
                        <div style="font-size: 12.5px; color: #64748b;">
                            Showing results for selected filters
                        </div>
                    </div>

                    <?php if (empty($employees)): ?>
                        <div class="empty-state">
                            <i class="fa-solid fa-user-slash"></i>
                            <h3 style="font-size: 16px; font-weight: 800; color: #334155;">No Employees Found</h3>
                            <p style="font-size: 13px; color: #64748b; margin-top: 4px;">No employee records match your search or filter criteria.</p>
                            <?php if (!empty($department_id) || !empty($designation_id) || !empty($role_id) || !empty($keyword)): ?>
                                <a href="<?php echo site_url('institution/employee_list'); ?>" class="btn-reset" style="margin-top: 10px; display: inline-flex;">
                                    <i class="fa-solid fa-rotate-left"></i> Reset Filters
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <div style="overflow-x: auto;">
                            <table class="custom-emp-table">
                                <thead>
                                    <tr>
                                        <th>Employee</th>
                                        <th>Designation & Dept</th>
                                        <th>Contact Info</th>
                                        <th>Portal Status</th>
                                        <th style="text-align: right;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($employees as $emp): ?>
                                        <tr>
                                            <td>
                                                <div style="display: flex; align-items: center; gap: 12px;">
                                                    <div class="emp-avatar">
                                                        <?php if (!empty($emp->photo) && file_exists(FCPATH . $emp->photo)): ?>
                                                            <img src="<?php echo base_url($emp->photo); ?>" alt="Photo">
                                                        <?php else: ?>
                                                            <span><?php echo strtoupper(substr($emp->first_name ?? 'E', 0, 1)); ?></span>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div>
                                                        <div style="font-weight: 800; color: #0f172a; font-size: 13.5px;">
                                                            <?php echo htmlspecialchars(trim(($emp->first_name ?? '') . ' ' . ($emp->last_name ?? ''))); ?>
                                                        </div>
                                                        <div style="display: flex; align-items: center; gap: 6px; margin-top: 3px;">
                                                            <span class="badge-code" style="font-size: 10.5px; padding: 1px 7px;">
                                                                <?php echo htmlspecialchars($emp->employee_id ?: ('EMP-'.$emp->id)); ?>
                                                            </span>
                                                            <?php if (!empty($emp->role_name)): ?>
                                                                <span class="badge-role" style="font-size: 10.5px; padding: 1px 6px;" title="<?php echo htmlspecialchars($emp->role_slug ?? ''); ?>">
                                                                    <i class="fa-solid fa-shield-halved" style="font-size: 9px;"></i>
                                                                    <?php echo htmlspecialchars((string)($emp->role_name ?? '')); ?>
                                                                </span>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                <div style="font-weight: 800; color: #1e293b; font-size: 13px;"><?php echo htmlspecialchars($emp->designation_name ?: 'Staff'); ?></div>
                                                <div style="font-size: 11.5px; color: #64748b; margin-top: 2px;">
                                                    <?php echo htmlspecialchars($emp->department_name ?: 'General'); ?>
                                                </div>
                                            </td>

                                            <td>
                                                <div style="font-weight: 600; color: #2563eb; font-size: 12.5px;">
                                                    <i class="fa-solid fa-phone" style="font-size: 10px;"></i> <?php echo htmlspecialchars($emp->phone ?: '-'); ?>
                                                </div>
                                                <?php if (!empty($emp->email)): ?>
                                                    <div style="font-size: 11.5px; color: #64748b; margin-top: 2px;">
                                                        <?php echo htmlspecialchars((string)($emp->email ?? '')); ?>
                                                    </div>
                                                <?php endif; ?>
                                            </td>

                                            <td>
                                                <?php if (($emp->login_status ?? '') === 'deactivated'): ?>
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
                                                <div style="display: flex; align-items: center; justify-content: flex-end; gap: 6px;">
                                                    <button type="button" class="btn-action-view" onclick='viewEmployeeDetails(<?php echo json_encode($emp, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP); ?>)' title="View Full Profile">
                                                        <i class="fa-solid fa-eye"></i> View
                                                    </button>
                                                    <a href="<?php echo site_url('institution/employee_edit/' . $emp->id); ?>" class="btn-action-edit" title="Edit Employee Details">
                                                        <i class="fa-solid fa-pen-to-square"></i> Edit
                                                    </a>
                                                    <button type="button" class="btn-action-role" onclick='openRoleModal(<?php echo json_encode($emp, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP); ?>)' title="Assign / Change Role">
                                                        <i class="fa-solid fa-shield-halved"></i> Role
                                                    </button>
                                                    <button type="button" class="btn-action-cred" onclick='openCredentialModal(<?php echo json_encode($emp, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP); ?>)' title="Login Credentials">
                                                        <i class="fa-solid fa-key"></i> Credential
                                                    </button>
                                                    <form method="POST" action="<?php echo site_url('institution/employee_list'); ?>" style="display: inline; margin: 0;" onsubmit="return confirm('Are you sure you want to delete this employee record?');">
                                                        <input type="hidden" name="action" value="delete">
                                                        <input type="hidden" name="id" value="<?php echo $emp->id; ?>">
                                                        <button type="submit" class="btn-action-del" title="Delete Employee">
                                                            <i class="fa-solid fa-trash-can"></i>
                                                        </button>
                                                    </form>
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

    <!-- Employee View Profile Modal -->
    <div id="employeeViewModal" class="modal">
        <div class="modal-content" style="max-width: 600px;">
            <div class="modal-header">
                <div style="display: flex; align-items: center; gap: 12px;">
                    <div id="ve_avatar_wrap" class="emp-avatar" style="width: 44px; height: 44px; font-size: 18px;">
                        <span>E</span>
                    </div>
                    <div>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <h3 id="ve_name" style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0;">Employee Profile</h3>
                            <span id="ve_status_badge"></span>
                        </div>
                        <p id="ve_code" style="font-size: 12px; color: #64748b; margin: 3px 0 0 0; font-family: monospace;">EMP-000</p>
                    </div>
                </div>
                <button type="button" onclick="closeViewModal()" style="background: none; border: none; font-size: 18px; color: #94a3b8; cursor: pointer;">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <div class="modal-body" style="display: flex; flex-direction: column; gap: 14px;">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                    <div style="background: #f8fafc; border: 1px solid #f1f5f9; padding: 10px 14px; border-radius: 8px;">
                        <span style="font-size: 11px; color: #64748b; display: block; font-weight: 700; text-transform: uppercase;">Designation</span>
                        <strong id="ve_designation" style="color: #0f172a; font-size: 13.5px;">-</strong>
                    </div>
                    <div style="background: #f8fafc; border: 1px solid #f1f5f9; padding: 10px 14px; border-radius: 8px;">
                        <span style="font-size: 11px; color: #64748b; display: block; font-weight: 700; text-transform: uppercase;">Department</span>
                        <strong id="ve_department" style="color: #0f172a; font-size: 13.5px;">-</strong>
                    </div>
                    <div style="background: #f8fafc; border: 1px solid #f1f5f9; padding: 10px 14px; border-radius: 8px;">
                        <span style="font-size: 11px; color: #64748b; display: block; font-weight: 700; text-transform: uppercase;">Phone Number</span>
                        <strong id="ve_phone" style="color: #2563eb; font-size: 13.5px;">-</strong>
                    </div>
                    <div style="background: #f8fafc; border: 1px solid #f1f5f9; padding: 10px 14px; border-radius: 8px;">
                        <span style="font-size: 11px; color: #64748b; display: block; font-weight: 700; text-transform: uppercase;">Email Address</span>
                        <strong id="ve_email" style="color: #475569; font-size: 13.5px;">-</strong>
                    </div>
                    <div style="background: #f8fafc; border: 1px solid #f1f5f9; padding: 10px 14px; border-radius: 8px;">
                        <span style="font-size: 11px; color: #64748b; display: block; font-weight: 700; text-transform: uppercase;">Joining Date</span>
                        <strong id="ve_joining" style="color: #475569; font-size: 13px;">-</strong>
                    </div>
                    <div style="background: #f8fafc; border: 1px solid #f1f5f9; padding: 10px 14px; border-radius: 8px;">
                        <span style="font-size: 11px; color: #64748b; display: block; font-weight: 700; text-transform: uppercase;">Basic Salary</span>
                        <strong id="ve_salary" style="color: #059669; font-size: 13.5px;">-</strong>
                    </div>
                    <div style="background: #f8fafc; border: 1px solid #f1f5f9; padding: 10px 14px; border-radius: 8px;">
                        <span style="font-size: 11px; color: #64748b; display: block; font-weight: 700; text-transform: uppercase;">Contract Type</span>
                        <strong id="ve_contract" style="color: #475569; font-size: 13px; text-transform: capitalize;">-</strong>
                    </div>
                    <div style="background: #f8fafc; border: 1px solid #f1f5f9; padding: 10px 14px; border-radius: 8px;">
                        <span style="font-size: 11px; color: #64748b; display: block; font-weight: 700; text-transform: uppercase;">Portal Username</span>
                        <strong id="ve_username" style="color: #7c3aed; font-family: monospace; font-size: 13px;">-</strong>
                    </div>
                    <div style="background: #f8fafc; border: 1px solid #f1f5f9; padding: 10px 14px; border-radius: 8px;">
                        <span style="font-size: 11px; color: #64748b; display: block; font-weight: 700; text-transform: uppercase;">System Access Role</span>
                        <strong id="ve_role" style="color: #4f46e5; font-size: 13.5px;">-</strong>
                    </div>
                    <div style="grid-column: 1 / -1; background: #f8fafc; border: 1px solid #f1f5f9; padding: 10px 14px; border-radius: 8px;">
                        <span style="font-size: 11px; color: #64748b; display: block; font-weight: 700; text-transform: uppercase;">Address</span>
                        <div id="ve_address" style="color: #475569; margin-top: 2px; font-size: 13px;">-</div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" onclick="closeViewModal()" class="btn-reset" style="padding: 8px 18px;">Close</button>
            </div>
        </div>
    </div>

    <!-- Employee Role Assignment Modal -->
    <div id="roleModal" class="modal">
        <div class="modal-content" style="max-width: 480px;">
            <div class="modal-header">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <div style="width: 36px; height: 36px; border-radius: 10px; background: #eef2ff; color: #4f46e5; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <div>
                        <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0;">Assign System Role</h3>
                        <p id="role_emp_title" style="font-size: 12px; color: #64748b; margin: 2px 0 0 0;">Control menu access & role permissions</p>
                    </div>
                </div>
                <button type="button" onclick="closeRoleModal()" style="background: none; border: none; font-size: 18px; color: #94a3b8; cursor: pointer;">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            
            <form action="<?php echo site_url('institution/employee_list'); ?>" method="POST" style="margin: 0;">
                <input type="hidden" name="action" value="update_role">
                <input type="hidden" name="id" id="role_emp_id">

                <div class="modal-body" style="display: flex; flex-direction: column; gap: 14px; padding: 18px 20px;">
                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px 14px; display: flex; align-items: center; justify-content: space-between;">
                        <div>
                            <span style="font-size: 11px; color: #64748b; font-weight: 700; text-transform: uppercase;">Employee</span>
                            <div id="role_emp_name" style="font-weight: 800; color: #0f172a; font-size: 13.5px;">-</div>
                        </div>
                        <div style="text-align: right;">
                            <span style="font-size: 11px; color: #64748b; font-weight: 700; text-transform: uppercase;">Designation</span>
                            <div id="role_emp_desig" style="font-weight: 700; color: #475569; font-size: 12.5px;">-</div>
                        </div>
                    </div>

                    <div>
                        <label class="form-label" style="text-transform: none; font-size: 12px;">Select System Role <span style="color: #ef4444;">*</span></label>
                        <select name="role_id" id="role_select_id" required class="form-control" style="font-weight: 700; border-color: #c7d2fe;">
                            <option value="">-- Choose Role --</option>
                            <?php if (!empty($roles)): foreach ($roles as $r): ?>
                                <option value="<?php echo $r->id; ?>">
                                    <?php echo htmlspecialchars((string)($r->name ?? '')); ?> (<?php echo htmlspecialchars((string)($r->slug ?? '')); ?>)
                                </option>
                            <?php endforeach; endif; ?>
                        </select>
                        <small style="display: block; font-size: 11.5px; color: #64748b; margin-top: 5px;">
                            You can customize what each role can access under <a href="<?php echo site_url('institution/role_permissions'); ?>" target="_blank" style="color: #4f46e5; font-weight: 700;">Role Permissions</a>.
                        </small>
                    </div>
                </div>

                <div class="modal-footer" style="padding: 12px 20px;">
                    <button type="button" onclick="closeRoleModal()" class="btn-reset" style="padding: 8px 16px;">Cancel</button>
                    <button type="submit" class="btn-filter" style="padding: 8px 18px; background: #4f46e5; border: none; color: #fff;">
                        <i class="fa-solid fa-check"></i> Save Role
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Employee Credential Modal -->
    <div id="credentialModal" class="modal">
        <div class="modal-content" style="max-width: 480px;">
            <div class="modal-header">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <div style="width: 36px; height: 36px; border-radius: 10px; background: #f5f3ff; color: #7c3aed; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                        <i class="fa-solid fa-key"></i>
                    </div>
                    <div>
                        <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0;">Employee Portal Credentials</h3>
                        <p id="cred_emp_title" style="font-size: 12px; color: #64748b; margin: 2px 0 0 0;">Manage username, password, status & role</p>
                    </div>
                </div>
                <button type="button" onclick="closeCredentialModal()" style="background: none; border: none; font-size: 18px; color: #94a3b8; cursor: pointer;">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            
            <form action="<?php echo site_url('institution/employee_list'); ?>" method="POST" style="margin: 0;">
                <input type="hidden" name="action" value="update_credential">
                <input type="hidden" name="id" id="cred_emp_id">

                <div class="modal-body" style="display: flex; flex-direction: column; gap: 14px; padding: 18px 20px;">
                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px 14px; display: flex; align-items: center; justify-content: space-between;">
                        <div>
                            <span style="font-size: 11px; color: #64748b; font-weight: 700; text-transform: uppercase;">Employee Code</span>
                            <div id="cred_emp_code" style="font-weight: 800; color: #0f172a; font-size: 13.5px;">-</div>
                        </div>
                        <div id="cred_current_badge"></div>
                    </div>

                    <div>
                        <label class="form-label" style="text-transform: none; font-size: 12px;">System Access Role</label>
                        <select name="role_id" id="cred_role_id" class="form-control" style="font-weight: 700; border-color: #c7d2fe;">
                            <option value="">-- No Role Assigned --</option>
                            <?php if (!empty($roles)): foreach ($roles as $r): ?>
                                <option value="<?php echo $r->id; ?>">
                                    <?php echo htmlspecialchars((string)($r->name ?? '')); ?> (<?php echo htmlspecialchars((string)($r->slug ?? '')); ?>)
                                </option>
                            <?php endforeach; endif; ?>
                        </select>
                    </div>

                    <div>
                        <label class="form-label" style="text-transform: none; font-size: 12px;">Portal Username</label>
                        <input type="text" name="username" id="cred_username" required class="form-control" style="font-family: monospace;">
                    </div>

                    <!-- Current Password & Credential Display -->
                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px 14px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                            <span style="font-size: 11px; color: #64748b; font-weight: 700; text-transform: uppercase;">Current Password</span>
                            <button type="button" onclick="copyEmpPass('cred_emp_pass_text', this)" style="background: none; border: none; font-size: 11.5px; font-weight: 700; color: #2563eb; cursor: pointer; display: flex; align-items: center; gap: 4px; padding: 2px 6px; border-radius: 4px; transition: all 0.2s;">
                                <i class="fa-solid fa-copy"></i> Copy
                            </button>
                        </div>
                        <div style="display: flex; align-items: center; justify-content: space-between; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 6px; padding: 6px 10px;">
                            <span id="cred_emp_pass_text" style="font-family: monospace; font-size: 13.5px; font-weight: 700; color: #0f172a; letter-spacing: 0.5px;">-</span>
                            <button type="button" onclick="toggleEmpPassVisibility('cred_emp_pass_text', this)" style="background: none; border: none; font-size: 13px; color: #64748b; cursor: pointer;">
                                <i class="fa-solid fa-eye-slash"></i>
                            </button>
                        </div>
                        <div id="cred_emp_pass_note" style="font-size: 11px; color: #94a3b8; margin-top: 4px;"></div>
                    </div>

                    <div>
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 5px;">
                            <label class="form-label" style="margin: 0; text-transform: none; font-size: 12px;">Change / Set New Password</label>
                            <span style="font-size: 11px; color: #64748b;">(Leave blank to keep unchanged)</span>
                        </div>
                        <div style="position: relative; display: flex; align-items: center;">
                            <input type="text" name="password" id="cred_password" placeholder="Enter new password or click generate" class="form-control" style="padding-right: 38px; font-family: monospace;">
                            <button type="button" onclick="toggleEmpInputVisibility('cred_password', this)" style="position: absolute; right: 10px; background: none; border: none; color: #64748b; cursor: pointer; font-size: 14px;">
                                <i class="fa-solid fa-eye"></i>
                            </button>
                        </div>
                        <div style="display: flex; gap: 8px; margin-top: 6px;">
                            <button type="button" onclick="generateRandomPass()" style="background: #f1f5f9; border: 1px solid #cbd5e1; border-radius: 6px; padding: 4px 9px; font-size: 11px; font-weight: 700; color: #475569; cursor: pointer;">
                                <i class="fa-solid fa-wand-magic-sparkles"></i> Generate Random Password
                            </button>
                        </div>
                    </div>

                    <div>
                        <label class="form-label" style="text-transform: none; font-size: 12px;">Login Portal Status</label>
                        <select name="login_status" id="cred_login_status" onchange="toggleDeactivateNote(this.value)" class="form-control" style="font-weight: 700;">
                            <option value="active">Active (Can Login)</option>
                            <option value="deactivated">Deactivated (Suspended)</option>
                        </select>
                    </div>

                    <div id="cred_deactivate_box" style="display: none;">
                        <label class="form-label" style="color: #dc2626; text-transform: none; font-size: 12px;">Deactivation Reason / Note</label>
                        <textarea name="deactivate_note" id="cred_deactivate_note" rows="2" placeholder="e.g. Resigned, On leave, Contract ended..."
                                  class="form-control" style="border-color: #fca5a5; resize: vertical;"></textarea>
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

    <script>
        function viewEmployeeDetails(emp) {
            const name = ((emp.first_name || '') + ' ' + (emp.last_name || '')).trim();
            document.getElementById('ve_name').innerText = name || 'Employee Profile';
            document.getElementById('ve_code').innerText = emp.employee_id || ('ID #' + emp.id);
            document.getElementById('ve_designation').innerText = emp.designation_name || 'Staff';
            document.getElementById('ve_department').innerText = emp.department_name || 'General';
            document.getElementById('ve_role').innerText = emp.role_name ? (emp.role_name + ' (' + (emp.role_slug || '') + ')') : 'No Role Assigned';
            document.getElementById('ve_phone').innerText = emp.phone || '-';
            document.getElementById('ve_email').innerText = emp.email || '-';
            document.getElementById('ve_joining').innerText = emp.joining_date || '-';
            document.getElementById('ve_salary').innerText = emp.basic_salary ? ('৳ ' + parseFloat(emp.basic_salary).toLocaleString('en-US', {minimumFractionDigits: 2})) : '৳ 0.00';
            document.getElementById('ve_contract').innerText = emp.contract_type || 'Permanent';
            document.getElementById('ve_username').innerText = emp.username || ('emp_' + emp.id);
            document.getElementById('ve_address').innerText = emp.address || 'Not specified';

            const badgeEl = document.getElementById('ve_status_badge');
            if (emp.login_status === 'deactivated') {
                badgeEl.innerHTML = '<span class="badge-status badge-deactivated" style="font-size: 10.5px; padding: 2px 7px;"><i class="fa-solid fa-ban" style="font-size: 8px;"></i> Deactivated</span>';
            } else {
                badgeEl.innerHTML = '<span class="badge-status badge-active" style="font-size: 10.5px; padding: 2px 7px;"><i class="fa-solid fa-circle-check" style="font-size: 8px;"></i> Active</span>';
            }

            const avatarWrap = document.getElementById('ve_avatar_wrap');
            if (emp.photo) {
                avatarWrap.innerHTML = '<img src="<?php echo base_url(); ?>' + emp.photo + '" alt="Photo">';
            } else {
                avatarWrap.innerHTML = '<span>' + (emp.first_name ? emp.first_name.charAt(0).toUpperCase() : 'E') + '</span>';
            }

            document.getElementById('employeeViewModal').classList.add('active');
        }

        function closeViewModal() {
            document.getElementById('employeeViewModal').classList.remove('active');
        }

        function openRoleModal(emp) {
            const modal = document.getElementById('roleModal');
            document.getElementById('role_emp_id').value = emp.id || '';
            const empName = ((emp.first_name || '') + ' ' + (emp.last_name || '')).trim();
            document.getElementById('role_emp_title').innerText = 'Employee: ' + empName;
            document.getElementById('role_emp_name').innerText = empName;
            document.getElementById('role_emp_desig').innerText = emp.designation_name || 'Staff';
            document.getElementById('role_select_id').value = emp.role_id || '';
            modal.classList.add('active');
        }

        function closeRoleModal() {
            document.getElementById('roleModal').classList.remove('active');
        }

        let currentEmpPlainPass = '';

        function openCredentialModal(emp) {
            const modal = document.getElementById('credentialModal');
            document.getElementById('cred_emp_id').value = emp.id || '';
            const empName = ((emp.first_name || '') + ' ' + (emp.last_name || '')).trim();
            document.getElementById('cred_emp_title').innerText = 'Employee: ' + empName;
            document.getElementById('cred_emp_code').innerText = emp.employee_id || ('ID #' + emp.id);
            document.getElementById('cred_role_id').value = emp.role_id || '';
            
            document.getElementById('cred_username').value = emp.username || ('emp_' + emp.id);
            document.getElementById('cred_password').value = '';

            // Handle current password
            currentEmpPlainPass = emp.plain_password || '';
            const passElem = document.getElementById('cred_emp_pass_text');
            const passNote = document.getElementById('cred_emp_pass_note');

            if (currentEmpPlainPass) {
                passElem.dataset.realpass = currentEmpPlainPass;
                passElem.innerText = currentEmpPlainPass;
                passElem.style.color = '#0f172a';
                passNote.innerText = 'Active password is saved in plain text for convenience.';
            } else if (emp.password) {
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
            
            const isDeactivated = (emp.login_status === 'deactivated');
            document.getElementById('cred_login_status').value = isDeactivated ? 'deactivated' : 'active';
            document.getElementById('cred_deactivate_note').value = emp.deactivate_note || '';
            toggleDeactivateNote(isDeactivated ? 'deactivated' : 'active');

            const badgeWrap = document.getElementById('cred_current_badge');
            if (isDeactivated) {
                badgeWrap.innerHTML = '<span class="badge-status badge-deactivated"><i class="fa-solid fa-ban" style="font-size: 9px;"></i> Deactivated</span>';
            } else {
                badgeWrap.innerHTML = '<span class="badge-status badge-active"><i class="fa-solid fa-circle-check" style="font-size: 9px;"></i> Active</span>';
            }

            modal.classList.add('active');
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

        function toggleEmpPassVisibility(elemId, btn) {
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

        function toggleEmpInputVisibility(inputId, btn) {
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

        function copyEmpPass(elemId, btn) {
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

        function generateRandomPass() {
            const chars = 'abcdefghjkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789@#$';
            let pass = '';
            for (let i = 0; i < 8; i++) {
                pass += chars.charAt(Math.floor(Math.random() * chars.length));
            }
            document.getElementById('cred_password').value = pass;
        }

        window.addEventListener('click', function(e) {
            const vModal = document.getElementById('employeeViewModal');
            const cModal = document.getElementById('credentialModal');
            const rModal = document.getElementById('roleModal');
            if (e.target === vModal) closeViewModal();
            if (e.target === cModal) closeCredentialModal();
            if (e.target === rModal) closeRoleModal();
        });
    </script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const tbl = document.querySelector('table');
    if (!tbl) return;
    const bar = document.createElement('div');
    bar.style.cssText = 'display:flex;flex-wrap:wrap;gap:8px;align-items:center;justify-content:space-between;background:#f8fafc;border:1px solid #cbd5e1;border-radius:10px;padding:10px 14px;margin-bottom:12px;font-size:12px;';
    bar.innerHTML = `<div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
        <button type="button" id="empMissingBtn" style="background:#fef3c7;color:#92400e;border:1px solid #fcd34d;padding:5px 10px;border-radius:6px;font-weight:700;cursor:pointer;">Filter Missing/Placeholder Phone</button>
        <button type="button" id="empAllBtn" style="background:#fff;color:#334155;border:1px solid #cbd5e1;padding:5px 10px;border-radius:6px;font-weight:700;cursor:pointer;">Show All</button>
    </div>
    <button type="button" onclick="window.print()" style="background:#2563eb;color:#fff;border:none;padding:6px 12px;border-radius:6px;font-weight:700;cursor:pointer;"><i class="fa-solid fa-print"></i> Print Staff List</button>`;
    tbl.parentNode.insertBefore(bar, tbl);
    document.getElementById('empMissingBtn').onclick = () => {
        tbl.querySelectorAll('tbody tr').forEach(tr => {
            const t = tr.innerText;
            const miss = !/01[3-9]\d{8}/.test(t) || /01711002233|01700000000|N\/A/.test(t);
            tr.style.display = miss ? '' : 'none';
        });
    };
    document.getElementById('empAllBtn').onclick = () => tbl.querySelectorAll('tbody tr').forEach(tr => tr.style.display = '');
});
</script>
</body>
</html>
