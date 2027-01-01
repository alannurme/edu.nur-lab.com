<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'ID Card Templates', 'institution' => $institution)); ?>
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

        .custom-tpl-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            text-align: left;
        }

        .custom-tpl-table thead th {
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

        .custom-tpl-table tbody tr {
            border-bottom: 1px solid #f1f5f9;
            transition: background 0.15s;
        }

        .custom-tpl-table tbody tr:hover {
            background: #f8fafc;
        }

        .custom-tpl-table tbody td {
            padding: 14px 18px;
            vertical-align: middle;
            color: var(--text-body);
        }

        .tpl-card-badge {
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

        .tpl-meta {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .tpl-name {
            font-weight: 700;
            color: var(--text-heading);
            font-size: 13.5px;
        }

        .tpl-sub {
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
            background: #fffbeb;
            color: #b45309;
            border: 1px solid #fde68a;
        }

        .badge-employee {
            background: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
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

        .color-preview-box {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 3px 8px;
            border-radius: 6px;
            background: #f8fafc;
            border: 1px solid var(--border-soft);
        }

        .color-swatch {
            width: 18px;
            height: 18px;
            border-radius: 4px;
            border: 1px solid rgba(0, 0, 0, 0.15);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
        }

        .color-hex {
            font-family: monospace;
            font-size: 11.5px;
            color: #475569;
            font-weight: 600;
        }

        .elements-tag-list {
            display: flex;
            align-items: center;
            gap: 4px;
            flex-wrap: wrap;
        }

        .elem-tag {
            font-size: 11px;
            padding: 2px 7px;
            border-radius: 4px;
            font-weight: 700;
            background: #f1f5f9;
            color: #475569;
            border: 1px solid #e2e8f0;
        }

        .elem-tag.active {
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
            width: 95%;
            max-width: 980px;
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

        .card-modal-layout {
            display: grid;
            grid-template-columns: 1fr 340px;
            gap: 24px;
            align-items: start;
        }

        @media (max-width: 860px) {
            .card-modal-layout {
                grid-template-columns: 1fr;
            }
        }

        /* Card Live Preview Box */
        .card-modal-preview-col {
            background: #f8fafc;
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-md);
            padding: 16px;
            display: flex;
            flex-direction: column;
            gap: 12px;
            align-items: center;
        }

        .card-preview-title-bar {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 13px;
            font-weight: 800;
            color: var(--brand-dark);
        }

        .preview-badge-cr80 {
            background: #eff6ff;
            color: #2563eb;
            border: 1px solid #bfdbfe;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 10.5px;
            font-weight: 700;
        }

        .live-cr80-card {
            width: 220px;
            height: 348px;
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            box-shadow: 0 10px 25px -5px rgba(0,0,0,0.12);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            position: relative;
            box-sizing: border-box;
            transition: all 0.2s ease;
        }

        .live-cr80-header {
            padding: 8px 10px;
            text-align: center;
            color: #ffffff;
            background: #f59e0b;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 2px;
            transition: background 0.2s;
        }

        .live-cr80-logo {
            max-height: 24px;
            max-width: 60px;
            object-fit: contain;
            display: block;
        }

        .live-cr80-school-name {
            font-size: 10px;
            font-weight: 800;
            line-height: 1.2;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .live-cr80-title-bar {
            background: rgba(0, 0, 0, 0.22);
            font-size: 8px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            padding: 2px 6px;
            border-radius: 3px;
            margin-top: 2px;
            display: inline-block;
        }

        .live-cr80-body {
            flex: 1;
            padding: 8px 10px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            position: relative;
        }

        .live-cr80-photo-wrap {
            width: 72px;
            height: 86px;
            border-radius: 6px;
            border: 2px solid #f59e0b;
            background: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            color: #94a3b8;
            margin-bottom: 6px;
            overflow: hidden;
            transition: border-color 0.2s;
        }

        .live-cr80-name {
            font-size: 12px;
            font-weight: 800;
            color: #0f172a;
            text-align: center;
            line-height: 1.2;
            margin-bottom: 2px;
        }

        .live-cr80-details {
            font-size: 9px;
            color: #475569;
            text-align: center;
            line-height: 1.4;
            font-weight: 600;
        }

        .live-cr80-bottom {
            width: 100%;
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            margin-top: 4px;
            padding-top: 4px;
            border-top: 1px dashed #e2e8f0;
        }

        .live-cr80-barcode {
            text-align: left;
        }

        .live-cr80-sign {
            text-align: right;
            max-width: 80px;
        }

        .live-cr80-sign img {
            max-height: 22px;
            max-width: 65px;
            object-fit: contain;
            display: block;
            margin-left: auto;
        }

        .live-cr80-sign-line {
            width: 65px;
            height: 1px;
            background: #64748b;
            margin-top: 2px;
            margin-left: auto;
        }

        .live-cr80-sign-label {
            font-size: 7.5px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
        }

        .live-cr80-footer-notice {
            background: #f1f5f9;
            padding: 3px 6px;
            font-size: 7.5px;
            color: #64748b;
            text-align: center;
            border-top: 1px solid #e2e8f0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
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
                            <i class="fa-solid fa-id-card" style="color: #f59e0b;"></i>
                            <span>ID Card Templates</span>
                        </h1>
                        <p class="page-subtitle">
                            Design and customize student and employee identity badge templates for <strong><?php echo htmlspecialchars(!empty($institution->school_name) ? $institution->school_name : ($institution->branch_name ?: 'Branch')); ?></strong>
                        </p>
                    </div>
                    <button type="button" class="btn-top-add" onclick="openAddTemplateModal()">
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
                $student_templates = 0;
                $employee_templates = 0;
                $active_templates = 0;
                foreach ($templates as $t) {
                    if ($t->card_type === 'student') $student_templates++;
                    if ($t->card_type === 'employee') $employee_templates++;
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
                            <div class="stat-label">Student ID Templates</div>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon stat-icon-purple">
                            <i class="fa-solid fa-user-tie"></i>
                        </div>
                        <div>
                            <div class="stat-value"><?php echo $employee_templates; ?></div>
                            <div class="stat-label">Employee ID Templates</div>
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
                            <i class="fa-solid fa-shapes" style="color: #f59e0b;"></i>
                            Configured Card Templates
                        </h2>
                        <div class="table-filters">
                            <input type="text" id="tplSearch" class="filter-input" placeholder="Search template name, title..." onkeyup="filterTemplateTable()" style="min-width: 220px;">
                            <select id="cardTypeFilter" class="filter-select" onchange="filterTemplateTable()">
                                <option value="">All Types</option>
                                <option value="student">Student ID</option>
                                <option value="employee">Employee ID</option>
                            </select>
                            <select id="statusFilter" class="filter-select" onchange="filterTemplateTable()">
                                <option value="">All Statuses</option>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>

                    <div style="overflow-x: auto;">
                        <table class="custom-tpl-table" id="templateTable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Template Name & Info</th>
                                    <th>Target Card Type</th>
                                    <th>Header Badge Title</th>
                                    <th>Color Palette</th>
                                    <th>Included Elements</th>
                                    <th>Status</th>
                                    <th style="text-align: right;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($templates)): ?>
                                    <?php foreach ($templates as $idx => $t): ?>
                                        <tr data-type="<?php echo strtolower((string)($t->card_type ?? '')); ?>" data-status="<?php echo strtolower((string)($t->status ?? '')); ?>">
                                            <td style="font-size: 12px; font-weight: 700; color: #94a3b8;">
                                                <?php echo str_pad($idx + 1, 2, '0', STR_PAD_LEFT); ?>
                                            </td>
                                            <td>
                                                <div class="tpl-meta">
                                                    <div class="tpl-card-badge">
                                                        <i class="fa-solid fa-id-badge"></i>
                                                    </div>
                                                    <div>
                                                        <div class="tpl-name"><?php echo htmlspecialchars((string)($t->name ?? '')); ?></div>
                                                        <div class="tpl-sub"><?php echo htmlspecialchars($t->footer_text ?: 'Default Footer Note'); ?></div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <?php if ($t->card_type === 'student'): ?>
                                                    <span class="badge-type badge-student"><i class="fa-solid fa-graduation-cap"></i> Student ID</span>
                                                <?php else: ?>
                                                    <span class="badge-type badge-employee"><i class="fa-solid fa-briefcase"></i> Employee ID</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <span style="font-weight: 800; color: #1e293b; font-size: 13px;"><?php echo htmlspecialchars((string)($t->title ?? '')); ?></span>
                                            </td>
                                            <td>
                                                <div style="display: flex; align-items: center; gap: 8px;">
                                                    <div class="color-preview-box" title="Header Color: <?php echo htmlspecialchars((string)($t->header_color ?? '')); ?>">
                                                        <span class="color-swatch" style="background: <?php echo htmlspecialchars((string)($t->header_color ?? '')); ?>;"></span>
                                                        <span class="color-hex"><?php echo htmlspecialchars((string)($t->header_color ?? '')); ?></span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="elements-tag-list">
                                                    <span class="elem-tag <?php echo !empty($t->logo_img) ? 'active' : ''; ?>" title="<?php echo !empty($t->logo_img) ? 'Custom logo uploaded' : 'Default school logo'; ?>">
                                                        <i class="fa-solid fa-image"></i> Logo <?php echo !empty($t->logo_img) ? '<i class="fa-solid fa-check" style="font-size: 10px; margin-left: 2px;"></i>' : ''; ?>
                                                    </span>
                                                    <span class="elem-tag <?php echo !empty($t->show_photo) ? 'active' : ''; ?>">
                                                        <i class="fa-solid fa-camera"></i> Photo
                                                    </span>
                                                    <span class="elem-tag <?php echo !empty($t->show_barcode) ? 'active' : ''; ?>">
                                                        <i class="fa-solid fa-barcode"></i> Barcode
                                                    </span>
                                                    <span class="elem-tag <?php echo !empty($t->show_signature) ? 'active' : ''; ?>" title="<?php echo !empty($t->signature_img) ? 'Signature image uploaded' : 'Default signature text'; ?>">
                                                        <i class="fa-solid fa-signature"></i> Sign <?php echo !empty($t->signature_img) ? '<i class="fa-solid fa-check" style="font-size: 10px; margin-left: 2px;"></i>' : ''; ?>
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
                                                    <button type="button" class="btn-act btn-act-edit" title="Edit Template" onclick='openEditTemplateModal(<?php echo json_encode($t, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP); ?>)'>
                                                        <i class="fa-solid fa-pencil"></i>
                                                    </button>
                                                    <form method="POST" action="<?php echo site_url('institution/card_template'); ?>" style="display: inline-block;" onsubmit="return confirm('Delete this ID Card template permanently?');">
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
                                        <td colspan="8">
                                            <div class="empty-state">
                                                <i class="fa-solid fa-id-card"></i>
                                                <h3 style="font-size: 15px; font-weight: 700; color: #475569; margin: 0 0 4px 0;">No Card Templates Found</h3>
                                                <p style="font-size: 13px; color: #94a3b8; margin: 0;">Click the "+ Add Template" button to create student or staff badge templates.</p>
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
    <div class="modal-overlay" id="templateModal">
        <div class="modal-box">
            <form method="POST" action="<?php echo site_url('institution/card_template'); ?>" enctype="multipart/form-data">
                <input type="hidden" name="action" id="modalAction" value="add">
                <input type="hidden" name="id" id="modalId" value="">

                <div class="modal-header">
                    <h3 class="modal-title" id="modalTitle">
                        <i class="fa-solid fa-id-card" style="color: #f59e0b;"></i>
                        Add ID Card Template
                    </h3>
                    <button type="button" class="modal-close-btn" onclick="closeTemplateModal()">&times;</button>
                </div>

                <div class="modal-body">
                    <div class="card-modal-layout">
                        <!-- Left: Form Controls -->
                        <div class="card-modal-form-col">
                            <div class="form-row form-group">
                                <div>
                                    <label class="form-label">Template Name <span style="color: #dc2626;">*</span></label>
                                    <input type="text" name="name" id="modalName" required class="form-control-custom" placeholder="e.g. Modern Student Card">
                                </div>
                                <div>
                                    <label class="form-label">Target Card Type <span style="color: #dc2626;">*</span></label>
                                    <select name="card_type" id="modalCardType" class="form-control-custom">
                                        <option value="student">Student ID Card</option>
                                        <option value="employee">Employee ID Card</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-row form-group">
                                <div>
                                    <label class="form-label">Header Card Title <span style="color: #dc2626;">*</span></label>
                                    <input type="text" name="title" id="modalHeaderTitle" required class="form-control-custom" value="STUDENT IDENTITY CARD">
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
                                    <label class="form-label">Front Subtitle / Motto</label>
                                    <input type="text" name="sub_title" id="modalSubTitle" class="form-control-custom" placeholder="e.g. Excellence in Education & Character" value="Excellence in Education">
                                </div>
                                <div>
                                    <label class="form-label">Signature Title / Designation</label>
                                    <input type="text" name="signature_title" id="modalSigTitle" class="form-control-custom" placeholder="e.g. Principal / Authority" value="Authorized Signature">
                                </div>
                            </div>

                            <div class="form-row form-group">
                                <div>
                                    <label class="form-label">Header Background Color</label>
                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <input type="color" name="header_color" id="modalHeaderColor" value="#f59e0b" style="height: 42px; width: 60px; padding: 2px; border-radius: 8px; border: 1px solid var(--border-soft); cursor: pointer;" onchange="updateColorText('modalHeaderColor', 'headerColorHex')">
                                        <input type="text" id="headerColorHex" value="#f59e0b" readonly class="form-control-custom" style="font-family: monospace; font-size: 13px;">
                                    </div>
                                </div>
                                <div>
                                    <label class="form-label">Card Background Color</label>
                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <input type="color" name="bg_color" id="modalBgColor" value="#ffffff" style="height: 42px; width: 60px; padding: 2px; border-radius: 8px; border: 1px solid var(--border-soft); cursor: pointer;" onchange="updateColorText('modalBgColor', 'bgColorHex')">
                                        <input type="text" id="bgColorHex" value="#ffffff" readonly class="form-control-custom" style="font-family: monospace; font-size: 13px;">
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Front Footer Notice</label>
                                <input type="text" name="footer_text" id="modalFooterText" class="form-control-custom" placeholder="e.g. If found, please return to school office." value="If found, please return to school office.">
                            </div>

                            <!-- Back Side Customization Section -->
                            <div class="form-group" style="background: #f1f5f9; border: 1px solid #cbd5e1; border-radius: 12px; padding: 14px 16px;">
                                <div style="margin-bottom: 10px;">
                                    <span style="font-weight: 800; font-size: 13px; color: #1e293b; display: flex; align-items: center; gap: 6px;">
                                        <i class="fa-solid fa-file-contract" style="color: #2563eb;"></i>
                                        Back Side Text & Terms (কার্ডের পেছনের তথ্য ও শর্তাবলী)
                                    </span>
                                    <span style="font-size: 11.5px; color: #64748b;">কার্ডের পেছনের সকল টেক্সট ও নিয়মাবলী এখান থেকে প্রয়োজনমত পরিবর্তন করতে পারেন</span>
                                </div>

                                <div class="form-group" style="margin-bottom: 10px;">
                                    <label class="form-label" style="font-size: 11.5px;">Back Header Title</label>
                                    <input type="text" name="back_title" id="modalBackTitle" class="form-control-custom" placeholder="e.g. TERMS & CONDITIONS / জরুরি নির্দেশনাবলী" value="TERMS & CONDITIONS">
                                </div>

                                <div class="form-group" style="margin-bottom: 10px;">
                                    <label class="form-label" style="font-size: 11.5px;">Back Rules & Instructions (প্রতি লাইনে একটি নিয়ম/শর্ত)</label>
                                    <textarea name="back_instructions" id="modalBackInstructions" rows="3" class="form-control-custom" style="resize: vertical; font-size: 12.5px;" placeholder="1. This card is non-transferable...&#10;2. Loss of card must be reported immediately...&#10;3. Must be produced on demand..."></textarea>
                                </div>

                                <div class="form-row form-group" style="margin-bottom: 0;">
                                    <div>
                                        <label class="form-label" style="font-size: 11.5px;">Back Return Heading</label>
                                        <input type="text" name="back_return_text" id="modalBackReturnText" class="form-control-custom" placeholder="e.g. If found, please return to:" value="If found, please return to:">
                                    </div>
                                    <div>
                                        <label class="form-label" style="font-size: 11.5px;">Emergency Contact / Hotline</label>
                                        <input type="text" name="back_contact_text" id="modalBackContactText" class="form-control-custom" placeholder="e.g. Phone: 01700-000000 | info@school.edu">
                                    </div>
                                </div>
                            </div>

                            <!-- School / Card Logo Upload Section with 2 Options -->
                            <div class="form-group" style="background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 12px; padding: 14px 16px;">
                                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px;">
                                    <label class="form-label" style="margin: 0; font-weight: 700; color: #1e293b; display: flex; align-items: center; gap: 6px;">
                                        <i class="fa-solid fa-graduation-cap" style="color: #2563eb;"></i>
                                        School / Card Logo (লোগো আপলোড)
                                    </label>
                                    <span style="font-size: 11px; color: #64748b; font-weight: 600;">PNG / JPG / WEBP (Transparent PNG recommended)</span>
                                </div>

                                <!-- 2 Option Toggle Buttons -->
                                <div class="sig-opt-bar" style="margin-bottom: 10px;">
                                    <button type="button" class="sig-opt-btn active" id="btn_logo_opt_local" onclick="switchCardLogoSource('local')">
                                        <i class="fa-solid fa-cloud-arrow-up"></i> Upload from Computer
                                    </button>
                                    <button type="button" class="sig-opt-btn" id="btn_logo_opt_fm" onclick="switchCardLogoSource('fm')">
                                        <i class="fa-solid fa-folder-open"></i> Choose from File Manager
                                    </button>
                                </div>

                                <div style="display: flex; align-items: center; gap: 14px; flex-wrap: wrap;">
                                    <div id="logoLocalInputWrap" style="flex: 1; min-width: 220px;">
                                        <input type="file" name="logo_image" id="modalLogoFile" accept="image/png, image/jpeg, image/webp, image/svg+xml" class="form-control-custom" style="padding: 7px 12px; width: 100%;" onchange="previewLogoImage(this)">
                                    </div>
                                    <div id="logoFmInputWrap" style="display: none; flex: 1; min-width: 220px; align-items: center; gap: 8px;">
                                        <input type="hidden" name="logo_image_file_manager" id="modalLogoFmVal" value="">
                                        <button type="button" onclick="openFmModal('logo')" style="padding: 8px 14px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 12.5px; font-weight: 700; color: #1e293b; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                                            <i class="fa-solid fa-folder-open text-blue-500"></i> Browse File Manager
                                        </button>
                                        <span id="logoFmSelectedName" style="font-size: 12px; color: #64748b; font-weight: 600;">No file selected</span>
                                    </div>

                                    <input type="hidden" name="remove_logo" id="removeLogoFlag" value="0">
                                    <div id="logoPreviewWrap" style="display: none; align-items: center; gap: 8px; background: #ffffff; padding: 4px 10px; border-radius: 8px; border: 1px solid #e2e8f0;">
                                        <img id="logoPreviewImg" src="" alt="Logo" style="max-height: 38px; max-width: 80px; object-fit: contain;">
                                        <span id="logoPreviewLabel" style="font-size: 11px; color: #059669; font-weight: 700;">Uploaded</span>
                                        <button type="button" onclick="clearSelectedLogo()" title="Remove Logo" style="background: none; border: none; color: #dc2626; cursor: pointer; padding: 2px 4px; font-size: 14px;">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Signature Upload Section with 2 Options -->
                            <div class="form-group" style="background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 12px; padding: 14px 16px;">
                                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px;">
                                    <label class="form-label" style="margin: 0; font-weight: 700; color: #1e293b; display: flex; align-items: center; gap: 6px;">
                                        <i class="fa-solid fa-signature" style="color: #f59e0b;"></i>
                                        Authorized Signature Image (স্বাক্ষর আপলোড)
                                    </label>
                                    <span style="font-size: 11px; color: #64748b; font-weight: 600;">PNG / JPG (Transparent PNG recommended)</span>
                                </div>

                                <!-- 2 Option Toggle Buttons -->
                                <div class="sig-opt-bar">
                                    <button type="button" class="sig-opt-btn active" id="btn_sig_opt_local" onclick="switchCardSigSource('local')">
                                        <i class="fa-solid fa-cloud-arrow-up"></i> Upload from Computer
                                    </button>
                                    <button type="button" class="sig-opt-btn" id="btn_sig_opt_fm" onclick="switchCardSigSource('fm')">
                                        <i class="fa-solid fa-folder-open"></i> Choose from File Manager
                                    </button>
                                </div>

                                <div style="display: flex; align-items: center; gap: 14px; flex-wrap: wrap;">
                                    <div id="sigLocalInputWrap" style="flex: 1; min-width: 220px;">
                                        <input type="file" name="signature_image" id="modalSignatureFile" accept="image/png, image/jpeg, image/webp" class="form-control-custom" style="padding: 7px 12px; width: 100%;" onchange="previewSignatureImage(this)">
                                    </div>
                                    <div id="sigFmInputWrap" style="display: none; flex: 1; min-width: 220px; align-items: center; gap: 8px;">
                                        <input type="hidden" name="signature_image_file_manager" id="modalSigFmVal" value="">
                                        <button type="button" onclick="openFmModal('signature')" style="padding: 8px 14px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 12.5px; font-weight: 700; color: #1e293b; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                                            <i class="fa-solid fa-folder-open text-amber-500"></i> Browse File Manager
                                        </button>
                                        <span id="sigFmSelectedName" style="font-size: 12px; color: #64748b; font-weight: 600;">No file selected</span>
                                    </div>

                                    <div id="signaturePreviewWrap" style="display: none; align-items: center; gap: 8px; background: #ffffff; padding: 4px 10px; border-radius: 8px; border: 1px solid #e2e8f0;">
                                        <img id="signaturePreviewImg" src="" alt="Signature" style="max-height: 38px; max-width: 130px; object-fit: contain;">
                                        <span id="signaturePreviewLabel" style="font-size: 11px; color: #059669; font-weight: 700;">Uploaded</span>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group" style="margin-bottom: 0;">
                                <label class="form-label">Display Badge Elements</label>
                                <div class="checkbox-group">
                                    <label class="checkbox-label">
                                        <input type="checkbox" name="show_photo" id="modalShowPhoto" value="1" checked style="accent-color: #f59e0b; width: 16px; height: 16px;">
                                        <span>Show Photo</span>
                                    </label>
                                    <label class="checkbox-label">
                                        <input type="checkbox" name="show_barcode" id="modalShowBarcode" value="1" checked style="accent-color: #f59e0b; width: 16px; height: 16px;">
                                        <span>Show Barcode</span>
                                    </label>
                                    <label class="checkbox-label">
                                        <input type="checkbox" name="show_signature" id="modalShowSignature" value="1" checked style="accent-color: #f59e0b; width: 16px; height: 16px;">
                                        <span>Print Signature Block</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Right: Live CR80 Card Preview -->
                        <div class="card-modal-preview-col">
                            <div class="card-preview-title-bar">
                                <span><i class="fa-solid fa-eye" style="color: #f59e0b; margin-right: 6px;"></i> Live Preview</span>
                                <span class="preview-badge-cr80">CR80 (54×85.6mm)</span>
                            </div>

                            <div id="liveCr80Card" class="live-cr80-card">
                                <!-- Header -->
                                <div id="liveCr80Header" class="live-cr80-header">
                                    <img id="liveCr80LogoImg" class="live-cr80-logo" src="<?php echo !empty($institution->logo) ? base_url('uploads/' . $institution->logo) : ''; ?>" alt="Logo" style="<?php echo !empty($institution->logo) ? '' : 'display: none;'; ?>">
                                    <?php
                                    $tpl_school_name = !empty($institution->school_name) ? trim((string)$institution->school_name) : 'School Name';
                                    $tpl_branch_name = !empty($institution->branch_name) ? trim((string)$institution->branch_name) : '';
                                    if (strtolower($tpl_branch_name) === strtolower($tpl_school_name)) { $tpl_branch_name = ''; }
                                    ?>
                                    <div class="live-cr80-school-name"><?php echo htmlspecialchars($tpl_school_name); ?></div>
                                    <?php if ($tpl_branch_name !== ''): ?>
                                        <div style="font-size: 9px; font-weight: 700; opacity: 0.9; margin-top: 1px;"><?php echo htmlspecialchars($tpl_branch_name); ?></div>
                                    <?php endif; ?>
                                    <div class="live-cr80-school-sub" id="liveCr80SubTitle" style="font-size: 7.5px; opacity: 0.85; margin: 1px 0;">Excellence in Education</div>
                                    <div class="live-cr80-title-bar" id="liveCr80TitleBar">STUDENT IDENTITY CARD</div>
                                </div>

                                <!-- Body -->
                                <?php
                                    $pv_name = !empty($sample_student) ? strtoupper(trim(($sample_student->first_name ?? '') . ' ' . ($sample_student->last_name ?? ''))) : 'SAMPLE STUDENT';
                                    $pv_cls  = !empty($sample_student->class_name) ? $sample_student->class_name : 'Class';
                                    $pv_roll = !empty($sample_student->roll_no) ? $sample_student->roll_no : '-';
                                    $pv_id   = !empty($sample_student->admission_no) ? $sample_student->admission_no : (!empty($sample_student->id) ? ('STD-' . $sample_student->id) : 'ID-0001');
                                    $pv_bg   = !empty($sample_student->blood_group) ? $sample_student->blood_group : 'N/A';
                                    $pv_photo = (!empty($sample_student->photo) && file_exists(FCPATH . ltrim($sample_student->photo, '/'))) ? base_url($sample_student->photo) : '';
                                ?>
                                <div id="liveCr80Body" class="live-cr80-body">
                                    <div class="live-cr80-photo-wrap" id="liveCr80PhotoWrap">
                                        <?php if ($pv_photo): ?>
                                            <img src="<?php echo $pv_photo; ?>" alt="Student" style="width:100%; height:100%; object-fit:cover;">
                                        <?php else: ?>
                                            <i class="fa-solid fa-user"></i>
                                        <?php endif; ?>
                                    </div>
                                    <div class="live-cr80-name" id="liveCr80Name"><?php echo htmlspecialchars($pv_name); ?></div>
                                    <div class="live-cr80-details" id="liveCr80Details">
                                        <div>Class: <?php echo htmlspecialchars($pv_cls); ?> | Roll: <?php echo htmlspecialchars($pv_roll); ?></div>
                                        <div>ID: <?php echo htmlspecialchars($pv_id); ?></div>
                                        <div>Blood: <?php echo htmlspecialchars($pv_bg); ?> | Valid: Dec <?php echo date('Y'); ?></div>
                                    </div>

                                    <!-- Bottom elements -->
                                    <div class="live-cr80-bottom">
                                        <div class="live-cr80-barcode" id="liveCr80BarcodeWrap">
                                            <i class="fa-solid fa-barcode"></i>
                                        </div>
                                        <div class="live-cr80-sign" id="liveCr80SignWrap">
                                            <img id="liveCr80SignImg" src="" alt="Sign" style="display: none;">
                                            <div class="live-cr80-sign-line"></div>
                                            <div class="live-cr80-sign-label" id="liveCr80SignLabel">Authority</div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Footer Notice -->
                                <div class="live-cr80-footer-notice" id="liveCr80FooterNotice">
                                    If found, please return to school office.
                                </div>
                            </div>

                            <div style="font-size: 11px; color: #64748b; text-align: center;">
                                <i class="fa-solid fa-circle-info" style="color: #3b82f6;"></i>
                                Real-time preview updates live as you adjust colors and options.
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-modal-cancel" onclick="closeTemplateModal()">Cancel</button>
                    <button type="submit" class="btn-modal-submit" id="modalSubmitBtn">Create Template</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const templateModal = document.getElementById('templateModal');
        const modalAction = document.getElementById('modalAction');
        const modalId = document.getElementById('modalId');
        const modalTitle = document.getElementById('modalTitle');
        const modalName = document.getElementById('modalName');
        const modalCardType = document.getElementById('modalCardType');
        const modalHeaderTitle = document.getElementById('modalHeaderTitle');
        const modalStatus = document.getElementById('modalStatus');
        const modalHeaderColor = document.getElementById('modalHeaderColor');
        const headerColorHex = document.getElementById('headerColorHex');
        const modalBgColor = document.getElementById('modalBgColor');
        const bgColorHex = document.getElementById('bgColorHex');
        const modalFooterText = document.getElementById('modalFooterText');
        const modalSubTitle = document.getElementById('modalSubTitle');
        const modalSigTitle = document.getElementById('modalSigTitle');
        const modalBackTitle = document.getElementById('modalBackTitle');
        const modalBackInstructions = document.getElementById('modalBackInstructions');
        const modalBackReturnText = document.getElementById('modalBackReturnText');
        const modalBackContactText = document.getElementById('modalBackContactText');
        const modalShowPhoto = document.getElementById('modalShowPhoto');
        const modalShowBarcode = document.getElementById('modalShowBarcode');
        const modalShowSignature = document.getElementById('modalShowSignature');

        // Signature elements
        const modalSignatureFile = document.getElementById('modalSignatureFile');
        const signaturePreviewWrap = document.getElementById('signaturePreviewWrap');
        const signaturePreviewImg = document.getElementById('signaturePreviewImg');
        const signaturePreviewLabel = document.getElementById('signaturePreviewLabel');

        // Logo elements
        const modalLogoFile = document.getElementById('modalLogoFile');
        const logoPreviewWrap = document.getElementById('logoPreviewWrap');
        const logoPreviewImg = document.getElementById('logoPreviewImg');
        const logoPreviewLabel = document.getElementById('logoPreviewLabel');
        const removeLogoFlag = document.getElementById('removeLogoFlag');

        const uploadBaseUrl = '<?php echo base_url('uploads/'); ?>';

        function updateColorText(pickerId, hexId) {
            document.getElementById(hexId).value = document.getElementById(pickerId).value;
            updateLiveCardPreview();
        }

        // Live preview for signature
        function previewSignatureImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    signaturePreviewImg.src = e.target.result;
                    signaturePreviewLabel.innerText = 'New Selected';
                    signaturePreviewWrap.style.display = 'inline-flex';
                    updateLiveCardPreview();
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        // Live preview for logo
        function previewLogoImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    logoPreviewImg.src = e.target.result;
                    logoPreviewLabel.innerText = 'New Selected';
                    logoPreviewWrap.style.display = 'inline-flex';
                    if (removeLogoFlag) removeLogoFlag.value = '0';
                    updateLiveCardPreview();
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        function clearSelectedLogo() {
            if (modalLogoFile) modalLogoFile.value = '';
            document.getElementById('modalLogoFmVal').value = '';
            document.getElementById('logoFmSelectedName').innerText = 'No file selected';
            if (logoPreviewWrap) logoPreviewWrap.style.display = 'none';
            if (logoPreviewImg) logoPreviewImg.src = '';
            if (removeLogoFlag) removeLogoFlag.value = '1';
            updateLiveCardPreview();
        }

        // Toggle Signature Source
        let currentCardSigSource = 'local';
        function switchCardSigSource(mode) {
            currentCardSigSource = mode;
            const btnLocal = document.getElementById('btn_sig_opt_local');
            const btnFm    = document.getElementById('btn_sig_opt_fm');
            const localWrap = document.getElementById('sigLocalInputWrap');
            const fmWrap    = document.getElementById('sigFmInputWrap');

            if (mode === 'local') {
                btnLocal.classList.add('active');
                btnFm.classList.remove('active');
                localWrap.style.display = 'block';
                fmWrap.style.display = 'none';
                document.getElementById('modalSigFmVal').value = '';
                document.getElementById('sigFmSelectedName').innerText = 'No file selected';
            } else {
                btnFm.classList.add('active');
                btnLocal.classList.remove('active');
                localWrap.style.display = 'none';
                fmWrap.style.display = 'flex';
                openFmModal('signature');
            }
        }

        // Toggle Logo Source
        let currentCardLogoSource = 'local';
        function switchCardLogoSource(mode) {
            currentCardLogoSource = mode;
            const btnLocal = document.getElementById('btn_logo_opt_local');
            const btnFm    = document.getElementById('btn_logo_opt_fm');
            const localWrap = document.getElementById('logoLocalInputWrap');
            const fmWrap    = document.getElementById('logoFmInputWrap');

            if (mode === 'local') {
                btnLocal.classList.add('active');
                btnFm.classList.remove('active');
                localWrap.style.display = 'block';
                fmWrap.style.display = 'none';
                document.getElementById('modalLogoFmVal').value = '';
                document.getElementById('logoFmSelectedName').innerText = 'No file selected';
            } else {
                btnFm.classList.add('active');
                btnLocal.classList.remove('active');
                localWrap.style.display = 'none';
                fmWrap.style.display = 'flex';
                openFmModal('logo');
            }
        }

        let fmTarget = 'signature';
        function openFmModal(target) {
            fmTarget = target || 'signature';
            const modalTitleElem = document.querySelector('.fm-modal-title');
            if (modalTitleElem) {
                if (fmTarget === 'logo') {
                    modalTitleElem.innerHTML = '<i class="fa-solid fa-folder-open" style="color: #2563eb;"></i> Campus File Manager - Select Card Logo';
                } else {
                    modalTitleElem.innerHTML = '<i class="fa-solid fa-folder-open" style="color: #f59e0b;"></i> Campus File Manager - Select Signature Image';
                }
            }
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

        function selectFmSignature(element) {
            const relPath = element.getAttribute('data-rel');
            const imgUrl  = element.getAttribute('data-url');
            const imgName = element.getAttribute('data-name');

            if (fmTarget === 'logo') {
                document.getElementById('modalLogoFmVal').value = relPath;
                if (modalLogoFile) modalLogoFile.value = '';
                document.getElementById('logoFmSelectedName').innerText = imgName;
                logoPreviewImg.src = imgUrl;
                logoPreviewLabel.innerText = 'Selected (FM)';
                logoPreviewWrap.style.display = 'inline-flex';
                if (removeLogoFlag) removeLogoFlag.value = '0';
            } else {
                document.getElementById('modalSigFmVal').value = relPath;
                if (modalSignatureFile) modalSignatureFile.value = '';
                document.getElementById('sigFmSelectedName').innerText = imgName;
                signaturePreviewImg.src = imgUrl;
                signaturePreviewLabel.innerText = 'Selected (FM)';
                signaturePreviewWrap.style.display = 'inline-flex';
            }

            closeFmModal();
            updateLiveCardPreview();
        }

        function updateLiveCardPreview() {
            const cardType = modalCardType.value;
            const headerTitle = modalHeaderTitle.value.trim() || (cardType === 'employee' ? 'EMPLOYEE IDENTITY CARD' : 'STUDENT IDENTITY CARD');
            const headerColor = modalHeaderColor.value || '#f59e0b';
            const bgColor = modalBgColor.value || '#ffffff';
            const footerText = modalFooterText.value.trim() || 'If found, please return to school office.';
            const showPhoto = modalShowPhoto.checked;
            const showBarcode = modalShowBarcode.checked;
            const showSignature = modalShowSignature.checked;

            const liveHeader = document.getElementById('liveCr80Header');
            if (liveHeader) liveHeader.style.backgroundColor = headerColor;

            const liveBody = document.getElementById('liveCr80Body');
            if (liveBody) liveBody.style.backgroundColor = bgColor;

            const liveTitle = document.getElementById('liveCr80TitleBar');
            if (liveTitle) liveTitle.innerText = headerTitle;

            const subTitle = modalSubTitle.value.trim() || '';
            const liveSubTitle = document.getElementById('liveCr80SubTitle');
            if (liveSubTitle) {
                liveSubTitle.innerText = subTitle;
                liveSubTitle.style.display = subTitle ? 'block' : 'none';
            }

            const sigTitle = modalSigTitle.value.trim() || 'Authority';
            const liveSignLabel = document.getElementById('liveCr80SignLabel');
            if (liveSignLabel) liveSignLabel.innerText = sigTitle;

            const liveFooter = document.getElementById('liveCr80FooterNotice');
            if (liveFooter) liveFooter.innerText = footerText;

            const livePhotoWrap = document.getElementById('liveCr80PhotoWrap');
            if (livePhotoWrap) {
                livePhotoWrap.style.display = showPhoto ? 'flex' : 'none';
                livePhotoWrap.style.borderColor = headerColor;
            }

            const liveBarcode = document.getElementById('liveCr80BarcodeWrap');
            if (liveBarcode) liveBarcode.style.display = showBarcode ? 'block' : 'none';

            const liveSignWrap = document.getElementById('liveCr80SignWrap');
            if (liveSignWrap) liveSignWrap.style.display = showSignature ? 'block' : 'none';

            const liveName = document.getElementById('liveCr80Name');
            const liveDetails = document.getElementById('liveCr80Details');
            if (cardType === 'employee') {
                if (liveName) liveName.innerText = 'PROF. TAHMID ALAM';
                if (liveDetails) liveDetails.innerHTML = '<div>Dept: Computer Science</div><div>ID: EMP-2026-0012</div><div>Blood: O+ | Permanent</div>';
            } else {
                if (liveName) liveName.innerText = 'ARIFUR RAHMAN';
                if (liveDetails) liveDetails.innerHTML = '<div>Class: 10 | Roll: 01</div><div>ID: STD-2026-0042</div><div>Blood: B+ | Valid: Dec 2026</div>';
            }

            const liveLogo = document.getElementById('liveCr80LogoImg');
            if (liveLogo) {
                if (logoPreviewImg && logoPreviewImg.src && logoPreviewWrap && logoPreviewWrap.style.display !== 'none') {
                    liveLogo.src = logoPreviewImg.src;
                    liveLogo.style.display = 'block';
                } else if (removeLogoFlag && removeLogoFlag.value === '1') {
                    liveLogo.style.display = 'none';
                }
            }

            const liveSignImg = document.getElementById('liveCr80SignImg');
            if (liveSignImg) {
                if (signaturePreviewImg && signaturePreviewImg.src && signaturePreviewWrap && signaturePreviewWrap.style.display !== 'none') {
                    liveSignImg.src = signaturePreviewImg.src;
                    liveSignImg.style.display = 'block';
                } else {
                    liveSignImg.style.display = 'none';
                }
            }
        }

        // Live input listeners
        [modalHeaderTitle, modalFooterText, modalSubTitle, modalSigTitle].forEach(el => {
            if (el) el.addEventListener('input', updateLiveCardPreview);
        });
        [modalCardType, modalHeaderColor, modalBgColor, modalShowPhoto, modalShowBarcode, modalShowSignature].forEach(el => {
            el.addEventListener('change', updateLiveCardPreview);
        });

        function openAddTemplateModal() {
            modalAction.value = 'add';
            modalId.value = '';
            modalTitle.innerHTML = '<i class="fa-solid fa-plus-circle" style="color: #f59e0b;"></i> Add ID Card Template';
            modalSubmitBtn.innerText = 'Create Template';

            modalName.value = '';
            modalCardType.value = 'student';
            modalHeaderTitle.value = 'STUDENT IDENTITY CARD';
            modalStatus.value = 'active';
            modalHeaderColor.value = '#f59e0b';
            headerColorHex.value = '#f59e0b';
            modalBgColor.value = '#ffffff';
            bgColorHex.value = '#ffffff';
            modalFooterText.value = 'If found, please return to school office.';
            modalSubTitle.value = 'Excellence in Education';
            modalSigTitle.value = 'Authorized Signature';
            modalBackTitle.value = 'TERMS & CONDITIONS';
            modalBackInstructions.value = "1. This card is non-transferable and property of the institution.\n2. Loss of card must be reported immediately.\n3. Must be produced on demand.";
            modalBackReturnText.value = 'If found, please return to:';
            modalBackContactText.value = '';
            modalShowPhoto.checked = true;
            modalShowBarcode.checked = true;
            modalShowSignature.checked = true;

            // Reset Signature Upload & Source
            switchCardSigSource('local');
            if (modalSignatureFile) modalSignatureFile.value = '';
            if (signaturePreviewWrap) signaturePreviewWrap.style.display = 'none';
            if (signaturePreviewImg) signaturePreviewImg.src = '';

            // Reset Logo Upload & Source
            switchCardLogoSource('local');
            if (modalLogoFile) modalLogoFile.value = '';
            if (logoPreviewWrap) logoPreviewWrap.style.display = 'none';
            if (logoPreviewImg) logoPreviewImg.src = '';
            if (removeLogoFlag) removeLogoFlag.value = '0';

            updateLiveCardPreview();
            templateModal.classList.add('active');
        }

        function openEditTemplateModal(t) {
            modalAction.value = 'edit';
            modalId.value = t.id;
            modalTitle.innerHTML = '<i class="fa-solid fa-pencil" style="color: #f59e0b;"></i> Edit ID Card Template';
            modalSubmitBtn.innerText = 'Update Template';

            modalName.value = t.name || '';
            modalCardType.value = t.card_type || 'student';
            modalHeaderTitle.value = t.title || '';
            modalSubTitle.value = t.sub_title || 'Excellence in Education';
            modalSigTitle.value = t.signature_title || 'Authorized Signature';
            modalBackTitle.value = t.back_title || 'TERMS & CONDITIONS';
            modalBackInstructions.value = t.back_instructions || '';
            modalBackReturnText.value = t.back_return_text || 'If found, please return to:';
            modalBackContactText.value = t.back_contact_text || '';
            modalStatus.value = t.status || 'active';
            modalHeaderColor.value = t.header_color || '#f59e0b';
            headerColorHex.value = t.header_color || '#f59e0b';
            modalBgColor.value = t.bg_color || '#ffffff';
            bgColorHex.value = t.bg_color || '#ffffff';
            modalFooterText.value = t.footer_text || '';
            modalShowPhoto.checked = (t.show_photo == 1);
            modalShowBarcode.checked = (t.show_barcode == 1);
            modalShowSignature.checked = (t.show_signature == 1);

            // Handle Existing Signature Preview & Reset Source
            switchCardSigSource('local');
            if (modalSignatureFile) modalSignatureFile.value = '';
            if (t.signature_img) {
                signaturePreviewImg.src = uploadBaseUrl + t.signature_img;
                signaturePreviewLabel.innerText = 'Current Sign';
                signaturePreviewWrap.style.display = 'inline-flex';
            } else {
                signaturePreviewWrap.style.display = 'none';
                signaturePreviewImg.src = '';
            }

            // Handle Existing Logo Preview & Reset Source
            switchCardLogoSource('local');
            if (modalLogoFile) modalLogoFile.value = '';
            if (removeLogoFlag) removeLogoFlag.value = '0';
            if (t.logo_img) {
                logoPreviewImg.src = uploadBaseUrl + t.logo_img;
                logoPreviewLabel.innerText = 'Current Logo';
                logoPreviewWrap.style.display = 'inline-flex';
            } else {
                logoPreviewWrap.style.display = 'none';
                logoPreviewImg.src = '';
            }

            updateLiveCardPreview();
            templateModal.classList.add('active');
        }

        function closeTemplateModal() {
            templateModal.classList.remove('active');
        }

        window.addEventListener('click', function(e) {
            if (e.target === templateModal) {
                closeTemplateModal();
            }
        });

        function filterTemplateTable() {
            const query = document.getElementById('tplSearch').value.toLowerCase();
            const selectedType = document.getElementById('cardTypeFilter').value.toLowerCase();
            const selectedStatus = document.getElementById('statusFilter').value.toLowerCase();

            const rows = document.querySelectorAll('#templateTable tbody tr');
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

    <!-- Campus File Manager Modal for Card Template Signature -->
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
                            <div class="fm-grid-item" data-name="<?php echo strtolower(htmlspecialchars($img['name'])); ?>" data-rel="<?php echo htmlspecialchars($img['rel_path']); ?>" data-url="<?php echo htmlspecialchars($img['url']); ?>" onclick="selectFmSignature(this)">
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
