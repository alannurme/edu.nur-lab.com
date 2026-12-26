<header class="top-header">
    <div style="display: flex; align-items: center; gap: 14px;">
        <button type="button" onclick="document.querySelector('.main-sidebar').classList.toggle('show')" style="display: none; background: none; border: none; font-size: 18px; color: #475569; cursor: pointer;" class="mobile-toggle-btn">
            <i class="fa-solid fa-bars"></i>
        </button>
        <div style="display: flex; align-items: center; gap: 10px;">
            <div style="width: 36px; height: 36px; border-radius: 10px; background: linear-gradient(135deg, #2563eb, #1d4ed8); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 16px; font-weight: 800;">
                <i class="fa-solid fa-graduation-cap"></i>
            </div>
            <div>
                <div style="font-size: 14px; font-weight: 800; color: #0f172a; line-height: 1.2;">
                    <?php echo htmlspecialchars($institution->school_name ?? 'Student Portal'); ?>
                </div>
                <div style="font-size: 11px; color: #64748b;">
                    Student Portal
                </div>
            </div>
        </div>
    </div>

    <div style="display: flex; align-items: center; gap: 14px;">
        <div style="display: flex; align-items: center; gap: 10px;">
            <div style="text-align: right;">
                <div style="font-size: 13.5px; font-weight: 800; color: #0f172a;">
                    <?php echo htmlspecialchars($this->session->userdata('student_name') ?: 'Student'); ?>
                </div>
                <div style="font-size: 11px; color: #2563eb; font-weight: 700;">
                    Roll: <?php echo htmlspecialchars($student->roll_no ?? 'N/A'); ?> | Adm: <?php echo htmlspecialchars($student->admission_no ?? ''); ?>
                </div>
            </div>
            <div style="width: 38px; height: 38px; border-radius: 50%; background: #eff6ff; border: 1.5px solid #bfdbfe; color: #2563eb; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 14px;">
                <?php if (!empty($student->photo) && file_exists(FCPATH . 'uploads/' . $student->photo)): ?>
                    <img src="<?php echo base_url('uploads/' . $student->photo); ?>" style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover;">
                <?php else: ?>
                    <i class="fa-solid fa-user-graduate"></i>
                <?php endif; ?>
            </div>
        </div>

        <a href="<?php echo site_url('student/logout'); ?>" style="padding: 7px 12px; background: #fef2f2; border: 1px solid #fecaca; color: #dc2626; border-radius: 8px; font-size: 12px; font-weight: 700; text-decoration: none; display: flex; align-items: center; gap: 6px;" title="Logout">
            <i class="fa-solid fa-arrow-right-from-bracket"></i> Logout
        </a>
    </div>
</header>

<style>
    @media (max-width: 768px) {
        .mobile-toggle-btn { display: block !important; }
    }
</style>

<?php $this->load->view('common/modern_notice_modal'); ?>
