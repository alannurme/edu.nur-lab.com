<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Fee Overdue SMS Reminders', 'institution' => $institution)); ?>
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

        .btn-compose-primary {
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
            text-decoration: none;
        }

        .btn-compose-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(245, 158, 11, 0.35);
            color: #ffffff;
        }

        /* KPI Metric Summary Cards */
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

        .kpi-icon-amber  { background: #fef3c7; color: #d97706; }
        .kpi-icon-red    { background: #fee2e2; color: #dc2626; }
        .kpi-icon-blue   { background: #eff6ff; color: #2563eb; }
        .kpi-icon-green  { background: #dcfce7; color: #15803d; }

        .kpi-details .kpi-label {
            font-size: 12px;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 3px;
        }

        .kpi-details .kpi-val {
            font-size: 22px;
            font-weight: 800;
            color: var(--brand-dark);
            line-height: 1.2;
        }

        /* Content Card */
        .content-card {
            background: var(--card-bg);
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-card);
            overflow: hidden;
        }

        .card-header-bar {
            padding: 16px 22px;
            border-bottom: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            flex-wrap: wrap;
            background: #ffffff;
        }

        .card-header-title {
            font-size: 15px;
            font-weight: 800;
            color: var(--brand-dark);
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 0;
        }

        /* Search Filter Toolbar */
        .table-search-bar {
            padding: 14px 22px;
            border-bottom: 1px solid var(--border-soft);
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .search-box-wrap {
            position: relative;
            flex: 1;
            min-width: 240px;
        }

        .search-box-wrap i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 13px;
        }

        .search-input-box {
            width: 100%;
            padding: 8px 12px 8px 34px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            font-size: 13px;
            box-sizing: border-box;
            background: #f8fafc;
        }

        .search-input-box:focus {
            outline: none;
            border-color: var(--brand-primary);
            background: #ffffff;
        }

        /* Table */
        .table-responsive-box {
            width: 100%;
            overflow-x: auto;
        }

        .custom-tbl {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .custom-tbl th {
            background: #f8fafc;
            padding: 13px 20px;
            font-size: 11.5px;
            font-weight: 800;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            border-bottom: 1px solid var(--border-soft);
            white-space: nowrap;
        }

        .custom-tbl td {
            padding: 14px 20px;
            font-size: 13px;
            color: var(--text-body);
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        .custom-tbl tr:hover td {
            background: #f8fafc;
        }

        .inv-badge-mono {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 12px;
            font-weight: 800;
            background: #eff6ff;
            color: #1d4ed8;
            padding: 3px 8px;
            border-radius: 6px;
            border: 1px solid #bfdbfe;
            display: inline-block;
        }

        .student-avatar {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: linear-gradient(135deg, #fef3c7, #fde68a);
            color: #b45309;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 14px;
            flex-shrink: 0;
        }

        .student-meta-block {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .student-name-text {
            font-weight: 700;
            color: var(--brand-dark);
            font-size: 13.5px;
        }

        .btn-remind-sms {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #ffffff;
            border: none;
            padding: 7px 15px;
            border-radius: 8px;
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            box-shadow: 0 2px 8px rgba(245, 158, 11, 0.25);
            transition: all 0.2s ease;
        }

        .btn-remind-sms:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.35);
        }

        /* Modal Styles */
        .custom-modal-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.65);
            backdrop-filter: blur(4px);
            z-index: 9999;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .custom-modal-card {
            background: #ffffff;
            width: 100%;
            max-width: 520px;
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-soft);
            box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.25);
            overflow: hidden;
            animation: modalFadeIn 0.2s ease-out;
        }

        @keyframes modalFadeIn {
            from { opacity: 0; transform: scale(0.96); }
            to { opacity: 1; transform: scale(1); }
        }

        .modal-header-bar {
            padding: 18px 24px;
            border-bottom: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #f8fafc;
        }

        .modal-header-bar h3 {
            margin: 0;
            font-size: 16px;
            font-weight: 800;
            color: var(--brand-dark);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .modal-content-form {
            padding: 22px 24px;
        }

        .form-group-modal {
            margin-bottom: 16px;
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
            border-radius: var(--radius-md);
            border: 1px solid #cbd5e1;
            font-size: 13.5px;
            color: var(--brand-dark);
            box-sizing: border-box;
            background: #ffffff;
            font-family: inherit;
        }

        .form-control-modal:focus {
            outline: none;
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
        }

        .modal-footer-bar {
            padding: 16px 24px;
            border-top: 1px solid var(--border-soft);
            background: #f8fafc;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .btn-modal-cancel {
            padding: 9px 18px;
            border-radius: var(--radius-md);
            background: #e2e8f0;
            color: #334155;
            font-weight: 600;
            font-size: 13px;
            border: none;
            cursor: pointer;
        }

        .btn-modal-send {
            padding: 9px 22px;
            border-radius: var(--radius-md);
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #ffffff;
            font-weight: 700;
            font-size: 13px;
            border: none;
            cursor: pointer;
            box-shadow: 0 3px 10px rgba(245, 158, 11, 0.25);
        }

        .empty-placeholder {
            text-align: center;
            padding: 50px 20px;
            color: var(--text-muted);
        }

        .empty-placeholder i {
            font-size: 44px;
            color: #10b981;
            margin-bottom: 12px;
        }
    </style>
</head>
<body class="dashboard-body">

<div class="dashboard-wrapper" style="display: flex; min-height: 100vh;">
    <!-- Sidebar Navigation -->
    <?php $this->load->view('institution/includes/sidebar', array('institution' => $institution)); ?>

    <!-- Main Workspace Container -->
    <div class="main-content-wrap" style="flex: 1; display: flex; flex-direction: column; min-width: 0;">
        <!-- Top App Header -->
        <?php $this->load->view('institution/includes/header', array('institution' => $institution)); ?>

        <div class="content-body" style="padding: 24px; flex: 1;">
            
            <!-- Breadcrumbs / Top Actions -->
            <div class="page-header-wrap">
                <div>
                    <h1 class="page-title">
                        <i class="fa-solid fa-bell" style="color: #f59e0b;"></i>
                        Automated Fee Overdue SMS Reminders
                    </h1>
                    <p class="page-subtitle">Dispatch automated SMS alerts to guardians of students with outstanding dues & overdue invoices</p>
                </div>
                <div class="header-actions">
                    <a href="<?php echo site_url('institution/accounting_due_invoice'); ?>" class="btn-action-outline">
                        <i class="fa-solid fa-clock"></i> Due Invoices Audit
                    </a>
                    <a href="<?php echo site_url('institution/comm_reports'); ?>" class="btn-compose-primary">
                        <i class="fa-solid fa-chart-pie"></i> SMS Delivery Logs
                    </a>
                </div>
            </div>

            <!-- Flash Alerts -->
            <?php if (!empty($success)): ?>
                <div style="background: #dcfce7; border: 1px solid #bbf7d0; color: #166534; padding: 12px 18px; border-radius: 12px; font-size: 13.5px; font-weight: 600; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-circle-check" style="font-size: 16px;"></i> <?php echo $success; ?>
                </div>
            <?php endif; ?>
            <?php if (!empty($error)): ?>
                <div style="background: #fee2e2; border: 1px solid #fecaca; color: #991b1b; padding: 12px 18px; border-radius: 12px; font-size: 13.5px; font-weight: 600; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-triangle-exclamation" style="font-size: 16px;"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <?php
                $total_reminders = count($reminders ?? []);
                $total_due_balance = 0;
                foreach (($reminders ?? []) as $r) {
                    $total_due_balance += floatval($r->due_amount ?? 0);
                }
            ?>

            <!-- KPI Metric Cards -->
            <div class="kpi-row">
                <div class="kpi-card">
                    <div class="kpi-icon-wrap kpi-icon-amber">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <div class="kpi-details">
                        <div class="kpi-label">Pending Students</div>
                        <div class="kpi-val"><?php echo number_format($total_reminders); ?></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap kpi-icon-red">
                        <i class="fa-solid fa-hand-holding-dollar"></i>
                    </div>
                    <div class="kpi-details">
                        <div class="kpi-label">Target Due Amount</div>
                        <div class="kpi-val">৳<?php echo number_format($total_due_balance, 2); ?></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap kpi-icon-blue">
                        <i class="fa-solid fa-comment-sms"></i>
                    </div>
                    <div class="kpi-details">
                        <div class="kpi-label">SMS Channel</div>
                        <div class="kpi-val">Ready</div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap kpi-icon-green">
                        <i class="fa-solid fa-shield-check"></i>
                    </div>
                    <div class="kpi-details">
                        <div class="kpi-label">Audit Log</div>
                        <div class="kpi-val">Enabled</div>
                    </div>
                </div>
            </div>

            <!-- Content Card -->
            <div class="content-card">
                <div class="card-header-bar">
                    <h2 class="card-header-title">
                        <i class="fa-solid fa-paper-plane" style="color: #f59e0b;"></i>
                        Students Requiring Fee Reminder (<?php echo count($reminders ?? []); ?>)
                    </h2>
                </div>

                <!-- Live Client Search Toolbar -->
                <div class="table-search-bar">
                    <div class="search-box-wrap">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" id="remSearchBox" class="search-input-box" placeholder="Quick search invoice no, student name, roll, or fee title..." onkeyup="filterReminderTable()">
                    </div>
                    <div style="font-size: 12px; color: var(--text-muted); font-weight: 600;">
                        Showing: <span id="visibleRemCount" style="color: var(--brand-dark); font-weight: 800;"><?php echo count($reminders ?? []); ?></span> students
                    </div>
                </div>

                <!-- Pre-Send SMS Cost & Balance Preview + Bulk Send (Deduplicated) -->
                <form method="POST" action="<?php echo site_url('institution/accounting_fees_reminder'); ?>" id="remBulkForm">
                    <input type="hidden" name="action" value="bulk_send">
                    <div style="padding:12px 22px; background:#fffbeb; border-bottom:1px solid #fde68a; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px;">
                        <div style="font-size:12.5px; color:#78350f; font-weight:600;">
                            Selected: <strong id="remSelCnt">0</strong> &bull;
                            Unique Phones (SMS Needed): <strong id="remUniqCnt" style="color:#059669;">0</strong>
                            (<span id="remDupCnt">0</span> duplicate skipped) &bull;
                            Rate: <strong>৳<?php echo number_format(floatval($sms_rate ?? 0.5), 2); ?>/SMS</strong> &bull;
                            Est. Cost: <strong>৳<span id="remEstCost">0.00</span></strong> &bull;
                            Balance: <strong style="color:<?php echo (($sms_balance ?? 0) > 0) ? '#166534' : '#dc2626'; ?>;"><?php echo intval($sms_balance ?? 0); ?> SMS</strong>
                            <span id="remBalWarn" style="display:none; color:#dc2626; font-weight:800; margin-left:6px;">(Insufficient Balance!)</span>
                        </div>
                        <button type="submit" class="btn-remind-sms" onclick="return confirm('Send ' + document.getElementById('remUniqCnt').textContent + ' unique SMS reminder(s)? Estimated cost: ৳' + document.getElementById('remEstCost').textContent);">
                            <i class="fa-solid fa-paper-plane"></i> Send Bulk Reminders
                        </button>
                    </div>

                    <div class="table-responsive-box">
                        <table class="custom-tbl" id="remTable">
                            <thead>
                                <tr>
                                    <th style="width: 38px;"><input type="checkbox" onchange="remToggleAll(this.checked)"></th>
                                    <th style="width: 14%;">Invoice #</th>
                                    <th style="width: 24%;">Student &amp; Phone</th>
                                    <th style="width: 19%;">Invoice Title</th>
                                    <th style="width: 14%;">Due Balance (৳)</th>
                                    <th style="width: 12%;">Due Date</th>
                                    <th style="width: 13%; text-align: right;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($reminders)): ?>
                                    <tr>
                                        <td colspan="7">
                                            <div class="empty-placeholder">
                                                <i class="fa-solid fa-circle-check"></i>
                                                <h4 style="margin: 0 0 6px 0; font-size: 16px; color: #166534;">No Fee Reminders Needed!</h4>
                                                <p style="margin: 0; font-size: 13px;">All invoices across your institution branch have zero due balances.</p>
                                            </div>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($reminders as $r): 
                                        $sname = trim(($r->first_name ?? '') . ' ' . ($r->last_name ?? ''));
                                        if (empty($sname)) { $sname = 'Student #' . $r->student_id; }
                                        $initial = strtoupper(substr($sname, 0, 1));
                                        $g_phone = $r->guardian_phone ?: ($r->father_phone ?: ($r->phone ?? ''));
                                        $clean_p = preg_replace('/[^0-9]/', '', (string)$g_phone);
                                        $pkey = (strlen($clean_p) >= 10) ? substr($clean_p, -10) : '';
                                    ?>
                                        <tr class="rem-row-item">
                                            <td><input type="checkbox" name="student_ids[]" value="<?php echo $r->student_id; ?>" class="rem-chk" data-phone="<?php echo htmlspecialchars($pkey); ?>" onchange="remUpdatePreview()"></td>
                                            <td>
                                                <span class="inv-badge-mono"><?php echo htmlspecialchars((string)($r->invoice_no ?? '')); ?></span>
                                            </td>
                                            <td>
                                                <div class="student-meta-block">
                                                    <div class="student-avatar"><?php echo $initial; ?></div>
                                                    <div>
                                                        <div class="student-name-text"><?php echo htmlspecialchars($sname); ?></div>
                                                        <div style="font-size: 11px; color: var(--text-muted);">
                                                            Roll: <strong><?php echo htmlspecialchars($r->roll_no ?: 'N/A'); ?></strong> &bull; <?php echo htmlspecialchars($g_phone ?: 'No phone'); ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div style="font-weight: 700; color: var(--brand-dark); font-size: 13px;">
                                                    <?php echo htmlspecialchars($r->title ?: 'Monthly Tuition Fee'); ?>
                                                </div>
                                            </td>
                                            <td>
                                                <strong style="color: #dc2626; font-size: 14.5px;">
                                                    ৳<?php echo number_format(floatval($r->due_amount ?? 0), 2); ?>
                                                </strong>
                                            </td>
                                            <td>
                                                <div style="font-size: 12.5px; font-weight: 600; color: #334155;">
                                                    <?php echo !empty($r->due_date) ? date('d M, Y', strtotime($r->due_date)) : 'N/A'; ?>
                                                </div>
                                            </td>
                                            <td style="text-align: right; white-space: nowrap;">
                                                <button type="button" class="btn-remind-sms"
                                                    onclick='openReminderModal(<?php echo json_encode(array(
                                                        "student_id"   => $r->student_id,
                                                        "student_name" => $sname,
                                                        "invoice_no"   => $r->invoice_no,
                                                        "due_amount"   => $r->due_amount,
                                                        "phone"        => $g_phone
                                                    ), JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP); ?>)'>
                                                    <i class="fa-solid fa-comment-sms"></i> Send SMS
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>

<!-- Send Reminder Modal -->
<div id="reminderModal" class="custom-modal-backdrop">
    <div class="custom-modal-card">
        <div class="modal-header-bar">
            <h3><i class="fa-solid fa-paper-plane" style="color: #f59e0b;"></i> Send Fee Reminder SMS</h3>
            <button type="button" style="background: none; border: none; font-size: 20px; color: #94a3b8; cursor: pointer;" onclick="closeReminderModal()">&times;</button>
        </div>
        <form method="POST" action="<?php echo site_url('institution/accounting_fees_reminder'); ?>">
            <input type="hidden" name="student_id" id="modalStudentId">
            <input type="hidden" name="invoice_no" id="modalInvoiceNo">
            <input type="hidden" name="due_amount" id="modalDueAmount">
            <input type="hidden" name="student_name" id="modalStudentName">

            <div class="modal-content-form">
                <div class="form-group-modal">
                    <label>Recipient Student / Guardian</label>
                    <input type="text" id="modalDisplayStudent" class="form-control-modal" readonly style="background: #f8fafc; font-weight: 700; color: var(--brand-dark);">
                </div>
                <div class="form-group-modal">
                    <label>Invoice Number & Due Balance</label>
                    <input type="text" id="modalDisplayInfo" class="form-control-modal" readonly style="background: #f8fafc; color: #dc2626; font-weight: 700;">
                </div>
                <div class="form-group-modal">
                    <label for="modalContact">Guardian Mobile Number <span style="color: #ef4444;">*</span></label>
                    <input type="text" name="contact" id="modalContact" class="form-control-modal" value="" placeholder="e.g. 017XXXXXXXX" required>
                </div>
                <div class="form-group-modal">
                    <label>SMS Preview Text</label>
                    <textarea id="modalSmsPreview" class="form-control-modal" rows="3" readonly style="background: #f8fafc; font-size: 12px;"></textarea>
                    <div style="font-size: 11.5px; color: var(--text-muted); margin-top: 4px;">
                        Will be dispatched via SMS gateway and logged in delivery records.
                    </div>
                </div>
            </div>

            <div class="modal-footer-bar">
                <button type="button" class="btn-modal-cancel" onclick="closeReminderModal()">Cancel</button>
                <button type="submit" class="btn-modal-send">
                    <i class="fa-solid fa-paper-plane"></i> Send SMS Reminder
                </button>
            </div>
        </form>
    </div>
</div>

<script>
const REM_SMS_RATE = <?php echo json_encode(floatval($sms_rate ?? 0.5)); ?>;
const REM_SMS_BAL = <?php echo json_encode(intval($sms_balance ?? 0)); ?>;

function remToggleAll(checked) {
    document.querySelectorAll('.rem-chk').forEach(cb => cb.checked = checked);
    remUpdatePreview();
}

function remUpdatePreview() {
    let sel = 0, dup = 0;
    const phones = new Set();
    document.querySelectorAll('.rem-chk:checked').forEach(cb => {
        sel++;
        const p = cb.dataset.phone || '';
        if (p) {
            if (phones.has(p)) dup++;
            else phones.add(p);
        }
    });
    const uniq = phones.size;
    document.getElementById('remSelCnt').textContent = sel;
    document.getElementById('remUniqCnt').textContent = uniq;
    document.getElementById('remDupCnt').textContent = dup;
    document.getElementById('remEstCost').textContent = (uniq * REM_SMS_RATE).toFixed(2);
    document.getElementById('remBalWarn').style.display = (uniq > REM_SMS_BAL) ? 'inline' : 'none';
}

function openReminderModal(data) {
    document.getElementById('modalStudentId').value = data.student_id;
    document.getElementById('modalInvoiceNo').value = data.invoice_no;
    document.getElementById('modalDueAmount').value = data.due_amount;
    document.getElementById('modalStudentName').value = data.student_name;
    document.getElementById('modalContact').value = data.phone || '';

    document.getElementById('modalDisplayStudent').value = data.student_name + ' (ID: ' + data.student_id + ')';
    document.getElementById('modalDisplayInfo').value = 'Invoice #' + data.invoice_no + ' | Due Balance: ৳' + parseFloat(data.due_amount).toFixed(2);

    const preview = 'Dear Guardian, Fee of ৳' + parseFloat(data.due_amount).toFixed(2) + ' for Invoice ' + data.invoice_no + ' (' + data.student_name + ') is pending. Please clear promptly. - Accounts Dept';
    document.getElementById('modalSmsPreview').value = preview;

    document.getElementById('reminderModal').style.display = 'flex';
}

function closeReminderModal() {
    document.getElementById('reminderModal').style.display = 'none';
}

function filterReminderTable() {
    const q = document.getElementById('remSearchBox').value.toLowerCase();
    const rows = document.querySelectorAll('.rem-row-item');
    let visible = 0;

    rows.forEach(row => {
        const text = row.innerText.toLowerCase();
        if (text.includes(q)) {
            row.style.display = '';
            visible++;
        } else {
            row.style.display = 'none';
        }
    });

    document.getElementById('visibleRemCount').textContent = visible;
}

// Close on backdrop click
window.onclick = function(event) {
    const modal = document.getElementById('reminderModal');
    if (event.target === modal) {
        closeReminderModal();
    }
}
</script>

</body>
</html>
