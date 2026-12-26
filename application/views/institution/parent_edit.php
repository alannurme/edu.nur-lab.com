<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('institution/includes/head', array('page_title' => 'Edit Parent: ' . ($parent->guardian_name ?: ($parent->father_name ?: 'Parent Details')), 'institution' => $institution)); ?>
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
            color: var(--text-body);
        }

        .edit-page-container {
            padding: 30px 20px 60px;
            max-width: 1300px;
            margin: 0 auto;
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

        .btn-header-action {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 18px;
            border-radius: var(--radius-md);
            font-weight: 700;
            font-size: 13px;
            text-decoration: none;
            transition: all 0.2s;
            cursor: pointer;
        }

        .btn-back-link {
            background: #ffffff;
            color: #334155;
            border: 1px solid var(--border-soft);
            box-shadow: 0 1px 3px rgba(0,0,0,0.03);
        }
        .btn-back-link:hover {
            background: #f1f5f9;
            color: var(--brand-dark);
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
            color: var(--brand-dark);
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 10px;
            border-bottom: 1px dashed var(--border-soft);
            padding-bottom: 12px;
        }

        .section-header i {
            font-size: 16px;
            color: var(--brand-primary);
        }

        .form-grid-3 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }

        .form-grid-2 {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }

        .form-grid-1 {
            display: grid;
            grid-template-columns: 1fr;
            gap: 18px;
        }

        @media (max-width: 900px) {
            .form-grid-3 { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 600px) {
            .form-grid-3, .form-grid-2 { grid-template-columns: 1fr; }
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .form-label {
            font-size: 12.5px;
            font-weight: 700;
            color: var(--text-heading);
        }

        .form-label .req {
            color: #ef4444;
            margin-left: 2px;
        }

        .form-control {
            border: 1px solid var(--border-soft);
            background-color: #f8fafc;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 13.5px;
            color: var(--brand-dark);
            transition: all 0.2s;
            outline: none;
            width: 100%;
            box-sizing: border-box;
        }

        .form-control:focus {
            background-color: #ffffff;
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.12);
        }

        /* Top-Right Passport Photo Widget */
        .guardian-photo-layout {
            display: grid;
            grid-template-columns: 1fr 200px;
            gap: 24px;
            align-items: start;
        }
        @media (max-width: 768px) {
            .guardian-photo-layout {
                grid-template-columns: 1fr;
            }
        }

        .passport-photo-top-widget {
            display: flex;
            flex-direction: column;
            align-items: center;
            background: #f8fafc;
            padding: 14px;
            border-radius: 12px;
            border: 1.5px dashed #cbd5e1;
            text-align: center;
        }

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
            transition: all 0.2s;
        }
        .photo-preview-box:hover {
            border-color: var(--brand-primary);
            box-shadow: 0 6px 16px rgba(245, 158, 11, 0.15);
        }

        .photo-preview-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .passport-badge {
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #64748b;
            margin-top: 8px;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .photo-upload-actions {
            display: flex;
            flex-direction: column;
            gap: 6px;
            width: 100%;
            margin-top: 10px;
        }

        .btn-photo-upload {
            background: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 11.5px;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }
        .btn-photo-upload:hover {
            background: #dbeafe;
        }

        .btn-photo-fm {
            background: #f8fafc;
            color: #475569;
            border: 1px solid var(--border-soft);
            padding: 5px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
        }
        .btn-photo-fm:hover {
            background: #f1f5f9;
        }

        /* Form Footer Buttons */
        .form-actions-footer {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 14px;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid var(--border-soft);
        }

        .btn-submit {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #ffffff;
            border: none;
            padding: 12px 30px;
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

        /* Linked Children Mini List */
        .linked-children-banner {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 10px;
            padding: 14px 18px;
            margin-bottom: 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }

        /* Modal FM */
        .modal {
            display: none;
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(15, 23, 42, 0.6);
            z-index: 9999;
            align-items: center;
            justify-content: center;
        }
        .modal-content {
            background: #ffffff;
            border-radius: 14px;
            width: 90%;
            max-width: 800px;
            max-height: 85vh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.2);
        }
        .modal-header {
            padding: 16px 20px;
            border-bottom: 1px solid var(--border-soft);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .modal-body {
            padding: 20px;
            overflow-y: auto;
            flex: 1;
        }
        .fm-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(110px, 1fr));
            gap: 12px;
        }
        .fm-item {
            border: 1.5px solid var(--border-soft);
            border-radius: 8px;
            padding: 6px;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s;
        }
        .fm-item:hover {
            border-color: var(--brand-primary);
            background: #fffdfa;
        }
        .fm-item img {
            width: 100%;
            height: 90px;
            object-fit: cover;
            border-radius: 6px;
        }
    </style>
</head>
<body class="dashboard-body">
    <div class="admin-wrapper">
        <?php $this->load->view('institution/includes/sidebar'); ?>
        <div class="main-content">
            <?php $this->load->view('institution/includes/header'); ?>

            <div class="edit-page-container">
                
                <!-- Page Header -->
                <div class="page-header-wrap">
                    <div>
                        <h1 class="page-title">
                            <i class="fa-solid fa-user-pen" style="color: var(--brand-primary);"></i>
                            Edit Parent / Guardian Details
                        </h1>
                        <p class="page-subtitle">Update guardian particulars, parent particulars, and contact information</p>
                    </div>
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <a href="<?php echo site_url('institution/parent_view/' . $parent->id); ?>" class="btn-header-action btn-back-link">
                            <i class="fa-solid fa-eye"></i> View Profile
                        </a>
                        <a href="<?php echo site_url('institution/parents_list'); ?>" class="btn-header-action btn-back-link">
                            <i class="fa-solid fa-arrow-left"></i> Back to Parents List
                        </a>
                    </div>
                </div>

                <!-- Linked Students Notice Banner -->
                <?php if (!empty($children)): ?>
                    <div class="linked-children-banner">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <i class="fa-solid fa-circle-info text-blue-600" style="font-size: 18px;"></i>
                            <div>
                                <span style="font-size: 13.5px; font-weight: 700; color: #1e40af;">
                                    This parent is linked to <?php echo count($children); ?> enrolled student(s):
                                </span>
                                <span style="font-size: 13px; color: #3b82f6; margin-left: 6px;">
                                    <?php 
                                    $names = array_map(function($c) {
                                        return trim($c->first_name . ' ' . $c->last_name) . (!empty($c->roll_no) ? ' (Roll: ' . $c->roll_no . ')' : '');
                                    }, $children);
                                    echo htmlspecialchars(implode(', ', $names));
                                    ?>
                                </span>
                            </div>
                        </div>
                        <span style="font-size: 11.5px; font-weight: 600; color: #2563eb; background: #ffffff; padding: 4px 10px; border-radius: 20px; border: 1px solid #bfdbfe;">
                            Auto-sync enabled with student profiles
                        </span>
                    </div>
                <?php endif; ?>

                <!-- Form Card -->
                <div class="form-card">
                    <form action="<?php echo site_url('institution/parent_edit/' . $parent->id); ?>" method="POST" enctype="multipart/form-data">
                        
                        <!-- Section 1: Guardian Details with Top-Right Passport Photo -->
                        <div class="section-box">
                            <div class="section-header">
                                <i class="fa-solid fa-user-shield"></i>
                                <span>Guardian Details &amp; Identification</span>
                            </div>

                            <div class="guardian-photo-layout">
                                <!-- Left side: Guardian fields -->
                                <div>
                                    <div class="form-grid-3">
                                        <div class="form-group">
                                            <label class="form-label">Guardian Name <span class="req">*</span></label>
                                            <input type="text" name="guardian_name" class="form-control" required value="<?php echo htmlspecialchars($parent->guardian_name ?? ''); ?>" placeholder="Full Guardian Name">
                                        </div>

                                        <div class="form-group">
                                            <label class="form-label">Relation to Student <span class="req">*</span></label>
                                            <input type="text" name="guardian_relation" class="form-control" required value="<?php echo htmlspecialchars($parent->guardian_relation ?? 'Father'); ?>" placeholder="e.g. Father / Mother / Uncle">
                                        </div>

                                        <div class="form-group">
                                            <label class="form-label">Guardian Phone <span class="req">*</span></label>
                                            <input type="text" name="guardian_phone" class="form-control" required value="<?php echo htmlspecialchars($parent->guardian_phone ?? ''); ?>" placeholder="017xxxxxxxx">
                                        </div>
                                    </div>

                                    <div class="form-grid-3" style="margin-top: 16px;">
                                        <div class="form-group">
                                            <label class="form-label">Occupation / Profession</label>
                                            <input type="text" name="guardian_occupation" class="form-control" value="<?php echo htmlspecialchars($parent->guardian_occupation ?? ''); ?>" placeholder="e.g. Banker, Businessman">
                                        </div>

                                        <div class="form-group">
                                            <label class="form-label">Monthly / Annual Income</label>
                                            <input type="text" name="guardian_income" class="form-control" value="<?php echo htmlspecialchars($parent->guardian_income ?? ''); ?>" placeholder="e.g. 75000">
                                        </div>

                                        <div class="form-group">
                                            <label class="form-label">Education Qualification</label>
                                            <input type="text" name="guardian_education" class="form-control" value="<?php echo htmlspecialchars($parent->guardian_education ?? ''); ?>" placeholder="e.g. Masters, Graduation">
                                        </div>
                                    </div>

                                    <div class="form-grid-3" style="margin-top: 16px;">
                                        <div class="form-group">
                                            <label class="form-label">Guardian Email</label>
                                            <input type="email" name="guardian_email" class="form-control" value="<?php echo htmlspecialchars($parent->guardian_email ?? ''); ?>" placeholder="guardian@example.com">
                                        </div>

                                        <div class="form-group">
                                            <label class="form-label">City</label>
                                            <input type="text" name="guardian_city" class="form-control" value="<?php echo htmlspecialchars($parent->guardian_city ?? ''); ?>" placeholder="City">
                                        </div>

                                        <div class="form-group">
                                            <label class="form-label">State / Division</label>
                                            <input type="text" name="guardian_state" class="form-control" value="<?php echo htmlspecialchars($parent->guardian_state ?? ''); ?>" placeholder="State / Division">
                                        </div>
                                    </div>

                                    <div class="form-grid-1" style="margin-top: 16px;">
                                        <div class="form-group">
                                            <label class="form-label">Guardian Full Address</label>
                                            <textarea name="guardian_address" rows="2" class="form-control" placeholder="Full residential / office address"><?php echo htmlspecialchars($parent->guardian_address ?? ''); ?></textarea>
                                        </div>
                                    </div>
                                </div>

                                <!-- Right side: Passport-size Photo Widget -->
                                <div class="passport-photo-top-widget">
                                    <div class="photo-preview-box" id="box_guardian_photo" onclick="triggerFileInput('guardian_photo_input')">
                                        <?php if (!empty($parent->guardian_photo) && file_exists(FCPATH . $parent->guardian_photo)): ?>
                                            <img id="preview_guardian_photo" src="<?php echo base_url($parent->guardian_photo); ?>" alt="Guardian Photo">
                                            <div id="ph_guardian_photo" style="display: none;"></div>
                                        <?php else: ?>
                                            <img id="preview_guardian_photo" src="" alt="Guardian Photo" style="display: none;">
                                            <div id="ph_guardian_photo" style="text-align: center; color: #94a3b8;">
                                                <i class="fa-solid fa-camera" style="font-size: 26px; margin-bottom: 6px;"></i>
                                                <div style="font-size: 11px; font-weight: 700;">Click to Upload</div>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="passport-badge">
                                        <i class="fa-solid fa-id-badge" style="color: #f59e0b;"></i> Passport Size
                                    </div>

                                    <input type="file" name="guardian_photo" id="guardian_photo_input" style="display: none;" accept="image/*" onchange="previewImage(this, 'preview_guardian_photo', 'ph_guardian_photo')">
                                    <input type="hidden" name="guardian_photo_fm" id="guardian_photo_fm" value="">

                                    <div class="photo-upload-actions">
                                        <button type="button" class="btn-photo-upload" onclick="triggerFileInput('guardian_photo_input')">
                                            <i class="fa-solid fa-folder-open"></i> Browse Photo
                                        </button>
                                        <?php if (!empty($file_manager_images)): ?>
                                            <button type="button" class="btn-photo-fm" onclick="openFmModal('guardian')">
                                                <i class="fa-solid fa-images"></i> File Manager
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Section 2: Father Details -->
                        <div class="section-box">
                            <div class="section-header">
                                <i class="fa-solid fa-user-tie"></i>
                                <span>Father Information</span>
                            </div>

                            <div class="form-grid-4" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px;">
                                <div class="form-group">
                                    <label class="form-label">Father Name</label>
                                    <input type="text" name="father_name" class="form-control" value="<?php echo htmlspecialchars($parent->father_name ?? ''); ?>" placeholder="Father Name">
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Father Phone No</label>
                                    <input type="text" name="father_phone" class="form-control" value="<?php echo htmlspecialchars($parent->father_phone ?? ''); ?>" placeholder="017xxxxxxxx">
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Father Occupation</label>
                                    <input type="text" name="father_occupation" class="form-control" value="<?php echo htmlspecialchars($parent->father_occupation ?? ''); ?>" placeholder="Occupation">
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Father National ID (NID)</label>
                                    <input type="text" name="father_nid" class="form-control" value="<?php echo htmlspecialchars($parent->father_nid ?? ''); ?>" placeholder="NID Number">
                                </div>
                            </div>
                        </div>

                        <!-- Section 3: Mother Details -->
                        <div class="section-box">
                            <div class="section-header">
                                <i class="fa-solid fa-person-dress"></i>
                                <span>Mother Information</span>
                            </div>

                            <div class="form-grid-4" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px;">
                                <div class="form-group">
                                    <label class="form-label">Mother Name</label>
                                    <input type="text" name="mother_name" class="form-control" value="<?php echo htmlspecialchars($parent->mother_name ?? ''); ?>" placeholder="Mother Name">
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Mother Phone No</label>
                                    <input type="text" name="mother_phone" class="form-control" value="<?php echo htmlspecialchars($parent->mother_phone ?? ''); ?>" placeholder="018xxxxxxxx">
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Mother Occupation</label>
                                    <input type="text" name="mother_occupation" class="form-control" value="<?php echo htmlspecialchars($parent->mother_occupation ?? ''); ?>" placeholder="e.g. Homemaker, Teacher">
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Mother National ID (NID)</label>
                                    <input type="text" name="mother_nid" class="form-control" value="<?php echo htmlspecialchars($parent->mother_nid ?? ''); ?>" placeholder="NID Number">
                                </div>
                            </div>
                        </div>

                        <!-- Section 4: Emergency Contact & Portal Credentials -->
                        <div class="section-box">
                            <div class="section-header">
                                <i class="fa-solid fa-shield-halved"></i>
                                <span>Emergency Contact &amp; Portal Account</span>
                            </div>

                            <div class="form-grid-3">
                                <div class="form-group">
                                    <label class="form-label">Emergency Contact Name</label>
                                    <input type="text" name="emergency_contact_name" class="form-control" value="<?php echo htmlspecialchars($parent->emergency_contact_name ?? ''); ?>" placeholder="Contact Person">
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Emergency Relation</label>
                                    <input type="text" name="emergency_contact_relation" class="form-control" value="<?php echo htmlspecialchars($parent->emergency_contact_relation ?? ''); ?>" placeholder="e.g. Uncle / Neighbor">
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Emergency Phone No</label>
                                    <input type="text" name="emergency_contact_phone" class="form-control" value="<?php echo htmlspecialchars($parent->emergency_contact_phone ?? ''); ?>" placeholder="019xxxxxxxx">
                                </div>
                            </div>

                            <div class="form-grid-2" style="margin-top: 18px; padding-top: 16px; border-top: 1px dashed var(--border-soft);">
                                <div class="form-group">
                                    <label class="form-label">Portal Username</label>
                                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($parent->username ?? ''); ?>" disabled style="background: #f1f5f9; color: #64748b; font-family: monospace;">
                                    <span style="font-size: 11px; color: #94a3b8;">Username is automatically generated and fixed for system identity.</span>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Change Password (Optional)</label>
                                    <input type="text" name="plain_password" class="form-control" placeholder="Leave empty to keep existing password" value="<?php echo htmlspecialchars($parent->plain_password ?? ''); ?>">
                                    <span style="font-size: 11px; color: #94a3b8;">Enter new password if you wish to reset the parent login credentials.</span>
                                </div>
                            </div>
                        </div>

                        <!-- Form Submission Buttons -->
                        <div class="form-actions-footer">
                            <a href="<?php echo site_url('institution/parent_view/' . $parent->id); ?>" class="btn-cancel">
                                Cancel
                            </a>
                            <button type="submit" class="btn-submit">
                                <i class="fa-solid fa-floppy-disk"></i> Save &amp; Update Parent
                            </button>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>

    <!-- File Manager Modal -->
    <?php if (!empty($file_manager_images)): ?>
        <div id="fmModal" class="modal">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 style="font-size: 15px; font-weight: 800; color: #0f172a; margin: 0;">Select Photo from File Manager</h3>
                    <button type="button" onclick="closeFmModal()" style="background:none; border:none; font-size:18px; cursor:pointer;">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="fm-grid">
                        <?php foreach ($file_manager_images as $img): ?>
                            <div class="fm-item" onclick='chooseFmImage(<?php echo htmlspecialchars(json_encode((string)($img->file_path ?? "")), ENT_QUOTES, "UTF-8"); ?>)'>
                                <img src="<?php echo base_url($img->file_path); ?>" alt="FM Image">
                                <div style="font-size: 11px; color: #475569; margin-top: 4px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"><?php echo htmlspecialchars($img->file_name ?? 'Photo'); ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <script>
        function triggerFileInput(id) {
            document.getElementById(id).click();
        }

        function previewImage(input, previewId, placeholderId) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById(previewId);
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                    if (placeholderId) {
                        document.getElementById(placeholderId).style.display = 'none';
                    }
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        function openFmModal() {
            const modal = document.getElementById('fmModal');
            if (modal) modal.style.display = 'flex';
        }

        function closeFmModal() {
            const modal = document.getElementById('fmModal');
            if (modal) modal.style.display = 'none';
        }

        function chooseFmImage(filePath) {
            document.getElementById('guardian_photo_fm').value = filePath;
            const preview = document.getElementById('preview_guardian_photo');
            preview.src = '<?php echo base_url(); ?>' + filePath;
            preview.style.display = 'block';
            document.getElementById('ph_guardian_photo').style.display = 'none';
            closeFmModal();
        }
    </script>
</body>
</html>
