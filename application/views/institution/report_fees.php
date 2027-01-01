<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Student Fees Collection & Revenue Reports', 'institution' => $institution)); ?>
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

        .filter-select-custom, .filter-date-input {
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

        .filter-select-custom:focus, .filter-date-input:focus {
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
        .invoice-pill {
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

        .status-badge {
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

        .status-paid {
            background: #ecfdf5;
            color: #059669;
            border: 1px solid #a7f3d0;
        }

        .status-unpaid {
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
        }

        .status-partially_paid {
            background: #fffbeb;
            color: #d97706;
            border: 1px solid #fde68a;
        }

        /* Student Avatar */
        .student-cell {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .student-avatar {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: linear-gradient(135deg, #fef3c7, #fed7aa);
            color: #d97706;
            font-weight: 800;
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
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
                            <i class="fa-solid fa-file-invoice-dollar"></i>
                        </span>
                        Fees Collection & Revenue Reports
                    </h1>
                    <p class="page-subtitle">Track billed tuition amounts, cleared receivables, overdue student balances, and revenue performance</p>
                </div>
                <div class="header-actions">
                    <a href="<?php echo site_url('institution/accounting_fees_invoice'); ?>" class="btn-action-outline">
                        <i class="fa-solid fa-file-invoice"></i> Invoices
                    </a>
                    <a href="<?php echo site_url('institution/accounting_due_invoice'); ?>" class="btn-action-outline">
                        <i class="fa-solid fa-clock" style="color: #ef4444;"></i> Due Invoices
                    </a>
                    <button type="button" class="btn-action-outline" style="border-color:#059669; color:#059669;" onclick="var b=document.querySelector('.uni-export-csv'); if(b) b.click();">
                        <i class="fa-solid fa-file-csv"></i> Export CSV
                    </button>
                    <button type="button" class="btn-action-outline" style="border-color:#15803d; color:#15803d;" onclick="var b=document.querySelector('.uni-export-xls'); if(b) b.click();">
                        <i class="fa-solid fa-file-excel"></i> Excel
                    </button>
                    <button type="button" class="btn-print-primary" onclick="window.print()">
                        <i class="fa-solid fa-print"></i> Print Report
                    </button>
                </div>
            </div>

            <?php
                $tot_amount = 0.00;
                $tot_paid   = 0.00;
                $tot_due    = 0.00;
                if (!empty($invoices)) {
                    foreach ($invoices as $inv) {
                        $tot_amount += floatval($inv->amount ?? 0);
                        $tot_paid   += floatval($inv->paid_amount ?? 0);
                        $tot_due    += floatval($inv->due_amount ?? 0);
                    }
                }
            ?>

            <!-- KPI Metric Summary Row -->
            <div class="kpi-row">
                <div class="kpi-card">
                    <div class="kpi-icon-wrap" style="background: #eff6ff; color: #2563eb;">
                        <i class="fa-solid fa-receipt"></i>
                    </div>
                    <div class="kpi-metric-info">
                        <div class="kpi-label">Total Billed Fees</div>
                        <div class="kpi-value" style="color: #2563eb;">৳<?php echo number_format($tot_amount, 2); ?></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap" style="background: #ecfdf5; color: #059669;">
                        <i class="fa-solid fa-hand-holding-dollar"></i>
                    </div>
                    <div class="kpi-metric-info">
                        <div class="kpi-label">Total Realized Revenue</div>
                        <div class="kpi-value" style="color: #059669;">৳<?php echo number_format($tot_paid, 2); ?></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap" style="background: #fef2f2; color: #dc2626;">
                        <i class="fa-solid fa-hourglass-half"></i>
                    </div>
                    <div class="kpi-metric-info">
                        <div class="kpi-label">Outstanding Due Balance</div>
                        <div class="kpi-value" style="color: #dc2626;">৳<?php echo number_format($tot_due, 2); ?></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap" style="background: #fef3c7; color: #d97706;">
                        <i class="fa-solid fa-file-lines"></i>
                    </div>
                    <div class="kpi-metric-info">
                        <div class="kpi-label">Invoices Analyzed</div>
                        <div class="kpi-value"><?php echo !empty($invoices) ? count($invoices) : 0; ?></div>
                    </div>
                </div>
            </div>

            <!-- Report Card -->
            <div class="dashboard-card">
                <div class="card-header-clean">
                    <h3>
                        <i class="fa-solid fa-table-list" style="color: var(--brand-primary);"></i>
                        Invoices Ledger & Status Breakdown
                    </h3>
                    <span style="font-size: 12.5px; font-weight: 700; color: var(--text-muted);">
                        Total Count: <?php echo !empty($invoices) ? count($invoices) : 0; ?> Invoices
                    </span>
                </div>

                <!-- Filter Toolbar -->
                <div class="filter-toolbar-wrap">
                    <form method="GET" action="<?php echo base_url('institution/report_fees'); ?>" class="filter-form-bar">
                        <select name="status" class="filter-select-custom" onchange="this.form.submit()">
                            <option value="">-- All Invoice Statuses --</option>
                            <option value="paid" <?php echo ($status == 'paid') ? 'selected' : ''; ?>>Paid</option>
                            <option value="unpaid" <?php echo ($status == 'unpaid') ? 'selected' : ''; ?>>Unpaid</option>
                            <option value="partially_paid" <?php echo ($status == 'partially_paid') ? 'selected' : ''; ?>>Partially Paid</option>
                        </select>

                        <input type="date" name="start_date" class="filter-date-input" value="<?php echo htmlspecialchars($start_date ?? ''); ?>" title="Due Date From">
                        <input type="date" name="end_date" class="filter-date-input" value="<?php echo htmlspecialchars($end_date ?? ''); ?>" title="Due Date To">

                        <div class="search-box-custom">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="text" id="feesReportSearch" placeholder="Search invoice, student, title...">
                        </div>

                        <button type="submit" class="btn-filter-submit">
                            <i class="fa-solid fa-filter"></i> Apply
                        </button>

                        <?php if (!empty($status) || !empty($start_date) || !empty($end_date)): ?>
                            <a href="<?php echo base_url('institution/report_fees'); ?>" class="btn-reset-link">
                                <i class="fa-solid fa-rotate-left"></i> Reset
                            </a>
                        <?php endif; ?>
                    </form>
                </div>

                <!-- Table Content -->
                <div style="overflow-x: auto;">
                    <table class="custom-data-table" id="feesReportTable">
                        <thead>
                            <tr>
                                <th>Invoice #</th>
                                <th>Student Details</th>
                                <th>Fee Particular / Title</th>
                                <th style="text-align: right;">Billed (৳)</th>
                                <th style="text-align: right;">Paid (৳)</th>
                                <th style="text-align: right;">Due (৳)</th>
                                <th>Due Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($invoices)): ?>
                                <?php foreach ($invoices as $inv): ?>
                                    <?php 
                                        $full_name = trim(($inv->first_name ?? '') . ' ' . ($inv->last_name ?? ''));
                                        if (empty($full_name)) $full_name = 'Student #' . $inv->student_id;
                                        $initial = strtoupper(mb_substr($full_name, 0, 1));
                                    ?>
                                    <tr>
                                        <td>
                                            <span class="invoice-pill">
                                                <i class="fa-solid fa-receipt"></i>
                                                <?php echo htmlspecialchars((string)($inv->invoice_no ?? '')); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="student-cell">
                                                <div class="student-avatar"><?php echo $initial; ?></div>
                                                <div>
                                                    <div style="font-weight: 700; color: var(--brand-dark);">
                                                        <?php echo htmlspecialchars($full_name); ?>
                                                    </div>
                                                    <?php if (!empty($inv->roll_no)): ?>
                                                        <div style="font-size: 11px; color: var(--text-muted); font-family: monospace;">
                                                            Roll: <?php echo htmlspecialchars((string)($inv->roll_no ?? '')); ?>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span style="font-weight: 600; color: var(--text-heading);">
                                                <?php echo htmlspecialchars($inv->title ?: ($inv->fee_type_name ?: 'General Fee')); ?>
                                            </span>
                                        </td>
                                        <td style="text-align: right; font-weight: 700; color: var(--brand-dark);">
                                            ৳<?php echo number_format(floatval($inv->amount ?? 0), 2); ?>
                                        </td>
                                        <td style="text-align: right; color: #059669; font-weight: 800;">
                                            ৳<?php echo number_format(floatval($inv->paid_amount ?? 0), 2); ?>
                                        </td>
                                        <td style="text-align: right; color: <?php echo ($inv->due_amount > 0) ? '#dc2626' : '#64748b'; ?>; font-weight: 800;">
                                            ৳<?php echo number_format(floatval($inv->due_amount ?? 0), 2); ?>
                                        </td>
                                        <td>
                                            <?php if (!empty($inv->due_date)): ?>
                                                <span style="font-size: 12px; font-weight: 500;">
                                                    <i class="fa-regular fa-calendar" style="color: var(--text-muted); margin-right: 4px; font-size: 11px;"></i>
                                                    <?php echo date('d M, Y', strtotime($inv->due_date)); ?>
                                                </span>
                                            <?php else: ?>
                                                <span style="color: #cbd5e1;">--</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php 
                                            $st = strtolower($inv->status ?? 'unpaid');
                                            if ($st === 'paid'): ?>
                                                <span class="status-badge status-paid"><i class="fa-solid fa-check"></i> Paid</span>
                                            <?php elseif ($st === 'partially_paid'): ?>
                                                <span class="status-badge status-partially_paid"><i class="fa-solid fa-clock-rotate-left"></i> Partial</span>
                                            <?php else: ?>
                                                <span class="status-badge status-unpaid"><i class="fa-solid fa-xmark"></i> Unpaid</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" style="text-align: center; padding: 48px 16px; color: var(--text-muted);">
                                        <div style="width: 56px; height: 56px; border-radius: 50%; background: #f1f5f9; display: flex; align-items: center; justify-content: center; margin: 0 auto 14px; color: #94a3b8; font-size: 22px;">
                                            <i class="fa-solid fa-receipt"></i>
                                        </div>
                                        <div style="font-size: 15px; font-weight: 700; color: var(--brand-dark); margin-bottom: 4px;">No Fee Invoices Found</div>
                                        <p style="font-size: 13px; margin: 0; color: var(--text-muted);">No invoices match your selected status or date filters.</p>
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
    document.getElementById('feesReportSearch')?.addEventListener('keyup', function() {
        const query = this.value.toLowerCase();
        const rows = document.querySelectorAll('#feesReportTable tbody tr');
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(query) ? '' : 'none';
        });
    });
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const cc = <?php echo json_encode($class_collection ?? [], JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP); ?>;
    const td = <?php echo json_encode($top_due_students ?? [], JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP); ?>;
    const anchor = document.querySelector('table');
    if (!anchor || (!cc.length && !td.length)) return;
    const box = document.createElement('div');
    box.style.cssText = 'display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:14px;margin-bottom:18px;';
    box.innerHTML = `<div style="background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:14px;">
        <h4 style="margin:0 0 8px;font-size:13.5px;font-weight:800;">Class-wise Collection %</h4>
        <table style="width:100%;border-collapse:collapse;font-size:12px;"><thead><tr style="background:#f8fafc;"><th style="padding:5px;text-align:left;">Class</th><th>Paid</th><th>Due</th><th>%</th></tr></thead><tbody>`
        + cc.map(r => { const p = r.bill > 0 ? ((r.paid / r.bill) * 100).toFixed(1) : '0.0'; return `<tr><td style="padding:5px;font-weight:700;">${r.class}</td><td style="text-align:center;color:#059669;">৳${Number(r.paid).toFixed(0)}</td><td style="text-align:center;color:#dc2626;">৳${Number(r.due).toFixed(0)}</td><td style="text-align:center;font-weight:800;">${p}%</td></tr>`; }).join('')
        + `</tbody></table></div>
        <div style="background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:14px;">
        <h4 style="margin:0 0 8px;font-size:13.5px;font-weight:800;">Top Highest Due Students</h4>
        <table style="width:100%;border-collapse:collapse;font-size:12px;"><thead><tr style="background:#f8fafc;"><th style="padding:5px;text-align:left;">Student</th><th>Class</th><th>Due</th></tr></thead><tbody>`
        + td.map(s => `<tr><td style="padding:5px;font-weight:700;">${s.name}</td><td style="text-align:center;">${s.class}</td><td style="text-align:center;color:#dc2626;font-weight:800;">৳${Number(s.due).toFixed(0)}</td></tr>`).join('')
        + `</tbody></table></div>`;
    anchor.parentNode.insertBefore(box, anchor);
});
</script>
</body>
</html>
