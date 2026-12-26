<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('admin/includes/head', array('page_title' => 'Email Settings')); ?>
    <style>

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background-color: var(--bg-main); color: #1e293b; display: flex; min-height: 100vh; }
        .sidebar { width: var(--sidebar-width); background: #ffffff; border-right: 1px solid #e2e8f0; display: flex; flex-direction: column; position: fixed; top: 60px; bottom: 0; left: 0; z-index: 100; padding: 16px; }
        .main-wrapper { margin-left: var(--sidebar-width); margin-top: 60px; flex: 1; display: flex; flex-direction: column; min-height: calc(100vh - 60px); width: 100%; transition: all 0.3s ease; }
        .top-header { height: 60px; background: linear-gradient(90deg, #a5f3fc 0%, #e0f2fe 15%, #ffffff 40%, #ffffff 100%); border-bottom: 1px solid #cbd5e1; display: flex; align-items: center; justify-content: space-between; padding: 0 20px; position: fixed; top: 0; left: 0; right: 0; width: 100%; z-index: 110; }
        .top-header-left { display: flex; align-items: center; gap: 16px; }
        .header-brand { display: flex; align-items: center; gap: 10px; text-decoration: none; }
        .header-brand-badge { width: 38px; height: 38px; background: linear-gradient(135deg, #dc2626, #991b1b); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #ffffff; font-size: 20px; font-weight: 800; box-shadow: 0 3px 8px rgba(220, 38, 38, 0.3); }
        .header-brand-text { display: flex; flex-direction: column; }
        .header-brand-text .sub { font-size: 9px; font-weight: 800; color: #b91c1c; letter-spacing: 0.8px; text-transform: uppercase; }
        .header-brand-text .main { font-size: 19px; font-weight: 900; color: #991b1b; line-height: 1; font-family: 'Times New Roman', serif; letter-spacing: 0.5px; }
        .top-diamond-group { display: flex; align-items: center; gap: 10px; }
        .diamond-btn { width: 32px; height: 32px; background: #ffffff; border: 1px solid #cbd5e1; transform: rotate(45deg); display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.2s; box-shadow: 0 2px 5px rgba(0,0,0,0.04); text-decoration: none; }
        .diamond-btn i { transform: rotate(-45deg); font-size: 13px; color: #475569; }
        .diamond-btn:hover { border-color: #2563eb; background: #eff6ff; }
        .diamond-btn:hover i { color: #2563eb; }
        .header-search-bar { position: relative; margin-left: 10px; }
        .header-search-bar input { width: 220px; height: 32px; padding: 4px 30px 4px 12px; border: 1px solid #cbd5e1; border-radius: 4px; font-size: 13px; outline: none; background: #ffffff; }
        .header-search-bar input:focus { border-color: #2563eb; box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.1); }
        .header-search-bar i { position: absolute; right: 10px; top: 9px; font-size: 12px; color: #94a3b8; }
        .header-divider { width: 1px; height: 24px; background-color: #cbd5e1; margin: 0 4px; }

        .content-container { padding: 32px; flex: 1; width: 100%; box-sizing: border-box; }
        .alert-success { background: #ecfdf5; border: 1px solid #a7f3d0; color: #047857; padding: 14px 18px; border-radius: 10px; font-size: 14px; font-weight: 600; margin-bottom: 24px; }
        
        .settings-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 24px; max-width: 1050px; width: 100%; box-sizing: border-box; }
        .card-panel { background: #ffffff; border-radius: 14px; border: 1px solid #e2e8f0; padding: 28px; box-shadow: 0 1px 3px rgba(0,0,0,0.02); box-sizing: border-box; width: 100%; }
        
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-size: 13px; font-weight: 600; color: #475569; margin-bottom: 8px; }
        .form-group input, .form-group select { width: 100%; padding: 11px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; outline: none; box-sizing: border-box; }
        .form-group input:focus, .form-group select:focus { border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1); }
        
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .btn-primary { background: #2563eb; color: #fff; padding: 12px 24px; border: none; border-radius: 8px; font-weight: 700; font-size: 14px; cursor: pointer; transition: background 0.2s; }
        .btn-primary:hover { background: #1d4ed8; }

        @media (max-width: 768px) {
            .main-wrapper { margin-left: 0 !important; }
            .content-container { padding: 16px !important; }
            .settings-grid { grid-template-columns: 1fr !important; gap: 16px !important; }
            .form-row { grid-template-columns: 1fr !important; gap: 12px !important; }
            .card-panel { padding: 16px !important; }
            .btn-primary { width: 100% !important; }
        }

        /* Sidebar Navigation Component CSS */
        .sidebar-search { position: relative; margin-bottom: 16px; }
        .sidebar-search i { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 13px; }
        .sidebar-search input { width: 100%; padding: 8px 12px 8px 34px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 13px; outline: none; color: #1e293b; }

        .menu-list { list-style: none; flex: 1; overflow-y: auto; }
        .menu-item { margin-bottom: 2px; }
        .menu-link { display: flex; align-items: center; justify-content: space-between; padding: 10px 12px; color: #475569; text-decoration: none; font-size: 14px; font-weight: 600; border-radius: 8px; transition: all 0.15s; }
        .menu-link:hover, .menu-item.active .menu-link { background: #f1f5f9; color: #0f172a; }
        .menu-link-left { display: flex; align-items: center; gap: 10px; }
        .menu-link-left i { font-size: 15px; width: 18px; color: #64748b; }
        .menu-item.active .menu-link-left i { color: #0f172a; }

        .submenu { list-style: none; padding-left: 36px; display: none; margin-top: 4px; margin-bottom: 6px; }
        .menu-item.open .submenu { display: block; }
        .submenu-link { display: block; padding: 8px 12px; color: #64748b; font-size: 13px; font-weight: 600; text-decoration: none; border-radius: 6px; transition: all 0.15s; }
        .submenu-link:hover, .submenu-link.active { color: #2563eb; background: #eff6ff; }

        .sidebar-user { display: flex; align-items: center; justify-content: space-between; padding: 8px 10px; border-radius: 10px; background: #f8fafc; border: 1px solid #e2e8f0; position: relative; cursor: pointer; }
        .sidebar-user:hover { background: #f1f5f9; }
        .user-left { display: flex; align-items: center; gap: 10px; }
        .user-left img { width: 34px; height: 34px; border-radius: 50%; object-fit: cover; }
        .user-left-info h5 { font-size: 13px; font-weight: 700; color: #0f172a; }
        .user-left-info p { font-size: 11px; color: #64748b; }

        .user-popup-menu { position: absolute; bottom: 54px; left: 0; right: 0; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.08); padding: 8px; display: none; z-index: 200; }
        .user-popup-menu.show { display: block; }
        .popup-item { display: flex; align-items: center; gap: 10px; padding: 10px 12px; color: #334155; font-size: 13px; font-weight: 600; text-decoration: none; border-radius: 8px; transition: background 0.15s; }
        .popup-item:hover { background: #f1f5f9; color: #0f172a; }
        .popup-item.logout { color: #dc2626; }
        .popup-item.logout:hover { background: #fef2f2; }
        .popup-divider { height: 1px; background: #e2e8f0; margin: 6px 0; }

        .admin-footer { padding: 20px 32px; background-color: #ffffff; border-top: 1px solid #e2e8f0; font-size: 13px; color: #64748b; text-align: center; }
    </style>
</head>
<body>

    <!-- Sidebar Navigation -->
    <?php $this->load->view('admin/includes/sidebar'); ?>

    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <!-- Header Bar -->
        <?php $this->load->view('admin/includes/header'); ?>

        <main class="content-container">
            <?php if(!empty($success)): ?>
                <div class="alert-success"><i class="fa-solid fa-circle-check"></i> <?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <div style="margin-bottom: 24px;">
                <h2 style="font-size: 22px; font-weight: 800; color: #0f172a;">SMTP Email Settings</h2>
                <p style="font-size: 14px; color: #64748b;">Configure outgoing system email notifications, SMTP server & sender address</p>
            </div>

            <div class="settings-grid">
                <!-- Left Main Form -->
                <div class="card-panel">
                    <h3 style="font-size: 16px; font-weight: 700; margin-bottom: 20px; color: #0f172a;"><i class="fa-solid fa-paper-plane" style="color: #2563eb; margin-right: 8px;"></i> Mail Server Configuration</h3>

                    <form method="POST" action="<?php echo site_url('admin/email_settings'); ?>">
                        <div class="form-row">
                            <div class="form-group">
                                <label>Mail Driver Protocol</label>
                                <select name="protocol">
                                    <option value="smtp" <?php echo (($email_setting->protocol ?? '') === 'smtp') ? 'selected' : ''; ?>>SMTP Server (Recommended)</option>
                                    <option value="sendmail" <?php echo (($email_setting->protocol ?? '') === 'sendmail') ? 'selected' : ''; ?>>Sendmail</option>
                                    <option value="mail" <?php echo (($email_setting->protocol ?? '') === 'mail') ? 'selected' : ''; ?>>PHP Mail()</option>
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
                                <input type="text" name="smtp_host" value="<?php echo htmlspecialchars($email_setting->smtp_host ?? 'smtp.gmail.com'); ?>" placeholder="smtp.gmail.com" required>
                            </div>
                            <div class="form-group">
                                <label>SMTP Port</label>
                                <input type="number" name="smtp_port" value="<?php echo htmlspecialchars($email_setting->smtp_port ?? '587'); ?>" placeholder="587" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>SMTP Username / Email</label>
                                <input type="text" name="smtp_user" value="<?php echo htmlspecialchars($email_setting->smtp_user ?? ''); ?>" placeholder="noreply@edu.nur-lab.com" required>
                            </div>
                            <div class="form-group">
                                <label>SMTP Password</label>
                                <input type="password" name="smtp_pass" placeholder="••••••••••••" value="<?php echo htmlspecialchars($email_setting->smtp_pass ?? ''); ?>">
                            </div>
                        </div>

                        <hr style="border: none; border-top: 1px solid #e2e8f0; margin: 20px 0;">

                        <div class="form-row">
                            <div class="form-group">
                                <label>Sender Email Address (From Email)</label>
                                <input type="email" name="from_email" value="<?php echo htmlspecialchars($email_setting->from_email ?? 'noreply@edu.nur-lab.com'); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Sender Display Name (From Name)</label>
                                <input type="text" name="from_name" value="<?php echo htmlspecialchars($email_setting->from_name ?? 'Edu Nur-Lab System'); ?>" required>
                            </div>
                        </div>

                        <button type="submit" class="btn-primary">
                            <i class="fa-solid fa-floppy-disk"></i> Save Email Settings
                        </button>
                    </form>
                </div>

                <!-- Right Test Email Box -->
                <div class="card-panel" style="height: fit-content;">
                    <h3 style="font-size: 16px; font-weight: 700; margin-bottom: 16px; color: #0f172a;"><i class="fa-solid fa-vial" style="color: #10b981; margin-right: 8px;"></i> Test Email</h3>
                    <p style="font-size: 13px; color: #64748b; margin-bottom: 20px;">Send a test email to verify your SMTP server settings are working properly.</p>

                    <form method="POST" action="<?php echo site_url('admin/email_settings'); ?>">
                        <input type="hidden" name="action" value="test_email">
                        <div class="form-group">
                            <label>Test Recipient Address</label>
                            <input type="email" name="test_email_address" placeholder="recipient@gmail.com" required>
                        </div>

                        <button type="submit" class="btn-primary" style="background: #10b981; width: 100%;">
                            <i class="fa-solid fa-paper-plane"></i> Send Test Mail
                        </button>
                    </form>
                </div>
            </div>
        </main>

        <footer class="admin-footer">
            &copy; <?php echo date('Y'); ?> Edu Nur-Lab Administration Panel. All rights reserved.
        </footer>
    </div>
</body>
</html>
