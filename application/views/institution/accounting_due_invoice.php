<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Due & Overdue Fees Invoices', 'institution' => $institution)); ?>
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

        .kpi-icon-red    { background: #fee2e2; color: #dc2626; }
        .kpi-icon-amber  { background: #fef3c7; color: #d97706; }
        .kpi-icon-rose   { background: #ffe4e6; color: #e11d48; }
        .kpi-icon-blue   { background: #eff6ff; color: #2563eb; }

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
            background: linear-gradient(135deg, #fee2e2, #fecaca);
            color: #991b1b;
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

        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .status-pill.unpaid {
            background: #fee2e2;
            color: #dc2626;
        }

        .status-pill.partially_paid {
            background: #fef3c7;
            color: #b45309;
        }

        .overdue-tag {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 2px 7px;
            border-radius: 4px;
            font-size: 10.5px;
            font-weight: 800;
            background: #ffe4e6;
            color: #e11d48;
            margin-top: 3px;
        }

        .btn-act-quick {
            padding: 6px 13px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .btn-collect-act {
            background: linear-gradient(135deg, #10b981, #059669);
            color: #ffffff;
            border: none;
            box-shadow: 0 2px 6px rgba(16, 185, 129, 0.2);
        }

        .btn-collect-act:hover {
            transform: translateY(-1px);
            color: #ffffff;
            box-shadow: 0 4px 10px rgba(16, 185, 129, 0.3);
        }

        .btn-remind-act {
            background: #eff6ff;
            color: #2563eb;
            border: 1px solid #bfdbfe;
        }

        .btn-remind-act:hover {
            background: #dbeafe;
            color: #1d4ed8;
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
                        <i class="fa-solid fa-clock-rotate-left" style="color: #ef4444;"></i>
                        Outstanding Due & Overdue Invoices
                    </h1>
                    <p class="page-subtitle">Audit unpaid student balances, track overdue accounts past deadlines, and trigger batch SMS reminders</p>
                </div>
                <div class="header-actions">
                    <a href="<?php echo site_url('institution/accounting_fees_reminder'); ?>" class="btn-compose-primary">
                        <i class="fa-solid fa-bell"></i> Send Due Reminders
                    </a>
                    <a href="<?php echo site_url('institution/accounting_fees_invoice'); ?>" class="btn-action-outline">
                        <i class="fa-solid fa-receipt"></i> All Invoices & Payments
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
                $total_due_count = count($due_invoices ?? []);
                $total_due_amount = 0;
                $overdue_count = 0;
                $today = date('Y-m-d');

                foreach (($due_invoices ?? []) as $inv) {
                    $total_due_amount += floatval($inv->due_amount ?? 0);
                    if (!empty($inv->due_date) && $inv->due_date < $today) {
                        $overdue_count++;
                    }
                }
            ?>

            <!-- KPI Metric Cards -->
            <div class="kpi-row">
                <div class="kpi-card">
                    <div class="kpi-icon-wrap kpi-icon-red">
                        <i class="fa-solid fa-file-invoice"></i>
                    </div>
                    <div class="kpi-details">
                        <div class="kpi-label">Due Invoices Count</div>
                        <div class="kpi-val"><?php echo number_format($total_due_count); ?></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap kpi-icon-amber">
                        <i class="fa-solid fa-hand-holding-dollar"></i>
                    </div>
                    <div class="kpi-details">
                        <div class="kpi-label">Total Outstanding Due</div>
                        <div class="kpi-val">৳<?php echo number_format($total_due_amount, 2); ?></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap kpi-icon-rose">
                        <i class="fa-solid fa-calendar-xmark"></i>
                    </div>
                    <div class="kpi-details">
                        <div class="kpi-label">Overdue Past Due Date</div>
                        <div class="kpi-val"><?php echo number_format($overdue_count); ?></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap kpi-icon-blue">
                        <i class="fa-solid fa-bell"></i>
                    </div>
                    <div class="kpi-details">
                        <div class="kpi-label">Reminder Gateway</div>
                        <div class="kpi-val">Connected</div>
                    </div>
                </div>
            </div>

            <?php if (!empty($wa_links)): $wa_arr = json_decode($wa_links, true) ?: []; if (!empty($wa_arr)): ?>
                <div style="background:#f0fdf4; border:1px solid #86efac; border-radius:12px; padding:14px 18px; margin-bottom:20px;">
                    <div style="font-weight:800; color:#166534; font-size:13.5px; margin-bottom:8px;">
                        <i class="fa-brands fa-whatsapp"></i> Ready WhatsApp Reminder Links (<?php echo count($wa_arr); ?> unique phone(s), duplicates skipped):
                    </div>
                    <div style="display:flex; flex-wrap:wrap; gap:8px;">
                        <?php foreach ($wa_arr as $wl): ?>
                            <a href="<?php echo htmlspecialchars($wl['url']); ?>" target="_blank" style="background:#16a34a; color:#fff; padding:6px 12px; border-radius:8px; font-size:12px; font-weight:700; text-decoration:none; display:inline-flex; align-items:center; gap:6px;">
                                <i class="fa-brands fa-whatsapp"></i> <?php echo htmlspecialchars($wl['guardian'] . ' (' . $wl['phone'] . ') - ৳' . $wl['due']); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; endif; ?>

            <!-- Content Card -->
            <div class="content-card">
                <div class="card-header-bar">
                    <h2 class="card-header-title">
                        <i class="fa-solid fa-list-check" style="color: #f59e0b;"></i>
                        Due Fees — Grouped by Student (<?php echo count($grouped_due ?? []); ?> students, <?php echo count($due_invoices ?? []); ?> invoices)
                    </h2>
                    <div style="display: flex; gap: 8px; flex-wrap:wrap;">
                        <button type="button" id="btnViewGrouped" class="btn-compose-primary" style="padding:7px 14px; font-size:12.5px;" onclick="switchDueView('grouped')">
                            <i class="fa-solid fa-users"></i> Grouped by Student
                        </button>
                        <button type="button" id="btnViewRaw" class="btn-action-outline" style="padding:7px 14px; font-size:12.5px;" onclick="switchDueView('raw')">
                            <i class="fa-solid fa-list"></i> All Invoices
                        </button>
                    </div>
                </div>

                <!-- Bulk Reminder Form + Cost Preview (Deduplicated by Phone) -->
                <form method="POST" action="<?php echo site_url('institution/accounting_due_invoice'); ?>" id="dueBulkForm">
                    <input type="hidden" name="action" value="bulk_remind">
                    <input type="hidden" name="channel" id="dueBulkChannel" value="sms">

                    <div id="dueBulkBar" style="padding:12px 22px; background:#fffbeb; border-bottom:1px solid #fde68a; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px;">
                        <div style="font-size:12.5px; color:#78350f; font-weight:600;">
                            Selected: <strong id="dueSelCnt">0</strong> student(s) &bull;
                            Unique Phones: <strong id="dueUniqCnt" style="color:#059669;">0</strong>
                            (<span id="dueDupCnt">0</span> duplicate skipped) &bull;
                            Est. Cost: <strong>৳<span id="dueEstCost">0.00</span></strong> &bull;
                            SMS Balance: <strong style="color:<?php echo (($sms_balance ?? 0) > 0) ? '#166534' : '#dc2626'; ?>;"><?php echo intval($sms_balance ?? 0); ?></strong>
                        </div>
                        <div style="display:flex; gap:8px;">
                            <button type="submit" class="btn-compose-primary" style="padding:7px 14px; font-size:12px;" onclick="document.getElementById('dueBulkChannel').value='sms'; return confirm('Send bulk SMS reminder to ' + document.getElementById('dueUniqCnt').textContent + ' unique guardian phone(s)? Est. cost: ৳' + document.getElementById('dueEstCost').textContent);">
                                <i class="fa-solid fa-comment-sms"></i> Send Bulk SMS
                            </button>
                            <button type="submit" class="btn-act-quick" style="background:#16a34a; color:#fff; border:none;" onclick="document.getElementById('dueBulkChannel').value='whatsapp';">
                                <i class="fa-brands fa-whatsapp"></i> Bulk WhatsApp Links
                            </button>
                        </div>
                    </div>

                    <!-- Grouped by Student Table (Default View) -->
                    <div id="dueGroupedWrap" class="table-responsive-box">
                        <table class="custom-tbl">
                            <thead>
                                <tr>
                                    <th style="width:40px;"><input type="checkbox" id="dueChkAll" onchange="dueToggleAll(this.checked)"></th>
                                    <th>Student / Class</th>
                                    <th>Guardian &amp; Phone</th>
                                    <th>Due Bills</th>
                                    <th>Total Due (৳)</th>
                                    <th>Earliest Due</th>
                                    <th style="text-align:right;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($grouped_due)): ?>
                                    <tr><td colspan="7"><div class="empty-placeholder"><i class="fa-solid fa-circle-check"></i><h4>Zero Outstanding Dues!</h4></div></td></tr>
                                <?php else: foreach ($grouped_due as $g):
                                    $shared_cnt = ($g['phone_key'] !== '') ? intval($phone_counts[$g['phone_key']] ?? 1) : 0;
                                ?>
                                    <tr>
                                        <td><input type="checkbox" name="student_ids[]" value="<?php echo $g['student_id']; ?>" class="due-grp-chk" data-phone="<?php echo htmlspecialchars($g['phone_key']); ?>" onchange="dueUpdatePreview()"></td>
                                        <td>
                                            <div style="font-weight:700; color:var(--brand-dark);"><?php echo htmlspecialchars($g['student_name']); ?></div>
                                            <div style="font-size:11px; color:var(--text-muted);"><?php echo htmlspecialchars($g['class_name'] ?: 'N/A'); ?><?php echo $g['section_name'] ? ' - ' . htmlspecialchars($g['section_name']) : ''; ?> &bull; Roll: #<?php echo htmlspecialchars($g['roll_no'] ?: '-'); ?></div>
                                        </td>
                                        <td>
                                            <div style="font-weight:600; color:#334155;"><?php echo htmlspecialchars($g['guardian_name']); ?></div>
                                            <div style="font-size:11.5px; color:#64748b;">
                                                <?php echo htmlspecialchars($g['phone'] ?: 'No phone'); ?>
                                                <?php if ($shared_cnt > 1): ?>
                                                    <span style="background:#dbeafe; color:#1d4ed8; font-size:10px; font-weight:700; padding:1px 6px; border-radius:10px; margin-left:4px;">Shared (<?php echo $shared_cnt; ?>)</span>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td>
                                            <strong><?php echo $g['inv_count']; ?></strong> bill(s)
                                            <?php if ($g['overdue_count'] > 0): ?>
                                                <div class="overdue-tag"><?php echo $g['overdue_count']; ?> Overdue</div>
                                            <?php endif; ?>
                                        </td>
                                        <td><strong style="color:#dc2626; font-size:15px;">৳<?php echo number_format($g['total_due'], 2); ?></strong></td>
                                        <td style="font-size:12px;"><?php echo !empty($g['earliest_due']) ? date('d M, Y', strtotime($g['earliest_due'])) : '-'; ?></td>
                                        <td style="text-align:right; white-space:nowrap;">
                                            <a href="<?php echo site_url('institution/accounting_fees_invoice?q=' . urlencode($g['roll_no'] ?: $g['first_inv_no'])); ?>" class="btn-act-quick btn-collect-act"><i class="fa-solid fa-cash-register"></i> Collect All</a>
                                            <a href="<?php echo site_url('institution/accounting_invoice_print/' . $g['first_inv_id']); ?>" target="_blank" class="btn-act-quick" style="background:#fff; color:#1e40af; border:1px solid #bfdbfe;"><i class="fa-solid fa-print"></i></a>
                                        </td>
                                    </tr>
                                <?php endforeach; endif; ?>
                            </tbody>
                        </table>
                    </div>
                </form>

                <!-- Raw Invoices Wrap (Hidden by default) -->
                <div id="dueRawWrap" style="display:none;">
                <!-- Live Client Search Toolbar -->
                <div class="table-search-bar">
                    <div class="search-box-wrap">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" id="dueSearchBox" class="search-input-box" placeholder="Quick search invoice no, student name, roll, or fee title..." onkeyup="filterDueTable()">
                    </div>
                    <div style="font-size: 12px; color: var(--text-muted); font-weight: 600;">
                        Showing: <span id="visibleDueCount" style="color: var(--brand-dark); font-weight: 800;"><?php echo count($due_invoices ?? []); ?></span> due records
                    </div>
                </div>

                <div class="table-responsive-box">
                    <table class="custom-tbl" id="dueTable">
                        <thead>
                            <tr>
                                <th style="width: 15%;">Invoice #</th>
                                <th style="width: 23%;">Student Details</th>
                                <th style="width: 17%;">Fee Title</th>
                                <th style="width: 12%;">Net Bill (৳)</th>
                                <th style="width: 11%;">Paid (৳)</th>
                                <th style="width: 12%;">Due Balance (৳)</th>
                                <th style="width: 10%;">Due Date</th>
                                <th style="width: 10%;">Status</th>
                                <th style="width: 10%; text-align: right;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($due_invoices)): ?>
                                <tr>
                                    <td colspan="9">
                                        <div class="empty-placeholder">
                                            <i class="fa-solid fa-circle-check"></i>
                                            <h4 style="margin: 0 0 6px 0; font-size: 16px; color: #166534;">Zero Outstanding Dues!</h4>
                                            <p style="margin: 0; font-size: 13px;">All student fees across your institution branch have been cleared and reconciled.</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($due_invoices as $inv): 
                                    $sname = trim(($inv->first_name ?? '').' '.($inv->last_name ?? ''));
                                    if (empty($sname)) { $sname = 'Student #' . ($inv->student_id ?? 'N/A'); }
                                    $initial = strtoupper(substr($sname, 0, 1));
                                    $is_overdue = (!empty($inv->due_date) && $inv->due_date < $today);
                                    $net_total = floatval($inv->amount ?? 0) + floatval($inv->fine ?? 0) - floatval($inv->discount ?? 0);
                                ?>
                                    <tr class="due-row-item">
                                        <td>
                                            <span class="inv-badge-mono"><?php echo htmlspecialchars((string)($inv->invoice_no ?? '')); ?></span>
                                        </td>
                                        <td>
                                            <div class="student-meta-block">
                                                <div class="student-avatar"><?php echo $initial; ?></div>
                                                <div>
                                                    <div class="student-name-text"><?php echo htmlspecialchars($sname); ?></div>
                                                    <div style="font-size: 11px; color: var(--text-muted);">
                                                        Roll: <strong><?php echo htmlspecialchars($inv->roll_no ?: 'N/A'); ?></strong> &bull; ID: #<?php echo $inv->student_id; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div style="font-weight: 700; color: var(--brand-dark); font-size: 13px;">
                                                <?php echo htmlspecialchars($inv->title ?: 'Fee Invoice'); ?>
                                            </div>
                                            <div style="font-size: 11px; color: var(--text-muted);">
                                                <?php echo htmlspecialchars($inv->fee_type_name ?: 'General Fee'); ?>
                                            </div>
                                        </td>
                                        <td>
                                            <strong style="color: var(--brand-dark); font-size: 13px;">
                                                ৳<?php echo number_format($net_total, 2); ?>
                                            </strong>
                                        </td>
                                        <td>
                                            <span style="color: #16a34a; font-weight: 700; font-size: 13px;">
                                                ৳<?php echo number_format(floatval($inv->paid_amount ?? 0), 2); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <strong style="color: #dc2626; font-size: 14.5px;">
                                                ৳<?php echo number_format(floatval($inv->due_amount ?? 0), 2); ?>
                                            </strong>
                                        </td>
                                        <td>
                                            <div style="font-size: 12.5px; font-weight: 600; color: #334155;">
                                                <?php echo !empty($inv->due_date) ? date('d M, Y', strtotime($inv->due_date)) : 'N/A'; ?>
                                            </div>
                                            <?php if ($is_overdue): ?>
                                                <span class="overdue-tag">
                                                    <i class="fa-solid fa-triangle-exclamation"></i> Overdue
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($inv->status === 'partially_paid'): ?>
                                                <span class="status-pill partially_paid">
                                                    <i class="fa-solid fa-clock"></i> Partial
                                                </span>
                                            <?php else: ?>
                                                <span class="status-pill unpaid">
                                                    <i class="fa-solid fa-circle-xmark"></i> Unpaid
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="text-align: right; white-space: nowrap;">
                                            <a href="<?php echo site_url('institution/accounting_invoice_print/' . $inv->id); ?>" target="_blank" class="btn-act-quick" style="background: #ffffff; color: #1e40af; border: 1.5px solid #bfdbfe;" title="Print / Download PDF Voucher">
                                                <i class="fa-solid fa-print"></i> Voucher
                                            </a>
                                            <a href="<?php echo site_url('institution/accounting_fees_invoice?q=' . urlencode((string)($inv->invoice_no ?? ''))); ?>" class="btn-act-quick btn-collect-act" title="Collect Payment">
                                                <i class="fa-solid fa-cash-register"></i> Collect
                                            </a>
                                            <a href="<?php echo site_url('institution/accounting_fees_reminder'); ?>" class="btn-act-quick btn-remind-act" title="Send SMS Reminder">
                                                <i class="fa-solid fa-bell"></i> Remind
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                </div><!-- /dueRawWrap -->
            </div>

        </div>
    </div>
</div>

<script>
const DUE_SMS_RATE = <?php echo json_encode(floatval($sms_rate ?? 0.5)); ?>;

function switchDueView(mode) {
    const gWrap = document.getElementById('dueGroupedWrap');
    const rWrap = document.getElementById('dueRawWrap');
    const bBar  = document.getElementById('dueBulkBar');
    const btnG  = document.getElementById('btnViewGrouped');
    const btnR  = document.getElementById('btnViewRaw');
    if (mode === 'raw') {
        gWrap.style.display = 'none';
        bBar.style.display = 'none';
        rWrap.style.display = 'block';
        btnG.className = 'btn-action-outline';
        btnR.className = 'btn-compose-primary';
    } else {
        gWrap.style.display = 'block';
        bBar.style.display = 'flex';
        rWrap.style.display = 'none';
        btnG.className = 'btn-compose-primary';
        btnR.className = 'btn-action-outline';
    }
}

function dueToggleAll(checked) {
    document.querySelectorAll('.due-grp-chk').forEach(cb => cb.checked = checked);
    dueUpdatePreview();
}

function dueUpdatePreview() {
    let sel = 0;
    const phones = new Set();
    let dup = 0;
    document.querySelectorAll('.due-grp-chk:checked').forEach(cb => {
        sel++;
        const p = cb.dataset.phone || '';
        if (p) {
            if (phones.has(p)) dup++;
            else phones.add(p);
        }
    });
    const uniq = phones.size;
    document.getElementById('dueSelCnt').textContent = sel;
    document.getElementById('dueUniqCnt').textContent = uniq;
    document.getElementById('dueDupCnt').textContent = dup;
    document.getElementById('dueEstCost').textContent = (uniq * DUE_SMS_RATE).toFixed(2);
}

function filterDueTable() {
    const q = document.getElementById('dueSearchBox').value.toLowerCase();
    const rows = document.querySelectorAll('.due-row-item');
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

    document.getElementById('visibleDueCount').textContent = visible;
}
</script>

</body>
</html>
