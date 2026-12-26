<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Measurement Units - Inventory', 'institution' => $institution)); ?>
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

        .kpi-icon.indigo {
            background: rgba(99, 102, 241, 0.12);
            color: #4f46e5;
        }

        .kpi-icon.emerald {
            background: rgba(16, 185, 129, 0.12);
            color: #059669;
        }

        .kpi-icon.cyan {
            background: rgba(6, 182, 212, 0.12);
            color: #0891b2;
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

        .unit-meta-cell {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .unit-avatar-box {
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

        .unit-name-text {
            font-size: 14px;
            font-weight: 700;
            color: var(--text-heading);
            margin: 0;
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
            max-width: 480px;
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
                        <i class="fa-solid fa-scale-balanced" style="color: var(--brand-primary);"></i>
                        Measurement Units Roster
                    </h1>
                    <p class="page-subtitle">Configure counting and quantity measurement units (e.g. Piece, Box, Packet, Rim, Kg)</p>
                </div>
                <div class="header-actions">
                    <a href="<?php echo base_url('institution/inventory_product'); ?>" class="btn-outline-neutral">
                        <i class="fa-solid fa-boxes-stacked" style="color: var(--brand-primary);"></i> Products Roster
                    </a>
                    <a href="<?php echo base_url('institution/inventory_category'); ?>" class="btn-outline-neutral">
                        <i class="fa-solid fa-tags" style="color: var(--brand-primary);"></i> Categories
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
                $total_units = count($units);
                $active_units = 0;
                $total_products_linked = 0;
                $total_stock_measured = 0;
                foreach ($units as $u) {
                    $is_active = (!isset($u->status) || $u->status !== 'inactive');
                    if ($is_active) $active_units++;
                    $total_products_linked += intval($u->product_count ?? 0);
                    $total_stock_measured += intval($u->total_stock ?? 0);
                }
            ?>

            <!-- KPI Metric Cards -->
            <div class="kpi-metrics-grid">
                <div class="kpi-card">
                    <div class="kpi-icon amber">
                        <i class="fa-solid fa-scale-balanced"></i>
                    </div>
                    <div class="kpi-info">
                        <div class="kpi-label">Defined Units</div>
                        <div class="kpi-value"><?php echo $total_units; ?></div>
                        <div class="kpi-subtext">Measurement standards</div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon emerald">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <div class="kpi-info">
                        <div class="kpi-label">Active Units</div>
                        <div class="kpi-value" style="color: #059669;"><?php echo $active_units; ?> / <?php echo $total_units; ?></div>
                        <div class="kpi-subtext">Ready for item registration</div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon indigo">
                        <i class="fa-solid fa-boxes-stacked"></i>
                    </div>
                    <div class="kpi-info">
                        <div class="kpi-label">Linked Products</div>
                        <div class="kpi-value"><?php echo $total_products_linked; ?></div>
                        <div class="kpi-subtext">Items measured with units</div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon cyan">
                        <i class="fa-solid fa-cubes-stacked"></i>
                    </div>
                    <div class="kpi-info">
                        <div class="kpi-label">Total Units in Stock</div>
                        <div class="kpi-value"><?php echo number_format($total_stock_measured); ?></div>
                        <div class="kpi-subtext">Cumulative stock units</div>
                    </div>
                </div>
            </div>

            <!-- Workspace Dual Split: Left Create Form, Right Units Table -->
            <div class="workspace-split">
                <!-- Left Form Panel -->
                <div class="content-card">
                    <div class="card-header-bar">
                        <h2>
                            <i class="fa-solid fa-plus-circle" style="color: var(--brand-primary);"></i>
                            Add Measurement Unit
                        </h2>
                    </div>
                    <div class="card-body-form">
                        <form method="POST" action="<?php echo base_url('institution/inventory_unit'); ?>">
                            <input type="hidden" name="action" value="create">

                            <div class="form-group-modern">
                                <label>Unit Name <span class="req">*</span></label>
                                <input type="text" name="name" class="input-modern" placeholder="e.g. Piece, Box, Rim, Kilogram" required>
                            </div>

                            <div class="form-group-modern">
                                <label>Unit Symbol / Abbreviation</label>
                                <input type="text" name="unit_code" class="input-modern" placeholder="e.g. pcs, box, kg, pkt, ltr">
                            </div>

                            <div class="form-group-modern">
                                <label>Status</label>
                                <select name="status" class="input-modern">
                                    <option value="active" selected>Active (Available)</option>
                                    <option value="inactive">Inactive (Disabled)</option>
                                </select>
                            </div>

                            <div class="form-group-modern">
                                <label>Description / Usage Note</label>
                                <textarea name="description" class="input-modern" rows="3" placeholder="e.g. Standard single item counting, bulk stationery box..."></textarea>
                            </div>

                            <button type="submit" class="btn-modern-primary" style="width: 100%; justify-content: center; margin-top: 8px;">
                                <i class="fa-solid fa-save"></i> Save Unit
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
                                Measurement Units (<?php echo $total_units; ?>)
                            </h2>
                            <div class="filter-tab-group">
                                <button type="button" class="filter-tab-btn active" data-filter="all" onclick="filterUnitByStatus('all', this)">
                                    All (<?php echo $total_units; ?>)
                                </button>
                                <button type="button" class="filter-tab-btn" data-filter="active" onclick="filterUnitByStatus('active', this)">
                                    Active (<?php echo $active_units; ?>)
                                </button>
                                <button type="button" class="filter-tab-btn" data-filter="inactive" onclick="filterUnitByStatus('inactive', this)">
                                    Inactive (<?php echo ($total_units - $active_units); ?>)
                                </button>
                            </div>
                        </div>

                        <div class="search-box">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="text" id="unitSearchInput" class="search-input" placeholder="Search unit name or symbol...">
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="modern-table" id="unitsTable">
                            <thead>
                                <tr>
                                    <th>Unit Name</th>
                                    <th>Symbol / Short Code</th>
                                    <th>Status</th>
                                    <th>Linked Products</th>
                                    <th>Description & Note</th>
                                    <th style="text-align: right;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($units)): ?>
                                    <?php foreach ($units as $u): 
                                        $u_status = (!isset($u->status) || $u->status !== 'inactive') ? 'active' : 'inactive';
                                        $u_p_count = intval($u->product_count ?? 0);
                                        $u_s_count = intval($u->total_stock ?? 0);
                                    ?>
                                        <tr data-status="<?php echo $u_status; ?>">
                                            <td>
                                                <div class="unit-meta-cell">
                                                    <div class="unit-avatar-box">
                                                        <i class="fa-solid fa-scale-balanced"></i>
                                                    </div>
                                                    <div>
                                                        <h4 class="unit-name-text"><?php echo htmlspecialchars((string)($u->name ?? '')); ?></h4>
                                                        <span style="font-size: 11px; color: var(--text-muted);">ID: #<?php echo $u->id; ?></span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <?php if (!empty($u->unit_code)): ?>
                                                    <span class="code-pill">
                                                        <i class="fa-solid fa-tag" style="font-size: 10px;"></i>
                                                        <?php echo htmlspecialchars((string)($u->unit_code ?? '')); ?>
                                                    </span>
                                                <?php else: ?>
                                                    <span style="color: var(--text-muted); font-size: 12px;">—</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <span class="status-badge <?php echo $u_status; ?>">
                                                    <span class="status-dot"></span>
                                                    <?php echo ucfirst($u_status); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <div style="display: flex; flex-direction: column; gap: 4px;">
                                                    <span class="count-pill">
                                                        <i class="fa-solid fa-boxes-stacked" style="color: var(--brand-primary); font-size: 11px;"></i>
                                                        <?php echo $u_p_count; ?> Products
                                                    </span>
                                                    <?php if ($u_p_count > 0): ?>
                                                        <span style="font-size: 11px; color: var(--text-muted);">
                                                            Stock: <strong><?php echo number_format($u_s_count); ?></strong> <?php echo htmlspecialchars($u->unit_code ?: $u->name); ?>
                                                        </span>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                            <td>
                                                <?php if (!empty($u->description)): ?>
                                                    <span style="font-size: 13px; color: var(--text-body);">
                                                        <?php echo htmlspecialchars((string)($u->description ?? '')); ?>
                                                    </span>
                                                <?php else: ?>
                                                    <span style="color: var(--text-muted); font-size: 12px; font-style: italic;">
                                                        No description entered
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td style="text-align: right;">
                                                <div class="action-btn-group">
                                                    <!-- Fast Status Toggle Form -->
                                                    <form method="POST" action="<?php echo base_url('institution/inventory_unit'); ?>" style="display: inline; margin: 0;">
                                                        <input type="hidden" name="action" value="toggle_status">
                                                        <input type="hidden" name="id" value="<?php echo $u->id; ?>">
                                                        <button type="submit" 
                                                                class="btn-action-icon toggle" 
                                                                title="Toggle Status (Current: <?php echo ucfirst($u_status); ?>)">
                                                            <i class="fa-solid fa-power-off"></i>
                                                        </button>
                                                    </form>

                                                    <button type="button" 
                                                            class="btn-action-icon" 
                                                            title="Edit Unit"
                                                            onclick="openEditUnitModal(<?php echo htmlspecialchars(json_encode($u), ENT_QUOTES, 'UTF-8'); ?>)">
                                                        <i class="fa-solid fa-pen-to-square"></i>
                                                    </button>
                                                    
                                                    <button type="button" 
                                                            class="btn-action-icon delete" 
                                                            title="Delete Unit"
                                                            onclick="confirmDeleteUnit(<?php echo $u->id; ?>, '<?php echo htmlspecialchars(addslashes($u->name)); ?>', <?php echo $u_p_count; ?>)">
                                                        <i class="fa-solid fa-trash-can"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr id="noUnitRow">
                                        <td colspan="6" style="text-align: center; padding: 48px 16px;">
                                            <div style="font-size: 38px; color: #cbd5e1; margin-bottom: 10px;">
                                                <i class="fa-solid fa-scale-balanced"></i>
                                            </div>
                                            <h4 style="margin: 0; color: var(--text-heading); font-size: 15px;">No Units Defined</h4>
                                            <p style="margin: 4px 0 0; color: var(--text-muted); font-size: 13px;">Add standard measurement units (e.g. Piece, Box) using the form on the left.</p>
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

<!-- Modal: Edit Unit -->
<div id="editUnitModal" class="modern-modal">
    <div class="modal-card">
        <div class="modal-head">
            <h3>
                <i class="fa-solid fa-pen-to-square" style="color: var(--brand-primary);"></i>
                Edit Measurement Unit
            </h3>
            <button type="button" class="modal-close-btn" onclick="closeModal('editUnitModal')">&times;</button>
        </div>
        <form method="POST" action="<?php echo base_url('institution/inventory_unit'); ?>">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" id="edit_unit_id">
            <div class="modal-body">
                <div class="form-group-modern">
                    <label>Unit Name <span class="req">*</span></label>
                    <input type="text" name="name" id="edit_unit_name" class="input-modern" required>
                </div>

                <div class="form-group-modern">
                    <label>Unit Symbol / Abbreviation</label>
                    <input type="text" name="unit_code" id="edit_unit_code" class="input-modern" placeholder="e.g. pcs, box, kg">
                </div>

                <div class="form-group-modern">
                    <label>Status</label>
                    <select name="status" id="edit_unit_status" class="input-modern">
                        <option value="active">Active (Available)</option>
                        <option value="inactive">Inactive (Disabled)</option>
                    </select>
                </div>

                <div class="form-group-modern">
                    <label>Description / Usage Note</label>
                    <textarea name="description" id="edit_unit_description" class="input-modern" rows="3"></textarea>
                </div>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn-outline-neutral" onclick="closeModal('editUnitModal')">Cancel</button>
                <button type="submit" class="btn-modern-primary">Update Unit</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Delete Confirmation -->
<div id="deleteUnitModal" class="modern-modal">
    <div class="modal-card" style="max-width: 440px;">
        <div class="modal-head" style="background: #fef2f2;">
            <h3 style="color: #991b1b;">
                <i class="fa-solid fa-triangle-exclamation" style="color: #ef4444;"></i>
                Confirm Unit Deletion
            </h3>
            <button type="button" class="modal-close-btn" onclick="closeModal('deleteUnitModal')">&times;</button>
        </div>
        <form method="POST" action="<?php echo base_url('institution/inventory_unit'); ?>">
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" id="delete_unit_id">
            <div class="modal-body" style="padding: 22px; text-align: center;">
                <p style="font-size: 14px; color: var(--text-body); margin: 0 0 8px;">
                    Are you sure you want to delete measurement unit:
                </p>
                <p style="font-size: 15px; font-weight: 800; color: #991b1b; margin: 0 0 14px;" id="delete_unit_name_preview"></p>
                <div id="delete_unit_warning_box" style="display:none; background:#fff1f2; border:1px solid #fecdd3; border-radius:8px; padding:10px 14px; margin-bottom:12px; font-size:12px; color:#be123c; font-weight:600;">
                    <i class="fa-solid fa-triangle-exclamation"></i> Warning: <span id="delete_unit_count_text"></span> products are currently configured with this unit!
                </div>
                <p style="font-size: 12px; color: var(--text-muted); margin: 0;">
                    Existing products assigned to this unit will become unassigned.
                </p>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn-outline-neutral" onclick="closeModal('deleteUnitModal')">Cancel</button>
                <button type="submit" class="btn-modern-primary" style="background: linear-gradient(135deg, #ef4444, #dc2626); box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);">
                    Yes, Delete
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    let currentUnitStatusFilter = 'all';

    function openEditUnitModal(u) {
        document.getElementById('edit_unit_id').value = u.id;
        document.getElementById('edit_unit_name').value = u.name || '';
        document.getElementById('edit_unit_code').value = u.unit_code || '';
        document.getElementById('edit_unit_status').value = u.status || 'active';
        document.getElementById('edit_unit_description').value = u.description || '';
        document.getElementById('editUnitModal').style.display = 'flex';
    }

    function confirmDeleteUnit(id, name, productCount) {
        document.getElementById('delete_unit_id').value = id;
        document.getElementById('delete_unit_name_preview').innerText = name;
        const warnBox = document.getElementById('delete_unit_warning_box');
        if (productCount > 0) {
            document.getElementById('delete_unit_count_text').innerText = productCount;
            warnBox.style.display = 'block';
        } else {
            warnBox.style.display = 'none';
        }
        document.getElementById('deleteUnitModal').style.display = 'flex';
    }

    function closeModal(id) {
        document.getElementById(id).style.display = 'none';
    }

    window.onclick = function(event) {
        if (event.target.classList.contains('modern-modal')) {
            event.target.style.display = 'none';
        }
    };

    function filterUnitByStatus(status, btn) {
        currentUnitStatusFilter = status;
        document.querySelectorAll('.filter-tab-group .filter-tab-btn').forEach(b => b.classList.remove('active'));
        if (btn) btn.classList.add('active');
        applyCombinedUnitFilter();
    }

    function applyCombinedUnitFilter() {
        const query = (document.getElementById('unitSearchInput').value || '').toLowerCase().trim();
        const rows = document.querySelectorAll('#unitsTable tbody tr:not(#noUnitRow)');

        rows.forEach(row => {
            const rowStatus = row.getAttribute('data-status') || 'active';
            const matchesStatus = (currentUnitStatusFilter === 'all' || rowStatus === currentUnitStatusFilter);
            const matchesQuery = (!query || row.innerText.toLowerCase().includes(query));

            row.style.display = (matchesStatus && matchesQuery) ? '' : 'none';
        });
    }

    // Client-side Instant Filter & Live Search
    document.getElementById('unitSearchInput').addEventListener('input', applyCombinedUnitFilter);
</script>
</body>
</html>
