<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Advance Salary', 'institution' => $institution)); ?>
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

        .custom-adv-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            text-align: left;
        }

        .custom-adv-table thead th {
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

        .custom-adv-table tbody tr {
            border-bottom: 1px solid #f1f5f9;
            transition: background 0.15s;
        }

        .custom-adv-table tbody tr:hover {
            background: #f8fafc;
        }

        .custom-adv-table tbody td {
            padding: 14px 18px;
            vertical-align: middle;
            color: var(--text-body);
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

        .badge-approved { background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; }
        .badge-pending { background: #fffbeb; color: #b45309; border: 1px solid #fde68a; }
        .badge-rejected { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; }

        .btn-status-toggle {
            padding: 5px 10px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            border: 1px solid transparent;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .btn-approve-action {
            background: #ecfdf5;
            color: #059669;
            border-color: #a7f3d0;
        }
        .btn-approve-action:hover {
            background: #059669;
            color: #ffffff;
        }

        .btn-reject-action {
            background: #fef2f2;
            color: #dc2626;
            border-color: #fecaca;
        }
        .btn-reject-action:hover {
            background: #dc2626;
            color: #ffffff;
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

        /* Modal Dialog */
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
            max-width: 540px;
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

        .form-label {
            font-size: 12px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 5px;
            display: block;
        }

        .form-control {
            width: 100%;
            padding: 9.5px 12px;
            border: 1.5px solid #cbd5e1;
            border-radius: 8px;
            font-size: 13.5px;
            color: #0f172a;
            outline: none;
            transition: all 0.2s;
            box-sizing: border-box;
            background: #ffffff;
        }

        .form-control:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
        }

        .btn-reset {
            background: #f1f5f9;
            color: #475569;
            border: 1px solid var(--border-soft);
            padding: 9px 16px;
            border-radius: var(--radius-md);
            font-weight: 700;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-reset:hover {
            background: #e2e8f0;
            color: #1e293b;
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
                            <i class="fa-solid fa-hand-holding-dollar" style="color: #f59e0b;"></i>
                            <span>Advance Salary Management</span>
                        </h1>
                        <p class="page-subtitle">
                            Manage staff salary advances, loan applications, and monthly deduction schedules for <strong><?php echo htmlspecialchars(!empty($institution->school_name) ? $institution->school_name : ($institution->branch_name ?: 'Branch')); ?></strong>
                        </p>
                    </div>
                    <button type="button" class="btn-top-add" onclick="openAddAdvanceModal()">
                        <i class="fa-solid fa-plus"></i> Request Advance Salary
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
                    <div class="alert-box" style="background:#fef2f2; color:#991b1b; border:1px solid #fecaca;">
                        <i class="fa-solid fa-triangle-exclamation" style="font-size: 16px; color: #dc2626;"></i>
                        <span><?php echo htmlspecialchars($error); ?></span>
                    </div>
                <?php endif; ?>

                <?php
                $total_advances = count($advances ?? []);
                $total_approved_amount = 0;
                $approved_count = 0;
                $pending_count = 0;
                foreach ($advances as $adv) {
                    if ($adv->status === 'approved') {
                        $approved_count++;
                        $total_approved_amount += floatval($adv->amount);
                    } elseif ($adv->status === 'pending') {
                        $pending_count++;
                    }
                }
                ?>

                <!-- KPI Metric Stats -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon stat-icon-amber">
                            <i class="fa-solid fa-file-invoice-dollar"></i>
                        </div>
                        <div>
                            <div class="stat-value"><?php echo $total_advances; ?></div>
                            <div class="stat-label">Total Requests</div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon stat-icon-emerald">
                            <i class="fa-solid fa-money-bill-wave"></i>
                        </div>
                        <div>
                            <div class="stat-value">৳ <?php echo number_format($total_approved_amount, 0); ?></div>
                            <div class="stat-label">Total Disbursed (Approved)</div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon stat-icon-blue">
                            <i class="fa-solid fa-circle-check"></i>
                        </div>
                        <div>
                            <div class="stat-value"><?php echo $approved_count; ?></div>
                            <div class="stat-label">Approved Requests</div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon stat-icon-red">
                            <i class="fa-solid fa-clock"></i>
                        </div>
                        <div>
                            <div class="stat-value"><?php echo $pending_count; ?></div>
                            <div class="stat-label">Pending Approval</div>
                        </div>
                    </div>
                </div>

                <!-- Table Card -->
                <div class="table-card">
                    <div class="table-card-header">
                        <div style="font-weight: 800; font-size: 15px; color: #0f172a; display: flex; align-items: center; gap: 10px;">
                            <span>Advance Salary Applications</span>
                            <span style="font-size: 12px; background: #f1f5f9; color: #475569; padding: 2px 10px; border-radius: 12px; font-weight: 800;">
                                <?php echo count($advances ?? []); ?> found
                            </span>
                        </div>
                        <div style="font-size: 12.5px; color: #64748b;">
                            Showing advance salary requests registered for this branch
                        </div>
                    </div>

                    <?php if (empty($advances)): ?>
                        <div class="empty-state">
                            <i class="fa-solid fa-hand-holding-dollar"></i>
                            <h3 style="font-size: 16px; font-weight: 800; color: #334155;">No Advance Salary Records Found</h3>
                            <p style="font-size: 13px; color: #64748b; margin-top: 4px;">Click the button below to submit a new advance salary application.</p>
                            <button type="button" class="btn-top-add" onclick="openAddAdvanceModal()" style="margin-top: 14px;">
                                <i class="fa-solid fa-plus"></i> Request Advance Salary
                            </button>
                        </div>
                    <?php else: ?>
                        <div style="overflow-x: auto;">
                            <table class="custom-adv-table">
                                <thead>
                                    <tr>
                                        <th>Staff ID</th>
                                        <th>Employee Name</th>
                                        <th>Department</th>
                                        <th>Advance Amount</th>
                                        <th>Request Date</th>
                                        <th>Deduct In</th>
                                        <th>Reason</th>
                                        <th>Status</th>
                                        <th style="text-align: right;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($advances as $adv): ?>
                                        <tr>
                                            <td>
                                                <span class="badge-code">
                                                    <?php echo htmlspecialchars($adv->emp_code ?? $adv->employee_id); ?>
                                                </span>
                                            </td>

                                            <td>
                                                <div style="font-weight: 800; color: #0f172a; font-size: 13.5px;">
                                                    <?php echo htmlspecialchars(trim(($adv->first_name ?? '') . ' ' . ($adv->last_name ?? ''))); ?>
                                                </div>
                                                <?php if (!empty($adv->phone)): ?>
                                                    <div style="font-size: 11.5px; color: #64748b; font-family: monospace;">
                                                        📞 <?php echo htmlspecialchars((string)($adv->phone ?? '')); ?>
                                                    </div>
                                                <?php endif; ?>
                                            </td>

                                            <td>
                                                <span style="font-weight: 700; color: #334155;">
                                                    <?php echo htmlspecialchars($adv->department_name ?? 'General'); ?>
                                                </span>
                                            </td>

                                            <td>
                                                <span style="font-weight: 900; color: #d97706; font-size: 14.5px;">
                                                    ৳ <?php echo number_format(floatval($adv->amount ?? 0), 2); ?>
                                                </span>
                                            </td>

                                            <td>
                                                <span style="font-weight: 600; color: #475569;">
                                                    <?php echo !empty($adv->request_date) ? date('d M Y', strtotime($adv->request_date)) : '-'; ?>
                                                </span>
                                            </td>

                                            <td>
                                                <div style="font-weight: 800; color: #0f172a;">
                                                    <?php echo htmlspecialchars($adv->deduct_month . ' ' . $adv->deduct_year); ?>
                                                </div>
                                                <span style="font-size: 11px; color: #64748b;">Payroll deduction</span>
                                            </td>

                                            <td>
                                                <span style="font-size: 12.5px; color: #475569; max-width: 180px; display: inline-block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" title="<?php echo htmlspecialchars($adv->reason ?? ''); ?>">
                                                    <?php echo htmlspecialchars($adv->reason ?: 'No reason stated'); ?>
                                                </span>
                                            </td>

                                            <td>
                                                <?php if ($adv->status === 'approved'): ?>
                                                    <span class="badge-status badge-approved">
                                                        <i class="fa-solid fa-circle-check" style="font-size: 9px;"></i> Approved
                                                    </span>
                                                <?php elseif ($adv->status === 'deducted'): ?>
                                                    <span class="badge-status" style="background:#eff6ff; color:#1d4ed8; border:1px solid #bfdbfe;">
                                                        <i class="fa-solid fa-file-invoice-dollar" style="font-size: 9px;"></i> Deducted
                                                    </span>
                                                <?php elseif ($adv->status === 'rejected'): ?>
                                                    <span class="badge-status badge-rejected">
                                                        <i class="fa-solid fa-circle-xmark" style="font-size: 9px;"></i> Rejected
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge-status badge-pending">
                                                        <i class="fa-solid fa-clock" style="font-size: 9px;"></i> Pending
                                                    </span>
                                                <?php endif; ?>
                                            </td>

                                            <td style="text-align: right;">
                                                <div style="display: flex; align-items: center; justify-content: flex-end; gap: 6px;">
                                                    <?php if ($adv->status === 'pending'): ?>
                                                        <form method="POST" action="<?php echo site_url('institution/hr_advance_salary'); ?>" style="display: inline; margin: 0;">
                                                            <input type="hidden" name="action" value="update_status">
                                                            <input type="hidden" name="id" value="<?php echo $adv->id; ?>">
                                                            <input type="hidden" name="status" value="approved">
                                                            <button type="submit" class="btn-status-toggle btn-approve-action" title="Approve Advance">
                                                                <i class="fa-solid fa-check"></i> Approve
                                                            </button>
                                                        </form>
                                                        <form method="POST" action="<?php echo site_url('institution/hr_advance_salary'); ?>" style="display: inline; margin: 0;">
                                                            <input type="hidden" name="action" value="update_status">
                                                            <input type="hidden" name="id" value="<?php echo $adv->id; ?>">
                                                            <input type="hidden" name="status" value="rejected">
                                                            <button type="submit" class="btn-status-toggle btn-reject-action" title="Reject Request">
                                                                <i class="fa-solid fa-xmark"></i> Reject
                                                            </button>
                                                        </form>
                                                    <?php endif; ?>

                                                    <form method="POST" action="<?php echo site_url('institution/hr_advance_salary'); ?>" style="display: inline; margin: 0;" onsubmit="return confirm('Are you sure you want to delete this advance record?');">
                                                        <input type="hidden" name="action" value="delete">
                                                        <input type="hidden" name="id" value="<?php echo $adv->id; ?>">
                                                        <button type="submit" class="btn-action-del" title="Delete Record">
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

    <!-- Request Advance Salary Modal -->
    <div id="advanceModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <div style="width: 36px; height: 36px; border-radius: 10px; background: #fffbeb; color: #d97706; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                        <i class="fa-solid fa-hand-holding-dollar"></i>
                    </div>
                    <div>
                        <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0;">Request Advance Salary</h3>
                        <p style="font-size: 12px; color: #64748b; margin: 2px 0 0 0;">Create a salary advance or staff loan entry</p>
                    </div>
                </div>
                <button type="button" onclick="closeAdvanceModal()" style="background: none; border: none; font-size: 18px; color: #94a3b8; cursor: pointer;">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            
            <form method="POST" action="<?php echo site_url('institution/hr_advance_salary'); ?>" style="margin: 0;">
                <input type="hidden" name="action" value="add">

                <div class="modal-body" style="display: flex; flex-direction: column; gap: 14px;">
                    <div>
                        <label class="form-label">Select Employee *</label>
                        <select name="employee_id" required class="form-control" style="font-weight: 600;">
                            <option value="">-- Choose Staff Member --</option>
                            <?php foreach ($employees as $e): ?>
                                <option value="<?php echo $e->id; ?>">
                                    <?php echo htmlspecialchars(trim($e->first_name . ' ' . $e->last_name) . ' (' . ($e->employee_id ?? $e->id) . ')'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                        <div>
                            <label class="form-label">Advance Amount (৳) *</label>
                            <input type="number" step="0.01" name="amount" required class="form-control" placeholder="e.g. 5000" style="font-weight: 700; color: #d97706;">
                        </div>
                        <div>
                            <label class="form-label">Request Date *</label>
                            <input type="date" name="request_date" required class="form-control" value="<?php echo date('Y-m-d'); ?>" style="font-weight: 600;">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                        <div>
                            <label class="form-label">Deduction Month *</label>
                            <select name="deduct_month" required class="form-control" style="font-weight: 600;">
                                <?php 
                                $months = array('January','February','March','April','May','June','July','August','September','October','November','December');
                                foreach ($months as $m): ?>
                                    <option value="<?php echo $m; ?>" <?php echo ($m === date('F')) ? 'selected' : ''; ?>><?php echo $m; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Deduction Year *</label>
                            <input type="text" name="deduct_year" required class="form-control" value="<?php echo date('Y'); ?>" style="font-weight: 600;">
                        </div>
                    </div>

                    <div>
                        <label class="form-label">Approval Status</label>
                        <select name="status" class="form-control" style="font-weight: 700;">
                            <option value="pending">Pending</option>
                            <option value="approved">Approved</option>
                        </select>
                    </div>

                    <div>
                        <label class="form-label">Reason / Explanation (Optional)</label>
                        <textarea name="reason" rows="3" class="form-control" placeholder="Explain the requirement for advance salary..." style="resize: vertical;"></textarea>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" onclick="closeAdvanceModal()" class="btn-reset">Cancel</button>
                    <button type="submit" class="btn-top-add" style="padding: 9px 20px; font-size: 13px;">
                        <i class="fa-solid fa-check"></i> Submit Request
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openAddAdvanceModal() {
            document.getElementById('advanceModal').classList.add('active');
        }

        function closeAdvanceModal() {
            document.getElementById('advanceModal').classList.remove('active');
        }

        window.addEventListener('click', function(e) {
            const modal = document.getElementById('advanceModal');
            if (e.target === modal) closeAdvanceModal();
        });
    </script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const amt = document.querySelector('input[name="amount"]');
    if (amt) {
        const div = document.createElement('div');
        div.style.cssText = 'margin-top:8px;';
        div.innerHTML = '<label style="display:block;font-size:12px;font-weight:700;margin-bottom:4px;">Installment Plan (Months — Auto deduct in Payroll)</label>'
            + '<select name="installments" style="width:100%;padding:8px 10px;border:1px solid #cbd5e1;border-radius:8px;">'
            + '<option value="1">1 Month (Full deduct)</option><option value="2">2 Monthly Installments</option><option value="3">3 Monthly Installments</option><option value="6">6 Monthly Installments</option><option value="12">12 Monthly Installments</option>'
            + '</select>';
        amt.parentNode.insertAdjacentElement('afterend', div);
    }
});
</script>
</body>
</html>
