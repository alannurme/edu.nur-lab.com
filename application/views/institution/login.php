<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unified Portal Login | Edu Nur-Lab</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Noto+Serif+Bengali:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --brand-primary: #2563eb;
            --brand-gradient: linear-gradient(135deg, #2563eb 0%, #1d4ed8 50%, #4338ca 100%);
            --brand-dark: #0f172a;
            --bg-color: #f8fafc;
            --card-border: #e2e8f0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', 'Noto Serif Bengali', sans-serif;
        }

        body {
            background-color: #0b1329;
            background-image: 
                radial-gradient(at 0% 0%, rgba(37, 99, 235, 0.35) 0px, transparent 50%),
                radial-gradient(at 100% 0%, rgba(124, 58, 237, 0.3) 0px, transparent 50%),
                radial-gradient(at 50% 100%, rgba(14, 165, 233, 0.25) 0px, transparent 50%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            position: relative;
            overflow-x: hidden;
        }

        /* Subtle animated background shapes */
        .ambient-glow {
            position: absolute;
            width: 450px;
            height: 450px;
            background: radial-gradient(circle, rgba(59, 130, 246, 0.2) 0%, rgba(59, 130, 246, 0) 70%);
            top: 20%;
            left: 10%;
            border-radius: 50%;
            filter: blur(40px);
            pointer-events: none;
            animation: pulseGlow 8s infinite alternate ease-in-out;
        }

        @keyframes pulseGlow {
            0% { transform: scale(0.9) translate(0, 0); opacity: 0.6; }
            100% { transform: scale(1.1) translate(30px, -20px); opacity: 1; }
        }

        .login-wrapper {
            width: 100%;
            max-width: 460px;
            position: relative;
            z-index: 10;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.8);
            border-radius: 24px;
            padding: 38px 34px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35), 0 0 0 1px rgba(255, 255, 255, 0.1);
            position: relative;
        }

        .login-brand {
            text-align: center;
            margin-bottom: 24px;
        }

        .brand-badge {
            width: 58px;
            height: 58px;
            border-radius: 16px;
            background: var(--brand-gradient);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            margin-bottom: 14px;
            box-shadow: 0 10px 20px -3px rgba(37, 99, 235, 0.35);
        }

        .brand-title {
            font-size: 22px;
            font-weight: 800;
            color: var(--brand-dark);
            letter-spacing: -0.5px;
        }

        .brand-subtitle {
            font-size: 13.5px;
            color: #64748b;
            margin-top: 4px;
            font-weight: 500;
        }

        /* Unified Role Badges Pill */
        .portal-role-badges {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-wrap: wrap;
            gap: 6px;
            margin-bottom: 24px;
            background: #f1f5f9;
            padding: 6px;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
        }

        .role-pill {
            font-size: 11.5px;
            font-weight: 700;
            padding: 5px 11px;
            border-radius: 9px;
            color: #475569;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            cursor: pointer;
            transition: all 0.2s ease;
            user-select: none;
        }

        .role-pill.active {
            background: #ffffff;
            color: #2563eb;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
        }

        .role-pill:hover:not(.active) {
            color: #0f172a;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 7px;
        }

        .input-group-custom {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 15px;
            pointer-events: none;
            transition: color 0.2s ease;
        }

        .input-field {
            width: 100%;
            padding: 12px 14px 12px 42px;
            border: 1.5px solid #cbd5e1;
            border-radius: 12px;
            font-size: 14px;
            outline: none;
            background: #f8fafc;
            color: #0f172a;
            transition: all 0.2s ease;
            box-sizing: border-box;
        }

        .input-field:focus {
            background: #ffffff;
            border-color: #2563eb;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
        }

        .input-field:focus + .input-icon {
            color: #2563eb;
        }

        .password-toggle {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            cursor: pointer;
            font-size: 15px;
            padding: 4px;
            transition: color 0.2s ease;
        }

        .password-toggle:hover {
            color: #475569;
        }

        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 22px;
            font-size: 13px;
        }

        .remember-wrap {
            display: flex;
            align-items: center;
            gap: 7px;
            color: #475569;
            font-weight: 600;
            cursor: pointer;
        }

        .remember-wrap input[type="checkbox"] {
            width: 16px;
            height: 16px;
            border-radius: 4px;
            accent-color: #2563eb;
            cursor: pointer;
        }

        .forgot-link {
            color: #2563eb;
            font-weight: 700;
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .forgot-link:hover {
            text-decoration: underline;
            color: #1d4ed8;
        }

        .btn-login {
            width: 100%;
            padding: 13px 20px;
            background: var(--brand-gradient);
            color: #ffffff;
            border: none;
            border-radius: 12px;
            font-size: 14.5px;
            font-weight: 800;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.35);
            transition: all 0.2s ease;
        }

        .btn-login:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(37, 99, 235, 0.45);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .alert-box {
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-danger-custom {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
        }

        .alert-success-custom {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #15803d;
        }

        .portal-helper-card {
            background: #f8fafc;
            border: 1px dashed #cbd5e1;
            border-radius: 12px;
            padding: 12px 16px;
            margin-top: 22px;
            font-size: 12px;
            color: #64748b;
            text-align: center;
            line-height: 1.5;
        }

        .login-footer-links {
            text-align: center;
            margin-top: 24px;
            font-size: 13px;
            color: #94a3b8;
        }

        .login-footer-links a {
            color: #38bdf8;
            font-weight: 700;
            text-decoration: none;
        }

        .login-footer-links a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="ambient-glow"></div>

    <div class="login-wrapper">
        <div class="login-card">

            <!-- Brand Header -->
            <div class="login-brand">
                <div class="brand-badge">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>
                <h1 class="brand-title">Institution Portal</h1>
                <p class="brand-subtitle">Unified Login for Admin, Staff, Student &amp; Parents</p>
            </div>

            <!-- Role Selector Indicator (Auto-switches placeholder guidance) -->
            <div class="portal-role-badges">
                <span class="role-pill active" id="pill-all" onclick="selectRoleHint('all', 'Username / Admission No / Phone / Email')">
                    <i class="fa-solid fa-id-badge"></i> All Roles
                </span>
                <span class="role-pill" id="pill-admin" onclick="selectRoleHint('admin', 'Admin Username')">
                    <i class="fa-solid fa-shield-halved"></i> Admin / Staff
                </span>
                <span class="role-pill" id="pill-student" onclick="selectRoleHint('student', 'Student Admission No / Username')">
                    <i class="fa-solid fa-user-graduate"></i> Student
                </span>
                <span class="role-pill" id="pill-parent" onclick="selectRoleHint('parent', 'Parent Username / Phone No')">
                    <i class="fa-solid fa-hands-holding-child"></i> Parent
                </span>
            </div>

            <!-- Error Notifications -->
            <?php if (!empty($error)): ?>
                <div class="alert-box alert-danger-custom">
                    <i class="fa-solid fa-triangle-exclamation" style="font-size: 16px;"></i>
                    <span><?php echo htmlspecialchars($error); ?></span>
                </div>
            <?php endif; ?>

            <?php if (!empty($success) || $this->session->flashdata('success')): ?>
                <div class="alert-box alert-success-custom">
                    <i class="fa-solid fa-circle-check" style="font-size: 16px;"></i>
                    <span><?php echo htmlspecialchars($success ?? $this->session->flashdata('success')); ?></span>
                </div>
            <?php endif; ?>

            <!-- Unified Login Form -->
            <form method="POST" action="<?php echo site_url('institution/login'); ?>" autocomplete="on">

                <div class="form-group">
                    <label class="form-label" id="field-label-user">User Identifier / Username</label>
                    <div class="input-group-custom">
                        <input type="text" 
                               name="username" 
                               id="login_username" 
                               class="input-field" 
                               placeholder="Username, Admission No, or Phone" 
                               required 
                               autocomplete="username"
                               autofocus>
                        <i class="fa-solid fa-circle-user input-icon"></i>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Password</label>
                    <div class="input-group-custom">
                        <input type="password" 
                               name="password" 
                               id="login_password" 
                               class="input-field" 
                               placeholder="Enter your secret password" 
                               required 
                               autocomplete="current-password">
                        <i class="fa-solid fa-lock input-icon"></i>
                        <span class="password-toggle" onclick="togglePasswordVisibility()">
                            <i class="fa-solid fa-eye" id="togglePasswordIcon"></i>
                        </span>
                    </div>
                </div>

                <div class="form-options">
                    <label class="remember-wrap">
                        <input type="checkbox" name="remember" value="1" checked>
                        <span>Remember Me</span>
                    </label>
                    <a href="javascript:void(0);" onclick="alert('Please contact your institution administrator or class teacher to reset your password.')" class="forgot-link">
                        Forgot Password?
                    </a>
                </div>

                <button type="submit" class="btn-login">
                    <span>Sign In to Portal</span>
                    <i class="fa-solid fa-arrow-right-to-bracket"></i>
                </button>

            </form>

            <div class="portal-helper-card">
                <i class="fa-solid fa-circle-info" style="color: #2563eb; margin-right: 4px;"></i>
                Single unified access point. The system automatically detects your role (<strong>Admin</strong>, <strong>Teacher</strong>, <strong>Student</strong>, or <strong>Parent</strong>) and opens your dedicated panel.
            </div>

        </div>

        <div class="login-footer-links">
            &copy; <?php echo date('Y'); ?> Edu Nur-Lab Platform • <a href="<?php echo site_url(); ?>">Return to Home</a>
        </div>
    </div>

    <script>
        function togglePasswordVisibility() {
            const passInput = document.getElementById('login_password');
            const toggleIcon = document.getElementById('togglePasswordIcon');
            if (passInput.type === 'password') {
                passInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }

        function selectRoleHint(role, placeholder) {
            document.querySelectorAll('.role-pill').forEach(el => el.classList.remove('active'));
            const activePill = document.getElementById('pill-' + role);
            if (activePill) activePill.classList.add('active');

            const userInput = document.getElementById('login_username');
            const label = document.getElementById('field-label-user');
            if (userInput) userInput.placeholder = placeholder;

            if (role === 'student') {
                label.innerText = 'Student Admission No or Username';
            } else if (role === 'parent') {
                label.innerText = 'Parent Username, Phone No, or Code';
            } else if (role === 'admin') {
                label.innerText = 'Admin or Employee Username';
            } else {
                label.innerText = 'User Identifier / Username';
            }
            userInput.focus();
        }
    </script>
</body>
</html>
