<?php 
$is_emp = !empty($is_employee) && !empty($employee);
$page_title = $is_emp ? 'My Profile Settings' : 'Admin Profile Settings';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => $page_title, 'institution' => $institution)); ?>
    <style>
        .settings-card {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            padding: 28px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
            margin-bottom: 24px;
        }

        .settings-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-bottom: 16px;
            margin-bottom: 24px;
            border-bottom: 1px solid #f1f5f9;
        }

        .settings-header h3 {
            font-size: 17px;
            font-weight: 800;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .settings-header p {
            font-size: 13px;
            color: #64748b;
            margin-top: 2px;
        }

        .form-grid-2 {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 20px;
        }

        @media (max-width: 768px) {
            .form-grid-2 { grid-template-columns: 1fr; }
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 6px;
        }

        .form-group input {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 13.5px;
            color: #0f172a;
            background: #ffffff;
            transition: all 0.2s;
            box-sizing: border-box;
            outline: none;
        }

        .form-group input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .btn-primary {
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #ffffff;
            border: none;
            padding: 11px 24px;
            border-radius: 8px;
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.2);
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #1d4ed8, #1e40af);
            transform: translateY(-1px);
        }

        .alert-success {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 600;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .alert-danger {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 600;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .user-preview-card {
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
            border: 1px solid #bfdbfe;
            border-radius: 14px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 18px;
            margin-bottom: 24px;
        }

        .user-avatar-large {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: #2563eb;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            box-shadow: 0 4px 10px rgba(37, 99, 235, 0.25);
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

            <?php 
                $is_emp = !empty($is_employee) && !empty($employee);
                $page_heading = $is_emp ? 'My Profile Settings' : 'Admin Profile Settings';
                $page_subheading = $is_emp ? 'Manage your personal staff profile, email, contact number, and login credentials.' : 'Manage your personal admin account, email, contact number, and login credentials.';

                $display_name = $is_emp ? (trim(($employee->first_name ?? '') . ' ' . ($employee->last_name ?? '')) ?: $employee->username) : ($institution->admin_username ?? 'Institute Admin');
                $display_role = $is_emp ? ucfirst($employee->role ?? 'Staff') : 'Administrator';
                $display_email = $is_emp ? ($employee->email ?? 'No email provided') : ($institution->email ?? 'No email provided');
                $display_phone = $is_emp ? ($employee->phone ?? '') : ($institution->phone ?? '');
                $display_username = $is_emp ? ($employee->username ?? '') : ($institution->admin_username ?? '');
            ?>

            <!-- Breadcrumb / Header Title -->
            <div style="margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
                <div>
                    <h2 style="font-size: 22px; font-weight: 800; color: #0f172a;"><?php echo htmlspecialchars($page_heading); ?></h2>
                    <p style="font-size: 13.5px; color: #64748b; margin-top: 2px;"><?php echo htmlspecialchars($page_subheading); ?></p>
                </div>
                <?php if (!$is_emp): ?>
                <div>
                    <a href="<?php echo site_url('institution/institute_settings'); ?>" style="font-size: 12.5px; font-weight: 700; color: #2563eb; background: #eff6ff; border: 1px solid #bfdbfe; padding: 7px 14px; border-radius: 10px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                        <i class="fa-solid fa-school"></i> Switch to Institute Setting
                    </a>
                </div>
                <?php endif; ?>
            </div>

            <?php if (!empty($success)): ?>
                <div class="alert-success">
                    <i class="fa-solid fa-circle-check" style="font-size: 16px;"></i>
                    <span><?php echo htmlspecialchars($success); ?></span>
                </div>
            <?php endif; ?>

            <?php if (!empty($error)): ?>
                <div class="alert-danger">
                    <i class="fa-solid fa-circle-exclamation" style="font-size: 16px;"></i>
                    <span><?php echo htmlspecialchars($error); ?></span>
                </div>
            <?php endif; ?>

            <!-- User Overview Banner -->
            <div class="user-preview-card">
                <div class="user-avatar-large">
                    <i class="fa-solid <?php echo $is_emp ? 'fa-chalkboard-user' : 'fa-user-shield'; ?>"></i>
                </div>
                <div>
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <h3 style="font-size: 18px; font-weight: 800; color: #0f172a; margin: 0;">
                            <?php echo htmlspecialchars($display_name); ?>
                        </h3>
                        <span style="background: #2563eb; color: #fff; font-size: 10.5px; font-weight: 800; text-transform: uppercase; padding: 2px 8px; border-radius: 12px; letter-spacing: 0.5px;">
                            <?php echo htmlspecialchars($display_role); ?>
                        </span>
                    </div>
                    <div style="font-size: 13px; color: #475569; margin-top: 4px;">
                        <i class="fa-regular fa-envelope" style="margin-right: 4px;"></i> <?php echo htmlspecialchars($display_email); ?> &nbsp;|&nbsp; 
                        <i class="fa-solid fa-school" style="margin-right: 4px;"></i> <?php echo htmlspecialchars($institution->school_name ?? 'School'); ?>
                    </div>
                </div>
            </div>

            <form method="POST" action="<?php echo site_url('institution/profile'); ?>">
                
                <!-- Account Contact & Personal Details -->
                <div class="settings-card">
                    <div class="settings-header">
                        <div>
                            <h3><i class="fa-solid fa-address-card" style="color: #2563eb;"></i> Personal & Contact Info</h3>
                            <p>Official communication details for this account</p>
                        </div>
                    </div>

                    <?php if ($is_emp): ?>
                    <div class="form-grid-2">
                        <div class="form-group">
                            <label>First Name <span style="color: #ef4444;">*</span></label>
                            <input type="text" name="first_name" value="<?php echo htmlspecialchars($employee->first_name ?? ''); ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Last Name</label>
                            <input type="text" name="last_name" value="<?php echo htmlspecialchars($employee->last_name ?? ''); ?>">
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label>Login Username <span style="color: #ef4444;">*</span></label>
                            <input type="text" name="username" value="<?php echo htmlspecialchars($display_username); ?>" required autocomplete="off">
                            <small style="color: #64748b; font-size: 11px;">Username used for logging into the portal.</small>
                        </div>

                        <div class="form-group">
                            <label>Email Address</label>
                            <input type="email" name="email" value="<?php echo htmlspecialchars($display_email); ?>" placeholder="staff@example.com">
                            <small style="color: #64748b; font-size: 11px;">Notifications and recovery details.</small>
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group" style="margin-bottom: 0;">
                            <label>Contact Phone / Mobile</label>
                            <input type="text" name="phone" value="<?php echo htmlspecialchars($display_phone); ?>" placeholder="+8801XXXXXXXXX">
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <label>Assigned Role / Designation</label>
                            <input type="text" value="<?php echo htmlspecialchars($display_role); ?>" readonly style="background: #f8fafc; color: #64748b; cursor: not-allowed;">
                        </div>
                    </div>
                    <?php else: ?>
                    <div class="form-grid-2">
                        <div class="form-group">
                            <label>Admin Login Username <span style="color: #ef4444;">*</span></label>
                            <input type="text" name="admin_username" value="<?php echo htmlspecialchars($institution->admin_username ?? ''); ?>" required autocomplete="off">
                            <small style="color: #64748b; font-size: 11px;">Username used for logging into the portal.</small>
                        </div>

                        <div class="form-group">
                            <label>Admin Email Address</label>
                            <input type="email" name="email" value="<?php echo htmlspecialchars($institution->email ?? ''); ?>" placeholder="admin@example.com">
                            <small style="color: #64748b; font-size: 11px;">Password recovery and system notifications will be sent here.</small>
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group" style="margin-bottom: 0;">
                            <label>Contact Phone / Mobile</label>
                            <input type="text" name="phone" value="<?php echo htmlspecialchars($institution->phone ?? ''); ?>" placeholder="+8801XXXXXXXXX">
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <label>Designation / Role</label>
                            <input type="text" value="Super Administrator / Principal" readonly style="background: #f8fafc; color: #64748b; cursor: not-allowed;">
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Security & Password Section -->
                <div class="settings-card">
                    <div class="settings-header">
                        <div>
                            <h3><i class="fa-solid fa-shield-halved" style="color: #10b981;"></i> Security & Password</h3>
                            <p>Update your account password</p>
                        </div>
                    </div>

                    <div class="form-grid-2">
                        <div class="form-group" style="margin-bottom: 0;">
                            <label>New Password (leave blank to keep current)</label>
                            <input type="password" name="<?php echo $is_emp ? 'password' : 'admin_password'; ?>" placeholder="••••••••" autocomplete="new-password">
                            <small style="color: #64748b; font-size: 11px; margin-top: 4px; display: block;">Enter a new password only if you wish to change it.</small>
                        </div>
                        <div class="form-group" style="margin-bottom: 0;">
                            <label>Password Policy</label>
                            <div style="font-size: 12.5px; color: #475569; background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 8px; padding: 10px 14px;">
                                <i class="fa-solid fa-info-circle" style="color: #2563eb; margin-right: 4px;"></i> Use at least 6 characters with a combination of letters and numbers for strong security.
                            </div>
                        </div>
                    </div>
                </div>

                <div style="display: flex; justify-content: flex-end; margin-bottom: 40px;">
                    <button type="submit" class="btn-primary">
                        <i class="fa-solid fa-floppy-disk"></i> <?php echo $is_emp ? 'Update My Profile' : 'Update Admin Profile'; ?>
                    </button>
                </div>

            </form>

        </main>

        <footer class="inst-footer">
            &copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($institution->school_name ?? 'Edu Nur'); ?>. Powered by Nur-Lab Solution.
        </footer>
    </div>

</body>
</html>
