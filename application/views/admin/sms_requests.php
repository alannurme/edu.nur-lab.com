<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('admin/includes/head', array('page_title' => 'Institute SMS Purchase History & Recharge')); ?>
    <style>
        .content-container { padding: 30px; flex: 1; }
        
        /* Alerts */
        .alert-success { background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; padding: 14px 18px; border-radius: 12px; font-size: 14px; font-weight: 600; margin-bottom: 24px; display: flex; align-items: center; gap: 10px; }
        .alert-danger { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 14px 18px; border-radius: 12px; font-size: 14px; font-weight: 600; margin-bottom: 24px; display: flex; align-items: center; gap: 10px; }

        /* Header Banner */
        .gw-header-banner {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            border-radius: 16px;
            padding: 26px 32px;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.08);
            flex-wrap: wrap;
            gap: 16px;
        }
        .gw-header-info { display: flex; align-items: center; gap: 18px; }
        .gw-header-icon {
            width: 54px;
            height: 54px;
            background: linear-gradient(135deg, #f59e0b, #d97706);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: #ffffff;
            box-shadow: 0 4px 14px rgba(245, 158, 11, 0.35);
        }
        .gw-header-text h2 { font-size: 20px; font-weight: 800; letter-spacing: -0.3px; margin: 0 0 5px 0; color: #fff; }
        .gw-header-text p { font-size: 13px; color: #94a3b8; margin: 0; }

        /* Action Buttons */
        .btn-recharge-trigger {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: #ffffff;
            border: none;
            padding: 12px 22px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 13.5px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.35);
            transition: all 0.2s ease;
        }
        .btn-recharge-trigger:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(245, 158, 11, 0.45);
        }

        /* KPI Metric Cards */
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }
        .kpi-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 18px 20px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.02);
        }
        .kpi-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }
        .kpi-val { font-size: 22px; font-weight: 800; color: #0f172a; line-height: 1.2; }
        .kpi-lbl { font-size: 12px; font-weight: 600; color: #64748b; margin-top: 3px; }


        /* Card Container */
        .table-card {
            background: #ffffff;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0,0,0,0.02);
            margin-bottom: 30px;
        }
        .table-toolbar {
            padding: 16px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            border-bottom: 1px solid #f1f5f9;
            flex-wrap: wrap;
        }
        .search-box {
            position: relative;
            min-width: 280px;
            flex: 1;
            max-width: 420px;
        }
        .search-box i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 14px;
        }
        .search-box input {
            width: 100%;
            padding: 9px 12px 9px 36px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            font-size: 13px;
            outline: none;
            transition: border-color 0.15s;
        }
        .search-box input:focus { border-color: #d97706; }

        /* Tables */
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th { background-color: #f8fafc; padding: 13px 18px; font-size: 11.5px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.3px; border-bottom: 1px solid #e2e8f0; }
        td { padding: 14px 18px; font-size: 13.5px; color: #334155; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
        tbody tr:hover { background-color: #fafbfc; }

        .badge-paid { background: #dcfce7; color: #15803d; padding: 4px 10px; border-radius: 20px; font-size: 11.5px; font-weight: 700; display: inline-flex; align-items: center; gap: 4px; }
        .badge-pending { background: #fef3c7; color: #b45309; padding: 4px 10px; border-radius: 20px; font-size: 11.5px; font-weight: 700; }
        .badge-approved { background: #dbeafe; color: #1e40af; padding: 4px 10px; border-radius: 20px; font-size: 11.5px; font-weight: 700; }
        .badge-sent { background: #dcfce7; color: #15803d; padding: 4px 10px; border-radius: 20px; font-size: 11.5px; font-weight: 700; }
        .badge-rejected { background: #fef2f2; color: #b91c1c; padding: 4px 10px; border-radius: 20px; font-size: 11.5px; font-weight: 700; }

        .btn-act { padding: 6px 12px; font-size: 12px; font-weight: 700; border-radius: 6px; border: none; cursor: pointer; transition: opacity 0.15s; }
        .btn-act:hover { opacity: 0.9; }

        /* Modal Overlays */
        .modal-overlay {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(15, 23, 42, 0.65);
            backdrop-filter: blur(4px);
            z-index: 9999;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .modal-overlay.active { display: flex; }
        .modal-box {
            background: #ffffff;
            border-radius: 16px;
            width: 100%;
            max-width: 620px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 20px 40px rgba(0,0,0,0.25);
            animation: modalFadeIn 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        }
        @keyframes modalFadeIn {
            from { opacity: 0; transform: scale(0.96) translateY(10px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }
        .modal-header {
            padding: 20px 24px;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .modal-title { font-size: 17px; font-weight: 800; color: #0f172a; margin: 0; display: flex; align-items: center; gap: 10px; }
        .modal-close-btn {
            background: #f1f5f9;
            border: none;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            font-size: 15px;
            cursor: pointer;
            color: #64748b;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.15s;
        }
        .modal-close-btn:hover { background: #e2e8f0; color: #0f172a; }
        .modal-body { padding: 24px; }
        
        .form-group { margin-bottom: 18px; }
        .form-label { display: block; font-size: 12.5px; font-weight: 700; color: #334155; margin-bottom: 6px; }
        .form-control {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 13.5px;
            outline: none;
            box-sizing: border-box;
            background: #ffffff;
        }
        .form-control:focus { border-color: #f59e0b; box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15); }

        .btn-cancel {
            padding: 10px 18px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #475569;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
        }
        .btn-submit-recharge {
            padding: 10px 24px;
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: #ffffff;
            border: none;
            border-radius: 8px;
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
        }

        .admin-footer { padding: 20px 32px; background: #ffffff; border-top: 1px solid #e2e8f0; text-align: center; font-size: 13px; color: #64748b; }

        @media (max-width: 768px) {
            .content-container { padding: 16px !important; }
            .gw-header-banner { padding: 20px; }
            .search-box { min-width: 100%; }
        }

        /* Printable Invoice Receipt */
        @media print {
            body * { visibility: hidden; }
            #invoicePrintArea, #invoicePrintArea * { visibility: visible; }
            #invoicePrintArea { position: absolute; left: 0; top: 0; width: 100%; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>
    <?php $this->load->view('admin/includes/sidebar'); ?>
    <div class="main-wrapper">
        <?php $this->load->view('admin/includes/header'); ?>
        <main class="content-container">

            <!-- Toast Messages -->
            <?php if (!empty($success)): ?>
                <div class="alert-success">
                    <i class="fa-solid fa-circle-check" style="font-size: 17px; color: #10b981;"></i>
                    <span><?php echo htmlspecialchars($success); ?></span>
                </div>
            <?php endif; ?>
            <?php if (!empty($error)): ?>
                <div class="alert-danger">
                    <i class="fa-solid fa-circle-exclamation" style="font-size: 17px; color: #ef4444;"></i>
                    <span><?php echo htmlspecialchars($error); ?></span>
                </div>
            <?php endif; ?>

            <!-- Header Banner -->
            <div class="gw-header-banner">
                <div class="gw-header-info">
                    <div class="gw-header-icon">
                        <i class="fa-solid fa-coins"></i>
                    </div>
                    <div class="gw-header-text">
                        <h2>Institute SMS Purchases & Recharge Management</h2>
                        <p>Complete history of SMS package purchases by schools, automatic gateway payments, and direct manual recharge console.</p>
                    </div>
                </div>
                <div>
                    <button type="button" class="btn-recharge-trigger" onclick="openManualRechargeModal()">
                        <i class="fa-solid fa-plus-circle"></i> Manual SMS Recharge
                    </button>
                </div>
            </div>

            <!-- KPI Summary Cards -->
            <div class="kpi-grid">
                <div class="kpi-card">
                    <div class="kpi-icon" style="background: #fef3c7; color: #d97706;">
                        <i class="fa-solid fa-envelope-circle-check"></i>
                    </div>
                    <div>
                        <div class="kpi-val"><?php echo number_format($metrics['total_sms_sold']); ?></div>
                        <div class="kpi-lbl">Total SMS Purchased</div>
                    </div>
                </div>
                <div class="kpi-card">
                    <div class="kpi-icon" style="background: #ecfdf5; color: #059669;">
                        <i class="fa-solid fa-bangladeshi-taka-sign"></i>
                    </div>
                    <div>
                        <div class="kpi-val">৳<?php echo number_format($metrics['total_revenue'], 2); ?></div>
                        <div class="kpi-lbl">Total SMS Revenue</div>
                    </div>
                </div>
                <div class="kpi-card">
                    <div class="kpi-icon" style="background: #eff6ff; color: #2563eb;">
                        <i class="fa-solid fa-receipt"></i>
                    </div>
                    <div>
                        <div class="kpi-val"><?php echo number_format($metrics['total_recharges']); ?></div>
                        <div class="kpi-lbl">Total Recharges Recorded</div>
                    </div>
                </div>
            </div>

            <!-- Tab 1: Institute SMS Purchase History -->
            <div id="sectionPurchases" class="table-card">
                <div class="table-toolbar">
                    <div style="font-weight: 800; font-size: 15px; color: #0f172a; display: flex; align-items: center; gap: 8px;">
                        <i class="fa-solid fa-list-check" style="color: #d97706;"></i> Institute SMS Purchases & Recharge Logs
                    </div>
                    <div class="search-box">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" id="purchaseSearchInput" placeholder="Search by School, Invoice No, TrxID..." onkeyup="filterPurchasesTable()">
                    </div>
                </div>

                <div style="width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch;">
                    <table id="purchasesTable" style="min-width: 980px;">
                        <thead>
                            <tr>
                                <th>Date & Time</th>
                                <th>Institution / Branch</th>
                                <th>Invoice No</th>
                                <th>Package / Type</th>
                                <th style="text-align: right;">SMS Qty</th>
                                <th style="text-align: right;">Rate</th>
                                <th style="text-align: right;">Amount</th>
                                <th>Payment Method & Trx</th>
                                <th>Validity</th>
                                <th>Status</th>
                                <th style="text-align: center;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($purchases)): ?>
                                <tr>
                                    <td colspan="11" style="text-align: center; padding: 48px; color: #94a3b8;">
                                        <i class="fa-solid fa-receipt" style="font-size: 36px; color: #cbd5e1; margin-bottom: 12px; display: block;"></i>
                                        No institute SMS recharge history recorded yet. Use the <strong>Manual SMS Recharge</strong> button above to credit any school.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($purchases as $p): ?>
                                    <tr class="purchase-row">
                                        <td style="white-space: nowrap;">
                                            <div style="font-weight: 700; color: #0f172a; font-size: 13px;"><?php echo date('d M, Y', strtotime($p->created_at)); ?></div>
                                            <div style="font-size: 11.5px; color: #64748b;"><?php echo date('h:i A', strtotime($p->created_at)); ?></div>
                                        </td>
                                        <td>
                                            <div style="font-weight: 700; color: #0f172a;"><?php echo htmlspecialchars($p->branch_name ?: ($p->school_name ?: 'Institution #' . $p->institution_id)); ?></div>
                                            <div style="font-size: 11.5px; color: #64748b;">
                                                Bal: <strong style="color: #2563eb;"><?php echo number_format($p->current_balance ?? 0); ?> SMS</strong>
                                                <?php if(!empty($p->institution_phone)): ?> &bull; <?php echo htmlspecialchars((string)($p->institution_phone ?? '')); ?><?php endif; ?>
                                            </div>
                                        </td>
                                        <td>
                                            <span style="font-family: monospace; font-weight: 700; font-size: 12px; color: #b45309; background: #fffbeb; padding: 3px 7px; border-radius: 6px; border: 1px solid #fef3c7;">
                                                <?php echo htmlspecialchars((string)($p->invoice_no ?? '')); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div style="font-weight: 700; color: #1e293b; font-size: 13px;"><?php echo htmlspecialchars((string)($p->package_name ?? '')); ?></div>
                                            <div style="font-size: 11px; color: #64748b;">By: <?php echo htmlspecialchars($p->purchased_by ?: 'Super Admin'); ?></div>
                                        </td>
                                        <td style="text-align: right; font-weight: 800; color: #0f172a; font-size: 14px;">
                                            +<?php echo number_format(floatval($p->sms_quantity ?? 0)); ?>
                                        </td>
                                        <td style="text-align: right; color: #475569; font-size: 13px;">
                                            ৳<?php echo number_format(floatval($p->rate_per_sms ?? 0), 2); ?>
                                        </td>
                                        <td style="text-align: right; font-weight: 800; color: #059669; font-size: 14px;">
                                            ৳<?php echo number_format(floatval($p->total_price ?? 0), 2); ?>
                                        </td>
                                        <td>
                                            <div style="font-weight: 700; display: flex; align-items: center; gap: 5px; font-size: 12.5px;">
                                                <i class="fa-solid fa-credit-card" style="color: #64748b; font-size: 11px;"></i>
                                                <?php echo htmlspecialchars((string)($p->payment_method ?? '')); ?>
                                            </div>
                                            <div style="font-size: 11px; font-family: monospace; color: #64748b;">
                                                Trx: <?php echo htmlspecialchars((string)($p->transaction_id ?? '')); ?>
                                            </div>
                                        </td>
                                        <td>
                                            <div style="font-weight: 700; color: #334155; font-size: 12.5px;"><?php echo $p->validity_days; ?> Days</div>
                                            <div style="font-size: 11px; color: #64748b;">Exp: <?php echo date('d M, Y', strtotime($p->expiry_date)); ?></div>
                                        </td>
                                        <td>
                                            <span class="badge-paid">
                                                <i class="fa-solid fa-circle-check"></i> <?php echo ucfirst((string)($p->payment_status ?? '')); ?>
                                            </span>
                                        </td>
                                        <td style="text-align: center; white-space: nowrap;">
                                            <button type="button" 
                                                    onclick='viewInvoiceModal(<?php echo json_encode($p); ?>)' 
                                                    class="btn-act" 
                                                    style="background: #f1f5f9; color: #334155; border: 1px solid #cbd5e1;">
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

            <!-- SMS Broadcast Requests (from sms_requests table) -->
            <div id="sectionBroadcastRequests" class="table-card">
                <div class="table-toolbar">
                    <div style="font-weight: 800; font-size: 15px; color: #0f172a; display: flex; align-items: center; gap: 8px;">
                        <i class="fa-solid fa-comment-sms" style="color: #d97706;"></i> SMS Broadcast Requests
                        <?php if (!empty($metrics['pending_requests'])): ?>
                            <span class="badge-pending"><?php echo intval($metrics['pending_requests']); ?> Pending</span>
                        <?php endif; ?>
                    </div>
                </div>
                <div style="width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch;">
                    <table style="min-width: 780px;">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Phone Number</th>
                                <th>Message</th>
                                <th>Gateway</th>
                                <th>Status</th>
                                <th style="text-align: center;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($requests)): ?>
                                <tr>
                                    <td colspan="6" style="text-align: center; padding: 36px; color: #94a3b8;">
                                        No SMS broadcast requests found.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($requests as $r): ?>
                                    <?php $req_status = strtolower((string)($r->status ?? 'pending')); ?>
                                    <tr>
                                        <td style="font-weight: 700; color: #334155;">#<?php echo intval($r->id); ?></td>
                                        <td style="font-family: monospace; font-weight: 700; color: #0f172a; white-space: nowrap;"><?php echo htmlspecialchars((string)($r->phone_number ?? '')); ?></td>
                                        <td style="max-width: 340px; color: #334155; font-size: 13px;"><?php echo htmlspecialchars((string)($r->message ?? '')); ?></td>
                                        <td style="color: #64748b; font-size: 12.5px;"><?php echo htmlspecialchars((string)($r->gateway_name ?? 'SMS Nur-Lab Official')); ?></td>
                                        <td>
                                            <?php if ($req_status === 'pending'): ?>
                                                <span class="badge-pending">Pending</span>
                                            <?php elseif ($req_status === 'approved' || $req_status === 'sent'): ?>
                                                <span class="badge-paid"><?php echo ucfirst($req_status); ?></span>
                                            <?php else: ?>
                                                <span style="background: #fee2e2; color: #991b1b; padding: 4px 10px; border-radius: 20px; font-size: 11.5px; font-weight: 700;"><?php echo ucfirst($req_status); ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td style="text-align: center; white-space: nowrap;">
                                            <?php if ($req_status === 'pending'): ?>
                                                <form method="POST" action="<?php echo site_url('admin/sms_requests'); ?>" style="display: inline;">
                                                    <input type="hidden" name="id" value="<?php echo intval($r->id); ?>">
                                                    <button type="submit" name="action" value="approve" class="btn-act" style="background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0;">Approve</button>
                                                    <button type="submit" name="action" value="reject" class="btn-act" style="background: #fef2f2; color: #991b1b; border: 1px solid #fecaca;">Reject</button>
                                                </form>
                                            <?php endif; ?>
                                            <?php if ($req_status === 'pending' || $req_status === 'approved'): ?>
                                                <form method="POST" action="<?php echo site_url('admin/sms_requests'); ?>" style="display: inline;">
                                                    <input type="hidden" name="id" value="<?php echo intval($r->id); ?>">
                                                    <button type="submit" name="action" value="send_now" class="btn-act" style="background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe;">Send Now</button>
                                                </form>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>


        </main>
        <footer class="admin-footer">&copy; <?php echo date('Y'); ?> Edu Nur-Lab. All rights reserved.</footer>
    </div>

    <!-- Manual SMS Recharge Modal -->
    <div class="modal-overlay" id="manualRechargeModal">
        <div class="modal-box">
            <div class="modal-header">
                <h3 class="modal-title">
                    <span style="width: 32px; height: 32px; border-radius: 8px; background: #fffbeb; color: #d97706; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                        <i class="fa-solid fa-bolt"></i>
                    </span>
                    Manual Institute SMS Recharge
                </h3>
                <button type="button" class="modal-close-btn" onclick="closeManualRechargeModal()">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <form method="POST" action="<?php echo site_url('admin/sms_requests'); ?>" id="manualRechargeForm">
                <input type="hidden" name="action" value="manual_recharge">
                <div class="modal-body">
                    <!-- Institution Selector -->
                    <div class="form-group">
                        <label class="form-label">Select Institution / School <span style="color: #ef4444;">*</span></label>
                        <select name="institution_id" id="selInstitution" class="form-control" required onchange="onInstitutionSelect(this)">
                            <option value="">-- Choose Institution --</option>
                            <?php foreach ($institutions as $inst): ?>
                                <?php 
                                    $displayName = !empty($inst->branch_name) ? $inst->branch_name : $inst->school_name;
                                    $balText = number_format($inst->sms_balance ?? 0) . ' SMS';
                                ?>
                                <option value="<?php echo $inst->id; ?>" 
                                        data-balance="<?php echo intval($inst->sms_balance ?? 0); ?>" 
                                        data-name="<?php echo htmlspecialchars($displayName); ?>"
                                        data-expiry="<?php echo htmlspecialchars($inst->sms_expiry_date ?? ''); ?>">
                                    <?php echo htmlspecialchars($displayName); ?> (Current: <?php echo $balText; ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div id="instBalanceBadge" style="margin-top: 6px; font-size: 12px; color: #64748b; display: none;">
                            Current Balance: <strong id="curBalText" style="color: #2563eb;">0 SMS</strong> &bull; Expiry: <span id="curExpText">N/A</span>
                        </div>
                    </div>

                    <!-- Quantity & Rate Grid -->
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                        <div class="form-group">
                            <label class="form-label">SMS Quantity <span style="color: #ef4444;">*</span></label>
                            <input type="number" name="sms_quantity" id="inputSmsQty" class="form-control" value="1000" min="1" step="1" required oninput="recalculateTotals()">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Rate Per SMS (৳)</label>
                            <input type="number" name="rate_per_sms" id="inputRatePerSms" class="form-control" value="<?php echo number_format($default_rate, 2, '.', ''); ?>" min="0.01" step="0.01" required oninput="recalculateTotals()">
                        </div>
                    </div>

                    <!-- Total Amount & Validity Grid -->
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                        <div class="form-group">
                            <label class="form-label">Total Amount (৳)</label>
                            <input type="number" name="total_price" id="inputTotalPrice" class="form-control" value="<?php echo number_format(1000 * $default_rate, 2, '.', ''); ?>" min="0" step="0.01" style="font-weight: 700; color: #059669;">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Validity (Days)</label>
                            <input type="number" name="validity_days" id="inputValidityDays" class="form-control" value="180" min="1" required>
                        </div>
                    </div>

                    <!-- Payment Method & Custom Transaction ID -->
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                        <div class="form-group">
                            <label class="form-label">Payment Method / Channel</label>
                            <select name="payment_method" class="form-control">
                                <option value="Manual Admin Recharge">Manual Admin Recharge</option>
                                <option value="Cash / Office Deposit">Cash / Office Deposit</option>
                                <option value="Bank Transfer">Bank Transfer</option>
                                <option value="bKash (Manual)">bKash (Manual)</option>
                                <option value="Nagad (Manual)">Nagad (Manual)</option>
                                <option value="Complementary / Promotional">Complementary / Free Credit</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Reference / Transaction ID</label>
                            <input type="text" name="transaction_id" class="form-control" placeholder="Auto-generated if blank">
                        </div>
                    </div>

                    <!-- Notes -->
                    <div class="form-group" style="margin-bottom: 24px;">
                        <label class="form-label">Admin Notes / Remarks (Optional)</label>
                        <input type="text" name="notes" class="form-control" placeholder="e.g. Approved by accounts, deposit ref #1042">
                    </div>

                    <div style="display: flex; gap: 12px; justify-content: flex-end;">
                        <button type="button" class="btn-cancel" onclick="closeManualRechargeModal()">Cancel</button>
                        <button type="submit" class="btn-submit-recharge">
                            <i class="fa-solid fa-circle-check"></i> Confirm & Credit SMS
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Invoice Receipt Modal -->
    <div class="modal-overlay" id="adminInvoiceModal">
        <div class="modal-box" style="max-width: 650px;">
            <div class="modal-header">
                <h3 class="modal-title">
                    <i class="fa-solid fa-file-invoice" style="color: #f59e0b;"></i> SMS Purchase Receipt
                </h3>
                <button type="button" class="modal-close-btn" onclick="closeAdminInvoiceModal()">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <div class="modal-body">
                <!-- Printable Receipt -->
                <div id="invoicePrintArea">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #f1f5f9; padding-bottom: 16px; margin-bottom: 16px;">
                        <div>
                            <h2 style="font-size: 18px; font-weight: 800; color: #0f172a; margin: 0;" id="invSchoolName">
                                Institution Name
                            </h2>
                            <p style="font-size: 12px; color: #64748b; margin: 4px 0 0 0;">
                                Official SMS Credit Billing Receipt &bull; Edu Nur-Lab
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
                            <div><strong>New Expiry Date:</strong> <span id="invModalExpDate">12 Oct, 2027</span></div>
                            <div><strong>Purchased By:</strong> <span id="invModalPurchasedBy">Admin</span></div>
                            <div><strong>Notes:</strong> <span id="invModalNotes">N/A</span></div>
                        </div>
                    </div>

                    <div style="text-align: center; font-size: 11.5px; color: #94a3b8;">
                        This is an official computer-generated receipt from Edu Nur-Lab Management System.
                    </div>
                </div>

                <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 18px;" class="no-print">
                    <button type="button" class="btn-cancel" onclick="closeAdminInvoiceModal()">Close</button>
                    <button type="button" class="btn-submit-recharge" onclick="window.print()">
                        <i class="fa-solid fa-print"></i> Print Receipt
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Page Scripts -->
    <script>
    function openManualRechargeModal() {
        document.getElementById('manualRechargeModal').classList.add('active');
    }
    function closeManualRechargeModal() {
        document.getElementById('manualRechargeModal').classList.remove('active');
    }

    function onInstitutionSelect(sel) {
        const opt = sel.options[sel.selectedIndex];
        const badge = document.getElementById('instBalanceBadge');
        if (sel.value && opt) {
            const bal = opt.getAttribute('data-balance') || 0;
            const exp = opt.getAttribute('data-expiry') || 'Not set';
            document.getElementById('curBalText').innerText = Number(bal).toLocaleString() + ' SMS';
            document.getElementById('curExpText').innerText = exp ? exp : 'No active pack';
            badge.style.display = 'block';
        } else {
            badge.style.display = 'none';
        }
    }

    function recalculateTotals() {
        const qty = parseInt(document.getElementById('inputSmsQty').value) || 0;
        const rate = parseFloat(document.getElementById('inputRatePerSms').value) || 0;
        const total = (qty * rate).toFixed(2);
        document.getElementById('inputTotalPrice').value = total;

        // Auto-adjust validity recommendation
        if (qty >= 2000) {
            document.getElementById('inputValidityDays').value = 365;
        } else {
            document.getElementById('inputValidityDays').value = 180;
        }
    }

    function filterPurchasesTable() {
        const query = document.getElementById('purchaseSearchInput').value.toLowerCase();
        const rows = document.querySelectorAll('#purchasesTable tbody tr.purchase-row');
        rows.forEach(row => {
            const text = row.innerText.toLowerCase();
            row.style.display = text.includes(query) ? '' : 'none';
        });
    }

    function viewInvoiceModal(item) {
        document.getElementById('invSchoolName').innerText = item.branch_name || item.school_name || ('Institution #' + item.institution_id);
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
        document.getElementById('invModalPurchasedBy').innerText = item.purchased_by || 'Super Admin';
        document.getElementById('invModalNotes').innerText = item.notes || 'Recharged via Super Admin console';

        document.getElementById('adminInvoiceModal').classList.add('active');
    }

    function closeAdminInvoiceModal() {
        document.getElementById('adminInvoiceModal').classList.remove('active');
    }

    window.onclick = function(e) {
        const m1 = document.getElementById('manualRechargeModal');
        const m2 = document.getElementById('adminInvoiceModal');
        if (e.target === m1) m1.classList.remove('active');
        if (e.target === m2) m2.classList.remove('active');
    };
    </script>
</body>
</html>
