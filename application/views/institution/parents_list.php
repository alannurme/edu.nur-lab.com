<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Parents List', 'institution' => $institution)); ?>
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
            text-decoration: none;
        }

        .btn-top-add:hover {
            transform: translateY(-1.5px);
            box-shadow: 0 6px 18px rgba(245, 158, 11, 0.38);
            color: #ffffff;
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
        .stat-icon-red { background: #fef2f2; color: #dc2626; }
        .stat-icon-purple { background: #f5f3ff; color: #7c3aed; }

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

        /* Search & Filter Toolbar */
        .filter-panel-card {
            background: var(--card-bg);
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-soft);
            padding: 16px 20px;
            box-shadow: var(--shadow-card);
            margin-bottom: 24px;
        }

        .search-form {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .search-input-wrap {
            position: relative;
            flex: 1 1 300px;
        }

        .search-input-wrap i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 14px;
        }

        .search-input {
            width: 100%;
            padding: 10px 14px 10px 40px;
            border: 1.5px solid var(--border-soft);
            border-radius: var(--radius-md);
            font-size: 13.5px;
            color: var(--text-heading);
            outline: none;
            transition: all 0.2s;
            box-sizing: border-box;
            background: #f8fafc;
        }

        .search-input:focus {
            background: #ffffff;
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
        }

        .btn-filter {
            background: #0f172a;
            color: #ffffff;
            border: none;
            padding: 10px 20px;
            border-radius: var(--radius-md);
            font-weight: 700;
            font-size: 13px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            transition: all 0.2s;
        }

        .btn-filter:hover {
            background: #1e293b;
        }

        .btn-reset {
            background: #f1f5f9;
            color: #475569;
            border: 1px solid var(--border-soft);
            padding: 9.5px 16px;
            border-radius: var(--radius-md);
            font-weight: 700;
            font-size: 13px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s;
        }

        .btn-reset:hover {
            background: #e2e8f0;
            color: #1e293b;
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

        .custom-parents-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            text-align: left;
        }

        .custom-parents-table thead th {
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

        .custom-parents-table tbody tr {
            border-bottom: 1px solid #f1f5f9;
            transition: background 0.15s;
        }

        .custom-parents-table tbody tr:hover {
            background: #f8fafc;
        }

        .custom-parents-table tbody td {
            padding: 14px 18px;
            vertical-align: middle;
            color: var(--text-body);
        }

        .parent-avatar {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: #fffbeb;
            border: 1px solid #fde68a;
            color: #d97706;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 14px;
            flex-shrink: 0;
        }

        .badge-code {
            font-family: monospace;
            font-weight: 800;
            color: #d97706;
            background: #fffbeb;
            padding: 3px 9px;
            border-radius: 6px;
            font-size: 11.5px;
            border: 1px solid #fde68a;
            display: inline-block;
        }

        .badge-status {
            padding: 3.5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .badge-active { background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; }
        .badge-deactivated { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; }

        /* Action Buttons */
        .btn-action-view {
            background: #eff6ff;
            color: #2563eb;
            border: 1px solid #bfdbfe;
            padding: 5.5px 11px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-action-view:hover {
            background: #2563eb;
            color: #ffffff;
            transform: translateY(-1px);
        }

        .btn-action-edit {
            background: #fffbeb;
            color: #b45309;
            border: 1px solid #fde68a;
            padding: 5.5px 11px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-action-edit:hover {
            background: #f59e0b;
            color: #ffffff;
            border-color: #f59e0b;
            transform: translateY(-1px);
        }

        .btn-action-cred {
            background: #f5f3ff;
            color: #7c3aed;
            border: 1px solid #ddd6fe;
            padding: 5.5px 11px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-action-cred:hover {
            background: #7c3aed;
            color: #ffffff;
            border-color: #7c3aed;
            transform: translateY(-1px);
        }

        .btn-action-del {
            background: #fff1f2;
            color: #e11d48;
            border: 1px solid #fecdd3;
            padding: 5.5px 9px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-action-del:hover {
            background: #e11d48;
            color: #ffffff;
            transform: translateY(-1px);
        }

        /* Modal Dialogs */
        .modal {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.65);
            backdrop-filter: blur(4px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            padding: 16px;
            opacity: 0;
            visibility: hidden;
            transition: all 0.25s ease;
        }

        .modal.active {
            opacity: 1;
            visibility: visible;
        }

        .modal-content {
            background: #ffffff;
            border-radius: 16px;
            width: 100%;
            max-width: 620px;
            box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.25);
            transform: scale(0.96);
            transition: all 0.25s ease;
            max-height: 90vh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .modal.active .modal-content {
            transform: scale(1);
        }

        .modal-header {
            padding: 18px 22px;
            border-bottom: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #ffffff;
        }

        .modal-body {
            padding: 20px 22px;
            overflow-y: auto;
        }

        .modal-footer {
            padding: 14px 22px;
            border-top: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            background: #f8fafc;
        }

        .form-label {
            font-size: 12px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 5px;
            display: block;
        }

        .form-input {
            width: 100%;
            border: 1.5px solid #cbd5e1;
            border-radius: 8px;
            padding: 9px 12px;
            font-size: 13.5px;
            color: #0f172a;
            outline: none;
            transition: all 0.2s;
            box-sizing: border-box;
        }

        .form-input:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
        }

        .alert-box {
            padding: 14px 18px;
            border-radius: var(--radius-md);
            font-size: 13.5px;
            font-weight: 600;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .alert-success { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }

        /* Modern Centered Empty State Styling */
        .empty-state {
            text-align: center;
            padding: 65px 24px 75px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: #ffffff;
        }

        .empty-state i {
            font-size: 56px;
            color: #cbd5e1;
            margin-bottom: 18px;
            display: inline-block;
            line-height: 1;
            opacity: 0.85;
            transition: transform 0.25s ease;
        }

        .empty-state:hover i {
            transform: scale(1.08);
            color: #94a3b8;
        }

        .empty-state h3 {
            font-size: 18px !important;
            font-weight: 800 !important;
            color: #1e293b !important;
            margin: 0 0 6px 0 !important;
            letter-spacing: -0.2px;
        }

        .empty-state p {
            font-size: 13.5px !important;
            color: #64748b !important;
            margin: 0 0 10px 0 !important;
            max-width: 420px;
            line-height: 1.5;
        }

        /* Premium Modern Toast Notification */
        .toast-notify {
            position: fixed;
            top: 28px;
            right: 28px;
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);
            color: #ffffff;
            padding: 14px 20px;
            border-radius: 12px;
            font-size: 13.5px;
            font-weight: 600;
            box-shadow: 0 16px 36px -8px rgba(15, 23, 42, 0.4), 0 0 0 1px rgba(255, 255, 255, 0.1);
            z-index: 999999;
            display: none;
            align-items: center;
            gap: 12px;
            backdrop-filter: blur(10px);
            transform: translateY(-15px);
            opacity: 0;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .toast-notify.show {
            display: flex;
            transform: translateY(0);
            opacity: 1;
        }
        .toast-notify-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: rgba(16, 185, 129, 0.2);
            color: #10b981;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            flex-shrink: 0;
        }
        .toast-notify-content {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }
        .toast-notify-title {
            font-size: 13px;
            font-weight: 800;
            color: #f8fafc;
        }
        .toast-notify-body {
            font-size: 12px;
            color: #cbd5e1;
            font-family: monospace;
            background: rgba(255, 255, 255, 0.08);
            padding: 2px 6px;
            border-radius: 4px;
            display: inline-block;
            margin-top: 2px;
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
                            <i class="fa-solid fa-user-group" style="color: #f59e0b;"></i>
                            <span>Parents & Guardians Directory</span>
                        </h1>
                        <p class="page-subtitle">
                            Manage student parent records, contact details and login credentials for <strong><?php echo htmlspecialchars(!empty($institution->school_name) ? $institution->school_name : ($institution->branch_name ?: 'Branch')); ?></strong>
                        </p>
                    </div>
                    <div style="display: flex; gap: 10px; align-items: center;">
                        <button type="button" onclick="document.getElementById('mergeParentsModal').style.display='flex'" class="btn-top-add" style="background:#ffffff; color:#1e293b; border:1px solid #cbd5e1; box-shadow:none;">
                            <i class="fa-solid fa-code-merge" style="color:#f59e0b;"></i> Merge Guardians
                        </button>
                        <a href="<?php echo site_url('institution/parent_add'); ?>" class="btn-top-add">
                            <i class="fa-solid fa-plus"></i> Add New Parent
                        </a>
                    </div>
                </div>

                <!-- Alert Messages -->
                <?php if (!empty($success)): ?>
                    <div class="alert-box alert-success">
                        <i class="fa-solid fa-circle-check" style="font-size: 16px; color: #059669;"></i>
                        <span><?php echo htmlspecialchars($success); ?></span>
                    </div>
                <?php endif; ?>

                <?php
                $total_parents = count($parents);
                $active_parents = 0;
                $deactivated_parents = 0;
                foreach ($parents as $p) {
                    if (($p->login_status ?? '') === 'deactivated') {
                        $deactivated_parents++;
                    } else {
                        $active_parents++;
                    }
                }
                ?>

                <!-- KPI Metric Stats -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon stat-icon-amber">
                            <i class="fa-solid fa-users"></i>
                        </div>
                        <div>
                            <div class="stat-value"><?php echo $total_parents; ?></div>
                            <div class="stat-label">Total Parents</div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon stat-icon-emerald">
                            <i class="fa-solid fa-user-check"></i>
                        </div>
                        <div>
                            <div class="stat-value"><?php echo $active_parents; ?></div>
                            <div class="stat-label">Active Portal Access</div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon stat-icon-red">
                            <i class="fa-solid fa-user-slash"></i>
                        </div>
                        <div>
                            <div class="stat-value"><?php echo $deactivated_parents; ?></div>
                            <div class="stat-label">Deactivated / Suspended</div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon stat-icon-purple">
                            <i class="fa-solid fa-id-card"></i>
                        </div>
                        <div>
                            <div class="stat-value"><?php echo $total_parents; ?></div>
                            <div class="stat-label">Enrolled Guardians</div>
                        </div>
                    </div>
                </div>

                <!-- Filter & Search Toolbar -->
                <div class="filter-panel-card">
                    <form action="<?php echo site_url('institution/parents_list'); ?>" method="GET" class="search-form">
                        <div class="search-input-wrap">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="text" name="q" value="<?php echo htmlspecialchars($keyword ?? ''); ?>" 
                                   placeholder="Search by Father name, Mother name, Guardian, Phone, Parent ID or Username..." 
                                   class="search-input">
                        </div>
                        <button type="submit" class="btn-filter">
                            <i class="fa-solid fa-filter"></i> Search Records
                        </button>
                        <?php if (!empty($keyword)): ?>
                            <a href="<?php echo site_url('institution/parents_list'); ?>" class="btn-reset">
                                <i class="fa-solid fa-xmark"></i> Clear Search
                            </a>
                        <?php endif; ?>
                    </form>
                </div>

                <!-- Table Card -->
                <div class="table-card">
                    <div class="table-card-header">
                        <div style="font-weight: 800; font-size: 15px; color: #0f172a; display: flex; align-items: center; gap: 10px;">
                            <span>Parents Directory Records</span>
                            <span style="font-size: 12px; background: #f1f5f9; color: #475569; padding: 2px 10px; border-radius: 12px; font-weight: 800;">
                                <?php echo count($parents); ?> found
                            </span>
                        </div>
                        <div style="font-size: 12.5px; color: #64748b;">
                            Showing results registered in this branch
                        </div>
                    </div>

                    <?php if (empty($parents)): ?>
                        <div class="empty-state">
                            <i class="fa-solid fa-user-slash"></i>
                            <h3 style="font-size: 16px; font-weight: 800; color: #334155;">No Parent Records Found</h3>
                            <p style="font-size: 13px; color: #64748b; margin-top: 4px;">No parent records match your search or filter criteria.</p>
                            <?php if (!empty($keyword)): ?>
                                <a href="<?php echo site_url('institution/parents_list'); ?>" class="btn-reset" style="margin-top: 10px; display: inline-flex;">
                                    <i class="fa-solid fa-rotate-left"></i> Reset Filters
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <div style="overflow-x: auto;">
                            <table class="custom-parents-table">
                                <thead>
                                    <tr>
                                        <th>Parent / Guardian</th>
                                        <th>Enrolled Student(s)</th>
                                        <th>Primary Contact</th>
                                        <th>Family (Father & Mother)</th>
                                        <th>Address / Area</th>
                                        <th>Portal Access</th>
                                        <th style="text-align: right;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($parents as $p): ?>
                                        <?php
                                        $primary_phone = $p->guardian_phone ?: ($p->father_phone ?: ($p->mother_phone ?? ''));
                                        $clean_phone = preg_replace('/[^0-9]/', '', $primary_phone);
                                        $wa_phone = '';
                                        if (strlen($clean_phone) === 11 && substr($clean_phone, 0, 1) === '0') {
                                            $wa_phone = '88' . $clean_phone;
                                        } elseif (!empty($clean_phone)) {
                                            $wa_phone = $clean_phone;
                                        }

                                        $address = trim($p->guardian_address ?? '');
                                        $city    = trim($p->guardian_city ?? '');
                                        $loc     = $city ?: $address;
                                        if (!empty($address) && !empty($city) && strpos($address, $city) === false) {
                                            $loc = $address . ', ' . $city;
                                        }
                                        ?>
                                        <tr>
                                            <td>
                                                <div style="display: flex; align-items: center; gap: 12px;">
                                                    <div class="parent-avatar">
                                                        <span><?php echo strtoupper(substr($p->father_name ?? ($p->guardian_name ?? 'P'), 0, 1)); ?></span>
                                                    </div>
                                                    <div>
                                                        <div style="font-weight: 800; color: #0f172a; font-size: 13.5px; display: flex; align-items: center; gap: 6px;">
                                                            <span><?php echo htmlspecialchars($p->father_name ?: ($p->guardian_name ?: 'Unnamed Parent')); ?></span>
                                                            <?php if (!empty($p->guardian_relation)): ?>
                                                                <span style="font-size: 10.5px; font-weight: 700; color: #64748b; background: #f1f5f9; padding: 1px 6px; border-radius: 4px;">
                                                                    <?php echo htmlspecialchars((string)($p->guardian_relation ?? '')); ?>
                                                                </span>
                                                            <?php endif; ?>
                                                        </div>
                                                        <div style="margin-top: 3px; display: flex; align-items: center; gap: 8px;">
                                                            <span class="badge-code">
                                                                <?php echo htmlspecialchars($p->parent_code ?: ('PRNT-'.$p->id)); ?>
                                                            </span>
                                                            <span style="font-size: 11px; color: #64748b; font-family: monospace;">
                                                                <i class="fa-solid fa-user" style="font-size: 9.5px;"></i> <?php echo htmlspecialchars(!empty($p->username) ? $p->username : ('prnt_' . $p->id)); ?>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                <?php if (!empty($p->children)): ?>
                                                    <?php $has_multi_children = count($p->children) > 1; ?>
                                                    <div style="display: flex; flex-direction: column; gap: 4px;">
                                                        <?php foreach ($p->children as $ch): ?>
                                                            <div style="display:inline-flex; align-items:center; gap:5px; flex-wrap:wrap;">
                                                                <a href="<?php echo site_url('institution/student_view/' . $ch->id); ?>" 
                                                                   style="display: inline-flex; align-items: center; gap: 6px; background: #eff6ff; border: 1px solid #bfdbfe; color: #1d4ed8; padding: 3px 8px; border-radius: 6px; font-size: 12px; font-weight: 700; text-decoration: none; width: fit-content;"
                                                                   title="Click to view student profile">
                                                                    <i class="fa-solid fa-graduation-cap" style="font-size: 11px;"></i>
                                                                    <span><?php echo htmlspecialchars(trim($ch->first_name . ' ' . $ch->last_name)); ?></span>
                                                                    <span style="color: #64748b; font-weight: 600; font-size: 11px;">
                                                                        (<?php echo htmlspecialchars($ch->class_name ?: 'Class'); ?><?php echo !empty($ch->roll_no) ? ' • Roll: '.$ch->roll_no : ''; ?>)
                                                                    </span>
                                                                </a>
                                                                <?php if ($has_multi_children): ?>
                                                                    <form method="POST" action="<?php echo site_url('institution/parents_list'); ?>" style="display:inline; margin:0;" onsubmit="return confirm('Split this student into a new separate guardian record?');">
                                                                        <input type="hidden" name="action" value="split_child">
                                                                        <input type="hidden" name="student_id" value="<?php echo intval($ch->id); ?>">
                                                                        <input type="hidden" name="from_parent_id" value="<?php echo intval($p->id); ?>">
                                                                        <button type="submit" title="Split into separate guardian" style="background:#fff7ed; color:#c2410c; border:1px solid #fed7aa; border-radius:5px; padding:2px 6px; font-size:10.5px; font-weight:700; cursor:pointer;">
                                                                            <i class="fa-solid fa-code-branch"></i> Split
                                                                        </button>
                                                                    </form>
                                                                <?php endif; ?>
                                                            </div>
                                                        <?php endforeach; ?>
                                                    </div>
                                                <?php else: ?>
                                                    <span style="font-size: 11.5px; color: #94a3b8; font-style: italic;">No student linked</span>
                                                <?php endif; ?>
                                            </td>

                                            <td>
                                                <?php if (!empty($primary_phone)): ?>
                                                    <div style="display: flex; align-items: center; gap: 8px;">
                                                        <a href="tel:<?php echo htmlspecialchars($primary_phone); ?>" style="font-weight: 700; color: #2563eb; font-size: 13px; text-decoration: none; display: inline-flex; align-items: center; gap: 5px;">
                                                            <i class="fa-solid fa-phone" style="font-size: 11px;"></i>
                                                            <span><?php echo htmlspecialchars($primary_phone); ?></span>
                                                        </a>
                                                        <button type="button" onclick="copyContactPhone('<?php echo htmlspecialchars($primary_phone); ?>')" title="Copy Phone Number" style="background: none; border: none; color: #94a3b8; cursor: pointer; padding: 2px 4px; font-size: 12px; transition: color 0.15s;" onmouseover="this.style.color='#2563eb'" onmouseout="this.style.color='#94a3b8'">
                                                            <i class="fa-solid fa-copy"></i>
                                                        </button>
                                                        <?php if (!empty($wa_phone)): ?>
                                                            <a href="https://wa.me/<?php echo $wa_phone; ?>" target="_blank" rel="noopener noreferrer" title="Chat on WhatsApp" style="color: #10b981; font-size: 13px; text-decoration: none; display: inline-flex; align-items: center;">
                                                                <i class="fa-brands fa-whatsapp"></i>
                                                            </a>
                                                        <?php endif; ?>
                                                    </div>
                                                    <?php if (!empty($p->mother_phone) && $p->mother_phone !== $primary_phone): ?>
                                                        <div style="font-size: 11px; color: #64748b; margin-top: 3px;">
                                                            <span style="font-weight: 600;">Mother:</span> <?php echo htmlspecialchars((string)($p->mother_phone ?? '')); ?>
                                                        </div>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    <span style="font-size: 11.5px; color: #94a3b8; font-style: italic;">No Phone</span>
                                                <?php endif; ?>
                                            </td>

                                            <td>
                                                <div style="display: flex; flex-direction: column; gap: 3px;">
                                                    <div style="font-size: 12.5px; color: #1e293b;">
                                                        <strong style="color: #475569; font-weight: 700;">F:</strong> <?php echo htmlspecialchars($p->father_name ?: '-'); ?>
                                                        <?php if (!empty($p->father_occupation)): ?>
                                                            <span style="font-size: 10.5px; color: #64748b; background: #f8fafc; border: 1px solid #e2e8f0; padding: 1px 5px; border-radius: 4px; font-weight: 600;">
                                                                <?php echo htmlspecialchars((string)($p->father_occupation ?? '')); ?>
                                                            </span>
                                                        <?php endif; ?>
                                                    </div>
                                                    <div style="font-size: 12.5px; color: #334155;">
                                                        <strong style="color: #475569; font-weight: 700;">M:</strong> <?php echo htmlspecialchars($p->mother_name ?: '-'); ?>
                                                        <?php if (!empty($p->mother_occupation)): ?>
                                                            <span style="font-size: 10.5px; color: #64748b; background: #f8fafc; border: 1px solid #e2e8f0; padding: 1px 5px; border-radius: 4px; font-weight: 600;">
                                                                <?php echo htmlspecialchars((string)($p->mother_occupation ?? '')); ?>
                                                            </span>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                <?php if (!empty($loc)): ?>
                                                    <div style="font-size: 12px; color: #334155; display: flex; align-items: flex-start; gap: 5px; max-width: 180px; line-height: 1.4;">
                                                        <i class="fa-solid fa-location-dot" style="color: #ef4444; font-size: 11px; margin-top: 2px; flex-shrink: 0;"></i>
                                                        <span><?php echo htmlspecialchars($loc); ?></span>
                                                    </div>
                                                <?php else: ?>
                                                    <span style="font-size: 11.5px; color: #94a3b8; font-style: italic;">Not specified</span>
                                                <?php endif; ?>
                                            </td>

                                            <td>
                                                <?php if (($p->login_status ?? '') === 'deactivated'): ?>
                                                    <span class="badge-status badge-deactivated">
                                                        <i class="fa-solid fa-ban" style="font-size: 9px;"></i> Deactivated
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge-status badge-active">
                                                        <i class="fa-solid fa-circle-check" style="font-size: 9px;"></i> Active
                                                    </span>
                                                <?php endif; ?>
                                            </td>

                                            <td style="text-align: right;">
                                                <div style="display: flex; align-items: center; justify-content: flex-end; gap: 6px;">
                                                    <a href="<?php echo site_url('institution/parent_view/' . $p->id); ?>" class="btn-action-view" style="text-decoration: none;" title="View Parent Full Profile">
                                                        <i class="fa-solid fa-eye"></i> View
                                                    </a>
                                                    <a href="<?php echo site_url('institution/parent_edit/' . $p->id); ?>" class="btn-action-edit" style="text-decoration: none;" title="Edit Parent Data">
                                                        <i class="fa-solid fa-pen-to-square"></i> Edit
                                                    </a>
                                                    <button type="button" class="btn-action-cred" onclick='openCredentialModal(<?php echo json_encode($p, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP); ?>)' title="Login Credentials">
                                                        <i class="fa-solid fa-key"></i> Credential
                                                    </button>
                                                    <form method="POST" action="<?php echo site_url('institution/parents_list'); ?>" style="display: inline; margin: 0;" onsubmit="return confirm('Are you sure you want to delete this parent record?');">
                                                        <input type="hidden" name="action" value="delete">
                                                        <input type="hidden" name="id" value="<?php echo $p->id; ?>">
                                                        <button type="submit" class="btn-action-del" title="Delete Parent">
                                                            <i class="fa-solid fa-trash-can"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>

            </div>
        </main>
    </div>

    <!-- Parent View Details Modal -->
    <div id="parentViewModal" class="modal">
        <div class="modal-content" style="max-width: 580px;">
            <div class="modal-header">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <div style="width: 38px; height: 38px; border-radius: 10px; background: #fffbeb; color: #d97706; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                        <i class="fa-solid fa-user-group"></i>
                    </div>
                    <div>
                        <h3 id="vp_name" style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0;">Parent Details</h3>
                        <p id="vp_code" style="font-size: 12px; color: #64748b; margin: 2px 0 0 0; font-family: monospace;">PRNT-000</p>
                    </div>
                </div>
                <button type="button" onclick="closeViewModal()" style="background: none; border: none; font-size: 18px; color: #94a3b8; cursor: pointer;">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <div class="modal-body" style="display: flex; flex-direction: column; gap: 14px;">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                    <div style="background: #f8fafc; border: 1px solid #f1f5f9; padding: 10px 14px; border-radius: 8px;">
                        <span style="font-size: 11px; color: #64748b; display: block; font-weight: 700; text-transform: uppercase;">Father's Name</span>
                        <strong id="vp_father_name" style="color: #0f172a; font-size: 13.5px;">-</strong>
                    </div>
                    <div style="background: #f8fafc; border: 1px solid #f1f5f9; padding: 10px 14px; border-radius: 8px;">
                        <span style="font-size: 11px; color: #64748b; display: block; font-weight: 700; text-transform: uppercase;">Father's Phone</span>
                        <strong id="vp_father_phone" style="color: #2563eb; font-size: 13.5px;">-</strong>
                    </div>
                    <div style="background: #f8fafc; border: 1px solid #f1f5f9; padding: 10px 14px; border-radius: 8px;">
                        <span style="font-size: 11px; color: #64748b; display: block; font-weight: 700; text-transform: uppercase;">Mother's Name</span>
                        <strong id="vp_mother_name" style="color: #0f172a; font-size: 13.5px;">-</strong>
                    </div>
                    <div style="background: #f8fafc; border: 1px solid #f1f5f9; padding: 10px 14px; border-radius: 8px;">
                        <span style="font-size: 11px; color: #64748b; display: block; font-weight: 700; text-transform: uppercase;">Mother's Phone</span>
                        <strong id="vp_mother_phone" style="color: #475569; font-size: 13.5px;">-</strong>
                    </div>
                    <div style="background: #f8fafc; border: 1px solid #f1f5f9; padding: 10px 14px; border-radius: 8px;">
                        <span style="font-size: 11px; color: #64748b; display: block; font-weight: 700; text-transform: uppercase;">Father's Occupation</span>
                        <strong id="vp_father_occ" style="color: #475569; font-size: 13px;">-</strong>
                    </div>
                    <div style="background: #f8fafc; border: 1px solid #f1f5f9; padding: 10px 14px; border-radius: 8px;">
                        <span style="font-size: 11px; color: #64748b; display: block; font-weight: 700; text-transform: uppercase;">Portal Username</span>
                        <strong id="vp_username" style="color: #7c3aed; font-family: monospace; font-size: 13px;">-</strong>
                    </div>
                    <div style="grid-column: 1 / -1; background: #f8fafc; border: 1px solid #f1f5f9; padding: 10px 14px; border-radius: 8px;">
                        <span style="font-size: 11px; color: #64748b; display: block; font-weight: 700; text-transform: uppercase;">Guardian Information</span>
                        <div id="vp_guardian" style="font-weight: 700; color: #0f172a; margin-top: 2px;">-</div>
                    </div>
                    <div style="grid-column: 1 / -1; background: #f8fafc; border: 1px solid #f1f5f9; padding: 10px 14px; border-radius: 8px;">
                        <span style="font-size: 11px; color: #64748b; display: block; font-weight: 700; text-transform: uppercase;">Address</span>
                        <div id="vp_address" style="color: #475569; margin-top: 2px; font-size: 13px;">-</div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" onclick="closeViewModal()" class="btn-reset" style="padding: 8px 18px;">Close</button>
            </div>
        </div>
    </div>

    <!-- Edit Parent Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <div style="width: 36px; height: 36px; border-radius: 10px; background: #fffbeb; color: #d97706; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-800 text-base" style="margin: 0; font-weight: 800;">Edit Parent Information</h3>
                        <p style="font-size: 12px; color: #64748b; margin: 2px 0 0 0;">Update parent records in this branch</p>
                    </div>
                </div>
                <button type="button" onclick="closeEditModal()" style="background: none; border: none; font-size: 18px; color: #94a3b8; cursor: pointer;">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <form method="POST" action="<?php echo site_url('institution/parents_list'); ?>" style="margin: 0;">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" id="edit_id">

                <div class="modal-body" style="display: flex; flex-direction: column; gap: 14px;">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                        <div>
                            <label class="form-label">Father's Name *</label>
                            <input type="text" name="father_name" id="edit_father_name" required class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Father's Phone</label>
                            <input type="text" name="father_phone" id="edit_father_phone" class="form-input">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                        <div>
                            <label class="form-label">Father's Occupation</label>
                            <input type="text" name="father_occupation" id="edit_father_occ" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Mother's Name</label>
                            <input type="text" name="mother_name" id="edit_mother_name" class="form-input">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                        <div>
                            <label class="form-label">Mother's Phone</label>
                            <input type="text" name="mother_phone" id="edit_mother_phone" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Mother's Occupation</label>
                            <input type="text" name="mother_occupation" id="edit_mother_occ" class="form-input">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                        <div>
                            <label class="form-label">Guardian Name</label>
                            <input type="text" name="guardian_name" id="edit_guardian_name" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Guardian Phone</label>
                            <input type="text" name="guardian_phone" id="edit_guardian_phone" class="form-input">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                        <div>
                            <label class="form-label">Guardian Relation</label>
                            <input type="text" name="guardian_relation" id="edit_guardian_relation" class="form-input" placeholder="e.g. Father, Mother, Uncle">
                        </div>
                        <div>
                            <label class="form-label">Address</label>
                            <input type="text" name="guardian_address" id="edit_guardian_address" class="form-input">
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" onclick="closeEditModal()" class="btn-reset" style="padding: 8px 16px;">Cancel</button>
                    <button type="submit" class="btn-top-add" style="padding: 8px 20px; font-size: 13px;">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Parent Credential Modal -->
    <div id="credentialModal" class="modal">
        <div class="modal-content" style="max-width: 480px;">
            <div class="modal-header">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <div style="width: 36px; height: 36px; border-radius: 10px; background: #f5f3ff; color: #7c3aed; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                        <i class="fa-solid fa-key"></i>
                    </div>
                    <div>
                        <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0;">Parent Portal Credentials</h3>
                        <p id="cred_parent_title" style="font-size: 12px; color: #64748b; margin: 2px 0 0 0;">Manage username, password & status</p>
                    </div>
                </div>
                <button type="button" onclick="closeCredentialModal()" style="background: none; border: none; font-size: 18px; color: #94a3b8; cursor: pointer;">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            
            <form action="<?php echo site_url('institution/parents_list'); ?>" method="POST" style="margin: 0;">
                <input type="hidden" name="action" value="update_credential">
                <input type="hidden" name="id" id="cred_parent_id">

                <div class="modal-body" style="display: flex; flex-direction: column; gap: 14px;">
                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px 14px; display: flex; align-items: center; justify-content: space-between;">
                        <div>
                            <span style="font-size: 11px; color: #64748b; font-weight: 700; text-transform: uppercase;">Parent Code</span>
                            <div id="cred_parent_code" style="font-weight: 800; color: #0f172a; font-size: 13.5px;">-</div>
                        </div>
                        <div id="cred_current_badge"></div>
                    </div>

                    <div>
                        <label class="form-label">Portal Username</label>
                        <input type="text" name="username" id="cred_username" required class="form-input" style="font-family: monospace;">
                    </div>

                    <!-- Current Password & Credential Display -->
                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px 14px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                            <span style="font-size: 11px; color: #64748b; font-weight: 700; text-transform: uppercase;">Current Password</span>
                            <button type="button" onclick="copyParentPass('cred_parent_pass_text', this)" style="background: none; border: none; font-size: 11.5px; font-weight: 700; color: #2563eb; cursor: pointer; display: flex; align-items: center; gap: 4px; padding: 2px 6px; border-radius: 4px; transition: all 0.2s;">
                                <i class="fa-solid fa-copy"></i> Copy
                            </button>
                        </div>
                        <div style="display: flex; align-items: center; justify-content: space-between; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 6px; padding: 6px 10px;">
                            <span id="cred_parent_pass_text" style="font-family: monospace; font-size: 13.5px; font-weight: 700; color: #0f172a; letter-spacing: 0.5px;">-</span>
                            <button type="button" onclick="toggleParentPassVisibility('cred_parent_pass_text', this)" style="background: none; border: none; font-size: 13px; color: #64748b; cursor: pointer;">
                                <i class="fa-solid fa-eye-slash"></i>
                            </button>
                        </div>
                        <div id="cred_parent_pass_note" style="font-size: 11px; color: #94a3b8; margin-top: 4px;"></div>
                    </div>

                    <div>
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 5px;">
                            <label class="form-label" style="margin: 0;">Change / Set New Password</label>
                            <span style="font-size: 11px; color: #64748b;">(Leave blank to keep unchanged)</span>
                        </div>
                        <div style="position: relative; display: flex; align-items: center;">
                            <input type="text" name="password" id="cred_password" placeholder="Enter new password or click generate" class="form-input" style="padding-right: 38px; font-family: monospace;">
                            <button type="button" onclick="toggleParentInputVisibility('cred_password', this)" style="position: absolute; right: 10px; background: none; border: none; color: #64748b; cursor: pointer; font-size: 14px;">
                                <i class="fa-solid fa-eye"></i>
                            </button>
                        </div>
                        <div style="display: flex; gap: 8px; margin-top: 6px;">
                            <button type="button" onclick="generateRandomPass()" style="background: #f1f5f9; border: 1px solid #cbd5e1; border-radius: 6px; padding: 4px 9px; font-size: 11px; font-weight: 700; color: #475569; cursor: pointer;">
                                <i class="fa-solid fa-wand-magic-sparkles"></i> Generate Random Password
                            </button>
                        </div>
                    </div>

                    <div>
                        <label class="form-label">Login Portal Status</label>
                        <select name="login_status" id="cred_login_status" onchange="toggleDeactivateNote(this.value)" class="form-input" style="font-weight: 700;">
                            <option value="active">Active (Can Login)</option>
                            <option value="deactivated">Deactivated (Suspended)</option>
                        </select>
                    </div>

                    <div id="cred_deactivate_box" style="display: none;">
                        <label class="form-label" style="color: #dc2626;">Deactivation Reason / Note</label>
                        <textarea name="deactivate_note" id="cred_deactivate_note" rows="2" placeholder="e.g. Inactive guardian, Student transferred..."
                                  class="form-input" style="border-color: #fca5a5; resize: vertical;"></textarea>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" onclick="closeCredentialModal()" class="btn-reset" style="padding: 8px 16px;">Cancel</button>
                    <button type="submit" class="btn-filter" style="padding: 8px 18px; background: #7c3aed; border: none; color: #fff;">
                        <i class="fa-solid fa-check"></i> Save Credentials
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function viewParentDetails(p) {
            document.getElementById('vp_name').innerText = p.father_name || p.guardian_name || 'Parent Profile';
            document.getElementById('vp_code').innerText = p.parent_code || ('ID #' + p.id);
            document.getElementById('vp_father_name').innerText = p.father_name || '-';
            document.getElementById('vp_father_phone').innerText = p.father_phone || '-';
            document.getElementById('vp_mother_name').innerText = p.mother_name || '-';
            document.getElementById('vp_mother_phone').innerText = p.mother_phone || '-';
            document.getElementById('vp_father_occ').innerText = p.father_occupation || '-';
            document.getElementById('vp_username').innerText = p.username || ('prnt_' + p.id);
            
            const gRel = p.guardian_relation ? (' (' + p.guardian_relation + ')') : '';
            const gPhone = p.guardian_phone ? (' 📞 ' + p.guardian_phone) : '';
            document.getElementById('vp_guardian').innerText = (p.guardian_name || 'Not provided') + gRel + gPhone;
            document.getElementById('vp_address').innerText = p.guardian_address || 'Not specified';

            document.getElementById('parentViewModal').classList.add('active');
        }

        function closeViewModal() {
            document.getElementById('parentViewModal').classList.remove('active');
        }

        function openEditModal(p) {
            document.getElementById('edit_id').value = p.id;
            document.getElementById('edit_father_name').value = p.father_name || '';
            document.getElementById('edit_father_phone').value = p.father_phone || '';
            document.getElementById('edit_father_occ').value = p.father_occupation || '';
            document.getElementById('edit_mother_name').value = p.mother_name || '';
            document.getElementById('edit_mother_phone').value = p.mother_phone || '';
            document.getElementById('edit_mother_occ').value = p.mother_occupation || '';
            document.getElementById('edit_guardian_name').value = p.guardian_name || '';
            document.getElementById('edit_guardian_phone').value = p.guardian_phone || '';
            document.getElementById('edit_guardian_relation').value = p.guardian_relation || '';
            document.getElementById('edit_guardian_address').value = p.guardian_address || '';
            document.getElementById('editModal').classList.add('active');
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.remove('active');
        }

        let currentParentPlainPass = '';

        function openCredentialModal(p) {
            const modal = document.getElementById('credentialModal');
            document.getElementById('cred_parent_id').value = p.id || '';
            const parentName = p.father_name || p.guardian_name || ('Parent #' + p.id);
            document.getElementById('cred_parent_title').innerText = 'Parent: ' + parentName;
            document.getElementById('cred_parent_code').innerText = p.parent_code || ('ID #' + p.id);
            
            document.getElementById('cred_username').value = p.username || ('prnt_' + p.id);
            document.getElementById('cred_password').value = '';

            // Handle current password
            currentParentPlainPass = p.plain_password || '';
            const passElem = document.getElementById('cred_parent_pass_text');
            const passNote = document.getElementById('cred_parent_pass_note');

            if (currentParentPlainPass) {
                passElem.dataset.realpass = currentParentPlainPass;
                passElem.innerText = currentParentPlainPass;
                passElem.style.color = '#0f172a';
                passNote.innerText = 'Active password is saved in plain text for convenience.';
            } else if (p.password) {
                passElem.dataset.realpass = '';
                passElem.innerText = '•••••••• (Encrypted Hash)';
                passElem.style.color = '#64748b';
                passNote.innerText = 'Password was hashed previously. Enter a new password below to reset.';
            } else {
                passElem.dataset.realpass = '';
                passElem.innerText = 'Not Set Yet';
                passElem.style.color = '#94a3b8';
                passNote.innerText = 'No password has been configured yet. Generate or enter one below.';
            }
            
            const isDeactivated = (p.login_status === 'deactivated');
            document.getElementById('cred_login_status').value = isDeactivated ? 'deactivated' : 'active';
            document.getElementById('cred_deactivate_note').value = p.deactivate_note || '';
            toggleDeactivateNote(isDeactivated ? 'deactivated' : 'active');

            const badgeWrap = document.getElementById('cred_current_badge');
            if (isDeactivated) {
                badgeWrap.innerHTML = '<span class="badge-status badge-deactivated"><i class="fa-solid fa-ban" style="font-size: 9px;"></i> Deactivated</span>';
            } else {
                badgeWrap.innerHTML = '<span class="badge-status badge-active"><i class="fa-solid fa-circle-check" style="font-size: 9px;"></i> Active</span>';
            }

            modal.classList.add('active');
        }

        function toggleParentPassVisibility(elemId, btn) {
            const elem = document.getElementById(elemId);
            const realPass = elem.dataset.realpass;
            if (!realPass) return;

            if (elem.innerText === realPass) {
                elem.innerText = '••••••••';
                btn.innerHTML = '<i class="fa-solid fa-eye"></i>';
            } else {
                elem.innerText = realPass;
                btn.innerHTML = '<i class="fa-solid fa-eye-slash"></i>';
            }
        }

        function toggleParentInputVisibility(inputId, btn) {
            const input = document.getElementById(inputId);
            if (input.type === 'password') {
                input.type = 'text';
                btn.innerHTML = '<i class="fa-solid fa-eye-slash"></i>';
            } else {
                input.type = 'password';
                btn.innerHTML = '<i class="fa-solid fa-eye"></i>';
            }
        }

        function showToastNotification(title, message, isSuccess = true) {
            let toast = document.getElementById('toastNotification');
            if (!toast) {
                toast = document.createElement('div');
                toast.id = 'toastNotification';
                toast.className = 'toast-notify';
                document.body.appendChild(toast);
            }
            const iconHtml = isSuccess 
                ? '<div class="toast-notify-icon"><i class="fa-solid fa-circle-check"></i></div>' 
                : '<div class="toast-notify-icon" style="background: rgba(239, 68, 68, 0.2); color: #ef4444;"><i class="fa-solid fa-circle-exclamation"></i></div>';

            toast.innerHTML = iconHtml + 
                '<div class="toast-notify-content">' +
                    '<div class="toast-notify-title">' + title + '</div>' +
                    (message ? '<div class="toast-notify-body">' + message + '</div>' : '') +
                '</div>';

            toast.classList.add('show');

            if (window._toastTimeout) {
                clearTimeout(window._toastTimeout);
            }
            window._toastTimeout = setTimeout(() => {
                toast.classList.remove('show');
            }, 3200);
        }

        function copyContactPhone(phone) {
            if (!phone) return;
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(phone).then(() => {
                    showToastNotification('Phone Copied!', phone, true);
                }).catch(() => {
                    fallbackCopy(phone, () => showToastNotification('Phone Copied!', phone, true));
                });
            } else {
                fallbackCopy(phone, () => showToastNotification('Phone Copied!', phone, true));
            }
        }

        function copyParentPass(elemId, btn) {
            const elem = document.getElementById(elemId);
            const textToCopy = elem.dataset.realpass || elem.innerText;
            if (!textToCopy || textToCopy === '-' || textToCopy === 'Not Set Yet') {
                showToastNotification('Notice', 'No password available to copy!', false);
                return;
            }

            const targetBtn = btn || event?.currentTarget;
            const originalHtml = targetBtn ? targetBtn.innerHTML : '';

            const onCopySuccess = () => {
                if (targetBtn) {
                    targetBtn.innerHTML = '<i class="fa-solid fa-check" style="color: #10b981;"></i> <span style="color: #10b981;">Copied!</span>';
                    setTimeout(() => {
                        targetBtn.innerHTML = originalHtml;
                    }, 2000);
                }
                showToastNotification('Password Copied!', textToCopy, true);
            };

            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(textToCopy).then(onCopySuccess).catch(() => {
                    fallbackCopy(textToCopy, onCopySuccess);
                });
            } else {
                fallbackCopy(textToCopy, onCopySuccess);
            }
        }

        function fallbackCopy(text, callback) {
            const tempInput = document.createElement('input');
            tempInput.value = text;
            tempInput.style.position = 'fixed';
            tempInput.style.opacity = '0';
            document.body.appendChild(tempInput);
            tempInput.focus();
            tempInput.select();
            try {
                document.execCommand('copy');
                if (callback) callback();
            } catch (err) {
                showToastNotification('Copy Failed', 'Please select and copy manually', false);
            }
            document.body.removeChild(tempInput);
        }

        function closeCredentialModal() {
            document.getElementById('credentialModal').classList.remove('active');
        }

        function toggleDeactivateNote(status) {
            const box = document.getElementById('cred_deactivate_box');
            if (status === 'deactivated') {
                box.style.display = 'block';
            } else {
                box.style.display = 'none';
            }
        }

        function generateRandomPass() {
            const chars = 'abcdefghjkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789@#$';
            let pass = '';
            for (let i = 0; i < 8; i++) {
                pass += chars.charAt(Math.floor(Math.random() * chars.length));
            }
            document.getElementById('cred_password').value = pass;
        }

        window.addEventListener('click', function(e) {
            const vModal = document.getElementById('parentViewModal');
            const eModal = document.getElementById('editModal');
            const cModal = document.getElementById('credentialModal');
            if (e.target === vModal) closeViewModal();
            if (e.target === eModal) closeEditModal();
            if (e.target === cModal) closeCredentialModal();
        });
    </script>
<!-- Merge Guardians Modal -->
<div id="mergeParentsModal" style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.6); z-index:99999; align-items:center; justify-content:center; padding:20px;">
    <div style="background:#fff; width:100%; max-width:480px; border-radius:14px; overflow:hidden; box-shadow:0 25px 50px -12px rgba(15,23,42,0.25);">
        <div style="padding:16px 20px; border-bottom:1px solid #e2e8f0; display:flex; align-items:center; justify-content:space-between; background:#f8fafc;">
            <h3 style="margin:0; font-size:15px; font-weight:800; color:#0f172a;"><i class="fa-solid fa-code-merge" style="color:#f59e0b;"></i> Merge Duplicate Guardians</h3>
            <button type="button" onclick="document.getElementById('mergeParentsModal').style.display='none'" style="background:none; border:none; font-size:20px; color:#64748b; cursor:pointer;">&times;</button>
        </div>
        <form method="POST" action="<?php echo site_url('institution/parents_list'); ?>" onsubmit="return confirm('Merge source guardian students into target guardian? The source guardian record will be removed.');" style="padding:20px;">
            <input type="hidden" name="action" value="merge_parents">
            <div style="margin-bottom:14px;">
                <label style="display:block; font-size:12px; font-weight:700; color:#334155; margin-bottom:5px;">Source Guardian (will be removed)</label>
                <select name="source_parent_id" required style="width:100%; padding:9px 12px; border:1px solid #cbd5e1; border-radius:8px;">
                    <option value="">-- Choose Source Guardian --</option>
                    <?php foreach ($parents as $mp): ?>
                        <option value="<?php echo intval($mp->id); ?>"><?php echo htmlspecialchars(($mp->guardian_name ?: $mp->father_name ?: 'Unnamed') . ' (' . ($mp->guardian_phone ?: $mp->father_phone ?: 'No Phone') . ')'); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div style="margin-bottom:18px;">
                <label style="display:block; font-size:12px; font-weight:700; color:#334155; margin-bottom:5px;">Target Guardian (keeps all students)</label>
                <select name="target_parent_id" required style="width:100%; padding:9px 12px; border:1px solid #cbd5e1; border-radius:8px;">
                    <option value="">-- Choose Target Guardian --</option>
                    <?php foreach ($parents as $mp): ?>
                        <option value="<?php echo intval($mp->id); ?>"><?php echo htmlspecialchars(($mp->guardian_name ?: $mp->father_name ?: 'Unnamed') . ' (' . ($mp->guardian_phone ?: $mp->father_phone ?: 'No Phone') . ')'); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div style="display:flex; justify-content:flex-end; gap:8px;">
                <button type="button" onclick="document.getElementById('mergeParentsModal').style.display='none'" style="padding:8px 16px; border:1px solid #cbd5e1; background:#fff; border-radius:8px; font-weight:600; cursor:pointer;">Cancel</button>
                <button type="submit" style="padding:8px 18px; border:none; background:#f59e0b; color:#fff; border-radius:8px; font-weight:700; cursor:pointer;">Merge Now</button>
            </div>
        </form>
    </div>
</div>
<?php if (!empty($merged_preview)): ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const preview = <?php echo json_encode($merged_preview, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP); ?>;
    const anchor = document.querySelector('table, .parents-grid, .content-container');
    if (!anchor || !preview.length) return;
    const box = document.createElement('div');
    box.style.cssText = 'background:#fffbeb;border:1.5px solid #f59e0b;border-radius:12px;padding:14px 18px;margin-bottom:18px;font-size:12.5px;color:#78350f;';
    box.innerHTML = `<div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:8px;">
        <strong><i class="fa-solid fa-code-branch"></i> Found ${preview.length} merged guardian record(s) with multiple different guardian names under one phone!</strong>
        <form method="POST" action="<?php echo site_url('institution/parents_list'); ?>" style="margin:0;" onsubmit="var t = prompt('মোট ${preview.length} টি মেশানো guardian record আলাদা পরিবারের অ্যাকাউন্টে split করা হবে।\nনিশ্চিত করতে SPLIT লিখুন:'); return t !== null && t.trim().toUpperCase() === 'SPLIT';">
            <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
            <input type="hidden" name="action" value="fix_merged_guardians">
            <button type="submit" style="background:#d97706;color:#fff;border:none;padding:7px 14px;border-radius:8px;font-weight:800;cursor:pointer;">Confirm &amp; Fix (${preview.length})</button>
        </form>
    </div>
    <ul style="margin:0;padding-left:18px;line-height:1.6;">` + preview.map(m => `<li><strong>${m.name}</strong> (${m.phone || 'no phone'}) — ${m.groups} distinct names: <em>${m.names.slice(0,6).join(', ')}${m.names.length>6?'...':''}</em></li>`).join('') + `</ul>`;
    anchor.parentNode.insertBefore(box, anchor);
});
</script>
<?php endif; ?>
</body>
</html>
