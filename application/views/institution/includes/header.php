<?php
$inst_name = !empty($institution->school_name) ? $institution->school_name : 'Institution Portal';
$inst_branch = !empty($institution->branch_name) ? $institution->branch_name : 'Main Campus';
$inst_logo = !empty($institution->logo) ? $institution->logo : (!empty($institution->favicon) ? $institution->favicon : '');
$is_super_admin = ($this->session->userdata('role') === 'super_admin');
?>
<!-- Top Header Bar -->
<header class="top-header">
    <div class="top-header-left">
        <div class="header-sidebar-toggle-wrap">
            <button type="button" class="header-sidebar-toggle-btn" id="headerSidebarToggleBtn" title="Toggle Navigation Menu" aria-label="Toggle Navigation Menu">
                <i class="fa-solid fa-bars"></i>
            </button>
        </div>
        <a href="<?php echo site_url('institution/dashboard'); ?>" class="header-brand" title="<?php echo htmlspecialchars($inst_name); ?>" style="text-decoration:none; display:flex; align-items:center; gap:10px;">
            <?php if (!empty($inst_logo) && file_exists(FCPATH . 'uploads/' . $inst_logo)): ?>
                <img src="<?php echo base_url('uploads/' . $inst_logo); ?>" alt="<?php echo htmlspecialchars($inst_name); ?>" style="height:40px; max-width:140px; width:auto; object-fit:contain; border-radius:8px; display:block;">
            <?php else: ?>
                <div class="header-brand-badge"><?php echo strtoupper(substr($inst_name, 0, 1)); ?></div>
            <?php endif; ?>
        </a>
    </div>

    <!-- Center Institution Name Text -->
    <div class="top-header-center">
        <a href="<?php echo site_url('institution/dashboard'); ?>" title="<?php echo htmlspecialchars($inst_name); ?>" style="text-decoration: none; pointer-events: auto;">
            <span class="header-center-title">
                <?php echo htmlspecialchars($inst_name); ?>
            </span>
        </a>
    </div>

    <!-- Right Side Header Elements -->
    <div class="top-header-right">
        <?php 
        $CI =& get_instance();
        if (!isset($CI->Institution_model)) {
            $CI->load->model('Institution_model');
        }

        // Multi-Branch Selector Dropdown
        $user_inst_role = $this->session->userdata('institution_role');
        $user_role_id   = $this->session->userdata('institution_role_id');
        $emp_id         = $this->session->userdata('institution_employee_id');
        $direct_id      = $this->session->userdata('institution_id');
        $origin_inst    = (!empty($direct_id) && $CI->Institution_model) ? $CI->Institution_model->get_by_id($direct_id) : $institution;
        $is_main_campus = ($origin_inst && (empty($origin_inst->parent_id) || $origin_inst->parent_id == 0));
        $is_admin_role  = ($user_inst_role === 'admin');
        $has_switch_perm = method_exists($CI, '_has_permission') ? $CI->_has_permission('branch_switch', 'view') : false;

        $root_inst_id = (!empty($origin_inst->parent_id) && $origin_inst->parent_id > 0) ? intval($origin_inst->parent_id) : intval($origin_inst->id);
        $root_inst    = $CI->Institution_model ? $CI->Institution_model->get_by_id($root_inst_id) : $origin_inst;

        // Hard Enforcement: Check branch limit in subscription plan
        $plan_branch_limit = 1;
        if ($root_inst && !empty($root_inst->plan_id)) {
            $p_row = $CI->db->get_where('plans', array('id' => $root_inst->plan_id))->row();
            if ($p_row && isset($p_row->branch_limit)) {
                $plan_branch_limit = intval($p_row->branch_limit);
            }
        }

        // Fetch all branches in this network
        $raw_branches = $CI->Institution_model ? $CI->Institution_model->get_institution_branches($root_inst_id) : array();
        $total_branches_count = count($raw_branches);

        // HARD RULE: If there is only 1 branch in total OR plan allows only 1 branch, branch switcher is completely disabled
        $show_branch_switcher = false;
        $available_branches = array();

        if ($total_branches_count > 1 && $plan_branch_limit > 1) {
            $can_switch_branches = ($is_super_admin || ($is_main_campus && $user_inst_role === 'institution_admin' && empty($user_role_id) && empty($emp_id)) || $is_admin_role || $has_switch_perm);
            if ($can_switch_branches) {
                $available_branches = array_slice($raw_branches, 0, $plan_branch_limit);
                if (count($available_branches) > 1) {
                    $show_branch_switcher = true;
                }
            }
        }
        ?>
        <?php if ($show_branch_switcher): ?>
            <div class="branch-switcher-container">
                <button type="button" id="branchDropdownBtn" class="branch-switcher-btn" title="Current Campus: <?php echo htmlspecialchars($inst_branch); ?>">
                    <i class="fa-solid fa-code-branch branch-icon"></i>
                    <span class="branch-btn-label"><span class="branch-prefix">Branch: </span><strong class="branch-current-name"><?php echo htmlspecialchars($inst_branch); ?></strong></span>
                    <i class="fa-solid fa-chevron-down branch-arrow"></i>
                </button>

                <div id="branchDropdownMenu" class="branch-switcher-menu">
                    <div style="padding: 10px 14px; background: #f8fafc; border-bottom: 1px solid #e2e8f0; font-size: 11px; font-weight: 800; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px;">
                        <i class="fa-solid fa-sitemap"></i> Switch Campus / Branch
                    </div>
                    <?php 
                        $current_req_uri = current_url();
                        if (!empty($_SERVER['QUERY_STRING'])) {
                            $current_req_uri .= '?' . $_SERVER['QUERY_STRING'];
                        }
                    ?>
                    <?php foreach ($available_branches as $br): ?>
                        <?php $is_current = ($br->id == $institution->id); ?>
                        <a href="<?php echo site_url('institution/switch_branch/' . $br->id . '?return_url=' . urlencode($current_req_uri)); ?>" style="display: flex; align-items: center; justify-content: space-between; padding: 10px 14px; text-decoration: none; border-bottom: 1px solid #f1f5f9; background: <?php echo $is_current ? '#eef2ff' : '#ffffff'; ?>; transition: background 0.15s;" onmouseover="if(!<?php echo $is_current ? 'true' : 'false'; ?>) this.style.background='#f8fafc';" onmouseout="if(!<?php echo $is_current ? 'true' : 'false'; ?>) this.style.background='#ffffff';">
                            <div>
                                <div style="font-size: 13px; font-weight: 700; color: <?php echo $is_current ? '#4f46e5' : '#0f172a'; ?>;">
                                    <?php echo htmlspecialchars(!empty($br->branch_name) ? $br->branch_name : $br->school_name); ?>
                                </div>
                                <div style="font-size: 11px; color: #64748b; margin-top: 2px; display: flex; align-items: center; gap: 4px;">
                                    <span><?php echo htmlspecialchars($br->city ?? 'Campus'); ?></span>
                                    <span style="font-family: monospace; font-size: 9.5px; background: #e2e8f0; color: #334155; padding: 1px 4px; border-radius: 3px; font-weight: 700;">#BR-<?php echo sprintf('%04d', $br->branch_id ?: $br->id); ?></span>
                                    <?php if(empty($br->parent_id) || $br->parent_id == 0): ?>
                                        <span style="background: #e0e7ff; color: #4338ca; padding: 1px 6px; border-radius: 4px; font-size: 9px; font-weight: 800;">MAIN</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php if ($is_current): ?>
                                <i class="fa-solid fa-circle-check" style="color: #4f46e5; font-size: 15px;"></i>
                            <?php else: ?>
                                <i class="fa-solid fa-arrow-right-arrow-left" style="color: #94a3b8; font-size: 12px;"></i>
                            <?php endif; ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
            <script>
                (function() {
                    const btn = document.getElementById('branchDropdownBtn');
                    const menu = document.getElementById('branchDropdownMenu');
                    if (btn && menu) {
                        btn.addEventListener('click', function(e) {
                            e.stopPropagation();
                            menu.style.display = (menu.style.display === 'none' || menu.style.display === '') ? 'block' : 'none';
                        });
                        document.addEventListener('click', function(e) {
                            if (!btn.contains(e.target) && !menu.contains(e.target)) {
                                menu.style.display = 'none';
                            }
                        });
                    }
                })();
            </script>
        <?php endif; ?>



        <!-- Right Diamond Icon Group -->
        <?php
        $public_homepage_url = site_url('institution/website_preview');
        if (!empty($institution->custom_domain) && ($institution->custom_domain_status ?? '') === 'approved') {
            $public_homepage_url = (strpos($institution->custom_domain, 'http') === 0) ? $institution->custom_domain : 'http://' . $institution->custom_domain;
        } elseif (!empty($institution->alias_url) && ($institution->alias_status ?? '') === 'approved') {
            $public_homepage_url = base_url($institution->alias_url);
        }
        ?>
        <div class="top-diamond-group">
            <a href="<?php echo htmlspecialchars($public_homepage_url, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener noreferrer" class="diamond-btn" title="View Institution Website / Homepage">
                <i class="fa-solid fa-globe"></i>
            </a>
            <a href="<?php echo site_url('institution/comm_send'); ?>" class="diamond-btn" title="Communications &amp; Notices">
                <i class="fa-regular fa-bell"></i>
            </a>
            <div class="diamond-btn desktop-only-icon" id="fullscreenBtn" title="Toggle Fullscreen" aria-label="Toggle Fullscreen">
                <i class="fa-solid fa-expand"></i>
            </div>
        </div>
    </div>
</header>

<script>
    (function initHeaderFullscreen() {
        const fsBtn = document.getElementById('fullscreenBtn');
        if (fsBtn && !fsBtn.dataset.bound) {
            fsBtn.dataset.bound = 'true';

            function isFullscreen() {
                return !!(document.fullscreenElement || document.webkitFullscreenElement || document.mozFullScreenElement || document.msFullscreenElement);
            }

            function enterFullscreen() {
                const elem = document.documentElement;
                if (elem.requestFullscreen) {
                    return elem.requestFullscreen();
                } else if (elem.webkitRequestFullscreen) {
                    return elem.webkitRequestFullscreen();
                } else if (elem.mozRequestFullScreen) {
                    return elem.mozRequestFullScreen();
                } else if (elem.msRequestFullscreen) {
                    return elem.msRequestFullscreen();
                }
                return Promise.reject(new Error('Fullscreen not supported'));
            }

            function exitFullscreen() {
                if (document.exitFullscreen) {
                    return document.exitFullscreen();
                } else if (document.webkitExitFullscreen) {
                    return document.webkitExitFullscreen();
                } else if (document.mozCancelFullScreen) {
                    return document.mozCancelFullScreen();
                } else if (document.msExitFullscreen) {
                    return document.msExitFullscreen();
                }
                return Promise.reject(new Error('Fullscreen exit not supported'));
            }

            function updateIcon() {
                if (!fsBtn) return;
                if (isFullscreen()) {
                    fsBtn.innerHTML = '<i class="fa-solid fa-compress"></i>';
                    fsBtn.setAttribute('title', 'Exit Fullscreen');
                } else {
                    fsBtn.innerHTML = '<i class="fa-solid fa-expand"></i>';
                    fsBtn.setAttribute('title', 'Toggle Fullscreen');
                }
            }

            fsBtn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                if (!isFullscreen()) {
                    enterFullscreen().then(updateIcon).catch(err => {
                        console.warn('Fullscreen request failed:', err);
                    });
                } else {
                    exitFullscreen().then(updateIcon).catch(err => {
                        console.warn('Exit fullscreen failed:', err);
                    });
                }
            });

            document.addEventListener('fullscreenchange', updateIcon);
            document.addEventListener('webkitfullscreenchange', updateIcon);
            document.addEventListener('mozfullscreenchange', updateIcon);
            document.addEventListener('MSFullscreenChange', updateIcon);
        }
    })();
</script>

<?php $this->load->view('common/modern_notice_modal'); ?>
