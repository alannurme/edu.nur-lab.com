<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('parents/includes/head', array('page_title' => $title ?? 'Pay Fee Invoice', 'institution' => $institution)); ?>
    <style>
        .pay-container {
            display: grid;
            grid-template-columns: 1fr 1.35fr;
            gap: 24px;
            align-items: start;
        }
        @media (max-width: 991px) {
            .pay-container {
                grid-template-columns: 1fr;
            }
        }
        .bill-card {
            background: #ffffff;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.04), 0 2px 4px -2px rgba(0,0,0,0.03);
            overflow: hidden;
        }
        .bill-header {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            color: #ffffff;
            padding: 20px 24px;
        }
        .bill-body {
            padding: 24px;
        }
        .bill-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid #f1f5f9;
            font-size: 13.5px;
            color: #475569;
        }
        .bill-row:last-child {
            border-bottom: none;
        }
        .bill-row .val {
            font-weight: 700;
            color: #0f172a;
        }
        .payable-box {
            background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);
            border: 1.5px dashed #059669;
            border-radius: 12px;
            padding: 16px 20px;
            margin-top: 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .payable-amount {
            font-size: 26px;
            font-weight: 900;
            color: #047857;
            font-family: 'Outfit', sans-serif;
        }
        .gateway-card {
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            padding: 16px 18px;
            margin-bottom: 14px;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #ffffff;
        }
        .gateway-card:hover {
            border-color: #3b82f6;
            background: #f8fafc;
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(59, 130, 246, 0.08);
        }
        .gateway-card.selected {
            border-color: #2563eb;
            background: #f0f7ff;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.12);
        }
        .gw-radio {
            accent-color: #2563eb;
            width: 18px;
            height: 18px;
            cursor: pointer;
        }
        .gw-badge {
            font-size: 11px;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 6px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        .btn-pay-submit {
            width: 100%;
            padding: 15px 24px;
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: #ffffff;
            font-size: 15.5px;
            font-weight: 800;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.35);
            transition: all 0.2s;
            margin-top: 24px;
        }
        .btn-pay-submit:hover {
            background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(37, 99, 235, 0.45);
        }
    </style>
</head>
<body>

    <?php $this->load->view('parents/includes/sidebar'); ?>

    <div class="main-wrapper">
        <?php $this->load->view('parents/includes/header'); ?>

        <main class="content-container">

            <!-- Breadcrumbs -->
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 22px; flex-wrap: wrap; gap: 12px;">
                <div>
                    <a href="<?php echo site_url('parents/fees'); ?>" style="display: inline-flex; align-items: center; gap: 6px; font-size: 13px; font-weight: 700; color: #64748b; text-decoration: none; margin-bottom: 6px;">
                        <i class="fa-solid fa-arrow-left"></i> Back to Invoices
                    </a>
                    <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0;">
                        Fee Invoice Payment #<?php echo htmlspecialchars($invoice->invoice_no ?? $invoice->id); ?>
                    </h2>
                </div>
                <div>
                    <span style="font-size: 12px; color: #64748b; font-weight: 600;">
                        Due Date: <b style="color: #dc2626;"><?php echo htmlspecialchars($invoice->due_date ?? 'N/A'); ?></b>
                    </span>
                </div>
            </div>

            <!-- Flash Notifications -->
            <?php if ($this->session->flashdata('error')): ?>
                <div style="background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 14px 18px; border-radius: 10px; margin-bottom: 20px; font-size: 13.5px; display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-circle-exclamation" style="font-size: 18px;"></i>
                    <span><?php echo html_escape((string)$this->session->flashdata('error')); ?></span>
                </div>
            <?php endif; ?>
            <?php if ($this->session->flashdata('success')): ?>
                <div style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; padding: 14px 18px; border-radius: 10px; margin-bottom: 20px; font-size: 13.5px; display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-circle-check" style="font-size: 18px;"></i>
                    <span><?php echo html_escape((string)$this->session->flashdata('success')); ?></span>
                </div>
            <?php endif; ?>

            <div class="pay-container">

                <!-- Left: Bill Details Summary -->
                <div class="bill-card">
                    <div class="bill-header">
                        <div style="font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; opacity: 0.85;">Invoice Breakdown</div>
                        <div style="font-size: 18px; font-weight: 800; margin-top: 4px;">
                            <?php echo htmlspecialchars($invoice->fee_type_name ?? 'Tuition Fee'); ?>
                        </div>
                    </div>
                    <div class="bill-body">
                        <div style="padding-bottom: 14px; margin-bottom: 14px; border-bottom: 1px solid #e2e8f0;">
                            <div style="font-size: 11px; text-transform: uppercase; color: #94a3b8; font-weight: 700;">Student (Child) Information</div>
                            <div style="font-size: 15px; font-weight: 800; color: #0f172a; margin-top: 3px;">
                                <?php echo htmlspecialchars(trim(($invoice->first_name ?? '') . ' ' . ($invoice->last_name ?? '')) ?: 'Student'); ?>
                            </div>
                            <div style="font-size: 12.5px; color: #64748b; margin-top: 2px;">
                                Roll: <b><?php echo htmlspecialchars($invoice->roll_no ?? '-'); ?></b> &bull;
                                Class: <b><?php echo htmlspecialchars($invoice->class_name ?? '-'); ?></b>
                                <?php if (!empty($invoice->section_name)): ?>
                                    (Sec: <b><?php echo htmlspecialchars((string)($invoice->section_name ?? '')); ?></b>)
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="bill-row">
                            <span>Invoice Number</span>
                            <span class="val">#<?php echo htmlspecialchars($invoice->invoice_no ?? $invoice->id); ?></span>
                        </div>
                        <div class="bill-row">
                            <span>Fee Head / Category</span>
                            <span class="val"><?php echo htmlspecialchars($invoice->fee_type_name ?? 'General Fee'); ?></span>
                        </div>
                        <div class="bill-row">
                            <span>Total Fee Amount</span>
                            <span class="val"><?php echo htmlspecialchars($institution->currency_symbol ?? '৳'); ?> <?php echo number_format($invoice->amount ?? 0, 2); ?></span>
                        </div>
                        <?php if (floatval($invoice->discount ?? 0) > 0): ?>
                            <div class="bill-row" style="color: #16a34a;">
                                <span>Special Discount</span>
                                <span class="val" style="color: #16a34a;">- <?php echo htmlspecialchars($institution->currency_symbol ?? '৳'); ?> <?php echo number_format(floatval($invoice->discount ?? 0), 2); ?></span>
                            </div>
                        <?php endif; ?>
                        <?php if (floatval($invoice->fine ?? 0) > 0): ?>
                            <div class="bill-row" style="color: #dc2626;">
                                <span>Late Fee / Penalty</span>
                                <span class="val" style="color: #dc2626;">+ <?php echo htmlspecialchars($institution->currency_symbol ?? '৳'); ?> <?php echo number_format(floatval($invoice->fine ?? 0), 2); ?></span>
                            </div>
                        <?php endif; ?>
                        <div class="bill-row">
                            <span>Already Paid</span>
                            <span class="val" style="color: #16a34a;"><?php echo htmlspecialchars($institution->currency_symbol ?? '৳'); ?> <?php echo number_format($invoice->paid_amount ?? 0, 2); ?></span>
                        </div>

                        <div class="payable-box">
                            <div>
                                <div style="font-size: 12px; font-weight: 800; color: #047857; text-transform: uppercase; letter-spacing: 0.5px;">Net Payable Now</div>
                                <div style="font-size: 11.5px; color: #065f46;">All taxes & service fees included</div>
                            </div>
                            <div class="payable-amount">
                                <?php echo htmlspecialchars($institution->currency_symbol ?? '৳'); ?> <?php echo number_format($invoice->due_amount ?? 0, 2); ?>
                            </div>
                        </div>

                        <div style="margin-top: 18px; font-size: 11.5px; color: #94a3b8; text-align: center; display: flex; align-items: center; justify-content: center; gap: 6px;">
                            <i class="fa-solid fa-shield-halved" style="color: #10b981;"></i> 256-bit SSL encrypted & authorized school payment
                        </div>
                    </div>
                </div>

                <!-- Right: Active Online Payment Gateways -->
                <div class="bill-card">
                    <div class="bill-body" style="padding: 26px;">

                        <div style="margin-bottom: 20px;">
                            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 4px 0; display: flex; align-items: center; gap: 8px;">
                                <i class="fa-solid fa-credit-card" style="color: #2563eb;"></i> Select Payment Gateway
                            </h3>
                            <p style="font-size: 13px; color: #64748b; margin: 0;">
                                Select an active automated payment gateway to complete payment instantly:
                            </p>
                        </div>

                        <?php if (empty($active_gateways)): ?>
                            <div style="text-align: center; padding: 40px 20px; background: #f8fafc; border-radius: 12px; border: 1px dashed #cbd5e1;">
                                <div style="width: 56px; height: 56px; background: #fef2f2; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; color: #dc2626; font-size: 24px; margin-bottom: 14px;">
                                    <i class="fa-solid fa-ban"></i>
                                </div>
                                <h4 style="font-size: 16px; font-weight: 800; color: #0f172a; margin-bottom: 6px;">No Active Payment Gateway</h4>
                                <p style="font-size: 13px; color: #64748b; max-width: 380px; margin: 0 auto;">
                                    The institution has not activated any online payment gateway in their settings panel. Please contact the institution accounts section.
                                </p>
                            </div>
                        <?php else: ?>
                            <form action="<?php echo site_url('parents/process_payment'); ?>" method="POST" id="onlinePayForm">
                                <input type="hidden" name="invoice_id" value="<?php echo $invoice->id; ?>">

                                <div class="gateway-list">
                                    <?php $first = true; foreach ($active_gateways as $slug => $gw): ?>
                                        <label class="gateway-card <?php echo $first ? 'selected' : ''; ?>" onclick="selectGatewayCard(this)">
                                            <div style="display: flex; align-items: center; gap: 14px;">
                                                <input type="radio" name="gateway_slug" value="<?php echo htmlspecialchars($slug); ?>" class="gw-radio" <?php echo $first ? 'checked' : ''; ?>>
                                                <div>
                                                    <div style="display: flex; align-items: center; gap: 8px;">
                                                        <span style="font-weight: 800; font-size: 14.5px; color: #0f172a;">
                                                            <?php echo htmlspecialchars((string)($gw->name ?? '')); ?>
                                                        </span>
                                                        <span class="gw-badge" style="background: <?php echo htmlspecialchars($gw->color ?? '#2563eb'); ?>20; color: <?php echo htmlspecialchars($gw->color ?? '#2563eb'); ?>;">
                                                            <?php echo htmlspecialchars((string)($gw->badge ?? '')); ?>
                                                        </span>
                                                    </div>
                                                    <div style="font-size: 12px; color: #64748b; margin-top: 3px;">
                                                        <?php echo htmlspecialchars((string)($gw->subtitle ?? '')); ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <div style="font-size: 22px; color: <?php echo htmlspecialchars($gw->color ?? '#2563eb'); ?>;">
                                                <i class="fa-solid <?php echo htmlspecialchars($gw->icon ?? 'fa-credit-card'); ?>"></i>
                                            </div>
                                        </label>
                                    <?php $first = false; endforeach; ?>
                                </div>

                                <button type="submit" class="btn-pay-submit">
                                    <i class="fa-solid fa-lock"></i>
                                    <span>Proceed to Pay <?php echo htmlspecialchars($institution->currency_symbol ?? '৳'); ?> <?php echo number_format($invoice->due_amount ?? 0, 2); ?></span>
                                </button>
                            </form>
                        <?php endif; ?>

                    </div>
                </div>

            </div>

        </main>
    </div>

    <script>
        function selectGatewayCard(card) {
            document.querySelectorAll('.gateway-card').forEach(el => el.classList.remove('selected'));
            card.classList.add('selected');
            const radio = card.querySelector('input[type="radio"]');
            if (radio) radio.checked = true;
        }
    </script>

</body>
</html>
