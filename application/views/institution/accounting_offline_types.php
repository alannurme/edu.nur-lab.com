<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Offline Payment Methods - Student Fees', 'institution' => $institution)); ?>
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
        .kpi-icon-green  { background: #dcfce7; color: #15803d; }
        .kpi-icon-blue   { background: #eff6ff; color: #2563eb; }
        .kpi-icon-slate  { background: #f1f5f9; color: #475569; }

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
            grid-template-columns: 420px 1fr;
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

        .bank-badge-title {
            font-weight: 700;
            color: var(--brand-dark);
            font-size: 13.5px;
            margin-bottom: 3px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .bank-info-block {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .acc-number-pill {
            font-size: 12px;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            color: #1d4ed8;
            background: #eff6ff;
            padding: 3px 8px;
            border-radius: 6px;
            border: 1px solid #bfdbfe;
            display: inline-block;
            font-weight: 700;
        }

        .instructions-snippet {
            font-size: 11.5px;
            color: #64748b;
            line-height: 1.4;
            max-width: 250px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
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

        .status-pill.active {
            background: #dcfce7;
            color: #15803d;
        }

        .status-pill.inactive {
            background: #f1f5f9;
            color: #64748b;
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

        .btn-edit-act { background: #fef3c7; color: #d97706; }
        .btn-edit-act:hover { background: #fde68a; color: #b45309; }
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
                        <i class="fa-solid fa-building-columns" style="color: #f59e0b;"></i>
                        Offline Payment Channels & Banks
                    </h1>
                    <p class="page-subtitle">Configure institutional bank accounts, cash counters, pay-order channels and slip verification instructions</p>
                </div>
                <div class="header-actions">
                    <a href="<?php echo site_url('institution/accounting_offline_payments'); ?>" class="btn-compose-primary">
                        <i class="fa-solid fa-receipt"></i> Offline Submissions
                    </a>
                    <a href="<?php echo site_url('institution/accounting_fees_invoice'); ?>" class="btn-action-outline">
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
                $total_methods = count($payment_types ?? []);
                $active_methods = 0;
                $inactive_methods = 0;
                foreach (($payment_types ?? []) as $pt) {
                    if (($pt->status ?? '') === 'active') {
                        $active_methods++;
                    } else {
                        $inactive_methods++;
                    }
                }
            ?>

            <!-- KPI Metric Cards -->
            <div class="kpi-row">
                <div class="kpi-card">
                    <div class="kpi-icon-wrap kpi-icon-amber">
                        <i class="fa-solid fa-building-columns"></i>
                    </div>
                    <div class="kpi-details">
                        <div class="kpi-label">Configured Channels</div>
                        <div class="kpi-val"><?php echo number_format($total_methods); ?></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap kpi-icon-green">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <div class="kpi-details">
                        <div class="kpi-label">Active / Receiving</div>
                        <div class="kpi-val"><?php echo number_format($active_methods); ?></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap kpi-icon-slate">
                        <i class="fa-solid fa-pause"></i>
                    </div>
                    <div class="kpi-details">
                        <div class="kpi-label">Inactive Accounts</div>
                        <div class="kpi-val"><?php echo number_format($inactive_methods); ?></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap kpi-icon-blue">
                        <i class="fa-solid fa-money-check-dollar"></i>
                    </div>
                    <div class="kpi-details">
                        <div class="kpi-label">Deposit Type</div>
                        <div class="kpi-val">Offline / Slip</div>
                    </div>
                </div>
            </div>

            <!-- Workspace Dual Layout: Setup Form / Catalog -->
            <div class="workspace-grid">
                
                <!-- Left Column: Channel Setup Form -->
                <div class="content-card">
                    <div class="card-header-bar">
                        <h2 class="card-header-title" id="formTitle">
                            <i class="fa-solid fa-circle-plus" style="color: #f59e0b;"></i>
                            Add Payment Channel
                        </h2>
                        <button type="button" id="btnCancelEdit" style="display: none; background: #fee2e2; border: 1px solid #fecaca; color: #dc2626; padding: 4px 10px; border-radius: 6px; font-size: 11.5px; font-weight: 700; cursor: pointer;" onclick="resetOfflineTypeForm()">
                            <i class="fa-solid fa-xmark"></i> Cancel Edit
                        </button>
                    </div>

                    <div class="card-body-pad">
                        <form method="POST" action="<?php echo site_url('institution/accounting_offline_types'); ?>" id="typeForm">
                            <input type="hidden" name="action" id="optAction" value="create">
                            <input type="hidden" name="type_id" id="optId" value="">

                            <div class="form-group">
                                <label for="optName">Payment Method Name <span style="color: #ef4444;">*</span></label>
                                <input type="text" name="name" id="optName" class="form-control-custom" required placeholder="e.g. Bank Deposit (Islami Bank)">
                            </div>

                            <div class="form-group">
                                <label for="optBank">Bank or Institution Name</label>
                                <input type="text" name="bank_name" id="optBank" class="form-control-custom" placeholder="e.g. Islami Bank Bangladesh PLC">
                            </div>

                            <div class="form-group">
                                <label for="optAccName">Account Name / Beneficiary Title</label>
                                <input type="text" name="account_name" id="optAccName" class="form-control-custom" placeholder="e.g. Nur Educational Complex Fund">
                            </div>

                            <div class="form-group">
                                <label for="optAccNo">Account / Routing Number</label>
                                <input type="text" name="account_number" id="optAccNo" class="form-control-custom" placeholder="e.g. 20501450200889900">
                            </div>

                            <div class="form-group">
                                <label for="optBranch">Branch Name & Location</label>
                                <input type="text" name="branch_name" id="optBranch" class="form-control-custom" placeholder="e.g. Principal Branch, Dhaka">
                            </div>

                            <div class="form-group">
                                <label for="optInstructions">Guardian Deposit Instructions</label>
                                <textarea name="instructions" id="optInstructions" class="form-control-custom" rows="3" placeholder="Attach counter copy or upload bank deposit transaction voucher..."></textarea>
                            </div>

                            <div class="form-group">
                                <label for="optStatus">Channel Status</label>
                                <select name="status" id="optStatus" class="form-control-custom">
                                    <option value="active">Active (Visible on Parent Portal & Invoices)</option>
                                    <option value="inactive">Inactive (Temporarily Suspended)</option>
                                </select>
                            </div>

                            <button type="submit" class="btn-submit-action" id="btnSubmitOpt">
                                <i class="fa-solid fa-floppy-disk"></i> Save Payment Channel
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Right Column: Methods Catalog Table -->
                <div class="content-card">
                    <div class="card-header-bar">
                        <h2 class="card-header-title">
                            <i class="fa-solid fa-list-check" style="color: #f59e0b;"></i>
                            Configured Payment Methods (<?php echo count($payment_types ?? []); ?>)
                        </h2>
                    </div>

                    <!-- Filter & Live Search Toolbar -->
                    <div class="filter-search-bar">
                        <div class="search-box-wrap">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="text" id="methodSearchBox" class="search-input-box" placeholder="Quick search method, bank, account number..." onkeyup="filterMethodTable()">
                        </div>
                        <div style="font-size: 12px; color: var(--text-muted); font-weight: 600;">
                            Showing: <span id="visibleMethodCount" style="color: var(--brand-dark); font-weight: 800;"><?php echo count($payment_types ?? []); ?></span> methods
                        </div>
                    </div>

                    <div class="table-responsive-box">
                        <table class="custom-tbl" id="methodTable">
                            <thead>
                                <tr>
                                    <th style="width: 25%;">Method & Instructions</th>
                                    <th style="width: 25%;">Bank & Branch</th>
                                    <th style="width: 25%;">Account Specs</th>
                                    <th style="width: 12%;">Status</th>
                                    <th style="width: 13%; text-align: right;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($payment_types)): ?>
                                    <tr>
                                        <td colspan="5">
                                            <div class="empty-placeholder">
                                                <i class="fa-solid fa-building-columns"></i>
                                                <h4 style="margin: 0 0 6px 0; font-size: 15px; color: var(--brand-dark);">No Payment Methods Added</h4>
                                                <p style="margin: 0; font-size: 12.5px;">Setup your school's bank accounts or offline counter payment channels.</p>
                                            </div>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($payment_types as $pt): ?>
                                        <tr class="method-row-item">
                                            <td>
                                                <div class="bank-badge-title">
                                                    <i class="fa-solid fa-vault" style="color: #f59e0b; font-size: 13px;"></i>
                                                    <?php echo htmlspecialchars($pt->name ?? ''); ?>
                                                </div>
                                                <?php if (!empty($pt->instructions)): ?>
                                                    <div class="instructions-snippet" title="<?php echo htmlspecialchars((string)($pt->instructions ?? '')); ?>">
                                                        <?php echo htmlspecialchars((string)($pt->instructions ?? '')); ?>
                                                    </div>
                                                <?php else: ?>
                                                    <span style="font-size: 11px; color: #94a3b8; font-style: italic;">No specific note</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div class="bank-info-block">
                                                    <strong style="color: var(--brand-dark); font-size: 13px;">
                                                        <?php echo htmlspecialchars($pt->bank_name ?: 'Counter / Institutional Cash'); ?>
                                                    </strong>
                                                    <span style="font-size: 11.5px; color: var(--text-muted);">
                                                        <?php echo htmlspecialchars($pt->branch_name ?: 'General Branch'); ?>
                                                    </span>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="bank-info-block">
                                                    <div style="font-size: 12px; font-weight: 600; color: #1e293b; margin-bottom: 2px;">
                                                        <?php echo htmlspecialchars($pt->account_name ?: 'Institutional Account'); ?>
                                                    </div>
                                                    <span class="acc-number-pill">
                                                        <?php
                                                        $acc_raw = trim((string)($pt->account_number ?? ''));
                                                        if ($acc_raw !== '') {
                                                            $acc_len = strlen($acc_raw);
                                                            $acc_masked = ($acc_len > 4) ? (str_repeat('•', min(8, $acc_len - 4)) . substr($acc_raw, -4)) : str_repeat('•', $acc_len);
                                                            echo htmlspecialchars($acc_masked);
                                                        } else {
                                                            echo 'N/A';
                                                        }
                                                    ?>
                                                    <?php if (!empty($pt->is_verified)): ?>
                                                        <span style="display:inline-block; margin-left:6px; font-size:10px; font-weight:700; color:#065f46; background:#ecfdf5; border:1px solid #a7f3d0; padding:1px 6px; border-radius:999px;">Verified</span>
                                                    <?php else: ?>
                                                        <span style="display:inline-block; margin-left:6px; font-size:10px; font-weight:700; color:#92400e; background:#fffbeb; border:1px solid #fde68a; padding:1px 6px; border-radius:999px;">Unverified (Hidden)</span>
                                                    <?php endif; ?>
                                                    <form method="POST" action="<?php echo site_url('institution/accounting_offline_types'); ?>" style="display:inline; margin-left:6px;" onsubmit="return confirm('<?php echo !empty($pt->is_verified) ? 'Hide this bank account from parents?' : 'Confirm this bank account truly belongs to your school and should be shown to parents?'; ?>');">
                                                        <input type="hidden" name="action" value="toggle_verify">
                                                        <input type="hidden" name="type_id" value="<?php echo intval($pt->id); ?>">
                                                        <input type="hidden" name="is_verified" value="<?php echo !empty($pt->is_verified) ? '0' : '1'; ?>">
                                                        <button type="submit" style="font-size:10px; font-weight:700; padding:2px 7px; border-radius:6px; border:1px solid #cbd5e1; background:#fff; color:#334155; cursor:pointer;"><?php echo !empty($pt->is_verified) ? 'Unverify' : 'Verify'; ?></button>
                                                    </form>
                                                    </span>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="status-pill <?php echo (($pt->status ?? 'active') === 'active') ? 'active' : 'inactive'; ?>">
                                                    <i class="fa-solid fa-circle" style="font-size: 6px;"></i>
                                                    <?php echo ucfirst($pt->status ?? 'active'); ?>
                                                </span>
                                            </td>
                                            <td style="text-align: right; white-space: nowrap;">
                                                <button type="button" class="action-btn-circle btn-edit-act" title="Edit Payment Type" onclick='editOfflineType(<?php echo json_encode($pt, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP); ?>)'>
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </button>
                                                <form method="POST" action="<?php echo site_url('institution/accounting_offline_types'); ?>" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this payment type?');">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="type_id" value="<?php echo $pt->id; ?>">
                                                    <button type="submit" class="action-btn-circle btn-del-act" title="Delete Payment Type">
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
function editOfflineType(pt) {
    document.getElementById('optAction').value = 'edit';
    document.getElementById('optId').value = pt.id;
    document.getElementById('optName').value = pt.name || '';
    document.getElementById('optBank').value = pt.bank_name || '';
    document.getElementById('optAccName').value = pt.account_name || '';
    document.getElementById('optAccNo').value = '';
    document.getElementById('optAccNo').placeholder = 'Leave blank to keep current account number';
    document.getElementById('optBranch').value = pt.branch_name || '';
    document.getElementById('optInstructions').value = pt.instructions || '';
    document.getElementById('optStatus').value = pt.status || 'active';
    
    document.getElementById('formTitle').innerHTML = '<i class="fa-solid fa-pen-to-square" style="color: #f59e0b;"></i> Edit Payment Channel #' + pt.id;
    document.getElementById('btnSubmitOpt').innerHTML = '<i class="fa-solid fa-check"></i> Update Channel Details';
    document.getElementById('btnCancelEdit').style.display = 'inline-flex';

    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function resetOfflineTypeForm() {
    document.getElementById('optAction').value = 'create';
    document.getElementById('optId').value = '';
    document.getElementById('optName').value = '';
    document.getElementById('optBank').value = '';
    document.getElementById('optAccName').value = '';
    document.getElementById('optAccNo').value = '';
    document.getElementById('optBranch').value = '';
    document.getElementById('optInstructions').value = '';
    document.getElementById('optStatus').value = 'active';
    
    document.getElementById('formTitle').innerHTML = '<i class="fa-solid fa-circle-plus" style="color: #f59e0b;"></i> Add Payment Channel';
    document.getElementById('btnSubmitOpt').innerHTML = '<i class="fa-solid fa-floppy-disk"></i> Save Payment Channel';
    document.getElementById('btnCancelEdit').style.display = 'none';
}

function filterMethodTable() {
    const q = document.getElementById('methodSearchBox').value.toLowerCase();
    const rows = document.querySelectorAll('.method-row-item');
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

    document.getElementById('visibleMethodCount').textContent = visible;
}
</script>

</body>
</html>
