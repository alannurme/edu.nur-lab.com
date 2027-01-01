<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Dashboard', 'institution' => $institution)); ?>
    <!-- Chart.js for interactive analytics -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #4f46e5 0%, #3b82f6 50%, #2563eb 100%);
            --card-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.05);
            --card-shadow-hover: 0 12px 30px -4px rgba(15, 23, 42, 0.12);
        }

        .dashboard-container {
            padding-bottom: 40px;
        }

        /* Hero Welcome Banner */
        .dash-hero-banner {
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 40%, #4338ca 75%, #3b82f6 100%);
            border-radius: 18px;
            padding: 30px 34px;
            color: #ffffff;
            margin-bottom: 28px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 12px 30px -5px rgba(67, 56, 202, 0.35);
        }

        .dash-hero-banner::after {
            content: '';
            position: absolute;
            right: -60px;
            bottom: -60px;
            width: 260px;
            height: 260px;
            background: radial-gradient(circle, rgba(255,255,255,0.12) 0%, rgba(255,255,255,0) 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .dash-hero-banner::before {
            content: '';
            position: absolute;
            left: 30%;
            top: -40px;
            width: 180px;
            height: 180px;
            background: radial-gradient(circle, rgba(255,255,255,0.08) 0%, rgba(255,255,255,0) 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .hero-badge-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(255, 255, 255, 0.16);
            backdrop-filter: blur(8px);
            padding: 5px 12px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .hero-content-wrap {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            position: relative;
            z-index: 2;
        }

        .hero-left h1 {
            font-size: 26px;
            font-weight: 800;
            margin-top: 10px;
            margin-bottom: 6px;
            letter-spacing: -0.5px;
        }

        .hero-left p {
            font-size: 13.5px;
            opacity: 0.92;
            max-width: 620px;
            line-height: 1.5;
        }

        .hero-chips-bar {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 8px;
        }

        .hero-chip-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            border-radius: 30px;
            font-size: 11.5px;
            font-weight: 700;
            backdrop-filter: blur(8px);
        }

        .hero-chip-pill.chip-tier {
            background: rgba(254, 240, 138, 0.16);
            border: 1px solid rgba(254, 240, 138, 0.35);
            color: #fef08a;
        }

        .hero-chip-pill.chip-campus {
            background: rgba(186, 230, 253, 0.16);
            border: 1px solid rgba(186, 230, 253, 0.35);
            color: #e0f2fe;
        }

        /* Hero Stat Cards (Right Side) */
        .hero-right {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .hero-stat-card {
            background: #ffffff;
            color: #0f172a;
            border-radius: 14px;
            padding: 10px 16px;
            display: inline-flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.25), 0 4px 6px -2px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.9);
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            min-width: 155px;
        }

        a.hero-stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 14px 28px -4px rgba(0, 0, 0, 0.35), 0 6px 12px -2px rgba(0, 0, 0, 0.15);
            background: #f8fafc;
        }

        .stat-card-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .stat-card-icon.icon-session {
            background: #e0f2fe;
            color: #0284c7;
        }

        .stat-card-icon.icon-sms {
            background: #dcfce7;
            color: #15803d;
        }

        .stat-card-icon.icon-clock {
            background: #fef3c7;
            color: #b45309;
        }

        .stat-card-details {
            display: flex;
            flex-direction: column;
            gap: 1px;
        }

        .stat-card-label {
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #64748b;
            line-height: 1.2;
        }

        .stat-card-val {
            font-size: 16.5px;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.2;
            letter-spacing: -0.3px;
        }

        .stat-card-val.text-emerald {
            color: #15803d;
        }

        .stat-card-val.font-mono {
            font-variant-numeric: tabular-nums;
            font-family: 'Plus Jakarta Sans', monospace, sans-serif;
            font-size: 15.5px;
        }

        @media (max-width: 992px) {
            .dash-hero-banner {
                padding: 24px 20px;
            }
            .hero-right {
                width: 100%;
                justify-content: flex-start;
                gap: 10px;
            }
            .hero-stat-card {
                flex: 1 1 calc(33.33% - 10px);
                min-width: 140px;
            }
        }

        @media (max-width: 640px) {
            .hero-stat-card {
                flex: 1 1 100%;
            }
        }

        /* Primary Metrics Grid (4 items) */
        .metrics-grid-4 {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 24px;
        }

        @media (max-width: 1200px) {
            .metrics-grid-4 { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 640px) {
            .metrics-grid-4 { grid-template-columns: 1fr; }
        }

        .metric-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 22px 24px;
            border: 1px solid #e2e8f0;
            box-shadow: var(--card-shadow);
            position: relative;
            overflow: hidden;
            transition: all 0.25s ease;
            text-decoration: none;
            display: block;
            color: inherit;
            cursor: pointer;
        }

        .metric-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--card-shadow-hover);
            border-color: #cbd5e1;
        }

        .metric-card-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }

        .metric-card-title {
            font-size: 12px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .metric-icon-box {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            transition: transform 0.2s;
        }

        .metric-card:hover .metric-icon-box {
            transform: scale(1.08);
        }

        .metric-val {
            font-size: 30px;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.1;
            letter-spacing: -0.5px;
        }

        .metric-footer {
            margin-top: 10px;
            font-size: 12px;
            color: #64748b;
            display: flex;
            align-items: center;
            gap: 6px;
            font-weight: 600;
        }

        /* Financial Summary Cards Row */
        .financial-strip {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 28px;
        }

        @media (max-width: 1100px) {
            .financial-strip { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 580px) {
            .financial-strip { grid-template-columns: 1fr; }
        }

        .fin-card {
            background: #ffffff;
            border-radius: 14px;
            padding: 16px 20px;
            border: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            gap: 14px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.02);
            transition: all 0.2s;
            text-decoration: none;
            color: inherit;
            cursor: pointer;
        }

        .fin-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 16px -2px rgba(0,0,0,0.05);
            border-color: #cbd5e1;
        }

        .fin-icon-sm {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
        }

        .fin-info small {
            font-size: 11px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            display: block;
        }

        .fin-info strong {
            font-size: 18px;
            font-weight: 800;
            color: #0f172a;
        }

        /* Section Layout Grids */
        .dash-row-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 24px;
            margin-bottom: 28px;
        }

        @media (max-width: 1024px) {
            .dash-row-grid { grid-template-columns: 1fr; }
        }

        .panel-card {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            padding: 24px;
            box-shadow: var(--card-shadow);
        }

        .panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
            padding-bottom: 14px;
            border-bottom: 1px solid #f1f5f9;
        }

        .panel-title {
            font-size: 16px;
            font-weight: 800;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .panel-badge {
            font-size: 11px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 20px;
            background: #f1f5f9;
            color: #475569;
        }

        /* Quick Action Grid inside Panel */
        .actions-tile-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }

        .action-tile-btn {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            padding: 14px 16px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            color: #1e293b;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .action-tile-btn:hover {
            background: #ffffff;
            border-color: #6366f1;
            color: #4338ca;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px -2px rgba(99, 102, 241, 0.15);
        }

        .tile-icon {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            margin-bottom: 8px;
        }

        .tile-title {
            font-size: 13px;
            font-weight: 700;
            line-height: 1.2;
        }

        .tile-sub {
            font-size: 11px;
            color: #64748b;
            margin-top: 3px;
            font-weight: normal;
        }

        /* Tables & Lists */
        .dash-table {
            width: 100%;
            border-collapse: collapse;
        }

        .dash-table th {
            text-align: left;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            color: #64748b;
            padding: 10px 12px;
            border-bottom: 1px solid #e2e8f0;
            background: #f8fafc;
        }

        .dash-table td {
            padding: 12px;
            font-size: 13px;
            border-bottom: 1px solid #f1f5f9;
            color: #334155;
            vertical-align: middle;
        }

        .dash-table tr:last-child td {
            border-bottom: none;
        }

        .badge-status {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .badge-enrolled { background: #dcfce7; color: #15803d; }
        .badge-pending { background: #fef9c3; color: #a16207; }
        .badge-deposit { background: #dcfce7; color: #166534; }
        .badge-expense { background: #fee2e2; color: #991b1b; }

        /* Events list */
        .event-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 0;
            border-bottom: 1px solid #f1f5f9;
        }

        .event-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .event-date-box {
            width: 44px;
            height: 48px;
            border-radius: 10px;
            background: #e0e7ff;
            color: #3730a3;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            text-align: center;
        }

        .event-date-box .day {
            font-size: 16px;
            font-weight: 800;
            line-height: 1;
        }

        .event-date-box .mon {
            font-size: 9.5px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .event-details {
            flex-grow: 1;
        }

        .event-title {
            font-size: 13.5px;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.3;
        }

        .event-venue {
            font-size: 11px;
            color: #64748b;
            margin-top: 3px;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        /* Profile pills */
        .info-pill-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 14px;
        }

        .info-pill {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 12px 14px;
            border-radius: 10px;
        }

        .info-pill small {
            font-size: 10.5px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            display: block;
            margin-bottom: 3px;
        }

        .info-pill span {
            font-size: 13px;
            font-weight: 700;
            color: #1e293b;
        }

        /* Modern ERP Dashboard Additions */
        .erp-section-title {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 28px 0 16px 0;
            padding-bottom: 8px;
            border-bottom: 2px solid #e2e8f0;
        }
        .erp-section-title h3 {
            font-size: 17px;
            font-weight: 800;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0;
        }
        .erp-section-title h3 i {
            color: #4f46e5;
        }
        .erp-section-title span.badge-pill {
            font-size: 11.5px;
            font-weight: 700;
            color: #4338ca;
            background: #e0e7ff;
            padding: 4px 10px;
            border-radius: 20px;
        }

        /* Attendance Widgets */
        .att-overview-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 18px;
            box-shadow: var(--card-shadow);
        }
        .att-stat-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            margin-top: 14px;
            text-align: center;
        }
        .att-pill {
            padding: 10px 8px;
            border-radius: 10px;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }
        .att-pill.present { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
        .att-pill.absent  { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }
        .att-pill.late    { background: #fffbeb; color: #92400e; border: 1px solid #fde68a; }
        .att-pill.leave   { background: #f0fdf4; color: #166534; border: 1px solid #bbf7d0; }
        .att-pill strong { font-size: 18px; font-weight: 800; }
        .att-pill span { font-size: 11px; font-weight: 700; text-transform: uppercase; }

        .att-progress-bar {
            height: 8px;
            border-radius: 4px;
            background: #e2e8f0;
            overflow: hidden;
            display: flex;
            margin-top: 14px;
        }
        .att-progress-fill.present { background: #10b981; }
        .att-progress-fill.absent  { background: #ef4444; }
        .att-progress-fill.late    { background: #f59e0b; }
        .att-progress-fill.leave   { background: #3b82f6; }

        /* Schedule Timeline */
        .timeline-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 12px;
            border-radius: 10px;
            background: #f8fafc;
            border: 1px solid #f1f5f9;
            margin-bottom: 8px;
            transition: all 0.2s;
        }
        .timeline-item:hover {
            background: #ffffff;
            border-color: #cbd5e1;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        .timeline-time-badge {
            background: #eff6ff;
            color: #1d4ed8;
            font-size: 11px;
            font-weight: 800;
            padding: 5px 9px;
            border-radius: 8px;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        .timeline-info {
            flex: 1;
            min-width: 0;
        }
        .timeline-title {
            font-size: 13px;
            font-weight: 800;
            color: #0f172a;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .timeline-sub {
            font-size: 11px;
            color: #64748b;
            font-weight: 600;
        }

        /* Front desk compact grid */
        .reception-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
        }
        .rec-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 16px;
            display: flex;
            align-items: center;
            gap: 14px;
            text-decoration: none;
            color: inherit;
            cursor: pointer;
            transition: all 0.2s;
        }
        .rec-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 16px -2px rgba(0,0,0,0.06);
            border-color: #cbd5e1;
        }
        .rec-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }
        .rec-info strong {
            display: block;
            font-size: 20px;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.1;
        }
        .rec-info span {
            font-size: 11.5px;
            color: #64748b;
            font-weight: 700;
        }

        /* Birthday row */
        .bday-pill-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 8px 12px;
            background: #fff1f2;
            border: 1px solid #fecdd3;
            border-radius: 10px;
            margin-bottom: 8px;
        }
        .bday-pill-item .bday-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .bday-pill-item .bday-avatar {
            width: 32px;
            height: 32px;
            background: #f43f5e;
            color: #ffffff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 800;
        }

        /* Alert badges & lists */
        .alert-row-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 14px;
            border-radius: 10px;
            background: #ffffff;
            border: 1px solid #f1f5f9;
            margin-bottom: 8px;
            transition: all 0.15s;
        }
        .alert-row-item:hover {
            border-color: #cbd5e1;
            background: #f8fafc;
        }

        @media (max-width: 992px) {
            .reception-grid { grid-template-columns: 1fr; }
            .att-stat-row { grid-template-columns: repeat(2, 1fr); }
        }
    </style>
</head>
<body>

    <!-- Institution Sidebar Navigation -->
    <?php $this->load->view('institution/includes/sidebar', array('institution' => $institution)); ?>

    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <!-- Institution Header Bar -->
        <?php $this->load->view('institution/includes/header', array('institution' => $institution)); ?>

        <!-- Main Content -->
        <main class="content-container dashboard-container">
            <?php if (!empty($student_limit) && $student_limit > 0 && ($student_usage_pct ?? 0) >= 80): ?>
                <?php $is_crit = ($student_usage_pct >= 90); ?>
                <div style="margin-bottom:14px; padding:14px 18px; border-radius:12px; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; background:<?php echo $is_crit ? '#fef2f2' : '#fffbeb'; ?>; border:1px solid <?php echo $is_crit ? '#fecaca' : '#fde68a'; ?>; color:<?php echo $is_crit ? '#991b1b' : '#92400e'; ?>;">
                    <div style="display:flex; align-items:center; gap:10px; font-size:13.5px; font-weight:700;">
                        <i class="fa-solid fa-triangle-exclamation" style="font-size:18px;"></i>
                        <span>
                            <?php echo $is_crit ? 'Critical Student Limit Warning:' : 'Student Limit Warning:'; ?>
                            <?php echo intval($total_students ?? 0); ?> / <?php echo intval($student_limit); ?> students used (<?php echo $student_usage_pct; ?>%).
                            <?php echo $is_crit ? 'Admission may be blocked very soon — please upgrade your plan!' : 'Approaching plan limit — consider upgrading soon.'; ?>
                        </span>
                    </div>
                    <a href="<?php echo site_url('institution/subscription'); ?>" style="padding:7px 14px; border-radius:8px; background:<?php echo $is_crit ? '#dc2626' : '#f59e0b'; ?>; color:#fff; font-size:12.5px; font-weight:700; text-decoration:none;">Upgrade Plan</a>
                </div>
            <?php endif; ?>
            <?php if (intval($sms_balance ?? 0) < 100): ?>
                <div style="margin-bottom:14px; padding:12px 18px; border-radius:12px; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; background:#fff7ed; border:1px solid #fdba74; color:#9a3412;">
                    <div style="display:flex; align-items:center; gap:10px; font-size:13px; font-weight:700;">
                        <i class="fa-solid fa-comment-sms" style="font-size:17px;"></i>
                        <span>Low SMS Balance Warning: Only <strong><?php echo intval($sms_balance ?? 0); ?></strong> SMS remaining. Automated alerts &amp; fee reminders may stop soon.</span>
                    </div>
                    <a href="<?php echo site_url('institution/comm_sms_credit'); ?>" style="padding:6px 14px; border-radius:8px; background:#ea580c; color:#fff; font-size:12px; font-weight:700; text-decoration:none;">Recharge SMS</a>
                </div>
            <?php endif; ?>
            <?php 
                $CI =& get_instance();
                $has_perm = function($m_key) use ($CI) {
                    return $CI->_has_permission($m_key, 'view');
                };

                // Active academic session
                $active_session = $CI->db->where('institution_id', $institution->id)
                    ->where('is_current', 1)
                    ->get('academic_sessions')
                    ->row();
                if (!$active_session) {
                    $active_session = $CI->db->where('institution_id', $institution->id)
                        ->order_by('id', 'DESC')
                        ->get('academic_sessions')
                        ->row();
                }
                $session_display_name = $active_session ? $active_session->session_name : date('Y');
            ?>

            <!-- Hero Welcome Banner -->
            <div class="dash-hero-banner">
                <div class="hero-content-wrap">
                    <div class="hero-left">
                        <div class="hero-chips-bar">
                            <span class="hero-badge-pill">
                                <i class="fa-solid fa-sparkles"></i> Institution Suite
                            </span>
                            <span class="hero-chip-pill chip-tier">
                                <i class="fa-solid fa-crown" style="color: #fde047;"></i> <?php echo htmlspecialchars($plan_name ?? 'Standard'); ?> Tier
                            </span>
                            <span class="hero-chip-pill chip-campus">
                                <i class="fa-solid fa-code-branch" style="color: #93c5fd;"></i> <?php echo htmlspecialchars($institution->branch_name ?? 'Main Campus'); ?>
                            </span>
                        </div>
                        <h1>Welcome back, <?php echo htmlspecialchars($institution->school_name ?? 'Administrator'); ?>!</h1>
                        <p>Here is your daily administrative overview. Manage student records, teachers, fee collections, transactions, and campus events smoothly.</p>
                    </div>

                    <div class="hero-right">
                        <!-- Card 1: Academic Session -->
                        <a href="<?php echo site_url('institution/sessions'); ?>" class="hero-stat-card" title="Manage Academic Sessions">
                            <div class="stat-card-icon icon-session">
                                <i class="fa-solid fa-graduation-cap"></i>
                            </div>
                            <div class="stat-card-details">
                                <span class="stat-card-label">Session</span>
                                <span class="stat-card-val"><?php echo htmlspecialchars($session_display_name); ?></span>
                            </div>
                        </a>

                        <!-- Card 2: SMS Balance -->
                        <a href="<?php echo site_url('institution/comm_sms_credit'); ?>" class="hero-stat-card" title="Click to view &amp; recharge SMS packages">
                            <div class="stat-card-icon icon-sms">
                                <i class="fa-solid fa-comment-dots"></i>
                            </div>
                            <div class="stat-card-details">
                                <span class="stat-card-label">SMS Balance</span>
                                <span class="stat-card-val text-emerald"><?php echo number_format($sms_balance ?? 0); ?></span>
                            </div>
                        </a>

                        <!-- Card 3: Live Date & Clock -->
                        <div class="hero-stat-card">
                            <div class="stat-card-icon icon-clock">
                                <i class="fa-regular fa-clock"></i>
                            </div>
                            <div class="stat-card-details">
                                <span class="stat-card-label"><?php echo date('D, d M Y'); ?></span>
                                <span class="stat-card-val font-mono" id="heroLiveClockText"><?php echo date('h:i:s A'); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Primary 4 KPI Stats Grid -->
            <div class="metrics-grid-4">
                <!-- Total Students -->
                <?php if ($has_perm('dashboard_student_count')): ?>
                <a href="<?php echo site_url('institution/student_list'); ?>" class="metric-card">
                    <div class="metric-card-top">
                        <span class="metric-card-title">Total Students</span>
                        <div class="metric-icon-box" style="background: #eef2ff; color: #4f46e5;">
                            <i class="fa-solid fa-user-graduate"></i>
                        </div>
                    </div>
                    <div class="metric-val"><?php echo number_format($total_students); ?></div>
                    <div class="metric-footer">
                        <span style="color: #10b981; font-weight: 700;"><i class="fa-solid fa-circle-check"></i> <?php echo number_format($enrolled_students); ?> enrolled</span>
                        <span style="color: #94a3b8;">•</span>
                        <span style="color: #4f46e5; font-weight: 700;">View all &rarr;</span>
                    </div>
                </a>
                <?php endif; ?>

                <!-- Total Employees / Staff -->
                <?php if ($has_perm('dashboard_employee_count')): ?>
                <a href="<?php echo site_url('institution/employee_list'); ?>" class="metric-card">
                    <div class="metric-card-top">
                        <span class="metric-card-title">Faculty & Staff</span>
                        <div class="metric-icon-box" style="background: #ecfdf5; color: #059669;">
                            <i class="fa-solid fa-chalkboard-user"></i>
                        </div>
                    </div>
                    <div class="metric-val"><?php echo number_format($total_employees); ?></div>
                    <div class="metric-footer">
                        <span style="color: #059669; font-weight: 700;"><i class="fa-solid fa-id-badge"></i> Active records</span>
                        <span style="color: #94a3b8;">•</span>
                        <span style="color: #059669; font-weight: 700;">Manage &rarr;</span>
                    </div>
                </a>
                <?php endif; ?>

                <!-- Academic Classes -->
                <?php if ($has_perm('academic_classes')): ?>
                <a href="<?php echo site_url('institution/academic_classes'); ?>" class="metric-card">
                    <div class="metric-card-top">
                        <span class="metric-card-title">Academic Classes</span>
                        <div class="metric-icon-box" style="background: #fef3c7; color: #d97706;">
                            <i class="fa-solid fa-shapes"></i>
                        </div>
                    </div>
                    <div class="metric-val"><?php echo number_format($total_classes); ?></div>
                    <div class="metric-footer">
                        <span style="color: #d97706; font-weight: 700;"><i class="fa-solid fa-layer-group"></i> Active course levels</span>
                        <span style="color: #94a3b8;">•</span>
                        <span style="color: #d97706; font-weight: 700;">View &rarr;</span>
                    </div>
                </a>
                <?php endif; ?>

                <!-- Total Book Resources & Inventory (Hidden when empty) -->
                <?php if (($has_perm('library_book') || $has_perm('inventory_product')) && ($total_books + $total_inventory) > 0): ?>
                <a href="<?php echo site_url('institution/library_books'); ?>" class="metric-card">
                    <div class="metric-card-top">
                        <span class="metric-card-title">Library & Inventory</span>
                        <div class="metric-icon-box" style="background: #fdf2f8; color: #db2777;">
                            <i class="fa-solid fa-book-bookmark"></i>
                        </div>
                    </div>
                    <div class="metric-val"><?php echo number_format($total_books + $total_inventory); ?></div>
                    <div class="metric-footer">
                        <span style="color: #db2777; font-weight: 700;"><i class="fa-solid fa-boxes-stacked"></i> <?php echo number_format($total_books); ?> Books | <?php echo number_format($total_inventory); ?> Stock</span>
                        <span style="color: #94a3b8;">•</span>
                        <span style="color: #db2777; font-weight: 700;">Explore &rarr;</span>
                    </div>
                </a>
                <?php endif; ?>
            </div>

            <!-- Actionable Pulse Strip: Today Attendance %, Month Fee Collection vs Due, Pending Tasks -->
            <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap:14px; margin-bottom:22px;">
                <a href="<?php echo site_url('institution/attendance_student'); ?>" class="fin-card">
                    <div class="fin-icon-sm" style="background:#dcfce7; color:#15803d;"><i class="fa-solid fa-clipboard-user"></i></div>
                    <div class="fin-info">
                        <small>Today's Attendance</small>
                        <strong><?php echo ($today_att_pct !== null) ? ($today_att_pct . '%') : 'Not marked'; ?></strong>
                    </div>
                </a>
                <a href="<?php echo site_url('institution/accounting_fees_invoice'); ?>" class="fin-card">
                    <div class="fin-icon-sm" style="background:#eff6ff; color:#1d4ed8;"><i class="fa-solid fa-coins"></i></div>
                    <div class="fin-info">
                        <small>This Month Fee (Paid / Due)</small>
                        <strong style="font-size:15px;">৳<?php echo number_format($month_fees_collected ?? 0, 0); ?> <span style="color:#dc2626; font-size:13px;">/ ৳<?php echo number_format($month_fees_due ?? 0, 0); ?></span></strong>
                    </div>
                </a>
                <?php $next_ex = !empty($upcoming_exams[0]) ? $upcoming_exams[0] : null; $next_ev = !empty($upcoming_events[0]) ? $upcoming_events[0] : null; ?>
                <a href="<?php echo site_url($next_ex ? 'institution/exam_schedule' : 'institution/event_list'); ?>" class="fin-card">
                    <div class="fin-icon-sm" style="background:#fef3c7; color:#b45309;"><i class="fa-solid fa-calendar-star"></i></div>
                    <div class="fin-info">
                        <small><?php echo $next_ex ? 'Next Exam' : 'Upcoming Event'; ?></small>
                        <strong style="font-size:14px;"><?php echo htmlspecialchars($next_ex ? (($next_ex->subject_name ?: $next_ex->exam_title) . ' (' . date('d M', strtotime($next_ex->exam_date)) . ')') : ($next_ev ? ($next_ev->title . ' (' . date('d M', strtotime($next_ev->start_date)) . ')') : 'None scheduled')); ?></strong>
                    </div>
                </a>
            </div>

            <!-- Pending Action Center (All Pending Work in One Place) -->
            <div style="background:#fff; border:1px solid #e2e8f0; border-radius:14px; padding:14px 18px; margin-bottom:22px; box-shadow: var(--card-shadow);">
                <div style="font-size:12px; font-weight:800; color:#475569; text-transform:uppercase; letter-spacing:0.5px; margin-bottom:10px;">
                    <i class="fa-solid fa-list-check" style="color:#f59e0b; margin-right:5px;"></i> Pending Action Center
                </div>
                <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap:10px;">
                    <a href="<?php echo site_url('institution/online_admission'); ?>" style="display:flex; justify-content:space-between; align-items:center; padding:10px 14px; border-radius:10px; background:#eff6ff; color:#1e40af; text-decoration:none; font-size:13px; font-weight:700;">
                        <span><i class="fa-solid fa-user-plus"></i> Online Admissions</span>
                        <span style="background:#2563eb; color:#fff; padding:2px 8px; border-radius:12px; font-size:11.5px;"><?php echo intval($pending_online_admissions ?? 0); ?></span>
                    </a>
                    <a href="<?php echo site_url('institution/accounting_offline_payments'); ?>" style="display:flex; justify-content:space-between; align-items:center; padding:10px 14px; border-radius:10px; background:#fef3c7; color:#92400e; text-decoration:none; font-size:13px; font-weight:700;">
                        <span><i class="fa-solid fa-money-check-dollar"></i> Offline Payments</span>
                        <span style="background:#d97706; color:#fff; padding:2px 8px; border-radius:12px; font-size:11.5px;"><?php echo intval($pending_offline_count ?? 0); ?></span>
                    </a>
                    <a href="<?php echo site_url('institution/leave_applications'); ?>" style="display:flex; justify-content:space-between; align-items:center; padding:10px 14px; border-radius:10px; background:#ecfdf5; color:#065f46; text-decoration:none; font-size:13px; font-weight:700;">
                        <span><i class="fa-solid fa-envelope-open-text"></i> Leave Requests</span>
                        <span style="background:#059669; color:#fff; padding:2px 8px; border-radius:12px; font-size:11.5px;"><?php echo intval($pending_leave_count ?? 0); ?></span>
                    </a>
                    <a href="<?php echo site_url('institution/reception_complaint'); ?>" style="display:flex; justify-content:space-between; align-items:center; padding:10px 14px; border-radius:10px; background:#fef2f2; color:#991b1b; text-decoration:none; font-size:13px; font-weight:700;">
                        <span><i class="fa-solid fa-circle-exclamation"></i> Complaints</span>
                        <span style="background:#dc2626; color:#fff; padding:2px 8px; border-radius:12px; font-size:11.5px;"><?php echo intval($pending_complaints ?? 0); ?></span>
                    </a>
                </div>
            </div>

            <!-- Financial Strip: Cash Inflow, Expense, Collected Fees, Outstanding Fees -->
            <?php if ($has_perm('dashboard_monthly_income_expense') || $has_perm('dashboard_annual_student_fees') || $has_perm('acc_reports') || $has_perm('fees_reports')): ?>
            <div class="financial-strip">
                <a href="<?php echo site_url('institution/office_transactions'); ?>" class="fin-card">
                    <div class="fin-icon-sm" style="background: #ecfdf5; color: #059669;">
                        <i class="fa-solid fa-money-bill-trend-up"></i>
                    </div>
                    <div class="fin-info">
                        <small>Total Cash Deposits</small>
                        <strong><?php echo htmlspecialchars($institution->currency_symbol ?? '৳'); ?> <?php echo number_format($total_deposits, 2); ?></strong>
                    </div>
                </a>

                <a href="<?php echo site_url('institution/office_expense'); ?>" class="fin-card">
                    <div class="fin-icon-sm" style="background: #fef2f2; color: #dc2626;">
                        <i class="fa-solid fa-file-invoice-dollar"></i>
                    </div>
                    <div class="fin-info">
                        <small>Total Cash Expenses</small>
                        <strong><?php echo htmlspecialchars($institution->currency_symbol ?? '৳'); ?> <?php echo number_format($total_expenses, 2); ?></strong>
                    </div>
                </a>

                <a href="<?php echo site_url('institution/accounting_fees_invoice'); ?>" class="fin-card">
                    <div class="fin-icon-sm" style="background: #eef2ff; color: #4f46e5;">
                        <i class="fa-solid fa-receipt"></i>
                    </div>
                    <div class="fin-info">
                        <small>Fees Collected</small>
                        <strong style="color: #4f46e5;"><?php echo htmlspecialchars($institution->currency_symbol ?? '৳'); ?> <?php echo number_format($fees_collected, 2); ?></strong>
                    </div>
                </a>

                <a href="<?php echo site_url('institution/accounting_due_invoice'); ?>" class="fin-card">
                    <div class="fin-icon-sm" style="background: #fffbeb; color: #d97706;">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                    </div>
                    <div class="fin-info">
                        <small>Fees Due / Outstanding</small>
                        <strong style="color: #d97706;"><?php echo htmlspecialchars($institution->currency_symbol ?? '৳'); ?> <?php echo number_format($fees_due, 2); ?></strong>
                    </div>
                </a>
            </div>
            <?php endif; ?>

            <!-- ======================================================== -->
            <!-- SECTION 1: TODAY'S LIVE ATTENDANCE & CLASS SCHEDULE      -->
            <!-- ======================================================== -->
            <div class="erp-section-title">
                <h3><i class="fa-solid fa-clipboard-user"></i> Today's Live Attendance & Schedule</h3>
                <span class="badge-pill"><?php echo date('d M, Y (l)'); ?></span>
            </div>

            <div class="dash-row-grid">
                <!-- 1. Live Student & Staff Attendance -->
                <div class="panel-card">
                    <div class="panel-header">
                        <div class="panel-title">
                            <i class="fa-solid fa-users-viewfinder" style="color: #10b981;"></i>
                            Today's Attendance Summary
                        </div>
                        <a href="<?php echo site_url('institution/attendance_student'); ?>" style="font-size: 12px; font-weight: 700; color: #10b981; text-decoration: none;">Mark Attendance &rarr;</a>
                    </div>

                    <!-- Students Attendance Box -->
                    <div class="att-overview-card" style="margin-bottom: 14px;">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <div style="font-size: 13px; font-weight: 800; color: #0f172a; display: flex; align-items: center; gap: 6px;">
                                <i class="fa-solid fa-user-graduate" style="color: #4f46e5;"></i> Student Attendance
                            </div>
                            <span style="font-size: 11px; font-weight: 700; color: #64748b;">
                                Marked: <strong><?php echo $today_std_total_marked; ?></strong> / <?php echo $total_students; ?>
                            </span>
                        </div>

                        <div class="att-stat-row">
                            <div class="att-pill present">
                                <strong><?php echo $today_std_present; ?></strong>
                                <span>Present</span>
                            </div>
                            <div class="att-pill absent">
                                <strong><?php echo $today_std_absent; ?></strong>
                                <span>Absent</span>
                            </div>
                            <div class="att-pill late">
                                <strong><?php echo $today_std_late; ?></strong>
                                <span>Late</span>
                            </div>
                            <div class="att-pill leave">
                                <strong><?php echo $today_std_leave; ?></strong>
                                <span>Leave</span>
                            </div>
                        </div>

                        <?php 
                            $std_pct_present = ($today_std_total_marked > 0) ? round(($today_std_present / $today_std_total_marked) * 100) : 0;
                            $std_pct_absent  = ($today_std_total_marked > 0) ? round(($today_std_absent / $today_std_total_marked) * 100) : 0;
                            $std_pct_late    = ($today_std_total_marked > 0) ? round(($today_std_late / $today_std_total_marked) * 100) : 0;
                            $std_pct_leave   = ($today_std_total_marked > 0) ? round(($today_std_leave / $today_std_total_marked) * 100) : 0;
                        ?>
                        <div class="att-progress-bar" title="Present: <?php echo $std_pct_present; ?>%">
                            <div class="att-progress-fill present" style="width: <?php echo $std_pct_present; ?>%;"></div>
                            <div class="att-progress-fill late" style="width: <?php echo $std_pct_late; ?>%;"></div>
                            <div class="att-progress-fill leave" style="width: <?php echo $std_pct_leave; ?>%;"></div>
                            <div class="att-progress-fill absent" style="width: <?php echo $std_pct_absent; ?>%;"></div>
                        </div>
                    </div>

                    <!-- Staff Attendance Box -->
                    <div class="att-overview-card">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <div style="font-size: 13px; font-weight: 800; color: #0f172a; display: flex; align-items: center; gap: 6px;">
                                <i class="fa-solid fa-chalkboard-user" style="color: #059669;"></i> Faculty & Staff Attendance
                            </div>
                            <span style="font-size: 11px; font-weight: 700; color: #64748b;">
                                Marked: <strong><?php echo $today_emp_total_marked; ?></strong> / <?php echo $total_employees; ?>
                            </span>
                        </div>

                        <div class="att-stat-row">
                            <div class="att-pill present">
                                <strong><?php echo $today_emp_present; ?></strong>
                                <span>Present</span>
                            </div>
                            <div class="att-pill absent">
                                <strong><?php echo $today_emp_absent; ?></strong>
                                <span>Absent</span>
                            </div>
                            <div class="att-pill late">
                                <strong><?php echo $today_emp_late; ?></strong>
                                <span>Late</span>
                            </div>
                            <div class="att-pill leave">
                                <strong><?php echo $today_emp_leave; ?></strong>
                                <span>Leave</span>
                            </div>
                        </div>

                        <?php 
                            $emp_pct_present = ($today_emp_total_marked > 0) ? round(($today_emp_present / $today_emp_total_marked) * 100) : 0;
                            $emp_pct_absent  = ($today_emp_total_marked > 0) ? round(($today_emp_absent / $today_emp_total_marked) * 100) : 0;
                        ?>
                        <div class="att-progress-bar" title="Present: <?php echo $emp_pct_present; ?>%">
                            <div class="att-progress-fill present" style="width: <?php echo $emp_pct_present; ?>%;"></div>
                            <div class="att-progress-fill absent" style="width: <?php echo $emp_pct_absent; ?>%;"></div>
                        </div>
                    </div>
                </div>

                <!-- 2. Today's Class Schedule / Live Timeline -->
                <div class="panel-card">
                    <div class="panel-header">
                        <div class="panel-title">
                            <i class="fa-solid fa-clock-rotate-left" style="color: #2563eb;"></i>
                            Today's Class Schedule (<?php echo $today_day; ?>)
                        </div>
                        <a href="<?php echo site_url('institution/class_schedule'); ?>" style="font-size: 12px; font-weight: 700; color: #2563eb; text-decoration: none;">Full Routine &rarr;</a>
                    </div>

                    <?php if (!empty($today_class_schedules)): ?>
                        <div style="max-height: 290px; overflow-y: auto; padding-right: 4px;">
                            <?php foreach ($today_class_schedules as $cs): ?>
                                <div class="timeline-item">
                                    <div class="timeline-time-badge">
                                        <i class="fa-regular fa-clock"></i>
                                        <?php echo htmlspecialchars($cs->start_time ?? ''); ?> - <?php echo htmlspecialchars($cs->end_time ?? ''); ?>
                                    </div>
                                    <div class="timeline-info">
                                        <div class="timeline-title">
                                            <?php echo htmlspecialchars($cs->subject_name ?? 'Subject'); ?> (<?php echo htmlspecialchars($cs->class_name ?? 'Class'); ?><?php if (!empty($cs->section_name)): ?> - Sec <?php echo htmlspecialchars($cs->section_name); ?><?php endif; ?>)
                                        </div>
                                        <div class="timeline-sub">
                                            <i class="fa-solid fa-user-tie"></i> <?php echo htmlspecialchars($cs->teacher_name ?? 'Assigned Faculty'); ?>
                                            <?php if (!empty($cs->room_no)): ?>
                                                • <i class="fa-solid fa-door-open"></i> Room: <?php echo htmlspecialchars((string)($cs->room_no ?? '')); ?>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <span style="font-size: 10px; font-weight: 800; background: #e0f2fe; color: #0369a1; padding: 3px 7px; border-radius: 6px;">Active</span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div style="text-align: center; padding: 45px 20px; color: #94a3b8;">
                            <i class="fa-regular fa-calendar-xmark" style="font-size: 38px; margin-bottom: 10px; opacity: 0.5;"></i>
                            <p style="font-size: 13.5px; font-weight: 600; margin-bottom: 8px;">No class schedules recorded for <?php echo $today_day; ?>.</p>
                            <a href="<?php echo site_url('institution/class_schedule'); ?>" style="font-size: 12.5px; font-weight: 700; color: #2563eb;">+ Create Class Schedule</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- ======================================================== -->
            <!-- SECTION 2: FRONT DESK & RECEPTION + SMS OVERVIEW          -->
            <!-- ======================================================== -->
            <div class="erp-section-title">
                <h3><i class="fa-solid fa-headset"></i> Reception & Communication</h3>
                <span class="badge-pill">Daily Interaction</span>
            </div>

            <!-- Front Desk Summary Counters -->
            <div class="reception-grid" style="margin-bottom: 20px;">
                <a href="<?php echo site_url('institution/reception_enquiry'); ?>" class="rec-card">
                    <div class="rec-icon" style="background: #eef2ff; color: #4f46e5;">
                        <i class="fa-solid fa-clipboard-question"></i>
                    </div>
                    <div class="rec-info">
                        <strong><?php echo number_format($new_enquiries_today); ?></strong>
                        <span>Today's Admission Enquiries</span>
                    </div>
                    <span style="margin-left: auto; font-size: 12px; font-weight: 700; color: #4f46e5;">View &rarr;</span>
                </a>

                <a href="<?php echo site_url('institution/reception_visitors'); ?>" class="rec-card">
                    <div class="rec-icon" style="background: #ecfdf5; color: #059669;">
                        <i class="fa-solid fa-address-book"></i>
                    </div>
                    <div class="rec-info">
                        <strong><?php echo number_format($visitors_today); ?></strong>
                        <span>Campus Visitors Today</span>
                    </div>
                    <span style="margin-left: auto; font-size: 12px; font-weight: 700; color: #059669;">Logs &rarr;</span>
                </a>

                <a href="<?php echo site_url('institution/reception_complaints'); ?>" class="rec-card">
                    <div class="rec-icon" style="background: #fef2f2; color: #dc2626;">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                    </div>
                    <div class="rec-info">
                        <strong><?php echo number_format($pending_complaints); ?></strong>
                        <span>Pending Complaints</span>
                    </div>
                    <span style="margin-left: auto; font-size: 12px; font-weight: 700; color: #dc2626;">Resolve &rarr;</span>
                </a>
            </div>

            <div class="dash-row-grid">
                <!-- SMS Credit & Quick Broadcast Card -->
                <div class="panel-card">
                    <div class="panel-header">
                        <div class="panel-title">
                            <i class="fa-solid fa-comment-sms" style="color: #7c3aed;"></i>
                            SMS Balance & Quick Broadcast
                        </div>
                        <a href="<?php echo site_url('institution/comm_sms_credit'); ?>" style="font-size: 12px; font-weight: 700; color: #7c3aed; text-decoration: none;">SMS Portal &rarr;</a>
                    </div>

                    <div style="display: flex; align-items: center; justify-content: space-between; padding: 16px; background: linear-gradient(135deg, #f5f3ff, #ede9fe); border-radius: 12px; border: 1px solid #ddd6fe; margin-bottom: 14px;">
                        <div>
                            <span style="font-size: 11px; font-weight: 800; color: #6d28d9; text-transform: uppercase;">Available SMS Credits</span>
                            <div style="font-size: 28px; font-weight: 800; color: #4c1d95; line-height: 1.1; margin-top: 4px;">
                                <?php echo number_format($sms_balance); ?> <span style="font-size: 13px; font-weight: 600; color: #6d28d9;">SMS Remaining</span>
                            </div>
                        </div>
                        <a href="<?php echo site_url('institution/comm_sms_credit'); ?>" style="background: #7c3aed; color: #ffffff; padding: 8px 14px; border-radius: 8px; font-weight: 700; font-size: 12px; text-decoration: none; box-shadow: 0 2px 8px rgba(124, 58, 237, 0.25);">
                            <i class="fa-solid fa-plus"></i> Recharge
                        </a>
                    </div>

                    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                        <a href="<?php echo site_url('institution/comm_send'); ?>" style="flex: 1; min-width: 130px; text-align: center; padding: 10px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 12px; font-weight: 700; color: #1e293b; text-decoration: none; transition: background 0.15s;" onmouseover="this.style.background='#f8fafc';" onmouseout="this.style.background='#ffffff';">
                            <i class="fa-solid fa-paper-plane" style="color: #2563eb; margin-right: 4px;"></i> Send Notice SMS
                        </a>
                        <a href="<?php echo site_url('institution/comm_send'); ?>" style="flex: 1; min-width: 130px; text-align: center; padding: 10px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 12px; font-weight: 700; color: #1e293b; text-decoration: none; transition: background 0.15s;" onmouseover="this.style.background='#f8fafc';" onmouseout="this.style.background='#ffffff';">
                            <i class="fa-solid fa-user-clock" style="color: #dc2626; margin-right: 4px;"></i> Absent Alert SMS
                        </a>
                    </div>
                </div>

                <!-- Today's Birthday Celebrations -->
                <div class="panel-card">
                    <div class="panel-header">
                        <div class="panel-title">
                            <i class="fa-solid fa-cake-candles" style="color: #f43f5e;"></i>
                            Today's Birthday Wishes
                        </div>
                        <span class="panel-badge" style="background: #ffe4e6; color: #e11d48;"><?php echo count($today_student_birthdays) + count($today_staff_birthdays); ?> Celebrants</span>
                    </div>

                    <?php if (!empty($today_student_birthdays) || !empty($today_staff_birthdays)): ?>
                        <div style="max-height: 220px; overflow-y: auto;">
                            <?php foreach ($today_student_birthdays as $sbd): ?>
                                <div class="bday-pill-item">
                                    <div class="bday-info">
                                        <div class="bday-avatar"><i class="fa-solid fa-gift"></i></div>
                                        <div>
                                            <div style="font-size: 12.5px; font-weight: 800; color: #881337;">
                                                <?php echo htmlspecialchars($sbd->first_name . ' ' . $sbd->last_name); ?>
                                            </div>
                                            <small style="color: #9f1239; font-weight: 600;">Student • <?php echo htmlspecialchars($sbd->class_name ?? 'Class'); ?> (Roll: <?php echo htmlspecialchars($sbd->roll_no ?? '-'); ?>)</small>
                                        </div>
                                    </div>
                                    <a href="<?php echo site_url('institution/comm_send?student_id='.$sbd->id); ?>" style="font-size: 11px; font-weight: 700; background: #e11d48; color: #ffffff; padding: 4px 10px; border-radius: 6px; text-decoration: none;">
                                        <i class="fa-solid fa-paper-plane"></i> Wish SMS
                                    </a>
                                </div>
                            <?php endforeach; ?>

                            <?php foreach ($today_staff_birthdays as $ebd): ?>
                                <div class="bday-pill-item" style="background: #fdf2f8; border-color: #fbcfe8;">
                                    <div class="bday-info">
                                        <div class="bday-avatar" style="background: #db2777;"><i class="fa-solid fa-briefcase"></i></div>
                                        <div>
                                            <div style="font-size: 12.5px; font-weight: 800; color: #831843;">
                                                <?php echo htmlspecialchars($ebd->first_name . ' ' . $ebd->last_name); ?>
                                            </div>
                                            <small style="color: #9d174d; font-weight: 600;">Faculty / Staff • <?php echo htmlspecialchars($ebd->dept_name ?? 'Campus Team'); ?></small>
                                        </div>
                                    </div>
                                    <a href="<?php echo site_url('institution/comm_send?employee_id='.$ebd->id); ?>" style="font-size: 11px; font-weight: 700; background: #db2777; color: #ffffff; padding: 4px 10px; border-radius: 6px; text-decoration: none;">
                                        <i class="fa-solid fa-paper-plane"></i> Wish SMS
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div style="text-align: center; padding: 36px 15px; color: #94a3b8;">
                            <i class="fa-solid fa-cake-candles" style="font-size: 34px; margin-bottom: 8px; opacity: 0.4;"></i>
                            <p style="font-size: 13px; font-weight: 600;">No birthdays recorded for students or teachers today.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- ======================================================== -->
            <!-- SECTION 3: UPCOMING EXAMS, LIBRARY OVERDUE & INVENTORY    -->
            <!-- ======================================================== -->
            <div class="erp-section-title">
                <h3><i class="fa-solid fa-file-pen"></i> Exams & Resource Alerts</h3>
                <span class="badge-pill">Critical Reminders</span>
            </div>

            <div class="dash-row-grid">
                <!-- Upcoming Exams & Pending Marks Alert -->
                <div class="panel-card">
                    <div class="panel-header">
                        <div class="panel-title">
                            <i class="fa-solid fa-graduation-cap" style="color: #d97706;"></i>
                            Upcoming Exams (Next 7 Days)
                        </div>
                        <a href="<?php echo site_url('institution/exam_schedule'); ?>" style="font-size: 12px; font-weight: 700; color: #d97706; text-decoration: none;">All Exams &rarr;</a>
                    </div>

                    <?php if ($pending_marks_exams_count > 0): ?>
                        <div style="background: #fffbeb; border: 1px solid #fde68a; color: #92400e; padding: 10px 14px; border-radius: 10px; margin-bottom: 12px; font-size: 12px; font-weight: 700; display: flex; align-items: center; justify-content: space-between;">
                            <span><i class="fa-solid fa-triangle-exclamation" style="color: #d97706;"></i> <strong><?php echo $pending_marks_exams_count; ?></strong> completed exams are awaiting marks entry.</span>
                            <a href="<?php echo site_url('institution/exam_marks'); ?>" style="color: #b45309; text-decoration: underline;">Enter Marks</a>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($upcoming_exams)): ?>
                        <div>
                            <?php foreach ($upcoming_exams as $ue): ?>
                                <div class="alert-row-item">
                                    <div>
                                        <div style="font-size: 13px; font-weight: 800; color: #0f172a;">
                                            <?php echo htmlspecialchars($ue->exam_title ?? 'Term Exam'); ?> - <?php echo htmlspecialchars($ue->subject_name ?? 'Subject'); ?>
                                        </div>
                                        <small style="color: #64748b; font-weight: 600;">
                                            Class: <?php echo htmlspecialchars($ue->class_name ?? 'Class'); ?> • Time: <?php echo htmlspecialchars($ue->start_time ?? ''); ?>
                                        </small>
                                    </div>
                                    <span style="font-size: 11px; font-weight: 800; background: #fef3c7; color: #b45309; padding: 4px 8px; border-radius: 6px;">
                                        <?php echo date('d M, Y', strtotime($ue->exam_date)); ?>
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div style="text-align: center; padding: 30px; color: #94a3b8;">
                            <i class="fa-regular fa-calendar-check" style="font-size: 32px; margin-bottom: 8px; opacity: 0.5;"></i>
                            <p style="font-size: 13px;">No examinations scheduled in the next 7 days.</p>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Overdue Books & Low Stock Inventory -->
                <div class="panel-card">
                    <div class="panel-header">
                        <div class="panel-title">
                            <i class="fa-solid fa-triangle-exclamation" style="color: #dc2626;"></i>
                            Library Overdue & Low Stock Inventory
                        </div>
                        <span class="panel-badge" style="background: #fee2e2; color: #b91c1c;">Alerts</span>
                    </div>

                    <!-- Overdue Books Section -->
                    <div style="margin-bottom: 14px;">
                        <span style="font-size: 11.5px; font-weight: 800; color: #991b1b; text-transform: uppercase; display: flex; align-items: center; gap: 6px; margin-bottom: 8px;">
                            <i class="fa-solid fa-book"></i> Overdue Library Books (Return Date Passed)
                        </span>
                        <?php if (!empty($library_overdue_books)): ?>
                            <?php foreach ($library_overdue_books as $ob): ?>
                                <div class="alert-row-item" style="border-left: 3px solid #dc2626;">
                                    <div>
                                        <div style="font-size: 12.5px; font-weight: 800; color: #0f172a;">
                                            <?php echo htmlspecialchars($ob->book_title ?? 'Book'); ?>
                                        </div>
                                        <small style="color: #64748b;">Borrower: <?php echo htmlspecialchars($ob->student_fname . ' ' . $ob->student_lname); ?> (Due: <?php echo date('d M, Y', strtotime($ob->due_date)); ?>)</small>
                                    </div>
                                    <a href="<?php echo site_url('institution/library_issue_return'); ?>" style="font-size: 11px; font-weight: 700; color: #dc2626; text-decoration: none;">Collect &rarr;</a>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div style="font-size: 12px; color: #10b981; padding: 6px 0; font-weight: 600;">
                                <i class="fa-solid fa-circle-check"></i> No overdue books currently.
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Low Stock Inventory Section -->
                    <div>
                        <span style="font-size: 11.5px; font-weight: 800; color: #d97706; text-transform: uppercase; display: flex; align-items: center; gap: 6px; margin-bottom: 8px;">
                            <i class="fa-solid fa-boxes-packing"></i> Low Stock Products (&le; 5 units)
                        </span>
                        <?php if (!empty($low_stock_inventory)): ?>
                            <?php foreach ($low_stock_inventory as $lsi): ?>
                                <div class="alert-row-item" style="border-left: 3px solid #f59e0b;">
                                    <div>
                                        <div style="font-size: 12.5px; font-weight: 800; color: #0f172a;">
                                            <?php echo htmlspecialchars((string)($lsi->name ?? '')); ?> (Code: <?php echo htmlspecialchars($lsi->code ?? '-'); ?>)
                                        </div>
                                        <small style="color: #d97706; font-weight: 700;">Remaining: <?php echo intval($lsi->available_stock); ?> in stock</small>
                                    </div>
                                    <a href="<?php echo site_url('institution/inventory_product'); ?>" style="font-size: 11px; font-weight: 700; color: #d97706; text-decoration: none;">Restock &rarr;</a>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div style="font-size: 12px; color: #10b981; padding: 6px 0; font-weight: 600;">
                                <i class="fa-solid fa-circle-check"></i> All inventory stock levels are healthy.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- ======================================================== -->
            <!-- SECTION 4: PENDING OFFLINE FEE PAYMENT APPROVALS          -->
            <!-- ======================================================== -->
            <?php if (!empty($pending_offline_payments) || $pending_offline_count > 0): ?>
            <div class="erp-section-title">
                <h3><i class="fa-solid fa-receipt"></i> Pending Offline Fee Approvals</h3>
                <span class="badge-pill" style="background: #fee2e2; color: #dc2626;"><?php echo $pending_offline_count; ?> Pending Approval</span>
            </div>

            <div class="panel-card" style="margin-bottom: 24px;">
                <div class="panel-header">
                    <div class="panel-title">
                        <i class="fa-solid fa-money-check-dollar" style="color: #ea580c;"></i>
                        Unapproved Bank / bKash / Nagad Submissions
                    </div>
                    <a href="<?php echo site_url('institution/accounting_offline_payments'); ?>" style="font-size: 12px; font-weight: 700; color: #ea580c; text-decoration: none;">Review All Submissions &rarr;</a>
                </div>

                <div style="overflow-x: auto;">
                    <table class="dash-table">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Payment Method</th>
                                <th>Transaction Ref</th>
                                <th>Amount</th>
                                <th>Payment Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pending_offline_payments as $pop): ?>
                                <tr>
                                    <td>
                                        <div style="font-weight: 800; color: #0f172a;">
                                            <?php echo htmlspecialchars($pop->first_name . ' ' . $pop->last_name); ?>
                                        </div>
                                        <small style="color: #64748b;">Adm: <?php echo htmlspecialchars($pop->admission_no ?? '-'); ?></small>
                                    </td>
                                    <td><span style="font-weight: 700; color: #4338ca;"><?php echo htmlspecialchars($pop->payment_type_name ?? 'Bank / MFS'); ?></span></td>
                                    <td><code><?php echo htmlspecialchars($pop->transaction_reference ?? '-'); ?></code></td>
                                    <td style="font-weight: 800; color: #166534;">
                                        <?php echo htmlspecialchars($institution->currency_symbol ?? '৳'); ?> <?php echo number_format(floatval($pop->amount ?? 0), 2); ?>
                                    </td>
                                    <td><small style="color: #64748b;"><?php echo date('d M, Y', strtotime($pop->payment_date)); ?></small></td>
                                    <td>
                                        <a href="<?php echo site_url('institution/accounting_offline_payments'); ?>" style="display: inline-block; background: #059669; color: #ffffff; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 700; text-decoration: none;">
                                            Verify & Approve
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>

            <!-- Row 1: Interactive Charts & Quick Operations -->
            <div class="dash-row-grid">
                <!-- Monthly Cash Flow Chart -->
                <?php if ($has_perm('dashboard_monthly_income_expense')): ?>
                <div class="panel-card">
                    <div class="panel-header">
                        <div class="panel-title">
                            <i class="fa-solid fa-chart-column" style="color: #4f46e5;"></i>
                            Cash Flow Trend (Last 6 Months)
                        </div>
                        <span class="panel-badge"><i class="fa-solid fa-arrow-trend-up"></i> Income vs Expense</span>
                    </div>

                    <div style="position: relative; height: 280px; width: 100%;">
                        <canvas id="cashFlowChart"></canvas>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Fast Actions & Operation Tiles -->
                <div class="panel-card">
                    <div class="panel-header">
                        <div class="panel-title">
                            <i class="fa-solid fa-bolt" style="color: #f59e0b;"></i>
                            Quick Shortcuts
                        </div>
                        <span class="panel-badge">Daily Tasks</span>
                    </div>

                    <div class="actions-tile-grid">
                        <?php if ($has_perm('student_list')): ?>
                        <a href="<?php echo site_url('institution/admissions'); ?>" class="action-tile-btn">
                            <div class="tile-icon" style="background: #eef2ff; color: #4f46e5;">
                                <i class="fa-solid fa-user-plus"></i>
                            </div>
                            <span class="tile-title">Admit Student</span>
                            <span class="tile-sub">Register profile</span>
                        </a>
                        <?php endif; ?>

                        <?php if ($has_perm('att_student') || $has_perm('att_employee')): ?>
                        <a href="<?php echo site_url('institution/attendance_student'); ?>" class="action-tile-btn">
                            <div class="tile-icon" style="background: #ecfdf5; color: #059669;">
                                <i class="fa-solid fa-clipboard-check"></i>
                            </div>
                            <span class="tile-title">Attendance</span>
                            <span class="tile-sub">Mark daily status</span>
                        </a>
                        <?php endif; ?>

                        <?php if ($has_perm('fees_collect') || $has_perm('fees_type')): ?>
                        <a href="<?php echo site_url('institution/accounting_fees_invoice'); ?>" class="action-tile-btn">
                            <div class="tile-icon" style="background: #fef3c7; color: #d97706;">
                                <i class="fa-solid fa-file-invoice"></i>
                            </div>
                            <span class="tile-title">Collect Fees</span>
                            <span class="tile-sub">Generate voucher</span>
                        </a>
                        <?php endif; ?>

                        <?php if ($has_perm('acc_deposit')): ?>
                        <a href="<?php echo site_url('institution/office_deposit'); ?>" class="action-tile-btn">
                            <div class="tile-icon" style="background: #dbeafe; color: #2563eb;">
                                <i class="fa-solid fa-piggy-bank"></i>
                            </div>
                            <span class="tile-title">Add Deposit</span>
                            <span class="tile-sub">Record cash in</span>
                        </a>
                        <?php endif; ?>

                        <?php if ($has_perm('acc_expense')): ?>
                        <a href="<?php echo site_url('institution/office_expense'); ?>" class="action-tile-btn">
                            <div class="tile-icon" style="background: #fee2e2; color: #dc2626;">
                                <i class="fa-solid fa-receipt"></i>
                            </div>
                            <span class="tile-title">Record Expense</span>
                            <span class="tile-sub">Office voucher</span>
                        </a>
                        <?php endif; ?>

                        <?php if ($has_perm('comm_sendsmsmail')): ?>
                        <a href="<?php echo site_url('institution/comm_send'); ?>" class="action-tile-btn">
                            <div class="tile-icon" style="background: #fdf2f8; color: #db2777;">
                                <i class="fa-solid fa-bullhorn"></i>
                            </div>
                            <span class="tile-title">Send SMS</span>
                            <span class="tile-sub">Parent broadcast</span>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Row 2: Secondary Analysis & Recent Feeds -->
            <div class="dash-row-grid">
                <!-- Recent Admissions Table -->
                <?php if ($has_perm('student_list') || $has_perm('student_online_admission')): ?>
                <div class="panel-card">
                    <div class="panel-header">
                        <div class="panel-title">
                            <i class="fa-solid fa-user-clock" style="color: #3b82f6;"></i>
                            Recent Student Admissions
                        </div>
                        <a href="<?php echo site_url('institution/student_list'); ?>" style="font-size: 12px; font-weight: 700; color: #4f46e5; text-decoration: none;">View All &rarr;</a>
                    </div>

                    <?php if (!empty($recent_admissions)): ?>
                        <div style="overflow-x: auto;">
                            <table class="dash-table">
                                <thead>
                                    <tr>
                                        <th>Student</th>
                                        <th>Admission No</th>
                                        <th>Class</th>
                                        <th>Roll</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_admissions as $adm): ?>
                                        <tr>
                                            <td>
                                                <div style="font-weight: 700; color: #0f172a;">
                                                    <?php echo htmlspecialchars($adm->first_name . ' ' . $adm->last_name); ?>
                                                </div>
                                            </td>
                                            <td><code><?php echo htmlspecialchars($adm->admission_no ?? '-'); ?></code></td>
                                            <td><span style="font-weight: 600; color: #475569;"><?php echo htmlspecialchars($adm->class_name ?? 'Class ' . $adm->class_id); ?></span></td>
                                            <td><?php echo htmlspecialchars($adm->roll_no ?? '-'); ?></td>
                                            <td><small style="color: #64748b;"><?php echo date('d M, Y', strtotime($adm->admission_date ?? $adm->created_at)); ?></small></td>
                                            <td>
                                                <span class="badge-status <?php echo ($adm->status === 'enrolled') ? 'badge-enrolled' : 'badge-pending'; ?>">
                                                    <?php echo ucfirst($adm->status ?? 'pending'); ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div style="text-align: center; padding: 30px; color: #94a3b8;">
                            <i class="fa-solid fa-user-graduate" style="font-size: 36px; margin-bottom: 10px; opacity: 0.5;"></i>
                            <p>No recent student registrations found.</p>
                            <a href="<?php echo site_url('institution/admissions'); ?>" style="font-size: 13px; font-weight: 700; color: #4f46e5;">+ Register First Student</a>
                        </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

                <!-- Gender Ratio & Department Doughnut Charts -->
                <?php if ($has_perm('dashboard_student_quantity') || $has_perm('dashboard_student_count')): ?>
                <div class="panel-card">
                    <div class="panel-header">
                        <div class="panel-title">
                            <i class="fa-solid fa-chart-pie" style="color: #ec4899;"></i>
                            Demographics
                        </div>
                        <span class="panel-badge">Students</span>
                    </div>

                    <div style="position: relative; height: 210px; width: 100%;">
                        <canvas id="genderPieChart"></canvas>
                    </div>

                    <div style="display: flex; justify-content: space-around; margin-top: 14px; padding-top: 12px; border-top: 1px solid #f1f5f9; text-align: center;">
                        <div>
                            <span style="font-size: 11px; color: #64748b; font-weight: 700;">Male</span>
                            <div style="font-size: 16px; font-weight: 800; color: #3b82f6;"><?php echo $male_students; ?></div>
                        </div>
                        <div>
                            <span style="font-size: 11px; color: #64748b; font-weight: 700;">Female</span>
                            <div style="font-size: 16px; font-weight: 800; color: #ec4899;"><?php echo $female_students; ?></div>
                        </div>
                        <div>
                            <span style="font-size: 11px; color: #64748b; font-weight: 700;">Total</span>
                            <div style="font-size: 16px; font-weight: 800; color: #0f172a;"><?php echo $total_students; ?></div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <!-- Row 3: Recent Transactions & Upcoming Events -->
            <div class="dash-row-grid">
                <!-- Recent Office Transactions -->
                <?php if ($has_perm('acc_transactions') || $has_perm('acc_deposit') || $has_perm('acc_expense')): ?>
                <div class="panel-card">
                    <div class="panel-header">
                        <div class="panel-title">
                            <i class="fa-solid fa-money-bill-transfer" style="color: #10b981;"></i>
                            Recent Office Transactions
                        </div>
                        <a href="<?php echo site_url('institution/office_transactions'); ?>" style="font-size: 12px; font-weight: 700; color: #059669; text-decoration: none;">View Ledger &rarr;</a>
                    </div>

                    <?php if (!empty($recent_transactions)): ?>
                        <div style="overflow-x: auto;">
                            <table class="dash-table">
                                <thead>
                                    <tr>
                                        <th>Voucher</th>
                                        <th>Type</th>
                                        <th>Amount</th>
                                        <th>Date</th>
                                        <th>Method</th>
                                        <th>Description</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_transactions as $tx): ?>
                                        <tr>
                                            <td><code><?php echo htmlspecialchars($tx->voucher_no ?? '-'); ?></code></td>
                                            <td>
                                                <span class="badge-status <?php echo ($tx->transaction_type === 'deposit') ? 'badge-deposit' : 'badge-expense'; ?>">
                                                    <?php echo ucfirst((string)($tx->transaction_type ?? '')); ?>
                                                </span>
                                            </td>
                                            <td style="font-weight: 800; color: <?php echo ($tx->transaction_type === 'deposit') ? '#166534' : '#991b1b'; ?>;">
                                                <?php echo ($tx->transaction_type === 'deposit') ? '+' : '-'; ?> <?php echo htmlspecialchars($institution->currency_symbol ?? '৳'); ?> <?php echo number_format(floatval($tx->amount ?? 0), 2); ?>
                                            </td>
                                            <td><small style="color: #64748b;"><?php echo date('d M, Y', strtotime($tx->date)); ?></small></td>
                                            <td><span style="font-size: 12px; color: #475569;"><?php echo htmlspecialchars($tx->pay_via ?? 'Cash'); ?></span></td>
                                            <td>
                                                <span style="font-size: 12px; color: #64748b; display: inline-block; max-width: 220px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                                    <?php echo htmlspecialchars($tx->description ?? '-'); ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div style="text-align: center; padding: 30px; color: #94a3b8;">
                            <i class="fa-solid fa-receipt" style="font-size: 36px; margin-bottom: 10px; opacity: 0.5;"></i>
                            <p>No recent cash entries found.</p>
                        </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

                <!-- Upcoming Events Schedule -->
                <?php if ($has_perm('events_list')): ?>
                <div class="panel-card">
                    <div class="panel-header">
                        <div class="panel-title">
                            <i class="fa-solid fa-calendar-days" style="color: #6366f1;"></i>
                            Campus Events & Notices
                        </div>
                        <a href="<?php echo site_url('institution/events_list'); ?>" style="font-size: 12px; font-weight: 700; color: #6366f1; text-decoration: none;">View All &rarr;</a>
                    </div>

                    <?php if (!empty($upcoming_events)): ?>
                        <div>
                            <?php foreach ($upcoming_events as $ev): ?>
                                <div class="event-item">
                                    <div class="event-date-box">
                                        <div class="day"><?php echo date('d', strtotime($ev->start_date)); ?></div>
                                        <div class="mon"><?php echo date('M', strtotime($ev->start_date)); ?></div>
                                    </div>
                                    <div class="event-details">
                                        <div class="event-title"><?php echo htmlspecialchars((string)($ev->title ?? '')); ?></div>
                                        <div class="event-venue">
                                            <i class="fa-solid fa-location-dot" style="color: #ef4444;"></i>
                                            <span><?php echo htmlspecialchars($ev->venue ?? 'Campus Ground'); ?></span>
                                            <span style="color: #cbd5e1;">•</span>
                                            <span style="text-transform: capitalize; color: #4f46e5; font-weight: 700;"><?php echo htmlspecialchars((string)($ev->status ?? '')); ?></span>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div style="text-align: center; padding: 30px; color: #94a3b8;">
                            <i class="fa-regular fa-calendar-xmark" style="font-size: 36px; margin-bottom: 10px; opacity: 0.5;"></i>
                            <p>No upcoming events scheduled.</p>
                        </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>

            <!-- Institution Profile & Quick Summary -->
            <div class="panel-card">
                <div class="panel-header">
                    <div class="panel-title">
                        <i class="fa-solid fa-school" style="color: #4f46e5;"></i>
                        Campus Info & Settings Summary
                    </div>
                    <a href="<?php echo site_url('institution/institute_settings'); ?>" style="font-size: 12px; font-weight: 700; color: #4f46e5; text-decoration: none;">
                        <i class="fa-solid fa-gear"></i> Manage Settings &rarr;
                    </a>
                </div>

                <div class="info-pill-grid">
                    <div class="info-pill">
                        <small>Official Email</small>
                        <span><i class="fa-regular fa-envelope" style="color: #4f46e5; margin-right: 4px;"></i> <?php echo htmlspecialchars($institution->email ?? 'Not configured'); ?></span>
                    </div>

                    <div class="info-pill">
                        <small>Helpline Contact</small>
                        <span><i class="fa-solid fa-phone" style="color: #059669; margin-right: 4px;"></i> <?php echo htmlspecialchars($institution->phone ?? 'Not configured'); ?></span>
                    </div>

                    <div class="info-pill">
                        <small>Currency & Format</small>
                        <span><i class="fa-solid fa-coins" style="color: #d97706; margin-right: 4px;"></i> <?php echo htmlspecialchars($institution->currency_code ?? 'BDT'); ?> (<?php echo htmlspecialchars($institution->currency_symbol ?? '৳'); ?>)</span>
                    </div>

                    <div class="info-pill">
                        <small>Campus Location</small>
                        <span>
                            <i class="fa-solid fa-location-dot" style="color: #ef4444; margin-right: 4px;"></i> 
                            <?php 
                                $loc = array_filter(array($institution->city ?? '', $institution->state ?? ''));
                                echo !empty($loc) ? htmlspecialchars(implode(', ', $loc)) : 'Not set';
                            ?>
                        </span>
                    </div>
                </div>
            </div>

        </main>

        <footer class="inst-footer">
            &copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($institution->school_name ?? 'Edu Nur'); ?>. Powered by Nur-Lab Solution.
        </footer>
    </div>

    <!-- Chart Configuration Scripts -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // 1. Monthly Cash Flow Bar / Line Chart
            var ctxCash = document.getElementById('cashFlowChart');
            if (ctxCash) {
                new Chart(ctxCash.getContext('2d'), {
                    type: 'bar',
                    data: {
                        labels: <?php echo json_encode($months, JSON_HEX_TAG | JSON_HEX_AMP); ?>,
                        datasets: [
                            {
                                label: 'Deposits / Inflow',
                                data: <?php echo json_encode($monthly_income, JSON_HEX_TAG | JSON_HEX_AMP); ?>,
                                backgroundColor: 'rgba(79, 70, 229, 0.85)',
                                borderColor: '#4f46e5',
                                borderRadius: 6,
                                borderWidth: 1
                            },
                            {
                                label: 'Expenses / Outflow',
                                data: <?php echo json_encode($monthly_expense, JSON_HEX_TAG | JSON_HEX_AMP); ?>,
                                backgroundColor: 'rgba(239, 68, 68, 0.85)',
                                borderColor: '#ef4444',
                                borderRadius: 6,
                                borderWidth: 1
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'top',
                                labels: {
                                    boxWidth: 12,
                                    font: { family: "'Plus Jakarta Sans', sans-serif", size: 12, weight: '600' }
                                }
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return context.dataset.label + ': ' + '<?php echo htmlspecialchars($institution->currency_symbol ?? '৳'); ?> ' + Number(context.raw).toLocaleString();
                                    }
                                }
                            }
                        },
                        scales: {
                            x: {
                                grid: { display: false },
                                ticks: { font: { family: "'Plus Jakarta Sans', sans-serif", size: 11 } }
                            },
                            y: {
                                beginAtZero: true,
                                grid: { color: '#f1f5f9' },
                                ticks: {
                                    font: { family: "'Plus Jakarta Sans', sans-serif", size: 11 },
                                    callback: function(val) {
                                        return '<?php echo htmlspecialchars($institution->currency_symbol ?? '৳'); ?> ' + val;
                                    }
                                }
                            }
                        }
                    }
                });
            }

            // 2. Gender Ratio Doughnut Chart
            var ctxGender = document.getElementById('genderPieChart');
            if (ctxGender) {
                var male = <?php echo intval($male_students); ?>;
                var female = <?php echo intval($female_students); ?>;
                var other = <?php echo intval($other_students); ?>;
                var hasData = (male + female + other) > 0;

                new Chart(ctxGender.getContext('2d'), {
                    type: 'doughnut',
                    data: {
                        labels: hasData ? ['Male Students', 'Female Students', 'Other'] : ['No Data'],
                        datasets: [{
                            data: hasData ? [male, female, other] : [1],
                            backgroundColor: hasData ? ['#3b82f6', '#ec4899', '#a855f7'] : ['#e2e8f0'],
                            borderWidth: 2,
                            borderColor: '#ffffff',
                            hoverOffset: 4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '72%',
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    boxWidth: 10,
                                    font: { family: "'Plus Jakarta Sans', sans-serif", size: 11, weight: '600' }
                                }
                            }
                        }
                    }
                });
            }

            // 3. Live Dashboard Clock
            function updateHeroLiveClock() {
                var el = document.getElementById('heroLiveClockText');
                if (!el) return;
                var now = new Date();
                var hours = now.getHours();
                var minutes = now.getMinutes();
                var seconds = now.getSeconds();
                var ampm = hours >= 12 ? 'PM' : 'AM';
                hours = hours % 12;
                hours = hours ? hours : 12;
                var strH = (hours < 10 ? '0' : '') + hours;
                var strM = (minutes < 10 ? '0' : '') + minutes;
                var strS = (seconds < 10 ? '0' : '') + seconds;
                el.textContent = strH + ':' + strM + ':' + strS + ' ' + ampm;
            }
            setInterval(updateHeroLiveClock, 1000);
            updateHeroLiveClock();
        });
    </script>
</body>
</html>
