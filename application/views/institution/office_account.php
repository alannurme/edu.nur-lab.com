<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Office Accounts - Operational Ledgers', 'institution' => $institution)); ?>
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

        .btn-compose-primary {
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
            box-shadow: 0 4px 14px rgba(245, 158, 11, 0.25);
            transition: all 0.2s ease;
            text-decoration: none;
        }

        .btn-compose-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(245, 158, 11, 0.35);
            color: #ffffff;
        }

        /* KPI Metric Cards */
        .kpi-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .kpi-card {
            background: var(--card-bg);
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-lg);
            padding: 18px 20px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: var(--shadow-card);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .kpi-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-hover);
        }

        .kpi-icon-wrap {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .kpi-metric-info {
            flex: 1;
        }

        .kpi-label {
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-muted);
            margin-bottom: 4px;
        }

        .kpi-value {
            font-size: 22px;
            font-weight: 800;
            color: var(--brand-dark);
            line-height: 1.1;
        }

        /* Dual Workspace Split */
        .workspace-split {
            display: grid;
            grid-template-columns: 380px 1fr;
            gap: 24px;
            align-items: start;
        }

        @media (max-width: 1024px) {
            .workspace-split {
                grid-template-columns: 1fr;
            }
        }

        /* Card Container */
        .dashboard-card {
            background: var(--card-bg);
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-card);
            overflow: hidden;
        }

        .card-header-clean {
            padding: 18px 22px;
            border-bottom: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            background: #ffffff;
        }

        .card-header-clean h3 {
            font-size: 15px;
            font-weight: 700;
            color: var(--text-heading);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-body-padded {
            padding: 22px;
        }

        /* Form Controls */
        .form-group-custom {
            margin-bottom: 16px;
        }

        .form-group-custom label {
            display: block;
            font-size: 12.5px;
            font-weight: 700;
            color: var(--text-heading);
            margin-bottom: 6px;
        }

        .form-group-custom label .req {
            color: #ef4444;
            margin-left: 2px;
        }

        .form-control-custom {
            width: 100%;
            padding: 10px 14px;
            border-radius: 8px;
            border: 1px solid var(--border-soft);
            background: #ffffff;
            color: var(--text-heading);
            font-size: 13.5px;
            transition: all 0.2s ease;
            box-sizing: border-box;
            outline: none;
        }

        .form-control-custom:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
        }

        .form-hint {
            font-size: 11.5px;
            color: var(--text-muted);
            margin-top: 4px;
        }

        .btn-submit-block {
            width: 100%;
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #ffffff;
            border: none;
            padding: 12px 18px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.25);
            transition: all 0.2s ease;
            margin-top: 10px;
        }

        .btn-submit-block:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(245, 158, 11, 0.35);
        }

        /* Table Styling */
        .table-toolbar {
            padding: 14px 22px;
            border-bottom: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            background: #fafbfc;
            flex-wrap: wrap;
        }

        .search-box-custom {
            position: relative;
            max-width: 320px;
            width: 100%;
        }

        .search-box-custom input {
            width: 100%;
            padding: 9px 14px 9px 36px;
            border-radius: 8px;
            border: 1px solid var(--border-soft);
            font-size: 13px;
            background: #ffffff;
            box-sizing: border-box;
            outline: none;
        }

        .search-box-custom input:focus {
            border-color: var(--brand-primary);
        }

        .search-box-custom i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 13px;
        }

        .custom-data-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            text-align: left;
        }

        .custom-data-table th {
            background: #f8fafc;
            padding: 12px 18px;
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-muted);
            border-bottom: 1px solid var(--border-soft);
        }

        .custom-data-table td {
            padding: 14px 18px;
            font-size: 13px;
            border-bottom: 1px solid var(--border-soft);
            vertical-align: middle;
            color: var(--text-heading);
        }

        .custom-data-table tr:last-child td {
            border-bottom: none;
        }

        .custom-data-table tbody tr:hover td {
            background-color: #fafbfc;
        }

        /* Badges */
        .badge-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .badge-active {
            background: #ecfdf5;
            color: #059669;
            border: 1px solid #a7f3d0;
        }

        .badge-inactive {
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
        }

        .badge-type-pill {
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .badge-type-bank {
            background: #eff6ff;
            color: #2563eb;
            border: 1px solid #bfdbfe;
        }

        .badge-type-cash {
            background: #f0fdf4;
            color: #16a34a;
            border: 1px solid #bbf7d0;
        }

        .badge-type-mfs {
            background: #fdf2f8;
            color: #db2777;
            border: 1px solid #fbcfe8;
        }

        .account-number-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-family: monospace;
            background: #f1f5f9;
            padding: 2px 8px;
            border-radius: 5px;
            font-size: 12px;
            color: #334155;
            font-weight: 600;
        }

        .account-meta-sub {
            font-size: 11.5px;
            color: var(--text-muted);
            margin-top: 2px;
        }

        /* Action Buttons */
        .btn-tbl-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--border-soft);
            background: #ffffff;
            color: var(--text-body);
            cursor: pointer;
            transition: all 0.2s ease;
            font-size: 12px;
        }

        .btn-tbl-icon:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
            color: var(--brand-dark);
        }

        .btn-tbl-icon.delete:hover {
            background: #fef2f2;
            border-color: #fca5a5;
            color: #dc2626;
        }

        /* Alert Banners */
        .alert-banner {
            border-radius: var(--radius-md);
            padding: 14px 18px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 13.5px;
            font-weight: 600;
        }

        .alert-banner.success {
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .alert-banner.error {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }
    </style>
</head>
<body class="dashboard-body">

<div class="app-layout">
    <?php $this->load->view('institution/includes/sidebar', array('institution' => $institution)); ?>
    
    <div class="main-content-wrapper">
        <?php $this->load->view('institution/includes/header', array('institution' => $institution)); ?>

        <div class="page-content" style="padding: 28px;">
            
            <!-- Breadcrumb & Top Page Header -->
            <div class="page-header-wrap">
                <div>
                    <h1 class="page-title">
                        <span style="display:inline-flex; align-items:center; justify-content:center; width:40px; height:40px; border-radius:10px; background:linear-gradient(135deg, #fef3c7, #fed7aa); color:#d97706;">
                            <i class="fa-solid fa-building-columns"></i>
                        </span>
                        Office Accounts
                    </h1>
                    <p class="page-subtitle">Manage campus operational bank accounts, petty cash drawers, and mobile wallets</p>
                </div>
                <div class="header-actions">
                    <a href="<?php echo site_url('institution/office_deposit'); ?>" class="btn-action-outline">
                        <i class="fa-solid fa-arrow-down" style="color: #10b981;"></i> New Deposit
                    </a>
                    <a href="<?php echo site_url('institution/office_expense'); ?>" class="btn-action-outline">
                        <i class="fa-solid fa-arrow-up" style="color: #ef4444;"></i> New Expense
                    </a>
                    <a href="<?php echo site_url('institution/office_transactions'); ?>" class="btn-action-outline">
                        <i class="fa-solid fa-list-check"></i> Transactions
                    </a>
                </div>
            </div>

            <!-- Alerts -->
            <?php if (!empty($success)): ?>
                <div class="alert-banner success">
                    <i class="fa-solid fa-circle-check" style="font-size: 16px;"></i>
                    <span><?php echo $success; ?></span>
                </div>
            <?php endif; ?>
            <?php if (!empty($error)): ?>
                <div class="alert-banner error">
                    <i class="fa-solid fa-circle-exclamation" style="font-size: 16px;"></i>
                    <span><?php echo $error; ?></span>
                </div>
            <?php endif; ?>

            <?php
            // Calculate KPI aggregates
            $total_accounts = !empty($accounts) ? count($accounts) : 0;
            $active_accounts = 0;
            $total_current_balance = 0.00;
            $total_opening_balance = 0.00;

            if (!empty($accounts)) {
                foreach ($accounts as $acc) {
                    if ($acc->status === 'active') {
                        $active_accounts++;
                    }
                    $total_current_balance += floatval($acc->current_balance ?? 0);
                    $total_opening_balance += floatval($acc->opening_balance ?? 0);
                }
            }
            ?>

            <!-- KPI Metric Summary Row -->
            <div class="kpi-row">
                <div class="kpi-card">
                    <div class="kpi-icon-wrap" style="background: #eff6ff; color: #2563eb;">
                        <i class="fa-solid fa-wallet"></i>
                    </div>
                    <div class="kpi-metric-info">
                        <div class="kpi-label">Total Accounts</div>
                        <div class="kpi-value"><?php echo $total_accounts; ?></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap" style="background: #ecfdf5; color: #059669;">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <div class="kpi-metric-info">
                        <div class="kpi-label">Active Ledgers</div>
                        <div class="kpi-value"><?php echo $active_accounts; ?></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap" style="background: #fffbeb; color: #d97706;">
                        <i class="fa-solid fa-sack-dollar"></i>
                    </div>
                    <div class="kpi-metric-info">
                        <div class="kpi-label">Initial Opening Sum</div>
                        <div class="kpi-value">৳<?php echo number_format($total_opening_balance, 2); ?></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap" style="background: #ecfdf5; color: #10b981;">
                        <i class="fa-solid fa-vault"></i>
                    </div>
                    <div class="kpi-metric-info">
                        <div class="kpi-label">Total Current Balance</div>
                        <div class="kpi-value" style="color: #059669;">৳<?php echo number_format($total_current_balance, 2); ?></div>
                    </div>
                </div>
            </div>

            <!-- Workspace Split: Form Left + Table Right -->
            <div class="workspace-split">
                
                <!-- Left: Create New Account Form -->
                <div class="dashboard-card">
                    <div class="card-header-clean">
                        <h3>
                            <i class="fa-solid fa-plus-circle" style="color: var(--brand-primary);"></i>
                            Add Office Account
                        </h3>
                    </div>
                    <div class="card-body-padded">
                        <form method="POST" action="<?php echo base_url('institution/office_account'); ?>">
                            <input type="hidden" name="action" value="create">
                            
                            <div class="form-group-custom">
                                <label>Account Name <span class="req">*</span></label>
                                <input type="text" name="account_name" class="form-control-custom" placeholder="e.g. Islami Bank - Tuition Ledger" required>
                                <div class="form-hint">Unique ledger or title to distinguish this account.</div>
                            </div>

                            <div class="form-group-custom">
                                <label>Account Type <span class="req">*</span></label>
                                <select name="account_type" class="form-control-custom">
                                    <option value="bank">Bank Account</option>
                                    <option value="cash">Petty Cash Drawer / Office Vault</option>
                                    <option value="mobile_banking">Mobile Banking (bKash / Nagad / Rocket)</option>
                                </select>
                            </div>

                            <div class="form-group-custom">
                                <label>Account / Wallet Number</label>
                                <input type="text" name="account_number" class="form-control-custom" placeholder="e.g. 20501450200889">
                            </div>

                            <div class="form-group-custom">
                                <label>Bank / Provider Name</label>
                                <input type="text" name="bank_name" class="form-control-custom" placeholder="e.g. Islami Bank Bangladesh / bKash Merchant">
                            </div>

                            <div class="form-group-custom">
                                <label>Branch Name</label>
                                <input type="text" name="branch_name" class="form-control-custom" placeholder="e.g. Principal Branch, Dhaka">
                            </div>

                            <div class="form-group-custom">
                                <label>Opening Balance (৳) <span class="req">*</span></label>
                                <input type="number" step="0.01" name="opening_balance" class="form-control-custom" value="0.00" required>
                                <div class="form-hint">Initial starting balance when setting up this ledger.</div>
                            </div>

                            <button type="submit" class="btn-submit-block">
                                <i class="fa-solid fa-check"></i> Save Account
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Right: Existing Accounts Table -->
                <div class="dashboard-card">
                    <div class="card-header-clean">
                        <h3>
                            <i class="fa-solid fa-table-list" style="color: var(--brand-primary);"></i>
                            Registered Ledgers & Balances
                        </h3>
                        <span style="font-size: 12px; font-weight: 700; background: var(--brand-primary-light); color: var(--brand-primary-hover); padding: 4px 10px; border-radius: 12px;">
                            <?php echo $total_accounts; ?> Ledgers
                        </span>
                    </div>

                    <div class="table-toolbar">
                        <div class="search-box-custom">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="text" id="accountTableSearch" placeholder="Search account, bank, type...">
                        </div>
                        <div style="font-size: 12.5px; color: var(--text-muted); font-weight: 600;">
                            Live operational balances
                        </div>
                    </div>

                    <div style="overflow-x: auto;">
                        <table class="custom-data-table" id="accountsTable">
                            <thead>
                                <tr>
                                    <th>Account Name & Info</th>
                                    <th>Account Type</th>
                                    <th>Bank & Branch</th>
                                    <th style="text-align: right;">Opening (৳)</th>
                                    <th style="text-align: right;">Current Balance (৳)</th>
                                    <th>Status</th>
                                    <th style="text-align: right;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($accounts)): ?>
                                    <?php foreach ($accounts as $acc): ?>
                                        <tr>
                                            <td>
                                                <div style="font-weight: 700; color: var(--brand-dark); font-size: 13.5px;">
                                                    <?php echo htmlspecialchars((string)($acc->account_name ?? '')); ?>
                                                </div>
                                                <?php if (!empty($acc->account_number)): ?>
                                                    <div style="margin-top: 4px;">
                                                        <span class="account-number-pill">
                                                            <i class="fa-regular fa-credit-card" style="font-size: 11px;"></i>
                                                            <?php echo htmlspecialchars((string)($acc->account_number ?? '')); ?>
                                                        </span>
                                                    </div>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php 
                                                $type_val = $acc->account_type ?? 'bank';
                                                if ($type_val === 'cash'): ?>
                                                    <span class="badge-type-pill badge-type-cash">
                                                        <i class="fa-solid fa-money-bill-wave"></i> Petty Cash
                                                    </span>
                                                <?php elseif ($type_val === 'mobile_banking'): ?>
                                                    <span class="badge-type-pill badge-type-mfs">
                                                        <i class="fa-solid fa-mobile-screen-button"></i> Mobile MFS
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge-type-pill badge-type-bank">
                                                        <i class="fa-solid fa-building-columns"></i> Bank Account
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div style="font-weight: 600; color: var(--text-heading);">
                                                    <?php echo htmlspecialchars($acc->bank_name ?: 'Internal Vault'); ?>
                                                </div>
                                                <?php if (!empty($acc->branch_name)): ?>
                                                    <div class="account-meta-sub">
                                                        <i class="fa-solid fa-location-dot" style="font-size: 10px; margin-right: 2px;"></i>
                                                        <?php echo htmlspecialchars((string)($acc->branch_name ?? '')); ?>
                                                    </div>
                                                <?php endif; ?>
                                            </td>
                                            <td style="text-align: right; font-weight: 600; color: var(--text-muted);">
                                                ৳<?php echo number_format(floatval($acc->opening_balance ?? 0), 2); ?>
                                            </td>
                                            <td style="text-align: right;">
                                                <span style="font-size: 15px; font-weight: 800; color: <?php echo ($acc->current_balance >= 0) ? '#059669' : '#dc2626'; ?>;">
                                                    ৳<?php echo number_format(floatval($acc->current_balance ?? 0), 2); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if ($acc->status === 'active'): ?>
                                                    <span class="badge-pill badge-active">
                                                        <i class="fa-solid fa-circle-check"></i> Active
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge-pill badge-inactive">
                                                        <i class="fa-solid fa-circle-xmark"></i> Inactive
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td style="text-align: right;">
                                                <div style="display: inline-flex; align-items: center; gap: 6px;">
                                                    <!-- Toggle Status -->
                                                    <form method="POST" action="<?php echo base_url('institution/office_account'); ?>" style="display:inline;">
                                                        <input type="hidden" name="action" value="toggle_status">
                                                        <input type="hidden" name="id" value="<?php echo $acc->id; ?>">
                                                        <input type="hidden" name="status" value="<?php echo $acc->status; ?>">
                                                        <button type="submit" class="btn-tbl-icon" title="<?php echo ($acc->status === 'active') ? 'Deactivate Account' : 'Activate Account'; ?>">
                                                            <i class="fa-solid fa-power-off" style="color: <?php echo ($acc->status === 'active') ? '#059669' : '#94a3b8'; ?>;"></i>
                                                        </button>
                                                    </form>

                                                    <!-- Delete -->
                                                    <form method="POST" action="<?php echo base_url('institution/office_account'); ?>" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this office account?');">
                                                        <input type="hidden" name="action" value="delete">
                                                        <input type="hidden" name="id" value="<?php echo $acc->id; ?>">
                                                        <button type="submit" class="btn-tbl-icon delete" title="Delete Account">
                                                            <i class="fa-solid fa-trash-can"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" style="text-align: center; padding: 48px 16px; color: var(--text-muted);">
                                            <div style="width: 56px; height: 56px; border-radius: 50%; background: #f1f5f9; display: flex; align-items: center; justify-content: center; margin: 0 auto 14px; color: #94a3b8; font-size: 22px;">
                                                <i class="fa-solid fa-building-columns"></i>
                                            </div>
                                            <div style="font-size: 15px; font-weight: 700; color: var(--brand-dark); margin-bottom: 4px;">No Office Accounts Configured</div>
                                            <p style="font-size: 13px; margin: 0; color: var(--text-muted);">Use the form on the left to set up your primary bank account or cash ledger.</p>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

        </div>
    </div>
</div>

<script>
    // Live table search filtering
    document.getElementById('accountTableSearch')?.addEventListener('keyup', function() {
        const query = this.value.toLowerCase();
        const rows = document.querySelectorAll('#accountsTable tbody tr');
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(query) ? '' : 'none';
        });
    });
</script>

</body>
</html>
