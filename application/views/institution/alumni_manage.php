<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Alumni Directory & Graduate Profiles', 'institution' => $institution)); ?>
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

        .btn-alumni-primary {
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
        }

        .btn-alumni-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(245, 158, 11, 0.35);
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

        .filter-form-bar {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            flex: 1;
        }

        .filter-select-custom {
            padding: 9px 14px;
            border-radius: 8px;
            border: 1px solid var(--border-soft);
            background: #ffffff;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-heading);
            outline: none;
            transition: all 0.2s ease;
        }

        .filter-select-custom:focus {
            border-color: var(--brand-primary);
        }

        .search-box-custom {
            position: relative;
            min-width: 240px;
            flex: 1;
            max-width: 340px;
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

        .btn-filter-submit {
            padding: 9px 18px;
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
        }

        .btn-filter-submit:hover {
            background: #1e293b;
        }

        .btn-reset-link {
            font-size: 13px;
            color: #ef4444;
            font-weight: 600;
            text-decoration: none;
            padding: 8px 12px;
            border-radius: 6px;
            transition: background 0.2s;
        }

        .btn-reset-link:hover {
            background: #fee2e2;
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

        /* Avatar & Badges */
        .alumni-cell {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .alumni-avatar {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: linear-gradient(135deg, #fef3c7, #fed7aa);
            color: #d97706;
            font-weight: 800;
            font-size: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .badge-batch-pill {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 8px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
            background: #fef3c7;
            color: #b45309;
            border: 1px solid #fde68a;
        }

        .badge-status-pill {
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

        .badge-active {
            background: #ecfdf5;
            color: #059669;
            border: 1px solid #a7f3d0;
        }

        .badge-inactive {
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
        }

        /* Action Buttons */
        .btn-tbl-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--border-soft);
            background: #ffffff;
            color: var(--text-body);
            cursor: pointer;
            transition: all 0.2s ease;
            font-size: 12px;
        }

        .btn-tbl-icon:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
            color: var(--brand-dark);
        }

        .btn-tbl-icon.delete:hover {
            background: #fef2f2;
            border-color: #fca5a5;
            color: #dc2626;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 99999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(4px);
            align-items: center;
            justify-content: center;
        }

        .modal-content-box {
            background: #ffffff;
            border-radius: var(--radius-lg);
            width: 92%;
            max-width: 620px;
            padding: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            animation: modalPop 0.2s ease-out;
            position: relative;
        }

        @keyframes modalPop {
            from { opacity: 0; transform: scale(0.96); }
            to { opacity: 1; transform: scale(1); }
        }

        .modal-header-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--border-soft);
            padding-bottom: 16px;
            margin-bottom: 20px;
        }

        .modal-header-bar h3 {
            margin: 0;
            font-size: 17px;
            font-weight: 800;
            color: var(--brand-dark);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .modal-close-btn {
            background: none;
            border: none;
            font-size: 22px;
            cursor: pointer;
            color: #94a3b8;
            line-height: 1;
        }

        .form-grid-modal {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        @media (max-width: 600px) {
            .form-grid-modal {
                grid-template-columns: 1fr;
            }
        }

        .form-group-modal {
            margin-bottom: 0;
        }

        .form-group-full {
            grid-column: span 2;
        }

        @media (max-width: 600px) {
            .form-group-full {
                grid-column: span 1;
            }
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
            border-radius: 8px;
            border: 1px solid var(--border-soft);
            background: #ffffff;
            color: var(--text-heading);
            font-size: 13.5px;
            box-sizing: border-box;
            outline: none;
        }

        .form-control-modal:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
        }

        /* Alert Banners */
        .alert-banner {
            border-radius: var(--radius-md);
            padding: 14px 18px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 13.5px;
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
    </style>
</head>
<body class="dashboard-body">

<div class="app-layout">
    <?php $this->load->view('institution/includes/sidebar', array('institution' => $institution)); ?>
    
    <div class="main-wrapper main-content-wrapper">
        <?php $this->load->view('institution/includes/header', array('institution' => $institution)); ?>

        <div class="page-content content-container" style="padding: 28px;">
            
            <!-- Breadcrumb & Top Page Header -->
            <div class="page-header-wrap">
                <div>
                    <h1 class="page-title">
                        <span style="display:inline-flex; align-items:center; justify-content:center; width:40px; height:40px; border-radius:10px; background:linear-gradient(135deg, #fef3c7, #fed7aa); color:#d97706;">
                            <i class="fa-solid fa-user-graduate"></i>
                        </span>
                        Manage Alumni Registry
                    </h1>
                    <p class="page-subtitle">Directory, career milestones, and graduate contacts across all academic batches</p>
                </div>
                <div class="header-actions">
                    <a href="<?php echo site_url('institution/alumni_events'); ?>" class="btn-action-outline">
                        <i class="fa-solid fa-calendar-star" style="color: #f59e0b;"></i> Alumni Events
                    </a>
                    <button type="button" class="btn-alumni-primary" onclick="openAddAlumniModal()">
                        <i class="fa-solid fa-user-plus"></i> Register Alumni
                    </button>
                </div>
            </div>

            <!-- Alerts -->
            <?php if (!empty($success)): ?>
                <div class="alert-banner success">
                    <i class="fa-solid fa-circle-check" style="font-size: 16px;"></i>
                    <span><?php echo $success; ?></span>
                </div>
            <?php endif; ?>
            <?php if (!empty($error)): ?>
                <div class="alert-banner error">
                    <i class="fa-solid fa-circle-exclamation" style="font-size: 16px;"></i>
                    <span><?php echo $error; ?></span>
                </div>
            <?php endif; ?>

            <?php
                $total_alumni = !empty($alumni) ? count($alumni) : 0;
                $active_alumni = 0;
                $unique_batches = array();

                if (!empty($alumni)) {
                    foreach ($alumni as $a) {
                        if ($a->status === 'active') $active_alumni++;
                        if (!empty($a->passing_year)) $unique_batches[$a->passing_year] = true;
                    }
                }
            ?>

            <!-- KPI Metric Summary Row -->
            <div class="kpi-row">
                <div class="kpi-card">
                    <div class="kpi-icon-wrap" style="background: #fef3c7; color: #d97706;">
                        <i class="fa-solid fa-user-graduate"></i>
                    </div>
                    <div class="kpi-metric-info">
                        <div class="kpi-label">Registered Alumni</div>
                        <div class="kpi-value"><?php echo $total_alumni; ?></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap" style="background: #ecfdf5; color: #059669;">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <div class="kpi-metric-info">
                        <div class="kpi-label">Active Network</div>
                        <div class="kpi-value" style="color: #059669;"><?php echo $active_alumni; ?></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap" style="background: #eff6ff; color: #2563eb;">
                        <i class="fa-solid fa-calendar-days"></i>
                    </div>
                    <div class="kpi-metric-info">
                        <div class="kpi-label">Batches Represented</div>
                        <div class="kpi-value" style="color: #2563eb;"><?php echo count($unique_batches); ?> Years</div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap" style="background: #f1f5f9; color: #475569;">
                        <i class="fa-solid fa-briefcase"></i>
                    </div>
                    <div class="kpi-metric-info">
                        <div class="kpi-label">Career Profiles</div>
                        <div class="kpi-value">Verified</div>
                    </div>
                </div>
            </div>

            <!-- Report Card -->
            <div class="dashboard-card">
                <div class="card-header-clean">
                    <h3>
                        <i class="fa-solid fa-table-list" style="color: var(--brand-primary);"></i>
                        Graduate Members Directory
                    </h3>
                    <span style="font-size: 12.5px; font-weight: 700; color: var(--text-muted);">
                        Filter Result: <?php echo $total_alumni; ?> Members
                    </span>
                </div>

                <!-- Filter Toolbar -->
                <div class="filter-toolbar-wrap">
                    <form method="GET" action="<?php echo base_url('institution/alumni_manage'); ?>" class="filter-form-bar">
                        <select name="year" class="filter-select-custom" onchange="this.form.submit()">
                            <option value="">-- All Passing Batches --</option>
                            <?php foreach ($years as $y): ?>
                                <option value="<?php echo $y->yr; ?>" <?php echo ($year_filter == $y->yr) ? 'selected' : ''; ?>>
                                    Batch of <?php echo $y->yr; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <div class="search-box-custom">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="text" name="search" id="alumniSearch" placeholder="Search alumni, career, company..." value="<?php echo htmlspecialchars($search ?? ''); ?>">
                        </div>

                        <button type="submit" class="btn-filter-submit">
                            <i class="fa-solid fa-filter"></i> Apply
                        </button>

                        <?php if (!empty($year_filter) || !empty($search)): ?>
                            <a href="<?php echo base_url('institution/alumni_manage'); ?>" class="btn-reset-link">
                                <i class="fa-solid fa-rotate-left"></i> Reset
                            </a>
                        <?php endif; ?>
                    </form>
                </div>

                <!-- Table Content -->
                <div style="overflow-x: auto;">
                    <table class="custom-data-table" id="alumniTable">
                        <thead>
                            <tr>
                                <th>Alumni Details</th>
                                <th>Passing Batch</th>
                                <th>Graduated Class</th>
                                <th>Current Profession</th>
                                <th>Organization & Role</th>
                                <th>Contact Information</th>
                                <th>Status</th>
                                <th style="text-align: right;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($alumni)): ?>
                                <?php foreach ($alumni as $a): ?>
                                    <?php 
                                        $initial = strtoupper(mb_substr($a->name, 0, 1));
                                    ?>
                                    <tr>
                                        <td>
                                            <div class="alumni-cell">
                                                <div class="alumni-avatar"><?php echo $initial; ?></div>
                                                <div>
                                                    <div style="font-weight: 700; color: var(--brand-dark);">
                                                        <?php echo htmlspecialchars((string)($a->name ?? '')); ?>
                                                    </div>
                                                    <?php if (!empty($a->roll_no)): ?>
                                                        <div style="font-size: 11px; font-family: monospace; color: var(--text-muted);">
                                                            Roll: <?php echo htmlspecialchars((string)($a->roll_no ?? '')); ?>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge-batch-pill">
                                                <i class="fa-solid fa-graduation-cap"></i> <?php echo htmlspecialchars((string)($a->passing_year ?? '')); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span style="font-weight: 600; color: var(--text-heading);">
                                                <?php echo htmlspecialchars($a->class_graduated ?: 'SSC Batch'); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <strong style="color: var(--brand-dark);">
                                                <?php echo htmlspecialchars($a->current_occupation ?: 'Professional'); ?>
                                            </strong>
                                        </td>
                                        <td>
                                            <div style="font-weight: 600; color: var(--text-heading);">
                                                <?php echo htmlspecialchars($a->organization ?: 'N/A'); ?>
                                            </div>
                                            <?php if (!empty($a->designation)): ?>
                                                <div style="font-size: 11.5px; color: var(--text-muted);">
                                                    <?php echo htmlspecialchars((string)($a->designation ?? '')); ?>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div>
                                                <?php if (!empty($a->phone)): ?>
                                                    <div style="font-size: 12px; font-family: monospace; color: var(--text-heading);">
                                                        <i class="fa-solid fa-phone" style="font-size: 10px; color: var(--text-muted); margin-right: 3px;"></i>
                                                        <?php echo htmlspecialchars((string)($a->phone ?? '')); ?>
                                                    </div>
                                                <?php endif; ?>
                                                <?php if (!empty($a->email)): ?>
                                                    <div style="font-size: 11.5px; color: #0284c7;">
                                                        <i class="fa-regular fa-envelope" style="font-size: 10px; margin-right: 3px;"></i>
                                                        <?php echo htmlspecialchars((string)($a->email ?? '')); ?>
                                                    </div>
                                                <?php endif; ?>
                                                <?php if (empty($a->phone) && empty($a->email)): ?>
                                                    <span style="color: #cbd5e1;">--</span>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td>
                                            <?php if ($a->status === 'active'): ?>
                                                <span class="badge-status-pill badge-active">
                                                    <i class="fa-solid fa-circle-check"></i> Active
                                                </span>
                                            <?php else: ?>
                                                <span class="badge-status-pill badge-inactive">
                                                    <i class="fa-solid fa-circle-xmark"></i> Inactive
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="text-align: right;">
                                            <div style="display: inline-flex; align-items: center; gap: 6px;">
                                                <!-- Edit Alumni Member -->
                                                <button type="button" class="btn-tbl-icon" title="Edit Alumni Details" onclick='openEditAlumniModal(<?php echo json_encode($a, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP); ?>)'>
                                                    <i class="fa-solid fa-pen-to-square" style="color: #f59e0b;"></i>
                                                </button>

                                                <!-- Toggle Status -->
                                                <form method="POST" action="<?php echo base_url('institution/alumni_manage'); ?>" style="display:inline;">
                                                    <input type="hidden" name="action" value="toggle_status">
                                                    <input type="hidden" name="id" value="<?php echo $a->id; ?>">
                                                    <input type="hidden" name="status" value="<?php echo $a->status; ?>">
                                                    <button type="submit" class="btn-tbl-icon" title="<?php echo ($a->status === 'active') ? 'Deactivate Alumni' : 'Activate Alumni'; ?>">
                                                        <i class="fa-solid fa-power-off" style="color: <?php echo ($a->status === 'active') ? '#059669' : '#94a3b8'; ?>;"></i>
                                                    </button>
                                                </form>

                                                <!-- Delete -->
                                                <form method="POST" action="<?php echo base_url('institution/alumni_manage'); ?>" style="display:inline;" onsubmit="return confirm('Are you sure you want to remove this alumni member?');">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="id" value="<?php echo $a->id; ?>">
                                                    <button type="submit" class="btn-tbl-icon delete" title="Delete Alumni">
                                                        <i class="fa-solid fa-trash-can"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" style="text-align: center; padding: 48px 16px; color: var(--text-muted);">
                                        <div style="width: 56px; height: 56px; border-radius: 50%; background: #f1f5f9; display: flex; align-items: center; justify-content: center; margin: 0 auto 14px; color: #94a3b8; font-size: 22px;">
                                            <i class="fa-solid fa-user-graduate"></i>
                                        </div>
                                        <div style="font-size: 15px; font-weight: 700; color: var(--brand-dark); margin-bottom: 4px;">No Alumni Records Found</div>
                                        <p style="font-size: 13px; margin: 0; color: var(--text-muted);">No alumni profiles found matching the selected batch or search query.</p>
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

<!-- Add Alumni Modal -->
<div id="addAlumniModal" class="modal">
    <div class="modal-content-box">
        <div class="modal-header-bar">
            <h3>
                <i class="fa-solid fa-user-plus" style="color: var(--brand-primary);"></i>
                Register Alumni Member
            </h3>
            <button type="button" class="modal-close-btn" onclick="closeAddAlumniModal()">&times;</button>
        </div>
        <form method="POST" action="<?php echo base_url('institution/alumni_manage'); ?>">
            <input type="hidden" name="action" value="create">
            
            <div class="form-grid-modal">
                <div class="form-group-modal">
                    <label>Full Name <span style="color: #ef4444;">*</span></label>
                    <input type="text" name="name" class="form-control-modal" placeholder="e.g. Tanvir Ahmed" required>
                </div>

                <div class="form-group-modal">
                    <label>Passing Year <span style="color: #ef4444;">*</span></label>
                    <input type="number" name="passing_year" class="form-control-modal" value="<?php echo date('Y') - 1; ?>" required>
                </div>

                <div class="form-group-modal">
                    <label>Graduated Class / Program</label>
                    <input type="text" name="class_graduated" class="form-control-modal" value="SSC Batch" placeholder="e.g. SSC Batch 2022">
                </div>

                <div class="form-group-modal">
                    <label>Roll / Reg #</label>
                    <input type="text" name="roll_no" class="form-control-modal" placeholder="e.g. 101">
                </div>

                <div class="form-group-modal">
                    <label>Email Address</label>
                    <input type="email" name="email" class="form-control-modal" placeholder="alumni@email.com">
                </div>

                <div class="form-group-modal">
                    <label>Mobile Number</label>
                    <input type="text" name="phone" class="form-control-modal" placeholder="017XXXXXXXX">
                </div>

                <div class="form-group-modal">
                    <label>Current Profession</label>
                    <input type="text" name="current_occupation" class="form-control-modal" placeholder="e.g. Software Engineer / Doctor">
                </div>

                <div class="form-group-modal">
                    <label>Organization / Company</label>
                    <input type="text" name="organization" class="form-control-modal" placeholder="e.g. Grameenphone / BRAC">
                </div>

                <div class="form-group-modal form-group-full">
                    <label>Designation / Role Title</label>
                    <input type="text" name="designation" class="form-control-modal" placeholder="e.g. Senior Project Manager">
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 20px;">
                <button type="button" class="btn-tbl-icon" style="width: auto; padding: 10px 18px;" onclick="closeAddAlumniModal()">Cancel</button>
                <button type="submit" class="btn-alumni-primary" style="box-shadow: none;">
                    <i class="fa-solid fa-check"></i> Register Member
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Alumni Member Modal -->
<div id="editAlumniModal" class="modal">
    <div class="modal-content-box">
        <div class="modal-header-bar">
            <h3><i class="fa-solid fa-pen-to-square" style="color: #f59e0b;"></i> Edit Alumni Member</h3>
            <button type="button" class="modal-close-btn" onclick="closeEditAlumniModal()">&times;</button>
        </div>

        <form method="POST" action="<?php echo base_url('institution/alumni_manage'); ?>">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id" id="edit_alumni_id" value="">

            <div class="form-grid-modal">
                <div class="form-group-modal">
                    <label>Full Name <span style="color: #ef4444;">*</span></label>
                    <input type="text" name="name" id="edit_name" class="form-control-modal" required>
                </div>

                <div class="form-group-modal">
                    <label>Passing Year <span style="color: #ef4444;">*</span></label>
                    <input type="number" name="passing_year" id="edit_passing_year" class="form-control-modal" required>
                </div>

                <div class="form-group-modal">
                    <label>Graduated Class / Program</label>
                    <input type="text" name="class_graduated" id="edit_class_graduated" class="form-control-modal">
                </div>

                <div class="form-group-modal">
                    <label>Roll / Reg #</label>
                    <input type="text" name="roll_no" id="edit_roll_no" class="form-control-modal">
                </div>

                <div class="form-group-modal">
                    <label>Email Address</label>
                    <input type="email" name="email" id="edit_email" class="form-control-modal">
                </div>

                <div class="form-group-modal">
                    <label>Mobile Number</label>
                    <input type="text" name="phone" id="edit_phone" class="form-control-modal">
                </div>

                <div class="form-group-modal">
                    <label>Current Profession</label>
                    <input type="text" name="current_occupation" id="edit_current_occupation" class="form-control-modal">
                </div>

                <div class="form-group-modal">
                    <label>Organization / Company</label>
                    <input type="text" name="organization" id="edit_organization" class="form-control-modal">
                </div>

                <div class="form-group-modal form-group-full">
                    <label>Designation / Role Title</label>
                    <input type="text" name="designation" id="edit_designation" class="form-control-modal">
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 20px;">
                <button type="button" class="btn-tbl-icon" style="width: auto; padding: 10px 18px;" onclick="closeEditAlumniModal()">Cancel</button>
                <button type="submit" class="btn-alumni-primary" style="box-shadow: none;">
                    <i class="fa-solid fa-check"></i> Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openAddAlumniModal() {
        document.getElementById('addAlumniModal').style.display = 'flex';
    }
    function closeAddAlumniModal() {
        document.getElementById('addAlumniModal').style.display = 'none';
    }

    function openEditAlumniModal(alumni) {
        document.getElementById('edit_alumni_id').value = alumni.id;
        document.getElementById('edit_name').value = alumni.name || '';
        document.getElementById('edit_passing_year').value = alumni.passing_year || '';
        document.getElementById('edit_class_graduated').value = alumni.class_graduated || '';
        document.getElementById('edit_roll_no').value = alumni.roll_no || '';
        document.getElementById('edit_email').value = alumni.email || '';
        document.getElementById('edit_phone').value = alumni.phone || '';
        document.getElementById('edit_current_occupation').value = alumni.current_occupation || '';
        document.getElementById('edit_organization').value = alumni.organization || '';
        document.getElementById('edit_designation').value = alumni.designation || '';
        document.getElementById('editAlumniModal').style.display = 'flex';
    }
    function closeEditAlumniModal() {
        document.getElementById('editAlumniModal').style.display = 'none';
    }

    // Client-side quick filter
    document.getElementById('alumniSearch')?.addEventListener('keyup', function() {
        const query = this.value.toLowerCase();
        const rows = document.querySelectorAll('#alumniTable tbody tr');
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(query) ? '' : 'none';
        });
    });

    window.onclick = function(event) {
        if (event.target == document.getElementById('addAlumniModal')) closeAddAlumniModal();
        if (event.target == document.getElementById('editAlumniModal')) closeEditAlumniModal();
    };
</script>

</body>
</html>
