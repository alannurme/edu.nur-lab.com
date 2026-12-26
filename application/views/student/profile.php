<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('student/includes/head', array('page_title' => 'My Profile', 'institution' => $institution)); ?>
    <style>
        .profile-grid-2 {
            display: grid;
            grid-template-columns: 280px 1fr;
            gap: 24px;
        }
        @media (max-width: 768px) { .profile-grid-2 { grid-template-columns: 1fr; } }

        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #f1f5f9;
            font-size: 13.5px;
        }
        .info-label { color: #64748b; font-weight: 600; }
        .info-value { color: #0f172a; font-weight: 700; text-align: right; }
    </style>
</head>
<body>

    <?php $this->load->view('student/includes/sidebar'); ?>

    <div class="main-wrapper">
        <?php $this->load->view('student/includes/header'); ?>

        <main class="content-container">

            <div style="margin-bottom: 22px;">
                <h2 style="font-size: 20px; font-weight: 800; color: #0f172a;">Student Profile</h2>
                <p style="font-size: 13px; color: #64748b;">Complete academic, personal, and guardian records.</p>
            </div>

            <div class="profile-grid-2">
                <!-- Left Summary Card -->
                <div class="portal-card" style="text-align: center;">
                    <div style="width: 100px; height: 100px; border-radius: 24px; background: #eff6ff; border: 2px solid #bfdbfe; color: #2563eb; display: inline-flex; align-items: center; justify-content: center; font-size: 40px; margin-bottom: 16px;">
                        <?php if (!empty($student->photo) && file_exists(FCPATH . 'uploads/' . $student->photo)): ?>
                            <img src="<?php echo base_url('uploads/' . $student->photo); ?>" style="width: 100%; height: 100%; border-radius: 22px; object-fit: cover;">
                        <?php else: ?>
                            <i class="fa-solid fa-user-graduate"></i>
                        <?php endif; ?>
                    </div>

                    <h3 style="font-size: 18px; font-weight: 800; color: #0f172a;">
                        <?php echo htmlspecialchars(trim(($student->first_name ?? '') . ' ' . ($student->last_name ?? '')) ?: $student->username); ?>
                    </h3>
                    <p style="font-size: 13px; color: #2563eb; font-weight: 700; margin-top: 3px;">
                        Admission No: <?php echo htmlspecialchars((string)($student->admission_no ?? '')); ?>
                    </p>
                    <div style="margin-top: 14px;">
                        <span style="background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; font-size: 12px; font-weight: 800; padding: 4px 12px; border-radius: 20px;">
                            Status: <?php echo htmlspecialchars(ucfirst($student->status ?? 'Active')); ?>
                        </span>
                    </div>
                </div>

                <!-- Right Detail Information -->
                <div class="portal-card">
                    <div class="portal-card-header">
                        <div class="portal-card-title">
                            <i class="fa-solid fa-circle-info" style="color: #2563eb;"></i> Detailed Records
                        </div>
                    </div>

                    <div class="info-row">
                        <span class="info-label">Full Name</span>
                        <span class="info-value"><?php echo htmlspecialchars(($student->first_name ?? '') . ' ' . ($student->last_name ?? '')); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Username</span>
                        <span class="info-value"><code><?php echo htmlspecialchars((string)($student->username ?? '')); ?></code></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Class</span>
                        <span class="info-value"><?php echo htmlspecialchars($class->name ?? 'Unassigned'); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Roll Number</span>
                        <span class="info-value"><?php echo htmlspecialchars($student->roll_no ?? 'N/A'); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Gender</span>
                        <span class="info-value"><?php echo htmlspecialchars(ucfirst($student->gender ?? 'N/A')); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Date of Birth</span>
                        <span class="info-value"><?php echo htmlspecialchars($student->dob ?? 'N/A'); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Blood Group</span>
                        <span class="info-value"><?php echo htmlspecialchars($student->blood_group ?? 'N/A'); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Father's Name</span>
                        <span class="info-value"><?php echo htmlspecialchars($student->father_name ?? 'N/A'); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Mother's Name</span>
                        <span class="info-value"><?php echo htmlspecialchars($student->mother_name ?? 'N/A'); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Guardian Contact</span>
                        <span class="info-value"><?php echo htmlspecialchars($student->guardian_phone ?? ($student->father_phone ?? 'N/A')); ?></span>
                    </div>
                    <div class="info-row" style="border-bottom: none;">
                        <span class="info-label">Address</span>
                        <span class="info-value"><?php echo htmlspecialchars($student->current_address ?? 'N/A'); ?></span>
                    </div>
                </div>
            </div>

        </main>
    </div>

</body>
</html>
