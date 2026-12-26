<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('admin/includes/head', array('page_title' => 'SMS Gateway Configuration')); ?>
    <style>
        .gw-header-banner {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            border-radius: 16px;
            padding: 24px 32px;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.08);
            flex-wrap: wrap;
            gap: 16px;
        }

        .gw-header-info {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .gw-header-icon {
            width: 52px;
            height: 52px;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
        }

        .gw-header-text h2 {
            font-size: 20px;
            font-weight: 800;
            letter-spacing: -0.3px;
            margin-bottom: 4px;
        }

        .gw-header-text p {
            font-size: 13px;
            color: #94a3b8;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .gw-badge-active {
            background: rgba(16, 185, 129, 0.15);
            border: 1px solid rgba(16, 185, 129, 0.3);
            color: #34d399;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .gw-grid {
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            gap: 24px;
            width: 100%;
        }

        @media (max-width: 992px) {
            .gw-grid {
                grid-template-columns: 1fr;
            }
        }

        .gw-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 24px 28px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .gw-card-title {
            font-size: 15px;
            font-weight: 800;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 10px;
            padding-bottom: 16px;
            border-bottom: 1px solid #f1f5f9;
            margin-bottom: 20px;
        }

        .gw-card-title i {
            color: #2563eb;
            font-size: 16px;
        }

        .form-row-2col {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .form-group-compact {
            margin-bottom: 16px;
        }

        .form-group-compact label {
            display: block;
            font-size: 12px;
            font-weight: 800;
            color: #475569;
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-control-compact {
            width: 100%;
            padding: 10px 14px;
            font-size: 13px;
            font-weight: 600;
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            color: #0f172a;
            outline: none;
            transition: all 0.2s;
        }

        .form-control-compact:focus {
            border-color: #2563eb;
            background-color: #ffffff;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .hint-compact {
            font-size: 11px;
            color: #64748b;
            margin-top: 4px;
        }

        .gw-action-bar {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 16px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 24px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
            flex-wrap: wrap;
            gap: 12px;
        }

        .btn-save-blue {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #ffffff;
            font-size: 13px;
            font-weight: 800;
            padding: 11px 24px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);
            transition: all 0.2s;
        }

        .btn-save-blue:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(37, 99, 235, 0.3);
        }

        .btn-test-green {
            background: linear-gradient(135deg, #059669, #047857);
            color: #ffffff;
            font-size: 13px;
            font-weight: 800;
            padding: 11px 24px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(5, 150, 105, 0.2);
            transition: all 0.2s;
        }

        .btn-test-green:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(5, 150, 105, 0.3);
        }

        .alert-success-light {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #047857;
            padding: 12px 18px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-error-light {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            padding: 12px 18px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        @media (max-width: 768px) {
            .gw-header-banner { padding: 18px 20px !important; flex-direction: column; align-items: flex-start !alignment; }
            .gw-badge-active { flex-wrap: wrap; }
            .form-row-2col { grid-template-columns: 1fr !important; }
            .gw-card { padding: 18px !important; }
            .gw-action-bar { flex-direction: column; align-items: stretch !important; gap: 14px !important; }
            .gw-action-bar > div { flex-direction: column; width: 100%; }
            .btn-test-green, .btn-save-blue { width: 100%; justify-content: center; }
            #testSmsModal > div { margin: 16px; padding: 18px !important; }
        }
    </style>
</head>
<body>
    <!-- Sidebar Navigation -->
    <?php $this->load->view('admin/includes/sidebar'); ?>

    <div class="main-wrapper">
        <!-- Header Bar -->
        <?php $this->load->view('admin/includes/header'); ?>

        <main class="content-container">
            <?php if(!empty($success)): ?>
                <div class="alert-success-light"><i class="fa-solid fa-circle-check"></i> <?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <?php if(!empty($error)): ?>
                <div class="alert-error-light"><i class="fa-solid fa-triangle-exclamation"></i> <?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <!-- Header Banner -->
            <div class="gw-header-banner">
                <div class="gw-header-info">
                    <div class="gw-header-icon">
                        <i class="fa-solid fa-tower-cell"></i>
                    </div>
                    <div class="gw-header-text">
                        <h2>NUR-LAB SMS Gateway Configuration</h2>
                        <p><i class="fa-solid fa-plug" style="color: #60a5fa;"></i> Compatible with RBSoft Android SMS Gateway Server & API Services</p>
                    </div>
                </div>
                <div class="gw-badge-active" style="gap: 12px;">
                    <span><i class="fa-solid fa-coins" style="color: #f59e0b;"></i> RATE: ৳<?php echo number_format(floatval($gateway->rate_per_sms ?? 0.45), 2); ?>/SMS</span>
                    <span>|</span>
                    <span><i class="fa-solid fa-circle" style="font-size: 8px;"></i> <?php echo (isset($gateway->status) && $gateway->status === 'inactive') ? 'SYSTEM INACTIVE' : 'GATEWAY READY & ACTIVE'; ?></span>
                </div>
            </div>

            <form method="POST" action="<?php echo site_url('admin/sms_gateway'); ?>">
                
                <div class="gw-grid">
                    
                    <!-- Left Column: Server Credentials & Status -->
                    <div class="gw-card">
                        <div>
                            <div class="gw-card-title">
                                <i class="fa-solid fa-server"></i> Server Credentials & Routing Options
                            </div>

                            <!-- GATEWAY SERVER BASE URL -->
                            <div class="form-group-compact">
                                <label><i class="fa-solid fa-globe"></i> Gateway Server Base URL</label>
                                <input type="url" name="server_url" class="form-control-compact" value="<?php echo htmlspecialchars($gateway->server_url ?? 'https://sms.nur-lab.com'); ?>" required placeholder="https://sms.nur-lab.com">
                                <div class="hint-compact">Base domain URL of your SMS Gateway server.</div>
                            </div>

                            <!-- API KEY TOKEN -->
                            <div class="form-group-compact">
                                <label><i class="fa-solid fa-key"></i> API Key Token</label>
                                <input type="text" name="api_key" class="form-control-compact" value="<?php echo htmlspecialchars($gateway->api_key ?? '51732ac0a1341eddcca39eef196a6c90d0a09220'); ?>" required placeholder="Enter API Key">
                                <div class="hint-compact">Secret token generated from your SMS gateway dashboard.</div>
                            </div>

                            <div class="form-row-2col">
                                <!-- DEVICE ID / SIM SLOT INDEX -->
                                <div class="form-group-compact">
                                    <label><i class="fa-solid fa-mobile-screen"></i> Device / SIM Slot</label>
                                    <input type="text" name="device_id" class="form-control-compact" value="<?php echo htmlspecialchars($gateway->device_id ?? '0'); ?>" required placeholder="0">
                                    <div class="hint-compact">0 (Default) or 1|0 for SIM Slot 1.</div>
                                </div>

                                <!-- HIGH PRIORITY DELIVERY -->
                                <div class="form-group-compact">
                                    <label><i class="fa-solid fa-bolt" style="color: #d97706;"></i> High Priority (OTP)</label>
                                    <select name="is_high_priority" class="form-control-compact">
                                        <option value="1" <?php echo (!isset($gateway->is_high_priority) || $gateway->is_high_priority == 1) ? 'selected' : ''; ?>>Yes (Instant OTP)</option>
                                        <option value="0" <?php echo (isset($gateway->is_high_priority) && $gateway->is_high_priority == 0) ? 'selected' : ''; ?>>No (Normal)</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-row-2col">
                                <!-- PER SMS RATE / COST -->
                                <div class="form-group-compact">
                                    <label><i class="fa-solid fa-coins" style="color: #d97706;"></i> SMS Rate / Cost (৳)</label>
                                    <input type="number" step="0.01" min="0" name="rate_per_sms" class="form-control-compact" value="<?php echo htmlspecialchars($gateway->rate_per_sms ?? '0.45'); ?>" required placeholder="0.45">
                                    <div class="hint-compact">Cost charged per SMS in BDT (৳).</div>
                                </div>

                                <!-- GATEWAY STATUS -->
                                <div class="form-group-compact">
                                    <label><i class="fa-solid fa-toggle-on" style="color: #059669;"></i> Gateway Status</label>
                                    <select name="status" class="form-control-compact">
                                        <option value="active" <?php echo (!isset($gateway->status) || $gateway->status === 'active') ? 'selected' : ''; ?>>Active (Enabled)</option>
                                        <option value="inactive" <?php echo (isset($gateway->status) && $gateway->status === 'inactive') ? 'selected' : ''; ?>>Disabled (Inactive)</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: API Request Parameter Mapping -->
                    <div class="gw-card">
                        <div>
                            <div class="gw-card-title">
                                <i class="fa-solid fa-sliders"></i> API Parameter Field Mapping
                            </div>

                            <div class="form-row-2col">
                                <!-- API KEY PARAMETER -->
                                <div class="form-group-compact">
                                    <label>API Key Parameter</label>
                                    <input type="text" name="param_key" class="form-control-compact" value="<?php echo htmlspecialchars($gateway->param_key ?? 'key'); ?>" required placeholder="key">
                                    <div class="hint-compact">Default: <code>key</code></div>
                                </div>

                                <!-- MOBILE NUMBER PARAMETER -->
                                <div class="form-group-compact">
                                    <label>Mobile Number Parameter</label>
                                    <input type="text" name="param_number" class="form-control-compact" value="<?php echo htmlspecialchars($gateway->param_number ?? 'number'); ?>" required placeholder="number">
                                    <div class="hint-compact">Default: <code>number</code></div>
                                </div>
                            </div>

                            <div class="form-row-2col">
                                <!-- MESSAGE CONTENT PARAMETER -->
                                <div class="form-group-compact">
                                    <label>Message Parameter</label>
                                    <input type="text" name="param_message" class="form-control-compact" value="<?php echo htmlspecialchars($gateway->param_message ?? 'message'); ?>" required placeholder="message">
                                    <div class="hint-compact">Default: <code>message</code></div>
                                </div>

                                <!-- SENDER ID PARAMETER -->
                                <div class="form-group-compact">
                                    <label>Sender ID Parameter</label>
                                    <input type="text" name="param_sender_id" class="form-control-compact" value="<?php echo htmlspecialchars($gateway->param_sender_id ?? 'sender_id'); ?>" placeholder="sender_id">
                                    <div class="hint-compact">Default: <code>sender_id</code></div>
                                </div>
                            </div>

                            <!-- Information Box -->
                            <div style="background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 10px; padding: 12px 16px; margin-top: 10px;">
                                <div style="font-size: 12px; font-weight: 700; color: #1e40af; margin-bottom: 4px; display: flex; align-items: center; gap: 6px;">
                                    <i class="fa-solid fa-circle-info"></i> Rapid Setup Tip
                                </div>
                                <div style="font-size: 11px; color: #1e3a8a; line-height: 1.5;">
                                    Parameter mapping converts platform fields to match your server's GET/POST request structure automatically.
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Action Bar -->
                <div class="gw-action-bar">
                    <div style="display: flex; align-items: center; gap: 10px; font-size: 12px; color: #64748b; font-weight: 600;">
                        <i class="fa-solid fa-shield-halved" style="color: #2563eb;"></i> Save changes before testing SMS connection.
                    </div>
                    <div style="display: flex; gap: 12px; align-items: center;">
                        <button type="button" class="btn-test-green" onclick="document.getElementById('testSmsModal').style.display='flex'">
                            <i class="fa-solid fa-paper-plane"></i> Test SMS Connection
                        </button>
                        <button type="submit" class="btn-save-blue">
                            <i class="fa-solid fa-floppy-disk"></i> Save Gateway Configuration
                        </button>
                    </div>
                </div>

            </form>
        </main>

        <!-- Test SMS Modal -->
        <div id="testSmsModal" style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(15, 23, 42, 0.6); display: none; align-items: center; justify-content: center; z-index: 999; backdrop-filter: blur(4px);">
            <div style="background: #ffffff; border: 1px solid #e2e8f0; width: 100%; max-width: 480px; padding: 24px; border-radius: 16px; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; padding-bottom: 12px; border-bottom: 1px solid #e2e8f0;">
                    <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; display: flex; align-items: center; gap: 8px;">
                        <i class="fa-solid fa-paper-plane" style="color: #059669;"></i> Send Test SMS Message
                    </h3>
                    <button type="button" onclick="document.getElementById('testSmsModal').style.display='none'" style="background: none; border: none; color: #64748b; font-size: 18px; cursor: pointer;"><i class="fa-solid fa-xmark"></i></button>
                </div>

                <form method="POST" action="<?php echo site_url('admin/sms_gateway'); ?>">
                    <input type="hidden" name="action" value="test_sms">

                    <div class="form-group-compact">
                        <label>RECIPIENT MOBILE NUMBER</label>
                        <input type="text" name="test_number" placeholder="e.g. +8801700000000" required class="form-control-compact">
                        <div class="hint-compact">Enter recipient mobile number with country code.</div>
                    </div>

                    <div class="form-group-compact">
                        <label>TEST MESSAGE CONTENT</label>
                        <textarea name="test_message" rows="3" class="form-control-compact" required style="resize: vertical;">Test SMS from Edu Nur-Lab Platform via sms.nur-lab.com API.</textarea>
                    </div>

                    <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 20px;">
                        <button type="button" onclick="document.getElementById('testSmsModal').style.display='none'" style="padding: 9px 16px; border: 1px solid #cbd5e1; background: #ffffff; color: #475569; border-radius: 8px; font-size: 12px; font-weight: 700; cursor: pointer;">Cancel</button>
                        <button type="submit" class="btn-test-green">
                            <i class="fa-solid fa-paper-plane"></i> Send Test SMS
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <footer class="admin-footer">&copy; <?php echo date('Y'); ?> Edu Nur-Lab. All rights reserved.</footer>
    </div>
</body>
</html>
