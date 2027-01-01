<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Leave Management', 'institution' => $institution)); ?>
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
        }

        .btn-top-add:hover {
            transform: translateY(-1.5px);
            box-shadow: 0 6px 18px rgba(245, 158, 11, 0.38);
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
        .stat-icon-blue { background: #eff6ff; color: #2563eb; }
        .stat-icon-red { background: #fef2f2; color: #dc2626; }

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

        .table-card-title {
            font-size: 16px;
            font-weight: 800;
            color: var(--text-heading);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .table-filters {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .filter-input {
            padding: 8px 14px;
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-md);
            font-size: 13px;
            color: var(--text-heading);
            outline: none;
            background: #ffffff;
            transition: all 0.2s ease;
        }

        .filter-input:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
        }

        .filter-select {
            padding: 8px 12px;
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-md);
            font-size: 13px;
            color: var(--text-body);
            outline: none;
            background: #ffffff;
            cursor: pointer;
        }

        .custom-leave-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            text-align: left;
        }

        .custom-leave-table thead th {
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

        .custom-leave-table tbody tr {
            border-bottom: 1px solid #f1f5f9;
            transition: background 0.15s;
        }

        .custom-leave-table tbody tr:hover {
            background: #f8fafc;
        }

        .custom-leave-table tbody td {
            padding: 14px 18px;
            vertical-align: middle;
            color: var(--text-body);
        }

        .emp-avatar {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: #fef3c7;
            color: #b45309;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 13px;
            flex-shrink: 0;
            border: 1px solid #fde68a;
        }

        .emp-meta {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .emp-name {
            font-weight: 700;
            color: var(--text-heading);
            font-size: 13.5px;
        }

        .emp-sub {
            font-size: 12px;
            color: var(--text-muted);
            margin-top: 1px;
        }

        .badge-status {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11.5px;
            font-weight: 700;
            text-transform: capitalize;
        }

        .badge-pending {
            background: #fef3c7;
            color: #b45309;
            border: 1px solid #fde68a;
        }

        .badge-approved {
            background: #ecfdf5;
            color: #059669;
            border: 1px solid #a7f3d0;
        }

        .badge-rejected {
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
        }

        .badge-type {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
            background: #f1f5f9;
            color: #334155;
            border: 1px solid #e2e8f0;
        }

        .days-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 8px;
            border-radius: 6px;
            background: #eff6ff;
            color: #2563eb;
            font-size: 12px;
            font-weight: 700;
            border: 1px solid #dbeafe;
        }

        .action-btn-group {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 6px;
        }

        .btn-act {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 12.5px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-act-approve {
            background: #ecfdf5;
            color: #059669;
            border: 1px solid #a7f3d0;
        }

        .btn-act-approve:hover {
            background: #059669;
            color: #ffffff;
        }

        .btn-act-reject {
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
        }

        .btn-act-reject:hover {
            background: #dc2626;
            color: #ffffff;
        }

        .btn-act-delete {
            background: #f8fafc;
            color: #64748b;
            border: 1px solid var(--border-soft);
        }

        .btn-act-delete:hover {
            background: #dc2626;
            color: #ffffff;
            border-color: #dc2626;
        }

        /* Modal Styles */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(15, 23, 42, 0.65);
            backdrop-filter: blur(4px);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            padding: 16px;
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal-box {
            background: #ffffff;
            border-radius: var(--radius-lg);
            width: 100%;
            max-width: 540px;
            box-shadow: 0 20px 40px -8px rgba(15, 23, 42, 0.25);
            overflow: hidden;
            animation: modalPop 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes modalPop {
            from { opacity: 0; transform: scale(0.96) translateY(12px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }

        .modal-header {
            padding: 20px 24px;
            background: #fafafa;
            border-bottom: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .modal-title {
            font-size: 17px;
            font-weight: 800;
            color: var(--brand-dark);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .modal-close-btn {
            background: none;
            border: none;
            font-size: 22px;
            color: var(--text-muted);
            cursor: pointer;
            line-height: 1;
            transition: color 0.2s;
        }

        .modal-close-btn:hover {
            color: #dc2626;
        }

        .modal-body {
            padding: 24px;
            max-height: calc(85vh - 130px);
            overflow-y: auto;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-label {
            display: block;
            font-size: 12.5px;
            font-weight: 700;
            color: var(--text-heading);
            margin-bottom: 6px;
        }

        .form-control-custom {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-md);
            font-size: 13.5px;
            color: var(--text-heading);
            outline: none;
            box-sizing: border-box;
            background: #ffffff;
            transition: all 0.2s ease;
        }

        .form-control-custom:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .modal-footer {
            padding: 16px 24px;
            background: #fafafa;
            border-top: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
        }

        .btn-modal-cancel {
            background: #f1f5f9;
            color: var(--text-muted);
            border: none;
            padding: 9px 18px;
            border-radius: var(--radius-md);
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-modal-cancel:hover {
            background: #e2e8f0;
            color: var(--text-heading);
        }

        .btn-modal-submit {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #ffffff;
            border: none;
            padding: 9px 24px;
            border-radius: var(--radius-md);
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.25);
            transition: all 0.2s;
        }

        .btn-modal-submit:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(245, 158, 11, 0.35);
        }

        /* Alerts */
        .alert-box {
            padding: 12px 18px;
            border-radius: var(--radius-md);
            margin-bottom: 20px;
            font-size: 13.5px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success {
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .alert-error {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .empty-state {
            text-align: center;
            padding: 56px 20px;
            color: var(--text-muted);
        }

        .empty-state i {
            font-size: 46px;
            color: #cbd5e1;
            margin-bottom: 12px;
            display: block;
        }

        .calculated-days-hint {
            display: inline-block;
            font-size: 12px;
            color: #d97706;
            font-weight: 700;
            margin-top: 4px;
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
                            <i class="fa-solid fa-umbrella-beach" style="color: #f59e0b;"></i>
                            <span>Leave Management</span>
                        </h1>
                        <p class="page-subtitle">
                            Manage staff leave applications, approvals, and absence records for <strong><?php echo htmlspecialchars(!empty($institution->school_name) ? $institution->school_name : ($institution->branch_name ?: 'Branch')); ?></strong>
                        </p>
                    </div>
                    <button type="button" class="btn-top-add" onclick="openAddLeaveModal()">
                        <i class="fa-solid fa-plus"></i> Apply Leave
                    </button>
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
                        <i class="fa-solid fa-triangle-exclamation" style="font-size: 16px; color: #dc2626;"></i>
                        <span><?php echo htmlspecialchars($error); ?></span>
                    </div>
                <?php endif; ?>

                <?php
                $total_leaves = count($leaves ?? []);
                $approved_count = 0;
                $pending_count = 0;
                $total_leave_days = 0;
                foreach ($leaves as $l) {
                    if ($l->status === 'approved') {
                        $approved_count++;
                        $total_leave_days += intval($l->days);
                    } elseif ($l->status === 'pending') {
                        $pending_count++;
                    }
                }
                ?>

                <!-- KPI Metric Stats -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon stat-icon-amber">
                            <i class="fa-solid fa-calendar-days"></i>
                        </div>
                        <div>
                            <div class="stat-value"><?php echo $total_leaves; ?></div>
                            <div class="stat-label">Total Applications</div>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon stat-icon-blue">
                            <i class="fa-solid fa-clock-rotate-left"></i>
                        </div>
                        <div>
                            <div class="stat-value"><?php echo $pending_count; ?></div>
                            <div class="stat-label">Pending Reviews</div>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon stat-icon-emerald">
                            <i class="fa-solid fa-circle-check"></i>
                        </div>
                        <div>
                            <div class="stat-value"><?php echo $approved_count; ?></div>
                            <div class="stat-label">Approved Leaves</div>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon stat-icon-red">
                            <i class="fa-solid fa-person-walking-luggage"></i>
                        </div>
                        <div>
                            <div class="stat-value"><?php echo $total_leave_days; ?></div>
                            <div class="stat-label">Approved Days Total</div>
                        </div>
                    </div>
                </div>

                <!-- Main Leave Applications Table Card -->
                <div class="table-card">
                    <div class="table-card-header">
                        <h2 class="table-card-title">
                            <i class="fa-solid fa-list-check" style="color: #f59e0b;"></i>
                            Employee Leave Applications
                        </h2>
                        <div class="table-filters">
                            <input type="text" id="leaveSearch" class="filter-input" placeholder="Search employee, reason..." onkeyup="filterLeaveTable()" style="min-width: 220px;">
                            <select id="typeFilter" class="filter-select" onchange="filterLeaveTable()">
                                <option value="">All Leave Types</option>
                                <option value="Casual Leave">Casual Leave</option>
                                <option value="Medical Leave">Medical Leave</option>
                                <option value="Earned Leave">Earned Leave</option>
                                <option value="Maternity / Paternity">Maternity / Paternity</option>
                                <option value="Emergency Leave">Emergency Leave</option>
                            </select>
                            <select id="statusFilter" class="filter-select" onchange="filterLeaveTable()">
                                <option value="">All Statuses</option>
                                <option value="pending">Pending</option>
                                <option value="approved">Approved</option>
                                <option value="rejected">Rejected</option>
                            </select>
                        </div>
                    </div>

                    <div style="overflow-x: auto;">
                        <table class="custom-leave-table" id="leavesTable">
                            <thead>
                                <tr>
                                    <th>Staff Code</th>
                                    <th>Employee</th>
                                    <th>Department</th>
                                    <th>Leave Type</th>
                                    <th>Duration Range</th>
                                    <th style="text-align: center;">Days</th>
                                    <th>Reason</th>
                                    <th>Status</th>
                                    <th style="text-align: right;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($leaves)): ?>
                                    <?php foreach ($leaves as $l): ?>
                                        <tr data-status="<?php echo strtolower((string)($l->status ?? '')); ?>" data-type="<?php echo htmlspecialchars((string)($l->leave_type ?? '')); ?>">
                                            <td>
                                                <span style="font-weight: 800; color: #f59e0b;">#<?php echo htmlspecialchars($l->emp_code ?? $l->employee_id); ?></span>
                                            </td>
                                            <td>
                                                <div class="emp-meta">
                                                    <div class="emp-avatar">
                                                        <?php 
                                                            $initials = strtoupper(substr($l->first_name ?? 'E', 0, 1) . substr($l->last_name ?? '', 0, 1));
                                                            echo htmlspecialchars($initials ?: 'EM');
                                                        ?>
                                                    </div>
                                                    <div>
                                                        <div class="emp-name"><?php echo htmlspecialchars(trim(($l->first_name ?? '') . ' ' . ($l->last_name ?? ''))); ?></div>
                                                        <div class="emp-sub"><i class="fa-solid fa-phone" style="font-size: 10px; margin-right: 3px;"></i><?php echo htmlspecialchars($l->phone ?? 'N/A'); ?></div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span style="font-weight: 600; color: #475569;"><?php echo htmlspecialchars($l->department_name ?? 'General'); ?></span>
                                            </td>
                                            <td>
                                                <span class="badge-type"><?php echo htmlspecialchars((string)($l->leave_type ?? '')); ?></span>
                                            </td>
                                            <td>
                                                <div style="font-size: 13px; font-weight: 600; color: #1e293b;">
                                                    <?php echo date('d M, Y', strtotime($l->from_date)); ?> 
                                                    <span style="color: #94a3b8; font-weight: 400;">to</span> 
                                                    <?php echo date('d M, Y', strtotime($l->to_date)); ?>
                                                </div>
                                            </td>
                                            <td style="text-align: center;">
                                                <span class="days-badge">
                                                    <i class="fa-solid fa-calendar-check" style="font-size: 11px;"></i>
                                                    <?php echo $l->days; ?> Day(s)
                                                </span>
                                            </td>
                                            <td style="max-width: 220px;">
                                                <span style="color: #64748b; font-size: 12.5px; line-height: 1.4; display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="<?php echo htmlspecialchars($l->reason ?? ''); ?>">
                                                    <?php echo htmlspecialchars($l->reason ?: 'No explanation provided'); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if ($l->status === 'approved'): ?>
                                                    <span class="badge-status badge-approved"><i class="fa-solid fa-circle-check"></i> Approved</span>
                                                <?php elseif ($l->status === 'rejected'): ?>
                                                    <span class="badge-status badge-rejected"><i class="fa-solid fa-circle-xmark"></i> Rejected</span>
                                                <?php else: ?>
                                                    <span class="badge-status badge-pending"><i class="fa-solid fa-clock"></i> Pending</span>
                                                <?php endif; ?>
                                            </td>
                                            <td style="text-align: right;">
                                                <div class="action-btn-group">
                                                    <?php if ($l->status === 'pending'): ?>
                                                        <form method="POST" action="<?php echo site_url('institution/hr_leave'); ?>" style="display: inline-block;">
                                                            <input type="hidden" name="action" value="update_status">
                                                            <input type="hidden" name="id" value="<?php echo $l->id; ?>">
                                                            <input type="hidden" name="status" value="approved">
                                                            <button type="submit" class="btn-act btn-act-approve" title="Approve Leave Application">
                                                                <i class="fa-solid fa-check"></i>
                                                            </button>
                                                        </form>
                                                        <form method="POST" action="<?php echo site_url('institution/hr_leave'); ?>" style="display: inline-block;">
                                                            <input type="hidden" name="action" value="update_status">
                                                            <input type="hidden" name="id" value="<?php echo $l->id; ?>">
                                                            <input type="hidden" name="status" value="rejected">
                                                            <button type="submit" class="btn-act btn-act-reject" title="Reject Leave Application">
                                                                <i class="fa-solid fa-xmark"></i>
                                                            </button>
                                                        </form>
                                                    <?php endif; ?>

                                                    <form method="POST" action="<?php echo site_url('institution/hr_leave'); ?>" style="display: inline-block;" onsubmit="return confirm('Delete this leave application permanently?');">
                                                        <input type="hidden" name="action" value="delete">
                                                        <input type="hidden" name="id" value="<?php echo $l->id; ?>">
                                                        <button type="submit" class="btn-act btn-act-delete" title="Delete Leave Record">
                                                            <i class="fa-solid fa-trash-can"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="9">
                                            <div class="empty-state">
                                                <i class="fa-solid fa-umbrella-beach"></i>
                                                <h3 style="font-size: 15px; font-weight: 700; color: #475569; margin: 0 0 4px 0;">No Leave Applications Found</h3>
                                                <p style="font-size: 13px; color: #94a3b8; margin: 0;">Employee leave records and approved vacations will appear here.</p>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </main>
        <?php $this->load->view('institution/includes/footer'); ?>
    </div>

    <!-- Apply Leave Modal -->
    <div class="modal-overlay" id="leaveModal">
        <div class="modal-box">
            <form method="POST" action="<?php echo site_url('institution/hr_leave'); ?>">
                <input type="hidden" name="action" value="add">

                <div class="modal-header">
                    <h3 class="modal-title">
                        <i class="fa-solid fa-plus-circle" style="color: #f59e0b;"></i>
                        Apply for Employee Leave
                    </h3>
                    <button type="button" class="modal-close-btn" onclick="closeLeaveModal()">&times;</button>
                </div>

                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Select Employee <span style="color: #dc2626;">*</span></label>
                        <select name="employee_id" required class="form-control-custom">
                            <option value="">-- Choose Staff Member --</option>
                            <?php foreach ($employees as $e): ?>
                                <option value="<?php echo $e->id; ?>">
                                    <?php echo htmlspecialchars(trim($e->first_name . ' ' . $e->last_name) . ' (' . ($e->employee_id ?? $e->id) . ')'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-row form-group">
                        <div>
                            <label class="form-label">Leave Type <span style="color: #dc2626;">*</span></label>
                            <select name="leave_type" required class="form-control-custom">
                                <option value="Casual Leave">Casual Leave</option>
                                <option value="Medical Leave">Medical Leave</option>
                                <option value="Earned Leave">Earned Leave</option>
                                <option value="Maternity / Paternity">Maternity / Paternity</option>
                                <option value="Emergency Leave">Emergency Leave</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Initial Status</label>
                            <select name="status" class="form-control-custom">
                                <option value="pending">Pending</option>
                                <option value="approved">Approved</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-row form-group">
                        <div>
                            <label class="form-label">From Date <span style="color: #dc2626;">*</span></label>
                            <input type="date" name="from_date" id="modalFromDate" required class="form-control-custom" value="<?php echo date('Y-m-d'); ?>" onchange="calculateModalDays()">
                        </div>
                        <div>
                            <label class="form-label">To Date <span style="color: #dc2626;">*</span></label>
                            <input type="date" name="to_date" id="modalToDate" required class="form-control-custom" value="<?php echo date('Y-m-d'); ?>" onchange="calculateModalDays()">
                        </div>
                    </div>
                    <div style="margin-top: -8px; margin-bottom: 16px;">
                        <span id="calculatedDaysHint" class="calculated-days-hint"><i class="fa-solid fa-circle-info"></i> Calculated Duration: 1 Day</span>
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">Reason for Leave</label>
                        <textarea name="reason" rows="3" class="form-control-custom" placeholder="State reason, emergency explanation or medical notes..."></textarea>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-modal-cancel" onclick="closeLeaveModal()">Cancel</button>
                    <button type="submit" class="btn-modal-submit">Submit Application</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const leaveModal = document.getElementById('leaveModal');

        function openAddLeaveModal() {
            leaveModal.classList.add('active');
            calculateModalDays();
        }

        function closeLeaveModal() {
            leaveModal.classList.remove('active');
        }

        window.addEventListener('click', function(e) {
            if (e.target === leaveModal) {
                closeLeaveModal();
            }
        });

        function calculateModalDays() {
            const fromVal = document.getElementById('modalFromDate').value;
            const toVal = document.getElementById('modalToDate').value;
            const hint = document.getElementById('calculatedDaysHint');

            if (fromVal && toVal) {
                const d1 = new Date(fromVal);
                const d2 = new Date(toVal);
                if (d2 >= d1) {
                    const diffTime = Math.abs(d2 - d1);
                    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
                    hint.innerHTML = `<i class="fa-solid fa-circle-info"></i> Calculated Duration: <strong>${diffDays} Day(s)</strong>`;
                    hint.style.color = '#d97706';
                } else {
                    hint.innerHTML = `<i class="fa-solid fa-triangle-exclamation"></i> "To Date" cannot be earlier than "From Date"`;
                    hint.style.color = '#dc2626';
                }
            }
        }

        function filterLeaveTable() {
            const query = document.getElementById('leaveSearch').value.toLowerCase();
            const selectedStatus = document.getElementById('statusFilter').value.toLowerCase();
            const selectedType = document.getElementById('typeFilter').value;

            const rows = document.querySelectorAll('#leavesTable tbody tr');
            rows.forEach(row => {
                if (row.querySelector('.empty-state')) return;

                const text = row.innerText.toLowerCase();
                const status = (row.getAttribute('data-status') || '').toLowerCase();
                const type = (row.getAttribute('data-type') || '');

                const matchQuery = !query || text.includes(query);
                const matchStatus = !selectedStatus || status === selectedStatus;
                const matchType = !selectedType || type === selectedType;

                if (matchQuery && matchStatus && matchType) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }
    </script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const tbl = document.querySelector('table');
    if (!tbl) return;
    const subs = <?php echo json_encode($sub_suggestions ?? [], JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP); ?>;
    const bar = document.createElement('div');
    bar.style.cssText = 'background:#ecfdf5;border:1px solid #86efac;border-radius:10px;padding:10px 14px;margin-bottom:12px;font-size:12px;display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:8px;';
    bar.innerHTML = `<div><strong>Quotas:</strong> Casual 12d | Sick 14d | Annual 15d`
        + (subs.length ? ` &bull; <strong>Free Substitute Teachers Today:</strong> ${subs.join(', ')}` : '') + `</div>`
        + `<button type="button" id="lvBulkBtn" style="background:#059669;color:#fff;border:none;padding:5px 12px;border-radius:6px;font-weight:700;cursor:pointer;"><i class="fa-solid fa-check-double"></i> Bulk Approve Selected</button>`;
    tbl.parentNode.insertBefore(bar, tbl);
    const th = tbl.querySelector('thead tr');
    if (th) { const c = document.createElement('th'); c.innerHTML = '<input type="checkbox" id="lvAllChk">'; th.prepend(c); }
    tbl.querySelectorAll('tbody tr').forEach(tr => {
        const idInp = tr.querySelector('input[name="id"]');
        const td = document.createElement('td');
        td.innerHTML = idInp ? `<input type="checkbox" class="lv-chk" value="${idInp.value}">` : '';
        tr.prepend(td);
    });
    const all = document.getElementById('lvAllChk');
    if (all) all.onchange = () => document.querySelectorAll('.lv-chk').forEach(c => c.checked = all.checked);
    document.getElementById('lvBulkBtn').onclick = () => {
        const ids = Array.from(document.querySelectorAll('.lv-chk:checked')).map(c => c.value);
        if (!ids.length) { alert('Select at least one leave request.'); return; }
        const f = document.createElement('form'); f.method='POST'; f.action='<?php echo site_url("institution/hr_leave"); ?>';
        f.innerHTML = '<input type="hidden" name="action" value="bulk_approve">' + ids.map(i=>`<input type="hidden" name="leave_ids[]" value="${i}">`).join('');
        document.body.appendChild(f); f.submit();
    };
});
</script>
</body>
</html>
