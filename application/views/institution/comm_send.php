<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Broadcast SMS & Email Center', 'institution' => $institution)); ?>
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

        .stat-icon-amber { background: #fffbeb; color: #d97706; }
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
            font-weight: 600;
            color: var(--text-muted);
            margin-top: 3px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Main Compose Grid */
        .compose-grid {
            display: grid;
            grid-template-columns: 1fr 360px;
            gap: 24px;
            align-items: start;
        }

        @media (max-width: 992px) {
            .compose-grid {
                grid-template-columns: 1fr;
            }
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

        .card-body-pad {
            padding: 24px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-size: 12.5px;
            font-weight: 700;
            color: var(--text-heading);
            margin-bottom: 8px;
        }

        .form-control {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-md);
            font-size: 13.5px;
            color: var(--text-heading);
            outline: none;
            transition: all 0.2s ease;
            box-sizing: border-box;
            background: #ffffff;
        }

        .form-control:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
        }

        /* Channel Selector Tabs */
        .channel-selector {
            display: flex;
            gap: 14px;
            margin-bottom: 22px;
        }

        .channel-btn {
            flex: 1;
            padding: 14px;
            border-radius: var(--radius-md);
            border: 2px solid var(--border-soft);
            background: #ffffff;
            cursor: pointer;
            text-align: center;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-weight: 700;
            font-size: 14px;
            color: var(--text-body);
        }

        .channel-btn input {
            display: none;
        }

        .channel-btn.active {
            border-color: var(--brand-primary);
            background: #fffbeb;
            color: #b45309;
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.15);
        }

        .char-counter {
            font-size: 12px;
            color: #64748b;
            font-weight: 700;
            text-align: right;
            margin-top: 6px;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 6px;
        }

        .btn-send-blast {
            width: 100%;
            padding: 13px 20px;
            border-radius: var(--radius-md);
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #ffffff;
            font-weight: 800;
            font-size: 14.5px;
            border: none;
            cursor: pointer;
            box-shadow: 0 4px 14px rgba(245, 158, 11, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.2s ease;
        }

        .btn-send-blast:hover {
            transform: translateY(-1.5px);
            box-shadow: 0 6px 18px rgba(245, 158, 11, 0.4);
            color: #ffffff;
        }

        /* Template Items */
        .template-item {
            padding: 14px;
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-md);
            margin-bottom: 12px;
            background: #f8fafc;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .template-item:hover {
            background: #fffbeb;
            border-color: #fde68a;
            transform: translateY(-1px);
        }

        .template-title {
            font-weight: 800;
            font-size: 13px;
            color: var(--brand-dark);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .template-snippet {
            font-size: 11.5px;
            color: #64748b;
            margin-top: 4px;
            line-height: 1.4;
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
                            <i class="fa-solid fa-paper-plane" style="color: #f59e0b; font-size: 19px;"></i>
                        </span>
                        Broadcast SMS & Email Center
                    </h1>
                    <p class="page-subtitle">
                        Instant notification blasts, examination alerts, holiday notices & urgent dispatches for <strong><?php echo htmlspecialchars(!empty($institution->school_name) ? $institution->school_name : ($institution->branch_name ?: 'Branch')); ?></strong>
                    </p>
                </div>
                <div class="header-actions">
                    <a href="<?php echo site_url('institution/comm_sms_credit'); ?>" class="btn-action-outline" style="border-color: #fde68a; background: #fffbeb; color: #b45309;">
                        <i class="fa-solid fa-coins" style="color: #f59e0b;"></i> SMS Balance: <strong><?php echo number_format($sms_balance ?? 0); ?></strong>
                    </a>
                    <a href="<?php echo site_url('institution/comm_reports'); ?>" class="btn-action-outline">
                        <i class="fa-solid fa-clock-rotate-left"></i> Sent History & Logs
                    </a>
                </div>
            </div>

            <!-- KPI Metric Cards Grid -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon stat-icon-amber">
                        <i class="fa-solid fa-coins"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo number_format($sms_balance ?? 0); ?></div>
                        <div class="stat-label">Available SMS Balance</div>
                        <?php if (!empty($sms_expiry_date)): ?>
                            <div style="font-size: 11px; color: #64748b; margin-top: 2px;">Exp: <?php echo date('d M, Y', strtotime($sms_expiry_date)); ?></div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-blue">
                        <i class="fa-solid fa-envelope"></i>
                    </div>
                    <div>
                        <div class="stat-value">Official Mail</div>
                        <div class="stat-label">Bulk Email Delivery</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-emerald">
                        <i class="fa-solid fa-paste"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo count($sms_templates) + count($email_templates); ?></div>
                        <div class="stat-label">Available Templates</div>
                    </div>
                </div>
            </div>

            <div class="compose-grid">
                <!-- Composer Card -->
                <div class="card-main">
                    <div class="card-header-bar">
                        <h2 class="card-header-title">
                            <i class="fa-solid fa-envelope-open-text text-amber-500"></i>
                            Compose Communication Dispatch
                        </h2>
                    </div>
                    <div class="card-body-pad">
                        <form method="POST" action="<?php echo site_url('institution/comm_send'); ?>" id="commForm">
                            <div class="channel-selector">
                                <label class="channel-btn active" id="btnSmsChannel">
                                    <input type="radio" name="channel" value="sms" checked onchange="switchChannel('sms')">
                                    <i class="fa-solid fa-comment-sms" style="font-size: 18px; color: #f59e0b;"></i> Send Bulk SMS
                                </label>
                                <label class="channel-btn" id="btnEmailChannel">
                                    <input type="radio" name="channel" value="email" onchange="switchChannel('email')">
                                    <i class="fa-solid fa-envelope" style="font-size: 18px; color: #2563eb;"></i> Send Bulk Email
                                </label>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Target Audience Group <span style="color:red;">*</span></label>
                                <select name="recipient_type" id="recipientType" class="form-control" onchange="toggleRecipientOptions()">
                                    <optgroup label="🌟 General School Community">
                                        <option value="all">All School Community (Students, Guardians & Teachers)</option>
                                        <option value="student">Students & Guardians</option>
                                        <option value="guardian_only">Guardians / Parents Only</option>
                                        <option value="student_only">Students Only</option>
                                    </optgroup>
                                    <optgroup label="👨‍🏫 Teachers & Staff">
                                        <option value="teachers">Teachers Only</option>
                                        <option value="staff_only">Office Staff / Employees Only</option>
                                        <option value="staff">All Teachers & Staff Members</option>
                                    </optgroup>
                                    <optgroup label="🎯 Specialized Target Groups">
                                        <option value="fee_due">Fees Due / Unpaid Students & Guardians</option>
                                        <option value="absent_today">Today's Absent Students / Guardians</option>
                                        <option value="alumni">Alumni Members</option>
                                    </optgroup>
                                    <optgroup label="📱 Custom / Manual Contacts">
                                        <option value="custom">Custom Phone Numbers / Email Addresses</option>
                                    </optgroup>
                                </select>
                            </div>

                            <div id="classSectionFilterWrap" style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                                <div class="form-group" id="classFilterGroup">
                                    <label class="form-label">Select Class (Optional Filter)</label>
                                    <select name="class_id" id="classSelect" class="form-control" onchange="filterSectionOptions()">
                                        <option value="">-- All Classes (Entire School) --</option>
                                        <?php foreach ($classes as $cl): ?>
                                            <option value="<?php echo $cl->id; ?>"><?php echo htmlspecialchars((string)($cl->name ?? '')); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="form-group" id="sectionFilterGroup">
                                    <label class="form-label">Select Section (Optional Filter)</label>
                                    <select name="section_id" id="sectionSelect" class="form-control">
                                        <option value="">-- All Sections --</option>
                                        <?php if (!empty($sections)): ?>
                                            <?php foreach ($sections as $sec): ?>
                                                <option value="<?php echo $sec->id; ?>" data-class="<?php echo $sec->class_id; ?>">
                                                    <?php echo htmlspecialchars((string)($sec->name ?? '')); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group" id="customInputGroup" style="display: none;">
                                <label class="form-label">Enter Custom Contacts (Comma or newline separated)</label>
                                <textarea name="custom_recipients" class="form-control" rows="3" placeholder="01711000000, 01811000000, guardian@example.com"></textarea>
                            </div>

                            <div class="form-group" id="subjectGroup" style="display: none;">
                                <label class="form-label">Email Subject Header <span style="color:red;">*</span></label>
                                <input type="text" name="subject" id="emailSubject" class="form-control" placeholder="e.g. Urgent Notice Regarding Annual Exams 2026">
                            </div>

                            <div class="form-group">
                                <label class="form-label">Message Content Body <span style="color:red;">*</span></label>
                                <textarea name="message" id="messageBody" class="form-control" rows="6" required placeholder="Type your message text here or choose a ready template from the right sidebar..." oninput="updateCounter()"></textarea>
                                <div class="char-counter" id="charCounter">
                                    <i class="fa-solid fa-calculator text-amber-500"></i> Characters: 0 | Encoding: GSM-7 | SMS Segments: 1
                                </div>
                                <div id="unicodeWarning" style="display:none; margin-top:6px; background:#fef3c7; border:1px solid #fcd34d; color:#92400e; padding:7px 12px; border-radius:8px; font-size:12px; font-weight:700;">
                                    <i class="fa-solid fa-triangle-exclamation"></i> বাংলা/Unicode detected! প্রতি সেগমেন্টে ৭০ অক্ষর (মাল্টি-পার্টে ৬৭ অক্ষর) — ইংরেজির চেয়ে বেশি SMS segment লাগবে।
                                </div>
                            </div>

                            <!-- Live Pre-Send Cost & Balance Calculator -->
                            <div id="liveSmsCostBox" style="background:#f0fdf4; border:1.5px solid #86efac; border-radius:12px; padding:12px 16px; margin-bottom:16px; display:grid; grid-template-columns:repeat(auto-fit, minmax(120px, 1fr)); gap:10px; font-size:12px;">
                                <div><div style="color:#64748b; font-weight:600;">Unique Recipients</div><strong id="pvRecCnt" style="font-size:16px; color:#0f172a;">0</strong></div>
                                <div><div style="color:#64748b; font-weight:600;">Segments / Msg</div><strong id="pvSegCnt" style="font-size:16px; color:#d97706;">1</strong></div>
                                <div><div style="color:#64748b; font-weight:600;">Total SMS Needed</div><strong id="pvTotNeed" style="font-size:16px; color:#2563eb;">0</strong></div>
                                <div><div style="color:#64748b; font-weight:600;">Est. Cost (৳)</div><strong id="pvEstCost" style="font-size:16px; color:#dc2626;">৳0.00</strong></div>
                                <div><div style="color:#64748b; font-weight:600;">Balance After Send</div><strong id="pvBalAfter" style="font-size:16px; color:#059669;"><?php echo intval($sms_balance ?? 0); ?></strong></div>
                            </div>

                            <!-- Optional Schedule + Test Send -->
                            <div style="display:grid; grid-template-columns: 1fr 1fr; gap:14px; margin-bottom:16px;">
                                <div>
                                    <label class="form-label"><i class="fa-regular fa-clock"></i> Schedule Send (Optional)</label>
                                    <input type="datetime-local" name="schedule_at" class="form-control">
                                </div>
                                <div>
                                    <label class="form-label"><i class="fa-solid fa-flask"></i> Test Send to My Number</label>
                                    <div style="display:flex; gap:6px;">
                                        <input type="text" name="test_phone" id="testPhoneInput" class="form-control" placeholder="017XXXXXXXX" value="<?php echo htmlspecialchars((string)($institution->phone ?? '')); ?>">
                                        <button type="submit" name="action" value="test_send" class="btn-action-outline" style="white-space:nowrap;" formnovalidate onclick="if(!document.getElementById('messageBody').value.trim()){alert('Write a message first.'); return false;}">
                                            Test
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn-send-blast" onclick="return confirm('Send/Schedule to ' + document.getElementById('pvRecCnt').textContent + ' unique recipient(s)? Total SMS needed: ' + document.getElementById('pvTotNeed').textContent + ' (Est. ' + document.getElementById('pvEstCost').textContent + ')');">
                                <i class="fa-solid fa-paper-plane"></i> Dispatch / Schedule Broadcast Now
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Ready Templates Card -->
                <div class="card-main">
                    <div class="card-header-bar">
                        <h2 class="card-header-title">
                            <i class="fa-solid fa-paste text-amber-500"></i> Ready Templates
                        </h2>
                    </div>
                    <div class="card-body-pad" style="max-height: 520px; overflow-y: auto;">
                        <div id="smsTemplatesList">
                            <div style="font-size: 11px; font-weight: 800; color: #64748b; text-transform: uppercase; margin-bottom: 10px; letter-spacing: 0.5px;">
                                Ready SMS Templates (<?php echo count($sms_templates); ?>)
                            </div>
                            <?php if (empty($sms_templates)): ?>
                                <div style="font-size: 12.5px; color: #94a3b8; text-align: center; padding: 20px;">
                                    No preset SMS templates found.
                                </div>
                            <?php else: ?>
                                <?php foreach ($sms_templates as $st): ?>
                                    <div class="template-item" onclick='applyTemplate(<?php echo json_encode($st->content, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP); ?>, "")'>
                                        <div class="template-title">
                                            <span><?php echo htmlspecialchars((string)($st->title ?? '')); ?></span>
                                            <i class="fa-solid fa-arrow-turn-down text-amber-500" style="font-size: 11px;"></i>
                                        </div>
                                        <div class="template-snippet"><?php echo htmlspecialchars(substr((string)($st->content ?? ''), 0, 70) . (strlen($st->content) > 70 ? '...' : '')); ?></div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>

                        <div id="emailTemplatesList" style="display: none;">
                            <div style="font-size: 11px; font-weight: 800; color: #64748b; text-transform: uppercase; margin-bottom: 10px; letter-spacing: 0.5px;">
                                Ready Email Templates (<?php echo count($email_templates); ?>)
                            </div>
                            <?php if (empty($email_templates)): ?>
                                <div style="font-size: 12.5px; color: #94a3b8; text-align: center; padding: 20px;">
                                    No preset Email templates found.
                                </div>
                            <?php else: ?>
                                <?php foreach ($email_templates as $et): ?>
                                    <div class="template-item" onclick='applyTemplate(<?php echo json_encode(strip_tags((string)($et->content ?? '')), JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP); ?>, <?php echo json_encode($et->subject, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP); ?>)'>
                                        <div class="template-title">
                                            <span><?php echo htmlspecialchars((string)($et->title ?? '')); ?></span>
                                            <i class="fa-solid fa-arrow-turn-down text-blue-500" style="font-size: 11px;"></i>
                                        </div>
                                        <div class="template-snippet"><?php echo htmlspecialchars((string)($et->subject ?? '')); ?></div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <?php if (!empty($scheduled_list)): ?>
                <div class="card-main" style="margin-top:20px;">
                    <div class="card-header-bar">
                        <h2 class="card-header-title"><i class="fa-regular fa-clock text-amber-500"></i> Scheduled SMS Queue (<?php echo count($scheduled_list); ?>)</h2>
                    </div>
                    <div style="overflow-x:auto;">
                        <table style="width:100%; border-collapse:collapse; font-size:13px;">
                            <thead><tr style="background:#f8fafc; text-align:left;"><th style="padding:10px 14px;">Schedule Time</th><th style="padding:10px 14px;">Audience</th><th style="padding:10px 14px;">Recipients</th><th style="padding:10px 14px;">Message</th><th style="padding:10px 14px; text-align:right;">Action</th></tr></thead>
                            <tbody>
                                <?php foreach ($scheduled_list as $sc): ?>
                                    <tr style="border-top:1px solid #f1f5f9;">
                                        <td style="padding:10px 14px; font-weight:700;"><?php echo date('d M, Y h:i A', strtotime($sc->schedule_at)); ?></td>
                                        <td style="padding:10px 14px;"><?php echo htmlspecialchars($sc->recipient_type); ?></td>
                                        <td style="padding:10px 14px;"><?php echo intval($sc->recipients_count); ?> (<?php echo intval($sc->sms_segments); ?> seg/msg)</td>
                                        <td style="padding:10px 14px; max-width:340px;"><?php echo htmlspecialchars(mb_substr($sc->message, 0, 80)); ?></td>
                                        <td style="padding:10px 14px; text-align:right;">
                                            <form method="POST" action="<?php echo site_url('institution/comm_send'); ?>" style="margin:0;">
                                                <input type="hidden" name="action" value="cancel_scheduled">
                                                <input type="hidden" name="scheduled_id" value="<?php echo $sc->id; ?>">
                                                <button type="submit" style="background:#fee2e2; color:#991b1b; border:none; border-radius:6px; padding:4px 10px; font-size:11.5px; font-weight:700; cursor:pointer;">Cancel</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>

        </main>
    </div>

    <script>
    const AUD_COUNTS = <?php echo json_encode($audience_counts ?? [], JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP); ?>;
    const SMS_BAL = <?php echo json_encode(intval($sms_balance ?? 0)); ?>;
    const SMS_RATE = <?php echo json_encode(floatval($sms_rate ?? 0.5)); ?>;
    function switchChannel(channel) {
        if (channel === 'email') {
            document.getElementById('btnEmailChannel').classList.add('active');
            document.getElementById('btnSmsChannel').classList.remove('active');
            document.getElementById('subjectGroup').style.display = 'block';
            document.getElementById('emailTemplatesList').style.display = 'block';
            document.getElementById('smsTemplatesList').style.display = 'none';
            document.getElementById('charCounter').style.display = 'none';
        } else {
            document.getElementById('btnSmsChannel').classList.add('active');
            document.getElementById('btnEmailChannel').classList.remove('active');
            document.getElementById('subjectGroup').style.display = 'none';
            document.getElementById('smsTemplatesList').style.display = 'block';
            document.getElementById('emailTemplatesList').style.display = 'none';
            document.getElementById('charCounter').style.display = 'flex';
        }
    }

    function toggleRecipientOptions() {
        const val = document.getElementById('recipientType').value;
        const customGroup = document.getElementById('customInputGroup');
        const filterWrap = document.getElementById('classSectionFilterWrap');

        if (val === 'custom') {
            customGroup.style.display = 'block';
            filterWrap.style.display = 'none';
        } else if (val === 'staff' || val === 'teachers' || val === 'staff_only' || val === 'alumni') {
            customGroup.style.display = 'none';
            filterWrap.style.display = 'none';
        } else {
            customGroup.style.display = 'none';
            filterWrap.style.display = 'grid';
        }
    }

    const __COMM_MASTER_SECTIONS = (function() {
        const sel = document.getElementById('sectionSelect');
        if (!sel) return [];
        return Array.from(sel.options)
            .filter(o => o.value !== '')
            .map(o => ({ value: o.value, text: o.text.trim(), classId: String(o.getAttribute('data-class') || '') }));
    })();

    function filterSectionOptions() {
        const selectedClass = String(document.getElementById('classSelect').value || '');
        const sectionSelect = document.getElementById('sectionSelect');
        if (!sectionSelect) return;
        const prev = sectionSelect.value;
        sectionSelect.innerHTML = '<option value="">-- All Sections --</option>';
        const seen = new Set();
        let keptPrev = false;
        __COMM_MASTER_SECTIONS.forEach(s => {
            if (selectedClass && s.classId !== selectedClass) return;
            const key = selectedClass ? s.value : s.text.toLowerCase();
            if (seen.has(key)) return;
            seen.add(key);
            const opt = document.createElement('option');
            opt.value = s.value;
            opt.textContent = s.text;
            opt.setAttribute('data-class', s.classId);
            if (s.value === prev) { opt.selected = true; keptPrev = true; }
            sectionSelect.appendChild(opt);
        });
        if (!keptPrev) sectionSelect.value = '';
    }
    document.addEventListener('DOMContentLoaded', filterSectionOptions);

    function updateCounter() {
        const txt = document.getElementById('messageBody').value || '';
        const len = txt.length;
        const isUnicode = /[^\x00-\x7F]/.test(txt);
        const segs = len === 0 ? 1 : (isUnicode ? (len <= 70 ? 1 : Math.ceil(len / 67)) : (len <= 160 ? 1 : Math.ceil(len / 153)));
        const enc = isUnicode ? 'Unicode (Bangla)' : 'GSM-7 (English)';
        document.getElementById('charCounter').innerHTML = `<i class="fa-solid fa-calculator text-amber-500"></i> Characters: ${len} | ${enc} | SMS Segments: ${segs}`;
        const warn = document.getElementById('unicodeWarning');
        if (warn) warn.style.display = isUnicode ? 'block' : 'none';

        const rType = document.getElementById('recipientType').value;
        let recCnt = 0;
        if (rType === 'custom') {
            const raw = (document.querySelector('textarea[name="custom_recipients"]')?.value || '').split(/[\r\n,]+/);
            const seen = new Set();
            raw.forEach(x => {
                const d = x.replace(/[^0-9]/g, '');
                if (d.length >= 10) seen.add(d.slice(-10));
            });
            recCnt = seen.size;
        } else {
            recCnt = AUD_COUNTS[rType] || 0;
        }
        const totNeed = recCnt * segs;
        const estCost = totNeed * SMS_RATE;
        const balAfter = SMS_BAL - totNeed;
        document.getElementById('pvRecCnt').textContent = recCnt;
        document.getElementById('pvSegCnt').textContent = segs;
        document.getElementById('pvTotNeed').textContent = totNeed;
        document.getElementById('pvEstCost').textContent = '৳' + estCost.toFixed(2);
        const baEl = document.getElementById('pvBalAfter');
        baEl.textContent = balAfter;
        baEl.style.color = balAfter < 0 ? '#dc2626' : '#059669';
    }
    document.addEventListener('DOMContentLoaded', function() {
        updateCounter();
        const rt = document.getElementById('recipientType');
        if (rt) rt.addEventListener('change', updateCounter);
        const ct = document.querySelector('textarea[name="custom_recipients"]');
        if (ct) ct.addEventListener('input', updateCounter);
    });

    function applyTemplate(content, subject) {
        document.getElementById('messageBody').value = content;
        if (subject) {
            document.getElementById('emailSubject').value = subject;
        }
        updateCounter();
    }
    </script>
</body>
</html>
