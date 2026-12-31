<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Alumni Events & Reunions', 'institution' => $institution)); ?>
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

        .btn-event-primary {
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

        .btn-event-primary:hover {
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

        .search-box-custom {
            position: relative;
            min-width: 260px;
            flex: 1;
            max-width: 360px;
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

        /* Badges */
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

        .badge-upcoming {
            background: #ecfdf5;
            color: #059669;
            border: 1px solid #a7f3d0;
        }

        .badge-completed {
            background: #eff6ff;
            color: #2563eb;
            border: 1px solid #bfdbfe;
        }

        .badge-cancelled {
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
        }

        .fee-pill-free {
            background: #ecfdf5;
            color: #059669;
            padding: 3px 8px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .fee-pill-paid {
            background: #fffbeb;
            color: #d97706;
            padding: 3px 8px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            border: 1px solid #fde68a;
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
                            <i class="fa-solid fa-calendar-star"></i>
                        </span>
                        Alumni Events & Reunions
                    </h1>
                    <p class="page-subtitle">Schedule grand alumni reunions, batch meetups, career mentorship sessions, and campus visits</p>
                </div>
                <div class="header-actions">
                    <a href="<?php echo site_url('institution/alumni_manage'); ?>" class="btn-action-outline">
                        <i class="fa-solid fa-user-graduate"></i> Alumni Directory
                    </a>
                    <button type="button" class="btn-event-primary" onclick="openAddEventModal()">
                        <i class="fa-solid fa-calendar-plus"></i> Create Alumni Event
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
                $total_events = !empty($events) ? count($events) : 0;
                $upcoming_events = 0;
                $completed_events = 0;
                $free_events = 0;

                if (!empty($events)) {
                    foreach ($events as $e) {
                        if ($e->status === 'upcoming') $upcoming_events++;
                        else $completed_events++;
                        if (floatval($e->registration_fee ?? 0) <= 0) $free_events++;
                    }
                }
            ?>

            <!-- KPI Metric Summary Row -->
            <div class="kpi-row">
                <div class="kpi-card">
                    <div class="kpi-icon-wrap" style="background: #fef3c7; color: #d97706;">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>
                    <div class="kpi-metric-info">
                        <div class="kpi-label">Scheduled Events</div>
                        <div class="kpi-value"><?php echo $total_events; ?></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap" style="background: #ecfdf5; color: #059669;">
                        <i class="fa-solid fa-bullhorn"></i>
                    </div>
                    <div class="kpi-metric-info">
                        <div class="kpi-label">Upcoming Meets</div>
                        <div class="kpi-value" style="color: #059669;"><?php echo $upcoming_events; ?></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap" style="background: #eff6ff; color: #2563eb;">
                        <i class="fa-solid fa-ticket"></i>
                    </div>
                    <div class="kpi-metric-info">
                        <div class="kpi-label">Open / Free Access</div>
                        <div class="kpi-value" style="color: #2563eb;"><?php echo $free_events; ?></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap" style="background: #f1f5f9; color: #475569;">
                        <i class="fa-solid fa-flag-checkered"></i>
                    </div>
                    <div class="kpi-metric-info">
                        <div class="kpi-label">Past Reunions</div>
                        <div class="kpi-value"><?php echo $completed_events; ?></div>
                    </div>
                </div>
            </div>

            <!-- Events List Card -->
            <div class="dashboard-card">
                <div class="card-header-clean">
                    <h3>
                        <i class="fa-solid fa-table-list" style="color: var(--brand-primary);"></i>
                        Event Calendar & Logistics Schedule
                    </h3>
                    <span style="font-size: 12.5px; font-weight: 700; color: var(--text-muted);">
                        Total Events: <?php echo $total_events; ?>
                    </span>
                </div>

                <!-- Filter Toolbar -->
                <div class="filter-toolbar-wrap">
                    <div class="search-box-custom">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" id="alumniEventSearch" placeholder="Search event title, venue, schedule...">
                    </div>
                    <div style="font-size: 12.5px; color: var(--text-muted); font-weight: 600;">
                        Live Schedule Filter
                    </div>
                </div>

                <!-- Table Content -->
                <div style="overflow-x: auto;">
                    <table class="custom-data-table" id="alumniEventTable">
                        <thead>
                            <tr>
                                <th>Event Title & Overview</th>
                                <th>Event Date & Time</th>
                                <th>Venue / Location</th>
                                <th style="text-align: right;">Registration Fee</th>
                                <th>Reg. Deadline</th>
                                <th>Status</th>
                                <th style="text-align: right;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($events)): ?>
                                <?php foreach ($events as $e): ?>
                                    <tr>
                                        <td>
                                            <div style="font-weight: 700; color: var(--brand-dark); font-size: 13.5px;">
                                                <?php echo htmlspecialchars((string)($e->title ?? '')); ?>
                                            </div>
                                            <?php if (!empty($e->description)): ?>
                                                <div style="font-size: 12px; color: var(--text-muted); margin-top: 3px;">
                                                    <?php 
                                                        $desc_text = strip_tags((string)($e->description ?? ''));
                                                        echo htmlspecialchars(function_exists('character_limiter') ? character_limiter($desc_text, 60) : (mb_strlen($desc_text) > 60 ? mb_substr($desc_text, 0, 57) . '...' : $desc_text)); 
                                                    ?>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div style="font-weight: 700; color: var(--brand-dark);">
                                                <i class="fa-regular fa-calendar" style="color: var(--brand-primary); margin-right: 4px;"></i>
                                                <?php echo date('d M, Y', strtotime($e->event_date)); ?>
                                            </div>
                                            <div style="font-size: 11.5px; color: var(--text-muted); margin-top: 2px;">
                                                <i class="fa-regular fa-clock" style="margin-right: 2px;"></i>
                                                <?php echo htmlspecialchars($e->event_time ?: '10:00 AM'); ?>
                                            </div>
                                        </td>
                                        <td>
                                            <div style="font-weight: 600; color: var(--text-heading);">
                                                <i class="fa-solid fa-location-dot" style="color: #ef4444; font-size: 12px; margin-right: 4px;"></i>
                                                <?php echo htmlspecialchars((string)($e->venue ?? '')); ?>
                                            </div>
                                        </td>
                                        <td style="text-align: right;">
                                            <?php if ($e->registration_fee > 0): ?>
                                                <span class="fee-pill-paid">
                                                    ৳<?php echo number_format(floatval($e->registration_fee ?? 0), 2); ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="fee-pill-free">
                                                    <i class="fa-solid fa-gift"></i> Free Entry
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if (!empty($e->deadline)): ?>
                                                <span style="font-size: 12px; font-weight: 500;">
                                                    <?php echo date('d M, Y', strtotime($e->deadline)); ?>
                                                </span>
                                            <?php else: ?>
                                                <span style="color: #cbd5e1; font-size: 12px;">Open</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php 
                                            $st = strtolower($e->status ?? 'upcoming');
                                            if ($st === 'upcoming'): ?>
                                                <span class="badge-status-pill badge-upcoming"><i class="fa-solid fa-bullhorn"></i> Upcoming</span>
                                            <?php elseif ($st === 'completed'): ?>
                                                <span class="badge-status-pill badge-completed"><i class="fa-solid fa-check"></i> Completed</span>
                                            <?php else: ?>
                                                <span class="badge-status-pill badge-cancelled"><i class="fa-solid fa-ban"></i> Cancelled</span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="text-align: right;">
                                            <div style="display: inline-flex; align-items: center; gap: 6px;">
                                                <!-- Edit Event Button -->
                                                <button type="button" class="btn-tbl-icon" title="Edit Event" onclick='openEditEventModal(<?php echo json_encode($e, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP); ?>)'>
                                                    <i class="fa-solid fa-pen-to-square" style="color: #f59e0b;"></i>
                                                </button>

                                                <!-- Delete Event Button -->
                                                <form method="POST" action="<?php echo base_url('institution/alumni_events'); ?>" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this event?');">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="id" value="<?php echo $e->id; ?>">
                                                    <button type="submit" class="btn-tbl-icon delete" title="Delete Event">
                                                        <i class="fa-solid fa-trash-can"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" style="text-align: center; padding: 48px 16px; color: var(--text-muted);">
                                        <div style="width: 56px; height: 56px; border-radius: 50%; background: #f1f5f9; display: flex; align-items: center; justify-content: center; margin: 0 auto 14px; color: #94a3b8; font-size: 22px;">
                                            <i class="fa-solid fa-calendar-star"></i>
                                        </div>
                                        <div style="font-size: 15px; font-weight: 700; color: var(--brand-dark); margin-bottom: 4px;">No Alumni Events Scheduled</div>
                                        <p style="font-size: 13px; margin: 0; color: var(--text-muted);">Click "Create Alumni Event" above to schedule your next reunion or webinar.</p>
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

<!-- Add Event Modal -->
<div id="addEventModal" class="modal">
    <div class="modal-content-box">
        <div class="modal-header-bar">
            <h3>
                <i class="fa-solid fa-calendar-plus" style="color: var(--brand-primary);"></i>
                Schedule Alumni Event
            </h3>
            <button type="button" class="modal-close-btn" onclick="closeAddEventModal()">&times;</button>
        </div>
        <form method="POST" action="<?php echo base_url('institution/alumni_events'); ?>">
            <input type="hidden" name="action" value="create">
            
            <div class="form-grid-modal">
                <div class="form-group-modal form-group-full">
                    <label>Event Title <span style="color: #ef4444;">*</span></label>
                    <input type="text" name="title" class="form-control-modal" placeholder="e.g. Grand Silver Jubilee Reunion 2026" required>
                </div>

                <div class="form-group-modal">
                    <label>Event Date <span style="color: #ef4444;">*</span></label>
                    <input type="date" name="event_date" class="form-control-modal" required>
                </div>

                <div class="form-group-modal">
                    <label>Event Time</label>
                    <input type="text" name="event_time" class="form-control-modal" value="10:00 AM">
                </div>

                <div class="form-group-modal form-group-full">
                    <label>Venue / Location <span style="color: #ef4444;">*</span></label>
                    <input type="text" name="venue" class="form-control-modal" placeholder="e.g. Campus Main Auditorium / Sports Ground" required>
                </div>

                <div class="form-group-modal">
                    <label>Registration Fee (৳)</label>
                    <input type="number" step="0.01" name="registration_fee" class="form-control-modal" value="0.00">
                </div>

                <div class="form-group-modal">
                    <label>Registration Deadline</label>
                    <input type="date" name="deadline" class="form-control-modal">
                </div>

                <div class="form-group-modal form-group-full">
                    <label>Event Program & Description</label>
                    <textarea name="description" class="form-control-modal" rows="3" placeholder="Provide event schedule, catering details, and guest notes..."></textarea>
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 20px;">
                <button type="button" class="btn-tbl-icon" style="width: auto; padding: 10px 18px;" onclick="closeAddEventModal()">Cancel</button>
                <button type="submit" class="btn-event-primary" style="box-shadow: none;">
                    <i class="fa-solid fa-check"></i> Announce Event
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Event Modal -->
<div id="editEventModal" class="modal">
    <div class="modal-content-box">
        <div class="modal-header-bar">
            <h3>
                <i class="fa-solid fa-pen-to-square" style="color: #f59e0b;"></i>
                Edit Alumni Event
            </h3>
            <button type="button" class="modal-close-btn" onclick="closeEditEventModal()">&times;</button>
        </div>
        <form method="POST" action="<?php echo base_url('institution/alumni_events'); ?>">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id" id="edit_event_id" value="">
            
            <div class="form-grid-modal">
                <div class="form-group-modal form-group-full">
                    <label>Event Title <span style="color: #ef4444;">*</span></label>
                    <input type="text" name="title" id="edit_event_title" class="form-control-modal" required>
                </div>

                <div class="form-group-modal">
                    <label>Event Date <span style="color: #ef4444;">*</span></label>
                    <input type="date" name="event_date" id="edit_event_date" class="form-control-modal" required>
                </div>

                <div class="form-group-modal">
                    <label>Event Time</label>
                    <input type="text" name="event_time" id="edit_event_time" class="form-control-modal">
                </div>

                <div class="form-group-modal form-group-full">
                    <label>Venue / Location <span style="color: #ef4444;">*</span></label>
                    <input type="text" name="venue" id="edit_event_venue" class="form-control-modal" required>
                </div>

                <div class="form-group-modal">
                    <label>Registration Fee (৳)</label>
                    <input type="number" step="0.01" name="registration_fee" id="edit_event_fee" class="form-control-modal">
                </div>

                <div class="form-group-modal">
                    <label>Registration Deadline</label>
                    <input type="date" name="deadline" id="edit_event_deadline" class="form-control-modal">
                </div>

                <div class="form-group-modal form-group-full">
                    <label>Status</label>
                    <select name="status" id="edit_event_status" class="form-control-modal">
                        <option value="upcoming">Upcoming</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>

                <div class="form-group-modal form-group-full">
                    <label>Event Program & Description</label>
                    <textarea name="description" id="edit_event_description" class="form-control-modal" rows="3"></textarea>
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 20px;">
                <button type="button" class="btn-tbl-icon" style="width: auto; padding: 10px 18px;" onclick="closeEditEventModal()">Cancel</button>
                <button type="submit" class="btn-event-primary" style="box-shadow: none;">
                    <i class="fa-solid fa-check"></i> Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openAddEventModal() {
        document.getElementById('addEventModal').style.display = 'flex';
    }
    function closeAddEventModal() {
        document.getElementById('addEventModal').style.display = 'none';
    }

    function openEditEventModal(eventObj) {
        document.getElementById('edit_event_id').value = eventObj.id;
        document.getElementById('edit_event_title').value = eventObj.title || '';
        document.getElementById('edit_event_date').value = eventObj.event_date || '';
        document.getElementById('edit_event_time').value = eventObj.event_time || '10:00 AM';
        document.getElementById('edit_event_venue').value = eventObj.venue || '';
        document.getElementById('edit_event_fee').value = eventObj.registration_fee || '0.00';
        document.getElementById('edit_event_deadline').value = eventObj.deadline || '';
        document.getElementById('edit_event_status').value = eventObj.status || 'upcoming';
        document.getElementById('edit_event_description').value = eventObj.description || '';
        document.getElementById('editEventModal').style.display = 'flex';
    }
    function closeEditEventModal() {
        document.getElementById('editEventModal').style.display = 'none';
    }

    // Client-side quick filter
    document.getElementById('alumniEventSearch')?.addEventListener('keyup', function() {
        const query = this.value.toLowerCase();
        const rows = document.querySelectorAll('#alumniEventTable tbody tr');
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(query) ? '' : 'none';
        });
    });

    window.onclick = function(event) {
        if (event.target == document.getElementById('addEventModal')) closeAddEventModal();
        if (event.target == document.getElementById('editEventModal')) closeEditEventModal();
    };
</script>

</body>
</html>
