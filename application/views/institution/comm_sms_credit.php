<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'SMS Credit & Recharge Center', 'institution' => $institution)); ?>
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
            --color-emerald: #10b981;
            --color-blue: #3b82f6;
            --color-purple: #8b5cf6;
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
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 18px;
            background: #fff;
            border: 1px solid var(--border-soft);
            color: var(--text-heading);
            font-size: 13px;
            font-weight: 700;
            border-radius: var(--radius-md);
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
        }

        .btn-action-outline:hover {
            background: #f1f5f9;
            border-color: #cbd5e1;
            color: var(--brand-dark);
        }

        .btn-compose-primary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: #ffffff;
            font-size: 13.5px;
            font-weight: 700;
            border-radius: var(--radius-md);
            border: none;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.28);
            transition: all 0.2s ease;
            text-decoration: none;
        }

        .btn-compose-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(245, 158, 11, 0.38);
            color: #ffffff;
        }

        /* KPI Cards Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: var(--card-bg);
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-lg);
            padding: 20px 22px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: var(--shadow-card);
            transition: all 0.2s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-hover);
        }

        .stat-icon {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }

        .stat-icon-amber { background: #fffbeb; color: #d97706; border: 1px solid #fef3c7; }
        .stat-icon-emerald { background: #ecfdf5; color: #059669; border: 1px solid #d1fae5; }
        .stat-icon-blue { background: #eff6ff; color: #2563eb; border: 1px solid #dbeafe; }
        .stat-icon-purple { background: #faf5ff; color: #9333ea; border: 1px solid #f3e8ff; }

        .stat-value {
            font-size: 24px;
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

        .stat-badge {
            display: inline-block;
            font-size: 11px;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 12px;
            margin-top: 4px;
        }

        .stat-badge-success { background: #dcfce7; color: #15803d; }
        .stat-badge-warning { background: #fef9c3; color: #a16207; }
        .stat-badge-danger { background: #fee2e2; color: #b91c1c; }

        /* Section Headings */
        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
            flex-wrap: wrap;
            gap: 12px;
        }

        .section-title {
            font-size: 18px;
            font-weight: 800;
            color: var(--brand-dark);
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0;
        }

        /* Pricing Packages Grid */
        .packages-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .package-card {
            background: #ffffff;
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-lg);
            padding: 26px 22px;
            box-shadow: var(--shadow-card);
            transition: all 0.25s ease;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .package-card:hover {
            transform: translateY(-4px);
            border-color: #cbd5e1;
            box-shadow: 0 12px 30px -4px rgba(15, 23, 42, 0.1);
        }

        .package-card.popular {
            border: 2px solid #f59e0b;
            box-shadow: 0 8px 25px -3px rgba(245, 158, 11, 0.18);
        }

        .package-ribbon {
            position: absolute;
            top: -12px;
            right: 20px;
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: #ffffff;
            font-size: 11px;
            font-weight: 800;
            padding: 4px 12px;
            border-radius: 20px;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            box-shadow: 0 4px 10px rgba(245, 158, 11, 0.35);
        }

        .pkg-name {
            font-size: 17px;
            font-weight: 800;
            color: var(--brand-dark);
            margin: 0 0 6px 0;
        }

        .pkg-desc {
            font-size: 12.5px;
            color: var(--text-muted);
            margin-bottom: 18px;
            min-height: 36px;
            line-height: 1.4;
        }

        .pkg-price-wrap {
            margin-bottom: 18px;
            padding-bottom: 16px;
            border-bottom: 1px dashed var(--border-soft);
        }

        .pkg-price {
            font-size: 32px;
            font-weight: 800;
            color: #0f172a;
            display: flex;
            align-items: baseline;
            gap: 4px;
        }

        .pkg-price span.currency {
            font-size: 20px;
            color: #d97706;
            font-weight: 700;
        }

        .pkg-rate {
            font-size: 12px;
            color: var(--text-muted);
            margin-top: 4px;
            font-weight: 600;
        }

        .pkg-features {
            list-style: none;
            padding: 0;
            margin: 0 0 22px 0;
        }

        .pkg-features li {
            font-size: 13px;
            color: #334155;
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
        }

        .pkg-features li i {
            color: #10b981;
            font-size: 13px;
            flex-shrink: 0;
        }

        .btn-buy-pkg {
            width: 100%;
            padding: 11px;
            border-radius: var(--radius-md);
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.2s ease;
            text-align: center;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-buy-pkg-primary {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.25);
        }

        .btn-buy-pkg-primary:hover {
            box-shadow: 0 6px 16px rgba(245, 158, 11, 0.35);
            transform: translateY(-1px);
        }

        .btn-buy-pkg-outline {
            background: #f8fafc;
            color: var(--brand-dark);
            border: 1px solid var(--border-soft);
        }

        .btn-buy-pkg-outline:hover {
            background: #f1f5f9;
            border-color: #cbd5e1;
        }

        /* Custom Calculator Box */
        .calculator-card {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            border-radius: var(--radius-lg);
            padding: 26px 28px;
            color: #ffffff;
            margin-bottom: 30px;
            box-shadow: 0 10px 25px -3px rgba(15, 23, 42, 0.15);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 24px;
        }

        .calc-input-wrap {
            display: flex;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
        }

        .calc-input {
            width: 180px;
            padding: 10px 16px;
            background: #ffffff;
            border: 2px solid #cbd5e1;
            border-radius: var(--radius-md);
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
            outline: none;
        }

        .calc-price-display {
            font-size: 26px;
            font-weight: 800;
            color: #fde047;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        /* Table Card */
        .table-card {
            background: var(--card-bg);
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-card);
            overflow: hidden;
            margin-bottom: 40px;
        }

        .table-card-header {
            padding: 18px 24px;
            border-bottom: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 14px;
            background: #ffffff;
        }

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

        .badge-status {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
        }

        .badge-paid { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
        .badge-pending { background: #fef9c3; color: #a16207; border: 1px solid #fef08a; }

        /* Modal Styles */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(4px);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            padding: 20px;
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal-box {
            background: #ffffff;
            border-radius: var(--radius-lg);
            width: 100%;
            max-width: 580px;
            box-shadow: 0 20px 40px -10px rgba(15, 23, 42, 0.25);
            max-height: 90vh;
            overflow-y: auto;
            position: relative;
            animation: modalFadeIn 0.2s ease-out;
        }

        @keyframes modalFadeIn {
            from { opacity: 0; transform: scale(0.96); }
            to { opacity: 1; transform: scale(1); }
        }

        .modal-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .modal-title {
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
            border-radius: 8px;
            font-size: 14px;
            color: #64748b;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }

        .modal-close-btn:hover {
            background: #e2e8f0;
            color: #0f172a;
        }

        .modal-body {
            padding: 24px;
        }

        .payment-pill-btn {
            flex: 1;
            padding: 10px 14px;
            border-radius: var(--radius-md);
            border: 2px solid var(--border-soft);
            background: #f8fafc;
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.2s ease;
        }

        .payment-pill-btn.active {
            border-color: #f59e0b;
            background: #fffbeb;
            color: #b45309;
        }

        /* Invoice Preview Modal specific */
        .invoice-print-area {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 24px;
            font-family: inherit;
        }

        @media print {
            body * {
                visibility: hidden;
            }
            #invoicePrintArea, #invoicePrintArea * {
                visibility: visible;
            }
            #invoicePrintArea {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                border: none;
                padding: 0;
            }
            .no-print {
                display: none !important;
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
                        <span style="display: inline-flex; align-items: center; justify-content: center; width: 42px; height: 42px; border-radius: 12px; background: #fffbeb; border: 1px solid #fde68a;">
                            <i class="fa-solid fa-coins" style="color: #f59e0b; font-size: 20px;"></i>
                        </span>
                        SMS Credit & Recharge Center
                    </h1>
                    <p class="page-subtitle">
                        SMS credit balance, package purchases, validity checks, and full transaction history &bull; <strong><?php echo htmlspecialchars(!empty($institution->school_name) ? $institution->school_name : ($institution->branch_name ?: 'Branch')); ?></strong>
                    </p>
                </div>
                <div class="header-actions">
                    <button type="button" onclick="openRechargeModal('custom', 1000, <?php echo 1000 * floatval($admin_sms_rate ?? 0.50); ?>, <?php echo floatval($admin_sms_rate ?? 0.50); ?>, 180, 'Custom Pack')" class="btn-compose-primary">
                        <i class="fa-solid fa-plus-circle"></i> Recharge SMS
                    </button>
                    <a href="<?php echo site_url('institution/comm_send'); ?>" class="btn-action-outline">
                        <i class="fa-solid fa-paper-plane"></i> Send SMS
                    </a>
                </div>
            </div>

            <!-- KPI Metric Cards Grid -->
            <div class="stats-grid">
                <!-- Stat 1: Current SMS Balance -->
                <div class="stat-card">
                    <div class="stat-icon stat-icon-amber">
                        <i class="fa-solid fa-comment-sms"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo number_format($sms_balance); ?></div>
                        <div class="stat-label">Current SMS Balance</div>
                        <?php if ($sms_balance <= 0): ?>
                            <span class="stat-badge stat-badge-danger"><i class="fa-solid fa-circle-xmark"></i> Out of Credits</span>
                        <?php elseif ($sms_balance < 100): ?>
                            <span class="stat-badge stat-badge-warning"><i class="fa-solid fa-triangle-exclamation"></i> Low Balance</span>
                        <?php else: ?>
                            <span class="stat-badge stat-badge-success"><i class="fa-solid fa-circle-check"></i> Sufficient Balance</span>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Stat 2: Expiry Date & Remaining Days -->
                <div class="stat-card">
                    <div class="stat-icon stat-icon-emerald">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>
                    <div>
                        <div class="stat-value" style="font-size: 19px;">
                            <?php echo !empty($sms_expiry_date) ? date('d M, Y', strtotime($sms_expiry_date)) : 'N/A'; ?>
                        </div>
                        <div class="stat-label">Expiry Date</div>
                        <?php if (empty($sms_expiry_date)): ?>
                            <span class="stat-badge stat-badge-warning">No Expiry Set</span>
                        <?php elseif ($is_expired): ?>
                            <span class="stat-badge stat-badge-danger"><i class="fa-solid fa-clock"></i> Expired!</span>
                        <?php else: ?>
                            <span class="stat-badge stat-badge-success"><i class="fa-solid fa-hourglass-half"></i> <?php echo $days_remaining; ?> Days Left</span>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Stat 3: Total Sent SMS -->
                <div class="stat-card">
                    <div class="stat-icon stat-icon-blue">
                        <i class="fa-solid fa-paper-plane"></i>
                    </div>
                    <div>
                        <div class="stat-value"><?php echo number_format($total_sent_sms); ?></div>
                        <div class="stat-label">Total Sent SMS</div>
                        <span class="stat-badge stat-badge-success"><i class="fa-solid fa-check-double"></i> Delivered</span>
                    </div>
                </div>

                <!-- Stat 4: Total Purchased SMS & Amount -->
                <div class="stat-card">
                    <div class="stat-icon stat-icon-purple">
                        <i class="fa-solid fa-receipt"></i>
                    </div>
                    <div>
                        <div class="stat-value">৳<?php echo number_format($total_spent, 2); ?></div>
                        <div class="stat-label">Total Recharged Amount</div>
                        <span style="font-size: 12px; color: var(--text-muted); font-weight: 600;">(Total <?php echo number_format($total_purchased_sms); ?> SMS purchased)</span>
                    </div>
                </div>
            </div>

            <!-- Custom Quantity Live Calculator -->
            <div class="calculator-card">
                <div>
                    <h3 style="font-size: 18px; font-weight: 800; margin: 0 0 6px 0; display: flex; align-items: center; gap: 8px;">
                        <i class="fa-solid fa-calculator" style="color: #fde047;"></i> Custom SMS Recharge Calculator
                    </h3>
                    <p style="font-size: 13px; color: #94a3b8; margin: 0;">
                        Recharge any amount of SMS as per institution requirements (Admin rate: <strong style="color: #fde047;">৳<?php echo number_format(floatval($admin_sms_rate ?? 0.50), 2); ?></strong> / SMS).
                    </p>
                </div>
                <div class="calc-input-wrap">
                    <div>
                        <label style="display: block; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; color: #cbd5e1; margin-bottom: 4px; font-weight: 700;">Enter SMS Quantity</label>
                        <input type="number" id="customSmsInput" class="calc-input" value="1000" min="100" step="100" oninput="updateCalculator()">
                    </div>
                    <div>
                        <label style="display: block; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; color: #cbd5e1; margin-bottom: 4px; font-weight: 700;">Total Price (৳)</label>
                        <div class="calc-price-display" id="calcPriceDisplay">
                            ৳<?php echo number_format(1000 * floatval($admin_sms_rate ?? 0.50), 2); ?>
                        </div>
                    </div>
                    <div style="padding-top: 18px;">
                        <button type="button" onclick="buyCustomCalculated()" class="btn-compose-primary" style="padding: 10px 22px; font-size: 13.5px;">
                            <i class="fa-solid fa-cart-shopping"></i> Recharge Now
                        </button>
                    </div>
                </div>
            </div>

            <!-- Purchase History (Kenar History) Table Section -->
            <div class="table-card">
                <div class="table-card-header">
                    <div>
                        <h3 style="font-size: 16px; font-weight: 800; color: var(--brand-dark); margin: 0; display: flex; align-items: center; gap: 10px;">
                            <i class="fa-solid fa-clock-rotate-left" style="color: #f59e0b;"></i>
                            Purchase & Recharge History
                        </h3>
                        <p style="font-size: 12.5px; color: var(--text-muted); margin: 2px 0 0 0;">
                            Verified records of all SMS recharge and payment transactions for your institution.
                        </p>
                    </div>
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <div style="position: relative;">
                            <input type="text" id="historySearchInput" onkeyup="filterHistoryTable()" placeholder="Search Invoice / TrxID..." style="padding: 7px 12px 7px 32px; border: 1px solid var(--border-soft); border-radius: 8px; font-size: 13px; outline: none; width: 200px;">
                            <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 10px; top: 10px; color: #94a3b8; font-size: 12px;"></i>
                        </div>
                        <button type="button" onclick="window.print()" class="btn-action-outline" style="padding: 7px 14px;">
                            <i class="fa-solid fa-print"></i> Print
                        </button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="custom-table" id="historyTable">
                        <thead>
                            <tr>
                                <th>Purchase Date</th>
                                <th>Invoice No</th>
                                <th>Package</th>
                                <th style="text-align: right;">SMS Quantity</th>
                                <th style="text-align: right;">Rate / SMS</th>
                                <th style="text-align: right;">Total Amount</th>
                                <th>Payment Method & TrxID</th>
                                <th>Validity</th>
                                <th>Status</th>
                                <th style="text-align: center;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($purchases)): ?>
                                <tr>
                                    <td colspan="10" style="text-align: center; padding: 40px; color: var(--text-muted);">
                                        <i class="fa-solid fa-receipt" style="font-size: 32px; color: #cbd5e1; margin-bottom: 10px; display: block;"></i>
                                        No SMS recharge history yet. Select a package above to complete your first recharge!
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($purchases as $p): ?>
                                    <tr class="history-row">
                                        <td style="white-space: nowrap;">
                                            <div style="font-weight: 700; color: #0f172a;"><?php echo date('d M, Y', strtotime($p->created_at)); ?></div>
                                            <div style="font-size: 11.5px; color: #64748b;"><?php echo date('h:i A', strtotime($p->created_at)); ?></div>
                                        </td>
                                        <td>
                                            <strong style="font-family: monospace; color: #d97706; background: #fffbeb; padding: 3px 8px; border-radius: 6px; border: 1px solid #fef3c7;">
                                                <?php echo htmlspecialchars((string)($p->invoice_no ?? '')); ?>
                                            </strong>
                                        </td>
                                        <td>
                                            <div style="font-weight: 700; color: #1e293b;"><?php echo htmlspecialchars((string)($p->package_name ?? '')); ?></div>
                                            <div style="font-size: 11.5px; color: #64748b;">Buyer: <?php echo htmlspecialchars($p->purchased_by ?: 'Admin'); ?></div>
                                        </td>
                                        <td style="text-align: right; font-weight: 800; color: #0f172a;">
                                            +<?php echo number_format(floatval($p->sms_quantity ?? 0)); ?>
                                        </td>
                                        <td style="text-align: right; color: #475569;">
                                            ৳<?php echo number_format(floatval($p->rate_per_sms ?? 0), 2); ?>
                                        </td>
                                        <td style="text-align: right; font-weight: 800; color: #059669;">
                                            ৳<?php echo number_format(floatval($p->total_price ?? 0), 2); ?>
                                        </td>
                                        <td>
                                            <div style="font-weight: 700; display: flex; align-items: center; gap: 5px;">
                                                <i class="fa-solid fa-credit-card" style="color: #64748b; font-size: 12px;"></i>
                                                <?php echo htmlspecialchars((string)($p->payment_method ?? '')); ?>
                                            </div>
                                            <div style="font-size: 11.5px; font-family: monospace; color: #64748b;">
                                                Trx: <?php echo htmlspecialchars((string)($p->transaction_id ?? '')); ?>
                                            </div>
                                        </td>
                                        <td>
                                             <?php
                                                 $p_val_days = intval($p->validity_days ?? 0);
                                                 $p_exp_ts = !empty($p->expiry_date) ? strtotime($p->expiry_date . ' 23:59:59') : false;
                                                 $p_cre_ts = !empty($p->created_at) ? strtotime($p->created_at) : time();
                                                 $p_actual_days = ($p_exp_ts && $p_cre_ts) ? max(0, intval(round(($p_exp_ts - $p_cre_ts) / 86400))) : $p_val_days;
                                                 $p_left_days = $p_exp_ts ? intval(ceil(($p_exp_ts - time()) / 86400)) : null;
                                                 $p_mismatch = ($p_val_days > 0 && abs($p_actual_days - $p_val_days) > 5);
                                             ?>
                                             <div style="font-weight: 700; color: #334155;">
                                                 <?php echo $p_actual_days; ?> Days
                                                 <?php if ($p_mismatch): ?>
                                                     <span style="font-size:10px; background:#fef3c7; color:#92400e; padding:1px 6px; border-radius:8px; margin-left:4px;" title="Recorded validity was <?php echo $p_val_days; ?> days, calculated expiry is <?php echo $p_actual_days; ?> days">Pkg: <?php echo $p_val_days; ?>d</span>
                                                 <?php endif; ?>
                                             </div>
                                             <div style="font-size: 11.5px; color: #64748b;">
                                                 Exp: <?php echo $p_exp_ts ? date('d M, Y', $p_exp_ts) : 'N/A'; ?>
                                                 <?php if ($p_left_days !== null): ?>
                                                     (<?php echo $p_left_days >= 0 ? ($p_left_days . 'd left') : 'Expired'; ?>)
                                                 <?php endif; ?>
                                             </div>
                                         </td>
                                         <td>
                                             <span class="badge-status badge-paid">
                                                 <i class="fa-solid fa-circle-check"></i> Paid
                                             </span>
                                         </td>
                                         <td style="text-align: center;">
                                             <button type="button" 
                                                     onclick='viewInvoice(<?php echo json_encode($p, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP); ?>)' 
                                                     class="btn-action-outline" 
                                                     style="padding: 5px 10px; font-size: 12px;">
                                                 <i class="fa-solid fa-file-invoice"></i> Invoice
                                             </button>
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

     <!-- Recharge / Buy SMS Modal -->
     <div class="modal-overlay" id="rechargeModal">
         <div class="modal-box" style="max-width: 540px;">
             <div class="modal-header">
                 <h3 class="modal-title">
                     <span style="display: inline-flex; align-items: center; justify-content: center; width: 34px; height: 34px; border-radius: 8px; background: #fffbeb; color: #f59e0b;">
                         <i class="fa-solid fa-bolt"></i>
                     </span>
                     Online SMS Recharge (Auto Payment Gateway)
                 </h3>
                 <button type="button" class="modal-close-btn" onclick="closeRechargeModal()">
                     <i class="fa-solid fa-xmark"></i>
                 </button>
             </div>

             <form action="<?php echo site_url('institution/comm_sms_recharge_gateway'); ?>" method="POST" id="rechargeForm">
                 <div class="modal-body">
                     <!-- Selected Plan Summary Card -->
                     <div style="background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%); border: 1px solid #fde68a; border-radius: 14px; padding: 18px; margin-bottom: 20px; box-shadow: inset 0 1px 2px rgba(254, 243, 199, 0.5);">
                         <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                             <span style="font-size: 13.5px; font-weight: 800; color: #92400e; display: flex; align-items: center; gap: 6px;" id="modalPackageTitle">
                                 <i class="fa-solid fa-calculator"></i> SMS Recharge Summary
                             </span>
                             <span style="font-size: 22px; font-weight: 800; color: #b45309;" id="modalTotalPrice">৳<?php echo number_format(1000 * floatval($admin_sms_rate ?? 0.50), 2); ?></span>
                         </div>
                         <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                             <span style="background: rgba(255, 255, 255, 0.7); border: 1px solid #fde68a; font-size: 12px; font-weight: 700; color: #78350f; padding: 4px 10px; border-radius: 20px;">
                                 <i class="fa-solid fa-comment-sms"></i> <strong id="modalSmsQty">1,000</strong> SMS
                             </span>
                             <span style="background: rgba(255, 255, 255, 0.7); border: 1px solid #fde68a; font-size: 12px; font-weight: 700; color: #78350f; padding: 4px 10px; border-radius: 20px;">
                                 <i class="fa-solid fa-tag"></i> ৳<strong id="modalRate"><?php echo number_format(floatval($admin_sms_rate ?? 0.50), 2); ?></strong> / SMS
                             </span>
                             <span style="background: rgba(255, 255, 255, 0.7); border: 1px solid #fde68a; font-size: 12px; font-weight: 700; color: #78350f; padding: 4px 10px; border-radius: 20px;">
                                 <i class="fa-solid fa-calendar-check"></i> Validity: <strong id="modalValidity">180</strong> Days
                             </span>
                         </div>
                     </div>

                     <!-- Custom SMS Input -->
                     <div id="modalCustomQtyWrap" style="display: block; margin-bottom: 18px;">
                         <label style="display: block; font-size: 13px; font-weight: 700; color: #1e293b; margin-bottom: 6px;">
                             Select SMS Quantity (Minimum 100):
                         </label>
                         <input type="number" name="sms_quantity" id="modalCustomSmsInput" class="calc-input" style="width: 100%; font-size: 15px; font-weight: 700; padding: 10px 14px;" min="100" step="100" value="1000" oninput="modalRecalcCustom()">
                         <div style="display: flex; gap: 6px; margin-top: 8px;">
                             <button type="button" class="btn-action-outline" style="padding: 3px 9px; font-size: 11.5px;" onclick="setModalQty(500)">500 SMS</button>
                             <button type="button" class="btn-action-outline" style="padding: 3px 9px; font-size: 11.5px;" onclick="setModalQty(1000)">1,000 SMS</button>
                             <button type="button" class="btn-action-outline" style="padding: 3px 9px; font-size: 11.5px;" onclick="setModalQty(2000)">2,000 SMS</button>
                             <button type="button" class="btn-action-outline" style="padding: 3px 9px; font-size: 11.5px;" onclick="setModalQty(5000)">5,000 SMS</button>
                         </div>
                     </div>

                     <!-- Supported Gateway Channels -->
                     <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 15px 16px; margin-bottom: 22px;">
                         <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px; flex-wrap: wrap; gap: 8px;">
                             <span style="font-size: 12.5px; font-weight: 700; color: #1e293b; display: flex; align-items: center; gap: 6px;">
                                 <i class="fa-solid fa-shield-halved" style="color: #10b981;"></i> Secure Online Payment Gateway
                             </span>
                             <span style="font-size: 11px; font-weight: 700; color: #0284c7; background: #e0f2fe; padding: 2px 8px; border-radius: 10px;">
                                 <i class="fa-solid fa-bolt"></i> Instant Auto Credit
                             </span>
                         </div>
                         <div style="display: flex; flex-wrap: wrap; gap: 7px; margin-bottom: 10px;">
                             <span style="background: #fdf2f8; color: #db2777; border: 1px solid #fbcfe8; font-weight: 700; font-size: 11.5px; padding: 4px 10px; border-radius: 16px; display: inline-flex; align-items: center; gap: 5px;">
                                 <i class="fa-solid fa-mobile-screen-button"></i> bKash
                             </span>
                             <span style="background: #fff7ed; color: #ea580c; border: 1px solid #ffedd5; font-weight: 700; font-size: 11.5px; padding: 4px 10px; border-radius: 16px; display: inline-flex; align-items: center; gap: 5px;">
                                 <i class="fa-solid fa-money-bill-wave"></i> Nagad
                             </span>
                             <span style="background: #faf5ff; color: #9333ea; border: 1px solid #f3e8ff; font-weight: 700; font-size: 11.5px; padding: 4px 10px; border-radius: 16px; display: inline-flex; align-items: center; gap: 5px;">
                                 <i class="fa-solid fa-wallet"></i> Rocket
                             </span>
                             <span style="background: #eff6ff; color: #2563eb; border: 1px solid #dbeafe; font-weight: 700; font-size: 11.5px; padding: 4px 10px; border-radius: 16px; display: inline-flex; align-items: center; gap: 5px;">
                                 <i class="fa-solid fa-credit-card"></i> Visa / Mastercard
                             </span>
                             <span style="background: #ecfdf5; color: #059669; border: 1px solid #d1fae5; font-weight: 700; font-size: 11.5px; padding: 4px 10px; border-radius: 16px; display: inline-flex; align-items: center; gap: 5px;">
                                 <i class="fa-solid fa-building-columns"></i> Internet Banking
                             </span>
                         </div>
                         <p style="font-size: 11.5px; color: #64748b; margin: 0; line-height: 1.5;">
                             <i class="fa-solid fa-circle-info" style="color: #3b82f6;"></i> Upon successful payment, SMS credits will be credited instantly and an invoice will be generated automatically. No manual TrxID submission needed.
                         </p>
                     </div>

                     <div style="display: flex; gap: 12px; justify-content: flex-end;">
                         <button type="button" class="btn-action-outline" onclick="closeRechargeModal()">Cancel</button>
                         <button type="submit" id="btnGatewaySubmit" class="btn-compose-primary" style="padding: 12px 26px; font-size: 14px; background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); border: none; box-shadow: 0 4px 14px rgba(245, 158, 11, 0.35);">
                             <i class="fa-solid fa-lock"></i> Pay Online (<span id="modalBtnTotal">৳<?php echo number_format(1000 * floatval($admin_sms_rate ?? 0.50), 2); ?></span>) ➜
                         </button>
                     </div>
                 </div>
             </form>
         </div>
     </div>

     <!-- Invoice Receipt Modal -->
     <div class="modal-overlay" id="invoiceModal">
         <div class="modal-box" style="max-width: 650px;">
             <div class="modal-header">
                 <h3 class="modal-title">
                     <i class="fa-solid fa-file-invoice" style="color: #f59e0b;"></i> SMS Recharge Invoice
                </h3>
                <button type="button" class="modal-close-btn" onclick="closeInvoiceModal()">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <div class="modal-body">
                <!-- Printable Receipt -->
                <div class="invoice-print-area" id="invoicePrintArea">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #f1f5f9; padding-bottom: 16px; margin-bottom: 16px;">
                        <div>
                            <h2 style="font-size: 18px; font-weight: 800; color: #0f172a; margin: 0;">
                                <?php echo htmlspecialchars(!empty($institution->school_name) ? $institution->school_name : ($institution->branch_name ?: 'Edu Campus Portal')); ?>
                            </h2>
                            <p style="font-size: 12px; color: #64748b; margin: 4px 0 0 0;">
                                Official SMS Credit Billing Receipt
                            </p>
                        </div>
                        <div style="text-align: right;">
                            <div style="font-size: 11px; text-transform: uppercase; color: #94a3b8; font-weight: 700;">INVOICE NO</div>
                            <div style="font-family: monospace; font-size: 14px; font-weight: 800; color: #d97706;" id="invModalNo">SMS-INV-202610-001</div>
                            <div style="font-size: 12px; color: #64748b; margin-top: 2px;" id="invModalDate">12 Oct, 2026</div>
                        </div>
                    </div>

                    <table style="width: 100%; border-collapse: collapse; margin-bottom: 18px;">
                        <thead>
                            <tr style="background: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                                <th style="padding: 10px; text-align: left; font-size: 12px; font-weight: 700; color: #475569;">Description</th>
                                <th style="padding: 10px; text-align: right; font-size: 12px; font-weight: 700; color: #475569;">SMS Quantity</th>
                                <th style="padding: 10px; text-align: right; font-size: 12px; font-weight: 700; color: #475569;">Rate</th>
                                <th style="padding: 10px; text-align: right; font-size: 12px; font-weight: 700; color: #475569;">Total (৳)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                <td style="padding: 12px 10px;">
                                    <div style="font-weight: 700; color: #0f172a;" id="invModalPkgName">Standard Pack</div>
                                    <div style="font-size: 11.5px; color: #64748b;" id="invModalValidityText">Validity: 180 Days</div>
                                </td>
                                <td style="padding: 12px 10px; text-align: right; font-weight: 700;" id="invModalSmsQty">2,000</td>
                                <td style="padding: 12px 10px; text-align: right;" id="invModalRate">৳0.45</td>
                                <td style="padding: 12px 10px; text-align: right; font-weight: 800; color: #059669;" id="invModalAmount">৳900.00</td>
                            </tr>
                        </tbody>
                    </table>

                    <div style="background: #f8fafc; border-radius: 8px; padding: 12px 16px; margin-bottom: 16px; font-size: 12.5px;">
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                            <div><strong>Payment Method:</strong> <span id="invModalMethod">bKash</span></div>
                            <div><strong>Transaction ID:</strong> <span style="font-family: monospace; font-weight: 700;" id="invModalTrx">BK9824X8910</span></div>
                            <div><strong>Payment Status:</strong> <span style="color: #15803d; font-weight: 700;">PAID & VERIFIED</span></div>
                            <div><strong>Expiry Date:</strong> <span id="invModalExpDate">12 Oct, 2027</span></div>
                        </div>
                    </div>

                    <div style="text-align: center; font-size: 11.5px; color: #94a3b8;">
                        This is a computer-generated invoice receipt. Thank you for choosing our Smart Education Platform.
                    </div>
                </div>

                <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 18px;" class="no-print">
                    <button type="button" class="btn-action-outline" onclick="closeInvoiceModal()">Close</button>
                    <button type="button" class="btn-compose-primary" onclick="printInvoiceArea()">
                        <i class="fa-solid fa-print"></i> Print Invoice
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script>
    const adminSmsRate = <?php echo json_encode(floatval($admin_sms_rate ?? 0.50), JSON_HEX_TAG | JSON_HEX_AMP); ?>;

    // Live Calculator
    function updateCalculator() {
        const qty = parseInt(document.getElementById('customSmsInput').value) || 0;
        const rate = adminSmsRate;
        const total = (qty * rate).toFixed(2);
        document.getElementById('calcPriceDisplay').innerText = '৳' + Number(total).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function buyCustomCalculated() {
        const qty = parseInt(document.getElementById('customSmsInput').value) || 0;
        if (qty < 100) {
            alert('Minimum 100 SMS required to purchase.');
            return;
        }
        const rate = adminSmsRate;
        const total = (qty * rate).toFixed(2);
        const validity = (qty >= 2000) ? 365 : 180;
        openRechargeModal('custom', qty, total, rate, validity, 'Custom Package (' + qty + ' SMS)');
    }

    function setModalQty(qty) {
        const input = document.getElementById('modalCustomSmsInput');
        if (input) {
            input.value = qty;
            modalRecalcCustom();
        }
    }

    // Modal Control
    function openRechargeModal(pkgId, qty, price, rate, validity, name) {
        if (!qty || qty < 100) {
            qty = parseInt(document.getElementById('customSmsInput') ? document.getElementById('customSmsInput').value : 1000) || 1000;
        }
        const input = document.getElementById('modalCustomSmsInput');
        if (input) {
            input.value = qty;
        }
        modalRecalcCustom();
        document.getElementById('rechargeModal').classList.add('active');
    }

    function modalRecalcCustom() {
        const input = document.getElementById('modalCustomSmsInput');
        const qty = parseInt(input ? input.value : 1000) || 0;
        const rate = adminSmsRate;
        const total = (qty * rate).toFixed(2);
        const validity = (qty >= 2000) ? 365 : 180;

        const elTitle = document.getElementById('modalPackageTitle');
        const elPrice = document.getElementById('modalTotalPrice');
        const elQty = document.getElementById('modalSmsQty');
        const elRate = document.getElementById('modalRate');
        const elVal = document.getElementById('modalValidity');
        const elBtn = document.getElementById('modalBtnTotal');

        if (elTitle) elTitle.innerHTML = '<i class="fa-solid fa-calculator"></i> SMS Recharge (' + Number(qty).toLocaleString() + ' SMS)';
        if (elPrice) elPrice.innerText = '৳' + Number(total).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        if (elQty) elQty.innerText = Number(qty).toLocaleString();
        if (elRate) elRate.innerText = Number(rate).toFixed(2);
        if (elVal) elVal.innerText = validity;
        if (elBtn) elBtn.innerText = '৳' + Number(total).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function closeRechargeModal() {
        document.getElementById('rechargeModal').classList.remove('active');
    }

    // Handle form submit loading state
    document.addEventListener('DOMContentLoaded', function() {
        const f = document.getElementById('rechargeForm');
        if (f) {
            f.addEventListener('submit', function() {
                const btn = document.getElementById('btnGatewaySubmit');
                if (btn) {
                    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Redirecting to payment gateway...';
                    btn.style.opacity = '0.75';
                    btn.style.pointerEvents = 'none';
                }
            });
        }
    });

    // View Invoice Receipt
    function viewInvoice(item) {
        document.getElementById('invModalNo').innerText = item.invoice_no;
        const d = new Date(item.created_at);
        document.getElementById('invModalDate').innerText = d.toLocaleDateString('en-GB', { day: 'numeric', month: 'short', year: 'numeric' });
        document.getElementById('invModalPkgName').innerText = item.package_name;
        document.getElementById('invModalValidityText').innerText = 'Validity: ' + item.validity_days + ' Days';
        document.getElementById('invModalSmsQty').innerText = Number(item.sms_quantity).toLocaleString();
        document.getElementById('invModalRate').innerText = '৳' + Number(item.rate_per_sms).toFixed(2);
        document.getElementById('invModalAmount').innerText = '৳' + Number(item.total_price).toFixed(2);
        document.getElementById('invModalMethod').innerText = item.payment_method;
        document.getElementById('invModalTrx').innerText = item.transaction_id;
        const exp = new Date(item.expiry_date);
        document.getElementById('invModalExpDate').innerText = exp.toLocaleDateString('en-GB', { day: 'numeric', month: 'short', year: 'numeric' });

        document.getElementById('invoiceModal').classList.add('active');
    }

    function closeInvoiceModal() {
        document.getElementById('invoiceModal').classList.remove('active');
    }

    function printInvoiceArea() {
        window.print();
    }

    // Filter History Table
    function filterHistoryTable() {
        const query = document.getElementById('historySearchInput').value.toLowerCase();
        const rows = document.querySelectorAll('#historyTable tbody tr.history-row');

        rows.forEach(row => {
            const text = row.innerText.toLowerCase();
            row.style.display = text.includes(query) ? '' : 'none';
        });
    }

    // Close modals on outside click
    window.onclick = function(event) {
        const rechargeM = document.getElementById('rechargeModal');
        const invoiceM = document.getElementById('invoiceModal');
        if (event.target === rechargeM) rechargeM.classList.remove('active');
        if (event.target === invoiceM) invoiceM.classList.remove('active');
    }
    </script>
</body>
</html>
