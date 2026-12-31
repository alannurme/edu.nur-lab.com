<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Certificate Templates', 'institution' => $institution)); ?>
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

        .custom-cert-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            text-align: left;
        }

        .custom-cert-table thead th {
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

        .custom-cert-table tbody tr {
            border-bottom: 1px solid #f1f5f9;
            transition: background 0.15s;
        }

        .custom-cert-table tbody tr:hover {
            background: #f8fafc;
        }

        .custom-cert-table tbody td {
            padding: 14px 18px;
            vertical-align: middle;
            color: var(--text-body);
        }

        .cert-badge-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: #fffbeb;
            color: #d97706;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
            border: 1px solid #fde68a;
        }

        .cert-meta {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .cert-name {
            font-weight: 700;
            color: var(--text-heading);
            font-size: 13.5px;
        }

        .cert-sub {
            font-size: 12px;
            color: var(--text-muted);
            margin-top: 1px;
        }

        .badge-type {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11.5px;
            font-weight: 700;
            text-transform: capitalize;
        }

        .badge-student {
            background: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
        }

        .badge-employee {
            background: #fffbeb;
            color: #b45309;
            border: 1px solid #fde68a;
        }

        .badge-border-style {
            padding: 3px 8px;
            border-radius: 6px;
            background: #f1f5f9;
            font-size: 11.5px;
            font-weight: 600;
            color: #475569;
            border: 1px solid #e2e8f0;
            text-transform: capitalize;
            display: inline-flex;
            align-items: center;
            gap: 4px;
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
            width: 95%;
            max-width: 1060px;
            box-shadow: 0 20px 40px -8px rgba(15, 23, 42, 0.25);
            overflow: hidden;
            animation: modalPop 0.25s cubic-bezier(0.16, 1, 0.3, 1);
            display: flex;
            flex-direction: column;
            max-height: 90vh;
        }

        @keyframes modalPop {
            from { opacity: 0; transform: scale(0.96) translateY(12px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }

        .modal-header {
            padding: 18px 24px;
            background: #fafafa;
            border-bottom: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-shrink: 0;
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
            padding: 22px 24px;
            overflow-y: auto;
            flex: 1;
        }

        .cert-modal-layout {
            display: grid;
            grid-template-columns: 1fr 1.05fr;
            gap: 24px;
            align-items: start;
        }

        @media (max-width: 880px) {
            .cert-modal-layout {
                grid-template-columns: 1fr;
            }
        }

        /* Live Preview Pane Styles */
        .cert-modal-preview-col {
            background: #f8fafc;
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-md);
            padding: 16px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .cert-preview-title-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 13px;
            font-weight: 800;
            color: var(--brand-dark);
        }

        .preview-badge-ratio {
            background: #eff6ff;
            color: #2563eb;
            border: 1px solid #bfdbfe;
            padding: 3px 9px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 700;
        }

        .cert-preview-stage {
            background: #f1f5f9;
            border: 1px dashed #cbd5e1;
            border-radius: 10px;
            padding: 12px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .preview-cert-sheet {
            width: 100%;
            background: #ffffff;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
            border-radius: 6px;
            box-sizing: border-box;
            position: relative;
            padding: 18px 14px;
            transition: all 0.2s ease;
        }

        /* Royal Gold Border Style */
        .preview-cert-sheet.border-gold-border {
            border: 5px double #d97706;
            outline: 2px solid #b45309;
            outline-offset: -8px;
            background: radial-gradient(circle at center, #ffffff 0%, #fffdfa 100%);
        }
        /* Classic Navy Style */
        .preview-cert-sheet.border-classic-navy {
            border: 5px double #1e3a8a;
            outline: 2px solid #1e40af;
            outline-offset: -8px;
            background: radial-gradient(circle at center, #ffffff 0%, #f8fafc 100%);
        }
        /* Modern Emerald Style */
        .preview-cert-sheet.border-modern-emerald {
            border: 5px double #047857;
            outline: 2px solid #065f46;
            outline-offset: -8px;
            background: radial-gradient(circle at center, #ffffff 0%, #f0fdf4 100%);
        }

        .preview-cert-inner {
            text-align: center;
            position: relative;
            padding: 4px;
        }

        .preview-inst-name {
            font-size: 11px;
            font-weight: 800;
            color: #0f172a;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 2px;
        }

        .preview-header-title {
            font-family: 'Cinzel', 'Georgia', serif;
            font-size: 15px;
            font-weight: 800;
            color: #1e293b;
            letter-spacing: 1px;
            margin: 4px 0 2px;
            text-transform: uppercase;
        }

        .border-gold-border .preview-header-title { color: #b45309; }
        .border-classic-navy .preview-header-title { color: #1e3a8a; }
        .border-modern-emerald .preview-header-title { color: #047857; }

        .preview-subtitle {
            font-family: 'Cinzel', 'Georgia', serif;
            font-size: 10px;
            font-style: italic;
            color: #64748b;
            letter-spacing: 0.8px;
            margin-bottom: 8px;
        }

        .preview-recipient-wrap {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin: 6px 0;
        }

        .preview-cert-photo {
            width: 40px;
            height: 44px;
            border-radius: 6px;
            border: 1.5px solid #d97706;
            background: #fffbeb;
            color: #d97706;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
            box-shadow: 0 2px 6px rgba(0,0,0,0.06);
        }

        .border-classic-navy .preview-cert-photo { border-color: #1e3a8a; background: #eff6ff; color: #1e3a8a; }
        .border-modern-emerald .preview-cert-photo { border-color: #047857; background: #ecfdf5; color: #047857; }

        .preview-recipient-name {
            font-family: 'Cinzel', 'Georgia', serif;
            font-size: 14px;
            font-weight: 800;
            color: #0f172a;
            border-bottom: 1.5px solid #e2e8f0;
            padding-bottom: 2px;
            display: inline-block;
        }

        .preview-recipient-meta {
            font-size: 9.5px;
            font-weight: 600;
            color: #64748b;
            margin-top: 2px;
        }

        .preview-body-text {
            font-size: 10.5px;
            color: #334155;
            line-height: 1.45;
            margin: 8px auto;
            max-width: 400px;
            font-style: italic;
        }

        .preview-seal-wrap {
            margin: 6px 0 4px;
        }

        .preview-cert-seal {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 2px 9px;
            background: #fffbeb;
            color: #d97706;
            border: 1px solid #fde68a;
            border-radius: 12px;
            font-size: 8.5px;
            font-weight: 800;
            letter-spacing: 0.5px;
        }

        .preview-sigs-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-top: 12px;
            padding: 0 12px;
        }

        .preview-sig-block {
            text-align: center;
            min-width: 80px;
        }

        .preview-sig-line {
            width: 70px;
            height: 1px;
            background: #94a3b8;
            margin: 0 auto 3px;
        }

        .preview-sig-title {
            font-size: 8.5px;
            font-weight: 700;
            color: #475569;
            text-transform: uppercase;
        }

        .preview-caption {
            font-size: 11px;
            color: #64748b;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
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

        /* Checkbox group */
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
                            <i class="fa-solid fa-certificate" style="color: #f59e0b;"></i>
                            <span>Certificate Templates</span>
                        </h1>
                        <p class="page-subtitle">
                            Configure appreciation, merit, and completion certificate layouts for <strong><?php echo htmlspecialchars(!empty($institution->school_name) ? $institution->school_name : ($institution->branch_name ?: 'Branch')); ?></strong>
                        </p>
                    </div>
                    <button type="button" class="btn-top-add" onclick="openAddCertModal()">
                        <i class="fa-solid fa-plus"></i> Add New Template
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
                $student_templates = 0;
                $employee_templates = 0;
                $active_templates = 0;
                foreach ($templates as $t) {
                    if ($t->certificate_type === 'student') $student_templates++;
                    if ($t->certificate_type === 'employee') $employee_templates++;
                    if ($t->status === 'active') $active_templates++;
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
                        <div class="stat-icon stat-icon-blue">
                            <i class="fa-solid fa-user-graduate"></i>
                        </div>
                        <div>
                            <div class="stat-value"><?php echo $student_templates; ?></div>
                            <div class="stat-label">Student Certificates</div>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon stat-icon-purple">
                            <i class="fa-solid fa-user-tie"></i>
                        </div>
                        <div>
                            <div class="stat-value"><?php echo $employee_templates; ?></div>
                            <div class="stat-label">Employee Certificates</div>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon stat-icon-emerald">
                            <i class="fa-solid fa-circle-check"></i>
                        </div>
                        <div>
                            <div class="stat-value"><?php echo $active_templates; ?></div>
                            <div class="stat-label">Active Layouts</div>
                        </div>
                    </div>
                </div>

                <!-- Main Templates Table Card -->
                <div class="table-card">
                    <div class="table-card-header">
                        <h2 class="table-card-title">
                            <i class="fa-solid fa-award" style="color: #f59e0b;"></i>
                            Configured Certificate Templates
                        </h2>
                        <div class="table-filters">
                            <input type="text" id="certSearch" class="filter-input" placeholder="Search template name, title..." onkeyup="filterCertTable()" style="min-width: 220px;">
                            <select id="certTypeFilter" class="filter-select" onchange="filterCertTable()">
                                <option value="">All Types</option>
                                <option value="student">Student</option>
                                <option value="employee">Employee</option>
                            </select>
                            <select id="statusFilter" class="filter-select" onchange="filterCertTable()">
                                <option value="">All Statuses</option>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>

                    <div style="overflow-x: auto;">
                        <table class="custom-cert-table" id="certTable">
                            <thead>
                                <tr>
                                    <th style="width: 50px;">#</th>
                                    <th>Template Name</th>
                                    <th>Recipient Type</th>
                                    <th>Header Banner Title</th>
                                    <th>Border Frame Style</th>
                                    <th>Photo Option</th>
                                    <th>Status</th>
                                    <th style="text-align: right; width: 120px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($templates)): ?>
                                    <?php $i = 1; foreach ($templates as $tmpl): ?>
                                        <tr data-type="<?php echo strtolower((string)($tmpl->certificate_type ?? '')); ?>" data-status="<?php echo strtolower($tmpl->status ?? 'active'); ?>">
                                            <td style="font-size: 12px; font-weight: 700; color: #94a3b8;">
                                                <?php echo str_pad($i++, 2, '0', STR_PAD_LEFT); ?>
                                            </td>
                                            <td>
                                                <div class="cert-meta">
                                                    <div class="cert-badge-icon">
                                                        <i class="fa-solid fa-certificate"></i>
                                                    </div>
                                                    <div>
                                                        <div class="cert-name"><?php echo htmlspecialchars((string)($tmpl->name ?? '')); ?></div>
                                                        <div class="cert-sub"><?php echo htmlspecialchars($tmpl->sub_title ?: 'Standard Certificate'); ?></div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <?php if ($tmpl->certificate_type === 'employee'): ?>
                                                    <span class="badge-type badge-employee"><i class="fa-solid fa-briefcase"></i> Employee</span>
                                                <?php else: ?>
                                                    <span class="badge-type badge-student"><i class="fa-solid fa-graduation-cap"></i> Student</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <span style="font-weight: 800; color: #1e293b; font-size: 13px;"><?php echo htmlspecialchars((string)($tmpl->header_title ?? '')); ?></span>
                                            </td>
                                            <td>
                                                <span class="badge-border-style">
                                                    <i class="fa-solid fa-square-full" style="font-size: 9px; color: #f59e0b;"></i>
                                                    <?php echo htmlspecialchars(str_replace('-', ' ', $tmpl->bg_style ?? 'gold-border')); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if (!empty($tmpl->show_photo)): ?>
                                                    <span style="color: #059669; font-weight: 700; font-size: 12px; display: inline-flex; align-items: center; gap: 4px;">
                                                        <i class="fa-solid fa-circle-check"></i> Photo Enabled
                                                    </span>
                                                <?php else: ?>
                                                    <span style="color: #94a3b8; font-size: 12px; display: inline-flex; align-items: center; gap: 4px;">
                                                        <i class="fa-solid fa-minus"></i> No Photo
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if (($tmpl->status ?? 'active') === 'active'): ?>
                                                    <span class="badge-status badge-active"><i class="fa-solid fa-circle-check"></i> Active</span>
                                                <?php else: ?>
                                                    <span class="badge-status badge-inactive"><i class="fa-solid fa-circle-xmark"></i> Inactive</span>
                                                <?php endif; ?>
                                            </td>
                                            <td style="text-align: right;">
                                                <div class="action-btn-group">
                                                    <button type="button" class="btn-act btn-act-edit" title="Edit Template" onclick='openEditCertModal(<?php echo json_encode($tmpl, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP); ?>)'>
                                                        <i class="fa-solid fa-pencil"></i>
                                                    </button>
                                                    <form method="POST" action="<?php echo site_url('institution/certificate_template'); ?>" style="display: inline-block;" onsubmit="return confirm('Are you sure you want to delete this template permanently?');">
                                                        <input type="hidden" name="action" value="delete">
                                                        <input type="hidden" name="id" value="<?php echo $tmpl->id; ?>">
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
                                        <td colspan="8">
                                            <div class="empty-state">
                                                <i class="fa-solid fa-certificate"></i>
                                                <h3 style="font-size: 15px; font-weight: 700; color: #475569; margin: 0 0 4px 0;">No Certificate Templates Found</h3>
                                                <p style="font-size: 13px; color: #94a3b8; margin: 0;">Click the "+ Add New Template" button to design an academic or staff certificate format.</p>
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

    <!-- Add/Edit Template Modal -->
    <div class="modal-overlay" id="templateModal">
        <div class="modal-box">
            <form method="POST" action="<?php echo site_url('institution/certificate_template'); ?>">
                <input type="hidden" name="action" id="modalAction" value="add">
                <input type="hidden" name="id" id="modalTemplateId" value="">

                <div class="modal-header">
                    <h3 class="modal-title" id="modalTitle">
                        <i class="fa-solid fa-certificate" style="color: #f59e0b;"></i>
                        Add Certificate Template
                    </h3>
                    <button type="button" class="modal-close-btn" onclick="closeCertModal()">&times;</button>
                </div>

                <div class="modal-body">
                    <div class="cert-modal-layout">
                        <!-- Left Form Column -->
                        <div class="cert-modal-form-col">
                            <div class="form-row form-group">
                                <div>
                                    <label class="form-label">Template Name <span style="color: #dc2626;">*</span></label>
                                    <input type="text" name="name" id="tmplName" required class="form-control-custom" placeholder="e.g. Merit Certificate">
                                </div>
                                <div>
                                    <label class="form-label">Recipient Type <span style="color: #dc2626;">*</span></label>
                                    <select name="certificate_type" id="tmplType" class="form-control-custom" required>
                                        <option value="student">Student</option>
                                        <option value="employee">Employee</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-row form-group">
                                <div>
                                    <label class="form-label">Header Title <span style="color: #dc2626;">*</span></label>
                                    <input type="text" name="header_title" id="tmplHeader" required class="form-control-custom" placeholder="e.g. CERTIFICATE OF EXCELLENCE">
                                </div>
                                <div>
                                    <label class="form-label">Sub Title</label>
                                    <input type="text" name="sub_title" id="tmplSubTitle" class="form-control-custom" placeholder="e.g. PROUDLY PRESENTED TO">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Institution Tagline / Subtitle</label>
                                <input type="text" name="institution_subtitle" id="tmplInstSubtitle" class="form-control-custom" placeholder="e.g. Academic Excellence & Character Development">
                            </div>

                            <div class="form-group">
                                <label class="form-label">Body / Appreciation Text</label>
                                <textarea name="body_text" id="tmplBody" rows="3" class="form-control-custom" placeholder="For outstanding academic performance and exemplary conduct during the academic session."></textarea>
                            </div>

                            <div class="form-row form-group">
                                <div>
                                    <label class="form-label">Border Frame Style</label>
                                    <select name="bg_style" id="tmplBgStyle" class="form-control-custom">
                                        <option value="gold-border">Royal Gold Border</option>
                                        <option value="classic-navy">Classic Navy Frame</option>
                                        <option value="modern-emerald">Modern Emerald</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="form-label">Status</label>
                                    <select name="status" id="tmplStatus" class="form-control-custom">
                                        <option value="active">Active</option>
                                        <option value="inactive">Inactive</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-row form-group">
                                <div>
                                    <label class="form-label">Left Signatory Title</label>
                                    <input type="text" name="left_signature_title" id="tmplLeftSig" class="form-control-custom" placeholder="e.g. Class Teacher / Coordinator">
                                </div>
                                <div>
                                    <label class="form-label">Right Signatory Title</label>
                                    <input type="text" name="right_signature_title" id="tmplRightSig" class="form-control-custom" placeholder="e.g. Principal / Headmaster">
                                </div>
                            </div>

                            <div class="form-row form-group">
                                <div>
                                    <label class="form-label">Seal Badge Text</label>
                                    <input type="text" name="seal_text" id="tmplSealText" class="form-control-custom" placeholder="e.g. OFFICIAL SEAL">
                                </div>
                                <div>
                                    <label class="form-label">Seal Subtext / Verification</label>
                                    <input type="text" name="seal_subtext" id="tmplSealSubtext" class="form-control-custom" placeholder="e.g. GOVT. APPROVED / VERIFIED">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Date Label</label>
                                <input type="text" name="date_label" id="tmplDateLabel" class="form-control-custom" placeholder="e.g. Date: or Date of Issue:">
                            </div>

                            <div class="form-group" style="margin-bottom: 0;">
                                <label class="form-label">Display Options</label>
                                <div class="checkbox-group">
                                    <label class="checkbox-label">
                                        <input type="checkbox" name="show_photo" id="tmplShowPhoto" value="1" checked style="accent-color: #f59e0b; width: 16px; height: 16px;">
                                        <span>Show Recipient Passport Photo on Certificate</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Right Live Preview Column -->
                        <div class="cert-modal-preview-col">
                            <div class="cert-preview-title-bar">
                                <span><i class="fa-solid fa-eye" style="color: #f59e0b; margin-right: 6px;"></i> Live Certificate Preview</span>
                                <span class="preview-badge-ratio">A4 Landscape</span>
                            </div>

                            <div class="cert-preview-stage">
                                <div id="liveCertSheet" class="preview-cert-sheet border-gold-border">
                                    <div class="preview-cert-inner">
                                        <div class="preview-inst-name">
                                            <?php echo htmlspecialchars(!empty($institution->school_name) ? $institution->school_name : ($institution->branch_name ?: 'Academic Institution')); ?>
                                        </div>
                                        <div class="preview-inst-sub" id="prevInstSubtitle" style="font-size: 8px; color: #64748b; margin-top: 1px; font-style: italic;">Academic Excellence & Character Development</div>
                                        <div class="preview-header-title" id="prevHeaderTitle">CERTIFICATE OF EXCELLENCE</div>
                                        <div class="preview-subtitle" id="prevSubTitle">PROUDLY PRESENTED TO</div>

                                        <div class="preview-recipient-wrap">
                                            <div class="preview-cert-photo" id="prevPhotoBadge">
                                                <i class="fa-solid fa-user"></i>
                                            </div>
                                            <div>
                                                <div class="preview-recipient-name" id="prevRecipientName">ABDUR RAHMAN</div>
                                                <div class="preview-recipient-meta" id="prevRecipientMeta">Class: Ten | Roll: 01 | Reg: 2026-90412</div>
                                            </div>
                                        </div>

                                        <div class="preview-body-text" id="prevBodyText">
                                            For outstanding academic performance and exemplary conduct during the academic session.
                                        </div>

                                        <div class="preview-seal-wrap">
                                            <div class="preview-cert-seal">
                                                <i class="fa-solid fa-ribbon"></i>
                                                <span id="prevSealText">OFFICIAL MERIT SEAL</span>
                                            </div>
                                        </div>

                                        <div class="preview-sigs-row">
                                            <div class="preview-sig-block">
                                                <div class="preview-sig-line"></div>
                                                <div class="preview-sig-title" id="prevLeftSig">Class Teacher</div>
                                            </div>
                                            <div class="preview-sig-block">
                                                <div class="preview-sig-line"></div>
                                                <div class="preview-sig-title" id="prevRightSig">Principal</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="preview-caption">
                                <i class="fa-solid fa-circle-info" style="color: #3b82f6;"></i>
                                Real-time preview updates live as you edit template fields.
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-modal-cancel" onclick="closeCertModal()">Cancel</button>
                    <button type="submit" class="btn-modal-submit" id="modalSubmitBtn">Save Template</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const certModal = document.getElementById('templateModal');
        const modalTitle = document.getElementById('modalTitle');
        const modalAction = document.getElementById('modalAction');
        const modalTemplateId = document.getElementById('modalTemplateId');
        const tmplName = document.getElementById('tmplName');
        const tmplType = document.getElementById('tmplType');
        const tmplHeader = document.getElementById('tmplHeader');
        const tmplSubTitle = document.getElementById('tmplSubTitle');
        const tmplInstSubtitle = document.getElementById('tmplInstSubtitle');
        const tmplBody = document.getElementById('tmplBody');
        const tmplBgStyle = document.getElementById('tmplBgStyle');
        const tmplStatus = document.getElementById('tmplStatus');
        const tmplLeftSig = document.getElementById('tmplLeftSig');
        const tmplRightSig = document.getElementById('tmplRightSig');
        const tmplSealText = document.getElementById('tmplSealText');
        const tmplSealSubtext = document.getElementById('tmplSealSubtext');
        const tmplDateLabel = document.getElementById('tmplDateLabel');
        const tmplShowPhoto = document.getElementById('tmplShowPhoto');
        const modalSubmitBtn = document.getElementById('modalSubmitBtn');

        function updateLiveCertPreview() {
            const headerVal = tmplHeader.value.trim() || 'CERTIFICATE OF EXCELLENCE';
            const subTitleVal = tmplSubTitle.value.trim() || 'PROUDLY PRESENTED TO';
            const instSubVal = tmplInstSubtitle.value.trim() || 'Academic Excellence & Character Development';
            const bodyVal = tmplBody.value.trim() || 'For outstanding academic performance and exemplary conduct during the academic session.';
            const bgStyleVal = tmplBgStyle.value || 'gold-border';
            const certTypeVal = tmplType.value || 'student';
            const leftSigVal = tmplLeftSig.value.trim() || (certTypeVal === 'student' ? 'Class Teacher' : 'Coordinator');
            const rightSigVal = tmplRightSig.value.trim() || 'Principal';
            const sealVal = tmplSealText.value.trim() || 'OFFICIAL SEAL';
            const showPhoto = tmplShowPhoto.checked;

            document.getElementById('prevHeaderTitle').innerText = headerVal;
            document.getElementById('prevSubTitle').innerText = subTitleVal;
            if (document.getElementById('prevInstSubtitle')) document.getElementById('prevInstSubtitle').innerText = instSubVal;
            document.getElementById('prevBodyText').innerText = bodyVal;
            document.getElementById('prevLeftSig').innerText = leftSigVal;
            document.getElementById('prevRightSig').innerText = rightSigVal;
            if (document.getElementById('prevSealText')) document.getElementById('prevSealText').innerText = sealVal;

            if (certTypeVal === 'employee') {
                document.getElementById('prevRecipientName').innerText = 'PROF. MOHAMMED RAHMAN';
                document.getElementById('prevRecipientMeta').innerText = 'Senior Lecturer | Department of Computer Science';
            } else {
                document.getElementById('prevRecipientName').innerText = 'ABDUR RAHMAN';
                document.getElementById('prevRecipientMeta').innerText = 'Class: Ten | Roll: 01 | Reg: 2026-90412';
            }

            const photoBadge = document.getElementById('prevPhotoBadge');
            if (photoBadge) {
                photoBadge.style.display = showPhoto ? 'flex' : 'none';
            }

            const sheet = document.getElementById('liveCertSheet');
            if (sheet) {
                sheet.className = 'preview-cert-sheet border-' + bgStyleVal;
            }
        }

        // Attach real-time input and change listeners
        [tmplHeader, tmplSubTitle, tmplInstSubtitle, tmplBody, tmplLeftSig, tmplRightSig, tmplSealText, tmplSealSubtext, tmplDateLabel].forEach(el => {
            if (el) el.addEventListener('input', updateLiveCertPreview);
        });
        [tmplType, tmplBgStyle, tmplShowPhoto].forEach(el => {
            if (el) el.addEventListener('change', updateLiveCertPreview);
        });

        function openAddCertModal() {
            modalAction.value = 'add';
            modalTemplateId.value = '';
            modalTitle.innerHTML = '<i class="fa-solid fa-plus-circle" style="color: #f59e0b;"></i> Add Certificate Template';
            modalSubmitBtn.innerText = 'Save Template';

            tmplName.value = '';
            tmplType.value = 'student';
            tmplHeader.value = 'CERTIFICATE OF EXCELLENCE';
            tmplSubTitle.value = 'PROUDLY PRESENTED TO';
            tmplInstSubtitle.value = '';
            tmplBody.value = 'For outstanding academic performance and exemplary conduct during the academic session.';
            tmplBgStyle.value = 'gold-border';
            tmplStatus.value = 'active';
            tmplLeftSig.value = 'Class Teacher';
            tmplRightSig.value = 'Principal';
            tmplSealText.value = 'OFFICIAL SEAL';
            tmplSealSubtext.value = '';
            tmplDateLabel.value = 'Date:';
            tmplShowPhoto.checked = true;

            updateLiveCertPreview();
            certModal.classList.add('active');
        }

        function openEditCertModal(tmpl) {
            modalAction.value = 'edit';
            modalTemplateId.value = tmpl.id;
            modalTitle.innerHTML = '<i class="fa-solid fa-pencil" style="color: #f59e0b;"></i> Edit Certificate Template';
            modalSubmitBtn.innerText = 'Update Template';

            tmplName.value = tmpl.name || '';
            tmplType.value = tmpl.certificate_type || 'student';
            tmplHeader.value = tmpl.header_title || '';
            tmplSubTitle.value = tmpl.sub_title || '';
            tmplInstSubtitle.value = tmpl.institution_subtitle || '';
            tmplBody.value = tmpl.body_text || '';
            tmplBgStyle.value = tmpl.bg_style || 'gold-border';
            tmplStatus.value = tmpl.status || 'active';
            tmplLeftSig.value = tmpl.left_signature_title || '';
            tmplRightSig.value = tmpl.right_signature_title || '';
            tmplSealText.value = tmpl.seal_text || '';
            tmplSealSubtext.value = tmpl.seal_subtext || '';
            tmplDateLabel.value = tmpl.date_label || '';
            tmplShowPhoto.checked = (tmpl.show_photo == 1);

            updateLiveCertPreview();
            certModal.classList.add('active');
        }

        function closeCertModal() {
            certModal.classList.remove('active');
        }

        window.addEventListener('click', function(event) {
            if (event.target === certModal) {
                closeCertModal();
            }
        });

        function filterCertTable() {
            const query = document.getElementById('certSearch').value.toLowerCase();
            const selectedType = document.getElementById('certTypeFilter').value.toLowerCase();
            const selectedStatus = document.getElementById('statusFilter').value.toLowerCase();

            const rows = document.querySelectorAll('#certTable tbody tr');
            rows.forEach(row => {
                if (row.querySelector('.empty-state')) return;

                const text = row.innerText.toLowerCase();
                const type = (row.getAttribute('data-type') || '').toLowerCase();
                const status = (row.getAttribute('data-status') || '').toLowerCase();

                const matchQuery = !query || text.includes(query);
                const matchType = !selectedType || type === selectedType;
                const matchStatus = !selectedStatus || status === selectedStatus;

                if (matchQuery && matchType && matchStatus) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }
    </script>
</body>
</html>
