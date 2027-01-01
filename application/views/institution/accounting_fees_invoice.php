<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Student Fees Invoices & Payments', 'institution' => $institution)); ?>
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

        /* KPI Metric Summary Cards */
        .kpi-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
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

        .kpi-icon-amber  { background: #fef3c7; color: #d97706; }
        .kpi-icon-green  { background: #dcfce7; color: #15803d; }
        .kpi-icon-red    { background: #fee2e2; color: #dc2626; }
        .kpi-icon-blue   { background: #eff6ff; color: #2563eb; }

        .kpi-details .kpi-label {
            font-size: 12px;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 3px;
        }

        .kpi-details .kpi-val {
            font-size: 22px;
            font-weight: 800;
            color: var(--brand-dark);
            line-height: 1.2;
        }

        /* Content Card */
        .content-card {
            background: var(--card-bg);
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-card);
            overflow: hidden;
        }

        .card-header-bar {
            padding: 16px 22px;
            border-bottom: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            flex-wrap: wrap;
            background: #ffffff;
        }

        .card-header-title {
            font-size: 15px;
            font-weight: 800;
            color: var(--brand-dark);
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 0;
        }

        /* Filter Toolbar */
        .filter-form-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .filter-select-input {
            padding: 8px 14px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            font-size: 13px;
            font-weight: 600;
            background: #f8fafc;
            color: var(--text-heading);
            min-width: 170px;
        }

        .filter-select-input:focus {
            outline: none;
            border-color: var(--brand-primary);
            background: #ffffff;
        }

        .btn-filter-action {
            padding: 8px 16px;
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
            transition: all 0.2s ease;
        }

        .btn-filter-action:hover {
            background: #1e293b;
        }

        /* Search Filter Toolbar */
        .table-search-bar {
            padding: 14px 22px;
            border-bottom: 1px solid var(--border-soft);
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .search-box-wrap {
            position: relative;
            flex: 1;
            min-width: 240px;
        }

        .search-box-wrap i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 13px;
        }

        .search-input-box {
            width: 100%;
            padding: 8px 12px 8px 34px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            font-size: 13px;
            box-sizing: border-box;
            background: #f8fafc;
        }

        .search-input-box:focus {
            outline: none;
            border-color: var(--brand-primary);
            background: #ffffff;
        }

        /* Table */
        .table-responsive-box {
            width: 100%;
            overflow-x: auto;
        }

        .custom-tbl {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .custom-tbl th {
            background: #f8fafc;
            padding: 13px 20px;
            font-size: 11.5px;
            font-weight: 800;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            border-bottom: 1px solid var(--border-soft);
            white-space: nowrap;
        }

        .custom-tbl td {
            padding: 14px 20px;
            font-size: 13px;
            color: var(--text-body);
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        .custom-tbl tr:hover td {
            background: #f8fafc;
        }

        .inv-badge-mono {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 12px;
            font-weight: 800;
            background: #eff6ff;
            color: #1d4ed8;
            padding: 3px 8px;
            border-radius: 6px;
            border: 1px solid #bfdbfe;
            display: inline-block;
        }

        .student-avatar {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: linear-gradient(135deg, #e0e7ff, #c7d2fe);
            color: #3730a3;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 14px;
            flex-shrink: 0;
        }

        .student-meta-block {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .student-name-text {
            font-weight: 700;
            color: var(--brand-dark);
            font-size: 13.5px;
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .status-pill.paid {
            background: #dcfce7;
            color: #15803d;
        }

        .status-pill.partially_paid {
            background: #fef3c7;
            color: #b45309;
        }

        .status-pill.unpaid {
            background: #fee2e2;
            color: #dc2626;
        }

        .btn-pay-action {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: #ffffff;
            border: 1px solid rgba(16, 185, 129, 0.4);
            padding: 7px 15px;
            border-radius: 9px;
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            box-shadow: 0 2px 8px rgba(16, 185, 129, 0.28);
            transition: all 0.22s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
            letter-spacing: 0.1px;
        }

        .btn-pay-action:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 14px rgba(16, 185, 129, 0.4);
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            color: #ffffff;
        }

        .btn-print-action {
            background: #ffffff;
            color: #1e40af;
            border: 1.5px solid #bfdbfe;
            padding: 6.5px 15px;
            border-radius: 9px;
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            transition: all 0.22s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
            box-shadow: 0 2px 6px rgba(37, 99, 235, 0.08);
            letter-spacing: 0.1px;
        }

        .btn-print-action i {
            color: #2563eb;
            font-size: 13px;
            transition: transform 0.2s ease;
        }

        .btn-print-action:hover {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: #ffffff !important;
            border-color: #2563eb;
            transform: translateY(-2px);
            box-shadow: 0 5px 14px rgba(37, 99, 235, 0.3);
            text-decoration: none;
        }

        .btn-print-action:hover i {
            color: #ffffff;
            transform: scale(1.1);
        }

        .btn-delete-action {
            background: #ffffff;
            color: #dc2626;
            border: 1.5px solid #fecaca;
            padding: 6.5px 12px;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: all 0.22s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
            box-shadow: 0 2px 6px rgba(220, 38, 38, 0.08);
            letter-spacing: 0.1px;
        }

        .btn-delete-action i {
            color: #dc2626;
            font-size: 12px;
            transition: transform 0.2s ease;
        }

        .btn-delete-action:hover {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: #ffffff !important;
            border-color: #dc2626;
            transform: translateY(-2px);
            box-shadow: 0 5px 14px rgba(220, 38, 38, 0.3);
            text-decoration: none;
        }

        .btn-delete-action:hover i {
            color: #ffffff;
            transform: scale(1.1);
        }

        /* Modal Styles */
        .custom-modal-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.65);
            backdrop-filter: blur(4px);
            z-index: 9999;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .custom-modal-card {
            background: #ffffff;
            width: 100%;
            max-width: 520px;
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-soft);
            box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.25);
            overflow: hidden;
            animation: modalFadeIn 0.2s ease-out;
        }

        @keyframes modalFadeIn {
            from { opacity: 0; transform: scale(0.96); }
            to { opacity: 1; transform: scale(1); }
        }

        .modal-header-bar {
            padding: 18px 24px;
            border-bottom: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #f8fafc;
        }

        .modal-header-bar h3 {
            margin: 0;
            font-size: 16px;
            font-weight: 800;
            color: var(--brand-dark);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .modal-content-form {
            padding: 22px 24px;
        }

        .form-group-modal {
            margin-bottom: 16px;
        }

        .form-group-modal label {
            display: block;
            font-size: 12.5px;
            font-weight: 700;
            color: var(--text-heading);
            margin-bottom: 6px;
        }

        .form-control-modal {
            width: 100%;
            padding: 10px 14px;
            border-radius: var(--radius-md);
            border: 1px solid #cbd5e1;
            font-size: 13.5px;
            color: var(--brand-dark);
            box-sizing: border-box;
            background: #ffffff;
            font-family: inherit;
        }

        .form-control-modal:focus {
            outline: none;
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
        }

        .modal-footer-bar {
            padding: 16px 24px;
            border-top: 1px solid var(--border-soft);
            background: #f8fafc;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .btn-modal-cancel {
            padding: 9px 18px;
            border-radius: var(--radius-md);
            background: #e2e8f0;
            color: #334155;
            font-weight: 600;
            font-size: 13px;
            border: none;
            cursor: pointer;
        }

        .btn-modal-confirm {
            padding: 9px 22px;
            border-radius: var(--radius-md);
            background: linear-gradient(135deg, #10b981, #059669);
            color: #ffffff;
            font-weight: 700;
            font-size: 13px;
            border: none;
            cursor: pointer;
            box-shadow: 0 3px 10px rgba(16, 185, 129, 0.25);
        }

        .empty-placeholder {
            text-align: center;
            padding: 50px 20px;
            color: var(--text-muted);
        }

        .empty-placeholder i {
            font-size: 44px;
            color: #cbd5e1;
            margin-bottom: 12px;
        }

        .close-modal-icon {
            background: none;
            border: none;
            font-size: 22px;
            color: #64748b;
            cursor: pointer;
            line-height: 1;
            padding: 4px;
        }

        .close-modal-icon:hover {
            color: #0f172a;
        }

        .input-symbol-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-symbol-wrap .symbol-prefix {
            position: absolute;
            left: 12px;
            font-weight: 700;
            color: #64748b;
            font-size: 14px;
            pointer-events: none;
        }

        .input-symbol-wrap .has-prefix {
            padding-left: 28px !important;
        }
    </style>
</head>
<body class="dashboard-body">

<div class="dashboard-wrapper" style="display: flex; min-height: 100vh;">
    <!-- Sidebar Navigation -->
    <?php $this->load->view('institution/includes/sidebar', array('institution' => $institution)); ?>

    <!-- Main Workspace Container -->
    <div class="main-content-wrap" style="flex: 1; display: flex; flex-direction: column; min-width: 0;">
        <!-- Top App Header -->
        <?php $this->load->view('institution/includes/header', array('institution' => $institution)); ?>

        <div class="content-body" style="padding: 24px; flex: 1;">
            
            <!-- Breadcrumbs / Top Actions -->
            <div class="page-header-wrap">
                <div>
                    <h1 class="page-title">
                        <i class="fa-solid fa-file-invoice-dollar" style="color: #f59e0b;"></i>
                        Student Fees Invoices & Payments Counter
                    </h1>
                    <p class="page-subtitle">Accept cash/gateway fee collections, view student bill vouchers, and track paid & due balances</p>
                </div>
                <div class="header-actions">
                    <button type="button" class="btn-compose-primary" onclick="openCreateInvoiceModal()" style="background: linear-gradient(135deg, #2563eb, #1d4ed8); border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 8px;">
                        <i class="fa-solid fa-plus-circle"></i> Create Student Bill
                    </button>
                    <a href="<?php echo site_url('institution/accounting_due_invoice'); ?>" class="btn-action-outline">
                        <i class="fa-solid fa-clock"></i> Due & Overdue Invoices
                    </a>
                    <a href="<?php echo site_url('institution/accounting_fees_allocation'); ?>" class="btn-action-outline">
                        <i class="fa-solid fa-users-gear"></i> Allocate Class Fees
                    </a>
                </div>
            </div>

            <!-- Flash Alerts -->
            <?php if (!empty($success)): ?>
                <div style="background: #dcfce7; border: 1px solid #bbf7d0; color: #166534; padding: 12px 18px; border-radius: 12px; font-size: 13.5px; font-weight: 600; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-circle-check" style="font-size: 16px;"></i> <?php echo $success; ?>
                </div>
            <?php endif; ?>
            <?php if (!empty($error)): ?>
                <div style="background: #fee2e2; border: 1px solid #fecaca; color: #991b1b; padding: 12px 18px; border-radius: 12px; font-size: 13.5px; font-weight: 600; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-triangle-exclamation" style="font-size: 16px;"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <?php
                $cur_page = isset($page) ? intval($page) : 1;
                $pp = isset($per_page) ? intval($per_page) : 50;
                $tot_pages = isset($total_pages) ? intval($total_pages) : 1;
                $total_invoices = isset($stats['total_invoices']) ? intval($stats['total_invoices']) : count($invoices ?? []);
                $paid_invoices = isset($stats['paid_invoices']) ? intval($stats['paid_invoices']) : 0;
                $due_invoices_count = isset($stats['due_invoices_count']) ? intval($stats['due_invoices_count']) : 0;
                $total_collected = isset($stats['total_collected']) ? floatval($stats['total_collected']) : 0;
                $total_outstanding = isset($stats['total_outstanding']) ? floatval($stats['total_outstanding']) : 0;
                $range_start = $total_invoices > 0 ? (($cur_page - 1) * $pp + 1) : 0;
                $range_end = $total_invoices > 0 ? min($total_invoices, ($cur_page - 1) * $pp + count($invoices ?? [])) : 0;
                $qs_base = array();
                if (!empty($status_filter)) $qs_base['status'] = $status_filter;
                if (!empty($search)) $qs_base['q'] = $search;
            ?>

            <!-- KPI Metric Cards -->
            <div class="kpi-row">
                <div class="kpi-card">
                    <div class="kpi-icon-wrap kpi-icon-amber">
                        <i class="fa-solid fa-file-invoice"></i>
                    </div>
                    <div class="kpi-details">
                        <div class="kpi-label">Total Invoices</div>
                        <div class="kpi-val"><?php echo number_format($total_invoices); ?></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap kpi-icon-green">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <div class="kpi-details">
                        <div class="kpi-label">Total Collected</div>
                        <div class="kpi-val">৳<?php echo number_format($total_collected, 2); ?></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap kpi-icon-red">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                    </div>
                    <div class="kpi-details">
                        <div class="kpi-label">Due / Outstanding</div>
                        <div class="kpi-val">৳<?php echo number_format($total_outstanding, 2); ?></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap kpi-icon-blue">
                        <i class="fa-solid fa-cash-register"></i>
                    </div>
                    <div class="kpi-details">
                        <div class="kpi-label">Fully Cleared</div>
                        <div class="kpi-val"><?php echo number_format($paid_invoices); ?></div>
                    </div>
                </div>
            </div>

            <!-- Quick Collect Panel (Roll / Name / Phone Search -> Multi-Fee & Partial Pay) -->
            <div class="content-card" style="margin-bottom: 22px; border: 1.5px solid #a7f3d0; background: linear-gradient(135deg, #f0fdf4 0%, #ffffff 60%);">
                <div class="card-header-bar" style="background: transparent; border-bottom: 1px solid #d1fae5;">
                    <div>
                        <h2 class="card-header-title" style="color: #065f46;">
                            <i class="fa-solid fa-bolt" style="color: #10b981;"></i>
                            Quick Collect (Search by Roll / Name / Phone)
                        </h2>
                        <div style="font-size: 12px; color: #047857; margin-top: 2px;">Select a student to pay multiple months/fees together, apply partial payment or waiver, print receipt &amp; send SMS receipt.</div>
                    </div>
                    <div style="position: relative; min-width: 300px; flex: 1; max-width: 440px;">
                        <i class="fa-solid fa-magnifying-glass" style="position:absolute; left:12px; top:50%; transform:translateY(-50%); color:#059669; font-size:13px;"></i>
                        <input type="text" id="qcSearchInput" class="search-input-box" style="padding-left:36px; border-color:#6ee7b7; background:#fff;" placeholder="Type Roll No, Student Name, or Phone..." oninput="qcFilterStudents()" onfocus="qcFilterStudents()" autocomplete="off">
                        <div id="qcDropdown" style="display:none; position:absolute; left:0; right:0; top:100%; margin-top:4px; background:#fff; border:1px solid #cbd5e1; border-radius:10px; box-shadow:0 12px 28px rgba(15,23,42,0.16); max-height:280px; overflow-y:auto; z-index:200;"></div>
                    </div>
                </div>
                <div id="qcBody" style="display:none; padding: 16px 22px;">
                    <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px; margin-bottom:12px; background:#ecfdf5; border:1px solid #a7f3d0; padding:10px 14px; border-radius:10px;">
                        <div id="qcStudentInfo" style="font-size:13.5px; color:#064e3b; font-weight:700;"></div>
                        <button type="button" class="btn-action-outline" style="padding:5px 12px; font-size:12px;" onclick="qcClearStudent()"><i class="fa-solid fa-xmark"></i> Close</button>
                    </div>
                    <form method="POST" action="<?php echo site_url('institution/accounting_fees_invoice'); ?>" id="qcPayForm">
                        <input type="hidden" name="action" value="bulk_pay">
                        <input type="hidden" name="print_after" id="qcPrintAfter" value="0">
                        <div class="table-responsive-box" style="border:1px solid #e2e8f0; border-radius:10px; overflow:hidden; background:#fff;">
                            <table class="custom-tbl" style="margin:0;">
                                <thead>
                                    <tr>
                                        <th style="width:40px;"><input type="checkbox" id="qcCheckAll" checked onchange="qcToggleAll(this.checked)"></th>
                                        <th>Invoice / Fee Item</th>
                                        <th style="width:110px;">Due Date</th>
                                        <th style="width:110px;">Due (৳)</th>
                                        <th style="width:120px;">Discount (৳)</th>
                                        <th style="width:180px;">Discount Reason</th>
                                        <th style="width:130px;">Pay Now (৳)</th>
                                    </tr>
                                </thead>
                                <tbody id="qcDueRows"></tbody>
                            </table>
                        </div>
                        <div style="display:flex; flex-wrap:wrap; gap:12px; align-items:flex-end; justify-content:space-between; margin-top:14px; background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:12px 14px;">
                            <div style="display:flex; flex-wrap:wrap; gap:10px; align-items:flex-end;">
                                <div>
                                    <label style="display:block; font-size:11px; font-weight:700; color:#475569; margin-bottom:3px;">Payment Method</label>
                                    <select name="payment_method" class="filter-select-input" style="min-width:140px;">
                                        <option value="Cash">Cash</option>
                                        <option value="bKash">bKash</option>
                                        <option value="Nagad">Nagad</option>
                                        <option value="Rocket">Rocket</option>
                                        <option value="Bank Transfer">Bank Transfer</option>
                                    </select>
                                </div>
                                <div>
                                    <label style="display:block; font-size:11px; font-weight:700; color:#475569; margin-bottom:3px;">Waiver Reason (Global)</label>
                                    <input type="text" name="global_discount_reason" class="search-input-box" style="width:180px; padding-left:10px;" placeholder="e.g. Scholarship / Sibling">
                                </div>
                                <div>
                                    <label style="display:block; font-size:11px; font-weight:700; color:#475569; margin-bottom:3px;">Remarks / Ref</label>
                                    <input type="text" name="remarks" class="search-input-box" style="width:180px; padding-left:10px;" placeholder="Optional note">
                                </div>
                                <label style="display:inline-flex; align-items:center; gap:6px; font-size:12.5px; font-weight:700; color:#0f172a; padding-bottom:6px; cursor:pointer;">
                                    <input type="checkbox" name="send_sms_receipt" value="1" checked> Send SMS Receipt
                                </label>
                            </div>
                            <div style="display:flex; flex-wrap:wrap; gap:12px; align-items:center;">
                                <div style="text-align:right; font-size:12px; color:#475569;">
                                    <div>Selected: <strong id="qcSelCnt">0</strong> | Discount: <strong style="color:#dc2626;">৳<span id="qcTotDisc">0.00</span></strong></div>
                                    <div style="font-size:15px; font-weight:800; color:#059669;">Total Paying: ৳<span id="qcTotPay">0.00</span></div>
                                </div>
                                <button type="submit" class="btn-pay-action" style="padding:9px 16px;" onclick="document.getElementById('qcPrintAfter').value='0'">
                                    <i class="fa-solid fa-check"></i> Collect Payment
                                </button>
                                <button type="submit" class="btn-compose-primary" style="padding:9px 16px; background:linear-gradient(135deg,#2563eb,#1d4ed8);" onclick="document.getElementById('qcPrintAfter').value='1'">
                                    <i class="fa-solid fa-print"></i> Collect &amp; Print Receipt
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Content Card -->
            <div class="content-card">
                <div class="card-header-bar">
                    <h2 class="card-header-title">
                        <i class="fa-solid fa-list-check" style="color: #f59e0b;"></i>
                        Invoices Directory & Cash Counter (<?php echo number_format($total_invoices); ?>)
                    </h2>
                    <form class="filter-form-wrap" method="GET" action="<?php echo site_url('institution/accounting_fees_invoice'); ?>">
                        <select name="status" class="filter-select-input">
                            <option value="">All Invoice Statuses</option>
                            <option value="unpaid" <?php echo ($status_filter == 'unpaid') ? 'selected' : ''; ?>>Unpaid Only</option>
                            <option value="partially_paid" <?php echo ($status_filter == 'partially_paid') ? 'selected' : ''; ?>>Partially Paid</option>
                            <option value="paid" <?php echo ($status_filter == 'paid') ? 'selected' : ''; ?>>Fully Cleared</option>
                        </select>
                        <input type="text" name="q" class="search-input-box" style="width: auto; min-width: 220px;" placeholder="Search invoice no, student, roll..." value="<?php echo htmlspecialchars($search); ?>">
                        <button type="submit" class="btn-filter-action">
                            <i class="fa-solid fa-filter"></i> Apply Filter
                        </button>
                        <?php if (!empty($status_filter) || !empty($search)): ?>
                            <a href="<?php echo site_url('institution/accounting_fees_invoice'); ?>" style="font-size: 13px; color: #dc2626; font-weight: 700; text-decoration: none; padding: 6px 12px; background: #fee2e2; border-radius: 8px;">
                                <i class="fa-solid fa-xmark"></i> Reset
                            </a>
                        <?php endif; ?>
                    </form>
                </div>

                <!-- Live Client Search Toolbar -->
                <div class="table-search-bar">
                    <div class="search-box-wrap">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" id="invSearchBox" class="search-input-box" placeholder="Instant table search (invoice no, student name, fee title)..." onkeyup="filterInvoiceTable()">
                    </div>
                    <div style="font-size: 12px; color: var(--text-muted); font-weight: 600;">
                        Showing: <span id="visibleInvCount" style="color: var(--brand-dark); font-weight: 800;"><?php echo $range_start; ?>–<?php echo $range_end; ?></span> of <?php echo number_format($total_invoices); ?> invoices
                    </div>
                </div>

                <div class="table-responsive-box">
                    <table class="custom-tbl" id="invTable">
                        <thead>
                            <tr>
                                <th style="width: 13%;">Invoice No</th>
                                <th style="width: 20%;">Student Profile</th>
                                <th style="width: 15%;">Fee Category</th>
                                <th style="width: 10%;">Net Bill (৳)</th>
                                <th style="width: 9%;">Paid (৳)</th>
                                <th style="width: 9%;">Due (৳)</th>
                                <th style="width: 8%;">Status</th>
                                <th style="width: 16%; text-align: right;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($invoices)): ?>
                                <tr>
                                    <td colspan="8">
                                        <div class="empty-placeholder">
                                            <i class="fa-solid fa-file-invoice"></i>
                                            <h4 style="margin: 0 0 6px 0; font-size: 15px; color: var(--brand-dark);">No Fee Invoices Found</h4>
                                            <p style="margin: 0; font-size: 12.5px;">No fee invoices match the selected filter criteria.</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($invoices as $inv): 
                                    $sname = trim(($inv->first_name ?? '').' '.($inv->last_name ?? ''));
                                    if (empty($sname)) { $sname = 'Student #' . ($inv->student_id ?? 'N/A'); }
                                    $initial = strtoupper(substr($sname, 0, 1));
                                    $net_total = floatval($inv->amount ?? 0) + floatval($inv->fine ?? 0) - floatval($inv->discount ?? 0);
                                ?>
                                    <tr class="inv-row-item">
                                        <td>
                                            <span class="inv-badge-mono"><?php echo htmlspecialchars((string)($inv->invoice_no ?? '')); ?></span>
                                            <div style="font-size: 11px; color: var(--text-muted); margin-top: 3px;">
                                                Due: <?php echo date('d M, Y', strtotime($inv->due_date)); ?>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="student-meta-block">
                                                <div class="student-avatar"><?php echo $initial; ?></div>
                                                <div>
                                                    <div class="student-name-text"><?php echo htmlspecialchars($sname); ?></div>
                                                    <div style="font-size: 11px; color: var(--text-muted);">
                                                        Roll: <strong><?php echo htmlspecialchars($inv->roll_no ?: 'N/A'); ?></strong> &bull; ID: #<?php echo $inv->student_id; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div style="font-weight: 700; color: var(--brand-dark); font-size: 13px;">
                                                <?php echo htmlspecialchars((string)($inv->title ?? '')); ?>
                                            </div>
                                            <div style="font-size: 11px; color: var(--text-muted);">
                                                <?php echo htmlspecialchars($inv->fee_type_name ?: 'Standard Head'); ?>
                                            </div>
                                        </td>
                                        <td>
                                            <strong style="color: var(--brand-dark); font-size: 13.5px;">
                                                ৳<?php echo number_format($net_total, 2); ?>
                                            </strong>
                                        </td>
                                        <td>
                                            <span style="color: #16a34a; font-weight: 700; font-size: 13px;">
                                                ৳<?php echo number_format(floatval($inv->paid_amount ?? 0), 2); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span style="color: <?php echo ($inv->due_amount > 0) ? '#dc2626' : '#16a34a'; ?>; font-weight: 800; font-size: 13px;">
                                                ৳<?php echo number_format(floatval($inv->due_amount ?? 0), 2); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($inv->status === 'paid'): ?>
                                                <span class="status-pill paid">
                                                    <i class="fa-solid fa-circle-check"></i> Paid
                                                </span>
                                            <?php elseif ($inv->status === 'partially_paid'): ?>
                                                <span class="status-pill partially_paid">
                                                    <i class="fa-solid fa-clock"></i> Partial
                                                </span>
                                            <?php else: ?>
                                                <span class="status-pill unpaid">
                                                    <i class="fa-solid fa-circle-xmark"></i> Unpaid
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="text-align: right; white-space: nowrap;">
                                            <div style="display: inline-flex; align-items: center; gap: 5px; justify-content: flex-end;">
                                                <a href="<?php echo site_url('institution/accounting_invoice_print/' . $inv->id); ?>" target="_blank" class="btn-print-action" title="View &amp; Print / Download PDF Voucher">
                                                    <i class="fa-solid fa-print"></i> Voucher
                                                </a>
                                                <?php if ($inv->status !== 'paid'): ?>
                                                    <button type="button" class="btn-pay-action" onclick='openPayModal(<?php echo json_encode($inv, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP); ?>)' title="Collect Due Payment">
                                                        <i class="fa-solid fa-cash-register"></i> Collect
                                                    </button>
                                                <?php endif; ?>
                                                <?php if (floatval($inv->paid_amount ?? 0) > 0): ?>
                                                    <form method="POST" action="<?php echo site_url('institution/accounting_fees_invoice'); ?>" style="display:inline; margin:0;" onsubmit="return confirm('Send SMS receipt to guardian for invoice <?php echo htmlspecialchars((string)($inv->invoice_no ?? '')); ?>?');">
                                                        <input type="hidden" name="action" value="send_sms_receipt">
                                                        <input type="hidden" name="invoice_id" value="<?php echo $inv->id; ?>">
                                                        <button type="submit" class="btn-action-outline" style="padding:6px 10px; font-size:11.5px;" title="Send SMS Receipt">
                                                            <i class="fa-solid fa-comment-sms" style="color:#059669;"></i> SMS
                                                        </button>
                                                    </form>
                                                <?php endif; ?>
                                                <form method="POST" action="<?php echo site_url('institution/accounting_fees_invoice'); ?>" style="display: inline; margin: 0;" onsubmit="return confirm('Are you sure you want to delete invoice <?php echo htmlspecialchars((string)($inv->invoice_no ?? '')); ?>? This will permanently delete the invoice record.');">
                                                    <input type="hidden" name="action" value="delete_invoice">
                                                    <input type="hidden" name="invoice_id" value="<?php echo $inv->id; ?>">
                                                    <button type="submit" class="btn-delete-action" title="Delete Invoice">
                                                        <i class="fa-solid fa-trash-can"></i> Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <?php if ($tot_pages > 1): ?>
                    <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px; padding:14px 20px; border-top:1px solid var(--border-soft); background:#f8fafc;">
                        <span style="font-size:12.5px; color:var(--text-muted); font-weight:600;">
                            Page <strong style="color:var(--brand-dark);"><?php echo $cur_page; ?></strong> of <strong style="color:var(--brand-dark);"><?php echo $tot_pages; ?></strong> (<?php echo number_format($total_invoices); ?> total)
                        </span>
                        <div style="display:flex; align-items:center; gap:6px; flex-wrap:wrap;">
                            <?php if ($cur_page > 1): $qs_prev = http_build_query(array_merge($qs_base, array('page' => $cur_page - 1))); ?>
                                <a href="<?php echo site_url('institution/accounting_fees_invoice') . '?' . $qs_prev; ?>" class="btn-action-outline" style="padding:6px 12px; font-size:12px;">&laquo; Prev</a>
                            <?php endif; ?>
                            <?php
                                $p_start = max(1, $cur_page - 2);
                                $p_end = min($tot_pages, $cur_page + 2);
                                for ($pi = $p_start; $pi <= $p_end; $pi++):
                                    $qs_p = http_build_query(array_merge($qs_base, array('page' => $pi)));
                                    $is_cur = ($pi === $cur_page);
                            ?>
                                <a href="<?php echo site_url('institution/accounting_fees_invoice') . '?' . $qs_p; ?>" class="btn-action-outline" style="padding:6px 12px; font-size:12px;<?php echo $is_cur ? ' background:#f59e0b; color:#fff; border-color:#f59e0b;' : ''; ?>"><?php echo $pi; ?></a>
                            <?php endfor; ?>
                            <?php if ($cur_page < $tot_pages): $qs_next = http_build_query(array_merge($qs_base, array('page' => $cur_page + 1))); ?>
                                <a href="<?php echo site_url('institution/accounting_fees_invoice') . '?' . $qs_next; ?>" class="btn-action-outline" style="padding:6px 12px; font-size:12px;">Next &raquo;</a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </div>
</div>

<!-- Modal: Pay Invoice -->
<div id="payModal" class="custom-modal-backdrop">
    <div class="custom-modal-card">
        <div class="modal-header-bar">
            <h3><i class="fa-solid fa-cash-register" style="color: #10b981;"></i> Collect Student Fee Payment</h3>
            <button type="button" style="background: none; border: none; font-size: 20px; color: #94a3b8; cursor: pointer;" onclick="closePayModal()">&times;</button>
        </div>
        <form method="POST" action="<?php echo site_url('institution/accounting_fees_invoice'); ?>">
            <input type="hidden" name="action" value="pay">
            <input type="hidden" name="invoice_id" id="modalInvId" value="">

            <div class="modal-content-form">
                <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 14px 16px; margin-bottom: 16px;">
                    <div style="font-weight: 800; color: var(--brand-dark); font-size: 14px;" id="displayInvTitle">Invoice Details</div>
                    <div style="font-size: 12.5px; color: #64748b; margin-top: 4px;" id="displayInvStudent">Student info & due balance</div>
                </div>

                <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                    <div class="form-group-modal">
                        <label for="modalPayAmount">Payment Amount (৳) <span style="color: #ef4444;">*</span></label>
                        <input type="number" step="0.01" min="0" name="pay_amount" id="modalPayAmount" class="form-control-modal" required>
                    </div>
                    <div class="form-group-modal">
                        <label for="modalPayDiscount">Discount / Waiver (৳)</label>
                        <input type="number" step="0.01" min="0" name="discount" id="modalPayDiscount" class="form-control-modal" value="0" placeholder="0.00">
                    </div>
                </div>

                <div class="form-group-modal">
                    <label for="modalPayDiscountReason">Discount / Waiver Reason (Optional — actor is recorded)</label>
                    <input type="text" name="discount_reason" id="modalPayDiscountReason" class="form-control-modal" placeholder="e.g. Merit Scholarship / Financial Aid / Sibling">
                </div>

                <div class="form-group-modal">
                    <label for="paymentMethod">Payment Method Channel</label>
                    <select name="payment_method" id="paymentMethod" class="form-control-modal">
                        <option value="Cash">Cash at Counter</option>
                        <option value="bKash">bKash Merchant</option>
                        <option value="Nagad">Nagad</option>
                        <option value="Rocket">Rocket</option>
                        <option value="Bank Transfer">Bank Transfer / Cheque</option>
                    </select>
                </div>

                <div class="form-group-modal">
                    <label for="receiptRemarks">Receipt Reference / Remarks</label>
                    <input type="text" name="remarks" id="receiptRemarks" class="form-control-modal" placeholder="e.g. Counter Money Receipt #MR-409">
                </div>

                <div style="display:flex; gap:18px; flex-wrap:wrap; margin-top:8px;">
                    <label style="display:inline-flex; align-items:center; gap:6px; font-size:12.5px; font-weight:700; color:#0f172a; cursor:pointer;">
                        <input type="checkbox" name="send_sms_receipt" value="1" checked> Send SMS Receipt
                    </label>
                    <label style="display:inline-flex; align-items:center; gap:6px; font-size:12.5px; font-weight:700; color:#1d4ed8; cursor:pointer;">
                        <input type="checkbox" name="print_after" value="1"> Print Receipt after Save
                    </label>
                </div>
            </div>

            <div class="modal-footer-bar">
                <button type="button" class="btn-modal-cancel" onclick="closePayModal()">Cancel</button>
                <button type="submit" class="btn-modal-confirm">
                    <i class="fa-solid fa-check"></i> Confirm Payment Collection
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Create New Student Bill (Fees Type Select kore Bill) -->
<div id="createInvoiceModal" class="custom-modal-backdrop" style="display: none;">
    <div class="custom-modal-card" style="max-width: 620px;">
        <div class="modal-header-bar" style="background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);">
            <div>
                <h3 class="modal-title-text" style="color: #1e3a8a;">
                    <i class="fa-solid fa-file-circle-plus" style="color: #2563eb; margin-right: 6px;"></i>
                    Create Student Bill / Invoice
                </h3>
                <p style="margin: 2px 0 0; font-size: 12.5px; color: #3b82f6;">Select student &amp; fee type to generate custom or recurring bill</p>
            </div>
            <button type="button" class="close-modal-icon" onclick="closeCreateInvoiceModal()">&times;</button>
        </div>

        <form method="POST" action="<?php echo site_url('institution/accounting_fees_invoice'); ?>">
            <input type="hidden" name="action" value="create_invoice">

            <div class="modal-body-content">
                <!-- Student Select -->
                <div class="form-group-modal">
                    <label class="form-label-modal">Select Student <span style="color: #ef4444;">*</span></label>
                    <select name="student_id" id="modalStudentSelect" class="form-control-modal" required style="font-weight: 600;">
                        <option value="">-- Choose Student (Search by Class/Roll/Name) --</option>
                        <?php foreach (($students ?? []) as $st): ?>
                            <option value="<?php echo $st->id; ?>">
                                [Class: <?php echo htmlspecialchars($st->class_name ?: 'General'); ?> | Roll: #<?php echo htmlspecialchars($st->roll_no ?: '-'); ?>] 
                                <?php echo htmlspecialchars(trim(($st->first_name ?? '') . ' ' . ($st->last_name ?? ''))); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Fees Type Select -->
                <div class="form-group-modal">
                    <label class="form-label-modal">
                        Fees Type <span style="color: #ef4444;">*</span>
                    </label>
                    <select name="fees_type_id" id="modalFeesTypeSelect" class="form-control-modal" required onchange="onFeeTypeSelected(this)">
                        <option value="">-- Choose Fee Type --</option>
                        <?php foreach (($fees_types ?? []) as $ft): ?>
                            <option value="<?php echo $ft->id; ?>">
                                <?php echo htmlspecialchars((string)($ft->name ?? '')); ?> <?php echo !empty($ft->code) ? ('(' . htmlspecialchars((string)($ft->code ?? '')) . ')') : ''; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                    <!-- Amount -->
                    <div class="form-group-modal">
                        <label class="form-label-modal">Bill Amount <span style="color: #ef4444;">*</span></label>
                        <div class="input-symbol-wrap">
                            <span class="symbol-prefix">৳</span>
                            <input type="number" step="0.01" name="amount" id="modalBillAmount" class="form-control-modal has-prefix" required placeholder="0.00" oninput="calculateModalBillNet()">
                        </div>
                    </div>

                    <!-- Discount -->
                    <div class="form-group-modal">
                        <label class="form-label-modal">Discount / Waiver</label>
                        <div class="input-symbol-wrap">
                            <span class="symbol-prefix" style="color: #dc2626;">-৳</span>
                            <input type="number" step="0.01" name="discount" id="modalBillDiscount" class="form-control-modal has-prefix" placeholder="0.00" oninput="calculateModalBillNet()">
                        </div>
                    </div>
                </div>

                <!-- Net Payable Summary Box -->
                <div style="background: #f8fafc; border: 1.5px dashed #cbd5e1; border-radius: 8px; padding: 10px 14px; margin-bottom: 16px; display: flex; justify-content: space-between; align-items: center;">
                    <span style="font-size: 13px; font-weight: 700; color: #475569;">Net Payable Bill:</span>
                    <strong id="modalNetPayableText" style="font-size: 17px; color: #2563eb;">৳ 0.00</strong>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                    <!-- Payment Status -->
                    <div class="form-group-modal">
                        <label class="form-label-modal">Payment Status <span style="color: #ef4444;">*</span></label>
                        <select name="payment_status" id="modalBillPaymentStatus" class="form-control-modal" onchange="onModalPaymentStatusChange(this.value)">
                            <option value="unpaid">Unpaid (Full Due)</option>
                            <option value="paid">Paid (Instant Clearance)</option>
                            <option value="partially_paid">Partially Paid</option>
                        </select>
                    </div>

                    <!-- Due Date -->
                    <div class="form-group-modal">
                        <label class="form-label-modal">Due Date</label>
                        <input type="date" name="due_date" class="form-control-modal" value="<?php echo date('Y-m-d', strtotime('+15 days')); ?>">
                    </div>
                </div>

                <div id="modalPaidAmountRow" style="display: none; grid-template-columns: 1fr 1fr; gap: 14px; margin-top: 10px;">
                    <!-- Paid Amount Now -->
                    <div class="form-group-modal">
                        <label class="form-label-modal">Paid Amount Now <span style="color: #ef4444;">*</span></label>
                        <div class="input-symbol-wrap">
                            <span class="symbol-prefix" style="color: #10b981;">৳</span>
                            <input type="number" step="0.01" name="paid_amount" id="modalBillPaidAmount" class="form-control-modal has-prefix" placeholder="0.00">
                        </div>
                    </div>

                    <!-- Payment Method -->
                    <div class="form-group-modal">
                        <label class="form-label-modal">Payment Method</label>
                        <select name="payment_method" class="form-control-modal">
                            <option value="Cash">Cash</option>
                            <option value="bKash">bKash</option>
                            <option value="Nagad">Nagad</option>
                            <option value="Rocket">Rocket</option>
                            <option value="Bank">Bank Deposit</option>
                        </select>
                    </div>
                </div>

                <!-- Remarks & Discount Reason -->
                <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-top: 10px;">
                    <div class="form-group-modal">
                        <label class="form-label-modal">Discount / Waiver Reason</label>
                        <input type="text" name="discount_reason" class="form-control-modal" placeholder="e.g. Scholarship / Sibling">
                    </div>
                    <div class="form-group-modal">
                        <label class="form-label-modal">Remarks / Note</label>
                        <input type="text" name="remarks" class="form-control-modal" placeholder="e.g. Monthly tuition fee">
                    </div>
                </div>
            </div>

            <div class="modal-footer-bar">
                <button type="button" class="btn-modal-cancel" onclick="closeCreateInvoiceModal()">Cancel</button>
                <button type="submit" class="btn-modal-confirm" style="background: linear-gradient(135deg, #2563eb, #1d4ed8); box-shadow: 0 3px 10px rgba(37, 99, 235, 0.25);">
                    <i class="fa-solid fa-file-invoice"></i> Generate Student Bill
                </button>
            </div>
        </form>
    </div>
</div>

<script>
const QC_STUDENTS = <?php echo json_encode($quick_students ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
const QC_DUES = <?php echo json_encode($due_by_student ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;

function qcEsc(s) {
    return String(s || '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

function qcFilterStudents() {
    const q = (document.getElementById('qcSearchInput').value || '').trim().toLowerCase();
    const dd = document.getElementById('qcDropdown');
    const matches = QC_STUDENTS.filter(s => {
        if (!q) return s.due_cnt > 0;
        return (s.roll || '').toLowerCase().includes(q)
            || (s.name || '').toLowerCase().includes(q)
            || (s.phone || '').toLowerCase().includes(q)
            || (s.class || '').toLowerCase().includes(q);
    }).slice(0, 25);

    if (!matches.length) {
        dd.innerHTML = '<div style="padding:12px 14px; font-size:12.5px; color:#64748b;">No matching student found.</div>';
        dd.style.display = 'block';
        return;
    }
    dd.innerHTML = matches.map(s => `
        <div onclick="qcSelectStudent(${s.id})" style="padding:10px 14px; cursor:pointer; border-bottom:1px solid #f1f5f9; display:flex; justify-content:space-between; align-items:center;" onmouseover="this.style.background='#f0fdf4'" onmouseout="this.style.background='#fff'">
            <div>
                <div style="font-weight:700; font-size:13px; color:#0f172a;">${qcEsc(s.name)} <span style="color:#059669;">(Roll: ${qcEsc(s.roll || '-')})</span></div>
                <div style="font-size:11.5px; color:#64748b;">${qcEsc(s.class)}${s.section ? ' - ' + qcEsc(s.section) : ''} &bull; ${qcEsc(s.phone || 'No phone')}</div>
            </div>
            <div style="text-align:right; font-size:12px;">
                <strong style="color:${s.due_sum > 0 ? '#dc2626' : '#16a34a'};">৳${Number(s.due_sum).toFixed(2)}</strong>
                <div style="font-size:10.5px; color:#64748b;">${s.due_cnt} due</div>
            </div>
        </div>
    `).join('');
    dd.style.display = 'block';
}

function qcSelectStudent(id) {
    document.getElementById('qcDropdown').style.display = 'none';
    const st = QC_STUDENTS.find(x => x.id === id);
    if (!st) return;
    const dues = QC_DUES[id] || [];
    document.getElementById('qcSearchInput').value = st.name + ' (Roll: ' + (st.roll || '-') + ')';
    document.getElementById('qcStudentInfo').innerHTML = `${qcEsc(st.name)} &bull; Roll: #${qcEsc(st.roll || '-')} &bull; ${qcEsc(st.class)}${st.section ? ' (' + qcEsc(st.section) + ')' : ''} &bull; Guardian: ${qcEsc(st.guardian || 'Guardian')} (${qcEsc(st.phone || 'No phone')})`;
    const tbody = document.getElementById('qcDueRows');
    if (!dues.length) {
        tbody.innerHTML = '<tr><td colspan="7" style="text-align:center; padding:18px; color:#16a34a; font-weight:700;">Zero due invoices for this student!</td></tr>';
    } else {
        tbody.innerHTML = dues.map(d => `
            <tr>
                <td><input type="checkbox" name="invoice_ids[]" value="${d.id}" class="qc-inv-chk" data-due="${d.due_amount}" checked onchange="qcRecalc()"></td>
                <td>
                    <div style="font-weight:700; color:#0f172a; font-size:13px;">${qcEsc(d.title)}</div>
                    <div style="font-size:11px; color:#64748b;">${qcEsc(d.invoice_no)}</div>
                </td>
                <td style="font-size:12px;">${qcEsc(d.due_date || '-')}</td>
                <td style="font-weight:800; color:#dc2626;">৳${Number(d.due_amount).toFixed(2)}</td>
                <td><input type="number" step="0.01" min="0" max="${d.due_amount}" name="discounts[${d.id}]" class="search-input-box qc-disc" data-id="${d.id}" data-due="${d.due_amount}" value="0" style="padding-left:8px; width:100px;" oninput="qcOnDisc(this)"></td>
                <td><input type="text" name="discount_reasons[${d.id}]" class="search-input-box" placeholder="Reason..." style="padding-left:8px;"></td>
                <td><input type="number" step="0.01" min="0" max="${d.due_amount}" name="pay_amounts[${d.id}]" id="qcPay_${d.id}" class="search-input-box qc-pay" value="${Number(d.due_amount).toFixed(2)}" style="padding-left:8px; width:110px; font-weight:700;" oninput="qcRecalc()"></td>
            </tr>
        `).join('');
    }
    document.getElementById('qcBody').style.display = 'block';
    document.getElementById('qcCheckAll').checked = true;
    qcRecalc();
}

function qcOnDisc(el) {
    const id = el.dataset.id;
    const due = parseFloat(el.dataset.due || 0);
    const disc = Math.max(0, Math.min(due, parseFloat(el.value || 0)));
    const payEl = document.getElementById('qcPay_' + id);
    if (payEl) payEl.value = Math.max(0, due - disc).toFixed(2);
    qcRecalc();
}

function qcToggleAll(checked) {
    document.querySelectorAll('.qc-inv-chk').forEach(cb => cb.checked = checked);
    qcRecalc();
}

function qcRecalc() {
    let cnt = 0, totDisc = 0, totPay = 0;
    document.querySelectorAll('.qc-inv-chk').forEach(cb => {
        if (!cb.checked) return;
        cnt++;
        const id = cb.value;
        const dEl = document.querySelector('.qc-disc[data-id="' + id + '"]');
        const pEl = document.getElementById('qcPay_' + id);
        totDisc += Math.max(0, parseFloat(dEl ? dEl.value : 0) || 0);
        totPay  += Math.max(0, parseFloat(pEl ? pEl.value : 0) || 0);
    });
    document.getElementById('qcSelCnt').textContent = cnt;
    document.getElementById('qcTotDisc').textContent = totDisc.toFixed(2);
    document.getElementById('qcTotPay').textContent = totPay.toFixed(2);
}

function qcClearStudent() {
    document.getElementById('qcBody').style.display = 'none';
    document.getElementById('qcSearchInput').value = '';
}

document.addEventListener('click', function(e) {
    const dd = document.getElementById('qcDropdown');
    const inp = document.getElementById('qcSearchInput');
    if (dd && inp && !dd.contains(e.target) && e.target !== inp) dd.style.display = 'none';
});

function openCreateInvoiceModal() {
    document.getElementById('createInvoiceModal').style.display = 'flex';
}

function closeCreateInvoiceModal() {
    document.getElementById('createInvoiceModal').style.display = 'none';
}

function onFeeTypeSelected(sel) {
    calculateModalBillNet();
}

function onModalPaymentStatusChange(status) {
    const row = document.getElementById('modalPaidAmountRow');
    const paidInput = document.getElementById('modalBillPaidAmount');
    if (status === 'partially_paid') {
        row.style.display = 'grid';
    } else if (status === 'paid') {
        row.style.display = 'grid';
        paidInput.value = document.getElementById('modalBillAmount').value || '';
    } else {
        row.style.display = 'none';
        paidInput.value = '0';
    }
}

function calculateModalBillNet() {
    const amt = parseFloat(document.getElementById('modalBillAmount').value || 0);
    const disc = parseFloat(document.getElementById('modalBillDiscount').value || 0);
    const net = Math.max(0, amt - disc);
    document.getElementById('modalNetPayableText').innerText = '৳ ' + net.toFixed(2);

    const status = document.getElementById('modalBillPaymentStatus').value;
    if (status === 'paid') {
        document.getElementById('modalBillPaidAmount').value = net.toFixed(2);
    }
}

function openPayModal(inv) {
    const studentName = ((inv.first_name || '') + ' ' + (inv.last_name || '')).trim() || ('Student #' + inv.student_id);
    document.getElementById('modalInvId').value = inv.id;
    document.getElementById('displayInvTitle').innerText = inv.title + ' (' + inv.invoice_no + ')';
    document.getElementById('displayInvStudent').innerText = 'Student: ' + studentName + ' (Roll: ' + (inv.roll_no || 'N/A') + ') | Current Due: ৳' + parseFloat(inv.due_amount).toFixed(2);
    document.getElementById('modalPayAmount').value = inv.due_amount;
    document.getElementById('payModal').style.display = 'flex';
}

function closePayModal() {
    document.getElementById('payModal').style.display = 'none';
}

function filterInvoiceTable() {
    const q = document.getElementById('invSearchBox').value.toLowerCase();
    const rows = document.querySelectorAll('.inv-row-item');
    let visible = 0;

    rows.forEach(row => {
        const text = row.innerText.toLowerCase();
        if (text.includes(q)) {
            row.style.display = '';
            visible++;
        } else {
            row.style.display = 'none';
        }
    });

    document.getElementById('visibleInvCount').textContent = visible;
}

// Close on backdrop click
window.onclick = function(event) {
    const payModal = document.getElementById('payModal');
    const createModal = document.getElementById('createInvoiceModal');
    if (event.target === payModal) {
        closePayModal();
    }
    if (event.target === createModal) {
        closeCreateInvoiceModal();
    }
}
</script>

</body>
</html>
