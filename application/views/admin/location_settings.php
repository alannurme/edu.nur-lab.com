<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('admin/includes/head', array('page_title' => 'Location Settings')); ?>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            background-color: var(--bg-main);
            color: var(--text-main);
            display: flex;
            min-height: 100vh;
        }

        .main-wrapper {
            margin-left: var(--sidebar-width);
            margin-top: 60px;
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: calc(100vh - 60px);
            width: 100%;
            transition: all 0.3s ease;
        }

        .content-container {
            padding: 28px 36px;
            flex: 1;
            max-width: 1560px;
            margin: 0 auto;
            width: 100%;
            box-sizing: border-box;
        }

        /* Top Header & Breadcrumbs */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            flex-wrap: wrap;
            gap: 16px;
        }

        .page-title h2 {
            font-size: 22px;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.4px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .page-title p {
            font-size: 13px;
            color: #64748b;
            margin-top: 3px;
        }

        /* Stats Pill Row */
        .stats-pills {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .stat-pill {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 8px 16px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.02);
        }

        .stat-pill-icon {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
        }

        .stat-pill-icon.blue { background: #eff6ff; color: #2563eb; }
        .stat-pill-icon.green { background: #ecfdf5; color: #059669; }
        .stat-pill-icon.purple { background: #faf5ff; color: #7c3aed; }

        .stat-pill-data {
            display: flex;
            flex-direction: column;
        }

        .stat-pill-data .count {
            font-size: 16px;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.1;
        }

        .stat-pill-data .label {
            font-size: 11px;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        /* Alerts */
        .alert-success, .alert-error {
            padding: 14px 18px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: fadeIn 0.3s ease;
        }

        .alert-success { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
        .alert-error { background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; }

        /* Main Tabs */
        .tabs-header {
            display: flex;
            gap: 8px;
            border-bottom: 2px solid #e2e8f0;
            margin-bottom: 24px;
            overflow-x: auto;
            scrollbar-width: none;
        }

        .tabs-header::-webkit-scrollbar { display: none; }

        .tab-btn {
            padding: 12px 20px;
            font-size: 13.5px;
            font-weight: 700;
            color: #64748b;
            background: transparent;
            border: none;
            cursor: pointer;
            border-bottom: 2px solid transparent;
            margin-bottom: -2px;
            display: flex;
            align-items: center;
            gap: 8px;
            white-space: nowrap;
            transition: all 0.2s;
            text-decoration: none;
        }

        .tab-btn:hover { color: #1e293b; }

        .tab-btn.active {
            color: #2563eb;
            border-bottom-color: #2563eb;
        }

        .tab-badge {
            font-size: 11px;
            padding: 2px 7px;
            border-radius: 12px;
            background: #f1f5f9;
            color: #475569;
            font-weight: 700;
        }

        .tab-btn.active .tab-badge {
            background: #dbeafe;
            color: #1d4ed8;
        }

        /* Tab Content Panel */
        .tab-panel { display: none; }
        .tab-panel.active {
            display: block;
            animation: fadeIn 0.25s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(4px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Action Toolbar */
        .action-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
            flex-wrap: wrap;
            gap: 12px;
        }

        .filter-form {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .search-input-box { position: relative; }
        .search-input-box i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 13px;
        }

        .search-input-box input {
            padding: 9px 14px 9px 34px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 13px;
            outline: none;
            width: 220px;
            background: #ffffff;
            transition: border-color 0.2s;
        }

        .search-input-box input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .filter-select {
            padding: 9px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 13px;
            outline: none;
            background: #ffffff;
            color: #334155;
            cursor: pointer;
            min-width: 180px;
        }

        .btn-filter {
            padding: 9px 16px;
            background: #0f172a;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-filter:hover { background: #1e293b; }

        .btn-reset {
            padding: 9px 14px;
            background: #f1f5f9;
            color: #475569;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .btn-reset:hover { background: #e2e8f0; color: #1e293b; }

        .btn-primary-action {
            padding: 9px 18px;
            background: #2563eb;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 2px 5px rgba(37, 99, 235, 0.2);
            transition: all 0.2s;
        }

        .btn-primary-action:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
        }

        /* Table Card */
        .table-card {
            background: #ffffff;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
            overflow: hidden;
            width: 100%;
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            min-width: 720px;
        }

        th {
            background-color: #f8fafc;
            padding: 13px 18px;
            font-size: 11.5px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1px solid #e2e8f0;
        }

        td {
            padding: 14px 18px;
            font-size: 13.5px;
            color: #334155;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        tr:hover td { background-color: #f8fafc; }

        .badge-status {
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            text-transform: capitalize;
        }

        .badge-status.active { background: #dcfce7; color: #15803d; }
        .badge-status.inactive { background: #f1f5f9; color: #64748b; }

        .code-pill {
            font-family: monospace;
            font-size: 12px;
            padding: 2px 7px;
            border-radius: 6px;
            background: #f1f5f9;
            color: #0f172a;
            border: 1px solid #e2e8f0;
        }

        .count-badge-link {
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 10px;
            background: #eff6ff;
            color: #2563eb;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 700;
            transition: all 0.2s;
        }

        .count-badge-link:hover {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .action-btns {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .btn-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            color: #64748b;
            cursor: pointer;
            transition: all 0.15s;
            text-decoration: none;
        }

        .btn-icon:hover {
            color: #0f172a;
            border-color: #cbd5e1;
            background: #f8fafc;
        }

        .btn-icon.edit:hover {
            color: #2563eb;
            border-color: #93c5fd;
            background: #eff6ff;
        }

        .btn-icon.delete:hover {
            color: #dc2626;
            border-color: #fca5a5;
            background: #fef2f2;
        }

        .btn-icon.toggle:hover {
            color: #059669;
            border-color: #a7f3d0;
            background: #ecfdf5;
        }

        /* Pagination Bar */
        .pagination-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 14px 20px;
            background: #ffffff;
            border-top: 1px solid #e2e8f0;
            font-size: 13px;
            color: #64748b;
            flex-wrap: wrap;
            gap: 10px;
        }

        .pagination-links {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .page-link-btn {
            padding: 6px 12px;
            border-radius: 6px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            color: #334155;
            text-decoration: none;
            font-size: 12.5px;
            font-weight: 600;
            transition: all 0.15s;
        }

        .page-link-btn:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
            color: #0f172a;
        }

        .page-link-btn.active {
            background: #2563eb;
            border-color: #2563eb;
            color: #ffffff;
        }

        .page-link-btn.disabled {
            opacity: 0.5;
            pointer-events: none;
            cursor: not-allowed;
        }

        /* Import Tab Grid */
        .api-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(340px, 1fr));
            gap: 20px;
        }

        .api-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 22px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.02);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .api-card-header {
            display: flex;
            gap: 14px;
            margin-bottom: 14px;
        }

        .api-card-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .api-card-icon.bd { background: #ecfdf5; color: #059669; }
        .api-card-icon.world { background: #eff6ff; color: #2563eb; }
        .api-card-icon.state { background: #fff7ed; color: #ea580c; }
        .api-card-icon.city { background: #faf5ff; color: #7c3aed; }
        .api-card-icon.api { background: #f0fdf4; color: #16a34a; }
        .api-card-icon.danger { background: #fef2f2; color: #dc2626; }

        .api-card-title h4 {
            font-size: 15px;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 3px;
        }

        .api-card-title p {
            font-size: 12.5px;
            color: #64748b;
            line-height: 1.4;
        }

        .api-card-features {
            list-style: none;
            margin: 12px 0 18px 0;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .api-card-features li {
            font-size: 12px;
            color: #475569;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .api-card-features li i {
            color: #10b981;
            font-size: 11px;
        }

        .btn-card-action {
            width: 100%;
            padding: 11px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.2s;
        }

        .btn-card-action.green { background: #059669; color: #ffffff; }
        .btn-card-action.green:hover { background: #047857; }

        .btn-card-action.blue { background: #2563eb; color: #ffffff; }
        .btn-card-action.blue:hover { background: #1d4ed8; }

        .btn-card-action.orange { background: #ea580c; color: #ffffff; }
        .btn-card-action.orange:hover { background: #c2410c; }

        .btn-card-action.purple { background: #7c3aed; color: #ffffff; }
        .btn-card-action.purple:hover { background: #6d28d9; }

        .btn-card-action.danger { background: #ef4444; color: #ffffff; }
        .btn-card-action.danger:hover { background: #dc2626; }

        /* Modals */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(4px);
            z-index: 1000;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .modal-overlay.show { display: flex; }

        .modal-box {
            background: #ffffff;
            width: 100%;
            max-width: 520px;
            border-radius: 18px;
            padding: 26px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            max-height: 90vh;
            overflow-y: auto;
            animation: zoomIn 0.2s ease;
        }

        @keyframes zoomIn {
            from { transform: scale(0.95); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 1px solid #f1f5f9;
        }

        .modal-header h3 {
            font-size: 17px;
            font-weight: 800;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .close-modal {
            background: none;
            border: none;
            color: #94a3b8;
            font-size: 18px;
            cursor: pointer;
            padding: 4px;
        }

        .close-modal:hover { color: #0f172a; }

        .form-group { margin-bottom: 16px; }
        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #475569;
            margin-bottom: 6px;
        }

        .form-group label .required { color: #ef4444; }

        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 13.5px;
            outline: none;
            background: #ffffff;
            color: #1e293b;
            box-sizing: border-box;
            transition: border-color 0.2s;
        }

        .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 24px;
            padding-top: 14px;
            border-top: 1px solid #f1f5f9;
        }

        .btn-cancel {
            padding: 9px 16px;
            background: #f1f5f9;
            color: #475569;
            border: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-save {
            padding: 9px 20px;
            background: #2563eb;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
        }

        .empty-state {
            padding: 48px 20px;
            text-align: center;
        }

        .empty-state i {
            font-size: 42px;
            color: #cbd5e1;
            margin-bottom: 12px;
        }

        .empty-state h4 {
            font-size: 16px;
            font-weight: 700;
            color: #475569;
            margin-bottom: 6px;
        }

        .empty-state p {
            font-size: 13px;
            color: #94a3b8;
            max-width: 400px;
            margin: 0 auto 16px auto;
        }

        @media (max-width: 768px) {
            .main-wrapper { margin-left: 0 !important; }
            .content-container { padding: 16px !important; }
            .form-row { grid-template-columns: 1fr; }
            .stats-pills { width: 100%; }
            .stat-pill { flex: 1; }
            .action-toolbar { flex-direction: column; align-items: stretch; }
            .filter-form { flex-direction: column; align-items: stretch; }
            .search-input-box input, .filter-select { width: 100% !important; }
        }
    </style>
</head>
<body>

    <!-- Sidebar Navigation -->
    <?php $this->load->view('admin/includes/sidebar'); ?>

    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <!-- Header Bar -->
        <?php $this->load->view('admin/includes/header'); ?>

        <main class="content-container">
            <?php if(!empty($success)): ?>
                <div class="alert-success"><i class="fa-solid fa-circle-check"></i> <?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <?php if(!empty($error)): ?>
                <div class="alert-error"><i class="fa-solid fa-triangle-exclamation"></i> <?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <!-- Page Title & Stats -->
            <div class="page-header">
                <div class="page-title">
                    <h2><i class="fa-solid fa-map-location-dot" style="color: #2563eb;"></i> Location Settings</h2>
                    <p>Manage Countries, States/Divisions, Cities/Districts, and sync global databases via API</p>
                </div>

                <div class="stats-pills">
                    <div class="stat-pill">
                        <div class="stat-pill-icon blue"><i class="fa-solid fa-earth-americas"></i></div>
                        <div class="stat-pill-data">
                            <span class="count"><?php echo number_format($total_countries); ?></span>
                            <span class="label">Countries</span>
                        </div>
                    </div>
                    <div class="stat-pill">
                        <div class="stat-pill-icon green"><i class="fa-solid fa-map"></i></div>
                        <div class="stat-pill-data">
                            <span class="count"><?php echo number_format($total_states); ?></span>
                            <span class="label">States/Divisions</span>
                        </div>
                    </div>
                    <div class="stat-pill">
                        <div class="stat-pill-icon purple"><i class="fa-solid fa-city"></i></div>
                        <div class="stat-pill-data">
                            <span class="count"><?php echo number_format($total_cities); ?></span>
                            <span class="label">Cities/Districts</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Navigation Tabs -->
            <div class="tabs-header">
                <a href="<?php echo site_url('admin/location_settings?tab=countries'); ?>" class="tab-btn <?php echo ($active_tab === 'countries') ? 'active' : ''; ?>">
                    <i class="fa-solid fa-earth-americas"></i> Countries
                    <span class="tab-badge"><?php echo number_format($total_countries); ?></span>
                </a>
                <a href="<?php echo site_url('admin/location_settings?tab=states'); ?>" class="tab-btn <?php echo ($active_tab === 'states') ? 'active' : ''; ?>">
                    <i class="fa-solid fa-map"></i> States / Divisions
                    <span class="tab-badge"><?php echo (!empty($filter_country_for_states) || !empty($search_state)) ? number_format($total_matching_states) . ' of ' . number_format($total_states) : number_format($total_states); ?></span>
                </a>
                <a href="<?php echo site_url('admin/location_settings?tab=cities'); ?>" class="tab-btn <?php echo ($active_tab === 'cities') ? 'active' : ''; ?>">
                    <i class="fa-solid fa-city"></i> Cities / Districts
                    <span class="tab-badge"><?php echo (!empty($filter_country_for_cities) || !empty($filter_state_for_cities) || !empty($search_city)) ? number_format($total_matching_cities) . ' of ' . number_format($total_cities) : number_format($total_cities); ?></span>
                </a>
                <a href="<?php echo site_url('admin/location_settings?tab=api_sync'); ?>" class="tab-btn <?php echo ($active_tab === 'api_sync') ? 'active' : ''; ?>">
                    <i class="fa-solid fa-cloud-arrow-down"></i> API Import & Bulk Sync
                </a>
            </div>

            <!-- TAB 1: COUNTRIES -->
            <div class="tab-panel <?php echo ($active_tab === 'countries') ? 'active' : ''; ?>">
                <div class="action-toolbar">
                    <form method="GET" action="<?php echo site_url('admin/location_settings'); ?>" class="filter-form">
                        <input type="hidden" name="tab" value="countries">
                        <div class="search-input-box">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="text" name="q_country" placeholder="Search country, ISO or code..." value="<?php echo htmlspecialchars($search_country); ?>">
                        </div>
                        <button type="submit" class="btn-filter"><i class="fa-solid fa-filter"></i> Search</button>
                        <?php if (!empty($search_country)): ?>
                            <a href="<?php echo site_url('admin/location_settings?tab=countries'); ?>" class="btn-reset"><i class="fa-solid fa-xmark"></i> Clear</a>
                        <?php endif; ?>
                    </form>

                    <button type="button" class="btn-primary-action" onclick="openAddCountryModal()">
                        <i class="fa-solid fa-plus"></i> Add Country
                    </button>
                </div>

                <div class="table-card">
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th style="width: 60px;">#</th>
                                    <th>Country Name</th>
                                    <th>ISO-2</th>
                                    <th>ISO-3</th>
                                    <th>Dial Code</th>
                                    <th>Currency</th>
                                    <th>States/Divisions</th>
                                    <th>Cities/Districts</th>
                                    <th>Status</th>
                                    <th style="text-align: right;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($countries)): ?>
                                    <tr>
                                        <td colspan="10">
                                            <div class="empty-state">
                                                <i class="fa-solid fa-globe"></i>
                                                <h4>No Countries Found</h4>
                                                <p>Get started by adding a country manually or use our 1-click API importer!</p>
                                                <a href="<?php echo site_url('admin/location_settings?tab=api_sync'); ?>" class="btn-primary-action"><i class="fa-solid fa-cloud-arrow-down"></i> Open API Import</a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php $i = 1; foreach ($countries as $c): ?>
                                        <tr>
                                            <td style="color: #94a3b8; font-weight: 600;"><?php echo $i++; ?></td>
                                            <td>
                                                <strong style="color: #0f172a; font-size: 14px;"><?php echo htmlspecialchars((string)($c->name ?? '')); ?></strong>
                                            </td>
                                            <td><span class="code-pill"><?php echo !empty($c->iso2) ? htmlspecialchars((string)($c->iso2 ?? '')) : '-'; ?></span></td>
                                            <td><span class="code-pill"><?php echo !empty($c->iso3) ? htmlspecialchars((string)($c->iso3 ?? '')) : '-'; ?></span></td>
                                            <td><span style="font-weight: 600; color: #475569;"><?php echo !empty($c->phone_code) ? htmlspecialchars((string)($c->phone_code ?? '')) : '-'; ?></span></td>
                                            <td><span class="code-pill"><?php echo !empty($c->currency) ? htmlspecialchars((string)($c->currency ?? '')) : '-'; ?></span></td>
                                            <td>
                                                <a href="<?php echo site_url('admin/location_settings?tab=states&country_id_state='.$c->id); ?>" class="count-badge-link" title="Click to view states">
                                                    <i class="fa-solid fa-map"></i> <?php echo number_format(floatval($c->state_count ?? 0)); ?> States
                                                </a>
                                            </td>
                                            <td>
                                                <a href="<?php echo site_url('admin/location_settings?tab=cities&country_id_city='.$c->id); ?>" class="count-badge-link" title="Click to view cities">
                                                    <i class="fa-solid fa-city"></i> <?php echo number_format(floatval($c->city_count ?? 0)); ?> Cities
                                                </a>
                                            </td>
                                            <td>
                                                <span class="badge-status <?php echo $c->status; ?>">
                                                    <i class="fa-solid fa-circle" style="font-size: 7px;"></i> <?php echo $c->status; ?>
                                                </span>
                                            </td>
                                            <td style="text-align: right;">
                                                <div class="action-btns" style="justify-content: flex-end;">
                                                    <form method="POST" action="<?php echo site_url('admin/location_settings'); ?>" style="display: inline;">
                                                        <input type="hidden" name="action" value="toggle_country_status">
                                                        <input type="hidden" name="id" value="<?php echo $c->id; ?>">
                                                        <button type="submit" class="btn-icon toggle" title="Toggle Status">
                                                            <i class="fa-solid fa-rotate"></i>
                                                        </button>
                                                    </form>

                                                    <button type="button" class="btn-icon edit" title="Edit Country"
                                                        onclick="openEditCountryModal(<?php echo htmlspecialchars(json_encode($c)); ?>)">
                                                        <i class="fa-solid fa-pen"></i>
                                                    </button>

                                                    <form method="POST" action="<?php echo site_url('admin/location_settings'); ?>" style="display: inline;" onsubmit="return confirm('WARNING: Deleting <?php echo htmlspecialchars((string)($c->name ?? '')); ?> will also DELETE ALL its States and Cities. Are you sure?');">
                                                        <input type="hidden" name="action" value="delete_country">
                                                        <input type="hidden" name="id" value="<?php echo $c->id; ?>">
                                                        <button type="submit" class="btn-icon delete" title="Delete Country">
                                                            <i class="fa-regular fa-trash-can"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- TAB 2: STATES / DIVISIONS -->
            <div class="tab-panel <?php echo ($active_tab === 'states') ? 'active' : ''; ?>">
                <div class="action-toolbar">
                    <form method="GET" action="<?php echo site_url('admin/location_settings'); ?>" class="filter-form">
                        <input type="hidden" name="tab" value="states">
                        <select name="country_id_state" class="filter-select" onchange="this.form.submit()">
                            <option value="">-- All Countries (<?php echo count($all_countries_simple); ?>) --</option>
                            <?php foreach ($all_countries_simple as $ac): ?>
                                <option value="<?php echo $ac->id; ?>" <?php echo ($filter_country_for_states == $ac->id) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars((string)($ac->name ?? '')); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="search-input-box">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="text" name="q_state" placeholder="Search state/division..." value="<?php echo htmlspecialchars($search_state); ?>">
                        </div>
                        <button type="submit" class="btn-filter"><i class="fa-solid fa-filter"></i> Filter</button>
                        <?php if (!empty($filter_country_for_states) || !empty($search_state)): ?>
                            <a href="<?php echo site_url('admin/location_settings?tab=states'); ?>" class="btn-reset"><i class="fa-solid fa-xmark"></i> Reset</a>
                        <?php endif; ?>
                    </form>

                    <button type="button" class="btn-primary-action" onclick="openAddStateModal()">
                        <i class="fa-solid fa-plus"></i> Add State / Division
                    </button>
                </div>

                <div class="table-card">
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th style="width: 60px;">#</th>
                                    <th>State / Division Name</th>
                                    <th>Country</th>
                                    <th>State Code</th>
                                    <th>Cities / Districts</th>
                                    <th>Status</th>
                                    <th style="text-align: right;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($states)): ?>
                                    <tr>
                                        <td colspan="7">
                                            <div class="empty-state">
                                                <i class="fa-solid fa-map"></i>
                                                <h4>No States or Divisions Found</h4>
                                                <p>Try clearing filters or add states manually / via API!</p>
                                            </div>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php $i = ($current_page_state - 1) * 50 + 1; foreach ($states as $s): ?>
                                        <tr>
                                            <td style="color: #94a3b8; font-weight: 600;"><?php echo $i++; ?></td>
                                            <td>
                                                <strong style="color: #0f172a; font-size: 14px;"><?php echo htmlspecialchars((string)($s->name ?? '')); ?></strong>
                                            </td>
                                            <td>
                                                <span style="font-weight: 600; color: #2563eb;"><?php echo htmlspecialchars((string)($s->country_name ?? '')); ?></span>
                                            </td>
                                            <td><span class="code-pill"><?php echo !empty($s->state_code) ? htmlspecialchars((string)($s->state_code ?? '')) : '-'; ?></span></td>
                                            <td>
                                                <a href="<?php echo site_url('admin/location_settings?tab=cities&country_id_city='.$s->country_id.'&state_id_city='.$s->id); ?>" class="count-badge-link" title="Click to view cities">
                                                    <i class="fa-solid fa-city"></i> <?php echo number_format(floatval($s->city_count ?? 0)); ?> Cities
                                                </a>
                                            </td>
                                            <td>
                                                <span class="badge-status <?php echo $s->status; ?>">
                                                    <i class="fa-solid fa-circle" style="font-size: 7px;"></i> <?php echo $s->status; ?>
                                                </span>
                                            </td>
                                            <td style="text-align: right;">
                                                <div class="action-btns" style="justify-content: flex-end;">
                                                    <form method="POST" action="<?php echo site_url('admin/location_settings'); ?>" style="display: inline;">
                                                        <input type="hidden" name="action" value="toggle_state_status">
                                                        <input type="hidden" name="id" value="<?php echo $s->id; ?>">
                                                        <button type="submit" class="btn-icon toggle" title="Toggle Status">
                                                            <i class="fa-solid fa-rotate"></i>
                                                        </button>
                                                    </form>

                                                    <button type="button" class="btn-icon edit" title="Edit State"
                                                        onclick="openEditStateModal(<?php echo htmlspecialchars(json_encode($s)); ?>)">
                                                        <i class="fa-solid fa-pen"></i>
                                                    </button>

                                                    <form method="POST" action="<?php echo site_url('admin/location_settings'); ?>" style="display: inline;" onsubmit="return confirm('Deleting <?php echo htmlspecialchars((string)($s->name ?? '')); ?> will also delete all its cities. Continue?');">
                                                        <input type="hidden" name="action" value="delete_state">
                                                        <input type="hidden" name="id" value="<?php echo $s->id; ?>">
                                                        <button type="submit" class="btn-icon delete" title="Delete State">
                                                            <i class="fa-regular fa-trash-can"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- States Pagination -->
                    <?php if ($total_pages_state > 1): ?>
                        <div class="pagination-bar">
                            <div>
                                Showing Page <strong><?php echo $current_page_state; ?></strong> of <strong><?php echo $total_pages_state; ?></strong> (Total <?php echo number_format($total_matching_states); ?> States)
                            </div>
                            <div class="pagination-links">
                                <?php 
                                $base_query = "tab=states";
                                if (!empty($filter_country_for_states)) $base_query .= "&country_id_state=".$filter_country_for_states;
                                if (!empty($search_state)) $base_query .= "&q_state=".urlencode($search_state);
                                ?>
                                <a href="<?php echo site_url('admin/location_settings?'.$base_query.'&page_state=1'); ?>" class="page-link-btn <?php echo ($current_page_state <= 1) ? 'disabled' : ''; ?>">&laquo; First</a>
                                <a href="<?php echo site_url('admin/location_settings?'.$base_query.'&page_state='.($current_page_state - 1)); ?>" class="page-link-btn <?php echo ($current_page_state <= 1) ? 'disabled' : ''; ?>">&lsaquo; Prev</a>
                                
                                <span class="page-link-btn active"><?php echo $current_page_state; ?></span>
                                
                                <a href="<?php echo site_url('admin/location_settings?'.$base_query.'&page_state='.($current_page_state + 1)); ?>" class="page-link-btn <?php echo ($current_page_state >= $total_pages_state) ? 'disabled' : ''; ?>">Next &rsaquo;</a>
                                <a href="<?php echo site_url('admin/location_settings?'.$base_query.'&page_state='.$total_pages_state); ?>" class="page-link-btn <?php echo ($current_page_state >= $total_pages_state) ? 'disabled' : ''; ?>">Last &raquo;</a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- TAB 3: CITIES / DISTRICTS -->
            <div class="tab-panel <?php echo ($active_tab === 'cities') ? 'active' : ''; ?>">
                <div class="action-toolbar">
                    <form method="GET" action="<?php echo site_url('admin/location_settings'); ?>" class="filter-form" id="cityFilterForm">
                        <input type="hidden" name="tab" value="cities">
                        <select name="country_id_city" id="filterCityCountry" class="filter-select" onchange="loadFilterStates(this.value); this.form.submit();">
                            <option value="">-- All Countries (<?php echo count($all_countries_simple); ?>) --</option>
                            <?php foreach ($all_countries_simple as $ac): ?>
                                <option value="<?php echo $ac->id; ?>" <?php echo ($filter_country_for_cities == $ac->id) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars((string)($ac->name ?? '')); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <select name="state_id_city" id="filterCityState" class="filter-select" onchange="this.form.submit()">
                            <option value="">-- All States / Divisions --</option>
                            <?php foreach ($all_states_simple as $as): ?>
                                <option value="<?php echo $as->id; ?>" <?php echo ($filter_state_for_cities == $as->id) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars((string)($as->name ?? '')); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <div class="search-input-box">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="text" name="q_city" placeholder="Search city/district..." value="<?php echo htmlspecialchars($search_city); ?>">
                        </div>
                        <button type="submit" class="btn-filter"><i class="fa-solid fa-filter"></i> Filter</button>
                        <?php if (!empty($filter_country_for_cities) || !empty($filter_state_for_cities) || !empty($search_city)): ?>
                            <a href="<?php echo site_url('admin/location_settings?tab=cities'); ?>" class="btn-reset"><i class="fa-solid fa-xmark"></i> Reset</a>
                        <?php endif; ?>
                    </form>

                    <button type="button" class="btn-primary-action" onclick="openAddCityModal()">
                        <i class="fa-solid fa-plus"></i> Add City / District
                    </button>
                </div>

                <div class="table-card">
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th style="width: 60px;">#</th>
                                    <th>City / District Name</th>
                                    <th>State / Division</th>
                                    <th>Country</th>
                                    <th>Status</th>
                                    <th style="text-align: right;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($cities)): ?>
                                    <tr>
                                        <td colspan="6">
                                            <div class="empty-state">
                                                <i class="fa-solid fa-city"></i>
                                                <h4>No Cities or Districts Found</h4>
                                                <p>Try adjusting your search criteria or add new cities!</p>
                                            </div>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php $i = ($current_page_city - 1) * 50 + 1; foreach ($cities as $ci): ?>
                                        <tr>
                                            <td style="color: #94a3b8; font-weight: 600;"><?php echo $i++; ?></td>
                                            <td>
                                                <strong style="color: #0f172a; font-size: 14px;"><?php echo htmlspecialchars((string)($ci->name ?? '')); ?></strong>
                                            </td>
                                            <td>
                                                <span style="font-weight: 600; color: #475569;"><?php echo !empty($ci->state_name) ? htmlspecialchars((string)($ci->state_name ?? '')) : '-'; ?></span>
                                            </td>
                                            <td>
                                                <span style="font-weight: 600; color: #2563eb;"><?php echo htmlspecialchars((string)($ci->country_name ?? '')); ?></span>
                                            </td>
                                            <td>
                                                <span class="badge-status <?php echo $ci->status; ?>">
                                                    <i class="fa-solid fa-circle" style="font-size: 7px;"></i> <?php echo $ci->status; ?>
                                                </span>
                                            </td>
                                            <td style="text-align: right;">
                                                <div class="action-btns" style="justify-content: flex-end;">
                                                    <form method="POST" action="<?php echo site_url('admin/location_settings'); ?>" style="display: inline;">
                                                        <input type="hidden" name="action" value="toggle_city_status">
                                                        <input type="hidden" name="id" value="<?php echo $ci->id; ?>">
                                                        <button type="submit" class="btn-icon toggle" title="Toggle Status">
                                                            <i class="fa-solid fa-rotate"></i>
                                                        </button>
                                                    </form>

                                                    <button type="button" class="btn-icon edit" title="Edit City"
                                                        onclick="openEditCityModal(<?php echo htmlspecialchars(json_encode($ci)); ?>)">
                                                        <i class="fa-solid fa-pen"></i>
                                                    </button>

                                                    <form method="POST" action="<?php echo site_url('admin/location_settings'); ?>" style="display: inline;" onsubmit="return confirm('Delete city <?php echo htmlspecialchars((string)($ci->name ?? '')); ?>?');">
                                                        <input type="hidden" name="action" value="delete_city">
                                                        <input type="hidden" name="id" value="<?php echo $ci->id; ?>">
                                                        <button type="submit" class="btn-icon delete" title="Delete City">
                                                            <i class="fa-regular fa-trash-can"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Cities Pagination -->
                    <?php if ($total_pages_city > 1): ?>
                        <div class="pagination-bar">
                            <div>
                                Showing Page <strong><?php echo $current_page_city; ?></strong> of <strong><?php echo $total_pages_city; ?></strong> (Total <?php echo number_format($total_matching_cities); ?> Cities)
                            </div>
                            <div class="pagination-links">
                                <?php 
                                $base_city_query = "tab=cities";
                                if (!empty($filter_country_for_cities)) $base_city_query .= "&country_id_city=".$filter_country_for_cities;
                                if (!empty($filter_state_for_cities)) $base_city_query .= "&state_id_city=".$filter_state_for_cities;
                                if (!empty($search_city)) $base_city_query .= "&q_city=".urlencode($search_city);
                                ?>
                                <a href="<?php echo site_url('admin/location_settings?'.$base_city_query.'&page_city=1'); ?>" class="page-link-btn <?php echo ($current_page_city <= 1) ? 'disabled' : ''; ?>">&laquo; First</a>
                                <a href="<?php echo site_url('admin/location_settings?'.$base_city_query.'&page_city='.($current_page_city - 1)); ?>" class="page-link-btn <?php echo ($current_page_city <= 1) ? 'disabled' : ''; ?>">&lsaquo; Prev</a>
                                
                                <span class="page-link-btn active"><?php echo $current_page_city; ?></span>
                                
                                <a href="<?php echo site_url('admin/location_settings?'.$base_city_query.'&page_city='.($current_page_city + 1)); ?>" class="page-link-btn <?php echo ($current_page_city >= $total_pages_city) ? 'disabled' : ''; ?>">Next &rsaquo;</a>
                                <a href="<?php echo site_url('admin/location_settings?'.$base_city_query.'&page_city='.$total_pages_city); ?>" class="page-link-btn <?php echo ($current_page_city >= $total_pages_city) ? 'disabled' : ''; ?>">Last &raquo;</a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- TAB 4: API IMPORT & SYNC -->
            <div class="tab-panel <?php echo ($active_tab === 'api_sync') ? 'active' : ''; ?>">
                <div class="api-grid">
                    <!-- Preset Card 1: Bangladesh Complete Package -->
                    <div class="api-card">
                        <div>
                            <div class="api-card-header">
                                <div class="api-card-icon bd"><i class="fa-solid fa-flag"></i></div>
                                <div class="api-card-title">
                                    <h4>Bangladesh Complete Package</h4>
                                    <p>Instant setup for all administrative areas of Bangladesh</p>
                                </div>
                            </div>
                            <ul class="api-card-features">
                                <li><i class="fa-solid fa-circle-check"></i> 1 Country: ISO (BD), Dial Code (+880), Currency (BDT)</li>
                                <li><i class="fa-solid fa-circle-check"></i> 8 Official Divisions (Dhaka, Chittagong, Rajshahi, etc.)</li>
                                <li><i class="fa-solid fa-circle-check"></i> All 64 Districts mapped to their respective divisions</li>
                            </ul>
                        </div>
                        <form method="POST" action="<?php echo site_url('admin/location_settings'); ?>" onsubmit="return confirm('Import complete Bangladesh location package?');">
                            <input type="hidden" name="action" value="seed_bangladesh">
                            <button type="submit" class="btn-card-action green">
                                <i class="fa-solid fa-bolt"></i> Sync Bangladesh (8 Divs + 64 Dists)
                            </button>
                        </form>
                    </div>

                    <!-- Preset Card 2: World Countries Database -->
                    <div class="api-card">
                        <div>
                            <div class="api-card-header">
                                <div class="api-card-icon world"><i class="fa-solid fa-globe"></i></div>
                                <div class="api-card-title">
                                    <h4>Global World Countries</h4>
                                    <p>Comprehensive ISO-3166 global country repository</p>
                                </div>
                            </div>
                            <ul class="api-card-features">
                                <li><i class="fa-solid fa-circle-check"></i> 247 Global Nations & Territories</li>
                                <li><i class="fa-solid fa-circle-check"></i> ISO 2-letter & 3-letter codes</li>
                                <li><i class="fa-solid fa-circle-check"></i> International telephone dial codes</li>
                            </ul>
                        </div>
                        <form method="POST" action="<?php echo site_url('admin/location_settings'); ?>" onsubmit="return confirm('Sync all global world countries?');">
                            <input type="hidden" name="action" value="seed_world_countries">
                            <button type="submit" class="btn-card-action blue">
                                <i class="fa-solid fa-download"></i> Sync 247 World Countries
                            </button>
                        </form>
                    </div>

                    <!-- Preset Card 3: All World States/Provinces -->
                    <div class="api-card">
                        <div>
                            <div class="api-card-header">
                                <div class="api-card-icon state"><i class="fa-solid fa-map"></i></div>
                                <div class="api-card-title">
                                    <h4>All World States / Provinces</h4>
                                    <p>Global state repository from CountriesNow REST API</p>
                                </div>
                            </div>
                            <ul class="api-card-features">
                                <li><i class="fa-solid fa-circle-check"></i> 4,600+ States/Provinces for all 240+ countries</li>
                                <li><i class="fa-solid fa-circle-check"></i> Automatic Country ID relational foreign key mapping</li>
                                <li><i class="fa-solid fa-circle-check"></i> High-speed batch processing without server timeout</li>
                            </ul>
                        </div>
                        <form method="POST" action="<?php echo site_url('admin/location_settings'); ?>" onsubmit="return confirm('Fetch and import 4,600+ global states via API?');">
                            <input type="hidden" name="action" value="import_world_states">
                            <button type="submit" class="btn-card-action orange">
                                <i class="fa-solid fa-cloud-arrow-down"></i> Sync All World States (4,600+)
                            </button>
                        </form>
                    </div>

                    <!-- Preset Card 4: All World Cities/Districts -->
                    <div class="api-card">
                        <div>
                            <div class="api-card-header">
                                <div class="api-card-icon city"><i class="fa-solid fa-city"></i></div>
                                <div class="api-card-title">
                                    <h4>All World Cities / Districts</h4>
                                    <p>Global city repository from CountriesNow REST API</p>
                                </div>
                            </div>
                            <ul class="api-card-features">
                                <li><i class="fa-solid fa-circle-check"></i> 76,000+ Major Global Cities across 227 countries</li>
                                <li><i class="fa-solid fa-circle-check"></i> USA, India, UK, Saudi Arabia, Canada, Australia, etc.</li>
                                <li><i class="fa-solid fa-circle-check"></i> Optimized multi-row SQL chunk insert</li>
                            </ul>
                        </div>
                        <form method="POST" action="<?php echo site_url('admin/location_settings'); ?>" onsubmit="return confirm('Fetch and import 76,000+ global cities via API?');">
                            <input type="hidden" name="action" value="import_world_cities">
                            <button type="submit" class="btn-card-action purple">
                                <i class="fa-solid fa-city"></i> Sync All World Cities (76,000+)
                            </button>
                        </form>
                    </div>

                    <!-- Preset Card 5: Live REST API Sync & Custom JSON -->
                    <div class="api-card" style="grid-column: 1 / -1;">
                        <div class="api-card-header">
                            <div class="api-card-icon api"><i class="fa-solid fa-arrows-rotate"></i></div>
                            <div class="api-card-title">
                                <h4>Custom REST API Endpoint / JSON Payload</h4>
                                <p>Sync live directly from custom endpoint or upload your own JSON dataset</p>
                            </div>
                        </div>

                        <form method="POST" action="<?php echo site_url('admin/location_settings'); ?>" id="apiSyncForm">
                            <input type="hidden" name="action" value="api_import">
                            
                            <div class="form-row" style="margin-bottom: 16px;">
                                <div class="form-group">
                                    <label>Select API Source Provider <span class="required">*</span></label>
                                    <select name="api_source" id="apiSourceSelect" onchange="handleApiSourceChange(this.value)">
                                        <option value="countriesnow_states">CountriesNow API (All Countries & States)</option>
                                        <option value="restcountries">RestCountries v3.1 API (All Countries, Currencies, Dial Codes)</option>
                                        <option value="custom_url">Custom REST API URL (GET Endpoint)</option>
                                        <option value="raw_json">Direct JSON Payload (Paste JSON)</option>
                                    </select>
                                </div>

                                <div class="form-group" id="customUrlGroup" style="display: none;">
                                    <label>Custom API URL <span class="required">*</span></label>
                                    <input type="url" name="custom_url" placeholder="https://api.example.com/v1/locations" value="">
                                </div>
                            </div>

                            <div class="form-group" id="rawJsonGroup" style="display: none;">
                                <label>Paste JSON Array <span class="required">*</span></label>
                                <textarea name="raw_json" rows="6" placeholder='[{"name": "Country Name", "iso2": "US", "phone_code": "+1", "currency": "USD"}]'></textarea>
                            </div>

                            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px;">
                                <p style="font-size: 12.5px; color: #64748b; margin: 0;">
                                    <i class="fa-solid fa-shield-halved"></i> Conflict checking enabled: Existing names and ISO codes will not be duplicated.
                                </p>
                                <button type="submit" class="btn-card-action blue" style="width: auto; min-width: 200px;">
                                    <i class="fa-solid fa-arrows-rotate"></i> Run Custom API Sync
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Preset Card 6: Reset / Clear Database -->
                    <div class="api-card" style="grid-column: 1 / -1; border-color: #fecaca; background: #fff5f5;">
                        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
                            <div style="display: flex; gap: 14px; align-items: center;">
                                <div class="api-card-icon danger"><i class="fa-solid fa-triangle-exclamation"></i></div>
                                <div>
                                    <h4 style="color: #991b1b; font-size: 15px; font-weight: 800;">Reset Location Database</h4>
                                    <p style="color: #b91c1c; font-size: 13px; margin: 0;">Danger: Permanently wipes all countries, states, and cities in the system.</p>
                                </div>
                            </div>
                            <form method="POST" action="<?php echo site_url('admin/location_settings'); ?>" onsubmit="return confirm('DANGER: This will delete ALL countries, states, and cities! Continue?');">
                                <input type="hidden" name="action" value="clear_all_locations">
                                <button type="submit" class="btn-card-action danger" style="width: auto; padding: 10px 20px;">
                                    <i class="fa-solid fa-trash-can"></i> Clear All Locations
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <?php $this->load->view('admin/includes/footer'); ?>
    </div>

    <!-- MODAL 1: ADD COUNTRY -->
    <div class="modal-overlay" id="addCountryModal">
        <div class="modal-box">
            <div class="modal-header">
                <h3><i class="fa-solid fa-earth-americas" style="color: #2563eb;"></i> Add New Country</h3>
                <button type="button" class="close-modal" onclick="closeModal('addCountryModal')">&times;</button>
            </div>
            <form method="POST" action="<?php echo site_url('admin/location_settings'); ?>">
                <input type="hidden" name="action" value="add_country">
                <input type="hidden" name="active_tab" value="countries">

                <div class="form-group">
                    <label>Country Name <span class="required">*</span></label>
                    <input type="text" name="name" required placeholder="e.g. Bangladesh, United States">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>ISO-2 Code</label>
                        <input type="text" name="iso2" maxlength="10" placeholder="e.g. BD, US">
                    </div>
                    <div class="form-group">
                        <label>ISO-3 Code</label>
                        <input type="text" name="iso3" maxlength="10" placeholder="e.g. BGD, USA">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Dial / Phone Code</label>
                        <input type="text" name="phone_code" placeholder="e.g. +880, +1">
                    </div>
                    <div class="form-group">
                        <label>Currency Code</label>
                        <input type="text" name="currency" maxlength="10" placeholder="e.g. BDT, USD">
                    </div>
                </div>

                <div class="form-group">
                    <label>Status</label>
                    <select name="status">
                        <option value="active" selected>Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeModal('addCountryModal')">Cancel</button>
                    <button type="submit" class="btn-save">Save Country</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 2: EDIT COUNTRY -->
    <div class="modal-overlay" id="editCountryModal">
        <div class="modal-box">
            <div class="modal-header">
                <h3><i class="fa-solid fa-pen-to-square" style="color: #2563eb;"></i> Edit Country</h3>
                <button type="button" class="close-modal" onclick="closeModal('editCountryModal')">&times;</button>
            </div>
            <form method="POST" action="<?php echo site_url('admin/location_settings'); ?>">
                <input type="hidden" name="action" value="edit_country">
                <input type="hidden" name="active_tab" value="countries">
                <input type="hidden" name="id" id="editCountryId">

                <div class="form-group">
                    <label>Country Name <span class="required">*</span></label>
                    <input type="text" name="name" id="editCountryName" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>ISO-2 Code</label>
                        <input type="text" name="iso2" id="editCountryIso2" maxlength="10">
                    </div>
                    <div class="form-group">
                        <label>ISO-3 Code</label>
                        <input type="text" name="iso3" id="editCountryIso3" maxlength="10">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Dial / Phone Code</label>
                        <input type="text" name="phone_code" id="editCountryPhoneCode">
                    </div>
                    <div class="form-group">
                        <label>Currency Code</label>
                        <input type="text" name="currency" id="editCountryCurrency" maxlength="10">
                    </div>
                </div>

                <div class="form-group">
                    <label>Status</label>
                    <select name="status" id="editCountryStatus">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeModal('editCountryModal')">Cancel</button>
                    <button type="submit" class="btn-save">Update Country</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 3: ADD STATE -->
    <div class="modal-overlay" id="addStateModal">
        <div class="modal-box">
            <div class="modal-header">
                <h3><i class="fa-solid fa-map" style="color: #2563eb;"></i> Add State / Division</h3>
                <button type="button" class="close-modal" onclick="closeModal('addStateModal')">&times;</button>
            </div>
            <form method="POST" action="<?php echo site_url('admin/location_settings'); ?>">
                <input type="hidden" name="action" value="add_state">
                <input type="hidden" name="active_tab" value="states">

                <div class="form-group">
                    <label>Country <span class="required">*</span></label>
                    <select name="country_id" required>
                        <option value="">-- Select Country --</option>
                        <?php foreach ($all_countries_simple as $ac): ?>
                            <option value="<?php echo $ac->id; ?>" <?php echo ($filter_country_for_states == $ac->id) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars((string)($ac->name ?? '')); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>State / Division Name <span class="required">*</span></label>
                    <input type="text" name="name" required placeholder="e.g. Dhaka, California, Tokyo">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>State Code</label>
                        <input type="text" name="state_code" placeholder="e.g. DH, CA">
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status">
                            <option value="active" selected>Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeModal('addStateModal')">Cancel</button>
                    <button type="submit" class="btn-save">Save State</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 4: EDIT STATE -->
    <div class="modal-overlay" id="editStateModal">
        <div class="modal-box">
            <div class="modal-header">
                <h3><i class="fa-solid fa-pen-to-square" style="color: #2563eb;"></i> Edit State / Division</h3>
                <button type="button" class="close-modal" onclick="closeModal('editStateModal')">&times;</button>
            </div>
            <form method="POST" action="<?php echo site_url('admin/location_settings'); ?>">
                <input type="hidden" name="action" value="edit_state">
                <input type="hidden" name="active_tab" value="states">
                <input type="hidden" name="id" id="editStateId">

                <div class="form-group">
                    <label>Country <span class="required">*</span></label>
                    <select name="country_id" id="editStateCountryId" required>
                        <?php foreach ($all_countries_simple as $ac): ?>
                            <option value="<?php echo $ac->id; ?>"><?php echo htmlspecialchars((string)($ac->name ?? '')); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>State / Division Name <span class="required">*</span></label>
                    <input type="text" name="name" id="editStateName" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>State Code</label>
                        <input type="text" name="state_code" id="editStateCode">
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" id="editStateStatus">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeModal('editStateModal')">Cancel</button>
                    <button type="submit" class="btn-save">Update State</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 5: ADD CITY -->
    <div class="modal-overlay" id="addCityModal">
        <div class="modal-box">
            <div class="modal-header">
                <h3><i class="fa-solid fa-city" style="color: #2563eb;"></i> Add City / District</h3>
                <button type="button" class="close-modal" onclick="closeModal('addCityModal')">&times;</button>
            </div>
            <form method="POST" action="<?php echo site_url('admin/location_settings'); ?>">
                <input type="hidden" name="action" value="add_city">
                <input type="hidden" name="active_tab" value="cities">

                <div class="form-group">
                    <label>Country <span class="required">*</span></label>
                    <select name="country_id" id="modalAddCityCountry" required onchange="fetchStatesForModal(this.value, 'modalAddCityState')">
                        <option value="">-- Select Country --</option>
                        <?php foreach ($all_countries_simple as $ac): ?>
                            <option value="<?php echo $ac->id; ?>" <?php echo ($filter_country_for_cities == $ac->id) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars((string)($ac->name ?? '')); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>State / Division</label>
                    <select name="state_id" id="modalAddCityState">
                        <option value="">-- Select State / Division (Optional) --</option>
                        <?php foreach ($all_states_simple as $as): ?>
                            <option value="<?php echo $as->id; ?>">
                                <?php echo htmlspecialchars((string)($as->name ?? '')); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>City / District Name <span class="required">*</span></label>
                    <input type="text" name="name" required placeholder="e.g. Gazipur, Mirpur, Los Angeles">
                </div>

                <div class="form-group">
                    <label>Status</label>
                    <select name="status">
                        <option value="active" selected>Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeModal('addCityModal')">Cancel</button>
                    <button type="submit" class="btn-save">Save City</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 6: EDIT CITY -->
    <div class="modal-overlay" id="editCityModal">
        <div class="modal-box">
            <div class="modal-header">
                <h3><i class="fa-solid fa-pen-to-square" style="color: #2563eb;"></i> Edit City / District</h3>
                <button type="button" class="close-modal" onclick="closeModal('editCityModal')">&times;</button>
            </div>
            <form method="POST" action="<?php echo site_url('admin/location_settings'); ?>">
                <input type="hidden" name="action" value="edit_city">
                <input type="hidden" name="active_tab" value="cities">
                <input type="hidden" name="id" id="editCityId">

                <div class="form-group">
                    <label>Country <span class="required">*</span></label>
                    <select name="country_id" id="editCityCountryId" required onchange="fetchStatesForModal(this.value, 'editCityStateId')">
                        <?php foreach ($all_countries_simple as $ac): ?>
                            <option value="<?php echo $ac->id; ?>"><?php echo htmlspecialchars((string)($ac->name ?? '')); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>State / Division</label>
                    <select name="state_id" id="editCityStateId">
                        <option value="">-- None / General --</option>
                        <?php foreach ($all_states_simple as $as): ?>
                            <option value="<?php echo $as->id; ?>"><?php echo htmlspecialchars((string)($as->name ?? '')); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>City / District Name <span class="required">*</span></label>
                    <input type="text" name="name" id="editCityName" required>
                </div>

                <div class="form-group">
                    <label>Status</label>
                    <select name="status" id="editCityStatus">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeModal('editCityModal')">Cancel</button>
                    <button type="submit" class="btn-save">Update City</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Interactive JavaScript Logic -->
    <script>
        function closeModal(id) {
            document.getElementById(id).classList.remove('show');
        }

        function openAddCountryModal() {
            document.getElementById('addCountryModal').classList.add('show');
        }

        function openEditCountryModal(country) {
            document.getElementById('editCountryId').value = country.id;
            document.getElementById('editCountryName').value = country.name;
            document.getElementById('editCountryIso2').value = country.iso2 || '';
            document.getElementById('editCountryIso3').value = country.iso3 || '';
            document.getElementById('editCountryPhoneCode').value = country.phone_code || '';
            document.getElementById('editCountryCurrency').value = country.currency || '';
            document.getElementById('editCountryStatus').value = country.status || 'active';
            document.getElementById('editCountryModal').classList.add('show');
        }

        function openAddStateModal() {
            document.getElementById('addStateModal').classList.add('show');
        }

        function openEditStateModal(state) {
            document.getElementById('editStateId').value = state.id;
            document.getElementById('editStateCountryId').value = state.country_id;
            document.getElementById('editStateName').value = state.name;
            document.getElementById('editStateCode').value = state.state_code || '';
            document.getElementById('editStateStatus').value = state.status || 'active';
            document.getElementById('editStateModal').classList.add('show');
        }

        function openAddCityModal() {
            const countryId = document.getElementById('modalAddCityCountry').value;
            if (countryId) {
                fetchStatesForModal(countryId, 'modalAddCityState');
            }
            document.getElementById('addCityModal').classList.add('show');
        }

        function openEditCityModal(city) {
            document.getElementById('editCityId').value = city.id;
            document.getElementById('editCityCountryId').value = city.country_id;
            document.getElementById('editCityName').value = city.name;
            document.getElementById('editCityStatus').value = city.status || 'active';

            // Fetch states for this country and then select the state
            fetchStatesForModal(city.country_id, 'editCityStateId', city.state_id);
            document.getElementById('editCityModal').classList.add('show');
        }

        // AJAX Fetch States for Modal
        function fetchStatesForModal(countryId, targetSelectId, selectedStateId = null) {
            const selectElem = document.getElementById(targetSelectId);
            if (!countryId) {
                selectElem.innerHTML = '<option value="">-- Select State / Division (Optional) --</option>';
                return;
            }

            selectElem.innerHTML = '<option value="">Loading states...</option>';

            fetch('<?php echo site_url("admin/get_states_by_country/"); ?>' + countryId)
                .then(res => res.json())
                .then(data => {
                    selectElem.innerHTML = '<option value="">-- Select State / Division (Optional) --</option>';
                    if (data && data.length > 0) {
                        data.forEach(s => {
                            const opt = document.createElement('option');
                            opt.value = s.id;
                            opt.textContent = s.name;
                            if (selectedStateId && selectedStateId == s.id) {
                                opt.selected = true;
                            }
                            selectElem.appendChild(opt);
                        });
                    } else {
                        selectElem.innerHTML = '<option value="">No states found for this country</option>';
                    }
                })
                .catch(err => {
                    console.error('Error fetching states:', err);
                    selectElem.innerHTML = '<option value="">Failed to load states</option>';
                });
        }

        // AJAX Fetch States for Filter dropdown
        function loadFilterStates(countryId) {
            const stateFilter = document.getElementById('filterCityState');
            if (!stateFilter) return;

            if (!countryId) {
                stateFilter.innerHTML = '<option value="">-- All States / Divisions --</option>';
                return;
            }

            fetch('<?php echo site_url("admin/get_states_by_country/"); ?>' + countryId)
                .then(res => res.json())
                .then(data => {
                    stateFilter.innerHTML = '<option value="">-- All States / Divisions --</option>';
                    if (data && data.length > 0) {
                        data.forEach(s => {
                            const opt = document.createElement('option');
                            opt.value = s.id;
                            opt.textContent = s.name;
                            stateFilter.appendChild(opt);
                        });
                    }
                })
                .catch(err => console.error(err));
        }

        function handleApiSourceChange(val) {
            const customUrlGroup = document.getElementById('customUrlGroup');
            const rawJsonGroup = document.getElementById('rawJsonGroup');

            if (val === 'custom_url') {
                customUrlGroup.style.display = 'block';
                rawJsonGroup.style.display = 'none';
            } else if (val === 'raw_json') {
                customUrlGroup.style.display = 'none';
                rawJsonGroup.style.display = 'block';
            } else {
                customUrlGroup.style.display = 'none';
                rawJsonGroup.style.display = 'none';
            }
        }

        // Close modal when clicking outside box
        document.querySelectorAll('.modal-overlay').forEach(overlay => {
            overlay.addEventListener('click', function(e) {
                if (e.target === overlay) {
                    overlay.classList.remove('show');
                }
            });
        });
    </script>
</body>
</html>
