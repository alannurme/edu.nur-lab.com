<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Class Fee Allocations & Invoicing', 'institution' => $institution)); ?>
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
        .kpi-icon-blue   { background: #eff6ff; color: #2563eb; }
        .kpi-icon-green  { background: #dcfce7; color: #15803d; }
        .kpi-icon-purple { background: #f3e8ff; color: #9333ea; }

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

        /* Workspace Grid Layout */
        .workspace-grid {
            display: grid;
            grid-template-columns: 410px 1fr;
            gap: 24px;
            align-items: start;
        }

        @media (max-width: 1024px) {
            .workspace-grid {
                grid-template-columns: 1fr;
            }
        }

        .content-card {
            background: var(--card-bg);
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-card);
            overflow: hidden;
        }

        .card-header-bar {
            padding: 16px 20px;
            border-bottom: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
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

        .card-body-pad {
            padding: 22px;
        }

        /* Form Controls */
        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            font-size: 12.5px;
            font-weight: 700;
            color: var(--text-heading);
            margin-bottom: 6px;
        }

        .form-control-custom {
            width: 100%;
            padding: 10px 14px;
            border-radius: var(--radius-md);
            border: 1px solid #cbd5e1;
            font-size: 13.5px;
            color: var(--brand-dark);
            background: #ffffff;
            transition: all 0.2s ease;
            box-sizing: border-box;
            font-family: inherit;
        }

        .form-control-custom:focus {
            outline: none;
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
        }

        /* Buttons */
        .btn-submit-action {
            width: 100%;
            padding: 11px;
            border-radius: var(--radius-md);
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #ffffff;
            font-weight: 700;
            font-size: 14px;
            border: none;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.25);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.2s ease;
            margin-top: 8px;
        }

        .btn-submit-action:hover {
            opacity: 0.95;
            transform: translateY(-1px);
        }

        /* Filter & Search Bar */
        .filter-search-bar {
            padding: 14px 20px;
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
            min-width: 200px;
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
            padding: 12px 18px;
            font-size: 11.5px;
            font-weight: 800;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            border-bottom: 1px solid var(--border-soft);
            white-space: nowrap;
        }

        .custom-tbl td {
            padding: 14px 18px;
            font-size: 13px;
            color: var(--text-body);
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        .custom-tbl tr:hover td {
            background: #f8fafc;
        }

        .alloc-fee-title {
            font-weight: 700;
            color: var(--brand-dark);
            font-size: 13.5px;
            margin-bottom: 2px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .class-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
            background: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
        }

        .amount-display {
            font-size: 14.5px;
            font-weight: 800;
            color: var(--brand-dark);
        }

        .due-date-text {
            font-weight: 600;
            color: #334155;
            font-size: 12.5px;
        }

        .action-btn-circle {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 12px;
            transition: all 0.2s ease;
            margin-left: 4px;
            text-decoration: none;
        }

        .btn-view-inv { background: #eff6ff; color: #2563eb; }
        .btn-view-inv:hover { background: #dbeafe; color: #1d4ed8; }
        .btn-del-act  { background: #fee2e2; color: #dc2626; }
        .btn-del-act:hover  { background: #fecaca; color: #b91c1c; }

        .empty-placeholder {
            text-align: center;
            padding: 50px 20px;
            color: var(--text-muted);
        }

        .empty-placeholder i {
            font-size: 42px;
            color: #cbd5e1;
            margin-bottom: 12px;
        }

        /* Billing Frequency Option Selector */
        .frequency-selector-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin-bottom: 16px;
        }

        .freq-option-card {
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px 8px;
            text-align: center;
            cursor: pointer;
            background: #ffffff;
            transition: all 0.2s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
            user-select: none;
        }

        .freq-option-card:hover {
            border-color: #f59e0b;
            background: #fffbeb;
        }

        .freq-option-card.active {
            border-color: #f59e0b;
            background: #fef3c7;
            box-shadow: 0 4px 14px rgba(245, 158, 11, 0.16);
        }

        .freq-option-card input[type="radio"] {
            display: none;
        }

        .freq-card-icon {
            font-size: 18px;
            color: #64748b;
            margin-bottom: 2px;
            transition: color 0.2s ease;
        }

        .freq-option-card.active .freq-card-icon {
            color: #d97706;
        }

        .freq-card-title {
            font-size: 12.5px;
            font-weight: 700;
            color: #1e293b;
        }

        .freq-card-sub {
            font-size: 10.5px;
            color: #94a3b8;
            font-weight: 600;
        }

        .freq-option-card.active .freq-card-sub {
            color: #b45309;
        }

        .schedule-alert-box {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 8px;
            padding: 11px 14px;
            font-size: 12px;
            color: #1e40af;
            display: flex;
            align-items: flex-start;
            gap: 8px;
            margin-top: 10px;
            line-height: 1.45;
        }

        .schedule-alert-box i {
            font-size: 14px;
            color: #2563eb;
            margin-top: 2px;
        }

        .badge-freq {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 2.5px 8px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
            margin-top: 4px;
        }

        .badge-monthly {
            background: #e0f2fe;
            color: #0369a1;
            border: 1px solid #bae6fd;
        }

        .badge-yearly {
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #fde68a;
        }

        .badge-onetime {
            background: #f1f5f9;
            color: #475569;
            border: 1px solid #e2e8f0;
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
                        <i class="fa-solid fa-users-gear" style="color: #f59e0b;"></i>
                        Class Fee Allocations & Bulk Invoicing
                    </h1>
                    <p class="page-subtitle">Assign fee heads to entire classes with automated student invoice generation</p>
                </div>
                <div class="header-actions">
                    <a href="<?php echo site_url('institution/accounting_fees_invoice'); ?>" class="btn-compose-primary">
                        <i class="fa-solid fa-file-invoice-dollar"></i> Student Invoices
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
                $total_allocs = count($allocations ?? []);
                $monthly_allocs = 0;
                $yearly_allocs  = 0;
                $onetime_allocs = 0;
                foreach (($allocations ?? []) as $al) {
                    $frq = $al->frequency ?? 'one_time';
                    if ($frq === 'monthly') $monthly_allocs++;
                    elseif ($frq === 'yearly') $yearly_allocs++;
                    else $onetime_allocs++;
                }
                $total_assigned_classes = count(array_unique(array_column($allocations ?? [], 'class_id')));
            ?>

            <!-- KPI Metric Cards -->
            <div class="kpi-row">
                <div class="kpi-card">
                    <div class="kpi-icon-wrap kpi-icon-amber">
                        <i class="fa-solid fa-hand-holding-dollar"></i>
                    </div>
                    <div class="kpi-details">
                        <div class="kpi-label">Total Allocations</div>
                        <div class="kpi-val"><?php echo number_format($total_allocs); ?></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap kpi-icon-blue">
                        <i class="fa-solid fa-arrows-rotate"></i>
                    </div>
                    <div class="kpi-details">
                        <div class="kpi-label">Monthly Auto-Bill</div>
                        <div class="kpi-val"><?php echo number_format($monthly_allocs); ?></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap kpi-icon-green">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>
                    <div class="kpi-details">
                        <div class="kpi-label">Yearly Auto-Bill</div>
                        <div class="kpi-val"><?php echo number_format($yearly_allocs); ?></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap kpi-icon-purple">
                        <i class="fa-solid fa-robot"></i>
                    </div>
                    <div class="kpi-details">
                        <div class="kpi-label">Automated Cron</div>
                        <div class="kpi-val">Daily Active</div>
                    </div>
                </div>
            </div>

            <!-- Workspace Dual Layout: Setup Form / Catalog -->
            <div class="workspace-grid">
                
                <!-- Left Column: Fee Allocation Form -->
                <div class="content-card">
                    <div class="card-header-bar">
                        <h2 class="card-header-title">
                            <i class="fa-solid fa-circle-plus" style="color: #f59e0b;"></i>
                            Allocate Fee to Class
                        </h2>
                    </div>

                    <div class="card-body-pad">
                        <form method="POST" action="<?php echo site_url('institution/accounting_fees_allocation'); ?>" id="allocForm">
                            <input type="hidden" name="action" value="create">

                            <div class="form-group">
                                <label for="feesTypeId">Fees Category / Type <span style="color: #ef4444;">*</span></label>
                                <select name="fees_type_id" id="feesTypeId" class="form-control-custom" required>
                                    <option value="">Select Fees Type</option>
                                    <?php foreach (($fees_types ?? []) as $ft): ?>
                                        <option value="<?php echo $ft->id; ?>"><?php echo htmlspecialchars((string)($ft->name ?? '')); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="classId">Target Academic Class <span style="color: #ef4444;">*</span></label>
                                <select name="class_id" id="classId" class="form-control-custom" required>
                                    <option value="">Select Class</option>
                                    <?php foreach (($classes ?? []) as $cl): ?>
                                        <option value="<?php echo $cl->id; ?>"><?php echo htmlspecialchars((string)($cl->name ?? '')); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Billing Frequency Selection -->
                            <div class="form-group">
                                <label style="display: flex; align-items: center; justify-content: space-between;">
                                    <span>Billing Cycle / Frequency (ফি তৈরির নিয়ম) <span style="color: #ef4444;">*</span></span>
                                </label>
                                <div class="frequency-selector-grid">
                                    <label class="freq-option-card active" id="cardMonthly" onclick="switchFrequency('monthly')">
                                        <input type="radio" name="frequency" value="monthly" checked>
                                        <i class="fa-solid fa-arrows-rotate freq-card-icon"></i>
                                        <span class="freq-card-title">Monthly</span>
                                        <span class="freq-card-sub">Auto-Cron</span>
                                    </label>

                                    <label class="freq-option-card" id="cardYearly" onclick="switchFrequency('yearly')">
                                        <input type="radio" name="frequency" value="yearly">
                                        <i class="fa-solid fa-calendar freq-card-icon"></i>
                                        <span class="freq-card-title">Yearly</span>
                                        <span class="freq-card-sub">Auto-Cron</span>
                                    </label>

                                    <label class="freq-option-card" id="cardOnetime" onclick="switchFrequency('one_time')">
                                        <input type="radio" name="frequency" value="one_time">
                                        <i class="fa-solid fa-receipt freq-card-icon"></i>
                                        <span class="freq-card-title">1 Time</span>
                                        <span class="freq-card-sub">Instant Bill</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Dynamic Frequency Config Blocks -->
                            <!-- 1. MONTHLY CONFIG BLOCK -->
                            <div id="monthlyConfigBlock">
                                <div class="form-group">
                                    <label for="billingDay">Auto Generation Day (প্রতি মাসের কত তারিখে ইনভয়েস তৈরি হবে) <span style="color: #ef4444;">*</span></label>
                                    <select name="billing_day" id="billingDay" class="form-control-custom">
                                        <?php for ($d = 1; $d <= 31; $d++): ?>
                                            <option value="<?php echo $d; ?>" <?php echo ($d === 1) ? 'selected' : ''; ?>>
                                                Day <?php echo $d; ?><?php echo ($d === 1) ? ' (1st of every month)' : (($d === 5) ? ' (5th of month)' : (($d === 10) ? ' (10th of month)' : ' of every month')); ?>
                                            </option>
                                        <?php endfor; ?>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="monthlyDueDays">Payment Due Days (বিল তৈরির কত দিনের মধ্যে পরিশোধের মেয়াদ) <span style="color: #ef4444;">*</span></label>
                                    <input type="number" name="due_days" id="monthlyDueDays" class="form-control-custom" value="15" min="1" max="90" placeholder="e.g. 15">
                                </div>

                                <div class="schedule-alert-box">
                                    <i class="fa-solid fa-robot"></i>
                                    <div>
                                        <strong>Automated Cron Schedule:</strong> On the selected day of every month, invoices will automatically be created for all enrolled students via Cron Job without manual clicks.
                                    </div>
                                </div>
                            </div>

                            <!-- 2. YEARLY CONFIG BLOCK -->
                            <div id="yearlyConfigBlock" style="display: none;">
                                <div class="form-group">
                                    <label for="billingDate">Auto Generation Date (প্রতি বছর কোন তারিখে ইনভয়েস তৈরি হবে) <span style="color: #ef4444;">*</span></label>
                                    <input type="date" name="billing_date" id="billingDate" class="form-control-custom" value="<?php echo date('Y-01-01'); ?>">
                                </div>

                                <div class="form-group">
                                    <label for="yearlyDueDays">Payment Due Days (বিল তৈরির কত দিন পর মেয়াদ শেষ হবে) <span style="color: #ef4444;">*</span></label>
                                    <input type="number" name="due_days_yearly" id="yearlyDueDays" class="form-control-custom" value="30" min="1" max="180" placeholder="e.g. 30">
                                </div>

                                <div class="schedule-alert-box">
                                    <i class="fa-solid fa-robot"></i>
                                    <div>
                                        <strong>Automated Cron Schedule:</strong> On this month &amp; day every year, invoices will be automatically generated by Cron for all enrolled students.
                                    </div>
                                </div>
                            </div>

                            <!-- 3. ONE-TIME CONFIG BLOCK -->
                            <div id="oneTimeConfigBlock" style="display: none;">
                                <div class="form-group">
                                    <label for="dueDate">Default Payment Due Date <span style="color: #ef4444;">*</span></label>
                                    <input type="date" name="due_date" id="dueDate" class="form-control-custom" value="<?php echo date('Y-m-d', strtotime('+15 days')); ?>">
                                </div>

                                <div class="schedule-alert-box" style="background: #f8fafc; border-color: #e2e8f0; color: #475569;">
                                    <i class="fa-solid fa-bolt" style="color: #f59e0b;"></i>
                                    <div>
                                        <strong>One-Time Allocation:</strong> Invoices will be generated once immediately for all enrolled students of this class.
                                    </div>
                                </div>
                            </div>

                            <div class="form-group" style="margin-top: 16px;">
                                <label for="allocAmount">Fee Amount per Student (৳) <span style="color: #ef4444;">*</span></label>
                                <input type="number" step="0.01" name="amount" id="allocAmount" class="form-control-custom" required placeholder="e.g. 1500.00">
                            </div>

                            <button type="submit" class="btn-submit-action">
                                <i class="fa-solid fa-bolt"></i> Save Allocation &amp; Configure Billing
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Right Column: Catalog Table -->
                <div class="content-card">
                    <div class="card-header-bar">
                        <h2 class="card-header-title">
                            <i class="fa-solid fa-list-check" style="color: #f59e0b;"></i>
                            Class Fee Allocations (<?php echo count($allocations ?? []); ?>)
                        </h2>
                    </div>

                    <!-- Filter & Live Search Toolbar -->
                    <div class="filter-search-bar">
                        <div class="search-box-wrap">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="text" id="allocSearchBox" class="search-input-box" placeholder="Quick search fee type, class name, amount..." onkeyup="filterAllocTable()">
                        </div>
                        <div style="font-size: 12px; color: var(--text-muted); font-weight: 600;">
                            Showing: <span id="visibleAllocCount" style="color: var(--brand-dark); font-weight: 800;"><?php echo count($allocations ?? []); ?></span> allocations
                        </div>
                    </div>

                    <div class="table-responsive-box">
                        <table class="custom-tbl" id="allocTable">
                            <thead>
                                <tr>
                                    <th style="width: 28%;">Fee Category &amp; Bundle</th>
                                    <th style="width: 20%;">Target Class</th>
                                    <th style="width: 16%;">Assigned Amount</th>
                                    <th style="width: 24%;">Schedule &amp; Due Date</th>
                                    <th style="width: 12%; text-align: right;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($allocations)): ?>
                                    <tr>
                                        <td colspan="5">
                                            <div class="empty-placeholder">
                                                <i class="fa-solid fa-hand-holding-dollar"></i>
                                                <h4 style="margin: 0 0 6px 0; font-size: 15px; color: var(--brand-dark);">No Fee Allocations Recorded</h4>
                                                <p style="margin: 0; font-size: 12.5px;">Assign your first fee head to a class using the form on the left.</p>
                                            </div>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($allocations as $a): ?>
                                        <?php 
                                            $frq = $a->frequency ?? 'one_time';
                                        ?>
                                        <tr class="alloc-row-item">
                                            <td>
                                                <div class="alloc-fee-title">
                                                    <i class="fa-solid fa-file-invoice" style="color: #f59e0b; font-size: 13px;"></i>
                                                    <?php echo htmlspecialchars($a->type_name ?: 'Fee Category'); ?>
                                                </div>
                                                <div style="display: flex; gap: 6px; align-items: center; flex-wrap: wrap;">
                                                    <?php if ($frq === 'monthly'): ?>
                                                        <span class="badge-freq badge-monthly">
                                                            <i class="fa-solid fa-arrows-rotate"></i> Monthly (Day <?php echo $a->billing_day ?: 1; ?>)
                                                        </span>
                                                    <?php elseif ($frq === 'yearly'): ?>
                                                        <span class="badge-freq badge-yearly">
                                                            <i class="fa-solid fa-calendar"></i> Yearly (<?php echo !empty($a->billing_date) ? date('d M', strtotime($a->billing_date)) : '01 Jan'; ?>)
                                                        </span>
                                                    <?php else: ?>
                                                        <span class="badge-freq badge-onetime">
                                                            <i class="fa-solid fa-check"></i> 1-Time
                                                        </span>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="class-badge">
                                                    <i class="fa-solid fa-graduation-cap"></i>
                                                    <?php echo htmlspecialchars($a->class_name ?: 'Class #'.$a->class_id); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <div class="amount-display">
                                                    ৳<?php echo number_format(floatval($a->amount ?? 0), 2); ?>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="due-date-text">
                                                    <?php if ($frq === 'monthly'): ?>
                                                        <div><i class="fa-solid fa-clock-rotate-left" style="color: #0284c7; font-size: 11px;"></i> Auto-bill: Day <?php echo $a->billing_day ?: 1; ?> monthly</div>
                                                        <div style="font-size: 11px; color: #64748b; margin-top: 2px;">Due: +<?php echo $a->due_days ?: 15; ?> days</div>
                                                    <?php elseif ($frq === 'yearly'): ?>
                                                        <div><i class="fa-solid fa-calendar" style="color: #b45309; font-size: 11px;"></i> Auto-bill: <?php echo !empty($a->billing_date) ? date('d M', strtotime($a->billing_date)) : '01 Jan'; ?> yearly</div>
                                                        <div style="font-size: 11px; color: #64748b; margin-top: 2px;">Due: +<?php echo $a->due_days ?: 30; ?> days</div>
                                                    <?php else: ?>
                                                        <div><i class="fa-regular fa-calendar-check" style="color: #64748b; font-size: 11px;"></i> Due: <?php echo date('d M, Y', strtotime($a->due_date)); ?></div>
                                                        <div style="font-size: 11px; color: #94a3b8; margin-top: 2px;">Single billing</div>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                            <td style="text-align: right; white-space: nowrap;">
                                                <a href="<?php echo site_url('institution/accounting_fees_invoice'); ?>" class="action-btn-circle btn-view-inv" title="View Invoices">
                                                    <i class="fa-solid fa-receipt"></i>
                                                </a>
                                                <form method="POST" action="<?php echo site_url('institution/accounting_fees_allocation'); ?>" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this fee allocation? Existing invoices will remain.');">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="alloc_id" value="<?php echo $a->id; ?>">
                                                    <button type="submit" class="action-btn-circle btn-del-act" title="Delete Allocation">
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

            </div>

        </div>
    </div>
</div>

<script>
function switchFrequency(freq) {
    const cards = document.querySelectorAll('.freq-option-card');
    cards.forEach(c => c.classList.remove('active'));

    const monthlyBlock = document.getElementById('monthlyConfigBlock');
    const yearlyBlock  = document.getElementById('yearlyConfigBlock');
    const oneTimeBlock = document.getElementById('oneTimeConfigBlock');

    if (freq === 'monthly') {
        document.getElementById('cardMonthly').classList.add('active');
        document.querySelector('input[value="monthly"]').checked = true;
        monthlyBlock.style.display = 'block';
        yearlyBlock.style.display = 'none';
        oneTimeBlock.style.display = 'none';
    } else if (freq === 'yearly') {
        document.getElementById('cardYearly').classList.add('active');
        document.querySelector('input[value="yearly"]').checked = true;
        monthlyBlock.style.display = 'none';
        yearlyBlock.style.display = 'block';
        oneTimeBlock.style.display = 'none';
    } else {
        document.getElementById('cardOnetime').classList.add('active');
        document.querySelector('input[value="one_time"]').checked = true;
        monthlyBlock.style.display = 'none';
        yearlyBlock.style.display = 'none';
        oneTimeBlock.style.display = 'block';
    }
}

function filterAllocTable() {
    const q = document.getElementById('allocSearchBox').value.toLowerCase();
    const rows = document.querySelectorAll('.alloc-row-item');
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

    document.getElementById('visibleAllocCount').textContent = visible;
}
</script>

</body>
</html>
