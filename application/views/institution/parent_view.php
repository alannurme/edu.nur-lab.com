<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Parent Details: ' . ($parent->father_name ?: ($parent->guardian_name ?: 'Parent Profile')), 'institution' => $institution)); ?>
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            --accent-color: #f59e0b;
            --bg-body: #f8fafc;
            --card-bg: #ffffff;
            --border-soft: #e2e8f0;
            --text-dark: #0f172a;
            --text-muted: #64748b;
            --shadow-card: 0 4px 20px -2px rgba(0, 0, 0, 0.05);
            --shadow-hover: 0 10px 25px -5px rgba(0, 0, 0, 0.08);
        }

        body {
            background-color: var(--bg-body);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            color: var(--text-dark);
        }

        .parent-profile-wrapper {
            padding: 30px 20px 60px;
            max-width: 1400px;
            margin: 0 auto;
        }

        /* Top Action Bar */
        .profile-action-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 24px;
        }

        .btn-header-action {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px;
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .btn-header-back {
            background: #ffffff;
            color: #475569;
            border: 1px solid var(--border-soft);
            box-shadow: 0 2px 5px rgba(0,0,0,0.03);
        }
        .btn-header-back:hover {
            background: #f1f5f9;
            color: #0f172a;
            transform: translateY(-1px);
        }

        .btn-header-edit {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #ffffff;
            border: none;
            box-shadow: 0 4px 14px rgba(245, 158, 11, 0.25);
        }
        .btn-header-edit:hover {
            transform: translateY(-1.5px);
            box-shadow: 0 6px 18px rgba(245, 158, 11, 0.35);
            color: #ffffff;
        }

        /* Hero Banner Card */
        .parent-hero-card {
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

        .parent-hero-info {
            flex: 1;
            min-width: 0;
        }

        .parent-hero-title {
            font-size: 26px;
            font-weight: 800;
            color: #0f172a;
            margin: 0 0 6px 0;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .parent-hero-meta {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 12px;
        }

        .meta-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12.5px;
            font-weight: 700;
            background: #f8fafc;
            border: 1px solid var(--border-soft);
            color: #334155;
        }

        .pill-code {
            background: #eff6ff;
            border-color: #bfdbfe;
            color: #1d4ed8;
        }

        .pill-username {
            background: #f5f3ff;
            border-color: #ddd6fe;
            color: #6d28d9;
            font-family: monospace;
        }

        .pill-status.active {
            background: #ecfdf5;
            border-color: #a7f3d0;
            color: #059669;
        }

        .pill-status.deactivated {
            background: #fef2f2;
            border-color: #fecaca;
            color: #dc2626;
        }

        /* Passport Photo Widget on Top Right */
        .parent-hero-passport-box {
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

        .parent-passport-photo {
            width: 140px;
            height: 175px;
            border-radius: 8px;
            object-fit: cover;
            border: 3px solid #ffffff;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
            background: #f1f5f9;
            display: block;
        }

        .parent-passport-placeholder {
            width: 140px;
            height: 175px;
            border-radius: 8px;
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            color: #ffffff;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            font-size: 38px;
            font-weight: 800;
            box-shadow: 0 8px 20px rgba(59, 130, 246, 0.25);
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

        /* KPI Metric Ribbon */
        .metric-ribbon {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 18px;
            margin-bottom: 24px;
        }

        .metric-card {
            background: #ffffff;
            border: 1px solid var(--border-soft);
            border-radius: 14px;
            padding: 18px 20px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: var(--shadow-card);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .metric-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-hover);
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
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 2px;
        }

        .metric-number {
            font-size: 20px;
            font-weight: 800;
            color: var(--text-dark);
            line-height: 1.2;
        }

        .metric-sub {
            font-size: 11.5px;
            color: var(--text-muted);
            margin-top: 2px;
        }

        /* Main Content Layout */
        .profile-grid-layout {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 24px;
        }

        @media (max-width: 1024px) {
            .profile-grid-layout {
                grid-template-columns: 1fr;
            }
        }

        /* Detail Card Styling */
        .info-card {
            background: #ffffff;
            border: 1px solid var(--border-soft);
            border-radius: 16px;
            padding: 22px 24px;
            margin-bottom: 22px;
            box-shadow: var(--shadow-card);
        }

        .info-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
            padding-bottom: 14px;
            border-bottom: 1.5px dashed var(--border-soft);
        }

        .info-card-header-left {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .info-card-header-left h3 {
            font-size: 16px;
            font-weight: 800;
            color: var(--text-dark);
            margin: 0;
        }

        .card-icon {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
        }

        .detail-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        @media (max-width: 640px) {
            .detail-grid-2 {
                grid-template-columns: 1fr;
            }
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
            font-size: 11px;
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .detail-value {
            font-size: 14px;
            font-weight: 700;
            color: var(--text-dark);
            word-break: break-word;
        }

        /* Linked Children Cards */
        .child-card-item {
            background: #ffffff;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            padding: 16px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 12px;
            transition: all 0.2s ease;
        }
        .child-card-item:hover {
            border-color: #93c5fd;
            box-shadow: 0 4px 14px rgba(59, 130, 246, 0.08);
            transform: translateY(-1.5px);
        }

        .child-avatar-mini {
            width: 48px;
            height: 58px;
            border-radius: 6px;
            object-fit: cover;
            border: 2px solid #ffffff;
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
            background: #f1f5f9;
        }

        .child-placeholder-mini {
            width: 48px;
            height: 58px;
            border-radius: 6px;
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            font-weight: 800;
            box-shadow: 0 3px 8px rgba(245, 158, 11, 0.2);
        }

        /* Invoice Table */
        .fee-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        .fee-table th {
            background: #f8fafc;
            color: #64748b;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 11px;
            letter-spacing: 0.5px;
            padding: 10px 14px;
            border-bottom: 1px solid var(--border-soft);
            text-align: left;
        }

        .fee-table td {
            padding: 12px 14px;
            border-bottom: 1px solid #f1f5f9;
            color: var(--text-dark);
            vertical-align: middle;
        }

        .fee-table tr:hover td {
            background: #f8fafc;
        }
    </style>
</head>
<body class="theme-light">
    <div class="admin-wrapper">
        <?php $this->load->view('institution/includes/sidebar'); ?>
        <div class="main-content">
            <?php $this->load->view('institution/includes/header'); ?>

            <div class="parent-profile-wrapper">
                
                <!-- Action Navigation Top Bar -->
                <div class="profile-action-bar">
                    <div>
                        <h1 style="font-size: 22px; font-weight: 800; color: #0f172a; margin: 0 0 4px 0;">Parent / Guardian Profile</h1>
                        <p style="font-size: 13px; color: #64748b; margin: 0;">Comprehensive parent overview, linked children, and contact registry</p>
                    </div>
                    <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                        <a href="<?php echo site_url('institution/parents_list'); ?>" class="btn-header-action btn-header-back">
                            <i class="fa-solid fa-arrow-left"></i> Back to Parents List
                        </a>
                        <a href="<?php echo site_url('institution/parent_edit/' . $parent->id); ?>" class="btn-header-action btn-header-edit">
                            <i class="fa-solid fa-pen-to-square"></i> Edit Parent Details
                        </a>
                        <a href="<?php echo site_url('institution/parent_add'); ?>" class="btn-header-action" style="background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe;">
                            <i class="fa-solid fa-user-plus"></i> Add New Parent
                        </a>
                    </div>
                </div>

                <!-- Hero Profile Card with Passport Size Photo (Top-Right) -->
                <div class="parent-hero-card">
                    <div class="parent-hero-info">
                        <h2 class="parent-hero-title">
                            <span><?php echo htmlspecialchars($parent->guardian_name ?: ($parent->father_name ?: 'Parent Record')); ?></span>
                        </h2>
                        
                        <div style="font-size: 14px; font-weight: 600; color: #475569; margin-bottom: 6px;">
                            <span>Relation: </span>
                            <strong style="color: #0f172a;"><?php echo htmlspecialchars($parent->guardian_relation ?: 'Guardian'); ?></strong>
                        </div>

                        <div class="parent-hero-meta">
                            <span class="meta-pill pill-code">
                                <i class="fa-solid fa-id-card"></i> Code: <?php echo htmlspecialchars($parent->parent_code ?: ('PRNT-' . $parent->id)); ?>
                            </span>
                            <span class="meta-pill pill-username">
                                <i class="fa-solid fa-user-shield"></i> User: <?php echo htmlspecialchars($parent->username ?: 'No Login'); ?>
                            </span>
                            <span class="meta-pill pill-status <?php echo ($parent->login_status === 'deactivated') ? 'deactivated' : 'active'; ?>">
                                <i class="fa-solid fa-circle-check"></i> <?php echo ($parent->login_status === 'deactivated') ? 'Portal Deactivated' : 'Active Account'; ?>
                            </span>
                            <span class="meta-pill" style="background: #fffbeb; border-color: #fde68a; color: #b45309;">
                                <i class="fa-solid fa-children"></i> <?php echo count($children); ?> Linked <?php echo (count($children) === 1) ? 'Student' : 'Students'; ?>
                            </span>
                        </div>
                    </div>

                    <!-- Passport Size Photo (Top-Right) -->
                    <div class="parent-hero-passport-box">
                        <?php 
                        $photo_src = null;
                        if (!empty($parent->guardian_photo) && file_exists(FCPATH . $parent->guardian_photo)) {
                            $photo_src = base_url($parent->guardian_photo);
                        } elseif (!empty($parent->father_photo) && file_exists(FCPATH . $parent->father_photo)) {
                            $photo_src = base_url($parent->father_photo);
                        } elseif (!empty($parent->mother_photo) && file_exists(FCPATH . $parent->mother_photo)) {
                            $photo_src = base_url($parent->mother_photo);
                        }
                        ?>

                        <?php if ($photo_src): ?>
                            <img src="<?php echo $photo_src; ?>" alt="Parent Photo" class="parent-passport-photo">
                        <?php else: ?>
                            <div class="parent-passport-placeholder">
                                <span><?php echo strtoupper(substr($parent->guardian_name ?: ($parent->father_name ?: 'P'), 0, 1)); ?></span>
                                <span style="font-size: 11px; font-weight: 600; opacity: 0.85; margin-top: 4px;">NO PHOTO</span>
                            </div>
                        <?php endif; ?>
                        
                        <div class="passport-photo-tag">
                            <i class="fa-solid fa-id-badge" style="color: #3b82f6;"></i> Passport Photo
                        </div>
                    </div>
                </div>

                <!-- KPI Metric Ribbon -->
                <div class="metric-ribbon">
                    <div class="metric-card">
                        <div class="metric-icon-box" style="background: #eff6ff; color: #2563eb;">
                            <i class="fa-solid fa-graduation-cap"></i>
                        </div>
                        <div class="metric-info">
                            <span class="metric-title">Enrolled Children</span>
                            <span class="metric-number"><?php echo count($children); ?></span>
                            <span class="metric-sub">Active institution students</span>
                        </div>
                    </div>

                    <div class="metric-card">
                        <div class="metric-icon-box" style="background: #ecfdf5; color: #059669;">
                            <i class="fa-solid fa-circle-check"></i>
                        </div>
                        <div class="metric-info">
                            <span class="metric-title">Total Fees Paid</span>
                            <span class="metric-number" style="color: #059669;">৳<?php echo number_format($fee_summary['total_paid'], 2); ?></span>
                            <span class="metric-sub">Cleared invoice collections</span>
                        </div>
                    </div>

                    <div class="metric-card">
                        <div class="metric-icon-box" style="background: <?php echo ($fee_summary['total_due'] > 0) ? '#fef2f2' : '#ecfdf5'; ?>; color: <?php echo ($fee_summary['total_due'] > 0) ? '#dc2626' : '#059669'; ?>;">
                            <i class="fa-solid fa-file-invoice-dollar"></i>
                        </div>
                        <div class="metric-info">
                            <span class="metric-title">Total Pending Due</span>
                            <span class="metric-number" style="color: <?php echo ($fee_summary['total_due'] > 0) ? '#dc2626' : '#059669'; ?>;">
                                ৳<?php echo number_format($fee_summary['total_due'], 2); ?>
                            </span>
                            <span class="metric-sub"><?php echo ($fee_summary['total_due'] > 0) ? 'Action required' : 'All dues clear'; ?></span>
                        </div>
                    </div>

                    <div class="metric-card">
                        <div class="metric-icon-box" style="background: #fdf2f8; color: #db2777;">
                            <i class="fa-solid fa-phone"></i>
                        </div>
                        <div class="metric-info">
                            <span class="metric-title">Primary Contact</span>
                            <span class="metric-number" style="font-size: 16px;"><?php echo htmlspecialchars($parent->guardian_phone ?: ($parent->father_phone ?: 'None')); ?></span>
                            <span class="metric-sub">Call or SMS alert mobile</span>
                        </div>
                    </div>
                </div>

                <!-- Main Content Grid -->
                <div class="profile-grid-layout">
                    
                    <!-- Left Column: Detailed Parent & Family Breakdown -->
                    <div>
                        
                        <!-- Guardian & Personal Information Card -->
                        <div class="info-card">
                            <div class="info-card-header">
                                <div class="info-card-header-left">
                                    <div class="card-icon" style="background: #eff6ff; color: #2563eb;">
                                        <i class="fa-solid fa-user-tie"></i>
                                    </div>
                                    <h3>Guardian Information & Profession</h3>
                                </div>
                            </div>
                            <div class="detail-grid-2">
                                <div class="detail-item">
                                    <span class="detail-label">Guardian Full Name</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($parent->guardian_name ?: '-'); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Relation to Student</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($parent->guardian_relation ?: '-'); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Guardian Mobile No</span>
                                    <span class="detail-value" style="color: #2563eb;"><?php echo htmlspecialchars($parent->guardian_phone ?: '-'); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Guardian Email</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($parent->guardian_email ?: '-'); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Occupation / Profession</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($parent->guardian_occupation ?: '-'); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Monthly / Annual Income</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($parent->guardian_income ?: '-'); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Education Qualification</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($parent->guardian_education ?: '-'); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">City / State</span>
                                    <span class="detail-value"><?php echo htmlspecialchars(trim(($parent->guardian_city ?? '') . ', ' . ($parent->guardian_state ?? '')) ?: '-'); ?></span>
                                </div>
                                <div class="detail-item" style="grid-column: 1 / -1;">
                                    <span class="detail-label">Guardian Full Address</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($parent->guardian_address ?: '-'); ?></span>
                                </div>
                            </div>
                        </div>

                        <!-- Father & Mother Details Card -->
                        <div class="info-card">
                            <div class="info-card-header">
                                <div class="info-card-header-left">
                                    <div class="card-icon" style="background: #f5f3ff; color: #7c3aed;">
                                        <i class="fa-solid fa-people-roof"></i>
                                    </div>
                                    <h3>Parents Particulars (Father & Mother)</h3>
                                </div>
                            </div>
                            <div class="detail-grid-2">
                                <div class="detail-item">
                                    <span class="detail-label">Father Name</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($parent->father_name ?: '-'); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Father Phone No</span>
                                    <span class="detail-value" style="color: #2563eb;"><?php echo htmlspecialchars($parent->father_phone ?: '-'); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Father Occupation</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($parent->father_occupation ?: '-'); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Father NID Number</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($parent->father_nid ?: '-'); ?></span>
                                </div>

                                <div class="detail-item">
                                    <span class="detail-label">Mother Name</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($parent->mother_name ?: '-'); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Mother Phone No</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($parent->mother_phone ?: '-'); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Mother Occupation</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($parent->mother_occupation ?: '-'); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Mother NID Number</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($parent->mother_nid ?: '-'); ?></span>
                                </div>
                            </div>
                        </div>

                        <!-- Emergency Alternative Contact -->
                        <div class="info-card">
                            <div class="info-card-header">
                                <div class="info-card-header-left">
                                    <div class="card-icon" style="background: #fff1f2; color: #f43f5e;">
                                        <i class="fa-solid fa-phone-volume"></i>
                                    </div>
                                    <h3>Emergency Alternative Contact</h3>
                                </div>
                            </div>
                            <div class="detail-grid-2">
                                <div class="detail-item">
                                    <span class="detail-label">Contact Person Name</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($parent->emergency_contact_name ?: '-'); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Relation to Family</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($parent->emergency_contact_relation ?: '-'); ?></span>
                                </div>
                                <div class="detail-item" style="grid-column: 1 / -1;">
                                    <span class="detail-label">Emergency Phone No</span>
                                    <span class="detail-value" style="color: #dc2626; font-size: 15px; font-weight: 800;">
                                        <?php echo htmlspecialchars($parent->emergency_contact_phone ?: '-'); ?>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Recent Invoices for Children -->
                        <?php if (!empty($recent_invoices)): ?>
                            <div class="info-card">
                                <div class="info-card-header">
                                    <div class="info-card-header-left">
                                        <div class="card-icon" style="background: #f0fdf4; color: #16a34a;">
                                            <i class="fa-solid fa-receipt"></i>
                                        </div>
                                        <h3>Recent Invoices & Payment Status</h3>
                                    </div>
                                </div>
                                <div style="overflow-x: auto;">
                                    <table class="fee-table">
                                        <thead>
                                            <tr>
                                                <th>Invoice No</th>
                                                <th>Fee Title</th>
                                                <th>Total</th>
                                                <th>Paid</th>
                                                <th>Due</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($recent_invoices as $inv): 
                                                $tot = floatval($inv->amount ?? 0);
                                                $pd  = floatval($inv->paid_amount ?? 0);
                                                $due = floatval($inv->due_amount ?? max(0, $tot - $pd));
                                            ?>
                                                <tr>
                                                    <td style="font-weight: 700; color: #2563eb;">#<?php echo htmlspecialchars($inv->invoice_number ?? $inv->invoice_no ?? $inv->id); ?></td>
                                                    <td style="font-weight: 600;"><?php echo htmlspecialchars($inv->fee_type_name ?? $inv->title ?? 'Tuition Fee'); ?></td>
                                                    <td>৳<?php echo number_format($tot, 2); ?></td>
                                                    <td style="color: #059669; font-weight: 700;">৳<?php echo number_format($pd, 2); ?></td>
                                                    <td style="color: <?php echo ($due > 0) ? '#dc2626' : '#64748b'; ?>; font-weight: 700;">৳<?php echo number_format($due, 2); ?></td>
                                                    <td>
                                                        <?php if ($due <= 0): ?>
                                                            <span style="background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; padding: 2px 8px; border-radius: 6px; font-size: 11px; font-weight: 700;">PAID</span>
                                                        <?php elseif ($pd > 0): ?>
                                                            <span style="background: #fffbeb; color: #b45309; border: 1px solid #fde68a; padding: 2px 8px; border-radius: 6px; font-size: 11px; font-weight: 700;">PARTIAL</span>
                                                        <?php else: ?>
                                                            <span style="background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; padding: 2px 8px; border-radius: 6px; font-size: 11px; font-weight: 700;">UNPAID</span>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        <?php endif; ?>

                    </div>

                    <!-- Right Column: Enrolled Children & Portal Access -->
                    <div>
                        
                        <!-- Enrolled Children Section -->
                        <div class="info-card">
                            <div class="info-card-header">
                                <div class="info-card-header-left">
                                    <div class="card-icon" style="background: #fffbeb; color: #d97706;">
                                        <i class="fa-solid fa-child-reaching"></i>
                                    </div>
                                    <h3>Enrolled Children (<?php echo count($children); ?>)</h3>
                                </div>
                            </div>

                            <?php if (empty($children)): ?>
                                <div style="text-align: center; padding: 26px 16px; color: #94a3b8;">
                                    <i class="fa-solid fa-user-xmark" style="font-size: 32px; margin-bottom: 8px;"></i>
                                    <p style="font-size: 13px; margin: 0;">No active student currently linked to this parent.</p>
                                </div>
                            <?php else: ?>
                                <div style="display: flex; flex-direction: column;">
                                    <?php foreach ($children as $ch): ?>
                                        <div class="child-card-item">
                                            <div style="display: flex; align-items: center; gap: 14px;">
                                                <?php if (!empty($ch->photo) && file_exists(FCPATH . $ch->photo)): ?>
                                                    <img src="<?php echo base_url($ch->photo); ?>" alt="Child" class="child-avatar-mini">
                                                <?php else: ?>
                                                    <div class="child-placeholder-mini">
                                                        <?php echo strtoupper(substr($ch->first_name ?? 'S', 0, 1)); ?>
                                                    </div>
                                                <?php endif; ?>
                                                <div>
                                                    <div style="font-size: 14.5px; font-weight: 800; color: #0f172a;">
                                                        <?php echo htmlspecialchars(trim(($ch->first_name ?? '') . ' ' . ($ch->last_name ?? ''))); ?>
                                                    </div>
                                                    <div style="font-size: 12px; color: #64748b; margin-top: 3px; display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                                        <span><i class="fa-solid fa-graduation-cap"></i> <?php echo htmlspecialchars($ch->class_name ?: 'Class'); ?><?php echo !empty($ch->section_name) ? ' (' . htmlspecialchars((string)($ch->section_name ?? '')) . ')' : ''; ?></span>
                                                        <span><i class="fa-solid fa-list-ol"></i> Roll: #<?php echo htmlspecialchars($ch->roll_no ?: '-'); ?></span>
                                                    </div>
                                                    <div style="font-size: 11px; color: #2563eb; font-weight: 700; margin-top: 2px;">
                                                        ID: <?php echo htmlspecialchars($ch->register_no ?: ('REG-' . $ch->id)); ?>
                                                    </div>
                                                </div>
                                            </div>

                                            <a href="<?php echo site_url('institution/student_view/' . $ch->id); ?>" class="btn-header-action" style="padding: 7px 12px; font-size: 12px; background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe;" title="View Student Profile">
                                                <i class="fa-solid fa-arrow-up-right-from-square"></i> View Profile
                                            </a>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Parent Portal Access Credentials -->
                        <div class="info-card">
                            <div class="info-card-header">
                                <div class="info-card-header-left">
                                    <div class="card-icon" style="background: #f5f3ff; color: #7c3aed;">
                                        <i class="fa-solid fa-key"></i>
                                    </div>
                                    <h3>Parents Portal Access</h3>
                                </div>
                            </div>
                            <div style="display: flex; flex-direction: column; gap: 12px;">
                                <div class="detail-item">
                                    <span class="detail-label">Login Username</span>
                                    <span class="detail-value" style="color: #6d28d9; font-family: monospace; font-size: 15px;">
                                        <?php echo htmlspecialchars($parent->username ?: 'No username set'); ?>
                                    </span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Current Password</span>
                                    <span class="detail-value" style="font-family: monospace; color: #0f172a; font-size: 14px;">
                                        <?php echo htmlspecialchars($parent->plain_password ?: '********'); ?>
                                    </span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Account Status</span>
                                    <div>
                                        <?php if ($parent->login_status === 'deactivated'): ?>
                                            <span style="background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; padding: 4px 10px; border-radius: 6px; font-size: 12px; font-weight: 700; display: inline-flex; align-items: center; gap: 6px;">
                                                <i class="fa-solid fa-ban"></i> Access Deactivated
                                            </span>
                                            <?php if (!empty($parent->deactivate_reason)): ?>
                                                <div style="font-size: 12px; color: #64748b; margin-top: 6px;">
                                                    <strong>Reason:</strong> <?php echo htmlspecialchars((string)($parent->deactivate_reason ?? '')); ?>
                                                </div>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span style="background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; padding: 4px 10px; border-radius: 6px; font-size: 12px; font-weight: 700; display: inline-flex; align-items: center; gap: 6px;">
                                                <i class="fa-solid fa-circle-check"></i> Active & Allowed Login
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Registered Date</span>
                                    <span class="detail-value"><?php echo !empty($parent->created_at) ? date('d M, Y h:i A', strtotime($parent->created_at)) : '-'; ?></span>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>

            </div>
        </div>
    </div>
</body>
</html>
