<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'WhatsApp Settings', 'institution' => $institution)); ?>
    <style>
        .settings-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 24px;
            align-items: start;
        }

        @media (max-width: 960px) {
            .settings-grid {
                grid-template-columns: 1fr;
            }
        }

        .card-panel {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            padding: 26px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
            margin-bottom: 24px;
        }

        .alert-success {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #047857;
            padding: 14px 18px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-danger {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            padding: 14px 18px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
            margin-bottom: 18px;
        }

        @media (max-width: 600px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 7px;
        }

        .form-group input, 
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 11px 14px;
            border: 1.5px solid #cbd5e1;
            border-radius: 10px;
            font-size: 14px;
            color: #0f172a;
            background: #ffffff;
            outline: none;
            transition: all 0.15s ease;
            box-sizing: border-box;
        }

        .form-group input:focus, 
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: #25D366;
            box-shadow: 0 0 0 3px rgba(37, 211, 102, 0.15);
        }

        .input-hint {
            font-size: 12px;
            color: #64748b;
            margin-top: 5px;
            line-height: 1.4;
        }

        .btn-whatsapp {
            padding: 12px 28px;
            background: linear-gradient(135deg, #25D366, #128C7E);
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
            box-shadow: 0 4px 14px rgba(37, 211, 102, 0.3);
        }

        .btn-whatsapp:hover {
            box-shadow: 0 6px 18px rgba(37, 211, 102, 0.4);
            transform: translateY(-1px);
        }

        .btn-test {
            width: 100%;
            padding: 12px;
            background: #ffffff;
            color: #128C7E;
            border: 1.5px solid #25D366;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.2s;
        }

        .btn-test:hover {
            background: #f0fdf4;
        }

        /* Provider Selection Cards */
        .provider-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }

        @media (max-width: 768px) {
            .provider-cards {
                grid-template-columns: 1fr;
            }
        }

        .provider-card {
            border: 2px solid #e2e8f0;
            border-radius: 14px;
            padding: 16px;
            cursor: pointer;
            transition: all 0.2s ease;
            position: relative;
            background: #ffffff;
        }

        .provider-card:hover {
            border-color: #86efac;
            transform: translateY(-2px);
        }

        .provider-card.active {
            border-color: #25D366;
            background: #f0fdf4;
        }

        .provider-card input[type="radio"] {
            position: absolute;
            top: 14px;
            right: 14px;
            accent-color: #25D366;
            width: 18px;
            height: 18px;
        }

        .provider-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            margin-bottom: 10px;
            background: #25D366;
            color: #fff;
        }

        /* Switch toggles */
        .toggle-group {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 16px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            margin-bottom: 12px;
            background: #f8fafc;
        }

        .toggle-switch {
            position: relative;
            display: inline-block;
            width: 44px;
            height: 24px;
            flex-shrink: 0;
        }

        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .toggle-slider {
            position: absolute;
            cursor: pointer;
            top: 0; left: 0; right: 0; bottom: 0;
            background-color: #cbd5e1;
            transition: .25s;
            border-radius: 24px;
        }

        .toggle-slider:before {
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

        input:checked + .toggle-slider {
            background-color: #25D366;
        }

        input:checked + .toggle-slider:before {
            transform: translateX(20px);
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

        <main class="content-container">

            <?php if(!empty($success)): ?>
                <div class="alert-success">
                    <i class="fa-solid fa-circle-check" style="font-size: 18px;"></i> <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>

            <?php if(!empty($error)): ?>
                <div class="alert-danger">
                    <i class="fa-solid fa-circle-exclamation" style="font-size: 18px;"></i> <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <!-- Page Title -->
            <div style="margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
                <div>
                    <h2 style="font-size: 22px; font-weight: 800; color: #0f172a; display: flex; align-items: center; gap: 10px;">
                        <i class="fa-brands fa-whatsapp" style="color: #25D366; font-size: 26px;"></i> WhatsApp Notification Settings
                    </h2>
                    <p style="font-size: 13.5px; color: #64748b; margin-top: 2px;">Configure WhatsApp Business Cloud API or Third-Party Gateway to send automatic admission alerts, attendance, fee vouchers, and exam results to parents.</p>
                </div>
                <div>
                    <span style="font-size: 12px; font-weight: 700; color: #166534; background: #dcfce7; border: 1px solid #bbf7d0; padding: 6px 14px; border-radius: 20px; display: inline-flex; align-items: center; gap: 6px;">
                        <i class="fa-solid fa-building-columns"></i> <?php echo htmlspecialchars((string)($main_inst->school_name ?? '')); ?>
                    </span>
                </div>
            </div>

            <?php 
                $selected_provider = !empty($wa_setting->provider) ? $wa_setting->provider : 'cloud_api';
            ?>

            <div class="settings-grid">
                <!-- Left Column: Form & Gateway Credentials -->
                <div>
                    <form method="POST" action="<?php echo site_url('institution/whatsapp_settings'); ?>">
                        <div class="card-panel">
                            <h3 style="font-size: 16px; font-weight: 800; margin-bottom: 16px; color: #0f172a;">
                                <i class="fa-solid fa-network-wired" style="color: #25D366; margin-right: 8px;"></i> WhatsApp Gateway Provider
                            </h3>

                            <div class="provider-cards">
                                <label class="provider-card <?php echo ($selected_provider === 'cloud_api') ? 'active' : ''; ?>" id="cardCloudApi">
                                    <input type="radio" name="provider" value="cloud_api" <?php echo ($selected_provider === 'cloud_api') ? 'checked' : ''; ?> onchange="onProviderChange('cloud_api')">
                                    <div class="provider-icon">
                                        <i class="fa-brands fa-meta"></i>
                                    </div>
                                    <strong style="display: block; font-size: 14px; color: #0f172a;">Meta Cloud API</strong>
                                    <span style="font-size: 12px; color: #64748b;">Official WhatsApp Cloud API</span>
                                </label>

                                <label class="provider-card <?php echo ($selected_provider === 'ultramsg') ? 'active' : ''; ?>" id="cardUltraMsg">
                                    <input type="radio" name="provider" value="ultramsg" <?php echo ($selected_provider === 'ultramsg') ? 'checked' : ''; ?> onchange="onProviderChange('ultramsg')">
                                    <div class="provider-icon" style="background: #0284c7;">
                                        <i class="fa-solid fa-bolt"></i>
                                    </div>
                                    <strong style="display: block; font-size: 14px; color: #0f172a;">UltraMsg Gateway</strong>
                                    <span style="font-size: 12px; color: #64748b;">QR Web Instance API</span>
                                </label>

                                <label class="provider-card <?php echo ($selected_provider === 'custom_gateway') ? 'active' : ''; ?>" id="cardCustom">
                                    <input type="radio" name="provider" value="custom_gateway" <?php echo ($selected_provider === 'custom_gateway') ? 'checked' : ''; ?> onchange="onProviderChange('custom_gateway')">
                                    <div class="provider-icon" style="background: #4f46e5;">
                                        <i class="fa-solid fa-code"></i>
                                    </div>
                                    <strong style="display: block; font-size: 14px; color: #0f172a;">Custom Webhook</strong>
                                    <span style="font-size: 12px; color: #64748b;">GreenAPI / Wasapi / Node</span>
                                </label>
                            </div>

                            <!-- Meta Cloud API Fields -->
                            <div id="panelCloudApi" style="<?php echo ($selected_provider === 'cloud_api') ? 'display: block;' : 'display: none;'; ?> padding-top: 10px; border-top: 1px solid #f1f5f9;">
                                <h4 style="font-size: 14px; font-weight: 700; color: #0f172a; margin-bottom: 14px;">
                                    <i class="fa-solid fa-key" style="color: #25D366; margin-right: 6px;"></i> Meta WhatsApp Cloud API Credentials
                                </h4>
                                <div class="form-row">
                                    <div class="form-group" style="margin-bottom: 0;">
                                        <label>Phone Number ID *</label>
                                        <input type="text" name="phone_number_id" value="<?php echo htmlspecialchars($wa_setting->phone_number_id ?? ''); ?>" placeholder="e.g. 106598712345678">
                                    </div>
                                    <div class="form-group" style="margin-bottom: 0;">
                                        <label>WhatsApp Business Account ID (WABA ID)</label>
                                        <input type="text" name="waba_id" value="<?php echo htmlspecialchars($wa_setting->waba_id ?? ''); ?>" placeholder="e.g. 102345678901234">
                                    </div>
                                </div>
                                <div class="form-group" style="margin-top: 14px; margin-bottom: 0;">
                                    <label>Permanent Access Token *</label>
                                    <input type="password" name="access_token" autocomplete="new-password" value="" placeholder="<?php echo !empty($wa_setting->access_token) ? '•••• সেট আছে — খালি রাখলে আগেরটাই থাকবে' : 'EAAG... (System User Token)'; ?>">
                                    <?php if (!empty($wa_setting->access_token)): ?>
                                        <small style="color:#059669; font-weight:700; display:block; margin-top:4px;">•••• সেট আছে (খালি রাখলে আগেরটাই থাকবে)</small>
                                    <?php endif; ?>
                                    <div class="input-hint">Generate a Permanent Token with <code>whatsapp_business_messaging</code> permission in Meta Business Suite.</div>
                                </div>
                            </div>

                            <!-- UltraMsg Fields -->
                            <div id="panelUltraMsg" style="<?php echo ($selected_provider === 'ultramsg') ? 'display: block;' : 'display: none;'; ?> padding-top: 10px; border-top: 1px solid #f1f5f9;">
                                <h4 style="font-size: 14px; font-weight: 700; color: #0f172a; margin-bottom: 14px;">
                                    <i class="fa-solid fa-key" style="color: #0284c7; margin-right: 6px;"></i> UltraMsg Instance Settings
                                </h4>
                                <div class="form-row">
                                    <div class="form-group" style="margin-bottom: 0;">
                                        <label>Instance ID</label>
                                        <input type="text" name="instance_id" value="<?php echo htmlspecialchars($wa_setting->instance_id ?? ''); ?>" placeholder="e.g. instance104928">
                                    </div>
                                    <div class="form-group" style="margin-bottom: 0;">
                                        <label>Instance Token</label>
                                        <input type="password" name="instance_token" autocomplete="new-password" value="" placeholder="<?php echo !empty($wa_setting->instance_token) ? '•••• সেট আছে — খালি রাখলে আগেরটাই থাকবে' : 'Enter instance token'; ?>">
                                        <?php if (!empty($wa_setting->instance_token)): ?>
                                            <small style="color:#059669; font-weight:700; display:block; margin-top:4px;">•••• সেট আছে (খালি রাখলে আগেরটাই থাকবে)</small>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                            <!-- Custom Gateway Fields -->
                            <div id="panelCustom" style="<?php echo ($selected_provider === 'custom_gateway') ? 'display: block;' : 'display: none;'; ?> padding-top: 10px; border-top: 1px solid #f1f5f9;">
                                <h4 style="font-size: 14px; font-weight: 700; color: #0f172a; margin-bottom: 14px;">
                                    <i class="fa-solid fa-link" style="color: #4f46e5; margin-right: 6px;"></i> Custom API Gateway Endpoint
                                </h4>
                                <div class="form-group">
                                    <label>API Endpoint URL</label>
                                    <input type="url" name="api_url" value="<?php echo htmlspecialchars($wa_setting->api_url ?? ''); ?>" placeholder="https://api.green-api.com/... or https://your-server/api/send">
                                </div>
                            </div>

                            <!-- Business Number & Status -->
                            <div style="margin-top: 20px; padding-top: 16px; border-top: 1px solid #f1f5f9;">
                                <div class="form-row">
                                    <div class="form-group" style="margin-bottom: 0;">
                                        <label>Sender Business WhatsApp Number</label>
                                        <input type="text" name="business_phone" value="<?php echo htmlspecialchars($wa_setting->business_phone ?? ''); ?>" placeholder="e.g. +8801700000000">
                                        <div class="input-hint">Your verified phone number shown to parents and recipients.</div>
                                    </div>
                                    <div class="form-group" style="margin-bottom: 0;">
                                        <label>Gateway Status</label>
                                        <?php
                                            $wa_is_verified = !empty($wa_setting->is_verified);
                                            $wa_is_active_real = ($wa_is_verified && isset($wa_setting->status) && $wa_setting->status === 'active');
                                        ?>
                                        <select name="status">
                                            <option value="active" <?php echo $wa_is_active_real ? 'selected' : ''; ?>>Active (Verified &amp; Ready)</option>
                                            <option value="inactive" <?php echo !$wa_is_active_real ? 'selected' : ''; ?>>Disabled / Not Verified</option>
                                        </select>
                                        <?php if (!$wa_is_verified): ?>
                                            <div style="font-size:11.5px; color:#b45309; margin-top:5px; font-weight:700;">
                                                <i class="fa-solid fa-triangle-exclamation"></i> Not verified yet — add credentials &amp; send a Test Message to activate.
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div>
                            <button type="submit" class="btn-whatsapp">
                                <i class="fa-solid fa-floppy-disk"></i> Save WhatsApp Configuration
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Right Column: Automated Notification Triggers & Test Messaging -->
                <div>
                    <!-- Notification Triggers Panel -->
                    <div class="card-panel">
                        <h3 style="font-size: 16px; font-weight: 800; margin-bottom: 18px; color: #0f172a;">
                            <i class="fa-solid fa-bell" style="color: #25D366; margin-right: 8px;"></i> Automated Triggers
                        </h3>

                        <div class="toggle-group">
                            <div>
                                <strong style="display: block; font-size: 13.5px; color: #0f172a;">Admission Confirmation</strong>
                                <span style="font-size: 12px; color: #64748b;">Send welcome alert when student is enrolled</span>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" name="notify_admission" value="1" <?php echo (!isset($wa_setting->notify_admission) || $wa_setting->notify_admission) ? 'checked' : ''; ?>>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>

                        <div class="toggle-group">
                            <div>
                                <strong style="display: block; font-size: 13.5px; color: #0f172a;">Daily Absent Notification</strong>
                                <span style="font-size: 12px; color: #64748b;">Instant alert to guardians if student is absent</span>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" name="notify_attendance_absent" value="1" <?php echo (!isset($wa_setting->notify_attendance_absent) || $wa_setting->notify_attendance_absent) ? 'checked' : ''; ?>>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>

                        <div class="toggle-group">
                            <div>
                                <strong style="display: block; font-size: 13.5px; color: #0f172a;">Fee Payment Receipt</strong>
                                <span style="font-size: 12px; color: #64748b;">Send payment confirmation voucher link</span>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" name="notify_fee_payment" value="1" <?php echo (!isset($wa_setting->notify_fee_payment) || $wa_setting->notify_fee_payment) ? 'checked' : ''; ?>>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>

                        <div class="toggle-group">
                            <div>
                                <strong style="display: block; font-size: 13.5px; color: #0f172a;">Exam Result Publication</strong>
                                <span style="font-size: 12px; color: #64748b;">Notify parents when report cards are published</span>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" name="notify_exam_result" value="1" <?php echo (!isset($wa_setting->notify_exam_result) || $wa_setting->notify_exam_result) ? 'checked' : ''; ?>>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>

                        <div class="toggle-group" style="margin-bottom: 0;">
                            <div>
                                <strong style="display: block; font-size: 13.5px; color: #0f172a;">Live Class Schedule Alert</strong>
                                <span style="font-size: 12px; color: #64748b;">Broadcast online class join links 15m before</span>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" name="notify_live_class" value="1" <?php echo (!isset($wa_setting->notify_live_class) || $wa_setting->notify_live_class) ? 'checked' : ''; ?>>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>
                    </div>

                    <!-- Test Message Card -->
                    <div class="card-panel">
                        <h3 style="font-size: 16px; font-weight: 800; margin-bottom: 14px; color: #0f172a;">
                            <i class="fa-solid fa-paper-plane" style="color: #25D366; margin-right: 8px;"></i> Test WhatsApp Dispatch
                        </h3>
                        <p style="font-size: 12.5px; color: #64748b; margin-bottom: 16px;">Send a test message to verify that your credentials and gateway are operating smoothly.</p>

                        <form method="POST" action="<?php echo site_url('institution/whatsapp_settings'); ?>">
                            <input type="hidden" name="action" value="test_message">

                            <div class="form-group">
                                <label>Recipient Phone Number (with Country Code) *</label>
                                <input type="text" name="test_number" required placeholder="e.g. +8801712345678">
                            </div>

                            <div class="form-group">
                                <label>Custom Test Text</label>
                                <textarea name="test_message_text" rows="2" placeholder="Leave empty for default message"></textarea>
                            </div>

                            <button type="submit" class="btn-test">
                                <i class="fa-brands fa-whatsapp"></i> Send Test Message
                            </button>
                        </form>
                    </div>
                </div>
            </div>

        </main>
    </div>

    <script>
        function onProviderChange(provider) {
            document.querySelectorAll('.provider-card').forEach(el => el.classList.remove('active'));
            document.getElementById('panelCloudApi').style.display = 'none';
            document.getElementById('panelUltraMsg').style.display = 'none';
            document.getElementById('panelCustom').style.display = 'none';

            if (provider === 'cloud_api') {
                document.getElementById('cardCloudApi').classList.add('active');
                document.getElementById('panelCloudApi').style.display = 'block';
            } else if (provider === 'ultramsg') {
                document.getElementById('cardUltraMsg').classList.add('active');
                document.getElementById('panelUltraMsg').style.display = 'block';
            } else if (provider === 'custom_gateway') {
                document.getElementById('cardCustom').classList.add('active');
                document.getElementById('panelCustom').style.display = 'block';
            }
        }
    </script>
</body>
</html>
