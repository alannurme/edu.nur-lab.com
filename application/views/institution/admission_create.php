<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Student Admission', 'institution' => $institution)); ?>
    <style>
        :root {
            --brand-primary: #f59e0b;
            --brand-primary-hover: #d97706;
            --brand-primary-light: #fffbeb;
            --brand-primary-soft: #fef3c7;
            --brand-dark: #0f172a;
            --text-heading: #1e293b;
            --text-body: #334155;
            --text-muted: #64748b;
            --border-soft: #e2e8f0;
            --border-focus: #f59e0b;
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
        .admission-page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 24px;
        }

        .admission-page-title {
            font-size: 22px;
            font-weight: 800;
            color: var(--brand-dark);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .admission-page-subtitle {
            font-size: 13.5px;
            color: var(--text-muted);
            margin-top: 3px;
        }

        /* Form Multi-Card Section Container */
        .admission-form-wrapper {
            display: flex;
            flex-direction: column;
            gap: 24px;
            margin-bottom: 90px;
        }

        .form-section-card {
            background: var(--card-bg);
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-soft);
            box-shadow: var(--shadow-card);
            overflow: hidden;
            transition: all 0.2s ease;
        }

        .form-section-card:hover {
            box-shadow: var(--shadow-hover);
            border-color: #cbd5e1;
        }

        .form-section-header {
            padding: 16px 24px;
            background: #ffffff;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: relative;
        }

        .form-section-header::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: linear-gradient(to bottom, #f59e0b, #d97706);
            border-radius: 0 4px 4px 0;
        }

        .form-section-title {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 15px;
            font-weight: 800;
            color: var(--text-heading);
            margin: 0;
        }

        .form-section-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: var(--brand-primary-light);
            color: var(--brand-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
        }

        .form-section-subtitle {
            font-size: 12px;
            font-weight: 600;
            color: var(--text-muted);
        }

        .form-section-body {
            padding: 22px 24px 10px;
        }

        /* Form Grids */
        .form-row {
            display: grid;
            gap: 18px;
            margin-bottom: 16px;
        }

        .grid-col-4 { grid-template-columns: repeat(4, 1fr); }
        .grid-col-3 { grid-template-columns: repeat(3, 1fr); }
        .grid-col-2 { grid-template-columns: repeat(2, 1fr); }
        .grid-col-1 { grid-template-columns: 1fr; }

        .student-bio-grid {
            display: grid;
            grid-template-columns: 1fr 200px;
            gap: 24px;
            align-items: start;
            margin-bottom: 16px;
        }

        .student-bio-fields {
            min-width: 0;
        }

        /* Field Elements */
        .field-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
            min-width: 0;
        }

        .field-label {
            font-size: 12.5px;
            font-weight: 700;
            color: #475569;
            display: flex;
            align-items: center;
            gap: 4px;
            margin-bottom: 0;
        }

        .field-label .req {
            color: #ef4444;
            font-weight: 800;
        }

        .input-group-custom {
            display: flex;
            align-items: stretch;
            width: 100%;
        }

        .input-group-addon {
            background: #f8fafc;
            border: 1.5px solid var(--border-soft);
            border-right: none;
            padding: 0 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #64748b;
            font-size: 13.5px;
            border-radius: var(--radius-md) 0 0 var(--radius-md);
            transition: all 0.2s;
        }

        .input-with-addon {
            border-radius: 0 var(--radius-md) var(--radius-md) 0 !important;
        }

        .input-group-custom:focus-within .input-group-addon {
            border-color: var(--brand-primary);
            color: var(--brand-primary);
            background: #fffbeb;
        }

        .form-control-custom {
            width: 100%;
            padding: 10px 14px;
            border: 1.5px solid var(--border-soft);
            border-radius: var(--radius-md);
            font-size: 13px;
            color: var(--brand-dark);
            background: #ffffff;
            outline: none;
            box-sizing: border-box;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .form-control-custom::placeholder {
            color: #94a3b8;
            font-size: 12.5px;
        }

        .form-control-custom:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3.5px rgba(245, 158, 11, 0.15);
            background: #ffffff;
        }

        select.form-control-custom {
            cursor: pointer;
        }

        textarea.form-control-custom {
            min-height: 72px;
            resize: vertical;
        }

        /* Avatar / Photo Upload Box Redesign */
        .photo-upload-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 16px 20px 24px;
            background: #fbfcfe;
            border: 1.5px dashed #cbd5e1;
            border-radius: var(--radius-lg);
            margin: 10px 0 16px;
            transition: all 0.2s ease;
        }

        .photo-upload-container:hover {
            border-color: var(--brand-primary);
            background: #fffdfa;
        }

        /* Passport Size Photo Box (35mm x 45mm standard / 4:5 ratio) */
        .photo-preview-box {
            width: 140px;
            height: 175px;
            background: #ffffff;
            border: 2px dashed #94a3b8;
            border-radius: 8px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            overflow: hidden;
            position: relative;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transition: all 0.25s ease;
        }

        .photo-preview-box:hover {
            border-color: var(--brand-primary);
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(245, 158, 11, 0.25);
        }

        .photo-preview-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: none;
        }

        /* Passport Widget for Top-Right in Form */
        .passport-photo-top-widget {
            display: flex;
            flex-direction: column;
            align-items: center;
            background: #f8fafc;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            padding: 16px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.03);
            text-align: center;
        }

        .passport-badge {
            font-size: 11px;
            font-weight: 800;
            color: #2563eb;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            padding: 2px 8px;
            border-radius: 12px;
            margin-bottom: 10px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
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

        /* File Manager Modal Styles */
        .fm-modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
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
            padding: 9px 14px 9px 38px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 13px;
            outline: none;
            box-sizing: border-box;
        }

        /* Floating Bottom Action Bar */
        .floating-action-bar {
            position: sticky;
            bottom: 20px;
            z-index: 40;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-lg);
            padding: 14px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 10px 30px -5px rgba(15, 23, 42, 0.12);
        }

        .btn-save {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            border: none;
            color: #ffffff;
            font-size: 14.5px;
            font-weight: 800;
            padding: 11px 40px;
            border-radius: var(--radius-md);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 4px 14px rgba(245, 158, 11, 0.35);
            transition: all 0.2s ease;
        }

        .btn-save:hover {
            box-shadow: 0 6px 20px rgba(245, 158, 11, 0.45);
            transform: translateY(-2px);
        }

        .btn-reset {
            background: #f1f5f9;
            border: 1px solid #cbd5e1;
            color: #475569;
            font-size: 13.5px;
            font-weight: 700;
            padding: 11px 22px;
            border-radius: var(--radius-md);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
        }

        .btn-reset:hover {
            background: #e2e8f0;
            color: #0f172a;
        }

        /* Comprehensive Mobile Responsiveness */
        @media (max-width: 992px) {
            .grid-col-4, .grid-col-3 {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .admission-page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
                margin-bottom: 18px;
            }
            .admission-page-title {
                font-size: 19px;
            }
            .admission-page-subtitle {
                font-size: 12px;
            }
            .admission-header-badges {
                width: 100%;
                display: flex;
                flex-wrap: wrap;
                gap: 6px;
            }
            .form-section-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 4px;
                padding: 13px 16px;
            }
            .form-section-title {
                font-size: 14px;
                gap: 8px;
            }
            .form-section-icon {
                width: 28px;
                height: 28px;
                font-size: 12.5px;
            }
            .form-section-subtitle {
                font-size: 11px;
            }
            .student-bio-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }
            .passport-photo-top-widget {
                order: -1;
                margin: 0 auto 12px;
                width: 100%;
                max-width: 240px;
            }
            .admission-form-wrapper {
                gap: 16px;
                margin-bottom: 36px;
            }
            .floating-action-bar {
                position: sticky;
                bottom: 10px;
                padding: 10px 14px;
                flex-direction: column;
                align-items: stretch;
                gap: 8px;
                border-radius: var(--radius-md);
                box-shadow: 0 -4px 20px rgba(15, 23, 42, 0.12);
            }
            .floating-action-bar .action-bar-info {
                display: none;
            }
            .floating-action-bar .action-bar-actions {
                width: 100%;
                display: flex;
                gap: 8px;
            }
            .floating-action-bar .btn-reset {
                flex: 0 0 auto;
                padding: 10px 14px;
                font-size: 13px;
                justify-content: center;
            }
            .floating-action-bar .btn-save {
                flex: 1 1 auto;
                padding: 10px 16px;
                font-size: 13.5px;
                justify-content: center;
                text-align: center;
                white-space: nowrap;
            }
        }

        @media (max-width: 640px) {
            .grid-col-4, .grid-col-3, .grid-col-2 {
                grid-template-columns: 1fr;
            }
            .form-row {
                gap: 12px;
                margin-bottom: 12px;
            }
            .form-section-body {
                padding: 14px 14px 6px;
            }
            .form-control-custom {
                padding: 9px 12px;
                font-size: 13px;
            }
            .photo-upload-options {
                flex-wrap: wrap;
                gap: 6px;
            }
            .photo-opt-btn {
                padding: 6px 12px;
                font-size: 11.5px;
            }
        }

        @media (max-width: 480px) {
            .form-section-header {
                padding: 11px 12px;
            }
            .form-section-title {
                font-size: 13.5px;
            }
            .form-section-body {
                padding: 12px 10px 4px;
            }
            .photo-preview-box {
                width: 120px;
                height: 150px;
            }
            .fm-modal-overlay {
                padding: 8px;
            }
            .fm-modal-dialog {
                max-height: 94vh;
                border-radius: 12px;
            }
            .fm-modal-header,
            .fm-modal-body,
            .fm-modal-footer {
                padding: 10px 12px;
            }
            .fm-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 8px;
            }
        }
    </style>
</head>
<body class="dashboard-body">

    <!-- Institution Sidebar Navigation -->
    <?php $this->load->view('institution/includes/sidebar'); ?>

    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <!-- Top Header -->
        <?php $this->load->view('institution/includes/header'); ?>

        <!-- Content Body Area -->
        <main class="main-content">
            <div class="content-container">

                <?php if(!empty($success)): ?>
                    <div style="background: #ecfdf5; border: 1px solid #a7f3d0; color: #047857; padding: 14px 18px; border-radius: 10px; font-size: 14px; font-weight: 700; margin-bottom: 24px; display: flex; align-items: center; gap: 10px; box-shadow: 0 2px 4px rgba(4,120,87,0.04);">
                        <i class="fa-solid fa-circle-check" style="font-size: 18px;"></i> <?php echo htmlspecialchars($success); ?>
                    </div>
                <?php endif; ?>

                <?php if(!empty($error)): ?>
                    <div style="background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; padding: 14px 18px; border-radius: 10px; font-size: 14px; font-weight: 700; margin-bottom: 24px; display: flex; align-items: center; gap: 10px; box-shadow: 0 2px 4px rgba(185,28,28,0.04);">
                        <i class="fa-solid fa-circle-exclamation" style="font-size: 18px;"></i> <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <!-- Page Title / Action Header -->
                <div class="admission-page-header">
                    <div>
                        <div class="admission-page-title">
                            <?php if (!empty($edit_student)): ?>
                                <i class="fa-solid fa-user-pen text-amber-500"></i>
                                <span>Edit Student: <?php echo htmlspecialchars(trim(($edit_student->first_name ?? '') . ' ' . ($edit_student->last_name ?? ''))); ?></span>
                            <?php else: ?>
                                <i class="fa-solid fa-user-plus text-amber-500"></i>
                                <span>Student Admission</span>
                            <?php endif; ?>
                        </div>
                        <div class="admission-page-subtitle">
                            <?php if (!empty($edit_student)): ?>
                                Update student information, class placement, guardian and transport details.
                            <?php else: ?>
                                Register a new student, assign class & section, and configure guardian, transport & hostel details.
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="admission-header-badges" style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
                        <?php if (!empty($edit_student)): ?>
                            <a href="<?php echo site_url('institution/student_edit/' . $edit_student->id); ?>" class="btn-reset" style="padding: 7px 14px; font-size: 12.5px; text-decoration: none; background: #eff6ff; color: #1d4ed8; border: 1.5px solid #bfdbfe;">
                                <i class="fa-solid fa-pen-to-square"></i> Open in Student Edit (ID: #<?php echo $edit_student->id; ?>)
                            </a>
                            <a href="<?php echo site_url('institution/admission_create'); ?>" class="btn-reset" style="padding: 7px 14px; font-size: 12.5px; text-decoration: none;">
                                <i class="fa-solid fa-plus"></i> New Student
                            </a>
                        <?php endif; ?>
                        <span style="background: #fffbeb; border: 1px solid #fde68a; color: #b45309; padding: 6px 16px; border-radius: 20px; font-size: 12.5px; font-weight: 800; display: inline-flex; align-items: center; gap: 8px;">
                            <i class="fa-solid fa-school text-amber-500"></i> <?php echo html_escape(!empty($institution->school_name) ? $institution->school_name : $institution->branch_name); ?>
                        </span>
                    </div>
                </div>

                <form action="<?php echo site_url('institution/admission_create'); ?>" method="POST" enctype="multipart/form-data" id="studentAdmissionForm">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="id" id="edit_admission_id" value="">

                    <div class="admission-form-wrapper">

                        <!-- CARD 1: ACADEMIC DETAILS -->
                        <div class="form-section-card">
                            <div class="form-section-header">
                                <h3 class="form-section-title">
                                    <div class="form-section-icon">
                                        <i class="fa-solid fa-landmark"></i>
                                    </div>
                                    <span>Academic Details</span>
                                </h3>
                                <span class="form-section-subtitle">Basic enrollment & class placement</span>
                            </div>

                            <div class="form-section-body">
                                <div class="form-row grid-col-4">
                                    <div class="field-group">
                                        <label class="field-label">Academic Year <span class="req">*</span></label>
                                        <select name="session_id" class="form-control-custom" required>
                                            <?php foreach ($sessions as $sess): ?>
                                                <option value="<?php echo $sess->id; ?>" <?php echo (!empty($sess->is_current) ? 'selected' : ''); ?>>
                                                    <?php echo html_escape((string)($sess->session_name ?? '')); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <div class="field-group">
                                        <div style="display: flex; align-items: center; justify-content: space-between;">
                                            <label class="field-label">Register No <span class="req">*</span></label>
                                            <span style="font-size: 10.5px; font-weight: 800; color: #059669; background: #ecfdf5; border: 1px solid #a7f3d0; padding: 1px 6px; border-radius: 10px;"><?php echo !empty($edit_student) ? 'EXISTING' : 'AUTO'; ?></span>
                                        </div>
                                        <input type="text" name="register_no" id="field_register_no" class="form-control-custom" value="<?php echo html_escape(!empty($edit_student->register_no) ? $edit_student->register_no : $next_reg_no); ?>" placeholder="Enter Register No" required>
                                    </div>

                                    <div class="field-group">
                                        <div style="display: flex; align-items: center; justify-content: space-between;">
                                            <label class="field-label">Roll No <span class="req">*</span></label>
                                            <span style="font-size: 10.5px; font-weight: 800; color: #059669; background: #ecfdf5; border: 1px solid #a7f3d0; padding: 1px 6px; border-radius: 10px;"><?php echo !empty($edit_student) ? 'ROLL' : 'AUTO'; ?></span>
                                        </div>
                                        <input type="text" name="roll_no" id="field_roll_no" class="form-control-custom" value="<?php echo html_escape(!empty($edit_student->roll_no) ? $edit_student->roll_no : $next_roll_no); ?>" placeholder="Roll Number" required>
                <div id="rollDupWarn" style="display:none; margin-top:5px; font-size:11.5px; font-weight:700; color:#dc2626;"><i class="fa-solid fa-triangle-exclamation"></i> এই class ও section-এ এই Roll ইতোমধ্যে ব্যবহার করা হয়েছে!</div>
                                    </div>

                                    <div class="field-group">
                                        <label class="field-label">Admission Date <span class="req">*</span></label>
                                        <div class="input-group-custom">
                                            <span class="input-group-addon"><i class="fa-regular fa-calendar"></i></span>
                                            <input type="date" name="admission_date" id="field_admission_date" class="form-control-custom input-with-addon" value="<?php echo date('Y-m-d'); ?>" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-row grid-col-3">
                                    <div class="field-group">
                                        <label class="field-label">Class <span class="req">*</span></label>
                                        <select name="class_id" id="field_class_id" class="form-control-custom" required onchange="filterSections(this.value)">
                                            <option value="">Select Class</option>
                                            <?php foreach ($classes as $c): ?>
                                                <option value="<?php echo $c->id; ?>"><?php echo html_escape((string)($c->name ?? '')); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <div class="field-group">
                                        <label class="field-label">Section <span class="req">*</span></label>
                                        <select name="section_id" id="field_section_id" class="form-control-custom" required>
                                            <option value="">Select Class First</option>
                                            <?php foreach ($sections as $s): ?>
                                                <option value="<?php echo $s->id; ?>" data-class="<?php echo $s->class_id ?? ''; ?>" style="display: none;">
                                                    <?php echo html_escape((string)($s->name ?? '')); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <div class="field-group">
                                        <label class="field-label">Category <span class="req">*</span></label>
                                        <select name="category_id" id="field_category_id" class="form-control-custom" required>
                                            <option value="">Select Category</option>
                                            <?php foreach ($categories as $cat): ?>
                                                <option value="<?php echo $cat->id; ?>"><?php echo html_escape((string)($cat->name ?? '')); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- CARD 2: STUDENT DETAILS -->
                        <div class="form-section-card">
                            <div class="form-section-header">
                                <h3 class="form-section-title">
                                    <div class="form-section-icon">
                                        <i class="fa-solid fa-user-graduate"></i>
                                    </div>
                                    <span>Student Personal Information</span>
                                </h3>
                                <span class="form-section-subtitle">Bio, demographics & contact info</span>
                            </div>

                            <div class="form-section-body">
                                <!-- Top Row: Left details + Right Top-Right Passport Photo Box -->
                                <div class="student-bio-grid">
                                    <div class="student-bio-fields">
                                        <div class="form-row grid-col-2" style="margin-bottom: 14px;">
                                            <div class="field-group">
                                                <label class="field-label">First Name (English) <span class="req">*</span></label>
                                                <div class="input-group-custom">
                                                    <span class="input-group-addon"><i class="fa-regular fa-user"></i></span>
                                                    <input type="text" name="first_name" id="field_first_name" class="form-control-custom input-with-addon" required placeholder="First Name (e.g. Samiul)">
                                                </div>
                                            </div>

                                            <div class="field-group">
                                                <label class="field-label">Last Name (English) <span style="font-size: 11px; color: #64748b; font-weight: normal;">(Optional)</span></label>
                                                <div class="input-group-custom">
                                                    <span class="input-group-addon"><i class="fa-regular fa-user"></i></span>
                                                    <input type="text" name="last_name" id="field_last_name" class="form-control-custom input-with-addon" placeholder="Last Name / Surname (e.g. Islam)">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-row grid-col-2" style="margin-bottom: 14px;">
                                            <div class="field-group">
                                                <label class="field-label">নাম - প্রথম অংশ (বাংলায়) <span style="font-size: 11px; color: #64748b; font-weight: normal;">(ঐচ্ছিক)</span></label>
                                                <div class="input-group-custom">
                                                    <span class="input-group-addon"><i class="fa-solid fa-language text-amber-500"></i></span>
                                                    <input type="text" name="first_name_bn" id="field_first_name_bn" class="form-control-custom input-with-addon" placeholder="বাংলা নাম (যেমন: সামিউল)">
                                                </div>
                                            </div>

                                            <div class="field-group">
                                                <label class="field-label">নাম - শেষ অংশ / বংশপদবী (বাংলায়) <span style="font-size: 11px; color: #64748b; font-weight: normal;">(ঐচ্ছিক)</span></label>
                                                <div class="input-group-custom">
                                                    <span class="input-group-addon"><i class="fa-solid fa-language text-amber-500"></i></span>
                                                    <input type="text" name="last_name_bn" id="field_last_name_bn" class="form-control-custom input-with-addon" placeholder="বাংলা পদবী (যেমন: ইসলাম)">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-row grid-col-3" style="margin-bottom: 0;">
                                            <div class="field-group">
                                                <label class="field-label">Gender <span class="req">*</span></label>
                                                <select name="gender" id="field_gender" class="form-control-custom" required>
                                                    <option value="Male" selected>Male</option>
                                                    <option value="Female">Female</option>
                                                    <option value="Other">Other</option>
                                                </select>
                                            </div>

                                            <div class="field-group">
                                                <label class="field-label">Blood Group</label>
                                                <select name="blood_group" id="field_blood_group" class="form-control-custom">
                                                    <option value="">Select Blood Group</option>
                                                    <option value="A+">A+</option>
                                                    <option value="A-">A-</option>
                                                    <option value="B+">B+</option>
                                                    <option value="B-">B-</option>
                                                    <option value="O+">O+</option>
                                                    <option value="O-">O-</option>
                                                    <option value="AB+">AB+</option>
                                                    <option value="AB-">AB-</option>
                                                </select>
                                            </div>

                                            <div class="field-group">
                                                <label class="field-label">Date of Birth</label>
                                                <div class="input-group-custom">
                                                    <span class="input-group-addon"><i class="fa-regular fa-calendar-days"></i></span>
                                                    <input type="date" name="dob" id="field_dob" class="form-control-custom input-with-addon">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Top-Right Passport Size Photo Widget -->
                                    <div class="passport-photo-top-widget">
                                        <div class="passport-badge">
                                            <i class="fa-solid fa-id-badge"></i> Passport Photo
                                        </div>

                                        <!-- Hidden Inputs -->
                                        <input type="file" name="photo" id="student_photo_input" accept="image/*" style="display: none;" onchange="previewPhoto(this, 'student_photo_preview', 'student_placeholder')">
                                        <input type="hidden" name="photo_file_manager" id="student_photo_fm_val" value="">

                                        <!-- Passport Size 35mm x 45mm Preview Box -->
                                        <div class="photo-preview-box" id="student_photo_box" onclick="triggerStudentPhotoUpload()" title="Click to upload passport photo">
                                            <?php if (!empty($edit_student->photo) && file_exists(FCPATH . $edit_student->photo)): ?>
                                                <img id="student_photo_preview" src="<?php echo base_url($edit_student->photo); ?>" alt="Student Photo" style="display: block;">
                                                <i class="fa-regular fa-user photo-placeholder-icon" id="student_placeholder" style="display: none;"></i>
                                            <?php else: ?>
                                                <i class="fa-regular fa-user photo-placeholder-icon" id="student_placeholder"></i>
                                                <img id="student_photo_preview" alt="Student Photo" style="display: none;">
                                            <?php endif; ?>
                                            <span class="photo-label-text" id="student_photo_action_label"><?php echo (!empty($edit_student->photo) && file_exists(FCPATH . $edit_student->photo)) ? 'CHANGE' : 'UPLOAD'; ?></span>
                                        </div>

                                        <div class="photo-upload-options" style="margin-top: 10px; margin-bottom: 0; gap: 6px; flex-wrap: wrap;">
                                            <button type="button" class="photo-opt-btn active" id="btn_opt_local" onclick="switchStudentPhotoSource('local')" style="padding: 4px 10px; font-size: 11px;">
                                                <i class="fa-solid fa-upload"></i> Device
                                            </button>
                                            <button type="button" class="photo-opt-btn" id="btn_opt_fm" onclick="switchStudentPhotoSource('fm')" style="padding: 4px 10px; font-size: 11px;">
                                                <i class="fa-solid fa-folder"></i> Gallery
                                            </button>
                                        </div>
                                        <div style="font-size: 11px; color: #94a3b8; margin-top: 6px;">Passport Size (Max 3MB)</div>
                                    </div>
                                </div>

                                <div class="form-row grid-col-2">
                                    <div class="field-group">
                                        <label class="field-label">Birth Registration No (BRN / জন্ম সনদ)</label>
                                        <div class="input-group-custom">
                                            <span class="input-group-addon"><i class="fa-solid fa-id-card"></i></span>
                                            <input type="text" name="birth_certificate_no" id="field_birth_certificate_no" class="form-control-custom input-with-addon" placeholder="17-digit Birth Certificate No">
                                        </div>
                                    </div>

                                    <div class="field-group">
                                        <label class="field-label">Student NID / Smart Card (Optional)</label>
                                        <div class="input-group-custom">
                                            <span class="input-group-addon"><i class="fa-solid fa-address-card"></i></span>
                                            <input type="text" name="national_id_no" id="field_national_id_no" class="form-control-custom input-with-addon" placeholder="Student National ID (if available)">
                                        </div>
                                    </div>
                                </div>

                                <div class="form-row grid-col-3">
                                    <div class="field-group">
                                        <label class="field-label">Mother Tongue</label>
                                        <input type="text" name="mother_tongue" id="field_mother_tongue" class="form-control-custom" placeholder="e.g. Bengali / English">
                                    </div>

                                    <div class="field-group">
                                        <label class="field-label">Religion</label>
                                        <input type="text" name="religion" id="field_religion" class="form-control-custom" placeholder="e.g. Islam / Hinduism / Christianity">
                                    </div>

                                    <div class="field-group">
                                        <label class="field-label">Caste</label>
                                        <input type="text" name="caste" id="field_caste" class="form-control-custom" placeholder="Caste (if applicable)">
                                    </div>
                                </div>

                                <div class="form-row grid-col-2">
                                    <div class="field-group">
                                        <label class="field-label">Student Phone</label>
                                        <div class="input-group-custom">
                                            <span class="input-group-addon"><i class="fa-solid fa-phone"></i></span>
                                            <input type="text" name="phone" id="field_phone" class="form-control-custom input-with-addon" placeholder="Phone Number">
                                        </div>
                                    </div>

                                    <div class="field-group">
                                        <label class="field-label">Student Email</label>
                                        <div class="input-group-custom">
                                            <span class="input-group-addon"><i class="fa-regular fa-envelope"></i></span>
                                            <input type="email" name="email" id="field_email" class="form-control-custom input-with-addon" placeholder="student@example.com">
                                        </div>
                                    </div>
                                </div>

                                <!-- Cascading Location Dropdowns (Defaulted to Institute Location Settings) -->
                                <div class="form-row grid-col-3">
                                    <div class="field-group">
                                        <label class="field-label"><i class="fa-solid fa-earth-americas" style="color: #2563eb; margin-right: 4px;"></i> Country</label>
                                        <select name="country_id" id="field_country_id" class="form-control-custom" onchange="onStudentCountryChange(this.value)">
                                            <option value="">-- Select Country --</option>
                                            <?php foreach ($location_data['countries'] as $c): ?>
                                                <option value="<?php echo $c->id; ?>" <?php echo ($location_data['default_country_id'] == $c->id) ? 'selected' : ''; ?>>
                                                    <?php echo htmlspecialchars((string)($c->name ?? '')); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <input type="hidden" name="country" id="field_country_name" value="<?php echo htmlspecialchars($location_data['default_country_name'] ?? 'Bangladesh'); ?>">
                                    </div>

                                    <div class="field-group">
                                        <label class="field-label"><i class="fa-solid fa-map" style="color: #ea580c; margin-right: 4px;"></i> State / Division</label>
                                        <select name="state_id" id="field_state_id" class="form-control-custom" onchange="onStudentStateChange(this.value)">
                                            <option value="">-- Select State / Division --</option>
                                            <?php foreach ($location_data['default_states'] as $s): ?>
                                                <option value="<?php echo $s->id; ?>" <?php echo ($location_data['default_state_id'] == $s->id) ? 'selected' : ''; ?>>
                                                    <?php echo htmlspecialchars((string)($s->name ?? '')); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <input type="hidden" name="state" id="field_state_name" value="<?php echo htmlspecialchars($location_data['default_state_name'] ?? ''); ?>">
                                    </div>

                                    <div class="field-group">
                                        <label class="field-label"><i class="fa-solid fa-city" style="color: #7c3aed; margin-right: 4px;"></i> City / District</label>
                                        <select name="city_id" id="field_city_id" class="form-control-custom" onchange="onStudentCityChange(this.value)">
                                            <option value="">-- Select City / District --</option>
                                            <?php foreach ($location_data['default_cities'] as $ci): ?>
                                                <option value="<?php echo $ci->id; ?>" <?php echo ($location_data['default_city_id'] == $ci->id) ? 'selected' : ''; ?>>
                                                    <?php echo htmlspecialchars((string)($ci->name ?? '')); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <input type="hidden" name="city" id="field_city_name" value="<?php echo htmlspecialchars($location_data['default_city_name'] ?? ''); ?>">
                                    </div>
                                </div>

                                <div class="form-row grid-col-2">
                                    <div class="field-group">
                                        <label class="field-label">Present Address</label>
                                        <textarea name="current_address" id="field_current_address" class="form-control-custom" placeholder="Present residence address"></textarea>
                                    </div>

                                    <div class="field-group">
                                        <label class="field-label">Permanent Address</label>
                                        <textarea name="permanent_address" id="field_permanent_address" class="form-control-custom" placeholder="Permanent home address"></textarea>
                                    </div>
                                </div>

                                <div class="form-row grid-col-2">
                                    <div class="field-group">
                                        <label class="field-label"><i class="fa-solid fa-heart-pulse text-rose-500 mr-1"></i> Medical History / Conditions (Optional)</label>
                                        <textarea name="medical_conditions" id="field_medical_conditions" class="form-control-custom" placeholder="Any allergies, physical challenges, asthma or health issues..."></textarea>
                                    </div>

                                    <div class="field-group">
                                        <label class="field-label"><i class="fa-solid fa-trophy text-amber-500 mr-1"></i> Extracurricular / Special Talents (Optional)</label>
                                        <textarea name="extracurricular_activities" id="field_extracurricular_activities" class="form-control-custom" placeholder="e.g. Football, Cricket, Debate, Recitation, Scouts, Art..."></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- CARD 3: GUARDIAN DETAILS -->
                        <div class="form-section-card">
                            <div class="form-section-header">
                                <h3 class="form-section-title">
                                    <div class="form-section-icon">
                                        <i class="fa-solid fa-users"></i>
                                    </div>
                                    <span>Guardian & Parents Details</span>
                                </h3>
                                <span class="form-section-subtitle">Parent contact & billing references</span>
                            </div>

                            <div class="form-section-body">
                                <div class="form-row grid-col-1">
                                    <div style="display: flex; align-items: center; gap: 10px; background: #fffdf5; border: 1.5px solid #fde68a; padding: 12px 18px; border-radius: 10px;">
                                        <input type="checkbox" id="guardian_already_exist" name="guardian_exist" style="accent-color: #f59e0b; width: 18px; height: 18px; cursor: pointer;" onchange="toggleExistingGuardian(this.checked)">
                                        <div>
                                            <label for="guardian_already_exist" style="font-size: 13px; font-weight: 800; color: #92400e; cursor: pointer; margin-bottom: 0;">
                                                Guardian Already Exist (Link with existing guardian)
                                            </label>
                                            <div style="font-size: 11.5px; color: #b45309;">Tick this box if sibling or guardian is already registered in this institution</div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Existing Guardian Selector -->
                                <div id="existing_guardian_selector_block" style="display: none; margin-bottom: 20px; background: #f8fafc; border: 1.5px dashed #cbd5e1; border-radius: 12px; padding: 18px;">
                                    <div class="field-group" style="margin-bottom: 12px;">
                                        <label class="field-label" style="color: #0f172a; font-size: 13px;">Select Existing Guardian <span class="req">*</span></label>
                                        <select id="select_existing_guardian" class="form-control-custom" onchange="onSelectExistingGuardian(this.value)">
                                            <option value="">-- Choose Existing Guardian / Search by Name or Phone --</option>
                                            <?php 
                                            $unique_guardians = array();
                                            foreach ($students as $st) {
                                                if (!empty($st->guardian_name) && !isset($unique_guardians[$st->guardian_phone ?: $st->guardian_name])) {
                                                    $unique_guardians[$st->guardian_phone ?: $st->guardian_name] = $st;
                                                }
                                            }
                                            foreach ($unique_guardians as $g_st): 
                                            ?>
                                                <option value="<?php echo $g_st->id; ?>">
                                                    <?php echo html_escape((string)($g_st->guardian_name ?? '')); ?> 
                                                    <?php if (!empty($g_st->guardian_phone)): ?>(📞 <?php echo html_escape((string)($g_st->guardian_phone ?? '')); ?>)<?php endif; ?>
                                                    <?php if (!empty($g_st->guardian_relation)): ?>- [<?php echo html_escape((string)($g_st->guardian_relation ?? '')); ?>]<?php endif; ?>
                                                    (Student: <?php echo html_escape($g_st->first_name . ' ' . $g_st->last_name); ?>)
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div id="linked_guardian_badge" style="display: none; background: #ecfdf5; border: 1px solid #a7f3d0; border-radius: 8px; padding: 10px 14px; font-size: 12.5px; color: #065f46;">
                                        <i class="fa-solid fa-circle-check text-emerald-600 mr-1"></i>
                                        Linked with Guardian: <strong id="linked_guardian_title"></strong>
                                    </div>
                                </div>

                                <!-- New Guardian Fields Container -->
                                <div id="new_guardian_fields_container">
                                    <div class="form-row grid-col-2">
                                        <div class="field-group">
                                            <label class="field-label">Guardian Name <span class="req">*</span></label>
                                            <input type="text" name="guardian_name" id="field_guardian_name" class="form-control-custom" required placeholder="Guardian Name">
                                        </div>

                                        <div class="field-group">
                                            <label class="field-label">Relation <span class="req">*</span></label>
                                            <input type="text" name="guardian_relation" id="field_guardian_relation" class="form-control-custom" required placeholder="e.g. Father / Mother / Uncle / Elder Brother">
                                        </div>
                                    </div>

                                    <div class="form-row grid-col-4">
                                        <div class="field-group">
                                            <label class="field-label">Father Name</label>
                                            <input type="text" name="father_name" id="field_father_name" class="form-control-custom" placeholder="Father Name">
                                        </div>

                                        <div class="field-group">
                                            <label class="field-label">Father Phone No</label>
                                            <div class="input-group-custom">
                                                <span class="input-group-addon"><i class="fa-solid fa-phone"></i></span>
                                                <input type="text" name="father_phone" id="field_father_phone" class="form-control-custom input-with-addon" placeholder="017xxxxxxxx">
                                            </div>
                                        </div>

                                        <div class="field-group">
                                            <label class="field-label">Father Occupation</label>
                                            <input type="text" name="father_occupation" id="field_father_occupation" class="form-control-custom" placeholder="e.g. Businessman, Govt Officer">
                                        </div>

                                        <div class="field-group">
                                            <label class="field-label">Father National ID (NID)</label>
                                            <input type="text" name="father_nid" id="field_father_nid" class="form-control-custom" placeholder="Father NID No">
                                        </div>
                                    </div>

                                    <div class="form-row grid-col-4">
                                        <div class="field-group">
                                            <label class="field-label">Mother Name</label>
                                            <input type="text" name="mother_name" id="field_mother_name" class="form-control-custom" placeholder="Mother Name">
                                        </div>

                                        <div class="field-group">
                                            <label class="field-label">Mother Phone No</label>
                                            <div class="input-group-custom">
                                                <span class="input-group-addon"><i class="fa-solid fa-phone"></i></span>
                                                <input type="text" name="mother_phone" id="field_mother_phone" class="form-control-custom input-with-addon" placeholder="018xxxxxxxx">
                                            </div>
                                        </div>

                                        <div class="field-group">
                                            <label class="field-label">Mother Occupation</label>
                                            <input type="text" name="mother_occupation" id="field_mother_occupation" class="form-control-custom" placeholder="e.g. Homemaker, Teacher">
                                        </div>

                                        <div class="field-group">
                                            <label class="field-label">Mother National ID (NID)</label>
                                            <input type="text" name="mother_nid" id="field_mother_nid" class="form-control-custom" placeholder="Mother NID No">
                                        </div>
                                    </div>

                                    <hr style="border: none; border-top: 1px dashed #e2e8f0; margin: 16px 0 14px;">

                                    <div style="font-size: 13px; font-weight: 800; color: #0f172a; margin-bottom: 12px; display: flex; align-items: center; gap: 6px;">
                                        <i class="fa-solid fa-phone-volume text-rose-500"></i> Emergency Alternative Contact
                                    </div>

                                    <div class="form-row grid-col-3">
                                        <div class="field-group">
                                            <label class="field-label">Emergency Contact Person</label>
                                            <input type="text" name="emergency_contact_name" id="field_emergency_contact_name" class="form-control-custom" placeholder="Contact Person Name">
                                        </div>

                                        <div class="field-group">
                                            <label class="field-label">Emergency Relation</label>
                                            <input type="text" name="emergency_contact_relation" id="field_emergency_contact_relation" class="form-control-custom" placeholder="e.g. Uncle / Aunt / Brother">
                                        </div>

                                        <div class="field-group">
                                            <label class="field-label">Emergency Phone No</label>
                                            <div class="input-group-custom">
                                                <span class="input-group-addon"><i class="fa-solid fa-phone"></i></span>
                                                <input type="text" name="emergency_contact_phone" id="field_emergency_contact_phone" class="form-control-custom input-with-addon" placeholder="01xxxxxxxxx">
                                            </div>
                                        </div>
                                    </div>

                                    <hr style="border: none; border-top: 1px dashed #e2e8f0; margin: 16px 0 14px;">

                                    <div class="form-row grid-col-3">
                                        <div class="field-group">
                                            <label class="field-label">Occupation <span class="req">*</span></label>
                                            <input type="text" name="guardian_occupation" id="field_guardian_occupation" class="form-control-custom" placeholder="Occupation / Business">
                                        </div>

                                        <div class="field-group">
                                            <label class="field-label">Income <span class="req">*</span></label>
                                            <input type="text" name="guardian_income" id="field_guardian_income" class="form-control-custom" placeholder="Monthly / Annual Income">
                                        </div>

                                        <div class="field-group">
                                            <label class="field-label">Education <span class="req">*</span></label>
                                            <input type="text" name="guardian_education" id="field_guardian_education" class="form-control-custom" placeholder="Education Qualification">
                                        </div>
                                    </div>

                                    <div class="form-row grid-col-4">
                                        <div class="field-group">
                                            <label class="field-label">City</label>
                                            <input type="text" name="guardian_city" id="field_guardian_city" class="form-control-custom" placeholder="City">
                                        </div>

                                        <div class="field-group">
                                            <label class="field-label">State / Division</label>
                                            <input type="text" name="guardian_state" id="field_guardian_state" class="form-control-custom" placeholder="State">
                                        </div>

                                        <div class="field-group">
                                            <label class="field-label">Mobile No <span class="req">*</span></label>
                                            <div class="input-group-custom">
                                                <span class="input-group-addon"><i class="fa-solid fa-phone"></i></span>
                                                <input type="text" name="guardian_phone" id="field_guardian_phone" class="form-control-custom input-with-addon" required placeholder="017xxxxxxxx">
                                            </div>
                                            <div id="guardianPhoneWarn" style="display:none; margin-top:8px; padding:10px 12px; background:#fffbeb; border:1px solid #fde68a; border-radius:8px; font-size:12px; color:#92400e;">
                                                <div style="font-weight:700; margin-bottom:4px;"><i class="fa-solid fa-triangle-exclamation"></i> এই phone-এ আগের guardian আছে — একই পরিবার কিনা নিশ্চিত করুন:</div>
                                                <div id="guardianPhoneMatches" style="margin-bottom:6px; color:#78350f;"></div>
                                                <label style="display:inline-flex; align-items:center; gap:6px; font-weight:700; cursor:pointer; color:#0f172a;">
                                                    <input type="checkbox" name="create_new_guardian" value="1" checked style="width:15px; height:15px;">
                                                    নতুন guardian তৈরি করুন (আগেরটির সাথে মিশাবেন না)
                                                </label>
                                            </div>
                                        </div>

                                        <div class="field-group">
                                            <label class="field-label">Email Address</label>
                                            <div class="input-group-custom">
                                                <span class="input-group-addon"><i class="fa-regular fa-envelope"></i></span>
                                                <input type="email" name="guardian_email" id="field_guardian_email" class="form-control-custom input-with-addon" placeholder="guardian@example.com">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-row grid-col-1">
                                        <div class="field-group">
                                            <label class="field-label">Guardian Address <span class="req">*</span></label>
                                            <textarea name="guardian_address" id="field_guardian_address" class="form-control-custom" placeholder="Full residential / office address"></textarea>
                                        </div>
                                    </div>

                                    <!-- Guardian Picture with 2 Options -->
                                    <div class="photo-upload-container">
                                        <div class="photo-upload-options">
                                            <button type="button" class="photo-opt-btn active" id="btn_gopt_local" onclick="switchGuardianPhotoSource('local')">
                                                <i class="fa-solid fa-cloud-arrow-up"></i> Upload from Computer
                                            </button>
                                            <button type="button" class="photo-opt-btn" id="btn_gopt_fm" onclick="switchGuardianPhotoSource('fm')">
                                                <i class="fa-solid fa-folder-open"></i> Choose from File Manager
                                            </button>
                                        </div>

                                        <!-- Hidden Inputs -->
                                        <input type="file" name="guardian_photo" id="guardian_photo_input" accept="image/*" style="display: none;" onchange="previewPhoto(this, 'guardian_photo_preview', 'guardian_placeholder')">
                                        <input type="hidden" name="guardian_photo_file_manager" id="guardian_photo_fm_val" value="">

                                        <div class="photo-preview-box" id="guardian_photo_box" onclick="triggerGuardianPhotoUpload()">
                                            <i class="fa-regular fa-user photo-placeholder-icon" id="guardian_placeholder"></i>
                                            <span class="photo-label-text" id="guardian_photo_action_label">UPLOAD</span>
                                            <img id="guardian_photo_preview" alt="Guardian Photo">
                                        </div>

                                        <div class="photo-upload-hint" id="guardian_photo_hint">
                                            <strong style="color: #0f172a;" id="guardian_photo_title">Guardian Picture</strong><br>
                                            <span id="guardian_photo_desc">Click circle to upload guardian photograph</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- CARD 4: TRANSPORT & HOSTEL DETAILS -->
                        <div class="form-section-card">
                            <div class="form-section-header">
                                <h3 class="form-section-title">
                                    <div class="form-section-icon">
                                        <i class="fa-solid fa-bus"></i>
                                    </div>
                                    <span>Transport & Hostel Facilities</span>
                                </h3>
                                <span class="form-section-subtitle">Optional school logistics & accommodation</span>
                            </div>

                            <div class="form-section-body">
                                <div style="font-size: 13px; font-weight: 800; color: #0f172a; margin-bottom: 12px; display: flex; align-items: center; gap: 6px;">
                                    <i class="fa-solid fa-route text-amber-500"></i> Transport Route & Vehicle
                                </div>

                                <div class="form-row grid-col-4">
                                    <div class="field-group">
                                        <label class="field-label">Transport Route</label>
                                        <select name="transport_route_id" id="field_transport_route" class="form-control-custom" onchange="filterTransport(this.value)">
                                            <option value="">Select Route</option>
                                            <?php foreach ($routes as $rt): ?>
                                                <option value="<?php echo $rt->id; ?>"><?php echo html_escape($rt->route_title ?? $rt->name ?? 'Route #' . $rt->id); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <div class="field-group">
                                        <label class="field-label">Vehicle No</label>
                                        <select name="transport_vehicle_id" id="field_transport_vehicle" class="form-control-custom">
                                            <option value="">First Select The Route</option>
                                        </select>
                                    </div>

                                    <div class="field-group">
                                        <label class="field-label">Pickup Point</label>
                                        <select name="pickup_point" id="field_transport_stoppage" class="form-control-custom">
                                            <option value="">First Select The Route</option>
                                        </select>
                                    </div>

                                    <div class="field-group">
                                        <label class="field-label">Fees Allocation Month</label>
                                        <select name="transport_fees_month" id="field_transport_fees_month" class="form-control-custom">
                                            <option value="">Select Month</option>
                                            <?php 
                                            $months = array('January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December');
                                            foreach ($months as $m): ?>
                                                <option value="<?php echo $m; ?>"><?php echo $m; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                <hr style="border: none; border-top: 1px dashed #e2e8f0; margin: 18px 0 16px;">

                                <div style="font-size: 13px; font-weight: 800; color: #0f172a; margin-bottom: 12px; display: flex; align-items: center; gap: 6px;">
                                    <i class="fa-solid fa-hotel text-amber-500"></i> Hostel Accommodation
                                </div>

                                <div class="form-row grid-col-2">
                                    <div class="field-group">
                                        <label class="field-label">Hostel Name</label>
                                        <select name="hostel_id" id="field_hostel_id" class="form-control-custom" onchange="filterHostelRooms(this.value)">
                                            <option value="">Select Hostel</option>
                                            <?php foreach ($hostels as $h): ?>
                                                <option value="<?php echo $h->id; ?>"><?php echo html_escape($h->hostel_name ?? $h->name ?? 'Hostel #' . $h->id); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <div class="field-group">
                                        <label class="field-label">Room Number</label>
                                        <select name="hostel_room_id" id="field_hostel_room_id" class="form-control-custom">
                                            <option value="">First Select The Hostel</option>
                                            <?php foreach ($hostel_rooms as $hr): ?>
                                                <option value="<?php echo $hr->id; ?>" data-hostel="<?php echo $hr->hostel_id ?? ''; ?>">
                                                    <?php echo html_escape($hr->room_no ?? $hr->name ?? 'Room #' . $hr->id); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- CARD 5: PREVIOUS SCHOOL DETAILS -->
                        <div class="form-section-card">
                            <div class="form-section-header">
                                <h3 class="form-section-title">
                                    <div class="form-section-icon">
                                        <i class="fa-solid fa-school"></i>
                                    </div>
                                    <span>Previous School Information</span>
                                </h3>
                                <span class="form-section-subtitle">Previous academic history & transfer notes</span>
                            </div>

                            <div class="form-section-body">
                                <div class="form-row grid-col-2">
                                    <div class="field-group">
                                        <label class="field-label">Previous School Name</label>
                                        <input type="text" name="prev_school_name" id="field_prev_school_name" class="form-control-custom" placeholder="Name of previously attended school">
                                    </div>

                                    <div class="field-group">
                                        <label class="field-label">Qualification / Last Passed Class</label>
                                        <input type="text" name="prev_qualification" id="field_prev_qualification" class="form-control-custom" placeholder="e.g. Class 5 Passed (GPA 5.00)">
                                    </div>
                                </div>

                                <div class="form-row grid-col-1">
                                    <div class="field-group">
                                        <label class="field-label">Remarks / Special Notes</label>
                                        <textarea name="prev_remarks" id="field_prev_remarks" class="form-control-custom" placeholder="Any behavioral notes, medical conditions, or transfer certificates..."></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- CARD 6: STUDENT DOCUMENT ATTACHMENTS -->
                        <div class="form-section-card">
                            <div class="form-section-header">
                                <h3 class="form-section-title">
                                    <div class="form-section-icon">
                                        <i class="fa-solid fa-file-arrow-up"></i>
                                    </div>
                                    <span>Student Document Attachments</span>
                                </h3>
                                <span class="form-section-subtitle">Digital certificates & previous transcripts (PDF, JPG, PNG - Max 5MB)</span>
                            </div>

                            <div class="form-section-body">
                                <div class="form-row grid-col-3">
                                    <div class="field-group">
                                        <label class="field-label"><i class="fa-solid fa-file-lines text-amber-500 mr-1"></i> Birth Certificate Copy (জন্ম সনদ)</label>
                                        <input type="file" name="birth_cert_doc" id="field_birth_cert_doc" class="form-control-custom" accept=".pdf,image/*">
                                        <?php if (!empty($edit_student->birth_cert_doc)): ?>
                                            <div style="font-size: 11.5px; margin-top: 4px;">
                                                <a href="<?php echo base_url('uploads/admission_docs/' . $edit_student->birth_cert_doc); ?>" target="_blank" style="color: #2563eb; font-weight: 700;">
                                                    <i class="fa-solid fa-eye"></i> View Current File
                                                </a>
                                            </div>
                                        <?php endif; ?>
                                    </div>

                                    <div class="field-group">
                                        <label class="field-label"><i class="fa-solid fa-stamp text-blue-500 mr-1"></i> Transfer Certificate (TC / ছাড়পত্র)</label>
                                        <input type="file" name="transfer_cert_doc" id="field_transfer_cert_doc" class="form-control-custom" accept=".pdf,image/*">
                                        <?php if (!empty($edit_student->transfer_cert_doc)): ?>
                                            <div style="font-size: 11.5px; margin-top: 4px;">
                                                <a href="<?php echo base_url('uploads/admission_docs/' . $edit_student->transfer_cert_doc); ?>" target="_blank" style="color: #2563eb; font-weight: 700;">
                                                    <i class="fa-solid fa-eye"></i> View Current File
                                                </a>
                                            </div>
                                        <?php endif; ?>
                                    </div>

                                    <div class="field-group">
                                        <label class="field-label"><i class="fa-solid fa-award text-emerald-500 mr-1"></i> Previous Marksheet / Transcript</label>
                                        <input type="file" name="prev_marksheet_doc" id="field_prev_marksheet_doc" class="form-control-custom" accept=".pdf,image/*">
                                        <?php if (!empty($edit_student->prev_marksheet_doc)): ?>
                                            <div style="font-size: 11.5px; margin-top: 4px;">
                                                <a href="<?php echo base_url('uploads/admission_docs/' . $edit_student->prev_marksheet_doc); ?>" target="_blank" style="color: #2563eb; font-weight: 700;">
                                                    <i class="fa-solid fa-eye"></i> View Current File
                                                </a>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        </div>

                    <!-- Sticky Floating Save Bar -->
                    <div class="floating-action-bar">
                        <div class="action-bar-info" style="display: flex; align-items: center; gap: 10px;">
                            <span style="font-size: 13px; font-weight: 700; color: #475569;">
                                <i class="fa-solid fa-circle-info text-amber-500 mr-1"></i> Ensure all mandatory (<span style="color:#ef4444;">*</span>) fields are filled
                            </span>
                        </div>
                        <div class="action-bar-actions" style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                            <button type="button" class="btn-reset" onclick="window.print()" title="Print Admission Form">
                                <i class="fa-solid fa-print"></i> Print Form
                            </button>
                            <button type="reset" class="btn-reset">
                                <i class="fa-solid fa-rotate-left"></i> Reset
                            </button>
                            <?php if (empty($edit_student)): ?>
                                <button type="submit" name="save_mode" value="add_another" class="btn-save" style="background:linear-gradient(135deg,#059669,#047857);">
                                    <i class="fa-solid fa-user-plus"></i> Save &amp; Add Another
                                </button>
                            <?php endif; ?>
                            <button type="submit" class="btn-save">
                                <i class="fa-solid fa-cloud-arrow-up"></i> <?php echo !empty($edit_student) ? 'Update Student Details' : 'Save Student Admission'; ?>
                            </button>
                        </div>
                    </div>

                </form>

            </div>
        </main>
        <?php $this->load->view('institution/includes/footer'); ?>
    </div>

    <!-- Campus File Manager Modal for Student Profile Picture -->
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
                            <div class="fm-grid-item" data-name="<?php echo strtolower(htmlspecialchars($img['name'])); ?>" data-rel="<?php echo htmlspecialchars($img['rel_path']); ?>" data-url="<?php echo htmlspecialchars($img['url']); ?>" onclick="selectFmImageToTarget(this)">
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
        // Store all sections in JavaScript memory
        const allSections = <?php echo json_encode(array_map(function($s) {
            return array('id' => $s->id, 'name' => $s->name, 'class_id' => $s->class_id ?? 0);
        }, $sections), JSON_HEX_TAG | JSON_HEX_AMP); ?>;

        function updateAutoRollForSection() {
            const isEditMode = (document.getElementById('edit_admission_id') && document.getElementById('edit_admission_id').value !== '');
            const rollInput = document.getElementById('field_roll_no');
            const clsEl = document.getElementById('field_class_id');
            const secEl = document.getElementById('field_section_id');
            if (!rollInput || isEditMode || !clsEl || typeof allStudentGuardians === 'undefined') return;
            const classId = clsEl.value;
            const sectionId = secEl ? secEl.value : '';
            if (!classId) {
                rollInput.value = '';
                checkDuplicateRoll();
                return;
            }
            const matching = allStudentGuardians.filter(s =>
                String(s.class_id) === String(classId) &&
                String(s.section_id || '') === String(sectionId || '') &&
                /^\d+$/.test(String(s.roll_no || '').trim()) &&
                parseInt(s.roll_no, 10) > 0
            );
            if (matching.length > 0) {
                const maxRoll = Math.max(...matching.map(s => parseInt(s.roll_no, 10)));
                rollInput.value = maxRoll + 1;
            } else {
                rollInput.value = 1;
            }
            checkDuplicateRoll();
        }

        function checkDuplicateRoll() {
            const warn = document.getElementById('rollDupWarn');
            const rollInput = document.getElementById('field_roll_no');
            const clsEl = document.getElementById('field_class_id');
            const secEl = document.getElementById('field_section_id');
            const editEl = document.getElementById('edit_admission_id');
            if (!warn || !rollInput || !clsEl || typeof allStudentGuardians === 'undefined') return false;
            const roll = String(rollInput.value || '').trim();
            const classId = clsEl.value;
            const sectionId = secEl ? secEl.value : '';
            const editId = editEl ? editEl.value : '';
            if (!roll || !classId) {
                warn.style.display = 'none';
                rollInput.style.borderColor = '';
                return false;
            }
            const dup = allStudentGuardians.some(s =>
                String(s.id) !== String(editId) &&
                String(s.class_id) === String(classId) &&
                String(s.section_id || '') === String(sectionId || '') &&
                String(s.roll_no || '').trim() === roll
            );
            warn.style.display = dup ? 'block' : 'none';
            rollInput.style.borderColor = dup ? '#dc2626' : '';
            return dup;
        }

        function filterSections(classId, isInitialEdit = false) {
            const sectionSelect = document.getElementById('field_section_id');
            sectionSelect.innerHTML = '';

            if (!classId) {
                const defaultOpt = document.createElement('option');
                defaultOpt.value = '';
                defaultOpt.text = 'Select Class First';
                sectionSelect.appendChild(defaultOpt);
                if (!isInitialEdit) updateAutoRollForSection();
                return;
            }

            const matching = allSections.filter(s => s.class_id == classId);

            if (matching.length === 0) {
                const noOpt = document.createElement('option');
                noOpt.value = '';
                noOpt.text = '-- No sections found for this class --';
                sectionSelect.appendChild(noOpt);
            } else {
                const chooseOpt = document.createElement('option');
                chooseOpt.value = '';
                chooseOpt.text = 'Select Section';
                sectionSelect.appendChild(chooseOpt);

                matching.forEach(s => {
                    const opt = document.createElement('option');
                    opt.value = s.id;
                    opt.text = s.name;
                    sectionSelect.appendChild(opt);
                });
            }
            if (!isInitialEdit) {
                updateAutoRollForSection();
            }
        }

        // Store all transport vehicles & routes in JavaScript memory
        const allVehicles = <?php echo json_encode(array_map(function($v) {
            return array('id' => $v->id, 'vehicle_no' => $v->vehicle_no, 'model' => $v->vehicle_model, 'route_id' => $v->route_id ?? 0);
        }, $vehicles), JSON_HEX_TAG | JSON_HEX_AMP); ?>;

        const allRoutes = <?php echo json_encode(array_map(function($r) {
            return array(
                'id' => $r->id,
                'title' => $r->route_title,
                'start_point' => $r->start_point ?? '',
                'end_point' => $r->end_point ?? ''
            );
        }, $routes), JSON_HEX_TAG | JSON_HEX_AMP); ?>;

        // Store hostel rooms in JavaScript memory
        const allHostelRooms = <?php echo json_encode(array_map(function($hr) {
            return array('id' => $hr->id, 'room_no' => $hr->room_no ?? ('Room #' . $hr->id), 'hostel_id' => $hr->hostel_id ?? 0);
        }, $hostel_rooms), JSON_HEX_TAG | JSON_HEX_AMP); ?>;

        function filterTransport(routeId) {
            const vSelect = document.getElementById('field_transport_vehicle');
            const sSelect = document.getElementById('field_transport_stoppage');

            vSelect.innerHTML = '';
            sSelect.innerHTML = '';

            if (!routeId) {
                const optV = document.createElement('option');
                optV.value = '';
                optV.text = 'First Select The Route';
                vSelect.appendChild(optV);

                const optS = document.createElement('option');
                optS.value = '';
                optS.text = 'First Select The Route';
                sSelect.appendChild(optS);
                return;
            }

            // Populate Vehicles for this route
            const matchVehicles = allVehicles.filter(v => v.route_id == routeId);
            const defV = document.createElement('option');
            defV.value = '';
            defV.text = 'Select Vehicle';
            vSelect.appendChild(defV);

            const vList = (matchVehicles.length > 0) ? matchVehicles : allVehicles;
            vList.forEach(v => {
                const opt = document.createElement('option');
                opt.value = v.id;
                opt.text = v.vehicle_no + (v.model ? ' (' + v.model + ')' : '');
                vSelect.appendChild(opt);
            });

            // Populate Pickup Points (Stoppages) for this route
            const rInfo = allRoutes.find(r => r.id == routeId);
            const defS = document.createElement('option');
            defS.value = '';
            defS.text = 'Select Pickup Point';
            sSelect.appendChild(defS);

            if (rInfo) {
                if (rInfo.start_point) {
                    const optStart = document.createElement('option');
                    optStart.value = rInfo.start_point;
                    optStart.text = rInfo.start_point + ' (Start Point)';
                    sSelect.appendChild(optStart);
                }
                if (rInfo.end_point && rInfo.end_point !== rInfo.start_point) {
                    const optEnd = document.createElement('option');
                    optEnd.value = rInfo.end_point;
                    optEnd.text = rInfo.end_point + ' (Campus Stop)';
                    sSelect.appendChild(optEnd);
                }
            }
        }

        function filterHostelRooms(hostelId) {
            const hrSelect = document.getElementById('field_hostel_room_id');
            hrSelect.innerHTML = '';

            if (!hostelId) {
                const opt = document.createElement('option');
                opt.value = '';
                opt.text = 'First Select The Hostel';
                hrSelect.appendChild(opt);
                return;
            }

            const matchRooms = allHostelRooms.filter(r => r.hostel_id == hostelId);
            if (matchRooms.length === 0) {
                const opt = document.createElement('option');
                opt.value = '';
                opt.text = '-- No rooms in this hostel --';
                hrSelect.appendChild(opt);
            } else {
                const optDef = document.createElement('option');
                optDef.value = '';
                optDef.text = 'Select Room';
                hrSelect.appendChild(optDef);

                matchRooms.forEach(r => {
                    const opt = document.createElement('option');
                    opt.value = r.id;
                    opt.text = r.room_no;
                    hrSelect.appendChild(opt);
                });
            }
        }

        // Store student/guardian records in JavaScript memory
        const allStudentGuardians = <?php echo json_encode(array_map(function($st) {
            return array(
                'id' => $st->id,
                'class_id' => $st->class_id ?? 0,
                'section_id' => $st->section_id ?? 0,
                'roll_no' => $st->roll_no ?? 0,
                'guardian_name' => $st->guardian_name ?? '',
                'guardian_relation' => $st->guardian_relation ?? '',
                'father_name' => $st->father_name ?? '',
                'father_phone' => $st->father_phone ?? '',
                'father_occupation' => $st->father_occupation ?? '',
                'father_nid' => $st->father_nid ?? '',
                'mother_name' => $st->mother_name ?? '',
                'mother_phone' => $st->mother_phone ?? '',
                'mother_occupation' => $st->mother_occupation ?? '',
                'mother_nid' => $st->mother_nid ?? '',
                'guardian_occupation' => $st->guardian_occupation ?? '',
                'guardian_income' => $st->guardian_income ?? '',
                'guardian_education' => $st->guardian_education ?? '',
                'guardian_city' => $st->guardian_city ?? '',
                'guardian_state' => $st->guardian_state ?? '',
                'guardian_phone' => $st->guardian_phone ?? '',
                'guardian_email' => $st->guardian_email ?? '',
                'guardian_address' => $st->guardian_address ?? '',
                'guardian_photo' => $st->guardian_photo ?? ''
            );
        }, $students), JSON_HEX_TAG | JSON_HEX_AMP); ?>;

        const defaultNextRoll = <?php echo json_encode($next_roll_no, JSON_HEX_TAG | JSON_HEX_AMP); ?>;

        function toggleExistingGuardian(isExist) {
            const selectorBlock = document.getElementById('existing_guardian_selector_block');
            const fieldsContainer = document.getElementById('new_guardian_fields_container');
            const guardianName = document.getElementById('field_guardian_name');
            const guardianRelation = document.getElementById('field_guardian_relation');
            const guardianPhone = document.getElementById('field_guardian_phone');

            if (isExist) {
                // Show dropdown, hide manual input fields
                selectorBlock.style.display = 'block';
                fieldsContainer.style.display = 'none';

                // Remove required attribute from hidden inputs so form can submit
                guardianName.removeAttribute('required');
                guardianRelation.removeAttribute('required');
                guardianPhone.removeAttribute('required');
            } else {
                // Hide dropdown, show manual input fields
                selectorBlock.style.display = 'none';
                fieldsContainer.style.display = 'block';

                // Re-enable required attributes
                guardianName.setAttribute('required', 'required');
                guardianRelation.setAttribute('required', 'required');
                guardianPhone.setAttribute('required', 'required');

                // Clear badge
                document.getElementById('linked_guardian_badge').style.display = 'none';
                document.getElementById('select_existing_guardian').value = '';
            }
        }

        function onSelectExistingGuardian(studentId) {
            const badge = document.getElementById('linked_guardian_badge');
            const badgeTitle = document.getElementById('linked_guardian_title');
            if (!studentId) {
                badge.style.display = 'none';
                return;
            }

            const found = allStudentGuardians.find(s => s.id == studentId);
            if (found) {
                // Populate into hidden form inputs so they submit with the new admission
                document.getElementById('field_guardian_name').value = found.guardian_name || '';
                document.getElementById('field_guardian_relation').value = found.guardian_relation || '';
                document.getElementById('field_father_name').value = found.father_name || '';
                document.getElementById('field_father_phone').value = found.father_phone || '';
                document.getElementById('field_father_occupation').value = found.father_occupation || '';
                document.getElementById('field_father_nid').value = found.father_nid || '';
                document.getElementById('field_mother_name').value = found.mother_name || '';
                document.getElementById('field_mother_phone').value = found.mother_phone || '';
                document.getElementById('field_mother_occupation').value = found.mother_occupation || '';
                document.getElementById('field_mother_nid').value = found.mother_nid || '';
                document.getElementById('field_guardian_occupation').value = found.guardian_occupation || '';
                document.getElementById('field_guardian_income').value = found.guardian_income || '';
                document.getElementById('field_guardian_education').value = found.guardian_education || '';
                document.getElementById('field_guardian_city').value = found.guardian_city || '';
                document.getElementById('field_guardian_state').value = found.guardian_state || '';
                document.getElementById('field_guardian_phone').value = found.guardian_phone || '';
                document.getElementById('field_guardian_email').value = found.guardian_email || '';
                document.getElementById('field_guardian_address').value = found.guardian_address || '';

                badgeTitle.innerText = (found.guardian_name || 'Guardian') + (found.guardian_phone ? ' (📞 ' + found.guardian_phone + ')' : '');
                badge.style.display = 'block';
            }
        }

        // --- Student & Guardian Profile Photo: 2 Options Handler (Local Upload vs Campus File Manager) ---
        let currentStudentPhotoSource = 'local';
        let currentGuardianPhotoSource = 'local';
        let activeFmTarget = 'student'; // 'student' or 'guardian'

        function switchStudentPhotoSource(mode) {
            currentStudentPhotoSource = mode;
            const btnLocal = document.getElementById('btn_opt_local');
            const btnFm    = document.getElementById('btn_opt_fm');
            const actionLabel = document.getElementById('student_photo_action_label');
            const title = document.getElementById('student_photo_title');
            const desc = document.getElementById('student_photo_desc');

            if (mode === 'local') {
                if (btnLocal) btnLocal.classList.add('active');
                if (btnFm) btnFm.classList.remove('active');
                if (actionLabel) actionLabel.innerText = 'UPLOAD';
                if (title) title.innerText = 'Student Profile Picture (Computer/Device)';
                if (desc) desc.innerText = 'Click avatar circle to browse local image file (JPG, PNG - Max 3MB)';
                const fmVal = document.getElementById('student_photo_fm_val');
                if (fmVal) fmVal.value = '';
            } else {
                if (btnFm) btnFm.classList.add('active');
                if (btnLocal) btnLocal.classList.remove('active');
                if (actionLabel) actionLabel.innerText = 'SELECT';
                if (title) title.innerText = 'Student Profile Picture (File Manager)';
                if (desc) desc.innerText = 'Click avatar circle to choose existing photo from Campus File Manager';
                openFmModal('student');
            }
        }

        function triggerStudentPhotoUpload() {
            if (currentStudentPhotoSource === 'local') {
                document.getElementById('student_photo_input').click();
            } else {
                openFmModal('student');
            }
        }

        function switchGuardianPhotoSource(mode) {
            currentGuardianPhotoSource = mode;
            const btnLocal = document.getElementById('btn_gopt_local');
            const btnFm    = document.getElementById('btn_gopt_fm');
            const actionLabel = document.getElementById('guardian_photo_action_label');
            const title = document.getElementById('guardian_photo_title');
            const desc = document.getElementById('guardian_photo_desc');

            if (mode === 'local') {
                btnLocal.classList.add('active');
                btnFm.classList.remove('active');
                actionLabel.innerText = 'UPLOAD';
                title.innerText = 'Guardian Picture (Computer/Device)';
                desc.innerText = 'Click circle to browse local photograph (JPG, PNG - Max 3MB)';
                document.getElementById('guardian_photo_fm_val').value = '';
            } else {
                btnFm.classList.add('active');
                btnLocal.classList.remove('active');
                actionLabel.innerText = 'SELECT';
                title.innerText = 'Guardian Picture (File Manager)';
                desc.innerText = 'Click circle to choose photograph from Campus File Manager';
                openFmModal('guardian');
            }
        }

        function triggerGuardianPhotoUpload() {
            if (currentGuardianPhotoSource === 'local') {
                document.getElementById('guardian_photo_input').click();
            } else {
                openFmModal('guardian');
            }
        }

        function openFmModal(target) {
            activeFmTarget = target || 'student';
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

        function selectFmImageToTarget(element) {
            const relPath = element.getAttribute('data-rel');
            const imgUrl  = element.getAttribute('data-url');
            const imgName = element.getAttribute('data-name');

            if (activeFmTarget === 'guardian') {
                document.getElementById('guardian_photo_fm_val').value = relPath;
                document.getElementById('guardian_photo_input').value = '';

                const previewImg = document.getElementById('guardian_photo_preview');
                previewImg.src = imgUrl;
                previewImg.style.display = 'block';
                const gPlaceholder = document.getElementById('guardian_placeholder');
                if (gPlaceholder) gPlaceholder.style.display = 'none';

                const gLabel = document.getElementById('guardian_photo_action_label');
                if (gLabel) gLabel.innerText = 'CHANGE';
                const gDesc = document.getElementById('guardian_photo_desc');
                if (gDesc) {
                    gDesc.innerHTML = '<span style="color: #16a34a; font-weight: 700;"><i class="fa-solid fa-circle-check"></i> Selected: </span>';
                    gDesc.querySelector('span').appendChild(document.createTextNode(imgName || ''));
                }
            } else {
                document.getElementById('student_photo_fm_val').value = relPath;
                document.getElementById('student_photo_input').value = '';

                const previewImg = document.getElementById('student_photo_preview');
                previewImg.src = imgUrl;
                previewImg.style.display = 'block';
                const sPlaceholder = document.getElementById('student_placeholder');
                if (sPlaceholder) sPlaceholder.style.display = 'none';

                const sLabel = document.getElementById('student_photo_action_label');
                if (sLabel) sLabel.innerText = 'CHANGE';
                const sDesc = document.getElementById('student_photo_desc');
                if (sDesc) {
                    sDesc.innerHTML = '<span style="color: #16a34a; font-weight: 700;"><i class="fa-solid fa-circle-check"></i> Selected: </span>';
                    sDesc.querySelector('span').appendChild(document.createTextNode(imgName || ''));
                }
            }

            closeFmModal();
        }

        function selectStudentFmImage(element) {
            selectFmImageToTarget(element);
        }

        function previewPhoto(input, previewId, placeholderId) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = document.getElementById(previewId);
                    img.src = e.target.result;
                    img.style.display = 'block';
                    document.getElementById(placeholderId).style.display = 'none';

                    if (previewId === 'guardian_photo_preview') {
                        if (document.getElementById('guardian_photo_fm_val')) {
                            document.getElementById('guardian_photo_fm_val').value = '';
                        }
                        if (document.getElementById('guardian_photo_action_label')) {
                            document.getElementById('guardian_photo_action_label').innerText = 'CHANGE';
                        }
                    } else {
                        if (document.getElementById('student_photo_fm_val')) {
                            document.getElementById('student_photo_fm_val').value = '';
                        }
                        if (document.getElementById('student_photo_action_label')) {
                            document.getElementById('student_photo_action_label').innerText = 'CHANGE';
                        }
                    }
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        // --- Cascading Location Dropdowns (Student Admission) ---
        function onStudentCountryChange(countryId) {
            const countrySelect = document.getElementById('field_country_id');
            const stateSelect   = document.getElementById('field_state_id');
            const citySelect    = document.getElementById('field_city_id');
            const countryNameInput = document.getElementById('field_country_name');
            const stateNameInput   = document.getElementById('field_state_name');
            const cityNameInput    = document.getElementById('field_city_name');

            if (countrySelect.selectedIndex > 0) {
                countryNameInput.value = countrySelect.options[countrySelect.selectedIndex].text.trim();
            } else {
                countryNameInput.value = '';
            }

            stateSelect.innerHTML = '<option value="">Loading states...</option>';
            citySelect.innerHTML  = '<option value="">-- First Select State / Division --</option>';
            stateNameInput.value  = '';
            cityNameInput.value   = '';

            if (!countryId) {
                stateSelect.innerHTML = '<option value="">-- Select State / Division --</option>';
                return;
            }

            fetch('<?php echo site_url("institution/get_states_by_country/"); ?>' + countryId)
                .then(res => res.json())
                .then(data => {
                    stateSelect.innerHTML = '<option value="">-- Select State / Division --</option>';
                    if (data && data.length > 0) {
                        data.forEach(s => {
                            const opt = document.createElement('option');
                            opt.value = s.id;
                            opt.textContent = s.name;
                            stateSelect.appendChild(opt);
                        });
                        citySelect.innerHTML = '<option value="">-- First Select State / Division --</option>';
                    } else {
                        stateSelect.innerHTML = '<option value="">No states found</option>';
                        fetch('<?php echo site_url("institution/get_cities_by_country/"); ?>' + countryId)
                            .then(r => r.json())
                            .then(cities => {
                                citySelect.innerHTML = '<option value="">-- Select City / District --</option>';
                                if (cities && cities.length > 0) {
                                    cities.forEach(c => {
                                        const opt = document.createElement('option');
                                        opt.value = c.id;
                                        opt.textContent = c.name;
                                        citySelect.appendChild(opt);
                                    });
                                }
                            });
                    }
                })
                .catch(err => {
                    console.error('Error fetching states:', err);
                    stateSelect.innerHTML = '<option value="">-- Select State / Division --</option>';
                });
        }

        function onStudentStateChange(stateId) {
            const stateSelect    = document.getElementById('field_state_id');
            const citySelect     = document.getElementById('field_city_id');
            const stateNameInput = document.getElementById('field_state_name');
            const cityNameInput  = document.getElementById('field_city_name');

            if (stateSelect.selectedIndex > 0) {
                stateNameInput.value = stateSelect.options[stateSelect.selectedIndex].text.trim();
            } else {
                stateNameInput.value = '';
            }

            citySelect.innerHTML = '<option value="">Loading cities / districts...</option>';
            cityNameInput.value  = '';

            if (!stateId) {
                citySelect.innerHTML = '<option value="">-- First Select State / Division --</option>';
                return;
            }

            fetch('<?php echo site_url("institution/get_cities_by_state/"); ?>' + stateId)
                .then(res => res.json())
                .then(data => {
                    citySelect.innerHTML = '<option value="">-- Select City / District --</option>';
                    if (data && data.length > 0) {
                        data.forEach(c => {
                            const opt = document.createElement('option');
                            opt.value = c.id;
                            opt.textContent = c.name;
                            citySelect.appendChild(opt);
                        });
                    } else {
                        citySelect.innerHTML = '<option value="">No specific cities found</option>';
                    }
                })
                .catch(err => {
                    console.error('Error fetching cities:', err);
                    citySelect.innerHTML = '<option value="">-- Select City / District --</option>';
                });
        }

        function onStudentCityChange(cityId) {
            const citySelect    = document.getElementById('field_city_id');
            const cityNameInput = document.getElementById('field_city_name');
            if (citySelect.selectedIndex > 0) {
                cityNameInput.value = citySelect.options[citySelect.selectedIndex].text.trim();
            } else {
                cityNameInput.value = '';
            }
        }

        <?php if (!empty($edit_student)): ?>
        // Auto populate when editing existing student
        (function() {
            const editData = <?php echo json_encode($edit_student, JSON_HEX_TAG | JSON_HEX_AMP); ?>;
            document.querySelector('input[name="action"]').value = 'edit';
            document.getElementById('edit_admission_id').value = editData.id;

            if (editData.session_id) document.querySelector('select[name="session_id"]').value = editData.session_id;
            if (editData.class_id) {
                document.getElementById('field_class_id').value = editData.class_id;
                filterSections(editData.class_id, true);
                if (editData.section_id) {
                    setTimeout(() => { document.getElementById('field_section_id').value = editData.section_id; }, 100);
                }
            }
            if (editData.register_no) {
                document.getElementById('field_register_no').value = editData.register_no;
            }
            if (editData.roll_no) {
                document.getElementById('field_roll_no').value = editData.roll_no;
            }
            if (editData.category_id) document.getElementById('field_category_id').value = editData.category_id;
            if (editData.first_name) document.getElementById('field_first_name').value = editData.first_name;
            if (editData.last_name) document.getElementById('field_last_name').value = editData.last_name;
            if (editData.first_name_bn && document.getElementById('field_first_name_bn')) document.getElementById('field_first_name_bn').value = editData.first_name_bn;
            if (editData.last_name_bn && document.getElementById('field_last_name_bn')) document.getElementById('field_last_name_bn').value = editData.last_name_bn;
            if (editData.gender) document.getElementById('field_gender').value = editData.gender.charAt(0).toUpperCase() + editData.gender.slice(1).toLowerCase();
            if (editData.dob) document.getElementById('field_dob').value = editData.dob;
            if (editData.religion) document.getElementById('field_religion').value = editData.religion;
            if (editData.blood_group) document.getElementById('field_blood_group').value = editData.blood_group;
            if (editData.caste) document.getElementById('field_caste').value = editData.caste;
            if (editData.phone) document.getElementById('field_phone').value = editData.phone;
            if (editData.email) document.getElementById('field_email').value = editData.email;
            if (editData.city) document.getElementById('field_city').value = editData.city;
            if (editData.state) document.getElementById('field_state').value = editData.state;
            if (editData.current_address) document.getElementById('field_current_address').value = editData.current_address;
            if (editData.permanent_address) document.getElementById('field_permanent_address').value = editData.permanent_address;

            if (editData.birth_certificate_no) document.getElementById('field_birth_certificate_no').value = editData.birth_certificate_no;
            if (editData.national_id_no) document.getElementById('field_national_id_no').value = editData.national_id_no;
            if (editData.medical_conditions) document.getElementById('field_medical_conditions').value = editData.medical_conditions;
            if (editData.extracurricular_activities) document.getElementById('field_extracurricular_activities').value = editData.extracurricular_activities;

            // Guardian & Emergency
            if (editData.father_name) document.getElementById('field_father_name').value = editData.father_name;
            if (editData.father_phone) document.getElementById('field_father_phone').value = editData.father_phone;
            if (editData.father_occupation) document.getElementById('field_father_occupation').value = editData.father_occupation;
            if (editData.father_nid) document.getElementById('field_father_nid').value = editData.father_nid;
            if (editData.mother_name) document.getElementById('field_mother_name').value = editData.mother_name;
            if (editData.mother_phone) document.getElementById('field_mother_phone').value = editData.mother_phone;
            if (editData.mother_occupation) document.getElementById('field_mother_occupation').value = editData.mother_occupation;
            if (editData.mother_nid) document.getElementById('field_mother_nid').value = editData.mother_nid;
            if (editData.guardian_name) document.getElementById('field_guardian_name').value = editData.guardian_name;
            if (editData.guardian_relation) document.getElementById('field_guardian_relation').value = editData.guardian_relation;
            if (editData.guardian_phone) document.getElementById('field_guardian_phone').value = editData.guardian_phone;
            if (editData.guardian_occupation) document.getElementById('field_guardian_occupation').value = editData.guardian_occupation;
            if (editData.guardian_income && document.getElementById('field_guardian_income')) document.getElementById('field_guardian_income').value = editData.guardian_income;
            if (editData.guardian_education && document.getElementById('field_guardian_education')) document.getElementById('field_guardian_education').value = editData.guardian_education;
            if (editData.guardian_city && document.getElementById('field_guardian_city')) document.getElementById('field_guardian_city').value = editData.guardian_city;
            if (editData.guardian_state && document.getElementById('field_guardian_state')) document.getElementById('field_guardian_state').value = editData.guardian_state;
            if (editData.guardian_email && document.getElementById('field_guardian_email')) document.getElementById('field_guardian_email').value = editData.guardian_email;
            if (editData.guardian_address && document.getElementById('field_guardian_address')) document.getElementById('field_guardian_address').value = editData.guardian_address;

            if (editData.emergency_contact_name) document.getElementById('field_emergency_contact_name').value = editData.emergency_contact_name;
            if (editData.emergency_contact_relation) document.getElementById('field_emergency_contact_relation').value = editData.emergency_contact_relation;
            if (editData.emergency_contact_phone) document.getElementById('field_emergency_contact_phone').value = editData.emergency_contact_phone;

            // Previous School
            if (editData.prev_school_name) document.getElementById('field_prev_school_name').value = editData.prev_school_name;
            if (editData.prev_qualification) document.getElementById('field_prev_qualification').value = editData.prev_qualification;
            if (editData.prev_remarks) document.getElementById('field_prev_remarks').value = editData.prev_remarks;

            // Transport & Hostel
            if (editData.transport_route_id) {
                document.getElementById('field_transport_route').value = editData.transport_route_id;
                filterTransport(editData.transport_route_id);
                if (editData.transport_vehicle_id) {
                    setTimeout(() => { document.getElementById('field_transport_vehicle').value = editData.transport_vehicle_id; }, 100);
                }
                if (editData.transport_stoppage_id) {
                    setTimeout(() => { document.getElementById('field_transport_stoppage').value = editData.transport_stoppage_id; }, 100);
                }
            }
            if (editData.transport_fees_month && document.getElementById('field_transport_fees_month')) {
                document.getElementById('field_transport_fees_month').value = editData.transport_fees_month;
            }
            if (editData.hostel_id) {
                document.getElementById('field_hostel_id').value = editData.hostel_id;
                filterHostelRooms(editData.hostel_id);
                if (editData.hostel_room_id) {
                    setTimeout(() => { document.getElementById('field_hostel_room_id').value = editData.hostel_room_id; }, 100);
                }
            }

            // Student Photo preview if exists
            if (editData.photo) {
                const img = document.getElementById('student_photo_preview');
                const photoSrc = (editData.photo.startsWith('http://') || editData.photo.startsWith('https://')) ? editData.photo : ('<?php echo base_url(); ?>' + editData.photo.replace(/^\/+/, ''));
                img.src = photoSrc;
                img.style.display = 'block';
                const pl = document.getElementById('student_placeholder');
                if (pl) pl.style.display = 'none';
                const lbl = document.getElementById('student_photo_action_label');
                if (lbl) lbl.innerText = 'CHANGE';
            }

            // Guardian Photo preview if exists
            if (editData.guardian_photo) {
                const gimg = document.getElementById('guardian_photo_preview');
                if (gimg) {
                    const gSrc = (editData.guardian_photo.startsWith('http://') || editData.guardian_photo.startsWith('https://')) ? editData.guardian_photo : ('<?php echo base_url(); ?>' + editData.guardian_photo.replace(/^\/+/, ''));
                    gimg.src = gSrc;
                    gimg.style.display = 'block';
                    const gpl = document.getElementById('guardian_placeholder');
                    if (gpl) gpl.style.display = 'none';
                    const glbl = document.getElementById('guardian_photo_action_label');
                    if (glbl) glbl.innerText = 'CHANGE';
                }
            }
        })();
        <?php endif; ?>


    </script>
<script>
(function() {
    var inp = document.getElementById('field_guardian_phone');
    var warn = document.getElementById('guardianPhoneWarn');
    var list = document.getElementById('guardianPhoneMatches');
    if (!inp || !warn || !list) return;
    var timer = null;
    function checkPhone() {
        var val = (inp.value || '').replace(/[^0-9]/g, '');
        if (val.length < 6) {
            warn.style.display = 'none';
            return;
        }
        fetch('<?php echo site_url('institution/check_guardian_phone'); ?>?phone=' + encodeURIComponent(inp.value))
            .then(function(r) { return r.json(); })
            .then(function(d) {
                if (d && Array.isArray(d.matches) && d.matches.length > 0) {
                    list.innerHTML = d.matches.map(function(m) {
                        var nm = String(m.name || 'Guardian').replace(/</g, '&lt;');
                        var cd = String(m.code || '').replace(/</g, '&lt;');
                        var ph = String(m.phone || '').replace(/</g, '&lt;');
                        return '<div>• <strong>' + nm + '</strong> (' + cd + ' • ' + ph + ')</div>';
                    }).join('');
                    warn.style.display = 'block';
                } else {
                    warn.style.display = 'none';
                }
            }).catch(function() {});
    }
    inp.addEventListener('blur', checkPhone);
    inp.addEventListener('input', function() {
        clearTimeout(timer);
        timer = setTimeout(checkPhone, 450);
    });
})();
</script>
<script>
(function() {
    var secEl = document.getElementById('field_section_id');
    var rollEl = document.getElementById('field_roll_no');
    if (secEl) secEl.addEventListener('change', function() { updateAutoRollForSection(); });
    if (rollEl) {
        rollEl.addEventListener('input', checkDuplicateRoll);
        rollEl.addEventListener('blur', checkDuplicateRoll);
        var frm = rollEl.closest('form');
        if (frm) {
            frm.addEventListener('submit', function(e) {
                if (checkDuplicateRoll()) {
                    e.preventDefault();
                    rollEl.focus();
                    alert('এই class ও section-এ এই Roll ইতোমধ্যে অন্য একজন student-কে দেওয়া হয়েছে। অনুগ্রহ করে ভিন্ন Roll দিন।');
                }
            });
        }
    }
})();
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const p = new URLSearchParams(window.location.search);
    const fn = p.get('prefill_name'), ph = p.get('prefill_phone'), em = p.get('prefill_email'), cl = p.get('prefill_class'), sc = p.get('prefill_section');
    if (fn) { const el = document.querySelector('input[name="first_name"]'); if (el && !el.value) el.value = fn; }
    if (ph) { const el = document.querySelector('input[name="phone"]'); if (el && !el.value) el.value = ph; const g = document.querySelector('input[name="guardian_phone"]'); if (g && !g.value) g.value = ph; }
    if (em) { const el = document.querySelector('input[name="email"]'); if (el && !el.value) el.value = em; }
    if (cl && parseInt(cl, 10) > 0) {
        const el = document.querySelector('select[name="class_id"]');
        if (el) { el.value = cl; el.dispatchEvent(new Event('change')); }
        if (sc && parseInt(sc, 10) > 0) {
            setTimeout(() => { const se = document.querySelector('select[name="section_id"]'); if (se) se.value = sc; }, 120);
        }
    }

    // Step / Tab Wizard bar for long Admission Form
    const cards = Array.from(document.querySelectorAll('.form-section-card'));
    if (cards.length >= 3) {
        const labels = ['1. Placement', '2. Student Bio', '3. Guardian', '4. Logistics', '5. Previous', '6. Docs'];
        const bar = document.createElement('div');
        bar.id = 'admStepBar';
        bar.style.cssText = 'display:flex;flex-wrap:wrap;gap:6px;align-items:center;background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:10px 14px;margin-bottom:16px;';
        bar.innerHTML = cards.map((_, i) => `<button type="button" data-step="${i}" style="padding:6px 12px;border-radius:8px;border:1px solid #cbd5e1;background:#f8fafc;font-size:12px;font-weight:700;cursor:pointer;">${labels[i] || ('Step ' + (i+1))}</button>`).join('')
            + '<button type="button" data-step="all" style="padding:6px 12px;border-radius:8px;border:1px solid #f59e0b;background:#fffbeb;color:#b45309;font-size:12px;font-weight:800;cursor:pointer;margin-left:auto;">Show All</button>'
            + '<span id="admStepProg" style="font-size:11.5px;font-weight:700;color:#64748b;"></span>';
        cards[0].parentNode.insertBefore(bar, cards[0]);

        const showStep = (idx) => {
            bar.querySelectorAll('button[data-step]').forEach(b => {
                const act = b.dataset.step === String(idx);
                b.style.background = act ? '#0f172a' : (b.dataset.step === 'all' ? '#fffbeb' : '#f8fafc');
                b.style.color = act ? '#fff' : (b.dataset.step === 'all' ? '#b45309' : '#334155');
            });
            cards.forEach((c, i) => { c.style.display = (idx === 'all' || i === idx) ? '' : 'none'; });
            const pr = document.getElementById('admStepProg');
            if (pr) pr.textContent = (idx === 'all') ? 'All steps' : Math.round(((idx + 1) / cards.length) * 100) + '%';
        };
        bar.addEventListener('click', (e) => {
            const btn = e.target.closest('button[data-step]');
            if (!btn) return;
            showStep(btn.dataset.step === 'all' ? 'all' : parseInt(btn.dataset.step, 10));
        });
        showStep('all');
    }

    // One-click Copy Father -> Guardian button
    const gPhone = document.getElementById('field_guardian_phone');
    const fPhone = document.getElementById('field_father_phone');
    if (gPhone) {
        const copyBtn = document.createElement('button');
        copyBtn.type = 'button';
        copyBtn.innerHTML = '<i class="fa-solid fa-copy"></i> Copy Father → Guardian';
        copyBtn.style.cssText = 'margin-top:6px;padding:4px 10px;font-size:11px;font-weight:700;border-radius:6px;border:1px solid #bfdbfe;background:#eff6ff;color:#1d4ed8;cursor:pointer;';
        copyBtn.onclick = () => {
            const fnEl = document.querySelector('input[name="father_name"]');
            const gnEl = document.querySelector('input[name="guardian_name"]');
            const grEl = document.querySelector('select[name="guardian_relation"], input[name="guardian_relation"]');
            if (fnEl && gnEl && fnEl.value) gnEl.value = fnEl.value;
            if (fPhone && fPhone.value) gPhone.value = fPhone.value;
            if (grEl) grEl.value = 'Father';
        };
        gPhone.parentNode.appendChild(copyBtn);
    }
});
</script>
</body>
</html>
