<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Automation Rules & Triggers', 'institution' => $institution)); ?>
    <style>
        :root {
            --brand-primary: #f59e0b;
            --brand-primary-hover: #d97706;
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

        .automation-container {
            padding: 24px 28px 60px;
            width: 100%;
            max-width: 100%;
            box-sizing: border-box;
            margin: 0;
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
            font-size: 24px;
            font-weight: 800;
            color: var(--brand-dark);
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 0;
        }

        .page-subtitle {
            font-size: 13.5px;
            color: var(--text-muted);
            margin: 4px 0 0 0;
        }

        /* Balance & Stats Banner */
        .automation-stats-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 16px;
            margin-bottom: 26px;
        }

        .stat-banner-card {
            background: #ffffff;
            border: 1px solid var(--border-soft);
            border-radius: 14px;
            padding: 18px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: var(--shadow-card);
        }

        .stat-banner-info span {
            font-size: 12px;
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
        }

        .stat-banner-info h3 {
            margin: 4px 0 0;
            font-size: 22px;
            font-weight: 800;
            color: var(--brand-dark);
        }

        .stat-banner-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        /* Automation Cards List */
        .rules-wrapper {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .rule-card {
            background: #ffffff;
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-lg);
            padding: 24px;
            box-shadow: var(--shadow-card);
            transition: all 0.2s ease;
            position: relative;
        }

        .rule-card:hover {
            box-shadow: var(--shadow-hover);
            border-color: #cbd5e1;
        }

        .rule-card-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            padding-bottom: 18px;
            border-bottom: 1px solid #f1f5f9;
            margin-bottom: 20px;
        }

        .rule-info-side {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .rule-icon-box {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }

        .rule-title-box h3 {
            margin: 0;
            font-size: 17px;
            font-weight: 800;
            color: var(--brand-dark);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .rule-title-box p {
            margin: 4px 0 0;
            font-size: 13px;
            color: var(--text-muted);
        }

        /* Action Badges & Toggles Container */
        .rule-channels-actions {
            display: flex;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        /* Modern Toggle Switch */
        .channel-toggle-unit {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #f8fafc;
            padding: 8px 14px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
        }

        .channel-label {
            font-size: 12.5px;
            font-weight: 700;
            color: #475569;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .switch-toggle {
            position: relative;
            display: inline-block;
            width: 44px;
            height: 24px;
            margin: 0;
        }

        .switch-toggle input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider-round {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #cbd5e1;
            transition: .3s;
            border-radius: 34px;
        }

        .slider-round:before {
            position: absolute;
            content: "";
            height: 18px;
            width: 18px;
            left: 3px;
            bottom: 3px;
            background-color: white;
            transition: .3s;
            border-radius: 50%;
            box-shadow: 0 2px 4px rgba(0,0,0,0.15);
        }

        input:checked + .slider-round {
            background-color: #10b981;
        }

        input:checked + .slider-round:before {
            transform: translateX(20px);
        }

        /* Templates Preview & Edit Section */
        .templates-split-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(420px, 1fr));
            gap: 20px;
        }

        .template-box-panel {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 16px 18px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .template-panel-title {
            font-size: 13px;
            font-weight: 700;
            color: #334155;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .template-body-preview {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 12px 14px;
            font-size: 13px;
            color: #1e293b;
            line-height: 1.5;
            white-space: pre-wrap;
            word-break: break-word;
            min-height: 70px;
            font-family: inherit;
        }

        .template-variables-tag {
            margin-top: 10px;
            font-size: 11px;
            color: #64748b;
        }

        .btn-edit-rule {
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
            background: #ffffff;
            border: 1.5px solid #cbd5e1;
            color: #334155;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s ease;
        }
        .btn-edit-rule:hover {
            border-color: #f59e0b;
            color: #d97706;
            background: #fffbeb;
        }

        /* Modal Backdrop */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(15, 23, 42, 0.6);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            backdrop-filter: blur(4px);
            padding: 20px;
        }

        .modal-box {
            background: #ffffff;
            border-radius: 16px;
            width: 100%;
            max-width: 780px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            padding: 28px;
        }

        .modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
            border-bottom: 1px solid #f1f5f9;
            padding-bottom: 14px;
        }

        .modal-title {
            font-size: 18px;
            font-weight: 800;
            color: #0f172a;
            margin: 0;
        }

        .close-modal-btn {
            background: transparent;
            border: none;
            font-size: 20px;
            cursor: pointer;
            color: #94a3b8;
        }
        .close-modal-btn:hover { color: #0f172a; }

        .form-group-modal {
            margin-bottom: 18px;
        }

        .form-label-modal {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 6px;
        }

        .form-control-modal {
            width: 100%;
            border: 1.5px solid #cbd5e1;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 13.5px;
            color: #0f172a;
            outline: none;
            box-sizing: border-box;
            font-family: inherit;
        }
        .form-control-modal:focus {
            border-color: #f59e0b;
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
        }

        .tag-pill {
            display: inline-block;
            background: #eef2ff;
            color: #4f46e5;
            font-family: monospace;
            padding: 2px 7px;
            border-radius: 5px;
            font-size: 11px;
            margin-right: 4px;
            margin-bottom: 4px;
        }
    </style>
</head>
<body class="dashboard-body">
    <div class="admin-wrapper">
        <?php $this->load->view('institution/includes/sidebar'); ?>
        <div class="main-content">
            <?php $this->load->view('institution/includes/header'); ?>

            <div class="automation-container">
                
                <!-- Alerts -->
                <?php if (!empty($success)): ?>
                    <div style="background: #ecfdf5; border-left: 4px solid #10b981; color: #065f46; padding: 14px 18px; border-radius: 8px; font-weight: 600; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                        <i class="fa-solid fa-circle-check" style="font-size: 18px; color: #10b981;"></i>
                        <span><?php echo $success; ?></span>
                    </div>
                <?php endif; ?>

                <?php if (!empty($error)): ?>
                    <div style="background: #fef2f2; border-left: 4px solid #ef4444; color: #991b1b; padding: 14px 18px; border-radius: 8px; font-weight: 600; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                        <i class="fa-solid fa-triangle-exclamation" style="font-size: 18px; color: #ef4444;"></i>
                        <span><?php echo $error; ?></span>
                    </div>
                <?php endif; ?>

                <!-- Page Header -->
                <div class="page-header-wrap">
                    <div>
                        <h1 class="page-title">
                            <i class="fa-solid fa-robot" style="color: var(--brand-primary);"></i>
                            Automation Rules &amp; Auto Credentials Dispatch
                        </h1>
                        <p class="page-subtitle">Configure auto credentials generation, SMS &amp; Email triggers, templates, and instant toggles</p>
                    </div>
                </div>

                <!-- Stats / Quick Info Banner (shows real live ON/OFF counts) -->
                <?php
                    $live_sms_on = isset($sms_on_count) ? intval($sms_on_count) : 0;
                    $live_email_on = isset($email_on_count) ? intval($email_on_count) : 0;
                    $all_off = ($live_sms_on === 0 && $live_email_on === 0);
                    $bn_bg = ($sms_balance <= 0) ? '#fef2f2' : ($all_off ? '#f0fdf4' : '#fffbeb');
                    $bn_bd = ($sms_balance <= 0) ? '#fecaca' : ($all_off ? '#bbf7d0' : '#fde68a');
                    $bn_fg = ($sms_balance <= 0) ? '#991b1b' : ($all_off ? '#166534' : '#92400e');
                ?>
                <div style="background:<?php echo $bn_bg; ?>; border:1px solid <?php echo $bn_bd; ?>; border-radius:12px; padding:12px 18px; margin-bottom:16px; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px; font-size:13px;">
                    <div style="color:<?php echo $bn_fg; ?>; font-weight:700;">
                        <i class="fa-solid fa-shield-halved"></i>
                        <?php if ($sms_balance <= 0): ?>
                            SMS Balance is 0 / Gateway not ready — automated SMS is paused until configured/recharged. (Live: <?php echo $live_sms_on; ?> SMS ON, <?php echo $live_email_on; ?> Email ON)
                        <?php elseif ($all_off): ?>
                            All automation rules are currently OFF (0 SMS ON, 0 Email ON). Enable only the rules you need.
                        <?php else: ?>
                            Currently <strong><?php echo $live_sms_on; ?> SMS</strong> and <strong><?php echo $live_email_on; ?> Email</strong> rule(s) are ON. Failed SMS go to Retry Queue (no duplicates); credential SMS require confirmation.
                        <?php endif; ?>
                    </div>
                    <div style="display:flex; gap:8px; flex-wrap:wrap;">
                        <a href="<?php echo site_url('institution/comm_reports#retryQueueCard'); ?>" style="background:#2563eb; color:#fff; padding:6px 12px; border-radius:8px; font-size:12px; font-weight:700; text-decoration:none;"><i class="fa-solid fa-rotate-right"></i> Retry Queue / Logs</a>
                        <?php if (!$all_off): ?>
                        <form method="POST" action="<?php echo site_url('institution/automation'); ?>" style="margin:0;" onsubmit="return confirm('Turn OFF all <?php echo ($live_sms_on + $live_email_on); ?> active rule toggle(s)? You can turn on only the ones you need.');">
                            <input type="hidden" name="action" value="disable_all_rules">
                            <button type="submit" style="background:#dc2626; color:#fff; border:none; padding:6px 12px; border-radius:8px; font-size:12px; font-weight:700; cursor:pointer;"><i class="fa-solid fa-power-off"></i> Turn OFF All Rules</button>
                        </form>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="automation-stats-row">
                    <div class="stat-banner-card">
                        <div class="stat-banner-info">
                            <span>Total Automation Rules</span>
                            <h3><?php echo count($rules); ?> Triggers</h3>
                        </div>
                        <div class="stat-banner-icon" style="background: #fdf4ff; color: #a855f7;">
                            <i class="fa-solid fa-wand-magic-sparkles"></i>
                        </div>
                    </div>

                    <div class="stat-banner-card">
                        <div class="stat-banner-info">
                            <span>SMS Gateway Credit Balance</span>
                            <h3><?php echo number_format($sms_balance); ?> SMS</h3>
                        </div>
                        <div class="stat-banner-icon" style="background: #fffbeb; color: #d97706;">
                            <i class="fa-solid fa-comment-sms"></i>
                        </div>
                    </div>

                    <?php 
                    $active_sms_count = 0;
                    $active_email_count = 0;
                    foreach ($rules as $rl) {
                        if ($rl->sms_enabled == 1) $active_sms_count++;
                        if ($rl->email_enabled == 1) $active_email_count++;
                    }
                    ?>
                    <div class="stat-banner-card">
                        <div class="stat-banner-info">
                            <span>Active Auto SMS Rules</span>
                            <h3 style="color: #10b981;"><?php echo $active_sms_count; ?> Active</h3>
                        </div>
                        <div class="stat-banner-icon" style="background: #ecfdf5; color: #10b981;">
                            <i class="fa-solid fa-circle-check"></i>
                        </div>
                    </div>

                    <div class="stat-banner-card">
                        <div class="stat-banner-info">
                            <span>Active Auto Email Rules</span>
                            <h3 style="color: #3b82f6;"><?php echo $active_email_count; ?> Active</h3>
                        </div>
                        <div class="stat-banner-icon" style="background: #eff6ff; color: #3b82f6;">
                            <i class="fa-solid fa-envelope-circle-check"></i>
                        </div>
                    </div>
                </div>

                <!-- Automation Trigger Cards List -->
                <div class="rules-wrapper">
                    <?php foreach ($rules as $r): ?>
                        <?php 
                        $icon_bg = '#eff6ff'; $icon_color = '#2563eb'; $icon_class = 'fa-solid fa-user-graduate'; $category = 'Admission & Credentials';
                        if ($r->event_key === 'parent_welcome') {
                            $icon_bg = '#f5f3ff'; $icon_color = '#7c3aed'; $icon_class = 'fa-solid fa-people-roof'; $category = 'Admission & Credentials';
                        } elseif ($r->event_key === 'employee_welcome') {
                            $icon_bg = '#ecfdf5'; $icon_color = '#059669'; $icon_class = 'fa-solid fa-chalkboard-user'; $category = 'Staff & HR';
                        } elseif ($r->event_key === 'student_absent') {
                            $icon_bg = '#fef2f2'; $icon_color = '#dc2626'; $icon_class = 'fa-solid fa-user-xmark'; $category = 'Attendance & Discipline';
                        } elseif ($r->event_key === 'student_late') {
                            $icon_bg = '#fff7ed'; $icon_color = '#ea580c'; $icon_class = 'fa-solid fa-clock-rotate-left'; $category = 'Attendance & Discipline';
                        } elseif ($r->event_key === 'fee_payment_receipt') {
                            $icon_bg = '#f0fdf4'; $icon_color = '#16a34a'; $icon_class = 'fa-solid fa-receipt'; $category = 'Accounts & Finance';
                        } elseif ($r->event_key === 'fee_due_reminder') {
                            $icon_bg = '#fefce8'; $icon_color = '#ca8a04'; $icon_class = 'fa-solid fa-file-invoice-dollar'; $category = 'Accounts & Finance';
                        } elseif ($r->event_key === 'exam_result_publish') {
                            $icon_bg = '#eef2ff'; $icon_color = '#4f46e5'; $icon_class = 'fa-solid fa-square-poll-vertical'; $category = 'Examinations & Results';
                        } elseif ($r->event_key === 'birthday_greeting') {
                            $icon_bg = '#fdf2f8'; $icon_color = '#db2777'; $icon_class = 'fa-solid fa-cake-candles'; $category = 'Relationship & Care';
                        } elseif ($r->event_key === 'homework_assigned') {
                            $icon_bg = '#eff6ff'; $icon_color = '#3b82f6'; $icon_class = 'fa-solid fa-book-open-reader'; $category = 'Academics & Learning';
                        } elseif ($r->event_key === 'notice_published') {
                            $icon_bg = '#f8fafc'; $icon_color = '#334155'; $icon_class = 'fa-solid fa-bullhorn'; $category = 'Broadcast & Notice';
                        } elseif ($r->event_key === 'leave_approved') {
                            $icon_bg = '#ecfdf5'; $icon_color = '#10b981'; $icon_class = 'fa-solid fa-calendar-check'; $category = 'Leave & Absence';
                        } elseif ($r->event_key === 'library_book_due') {
                            $icon_bg = '#fff7ed'; $icon_color = '#f97316'; $icon_class = 'fa-solid fa-book-bookmark'; $category = 'Library Management';
                        } elseif ($r->event_key === 'class_test_marks') {
                            $icon_bg = '#f5f3ff'; $icon_color = '#8b5cf6'; $icon_class = 'fa-solid fa-pen-ruler'; $category = 'Academics & Tests';
                        } elseif ($r->event_key === 'employee_absent') {
                            $icon_bg = '#fef2f2'; $icon_color = '#991b1b'; $icon_class = 'fa-solid fa-user-slash'; $category = 'Staff & HR';
                        } elseif ($r->event_key === 'exam_admit_card') {
                            $icon_bg = '#eff6ff'; $icon_color = '#1d4ed8'; $icon_class = 'fa-solid fa-id-card-clip'; $category = 'Examinations & Results';
                        } elseif ($r->event_key === 'exam_routine_publish') {
                            $icon_bg = '#f1f5f9'; $icon_color = '#334155'; $icon_class = 'fa-solid fa-calendar-days'; $category = 'Examinations & Results';
                        } elseif ($r->event_key === 'transport_pickup') {
                            $icon_bg = '#fef9c3'; $icon_color = '#a16207'; $icon_class = 'fa-solid fa-bus'; $category = 'Transport & Logistics';
                        } elseif ($r->event_key === 'transport_drop') {
                            $icon_bg = '#dcfce7'; $icon_color = '#15803d'; $icon_class = 'fa-solid fa-van-shuttle'; $category = 'Transport & Logistics';
                        } elseif ($r->event_key === 'employee_salary_disbursed') {
                            $icon_bg = '#ecfdf5'; $icon_color = '#047857'; $icon_class = 'fa-solid fa-money-check-dollar'; $category = 'Staff & Payroll';
                        } elseif ($r->event_key === 'visitor_gate_pass') {
                            $icon_bg = '#fff7ed'; $icon_color = '#c2410c'; $icon_class = 'fa-solid fa-shield-halved'; $category = 'Campus & Security';
                        } elseif ($r->event_key === 'parent_teacher_meeting') {
                            $icon_bg = '#eef2ff'; $icon_color = '#4338ca'; $icon_class = 'fa-solid fa-handshake'; $category = 'Parent & Community';
                        } elseif ($r->event_key === 'holiday_announcement') {
                            $icon_bg = '#f0fdf4'; $icon_color = '#15803d'; $icon_class = 'fa-solid fa-umbrella-beach'; $category = 'Broadcast & Notice';
                        } elseif ($r->event_key === 'student_discipline_alert') {
                            $icon_bg = '#fef2f2'; $icon_color = '#b91c1c'; $icon_class = 'fa-solid fa-triangle-exclamation'; $category = 'Attendance & Discipline';
                        } elseif ($r->event_key === 'transfer_certificate_tc') {
                            $icon_bg = '#f8fafc'; $icon_color = '#0f172a'; $icon_class = 'fa-solid fa-file-shield'; $category = 'Academic Registry';
                        } elseif ($r->event_key === 'emergency_closure_alert') {
                            $icon_bg = '#fef2f2'; $icon_color = '#dc2626'; $icon_class = 'fa-solid fa-bell-slash'; $category = 'Emergency & Safety';
                        } elseif ($r->event_key === 'hostel_curfew_check') {
                            $icon_bg = '#fff1f2'; $icon_color = '#e11d48'; $icon_class = 'fa-solid fa-bed'; $category = 'Hostel & Residential';
                        } elseif ($r->event_key === 'student_health_checkup') {
                            $icon_bg = '#f0fdfa'; $icon_color = '#0d9488'; $icon_class = 'fa-solid fa-heart-pulse'; $category = 'Health & Medical';
                        } elseif ($r->event_key === 'live_online_class') {
                            $icon_bg = '#f0f9ff'; $icon_color = '#0284c7'; $icon_class = 'fa-solid fa-video'; $category = 'E-Learning & Virtual';
                        }
                        ?>
                        <div class="rule-card" id="ruleCard_<?php echo $r->id; ?>">
                            <div class="rule-card-header">
                                <div class="rule-info-side">
                                    <div class="rule-icon-box" style="background: <?php echo $icon_bg; ?>; color: <?php echo $icon_color; ?>;">
                                        <i class="<?php echo $icon_class; ?>"></i>
                                    </div>
                                    <div class="rule-title-box">
                                        <h3>
                                            <?php echo htmlspecialchars((string)($r->event_title ?? '')); ?>
                                            <span style="font-size: 11px; padding: 2px 8px; border-radius: 6px; background: <?php echo $icon_bg; ?>; color: <?php echo $icon_color; ?>; font-weight: 700;">
                                                <i class="<?php echo $icon_class; ?>" style="margin-right: 4px;"></i><?php echo $category; ?>
                                            </span>
                                            <span style="font-size: 11px; padding: 2px 8px; border-radius: 6px; background: #f1f5f9; color: #475569; font-weight: 600;">
                                                Event: <?php echo htmlspecialchars((string)($r->event_key ?? '')); ?>
                                            </span>
                                            <span style="font-size: 11px; padding: 2px 8px; border-radius: 6px; background: <?php echo !empty($r->last_run_at) ? '#ecfdf5; color:#065f46;' : '#f8fafc; color:#94a3b8;'; ?> font-weight: 700;">
                                                <i class="fa-regular fa-clock" style="margin-right:3px;"></i>
                                                Last run: <?php echo !empty($r->last_run_at) ? date('d M, Y h:i A', strtotime($r->last_run_at)) : 'Never run'; ?>
                                            </span>
                                        </h3>
                                        <p><?php echo htmlspecialchars((string)($r->description ?? '')); ?></p>
                                    </div>
                                </div>

                                <div class="rule-channels-actions">
                                    <!-- SMS Toggle Switch -->
                                    <div class="channel-toggle-unit">
                                        <span class="channel-label">
                                            <i class="fa-solid fa-comment-sms" style="color: #f59e0b;"></i> Auto SMS
                                        </span>
                                        <label class="switch-toggle">
                                            <input type="checkbox" onchange="toggleAutomation(<?php echo $r->id; ?>, 'sms', this)" <?php echo ($r->sms_enabled == 1) ? 'checked' : ''; ?>>
                                            <span class="slider-round"></span>
                                        </label>
                                    </div>

                                    <!-- Email Toggle Switch -->
                                    <div class="channel-toggle-unit">
                                        <span class="channel-label">
                                            <i class="fa-solid fa-envelope" style="color: #3b82f6;"></i> Auto Email
                                        </span>
                                        <label class="switch-toggle">
                                            <input type="checkbox" onchange="toggleAutomation(<?php echo $r->id; ?>, 'email', this)" <?php echo ($r->email_enabled == 1) ? 'checked' : ''; ?>>
                                            <span class="slider-round"></span>
                                        </label>
                                    </div>

                                    <!-- Edit Button -->
                                    <button type="button" class="btn-edit-rule" onclick="openEditModal(<?php echo htmlspecialchars(json_encode($r)); ?>)">
                                        <i class="fa-solid fa-pen-to-square"></i> Edit Templates
                                    </button>
                                </div>
                            </div>

                            <!-- Templates Preview Grid -->
                            <div class="templates-split-grid">
                                <!-- SMS Template Preview -->
                                <div class="template-box-panel">
                                    <div>
                                        <div class="template-panel-title">
                                            <span>
                                                <i class="fa-solid fa-comment-sms" style="color: #f59e0b; margin-right: 6px;"></i> SMS Message Template
                                                <?php 
                                                $rec_label = 'Guardian / Parent';
                                                $rec_val = $r->target_recipient ?? 'guardian';
                                                if ($rec_val === 'student') $rec_label = 'Student';
                                                elseif ($rec_val === 'both_student_guardian') $rec_label = 'Both Student & Guardian';
                                                elseif ($rec_val === 'employee') $rec_label = 'Staff / Teacher';
                                                elseif ($rec_val === 'admin') $rec_label = 'Principal / Admin';
                                                elseif ($rec_val === 'custom') $rec_label = 'Custom: ' . htmlspecialchars($r->custom_phone ?? '');
                                                ?>
                                                <span style="font-size: 11px; margin-left: 8px; background: #fef3c7; color: #92400e; padding: 2px 8px; border-radius: 6px; font-weight: 700;">
                                                    Recipient: <?php echo $rec_label; ?>
                                                </span>
                                            </span>
                                            <span style="font-size: 11px; color: <?php echo ($r->sms_enabled == 1) ? '#059669' : '#94a3b8'; ?>; font-weight: 700;">
                                                <i class="fa-solid fa-circle" style="font-size: 8px;"></i> <?php echo ($r->sms_enabled == 1) ? 'Auto Sending Active' : 'Disabled'; ?>
                                            </span>
                                        </div>
                                        <div class="template-body-preview"><?php echo htmlspecialchars((string)($r->sms_template ?? '')); ?></div>
                                    </div>
                                    <div class="template-variables-tag">
                                        Available Tags: 
                                        <?php 
                                        $v_tags = explode(',', $r->variables ?? '');
                                        foreach($v_tags as $vt) {
                                            if (trim($vt)) echo '<span class="tag-pill">' . htmlspecialchars(trim($vt)) . '</span>';
                                        }
                                        ?>
                                    </div>
                                </div>

                                <!-- Email Template Preview -->
                                <div class="template-box-panel">
                                    <div>
                                        <div class="template-panel-title">
                                            <span><i class="fa-solid fa-envelope" style="color: #3b82f6; margin-right: 6px;"></i> Email Template</span>
                                            <span style="font-size: 11px; color: <?php echo ($r->email_enabled == 1) ? '#059669' : '#94a3b8'; ?>; font-weight: 700;">
                                                <i class="fa-solid fa-circle" style="font-size: 8px;"></i> <?php echo ($r->email_enabled == 1) ? 'Auto Sending Active' : 'Disabled'; ?>
                                            </span>
                                        </div>
                                        <div style="font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 6px;">
                                            Subject: <span style="font-weight: 500; color: #0f172a;"><?php echo htmlspecialchars((string)($r->email_subject ?? '')); ?></span>
                                        </div>
                                        <div class="template-body-preview" style="font-size: 11.5px;"><?php echo htmlspecialchars(strip_tags((string)($r->email_template ?? ''))); ?></div>
                                    </div>
                                    <div class="template-variables-tag">
                                        HTML Email with credentials styling supported
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

            </div>
        </div>
    </div>

    <!-- Edit Template Modal -->
    <div id="editRuleModal" class="modal-overlay">
        <div class="modal-box">
            <div class="modal-header">
                <div>
                    <h3 class="modal-title" id="modalRuleTitle">Edit Automation Rule &amp; Template</h3>
                    <p style="margin: 2px 0 0; font-size: 12.5px; color: #64748b;" id="modalRuleDesc"></p>
                </div>
                <button type="button" class="close-modal-btn" onclick="closeEditModal()">&times;</button>
            </div>

            <form method="POST" action="<?php echo site_url('institution/automation'); ?>" id="editRuleForm">
                <input type="hidden" name="action" value="update_template">
                <input type="hidden" name="id" id="modalRuleId">

                <!-- Toggles in Modal -->
                <div style="display: flex; gap: 20px; margin-bottom: 20px; background: #f8fafc; padding: 12px 16px; border-radius: 10px; border: 1px solid #e2e8f0; flex-wrap: wrap;">
                    <label style="display: flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 700; cursor: pointer;">
                        <input type="checkbox" name="sms_enabled" id="modalSmsEnabled" value="1">
                        <i class="fa-solid fa-comment-sms" style="color: #f59e0b;"></i> Enable Auto SMS
                    </label>
                    <label style="display: flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 700; cursor: pointer;">
                        <input type="checkbox" name="email_enabled" id="modalEmailEnabled" value="1">
                        <i class="fa-solid fa-envelope" style="color: #3b82f6;"></i> Enable Auto Email
                    </label>
                </div>

                <!-- Recipient Routing Selector -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 18px; background: #fffbeb; border: 1.5px solid #fde68a; border-radius: 10px; padding: 16px;">
                    <div>
                        <label class="form-label-modal" style="color: #92400e; font-weight: 800;">
                            <i class="fa-solid fa-users" style="margin-right: 6px;"></i> Send Notification To (Target Recipient)
                        </label>
                        <select name="target_recipient" id="modalTargetRecipient" class="form-control-modal" onchange="toggleCustomPhoneInput(this.value)">
                            <option value="guardian">Guardian / Parent</option>
                            <option value="student">Student</option>
                            <option value="both_student_guardian">Both Student &amp; Guardian</option>
                            <option value="employee">Staff / Teacher</option>
                            <option value="admin">Principal / Admin</option>
                            <option value="custom">Custom Specific Phone Number</option>
                        </select>
                        <small style="color: #b45309; font-size: 11.5px; display: block; margin-top: 4px;">
                            System will automatically route the message to the selected recipient profile.
                        </small>
                    </div>

                    <div id="customPhoneWrap" style="display: none;">
                        <label class="form-label-modal" style="color: #92400e; font-weight: 800;">
                            <i class="fa-solid fa-phone" style="margin-right: 6px;"></i> Custom Phone Number
                        </label>
                        <input type="text" name="custom_phone" id="modalCustomPhone" class="form-control-modal" placeholder="e.g. 01712345678, 01812345678">
                        <small style="color: #b45309; font-size: 11.5px; display: block; margin-top: 4px;">
                            Separate multiple numbers with commas (,).
                        </small>
                    </div>
                </div>

                <!-- SMS Template Field -->
                <div class="form-group-modal">
                    <label class="form-label-modal">
                        <i class="fa-solid fa-comment-sms" style="color: #f59e0b; margin-right: 6px;"></i> SMS Message Content
                    </label>
                    <textarea name="sms_template" id="modalSmsTemplate" class="form-control-modal" rows="3" required></textarea>
                </div>

                <!-- Email Subject Field -->
                <div class="form-group-modal">
                    <label class="form-label-modal">
                        <i class="fa-solid fa-envelope" style="color: #3b82f6; margin-right: 6px;"></i> Email Subject
                    </label>
                    <input type="text" name="email_subject" id="modalEmailSubject" class="form-control-modal" required>
                </div>

                <!-- Email Template Field -->
                <div class="form-group-modal">
                    <label class="form-label-modal">
                        <i class="fa-solid fa-file-code" style="color: #3b82f6; margin-right: 6px;"></i> Email HTML Body
                    </label>
                    <textarea name="email_template" id="modalEmailTemplate" class="form-control-modal" rows="6" required></textarea>
                </div>

                <div style="background: #eef2ff; border-radius: 8px; padding: 10px 14px; margin-bottom: 20px; font-size: 12px; color: #3730a3;">
                    <strong>Available Placeholders (Click to Copy):</strong>
                    <div id="modalVariablesContainer" style="margin-top: 6px;"></div>
                </div>

                <div style="display: flex; justify-content: flex-end; gap: 12px;">
                    <button type="button" class="btn-edit-rule" onclick="closeEditModal()">Cancel</button>
                    <button type="submit" class="btn-edit-rule" style="background: #10b981; color: #ffffff; border-color: #10b981;">
                        <i class="fa-solid fa-floppy-disk"></i> Save Automation Changes
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleAutomation(ruleId, channel, checkboxEl) {
            const smsBal = <?php echo intval($sms_balance ?? 0); ?>;
            if (channel === 'sms' && checkboxEl.checked && smsBal <= 0) {
                checkboxEl.checked = false;
                alert('SMS Balance is 0 / Gateway not ready! Please recharge or configure SMS gateway before enabling Auto SMS.');
                return;
            }
            const card = checkboxEl.closest('.automation-card');
            const titleTxt = card ? (card.textContent || '').toLowerCase() : '';
            if (checkboxEl.checked && (titleTxt.includes('credential') || titleTxt.includes('password'))) {
                if (!confirm('Enable automatic sending of portal Credentials/Password? Confirm that your gateway is tested and ready.')) {
                    checkboxEl.checked = false;
                    return;
                }
            }
            const formData = new FormData();
            formData.append('action', 'toggle');
            formData.append('id', ruleId);
            formData.append('channel', channel);
            formData.append('<?php echo $this->security->get_csrf_token_name(); ?>', '<?php echo $this->security->get_csrf_hash(); ?>');

            fetch('<?php echo site_url('institution/automation'); ?>', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    // Update successfully
                } else {
                    alert('Error updating toggle status');
                    checkboxEl.checked = !checkboxEl.checked;
                }
            })
            .catch(err => {
                console.error(err);
                checkboxEl.checked = !checkboxEl.checked;
            });
        }

        function toggleCustomPhoneInput(val) {
            const wrap = document.getElementById('customPhoneWrap');
            if (val === 'custom') {
                wrap.style.display = 'block';
            } else {
                wrap.style.display = 'none';
            }
        }

        function openEditModal(rule) {
            document.getElementById('modalRuleId').value = rule.id;
            document.getElementById('modalRuleTitle').innerText = rule.event_title;
            document.getElementById('modalRuleDesc').innerText = rule.description;
            document.getElementById('modalSmsEnabled').checked = (rule.sms_enabled == 1);
            document.getElementById('modalEmailEnabled').checked = (rule.email_enabled == 1);

            const targetRec = rule.target_recipient || 'guardian';
            document.getElementById('modalTargetRecipient').value = targetRec;
            document.getElementById('modalCustomPhone').value = rule.custom_phone || '';
            toggleCustomPhoneInput(targetRec);

            document.getElementById('modalSmsTemplate').value = rule.sms_template || '';
            document.getElementById('modalEmailSubject').value = rule.email_subject || '';
            document.getElementById('modalEmailTemplate').value = rule.email_template || '';

            const varContainer = document.getElementById('modalVariablesContainer');
            varContainer.innerHTML = '';
            if (rule.variables) {
                const tags = rule.variables.split(',');
                tags.forEach(t => {
                    const tagClean = t.trim();
                    if (tagClean) {
                        const span = document.createElement('span');
                        span.className = 'tag-pill';
                        span.style.cursor = 'pointer';
                        span.innerText = tagClean;
                        span.onclick = function() {
                            navigator.clipboard.writeText(tagClean);
                            alert('Copied tag: ' + tagClean);
                        };
                        varContainer.appendChild(span);
                    }
                });
            }

            document.getElementById('editRuleModal').style.display = 'flex';
        }

        function closeEditModal() {
            document.getElementById('editRuleModal').style.display = 'none';
        }
    </script>
</body>
</html>
