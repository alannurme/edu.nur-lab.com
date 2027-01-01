<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Classes & Sections', 'institution' => $institution)); ?>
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
            --border-focus: #cbd5e1;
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
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn-add-class {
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
            box-shadow: 0 4px 14px rgba(245, 158, 11, 0.3);
            transition: all 0.2s ease;
        }

        .btn-add-class:hover {
            transform: translateY(-1.5px);
            box-shadow: 0 6px 18px rgba(245, 158, 11, 0.4);
            color: #ffffff;
        }

        .btn-add-section {
            background: linear-gradient(135deg, #10b981, #059669);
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
            box-shadow: 0 4px 14px rgba(16, 185, 129, 0.28);
            transition: all 0.2s ease;
        }

        .btn-add-section:hover {
            transform: translateY(-1.5px);
            box-shadow: 0 6px 18px rgba(16, 185, 129, 0.38);
            color: #ffffff;
        }

        /* KPI Metric Cards */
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

        /* Quick Action Grid Forms */
        .action-cards-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 24px;
        }

        @media (max-width: 900px) {
            .action-cards-grid {
                grid-template-columns: 1fr;
            }
        }

        .quick-card {
            background: var(--card-bg);
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-card);
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .quick-card-header {
            padding: 16px 20px;
            border-bottom: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .quick-card-title {
            font-size: 15px;
            font-weight: 800;
            color: var(--brand-dark);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .quick-card-body {
            padding: 20px;
            flex-grow: 1;
        }

        .form-label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: var(--text-heading);
            margin-bottom: 6px;
        }

        .form-control-custom {
            width: 100%;
            height: 42px;
            padding: 8px 14px;
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-md);
            font-size: 13.5px;
            color: var(--brand-dark);
            background: #ffffff;
            transition: all 0.2s ease;
            box-sizing: border-box;
        }

        .form-control-custom:focus {
            outline: none;
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
        }

        /* Classes Main Panel */
        .content-card {
            background: var(--card-bg);
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-soft);
            box-shadow: var(--shadow-card);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .content-card-header {
            padding: 18px 24px;
            border-bottom: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            background: #ffffff;
        }

        .card-title-group h3 {
            font-size: 16px;
            font-weight: 800;
            color: var(--brand-dark);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-title-group p {
            font-size: 12.5px;
            color: var(--text-muted);
            margin: 3px 0 0 0;
        }

        .search-box-wrap {
            position: relative;
            min-width: 260px;
        }

        .search-box-wrap i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 14px;
        }

        .search-input {
            width: 100%;
            padding: 9px 14px 9px 38px;
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-md);
            font-size: 13px;
            outline: none;
            transition: all 0.2s ease;
            box-sizing: border-box;
        }

        .search-input:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
        }

        /* Modern Table */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        .classes-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .classes-table th {
            background: #f8fafc;
            color: #475569;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 14px 20px;
            border-bottom: 1px solid var(--border-soft);
            white-space: nowrap;
        }

        .classes-table td {
            padding: 16px 20px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 13.5px;
            color: var(--brand-dark);
            vertical-align: middle;
        }

        .classes-table tr:hover {
            background-color: #fafbfc;
        }

        .class-badge-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: #fffbeb;
            color: #d97706;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            margin-right: 12px;
            flex-shrink: 0;
            border: 1px solid #fef3c7;
        }

        .class-name-container {
            display: flex;
            align-items: center;
        }

        .class-title-text {
            font-weight: 800;
            font-size: 14.5px;
            color: var(--brand-dark);
        }

        .class-note-text {
            font-size: 12px;
            color: var(--text-muted);
            margin-top: 2px;
        }

        .numeric-pill {
            display: inline-block;
            background: #f1f5f9;
            color: #334155;
            font-weight: 800;
            font-size: 12.5px;
            padding: 3px 10px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        }

        .section-tags-wrapper {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            align-items: center;
        }

        .section-pill-card {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #f0fdf4;
            color: #166534;
            border: 1px solid #bbf7d0;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12.5px;
            font-weight: 700;
            transition: all 0.2s ease;
        }

        .section-pill-card:hover {
            border-color: #86efac;
            box-shadow: 0 2px 6px rgba(22, 101, 52, 0.08);
        }

        .capacity-pill {
            background: #dcfce7;
            color: #15803d;
            font-size: 11px;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 12px;
        }

        .btn-section-del {
            background: transparent;
            border: none;
            color: #94a3b8;
            cursor: pointer;
            padding: 2px 0 2px 4px;
            font-size: 12px;
            line-height: 1;
            transition: color 0.15s ease;
        }

        .btn-section-del:hover {
            color: #ef4444;
        }

        .btn-class-delete {
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fee2e2;
            padding: 7px 14px;
            border-radius: var(--radius-md);
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s ease;
        }

        .btn-class-delete:hover {
            background: #fee2e2;
            border-color: #fca5a5;
            color: #b91c1c;
        }

        .quick-sec-add-btn {
            background: #ffffff;
            border: 1px dashed #cbd5e1;
            color: #64748b;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            transition: all 0.15s ease;
        }

        .quick-sec-add-btn:hover {
            border-color: var(--brand-primary);
            color: var(--brand-primary);
            background: var(--brand-primary-light);
        }

        /* Modal Dialog Styling */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(4px);
            z-index: 1050;
            align-items: center;
            justify-content: center;
            padding: 20px;
            box-sizing: border-box;
        }

        .modal-overlay.active {
            display: flex;
            animation: fadeIn 0.2s ease-out;
        }

        .modal-box {
            background: #ffffff;
            border-radius: var(--radius-lg);
            width: 100%;
            max-width: 520px;
            box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.25);
            overflow: hidden;
            animation: slideUp 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .modal-header-custom {
            padding: 20px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--border-soft);
        }

        .modal-title-custom {
            font-size: 17px;
            font-weight: 800;
            color: var(--brand-dark);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .modal-close-btn {
            background: #f1f5f9;
            border: none;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            color: #64748b;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.15s ease;
        }

        .modal-close-btn:hover {
            background: #e2e8f0;
            color: var(--brand-dark);
        }

        .modal-body-custom {
            padding: 24px;
        }

        .modal-footer-custom {
            padding: 16px 24px;
            background: #f8fafc;
            border-top: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
        }

        .btn-cancel-modal {
            background: #ffffff;
            border: 1px solid var(--border-soft);
            color: var(--text-muted);
            padding: 9px 18px;
            border-radius: var(--radius-md);
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
        }

        .btn-cancel-modal:hover {
            background: #f1f5f9;
            color: var(--brand-dark);
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideUp {
            from { transform: translateY(20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .empty-state {
            padding: 50px 20px;
            text-align: center;
        }

        .empty-icon {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: #fef3c7;
            color: #d97706;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            margin-bottom: 16px;
        }
    </style>
</head>
<body class="dashboard-body">
    <?php $this->load->view('institution/includes/sidebar'); ?>
    <div class="main-wrapper">
        <?php $this->load->view('institution/includes/header'); ?>
        <main class="content-container">

            <!-- Top Header -->
            <div class="page-header-wrap">
                <div>
                    <h1 class="page-title">
                        <i class="fa-solid fa-graduation-cap" style="color: #f59e0b;"></i>
                        Classes & Sections Management
                    </h1>
                    <p class="page-subtitle">Configure academic grade classes, define section groups, and manage enrollment capacities.</p>
                </div>
                <div class="header-actions">
                    <button type="button" class="btn-add-class" onclick="openClassModal()">
                        <i class="fa-solid fa-plus-circle"></i> Add New Class
                    </button>
                    <button type="button" class="btn-add-section" onclick="openSectionModal()">
                        <i class="fa-solid fa-code-branch"></i> Add Section
                    </button>
                </div>
            </div>

            <!-- Flash Notifications -->
            <?php if (!empty($success)): ?>
                <div style="background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; padding: 14px 20px; border-radius: var(--radius-md); margin-bottom: 22px; font-weight: 700; display: flex; align-items: center; gap: 10px; box-shadow: 0 2px 8px rgba(16, 185, 129, 0.1);">
                    <i class="fa-solid fa-circle-check" style="font-size: 18px; color: #10b981;"></i>
                    <span><?php echo html_escape($success); ?></span>
                </div>
            <?php endif; ?>

            <?php if (!empty($error)): ?>
                <div style="background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; padding: 14px 20px; border-radius: var(--radius-md); margin-bottom: 22px; font-weight: 700; display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-triangle-exclamation" style="font-size: 18px; color: #ef4444;"></i>
                    <span><?php echo html_escape($error); ?></span>
                </div>
            <?php endif; ?>

            <!-- Calculated KPI Metrics -->
            <?php
            $total_classes = !empty($classes) ? count($classes) : 0;
            $total_sections = 0;
            $total_capacity = 0;
            if (!empty($sections_by_class)) {
                foreach ($sections_by_class as $secs) {
                    $total_sections += count($secs);
                    foreach ($secs as $s) {
                        $total_capacity += intval($s->capacity);
                    }
                }
            }
            $avg_capacity = $total_sections > 0 ? round($total_capacity / $total_sections) : 0;
            ?>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon stat-icon-amber">
                        <i class="fa-solid fa-school"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo number_format($total_classes); ?></div>
                        <div class="stat-label">Total Classes</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-emerald">
                        <i class="fa-solid fa-layer-group"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo number_format($total_sections); ?></div>
                        <div class="stat-label">Total Active Sections</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-blue">
                        <i class="fa-solid fa-users-rectangle"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo number_format($total_capacity); ?></div>
                        <div class="stat-label">Total Student Capacity</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-purple">
                        <i class="fa-solid fa-chart-pie"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo number_format($avg_capacity); ?></div>
                        <div class="stat-label">Avg Seats / Section</div>
                    </div>
                </div>
            </div>



            <!-- Overview Table Card -->
            <div class="content-card">
                <div class="content-card-header">
                    <div class="card-title-group">
                        <h3>
                            <i class="fa-solid fa-list-check" style="color: #f59e0b;"></i>
                            Configured Classes & Associated Sections
                        </h3>
                        <p>Real-time class grade list with active sections and enrollment capacities</p>
                    </div>
                    <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                        <form action="<?php echo site_url('institution/academic_classes'); ?>" method="POST" id="bulkDeleteClassesForm" style="display:none; align-items:center; gap:8px;" onsubmit="return confirm('Delete all selected classes and their associated sections? This action cannot be undone.');">
                            <input type="hidden" name="action" value="bulk_delete_classes">
                            <div id="bulkClassIdsContainer"></div>
                            <span id="bulkClassCount" style="font-size:12px; font-weight:700; color:#dc2626;">0 selected</span>
                            <button type="submit" style="background:#dc2626; color:#fff; border:none; padding:8px 14px; border-radius:var(--radius-md); font-size:12.5px; font-weight:700; cursor:pointer; display:inline-flex; align-items:center; gap:6px;">
                                <i class="fa-regular fa-trash-can"></i> Delete Selected
                            </button>
                        </form>
                        <div class="search-box-wrap">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="text" id="classSearchInput" class="search-input" placeholder="Search class or section..." onkeyup="filterClasses()">
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="classes-table no-auto-enhance" id="classesTable">
                        <thead>
                            <tr>
                                <th style="width: 44px; text-align: center;">
                                    <input type="checkbox" id="selectAllClasses" onchange="toggleSelectAllClasses(this)" style="width:15px; height:15px; cursor:pointer;">
                                </th>
                                <th style="width: 50px; text-align: center;">#</th>
                                <th style="width: 260px;">Class Name</th>
                                <th style="width: 110px; text-align: center;">Numeric Code</th>
                                <th>Assigned Sections & Seats</th>
                                <th style="width: 140px; text-align: right;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($classes)): ?>
                                <?php foreach ($classes as $idx => $cls): ?>
                                    <tr class="class-row-item" data-name="<?php echo strtolower(html_escape($cls->name . ' ' . ($cls->numeric_name ?? ''))); ?>">
                                        <td style="text-align: center;">
                                            <input type="checkbox" class="class-row-check" value="<?php echo $cls->id; ?>" onchange="updateBulkClassBar()" style="width:15px; height:15px; cursor:pointer;">
                                        </td>
                                        <td style="text-align: center; color: #94a3b8; font-weight: 700;">
                                            <?php echo $idx + 1; ?>
                                        </td>
                                        <td>
                                            <div class="class-name-container">
                                                <div class="class-badge-icon">
                                                    <i class="fa-solid fa-graduation-cap"></i>
                                                </div>
                                                <div>
                                                    <div class="class-title-text"><?php echo html_escape((string)($cls->name ?? '')); ?></div>
                                                    <?php if (!empty($cls->note)): ?>
                                                        <div class="class-note-text"><i class="fa-regular fa-note-sticky"></i> <?php echo html_escape((string)($cls->note ?? '')); ?></div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </td>
                                        <td style="text-align: center;">
                                            <span class="numeric-pill">
                                                <?php echo html_escape($cls->numeric_name !== null && $cls->numeric_name !== '' ? $cls->numeric_name : '-'); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="section-tags-wrapper">
                                                <?php 
                                                $secs = isset($sections_by_class[$cls->id]) ? $sections_by_class[$cls->id] : array();
                                                if (!empty($secs)):
                                                    foreach ($secs as $sec):
                                                        $sec_cnt = intval($section_student_counts[$sec->id] ?? 0);
                                                        $sec_cap = max(1, intval($sec->capacity ?? 50));
                                                        $sec_pct = round(($sec_cnt / $sec_cap) * 100);
                                                        $cap_style = ($sec_pct >= 100) ? 'background:#fef2f2; color:#dc2626; border:1px solid #fecaca;' : (($sec_pct >= 80) ? 'background:#fffbeb; color:#b45309; border:1px solid #fde68a;' : '');
                                                ?>
                                                    <div class="section-pill-card" title="Enrolled: <?php echo $sec_cnt; ?> / Capacity: <?php echo $sec_cap; ?> (<?php echo $sec_pct; ?>%)">
                                                        <i class="fa-solid fa-tag" style="font-size: 11px; opacity: 0.8;"></i>
                                                        <span><?php echo html_escape((string)($sec->name ?? '')); ?></span>
                                                        <span class="capacity-pill" style="<?php echo $cap_style; ?>"><?php echo $sec_cnt; ?>/<?php echo $sec_cap; ?> seats<?php echo ($sec_pct >= 100) ? ' ⚠ Full' : (($sec_pct >= 80) ? ' ⚠' : ''); ?></span>
                                                        <form action="<?php echo site_url('institution/academic_classes'); ?>" method="POST" style="display:inline; margin:0;" onsubmit='return confirm(<?php echo htmlspecialchars(json_encode("Are you sure you want to delete section '" . ($sec->name ?? '') . "'?"), ENT_QUOTES, "UTF-8"); ?>);'>
                                                            <input type="hidden" name="action" value="delete_section">
                                                            <input type="hidden" name="id" value="<?php echo $sec->id; ?>">
                                                            <button type="submit" class="btn-section-del" title="Remove section">
                                                                <i class="fa-solid fa-xmark"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                <?php 
                                                    endforeach;
                                                else:
                                                ?>
                                                    <span style="color: #94a3b8; font-size: 13px; font-style: italic; margin-right: 8px;">
                                                        No sections assigned
                                                    </span>
                                                <?php endif; ?>
                                                <button type="button" class="quick-sec-add-btn" onclick="openSectionModal(<?php echo $cls->id; ?>, '<?php echo html_escape(addslashes($cls->name)); ?>')">
                                                    <i class="fa-solid fa-plus"></i> Add Section
                                                </button>
                                            </div>
                                        </td>
                                        <td style="text-align: right;">
                                            <div style="display: inline-flex; align-items: center; gap: 6px; flex-wrap: nowrap;">
                                                <button type="button" onclick="openCloneClassModal(<?php echo intval($cls->id); ?>, '<?php echo html_escape(addslashes($cls->name)); ?>')" title="Clone Class (with sections &amp; subjects)" style="background:#eff6ff; color:#1d4ed8; border:1px solid #bfdbfe; padding:7px 10px; border-radius:var(--radius-md); font-size:12px; font-weight:700; cursor:pointer; display:inline-flex; align-items:center; gap:4px;">
                                                    <i class="fa-solid fa-copy"></i> Clone
                                                </button>
                                                <button type="button" class="btn-class-edit" onclick='openEditClassModal(<?php echo json_encode($cls, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP); ?>)' style="background: #f8fafc; color: #475569; border: 1px solid #cbd5e1; padding: 7px 12px; border-radius: var(--radius-md); font-size: 12.5px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 5px; transition: all 0.2s;">
                                                    <i class="fa-solid fa-pen-to-square" style="color: #f59e0b;"></i> Edit
                                                </button>

                                                <form action="<?php echo site_url('institution/academic_classes'); ?>" method="POST" style="display:inline;" onsubmit='return confirm(<?php echo htmlspecialchars(json_encode("Are you sure you want to delete '" . ($cls->name ?? '') . "' and all associated sections? This action cannot be undone."), ENT_QUOTES, "UTF-8"); ?>);'>
                                                    <input type="hidden" name="action" value="delete_class">
                                                    <input type="hidden" name="id" value="<?php echo $cls->id; ?>">
                                                    <button type="submit" class="btn-class-delete">
                                                        <i class="fa-regular fa-trash-can"></i> Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6">
                                        <div class="empty-state">
                                            <div class="empty-icon">
                                                <i class="fa-solid fa-school-circle-xmark"></i>
                                            </div>
                                            <h4 style="font-size: 16px; font-weight: 800; color: #1e293b; margin: 0 0 6px 0;">No Classes Configured Yet</h4>
                                            <p style="font-size: 13px; color: #64748b; margin: 0 0 16px 0;">Start by adding your first academic class grade above.</p>
                                            <button type="button" class="btn-add-class" onclick="openClassModal()">
                                                <i class="fa-solid fa-plus"></i> Add First Class
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>

    <!-- Modal: Add New Class -->
    <div class="modal-overlay" id="modalClass">
        <div class="modal-box">
            <div class="modal-header-custom">
                <h3 class="modal-title-custom">
                    <i class="fa-solid fa-plus-circle" style="color: #f59e0b;"></i>
                    Add New Academic Class
                </h3>
                <button type="button" class="modal-close-btn" onclick="closeClassModal()">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <form action="<?php echo site_url('institution/academic_classes'); ?>" method="POST">
                <input type="hidden" name="action" value="add_class">
                <div class="modal-body-custom">
                    <div style="margin-bottom: 16px;">
                        <label class="form-label">Class Name *</label>
                        <input type="text" name="name" class="form-control-custom" required placeholder="e.g. Class 10, Class 9, KG, Nursery">
                    </div>
                    <div style="margin-bottom: 16px;">
                        <label class="form-label">Numeric Equivalent / Code</label>
                        <input type="number" name="numeric_name" class="form-control-custom" placeholder="e.g. 10 (used for sorting and level comparisons)">
                    </div>
                    <div style="margin-bottom: 6px;">
                        <label class="form-label">Description / Remarks</label>
                        <input type="text" name="note" class="form-control-custom" placeholder="Optional short note or description...">
                    </div>
                </div>
                <div class="modal-footer-custom">
                    <button type="button" class="btn-cancel-modal" onclick="closeClassModal()">Cancel</button>
                    <button type="submit" class="btn-add-class">
                        <i class="fa-solid fa-check"></i> Create Class
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal: Add New Section -->
    <div class="modal-overlay" id="modalSection">
        <div class="modal-box">
            <div class="modal-header-custom">
                <h3 class="modal-title-custom">
                    <i class="fa-solid fa-code-branch" style="color: #10b981;"></i>
                    Add Section Division
                </h3>
                <button type="button" class="modal-close-btn" onclick="closeSectionModal()">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <form action="<?php echo site_url('institution/academic_classes'); ?>" method="POST">
                <input type="hidden" name="action" value="add_section">
                <div class="modal-body-custom">
                    <div style="margin-bottom: 16px;">
                        <label class="form-label">Select Class *</label>
                        <select name="class_id" id="modalSectionClassSelect" class="form-control-custom" required>
                            <option value="">-- Choose Class --</option>
                            <?php if (!empty($classes)): ?>
                                <?php foreach ($classes as $c): ?>
                                    <option value="<?php echo $c->id; ?>"><?php echo html_escape((string)($c->name ?? '')); ?> (<?php echo html_escape($c->numeric_name ?: 'N/A'); ?>)</option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 14px; margin-bottom: 6px;">
                        <div>
                            <label class="form-label">Section Name(s) * <span style="font-weight:500; color:#64748b;">(comma-separated for bulk, e.g. A, B, C)</span></label>
                            <input type="text" name="name" class="form-control-custom" required placeholder="e.g. A, B, C">
                        </div>
                        <div>
                            <label class="form-label">Capacity (Seats)</label>
                            <input type="number" name="capacity" class="form-control-custom" value="50" min="1">
                        </div>
                    </div>
                </div>
                <div class="modal-footer-custom">
                    <button type="button" class="btn-cancel-modal" onclick="closeSectionModal()">Cancel</button>
                    <button type="submit" class="btn-add-section">
                        <i class="fa-solid fa-check"></i> Create Section
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal: Edit Academic Class -->
    <div class="modal-overlay" id="modalEditClass">
        <div class="modal-box">
            <div class="modal-header-custom">
                <h3 class="modal-title-custom">
                    <i class="fa-solid fa-pen-to-square" style="color: #f59e0b;"></i>
                    Edit Academic Class
                </h3>
                <button type="button" class="modal-close-btn" onclick="closeEditClassModal()">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <form action="<?php echo site_url('institution/academic_classes'); ?>" method="POST">
                <input type="hidden" name="action" value="edit_class">
                <input type="hidden" name="id" id="edit_class_id" value="">
                <div class="modal-body-custom">
                    <div style="margin-bottom: 16px;">
                        <label class="form-label">Class Name *</label>
                        <input type="text" name="name" id="edit_class_name" class="form-control-custom" required>
                    </div>
                    <div style="margin-bottom: 16px;">
                        <label class="form-label">Numeric Equivalent / Code</label>
                        <input type="number" name="numeric_name" id="edit_class_numeric_name" class="form-control-custom">
                    </div>
                    <div style="margin-bottom: 6px;">
                        <label class="form-label">Description / Remarks</label>
                        <input type="text" name="note" id="edit_class_note" class="form-control-custom">
                    </div>
                </div>
                <div class="modal-footer-custom">
                    <button type="button" class="btn-cancel-modal" onclick="closeEditClassModal()">Cancel</button>
                    <button type="submit" class="btn-add-class">
                        <i class="fa-solid fa-check"></i> Update Class
                    </button>
                </div>
            </form>
        </div>
    </div>

    <?php $this->load->view('institution/includes/footer'); ?>

    <script>
        function openClassModal() {
            document.getElementById('modalClass').classList.add('active');
        }

        function closeClassModal() {
            document.getElementById('modalClass').classList.remove('active');
        }

        function openEditClassModal(cls) {
            document.getElementById('edit_class_id').value = cls.id;
            document.getElementById('edit_class_name').value = cls.name || '';
            document.getElementById('edit_class_numeric_name').value = cls.numeric_name || '';
            document.getElementById('edit_class_note').value = cls.note || '';
            document.getElementById('modalEditClass').classList.add('active');
        }

        function closeEditClassModal() {
            document.getElementById('modalEditClass').classList.remove('active');
        }

        function openSectionModal(classId = null, className = '') {
            if (classId) {
                const select = document.getElementById('modalSectionClassSelect');
                if (select) {
                    select.value = classId;
                }
            }
            document.getElementById('modalSection').classList.add('active');
        }

        function closeSectionModal() {
            document.getElementById('modalSection').classList.remove('active');
        }

        // Close on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeClassModal();
                closeEditClassModal();
                closeSectionModal();
            }
        });

        // Close modal on clicking backdrop
        window.addEventListener('click', function(e) {
            const mc = document.getElementById('modalClass');
            const mec = document.getElementById('modalEditClass');
            const ms = document.getElementById('modalSection');
            if (e.target === mc) closeClassModal();
            if (e.target === mec) closeEditClassModal();
            if (e.target === ms) closeSectionModal();
        });

        // Client-side search filter
        function filterClasses() {
            const query = document.getElementById('classSearchInput').value.toLowerCase().trim();
            const rows = document.querySelectorAll('#classesTable tbody tr.class-row-item');
            
            rows.forEach(row => {
                const text = row.innerText.toLowerCase();
                if (text.includes(query)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        function toggleSelectAllClasses(master) {
            document.querySelectorAll('.class-row-check').forEach(cb => { cb.checked = master.checked; });
            updateBulkClassBar();
        }

        function updateBulkClassBar() {
            const checks = Array.from(document.querySelectorAll('.class-row-check:checked'));
            const form = document.getElementById('bulkDeleteClassesForm');
            const box = document.getElementById('bulkClassIdsContainer');
            const cnt = document.getElementById('bulkClassCount');
            const all = document.querySelectorAll('.class-row-check');
            const master = document.getElementById('selectAllClasses');
            if (master && all.length > 0) master.checked = (checks.length === all.length);
            box.innerHTML = '';
            checks.forEach(cb => {
                const inp = document.createElement('input');
                inp.type = 'hidden';
                inp.name = 'ids[]';
                inp.value = cb.value;
                box.appendChild(inp);
            });
            cnt.textContent = checks.length + ' selected';
            form.style.display = checks.length > 0 ? 'inline-flex' : 'none';
        }
    </script>
    <!-- Modal: Clone Class (with Sections & Subjects) -->
    <div class="modal-overlay" id="modalCloneClass">
        <div class="modal-box">
            <div class="modal-header-custom">
                <h3 class="modal-title-custom"><i class="fa-solid fa-copy" style="color:#2563eb;"></i> Clone Class (with Sections &amp; Subjects)</h3>
                <button type="button" class="modal-close-btn" onclick="document.getElementById('modalCloneClass').classList.remove('active')"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <form action="<?php echo site_url('institution/academic_classes'); ?>" method="POST">
                <input type="hidden" name="action" value="clone_class">
                <input type="hidden" name="source_class_id" id="clone_source_id" value="">
                <div class="modal-body-custom">
                    <div id="cloneSourceLabel" style="margin-bottom:14px; font-size:13px; font-weight:700; color:#1e40af; background:#eff6ff; padding:9px 12px; border-radius:8px;"></div>
                    <div style="margin-bottom:14px;">
                        <label class="form-label">New Class Name *</label>
                        <input type="text" name="new_name" required class="form-control-custom" placeholder="e.g. Class Six">
                    </div>
                    <div>
                        <label class="form-label">Numeric Code</label>
                        <input type="number" name="new_numeric_name" class="form-control-custom" placeholder="e.g. 6">
                    </div>
                </div>
                <div class="modal-footer-custom">
                    <button type="button" class="btn-cancel-modal" onclick="document.getElementById('modalCloneClass').classList.remove('active')">Cancel</button>
                    <button type="submit" class="btn-add-class"><i class="fa-solid fa-copy"></i> Clone Now</button>
                </div>
            </form>
        </div>
    </div>
    <script>
        function openCloneClassModal(id, name) {
            document.getElementById('clone_source_id').value = id;
            document.getElementById('cloneSourceLabel').textContent = 'Cloning sections & subjects from: ' + name;
            document.getElementById('modalCloneClass').classList.add('active');
        }
    </script>
</body>
</html>
