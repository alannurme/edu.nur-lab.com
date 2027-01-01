<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Inventory Products', 'institution' => $institution)); ?>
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
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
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
            width: 52px;
            height: 52px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }

        .kpi-icon.amber {
            background: rgba(245, 158, 11, 0.12);
            color: #d97706;
        }

        .kpi-icon.emerald {
            background: rgba(16, 185, 129, 0.12);
            color: #059669;
        }

        .kpi-icon.rose {
            background: rgba(244, 63, 94, 0.12);
            color: #e11d48;
        }

        .kpi-icon.indigo {
            background: rgba(99, 102, 241, 0.12);
            color: #4f46e5;
        }

        .kpi-info {
            flex: 1;
        }

        .kpi-label {
            font-size: 12px;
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

        /* Filter & Control Bar */
        .controls-card {
            background: var(--card-bg);
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-lg);
            padding: 16px 20px;
            margin-bottom: 22px;
            box-shadow: var(--shadow-card);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
        }

        .filter-group {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            flex: 1;
        }

        .search-box {
            position: relative;
            min-width: 260px;
            flex: 1;
            max-width: 380px;
        }

        .search-box i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 14px;
        }

        .search-input {
            width: 100%;
            padding: 10px 14px 10px 38px;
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
            padding: 10px 14px;
            border-radius: var(--radius-md);
            border: 1px solid var(--border-soft);
            background: #f8fafc;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-heading);
            outline: none;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .filter-select:focus {
            background: #ffffff;
            border-color: var(--brand-primary);
        }

        /* Products Table Card */
        .content-card {
            background: var(--card-bg);
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-soft);
            box-shadow: var(--shadow-card);
            overflow: hidden;
            margin-bottom: 30px;
        }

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

        /* SKU Code Pill */
        .sku-badge {
            background: #f1f5f9;
            color: #334155;
            font-family: 'JetBrains Mono', Consolas, monospace;
            font-size: 12px;
            font-weight: 700;
            padding: 4px 8px;
            border-radius: 6px;
            border: 1px solid #e2e8f0;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        /* Product Avatar / Icon */
        .product-meta-cell {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .product-avatar-box {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: linear-gradient(135deg, #fef3c7, #fed7aa);
            color: #d97706;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
            font-weight: 700;
        }

        .product-info-col h4 {
            margin: 0;
            font-size: 14px;
            font-weight: 700;
            color: var(--text-heading);
        }

        .product-info-col p {
            margin: 3px 0 0 0;
            font-size: 12px;
            color: var(--text-muted);
            max-width: 260px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Pill Badges */
        .category-pill {
            background: #eef2ff;
            color: #4338ca;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            border: 1px solid #e0e7ff;
            white-space: nowrap;
        }

        .store-pill {
            background: #f0fdf4;
            color: #15803d;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            border: 1px solid #dcfce7;
            white-space: nowrap;
        }

        .stock-badge {
            font-weight: 800;
            font-size: 13px;
            padding: 4px 10px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .stock-badge.in-stock {
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .stock-badge.low-stock {
            background: #fffbeb;
            color: #b45309;
            border: 1px solid #fde68a;
        }

        .stock-badge.out-of-stock {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .price-badge {
            font-size: 13px;
            font-weight: 700;
            color: var(--text-heading);
        }

        /* Action Buttons */
        .action-btn-group {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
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
            max-width: 680px;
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
            font-size: 17px;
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
            padding: 24px;
            max-height: calc(85vh - 120px);
            overflow-y: auto;
        }

        .form-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .col-span-2 {
            grid-column: span 2;
        }

        .form-group-modern {
            margin-bottom: 6px;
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

        .modal-actions {
            padding: 16px 24px;
            background: #f8fafc;
            border-top: 1px solid var(--border-soft);
            display: flex;
            justify-content: flex-end;
            gap: 12px;
        }

        @media (max-width: 768px) {
            .form-grid-2 {
                grid-template-columns: 1fr;
            }
            .col-span-2 {
                grid-column: span 1;
            }
            .controls-card {
                flex-direction: column;
                align-items: stretch;
            }
            .filter-group {
                flex-direction: column;
                align-items: stretch;
            }
            .search-box {
                max-width: 100%;
            }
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
                        <i class="fa-solid fa-boxes-stacked" style="color: var(--brand-primary);"></i>
                        Inventory Products & Stock
                    </h1>
                    <p class="page-subtitle">Track warehouse stock, unit pricing, item categories, and store allocation</p>
                </div>
                <div class="header-actions">
                    <a href="<?php echo base_url('institution/report_inventory'); ?>" class="btn-outline-neutral">
                        <i class="fa-solid fa-chart-pie" style="color: var(--brand-primary);"></i> Stock Report
                    </a>
                    <button type="button" class="btn-modern-primary" onclick="openCreateProductModal()">
                        <i class="fa-solid fa-plus"></i> Add New Product
                    </button>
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
                $total_items = count($products);
                $total_qty = 0;
                $low_stock_count = 0;
                $total_inventory_value = 0;

                foreach ($products as $pr) {
                    $total_qty += intval($pr->total_stock);
                    if ($pr->available_stock <= 5) {
                        $low_stock_count++;
                    }
                    $total_inventory_value += ($pr->available_stock * floatval($pr->cost_price));
                }
            ?>

            <!-- KPI Metric Cards -->
            <div class="kpi-metrics-grid">
                <div class="kpi-card">
                    <div class="kpi-icon amber">
                        <i class="fa-solid fa-cubes"></i>
                    </div>
                    <div class="kpi-info">
                        <div class="kpi-label">Unique Products</div>
                        <div class="kpi-value"><?php echo number_format($total_items); ?></div>
                        <div class="kpi-subtext">Catalogued SKUs in inventory</div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon indigo">
                        <i class="fa-solid fa-warehouse"></i>
                    </div>
                    <div class="kpi-info">
                        <div class="kpi-label">Total Stock Quantity</div>
                        <div class="kpi-value"><?php echo number_format($total_qty); ?></div>
                        <div class="kpi-subtext">Aggregate units purchased</div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon emerald">
                        <i class="fa-solid fa-vault"></i>
                    </div>
                    <div class="kpi-info">
                        <div class="kpi-label">Stock Asset Value</div>
                        <div class="kpi-value">৳<?php echo number_format($total_inventory_value, 2); ?></div>
                        <div class="kpi-subtext">Current available cost value</div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon rose">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                    </div>
                    <div class="kpi-info">
                        <div class="kpi-label">Low Stock Alerts</div>
                        <div class="kpi-value" style="color: <?php echo ($low_stock_count > 0) ? '#e11d48' : '#059669'; ?>;">
                            <?php echo $low_stock_count; ?>
                        </div>
                        <div class="kpi-subtext">Items with ≤ 5 units in storage</div>
                    </div>
                </div>
            </div>

            <!-- Filter and Control Bar -->
            <div class="controls-card">
                <div class="filter-group">
                    <div class="search-box">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" id="liveSearchInput" class="search-input" placeholder="Search by name, SKU code, or store...">
                    </div>

                    <select id="categoryFilter" class="filter-select" onchange="applyFilters()">
                        <option value="">All Categories (<?php echo count($categories); ?>)</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo htmlspecialchars((string)($cat->name ?? '')); ?>"><?php echo htmlspecialchars((string)($cat->name ?? '')); ?></option>
                        <?php endforeach; ?>
                    </select>

                    <select id="storeFilter" class="filter-select" onchange="applyFilters()">
                        <option value="">All Store Rooms</option>
                        <?php foreach ($stores as $st): ?>
                            <option value="<?php echo htmlspecialchars((string)($st->name ?? '')); ?>"><?php echo htmlspecialchars((string)($st->name ?? '')); ?></option>
                        <?php endforeach; ?>
                    </select>

                    <select id="stockStatusFilter" class="filter-select" onchange="applyFilters()">
                        <option value="">All Stock Statuses</option>
                        <option value="in-stock">In Stock (> 5)</option>
                        <option value="low-stock">Low Stock (1 - 5)</option>
                        <option value="out-of-stock">Out of Stock (0)</option>
                    </select>
                </div>
            </div>

            <!-- Products Table Card -->
            <div class="content-card">
                <div class="table-responsive">
                    <table class="modern-table" id="productsTable">
                        <thead>
                            <tr>
                                <th>Item Code / SKU</th>
                                <th>Product Details</th>
                                <th>Category</th>
                                <th>Store Room</th>
                                <th>Cost Price</th>
                                <th>Sales Price</th>
                                <th>Total Stock</th>
                                <th>Available Stock</th>
                                <th style="text-align: right;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($products)): ?>
                                <?php foreach ($products as $p): ?>
                                    <?php
                                        $avail = intval($p->available_stock);
                                        $stockStatus = 'in-stock';
                                        if ($avail <= 0) {
                                            $stockStatus = 'out-of-stock';
                                        } elseif ($avail <= 5) {
                                            $stockStatus = 'low-stock';
                                        }
                                    ?>
                                    <tr data-category="<?php echo htmlspecialchars($p->category_name ?? ''); ?>"
                                        data-store="<?php echo htmlspecialchars($p->store_name ?? ''); ?>"
                                        data-stock-status="<?php echo $stockStatus; ?>">
                                        <td>
                                            <span class="sku-badge">
                                                <i class="fa-solid fa-barcode" style="color: var(--brand-primary);"></i>
                                                <?php echo htmlspecialchars((string)($p->code ?? '')); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="product-meta-cell">
                                                <div class="product-avatar-box">
                                                    <i class="fa-solid fa-box"></i>
                                                </div>
                                                <div class="product-info-col">
                                                    <h4><?php echo htmlspecialchars((string)($p->name ?? '')); ?></h4>
                                                    <?php if (!empty($p->description)): ?>
                                                        <p title="<?php echo htmlspecialchars((string)($p->description ?? '')); ?>">
                                                            <?php echo htmlspecialchars((string)($p->description ?? '')); ?>
                                                        </p>
                                                    <?php else: ?>
                                                        <p>No description entered</p>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="category-pill">
                                                <i class="fa-solid fa-tag"></i>
                                                <?php echo htmlspecialchars($p->category_name ?: 'General'); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="store-pill">
                                                <i class="fa-solid fa-warehouse"></i>
                                                <?php echo htmlspecialchars($p->store_name ?: 'Main Store'); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="price-badge">
                                                ৳<?php echo number_format(floatval($p->cost_price ?? 0), 2); ?>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="price-badge" style="color: #059669;">
                                                ৳<?php echo number_format(floatval($p->sales_price ?? 0), 2); ?>
                                            </div>
                                        </td>
                                        <td>
                                            <span style="font-weight: 600; color: var(--text-heading);">
                                                <?php echo $p->total_stock; ?>
                                            </span>
                                            <span style="font-size: 11px; color: var(--text-muted);">
                                                <?php echo htmlspecialchars($p->unit_name ?: 'Pcs'); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($stockStatus === 'out-of-stock'): ?>
                                                <span class="stock-badge out-of-stock">
                                                    <i class="fa-solid fa-circle-xmark"></i> 0 <?php echo htmlspecialchars($p->unit_name ?: 'Pcs'); ?>
                                                </span>
                                            <?php elseif ($stockStatus === 'low-stock'): ?>
                                                <span class="stock-badge low-stock">
                                                    <i class="fa-solid fa-triangle-exclamation"></i> <?php echo $avail; ?> <?php echo htmlspecialchars($p->unit_name ?: 'Pcs'); ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="stock-badge in-stock">
                                                    <i class="fa-solid fa-circle-check"></i> <?php echo $avail; ?> <?php echo htmlspecialchars($p->unit_name ?: 'Pcs'); ?>
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="text-align: right;">
                                            <div class="action-btn-group">
                                                <button type="button" 
                                                        class="btn-action-icon" 
                                                        title="Edit Product"
                                                        onclick="openEditProductModal(<?php echo htmlspecialchars(json_encode($p), ENT_QUOTES, 'UTF-8'); ?>)">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </button>
                                                
                                                <button type="button" 
                                                        class="btn-action-icon delete" 
                                                        title="Delete Product"
                                                        onclick="confirmDeleteProduct(<?php echo $p->id; ?>, '<?php echo htmlspecialchars(addslashes($p->name)); ?>')">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr id="noDataRow">
                                    <td colspan="9" style="text-align: center; padding: 50px 20px;">
                                        <div style="font-size: 40px; color: #cbd5e1; margin-bottom: 12px;">
                                            <i class="fa-solid fa-boxes-stacked"></i>
                                        </div>
                                        <h4 style="margin: 0; color: var(--text-heading); font-size: 16px;">No Inventory Products Found</h4>
                                        <p style="margin: 6px 0 16px; color: var(--text-muted); font-size: 13px;">Begin cataloguing items by clicking "Add New Product" above.</p>
                                        <button type="button" class="btn-modern-primary" onclick="openCreateProductModal()">
                                            <i class="fa-solid fa-plus"></i> Add First Product
                                        </button>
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

<!-- Modal: Create New Product -->
<div id="createProductModal" class="modern-modal">
    <div class="modal-card">
        <div class="modal-head">
            <h3>
                <i class="fa-solid fa-boxes-packing" style="color: var(--brand-primary);"></i>
                Add Product to Inventory
            </h3>
            <button type="button" class="modal-close-btn" onclick="closeModal('createProductModal')">&times;</button>
        </div>
        <form method="POST" action="<?php echo base_url('institution/inventory_product'); ?>">
            <input type="hidden" name="action" value="create">
            <div class="modal-body">
                <div class="form-grid-2">
                    <div class="col-span-2 form-group-modern">
                        <label>Product Name <span class="req">*</span></label>
                        <input type="text" name="name" class="input-modern" placeholder="e.g. A4 Paper Rim 80GSM, Whiteboard Marker..." required>
                    </div>

                    <div class="form-group-modern">
                        <label>Product Code / SKU</label>
                        <input type="text" name="code" class="input-modern" placeholder="Auto-generated if left blank">
                    </div>

                    <div class="form-group-modern">
                        <label>Category</label>
                        <select name="category_id" class="input-modern">
                            <option value="">-- Select Category --</option>
                            <?php foreach ($categories as $c): ?>
                                <option value="<?php echo $c->id; ?>"><?php echo htmlspecialchars((string)($c->name ?? '')); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group-modern">
                        <label>Store Room / Location</label>
                        <select name="store_id" class="input-modern">
                            <option value="">-- Select Store --</option>
                            <?php foreach ($stores as $s): ?>
                                <option value="<?php echo $s->id; ?>"><?php echo htmlspecialchars((string)($s->name ?? '')); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group-modern">
                        <label>Unit of Measure</label>
                        <select name="unit_id" class="input-modern">
                            <option value="">-- Select Unit --</option>
                            <?php foreach ($units as $u): ?>
                                <option value="<?php echo $u->id; ?>"><?php echo htmlspecialchars((string)($u->name ?? '')); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group-modern">
                        <label>Cost Price (৳)</label>
                        <input type="number" step="0.01" name="cost_price" class="input-modern" value="0.00">
                    </div>

                    <div class="form-group-modern">
                        <label>Sales Price (৳)</label>
                        <input type="number" step="0.01" name="sales_price" class="input-modern" value="0.00">
                    </div>

                    <div class="col-span-2 form-group-modern">
                        <label>Initial Opening Stock</label>
                        <input type="number" name="total_stock" class="input-modern" value="0" min="0">
                        <small style="color: var(--text-muted); font-size: 11px; margin-top: 3px; display: block;">Available stock will initially match opening total stock quantity.</small>
                    </div>

                    <div class="col-span-2 form-group-modern">
                        <label>Description / Specifications</label>
                        <textarea name="description" class="input-modern" rows="2" placeholder="Brand, manufacturer model, or storage specifications..."></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn-outline-neutral" onclick="closeModal('createProductModal')">Cancel</button>
                <button type="submit" class="btn-modern-primary">Save Product</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Edit Product -->
<div id="editProductModal" class="modern-modal">
    <div class="modal-card">
        <div class="modal-head">
            <h3>
                <i class="fa-solid fa-pen-to-square" style="color: var(--brand-primary);"></i>
                Edit Product Information
            </h3>
            <button type="button" class="modal-close-btn" onclick="closeModal('editProductModal')">&times;</button>
        </div>
        <form method="POST" action="<?php echo base_url('institution/inventory_product'); ?>">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" id="edit_product_id">
            <div class="modal-body">
                <div class="form-grid-2">
                    <div class="col-span-2 form-group-modern">
                        <label>Product Name <span class="req">*</span></label>
                        <input type="text" name="name" id="edit_product_name" class="input-modern" required>
                    </div>

                    <div class="form-group-modern">
                        <label>Product Code / SKU</label>
                        <input type="text" name="code" id="edit_product_code" class="input-modern">
                    </div>

                    <div class="form-group-modern">
                        <label>Category</label>
                        <select name="category_id" id="edit_category_id" class="input-modern">
                            <option value="">-- Select Category --</option>
                            <?php foreach ($categories as $c): ?>
                                <option value="<?php echo $c->id; ?>"><?php echo htmlspecialchars((string)($c->name ?? '')); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group-modern">
                        <label>Store Room / Location</label>
                        <select name="store_id" id="edit_store_id" class="input-modern">
                            <option value="">-- Select Store --</option>
                            <?php foreach ($stores as $s): ?>
                                <option value="<?php echo $s->id; ?>"><?php echo htmlspecialchars((string)($s->name ?? '')); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group-modern">
                        <label>Unit of Measure</label>
                        <select name="unit_id" id="edit_unit_id" class="input-modern">
                            <option value="">-- Select Unit --</option>
                            <?php foreach ($units as $u): ?>
                                <option value="<?php echo $u->id; ?>"><?php echo htmlspecialchars((string)($u->name ?? '')); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group-modern">
                        <label>Cost Price (৳)</label>
                        <input type="number" step="0.01" name="cost_price" id="edit_cost_price" class="input-modern">
                    </div>

                    <div class="form-group-modern">
                        <label>Sales Price (৳)</label>
                        <input type="number" step="0.01" name="sales_price" id="edit_sales_price" class="input-modern">
                    </div>

                    <div class="form-group-modern">
                        <label>Total Purchased Stock</label>
                        <input type="number" name="total_stock" id="edit_total_stock" class="input-modern" min="0">
                    </div>

                    <div class="form-group-modern">
                        <label>Available In-Hand Stock</label>
                        <input type="number" name="available_stock" id="edit_available_stock" class="input-modern" min="0">
                    </div>

                    <div class="col-span-2 form-group-modern">
                        <label>Description / Specifications</label>
                        <textarea name="description" id="edit_description" class="input-modern" rows="2"></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn-outline-neutral" onclick="closeModal('editProductModal')">Cancel</button>
                <button type="submit" class="btn-modern-primary">Update Product</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Delete Confirmation -->
<div id="deleteConfirmModal" class="modern-modal">
    <div class="modal-card" style="max-width: 440px;">
        <div class="modal-head" style="background: #fef2f2;">
            <h3 style="color: #991b1b;">
                <i class="fa-solid fa-triangle-exclamation" style="color: #ef4444;"></i>
                Confirm Product Deletion
            </h3>
            <button type="button" class="modal-close-btn" onclick="closeModal('deleteConfirmModal')">&times;</button>
        </div>
        <form method="POST" action="<?php echo base_url('institution/inventory_product'); ?>">
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" id="delete_product_id">
            <div class="modal-body" style="padding: 22px; text-align: center;">
                <p style="font-size: 14px; color: var(--text-body); margin: 0 0 8px;">
                    Are you sure you want to permanently delete:
                </p>
                <p style="font-size: 15px; font-weight: 800; color: #991b1b; margin: 0 0 14px;" id="delete_product_name_preview"></p>
                <p style="font-size: 12px; color: var(--text-muted); margin: 0;">
                    This item will be removed from stock management and inventory lists.
                </p>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn-outline-neutral" onclick="closeModal('deleteConfirmModal')">Cancel</button>
                <button type="submit" class="btn-modern-primary" style="background: linear-gradient(135deg, #ef4444, #dc2626); box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);">
                    Yes, Delete
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openCreateProductModal() {
        document.getElementById('createProductModal').style.display = 'flex';
    }

    function openEditProductModal(item) {
        document.getElementById('edit_product_id').value = item.id;
        document.getElementById('edit_product_name').value = item.name || '';
        document.getElementById('edit_product_code').value = item.code || '';
        document.getElementById('edit_category_id').value = item.category_id || '';
        document.getElementById('edit_store_id').value = item.store_id || '';
        document.getElementById('edit_unit_id').value = item.unit_id || '';
        document.getElementById('edit_cost_price').value = item.cost_price || '0.00';
        document.getElementById('edit_sales_price').value = item.sales_price || '0.00';
        document.getElementById('edit_total_stock').value = item.total_stock || '0';
        document.getElementById('edit_available_stock').value = item.available_stock || '0';
        document.getElementById('edit_description').value = item.description || '';

        document.getElementById('editProductModal').style.display = 'flex';
    }

    function confirmDeleteProduct(id, name) {
        document.getElementById('delete_product_id').value = id;
        document.getElementById('delete_product_name_preview').innerText = name;
        document.getElementById('deleteConfirmModal').style.display = 'flex';
    }

    function closeModal(modalId) {
        document.getElementById(modalId).style.display = 'none';
    }

    window.onclick = function(event) {
        if (event.target.classList.contains('modern-modal')) {
            event.target.style.display = 'none';
        }
    };

    // Client-side Instant Filter & Live Search
    function applyFilters() {
        const query = document.getElementById('liveSearchInput').value.toLowerCase().trim();
        const selectedCat = document.getElementById('categoryFilter').value.toLowerCase().trim();
        const selectedStore = document.getElementById('storeFilter').value.toLowerCase().trim();
        const selectedStatus = document.getElementById('stockStatusFilter').value.trim();

        const rows = document.querySelectorAll('#productsTable tbody tr:not(#noDataRow)');

        rows.forEach(row => {
            const rowText = row.innerText.toLowerCase();
            const rowCat = (row.getAttribute('data-category') || '').toLowerCase().trim();
            const rowStore = (row.getAttribute('data-store') || '').toLowerCase().trim();
            const rowStatus = row.getAttribute('data-stock-status') || '';

            const matchesQuery = !query || rowText.includes(query);
            const matchesCat = !selectedCat || rowCat === selectedCat;
            const matchesStore = !selectedStore || rowStore === selectedStore;
            const matchesStatus = !selectedStatus || rowStatus === selectedStatus;

            if (matchesQuery && matchesCat && matchesStore && matchesStatus) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    document.getElementById('liveSearchInput').addEventListener('input', applyFilters);
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const tbl = document.querySelector('table');
    if (!tbl) return;
    const bar = document.createElement('div');
    bar.style.cssText = 'display:flex;flex-wrap:wrap;gap:8px;align-items:center;justify-content:space-between;background:#f8fafc;border:1px solid #cbd5e1;border-radius:10px;padding:10px 14px;margin-bottom:12px;font-size:12px;';
    bar.innerHTML = `<form method="POST" action="<?php echo site_url('institution/inventory_product'); ?>" enctype="multipart/form-data" style="display:flex;gap:6px;align-items:center;margin:0;">
        <input type="hidden" name="action" value="csv_import">
        <strong>Bulk Import Products CSV:</strong>
        <input type="file" name="csv_file" accept=".csv" required style="font-size:11.5px;">
        <button type="submit" style="background:#059669;color:#fff;border:none;padding:5px 10px;border-radius:6px;font-weight:700;cursor:pointer;">Import</button>
    </form>
    <span style="color:#dc2626;font-weight:700;"><i class="fa-solid fa-triangle-exclamation"></i> Low-stock items (&le;5) highlighted</span>`;
    tbl.parentNode.insertBefore(bar, tbl);
});
</script>
</body>
</html>
