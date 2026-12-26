<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('admin/includes/head', array('page_title' => 'Site Settings')); ?>
    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            background-color: var(--bg-main);
            color: var(--text-main);
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Styles */
        .sidebar {
            width: var(--sidebar-width);
            background: #ffffff;
            border-right: 1px solid #e2e8f0;
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 60px;
            bottom: 0;
            left: 0;
            z-index: 100;
            padding: 16px;
        }

        .workspace-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 8px 10px;
            border-radius: 10px;
            margin-bottom: 14px;
        }

        .workspace-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .workspace-icon {
            width: 36px;
            height: 36px;
            background: #0f172a;
            color: #ffffff;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            font-weight: 800;
        }

        .workspace-details h4 {
            font-size: 14px;
            font-weight: 700;
            color: var(--secondary);
        }

        .workspace-details p {
            font-size: 11px;
            color: var(--text-muted);
        }

        .sidebar-search {
            position: relative;
            margin-bottom: 16px;
        }

        .sidebar-search i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 13px;
        }

        .sidebar-search input {
            width: 100%;
            padding: 8px 12px 8px 34px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 13px;
            outline: none;
            color: var(--text-main);
        }

        .menu-list {
            list-style: none;
            flex: 1;
            overflow-y: auto;
        }

        .menu-item {
            margin-bottom: 2px;
        }

        .menu-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 12px;
            color: #475569;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.15s;
            cursor: pointer;
        }

        .menu-link:hover, .menu-item.active > .menu-link {
            background: #f1f5f9;
            color: #0f172a;
        }

        .menu-link-left {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .menu-link-left i {
            font-size: 15px;
            width: 18px;
            color: #64748b;
        }

        /* Submenu Dropdown Styles */
        .submenu {
            list-style: none;
            padding-left: 36px;
            display: none;
            margin-top: 4px;
            margin-bottom: 6px;
        }

        .menu-item.open .submenu {
            display: block;
        }

        .submenu-link {
            display: block;
            padding: 8px 12px;
            color: #64748b;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            border-radius: 6px;
            transition: all 0.15s;
        }

        .submenu-link:hover, .submenu-link.active {
            color: #2563eb;
            background: #eff6ff;
        }

        .sidebar-user {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 8px 10px;
            border-radius: 10px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            position: relative;
            cursor: pointer;
        }

        .sidebar-user:hover {
            background: #f1f5f9;
        }

        .user-left {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-left img {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            object-fit: cover;
        }

        .user-left-info h5 {
            font-size: 13px;
            font-weight: 700;
            color: #0f172a;
        }

        .user-left-info p {
            font-size: 11px;
            color: #64748b;
        }

        .user-popup-menu {
            position: absolute;
            bottom: 54px;
            left: 0;
            right: 0;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
            padding: 8px;
            display: none;
            z-index: 200;
        }

        .user-popup-menu.show {
            display: block;
        }

        .popup-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            color: #334155;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            border-radius: 8px;
            transition: background 0.15s;
        }

        .popup-item:hover {
            background: #f1f5f9;
            color: #0f172a;
        }

        .popup-item.logout {
            color: #dc2626;
        }

        .popup-item.logout:hover {
            background: #fef2f2;
        }

        .popup-divider {
            height: 1px;
            background: #e2e8f0;
            margin: 6px 0;
        }

        /* Main Content */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            margin-top: 60px;
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: calc(100vh - 60px);
            width: 100%;
            transition: all 0.3s ease;
        }

        /* Top Header Navigation Bar Styling - Full Width Section */
        .top-header {
            height: 60px;
            background: linear-gradient(90deg, #a5f3fc 0%, #e0f2fe 15%, #ffffff 40%, #ffffff 100%);
            border-bottom: 1px solid #cbd5e1;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            width: 100%;
            z-index: 110;
        }

        .header-title {
            font-size: 18px;
            font-weight: 700;
            color: #0f172a;
        }

        .content-container {
            padding: 32px;
            flex: 1;
            max-width: 1000px;
            width: 100%;
            box-sizing: border-box;
        }

        .alert-success {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #047857;
            padding: 14px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 24px;
        }

        .card-panel {
            background: #ffffff;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            padding: 32px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
            width: 100%;
            box-sizing: border-box;
        }

        .panel-header {
            margin-bottom: 24px;
            padding-bottom: 16px;
            border-bottom: 1px solid #e2e8f0;
        }

        .panel-header h3 {
            font-size: 18px;
            font-weight: 700;
            color: #0f172a;
        }

        .panel-header p {
            font-size: 13px;
            color: #64748b;
            margin-top: 4px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 8px;
        }

        .form-control {
            width: 100%;
            padding: 12px 16px;
            font-size: 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            outline: none;
            background: #f8fafc;
            color: #0f172a;
            transition: border-color 0.2s;
            box-sizing: border-box;
        }

        .form-control:focus {
            border-color: #2563eb;
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .btn-save {
            padding: 12px 24px;
            background-color: #2563eb;
            color: #ffffff;
            font-size: 14px;
            font-weight: 700;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .btn-save:hover {
            background-color: #1d4ed8;
        }

        .top-header-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .header-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .header-brand-badge {
            width: 38px;
            height: 38px;
            background: linear-gradient(135deg, #dc2626, #991b1b);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 20px;
            font-weight: 800;
            box-shadow: 0 3px 8px rgba(220, 38, 38, 0.3);
        }

        .header-brand-text {
            display: flex;
            flex-direction: column;
        }

        .header-brand-text .sub {
            font-size: 9px;
            font-weight: 800;
            color: #b91c1c;
            letter-spacing: 0.8px;
            text-transform: uppercase;
        }

        .header-brand-text .main {
            font-size: 19px;
            font-weight: 900;
            color: #991b1b;
            line-height: 1;
            font-family: 'Times New Roman', serif;
            letter-spacing: 0.5px;
        }

        .top-diamond-group {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .diamond-btn {
            width: 32px;
            height: 32px;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            transform: rotate(45deg);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
            box-shadow: 0 2px 5px rgba(0,0,0,0.04);
            text-decoration: none;
        }

        .diamond-btn i {
            transform: rotate(-45deg);
            font-size: 13px;
            color: #475569;
        }

        .diamond-btn:hover {
            border-color: #2563eb;
            background: #eff6ff;
        }

        .diamond-btn:hover i {
            color: #2563eb;
        }

        .header-search-bar {
            position: relative;
            margin-left: 10px;
        }

        .header-search-bar input {
            width: 220px;
            height: 32px;
            padding: 4px 30px 4px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            font-size: 13px;
            outline: none;
            background: #ffffff;
        }

        .header-search-bar input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.1);
        }

        .header-search-bar i {
            position: absolute;
            right: 10px;
            top: 9px;
            font-size: 12px;
            color: #94a3b8;
        }

        .header-divider {
            width: 1px;
            height: 24px;
            background-color: #cbd5e1;
            margin: 0 4px;
        }

        .admin-footer {
            padding: 20px 32px;
            background: #ffffff;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            font-size: 13px;
            color: #64748b;
        }

        /* Mobile Responsive Utilities */
        .tabs-nav-container {
            display: flex;
            gap: 10px;
            border-bottom: 2px solid #f1f5f9;
            margin-bottom: 24px;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            padding-bottom: 4px;
        }

        .form-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .logo-favicon-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 24px;
            padding: 20px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
        }

        @media (max-width: 768px) {
            .main-wrapper {
                margin-left: 0 !important;
            }
            .content-container {
                padding: 16px !important;
            }
            .card-panel {
                padding: 16px !important;
                border-radius: 10px !important;
            }
            .form-grid-2, .logo-favicon-grid {
                grid-template-columns: 1fr !important;
                gap: 14px !important;
            }
            .logo-favicon-grid {
                padding: 12px !important;
            }
            .tab-btn {
                white-space: nowrap !important;
                font-size: 13px !important;
                padding: 8px 12px !important;
            }
            .instagram-group {
                max-width: 100% !important;
            }
            .btn-save {
                width: 100% !important;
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

        <main class="content-container">
            <?php if(!empty($success)): ?>
                <div class="alert-success"><i class="fa-solid fa-circle-check"></i> <?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <div class="card-panel">
                <div class="panel-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
                    <div>
                        <h3>System & Site Settings</h3>
                        <p>Configure general info, social profiles, SEO meta tags, analytics, and maintenance mode</p>
                    </div>
                </div>

                <!-- Tabs Navigation -->
                <div class="tabs-nav-container">
                    <button type="button" class="tab-btn active" onclick="switchTab(event, 'tab-general')"><i class="fa-solid fa-gear"></i> General Settings</button>
                    <button type="button" class="tab-btn" onclick="switchTab(event, 'tab-social')"><i class="fa-solid fa-share-nodes"></i> Social Links</button>
                    <button type="button" class="tab-btn" onclick="switchTab(event, 'tab-seo')"><i class="fa-solid fa-magnifying-glass"></i> SEO & Meta</button>
                    <button type="button" class="tab-btn" onclick="switchTab(event, 'tab-system')"><i class="fa-solid fa-shield-halved"></i> Maintenance & Analytics</button>
                </div>

                <style>
                    .tab-btn {
                        padding: 10px 18px;
                        font-size: 14px;
                        font-weight: 600;
                        color: #64748b;
                        background: none;
                        border: none;
                        border-bottom: 3px solid transparent;
                        cursor: pointer;
                        display: flex;
                        align-items: center;
                        gap: 8px;
                        transition: all 0.2s;
                        margin-bottom: -2px;
                    }
                    .tab-btn:hover {
                        color: #2563eb;
                    }
                    .tab-btn.active {
                        color: #2563eb;
                        border-bottom-color: #2563eb;
                    }
                    .tab-content {
                        display: none;
                    }
                    .tab-content.active {
                        display: block;
                    }
                    .input-icon-group {
                        position: relative;
                    }
                    .input-icon-group i {
                        position: absolute;
                        left: 14px;
                        top: 50%;
                        transform: translateY(-50%);
                        color: #94a3b8;
                    }
                    .input-icon-group input {
                        padding-left: 42px;
                    }
                </style>

                <form method="POST" action="<?php echo site_url('admin/site_settings'); ?>" enctype="multipart/form-data">
                    
                    <!-- Tab 1: General Settings -->
                    <div id="tab-general" class="tab-content active">
                        <div class="form-grid-2">
                            <div class="form-group">
                                <label for="site_name">System / Platform Name</label>
                                <input type="text" id="site_name" name="site_name" class="form-control" value="<?php echo htmlspecialchars($settings->site_name ?? ''); ?>" required>
                            </div>

                            <div class="form-group">
                                <label for="site_title">Site Title / Tagline</label>
                                <input type="text" id="site_title" name="site_title" class="form-control" value="<?php echo htmlspecialchars($settings->site_title ?? ''); ?>" required>
                            </div>
                        </div>

                        <div class="form-grid-2">
                            <div class="form-group">
                                <label for="contact_email">Support & Contact Email</label>
                                <input type="email" id="contact_email" name="contact_email" class="form-control" value="<?php echo htmlspecialchars($settings->contact_email ?? ''); ?>" required>
                            </div>

                            <div class="form-group">
                                <label for="contact_phone">Contact Phone Number</label>
                                <input type="text" id="contact_phone" name="contact_phone" class="form-control" value="<?php echo htmlspecialchars($settings->contact_phone ?? ''); ?>">
                            </div>
                        </div>

                        <!-- System Logo and Favicon Section with Dual Button (Local Upload + File Manager Picker) -->
                        <div class="logo-favicon-grid">
                            
                            <!-- System Logo Box -->
                            <div style="background: #ffffff; border: 1px solid #cbd5e1; border-radius: 12px; padding: 18px; display: flex; flex-direction: column; justify-content: space-between;">
                                <div>
                                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                                        <label style="font-size: 13px; font-weight: 800; color: #0f172a; text-transform: uppercase; letter-spacing: 0.5px;">
                                            <i class="fa-solid fa-image" style="color: #2563eb;"></i> System Logo
                                        </label>
                                        <span style="background: #ecfdf5; color: #047857; font-size: 11px; font-weight: 700; padding: 3px 8px; border-radius: 6px; border: 1px solid #a7f3d0;">Active Logo</span>
                                    </div>

                                    <!-- Current Logo Preview Container -->
                                    <div style="background: #ffffff; border: 2px dashed #cbd5e1; border-radius: 10px; padding: 14px; text-align: center; min-height: 90px; display: flex; align-items: center; justify-content: center;">
                                        <?php if(!empty($settings->site_logo)): ?>
                                            <img id="logo_preview_img" src="<?php echo base_url('uploads/' . $settings->site_logo); ?>" alt="System Logo" style="max-height: 55px; max-width: 100%; object-fit: contain;">
                                        <?php else: ?>
                                            <img id="logo_preview_img" src="" alt="System Logo" style="max-height: 55px; max-width: 100%; object-fit: contain; display: none;">
                                            <span id="logo_preview_placeholder" style="color: #94a3b8; font-size: 13px; font-weight: 600;"><i class="fa-solid fa-image"></i> No Logo Set</span>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <input type="hidden" name="site_logo_selected" id="site_logo_selected_val" value="">
                                    <input type="file" name="site_logo" id="site_logo_file_input" accept="image/*" style="display: none;" onchange="previewLocalImage(this, 'logo_preview_img', 'site_logo_filename_display')">
                                    
                                    <div id="site_logo_filename_display" style="font-size: 11px; color: #64748b; margin-top: 8px; font-weight: 600; text-align: center;">
                                        <?php echo !empty($settings->site_logo) ? 'Current: ' . htmlspecialchars((string)($settings->site_logo ?? '')) : 'No file chosen'; ?>
                                    </div>
                                </div>

                                <!-- 2 Choice Buttons -->
                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-top: 14px;">
                                    <button type="button" onclick="document.getElementById('site_logo_file_input').click()" style="background: #2563eb; color: #ffffff; border: none; padding: 9px 10px; border-radius: 8px; font-size: 12px; font-weight: 700; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 6px; transition: background 0.2s;">
                                        <i class="fa-solid fa-upload"></i> Upload PC
                                    </button>
                                    <button type="button" onclick="openMediaPicker('logo')" style="background: #6366f1; color: #ffffff; border: none; padding: 9px 10px; border-radius: 8px; font-size: 12px; font-weight: 700; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 6px; transition: background 0.2s;">
                                        <i class="fa-solid fa-folder-open"></i> File Manager
                                    </button>
                                </div>
                            </div>

                            <!-- Favicon Icon Box -->
                            <div style="background: #ffffff; border: 1px solid #cbd5e1; border-radius: 12px; padding: 18px; display: flex; flex-direction: column; justify-content: space-between;">
                                <div>
                                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                                        <label style="font-size: 13px; font-weight: 800; color: #0f172a; text-transform: uppercase; letter-spacing: 0.5px;">
                                            <i class="fa-solid fa-icons" style="color: #6366f1;"></i> Favicon Icon
                                        </label>
                                        <span style="background: #eff6ff; color: #1d4ed8; font-size: 11px; font-weight: 700; padding: 3px 8px; border-radius: 6px; border: 1px solid #bfdbfe;">Active Favicon</span>
                                    </div>

                                    <!-- Current Favicon Preview Container -->
                                    <div style="background: #ffffff; border: 2px dashed #cbd5e1; border-radius: 10px; padding: 14px; text-align: center; min-height: 90px; display: flex; align-items: center; justify-content: center;">
                                        <?php if(!empty($settings->favicon)): ?>
                                            <img id="favicon_preview_img" src="<?php echo base_url('uploads/' . $settings->favicon); ?>" alt="Favicon" style="max-height: 40px; max-width: 100%; object-fit: contain;">
                                        <?php else: ?>
                                            <img id="favicon_preview_img" src="" alt="Favicon" style="max-height: 40px; max-width: 100%; object-fit: contain; display: none;">
                                            <span id="favicon_preview_placeholder" style="color: #94a3b8; font-size: 13px; font-weight: 600;"><i class="fa-solid fa-icons"></i> No Favicon Set</span>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <input type="hidden" name="favicon_selected" id="favicon_selected_val" value="">
                                    <input type="file" name="favicon" id="favicon_file_input" accept="image/*" style="display: none;" onchange="previewLocalImage(this, 'favicon_preview_img', 'favicon_filename_display')">
                                    
                                    <div id="favicon_filename_display" style="font-size: 11px; color: #64748b; margin-top: 8px; font-weight: 600; text-align: center;">
                                        <?php echo !empty($settings->favicon) ? 'Current: ' . htmlspecialchars((string)($settings->favicon ?? '')) : 'No file chosen'; ?>
                                    </div>
                                </div>

                                <!-- 2 Choice Buttons -->
                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-top: 14px;">
                                    <button type="button" onclick="document.getElementById('favicon_file_input').click()" style="background: #2563eb; color: #ffffff; border: none; padding: 9px 10px; border-radius: 8px; font-size: 12px; font-weight: 700; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 6px; transition: background 0.2s;">
                                        <i class="fa-solid fa-upload"></i> Upload PC
                                    </button>
                                    <button type="button" onclick="openMediaPicker('favicon')" style="background: #6366f1; color: #ffffff; border: none; padding: 9px 10px; border-radius: 8px; font-size: 12px; font-weight: 700; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 6px; transition: background 0.2s;">
                                        <i class="fa-solid fa-folder-open"></i> File Manager
                                    </button>
                                </div>
                            </div>

                        </div>

                        <div class="form-group">
                            <label for="address">Official Address / Location</label>
                            <textarea id="address" name="address" class="form-control" rows="3" placeholder="e.g. Level 5, Tech Tower, Dhaka, Bangladesh"><?php echo htmlspecialchars($settings->address ?? ''); ?></textarea>
                        </div>

                        <div class="form-group">
                            <label for="copyright_text">Footer Copyright Text</label>
                            <input type="text" id="copyright_text" name="copyright_text" class="form-control" value="<?php echo htmlspecialchars($settings->copyright_text ?? ''); ?>">
                        </div>
                    </div>

                    <!-- Tab 2: Social Media Links -->
                    <div id="tab-social" class="tab-content">
                        <div class="form-grid-2">
                            <div class="form-group">
                                <label for="facebook_url">Facebook Page URL</label>
                                <div class="input-icon-group">
                                    <i class="fa-brands fa-facebook" style="color: #1877f2;"></i>
                                    <input type="url" id="facebook_url" name="facebook_url" class="form-control" placeholder="https://facebook.com/yourpage" value="<?php echo htmlspecialchars($settings->facebook_url ?? ''); ?>">
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="twitter_url">Twitter / X URL</label>
                                <div class="input-icon-group">
                                    <i class="fa-brands fa-x-twitter" style="color: #000000;"></i>
                                    <input type="url" id="twitter_url" name="twitter_url" class="form-control" placeholder="https://x.com/yourhandle" value="<?php echo htmlspecialchars($settings->twitter_url ?? ''); ?>">
                                </div>
                            </div>
                        </div>

                        <div class="form-grid-2">
                            <div class="form-group">
                                <label for="linkedin_url">LinkedIn Company Page</label>
                                <div class="input-icon-group">
                                    <i class="fa-brands fa-linkedin" style="color: #0a66c2;"></i>
                                    <input type="url" id="linkedin_url" name="linkedin_url" class="form-control" placeholder="https://linkedin.com/company/yourcompany" value="<?php echo htmlspecialchars($settings->linkedin_url ?? ''); ?>">
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="youtube_url">YouTube Channel URL</label>
                                <div class="input-icon-group">
                                    <i class="fa-brands fa-youtube" style="color: #ff0000;"></i>
                                    <input type="url" id="youtube_url" name="youtube_url" class="form-control" placeholder="https://youtube.com/@yourchannel" value="<?php echo htmlspecialchars($settings->youtube_url ?? ''); ?>">
                                </div>
                            </div>
                        </div>

                        <div class="form-group instagram-group" style="max-width: 50%;">
                            <label for="instagram_url">Instagram Profile URL</label>
                            <div class="input-icon-group">
                                <i class="fa-brands fa-instagram" style="color: #e4405f;"></i>
                                <input type="url" id="instagram_url" name="instagram_url" class="form-control" placeholder="https://instagram.com/yourprofile" value="<?php echo htmlspecialchars($settings->instagram_url ?? ''); ?>">
                            </div>
                        </div>
                    </div>

                    <!-- Tab 3: SEO & Meta Tags -->
                    <div id="tab-seo" class="tab-content">
                        <div class="form-group">
                            <label for="meta_keywords">Meta Keywords (Comma Separated)</label>
                            <input type="text" id="meta_keywords" name="meta_keywords" class="form-control" placeholder="e.g. school management, education software, edu nur-lab, saas" value="<?php echo htmlspecialchars($settings->meta_keywords ?? ''); ?>">
                        </div>

                        <div class="form-group">
                            <label for="meta_description">Meta Description</label>
                            <textarea id="meta_description" name="meta_description" class="form-control" rows="4" placeholder="Brief summary of your platform for Google search results..."><?php echo htmlspecialchars($settings->meta_description ?? ''); ?></textarea>
                        </div>
                    </div>

                    <!-- Tab 4: Maintenance & Analytics -->
                    <div id="tab-system" class="tab-content">
                        <div class="form-group" style="background: #fffbebf5; border: 1px solid #fef3c7; padding: 20px; border-radius: 10px; margin-bottom: 24px;">
                            <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; font-size: 15px; font-weight: 700; color: #92400e;">
                                <input type="checkbox" name="maintenance_mode" value="1" <?php echo (!empty($settings->maintenance_mode) && $settings->maintenance_mode == 1) ? 'checked' : ''; ?> style="width: 18px; height: 18px;">
                                Enable System Maintenance Mode
                            </label>
                            <p style="font-size: 13px; color: #b45309; margin-top: 6px; margin-left: 28px;">
                                When enabled, regular visitors will see a maintenance notice page instead of the landing page. Super Admins will still have full access.
                            </p>
                        </div>

                        <div class="form-group">
                            <label for="maintenance_message">Maintenance Mode Notice Message</label>
                            <textarea id="maintenance_message" name="maintenance_message" class="form-control" rows="3" placeholder="We are currently upgrading our platform. Please check back shortly!"><?php echo htmlspecialchars($settings->maintenance_message ?? 'We are performing scheduled system maintenance. We will be back online shortly!'); ?></textarea>
                        </div>

                        <div class="form-group" style="margin-top: 24px; padding-top: 20px; border-top: 1px solid #e2e8f0;">
                            <label for="google_analytics_id">Google Analytics Measurement ID (GA4 / GTM)</label>
                            <div class="input-icon-group">
                                <i class="fa-solid fa-chart-line" style="color: #ea580c;"></i>
                                <input type="text" id="google_analytics_id" name="google_analytics_id" class="form-control" placeholder="e.g. G-XXXXXXXXXX or UA-XXXXXXXX-X" value="<?php echo htmlspecialchars($settings->google_analytics_id ?? ''); ?>">
                            </div>
                        </div>
                    </div>

                    <div style="margin-top: 32px; padding-top: 20px; border-top: 1px solid #e2e8f0; display: flex; justify-content: flex-end;">
                        <button type="submit" class="btn-save"><i class="fa-solid fa-floppy-disk"></i> Save Site Settings</button>
                    </div>
                </form>
            </div>
        </main>

        <!-- File Manager Image Picker Modal -->
        <div id="mediaPickerModal" style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(15, 23, 42, 0.65); display: none; align-items: center; justify-content: center; z-index: 9999; backdrop-filter: blur(4px);">
            <div style="background: #ffffff; border: 1px solid #e2e8f0; width: 92%; max-width: 680px; max-height: 85vh; border-radius: 16px; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); display: flex; flex-direction: column; overflow: hidden;">
                <div style="padding: 18px 24px; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: space-between; background: #f8fafc;">
                    <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; display: flex; align-items: center; gap: 10px; margin: 0;">
                        <i class="fa-solid fa-folder-open" style="color: #6366f1;"></i> Select Image from File Manager
                    </h3>
                    <button type="button" onclick="closeMediaPicker()" style="background: none; border: none; color: #64748b; font-size: 20px; cursor: pointer;"><i class="fa-solid fa-xmark"></i></button>
                </div>

                <div style="padding: 20px; overflow-y: auto; flex: 1;">
                    <?php if(!empty($media_files)): ?>
                        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(130px, 1fr)); gap: 14px;">
                            <?php foreach($media_files as $mf): ?>
                                <div class="media-select-card" onclick="selectMediaFile('<?php echo htmlspecialchars($mf['name']); ?>', '<?php echo htmlspecialchars($mf['url']); ?>')" style="border: 2px solid #e2e8f0; border-radius: 10px; padding: 10px; text-align: center; cursor: pointer; transition: all 0.2s; background: #ffffff;">
                                    <img src="<?php echo htmlspecialchars($mf['url']); ?>" alt="<?php echo htmlspecialchars($mf['name']); ?>" style="height: 75px; width: 100%; object-fit: contain; border-radius: 6px; margin-bottom: 6px; background: #f8fafc;">
                                    <div style="font-size: 11px; font-weight: 700; color: #334155; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"><?php echo htmlspecialchars($mf['name']); ?></div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div style="text-align: center; padding: 40px; color: #64748b;">
                            <i class="fa-solid fa-images" style="font-size: 36px; color: #cbd5e1; margin-bottom: 12px;"></i>
                            <p style="font-size: 14px; font-weight: 700;">No images uploaded in File Manager yet.</p>
                            <p style="font-size: 12px; color: #94a3b8; margin-top: 4px;">Use "Upload PC" to upload images directly.</p>
                        </div>
                    <?php endif; ?>
                </div>

                <div style="padding: 14px 24px; border-top: 1px solid #e2e8f0; background: #f8fafc; text-align: right;">
                    <button type="button" onclick="closeMediaPicker()" style="padding: 9px 20px; background: #ffffff; border: 1px solid #cbd5e1; color: #475569; border-radius: 8px; font-size: 13px; font-weight: 700; cursor: pointer;">Cancel</button>
                </div>
            </div>
        </div>

        <footer class="admin-footer">
            &copy; <?php echo date('Y'); ?> Edu Nur-Lab Administration Panel. All rights reserved.
        </footer>
    </div>

    <script>
        let currentPickerTarget = 'logo';

        function openMediaPicker(target) {
            currentPickerTarget = target;
            document.getElementById('mediaPickerModal').style.display = 'flex';
        }

        function closeMediaPicker() {
            document.getElementById('mediaPickerModal').style.display = 'none';
        }

        function selectMediaFile(filename, fileurl) {
            if (currentPickerTarget === 'logo') {
                document.getElementById('site_logo_selected_val').value = filename;
                const img = document.getElementById('logo_preview_img');
                img.src = fileurl;
                img.style.display = 'block';
                const placeholder = document.getElementById('logo_preview_placeholder');
                if (placeholder) placeholder.style.display = 'none';
                const logoDisp = document.getElementById('site_logo_filename_display');
                if (logoDisp) {
                    logoDisp.innerHTML = '<span style="color: #059669; font-weight: 700;"><i class="fa-solid fa-check-circle"></i> File Manager: </span>';
                    logoDisp.querySelector('span').appendChild(document.createTextNode(filename || ''));
                }
            } else if (currentPickerTarget === 'favicon') {
                document.getElementById('favicon_selected_val').value = filename;
                const img = document.getElementById('favicon_preview_img');
                img.src = fileurl;
                img.style.display = 'block';
                const placeholder = document.getElementById('favicon_preview_placeholder');
                if (placeholder) placeholder.style.display = 'none';
                const favDisp = document.getElementById('favicon_filename_display');
                if (favDisp) {
                    favDisp.innerHTML = '<span style="color: #059669; font-weight: 700;"><i class="fa-solid fa-check-circle"></i> File Manager: </span>';
                    favDisp.querySelector('span').appendChild(document.createTextNode(filename || ''));
                }
            }
            closeMediaPicker();
        }

        function previewLocalImage(input, imgId, labelId) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = document.getElementById(imgId);
                    img.src = e.target.result;
                    img.style.display = 'block';
                    if (imgId === 'logo_preview_img') {
                        const placeholder = document.getElementById('logo_preview_placeholder');
                        if (placeholder) placeholder.style.display = 'none';
                        document.getElementById('site_logo_selected_val').value = '';
                    } else if (imgId === 'favicon_preview_img') {
                        const placeholder = document.getElementById('favicon_preview_placeholder');
                        if (placeholder) placeholder.style.display = 'none';
                        document.getElementById('favicon_selected_val').value = '';
                    }
                    const lblEl = document.getElementById(labelId);
                    if (lblEl) {
                        lblEl.innerHTML = '<span style="color: #2563eb; font-weight: 700;"><i class="fa-solid fa-file-image"></i> Local PC: </span>';
                        lblEl.querySelector('span').appendChild(document.createTextNode(input.files[0].name || ''));
                    }
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        function switchTab(evt, tabId) {
            evt.preventDefault();
            const contents = document.querySelectorAll('.tab-content');
            contents.forEach(c => c.classList.remove('active'));

            const buttons = document.querySelectorAll('.tab-btn');
            buttons.forEach(b => b.classList.remove('active'));

            document.getElementById(tabId).classList.add('active');
            evt.currentTarget.classList.add('active');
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
