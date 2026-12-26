<header class="top-header">
    <div style="display: flex; align-items: center; gap: 14px;">
        <button type="button" onclick="document.querySelector('.main-sidebar').classList.toggle('show')" style="display: none; background: none; border: none; font-size: 18px; color: #475569; cursor: pointer;" class="mobile-toggle-btn">
            <i class="fa-solid fa-bars"></i>
        </button>
        <div style="display: flex; align-items: center; gap: 10px;">
            <div style="width: 36px; height: 36px; border-radius: 10px; background: linear-gradient(135deg, #0284c7, #0369a1); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 16px; font-weight: 800;">
                <i class="fa-solid fa-hands-holding-child"></i>
            </div>
            <div>
                <div style="font-size: 14px; font-weight: 800; color: #0f172a; line-height: 1.2;">
                    <?php echo htmlspecialchars($institution->school_name ?? 'Parents Portal'); ?>
                </div>
                <div style="font-size: 11px; color: #64748b;">
                    Parent &amp; Guardian Portal
                </div>
            </div>
        </div>
    </div>

    <div style="display: flex; align-items: center; gap: 14px;">
        <div style="display: flex; align-items: center; gap: 10px;">
            <div style="text-align: right;">
                <div style="font-size: 13.5px; font-weight: 800; color: #0f172a;">
                    <?php echo htmlspecialchars($this->session->userdata('parent_name') ?: 'Parent'); ?>
                </div>
                <div style="font-size: 11px; color: #0284c7; font-weight: 700;">
                    Code: <?php echo htmlspecialchars($parent->parent_code ?? ''); ?>
                </div>
            </div>
            <div style="width: 38px; height: 38px; border-radius: 50%; background: #f0f9ff; border: 1.5px solid #bae6fd; color: #0284c7; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 14px;">
                <i class="fa-solid fa-user-tie"></i>
            </div>
        </div>

        <a href="<?php echo site_url('parents/logout'); ?>" style="padding: 7px 12px; background: #fef2f2; border: 1px solid #fecaca; color: #dc2626; border-radius: 8px; font-size: 12px; font-weight: 700; text-decoration: none; display: flex; align-items: center; gap: 6px;" title="Logout">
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
