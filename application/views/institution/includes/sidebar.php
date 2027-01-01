<?php
$current_page = $this->uri->segment(2);
if (empty($current_page)) {
    $current_page = 'dashboard';
}

$inst_name = !empty($institution->school_name) ? $institution->school_name : 'Institution Portal';
$inst_branch = !empty($institution->branch_name) ? $institution->branch_name : 'Main Branch';
$inst_logo = !empty($institution->logo) ? $institution->logo : '';
$inst_favicon = !empty($institution->favicon) ? $institution->favicon : '';
$sess_employee_name = $this->session->userdata('employee_name');
$sess_employee_id   = $this->session->userdata('institution_employee_id');

$admin_display = !empty($sess_employee_name) ? $sess_employee_name : (!empty($institution->admin_username) ? $institution->admin_username : 'Institute Admin');
$admin_email   = !empty($sess_employee_id) ? ('Role: ' . (!empty($this->session->userdata('institution_role')) ? ucfirst($this->session->userdata('institution_role')) : 'Staff')) : (!empty($institution->email) ? $institution->email : 'admin@institution.edu');

// Role Permission Check Helper for Navigation
$is_super_admin = ($this->session->userdata('role') === 'super_admin');
$user_role_id = $this->session->userdata('institution_role_id');
$user_inst_role = $this->session->userdata('institution_role');
$user_emp_id = $this->session->userdata('institution_employee_id');

// Super Admin or master institution owner (non-employee) has root unrestricted access
$is_super_or_inst_admin = ($is_super_admin || ($user_inst_role === 'institution_admin' && empty($user_emp_id) && empty($user_role_id)) || (empty($user_emp_id) && empty($user_role_id)));

// Fetch all permitted module keys once for the role
$allowed_modules_set = array();
if (!$is_super_or_inst_admin && !empty($user_role_id)) {
    $ci =& get_instance();
    $perm_rows = $ci->db->select('module_key')
        ->where('role_id', intval($user_role_id))
        ->where('can_view', 1)
        ->get('institution_role_permissions')
        ->result_array();
    foreach ($perm_rows as $prow) {
        $allowed_modules_set[$prow['module_key']] = true;
    }
}

// Check institution subscription plan and enabled package modules
$ci =& get_instance();
$main_inst_sb = $institution;
if (!empty($institution->parent_id) && $institution->parent_id > 0 && isset($ci->Institution_model)) {
    $main_inst_sb = $ci->Institution_model->get_by_id($institution->parent_id) ?: $institution;
}

$is_sub_expired_sb = false;
$plan_allowed_modules_lookup = null; // null means no module restriction (e.g. super admin or legacy plan with no restrictions)

if ($main_inst_sb) {
    if (!empty($main_inst_sb->status) && $main_inst_sb->status === 'expired') {
        $is_sub_expired_sb = true;
    } elseif (!empty($main_inst_sb->end_date) && strtotime($main_inst_sb->end_date . ' 23:59:59') < time()) {
        $is_sub_expired_sb = true;
    }

    // Load package plan modules
    if (!empty($main_inst_sb->plan_id)) {
        $inst_plan = $ci->db->get_where('plans', array('id' => $main_inst_sb->plan_id))->row();
        if ($inst_plan && !empty($inst_plan->modules)) {
            $parsed_mods = json_decode($inst_plan->modules, true);
            if (is_array($parsed_mods)) {
                $plan_allowed_modules_lookup = array();
                foreach ($parsed_mods as $pm) {
                    $plan_allowed_modules_lookup[strtolower(trim($pm))] = true;
                }
            }
        }
    }
}

// Map role permission module keys to their respective Plan Module package names
$perm_to_plan_module_map = array(
    // Alumni
    'alumni_manage'                   => 'Alumni',
    'alumni_events'                   => 'Alumni',

    // Attachments Book
    'attach_book'                     => 'Attachments Book',
    'attach_type'                     => 'Attachments Book',

    // Attendance
    'att_student'                     => 'Attendance',
    'att_employee'                    => 'Attendance',
    'att_exam'                        => 'Attendance',
    'att_report_student'              => 'Attendance',
    'att_report_employee'             => 'Attendance',
    'att_report_exam'                 => 'Attendance',

    // Bulk Sms And Email
    'comm_sms_credit'                 => 'Bulk Sms And Email',
    'comm_sendsmsmail'                => 'Bulk Sms And Email',
    'comm_template'                   => 'Bulk Sms And Email',
    'comm_reports'                    => 'Bulk Sms And Email',
    'comm_student_birthday'           => 'Bulk Sms And Email',
    'comm_staff_birthday'             => 'Bulk Sms And Email',

    // Card Management
    'card_template'                   => 'Card Management',
    'card_generate_student'           => 'Card Management',
    'card_generate_employee'          => 'Card Management',
    'card_admit_template'             => 'Card Management',
    'card_generate_admit'             => 'Card Management',

    // Certificate
    'cert_generate_student'           => 'Certificate',
    'cert_generate_employee'          => 'Certificate',

    // Custom Domain
    'domain_request'                  => 'Custom Domain',

    // Events
    'events_list'                     => 'Events',
    'events_type'                     => 'Events',

    // Homework
    'homework_list'                   => 'Homework',
    'homework_evaluate'               => 'Homework',
    'homework_report'                 => 'Homework',

    // Hostel
    'hostel_list'                     => 'Hostel',
    'hostel_category'                 => 'Hostel',
    'hostel_room'                     => 'Hostel',
    'hostel_allocation'               => 'Hostel',

    // Human Resource
    'hr_salary_template'              => 'Human Resource',
    'hr_salary_assign'                => 'Human Resource',
    'hr_salary_payment'               => 'Human Resource',
    'hr_salary_summary'               => 'Human Resource',
    'hr_advance_salary'               => 'Human Resource',
    'hr_advance_manage'               => 'Human Resource',
    'hr_advance_request'              => 'Human Resource',
    'hr_leave_category'               => 'Human Resource',
    'hr_leave_request'                => 'Human Resource',
    'hr_leave_manage'                 => 'Human Resource',
    'hr_award'                        => 'Human Resource',
    'hr_leave_reports'                => 'Human Resource',

    // Inventory
    'inventory_product'               => 'Inventory',
    'inventory_category'              => 'Inventory',
    'inventory_store'                 => 'Inventory',
    'inventory_supplier'              => 'Inventory',
    'inventory_unit'                  => 'Inventory',
    'inventory_purchase'              => 'Inventory',
    'inventory_purchase_pay'          => 'Inventory',
    'inventory_sales'                 => 'Inventory',
    'inventory_sales_pay'             => 'Inventory',
    'inventory_issue'                 => 'Inventory',
    'inventory_report'                => 'Inventory',

    // Library
    'library_book'                    => 'Library',
    'library_category'                => 'Library',
    'library_manage'                  => 'Library',
    'library_request'                 => 'Library',

    // Live Class
    'live_class'                      => 'Live Class',
    'live_class_reports'              => 'Live Class',
    'setting_live_config'             => 'Live Class',

    // Office Accounting
    'acc_account'                     => 'Office Accounting',
    'acc_deposit'                     => 'Office Accounting',
    'acc_expense'                     => 'Office Accounting',
    'acc_transactions'                => 'Office Accounting',
    'acc_voucher_head'                => 'Office Accounting',
    'acc_reports'                     => 'Office Accounting',

    // Online Exam
    'online_exam'                     => 'Online Exam',
    'online_question_bank'            => 'Online Exam',
    'online_add_questions'            => 'Online Exam',
    'online_question_group'           => 'Online Exam',
    'online_exam_result'              => 'Online Exam',
    'online_position_gen'             => 'Online Exam',

    // Reception
    'reception_enquiry'               => 'Reception',
    'reception_postal'                => 'Reception',
    'reception_call_log'              => 'Reception',
    'reception_visitor'               => 'Reception',
    'reception_complaint'             => 'Reception',
    'reception_config'                => 'Reception',

    // Student Accounting
    'fees_type'                       => 'Student Accounting',
    'fees_group'                      => 'Student Accounting',
    'fees_fine'                       => 'Student Accounting',
    'fees_allocation'                 => 'Student Accounting',
    'fees_collect'                    => 'Student Accounting',
    'fees_reminder'                   => 'Student Accounting',
    'fees_due_invoice'                => 'Student Accounting',
    'fees_invoice'                    => 'Student Accounting',
    'fees_reports'                    => 'Student Accounting',
    'fees_revert'                     => 'Student Accounting',
    'fees_offline_payment'            => 'Student Accounting',
    'fees_offline_type'               => 'Student Accounting',

    // Transport
    'transport_route'                 => 'Transport',
    'transport_vehicle'               => 'Transport',
    'transport_stoppage'              => 'Transport',
    'transport_assign'                => 'Transport',
    'transport_allocation'            => 'Transport',
    'transport_fees_setup'            => 'Transport',

    // Website / Frontend CMS
    'frontend_setting'                => 'Website',
    'frontend_menu'                   => 'Website',
    'frontend_section'                => 'Website',
    'frontend_page'                   => 'Website',
    'frontend_slider'                 => 'Website',
    'frontend_features'               => 'Website',
    'frontend_testimonial'            => 'Website',
    'frontend_services'               => 'Website',
    'frontend_faq'                    => 'Website',
    'frontend_gallery'                => 'Website',
    'frontend_gallery_cat'            => 'Website',
    'frontend_news'                   => 'Website',

    // Academic
    'academic_classes'                => 'Academic',
    'academic_section'                => 'Academic',
    'academic_assign_class_teacher'   => 'Academic',
    'academic_subject'                => 'Academic',
    'academic_class_timetable'        => 'Academic',
    'academic_teacher_timetable'      => 'Academic',
    'student_promotion'               => 'Academic',
    'syllabus'                        => 'Academic',
    'question_paper'                  => 'Academic',

    // Admission
    'student_online_admission'        => 'Admission',
    'student_multiple_import'         => 'Admission',
    'student_category'                => 'Admission',

    // Student List
    'student_list'                    => 'Student List',

    // Parents
    'parent_list'                     => 'Parents',

    // Employee
    'employee_list'                   => 'Employee',
    'employee_department'             => 'Employee',
    'employee_designation'            => 'Employee',

    // Exam Master
    'exam_list'                       => 'Exam Master',
    'exam_term'                       => 'Exam Master',
    'exam_hall'                       => 'Exam Master',
    'exam_timetable'                  => 'Exam Master',
    'exam_mark'                       => 'Exam Master',
    'exam_grade'                      => 'Exam Master',
    'exam_distribution'               => 'Exam Master',
    'exam_report_card'                => 'Exam Master',
    'exam_tabulation_sheet'           => 'Exam Master',
    'exam_progress_reports'           => 'Exam Master',
    'exam_generate_position'          => 'Exam Master',
    'exam_marksheet_template'         => 'Exam Master',

    // Message
    'mailbox'                         => 'Message',

    // Reports
    'report_student'                  => 'Reports',
    'report_fees'                     => 'Reports',
    'report_financial'                => 'Reports',
    'report_attendance'               => 'Reports',
    'report_human_resource'           => 'Reports',
    'report_examination'              => 'Reports',
    'report_inventory'                => 'Reports',

    // File Manager
    'file_manager'                    => 'File Manager',

    // Settings
    'setting_school'                  => 'Settings',
    'setting_global'                  => 'Settings',
    'setting_payment'                 => 'Settings',
    'setting_email'                   => 'Settings',
    'setting_whatsapp'                => 'Settings',
    'setting_cron'                    => 'Settings'
);

// Helper closure to verify if module is permitted for current role AND active package plan
$can_view_module = function($module_keys) use ($is_super_or_inst_admin, $user_emp_id, $user_role_id, $allowed_modules_set, $plan_allowed_modules_lookup, $perm_to_plan_module_map) {
    if (!is_array($module_keys)) {
        $module_keys = array($module_keys);
    }

    // Step 1: Package Plan Check (applies to institution admin & staff alike; super admin bypasses)
    if ($plan_allowed_modules_lookup !== null) {
        $has_plan_access = false;
        foreach ($module_keys as $m) {
            // If this permission belongs to a package-controlled module, check if plan has it enabled
            if (isset($perm_to_plan_module_map[$m])) {
                $req_pkg_module = strtolower(trim($perm_to_plan_module_map[$m]));
                if (!empty($plan_allowed_modules_lookup[$req_pkg_module])) {
                    $has_plan_access = true;
                    break;
                }
            } else {
                // Core/basic module not restricted by package plan
                $has_plan_access = true;
                break;
            }
        }
        if (!$has_plan_access) {
            return false;
        }
    }

    // Step 2: Role Permission Check
    if ($is_super_or_inst_admin) {
        return true;
    }
    // Hard role check: any staff/employee without a role assigned is denied
    if (!empty($user_emp_id) && empty($user_role_id)) {
        return false;
    }
    foreach ($module_keys as $m) {
        if (!empty($allowed_modules_set[$m])) {
            return true;
        }
    }
    return false;
};
?>
<!-- Institution Sidebar Navigation -->
<aside class="sidebar">

    <!-- Sidebar Brand & Toggle Header (Desktop & Mobile) -->
    <div class="sidebar-brand-header">
        <a href="<?php echo site_url('institution/dashboard'); ?>" class="sidebar-brand-link" title="<?php echo htmlspecialchars($inst_name); ?>">
            <?php if (!empty($inst_logo) && file_exists(FCPATH . 'uploads/' . $inst_logo)): ?>
                <div class="sidebar-brand-img-wrap">
                    <img class="sidebar-brand-img" src="<?php echo base_url('uploads/' . $inst_logo); ?>" alt="<?php echo htmlspecialchars($inst_name); ?>">
                </div>
            <?php else: ?>
                <div class="sidebar-brand-logo">
                    <?php if (!empty($inst_favicon) && file_exists(FCPATH . 'uploads/' . $inst_favicon)): ?>
                        <img src="<?php echo base_url('uploads/' . $inst_favicon); ?>" alt="<?php echo htmlspecialchars($inst_name); ?>">
                    <?php else: ?>
                        <i class="fa-solid fa-graduation-cap"></i>
                    <?php endif; ?>
                </div>
                <div class="sidebar-brand-info">
                    <h5 class="sidebar-brand-title"><?php echo htmlspecialchars($inst_name); ?></h5>
                    <p class="sidebar-brand-subtitle"><?php echo htmlspecialchars($inst_branch); ?></p>
                </div>
            <?php endif; ?>
        </a>

        <!-- Mobile Sidebar Close Button -->
        <button type="button" class="mobile-sidebar-close-btn" id="mobileSidebarCloseBtn" title="Close Menu" aria-label="Close menu">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>

    <!-- Desktop Sidebar Floating Edge Toggle Button -->
    <button type="button" class="sidebar-edge-toggle-btn" id="sidebarToggleBtn" title="Toggle Sidebar" aria-label="Toggle Sidebar">
        <i class="fa-solid fa-chevron-left"></i>
    </button>

    <?php if ($is_super_admin): ?>
    <div style="margin-bottom: 12px;">
        <a href="<?php echo site_url('admin/institutions'); ?>" class="sidebar-superadmin-return-btn" title="Return to Super Admin">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Return to Super Admin</span>
        </a>
    </div>
    <?php endif; ?>

    <!-- Search Input -->
    <?php if (!$is_sub_expired_sb): ?>
    <div class="sidebar-search">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="text" id="menuSearchInput" placeholder="Search menu...">
    </div>
    <?php else: ?>
    <div style="margin: 12px 14px; background: #fee2e2; border: 1px solid #f87171; color: #991b1b; padding: 12px 14px; border-radius: 10px; font-size: 12px; font-weight: 700; text-align: center;">
        <i class="fa-solid fa-triangle-exclamation" style="color: #dc2626;"></i> Subscription Expired!
        <div style="font-size: 11px; font-weight: 500; margin-top: 3px; color: #b91c1c;">All services are locked.</div>
    </div>
    <?php endif; ?>

    <!-- System Menu Links -->
    <ul class="menu-list">

        <?php if ($is_sub_expired_sb): ?>
        <!-- Subscription & Plans (Only shown here when expired to allow renewal) -->
        <li class="menu-item <?php echo ($current_page == 'subscription') ? 'active' : ''; ?>">
            <a href="<?php echo site_url('institution/subscription'); ?>" class="menu-link" style="background: #fee2e2; color: #991b1b; font-weight: 800; border: 1px solid #fca5a5;">
                <div class="menu-link-left">
                    <i class="fa-solid fa-box-archive" style="color: #dc2626;"></i>
                    <span>Subscription &amp; Plans</span>
                </div>
                <span style="background: #dc2626; color: #fff; font-size: 10px; font-weight: 800; padding: 2px 6px; border-radius: 4px;">EXPIRED</span>
            </a>
        </li>
        <?php endif; ?>

        <?php if (!$is_sub_expired_sb): ?>
        <div class="menu-category-title">Main Navigation</div>

        <!-- Dashboard -->
        <li class="menu-item <?php echo ($current_page == 'dashboard') ? 'active' : ''; ?>">
            <a href="<?php echo site_url('institution/dashboard'); ?>" class="menu-link">
                <div class="menu-link-left">
                    <i class="fa-solid fa-border-all"></i>
                    <span>Dashboard</span>
                </div>
            </a>
        </li>


        <!-- Reception Dropdown Menu (Right after Dashboard) -->
        <?php 
        $reception_perms = array('reception_enquiry', 'reception_postal', 'reception_call_log', 'reception_visitor', 'reception_complaint', 'reception_config');
        if ($can_view_module($reception_perms)):
            $reception_pages = array('reception_enquiry', 'reception_postal', 'reception_calls', 'reception_visitors', 'reception_complaints', 'reception_config');
            $is_reception_active = in_array($current_page, $reception_pages);
        ?>
        <li class="menu-item <?php echo $is_reception_active ? 'open active' : ''; ?>">
            <div class="menu-link" id="receptionToggle" style="cursor: pointer;">
                <div class="menu-link-left">
                    <i class="fa-solid fa-users-rectangle" style="color: #f59e0b;"></i>
                    <span style="font-weight: 700;">Reception</span>
                </div>
                <i class="fa-solid fa-chevron-down" style="font-size: 10px;"></i>
            </div>
            <ul class="submenu" style="<?php echo $is_reception_active ? 'display: block;' : ''; ?> padding-left: 20px; margin-top: 6px;">
                <?php if ($can_view_module('reception_enquiry')): ?>
                <li>
                    <a href="<?php echo site_url('institution/reception_enquiry'); ?>" class="submenu-link <?php echo ($current_page == 'reception_enquiry') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-play" style="font-size: 9px; color: #f59e0b;"></i> Admission Enquiry
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('reception_postal')): ?>
                <li>
                    <a href="<?php echo site_url('institution/reception_postal'); ?>" class="submenu-link <?php echo ($current_page == 'reception_postal') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-play" style="font-size: 9px; color: #f59e0b;"></i> Postal Record
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('reception_call_log')): ?>
                <li>
                    <a href="<?php echo site_url('institution/reception_calls'); ?>" class="submenu-link <?php echo ($current_page == 'reception_calls') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-play" style="font-size: 9px; color: #f59e0b;"></i> Call Log
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('reception_visitor')): ?>
                <li>
                    <a href="<?php echo site_url('institution/reception_visitors'); ?>" class="submenu-link <?php echo ($current_page == 'reception_visitors') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-play" style="font-size: 9px; color: #f59e0b;"></i> Visitor Log
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('reception_complaint')): ?>
                <li>
                    <a href="<?php echo site_url('institution/reception_complaints'); ?>" class="submenu-link <?php echo ($current_page == 'reception_complaints') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-play" style="font-size: 9px; color: #f59e0b;"></i> Complaint
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('reception_config')): ?>
                <li>
                    <a href="<?php echo site_url('institution/reception_config'); ?>" class="submenu-link <?php echo ($current_page == 'reception_config') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-play" style="font-size: 9px; color: #f59e0b;"></i> Config Reception
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </li>
        <?php endif; ?>


        <div class="menu-category-title">Students &amp; Admissions</div>

        <!-- Admission Dropdown Menu (Matches User Screenshot) -->
        <?php 
        $admission_perms = array('student_online_admission', 'student_multiple_import', 'student_category');
        if ($can_view_module($admission_perms)):
            $admission_pages = array('admission_create', 'admission_online', 'admission_import', 'admission_category', 'admissions');
            $is_admission_active = in_array($current_page, $admission_pages);
        ?>
        <li class="menu-item <?php echo $is_admission_active ? 'open active' : ''; ?>">
            <div class="menu-link" id="admissionToggle" style="cursor: pointer;">
                <div class="menu-link-left">
                    <i class="fa-solid fa-pen-to-square" style="color: #f59e0b;"></i>
                    <span style="font-weight: 700;">Admission</span>
                </div>
                <i class="fa-solid fa-chevron-down" style="font-size: 10px;"></i>
            </div>
            <ul class="submenu" style="<?php echo $is_admission_active ? 'display: block;' : ''; ?> padding-left: 20px; margin-top: 6px;">
                <?php if ($can_view_module('student_list')): ?>
                <li>
                    <a href="<?php echo site_url('institution/admission_create'); ?>" class="submenu-link <?php echo in_array($current_page, array('admission_create', 'admissions')) ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-play" style="font-size: 9px; color: #f59e0b;"></i> Create Admission
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('student_online_admission')): ?>
                <li>
                    <a href="<?php echo site_url('institution/admission_online'); ?>" class="submenu-link <?php echo ($current_page == 'admission_online') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-play" style="font-size: 9px; color: #f59e0b;"></i> Online Admission
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module(array('student_multiple_import', 'student_list'))): ?>
                <li>
                    <a href="<?php echo site_url('institution/admission_import'); ?>" class="submenu-link <?php echo ($current_page == 'admission_import') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-play" style="font-size: 9px; color: #f59e0b;"></i> Multiple Import
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('student_category')): ?>
                <li>
                    <a href="<?php echo site_url('institution/admission_category'); ?>" class="submenu-link <?php echo ($current_page == 'admission_category') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-play" style="font-size: 9px; color: #f59e0b;"></i> Category
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </li>
        <?php endif; ?>


        <!-- Student Details Menu -->
        <?php if ($can_view_module('student_list')): 
            $student_pages = array('student_list', 'student_edit');
            $is_student_active = in_array($current_page, $student_pages);
        ?>
        <li class="menu-item <?php echo $is_student_active ? 'active' : ''; ?>">
            <a href="<?php echo site_url('institution/student_list'); ?>" class="menu-link" style="text-decoration: none;">
                <div class="menu-link-left">
                    <i class="fa-solid fa-graduation-cap" style="color: #f59e0b;"></i>
                    <span style="font-weight: 700;">Student List</span>
                </div>
            </a>
        </li>
        <?php endif; ?>


        <!-- Parents Menu (Direct link to Parents List) -->
        <?php if ($can_view_module('parent_list')): 
            $parent_pages = array('parents_list', 'parent_add');
            $is_parents_active = in_array($current_page, $parent_pages);
        ?>
        <li class="menu-item <?php echo $is_parents_active ? 'active' : ''; ?>">
            <a href="<?php echo site_url('institution/parents_list'); ?>" class="menu-link" style="text-decoration: none;">
                <div class="menu-link-left">
                    <i class="fa-solid fa-user-plus" style="color: #f59e0b;"></i>
                    <span style="font-weight: 700;">Parents</span>
                </div>
            </a>
        </li>
        <?php endif; ?>


        <div class="menu-category-title">Academics &amp; Classrooms</div>

        <!-- Academic Management Dropdown Menu -->
        <?php 
        $academic_perms = array('academic_classes', 'academic_section', 'academic_assign_class_teacher', 'academic_subject', 'syllabus', 'academic_class_timetable', 'academic_teacher_timetable', 'student_promotion');
        if ($can_view_module($academic_perms)):
            $academic_pages = array('academic_classes', 'academic_class', 'academic_assign_class_teacher', 'assign_class_teacher', 'academic_subjects', 'academic_subject', 'syllabus', 'syllabus_print', 'class_schedule', 'bulk_class_schedule', 'teacher_schedule', 'academic_promotion');
            $is_academic_active = in_array($current_page, $academic_pages);
        ?>
        <li class="menu-item <?php echo $is_academic_active ? 'open active' : ''; ?>">
            <div class="menu-link" id="academicToggle" style="cursor: pointer;">
                <div class="menu-link-left">
                    <i class="fa-solid fa-graduation-cap" style="color: #f59e0b;"></i>
                    <span style="font-weight: 700;">Academic</span>
                </div>
                <i class="fa-solid fa-chevron-down" style="font-size: 10px;"></i>
            </div>
            <ul class="submenu" style="<?php echo $is_academic_active ? 'display: block;' : ''; ?> padding-left: 20px; margin-top: 6px;">
                <?php if ($can_view_module(array('academic_classes', 'academic_section'))): ?>
                <li>
                    <a href="<?php echo site_url('institution/academic_classes'); ?>" class="submenu-link <?php echo in_array($current_page, array('academic_classes', 'academic_class')) ? 'active' : ''; ?>" style="display: flex; align-items: center; justify-content: space-between; font-weight: 600; padding: 7px 10px;">
                        <span style="display: flex; align-items: center; gap: 8px;">
                            <i class="fa-solid fa-list-check" style="font-size: 11px; color: #f59e0b;"></i> Class & Section
                        </span>
                        <i class="fa-solid fa-plus" style="font-size: 9px; opacity: 0.6;"></i>
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('academic_assign_class_teacher')): ?>
                <li>
                    <a href="<?php echo site_url('institution/academic_assign_class_teacher'); ?>" class="submenu-link <?php echo in_array($current_page, array('academic_assign_class_teacher', 'assign_class_teacher')) ? 'active' : ''; ?>" style="display: flex; align-items: center; justify-content: space-between; font-weight: 600; padding: 7px 10px;">
                        <span style="display: flex; align-items: center; gap: 8px;">
                            <i class="fa-solid fa-user-tie" style="font-size: 11px; color: #f59e0b;"></i> Assign Class Teacher
                        </span>
                        <i class="fa-solid fa-plus" style="font-size: 9px; opacity: 0.6;"></i>
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('academic_subject')): ?>
                <li>
                    <a href="<?php echo site_url('institution/academic_subjects'); ?>" class="submenu-link <?php echo in_array($current_page, array('academic_subjects', 'academic_subject')) ? 'active' : ''; ?>" style="display: flex; align-items: center; justify-content: space-between; font-weight: 600; padding: 7px 10px;">
                        <span style="display: flex; align-items: center; gap: 8px;">
                            <i class="fa-solid fa-book-open" style="font-size: 11px; color: #f59e0b;"></i> Subject
                        </span>
                        <i class="fa-solid fa-plus" style="font-size: 9px; opacity: 0.6;"></i>
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module(array('syllabus', 'academic_subject'))): ?>
                <li>
                    <a href="<?php echo site_url('institution/syllabus'); ?>" class="submenu-link <?php echo in_array($current_page, array('syllabus', 'syllabus_print')) ? 'active' : ''; ?>" style="display: flex; align-items: center; justify-content: space-between; font-weight: 600; padding: 7px 10px;">
                        <span style="display: flex; align-items: center; gap: 8px;">
                            <i class="fa-solid fa-book-open-reader" style="font-size: 11px; color: #f59e0b;"></i> Syllabus
                        </span>
                        <i class="fa-solid fa-plus" style="font-size: 9px; opacity: 0.6;"></i>
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('academic_class_timetable')): ?>
                <li>
                    <a href="<?php echo site_url('institution/class_schedule'); ?>" class="submenu-link <?php echo ($current_page == 'class_schedule') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-dna" style="font-size: 11px; color: #f59e0b;"></i> Class Schedule
                    </a>
                </li>
                <li>
                    <a href="<?php echo site_url('institution/bulk_class_schedule'); ?>" class="submenu-link <?php echo ($current_page == 'bulk_class_schedule') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-table-list" style="font-size: 11px; color: #f59e0b;"></i> Bulk Routine Editor
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('academic_teacher_timetable')): ?>
                <li>
                    <a href="<?php echo site_url('institution/teacher_schedule'); ?>" class="submenu-link <?php echo ($current_page == 'teacher_schedule') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-chalkboard-user" style="font-size: 11px; color: #f59e0b;"></i> Teacher Schedule
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module(array('student_promotion', 'academic_classes'))): ?>
                <li>
                    <a href="<?php echo site_url('institution/academic_promotion'); ?>" class="submenu-link <?php echo ($current_page == 'academic_promotion') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-bolt" style="font-size: 11px; color: #f59e0b;"></i> Promotion
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </li>
        <?php endif; ?>

        <!-- Attendance Dropdown Menu (Matches User Screenshot) -->
        <?php if ($can_view_module(array('att_student', 'att_employee', 'att_exam', 'att_report_student', 'att_report_employee', 'att_report_exam'))): ?>
        <?php 
        $attendance_pages = array('attendance_student', 'attendance_subject', 'attendance_employee', 'attendance_exam');
        $is_attendance_active = in_array($current_page, $attendance_pages);
        ?>
        <li class="menu-item <?php echo $is_attendance_active ? 'open active' : ''; ?>">
            <div class="menu-link" id="attendanceToggle" style="cursor: pointer;">
                <div class="menu-link-left">
                    <i class="fa-solid fa-chart-simple" style="color: #f59e0b; font-size: 14px;"></i>
                    <span>Attendance</span>
                </div>
                <i class="fa-solid fa-chevron-down" style="font-size: 10px;"></i>
            </div>
            <ul class="submenu" style="<?php echo $is_attendance_active ? 'display: block;' : ''; ?> padding-left: 20px; margin-top: 6px;">
                <?php if ($can_view_module(array('att_student', 'att_report_student'))): ?>
                <li>
                    <a href="<?php echo site_url('institution/attendance_student'); ?>" class="submenu-link <?php echo ($current_page == 'attendance_student') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-caret-right" style="font-size: 11px; color: #f59e0b;"></i> Student
                    </a>
                </li>
                <li>
                    <a href="<?php echo site_url('institution/attendance_subject'); ?>" class="submenu-link <?php echo ($current_page == 'attendance_subject') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-caret-right" style="font-size: 11px; color: #f59e0b;"></i> Subject Wise
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module(array('att_employee', 'att_report_employee'))): ?>
                <li>
                    <a href="<?php echo site_url('institution/attendance_employee'); ?>" class="submenu-link <?php echo ($current_page == 'attendance_employee') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-caret-right" style="font-size: 11px; color: #f59e0b;"></i> Employee
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module(array('att_exam', 'att_report_exam'))): ?>
                <li>
                    <a href="<?php echo site_url('institution/attendance_exam'); ?>" class="submenu-link <?php echo ($current_page == 'attendance_exam') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-caret-right" style="font-size: 11px; color: #f59e0b;"></i> Exam
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </li>
        <?php endif; ?>


        <!-- Homework Dropdown Menu (Matches User Screenshot) -->
        <?php 
        $homework_perms = array('homework_list', 'homework_evaluate', 'homework_report');
        if ($can_view_module($homework_perms)):
            $homework_pages = array('homework', 'homework_evaluation');
            $is_homework_active = in_array($current_page, $homework_pages);
        ?>
        <li class="menu-item <?php echo $is_homework_active ? 'open active' : ''; ?>">
            <div class="menu-link" id="homeworkToggle" style="cursor: pointer;">
                <div class="menu-link-left">
                    <i class="fa-solid fa-pen-to-square" style="color: #f59e0b; font-size: 14px;"></i>
                    <span>Homework</span>
                </div>
                <i class="fa-solid fa-chevron-down" style="font-size: 10px;"></i>
            </div>
            <ul class="submenu" style="<?php echo $is_homework_active ? 'display: block;' : ''; ?> padding-left: 20px; margin-top: 6px;">
                <?php if ($can_view_module('homework_list')): ?>
                <li>
                    <a href="<?php echo site_url('institution/homework'); ?>" class="submenu-link <?php echo ($current_page == 'homework') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-play" style="font-size: 9px; color: #f59e0b;"></i> Homework
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module(array('homework_evaluate', 'homework_report'))): ?>
                <li>
                    <a href="<?php echo site_url('institution/homework_evaluation'); ?>" class="submenu-link <?php echo ($current_page == 'homework_evaluation') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-play" style="font-size: 9px; color: #f59e0b;"></i> Evaluation Report
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </li>
        <?php endif; ?>



        <!-- Live Class Rooms Dropdown Menu (Matches User Screenshot) -->
        <?php 
        $live_class_perms = array('live_class', 'live_class_reports');
        if ($can_view_module($live_class_perms)):
            $live_class_pages = array('live_class_rooms', 'live_class_reports');
            $is_live_class_active = in_array($current_page, $live_class_pages);
        ?>
        <li class="menu-item <?php echo $is_live_class_active ? 'open active' : ''; ?>">
            <div class="menu-link" id="liveClassToggle" style="cursor: pointer;">
                <div class="menu-link-left">
                    <i class="fa-solid fa-headset" style="color: #f59e0b; font-size: 14px;"></i>
                    <span>Live Class Rooms</span>
                </div>
                <i class="fa-solid fa-chevron-down" style="font-size: 10px;"></i>
            </div>
            <ul class="submenu" style="<?php echo $is_live_class_active ? 'display: block;' : ''; ?> padding-left: 20px; margin-top: 6px;">
                <?php if ($can_view_module('live_class')): ?>
                <li>
                    <a href="<?php echo site_url('institution/live_class_rooms'); ?>" class="submenu-link <?php echo ($current_page == 'live_class_rooms') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-play" style="font-size: 9px; color: #f59e0b;"></i> Live Class Rooms
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('live_class_reports')): ?>
                <li>
                    <a href="<?php echo site_url('institution/live_class_reports'); ?>" class="submenu-link <?php echo ($current_page == 'live_class_reports') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-play" style="font-size: 9px; color: #f59e0b;"></i> Live Class Reports
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </li>
        <?php endif; ?>


        <!-- Attachments Book Dropdown Menu (Matches User Screenshot) -->
        <?php 
        $attachment_perms = array('attach_book', 'attach_type');
        if ($can_view_module($attachment_perms)):
            $attachment_pages = array('upload_content', 'attachment_type');
            $is_attachment_active = in_array($current_page, $attachment_pages);
        ?>
        <li class="menu-item <?php echo $is_attachment_active ? 'open active' : ''; ?>">
            <div class="menu-link" id="attachmentsToggle" style="cursor: pointer;">
                <div class="menu-link-left">
                    <i class="fa-solid fa-cloud-arrow-up" style="color: #f59e0b; font-size: 14px;"></i>
                    <span>Attachments Book</span>
                </div>
                <i class="fa-solid fa-chevron-down" style="font-size: 10px;"></i>
            </div>
            <ul class="submenu" style="<?php echo $is_attachment_active ? 'display: block;' : ''; ?> padding-left: 20px; margin-top: 6px;">
                <?php if ($can_view_module('attach_book')): ?>
                <li>
                    <a href="<?php echo site_url('institution/upload_content'); ?>" class="submenu-link <?php echo ($current_page == 'upload_content') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-play" style="font-size: 9px; color: #f59e0b;"></i> Upload Content
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('attach_type')): ?>
                <li>
                    <a href="<?php echo site_url('institution/attachment_type'); ?>" class="submenu-link <?php echo ($current_page == 'attachment_type') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-play" style="font-size: 9px; color: #f59e0b;"></i> Attachment Type
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </li>
        <?php endif; ?>


        <!-- Library Dropdown Menu (Matches User Screenshot) -->
        <?php if ($can_view_module(array('library_book', 'library_category', 'library_manage', 'library_request'))): ?>
        <?php 
        $library_pages = array('library_books', 'library_categories', 'library_my_issued', 'library_issue_return');
        $is_library_active = in_array($current_page, $library_pages);
        ?>
        <li class="menu-item <?php echo $is_library_active ? 'open active' : ''; ?>">
            <div class="menu-link" id="libraryToggle" style="cursor: pointer;">
                <div class="menu-link-left">
                    <i class="fa-solid fa-book-bookmark" style="color: #f59e0b; font-size: 14px;"></i>
                    <span>Library</span>
                </div>
                <i class="fa-solid fa-chevron-down" style="font-size: 10px;"></i>
            </div>
            <ul class="submenu" style="<?php echo $is_library_active ? 'display: block;' : ''; ?> padding-left: 20px; margin-top: 6px;">
                <?php if ($can_view_module('library_book')): ?>
                <li>
                    <a href="<?php echo site_url('institution/library_books'); ?>" class="submenu-link <?php echo ($current_page == 'library_books') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-caret-right" style="font-size: 11px; color: #f59e0b;"></i> Books
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('library_category')): ?>
                <li>
                    <a href="<?php echo site_url('institution/library_categories'); ?>" class="submenu-link <?php echo ($current_page == 'library_categories') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-caret-right" style="font-size: 11px; color: #f59e0b;"></i> Books Category
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module(array('library_manage', 'library_request', 'library_book'))): ?>
                <li>
                    <a href="<?php echo site_url('institution/library_my_issued'); ?>" class="submenu-link <?php echo ($current_page == 'library_my_issued') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-caret-right" style="font-size: 11px; color: #f59e0b;"></i> My Issued Book
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module(array('library_manage', 'library_book'))): ?>
                <li>
                    <a href="<?php echo site_url('institution/library_issue_return'); ?>" class="submenu-link <?php echo ($current_page == 'library_issue_return') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-caret-right" style="font-size: 11px; color: #f59e0b;"></i> Book Issue/return
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </li>
        <?php endif; ?>


        <div class="menu-category-title">Examinations &amp; Records</div>

        <!-- Exam Master Dropdown Menu (Matches User Screenshot) -->
        <?php if ($can_view_module(array('exam_list', 'exam_timetable', 'exam_mark', 'exam_term', 'exam_hall', 'exam_grade', 'exam_distribution', 'exam_report_card', 'exam_tabulation_sheet', 'exam_progress_reports', 'exam_generate_position', 'exam_marksheet_template', 'question_paper'))): ?>
        <?php 
        $exam_pages = array('exam_list', 'exam_schedule', 'exam_marks', 'question_paper', 'question_paper_print');
        $is_exam_active = in_array($current_page, $exam_pages);
        ?>
        <li class="menu-item <?php echo $is_exam_active ? 'open active' : ''; ?>">
            <div class="menu-link" id="examMasterToggle" style="cursor: pointer;">
                <div class="menu-link-left">
                    <i class="fa-solid fa-book-open" style="color: #f59e0b; font-size: 14px;"></i>
                    <span>Exam Master</span>
                </div>
                <i class="fa-solid fa-chevron-down" style="font-size: 10px;"></i>
            </div>
            <ul class="submenu" style="<?php echo $is_exam_active ? 'display: block;' : ''; ?> padding-left: 20px; margin-top: 6px;">
                <?php if ($can_view_module('exam_list')): ?>
                <li>
                    <a href="<?php echo site_url('institution/exam_list'); ?>" class="submenu-link <?php echo ($current_page == 'exam_list') ? 'active' : ''; ?>" style="display: flex; align-items: center; justify-content: space-between; font-weight: 600; padding: 7px 10px;">
                        <span style="display: flex; align-items: center; gap: 8px;">
                            <i class="fa-solid fa-flask" style="font-size: 12px; color: #f59e0b;"></i> Exam
                        </span>
                        <i class="fa-solid fa-plus" style="font-size: 10px; color: #94a3b8;"></i>
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module(array('exam_timetable', 'exam_list'))): ?>
                <li>
                    <a href="<?php echo site_url('institution/exam_schedule'); ?>" class="submenu-link <?php echo ($current_page == 'exam_schedule') ? 'active' : ''; ?>" style="display: flex; align-items: center; justify-content: space-between; font-weight: 600; padding: 7px 10px;">
                        <span style="display: flex; align-items: center; gap: 8px;">
                            <i class="fa-solid fa-dna" style="font-size: 12px; color: #f59e0b;"></i> Exam Schedule
                        </span>
                        <i class="fa-solid fa-plus" style="font-size: 10px; color: #94a3b8;"></i>
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module(array('exam_mark', 'exam_list'))): ?>
                <li>
                    <a href="<?php echo site_url('institution/exam_marks'); ?>" class="submenu-link <?php echo ($current_page == 'exam_marks') ? 'active' : ''; ?>" style="display: flex; align-items: center; justify-content: space-between; font-weight: 600; padding: 7px 10px;">
                        <span style="display: flex; align-items: center; gap: 8px;">
                            <i class="fa-solid fa-pen" style="font-size: 12px; color: #f59e0b;"></i> Marks
                        </span>
                        <i class="fa-solid fa-plus" style="font-size: 10px; color: #94a3b8;"></i>
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module(array('question_paper', 'exam_list'))): ?>
                <li>
                    <a href="<?php echo site_url('institution/question_paper'); ?>" class="submenu-link <?php echo in_array($current_page, array('question_paper', 'question_paper_print')) ? 'active' : ''; ?>" style="display: flex; align-items: center; justify-content: space-between; font-weight: 600; padding: 7px 10px;">
                        <span style="display: flex; align-items: center; gap: 8px;">
                            <i class="fa-solid fa-file-pen" style="font-size: 12px; color: #f59e0b;"></i> Question Paper
                        </span>
                        <i class="fa-solid fa-plus" style="font-size: 10px; color: #94a3b8;"></i>
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </li>
        <?php endif; ?>


        <!-- Online Exam Dropdown Menu (Matches User Screenshot) -->
        <?php if ($can_view_module(array('online_exam', 'online_question_bank', 'online_add_questions', 'online_question_group', 'online_exam_result', 'online_position_gen'))): ?>
        <?php 
        $online_exam_pages = array('online_exam', 'online_question_bank', 'online_question_group', 'online_position_generate', 'online_exam_result');
        $is_online_exam_active = in_array($current_page, $online_exam_pages);
        ?>
        <li class="menu-item <?php echo $is_online_exam_active ? 'open active' : ''; ?>">
            <div class="menu-link" id="onlineExamToggle" style="cursor: pointer;">
                <div class="menu-link-left">
                    <i class="fa-solid fa-desktop" style="color: #f59e0b; font-size: 14px;"></i>
                    <span>Online Exam</span>
                </div>
                <i class="fa-solid fa-chevron-down" style="font-size: 10px;"></i>
            </div>
            <ul class="submenu" style="<?php echo $is_online_exam_active ? 'display: block;' : ''; ?> padding-left: 20px; margin-top: 6px;">
                <?php if ($can_view_module('online_exam')): ?>
                <li>
                    <a href="<?php echo site_url('institution/online_exam'); ?>" class="submenu-link <?php echo ($current_page == 'online_exam') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-caret-right" style="font-size: 11px; color: #f59e0b;"></i> Online Exam
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('online_question_bank')): ?>
                <li>
                    <a href="<?php echo site_url('institution/online_question_bank'); ?>" class="submenu-link <?php echo ($current_page == 'online_question_bank') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-caret-right" style="font-size: 11px; color: #f59e0b;"></i> Question Bank
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('online_question_group')): ?>
                <li>
                    <a href="<?php echo site_url('institution/online_question_group'); ?>" class="submenu-link <?php echo ($current_page == 'online_question_group') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-caret-right" style="font-size: 11px; color: #f59e0b;"></i> Question Group
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('online_position_gen')): ?>
                <li>
                    <a href="<?php echo site_url('institution/online_position_generate'); ?>" class="submenu-link <?php echo ($current_page == 'online_position_generate') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-caret-right" style="font-size: 11px; color: #f59e0b;"></i> Position Generate
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('online_exam_result')): ?>
                <li>
                    <a href="<?php echo site_url('institution/online_exam_result'); ?>" class="submenu-link <?php echo ($current_page == 'online_exam_result') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-caret-right" style="font-size: 11px; color: #f59e0b;"></i> Exam Result
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </li>
        <?php endif; ?>


        <!-- Card Management Dropdown Menu (Matches User Screenshot) -->
        <?php 
        $card_perms = array('card_template', 'card_generate_student', 'card_generate_employee', 'card_admit_template', 'card_generate_admit');
        if ($can_view_module($card_perms)):
            $card_pages = array('card_template', 'card_student', 'card_employee', 'card_admit_template', 'card_generate_admit');
            $is_card_active = in_array($current_page, $card_pages);
        ?>
        <li class="menu-item <?php echo $is_card_active ? 'open active' : ''; ?>">
            <div class="menu-link" id="cardToggle" style="cursor: pointer;">
                <div class="menu-link-left">
                    <i class="fa-solid fa-address-card" style="color: #f59e0b;"></i>
                    <span style="font-weight: 700;">Card Management</span>
                </div>
                <i class="fa-solid fa-chevron-down" style="font-size: 10px;"></i>
            </div>
            <ul class="submenu" style="<?php echo $is_card_active ? 'display: block;' : ''; ?> padding-left: 20px; margin-top: 6px;">
                <?php if ($can_view_module('card_template')): ?>
                <li>
                    <a href="<?php echo site_url('institution/card_template'); ?>" class="submenu-link <?php echo ($current_page == 'card_template') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-play" style="font-size: 9px; color: #f59e0b;"></i> Id Card Templete
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('card_generate_student')): ?>
                <li>
                    <a href="<?php echo site_url('institution/card_student'); ?>" class="submenu-link <?php echo ($current_page == 'card_student') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-play" style="font-size: 9px; color: #f59e0b;"></i> Student Id Card
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('card_generate_employee')): ?>
                <li>
                    <a href="<?php echo site_url('institution/card_employee'); ?>" class="submenu-link <?php echo ($current_page == 'card_employee') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-play" style="font-size: 9px; color: #f59e0b;"></i> Employee Id Card
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('card_admit_template')): ?>
                <li>
                    <a href="<?php echo site_url('institution/card_admit_template'); ?>" class="submenu-link <?php echo ($current_page == 'card_admit_template') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-play" style="font-size: 9px; color: #f59e0b;"></i> Admit Card Templete
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('card_generate_admit')): ?>
                <li>
                    <a href="<?php echo site_url('institution/card_generate_admit'); ?>" class="submenu-link <?php echo ($current_page == 'card_generate_admit') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-play" style="font-size: 9px; color: #f59e0b;"></i> Generate Admit Card
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </li>
        <?php endif; ?>


        <!-- Certificate Dropdown Menu (Matches User Screenshot) -->
        <?php 
        $cert_perms = array('cert_generate_student', 'cert_generate_employee');
        if ($can_view_module($cert_perms)):
            $cert_pages = array('certificate_template', 'certificate_student', 'certificate_employee');
            $is_cert_active = in_array($current_page, $cert_pages);
        ?>
        <li class="menu-item <?php echo $is_cert_active ? 'open active' : ''; ?>">
            <div class="menu-link" id="certificateToggle" style="cursor: pointer;">
                <div class="menu-link-left">
                    <i class="fa-solid fa-certificate" style="color: #f59e0b; font-size: 14px;"></i>
                    <span>Certificate</span>
                </div>
                <i class="fa-solid fa-chevron-down" style="font-size: 10px;"></i>
            </div>
            <ul class="submenu" style="<?php echo $is_cert_active ? 'display: block;' : ''; ?> padding-left: 20px; margin-top: 6px;">
                <li>
                    <a href="<?php echo site_url('institution/certificate_template'); ?>" class="submenu-link <?php echo ($current_page == 'certificate_template') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-play" style="font-size: 9px; color: #f59e0b;"></i> Certificate Templete
                    </a>
                </li>
                <?php if ($can_view_module('cert_generate_student')): ?>
                <li>
                    <a href="<?php echo site_url('institution/certificate_student'); ?>" class="submenu-link <?php echo ($current_page == 'certificate_student') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-play" style="font-size: 9px; color: #f59e0b;"></i> Generate Student
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('cert_generate_employee')): ?>
                <li>
                    <a href="<?php echo site_url('institution/certificate_employee'); ?>" class="submenu-link <?php echo ($current_page == 'certificate_employee') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-play" style="font-size: 9px; color: #f59e0b;"></i> Generate Employee
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </li>
        <?php endif; ?>


        <div class="menu-category-title">Finance &amp; Accounts</div>

        <!-- Student Accounting Dropdown Menu (Matches User Screenshot) -->
        <?php if ($can_view_module(array('fees_type', 'fees_fine', 'fees_allocation', 'fees_collect', 'fees_reminder', 'fees_due_invoice', 'fees_invoice', 'fees_reports', 'fees_revert', 'fees_offline_payment', 'fees_offline_type'))): ?>
        <?php 
        $accounting_pages = array('accounting_offline_types', 'accounting_offline_payments', 'accounting_fees_type', 'accounting_fine_setup', 'accounting_fees_allocation', 'accounting_fees_invoice', 'accounting_due_invoice', 'accounting_fees_reminder');
        $is_accounting_active = in_array($current_page, $accounting_pages);
        $is_offline_pay_active = in_array($current_page, array('accounting_offline_types', 'accounting_offline_payments'));
        ?>
        <li class="menu-item <?php echo $is_accounting_active ? 'open active' : ''; ?>">
            <div class="menu-link" id="accountingToggle" style="cursor: pointer;">
                <div class="menu-link-left">
                    <i class="fa-solid fa-calculator" style="color: #f59e0b; font-size: 14px;"></i>
                    <span>Student Accounting</span>
                </div>
                <i class="fa-solid fa-chevron-down" style="font-size: 10px;"></i>
            </div>
            <ul class="submenu" style="<?php echo $is_accounting_active ? 'display: block;' : ''; ?> padding-left: 20px; margin-top: 6px;">
                <!-- Nested Offline Payments Accordion -->
                <?php if ($can_view_module(array('fees_offline_payment', 'fees_offline_type'))): ?>
                <li style="margin-bottom: 6px;">
                    <div id="offlinePayToggle" style="cursor: pointer; display: flex; align-items: center; justify-content: space-between; padding: 7px 10px; border-radius: 6px; font-weight: 700; font-size: 13px; color: #1e293b;">
                        <span style="display: flex; align-items: center; gap: 8px;">
                            <i class="fa-solid fa-store" style="color: #f59e0b; font-size: 13px;"></i> Offline Payments
                        </span>
                        <i class="fa-solid fa-chevron-down" style="font-size: 9px; color: #94a3b8;"></i>
                    </div>
                    <ul id="offlinePaySubmenu" style="<?php echo $is_offline_pay_active ? 'display: block;' : 'display: none;'; ?> padding-left: 18px; list-style: none; margin: 4px 0 6px;">
                        <?php if ($can_view_module('fees_offline_type')): ?>
                        <li>
                            <a href="<?php echo site_url('institution/accounting_offline_types'); ?>" class="submenu-link <?php echo ($current_page == 'accounting_offline_types') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 5px 10px; font-size: 12.5px;">
                                Payments Type
                            </a>
                        </li>
                        <?php endif; ?>
                        <?php if ($can_view_module('fees_offline_payment')): ?>
                        <li>
                            <a href="<?php echo site_url('institution/accounting_offline_payments'); ?>" class="submenu-link <?php echo ($current_page == 'accounting_offline_payments') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 5px 10px; font-size: 12.5px;">
                                Offline Payments
                            </a>
                        </li>
                        <?php endif; ?>
                    </ul>
                </li>
                <?php endif; ?>

                <!-- Direct Fees Sub-items with Yellow Carets -->
                <?php if ($can_view_module('fees_type')): ?>
                <li>
                    <a href="<?php echo site_url('institution/accounting_fees_type'); ?>" class="submenu-link <?php echo ($current_page == 'accounting_fees_type') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-caret-right" style="font-size: 11px; color: #f59e0b;"></i> Fees Type
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('fees_fine')): ?>
                <li>
                    <a href="<?php echo site_url('institution/accounting_fine_setup'); ?>" class="submenu-link <?php echo ($current_page == 'accounting_fine_setup') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-caret-right" style="font-size: 11px; color: #f59e0b;"></i> Fine Setup
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('fees_allocation')): ?>
                <li>
                    <a href="<?php echo site_url('institution/accounting_fees_allocation'); ?>" class="submenu-link <?php echo ($current_page == 'accounting_fees_allocation') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-caret-right" style="font-size: 11px; color: #f59e0b;"></i> Fees Allocation
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module(array('fees_invoice', 'fees_collect'))): ?>
                <li>
                    <a href="<?php echo site_url('institution/accounting_fees_invoice'); ?>" class="submenu-link <?php echo ($current_page == 'accounting_fees_invoice') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-caret-right" style="font-size: 11px; color: #f59e0b;"></i> Fees Pay / Invoice
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module(array('fees_due_invoice', 'fees_invoice'))): ?>
                <li>
                    <a href="<?php echo site_url('institution/accounting_due_invoice'); ?>" class="submenu-link <?php echo ($current_page == 'accounting_due_invoice') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-caret-right" style="font-size: 11px; color: #f59e0b;"></i> Due Fees Invoice
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('fees_reminder')): ?>
                <li>
                    <a href="<?php echo site_url('institution/accounting_fees_reminder'); ?>" class="submenu-link <?php echo ($current_page == 'accounting_fees_reminder') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-caret-right" style="font-size: 11px; color: #f59e0b;"></i> Fees Reminder
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </li>
        <?php endif; ?>


        <!-- Office Accounting Dropdown Menu (Matches User Screenshot) -->
        <?php if ($can_view_module(array('acc_account', 'acc_deposit', 'acc_expense', 'acc_transactions', 'acc_voucher_head', 'acc_reports'))): ?>
        <?php 
        $office_acc_pages = array('office_account', 'office_deposit', 'office_expense', 'office_transactions', 'office_voucher_head');
        $is_office_acc_active = in_array($current_page, $office_acc_pages);
        ?>
        <li class="menu-item <?php echo $is_office_acc_active ? 'open active' : ''; ?>">
            <div class="menu-link" id="officeAccToggle" style="cursor: pointer;">
                <div class="menu-link-left">
                    <i class="fa-solid fa-credit-card" style="color: #f59e0b; font-size: 14px;"></i>
                    <span>Office Accounting</span>
                </div>
                <i class="fa-solid fa-chevron-down" style="font-size: 10px;"></i>
            </div>
            <ul class="submenu" style="<?php echo $is_office_acc_active ? 'display: block;' : ''; ?> padding-left: 20px; margin-top: 6px;">
                <?php if ($can_view_module('acc_account')): ?>
                <li>
                    <a href="<?php echo site_url('institution/office_account'); ?>" class="submenu-link <?php echo ($current_page == 'office_account') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-caret-right" style="font-size: 11px; color: #f59e0b;"></i> Account
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('acc_deposit')): ?>
                <li>
                    <a href="<?php echo site_url('institution/office_deposit'); ?>" class="submenu-link <?php echo ($current_page == 'office_deposit') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-caret-right" style="font-size: 11px; color: #f59e0b;"></i> New Deposit
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('acc_expense')): ?>
                <li>
                    <a href="<?php echo site_url('institution/office_expense'); ?>" class="submenu-link <?php echo ($current_page == 'office_expense') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-caret-right" style="font-size: 11px; color: #f59e0b;"></i> New Expense
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('acc_transactions')): ?>
                <li>
                    <a href="<?php echo site_url('institution/office_transactions'); ?>" class="submenu-link <?php echo ($current_page == 'office_transactions') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-caret-right" style="font-size: 11px; color: #f59e0b;"></i> All Transactions
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('acc_voucher_head')): ?>
                <li>
                    <a href="<?php echo site_url('institution/office_voucher_head'); ?>" class="submenu-link <?php echo ($current_page == 'office_voucher_head') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-caret-right" style="font-size: 11px; color: #f59e0b;"></i> Voucher Head
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </li>
        <?php endif; ?>


        <div class="menu-category-title">HR &amp; Employee Management</div>

        <!-- Employee Dropdown Menu -->
        <?php 
        $employee_perms = array('employee_list', 'employee_department', 'employee_designation');
        if ($can_view_module($employee_perms)):
            $employee_pages = array('employee_list', 'employee_department', 'employee_designation', 'employee_edit');
            $is_employee_active = in_array($current_page, $employee_pages);
        ?>
        <li class="menu-item <?php echo $is_employee_active ? 'open active' : ''; ?>">
            <div class="menu-link" id="employeeToggle" style="cursor: pointer;">
                <div class="menu-link-left">
                    <i class="fa-solid fa-users-gear" style="color: #f59e0b;"></i>
                    <span style="font-weight: 700;">Employee</span>
                </div>
                <i class="fa-solid fa-chevron-down" style="font-size: 10px;"></i>
            </div>
            <ul class="submenu" style="<?php echo $is_employee_active ? 'display: block;' : ''; ?> padding-left: 20px; margin-top: 6px;">
                <?php if ($can_view_module('employee_list')): ?>
                <li>
                    <a href="<?php echo site_url('institution/employee_list'); ?>" class="submenu-link <?php echo ($current_page == 'employee_list') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-play" style="font-size: 9px; color: #f59e0b;"></i> Employee List
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('employee_department')): ?>
                <li>
                    <a href="<?php echo site_url('institution/employee_department'); ?>" class="submenu-link <?php echo ($current_page == 'employee_department') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-play" style="font-size: 9px; color: #f59e0b;"></i> Department
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('employee_designation')): ?>
                <li>
                    <a href="<?php echo site_url('institution/employee_designation'); ?>" class="submenu-link <?php echo ($current_page == 'employee_designation') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-play" style="font-size: 9px; color: #f59e0b;"></i> Designation
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </li>
        <?php endif; ?>


        <!-- Human Resource Dropdown Menu (Matches User Screenshot) -->
        <?php 
        $hr_perms = array('hr_salary_template', 'hr_salary_payment', 'hr_salary_assign', 'hr_advance_salary', 'hr_leave_manage', 'hr_leave_category', 'hr_leave_request', 'hr_award');
        if ($can_view_module($hr_perms)):
            $hr_pages = array('hr_payroll', 'hr_advance_salary', 'hr_leave', 'hr_award');
            $is_hr_active = in_array($current_page, $hr_pages);
        ?>
        <li class="menu-item <?php echo $is_hr_active ? 'open active' : ''; ?>">
            <div class="menu-link" id="hrToggle" style="cursor: pointer;">
                <div class="menu-link-left">
                    <i class="fa-solid fa-rectangle-list" style="color: #f59e0b; font-size: 14px;"></i>
                    <span>Human Resource</span>
                </div>
                <i class="fa-solid fa-chevron-down" style="font-size: 10px;"></i>
            </div>
            <ul class="submenu" style="<?php echo $is_hr_active ? 'display: block;' : ''; ?> padding-left: 20px; margin-top: 6px;">
                <?php if ($can_view_module(array('hr_salary_template', 'hr_salary_payment', 'hr_salary_assign'))): ?>
                <li>
                    <a href="<?php echo site_url('institution/hr_payroll'); ?>" class="submenu-link <?php echo ($current_page == 'hr_payroll') ? 'active' : ''; ?>" style="display: flex; align-items: center; justify-content: space-between; font-weight: 600; padding: 7px 10px;">
                        <span style="display: flex; align-items: center; gap: 8px;">
                            <i class="fa-solid fa-id-card-clip" style="color: #f59e0b; font-size: 13px;"></i> Payroll
                        </span>
                        <i class="fa-solid fa-plus" style="font-size: 9px; opacity: 0.6;"></i>
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('hr_advance_salary')): ?>
                <li>
                    <a href="<?php echo site_url('institution/hr_advance_salary'); ?>" class="submenu-link <?php echo ($current_page == 'hr_advance_salary') ? 'active' : ''; ?>" style="display: flex; align-items: center; justify-content: space-between; font-weight: 600; padding: 7px 10px;">
                        <span style="display: flex; align-items: center; gap: 8px;">
                            <i class="fa-solid fa-hand-holding-dollar" style="color: #f59e0b; font-size: 13px;"></i> Advance Salary
                        </span>
                        <i class="fa-solid fa-plus" style="font-size: 9px; opacity: 0.6;"></i>
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module(array('hr_leave_manage', 'hr_leave_category', 'hr_leave_request'))): ?>
                <li>
                    <a href="<?php echo site_url('institution/hr_leave'); ?>" class="submenu-link <?php echo ($current_page == 'hr_leave') ? 'active' : ''; ?>" style="display: flex; align-items: center; justify-content: space-between; font-weight: 600; padding: 7px 10px;">
                        <span style="display: flex; align-items: center; gap: 8px;">
                            <i class="fa-solid fa-umbrella-beach" style="color: #f59e0b; font-size: 13px;"></i> Leave
                        </span>
                        <i class="fa-solid fa-plus" style="font-size: 9px; opacity: 0.6;"></i>
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('hr_award')): ?>
                <li>
                    <a href="<?php echo site_url('institution/hr_award'); ?>" class="submenu-link <?php echo ($current_page == 'hr_award') ? 'active' : ''; ?>" style="display: flex; align-items: center; justify-content: space-between; font-weight: 600; padding: 7px 10px;">
                        <span style="display: flex; align-items: center; gap: 8px;">
                            <i class="fa-solid fa-crown" style="color: #f59e0b; font-size: 13px;"></i> Award
                        </span>
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </li>
        <?php endif; ?>



        <div class="menu-category-title" style="display:flex;justify-content:space-between;align-items:center;">
            <span>Logistics &amp; Supervision</span>
            <button type="button" id="toggleUnusedMenusBtn" title="Hide/Show Hostel &amp; Transport" style="background:none;border:none;color:#94a3b8;font-size:10px;cursor:pointer;padding:0 4px;">
                <i class="fa-solid fa-eye-slash"></i>
            </button>
        </div>
        <script>
        (function(){
            const k = 'edu_hide_logistics';
            const apply = () => {
                const hide = localStorage.getItem(k) === '1';
                document.querySelectorAll('#supervisionToggle').forEach(el => {
                    const li = el.closest('li.menu-item');
                    if (li) li.style.display = hide ? 'none' : '';
                });
            };
            document.addEventListener('DOMContentLoaded', () => {
                apply();
                const b = document.getElementById('toggleUnusedMenusBtn');
                if (b) b.onclick = () => { localStorage.setItem(k, localStorage.getItem(k) === '1' ? '0' : '1'); apply(); };
            });
        })();
        </script>

        <!-- Supervision Dropdown Menu (Matches User Screenshot) -->
        <?php if ($can_view_module(array('hostel_list', 'hostel_category', 'hostel_room', 'hostel_allocation', 'transport_route', 'transport_vehicle', 'transport_stoppage', 'transport_assign', 'transport_allocation', 'transport_fees_setup'))): ?>
        <?php 
        $supervision_pages = array('hostel', 'transport');
        $is_supervision_active = in_array($current_page, $supervision_pages);
        ?>
        <li class="menu-item <?php echo $is_supervision_active ? 'open active' : ''; ?>">
            <div class="menu-link" id="supervisionToggle" style="cursor: pointer;">
                <div class="menu-link-left">
                    <i class="fa-solid fa-rss" style="color: #f59e0b; font-size: 14px;"></i>
                    <span>Supervision</span>
                </div>
                <i class="fa-solid fa-chevron-down" style="font-size: 10px;"></i>
            </div>
            <ul class="submenu" style="<?php echo $is_supervision_active ? 'display: block;' : ''; ?> padding-left: 20px; margin-top: 6px;">
                <?php if ($can_view_module('hostel_list')): ?>
                <li>
                    <a href="<?php echo site_url('institution/hostel'); ?>" class="submenu-link <?php echo ($current_page == 'hostel') ? 'active' : ''; ?>" style="display: flex; align-items: center; justify-content: space-between; font-weight: 600; padding: 7px 10px;">
                        <span style="display: flex; align-items: center; gap: 8px;">
                            <i class="fa-solid fa-shop" style="font-size: 13px; color: #f59e0b;"></i> Hostel
                        </span>
                        <i class="fa-solid fa-plus" style="font-size: 10px; color: #94a3b8;"></i>
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('transport_route')): ?>
                <li>
                    <a href="<?php echo site_url('institution/transport'); ?>" class="submenu-link <?php echo ($current_page == 'transport') ? 'active' : ''; ?>" style="display: flex; align-items: center; justify-content: space-between; font-weight: 600; padding: 7px 10px;">
                        <span style="display: flex; align-items: center; gap: 8px;">
                            <i class="fa-solid fa-bus" style="font-size: 13px; color: #f59e0b;"></i> Transport
                        </span>
                        <i class="fa-solid fa-plus" style="font-size: 10px; color: #94a3b8;"></i>
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </li>
        <?php endif; ?>


        <!-- Inventory Dropdown Menu (Matches User Screenshot) -->
        <?php if ($can_view_module(array('inventory_product', 'inventory_category', 'inventory_store', 'inventory_supplier', 'inventory_unit', 'inventory_purchase', 'inventory_sales', 'inventory_issue', 'inventory_report'))): ?>
        <?php 
        $inventory_pages = array('inventory_product', 'inventory_category', 'inventory_store', 'inventory_supplier', 'inventory_unit', 'inventory_purchase', 'inventory_sales', 'inventory_issue');
        $is_inventory_active = in_array($current_page, $inventory_pages);
        ?>
        <li class="menu-item <?php echo $is_inventory_active ? 'open active' : ''; ?>">
            <div class="menu-link" id="inventoryToggle" style="cursor: pointer;">
                <div class="menu-link-left">
                    <i class="fa-solid fa-cart-flatbed" style="color: #f59e0b; font-size: 14px;"></i>
                    <span>Inventory</span>
                </div>
                <i class="fa-solid fa-chevron-down" style="font-size: 10px;"></i>
            </div>
            <ul class="submenu" style="<?php echo $is_inventory_active ? 'display: block;' : ''; ?> padding-left: 20px; margin-top: 6px;">
                <?php if ($can_view_module('inventory_product')): ?>
                <li>
                    <a href="<?php echo site_url('institution/inventory_product'); ?>" class="submenu-link <?php echo ($current_page == 'inventory_product') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-caret-right" style="font-size: 11px; color: #f59e0b;"></i> Product
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('inventory_category')): ?>
                <li>
                    <a href="<?php echo site_url('institution/inventory_category'); ?>" class="submenu-link <?php echo ($current_page == 'inventory_category') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-caret-right" style="font-size: 11px; color: #f59e0b;"></i> Category
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('inventory_store')): ?>
                <li>
                    <a href="<?php echo site_url('institution/inventory_store'); ?>" class="submenu-link <?php echo ($current_page == 'inventory_store') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-caret-right" style="font-size: 11px; color: #f59e0b;"></i> Store
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('inventory_supplier')): ?>
                <li>
                    <a href="<?php echo site_url('institution/inventory_supplier'); ?>" class="submenu-link <?php echo ($current_page == 'inventory_supplier') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-caret-right" style="font-size: 11px; color: #f59e0b;"></i> Supplier
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('inventory_unit')): ?>
                <li>
                    <a href="<?php echo site_url('institution/inventory_unit'); ?>" class="submenu-link <?php echo ($current_page == 'inventory_unit') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-caret-right" style="font-size: 11px; color: #f59e0b;"></i> Unit
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('inventory_purchase')): ?>
                <li>
                    <a href="<?php echo site_url('institution/inventory_purchase'); ?>" class="submenu-link <?php echo ($current_page == 'inventory_purchase') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-caret-right" style="font-size: 11px; color: #f59e0b;"></i> Purchase
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('inventory_sales')): ?>
                <li>
                    <a href="<?php echo site_url('institution/inventory_sales'); ?>" class="submenu-link <?php echo ($current_page == 'inventory_sales') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-caret-right" style="font-size: 11px; color: #f59e0b;"></i> Sales
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('inventory_issue')): ?>
                <li>
                    <a href="<?php echo site_url('institution/inventory_issue'); ?>" class="submenu-link <?php echo ($current_page == 'inventory_issue') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-caret-right" style="font-size: 11px; color: #f59e0b;"></i> Issue
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </li>
        <?php endif; ?>


        <div class="menu-category-title">Communication &amp; Engagement</div>

        <!-- Bulk Sms And Email Dropdown Menu (Matches User Screenshot) -->
        <?php if ($can_view_module(array('comm_sendsmsmail', 'comm_sms_credit', 'comm_reports', 'comm_template', 'comm_student_birthday', 'comm_staff_birthday'))): ?>
        <?php 
        $comm_pages = array('comm_send', 'comm_sms_credit', 'sms_credit', 'comm_reports', 'automation', 'comm_sms_templates', 'comm_email_templates', 'comm_student_birthdays', 'comm_staff_birthdays');
        $is_comm_active = in_array($current_page, $comm_pages);
        ?>
        <li class="menu-item <?php echo $is_comm_active ? 'open active' : ''; ?>">
            <div class="menu-link" id="commToggle" style="cursor: pointer;">
                <div class="menu-link-left">
                    <i class="fa-regular fa-bell" style="color: #f59e0b; font-size: 14px;"></i>
                    <span>Bulk Sms And Email</span>
                </div>
                <i class="fa-solid fa-chevron-down" style="font-size: 10px;"></i>
            </div>
            <ul class="submenu" style="<?php echo $is_comm_active ? 'display: block;' : ''; ?> padding-left: 20px; margin-top: 6px;">
                <?php if ($can_view_module(array('comm_sms_credit', 'comm_sendsmsmail'))): ?>
                <li>
                    <a href="<?php echo site_url('institution/comm_sms_credit'); ?>" class="submenu-link <?php echo ($current_page == 'comm_sms_credit' || $current_page == 'sms_credit') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px; color: <?php echo ($current_page == 'comm_sms_credit' || $current_page == 'sms_credit') ? '#f59e0b' : ''; ?>;">
                        <i class="fa-solid fa-coins" style="font-size: 11px; color: #f59e0b;"></i> SMS Credit
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('comm_sendsmsmail')): ?>
                <li>
                    <a href="<?php echo site_url('institution/comm_send'); ?>" class="submenu-link <?php echo ($current_page == 'comm_send') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-caret-right" style="font-size: 11px; color: #f59e0b;"></i> Send Sms / Email
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('comm_reports')): ?>
                <li>
                    <a href="<?php echo site_url('institution/comm_reports'); ?>" class="submenu-link <?php echo ($current_page == 'comm_reports') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-caret-right" style="font-size: 11px; color: #f59e0b;"></i> Sms / Email Report
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('comm_template')): ?>
                <li>
                    <a href="<?php echo site_url('institution/automation'); ?>" class="submenu-link <?php echo ($current_page == 'automation') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-robot" style="font-size: 11px; color: #f59e0b;"></i> Automation
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('comm_student_birthday')): ?>
                <li>
                    <a href="<?php echo site_url('institution/comm_student_birthdays'); ?>" class="submenu-link <?php echo ($current_page == 'comm_student_birthdays') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px; color: <?php echo ($current_page == 'comm_student_birthdays') ? '#f59e0b' : ''; ?>;">
                        <i class="fa-solid fa-caret-right" style="font-size: 11px; color: #f59e0b;"></i> Student Birthday Wishes
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('comm_staff_birthday')): ?>
                <li>
                    <a href="<?php echo site_url('institution/comm_staff_birthdays'); ?>" class="submenu-link <?php echo ($current_page == 'comm_staff_birthdays') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-caret-right" style="font-size: 11px; color: #f59e0b;"></i> Staff Birthday Wishes
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </li>
        <?php endif; ?>


        <!-- Message / Mailbox Menu (Matches User Screenshot) -->
        <?php if ($can_view_module('mailbox')): ?>
        <li class="menu-item <?php echo ($current_page == 'mailbox') ? 'active' : ''; ?>">
            <a href="<?php echo site_url('institution/mailbox'); ?>" class="menu-link" style="display: flex; align-items: center; justify-content: space-between; text-decoration: none; padding: 10px 14px;">
                <div class="menu-link-left" style="display: flex; align-items: center;">
                    <i class="fa-regular fa-envelope" style="color: #f59e0b; font-size: 15px;"></i>
                    <span>Message</span>
                </div>
            </a>
        </li>
        <?php endif; ?>


        <!-- Events Dropdown Menu (Matches User Screenshot) -->
        <?php if ($can_view_module(array('events_list', 'events_type'))): ?>
        <?php 
        $events_pages = array('events_types', 'events_list');
        $is_events_active = in_array($current_page, $events_pages);
        ?>
        <li class="menu-item <?php echo $is_events_active ? 'open active' : ''; ?>">
            <div class="menu-link" id="eventsToggle" style="cursor: pointer;">
                <div class="menu-link-left">
                    <i class="fa-solid fa-comment-dots" style="color: #f59e0b; font-size: 14px;"></i>
                    <span>Events</span>
                </div>
                <i class="fa-solid fa-chevron-down" style="font-size: 10px;"></i>
            </div>
            <ul class="submenu" style="<?php echo $is_events_active ? 'display: block;' : ''; ?> padding-left: 20px; margin-top: 6px;">
                <?php if ($can_view_module('events_type')): ?>
                <li>
                    <a href="<?php echo site_url('institution/events_types'); ?>" class="submenu-link <?php echo ($current_page == 'events_types') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-caret-right" style="font-size: 11px; color: #f59e0b;"></i> Event Type
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('events_list')): ?>
                <li>
                    <a href="<?php echo site_url('institution/events_list'); ?>" class="submenu-link <?php echo ($current_page == 'events_list') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-caret-right" style="font-size: 11px; color: #f59e0b;"></i> Events
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </li>
        <?php endif; ?>


        <!-- Alumni Dropdown Menu (Matches User Screenshot) -->
        <?php if ($can_view_module(array('alumni_manage', 'alumni_events'))): ?>
        <?php 
        $alumni_pages = array('alumni_manage', 'alumni_events');
        $is_alumni_active = in_array($current_page, $alumni_pages);
        ?>
        <li class="menu-item <?php echo $is_alumni_active ? 'open active' : ''; ?>">
            <div class="menu-link" id="alumniToggle" style="cursor: pointer;">
                <div class="menu-link-left">
                    <i class="fa-solid fa-chalkboard-user" style="color: #f59e0b; font-size: 14px;"></i>
                    <span>Alumni</span>
                </div>
                <i class="fa-solid fa-chevron-down" style="font-size: 10px;"></i>
            </div>
            <ul class="submenu" style="<?php echo $is_alumni_active ? 'display: block;' : ''; ?> padding-left: 20px; margin-top: 6px;">
                <?php if ($can_view_module('alumni_manage')): ?>
                <li>
                    <a href="<?php echo site_url('institution/alumni_manage'); ?>" class="submenu-link <?php echo ($current_page == 'alumni_manage') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-caret-right" style="font-size: 11px; color: #f59e0b;"></i> Manage Alumni
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('alumni_events')): ?>
                <li>
                    <a href="<?php echo site_url('institution/alumni_events'); ?>" class="submenu-link <?php echo ($current_page == 'alumni_events') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 600; padding: 7px 10px;">
                        <i class="fa-solid fa-caret-right" style="font-size: 11px; color: #f59e0b;"></i> Events
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </li>
        <?php endif; ?>


        <div class="menu-category-title">Administration &amp; Portal</div>

        <!-- Reports Dropdown Menu (Matches User Screenshot) -->
        <?php if ($can_view_module(array('student_list', 'fees_reports', 'acc_reports', 'att_report_student', 'att_report_employee', 'hr_leave_reports', 'hr_salary_summary', 'exam_report_card', 'exam_tabulation_sheet', 'inventory_report'))): ?>
        <?php 
        $report_pages = array('report_student', 'report_fees', 'report_financial', 'report_attendance', 'report_human_resource', 'report_examination', 'report_inventory');
        $is_report_active = in_array($current_page, $report_pages);
        ?>
        <li class="menu-item <?php echo $is_report_active ? 'open active' : ''; ?>">
            <div class="menu-link" id="reportsToggle" style="cursor: pointer;">
                <div class="menu-link-left">
                    <i class="fa-solid fa-chart-pie" style="color: #f59e0b; font-size: 14px;"></i>
                    <span>Reports</span>
                </div>
                <i class="fa-solid fa-chevron-down" style="font-size: 10px;"></i>
            </div>
            <ul class="submenu" style="<?php echo $is_report_active ? 'display: block;' : ''; ?> padding-left: 20px; margin-top: 6px;">
                <?php if ($can_view_module('student_list')): ?>
                <li>
                    <a href="<?php echo site_url('institution/report_student'); ?>" class="submenu-link <?php echo ($current_page == 'report_student') ? 'active' : ''; ?>" style="display: flex; align-items: center; justify-content: space-between; font-weight: 600; padding: 7px 10px;">
                        <span style="display: flex; align-items: center; gap: 8px;">
                            <i class="fa-solid fa-print" style="font-size: 12px; color: #f59e0b;"></i> Student Reports
                        </span>
                        <i class="fa-solid fa-plus" style="font-size: 10px; color: #94a3b8;"></i>
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('fees_reports')): ?>
                <li>
                    <a href="<?php echo site_url('institution/report_fees'); ?>" class="submenu-link <?php echo ($current_page == 'report_fees') ? 'active' : ''; ?>" style="display: flex; align-items: center; justify-content: space-between; font-weight: 600; padding: 7px 10px;">
                        <span style="display: flex; align-items: center; gap: 8px;">
                            <i class="fa-solid fa-print" style="font-size: 12px; color: #f59e0b;"></i> Fees Reports
                        </span>
                        <i class="fa-solid fa-plus" style="font-size: 10px; color: #94a3b8;"></i>
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('acc_reports')): ?>
                <li>
                    <a href="<?php echo site_url('institution/report_financial'); ?>" class="submenu-link <?php echo ($current_page == 'report_financial') ? 'active' : ''; ?>" style="display: flex; align-items: center; justify-content: space-between; font-weight: 600; padding: 7px 10px;">
                        <span style="display: flex; align-items: center; gap: 8px;">
                            <i class="fa-solid fa-print" style="font-size: 12px; color: #f59e0b;"></i> Financial Reports
                        </span>
                        <i class="fa-solid fa-plus" style="font-size: 10px; color: #94a3b8;"></i>
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module(array('att_report_student', 'att_report_employee'))): ?>
                <li>
                    <a href="<?php echo site_url('institution/report_attendance'); ?>" class="submenu-link <?php echo ($current_page == 'report_attendance') ? 'active' : ''; ?>" style="display: flex; align-items: center; justify-content: space-between; font-weight: 600; padding: 7px 10px;">
                        <span style="display: flex; align-items: center; gap: 8px;">
                            <i class="fa-solid fa-print" style="font-size: 12px; color: #f59e0b;"></i> Attendance Reports
                        </span>
                        <i class="fa-solid fa-plus" style="font-size: 10px; color: #94a3b8;"></i>
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module(array('hr_leave_reports', 'hr_salary_summary'))): ?>
                <li>
                    <a href="<?php echo site_url('institution/report_human_resource'); ?>" class="submenu-link <?php echo ($current_page == 'report_human_resource') ? 'active' : ''; ?>" style="display: flex; align-items: center; justify-content: space-between; font-weight: 600; padding: 7px 10px;">
                        <span style="display: flex; align-items: center; gap: 8px;">
                            <i class="fa-solid fa-print" style="font-size: 12px; color: #f59e0b;"></i> Human Resource
                        </span>
                        <i class="fa-solid fa-plus" style="font-size: 10px; color: #94a3b8;"></i>
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module(array('exam_report_card', 'exam_tabulation_sheet', 'exam_progress_reports'))): ?>
                <li>
                    <a href="<?php echo site_url('institution/report_examination'); ?>" class="submenu-link <?php echo ($current_page == 'report_examination') ? 'active' : ''; ?>" style="display: flex; align-items: center; justify-content: space-between; font-weight: 600; padding: 7px 10px;">
                        <span style="display: flex; align-items: center; gap: 8px;">
                            <i class="fa-solid fa-print" style="font-size: 12px; color: #f59e0b;"></i> Examination
                        </span>
                        <i class="fa-solid fa-plus" style="font-size: 10px; color: #94a3b8;"></i>
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('inventory_report')): ?>
                <li>
                    <a href="<?php echo site_url('institution/report_inventory'); ?>" class="submenu-link <?php echo ($current_page == 'report_inventory') ? 'active' : ''; ?>" style="display: flex; align-items: center; justify-content: space-between; font-weight: 600; padding: 7px 10px;">
                        <span style="display: flex; align-items: center; gap: 8px;">
                            <i class="fa-solid fa-print" style="font-size: 12px; color: #f59e0b;"></i> Inventory
                        </span>
                        <i class="fa-solid fa-plus" style="font-size: 10px; color: #94a3b8;"></i>
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </li>
        <?php endif; ?>


        <!-- Frontend CMS Dropdown Menu -->
        <?php if ($can_view_module(array('frontend_setting', 'frontend_menu', 'frontend_section', 'frontend_page', 'frontend_slider', 'frontend_features', 'frontend_testimonial', 'frontend_services', 'frontend_faq', 'frontend_gallery', 'frontend_gallery_cat', 'frontend_news'))): ?>
        <li class="menu-item <?php echo (strpos($current_page, 'frontend') === 0) ? 'open active' : ''; ?>">
            <div class="menu-link" id="frontendToggle" style="cursor: pointer;">
                <div class="menu-link-left">
                    <i class="fa-solid fa-globe"></i>
                    <span>Frontend</span>
                </div>
                <i class="fa-solid fa-chevron-down" style="font-size: 10px;"></i>
            </div>
            <ul class="submenu" style="<?php echo (strpos($current_page, 'frontend') === 0) ? 'display: block;' : ''; ?> padding-left: 20px; margin-top: 6px;">
                <?php if ($can_view_module('frontend_setting')): ?>
                <?php $fe_tab = (string)$this->input->get('tab'); ?>
                <li>
                    <a href="<?php echo site_url('institution/frontend_setting'); ?>" class="submenu-link <?php echo ($current_page == 'frontend_setting' && ($fe_tab === '' || $fe_tab === 'hero')) ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 700; color: #1e293b; padding: 6px 10px;">
                        <i class="fa-solid fa-play" style="font-size: 9px; color: #f59e0b;"></i> Hero &amp; Setting
                    </a>
                </li>
                <li>
                    <a href="<?php echo site_url('institution/frontend_setting?tab=programs'); ?>" class="submenu-link <?php echo ($current_page == 'frontend_setting' && $fe_tab === 'programs') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 700; color: #1e293b; padding: 6px 10px;">
                        <i class="fa-solid fa-play" style="font-size: 9px; color: #f59e0b;"></i> Program Cards
                    </a>
                </li>
                <li>
                    <a href="<?php echo site_url('institution/frontend_setting?tab=about'); ?>" class="submenu-link <?php echo ($current_page == 'frontend_setting' && $fe_tab === 'about') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 700; color: #1e293b; padding: 6px 10px;">
                        <i class="fa-solid fa-play" style="font-size: 9px; color: #f59e0b;"></i> About Us
                    </a>
                </li>
                <li>
                    <a href="<?php echo site_url('institution/frontend_setting?tab=academic'); ?>" class="submenu-link <?php echo ($current_page == 'frontend_setting' && $fe_tab === 'academic') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 700; color: #1e293b; padding: 6px 10px;">
                        <i class="fa-solid fa-play" style="font-size: 9px; color: #f59e0b;"></i> Academic Labels
                    </a>
                </li>
                <li>
                    <a href="<?php echo site_url('institution/frontend_setting?tab=contact'); ?>" class="submenu-link <?php echo ($current_page == 'frontend_setting' && $fe_tab === 'contact') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 700; color: #1e293b; padding: 6px 10px;">
                        <i class="fa-solid fa-play" style="font-size: 9px; color: #f59e0b;"></i> Notice &amp; Contact
                    </a>
                </li>
                <li>
                    <a href="<?php echo site_url('institution/frontend_setting?tab=footer'); ?>" class="submenu-link <?php echo ($current_page == 'frontend_setting' && $fe_tab === 'footer') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 700; color: #1e293b; padding: 6px 10px;">
                        <i class="fa-solid fa-play" style="font-size: 9px; color: #f59e0b;"></i> Stats &amp; Footer
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('frontend_menu')): ?>
                <li>
                    <a href="<?php echo site_url('institution/frontend_menu'); ?>" class="submenu-link <?php echo ($current_page == 'frontend_menu') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 700; color: #1e293b; padding: 6px 10px;">
                        <i class="fa-solid fa-play" style="font-size: 9px; color: #f59e0b;"></i> Menu
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('frontend_section')): ?>
                <li>
                    <a href="<?php echo site_url('institution/frontend_sections'); ?>" class="submenu-link <?php echo ($current_page == 'frontend_sections') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 700; color: #1e293b; padding: 6px 10px;">
                        <i class="fa-solid fa-play" style="font-size: 9px; color: #f59e0b;"></i> Page Section
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('frontend_page')): ?>
                <li>
                    <a href="<?php echo site_url('institution/frontend_pages'); ?>" class="submenu-link <?php echo ($current_page == 'frontend_pages') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 700; color: #1e293b; padding: 6px 10px;">
                        <i class="fa-solid fa-play" style="font-size: 9px; color: #f59e0b;"></i> Manage Page
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('frontend_slider')): ?>
                <li>
                    <a href="<?php echo site_url('institution/frontend_sliders'); ?>" class="submenu-link <?php echo ($current_page == 'frontend_sliders') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 700; color: #1e293b; padding: 6px 10px;">
                        <i class="fa-solid fa-play" style="font-size: 9px; color: #f59e0b;"></i> Slider
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('frontend_features')): ?>
                <li>
                    <a href="<?php echo site_url('institution/frontend_features'); ?>" class="submenu-link <?php echo ($current_page == 'frontend_features') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 700; color: #1e293b; padding: 6px 10px;">
                        <i class="fa-solid fa-play" style="font-size: 9px; color: #f59e0b;"></i> Features
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('frontend_testimonial')): ?>
                <li>
                    <a href="<?php echo site_url('institution/frontend_testimonials'); ?>" class="submenu-link <?php echo ($current_page == 'frontend_testimonials') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 700; color: #1e293b; padding: 6px 10px;">
                        <i class="fa-solid fa-play" style="font-size: 9px; color: #f59e0b;"></i> Testimonial
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('frontend_services')): ?>
                <li>
                    <a href="<?php echo site_url('institution/frontend_services'); ?>" class="submenu-link <?php echo ($current_page == 'frontend_services') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 700; color: #1e293b; padding: 6px 10px;">
                        <i class="fa-solid fa-play" style="font-size: 9px; color: #f59e0b;"></i> Service
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('frontend_faq')): ?>
                <li>
                    <a href="<?php echo site_url('institution/frontend_faq'); ?>" class="submenu-link <?php echo ($current_page == 'frontend_faq') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 700; color: #1e293b; padding: 6px 10px;">
                        <i class="fa-solid fa-play" style="font-size: 9px; color: #f59e0b;"></i> Faq
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('frontend_gallery_cat')): ?>
                <li>
                    <a href="<?php echo site_url('institution/frontend_gallery_category'); ?>" class="submenu-link <?php echo ($current_page == 'frontend_gallery_category') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 700; color: #1e293b; padding: 6px 10px;">
                        <i class="fa-solid fa-play" style="font-size: 9px; color: #f59e0b;"></i> Gallery Category
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('frontend_gallery')): ?>
                <li>
                    <a href="<?php echo site_url('institution/frontend_gallery'); ?>" class="submenu-link <?php echo ($current_page == 'frontend_gallery') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 700; color: #1e293b; padding: 6px 10px;">
                        <i class="fa-solid fa-play" style="font-size: 9px; color: #f59e0b;"></i> Gallery
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($can_view_module('frontend_news')): ?>
                <li>
                    <a href="<?php echo site_url('institution/frontend_news'); ?>" class="submenu-link <?php echo ($current_page == 'frontend_news') ? 'active' : ''; ?>" style="display: flex; align-items: center; gap: 8px; font-weight: 700; color: #1e293b; padding: 6px 10px;">
                        <i class="fa-solid fa-play" style="font-size: 9px; color: #f59e0b;"></i> News
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </li>
        <?php endif; ?>


        <!-- File Manager Direct Menu (Right above Settings) -->
        <?php if ($can_view_module('setting_backup') || $is_super_or_inst_admin): ?>
        <li class="menu-item <?php echo ($current_page == 'file_manager') ? 'active' : ''; ?>">
            <a href="<?php echo site_url('institution/file_manager'); ?>" class="menu-link">
                <div class="menu-link-left">
                    <i class="fa-solid fa-folder-open"></i>
                    <span>File Manager</span>
                </div>
            </a>
        </li>
        <?php endif; ?>

        <!-- Settings Dropdown Menu (Only Super Admins, Master Admins or Users explicitly given system setting permissions) -->
        <?php if ($is_super_or_inst_admin || $can_view_module(array('setting_global', 'setting_school', 'setting_payment', 'setting_email', 'setting_whatsapp', 'domain_request', 'setting_cron'))): ?>
        <li class="menu-item <?php echo in_array($current_page, array('profile', 'institute_settings', 'institution_settings', 'settings', 'domain_settings', 'domain_setting', 'subscription', 'payment_methods', 'payment_method', 'email_settings', 'email_setting', 'currency_settings', 'currency_setting', 'sessions', 'session_settings', 'live_class_settings', 'live_class_setting', 'whatsapp_settings', 'whatsapp_setting', 'attendance_types', 'attendance_type', 'attendance_type_settings', 'role_permissions', 'role_permission', 'audit_logs', 'restore_points')) ? 'open active' : ''; ?>">
            <div class="menu-link" id="settingsToggle" style="cursor: pointer;">
                <div class="menu-link-left">
                    <i class="fa-solid fa-gear"></i>
                    <span>Settings</span>
                </div>
                <i class="fa-solid fa-chevron-down" style="font-size: 10px;"></i>
            </div>
            <ul class="submenu" style="<?php echo in_array($current_page, array('profile', 'institute_settings', 'institution_settings', 'branch_manager', 'branch_settings', 'branches', 'settings', 'domain_settings', 'domain_setting', 'subscription', 'payment_methods', 'payment_method', 'email_settings', 'email_setting', 'currency_settings', 'currency_setting', 'sessions', 'session_settings', 'live_class_settings', 'live_class_setting', 'whatsapp_settings', 'whatsapp_setting', 'attendance_types', 'attendance_type', 'attendance_type_settings', 'role_permissions', 'role_permission', 'audit_logs', 'restore_points')) ? 'display: block;' : ''; ?>">
                <?php if ($is_super_or_inst_admin || $can_view_module('setting_school')): ?>
                <li>
                    <a href="<?php echo site_url('institution/institute_settings'); ?>" class="submenu-link <?php echo in_array($current_page, array('institute_settings', 'institution_settings')) ? 'active' : ''; ?>">
                        <i class="fa-solid fa-building-columns" style="font-size: 11px; margin-right: 6px;"></i> Institute Setting
                    </a>
                </li>
                <li>
                    <a href="<?php echo site_url('institution/branch_manager'); ?>" class="submenu-link <?php echo in_array($current_page, array('branch_manager', 'branch_settings', 'branches')) ? 'active' : ''; ?>">
                        <i class="fa-solid fa-code-branch" style="font-size: 11px; margin-right: 6px; color: #3b82f6;"></i> Branch Manager
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($is_super_or_inst_admin): ?>
                <li>
                    <a href="<?php echo site_url('institution/role_permissions'); ?>" class="submenu-link <?php echo in_array($current_page, array('role_permissions', 'role_permission')) ? 'active' : ''; ?>">
                        <i class="fa-solid fa-user-shield" style="font-size: 11px; margin-right: 6px; color: #f59e0b;"></i> Role & Permission
                    </a>
                </li>
                <li>
                    <a href="<?php echo site_url('institution/audit_logs'); ?>" class="submenu-link <?php echo ($current_page == 'audit_logs') ? 'active' : ''; ?>">
                        <i class="fa-solid fa-clock-rotate-left" style="font-size: 11px; margin-right: 6px; color: #2563eb;"></i> Audit Log
                    </a>
                </li>
                <li>
                    <a href="<?php echo site_url('institution/restore_points'); ?>" class="submenu-link <?php echo ($current_page == 'restore_points') ? 'active' : ''; ?>">
                        <i class="fa-solid fa-shield-halved" style="font-size: 11px; margin-right: 6px; color: #059669;"></i> Restore Points
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($is_super_or_inst_admin || $can_view_module('setting_school')): ?>
                <li>
                    <a href="<?php echo site_url('institution/attendance_types'); ?>" class="submenu-link <?php echo in_array($current_page, array('attendance_types', 'attendance_type', 'attendance_type_settings')) ? 'active' : ''; ?>">
                        <i class="fa-solid fa-clipboard-user" style="font-size: 11px; margin-right: 6px;"></i> Attendance Type
                    </a>
                </li>
                <li>
                    <a href="<?php echo site_url('institution/live_class_settings'); ?>" class="submenu-link <?php echo in_array($current_page, array('live_class_settings', 'live_class_setting')) ? 'active' : ''; ?>">
                        <i class="fa-solid fa-video" style="font-size: 11px; margin-right: 6px;"></i> Live Class Setting
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($is_super_or_inst_admin || $can_view_module('setting_whatsapp')): ?>
                <li>
                    <a href="<?php echo site_url('institution/whatsapp_settings'); ?>" class="submenu-link <?php echo in_array($current_page, array('whatsapp_settings', 'whatsapp_setting')) ? 'active' : ''; ?>">
                        <i class="fa-brands fa-whatsapp" style="font-size: 12px; margin-right: 6px; color: #25D366;"></i> WhatsApp Setting
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($is_super_or_inst_admin || $can_view_module('domain_request')): ?>
                <li>
                    <a href="<?php echo site_url('institution/domain_settings'); ?>" class="submenu-link <?php echo in_array($current_page, array('domain_settings', 'domain_setting')) ? 'active' : ''; ?>">
                        <i class="fa-solid fa-globe" style="font-size: 11px; margin-right: 6px;"></i> Domain & URL Setting
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($is_super_or_inst_admin): ?>
                <li>
                    <a href="<?php echo site_url('institution/subscription'); ?>" class="submenu-link <?php echo ($current_page == 'subscription') ? 'active' : ''; ?>">
                        <i class="fa-solid fa-box-archive" style="font-size: 11px; margin-right: 6px;"></i> Subscription
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($is_super_or_inst_admin || $can_view_module('setting_payment')): ?>
                <li>
                    <a href="<?php echo site_url('institution/payment_methods'); ?>" class="submenu-link <?php echo in_array($current_page, array('payment_methods', 'payment_method')) ? 'active' : ''; ?>">
                        <i class="fa-solid fa-credit-card" style="font-size: 11px; margin-right: 6px;"></i> Payment Method
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($is_super_or_inst_admin || $can_view_module('setting_email')): ?>
                <li>
                    <a href="<?php echo site_url('institution/email_settings'); ?>" class="submenu-link <?php echo in_array($current_page, array('email_settings', 'email_setting')) ? 'active' : ''; ?>">
                        <i class="fa-solid fa-envelope" style="font-size: 11px; margin-right: 6px;"></i> Email Setting
                    </a>
                </li>
                <?php endif; ?>
                <?php if ($is_super_or_inst_admin || $can_view_module('setting_global')): ?>
                <li>
                    <a href="<?php echo site_url('institution/currency_settings'); ?>" class="submenu-link <?php echo in_array($current_page, array('currency_settings', 'currency_setting')) ? 'active' : ''; ?>">
                        <i class="fa-solid fa-coins" style="font-size: 11px; margin-right: 6px;"></i> Currency Setting
                    </a>
                </li>
                <li>
                    <a href="<?php echo site_url('institution/sessions'); ?>" class="submenu-link <?php echo in_array($current_page, array('sessions', 'session_settings')) ? 'active' : ''; ?>">
                        <i class="fa-solid fa-calendar-days" style="font-size: 11px; margin-right: 6px;"></i> Session Setting
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </li>
        <?php endif; ?>

        <?php endif; // End of !$is_sub_expired_sb condition ?>
    </ul>

    <!-- Institution User Profile Footer -->
    <div class="sidebar-user" id="userProfileBtn">
        <div class="user-left">
            <div class="user-avatar-badge">
                <i class="fa-solid fa-user-tie"></i>
            </div>
            <div class="user-left-info">
                <h5><?php echo htmlspecialchars($admin_display); ?> <i class="fa-solid fa-chevron-down" style="font-size: 9px;"></i></h5>
                <p><?php echo htmlspecialchars($admin_email); ?></p>
            </div>
        </div>
        <i class="fa-solid fa-ellipsis" style="color: #64748b; font-size: 13px;" id="threeDotBtn"></i>

        <!-- Interactive Popup Dropdown Menu -->
        <div class="user-popup-menu" id="userPopupMenu">
            <a href="<?php echo site_url('institution/profile'); ?>" class="popup-item">
                <i class="fa-solid fa-user-gear"></i> Profile Settings
            </a>
            <div class="popup-divider"></div>
            <a href="<?php echo site_url('institution/logout'); ?>" class="popup-item logout">
                <i class="fa-solid fa-arrow-right-from-bracket"></i> Logout
            </a>
        </div>
    </div>
</aside>

<!-- Mobile Sidebar Backdrop Overlay -->
<div class="sidebar-backdrop" id="sidebarBackdrop"></div>

<script>
    (function initInstSidebar() {
        function setupMenuToggles() {
            // Sidebar Toggle (Mobile Drawer & Desktop Collapse)
            if (!document.datasetInstSidebarToggleBound) {
                document.datasetInstSidebarToggleBound = true;

                const sidebar = document.querySelector('.sidebar');
                const backdrop = document.getElementById('sidebarBackdrop');
                const closeBtn = document.getElementById('mobileSidebarCloseBtn');

                function openMobileSidebar() {
                    if (sidebar) sidebar.classList.add('mobile-open');
                    if (backdrop) backdrop.classList.add('active');
                    document.body.classList.add('sidebar-open-mobile');
                }

                function closeMobileSidebar() {
                    if (sidebar) sidebar.classList.remove('mobile-open');
                    if (backdrop) backdrop.classList.remove('active');
                    document.body.classList.remove('sidebar-open-mobile');
                }

                document.addEventListener('click', function(e) {
                    const toggleBtn = e.target.closest('#sidebarToggleBtn, #headerSidebarToggleBtn');
                    if (toggleBtn && sidebar) {
                        e.preventDefault();
                        e.stopPropagation();
                        if (window.innerWidth <= 992) {
                            if (sidebar.classList.contains('mobile-open')) {
                                closeMobileSidebar();
                            } else {
                                openMobileSidebar();
                            }
                        } else {
                            sidebar.classList.toggle('collapsed');
                            document.body.classList.toggle('sidebar-collapsed');
                        }
                    }
                });

                if (backdrop) {
                    backdrop.addEventListener('click', function(e) {
                        e.preventDefault();
                        closeMobileSidebar();
                    });
                }

                if (closeBtn) {
                    closeBtn.addEventListener('click', function(e) {
                        e.preventDefault();
                        closeMobileSidebar();
                    });
                }

                // Close drawer on Escape key
                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape' && sidebar && sidebar.classList.contains('mobile-open')) {
                        closeMobileSidebar();
                    }
                });

                // Auto-close drawer on mobile when clicking regular navigation links
                if (sidebar) {
                    sidebar.addEventListener('click', function(e) {
                        const link = e.target.closest('.menu-link, .submenu-link');
                        if (link && window.innerWidth <= 992) {
                            // Don't close if clicking a submenu accordion toggle
                            if (link.id && link.id.includes('Toggle')) return;
                            closeMobileSidebar();
                        }
                    });
                }
            }

            // Submenu dropdown toggles
            const toggles = ['frontendToggle', 'settingsToggle', 'studentToggle', 'studentDetailsToggle', 'parentsToggle', 'employeeToggle', 'hrToggle', 'cardToggle', 'certificateToggle', 'teacherToggle', 'admissionToggle', 'academicToggle', 'liveClassToggle', 'attachmentsToggle', 'homeworkToggle', 'examMasterToggle', 'onlineExamToggle', 'attendanceToggle', 'libraryToggle', 'eventsToggle', 'commToggle', 'accountingToggle', 'officeAccToggle', 'reportsToggle', 'alumniToggle', 'inventoryToggle', 'supervisionToggle', 'receptionToggle', 'feesToggle'];
            toggles.forEach(id => {
                const btn = document.getElementById(id);
                if (btn && !btn.dataset.bound) {
                    btn.dataset.bound = 'true';
                    btn.addEventListener('click', function(e) {
                        e.stopPropagation();
                        const menuItem = btn.parentElement;
                        menuItem.classList.toggle('open');
                        const submenu = menuItem.querySelector('.submenu');
                        if (submenu) {
                            submenu.style.display = menuItem.classList.contains('open') ? 'block' : 'none';
                        }
                    });
                }
            });

            // Nested Offline Payments Accordion Toggle
            const offPayBtn = document.getElementById('offlinePayToggle');
            const offPaySub = document.getElementById('offlinePaySubmenu');
            if (offPayBtn && offPaySub && !offPayBtn.dataset.bound) {
                offPayBtn.dataset.bound = 'true';
                offPayBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const isShown = (offPaySub.style.display === 'block');
                    offPaySub.style.display = isShown ? 'none' : 'block';
                });
            }

            // Profile Popup Toggle
            const userProfileBtn = document.getElementById('userProfileBtn');
            const userPopupMenu = document.getElementById('userPopupMenu');
            if (userProfileBtn && userPopupMenu && !userProfileBtn.dataset.bound) {
                userProfileBtn.dataset.bound = 'true';
                userProfileBtn.addEventListener('click', function(e) {
                    if (e.target.closest('#userPopupMenu')) return;
                    e.stopPropagation();
                    userPopupMenu.classList.toggle('show');
                });

                document.addEventListener('click', function(e) {
                    if (!userProfileBtn.contains(e.target)) {
                        userPopupMenu.classList.remove('show');
                    }
                });
            }

            // Search Filter (supports nested submenu items & auto-expands matching parents)
            const searchInput = document.getElementById('menuSearchInput');
            if (searchInput && !searchInput.dataset.bound) {
                searchInput.dataset.bound = 'true';
                const items = document.querySelectorAll('.menu-list .menu-item');
                const catTitles = document.querySelectorAll('.menu-list .menu-category-title');
                searchInput.addEventListener('input', function() {
                    const q = this.value.toLowerCase().trim();
                    catTitles.forEach(ct => {
                        ct.style.display = q ? 'none' : '';
                    });
                    items.forEach(it => {
                        const submenus = it.querySelectorAll('.submenu');
                        const subLis = it.querySelectorAll('.submenu li');
                        if (!q) {
                            it.style.display = '';
                            subLis.forEach(li => li.style.display = '');
                            if (it.dataset.searchOpened === '1') {
                                it.classList.remove('open');
                                delete it.dataset.searchOpened;
                                submenus.forEach(sm => sm.style.display = '');
                            }
                            return;
                        }
                        const parentLink = it.querySelector(':scope > .menu-link');
                        const parentTxt = (parentLink ? parentLink.textContent : it.textContent).toLowerCase();
                        const parentMatch = parentTxt.includes(q);
                        let anySubMatch = false;
                        if (subLis.length > 0) {
                            subLis.forEach(li => {
                                const liTxt = li.textContent.toLowerCase();
                                const matched = parentMatch || liTxt.includes(q);
                                li.style.display = matched ? '' : 'none';
                                if (matched && !parentMatch) anySubMatch = true;
                            });
                        }
                        if (parentMatch || anySubMatch) {
                            it.style.display = '';
                            if (submenus.length > 0 && anySubMatch) {
                                if (!it.classList.contains('open')) {
                                    it.dataset.searchOpened = '1';
                                }
                                it.classList.add('open');
                                submenus.forEach(sm => {
                                    if (sm.querySelector('li:not([style*="display: none"])')) {
                                        sm.style.display = 'block';
                                    }
                                });
                            }
                        } else {
                            it.style.display = 'none';
                        }
                    });
                });
            }
            // Auto-scroll active menu item into view
            const activeItem = document.querySelector('.sidebar .submenu-link.active, .sidebar .menu-item.active');
            if (activeItem) {
                // Delay slightly to ensure accordion animation/display has rendered
                setTimeout(function() {
                    activeItem.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }, 100);
            }
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', setupMenuToggles);
        } else {
            setupMenuToggles();
        }
    })();
</script>
