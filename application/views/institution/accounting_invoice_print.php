<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #<?php echo htmlspecialchars((string)($invoice->invoice_no ?? '')); ?> - <?php echo htmlspecialchars((string)($institution->school_name ?? '')); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        body {
            margin: 0;
            padding: 24px;
            background: #f1f5f9;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            color: #0f172a;
        }

        .action-bar {
            max-width: 820px;
            margin: 0 auto 20px auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .btn-action {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 13.5px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            border: none;
            transition: all 0.2s ease;
        }

        .btn-back {
            background: #ffffff;
            color: #334155;
            border: 1px solid #cbd5e1;
        }

        .btn-back:hover {
            background: #f8fafc;
        }

        .btn-print {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
        }

        .btn-print:hover {
            opacity: 0.95;
            transform: translateY(-1px);
        }

        .invoice-card {
            max-width: 820px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 14px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
            border: 1px solid #e2e8f0;
            position: relative;
        }

        /* Top Header */
        .invoice-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 2px solid #f1f5f9;
            padding-bottom: 24px;
            margin-bottom: 24px;
        }

        .inst-brand {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .inst-logo {
            width: 64px;
            height: 64px;
            border-radius: 12px;
            object-fit: contain;
            border: 1px solid #e2e8f0;
            padding: 4px;
            background: #ffffff;
        }

        .inst-title {
            font-size: 20px;
            font-weight: 800;
            color: #0f172a;
            margin: 0 0 4px 0;
        }

        .inst-meta {
            font-size: 12.5px;
            color: #64748b;
            margin: 0;
            line-height: 1.5;
        }

        .invoice-title-block {
            text-align: right;
        }

        .inv-badge-title {
            font-size: 22px;
            font-weight: 800;
            color: #2563eb;
            letter-spacing: -0.5px;
            margin: 0;
        }

        .inv-number {
            font-size: 13px;
            color: #475569;
            font-weight: 700;
            margin-top: 4px;
        }

        /* Status Badge */
        .status-stamp {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11.5px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-top: 6px;
        }

        .status-stamp.paid {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .status-stamp.partially_paid {
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #fde68a;
        }

        .status-stamp.unpaid {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        /* 2-Column Info Grid */
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
            margin-bottom: 28px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 20px;
        }

        .info-col h4 {
            margin: 0 0 10px 0;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #64748b;
            font-weight: 800;
        }

        .info-line {
            font-size: 13px;
            margin-bottom: 5px;
            color: #334155;
        }

        .info-line strong {
            color: #0f172a;
            min-width: 110px;
            display: inline-block;
        }

        /* Items Table */
        .inv-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 24px;
        }

        .inv-table th {
            background: #f1f5f9;
            color: #475569;
            font-size: 12.5px;
            font-weight: 700;
            text-align: left;
            padding: 12px 14px;
            border-top: 1px solid #e2e8f0;
            border-bottom: 2px solid #cbd5e1;
        }

        .inv-table td {
            padding: 14px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 13.5px;
            color: #1e293b;
        }

        /* Summary Block */
        .summary-wrap {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 40px;
        }

        .summary-box {
            width: 320px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            font-size: 13.5px;
            color: #475569;
        }

        .summary-row strong {
            color: #0f172a;
        }

        .summary-row.total-row {
            border-top: 2px solid #e2e8f0;
            border-bottom: 2px solid #e2e8f0;
            padding: 12px 0;
            font-size: 16px;
            font-weight: 800;
            color: #0f172a;
            margin-top: 6px;
        }

        .summary-row.due-row {
            color: #dc2626;
            font-weight: 800;
            font-size: 15px;
        }

        .summary-row.paid-row {
            color: #16a34a;
            font-weight: 800;
        }

        /* Signatures */
        .signatures-wrap {
            display: flex;
            justify-content: space-between;
            margin-top: 50px;
            padding-top: 20px;
        }

        .sig-block {
            text-align: center;
            width: 180px;
        }

        .sig-line {
            border-top: 1.5px dashed #94a3b8;
            margin-bottom: 6px;
        }

        .sig-text {
            font-size: 12px;
            color: #64748b;
            font-weight: 600;
        }

        .footer-note {
            text-align: center;
            font-size: 11px;
            color: #94a3b8;
            margin-top: 30px;
            border-top: 1px solid #f1f5f9;
            padding-top: 12px;
        }

        /* Print Media Styles */
        @media print {
            body {
                background: #ffffff !important;
                padding: 0 !important;
            }

            .action-bar {
                display: none !important;
            }

            .invoice-card {
                box-shadow: none !important;
                border: none !important;
                padding: 10px !important;
                max-width: 100% !important;
            }
        }
    </style>
</head>
<body>

    <!-- Top Action Buttons (Hidden on Print) -->
    <?php
        $invoice_back_url = site_url('institution/accounting_fees_invoice');
        if ($this->session->userdata('student_logged_in')) {
            $invoice_back_url = site_url('student/fees');
        } elseif ($this->session->userdata('parent_logged_in')) {
            $invoice_back_url = site_url('parents/fees');
        }
    ?>
    <div class="action-bar">
        <a href="<?php echo $invoice_back_url; ?>" class="btn-action btn-back">
            <i class="fa-solid fa-arrow-left"></i> Back to Invoices
        </a>
        <div style="display:flex; gap:10px; align-items:center;">
            <?php if (floatval($invoice->paid_amount ?? 0) > 0 && !$this->session->userdata('student_logged_in') && !$this->session->userdata('parent_logged_in')): ?>
                <form method="POST" action="<?php echo site_url('institution/accounting_fees_invoice'); ?>" style="margin:0;" onsubmit="return confirm('Send SMS payment receipt to guardian phone?');">
                    <input type="hidden" name="action" value="send_sms_receipt">
                    <input type="hidden" name="invoice_id" value="<?php echo $invoice->id; ?>">
                    <input type="hidden" name="return_to" value="<?php echo 'institution/accounting_invoice_print/' . $invoice->id . (!empty($receipt_no) ? ('?receipt=' . urlencode($receipt_no)) : ''); ?>">
                    <button type="submit" class="btn-action" style="background:#059669; color:#fff;">
                        <i class="fa-solid fa-comment-sms"></i> Send SMS Receipt
                    </button>
                </form>
            <?php endif; ?>
            <button type="button" class="btn-action btn-print" onclick="window.print()">
                <i class="fa-solid fa-print"></i> Print / Download PDF
            </button>
        </div>
    </div>

    <!-- Official Invoice Sheet -->
    <div class="invoice-card" id="invoiceSheet">
        
        <!-- Header -->
        <div class="invoice-header">
            <div class="inst-brand">
                <?php if (!empty($institution->logo) && file_exists(FCPATH . 'uploads/institutions/' . $institution->logo)): ?>
                    <img src="<?php echo base_url('uploads/institutions/' . $institution->logo); ?>" alt="Logo" class="inst-logo">
                <?php elseif (!empty($institution->logo) && file_exists(FCPATH . $institution->logo)): ?>
                    <img src="<?php echo base_url($institution->logo); ?>" alt="Logo" class="inst-logo">
                <?php endif; ?>
                <div>
                    <h1 class="inst-title"><?php echo htmlspecialchars((string)($institution->school_name ?? '')); ?></h1>
                    <p class="inst-meta">
                        <?php echo !empty($institution->address) ? htmlspecialchars((string)($institution->address ?? '')) . '<br>' : ''; ?>
                        Phone: <?php echo htmlspecialchars($institution->phone ?: 'N/A'); ?> | Email: <?php echo htmlspecialchars($institution->email ?: 'N/A'); ?>
                    </p>
                </div>
            </div>

            <div class="invoice-title-block">
                <h2 class="inv-badge-title"><?php echo (count($receipt_invoices ?? []) > 1) ? 'COMBINED PAYMENT RECEIPT' : 'STUDENT BILL'; ?></h2>
                <div class="inv-number">Invoice #: <strong><?php echo htmlspecialchars((string)($invoice->invoice_no ?? '')); ?></strong></div>
                <?php if (!empty($receipt_no)): ?>
                    <div class="inv-number" style="color:#059669;">Receipt #: <strong><?php echo htmlspecialchars($receipt_no); ?></strong></div>
                <?php endif; ?>
                <div style="font-size: 12px; color: #64748b; margin-top: 3px;">Date: <?php echo date('d M, Y', strtotime($invoice->created_at ?: 'now')); ?></div>
                <div>
                    <?php if ($invoice->status === 'paid'): ?>
                        <span class="status-stamp paid"><i class="fa-solid fa-check"></i> Paid</span>
                    <?php elseif ($invoice->status === 'partially_paid'): ?>
                        <span class="status-stamp partially_paid"><i class="fa-solid fa-clock"></i> Partially Paid</span>
                    <?php else: ?>
                        <span class="status-stamp unpaid"><i class="fa-solid fa-xmark"></i> Due / Unpaid</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Student & Bill Meta -->
        <div class="info-grid">
            <div class="info-col">
                <h4>Bill To (Student)</h4>
                <div class="info-line">
                    <strong>Student Name:</strong> <?php echo htmlspecialchars(trim(($invoice->first_name ?? '') . ' ' . ($invoice->last_name ?? ''))); ?>
                </div>
                <div class="info-line">
                    <strong>Class &amp; Section:</strong> <?php echo htmlspecialchars($invoice->class_name ?: 'General'); ?> <?php echo !empty($invoice->section_name) ? ('(' . htmlspecialchars((string)($invoice->section_name ?? '')) . ')') : ''; ?>
                </div>
                <div class="info-line">
                    <strong>Roll / Reg No:</strong> #<?php echo htmlspecialchars($invoice->roll_no ?: '-'); ?> (<?php echo htmlspecialchars($invoice->admission_no ?: '-'); ?>)
                </div>
                <div class="info-line">
                    <strong>Guardian:</strong> <?php echo htmlspecialchars($invoice->guardian_name ?: 'Guardian'); ?> <?php echo !empty($invoice->guardian_phone) ? ('(' . htmlspecialchars((string)($invoice->guardian_phone ?? '')) . ')') : ''; ?>
                </div>
            </div>

            <div class="info-col">
                <h4>Payment Details</h4>
                <div class="info-line">
                    <strong>Due Date:</strong> <?php echo !empty($invoice->due_date) ? date('d M, Y', strtotime($invoice->due_date)) : 'Immediate'; ?>
                </div>
                <div class="info-line">
                    <strong>Payment Date:</strong> <?php echo !empty($invoice->payment_date) ? date('d M, Y', strtotime($invoice->payment_date)) : 'Pending'; ?>
                </div>
                <div class="info-line">
                    <strong>Method:</strong> <?php echo htmlspecialchars($invoice->payment_method ?: 'Cash / Counter'); ?>
                </div>
                <?php if (!empty($invoice->remarks)): ?>
                    <div class="info-line">
                        <strong>Remarks:</strong> <?php echo htmlspecialchars((string)($invoice->remarks ?? '')); ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Fee Items Table -->
        <table class="inv-table">
            <thead>
                <tr>
                    <th style="width: 50px;">SL</th>
                    <th>Fee Description / Category</th>
                    <th style="width: 130px; text-align: right;">Amount (৳)</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $items = !empty($receipt_invoices) ? $receipt_invoices : array($invoice);
                    $sum_amount = 0; $sum_disc = 0; $sum_fine = 0; $sum_paid = 0; $sum_due = 0;
                    $disc_notes = array();
                    foreach ($items as $idx => $it):
                        $sum_amount += floatval($it->amount ?? 0);
                        $sum_disc   += floatval($it->discount ?? 0);
                        $sum_fine   += floatval($it->fine ?? 0);
                        $sum_paid   += floatval($it->paid_amount ?? 0);
                        $sum_due    += floatval($it->due_amount ?? 0);
                        if (!empty($it->discount_reason) || !empty($it->discount_by)) {
                            $disc_notes[] = ($it->title ?? '') . ': ' . ($it->discount_reason ?: 'Waiver') . (!empty($it->discount_by) ? (' — by ' . $it->discount_by) : '');
                        }
                ?>
                    <tr>
                        <td><?php echo $idx + 1; ?></td>
                        <td>
                            <strong style="font-size: 14px; color: #0f172a;"><?php echo htmlspecialchars((string)($it->title ?? '')); ?></strong>
                            <div style="font-size: 11.5px; color: #64748b; margin-top: 2px;">
                                Inv: <?php echo htmlspecialchars((string)($it->invoice_no ?? '')); ?>
                                <?php if (!empty($it->fee_type_name) && $it->fee_type_name !== $it->title): ?>
                                    &bull; <?php echo htmlspecialchars((string)($it->fee_type_name ?? '')); ?>
                                <?php endif; ?>
                                <?php if (floatval($it->discount ?? 0) > 0): ?>
                                    &bull; <span style="color:#dc2626;">Discount: ৳<?php echo number_format(floatval($it->discount), 2); ?></span>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td style="text-align: right; font-weight: 700;">
                            ৳ <?php echo number_format(floatval($it->amount ?? 0), 2); ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Summary -->
        <div class="summary-wrap">
            <div class="summary-box">
                <div class="summary-row">
                    <span>Subtotal Bill:</span>
                    <strong>৳ <?php echo number_format($sum_amount, 2); ?></strong>
                </div>

                <?php if ($sum_disc > 0): ?>
                    <div class="summary-row" style="color: #dc2626;">
                        <span>Discount / Waiver:</span>
                        <strong>- ৳ <?php echo number_format($sum_disc, 2); ?></strong>
                    </div>
                <?php endif; ?>

                <?php if ($sum_fine > 0): ?>
                    <div class="summary-row">
                        <span>Late Fine:</span>
                        <strong>+ ৳ <?php echo number_format($sum_fine, 2); ?></strong>
                    </div>
                <?php endif; ?>

                <?php $net_payable = max(0, $sum_amount - $sum_disc + $sum_fine); ?>
                <div class="summary-row total-row">
                    <span>Net Payable:</span>
                    <span style="color: #2563eb;">৳ <?php echo number_format($net_payable, 2); ?></span>
                </div>

                <div class="summary-row paid-row">
                    <span>Paid Amount:</span>
                    <span>৳ <?php echo number_format($sum_paid, 2); ?></span>
                </div>

                <div class="summary-row due-row">
                    <span>Balance Due:</span>
                    <span>৳ <?php echo number_format($sum_due, 2); ?></span>
                </div>
                <?php
                    $_inw_num = intval(floor(abs(floatval($net_payable))));
                    if ($_inw_num === 0) {
                        $_inw_str = 'Zero Taka Only';
                    } else {
                        $_inw_ones = array('', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine', 'Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen');
                        $_inw_tens = array('', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety');
                        $_inw_fn = function($x) use (&$_inw_fn, $_inw_ones, $_inw_tens) {
                            if ($x < 20) return $_inw_ones[$x];
                            if ($x < 100) return $_inw_tens[intval($x / 10)] . ($x % 10 ? ' ' . $_inw_ones[$x % 10] : '');
                            if ($x < 1000) return $_inw_ones[intval($x / 100)] . ' Hundred' . ($x % 100 ? ' ' . $_inw_fn($x % 100) : '');
                            if ($x < 100000) return $_inw_fn(intval($x / 1000)) . ' Thousand' . ($x % 1000 ? ' ' . $_inw_fn($x % 1000) : '');
                            if ($x < 10000000) return $_inw_fn(intval($x / 100000)) . ' Lakh' . ($x % 100000 ? ' ' . $_inw_fn($x % 100000) : '');
                            return $_inw_fn(intval($x / 10000000)) . ' Crore' . ($x % 10000000 ? ' ' . $_inw_fn($x % 10000000) : '');
                        };
                        $_inw_str = $_inw_fn($_inw_num) . ' Taka Only';
                    }
                ?>
                <div style="margin-top:8px; padding-top:8px; border-top:1px dashed #cbd5e1; font-size:12px; color:#334155; font-weight:700; text-align:right;">
                    In Words: <span style="color:#0f172a;"><?php echo htmlspecialchars($_inw_str); ?></span>
                </div>
            </div>
        </div>
        <?php if (!empty($disc_notes)): ?>
            <div style="margin-top:-24px; margin-bottom:24px; font-size:12px; color:#991b1b; background:#fef2f2; border:1px solid #fecaca; padding:10px 14px; border-radius:8px;">
                <strong>Discount / Waiver Audit:</strong> <?php echo htmlspecialchars(implode(' | ', $disc_notes)); ?>
            </div>
        <?php endif; ?>

        <!-- Signature Section -->
        <div class="signatures-wrap">
            <div class="sig-block">
                <div class="sig-line"></div>
                <div class="sig-text">Depositor / Guardian</div>
            </div>
            <div class="sig-block">
                <div class="sig-line"></div>
                <div class="sig-text">Accountant / Cashier</div>
            </div>
            <div class="sig-block">
                <div class="sig-line"></div>
                <div class="sig-text">Authorized Principal</div>
            </div>
        </div>

        <div class="footer-note">
            This is a computer-generated official billing document from <?php echo htmlspecialchars((string)($institution->school_name ?? '')); ?>. No manual signature required if electronically stamped.
        </div>
    </div>

</body>
</html>
