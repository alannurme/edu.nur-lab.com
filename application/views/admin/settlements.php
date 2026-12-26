<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('admin/includes/head', array('page_title' => 'Gateway Settlements & Payouts')); ?>
    <style>
        .content-body {
            padding: 32px;
            flex: 1;
            background-color: #f8fafc;
        }

        .stats-grid-4 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 20px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: #ffffff;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            padding: 20px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.05);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .card-panel {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            padding: 28px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.03);
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        table {
            width: 100%;
            min-width: 950px;
            border-collapse: separate;
            border-spacing: 0 8px;
            text-align: left;
        }

        th {
            font-size: 11px;
            font-weight: 800;
            color: #64748b;
            text-transform: uppercase;
            padding: 12px 14px;
            border-bottom: 1px solid #e2e8f0;
        }

        td {
            padding: 14px 14px;
            font-size: 13px;
            border-top: 1px solid #f1f5f9;
            border-bottom: 1px solid #f1f5f9;
            color: #1e293b;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: capitalize;
        }

        .status-settled { background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; }
        .status-pending { background: #fffbeb; color: #d97706; border: 1px solid #fde68a; }
        .status-processing { background: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe; }
        .status-rejected { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }

        .btn-add {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #ffffff;
            padding: 10px 18px;
            border: none;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
            transition: all 0.2s;
        }

        .btn-add:hover {
            box-shadow: 0 6px 18px rgba(37, 99, 235, 0.35);
            transform: translateY(-1px);
        }

        /* Modal Overlay */
        .modal-overlay {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(15, 23, 42, 0.6);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            padding: 16px;
            box-sizing: border-box;
            backdrop-filter: blur(4px);
        }

        .modal-overlay.show { display: flex; }

        .modal-box {
            background: #ffffff;
            width: 100%;
            max-width: 600px;
            border-radius: 16px;
            padding: 28px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            box-sizing: border-box;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 14px;
            border-bottom: 1px solid #f1f5f9;
        }

        .modal-header h3 { font-size: 18px; font-weight: 800; color: #0f172a; margin: 0; }
        .close-modal { font-size: 22px; color: #94a3b8; cursor: pointer; border: none; background: none; }

        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-size: 13px; font-weight: 700; color: #475569; margin-bottom: 6px; }

        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 13px;
            outline: none;
            box-sizing: border-box;
            background: #ffffff;
            color: #0f172a;
        }

        .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .form-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }

        .admin-footer { padding: 20px 32px; background: #ffffff; border-top: 1px solid #e2e8f0; text-align: center; font-size: 13px; color: #64748b; }
    </style>
</head>
<body>

    <!-- Sidebar Navigation -->
    <?php $this->load->view('admin/includes/sidebar'); ?>

    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <!-- Header Bar -->
        <?php $this->load->view('admin/includes/header'); ?>

        <main class="content-body">
            <div style="margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
                <div>
                    <h1 style="font-size: 24px; font-weight: 800; color: #0f172a; margin: 0 0 6px 0;">Institution Settlements &amp; Payouts</h1>
                    <p style="font-size: 14px; color: #64748b; margin: 0;">Manage institute revenue settlements, gateway fee deductions (<?php echo htmlspecialchars(!empty($gateway_info->charge_percentage) ? $gateway_info->charge_percentage : '2.00'); ?>% fee), and net payable balances.</p>
                </div>

                <div style="display: flex; gap: 10px;">
                    <a href="<?php echo site_url('admin/payment_methods'); ?>" style="background: #ffffff; border: 1px solid #cbd5e1; color: #334155; padding: 10px 16px; border-radius: 10px; font-size: 13px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                        <i class="fa-solid fa-sliders"></i> Edit Fee Rate (<?php echo htmlspecialchars(!empty($gateway_info->charge_percentage) ? $gateway_info->charge_percentage : '2.00'); ?>%)
                    </a>
                    <button type="button" class="btn-add" id="openNewSettlementBtn">
                        <i class="fa-solid fa-plus"></i> Generate Settlement
                    </button>
                </div>
            </div>

            <?php if(!empty($success)): ?>
                <div style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #047857; padding: 14px 18px; border-radius: 12px; font-size: 14px; font-weight: 600; margin-bottom: 24px; display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-circle-check" style="font-size: 18px;"></i> <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>

            <!-- Stats Overview -->
            <div class="stats-grid-4">
                <div class="stat-card">
                    <div>
                        <div style="font-size: 11px; font-weight: 800; color: #64748b; text-transform: uppercase;">Total Gross Settled</div>
                        <div style="font-size: 24px; font-weight: 800; color: #0f172a; margin-top: 4px;">৳ <?php echo number_format($total_gross_settled, 2); ?></div>
                    </div>
                    <div class="stat-icon" style="background: #eff6ff; color: #2563eb;">
                        <i class="fa-solid fa-sack-dollar"></i>
                    </div>
                </div>

                <div class="stat-card">
                    <div>
                        <div style="font-size: 11px; font-weight: 800; color: #64748b; text-transform: uppercase;">Gateway Fees Earned</div>
                        <div style="font-size: 24px; font-weight: 800; color: #059669; margin-top: 4px;">৳ <?php echo number_format($total_fee_collected, 2); ?></div>
                    </div>
                    <div class="stat-icon" style="background: #ecfdf5; color: #059669;">
                        <i class="fa-solid fa-percent"></i>
                    </div>
                </div>

                <div class="stat-card">
                    <div>
                        <div style="font-size: 11px; font-weight: 800; color: #64748b; text-transform: uppercase;">Pending Payouts</div>
                        <div style="font-size: 24px; font-weight: 800; color: #d97706; margin-top: 4px;">৳ <?php echo number_format($total_pending_payout, 2); ?></div>
                    </div>
                    <div class="stat-icon" style="background: #fffbeb; color: #d97706;">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                    </div>
                </div>

                <div class="stat-card">
                    <div>
                        <div style="font-size: 11px; font-weight: 800; color: #64748b; text-transform: uppercase;">Applied Gateway Fee</div>
                        <div style="font-size: 24px; font-weight: 800; color: #4f46e5; margin-top: 4px;">
                            <?php echo htmlspecialchars(!empty($gateway_info->charge_percentage) ? $gateway_info->charge_percentage : '2.00'); ?>%
                        </div>
                    </div>
                    <div class="stat-icon" style="background: #eef2ff; color: #4f46e5;">
                        <i class="fa-solid fa-receipt"></i>
                    </div>
                </div>
            </div>

            <!-- Settlements Table Card -->
            <div class="card-panel">
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr style="background: #f8fafc; border-radius: 8px;">
                                <th style="border-top-left-radius: 8px; border-bottom-left-radius: 8px;">Settlement ID</th>
                                <th>Institution</th>
                                <th>Gross Amount</th>
                                <th>Fee Deducted</th>
                                <th>Net Payable (৳)</th>
                                <th>Method / Account</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th style="text-align: center; border-top-right-radius: 8px; border-bottom-right-radius: 8px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($settlements)): ?>
                                <?php foreach($settlements as $s): ?>
                                    <tr style="background: #ffffff; box-shadow: 0 1px 3px rgba(0,0,0,0.03);">
                                        <td style="border-top-left-radius: 8px; border-bottom-left-radius: 8px; border-left: 1px solid #e2e8f0; font-family: monospace; font-weight: 700; color: #2563eb;">
                                            <?php echo htmlspecialchars((string)($s->settlement_id ?? '')); ?>
                                        </td>
                                        <td style="font-weight: 700; color: #0f172a;">
                                            <?php echo htmlspecialchars((string)($s->school_name ?? '')); ?>
                                        </td>
                                        <td style="font-weight: 700; color: #475569;">
                                            ৳ <?php echo number_format(floatval($s->total_gross_amount ?? 0), 2); ?>
                                        </td>
                                        <td style="color: #dc2626; font-weight: 700;">
                                            - ৳ <?php echo number_format(floatval($s->gateway_fee_amount ?? 0), 2); ?>
                                            <div style="font-size: 10px; color: #64748b; font-weight: 600;"><?php echo htmlspecialchars((string)($s->charge_rate_applied ?? '')); ?></div>
                                        </td>
                                        <td style="font-weight: 900; color: #059669; font-size: 14px;">
                                            ৳ <?php echo number_format(floatval($s->net_payable_amount ?? 0), 2); ?>
                                        </td>
                                        <td style="max-width: 220px;">
                                            <div style="font-weight: 700; color: #0f172a;"><?php echo htmlspecialchars($s->payment_method ?: 'Bank Transfer'); ?></div>
                                            <div style="font-size: 11px; color: #64748b; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"><?php echo htmlspecialchars($s->account_details ?: 'N/A'); ?></div>
                                        </td>
                                        <td>
                                            <span class="status-badge status-<?php echo strtolower((string)($s->status ?? '')); ?>">
                                                <i class="fa-solid fa-circle" style="font-size: 6px;"></i> <?php echo ucfirst((string)($s->status ?? '')); ?>
                                            </span>
                                        </td>
                                        <td style="font-size: 12px; color: #64748b;">
                                            <?php echo date('d M, Y', strtotime($s->request_date)); ?>
                                        </td>
                                        <td style="text-align: center; border-top-right-radius: 8px; border-bottom-right-radius: 8px; border-right: 1px solid #e2e8f0;">
                                            <button type="button" onclick="openUpdateModal(<?php echo htmlspecialchars(json_encode($s)); ?>)" style="background: #f1f5f9; color: #334155; padding: 6px 12px; border-radius: 6px; border: 1px solid #cbd5e1; font-size: 11px; font-weight: 700; cursor: pointer;">
                                                <i class="fa-solid fa-pen-to-square"></i> Status
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="9" style="text-align: center; padding: 36px; color: #94a3b8;">
                                        <i class="fa-solid fa-hand-holding-dollar" style="font-size: 32px; margin-bottom: 8px; display: block;"></i>
                                        No settlement requests found yet.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>

        <footer class="admin-footer">&copy; <?php echo date('Y'); ?> Edu Nur-Lab. All rights reserved.</footer>
    </div>

    <!-- Create Settlement Modal -->
    <div class="modal-overlay" id="createSettlementModal">
        <div class="modal-box">
            <div class="modal-header">
                <h3><i class="fa-solid fa-plus-circle" style="color: #2563eb; margin-right: 8px;"></i> Generate Settlement Payout</h3>
                <button type="button" class="close-modal" id="closeCreateModalBtn">&times;</button>
            </div>

            <form action="<?php echo site_url('admin/settlements'); ?>" method="POST">
                <input type="hidden" name="action" value="create_settlement">

                <div class="form-group">
                    <label>Select Institution <span style="color: #ef4444;">*</span></label>
                    <select name="institution_id" id="modalInstSelect" required>
                        <option value="">-- Choose Institution --</option>
                        <?php if(!empty($institutions_list)): ?>
                            <?php foreach($institutions_list as $inst_row): ?>
                                <option value="<?php echo $inst_row->id; ?>">
                                    <?php echo htmlspecialchars((string)($inst_row->school_name ?? '')); ?> (<?php echo htmlspecialchars($inst_row->branch_name ?: 'Main'); ?>)
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label>Gross Collected Amount (৳) <span style="color: #ef4444;">*</span></label>
                        <input type="number" step="0.01" name="gross_amount" id="modalGrossAmount" placeholder="e.g. 50000.00" required oninput="calcNetPreview()">
                    </div>

                    <div class="form-group">
                        <label>Payout Method</label>
                        <select name="payment_method">
                            <option value="Bank Transfer">Bank Transfer (BEFTN/NPSB)</option>
                            <option value="bKash Merchant">bKash Merchant Disburse</option>
                            <option value="Nagad Business">Nagad Business Payout</option>
                            <option value="Cash / Cheque">Cash / Cheque</option>
                        </select>
                    </div>
                </div>

                <!-- Live Fee Calculation Preview Box -->
                <div style="background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 10px; padding: 14px; margin-bottom: 16px;">
                    <div style="display: flex; justify-content: space-between; font-size: 12px; margin-bottom: 6px; color: #475569;">
                        <span>Applied Gateway Fee:</span>
                        <strong id="previewFeeRate"><?php echo htmlspecialchars(!empty($gateway_info->charge_percentage) ? $gateway_info->charge_percentage : '2.00'); ?>%</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between; font-size: 12px; margin-bottom: 6px; color: #dc2626;">
                        <span>Estimated Fee Deduction:</span>
                        <strong id="previewFeeAmt">৳ 0.00</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between; font-size: 14px; font-weight: 800; color: #059669; border-top: 1px solid #e2e8f0; padding-top: 6px;">
                        <span>Estimated Net Payout:</span>
                        <strong id="previewNetAmt">৳ 0.00</strong>
                    </div>
                </div>

                <div class="form-group">
                    <label>Bank Account / Mobile Banking Number</label>
                    <textarea name="account_details" rows="2" placeholder="e.g. Bank: Islami Bank, A/C: 2050123456789, Branch: Mirpur"></textarea>
                </div>

                <div class="form-group">
                    <label>Notes / Memo</label>
                    <input type="text" name="notes" placeholder="Optional reference notes">
                </div>

                <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 20px; border-top: 1px solid #f1f5f9; padding-top: 14px;">
                    <button type="button" class="close-modal" id="cancelCreateModalBtn" style="font-size: 13px; font-weight: 700; padding: 8px 16px; border-radius: 8px; border: 1px solid #cbd5e1; background: #ffffff; color: #475569;">Cancel</button>
                    <button type="submit" class="btn-add">Generate &amp; Deduct Fee</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Update Settlement Status Modal -->
    <div class="modal-overlay" id="updateSettlementModal">
        <div class="modal-box">
            <div class="modal-header">
                <h3><i class="fa-solid fa-pen-to-square" style="color: #2563eb; margin-right: 8px;"></i> Update Settlement Status</h3>
                <button type="button" class="close-modal" id="closeUpdateModalBtn">&times;</button>
            </div>

            <form action="<?php echo site_url('admin/settlements'); ?>" method="POST">
                <input type="hidden" name="action" value="update_status">
                <input type="hidden" name="settlement_db_id" id="editSettleDbId">

                <div style="background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 10px; padding: 12px; margin-bottom: 16px;">
                    <div style="font-weight: 800; color: #1e3a8a; font-size: 14px;" id="editModalInstName">Institute</div>
                    <div style="font-size: 12px; color: #3b82f6; margin-top: 4px;">
                        Settlement ID: <span id="editModalSettleId" style="font-weight: 700;"></span> | Net: <strong id="editModalNetAmt"></strong>
                    </div>
                </div>

                <div class="form-group">
                    <label>Settlement Status</label>
                    <select name="status" id="editModalStatusSelect" required>
                        <option value="pending">Pending</option>
                        <option value="processing">Processing</option>
                        <option value="settled">Settled (Paid out)</option>
                        <option value="rejected">Rejected</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Bank Trx Reference / Bank Slip No</label>
                    <input type="text" name="trx_reference" id="editModalTrxRef" placeholder="e.g. TRXR99182312 or Bank Slip #482">
                </div>

                <div class="form-group">
                    <label>Admin Notes</label>
                    <textarea name="notes" id="editModalNotes" rows="2" placeholder="Notes or remarks"></textarea>
                </div>

                <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 20px; border-top: 1px solid #f1f5f9; padding-top: 14px;">
                    <button type="button" class="close-modal" id="cancelUpdateModalBtn" style="font-size: 13px; font-weight: 700; padding: 8px 16px; border-radius: 8px; border: 1px solid #cbd5e1; background: #ffffff; color: #475569;">Cancel</button>
                    <button type="submit" class="btn-add">Save Status</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const feeRatePercent = <?php echo floatval(!empty($gateway_info->charge_percentage) ? $gateway_info->charge_percentage : 2.00); ?>;
        const feeFixedVal = <?php echo floatval(!empty($gateway_info->charge_fixed) ? $gateway_info->charge_fixed : 0.00); ?>;

        function calcNetPreview() {
            const gross = parseFloat(document.getElementById('modalGrossAmount').value) || 0;
            const fee = (gross * (feeRatePercent / 100)) + feeFixedVal;
            const net = Math.max(0, gross - fee);

            document.getElementById('previewFeeAmt').innerText = '৳ ' + fee.toFixed(2);
            document.getElementById('previewNetAmt').innerText = '৳ ' + net.toFixed(2);
        }

        // Create Modal
        const createModal = document.getElementById('createSettlementModal');
        document.getElementById('openNewSettlementBtn').addEventListener('click', function() {
            createModal.classList.add('show');
            calcNetPreview();
        });
        document.getElementById('closeCreateModalBtn').addEventListener('click', function() { createModal.classList.remove('show'); });
        document.getElementById('cancelCreateModalBtn').addEventListener('click', function() { createModal.classList.remove('show'); });

        // Update Modal
        const updateModal = document.getElementById('updateSettlementModal');
        function openUpdateModal(item) {
            document.getElementById('editSettleDbId').value = item.id;
            document.getElementById('editModalInstName').innerText = item.school_name;
            document.getElementById('editModalSettleId').innerText = item.settlement_id;
            document.getElementById('editModalNetAmt').innerText = '৳ ' + parseFloat(item.net_payable_amount).toFixed(2);
            document.getElementById('editModalStatusSelect').value = item.status.toLowerCase();
            document.getElementById('editModalTrxRef').value = item.trx_reference || '';
            document.getElementById('editModalNotes').value = item.notes || '';
            updateModal.classList.add('show');
        }

        document.getElementById('closeUpdateModalBtn').addEventListener('click', function() { updateModal.classList.remove('show'); });
        document.getElementById('cancelUpdateModalBtn').addEventListener('click', function() { updateModal.classList.remove('show'); });

        window.onclick = function(event) {
            if (event.target === createModal) createModal.classList.remove('show');
            if (event.target === updateModal) updateModal.classList.remove('show');
        };
    </script>
</body>
</html>
