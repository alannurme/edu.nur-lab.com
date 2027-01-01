<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Office Transaction Ledger - Historical Cashflow', 'institution' => $institution)); ?>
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
            flex-wrap: wrap;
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

        .btn-deposit-primary {
            background: linear-gradient(135deg, #10b981, #059669);
            color: #ffffff;
            border: none;
            padding: 10px 18px;
            border-radius: var(--radius-md);
            font-weight: 700;
            font-size: 13.5px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 14px rgba(16, 185, 129, 0.25);
            transition: all 0.2s ease;
            text-decoration: none;
        }

        .btn-deposit-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(16, 185, 129, 0.35);
            color: #ffffff;
        }

        .btn-expense-primary {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: #ffffff;
            border: none;
            padding: 10px 18px;
            border-radius: var(--radius-md);
            font-weight: 700;
            font-size: 13.5px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 14px rgba(239, 68, 68, 0.25);
            transition: all 0.2s ease;
            text-decoration: none;
        }

        .btn-expense-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(239, 68, 68, 0.35);
            color: #ffffff;
        }

        /* KPI Metric Summary Cards */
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
            gap: 16px;
            background: #ffffff;
            flex-wrap: wrap;
        }

        .card-header-clean h3 {
            font-size: 16px;
            font-weight: 700;
            color: var(--text-heading);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Filter Toolbar */
        .filter-toolbar-wrap {
            padding: 16px 22px;
            border-bottom: 1px solid var(--border-soft);
            background: #fafbfc;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .filter-form-bar {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            flex: 1;
        }

        .filter-select-custom {
            padding: 9px 14px;
            border-radius: 8px;
            border: 1px solid var(--border-soft);
            background: #ffffff;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-heading);
            outline: none;
            transition: all 0.2s ease;
        }

        .filter-select-custom:focus {
            border-color: var(--brand-primary);
        }

        .search-box-custom {
            position: relative;
            min-width: 260px;
            flex: 1;
            max-width: 360px;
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

        .btn-filter-submit {
            padding: 9px 18px;
            border-radius: 8px;
            background: var(--brand-dark);
            color: #ffffff;
            border: none;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-filter-submit:hover {
            background: #1e293b;
        }

        .btn-reset-link {
            font-size: 13px;
            color: #ef4444;
            font-weight: 600;
            text-decoration: none;
            padding: 8px 12px;
            border-radius: 6px;
            transition: background 0.2s;
        }

        .btn-reset-link:hover {
            background: #fee2e2;
        }

        /* Data Table */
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
        .badge-type-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .badge-deposit {
            background: #ecfdf5;
            color: #059669;
            border: 1px solid #a7f3d0;
        }

        .badge-expense {
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
        }

        .voucher-code-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-family: monospace;
            background: #eff6ff;
            color: #2563eb;
            padding: 3px 8px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
            border: 1px solid #dbeafe;
        }

        .method-badge {
            background: #f1f5f9;
            color: #475569;
            padding: 3px 8px;
            border-radius: 6px;
            font-size: 11.5px;
            font-weight: 600;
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
                            <i class="fa-solid fa-clock-rotate-left"></i>
                        </span>
                        Office Transactions Ledger
                    </h1>
                    <p class="page-subtitle">Unified chronological journal of all campus deposits, utility expenses, and account movements</p>
                </div>
                <div class="header-actions">
                    <a href="<?php echo site_url('institution/office_account'); ?>" class="btn-action-outline">
                        <i class="fa-solid fa-building-columns"></i> Ledgers & Accounts
                    </a>
                    <a href="<?php echo site_url('institution/office_deposit'); ?>" class="btn-deposit-primary">
                        <i class="fa-solid fa-arrow-down"></i> New Deposit
                    </a>
                    <a href="<?php echo site_url('institution/office_expense'); ?>" class="btn-expense-primary">
                        <i class="fa-solid fa-arrow-up"></i> New Expense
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
                $tot_dep = 0.00;
                $tot_exp = 0.00;
                if (!empty($transactions)) {
                    foreach ($transactions as $t) {
                        if ($t->transaction_type === 'deposit') {
                            $tot_dep += floatval($t->amount);
                        } else {
                            $tot_exp += floatval($t->amount);
                        }
                    }
                }
                $net_bal = $tot_dep - $tot_exp;
            ?>

            <!-- KPI Metric Summary Row -->
            <div class="kpi-row">
                <div class="kpi-card">
                    <div class="kpi-icon-wrap" style="background: #ecfdf5; color: #059669;">
                        <i class="fa-solid fa-arrow-down-long"></i>
                    </div>
                    <div class="kpi-metric-info">
                        <div class="kpi-label">Total Deposits (Inflow)</div>
                        <div class="kpi-value" style="color: #059669;">৳<?php echo number_format($tot_dep, 2); ?></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap" style="background: #fef2f2; color: #dc2626;">
                        <i class="fa-solid fa-arrow-up-long"></i>
                    </div>
                    <div class="kpi-metric-info">
                        <div class="kpi-label">Total Expenses (Outflow)</div>
                        <div class="kpi-value" style="color: #dc2626;">৳<?php echo number_format($tot_exp, 2); ?></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap" style="background: #eff6ff; color: #2563eb;">
                        <i class="fa-solid fa-scale-balanced"></i>
                    </div>
                    <div class="kpi-metric-info">
                        <div class="kpi-label">Net Movement Balance</div>
                        <div class="kpi-value" style="color: <?php echo ($net_bal >= 0) ? '#059669' : '#dc2626'; ?>;">
                            ৳<?php echo number_format($net_bal, 2); ?>
                        </div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap" style="background: #fef3c7; color: #d97706;">
                        <i class="fa-solid fa-receipt"></i>
                    </div>
                    <div class="kpi-metric-info">
                        <div class="kpi-label">Total Vouchers</div>
                        <div class="kpi-value"><?php echo !empty($transactions) ? count($transactions) : 0; ?></div>
                    </div>
                </div>
            </div>

            <!-- Transactions Journal Card -->
            <div class="dashboard-card">
                <div class="card-header-clean">
                    <h3>
                        <i class="fa-solid fa-list-check" style="color: var(--brand-primary);"></i>
                        Historical Journal Entries
                    </h3>
                    <span style="font-size: 12.5px; font-weight: 700; color: var(--text-muted);">
                        Showing <?php echo !empty($transactions) ? count($transactions) : 0; ?> Records
                    </span>
                </div>

                <!-- Server-side Filter Bar -->
                <div class="filter-toolbar-wrap">
                    <form method="GET" action="<?php echo base_url('institution/office_transactions'); ?>" class="filter-form-bar">
                        <select name="type" class="filter-select-custom" onchange="this.form.submit()">
                            <option value="">-- All Transaction Types --</option>
                            <option value="deposit" <?php echo ($filter_type == 'deposit') ? 'selected' : ''; ?>>Deposit (+)</option>
                            <option value="expense" <?php echo ($filter_type == 'expense') ? 'selected' : ''; ?>>Expense (-)</option>
                        </select>

                        <select name="account_id" class="filter-select-custom" onchange="this.form.submit()">
                            <option value="">-- All Accounts / Ledgers --</option>
                            <?php foreach ($accounts as $acc): ?>
                                <option value="<?php echo $acc->id; ?>" <?php echo ($filter_acc == $acc->id) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars((string)($acc->account_name ?? '')); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <div class="search-box-custom">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="text" name="search" id="clientTransactionSearch" placeholder="Search voucher, memo, head, note..." value="<?php echo htmlspecialchars($search ?? ''); ?>">
                        </div>

                        <button type="submit" class="btn-filter-submit">
                            <i class="fa-solid fa-filter"></i> Apply
                        </button>

                        <?php if (!empty($filter_type) || !empty($filter_acc) || !empty($search)): ?>
                            <a href="<?php echo base_url('institution/office_transactions'); ?>" class="btn-reset-link">
                                <i class="fa-solid fa-rotate-left"></i> Reset
                            </a>
                        <?php endif; ?>
                    </form>
                </div>

                <!-- Table Content -->
                <div style="overflow-x: auto;">
                    <table class="custom-data-table" id="transactionTable">
                        <thead>
                            <tr>
                                <th>Voucher #</th>
                                <th>Date</th>
                                <th>Type</th>
                                <th>Account / Ledger</th>
                                <th>Voucher Head</th>
                                <th>Payment Method</th>
                                <th style="text-align: right;">Amount (৳)</th>
                                <th style="text-align: right;">Running Balance (৳)</th>
                                <th>Reference / Notes</th>
                                <th style="text-align: right; width: 80px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($transactions)): ?>
                                <?php foreach ($transactions as $t): ?>
                                    <tr>
                                        <td>
                                            <span class="voucher-code-pill">
                                                <i class="fa-solid fa-file-invoice"></i>
                                                <?php echo htmlspecialchars((string)($t->voucher_no ?? '')); ?>
                                            </span>
                                        </td>
                                        <td style="font-weight: 600; white-space: nowrap;">
                                            <?php echo date('d M, Y', strtotime($t->date)); ?>
                                        </td>
                                        <td>
                                            <?php if ($t->transaction_type === 'deposit'): ?>
                                                <span class="badge-type-pill badge-deposit">
                                                    <i class="fa-solid fa-arrow-down"></i> Deposit
                                                </span>
                                            <?php else: ?>
                                                <span class="badge-type-pill badge-expense">
                                                    <i class="fa-solid fa-arrow-up"></i> Expense
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div style="font-weight: 700; color: var(--brand-dark);">
                                                <?php echo htmlspecialchars($t->account_name ?: 'General Ledger'); ?>
                                            </div>
                                            <?php if (!empty($t->account_number)): ?>
                                                <div style="font-size: 11px; color: var(--text-muted); font-family: monospace;">
                                                    <?php echo htmlspecialchars((string)($t->account_number ?? '')); ?>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span style="font-weight: 600; color: var(--text-heading);">
                                                <?php echo htmlspecialchars($t->head_name ?: 'General Purpose'); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="method-badge">
                                                <?php echo htmlspecialchars($t->pay_via ?: 'Cash'); ?>
                                            </span>
                                        </td>
                                        <td style="text-align: right;">
                                            <?php if ($t->transaction_type === 'deposit'): ?>
                                                <strong style="color: #059669; font-size: 14px;">+৳<?php echo number_format(floatval($t->amount ?? 0), 2); ?></strong>
                                            <?php else: ?>
                                                <strong style="color: #dc2626; font-size: 14px;">-৳<?php echo number_format(floatval($t->amount ?? 0), 2); ?></strong>
                                            <?php endif; ?>
                                            <?php if (!empty($t->amount_in_words)): ?>
                                                <div style="font-size: 10.5px; color: #64748b; font-weight: 600; margin-top: 2px;"><?php echo htmlspecialchars($t->amount_in_words); ?></div>
                                            <?php endif; ?>
                                        </td>
                                        <td style="text-align: right; white-space: nowrap;">
                                            <?php $rbal = floatval($t->running_balance ?? 0); ?>
                                            <strong style="font-size: 13.5px; color: <?php echo ($rbal >= 0) ? '#0f172a' : '#dc2626'; ?>;">৳<?php echo number_format($rbal, 2); ?></strong>
                                        </td>
                                        <td>
                                            <?php if (!empty($t->reference)): ?>
                                                <div style="font-size: 12px; font-weight: 700; color: var(--brand-dark);">
                                                    Ref: <span style="font-family: monospace;"><?php echo htmlspecialchars((string)($t->reference ?? '')); ?></span>
                                                </div>
                                            <?php endif; ?>
                                            <?php if (!empty($t->description)): ?>
                                                <div style="font-size: 12px; color: var(--text-muted); margin-top: 2px;">
                                                    <?php echo htmlspecialchars((string)($t->description ?? '')); ?>
                                                </div>
                                            <?php endif; ?>
                                            <?php if (empty($t->reference) && empty($t->description)): ?>
                                                <span style="color: #cbd5e1; font-size: 12px;">--</span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="text-align: right;">
                                            <form method="POST" action="<?php echo site_url('institution/office_transactions'); ?>" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete voucher \'<?php echo htmlspecialchars((string)($t->voucher_no ?? '')); ?>\'?');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?php echo $t->id; ?>">
                                                <button type="submit" class="btn-tbl-icon delete" style="background:#fef2f2; border:1px solid #fee2e2; color:#dc2626; width:30px; height:30px; border-radius:6px; cursor:pointer;" title="Delete Voucher Entry">
                                                    <i class="fa-solid fa-trash-can" style="font-size: 12px;"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="10" style="text-align: center; padding: 48px 16px; color: var(--text-muted);">
                                        <div style="width: 56px; height: 56px; border-radius: 50%; background: #f1f5f9; display: flex; align-items: center; justify-content: center; margin: 0 auto 14px; color: #94a3b8; font-size: 22px;">
                                            <i class="fa-solid fa-receipt"></i>
                                        </div>
                                        <div style="font-size: 15px; font-weight: 700; color: var(--brand-dark); margin-bottom: 4px;">No Transactions Found</div>
                                        <p style="font-size: 13px; margin: 0; color: var(--text-muted);">No deposits or expenses match your filter criteria.</p>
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

<script>
    // Client-side quick filter on keyup
    document.getElementById('clientTransactionSearch')?.addEventListener('keyup', function() {
        const query = this.value.toLowerCase();
        const rows = document.querySelectorAll('#transactionTable tbody tr');
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(query) ? '' : 'none';
        });
    });
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tbl = document.getElementById('transactionTable');
    if (!tbl) return;
    const heads = <?php echo json_encode(array_map(function($h){ return array('id'=>intval($h->id),'name'=>$h->name); }, $heads ?? []), JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP); ?>;
    const bar = document.createElement('form');
    bar.method = 'GET';
    bar.action = '<?php echo site_url("institution/office_transactions"); ?>';
    bar.style.cssText = 'display:flex;flex-wrap:wrap;gap:8px;align-items:center;padding:10px 16px;background:#f8fafc;border-bottom:1px solid #e2e8f0;font-size:12px;';
    bar.innerHTML = `<input type="date" name="date_from" value="<?php echo html_escape($date_from ?? ''); ?>" style="padding:5px 8px;border:1px solid #cbd5e1;border-radius:6px;" title="From Date">
        <input type="date" name="date_to" value="<?php echo html_escape($date_to ?? ''); ?>" style="padding:5px 8px;border:1px solid #cbd5e1;border-radius:6px;" title="To Date">
        <select name="head_id" style="padding:5px 8px;border:1px solid #cbd5e1;border-radius:6px;"><option value="">All Heads</option>${heads.map(h=>`<option value="${h.id}" ${h.id==<?php echo intval($filter_head ?? 0); ?>?'selected':''}>${h.name}</option>`).join('')}</select>
        <button type="submit" style="background:#0f172a;color:#fff;border:none;padding:6px 12px;border-radius:6px;font-weight:700;cursor:pointer;">Filter Cashbook</button>
        <a href="<?php echo site_url('institution/office_transactions?export=csv'); ?>" style="background:#059669;color:#fff;padding:6px 12px;border-radius:6px;font-weight:700;text-decoration:none;"><i class="fa-solid fa-file-csv"></i> Export CSV</a>
        <button type="button" onclick="window.print()" style="background:#2563eb;color:#fff;border:none;padding:6px 12px;border-radius:6px;font-weight:700;cursor:pointer;"><i class="fa-solid fa-print"></i> Print Cashbook</button>`;
    tbl.parentNode.insertBefore(bar, tbl);
});
</script>
</body>
</html>
