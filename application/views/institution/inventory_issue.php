<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Item Dispatches & Issues - Inventory', 'institution' => $institution)); ?>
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
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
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
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-muted);
            margin-bottom: 4px;
        }

        .kpi-value {
            font-size: 22px;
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

        /* Filter Tab Bar */
        .filter-tabs-wrapper {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 18px;
            overflow-x: auto;
            padding-bottom: 4px;
        }

        .filter-tab-btn {
            background: #ffffff;
            border: 1px solid var(--border-soft);
            color: var(--text-muted);
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            white-space: nowrap;
            transition: all 0.2s ease;
        }

        .filter-tab-btn:hover {
            border-color: #cbd5e1;
            color: var(--text-heading);
        }

        .filter-tab-btn.active {
            background: var(--brand-dark);
            color: #ffffff;
            border-color: var(--brand-dark);
        }

        .filter-tab-badge {
            background: rgba(0, 0, 0, 0.08);
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 700;
        }

        .filter-tab-btn.active .filter-tab-badge {
            background: rgba(255, 255, 255, 0.2);
            color: #ffffff;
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
            gap: 12px;
            flex-wrap: wrap;
        }

        /* Search Box */
        .search-box {
            position: relative;
            min-width: 240px;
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

        .filter-select:focus {
            background: #ffffff;
            border-color: var(--brand-primary);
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
            padding: 14px 18px;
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

        .issue-code-badge {
            background: #fdf4ff;
            color: #a21caf;
            border: 1px solid #f0abfc;
            font-family: 'JetBrains Mono', Consolas, monospace;
            font-size: 12px;
            font-weight: 700;
            padding: 4px 8px;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .recipient-meta-cell {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .recipient-avatar-box {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: linear-gradient(135deg, #fef3c7, #fed7aa);
            color: #d97706;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            flex-shrink: 0;
            font-weight: 700;
        }

        .recipient-name-text {
            font-size: 13px;
            font-weight: 700;
            color: var(--text-heading);
            margin: 0;
        }

        .role-pill {
            display: inline-block;
            font-size: 10px;
            font-weight: 700;
            padding: 1px 6px;
            border-radius: 4px;
            text-transform: uppercase;
        }

        .role-pill.teacher { background: #dbeafe; color: #1e40af; }
        .role-pill.staff { background: #fef3c7; color: #b45309; }
        .role-pill.student { background: #e0e7ff; color: #4338ca; }
        .role-pill.department { background: #f3e8ff; color: #7e22ce; }
        .role-pill.other { background: #f1f5f9; color: #475569; }

        .qty-badge {
            background: rgba(245, 158, 11, 0.12);
            color: #d97706;
            font-weight: 800;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 13px;
            display: inline-block;
        }

        .badge-status {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            text-transform: capitalize;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .badge-status.badge-issued {
            background: #fffbeb;
            color: #b45309;
            border: 1px solid #fde68a;
        }

        .badge-status.badge-returned {
            background: #ecfdf5;
            color: #047857;
            border: 1px solid #a7f3d0;
        }

        .badge-status.badge-lost {
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }

        .badge-status.badge-damaged {
            background: #fff1f2;
            color: #be123c;
            border: 1px solid #fecdd3;
        }

        .overdue-tag {
            background: #fee2e2;
            color: #b91c1c;
            font-size: 10px;
            font-weight: 800;
            padding: 2px 6px;
            border-radius: 4px;
            margin-left: 6px;
            display: inline-block;
            text-transform: uppercase;
        }

        /* Action Buttons */
        .btn-table-action {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--border-soft);
            background: #ffffff;
            color: var(--text-muted);
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
            font-size: 12px;
        }

        .btn-table-action:hover {
            color: var(--brand-dark);
            background: #f8fafc;
            border-color: #cbd5e1;
        }

        .btn-table-action.return-btn {
            background: #ecfdf5;
            color: #059669;
            border-color: #a7f3d0;
        }

        .btn-table-action.return-btn:hover {
            background: #059669;
            color: #ffffff;
        }

        .btn-table-action.print-btn:hover {
            background: #dbeafe;
            color: #1d4ed8;
            border-color: #93c5fd;
        }

        .btn-table-action.delete-btn:hover {
            background: #fef2f2;
            color: #dc2626;
            border-color: #fca5a5;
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

        /* Modern Modals */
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
            max-width: 650px;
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
            gap: 16px;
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

        .modal-actions {
            padding: 16px 22px;
            background: #f8fafc;
            border-top: 1px solid var(--border-soft);
            display: flex;
            justify-content: flex-end;
            gap: 12px;
        }

        /* Printable Issue Slip (Gate Pass) styling */
        .issue-slip-paper {
            background: #ffffff;
            border: 1px dashed #cbd5e1;
            border-radius: 12px;
            padding: 24px;
            color: #0f172a;
            position: relative;
        }

        .slip-header-brand {
            text-align: center;
            border-bottom: 2px solid #0f172a;
            padding-bottom: 12px;
            margin-bottom: 16px;
        }

        .slip-institution-title {
            font-size: 18px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 0;
            color: #0f172a;
        }

        .slip-subtitle {
            font-size: 12px;
            font-weight: 700;
            color: #475569;
            margin: 4px 0 0 0;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .slip-meta-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            font-size: 12px;
            margin-bottom: 16px;
            background: #f8fafc;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        }

        .slip-meta-item strong {
            color: #64748b;
            display: block;
            font-size: 10px;
            text-transform: uppercase;
        }

        .slip-meta-item span {
            color: #0f172a;
            font-weight: 700;
            font-size: 13px;
        }

        .slip-items-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
            margin-bottom: 18px;
        }

        .slip-items-table th, .slip-items-table td {
            border: 1px solid #e2e8f0;
            padding: 8px 10px;
        }

        .slip-items-table th {
            background: #f1f5f9;
            font-weight: 700;
            text-align: left;
        }

        .slip-terms-box {
            font-size: 11px;
            color: #64748b;
            line-height: 1.4;
            background: #fffbeb;
            border: 1px solid #fde68a;
            border-radius: 6px;
            padding: 8px 12px;
            margin-bottom: 24px;
        }

        .slip-signatures-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-top: 36px;
            padding: 0 10px;
        }

        .slip-sign-col {
            text-align: center;
            width: 140px;
            border-top: 1px solid #94a3b8;
            padding-top: 6px;
            font-size: 11px;
            font-weight: 700;
            color: #334155;
        }

        @media print {
            body * {
                visibility: hidden;
            }
            #slipPrintContainer, #slipPrintContainer * {
                visibility: visible;
            }
            #slipPrintContainer {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                padding: 20px;
            }
            .no-print {
                display: none !important;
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
                        <i class="fa-solid fa-hand-holding-hand" style="color: var(--brand-primary);"></i>
                        Inventory Issues & Dispatches
                    </h1>
                    <p class="page-subtitle">Allocate educational equipment, laptops, lab items, and stationery to teachers, staff & departments</p>
                </div>
                <div class="header-actions">
                    <button type="button" class="btn-modern-primary" onclick="openNewIssueModal()">
                        <i class="fa-solid fa-plus-circle"></i> Issue New Item
                    </button>
                    <a href="<?php echo base_url('institution/inventory_product'); ?>" class="btn-outline-neutral">
                        <i class="fa-solid fa-boxes-stacked" style="color: var(--brand-primary);"></i> Products Roster
                    </a>
                    <a href="<?php echo base_url('institution/report_inventory'); ?>" class="btn-outline-neutral">
                        <i class="fa-solid fa-chart-line" style="color: #6366f1;"></i> Stock Report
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
                $active_issued = 0;
                $total_returned = 0;
                $active_units = 0;
                $overdue_count = 0;
                $today_str = date('Y-m-d');

                foreach ($issues as $iss) {
                    if ($iss->status === 'issued') {
                        $active_issued++;
                        $active_units += intval($iss->quantity);
                        if (!empty($iss->return_date) && $iss->return_date < $today_str) {
                            $overdue_count++;
                        }
                    } elseif ($iss->status === 'returned') {
                        $total_returned++;
                    }
                }
                $total_slips = count($issues);
                $return_rate = $total_slips > 0 ? round(($total_returned / $total_slips) * 100) : 0;
            ?>

            <!-- KPI Metric Cards -->
            <div class="kpi-metrics-grid">
                <div class="kpi-card">
                    <div class="kpi-icon amber">
                        <i class="fa-solid fa-clipboard-list"></i>
                    </div>
                    <div class="kpi-info">
                        <div class="kpi-label">Active Issued Logs</div>
                        <div class="kpi-value"><?php echo $active_issued; ?></div>
                        <div class="kpi-subtext">Currently in possession of staff</div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon blue">
                        <i class="fa-solid fa-box-open"></i>
                    </div>
                    <div class="kpi-info">
                        <div class="kpi-label">Active Units Dispatched</div>
                        <div class="kpi-value"><?php echo number_format($active_units); ?></div>
                        <div class="kpi-subtext">Physical units unreturned</div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon emerald">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <div class="kpi-info">
                        <div class="kpi-label">Returned & Restocked</div>
                        <div class="kpi-value" style="color: #059669;"><?php echo $total_returned; ?></div>
                        <div class="kpi-subtext"><?php echo $return_rate; ?>% restock rate</div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon rose">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                    </div>
                    <div class="kpi-info">
                        <div class="kpi-label">Overdue Returns</div>
                        <div class="kpi-value" style="color: <?php echo $overdue_count > 0 ? '#e11d48' : 'var(--brand-dark)'; ?>;"><?php echo $overdue_count; ?></div>
                        <div class="kpi-subtext"><?php echo $overdue_count > 0 ? 'Pending return date passed' : 'All returns on schedule'; ?></div>
                    </div>
                </div>
            </div>

            <!-- Filter Tabs -->
            <div class="filter-tabs-wrapper">
                <button type="button" class="filter-tab-btn active" onclick="setFilterTab('all', this)">
                    All Logs <span class="filter-tab-badge"><?php echo $total_slips; ?></span>
                </button>
                <button type="button" class="filter-tab-btn" onclick="setFilterTab('issued', this)">
                    Currently Issued <span class="filter-tab-badge"><?php echo $active_issued; ?></span>
                </button>
                <button type="button" class="filter-tab-btn" onclick="setFilterTab('overdue', this)">
                    Overdue <span class="filter-tab-badge" style="background: rgba(239, 68, 68, 0.15); color: #dc2626;"><?php echo $overdue_count; ?></span>
                </button>
                <button type="button" class="filter-tab-btn" onclick="setFilterTab('returned', this)">
                    Returned <span class="filter-tab-badge"><?php echo $total_returned; ?></span>
                </button>
            </div>

            <!-- Issues Registry Table -->
            <div class="content-card">
                <div class="card-header-bar">
                    <h2>
                        <i class="fa-solid fa-list-check" style="color: var(--brand-primary);"></i>
                        Issued Items Registry (<span id="visibleCount"><?php echo count($issues); ?></span>)
                    </h2>
                    <div class="header-tools">
                        <div class="search-box">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="text" id="issueSearchInput" class="search-input" placeholder="Search slip, recipient, product...">
                        </div>
                        <select id="statusFilterSelect" class="filter-select">
                            <option value="">All Statuses</option>
                            <option value="issued">Currently Issued</option>
                            <option value="returned">Returned</option>
                            <option value="lost">Lost</option>
                            <option value="damaged">Damaged</option>
                        </select>
                        <select id="recipientTypeFilterSelect" class="filter-select">
                            <option value="">All Recipients</option>
                            <option value="teacher">Teacher</option>
                            <option value="staff">Staff</option>
                            <option value="student">Student</option>
                            <option value="department">Department</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="modern-table" id="issuesTable">
                        <thead>
                            <tr>
                                <th>Issue Slip</th>
                                <th>Recipient & Role</th>
                                <th>Item Issued</th>
                                <th style="text-align: center;">Qty</th>
                                <th>Issue Date</th>
                                <th>Return Schedule</th>
                                <th>Status</th>
                                <th style="text-align: right;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($issues)): ?>
                                <?php foreach ($issues as $iss): ?>
                                    <?php 
                                        $rec_type = strtolower($iss->recipient_type ?: 'teacher');
                                        $is_overdue = ($iss->status === 'issued' && !empty($iss->return_date) && $iss->return_date < $today_str);
                                        $u_label = !empty($iss->unit_symbol) ? $iss->unit_symbol : (!empty($iss->unit_name) ? $iss->unit_name : 'pcs');
                                    ?>
                                    <tr data-status="<?php echo strtolower((string)($iss->status ?? '')); ?>" 
                                        data-recipient="<?php echo $rec_type; ?>"
                                        data-overdue="<?php echo $is_overdue ? '1' : '0'; ?>">
                                        <td>
                                            <span class="issue-code-badge">
                                                <i class="fa-solid fa-tag"></i>
                                                <?php echo htmlspecialchars((string)($iss->issue_code ?? '')); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="recipient-meta-cell">
                                                <div class="recipient-avatar-box">
                                                    <?php if ($rec_type === 'teacher'): ?>
                                                        <i class="fa-solid fa-chalkboard-user"></i>
                                                    <?php elseif ($rec_type === 'staff'): ?>
                                                        <i class="fa-solid fa-user-tie"></i>
                                                    <?php elseif ($rec_type === 'student'): ?>
                                                        <i class="fa-solid fa-graduation-cap"></i>
                                                    <?php elseif ($rec_type === 'department'): ?>
                                                        <i class="fa-solid fa-building"></i>
                                                    <?php else: ?>
                                                        <i class="fa-solid fa-user"></i>
                                                    <?php endif; ?>
                                                </div>
                                                <div>
                                                    <h4 class="recipient-name-text"><?php echo htmlspecialchars((string)($iss->recipient_name ?? '')); ?></h4>
                                                    <span class="role-pill <?php echo $rec_type; ?>"><?php echo ucfirst($rec_type); ?></span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div style="font-weight: 700; color: var(--brand-dark);">
                                                <?php echo htmlspecialchars($iss->product_name ?: 'Product #' . $iss->product_id); ?>
                                            </div>
                                            <div style="font-size: 11px; color: var(--text-muted); margin-top: 2px;">
                                                <?php if (!empty($iss->category_name)): ?>
                                                    <span style="color: #6366f1;"><?php echo htmlspecialchars((string)($iss->category_name ?? '')); ?></span>
                                                <?php endif; ?>
                                                <?php if (!empty($iss->remarks)): ?>
                                                    &bull; <?php echo htmlspecialchars((string)($iss->remarks ?? '')); ?>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td style="text-align: center;">
                                            <span class="qty-badge"><?php echo $iss->quantity; ?> <?php echo htmlspecialchars($u_label); ?></span>
                                        </td>
                                        <td>
                                            <span style="font-weight: 600; color: var(--text-heading);">
                                                <?php echo date('d M, Y', strtotime($iss->issue_date)); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if (!empty($iss->return_date)): ?>
                                                <span style="font-size: 13px; color: var(--text-heading); font-weight: 600;">
                                                    <?php echo date('d M, Y', strtotime($iss->return_date)); ?>
                                                </span>
                                                <?php if ($is_overdue): ?>
                                                    <span class="overdue-tag">Overdue</span>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <span style="color: var(--text-muted); font-size: 12px; font-style: italic;">
                                                    Open / Non-scheduled
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge-status badge-<?php echo $iss->status; ?>" 
                                                  onclick='openStatusModal(<?php echo json_encode($iss, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP); ?>)' 
                                                  title="Click to change status">
                                                <i class="fa-solid fa-circle" style="font-size: 7px;"></i>
                                                <?php echo ucfirst((string)($iss->status ?? '')); ?>
                                            </span>
                                        </td>
                                        <td style="text-align: right;">
                                            <div style="display: inline-flex; align-items: center; gap: 6px;">
                                                <!-- Print Slip / Gate Pass -->
                                                <button type="button" class="btn-table-action print-btn" 
                                                        onclick='openPrintSlipModal(<?php echo json_encode($iss, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP); ?>)' 
                                                        title="Print Gate Pass / Issue Slip">
                                                    <i class="fa-solid fa-print"></i>
                                                </button>

                                                <!-- Return Action if issued -->
                                                <?php if ($iss->status === 'issued'): ?>
                                                    <button type="button" class="btn-table-action return-btn" 
                                                            onclick='openReturnModal(<?php echo json_encode($iss, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP); ?>)' 
                                                            title="Return item to inventory">
                                                        <i class="fa-solid fa-rotate-left"></i>
                                                    </button>
                                                <?php endif; ?>

                                                <!-- Delete Action -->
                                                <button type="button" class="btn-table-action delete-btn" 
                                                        onclick='confirmDeleteIssue(<?php echo json_encode($iss, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP); ?>)' 
                                                        title="Delete issue record">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr id="noIssueRow">
                                    <td colspan="8" style="text-align: center; padding: 48px 16px;">
                                        <div style="font-size: 38px; color: #cbd5e1; margin-bottom: 10px;">
                                            <i class="fa-solid fa-hand-holding-hand"></i>
                                        </div>
                                        <h4 style="margin: 0; color: var(--text-heading); font-size: 15px;">No Inventory Items Issued</h4>
                                        <p style="margin: 4px 0 0; color: var(--text-muted); font-size: 13px;">Click "Issue New Item" above to allocate equipment, gadgets or stationery.</p>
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

<!-- Modal: New Issue -->
<div id="newIssueModal" class="modern-modal">
    <div class="modal-card">
        <div class="modal-head">
            <h3>
                <i class="fa-solid fa-hand-holding-hand" style="color: var(--brand-primary);"></i>
                Issue Inventory Item
            </h3>
            <button type="button" class="modal-close-btn" onclick="closeModal('newIssueModal')">&times;</button>
        </div>
        <form method="POST" action="<?php echo base_url('institution/inventory_issue'); ?>" onsubmit="return validateIssueForm()">
            <input type="hidden" name="action" value="create">
            <div class="modal-body">
                <div class="form-grid-2">
                    <div class="form-group-modern">
                        <label>Recipient Designation / Type <span class="req">*</span></label>
                        <select name="recipient_type" class="input-modern" required>
                            <option value="teacher" selected>Teacher</option>
                            <option value="staff">Staff / Office Member</option>
                            <option value="student">Student</option>
                            <option value="department">Department / Lab</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <div class="form-group-modern">
                        <label>Recipient Full Name / Title <span class="req">*</span></label>
                        <input type="text" name="recipient_name" class="input-modern" placeholder="e.g. Faruk Hossain (Physics Dept)" required>
                    </div>

                    <div class="form-group-modern">
                        <label>Select Item / Product <span class="req">*</span></label>
                        <select name="product_id" id="issueProductSelect" class="input-modern" required onchange="onProductSelectChanged()">
                            <option value="">-- Choose Product --</option>
                            <?php foreach ($products as $pr): ?>
                                <?php $pr_unit = !empty($pr->unit_symbol) ? $pr->unit_symbol : (!empty($pr->unit_name) ? $pr->unit_name : 'units'); ?>
                                <option value="<?php echo $pr->id; ?>" 
                                        data-stock="<?php echo $pr->available_stock; ?>" 
                                        data-unit="<?php echo htmlspecialchars($pr_unit); ?>"
                                        data-cat="<?php echo htmlspecialchars($pr->category_name ?: ''); ?>">
                                    <?php echo htmlspecialchars((string)($pr->name ?? '')); ?> (Stock: <?php echo $pr->available_stock; ?> <?php echo htmlspecialchars($pr_unit); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div id="stockNoticeBox" style="margin-top: 6px; font-size: 11px; display: none;"></div>
                    </div>

                    <div class="form-group-modern">
                        <label>Quantity to Issue <span class="req">*</span></label>
                        <input type="number" min="1" id="issueQuantityInput" name="quantity" class="input-modern" value="1" required oninput="validateIssueQty()">
                    </div>

                    <div class="form-group-modern">
                        <label>Issue Date <span class="req">*</span></label>
                        <input type="date" name="issue_date" class="input-modern" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>

                    <div class="form-group-modern">
                        <label>Expected Return Date</label>
                        <input type="date" name="return_date" class="input-modern">
                    </div>
                </div>

                <div class="form-group-modern" style="margin-top: 6px;">
                    <label>Purpose / Remarks</label>
                    <textarea name="remarks" class="input-modern" rows="2" placeholder="e.g. Science fair demonstration, mid-term examination duties, classroom equipment..."></textarea>
                </div>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn-outline-neutral" onclick="closeModal('newIssueModal')">Cancel</button>
                <button type="submit" id="submitIssueBtn" class="btn-modern-primary">
                    <i class="fa-solid fa-check"></i> Issue & Deduct Stock
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Return Item -->
<div id="returnItemModal" class="modern-modal">
    <div class="modal-card" style="max-width: 480px;">
        <div class="modal-head">
            <h3>
                <i class="fa-solid fa-rotate-left" style="color: #059669;"></i>
                Return Issued Item to Store
            </h3>
            <button type="button" class="modal-close-btn" onclick="closeModal('returnItemModal')">&times;</button>
        </div>
        <form method="POST" action="<?php echo base_url('institution/inventory_issue'); ?>">
            <input type="hidden" name="action" value="return">
            <input type="hidden" name="id" id="returnIssueId">
            <div class="modal-body">
                <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px; margin-bottom: 16px;">
                    <div style="font-size: 11px; text-transform: uppercase; color: var(--text-muted); font-weight: 700;">Issue Voucher</div>
                    <div style="font-weight: 800; font-size: 15px; color: var(--brand-dark);" id="returnSlipCode">ISS-0000</div>
                    <div style="margin-top: 6px; font-size: 13px; color: var(--text-heading);" id="returnProductDetails">Item: Laptop &bull; Qty: 1</div>
                    <div style="font-size: 12px; color: var(--text-muted); margin-top: 2px;" id="returnRecipientDetails">Recipient: Faruk Hossain</div>
                </div>

                <div class="form-group-modern">
                    <label>Actual Return Date <span class="req">*</span></label>
                    <input type="date" name="return_date" class="input-modern" value="<?php echo date('Y-m-d'); ?>" required>
                </div>

                <div class="form-group-modern">
                    <label>Return Condition / Notes</label>
                    <textarea name="return_notes" class="input-modern" rows="2" placeholder="e.g. Returned in good working condition, intact seals..."></textarea>
                </div>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn-outline-neutral" onclick="closeModal('returnItemModal')">Cancel</button>
                <button type="submit" class="btn-modern-primary" style="background: linear-gradient(135deg, #10b981, #059669);">
                    <i class="fa-solid fa-check"></i> Confirm Return & Restock
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Change Status -->
<div id="statusUpdateModal" class="modern-modal">
    <div class="modal-card" style="max-width: 440px;">
        <div class="modal-head">
            <h3>
                <i class="fa-solid fa-pen-to-square" style="color: var(--brand-primary);"></i>
                Update Issue Status
            </h3>
            <button type="button" class="modal-close-btn" onclick="closeModal('statusUpdateModal')">&times;</button>
        </div>
        <form method="POST" action="<?php echo base_url('institution/inventory_issue'); ?>">
            <input type="hidden" name="action" value="mark_status">
            <input type="hidden" name="id" id="statusIssueId">
            <div class="modal-body">
                <p style="font-size: 13px; color: var(--text-muted); margin: 0 0 14px 0;">
                    Select status for issue slip <strong id="statusSlipCode"></strong>:
                </p>
                <div class="form-group-modern">
                    <label>Status <span class="req">*</span></label>
                    <select name="status" id="statusSelect" class="input-modern" required>
                        <option value="issued">Issued (Currently in hand)</option>
                        <option value="returned">Returned (Restocked to store)</option>
                        <option value="lost">Lost</option>
                        <option value="damaged">Damaged</option>
                    </select>
                </div>
                <div style="font-size: 11px; color: #b45309; background: #fffbeb; border: 1px solid #fde68a; border-radius: 6px; padding: 10px; margin-top: 10px;">
                    <i class="fa-solid fa-circle-info"></i> Marking as <strong>Returned</strong> will automatically restock available quantities.
                </div>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn-outline-neutral" onclick="closeModal('statusUpdateModal')">Cancel</button>
                <button type="submit" class="btn-modern-primary">Save Status</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Delete Confirmation -->
<div id="deleteIssueModal" class="modern-modal">
    <div class="modal-card" style="max-width: 440px;">
        <div class="modal-head">
            <h3 style="color: #dc2626;">
                <i class="fa-solid fa-trash-can"></i>
                Delete Issue Slip
            </h3>
            <button type="button" class="modal-close-btn" onclick="closeModal('deleteIssueModal')">&times;</button>
        </div>
        <form method="POST" action="<?php echo base_url('institution/inventory_issue'); ?>">
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" id="deleteIssueId">
            <div class="modal-body">
                <p style="font-size: 14px; color: var(--text-heading); margin: 0 0 10px 0;">
                    Are you sure you want to permanently delete issue record <strong id="deleteSlipCode"></strong>?
                </p>
                <div id="deleteStockNotice" style="font-size: 12px; color: #b45309; background: #fffbeb; border: 1px solid #fde68a; border-radius: 6px; padding: 10px;">
                    <i class="fa-solid fa-triangle-exclamation"></i> <strong>Note:</strong> Since this item is currently in <em>Issued</em> status, deleting will automatically restore reserved items to available inventory.
                </div>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn-outline-neutral" onclick="closeModal('deleteIssueModal')">Cancel</button>
                <button type="submit" class="btn-modern-primary" style="background: linear-gradient(135deg, #ef4444, #dc2626);">
                    Confirm Delete
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Printable Gate Pass / Issue Slip -->
<div id="printSlipModal" class="modern-modal">
    <div class="modal-card" style="max-width: 680px;">
        <div class="modal-head no-print">
            <h3>
                <i class="fa-solid fa-receipt" style="color: var(--brand-primary);"></i>
                Item Dispatch & Requisition Gate Pass
            </h3>
            <div style="display: flex; gap: 8px;">
                <button type="button" class="btn-modern-primary" style="padding: 6px 14px; font-size: 12px;" onclick="window.print()">
                    <i class="fa-solid fa-print"></i> Print Slip
                </button>
                <button type="button" class="modal-close-btn" onclick="closeModal('printSlipModal')">&times;</button>
            </div>
        </div>
        <div class="modal-body" id="slipPrintContainer">
            <div class="issue-slip-paper">
                <div class="slip-header-brand">
                    <h2 class="slip-institution-title"><?php echo htmlspecialchars((string)($institution->name ?? '')); ?></h2>
                    <p style="margin: 2px 0 0; font-size: 12px; color: #475569;"><?php echo htmlspecialchars($institution->address ?: 'Inventory & Equipment Management'); ?></p>
                    <div class="slip-subtitle">OFFICIAL ITEM ISSUE VOUCHER & GATE PASS</div>
                </div>

                <div class="slip-meta-grid">
                    <div class="slip-meta-item">
                        <strong>Issue Slip No</strong>
                        <span id="slipCodePrint">ISS-0000</span>
                    </div>
                    <div class="slip-meta-item">
                        <strong>Issue Date</strong>
                        <span id="slipDatePrint">-</span>
                    </div>
                    <div class="slip-meta-item">
                        <strong>Recipient Person / Entity</strong>
                        <span id="slipRecipientPrint">-</span>
                    </div>
                    <div class="slip-meta-item">
                        <strong>Recipient Category</strong>
                        <span id="slipRolePrint">-</span>
                    </div>
                    <div class="slip-meta-item">
                        <strong>Expected Return Date</strong>
                        <span id="slipReturnDatePrint">Open / Non-scheduled</span>
                    </div>
                    <div class="slip-meta-item">
                        <strong>Current Status</strong>
                        <span id="slipStatusPrint">ISSUED</span>
                    </div>
                </div>

                <table class="slip-items-table">
                    <thead>
                        <tr>
                            <th style="width: 40px; text-align: center;">#</th>
                            <th>Item Description</th>
                            <th>Category</th>
                            <th style="text-align: center;">Dispatched Qty</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td style="text-align: center;">1</td>
                            <td>
                                <strong id="slipItemNamePrint">-</strong>
                                <div style="font-size: 11px; color: #64748b;" id="slipRemarksPrint"></div>
                            </td>
                            <td id="slipCategoryPrint">-</td>
                            <td style="text-align: center; font-weight: 800; font-size: 13px;" id="slipQtyPrint">-</td>
                        </tr>
                    </tbody>
                </table>

                <div class="slip-terms-box">
                    <strong>Acknowledgement Terms:</strong> The item(s) listed above have been checked and issued in functional condition. The recipient acknowledges receipt and agrees to return the item on or before the return schedule. Any loss or physical damages must be reported to the store in-charge promptly.
                </div>

                <div class="slip-signatures-row">
                    <div class="slip-sign-col">Received By (Signature)</div>
                    <div class="slip-sign-col">Store In-Charge</div>
                    <div class="slip-sign-col">Authorizing Officer</div>
                </div>
            </div>
        </div>
        <div class="modal-actions no-print">
            <button type="button" class="btn-outline-neutral" onclick="closeModal('printSlipModal')">Close</button>
            <button type="button" class="btn-modern-primary" onclick="window.print()">
                <i class="fa-solid fa-print"></i> Print Slip
            </button>
        </div>
    </div>
</div>

<script>
    let activeFilterTab = 'all';

    function openNewIssueModal() {
        document.getElementById('newIssueModal').style.display = 'flex';
    }

    function closeModal(id) {
        document.getElementById(id).style.display = 'none';
    }

    window.onclick = function(event) {
        if (event.target.classList.contains('modern-modal')) {
            event.target.style.display = 'none';
        }
    };

    function onProductSelectChanged() {
        const select = document.getElementById('issueProductSelect');
        const opt = select.options[select.selectedIndex];
        const notice = document.getElementById('stockNoticeBox');
        if (!opt || !opt.value) {
            notice.style.display = 'none';
            return;
        }

        const stock = parseInt(opt.getAttribute('data-stock') || '0', 10);
        const unit = opt.getAttribute('data-unit') || '';
        notice.style.display = 'block';

        if (stock <= 0) {
            notice.innerHTML = `<span style="color: #ef4444; font-weight: 700;"><i class="fa-solid fa-circle-xmark"></i> Out of stock! This product cannot be issued.</span>`;
            document.getElementById('submitIssueBtn').disabled = true;
        } else {
            notice.innerHTML = `<span style="color: #059669; font-weight: 600;"><i class="fa-solid fa-circle-check"></i> Available Stock: <strong>${stock} ${unit}</strong></span>`;
            document.getElementById('submitIssueBtn').disabled = false;
        }
        validateIssueQty();
    }

    function validateIssueQty() {
        const select = document.getElementById('issueProductSelect');
        const opt = select.options[select.selectedIndex];
        const qtyInput = document.getElementById('issueQuantityInput');
        const qty = parseInt(qtyInput.value || '0', 10);

        if (!opt || !opt.value) return true;
        const stock = parseInt(opt.getAttribute('data-stock') || '0', 10);

        if (qty > stock) {
            qtyInput.style.borderColor = '#ef4444';
            document.getElementById('submitIssueBtn').disabled = true;
            return false;
        } else {
            qtyInput.style.borderColor = '';
            document.getElementById('submitIssueBtn').disabled = false;
            return true;
        }
    }

    function validateIssueForm() {
        return validateIssueQty();
    }

    // Return Modal
    function openReturnModal(iss) {
        document.getElementById('returnIssueId').value = iss.id;
        document.getElementById('returnSlipCode').innerText = iss.issue_code;
        const uLabel = iss.unit_symbol || iss.unit_name || '';
        document.getElementById('returnProductDetails').innerText = `Item: ${iss.product_name || 'Product #' + iss.product_id} • Quantity: ${iss.quantity} ${uLabel}`;
        document.getElementById('returnRecipientDetails').innerText = `Recipient: ${iss.recipient_name} (${(iss.recipient_type || 'teacher').toUpperCase()})`;
        document.getElementById('returnItemModal').style.display = 'flex';
    }

    // Status Modal
    function openStatusModal(iss) {
        document.getElementById('statusIssueId').value = iss.id;
        document.getElementById('statusSlipCode').innerText = '#' + iss.issue_code;
        document.getElementById('statusSelect').value = iss.status || 'issued';
        document.getElementById('statusUpdateModal').style.display = 'flex';
    }

    // Delete Modal
    function confirmDeleteIssue(iss) {
        document.getElementById('deleteIssueId').value = iss.id;
        document.getElementById('deleteSlipCode').innerText = '#' + iss.issue_code;
        const notice = document.getElementById('deleteStockNotice');
        if (iss.status === 'issued') {
            notice.style.display = 'block';
        } else {
            notice.style.display = 'none';
        }
        document.getElementById('deleteIssueModal').style.display = 'flex';
    }

    // Print Slip / Gate Pass Modal
    function openPrintSlipModal(iss) {
        const uLabel = iss.unit_symbol || iss.unit_name || 'pcs';
        document.getElementById('slipCodePrint').innerText = iss.issue_code;
        document.getElementById('slipDatePrint').innerText = iss.issue_date;
        document.getElementById('slipRecipientPrint').innerText = iss.recipient_name;
        document.getElementById('slipRolePrint').innerText = (iss.recipient_type || 'teacher').toUpperCase();
        document.getElementById('slipReturnDatePrint').innerText = iss.return_date ? iss.return_date : 'Open / Non-scheduled';
        document.getElementById('slipStatusPrint').innerText = (iss.status || 'issued').toUpperCase();
        document.getElementById('slipItemNamePrint').innerText = iss.product_name || ('Product #' + iss.product_id);
        document.getElementById('slipRemarksPrint').innerText = iss.remarks ? `Note: ${iss.remarks}` : '';
        document.getElementById('slipCategoryPrint').innerText = iss.category_name || '-';
        document.getElementById('slipQtyPrint').innerText = `${iss.quantity} ${uLabel}`;
        document.getElementById('printSlipModal').style.display = 'flex';
    }

    // Filter Tabs
    function setFilterTab(tab, btn) {
        activeFilterTab = tab;
        document.querySelectorAll('.filter-tab-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        filterIssues();
    }

    // Live Instant Search & Filter by Status and Recipient Type
    function filterIssues() {
        const query = document.getElementById('issueSearchInput').value.toLowerCase().trim();
        const statusFilter = document.getElementById('statusFilterSelect').value.toLowerCase().trim();
        const recFilter = document.getElementById('recipientTypeFilterSelect').value.toLowerCase().trim();
        const rows = document.querySelectorAll('#issuesTable tbody tr:not(#noIssueRow)');

        let visible = 0;
        rows.forEach(row => {
            const rowStatus = row.getAttribute('data-status') || '';
            const rowRec = row.getAttribute('data-recipient') || '';
            const rowOverdue = row.getAttribute('data-overdue') || '0';
            const text = row.innerText.toLowerCase();

            const matchesQuery = !query || text.includes(query);
            const matchesStatus = !statusFilter || rowStatus === statusFilter;
            const matchesRec = !recFilter || rowRec === recFilter;

            let matchesTab = true;
            if (activeFilterTab === 'issued') {
                matchesTab = (rowStatus === 'issued');
            } else if (activeFilterTab === 'returned') {
                matchesTab = (rowStatus === 'returned');
            } else if (activeFilterTab === 'overdue') {
                matchesTab = (rowOverdue === '1');
            }

            const show = matchesQuery && matchesStatus && matchesRec && matchesTab;
            row.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        const countSpan = document.getElementById('visibleCount');
        if (countSpan) countSpan.innerText = visible;
    }

    document.getElementById('issueSearchInput').addEventListener('input', filterIssues);
    document.getElementById('statusFilterSelect').addEventListener('change', filterIssues);
    document.getElementById('recipientTypeFilterSelect').addEventListener('change', filterIssues);
</script>
</body>
</html>
