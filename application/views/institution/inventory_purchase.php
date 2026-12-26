<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Stock Purchases - Inventory', 'institution' => $institution)); ?>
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

        .purchase-code-badge {
            font-family: 'JetBrains Mono', Consolas, monospace;
            background: #fffbeb;
            color: #b45309;
            border: 1px solid #fde68a;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .product-meta-cell {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .product-icon-box {
            width: 36px;
            height: 36px;
            border-radius: 9px;
            background: rgba(245, 158, 11, 0.1);
            color: #d97706;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            flex-shrink: 0;
        }

        .product-title-text {
            font-size: 13.5px;
            font-weight: 700;
            color: var(--text-heading);
            margin: 0;
        }

        .store-pill-badge {
            background: #f1f5f9;
            color: var(--text-heading);
            border: 1px solid var(--border-soft);
            padding: 3px 8px;
            border-radius: 6px;
            font-size: 11.5px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .qty-badge {
            font-weight: 800;
            color: #059669;
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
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
            background: linear-gradient(135deg, #fffbeb, #fef3c7);
            border: 1px solid #fde68a;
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
            color: #92400e;
        }

        .calc-preview-amount {
            font-size: 18px;
            font-weight: 800;
            color: #b45309;
        }

        .modal-actions {
            padding: 16px 22px;
            background: #f8fafc;
            border-top: 1px solid var(--border-soft);
            display: flex;
            justify-content: flex-end;
            gap: 12px;
        }

        /* Invoice Slip Printable Card */
        .voucher-slip-box {
            border: 1px dashed #cbd5e1;
            border-radius: 12px;
            padding: 20px;
            background: #fafbfc;
        }

        .voucher-slip-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 14px;
            margin-bottom: 16px;
        }

        .voucher-grid-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 16px;
            font-size: 12.5px;
        }

        .voucher-total-banner {
            background: #f1f5f9;
            border-radius: 8px;
            padding: 12px 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: 800;
            font-size: 16px;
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
                        <i class="fa-solid fa-cart-shopping" style="color: var(--brand-primary);"></i>
                        Stock Purchases & Inward Log
                    </h1>
                    <p class="page-subtitle">Procure inventory items from suppliers, track inward batches and auto-increment stock</p>
                </div>
                <div class="header-actions">
                    <button type="button" class="btn-modern-primary" onclick="openNewPurchaseModal()">
                        <i class="fa-solid fa-plus-circle"></i> Record New Purchase
                    </button>
                    <a href="<?php echo base_url('institution/inventory_supplier'); ?>" class="btn-outline-neutral">
                        <i class="fa-solid fa-truck-field" style="color: var(--brand-primary);"></i> Suppliers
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
                $total_purchases_count = count($purchases);
                $total_inward_qty = 0;
                $total_cost = 0.0;
                $total_paid = 0.0;
                $total_due = 0.0;
                $count_paid = 0;
                $count_partial = 0;
                $count_due = 0;

                foreach ($purchases as $p) {
                    $total_inward_qty += intval($p->quantity);
                    $amt = floatval($p->total_amount);
                    $total_cost += $amt;
                    $pst = $p->payment_status ?? 'paid';
                    if ($pst === 'paid') {
                        $total_paid += $amt;
                        $count_paid++;
                    } elseif ($pst === 'due') {
                        $total_due += $amt;
                        $count_due++;
                    } else { // partial
                        $total_paid += ($amt / 2);
                        $total_due += ($amt / 2);
                        $count_partial++;
                    }
                }
            ?>

            <!-- KPI Metric Cards -->
            <div class="kpi-metrics-grid">
                <div class="kpi-card">
                    <div class="kpi-icon amber">
                        <i class="fa-solid fa-receipt"></i>
                    </div>
                    <div class="kpi-info">
                        <div class="kpi-label">Total Invoices</div>
                        <div class="kpi-value"><?php echo $total_purchases_count; ?></div>
                        <div class="kpi-subtext">Recorded purchase vouchers</div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon blue">
                        <i class="fa-solid fa-boxes-packing"></i>
                    </div>
                    <div class="kpi-info">
                        <div class="kpi-label">Total Inward Qty</div>
                        <div class="kpi-value"><?php echo number_format($total_inward_qty); ?></div>
                        <div class="kpi-subtext">Units added to inventory</div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon emerald">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <div class="kpi-info">
                        <div class="kpi-label">Paid Volume</div>
                        <div class="kpi-value" style="color: #059669;">৳<?php echo number_format($total_paid, 2); ?></div>
                        <div class="kpi-subtext"><?php echo $count_paid; ?> fully cleared bills</div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon rose">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                    </div>
                    <div class="kpi-info">
                        <div class="kpi-label">Due / Pending</div>
                        <div class="kpi-value" style="color: #e11d48;">৳<?php echo number_format($total_due, 2); ?></div>
                        <div class="kpi-subtext"><?php echo $count_due + $count_partial; ?> bills with due balance</div>
                    </div>
                </div>
            </div>

            <!-- Purchases Registry Table -->
            <div class="content-card">
                <div class="card-header-bar">
                    <div style="display: flex; align-items: center; gap: 14px; flex-wrap: wrap;">
                        <h2>
                            <i class="fa-solid fa-list-check" style="color: var(--brand-primary);"></i>
                            Inward Purchases Log (<?php echo $total_purchases_count; ?>)
                        </h2>
                        <div class="filter-tab-group">
                            <button type="button" class="filter-tab-btn active" data-filter="all" onclick="filterPurByPayment('all', this)">
                                All (<?php echo $total_purchases_count; ?>)
                            </button>
                            <button type="button" class="filter-tab-btn" data-filter="paid" onclick="filterPurByPayment('paid', this)">
                                Paid (<?php echo $count_paid; ?>)
                            </button>
                            <button type="button" class="filter-tab-btn" data-filter="partial" onclick="filterPurByPayment('partial', this)">
                                Partial (<?php echo $count_partial; ?>)
                            </button>
                            <button type="button" class="filter-tab-btn" data-filter="due" onclick="filterPurByPayment('due', this)">
                                Due (<?php echo $count_due; ?>)
                            </button>
                        </div>
                    </div>

                    <div class="header-tools">
                        <div class="search-box">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="text" id="purSearchInput" class="search-input" placeholder="Search voucher #, product, vendor...">
                        </div>
                        <select id="supplierFilterSelect" class="filter-select">
                            <option value="">All Suppliers</option>
                            <?php foreach ($suppliers as $su): ?>
                                <option value="<?php echo htmlspecialchars((string)($su->name ?? '')); ?>"><?php echo htmlspecialchars((string)($su->name ?? '')); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="modern-table" id="purchasesTable">
                        <thead>
                            <tr>
                                <th>Voucher # & Date</th>
                                <th>Item Purchased</th>
                                <th>Supplier / Vendor</th>
                                <th>Store Room</th>
                                <th style="text-align: center;">Inward Qty</th>
                                <th style="text-align: right;">Unit Price</th>
                                <th style="text-align: right;">Total Amount</th>
                                <th>Payment</th>
                                <th style="text-align: right;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($purchases)): ?>
                                <?php foreach ($purchases as $pu): 
                                    $pay_st = $pu->payment_status ?: 'paid';
                                    $u_sym = $pu->unit_symbol ?: ($pu->unit_name ?: 'pcs');
                                ?>
                                    <tr data-payment="<?php echo $pay_st; ?>" data-supplier="<?php echo htmlspecialchars(strtolower($pu->supplier_name ?: '')); ?>">
                                        <td>
                                            <div style="display: flex; flex-direction: column; gap: 4px;">
                                                <span class="purchase-code-badge">
                                                    <i class="fa-solid fa-file-invoice"></i>
                                                    <?php echo htmlspecialchars((string)($pu->purchase_no ?? '')); ?>
                                                </span>
                                                <span style="font-size: 11.5px; color: var(--text-muted); font-weight: 600;">
                                                    <i class="fa-solid fa-calendar-days" style="margin-right: 4px;"></i>
                                                    <?php echo date('d M, Y', strtotime($pu->purchase_date)); ?>
                                                </span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="product-meta-cell">
                                                <div class="product-icon-box">
                                                    <i class="fa-solid fa-box-open"></i>
                                                </div>
                                                <div>
                                                    <h4 class="product-title-text"><?php echo htmlspecialchars($pu->product_name ?: 'Unknown Item'); ?></h4>
                                                    <?php if (!empty($pu->product_code)): ?>
                                                        <span style="font-size: 11px; color: var(--text-muted); font-family: 'JetBrains Mono', monospace;">
                                                            Code: <?php echo htmlspecialchars((string)($pu->product_code ?? '')); ?>
                                                        </span>
                                                    <?php else: ?>
                                                        <span style="font-size: 11px; color: var(--text-muted);">ID: #<?php echo $pu->product_id; ?></span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <strong><?php echo htmlspecialchars($pu->supplier_name ?: 'N/A'); ?></strong>
                                                <?php if (!empty($pu->supplier_code)): ?>
                                                    <div style="font-size: 11px; color: var(--text-muted); font-family: 'JetBrains Mono', monospace;">
                                                        Tag: <?php echo htmlspecialchars((string)($pu->supplier_code ?? '')); ?>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="store-pill-badge">
                                                <i class="fa-solid fa-warehouse" style="color: var(--brand-primary); font-size: 11px;"></i>
                                                <?php echo htmlspecialchars($pu->store_name ?: 'Main Store'); ?>
                                            </span>
                                        </td>
                                        <td style="text-align: center;">
                                            <span class="qty-badge">+<?php echo $pu->quantity; ?> <?php echo htmlspecialchars($u_sym); ?></span>
                                        </td>
                                        <td style="text-align: right; font-weight: 600;">
                                            ৳<?php echo number_format(floatval($pu->unit_price ?? 0), 2); ?>
                                        </td>
                                        <td style="text-align: right;">
                                            <span class="amount-highlight">৳<?php echo number_format(floatval($pu->total_amount ?? 0), 2); ?></span>
                                        </td>
                                        <td>
                                            <span class="payment-badge <?php echo $pay_st; ?>">
                                                <span class="status-dot"></span>
                                                <?php echo ucfirst($pay_st); ?>
                                            </span>
                                            <?php if (!empty($pu->remarks)): ?>
                                                <div style="font-size: 11px; color: var(--text-muted); margin-top: 3px;" title="<?php echo htmlspecialchars((string)($pu->remarks ?? '')); ?>">
                                                    <?php echo (strlen($pu->remarks) > 22) ? htmlspecialchars(substr((string)($pu->remarks ?? ''), 0, 20)) . '...' : htmlspecialchars((string)($pu->remarks ?? '')); ?>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td style="text-align: right;">
                                            <div class="action-btn-group">
                                                <!-- View / Print Voucher Slip Modal -->
                                                <button type="button" 
                                                        class="btn-action-icon" 
                                                        title="View & Print Invoice Voucher"
                                                        onclick="openVoucherModal(<?php echo htmlspecialchars(json_encode($pu), ENT_QUOTES, 'UTF-8'); ?>)">
                                                    <i class="fa-solid fa-print"></i>
                                                </button>

                                                <!-- Quick Payment Status Updater Modal -->
                                                <button type="button" 
                                                        class="btn-action-icon pay" 
                                                        title="Update Payment Status (Current: <?php echo ucfirst($pay_st); ?>)"
                                                        onclick="openUpdatePaymentModal(<?php echo $pu->id; ?>, '<?php echo htmlspecialchars(addslashes($pu->purchase_no)); ?>', '<?php echo $pay_st; ?>')">
                                                    <i class="fa-solid fa-money-bill-transfer"></i>
                                                </button>

                                                <!-- Cancel / Delete Purchase -->
                                                <button type="button" 
                                                        class="btn-action-icon delete" 
                                                        title="Cancel Purchase Record & Revert Stock"
                                                        onclick="confirmDeletePurchase(<?php echo $pu->id; ?>, '<?php echo htmlspecialchars(addslashes($pu->purchase_no)); ?>', <?php echo $pu->quantity; ?>, '<?php echo htmlspecialchars(addslashes($pu->product_name)); ?>')">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr id="noPurRow">
                                    <td colspan="9" style="text-align: center; padding: 48px 16px;">
                                        <div style="font-size: 38px; color: #cbd5e1; margin-bottom: 10px;">
                                            <i class="fa-solid fa-cart-shopping"></i>
                                        </div>
                                        <h4 style="margin: 0; color: var(--text-heading); font-size: 15px;">No Purchase Invoices Recorded</h4>
                                        <p style="margin: 4px 0 0; color: var(--text-muted); font-size: 13px;">Click "Record New Purchase" above to add new inventory products and update stock levels.</p>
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

<!-- Modal: New Purchase -->
<div id="newPurchaseModal" class="modern-modal">
    <div class="modal-card">
        <div class="modal-head">
            <h3>
                <i class="fa-solid fa-cart-shopping" style="color: var(--brand-primary);"></i>
                Record New Stock Purchase
            </h3>
            <button type="button" class="modal-close-btn" onclick="closeModal('newPurchaseModal')">&times;</button>
        </div>
        <form method="POST" action="<?php echo base_url('institution/inventory_purchase'); ?>">
            <div class="modal-body">
                <div class="form-grid-2">
                    <div class="form-group-modern">
                        <label>Select Item / Product <span class="req">*</span></label>
                        <select name="product_id" id="modal_product_id" class="input-modern" required onchange="onProductSelect(this)">
                            <option value="">-- Choose Product --</option>
                            <?php foreach ($products as $pr): ?>
                                <option value="<?php echo $pr->id; ?>" data-price="<?php echo $pr->cost_price; ?>">
                                    <?php echo htmlspecialchars((string)($pr->name ?? '')); ?> (৳<?php echo number_format(floatval($pr->cost_price ?? 0), 2); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group-modern">
                        <label>Supplier / Vendor <span class="req">*</span></label>
                        <select name="supplier_id" class="input-modern" required>
                            <option value="">-- Choose Supplier --</option>
                            <?php foreach ($suppliers as $su): ?>
                                <option value="<?php echo $su->id; ?>">
                                    <?php echo htmlspecialchars((string)($su->name ?? '')); ?> <?php echo (!empty($su->supplier_code)) ? '['.$su->supplier_code.']' : ''; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group-modern">
                        <label>Target Store / Warehouse <span class="req">*</span></label>
                        <select name="store_id" class="input-modern" required>
                            <option value="">-- Choose Store --</option>
                            <?php foreach ($stores as $st): ?>
                                <option value="<?php echo $st->id; ?>">
                                    <?php echo htmlspecialchars((string)($st->name ?? '')); ?> <?php echo (!empty($st->store_code)) ? '['.$st->store_code.']' : ''; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group-modern">
                        <label>Purchase Date <span class="req">*</span></label>
                        <input type="date" name="purchase_date" class="input-modern" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>

                    <div class="form-group-modern">
                        <label>Inward Quantity <span class="req">*</span></label>
                        <input type="number" min="1" name="quantity" id="modal_qty" class="input-modern" value="10" required oninput="calcTotalCost()">
                    </div>

                    <div class="form-group-modern">
                        <label>Unit Purchase Price (৳) <span class="req">*</span></label>
                        <input type="number" step="0.01" min="0" name="unit_price" id="modal_price" class="input-modern" value="100.00" required oninput="calcTotalCost()">
                    </div>
                </div>

                <!-- Live Auto-Calculation Bar -->
                <div class="calc-preview-bar">
                    <div class="calc-preview-label">
                        <i class="fa-solid fa-calculator" style="margin-right: 6px;"></i>
                        Calculated Total Invoice Cost:
                    </div>
                    <div class="calc-preview-amount" id="previewCost">৳1,000.00</div>
                </div>

                <div class="form-group-modern" style="margin-top: 14px;">
                    <label>Payment Status</label>
                    <select name="payment_status" class="input-modern">
                        <option value="paid" selected>Paid in Full</option>
                        <option value="partial">Partial Payment</option>
                        <option value="due">Due / Credit</option>
                    </select>
                </div>

                <div class="form-group-modern">
                    <label>Invoice Memo / Remarks</label>
                    <textarea name="remarks" class="input-modern" rows="2" placeholder="Chalan number, vendor receipt details, or notes..."></textarea>
                </div>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn-outline-neutral" onclick="closeModal('newPurchaseModal')">Cancel</button>
                <button type="submit" class="btn-modern-primary">
                    <i class="fa-solid fa-check"></i> Save & Increase Stock
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Update Payment Status -->
<div id="updatePaymentModal" class="modern-modal">
    <div class="modal-card" style="max-width: 440px;">
        <div class="modal-head">
            <h3>
                <i class="fa-solid fa-money-bill-transfer" style="color: var(--brand-primary);"></i>
                Update Payment Status
            </h3>
            <button type="button" class="modal-close-btn" onclick="closeModal('updatePaymentModal')">&times;</button>
        </div>
        <form method="POST" action="<?php echo base_url('institution/inventory_purchase'); ?>">
            <input type="hidden" name="action" value="update_payment">
            <input type="hidden" name="id" id="pay_update_id">
            <div class="modal-body">
                <p style="font-size: 13.5px; color: var(--text-body); margin: 0 0 14px;">
                    Invoice: <strong id="pay_update_voucher_text" style="color: var(--brand-dark);"></strong>
                </p>

                <div class="form-group-modern">
                    <label>Payment Status</label>
                    <select name="payment_status" id="pay_update_status" class="input-modern">
                        <option value="paid">Paid in Full</option>
                        <option value="partial">Partial Payment</option>
                        <option value="due">Due / Unpaid</option>
                    </select>
                </div>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn-outline-neutral" onclick="closeModal('updatePaymentModal')">Cancel</button>
                <button type="submit" class="btn-modern-primary">Update Status</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Print / View Voucher Slip -->
<div id="voucherSlipModal" class="modern-modal">
    <div class="modal-card" style="max-width: 540px;">
        <div class="modal-head">
            <h3>
                <i class="fa-solid fa-file-invoice" style="color: var(--brand-primary);"></i>
                Purchase Voucher Slip
            </h3>
            <button type="button" class="modal-close-btn" onclick="closeModal('voucherSlipModal')">&times;</button>
        </div>
        <div class="modal-body" id="voucherPrintArea">
            <div class="voucher-slip-box">
                <div class="voucher-slip-header">
                    <div>
                        <h4 style="margin: 0 0 4px; font-size: 16px; font-weight: 800; color: var(--brand-dark);"><?php echo htmlspecialchars($institution->name ?? 'Institution'); ?></h4>
                        <div style="font-size: 12px; color: var(--text-muted);">Stock Inward Procurement Voucher</div>
                    </div>
                    <div style="text-align: right;">
                        <span class="purchase-code-badge" id="vouch_code_slip"></span>
                        <div style="font-size: 11.5px; color: var(--text-muted); margin-top: 4px;" id="vouch_date_slip"></div>
                    </div>
                </div>

                <div class="voucher-grid-info">
                    <div>
                        <div style="color: var(--text-muted); font-size: 11px;">VENDOR / SUPPLIER</div>
                        <strong id="vouch_vendor_slip" style="font-size: 13px; color: var(--text-heading);"></strong>
                    </div>
                    <div>
                        <div style="color: var(--text-muted); font-size: 11px;">STORAGE WAREHOUSE</div>
                        <strong id="vouch_store_slip" style="font-size: 13px; color: var(--text-heading);"></strong>
                    </div>
                    <div>
                        <div style="color: var(--text-muted); font-size: 11px;">PURCHASED ITEM</div>
                        <strong id="vouch_item_slip" style="font-size: 13px; color: var(--text-heading);"></strong>
                    </div>
                    <div>
                        <div style="color: var(--text-muted); font-size: 11px;">PAYMENT STATUS</div>
                        <strong id="vouch_pay_slip" style="font-size: 13px;"></strong>
                    </div>
                </div>

                <table style="width: 100%; border-collapse: collapse; margin-bottom: 16px; font-size: 13px;">
                    <thead>
                        <tr style="border-bottom: 2px solid #e2e8f0; text-align: left;">
                            <th style="padding: 8px 4px;">Item Description</th>
                            <th style="padding: 8px 4px; text-align: center;">Inward Qty</th>
                            <th style="padding: 8px 4px; text-align: right;">Unit Price</th>
                            <th style="padding: 8px 4px; text-align: right;">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr style="border-bottom: 1px solid #e2e8f0;">
                            <td style="padding: 10px 4px;" id="vouch_table_item"></td>
                            <td style="padding: 10px 4px; text-align: center;" id="vouch_table_qty"></td>
                            <td style="padding: 10px 4px; text-align: right;" id="vouch_table_price"></td>
                            <td style="padding: 10px 4px; text-align: right; font-weight: 700;" id="vouch_table_subtotal"></td>
                        </tr>
                    </tbody>
                </table>

                <div class="voucher-total-banner">
                    <span>Total Billed Amount:</span>
                    <span id="vouch_total_amount_slip"></span>
                </div>

                <div id="vouch_remarks_row" style="margin-top: 12px; font-size: 11.5px; color: var(--text-muted); font-style: italic;"></div>
            </div>
        </div>
        <div class="modal-actions">
            <button type="button" class="btn-outline-neutral" onclick="closeModal('voucherSlipModal')">Close</button>
            <button type="button" class="btn-modern-primary" onclick="printVoucherSlip()">
                <i class="fa-solid fa-print"></i> Print Slip
            </button>
        </div>
    </div>
</div>

<!-- Modal: Cancel / Delete Purchase Confirmation -->
<div id="deletePurModal" class="modern-modal">
    <div class="modal-card" style="max-width: 440px;">
        <div class="modal-head" style="background: #fef2f2;">
            <h3 style="color: #991b1b;">
                <i class="fa-solid fa-triangle-exclamation" style="color: #ef4444;"></i>
                Cancel Purchase Voucher
            </h3>
            <button type="button" class="modal-close-btn" onclick="closeModal('deletePurModal')">&times;</button>
        </div>
        <form method="POST" action="<?php echo base_url('institution/inventory_purchase'); ?>">
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" id="delete_pur_id">
            <div class="modal-body" style="padding: 22px; text-align: center;">
                <p style="font-size: 14px; color: var(--text-body); margin: 0 0 8px;">
                    Are you sure you want to cancel purchase invoice:
                </p>
                <p style="font-size: 15px; font-weight: 800; color: #991b1b; margin: 0 0 14px;" id="delete_pur_voucher_preview"></p>
                <div style="background:#fff1f2; border:1px solid #fecdd3; border-radius:8px; padding:10px 14px; margin-bottom:12px; font-size:12px; color:#be123c; font-weight:600;">
                    <i class="fa-solid fa-rotate-left"></i> Stock of <span id="delete_pur_qty_preview"></span> units for <span id="delete_pur_item_preview"></span> will be automatically reversed from warehouse stock!
                </div>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn-outline-neutral" onclick="closeModal('deletePurModal')">Keep Invoice</button>
                <button type="submit" class="btn-modern-primary" style="background: linear-gradient(135deg, #ef4444, #dc2626); box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);">
                    Yes, Cancel & Adjust Stock
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    let currentPurPaymentFilter = 'all';

    function openNewPurchaseModal() {
        document.getElementById('newPurchaseModal').style.display = 'flex';
        calcTotalCost();
    }

    function onProductSelect(selectElem) {
        const selectedOpt = selectElem.options[selectElem.selectedIndex];
        const defaultPrice = selectedOpt.getAttribute('data-price');
        if (defaultPrice && parseFloat(defaultPrice) > 0) {
            document.getElementById('modal_price').value = parseFloat(defaultPrice).toFixed(2);
            calcTotalCost();
        }
    }

    function calcTotalCost() {
        const qty = parseFloat(document.getElementById('modal_qty').value) || 0;
        const price = parseFloat(document.getElementById('modal_price').value) || 0;
        const total = (qty * price).toFixed(2);
        document.getElementById('previewCost').innerText = '৳' + Number(total).toLocaleString('en-US', { minimumFractionDigits: 2 });
    }

    function openUpdatePaymentModal(id, voucherNo, currentStatus) {
        document.getElementById('pay_update_id').value = id;
        document.getElementById('pay_update_voucher_text').innerText = voucherNo;
        document.getElementById('pay_update_status').value = currentStatus || 'paid';
        document.getElementById('updatePaymentModal').style.display = 'flex';
    }

    function openVoucherModal(pu) {
        document.getElementById('vouch_code_slip').innerText = pu.purchase_no;
        document.getElementById('vouch_date_slip').innerText = 'Date: ' + (pu.purchase_date || '');
        document.getElementById('vouch_vendor_slip').innerText = pu.supplier_name || 'N/A';
        document.getElementById('vouch_store_slip').innerText = pu.store_name || 'Main Warehouse';
        document.getElementById('vouch_item_slip').innerText = pu.product_name || 'Item';
        document.getElementById('vouch_pay_slip').innerText = (pu.payment_status || 'Paid').toUpperCase();
        
        const unit = pu.unit_symbol || pu.unit_name || 'pcs';
        document.getElementById('vouch_table_item').innerText = pu.product_name;
        document.getElementById('vouch_table_qty').innerText = pu.quantity + ' ' + unit;
        document.getElementById('vouch_table_price').innerText = '৳' + Number(pu.unit_price).toFixed(2);
        document.getElementById('vouch_table_subtotal').innerText = '৳' + Number(pu.total_amount).toFixed(2);
        document.getElementById('vouch_total_amount_slip').innerText = '৳' + Number(pu.total_amount).toFixed(2);

        const remarksRow = document.getElementById('vouch_remarks_row');
        if (pu.remarks) {
            remarksRow.innerText = 'Notes: ' + pu.remarks;
            remarksRow.style.display = 'block';
        } else {
            remarksRow.style.display = 'none';
        }

        document.getElementById('voucherSlipModal').style.display = 'flex';
    }

    function printVoucherSlip() {
        const content = document.getElementById('voucherPrintArea').innerHTML;
        const printWin = window.open('', '', 'width=650,height=700');
        printWin.document.write('<html><head><title>Purchase Voucher</title><style>body{font-family:sans-serif;padding:20px;}</style></head><body>' + content + '</body></html>');
        printWin.document.close();
        printWin.focus();
        setTimeout(() => {
            printWin.print();
            printWin.close();
        }, 300);
    }

    function confirmDeletePurchase(id, voucherNo, qty, itemName) {
        document.getElementById('delete_pur_id').value = id;
        document.getElementById('delete_pur_voucher_preview').innerText = voucherNo;
        document.getElementById('delete_pur_qty_preview').innerText = qty;
        document.getElementById('delete_pur_item_preview').innerText = itemName;
        document.getElementById('deletePurModal').style.display = 'flex';
    }

    function closeModal(id) {
        document.getElementById(id).style.display = 'none';
    }

    window.onclick = function(event) {
        if (event.target.classList.contains('modern-modal')) {
            event.target.style.display = 'none';
        }
    };

    function filterPurByPayment(status, btn) {
        currentPurPaymentFilter = status;
        document.querySelectorAll('.filter-tab-group .filter-tab-btn').forEach(b => b.classList.remove('active'));
        if (btn) btn.classList.add('active');
        applyCombinedPurFilter();
    }

    function applyCombinedPurFilter() {
        const query = (document.getElementById('purSearchInput').value || '').toLowerCase().trim();
        const supplierFilter = (document.getElementById('supplierFilterSelect').value || '').toLowerCase().trim();
        const rows = document.querySelectorAll('#purchasesTable tbody tr:not(#noPurRow)');

        rows.forEach(row => {
            const payStatus = row.getAttribute('data-payment') || 'paid';
            const rowSup = row.getAttribute('data-supplier') || '';
            const rowText = row.innerText.toLowerCase();

            const matchesPayment = (currentPurPaymentFilter === 'all' || payStatus === currentPurPaymentFilter);
            const matchesSupplier = (!supplierFilter || rowSup.includes(supplierFilter));
            const matchesQuery = (!query || rowText.includes(query));

            row.style.display = (matchesPayment && matchesSupplier && matchesQuery) ? '' : 'none';
        });
    }

    document.getElementById('purSearchInput').addEventListener('input', applyCombinedPurFilter);
    document.getElementById('supplierFilterSelect').addEventListener('change', applyCombinedPurFilter);
</script>
</body>
</html>
