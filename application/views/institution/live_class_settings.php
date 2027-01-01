<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Live Class Settings', 'institution' => $institution)); ?>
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
            box-sizing: border-box;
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

        .btn-primary:hover {
            box-shadow: 0 6px 18px rgba(37, 99, 235, 0.35);
            transform: translateY(-1px);
        }

        /* Platform Selection Cards */
        .platform-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }

        @media (max-width: 768px) {
            .platform-cards {
                grid-template-columns: 1fr;
            }
        }

        .platform-card {
            border: 2px solid #e2e8f0;
            border-radius: 14px;
            padding: 16px;
            cursor: pointer;
            transition: all 0.2s ease;
            position: relative;
            background: #ffffff;
        }

        .platform-card:hover {
            border-color: #93c5fd;
            transform: translateY(-2px);
        }

        .platform-card.active {
            border-color: #2563eb;
            background: #eff6ff;
        }

        .platform-card input[type="radio"] {
            position: absolute;
            top: 14px;
            right: 14px;
            accent-color: #2563eb;
            width: 18px;
            height: 18px;
        }

        .platform-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            margin-bottom: 10px;
        }

        .platform-zoom .platform-icon { background: #2d8cff; color: #fff; }
        .platform-meet .platform-icon { background: #00ac47; color: #fff; }
        .platform-jitsi .platform-icon { background: #5c6bc0; color: #fff; }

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
            background-color: #2563eb;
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
                        <i class="fa-solid fa-video" style="color: #2563eb;"></i> Live Class Settings
                    </h2>
                    <p style="font-size: 13.5px; color: #64748b; margin-top: 2px;">Configure default online classroom platform, API credentials (Zoom, Google Meet, Jitsi), and default audio/video permissions.</p>
                </div>
                <div>
                    <span style="font-size: 12px; font-weight: 700; color: #2563eb; background: #eff6ff; border: 1px solid #bfdbfe; padding: 6px 14px; border-radius: 20px; display: inline-flex; align-items: center; gap: 6px;">
                        <i class="fa-solid fa-building-columns"></i> <?php echo htmlspecialchars((string)($main_inst->school_name ?? '')); ?>
                    </span>
                </div>
            </div>

            <?php 
                $default_platform = !empty($live_setting->default_platform) ? $live_setting->default_platform : 'zoom';
            ?>

            <form method="POST" action="<?php echo site_url('institution/live_class_settings'); ?>">
                <div class="settings-grid">
                    <!-- Left Column: Main Form & Platform Configuration -->
                    <div>
                        <!-- Primary Platform Selector -->
                        <div class="card-panel">
                            <h3 style="font-size: 16px; font-weight: 800; margin-bottom: 16px; color: #0f172a;">
                                <i class="fa-solid fa-layer-group" style="color: #2563eb; margin-right: 8px;"></i> Default Live Class Platform
                            </h3>

                            <div class="platform-cards">
                                <label class="platform-card platform-zoom <?php echo ($default_platform === 'zoom') ? 'active' : ''; ?>" id="cardZoom">
                                    <input type="radio" name="default_platform" value="zoom" <?php echo ($default_platform === 'zoom') ? 'checked' : ''; ?> onchange="onPlatformChange('zoom')">
                                    <div class="platform-icon">
                                        <i class="fa-solid fa-video"></i>
                                    </div>
                                    <strong style="display: block; font-size: 14px; color: #0f172a;">Zoom Meeting</strong>
                                    <span style="font-size: 12px; color: #64748b;">Cloud API integration</span>
                                </label>

                                <label class="platform-card platform-meet <?php echo ($default_platform === 'google_meet') ? 'active' : ''; ?>" id="cardMeet">
                                    <input type="radio" name="default_platform" value="google_meet" <?php echo ($default_platform === 'google_meet') ? 'checked' : ''; ?> onchange="onPlatformChange('google_meet')">
                                    <div class="platform-icon">
                                        <i class="fa-solid fa-users-viewfinder"></i>
                                    </div>
                                    <strong style="display: block; font-size: 14px; color: #0f172a;">Google Meet</strong>
                                    <span style="font-size: 12px; color: #64748b;">Google Workspace</span>
                                </label>

                                <label class="platform-card platform-jitsi <?php echo ($default_platform === 'jitsi') ? 'active' : ''; ?>" id="cardJitsi">
                                    <input type="radio" name="default_platform" value="jitsi" <?php echo ($default_platform === 'jitsi') ? 'checked' : ''; ?> onchange="onPlatformChange('jitsi')">
                                    <div class="platform-icon">
                                        <i class="fa-solid fa-comments"></i>
                                    </div>
                                    <strong style="display: block; font-size: 14px; color: #0f172a;">Jitsi Meet</strong>
                                    <span style="font-size: 12px; color: #64748b;">Free open-source web</span>
                                </label>
                            </div>

                            <!-- Zoom Credentials Panel -->
                            <div id="zoomCredentials" style="<?php echo ($default_platform === 'zoom') ? 'display: block;' : 'display: none;'; ?> padding-top: 10px; border-top: 1px solid #f1f5f9;">
                                <h4 style="font-size: 14px; font-weight: 700; color: #0f172a; margin-bottom: 14px;">
                                    <i class="fa-solid fa-key" style="color: #2d8cff; margin-right: 6px;"></i> Zoom Server-to-Server OAuth Credentials
                                </h4>
                                <div class="form-row">
                                    <div class="form-group" style="margin-bottom: 0;">
                                        <label>Zoom Account ID</label>
                                        <input type="text" name="zoom_account_id" value="<?php echo htmlspecialchars($live_setting->zoom_account_id ?? ''); ?>" placeholder="e.g. abcdEFGH1234...">
                                    </div>
                                    <div class="form-group" style="margin-bottom: 0;">
                                        <label>Zoom Client ID / API Key <?php if (!empty($live_setting->zoom_api_key)): ?><span style="color:#059669; font-size:11px; font-weight:700;">(Saved)</span><?php endif; ?></label>
                                        <input type="password" name="zoom_api_key" autocomplete="new-password" value="" placeholder="<?php echo !empty($live_setting->zoom_api_key) ? '•••• সেট আছে — খালি রাখলে আগেরটাই থাকবে' : 'Client ID from Zoom Marketplace'; ?>">
                                        <?php if (!empty($live_setting->zoom_api_key)): ?><small style="color:#059669; font-weight:700; display:block; margin-top:3px;">•••• সেট আছে (খালি রাখলে আগেরটাই থাকবে)</small><?php endif; ?>
                                    </div>
                                </div>
                                <div class="form-row" style="margin-top: 14px;">
                                    <div class="form-group" style="margin-bottom: 0;">
                                        <label>Zoom Client Secret <?php if (!empty($live_setting->zoom_api_secret)): ?><span style="color:#059669; font-size:11px; font-weight:700;">(Saved)</span><?php endif; ?></label>
                                        <input type="password" name="zoom_api_secret" autocomplete="new-password" value="" placeholder="<?php echo !empty($live_setting->zoom_api_secret) ? '•••• সেট আছে — খালি রাখলে আগেরটাই থাকবে' : 'Client Secret'; ?>">
                                        <?php if (!empty($live_setting->zoom_api_secret)): ?><small style="color:#059669; font-weight:700; display:block; margin-top:3px;">•••• সেট আছে (খালি রাখলে আগেরটাই থাকবে)</small><?php endif; ?>
                                    </div>
                                    <div class="form-group" style="margin-bottom: 0;">
                                        <label>Host Email Account</label>
                                        <input type="email" name="zoom_email" value="<?php echo htmlspecialchars($live_setting->zoom_email ?? ''); ?>" placeholder="e.g. zoom@school.edu">
                                    </div>
                                </div>
                                <div style="margin-top: 12px; display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                                    <button type="submit" name="action" value="test_zoom" formnovalidate style="background:#0284c7; color:#fff; border:none; padding:7px 14px; border-radius:8px; font-size:12.5px; font-weight:700; cursor:pointer; display:inline-flex; align-items:center; gap:6px;">
                                        <i class="fa-solid fa-plug-circle-check"></i> Test Zoom Connection
                                    </button>
                                    <span style="font-size:11.5px; color:#64748b;">Saves check using stored Account ID, Client ID &amp; Client Secret (never echoes secrets).</span>
                                </div>
                            </div>

                            <!-- Google Meet Credentials Panel -->
                            <div id="meetCredentials" style="<?php echo ($default_platform === 'google_meet') ? 'display: block;' : 'display: none;'; ?> padding-top: 10px; border-top: 1px solid #f1f5f9;">
                                <h4 style="font-size: 14px; font-weight: 700; color: #0f172a; margin-bottom: 14px;">
                                    <i class="fa-solid fa-key" style="color: #00ac47; margin-right: 6px;"></i> Google Workspace / Meet API Credentials
                                </h4>
                                <div class="form-row">
                                    <div class="form-group" style="margin-bottom: 0;">
                                        <label>Google Client ID</label>
                                        <input type="text" name="google_meet_client_id" value="<?php echo htmlspecialchars($live_setting->google_meet_client_id ?? ''); ?>" placeholder="e.g. 12345-xxx.apps.googleusercontent.com">
                                    </div>
                                    <div class="form-group" style="margin-bottom: 0;">
                                        <label>Google Client Secret <?php if (!empty($live_setting->google_meet_client_secret)): ?><span style="color:#059669; font-size:11px; font-weight:700;">(Saved)</span><?php endif; ?></label>
                                        <input type="password" name="google_meet_client_secret" autocomplete="new-password" value="" placeholder="<?php echo !empty($live_setting->google_meet_client_secret) ? '•••• সেট আছে — খালি রাখলে আগেরটাই থাকবে' : 'GOCSPX-...'; ?>">
                                        <?php if (!empty($live_setting->google_meet_client_secret)): ?><small style="color:#059669; font-weight:700; display:block; margin-top:3px;">•••• সেট আছে (খালি রাখলে আগেরটাই থাকবে)</small><?php endif; ?>
                                    </div>
                                </div>
                                <div class="form-group" style="margin-top: 14px; margin-bottom: 0;">
                                    <label>Google Host Email</label>
                                    <input type="email" name="google_meet_email" value="<?php echo htmlspecialchars($live_setting->google_meet_email ?? ''); ?>" placeholder="e.g. admin@school.edu.bd">
                                </div>
                            </div>

                            <!-- Jitsi Meet Credentials Panel -->
                            <div id="jitsiCredentials" style="<?php echo ($default_platform === 'jitsi') ? 'display: block;' : 'display: none;'; ?> padding-top: 10px; border-top: 1px solid #f1f5f9;">
                                <h4 style="font-size: 14px; font-weight: 700; color: #0f172a; margin-bottom: 14px;">
                                    <i class="fa-solid fa-server" style="color: #5c6bc0; margin-right: 6px;"></i> Jitsi Server Configuration
                                </h4>
                                <div class="form-group" style="margin-bottom: 0;">
                                    <label>Jitsi Domain / Server Host</label>
                                    <input type="text" name="jitsi_domain" value="<?php echo htmlspecialchars($live_setting->jitsi_domain ?? 'meet.jit.si'); ?>" placeholder="meet.jit.si or your custom jitsi domain">
                                    <div class="input-hint">Default public server is <strong>meet.jit.si</strong>. You can connect your own self-hosted Jitsi instance.</div>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div>
                            <button type="submit" class="btn-primary">
                                <i class="fa-solid fa-floppy-disk"></i> Save Live Class Settings
                            </button>
                        </div>
                    </div>

                    <!-- Right Column: Meeting Permissions & Default Toggles -->
                    <div>
                        <div class="card-panel">
                            <h3 style="font-size: 16px; font-weight: 800; margin-bottom: 18px; color: #0f172a;">
                                <i class="fa-solid fa-shield-halved" style="color: #2563eb; margin-right: 8px;"></i> Default Class Rules
                            </h3>

                            <div class="toggle-group">
                                <div>
                                    <strong style="display: block; font-size: 13.5px; color: #0f172a;">Mute Upon Entry</strong>
                                    <span style="font-size: 12px; color: #64748b;">Mute student microphones automatically on join</span>
                                </div>
                                <label class="toggle-switch">
                                    <input type="checkbox" name="mute_upon_entry" value="1" <?php echo (!isset($live_setting->mute_upon_entry) || $live_setting->mute_upon_entry) ? 'checked' : ''; ?>>
                                    <span class="toggle-slider"></span>
                                </label>
                            </div>

                            <div class="toggle-group">
                                <div>
                                    <strong style="display: block; font-size: 13.5px; color: #0f172a;">Waiting Room</strong>
                                    <span style="font-size: 12px; color: #64748b;">Teacher must admit attendees into room</span>
                                </div>
                                <label class="toggle-switch">
                                    <input type="checkbox" name="waiting_room" value="1" <?php echo (!isset($live_setting->waiting_room) || $live_setting->waiting_room) ? 'checked' : ''; ?>>
                                    <span class="toggle-slider"></span>
                                </label>
                            </div>

                            <div class="toggle-group">
                                <div>
                                    <strong style="display: block; font-size: 13.5px; color: #0f172a;">Host Video Default</strong>
                                    <span style="font-size: 12px; color: #64748b;">Teacher camera turns on when starting</span>
                                </div>
                                <label class="toggle-switch">
                                    <input type="checkbox" name="host_video" value="1" <?php echo (!isset($live_setting->host_video) || $live_setting->host_video) ? 'checked' : ''; ?>>
                                    <span class="toggle-slider"></span>
                                </label>
                            </div>

                            <div class="toggle-group">
                                <div>
                                    <strong style="display: block; font-size: 13.5px; color: #0f172a;">Participant Video</strong>
                                    <span style="font-size: 12px; color: #64748b;">Student video cameras allowed</span>
                                </div>
                                <label class="toggle-switch">
                                    <input type="checkbox" name="participant_video" value="1" <?php echo (!isset($live_setting->participant_video) || $live_setting->participant_video) ? 'checked' : ''; ?>>
                                    <span class="toggle-slider"></span>
                                </label>
                            </div>

                            <div class="toggle-group" style="margin-bottom: 0;">
                                <div>
                                    <strong style="display: block; font-size: 13.5px; color: #0f172a;">Automatic Recording</strong>
                                    <span style="font-size: 12px; color: #64748b;">Record live sessions automatically to cloud</span>
                                </div>
                                <label class="toggle-switch">
                                    <input type="checkbox" name="auto_record" value="1" <?php echo (!empty($live_setting->auto_record)) ? 'checked' : ''; ?>>
                                    <span class="toggle-slider"></span>
                                </label>
                            </div>
                        </div>

                        <!-- Quick Guide Card -->
                        <div class="card-panel" style="background: #f8fafc; border-color: #cbd5e1;">
                            <h4 style="font-size: 14px; font-weight: 700; color: #0f172a; margin-bottom: 10px;">
                                <i class="fa-solid fa-circle-info" style="color: #2563eb; margin-right: 6px;"></i> Quick Note
                            </h4>
                            <p style="font-size: 12.5px; color: #64748b; line-height: 1.5; margin: 0;">
                                Changes made here apply across all future live class rooms created by teachers and administrators. You can still customize meeting URLs per room inside <strong>Live Class Rooms</strong>.
                            </p>
                        </div>
                    </div>
                </div>
            </form>

        </main>
    </div>

    <script>
        function onPlatformChange(platform) {
            document.querySelectorAll('.platform-card').forEach(el => el.classList.remove('active'));
            if (platform === 'zoom') {
                document.getElementById('cardZoom').classList.add('active');
                document.getElementById('zoomCredentials').style.display = 'block';
                document.getElementById('meetCredentials').style.display = 'none';
                document.getElementById('jitsiCredentials').style.display = 'none';
            } else if (platform === 'google_meet') {
                document.getElementById('cardMeet').classList.add('active');
                document.getElementById('zoomCredentials').style.display = 'none';
                document.getElementById('meetCredentials').style.display = 'block';
                document.getElementById('jitsiCredentials').style.display = 'none';
            } else if (platform === 'jitsi') {
                document.getElementById('cardJitsi').classList.add('active');
                document.getElementById('zoomCredentials').style.display = 'none';
                document.getElementById('meetCredentials').style.display = 'none';
                document.getElementById('jitsiCredentials').style.display = 'block';
            }
        }
    </script>
</body>
</html>
