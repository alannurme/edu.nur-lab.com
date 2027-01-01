<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'School Email Settings', 'institution' => $institution)); ?>
    <style>
        .settings-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 24px;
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
        .form-group select {
            width: 100%;
            padding: 11px 14px;
            border: 1.5px solid #cbd5e1;
            border-radius: 10px;
            font-size: 14px;
            color: #0f172a;
            background: #ffffff;
            outline: none;
            transition: all 0.15s ease;
        }

        .form-group input:focus, 
        .form-group select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .input-hint {
            font-size: 12px;
            color: #64748b;
            margin-top: 5px;
            line-height: 1.4;
        }

        .btn-primary {
            padding: 12px 24px;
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

        .btn-primary:hover {
            box-shadow: 0 6px 18px rgba(37, 99, 235, 0.35);
            transform: translateY(-1px);
        }

        .btn-test {
            width: 100%;
            padding: 12px;
            background: #ffffff;
            color: #0f172a;
            border: 1.5px solid #cbd5e1;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.2s;
            box-shadow: 0 1px 2px rgba(0,0,0,0.04);
        }

        .btn-test:hover {
            background: #f8fafc;
            border-color: #94a3b8;
            transform: translateY(-1px);
        }

        .mail-type-card {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
            margin-bottom: 24px;
        }

        .mail-type-option {
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 16px;
            cursor: pointer;
            transition: all 0.15s ease;
            position: relative;
        }

        .mail-type-option:hover {
            border-color: #cbd5e1;
            background: #f8fafc;
        }

        .mail-type-option.active {
            border-color: #2563eb;
            background: #eff6ff;
        }

        .mail-type-option input[type="radio"] {
            position: absolute;
            top: 16px;
            right: 16px;
            accent-color: #2563eb;
            width: 18px;
            height: 18px;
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

            <div style="margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
                <div>
                    <h2 style="font-size: 22px; font-weight: 800; color: #0f172a;">Institute Email Settings</h2>
                    <p style="font-size: 13.5px; color: #64748b; margin-top: 2px;">Configure your institute's outgoing email server (admission confirmations, receipts, notifications).</p>
                </div>
                <div>
                    <span style="font-size: 12px; font-weight: 700; color: #2563eb; background: #eff6ff; border: 1px solid #bfdbfe; padding: 6px 14px; border-radius: 20px; display: inline-flex; align-items: center; gap: 6px;">
                        <i class="fa-solid fa-building-columns"></i> <?php echo htmlspecialchars((string)($main_inst->school_name ?? '')); ?>
                    </span>
                </div>
            </div>

            <?php 
                $selected_mail_type = !empty($email_setting->mail_type) ? $email_setting->mail_type : 'global';
            ?>

            <div class="settings-grid">
                <!-- Left Main Form -->
                <div class="card-panel">
                    <form method="POST" action="<?php echo site_url('institution/email_settings'); ?>">
                        <h3 style="font-size: 16px; font-weight: 800; margin-bottom: 16px; color: #0f172a;">
                            <i class="fa-solid fa-sliders" style="color: #2563eb; margin-right: 8px;"></i> Email Routing Method
                        </h3>

                        <!-- Mail Type Radio Selector -->
                        <div class="mail-type-card">
                            <label class="mail-type-option <?php echo ($selected_mail_type === 'global') ? 'active' : ''; ?>" id="optGlobal">
                                <input type="radio" name="mail_type" value="global" <?php echo ($selected_mail_type === 'global') ? 'checked' : ''; ?> onchange="onMailTypeChange('global')">
                                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 6px;">
                                    <div style="width: 32px; height: 32px; border-radius: 8px; background: #2563eb; color: #fff; display: flex; align-items: center; justify-content: center; font-size: 14px;">
                                        <i class="fa-solid fa-earth-americas"></i>
                                    </div>
                                    <strong style="color: #0f172a; font-size: 14px;">Global Mail Service</strong>
                                </div>
                                <p style="font-size: 12px; color: #64748b; margin: 0; line-height: 1.4;">
                                    Use platform super admin server. No custom SMTP setup required.
                                </p>
                            </label>

                            <label class="mail-type-option <?php echo ($selected_mail_type === 'smtp') ? 'active' : ''; ?>" id="optSmtp">
                                <input type="radio" name="mail_type" value="smtp" <?php echo ($selected_mail_type === 'smtp') ? 'checked' : ''; ?> onchange="onMailTypeChange('smtp')">
                                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 6px;">
                                    <div style="width: 32px; height: 32px; border-radius: 8px; background: #059669; color: #fff; display: flex; align-items: center; justify-content: center; font-size: 14px;">
                                        <i class="fa-solid fa-server"></i>
                                    </div>
                                    <strong style="color: #0f172a; font-size: 14px;">Custom School SMTP</strong>
                                </div>
                                <p style="font-size: 12px; color: #64748b; margin: 0; line-height: 1.4;">
                                    Connect your own school domain SMTP (Gmail, Zoho, cPanel).
                                </p>
                            </label>
                        </div>

                        <!-- Global Notice Box -->
                        <div id="globalNoticeBox" style="background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 12px; padding: 16px; margin-bottom: 24px; <?php echo ($selected_mail_type === 'smtp') ? 'display: none;' : ''; ?>">
                            <div style="font-weight: 700; color: #1e40af; font-size: 13.5px; margin-bottom: 4px; display: flex; align-items: center; gap: 6px;">
                                <i class="fa-solid fa-circle-check"></i> Zero Configuration Required
                            </div>
                            <p style="font-size: 12.5px; color: #3b82f6; margin: 0; line-height: 1.5;">
                                Your school emails will be routed seamlessly using the verified platform mail gateway (<strong><?php echo !empty($admin_email_setting->from_email) ? htmlspecialchars((string)($admin_email_setting->from_email ?? '')) : 'noreply@edu.nur-lab.com'; ?></strong>) with high delivery rate.
                            </p>
                        </div>

                        <!-- SMTP Fields Container -->
                        <div id="smtpFieldsContainer" style="<?php echo ($selected_mail_type === 'global') ? 'display: none;' : ''; ?>">
                            <h3 style="font-size: 15px; font-weight: 800; margin-bottom: 18px; color: #0f172a;">
                                <i class="fa-solid fa-network-wired" style="color: #059669; margin-right: 8px;"></i> Custom SMTP Credentials
                            </h3>

                            <div class="form-row">
                                <div class="form-group">
                                    <label>Mail Protocol</label>
                                    <select name="protocol">
                                        <option value="smtp" <?php echo (($email_setting->protocol ?? '') === 'smtp') ? 'selected' : ''; ?>>SMTP Server (Standard)</option>
                                        <option value="sendmail" <?php echo (($email_setting->protocol ?? '') === 'sendmail') ? 'selected' : ''; ?>>Sendmail</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Encryption Type</label>
                                    <select name="smtp_crypto">
                                        <option value="tls" <?php echo (($email_setting->smtp_crypto ?? '') === 'tls') ? 'selected' : ''; ?>>TLS (Port 587)</option>
                                        <option value="ssl" <?php echo (($email_setting->smtp_crypto ?? '') === 'ssl') ? 'selected' : ''; ?>>SSL (Port 465)</option>
                                        <option value="none" <?php echo (($email_setting->smtp_crypto ?? '') === 'none') ? 'selected' : ''; ?>>None (Port 25)</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label>SMTP Hostname</label>
                                    <input type="text" name="smtp_host" value="<?php echo htmlspecialchars($email_setting->smtp_host ?? 'smtp.gmail.com'); ?>" placeholder="e.g. smtp.gmail.com or mail.yourschool.edu">
                                </div>
                                <div class="form-group">
                                    <label>SMTP Port</label>
                                    <input type="number" name="smtp_port" value="<?php echo htmlspecialchars($email_setting->smtp_port ?? '587'); ?>" placeholder="587">
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label>SMTP Username / Email</label>
                                    <input type="text" name="smtp_user" value="<?php echo htmlspecialchars($email_setting->smtp_user ?? ''); ?>" placeholder="e.g. info@yourschool.edu">
                                </div>
                                <div class="form-group">
                                    <label>SMTP Password / App Password <?php if (!empty($email_setting->smtp_pass)): ?><span style="color:#059669; font-size:11px; font-weight:700;">(Saved)</span><?php endif; ?></label>
                                    <input type="password" name="smtp_pass" autocomplete="new-password" placeholder="<?php echo !empty($email_setting->smtp_pass) ? '•••• সেট আছে — খালি রাখলে আগেরটাই থাকবে' : 'Enter SMTP Password'; ?>" value="">
                                    <?php if (!empty($email_setting->smtp_pass)): ?><small style="color:#059669; font-weight:700; display:block; margin-top:3px;">•••• সেট আছে (খালি রাখলে আগেরটাই থাকবে)</small><?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Sender Address Fields (Always Available) -->
                        <div style="border-top: 1px solid #e2e8f0; padding-top: 20px; margin-top: 10px;">
                            <h3 style="font-size: 15px; font-weight: 800; margin-bottom: 18px; color: #0f172a;">
                                <i class="fa-solid fa-address-card" style="color: #6366f1; margin-right: 8px;"></i> Sender Identity
                            </h3>

                            <div class="form-row">
                                <div class="form-group">
                                    <label>From Email Address</label>
                                    <input type="email" name="from_email" value="<?php echo htmlspecialchars(!empty($email_setting->from_email) ? $email_setting->from_email : ($main_inst->email ?? 'noreply@edu.nur-lab.com')); ?>" required>
                                    <div class="input-hint">Email shown to parents and students in the From field.</div>
                                </div>
                                <div class="form-group">
                                    <label>From Display Name</label>
                                    <input type="text" name="from_name" value="<?php echo htmlspecialchars(!empty($email_setting->from_name) ? $email_setting->from_name : $main_inst->school_name); ?>" required>
                                    <div class="input-hint">Display name e.g. "<?php echo htmlspecialchars((string)($main_inst->school_name ?? '')); ?>"</div>
                                </div>
                            </div>
                        </div>

                        <div style="margin-top: 24px; display: flex; justify-content: flex-end;">
                            <button type="submit" class="btn-primary">
                                <i class="fa-solid fa-floppy-disk"></i> Save School Email Settings
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Right: Test Email Panel -->
                <div class="card-panel" style="height: fit-content;">
                    <h3 style="font-size: 16px; font-weight: 800; margin-bottom: 12px; color: #0f172a; display: flex; align-items: center; gap: 8px;">
                        <i class="fa-solid fa-vial" style="color: #10b981;"></i> Test Mail Dispatch
                    </h3>
                    <p style="font-size: 13px; color: #64748b; margin-bottom: 20px; line-height: 1.5;">
                        Send an instant test email to verify that outgoing notifications reach destination inboxes without issues.
                    </p>

                    <form method="POST" action="<?php echo site_url('institution/email_settings'); ?>">
                        <input type="hidden" name="action" value="test_email">

                        <div class="form-group">
                            <label>Destination Email Address</label>
                            <input type="email" name="test_email_address" value="<?php echo htmlspecialchars($main_inst->email ?? ''); ?>" placeholder="yourname@gmail.com" required>
                            <div class="input-hint">Enter your personal or test email address.</div>
                        </div>

                        <button type="submit" class="btn-test">
                            <i class="fa-solid fa-paper-plane" style="color: #2563eb;"></i> Send Test Email Now
                        </button>
                    </form>

                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px; margin-top: 24px;">
                        <div style="font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 6px;">
                            <i class="fa-solid fa-lightbulb" style="color: #f59e0b;"></i> Quick Tips:
                        </div>
                        <ul style="font-size: 12px; color: #64748b; padding-left: 18px; margin: 0; line-height: 1.6;">
                            <li>If using <strong>Gmail</strong>, generate an <em>App Password</em> from Google Account Security.</li>
                            <li>Standard TLS port is <strong>587</strong>, and SSL port is <strong>465</strong>.</li>
                        </ul>
                    </div>
                </div>
            </div>

        </main>

        <footer class="admin-footer">
            &copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars((string)($institution->school_name ?? '')); ?>. All rights reserved.
        </footer>
    </div>

    <script>
        function onMailTypeChange(type) {
            const optGlobal = document.getElementById('optGlobal');
            const optSmtp = document.getElementById('optSmtp');
            const globalNotice = document.getElementById('globalNoticeBox');
            const smtpFields = document.getElementById('smtpFieldsContainer');

            if (type === 'smtp') {
                optSmtp.classList.add('active');
                optGlobal.classList.remove('active');
                globalNotice.style.display = 'none';
                smtpFields.style.display = 'block';
            } else {
                optGlobal.classList.add('active');
                optSmtp.classList.remove('active');
                globalNotice.style.display = 'block';
                smtpFields.style.display = 'none';
            }
        }
    </script>
</body>
</html>
