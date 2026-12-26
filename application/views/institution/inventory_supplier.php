<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Suppliers Registry - Inventory', 'institution' => $institution)); ?>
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

        .kpi-icon.purple {
            background: rgba(147, 51, 234, 0.12);
            color: #7e22ce;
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

        /* Dual Workspace Grid */
        .workspace-split {
            display: grid;
            grid-template-columns: 360px 1fr;
            gap: 24px;
            align-items: start;
        }

        @media (max-width: 1024px) {
            .workspace-split {
                grid-template-columns: 1fr;
            }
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

        .card-body-form {
            padding: 22px;
        }

        .form-group-modern {
            margin-bottom: 16px;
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

        /* Search Box & Filters */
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

        .supplier-meta-cell {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .supplier-avatar-box {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: linear-gradient(135deg, #fef3c7, #fed7aa);
            color: #d97706;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            flex-shrink: 0;
            font-weight: 700;
        }

        .supplier-name-text {
            font-size: 14px;
            font-weight: 700;
            color: var(--text-heading);
            margin: 0;
        }

        .contact-person-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 11.5px;
            color: var(--text-muted);
            margin-top: 3px;
        }

        .info-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--text-heading);
            text-decoration: none;
            font-size: 13px;
            transition: color 0.15s ease;
        }

        .info-link:hover {
            color: var(--brand-primary-hover);
        }

        /* Status & Code Badges */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11.5px;
            font-weight: 700;
            text-transform: capitalize;
            line-height: 1;
        }

        .status-badge.active {
            background: #ecfdf5;
            color: #059669;
            border: 1px solid #a7f3d0;
        }

        .status-badge.inactive {
            background: #f8fafc;
            color: #64748b;
            border: 1px solid #e2e8f0;
        }

        .status-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background-color: currentColor;
            display: inline-block;
        }

        .code-pill {
            font-family: 'JetBrains Mono', Consolas, monospace;
            background: #fffbeb;
            color: #b45309;
            border: 1px solid #fde68a;
            padding: 3px 8px;
            border-radius: 6px;
            font-size: 11.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .count-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 9px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
            background: #f1f5f9;
            color: var(--text-heading);
            border: 1px solid var(--border-soft);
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

        .btn-action-icon.toggle:hover {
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

        /* Modern Modal Styling */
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
            max-width: 520px;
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

        .modal-actions {
            padding: 16px 22px;
            background: #f8fafc;
            border-top: 1px solid var(--border-soft);
            display: flex;
            justify-content: flex-end;
            gap: 12px;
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
                        <i class="fa-solid fa-truck-field" style="color: var(--brand-primary);"></i>
                        Suppliers & Vendors Directory
                    </h1>
                    <p class="page-subtitle">Manage registered vendors, procurement sources, and item distributors</p>
                </div>
                <div class="header-actions">
                    <a href="<?php echo base_url('institution/inventory_purchase'); ?>" class="btn-outline-neutral">
                        <i class="fa-solid fa-cart-shopping" style="color: var(--brand-primary);"></i> Purchase History
                    </a>
                    <a href="<?php echo base_url('institution/inventory_product'); ?>" class="btn-outline-neutral">
                        <i class="fa-solid fa-boxes-stacked" style="color: var(--brand-primary);"></i> Products Roster
                    </a>
                    <a href="<?php echo base_url('institution/report_inventory'); ?>" class="btn-outline-neutral">
                        <i class="fa-solid fa-chart-pie" style="color: var(--brand-primary);"></i> Inventory Report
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
                $total_sups = count($suppliers);
                $active_sups = 0;
                $total_orders = 0;
                $total_spend = 0.00;
                foreach ($suppliers as $sup) {
                    $is_active = (!isset($sup->status) || $sup->status !== 'inactive');
                    if ($is_active) $active_sups++;
                    $total_orders += intval($sup->purchase_count ?? 0);
                    $total_spend += floatval($sup->total_purchase_amount ?? 0);
                }
            ?>

            <!-- KPI Metric Cards -->
            <div class="kpi-metrics-grid">
                <div class="kpi-card">
                    <div class="kpi-icon amber">
                        <i class="fa-solid fa-truck-ramp-box"></i>
                    </div>
                    <div class="kpi-info">
                        <div class="kpi-label">Total Suppliers</div>
                        <div class="kpi-value"><?php echo $total_sups; ?></div>
                        <div class="kpi-subtext">Registered vendor accounts</div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon emerald">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <div class="kpi-info">
                        <div class="kpi-label">Active Vendors</div>
                        <div class="kpi-value" style="color: #059669;"><?php echo $active_sups; ?> / <?php echo $total_sups; ?></div>
                        <div class="kpi-subtext">Ready for purchase orders</div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon blue">
                        <i class="fa-solid fa-receipt"></i>
                    </div>
                    <div class="kpi-info">
                        <div class="kpi-label">Purchase Orders</div>
                        <div class="kpi-value"><?php echo $total_orders; ?></div>
                        <div class="kpi-subtext">Total procurement bills</div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon purple">
                        <i class="fa-solid fa-hand-holding-dollar"></i>
                    </div>
                    <div class="kpi-info">
                        <div class="kpi-label">Total Spend (BDT)</div>
                        <div class="kpi-value"><?php echo number_format($total_spend, 2); ?></div>
                        <div class="kpi-subtext">Billed procurement volume</div>
                    </div>
                </div>
            </div>

            <!-- Workspace Dual Split: Left Create Form, Right Suppliers Table -->
            <div class="workspace-split">
                <!-- Left Form Panel -->
                <div class="content-card">
                    <div class="card-header-bar">
                        <h2>
                            <i class="fa-solid fa-user-plus" style="color: var(--brand-primary);"></i>
                            Register Supplier
                        </h2>
                    </div>
                    <div class="card-body-form">
                        <form method="POST" action="<?php echo base_url('institution/inventory_supplier'); ?>">
                            <input type="hidden" name="action" value="create">

                            <div class="form-group-modern">
                                <label>Company / Supplier Name <span class="req">*</span></label>
                                <input type="text" name="name" class="input-modern" placeholder="e.g. National Stationery & Tech" required>
                            </div>

                            <div class="form-group-modern">
                                <label>Supplier Code / ID Tag</label>
                                <input type="text" name="supplier_code" class="input-modern" placeholder="e.g. SUP-01, VEND-TECH">
                            </div>

                            <div class="form-group-modern">
                                <label>Status</label>
                                <select name="status" class="input-modern">
                                    <option value="active" selected>Active (Operational)</option>
                                    <option value="inactive">Inactive (Disabled)</option>
                                </select>
                            </div>

                            <div class="form-group-modern">
                                <label>Key Contact Person</label>
                                <input type="text" name="contact_person" class="input-modern" placeholder="e.g. Abdur Rahim (Manager)">
                            </div>

                            <div class="form-group-modern">
                                <label>Phone / Mobile</label>
                                <input type="text" name="phone" class="input-modern" placeholder="017XXXXXXXX">
                            </div>

                            <div class="form-group-modern">
                                <label>Email Address</label>
                                <input type="email" name="email" class="input-modern" placeholder="supplier@example.com">
                            </div>

                            <div class="form-group-modern">
                                <label>Address / Office Details</label>
                                <textarea name="address" class="input-modern" rows="3" placeholder="Office location, shop number, or market name..."></textarea>
                            </div>

                            <button type="submit" class="btn-modern-primary" style="width: 100%; justify-content: center; margin-top: 8px;">
                                <i class="fa-solid fa-save"></i> Save Supplier
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Right Table Panel -->
                <div class="content-card">
                    <div class="card-header-bar">
                        <div style="display: flex; align-items: center; gap: 14px; flex-wrap: wrap;">
                            <h2>
                                <i class="fa-solid fa-list-check" style="color: var(--brand-primary);"></i>
                                Suppliers Directory (<?php echo $total_sups; ?>)
                            </h2>
                            <div class="filter-tab-group">
                                <button type="button" class="filter-tab-btn active" data-filter="all" onclick="filterSupByStatus('all', this)">
                                    All (<?php echo $total_sups; ?>)
                                </button>
                                <button type="button" class="filter-tab-btn" data-filter="active" onclick="filterSupByStatus('active', this)">
                                    Active (<?php echo $active_sups; ?>)
                                </button>
                                <button type="button" class="filter-tab-btn" data-filter="inactive" onclick="filterSupByStatus('inactive', this)">
                                    Inactive (<?php echo ($total_sups - $active_sups); ?>)
                                </button>
                            </div>
                        </div>

                        <div class="search-box">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="text" id="supSearchInput" class="search-input" placeholder="Search name, code or contact...">
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="modern-table" id="suppliersTable">
                            <thead>
                                <tr>
                                    <th>Supplier & Representative</th>
                                    <th>Supplier Code</th>
                                    <th>Status</th>
                                    <th>Orders & Trade</th>
                                    <th>Contact Details</th>
                                    <th>Address</th>
                                    <th style="text-align: right;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($suppliers)): ?>
                                    <?php foreach ($suppliers as $sup): 
                                        $sup_status = (!isset($sup->status) || $sup->status !== 'inactive') ? 'active' : 'inactive';
                                        $p_orders = intval($sup->purchase_count ?? 0);
                                        $p_amount = floatval($sup->total_purchase_amount ?? 0);
                                    ?>
                                        <tr data-status="<?php echo $sup_status; ?>">
                                            <td>
                                                <div class="supplier-meta-cell">
                                                    <div class="supplier-avatar-box">
                                                        <i class="fa-solid fa-truck"></i>
                                                    </div>
                                                    <div>
                                                        <h4 class="supplier-name-text"><?php echo htmlspecialchars((string)($sup->name ?? '')); ?></h4>
                                                        <div class="contact-person-badge">
                                                            <i class="fa-solid fa-user-tie"></i>
                                                            <span><?php echo htmlspecialchars($sup->contact_person ?: 'No contact person'); ?></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <?php if (!empty($sup->supplier_code)): ?>
                                                    <span class="code-pill">
                                                        <i class="fa-solid fa-hashtag" style="font-size: 10px;"></i>
                                                        <?php echo htmlspecialchars((string)($sup->supplier_code ?? '')); ?>
                                                    </span>
                                                <?php else: ?>
                                                    <span style="color: var(--text-muted); font-size: 12px;">—</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <span class="status-badge <?php echo $sup_status; ?>">
                                                    <span class="status-dot"></span>
                                                    <?php echo ucfirst($sup_status); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <div style="display: flex; flex-direction: column; gap: 4px;">
                                                    <span class="count-pill">
                                                        <i class="fa-solid fa-cart-shopping" style="color: var(--brand-primary); font-size: 11px;"></i>
                                                        <?php echo $p_orders; ?> Orders
                                                    </span>
                                                    <?php if ($p_orders > 0): ?>
                                                        <span style="font-size: 11.5px; color: #059669; font-weight: 700;">
                                                            ৳ <?php echo number_format($p_amount, 2); ?>
                                                        </span>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                            <td>
                                                <div style="display: flex; flex-direction: column; gap: 4px;">
                                                    <?php if (!empty($sup->phone)): ?>
                                                        <a href="tel:<?php echo htmlspecialchars((string)($sup->phone ?? '')); ?>" class="info-link">
                                                            <i class="fa-solid fa-phone" style="color: #059669; font-size: 11px;"></i>
                                                            <strong><?php echo htmlspecialchars((string)($sup->phone ?? '')); ?></strong>
                                                        </a>
                                                    <?php endif; ?>
                                                    <?php if (!empty($sup->email)): ?>
                                                        <a href="mailto:<?php echo htmlspecialchars((string)($sup->email ?? '')); ?>" class="info-link">
                                                            <i class="fa-solid fa-envelope" style="color: #2563eb; font-size: 11px;"></i>
                                                            <span style="font-size: 12px; color: var(--text-muted);"><?php echo htmlspecialchars((string)($sup->email ?? '')); ?></span>
                                                        </a>
                                                    <?php endif; ?>
                                                    <?php if (empty($sup->phone) && empty($sup->email)): ?>
                                                        <span style="color: var(--text-muted); font-size: 12px;">No contact info</span>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                            <td>
                                                <?php if (!empty($sup->address)): ?>
                                                    <span style="font-size: 13px; color: var(--text-body);">
                                                        <?php echo htmlspecialchars((string)($sup->address ?? '')); ?>
                                                    </span>
                                                <?php else: ?>
                                                    <span style="color: var(--text-muted); font-size: 12px; font-style: italic;">
                                                        No address entered
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td style="text-align: right;">
                                                <div class="action-btn-group">
                                                    <!-- Fast Status Toggle Form -->
                                                    <form method="POST" action="<?php echo base_url('institution/inventory_supplier'); ?>" style="display: inline; margin: 0;">
                                                        <input type="hidden" name="action" value="toggle_status">
                                                        <input type="hidden" name="id" value="<?php echo $sup->id; ?>">
                                                        <button type="submit" 
                                                                class="btn-action-icon toggle" 
                                                                title="Toggle Status (Current: <?php echo ucfirst($sup_status); ?>)">
                                                            <i class="fa-solid fa-power-off"></i>
                                                        </button>
                                                    </form>

                                                    <button type="button" 
                                                            class="btn-action-icon" 
                                                            title="Edit Supplier"
                                                            onclick="openEditSupplierModal(<?php echo htmlspecialchars(json_encode($sup), ENT_QUOTES, 'UTF-8'); ?>)">
                                                        <i class="fa-solid fa-pen-to-square"></i>
                                                    </button>
                                                    
                                                    <button type="button" 
                                                            class="btn-action-icon delete" 
                                                            title="Delete Supplier"
                                                            onclick="confirmDeleteSupplier(<?php echo $sup->id; ?>, '<?php echo htmlspecialchars(addslashes($sup->name)); ?>', <?php echo $p_orders; ?>)">
                                                        <i class="fa-solid fa-trash-can"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr id="noSupRow">
                                        <td colspan="7" style="text-align: center; padding: 48px 16px;">
                                            <div style="font-size: 38px; color: #cbd5e1; margin-bottom: 10px;">
                                                <i class="fa-solid fa-truck-field"></i>
                                            </div>
                                            <h4 style="margin: 0; color: var(--text-heading); font-size: 15px;">No Suppliers Registered</h4>
                                            <p style="margin: 4px 0 0; color: var(--text-muted); font-size: 13px;">Add your regular vendor or supplier using the form on the left.</p>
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

<!-- Modal: Edit Supplier -->
<div id="editSupplierModal" class="modern-modal">
    <div class="modal-card">
        <div class="modal-head">
            <h3>
                <i class="fa-solid fa-pen-to-square" style="color: var(--brand-primary);"></i>
                Edit Supplier Profile
            </h3>
            <button type="button" class="modal-close-btn" onclick="closeModal('editSupplierModal')">&times;</button>
        </div>
        <form method="POST" action="<?php echo base_url('institution/inventory_supplier'); ?>">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" id="edit_sup_id">
            <div class="modal-body">
                <div class="form-group-modern">
                    <label>Company / Supplier Name <span class="req">*</span></label>
                    <input type="text" name="name" id="edit_sup_name" class="input-modern" required>
                </div>

                <div class="form-group-modern">
                    <label>Supplier Code / ID Tag</label>
                    <input type="text" name="supplier_code" id="edit_sup_code" class="input-modern" placeholder="e.g. SUP-01, VEND-TECH">
                </div>

                <div class="form-group-modern">
                    <label>Status</label>
                    <select name="status" id="edit_sup_status" class="input-modern">
                        <option value="active">Active (Operational)</option>
                        <option value="inactive">Inactive (Disabled)</option>
                    </select>
                </div>

                <div class="form-group-modern">
                    <label>Key Contact Person</label>
                    <input type="text" name="contact_person" id="edit_sup_contact_person" class="input-modern">
                </div>

                <div class="form-group-modern">
                    <label>Phone / Mobile</label>
                    <input type="text" name="phone" id="edit_sup_phone" class="input-modern">
                </div>

                <div class="form-group-modern">
                    <label>Email Address</label>
                    <input type="email" name="email" id="edit_sup_email" class="input-modern">
                </div>

                <div class="form-group-modern">
                    <label>Address / Office Details</label>
                    <textarea name="address" id="edit_sup_address" class="input-modern" rows="3"></textarea>
                </div>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn-outline-neutral" onclick="closeModal('editSupplierModal')">Cancel</button>
                <button type="submit" class="btn-modern-primary">Update Supplier</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Delete Confirmation -->
<div id="deleteSupModal" class="modern-modal">
    <div class="modal-card" style="max-width: 440px;">
        <div class="modal-head" style="background: #fef2f2;">
            <h3 style="color: #991b1b;">
                <i class="fa-solid fa-triangle-exclamation" style="color: #ef4444;"></i>
                Confirm Supplier Deletion
            </h3>
            <button type="button" class="modal-close-btn" onclick="closeModal('deleteSupModal')">&times;</button>
        </div>
        <form method="POST" action="<?php echo base_url('institution/inventory_supplier'); ?>">
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" id="delete_sup_id">
            <div class="modal-body" style="padding: 22px; text-align: center;">
                <p style="font-size: 14px; color: var(--text-body); margin: 0 0 8px;">
                    Are you sure you want to delete supplier:
                </p>
                <p style="font-size: 15px; font-weight: 800; color: #991b1b; margin: 0 0 14px;" id="delete_sup_name_preview"></p>
                <div id="delete_sup_warning_box" style="display:none; background:#fff1f2; border:1px solid #fecdd3; border-radius:8px; padding:10px 14px; margin-bottom:12px; font-size:12px; color:#be123c; font-weight:600;">
                    <i class="fa-solid fa-triangle-exclamation"></i> Warning: <span id="delete_sup_count_text"></span> purchase bills are linked to this supplier!
                </div>
                <p style="font-size: 12px; color: var(--text-muted); margin: 0;">
                    Associated purchase history will retain the vendor ID reference for accounting integrity.
                </p>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn-outline-neutral" onclick="closeModal('deleteSupModal')">Cancel</button>
                <button type="submit" class="btn-modern-primary" style="background: linear-gradient(135deg, #ef4444, #dc2626); box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);">
                    Yes, Delete
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    let currentSupStatusFilter = 'all';

    function openEditSupplierModal(sup) {
        document.getElementById('edit_sup_id').value = sup.id;
        document.getElementById('edit_sup_name').value = sup.name || '';
        document.getElementById('edit_sup_code').value = sup.supplier_code || '';
        document.getElementById('edit_sup_status').value = sup.status || 'active';
        document.getElementById('edit_sup_contact_person').value = sup.contact_person || '';
        document.getElementById('edit_sup_phone').value = sup.phone || '';
        document.getElementById('edit_sup_email').value = sup.email || '';
        document.getElementById('edit_sup_address').value = sup.address || '';
        document.getElementById('editSupplierModal').style.display = 'flex';
    }

    function confirmDeleteSupplier(id, name, ordersCount) {
        document.getElementById('delete_sup_id').value = id;
        document.getElementById('delete_sup_name_preview').innerText = name;
        const warnBox = document.getElementById('delete_sup_warning_box');
        if (ordersCount > 0) {
            document.getElementById('delete_sup_count_text').innerText = ordersCount;
            warnBox.style.display = 'block';
        } else {
            warnBox.style.display = 'none';
        }
        document.getElementById('deleteSupModal').style.display = 'flex';
    }

    function closeModal(id) {
        document.getElementById(id).style.display = 'none';
    }

    window.onclick = function(event) {
        if (event.target.classList.contains('modern-modal')) {
            event.target.style.display = 'none';
        }
    };

    function filterSupByStatus(status, btn) {
        currentSupStatusFilter = status;
        document.querySelectorAll('.filter-tab-group .filter-tab-btn').forEach(b => b.classList.remove('active'));
        if (btn) btn.classList.add('active');
        applyCombinedSupFilter();
    }

    function applyCombinedSupFilter() {
        const query = (document.getElementById('supSearchInput').value || '').toLowerCase().trim();
        const rows = document.querySelectorAll('#suppliersTable tbody tr:not(#noSupRow)');

        rows.forEach(row => {
            const rowStatus = row.getAttribute('data-status') || 'active';
            const matchesStatus = (currentSupStatusFilter === 'all' || rowStatus === currentSupStatusFilter);
            const matchesQuery = (!query || row.innerText.toLowerCase().includes(query));

            row.style.display = (matchesStatus && matchesQuery) ? '' : 'none';
        });
    }

    // Client-side Instant Filter & Live Search
    document.getElementById('supSearchInput').addEventListener('input', applyCombinedSupFilter);
</script>
</body>
</html>
