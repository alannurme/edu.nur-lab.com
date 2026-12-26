<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('admin/includes/head', array('page_title' => 'Profile Settings')); ?>
    <style>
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
        }

        .menu-link:hover, .menu-item.active .menu-link {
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
        }

        /* Top Header Navigation Bar Styling */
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

        .content-container {
            padding: 32px;
            flex: 1;
            max-width: 800px;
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

        .admin-footer {
            padding: 20px 32px;
            background: #ffffff;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            font-size: 13px;
            color: #64748b;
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
                <div class="panel-header">
                    <h3>Account Profile Settings</h3>
                    <p>Update your admin profile information and password</p>
                </div>

                <form method="POST" action="<?php echo site_url('admin/profile_settings'); ?>" enctype="multipart/form-data">
                    
                    <div style="display: flex; align-items: center; gap: 20px; margin-bottom: 24px; padding-bottom: 20px; border-bottom: 1px solid #e2e8f0;">
                        <?php 
                            $avatar_url = !empty($user['avatar']) ? base_url('uploads/' . $user['avatar']) : base_url('uploads/admin_avatar.jpg');
                        ?>
                        <img src="<?php echo $avatar_url; ?>" alt="Avatar" style="width: 80px; height: 80px; border-radius: 50%; object-fit: cover; border: 3px solid #2563eb;">
                        <div>
                            <label for="avatar" style="display: block; font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 6px;">Profile Picture / Avatar</label>
                            <input type="file" id="avatar" name="avatar" accept="image/*" class="form-control" style="padding: 8px 12px; font-size: 13px;">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div class="form-group">
                            <label for="name">Super Admin Name / Username</label>
                            <input type="text" id="name" name="name" class="form-control" value="<?php echo htmlspecialchars($user['name']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="text" id="phone" name="phone" class="form-control" placeholder="+8801700000000" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                        </div>

                        <div class="form-group">
                            <label for="designation">Designation / Role Title</label>
                            <input type="text" id="designation" name="designation" class="form-control" placeholder="Super Administrator / Systems Head" value="<?php echo htmlspecialchars($user['designation'] ?? ''); ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="address">Address / Location</label>
                        <textarea id="address" name="address" class="form-control" rows="3" placeholder="Enter physical address..."><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="password">New Password (Leave blank to keep current password)</label>
                        <input type="password" id="password" name="password" class="form-control" placeholder="••••••••">
                    </div>

                    <button type="submit" class="btn-save"><i class="fa-solid fa-floppy-disk"></i> Save Profile Changes</button>
                </form>
            </div>
        </main>

        <footer class="admin-footer">
            &copy; <?php echo date('Y'); ?> Edu Nur-Lab Administration Panel. All rights reserved.
        </footer>
    </div>

    <script>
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
