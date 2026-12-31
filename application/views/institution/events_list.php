<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Events Calendar & Schedule', 'institution' => $institution)); ?>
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

        .btn-add-primary {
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
            box-shadow: 0 4px 14px rgba(245, 158, 11, 0.25);
            transition: all 0.2s ease;
        }

        .btn-add-primary:hover {
            transform: translateY(-1.5px);
            box-shadow: 0 6px 18px rgba(245, 158, 11, 0.35);
            color: #ffffff;
        }

        /* KPI Metric Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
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

        .stat-icon-blue { background: #eff6ff; color: #2563eb; }
        .stat-icon-amber { background: #fffbeb; color: #d97706; }
        .stat-icon-emerald { background: #ecfdf5; color: #059669; }
        .stat-icon-purple { background: #faf5ff; color: #9333ea; }

        .stat-value {
            font-size: 22px;
            font-weight: 800;
            color: var(--brand-dark);
            line-height: 1.2;
        }

        .stat-label {
            font-size: 12px;
            font-weight: 600;
            color: var(--text-muted);
            margin-top: 3px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Filter Controls Panel */
        .filter-panel {
            background: var(--card-bg);
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-lg);
            padding: 18px 22px;
            margin-bottom: 24px;
            box-shadow: var(--shadow-card);
        }

        .filter-form {
            display: flex;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
        }

        .form-control-custom {
            padding: 9px 14px;
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-md);
            font-size: 13px;
            color: var(--text-heading);
            background: #ffffff;
            outline: none;
            transition: all 0.2s ease;
        }

        .form-control-custom:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
        }

        .btn-filter {
            background: #0f172a;
            color: #ffffff;
            border: none;
            padding: 9px 18px;
            border-radius: var(--radius-md);
            font-weight: 700;
            font-size: 13px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
        }

        .btn-filter:hover {
            background: #1e293b;
        }

        /* Content Card / Table */
        .card-main {
            background: var(--card-bg);
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-soft);
            box-shadow: var(--shadow-card);
            overflow: hidden;
            margin-bottom: 28px;
        }

        .card-header-bar {
            padding: 18px 24px;
            border-bottom: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 14px;
            background: #ffffff;
        }

        .card-header-title {
            font-size: 16px;
            font-weight: 700;
            color: var(--brand-dark);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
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
            font-size: 13px;
        }

        .search-box-input {
            width: 100%;
            padding: 8px 14px 8px 36px;
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-md);
            font-size: 13px;
            outline: none;
            transition: all 0.2s;
            box-sizing: border-box;
        }

        .search-box-input:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.12);
        }

        /* Custom Table Styling */
        .table-responsive {
            overflow-x: auto;
        }

        .custom-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        .custom-table th {
            background: #f8fafc;
            color: #475569;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            padding: 14px 18px;
            border-bottom: 1px solid var(--border-soft);
            text-align: left;
            white-space: nowrap;
        }

        .custom-table td {
            padding: 16px 18px;
            border-bottom: 1px solid #f1f5f9;
            color: var(--text-body);
            font-size: 13.5px;
            vertical-align: middle;
        }

        .custom-table tr:hover td {
            background: #fafaf9;
        }

        .custom-table tr:last-child td {
            border-bottom: none;
        }

        .type-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11.5px;
            font-weight: 700;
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

        .badge-upcoming { background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; }
        .badge-ongoing { background: #fef3c7; color: #b45309; border: 1px solid #fde68a; }
        .badge-completed { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
        .badge-cancelled { background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; }

        .audience-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
            background: #f1f5f9;
            color: #475569;
            border: 1px solid #e2e8f0;
        }

        .action-btn {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 12px;
            transition: 0.2s;
            margin-right: 4px;
        }

        .btn-edit { background: #fffbeb; color: #d97706; border: 1px solid #fde68a; }
        .btn-edit:hover { background: #fef3c7; }
        .btn-del { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }
        .btn-del:hover { background: #fee2e2; }

        /* Modal styling */
        .custom-modal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(4px);
            z-index: 9999;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .modal-body-card {
            background: #ffffff;
            width: 100%;
            max-width: 680px;
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-soft);
            box-shadow: 0 20px 45px rgba(0,0,0,0.2);
            overflow: hidden;
            animation: modalPopIn 0.2s ease-out;
            max-height: 90vh;
            overflow-y: auto;
        }

        @keyframes modalPopIn {
            from { opacity: 0; transform: scale(0.96); }
            to { opacity: 1; transform: scale(1); }
        }

        .modal-header-custom {
            padding: 18px 24px;
            border-bottom: 1px solid var(--border-soft);
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #f8fafc;
        }

        .modal-header-custom h3 {
            margin: 0;
            font-size: 16px;
            font-weight: 800;
            color: var(--brand-dark);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-close-modal {
            background: none;
            border: none;
            font-size: 20px;
            color: #94a3b8;
            cursor: pointer;
            transition: color 0.2s;
        }

        .btn-close-modal:hover {
            color: #0f172a;
        }

        .modal-content-form {
            padding: 22px 24px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .form-full {
            grid-column: span 2;
        }

        .form-group label {
            display: block;
            font-size: 12.5px;
            font-weight: 700;
            color: var(--text-heading);
            margin-bottom: 6px;
        }

        .form-control-modal {
            width: 100%;
            padding: 10px 14px;
            border-radius: var(--radius-md);
            border: 1px solid var(--border-soft);
            font-size: 13.5px;
            color: var(--text-heading);
            box-sizing: border-box;
            background: #ffffff;
            outline: none;
            transition: border-color 0.2s;
        }

        .form-control-modal:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
        }

        .modal-footer-custom {
            padding: 16px 24px;
            border-top: 1px solid var(--border-soft);
            background: #f8fafc;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .btn-secondary {
            padding: 9px 18px;
            border-radius: var(--radius-md);
            background: #e2e8f0;
            color: #334155;
            font-weight: 600;
            font-size: 13px;
            border: none;
            cursor: pointer;
        }

        .btn-modal-submit {
            padding: 10px 22px;
            border-radius: var(--radius-md);
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #ffffff;
            font-weight: 700;
            font-size: 13px;
            border: none;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.25);
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-modal-submit:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(245, 158, 11, 0.35);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 54px 20px;
            color: var(--text-muted);
        }

        .empty-state i {
            font-size: 42px;
            color: #cbd5e1;
            margin-bottom: 14px;
        }

        .empty-state h4 {
            font-size: 16px;
            font-weight: 700;
            color: var(--brand-dark);
            margin: 0 0 6px 0;
        }

        .empty-state p {
            font-size: 13px;
            margin: 0;
        }

        /* Print formatting */
        @media print {
            .main-wrapper > header,
            .content-container > .page-header-wrap .header-actions,
            .filter-panel,
            .search-box-wrap,
            .sidebar-wrap,
            .sidebar-container,
            .action-btn,
            td:last-child, th:last-child {
                display: none !important;
            }
            .content-container {
                padding: 0 !important;
                margin: 0 !important;
            }
            .card-main {
                box-shadow: none !important;
                border: 1px solid #000 !important;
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

        <!-- Main Content -->
        <main class="content-container" style="padding: 24px 30px;">
            
            <!-- Toast Alerts -->
            <?php if (!empty($success)): ?>
                <div style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; padding: 14px 20px; border-radius: 12px; margin-bottom: 24px; display: flex; align-items: center; gap: 12px; box-shadow: 0 2px 10px rgba(16, 185, 129, 0.1);">
                    <i class="fa-solid fa-circle-check" style="font-size: 18px; color: #10b981;"></i>
                    <span style="font-weight: 600; font-size: 13.5px;"><?php echo htmlspecialchars($success); ?></span>
                </div>
            <?php endif; ?>

            <?php if (!empty($error)): ?>
                <div style="background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 14px 20px; border-radius: 12px; margin-bottom: 24px; display: flex; align-items: center; gap: 12px;">
                    <i class="fa-solid fa-circle-exclamation" style="font-size: 18px; color: #ef4444;"></i>
                    <span style="font-weight: 600; font-size: 13.5px;"><?php echo htmlspecialchars($error); ?></span>
                </div>
            <?php endif; ?>

            <!-- Page Header -->
            <div class="page-header-wrap">
                <div>
                    <h1 class="page-title">
                        <span style="display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; border-radius: 12px; background: #fffbeb; border: 1px solid #fde68a;">
                            <i class="fa-solid fa-calendar-check" style="color: #f59e0b; font-size: 19px;"></i>
                        </span>
                        Institutional Events & Schedules
                    </h1>
                    <p class="page-subtitle">
                        Manage, organize, and publish academic functions, sports meets & programs for <strong><?php echo htmlspecialchars(!empty($institution->school_name) ? $institution->school_name : ($institution->branch_name ?: 'Branch')); ?></strong>
                    </p>
                </div>
                <div class="header-actions">
                    <button type="button" onclick="window.print()" class="btn-action-outline">
                        <i class="fa-solid fa-print"></i> Print Schedule
                    </button>
                    <a href="<?php echo site_url('institution/events_types'); ?>" class="btn-action-outline">
                        <i class="fa-solid fa-shapes"></i> Event Types
                    </a>
                    <button type="button" class="btn-add-primary" onclick="openEventModal()">
                        <i class="fa-solid fa-calendar-plus"></i> Schedule Event
                    </button>
                </div>
            </div>

            <?php
            $total_ev = count($events);
            $up_ev = 0;
            $on_ev = 0;
            $comp_ev = 0;
            foreach ($events as $ev) {
                if ($ev->status === 'upcoming') $up_ev++;
                elseif ($ev->status === 'ongoing') $on_ev++;
                elseif ($ev->status === 'completed') $comp_ev++;
            }
            ?>

            <!-- KPI Metric Cards Grid -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon stat-icon-blue">
                        <i class="fa-solid fa-calendar-days"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo number_format($total_ev); ?></div>
                        <div class="stat-label">Total Events</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-amber">
                        <i class="fa-solid fa-bell"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo number_format($up_ev); ?></div>
                        <div class="stat-label">Upcoming Events</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-emerald">
                        <i class="fa-solid fa-play"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo number_format($on_ev); ?></div>
                        <div class="stat-label">Ongoing Today</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-purple">
                        <i class="fa-solid fa-flag-checkered"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo number_format($comp_ev); ?></div>
                        <div class="stat-label">Completed Events</div>
                    </div>
                </div>
            </div>

            <!-- Filter Controls Panel -->
            <div class="filter-panel">
                <form class="filter-form" method="GET" action="<?php echo site_url('institution/events_list'); ?>">
                    <div>
                        <select name="type_id" class="form-control-custom" style="min-width: 190px;">
                            <option value="">All Event Types</option>
                            <?php foreach ($event_types as $et): ?>
                                <option value="<?php echo $et->id; ?>" <?php echo ($type_filter == $et->id) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars((string)($et->name ?? '')); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <select name="status" class="form-control-custom" style="min-width: 160px;">
                            <option value="">All Statuses</option>
                            <option value="upcoming" <?php echo ($status_filter == 'upcoming') ? 'selected' : ''; ?>>Upcoming</option>
                            <option value="ongoing" <?php echo ($status_filter == 'ongoing') ? 'selected' : ''; ?>>Ongoing</option>
                            <option value="completed" <?php echo ($status_filter == 'completed') ? 'selected' : ''; ?>>Completed</option>
                            <option value="cancelled" <?php echo ($status_filter == 'cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                        </select>
                    </div>

                    <div style="flex: 1; min-width: 240px;">
                        <input type="text" name="q" class="form-control-custom" style="width: 100%; box-sizing: border-box;" placeholder="Search title, venue, organizer..." value="<?php echo htmlspecialchars($search); ?>">
                    </div>

                    <div>
                        <button type="submit" class="btn-filter">
                            <i class="fa-solid fa-magnifying-glass"></i> Filter
                        </button>
                    </div>

                    <?php if (!empty($type_filter) || !empty($status_filter) || !empty($search)): ?>
                        <div>
                            <a href="<?php echo site_url('institution/events_list'); ?>" style="font-size: 13px; color: #dc2626; text-decoration: none; font-weight: 700; padding: 6px 12px; background: #fee2e2; border-radius: 8px;">
                                <i class="fa-solid fa-xmark mr-1"></i> Reset
                            </a>
                        </div>
                    <?php endif; ?>
                </form>
            </div>

            <!-- Events Schedule Table Card -->
            <div class="card-main">
                <div class="card-header-bar">
                    <h2 class="card-header-title">
                        <i class="fa-solid fa-list-check text-amber-500"></i>
                        Program Calendar & Schedules
                        <span style="font-size: 12px; font-weight: 700; color: #64748b; background: #f1f5f9; padding: 2px 8px; border-radius: 12px;">
                            <?php echo $total_ev; ?> Events
                        </span>
                    </h2>

                    <div class="search-box-wrap">
                        <i class="fa-solid fa-search"></i>
                        <input type="text" id="liveSearchInput" class="search-box-input" placeholder="Quick filter event table..." onkeyup="filterEventsTable()">
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="custom-table" id="eventsTable">
                        <thead>
                            <tr>
                                <th>Event Details</th>
                                <th>Category Type</th>
                                <th>Date & Duration</th>
                                <th>Time</th>
                                <th>Venue & Organizer</th>
                                <th>Target Audience</th>
                                <th>Status</th>
                                <th style="text-align: right;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($events)): ?>
                                <tr>
                                    <td colspan="8">
                                        <div class="empty-state">
                                            <i class="fa-solid fa-calendar-xmark"></i>
                                            <h4>No Events Scheduled Yet</h4>
                                            <p>Click "Schedule Event" above to create an institutional ceremony, seminar or sports day.</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($events as $ev): ?>
                                    <tr class="event-row">
                                        <td>
                                            <div style="font-weight: 800; color: #0f172a; font-size: 14px;">
                                                <?php echo htmlspecialchars((string)($ev->title ?? '')); ?>
                                            </div>
                                            <?php if (!empty($ev->description)): ?>
                                                <div style="font-size: 12px; color: #64748b; margin-top: 3px;">
                                                    <?php echo htmlspecialchars(substr((string)($ev->description ?? ''), 0, 55) . (strlen($ev->description) > 55 ? '...' : '')); ?>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php $col = $ev->color_code ?: '#f59e0b'; ?>
                                            <span class="type-pill" style="background: <?php echo htmlspecialchars($col.'18'); ?>; color: <?php echo htmlspecialchars($col); ?>;">
                                                <span style="width: 8px; height: 8px; border-radius: 50%; background: <?php echo htmlspecialchars($col); ?>;"></span>
                                                <?php echo htmlspecialchars($ev->type_name ?: 'General Event'); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div style="font-weight: 700; color: #0f172a;">
                                                <?php echo date('d M, Y', strtotime($ev->start_date)); ?>
                                            </div>
                                            <?php if (!empty($ev->end_date) && $ev->start_date !== $ev->end_date): ?>
                                                <span style="font-size: 11.5px; color: #64748b; font-weight: 600;">
                                                    to <?php echo date('d M, Y', strtotime($ev->end_date)); ?>
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if (!empty($ev->start_time)): ?>
                                                <span style="font-size: 12.5px; font-weight: 700; color: #334155; background: #f8fafc; border: 1px solid #e2e8f0; padding: 3px 8px; border-radius: 6px;">
                                                    <i class="fa-regular fa-clock text-amber-500 mr-1"></i><?php echo date('h:i A', strtotime($ev->start_time)); ?>
                                                </span>
                                            <?php else: ?>
                                                <span style="font-size: 12px; color: #94a3b8; font-weight: 600;">All Day</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div style="font-weight: 700; font-size: 13px; color: #1e293b;"><?php echo htmlspecialchars($ev->venue ?: 'School Campus'); ?></div>
                                            <div style="font-size: 11.5px; color: #64748b; margin-top: 1px;"><?php echo htmlspecialchars($ev->organizer ?: 'Administration'); ?></div>
                                        </td>
                                        <td>
                                            <span class="audience-badge"><?php echo ucfirst((string)($ev->target_audience ?? '')); ?></span>
                                        </td>
                                        <td>
                                            <?php if ($ev->status === 'upcoming'): ?>
                                                <span class="badge-status badge-upcoming"><i class="fa-solid fa-clock"></i> Upcoming</span>
                                            <?php elseif ($ev->status === 'ongoing'): ?>
                                                <span class="badge-status badge-ongoing"><i class="fa-solid fa-play"></i> Ongoing</span>
                                            <?php elseif ($ev->status === 'completed'): ?>
                                                <span class="badge-status badge-completed"><i class="fa-solid fa-circle-check"></i> Completed</span>
                                            <?php else: ?>
                                                <span class="badge-status badge-cancelled"><i class="fa-solid fa-circle-xmark"></i> Cancelled</span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="text-align: right; white-space: nowrap;">
                                            <button class="action-btn btn-edit" title="Edit Event" onclick='editEvent(<?php echo json_encode($ev, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP); ?>)'>
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </button>
                                            <form method="POST" action="<?php echo site_url('institution/events_list'); ?>" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this event?');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="event_id" value="<?php echo $ev->id; ?>">
                                                <button type="submit" class="action-btn btn-del" title="Delete Event">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </button>
                                            </form>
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

    <!-- Modal: Add / Edit Event -->
    <div id="eventModal" class="custom-modal">
        <div class="modal-body-card">
            <div class="modal-header-custom">
                <h3 id="modalTitle">
                    <i class="fa-solid fa-calendar-plus text-amber-500"></i> Schedule New Event
                </h3>
                <button class="btn-close-modal" onclick="closeEventModal()">&times;</button>
            </div>
            <form method="POST" action="<?php echo site_url('institution/events_list'); ?>">
                <input type="hidden" name="action" id="eventAction" value="create">
                <input type="hidden" name="event_id" id="eventId" value="">
                
                <div class="modal-content-form">
                    <div class="form-grid">
                        <div class="form-group form-full">
                            <label>Event Title <span style="color:red;">*</span></label>
                            <input type="text" name="title" id="eventTitle" class="form-control-modal" required placeholder="e.g. Annual Sports & Athletic Meet 2026">
                        </div>

                        <div class="form-group">
                            <label>Event Classification</label>
                            <select name="event_type_id" id="eventTypeSelect" class="form-control-modal">
                                <option value="">Select Event Type</option>
                                <?php foreach ($event_types as $et): ?>
                                    <option value="<?php echo $et->id; ?>"><?php echo htmlspecialchars((string)($et->name ?? '')); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Target Audience</label>
                            <select name="target_audience" id="eventAudience" class="form-control-modal">
                                <option value="all">All (Students, Teachers & Parents)</option>
                                <option value="students">Students Only</option>
                                <option value="teachers">Faculty / Staff Only</option>
                                <option value="parents">Parents Only</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Start Date <span style="color:red;">*</span></label>
                            <input type="date" name="start_date" id="startDate" class="form-control-modal" required value="<?php echo date('Y-m-d'); ?>">
                        </div>

                        <div class="form-group">
                            <label>End Date</label>
                            <input type="date" name="end_date" id="endDate" class="form-control-modal" value="<?php echo date('Y-m-d'); ?>">
                        </div>

                        <div class="form-group">
                            <label>Start Time</label>
                            <input type="time" name="start_time" id="startTime" class="form-control-modal" value="09:00">
                        </div>

                        <div class="form-group">
                            <label>End Time</label>
                            <input type="time" name="end_time" id="endTime" class="form-control-modal" value="16:00">
                        </div>

                        <div class="form-group">
                            <label>Venue / Location</label>
                            <input type="text" name="venue" id="eventVenue" class="form-control-modal" placeholder="e.g. Main Auditorium & Ground">
                        </div>

                        <div class="form-group">
                            <label>Organizer / Host Dept</label>
                            <input type="text" name="organizer" id="eventOrganizer" class="form-control-modal" placeholder="e.g. Physical Education Club">
                        </div>

                        <div class="form-group form-full">
                            <label>Status</label>
                            <select name="status" id="eventStatus" class="form-control-modal">
                                <option value="upcoming">Upcoming</option>
                                <option value="ongoing">Ongoing</option>
                                <option value="completed">Completed</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                        </div>

                        <div class="form-group form-full">
                            <label>Description & Program Rundown</label>
                            <textarea name="description" id="eventDesc" class="form-control-modal" rows="3" placeholder="Detailed rundown of the ceremony, instructions for attendees..."></textarea>
                        </div>
                    </div>
                </div>

                <div class="modal-footer-custom">
                    <button type="button" class="btn-secondary" onclick="closeEventModal()">Cancel</button>
                    <button type="submit" class="btn-modal-submit" id="btnSubmitEvent"><i class="fa-solid fa-check"></i> Save Event</button>
                </div>
            </form>
        </div>
    </div>

    <script>
    function openEventModal() {
        document.getElementById('eventAction').value = 'create';
        document.getElementById('eventId').value = '';
        document.getElementById('modalTitle').innerHTML = '<i class="fa-solid fa-calendar-plus text-amber-500"></i> Schedule New Event';
        document.getElementById('btnSubmitEvent').innerHTML = '<i class="fa-solid fa-check"></i> Save Event';
        
        document.getElementById('eventTitle').value = '';
        document.getElementById('eventTypeSelect').value = '';
        document.getElementById('eventAudience').value = 'all';
        document.getElementById('startDate').value = '<?php echo date('Y-m-d'); ?>';
        document.getElementById('endDate').value = '<?php echo date('Y-m-d'); ?>';
        document.getElementById('startTime').value = '09:00';
        document.getElementById('endTime').value = '16:00';
        document.getElementById('eventVenue').value = '';
        document.getElementById('eventOrganizer').value = '';
        document.getElementById('eventStatus').value = 'upcoming';
        document.getElementById('eventDesc').value = '';
        
        document.getElementById('eventModal').style.display = 'flex';
    }

    function editEvent(ev) {
        document.getElementById('eventAction').value = 'edit';
        document.getElementById('eventId').value = ev.id;
        document.getElementById('modalTitle').innerHTML = '<i class="fa-solid fa-pen-to-square text-amber-500"></i> Edit Scheduled Event';
        document.getElementById('btnSubmitEvent').innerHTML = '<i class="fa-solid fa-check"></i> Update Event';
        
        document.getElementById('eventTitle').value = ev.title || '';
        document.getElementById('eventTypeSelect').value = ev.event_type_id || '';
        document.getElementById('eventAudience').value = ev.target_audience || 'all';
        document.getElementById('startDate').value = ev.start_date || '<?php echo date('Y-m-d'); ?>';
        document.getElementById('endDate').value = ev.end_date || ev.start_date || '<?php echo date('Y-m-d'); ?>';
        document.getElementById('startTime').value = ev.start_time || '';
        document.getElementById('endTime').value = ev.end_time || '';
        document.getElementById('eventVenue').value = ev.venue || '';
        document.getElementById('eventOrganizer').value = ev.organizer || '';
        document.getElementById('eventStatus').value = ev.status || 'upcoming';
        document.getElementById('eventDesc').value = ev.description || '';
        
        document.getElementById('eventModal').style.display = 'flex';
    }

    function closeEventModal() {
        document.getElementById('eventModal').style.display = 'none';
    }

    // Live search filter on events
    function filterEventsTable() {
        const query = document.getElementById('liveSearchInput').value.toLowerCase();
        const rows = document.querySelectorAll('#eventsTable tbody tr.event-row');

        rows.forEach(row => {
            const text = row.innerText.toLowerCase();
            if (text.includes(query)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    window.onclick = function(e) {
        if (e.target === document.getElementById('eventModal')) {
            closeEventModal();
        }
    };
    </script>
</body>
</html>
