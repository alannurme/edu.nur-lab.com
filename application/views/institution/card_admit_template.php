<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Admit Card Templates', 'institution' => $institution)); ?>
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
            --radius-lg: 14px;
            --shadow-card: 0 4px 20px -2px rgba(15, 23, 42, 0.05);
            --shadow-hover: 0 10px 25px -3px rgba(15, 23, 42, 0.08);
        }

        body.dashboard-body {
            background-color: var(--bg-page);
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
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

        .btn-top-add {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #ffffff;
            border: none;
            padding: 10px 22px;
            border-radius: var(--radius-md);
            font-weight: 700;
            font-size: 13.5px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 14px rgba(245, 158, 11, 0.28);
            transition: all 0.2s ease;
        }

        .btn-top-add:hover {
            transform: translateY(-1.5px);
            box-shadow: 0 6px 18px rgba(245, 158, 11, 0.38);
        }

        /* KPI Stat Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: var(--card-bg);
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-lg);
            padding: 18px 20px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: var(--shadow-card);
            transition: all 0.2s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-hover);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .stat-icon-amber { background: #fffbeb; color: #d97706; }
        .stat-icon-emerald { background: #ecfdf5; color: #059669; }
        .stat-icon-blue { background: #eff6ff; color: #2563eb; }
        .stat-icon-purple { background: #faf5ff; color: #7c3aed; }

        .stat-value {
            font-size: 22px;
            font-weight: 800;
            color: var(--brand-dark);
            line-height: 1.2;
        }

        .stat-label {
            font-size: 12px;
            font-weight: 700;
            color: var(--text-muted);
            margin-top: 2px;
        }

        /* Main Table Panel */
        .table-card {
            background: var(--card-bg);
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-soft);
            box-shadow: var(--shadow-card);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .table-card-header {
            padding: 18px 24px;
            border-bottom: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }

        .table-card-title {
            font-size: 16px;
            font-weight: 800;
            color: var(--text-heading);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .table-filters {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .filter-input {
            padding: 8px 14px;
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-md);
            font-size: 13px;
            color: var(--text-heading);
            outline: none;
            background: #ffffff;
            transition: all 0.2s ease;
        }

        .filter-input:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
        }

        .filter-select {
            padding: 8px 12px;
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-md);
            font-size: 13px;
            color: var(--text-body);
            outline: none;
            background: #ffffff;
            cursor: pointer;
        }

        .custom-admit-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            text-align: left;
        }

        .custom-admit-table thead th {
            background: #f8fafc;
            color: #475569;
            font-weight: 800;
            font-size: 11.5px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 14px 18px;
            border-bottom: 1px solid var(--border-soft);
            white-space: nowrap;
        }

        .custom-admit-table tbody tr {
            border-bottom: 1px solid #f1f5f9;
            transition: background 0.15s;
        }

        .custom-admit-table tbody tr:hover {
            background: #f8fafc;
        }

        .custom-admit-table tbody td {
            padding: 14px 18px;
            vertical-align: middle;
            color: var(--text-body);
        }

        .admit-icon-badge {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: #eff6ff;
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
            border: 1px solid #dbeafe;
        }

        .admit-meta {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .admit-name {
            font-weight: 700;
            color: var(--text-heading);
            font-size: 13.5px;
        }

        .admit-sub {
            font-size: 12px;
            color: var(--text-muted);
            margin-top: 1px;
        }

        .exam-tag {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
            background: #fffbeb;
            color: #b45309;
            border: 1px solid #fde68a;
        }

        .badge-status {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .badge-active { background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; }
        .badge-inactive { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }

        .elem-tag-admit {
            font-size: 11px;
            padding: 2px 7px;
            border-radius: 4px;
            font-weight: 700;
            background: #f1f5f9;
            color: #475569;
            border: 1px solid #e2e8f0;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .elem-tag-admit.active {
            background: #ecfdf5;
            color: #059669;
            border-color: #a7f3d0;
        }

        .action-btn-group {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 6px;
        }

        .btn-act {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 12.5px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-act-edit {
            background: #eff6ff;
            color: #2563eb;
            border: 1px solid #bfdbfe;
        }

        .btn-act-edit:hover {
            background: #2563eb;
            color: #ffffff;
        }

        .btn-act-delete {
            background: #f8fafc;
            color: #64748b;
            border: 1px solid var(--border-soft);
        }

        .btn-act-delete:hover {
            background: #dc2626;
            color: #ffffff;
            border-color: #dc2626;
        }

        /* Modal Styles */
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

        .modal-overlay.active {
            display: flex;
        }

        .modal-box {
            background: #ffffff;
            border-radius: var(--radius-lg);
            width: 100%;
            max-width: 580px;
            box-shadow: 0 20px 40px -8px rgba(15, 23, 42, 0.25);
            overflow: hidden;
            animation: modalPop 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes modalPop {
            from { opacity: 0; transform: scale(0.96) translateY(12px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }

        .modal-header {
            padding: 20px 24px;
            background: #fafafa;
            border-bottom: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .modal-title {
            font-size: 17px;
            font-weight: 800;
            color: var(--brand-dark);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .modal-close-btn {
            background: none;
            border: none;
            font-size: 22px;
            color: var(--text-muted);
            cursor: pointer;
            line-height: 1;
            transition: color 0.2s;
        }

        .modal-close-btn:hover {
            color: #dc2626;
        }

        .modal-body {
            padding: 24px;
            max-height: calc(85vh - 130px);
            overflow-y: auto;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-label {
            display: block;
            font-size: 12.5px;
            font-weight: 700;
            color: var(--text-heading);
            margin-bottom: 6px;
        }

        .form-control-custom {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-md);
            font-size: 13.5px;
            color: var(--text-heading);
            outline: none;
            box-sizing: border-box;
            background: #ffffff;
            transition: all 0.2s ease;
        }

        .form-control-custom:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .modal-footer {
            padding: 16px 24px;
            background: #fafafa;
            border-top: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
        }

        .btn-modal-cancel {
            background: #f1f5f9;
            color: var(--text-muted);
            border: none;
            padding: 9px 18px;
            border-radius: var(--radius-md);
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-modal-cancel:hover {
            background: #e2e8f0;
            color: var(--text-heading);
        }

        .btn-modal-submit {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #ffffff;
            border: none;
            padding: 9px 24px;
            border-radius: var(--radius-md);
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.25);
            transition: all 0.2s;
        }

        .btn-modal-submit:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(245, 158, 11, 0.35);
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 18px;
            padding: 10px 14px;
            background: #f8fafc;
            border-radius: var(--radius-md);
            border: 1px solid var(--border-soft);
        }

        .checkbox-label {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 12.5px;
            font-weight: 700;
            color: var(--text-body);
            cursor: pointer;
        }

        /* Alerts */
        .alert-box {
            padding: 12px 18px;
            border-radius: var(--radius-md);
            margin-bottom: 20px;
            font-size: 13.5px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success {
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .alert-error {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .empty-state {
            text-align: center;
            padding: 56px 20px;
            color: var(--text-muted);
        }

        .empty-state i {
            font-size: 46px;
            color: #cbd5e1;
            margin-bottom: 12px;
            display: block;
        }

        /* 2-Option Selector & File Manager Modal Styles */
        .sig-opt-bar {
            display: inline-flex;
            gap: 6px;
            background: #f1f5f9;
            padding: 3px;
            border-radius: 8px;
            margin-bottom: 10px;
        }
        .sig-opt-btn {
            border: none;
            background: transparent;
            padding: 5px 12px;
            font-size: 11.5px;
            font-weight: 700;
            color: #64748b;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .sig-opt-btn.active {
            background: #ffffff;
            color: #d97706;
            box-shadow: 0 1px 3px rgba(0,0,0,0.08);
        }
        .fm-modal-backdrop {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(15, 23, 42, 0.7);
            backdrop-filter: blur(4px);
            z-index: 99999;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }
        .fm-modal-dialog {
            background: #ffffff;
            width: 100%;
            max-width: 680px;
            border-radius: 16px;
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25);
            display: flex;
            flex-direction: column;
            max-height: 85vh;
            overflow: hidden;
            animation: modalFadeIn 0.2s ease-out;
        }
        .fm-modal-header {
            padding: 14px 20px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #f8fafc;
        }
        .fm-modal-title {
            font-size: 15px;
            font-weight: 800;
            color: #0f172a;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .fm-modal-body {
            padding: 16px 20px;
            overflow-y: auto;
            flex: 1;
        }
        .fm-modal-search-box {
            position: relative;
            margin-bottom: 14px;
        }
        .fm-modal-search-box input {
            width: 100%;
            padding: 9px 12px 9px 36px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 13px;
            outline: none;
            box-sizing: border-box;
        }
        .fm-modal-search-box i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 13px;
        }
        .fm-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
            gap: 12px;
        }
        .fm-grid-item {
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            padding: 6px;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s;
            background: #f8fafc;
        }
        .fm-grid-item:hover {
            border-color: #f59e0b;
            background: #fffbeb;
            transform: translateY(-2px);
        }
        .fm-grid-item img {
            width: 100%;
            height: 70px;
            object-fit: contain;
            border-radius: 6px;
            background: #ffffff;
            margin-bottom: 4px;
        }
        .fm-item-name {
            font-size: 11px;
            font-weight: 600;
            color: #475569;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .fm-modal-footer {
            padding: 12px 20px;
            border-top: 1px solid #e2e8f0;
            background: #f8fafc;
            display: flex;
            justify-content: flex-end;
        }
    </style>
</head>
<body class="dashboard-body">
    <!-- Institution Sidebar Navigation -->
    <?php $this->load->view('institution/includes/sidebar', array('institution' => $institution)); ?>

    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <!-- Top Header Bar -->
        <?php $this->load->view('institution/includes/header', array('institution' => $institution)); ?>

        <!-- Main Content -->
        <main class="content-container">
            <div class="content-wrapper">

                <!-- Page Header -->
                <div class="page-header-wrap">
                    <div>
                        <h1 class="page-title">
                            <i class="fa-solid fa-file-invoice" style="color: #f59e0b;"></i>
                            <span>Admit Card Templates</span>
                        </h1>
                        <p class="page-subtitle">
                            Configure examination admit card formats, instructions, and hall ticket layouts for <strong><?php echo htmlspecialchars(!empty($institution->school_name) ? $institution->school_name : ($institution->branch_name ?: 'Branch')); ?></strong>
                        </p>
                    </div>
                    <button type="button" class="btn-top-add" onclick="openAddAdmitModal()">
                        <i class="fa-solid fa-plus"></i> Add Template
                    </button>
                </div>

                <!-- Alert Messages -->
                <?php if (!empty($success)): ?>
                    <div class="alert-box alert-success">
                        <i class="fa-solid fa-circle-check" style="font-size: 16px; color: #059669;"></i>
                        <span><?php echo htmlspecialchars($success); ?></span>
                    </div>
                <?php endif; ?>

                <?php if (!empty($error)): ?>
                    <div class="alert-box alert-error">
                        <i class="fa-solid fa-triangle-exclamation" style="font-size: 16px; color: #dc2626;"></i>
                        <span><?php echo htmlspecialchars($error); ?></span>
                    </div>
                <?php endif; ?>

                <?php
                $total_templates = count($templates ?? []);
                $active_count = 0;
                $with_photo = 0;
                $with_signature = 0;
                foreach ($templates as $t) {
                    if ($t->status === 'active') $active_count++;
                    if (!empty($t->show_photo)) $with_photo++;
                    if (!empty($t->show_signature)) $with_signature++;
                }
                ?>

                <!-- KPI Metric Stats -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon stat-icon-amber">
                            <i class="fa-solid fa-layer-group"></i>
                        </div>
                        <div>
                            <div class="stat-value"><?php echo $total_templates; ?></div>
                            <div class="stat-label">Total Templates</div>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon stat-icon-emerald">
                            <i class="fa-solid fa-circle-check"></i>
                        </div>
                        <div>
                            <div class="stat-value"><?php echo $active_count; ?></div>
                            <div class="stat-label">Active Layouts</div>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon stat-icon-blue">
                            <i class="fa-solid fa-camera"></i>
                        </div>
                        <div>
                            <div class="stat-value"><?php echo $with_photo; ?></div>
                            <div class="stat-label">With Photo Option</div>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon stat-icon-purple">
                            <i class="fa-solid fa-signature"></i>
                        </div>
                        <div>
                            <div class="stat-value"><?php echo $with_signature; ?></div>
                            <div class="stat-label">With Authority Sign</div>
                        </div>
                    </div>
                </div>

                <!-- Main Templates Table Card -->
                <div class="table-card">
                    <div class="table-card-header">
                        <h2 class="table-card-title">
                            <i class="fa-solid fa-file-contract" style="color: #f59e0b;"></i>
                            Configured Admit Card Templates
                        </h2>
                        <div class="table-filters">
                            <input type="text" id="admitSearch" class="filter-input" placeholder="Search template, exam name..." onkeyup="filterAdmitTable()" style="min-width: 240px;">
                            <select id="statusFilter" class="filter-select" onchange="filterAdmitTable()">
                                <option value="">All Statuses</option>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>

                    <div style="overflow-x: auto;">
                        <table class="custom-admit-table" id="admitTable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Template Name</th>
                                    <th>Target Examination</th>
                                    <th>Header Banner Title</th>
                                    <th>Included Elements</th>
                                    <th>Status</th>
                                    <th style="text-align: right;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($templates)): ?>
                                    <?php foreach ($templates as $idx => $t): ?>
                                        <tr data-status="<?php echo strtolower((string)($t->status ?? '')); ?>">
                                            <td style="font-size: 12px; font-weight: 700; color: #94a3b8;">
                                                <?php echo str_pad($idx + 1, 2, '0', STR_PAD_LEFT); ?>
                                            </td>
                                            <td>
                                                <div class="admit-meta">
                                                    <div class="admit-icon-badge">
                                                        <i class="fa-solid fa-file-lines"></i>
                                                    </div>
                                                    <div>
                                                        <div class="admit-name"><?php echo htmlspecialchars((string)($t->template_name ?? '')); ?></div>
                                                        <div class="admit-sub">
                                                            <?php 
                                                                $inst_preview = !empty($t->instructions) ? substr((string)($t->instructions ?? ''), 0, 45) . '...' : 'No special instructions';
                                                                echo htmlspecialchars($inst_preview);
                                                            ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="exam-tag">
                                                    <i class="fa-solid fa-graduation-cap"></i>
                                                    <?php echo htmlspecialchars((string)($t->exam_name ?? '')); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span style="font-weight: 800; color: #1e293b; font-size: 13px;"><?php echo htmlspecialchars((string)($t->heading_title ?? '')); ?></span>
                                            </td>
                                            <td>
                                                <div style="display: flex; align-items: center; gap: 5px;">
                                                    <span class="elem-tag-admit <?php echo !empty($t->show_photo) ? 'active' : ''; ?>">
                                                        <i class="fa-solid fa-camera"></i> Photo
                                                    </span>
                                                    <span class="elem-tag-admit <?php echo !empty($t->show_signature) ? 'active' : ''; ?>" title="<?php echo !empty($t->signature_img) ? 'Signature image uploaded' : 'Default signature line'; ?>">
                                                        <i class="fa-solid fa-signature"></i> Sign <?php echo !empty($t->signature_img) ? '<i class="fa-solid fa-image" style="font-size: 10px; margin-left: 2px;"></i>' : ''; ?>
                                                    </span>
                                                </div>
                                            </td>
                                            <td>
                                                <?php if ($t->status === 'active'): ?>
                                                    <span class="badge-status badge-active"><i class="fa-solid fa-circle-check"></i> Active</span>
                                                <?php else: ?>
                                                    <span class="badge-status badge-inactive"><i class="fa-solid fa-circle-xmark"></i> Inactive</span>
                                                <?php endif; ?>
                                            </td>
                                            <td style="text-align: right;">
                                                <div class="action-btn-group">
                                                    <button type="button" class="btn-act btn-act-edit" title="Edit Template" onclick='openEditAdmitModal(<?php echo json_encode($t, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP); ?>)'>
                                                        <i class="fa-solid fa-pencil"></i>
                                                    </button>
                                                    <form method="POST" action="<?php echo site_url('institution/card_admit_template'); ?>" style="display: inline-block;" onsubmit="return confirm('Delete this admit card template permanently?');">
                                                        <input type="hidden" name="action" value="delete">
                                                        <input type="hidden" name="id" value="<?php echo $t->id; ?>">
                                                        <button type="submit" class="btn-act btn-act-delete" title="Delete Template">
                                                            <i class="fa-solid fa-trash-can"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7">
                                            <div class="empty-state">
                                                <i class="fa-solid fa-file-invoice"></i>
                                                <h3 style="font-size: 15px; font-weight: 700; color: #475569; margin: 0 0 4px 0;">No Admit Card Templates Found</h3>
                                                <p style="font-size: 13px; color: #94a3b8; margin: 0;">Click the "+ Add Template" button to create an examination admit card layout.</p>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </main>
        <?php $this->load->view('institution/includes/footer'); ?>
    </div>

    <!-- Modal Form (Add & Edit Template) -->
    <div class="modal-overlay" id="admitModal">
        <div class="modal-box">
            <form method="POST" action="<?php echo site_url('institution/card_admit_template'); ?>" enctype="multipart/form-data">
                <input type="hidden" name="action" id="modalAdmitAction" value="add">
                <input type="hidden" name="id" id="modalAdmitId" value="">

                <div class="modal-header">
                    <h3 class="modal-title" id="modalAdmitTitle">
                        <i class="fa-solid fa-file-invoice" style="color: #f59e0b;"></i>
                        Add Admit Card Template
                    </h3>
                    <button type="button" class="modal-close-btn" onclick="closeAdmitModal()">&times;</button>
                </div>

                <div class="modal-body">
                    <div class="form-row form-group">
                        <div>
                            <label class="form-label">Template Name <span style="color: #dc2626;">*</span></label>
                            <input type="text" name="template_name" id="modalTemplateName" required class="form-control-custom" placeholder="e.g. Annual Exam Admit Card 2026">
                        </div>
                        <div>
                            <label class="form-label">Status</label>
                            <select name="status" id="modalStatus" class="form-control-custom">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-row form-group">
                        <div>
                            <label class="form-label">Examination Name <span style="color: #dc2626;">*</span></label>
                            <input type="text" name="exam_name" id="modalExamName" value="Annual Final Examination - 2026" required class="form-control-custom">
                        </div>
                        <div>
                            <label class="form-label">Header Card Title <span style="color: #dc2626;">*</span></label>
                            <input type="text" name="heading_title" id="modalHeadingTitle" value="OFFICIAL EXAMINATION ADMIT CARD" required class="form-control-custom">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Sub Title / Session Info</label>
                        <input type="text" name="sub_title" id="modalAdmitSubTitle" class="form-control-custom" placeholder="e.g. Academic Session 2026 • Semester Final">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Instructions for Examinees</label>
                        <textarea name="instructions" id="modalInstructions" rows="3" class="form-control-custom" placeholder="1. Enter 15 minutes prior to start&#10;2. Calculators and mobiles prohibited&#10;3. Bring valid student ID card"></textarea>
                    </div>

                    <div class="form-row form-group">
                        <div>
                            <label class="form-label">Left Signatory Title</label>
                            <input type="text" name="left_signature_title" id="modalAdmitLeftSig" class="form-control-custom" placeholder="e.g. Class Teacher Signature / Invigilator">
                        </div>
                        <div>
                            <label class="form-label">Right Signatory Title</label>
                            <input type="text" name="right_signature_title" id="modalAdmitRightSig" class="form-control-custom" placeholder="e.g. Head of Institution / Controller">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Footer Notice Text</label>
                        <input type="text" name="footer_notice" id="modalAdmitFooterNotice" class="form-control-custom" placeholder="e.g. Note: This admit card must be preserved carefully until publication of results.">
                    </div>

                    <!-- Signature Upload Section with 2 Options -->
                    <div class="form-group" style="background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 12px; padding: 14px 16px;">
                        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px;">
                            <label class="form-label" style="margin: 0; font-weight: 700; color: #1e293b; display: flex; align-items: center; gap: 6px;">
                                <i class="fa-solid fa-signature" style="color: #f59e0b;"></i>
                                Head of Institution Signature (স্বাক্ষর আপলোড)
                            </label>
                            <span style="font-size: 11px; color: #64748b; font-weight: 600;">PNG / JPG (Transparent PNG recommended)</span>
                        </div>

                        <!-- 2 Option Toggle Buttons -->
                        <div class="sig-opt-bar">
                            <button type="button" class="sig-opt-btn active" id="btn_admit_sig_opt_local" onclick="switchAdmitSigSource('local')">
                                <i class="fa-solid fa-cloud-arrow-up"></i> Upload from Computer
                            </button>
                            <button type="button" class="sig-opt-btn" id="btn_admit_sig_opt_fm" onclick="switchAdmitSigSource('fm')">
                                <i class="fa-solid fa-folder-open"></i> Choose from File Manager
                            </button>
                        </div>

                        <div style="display: flex; align-items: center; gap: 14px; flex-wrap: wrap;">
                            <div id="admitSigLocalInputWrap" style="flex: 1; min-width: 220px;">
                                <input type="file" name="signature_image" id="modalAdmitSignatureFile" accept="image/png, image/jpeg, image/webp" class="form-control-custom" style="padding: 7px 12px; width: 100%;" onchange="previewAdmitSignature(this)">
                            </div>
                            <div id="admitSigFmInputWrap" style="display: none; flex: 1; min-width: 220px; align-items: center; gap: 8px;">
                                <input type="hidden" name="signature_image_file_manager" id="modalAdmitSigFmVal" value="">
                                <button type="button" onclick="openFmModal()" style="padding: 8px 14px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 12.5px; font-weight: 700; color: #1e293b; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                                    <i class="fa-solid fa-folder-open text-amber-500"></i> Browse File Manager
                                </button>
                                <span id="admitSigFmSelectedName" style="font-size: 12px; color: #64748b; font-weight: 600;">No file selected</span>
                            </div>

                            <div id="admitSigPreviewWrap" style="display: none; align-items: center; gap: 8px; background: #ffffff; padding: 4px 10px; border-radius: 8px; border: 1px solid #e2e8f0;">
                                <img id="admitSigPreviewImg" src="" alt="Signature" style="max-height: 38px; max-width: 130px; object-fit: contain;">
                                <span id="admitSigPreviewLabel" style="font-size: 11px; color: #059669; font-weight: 700;">Uploaded</span>
                            </div>
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">Display Hall Ticket Elements</label>
                        <div class="checkbox-group">
                            <label class="checkbox-label">
                                <input type="checkbox" name="show_photo" id="modalShowPhoto" value="1" checked style="accent-color: #f59e0b; width: 16px; height: 16px;">
                                <span>Candidate Photo</span>
                            </label>
                            <label class="checkbox-label">
                                <input type="checkbox" name="show_signature" id="modalShowSignature" value="1" checked style="accent-color: #f59e0b; width: 16px; height: 16px;">
                                <span>Head of Institution Signature Block</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-modal-cancel" onclick="closeAdmitModal()">Cancel</button>
                    <button type="submit" class="btn-modal-submit" id="modalAdmitSubmit">Create Template</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const admitModal = document.getElementById('admitModal');
        const modalAdmitAction = document.getElementById('modalAdmitAction');
        const modalAdmitId = document.getElementById('modalAdmitId');
        const modalAdmitTitle = document.getElementById('modalAdmitTitle');
        const modalTemplateName = document.getElementById('modalTemplateName');
        const modalExamName = document.getElementById('modalExamName');
        const modalHeadingTitle = document.getElementById('modalHeadingTitle');
        const modalAdmitSubTitle = document.getElementById('modalAdmitSubTitle');
        const modalInstructions = document.getElementById('modalInstructions');
        const modalAdmitLeftSig = document.getElementById('modalAdmitLeftSig');
        const modalAdmitRightSig = document.getElementById('modalAdmitRightSig');
        const modalAdmitFooterNotice = document.getElementById('modalAdmitFooterNotice');
        const modalStatus = document.getElementById('modalStatus');
        const modalShowPhoto = document.getElementById('modalShowPhoto');
        const modalShowSignature = document.getElementById('modalShowSignature');
        const modalAdmitSignatureFile = document.getElementById('modalAdmitSignatureFile');
        const admitSigPreviewWrap = document.getElementById('admitSigPreviewWrap');
        const admitSigPreviewImg = document.getElementById('admitSigPreviewImg');
        const admitSigPreviewLabel = document.getElementById('admitSigPreviewLabel');
        const uploadBaseUrl = '<?php echo base_url('uploads/'); ?>';

        function previewAdmitSignature(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    admitSigPreviewImg.src = e.target.result;
                    admitSigPreviewLabel.innerText = 'New Selected';
                    admitSigPreviewWrap.style.display = 'inline-flex';
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        let currentAdmitSigSource = 'local';

        function switchAdmitSigSource(mode) {
            currentAdmitSigSource = mode;
            const btnLocal = document.getElementById('btn_admit_sig_opt_local');
            const btnFm    = document.getElementById('btn_admit_sig_opt_fm');
            const localWrap = document.getElementById('admitSigLocalInputWrap');
            const fmWrap    = document.getElementById('admitSigFmInputWrap');

            if (mode === 'local') {
                btnLocal.classList.add('active');
                btnFm.classList.remove('active');
                localWrap.style.display = 'block';
                fmWrap.style.display = 'none';
                document.getElementById('modalAdmitSigFmVal').value = '';
                document.getElementById('admitSigFmSelectedName').innerText = 'No file selected';
            } else {
                btnFm.classList.add('active');
                btnLocal.classList.remove('active');
                localWrap.style.display = 'none';
                fmWrap.style.display = 'flex';
                openFmModal();
            }
        }

        function openFmModal() {
            document.getElementById('fmModal').style.display = 'flex';
        }

        function closeFmModal() {
            document.getElementById('fmModal').style.display = 'none';
        }

        function filterFmImages() {
            const query = document.getElementById('fmSearchInput').value.toLowerCase();
            const items = document.querySelectorAll('#fmGridContainer .fm-grid-item');
            items.forEach(it => {
                const name = it.getAttribute('data-name') || '';
                it.style.display = (!query || name.includes(query)) ? '' : 'none';
            });
        }

        function selectFmAdmitSignature(element) {
            const relPath = element.getAttribute('data-rel');
            const imgUrl  = element.getAttribute('data-url');
            const imgName = element.getAttribute('data-name');

            document.getElementById('modalAdmitSigFmVal').value = relPath;
            if (modalAdmitSignatureFile) modalAdmitSignatureFile.value = '';
            document.getElementById('admitSigFmSelectedName').innerText = imgName;

            admitSigPreviewImg.src = imgUrl;
            admitSigPreviewLabel.innerText = 'Selected (FM)';
            admitSigPreviewWrap.style.display = 'inline-flex';

            closeFmModal();
        }

        function openAddAdmitModal() {
            modalAdmitAction.value = 'add';
            modalAdmitId.value = '';
            modalAdmitTitle.innerHTML = '<i class="fa-solid fa-plus-circle" style="color: #f59e0b;"></i> Add Admit Card Template';
            modalAdmitSubmit.innerText = 'Create Template';

            modalTemplateName.value = '';
            modalExamName.value = 'Annual Final Examination - 2026';
            modalHeadingTitle.value = 'OFFICIAL EXAMINATION ADMIT CARD';
            modalAdmitSubTitle.value = '';
            modalInstructions.value = '1. Enter examination hall 15 minutes before exam begins.\n2. Mobile phones or smart devices are strictly prohibited.\n3. Keep this admit card safely on your desk during all exam sessions.';
            modalAdmitLeftSig.value = 'Class Teacher Signature';
            modalAdmitRightSig.value = 'Head of Institution';
            modalAdmitFooterNotice.value = '';
            modalStatus.value = 'active';
            modalShowPhoto.checked = true;
            modalShowSignature.checked = true;

            // Reset Signature Upload & Source
            switchAdmitSigSource('local');
            if (modalAdmitSignatureFile) modalAdmitSignatureFile.value = '';
            if (admitSigPreviewWrap) admitSigPreviewWrap.style.display = 'none';
            if (admitSigPreviewImg) admitSigPreviewImg.src = '';

            admitModal.classList.add('active');
        }

        function openEditAdmitModal(t) {
            modalAdmitAction.value = 'edit';
            modalAdmitId.value = t.id;
            modalAdmitTitle.innerHTML = '<i class="fa-solid fa-pencil" style="color: #f59e0b;"></i> Edit Admit Card Template';
            modalAdmitSubmit.innerText = 'Update Template';

            modalTemplateName.value = t.template_name || '';
            modalExamName.value = t.exam_name || '';
            modalHeadingTitle.value = t.heading_title || '';
            modalAdmitSubTitle.value = t.sub_title || '';
            modalInstructions.value = t.instructions || '';
            modalAdmitLeftSig.value = t.left_signature_title || '';
            modalAdmitRightSig.value = t.right_signature_title || '';
            modalAdmitFooterNotice.value = t.footer_notice || '';
            modalStatus.value = t.status || 'active';
            modalShowPhoto.checked = (t.show_photo == 1);
            modalShowSignature.checked = (t.show_signature == 1);

            // Handle Existing Signature Preview & Reset Source
            switchAdmitSigSource('local');
            if (modalAdmitSignatureFile) modalAdmitSignatureFile.value = '';
            if (t.signature_img) {
                admitSigPreviewImg.src = uploadBaseUrl + t.signature_img;
                admitSigPreviewLabel.innerText = 'Current Sign';
                admitSigPreviewWrap.style.display = 'inline-flex';
            } else {
                admitSigPreviewWrap.style.display = 'none';
                admitSigPreviewImg.src = '';
            }

            admitModal.classList.add('active');
        }

        function closeAdmitModal() {
            admitModal.classList.remove('active');
        }

        window.addEventListener('click', function(e) {
            if (e.target === admitModal) {
                closeAdmitModal();
            }
        });

        function filterAdmitTable() {
            const query = document.getElementById('admitSearch').value.toLowerCase();
            const selectedStatus = document.getElementById('statusFilter').value.toLowerCase();

            const rows = document.querySelectorAll('#admitTable tbody tr');
            rows.forEach(row => {
                if (row.querySelector('.empty-state')) return;

                const text = row.innerText.toLowerCase();
                const status = (row.getAttribute('data-status') || '').toLowerCase();

                const matchQuery = !query || text.includes(query);
                const matchStatus = !selectedStatus || status === selectedStatus;

                if (matchQuery && matchStatus) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }
    </script>

    <!-- Campus File Manager Modal for Admit Card Template Signature -->
    <div id="fmModal" class="fm-modal-backdrop" onclick="if(event.target === this) closeFmModal();">
        <div class="fm-modal-dialog">
            <div class="fm-modal-header">
                <h4 class="fm-modal-title">
                    <i class="fa-solid fa-folder-open" style="color: #f59e0b;"></i>
                    Campus File Manager - Select Signature Image
                </h4>
                <button type="button" onclick="closeFmModal()" style="border: none; background: none; font-size: 20px; color: #94a3b8; cursor: pointer;">&times;</button>
            </div>
            <div class="fm-modal-body">
                <div class="fm-modal-search-box">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" id="fmSearchInput" onkeyup="filterFmImages()" placeholder="Search images by filename...">
                </div>

                <div id="fmGridContainer" class="fm-grid">
                    <?php if (!empty($file_manager_images)): ?>
                        <?php foreach ($file_manager_images as $img): ?>
                            <div class="fm-grid-item" data-name="<?php echo strtolower(htmlspecialchars($img['name'])); ?>" data-rel="<?php echo htmlspecialchars($img['rel_path']); ?>" data-url="<?php echo htmlspecialchars($img['url']); ?>" onclick="selectFmAdmitSignature(this)">
                                <img src="<?php echo htmlspecialchars($img['url']); ?>" alt="<?php echo htmlspecialchars($img['name']); ?>">
                                <div class="fm-item-name" title="<?php echo htmlspecialchars($img['name']); ?>"><?php echo htmlspecialchars($img['name']); ?></div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div style="grid-column: 1 / -1; text-align: center; padding: 40px 20px; color: #94a3b8;">
                            <i class="fa-regular fa-image" style="font-size: 36px; margin-bottom: 10px; display: block; color: #cbd5e1;"></i>
                            <p style="font-size: 13px; font-weight: 700; color: #475569; margin: 0 0 4px;">No images found in File Manager</p>
                            <span style="font-size: 12px; color: #94a3b8;">Upload photos first in <a href="<?php echo site_url('institution/file_manager'); ?>" target="_blank" style="color: #f59e0b; font-weight: 700;">Campus File Manager</a> or use "Upload from Computer".</span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="fm-modal-footer">
                <button type="button" onclick="closeFmModal()" style="padding: 8px 18px; border: 1px solid #cbd5e1; background: #ffffff; border-radius: 8px; font-size: 13px; font-weight: 700; color: #475569; cursor: pointer;">Close</button>
            </div>
        </div>
    </div>
</body>
</html>
