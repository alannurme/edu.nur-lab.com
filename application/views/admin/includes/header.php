<?php
// Retrieve site settings dynamically from database if not present
if (!isset($site_settings) || empty($site_settings)) {
    $site_settings = $this->db->get_where('site_settings', array('id' => 1))->row();
}
$site_name = (!empty($site_settings) && !empty($site_settings->site_name)) ? $site_settings->site_name : 'EDU NUR';
$site_logo = (!empty($site_settings) && !empty($site_settings->site_logo)) ? $site_settings->site_logo : '';
?>
<?php
// Top Header Bar Component
?>
<!-- Top Header Bar -->
<header class="top-header">
    <div class="top-header-left">
        <!-- Dynamic Site Logo / Brand -->
        <a href="<?php echo site_url('admin/dashboard'); ?>" class="header-brand">
            <?php if (!empty($site_logo) && file_exists(FCPATH . 'uploads/' . $site_logo)): ?>
                <img src="<?php echo base_url('uploads/' . $site_logo); ?>" alt="<?php echo htmlspecialchars($site_name); ?>" style="max-height: 38px; width: auto; object-fit: contain; border-radius: 6px;">
            <?php else: ?>
                <div class="header-brand-badge">
                    <i class="fa-solid fa-n"></i>
                </div>
                <div class="header-brand-text">
                    <span class="sub">NUR-LAB | IT SOLUTION</span>
                    <span class="main"><?php echo htmlspecialchars($site_name); ?></span>
                </div>
            <?php endif; ?>
        </a>

        <!-- Left Diamond Icon Group -->
        <div class="top-diamond-group">
            <div class="diamond-btn" id="sidebarToggleBtn" title="Toggle Sidebar">
                <i class="fa-solid fa-bars"></i>
            </div>
            <div class="diamond-btn" id="fullscreenBtn" title="Toggle Fullscreen">
                <i class="fa-solid fa-expand"></i>
            </div>
        </div>
    </div>

    <!-- Right Diamond Icon Group -->
    <div class="top-diamond-group">
        <a href="<?php echo base_url(); ?>" target="_blank" class="diamond-btn" title="Visit Website">
            <i class="fa-solid fa-globe"></i>
        </a>
        <a href="<?php echo site_url('admin/domain_requests'); ?>" class="diamond-btn" title="Notifications & Requests">
            <i class="fa-regular fa-bell"></i>
        </a>
    </div>
</header>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const fullscreenBtn = document.getElementById('fullscreenBtn');
        if (fullscreenBtn) {
            fullscreenBtn.addEventListener('click', function() {
                if (!document.fullscreenElement) {
                    document.documentElement.requestFullscreen();
                } else {
                    if (document.exitFullscreen) {
                        document.exitFullscreen();
                    }
                }
            });
        }
    });
</script>

<?php $this->load->view('common/modern_notice_modal'); ?>

