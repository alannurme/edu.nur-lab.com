<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('admin/includes/head', array('page_title' => 'Payment Gateway Settings')); ?>
    <style>
        .content-body {
            padding: 32px;
            flex: 1;
            background-color: #f8fafc;
        }

        .gateway-layout {
            display: grid;
            grid-template-columns: 1.6fr 1.1fr;
            gap: 28px;
            align-items: start;
            max-width: 1250px;
        }

        .card-box {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            padding: 28px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.03), 0 2px 4px -2px rgba(0, 0, 0, 0.03);
        }

        .gateway-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
            padding-bottom: 18px;
            border-bottom: 1px solid #f1f5f9;
        }

        .gateway-info {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .gateway-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            font-weight: 700;
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
            flex-shrink: 0;
        }

        .gateway-title h3 {
            font-size: 18px;
            font-weight: 800;
            color: #0f172a;
            margin: 0 0 4px 0;
        }

        .gateway-title span {
            font-size: 13px;
            color: #64748b;
        }

        /* Modern Mini Toggle Switch */
        .switch-container {
            position: relative;
            display: inline-block;
            width: 44px;
            height: 24px;
        }

        .switch-container input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .switch-slider {
            position: absolute;
            cursor: pointer;
            top: 0; left: 0; right: 0; bottom: 0;
            background-color: #cbd5e1;
            transition: 0.3s;
            border-radius: 24px;
        }

        .switch-slider:before {
            position: absolute;
            content: "";
            height: 18px;
            width: 18px;
            left: 3px;
            bottom: 3px;
            background-color: white;
            transition: 0.3s;
            border-radius: 50%;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.15);
        }

        .switch-container input:checked + .switch-slider {
            background: #10b981;
        }

        .switch-container input:checked + .switch-slider:before {
            transform: translateX(20px);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 8px;
        }

        .input-hint {
            font-size: 12px;
            color: #64748b;
            margin-top: 6px;
        }

        .form-control {
            width: 100%;
            padding: 11px 16px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: 14px;
            outline: none;
            background-color: #ffffff;
            color: #0f172a;
            box-sizing: border-box;
            transition: all 0.2s ease;
        }

        .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .btn-submit {
            padding: 12px 24px;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
        }

        .btn-submit:hover {
            box-shadow: 0 6px 18px rgba(37, 99, 235, 0.35);
            transform: translateY(-1px);
        }

        /* Test Box Styling */
        .test-box {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            padding: 28px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.03);
        }

        .test-amount-card {
            background: linear-gradient(180deg, #f0fdf4 0%, #ecfdf5 100%);
            border: 2px dashed #86efac;
            border-radius: 14px;
            padding: 24px 20px;
            text-align: center;
            margin: 20px 0;
        }

        .test-amount-val {
            font-size: 38px;
            font-weight: 900;
            color: #065f46;
            letter-spacing: -0.5px;
            line-height: 1.1;
        }

        .btn-test-pay {
            width: 100%;
            padding: 13px;
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 4px 14px rgba(16, 185, 129, 0.25);
        }

        .btn-test-pay:hover {
            box-shadow: 0 6px 18px rgba(16, 185, 129, 0.35);
            transform: translateY(-1px);
        }

        .api-specs-card {
            margin-top: 20px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 16px;
            font-size: 12px;
            color: #475569;
            line-height: 1.6;
        }

        .api-specs-card code {
            background: #e2e8f0;
            padding: 2px 6px;
            border-radius: 4px;
            color: #0f172a;
            font-weight: 600;
        }

        @media (max-width: 900px) {
            .gateway-layout {
                grid-template-columns: 1fr;
            }
        }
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
            <div style="margin-bottom: 24px;">
                <h1 style="font-size: 24px; font-weight: 800; color: #0f172a; margin: 0 0 6px 0;">Payment Gateway Settings</h1>
                <p style="font-size: 14px; color: #64748b; margin: 0;">Configure your payment processor (bKash, Nagad, Rocket, Cards via Pipra Pay) and test transactions.</p>
            </div>

            <?php if(!empty($success)): ?>
                <div style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #047857; padding: 14px 18px; border-radius: 12px; font-size: 14px; font-weight: 600; margin-bottom: 24px; display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-circle-check" style="font-size: 18px;"></i> <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>

            <?php if(!empty($error)): ?>
                <div style="background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; padding: 14px 18px; border-radius: 12px; font-size: 14px; font-weight: 600; margin-bottom: 24px; display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-circle-exclamation" style="font-size: 18px;"></i> <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <div class="gateway-layout">
                <!-- Gateway Config Card -->
                <div class="card-box">
                    <?php $gw = !empty($gateways) ? $gateways[0] : null; ?>

                    <form action="<?php echo site_url('admin/payment_methods'); ?>" method="POST" id="gatewayForm">
                        <input type="hidden" name="action" value="save_gateway">
                        <input type="hidden" name="gateway_id" value="<?php echo !empty($gw) ? $gw->id : 1; ?>">
                        <input type="hidden" name="status" id="gatewayStatusInput" value="<?php echo (!empty($gw) && $gw->status === 'inactive') ? 'inactive' : 'active'; ?>">

                        <div class="gateway-header">
                            <div class="gateway-info">
                                <div class="gateway-icon">
                                    <i class="fa-solid fa-shield-halved"></i>
                                </div>
                                <div class="gateway-title">
                                    <h3>Pipra Pay API Gateway</h3>
                                    <span>Automated Mobile Banking &amp; Online Checkout</span>
                                </div>
                            </div>
                            
                            <!-- Mini Enable / Disable Toggle -->
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <span id="statusLabelText" style="font-size: 12px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px; color: <?php echo (!empty($gw) && $gw->status === 'inactive') ? '#94a3b8' : '#10b981'; ?>;">
                                    <?php echo (!empty($gw) && $gw->status === 'inactive') ? 'Disabled' : 'Enabled'; ?>
                                </span>
                                <label class="switch-container">
                                    <input type="checkbox" id="gatewayStatusToggle" <?php echo (empty($gw) || $gw->status === 'active') ? 'checked' : ''; ?> onchange="onStatusToggle(this)">
                                    <span class="switch-slider"></span>
                                </label>
                            </div>
                        </div>

                        <div class="form-group">
                            <label><i class="fa-solid fa-link" style="color: #2563eb; margin-right: 6px;"></i> API Base URL</label>
                            <input type="text" name="api_url" class="form-control" value="<?php echo htmlspecialchars(!empty($gw->api_url) ? $gw->api_url : 'http://localhost/pay.nur-lab.com/api'); ?>" placeholder="e.g. http://localhost/pay.nur-lab.com/api or https://pay.nur-lab.com/api" required>
                            <div class="input-hint">Specify whether you are testing on <code>http://localhost/pay.nur-lab.com/api</code> or live production <code>https://pay.nur-lab.com/api</code>.</div>
                        </div>

                        <div class="form-group">
                            <label><i class="fa-solid fa-key" style="color: #f59e0b; margin-right: 6px;"></i> API Secret Key / Token</label>
                            <input type="password" name="api_key" class="form-control" autocomplete="new-password" value="<?php echo htmlspecialchars(!empty($gw->api_key) ? $gw->api_key : ''); ?>" placeholder="Enter API Secret Key" required>
                            <div class="input-hint">Passed in the request header as <code>Authorization: Bearer YOUR_API_SECRET_KEY</code>.</div>
                        </div>

                        <!-- Global Gateway Fee / Charge Settings -->
                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 18px; margin-top: 24px; margin-bottom: 24px;">
                            <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 12px;">
                                <i class="fa-solid fa-percent" style="color: #10b981; font-size: 15px;"></i>
                                <span style="font-size: 14px; font-weight: 800; color: #0f172a;">Global Gateway Fee / Commission Rate</span>
                            </div>
                            <p style="font-size: 12px; color: #64748b; margin: 0 0 14px 0; line-height: 1.5;">
                                If any educational institution uses this super admin gateway for their fees collection, this commission rate will be automatically deducted during institution settlements.
                            </p>

                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                                <div>
                                    <label style="display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 6px;">Fee Percentage (%)</label>
                                    <div style="position: relative;">
                                        <input type="number" step="0.01" name="charge_percentage" class="form-control" value="<?php echo htmlspecialchars(!empty($gw->charge_percentage) ? $gw->charge_percentage : '2.00'); ?>" placeholder="e.g. 2.00" style="padding-right: 32px;" required>
                                        <span style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); font-weight: 800; color: #94a3b8; font-size: 13px;">%</span>
                                    </div>
                                    <span style="font-size: 11px; color: #64748b; margin-top: 4px; display: block;">e.g. 2.00% per transaction</span>
                                </div>
                                <div>
                                    <label style="display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 6px;">Fixed Charge (৳)</label>
                                    <div style="position: relative;">
                                        <input type="number" step="0.01" name="charge_fixed" class="form-control" value="<?php echo htmlspecialchars(!empty($gw->charge_fixed) ? $gw->charge_fixed : '0.00'); ?>" placeholder="e.g. 0.00" style="padding-right: 32px;" required>
                                        <span style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); font-weight: 800; color: #94a3b8; font-size: 13px;">৳</span>
                                    </div>
                                    <span style="font-size: 11px; color: #64748b; margin-top: 4px; display: block;">Optional fixed fee per payment</span>
                                </div>
                            </div>
                        </div>

                        <div style="margin-top: 24px; display: flex; justify-content: flex-end;">
                            <button type="submit" class="btn-submit">
                                <i class="fa-solid fa-floppy-disk"></i> Save Gateway & Charge Settings
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Instant Test Checkout Card (Side by Side) -->
                <div class="test-box">
                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 12px;">
                        <span style="background: #fef3c7; color: #b45309; font-size: 11px; font-weight: 800; padding: 4px 8px; border-radius: 6px; text-transform: uppercase;">
                            <i class="fa-solid fa-bolt"></i> Instant Test
                        </span>
                        <h3 style="margin: 0; font-size: 17px; font-weight: 800; color: #0f172a;">Test Checkout</h3>
                    </div>

                    <p style="font-size: 13px; color: #64748b; margin: 0; line-height: 1.5;">
                        Quickly verify checkout redirection and payment gateway connectivity with a ৳ 10 test charge.
                    </p>

                    <div class="test-amount-card">
                        <div style="font-size: 11px; font-weight: 800; color: #059669; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 6px;">Test Charge</div>
                        <div class="test-amount-val">৳ 10.00</div>
                        <div style="font-size: 12px; color: #047857; font-weight: 600; margin-top: 6px;"><i class="fa-solid fa-rotate"></i> Automated Redirection</div>
                    </div>

                    <form action="<?php echo site_url('admin/payment_methods'); ?>" method="POST" target="_blank">
                        <input type="hidden" name="action" value="test_payment">
                        <?php $is_disabled = (!empty($gw) && $gw->status === 'inactive'); ?>
                        <button type="submit" class="btn-test-pay" id="testPayBtn" <?php echo $is_disabled ? 'disabled' : ''; ?> style="<?php echo $is_disabled ? 'opacity: 0.5; cursor: not-allowed; background: #94a3b8; box-shadow: none;' : ''; ?>">
                            <i class="fa-solid fa-credit-card"></i> Pay ৳ 10.00 (Test)
                        </button>
                    </form>
                    <div id="testDisabledNotice" style="margin-top: 10px; font-size: 12px; font-weight: 700; color: #ef4444; text-align: center; <?php echo $is_disabled ? 'display: block;' : 'display: none;'; ?>">
                        <i class="fa-solid fa-circle-exclamation"></i> Gateway is currently disabled. Enable it above to test payment.
                    </div>

                    <div class="api-specs-card">
                        <div style="font-weight: 700; color: #1e293b; margin-bottom: 6px;"><i class="fa-solid fa-circle-info" style="color: #2563eb;"></i> Integration Specs</div>
                        <div>• Endpoint: <code>/api/checkout/redirect</code></div>
                        <div>• Auth: <code>Bearer &lt;Secret_Key&gt;</code></div>
                        <div>• Callback: <code>Returned to Admin Panel</code></div>
                    </div>
                </div>
            </div>
        </main>

        <footer class="admin-footer" style="padding: 20px 32px; background-color: #ffffff; border-top: 1px solid #e2e8f0; font-size: 13px; color: #64748b;">
            &copy; <?php echo date('Y'); ?> Edu Nur-Lab Administration Panel. All rights reserved.
        </footer>
    </div>

    <script>
        function onStatusToggle(checkbox) {
            const isEnabled = checkbox.checked;
            const input = document.getElementById('gatewayStatusInput');
            const label = document.getElementById('statusLabelText');
            const testBtn = document.getElementById('testPayBtn');
            const testNotice = document.getElementById('testDisabledNotice');
            
            if (isEnabled) {
                input.value = 'active';
                label.innerText = 'Enabled';
                label.style.color = '#10b981';
                if (testBtn) {
                    testBtn.disabled = false;
                    testBtn.style.opacity = '1';
                    testBtn.style.cursor = 'pointer';
                    testBtn.style.background = 'linear-gradient(135deg, #10b981, #059669)';
                }
                if (testNotice) testNotice.style.display = 'none';
            } else {
                input.value = 'inactive';
                label.innerText = 'Disabled';
                label.style.color = '#94a3b8';
                if (testBtn) {
                    testBtn.disabled = true;
                    testBtn.style.opacity = '0.5';
                    testBtn.style.cursor = 'not-allowed';
                    testBtn.style.background = '#94a3b8';
                }
                if (testNotice) testNotice.style.display = 'block';
            }
        }

        const fullscreenBtn = document.getElementById('fullscreenBtn');
        if (fullscreenBtn) {
            fullscreenBtn.addEventListener('click', function() {
                if (!document.fullscreenElement) {
                    document.documentElement.requestFullscreen();
                } else {
                    if (document.exitFullscreen) {
                        document.exitFullscreen();
                    }
                }
            });
        }
    </script>
</body>
</html>
