<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Homework Management', 'institution' => $institution)); ?>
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
            box-shadow: 0 4px 14px rgba(245, 158, 11, 0.3);
            transition: all 0.2s ease;
        }

        .btn-top-add:hover {
            transform: translateY(-1.5px);
            box-shadow: 0 6px 18px rgba(245, 158, 11, 0.4);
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
        .stat-icon-blue { background: #eff6ff; color: #2563eb; }
        .stat-icon-emerald { background: #ecfdf5; color: #059669; }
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

        /* Filter Controls Panel */
        .filter-panel-card {
            background: var(--card-bg);
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-soft);
            box-shadow: var(--shadow-card);
            padding: 18px 22px;
            margin-bottom: 24px;
        }

        .filter-form-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr) 210px;
            gap: 16px;
            align-items: flex-end;
        }

        .filter-actions-group {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
        }

        .filter-actions-group .btn-filter,
        .filter-actions-group .btn-reset {
            flex: 1;
            width: 100%;
        }

        @media (max-width: 992px) {
            .filter-form-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 12px;
            }
            .filter-actions-group {
                grid-column: 1 / -1;
            }
        }

        @media (max-width: 600px) {
            .filter-form-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }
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

        .btn-filter {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #ffffff;
            border: none;
            height: 42px;
            border-radius: var(--radius-md);
            font-weight: 700;
            font-size: 13.5px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.2s ease;
        }

        .btn-filter:hover {
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
        }

        .btn-reset {
            background: #f1f5f9;
            color: #475569;
            border: 1px solid var(--border-soft);
            height: 42px;
            border-radius: var(--radius-md);
            font-weight: 700;
            font-size: 13.5px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: all 0.2s ease;
        }

        .btn-reset:hover {
            background: #e2e8f0;
            color: var(--brand-dark);
        }

        /* Content Card */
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
            min-width: 250px;
        }

        .search-box-wrap i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 13px;
        }

        .search-input {
            width: 100%;
            padding: 8px 14px 8px 36px;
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

        /* Table */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        .homework-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .homework-table th {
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

        .homework-table td {
            padding: 16px 20px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 13.5px;
            color: var(--brand-dark);
            vertical-align: middle;
        }

        .homework-table tr:hover {
            background-color: #fafbfc;
        }

        .badge-status {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11.5px;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .badge-active { background: #e0f2fe; color: #0284c7; border: 1px solid #bae6fd; }
        .badge-evaluated { background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; }
        .badge-closed { background: #f1f5f9; color: #64748b; border: 1px solid #e2e8f0; }

        .btn-doc {
            background: #f8fafc;
            color: #334155;
            padding: 5px 12px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 12px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border: 1px solid var(--border-soft);
            transition: all 0.2s ease;
        }

        .btn-doc:hover {
            background: #e2e8f0;
            color: var(--brand-dark);
        }

        .action-btn {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
            font-size: 12px;
        }

        .edit-btn { background: #fef3c7; color: #d97706; margin-right: 6px; }
        .edit-btn:hover { background: #fde68a; }
        .delete-btn { background: #fee2e2; color: #dc2626; }
        .delete-btn:hover { background: #fecaca; }

        /* Modal Dialog */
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
            max-width: 640px;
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
            max-height: 75vh;
            overflow-y: auto;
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
            background: #fffbeb;
            color: #d97706;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            margin-bottom: 16px;
        }

        /* Modal Grids */
        .modal-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 16px;
        }
        .modal-grid-2-1 {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 16px;
            margin-bottom: 16px;
        }

        /* Mobile Cards View */
        .homework-desktop-table {
            display: block;
        }
        .homework-mobile-list {
            display: none;
        }
        .hw-mobile-card {
            background: #ffffff;
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-md);
            padding: 14px 16px;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
            display: flex;
            flex-direction: column;
            gap: 10px;
            transition: all 0.2s ease;
        }
        .hw-mobile-card:hover {
            border-color: #cbd5e1;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.08);
        }
        .hw-mobile-card-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 10px;
        }
        .hw-mobile-title-wrap {
            flex: 1;
            min-width: 0;
        }
        .hw-mobile-title {
            font-size: 14.5px;
            font-weight: 800;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 8px;
            word-break: break-word;
        }
        .hw-mobile-desc {
            font-size: 12px;
            color: var(--text-muted);
            margin-top: 3px;
            line-height: 1.35;
            word-break: break-word;
        }
        .hw-mobile-badges {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 6px;
        }
        .hw-badge-class {
            font-size: 11.5px;
            font-weight: 700;
            color: #334155;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            padding: 2px 8px;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .hw-badge-subject {
            font-size: 11.5px;
            font-weight: 700;
            color: #2563eb;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            padding: 2px 8px;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .hw-mobile-info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 8px 12px;
            background: #f8fafc;
            border: 1px solid #f1f5f9;
            border-radius: 8px;
            padding: 10px 12px;
        }
        .hw-mobile-info-item {
            display: flex;
            flex-direction: column;
            gap: 2px;
            min-width: 0;
        }
        .hw-info-label {
            font-size: 10px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            display: flex;
            align-items: center;
            gap: 4px;
        }
        .hw-info-val {
            font-size: 12px;
            font-weight: 600;
            color: #1e293b;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .hw-mobile-card-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            padding-top: 4px;
            border-top: 1px dashed #f1f5f9;
        }
        .btn-mobile-action {
            flex: 1;
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 12.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            cursor: pointer;
            border: none;
            transition: all 0.2s;
            width: 100%;
        }
        .btn-mobile-edit {
            background: #fffbeb;
            color: #d97706;
            border: 1px solid #fde68a;
        }
        .btn-mobile-edit:hover {
            background: #fef3c7;
        }
        .btn-mobile-delete {
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
        }
        .btn-mobile-delete:hover {
            background: #fee2e2;
        }
        .modal-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px; align-items: end; }
        .modal-grid-2-1 { display: grid; grid-template-columns: 2fr 1fr; gap: 14px; margin-bottom: 14px; align-items: end; }
        #hwModal .form-control-custom { height: 42px; box-sizing: border-box; }

        /* Comprehensive Mobile Responsiveness */
        @media (max-width: 768px) {
            .page-header-wrap {
                flex-direction: column;
                align-items: stretch;
                gap: 12px;
                margin-bottom: 18px;
            }
            .page-title {
                font-size: 19px;
            }
            .page-subtitle {
                font-size: 12px;
            }
            .btn-top-add {
                width: 100%;
                justify-content: center;
                padding: 11px 18px;
            }
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 10px;
                margin-bottom: 18px;
            }
            .stat-card {
                padding: 12px 14px;
                gap: 10px;
                border-radius: 12px;
            }
            .stat-icon {
                width: 38px;
                height: 38px;
                border-radius: 10px;
                font-size: 16px;
            }
            .stat-value {
                font-size: 18px;
            }
            .stat-label {
                font-size: 10.5px;
                line-height: 1.2;
            }
            .filter-panel-card {
                padding: 14px 16px;
                margin-bottom: 18px;
            }
            .homework-desktop-table {
                display: none !important;
            }
            .homework-mobile-list {
                display: flex !important;
                flex-direction: column;
                gap: 12px;
                padding: 14px;
            }
            .content-card-header {
                padding: 14px 16px;
                gap: 12px;
            }
            .card-title-group h3 {
                font-size: 15px;
            }
            .card-title-group p {
                font-size: 11.5px;
            }
            .search-box-wrap {
                width: 100%;
                min-width: 0;
            }
            .modal-grid-2,
            .modal-grid-2-1 {
                grid-template-columns: 1fr;
                gap: 12px;
                margin-bottom: 12px;
            }
            .modal-overlay {
                padding: 10px;
            }
            .modal-box {
                max-height: 94vh;
                border-radius: 14px;
            }
            .modal-header-custom {
                padding: 14px 16px;
            }
            .modal-title-custom {
                font-size: 15px;
            }
            .modal-body-custom {
                padding: 16px 14px;
                max-height: calc(94vh - 120px);
            }
            .modal-footer-custom {
                padding: 12px 16px;
            }
        }

        @media (max-width: 480px) {
            .stat-card {
                padding: 10px 12px;
                gap: 8px;
            }
            .stat-icon {
                width: 34px;
                height: 34px;
                font-size: 14px;
            }
            .stat-value {
                font-size: 16.5px;
            }
            .stat-label {
                font-size: 10px;
            }
            .hw-mobile-info-grid {
                grid-template-columns: 1fr;
                gap: 8px;
            }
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

        <!-- Content Body Area -->
        <main class="main-content">
            <div class="content-container">
            
            <!-- Page Header -->
            <div class="page-header-wrap">
                <div>
                    <h1 class="page-title">
                        <i class="fa-solid fa-pen-to-square" style="color: #f59e0b;"></i>
                        Homework Management
                    </h1>
                    <p class="page-subtitle">Assign student tasks, track evaluation deadlines, and manage academic worksheets.</p>
                </div>
                <div>
                    <button type="button" class="btn-top-add" onclick="openAddHomeworkModal()">
                        <i class="fa-solid fa-plus-circle"></i> Add Homework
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
            $total_hw = !empty($homework_list) ? count($homework_list) : 0;
            $active_hw = 0;
            $evaluated_hw = 0;
            $closed_hw = 0;
            if (!empty($homework_list)) {
                foreach ($homework_list as $hw) {
                    if ($hw->status === 'active') $active_hw++;
                    elseif ($hw->status === 'evaluated') $evaluated_hw++;
                    elseif ($hw->status === 'closed') $closed_hw++;
                }
            }
            ?>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon stat-icon-amber">
                        <i class="fa-solid fa-book-open-reader"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo number_format($total_hw); ?></div>
                        <div class="stat-label">Total Assigned Homework</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-blue">
                        <i class="fa-solid fa-clock"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo number_format($active_hw); ?></div>
                        <div class="stat-label">Pending / Active</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-emerald">
                        <i class="fa-solid fa-square-check"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo number_format($evaluated_hw); ?></div>
                        <div class="stat-label">Evaluated Tasks</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-purple">
                        <i class="fa-solid fa-calendar-xmark"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo number_format($closed_hw); ?></div>
                        <div class="stat-label">Closed Tasks</div>
                    </div>
                </div>
            </div>

            <!-- Filter Controls Panel -->
            <div class="filter-panel-card">
                <form method="GET" action="<?php echo site_url('institution/homework'); ?>" class="filter-form-grid">
                    <div>
                        <label class="form-label">Select Class</label>
                        <select name="class_id" class="form-control-custom">
                            <option value="">All Classes</option>
                            <?php if (!empty($classes)): ?>
                                <?php foreach ($classes as $c): ?>
                                    <option value="<?php echo $c->id; ?>" <?php echo ($class_id == $c->id) ? 'selected' : ''; ?>>
                                        <?php echo html_escape((string)($c->name ?? '')); ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>

                    <div>
                        <label class="form-label">Select Section</label>
                        <select name="section_id" class="form-control-custom">
                            <option value="">All Sections</option>
                            <?php if (!empty($sections)): ?>
                                <?php foreach ($sections as $s): ?>
                                    <option value="<?php echo $s->id; ?>" data-class="<?php echo intval($s->class_id); ?>" <?php echo ($section_id == $s->id) ? 'selected' : ''; ?>>
                                        <?php echo html_escape((string)($s->name ?? '')); ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>

                    <div>
                        <label class="form-label">Subject</label>
                        <select name="subject_id" class="form-control-custom">
                            <option value="">All Subjects</option>
                            <?php if (!empty($subjects)): ?>
                                <?php foreach ($subjects as $sub): ?>
                                    <option value="<?php echo $sub->id; ?>" data-class="<?php echo intval($sub->class_id); ?>" <?php echo ($subject_id == $sub->id) ? 'selected' : ''; ?>>
                                        <?php echo html_escape((string)($sub->name ?? '')); ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>

                    <div class="filter-actions-group">
                        <button type="submit" class="btn-filter">
                            <i class="fa-solid fa-filter"></i> Filter
                        </button>
                        <a href="<?php echo site_url('institution/homework'); ?>" class="btn-reset">
                            <i class="fa-solid fa-rotate-left"></i> Reset
                        </a>
                    </div>
                </form>
            </div>

            <!-- Table Card -->
            <div class="content-card">
                <div class="content-card-header">
                    <div class="card-title-group">
                        <h3>
                            <i class="fa-solid fa-list-check" style="color: #f59e0b;"></i>
                            Assigned Homework Tasks Directory
                        </h3>
                        <p>Complete ledger of academic assignments, teachers, deadlines, and submissions</p>
                    </div>
                    <div class="search-box-wrap">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" id="hwSearchInput" class="search-input" placeholder="Search task, teacher, subject..." onkeyup="filterHomework()">
                    </div>
                </div>

                <!-- Desktop Table View -->
                <div class="homework-desktop-table table-responsive">
                    <table class="homework-table" id="homeworkTable">
                        <thead>
                            <tr>
                                <th>Homework Title</th>
                                <th>Class & Section</th>
                                <th>Subject</th>
                                <th>Assigned Teacher</th>
                                <th>Assign Date</th>
                                <th>Submission Deadline</th>
                                <th style="text-align: center;">Status</th>
                                <th style="text-align: center;">Document</th>
                                <th style="text-align: right; width: 100px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($homework_list)): ?>
                                <?php foreach ($homework_list as $hw): ?>
                                    <tr class="hw-row-item">
                                        <td style="font-weight: 800; color: #0f172a;">
                                            <div style="display: flex; align-items: center; gap: 8px;">
                                                <i class="fa-solid fa-book-bookmark" style="color: #f59e0b; font-size: 15px;"></i>
                                                <span><?php echo html_escape((string)($hw->title ?? '')); ?></span>
                                            </div>
                                            <?php if (!empty($hw->description)): ?>
                                                <div style="font-size: 12px; font-weight: 400; color: #64748b; margin-top: 2px; max-width: 250px;">
                                                    <?php echo html_escape((string)($hw->description ?? '')); ?>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td style="font-weight: 700; color: #334155;">
                                            <div style="display: flex; align-items: center; gap: 6px;">
                                                <i class="fa-solid fa-graduation-cap" style="color: #f59e0b;"></i>
                                                <span><?php echo html_escape($hw->class_name ?? 'Class'); ?></span>
                                                <span style="font-size: 12px; color: #64748b;">(Sec: <?php echo html_escape($hw->section_name ?? 'A'); ?>)</span>
                                            </div>
                                        </td>
                                        <td>
                                            <span style="font-weight: 700; color: #2563eb; background: #eff6ff; border: 1px solid #bfdbfe; padding: 3px 8px; border-radius: 6px; font-size: 12.5px;">
                                                <?php echo html_escape($hw->subject_name ?? 'General'); ?>
                                            </span>
                                        </td>
                                        <td style="font-weight: 600; color: #1e293b;">
                                            <div style="display: flex; align-items: center; gap: 6px;">
                                                <i class="fa-solid fa-user-tie" style="color: #64748b;"></i>
                                                <span><?php echo html_escape(trim(($hw->first_name ?? '') . ' ' . ($hw->last_name ?? 'Faculty'))); ?></span>
                                            </div>
                                        </td>
                                        <td style="font-weight: 600; color: #64748b; font-size: 12.5px;">
                                            <i class="fa-regular fa-calendar" style="margin-right: 4px;"></i>
                                            <?php echo date('d M, Y', strtotime($hw->homework_date)); ?>
                                        </td>
                                        <td style="font-weight: 700; color: #dc2626; font-size: 12.5px;">
                                            <i class="fa-regular fa-calendar-xmark" style="margin-right: 4px;"></i>
                                            <?php echo date('d M, Y', strtotime($hw->submission_date)); ?>
                                        </td>
                                        <td style="text-align: center;">
                                            <span class="badge-status badge-<?php echo $hw->status; ?>">
                                                <i class="fa-solid <?php echo ($hw->status === 'evaluated') ? 'fa-check-double' : (($hw->status === 'active') ? 'fa-hourglass-half' : 'fa-lock'); ?>" style="font-size: 10px;"></i>
                                                <?php echo ucfirst((string)($hw->status ?? '')); ?>
                                            </span>
                                        </td>
                                        <td style="text-align: center;">
                                            <?php
                                            $hw_doc = trim((string)($hw->document_file ?? ''));
                                            $hw_drive = !empty($hw->drive_link) ? trim((string)$hw->drive_link) : (($hw_doc !== '' && preg_match('#^https?://#i', $hw_doc)) ? $hw_doc : '');
                                            $hw_local_exists = ($hw_doc !== '' && strpos($hw_doc, 'uploads/') === 0 && is_file(FCPATH . $hw_doc));
                                            if ($hw_drive !== ''): ?>
                                                <a href="<?php echo html_escape($hw_drive); ?>" target="_blank" rel="noopener" class="btn-doc" style="background:#eff6ff; color:#1d4ed8; border-color:#bfdbfe;">
                                                    <i class="fa-brands fa-google-drive"></i> Drive
                                                </a>
                                            <?php elseif ($hw_local_exists): ?>
                                                <a href="<?php echo html_escape(base_url($hw_doc)); ?>" target="_blank" rel="noopener" download class="btn-doc">
                                                    <i class="fa-solid fa-download" style="color: #0ea5e9;"></i> Doc
                                                </a>
                                            <?php elseif ($hw_doc !== '' && $hw_doc !== 'assignment_doc.pdf'): ?>
                                                <span class="btn-doc" style="opacity:.65; cursor:default;" title="<?php echo html_escape($hw_doc); ?>">
                                                    <i class="fa-regular fa-file"></i> File
                                                </span>
                                            <?php else: ?>
                                                <span style="color: #94a3b8; font-size: 12px; font-style: italic;">None</span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="text-align: right;">
                                            <button type="button" class="action-btn edit-btn" title="Edit" onclick='openEditHomeworkModal(<?php echo json_encode($hw, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP); ?>)'>
                                                <i class="fa-solid fa-pencil"></i>
                                            </button>
                                            <form method="POST" action="<?php echo site_url('institution/homework'); ?>" style="display: inline-block;" onsubmit="return confirm('Are you sure you want to delete this homework assignment?');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?php echo $hw->id; ?>">
                                                <button type="submit" class="action-btn delete-btn" title="Delete">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="9">
                                        <div class="empty-state">
                                            <div class="empty-icon">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </div>
                                            <h4 style="font-size: 16px; font-weight: 800; color: #1e293b; margin: 0 0 6px 0;">No Homework Assignments Found</h4>
                                            <p style="font-size: 13px; color: #64748b; margin: 0 0 16px 0;">Start assigning coursework tasks to students using the button below.</p>
                                            <button type="button" class="btn-top-add" onclick="openAddHomeworkModal()">
                                                <i class="fa-solid fa-plus"></i> Add First Homework
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Mobile Card Directory View -->
                <div class="homework-mobile-list">
                    <?php if (!empty($homework_list)): ?>
                        <?php foreach ($homework_list as $hw): ?>
                            <div class="hw-mobile-card hw-row-item">
                                <div class="hw-mobile-card-header">
                                    <div class="hw-mobile-title-wrap">
                                        <div class="hw-mobile-title">
                                            <i class="fa-solid fa-book-bookmark" style="color: #f59e0b; font-size: 14px;"></i>
                                            <span><?php echo html_escape((string)($hw->title ?? '')); ?></span>
                                        </div>
                                        <?php if (!empty($hw->description)): ?>
                                            <div class="hw-mobile-desc"><?php echo html_escape((string)($hw->description ?? '')); ?></div>
                                        <?php endif; ?>
                                    </div>
                                    <span class="badge-status badge-<?php echo $hw->status; ?>">
                                        <i class="fa-solid <?php echo ($hw->status === 'evaluated') ? 'fa-check-double' : (($hw->status === 'active') ? 'fa-hourglass-half' : 'fa-lock'); ?>" style="font-size: 9px;"></i>
                                        <?php echo ucfirst((string)($hw->status ?? '')); ?>
                                    </span>
                                </div>

                                <div class="hw-mobile-badges">
                                    <span class="hw-badge-class">
                                        <i class="fa-solid fa-graduation-cap" style="color: #f59e0b;"></i>
                                        <?php echo html_escape($hw->class_name ?? 'Class'); ?> (Sec: <?php echo html_escape($hw->section_name ?? 'A'); ?>)
                                    </span>
                                    <span class="hw-badge-subject">
                                        <i class="fa-solid fa-book" style="color: #2563eb;"></i>
                                        <?php echo html_escape($hw->subject_name ?? 'General'); ?>
                                    </span>
                                </div>

                                <div class="hw-mobile-info-grid">
                                    <div class="hw-mobile-info-item">
                                        <span class="hw-info-label"><i class="fa-solid fa-user-tie"></i> Teacher</span>
                                        <span class="hw-info-val"><?php echo html_escape(trim(($hw->first_name ?? '') . ' ' . ($hw->last_name ?? 'Faculty'))); ?></span>
                                    </div>
                                    <div class="hw-mobile-info-item">
                                        <span class="hw-info-label"><i class="fa-regular fa-calendar"></i> Assigned</span>
                                        <span class="hw-info-val"><?php echo date('d M, Y', strtotime($hw->homework_date)); ?></span>
                                    </div>
                                    <div class="hw-mobile-info-item">
                                        <span class="hw-info-label"><i class="fa-regular fa-calendar-xmark" style="color: #dc2626;"></i> Deadline</span>
                                        <span class="hw-info-val" style="color: #dc2626; font-weight: 700;"><?php echo date('d M, Y', strtotime($hw->submission_date)); ?></span>
                                    </div>
                                    <div class="hw-mobile-info-item">
                                        <span class="hw-info-label"><i class="fa-solid fa-paperclip"></i> Attachment</span>
                                        <span class="hw-info-val">
                                            <?php
                                            $hw_m_doc = trim((string)($hw->document_file ?? ''));
                                            $hw_m_drive = !empty($hw->drive_link) ? trim((string)$hw->drive_link) : (($hw_m_doc !== '' && preg_match('#^https?://#i', $hw_m_doc)) ? $hw_m_doc : '');
                                            $hw_m_local_exists = ($hw_m_doc !== '' && strpos($hw_m_doc, 'uploads/') === 0 && is_file(FCPATH . $hw_m_doc));
                                            if ($hw_m_drive !== ''): ?>
                                                <a href="<?php echo html_escape($hw_m_drive); ?>" target="_blank" rel="noopener" class="btn-doc" style="padding: 2px 8px; font-size: 11px; background:#eff6ff; color:#1d4ed8; border-color:#bfdbfe;">
                                                    <i class="fa-brands fa-google-drive"></i> Drive
                                                </a>
                                            <?php elseif ($hw_m_local_exists): ?>
                                                <a href="<?php echo html_escape(base_url($hw_m_doc)); ?>" target="_blank" rel="noopener" download class="btn-doc" style="padding: 2px 8px; font-size: 11px;">
                                                    <i class="fa-solid fa-download" style="color: #0ea5e9;"></i> Doc
                                                </a>
                                            <?php elseif ($hw_m_doc !== '' && $hw_m_doc !== 'assignment_doc.pdf'): ?>
                                                <span class="btn-doc" style="padding: 2px 8px; font-size: 11px; opacity:.65; cursor:default;" title="<?php echo html_escape($hw_m_doc); ?>">
                                                    <i class="fa-regular fa-file"></i> File
                                                </span>
                                            <?php else: ?>
                                                <span style="color: #94a3b8; font-style: italic;">None</span>
                                            <?php endif; ?>
                                        </span>
                                    </div>
                                </div>

                                <div class="hw-mobile-card-actions">
                                    <button type="button" class="btn-mobile-action btn-mobile-edit" onclick='openEditHomeworkModal(<?php echo json_encode($hw, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP); ?>)'>
                                        <i class="fa-solid fa-pencil"></i> Edit
                                    </button>
                                    <form method="POST" action="<?php echo site_url('institution/homework'); ?>" style="flex: 1;" onsubmit="return confirm('Are you sure you want to delete this homework assignment?');">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?php echo $hw->id; ?>">
                                        <button type="submit" class="btn-mobile-action btn-mobile-delete">
                                            <i class="fa-solid fa-trash-can"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="empty-state">
                            <div class="empty-icon">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </div>
                            <h4 style="font-size: 16px; font-weight: 800; color: #1e293b; margin: 0 0 6px 0;">No Homework Assignments Found</h4>
                            <p style="font-size: 13px; color: #64748b; margin: 0 0 16px 0;">Start assigning coursework tasks to students using the button below.</p>
                            <button type="button" class="btn-top-add" onclick="openAddHomeworkModal()">
                                <i class="fa-solid fa-plus"></i> Add First Homework
                            </button>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            </div>
        </main>
        <?php $this->load->view('institution/includes/footer'); ?>
    </div>

    <!-- Add/Edit Homework Modal -->
    <div class="modal-overlay" id="hwModal">
        <div class="modal-box">
            <form method="POST" action="<?php echo site_url('institution/homework'); ?>" enctype="multipart/form-data">
                <input type="hidden" name="action" id="modalHwAction" value="add">
                <input type="hidden" name="id" id="modalHwId" value="">

                <div class="modal-header-custom">
                    <h3 class="modal-title-custom" id="modalHwTitle">
                        <i class="fa-solid fa-pen-to-square" style="color: #f59e0b;"></i>
                        Add Homework Assignment
                    </h3>
                    <button type="button" class="modal-close-btn" onclick="closeHwModal()">&times;</button>
                </div>

                <div class="modal-body-custom">
                    <div style="margin-bottom: 16px;">
                        <label class="form-label">Homework Title *</label>
                        <input type="text" name="title" id="modalTitle" required class="form-control-custom" placeholder="e.g. Science Chapter 3 Questions">
                    </div>

                    <div class="modal-grid-2">
                        <div>
                            <label class="form-label">Class *</label>
                            <select name="class_id" id="modalClass" required class="form-control-custom">
                                <?php if (!empty($classes)): ?>
                                    <?php foreach ($classes as $c): ?>
                                        <option value="<?php echo $c->id; ?>"><?php echo html_escape((string)($c->name ?? '')); ?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Section *</label>
                            <select name="section_id" id="modalSection" required class="form-control-custom">
                                <?php if (!empty($sections)): ?>
                                    <?php foreach ($sections as $s): ?>
                                        <option value="<?php echo $s->id; ?>" data-class="<?php echo intval($s->class_id); ?>"><?php echo html_escape((string)($s->name ?? '')); ?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                    </div>

                    <div class="modal-grid-2">
                        <div>
                            <label class="form-label">Subject</label>
                            <select name="subject_id" id="modalSubject" class="form-control-custom">
                                <?php if (!empty($subjects)): ?>
                                    <?php foreach ($subjects as $sub): ?>
                                        <option value="<?php echo $sub->id; ?>" data-class="<?php echo intval($sub->class_id); ?>"><?php echo html_escape((string)($sub->name ?? '')); ?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Teacher *</label>
                            <select name="teacher_id" id="modalTeacher" required class="form-control-custom">
                                <?php if (!empty($teachers)): ?>
                                    <?php foreach ($teachers as $t): ?>
                                        <option value="<?php echo $t->id; ?>"><?php echo html_escape(trim($t->first_name . ' ' . $t->last_name)); ?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                    </div>

                    <div class="modal-grid-2">
                        <div>
                            <label class="form-label">Homework Date *</label>
                            <input type="date" name="homework_date" id="modalHwDate" required class="form-control-custom" value="<?php echo date('Y-m-d'); ?>">
                        </div>
                        <div>
                            <label class="form-label">Submission Deadline *</label>
                            <input type="date" name="submission_date" id="modalSubDate" required class="form-control-custom" value="<?php echo date('Y-m-d', strtotime('+3 days')); ?>">
                        </div>
                    </div>

                    <div style="margin-bottom: 14px;">
                        <label class="form-label"><i class="fa-brands fa-google-drive" style="color:#16a34a; margin-right:4px;"></i> Google Drive Link (Optional)</label>
                        <input type="url" name="drive_link" id="modalDriveLink" class="form-control-custom" placeholder="https://drive.google.com/file/d/.../view?usp=sharing">
                    </div>

                    <div class="modal-grid-2-1">
                        <div>
                            <label class="form-label">Upload File (PDF/DOC/Image/ZIP, Max 10MB)</label>
                            <input type="file" name="attachment_file" id="modalUploadFile" class="form-control-custom" style="padding-top: 8px;" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.csv,.jpg,.jpeg,.png,.webp,.zip">
                            <input type="hidden" name="document_file" id="modalDocFile" value="">
                            <small id="modalCurrentFileHint" style="display:block; margin-top:4px; font-size:11px; color:#64748b;"></small>
                        </div>
                        <div>
                            <label class="form-label">Status</label>
                            <select name="status" id="modalStatus" class="form-control-custom">
                                <option value="active">Active</option>
                                <option value="evaluated">Evaluated</option>
                                <option value="closed">Closed</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="form-label">Description / Instructions</label>
                        <textarea name="description" id="modalDesc" rows="3" class="form-control-custom" style="height: auto; padding: 10px;" placeholder="Detailed exercises, textbook pages or grading instructions"></textarea>
                    </div>
                </div>

                <div class="modal-footer-custom">
                    <button type="button" class="btn-cancel-modal" onclick="closeHwModal()">Cancel</button>
                    <button type="submit" class="btn-top-add" id="modalHwSubmit">Save Homework</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const hwModal = document.getElementById('hwModal');
        const modalHwAction = document.getElementById('modalHwAction');
        const modalHwId = document.getElementById('modalHwId');
        const modalHwTitle = document.getElementById('modalHwTitle');
        const modalTitle = document.getElementById('modalTitle');
        const modalClass = document.getElementById('modalClass');
        const modalSection = document.getElementById('modalSection');
        const modalSubject = document.getElementById('modalSubject');
        const modalTeacher = document.getElementById('modalTeacher');
        const modalHwDate = document.getElementById('modalHwDate');
        const modalSubDate = document.getElementById('modalSubDate');
        const modalDocFile = document.getElementById('modalDocFile');
        const modalDriveLink = document.getElementById('modalDriveLink');
        const modalStatus = document.getElementById('modalStatus');
        const modalDesc = document.getElementById('modalDesc');
        const modalHwSubmit = document.getElementById('modalHwSubmit');

        function openAddHomeworkModal() {
            modalHwAction.value = 'add';
            modalHwId.value = '';
            modalHwTitle.innerHTML = '<i class="fa-solid fa-pen-to-square" style="color: #f59e0b;"></i> Add Homework Assignment';
            modalHwSubmit.innerHTML = '<i class="fa-solid fa-save"></i> Save Homework';

            modalTitle.value = '';
            modalDriveLink.value = '';
            modalDocFile.value = '';
            const uploadInp = document.getElementById('modalUploadFile');
            if (uploadInp) uploadInp.value = '';
            const fileHint = document.getElementById('modalCurrentFileHint');
            if (fileHint) fileHint.textContent = '';
            modalHwDate.value = '<?php echo date('Y-m-d'); ?>';
            modalSubDate.value = '<?php echo date('Y-m-d', strtotime('+3 days')); ?>';
            modalStatus.value = 'active';
            modalDesc.value = '';

            hwModal.classList.add('active');
        }

        function openEditHomeworkModal(hw) {
            modalHwAction.value = 'edit';
            modalHwId.value = hw.id;
            modalHwTitle.innerHTML = '<i class="fa-solid fa-pencil" style="color: #f59e0b;"></i> Edit Homework Assignment';
            modalHwSubmit.innerHTML = '<i class="fa-solid fa-check"></i> Update Homework';

            modalTitle.value = hw.title || '';
            modalClass.value = hw.class_id || '';
            modalSection.value = hw.section_id || '';
            modalSubject.value = hw.subject_id || '';
            modalTeacher.value = hw.teacher_id || '';
            modalHwDate.value = hw.homework_date || '<?php echo date('Y-m-d'); ?>';
            modalSubDate.value = hw.submission_date || '<?php echo date('Y-m-d'); ?>';
            modalDriveLink.value = hw.drive_link || ((hw.document_file && /^https?:\/\//i.test(hw.document_file)) ? hw.document_file : '');
            modalDocFile.value = hw.document_file || '';
            const uploadInp = document.getElementById('modalUploadFile');
            if (uploadInp) uploadInp.value = '';
            const fileHint = document.getElementById('modalCurrentFileHint');
            if (fileHint) fileHint.textContent = hw.document_file ? ('Current: ' + hw.document_file) : '';
            modalStatus.value = hw.status || 'active';
            modalDesc.value = hw.description || '';

            hwModal.classList.add('active');
        }

        function closeHwModal() {
            hwModal.classList.remove('active');
        }

        // Close on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeHwModal();
            }
        });

        // Close on backdrop click
        window.addEventListener('click', function(e) {
            if (e.target === hwModal) {
                closeHwModal();
            }
        });

        // Client-side search for homework (both desktop table rows and mobile cards)
        function filterHomework() {
            const query = document.getElementById('hwSearchInput').value.toLowerCase().trim();
            const items = document.querySelectorAll('.hw-row-item');

            items.forEach(el => {
                const text = el.innerText.toLowerCase();
                if (text.includes(query)) {
                    el.style.display = '';
                } else {
                    el.style.display = 'none';
                }
            });
        }
    </script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add Copy Yesterday Homework button right next to header actions
    const hdr = document.querySelector('.page-header-wrap .header-actions, .page-header-wrap');
    if (hdr) {
        const frm = document.createElement('form');
        frm.method = 'POST';
        frm.action = '<?php echo site_url("institution/homework"); ?>';
        frm.style.display = 'inline';
        frm.onsubmit = () => confirm('Copy yesterday\'s homework(s) to today?');
        frm.innerHTML = '<input type="hidden" name="action" value="copy_yesterday"><button type="submit" style="background:#eff6ff;color:#1d4ed8;border:1px solid #bfdbfe;padding:9px 14px;border-radius:10px;font-weight:700;font-size:12.5px;cursor:pointer;"><i class="fa-solid fa-copy"></i> Copy Yesterday</button>';
        hdr.appendChild(frm);
    }
    // Add multi-class checkboxes & SMS notify checkbox to add/edit homework modal
    const modalForm = document.querySelector('form[action*="homework"] select[name="class_id"]');
    if (modalForm && modalForm.form) {
        const wrap = document.createElement('div');
        wrap.style.cssText = 'margin:10px 0;padding:10px 12px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;font-size:12px;';
        const opts = <?php echo json_encode(array_map(function($c){ return array('id'=>intval($c->id),'name'=>$c->name); }, $classes ?? []), JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP); ?>;
        wrap.innerHTML = '<div style="font-weight:800;margin-bottom:6px;color:#0f172a;">Also Assign to Multiple Classes (Optional):</div>'
            + '<div style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:8px;">'
            + opts.map(c => `<label style="display:inline-flex;align-items:center;gap:4px;cursor:pointer;"><input type="checkbox" name="target_class_ids[]" value="${c.id}"> ${c.name}</label>`).join('')
            + '</div><label style="display:inline-flex;align-items:center;gap:6px;font-weight:700;color:#059669;cursor:pointer;"><input type="checkbox" name="notify_guardians_sms" value="1"> Notify Guardians by SMS</label>';
        modalForm.parentNode.insertAdjacentElement('afterend', wrap);
    }
});
</script>
</body>
</html>
