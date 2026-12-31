<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Student Profile - ' . htmlspecialchars(trim(($student->first_name ?? '') . ' ' . ($student->last_name ?? ''))), 'institution' => $institution)); ?>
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
        }

        body.dashboard-body {
            background-color: var(--bg-page);
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }

        /* Top Page Header */
        .student-page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 24px;
        }

        .student-page-title {
            font-size: 22px;
            font-weight: 800;
            color: var(--brand-dark);
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 0;
        }

        .student-page-subtitle {
            font-size: 13.5px;
            color: var(--text-muted);
            margin-top: 3px;
            margin-bottom: 0;
        }

        .btn-header-action {
            padding: 9px 18px;
            border-radius: var(--radius-md);
            font-weight: 700;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            transition: all 0.2s ease;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
        }

        .btn-header-back {
            background: #ffffff;
            color: #334155;
            border: 1px solid var(--border-soft);
        }
        .btn-header-back:hover {
            background: #f1f5f9;
            color: #0f172a;
        }

        .btn-header-edit {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #ffffff;
            border: none;
        }
        .btn-header-edit:hover {
            transform: translateY(-1.5px);
            box-shadow: 0 4px 14px rgba(245, 158, 11, 0.35);
            color: #ffffff;
        }

        /* Hero Banner Card */
        .student-hero-card {
            background: #ffffff;
            border: 1px solid var(--border-soft);
            border-radius: 18px;
            padding: 26px 30px;
            margin-bottom: 24px;
            box-shadow: var(--shadow-card);
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 24px;
            position: relative;
        }

        .student-hero-profile {
            flex: 1;
            min-width: 0;
        }

        /* Passport Photo Widget on Top Right */
        .student-hero-passport-box {
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            background: #f8fafc;
            padding: 10px;
            border-radius: 14px;
            border: 1.5px dashed #cbd5e1;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.04);
            text-align: center;
        }

        .student-hero-avatar {
            width: 140px;
            height: 175px;
            border-radius: 8px;
            object-fit: cover;
            border: 3px solid #ffffff;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
            background: #f1f5f9;
            display: block;
        }

        .student-hero-avatar-placeholder {
            width: 140px;
            height: 175px;
            border-radius: 8px;
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #ffffff;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            font-size: 38px;
            font-weight: 800;
            box-shadow: 0 8px 20px rgba(245, 158, 11, 0.25);
            border: 3px solid #ffffff;
        }

        .passport-photo-tag {
            margin-top: 8px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.5px;
            color: #64748b;
            text-transform: uppercase;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .student-hero-name {
            font-size: 24px;
            font-weight: 800;
            color: #0f172a;
            margin: 0 0 6px 0;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .student-hero-meta {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 14px;
            font-size: 13.5px;
            color: #64748b;
        }

        .meta-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 20px;
            font-weight: 700;
            font-size: 12.5px;
        }

        .pill-reg {
            background: #eff6ff;
            color: #2563eb;
            border: 1px solid #bfdbfe;
            font-family: monospace;
            font-size: 13px;
        }

        .pill-class {
            background: #fdf2f8;
            color: #db2777;
            border: 1px solid #fbcfe8;
        }

        .pill-roll {
            background: #ecfdf5;
            color: #059669;
            border: 1px solid #a7f3d0;
        }

        .pill-status {
            background: #f0fdf4;
            color: #16a34a;
            border: 1px solid #bbf7d0;
        }
        .pill-status.deactivated {
            background: #fef2f2;
            color: #dc2626;
            border-color: #fecaca;
        }

        /* Section Layout */
        .profile-grid-layout {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 24px;
            margin-bottom: 40px;
        }

        @media (max-width: 991px) {
            .profile-grid-layout {
                grid-template-columns: 1fr;
            }
        }

        .info-card {
            background: #ffffff;
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-lg);
            padding: 24px;
            margin-bottom: 24px;
            box-shadow: var(--shadow-card);
        }

        .info-card-header {
            display: flex;
            align-items: center;
            gap: 10px;
            padding-bottom: 14px;
            border-bottom: 1px solid #f1f5f9;
            margin-bottom: 18px;
        }

        .info-card-header h3 {
            font-size: 15.5px;
            font-weight: 800;
            color: #0f172a;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .card-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
        }

        /* Detail Grid Items */
        .detail-grid-3 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
        }

        .detail-grid-2 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
        }

        .detail-item {
            background: #f8fafc;
            border: 1px solid #f1f5f9;
            padding: 12px 16px;
            border-radius: 10px;
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .detail-label {
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            color: #64748b;
        }

        .detail-value {
            font-size: 14px;
            font-weight: 800;
            color: #0f172a;
            word-break: break-word;
        }

        .detail-value.highlight-amber {
            color: #b45309;
            font-family: monospace;
        }

        .parent-avatar-badge {
            width: 55px;
            height: 55px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #e2e8f0;
            background: #ffffff;
        }

        /* KPI / Metric Ribbon */
        .metric-ribbon {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .metric-card {
            background: #ffffff;
            border: 1px solid var(--border-soft);
            border-radius: var(--radius-lg);
            padding: 16px 20px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: var(--shadow-card);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .metric-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
        }

        .metric-icon-box {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .metric-info {
            display: flex;
            flex-direction: column;
        }

        .metric-title {
            font-size: 12px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .metric-number {
            font-size: 20px;
            font-weight: 900;
            color: #0f172a;
            line-height: 1.2;
        }

        .metric-sub {
            font-size: 11.5px;
            color: #94a3b8;
            margin-top: 2px;
        }

        /* Student Tabs Navigation */
        .student-tab-bar {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #ffffff;
            border: 1px solid var(--border-soft);
            border-radius: 12px;
            padding: 6px;
            margin-bottom: 24px;
            overflow-x: auto;
            box-shadow: var(--shadow-card);
        }

        .tab-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px;
            border-radius: 8px;
            font-size: 13.5px;
            font-weight: 700;
            color: #64748b;
            text-decoration: none;
            background: transparent;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
            white-space: nowrap;
        }

        .tab-btn:hover {
            color: #1e293b;
            background: #f1f5f9;
        }

        .tab-btn.active {
            background: #2563eb;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
        }

        .tab-badge {
            font-size: 11px;
            padding: 2px 7px;
            border-radius: 12px;
            font-weight: 800;
        }

        .tab-btn.active .tab-badge {
            background: rgba(255, 255, 255, 0.25);
            color: #ffffff;
        }

        .tab-btn:not(.active) .tab-badge {
            background: #e2e8f0;
            color: #475569;
        }

        /* Custom Table Styles */
        .std-data-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            font-size: 13.5px;
        }

        .std-data-table th {
            background: #f8fafc;
            color: #475569;
            font-weight: 800;
            text-transform: uppercase;
            font-size: 11.5px;
            letter-spacing: 0.4px;
            padding: 12px 14px;
            border-bottom: 1px solid #e2e8f0;
            white-space: nowrap;
        }

        .std-data-table td {
            padding: 13px 14px;
            border-bottom: 1px solid #f1f5f9;
            color: #1e293b;
            vertical-align: middle;
        }

        .std-data-table tr:last-child td {
            border-bottom: none;
        }

        .std-data-table tr:hover td {
            background: #fbfcfe;
        }

        /* Status Badges */
        .badge-status-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 800;
        }

        .badge-paid {
            background: #ecfdf5;
            color: #059669;
            border: 1px solid #a7f3d0;
        }

        .badge-partially {
            background: #fffbeb;
            color: #d97706;
            border: 1px solid #fde68a;
        }

        .badge-unpaid {
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
        }

        .badge-present {
            background: #ecfdf5;
            color: #059669;
            border: 1px solid #a7f3d0;
        }

        .badge-absent {
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
        }

        .badge-late {
            background: #fffbeb;
            color: #d97706;
            border: 1px solid #fde68a;
        }

        .badge-half_day {
            background: #f5f3ff;
            color: #7c3aed;
            border: 1px solid #ddd6fe;
        }

        .tab-panel-section {
            display: none;
        }

        .tab-panel-section.active {
            display: block;
        }
    </style>
</head>
<body class="dashboard-body">

    <?php $this->load->view('institution/includes/sidebar', array('institution' => $institution)); ?>

    <div class="main-wrapper">
        <?php $this->load->view('institution/includes/header', array('institution' => $institution)); ?>

        <main class="content-container">
            <div class="content-wrapper">

                <!-- Page Header -->
                <div class="student-page-header">
                    <div>
                        <h1 class="student-page-title">
                            <i class="fa-solid fa-id-card" style="color: #f59e0b;"></i>
                            <span>Student Profile Details</span>
                        </h1>
                        <p class="student-page-subtitle">
                            Full academic enrollment, identification, parents & contact records for <strong><?php echo htmlspecialchars(!empty($institution->school_name) ? $institution->school_name : ($institution->branch_name ?: 'Branch')); ?></strong>
                        </p>
                    </div>
                    <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                        <a href="<?php echo site_url('institution/student_list'); ?>" class="btn-header-action btn-header-back">
                            <i class="fa-solid fa-arrow-left"></i> Back to Student List
                        </a>
                        <a href="<?php echo site_url('institution/admission_create?edit_id=' . $student->id); ?>" class="btn-header-action" style="background: #fffbeb; color: #b45309; border: 1.5px solid #fde68a;">
                            <i class="fa-solid fa-file-signature"></i> Edit in Admission Form
                        </a>
                        <a href="<?php echo site_url('institution/student_edit/' . $student->id); ?>" class="btn-header-action btn-header-edit">
                            <i class="fa-solid fa-pen-to-square"></i> Edit Full Details
                        </a>
                    </div>
                </div>

                <!-- Hero Profile Card -->
                <div class="student-hero-card">
                    <div class="student-hero-profile">
                        <h2 class="student-hero-name" style="margin-bottom: 6px;">
                            <span><?php echo htmlspecialchars(trim(($student->first_name ?? '') . ' ' . ($student->last_name ?? ''))); ?></span>
                        </h2>
                        <?php if (!empty($student->first_name_bn) || !empty($student->last_name_bn)): ?>
                            <div style="font-size: 15px; font-weight: 700; color: #d97706; margin-bottom: 12px; display: flex; align-items: center; gap: 6px;">
                                <i class="fa-solid fa-language"></i>
                                <span><?php echo htmlspecialchars(trim(($student->first_name_bn ?? '') . ' ' . ($student->last_name_bn ?? ''))); ?></span>
                            </div>
                        <?php endif; ?>
                        <div class="student-hero-meta">
                            <span class="meta-pill pill-reg">
                                <i class="fa-solid fa-hashtag"></i> <?php echo htmlspecialchars(!empty($student->register_no) ? $student->register_no : ('REG-' . $student->id)); ?>
                            </span>
                            <span class="meta-pill pill-class">
                                <i class="fa-solid fa-graduation-cap"></i> <?php echo htmlspecialchars($student->class_name ?? 'Class'); ?><?php echo !empty($student->section_name) ? ' - Sec ' . htmlspecialchars((string)($student->section_name ?? '')) : ''; ?>
                            </span>
                            <span class="meta-pill pill-roll">
                                <i class="fa-solid fa-list-ol"></i> Roll: #<?php echo htmlspecialchars($student->roll_no ?? '1'); ?>
                            </span>
                            <span class="meta-pill pill-status <?php echo ($student->login_status === 'deactivated') ? 'deactivated' : ''; ?>">
                                <i class="fa-solid fa-circle-check"></i> <?php echo ($student->login_status === 'deactivated') ? 'Portal Deactivated' : 'Active Student'; ?>
                            </span>
                        </div>
                    </div>

                    <!-- Passport Size Photo (Top-Right) -->
                    <div class="student-hero-passport-box">
                        <?php if (!empty($student->photo) && file_exists(FCPATH . $student->photo)): ?>
                            <img src="<?php echo base_url($student->photo); ?>" alt="Passport Photo" class="student-hero-avatar">
                        <?php else: ?>
                            <div class="student-hero-avatar-placeholder">
                                <span><?php echo strtoupper(substr($student->first_name ?? 'S', 0, 1)); ?></span>
                                <span style="font-size: 11px; font-weight: 600; opacity: 0.85; margin-top: 4px;">NO PHOTO</span>
                            </div>
                        <?php endif; ?>
                        <div class="passport-photo-tag">
                            <i class="fa-solid fa-id-badge" style="color: #6366f1;"></i> Passport Photo
                        </div>
                    </div>
                </div>

                <!-- KPI Metric Ribbon -->
                <div class="metric-ribbon">
                    <!-- Due Balance Metric -->
                    <div class="metric-card">
                        <div class="metric-icon-box" style="background: <?php echo ($fee_stats['total_due'] > 0) ? '#fef2f2' : '#ecfdf5'; ?>; color: <?php echo ($fee_stats['total_due'] > 0) ? '#dc2626' : '#059669'; ?>;">
                            <i class="fa-solid fa-file-invoice-dollar"></i>
                        </div>
                        <div class="metric-info">
                            <span class="metric-title">Total Outstanding Due</span>
                            <span class="metric-number" style="color: <?php echo ($fee_stats['total_due'] > 0) ? '#dc2626' : '#059669'; ?>;">
                                ৳<?php echo number_format($fee_stats['total_due'], 2); ?>
                            </span>
                            <span class="metric-sub"><?php echo ($fee_stats['total_due'] > 0) ? 'Unpaid dues pending' : 'All invoices cleared'; ?></span>
                        </div>
                    </div>

                    <!-- Total Paid Invoices Metric -->
                    <div class="metric-card">
                        <div class="metric-icon-box" style="background: #eff6ff; color: #2563eb;">
                            <i class="fa-solid fa-hand-holding-dollar"></i>
                        </div>
                        <div class="metric-info">
                            <span class="metric-title">Total Paid Fees</span>
                            <span class="metric-number" style="color: #2563eb;">
                                ৳<?php echo number_format($fee_stats['total_paid'], 2); ?>
                            </span>
                            <span class="metric-sub">Total billed: ৳<?php echo number_format($fee_stats['total_invoiced'], 2); ?></span>
                        </div>
                    </div>

                    <!-- Attendance Rate Metric -->
                    <div class="metric-card">
                        <div class="metric-icon-box" style="background: #f0fdf4; color: #16a34a;">
                            <i class="fa-solid fa-calendar-check"></i>
                        </div>
                        <div class="metric-info">
                            <span class="metric-title">Attendance Rate</span>
                            <span class="metric-number" style="color: #16a34a;">
                                <?php echo $att_stats['rate']; ?>%
                            </span>
                            <span class="metric-sub"><?php echo $att_stats['present']; ?> Present / <?php echo $att_stats['total']; ?> Days recorded</span>
                        </div>
                    </div>

                    <!-- Exam & Online Test Metric -->
                    <div class="metric-card">
                        <div class="metric-icon-box" style="background: #faf5ff; color: #9333ea;">
                            <i class="fa-solid fa-award"></i>
                        </div>
                        <div class="metric-info">
                            <span class="metric-title">Exams & Results</span>
                            <span class="metric-number" style="color: #9333ea;">
                                <?php echo count($exam_marks) + count($online_results); ?> <span style="font-size: 14px; font-weight: 600;">Records</span>
                            </span>
                            <span class="metric-sub"><?php echo count($exam_marks); ?> Offline + <?php echo count($online_results); ?> Online tests</span>
                        </div>
                    </div>
                </div>

                <!-- Navigation Tabs Bar -->
                <div class="student-tab-bar">
                    <button type="button" class="tab-btn active" onclick="switchStudentTab('overview')">
                        <i class="fa-solid fa-user-circle"></i>
                        <span>Profile Overview</span>
                    </button>
                    <button type="button" class="tab-btn" onclick="switchStudentTab('finance')">
                        <i class="fa-solid fa-file-invoice-dollar"></i>
                        <span>Invoices, Payments & Dues</span>
                        <span class="tab-badge"><?php echo count($invoices); ?></span>
                    </button>
                    <button type="button" class="tab-btn" onclick="switchStudentTab('attendance')">
                        <i class="fa-solid fa-clipboard-user"></i>
                        <span>Attendance Logs</span>
                        <span class="tab-badge"><?php echo count($attendance_list); ?></span>
                    </button>
                    <button type="button" class="tab-btn" onclick="switchStudentTab('results')">
                        <i class="fa-solid fa-square-poll-vertical"></i>
                        <span>Exams & Results</span>
                        <span class="tab-badge"><?php echo count($exam_marks) + count($online_results); ?></span>
                    </button>
                </div>

                <!-- TAB 1: PROFILE OVERVIEW -->
                <div id="tab-overview" class="tab-panel-section active">
                    <div class="profile-grid-layout">

                    <!-- Left Column: Primary Details -->
                    <div>

                        <!-- 1. Academic & Enrollment -->
                        <div class="info-card">
                            <div class="info-card-header">
                                <div class="card-icon" style="background: #eff6ff; color: #2563eb;">
                                    <i class="fa-solid fa-school"></i>
                                </div>
                                <h3>Academic & Enrollment Details</h3>
                            </div>
                            <div class="detail-grid-3">
                                <div class="detail-item">
                                    <span class="detail-label">Register No</span>
                                    <span class="detail-value highlight-amber"><?php echo htmlspecialchars(!empty($student->register_no) ? $student->register_no : ('REG-' . $student->id)); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Academic Session</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($student->session_name ?? '2026'); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Admission Date</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($student->admission_date ? date('d M, Y', strtotime($student->admission_date)) : '-'); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Class</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($student->class_name ?? 'Unassigned'); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Section</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($student->section_name ?? 'Unassigned'); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Roll Number</span>
                                    <span class="detail-value">#<?php echo htmlspecialchars($student->roll_no ?? '1'); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Admission Category</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($student->category_name ?? 'General'); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Enrollment Source</span>
                                    <span class="detail-value"><?php echo ucfirst(htmlspecialchars($student->source ?? 'offline')); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Portal Username</span>
                                    <span class="detail-value"><code><?php echo htmlspecialchars(!empty($student->username) ? $student->username : ('std_' . $student->id)); ?></code></span>
                                </div>
                            </div>
                        </div>

                        <!-- 2. Personal & Identity -->
                        <div class="info-card">
                            <div class="info-card-header">
                                <div class="card-icon" style="background: #fdf4ff; color: #a855f7;">
                                    <i class="fa-solid fa-user"></i>
                                </div>
                                <h3>Personal & Identification Information</h3>
                            </div>
                            <div class="detail-grid-3">
                                <div class="detail-item">
                                    <span class="detail-label">Full Name (English)</span>
                                    <span class="detail-value"><?php echo htmlspecialchars(trim(($student->first_name ?? '') . ' ' . ($student->last_name ?? ''))); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">নাম (বাংলায়)</span>
                                    <span class="detail-value" style="color: #b45309; font-weight: 700;"><?php echo htmlspecialchars(trim(($student->first_name_bn ?? '') . ' ' . ($student->last_name_bn ?? '')) ?: '-'); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Gender</span>
                                    <span class="detail-value"><?php echo ucfirst(htmlspecialchars($student->gender ?? 'Male')); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Date of Birth</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($student->dob ? date('d M, Y', strtotime($student->dob)) : '-'); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Blood Group</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($student->blood_group ?: '-'); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Religion</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($student->religion ?: '-'); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Caste</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($student->caste ?: '-'); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Mother Tongue</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($student->mother_tongue ?: '-'); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Birth Certificate No</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($student->birth_certificate_no ?: '-'); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">National ID (NID)</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($student->national_id_no ?: '-'); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Student Phone</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($student->phone ?: '-'); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Student Email</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($student->email ?: '-'); ?></span>
                                </div>
                            </div>
                        </div>

                        <!-- 3. Parents Details -->
                        <div class="info-card">
                            <div class="info-card-header">
                                <div class="card-icon" style="background: #eff6ff; color: #3b82f6;">
                                    <i class="fa-solid fa-people-roof"></i>
                                </div>
                                <h3>Parents Information</h3>
                            </div>
                            <div class="detail-grid-2">
                                <!-- Father Box -->
                                <div style="background: #ffffff; border: 1.5px solid #e2e8f0; border-radius: 12px; padding: 18px;">
                                    <div style="font-size: 13.5px; font-weight: 800; color: #1e40af; margin-bottom: 12px; display: flex; align-items: center; gap: 8px;">
                                        <i class="fa-solid fa-person" style="font-size: 16px;"></i> Father's Profile
                                    </div>
                                    <div style="display: flex; flex-direction: column; gap: 8px; font-size: 13px;">
                                        <div><span style="color: #64748b; font-weight: 600;">Full Name:</span> <strong style="color: #0f172a;"><?php echo htmlspecialchars($student->father_name ?: '-'); ?></strong></div>
                                        <div><span style="color: #64748b; font-weight: 600;">Phone:</span> <strong style="color: #0f172a;"><?php echo htmlspecialchars($student->father_phone ?: '-'); ?></strong></div>
                                        <div><span style="color: #64748b; font-weight: 600;">Occupation:</span> <strong style="color: #0f172a;"><?php echo htmlspecialchars($student->father_occupation ?: '-'); ?></strong></div>
                                        <div><span style="color: #64748b; font-weight: 600;">National ID:</span> <strong style="color: #0f172a;"><?php echo htmlspecialchars($student->father_nid ?: '-'); ?></strong></div>
                                    </div>
                                </div>

                                <!-- Mother Box -->
                                <div style="background: #ffffff; border: 1.5px solid #e2e8f0; border-radius: 12px; padding: 18px;">
                                    <div style="font-size: 13.5px; font-weight: 800; color: #9d174d; margin-bottom: 12px; display: flex; align-items: center; gap: 8px;">
                                        <i class="fa-solid fa-person-dress" style="font-size: 16px;"></i> Mother's Profile
                                    </div>
                                    <div style="display: flex; flex-direction: column; gap: 8px; font-size: 13px;">
                                        <div><span style="color: #64748b; font-weight: 600;">Full Name:</span> <strong style="color: #0f172a;"><?php echo htmlspecialchars($student->mother_name ?: '-'); ?></strong></div>
                                        <div><span style="color: #64748b; font-weight: 600;">Phone:</span> <strong style="color: #0f172a;"><?php echo htmlspecialchars($student->mother_phone ?: '-'); ?></strong></div>
                                        <div><span style="color: #64748b; font-weight: 600;">Occupation:</span> <strong style="color: #0f172a;"><?php echo htmlspecialchars($student->mother_occupation ?: '-'); ?></strong></div>
                                        <div><span style="color: #64748b; font-weight: 600;">National ID:</span> <strong style="color: #0f172a;"><?php echo htmlspecialchars($student->mother_nid ?: '-'); ?></strong></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 4. Transport & Hostel Details -->
                        <div class="info-card">
                            <div class="info-card-header">
                                <div class="card-icon" style="background: #fffbeb; color: #d97706;">
                                    <i class="fa-solid fa-bus"></i>
                                </div>
                                <h3>Transport & Hostel Facilities</h3>
                            </div>
                            <div class="detail-grid-2">
                                <!-- Transport Details -->
                                <div style="background: #ffffff; border: 1.5px solid #e2e8f0; border-radius: 12px; padding: 18px;">
                                    <div style="font-size: 13.5px; font-weight: 800; color: #b45309; margin-bottom: 12px; display: flex; align-items: center; gap: 8px;">
                                        <i class="fa-solid fa-route" style="font-size: 16px;"></i> Transport Logistics
                                    </div>
                                    <div style="display: flex; flex-direction: column; gap: 8px; font-size: 13px;">
                                        <div><span style="color: #64748b; font-weight: 600;">Route:</span> <strong style="color: #0f172a;"><?php echo htmlspecialchars($student->route_title ?: 'Not Enrolled'); ?></strong></div>
                                        <div><span style="color: #64748b; font-weight: 600;">Vehicle:</span> <strong style="color: #0f172a;"><?php echo htmlspecialchars($student->vehicle_no ?: 'None'); ?></strong></div>
                                        <div><span style="color: #64748b; font-weight: 600;">Pickup Point:</span> <strong style="color: #0f172a;"><?php echo htmlspecialchars(!empty($student->pickup_point) ? $student->pickup_point : ($student->transport_stoppage_id ? ('Stoppage #' . $student->transport_stoppage_id) : '-')); ?></strong></div>
                                        <div><span style="color: #64748b; font-weight: 600;">Fees Allocation Month:</span> <strong style="color: #0f172a;"><?php echo htmlspecialchars($student->transport_fees_month ?: '-'); ?></strong></div>
                                    </div>
                                </div>

                                <!-- Hostel Details -->
                                <div style="background: #ffffff; border: 1.5px solid #e2e8f0; border-radius: 12px; padding: 18px;">
                                    <div style="font-size: 13.5px; font-weight: 800; color: #7c3aed; margin-bottom: 12px; display: flex; align-items: center; gap: 8px;">
                                        <i class="fa-solid fa-hotel" style="font-size: 16px;"></i> Hostel Accommodation
                                    </div>
                                    <div style="display: flex; flex-direction: column; gap: 8px; font-size: 13px;">
                                        <div><span style="color: #64748b; font-weight: 600;">Hostel Name:</span> <strong style="color: #0f172a;"><?php echo htmlspecialchars($student->hostel_name ?: 'Not Enrolled'); ?></strong></div>
                                        <div><span style="color: #64748b; font-weight: 600;">Room Number:</span> <strong style="color: #0f172a;"><?php echo htmlspecialchars(!empty($student->room_no) ? ('Room ' . $student->room_no) : 'None'); ?></strong></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 5. Previous School History -->
                        <div class="info-card">
                            <div class="info-card-header">
                                <div class="card-icon" style="background: #f1f5f9; color: #475569;">
                                    <i class="fa-solid fa-clock-rotate-left"></i>
                                </div>
                                <h3>Previous School History</h3>
                            </div>
                            <div class="detail-grid-3">
                                <div class="detail-item">
                                    <span class="detail-label">Previous School Name</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($student->prev_school_name ?: '-'); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Last Passed Qualification</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($student->prev_qualification ?: '-'); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Academic Remarks</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($student->prev_remarks ?: '-'); ?></span>
                                </div>
                            </div>
                        </div>

                        <!-- 6. Health & Talents -->
                        <div class="info-card">
                            <div class="info-card-header">
                                <div class="card-icon" style="background: #fdf2f8; color: #e11d48;">
                                    <i class="fa-solid fa-heart-pulse"></i>
                                </div>
                                <h3>Health, Medical & Extracurricular Activities</h3>
                            </div>
                            <div class="detail-grid-2">
                                <div class="detail-item">
                                    <span class="detail-label"><i class="fa-solid fa-heart-pulse text-rose-500 mr-1"></i> Medical History / Conditions</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($student->medical_conditions ?: 'None reported'); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label"><i class="fa-solid fa-trophy text-amber-500 mr-1"></i> Extracurricular / Special Talents</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($student->extracurricular_activities ?: 'None reported'); ?></span>
                                </div>
                            </div>
                        </div>

                        <!-- 7. Digital Document Attachments -->
                        <div class="info-card">
                            <div class="info-card-header">
                                <div class="card-icon" style="background: #eff6ff; color: #1d4ed8;">
                                    <i class="fa-solid fa-file-arrow-up"></i>
                                </div>
                                <h3>Student Document Attachments</h3>
                            </div>
                            <div class="detail-grid-3">
                                <div class="detail-item" style="background: #f8fafc; border: 1.5px solid #e2e8f0; padding: 12px; border-radius: 10px;">
                                    <span class="detail-label"><i class="fa-solid fa-file-lines text-amber-500 mr-1"></i> Birth Certificate (জন্ম সনদ)</span>
                                    <?php if (!empty($student->birth_cert_doc)): ?>
                                        <a href="<?php echo base_url('uploads/admission_docs/' . $student->birth_cert_doc); ?>" target="_blank" style="margin-top: 6px; display: inline-flex; align-items: center; gap: 6px; background: #eff6ff; border: 1px solid #bfdbfe; color: #1d4ed8; padding: 6px 12px; border-radius: 6px; font-size: 12.5px; font-weight: 700; text-decoration: none;">
                                            <i class="fa-solid fa-eye"></i> View Attachment
                                        </a>
                                    <?php else: ?>
                                        <span class="detail-value" style="color: #94a3b8; font-style: italic;">No document attached</span>
                                    <?php endif; ?>
                                </div>

                                <div class="detail-item" style="background: #f8fafc; border: 1.5px solid #e2e8f0; padding: 12px; border-radius: 10px;">
                                    <span class="detail-label"><i class="fa-solid fa-stamp text-blue-500 mr-1"></i> Transfer Certificate (TC / ছাড়পত্র)</span>
                                    <?php if (!empty($student->transfer_cert_doc)): ?>
                                        <a href="<?php echo base_url('uploads/admission_docs/' . $student->transfer_cert_doc); ?>" target="_blank" style="margin-top: 6px; display: inline-flex; align-items: center; gap: 6px; background: #eff6ff; border: 1px solid #bfdbfe; color: #1d4ed8; padding: 6px 12px; border-radius: 6px; font-size: 12.5px; font-weight: 700; text-decoration: none;">
                                            <i class="fa-solid fa-eye"></i> View Attachment
                                        </a>
                                    <?php else: ?>
                                        <span class="detail-value" style="color: #94a3b8; font-style: italic;">No document attached</span>
                                    <?php endif; ?>
                                </div>

                                <div class="detail-item" style="background: #f8fafc; border: 1.5px solid #e2e8f0; padding: 12px; border-radius: 10px;">
                                    <span class="detail-label"><i class="fa-solid fa-award text-emerald-500 mr-1"></i> Previous Marksheet / Transcript</span>
                                    <?php if (!empty($student->prev_marksheet_doc)): ?>
                                        <a href="<?php echo base_url('uploads/admission_docs/' . $student->prev_marksheet_doc); ?>" target="_blank" style="margin-top: 6px; display: inline-flex; align-items: center; gap: 6px; background: #eff6ff; border: 1px solid #bfdbfe; color: #1d4ed8; padding: 6px 12px; border-radius: 6px; font-size: 12.5px; font-weight: 700; text-decoration: none;">
                                            <i class="fa-solid fa-eye"></i> View Attachment
                                        </a>
                                    <?php else: ?>
                                        <span class="detail-value" style="color: #94a3b8; font-style: italic;">No document attached</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- Right Column: Guardian, Emergency, Address & Logistics -->
                    <div>

                        <!-- Primary Guardian Box -->
                        <div class="info-card">
                            <div class="info-card-header">
                                <div class="card-icon" style="background: #fffbeb; color: #d97706;">
                                    <i class="fa-solid fa-shield-halved"></i>
                                </div>
                                <h3>Primary Guardian Details</h3>
                            </div>
                            <div style="display: flex; flex-direction: column; gap: 12px;">
                                <div class="detail-item">
                                    <span class="detail-label">Guardian Name</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($student->guardian_name ?: '-'); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Relation to Student</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($student->guardian_relation ?: '-'); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Guardian Mobile No</span>
                                    <span class="detail-value" style="color: #2563eb;"><?php echo htmlspecialchars($student->guardian_phone ?: '-'); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Guardian Email</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($student->guardian_email ?: '-'); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Occupation / Profession</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($student->guardian_occupation ?: '-'); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Monthly / Annual Income</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($student->guardian_income ?: '-'); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Education Qualification</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($student->guardian_education ?: '-'); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Guardian Address</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($student->guardian_address ?: '-'); ?></span>
                                </div>
                            </div>
                        </div>

                        <!-- Emergency Alternative Contact -->
                        <div class="info-card">
                            <div class="info-card-header">
                                <div class="card-icon" style="background: #fff1f2; color: #f43f5e;">
                                    <i class="fa-solid fa-phone-volume"></i>
                                </div>
                                <h3>Emergency Contact</h3>
                            </div>
                            <div style="display: flex; flex-direction: column; gap: 12px;">
                                <div class="detail-item">
                                    <span class="detail-label">Contact Person Name</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($student->emergency_contact_name ?: '-'); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Relationship</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($student->emergency_contact_relation ?: '-'); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Emergency Phone No</span>
                                    <span class="detail-value" style="color: #e11d48;"><?php echo htmlspecialchars($student->emergency_contact_phone ?: '-'); ?></span>
                                </div>
                            </div>
                        </div>

                        <!-- Address & Location -->
                        <div class="info-card">
                            <div class="info-card-header">
                                <div class="card-icon" style="background: #ecfdf5; color: #059669;">
                                    <i class="fa-solid fa-location-dot"></i>
                                </div>
                                <h3>Address & Location</h3>
                            </div>
                            <div style="display: flex; flex-direction: column; gap: 12px;">
                                <div class="detail-item">
                                    <span class="detail-label">City & State / Division</span>
                                    <span class="detail-value"><?php echo htmlspecialchars(trim(($student->city ?? '') . ', ' . ($student->state ?? '') . ' ' . ($student->country ?? ''))); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Present Residence Address</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($student->current_address ?: '-'); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Permanent Address</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($student->permanent_address ?: '-'); ?></span>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>
                </div><!-- End #tab-overview -->

                <!-- TAB 2: INVOICES, PAYMENTS & DUES -->
                <div id="tab-finance" class="tab-panel-section">
                    
                    <!-- Financial Summary Cards -->
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px;">
                        <div style="background: #ffffff; border: 1.5px solid #e2e8f0; border-radius: 12px; padding: 18px;">
                            <div style="font-size: 12px; font-weight: 700; color: #64748b; text-transform: uppercase;">Total Invoiced</div>
                            <div style="font-size: 22px; font-weight: 900; color: #0f172a; margin-top: 4px;">৳<?php echo number_format($fee_stats['total_invoiced'], 2); ?></div>
                            <div style="font-size: 12px; color: #94a3b8; margin-top: 2px;">Assigned fee schedules</div>
                        </div>
                        <div style="background: #ffffff; border: 1.5px solid #bbf7d0; border-radius: 12px; padding: 18px; background: #f0fdf4;">
                            <div style="font-size: 12px; font-weight: 700; color: #166534; text-transform: uppercase;">Total Collected / Paid</div>
                            <div style="font-size: 22px; font-weight: 900; color: #16a34a; margin-top: 4px;">৳<?php echo number_format($fee_stats['total_paid'], 2); ?></div>
                            <div style="font-size: 12px; color: #15803d; margin-top: 2px;">Cleared & recorded payments</div>
                        </div>
                        <div style="background: #ffffff; border: 1.5px solid #fecaca; border-radius: 12px; padding: 18px; background: #fef2f2;">
                            <div style="font-size: 12px; font-weight: 700; color: #991b1b; text-transform: uppercase;">Total Outstanding Due</div>
                            <div style="font-size: 22px; font-weight: 900; color: #dc2626; margin-top: 4px;">৳<?php echo number_format($fee_stats['total_due'], 2); ?></div>
                            <div style="font-size: 12px; color: #b91c1c; margin-top: 2px;">Pending student balance</div>
                        </div>
                        <div style="background: #ffffff; border: 1.5px solid #e2e8f0; border-radius: 12px; padding: 18px;">
                            <div style="font-size: 12px; font-weight: 700; color: #64748b; text-transform: uppercase;">Discounts & Fines</div>
                            <div style="font-size: 17px; font-weight: 800; color: #334155; margin-top: 4px;">
                                -৳<?php echo number_format($fee_stats['total_discount'], 2); ?> / +৳<?php echo number_format($fee_stats['total_fine'], 2); ?>
                            </div>
                            <div style="font-size: 12px; color: #94a3b8; margin-top: 2px;">Waiver / Late fees</div>
                        </div>
                    </div>

                    <!-- Invoices Table Card -->
                    <div class="info-card">
                        <div class="info-card-header" style="justify-content: space-between; flex-wrap: wrap;">
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div class="card-icon" style="background: #eff6ff; color: #2563eb;">
                                    <i class="fa-solid fa-file-invoice"></i>
                                </div>
                                <h3>Student Invoices & Dues List</h3>
                            </div>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <a href="<?php echo site_url('institution/accounting_fees_invoice?q=' . urlencode($student->roll_no ?: $student->first_name)); ?>" target="_blank" class="btn-action-view" style="display: inline-flex; align-items: center; gap: 6px; padding: 6px 14px; background: #2563eb; color: #ffffff; border-radius: 8px; font-size: 12.5px; font-weight: 700; text-decoration: none;">
                                    <i class="fa-solid fa-plus-circle"></i> Create / Manage Invoices
                                </a>
                            </div>
                        </div>

                        <?php if (!empty($invoices)): ?>
                            <div style="overflow-x: auto;">
                                <table class="std-data-table">
                                    <thead>
                                        <tr>
                                            <th>Invoice #</th>
                                            <th>Fee Title / Type</th>
                                            <th>Amount</th>
                                            <th>Paid</th>
                                            <th>Due Amount</th>
                                            <th>Due Date</th>
                                            <th>Status</th>
                                            <th style="text-align: right;">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($invoices as $inv): ?>
                                            <tr>
                                                <td>
                                                    <span style="font-family: monospace; font-weight: 800; color: #2563eb; background: #eff6ff; padding: 3px 8px; border-radius: 6px;">
                                                        <?php echo htmlspecialchars((string)($inv->invoice_no ?? '')); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <div style="font-weight: 700; color: #0f172a;"><?php echo htmlspecialchars($inv->title ?: ($inv->fee_type_name ?? 'Tuition Fee')); ?></div>
                                                    <?php if (!empty($inv->fee_type_name)): ?>
                                                        <div style="font-size: 12px; color: #64748b;"><?php echo htmlspecialchars((string)($inv->fee_type_name ?? '')); ?></div>
                                                    <?php endif; ?>
                                                </td>
                                                <td style="font-weight: 800; color: #0f172a;">
                                                    ৳<?php echo number_format(floatval($inv->amount ?? 0), 2); ?>
                                                    <?php if (floatval($inv->fine) > 0): ?>
                                                        <span style="font-size: 11px; color: #dc2626;" title="Fine: ৳<?php echo number_format(floatval($inv->fine ?? 0), 2); ?>">(+৳<?php echo number_format(floatval($inv->fine ?? 0), 2); ?>)</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td style="font-weight: 800; color: #16a34a;">
                                                    ৳<?php echo number_format(floatval($inv->paid_amount ?? 0), 2); ?>
                                                </td>
                                                <td>
                                                    <?php if (floatval($inv->due_amount) > 0): ?>
                                                        <strong style="color: #dc2626; font-size: 14px;">৳<?php echo number_format(floatval($inv->due_amount ?? 0), 2); ?></strong>
                                                    <?php else: ?>
                                                        <span style="color: #16a34a; font-weight: 700;"><i class="fa-solid fa-check"></i> ৳0.00</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td style="color: #64748b; font-size: 13px;">
                                                    <?php echo !empty($inv->due_date) ? date('d M, Y', strtotime($inv->due_date)) : '-'; ?>
                                                </td>
                                                <td>
                                                    <?php if ($inv->status === 'paid'): ?>
                                                        <span class="badge-status-pill badge-paid"><i class="fa-solid fa-check-circle"></i> Paid</span>
                                                    <?php elseif ($inv->status === 'partially_paid'): ?>
                                                        <span class="badge-status-pill badge-partially"><i class="fa-solid fa-clock"></i> Partially Paid</span>
                                                    <?php else: ?>
                                                        <span class="badge-status-pill badge-unpaid"><i class="fa-solid fa-circle-exclamation"></i> Unpaid</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td style="text-align: right; white-space: nowrap;">
                                                    <a href="<?php echo site_url('institution/accounting_invoice_print/' . $inv->id); ?>" target="_blank" style="display: inline-flex; align-items: center; gap: 4px; padding: 4px 10px; background: #ffffff; border: 1.5px solid #bfdbfe; color: #1e40af; border-radius: 6px; font-size: 12px; font-weight: 700; text-decoration: none; margin-right: 4px;">
                                                        <i class="fa-solid fa-print"></i> Voucher
                                                    </a>
                                                    <a href="<?php echo site_url('institution/accounting_fees_invoice?q=' . urlencode((string)($inv->invoice_no ?? ''))); ?>" target="_blank" style="display: inline-flex; align-items: center; gap: 4px; padding: 4px 10px; background: #f1f5f9; border: 1px solid #cbd5e1; color: #334155; border-radius: 6px; font-size: 12px; font-weight: 700; text-decoration: none;">
                                                        <i class="fa-solid fa-receipt"></i> Details
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div style="text-align: center; padding: 40px 20px; color: #94a3b8;">
                                <i class="fa-solid fa-receipt" style="font-size: 40px; margin-bottom: 12px; opacity: 0.5;"></i>
                                <h4 style="font-size: 15px; font-weight: 700; color: #64748b; margin-bottom: 6px;">No Invoices Found</h4>
                                <p style="font-size: 13px; margin-bottom: 16px;">This student does not have any fees invoice records yet.</p>
                                <a href="<?php echo site_url('institution/accounting_fees_invoice'); ?>" class="btn-action-view" style="display: inline-flex; align-items: center; gap: 6px; padding: 7px 16px; background: #2563eb; color: #ffffff; border-radius: 8px; font-size: 13px; font-weight: 700; text-decoration: none;">
                                    <i class="fa-solid fa-plus"></i> Generate First Invoice
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Offline Submitted Payments -->
                    <?php if (!empty($offline_payments)): ?>
                        <div class="info-card">
                            <div class="info-card-header">
                                <div class="card-icon" style="background: #ecfdf5; color: #059669;">
                                    <i class="fa-solid fa-money-bill-transfer"></i>
                                </div>
                                <h3>Offline / Bank Payment Submissions</h3>
                            </div>
                            <div style="overflow-x: auto;">
                                <table class="std-data-table">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Payment Gateway / Type</th>
                                            <th>Transaction Ref #</th>
                                            <th>Bank Branch</th>
                                            <th>Amount</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($offline_payments as $op): ?>
                                            <tr>
                                                <td><?php echo date('d M, Y', strtotime($op->payment_date)); ?></td>
                                                <td><strong><?php echo htmlspecialchars($op->payment_type_name ?: 'Bank Slip'); ?></strong></td>
                                                <td><code><?php echo htmlspecialchars($op->transaction_reference ?: '-'); ?></code></td>
                                                <td><?php echo htmlspecialchars($op->bank_branch ?: '-'); ?></td>
                                                <td><strong style="color: #059669;">৳<?php echo number_format(floatval($op->amount ?? 0), 2); ?></strong></td>
                                                <td>
                                                    <span class="badge-status-pill <?php echo ($op->status === 'approved') ? 'badge-paid' : (($op->status === 'pending') ? 'badge-partially' : 'badge-unpaid'); ?>">
                                                        <?php echo ucfirst((string)($op->status ?? '')); ?>
                                                    </span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    <?php endif; ?>

                </div><!-- End #tab-finance -->

                <!-- TAB 3: ATTENDANCE LOGS -->
                <div id="tab-attendance" class="tab-panel-section">
                    
                    <!-- Attendance Metrics -->
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; margin-bottom: 24px;">
                        <div style="background: #ffffff; border: 1.5px solid #e2e8f0; border-radius: 12px; padding: 18px;">
                            <div style="font-size: 12px; font-weight: 700; color: #64748b; text-transform: uppercase;">Total Working Days</div>
                            <div style="font-size: 24px; font-weight: 900; color: #0f172a; margin-top: 4px;"><?php echo $att_stats['total']; ?> Days</div>
                            <div style="font-size: 12px; color: #94a3b8; margin-top: 2px;">Recorded attendance</div>
                        </div>
                        <div style="background: #ffffff; border: 1.5px solid #bbf7d0; border-radius: 12px; padding: 18px; background: #f0fdf4;">
                            <div style="font-size: 12px; font-weight: 700; color: #166534; text-transform: uppercase;">Present Days</div>
                            <div style="font-size: 24px; font-weight: 900; color: #16a34a; margin-top: 4px;"><?php echo $att_stats['present']; ?> Days</div>
                            <div style="font-size: 12px; color: #15803d; margin-top: 2px;">On-time classroom attendance</div>
                        </div>
                        <div style="background: #ffffff; border: 1.5px solid #fecaca; border-radius: 12px; padding: 18px; background: #fef2f2;">
                            <div style="font-size: 12px; font-weight: 700; color: #991b1b; text-transform: uppercase;">Absent Days</div>
                            <div style="font-size: 24px; font-weight: 900; color: #dc2626; margin-top: 4px;"><?php echo $att_stats['absent']; ?> Days</div>
                            <div style="font-size: 12px; color: #b91c1c; margin-top: 2px;">Unexcused / total absents</div>
                        </div>
                        <div style="background: #ffffff; border: 1.5px solid #fde68a; border-radius: 12px; padding: 18px; background: #fffbeb;">
                            <div style="font-size: 12px; font-weight: 700; color: #b45309; text-transform: uppercase;">Late / Half-Day</div>
                            <div style="font-size: 24px; font-weight: 900; color: #d97706; margin-top: 4px;"><?php echo $att_stats['late'] + $att_stats['half_day']; ?> Days</div>
                            <div style="font-size: 12px; color: #b45309; margin-top: 2px;">Late: <?php echo $att_stats['late']; ?> | Half-day: <?php echo $att_stats['half_day']; ?></div>
                        </div>
                        <div style="background: #ffffff; border: 1.5px solid #bfdbfe; border-radius: 12px; padding: 18px; background: #eff6ff;">
                            <div style="font-size: 12px; font-weight: 700; color: #1e40af; text-transform: uppercase;">Overall Presence</div>
                            <div style="font-size: 24px; font-weight: 900; color: #2563eb; margin-top: 4px;"><?php echo $att_stats['rate']; ?>%</div>
                            <div style="font-size: 12px; color: #1d4ed8; margin-top: 2px;">Calculated attendance ratio</div>
                        </div>
                    </div>

                    <!-- Attendance Table Card -->
                    <div class="info-card">
                        <div class="info-card-header" style="justify-content: space-between; flex-wrap: wrap;">
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div class="card-icon" style="background: #f0fdf4; color: #16a34a;">
                                    <i class="fa-solid fa-clipboard-check"></i>
                                </div>
                                <h3>Attendance History Log (Recent 100 Entries)</h3>
                            </div>
                            <div>
                                <a href="<?php echo site_url('institution/attendance_student?class_id=' . ($student->class_id ?? '')); ?>" target="_blank" style="display: inline-flex; align-items: center; gap: 6px; padding: 6px 14px; background: #16a34a; color: #ffffff; border-radius: 8px; font-size: 12.5px; font-weight: 700; text-decoration: none;">
                                    <i class="fa-solid fa-calendar-plus"></i> Take / Edit Attendance
                                </a>
                            </div>
                        </div>

                        <?php if (!empty($attendance_list)): ?>
                            <div style="overflow-x: auto;">
                                <table class="std-data-table">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Day</th>
                                            <th>Status</th>
                                            <th>Check-In Time</th>
                                            <th>Check-Out Time</th>
                                            <th>Remarks / Reason</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($attendance_list as $row): ?>
                                            <tr>
                                                <td style="font-weight: 800; color: #0f172a;">
                                                    <?php echo date('d M, Y', strtotime($row->attendance_date)); ?>
                                                </td>
                                                <td style="color: #64748b; font-weight: 600;">
                                                    <?php echo date('l', strtotime($row->attendance_date)); ?>
                                                </td>
                                                <td>
                                                    <?php if ($row->status === 'present'): ?>
                                                        <span class="badge-status-pill badge-present"><i class="fa-solid fa-check"></i> Present</span>
                                                    <?php elseif ($row->status === 'absent'): ?>
                                                        <span class="badge-status-pill badge-absent"><i class="fa-solid fa-xmark"></i> Absent</span>
                                                    <?php elseif ($row->status === 'late'): ?>
                                                        <span class="badge-status-pill badge-late"><i class="fa-solid fa-clock"></i> Late</span>
                                                    <?php elseif ($row->status === 'half_day'): ?>
                                                        <span class="badge-status-pill badge-half_day"><i class="fa-solid fa-hourglass-half"></i> Half Day</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td style="color: #475569; font-family: monospace;">
                                                    <?php echo !empty($row->in_time) ? date('h:i A', strtotime($row->in_time)) : '-'; ?>
                                                </td>
                                                <td style="color: #475569; font-family: monospace;">
                                                    <?php echo !empty($row->out_time) ? date('h:i A', strtotime($row->out_time)) : '-'; ?>
                                                </td>
                                                <td style="color: #64748b; font-size: 13px;">
                                                    <?php echo htmlspecialchars($row->remarks ?: '-'); ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div style="text-align: center; padding: 40px 20px; color: #94a3b8;">
                                <i class="fa-solid fa-calendar-xmark" style="font-size: 40px; margin-bottom: 12px; opacity: 0.5;"></i>
                                <h4 style="font-size: 15px; font-weight: 700; color: #64748b; margin-bottom: 6px;">No Attendance Records Yet</h4>
                                <p style="font-size: 13px; margin-bottom: 16px;">Daily attendance has not been registered for this student yet.</p>
                                <a href="<?php echo site_url('institution/attendance_student?class_id=' . ($student->class_id ?? '')); ?>" class="btn-action-view" style="display: inline-flex; align-items: center; gap: 6px; padding: 7px 16px; background: #16a34a; color: #ffffff; border-radius: 8px; font-size: 13px; font-weight: 700; text-decoration: none;">
                                    <i class="fa-solid fa-calendar-check"></i> Register Daily Attendance
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>

                </div><!-- End #tab-attendance -->

                <!-- TAB 4: EXAMS & RESULTS -->
                <div id="tab-results" class="tab-panel-section">

                    <!-- Offline / Term Examination Marks -->
                    <div class="info-card">
                        <div class="info-card-header" style="justify-content: space-between; flex-wrap: wrap;">
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div class="card-icon" style="background: #faf5ff; color: #9333ea;">
                                    <i class="fa-solid fa-graduation-cap"></i>
                                </div>
                                <h3>School Exam Marks & Grades</h3>
                            </div>
                            <div>
                                <a href="<?php echo site_url('institution/exam_marks?class_id=' . ($student->class_id ?? '')); ?>" target="_blank" style="display: inline-flex; align-items: center; gap: 6px; padding: 6px 14px; background: #9333ea; color: #ffffff; border-radius: 8px; font-size: 12.5px; font-weight: 700; text-decoration: none;">
                                    <i class="fa-solid fa-pen-nib"></i> Enter / Edit Marks
                                </a>
                            </div>
                        </div>

                        <?php if (!empty($exam_marks)): ?>
                            <div style="overflow-x: auto;">
                                <table class="std-data-table">
                                    <thead>
                                        <tr>
                                            <th>Exam Name</th>
                                            <th>Subject</th>
                                            <th>Subject Code</th>
                                            <th>Obtained Marks</th>
                                            <th>Letter Grade</th>
                                            <th>Grade Point (GPA)</th>
                                            <th>Remarks</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($exam_marks as $m): ?>
                                            <tr>
                                                <td style="font-weight: 800; color: #0f172a;">
                                                    <?php echo htmlspecialchars($m->exam_name ?: 'Term Examination'); ?>
                                                </td>
                                                <td>
                                                    <strong><?php echo htmlspecialchars($m->subject_name ?: 'General Subject'); ?></strong>
                                                </td>
                                                <td style="font-family: monospace; color: #64748b;">
                                                    <?php echo htmlspecialchars($m->subject_code ?: '-'); ?>
                                                </td>
                                                <td>
                                                    <span style="font-size: 15px; font-weight: 900; color: #2563eb;">
                                                        <?php echo number_format(floatval($m->obtained_marks ?? 0), 2); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <span style="display: inline-block; padding: 3px 10px; border-radius: 6px; font-weight: 800; background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0;">
                                                        <?php echo htmlspecialchars($m->grade ?: 'A'); ?>
                                                    </span>
                                                </td>
                                                <td style="font-weight: 800; color: #0f172a;">
                                                    <?php echo number_format(floatval($m->gpa ?? 0), 2); ?>
                                                </td>
                                                <td style="color: #64748b; font-size: 13px;">
                                                    <?php echo htmlspecialchars($m->remarks ?: '-'); ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div style="text-align: center; padding: 40px 20px; color: #94a3b8;">
                                <i class="fa-solid fa-award" style="font-size: 40px; margin-bottom: 12px; opacity: 0.5;"></i>
                                <h4 style="font-size: 15px; font-weight: 700; color: #64748b; margin-bottom: 6px;">No Exam Marks Recorded</h4>
                                <p style="font-size: 13px; margin-bottom: 16px;">Marks for institutional term examinations have not been entered yet.</p>
                                <a href="<?php echo site_url('institution/exam_marks?class_id=' . ($student->class_id ?? '')); ?>" class="btn-action-view" style="display: inline-flex; align-items: center; gap: 6px; padding: 7px 16px; background: #9333ea; color: #ffffff; border-radius: 8px; font-size: 13px; font-weight: 700; text-decoration: none;">
                                    <i class="fa-solid fa-plus"></i> Input Exam Marks
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Online Exam Assessment Results -->
                    <?php if (!empty($online_results)): ?>
                        <div class="info-card">
                            <div class="info-card-header">
                                <div class="card-icon" style="background: #eff6ff; color: #2563eb;">
                                    <i class="fa-solid fa-laptop-code"></i>
                                </div>
                                <h3>Online Quiz & Digital Exam Results</h3>
                            </div>
                            <div style="overflow-x: auto;">
                                <table class="std-data-table">
                                    <thead>
                                        <tr>
                                            <th>Online Exam Title</th>
                                            <th>Total Questions</th>
                                            <th>Correct</th>
                                            <th>Wrong</th>
                                            <th>Total Marks</th>
                                            <th>Obtained</th>
                                            <th>Percentage</th>
                                            <th>Position</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($online_results as $res): ?>
                                            <tr>
                                                <td style="font-weight: 800; color: #0f172a;"><?php echo htmlspecialchars($res->exam_title ?: 'Online Quiz'); ?></td>
                                                <td><?php echo $res->total_questions; ?></td>
                                                <td style="color: #16a34a; font-weight: 700;"><?php echo $res->correct_answers; ?></td>
                                                <td style="color: #dc2626; font-weight: 700;"><?php echo $res->wrong_answers; ?></td>
                                                <td><?php echo number_format(floatval($res->total_marks ?? 0), 2); ?></td>
                                                <td style="font-weight: 900; color: #2563eb;"><?php echo number_format(floatval($res->obtained_marks ?? 0), 2); ?></td>
                                                <td style="font-weight: 800;"><?php echo number_format(floatval($res->percentage ?? 0), 1); ?>%</td>
                                                <td>
                                                    <span style="font-weight: 800; background: #fef3c7; color: #b45309; padding: 2px 8px; border-radius: 6px;">
                                                        #<?php echo $res->position ?: '1'; ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="badge-status-pill <?php echo ($res->result_status === 'Passed') ? 'badge-present' : 'badge-absent'; ?>">
                                                        <?php echo htmlspecialchars((string)($res->result_status ?? '')); ?>
                                                    </span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    <?php endif; ?>

                </div><!-- End #tab-results -->

            </div>
        </main>
        <?php $this->load->view('institution/includes/footer'); ?>
    </div>

    <!-- Client-Side Tab Controller Script -->
    <script>
        function switchStudentTab(tabName) {
            // Remove active from all tabs
            var tabBtns = document.querySelectorAll('.student-tab-bar .tab-btn');
            tabBtns.forEach(function(btn) {
                btn.classList.remove('active');
            });

            // Hide all tab sections
            var sections = document.querySelectorAll('.tab-panel-section');
            sections.forEach(function(sec) {
                sec.classList.remove('active');
            });

            // Activate chosen tab button
            var activeIndex = (tabName === 'overview') ? 0 : ((tabName === 'finance') ? 1 : ((tabName === 'attendance') ? 2 : 3));
            if (tabBtns[activeIndex]) {
                tabBtns[activeIndex].classList.add('active');
            }

            // Show chosen panel
            var activePanel = document.getElementById('tab-' + tabName);
            if (activePanel) {
                activePanel.classList.add('active');
            }
        }
    </script>

</body>
</html>
