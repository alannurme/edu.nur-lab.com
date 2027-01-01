<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Payroll Management', 'institution' => $institution)); ?>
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
            flex: 1 1 180px;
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

        .custom-payroll-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            text-align: left;
        }

        .custom-payroll-table thead th {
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

        .custom-payroll-table tbody tr {
            border-bottom: 1px solid #f1f5f9;
            transition: background 0.15s;
        }

        .custom-payroll-table tbody tr:hover {
            background: #f8fafc;
        }

        .custom-payroll-table tbody td {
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

        .badge-paid { background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; }
        .badge-unpaid { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; }
        .badge-partial { background: #fffbeb; color: #b45309; border: 1px solid #fde68a; }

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

        .btn-pay-action {
            background: #ecfdf5;
            color: #059669;
            border-color: #a7f3d0;
        }
        .btn-pay-action:hover {
            background: #059669;
            color: #ffffff;
        }

        .btn-unpay-action {
            background: #f1f5f9;
            color: #475569;
            border-color: #cbd5e1;
        }
        .btn-unpay-action:hover {
            background: #e2e8f0;
            color: #0f172a;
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
            max-width: 580px;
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
        .alert-error { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }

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
                            <i class="fa-solid fa-money-check-dollar" style="color: #f59e0b;"></i>
                            <span>Payroll & Salary Management</span>
                        </h1>
                        <p class="page-subtitle">
                            Generate employee salary slips and track disbursement records for <strong><?php echo htmlspecialchars(!empty($institution->school_name) ? $institution->school_name : ($institution->branch_name ?: 'Branch')); ?></strong>
                        </p>
                    </div>
                    <button type="button" class="btn-top-add" onclick="openPayrollModal()">
                        <i class="fa-solid fa-plus"></i> Generate Salary Slip
                    </button>
                </div>

                <!-- Alert Messages -->
                <?php if (!empty($success)): ?>
                    <div class="alert-box alert-success">
                        <i class="fa-solid fa-circle-check" style="font-size: 16px;"></i>
                        <span><?php echo htmlspecialchars($success); ?></span>
                    </div>
                <?php endif; ?>

                <?php if (!empty($error)): ?>
                    <div class="alert-box alert-error">
                        <i class="fa-solid fa-circle-exclamation" style="font-size: 16px;"></i>
                        <span><?php echo htmlspecialchars($error); ?></span>
                    </div>
                <?php endif; ?>

                <?php
                $total_slips = count($payrolls ?? []);
                $total_disbursed = 0;
                $paid_count = 0;
                $unpaid_count = 0;
                foreach ($payrolls as $p) {
                    if ($p->payment_status === 'paid') {
                        $paid_count++;
                        $total_disbursed += floatval($p->net_salary);
                    } else {
                        $unpaid_count++;
                    }
                }
                ?>

                <!-- KPI Metric Stats -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon stat-icon-amber">
                            <i class="fa-solid fa-receipt"></i>
                        </div>
                        <div>
                            <div class="stat-value"><?php echo $total_slips; ?></div>
                            <div class="stat-label">Salary Slips Generated</div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon stat-icon-emerald">
                            <i class="fa-solid fa-hand-holding-dollar"></i>
                        </div>
                        <div>
                            <div class="stat-value">৳ <?php echo number_format($total_disbursed, 0); ?></div>
                            <div class="stat-label">Total Disbursed (Paid)</div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon stat-icon-blue">
                            <i class="fa-solid fa-circle-check"></i>
                        </div>
                        <div>
                            <div class="stat-value"><?php echo $paid_count; ?></div>
                            <div class="stat-label">Completed Payments</div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon stat-icon-red">
                            <i class="fa-solid fa-clock-rotate-left"></i>
                        </div>
                        <div>
                            <div class="stat-value"><?php echo $unpaid_count; ?></div>
                            <div class="stat-label">Pending / Unpaid Slips</div>
                        </div>
                    </div>
                </div>

                <!-- Filter Panel -->
                <div class="filter-panel-card">
                    <form action="<?php echo site_url('institution/hr_payroll'); ?>" method="GET" class="filter-grid">
                        <div class="filter-col">
                            <label class="form-label">Month</label>
                            <select name="month" class="form-control">
                                <option value="">All Months</option>
                                <?php 
                                $months = array('January','February','March','April','May','June','July','August','September','October','November','December');
                                foreach ($months as $m): ?>
                                    <option value="<?php echo $m; ?>" <?php echo ($month === $m) ? 'selected' : ''; ?>><?php echo $m; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="filter-col">
                            <label class="form-label">Year</label>
                            <select name="year" class="form-control">
                                <option value="">All Years</option>
                                <?php for ($y = date('Y'); $y >= date('Y')-3; $y--): ?>
                                    <option value="<?php echo $y; ?>" <?php echo ($year == $y) ? 'selected' : ''; ?>><?php echo $y; ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>

                        <div class="filter-col">
                            <label class="form-label">Department</label>
                            <select name="department_id" class="form-control">
                                <option value="">All Departments</option>
                                <?php foreach ($departments as $d): ?>
                                    <option value="<?php echo $d->id; ?>" <?php echo ($dept_id == $d->id) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars((string)($d->name ?? '')); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div style="display: flex; gap: 8px;">
                            <button type="submit" class="btn-filter">
                                <i class="fa-solid fa-filter"></i> Filter
                            </button>
                            <?php if (!empty($month) || !empty($year) || !empty($dept_id)): ?>
                                <a href="<?php echo site_url('institution/hr_payroll'); ?>" class="btn-reset">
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
                            <span>Payroll Disbursement Records</span>
                            <span style="font-size: 12px; background: #f1f5f9; color: #475569; padding: 2px 10px; border-radius: 12px; font-weight: 800;">
                                <?php echo count($payrolls ?? []); ?> found
                            </span>
                        </div>
                        <div style="font-size: 12.5px; color: #64748b;">
                            Showing monthly salary slips
                        </div>
                    </div>

                    <?php if (empty($payrolls)): ?>
                        <div class="empty-state">
                            <i class="fa-solid fa-money-check-dollar"></i>
                            <h3 style="font-size: 16px; font-weight: 800; color: #334155;">No Payroll Records Found</h3>
                            <p style="font-size: 13px; color: #64748b; margin-top: 4px;">Click the button below to generate your first salary slip.</p>
                            <button type="button" class="btn-top-add" onclick="openPayrollModal()" style="margin-top: 14px;">
                                <i class="fa-solid fa-plus"></i> Generate Salary Slip
                            </button>
                        </div>
                    <?php else: ?>
                        <div style="overflow-x: auto;">
                            <table class="custom-payroll-table">
                                <thead>
                                    <tr>
                                        <th>Staff ID</th>
                                        <th>Employee Name</th>
                                        <th>Department / Role</th>
                                        <th>Salary Month</th>
                                        <th>Basic Salary</th>
                                        <th>Allowance</th>
                                        <th>Deduction</th>
                                        <th>Net Payable</th>
                                        <th>Status</th>
                                        <th style="text-align: right;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($payrolls as $p): ?>
                                        <tr>
                                            <td>
                                                <span class="badge-code">
                                                    <?php echo htmlspecialchars($p->emp_code ?? $p->employee_id); ?>
                                                </span>
                                            </td>

                                            <td>
                                                <div style="font-weight: 800; color: #0f172a; font-size: 13.5px;">
                                                    <?php echo htmlspecialchars(trim(($p->first_name ?? '') . ' ' . ($p->last_name ?? ''))); ?>
                                                </div>
                                                <?php if (!empty($p->phone)): ?>
                                                    <div style="font-size: 11.5px; color: #64748b; font-family: monospace;">
                                                        📞 <?php echo htmlspecialchars((string)($p->phone ?? '')); ?>
                                                    </div>
                                                <?php endif; ?>
                                            </td>

                                            <td>
                                                <div style="font-weight: 700; color: #1e293b;"><?php echo htmlspecialchars($p->department_name ?? 'General'); ?></div>
                                                <div style="font-size: 11.5px; color: #64748b;"><?php echo htmlspecialchars($p->designation_name ?? 'Staff'); ?></div>
                                            </td>

                                            <td>
                                                <div style="font-weight: 800; color: #0f172a;">
                                                    <?php echo htmlspecialchars($p->month . ' ' . $p->year); ?>
                                                </div>
                                                <?php if (!empty($p->payment_method)): ?>
                                                    <span style="font-size: 11px; background: #f1f5f9; color: #475569; padding: 1.5px 6px; border-radius: 4px; font-weight: 600;">
                                                        <?php echo htmlspecialchars((string)($p->payment_method ?? '')); ?>
                                                    </span>
                                                <?php endif; ?>
                                            </td>

                                            <td>
                                                <span style="font-weight: 700; color: #334155;">৳ <?php echo number_format(floatval($p->basic_salary ?? 0), 2); ?></span>
                                            </td>

                                            <td>
                                                <span style="font-weight: 700; color: #059669;">+ ৳ <?php echo number_format(floatval($p->allowance ?? 0), 2); ?></span>
                                            </td>

                                            <td>
                                                <span style="font-weight: 700; color: #dc2626;">- ৳ <?php echo number_format(floatval($p->deduction ?? 0), 2); ?></span>
                                            </td>

                                            <td>
                                                <span style="font-weight: 900; color: #0f172a; font-size: 14.5px;">
                                                    ৳ <?php echo number_format(floatval($p->net_salary ?? 0), 2); ?>
                                                </span>
                                            </td>

                                            <td>
                                                <?php if ($p->payment_status === 'paid'): ?>
                                                    <span class="badge-status badge-paid">
                                                        <i class="fa-solid fa-circle-check" style="font-size: 9px;"></i> Paid
                                                    </span>
                                                <?php elseif ($p->payment_status === 'partial'): ?>
                                                    <span class="badge-status badge-partial">
                                                        <i class="fa-solid fa-hourglass-half" style="font-size: 9px;"></i> Partial
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge-status badge-unpaid">
                                                        <i class="fa-solid fa-circle-exclamation" style="font-size: 9px;"></i> Unpaid
                                                    </span>
                                                <?php endif; ?>
                                            </td>

                                            <td style="text-align: right;">
                                                <div style="display: flex; align-items: center; justify-content: flex-end; gap: 6px;">
                                                    <?php if ($p->payment_status !== 'paid'): ?>
                                                        <form method="POST" action="<?php echo site_url('institution/hr_payroll'); ?>" style="display: inline; margin: 0;">
                                                            <input type="hidden" name="action" value="pay_status">
                                                            <input type="hidden" name="id" value="<?php echo $p->id; ?>">
                                                            <input type="hidden" name="status" value="paid">
                                                            <button type="submit" class="btn-status-toggle btn-pay-action" title="Mark as Paid">
                                                                <i class="fa-solid fa-check"></i> Pay
                                                            </button>
                                                        </form>
                                                    <?php else: ?>
                                                        <form method="POST" action="<?php echo site_url('institution/hr_payroll'); ?>" style="display: inline; margin: 0;">
                                                            <input type="hidden" name="action" value="pay_status">
                                                            <input type="hidden" name="id" value="<?php echo $p->id; ?>">
                                                            <input type="hidden" name="status" value="unpaid">
                                                            <button type="submit" class="btn-status-toggle btn-unpay-action" title="Revert to Unpaid">
                                                                <i class="fa-solid fa-rotate-left"></i> Revert
                                                            </button>
                                                        </form>
                                                    <?php endif; ?>

                                                    <form method="POST" action="<?php echo site_url('institution/hr_payroll'); ?>" style="display: inline; margin: 0;" onsubmit="return confirm('Are you sure you want to delete this payroll record?');">
                                                        <input type="hidden" name="action" value="delete">
                                                        <input type="hidden" name="id" value="<?php echo $p->id; ?>">
                                                        <button type="submit" class="btn-action-del" title="Delete Payroll">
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

    <!-- Generate Salary Slip Modal -->
    <div id="payrollModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <div style="width: 36px; height: 36px; border-radius: 10px; background: #fffbeb; color: #d97706; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                        <i class="fa-solid fa-receipt"></i>
                    </div>
                    <div>
                        <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0;">Generate Salary Slip</h3>
                        <p style="font-size: 12px; color: #64748b; margin: 2px 0 0 0;">Create monthly salary disbursement for staff</p>
                    </div>
                </div>
                <button type="button" onclick="closePayrollModal()" style="background: none; border: none; font-size: 18px; color: #94a3b8; cursor: pointer;">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            
            <form method="POST" action="<?php echo site_url('institution/hr_payroll'); ?>" style="margin: 0;">
                <input type="hidden" name="action" value="add">

                <div class="modal-body" style="display: flex; flex-direction: column; gap: 14px;">
                    <div>
                        <label class="form-label" style="text-transform: none; font-size: 12px;">Select Employee *</label>
                        <select name="employee_id" id="modalEmpSelect" required class="form-control" onchange="updateSalaryField()" style="font-weight: 600;">
                            <option value="">-- Choose Staff Member --</option>
                            <?php foreach ($employees as $e): ?>
                                <option value="<?php echo $e->id; ?>" data-salary="<?php echo $e->basic_salary ?? 0; ?>">
                                    <?php echo htmlspecialchars(trim($e->first_name . ' ' . $e->last_name) . ' (' . ($e->employee_id ?? $e->id) . ')'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                        <div>
                            <label class="form-label" style="text-transform: none; font-size: 12px;">Month *</label>
                            <select name="month" required class="form-control" style="font-weight: 600;">
                                <?php foreach ($months as $m): ?>
                                    <option value="<?php echo $m; ?>" <?php echo ($m === date('F')) ? 'selected' : ''; ?>><?php echo $m; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="form-label" style="text-transform: none; font-size: 12px;">Year *</label>
                            <input type="text" name="year" required class="form-control" value="<?php echo date('Y'); ?>" style="font-weight: 600;">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 12px;">
                        <div>
                            <label class="form-label" style="text-transform: none; font-size: 12px;">Basic Salary *</label>
                            <input type="number" step="0.01" name="basic_salary" id="modalBasicSalary" required class="form-control" value="0.00" oninput="calculateNet()" style="font-weight: 700;">
                        </div>
                        <div>
                            <label class="form-label" style="text-transform: none; font-size: 12px;">Allowance</label>
                            <input type="number" step="0.01" name="allowance" id="modalAllowance" class="form-control" value="0.00" oninput="calculateNet()" style="color: #059669; font-weight: 700;">
                        </div>
                        <div>
                            <label class="form-label" style="text-transform: none; font-size: 12px;">Deduction</label>
                            <input type="number" step="0.01" name="deduction" id="modalDeduction" class="form-control" value="0.00" oninput="calculateNet()" style="color: #dc2626; font-weight: 700;">
                        </div>
                    </div>

                    <div style="background: #f8fafc; border: 1.5px dashed #cbd5e1; border-radius: 10px; padding: 12px 16px; display: flex; justify-content: space-between; align-items: center;">
                        <span style="font-weight: 700; color: #475569; font-size: 13px;">Calculated Net Salary:</span>
                        <span id="calculatedNet" style="font-size: 18px; font-weight: 900; color: #0f172a;">৳ 0.00</span>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                        <div>
                            <label class="form-label" style="text-transform: none; font-size: 12px;">Payment Method</label>
                            <select name="payment_method" class="form-control" style="font-weight: 600;">
                                <option value="Bank Transfer">Bank Transfer</option>
                                <option value="Cash">Cash</option>
                                <option value="Cheque">Cheque</option>
                                <option value="bKash / Nagad">bKash / Nagad</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label" style="text-transform: none; font-size: 12px;">Payment Status</label>
                            <select name="payment_status" class="form-control" style="font-weight: 700;">
                                <option value="unpaid" selected>Unpaid</option>
                                <option value="paid">Paid</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="form-label" style="text-transform: none; font-size: 12px;">Note / Remarks (Optional)</label>
                        <input type="text" name="note" class="form-control" placeholder="Optional reference note">
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" onclick="closePayrollModal()" class="btn-reset">Cancel</button>
                    <button type="submit" class="btn-top-add" style="padding: 9px 20px; font-size: 13px;">
                        <i class="fa-solid fa-check"></i> Process Salary
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openPayrollModal() {
            document.getElementById('payrollModal').classList.add('active');
        }

        function closePayrollModal() {
            document.getElementById('payrollModal').classList.remove('active');
        }

        function updateSalaryField() {
            const sel = document.getElementById('modalEmpSelect');
            const opt = sel.options[sel.selectedIndex];
            const salary = opt.getAttribute('data-salary') || 0;
            document.getElementById('modalBasicSalary').value = parseFloat(salary).toFixed(2);
            calculateNet();
        }

        function calculateNet() {
            const basic = parseFloat(document.getElementById('modalBasicSalary').value) || 0;
            const allow = parseFloat(document.getElementById('modalAllowance').value) || 0;
            const ded   = parseFloat(document.getElementById('modalDeduction').value) || 0;
            const net   = basic + allow - ded;
            document.getElementById('calculatedNet').innerText = '৳ ' + net.toLocaleString('en-US', {minimumFractionDigits: 2});
        }

        window.addEventListener('click', function(e) {
            const modal = document.getElementById('payrollModal');
            if (e.target === modal) closePayrollModal();
        });
    </script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const hdr = document.querySelector('.content-container, main, .page-header-wrap');
    if (!hdr) return;
    const des = <?php echo json_encode(array_map(function($d){ return array('id'=>intval($d->id),'name'=>$d->name); }, $designations ?? []), JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP); ?>;
    const panel = document.createElement('form');
    panel.method = 'POST';
    panel.action = '<?php echo site_url("institution/hr_payroll"); ?>';
    panel.style.cssText = 'background:#fffbeb;border:1.5px solid #fde68a;border-radius:12px;padding:12px 16px;margin-bottom:18px;display:flex;flex-wrap:wrap;gap:8px;align-items:center;font-size:12px;';
    panel.innerHTML = `<input type="hidden" name="action" value="bulk_generate">
        <strong style="color:#92400e;"><i class="fa-solid fa-bolt"></i> Bulk Generate Payroll:</strong>
        <select name="month" style="padding:5px 8px;border:1px solid #cbd5e1;border-radius:6px;"><?php foreach(array('January','February','March','April','May','June','July','August','September','October','November','December') as $mn){ echo '<option '.($mn===date('F')?'selected':'').'>'.$mn.'</option>'; } ?></select>
        <input type="number" name="year" value="<?php echo date('Y'); ?>" style="width:76px;padding:5px 8px;border:1px solid #cbd5e1;border-radius:6px;">
        <select name="designation_id" style="padding:5px 8px;border:1px solid #cbd5e1;border-radius:6px;"><option value="">All Designations</option>${des.map(d=>`<option value="${d.id}">${d.name}</option>`).join('')}</select>
        <input type="number" step="0.01" name="default_basic" placeholder="Basic Salary (optional)" style="width:140px;padding:5px 8px;border:1px solid #cbd5e1;border-radius:6px;">
        <input type="number" step="0.01" name="default_allowance" placeholder="Allowance" value="0" style="width:90px;padding:5px 8px;border:1px solid #cbd5e1;border-radius:6px;">
        <label style="display:inline-flex;align-items:center;gap:4px;"><input type="checkbox" name="auto_deduct_adv" value="1" checked> Auto Advance</label>
        <label style="display:inline-flex;align-items:center;gap:4px;"><input type="checkbox" name="auto_deduct_att" value="1" checked> Auto Absent</label>
        <button type="submit" style="background:#d97706;color:#fff;border:none;padding:6px 12px;border-radius:6px;font-weight:700;cursor:pointer;">Generate All</button>
        <button type="button" onclick="window.print()" style="background:#2563eb;color:#fff;border:none;padding:6px 12px;border-radius:6px;font-weight:700;cursor:pointer;margin-left:auto;"><i class="fa-solid fa-print"></i> Print Bank/Cash Sheet</button>`;
    const firstCard = document.querySelector('.stats-grid, .content-card, table');
    if (firstCard) firstCard.parentNode.insertBefore(panel, firstCard);
});
</script>
</body>
</html>
