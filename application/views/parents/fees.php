<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('parents/includes/head', array('page_title' => 'Child Fees', 'institution' => $institution)); ?>
    <style>
        .custom-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13.5px;
        }
        .custom-table th {
            background: #f8fafc;
            padding: 12px 16px;
            font-weight: 700;
            color: #475569;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
        }
        .custom-table td {
            padding: 12px 16px;
            border-bottom: 1px solid #f1f5f9;
        }
        .badge-paid { background: #dcfce7; color: #15803d; padding: 4px 10px; border-radius: 12px; font-weight: 700; font-size: 12px; }
        .badge-unpaid { background: #fee2e2; color: #b91c1c; padding: 4px 10px; border-radius: 12px; font-weight: 700; font-size: 12px; }
    </style>
</head>
<body>

    <?php $this->load->view('parents/includes/sidebar'); ?>

    <div class="main-wrapper">
        <?php $this->load->view('parents/includes/header'); ?>

        <main class="content-container">

            <div style="margin-bottom: 22px;">
                <h2 style="font-size: 20px; font-weight: 800; color: #0f172a;">
                    Fee Invoices: <?php echo htmlspecialchars($selected_child ? (trim(($selected_child->first_name ?? '') . ' ' . ($selected_child->last_name ?? '')) ?: $selected_child->admission_no) : 'Child'); ?>
                </h2>
                <p style="font-size: 13px; color: #64748b;">Tuition fees, dues, and payment invoice status.</p>
            </div>

            <?php if ($this->session->flashdata('success')): ?>
                <div style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; padding: 12px 18px; border-radius: 8px; margin-bottom: 20px; font-size: 13.5px; display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-circle-check" style="font-size: 16px;"></i>
                    <span><?php echo html_escape((string)$this->session->flashdata('success')); ?></span>
                </div>
            <?php endif; ?>
            <?php if ($this->session->flashdata('error')): ?>
                <div style="background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 12px 18px; border-radius: 8px; margin-bottom: 20px; font-size: 13.5px; display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-circle-exclamation" style="font-size: 16px;"></i>
                    <span><?php echo html_escape((string)$this->session->flashdata('error')); ?></span>
                </div>
            <?php endif; ?>

            <div class="portal-card" style="padding: 0; overflow: hidden;">
                <div style="overflow-x: auto;">
                    <table class="custom-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Invoice No</th>
                                <th>Total Amount</th>
                                <th>Paid Amount</th>
                                <th>Due Amount</th>
                                <th>Status</th>
                                <th>Due Date</th>
                                <th style="text-align: right;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($invoices)): ?>
                                <tr>
                                    <td colspan="8" style="text-align: center; padding: 30px; color: #94a3b8;">
                                        No fee invoices recorded for this child.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php $i = 1; foreach ($invoices as $inv): ?>
                                    <tr>
                                        <td><?php echo $i++; ?></td>
                                        <td style="font-weight: 800; color: #0f172a;">
                                            #<?php echo htmlspecialchars($inv->invoice_no ?? $inv->id); ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($institution->currency_symbol ?? '৳'); ?> <?php echo number_format($inv->amount ?? 0, 2); ?></td>
                                        <td style="color: #16a34a; font-weight: 700;">
                                            <?php echo htmlspecialchars($institution->currency_symbol ?? '৳'); ?> <?php echo number_format($inv->paid_amount ?? 0, 2); ?>
                                        </td>
                                        <td style="color: #dc2626; font-weight: 700;">
                                            <?php echo htmlspecialchars($institution->currency_symbol ?? '৳'); ?> <?php echo number_format($inv->due_amount ?? 0, 2); ?>
                                        </td>
                                        <td>
                                            <?php if (($inv->status ?? '') === 'paid'): ?>
                                                <span class="badge-paid">Paid</span>
                                            <?php else: ?>
                                                <span class="badge-unpaid"><?php echo htmlspecialchars(ucfirst($inv->status ?? 'Unpaid')); ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($inv->due_date ?? '-'); ?></td>
                                        <td style="text-align: right; white-space: nowrap;">
                                            <?php if (floatval($inv->due_amount ?? 0) > 0 && ($inv->status ?? '') !== 'paid'): ?>
                                                <a href="<?php echo site_url('parents/pay_invoice/' . $inv->id); ?>" style="display: inline-flex; align-items: center; gap: 6px; padding: 6px 14px; background: linear-gradient(135deg, #10b981 0%, #059669 100%); border: none; border-radius: 6px; color: #ffffff; font-size: 12px; font-weight: 700; text-decoration: none; box-shadow: 0 2px 4px rgba(16, 185, 129, 0.25); transition: all 0.2s; margin-right: 6px;">
                                                    <i class="fa-solid fa-credit-card"></i> Pay Now
                                                </a>
                                            <?php endif; ?>
                                            <a href="<?php echo site_url('parents/invoice_print/' . $inv->id); ?>" target="_blank" style="display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 6px; color: #1e293b; font-size: 12px; font-weight: 700; text-decoration: none; box-shadow: 0 1px 2px rgba(0,0,0,0.05); transition: all 0.2s;">
                                                <i class="fa-solid fa-print" style="color: #2563eb;"></i> Voucher
                                            </a>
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

</body>
</html>
