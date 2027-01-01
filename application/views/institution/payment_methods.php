<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Payment Gateways', 'institution' => $institution)); ?>
    <style>
        .gateway-layout {
            display: grid;
            grid-template-columns: 320px 1fr;
            gap: 24px;
            align-items: start;
        }

        @media (max-width: 960px) {
            .gateway-layout {
                grid-template-columns: 1fr;
            }
        }

        /* Gateway Sidebar Nav List */
        .gateway-nav-card {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
        }

        .gateway-nav-header {
            padding: 18px 20px;
            border-bottom: 1px solid #f1f5f9;
            background: #f8fafc;
        }

        .gateway-nav-header h4 {
            font-size: 15px;
            font-weight: 800;
            color: #0f172a;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .gateway-nav-list {
            list-style: none;
            padding: 8px;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .gateway-nav-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 14px;
            border-radius: 10px;
            text-decoration: none;
            color: #334155;
            font-size: 13.5px;
            font-weight: 700;
            transition: all 0.15s ease;
            border: 1px solid transparent;
        }

        .gateway-nav-item:hover {
            background: #f1f5f9;
            color: #0f172a;
        }

        .gateway-nav-item.active {
            background: #eff6ff;
            color: #2563eb;
            border-color: #bfdbfe;
        }

        .gateway-nav-item .brand-col {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .gateway-nav-item .brand-icon {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 15px;
        }

        .badge-status {
            font-size: 11px;
            font-weight: 800;
            padding: 2px 8px;
            border-radius: 12px;
            text-transform: uppercase;
        }

        .badge-status.active {
            background: #ecfdf5;
            color: #059669;
            border: 1px solid #a7f3d0;
        }

        .badge-status.inactive {
            background: #f1f5f9;
            color: #94a3b8;
            border: 1px solid #e2e8f0;
        }

        /* Config Form Card */
        .gateway-detail-card {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            padding: 28px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02);
        }

        .detail-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-bottom: 20px;
            border-bottom: 1px solid #f1f5f9;
            margin-bottom: 24px;
            flex-wrap: wrap;
            gap: 14px;
        }

        .detail-brand-info {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .detail-icon-box {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 22px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .detail-brand-info h3 {
            font-size: 19px;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 2px;
        }

        .detail-brand-info p {
            font-size: 13px;
            color: #64748b;
            margin: 0;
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

        .form-control {
            width: 100%;
            padding: 11px 14px;
            border-radius: 10px;
            border: 1.5px solid #cbd5e1;
            font-size: 14px;
            color: #0f172a;
            background: #ffffff;
            outline: none;
            transition: border-color 0.15s, box-shadow 0.15s;
        }

        .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .input-hint {
            font-size: 12px;
            color: #64748b;
            margin-top: 5px;
            line-height: 1.4;
        }

        .input-hint code {
            background: #f1f5f9;
            padding: 2px 6px;
            border-radius: 4px;
            color: #0f172a;
            font-weight: 600;
        }

        /* Toggle Switch */
        .switch-container {
            position: relative;
            display: inline-block;
            width: 46px;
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
            transition: .25s;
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
            transition: .25s;
            border-radius: 50%;
        }

        input:checked + .switch-slider {
            background-color: #10b981;
        }

        input:checked + .switch-slider:before {
            transform: translateX(22px);
        }

        .btn-save-gateway {
            padding: 12px 28px;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #ffffff;
            border: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.25);
        }

        .btn-save-gateway:hover {
            box-shadow: 0 6px 18px rgba(37, 99, 235, 0.35);
            transform: translateY(-1px);
        }

        .btn-test-10 {
            padding: 12px 22px;
            background: #ffffff;
            color: #0f172a;
            border: 1.5px solid #cbd5e1;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        .btn-test-10:hover {
            background: #f8fafc;
            border-color: #94a3b8;
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
        }

        .channels-list {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            margin: 16px 0 24px 0;
            padding: 14px;
            background: #f8fafc;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
        }

        .channel-pill {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 700;
            color: #1e293b;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
    </style>
</head>
<body>

    <!-- Institution Sidebar Navigation -->
    <?php $this->load->view('institution/includes/sidebar', array('institution' => $institution)); ?>

    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <!-- Institution Header Bar -->
        <?php $this->load->view('institution/includes/header', array('institution' => $institution)); ?>

        <!-- Main Content -->
        <main class="content-container">

            <?php if(!empty($success)): ?>
                <div style="background: #ecfdf5; border: 1.5px solid #a7f3d0; color: #047857; padding: 14px 18px; border-radius: 12px; font-size: 14px; font-weight: 700; margin-bottom: 24px; display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-circle-check" style="font-size: 18px;"></i> <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>

            <?php if(!empty($error)): ?>
                <div style="background: #fef2f2; border: 1.5px solid #fecaca; color: #b91c1c; padding: 14px 18px; border-radius: 12px; font-size: 14px; font-weight: 700; margin-bottom: 24px; display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-circle-exclamation" style="font-size: 18px;"></i> <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <!-- Page Title Header -->
            <div style="margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
                <div>
                    <h2 style="font-size: 22px; font-weight: 800; color: #0f172a;">Institute Payment Gateways</h2>
                    <p style="font-size: 13.5px; color: #64748b; margin-top: 2px;">Configure your school's personal online payment gateways for collecting student fees, tuition, and exams.</p>
                </div>
                <div>
                    <span style="font-size: 12px; font-weight: 700; color: #2563eb; background: #eff6ff; border: 1px solid #bfdbfe; padding: 6px 14px; border-radius: 20px; display: inline-flex; align-items: center; gap: 6px;">
                        <i class="fa-solid fa-building-columns"></i> <?php echo htmlspecialchars((string)($institution->school_name ?? '')); ?>
                    </span>
                </div>
            </div>

            <?php 
                $active_gw_info = isset($supported_gateways[$active_tab]) ? $supported_gateways[$active_tab] : reset($supported_gateways);
                $curr_saved = isset($saved_gateways[$active_tab]) ? $saved_gateways[$active_tab] : null;
                $is_active = (!empty($curr_saved) && $curr_saved->status === 'active');
                $curr_mode = !empty($curr_saved->mode) ? $curr_saved->mode : 'live';
            ?>

            <div class="gateway-layout">
                <!-- Left: Gateways List -->
                <div class="gateway-nav-card">
                    <div class="gateway-nav-header">
                        <h4><i class="fa-solid fa-sliders" style="color: #2563eb;"></i> Supported Gateways</h4>
                    </div>

                    <div class="gateway-nav-list">
                        <?php foreach($supported_gateways as $slug => $gw): 
                            $saved_status = isset($saved_gateways[$slug]) && $saved_gateways[$slug]->status === 'active';
                        ?>
                            <a href="<?php echo site_url('institution/payment_methods?active_tab=' . $slug); ?>" class="gateway-nav-item <?php echo ($active_tab === $slug) ? 'active' : ''; ?>">
                                <div class="brand-col">
                                    <div class="brand-icon" style="background: <?php echo $gw['color']; ?>;">
                                        <i class="fa-solid <?php echo $gw['icon']; ?>"></i>
                                    </div>
                                    <div>
                                        <div style="font-size: 13.5px; font-weight: 700;"><?php echo htmlspecialchars($gw['name']); ?></div>
                                        <span style="font-size: 11px; color: #64748b; font-weight: 500;"><?php echo htmlspecialchars($gw['badge']); ?></span>
                                    </div>
                                </div>
                                <span class="badge-status <?php echo $saved_status ? 'active' : 'inactive'; ?>">
                                    <?php echo $saved_status ? 'Active' : 'Disabled'; ?>
                                </span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Right: Configuration Panel for Selected Gateway -->
                <div class="gateway-detail-card">
                    <form action="<?php echo site_url('institution/payment_methods'); ?>" method="POST" id="gwConfigForm">
                        <input type="hidden" name="action" value="save_gateway">
                        <input type="hidden" name="gateway_slug" value="<?php echo htmlspecialchars($active_tab); ?>">
                        <input type="hidden" name="status" id="gwStatusInput" value="<?php echo $is_active ? 'active' : 'inactive'; ?>">

                        <div class="detail-header">
                            <div class="detail-brand-info">
                                <div class="detail-icon-box" style="background: <?php echo $active_gw_info['color']; ?>;">
                                    <i class="fa-solid <?php echo $active_gw_info['icon']; ?>"></i>
                                </div>
                                <div>
                                    <h3><?php echo htmlspecialchars($active_gw_info['title']); ?></h3>
                                    <p><?php echo htmlspecialchars($active_gw_info['description']); ?></p>
                                </div>
                            </div>

                            <!-- Enable / Disable Switch -->
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <span id="statusText" style="font-size: 12px; font-weight: 800; text-transform: uppercase; color: <?php echo $is_active ? '#059669' : '#94a3b8'; ?>;">
                                    <?php echo $is_active ? 'Enabled' : 'Disabled'; ?>
                                </span>
                                <label class="switch-container">
                                    <input type="checkbox" id="statusCheckbox" <?php echo $is_active ? 'checked' : ''; ?> onchange="toggleGwStatus(this)">
                                    <span class="switch-slider"></span>
                                </label>
                            </div>
                        </div>



                        <!-- Mode Selector (Live / Sandbox) -->
                        <?php if ($active_tab !== 'global_gateway'): ?>
                            <div class="form-group" style="max-width: 320px;">
                                <label><i class="fa-solid fa-toggle-on" style="color: #2563eb; margin-right: 6px;"></i> Environment / Mode</label>
                                <select name="mode" class="form-control" style="font-weight: 600;">
                                    <option value="live" <?php echo ($curr_mode === 'live') ? 'selected' : ''; ?>>Live (Production)</option>
                                    <option value="sandbox" <?php echo ($curr_mode === 'sandbox') ? 'selected' : ''; ?>>Sandbox (Test Mode)</option>
                                </select>
                            </div>
                        <?php endif; ?>

                        <!-- Gateway-Specific Inputs -->
                        <?php if ($active_tab === 'global_gateway'): ?>
                            <div style="background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%); border: 1.5px solid #93c5fd; border-radius: 14px; padding: 22px; margin-bottom: 24px;">
                                <div style="display: flex; align-items: flex-start; justify-content: space-between; gap: 16px; margin-bottom: 14px;">
                                    <div>
                                        <div style="font-size: 16px; font-weight: 800; color: #1e3a8a; display: flex; align-items: center; gap: 8px;">
                                            <i class="fa-solid fa-circle-check" style="color: #2563eb;"></i> Centralized Super Admin Gateway
                                        </div>
                                        <p style="font-size: 13px; color: #1e40af; margin: 4px 0 0 0; line-height: 1.5;">
                                            This gateway is managed and maintained directly by the platform administration. No personal merchant account or API keys are required from your institution!
                                        </p>
                                    </div>
                                    <span style="background: #2563eb; color: #ffffff; font-size: 11px; font-weight: 800; padding: 4px 12px; border-radius: 20px; white-space: nowrap; text-transform: uppercase;">
                                        System Default
                                    </span>
                                </div>

                                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px; margin-top: 16px; padding-top: 16px; border-top: 1px solid rgba(147, 197, 253, 0.6);">
                                    <div style="background: #ffffff; padding: 12px 14px; border-radius: 10px; border: 1px solid #bfdbfe;">
                                        <div style="font-size: 11px; color: #64748b; font-weight: 700; text-transform: uppercase;">Admin Gateway</div>
                                        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-top: 2px;">
                                            <?php echo !empty($admin_global_gw->gateway_name) ? htmlspecialchars((string)($admin_global_gw->gateway_name ?? '')) : 'Pipra Pay'; ?>
                                        </div>
                                    </div>
                                    <div style="background: #ffffff; padding: 12px 14px; border-radius: 10px; border: 1px solid #bfdbfe;">
                                        <div style="font-size: 11px; color: #64748b; font-weight: 700; text-transform: uppercase;">Status</div>
                                        <div style="font-size: 14px; font-weight: 800; color: #059669; margin-top: 2px;">
                                            <i class="fa-solid fa-circle" style="font-size: 8px;"></i> Ready to Accept
                                        </div>
                                    </div>
                                    <div style="background: #ffffff; padding: 12px 14px; border-radius: 10px; border: 1px solid #bfdbfe;">
                                        <div style="font-size: 11px; color: #64748b; font-weight: 700; text-transform: uppercase;">Commission / Fee</div>
                                        <div style="font-size: 14px; font-weight: 800; color: #2563eb; margin-top: 2px;">
                                            <?php echo !empty($admin_global_gw->charge_percentage) ? $admin_global_gw->charge_percentage : '2.00'; ?>% Platform Fee
                                        </div>
                                    </div>
                                </div>
                            </div>

                        <?php elseif ($active_tab === 'sslcommerz'): ?>
                            <div class="form-group">
                                <label><i class="fa-solid fa-store" style="color: #0284c7; margin-right: 6px;"></i> SSLCommerz Store ID</label>
                                <input type="text" name="store_id" class="form-control" value="<?php echo htmlspecialchars($curr_saved->store_id ?? ''); ?>" placeholder="e.g. yourschoollive" required>
                                <div class="input-hint">Your registered merchant Store ID provided by SSLCommerz.</div>
                            </div>

                            <div class="form-group">
                                <label><i class="fa-solid fa-key" style="color: #f59e0b; margin-right: 6px;"></i> Store Password / Secret Key <?php if (!empty($curr_saved->store_password)): ?><span style="color:#059669; font-size:11px; font-weight:700;">(Saved)</span><?php endif; ?></label>
                                <input type="password" name="store_password" class="form-control" autocomplete="new-password" value="" placeholder="<?php echo !empty($curr_saved->store_password) ? 'Saved (write-only) — enter new value to change' : 'Enter Store Password'; ?>" <?php echo empty($curr_saved->store_password) ? 'required' : ''; ?>>
                                <div class="input-hint">Secret Store Password from SSLCommerz merchant panel.</div>
                            </div>

                        <?php elseif ($active_tab === 'eps'): ?>
                            <div class="form-group">
                                <label><i class="fa-solid fa-id-card-clip" style="color: #059669; margin-right: 6px;"></i> EPS Merchant ID</label>
                                <input type="text" name="store_id" class="form-control" value="<?php echo htmlspecialchars($curr_saved->store_id ?? ''); ?>" placeholder="e.g. EPS_MERCHANT_1020" required>
                                <div class="input-hint">Merchant ID assigned by Easy Payment System (EPS).</div>
                            </div>

                            <div class="form-group">
                                <label><i class="fa-solid fa-key" style="color: #f59e0b; margin-right: 6px;"></i> EPS Secret Key / Hash Key <?php if (!empty($curr_saved->api_key)): ?><span style="color:#059669; font-size:11px; font-weight:700;">(Saved)</span><?php endif; ?></label>
                                <input type="password" name="api_key" class="form-control" autocomplete="new-password" value="" placeholder="<?php echo !empty($curr_saved->api_key) ? 'Saved (write-only) — enter new value to change' : 'Enter EPS Secret Key'; ?>" <?php echo empty($curr_saved->api_key) ? 'required' : ''; ?>>
                                <div class="input-hint">API authorization key provided by EPS.</div>
                            </div>

                        <?php elseif ($active_tab === 'aamarpay'): ?>
                            <div class="form-group">
                                <label><i class="fa-solid fa-store" style="color: #ea580c; margin-right: 6px;"></i> AamarPay Store ID</label>
                                <input type="text" name="store_id" class="form-control" value="<?php echo htmlspecialchars($curr_saved->store_id ?? ''); ?>" placeholder="e.g. yourschool" required>
                                <div class="input-hint">Store ID from your AamarPay merchant dashboard.</div>
                            </div>

                            <div class="form-group">
                                <label><i class="fa-solid fa-signature" style="color: #f59e0b; margin-right: 6px;"></i> Signature Key <?php if (!empty($curr_saved->api_key)): ?><span style="color:#059669; font-size:11px; font-weight:700;">(Saved)</span><?php endif; ?></label>
                                <input type="password" name="api_key" class="form-control" autocomplete="new-password" value="" placeholder="<?php echo !empty($curr_saved->api_key) ? 'Saved (write-only) — enter new value to change' : 'Enter AamarPay Signature Key'; ?>" <?php echo empty($curr_saved->api_key) ? 'required' : ''; ?>>
                                <div class="input-hint">AamarPay Signature Key used to sign student fee requests.</div>
                            </div>

                        <?php elseif ($active_tab === 'uddoktapay'): ?>
                            <div class="form-group">
                                <label><i class="fa-solid fa-link" style="color: #7c3aed; margin-right: 6px;"></i> UddoktaPay API Base URL</label>
                                <input type="text" name="api_url" class="form-control" value="<?php echo htmlspecialchars(!empty($curr_saved->api_url) ? $curr_saved->api_url : 'https://pay.uddoktapay.com/api/checkout-v2'); ?>" placeholder="e.g. https://pay.uddoktapay.com/api/checkout-v2" required>
                                <div class="input-hint">API Endpoint URL provided in your UddoktaPay dashboard.</div>
                            </div>

                            <div class="form-group">
                                <label><i class="fa-solid fa-key" style="color: #f59e0b; margin-right: 6px;"></i> UddoktaPay API Key <?php if (!empty($curr_saved->api_key)): ?><span style="color:#059669; font-size:11px; font-weight:700;">(Saved)</span><?php endif; ?></label>
                                <input type="password" name="api_key" class="form-control" autocomplete="new-password" value="" placeholder="<?php echo !empty($curr_saved->api_key) ? 'Saved (write-only) — enter new value to change' : 'Enter UddoktaPay API Key'; ?>" <?php echo empty($curr_saved->api_key) ? 'required' : ''; ?>>
                                <div class="input-hint">Passed in the header as <code>RT-UDDOKTAPAY-API-KEY: YOUR_KEY</code>.</div>
                            </div>
                        <?php endif; ?>

                        <div style="background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 12px; padding: 16px; margin: 24px 0;">
                            <div style="font-weight: 700; color: #1e40af; font-size: 13.5px; margin-bottom: 4px; display: flex; align-items: center; gap: 6px;">
                                <i class="fa-solid fa-shield-halved"></i> <?php echo ($active_tab === 'global_gateway') ? 'Automated Online Collections' : 'Direct Fee Collections'; ?>
                            </div>
                            <p style="font-size: 12.5px; color: #3b82f6; margin: 0; line-height: 1.5;">
                                <?php if ($active_tab === 'global_gateway'): ?>
                                    When enabled, students and parents can immediately pay fees online using the platform's super admin payment channel without requiring your own merchant registration.
                                <?php else: ?>
                                    When enabled, payments for student fees will be routed directly to your institute's own merchant account according to this configuration.
                                <?php endif; ?>
                            </p>
                        </div>

                        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px; margin-top: 10px;">
                            <div>
                                <button type="button" class="btn-test-10" onclick="document.getElementById('testPayForm').submit()">
                                    <i class="fa-solid fa-bolt" style="color: #f59e0b;"></i> Test Payment (৳10)
                                </button>
                            </div>

                            <div style="display: flex; gap: 12px;">
                                <button type="submit" class="btn-save-gateway">
                                    <i class="fa-solid fa-floppy-disk"></i> Save <?php echo htmlspecialchars($active_gw_info['name']); ?> Settings
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- Separate Hidden Form for ৳10 Test Payment -->
                    <form action="<?php echo site_url('institution/payment_methods'); ?>" method="POST" id="testPayForm" target="_blank" style="display: none;">
                        <input type="hidden" name="action" value="test_payment">
                        <input type="hidden" name="gateway_slug" value="<?php echo htmlspecialchars($active_tab); ?>">
                    </form>
                </div>
            </div>

        </main>

        <footer class="admin-footer">
            &copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars((string)($institution->school_name ?? '')); ?>. All rights reserved.
        </footer>
    </div>

    <script>
        function toggleGwStatus(cb) {
            const statusInput = document.getElementById('gwStatusInput');
            const statusText = document.getElementById('statusText');
            if (cb.checked) {
                statusInput.value = 'active';
                statusText.textContent = 'Enabled';
                statusText.style.color = '#059669';
            } else {
                statusInput.value = 'inactive';
                statusText.textContent = 'Disabled';
                statusText.style.color = '#94a3b8';
            }
        }
    </script>
</body>
</html>
