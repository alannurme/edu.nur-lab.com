<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'SMS & Email Delivery Reports', 'institution' => $institution)); ?>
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
            text-decoration: none;
        }

        .btn-compose-primary:hover {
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
        .stat-icon-purple { background: #faf5ff; color: #9333ea; }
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

        .channel-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11.5px;
            font-weight: 700;
        }

        .pill-sms { background: #fffbeb; color: #d97706; border: 1px solid #fde68a; }
        .pill-email { background: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe; }

        .audience-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
            background: #f1f5f9;
            color: #475569;
            text-transform: uppercase;
            border: 1px solid #e2e8f0;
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

        .badge-sent, .badge-delivered { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
        .badge-failed { background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; }
        .badge-pending { background: #fef3c7; color: #b45309; border: 1px solid #fde68a; }

        .btn-action-delete {
            background: #fff1f2;
            color: #be123c;
            border: 1px solid #fecdd3;
            padding: 6px 10px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: all 0.2s;
        }

        .btn-action-delete:hover {
            background: #fecdd3;
            color: #9f1239;
            transform: translateY(-1px);
        }

        .btn-clear-history {
            background: #fff1f2;
            color: #be123c;
            border: 1px solid #fecdd3;
            padding: 9px 16px;
            border-radius: var(--radius-md);
            font-weight: 700;
            font-size: 13px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s ease;
        }

        .btn-clear-history:hover {
            background: #fecdd3;
            color: #9f1239;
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
            .btn-action-delete,
            .btn-clear-history,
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
                            <i class="fa-solid fa-clock-rotate-left" style="color: #f59e0b; font-size: 19px;"></i>
                        </span>
                        Communication Dispatch Logs & Reports
                    </h1>
                    <p class="page-subtitle">
                        Real-time delivery logs, SMS gateway responses & email dispatch trail for <strong><?php echo htmlspecialchars(!empty($institution->school_name) ? $institution->school_name : ($institution->branch_name ?: 'Branch')); ?></strong>
                    </p>
                </div>
                <div class="header-actions">
                    <button type="button" onclick="window.print()" class="btn-action-outline">
                        <i class="fa-solid fa-print"></i> Print Logs
                    </button>
                    <?php if (!empty($logs)): $del_all_cnt = isset($stats['total_logs']) ? intval($stats['total_logs']) : count($logs); ?>
                    <form method="POST" action="<?php echo site_url('institution/comm_reports'); ?>" style="display: inline; margin: 0;" onsubmit="var t = prompt('মোট <?php echo $del_all_cnt; ?> টি SMS/Email ডেলিভারি লগ স্থায়ীভাবে মুছে ফেলা হবে!\nএটি আর ফেরানো যাবে না।\nনিশ্চিত করতে DELETE লিখুন:'); return t !== null && t.trim().toUpperCase() === 'DELETE';">
                        <input type="hidden" name="action" value="delete_all">
                        <button type="submit" class="btn-clear-history">
                            <i class="fa-solid fa-trash-can"></i> Clear All Logs (<?php echo number_format($del_all_cnt); ?>)
                        </button>
                    </form>
                    <?php endif; ?>
                    <a href="<?php echo site_url('institution/comm_send'); ?>" class="btn-compose-primary">
                        <i class="fa-solid fa-paper-plane"></i> Compose New Message
                    </a>
                </div>
            </div>

            <?php
            $cur_page = isset($page) ? intval($page) : 1;
            $pp = isset($per_page) ? intval($per_page) : 50;
            $tot_pages = isset($total_pages) ? intval($total_pages) : 1;
            $total_logs = isset($stats['total_logs']) ? intval($stats['total_logs']) : count($logs);
            $sms_cnt = isset($stats['sms_cnt']) ? intval($stats['sms_cnt']) : 0;
            $email_cnt = isset($stats['email_cnt']) ? intval($stats['email_cnt']) : 0;
            $delivered_cnt = isset($stats['delivered_cnt']) ? intval($stats['delivered_cnt']) : 0;
            $range_start = $total_logs > 0 ? (($cur_page - 1) * $pp + 1) : 0;
            $range_end = $total_logs > 0 ? min($total_logs, ($cur_page - 1) * $pp + count($logs)) : 0;
            $qs_base = array();
            if (!empty($channel)) $qs_base['channel'] = $channel;
            if (!empty($status)) $qs_base['status'] = $status;
            if (!empty($search)) $qs_base['q'] = $search;
            ?>

            <!-- KPI Metric Cards Grid -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon stat-icon-blue">
                        <i class="fa-solid fa-chart-line"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo number_format($total_logs); ?></div>
                        <div class="stat-label">Total Dispatched</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-amber">
                        <i class="fa-solid fa-comment-sms"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo number_format($sms_cnt); ?></div>
                        <div class="stat-label">SMS Gateway</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-purple">
                        <i class="fa-solid fa-envelope"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo number_format($email_cnt); ?></div>
                        <div class="stat-label">Email Dispatches</div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-emerald">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo number_format($delivered_cnt); ?></div>
                        <div class="stat-label">Delivered Successfully</div>
                    </div>
                </div>
            </div>

            <!-- Filter Controls Panel -->
            <div class="filter-panel">
                <form class="filter-form" method="GET" action="<?php echo site_url('institution/comm_reports'); ?>">
                    <div>
                        <select name="channel" class="form-control-custom" style="min-width: 190px;">
                            <option value="">All Channels (SMS & Email)</option>
                            <option value="sms" <?php echo ($channel == 'sms') ? 'selected' : ''; ?>>SMS Gateway</option>
                            <option value="email" <?php echo ($channel == 'email') ? 'selected' : ''; ?>>Email Server</option>
                        </select>
                    </div>

                    <div>
                        <select name="status" class="form-control-custom" style="min-width: 160px;">
                            <option value="">All Statuses</option>
                            <option value="sent" <?php echo ($status == 'sent') ? 'selected' : ''; ?>>Sent</option>
                            <option value="delivered" <?php echo ($status == 'delivered') ? 'selected' : ''; ?>>Delivered</option>
                            <option value="failed" <?php echo ($status == 'failed') ? 'selected' : ''; ?>>Failed</option>
                        </select>
                    </div>

                    <div style="flex: 1; min-width: 240px;">
                        <input type="text" name="q" class="form-control-custom" style="width: 100%; box-sizing: border-box;" placeholder="Search recipient, phone, message content..." value="<?php echo htmlspecialchars($search); ?>">
                    </div>

                    <div>
                        <button type="submit" class="btn-filter">
                            <i class="fa-solid fa-magnifying-glass"></i> Filter Logs
                        </button>
                    </div>

                    <?php if (!empty($channel) || !empty($status) || !empty($search)): ?>
                        <div>
                            <a href="<?php echo site_url('institution/comm_reports'); ?>" style="font-size: 13px; color: #dc2626; text-decoration: none; font-weight: 700; padding: 6px 12px; background: #fee2e2; border-radius: 8px;">
                                <i class="fa-solid fa-xmark mr-1"></i> Reset
                            </a>
                        </div>
                    <?php endif; ?>
                </form>
            </div>

            <!-- Pending Credential Confirmations -->
            <?php if (!empty($pending_approvals)): ?>
                <div class="card-main" style="margin-bottom:20px; border:1px solid #fde68a;">
                    <div class="card-header-bar" style="background:#fffbeb;">
                        <h2 class="card-header-title" style="color:#92400e;">
                            <i class="fa-solid fa-shield-halved" style="color:#d97706;"></i>
                            Pending Credential Confirmations (<?php echo count($pending_approvals); ?>)
                        </h2>
                        <span style="font-size:12px; color:#92400e; font-weight:600;">Admin confirmation required before sending login credentials</span>
                    </div>
                    <div class="table-responsive">
                        <table class="custom-table">
                            <thead>
                                <tr>
                                    <th>Channel</th>
                                    <th>Recipient</th>
                                    <th>Message (Masked)</th>
                                    <th style="text-align:right;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($pending_approvals as $pq): ?>
                                    <tr>
                                        <td><span class="badge-status badge-pending"><?php echo strtoupper(htmlspecialchars($pq->channel)); ?></span></td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($pq->recipient_name); ?></strong>
                                            <div style="font-size:11.5px; color:#64748b;"><?php echo htmlspecialchars($pq->recipient_contact); ?></div>
                                        </td>
                                        <td style="font-size:12px; color:#475569;"><?php echo htmlspecialchars(substr((string)$pq->message_masked, 0, 110)); ?></td>
                                        <td style="text-align:right; white-space:nowrap;">
                                            <form method="POST" action="<?php echo site_url('institution/comm_reports'); ?>" style="display:inline;" onsubmit="return confirm('Confirm sending login credentials to <?php echo htmlspecialchars(addslashes($pq->recipient_contact)); ?>?');">
                                                <input type="hidden" name="action" value="confirm_queue">
                                                <input type="hidden" name="queue_id" value="<?php echo intval($pq->id); ?>">
                                                <button type="submit" class="btn-filter" style="padding:6px 12px; font-size:12px;"><i class="fa-solid fa-check"></i> Confirm &amp; Send</button>
                                            </form>
                                            <form method="POST" action="<?php echo site_url('institution/comm_reports'); ?>" style="display:inline; margin-left:4px;" onsubmit="return confirm('Cancel this pending credential message?');">
                                                <input type="hidden" name="action" value="cancel_queue">
                                                <input type="hidden" name="queue_id" value="<?php echo intval($pq->id); ?>">
                                                <button type="submit" class="btn-action-delete" style="padding:6px 10px; font-size:12px;">Cancel</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Failed SMS Retry Queue -->
            <?php if (!empty($retry_queue)): ?>
                <div id="retryQueueCard" class="card-main" style="margin-bottom:20px; border:1px solid #fecaca;">
                    <div class="card-header-bar" style="background:#fef2f2;">
                        <h2 class="card-header-title" style="color:#991b1b;">
                            <i class="fa-solid fa-rotate" style="color:#dc2626;"></i>
                            Failed SMS / Email Retry Queue (<?php echo count($retry_queue); ?>)
                        </h2>
                        <form method="POST" action="<?php echo site_url('institution/comm_reports'); ?>" style="margin:0;" onsubmit="return confirm('Process all queued retry items (deduplicated, max 3 retries each)?');">
                            <input type="hidden" name="action" value="process_retry_queue">
                            <button type="submit" class="btn-filter" style="background:#dc2626; padding:6px 14px; font-size:12px;"><i class="fa-solid fa-play"></i> Process Retry Queue</button>
                        </form>
                    </div>
                    <div class="table-responsive">
                        <table class="custom-table">
                            <thead>
                                <tr>
                                    <th>Channel</th>
                                    <th>Recipient</th>
                                    <th>Retries</th>
                                    <th>Last Error</th>
                                    <th style="text-align:right;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($retry_queue as $rq): ?>
                                    <tr>
                                        <td><span class="badge-status badge-failed"><?php echo strtoupper(htmlspecialchars($rq->channel)); ?></span></td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($rq->recipient_name); ?></strong>
                                            <div style="font-size:11.5px; color:#64748b;"><?php echo htmlspecialchars($rq->recipient_contact); ?></div>
                                        </td>
                                        <td><strong><?php echo intval($rq->retry_count); ?> / <?php echo intval($rq->max_retries); ?></strong></td>
                                        <td style="font-size:12px; color:#991b1b;"><?php echo htmlspecialchars((string)($rq->last_error ?: 'Queued')); ?></td>
                                        <td style="text-align:right; white-space:nowrap;">
                                            <?php if (intval($rq->retry_count) < intval($rq->max_retries)): ?>
                                                <form method="POST" action="<?php echo site_url('institution/comm_reports'); ?>" style="display:inline;">
                                                    <input type="hidden" name="action" value="retry_one">
                                                    <input type="hidden" name="queue_id" value="<?php echo intval($rq->id); ?>">
                                                    <button type="submit" class="btn-action-outline" style="padding:5px 10px; font-size:12px;"><i class="fa-solid fa-rotate"></i> Retry</button>
                                                </form>
                                            <?php endif; ?>
                                            <form method="POST" action="<?php echo site_url('institution/comm_reports'); ?>" style="display:inline; margin-left:4px;">
                                                <input type="hidden" name="action" value="cancel_queue">
                                                <input type="hidden" name="queue_id" value="<?php echo intval($rq->id); ?>">
                                                <button type="submit" class="btn-action-delete" style="padding:5px 10px; font-size:12px;">Cancel</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Communication Log Table Card -->
            <div class="card-main">
                <div class="card-header-bar">
                    <h2 class="card-header-title">
                        <i class="fa-solid fa-list-check text-amber-500"></i>
                        Dispatch Audit Register
                        <span style="font-size: 12px; font-weight: 700; color: #64748b; background: #f1f5f9; padding: 2px 8px; border-radius: 12px;">
                            Showing <?php echo $range_start; ?>–<?php echo $range_end; ?> of <?php echo number_format($total_logs); ?> Logs
                        </span>
                    </h2>

                    <div class="search-box-wrap">
                        <i class="fa-solid fa-search"></i>
                        <input type="text" id="liveSearchInput" class="search-box-input" placeholder="Quick search audit table..." onkeyup="filterCommTable()">
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="custom-table" id="commTable">
                        <thead>
                            <tr>
                                <th>Channel</th>
                                <th>Recipient Contact</th>
                                <th>Audience</th>
                                <th>Message / Subject</th>
                                <th>Parts</th>
                                <th>Dispatched At</th>
                                <th>Gateway Status</th>
                                <th style="text-align: right;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($logs)): ?>
                                <tr>
                                    <td colspan="8">
                                        <div class="empty-state">
                                            <i class="fa-solid fa-inbox"></i>
                                            <h4>No Communication Logs Found</h4>
                                            <p>No messages matching the filter criteria were found in the dispatch history.</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($logs as $l): ?>
                                    <tr class="log-row">
                                        <td>
                                            <?php if ($l->channel === 'sms'): ?>
                                                <span class="channel-pill pill-sms"><i class="fa-solid fa-comment-sms"></i> SMS</span>
                                            <?php else: ?>
                                                <span class="channel-pill pill-email"><i class="fa-solid fa-envelope"></i> Email</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div style="font-weight: 800; color: #0f172a; font-size: 13.5px;"><?php echo htmlspecialchars($l->recipient_name ?: 'Recipient'); ?></div>
                                            <div style="font-size: 11.5px; color: #64748b; font-family: monospace; margin-top: 1px;"><?php echo htmlspecialchars((string)($l->recipient_contact ?? '')); ?></div>
                                        </td>
                                        <td>
                                            <span class="audience-badge">
                                                <?php echo htmlspecialchars($l->recipient_type ?: 'General'); ?>
                                            </span>
                                        </td>
                                        <td style="max-width: 320px;">
                                            <?php if (!empty($l->subject)): ?>
                                                <div style="font-weight: 800; font-size: 12.5px; color: #0f172a; margin-bottom: 2px;"><?php echo htmlspecialchars((string)($l->subject ?? '')); ?></div>
                                            <?php endif; ?>
                                            <div style="font-size: 12px; color: #475569; line-height: 1.4;">
                                                <?php
                                                    $safe_msg = (string)($l->message ?? '');
                                                    $safe_msg = preg_replace('/\b(password|pass|pwd|pin)\s*([:=]\s*)([^\s,;|]+)/i', '$1$2********', $safe_msg);
                                                    $safe_msg = preg_replace('/\b(username|user\s*id|login\s*id|user)\s*([:=]\s*)([^\s,;|]+)/i', '$1$2***', $safe_msg);
                                                    echo htmlspecialchars(substr($safe_msg, 0, 95) . (strlen($safe_msg) > 95 ? '...' : ''));
                                                ?>
                                            </div>
                                        </td>
                                        <td>
                                            <strong style="color: #334155; font-size: 12.5px; background: #f8fafc; border: 1px solid #e2e8f0; padding: 3px 8px; border-radius: 6px;">
                                                <?php echo $l->sms_count ?: 1; ?>
                                            </strong>
                                        </td>
                                        <td style="font-size: 12px; color: #334155; font-weight: 600; white-space: nowrap;">
                                            <?php echo date('d M, Y h:i A', strtotime($l->sent_at)); ?>
                                        </td>
                                        <td>
                                            <?php if ($l->status === 'sent' || $l->status === 'delivered'): ?>
                                                <span class="badge-status badge-sent"><i class="fa-solid fa-circle-check"></i> <?php echo ucfirst((string)($l->status ?? '')); ?></span>
                                            <?php elseif ($l->status === 'failed'): ?>
                                                <span class="badge-status badge-failed"><i class="fa-solid fa-circle-xmark"></i> Failed</span>
                                            <?php else: ?>
                                                <span class="badge-status badge-pending"><i class="fa-solid fa-clock"></i> Pending</span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="text-align: right; white-space: nowrap;">
                                            <form method="POST" action="<?php echo site_url('institution/comm_reports'); ?>" style="display: inline; margin: 0;" onsubmit="return confirm('Delete this delivery log record? This cannot be undone.');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="log_id" value="<?php echo intval($l->id); ?>">
                                                <button type="submit" class="btn-action-delete" title="Delete Log">
                                                    <i class="fa-solid fa-trash-can"></i> Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <?php if ($tot_pages > 1): ?>
                    <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px; padding:14px 20px; border-top:1px solid #e2e8f0; background:#f8fafc;">
                        <span style="font-size:12.5px; color:#64748b; font-weight:600;">
                            Page <strong style="color:#0f172a;"><?php echo $cur_page; ?></strong> of <strong style="color:#0f172a;"><?php echo $tot_pages; ?></strong> (<?php echo number_format($total_logs); ?> total)
                        </span>
                        <div style="display:flex; align-items:center; gap:6px; flex-wrap:wrap;">
                            <?php if ($cur_page > 1): $qs_prev = http_build_query(array_merge($qs_base, array('page' => $cur_page - 1))); ?>
                                <a href="<?php echo site_url('institution/comm_reports') . '?' . $qs_prev; ?>" class="btn-action-outline" style="padding:6px 12px; font-size:12px;">&laquo; Prev</a>
                            <?php endif; ?>
                            <?php
                                $p_start = max(1, $cur_page - 2);
                                $p_end = min($tot_pages, $cur_page + 2);
                                for ($pi = $p_start; $pi <= $p_end; $pi++):
                                    $qs_p = http_build_query(array_merge($qs_base, array('page' => $pi)));
                                    $is_cur = ($pi === $cur_page);
                            ?>
                                <a href="<?php echo site_url('institution/comm_reports') . '?' . $qs_p; ?>" class="btn-action-outline" style="padding:6px 12px; font-size:12px;<?php echo $is_cur ? ' background:#f59e0b; color:#fff; border-color:#f59e0b;' : ''; ?>"><?php echo $pi; ?></a>
                            <?php endfor; ?>
                            <?php if ($cur_page < $tot_pages): $qs_next = http_build_query(array_merge($qs_base, array('page' => $cur_page + 1))); ?>
                                <a href="<?php echo site_url('institution/comm_reports') . '?' . $qs_next; ?>" class="btn-action-outline" style="padding:6px 12px; font-size:12px;">Next &raquo;</a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

        </main>
    </div>

    <script>
    // Live table search filter
    function filterCommTable() {
        const query = document.getElementById('liveSearchInput').value.toLowerCase();
        const rows = document.querySelectorAll('#commTable tbody tr.log-row');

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
</body>
</html>
