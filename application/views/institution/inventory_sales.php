<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Inventory Sales Billing', 'institution' => $institution)); ?>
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

        .btn-modern-primary {
            background: linear-gradient(135deg, var(--brand-primary), var(--brand-primary-hover));
            color: #ffffff !important;
            padding: 10px 20px;
            border-radius: var(--radius-md);
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: none;
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.28);
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            text-decoration: none;
        }

        .btn-modern-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(245, 158, 11, 0.38);
            color: #ffffff;
        }

        .btn-outline-neutral {
            background: #ffffff;
            color: var(--text-heading) !important;
            border: 1px solid var(--border-soft);
            padding: 9px 16px;
            border-radius: var(--radius-md);
            font-size: 13px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s ease;
            cursor: pointer;
            text-decoration: none;
        }

        .btn-outline-neutral:hover {
            background: #f1f5f9;
            border-color: #cbd5e1;
        }

        /* KPI Metric Cards */
        .kpi-metrics-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 18px;
            margin-bottom: 24px;
        }

        .kpi-card {
            background: var(--card-bg);
            border-radius: var(--radius-lg);
            padding: 20px;
            border: 1px solid var(--border-soft);
            box-shadow: var(--shadow-card);
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            gap: 16px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .kpi-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-hover);
        }

        .kpi-icon {
            width: 50px;
            height: 50px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .kpi-icon.amber {
            background: rgba(245, 158, 11, 0.12);
            color: #d97706;
        }

        .kpi-icon.blue {
            background: rgba(59, 130, 246, 0.12);
            color: #2563eb;
        }

        .kpi-icon.emerald {
            background: rgba(16, 185, 129, 0.12);
            color: #059669;
        }

        .kpi-icon.rose {
            background: rgba(244, 63, 94, 0.12);
            color: #e11d48;
        }

        .kpi-info {
            flex: 1;
        }

        .kpi-label {
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-muted);
            margin-bottom: 4px;
        }

        .kpi-value {
            font-size: 24px;
            font-weight: 800;
            color: var(--brand-dark);
            line-height: 1.2;
        }

        .kpi-subtext {
            font-size: 11px;
            color: var(--text-muted);
            margin-top: 4px;
            font-weight: 500;
        }

        /* Card Panels */
        .content-card {
            background: var(--card-bg);
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-soft);
            box-shadow: var(--shadow-card);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .card-header-bar {
            padding: 18px 22px;
            border-bottom: 1px solid var(--border-soft);
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #ffffff;
            flex-wrap: wrap;
            gap: 12px;
        }

        .card-header-bar h2 {
            font-size: 15px;
            font-weight: 800;
            margin: 0;
            color: var(--brand-dark);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .header-tools {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        /* Filter Tabs */
        .filter-tab-group {
            display: inline-flex;
            background: #f1f5f9;
            padding: 3px;
            border-radius: var(--radius-md);
            gap: 3px;
        }

        .filter-tab-btn {
            border: none;
            background: transparent;
            padding: 6px 12px;
            font-size: 12px;
            font-weight: 700;
            color: var(--text-muted);
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .filter-tab-btn.active {
            background: #ffffff;
            color: var(--brand-dark);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
        }

        .search-box {
            position: relative;
            min-width: 200px;
        }

        .search-box i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 13px;
        }

        .search-input {
            width: 100%;
            padding: 9px 14px 9px 36px;
            border-radius: var(--radius-md);
            border: 1px solid var(--border-soft);
            background: #f8fafc;
            font-size: 13px;
            font-weight: 500;
            color: var(--text-heading);
            outline: none;
            transition: all 0.2s ease;
        }

        .search-input:focus {
            background: #ffffff;
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
        }

        .filter-select {
            padding: 9px 14px;
            border-radius: var(--radius-md);
            border: 1px solid var(--border-soft);
            background: #f8fafc;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-heading);
            outline: none;
            cursor: pointer;
        }

        /* Modern Table */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        .modern-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            text-align: left;
        }

        .modern-table th {
            background: #f8fafc;
            padding: 14px 18px;
            font-size: 12px;
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1px solid var(--border-soft);
            white-space: nowrap;
        }

        .modern-table td {
            padding: 16px 18px;
            font-size: 13px;
            color: var(--text-heading);
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        .modern-table tbody tr {
            transition: background 0.15s ease;
        }

        .modern-table tbody tr:hover {
            background: #fffcf7;
        }

        .bill-code-badge {
            font-family: 'JetBrains Mono', Consolas, monospace;
            background: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .customer-meta-cell {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .customer-avatar-box {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: linear-gradient(135deg, #f1f5f9, #e2e8f0);
            color: var(--text-heading);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            flex-shrink: 0;
            font-weight: 700;
        }

        .customer-name-text {
            font-size: 13.5px;
            font-weight: 700;
            color: var(--text-heading);
            margin: 0;
        }

        .customer-pill {
            font-size: 10.5px;
            font-weight: 700;
            padding: 2px 6px;
            border-radius: 4px;
            display: inline-block;
            margin-top: 3px;
            text-transform: uppercase;
        }

        .customer-pill.student {
            background: #e0f2fe;
            color: #0369a1;
        }

        .customer-pill.staff {
            background: #fef3c7;
            color: #b45309;
        }

        .customer-pill.other {
            background: #f1f5f9;
            color: #475569;
        }

        .qty-badge-out {
            font-weight: 800;
            color: #ea580c;
            background: #fff7ed;
            border: 1px solid #ffedd5;
            padding: 3px 9px;
            border-radius: 6px;
            font-size: 12px;
            display: inline-block;
        }

        .amount-highlight {
            font-weight: 800;
            color: var(--brand-dark);
            font-size: 14px;
        }

        /* Payment Badges */
        .payment-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11.5px;
            font-weight: 700;
            text-transform: capitalize;
            line-height: 1;
        }

        .payment-badge.paid {
            background: #ecfdf5;
            color: #059669;
            border: 1px solid #a7f3d0;
        }

        .payment-badge.partial {
            background: #fffbeb;
            color: #d97706;
            border: 1px solid #fde68a;
        }

        .payment-badge.due {
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
        }

        .status-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background-color: currentColor;
            display: inline-block;
        }

        /* Action Buttons */
        .action-btn-group {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 6px;
        }

        .btn-action-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            border: 1px solid var(--border-soft);
            background: #ffffff;
            color: var(--text-muted);
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
        }

        .btn-action-icon:hover {
            color: var(--brand-primary-hover);
            border-color: var(--brand-primary);
            background: var(--brand-primary-light);
        }

        .btn-action-icon.pay:hover {
            color: #059669;
            border-color: #6ee7b7;
            background: #ecfdf5;
        }

        .btn-action-icon.delete:hover {
            color: #ef4444;
            border-color: #fca5a5;
            background: #fef2f2;
        }

        /* Toast Alerts */
        .alert-banner {
            border-radius: var(--radius-md);
            padding: 14px 18px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 13px;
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

        /* Modal Styles */
        .modern-modal {
            display: none;
            position: fixed;
            z-index: 1050;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow-y: auto;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(4px);
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .modal-card {
            background: #ffffff;
            border-radius: var(--radius-lg);
            width: 100%;
            max-width: 580px;
            box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.25);
            border: 1px solid var(--border-soft);
            overflow: hidden;
            animation: modalScaleUp 0.25s ease-out;
        }

        @keyframes modalScaleUp {
            from { opacity: 0; transform: scale(0.96); }
            to { opacity: 1; transform: scale(1); }
        }

        .modal-head {
            padding: 18px 24px;
            background: #f8fafc;
            border-bottom: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .modal-head h3 {
            margin: 0;
            font-size: 16px;
            font-weight: 800;
            color: var(--brand-dark);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .modal-close-btn {
            background: transparent;
            border: none;
            color: var(--text-muted);
            font-size: 18px;
            cursor: pointer;
            border-radius: 8px;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }

        .modal-close-btn:hover {
            background: #e2e8f0;
            color: var(--brand-dark);
        }

        .modal-body {
            padding: 22px;
        }

        .form-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        @media (max-width: 600px) {
            .form-grid-2 {
                grid-template-columns: 1fr;
            }
        }

        .form-group-modern {
            margin-bottom: 14px;
        }

        .form-group-modern label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: var(--text-heading);
            margin-bottom: 6px;
        }

        .form-group-modern label span.req {
            color: #ef4444;
        }

        .input-modern {
            width: 100%;
            padding: 10px 14px;
            border-radius: var(--radius-md);
            border: 1px solid var(--border-soft);
            font-size: 13px;
            font-weight: 500;
            color: var(--text-heading);
            outline: none;
            box-sizing: border-box;
            background: #f8fafc;
            transition: all 0.2s ease;
        }

        .input-modern:focus {
            background: #ffffff;
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
        }

        .calc-preview-bar {
            background: linear-gradient(135deg, #ecfdf5, #d1fae5);
            border: 1px solid #a7f3d0;
            border-radius: var(--radius-md);
            padding: 12px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 8px;
        }

        .calc-preview-label {
            font-size: 13px;
            font-weight: 700;
            color: #065f46;
        }

        .calc-preview-amount {
            font-size: 18px;
            font-weight: 800;
            color: #047857;
        }

        .modal-actions {
            padding: 16px 22px;
            background: #f8fafc;
            border-top: 1px solid var(--border-soft);
            display: flex;
            justify-content: flex-end;
            gap: 12px;
        }

        /* Printable Slip Box */
        .bill-slip-box {
            border: 1px dashed #cbd5e1;
            border-radius: 12px;
            padding: 20px;
            background: #fafbfc;
        }

        .bill-slip-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 14px;
            margin-bottom: 16px;
        }

        .bill-grid-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 16px;
            font-size: 12.5px;
        }

        .bill-total-banner {
            background: #f1f5f9;
            border-radius: 8px;
            padding: 12px 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: 800;
            font-size: 15.5px;
            color: var(--brand-dark);
        }
    </style>
</head>
<body class="dashboard-body">
<div class="dashboard-container">
    <?php $this->load->view('institution/includes/sidebar', array('institution' => $institution)); ?>
    
    <div class="main-content">
        <?php $this->load->view('institution/includes/header', array('institution' => $institution)); ?>

        <div class="content-wrapper" style="padding: 24px 28px;">
            <!-- Top Page Header -->
            <div class="page-header-wrap">
                <div>
                    <h1 class="page-title">
                        <i class="fa-solid fa-cash-register" style="color: var(--brand-primary);"></i>
                        Inventory Sales & POS Billing
                    </h1>
                    <p class="page-subtitle">Record point-of-sale store bills to students, faculty, staff and general buyers</p>
                </div>
                <div class="header-actions">
                    <button type="button" class="btn-modern-primary" onclick="openNewSaleModal()">
                        <i class="fa-solid fa-plus-circle"></i> Create Sale Invoice
                    </button>
                    <a href="<?php echo base_url('institution/inventory_purchase'); ?>" class="btn-outline-neutral">
                        <i class="fa-solid fa-cart-shopping" style="color: var(--brand-primary);"></i> Purchases Log
                    </a>
                    <a href="<?php echo base_url('institution/inventory_product'); ?>" class="btn-outline-neutral">
                        <i class="fa-solid fa-boxes-stacked" style="color: var(--brand-primary);"></i> Products Roster
                    </a>
                </div>
            </div>

            <!-- Alerts -->
            <?php if (!empty($success)): ?>
                <div class="alert-banner success">
                    <span><i class="fa-solid fa-circle-check" style="margin-right: 8px;"></i> <?php echo $success; ?></span>
                    <button type="button" style="background:none; border:none; cursor:pointer; color:currentColor;" onclick="this.parentElement.remove();">&times;</button>
                </div>
            <?php endif; ?>
            <?php if (!empty($error)): ?>
                <div class="alert-banner error">
                    <span><i class="fa-solid fa-triangle-exclamation" style="margin-right: 8px;"></i> <?php echo $error; ?></span>
                    <button type="button" style="background:none; border:none; cursor:pointer; color:currentColor;" onclick="this.parentElement.remove();">&times;</button>
                </div>
            <?php endif; ?>

            <?php
                $total_sales_count = count($sales);
                $total_sold_qty = 0;
                $total_revenue = 0.0;
                $total_paid = 0.0;
                $total_due = 0.0;
                $count_paid = 0;
                $count_partial = 0;
                $count_due = 0;

                foreach ($sales as $s) {
                    $total_sold_qty += intval($s->quantity);
                    $total_amt = floatval($s->total_amount);
                    $paid_amt = floatval($s->paid_amount);
                    $due_amt = max(0, $total_amt - $paid_amt);

                    $total_revenue += $total_amt;
                    $total_paid += $paid_amt;
                    $total_due += $due_amt;

                    $pst = $s->payment_status ?? ($due_amt <= 0 ? 'paid' : ($paid_amt > 0 ? 'partial' : 'due'));
                    if ($pst === 'paid') $count_paid++;
                    elseif ($pst === 'partial') $count_partial++;
                    else $count_due++;
                }
            ?>

            <!-- KPI Metric Cards -->
            <div class="kpi-metrics-grid">
                <div class="kpi-card">
                    <div class="kpi-icon amber">
                        <i class="fa-solid fa-receipt"></i>
                    </div>
                    <div class="kpi-info">
                        <div class="kpi-label">Sales Invoices</div>
                        <div class="kpi-value"><?php echo $total_sales_count; ?></div>
                        <div class="kpi-subtext">Total bills generated</div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon blue">
                        <i class="fa-solid fa-cubes"></i>
                    </div>
                    <div class="kpi-info">
                        <div class="kpi-label">Total Units Sold</div>
                        <div class="kpi-value"><?php echo number_format($total_sold_qty); ?></div>
                        <div class="kpi-subtext">Items dispatched from stock</div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon emerald">
                        <i class="fa-solid fa-sack-dollar"></i>
                    </div>
                    <div class="kpi-info">
                        <div class="kpi-label">Collected Revenue</div>
                        <div class="kpi-value" style="color: #059669;">৳<?php echo number_format($total_paid, 2); ?></div>
                        <div class="kpi-subtext"><?php echo $count_paid; ?> fully paid bills</div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon rose">
                        <i class="fa-solid fa-hand-holding-dollar"></i>
                    </div>
                    <div class="kpi-info">
                        <div class="kpi-label">Receivables / Due</div>
                        <div class="kpi-value" style="color: #e11d48;">৳<?php echo number_format($total_due, 2); ?></div>
                        <div class="kpi-subtext"><?php echo $count_due + $count_partial; ?> bills with unpaid balance</div>
                    </div>
                </div>
            </div>

            <!-- Sales Registry Table -->
            <div class="content-card">
                <div class="card-header-bar">
                    <div style="display: flex; align-items: center; gap: 14px; flex-wrap: wrap;">
                        <h2>
                            <i class="fa-solid fa-list-check" style="color: var(--brand-primary);"></i>
                            Sales Invoices History (<?php echo $total_sales_count; ?>)
                        </h2>
                        <div class="filter-tab-group">
                            <button type="button" class="filter-tab-btn active" data-filter="all" onclick="filterSalesByPayment('all', this)">
                                All (<?php echo $total_sales_count; ?>)
                            </button>
                            <button type="button" class="filter-tab-btn" data-filter="paid" onclick="filterSalesByPayment('paid', this)">
                                Paid (<?php echo $count_paid; ?>)
                            </button>
                            <button type="button" class="filter-tab-btn" data-filter="partial" onclick="filterSalesByPayment('partial', this)">
                                Partial (<?php echo $count_partial; ?>)
                            </button>
                            <button type="button" class="filter-tab-btn" data-filter="due" onclick="filterSalesByPayment('due', this)">
                                Due (<?php echo $count_due; ?>)
                            </button>
                        </div>
                    </div>

                    <div class="header-tools">
                        <div class="search-box">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="text" id="salesSearchInput" class="search-input" placeholder="Search bill #, customer, item...">
                        </div>
                        <select id="custTypeFilterSelect" class="filter-select">
                            <option value="">All Customer Types</option>
                            <option value="student">Student</option>
                            <option value="staff">Staff / Teacher</option>
                            <option value="other">Other Buyer</option>
                        </select>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="modern-table" id="salesTable">
                        <thead>
                            <tr>
                                <th>Bill # & Date</th>
                                <th>Customer & Entity</th>
                                <th>Item Sold</th>
                                <th style="text-align: center;">Sold Qty</th>
                                <th style="text-align: right;">Unit Price</th>
                                <th style="text-align: right;">Total Bill</th>
                                <th style="text-align: right;">Paid & Due</th>
                                <th>Payment</th>
                                <th style="text-align: right;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($sales)): ?>
                                <?php foreach ($sales as $sl): ?>
                                    <?php 
                                        $type = strtolower($sl->customer_type ?: 'other');
                                        $total_b = floatval($sl->total_amount);
                                        $paid_b = floatval($sl->paid_amount);
                                        $due_b = max(0, $total_b - $paid_b);
                                        $pay_status = $sl->payment_status ?? ($due_b <= 0 ? 'paid' : ($paid_b > 0 ? 'partial' : 'due'));
                                        $u_sym = $sl->unit_symbol ?: ($sl->unit_name ?: 'pcs');
                                    ?>
                                    <tr data-payment="<?php echo $pay_status; ?>" data-custtype="<?php echo $type; ?>">
                                        <td>
                                            <div style="display: flex; flex-direction: column; gap: 4px;">
                                                <span class="bill-code-badge">
                                                    <i class="fa-solid fa-receipt"></i>
                                                    <?php echo htmlspecialchars((string)($sl->bill_no ?? '')); ?>
                                                </span>
                                                <span style="font-size: 11.5px; color: var(--text-muted); font-weight: 600;">
                                                    <i class="fa-solid fa-calendar-days" style="margin-right: 4px;"></i>
                                                    <?php echo date('d M, Y', strtotime($sl->sale_date)); ?>
                                                </span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="customer-meta-cell">
                                                <div class="customer-avatar-box">
                                                    <i class="fa-solid fa-user"></i>
                                                </div>
                                                <div>
                                                    <h4 class="customer-name-text"><?php echo htmlspecialchars($sl->customer_name ?: 'General Buyer'); ?></h4>
                                                    <span class="customer-pill <?php echo $type; ?>"><?php echo ucfirst($type); ?></span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div style="font-weight: 700; color: var(--text-heading);">
                                                <?php echo htmlspecialchars($sl->product_name ?: 'Item #' . $sl->product_id); ?>
                                            </div>
                                            <?php if (!empty($sl->product_code)): ?>
                                                <span style="font-size: 11px; color: var(--text-muted); font-family: monospace;">
                                                    Code: <?php echo htmlspecialchars((string)($sl->product_code ?? '')); ?>
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="text-align: center;">
                                            <span class="qty-badge-out">-<?php echo $sl->quantity; ?> <?php echo htmlspecialchars($u_sym); ?></span>
                                        </td>
                                        <td style="text-align: right; font-weight: 600;">
                                            ৳<?php echo number_format(floatval($sl->sale_price ?? 0), 2); ?>
                                        </td>
                                        <td style="text-align: right;">
                                            <span class="amount-highlight">৳<?php echo number_format($total_b, 2); ?></span>
                                        </td>
                                        <td style="text-align: right;">
                                            <div style="font-size: 12.5px; font-weight: 700; color: #059669;">
                                                Paid: ৳<?php echo number_format($paid_b, 2); ?>
                                            </div>
                                            <?php if ($due_b > 0): ?>
                                                <div style="font-size: 11.5px; font-weight: 700; color: #dc2626; margin-top: 2px;">
                                                    Due: ৳<?php echo number_format($due_b, 2); ?>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="payment-badge <?php echo $pay_status; ?>">
                                                <span class="status-dot"></span>
                                                <?php echo ucfirst($pay_status); ?>
                                            </span>
                                            <?php if (!empty($sl->remarks)): ?>
                                                <div style="font-size: 11px; color: var(--text-muted); margin-top: 3px;" title="<?php echo htmlspecialchars((string)($sl->remarks ?? '')); ?>">
                                                    <?php echo (strlen($sl->remarks) > 20) ? htmlspecialchars(substr((string)($sl->remarks ?? ''), 0, 18)) . '...' : htmlspecialchars((string)($sl->remarks ?? '')); ?>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td style="text-align: right;">
                                            <div class="action-btn-group">
                                                <!-- View / Print Cash Memo Modal -->
                                                <button type="button" 
                                                        class="btn-action-icon" 
                                                        title="Print Sales Memo / Cash Receipt"
                                                        onclick="openSalesReceiptModal(<?php echo htmlspecialchars(json_encode($sl), ENT_QUOTES, 'UTF-8'); ?>)">
                                                    <i class="fa-solid fa-print"></i>
                                                </button>

                                                <!-- Quick Payment Status Updater Modal -->
                                                <button type="button" 
                                                        class="btn-action-icon pay" 
                                                        title="Update Payment Amount / Status"
                                                        onclick="openUpdateSalesPaymentModal(<?php echo $sl->id; ?>, '<?php echo htmlspecialchars(addslashes($sl->bill_no)); ?>', <?php echo $total_b; ?>, <?php echo $paid_b; ?>, '<?php echo $pay_status; ?>')">
                                                    <i class="fa-solid fa-money-bill-transfer"></i>
                                                </button>

                                                <!-- Cancel / Delete Sale -->
                                                <button type="button" 
                                                        class="btn-action-icon delete" 
                                                        title="Cancel Bill & Return Stock"
                                                        onclick="confirmDeleteSale(<?php echo $sl->id; ?>, '<?php echo htmlspecialchars(addslashes($sl->bill_no)); ?>', <?php echo $sl->quantity; ?>, '<?php echo htmlspecialchars(addslashes($sl->product_name)); ?>')">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr id="noSaleRow">
                                    <td colspan="9" style="text-align: center; padding: 48px 16px;">
                                        <div style="font-size: 38px; color: #cbd5e1; margin-bottom: 10px;">
                                            <i class="fa-solid fa-cash-register"></i>
                                        </div>
                                        <h4 style="margin: 0; color: var(--text-heading); font-size: 15px;">No Sales Invoices Generated</h4>
                                        <p style="margin: 4px 0 0; color: var(--text-muted); font-size: 13px;">Click "Create Sale Invoice" above to bill students, staff or external buyers.</p>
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

<!-- Modal: New Sale Invoice -->
<div id="newSaleModal" class="modern-modal">
    <div class="modal-card">
        <div class="modal-head">
            <h3>
                <i class="fa-solid fa-cash-register" style="color: var(--brand-primary);"></i>
                Generate Sales Invoice
            </h3>
            <button type="button" class="modal-close-btn" onclick="closeModal('newSaleModal')">&times;</button>
        </div>
        <form method="POST" action="<?php echo base_url('institution/inventory_sales'); ?>">
            <div class="modal-body">
                <div class="form-grid-2">
                    <div class="form-group-modern">
                        <label>Customer Type <span class="req">*</span></label>
                        <select name="customer_type" class="input-modern" required>
                            <option value="student" selected>Student</option>
                            <option value="staff">Staff / Teacher</option>
                            <option value="other">External / Other Buyer</option>
                        </select>
                    </div>

                    <div class="form-group-modern">
                        <label>Customer Name <span class="req">*</span></label>
                        <input type="text" name="customer_name" class="input-modern" placeholder="e.g. Rahim Ahmed (Class 10)" required>
                    </div>

                    <div class="form-group-modern">
                        <label>Select Inventory Product <span class="req">*</span></label>
                        <select name="product_id" id="modal_product_id" class="input-modern" required onchange="onProductSelect(this)">
                            <option value="" data-avail="0" data-price="0">-- Choose Product --</option>
                            <?php foreach ($products as $pr): ?>
                                <option value="<?php echo $pr->id; ?>" data-avail="<?php echo $pr->available_stock; ?>" data-price="<?php echo $pr->sales_price ?? 0; ?>">
                                    <?php echo htmlspecialchars((string)($pr->name ?? '')); ?> (Stock: <?php echo $pr->available_stock; ?> <?php echo htmlspecialchars($pr->unit_symbol ?? ''); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group-modern">
                        <label>Sale / Invoice Date <span class="req">*</span></label>
                        <input type="date" name="sale_date" class="input-modern" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>

                    <div class="form-group-modern">
                        <label>Quantity <span class="req">*</span></label>
                        <input type="number" min="1" name="quantity" id="sale_qty" class="input-modern" value="1" required oninput="calcSaleTotal()">
                    </div>

                    <div class="form-group-modern">
                        <label>Unit Sale Price (৳) <span class="req">*</span></label>
                        <input type="number" step="0.01" min="0" name="sale_price" id="sale_price" class="input-modern" value="50.00" required oninput="calcSaleTotal()">
                    </div>
                </div>

                <!-- Live Auto-Calculation Bar -->
                <div class="calc-preview-bar">
                    <div class="calc-preview-label">
                        <i class="fa-solid fa-coins" style="margin-right: 6px;"></i>
                        Total Bill Amount:
                    </div>
                    <div class="calc-preview-amount" id="previewSaleCost">৳50.00</div>
                </div>

                <div class="form-grid-2" style="margin-top: 14px;">
                    <div class="form-group-modern">
                        <label>Paid Amount (৳)</label>
                        <input type="number" step="0.01" min="0" name="paid_amount" id="sale_paid" class="input-modern" placeholder="Amount paid at POS">
                    </div>

                    <div class="form-group-modern">
                        <label>Invoice Memo / Remarks</label>
                        <input type="text" name="remarks" class="input-modern" placeholder="Receipt note, roll #, or remarks">
                    </div>
                </div>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn-outline-neutral" onclick="closeModal('newSaleModal')">Cancel</button>
                <button type="submit" class="btn-modern-primary">
                    <i class="fa-solid fa-check"></i> Generate Invoice & Deduct Stock
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Update Sales Payment Status -->
<div id="updateSalesPayModal" class="modern-modal">
    <div class="modal-card" style="max-width: 440px;">
        <div class="modal-head">
            <h3>
                <i class="fa-solid fa-money-bill-transfer" style="color: var(--brand-primary);"></i>
                Update Bill Payment
            </h3>
            <button type="button" class="modal-close-btn" onclick="closeModal('updateSalesPayModal')">&times;</button>
        </div>
        <form method="POST" action="<?php echo base_url('institution/inventory_sales'); ?>">
            <input type="hidden" name="action" value="update_payment">
            <input type="hidden" name="id" id="sales_pay_update_id">
            <div class="modal-body">
                <p style="font-size: 13.5px; color: var(--text-body); margin: 0 0 10px;">
                    Bill No: <strong id="sales_pay_update_bill" style="color: var(--brand-dark);"></strong>
                </p>
                <p style="font-size: 13px; color: var(--text-muted); margin: 0 0 14px;">
                    Total Bill: <strong id="sales_pay_total_display" style="color: #059669;"></strong>
                </p>

                <div class="form-group-modern">
                    <label>Payment Status</label>
                    <select name="payment_status" id="sales_pay_select_status" class="input-modern" onchange="onSalesStatusChange(this)">
                        <option value="paid">Paid in Full</option>
                        <option value="partial">Partial Payment</option>
                        <option value="due">Due / Unpaid</option>
                    </select>
                </div>

                <div class="form-group-modern" id="sales_paid_amount_group">
                    <label>Actual Paid Amount (৳)</label>
                    <input type="number" step="0.01" min="0" name="paid_amount" id="sales_pay_input_amount" class="input-modern">
                </div>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn-outline-neutral" onclick="closeModal('updateSalesPayModal')">Cancel</button>
                <button type="submit" class="btn-modern-primary">Update Payment</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Printable Sales Receipt / Cash Memo -->
<div id="salesReceiptModal" class="modern-modal">
    <div class="modal-card" style="max-width: 520px;">
        <div class="modal-head">
            <h3>
                <i class="fa-solid fa-receipt" style="color: var(--brand-primary);"></i>
                Sales Memo / Cash Receipt
            </h3>
            <button type="button" class="modal-close-btn" onclick="closeModal('salesReceiptModal')">&times;</button>
        </div>
        <div class="modal-body" id="salesPrintArea">
            <div class="bill-slip-box">
                <div class="bill-slip-header">
                    <div>
                        <h4 style="margin: 0 0 4px; font-size: 16px; font-weight: 800; color: var(--brand-dark);"><?php echo htmlspecialchars($institution->name ?? 'Institution'); ?></h4>
                        <div style="font-size: 12px; color: var(--text-muted);">Campus Store Sales Receipt</div>
                    </div>
                    <div style="text-align: right;">
                        <span class="bill-code-badge" id="memo_bill_no"></span>
                        <div style="font-size: 11.5px; color: var(--text-muted); margin-top: 4px;" id="memo_date"></div>
                    </div>
                </div>

                <div class="bill-grid-info">
                    <div>
                        <div style="color: var(--text-muted); font-size: 11px;">CUSTOMER NAME</div>
                        <strong id="memo_customer_name" style="font-size: 13px; color: var(--text-heading);"></strong>
                    </div>
                    <div>
                        <div style="color: var(--text-muted); font-size: 11px;">CUSTOMER TYPE</div>
                        <span id="memo_customer_type" style="font-size: 12px; font-weight: 700; text-transform: uppercase;"></span>
                    </div>
                    <div>
                        <div style="color: var(--text-muted); font-size: 11px;">ITEM NAME</div>
                        <strong id="memo_item_name" style="font-size: 13px; color: var(--text-heading);"></strong>
                    </div>
                    <div>
                        <div style="color: var(--text-muted); font-size: 11px;">PAYMENT STATUS</div>
                        <strong id="memo_pay_status" style="font-size: 13px;"></strong>
                    </div>
                </div>

                <table style="width: 100%; border-collapse: collapse; margin-bottom: 16px; font-size: 13px;">
                    <thead>
                        <tr style="border-bottom: 2px solid #e2e8f0; text-align: left;">
                            <th style="padding: 8px 4px;">Item Description</th>
                            <th style="padding: 8px 4px; text-align: center;">Sold Qty</th>
                            <th style="padding: 8px 4px; text-align: right;">Unit Price</th>
                            <th style="padding: 8px 4px; text-align: right;">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr style="border-bottom: 1px solid #e2e8f0;">
                            <td style="padding: 10px 4px;" id="memo_table_item"></td>
                            <td style="padding: 10px 4px; text-align: center;" id="memo_table_qty"></td>
                            <td style="padding: 10px 4px; text-align: right;" id="memo_table_price"></td>
                            <td style="padding: 10px 4px; text-align: right; font-weight: 700;" id="memo_table_total"></td>
                        </tr>
                    </tbody>
                </table>

                <div class="bill-total-banner">
                    <span>Total Amount:</span>
                    <span id="memo_total_display"></span>
                </div>

                <div style="display: flex; justify-content: space-between; margin-top: 10px; font-size: 12.5px;">
                    <span style="color: #059669; font-weight: 700;">Paid: <span id="memo_paid_display"></span></span>
                    <span style="color: #dc2626; font-weight: 700;">Due: <span id="memo_due_display"></span></span>
                </div>

                <div id="memo_remarks_row" style="margin-top: 12px; font-size: 11.5px; color: var(--text-muted); font-style: italic;"></div>
            </div>
        </div>
        <div class="modal-actions">
            <button type="button" class="btn-outline-neutral" onclick="closeModal('salesReceiptModal')">Close</button>
            <button type="button" class="btn-modern-primary" onclick="printSalesReceipt()">
                <i class="fa-solid fa-print"></i> Print Receipt
            </button>
        </div>
    </div>
</div>

<!-- Modal: Cancel / Delete Sale Confirmation -->
<div id="deleteSaleModal" class="modern-modal">
    <div class="modal-card" style="max-width: 440px;">
        <div class="modal-head" style="background: #fef2f2;">
            <h3 style="color: #991b1b;">
                <i class="fa-solid fa-triangle-exclamation" style="color: #ef4444;"></i>
                Cancel Sales Bill
            </h3>
            <button type="button" class="modal-close-btn" onclick="closeModal('deleteSaleModal')">&times;</button>
        </div>
        <form method="POST" action="<?php echo base_url('institution/inventory_sales'); ?>">
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" id="delete_sale_id">
            <div class="modal-body" style="padding: 22px; text-align: center;">
                <p style="font-size: 14px; color: var(--text-body); margin: 0 0 8px;">
                    Are you sure you want to cancel sales invoice:
                </p>
                <p style="font-size: 15px; font-weight: 800; color: #991b1b; margin: 0 0 14px;" id="delete_sale_bill_preview"></p>
                <div style="background:#fff1f2; border:1px solid #fecdd3; border-radius:8px; padding:10px 14px; margin-bottom:12px; font-size:12px; color:#be123c; font-weight:600;">
                    <i class="fa-solid fa-rotate-left"></i> <span id="delete_sale_qty_preview"></span> units for <span id="delete_sale_item_preview"></span> will be automatically returned back to inventory stock!
                </div>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn-outline-neutral" onclick="closeModal('deleteSaleModal')">Keep Bill</button>
                <button type="submit" class="btn-modern-primary" style="background: linear-gradient(135deg, #ef4444, #dc2626); box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);">
                    Yes, Cancel & Restore Stock
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    let currentSalesPaymentFilter = 'all';
    let currentSaleTotalAmount = 0;

    function openNewSaleModal() {
        document.getElementById('newSaleModal').style.display = 'flex';
        calcSaleTotal();
    }

    function onProductSelect(selectElem) {
        const option = selectElem.options[selectElem.selectedIndex];
        const defaultPrice = parseFloat(option.getAttribute('data-price')) || 0;
        if (defaultPrice > 0) {
            document.getElementById('sale_price').value = defaultPrice.toFixed(2);
        }
        calcSaleTotal();
    }

    function calcSaleTotal() {
        const qty = parseFloat(document.getElementById('sale_qty').value) || 0;
        const price = parseFloat(document.getElementById('sale_price').value) || 0;
        const total = (qty * price).toFixed(2);
        document.getElementById('previewSaleCost').innerText = '৳' + Number(total).toLocaleString('en-US', { minimumFractionDigits: 2 });
    }

    function openUpdateSalesPaymentModal(id, billNo, totalAmount, paidAmount, currentStatus) {
        currentSaleTotalAmount = totalAmount;
        document.getElementById('sales_pay_update_id').value = id;
        document.getElementById('sales_pay_update_bill').innerText = billNo;
        document.getElementById('sales_pay_total_display').innerText = '৳' + Number(totalAmount).toFixed(2);
        document.getElementById('sales_pay_select_status').value = currentStatus;
        document.getElementById('sales_pay_input_amount').value = Number(paidAmount).toFixed(2);
        document.getElementById('updateSalesPayModal').style.display = 'flex';
    }

    function onSalesStatusChange(selectElem) {
        const val = selectElem.value;
        const inputAmount = document.getElementById('sales_pay_input_amount');
        if (val === 'paid') {
            inputAmount.value = Number(currentSaleTotalAmount).toFixed(2);
        } else if (val === 'due') {
            inputAmount.value = '0.00';
        }
    }

    function openSalesReceiptModal(sl) {
        document.getElementById('memo_bill_no').innerText = sl.bill_no;
        document.getElementById('memo_date').innerText = 'Date: ' + (sl.sale_date || '');
        document.getElementById('memo_customer_name').innerText = sl.customer_name || 'General Buyer';
        document.getElementById('memo_customer_type').innerText = (sl.customer_type || 'other');
        document.getElementById('memo_item_name').innerText = sl.product_name || 'Item';

        const totalAmt = parseFloat(sl.total_amount) || 0;
        const paidAmt = parseFloat(sl.paid_amount) || 0;
        const dueAmt = Math.max(0, totalAmt - paidAmt);
        const status = sl.payment_status || (dueAmt <= 0 ? 'paid' : (paidAmt > 0 ? 'partial' : 'due'));

        document.getElementById('memo_pay_status').innerText = status.toUpperCase();

        const unit = sl.unit_symbol || sl.unit_name || 'pcs';
        document.getElementById('memo_table_item').innerText = sl.product_name;
        document.getElementById('memo_table_qty').innerText = sl.quantity + ' ' + unit;
        document.getElementById('memo_table_price').innerText = '৳' + Number(sl.sale_price).toFixed(2);
        document.getElementById('memo_table_total').innerText = '৳' + totalAmt.toFixed(2);

        document.getElementById('memo_total_display').innerText = '৳' + totalAmt.toFixed(2);
        document.getElementById('memo_paid_display').innerText = '৳' + paidAmt.toFixed(2);
        document.getElementById('memo_due_display').innerText = '৳' + dueAmt.toFixed(2);

        const remarksRow = document.getElementById('memo_remarks_row');
        if (sl.remarks) {
            remarksRow.innerText = 'Notes: ' + sl.remarks;
            remarksRow.style.display = 'block';
        } else {
            remarksRow.style.display = 'none';
        }

        document.getElementById('salesReceiptModal').style.display = 'flex';
    }

    function printSalesReceipt() {
        const content = document.getElementById('salesPrintArea').innerHTML;
        const printWin = window.open('', '', 'width=650,height=700');
        printWin.document.write('<html><head><title>Sales Memo</title><style>body{font-family:sans-serif;padding:20px;}</style></head><body>' + content + '</body></html>');
        printWin.document.close();
        printWin.focus();
        setTimeout(() => {
            printWin.print();
            printWin.close();
        }, 300);
    }

    function confirmDeleteSale(id, billNo, qty, itemName) {
        document.getElementById('delete_sale_id').value = id;
        document.getElementById('delete_sale_bill_preview').innerText = billNo;
        document.getElementById('delete_sale_qty_preview').innerText = qty;
        document.getElementById('delete_sale_item_preview').innerText = itemName;
        document.getElementById('deleteSaleModal').style.display = 'flex';
    }

    function closeModal(id) {
        document.getElementById(id).style.display = 'none';
    }

    window.onclick = function(event) {
        if (event.target.classList.contains('modern-modal')) {
            event.target.style.display = 'none';
        }
    };

    function filterSalesByPayment(status, btn) {
        currentSalesPaymentFilter = status;
        document.querySelectorAll('.filter-tab-group .filter-tab-btn').forEach(b => b.classList.remove('active'));
        if (btn) btn.classList.add('active');
        applyCombinedSalesFilter();
    }

    function applyCombinedSalesFilter() {
        const query = (document.getElementById('salesSearchInput').value || '').toLowerCase().trim();
        const typeFilter = (document.getElementById('custTypeFilterSelect').value || '').toLowerCase().trim();
        const rows = document.querySelectorAll('#salesTable tbody tr:not(#noSaleRow)');

        rows.forEach(row => {
            const payStatus = row.getAttribute('data-payment') || 'paid';
            const rowCustType = row.getAttribute('data-custtype') || '';
            const rowText = row.innerText.toLowerCase();

            const matchesPayment = (currentSalesPaymentFilter === 'all' || payStatus === currentSalesPaymentFilter);
            const matchesType = (!typeFilter || rowCustType === typeFilter);
            const matchesQuery = (!query || rowText.includes(query));

            row.style.display = (matchesPayment && matchesType && matchesQuery) ? '' : 'none';
        });
    }

    document.getElementById('salesSearchInput').addEventListener('input', applyCombinedSalesFilter);
    document.getElementById('custTypeFilterSelect').addEventListener('change', applyCombinedSalesFilter);
</script>
</body>
</html>
