<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Add Employee', 'institution' => $institution)); ?>
    <style>
        :root {
            --brand-primary: #f59e0b;
            --brand-primary-hover: #d97706;
            --brand-primary-light: #fffbeb;
            --brand-dark: #0f172a;
            --text-heading: #1e293b;
            --text-body: #334155;
            --text-muted: #64748b;
            --border-soft: #e2e8f0;
            --bg-page: #f8fafc;
            --card-bg: #ffffff;
            --radius-md: 10px;
            --radius-lg: 14px;
            --shadow-card: 0 4px 20px -2px rgba(15, 23, 42, 0.05);
            --shadow-hover: 0 10px 25px -3px rgba(15, 23, 42, 0.08);
        }

        body.dashboard-body {
            background-color: var(--bg-page);
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }

        /* Top Page Header */
        .page-header-wrap {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 24px;
        }

        .page-title {
            font-size: 22px;
            font-weight: 800;
            color: var(--brand-dark);
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 0;
        }

        .page-subtitle {
            font-size: 13px;
            color: var(--text-muted);
            margin: 4px 0 0 0;
        }

        .btn-back-link {
            background: #ffffff;
            color: #334155;
            border: 1px solid var(--border-soft);
            padding: 9px 18px;
            border-radius: var(--radius-md);
            font-weight: 700;
            font-size: 13px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.03);
            transition: all 0.2s;
        }

        .btn-back-link:hover {
            background: #f8fafc;
            color: var(--brand-dark);
            border-color: #cbd5e1;
        }

        .form-card {
            background: var(--card-bg);
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-soft);
            padding: 30px;
            box-shadow: var(--shadow-card);
            margin-bottom: 30px;
        }

        .section-box {
            background: #ffffff;
            border: 1px solid #eef2f6;
            border-radius: 12px;
            padding: 22px;
            margin-bottom: 24px;
            transition: border-color 0.2s;
        }

        .section-box:hover {
            border-color: #cbd5e1;
        }

        .section-header {
            font-size: 14.5px;
            font-weight: 800;
            color: #0f172a;
            padding-bottom: 12px;
            margin-bottom: 18px;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
        }

        .form-grid-3 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 16px;
        }

        .form-grid-2 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 16px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .form-label {
            font-size: 12px;
            font-weight: 700;
            color: #334155;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .form-label .required {
            color: #e11d48;
        }

        .form-control {
            width: 100%;
            padding: 10px 14px;
            border: 1.5px solid #cbd5e1;
            border-radius: 8px;
            font-size: 13.5px;
            color: #0f172a;
            outline: none;
            transition: all 0.2s;
            box-sizing: border-box;
            background: #ffffff;
        }

        .form-control:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
        }

        .btn-submit {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #ffffff;
            border: none;
            padding: 12px 28px;
            border-radius: 10px;
            font-weight: 800;
            font-size: 14px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 14px rgba(245, 158, 11, 0.28);
            transition: all 0.2s;
        }

        .btn-submit:hover {
            transform: translateY(-1.5px);
            box-shadow: 0 6px 18px rgba(245, 158, 11, 0.38);
        }

        .btn-cancel {
            padding: 11px 22px;
            border-radius: 10px;
            border: 1px solid var(--border-soft);
            color: #475569;
            font-weight: 700;
            font-size: 13.5px;
            text-decoration: none;
            background: #f8fafc;
            display: inline-flex;
            align-items: center;
            transition: all 0.2s;
        }

        .btn-cancel:hover {
            background: #e2e8f0;
            color: #1e293b;
        }

        .alert-box {
            padding: 14px 18px;
            border-radius: 12px;
            font-size: 13.5px;
            font-weight: 600;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecdd3; }

        /* Photo Upload & File Manager Styles */
        .photo-upload-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 18px 20px 22px;
            background: #fbfcfe;
            border: 1.5px dashed #cbd5e1;
            border-radius: var(--radius-lg);
            margin: 10px 0 20px;
            transition: all 0.2s ease;
        }
        .photo-upload-container:hover {
            border-color: var(--brand-primary);
            background: #fffdfa;
        }
        .photo-preview-box {
            width: 105px;
            height: 105px;
            background: #ffffff;
            border: 2px dashed #94a3b8;
            border-radius: 50%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            overflow: hidden;
            position: relative;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
            transition: all 0.25s ease;
        }
        .photo-preview-box:hover {
            border-color: var(--brand-primary);
            transform: scale(1.03);
            box-shadow: 0 6px 16px rgba(245, 158, 11, 0.2);
        }
        .photo-preview-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: none;
        }
        .photo-placeholder-icon {
            font-size: 32px;
            color: #94a3b8;
            margin-bottom: 2px;
        }
        .photo-label-text {
            font-size: 11px;
            font-weight: 700;
            color: #64748b;
        }
        .photo-upload-options {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 14px;
        }
        .photo-opt-btn {
            background: #ffffff;
            border: 1.5px solid #cbd5e1;
            padding: 7px 16px;
            border-radius: 20px;
            font-size: 12.5px;
            font-weight: 700;
            color: #475569;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            transition: all 0.2s ease;
        }
        .photo-opt-btn:hover {
            border-color: var(--brand-primary);
            color: var(--brand-primary);
            background: #fffbeb;
        }
        .photo-opt-btn.active {
            background: #0f172a;
            color: #ffffff;
            border-color: #0f172a;
            box-shadow: 0 4px 10px rgba(15, 23, 42, 0.15);
        }
        .photo-upload-hint {
            font-size: 12px;
            color: #64748b;
            margin-top: 10px;
            text-align: center;
        }

        /* File Manager Modal */
        .fm-modal-overlay {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(15, 23, 42, 0.65);
            backdrop-filter: blur(4px);
            z-index: 99999;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .fm-modal-dialog {
            background: #ffffff;
            width: 100%;
            max-width: 720px;
            max-height: 85vh;
            border-radius: 18px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.15);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            border: 1px solid #e2e8f0;
        }
        .fm-modal-header {
            padding: 16px 22px;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .fm-modal-header h4 {
            font-size: 15.5px;
            font-weight: 800;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 0;
        }
        .fm-modal-body {
            padding: 18px 22px;
            overflow-y: auto;
            flex: 1;
        }
        .fm-modal-footer {
            padding: 12px 22px;
            border-top: 1px solid #f1f5f9;
            background: #f8fafc;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }
        .fm-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
            gap: 14px;
            margin-top: 10px;
        }
        .fm-grid-item {
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 10px;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s ease;
            background: #ffffff;
        }
        .fm-grid-item:hover {
            border-color: #2563eb;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.12);
        }
        .fm-grid-item img {
            width: 100%;
            height: 80px;
            object-fit: contain;
            border-radius: 6px;
            margin-bottom: 8px;
        }
        .fm-item-name {
            font-size: 11px;
            font-weight: 700;
            color: #475569;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .fm-modal-search-box {
            position: relative;
            margin-bottom: 16px;
            width: 100%;
        }
        .fm-modal-search-box i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
        }
        .fm-modal-search-box input {
            width: 100%;
            padding: 10px 14px 10px 38px;
            border: 1.5px solid #cbd5e1;
            border-radius: 10px;
            font-size: 13px;
            outline: none;
            box-sizing: border-box;
        }
    </style>
</head>
<body class="dashboard-body">
    <!-- Institution Sidebar Navigation -->
    <?php $this->load->view('institution/includes/sidebar', array('institution' => $institution)); ?>

    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <!-- Top Header Bar -->
        <?php $this->load->view('institution/includes/header', array('institution' => $institution)); ?>

        <!-- Main Content -->
        <main class="content-container">
            <div class="content-wrapper">

                <!-- Page Header -->
                <div class="page-header-wrap">
                    <div>
                        <h1 class="page-title">
                            <i class="fa-solid fa-user-plus" style="color: #f59e0b;"></i>
                            <span>Register New Employee</span>
                        </h1>
                        <p class="page-subtitle">
                            Enroll teachers, staff, and administrators for <strong><?php echo htmlspecialchars(!empty($institution->school_name) ? $institution->school_name : ($institution->branch_name ?: 'Branch')); ?></strong>
                        </p>
                    </div>
                    <a href="<?php echo site_url('institution/employee_list'); ?>" class="btn-back-link">
                        <i class="fa-solid fa-arrow-left"></i> Back to Employee List
                    </a>
                </div>

                <?php if (!empty($error)): ?>
                    <div class="alert-box alert-error">
                        <i class="fa-solid fa-triangle-exclamation" style="font-size: 16px;"></i>
                        <span><?php echo htmlspecialchars($error); ?></span>
                    </div>
                <?php endif; ?>

                <div class="form-card">
                    <form method="POST" action="<?php echo site_url('institution/employee_add'); ?>" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="add">

                        <!-- Personal & General Information -->
                        <div class="section-box">
                            <div class="section-header">
                                <div class="section-icon" style="background: #eff6ff; color: #2563eb;">
                                    <i class="fa-solid fa-id-card"></i>
                                </div>
                                <span>Personal & General Information</span>
                            </div>
                            <div class="form-grid-2" style="margin-bottom: 16px;">
                                <div class="form-group">
                                    <label class="form-label">First Name <span class="required">*</span></label>
                                    <input type="text" name="first_name" required placeholder="e.g. Mohammad" class="form-control">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Last Name</label>
                                    <input type="text" name="last_name" placeholder="e.g. Rahim" class="form-control">
                                </div>
                            </div>
                            <div class="form-grid-3">
                                <div class="form-group">
                                    <label class="form-label">Gender <span class="required">*</span></label>
                                    <select name="gender" class="form-control" required style="font-weight: 600;">
                                        <option value="male">Male</option>
                                        <option value="female">Female</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Date of Birth</label>
                                    <input type="date" name="dob" class="form-control">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Joining Date <span class="required">*</span></label>
                                    <input type="date" name="joining_date" value="<?php echo date('Y-m-d'); ?>" required class="form-control" style="font-weight: 600;">
                                </div>
                            </div>

                            <!-- Employee Profile Picture with 2 Options -->
                            <div class="photo-upload-container">
                                <div class="photo-upload-options">
                                    <button type="button" class="photo-opt-btn active" id="btn_emp_opt_local" onclick="switchEmpPhotoSource('local')">
                                        <i class="fa-solid fa-cloud-arrow-up"></i> Upload from Computer
                                    </button>
                                    <button type="button" class="photo-opt-btn" id="btn_emp_opt_fm" onclick="switchEmpPhotoSource('fm')">
                                        <i class="fa-solid fa-folder-open"></i> Choose from File Manager
                                    </button>
                                </div>

                                <input type="file" name="photo" id="emp_photo_input" accept="image/*" style="display: none;" onchange="previewEmpPhoto(this)">
                                <input type="hidden" name="photo_file_manager" id="emp_photo_fm_val" value="">

                                <div class="photo-preview-box" id="emp_photo_box" onclick="triggerEmpPhotoUpload()">
                                    <i class="fa-regular fa-user photo-placeholder-icon" id="emp_placeholder"></i>
                                    <span class="photo-label-text" id="emp_photo_action_label">UPLOAD</span>
                                    <img id="emp_photo_preview" alt="Employee Photo">
                                </div>

                                <div class="photo-upload-hint" id="emp_photo_hint">
                                    <strong style="color: #0f172a;" id="emp_photo_title">Employee Profile Picture</strong><br>
                                    <span id="emp_photo_desc">Click circle to browse photograph (JPG, PNG, WebP - Max 3MB)</span>
                                </div>
                            </div>
                        </div>

                        <!-- Job Designation, Department & Payroll -->
                        <div class="section-box">
                            <div class="section-header">
                                <div class="section-icon" style="background: #fffbeb; color: #d97706;">
                                    <i class="fa-solid fa-briefcase"></i>
                                </div>
                                <span>Job Designation & Department</span>
                            </div>
                            <div class="form-grid-2" style="margin-bottom: 16px;">
                                <div class="form-group">
                                    <label class="form-label">Department <span class="required">*</span></label>
                                    <select name="department_id" class="form-control" required style="font-weight: 600;">
                                        <option value="">-- Choose Department --</option>
                                        <?php foreach ($departments as $d): ?>
                                            <option value="<?php echo $d->id; ?>"><?php echo htmlspecialchars((string)($d->name ?? '')); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Designation <span class="required">*</span></label>
                                    <select name="designation_id" class="form-control" required style="font-weight: 600;">
                                        <option value="">-- Choose Designation --</option>
                                        <?php foreach ($designations as $des): ?>
                                            <option value="<?php echo $des->id; ?>" data-department="<?php echo intval($des->department_id ?? 0); ?>"><?php echo htmlspecialchars((string)($des->name ?? '')); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-grid-2">
                                <div class="form-group">
                                    <label class="form-label">Contract Type</label>
                                    <select name="contract_type" class="form-control" style="font-weight: 600;">
                                        <option value="permanent">Permanent</option>
                                        <option value="probation">Probation</option>
                                        <option value="contractual">Contractual</option>
                                        <option value="part_time">Part-time</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Basic Monthly Salary (BDT ৳)</label>
                                    <input type="number" step="0.01" name="basic_salary" placeholder="e.g. 35000" class="form-control" style="font-weight: 600;">
                                </div>
                            </div>
                            <div class="form-grid-2" style="margin-top: 16px;">
                                <div class="form-group">
                                    <label class="form-label">
                                        <i class="fa-solid fa-shield-halved" style="color: #4f46e5; margin-right: 4px;"></i>
                                        System Access Role
                                    </label>
                                    <select name="role_id" class="form-control" style="font-weight: 700; border-color: #c7d2fe; background: #fdfdfd;">
                                        <option value="">-- Auto-detect from Designation --</option>
                                        <?php if (!empty($roles)): foreach ($roles as $r): ?>
                                            <option value="<?php echo $r->id; ?>">
                                                <?php echo htmlspecialchars((string)($r->name ?? '')); ?> (<?php echo htmlspecialchars((string)($r->slug ?? '')); ?>)
                                            </option>
                                        <?php endforeach; endif; ?>
                                    </select>
                                    <small style="color: #64748b; font-size: 11.5px; margin-top: 5px; display: block;">
                                        Controls staff software permissions and sidebar navigation access.
                                    </small>
                                </div>
                            </div>
                        </div>

                        <!-- Contact & Address -->
                        <div class="section-box">
                            <div class="section-header">
                                <div class="section-icon" style="background: #ecfdf5; color: #059669;">
                                    <i class="fa-solid fa-phone"></i>
                                </div>
                                <span>Contact Details & Residential Address</span>
                            </div>
                            <div class="form-grid-3" style="margin-bottom: 16px;">
                                <div class="form-group">
                                    <label class="form-label">Phone Number <span class="required">*</span></label>
                                    <input type="text" name="phone" required placeholder="017XXXXXXXX" class="form-control">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Emergency Phone</label>
                                    <input type="text" name="emergency_phone" placeholder="Contact number" class="form-control">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Email Address</label>
                                    <input type="email" name="email" placeholder="staff@example.com" class="form-control">
                                </div>
                            </div>
                            <div class="form-grid-2">
                                <div class="form-group">
                                    <label class="form-label">Educational Qualification</label>
                                    <input type="text" name="qualification" placeholder="e.g. M.Sc, B.Ed, MBA" class="form-control">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Residential Address</label>
                                    <input type="text" name="address" placeholder="House, Road, Area, City" class="form-control">
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div style="display: flex; align-items: center; justify-content: flex-end; gap: 12px; padding-top: 10px;">
                            <a href="<?php echo site_url('institution/employee_list'); ?>" class="btn-cancel">Cancel</a>
                            <button type="submit" class="btn-submit">
                                <i class="fa-solid fa-check"></i> Register Employee Record
                            </button>
                        </div>

                    </form>
                </div>

            </div>
        </main>
    </div>

    <!-- Campus File Manager Modal for Employee Photo -->
    <div id="fmModal" class="fm-modal-overlay">
        <div class="fm-modal-dialog">
            <div class="fm-modal-header">
                <h4>
                    <i class="fa-solid fa-folder-open" style="color: #2563eb;"></i>
                    Campus File Manager - Select Photo
                </h4>
                <button type="button" onclick="closeFmModal()" style="border: none; background: none; font-size: 20px; color: #94a3b8; cursor: pointer;">&times;</button>
            </div>
            <div class="fm-modal-body">
                <div class="fm-modal-search-box">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" id="fmSearchInput" onkeyup="filterFmImages()" placeholder="Search images by filename...">
                </div>

                <div id="fmGridContainer" class="fm-grid">
                    <?php if (!empty($file_manager_images)): ?>
                        <?php foreach ($file_manager_images as $img): ?>
                            <div class="fm-grid-item" data-name="<?php echo strtolower(htmlspecialchars($img['name'])); ?>" data-rel="<?php echo htmlspecialchars($img['rel_path']); ?>" data-url="<?php echo htmlspecialchars($img['url']); ?>" onclick="selectEmpFmImage(this)">
                                <img src="<?php echo htmlspecialchars($img['url']); ?>" alt="<?php echo htmlspecialchars($img['name']); ?>">
                                <div class="fm-item-name" title="<?php echo htmlspecialchars($img['name']); ?>"><?php echo htmlspecialchars($img['name']); ?></div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div style="grid-column: 1 / -1; text-align: center; padding: 40px 20px; color: #94a3b8;">
                            <i class="fa-regular fa-image" style="font-size: 36px; margin-bottom: 10px; display: block; color: #cbd5e1;"></i>
                            <p style="font-size: 13px; font-weight: 700; color: #475569; margin: 0 0 4px;">No images found in File Manager</p>
                            <span style="font-size: 12px; color: #94a3b8;">Upload photos first in <a href="<?php echo site_url('institution/file_manager'); ?>" target="_blank" style="color: #2563eb; font-weight: 700;">Campus File Manager</a> or use "Upload from Computer".</span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="fm-modal-footer">
                <button type="button" onclick="closeFmModal()" style="padding: 8px 18px; border: 1px solid #cbd5e1; background: #ffffff; border-radius: 8px; font-size: 13px; font-weight: 700; color: #475569; cursor: pointer;">Close</button>
            </div>
        </div>
    </div>

    <script>
        let currentEmpPhotoSource = 'local';

        function switchEmpPhotoSource(mode) {
            currentEmpPhotoSource = mode;
            const btnLocal = document.getElementById('btn_emp_opt_local');
            const btnFm    = document.getElementById('btn_emp_opt_fm');
            const actionLabel = document.getElementById('emp_photo_action_label');
            const title = document.getElementById('emp_photo_title');
            const desc = document.getElementById('emp_photo_desc');

            if (mode === 'local') {
                btnLocal.classList.add('active');
                btnFm.classList.remove('active');
                actionLabel.innerText = 'UPLOAD';
                title.innerText = 'Employee Profile Picture (Computer/Device)';
                desc.innerText = 'Click circle to browse local photograph (JPG, PNG, WebP - Max 3MB)';
                document.getElementById('emp_photo_fm_val').value = '';
            } else {
                btnFm.classList.add('active');
                btnLocal.classList.remove('active');
                actionLabel.innerText = 'SELECT';
                title.innerText = 'Employee Profile Picture (File Manager)';
                desc.innerText = 'Click circle to choose photograph from Campus File Manager';
                openFmModal();
            }
        }

        function triggerEmpPhotoUpload() {
            if (currentEmpPhotoSource === 'local') {
                document.getElementById('emp_photo_input').click();
            } else {
                openFmModal();
            }
        }

        function openFmModal() {
            document.getElementById('fmModal').style.display = 'flex';
        }

        function closeFmModal() {
            document.getElementById('fmModal').style.display = 'none';
        }

        function filterFmImages() {
            const query = document.getElementById('fmSearchInput').value.toLowerCase();
            const items = document.querySelectorAll('#fmGridContainer .fm-grid-item');
            items.forEach(it => {
                const name = it.getAttribute('data-name') || '';
                it.style.display = (!query || name.includes(query)) ? '' : 'none';
            });
        }

        function selectEmpFmImage(element) {
            const relPath = element.getAttribute('data-rel');
            const imgUrl  = element.getAttribute('data-url');
            const imgName = element.getAttribute('data-name');

            document.getElementById('emp_photo_fm_val').value = relPath;
            document.getElementById('emp_photo_input').value = '';

            const previewImg = document.getElementById('emp_photo_preview');
            previewImg.src = imgUrl;
            previewImg.style.display = 'block';
            document.getElementById('emp_placeholder').style.display = 'none';

            document.getElementById('emp_photo_action_label').innerText = 'CHANGE';
            document.getElementById('emp_photo_desc').innerHTML = '<span style="color: #16a34a; font-weight: 700;"><i class="fa-solid fa-circle-check"></i> Selected: ' + imgName + '</span>';

            closeFmModal();
        }

        function previewEmpPhoto(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = document.getElementById('emp_photo_preview');
                    img.src = e.target.result;
                    img.style.display = 'block';
                    document.getElementById('emp_placeholder').style.display = 'none';
                    document.getElementById('emp_photo_fm_val').value = '';
                    document.getElementById('emp_photo_action_label').innerText = 'CHANGE';
                    document.getElementById('emp_photo_desc').innerHTML = '<span style="color: #16a34a; font-weight: 700;"><i class="fa-solid fa-circle-check"></i> Photo ready to upload</span>';
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        window.onclick = function(event) {
            const modal = document.getElementById('fmModal');
            if (event.target === modal) {
                closeFmModal();
            }
        };
    </script>
<script>
(function() {
    var dept = document.querySelector('select[name="department_id"]');
    var desig = document.querySelector('select[name="designation_id"]');
    if (!dept || !desig) return;
    function filterDesigs() {
        var did = String(dept.value || '');
        var curValid = false;
        Array.prototype.slice.call(desig.options).forEach(function(opt) {
            if (!opt.value) { opt.hidden = false; opt.disabled = false; opt.style.display = ''; return; }
            var od = opt.getAttribute('data-department') || '0';
            var show = (!did) ? false : (od === did || od === '0');
            opt.hidden = !show;
            opt.disabled = !show;
            opt.style.display = show ? '' : 'none';
            if (show && opt.selected) curValid = true;
        });
        if (!curValid) desig.value = '';
    }
    dept.addEventListener('change', filterDesigs);
    filterDesigs();
})();
</script>
</body>
</html>
