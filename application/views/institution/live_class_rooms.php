<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Live Class Rooms', 'institution' => $institution)); ?>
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
        .stat-icon-rose { background: #ffe4e6; color: #e11d48; }
        .stat-icon-blue { background: #eff6ff; color: #2563eb; }
        .stat-icon-emerald { background: #ecfdf5; color: #059669; }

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
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)) 120px 100px;
            gap: 16px;
            align-items: flex-end;
        }

        @media (max-width: 900px) {
            .filter-form-grid {
                grid-template-columns: 1fr;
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

        /* Content Table Card */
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

        /* Live Rooms Table */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        .rooms-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .rooms-table th {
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

        .rooms-table td {
            padding: 16px 20px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 13.5px;
            color: var(--brand-dark);
            vertical-align: middle;
        }

        .rooms-table tr:hover {
            background-color: #fafbfc;
        }

        .badge-status {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .badge-live { 
            background: #ffe4e6; 
            color: #e11d48; 
            border: 1px solid #fecdd3;
            animation: pulseDot 1.6s infinite; 
        }

        .badge-upcoming { 
            background: #e0f2fe; 
            color: #0284c7; 
            border: 1px solid #bae6fd;
        }

        .badge-completed { 
            background: #ecfdf5; 
            color: #059669; 
            border: 1px solid #a7f3d0;
        }

        .badge-cancelled { 
            background: #f1f5f9; 
            color: #64748b; 
            border: 1px solid #e2e8f0;
        }

        @keyframes pulseDot {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.7; transform: scale(1.02); }
        }

        .badge-platform {
            padding: 5px 10px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .platform-zoom { background: #2d8cff; color: #ffffff; }
        .platform-meet { background: #00897b; color: #ffffff; }
        .platform-jitsi { background: #4a5568; color: #ffffff; }
        .platform-custom { background: #7c3aed; color: #ffffff; }

        .btn-join {
            background: linear-gradient(135deg, #10b981, #059669);
            color: #ffffff;
            padding: 7px 14px;
            border-radius: var(--radius-md);
            font-weight: 700;
            font-size: 12.5px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            box-shadow: 0 2px 8px rgba(16, 185, 129, 0.25);
            transition: all 0.2s ease;
        }

        .btn-join:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.35);
            color: #ffffff;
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
            
            <!-- Page Header -->
            <div class="page-header-wrap">
                <div>
                    <h1 class="page-title">
                        <i class="fa-solid fa-headset" style="color: #f59e0b;"></i>
                        Live Class Rooms
                    </h1>
                    <p class="page-subtitle">Schedule, manage, and launch online video lectures across Zoom, Google Meet, and Jitsi.</p>
                </div>
                <div>
                    <button type="button" class="btn-top-add" onclick="openAddRoomModal()">
                        <i class="fa-solid fa-plus-circle"></i> Schedule Live Class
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
            $total_rooms = !empty($rooms) ? count($rooms) : 0;
            $live_count = 0;
            $upcoming_count = 0;
            $completed_count = 0;
            if (!empty($rooms)) {
                foreach ($rooms as $r) {
                    if ($r->status === 'live') $live_count++;
                    elseif ($r->status === 'upcoming') $upcoming_count++;
                    elseif ($r->status === 'completed') $completed_count++;
                }
            }
            ?>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon stat-icon-amber">
                        <i class="fa-solid fa-chalkboard"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo number_format($total_rooms); ?></div>
                        <div class="stat-label">Total Live Classes</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-rose">
                        <i class="fa-solid fa-tower-broadcast"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo number_format($live_count); ?></div>
                        <div class="stat-label">Broadcasting Now</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-blue">
                        <i class="fa-solid fa-calendar-days"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo number_format($upcoming_count); ?></div>
                        <div class="stat-label">Upcoming Classes</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-emerald">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo number_format($completed_count); ?></div>
                        <div class="stat-label">Completed Classes</div>
                    </div>
                </div>
            </div>

            <!-- Filter Controls Panel -->
            <div class="filter-panel-card">
                <form method="GET" action="<?php echo site_url('institution/live_class_rooms'); ?>" class="filter-form-grid">
                    <div>
                        <label class="form-label">Filter Class</label>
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
                        <label class="form-label">Status</label>
                        <select name="status" class="form-control-custom">
                            <option value="">All Statuses</option>
                            <option value="live" <?php echo ($status === 'live') ? 'selected' : ''; ?>>Live Now</option>
                            <option value="upcoming" <?php echo ($status === 'upcoming') ? 'selected' : ''; ?>>Upcoming</option>
                            <option value="completed" <?php echo ($status === 'completed') ? 'selected' : ''; ?>>Completed</option>
                            <option value="cancelled" <?php echo ($status === 'cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                        </select>
                    </div>

                    <div>
                        <button type="submit" class="btn-filter" style="width: 100%;">
                            <i class="fa-solid fa-filter"></i> Filter
                        </button>
                    </div>

                    <div>
                        <a href="<?php echo site_url('institution/live_class_rooms'); ?>" class="btn-reset" style="width: 100%;">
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
                            <i class="fa-solid fa-video" style="color: #f59e0b;"></i>
                            Live Classroom Directory & Sessions
                        </h3>
                        <p>Real-time list of virtual meetings, instructors, and connection URLs</p>
                    </div>
                    <div class="search-box-wrap">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" id="liveSearchInput" class="search-input" placeholder="Search title, teacher, class..." onkeyup="filterLiveRooms()">
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="rooms-table" id="roomsTable">
                        <thead>
                            <tr>
                                <th>Class Title</th>
                                <th>Class & Section</th>
                                <th>Assigned Teacher</th>
                                <th style="text-align: center;">Platform</th>
                                <th>Date & Timing</th>
                                <th style="text-align: center;">Status</th>
                                <th style="text-align: center;">Join Link</th>
                                <th style="text-align: right; width: 100px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($rooms)): ?>
                                <?php foreach ($rooms as $r): ?>
                                    <tr class="room-row-item">
                                        <td style="font-weight: 800; color: #0f172a;">
                                            <div><?php echo html_escape((string)($r->title ?? '')); ?></div>
                                            <?php if (!empty($r->description)): ?>
                                                <div style="font-size: 12px; font-weight: 400; color: #64748b; margin-top: 2px; max-width: 260px;">
                                                    <?php echo html_escape((string)($r->description ?? '')); ?>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td style="font-weight: 700; color: #334155;">
                                            <div style="display: flex; align-items: center; gap: 6px;">
                                                <i class="fa-solid fa-graduation-cap" style="color: #f59e0b;"></i>
                                                <span><?php echo html_escape($r->class_name ?? 'Class'); ?></span>
                                                <span style="font-size: 12px; color: #64748b;">(Sec: <?php echo html_escape($r->section_name ?? 'A'); ?>)</span>
                                            </div>
                                        </td>
                                        <td style="font-weight: 600; color: #475569;">
                                            <div style="display: flex; align-items: center; gap: 6px;">
                                                <i class="fa-solid fa-user-tie" style="color: #64748b;"></i>
                                                <span><?php echo html_escape(trim(($r->first_name ?? '') . ' ' . ($r->last_name ?? 'Staff'))); ?></span>
                                            </div>
                                        </td>
                                        <td style="text-align: center;">
                                            <?php 
                                            $pClass = 'platform-zoom';
                                            $icon = 'fa-video';
                                            if ($r->meeting_platform === 'google_meet') { $pClass = 'platform-meet'; $icon = 'fa-camera-web'; }
                                            if ($r->meeting_platform === 'jitsi') { $pClass = 'platform-jitsi'; }
                                            if ($r->meeting_platform === 'custom') { $pClass = 'platform-custom'; $icon = 'fa-link'; }
                                            ?>
                                            <span class="badge-platform <?php echo $pClass; ?>">
                                                <i class="fa-solid <?php echo $icon; ?>" style="font-size: 11px;"></i>
                                                <?php echo ucfirst(str_replace('_', ' ', $r->meeting_platform)); ?>
                                            </span>
                                        </td>
                                        <td style="font-weight: 600; color: #334155;">
                                            <div><i class="fa-regular fa-calendar" style="color: #64748b; margin-right: 4px;"></i> <?php echo date('d M, Y', strtotime($r->class_date)); ?></div>
                                            <div style="font-size: 12px; color: #64748b; margin-top: 2px;">
                                                <i class="fa-regular fa-clock" style="margin-right: 4px;"></i>
                                                <?php echo date('h:i A', strtotime($r->start_time)) . ' - ' . date('h:i A', strtotime($r->end_time)); ?>
                                            </div>
                                        </td>
                                        <td style="text-align: center;">
                                            <span class="badge-status badge-<?php echo $r->status; ?>">
                                                <?php if ($r->status === 'live'): ?>
                                                    <i class="fa-solid fa-circle" style="font-size: 8px;"></i>
                                                <?php endif; ?>
                                                <?php echo ucfirst((string)($r->status ?? '')); ?>
                                            </span>
                                        </td>
                                        <td style="text-align: center;">
                                            <?php if (!empty($r->meeting_url)): ?>
                                                <?php $wa_share = 'https://wa.me/?text=' . rawurlencode('Live Class: ' . ($r->title ?? '') . ' | ' . ($r->class_name ?? '') . ' | Time: ' . ($r->start_time ?? '') . ' | Join: ' . $r->meeting_url); ?>
                                                <button type="button" onclick="navigator.clipboard.writeText(<?php echo htmlspecialchars(json_encode($r->meeting_url), ENT_QUOTES); ?>); this.textContent='Copied!';" style="background:#f1f5f9;color:#334155;border:1px solid #cbd5e1;padding:4px 8px;border-radius:6px;font-size:11px;font-weight:700;cursor:pointer;margin-right:4px;" title="Copy Join Link">Copy</button>
                                                <a href="<?php echo html_escape($wa_share); ?>" target="_blank" style="background:#dcfce7;color:#166534;padding:4px 8px;border-radius:6px;font-size:11px;font-weight:700;text-decoration:none;margin-right:4px;" title="Share on WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
                                                <a href="<?php echo html_escape((string)($r->meeting_url ?? '')); ?>" target="_blank" class="btn-join">
                                                    <i class="fa-solid fa-arrow-up-right-from-square"></i> Join Class
                                                </a>
                                            <?php else: ?>
                                                <span style="color: #94a3b8; font-size: 12px; font-style: italic;">No URL</span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="text-align: right;">
                                            <button type="button" class="action-btn edit-btn" title="Edit" onclick='openEditRoomModal(<?php echo json_encode($r, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP); ?>)'>
                                                <i class="fa-solid fa-pencil"></i>
                                            </button>
                                            <form method="POST" action="<?php echo site_url('institution/live_class_rooms'); ?>" style="display: inline-block;" onsubmit="return confirm('Are you sure you want to delete this live class session?');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?php echo $r->id; ?>">
                                                <button type="submit" class="action-btn delete-btn" title="Delete">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8">
                                        <div class="empty-state">
                                            <div class="empty-icon">
                                                <i class="fa-solid fa-headset"></i>
                                            </div>
                                            <h4 style="font-size: 16px; font-weight: 800; color: #1e293b; margin: 0 0 6px 0;">No Live Class Rooms Found</h4>
                                            <p style="font-size: 13px; color: #64748b; margin: 0 0 16px 0;">Schedule your first virtual classroom session using the button below.</p>
                                            <button type="button" class="btn-top-add" onclick="openAddRoomModal()">
                                                <i class="fa-solid fa-plus"></i> Schedule First Live Class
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
        <?php $this->load->view('institution/includes/footer'); ?>
    </div>

    <!-- Add/Edit Room Modal -->
    <div class="modal-overlay" id="roomModal">
        <div class="modal-box">
            <form method="POST" action="<?php echo site_url('institution/live_class_rooms'); ?>">
                <input type="hidden" name="action" id="modalRoomAction" value="add">
                <input type="hidden" name="id" id="modalRoomId" value="">

                <div class="modal-header-custom">
                    <h3 class="modal-title-custom" id="modalRoomTitle">
                        <i class="fa-solid fa-video" style="color: #f59e0b;"></i>
                        Schedule Live Class
                    </h3>
                    <button type="button" class="modal-close-btn" onclick="closeRoomModal()">&times;</button>
                </div>

                <div class="modal-body-custom">
                    <div style="margin-bottom: 16px;">
                        <label class="form-label">Class Title *</label>
                        <input type="text" name="title" id="modalTitle" required class="form-control-custom" placeholder="e.g. Higher Mathematics & Calculus Chapter 4">
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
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
                                        <option value="<?php echo $s->id; ?>"><?php echo html_escape((string)($s->name ?? '')); ?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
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
                        <div>
                            <label class="form-label">Meeting Platform *</label>
                            <select name="meeting_platform" id="modalPlatform" required class="form-control-custom">
                                <option value="zoom">Zoom Meeting</option>
                                <option value="google_meet">Google Meet</option>
                                <option value="jitsi">Jitsi Meet</option>
                                <option value="custom">Custom Web Link</option>
                            </select>
                        </div>
                    </div>

                    <div style="margin-bottom: 16px;">
                        <label class="form-label">Meeting URL / Join Link *</label>
                        <input type="url" name="meeting_url" id="modalUrl" required class="form-control-custom" placeholder="https://meet.google.com/... or https://zoom.us/j/...">
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                        <div>
                            <label class="form-label">Meeting ID</label>
                            <input type="text" name="meeting_id" id="modalMeetingId" class="form-control-custom" placeholder="Optional meeting id">
                        </div>
                        <div>
                            <label class="form-label">Passcode</label>
                            <input type="text" name="meeting_password" id="modalPassword" class="form-control-custom" placeholder="Optional passcode">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 12px; margin-bottom: 16px;">
                        <div>
                            <label class="form-label">Class Date *</label>
                            <input type="date" name="class_date" id="modalDate" required class="form-control-custom" value="<?php echo date('Y-m-d'); ?>">
                        </div>
                        <div>
                            <label class="form-label">Start Time *</label>
                            <input type="time" name="start_time" id="modalStart" required class="form-control-custom" value="10:00">
                        </div>
                        <div>
                            <label class="form-label">End Time *</label>
                            <input type="time" name="end_time" id="modalEnd" required class="form-control-custom" value="11:00">
                        </div>
                    </div>

                    <div style="margin-bottom: 16px;">
                        <label class="form-label">Status</label>
                        <select name="status" id="modalStatus" class="form-control-custom">
                            <option value="upcoming">Upcoming</option>
                            <option value="live">Live Now</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>

                    <div>
                        <label class="form-label">Description / Topics</label>
                        <textarea name="description" id="modalDesc" rows="3" class="form-control-custom" style="height: auto; padding: 10px;" placeholder="Syllabus, topics or equipment required for class"></textarea>
                    </div>
                </div>

                <div class="modal-footer-custom">
                    <button type="button" class="btn-cancel-modal" onclick="closeRoomModal()">Cancel</button>
                    <button type="submit" class="btn-top-add" id="modalRoomSubmit">Save Class</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const roomModal = document.getElementById('roomModal');
        const modalRoomAction = document.getElementById('modalRoomAction');
        const modalRoomId = document.getElementById('modalRoomId');
        const modalRoomTitle = document.getElementById('modalRoomTitle');
        const modalTitle = document.getElementById('modalTitle');
        const modalClass = document.getElementById('modalClass');
        const modalSection = document.getElementById('modalSection');
        const modalTeacher = document.getElementById('modalTeacher');
        const modalPlatform = document.getElementById('modalPlatform');
        const modalUrl = document.getElementById('modalUrl');
        const modalMeetingId = document.getElementById('modalMeetingId');
        const modalPassword = document.getElementById('modalPassword');
        const modalDate = document.getElementById('modalDate');
        const modalStart = document.getElementById('modalStart');
        const modalEnd = document.getElementById('modalEnd');
        const modalStatus = document.getElementById('modalStatus');
        const modalDesc = document.getElementById('modalDesc');
        const modalRoomSubmit = document.getElementById('modalRoomSubmit');

        function openAddRoomModal() {
            modalRoomAction.value = 'add';
            modalRoomId.value = '';
            modalRoomTitle.innerHTML = '<i class="fa-solid fa-video" style="color: #f59e0b;"></i> Schedule Live Class';
            modalRoomSubmit.innerHTML = '<i class="fa-solid fa-save"></i> Save Class';

            modalTitle.value = '';
            modalUrl.value = '';
            modalMeetingId.value = '';
            modalPassword.value = '';
            modalDate.value = '<?php echo date('Y-m-d'); ?>';
            modalStart.value = '10:00';
            modalEnd.value = '11:00';
            modalStatus.value = 'upcoming';
            modalDesc.value = '';

            roomModal.classList.add('active');
        }

        function openEditRoomModal(r) {
            modalRoomAction.value = 'edit';
            modalRoomId.value = r.id;
            modalRoomTitle.innerHTML = '<i class="fa-solid fa-pencil" style="color: #f59e0b;"></i> Edit Live Class';
            modalRoomSubmit.innerHTML = '<i class="fa-solid fa-check"></i> Update Class';

            modalTitle.value = r.title || '';
            modalClass.value = r.class_id || '';
            modalSection.value = r.section_id || '';
            modalTeacher.value = r.teacher_id || '';
            modalPlatform.value = r.meeting_platform || 'zoom';
            modalUrl.value = r.meeting_url || '';
            modalMeetingId.value = r.meeting_id || '';
            modalPassword.value = r.meeting_password || '';
            modalDate.value = r.class_date || '<?php echo date('Y-m-d'); ?>';
            modalStart.value = r.start_time || '10:00';
            modalEnd.value = r.end_time || '11:00';
            modalStatus.value = r.status || 'upcoming';
            modalDesc.value = r.description || '';

            roomModal.classList.add('active');
        }

        function closeRoomModal() {
            roomModal.classList.remove('active');
        }

        // Close modal on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeRoomModal();
            }
        });

        // Close on backdrop click
        window.addEventListener('click', function(e) {
            if (e.target === roomModal) {
                closeRoomModal();
            }
        });

        // Client-side search for live classrooms
        function filterLiveRooms() {
            const query = document.getElementById('liveSearchInput').value.toLowerCase().trim();
            const rows = document.querySelectorAll('#roomsTable tbody tr.room-row-item');

            rows.forEach(row => {
                const text = row.innerText.toLowerCase();
                if (text.includes(query)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }
    </script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const routines = <?php echo json_encode($routines ?? [], JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP); ?>;
    const titleInp = document.querySelector('input[name="title"]');
    if (titleInp && routines.length) {
        const wrap = document.createElement('div');
        wrap.style.cssText = 'margin-bottom:12px;padding:10px;background:#fffbeb;border:1px solid #fde68a;border-radius:8px;';
        wrap.innerHTML = '<label style="display:block;font-size:11.5px;font-weight:800;color:#92400e;margin-bottom:4px;"><i class="fa-solid fa-calendar-days"></i> Auto-fill from Class Routine:</label>'
            + '<select id="lcRoutinePicker" style="width:100%;padding:7px;border:1px solid #fcd34d;border-radius:6px;font-size:12px;">'
            + '<option value="">-- Pick Routine Slot (Optional) --</option>'
            + routines.map((rt, i) => `<option value="${i}">${rt.day} | ${rt.class_name || ''} ${rt.section_name || ''} | ${rt.subject_name || ''} | ${rt.start_time || ''}-${rt.end_time || ''}</option>`).join('')
            + '</select>';
        titleInp.parentNode.parentNode.insertBefore(wrap, titleInp.parentNode);
        document.getElementById('lcRoutinePicker').addEventListener('change', function() {
            const rt = routines[parseInt(this.value, 10)];
            if (!rt) return;
            if (titleInp) titleInp.value = (rt.subject_name || 'Live Class') + ' - ' + (rt.class_name || '');
            const c = document.querySelector('select[name="class_id"]'); if (c && rt.class_id) c.value = rt.class_id;
            const s = document.querySelector('select[name="section_id"]'); if (s && rt.section_id) s.value = rt.section_id;
            const t = document.querySelector('select[name="teacher_id"]'); if (t && rt.teacher_id) t.value = rt.teacher_id;
            const st = document.querySelector('input[name="start_time"]'); if (st && rt.start_time) st.value = rt.start_time.slice(0,5);
            const et = document.querySelector('input[name="end_time"]'); if (et && rt.end_time) et.value = rt.end_time.slice(0,5);
        });
    }
});
</script>
</body>
</html>
