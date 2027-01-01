<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Voucher Heads - Office Accounting', 'institution' => $institution)); ?>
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

        /* Dual Workspace Split */
        .workspace-split {
            display: grid;
            grid-template-columns: 380px 1fr;
            gap: 24px;
            align-items: start;
        }

        @media (max-width: 1024px) {
            .workspace-split {
                grid-template-columns: 1fr;
            }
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
            gap: 12px;
            background: #ffffff;
        }

        .card-header-clean h3 {
            font-size: 15px;
            font-weight: 700;
            color: var(--text-heading);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-body-padded {
            padding: 22px;
        }

        /* Form Controls */
        .form-group-custom {
            margin-bottom: 16px;
        }

        .form-group-custom label {
            display: block;
            font-size: 12.5px;
            font-weight: 700;
            color: var(--text-heading);
            margin-bottom: 6px;
        }

        .form-group-custom label .req {
            color: #ef4444;
            margin-left: 2px;
        }

        .form-control-custom {
            width: 100%;
            padding: 10px 14px;
            border-radius: 8px;
            border: 1px solid var(--border-soft);
            background: #ffffff;
            color: var(--text-heading);
            font-size: 13.5px;
            transition: all 0.2s ease;
            box-sizing: border-box;
            outline: none;
        }

        .form-control-custom:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
        }

        .form-hint {
            font-size: 11.5px;
            color: var(--text-muted);
            margin-top: 4px;
        }

        .btn-submit-block {
            width: 100%;
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #ffffff;
            border: none;
            padding: 12px 18px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.25);
            transition: all 0.2s ease;
            margin-top: 10px;
        }

        .btn-submit-block:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(245, 158, 11, 0.35);
        }

        /* Table Styling */
        .table-toolbar {
            padding: 14px 22px;
            border-bottom: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            background: #fafbfc;
            flex-wrap: wrap;
        }

        .search-box-custom {
            position: relative;
            max-width: 320px;
            width: 100%;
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
        .badge-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .badge-active {
            background: #ecfdf5;
            color: #059669;
            border: 1px solid #a7f3d0;
        }

        .badge-inactive {
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
        }

        .badge-head-dep {
            background: #ecfdf5;
            color: #059669;
            border: 1px solid #a7f3d0;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 11.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .badge-head-exp {
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 11.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 5px;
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
    
    <div class="main-content-wrapper">
        <?php $this->load->view('institution/includes/header', array('institution' => $institution)); ?>

        <div class="page-content" style="padding: 28px;">
            
            <!-- Breadcrumb & Top Page Header -->
            <div class="page-header-wrap">
                <div>
                    <h1 class="page-title">
                        <span style="display:inline-flex; align-items:center; justify-content:center; width:40px; height:40px; border-radius:10px; background:linear-gradient(135deg, #fef3c7, #fed7aa); color:#d97706;">
                            <i class="fa-solid fa-tags"></i>
                        </span>
                        Voucher Heads
                    </h1>
                    <p class="page-subtitle">Configure income and expenditure categories for campus general ledger & audit records</p>
                </div>
                <div class="header-actions">
                    <a href="<?php echo site_url('institution/office_account'); ?>" class="btn-action-outline">
                        <i class="fa-solid fa-building-columns"></i> Office Accounts
                    </a>
                    <a href="<?php echo site_url('institution/office_transactions'); ?>" class="btn-action-outline">
                        <i class="fa-solid fa-list-check"></i> Transactions
                    </a>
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
            // Calculate KPI aggregates
            $total_heads = !empty($voucher_heads) ? count($voucher_heads) : 0;
            $deposit_heads = 0;
            $expense_heads = 0;
            $active_heads  = 0;

            if (!empty($voucher_heads)) {
                foreach ($voucher_heads as $vh) {
                    if ($vh->status === 'active') $active_heads++;
                    if ($vh->type === 'deposit') $deposit_heads++;
                    else $expense_heads++;
                }
            }
            ?>

            <!-- KPI Metric Summary Row -->
            <div class="kpi-row">
                <div class="kpi-card">
                    <div class="kpi-icon-wrap" style="background: #fef3c7; color: #d97706;">
                        <i class="fa-solid fa-layer-group"></i>
                    </div>
                    <div class="kpi-metric-info">
                        <div class="kpi-label">Total Voucher Heads</div>
                        <div class="kpi-value"><?php echo $total_heads; ?></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap" style="background: #ecfdf5; color: #059669;">
                        <i class="fa-solid fa-arrow-down"></i>
                    </div>
                    <div class="kpi-metric-info">
                        <div class="kpi-label">Income / Deposit Heads</div>
                        <div class="kpi-value" style="color: #059669;"><?php echo $deposit_heads; ?></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap" style="background: #fef2f2; color: #dc2626;">
                        <i class="fa-solid fa-arrow-up"></i>
                    </div>
                    <div class="kpi-metric-info">
                        <div class="kpi-label">Expense Heads</div>
                        <div class="kpi-value" style="color: #dc2626;"><?php echo $expense_heads; ?></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon-wrap" style="background: #eff6ff; color: #2563eb;">
                        <i class="fa-solid fa-shield-check"></i>
                    </div>
                    <div class="kpi-metric-info">
                        <div class="kpi-label">Active For Entry</div>
                        <div class="kpi-value"><?php echo $active_heads; ?></div>
                    </div>
                </div>
            </div>

            <!-- Workspace Split: Form Left + Table Right -->
            <div class="workspace-split">
                
                <!-- Left: Add New Voucher Head Form -->
                <div class="dashboard-card">
                    <div class="card-header-clean">
                        <h3>
                            <i class="fa-solid fa-plus-circle" style="color: var(--brand-primary);"></i>
                            Add Voucher Head
                        </h3>
                    </div>
                    <div class="card-body-padded">
                        <form method="POST" action="<?php echo base_url('institution/office_voucher_head'); ?>">
                            <input type="hidden" name="action" value="create">
                            
                            <div class="form-group-custom">
                                <label>Voucher Head Name <span class="req">*</span></label>
                                <input type="text" name="name" class="form-control-custom" placeholder="e.g. Electricity & Utility Bill" required>
                                <div class="form-hint">Unique accounting category for journal postings.</div>
                            </div>

                            <div class="form-group-custom">
                                <label>Voucher Type <span class="req">*</span></label>
                                <select name="type" class="form-control-custom" required>
                                    <option value="expense">Expense (Outgoing Disbursement)</option>
                                    <option value="deposit">Deposit (Incoming Revenue)</option>
                                </select>
                                <div class="form-hint">Determines where this category appears during voucher entry.</div>
                            </div>

                            <div class="form-group-custom">
                                <label>Description / Policy Note</label>
                                <textarea name="description" class="form-control-custom" rows="3" placeholder="Brief note explaining when to use this voucher head..."></textarea>
                            </div>

                            <button type="submit" class="btn-submit-block">
                                <i class="fa-solid fa-check"></i> Save Voucher Head
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Right: Configured Voucher Heads Table -->
                <div class="dashboard-card">
                    <div class="card-header-clean">
                        <h3>
                            <i class="fa-solid fa-table-list" style="color: var(--brand-primary);"></i>
                            Registered Voucher Heads
                        </h3>
                        <span style="font-size: 12px; font-weight: 700; background: var(--brand-primary-light); color: var(--brand-primary-hover); padding: 4px 10px; border-radius: 12px;">
                            <?php echo $total_heads; ?> Categories
                        </span>
                    </div>

                    <div class="table-toolbar">
                        <div class="search-box-custom">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="text" id="voucherHeadSearch" placeholder="Search head name, type, description...">
                        </div>
                        <div style="font-size: 12.5px; color: var(--text-muted); font-weight: 600;">
                            Live category audit filter
                        </div>
                    </div>

                    <div style="overflow-x: auto;">
                        <table class="custom-data-table" id="voucherHeadTable">
                            <thead>
                                <tr>
                                    <th>Head Name</th>
                                    <th>Voucher Type</th>
                                    <th>Description / Policy</th>
                                    <th>Status</th>
                                    <th style="text-align: right;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($voucher_heads)): ?>
                                    <?php foreach ($voucher_heads as $vh): ?>
                                        <tr>
                                            <td>
                                                <div style="font-weight: 700; color: var(--brand-dark); font-size: 13.5px;">
                                                    <?php echo htmlspecialchars((string)($vh->name ?? '')); ?>
                                                </div>
                                            </td>
                                            <td>
                                                <?php if ($vh->type === 'deposit'): ?>
                                                    <span class="badge-head-dep">
                                                        <i class="fa-solid fa-arrow-down"></i> Deposit (Income)
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge-head-exp">
                                                        <i class="fa-solid fa-arrow-up"></i> Expense (Outgoing)
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <span style="font-size: 12.5px; color: var(--text-muted);">
                                                    <?php echo htmlspecialchars($vh->description ?: 'No additional notes provided'); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if ($vh->status === 'active'): ?>
                                                    <span class="badge-pill badge-active">
                                                        <i class="fa-solid fa-circle-check"></i> Active
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge-pill badge-inactive">
                                                        <i class="fa-solid fa-circle-xmark"></i> Inactive
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td style="text-align: right;">
                                                <div style="display: inline-flex; align-items: center; gap: 6px;">
                                                    <!-- Edit Head -->
                                                    <button type="button" class="btn-tbl-icon" title="Edit Voucher Head" onclick='openEditVoucherHeadModal(<?php echo json_encode($vh, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP); ?>)'>
                                                        <i class="fa-solid fa-pen-to-square" style="color: #f59e0b;"></i>
                                                    </button>

                                                    <!-- Toggle Status -->
                                                    <form method="POST" action="<?php echo base_url('institution/office_voucher_head'); ?>" style="display:inline;">
                                                        <input type="hidden" name="action" value="toggle_status">
                                                        <input type="hidden" name="id" value="<?php echo $vh->id; ?>">
                                                        <input type="hidden" name="status" value="<?php echo $vh->status; ?>">
                                                        <button type="submit" class="btn-tbl-icon" title="<?php echo ($vh->status === 'active') ? 'Deactivate Head' : 'Activate Head'; ?>">
                                                            <i class="fa-solid fa-power-off" style="color: <?php echo ($vh->status === 'active') ? '#059669' : '#94a3b8'; ?>;"></i>
                                                        </button>
                                                    </form>

                                                    <!-- Delete -->
                                                    <form method="POST" action="<?php echo base_url('institution/office_voucher_head'); ?>" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this voucher head?');">
                                                        <input type="hidden" name="action" value="delete">
                                                        <input type="hidden" name="id" value="<?php echo $vh->id; ?>">
                                                        <button type="submit" class="btn-tbl-icon delete" title="Delete Voucher Head">
                                                            <i class="fa-solid fa-trash-can"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" style="text-align: center; padding: 48px 16px; color: var(--text-muted);">
                                            <div style="width: 56px; height: 56px; border-radius: 50%; background: #f1f5f9; display: flex; align-items: center; justify-content: center; margin: 0 auto 14px; color: #94a3b8; font-size: 22px;">
                                                <i class="fa-solid fa-tags"></i>
                                            </div>
                                            <div style="font-size: 15px; font-weight: 700; color: var(--brand-dark); margin-bottom: 4px;">No Voucher Heads Configured</div>
                                            <p style="font-size: 13px; margin: 0; color: var(--text-muted);">Use the form on the left to set up income or expense ledger heads.</p>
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
</div>

<!-- Edit Voucher Head Modal -->
<div id="editVoucherHeadModal" class="modal" style="display:none; position:fixed; z-index:99999; left:0; top:0; width:100%; height:100%; background:rgba(15,23,42,0.6); backdrop-filter:blur(4px); align-items:center; justify-content:center;">
    <div style="background:#ffffff; border-radius:14px; width:90%; max-width:500px; padding:24px; box-shadow:0 20px 40px rgba(0,0,0,0.2);">
        <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid #e2e8f0; padding-bottom:14px; margin-bottom:18px;">
            <h3 style="margin:0; font-size:16px; font-weight:800; color:#0f172a; display:flex; align-items:center; gap:8px;">
                <i class="fa-solid fa-pen-to-square" style="color:#f59e0b;"></i> Edit Voucher Head
            </h3>
            <button type="button" onclick="closeEditVoucherHeadModal()" style="background:none; border:none; font-size:22px; cursor:pointer; color:#94a3b8;">&times;</button>
        </div>

        <form method="POST" action="<?php echo base_url('institution/office_voucher_head'); ?>">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" name="id" id="edit_vh_id" value="">

            <div class="form-group-custom" style="margin-bottom:14px;">
                <label style="display:block; font-size:12.5px; font-weight:700; color:#334155; margin-bottom:6px;">Voucher Head Name *</label>
                <input type="text" name="name" id="edit_vh_name" class="form-control-custom" required>
            </div>

            <div class="form-group-custom" style="margin-bottom:14px;">
                <label style="display:block; font-size:12.5px; font-weight:700; color:#334155; margin-bottom:6px;">Voucher Type *</label>
                <select name="type" id="edit_vh_type" class="form-control-custom" required>
                    <option value="expense">Expense (Outgoing Disbursement)</option>
                    <option value="deposit">Deposit (Incoming Revenue)</option>
                </select>
            </div>

            <div class="form-group-custom" style="margin-bottom:18px;">
                <label style="display:block; font-size:12.5px; font-weight:700; color:#334155; margin-bottom:6px;">Description / Policy Note</label>
                <textarea name="description" id="edit_vh_desc" class="form-control-custom" rows="3"></textarea>
            </div>

            <div style="display:flex; justify-content:flex-end; gap:10px;">
                <button type="button" class="btn-tbl-icon" style="width:auto; padding:9px 16px;" onclick="closeEditVoucherHeadModal()">Cancel</button>
                <button type="submit" class="btn-submit-block" style="width:auto; margin:0; padding:9px 18px;">
                    <i class="fa-solid fa-check"></i> Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditVoucherHeadModal(vh) {
        document.getElementById('edit_vh_id').value = vh.id;
        document.getElementById('edit_vh_name').value = vh.name || '';
        document.getElementById('edit_vh_type').value = vh.type || 'expense';
        document.getElementById('edit_vh_desc').value = vh.description || '';
        document.getElementById('editVoucherHeadModal').style.display = 'flex';
    }

    function closeEditVoucherHeadModal() {
        document.getElementById('editVoucherHeadModal').style.display = 'none';
    }

    // Live table search filtering
    document.getElementById('voucherHeadSearch')?.addEventListener('keyup', function() {
        const query = this.value.toLowerCase();
        const rows = document.querySelectorAll('#voucherHeadTable tbody tr');
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(query) ? '' : 'none';
        });
    });

    window.onclick = function(event) {
        if (event.target == document.getElementById('editVoucherHeadModal')) closeEditVoucherHeadModal();
    };
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const usage = <?php echo json_encode($head_usage ?? [], JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP); ?>;
    document.querySelectorAll('table tbody tr').forEach(tr => {
        const idInp = tr.querySelector('input[name="id"]');
        if (!idInp) return;
        const cnt = usage[parseInt(idInp.value, 10)] || 0;
        const td = tr.querySelector('td:nth-child(2)');
        if (td) {
            const b = document.createElement('span');
            b.style.cssText = 'margin-left:6px;font-size:10.5px;font-weight:700;background:#eff6ff;color:#1d4ed8;padding:1px 7px;border-radius:10px;';
            b.textContent = cnt + ' used';
            td.appendChild(b);
        }
    });
});
</script>
</body>
</html>
