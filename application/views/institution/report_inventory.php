<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Inventory & Asset Audit Reports', 'institution' => $institution)); ?>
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
        .code-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-family: monospace;
            background: #f1f5f9;
            color: #334155;
            padding: 3px 8px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
            border: 1px solid #e2e8f0;
        }

        .badge-status {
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

        .badge-operational {
            background: #ecfdf5;
            color: #059669;
            border: 1px solid #a7f3d0;
        }

        .badge-maintenance {
            background: #fffbeb;
            color: #d97706;
            border: 1px solid #fde68a;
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
                            <i class="fa-solid fa-boxes-stacked"></i>
                        </span>
                        Inventory & Asset Reports
                    </h1>
                    <p class="page-subtitle">Campus infrastructure assets, lab equipment inventory, furniture stock, and audit logs</p>
                </div>
                <div class="header-actions">
                    <button type="button" class="btn-print-primary" onclick="window.print()">
                        <i class="fa-solid fa-print"></i> Print Report
                    </button>
                </div>
            </div>

            <?php
                $total_items = !empty($products) ? count($products) : 0;
                $sum_total_stock = 0;
                $sum_avail_stock = 0;
                $sum_stock_value = 0;
                if (!empty($products)) {
                    foreach ($products as $p) {
                        $t_qty = intval($p->total_stock ?? 0);
                        $a_qty = intval($p->available_stock ?? 0);
                        $c_price = floatval($p->cost_price ?? 0);
                        $sum_total_stock += $t_qty;
                        $sum_avail_stock += $a_qty;
                        $sum_stock_value += ($a_qty * $c_price);
                    }
                }
                $selected_cat_id = intval($category_id ?? 0);
            ?>

            <!-- KPI Metric Summary Row -->
            <div class="kpi-row">
                <div class="kpi-card">
                    <div class="kpi-icon-wrap" style="background: #eff6ff; color: #2563eb;">
                        <i class="fa-solid fa-boxes-stacked"></i>
                    </div>
                    <div class="kpi-metric-info">
                        <div class="kpi-label">Total Items</div>
                        <div class="kpi-value" style="color: #2563eb;"><?php echo $total_items; ?></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap" style="background: #f1f5f9; color: #475569;">
                        <i class="fa-solid fa-layer-group"></i>
                    </div>
                    <div class="kpi-metric-info">
                        <div class="kpi-label">Total Quantity</div>
                        <div class="kpi-value"><?php echo number_format($sum_total_stock); ?></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap" style="background: #ecfdf5; color: #059669;">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <div class="kpi-metric-info">
                        <div class="kpi-label">Available Stock</div>
                        <div class="kpi-value" style="color: #059669;"><?php echo number_format($sum_avail_stock); ?></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap" style="background: #fef3c7; color: #d97706;">
                        <i class="fa-solid fa-coins"></i>
                    </div>
                    <div class="kpi-metric-info">
                        <div class="kpi-label">Stock Value (Cost)</div>
                        <div class="kpi-value" style="color: #d97706;"><?php echo number_format($sum_stock_value, 2); ?></div>
                    </div>
                </div>
            </div>

            <!-- Report Card -->
            <div class="dashboard-card">
                <div class="card-header-clean">
                    <h3>
                        <i class="fa-solid fa-table-list" style="color: var(--brand-primary);"></i>
                        Institutional Assets &amp; Equipment Register
                    </h3>
                    <span style="font-size: 12.5px; font-weight: 700; color: var(--text-muted);">
                        Total Items: <?php echo $total_items; ?>
                    </span>
                </div>

                <!-- Filter Toolbar -->
                <div class="filter-toolbar-wrap">
                    <form method="GET" action="<?php echo base_url('institution/report_inventory'); ?>" style="display:flex; align-items:center; gap:12px; flex-wrap:wrap; flex:1;">
                        <select name="category_id" onchange="this.form.submit()" style="padding:9px 14px; border-radius:8px; border:1px solid var(--border-soft); background:#fff; font-size:13px; font-weight:600; color:var(--text-heading);">
                            <option value="">-- All Categories --</option>
                            <?php if (!empty($categories)): ?>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo intval($cat->id); ?>" <?php echo ($selected_cat_id === intval($cat->id)) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars((string)($cat->name ?? '')); ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                        <div class="search-box-custom">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="text" id="inventoryReportSearch" placeholder="Search asset name, code, category...">
                        </div>
                        <?php if ($selected_cat_id > 0): ?>
                            <a href="<?php echo base_url('institution/report_inventory'); ?>" style="font-size:13px; color:#ef4444; font-weight:600; text-decoration:none;">Reset</a>
                        <?php endif; ?>
                    </form>
                </div>

                <!-- Table Content -->
                <div style="overflow-x: auto;">
                    <table class="custom-data-table" id="inventoryReportTable">
                        <thead>
                            <tr>
                                <th>Asset Code</th>
                                <th>Item / Equipment</th>
                                <th>Category / Store</th>
                                <th style="text-align: right;">Total Qty</th>
                                <th style="text-align: right;">Available</th>
                                <th style="text-align: right;">Unit Cost</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($products)): ?>
                                <?php foreach ($products as $p): ?>
                                    <?php
                                        $t_qty = intval($p->total_stock ?? 0);
                                        $a_qty = intval($p->available_stock ?? 0);
                                        $unit = trim((string)($p->unit_name ?? ''));
                                        $unit_lbl = $unit !== '' ? ' ' . $unit : '';
                                        $code = trim((string)($p->code ?? ''));
                                    ?>
                                    <tr>
                                        <td>
                                            <span class="code-pill">
                                                <i class="fa-solid fa-barcode"></i> <?php echo htmlspecialchars($code !== '' ? $code : '#INV-' . intval($p->id)); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div style="font-weight: 700; color: var(--brand-dark);">
                                                <?php echo htmlspecialchars((string)($p->name ?? '—')); ?>
                                            </div>
                                            <?php if (!empty($p->description)): ?>
                                                <div style="font-size: 11px; color: var(--text-muted);"><?php echo htmlspecialchars((string)$p->description); ?></div>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div style="font-weight: 600; color: var(--text-heading);">
                                                <?php echo htmlspecialchars((string)(($p->category_name ?? '') !== '' ? $p->category_name : '—')); ?>
                                            </div>
                                            <?php if (!empty($p->store_name)): ?>
                                                <div style="font-size: 11px; color: var(--text-muted);"><?php echo htmlspecialchars((string)$p->store_name); ?></div>
                                            <?php endif; ?>
                                        </td>
                                        <td style="text-align: right; font-weight: 600;">
                                            <?php echo number_format($t_qty) . htmlspecialchars($unit_lbl); ?>
                                        </td>
                                        <td style="text-align: right;">
                                            <strong style="color: <?php echo $a_qty > 0 ? '#059669' : '#dc2626'; ?>; font-size: 14px;">
                                                <?php echo number_format($a_qty) . htmlspecialchars($unit_lbl); ?>
                                            </strong>
                                        </td>
                                        <td style="text-align: right; font-weight: 600;">
                                            <?php echo number_format(floatval($p->cost_price ?? 0), 2); ?>
                                        </td>
                                        <td>
                                            <?php if ($a_qty > 0): ?>
                                                <span class="badge-status badge-operational">
                                                    <i class="fa-solid fa-circle-check"></i> In Stock
                                                </span>
                                            <?php else: ?>
                                                <span class="badge-status badge-maintenance" style="background:#fef2f2; color:#dc2626; border-color:#fecaca;">
                                                    <i class="fa-solid fa-triangle-exclamation"></i> Out of Stock
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" style="text-align: center; padding: 48px 16px; color: var(--text-muted);">
                                        <div style="width: 56px; height: 56px; border-radius: 50%; background: #f1f5f9; display: flex; align-items: center; justify-content: center; margin: 0 auto 14px; color: #94a3b8; font-size: 22px;">
                                            <i class="fa-solid fa-boxes-stacked"></i>
                                        </div>
                                        <div style="font-size: 15px; font-weight: 700; color: var(--brand-dark); margin-bottom: 4px;">No data</div>
                                        <p style="font-size: 13px; margin: 0; color: var(--text-muted);">No inventory items found in the database.</p>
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
    document.getElementById('inventoryReportSearch')?.addEventListener('keyup', function() {
        const query = this.value.toLowerCase();
        const rows = document.querySelectorAll('#inventoryReportTable tbody tr');
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(query) ? '' : 'none';
        });
    });
</script>

</body>
</html>
