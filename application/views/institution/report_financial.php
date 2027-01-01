<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Financial Cashflow & Audit Reports', 'institution' => $institution)); ?>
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

        .btn-print-primary {
            background: linear-gradient(135deg, #0f172a, #1e293b);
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
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.2);
            transition: all 0.2s ease;
        }

        .btn-print-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.3);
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
            gap: 12px;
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
            min-width: 240px;
            flex: 1;
            max-width: 320px;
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
            background: linear-gradient(135deg, #f59e0b, #d97706);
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
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.25);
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

        /* Table Design */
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
        .voucher-pill {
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

        .method-badge {
            background: #f1f5f9;
            color: #475569;
            padding: 3px 8px;
            border-radius: 6px;
            font-size: 11.5px;
            font-weight: 600;
        }

        /* Print Mode Optimization */
        @media print {
            .page-header-wrap .header-actions,
            .filter-toolbar-wrap,
            .app-sidebar,
            .app-header,
            .kpi-row,
            .btn-action-outline {
                display: none !important;
            }
            .dashboard-card {
                box-shadow: none !important;
                border: 1px solid #000 !important;
            }
            .page-content {
                padding: 0 !important;
            }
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
                            <i class="fa-solid fa-chart-line"></i>
                        </span>
                        Financial Reports & Ledger Audit
                    </h1>
                    <p class="page-subtitle">Track operational revenue streams, administrative disbursements, cashflows, and account movements</p>
                </div>
                <div class="header-actions">
                    <a href="<?php echo site_url('institution/office_transactions'); ?>" class="btn-action-outline">
                        <i class="fa-solid fa-clock-rotate-left"></i> Transactions Ledger
                    </a>
                    <button type="button" class="btn-print-primary" onclick="window.print()">
                        <i class="fa-solid fa-print"></i> Print Report
                    </button>
                </div>
            </div>

            <?php
                $tot_dep = 0.00;
                $tot_exp = 0.00;
                if (!empty($transactions)) {
                    foreach ($transactions as $t) {
                        if ($t->transaction_type === 'deposit') {
                            $tot_dep += floatval($t->amount ?? 0);
                        } else {
                            $tot_exp += floatval($t->amount ?? 0);
                        }
                    }
                }
                $net_cashflow = $tot_dep - $tot_exp;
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
                        <div class="kpi-label">Net Movement Surplus</div>
                        <div class="kpi-value" style="color: <?php echo ($net_cashflow >= 0) ? '#059669' : '#dc2626'; ?>;">
                            ৳<?php echo number_format($net_cashflow, 2); ?>
                        </div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap" style="background: #fef3c7; color: #d97706;">
                        <i class="fa-solid fa-receipt"></i>
                    </div>
                    <div class="kpi-metric-info">
                        <div class="kpi-label">Transactions Analyzed</div>
                        <div class="kpi-value"><?php echo !empty($transactions) ? count($transactions) : 0; ?></div>
                    </div>
                </div>
            </div>

            <!-- Report Card -->
            <div class="dashboard-card">
                <div class="card-header-clean">
                    <h3>
                        <i class="fa-solid fa-table-list" style="color: var(--brand-primary);"></i>
                        General Ledger Transactions
                    </h3>
                    <span style="font-size: 12.5px; font-weight: 700; color: var(--text-muted);">
                        Total Count: <?php echo !empty($transactions) ? count($transactions) : 0; ?> Records
                    </span>
                </div>

                <!-- Filter Toolbar -->
                <div class="filter-toolbar-wrap">
                    <form method="GET" action="<?php echo base_url('institution/report_financial'); ?>" class="filter-form-bar">
                        <select name="type" class="filter-select-custom" onchange="this.form.submit()">
                            <option value="">-- All Transaction Types --</option>
                            <option value="deposit" <?php echo ($type == 'deposit') ? 'selected' : ''; ?>>Deposits (Income +)</option>
                            <option value="expense" <?php echo ($type == 'expense') ? 'selected' : ''; ?>>Expenses (Costs -)</option>
                        </select>

                        <select name="account_id" class="filter-select-custom" onchange="this.form.submit()">
                            <option value="">-- All Accounts / Ledgers --</option>
                            <?php foreach ($accounts as $acc): ?>
                                <option value="<?php echo $acc->id; ?>" <?php echo ($account_id == $acc->id) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars((string)($acc->account_name ?? '')); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <div class="search-box-custom">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="text" id="financialReportSearch" placeholder="Search voucher, head, account...">
                        </div>

                        <button type="submit" class="btn-filter-submit">
                            <i class="fa-solid fa-filter"></i> Apply
                        </button>

                        <?php if (!empty($type) || !empty($account_id)): ?>
                            <a href="<?php echo base_url('institution/report_financial'); ?>" class="btn-reset-link">
                                <i class="fa-solid fa-rotate-left"></i> Reset
                            </a>
                        <?php endif; ?>
                    </form>
                </div>

                <!-- Table Content -->
                <div style="overflow-x: auto;">
                    <table class="custom-data-table" id="financialReportTable">
                        <thead>
                            <tr>
                                <th>Voucher #</th>
                                <th>Date</th>
                                <th>Type</th>
                                <th>Account / Ledger</th>
                                <th>Voucher Head</th>
                                <th>Method</th>
                                <th style="text-align: right;">Amount (৳)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($transactions)): ?>
                                <?php foreach ($transactions as $t): ?>
                                    <tr>
                                        <td>
                                            <span class="voucher-pill">
                                                <i class="fa-solid fa-receipt"></i>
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
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" style="text-align: center; padding: 48px 16px; color: var(--text-muted);">
                                        <div style="width: 56px; height: 56px; border-radius: 50%; background: #f1f5f9; display: flex; align-items: center; justify-content: center; margin: 0 auto 14px; color: #94a3b8; font-size: 22px;">
                                            <i class="fa-solid fa-chart-line"></i>
                                        </div>
                                        <div style="font-size: 15px; font-weight: 700; color: var(--brand-dark); margin-bottom: 4px;">No Financial Records Found</div>
                                        <p style="font-size: 13px; margin: 0; color: var(--text-muted);">No transactions match your selected type or account filters.</p>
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
    // Client-side quick filter
    document.getElementById('financialReportSearch')?.addEventListener('keyup', function() {
        const query = this.value.toLowerCase();
        const rows = document.querySelectorAll('#financialReportTable tbody tr');
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(query) ? '' : 'none';
        });
    });
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const mom = <?php echo json_encode($mom_summary ?? [], JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP); ?>;
    const anchor = document.querySelector('table');
    if (!anchor || !mom.length) return;
    const box = document.createElement('div');
    box.style.cssText = 'background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:14px 18px;margin-bottom:18px;overflow-x:auto;';
    box.innerHTML = `<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
        <h4 style="margin:0;font-size:13.5px;font-weight:800;"><?php echo html_escape($institution->school_name ?: 'School'); ?> — Unified Monthly Statement (Fees + Office Accounting)</h4>
        <button type="button" onclick="window.print()" style="background:#2563eb;color:#fff;border:none;padding:5px 12px;border-radius:6px;font-size:12px;font-weight:700;cursor:pointer;">Print / PDF</button>
    </div>
    <table style="width:100%;border-collapse:collapse;font-size:12.5px;"><thead><tr style="background:#f8fafc;"><th style="padding:6px 10px;text-align:left;border:1px solid #e2e8f0;">Month</th><th style="padding:6px 10px;border:1px solid #e2e8f0;">Fees Collected</th><th style="padding:6px 10px;border:1px solid #e2e8f0;">Deposits</th><th style="padding:6px 10px;border:1px solid #e2e8f0;">Expenses</th><th style="padding:6px 10px;border:1px solid #e2e8f0;">Net</th></tr></thead><tbody>`
        + mom.map(r => { const net = (r.deposit - r.expense).toFixed(2); return `<tr><td style="padding:6px 10px;border:1px solid #e2e8f0;font-weight:700;">${r.month}</td><td style="padding:6px 10px;border:1px solid #e2e8f0;color:#2563eb;">৳${Number(r.fees).toFixed(2)}</td><td style="padding:6px 10px;border:1px solid #e2e8f0;color:#059669;">৳${Number(r.deposit).toFixed(2)}</td><td style="padding:6px 10px;border:1px solid #e2e8f0;color:#dc2626;">৳${Number(r.expense).toFixed(2)}</td><td style="padding:6px 10px;border:1px solid #e2e8f0;font-weight:800;">৳${net}</td></tr>`; }).join('')
        + `</tbody></table>`;
    anchor.parentNode.insertBefore(box, anchor);
});
</script>
</body>
</html>
