<?php
$current_page = $this->uri->segment(2);
if (empty($current_page)) {
    $current_page = 'dashboard';
}

// Ensure user array exists
if (!isset($user) || !is_array($user)) {
    $user_id = $this->session->userdata('user_id');
    if ($user_id) {
        $user_obj = $this->db->get_where('users', array('id' => $user_id))->row_array();
        if ($user_obj) {
            $user = $user_obj;
        }
    }
}
if (!isset($user) || !is_array($user)) {
    $user = array(
        'name' => $this->session->userdata('name') ? $this->session->userdata('name') : 'Alannur',
        'email' => $this->session->userdata('email') ? $this->session->userdata('email') : 'alannur.me@gmail.com',
        'role' => $this->session->userdata('role') ? $this->session->userdata('role') : 'super_admin'
    );
}
?>
<!-- Sidebar Navigation -->
<aside class="sidebar">

    <!-- Search Input -->
    <div class="sidebar-search">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="text" id="menuSearchInput" placeholder="Search menu...">
    </div>

    <!-- System Menu Links -->
    <ul class="menu-list">
        <li class="menu-item <?php echo ($current_page == 'dashboard') ? 'active' : ''; ?>">
            <a href="<?php echo site_url('admin/dashboard'); ?>" class="menu-link">
                <div class="menu-link-left">
                    <i class="fa-solid fa-border-all"></i>
                    <span>Dashboard</span>
                </div>
            </a>
        </li>

        <!-- Institutions Direct Menu -->
        <li class="menu-item <?php echo ($current_page == 'institutions') ? 'active' : ''; ?>">
            <a href="<?php echo site_url('admin/institutions'); ?>" class="menu-link">
                <div class="menu-link-left">
                    <i class="fa-solid fa-building-columns"></i>
                    <span>Institutions</span>
                </div>
            </a>
        </li>

        <!-- Domain Requests Direct Menu -->
        <li class="menu-item <?php echo ($current_page == 'domain_requests') ? 'active' : ''; ?>">
            <a href="<?php echo site_url('admin/domain_requests'); ?>" class="menu-link">
                <div class="menu-link-left">
                    <i class="fa-solid fa-globe"></i>
                    <span>Domain Requests</span>
                </div>
                <?php 
                $pending_cnt = $this->db->where("(alias_status = 'pending' AND requested_alias_url IS NOT NULL) OR (custom_domain_status = 'pending' AND requested_custom_domain IS NOT NULL)")->count_all_results('institutions');
                if ($pending_cnt > 0): 
                ?>
                    <span class="badge" style="background:#ef4444; color:#ffffff; padding:2px 8px; border-radius:10px; font-size:11px; font-weight:800; margin-left:auto;"><?php echo $pending_cnt; ?></span>
                <?php endif; ?>
            </a>
        </li>

        <!-- Plan & Subscription Dropdown Menu -->
        <li class="menu-item <?php echo in_array($current_page, array('plans', 'subscriptions')) ? 'open active' : ''; ?>">
            <div class="menu-link" id="planToggle" style="cursor: pointer;">
                <div class="menu-link-left">
                    <i class="fa-solid fa-box-archive"></i>
                    <span>Plan & Subscription</span>
                </div>
                <i class="fa-solid fa-chevron-down" style="font-size: 10px;"></i>
            </div>
            <ul class="submenu" style="<?php echo in_array($current_page, array('plans', 'subscriptions')) ? 'display: block;' : ''; ?>">
                <li>
                    <a href="<?php echo site_url('admin/plans'); ?>" class="submenu-link <?php echo ($current_page == 'plans') ? 'active' : ''; ?>">
                        Package Plans
                    </a>
                </li>
                <li>
                    <a href="<?php echo site_url('admin/subscriptions'); ?>" class="submenu-link <?php echo ($current_page == 'subscriptions') ? 'active' : ''; ?>">
                        Subscriptions
                    </a>
                </li>
            </ul>
        </li>

        <!-- Payment Method Dropdown Menu -->
        <li class="menu-item <?php echo in_array($current_page, array('payment_methods', 'settlements')) ? 'open active' : ''; ?>">
            <div class="menu-link" id="paymentToggle" style="cursor: pointer;">
                <div class="menu-link-left">
                    <i class="fa-solid fa-credit-card"></i>
                    <span>Payment Method</span>
                </div>
                <i class="fa-solid fa-chevron-down" style="font-size: 10px;"></i>
            </div>
            <ul class="submenu" style="<?php echo in_array($current_page, array('payment_methods', 'settlements')) ? 'display: block;' : ''; ?>">
                <li>
                    <a href="<?php echo site_url('admin/payment_methods'); ?>" class="submenu-link <?php echo ($current_page == 'payment_methods') ? 'active' : ''; ?>">
                        <i class="fa-solid fa-gear" style="font-size: 11px; margin-right: 6px;"></i> Payment Methods
                    </a>
                </li>
                <li>
                    <a href="<?php echo site_url('admin/settlements'); ?>" class="submenu-link <?php echo ($current_page == 'settlements') ? 'active' : ''; ?>">
                        <i class="fa-solid fa-hand-holding-dollar" style="font-size: 11px; margin-right: 6px;"></i> Settlements
                    </a>
                </li>
            </ul>
        </li>

        <!-- SMS Manager Dropdown Menu -->
        <li class="menu-item <?php echo in_array($current_page, array('sms_gateway', 'sms_requests', 'sms_history', 'sms_automations')) ? 'open active' : ''; ?>">
            <div class="menu-link" id="smsToggle" style="cursor: pointer;">
                <div class="menu-link-left">
                    <i class="fa-solid fa-comment-sms"></i>
                    <span>SMS Manager</span>
                </div>
                <i class="fa-solid fa-chevron-down" style="font-size: 10px;"></i>
            </div>
            <ul class="submenu" style="<?php echo in_array($current_page, array('sms_gateway', 'sms_requests', 'sms_history', 'sms_automations')) ? 'display: block;' : ''; ?>">
                <li>
                    <a href="<?php echo site_url('admin/sms_gateway'); ?>" class="submenu-link <?php echo ($current_page == 'sms_gateway') ? 'active' : ''; ?>">
                        <i class="fa-solid fa-tower-broadcast" style="font-size: 11px; margin-right: 6px;"></i> SMS Gateway
                    </a>
                </li>
                <li>
                    <a href="<?php echo site_url('admin/sms_requests'); ?>" class="submenu-link <?php echo ($current_page == 'sms_requests') ? 'active' : ''; ?>">
                        <i class="fa-solid fa-coins" style="font-size: 11px; margin-right: 6px;"></i> SMS Purchases
                    </a>
                </li>
                <li>
                    <a href="<?php echo site_url('admin/sms_history'); ?>" class="submenu-link <?php echo ($current_page == 'sms_history') ? 'active' : ''; ?>">
                        <i class="fa-solid fa-clock-rotate-left" style="font-size: 11px; margin-right: 6px;"></i> SMS History
                    </a>
                </li>
                <li>
                    <a href="<?php echo site_url('admin/sms_automations'); ?>" class="submenu-link <?php echo ($current_page == 'sms_automations') ? 'active' : ''; ?>">
                        <i class="fa-solid fa-robot" style="font-size: 11px; margin-right: 6px;"></i> SMS Automations
                    </a>
                </li>
            </ul>
        </li>

        <!-- Transactions Direct Menu -->
        <li class="menu-item <?php echo ($current_page == 'transactions') ? 'active' : ''; ?>">
            <a href="<?php echo site_url('admin/transactions'); ?>" class="menu-link">
                <div class="menu-link-left">
                    <i class="fa-solid fa-receipt"></i>
                    <span>Transactions</span>
                </div>
            </a>
        </li>

        <!-- File Manager Menu -->
        <li class="menu-item <?php echo ($current_page == 'file_manager') ? 'active' : ''; ?>">
            <a href="<?php echo site_url('admin/file_manager'); ?>" class="menu-link">
                <div class="menu-link-left">
                    <i class="fa-solid fa-folder-open"></i>
                    <span>File Manager</span>
                </div>
            </a>
        </li>

        <!-- Frontend CMS Dropdown Menu -->
        <li class="menu-item <?php echo in_array($current_page, array('cms_hero', 'cms_features', 'cms_testimonials', 'cms_faq')) ? 'open active' : ''; ?>">
            <div class="menu-link" id="cmsToggle" style="cursor: pointer;">
                <div class="menu-link-left">
                    <i class="fa-solid fa-desktop"></i>
                    <span>Frontend CMS</span>
                </div>
                <i class="fa-solid fa-chevron-down" style="font-size: 10px;"></i>
            </div>
            <ul class="submenu" style="<?php echo in_array($current_page, array('cms_hero', 'cms_features', 'cms_testimonials', 'cms_faq')) ? 'display: block;' : ''; ?>">
                <li>
                    <a href="<?php echo site_url('admin/cms_hero'); ?>" class="submenu-link <?php echo ($current_page == 'cms_hero') ? 'active' : ''; ?>">
                        Hero Banner
                    </a>
                </li>
                <li>
                    <a href="<?php echo site_url('admin/cms_features'); ?>" class="submenu-link <?php echo ($current_page == 'cms_features') ? 'active' : ''; ?>">
                        Features List
                    </a>
                </li>
                <li>
                    <a href="<?php echo site_url('admin/cms_testimonials'); ?>" class="submenu-link <?php echo ($current_page == 'cms_testimonials') ? 'active' : ''; ?>">
                        Testimonials
                    </a>
                </li>
                <li>
                    <a href="<?php echo site_url('admin/cms_faq'); ?>" class="submenu-link <?php echo ($current_page == 'cms_faq') ? 'active' : ''; ?>">
                        FAQ & Answers
                    </a>
                </li>
            </ul>
        </li>

        <!-- Visitor Tracking Dropdown Menu (matching nur-lab.com) -->
        <li class="menu-item <?php echo in_array($current_page, array('visitor_ips', 'visitor_pages', 'visitor_countries', 'visitor_details', 'visitor_report', 'ip_ban')) ? 'open active' : ''; ?>">
            <div class="menu-link" id="trackingToggle" style="cursor: pointer;">
                <div class="menu-link-left">
                    <i class="fa-solid fa-chart-line"></i>
                    <span>Visitor Tracking</span>
                </div>
                <i class="fa-solid fa-chevron-down" style="font-size: 10px;"></i>
            </div>
            <ul class="submenu" style="<?php echo in_array($current_page, array('visitor_ips', 'visitor_pages', 'visitor_countries', 'visitor_details', 'visitor_report', 'ip_ban')) ? 'display: block;' : ''; ?>">
                <li><a href="<?php echo site_url('admin/visitor_ips'); ?>" class="submenu-link <?php echo ($current_page == 'visitor_ips') ? 'active' : ''; ?>">IP List</a></li>
                <li><a href="<?php echo site_url('admin/visitor_pages'); ?>" class="submenu-link <?php echo ($current_page == 'visitor_pages') ? 'active' : ''; ?>">Visited Pages</a></li>
                <li><a href="<?php echo site_url('admin/visitor_countries'); ?>" class="submenu-link <?php echo ($current_page == 'visitor_countries') ? 'active' : ''; ?>">Countries</a></li>
                <li><a href="<?php echo site_url('admin/visitor_details'); ?>" class="submenu-link <?php echo ($current_page == 'visitor_details') ? 'active' : ''; ?>">Visitor Details</a></li>
                <li><a href="<?php echo site_url('admin/visitor_report'); ?>" class="submenu-link <?php echo ($current_page == 'visitor_report') ? 'active' : ''; ?>">Visitor Report</a></li>
                <li><a href="<?php echo site_url('admin/ip_ban'); ?>" class="submenu-link <?php echo ($current_page == 'ip_ban') ? 'active' : ''; ?>">IP Ban Tracking</a></li>
            </ul>
        </li>

        <!-- SEO & Google Setup Menu -->
        <li class="menu-item <?php echo in_array($current_page, array('seo_settings', 'google_analytics')) ? 'open active' : ''; ?>">
            <div class="menu-link" id="seoToggle" style="cursor: pointer;">
                <div class="menu-link-left">
                    <i class="fa-solid fa-magnifying-glass-chart"></i>
                    <span>SEO &amp; Google</span>
                </div>
                <i class="fa-solid fa-chevron-down" style="font-size: 10px;"></i>
            </div>
            <ul class="submenu" style="<?php echo in_array($current_page, array('seo_settings', 'google_analytics')) ? 'display: block;' : ''; ?>">
                <li><a href="<?php echo site_url('admin/seo_settings'); ?>" class="submenu-link <?php echo ($current_page == 'seo_settings') ? 'active' : ''; ?>">SEO Settings</a></li>
                <li><a href="<?php echo site_url('admin/google_analytics'); ?>" class="submenu-link <?php echo ($current_page == 'google_analytics') ? 'active' : ''; ?>">Google Analytics</a></li>
            </ul>
        </li>

        <!-- Settings Menu Dropdown -->
        <li class="menu-item <?php echo in_array($current_page, array('site_settings', 'file_settings', 'allowed_files', 'currency_settings', 'location_settings', 'email_settings', 'cron_settings', 'system_backup', 'profile_settings')) ? 'open active' : ''; ?>">
            <div class="menu-link" id="settingsToggle" style="cursor: pointer;">
                <div class="menu-link-left">
                    <i class="fa-solid fa-gear"></i>
                    <span>Settings</span>
                </div>
                <i class="fa-solid fa-chevron-down" style="font-size: 10px;"></i>
            </div>
            <ul class="submenu" style="<?php echo in_array($current_page, array('site_settings', 'file_settings', 'allowed_files', 'currency_settings', 'location_settings', 'email_settings', 'cron_settings', 'system_backup', 'profile_settings')) ? 'display: block;' : ''; ?>">
                <li>
                    <a href="<?php echo site_url('admin/site_settings'); ?>" class="submenu-link <?php echo ($current_page == 'site_settings') ? 'active' : ''; ?>">
                        Site Setting
                    </a>
                </li>
                <li>
                    <a href="<?php echo site_url('admin/file_settings'); ?>" class="submenu-link <?php echo in_array($current_page, array('file_settings', 'allowed_files')) ? 'active' : ''; ?>">
                        Allowed File Setting
                    </a>
                </li>
                <li>
                    <a href="<?php echo site_url('admin/currency_settings'); ?>" class="submenu-link <?php echo ($current_page == 'currency_settings') ? 'active' : ''; ?>">
                        Currency Setting
                    </a>
                </li>
                <li>
                    <a href="<?php echo site_url('admin/location_settings'); ?>" class="submenu-link <?php echo in_array($current_page, array('location_settings', 'locations')) ? 'active' : ''; ?>">
                        Location Setting
                    </a>
                </li>
                <li>
                    <a href="<?php echo site_url('admin/email_settings'); ?>" class="submenu-link <?php echo ($current_page == 'email_settings') ? 'active' : ''; ?>">
                        Email Setting
                    </a>
                </li>
                <li>
                    <a href="<?php echo site_url('admin/cron_settings'); ?>" class="submenu-link <?php echo ($current_page == 'cron_settings') ? 'active' : ''; ?>">
                        Cron Setting
                    </a>
                </li>
                <li>
                    <a href="<?php echo site_url('admin/system_backup'); ?>" class="submenu-link <?php echo ($current_page == 'system_backup') ? 'active' : ''; ?>">
                        Backup & Restore
                    </a>
                </li>
            </ul>
        </li>
    </ul>

    <!-- User Profile Footer with Popup Menu -->
    <div class="sidebar-user" id="userProfileBtn">
        <div class="user-left">
            <img src="<?php echo base_url('uploads/admin_avatar.jpg'); ?>" alt="User Avatar">
            <div class="user-left-info">
                <h5><?php echo htmlspecialchars($user['name']); ?> <i class="fa-solid fa-chevron-down" style="font-size: 9px;"></i></h5>
                <p><?php echo htmlspecialchars($user['email']); ?></p>
            </div>
        </div>
        <i class="fa-solid fa-ellipsis" style="color: #64748b; font-size: 13px;" id="threeDotBtn"></i>

        <!-- Interactive Popup Dropdown Menu -->
        <div class="user-popup-menu" id="userPopupMenu">
            <a href="<?php echo site_url('admin/profile_settings'); ?>" class="popup-item">
                <i class="fa-regular fa-user"></i> Profile Settings
            </a>
            <div class="popup-divider"></div>
            <a href="<?php echo site_url('admin/logout'); ?>" class="popup-item logout">
                <i class="fa-solid fa-arrow-right-from-bracket"></i> Logout
            </a>
        </div>
    </div>
</aside>

<script>
    (function initSidebar() {
        function setupMenuToggles() {
            // Mobile Off-canvas Sidebar & Overlay Handling
            let overlay = document.getElementById('sidebarOverlay');
            if (!overlay) {
                overlay = document.createElement('div');
                overlay.id = 'sidebarOverlay';
                overlay.style.cssText = 'position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(15, 23, 42, 0.5); z-index: 999; display: none; backdrop-filter: blur(2px);';
                document.body.appendChild(overlay);
            }

            if (!document.datasetSidebarToggleBound) {
                document.datasetSidebarToggleBound = true;
                
                document.addEventListener('click', function(e) {
                    const toggleBtn = e.target.closest('#sidebarToggleBtn');
                    const sidebar = document.querySelector('.sidebar');
                    const overlayElem = document.getElementById('sidebarOverlay');

                    if (toggleBtn && sidebar) {
                        e.preventDefault();
                        e.stopPropagation();

                        if (window.innerWidth <= 992) {
                            // Mobile Mode Off-Canvas Toggle
                            sidebar.classList.toggle('mobile-open');
                            if (overlayElem) {
                                overlayElem.style.display = sidebar.classList.contains('mobile-open') ? 'block' : 'none';
                            }
                        } else {
                            // Desktop Mode Collapsed Toggle
                            sidebar.classList.toggle('collapsed');
                            document.body.classList.toggle('sidebar-collapsed');
                        }
                        return;
                    }

                    if (overlayElem && e.target === overlayElem && sidebar) {
                        sidebar.classList.remove('mobile-open');
                        overlayElem.style.display = 'none';
                    }
                });
            }

            const toggles = [
                'planToggle',
                'paymentToggle',
                'smsToggle',
                'settingsToggle',
                'cmsToggle',
                'trackingToggle',
                'seoToggle'
            ];

            toggles.forEach(id => {
                const toggleBtn = document.getElementById(id);
                if (toggleBtn && !toggleBtn.dataset.bound) {
                    toggleBtn.dataset.bound = 'true';
                    toggleBtn.addEventListener('click', function(e) {
                        e.stopPropagation();
                        const menuItem = toggleBtn.parentElement;
                        menuItem.classList.toggle('open');
                        const submenu = menuItem.querySelector('.submenu');
                        if (submenu) {
                            submenu.style.display = menuItem.classList.contains('open') ? 'block' : 'none';
                        }
                    });
                }
            });

            const userProfileBtn = document.getElementById('userProfileBtn');
            const userPopupMenu = document.getElementById('userPopupMenu');

            if (userProfileBtn && userPopupMenu && !userProfileBtn.dataset.bound) {
                userProfileBtn.dataset.bound = 'true';
                userProfileBtn.addEventListener('click', function(e) {
                    if (e.target.closest('#userPopupMenu')) {
                        return;
                    }
                    e.stopPropagation();
                    userPopupMenu.classList.toggle('show');
                });
            }

            if (!document.datasetSidebarBound) {
                document.datasetSidebarBound = true;
                document.addEventListener('click', function(e) {
                    if (userProfileBtn && userPopupMenu && !userProfileBtn.contains(e.target)) {
                        userPopupMenu.classList.remove('show');
                    }
                });
            }

            const menuSearchInput = document.getElementById('menuSearchInput');
            if (menuSearchInput && !menuSearchInput.dataset.bound) {
                menuSearchInput.dataset.bound = 'true';
                const menuItems = document.querySelectorAll('.menu-list .menu-item');
                menuSearchInput.addEventListener('input', function() {
                    const query = this.value.toLowerCase().trim();
                    menuItems.forEach(item => {
                        const text = item.textContent.toLowerCase();
                        if (text.includes(query)) {
                            item.style.display = '';
                        } else {
                            item.style.display = 'none';
                        }
                    });
                });
            }
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', setupMenuToggles);
        } else {
            setupMenuToggles();
        }
    })();
</script>
