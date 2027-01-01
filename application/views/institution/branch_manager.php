<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Branch Manager', 'institution' => $institution)); ?>
    <style>
        :root {
            --brand-primary: #2563eb;
            --brand-primary-hover: #1d4ed8;
            --brand-dark: #0f172a;
            --border-soft: #e2e8f0;
            --card-bg: #ffffff;
            --text-muted: #64748b;
        }

        /* Top Page Header */
        .page-header-box {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 22px;
        }

        .page-header-title {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .page-header-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
            border: 1px solid #bfdbfe;
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            box-shadow: 0 2px 6px rgba(37, 99, 235, 0.08);
        }

        .page-header-text h2 {
            font-size: 20px;
            font-weight: 800;
            color: var(--brand-dark);
            margin: 0;
            line-height: 1.2;
        }

        .page-header-text p {
            font-size: 13px;
            color: var(--text-muted);
            margin: 3px 0 0 0;
        }

        /* Top Metric Cards Strip */
        .metrics-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 22px;
        }

        @media (max-width: 1024px) {
            .metrics-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 640px) {
            .metrics-grid { grid-template-columns: 1fr; }
        }

        .metric-card {
            background: #ffffff;
            border: 1px solid var(--border-soft);
            border-radius: 14px;
            padding: 16px 18px;
            display: flex;
            align-items: center;
            gap: 14px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .metric-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .metric-icon-box {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .metric-icon-blue   { background: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe; }
        .metric-icon-amber  { background: #fffbeb; color: #d97706; border: 1px solid #fde68a; }
        .metric-icon-emerald{ background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; }
        .metric-icon-purple { background: #faf5ff; color: #9333ea; border: 1px solid #e9d5ff; }

        .metric-content {
            flex-grow: 1;
        }

        .metric-val {
            font-size: 19px;
            font-weight: 800;
            color: var(--brand-dark);
            line-height: 1.2;
        }

        .metric-label {
            font-size: 12px;
            font-weight: 600;
            color: var(--text-muted);
            margin-top: 2px;
        }

        /* Quota & Plan Banner */
        .quota-banner {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            border-radius: 14px;
            padding: 20px 24px;
            color: #ffffff;
            margin-bottom: 22px;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.12);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 18px;
            position: relative;
            overflow: hidden;
        }

        .quota-banner::before {
            content: '';
            position: absolute;
            top: -60px;
            right: 40px;
            width: 180px;
            height: 180px;
            background: radial-gradient(circle, rgba(59, 130, 246, 0.22) 0%, rgba(59, 130, 246, 0) 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .quota-banner-left {
            display: flex;
            align-items: center;
            gap: 18px;
            flex-grow: 1;
        }

        .quota-pill-badge {
            background: rgba(56, 189, 248, 0.18);
            border: 1px solid rgba(56, 189, 248, 0.35);
            color: #38bdf8;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .quota-progress-track {
            height: 8px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 12px;
            overflow: hidden;
            width: 100%;
            max-width: 320px;
            margin-top: 8px;
        }

        .quota-progress-bar-inner {
            height: 100%;
            background: linear-gradient(90deg, #38bdf8, #3b82f6);
            border-radius: 12px;
            transition: width 0.4s ease;
        }

        /* Main Data Card Container */
        .content-panel {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid var(--border-soft);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
            overflow: hidden;
            margin-bottom: 30px;
        }

        .content-panel-header {
            padding: 16px 22px;
            background: #ffffff;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 14px;
        }

        .panel-header-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .panel-header-title {
            font-size: 16px;
            font-weight: 800;
            color: var(--brand-dark);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .badge-count {
            background: #f1f5f9;
            color: #475569;
            font-size: 12px;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
        }

        .panel-header-right {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .search-box {
            position: relative;
            min-width: 250px;
        }

        .search-box i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 13px;
        }

        .search-input {
            width: 100%;
            padding: 8px 14px 8px 34px;
            border: 1px solid var(--border-soft);
            border-radius: 9px;
            font-size: 13px;
            background: #f8fafc;
            outline: none;
            transition: all 0.2s ease;
            box-sizing: border-box;
        }

        .search-input:focus {
            background: #ffffff;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        /* Polished Table */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        .branch-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 13px;
        }

        .branch-table thead th {
            background: #f8fafc;
            color: #475569;
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 13px 18px;
            border-bottom: 1px solid var(--border-soft);
            white-space: nowrap;
        }

        .branch-table tbody td {
            padding: 14px 18px;
            border-bottom: 1px solid #f1f5f9;
            color: #1e293b;
            vertical-align: middle;
        }

        .branch-table tbody tr {
            transition: background 0.15s ease;
        }

        .branch-table tbody tr:hover {
            background-color: #f8fafc;
        }

        /* Row Active Highlighting */
        .branch-table tbody tr.row-active-session {
            background-color: #fafffd;
        }

        /* Branch Identity Cell */
        .branch-identity {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .branch-avatar {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 800;
            flex-shrink: 0;
            text-transform: uppercase;
        }

        .avatar-main {
            background: linear-gradient(135deg, #eff6ff, #dbeafe);
            color: #2563eb;
            border: 1px solid #bfdbfe;
        }

        .avatar-sub {
            background: linear-gradient(135deg, #f0fdf4, #dcfce7);
            color: #16a34a;
            border: 1px solid #bbf7d0;
        }

        .branch-title-group {
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .branch-name {
            font-size: 14px;
            font-weight: 700;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .branch-tags-row {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
        }

        .badge-type-main {
            background: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
            font-size: 10.5px;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .badge-type-sub {
            background: #f1f5f9;
            color: #475569;
            border: 1px solid #e2e8f0;
            font-size: 10.5px;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .badge-active-session {
            background: #dcfce7;
            color: #15803d;
            border: 1px solid #bbf7d0;
            font-size: 10.5px;
            font-weight: 800;
            padding: 2px 7px;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .pulse-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background-color: #16a34a;
            display: inline-block;
            box-shadow: 0 0 0 2px rgba(22, 163, 74, 0.2);
        }

        /* Admin Username Pill */
        .admin-user-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 4px 9px;
            border-radius: 8px;
            font-family: monospace;
            font-size: 12.5px;
            font-weight: 700;
            color: #334155;
        }

        /* Contact Details */
        .contact-stack {
            display: flex;
            flex-direction: column;
            gap: 3px;
            font-size: 12.5px;
        }

        .contact-item {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #475569;
        }

        .contact-item i {
            color: #94a3b8;
            font-size: 11px;
            width: 14px;
            text-align: center;
        }

        /* Location Column */
        .location-stack {
            display: flex;
            flex-direction: column;
            gap: 2px;
            max-width: 180px;
        }

        .location-city {
            font-weight: 700;
            color: #1e293b;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 12.5px;
        }

        .location-address {
            font-size: 11.5px;
            color: #64748b;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Capacity & Metrics */
        .metrics-duo {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            padding: 4px 8px;
        }

        .mini-stat {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 12px;
            font-weight: 700;
        }

        .mini-stat.std { color: #2563eb; }
        .mini-stat.emp { color: #475569; }

        .stat-divider {
            width: 1px;
            height: 12px;
            background: #cbd5e1;
        }

        /* Status Badge */
        .status-chip {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 9px;
            border-radius: 20px;
            font-size: 11.5px;
            font-weight: 700;
        }

        .status-chip.active {
            background: #dcfce7;
            color: #15803d;
        }

        .status-chip.inactive {
            background: #fee2e2;
            color: #b91c1c;
        }

        /* Action Buttons */
        .action-group {
            display: inline-flex;
            align-items: center;
            justify-content: flex-end;
            gap: 6px;
            white-space: nowrap;
        }

        .btn-act {
            height: 32px;
            padding: 0 10px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            border: 1px solid transparent;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            text-decoration: none;
            transition: all 0.15s ease;
            box-sizing: border-box;
        }

        .btn-act-switch {
            background: #eff6ff;
            color: #2563eb;
            border-color: #bfdbfe;
        }
        .btn-act-switch:hover {
            background: #2563eb;
            color: #ffffff;
            border-color: #2563eb;
        }

        .btn-act-current {
            background: #f0fdf4;
            color: #16a34a;
            border-color: #bbf7d0;
            cursor: default;
        }

        .btn-act-edit {
            background: #ffffff;
            color: #334155;
            border-color: #cbd5e1;
        }
        .btn-act-edit:hover {
            background: #f1f5f9;
            color: #0f172a;
            border-color: #94a3b8;
        }

        .btn-act-delete {
            background: #ffffff;
            color: #ef4444;
            border-color: #fecaca;
            padding: 0 8px;
        }
        .btn-act-delete:hover {
            background: #ef4444;
            color: #ffffff;
            border-color: #ef4444;
        }

        /* Buttons & Actions Top */
        .btn-primary-add {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #ffffff;
            border: none;
            padding: 9px 18px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(37, 99, 235, 0.2);
            transition: all 0.2s ease;
        }
        .btn-primary-add:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
            color: #ffffff;
        }

        .btn-upgrade-plan {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #ffffff;
            border: none;
            padding: 9px 18px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            cursor: pointer;
            text-decoration: none;
            box-shadow: 0 2px 8px rgba(245, 158, 11, 0.25);
            transition: all 0.2s ease;
        }
        .btn-upgrade-plan:hover {
            transform: translateY(-1px);
            color: #ffffff;
        }

        /* Modal Clean Styles */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(15, 23, 42, 0.65);
            backdrop-filter: blur(4px);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            padding: 16px;
        }

        .modal-overlay.show { display: flex; }

        .modal-card-box {
            background: #ffffff;
            border-radius: 16px;
            max-width: 580px;
            width: 100%;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            animation: modalIn 0.2s ease;
        }

        @keyframes modalIn {
            from { opacity: 0; transform: scale(0.97); }
            to { opacity: 1; transform: scale(1); }
        }

        .modal-head {
            padding: 18px 22px;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .modal-head h4 {
            font-size: 16px;
            font-weight: 800;
            color: #0f172a;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .modal-content-body {
            padding: 22px;
        }

        .modal-foot {
            padding: 14px 22px;
            border-top: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            background: #f8fafc;
            border-bottom-left-radius: 16px;
            border-bottom-right-radius: 16px;
        }

        .form-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
            margin-bottom: 14px;
        }

        .form-grid-3 {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 14px;
            margin-bottom: 14px;
        }

        @media (max-width: 680px) {
            .form-grid-3 { grid-template-columns: 1fr; }
        }

        @media (max-width: 580px) {
            .form-grid-2 { grid-template-columns: 1fr; }
        }

        .field-group {
            margin-bottom: 14px;
        }

        .field-label {
            display: block;
            font-size: 12.5px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 5px;
        }

        .field-input, .field-select, .field-textarea {
            width: 100%;
            padding: 9px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 13px;
            outline: none;
            transition: border-color 0.2s ease;
            box-sizing: border-box;
            background: #ffffff;
            font-family: inherit;
        }

        .field-input:focus, .field-select:focus, .field-textarea:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .btn-cancel-modal {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            color: #475569;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
        }
        .btn-cancel-modal:hover { background: #f1f5f9; }

        /* Notification Alerts */
        .toast-alert-success {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #15803d;
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 600;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .toast-alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 600;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
    </style>
</head>
<body>

    <!-- Institution Sidebar Navigation -->
    <?php $this->load->view('institution/includes/sidebar', array('institution' => $institution)); ?>

    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <!-- Institution Header Bar -->
        <?php $this->load->view('institution/includes/header', array('institution' => $institution)); ?>

        <!-- Main Content -->
        <main class="content-container">

            <?php
                // Pre-calculate overview metrics
                $inst_ids = array();
                foreach ($branches as $b) {
                    $inst_ids[] = intval($b->id);
                }
                if (empty($inst_ids)) $inst_ids = array(intval($main_inst->id));

                $total_students_network = $this->db->where_in('institution_id', $inst_ids)->count_all_results('admissions');
                $total_staff_network    = $this->db->where_in('institution_id', $inst_ids)->count_all_results('employees');
                $sub_branches_count     = max(0, count($branches) - 1);
            ?>

            <!-- Page Title Bar -->
            <div class="page-header-box">
                <div class="page-header-title">
                    <div class="page-header-icon">
                        <i class="fa-solid fa-code-branch"></i>
                    </div>
                    <div class="page-header-text">
                        <h2>Branch & Campus Manager</h2>
                        <p><?php echo htmlspecialchars((string)($main_inst->school_name ?? '')); ?> • Network Configuration & Multi-Branch Control</p>
                    </div>
                </div>
                <div>
                    <?php if ($can_add_branch): ?>
                        <button type="button" class="btn-primary-add" onclick="openAddBranchModal()">
                            <i class="fa-solid fa-plus"></i> Add New Branch
                        </button>
                    <?php else: ?>
                        <a href="<?php echo site_url('institution/subscription'); ?>" class="btn-upgrade-plan">
                            <i class="fa-solid fa-crown"></i> Upgrade Plan to Add Branch
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Flash Notifications -->
            <?php if ($this->session->flashdata('success')): ?>
                <div class="toast-alert-success">
                    <i class="fa-solid fa-circle-check" style="font-size: 17px;"></i>
                    <span><?php echo html_escape((string)$this->session->flashdata('success')); ?></span>
                </div>
            <?php endif; ?>

            <?php if ($this->session->flashdata('error')): ?>
                <div class="toast-alert-error">
                    <i class="fa-solid fa-triangle-exclamation" style="font-size: 17px;"></i>
                    <span><?php echo html_escape((string)$this->session->flashdata('error')); ?></span>
                </div>
            <?php endif; ?>

            <!-- 4 Quick Metric Summary Cards -->
            <div class="metrics-grid">
                <div class="metric-card">
                    <div class="metric-icon-box metric-icon-blue">
                        <i class="fa-solid fa-network-wired"></i>
                    </div>
                    <div class="metric-content">
                        <div class="metric-val"><?php echo $current_branch_count; ?> <span style="font-size: 13px; font-weight: 600; color: #94a3b8;">/ <?php echo $branch_limit; ?></span></div>
                        <div class="metric-label">Branches Allocated</div>
                    </div>
                </div>

                <div class="metric-card">
                    <div class="metric-icon-box metric-icon-amber">
                        <i class="fa-solid fa-crown"></i>
                    </div>
                    <div class="metric-content">
                        <div class="metric-val">1 Campus</div>
                        <div class="metric-label">Root Main Campus</div>
                    </div>
                </div>

                <div class="metric-card">
                    <div class="metric-icon-box metric-icon-emerald">
                        <i class="fa-solid fa-building"></i>
                    </div>
                    <div class="metric-content">
                        <div class="metric-val"><?php echo $sub_branches_count; ?> Campuses</div>
                        <div class="metric-label">Sub-Branches Active</div>
                    </div>
                </div>

                <div class="metric-card">
                    <div class="metric-icon-box metric-icon-purple">
                        <i class="fa-solid fa-user-graduate"></i>
                    </div>
                    <div class="metric-content">
                        <div class="metric-val"><?php echo $total_students_network; ?> Students</div>
                        <div class="metric-label">Network Total Students</div>
                    </div>
                </div>
            </div>

            <!-- Subscription Quota Banner -->
            <div class="quota-banner">
                <div class="quota-banner-left">
                    <div>
                        <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
                            <span class="quota-pill-badge">
                                <i class="fa-solid fa-shield-halved"></i> Plan: <?php echo htmlspecialchars($plan ? $plan->name : 'No Plan'); ?>
                            </span>
                            <span style="font-size: 12.5px; color: #cbd5e1;">
                                Capacity: <strong><?php echo $current_branch_count; ?> of <?php echo $branch_limit; ?> Branches Used</strong>
                            </span>
                        </div>
                        <p style="font-size: 12.5px; color: #94a3b8; margin: 0;">
                            <?php if ($branch_limit <= 1): ?>
                                Your current subscription includes 1 branch (Main Campus). Please upgrade your subscription plan to add more branches.
                            <?php else: ?>
                                You have <strong><?php echo max(0, $branch_limit - $current_branch_count); ?></strong> additional branch slot(s) available in this plan.
                            <?php endif; ?>
                        </p>
                        <?php 
                            $percent = ($branch_limit > 0) ? min(100, round(($current_branch_count / $branch_limit) * 100)) : 100;
                        ?>
                        <div class="quota-progress-track">
                            <div class="quota-progress-bar-inner" style="width: <?php echo $percent; ?>%;"></div>
                        </div>
                    </div>
                </div>

                <div>
                    <a href="<?php echo site_url('institution/subscription'); ?>" style="color: #ffffff; background: rgba(255, 255, 255, 0.12); border: 1px solid rgba(255, 255, 255, 0.2); padding: 8px 14px; border-radius: 8px; font-size: 12.5px; font-weight: 700; display: inline-flex; align-items: center; gap: 6px; text-decoration: none; transition: 0.2s ease;">
                        <i class="fa-solid fa-box-archive" style="color: #38bdf8;"></i> Plan Details
                    </a>
                </div>
            </div>

            <!-- Main Branch Listing Panel -->
            <div class="content-panel">
                <div class="content-panel-header">
                    <div class="panel-header-left">
                        <h3 class="panel-header-title">
                            <i class="fa-solid fa-building-columns" style="color: #2563eb; font-size: 15px;"></i>
                            All Registered Campuses
                        </h3>
                        <span class="badge-count"><?php echo count($branches); ?> Branches</span>
                    </div>

                    <div class="panel-header-right">
                        <div class="search-box">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="text" id="branchSearchInput" class="search-input" placeholder="Search branch, username, city..." onkeyup="filterBranches()">
                        </div>
                        <?php if ($can_add_branch): ?>
                            <button type="button" class="btn-primary-add" style="padding: 7px 14px; font-size: 12.5px;" onclick="openAddBranchModal()">
                                <i class="fa-solid fa-plus"></i> Add Branch
                            </button>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="branch-table">
                        <thead>
                            <tr>
                                <th style="width: 40px; text-align: center;">#</th>
                                <th>Branch / Campus</th>
                                <th>Admin Username</th>
                                <th>Contact Information</th>
                                <th>Campus Location</th>
                                <th style="text-align: center;">Students & Staff</th>
                                <th style="text-align: center;">Status</th>
                                <th style="text-align: right; width: 180px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="branchTableBody">
                            <?php if (empty($branches)): ?>
                                <tr>
                                    <td colspan="8" style="text-align: center; padding: 40px; color: #94a3b8;">
                                        <i class="fa-solid fa-code-branch" style="font-size: 32px; margin-bottom: 10px; display: block;"></i>
                                        No branches registered in this network.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php $idx = 1; foreach ($branches as $b): ?>
                                    <?php 
                                        $is_main = ($b->id == $main_inst->id || empty($b->parent_id) || $b->parent_id == 0);
                                        $is_active_session = ($b->id == $current_inst_id);
                                        
                                        // Students & Staff count for this specific branch
                                        $b_students = $this->db->where('institution_id', $b->id)->count_all_results('admissions');
                                        $b_staff    = $this->db->where('institution_id', $b->id)->count_all_results('employees');

                                        // Short acronym / initials for avatar
                                        $name_clean = !empty($b->branch_name) ? $b->branch_name : 'Main Campus';
                                        $initials = $is_main ? 'MC' : mb_substr($name_clean, 0, 2, 'UTF-8');
                                    ?>
                                    <tr class="<?php echo $is_active_session ? 'row-active-session' : ''; ?>">
                                        <td style="text-align: center; color: #94a3b8; font-weight: 700;"><?php echo $idx++; ?></td>
                                        
                                        <!-- Branch Name & Tag -->
                                        <td>
                                            <div class="branch-identity">
                                                <div class="branch-avatar <?php echo $is_main ? 'avatar-main' : 'avatar-sub'; ?>">
                                                    <?php echo htmlspecialchars($initials); ?>
                                                </div>
                                                <div class="branch-title-group">
                                                    <div class="branch-name">
                                                        <?php echo htmlspecialchars($name_clean); ?>
                                                    </div>
                                                    <div class="branch-tags-row">
                                                        <?php if ($is_main): ?>
                                                            <span class="badge-type-main">
                                                                <i class="fa-solid fa-crown" style="font-size: 9px;"></i> Main Campus
                                                            </span>
                                                        <?php else: ?>
                                                            <span class="badge-type-sub">
                                                                <i class="fa-solid fa-code-branch" style="font-size: 9px;"></i> Sub-Branch
                                                            </span>
                                                        <?php endif; ?>

                                                        <?php if ($is_active_session): ?>
                                                            <span class="badge-active-session" title="You are currently logged into this branch">
                                                                <span class="pulse-dot"></span> Current Session
                                                            </span>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Admin Username -->
                                        <td>
                                            <div class="admin-user-pill">
                                                <i class="fa-solid fa-user-shield" style="color: #6366f1; font-size: 11px;"></i>
                                                <?php echo htmlspecialchars($b->admin_username ?? 'N/A'); ?>
                                            </div>
                                        </td>

                                        <!-- Contact Info -->
                                        <td>
                                            <div class="contact-stack">
                                                <div class="contact-item" title="Email Address">
                                                    <i class="fa-regular fa-envelope"></i>
                                                    <span><?php echo htmlspecialchars($b->email ?: 'N/A'); ?></span>
                                                </div>
                                                <div class="contact-item" title="Phone Number">
                                                    <i class="fa-solid fa-phone"></i>
                                                    <span><?php echo htmlspecialchars($b->phone ?: 'N/A'); ?></span>
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Location -->
                                        <td>
                                            <div class="location-stack">
                                                <div class="location-city">
                                                    <i class="fa-solid fa-location-dot" style="color: #ef4444; font-size: 11px;"></i>
                                                    <span><?php echo htmlspecialchars($b->city ?: ($b->state ?: 'N/A')); ?></span>
                                                </div>
                                                <?php if (!empty($b->address)): ?>
                                                    <div class="location-address" title="<?php echo htmlspecialchars((string)($b->address ?? '')); ?>">
                                                        <?php echo htmlspecialchars((string)($b->address ?? '')); ?>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </td>

                                        <!-- Capacity & Staff Metrics -->
                                        <td style="text-align: center;">
                                            <div class="metrics-duo">
                                                <div class="mini-stat std" title="<?php echo $b_students; ?> Students enrolled in this branch">
                                                    <i class="fa-solid fa-user-graduate"></i>
                                                    <span><?php echo $b_students; ?></span>
                                                </div>
                                                <div class="stat-divider"></div>
                                                <div class="mini-stat emp" title="<?php echo $b_staff; ?> Employees & Teachers assigned">
                                                    <i class="fa-solid fa-users"></i>
                                                    <span><?php echo $b_staff; ?></span>
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Status Chip -->
                                        <td style="text-align: center;">
                                            <?php if (($b->status ?? 'active') === 'active'): ?>
                                                <span class="status-chip active">
                                                    <i class="fa-solid fa-circle" style="font-size: 6px;"></i> Active
                                                </span>
                                            <?php else: ?>
                                                <span class="status-chip inactive">
                                                    <i class="fa-solid fa-circle" style="font-size: 6px;"></i> Inactive
                                                </span>
                                            <?php endif; ?>
                                        </td>

                                        <!-- Actions -->
                                        <td style="text-align: right;">
                                            <div class="action-group">
                                                <?php if ($is_active_session): ?>
                                                    <span class="btn-act btn-act-current" title="Currently viewing this branch">
                                                        <i class="fa-solid fa-check"></i> Active
                                                    </span>
                                                <?php else: ?>
                                                    <a href="<?php echo site_url('institution/switch_branch/' . $b->id); ?>" class="btn-act btn-act-switch" title="Switch active workspace to this branch">
                                                        <i class="fa-solid fa-arrow-right-arrow-left"></i> Switch
                                                    </a>
                                                <?php endif; ?>

                                                <button type="button" class="btn-act btn-act-edit" onclick='openEditBranchModal(<?php echo json_encode($b, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP); ?>, <?php echo $is_main ? "true" : "false"; ?>)' title="Edit Branch Information">
                                                    <i class="fa-solid fa-pen-to-square"></i> Edit
                                                </button>

                                                <?php if (!$is_main): ?>
                                                    <?php
                                                        $b_cnt = isset($branch_data_counts[intval($b->id)]) ? $branch_data_counts[intval($b->id)] : array('total' => 0, 'students' => 0, 'staff' => 0, 'classes' => 0, 'transactions' => 0, 'invoices' => 0);
                                                        $b_has_data = intval($b_cnt['total']) > 0;
                                                    ?>
                                                    <?php if ($b_has_data): ?>
                                                        <button type="button" class="btn-act btn-act-delete" disabled style="opacity:0.45; cursor:not-allowed;" title="Cannot delete: <?php echo intval($b_cnt['students']); ?> students, <?php echo intval($b_cnt['staff']); ?> staff, <?php echo intval($b_cnt['classes']); ?> classes, <?php echo intval($b_cnt['invoices']); ?> invoices, <?php echo intval($b_cnt['transactions']); ?> transactions">
                                                            <i class="fa-solid fa-lock"></i>
                                                        </button>
                                                    <?php else: ?>
                                                        <button type="button" class="btn-act btn-act-delete" onclick='confirmDeleteBranch(<?php echo intval($b->id); ?>, <?php echo htmlspecialchars(json_encode((string)($b->branch_name ?? "")), ENT_QUOTES, "UTF-8"); ?>)' title="Delete this empty branch">
                                                            <i class="fa-solid fa-trash-can"></i>
                                                        </button>
                                                    <?php endif; ?>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>

    <!-- Modal: Add New Branch -->
    <div class="modal-overlay" id="addBranchModal">
        <div class="modal-card-box">
            <div class="modal-head">
                <h4><i class="fa-solid fa-code-branch" style="color: #2563eb;"></i> Add New Campus / Branch</h4>
                <button type="button" onclick="closeAddBranchModal()" style="background: none; border: none; font-size: 20px; color: #94a3b8; cursor: pointer;">&times;</button>
            </div>
            <form method="POST" action="<?php echo site_url('institution/branch_manager'); ?>">
                <input type="hidden" name="action" value="add">
                <div class="modal-content-body">
                    <div class="field-group">
                        <label class="field-label">Branch / Campus Name <span style="color: #dc2626;">*</span></label>
                        <input type="text" name="branch_name" class="field-input" placeholder="e.g. Uttara Campus / Mirpur Branch" required>
                    </div>

                    <div class="form-grid-2">
                        <div class="field-group">
                            <label class="field-label">Admin Username <span style="color: #dc2626;">*</span></label>
                            <input type="text" name="admin_username" class="field-input" placeholder="e.g. uttara_admin" required autocomplete="off">
                        </div>
                        <div class="field-group">
                            <label class="field-label">Admin Password <span style="color: #dc2626;">*</span></label>
                            <input type="password" name="admin_password" class="field-input" placeholder="••••••••" required autocomplete="new-password">
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="field-group">
                            <label class="field-label">Contact Email</label>
                            <input type="email" name="email" class="field-input" placeholder="branch@example.com">
                        </div>
                        <div class="field-group">
                            <label class="field-label">Contact Phone</label>
                            <input type="text" name="phone" class="field-input" placeholder="01XXXXXXXXX">
                        </div>
                    </div>

                    <div class="form-grid-3">
                        <div class="field-group">
                            <label class="field-label">Country</label>
                            <select id="add_country_id" name="country_id" class="field-select" onchange="onAddBranchCountryChange(this.value)">
                                <option value="">-- Select Country --</option>
                                <?php if (!empty($location_data['countries'])): ?>
                                    <?php foreach ($location_data['countries'] as $c): ?>
                                        <option value="<?php echo $c->id; ?>" <?php echo ((int)$c->id === (int)($location_data['default_country_id'] ?? 0)) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars((string)($c->name ?? '')); ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                            <input type="hidden" name="country" id="add_country_name" value="<?php echo htmlspecialchars($location_data['default_country_name'] ?? 'Bangladesh'); ?>">
                        </div>
                        <div class="field-group">
                            <label class="field-label">State / Division</label>
                            <select id="add_state_id" name="state_id" class="field-select" onchange="onAddBranchStateChange(this.value)">
                                <option value="">-- Select State / Division --</option>
                                <?php if (!empty($location_data['default_states'])): ?>
                                    <?php foreach ($location_data['default_states'] as $s): ?>
                                        <option value="<?php echo $s->id; ?>" <?php echo ((int)$s->id === (int)($location_data['default_state_id'] ?? 0)) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars((string)($s->name ?? '')); ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                            <input type="hidden" name="state" id="add_state_name" value="<?php echo htmlspecialchars($location_data['default_state_name'] ?? ''); ?>">
                        </div>
                        <div class="field-group">
                            <label class="field-label">City / District</label>
                            <select id="add_city_id" name="city_id" class="field-select" onchange="onAddBranchCityChange(this.value)">
                                <option value="">-- Select City / District --</option>
                                <?php if (!empty($location_data['default_cities'])): ?>
                                    <?php foreach ($location_data['default_cities'] as $ci): ?>
                                        <option value="<?php echo $ci->id; ?>" <?php echo ((int)$ci->id === (int)($location_data['default_city_id'] ?? 0)) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars((string)($ci->name ?? '')); ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                            <input type="hidden" name="city" id="add_city_name" value="<?php echo htmlspecialchars($location_data['default_city_name'] ?? ''); ?>">
                        </div>
                    </div>

                    <div class="field-group" style="margin-bottom: 0;">
                        <label class="field-label">Campus Address</label>
                        <textarea name="address" class="field-textarea" rows="2" placeholder="House #, Road #, Sector/Area"></textarea>
                    </div>
                </div>
                <div class="modal-foot">
                    <button type="button" class="btn-cancel-modal" onclick="closeAddBranchModal()">Cancel</button>
                    <button type="submit" class="btn-primary-add">
                        <i class="fa-solid fa-check"></i> Create Branch
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal: Edit Branch -->
    <div class="modal-overlay" id="editBranchModal">
        <div class="modal-card-box">
            <div class="modal-head">
                <h4><i class="fa-solid fa-pen-to-square" style="color: #2563eb;"></i> Edit Campus / Branch Details</h4>
                <button type="button" onclick="closeEditBranchModal()" style="background: none; border: none; font-size: 20px; color: #94a3b8; cursor: pointer;">&times;</button>
            </div>
            <form method="POST" action="<?php echo site_url('institution/branch_manager'); ?>">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" id="edit_branch_id">
                <div class="modal-content-body">
                    <div class="field-group">
                        <label class="field-label">Branch / Campus Name <span style="color: #dc2626;">*</span></label>
                        <input type="text" name="branch_name" id="edit_branch_name" class="field-input" required>
                    </div>

                    <div class="form-grid-2">
                        <div class="field-group">
                            <label class="field-label">Admin Username</label>
                            <input type="text" name="admin_username" id="edit_admin_username" class="field-input" autocomplete="off">
                        </div>
                        <div class="field-group">
                            <label class="field-label">New Password <small style="color: #94a3b8; font-weight: normal;">(Leave empty to keep)</small></label>
                            <input type="password" name="admin_password" id="edit_admin_password" class="field-input" placeholder="Leave empty to keep unchanged" autocomplete="new-password">
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="field-group">
                            <label class="field-label">Contact Email</label>
                            <input type="email" name="email" id="edit_email" class="field-input">
                        </div>
                        <div class="field-group">
                            <label class="field-label">Contact Phone</label>
                            <input type="text" name="phone" id="edit_phone" class="field-input">
                        </div>
                    </div>

                    <div class="form-grid-3">
                        <div class="field-group">
                            <label class="field-label">Country</label>
                            <select id="edit_branch_country_id" name="country_id" class="field-select" onchange="onEditBranchCountryChange(this.value)">
                                <option value="">-- Select Country --</option>
                                <?php if (!empty($location_data['countries'])): ?>
                                    <?php foreach ($location_data['countries'] as $c): ?>
                                        <option value="<?php echo $c->id; ?>">
                                            <?php echo htmlspecialchars((string)($c->name ?? '')); ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                            <input type="hidden" name="country" id="edit_branch_country_name">
                        </div>
                        <div class="field-group">
                            <label class="field-label">State / Division</label>
                            <select id="edit_branch_state_id" name="state_id" class="field-select" onchange="onEditBranchStateChange(this.value)">
                                <option value="">-- Select State / Division --</option>
                            </select>
                            <input type="hidden" name="state" id="edit_branch_state_name">
                        </div>
                        <div class="field-group">
                            <label class="field-label">City / District</label>
                            <select id="edit_branch_city_id" name="city_id" class="field-select" onchange="onEditBranchCityChange(this.value)">
                                <option value="">-- Select City / District --</option>
                            </select>
                            <input type="hidden" name="city" id="edit_branch_city_name">
                        </div>
                    </div>

                    <div class="field-group">
                        <label class="field-label">Campus Address</label>
                        <textarea name="address" id="edit_address" class="field-textarea" rows="2"></textarea>
                    </div>

                    <div class="field-group" id="edit_status_group" style="margin-bottom: 0;">
                        <label class="field-label">Branch Status</label>
                        <select name="status" id="edit_status" class="field-select">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-foot">
                    <button type="button" class="btn-cancel-modal" onclick="closeEditBranchModal()">Cancel</button>
                    <button type="submit" class="btn-primary-add">
                        <i class="fa-solid fa-floppy-disk"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Hidden Form for Branch Deletion -->
    <form id="deleteBranchForm" method="POST" action="<?php echo site_url('institution/branch_manager'); ?>" style="display: none;">
        <input type="hidden" name="action" value="delete">
        <input type="hidden" name="id" id="delete_branch_id">
    </form>

    <script>
        function filterBranches() {
            const query = document.getElementById('branchSearchInput').value.toLowerCase().trim();
            const rows = document.querySelectorAll('#branchTableBody tr');
            rows.forEach(row => {
                const text = row.innerText.toLowerCase();
                row.style.display = text.includes(query) ? '' : 'none';
            });
        }

        function openAddBranchModal() {
            document.getElementById('addBranchModal').classList.add('show');
        }

        function closeAddBranchModal() {
            document.getElementById('addBranchModal').classList.remove('show');
        }

        // --- Cascading Location Dropdowns (Add Branch Modal) ---
        function onAddBranchCountryChange(countryId) {
            const countrySelect = document.getElementById('add_country_id');
            const stateSelect   = document.getElementById('add_state_id');
            const citySelect    = document.getElementById('add_city_id');
            const countryName   = document.getElementById('add_country_name');
            const stateName     = document.getElementById('add_state_name');
            const cityName      = document.getElementById('add_city_name');

            if (countrySelect.selectedIndex > 0) {
                countryName.value = countrySelect.options[countrySelect.selectedIndex].text.trim();
            } else {
                countryName.value = '';
            }

            stateSelect.innerHTML = '<option value="">Loading states...</option>';
            citySelect.innerHTML  = '<option value="">-- First Select State / Division --</option>';
            stateName.value = '';
            cityName.value = '';

            if (!countryId) {
                stateSelect.innerHTML = '<option value="">-- Select State / Division --</option>';
                return;
            }

            fetch('<?php echo site_url("institution/get_states_by_country/"); ?>' + countryId)
                .then(r => r.json())
                .then(data => {
                    stateSelect.innerHTML = '<option value="">-- Select State / Division --</option>';
                    if (data && data.length > 0) {
                        data.forEach(s => {
                            const opt = document.createElement('option');
                            opt.value = s.id;
                            opt.textContent = s.name;
                            stateSelect.appendChild(opt);
                        });
                    } else {
                        stateSelect.innerHTML = '<option value="">No states found</option>';
                    }
                })
                .catch(err => {
                    console.error('Error fetching states:', err);
                    stateSelect.innerHTML = '<option value="">-- Select State / Division --</option>';
                });
        }

        function onAddBranchStateChange(stateId) {
            const stateSelect = document.getElementById('add_state_id');
            const citySelect  = document.getElementById('add_city_id');
            const stateName   = document.getElementById('add_state_name');
            const cityName    = document.getElementById('add_city_name');

            if (stateSelect.selectedIndex > 0) {
                stateName.value = stateSelect.options[stateSelect.selectedIndex].text.trim();
            } else {
                stateName.value = '';
            }

            citySelect.innerHTML = '<option value="">Loading cities...</option>';
            cityName.value = '';

            if (!stateId) {
                citySelect.innerHTML = '<option value="">-- First Select State / Division --</option>';
                return;
            }

            fetch('<?php echo site_url("institution/get_cities_by_state/"); ?>' + stateId)
                .then(r => r.json())
                .then(data => {
                    citySelect.innerHTML = '<option value="">-- Select City / District --</option>';
                    if (data && data.length > 0) {
                        data.forEach(c => {
                            const opt = document.createElement('option');
                            opt.value = c.id;
                            opt.textContent = c.name;
                            citySelect.appendChild(opt);
                        });
                    } else {
                        citySelect.innerHTML = '<option value="">No cities found</option>';
                    }
                })
                .catch(err => {
                    console.error('Error fetching cities:', err);
                    citySelect.innerHTML = '<option value="">-- Select City / District --</option>';
                });
        }

        function onAddBranchCityChange(cityId) {
            const citySelect = document.getElementById('add_city_id');
            const cityName   = document.getElementById('add_city_name');
            if (citySelect.selectedIndex > 0) {
                cityName.value = citySelect.options[citySelect.selectedIndex].text.trim();
            } else {
                cityName.value = '';
            }
        }

        // --- Cascading Location Dropdowns (Edit Branch Modal) ---
        function onEditBranchCountryChange(countryId, callback) {
            const countrySelect = document.getElementById('edit_branch_country_id');
            const stateSelect   = document.getElementById('edit_branch_state_id');
            const citySelect    = document.getElementById('edit_branch_city_id');
            const countryName   = document.getElementById('edit_branch_country_name');
            const stateName     = document.getElementById('edit_branch_state_name');
            const cityName      = document.getElementById('edit_branch_city_name');

            if (countrySelect.selectedIndex > 0) {
                countryName.value = countrySelect.options[countrySelect.selectedIndex].text.trim();
            } else {
                countryName.value = '';
            }

            stateSelect.innerHTML = '<option value="">Loading states...</option>';
            citySelect.innerHTML  = '<option value="">-- First Select State / Division --</option>';
            stateName.value = '';
            cityName.value = '';

            if (!countryId) {
                stateSelect.innerHTML = '<option value="">-- Select State / Division --</option>';
                if (typeof callback === 'function') callback();
                return;
            }

            fetch('<?php echo site_url("institution/get_states_by_country/"); ?>' + countryId)
                .then(r => r.json())
                .then(data => {
                    stateSelect.innerHTML = '<option value="">-- Select State / Division --</option>';
                    if (data && data.length > 0) {
                        data.forEach(s => {
                            const opt = document.createElement('option');
                            opt.value = s.id;
                            opt.textContent = s.name;
                            stateSelect.appendChild(opt);
                        });
                    } else {
                        stateSelect.innerHTML = '<option value="">No states found</option>';
                    }
                    if (typeof callback === 'function') callback();
                })
                .catch(err => {
                    console.error('Error fetching states:', err);
                    stateSelect.innerHTML = '<option value="">-- Select State / Division --</option>';
                    if (typeof callback === 'function') callback();
                });
        }

        function onEditBranchStateChange(stateId, callback) {
            const stateSelect = document.getElementById('edit_branch_state_id');
            const citySelect  = document.getElementById('edit_branch_city_id');
            const stateName   = document.getElementById('edit_branch_state_name');
            const cityName    = document.getElementById('edit_branch_city_name');

            if (stateSelect.selectedIndex > 0) {
                stateName.value = stateSelect.options[stateSelect.selectedIndex].text.trim();
            } else {
                stateName.value = '';
            }

            citySelect.innerHTML = '<option value="">Loading cities...</option>';
            cityName.value = '';

            if (!stateId) {
                citySelect.innerHTML = '<option value="">-- First Select State / Division --</option>';
                if (typeof callback === 'function') callback();
                return;
            }

            fetch('<?php echo site_url("institution/get_cities_by_state/"); ?>' + stateId)
                .then(r => r.json())
                .then(data => {
                    citySelect.innerHTML = '<option value="">-- Select City / District --</option>';
                    if (data && data.length > 0) {
                        data.forEach(c => {
                            const opt = document.createElement('option');
                            opt.value = c.id;
                            opt.textContent = c.name;
                            citySelect.appendChild(opt);
                        });
                    } else {
                        citySelect.innerHTML = '<option value="">No cities found</option>';
                    }
                    if (typeof callback === 'function') callback();
                })
                .catch(err => {
                    console.error('Error fetching cities:', err);
                    citySelect.innerHTML = '<option value="">-- Select City / District --</option>';
                    if (typeof callback === 'function') callback();
                });
        }

        function onEditBranchCityChange(cityId) {
            const citySelect = document.getElementById('edit_branch_city_id');
            const cityName   = document.getElementById('edit_branch_city_name');
            if (citySelect.selectedIndex > 0) {
                cityName.value = citySelect.options[citySelect.selectedIndex].text.trim();
            } else {
                cityName.value = '';
            }
        }

        function openEditBranchModal(branch, isMain) {
            document.getElementById('edit_branch_id').value = branch.id;
            document.getElementById('edit_branch_name').value = branch.branch_name || (isMain ? 'Main Campus' : '');
            document.getElementById('edit_admin_username').value = branch.admin_username || '';
            document.getElementById('edit_admin_password').value = '';
            document.getElementById('edit_email').value = branch.email || '';
            document.getElementById('edit_phone').value = branch.phone || '';
            document.getElementById('edit_address').value = branch.address || '';

            // Resolve location: use branch specific if set, otherwise fallback to institution default
            const defaultCountryId = <?php echo (int)($location_data['default_country_id'] ?? 0); ?>;
            const defaultCountryName = <?php echo json_encode($location_data['default_country_name'] ?? 'Bangladesh', JSON_HEX_TAG | JSON_HEX_AMP); ?>;
            const defaultStateId   = <?php echo (int)($location_data['default_state_id'] ?? 0); ?>;
            const defaultStateName = <?php echo json_encode($location_data['default_state_name'] ?? '', JSON_HEX_TAG | JSON_HEX_AMP); ?>;
            const defaultCityId    = <?php echo (int)($location_data['default_city_id'] ?? 0); ?>;
            const defaultCityName  = <?php echo json_encode($location_data['default_city_name'] ?? '', JSON_HEX_TAG | JSON_HEX_AMP); ?>;

            const branchCountryId = branch.country_id ? parseInt(branch.country_id) : (defaultCountryId || 18);
            const branchStateId   = branch.state_id ? parseInt(branch.state_id) : defaultStateId;
            const branchCityId    = branch.city_id ? parseInt(branch.city_id) : defaultCityId;

            const countrySelect = document.getElementById('edit_branch_country_id');
            countrySelect.value = branchCountryId || '';
            document.getElementById('edit_branch_country_name').value = branch.country || defaultCountryName;

            onEditBranchCountryChange(branchCountryId, function() {
                const stateSelect = document.getElementById('edit_branch_state_id');
                if (branchStateId) {
                    stateSelect.value = branchStateId;
                    document.getElementById('edit_branch_state_name').value = branch.state || defaultStateName;
                    onEditBranchStateChange(branchStateId, function() {
                        const citySelect = document.getElementById('edit_branch_city_id');
                        if (branchCityId) {
                            citySelect.value = branchCityId;
                            document.getElementById('edit_branch_city_name').value = branch.city || defaultCityName;
                        }
                    });
                } else if (branch.state) {
                    // Try to match by state text if ID not set
                    Array.from(stateSelect.options).forEach(opt => {
                        if (opt.text.toLowerCase().trim() === branch.state.toLowerCase().trim()) {
                            opt.selected = true;
                            document.getElementById('edit_branch_state_name').value = opt.text.trim();
                            onEditBranchStateChange(opt.value, function() {
                                const citySelect = document.getElementById('edit_branch_city_id');
                                if (branchCityId) {
                                    citySelect.value = branchCityId;
                                    document.getElementById('edit_branch_city_name').value = branch.city || defaultCityName;
                                } else if (branch.city) {
                                    Array.from(citySelect.options).forEach(cOpt => {
                                        if (cOpt.text.toLowerCase().trim() === branch.city.toLowerCase().trim()) {
                                            cOpt.selected = true;
                                            document.getElementById('edit_branch_city_name').value = cOpt.text.trim();
                                        }
                                    });
                                }
                            });
                        }
                    });
                }
            });
            
            const statusSelect = document.getElementById('edit_status');
            const statusGroup = document.getElementById('edit_status_group');
            if (statusSelect) {
                statusSelect.value = branch.status || 'active';
            }
            if (isMain && statusGroup) {
                statusGroup.style.display = 'none'; // Main campus status cannot be altered here
            } else if (statusGroup) {
                statusGroup.style.display = 'block';
            }

            document.getElementById('editBranchModal').classList.add('show');
        }

        function closeEditBranchModal() {
            document.getElementById('editBranchModal').classList.remove('show');
        }

        function confirmDeleteBranch(branchId, branchName) {
            window.showModernConfirmNotice("Are you sure you want to delete branch '" + branchName + "'?\n\nWarning: All branch-specific records and configurations may be affected!", function() {
                document.getElementById('delete_branch_id').value = branchId;
                document.getElementById('deleteBranchForm').submit();
            });
        }

        // Close modal when clicking on dark backdrop
        window.addEventListener('click', function(e) {
            const addModal = document.getElementById('addBranchModal');
            const editModal = document.getElementById('editBranchModal');
            if (e.target === addModal) closeAddBranchModal();
            if (e.target === editModal) closeEditBranchModal();
        });
    </script>
</body>
</html>
