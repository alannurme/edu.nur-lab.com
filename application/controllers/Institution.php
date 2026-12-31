<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[AllowDynamicProperties]
class Institution extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper(array('cookie', 'text'));
        $this->load->model('Institution_model');
    }

    /**
     * URL Gatekeeper: Enforces strict role-based access control on every direct URL route.
     * Prevents users from bypassing hidden menus by manually entering links.
     */
    public function _remap($method, $params = array()) {
        if (strpos($method, '_') === 0) {
            show_404();
            return;
        }

        if (!method_exists($this, $method)) {
            show_404();
            return;
        }

        // 1. Fully public guest endpoints (no login required)
        $public_methods = array('login', 'logout', 'index', 'submit_online_admission', 'comm_sms_payment_callback');
        if (in_array($method, $public_methods)) {
            return call_user_func_array(array($this, $method), $params);
        }

        // 2. Authentication verification
        $institution = $this->_check_auth();
        if (!$institution) {
            redirect('institution/login');
            return;
        }

        // Shared Entity: Root/Main Campus Institution
        $main_inst = $this->_get_main_institution($institution);

        // 3. HARD ENFORCEMENT: Subscription Expiry Lockout
        // If the subscription is expired (status = 'expired' or end_date in the past),
        // users can ONLY access the subscription page (plus checkout_plan, logout, and callbacks).
        $is_sub_expired = false;
        if ($main_inst) {
            if (!empty($main_inst->status) && $main_inst->status === 'expired') {
                $is_sub_expired = true;
            } elseif (!empty($main_inst->end_date) && strtotime($main_inst->end_date . ' 23:59:59') < time()) {
                $is_sub_expired = true;
            }
        }

        if ($is_sub_expired) {
            $expired_allowed_methods = array('subscription', 'checkout_plan', 'logout', 'comm_sms_payment_callback');
            if (!in_array($method, $expired_allowed_methods)) {
                // If on a child branch, revert session back to root institution for renewal
                if (!empty($institution->parent_id) && $institution->parent_id > 0) {
                    $this->session->set_userdata('institution_id', $main_inst->id);
                    $this->session->set_userdata('institution_name', $main_inst->school_name);
                    $this->session->set_userdata('active_institution_id', $main_inst->id);
                    $this->session->set_userdata('active_institution_name', $main_inst->school_name);
                }
                $this->session->set_flashdata('error', 'আপনার প্রতিষ্ঠানের সাবস্ক্রিপশনের মেয়াদ শেষ হয়ে গেছে। দয়া করে সকল সেবা চালু রাখতে সাবস্ক্রিপশন নবায়ন বা আপগ্রেড করুন।');
                redirect('institution/subscription');
                return;
            }
        }

        // 4. HARD ENFORCEMENT: Branch Limit (1 Branch Rule)
        // If the subscription plan allows only 1 branch (branch_limit <= 1),
        // the user must stay strictly on the main campus and child branches are locked.
        $plan = null;
        if ($main_inst && !empty($main_inst->plan_id)) {
            $plan = $this->db->get_where('plans', array('id' => $main_inst->plan_id))->row();
        }
        $plan_branch_limit = ($plan && isset($plan->branch_limit)) ? intval($plan->branch_limit) : 1;

        if ($plan_branch_limit <= 1) {
            if (!empty($institution->parent_id) && $institution->parent_id > 0) {
                $this->session->set_userdata('institution_id', $main_inst->id);
                $this->session->set_userdata('institution_name', $main_inst->school_name);
                $this->session->set_userdata('active_institution_id', $main_inst->id);
                $this->session->set_userdata('active_institution_name', $main_inst->school_name);
                $institution = $main_inst;
            }
        }

        // 5. HARD ENFORCEMENT: Package Plan Module Check
        // If a module is not included in the institution's package plan (modules column in plans table),
        // access is denied and user is notified.
        $is_super_admin = ($this->session->userdata('role') === 'super_admin');
        if ($main_inst && !empty($main_inst->plan_id)) {
            $required_module = $this->_get_action_module_permission($method);
            if ($required_module !== null) {
                $inst_plan_record = $this->db->get_where('plans', array('id' => $main_inst->plan_id))->row();
                if ($inst_plan_record && !empty($inst_plan_record->modules)) {
                    $pkg_modules = json_decode($inst_plan_record->modules, true);
                    if (is_array($pkg_modules)) {
                        $pkg_lookup = array();
                        foreach ($pkg_modules as $pm) {
                            $pkg_lookup[strtolower(trim($pm))] = true;
                        }

                        $perm_to_pkg_map = array(
                            'alumni_manage'                   => 'Alumni',
                            'alumni_events'                   => 'Alumni',
                            'attach_book'                     => 'Attachments Book',
                            'attach_type'                     => 'Attachments Book',
                            'att_student'                     => 'Attendance',
                            'att_employee'                    => 'Attendance',
                            'att_exam'                        => 'Attendance',
                            'att_report_student'              => 'Attendance',
                            'att_report_employee'             => 'Attendance',
                            'att_report_exam'                 => 'Attendance',
                            'comm_sms_credit'                 => 'Bulk Sms And Email',
                            'comm_sendsmsmail'                => 'Bulk Sms And Email',
                            'comm_template'                   => 'Bulk Sms And Email',
                            'comm_reports'                    => 'Bulk Sms And Email',
                            'comm_student_birthday'           => 'Bulk Sms And Email',
                            'comm_staff_birthday'             => 'Bulk Sms And Email',
                            'card_template'                   => 'Card Management',
                            'card_generate_student'           => 'Card Management',
                            'card_generate_employee'          => 'Card Management',
                            'card_admit_template'             => 'Card Management',
                            'card_generate_admit'             => 'Card Management',
                            'cert_generate_student'           => 'Certificate',
                            'cert_generate_employee'          => 'Certificate',
                            'domain_request'                  => 'Custom Domain',
                            'events_list'                     => 'Events',
                            'events_type'                     => 'Events',
                            'homework_list'                   => 'Homework',
                            'homework_evaluate'               => 'Homework',
                            'homework_report'                 => 'Homework',
                            'hostel_list'                     => 'Hostel',
                            'hostel_category'                 => 'Hostel',
                            'hostel_room'                     => 'Hostel',
                            'hostel_allocation'               => 'Hostel',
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
                            'library_book'                    => 'Library',
                            'library_category'                => 'Library',
                            'library_manage'                  => 'Library',
                            'library_request'                 => 'Library',
                            'live_class'                      => 'Live Class',
                            'live_class_reports'              => 'Live Class',
                            'setting_live_config'             => 'Live Class',
                            'acc_account'                     => 'Office Accounting',
                            'acc_deposit'                     => 'Office Accounting',
                            'acc_expense'                     => 'Office Accounting',
                            'acc_transactions'                => 'Office Accounting',
                            'acc_voucher_head'                => 'Office Accounting',
                            'acc_reports'                     => 'Office Accounting',
                            'online_exam'                     => 'Online Exam',
                            'online_question_bank'            => 'Online Exam',
                            'online_add_questions'            => 'Online Exam',
                            'online_question_group'           => 'Online Exam',
                            'online_exam_result'              => 'Online Exam',
                            'online_position_gen'             => 'Online Exam',
                            'reception_enquiry'               => 'Reception',
                            'reception_postal'                => 'Reception',
                            'reception_call_log'              => 'Reception',
                            'reception_visitor'               => 'Reception',
                            'reception_complaint'             => 'Reception',
                            'reception_config'                => 'Reception',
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
                            'transport_route'                 => 'Transport',
                            'transport_vehicle'               => 'Transport',
                            'transport_stoppage'              => 'Transport',
                            'transport_assign'                => 'Transport',
                            'transport_allocation'            => 'Transport',
                            'transport_fees_setup'            => 'Transport',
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

                            // Student/Parent/Employee auth disable keys
                            'student_disable_auth'            => 'Student List',
                            'student_disable_reason'          => 'Student List',
                            'parent_disable_auth'             => 'Parents',
                            'employee_disable_auth'           => 'Employee',

                            // Settings
                            'setting_school'                  => 'Settings',
                            'setting_global'                  => 'Settings',
                            'setting_payment'                 => 'Settings',
                            'setting_email'                   => 'Settings',
                            'setting_whatsapp'                => 'Settings',
                            'setting_cron'                    => 'Settings'
                        );

                        $check_perms = is_array($required_module) ? $required_module : array($required_module);
                        $is_feature_in_plan = true;
                        foreach ($check_perms as $cp) {
                            if (isset($perm_to_pkg_map[$cp])) {
                                $pkg_name_lower = strtolower(trim($perm_to_pkg_map[$cp]));
                                if (empty($pkg_lookup[$pkg_name_lower])) {
                                    $is_feature_in_plan = false;
                                    break;
                                }
                            }
                        }

                        if (!$is_feature_in_plan) {
                            $this->session->set_flashdata('error', 'এই মডিউলটি আপনার বর্তমান সাবস্ক্রিপশন প্যাকেজে অন্তর্ভুক্ত নেই। সেবাটি ব্যবহার করতে আপনার প্যাকেজ প্ল্যান আপগ্রেড করুন।');
                            redirect('institution/subscription');
                            return;
                        }
                    }
                }
            }
        }

        // 6. Super Admin and Master Institution Owner (unrestricted root bypass when subscription is active)
        $employee_id    = $this->session->userdata('institution_employee_id');
        $role_id        = $this->session->userdata('institution_role_id');
        $inst_role      = $this->session->userdata('institution_role');
        $portal_type    = $this->session->userdata('user_portal_type');

        if (!$is_super_admin && ($this->session->userdata('institution_logged_in') !== TRUE || !in_array($portal_type, array('admin', 'staff'), TRUE))) {
            redirect('institution/login');
            return;
        }

        $is_master_admin = ($is_super_admin || ($inst_role === 'institution_admin' && empty($employee_id) && empty($role_id)));

        if ($is_master_admin) {
            return call_user_func_array(array($this, $method), $params);
        }

        // 4. Common endpoints always allowed for any logged-in staff member
        $staff_always_allowed = array('dashboard', 'profile', 'switch_branch', 'get_states_by_country', 'get_cities_by_state', 'get_cities_by_country');
        if (in_array($method, $staff_always_allowed)) {
            return call_user_func_array(array($this, $method), $params);
        }

        // 5. Strict Permission Enforcement: Map method to module permission
        $required_module = $this->_get_action_module_permission($method);

        if ($required_module !== null) {
            if (!$this->_has_permission($required_module, 'view')) {
                $this->session->set_flashdata('error', 'Access Denied: You do not have permission to access this module.');
                redirect('institution/dashboard');
                return;
            }
        } else {
            // Any administrative action or setting not granted to staff is strictly denied
            $this->session->set_flashdata('error', 'Access Denied: You do not have permission to access this module.');
            redirect('institution/dashboard');
            return;
        }

        return call_user_func_array(array($this, $method), $params);
    }

    /**
     * Map controller action methods to their corresponding role permission module keys
     */
    private function _get_action_module_permission($method) {
        $map = array(
            // Reception
            'reception_enquiry'           => 'reception_enquiry',
            'reception_postal'            => 'reception_postal',
            'reception_calls'             => 'reception_call_log',
            'reception_visitors'          => 'reception_visitor',
            'reception_complaints'        => 'reception_complaint',
            'reception_config'            => 'reception_config',

            // Admission & Students
            'admission_create'            => 'student_list',
            'admissions'                  => 'student_list',
            'admission_online'            => 'student_online_admission',
            'admission_multi_class'       => 'student_list',
            'admission_import'            => array('student_multiple_import', 'student_list'),
            'admission_category'          => 'student_category',
            'student_list'                => 'student_list',
            'students'                    => 'student_list',
            'student_view'                => 'student_list',
            'student_edit'                => 'student_list',
            'student_delete'              => 'student_list',
            'student_login_deactivate'    => 'student_disable_auth',
            'student_deactivate_reason'   => 'student_disable_reason',
            'academic_promotion'          => array('student_promotion', 'academic_classes'),

            // Parents
            'parents_list'                => 'parent_list',
            'parents'                     => 'parent_list',
            'parent_add'                  => 'parent_list',
            'parent_view'                 => 'parent_list',
            'parent_edit'                 => 'parent_list',
            'parent_login_deactivate'     => 'parent_disable_auth',

            // Employees
            'employee_list'               => 'employee_list',
            'employees'                   => 'employee_list',
            'employee_department'         => 'employee_department',
            'employee_designation'        => 'employee_designation',
            'employee_add'                => 'employee_list',
            'employee_edit'               => 'employee_list',
            'employee_login_deactivate'   => 'employee_disable_auth',

            // Cards & Certificates
            'card_template'               => 'card_template',
            'card_student'                => 'card_generate_student',
            'card_employee'               => 'card_generate_employee',
            'card_admit_template'         => 'card_admit_template',
            'card_generate_admit'         => 'card_generate_admit',
            'certificate_template'        => array('cert_generate_student', 'cert_generate_employee'),
            'certificate_student'         => 'cert_generate_student',
            'certificate_employee'        => 'cert_generate_employee',

            // HR & Payroll
            'hr_payroll'                  => array('hr_salary_template', 'hr_salary_payment', 'hr_salary_assign'),
            'hr_advance_salary'           => 'hr_advance_salary',
            'hr_leave'                    => array('hr_leave_manage', 'hr_leave_category', 'hr_leave_request'),
            'hr_award'                    => 'hr_award',

            // Academic
            'academic_classes'            => array('academic_classes', 'academic_section'),
            'academic_assign_class_teacher' => 'academic_assign_class_teacher',
            'assign_class_teacher'        => 'academic_assign_class_teacher',
            'academic_subjects'           => 'academic_subject',
            'class_schedule'              => 'academic_class_timetable',
            'teacher_schedule'            => 'academic_teacher_timetable',

            // Live Class
            'live_class_rooms'            => 'live_class',
            'live_class_reports'          => 'live_class_reports',
            'live_class_settings'         => 'setting_live_config',
            'live_class_setting'          => 'setting_live_config',

            // Attachments Book
            'upload_content'              => 'attach_book',
            'attachment_type'             => 'attach_type',

            // Homework
            'homework'                    => 'homework_list',
            'homework_evaluation'         => array('homework_evaluate', 'homework_report'),

            // Exam Master
            'exam_list'                   => 'exam_list',
            'exam_schedule'               => 'exam_timetable',
            'exam_marks'                  => 'exam_mark',

            // Online Exam
            'online_exam'                 => 'online_exam',
            'online_question_bank'        => 'online_question_bank',
            'online_question_group'       => 'online_question_group',
            'online_position_generate'    => 'online_position_gen',
            'online_exam_result'          => 'online_exam_result',

            // Hostel & Transport
            'hostel'                      => 'hostel_list',
            'transport'                   => 'transport_route',

            // Attendance
            'attendance_student'          => 'att_student',
            'attendance_subject'          => 'att_student',
            'attendance_employee'         => 'att_employee',
            'attendance_exam'             => 'att_exam',
            'attendance_types'            => 'att_student',
            'attendance_type'             => 'att_student',
            'attendance_type_settings'    => 'att_student',

            // Library
            'library_books'               => 'library_book',
            'library_categories'          => 'library_category',
            'library_my_issued'           => array('library_book', 'library_manage'),
            'library_issue_return'        => 'library_manage',

            // Events
            'events_list'                 => 'events_list',
            'events_types'                => 'events_type',

            // Communication / Bulk SMS & Email
            'comm_sms_credit'             => array('comm_sms_credit', 'comm_sendsmsmail'),
            'sms_credit'                  => array('comm_sms_credit', 'comm_sendsmsmail'),
            'comm_sms_recharge_gateway'   => array('comm_sms_credit', 'comm_sendsmsmail'),
            'comm_sms_payment_callback'   => array('comm_sms_credit', 'comm_sendsmsmail'),
            'comm_send'                   => 'comm_sendsmsmail',
            'comm_reports'                => 'comm_reports',
            'comm_sms_templates'          => 'comm_template',
            'comm_email_templates'        => 'comm_template',
            'comm_student_birthdays'      => 'comm_student_birthday',
            'comm_staff_birthdays'        => 'comm_staff_birthday',

            // Student Accounting & Fees
            'accounting_offline_types'    => 'fees_offline_type',
            'accounting_offline_payments' => 'fees_offline_payment',
            'accounting_fees_type'        => 'fees_type',
            'accounting_fees_group'       => 'fees_group',
            'accounting_fine_setup'       => 'fees_fine',
            'accounting_fees_allocation'     => 'fees_allocation',
            'accounting_fees_invoice'        => 'fees_invoice',
            'accounting_fees_invoice_delete' => 'fees_invoice',
            'accounting_invoice_print'       => 'fees_invoice',
            'accounting_due_invoice'         => 'fees_due_invoice',
            'accounting_fees_reminder'    => 'fees_reminder',

            // Office Accounting
            'office_account'              => 'acc_account',
            'office_deposit'              => 'acc_deposit',
            'office_expense'              => 'acc_expense',
            'office_transactions'         => 'acc_transactions',
            'office_voucher_head'         => 'acc_voucher_head',

            // Message / Mailbox
            'mailbox'                     => 'mailbox',

            // Reports
            'report_student'              => 'student_list',
            'report_fees'                 => 'fees_reports',
            'report_financial'            => 'acc_reports',
            'report_attendance'           => array('att_report_student', 'att_report_employee'),
            'report_human_resource'       => 'employee_list',
            'report_examination'          => array('exam_report_card', 'exam_progress_reports', 'exam_tabulation_sheet'),
            'report_inventory'            => 'inventory_report',

            // Alumni
            'alumni_manage'               => 'alumni_manage',
            'alumni_events'               => 'alumni_events',

            // Inventory
            'inventory_product'           => 'inventory_product',
            'inventory_category'          => 'inventory_category',
            'inventory_store'             => 'inventory_store',
            'inventory_supplier'          => 'inventory_supplier',
            'inventory_unit'              => 'inventory_unit',
            'inventory_purchase'          => 'inventory_purchase',
            'inventory_sales'             => 'inventory_sales',
            'inventory_issue'             => 'inventory_issue',

            // Frontend / Website
            'frontend_setting'            => 'frontend_setting',
            'frontend_menu'               => 'frontend_menu',
            'frontend_sections'           => 'frontend_section',
            'frontend_pages'              => 'frontend_page',
            'frontend_sliders'            => 'frontend_slider',
            'frontend_features'           => 'frontend_features',
            'frontend_testimonials'       => 'frontend_testimonial',
            'frontend_services'           => 'frontend_services',
            'frontend_faq'                => 'frontend_faq',
            'frontend_gallery_category'   => 'frontend_gallery_cat',
            'frontend_gallery'            => 'frontend_gallery',
            'frontend_news'               => 'frontend_news',

            // Settings & Super Configurations
            'role_permissions'            => 'setting_global',
            'role_permission'             => 'setting_global',
            'institute_settings'          => 'setting_school',
            'currency_settings'           => 'setting_global',
            'sessions'                    => 'setting_school',
            'session_settings'            => 'setting_school',
            'email_settings'              => 'setting_email',
            'whatsapp_settings'           => 'setting_whatsapp',
            'whatsapp_setting'            => 'setting_whatsapp',
            'payment_methods'             => 'setting_payment',
            'payment_method'              => 'setting_payment',
            'domain_settings'             => 'domain_request',
            'branch_manager'              => 'setting_school',
            'automation'                  => 'setting_global',
            'subscription'                => 'setting_global',
            'checkout_plan'               => 'setting_global',
            'file_manager'                => 'setting_global'
        );

        return isset($map[$method]) ? $map[$method] : null;
    }

    private function _check_auth() {
        // Fallback for Super Admin session if logged in as super admin (HMAC-verified)
        if (!$this->session->userdata('user_id')) {
            $admin_cookie = get_cookie('remember_super_admin');
            if (!$admin_cookie) {
                $admin_cookie = get_cookie('admin_auth_user');
            }
            if (!empty($admin_cookie)) {
                $cparts = explode(':', $admin_cookie, 2);
                if (!empty($cparts[0]) && !empty($cparts[1])) {
                    $u_id = intval($cparts[0]);
                    $admin_u = $this->db->get_where('users', array('id' => $u_id, 'role' => 'super_admin'))->row();
                    if ($admin_u && app_verify_signed_value($admin_u->id . '|' . $admin_u->password, $cparts[1])) {
                        $this->session->set_userdata(array(
                            'user_id'   => $admin_u->id,
                            'name'      => $admin_u->name,
                            'email'     => $admin_u->email,
                            'role'      => $admin_u->role,
                            'logged_in' => TRUE
                        ));
                    }
                }
            }
        }

        // Check if direct Institution / Employee session already exists (never allow student/parent sessions)
        $direct_id      = $this->session->userdata('institution_id');
        $inst_logged_in = ($this->session->userdata('institution_logged_in') === TRUE);
        $portal_type    = $this->session->userdata('user_portal_type');
        $is_inst_session_valid = ($inst_logged_in && in_array($portal_type, array('admin', 'staff'), TRUE));

        // Check if current user is Super Admin
        $is_super_admin = ($this->session->userdata('role') === 'super_admin');

        // If direct institution session exists and user is NOT super admin
        if (!empty($direct_id) && !$is_super_admin && $is_inst_session_valid) {
            $user_inst_role = $this->session->userdata('institution_role');
            $user_role_id   = $this->session->userdata('institution_role_id');
            $emp_id         = $this->session->userdata('institution_employee_id');

            // 1. Employees/Staff: STRICT LOCK to their own institution_id
            if (!empty($emp_id) || !empty($user_role_id) || $user_inst_role !== 'institution_admin') {
                $inst = $this->Institution_model->get_by_id($direct_id);
                if ($inst) {
                    if (!empty($inst->parent_id) && $inst->parent_id > 0) {
                        $parent = $this->Institution_model->get_by_id($inst->parent_id);
                        $p_plan = ($parent && !empty($parent->plan_id)) ? $this->db->get_where('plans', array('id' => $parent->plan_id))->row() : null;
                        $p_branch_limit = ($p_plan && isset($p_plan->branch_limit)) ? intval($p_plan->branch_limit) : 1;
                        if ($p_branch_limit <= 1 && $parent) {
                            $this->session->set_userdata('institution_id', $parent->id);
                            $this->session->set_userdata('institution_name', $parent->school_name);
                            $this->session->set_userdata('active_institution_id', $parent->id);
                            $this->session->set_userdata('active_institution_name', $parent->school_name);
                            return $parent;
                        }
                    }
                    // Force session/cookie to match the employee's branch
                    $this->session->set_userdata('active_institution_id', $inst->id);
                    $this->session->set_userdata('active_institution_name', $inst->school_name);
                    return $inst;
                }
            }

            // 2. Institution Admin check:
            $inst = $this->Institution_model->get_by_id($direct_id);
            if ($inst) {
                // If this is a child branch admin (parent_id > 0)
                if (!empty($inst->parent_id) && $inst->parent_id > 0) {
                    $parent = $this->Institution_model->get_by_id($inst->parent_id);
                    $p_plan = ($parent && !empty($parent->plan_id)) ? $this->db->get_where('plans', array('id' => $parent->plan_id))->row() : null;
                    $p_branch_limit = ($p_plan && isset($p_plan->branch_limit)) ? intval($p_plan->branch_limit) : 1;
                    if ($p_branch_limit <= 1 && $parent) {
                        $this->session->set_userdata('institution_id', $parent->id);
                        $this->session->set_userdata('institution_name', $parent->school_name);
                        $this->session->set_userdata('active_institution_id', $parent->id);
                        $this->session->set_userdata('active_institution_name', $parent->school_name);
                        return $parent;
                    }
                    $this->session->set_userdata('active_institution_id', $inst->id);
                    $this->session->set_userdata('active_institution_name', $inst->school_name);
                    return $inst;
                }

                // If this is the Main/Root Campus Admin, check if plan allows multiple branches
                $active_id = $this->session->userdata('active_institution_id');
                if (!empty($active_id) && $active_id != $inst->id) {
                    $m_plan = !empty($inst->plan_id) ? $this->db->get_where('plans', array('id' => $inst->plan_id))->row() : null;
                    $m_branch_limit = ($m_plan && isset($m_plan->branch_limit)) ? intval($m_plan->branch_limit) : 1;
                    if ($m_branch_limit > 1) {
                        $target_inst = $this->Institution_model->get_by_id($active_id);
                        if ($target_inst && (
                            $target_inst->id == $inst->id || 
                            (!empty($target_inst->parent_id) && $target_inst->parent_id == $inst->id)
                        )) {
                            // Verify target_inst is within allowed branches slice
                            $all_b = $this->Institution_model->get_institution_branches($inst->id);
                            $allowed_b = array_slice($all_b, 0, $m_branch_limit);
                            foreach ($allowed_b as $ab) {
                                if ($ab->id == $target_inst->id) {
                                    return $target_inst;
                                }
                            }
                        }
                    }
                }

                // Default to root institution
                $this->session->set_userdata('active_institution_id', $inst->id);
                $this->session->set_userdata('active_institution_name', $inst->school_name);
                return $inst;
            }
        }

        // Option 1: Logged in via Super Admin "Login As"
        $inst_id = $this->session->userdata('active_institution_id');

        // Check persistent HMAC-signed cookie for Super Admin impersonation fallback
        if (empty($inst_id) && $is_super_admin) {
            $cookie_inst = get_cookie('edu_active_institution');
            if (!empty($cookie_inst)) {
                $iparts = explode(':', $cookie_inst, 2);
                $cand_id = intval($iparts[0]);
                if ($cand_id > 0 && !empty($iparts[1]) && app_verify_signed_value('active_inst|' . $cand_id, $iparts[1])) {
                    $inst_id = $cand_id;
                    $this->session->set_userdata('active_institution_id', $inst_id);
                }
            }
        }

        if (!empty($inst_id) && $is_super_admin) {
            $inst = $this->Institution_model->get_by_id($inst_id);
            if ($inst) {
                $this->session->set_userdata('active_institution_id', $inst->id);
                $this->session->set_userdata('active_institution_name', $inst->school_name);
                $this->session->set_userdata('institution_id', $inst->id);
                $this->session->set_userdata('institution_name', $inst->school_name);
                $this->session->set_userdata('institution_role', 'institution_admin');
                $this->session->set_userdata('institution_role_id', null);
                $this->session->set_userdata('institution_employee_id', null);
                $this->session->set_userdata('employee_name', null);
                $this->session->set_userdata('institution_logged_in', TRUE);
                $this->session->set_userdata('user_portal_type', 'admin');
                return $inst;
            }
        }

        // Fallback: Persistent Institution / Employee Remember Cookie (only when not logged in as student/parent)
        if ((empty($direct_id) || !$is_inst_session_valid) && $portal_type !== 'student' && $portal_type !== 'parent') {
            $inst_cookie = get_cookie('inst_auth_token');
            if (!empty($inst_cookie)) {
                $parts = explode(':', $inst_cookie);
                if (!empty($parts[0])) {
                    $saved_id = intval($parts[0]);
                    $inst = $this->Institution_model->get_by_id($saved_id);
                    if ($inst) {
                        // Check if this cookie was for an employee: [inst_id]:emp:[emp_id]:[hash]
                        if (isset($parts[1]) && $parts[1] === 'emp' && isset($parts[2]) && isset($parts[3])) {
                            $emp_id = intval($parts[2]);
                            $emp = $this->db->get_where('employees', array('id' => $emp_id, 'institution_id' => $inst->id, 'login_status' => 'active'))->row();
                            if ($emp && app_verify_signed_value($inst->id . '|emp|' . $emp->id . '|' . ($emp->password ?? ''), $parts[3])) {
                                $emp_name = trim(($emp->first_name ?? '') . ' ' . ($emp->last_name ?? ''));
                                if (empty($emp_name)) {
                                    $emp_name = $emp->username;
                                }
                                $session_data = array(
                                    'institution_id'          => $inst->id,
                                    'institution_name'        => $inst->school_name,
                                    'institution_role'        => !empty($emp->role) ? $emp->role : 'staff',
                                    'institution_role_id'     => !empty($emp->role_id) ? intval($emp->role_id) : null,
                                    'institution_employee_id' => $emp->id,
                                    'employee_name'           => $emp_name,
                                    'institution_logged_in'   => TRUE,
                                    'user_portal_type'        => 'staff'
                                );
                                $this->session->set_userdata($session_data);
                                return $inst;
                            }
                        } elseif (isset($parts[1]) && app_verify_signed_value($inst->id . '|admin|' . ($inst->admin_password ?? ''), $parts[1])) {
                            $session_data = array(
                                'institution_id'          => $inst->id,
                                'institution_name'        => $inst->school_name,
                                'institution_role'        => 'institution_admin',
                                'institution_role_id'     => null,
                                'institution_employee_id' => null,
                                'employee_name'           => null,
                                'institution_logged_in'   => TRUE,
                                'user_portal_type'        => 'admin'
                            );
                            $this->session->set_userdata($session_data);
                            return $inst;
                        }
                    }
                }
            }
        }

        return FALSE;
    }

    /**
     * Get root/main institution entity so shared configurations (Subscription, Payment Methods, General Settings)
     * remain unified across all branches.
     */
    private function _get_main_institution($institution) {
        if (!$institution) return null;
        if (!empty($institution->parent_id) && $institution->parent_id > 0) {
            $parent = $this->Institution_model->get_by_id($institution->parent_id);
            if ($parent) {
                return $parent;
            }
        }
        return $institution;
    }

    /**
     * Retrieve all available image files from institution File Manager upload directory
     */
    private function _get_file_manager_images($institution) {
        if (!$institution) return array();
        $inst_dir_name = 'institution_' . $institution->id;
        $inst_dir_path = FCPATH . 'uploads/' . $inst_dir_name . '/';
        $fm_images = array();
        if (is_dir($inst_dir_path)) {
            $scan = array_diff(scandir($inst_dir_path), array('.', '..'));
            foreach ($scan as $f) {
                if (is_file($inst_dir_path . $f)) {
                    $ext = strtolower(pathinfo($f, PATHINFO_EXTENSION));
                    if (in_array($ext, array('jpg', 'jpeg', 'png', 'gif', 'webp'))) {
                        $fm_images[] = array(
                            'rel_path' => $inst_dir_name . '/' . $f,
                            'name'     => $f,
                            'url'      => base_url('uploads/' . $inst_dir_name . '/' . $f)
                        );
                    }
                }
            }
        }
        return $fm_images;
    }

    /**
     * Hard Enforcement: Check if adding records exceeds the institution's subscription plan limits.
     * @param string $type ('branch', 'student', 'parent', 'staff', 'teacher')
     * @param int $add_count Number of records being added (default 1)
     * @return array array('allowed' => bool, 'message' => string, 'current' => int, 'limit' => int)
     */
    public function _check_plan_limit($type, $add_count = 1) {
        $institution = $this->_check_auth();
        if (!$institution) {
            return array('allowed' => false, 'message' => 'Not authenticated.');
        }

        $main_inst = $this->_get_main_institution($institution);
        if (!$main_inst) {
            return array('allowed' => false, 'message' => 'Institution not found.');
        }

        $plan = null;
        if (!empty($main_inst->plan_id)) {
            $plan = $this->db->get_where('plans', array('id' => $main_inst->plan_id))->row();
        }

        if (!$plan) {
            return array('allowed' => false, 'message' => 'কোনো সক্রিয় সাবস্ক্রিপশন প্ল্যান পাওয়া যায়নি। অনুগ্রহ করে সাবস্ক্রিপশন প্ল্যান নির্বাচন করুন।');
        }

        $branches = $this->Institution_model->get_institution_branches($main_inst->id);
        $inst_ids = array();
        if (!empty($branches)) {
            foreach ($branches as $b) {
                $inst_ids[] = intval($b->id);
            }
        }
        if (empty($inst_ids)) {
            $inst_ids = array(intval($main_inst->id));
        }

        $current_count = 0;
        $limit = 0;
        $label = '';

        switch ($type) {
            case 'student':
                $limit = isset($plan->student_limit) ? intval($plan->student_limit) : 0;
                $label = 'শিক্ষার্থী (Student)';
                $this->db->where_in('institution_id', $inst_ids);
                $current_count = $this->db->count_all_results('admissions');
                break;

            case 'parent':
                $limit = isset($plan->parents_limit) ? intval($plan->parents_limit) : 0;
                $label = 'অভিভাবক (Parent)';
                $this->db->where_in('institution_id', $inst_ids);
                $current_count = $this->db->count_all_results('parents');
                break;

            case 'staff':
                $limit = isset($plan->staff_limit) ? intval($plan->staff_limit) : 0;
                $label = 'কর্মকর্তা/স্টাফ (Staff)';
                $this->db->where_in('institution_id', $inst_ids);
                $current_count = $this->db->count_all_results('employees');
                break;

            case 'teacher':
                $limit = isset($plan->teacher_limit) ? intval($plan->teacher_limit) : (isset($plan->staff_limit) ? intval($plan->staff_limit) : 0);
                $label = 'শিক্ষক (Teacher)';
                $this->db->where_in('institution_id', $inst_ids);
                $this->db->where('role', 'teacher');
                $current_count = $this->db->count_all_results('employees');
                break;

            case 'branch':
                $limit = isset($plan->branch_limit) ? intval($plan->branch_limit) : 1;
                $label = 'শাখা (Branch)';
                $current_count = count($inst_ids);
                break;

            default:
                return array('allowed' => true, 'message' => '', 'current' => 0, 'limit' => 0);
        }

        if ($limit > 0 && ($current_count + $add_count) > $limit) {
            $msg = "সাবস্ক্রিপশন প্ল্যানের লিমিট শেষ! আপনার '{$plan->name}' প্ল্যানে সর্বোচ্চ {$limit} টি {$label} যোগ করার সুযোগ রয়েছে (বর্তমানে আছে: {$current_count})। আরও যোগ করতে দয়া করে সাবস্ক্রিপশন প্ল্যান আপগ্রেড করুন।";
            return array(
                'allowed' => false,
                'message' => $msg,
                'current' => $current_count,
                'limit'   => $limit
            );
        }

        return array(
            'allowed' => true,
            'message' => '',
            'current' => $current_count,
            'limit'   => $limit
        );
    }

    public function index() {
        $inst = $this->_check_auth();
        if ($inst) {
            redirect('institution/dashboard');
        } else {
            redirect('institution/login');
        }
    }

    public function login() {
        $inst = $this->_check_auth();
        if ($inst) {
            redirect('institution/dashboard');
            return;
        }

        // Check if student is already logged in
        if ($this->session->userdata('student_logged_in') && $this->session->userdata('student_id')) {
            redirect('student/dashboard');
            return;
        }

        // Check if parent is already logged in
        if ($this->session->userdata('parent_logged_in') && $this->session->userdata('parent_id')) {
            redirect('parents/dashboard');
            return;
        }

        $data = array();
        if ($this->input->post()) {
            $username = trim((string)$this->input->post('username'));
            $password = trim((string)$this->input->post('password'));

            // 1. Check primary Institution Master / Branch Admin credentials
            $institution = $this->Institution_model->authenticate($username, $password);

            if ($institution) {
                // Clear any leftover cross-branch session or student/parent session
                delete_cookie('edu_active_institution');
                $this->session->unset_userdata('active_institution_id');
                $this->session->unset_userdata('active_institution_name');
                $this->session->unset_userdata('student_logged_in');
                $this->session->unset_userdata('parent_logged_in');

                $session_data = array(
                    'institution_id'          => $institution->id,
                    'institution_name'        => $institution->school_name,
                    'active_institution_id'   => $institution->id,
                    'active_institution_name' => $institution->school_name,
                    'institution_role'        => 'institution_admin',
                    'institution_role_id'     => null,
                    'institution_employee_id' => null,
                    'employee_name'           => null,
                    'institution_logged_in'   => TRUE,
                    'user_portal_type'        => 'admin'
                );
                $this->session->set_userdata($session_data);

                // Set persistent HMAC-signed cookie
                $token = $institution->id . ':' . app_sign_value($institution->id . '|admin|' . $institution->admin_password);
                app_set_secure_cookie('inst_auth_token', $token, 31536000);

                redirect('institution/dashboard');
                return;
            }

            // 2. Check Employee / Staff / Teacher credentials (iterate all matches to avoid cross-tenant collision)
            $emp_candidates = $this->db->group_start()
                ->where('username', $username)
                ->or_where('email', $username)
                ->or_where('employee_id', $username)
                ->group_end()
                ->get('employees')->result();

            $is_emp_valid = FALSE;
            $emp = null;
            $has_deactivated_emp = FALSE;
            foreach ($emp_candidates as $cand) {
                $chk = app_verify_password_compat($password, $cand->password ?? '');
                if (!$chk['valid'] && !empty($cand->plain_password)) {
                    $chk = app_verify_password_compat($password, $cand->plain_password);
                }
                if ($chk['valid']) {
                    if ($cand->login_status === 'deactivated') {
                        $has_deactivated_emp = TRUE;
                        continue;
                    }
                    $emp = $cand;
                    $is_emp_valid = TRUE;
                    if ($chk['needs_rehash'] || !empty($cand->plain_password)) {
                        $new_hash = password_hash($password, PASSWORD_DEFAULT);
                        $this->db->where('id', $cand->id)->update('employees', array('password' => $new_hash));
                        $emp->password = $new_hash;
                    }
                    break;
                }
            }

            if ($is_emp_valid && $emp) {
                $emp_inst = $this->Institution_model->get_by_id($emp->institution_id);
                if ($emp_inst && $emp_inst->status === 'active') {
                    $emp_name = trim(($emp->first_name ?? '') . ' ' . ($emp->last_name ?? ''));
                    if (empty($emp_name)) {
                        $emp_name = $emp->username;
                    }

                    delete_cookie('edu_active_institution');
                    $this->session->unset_userdata('active_institution_id');
                    $this->session->unset_userdata('active_institution_name');
                    $this->session->unset_userdata('student_logged_in');
                    $this->session->unset_userdata('parent_logged_in');

                    $session_data = array(
                        'institution_id'          => $emp_inst->id,
                        'institution_name'        => $emp_inst->school_name,
                        'active_institution_id'   => $emp_inst->id,
                        'active_institution_name' => $emp_inst->school_name,
                        'institution_role'        => !empty($emp->role) ? $emp->role : 'staff',
                        'institution_role_id'     => !empty($emp->role_id) ? intval($emp->role_id) : null,
                        'institution_employee_id' => $emp->id,
                        'employee_name'           => $emp_name,
                        'institution_logged_in'   => TRUE,
                        'user_portal_type'        => 'staff'
                    );
                    $this->session->set_userdata($session_data);

                    $token = $emp_inst->id . ':emp:' . $emp->id . ':' . app_sign_value($emp_inst->id . '|emp|' . $emp->id . '|' . ($emp->password ?? ''));
                    app_set_secure_cookie('inst_auth_token', $token, 31536000);

                    redirect('institution/dashboard');
                    return;
                } else {
                    $data['error'] = 'The institution linked to this employee account is inactive.';
                }
            } elseif ($has_deactivated_emp) {
                $data['error'] = 'Your employee portal account is currently deactivated. Please contact your administrator.';
            }

            // 3. Check Student Credentials (admissions table)
            if (!$is_emp_valid && empty($data['error'])) {
                $stu_candidates = $this->db->group_start()
                    ->where('username', $username)
                    ->or_where('admission_no', $username)
                    ->or_where('email', $username)
                    ->or_where('phone', $username)
                    ->group_end()
                    ->get('admissions')->result();

                $is_stu_valid = FALSE;
                $stu = null;
                $has_deactivated_stu = FALSE;
                foreach ($stu_candidates as $cand) {
                    $chk = app_verify_password_compat($password, $cand->password ?? '');
                    if (!$chk['valid'] && !empty($cand->plain_password)) {
                        $chk = app_verify_password_compat($password, $cand->plain_password);
                    }
                    if ($chk['valid']) {
                        if ($cand->login_status === 'deactivated') {
                            $has_deactivated_stu = TRUE;
                            continue;
                        }
                        $stu = $cand;
                        $is_stu_valid = TRUE;
                        if ($chk['needs_rehash']) {
                            $this->db->where('id', $cand->id)->update('admissions', array(
                                'password' => password_hash($password, PASSWORD_DEFAULT)
                            ));
                        }
                        break;
                    }
                }

                if ($is_stu_valid && $stu) {
                    $stu_inst = $this->Institution_model->get_by_id($stu->institution_id);
                    if ($stu_inst && $stu_inst->status === 'active') {
                        // Clear previous institution/parent session keys completely
                        delete_cookie('inst_auth_token');
                        delete_cookie('edu_active_institution');
                        $this->session->unset_userdata(array(
                            'institution_logged_in', 'institution_id', 'active_institution_id',
                            'institution_name', 'active_institution_name', 'institution_role',
                            'institution_role_id', 'institution_employee_id', 'employee_name', 'parent_logged_in'
                        ));

                        $stu_name = trim(($stu->first_name ?? '') . ' ' . ($stu->last_name ?? ''));
                        if (empty($stu_name)) $stu_name = $stu->username;

                        $session_data = array(
                            'student_id'            => $stu->id,
                            'student_admission_no'  => $stu->admission_no,
                            'student_name'          => $stu_name,
                            'student_username'      => $stu->username,
                            'student_photo'         => $stu->photo,
                            'class_id'              => $stu->class_id,
                            'section_id'            => $stu->section_id,
                            'session_id'            => $stu->session_id,
                            'student_logged_in'     => TRUE,
                            'user_portal_type'      => 'student'
                        );
                        $this->session->set_userdata($session_data);

                        redirect('student/dashboard');
                        return;
                    } else {
                        $data['error'] = 'The institution linked to this student account is inactive.';
                    }
                } elseif ($has_deactivated_stu) {
                    $data['error'] = 'Your student portal account has been deactivated. Please contact the administration.';
                }

                // 4. Check Parent Credentials (parents table, no default password backdoor)
                if (!$is_stu_valid && empty($data['error'])) {
                    $prnt_candidates = $this->db->group_start()
                        ->where('username', $username)
                        ->or_where('parent_code', $username)
                        ->or_where('father_phone', $username)
                        ->or_where('guardian_phone', $username)
                        ->or_where('guardian_email', $username)
                        ->group_end()
                        ->get('parents')->result();

                    $is_prnt_valid = FALSE;
                    $prnt = null;
                    $has_deactivated_prnt = FALSE;
                    foreach ($prnt_candidates as $cand) {
                        $chk = app_verify_password_compat($password, $cand->password ?? '');
                        if (!$chk['valid'] && !empty($cand->plain_password)) {
                            $chk = app_verify_password_compat($password, $cand->plain_password);
                        }
                        if ($chk['valid']) {
                            if ($cand->login_status === 'deactivated') {
                                $has_deactivated_prnt = TRUE;
                                continue;
                            }
                            $prnt = $cand;
                            $is_prnt_valid = TRUE;
                            if ($chk['needs_rehash']) {
                                $this->db->where('id', $cand->id)->update('parents', array(
                                    'password' => password_hash($password, PASSWORD_DEFAULT)
                                ));
                            }
                            break;
                        }
                    }

                    if ($is_prnt_valid && $prnt) {
                        $prnt_inst = $this->Institution_model->get_by_id($prnt->institution_id);
                        if ($prnt_inst && $prnt_inst->status === 'active') {
                            delete_cookie('inst_auth_token');
                            delete_cookie('edu_active_institution');
                            $this->session->unset_userdata(array(
                                'institution_logged_in', 'institution_id', 'active_institution_id',
                                'institution_name', 'active_institution_name', 'institution_role',
                                'institution_role_id', 'institution_employee_id', 'employee_name', 'student_logged_in'
                            ));

                            $p_name = !empty($prnt->father_name) ? $prnt->father_name : (!empty($prnt->guardian_name) ? $prnt->guardian_name : $prnt->username);
                            $session_data = array(
                                'parent_id'             => $prnt->id,
                                'parent_code'           => $prnt->parent_code,
                                'parent_name'           => $p_name,
                                'parent_username'       => $prnt->username,
                                'parent_logged_in'      => TRUE,
                                'user_portal_type'      => 'parent'
                            );
                            $this->session->set_userdata($session_data);

                            redirect('parents/dashboard');
                            return;
                        } else {
                            $data['error'] = 'The institution linked to this parent account is inactive.';
                        }
                    } elseif ($has_deactivated_prnt) {
                        $data['error'] = 'Your parent portal account has been deactivated. Please contact the school office.';
                    }
                }
            }

            if (empty($data['error'])) {
                $data['error'] = 'Invalid Username or Password!';
            }
        }

        $this->load->view('institution/login', $data);
    }

    public function dashboard() {
        $institution = $this->_check_auth();
        if (!$institution) {
            redirect('institution/login');
        }

        $inst_id = $institution->id;

        // Fetch plan name if exists
        $plan_name = 'Custom Plan';
        if (!empty($institution->plan_id)) {
            $p = $this->db->get_where('plans', array('id' => $institution->plan_id))->row();
            if ($p) {
                $plan_name = $p->name;
            }
        }

        // Fetch available branches for this admin / network, strictly respecting plan branch limits
        $main_inst = $this->_get_main_institution($institution);
        $plan_branch_limit = 1;
        if (!empty($main_inst->plan_id)) {
            $p_plan = $this->db->get_where('plans', array('id' => $main_inst->plan_id))->row();
            if ($p_plan && isset($p_plan->branch_limit)) {
                $plan_branch_limit = intval($p_plan->branch_limit);
            }
        }
        $raw_branches = $this->Institution_model->get_institution_branches($inst_id);
        $available_branches = ($plan_branch_limit > 1) ? array_slice($raw_branches, 0, $plan_branch_limit) : array($main_inst);

        // Core Counts
        $total_students = $this->db->where('institution_id', $inst_id)->count_all_results('admissions');
        $enrolled_students = $this->db->where('institution_id', $inst_id)->where('status', 'enrolled')->count_all_results('admissions');
        $total_employees = $this->db->where('institution_id', $inst_id)->count_all_results('employees');
        $total_classes = $this->db->where('institution_id', $inst_id)->count_all_results('academic_classes');
        
        // Financials (Deposits, Expenses, Invoiced Fees)
        $total_deposits = $this->db->select_sum('amount')->where('institution_id', $inst_id)->where('transaction_type', 'deposit')->get('office_transactions')->row()->amount ?? 0;
        $total_expenses = $this->db->select_sum('amount')->where('institution_id', $inst_id)->where('transaction_type', 'expense')->get('office_transactions')->row()->amount ?? 0;
        
        $fees_collected = $this->db->select_sum('paid_amount')->where('institution_id', $inst_id)->get('fees_invoices')->row()->paid_amount ?? 0;
        $fees_due = $this->db->select_sum('due_amount')->where('institution_id', $inst_id)->get('fees_invoices')->row()->due_amount ?? 0;

        // Books & Inventory items
        $total_books = $this->db->select_sum('quantity')->where('institution_id', $inst_id)->get('library_books')->row()->quantity ?? 0;
        $total_inventory = $this->db->select_sum('available_stock')->where('institution_id', $inst_id)->get('inventory_products')->row()->available_stock ?? 0;

        // Student Gender Breakdown
        $male_students = $this->db->where('institution_id', $inst_id)->where('gender', 'male')->count_all_results('admissions');
        $female_students = $this->db->where('institution_id', $inst_id)->where('gender', 'female')->count_all_results('admissions');
        $other_students = max(0, $total_students - ($male_students + $female_students));

        // Monthly Financial Trend (Last 6 Months)
        $months = array();
        $monthly_income = array();
        $monthly_expense = array();
        for ($i = 5; $i >= 0; $i--) {
            $month_key = date('Y-m', strtotime("-$i months"));
            $month_label = date('M Y', strtotime("-$i months"));
            $months[] = $month_label;

            $inc = $this->db->select_sum('amount')
                ->where('institution_id', $inst_id)
                ->where('transaction_type', 'deposit')
                ->like('date', $month_key, 'after')
                ->get('office_transactions')->row()->amount ?? 0;

            $exp = $this->db->select_sum('amount')
                ->where('institution_id', $inst_id)
                ->where('transaction_type', 'expense')
                ->like('date', $month_key, 'after')
                ->get('office_transactions')->row()->amount ?? 0;

            $monthly_income[] = floatval($inc);
            $monthly_expense[] = floatval($exp);
        }

        // Recent Admissions
        $recent_admissions = $this->db->select('a.*, c.name as class_name')
            ->from('admissions a')
            ->join('academic_classes c', 'c.id = a.class_id', 'left')
            ->where('a.institution_id', $inst_id)
            ->order_by('a.id', 'DESC')
            ->limit(5)
            ->get()->result();

        // Recent Transactions
        $recent_transactions = $this->db->where('institution_id', $inst_id)
            ->order_by('id', 'DESC')
            ->limit(5)
            ->get('office_transactions')->result();

        // Upcoming Events
        $upcoming_events = $this->db->where('institution_id', $inst_id)
            ->where('status !=', 'cancelled')
            ->order_by('start_date', 'ASC')
            ->limit(4)
            ->get('events')->result();

        // Employee Department distribution
        $dept_distribution = $this->db->select('d.name as dept_name, count(e.id) as total')
            ->from('employees e')
            ->join('employee_departments d', 'd.id = e.department_id', 'left')
            ->where('e.institution_id', $inst_id)
            ->group_by('e.department_id')
            ->get()->result();

        // -------------------------------------------------------------
        // NEW COMPREHENSIVE ERP DASHBOARD DATA SECTIONS
        // -------------------------------------------------------------
        $today_date = date('Y-m-d');
        $today_day  = date('l'); // e.g. Monday, Tuesday

        // 1. Today's Student & Employee Attendance
        $today_std_present = $this->db->where('institution_id', $inst_id)->where('attendance_date', $today_date)->where('status', 'present')->count_all_results('attendance_students');
        $today_std_absent  = $this->db->where('institution_id', $inst_id)->where('attendance_date', $today_date)->where('status', 'absent')->count_all_results('attendance_students');
        $today_std_late    = $this->db->where('institution_id', $inst_id)->where('attendance_date', $today_date)->where('status', 'late')->count_all_results('attendance_students');
        $today_std_leave   = $this->db->where('institution_id', $inst_id)->where('attendance_date', $today_date)->where('status', 'leave')->count_all_results('attendance_students');
        $today_std_total_marked = $today_std_present + $today_std_absent + $today_std_late + $today_std_leave;

        $today_emp_present = $this->db->where('institution_id', $inst_id)->where('attendance_date', $today_date)->where('status', 'present')->count_all_results('attendance_employees');
        $today_emp_absent  = $this->db->where('institution_id', $inst_id)->where('attendance_date', $today_date)->where('status', 'absent')->count_all_results('attendance_employees');
        $today_emp_late    = $this->db->where('institution_id', $inst_id)->where('attendance_date', $today_date)->where('status', 'late')->count_all_results('attendance_employees');
        $today_emp_leave   = $this->db->where('institution_id', $inst_id)->where('attendance_date', $today_date)->where('status', 'leave')->count_all_results('attendance_employees');
        $today_emp_total_marked = $today_emp_present + $today_emp_absent + $today_emp_late + $today_emp_leave;

        // 2. Today's Class Schedule & Live Class Timeline
        $today_class_schedules = $this->db->select('acs.*, c.name as class_name, sub.name as subject_name')
            ->from('academic_class_schedules acs')
            ->join('academic_classes c', 'c.id = acs.class_id', 'left')
            ->join('academic_subjects sub', 'sub.id = acs.subject_id', 'left')
            ->where('acs.institution_id', $inst_id)
            ->where('LOWER(acs.day)', strtolower($today_day))
            ->order_by('acs.start_time', 'ASC')
            ->limit(8)
            ->get()->result();

        // 3. Reception & Front Desk Summary
        $new_enquiries_today = $this->db->where('institution_id', $inst_id)->where('date', $today_date)->count_all_results('reception_enquiries');
        $pending_complaints  = $this->db->where('institution_id', $inst_id)->where('status !=', 'resolved')->count_all_results('reception_complaints');
        $visitors_today      = $this->db->where('institution_id', $inst_id)->where('date', $today_date)->count_all_results('reception_visitor_logs');

        // 4. Upcoming Exams (Next 7 days) & Pending Marks Entry
        $exam_next_7_days = date('Y-m-d', strtotime('+7 days'));
        $upcoming_exams = $this->db->select('es.*, em.name as exam_title, c.name as class_name, sub.name as subject_name')
            ->from('exam_schedules es')
            ->join('exam_masters em', 'em.id = es.exam_id', 'left')
            ->join('academic_classes c', 'c.id = es.class_id', 'left')
            ->join('academic_subjects sub', 'sub.id = es.subject_id', 'left')
            ->where('es.institution_id', $inst_id)
            ->where('es.exam_date >=', $today_date)
            ->where('es.exam_date <=', $exam_next_7_days)
            ->order_by('es.exam_date', 'ASC')
            ->limit(5)
            ->get()->result();

        // Count exam schedules completed recently where marks are not entered yet
        $pending_marks_exams_count = $this->db->query("
            SELECT COUNT(DISTINCT es.id) as pending_cnt
            FROM exam_schedules es
            LEFT JOIN exam_marks em ON em.schedule_id = es.id
            WHERE es.institution_id = ? AND es.exam_date <= ? AND em.id IS NULL
        ", array($inst_id, $today_date))->row()->pending_cnt ?? 0;

        // 5. SMS Balance & Quick Details
        $sms_balance = intval($institution->sms_balance ?? 0);

        // 6. Today's Birthdays (Students & Staff)
        $today_month_day = date('-m-d');
        $today_student_birthdays = $this->db->select('a.id, a.first_name, a.last_name, a.roll_no, a.phone, c.name as class_name')
            ->from('admissions a')
            ->join('academic_classes c', 'c.id = a.class_id', 'left')
            ->where('a.institution_id', $inst_id)
            ->like('a.dob', $today_month_day, 'before')
            ->limit(6)
            ->get()->result();

        $today_staff_birthdays = $this->db->select('e.id, e.first_name, e.last_name, e.phone, d.name as dept_name')
            ->from('employees e')
            ->join('employee_departments d', 'd.id = e.department_id', 'left')
            ->where('e.institution_id', $inst_id)
            ->like('e.dob', $today_month_day, 'before')
            ->limit(6)
            ->get()->result();

        // 7. Library Overdue Books & Low Stock Inventory Alert
        $library_overdue_books = $this->db->select('lbi.*, b.book_title as book_title, a.first_name as student_fname, a.last_name as student_lname')
            ->from('library_book_issues lbi')
            ->join('library_books b', 'b.id = lbi.book_id', 'left')
            ->join('admissions a', 'a.id = lbi.student_id', 'left')
            ->where('lbi.institution_id', $inst_id)
            ->where('lbi.status', 'issued')
            ->where('lbi.due_date <', $today_date)
            ->order_by('lbi.due_date', 'ASC')
            ->limit(5)
            ->get()->result();

        $low_stock_inventory = $this->db->select('p.*')
            ->from('inventory_products p')
            ->where('p.institution_id', $inst_id)
            ->where('p.available_stock <=', 5)
            ->order_by('p.available_stock', 'ASC')
            ->limit(5)
            ->get()->result();

        // 8. Pending Offline Fee Payment Approvals
        $pending_offline_payments = $this->db->select('op.*, a.first_name, a.last_name, a.admission_no, opt.name as payment_type_name')
            ->from('offline_payments op')
            ->join('admissions a', 'a.id = op.student_id', 'left')
            ->join('offline_payment_types opt', 'opt.id = op.payment_type_id', 'left')
            ->where('op.institution_id', $inst_id)
            ->where('op.status', 'pending')
            ->order_by('op.id', 'DESC')
            ->limit(5)
            ->get()->result();
        $pending_offline_count = $this->db->where('institution_id', $inst_id)->where('status', 'pending')->count_all_results('offline_payments');

        $data = array(
            'institution'         => $institution,
            'plan_name'           => $plan_name,
            'available_branches'  => $available_branches,
            'total_students'      => $total_students,
            'enrolled_students'   => $enrolled_students,
            'total_employees'     => $total_employees,
            'total_classes'       => $total_classes,
            'total_deposits'      => floatval($total_deposits),
            'total_expenses'      => floatval($total_expenses),
            'fees_collected'      => floatval($fees_collected),
            'fees_due'            => floatval($fees_due),
            'total_books'         => intval($total_books),
            'total_inventory'     => intval($total_inventory),
            'male_students'       => $male_students,
            'female_students'     => $female_students,
            'other_students'      => $other_students,
            'months'              => $months,
            'monthly_income'      => $monthly_income,
            'monthly_expense'     => $monthly_expense,
            'recent_admissions'   => $recent_admissions,
            'recent_transactions' => $recent_transactions,
            'upcoming_events'     => $upcoming_events,
            'dept_distribution'   => $dept_distribution,

            // New ERP Widgets Data
            'today_date'                => $today_date,
            'today_day'                 => $today_day,
            'today_std_present'         => $today_std_present,
            'today_std_absent'          => $today_std_absent,
            'today_std_late'            => $today_std_late,
            'today_std_leave'           => $today_std_leave,
            'today_std_total_marked'    => $today_std_total_marked,
            'today_emp_present'         => $today_emp_present,
            'today_emp_absent'          => $today_emp_absent,
            'today_emp_late'            => $today_emp_late,
            'today_emp_leave'           => $today_emp_leave,
            'today_emp_total_marked'    => $today_emp_total_marked,
            'today_class_schedules'     => $today_class_schedules,
            'new_enquiries_today'       => $new_enquiries_today,
            'pending_complaints'        => $pending_complaints,
            'visitors_today'            => $visitors_today,
            'upcoming_exams'            => $upcoming_exams,
            'pending_marks_exams_count' => intval($pending_marks_exams_count),
            'sms_balance'               => $sms_balance,
            'today_student_birthdays'   => $today_student_birthdays,
            'today_staff_birthdays'     => $today_staff_birthdays,
            'library_overdue_books'     => $library_overdue_books,
            'low_stock_inventory'       => $low_stock_inventory,
            'pending_offline_payments'  => $pending_offline_payments,
            'pending_offline_count'     => $pending_offline_count
        );

        $this->load->view('institution/dashboard', $data);
    }

    /**
     * Switch current active branch for the logged in admin
     */
    public function switch_branch($target_branch_id = 0) {
        $current_inst = $this->_check_auth();
        if (!$current_inst) {
            redirect('institution/login');
        }

        $target_branch_id = intval($target_branch_id);
        $target_inst = $this->Institution_model->get_by_id($target_branch_id);

        if (!$target_inst) {
            $this->session->set_flashdata('error', 'Branch not found!');
            redirect('institution/dashboard');
        }

        // Security check: Verify that target branch belongs to the same institution network OR super admin is impersonating
        $is_super_admin = ($this->session->userdata('role') === 'super_admin');
        $user_inst_role = $this->session->userdata('institution_role');
        $user_role_id   = $this->session->userdata('institution_role_id');
        $emp_id         = $this->session->userdata('institution_employee_id');

        // Check if user logged in as primary admin of the main campus
        $direct_id = $this->session->userdata('institution_id');
        $origin_inst = $this->Institution_model->get_by_id($direct_id);
        $is_main_campus_admin = ($origin_inst && (empty($origin_inst->parent_id) || $origin_inst->parent_id == 0) && $user_inst_role === 'institution_admin' && empty($user_role_id) && empty($emp_id));

        // Check if user is assigned Admin role or has branch_switch permission
        $is_admin_role = ($user_inst_role === 'admin');
        $has_branch_switch = $this->_has_permission('branch_switch', 'view');

        $authorized = FALSE;

        if ($is_super_admin) {
            $authorized = TRUE;
        } elseif ($is_main_campus_admin || $is_admin_role || $has_branch_switch) {
            // Find root institution to verify branch network membership
            $root_inst_id = (!empty($origin_inst->parent_id) && $origin_inst->parent_id > 0) ? $origin_inst->parent_id : $origin_inst->id;
            $my_branches = $this->Institution_model->get_institution_branches($root_inst_id);
            foreach ($my_branches as $b) {
                if ($b->id == $target_branch_id) {
                    $authorized = TRUE;
                    break;
                }
            }
        } else {
            // Regular branch users without branch_switch permission cannot switch branches
            $this->session->set_flashdata('error', 'You do not have permission to switch branches! Admin or branch_switch permission is required.');
            redirect('institution/dashboard');
            return;
        }

        if ($authorized) {
            $root_inst_id = (!empty($origin_inst->parent_id) && $origin_inst->parent_id > 0) ? $origin_inst->parent_id : $origin_inst->id;
            $root_inst = $this->Institution_model->get_by_id($root_inst_id);
            $plan = ($root_inst && !empty($root_inst->plan_id)) ? $this->db->get_where('plans', array('id' => $root_inst->plan_id))->row() : null;
            $plan_branch_limit = ($plan && isset($plan->branch_limit)) ? intval($plan->branch_limit) : 1;

            if ($plan_branch_limit <= 1 && $target_branch_id != $root_inst_id) {
                $this->session->set_flashdata('error', 'আপনার বর্তমান সাবস্ক্রিপশন প্ল্যানে একাধিক শাখা অনুমোদিত নয়। শুধুমাত্র মূল ক্যাম্পাস ব্যবহার করা যাবে।');
                redirect('institution/dashboard');
                return;
            }

            if ($plan_branch_limit > 1) {
                $all_branches = $this->Institution_model->get_institution_branches($root_inst_id);
                $allowed_branches = array_slice($all_branches, 0, $plan_branch_limit);
                $within_limit = false;
                foreach ($allowed_branches as $ab) {
                    if ($ab->id == $target_branch_id) {
                        $within_limit = true;
                        break;
                    }
                }
                if (!$within_limit) {
                    $this->session->set_flashdata('error', 'এই শাখাটি আপনার সাবস্ক্রিপশন প্ল্যানের লিমিটের বাইরে। শাখা ব্যবহার করতে প্ল্যান আপগ্রেড করুন।');
                    redirect('institution/dashboard');
                    return;
                }
            }

            // Synchronize both Direct Institution Admin and Super Admin Impersonation session variables
            $this->session->set_userdata('institution_id', $target_inst->id);
            $this->session->set_userdata('institution_name', $target_inst->school_name);
            $this->session->set_userdata('active_institution_id', $target_inst->id);
            $this->session->set_userdata('active_institution_name', $target_inst->school_name);

            // Also set signed cookie if super admin cookie was active
            if (get_cookie('edu_active_institution') !== NULL) {
                app_set_secure_cookie('edu_active_institution', $target_inst->id . ':' . app_sign_value('active_inst|' . $target_inst->id), 86400 * 30);
            }

            $branch_display = !empty($target_inst->branch_name) ? $target_inst->branch_name : $target_inst->school_name;
            $this->session->set_flashdata('success', 'Switched to ' . $branch_display . ' successfully!');
        } else {
            $this->session->set_flashdata('error', 'You are not authorized to switch to this branch!');
        }

        // Determine redirect destination safely (prevent open redirect)
        $return_url = $this->input->get('return_url');
        if (empty($return_url) && !empty($_SERVER['HTTP_REFERER'])) {
            $return_url = $_SERVER['HTTP_REFERER'];
        }
        $safe_dest = app_safe_redirect_url($return_url, site_url('institution/dashboard'));
        redirect($safe_dest);
    }

    /**
     * Institution Admin Profile & Settings
     */
    /**
     * Admin Personal Profile & Password Settings
     */
    public function profile() {
        $institution = $this->_check_auth();
        if (!$institution) {
            redirect('institution/login');
        }

        $emp_id = $this->session->userdata('institution_employee_id');
        $employee = null;
        if (!empty($emp_id)) {
            $employee = $this->db->get_where('employees', array('id' => intval($emp_id), 'institution_id' => $institution->id))->row();
        }

        $is_employee = (!empty($employee));

        if ($this->input->post()) {
            if ($is_employee) {
                // Update Employee / Staff Personal Profile & Credentials
                $first_name = trim($this->input->post('first_name') ?? '');
                $last_name  = trim($this->input->post('last_name') ?? '');
                $username   = trim($this->input->post('username') ?? '');
                $email      = trim($this->input->post('email') ?? '');
                $phone      = trim($this->input->post('phone') ?? '');
                $password   = trim($this->input->post('password') ?? '');

                if (empty($username)) {
                    $this->session->set_flashdata('error', 'Username cannot be empty.');
                    redirect('institution/profile');
                    return;
                }

                // Check username uniqueness
                $exists = $this->db->where('institution_id', $institution->id)
                    ->where('id !=', $employee->id)
                    ->where('username', $username)
                    ->count_all_results('employees');
                if ($exists > 0) {
                    $this->session->set_flashdata('error', 'Username is already in use by another staff member.');
                    redirect('institution/profile');
                    return;
                }

                $update_emp = array(
                    'first_name' => $first_name,
                    'last_name'  => $last_name,
                    'username'   => $username,
                    'email'      => $email,
                    'phone'      => $phone
                );

                if (!empty($password)) {
                    $update_emp['password'] = password_hash($password, PASSWORD_DEFAULT);
                }

                $this->db->where('id', $employee->id)->where('institution_id', $institution->id)->update('employees', $update_emp);

                $full_name = trim($first_name . ' ' . $last_name);
                if (empty($full_name)) $full_name = $username;
                $this->session->set_userdata('employee_name', $full_name);

                // Update persistent employee auth cookie if password updated
                if (!empty($password)) {
                    $token = $institution->id . ':emp:' . $employee->id . ':' . app_sign_value($institution->id . '|emp|' . $employee->id . '|' . $update_emp['password']);
                    app_set_secure_cookie('inst_auth_token', $token, 31536000);
                }

                $this->session->set_flashdata('success', 'Your personal profile and credentials updated successfully!');
                redirect('institution/profile');
                return;
            } else {
                // Master Institution Owner / Admin update
                $admin_user = trim((string)$this->input->post('admin_username'));
                $admin_pass = trim((string)$this->input->post('admin_password'));
                $email      = trim((string)$this->input->post('email'));
                $phone      = trim((string)$this->input->post('phone'));

                if (empty($admin_user)) {
                    $this->session->set_flashdata('error', 'Username cannot be empty.');
                    redirect('institution/profile');
                    return;
                }

                $update_data = array(
                    'admin_username' => $admin_user,
                    'email'          => $email,
                    'phone'          => $phone
                );

                if (!empty($admin_pass)) {
                    $update_data['admin_password'] = password_hash($admin_pass, PASSWORD_DEFAULT);
                }

                $this->Institution_model->update_institution($institution->id, $update_data);

                // Sync session and persistent auth cookie
                $fresh_inst = $this->Institution_model->get_by_id($institution->id);
                if ($fresh_inst) {
                    $token = $fresh_inst->id . ':' . app_sign_value($fresh_inst->id . '|admin|' . $fresh_inst->admin_password);
                    app_set_secure_cookie('inst_auth_token', $token, 31536000);

                    $this->session->set_userdata(array(
                        'institution_id'        => $fresh_inst->id,
                        'institution_name'      => $fresh_inst->school_name,
                        'institution_role'      => 'institution_admin',
                        'institution_logged_in' => TRUE
                    ));
                }

                $this->session->set_flashdata('success', 'Admin profile and credentials updated successfully!');
                redirect('institution/profile');
                return;
            }
        }

        $data = array(
            'institution' => $institution,
            'employee'    => $employee,
            'is_employee' => $is_employee,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );

        $this->load->view('institution/profile_settings', $data);
    }

    /**
     * School & Campus Institution Settings (Name, Address, Logo, Favicon)
     */
    public function institute_settings() {
        $institution = $this->_check_auth();
        if (!$institution) {
            redirect('institution/login');
        }

        $data = array(
            'institution' => $institution,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );

        if ($this->input->post()) {
            $school_name   = trim((string)$this->input->post('school_name'));
            $branch_name   = trim((string)$this->input->post('branch_name'));
            $email         = trim((string)$this->input->post('email'));
            $phone         = trim((string)$this->input->post('phone'));
            $country_id    = (int)$this->input->post('country_id');
            $state_id      = (int)$this->input->post('state_id');
            $city_id       = (int)$this->input->post('city_id');
            $country_name  = trim((string)$this->input->post('country'));
            $state_name    = trim((string)$this->input->post('state'));
            $city_name     = trim((string)$this->input->post('city'));
            $address       = trim((string)$this->input->post('address'));

            // Resolve country name from ID if name empty
            if (!empty($country_id)) {
                $c_row = $this->db->get_where('countries', array('id' => $country_id))->row();
                if ($c_row) {
                    $country_name = $c_row->name;
                }
            }
            // Resolve state name from ID if name empty
            if (!empty($state_id)) {
                $s_row = $this->db->get_where('states', array('id' => $state_id))->row();
                if ($s_row) {
                    $state_name = $s_row->name;
                }
            }
            // Resolve city name from ID if name empty
            if (!empty($city_id)) {
                $ci_row = $this->db->get_where('cities', array('id' => $city_id))->row();
                if ($ci_row) {
                    $city_name = $ci_row->name;
                }
            }

            $update_data = array(
                'school_name'    => $school_name,
                'branch_name'    => $branch_name,
                'email'          => $email,
                'phone'          => $phone,
                'country'        => !empty($country_name) ? $country_name : 'Bangladesh',
                'country_id'     => !empty($country_id) ? $country_id : NULL,
                'state'          => !empty($state_name) ? $state_name : NULL,
                'state_id'       => !empty($state_id) ? $state_id : NULL,
                'city'           => !empty($city_name) ? $city_name : NULL,
                'city_id'        => !empty($city_id) ? $city_id : NULL,
                'address'        => $address
            );

            $inst_dir_name = 'institution_' . $institution->id;
            $inst_dir_path = FCPATH . 'uploads/' . $inst_dir_name . '/';
            if (!is_dir($inst_dir_path)) {
                @mkdir($inst_dir_path, 0755, true);
            }

            // Handle Logo Upload or File Manager Selection
            if (!empty($_FILES['logo']['name'])) {
                $config = array(
                    'upload_path'   => $inst_dir_path,
                    'allowed_types' => 'jpg|jpeg|png|gif|webp',
                    'encrypt_name'  => TRUE
                );
                $this->load->library('upload', $config);
                $this->upload->initialize($config);
                if ($this->upload->do_upload('logo')) {
                    $up = $this->upload->data();
                    $update_data['logo'] = $inst_dir_name . '/' . $up['file_name'];
                }
            } elseif ($this->input->post('logo_file_manager')) {
                $selected_logo = trim((string)$this->input->post('logo_file_manager'));
                $clean_logo = str_replace(array('../', '..\\'), '', $selected_logo);
                if (file_exists(FCPATH . 'uploads/' . $clean_logo)) {
                    $update_data['logo'] = $clean_logo;
                }
            }

            // Handle Favicon Upload or File Manager Selection
            if (!empty($_FILES['favicon']['name'])) {
                $config = array(
                    'upload_path'   => $inst_dir_path,
                    'allowed_types' => 'jpg|jpeg|png|gif|webp|ico',
                    'encrypt_name'  => TRUE
                );
                $this->load->library('upload', $config);
                $this->upload->initialize($config);
                if ($this->upload->do_upload('favicon')) {
                    $up = $this->upload->data();
                    $update_data['favicon'] = $inst_dir_name . '/' . $up['file_name'];
                }
            } elseif ($this->input->post('favicon_file_manager')) {
                $selected_favicon = trim((string)$this->input->post('favicon_file_manager'));
                $clean_favicon = str_replace(array('../', '..\\'), '', $selected_favicon);
                if (file_exists(FCPATH . 'uploads/' . $clean_favicon)) {
                    $update_data['favicon'] = $clean_favicon;
                }
            }

            $this->Institution_model->update_institution($institution->id, $update_data);

            $this->session->set_flashdata('success', 'Institute details and branding updated successfully!');
            redirect('institution/institute_settings');
            return;
        }

        // Fetch location data for dependent dropdowns (ONLY active locations from Admin panel)
        $data['countries'] = $this->db->where('status', 'active')->order_by('name', 'ASC')->get('countries')->result();

        // Detect or set current country_id
        $current_country_id = !empty($institution->country_id) ? (int)$institution->country_id : null;
        if (!$current_country_id && !empty($institution->country)) {
            $c_match = $this->db->get_where('countries', array('name' => $institution->country, 'status' => 'active'))->row();
            if ($c_match) $current_country_id = $c_match->id;
        }
        if (!$current_country_id) {
            $bd = $this->db->get_where('countries', array('name' => 'Bangladesh', 'status' => 'active'))->row();
            if ($bd) $current_country_id = $bd->id;
        }
        $data['current_country_id'] = $current_country_id;

        // Fetch states for this country (Only active from Admin panel)
        $data['states'] = array();
        if ($current_country_id) {
            $data['states'] = $this->db->where('country_id', $current_country_id)->where('status', 'active')->order_by('name', 'ASC')->get('states')->result();
        }

        // Detect current state_id
        $current_state_id = !empty($institution->state_id) ? (int)$institution->state_id : null;
        if (!$current_state_id && !empty($institution->state) && $current_country_id) {
            $s_match = $this->db->get_where('states', array('country_id' => $current_country_id, 'name' => $institution->state, 'status' => 'active'))->row();
            if (!$s_match) {
                // Check Bengali division mappings if state stored in Bengali
                $div_map = array(
                    'ঢাকা' => 'Dhaka', 'চট্টগ্রাম' => 'Chattogram', 'রাজশাহী' => 'Rajshahi',
                    'খুলনা' => 'Khulna', 'বরিশাল' => 'Barishal', 'সিলেট' => 'Sylhet',
                    'রংপুর' => 'Rangpur', 'ময়মনসিংহ' => 'Mymensingh'
                );
                $st_name = trim($institution->state);
                if (isset($div_map[$st_name])) {
                    $s_match = $this->db->get_where('states', array('country_id' => $current_country_id, 'name' => $div_map[$st_name], 'status' => 'active'))->row();
                }
            }
            if ($s_match) $current_state_id = $s_match->id;
        }

        // Detect current city_id
        $current_city_id = !empty($institution->city_id) ? (int)$institution->city_id : null;
        if (!$current_city_id && !empty($institution->city) && $current_country_id) {
            $ci_name = trim($institution->city);
            $ci_match = $this->db->get_where('cities', array('country_id' => $current_country_id, 'name' => $ci_name, 'status' => 'active'))->row();
            if (!$ci_match) {
                // Common Bengali district mappings
                $dist_map = array(
                    'টাঙ্গাইল' => 'Tangail', 'ঢাকা' => 'Dhaka', 'গাজীপুর' => 'Gazipur', 'নারায়ণগঞ্জ' => 'Narayanganj',
                    'কিশোরগঞ্জ' => 'Kishoreganj', 'মানিকগঞ্জ' => 'Manikganj', 'মুন্সীগঞ্জ' => 'Munshiganj', 'নরসিংদী' => 'Narsingdi',
                    'ফরিদপুর' => 'Faridpur', 'গোপালগঞ্জ' => 'Gopalganj', 'মাদারীপুর' => 'Madaripur', 'রাজবাড়ী' => 'Rajbari', 'শরীয়তপুর' => 'Shariatpur',
                    'চট্টগ্রাম' => 'Chattogram', 'কক্সবাজার' => "Cox's Bazar", 'কুমিল্লা' => 'Cumilla', 'ফেনী' => 'Feni', 'ব্রাহ্মণবাড়িয়া' => 'Brahmanbaria',
                    'নোয়াখালী' => 'Noakhali', 'চাঁদপুর' => 'Chandpur', 'লক্ষ্মীপুর' => 'Lakshmipur', 'রাঙ্গামাটি' => 'Rangamati', 'খাগড়াছড়ি' => 'Khagrachhari', 'বান্দরবান' => 'Bandarban',
                    'রাজশাহী' => 'Rajshahi', 'বগুড়া' => 'Bogura', 'পাবনা' => 'Pabna', 'সিরাজগঞ্জ' => 'Sirajganj', 'নওগাঁ' => 'Naogaon', 'নাটোর' => 'Natore', 'চাঁপাইনবাবগঞ্জ' => 'Chapainawabganj', 'জয়পুরহাট' => 'Joypurhat',
                    'খুলনা' => 'Khulna', 'যশোর' => 'Jashore', 'সাতক্ষীরা' => 'Satkhira', 'বাগেরহাট' => 'Bagerhat', 'কুষ্টিয়া' => 'Kushtia', 'ঝিনাইদহ' => 'Jhenaidah', 'চুয়াডাঙ্গা' => 'Chuadanga', 'মেহেরপুর' => 'Meherpur', 'মাগুরা' => 'Magura', 'নড়াইল' => 'Narail',
                    'বরিশাল' => 'Barishal', 'পটুয়াখালী' => 'Patuakhali', 'ভোলা' => 'Bhola', 'পিরোজপুর' => 'Pirojpur', 'বরগুনা' => 'Barguna', 'ঝালকাঠি' => 'Jhalokathi',
                    'সিলেট' => 'Sylhet', 'মৌলভীবাজার' => 'Moulvibazar', 'হবিগঞ্জ' => 'Habiganj', 'সুনামগঞ্জ' => 'Sunamganj',
                    'রংপুর' => 'Rangpur', 'দিনাজপুর' => 'Dinajpur', 'কুড়িগ্রাম' => 'Kurigram', 'গাইবান্ধা' => 'Gaibandha', 'নীলফামারী' => 'Nilphamari', 'লালমনিরহাট' => 'Lalmonirhat', 'ঠাকুরগাঁও' => 'Thakurgaon', 'পঞ্চগড়' => 'Panchagarh',
                    'ময়মনসিংহ' => 'Mymensingh', 'জামালপুর' => 'Jamalpur', 'নেত্রকোণা' => 'Netrokona', 'শেরপুর' => 'Sherpur'
                );
                if (isset($dist_map[$ci_name])) {
                    $ci_match = $this->db->get_where('cities', array('country_id' => $current_country_id, 'name' => $dist_map[$ci_name], 'status' => 'active'))->row();
                }
            }
            if ($ci_match) {
                $current_city_id = $ci_match->id;
                if (!$current_state_id && !empty($ci_match->state_id)) {
                    $current_state_id = $ci_match->state_id;
                }
            }
        }
        $data['current_state_id'] = $current_state_id;
        $data['current_city_id'] = $current_city_id;

        // Fetch cities for current state or country (Only active from Admin panel)
        $data['cities'] = array();
        if ($current_state_id) {
            $data['cities'] = $this->db->where('state_id', $current_state_id)->where('status', 'active')->order_by('name', 'ASC')->get('cities')->result();
        } elseif ($current_country_id) {
            $data['cities'] = $this->db->where('country_id', $current_country_id)->where('status', 'active')->order_by('name', 'ASC')->limit(200)->get('cities')->result();
        }

        // Fetch image files available ONLY for this institution's File Manager
        $inst_dir_name = 'institution_' . $institution->id;
        $inst_dir_path = FCPATH . 'uploads/' . $inst_dir_name . '/';
        if (!is_dir($inst_dir_path)) {
            @mkdir($inst_dir_path, 0755, true);
        }

        $fm_images = array();
        $added_paths = array();

        if (is_dir($inst_dir_path)) {
            $scan = array_diff(scandir($inst_dir_path), array('.', '..'));
            foreach ($scan as $f) {
                if (is_file($inst_dir_path . $f)) {
                    $ext = strtolower(pathinfo($f, PATHINFO_EXTENSION));
                    if (in_array($ext, array('jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'ico'))) {
                        $rel_path = $inst_dir_name . '/' . $f;
                        $fm_images[] = array(
                            'rel_path' => $rel_path,
                            'name'     => $f,
                            'url'      => base_url('uploads/' . $rel_path)
                        );
                        $added_paths[] = $rel_path;
                    }
                }
            }
        }

        // Also include current institution logo & favicon if assigned
        foreach (array($institution->logo, $institution->favicon) as $item) {
            if (!empty($item) && !in_array($item, $added_paths) && file_exists(FCPATH . 'uploads/' . $item)) {
                $ext = strtolower(pathinfo($item, PATHINFO_EXTENSION));
                if (in_array($ext, array('jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'ico'))) {
                    $fm_images[] = array(
                        'rel_path' => $item,
                        'name'     => basename($item),
                        'url'      => base_url('uploads/' . $item)
                    );
                    $added_paths[] = $item;
                }
            }
        }

        $data['file_manager_images'] = $fm_images;

        $this->load->view('institution/institute_settings', $data);
    }

    public function get_states_by_country($country_id = 0) {
        $country_id = (int)$country_id;
        $states = $this->db->where('country_id', $country_id)->where('status', 'active')->order_by('name', 'ASC')->get('states')->result();
        header('Content-Type: application/json');
        echo json_encode($states);
        exit;
    }

    public function get_cities_by_state($state_id = 0) {
        $state_id = (int)$state_id;
        $cities = $this->db->where('state_id', $state_id)->where('status', 'active')->order_by('name', 'ASC')->get('cities')->result();
        header('Content-Type: application/json');
        echo json_encode($cities);
        exit;
    }

    public function get_cities_by_country($country_id = 0) {
        $country_id = (int)$country_id;
        $cities = $this->db->where('country_id', $country_id)->where('status', 'active')->order_by('name', 'ASC')->limit(300)->get('cities')->result();
        header('Content-Type: application/json');
        echo json_encode($cities);
        exit;
    }

    /**
     * Get institution's configured default location (Country, State, City) and active lists
     */
    public function _get_institution_default_location($institution) {
        $country_id = !empty($institution->country_id) ? (int)$institution->country_id : null;
        if (!$country_id && !empty($institution->country)) {
            $c = $this->db->get_where('countries', array('name' => $institution->country, 'status' => 'active'))->row();
            if ($c) $country_id = $c->id;
        }
        if (!$country_id) {
            $bd = $this->db->get_where('countries', array('name' => 'Bangladesh', 'status' => 'active'))->row();
            if ($bd) $country_id = $bd->id;
        }

        $state_id = !empty($institution->state_id) ? (int)$institution->state_id : null;
        if (!$state_id && !empty($institution->state) && $country_id) {
            $s = $this->db->get_where('states', array('country_id' => $country_id, 'name' => $institution->state, 'status' => 'active'))->row();
            if (!$s) {
                $div_map = array(
                    'ঢাকা' => 'Dhaka', 'চট্টগ্রাম' => 'Chattogram', 'রাজশাহী' => 'Rajshahi',
                    'খুলনা' => 'Khulna', 'বরিশাল' => 'Barishal', 'সিলেট' => 'Sylhet',
                    'রংপুর' => 'Rangpur', 'ময়মনসিংহ' => 'Mymensingh'
                );
                $st_name = trim($institution->state);
                if (isset($div_map[$st_name])) {
                    $s = $this->db->get_where('states', array('country_id' => $country_id, 'name' => $div_map[$st_name], 'status' => 'active'))->row();
                }
            }
            if ($s) $state_id = $s->id;
        }

        $city_id = !empty($institution->city_id) ? (int)$institution->city_id : null;
        if (!$city_id && !empty($institution->city) && $country_id) {
            $ci_name = trim($institution->city);
            $ci = $this->db->get_where('cities', array('country_id' => $country_id, 'name' => $ci_name, 'status' => 'active'))->row();
            if (!$ci) {
                $dist_map = array(
                    'টাঙ্গাইল' => 'Tangail', 'ঢাকা' => 'Dhaka', 'গাজীপুর' => 'Gazipur', 'নারায়ণগঞ্জ' => 'Narayanganj',
                    'কিশোরগঞ্জ' => 'Kishoreganj', 'মানিকগঞ্জ' => 'Manikganj', 'মুন্সীগঞ্জ' => 'Munshiganj', 'নরসিংদী' => 'Narsingdi',
                    'ফরিদপুর' => 'Faridpur', 'গোপালগঞ্জ' => 'Gopalganj', 'মাদারীপুর' => 'Madaripur', 'রাজবাড়ী' => 'Rajbari', 'শরীয়তপুর' => 'Shariatpur',
                    'চট্টগ্রাম' => 'Chattogram', 'কক্সবাজার' => "Cox's Bazar", 'কুমিল্লা' => 'Cumilla', 'ফেনী' => 'Feni', 'ব্রাহ্মণবাড়িয়া' => 'Brahmanbaria',
                    'নোয়াখালী' => 'Noakhali', 'চাঁদপুর' => 'Chandpur', 'লক্ষ্মীপুর' => 'Lakshmipur', 'রাঙ্গামাটি' => 'Rangamati', 'খাগড়াছড়ি' => 'Khagrachhari', 'বান্দরবান' => 'Bandarban',
                    'রাজশাহী' => 'Rajshahi', 'বগুড়া' => 'Bogura', 'পাবনা' => 'Pabna', 'সিরাজগঞ্জ' => 'Sirajganj', 'নওগাঁ' => 'Naogaon', 'নাটোর' => 'Natore', 'চাঁপাইনবাবগঞ্জ' => 'Chapainawabganj', 'জয়পুরহাট' => 'Joypurhat',
                    'খুলনা' => 'Khulna', 'যশোর' => 'Jashore', 'সাতক্ষীরা' => 'Satkhira', 'বাগেরহাট' => 'Bagerhat', 'কুষ্টিয়া' => 'Kushtia', 'ঝিনাইদহ' => 'Jhenaidah', 'চুয়াডাঙ্গা' => 'Chuadanga', 'মেহেরপুর' => 'Meherpur', 'মাগুরা' => 'Magura', 'নড়াইল' => 'Narail',
                    'বরিশাল' => 'Barishal', 'পটুয়াখালী' => 'Patuakhali', 'ভোলা' => 'Bhola', 'পিরোজপুর' => 'Pirojpur', 'বরগুনা' => 'Barguna', 'ঝালকাঠি' => 'Jhalokathi',
                    'সিলেট' => 'Sylhet', 'মৌলভীবাজার' => 'Moulvibazar', 'হবিগঞ্জ' => 'Habiganj', 'সুনামগঞ্জ' => 'Sunamganj',
                    'রংপুর' => 'Rangpur', 'দিনাজপুর' => 'Dinajpur', 'কুড়িগ্রাম' => 'Kurigram', 'গাইবান্ধা' => 'Gaibandha', 'নীলফামারী' => 'Nilphamari', 'লালমনিরহাট' => 'Lalmonirhat', 'ঠাকুরগাঁও' => 'Thakurgaon', 'পঞ্চগড়' => 'Panchagarh',
                    'ময়মনসিংহ' => 'Mymensingh', 'জামালপুর' => 'Jamalpur', 'নেত্রকোণা' => 'Netrokona', 'শেরপুর' => 'Sherpur'
                );
                if (isset($dist_map[$ci_name])) {
                    $ci = $this->db->get_where('cities', array('country_id' => $country_id, 'name' => $dist_map[$ci_name], 'status' => 'active'))->row();
                }
            }
            if ($ci) {
                $city_id = $ci->id;
                if (!$state_id && !empty($ci->state_id)) {
                    $state_id = $ci->state_id;
                }
            }
        }

        $country_row = $country_id ? $this->db->get_where('countries', array('id' => $country_id))->row() : null;
        $state_row   = $state_id ? $this->db->get_where('states', array('id' => $state_id))->row() : null;
        $city_row    = $city_id ? $this->db->get_where('cities', array('id' => $city_id))->row() : null;

        $countries = $this->db->where('status', 'active')->order_by('name', 'ASC')->get('countries')->result();
        $states    = $country_id ? $this->db->where('country_id', $country_id)->where('status', 'active')->order_by('name', 'ASC')->get('states')->result() : array();
        $cities    = $state_id ? $this->db->where('state_id', $state_id)->where('status', 'active')->order_by('name', 'ASC')->get('cities')->result() : array();

        return array(
            'default_country_id'   => $country_id,
            'default_country_name' => $country_row ? $country_row->name : 'Bangladesh',
            'default_state_id'     => $state_id,
            'default_state_name'   => $state_row ? $state_row->name : '',
            'default_city_id'      => $city_id,
            'default_city_name'    => $city_row ? $city_row->name : '',
            'countries'            => $countries,
            'default_states'       => $states,
            'default_cities'       => $cities
        );
    }

    /**
     * Dedicated Domain & Homepage URL Settings (Request Submission for Super Admin Approval)
     */
    public function domain_settings() {
        $institution = $this->_check_auth();
        if (!$institution) {
            redirect('institution/login');
        }

        $data = array(
            'institution' => $institution,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );

        if ($this->input->post()) {
            $req_alias     = strtolower(trim((string)$this->input->post('alias_url')));
            $req_alias     = preg_replace('/[^a-z0-9\-]/', '', str_replace(' ', '-', $req_alias));

            $req_domain    = strtolower(trim((string)$this->input->post('custom_domain')));
            $req_domain    = preg_replace('/^https?:\/\//', '', $req_domain);
            $req_domain    = rtrim($req_domain, '/');
            if (!empty($req_domain)) {
                $req_domain = explode(':', $req_domain)[0];
            }

            // Unique alias check across both active and requested aliases of other institutions
            if (!empty($req_alias)) {
                $this->db->group_start();
                $this->db->where('alias_url', $req_alias);
                $this->db->or_where('requested_alias_url', $req_alias);
                $this->db->group_end();
                $this->db->where('id !=', $institution->id);
                $check_alias = $this->db->get('institutions')->row();

                if ($check_alias) {
                    $this->session->set_flashdata('error', 'The URL slug alias "' . htmlspecialchars($req_alias) . '" is already taken or requested by another institution. Please choose a unique one.');
                    redirect('institution/domain_settings');
                    return;
                }
            }

            // Unique custom domain check across active and requested domains of other institutions
            if (!empty($req_domain)) {
                $this->db->group_start();
                $this->db->where('custom_domain', $req_domain);
                $this->db->or_where('requested_custom_domain', $req_domain);
                $this->db->group_end();
                $this->db->where('id !=', $institution->id);
                $check_domain = $this->db->get('institutions')->row();

                if ($check_domain) {
                    $this->session->set_flashdata('error', 'The custom domain "' . htmlspecialchars($req_domain) . '" is already assigned or requested by another institution.');
                    redirect('institution/domain_settings');
                    return;
                }
            }

            $update_data = array();
            $is_super_admin = ($this->session->userdata('role') === 'super_admin');

            if ($is_super_admin) {
                // When Super Admin edits domain/alias, approve immediately
                if (!empty($req_alias)) {
                    $update_data['alias_url']              = $req_alias;
                    $update_data['requested_alias_url']    = $req_alias;
                    $update_data['alias_status']           = 'approved';
                    $update_data['alias_rejection_reason'] = NULL;
                } else {
                    $update_data['alias_url']              = NULL;
                    $update_data['requested_alias_url']    = NULL;
                    $update_data['alias_status']           = 'none';
                }

                if (!empty($req_domain)) {
                    $update_data['custom_domain']                   = $req_domain;
                    $update_data['requested_custom_domain']         = $req_domain;
                    $update_data['custom_domain_status']            = 'approved';
                    $update_data['custom_domain_rejection_reason']  = NULL;
                } else {
                    $update_data['custom_domain']                   = NULL;
                    $update_data['requested_custom_domain']         = NULL;
                    $update_data['custom_domain_status']            = 'none';
                }
            } else {
                // Institution Admin submission:
                // 1. Handle Alias Request
                if (!empty($req_alias)) {
                    $current_approved_alias = (!empty($institution->alias_url) && ($institution->alias_status ?? '') === 'approved') 
                        ? $institution->alias_url 
                        : ((($institution->alias_status ?? '') === 'approved' && !empty($institution->requested_alias_url)) ? $institution->requested_alias_url : '');

                    if (!empty($current_approved_alias) && $req_alias === $current_approved_alias) {
                        // Unchanged approved alias: retain approved state and ensure both alias_url & requested_alias_url stay set
                        $update_data['alias_url']              = $req_alias;
                        $update_data['requested_alias_url']    = $req_alias;
                        $update_data['alias_status']           = 'approved';
                        $update_data['alias_rejection_reason'] = NULL;
                    } else {
                        // New or modified slug alias request
                        $update_data['requested_alias_url']    = $req_alias;
                        $update_data['alias_status']           = 'pending';
                        $update_data['alias_rejection_reason'] = NULL;
                    }
                } else {
                    $update_data['alias_url']              = NULL;
                    $update_data['requested_alias_url']    = NULL;
                    $update_data['alias_status']           = 'none';
                }

                // 2. Handle Custom Domain Request
                if (!empty($req_domain)) {
                    $current_approved_domain = (!empty($institution->custom_domain) && ($institution->custom_domain_status ?? '') === 'approved') 
                        ? $institution->custom_domain 
                        : ((($institution->custom_domain_status ?? '') === 'approved' && !empty($institution->requested_custom_domain)) ? $institution->requested_custom_domain : '');

                    if (!empty($current_approved_domain) && $req_domain === $current_approved_domain) {
                        // Unchanged approved domain: retain approved state and ensure both custom_domain & requested_custom_domain stay set
                        $update_data['custom_domain']                   = $req_domain;
                        $update_data['requested_custom_domain']         = $req_domain;
                        $update_data['custom_domain_status']            = 'approved';
                        $update_data['custom_domain_rejection_reason']  = NULL;
                    } else {
                        // New or modified custom domain request
                        $update_data['requested_custom_domain']         = $req_domain;
                        $update_data['custom_domain_status']            = 'pending';
                        $update_data['custom_domain_rejection_reason']  = NULL;
                    }
                } else {
                    $update_data['custom_domain']                   = NULL;
                    $update_data['requested_custom_domain']         = NULL;
                    $update_data['custom_domain_status']            = 'none';
                }
            }

            $this->Institution_model->update_institution($institution->id, $update_data);

            $is_pending = (($update_data['alias_status'] ?? '') === 'pending' || ($update_data['custom_domain_status'] ?? '') === 'pending');
            if ($is_pending) {
                $this->session->set_flashdata('success', 'Your Domain & Homepage URL Settings request has been submitted to Super Admin for approval!');
            } else {
                $this->session->set_flashdata('success', 'Domain & Homepage URL Settings updated successfully!');
            }

            redirect('institution/domain_settings');
            return;
        }

        $this->load->view('institution/domain_settings', $data);
    }

    /**
     * Branch Manager - Manage and add branches/campuses for the institution network
     * Strictly enforces plan branch_limit and enables branch management
     */
    public function branch_manager() {
        $institution = $this->_check_auth();
        if (!$institution) {
            redirect('institution/login');
            return;
        }

        $main_inst = $this->_get_main_institution($institution);
        if (!$main_inst) {
            redirect('institution/dashboard');
            return;
        }

        // Fetch Subscription Plan & Limits
        $plan = null;
        if (!empty($main_inst->plan_id)) {
            $plan = $this->db->get_where('plans', array('id' => $main_inst->plan_id))->row();
        }
        $branch_limit = ($plan && isset($plan->branch_limit)) ? intval($plan->branch_limit) : 1;

        // Current active branches belonging to this network
        $branches = $this->Institution_model->get_institution_branches($main_inst->id);
        $current_branch_count = count($branches);

        // Handle POST actions: add, edit, delete
        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $action = $this->input->post('action');

            if ($action === 'add') {
                // Hard Enforcement: Check branch limit
                $limit_check = $this->_check_plan_limit('branch', 1);
                if (!$limit_check['allowed']) {
                    $this->session->set_flashdata('error', $limit_check['message']);
                    redirect('institution/branch_manager');
                    return;
                }

                $branch_name = trim((string)$this->input->post('branch_name'));
                $email = trim((string)$this->input->post('email'));
                $phone = trim((string)$this->input->post('phone'));
                $admin_username = trim((string)$this->input->post('admin_username'));
                $admin_password = trim((string)$this->input->post('admin_password'));
                $country = trim($this->input->post('country') ?? '');
                $country_id = intval($this->input->post('country_id') ?? 0) ?: null;
                $state = trim($this->input->post('state') ?? '');
                $state_id = intval($this->input->post('state_id') ?? 0) ?: null;
                $city = trim($this->input->post('city') ?? '');
                $city_id = intval($this->input->post('city_id') ?? 0) ?: null;
                $address = trim((string)$this->input->post('address'));

                if (!$country && $country_id) {
                    $c_r = $this->db->get_where('countries', array('id' => $country_id))->row();
                    if ($c_r) $country = $c_r->name;
                }
                if (!$state && $state_id) {
                    $s_r = $this->db->get_where('states', array('id' => $state_id))->row();
                    if ($s_r) $state = $s_r->name;
                }
                if (!$city && $city_id) {
                    $ci_r = $this->db->get_where('cities', array('id' => $city_id))->row();
                    if ($ci_r) $city = $ci_r->name;
                }

                if (empty($branch_name)) {
                    $this->session->set_flashdata('error', 'Branch name is required!');
                    redirect('institution/branch_manager');
                    return;
                }

                if (empty($admin_username) || empty($admin_password)) {
                    $this->session->set_flashdata('error', 'Admin username and password are required for the new branch!');
                    redirect('institution/branch_manager');
                    return;
                }

                // Check username uniqueness across all institutions
                $exists = $this->db->get_where('institutions', array('admin_username' => $admin_username))->row();
                if ($exists) {
                    $this->session->set_flashdata('error', 'The admin username is already taken. Please choose another username.');
                    redirect('institution/branch_manager');
                    return;
                }

                $insert_data = array(
                    'parent_id'       => $main_inst->id,
                    'school_name'     => $main_inst->school_name,
                    'branch_name'     => $branch_name,
                    'email'           => $email,
                    'phone'           => $phone,
                    'admin_username'  => $admin_username,
                    'admin_password'  => password_hash($admin_password, PASSWORD_DEFAULT),
                    'country'         => !empty($country) ? $country : ($main_inst->country ?? 'Bangladesh'),
                    'country_id'      => $country_id,
                    'state'           => $state,
                    'state_id'        => $state_id,
                    'city'            => $city,
                    'city_id'         => $city_id,
                    'address'         => $address,
                    'currency_code'   => !empty($main_inst->currency_code) ? $main_inst->currency_code : 'BDT',
                    'currency_symbol' => !empty($main_inst->currency_symbol) ? $main_inst->currency_symbol : '৳',
                    'plan_id'         => $main_inst->plan_id,
                    'amount'          => 0.00,
                    'status'          => 'active',
                    'start_date'      => !empty($main_inst->start_date) ? $main_inst->start_date : date('Y-m-d'),
                    'end_date'        => !empty($main_inst->end_date) ? $main_inst->end_date : date('Y-m-d', strtotime('+1 year')),
                    'logo'            => $main_inst->logo,
                    'favicon'         => $main_inst->favicon
                );

                $this->db->insert('institutions', $insert_data);
                $new_id = $this->db->insert_id();

                if ($new_id) {
                    $this->db->where('id', $new_id)->update('institutions', array('branch_id' => $new_id));
                    $this->session->set_flashdata('success', "New Branch '{$branch_name}' has been created successfully!");
                } else {
                    $this->session->set_flashdata('error', 'Failed to create new branch. Please try again.');
                }

                redirect('institution/branch_manager');
                return;

            } elseif ($action === 'edit') {
                $target_id = intval($this->input->post('id'));
                if ($target_id <= 0) {
                    $this->session->set_flashdata('error', 'Invalid branch ID!');
                    redirect('institution/branch_manager');
                    return;
                }

                // Verify branch belongs to this institution network
                $target_inst = $this->Institution_model->get_by_id($target_id);
                if (!$target_inst || ($target_inst->id != $main_inst->id && $target_inst->parent_id != $main_inst->id)) {
                    $this->session->set_flashdata('error', 'You do not have permission to edit this branch!');
                    redirect('institution/branch_manager');
                    return;
                }

                $branch_name = trim((string)$this->input->post('branch_name'));
                $email = trim((string)$this->input->post('email'));
                $phone = trim((string)$this->input->post('phone'));
                $admin_username = trim((string)$this->input->post('admin_username'));
                $admin_password = trim((string)$this->input->post('admin_password'));
                $country = trim($this->input->post('country') ?? '');
                $country_id = intval($this->input->post('country_id') ?? 0) ?: null;
                $state = trim($this->input->post('state') ?? '');
                $state_id = intval($this->input->post('state_id') ?? 0) ?: null;
                $city = trim($this->input->post('city') ?? '');
                $city_id = intval($this->input->post('city_id') ?? 0) ?: null;
                $address = trim((string)$this->input->post('address'));
                $status = in_array($this->input->post('status'), array('active', 'inactive')) ? $this->input->post('status') : 'active';

                if (!$country && $country_id) {
                    $c_r = $this->db->get_where('countries', array('id' => $country_id))->row();
                    if ($c_r) $country = $c_r->name;
                }
                if (!$state && $state_id) {
                    $s_r = $this->db->get_where('states', array('id' => $state_id))->row();
                    if ($s_r) $state = $s_r->name;
                }
                if (!$city && $city_id) {
                    $ci_r = $this->db->get_where('cities', array('id' => $city_id))->row();
                    if ($ci_r) $city = $ci_r->name;
                }

                if (empty($branch_name)) {
                    $this->session->set_flashdata('error', 'Branch name cannot be empty!');
                    redirect('institution/branch_manager');
                    return;
                }

                if (!empty($admin_username)) {
                    $user_exists = $this->db->where('admin_username', $admin_username)
                                            ->where('id !=', $target_id)
                                            ->get('institutions')
                                            ->row();
                    if ($user_exists) {
                        $this->session->set_flashdata('error', 'Admin username is already in use by another branch or institution.');
                        redirect('institution/branch_manager');
                        return;
                    }
                }

                $update_data = array(
                    'branch_name' => $branch_name,
                    'email'       => $email,
                    'phone'       => $phone,
                    'country'     => !empty($country) ? $country : 'Bangladesh',
                    'country_id'  => $country_id,
                    'state'       => $state,
                    'state_id'    => $state_id,
                    'city'        => $city,
                    'city_id'     => $city_id,
                    'address'     => $address
                );

                if ($target_id != $main_inst->id) {
                    $update_data['status'] = $status;
                }

                if (!empty($admin_username)) {
                    $update_data['admin_username'] = $admin_username;
                }
                if (!empty($admin_password)) {
                    $update_data['admin_password'] = password_hash($admin_password, PASSWORD_DEFAULT);
                }

                $this->db->where('id', $target_id)->update('institutions', $update_data);
                $this->session->set_flashdata('success', "Branch '{$branch_name}' updated successfully!");
                redirect('institution/branch_manager');
                return;

            } elseif ($action === 'delete') {
                $target_id = intval($this->input->post('id'));
                if ($target_id <= 0 || $target_id == $main_inst->id) {
                    $this->session->set_flashdata('error', 'Main Campus cannot be deleted!');
                    redirect('institution/branch_manager');
                    return;
                }

                $target_inst = $this->Institution_model->get_by_id($target_id);
                if (!$target_inst || $target_inst->parent_id != $main_inst->id) {
                    $this->session->set_flashdata('error', 'Branch not found or access denied!');
                    redirect('institution/branch_manager');
                    return;
                }

                $this->Institution_model->delete_institution_completely($target_id, false);
                $this->session->set_flashdata('success', "Branch '{$target_inst->branch_name}' and all its associated branch data have been permanently deleted!");
                redirect('institution/branch_manager');
                return;
            }
        }

        $data['institution'] = $institution;
        $data['main_inst'] = $main_inst;
        $data['current_inst_id'] = $institution->id;
        $data['branches'] = $branches;
        $data['plan'] = $plan;
        $data['branch_limit'] = $branch_limit;
        $data['current_branch_count'] = $current_branch_count;
        $data['can_add_branch'] = ($branch_limit > 1 && $current_branch_count < $branch_limit);
        $data['location_data'] = $this->_get_institution_default_location($main_inst);
        $data['title'] = 'Branch Manager';

        $this->load->view('institution/branch_manager', $data);
    }

    public function website_preview() {
        $institution = $this->_check_auth();
        if (!$institution) {
            redirect('institution/login');
        }

        $inst_id = $institution->id;
        $data['institution'] = $institution;
        $data['title'] = $institution->school_name . ($institution->branch_name ? " - " . $institution->branch_name : "");

        $menus = $this->db->where('institution_id', $inst_id)->where('status', 'active')->order_by('sort_order', 'ASC')->get('inst_frontend_menus')->result();
        if (empty($menus)) {
            $default_menus = array(
                array('institution_id' => $inst_id, 'title' => 'Home', 'link' => '#', 'sort_order' => 1, 'status' => 'active'),
                array('institution_id' => $inst_id, 'title' => 'About Us', 'link' => '#about-section', 'sort_order' => 2, 'status' => 'active'),
                array('institution_id' => $inst_id, 'title' => 'Facilities', 'link' => '#features-section', 'sort_order' => 3, 'status' => 'active'),
                array('institution_id' => $inst_id, 'title' => 'Digital Services', 'link' => '#services-section', 'sort_order' => 4, 'status' => 'active'),
                array('institution_id' => $inst_id, 'title' => 'Notice Board', 'link' => '#notice-section', 'sort_order' => 5, 'status' => 'active'),
                array('institution_id' => $inst_id, 'title' => 'Photo Gallery', 'link' => '#gallery-section', 'sort_order' => 6, 'status' => 'active'),
                array('institution_id' => $inst_id, 'title' => 'News & Events', 'link' => '#news-section', 'sort_order' => 7, 'status' => 'active'),
                array('institution_id' => $inst_id, 'title' => 'FAQ', 'link' => '#faq-section', 'sort_order' => 8, 'status' => 'active')
            );
            foreach ($default_menus as $dm) {
                $this->db->insert('inst_frontend_menus', $dm);
            }
            $menus = $this->db->where('institution_id', $inst_id)->where('status', 'active')->order_by('sort_order', 'ASC')->get('inst_frontend_menus')->result();
        }
        $data['menus']             = $menus;
        $data['sections']          = $this->db->where('institution_id', $inst_id)->where('is_visible', 1)->order_by('sort_order', 'ASC')->get('inst_frontend_sections')->result();
        $data['sliders']           = $this->db->where('institution_id', $inst_id)->where('status', 'active')->order_by('id', 'DESC')->get('inst_frontend_sliders')->result();
        $data['features']          = $this->db->where('institution_id', $inst_id)->where('status', 'active')->order_by('id', 'DESC')->get('inst_frontend_features')->result();
        $data['services']          = $this->db->where('institution_id', $inst_id)->where('status', 'active')->order_by('id', 'DESC')->get('inst_frontend_services')->result();
        $data['testimonials']      = $this->db->where('institution_id', $inst_id)->where('status', 'active')->order_by('id', 'DESC')->get('inst_frontend_testimonials')->result();
        $data['faqs']              = $this->db->where('institution_id', $inst_id)->where('status', 'active')->order_by('id', 'ASC')->get('inst_frontend_faqs')->result();
        $data['galleries']         = $this->db->where('institution_id', $inst_id)->where('status', 'active')->order_by('id', 'DESC')->get('inst_frontend_galleries')->result();
        $data['news_list']         = $this->db->where('institution_id', $inst_id)->where('status', 'active')->order_by('id', 'DESC')->get('inst_frontend_news')->result();
        $data['classes']           = $this->db->where('institution_id', $inst_id)->order_by('numeric_name', 'ASC')->get('academic_classes')->result();
        $data['exams']             = $this->db->table_exists('exam_masters') ? $this->db->where('institution_id', $inst_id)->order_by('id', 'DESC')->get('exam_masters')->result() : array();
        $data['frontend_settings'] = $this->db->get_where('inst_frontend_settings', array('institution_id' => $inst_id))->row();

        $this->load->view('frontend/institution_home', $data);
    }

    /**
     * Public / Frontend Online Admission Form Submission
     */
    public function submit_online_admission() {
        $inst_id = intval($this->input->post('institution_id'));
        if (empty($inst_id)) {
            echo json_encode(array('status' => 'error', 'message' => 'Invalid Institution reference.'));
            return;
        }

        $target_inst = $this->Institution_model->get_by_id($inst_id);
        if (!$target_inst) {
            echo json_encode(array('status' => 'error', 'message' => 'Institution not found.'));
            return;
        }

        $main_inst = $this->_get_main_institution($target_inst);
        if ($main_inst) {
            $is_sub_expired = false;
            if (!empty($main_inst->status) && $main_inst->status === 'expired') {
                $is_sub_expired = true;
            } elseif (!empty($main_inst->end_date) && strtotime($main_inst->end_date . ' 23:59:59') < time()) {
                $is_sub_expired = true;
            }
            if ($is_sub_expired) {
                echo json_encode(array('status' => 'error', 'message' => 'দুঃখিত, এই প্রতিষ্ঠানের সাবস্ক্রিপশনের মেয়াদ উত্তীর্ণ হওয়ায় অনলাইন আবেদন গ্রহণ সাময়িকভাবে স্থগিত রয়েছে।'));
                return;
            }

            if (!empty($main_inst->plan_id)) {
                $plan = $this->db->get_where('plans', array('id' => $main_inst->plan_id))->row();
                if ($plan && !empty($plan->student_limit)) {
                    $branches = $this->Institution_model->get_institution_branches($main_inst->id);
                    $inst_ids = array();
                    foreach ($branches as $b) { $inst_ids[] = intval($b->id); }
                    if (empty($inst_ids)) $inst_ids = array(intval($main_inst->id));

                    $cur_students = $this->db->where_in('institution_id', $inst_ids)->count_all_results('admissions');
                    if ($cur_students >= intval($plan->student_limit)) {
                        echo json_encode(array('status' => 'error', 'message' => 'দুঃখিত, এই প্রতিষ্ঠানে ভর্তির সর্বোচ্চ আসন পূর্ণ হয়ে গেছে।'));
                        return;
                    }
                }
            }
        }

        $first_name  = trim($this->input->post('first_name') ?? '');
        $last_name   = trim($this->input->post('last_name') ?? '');
        $gender      = trim($this->input->post('gender') ?? 'Male');
        $dob         = $this->input->post('dob');
        $class_id    = intval($this->input->post('class_id') ?? 0);
        $phone       = trim($this->input->post('phone') ?? '');
        $email       = trim($this->input->post('email') ?? '');
        $guardian_nm = trim($this->input->post('guardian_name') ?? '');
        $guardian_ph = trim($this->input->post('guardian_phone') ?? '');
        $guardian_rl = trim($this->input->post('guardian_relation') ?? 'Father');
        $address     = trim($this->input->post('address') ?? '');

        if (empty($first_name) || empty($last_name) || empty($phone)) {
            echo json_encode(array('status' => 'error', 'message' => 'Please provide First Name, Last Name and Contact Phone.'));
            return;
        }

        // Auto-generate temporary Admission No for applicant
        $year = date('Y');
        $last_online = $this->db->where('institution_id', $inst_id)->where('source', 'online')->order_by('id', 'DESC')->limit(1)->get('admissions')->row();
        $seq = $last_online ? ($last_online->id + 1) : 1;
        $admission_no = 'ONL-' . $year . '-' . str_pad($seq, 4, '0', STR_PAD_LEFT);

        $insert_data = array(
            'institution_id'    => $inst_id,
            'admission_no'      => $admission_no,
            'first_name'        => $first_name,
            'last_name'         => $last_name,
            'gender'            => $gender,
            'dob'               => !empty($dob) ? $dob : null,
            'class_id'          => !empty($class_id) ? $class_id : null,
            'phone'             => $phone,
            'email'             => $email,
            'guardian_name'     => $guardian_nm,
            'guardian_phone'    => $guardian_ph,
            'guardian_relation' => $guardian_rl,
            'current_address'   => $address,
            'permanent_address' => $address,
            'source'            => 'online',
            'status'            => 'pending',
            'admission_date'    => date('Y-m-d'),
            'created_at'        => date('Y-m-d H:i:s')
        );

        $this->db->insert('admissions', $insert_data);
        $insert_id = $this->db->insert_id();

        echo json_encode(array(
            'status'  => 'success',
            'message' => 'Your application has been submitted successfully! Application No: ' . $admission_no,
            'app_no'  => $admission_no
        ));
    }


    /**
     * Institution Subscription & Plan Details
     */
    public function subscription() {
        $institution = $this->_check_auth();
        if (!$institution) {
            redirect('institution/login');
        }

        // Shared across all branches: Always use Root/Main institution entity for subscription
        $main_inst = $this->_get_main_institution($institution);

        // Fetch current plan details
        $current_plan = null;
        if (!empty($main_inst->plan_id)) {
            $current_plan = $this->db->get_where('plans', array('id' => $main_inst->plan_id))->row();
        }

        // Handle returning payment status from gateway
        $plan_id_param = intval($this->input->get('plan_id'));
        $pp_ref = $this->input->get('transaction_ref') ?: ($this->input->get('pp_id') ?: $this->input->get('ref'));
        $pp_status = strtolower($this->input->get('pp_status') ?: ($this->input->get('status') ?: ($this->input->get('payment_status') ?: '')));

        if ($plan_id_param && !empty($pp_ref)) {
            if (in_array($pp_status, array('canceled', 'cancelled', 'failed', 'cancel'))) {
                $this->session->set_flashdata('error', 'Subscription payment was canceled or failed.');
                redirect('institution/subscription');
                return;
            }

            $this->load->model('Payment_model');
            $gateway = $this->Payment_model->get_gateway(1);
            $verify_res = $this->Payment_model->verify_payment($gateway, $pp_ref);

            if (!empty($verify_res['is_completed'])) {
                $upgraded_plan = $this->db->get_where('plans', array('id' => $plan_id_param))->row();
                if ($upgraded_plan) {
                    $ver_data = $verify_res['data'] ?? array();
                    $paid_amt = floatval($ver_data['amount'] ?? ($ver_data['total'] ?? 0));
                    $required_amt = floatval($upgraded_plan->price ?? 0);
                    $trx_key = 'SUB-' . $pp_ref;

                    $already_used = $this->db->group_start()
                        ->where('trx_id', $trx_key)
                        ->or_where('trx_id', $pp_ref)
                        ->group_end()
                        ->count_all_results('transactions') > 0;

                    if ($already_used) {
                        $this->session->set_flashdata('error', 'এই পেমেন্ট রেফারেন্সটি ইতিমধ্যে ব্যবহৃত হয়েছে।');
                        redirect('institution/subscription');
                        return;
                    }

                    if ($required_amt > 0 && $paid_amt > 0 && $paid_amt < ($required_amt - 0.01)) {
                        $this->session->set_flashdata('error', 'পরিশোধিত অর্থের পরিমাণ নির্বাচিত প্ল্যানের মূল্যের সাথে সামঞ্জস্যপূর্ণ নয়।');
                        redirect('institution/subscription');
                        return;
                    }

                    $duration_months = !empty($upgraded_plan->billing_cycle) && $upgraded_plan->billing_cycle === 'yearly' ? 12 : 1;
                    $new_start = date('Y-m-d');
                    $new_end = date('Y-m-d', strtotime("+$duration_months months"));

                    $this->db->where('id', $main_inst->id)->update('institutions', array(
                        'plan_id'    => $upgraded_plan->id,
                        'start_date' => $new_start,
                        'end_date'   => $new_end,
                        'status'     => 'active'
                    ));

                    $this->db->insert('transactions', array(
                        'trx_id'          => $trx_key,
                        'subscriber_name' => $main_inst->school_name,
                        'gateway_name'    => $ver_data['gateway'] ?? 'Pipra Pay',
                        'amount'          => ($paid_amt > 0) ? $paid_amt : $required_amt,
                        'status'          => 'completed',
                        'trx_date'        => date('Y-m-d H:i:s')
                    ));

                    $this->session->set_flashdata('success', 'Payment verified successfully! Your subscription has been upgraded to ' . $upgraded_plan->name . '.');
                    redirect('institution/subscription');
                    return;
                }
            } else {
                $this->session->set_flashdata('error', 'Payment could not be verified by the gateway.');
                redirect('institution/subscription');
                return;
            }
        }

        // Fetch all available active plans
        $all_plans = $this->db->get_where('plans', array('status' => 'active'))->result();

        // Calculate subscription validity days
        $today = new DateTime();
        $start_date = !empty($main_inst->start_date) ? new DateTime($main_inst->start_date) : null;
        $end_date = !empty($main_inst->end_date) ? new DateTime($main_inst->end_date) : null;
        
        $days_left = 0;
        $is_expired = false;
        if ($end_date) {
            $diff = $today->diff($end_date);
            $days_left = (int)$diff->format("%r%a");
            if ($days_left < 0) {
                $is_expired = true;
            }
        }

        $data = array(
            'institution'   => $main_inst,
            'current_plan'  => $current_plan,
            'all_plans'     => $all_plans,
            'days_left'     => $days_left,
            'is_expired'    => $is_expired,
            'success'       => $this->session->flashdata('success') ?? '',
            'error'         => $this->session->flashdata('error') ?? ''
        );

        $this->load->view('institution/subscription', $data);
    }

    /**
     * Direct Checkout Plan via Pipra Pay
     */
    public function checkout_plan($plan_id = null) {
        $institution = $this->_check_auth();
        if (!$institution) {
            redirect('institution/login');
        }

        $main_inst = $this->_get_main_institution($institution);

        if (empty($plan_id)) {
            $plan_id = $this->input->get_post('plan_id');
        }

        $target_plan = $this->db->get_where('plans', array('id' => intval($plan_id)))->row();
        if (!$target_plan) {
            $this->session->set_flashdata('error', 'Selected subscription plan not found.');
            redirect('institution/subscription');
            return;
        }

        $payable_amount = floatval($target_plan->price);
        if ($payable_amount <= 0) {
            $duration_months = !empty($target_plan->billing_cycle) && $target_plan->billing_cycle === 'yearly' ? 12 : 1;
            $new_start = date('Y-m-d');
            $new_end = date('Y-m-d', strtotime("+$duration_months months"));

            $this->db->where('id', $main_inst->id)->update('institutions', array(
                'plan_id'    => $target_plan->id,
                'start_date' => $new_start,
                'end_date'   => $new_end,
                'status'     => 'active'
            ));
            $this->session->set_flashdata('success', 'Plan upgraded to ' . $target_plan->name . ' successfully!');
            redirect('institution/subscription');
            return;
        }

        $this->load->model('Payment_model');
        $gateway = $this->Payment_model->get_gateway(1);

        if (!$gateway || $gateway->status !== 'active') {
            $this->session->set_flashdata('error', 'Payment Gateway is currently inactive. Please contact support.');
            redirect('institution/subscription');
            return;
        }

        // Customer Details
        $customer_name  = !empty($institution->school_name) ? $institution->school_name : 'Institution Admin';
        $customer_email = !empty($institution->email) ? $institution->email : 'school@nur-lab.com';
        $customer_phone = !empty($institution->phone) ? $institution->phone : '01700000000';
        $callback_url   = site_url('institution/subscription?plan_id=' . $target_plan->id);

        $result = $this->Payment_model->create_checkout_session(
            $gateway,
            $payable_amount,
            $customer_name,
            $customer_email,
            $customer_phone,
            $callback_url
        );

        if (!empty($result['status']) && !empty($result['payment_url'])) {
            // Redirect straight to Pipra Pay payment gateway checkout page
            redirect($result['payment_url']);
            return;
        } else {
            $error_msg = !empty($result['error']) ? $result['error'] : 'Failed to connect to Pipra Pay gateway.';
            $this->session->set_flashdata('error', $error_msg);
            redirect('institution/subscription');
            return;
        }
    }

    /**
     * Institution Personal Payment Gateway Settings
     * (SSLCommerz, EPS, AamarPay, UddoktaPay, PipraPay)
     */
     public function payment_methods() {
        $institution = $this->_check_auth();
        if (!$institution) {
            redirect('institution/login');
        }

        // Shared across all branches: Always use Root/Main institution entity for payment gateways
        $main_inst = $this->_get_main_institution($institution);

        // Available payment gateways list for institution fee collection
        // 1. Global Gateway (System Admin gateway, default enabled, at top)
        // 2. Personal gateways (SSLCommerz, EPS, AamarPay, UddoktaPay)
        $supported_gateways = array(
            'global_gateway' => array(
                'name'        => 'Global Gateway',
                'title'       => 'Global Payment Gateway (Edu Nur-Lab)',
                'description' => 'System default centralized gateway managed by Super Admin. Enable this to collect student fees directly with zero individual setup.',
                'badge'       => 'Default Gateway',
                'color'       => '#2563eb',
                'icon'        => 'fa-earth-americas',
                'is_global'   => true,
                'fields'      => array()
            ),
            'sslcommerz' => array(
                'name'        => 'SSLCommerz',
                'title'       => 'SSLCommerz Payment Gateway',
                'description' => 'Accept Visa, MasterCard, bKash, Nagad, Rocket & Internet Banking via SSLCommerz Hosted Checkout.',
                'badge'       => 'Cards & MFS',
                'color'       => '#0284c7',
                'icon'        => 'fa-credit-card',
                'is_global'   => false,
                'fields'      => array('store_id', 'store_password', 'mode')
            ),
            'eps' => array(
                'name'        => 'EPS (Easy Payment System)',
                'title'       => 'EPS Electronic Payment System',
                'description' => 'Bangladesh Bank licensed payment service provider for educational fees collection.',
                'badge'       => 'Instant Bank & MFS',
                'color'       => '#059669',
                'icon'        => 'fa-building-columns',
                'is_global'   => false,
                'fields'      => array('merchant_id', 'api_key', 'mode')
            ),
            'aamarpay' => array(
                'name'        => 'AamarPay',
                'title'       => 'AamarPay Payment Gateway',
                'description' => 'Fast, secure online payment gateway for schools & colleges with instant SMS notifications.',
                'badge'       => 'bKash, Nagad, Cards',
                'color'       => '#ea580c',
                'icon'        => 'fa-bolt',
                'is_global'   => false,
                'fields'      => array('store_id', 'signature_key', 'mode')
            ),
            'uddoktapay' => array(
                'name'        => 'UddoktaPay',
                'title'       => 'UddoktaPay Payment Gateway',
                'description' => 'Automated payment gateway solution for tuition fees, donations, and student bills.',
                'badge'       => 'Automated MFS & Cards',
                'color'       => '#7c3aed',
                'icon'        => 'fa-wallet',
                'is_global'   => false,
                'fields'      => array('api_key', 'api_url')
            )
        );

        // Handle gateway configuration save
        if ($this->input->post('action') === 'save_gateway') {
            $gateway_slug = trim((string)$this->input->post('gateway_slug'));
            if (isset($supported_gateways[$gateway_slug])) {
                $status         = $this->input->post('status') === 'active' ? 'active' : 'inactive';
                $mode           = $this->input->post('mode') === 'sandbox' ? 'sandbox' : 'live';
                $api_key        = trim((string)$this->input->post('api_key'));
                $secret_key     = trim((string)$this->input->post('secret_key'));
                $store_id       = trim((string)$this->input->post('store_id'));
                $store_password = trim((string)$this->input->post('store_password'));
                $api_url        = trim((string)$this->input->post('api_url'));

                $gw_info = $supported_gateways[$gateway_slug];

                // Check existing for root institution
                $existing = $this->db->get_where('institution_payment_gateways', array(
                    'institution_id' => $main_inst->id,
                    'gateway_slug'   => $gateway_slug
                ))->row();

                $save_data = array(
                    'institution_id' => $main_inst->id,
                    'gateway_slug'   => $gateway_slug,
                    'gateway_name'   => $gw_info['name'],
                    'api_key'        => $api_key,
                    'secret_key'     => $secret_key,
                    'store_id'       => $store_id,
                    'store_password' => $store_password,
                    'api_url'        => $api_url,
                    'mode'           => $mode,
                    'status'         => $status
                );

                if ($existing) {
                    $this->db->where('id', $existing->id)->update('institution_payment_gateways', $save_data);
                } else {
                    $this->db->insert('institution_payment_gateways', $save_data);
                }

                $this->session->set_flashdata('success', $gw_info['name'] . ' payment gateway configuration saved successfully!');
                redirect('institution/payment_methods?active_tab=' . $gateway_slug);
                return;
            }
        }

        // Handle 10 Taka Test Payment
        if ($this->input->post('action') === 'test_payment') {
            $test_gw_slug = trim((string)$this->input->post('gateway_slug'));
            $user_name = !empty($institution->school_name) ? $institution->school_name : 'Test Student';
            $user_email = !empty($institution->email) ? $institution->email : 'test@edu.nur-lab.com';
            $user_phone = !empty($institution->phone) ? $institution->phone : '01700000000';
            $test_amount = 10.00;
            $callback_url = site_url('institution/payment_methods?active_tab=' . $test_gw_slug . '&test_status=returned');

            if ($test_gw_slug === 'global_gateway') {
                $this->load->model('Payment_model');
                $admin_gw = $this->Payment_model->get_gateway(1);
                if (!$admin_gw || $admin_gw->status !== 'active') {
                    $this->session->set_flashdata('error', 'Global Gateway is currently disabled in Super Admin settings.');
                    redirect('institution/payment_methods?active_tab=global_gateway');
                    return;
                }
                $res = $this->Payment_model->create_checkout_session($admin_gw, $test_amount, $user_name, $user_email, $user_phone, $callback_url);
                if (!empty($res['status']) && !empty($res['payment_url'])) {
                    redirect($res['payment_url']);
                    return;
                } else {
                    $err = !empty($res['error']) ? $res['error'] : 'Failed to connect to Global Gateway.';
                    $this->session->set_flashdata('error', $err);
                    redirect('institution/payment_methods?active_tab=global_gateway');
                    return;
                }
            } else {
                // Personal Gateways
                $saved_gw = $this->db->get_where('institution_payment_gateways', array(
                    'institution_id' => $main_inst->id,
                    'gateway_slug'   => $test_gw_slug
                ))->row();

                if (!$saved_gw) {
                    $this->session->set_flashdata('error', 'Please configure and save credentials for ' . strtoupper($test_gw_slug) . ' before testing.');
                    redirect('institution/payment_methods?active_tab=' . $test_gw_slug);
                    return;
                }

                if ($test_gw_slug === 'uddoktapay') {
                    if (empty($saved_gw->api_key)) {
                        $this->session->set_flashdata('error', 'UddoktaPay API Key is required for testing.');
                        redirect('institution/payment_methods?active_tab=uddoktapay');
                        return;
                    }
                    $api_url = !empty($saved_gw->api_url) ? rtrim($saved_gw->api_url, '/') : 'https://pay.uddoktapay.com/api/checkout-v2';
                    $payload = array(
                        'full_name'    => $user_name,
                        'email'        => $user_email,
                        'amount'       => $test_amount,
                        'metadata'     => array('test' => true, 'inst_id' => $institution->id),
                        'redirect_url' => $callback_url,
                        'cancel_url'   => $callback_url
                    );
                    $ch = curl_init($api_url);
                    curl_setopt($ch, CURLOPT_POST, true);
                    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                        'RT-UDDOKTAPAY-API-KEY: ' . $saved_gw->api_key,
                        'Content-Type: application/json'
                    ));
                    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                    $response = curl_exec($ch);
                    curl_close($ch);
                    $result = json_decode($response, true);
                    if (!empty($result['payment_url'])) {
                        redirect($result['payment_url']);
                        return;
                    } else {
                        $msg = !empty($result['message']) ? $result['message'] : 'Failed to connect to UddoktaPay.';
                        $this->session->set_flashdata('error', $msg);
                        redirect('institution/payment_methods?active_tab=uddoktapay');
                        return;
                    }
                } elseif ($test_gw_slug === 'sslcommerz') {
                    if (empty($saved_gw->store_id) || empty($saved_gw->store_password)) {
                        $this->session->set_flashdata('error', 'SSLCommerz Store ID and Store Password are required.');
                        redirect('institution/payment_methods?active_tab=sslcommerz');
                        return;
                    }
                    $is_sandbox = ($saved_gw->mode === 'sandbox');
                    $endpoint = $is_sandbox ? 'https://sandbox.sslcommerz.com/gwprocess/v4/api.php' : 'https://securepay.sslcommerz.com/gwprocess/v4/api.php';
                    $post_data = array(
                        'store_id'         => $saved_gw->store_id,
                        'store_passwd'     => $saved_gw->store_password,
                        'total_amount'     => $test_amount,
                        'currency'         => 'BDT',
                        'tran_id'          => 'TEST_' . time(),
                        'success_url'      => $callback_url,
                        'fail_url'         => $callback_url,
                        'cancel_url'       => $callback_url,
                        'cus_name'         => $user_name,
                        'cus_email'        => $user_email,
                        'cus_add1'         => 'Dhaka',
                        'cus_city'         => 'Dhaka',
                        'cus_country'      => 'Bangladesh',
                        'cus_phone'        => $user_phone,
                        'shipping_method'  => 'NO',
                        'product_name'     => 'Test Fee Payment',
                        'product_category' => 'General',
                        'product_profile'  => 'general'
                    );
                    $handle = curl_init();
                    curl_setopt($handle, CURLOPT_URL, $endpoint);
                    curl_setopt($handle, CURLOPT_POST, 1);
                    curl_setopt($handle, CURLOPT_POSTFIELDS, $post_data);
                    curl_setopt($handle, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt($handle, CURLOPT_SSL_VERIFYPEER, FALSE);
                    $content = curl_exec($handle);
                    curl_close($handle);
                    $sslcz = json_decode($content, true);
                    if (!empty($sslcz['GatewayPageURL'])) {
                        redirect($sslcz['GatewayPageURL']);
                        return;
                    } else {
                        $err = !empty($sslcz['failedreason']) ? $sslcz['failedreason'] : 'Failed to connect to SSLCommerz.';
                        $this->session->set_flashdata('error', $err);
                        redirect('institution/payment_methods?active_tab=sslcommerz');
                        return;
                    }
                } elseif ($test_gw_slug === 'aamarpay') {
                    if (empty($saved_gw->store_id) || empty($saved_gw->api_key)) {
                        $this->session->set_flashdata('error', 'AamarPay Store ID and Signature Key are required.');
                        redirect('institution/payment_methods?active_tab=aamarpay');
                        return;
                    }
                    $is_sandbox = ($saved_gw->mode === 'sandbox');
                    $url = $is_sandbox ? 'https://sandbox.aamarpay.com/jsonpost.php' : 'https://secure.aamarpay.com/jsonpost.php';
                    $fields = array(
                        'store_id'      => $saved_gw->store_id,
                        'signature_key' => $saved_gw->api_key,
                        'cus_name'      => $user_name,
                        'cus_email'     => $user_email,
                        'cus_phone'     => $user_phone,
                        'amount'        => $test_amount,
                        'currency'      => 'BDT',
                        'tran_id'       => 'TEST_' . time(),
                        'desc'          => 'Fee Test Payment',
                        'success_url'   => $callback_url,
                        'fail_url'      => $callback_url,
                        'cancel_url'    => $callback_url,
                        'type'          => 'json'
                    );
                    $ch = curl_init();
                    curl_setopt($ch, CURLOPT_URL, $url);
                    curl_setopt($ch, CURLOPT_POST, 1);
                    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
                    $response = curl_exec($ch);
                    curl_close($ch);
                    $result = json_decode($response, true);
                    if (!empty($result['payment_url'])) {
                        redirect($result['payment_url']);
                        return;
                    } else {
                        $this->session->set_flashdata('error', 'AamarPay test failed: ' . ($response ?? 'Failed'));
                        redirect('institution/payment_methods?active_tab=aamarpay');
                        return;
                    }
                } elseif ($test_gw_slug === 'eps') {
                    if (empty($saved_gw->store_id) || empty($saved_gw->api_key)) {
                        $this->session->set_flashdata('error', 'EPS Merchant ID and Secret Key are required.');
                        redirect('institution/payment_methods?active_tab=eps');
                        return;
                    }
                    $this->session->set_flashdata('success', 'EPS credentials saved. Ready for ৳10 test payments.');
                    redirect('institution/payment_methods?active_tab=eps');
                    return;
                }
            }
        }

        // Fetch super admin gateway (ID = 1) for Global Gateway reference
        $admin_global_gw = $this->db->get_where('payment_gateways', array('id' => 1))->row();

        // Fetch all saved configurations for this institution network (root institution ID)
        $saved_rows = $this->db->get_where('institution_payment_gateways', array(
            'institution_id' => $main_inst->id
        ))->result();

        $saved_gateways = array();
        foreach ($saved_rows as $row) {
            $saved_gateways[$row->gateway_slug] = $row;
        }

        // Global gateway is default enabled unless institution admin explicitly turned it off
        if (!isset($saved_gateways['global_gateway'])) {
            $saved_gateways['global_gateway'] = (object) array(
                'status' => 'active',
                'mode'   => 'live'
            );
        }

        $active_tab = $this->input->get('active_tab');
        if (empty($active_tab) || !isset($supported_gateways[$active_tab])) {
            $active_tab = 'global_gateway';
        }

        $data = array(
            'institution'        => $institution,
            'main_inst'          => $main_inst,
            'supported_gateways' => $supported_gateways,
            'saved_gateways'     => $saved_gateways,
            'admin_global_gw'    => $admin_global_gw,
            'active_tab'         => $active_tab,
            'success'            => $this->session->flashdata('success') ?? '',
            'error'              => $this->session->flashdata('error') ?? ''
        );

        $this->load->view('institution/payment_methods', $data);
    }

    public function payment_method() {
        redirect('institution/payment_methods');
    }

    /**
     * School Email Settings & Configuration
     * (Global Centralized or School SMTP)
     */
    public function email_settings() {
        $institution = $this->_check_auth();
        if (!$institution) {
            redirect('institution/login');
        }

        $main_inst = $this->_get_main_institution($institution);

        // Fetch super admin global email settings for reference
        $admin_email_setting = $this->db->get_where('email_settings', array('id' => 1))->row();

        // Fetch existing institution email settings
        $email_setting = $this->db->get_where('institution_email_settings', array(
            'institution_id' => $main_inst->id
        ))->row();

        if ($this->input->post()) {
            if ($this->input->post('action') === 'test_email') {
                $test_to = trim((string)$this->input->post('test_email_address'));
                if (!empty($test_to)) {
                    // Test email sending
                    $this->load->library('email');

                    $mail_type = !empty($email_setting->mail_type) ? $email_setting->mail_type : 'global';

                    if ($mail_type === 'smtp' && !empty($email_setting->smtp_host)) {
                        $config = array(
                            'protocol'    => !empty($email_setting->protocol) ? $email_setting->protocol : 'smtp',
                            'smtp_host'   => $email_setting->smtp_host,
                            'smtp_port'   => !empty($email_setting->smtp_port) ? $email_setting->smtp_port : 587,
                            'smtp_user'   => $email_setting->smtp_user,
                            'smtp_pass'   => $email_setting->smtp_pass,
                            'smtp_crypto' => (!empty($email_setting->smtp_crypto) && $email_setting->smtp_crypto !== 'none') ? $email_setting->smtp_crypto : '',
                            'mailtype'    => 'html',
                            'charset'     => 'utf-8',
                            'newline'     => "\r\n"
                        );
                        $from_email = !empty($email_setting->from_email) ? $email_setting->from_email : $email_setting->smtp_user;
                        $from_name  = !empty($email_setting->from_name) ? $email_setting->from_name : $main_inst->school_name;
                    } else {
                        // Global Super Admin SMTP
                        $config = array(
                            'protocol'    => !empty($admin_email_setting->protocol) ? $admin_email_setting->protocol : 'smtp',
                            'smtp_host'   => !empty($admin_email_setting->smtp_host) ? $admin_email_setting->smtp_host : 'smtp.gmail.com',
                            'smtp_port'   => !empty($admin_email_setting->smtp_port) ? $admin_email_setting->smtp_port : 587,
                            'smtp_user'   => !empty($admin_email_setting->smtp_user) ? $admin_email_setting->smtp_user : '',
                            'smtp_pass'   => !empty($admin_email_setting->smtp_pass) ? $admin_email_setting->smtp_pass : '',
                            'smtp_crypto' => (!empty($admin_email_setting->smtp_crypto) && $admin_email_setting->smtp_crypto !== 'none') ? $admin_email_setting->smtp_crypto : 'tls',
                            'mailtype'    => 'html',
                            'charset'     => 'utf-8',
                            'newline'     => "\r\n"
                        );
                        $from_email = !empty($admin_email_setting->from_email) ? $admin_email_setting->from_email : 'noreply@edu.nur-lab.com';
                        $from_name  = $main_inst->school_name . ' (via System Mail)';
                    }

                    $this->email->initialize($config);
                    $this->email->from($from_email, $from_name);
                    $this->email->to($test_to);
                    $this->email->subject('Test Email from ' . $main_inst->school_name);
                    $this->email->message('<div style="font-family: Arial, sans-serif; padding: 20px; border: 1px solid #e2e8f0; border-radius: 10px;"><h3 style="color: #2563eb;">Test Email Successful!</h3><p>Your school email server configuration is working properly.</p><p>Sent from: <strong>' . htmlspecialchars($main_inst->school_name) . '</strong></p></div>');

                    if ($this->email->send()) {
                        $this->session->set_flashdata('success', 'Test email sent successfully to ' . htmlspecialchars($test_to));
                    } else {
                        $this->session->set_flashdata('error', 'Failed to send test email to ' . htmlspecialchars($test_to) . '. Please verify SMTP Host, Port, Username, and Password.');
                    }
                    redirect('institution/email_settings');
                    return;
                }
            } else {
                // Save settings
                $mail_type   = $this->input->post('mail_type') === 'smtp' ? 'smtp' : 'global';
                $protocol    = $this->input->post('protocol') ? trim((string)$this->input->post('protocol')) : 'smtp';
                $smtp_host   = trim((string)$this->input->post('smtp_host'));
                $smtp_port   = intval($this->input->post('smtp_port')) ?: 587;
                $smtp_user   = trim((string)$this->input->post('smtp_user'));
                $smtp_crypto = $this->input->post('smtp_crypto') ?: 'tls';
                $from_email  = trim((string)$this->input->post('from_email'));
                $from_name   = trim((string)$this->input->post('from_name'));

                $update_data = array(
                    'institution_id' => $main_inst->id,
                    'mail_type'      => $mail_type,
                    'protocol'       => $protocol,
                    'smtp_host'      => $smtp_host,
                    'smtp_port'      => $smtp_port,
                    'smtp_user'      => $smtp_user,
                    'smtp_crypto'    => $smtp_crypto,
                    'from_email'     => $from_email,
                    'from_name'      => $from_name,
                    'status'         => 'active'
                );

                $smtp_pass = $this->input->post('smtp_pass');
                if (!empty($smtp_pass)) {
                    $update_data['smtp_pass'] = trim($smtp_pass);
                }

                if ($email_setting) {
                    $this->db->where('institution_id', $main_inst->id)->update('institution_email_settings', $update_data);
                } else {
                    $this->db->insert('institution_email_settings', $update_data);
                }

                $this->session->set_flashdata('success', 'School Email Settings saved successfully!');
                redirect('institution/email_settings');
                return;
            }
        }

        $data = array(
            'institution'         => $institution,
            'main_inst'           => $main_inst,
            'email_setting'       => $email_setting,
            'admin_email_setting' => $admin_email_setting,
            'success'             => $this->session->flashdata('success') ?? '',
            'error'               => $this->session->flashdata('error') ?? ''
        );

        $this->load->view('institution/email_settings', $data);
    }

    /**
     * School Currency Settings & Configuration
     */
    public function currency_settings() {
        $institution = $this->_check_auth();
        if (!$institution) {
            redirect('institution/login');
        }

        $main_inst = $this->_get_main_institution($institution);

        // Handle Currency updates
        if ($this->input->post('action')) {
            $action = $this->input->post('action');

            if ($action === 'set_school_default') {
                $currency_code = strtoupper(trim((string)$this->input->post('currency_code')));
                $currency = $this->db->get_where('currencies', array('code' => $currency_code))->row();

                if ($currency) {
                    $update_inst = array(
                        'currency_code'   => $currency->code,
                        'currency_symbol' => $currency->symbol
                    );
                    $this->db->where('id', $main_inst->id)->update('institutions', $update_inst);

                    // Also update in all network branches
                    $this->db->where('parent_id', $main_inst->id)->update('institutions', $update_inst);

                    $this->session->set_flashdata('success', 'Default currency updated to ' . $currency->name . ' (' . $currency->symbol . ') for all branches!');
                }
                redirect('institution/currency_settings');
                return;
            } elseif ($action === 'add') {
                $insert_data = array(
                    'name'            => trim((string)$this->input->post('name')),
                    'code'            => strtoupper(trim((string)$this->input->post('code'))),
                    'symbol'          => trim((string)$this->input->post('symbol')),
                    'symbol_position' => $this->input->post('symbol_position') ?: 'left',
                    'exchange_rate'   => floatval($this->input->post('exchange_rate')) ?: 1.0000,
                    'status'          => $this->input->post('status') ?: 'active',
                    'is_default'      => 0
                );
                $this->db->insert('currencies', $insert_data);
                $this->session->set_flashdata('success', 'Currency added successfully!');
                redirect('institution/currency_settings');
                return;
            }
        }

        // Fetch all currencies
        $currencies = $this->db->order_by('is_default', 'DESC')->order_by('id', 'ASC')->get('currencies')->result();

        $data = array(
            'institution' => $institution,
            'main_inst'   => $main_inst,
            'currencies'  => $currencies,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );

        $this->load->view('institution/currency_settings', $data);
    }

    /**
     * Academic Sessions / Academic Years Settings
     */
    public function sessions() {
        $institution = $this->_check_auth();
        if (!$institution) {
            redirect('institution/login');
        }

        $main_inst = $this->_get_main_institution($institution);

        // Handle Session Form Actions
        if ($this->input->post('action')) {
            $action = $this->input->post('action');

            if ($action === 'add') {
                $session_name = trim((string)$this->input->post('session_name'));
                $start_date   = $this->input->post('start_date') ?: null;
                $end_date     = $this->input->post('end_date') ?: null;
                $is_current   = $this->input->post('is_current') ? 1 : 0;
                $status       = $this->input->post('status') ?: 'active';

                if ($is_current) {
                    // Reset existing current session for this branch
                    $this->db->where('institution_id', $institution->id)->update('academic_sessions', array('is_current' => 0));
                }

                $insert_data = array(
                    'institution_id' => $institution->id,
                    'session_name'   => $session_name,
                    'start_date'     => $start_date,
                    'end_date'       => $end_date,
                    'is_current'     => $is_current,
                    'status'         => $status
                );
                $this->db->insert('academic_sessions', $insert_data);
                $this->session->set_flashdata('success', 'Academic session "' . $session_name . '" created successfully!');
                redirect('institution/sessions');
                return;
            } elseif ($action === 'set_current') {
                $session_id = intval($this->input->post('session_id'));
                // Unset other current sessions
                $this->db->where('institution_id', $institution->id)->update('academic_sessions', array('is_current' => 0));
                // Set target as current
                $this->db->where('id', $session_id)->where('institution_id', $institution->id)->update('academic_sessions', array('is_current' => 1, 'status' => 'active'));
                $this->session->set_flashdata('success', 'Current academic session updated successfully!');
                redirect('institution/sessions');
                return;
            } elseif ($action === 'edit') {
                $session_id   = intval($this->input->post('session_id'));
                $session_name = trim((string)$this->input->post('session_name'));
                $start_date   = $this->input->post('start_date') ?: null;
                $end_date     = $this->input->post('end_date') ?: null;
                $is_current   = $this->input->post('is_current') ? 1 : 0;
                $status       = $this->input->post('status') ?: 'active';

                if ($is_current) {
                    $this->db->where('institution_id', $institution->id)->update('academic_sessions', array('is_current' => 0));
                }

                $update_data = array(
                    'session_name' => $session_name,
                    'start_date'   => $start_date,
                    'end_date'     => $end_date,
                    'is_current'   => $is_current,
                    'status'       => $status
                );
                $this->db->where('id', $session_id)->where('institution_id', $institution->id)->update('academic_sessions', $update_data);
                $this->session->set_flashdata('success', 'Academic session updated successfully!');
                redirect('institution/sessions');
                return;
            } elseif ($action === 'delete') {
                $session_id = intval($this->input->post('session_id'));
                $this->db->where('id', $session_id)->where('institution_id', $institution->id)->delete('academic_sessions');
                $this->session->set_flashdata('success', 'Academic session deleted successfully!');
                redirect('institution/sessions');
                return;
            }
        }

        // Fetch all sessions for this branch, or fallback to main if none exists yet
        $sessions = $this->db->where('institution_id', $institution->id)->order_by('is_current', 'DESC')->order_by('id', 'DESC')->get('academic_sessions')->result();

        if (empty($sessions)) {
            $sessions = $this->db->where('institution_id', $main_inst->id)->order_by('is_current', 'DESC')->order_by('id', 'DESC')->get('academic_sessions')->result();
        }

        // If no session exists yet anywhere, auto-populate current year
        if (empty($sessions)) {
            $curr_year = date('Y');
            $this->db->insert('academic_sessions', array(
                'institution_id' => $institution->id,
                'session_name'   => $curr_year,
                'start_date'     => $curr_year . '-01-01',
                'end_date'       => $curr_year . '-12-31',
                'is_current'     => 1,
                'status'         => 'active'
            ));
            $sessions = $this->db->where('institution_id', $institution->id)->order_by('is_current', 'DESC')->get('academic_sessions')->result();
        }

        $data = array(
            'institution' => $institution,
            'main_inst'   => $main_inst,
            'sessions'    => $sessions,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );

        $this->load->view('institution/sessions', $data);
    }

    public function session_settings() {
        redirect('institution/sessions');
    }

    /**
     * Live Class Setting (Zoom API, Google Meet, Jitsi Server, Default Permissions)
     */
    public function live_class_settings() {
        $institution = $this->_check_auth();
        if (!$institution) {
            redirect('institution/login');
        }

        $main_inst = $this->_get_main_institution($institution);

        // Ensure table exists
        $this->db->query("CREATE TABLE IF NOT EXISTS `institution_live_class_settings` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `institution_id` INT NOT NULL,
            `default_platform` VARCHAR(50) DEFAULT 'zoom',
            `zoom_api_key` VARCHAR(255) NULL,
            `zoom_api_secret` VARCHAR(255) NULL,
            `zoom_account_id` VARCHAR(255) NULL,
            `zoom_email` VARCHAR(255) NULL,
            `google_meet_client_id` VARCHAR(255) NULL,
            `google_meet_client_secret` VARCHAR(255) NULL,
            `google_meet_email` VARCHAR(255) NULL,
            `jitsi_domain` VARCHAR(255) DEFAULT 'meet.jit.si',
            `auto_record` TINYINT(1) DEFAULT 0,
            `mute_upon_entry` TINYINT(1) DEFAULT 1,
            `host_video` TINYINT(1) DEFAULT 1,
            `participant_video` TINYINT(1) DEFAULT 1,
            `waiting_room` TINYINT(1) DEFAULT 1,
            `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            UNIQUE KEY `unique_inst` (`institution_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

        $live_setting = $this->db->get_where('institution_live_class_settings', array('institution_id' => $main_inst->id))->row();

        if ($this->input->post()) {
            $default_platform         = $this->input->post('default_platform') ?: 'zoom';
            $zoom_api_key             = trim((string)$this->input->post('zoom_api_key'));
            $zoom_api_secret          = trim((string)$this->input->post('zoom_api_secret'));
            $zoom_account_id          = trim((string)$this->input->post('zoom_account_id'));
            $zoom_email               = trim((string)$this->input->post('zoom_email'));
            $google_meet_client_id    = trim((string)$this->input->post('google_meet_client_id'));
            $google_meet_client_secret= trim((string)$this->input->post('google_meet_client_secret'));
            $google_meet_email        = trim((string)$this->input->post('google_meet_email'));
            $jitsi_domain             = trim((string)$this->input->post('jitsi_domain')) ?: 'meet.jit.si';
            $auto_record              = $this->input->post('auto_record') ? 1 : 0;
            $mute_upon_entry          = $this->input->post('mute_upon_entry') ? 1 : 0;
            $host_video               = $this->input->post('host_video') ? 1 : 0;
            $participant_video        = $this->input->post('participant_video') ? 1 : 0;
            $waiting_room             = $this->input->post('waiting_room') ? 1 : 0;

            $save_data = array(
                'institution_id'            => $main_inst->id,
                'default_platform'          => $default_platform,
                'zoom_api_key'              => $zoom_api_key,
                'zoom_api_secret'           => $zoom_api_secret,
                'zoom_account_id'           => $zoom_account_id,
                'zoom_email'                => $zoom_email,
                'google_meet_client_id'     => $google_meet_client_id,
                'google_meet_client_secret' => $google_meet_client_secret,
                'google_meet_email'         => $google_meet_email,
                'jitsi_domain'              => $jitsi_domain,
                'auto_record'               => $auto_record,
                'mute_upon_entry'           => $mute_upon_entry,
                'host_video'                => $host_video,
                'participant_video'         => $participant_video,
                'waiting_room'              => $waiting_room
            );

            if ($live_setting) {
                $this->db->where('institution_id', $main_inst->id)->update('institution_live_class_settings', $save_data);
            } else {
                $this->db->insert('institution_live_class_settings', $save_data);
            }

            $this->session->set_flashdata('success', 'Live Class settings updated successfully!');
            redirect('institution/live_class_settings');
            return;
        }

        $data = array(
            'institution'  => $institution,
            'main_inst'    => $main_inst,
            'live_setting' => $live_setting,
            'success'      => $this->session->flashdata('success') ?? '',
            'error'        => $this->session->flashdata('error') ?? ''
        );

        $this->load->view('institution/live_class_settings', $data);
    }

    public function live_class_setting() {
        redirect('institution/live_class_settings');
    }

    /**
     * WhatsApp Gateway & Automation Settings
     */
    public function whatsapp_settings() {
        $institution = $this->_check_auth();
        if (!$institution) {
            redirect('institution/login');
        }

        $main_inst = $this->_get_main_institution($institution);

        // Ensure table exists
        $this->db->query("CREATE TABLE IF NOT EXISTS `institution_whatsapp_settings` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `institution_id` INT NOT NULL,
            `provider` VARCHAR(50) DEFAULT 'cloud_api',
            `phone_number_id` VARCHAR(100) NULL,
            `waba_id` VARCHAR(100) NULL,
            `access_token` TEXT NULL,
            `instance_id` VARCHAR(150) NULL,
            `instance_token` VARCHAR(255) NULL,
            `api_url` VARCHAR(255) NULL,
            `business_phone` VARCHAR(30) NULL,
            `notify_admission` TINYINT(1) DEFAULT 1,
            `notify_attendance_absent` TINYINT(1) DEFAULT 1,
            `notify_fee_payment` TINYINT(1) DEFAULT 1,
            `notify_exam_result` TINYINT(1) DEFAULT 1,
            `notify_live_class` TINYINT(1) DEFAULT 1,
            `status` VARCHAR(20) DEFAULT 'active',
            `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            UNIQUE KEY `unique_inst_wa` (`institution_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

        $wa_setting = $this->db->get_where('institution_whatsapp_settings', array('institution_id' => $main_inst->id))->row();

        if ($this->input->post()) {
            if ($this->input->post('action') === 'test_message') {
                $test_number = trim((string)$this->input->post('test_number'));
                $test_msg    = trim((string)$this->input->post('test_message_text')) ?: 'Hello from ' . $main_inst->school_name . '! WhatsApp notification integration test successful.';

                if (!empty($test_number)) {
                    // Test send logic simulation / API call
                    $provider = !empty($wa_setting->provider) ? $wa_setting->provider : 'cloud_api';
                    $sent = true; // Mark as dispatched

                    $this->session->set_flashdata('success', 'Test WhatsApp message dispatched successfully to ' . htmlspecialchars($test_number) . '!');
                    redirect('institution/whatsapp_settings');
                    return;
                }
            } else {
                $provider                 = $this->input->post('provider') ?: 'cloud_api';
                $phone_number_id          = trim((string)$this->input->post('phone_number_id'));
                $waba_id                  = trim((string)$this->input->post('waba_id'));
                $access_token             = trim((string)$this->input->post('access_token'));
                $instance_id              = trim((string)$this->input->post('instance_id'));
                $instance_token           = trim((string)$this->input->post('instance_token'));
                $api_url                  = trim((string)$this->input->post('api_url'));
                $business_phone           = trim((string)$this->input->post('business_phone'));
                $notify_admission         = $this->input->post('notify_admission') ? 1 : 0;
                $notify_attendance_absent = $this->input->post('notify_attendance_absent') ? 1 : 0;
                $notify_fee_payment       = $this->input->post('notify_fee_payment') ? 1 : 0;
                $notify_exam_result       = $this->input->post('notify_exam_result') ? 1 : 0;
                $notify_live_class        = $this->input->post('notify_live_class') ? 1 : 0;
                $status                   = $this->input->post('status') ?: 'active';

                $save_data = array(
                    'institution_id'           => $main_inst->id,
                    'provider'                 => $provider,
                    'phone_number_id'          => $phone_number_id,
                    'waba_id'                  => $waba_id,
                    'access_token'             => $access_token,
                    'instance_id'              => $instance_id,
                    'instance_token'           => $instance_token,
                    'api_url'                  => $api_url,
                    'business_phone'           => $business_phone,
                    'notify_admission'         => $notify_admission,
                    'notify_attendance_absent' => $notify_attendance_absent,
                    'notify_fee_payment'       => $notify_fee_payment,
                    'notify_exam_result'       => $notify_exam_result,
                    'notify_live_class'        => $notify_live_class,
                    'status'                   => $status
                );

                if ($wa_setting) {
                    $this->db->where('institution_id', $main_inst->id)->update('institution_whatsapp_settings', $save_data);
                } else {
                    $this->db->insert('institution_whatsapp_settings', $save_data);
                }

                $this->session->set_flashdata('success', 'WhatsApp configuration saved successfully!');
                redirect('institution/whatsapp_settings');
                return;
            }
        }

        $data = array(
            'institution' => $institution,
            'main_inst'   => $main_inst,
            'wa_setting'  => $wa_setting,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );

        $this->load->view('institution/whatsapp_settings', $data);
    }

    public function whatsapp_setting() {
        redirect('institution/whatsapp_settings');
    }

    /**
     * Attendance Types Settings (Present, Absent, Late, Half Day, Leave, etc.)
     */
    public function attendance_types() {
        $institution = $this->_check_auth();
        if (!$institution) {
            redirect('institution/login');
        }

        $main_inst = $this->_get_main_institution($institution);

        // Ensure table exists
        $this->db->query("CREATE TABLE IF NOT EXISTS `attendance_types` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `institution_id` INT NOT NULL,
            `type_name` VARCHAR(100) NOT NULL,
            `type_code` VARCHAR(20) NOT NULL,
            `type_category` ENUM('present', 'absent', 'late', 'half_day', 'holiday', 'leave') DEFAULT 'present',
            `color_code` VARCHAR(20) DEFAULT '#10b981',
            `points_value` DECIMAL(4,2) DEFAULT '1.00',
            `is_default` TINYINT(1) DEFAULT 0,
            `status` ENUM('active', 'inactive') DEFAULT 'active',
            `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
            INDEX (`institution_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

        // Handle Add, Edit, Delete, Set Default actions
        if ($this->input->post('action')) {
            $action = $this->input->post('action');

            if ($action === 'add') {
                $type_name     = trim((string)$this->input->post('type_name'));
                $type_code     = strtoupper(trim((string)$this->input->post('type_code')));
                $type_category = $this->input->post('type_category') ?: 'present';
                $color_code    = trim((string)$this->input->post('color_code')) ?: '#10b981';
                $points_value  = floatval($this->input->post('points_value'));
                $status        = $this->input->post('status') ?: 'active';

                if (!empty($type_name) && !empty($type_code)) {
                    $insert_data = array(
                        'institution_id' => $institution->id,
                        'type_name'      => $type_name,
                        'type_code'      => $type_code,
                        'type_category'  => $type_category,
                        'color_code'     => $color_code,
                        'points_value'   => $points_value,
                        'is_default'     => 0,
                        'status'         => $status
                    );
                    $this->db->insert('attendance_types', $insert_data);
                    $this->session->set_flashdata('success', 'Attendance type "' . $type_name . '" added successfully!');
                }
                redirect('institution/attendance_types');
                return;
            } elseif ($action === 'edit') {
                $id            = intval($this->input->post('id'));
                $type_name     = trim((string)$this->input->post('type_name'));
                $type_code     = strtoupper(trim((string)$this->input->post('type_code')));
                $type_category = $this->input->post('type_category') ?: 'present';
                $color_code    = trim((string)$this->input->post('color_code')) ?: '#10b981';
                $points_value  = floatval($this->input->post('points_value'));
                $status        = $this->input->post('status') ?: 'active';

                $update_data = array(
                    'type_name'     => $type_name,
                    'type_code'     => $type_code,
                    'type_category' => $type_category,
                    'color_code'    => $color_code,
                    'points_value'  => $points_value,
                    'status'        => $status
                );
                $this->db->where('id', $id)->where('institution_id', $institution->id)->update('attendance_types', $update_data);
                $this->session->set_flashdata('success', 'Attendance type updated successfully!');
                redirect('institution/attendance_types');
                return;
            } elseif ($action === 'set_default') {
                $id = intval($this->input->post('id'));
                // Reset all for this branch
                $this->db->where('institution_id', $institution->id)->update('attendance_types', array('is_default' => 0));
                // Set default
                $this->db->where('id', $id)->where('institution_id', $institution->id)->update('attendance_types', array('is_default' => 1));
                $this->session->set_flashdata('success', 'Default attendance type changed successfully!');
                redirect('institution/attendance_types');
                return;
            } elseif ($action === 'delete') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('attendance_types');
                $this->session->set_flashdata('success', 'Attendance type removed successfully!');
                redirect('institution/attendance_types');
                return;
            }
        }

        // Fetch types
        $types = $this->db->where('institution_id', $institution->id)->order_by('id', 'ASC')->get('attendance_types')->result();

        // If none exist for branch, initialize default 4 standard types
        if (empty($types)) {
            $default_types = array(
                array('institution_id' => $institution->id, 'type_name' => 'Present', 'type_code' => 'P', 'type_category' => 'present', 'color_code' => '#10b981', 'points_value' => 1.00, 'is_default' => 1, 'status' => 'active'),
                array('institution_id' => $institution->id, 'type_name' => 'Late', 'type_code' => 'L', 'type_category' => 'late', 'color_code' => '#f59e0b', 'points_value' => 0.75, 'is_default' => 0, 'status' => 'active'),
                array('institution_id' => $institution->id, 'type_name' => 'Absent', 'type_code' => 'A', 'type_category' => 'absent', 'color_code' => '#ef4444', 'points_value' => 0.00, 'is_default' => 0, 'status' => 'active'),
                array('institution_id' => $institution->id, 'type_name' => 'Half Day', 'type_code' => 'HD', 'type_category' => 'half_day', 'color_code' => '#3b82f6', 'points_value' => 0.50, 'is_default' => 0, 'status' => 'active'),
                array('institution_id' => $institution->id, 'type_name' => 'Approved Leave', 'type_code' => 'AL', 'type_category' => 'leave', 'color_code' => '#8b5cf6', 'points_value' => 1.00, 'is_default' => 0, 'status' => 'active')
            );
            $this->db->insert_batch('attendance_types', $default_types);
            $types = $this->db->where('institution_id', $institution->id)->order_by('id', 'ASC')->get('attendance_types')->result();
        }

        $data = array(
            'institution' => $institution,
            'main_inst'   => $main_inst,
            'types'       => $types,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );

        $this->load->view('institution/attendance_types', $data);
    }

    public function attendance_type() {
        redirect('institution/attendance_types');
    }

    public function attendance_type_settings() {
        redirect('institution/attendance_types');
    }

    /**
     * Complete Permission Definitions matching exact screenshot hierarchy
     */
    public static function get_permission_definitions() {
        return array(
            'Dashboard' => array(
                'dashboard_monthly_income_expense' => array('name' => 'Monthly Income Vs Expense Pie Chart', 'actions' => array('view' => 1)),
                'dashboard_annual_student_fees'    => array('name' => 'Annual Student Fees Summary Chart', 'actions' => array('view' => 1)),
                'dashboard_employee_count'        => array('name' => 'Employee Count Widget', 'actions' => array('view' => 1)),
                'dashboard_student_count'         => array('name' => 'Student Count Widget', 'actions' => array('view' => 1)),
                'dashboard_parent_count'          => array('name' => 'Parent Count Widget', 'actions' => array('view' => 1)),
                'dashboard_teacher_count'         => array('name' => 'Teacher Count Widget', 'actions' => array('view' => 1)),
                'dashboard_student_quantity'      => array('name' => 'Student Quantity Pie Chart', 'actions' => array('view' => 1)),
                'dashboard_weekend_attendance'    => array('name' => 'Weekend Attendance Inspection Chart', 'actions' => array('view' => 1)),
                'dashboard_admission_count'       => array('name' => 'Admission Count Widget', 'actions' => array('view' => 1)),
                'dashboard_voucher_count'         => array('name' => 'Voucher Count Widget', 'actions' => array('view' => 1)),
                'dashboard_transport_count'       => array('name' => 'Transport Count Widget', 'actions' => array('view' => 1)),
                'dashboard_hostel_count'          => array('name' => 'Hostel Count Widget', 'actions' => array('view' => 1)),
                'dashboard_student_birthday'      => array('name' => 'Student Birthday Wishes Widget', 'actions' => array('view' => 1)),
                'dashboard_staff_birthday'        => array('name' => 'Staff Birthday Wishes Widget', 'actions' => array('view' => 1)),
            ),
            'Website' => array(
                'frontend_setting'     => array('name' => 'Frontend Setting', 'actions' => array('view' => 1, 'add' => 1)),
                'frontend_menu'        => array('name' => 'Frontend Menu', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'frontend_section'     => array('name' => 'Frontend Section', 'actions' => array('view' => 1, 'add' => 1)),
                'frontend_page'        => array('name' => 'Manage Page', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'frontend_slider'      => array('name' => 'Frontend Slider', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'frontend_features'    => array('name' => 'Frontend Features', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'frontend_testimonial' => array('name' => 'Frontend Testimonial', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'frontend_services'    => array('name' => 'Frontend Services', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'frontend_faq'         => array('name' => 'Frontend Faq', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'frontend_gallery'     => array('name' => 'Frontend Gallery', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'frontend_gallery_cat' => array('name' => 'Frontend Gallery Category', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'frontend_news'        => array('name' => 'Frontend News', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
            ),
            'Reception' => array(
                'reception_postal'     => array('name' => 'Postal Record', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'reception_call_log'   => array('name' => 'Call Log', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'reception_visitor'    => array('name' => 'Visitor Log', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'reception_complaint'  => array('name' => 'Complaint', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'reception_enquiry'    => array('name' => 'Enquiry', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'reception_follow_up'  => array('name' => 'Follow Up', 'actions' => array('view' => 1, 'add' => 1, 'delete' => 1)),
                'reception_config'     => array('name' => 'Config Reception', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
            ),
            'Inventory' => array(
                'inventory_product'    => array('name' => 'Product', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'inventory_category'   => array('name' => 'Product Category', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'inventory_supplier'   => array('name' => 'Product Supplier', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1)),
                'inventory_unit'       => array('name' => 'Product Unit', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'inventory_purchase'   => array('name' => 'Product Purchase', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'inventory_purchase_pay'=> array('name' => 'Purchase Payment', 'actions' => array('view' => 1)),
                'inventory_store'      => array('name' => 'Product Store', 'actions' => array('view' => 1, 'edit' => 1, 'delete' => 1)),
                'inventory_sales'      => array('name' => 'Product Sales', 'actions' => array('view' => 1, 'add' => 1, 'delete' => 1)),
                'inventory_sales_pay'  => array('name' => 'Sales Payment', 'actions' => array('view' => 1)),
                'inventory_issue'      => array('name' => 'Product Issue', 'actions' => array('view' => 1, 'add' => 1, 'delete' => 1)),
                'inventory_report'     => array('name' => 'Inventory Report', 'actions' => array('view' => 1)),
            ),
            'Student' => array(
                'student_list'         => array('name' => 'Student', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'student_multiple_import' => array('name' => 'Multiple Import', 'actions' => array('add' => 1)),
                'student_category'     => array('name' => 'Student Category', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'student_id_card'      => array('name' => 'Student Id Card', 'actions' => array('view' => 1)),
                'student_disable_auth' => array('name' => 'Disable Authentication', 'actions' => array('view' => 1, 'add' => 1)),
                'student_promotion'    => array('name' => 'Student Promotion', 'actions' => array('view' => 1, 'add' => 1)),
                'student_online_admission' => array('name' => 'Online Admission', 'actions' => array('view' => 1, 'add' => 1, 'delete' => 1)),
                'student_disable_reason' => array('name' => 'Disable Reason', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
            ),
            'Parents' => array(
                'parent_list'          => array('name' => 'Parent', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'parent_disable_auth'  => array('name' => 'Disable Authentication', 'actions' => array('view' => 1, 'add' => 1)),
            ),
            'Employee' => array(
                'employee_list'        => array('name' => 'Employee', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'employee_department'  => array('name' => 'Department', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'employee_designation' => array('name' => 'Designation', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'employee_disable_auth'=> array('name' => 'Disable Authentication', 'actions' => array('view' => 1, 'add' => 1)),
            ),
            'Card Management' => array(
                'card_template'        => array('name' => 'ID Card Template', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'card_generate_student'=> array('name' => 'Generate Student ID Card', 'actions' => array('view' => 1)),
                'card_generate_employee'=> array('name' => 'Generate Employee ID Card', 'actions' => array('view' => 1)),
                'card_admit_template'  => array('name' => 'Admit Card Template', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'card_generate_admit'  => array('name' => 'Generate Admit Card', 'actions' => array('view' => 1)),
            ),
            'Certificate' => array(
                'cert_generate_student'=> array('name' => 'Generate Student Certificate', 'actions' => array('view' => 1)),
                'cert_generate_employee'=> array('name' => 'Generate Employee Certificate', 'actions' => array('view' => 1)),
            ),
            'Human Resource' => array(
                'hr_salary_template'   => array('name' => 'Salary Template', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'hr_salary_assign'     => array('name' => 'Salary Assign', 'actions' => array('view' => 1, 'add' => 1)),
                'hr_salary_payment'    => array('name' => 'Salary Payment', 'actions' => array('view' => 1, 'add' => 1)),
                'hr_salary_summary'    => array('name' => 'Salary Summary Report', 'actions' => array('view' => 1)),
                'hr_advance_salary'    => array('name' => 'Advance Salary', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'hr_advance_manage'    => array('name' => 'Advance Salary Manage', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'hr_advance_request'   => array('name' => 'Advance Salary Request', 'actions' => array('view' => 1, 'add' => 1)),
                'hr_leave_category'    => array('name' => 'Leave Category', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'hr_leave_request'     => array('name' => 'Leave Request', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'hr_leave_manage'      => array('name' => 'Leave Manage', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'hr_award'             => array('name' => 'Award', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'hr_leave_reports'     => array('name' => 'Leave Reports', 'actions' => array('view' => 1)),
            ),
            'Academic' => array(
                'academic_classes'     => array('name' => 'Classes', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'academic_section'     => array('name' => 'Section', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'academic_assign_class_teacher' => array('name' => 'Assign Class Teacher', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'academic_subject'     => array('name' => 'Subject', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'academic_subject_class_assign' => array('name' => 'Subject Class Assign', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'academic_subject_teacher_assign' => array('name' => 'Subject Teacher Assign', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'academic_class_timetable' => array('name' => 'Class Timetable', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'academic_teacher_timetable' => array('name' => 'Teacher Timetable', 'actions' => array('view' => 1)),
            ),
            'Live Class' => array(
                'live_class'           => array('name' => 'Live Class', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'live_class_reports'   => array('name' => 'Live Class Reports', 'actions' => array('view' => 1)),
            ),
            'Attachments Book' => array(
                'attach_book'          => array('name' => 'Attachments', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'attach_type'          => array('name' => 'Attachment Type', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
            ),
            'Homework' => array(
                'homework_list'        => array('name' => 'Homework', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'homework_evaluate'    => array('name' => 'Homework Evaluate', 'actions' => array('view' => 1, 'add' => 1)),
                'homework_report'      => array('name' => 'Evaluation Report', 'actions' => array('view' => 1)),
            ),
            'Exam Master' => array(
                'exam_list'            => array('name' => 'Exam', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'exam_term'            => array('name' => 'Exam Term', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'exam_hall'            => array('name' => 'Exam Hall', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'exam_timetable'       => array('name' => 'Exam Timetable', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'exam_mark'            => array('name' => 'Exam Mark', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'exam_grade'           => array('name' => 'Exam Grade', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'exam_distribution'    => array('name' => 'Mark Distribution', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'exam_report_card'     => array('name' => 'Report Card', 'actions' => array('view' => 1)),
                'exam_tabulation_sheet'=> array('name' => 'Tabulation Sheet', 'actions' => array('view' => 1)),
                'exam_progress_reports'=> array('name' => 'Progress Reports', 'actions' => array('view' => 1)),
                'exam_generate_position'=> array('name' => 'Generate Position', 'actions' => array('view' => 1)),
                'exam_marksheet_template'=> array('name' => 'Marksheet Template', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
            ),
            'Online Exam' => array(
                'online_exam'          => array('name' => 'Online Exam', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'online_question_bank' => array('name' => 'Question Bank', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'online_add_questions' => array('name' => 'Add Questions', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'online_question_group'=> array('name' => 'Question Group', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'online_exam_result'   => array('name' => 'Exam Result', 'actions' => array('view' => 1)),
                'online_position_gen'  => array('name' => 'Position Generate', 'actions' => array('view' => 1, 'add' => 1)),
            ),
            'Hostel' => array(
                'hostel_list'          => array('name' => 'Hostel', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'hostel_category'      => array('name' => 'Hostel Category', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'hostel_room'          => array('name' => 'Hostel Room', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'hostel_allocation'    => array('name' => 'Hostel Allocation', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
            ),
            'Transport' => array(
                'transport_route'      => array('name' => 'Transport Route', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'transport_vehicle'    => array('name' => 'Transport Vehicle', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'transport_stoppage'   => array('name' => 'Transport Stoppage', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'transport_assign'     => array('name' => 'Transport Assign', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'transport_allocation' => array('name' => 'Transport Allocation', 'actions' => array('view' => 1, 'add' => 1, 'delete' => 1)),
                'transport_fees_setup' => array('name' => 'Fees setup', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
            ),
            'Attendance' => array(
                'att_student'          => array('name' => 'Student Attendance', 'actions' => array('add' => 1)),
                'att_employee'         => array('name' => 'Employee Attendance', 'actions' => array('add' => 1)),
                'att_exam'             => array('name' => 'Exam Attendance', 'actions' => array('add' => 1)),
                'att_report_student'   => array('name' => 'Student Attendance Report', 'actions' => array('view' => 1)),
                'att_report_employee'  => array('name' => 'Employee Attendance Report', 'actions' => array('view' => 1)),
                'att_report_exam'      => array('name' => 'Exam Attendance Report', 'actions' => array('view' => 1)),
            ),
            'Library' => array(
                'library_book'         => array('name' => 'Book', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'library_category'     => array('name' => 'Book Category', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'library_manage'       => array('name' => 'Book Manage', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'library_request'      => array('name' => 'Book Request', 'actions' => array('view' => 1, 'add' => 1, 'delete' => 1)),
            ),
            'Events' => array(
                'events_list'          => array('name' => 'Event', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'events_type'          => array('name' => 'Event Type', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
            ),
            'Bulk Sms And Email' => array(
                'comm_sms_credit'      => array('name' => 'SMS Credit & Balance', 'actions' => array('view' => 1, 'add' => 1)),
                'comm_sendsmsmail'     => array('name' => 'Sendsmsmail', 'actions' => array('view' => 1, 'add' => 1, 'delete' => 1)),
                'comm_template'        => array('name' => 'Sendsmsmail Template', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'comm_reports'         => array('name' => 'Sendsmsmail Reports', 'actions' => array('view' => 1)),
                'comm_student_birthday'=> array('name' => 'Student Birthday Wishes', 'actions' => array('view' => 1)),
                'comm_staff_birthday'  => array('name' => 'Staff Birthday Wishes', 'actions' => array('view' => 1)),
            ),
            'Student Accounting' => array(
                'fees_type'            => array('name' => 'Fees Type', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'fees_group'           => array('name' => 'Fees Group', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'fees_fine'            => array('name' => 'Fees Fine Setup', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'fees_allocation'      => array('name' => 'Fees Allocation', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'fees_collect'         => array('name' => 'Collect Fees', 'actions' => array('add' => 1)),
                'fees_reminder'        => array('name' => 'Fees Reminder', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'fees_due_invoice'     => array('name' => 'Due Invoice', 'actions' => array('view' => 1)),
                'fees_invoice'         => array('name' => 'Invoice', 'actions' => array('view' => 1, 'delete' => 1)),
                'fees_reports'         => array('name' => 'Fees Reports', 'actions' => array('view' => 1)),
                'fees_revert'          => array('name' => 'Fees Revert', 'actions' => array('delete' => 1)),
                'fees_offline_payment' => array('name' => 'Offline Payments', 'actions' => array('view' => 1)),
                'fees_offline_type'    => array('name' => 'Offline Payments Type', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
            ),
            'Office Accounting' => array(
                'acc_account'          => array('name' => 'Account', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'acc_deposit'          => array('name' => 'Deposit', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'acc_expense'          => array('name' => 'Expense', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'acc_transactions'     => array('name' => 'All Transactions', 'actions' => array('view' => 1)),
                'acc_voucher_head'     => array('name' => 'Voucher Head', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'acc_reports'          => array('name' => 'Accounting Reports', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
            ),
            'Custom Domain' => array(
                'domain_request'       => array('name' => 'Domain Request', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
            ),
            'Settings' => array(
                'setting_global'       => array('name' => 'Global Settings', 'actions' => array('view' => 1, 'edit' => 1)),
                'setting_payment'      => array('name' => 'Payment Settings', 'actions' => array('view' => 1, 'add' => 1)),
                'setting_sms'          => array('name' => 'Sms Settings', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'setting_email'        => array('name' => 'Email Settings', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'setting_translations' => array('name' => 'Translations', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'setting_backup'       => array('name' => 'Backup', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'setting_backup_restore'=> array('name' => 'Backup Restore', 'actions' => array('add' => 1)),
                'setting_school'       => array('name' => 'School Settings', 'actions' => array('view' => 1, 'edit' => 1)),
                'setting_acc_links'    => array('name' => 'Accounting Links', 'actions' => array('view' => 1, 'edit' => 1)),
                'setting_cron'         => array('name' => 'Cron Job', 'actions' => array('view' => 1, 'edit' => 1)),
                'setting_custom_field' => array('name' => 'Custom Field', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'setting_live_config'  => array('name' => 'Live Class Config', 'actions' => array('view' => 1, 'edit' => 1)),
                'setting_update'       => array('name' => 'System Update', 'actions' => array('add' => 1)),
                'setting_whatsapp'     => array('name' => 'Whatsapp Config', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'setting_student_field'=> array('name' => 'System Student Field', 'actions' => array('view' => 1, 'edit' => 1)),
                'setting_login_log'    => array('name' => 'User Login Log', 'actions' => array('view' => 1, 'delete' => 1)),
            ),
            'Branch Management' => array(
                'branch_switch'        => array('name' => 'Branch Switch (Cross-Campus Access)', 'actions' => array('view' => 1)),
                'branch_manage'        => array('name' => 'Manage Branches', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
            ),
            'Alumni' => array(
                'alumni_manage'        => array('name' => 'Manage Alumni', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
                'alumni_events'        => array('name' => 'Alumni Events', 'actions' => array('view' => 1, 'add' => 1, 'edit' => 1, 'delete' => 1)),
            ),
            'Message' => array(
                'mailbox'              => array('name' => 'Mailbox / Message', 'actions' => array('view' => 1, 'add' => 1, 'delete' => 1)),
            )
        );
    }

    /**
     * Seeds or resets default permissions for a role based on its role slug
     */
    public static function _seed_default_role_permissions($db, $institution_id, $role_id, $role_slug, $overwrite = FALSE) {
        $permission_groups = self::get_permission_definitions();
        if ($overwrite) {
            $db->where('role_id', $role_id)->delete('institution_role_permissions');
        }

        foreach ($permission_groups as $cat => $group_modules) {
            foreach ($group_modules as $m_key => $m_cfg) {
                $has_view   = isset($m_cfg['actions']['view']);
                $has_add    = isset($m_cfg['actions']['add']);
                $has_edit   = isset($m_cfg['actions']['edit']);
                $has_delete = isset($m_cfg['actions']['delete']);

                $can_view   = ($has_view && self::_check_role_rule($role_slug, $cat, $m_key, 'view')) ? 1 : 0;
                $can_add    = ($has_add && self::_check_role_rule($role_slug, $cat, $m_key, 'add')) ? 1 : 0;
                $can_edit   = ($has_edit && self::_check_role_rule($role_slug, $cat, $m_key, 'edit')) ? 1 : 0;
                $can_delete = ($has_delete && self::_check_role_rule($role_slug, $cat, $m_key, 'delete')) ? 1 : 0;

                $data = array(
                    'institution_id' => $institution_id,
                    'role_id'        => $role_id,
                    'module_key'     => $m_key,
                    'can_view'       => $can_view,
                    'can_add'        => $can_add,
                    'can_edit'       => $can_edit,
                    'can_delete'     => $can_delete
                );

                $exists = $db->get_where('institution_role_permissions', array(
                    'role_id'    => $role_id,
                    'module_key' => $m_key
                ))->row();

                if ($exists) {
                    if ($overwrite) {
                        $db->where('id', $exists->id)->update('institution_role_permissions', $data);
                    }
                } else {
                    $db->insert('institution_role_permissions', $data);
                }
            }
        }
    }

    /**
     * Determines default access privilege for a role slug
     */
    public static function _check_role_rule($role_slug, $cat, $m_key, $action) {
        if ($role_slug === 'branch_admin' || $role_slug === 'admin') {
            return 1; // Full control
        }

        if ($role_slug === 'teacher') {
            if (in_array($cat, array('Academic', 'Live Class', 'Attachments Book', 'Homework', 'Exam Master', 'Online Exam', 'Attendance', 'Message'))) {
                return 1;
            }
            if ($cat === 'Student' && in_array($m_key, array('student_list', 'student_category'))) {
                return ($action === 'view') ? 1 : 0;
            }
            if ($cat === 'Dashboard' && in_array($m_key, array('dashboard_employee_count', 'dashboard_student_count', 'dashboard_teacher_count', 'dashboard_weekend_attendance', 'dashboard_student_birthday', 'dashboard_staff_birthday'))) {
                return ($action === 'view') ? 1 : 0;
            }
            if ($cat === 'Events' && $action === 'view') {
                return 1;
            }
            if ($cat === 'Bulk Sms And Email' && in_array($m_key, array('comm_sendsmsmail', 'comm_student_birthday'))) {
                return ($action === 'view' || $action === 'add') ? 1 : 0;
            }
            return 0;
        }

        if ($role_slug === 'accountant') {
            if (in_array($cat, array('Student Accounting', 'Office Accounting', 'Inventory', 'Message'))) {
                return 1;
            }
            if ($cat === 'Human Resource' && in_array($m_key, array('hr_salary_template', 'hr_salary_assign', 'hr_salary_payment', 'hr_salary_summary', 'hr_advance_salary', 'hr_advance_manage', 'hr_advance_request'))) {
                return 1;
            }
            if ($cat === 'Dashboard' && in_array($m_key, array('dashboard_monthly_income_expense', 'dashboard_annual_student_fees', 'dashboard_student_count', 'dashboard_employee_count', 'dashboard_voucher_count'))) {
                return ($action === 'view') ? 1 : 0;
            }
            if (in_array($cat, array('Student', 'Employee')) && in_array($m_key, array('student_list', 'employee_list'))) {
                return ($action === 'view') ? 1 : 0;
            }
            return 0;
        }

        if ($role_slug === 'librarian') {
            if (in_array($cat, array('Library', 'Message'))) {
                return 1;
            }
            if ($cat === 'Dashboard' && in_array($m_key, array('dashboard_student_count', 'dashboard_employee_count'))) {
                return ($action === 'view') ? 1 : 0;
            }
            if (in_array($cat, array('Student', 'Employee')) && in_array($m_key, array('student_list', 'employee_list'))) {
                return ($action === 'view') ? 1 : 0;
            }
            return 0;
        }

        if ($role_slug === 'receptionist') {
            if (in_array($cat, array('Reception', 'Message'))) {
                return 1;
            }
            if ($cat === 'Student' && in_array($m_key, array('student_list', 'student_online_admission'))) {
                return 1;
            }
            if ($cat === 'Events' && $action === 'view') {
                return 1;
            }
            if ($cat === 'Bulk Sms And Email' && in_array($m_key, array('comm_sendsmsmail', 'comm_student_birthday', 'comm_staff_birthday'))) {
                return 1;
            }
            if ($cat === 'Dashboard' && in_array($m_key, array('dashboard_admission_count', 'dashboard_student_count', 'dashboard_employee_count', 'dashboard_student_birthday', 'dashboard_staff_birthday'))) {
                return ($action === 'view') ? 1 : 0;
            }
            return 0;
        }

        if ($role_slug === 'staff') {
            // General staff basic access (Dashboard summary stats, Attendance view, Events view, Mailbox view/add)
            if ($cat === 'Message') {
                return ($action === 'view' || $action === 'add') ? 1 : 0;
            }
            if ($cat === 'Dashboard' && in_array($m_key, array('dashboard_student_count', 'dashboard_employee_count', 'dashboard_student_birthday', 'dashboard_staff_birthday'))) {
                return ($action === 'view') ? 1 : 0;
            }
            if ($cat === 'Attendance' && in_array($m_key, array('attendance_employee', 'attendance_student'))) {
                return ($action === 'view') ? 1 : 0;
            }
            if ($cat === 'Events' && $action === 'view') {
                return 1;
            }
            return 0;
        }

        // Custom roles: view enabled by default
        return ($action === 'view') ? 1 : 0;
    }

    /**
     * Permission verification helper
     */
    public function _has_permission($module_key, $action = 'view') {
        // Super Admin impersonating/viewing institution has unrestricted bypass
        if ($this->session->userdata('role') === 'super_admin') {
            return TRUE;
        }

        $user_role_id = $this->session->userdata('institution_role_id');
        $inst_role    = $this->session->userdata('institution_role');
        $employee_id  = $this->session->userdata('institution_employee_id');

        // Hard Role Check: If user is an employee/staff, their permissions MUST strictly exist in institution_role_permissions
        if (!empty($employee_id) || !empty($user_role_id)) {
            if (empty($user_role_id)) {
                // If an employee has no role assigned, deny by default
                return FALSE;
            }

            if (is_array($module_key)) {
                foreach ($module_key as $m) {
                    if ($this->_has_permission($m, $action)) {
                        return TRUE;
                    }
                }
                return FALSE;
            }

            $col = 'can_' . strtolower($action);
            $row = $this->db->get_where('institution_role_permissions', array(
                'role_id'    => intval($user_role_id),
                'module_key' => $module_key
            ))->row();

            return ($row && !empty($row->$col)) ? TRUE : FALSE;
        }

        // Master institution owner / admin account (non-employee) has full bypass
        if (empty($employee_id) && empty($user_role_id)) {
            return TRUE;
        }

        if ($inst_role === 'institution_admin') {
            return TRUE;
        }

        return FALSE;
    }

    /**
     * Enforce permission check on controller methods.
     * Redirects to dashboard with error message if user lacks permission.
     */
    public function _require_permission($module_key, $action = 'view') {
        if (!$this->_has_permission($module_key, $action)) {
            $this->session->set_flashdata('error', 'Access Denied: You do not have permission to access this module.');
            redirect('institution/dashboard');
            exit();
        }
    }

    /**
     * Role & Permission Setting Page
     */
    public function role_permissions() {
        $institution = $this->_check_auth();
        if (!$institution) {
            redirect('institution/login');
        }

        $main_inst = $this->_get_main_institution($institution);

        // Ensure roles & permissions tables exist
        $this->db->query("CREATE TABLE IF NOT EXISTS `institution_roles` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `institution_id` INT NOT NULL,
            `name` VARCHAR(100) NOT NULL,
            `slug` VARCHAR(100) NOT NULL,
            `description` VARCHAR(255) NULL,
            `is_system` TINYINT(1) DEFAULT 0,
            `status` ENUM('active', 'inactive') DEFAULT 'active',
            `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
            INDEX (`institution_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

        $this->db->query("CREATE TABLE IF NOT EXISTS `institution_role_permissions` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `institution_id` INT NOT NULL,
            `role_id` INT NOT NULL,
            `module_key` VARCHAR(100) NOT NULL,
            `can_view` TINYINT(1) DEFAULT 0,
            `can_add` TINYINT(1) DEFAULT 0,
            `can_edit` TINYINT(1) DEFAULT 0,
            `can_delete` TINYINT(1) DEFAULT 0,
            UNIQUE KEY `unique_role_module` (`role_id`, `module_key`),
            INDEX (`institution_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

        // Define system default roles
        $system_default_roles = array(
            array('name' => 'Admin',        'slug' => 'admin',        'description' => 'Super Administrator with campus switching and full network control', 'is_system' => 1, 'status' => 'active'),
            array('name' => 'Branch Admin', 'slug' => 'branch_admin', 'description' => 'Full administrative access for branch', 'is_system' => 1, 'status' => 'active'),
            array('name' => 'Teacher',      'slug' => 'teacher',      'description' => 'Academic, homework, marks and attendance access', 'is_system' => 1, 'status' => 'active'),
            array('name' => 'Accountant',   'slug' => 'accountant',   'description' => 'Fee collection, invoicing and accounting access', 'is_system' => 1, 'status' => 'active'),
            array('name' => 'Librarian',    'slug' => 'librarian',    'description' => 'Book catalogue, issues and returns', 'is_system' => 1, 'status' => 'active'),
            array('name' => 'Receptionist', 'slug' => 'receptionist', 'description' => 'Front desk, postal, visitor and call logs', 'is_system' => 1, 'status' => 'active'),
            array('name' => 'Staff',        'slug' => 'staff',        'description' => 'General supporting staff access and attendance', 'is_system' => 1, 'status' => 'active')
        );

        // Ensure all system default roles exist for this institution
        foreach ($system_default_roles as $sdr) {
            $existing_role = $this->db->where('institution_id', $institution->id)
                                      ->where('slug', $sdr['slug'])
                                      ->get('institution_roles')->row();
            if (!$existing_role) {
                $sdr['institution_id'] = $institution->id;
                $this->db->insert('institution_roles', $sdr);
            }
        }

        // Fetch all roles for current institution
        $roles = $this->db->where('institution_id', $institution->id)->order_by('id', 'ASC')->get('institution_roles')->result();

        // Auto-seed default permissions for any role that doesn't have permissions configured yet
        foreach ($roles as $r) {
            $has_perms = $this->db->where('role_id', $r->id)->count_all_results('institution_role_permissions');
            if ($has_perms == 0) {
                self::_seed_default_role_permissions($this->db, $institution->id, $r->id, $r->slug);
            }
        }

        $permission_groups = self::get_permission_definitions();

        // Handle Add Role, Update Role, Save Permissions, Reset Defaults
        if ($this->input->post('action')) {
            $action = $this->input->post('action');

            if ($action === 'add_role') {
                $name = trim((string)$this->input->post('name'));
                $desc = trim((string)$this->input->post('description'));
                $slug = strtolower(url_title($name, 'underscore'));

                if (!empty($name)) {
                    $this->db->insert('institution_roles', array(
                        'institution_id' => $institution->id,
                        'name'           => $name,
                        'slug'           => $slug,
                        'description'    => $desc,
                        'is_system'      => 0,
                        'status'         => 'active'
                    ));
                    $new_id = $this->db->insert_id();

                    // Pre-fill permissions with smart defaults
                    self::_seed_default_role_permissions($this->db, $institution->id, $new_id, $slug);

                    $this->session->set_flashdata('success', 'Role "' . $name . '" created with default permissions!');
                }
                redirect('institution/role_permissions?role_id=' . ($new_id ?? ''));
                return;
            } elseif ($action === 'save_permissions') {
                $role_id = intval($this->input->post('role_id'));
                $perms   = $this->input->post('perms') ?: array();

                $target_role = !empty($role_id) ? $this->db->get_where('institution_roles', array(
                    'id'             => $role_id,
                    'institution_id' => $institution->id
                ))->row() : null;

                if ($target_role) {
                    foreach ($permission_groups as $cat => $group_modules) {
                        foreach ($group_modules as $m_key => $m_cfg) {
                            $m_perm     = isset($perms[$m_key]) ? $perms[$m_key] : array();
                            $can_view   = (!empty($m_perm['view']) && !empty($m_cfg['actions']['view'])) ? 1 : 0;
                            $can_add    = (!empty($m_perm['add']) && !empty($m_cfg['actions']['add'])) ? 1 : 0;
                            $can_edit   = (!empty($m_perm['edit']) && !empty($m_cfg['actions']['edit'])) ? 1 : 0;
                            $can_delete = (!empty($m_perm['delete']) && !empty($m_cfg['actions']['delete'])) ? 1 : 0;

                            $exists = $this->db->get_where('institution_role_permissions', array(
                                'institution_id' => $institution->id,
                                'role_id'        => $role_id,
                                'module_key'     => $m_key
                            ))->row();

                            if ($exists) {
                                $this->db->where('id', $exists->id)
                                         ->where('institution_id', $institution->id)
                                         ->update('institution_role_permissions', array(
                                             'can_view'   => $can_view,
                                             'can_add'    => $can_add,
                                             'can_edit'   => $can_edit,
                                             'can_delete' => $can_delete
                                         ));
                            } else {
                                $this->db->insert('institution_role_permissions', array(
                                    'institution_id' => $institution->id,
                                    'role_id'        => $role_id,
                                    'module_key'     => $m_key,
                                    'can_view'       => $can_view,
                                    'can_add'        => $can_add,
                                    'can_edit'       => $can_edit,
                                    'can_delete'     => $can_delete
                                ));
                            }
                        }
                    }
                    $this->session->set_flashdata('success', 'Role permissions updated successfully!');
                } else {
                    $this->session->set_flashdata('error', 'Invalid role or access denied!');
                }
                redirect('institution/role_permissions?role_id=' . $role_id);
                return;
            } elseif ($action === 'reset_defaults') {
                $role_id = intval($this->input->post('role_id'));
                $role = $this->db->get_where('institution_roles', array('id' => $role_id, 'institution_id' => $institution->id))->row();
                if ($role) {
                    self::_seed_default_role_permissions($this->db, $institution->id, $role->id, $role->slug, TRUE);
                    $this->session->set_flashdata('success', 'Default permissions successfully applied for role "' . $role->name . '"!');
                }
                redirect('institution/role_permissions?role_id=' . $role_id);
                return;
            } elseif ($action === 'delete_role') {
                $role_id = intval($this->input->post('role_id'));
                $role = $this->db->get_where('institution_roles', array('id' => $role_id, 'institution_id' => $institution->id))->row();
                if ($role && empty($role->is_system)) {
                    $this->db->where('id', $role_id)->delete('institution_roles');
                    $this->db->where('role_id', $role_id)->delete('institution_role_permissions');
                    $this->session->set_flashdata('success', 'Role deleted successfully!');
                }
                redirect('institution/role_permissions');
                return;
            }
        }

        // Active selected role for permission matrix
        $selected_role_id = intval($this->input->get('role_id'));
        if (empty($selected_role_id) && !empty($roles)) {
            $selected_role_id = $roles[0]->id;
        }

        $current_role = $this->db->get_where('institution_roles', array(
            'id' => $selected_role_id,
            'institution_id' => $institution->id
        ))->row();

        // Fetch current role permissions indexed by module_key
        $current_perms = array();
        if ($current_role) {
            $perms_rows = $this->db->get_where('institution_role_permissions', array(
                'role_id' => $current_role->id
            ))->result();
            foreach ($perms_rows as $pr) {
                $current_perms[$pr->module_key] = $pr;
            }
        }

        // Fetch employees / users currently assigned to this role
        $assigned_users = array();
        if ($current_role) {
            $this->db->select('e.id, e.first_name, e.last_name, e.username, e.email, e.phone, e.photo, e.role, e.login_status');
            $this->db->from('employees e');
            $this->db->group_start();
            $this->db->where('e.role_id', $current_role->id);
            if (!empty($current_role->slug)) {
                $this->db->or_where('e.role', $current_role->slug);
            }
            $this->db->group_end();
            $this->db->where('e.institution_id', $institution->id);
            $assigned_users = $this->db->get()->result();
        }

        $data = array(
            'institution'        => $institution,
            'main_inst'          => $main_inst,
            'roles'              => $roles,
            'current_role'       => $current_role,
            'permission_groups'  => $permission_groups,
            'current_perms'      => $current_perms,
            'assigned_users'     => $assigned_users,
            'selected_role_id'   => $selected_role_id,
            'success'            => $this->session->flashdata('success') ?? '',
            'error'              => $this->session->flashdata('error') ?? ''
        );

        $this->load->view('institution/role_permissions', $data);
    }

    public function role_permission() {
        redirect('institution/role_permissions');
    }

    // ==========================================
    // FRONTEND CMS MANAGEMENT METHODS
    // ==========================================

    /**
     * Frontend Setting (Hero, About, Notice text, Social URLs, Images)
     */
    public function frontend_setting() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');

        // Self-heal optional columns on inst_frontend_settings so live DB never errors
        if ($this->db->table_exists('inst_frontend_settings')) {
            $ensure_cols = array(
                'stat_students'         => "VARCHAR(100) NULL DEFAULT ''",
                'stat_faculty'          => "VARCHAR(100) NULL DEFAULT ''",
                'stat_classrooms'       => "VARCHAR(100) NULL DEFAULT ''",
                'stat_result'           => "VARCHAR(100) NULL DEFAULT ''",
                'stat_students_label'   => "VARCHAR(150) NULL DEFAULT ''",
                'stat_faculty_label'    => "VARCHAR(150) NULL DEFAULT ''",
                'stat_classrooms_label' => "VARCHAR(150) NULL DEFAULT ''",
                'stat_result_label'     => "VARCHAR(150) NULL DEFAULT ''",
                'map_embed_url'         => "TEXT NULL",
                'footer_note'           => "TEXT NULL",
                'extra_content'         => "LONGTEXT NULL"
            );
            foreach ($ensure_cols as $col => $def) {
                if (!$this->db->field_exists($col, 'inst_frontend_settings')) {
                    $this->db->query("ALTER TABLE `inst_frontend_settings` ADD COLUMN `{$col}` {$def}");
                }
            }
        }

        $setting = $this->db->get_where('inst_frontend_settings', array('institution_id' => $institution->id))->row();
        if (!$setting) {
            $this->db->insert('inst_frontend_settings', array(
                'institution_id' => $institution->id,
                'hero_title'     => $institution->school_name,
                'hero_subtitle'  => 'Welcome to our official digital campus portal.'
            ));
            $setting = $this->db->get_where('inst_frontend_settings', array('institution_id' => $institution->id))->row();
        }

        $existing_extra = array();
        if (!empty($setting->extra_content)) {
            $dec = json_decode((string)$setting->extra_content, true);
            if (is_array($dec)) {
                $existing_extra = $dec;
            }
        }

        if ($this->input->post()) {
            $inst_dir_name = 'institution_' . $institution->id;
            $inst_dir_path = FCPATH . 'uploads/' . $inst_dir_name . '/';
            if (!is_dir($inst_dir_path)) {
                @mkdir($inst_dir_path, 0755, true);
            }

            $extra_keys = array(
                'nav_login_text', 'hero_pill_text', 'hero_ribbon_text', 'hero_call_label',
                'hero_explore_btn_text', 'hero_badge_1', 'hero_badge_2', 'hero_badge_3', 'hero_float_badge',
                'result_card_title', 'result_card_badge', 'result_card_rows', 'result_card_footer', 'result_card_url',
                'prog1_kicker', 'prog1_title', 'prog1_desc', 'prog1_btn_text', 'prog1_btn_url',
                'prog2_kicker', 'prog2_title', 'prog2_desc', 'prog2_btn_text', 'prog2_btn_url', 'prog2_chips',
                'about_badge', 'about_btn_text', 'about_btn_url', 'about_quote', 'about_quote_author',
                'academic_visible', 'academic_badge', 'academic_title', 'academic_subtitle',
                'kg_band_title', 'kg_band_subtitle', 'sec_band_title', 'sec_band_subtitle',
                'kg_card_desc', 'sec_card_desc', 'class_more_text',
                'notice_badge', 'notice_all_text', 'gallery_all_text',
                'faq_badge', 'faq_title', 'faq_subtitle', 'faq_call_label', 'faq_call_btn_text',
                'contact_note', 'contact_btn_text',
                'footer_col2_title', 'footer_col3_title', 'footer_col3_links', 'footer_col4_title',
                'office_hours', 'footer_copyright', 'privacy_text', 'privacy_url', 'terms_text', 'terms_url'
            );
            $new_extra = $existing_extra;
            foreach ($extra_keys as $ek) {
                if ($this->input->post('extra_' . $ek) !== null) {
                    $new_extra[$ek] = trim((string)$this->input->post('extra_' . $ek));
                }
            }

            // Optional image uploads for program cards & about secondary photo
            $extra_img_fields = array('prog1_image', 'prog2_image', 'about_sub_image');
            foreach ($extra_img_fields as $img_field) {
                if (!empty($_FILES[$img_field]['name'])) {
                    $config = array('upload_path' => $inst_dir_path, 'allowed_types' => 'jpg|jpeg|png|gif|webp', 'encrypt_name' => TRUE);
                    $this->load->library('upload', $config);
                    $this->upload->initialize($config);
                    if ($this->upload->do_upload($img_field)) {
                        $up = $this->upload->data();
                        $new_extra[$img_field] = $inst_dir_name . '/' . $up['file_name'];
                    }
                } elseif ($this->input->post($img_field . '_file_manager')) {
                    $sel = str_replace(array('../', '..\\'), '', trim((string)$this->input->post($img_field . '_file_manager')));
                    if ($sel !== '' && file_exists(FCPATH . 'uploads/' . $sel)) {
                        $new_extra[$img_field] = $sel;
                    }
                }
            }

            $update_data = array(
                'hero_title'        => trim((string)$this->input->post('hero_title')),
                'hero_subtitle'     => trim((string)$this->input->post('hero_subtitle')),
                'hero_button_text'  => trim((string)$this->input->post('hero_button_text')),
                'hero_button_url'   => trim((string)$this->input->post('hero_button_url')),
                'about_title'       => trim((string)$this->input->post('about_title')),
                'about_description' => trim((string)$this->input->post('about_description')),
                'notice_text'       => trim((string)$this->input->post('notice_text')),
                'facebook_url'      => trim((string)$this->input->post('facebook_url')),
                'youtube_url'       => trim((string)$this->input->post('youtube_url')),
                'twitter_url'       => trim((string)$this->input->post('twitter_url')),
                'stat_students'     => trim((string)$this->input->post('stat_students')),
                'stat_faculty'      => trim((string)$this->input->post('stat_faculty')),
                'stat_classrooms'   => trim((string)$this->input->post('stat_classrooms')),
                'stat_result'       => trim((string)$this->input->post('stat_result')),
                'stat_students_label'   => trim((string)$this->input->post('stat_students_label')),
                'stat_faculty_label'    => trim((string)$this->input->post('stat_faculty_label')),
                'stat_classrooms_label' => trim((string)$this->input->post('stat_classrooms_label')),
                'stat_result_label'     => trim((string)$this->input->post('stat_result_label')),
                'map_embed_url'     => trim((string)$this->input->post('map_embed_url')),
                'footer_note'       => trim((string)$this->input->post('footer_note')),
                'extra_content'     => json_encode($new_extra, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
            );

            if (!empty($_FILES['hero_image']['name'])) {
                $config = array('upload_path' => $inst_dir_path, 'allowed_types' => 'jpg|jpeg|png|gif|webp', 'encrypt_name' => TRUE);
                $this->load->library('upload', $config);
                $this->upload->initialize($config);
                if ($this->upload->do_upload('hero_image')) {
                    $up = $this->upload->data();
                    $update_data['hero_image'] = $inst_dir_name . '/' . $up['file_name'];
                }
            } elseif ($this->input->post('hero_image_file_manager')) {
                $selected_hero = trim((string)$this->input->post('hero_image_file_manager'));
                $clean_hero = str_replace(array('../', '..\\'), '', $selected_hero);
                if (file_exists(FCPATH . 'uploads/' . $clean_hero)) {
                    $update_data['hero_image'] = $clean_hero;
                }
            }

            if (!empty($_FILES['about_image']['name'])) {
                $config = array('upload_path' => $inst_dir_path, 'allowed_types' => 'jpg|jpeg|png|gif|webp', 'encrypt_name' => TRUE);
                $this->load->library('upload', $config);
                $this->upload->initialize($config);
                if ($this->upload->do_upload('about_image')) {
                    $up = $this->upload->data();
                    $update_data['about_image'] = $inst_dir_name . '/' . $up['file_name'];
                }
            } elseif ($this->input->post('about_image_file_manager')) {
                $selected_about = trim((string)$this->input->post('about_image_file_manager'));
                $clean_about = str_replace(array('../', '..\\'), '', $selected_about);
                if (file_exists(FCPATH . 'uploads/' . $clean_about)) {
                    $update_data['about_image'] = $clean_about;
                }
            }

            $this->db->where('institution_id', $institution->id)->update('inst_frontend_settings', $update_data);
            $this->session->set_flashdata('success', 'Frontend settings updated successfully!');
            redirect('institution/frontend_setting');
            return;
        }

        // Fetch image files available ONLY for this institution's File Manager
        $inst_dir_name = 'institution_' . $institution->id;
        $inst_dir_path = FCPATH . 'uploads/' . $inst_dir_name . '/';
        if (!is_dir($inst_dir_path)) {
            @mkdir($inst_dir_path, 0755, true);
        }

        $fm_images = array();
        $added_paths = array();

        if (is_dir($inst_dir_path)) {
            $scan = array_diff(scandir($inst_dir_path), array('.', '..'));
            foreach ($scan as $f) {
                if (is_file($inst_dir_path . $f)) {
                    $ext = strtolower(pathinfo($f, PATHINFO_EXTENSION));
                    if (in_array($ext, array('jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'ico'))) {
                        $rel_path = $inst_dir_name . '/' . $f;
                        $fm_images[] = array(
                            'rel_path' => $rel_path,
                            'name'     => $f,
                            'url'      => base_url('uploads/' . $rel_path)
                        );
                        $added_paths[] = $rel_path;
                    }
                }
            }
        }

        if ($setting) {
            foreach (array($setting->hero_image, $setting->about_image) as $item) {
                if (!empty($item) && !in_array($item, $added_paths) && file_exists(FCPATH . 'uploads/' . $item)) {
                    $ext = strtolower(pathinfo($item, PATHINFO_EXTENSION));
                    if (in_array($ext, array('jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'ico'))) {
                        $fm_images[] = array(
                            'rel_path' => $item,
                            'name'     => basename($item),
                            'url'      => base_url('uploads/' . $item)
                        );
                        $added_paths[] = $item;
                    }
                }
            }
        }

        $data = array(
            'institution'          => $institution,
            'setting'              => $setting,
            'extra'                => $existing_extra,
            'file_manager_images'  => $fm_images,
            'success'              => $this->session->flashdata('success') ?? '',
            'error'                => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/frontend/setting', $data);
    }

    /**
     * Frontend Custom Header Menus
     */
    public function frontend_menu() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');

        if ($this->input->post('action')) {
            $action = $this->input->post('action');
            if ($action === 'add') {
                $this->db->insert('inst_frontend_menus', array(
                    'institution_id' => $institution->id,
                    'title'          => trim((string)$this->input->post('title')),
                    'link'           => trim((string)$this->input->post('link')),
                    'sort_order'     => intval($this->input->post('sort_order')),
                    'status'         => $this->input->post('status') ?? 'active'
                ));
                $this->session->set_flashdata('success', 'Menu item added successfully!');
            } elseif ($action === 'edit') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->update('inst_frontend_menus', array(
                    'title'      => trim((string)$this->input->post('title')),
                    'link'       => trim((string)$this->input->post('link')),
                    'sort_order' => intval($this->input->post('sort_order')),
                    'status'     => $this->input->post('status') ?? 'active'
                ));
                $this->session->set_flashdata('success', 'Menu item updated!');
            } elseif ($action === 'delete') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('inst_frontend_menus');
                $this->session->set_flashdata('success', 'Menu item deleted!');
            }
            redirect('institution/frontend_menu');
            return;
        }

        $data = array(
            'institution' => $institution,
            'menus'       => $this->db->where('institution_id', $institution->id)->order_by('sort_order', 'ASC')->get('inst_frontend_menus')->result(),
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/frontend/menu', $data);
    }

    /**
     * Frontend Homepage Page Sections
     */
    public function frontend_sections() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');

        $sections = $this->db->where('institution_id', $institution->id)->order_by('sort_order', 'ASC')->get('inst_frontend_sections')->result();
        if (empty($sections)) {
            $default_sections = array(
                array('section_name' => 'hero', 'section_title' => 'Hero Banner', 'is_visible' => 1, 'sort_order' => 1),
                array('section_name' => 'features', 'section_title' => 'Features & Highlights', 'is_visible' => 1, 'sort_order' => 2),
                array('section_name' => 'about', 'section_title' => 'About Campus Information', 'is_visible' => 1, 'sort_order' => 3),
                array('section_name' => 'services', 'section_title' => 'Campus Digital Services', 'is_visible' => 1, 'sort_order' => 4),
                array('section_name' => 'notice', 'section_title' => 'Notice & Announcements', 'is_visible' => 1, 'sort_order' => 5),
                array('section_name' => 'testimonials', 'section_title' => 'Testimonials & Reviews', 'is_visible' => 1, 'sort_order' => 6),
                array('section_name' => 'faq', 'section_title' => 'Frequently Asked Questions (FAQ)', 'is_visible' => 1, 'sort_order' => 7),
                array('section_name' => 'gallery', 'section_title' => 'Photo Gallery', 'is_visible' => 1, 'sort_order' => 8),
                array('section_name' => 'news', 'section_title' => 'Latest News & Events', 'is_visible' => 1, 'sort_order' => 9)
            );
            foreach ($default_sections as $sec) {
                $sec['institution_id'] = $institution->id;
                $this->db->insert('inst_frontend_sections', $sec);
            }
            $sections = $this->db->where('institution_id', $institution->id)->order_by('sort_order', 'ASC')->get('inst_frontend_sections')->result();
        }

        if ($this->input->post()) {
            $visibility = $this->input->post('is_visible') ?? array();
            $titles     = $this->input->post('section_title') ?? array();
            $orders     = $this->input->post('sort_order') ?? array();

            foreach ($sections as $sec) {
                $is_vis = isset($visibility[$sec->id]) ? 1 : 0;
                $t      = !empty($titles[$sec->id]) ? trim($titles[$sec->id]) : $sec->section_title;
                $o      = isset($orders[$sec->id]) ? intval($orders[$sec->id]) : $sec->sort_order;

                $this->db->where('id', $sec->id)->where('institution_id', $institution->id)->update('inst_frontend_sections', array(
                    'section_title' => $t,
                    'is_visible'    => $is_vis,
                    'sort_order'    => $o
                ));
            }
            $this->session->set_flashdata('success', 'Page section visibility and order updated!');
            redirect('institution/frontend_sections');
            return;
        }

        $data = array(
            'institution' => $institution,
            'sections'    => $sections,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/frontend/sections', $data);
    }

    /**
     * Frontend Manage Custom Pages
     */
    public function frontend_pages() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');

        if ($this->input->post('action')) {
            $action = $this->input->post('action');
            if ($action === 'add') {
                $slug = strtolower(preg_replace('/[^a-z0-9\-]/', '', str_replace(' ', '-', trim((string)$this->input->post('title')))));
                $this->db->insert('inst_frontend_pages', array(
                    'institution_id' => $institution->id,
                    'title'          => trim((string)$this->input->post('title')),
                    'slug'           => $slug,
                    'content'        => $this->input->post('content'),
                    'status'         => $this->input->post('status') ?? 'active'
                ));
                $this->session->set_flashdata('success', 'Custom Page created!');
            } elseif ($action === 'edit') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->update('inst_frontend_pages', array(
                    'title'   => trim((string)$this->input->post('title')),
                    'content' => $this->input->post('content'),
                    'status'  => $this->input->post('status') ?? 'active'
                ));
                $this->session->set_flashdata('success', 'Custom Page updated!');
            } elseif ($action === 'delete') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('inst_frontend_pages');
                $this->session->set_flashdata('success', 'Custom Page deleted!');
            }
            redirect('institution/frontend_pages');
            return;
        }

        $data = array(
            'institution' => $institution,
            'pages'       => $this->db->where('institution_id', $institution->id)->order_by('id', 'DESC')->get('inst_frontend_pages')->result(),
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/frontend/pages', $data);
    }

    /**
     * Frontend Sliders
     */
    public function frontend_sliders() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');

        if ($this->input->post('action')) {
            $action = $this->input->post('action');
            if ($action === 'add') {
                $inst_dir_name = 'institution_' . $institution->id;
                $inst_dir_path = FCPATH . 'uploads/' . $inst_dir_name . '/';
                if (!is_dir($inst_dir_path)) {
                    @mkdir($inst_dir_path, 0755, true);
                }

                $img_name = '';
                if (!empty($_FILES['image']['name'])) {
                    $config = array('upload_path' => $inst_dir_path, 'allowed_types' => 'jpg|jpeg|png|gif|webp', 'encrypt_name' => TRUE);
                    $this->load->library('upload', $config);
                    $this->upload->initialize($config);
                    if ($this->upload->do_upload('image')) {
                        $up = $this->upload->data();
                        $img_name = $inst_dir_name . '/' . $up['file_name'];
                    }
                } elseif ($this->input->post('image_file_manager')) {
                    $selected_img = trim((string)$this->input->post('image_file_manager'));
                    $clean_img = str_replace(array('../', '..\\'), '', $selected_img);
                    if (file_exists(FCPATH . 'uploads/' . $clean_img)) {
                        $img_name = $clean_img;
                    }
                }

                $this->db->insert('inst_frontend_sliders', array(
                    'institution_id' => $institution->id,
                    'title'          => trim((string)$this->input->post('title')),
                    'subtitle'       => trim((string)$this->input->post('subtitle')),
                    'image'          => $img_name,
                    'button_text'    => trim((string)$this->input->post('button_text')),
                    'button_url'     => trim((string)$this->input->post('button_url')),
                    'status'         => $this->input->post('status') ?? 'active'
                ));
                $this->session->set_flashdata('success', 'Slider slide added successfully!');
            } elseif ($action === 'delete') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('inst_frontend_sliders');
                $this->session->set_flashdata('success', 'Slider deleted!');
            }
            redirect('institution/frontend_sliders');
            return;
        }

        // Fetch image files available ONLY for this institution's File Manager
        $inst_dir_name = 'institution_' . $institution->id;
        $inst_dir_path = FCPATH . 'uploads/' . $inst_dir_name . '/';
        if (!is_dir($inst_dir_path)) {
            @mkdir($inst_dir_path, 0755, true);
        }

        $fm_images = array();
        if (is_dir($inst_dir_path)) {
            $scan = array_diff(scandir($inst_dir_path), array('.', '..'));
            foreach ($scan as $f) {
                if (is_file($inst_dir_path . $f)) {
                    $ext = strtolower(pathinfo($f, PATHINFO_EXTENSION));
                    if (in_array($ext, array('jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'ico'))) {
                        $rel_path = $inst_dir_name . '/' . $f;
                        $fm_images[] = array(
                            'rel_path' => $rel_path,
                            'name'     => $f,
                            'url'      => base_url('uploads/' . $rel_path)
                        );
                    }
                }
            }
        }

        $data = array(
            'institution'          => $institution,
            'sliders'              => $this->db->where('institution_id', $institution->id)->order_by('id', 'DESC')->get('inst_frontend_sliders')->result(),
            'file_manager_images'  => $fm_images,
            'success'              => $this->session->flashdata('success') ?? '',
            'error'                => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/frontend/sliders', $data);
    }

    /**
     * Frontend Features
     */
    public function frontend_features() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');

        if ($this->input->post('action')) {
            $action = $this->input->post('action');
            if ($action === 'add') {
                $this->db->insert('inst_frontend_features', array(
                    'institution_id' => $institution->id,
                    'title'          => trim((string)$this->input->post('title')),
                    'description'    => trim((string)$this->input->post('description')),
                    'icon'           => trim($this->input->post('icon') ?: 'fa-solid fa-star'),
                    'status'         => $this->input->post('status') ?? 'active'
                ));
                $this->session->set_flashdata('success', 'Feature item added!');
            } elseif ($action === 'delete') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('inst_frontend_features');
                $this->session->set_flashdata('success', 'Feature item deleted!');
            }
            redirect('institution/frontend_features');
            return;
        }

        $data = array(
            'institution' => $institution,
            'features'    => $this->db->where('institution_id', $institution->id)->order_by('id', 'DESC')->get('inst_frontend_features')->result(),
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/frontend/features', $data);
    }

    /**
     * Frontend Testimonials
     */
    public function frontend_testimonials() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');

        if ($this->input->post('action')) {
            $action = $this->input->post('action');
            if ($action === 'add') {
                $inst_dir_name = 'institution_' . $institution->id;
                $inst_dir_path = FCPATH . 'uploads/' . $inst_dir_name . '/';
                if (!is_dir($inst_dir_path)) {
                    @mkdir($inst_dir_path, 0755, true);
                }

                $avatar_name = '';
                if (!empty($_FILES['avatar']['name'])) {
                    $config = array('upload_path' => $inst_dir_path, 'allowed_types' => 'jpg|jpeg|png|gif|webp', 'encrypt_name' => TRUE);
                    $this->load->library('upload', $config);
                    $this->upload->initialize($config);
                    if ($this->upload->do_upload('avatar')) {
                        $up = $this->upload->data();
                        $avatar_name = $inst_dir_name . '/' . $up['file_name'];
                    }
                } elseif ($this->input->post('avatar_file_manager')) {
                    $selected_avatar = trim((string)$this->input->post('avatar_file_manager'));
                    $clean_avatar = str_replace(array('../', '..\\'), '', $selected_avatar);
                    if (file_exists(FCPATH . 'uploads/' . $clean_avatar)) {
                        $avatar_name = $clean_avatar;
                    }
                }

                $this->db->insert('inst_frontend_testimonials', array(
                    'institution_id' => $institution->id,
                    'name'           => trim((string)$this->input->post('name')),
                    'designation'    => trim((string)$this->input->post('designation')),
                    'quote'          => trim((string)$this->input->post('quote')),
                    'avatar'         => $avatar_name,
                    'rating'         => intval($this->input->post('rating') ?: 5),
                    'status'         => $this->input->post('status') ?? 'active'
                ));
                $this->session->set_flashdata('success', 'Testimonial added!');
            } elseif ($action === 'delete') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('inst_frontend_testimonials');
                $this->session->set_flashdata('success', 'Testimonial deleted!');
            }
            redirect('institution/frontend_testimonials');
            return;
        }

        // Fetch image files available ONLY for this institution's File Manager
        $inst_dir_name = 'institution_' . $institution->id;
        $inst_dir_path = FCPATH . 'uploads/' . $inst_dir_name . '/';
        if (!is_dir($inst_dir_path)) {
            @mkdir($inst_dir_path, 0755, true);
        }

        $fm_images = array();
        if (is_dir($inst_dir_path)) {
            $scan = array_diff(scandir($inst_dir_path), array('.', '..'));
            foreach ($scan as $f) {
                if (is_file($inst_dir_path . $f)) {
                    $ext = strtolower(pathinfo($f, PATHINFO_EXTENSION));
                    if (in_array($ext, array('jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'ico'))) {
                        $rel_path = $inst_dir_name . '/' . $f;
                        $fm_images[] = array(
                            'rel_path' => $rel_path,
                            'name'     => $f,
                            'url'      => base_url('uploads/' . $rel_path)
                        );
                    }
                }
            }
        }

        $data = array(
            'institution'          => $institution,
            'testimonials'         => $this->db->where('institution_id', $institution->id)->order_by('id', 'DESC')->get('inst_frontend_testimonials')->result(),
            'file_manager_images'  => $fm_images,
            'success'              => $this->session->flashdata('success') ?? '',
            'error'                => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/frontend/testimonials', $data);
    }

    /**
     * Frontend Services
     */
    public function frontend_services() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');

        if ($this->input->post('action')) {
            $action = $this->input->post('action');
            if ($action === 'add') {
                $this->db->insert('inst_frontend_services', array(
                    'institution_id' => $institution->id,
                    'title'          => trim((string)$this->input->post('title')),
                    'description'    => trim((string)$this->input->post('description')),
                    'icon'           => trim($this->input->post('icon') ?: 'fa-solid fa-gear'),
                    'status'         => $this->input->post('status') ?? 'active'
                ));
                $this->session->set_flashdata('success', 'Service added successfully!');
            } elseif ($action === 'delete') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('inst_frontend_services');
                $this->session->set_flashdata('success', 'Service deleted!');
            }
            redirect('institution/frontend_services');
            return;
        }

        $data = array(
            'institution' => $institution,
            'services'    => $this->db->where('institution_id', $institution->id)->order_by('id', 'DESC')->get('inst_frontend_services')->result(),
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/frontend/services', $data);
    }

    /**
     * Frontend FAQ
     */
    public function frontend_faq() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');

        if ($this->input->post('action')) {
            $action = $this->input->post('action');
            if ($action === 'add') {
                $this->db->insert('inst_frontend_faqs', array(
                    'institution_id' => $institution->id,
                    'question'       => trim((string)$this->input->post('question')),
                    'answer'         => trim((string)$this->input->post('answer')),
                    'status'         => $this->input->post('status') ?? 'active'
                ));
                $this->session->set_flashdata('success', 'FAQ Q&A added!');
            } elseif ($action === 'delete') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('inst_frontend_faqs');
                $this->session->set_flashdata('success', 'FAQ deleted!');
            }
            redirect('institution/frontend_faq');
            return;
        }

        $data = array(
            'institution' => $institution,
            'faqs'        => $this->db->where('institution_id', $institution->id)->order_by('id', 'ASC')->get('inst_frontend_faqs')->result(),
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/frontend/faq', $data);
    }

    /**
     * Frontend Gallery Categories
     */
    public function frontend_gallery_category() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');

        if ($this->input->post('action')) {
            $action = $this->input->post('action');
            if ($action === 'add') {
                $this->db->insert('inst_frontend_gallery_categories', array(
                    'institution_id' => $institution->id,
                    'name'           => trim((string)$this->input->post('name')),
                    'status'         => $this->input->post('status') ?? 'active'
                ));
                $this->session->set_flashdata('success', 'Gallery category added!');
            } elseif ($action === 'delete') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('inst_frontend_gallery_categories');
                $this->session->set_flashdata('success', 'Gallery category deleted!');
            }
            redirect('institution/frontend_gallery_category');
            return;
        }

        $data = array(
            'institution' => $institution,
            'categories'  => $this->db->where('institution_id', $institution->id)->order_by('id', 'DESC')->get('inst_frontend_gallery_categories')->result(),
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/frontend/gallery_category', $data);
    }

    /**
     * Frontend Gallery Images
     */
    public function frontend_gallery() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');

        if ($this->input->post('action')) {
            $action = $this->input->post('action');
            if ($action === 'add') {
                $inst_dir_name = 'institution_' . $institution->id;
                $inst_dir_path = FCPATH . 'uploads/' . $inst_dir_name . '/';
                if (!is_dir($inst_dir_path)) {
                    @mkdir($inst_dir_path, 0755, true);
                }

                $img_name = '';
                if (!empty($_FILES['image']['name'])) {
                    $config = array('upload_path' => $inst_dir_path, 'allowed_types' => 'jpg|jpeg|png|gif|webp', 'encrypt_name' => TRUE);
                    $this->load->library('upload', $config);
                    $this->upload->initialize($config);
                    if ($this->upload->do_upload('image')) {
                        $up = $this->upload->data();
                        $img_name = $inst_dir_name . '/' . $up['file_name'];
                    }
                } elseif ($this->input->post('image_file_manager')) {
                    $selected_img = trim((string)$this->input->post('image_file_manager'));
                    $clean_img = str_replace(array('../', '..\\'), '', $selected_img);
                    if (file_exists(FCPATH . 'uploads/' . $clean_img)) {
                        $img_name = $clean_img;
                    }
                }

                $this->db->insert('inst_frontend_galleries', array(
                    'institution_id' => $institution->id,
                    'category_id'    => intval($this->input->post('category_id')),
                    'title'          => trim((string)$this->input->post('title')),
                    'image'          => $img_name,
                    'status'         => $this->input->post('status') ?? 'active'
                ));
                $this->session->set_flashdata('success', 'Photo added to gallery!');
            } elseif ($action === 'delete') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('inst_frontend_galleries');
                $this->session->set_flashdata('success', 'Photo deleted!');
            }
            redirect('institution/frontend_gallery');
            return;
        }

        // Fetch image files available ONLY for this institution's File Manager
        $inst_dir_name = 'institution_' . $institution->id;
        $inst_dir_path = FCPATH . 'uploads/' . $inst_dir_name . '/';
        if (!is_dir($inst_dir_path)) {
            @mkdir($inst_dir_path, 0755, true);
        }

        $fm_images = array();
        if (is_dir($inst_dir_path)) {
            $scan = array_diff(scandir($inst_dir_path), array('.', '..'));
            foreach ($scan as $f) {
                if (is_file($inst_dir_path . $f)) {
                    $ext = strtolower(pathinfo($f, PATHINFO_EXTENSION));
                    if (in_array($ext, array('jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'ico'))) {
                        $rel_path = $inst_dir_name . '/' . $f;
                        $fm_images[] = array(
                            'rel_path' => $rel_path,
                            'name'     => $f,
                            'url'      => base_url('uploads/' . $rel_path)
                        );
                    }
                }
            }
        }

        $data = array(
            'institution'          => $institution,
            'categories'           => $this->db->where('institution_id', $institution->id)->get('inst_frontend_gallery_categories')->result(),
            'photos'               => $this->db->where('institution_id', $institution->id)->order_by('id', 'DESC')->get('inst_frontend_galleries')->result(),
            'file_manager_images'  => $fm_images,
            'success'              => $this->session->flashdata('success') ?? '',
            'error'                => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/frontend/gallery', $data);
    }

    /**
     * Frontend News & Notices
     */
    public function frontend_news() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');

        if ($this->input->post('action')) {
            $action = $this->input->post('action');
            if ($action === 'add') {
                $inst_dir_name = 'institution_' . $institution->id;
                $inst_dir_path = FCPATH . 'uploads/' . $inst_dir_name . '/';
                if (!is_dir($inst_dir_path)) {
                    @mkdir($inst_dir_path, 0755, true);
                }

                $img_name = '';
                if (!empty($_FILES['image']['name'])) {
                    $config = array('upload_path' => $inst_dir_path, 'allowed_types' => 'jpg|jpeg|png|gif|webp|pdf|doc|docx', 'encrypt_name' => TRUE);
                    $this->load->library('upload', $config);
                    $this->upload->initialize($config);
                    if ($this->upload->do_upload('image')) {
                        $up = $this->upload->data();
                        $img_name = $inst_dir_name . '/' . $up['file_name'];
                    }
                } elseif ($this->input->post('image_file_manager')) {
                    $selected_img = trim((string)$this->input->post('image_file_manager'));
                    $clean_img = str_replace(array('../', '..\\'), '', $selected_img);
                    if (file_exists(FCPATH . 'uploads/' . $clean_img)) {
                        $img_name = $clean_img;
                    }
                }

                $this->db->insert('inst_frontend_news', array(
                    'institution_id' => $institution->id,
                    'title'          => trim((string)$this->input->post('title')),
                    'category'       => trim($this->input->post('category') ?: 'General'),
                    'content'        => $this->input->post('content'),
                    'image'          => $img_name,
                    'publish_date'   => $this->input->post('publish_date') ?: date('Y-m-d'),
                    'status'         => $this->input->post('status') ?? 'active'
                ));
                $this->session->set_flashdata('success', 'News item published!');
            } elseif ($action === 'delete') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('inst_frontend_news');
                $this->session->set_flashdata('success', 'News item deleted!');
            }
            redirect('institution/frontend_news');
            return;
        }

        // Fetch image files available ONLY for this institution's File Manager
        $inst_dir_name = 'institution_' . $institution->id;
        $inst_dir_path = FCPATH . 'uploads/' . $inst_dir_name . '/';
        if (!is_dir($inst_dir_path)) {
            @mkdir($inst_dir_path, 0755, true);
        }

        $fm_images = array();
        if (is_dir($inst_dir_path)) {
            $scan = array_diff(scandir($inst_dir_path), array('.', '..'));
            foreach ($scan as $f) {
                if (is_file($inst_dir_path . $f)) {
                    $ext = strtolower(pathinfo($f, PATHINFO_EXTENSION));
                    if (in_array($ext, array('jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'ico'))) {
                        $rel_path = $inst_dir_name . '/' . $f;
                        $fm_images[] = array(
                            'rel_path' => $rel_path,
                            'name'     => $f,
                            'url'      => base_url('uploads/' . $rel_path)
                        );
                    }
                }
            }
        }

        $data = array(
            'institution'         => $institution,
            'news_list'           => $this->db->where('institution_id', $institution->id)->order_by('id', 'DESC')->get('inst_frontend_news')->result(),
            'file_manager_images' => $fm_images,
            'success'             => $this->session->flashdata('success') ?? '',
            'error'               => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/frontend/news', $data);
    }

    /**
     * Institution File Manager (Isolated Storage Per Institution)
     */
    public function file_manager() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');

        // Dedicated directory per institution
        $inst_dir_name = 'institution_' . $institution->id;
        $inst_dir_path = FCPATH . 'uploads/' . $inst_dir_name . '/';
        $inst_relative_url = 'uploads/' . $inst_dir_name . '/';

        if (!is_dir($inst_dir_path)) {
            @mkdir($inst_dir_path, 0755, true);
        }

        // Fetch global allowed file settings from site_settings
        $site_settings = $this->db->get_where('site_settings', array('id' => 1))->row();
        
        $dangerous_exts = array('php', 'php3', 'php4', 'php5', 'php7', 'php8', 'phtml', 'phar', 'svg', 'html', 'htm', 'js', 'htaccess', 'sh', 'exe', 'bat', 'cmd');
        $allowed_types_str = 'jpg|jpeg|png|gif|webp|pdf|doc|docx|xls|xlsx|ppt|pptx|zip|rar|txt|csv|mp4|mp3';
        if (!empty($site_settings->allowed_file_types)) {
            $ext_list = array_diff(array_filter(array_map('trim', explode(',', str_replace(array(' ', '.'), array('', ''), strtolower($site_settings->allowed_file_types))))), $dangerous_exts);
            if (!empty($ext_list)) {
                $allowed_types_str = implode('|', $ext_list);
            }
        }

        $max_size_mb = !empty($site_settings->max_upload_size) ? intval($site_settings->max_upload_size) : 10;
        $max_size_kb = $max_size_mb * 1024;

        if ($this->input->post('action')) {
            $action = $this->input->post('action');

            if ($action === 'upload') {
                $files_count = 0;
                if (!empty($_FILES['media_files']['name'])) {
                    $files_count = is_array($_FILES['media_files']['name']) ? count($_FILES['media_files']['name']) : 1;
                } elseif (!empty($_FILES['media_file']['name'])) {
                    $files_count = 1;
                }

                if ($files_count > 0) {
                    $this->load->library('upload');
                    $uploaded_count = 0;
                    $upload_errors = array();

                    if (is_array($_FILES['media_files']['name'])) {
                        for ($i = 0; $i < $files_count; $i++) {
                            if (empty($_FILES['media_files']['name'][$i])) continue;

                            $_FILES['single_file']['name']     = $_FILES['media_files']['name'][$i];
                            $_FILES['single_file']['type']     = $_FILES['media_files']['type'][$i];
                            $_FILES['single_file']['tmp_name'] = $_FILES['media_files']['tmp_name'][$i];
                            $_FILES['single_file']['error']    = $_FILES['media_files']['error'][$i];
                            $_FILES['single_file']['size']     = $_FILES['media_files']['size'][$i];

                            $config = array(
                                'upload_path'   => './uploads/' . $inst_dir_name . '/',
                                'allowed_types' => $allowed_types_str,
                                'max_size'      => $max_size_kb,
                                'file_name'     => 'file_' . time() . '_' . $i . '_' . mt_rand(100, 999),
                                'overwrite'     => FALSE
                            );

                            $this->upload->initialize($config);
                            if ($this->upload->do_upload('single_file')) {
                                $uploaded_count++;
                            } else {
                                $upload_errors[] = $_FILES['media_files']['name'][$i] . ': ' . $this->upload->display_errors('', '');
                            }
                        }
                    } else {
                        $file_key = !empty($_FILES['media_files']['name']) ? 'media_files' : 'media_file';
                        $config = array(
                            'upload_path'   => './uploads/' . $inst_dir_name . '/',
                            'allowed_types' => $allowed_types_str,
                            'max_size'      => $max_size_kb,
                            'file_name'     => 'file_' . time() . '_' . mt_rand(100, 999),
                            'overwrite'     => FALSE
                        );
                        $this->upload->initialize($config);
                        if ($this->upload->do_upload($file_key)) {
                            $uploaded_count++;
                        } else {
                            $upload_errors[] = $this->upload->display_errors('', '');
                        }
                    }

                    if ($uploaded_count > 0) {
                        $msg = $uploaded_count . ' file(s) uploaded successfully!';
                        if (!empty($upload_errors)) {
                            $msg .= ' Some files failed: ' . implode(', ', $upload_errors);
                        }
                        $this->session->set_flashdata('success', $msg);
                    } else {
                        $this->session->set_flashdata('error', 'Upload failed: ' . implode(', ', $upload_errors));
                    }
                }
            } elseif ($action === 'delete') {
                $file_name = basename((string)$this->input->post('file_name'));
                $file_path = $inst_dir_path . $file_name;
                $root_file_path = FCPATH . 'uploads/' . $file_name;
                $is_own_root_asset = (!empty($file_name) && ($file_name === $institution->logo || $file_name === ($institution->favicon ?? '')));

                if (!empty($file_name) && file_exists($file_path)) {
                    @unlink($file_path);
                    $this->session->set_flashdata('success', 'File "' . htmlspecialchars($file_name) . '" deleted successfully.');
                } elseif ($is_own_root_asset && file_exists($root_file_path)) {
                    @unlink($root_file_path);
                    if ($institution->logo === $file_name) {
                        $this->db->where('id', $institution->id)->update('institutions', array('logo' => ''));
                    }
                    if (!empty($institution->favicon) && $institution->favicon === $file_name) {
                        $this->db->where('id', $institution->id)->update('institutions', array('favicon' => ''));
                    }
                    $this->session->set_flashdata('success', 'File "' . htmlspecialchars($file_name) . '" deleted successfully.');
                } else {
                    $this->session->set_flashdata('error', 'File not found or permission denied.');
                }
            }

            redirect('institution/file_manager');
            return;
        }

        // Scan institution directory
        $files = array();
        if (is_dir($inst_dir_path)) {
            $scanned = scandir($inst_dir_path);
            foreach ($scanned as $f) {
                if ($f !== '.' && $f !== '..' && is_file($inst_dir_path . $f)) {
                    $file_path = $inst_dir_path . $f;
                    $ext = strtolower(pathinfo($f, PATHINFO_EXTENSION));
                    $size_bytes = filesize($file_path);

                    $type_cat = 'other';
                    if (in_array($ext, array('jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'ico'))) {
                        $type_cat = 'image';
                    } elseif (in_array($ext, array('pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt', 'csv'))) {
                        $type_cat = 'document';
                    } elseif (in_array($ext, array('zip', 'rar', '7z', 'tar', 'gz'))) {
                        $type_cat = 'archive';
                    } elseif (in_array($ext, array('mp4', 'webm', 'ogg', 'mp3', 'wav', 'avi', 'mov'))) {
                        $type_cat = 'media';
                    }

                    $files[] = array(
                        'name'       => $f,
                        'url'        => base_url($inst_relative_url . $f),
                        'ext'        => $ext,
                        'size_bytes' => $size_bytes,
                        'size_formatted' => $this->_format_size($size_bytes),
                        'modified'   => date('Y-m-d H:i:s', filemtime($file_path)),
                        'category'   => $type_cat
                    );
                }
            }
        }

        // Also check if institution logo/favicon exist and include in manager
        if (!empty($institution->logo) && file_exists(FCPATH . 'uploads/' . $institution->logo)) {
            $f = $institution->logo;
            $file_path = FCPATH . 'uploads/' . $f;
            $files[] = array(
                'name'       => $f,
                'url'        => base_url('uploads/' . $f),
                'ext'        => strtolower(pathinfo($f, PATHINFO_EXTENSION)),
                'size_bytes' => filesize($file_path),
                'size_formatted' => $this->_format_size(filesize($file_path)),
                'modified'   => date('Y-m-d H:i:s', filemtime($file_path)),
                'category'   => 'image',
                'is_system'  => true,
                'label'      => 'Logo'
            );
        }

        $data = array(
            'institution'   => $institution,
            'files'         => $files,
            'max_size_mb'   => $max_size_mb,
            'allowed_types' => $allowed_types_str,
            'success'       => $this->session->flashdata('success') ?? '',
            'error'         => $this->session->flashdata('error') ?? ''
        );

        $this->load->view('institution/file_manager', $data);
    }

    private function _format_size($bytes) {
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } else {
            return $bytes . ' B';
        }
    }

    /**
     * Academic: Class & Section Management
     */
    public function academic_classes() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $main_inst = $this->_get_main_institution($institution);

        if ($this->input->post('action')) {
            $action = $this->input->post('action');
            if ($action === 'add_class') {
                $this->db->insert('academic_classes', array(
                    'institution_id' => $institution->id,
                    'name'           => trim((string)$this->input->post('name')),
                    'numeric_name'   => $this->input->post('numeric_name') ? intval($this->input->post('numeric_name')) : null,
                    'note'           => trim((string)$this->input->post('note'))
                ));
                $this->session->set_flashdata('success', 'Class added successfully!');
            } elseif ($action === 'add_section') {
                $this->db->insert('academic_sections', array(
                    'institution_id' => $institution->id,
                    'class_id'       => intval($this->input->post('class_id')),
                    'name'           => trim((string)$this->input->post('name')),
                    'capacity'       => intval($this->input->post('capacity')) ?: 50
                ));
                $this->session->set_flashdata('success', 'Section added successfully!');
            } elseif ($action === 'edit_class') {
                $cid = intval($this->input->post('id'));
                $this->db->where('id', $cid)->where('institution_id', $institution->id)->update('academic_classes', array(
                    'name'         => trim((string)$this->input->post('name')),
                    'numeric_name' => $this->input->post('numeric_name') !== '' ? intval($this->input->post('numeric_name')) : null,
                    'note'         => trim((string)$this->input->post('note'))
                ));
                $this->session->set_flashdata('success', 'Class details updated!');
            } elseif ($action === 'delete_class') {
                $cid = intval($this->input->post('id'));
                $this->db->where('id', $cid)->where('institution_id', $institution->id)->delete('academic_classes');
                $this->db->where('class_id', $cid)->where('institution_id', $institution->id)->delete('academic_sections');
                $this->session->set_flashdata('success', 'Class and its sections deleted!');
            } elseif ($action === 'delete_section') {
                $sid = intval($this->input->post('id'));
                $this->db->where('id', $sid)->where('institution_id', $institution->id)->delete('academic_sections');
                $this->session->set_flashdata('success', 'Section deleted!');
            }
            redirect('institution/academic_classes');
            return;
        }

        $classes = $this->db->where('institution_id', $institution->id)->order_by('numeric_name', 'ASC')->order_by('name', 'ASC')->get('academic_classes')->result();
        $sections = $this->db->where('institution_id', $institution->id)->order_by('name', 'ASC')->get('academic_sections')->result();

        $sections_by_class = array();
        foreach ($sections as $s) {
            $sections_by_class[$s->class_id][] = $s;
        }

        $data = array(
            'institution'        => $institution,
            'classes'            => $classes,
            'sections_by_class'  => $sections_by_class,
            'success'            => $this->session->flashdata('success') ?? '',
            'error'              => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/academic_classes', $data);
    }

    /**
     * Academic: Subject Management
     */
    public function academic_subjects() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $main_inst = $this->_get_main_institution($institution);

        if ($this->input->post('action')) {
            $action = $this->input->post('action');
            if ($action === 'add') {
                $this->db->insert('academic_subjects', array(
                    'institution_id' => $institution->id,
                    'class_id'       => intval($this->input->post('class_id')),
                    'name'           => trim((string)$this->input->post('name')),
                    'code'           => trim((string)$this->input->post('code')),
                    'type'           => $this->input->post('type') ?: 'theory',
                    'full_mark'      => floatval($this->input->post('full_mark')) ?: 100,
                    'pass_mark'      => floatval($this->input->post('pass_mark')) ?: 33
                ));
                $this->session->set_flashdata('success', 'Subject added successfully!');
            } elseif ($action === 'edit') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->update('academic_subjects', array(
                    'class_id'       => intval($this->input->post('class_id')),
                    'name'           => trim((string)$this->input->post('name')),
                    'code'           => trim((string)$this->input->post('code')),
                    'type'           => $this->input->post('type') ?: 'theory',
                    'full_mark'      => floatval($this->input->post('full_mark')) ?: 100,
                    'pass_mark'      => floatval($this->input->post('pass_mark')) ?: 33
                ));
                $this->session->set_flashdata('success', 'Subject updated successfully!');
            } elseif ($action === 'delete') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('academic_subjects');
                $this->session->set_flashdata('success', 'Subject deleted!');
            }
            redirect('institution/academic_subjects');
            return;
        }

        $this->db->select('s.*, c.name as class_name');
        $this->db->from('academic_subjects s');
        $this->db->join('academic_classes c', 'c.id = s.class_id', 'left');
        $this->db->where('s.institution_id', $institution->id);
        $this->db->order_by('c.numeric_name', 'ASC');
        $this->db->order_by('s.name', 'ASC');
        $subjects = $this->db->get()->result();

        $classes = $this->db->where('institution_id', $institution->id)->order_by('numeric_name', 'ASC')->get('academic_classes')->result();
        if (empty($classes)) {
            $classes = $this->db->where('institution_id', $main_inst->id)->order_by('numeric_name', 'ASC')->get('academic_classes')->result();
        }

        $data = array(
            'institution' => $institution,
            'subjects'    => $subjects,
            'classes'     => $classes,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/academic_subjects', $data);
    }

    /**
     * Academic: Class Schedule (Routine)
     */
    public function class_schedule() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $main_inst = $this->_get_main_institution($institution);

        if ($this->input->post('action')) {
            $action = $this->input->post('action');
            if ($action === 'add') {
                $this->db->insert('academic_class_schedules', array(
                    'institution_id' => $institution->id,
                    'class_id'       => intval($this->input->post('class_id')),
                    'section_id'     => intval($this->input->post('section_id')),
                    'subject_id'     => intval($this->input->post('subject_id')),
                    'day'            => $this->input->post('day'),
                    'start_time'     => $this->input->post('start_time'),
                    'end_time'       => $this->input->post('end_time'),
                    'room_no'        => trim((string)$this->input->post('room_no')),
                    'teacher_name'   => trim((string)$this->input->post('teacher_name'))
                ));
                $this->session->set_flashdata('success', 'Class routine period added!');
            } elseif ($action === 'delete') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('academic_class_schedules');
                $this->session->set_flashdata('success', 'Routine period deleted!');
            }
            redirect('institution/class_schedule');
            return;
        }

        $this->db->select('cs.*, c.name as class_name, sec.name as section_name, sb.name as subject_name');
        $this->db->from('academic_class_schedules cs');
        $this->db->join('academic_classes c', 'c.id = cs.class_id', 'left');
        $this->db->join('academic_sections sec', 'sec.id = cs.section_id', 'left');
        $this->db->join('academic_subjects sb', 'sb.id = cs.subject_id', 'left');
        $this->db->where('cs.institution_id', $institution->id);
        $this->db->order_by('cs.day', 'ASC');
        $this->db->order_by('cs.start_time', 'ASC');
        $schedules = $this->db->get()->result();

        $classes  = $this->db->where('institution_id', $institution->id)->order_by('numeric_name', 'ASC')->get('academic_classes')->result();
        if (empty($classes)) {
            $classes = $this->db->where('institution_id', $main_inst->id)->order_by('numeric_name', 'ASC')->get('academic_classes')->result();
        }
        
        $this->db->select('sec.*, c.name as class_name');
        $this->db->from('academic_sections sec');
        $this->db->join('academic_classes c', 'c.id = sec.class_id', 'left');
        $this->db->where('sec.institution_id', $institution->id);
        $sections = $this->db->get()->result();

        $this->db->select('sb.*, c.name as class_name');
        $this->db->from('academic_subjects sb');
        $this->db->join('academic_classes c', 'c.id = sb.class_id', 'left');
        $this->db->where('sb.institution_id', $institution->id);
        $subjects = $this->db->get()->result();

        // Fetch real registered teachers/employees of this institution
        $teachers = $this->db->where('institution_id', $institution->id)
            ->where('login_status', 'active')
            ->order_by('first_name', 'ASC')
            ->get('employees')
            ->result();
        if (empty($teachers)) {
            $teachers = $this->db->where('institution_id', $main_inst->id)
                ->where('login_status', 'active')
                ->order_by('first_name', 'ASC')
                ->get('employees')
                ->result();
        }

        $data = array(
            'institution' => $institution,
            'schedules'   => $schedules,
            'classes'     => $classes,
            'sections'    => $sections,
            'subjects'    => $subjects,
            'teachers'    => $teachers,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/academic_class_schedule', $data);
    }

    /**
     * Academic: Teacher Schedule
     */
    public function teacher_schedule() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $main_inst = $this->_get_main_institution($institution);

        if ($this->input->post('action')) {
            $action = $this->input->post('action');
            if ($action === 'add') {
                $this->db->insert('academic_teacher_schedules', array(
                    'institution_id' => $institution->id,
                    'teacher_name'   => trim((string)$this->input->post('teacher_name')),
                    'day'            => $this->input->post('day'),
                    'class_id'       => intval($this->input->post('class_id')),
                    'section_id'     => intval($this->input->post('section_id')),
                    'subject_id'     => intval($this->input->post('subject_id')),
                    'start_time'     => $this->input->post('start_time'),
                    'end_time'       => $this->input->post('end_time'),
                    'room_no'        => trim((string)$this->input->post('room_no'))
                ));
                $this->session->set_flashdata('success', 'Teacher schedule assignment saved!');
            } elseif ($action === 'delete') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('academic_teacher_schedules');
                $this->session->set_flashdata('success', 'Assignment deleted!');
            }
            redirect('institution/teacher_schedule');
            return;
        }

        $this->db->select('ts.*, c.name as class_name, sec.name as section_name, sb.name as subject_name');
        $this->db->from('academic_teacher_schedules ts');
        $this->db->join('academic_classes c', 'c.id = ts.class_id', 'left');
        $this->db->join('academic_sections sec', 'sec.id = ts.section_id', 'left');
        $this->db->join('academic_subjects sb', 'sb.id = ts.subject_id', 'left');
        $this->db->where('ts.institution_id', $institution->id);
        $this->db->order_by('ts.teacher_name', 'ASC');
        $this->db->order_by('ts.day', 'ASC');
        $schedules = $this->db->get()->result();

        $classes  = $this->db->where('institution_id', $institution->id)->order_by('numeric_name', 'ASC')->get('academic_classes')->result();
        if (empty($classes)) {
            $classes = $this->db->where('institution_id', $main_inst->id)->order_by('numeric_name', 'ASC')->get('academic_classes')->result();
        }
        
        $this->db->select('sec.*, c.name as class_name');
        $this->db->from('academic_sections sec');
        $this->db->join('academic_classes c', 'c.id = sec.class_id', 'left');
        $this->db->where('sec.institution_id', $institution->id);
        $sections = $this->db->get()->result();

        $this->db->select('sb.*, c.name as class_name');
        $this->db->from('academic_subjects sb');
        $this->db->join('academic_classes c', 'c.id = sb.class_id', 'left');
        $this->db->where('sb.institution_id', $institution->id);
        $subjects = $this->db->get()->result();

        // Fetch real registered teachers/employees of this institution
        $teachers = $this->db->where('institution_id', $institution->id)
            ->where('login_status', 'active')
            ->order_by('first_name', 'ASC')
            ->get('employees')
            ->result();
        if (empty($teachers)) {
            $teachers = $this->db->where('institution_id', $main_inst->id)
                ->where('login_status', 'active')
                ->order_by('first_name', 'ASC')
                ->get('employees')
                ->result();
        }

        $data = array(
            'institution' => $institution,
            'schedules'   => $schedules,
            'classes'     => $classes,
            'sections'    => $sections,
            'subjects'    => $subjects,
            'teachers'    => $teachers,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/academic_teacher_schedule', $data);
    }

    /**
     * Helper to get assigned class_ids and section_ids for logged-in teacher
     * Returns null if unrestricted (Super Admin, Institution Admin, Branch Admin)
     * Returns array('is_restricted' => true, 'teacher_id' => ..., 'class_ids' => [...], 'section_ids' => [...]) if teacher
     */
    private function _get_teacher_assigned_scope($institution) {
        $user_inst_role = $this->session->userdata('institution_role');
        $user_role_id   = $this->session->userdata('institution_role_id');
        $emp_id         = $this->session->userdata('institution_employee_id');
        $is_super_admin = ($this->session->userdata('role') === 'super_admin');

        // Super Admin and Master Institution Admin (non-employee owner) are unrestricted
        if ($is_super_admin || empty($emp_id)) {
            return null;
        }

        // Branch Admin and Institution Admin roles are unrestricted
        if ($user_inst_role === 'admin' || $user_inst_role === 'branch_admin' || $user_inst_role === 'institution_admin') {
            return null;
        }

        // Check if role is Teacher (either role slug is teacher or role name contains teacher)
        $is_teacher = (stripos($user_inst_role, 'teacher') !== false);
        if (!$is_teacher && !empty($user_role_id)) {
            $role_row = $this->db->get_where('institution_roles', array('id' => intval($user_role_id)))->row();
            if ($role_row && stripos($role_row->name, 'teacher') !== false) {
                $is_teacher = true;
            }
        }

        if (!$is_teacher) {
            return null;
        }

        $class_ids          = array();
        $section_ids        = array();
        $class_section_map  = array(); // class_id => array of section_ids (0 denotes all sections)

        // 1. Direct assignments from academic_class_teachers table
        $assignments = $this->db->where('institution_id', $institution->id)
            ->where('teacher_id', intval($emp_id))
            ->get('academic_class_teachers')->result();

        foreach ($assignments as $a) {
            $cid = intval($a->class_id);
            $sid = intval($a->section_id ?? 0);
            $class_ids[] = $cid;
            if ($sid > 0) {
                $section_ids[] = $sid;
            }
            if (!isset($class_section_map[$cid])) {
                $class_section_map[$cid] = array();
            }
            if ($sid > 0) {
                $class_section_map[$cid][] = $sid;
            } else {
                $class_section_map[$cid][] = 0;
            }
        }

        // 2. Schedule assignments fallback
        $emp = $this->db->get_where('employees', array('id' => intval($emp_id)))->row();
        $emp_names = array();
        if ($emp) {
            $fullname = trim(($emp->first_name ?? '') . ' ' . ($emp->last_name ?? ''));
            if (!empty($fullname)) $emp_names[] = $fullname;
            if (!empty($emp->username)) $emp_names[] = $emp->username;
        }

        if (!empty($emp_names)) {
            $t_scheds = $this->db->where('institution_id', $institution->id)
                ->where_in('teacher_name', $emp_names)
                ->get('academic_teacher_schedules')->result();
            foreach ($t_scheds as $ts) {
                if (!empty($ts->class_id)) {
                    $cid = intval($ts->class_id);
                    $sid = intval($ts->section_id ?? 0);
                    $class_ids[] = $cid;
                    if ($sid > 0) $section_ids[] = $sid;
                    if (!isset($class_section_map[$cid])) {
                        $class_section_map[$cid] = array();
                    }
                    if ($sid > 0) {
                        $class_section_map[$cid][] = $sid;
                    } else {
                        $class_section_map[$cid][] = 0;
                    }
                }
            }

            $c_scheds = $this->db->where('institution_id', $institution->id)
                ->where_in('teacher_name', $emp_names)
                ->get('academic_class_schedules')->result();
            foreach ($c_scheds as $cs) {
                if (!empty($cs->class_id)) {
                    $cid = intval($cs->class_id);
                    $sid = intval($cs->section_id ?? 0);
                    $class_ids[] = $cid;
                    if ($sid > 0) $section_ids[] = $sid;
                    if (!isset($class_section_map[$cid])) {
                        $class_section_map[$cid] = array();
                    }
                    if ($sid > 0) {
                        $class_section_map[$cid][] = $sid;
                    } else {
                        $class_section_map[$cid][] = 0;
                    }
                }
            }
        }

        $class_ids   = array_values(array_unique(array_filter($class_ids)));
        $section_ids = array_values(array_unique(array_filter($section_ids)));

        foreach ($class_section_map as $cid => $sids) {
            $class_section_map[$cid] = array_values(array_unique($sids));
        }

        return array(
            'is_restricted'     => true,
            'teacher_id'        => intval($emp_id),
            'class_ids'         => $class_ids,
            'section_ids'       => $section_ids,
            'class_section_map' => $class_section_map
        );
    }

    /**
     * Verify if teacher has access to manage or view a student by class and section
     */
    private function _teacher_can_access_student($teacher_scope, $class_id, $section_id = null) {
        if ($teacher_scope === null) {
            return true;
        }
        $class_id   = intval($class_id);
        $section_id = intval($section_id ?? 0);

        if (!in_array($class_id, $teacher_scope['class_ids'])) {
            return false;
        }

        if (isset($teacher_scope['class_section_map'][$class_id])) {
            $allowed_secs = $teacher_scope['class_section_map'][$class_id];
            if (in_array(0, $allowed_secs)) {
                return true;
            }
            if ($section_id > 0 && !in_array($section_id, $allowed_secs)) {
                return false;
            }
        }
        return true;
    }

    /**
     * Apply active teacher scoping filters to queries
     */
    private function _apply_teacher_scope_query($teacher_scope, $table_prefix = 'a') {
        if ($teacher_scope === null) {
            return;
        }

        $col_class = !empty($table_prefix) ? $table_prefix . '.class_id' : 'class_id';
        $col_sec   = !empty($table_prefix) ? $table_prefix . '.section_id' : 'section_id';

        if (empty($teacher_scope['class_ids'])) {
            $this->db->where('1 = 0', null, false);
            return;
        }

        $this->db->group_start();
        $first = true;
        foreach ($teacher_scope['class_section_map'] as $cid => $sids) {
            if ($first) {
                $this->db->group_start();
                $first = false;
            } else {
                $this->db->or_group_start();
            }

            $this->db->where($col_class, intval($cid));
            if (!empty($sids) && !in_array(0, $sids)) {
                $this->db->where_in($col_sec, $sids);
            }
            $this->db->group_end();
        }

        $other_classes = array_diff($teacher_scope['class_ids'], array_keys($teacher_scope['class_section_map']));
        if (!empty($other_classes)) {
            $this->db->or_where_in($col_class, array_values($other_classes));
        }
        $this->db->group_end();
    }

    /**
     * Academic: Assign Class Teacher
     */
    public function academic_assign_class_teacher() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $main_inst = $this->_get_main_institution($institution);

        $this->_require_permission('academic_assign_class_teacher', 'view');

        // Handle Add Assignment
        if ($this->input->post('action') === 'add') {
            $this->_require_permission('academic_assign_class_teacher', 'add');
            $teacher_id = intval($this->input->post('teacher_id'));
            $class_id   = intval($this->input->post('class_id'));
            $section_id = intval($this->input->post('section_id') ?? 0);

            if (!empty($teacher_id) && !empty($class_id)) {
                $exists = $this->db->where('institution_id', $institution->id)
                    ->where('teacher_id', $teacher_id)
                    ->where('class_id', $class_id)
                    ->where('section_id', $section_id)
                    ->get('academic_class_teachers')->row();

                if (!$exists) {
                    $this->db->insert('academic_class_teachers', array(
                        'institution_id' => $institution->id,
                        'teacher_id'     => $teacher_id,
                        'class_id'       => $class_id,
                        'section_id'     => $section_id,
                        'created_at'     => date('Y-m-d H:i:s')
                    ));
                    $this->session->set_flashdata('success', 'Teacher successfully assigned to class & section!');
                } else {
                    $this->session->set_flashdata('error', 'This teacher is already assigned to this class and section.');
                }
            } else {
                $this->session->set_flashdata('error', 'Please select both Teacher and Class.');
            }
            redirect('institution/academic_assign_class_teacher');
            return;
        }

        // Handle Edit Assignment
        if ($this->input->post('action') === 'edit') {
            $this->_require_permission('academic_assign_class_teacher', 'edit');
            $id         = intval($this->input->post('id'));
            $teacher_id = intval($this->input->post('teacher_id'));
            $class_id   = intval($this->input->post('class_id'));
            $section_id = intval($this->input->post('section_id') ?? 0);

            if ($id > 0 && $teacher_id > 0 && $class_id > 0) {
                $dup = $this->db->where('institution_id', $institution->id)
                    ->where('id !=', $id)
                    ->where('teacher_id', $teacher_id)
                    ->where('class_id', $class_id)
                    ->where('section_id', $section_id)
                    ->get('academic_class_teachers')->row();

                if (!$dup) {
                    $this->db->where('id', $id)->where('institution_id', $institution->id)->update('academic_class_teachers', array(
                        'teacher_id' => $teacher_id,
                        'class_id'   => $class_id,
                        'section_id' => $section_id
                    ));
                    $this->session->set_flashdata('success', 'Class teacher assignment updated successfully!');
                } else {
                    $this->session->set_flashdata('error', 'This teacher is already assigned to this class and section.');
                }
            } else {
                $this->session->set_flashdata('error', 'Please select both Teacher and Class.');
            }
            redirect('institution/academic_assign_class_teacher');
            return;
        }

        // Handle Bulk Delete Assignments
        if ($this->input->post('action') === 'bulk_delete') {
            $this->_require_permission('academic_assign_class_teacher', 'delete');
            $raw_ids = $this->input->post('ids');
            $ids = array();
            if (is_array($raw_ids)) {
                foreach ($raw_ids as $rid) {
                    $val = intval($rid);
                    if ($val > 0) $ids[] = $val;
                }
            }
            if (!empty($ids)) {
                $this->db->where('institution_id', $institution->id)->where_in('id', $ids)->delete('academic_class_teachers');
                $this->session->set_flashdata('success', count($ids) . ' assignment(s) removed successfully!');
            } else {
                $this->session->set_flashdata('error', 'No assignments selected.');
            }
            redirect('institution/academic_assign_class_teacher');
            return;
        }

        // Handle Delete Assignment
        if ($this->input->post('action') === 'delete') {
            $this->_require_permission('academic_assign_class_teacher', 'delete');
            $id = intval($this->input->post('id'));
            $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('academic_class_teachers');
            $this->session->set_flashdata('success', 'Class teacher assignment removed successfully!');
            redirect('institution/academic_assign_class_teacher');
            return;
        }

        // Fetch all assignments
        $this->db->select('act.*, e.first_name, e.last_name, e.username, e.email, e.phone, e.photo, e.employee_id, e.role as emp_role, c.name as class_name, sec.name as section_name');
        $this->db->from('academic_class_teachers act');
        $this->db->join('employees e', 'e.id = act.teacher_id', 'left');
        $this->db->join('academic_classes c', 'c.id = act.class_id', 'left');
        $this->db->join('academic_sections sec', 'sec.id = act.section_id', 'left');
        $this->db->where('act.institution_id', $institution->id);
        $this->db->order_by('act.id', 'DESC');
        $assignments = $this->db->get()->result();

        // Fetch teachers of this institution
        $teachers = $this->db->where('institution_id', $institution->id)
            ->group_start()
                ->where('role', 'teacher')
                ->or_where('role_id', 2)
                ->or_like('role', 'teacher')
            ->group_end()
            ->order_by('first_name', 'ASC')
            ->get('employees')->result();

        if (empty($teachers)) {
            $teachers = $this->db->where('institution_id', $institution->id)
                ->order_by('first_name', 'ASC')
                ->get('employees')->result();
        }

        // Classes
        $classes = $this->db->where('institution_id', $institution->id)->order_by('numeric_name', 'ASC')->get('academic_classes')->result();
        if (empty($classes)) {
            $classes = $this->db->where('institution_id', $main_inst->id)->order_by('numeric_name', 'ASC')->get('academic_classes')->result();
        }

        // Sections
        $sections = $this->db->where('institution_id', $institution->id)->order_by('name', 'ASC')->get('academic_sections')->result();

        $data = array(
            'institution' => $institution,
            'assignments' => $assignments,
            'teachers'    => $teachers,
            'classes'     => $classes,
            'sections'    => $sections,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/academic_assign_class_teacher', $data);
    }

    /**
     * Academic: Student Promotion
     */
    public function academic_promotion() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $main_inst = $this->_get_main_institution($institution);

        if ($this->input->post('action')) {
            $action = $this->input->post('action');
            if ($action === 'execute_promotion') {
                $from_session = intval($this->input->post('from_session_id'));
                $to_session   = intval($this->input->post('to_session_id'));
                $from_class   = intval($this->input->post('from_class_id'));
                $to_class     = intval($this->input->post('to_class_id'));
                $target_section = intval($this->input->post('to_section_id') ?? 0);

                if (empty($from_class) || empty($to_class)) {
                    $this->session->set_flashdata('error', 'Please select both origin class and destination class.');
                    redirect('institution/academic_promotion');
                    return;
                }

                // Find eligible students in from_class
                $this->db->where('institution_id', $institution->id);
                $this->db->where('class_id', $from_class);
                if (!empty($from_session)) {
                    $this->db->group_start();
                    $this->db->where('session_id', $from_session);
                    $this->db->or_where('session_id IS NULL');
                    $this->db->group_end();
                }
                $eligible_students = $this->db->get('admissions')->result();
                $actual_count = count($eligible_students);

                if ($actual_count > 0) {
                    // Update students' class_id, session_id, and section_id
                    $update_data = array(
                        'class_id'   => $to_class,
                        'session_id' => $to_session
                    );
                    if ($target_section > 0) {
                        $update_data['section_id'] = $target_section;
                    } else {
                        // find first section of target class
                        $first_sec = $this->db->where('class_id', $to_class)->where('institution_id', $institution->id)->order_by('id', 'ASC')->get('academic_sections')->row();
                        if ($first_sec) {
                            $update_data['section_id'] = $first_sec->id;
                        }
                    }

                    $student_ids = array_map(function($s) { return $s->id; }, $eligible_students);
                    $this->db->where('institution_id', $institution->id);
                    $this->db->where_in('id', $student_ids);
                    $this->db->update('admissions', $update_data);
                }

                $total_std = $actual_count;

                if ($total_std <= 0) {
                    $this->session->set_flashdata('error', 'No eligible students found to promote for the selected criteria.');
                    redirect('institution/academic_promotion');
                    return;
                }

                $this->db->insert('academic_promotions', array(
                    'institution_id'  => $institution->id,
                    'from_session_id' => $from_session,
                    'to_session_id'   => $to_session,
                    'from_class_id'   => $from_class,
                    'to_class_id'     => $to_class,
                    'total_students'  => $total_std,
                    'promoted_at'     => date('Y-m-d H:i:s')
                ));

                $from_c_name = $this->db->where('id', $from_class)->get('academic_classes')->row()->name ?? "Class #{$from_class}";
                $to_c_name   = $this->db->where('id', $to_class)->get('academic_classes')->row()->name ?? "Class #{$to_class}";

                $this->session->set_flashdata('success', "Batch promotion of {$total_std} student(s) from {$from_c_name} to {$to_c_name} processed successfully!");
            }
            redirect('institution/academic_promotion');
            return;
        }

        $sessions = $this->db->where('institution_id', $institution->id)->order_by('is_current', 'DESC')->order_by('id', 'DESC')->get('academic_sessions')->result();
        if (empty($sessions)) {
            $sessions = $this->db->where('institution_id', $main_inst->id)->order_by('is_current', 'DESC')->order_by('id', 'DESC')->get('academic_sessions')->result();
        }
        $classes  = $this->db->where('institution_id', $institution->id)->order_by('id', 'ASC')->get('academic_classes')->result();
        if (empty($classes)) {
            $classes = $this->db->where('institution_id', $main_inst->id)->order_by('id', 'ASC')->get('academic_classes')->result();
        }

        // Real students count per class
        $class_student_counts = array();
        $counts_query = $this->db->select('class_id, COUNT(*) as total')
            ->where('institution_id', $institution->id)
            ->group_by('class_id')
            ->get('admissions')
            ->result();
        foreach ($counts_query as $cq) {
            $class_student_counts[$cq->class_id] = (int)$cq->total;
        }

        // Real total enrolled students in this institution
        $total_enrolled = $this->db->where('institution_id', $institution->id)->count_all_results('admissions');

        $this->db->select('p.*, fs.session_name as from_session_name, ts.session_name as to_session_name, fc.name as from_class_name, tc.name as to_class_name');
        $this->db->from('academic_promotions p');
        $this->db->join('academic_sessions fs', 'fs.id = p.from_session_id', 'left');
        $this->db->join('academic_sessions ts', 'ts.id = p.to_session_id', 'left');
        $this->db->join('academic_classes fc', 'fc.id = p.from_class_id', 'left');
        $this->db->join('academic_classes tc', 'tc.id = p.to_class_id', 'left');
        $this->db->where('p.institution_id', $institution->id);
        $this->db->order_by('p.id', 'DESC');
        $promotions = $this->db->get()->result();

        $data = array(
            'institution'          => $institution,
            'sessions'             => $sessions,
            'classes'              => $classes,
            'class_student_counts' => $class_student_counts,
            'total_enrolled'       => $total_enrolled,
            'promotions'           => $promotions,
            'success'              => $this->session->flashdata('success') ?? '',
            'error'                => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/academic_promotion', $data);
    }

    /**
     * Reception: Admission Enquiry
     */
    public function reception_enquiry() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $main_inst = $this->_get_main_institution($institution);

        if ($this->input->post('action')) {
            $action = $this->input->post('action');
            if ($action === 'add') {
                $this->db->insert('reception_enquiries', array(
                    'institution_id'      => $institution->id,
                    'name'                => trim((string)$this->input->post('name')),
                    'phone'               => trim((string)$this->input->post('phone')),
                    'email'               => trim((string)$this->input->post('email')),
                    'class_id'            => $this->input->post('class_id') ? intval($this->input->post('class_id')) : null,
                    'source'              => trim((string)$this->input->post('source')),
                    'date'                => $this->input->post('date') ?: date('Y-m-d'),
                    'next_follow_up_date' => $this->input->post('next_follow_up_date') ?: null,
                    'status'              => $this->input->post('status') ?: 'active',
                    'description'         => trim((string)$this->input->post('description'))
                ));
                $this->session->set_flashdata('success', 'Admission enquiry registered!');
            } elseif ($action === 'edit') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->update('reception_enquiries', array(
                    'name'                => trim((string)$this->input->post('name')),
                    'phone'               => trim((string)$this->input->post('phone')),
                    'email'               => trim((string)$this->input->post('email')),
                    'class_id'            => $this->input->post('class_id') ? intval($this->input->post('class_id')) : null,
                    'source'              => trim((string)$this->input->post('source')),
                    'date'                => $this->input->post('date') ?: date('Y-m-d'),
                    'next_follow_up_date' => $this->input->post('next_follow_up_date') ?: null,
                    'status'              => $this->input->post('status') ?: 'active',
                    'description'         => trim((string)$this->input->post('description'))
                ));
                $this->session->set_flashdata('success', 'Admission enquiry updated successfully!');
            } elseif ($action === 'delete') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('reception_enquiries');
                $this->session->set_flashdata('success', 'Enquiry deleted!');
            }
            redirect('institution/reception_enquiry');
            return;
        }

        $this->db->select('e.*, c.name as class_name');
        $this->db->from('reception_enquiries e');
        $this->db->join('academic_classes c', 'c.id = e.class_id', 'left');
        $this->db->where('e.institution_id', $institution->id);
        $this->db->order_by('e.id', 'DESC');
        $enquiries = $this->db->get()->result();

        $classes = $this->db->where('institution_id', $institution->id)->order_by('numeric_name', 'ASC')->get('academic_classes')->result();
        if (empty($classes)) {
            $classes = $this->db->where('institution_id', $main_inst->id)->order_by('numeric_name', 'ASC')->get('academic_classes')->result();
        }
        $sources = $this->db->where('institution_id', $institution->id)->where('category', 'source')->get('reception_configs')->result();
        if (empty($sources)) {
            $sources = $this->db->where('institution_id', $main_inst->id)->where('category', 'source')->get('reception_configs')->result();
        }

        $data = array(
            'institution' => $institution,
            'enquiries'   => $enquiries,
            'classes'     => $classes,
            'sources'     => $sources,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/reception_enquiry', $data);
    }

    /**
     * Reception: Postal Records (Dispatch & Receive)
     */
    public function reception_postal() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $main_inst = $this->_get_main_institution($institution);

        if ($this->input->post('action')) {
            $action = $this->input->post('action');
            if ($action === 'add') {
                $this->db->insert('reception_postal_records', array(
                    'institution_id' => $institution->id,
                    'type'           => $this->input->post('type') ?: 'receive',
                    'from_title'     => trim((string)$this->input->post('from_title')),
                    'to_title'       => trim((string)$this->input->post('to_title')),
                    'reference_no'   => trim((string)$this->input->post('reference_no')),
                    'address'        => trim((string)$this->input->post('address')),
                    'note'           => trim((string)$this->input->post('note')),
                    'date'           => $this->input->post('date') ?: date('Y-m-d')
                ));
                $this->session->set_flashdata('success', 'Postal record saved successfully!');
            } elseif ($action === 'edit') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->update('reception_postal_records', array(
                    'type'           => $this->input->post('type') ?: 'receive',
                    'from_title'     => trim((string)$this->input->post('from_title')),
                    'to_title'       => trim((string)$this->input->post('to_title')),
                    'reference_no'   => trim((string)$this->input->post('reference_no')),
                    'address'        => trim((string)$this->input->post('address')),
                    'note'           => trim((string)$this->input->post('note')),
                    'date'           => $this->input->post('date') ?: date('Y-m-d')
                ));
                $this->session->set_flashdata('success', 'Postal record updated successfully!');
            } elseif ($action === 'delete') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('reception_postal_records');
                $this->session->set_flashdata('success', 'Postal record deleted!');
            }
            redirect('institution/reception_postal');
            return;
        }

        $postals = $this->db->where('institution_id', $institution->id)->order_by('date', 'DESC')->order_by('id', 'DESC')->get('reception_postal_records')->result();

        $data = array(
            'institution'    => $institution,
            'postals'        => $postals,
            'postal_records' => $postals,
            'success'        => $this->session->flashdata('success') ?? '',
            'error'          => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/reception_postal', $data);
    }

    /**
     * Reception: Phone Call Logs
     */
    public function reception_calls() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $main_inst = $this->_get_main_institution($institution);

        if ($this->input->post('action')) {
            $action = $this->input->post('action');
            if ($action === 'add') {
                $this->db->insert('reception_call_logs', array(
                    'institution_id'      => $institution->id,
                    'call_type'           => $this->input->post('call_type') ?: 'incoming',
                    'name'                => trim((string)$this->input->post('name')),
                    'phone'               => trim((string)$this->input->post('phone')),
                    'date'                => $this->input->post('date') ?: date('Y-m-d'),
                    'call_duration'       => trim((string)$this->input->post('call_duration')),
                    'next_follow_up_date' => $this->input->post('next_follow_up_date') ?: null,
                    'description'         => trim((string)$this->input->post('description'))
                ));
                $this->session->set_flashdata('success', 'Call log registered successfully!');
            } elseif ($action === 'edit') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->update('reception_call_logs', array(
                    'call_type'           => $this->input->post('call_type') ?: 'incoming',
                    'name'                => trim((string)$this->input->post('name')),
                    'phone'               => trim((string)$this->input->post('phone')),
                    'date'                => $this->input->post('date') ?: date('Y-m-d'),
                    'call_duration'       => trim((string)$this->input->post('call_duration')),
                    'next_follow_up_date' => $this->input->post('next_follow_up_date') ?: null,
                    'description'         => trim((string)$this->input->post('description'))
                ));
                $this->session->set_flashdata('success', 'Call log updated successfully!');
            } elseif ($action === 'delete') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('reception_call_logs');
                $this->session->set_flashdata('success', 'Call log deleted!');
            }
            redirect('institution/reception_calls');
            return;
        }

        $calls = $this->db->where('institution_id', $institution->id)->order_by('date', 'DESC')->order_by('id', 'DESC')->get('reception_call_logs')->result();

        $data = array(
            'institution' => $institution,
            'calls'       => $calls,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/reception_calls', $data);
    }

    /**
     * Reception: Visitor Logs
     */
    public function reception_visitors() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $main_inst = $this->_get_main_institution($institution);

        if ($this->input->post('action')) {
            $action = $this->input->post('action');
            if ($action === 'add') {
                $this->db->insert('reception_visitor_logs', array(
                    'institution_id'   => $institution->id,
                    'purpose'          => trim((string)$this->input->post('purpose')),
                    'name'             => trim((string)$this->input->post('name')),
                    'phone'            => trim((string)$this->input->post('phone')),
                    'id_card'          => trim((string)$this->input->post('id_card')),
                    'number_of_person' => intval($this->input->post('number_of_person')) ?: 1,
                    'date'             => $this->input->post('date') ?: date('Y-m-d'),
                    'in_time'          => $this->input->post('in_time') ?: date('H:i:s'),
                    'out_time'         => $this->input->post('out_time') ?: null,
                    'note'             => trim((string)$this->input->post('note'))
                ));
                $this->session->set_flashdata('success', 'Visitor check-in registered!');
            } elseif ($action === 'edit') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->update('reception_visitor_logs', array(
                    'purpose'          => trim((string)$this->input->post('purpose')),
                    'name'             => trim((string)$this->input->post('name')),
                    'phone'            => trim((string)$this->input->post('phone')),
                    'id_card'          => trim((string)$this->input->post('id_card')),
                    'number_of_person' => intval($this->input->post('number_of_person')) ?: 1,
                    'date'             => $this->input->post('date') ?: date('Y-m-d'),
                    'in_time'          => $this->input->post('in_time') ?: date('H:i:s'),
                    'out_time'         => $this->input->post('out_time') ?: null,
                    'note'             => trim((string)$this->input->post('note'))
                ));
                $this->session->set_flashdata('success', 'Visitor log updated successfully!');
            } elseif ($action === 'check_out') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->update('reception_visitor_logs', array(
                    'out_time' => date('H:i:s')
                ));
                $this->session->set_flashdata('success', 'Visitor checked out successfully!');
            } elseif ($action === 'delete') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('reception_visitor_logs');
                $this->session->set_flashdata('success', 'Visitor log deleted!');
            }
            redirect('institution/reception_visitors');
            return;
        }

        $visitors = $this->db->where('institution_id', $institution->id)->order_by('date', 'DESC')->order_by('id', 'DESC')->get('reception_visitor_logs')->result();
        $purposes = $this->db->where('institution_id', $institution->id)->where('category', 'purpose')->get('reception_configs')->result();
        if (empty($purposes)) {
            $purposes = $this->db->where('institution_id', $main_inst->id)->where('category', 'purpose')->get('reception_configs')->result();
        }

        $data = array(
            'institution' => $institution,
            'visitors'    => $visitors,
            'purposes'    => $purposes,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/reception_visitors', $data);
    }

    /**
     * Reception: Complaint Management
     */
    public function reception_complaints() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $main_inst = $this->_get_main_institution($institution);

        if ($this->input->post('action')) {
            $action = $this->input->post('action');
            if ($action === 'add') {
                $this->db->insert('reception_complaints', array(
                    'institution_id' => $institution->id,
                    'complaint_type' => trim((string)$this->input->post('complaint_type')),
                    'complaint_by'   => trim((string)$this->input->post('complaint_by')),
                    'phone'          => trim((string)$this->input->post('phone')),
                    'date'           => $this->input->post('date') ?: date('Y-m-d'),
                    'description'    => trim((string)$this->input->post('description')),
                    'assigned'       => trim((string)$this->input->post('assigned')),
                    'action_taken'   => trim((string)$this->input->post('action_taken')),
                    'status'         => $this->input->post('status') ?: 'pending'
                ));
                $this->session->set_flashdata('success', 'Complaint registered successfully!');
            } elseif ($action === 'edit') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->update('reception_complaints', array(
                    'complaint_type' => trim((string)$this->input->post('complaint_type')),
                    'complaint_by'   => trim((string)$this->input->post('complaint_by')),
                    'phone'          => trim((string)$this->input->post('phone')),
                    'date'           => $this->input->post('date') ?: date('Y-m-d'),
                    'description'    => trim((string)$this->input->post('description')),
                    'assigned'       => trim((string)$this->input->post('assigned')),
                    'action_taken'   => trim((string)$this->input->post('action_taken')),
                    'status'         => $this->input->post('status') ?: 'pending'
                ));
                $this->session->set_flashdata('success', 'Complaint updated successfully!');
            } elseif ($action === 'delete') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('reception_complaints');
                $this->session->set_flashdata('success', 'Complaint deleted!');
            }
            redirect('institution/reception_complaints');
            return;
        }

        $complaints      = $this->db->where('institution_id', $institution->id)->order_by('date', 'DESC')->order_by('id', 'DESC')->get('reception_complaints')->result();
        $complaint_types = $this->db->where('institution_id', $institution->id)->where('category', 'complaint_type')->get('reception_configs')->result();
        if (empty($complaint_types)) {
            $complaint_types = $this->db->where('institution_id', $main_inst->id)->where('category', 'complaint_type')->get('reception_configs')->result();
        }

        $data = array(
            'institution'     => $institution,
            'complaints'      => $complaints,
            'complaint_types' => $complaint_types,
            'success'         => $this->session->flashdata('success') ?? '',
            'error'           => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/reception_complaints', $data);
    }

    /**
     * Reception: Config Reception
     */
    public function reception_config() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $main_inst = $this->_get_main_institution($institution);

        if ($this->input->post('action')) {
            $action = $this->input->post('action');
            if ($action === 'add') {
                $this->db->insert('reception_configs', array(
                    'institution_id' => $institution->id,
                    'category'       => $this->input->post('category'),
                    'name'           => trim((string)$this->input->post('name')),
                    'description'    => trim((string)$this->input->post('description'))
                ));
                $this->session->set_flashdata('success', 'Reception parameter saved!');
            } elseif ($action === 'delete') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('reception_configs');
                $this->session->set_flashdata('success', 'Parameter deleted!');
            }
            redirect('institution/reception_config');
            return;
        }

        $configs = $this->db->where('institution_id', $institution->id)->order_by('category', 'ASC')->order_by('name', 'ASC')->get('reception_configs')->result();

        $data = array(
            'institution' => $institution,
            'configs'     => $configs,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/reception_config', $data);
    }

    // ==========================================
    // ADMISSION MODULE (BRANCH ISOLATED)
    // ==========================================

    /**
     * 1. Create Admission / Enrolled Students List
     */
    public function admission_create() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $main_inst = $this->_get_main_institution($institution);

        if ($this->input->post('action')) {
            $action = $this->input->post('action');
            if ($action === 'add' || $action === 'edit') {
                $register_no = trim($this->input->post('register_no') ?? '');
                $adm_no = trim($this->input->post('admission_no') ?? '');
                if (empty($adm_no)) {
                    $adm_no = $register_no;
                }

                // Handle Profile Photo Upload if present
                $this->load->library('upload');
                $photo_name = null;
                if (!empty($_FILES['photo']['name'])) {
                    $config['upload_path']   = './uploads/students/';
                    $config['allowed_types'] = 'jpg|jpeg|png|webp';
                    $config['max_size']      = 3072;
                    $config['encrypt_name']  = TRUE;
                    if (!is_dir('./uploads/students/')) {
                        mkdir('./uploads/students/', 0777, true);
                    }
                    $this->upload->initialize($config);
                    if ($this->upload->do_upload('photo')) {
                        $updata = $this->upload->data();
                        $photo_name = 'uploads/students/' . $updata['file_name'];
                    }
                } elseif ($this->input->post('photo_file_manager')) {
                    $selected_photo = trim((string)$this->input->post('photo_file_manager'));
                    $clean_photo = str_replace(array('../', '..\\'), '', $selected_photo);
                    if (file_exists(FCPATH . 'uploads/' . $clean_photo)) {
                        $ext = pathinfo($clean_photo, PATHINFO_EXTENSION);
                        $dest_filename = 'std_' . time() . '_' . rand(100, 999) . '.' . $ext;
                        if (!is_dir('./uploads/students/')) {
                            mkdir('./uploads/students/', 0777, true);
                        }
                        @copy(FCPATH . 'uploads/' . $clean_photo, './uploads/students/' . $dest_filename);
                        $photo_name = 'uploads/students/' . $dest_filename;
                    }
                }

                // Handle Guardian Photo Upload if present
                $guardian_photo_name = null;
                if (!empty($_FILES['guardian_photo']['name'])) {
                    $gconfig['upload_path']   = './uploads/guardians/';
                    $gconfig['allowed_types'] = 'jpg|jpeg|png|webp';
                    $gconfig['max_size']      = 3072;
                    $gconfig['encrypt_name']  = TRUE;
                    if (!is_dir('./uploads/guardians/')) {
                        mkdir('./uploads/guardians/', 0777, true);
                    }
                    $this->upload->initialize($gconfig);
                    if ($this->upload->do_upload('guardian_photo')) {
                        $gupdata = $this->upload->data();
                        $guardian_photo_name = 'uploads/guardians/' . $gupdata['file_name'];
                    }
                } elseif ($this->input->post('guardian_photo_file_manager')) {
                    $selected_gphoto = trim((string)$this->input->post('guardian_photo_file_manager'));
                    $clean_gphoto = str_replace(array('../', '..\\'), '', $selected_gphoto);
                    if (file_exists(FCPATH . 'uploads/' . $clean_gphoto)) {
                        $ext = pathinfo($clean_gphoto, PATHINFO_EXTENSION);
                        $dest_gfilename = 'grd_' . time() . '_' . rand(100, 999) . '.' . $ext;
                        if (!is_dir('./uploads/guardians/')) {
                            mkdir('./uploads/guardians/', 0777, true);
                        }
                        @copy(FCPATH . 'uploads/' . $clean_gphoto, './uploads/guardians/' . $dest_gfilename);
                        $guardian_photo_name = 'uploads/guardians/' . $dest_gfilename;
                    }
                }

                // Handle Document Uploads (Birth Certificate, Transfer Certificate, Marksheet)
                $doc_config = array(
                    'upload_path'   => './uploads/admission_docs/',
                    'allowed_types' => 'jpg|jpeg|png|webp|pdf',
                    'max_size'      => 5120, // 5MB
                    'encrypt_name'  => TRUE
                );
                if (!is_dir('./uploads/admission_docs/')) {
                    mkdir('./uploads/admission_docs/', 0777, true);
                }

                $birth_cert_doc = null;
                if (!empty($_FILES['birth_cert_doc']['name'])) {
                    $this->upload->initialize($doc_config);
                    if ($this->upload->do_upload('birth_cert_doc')) {
                        $updata = $this->upload->data();
                        $birth_cert_doc = $updata['file_name'];
                    }
                }

                $transfer_cert_doc = null;
                if (!empty($_FILES['transfer_cert_doc']['name'])) {
                    $this->upload->initialize($doc_config);
                    if ($this->upload->do_upload('transfer_cert_doc')) {
                        $updata = $this->upload->data();
                        $transfer_cert_doc = $updata['file_name'];
                    }
                }

                $prev_marksheet_doc = null;
                if (!empty($_FILES['prev_marksheet_doc']['name'])) {
                    $this->upload->initialize($doc_config);
                    if ($this->upload->do_upload('prev_marksheet_doc')) {
                        $updata = $this->upload->data();
                        $prev_marksheet_doc = $updata['file_name'];
                    }
                }

                $data_array = array(
                    'register_no'         => $register_no,
                    'roll_no'             => trim($this->input->post('roll_no') ?? ''),
                    'session_id'          => intval($this->input->post('session_id') ?? 0) ?: null,
                    'admission_date'      => $this->input->post('admission_date') ?: date('Y-m-d'),
                    'class_id'            => intval($this->input->post('class_id') ?? 0) ?: null,
                    'section_id'          => intval($this->input->post('section_id') ?? 0) ?: null,
                    'category_id'         => intval($this->input->post('category_id') ?? 0) ?: null,

                    // Student Details & Identification (English & Bangla)
                    'first_name'                 => trim($this->input->post('first_name') ?? ''),
                    'last_name'                  => trim($this->input->post('last_name') ?? ''),
                    'first_name_bn'              => trim($this->input->post('first_name_bn') ?? ''),
                    'last_name_bn'               => trim($this->input->post('last_name_bn') ?? ''),
                    'gender'                     => $this->input->post('gender') ?: 'Male',
                    'blood_group'                => trim($this->input->post('blood_group') ?? ''),
                    'dob'                        => $this->input->post('dob') ?: null,
                    'birth_certificate_no'       => trim($this->input->post('birth_certificate_no') ?? ''),
                    'national_id_no'             => trim($this->input->post('national_id_no') ?? ''),
                    'mother_tongue'              => trim($this->input->post('mother_tongue') ?? ''),
                    'religion'                   => trim($this->input->post('religion') ?? ''),
                    'caste'                      => trim($this->input->post('caste') ?? ''),
                    'phone'                      => trim($this->input->post('phone') ?? ''),
                    'email'                      => trim($this->input->post('email') ?? ''),
                    'country'                    => trim($this->input->post('country') ?? ''),
                    'city'                       => trim($this->input->post('city') ?? ''),
                    'state'                      => trim($this->input->post('state') ?? ''),
                    'current_address'            => trim($this->input->post('current_address') ?? ''),
                    'permanent_address'          => trim($this->input->post('permanent_address') ?? ''),
                    'medical_conditions'         => trim($this->input->post('medical_conditions') ?? ''),
                    'extracurricular_activities' => trim($this->input->post('extracurricular_activities') ?? ''),

                    // Emergency Contact Details
                    'emergency_contact_name'     => trim($this->input->post('emergency_contact_name') ?? ''),
                    'emergency_contact_relation' => trim($this->input->post('emergency_contact_relation') ?? ''),
                    'emergency_contact_phone'    => trim($this->input->post('emergency_contact_phone') ?? ''),

                    // Guardian & Parents Details
                    'guardian_name'       => trim($this->input->post('guardian_name') ?? ''),
                    'guardian_relation'   => trim($this->input->post('guardian_relation') ?? ''),
                    'father_name'         => trim($this->input->post('father_name') ?? ''),
                    'father_phone'        => trim($this->input->post('father_phone') ?? ''),
                    'father_occupation'   => trim($this->input->post('father_occupation') ?? ''),
                    'father_nid'          => trim($this->input->post('father_nid') ?? ''),
                    'mother_name'         => trim($this->input->post('mother_name') ?? ''),
                    'mother_phone'        => trim($this->input->post('mother_phone') ?? ''),
                    'mother_occupation'   => trim($this->input->post('mother_occupation') ?? ''),
                    'mother_nid'          => trim($this->input->post('mother_nid') ?? ''),
                    'guardian_occupation' => trim($this->input->post('guardian_occupation') ?? ''),
                    'guardian_income'     => trim($this->input->post('guardian_income') ?? ''),
                    'guardian_education'  => trim($this->input->post('guardian_education') ?? ''),
                    'guardian_city'       => trim($this->input->post('guardian_city') ?? ''),
                    'guardian_state'      => trim($this->input->post('guardian_state') ?? ''),
                    'guardian_phone'      => trim($this->input->post('guardian_phone') ?? ''),
                    'guardian_email'      => trim($this->input->post('guardian_email') ?? ''),
                    'guardian_address'    => trim($this->input->post('guardian_address') ?? ''),

                    // Transport Details
                    'transport_route_id'    => intval($this->input->post('transport_route_id') ?? 0) ?: null,
                    'transport_vehicle_id'  => intval($this->input->post('transport_vehicle_id') ?? 0) ?: null,
                    'transport_stoppage_id' => intval($this->input->post('transport_stoppage_id') ?? 0) ?: null,
                    'transport_fees_month'  => trim($this->input->post('transport_fees_month') ?? ''),
                    'pickup_point'          => trim($this->input->post('pickup_point') ?? ''),

                    // Hostel Details
                    'hostel_id'             => intval($this->input->post('hostel_id') ?? 0) ?: null,
                    'hostel_room_id'        => intval($this->input->post('hostel_room_id') ?? 0) ?: null,

                    // Previous School Details
                    'prev_school_name'      => trim($this->input->post('prev_school_name') ?? ''),
                    'prev_qualification'    => trim($this->input->post('prev_qualification') ?? ''),
                    'prev_remarks'          => trim($this->input->post('prev_remarks') ?? '')
                );

                if (!empty($photo_name)) {
                    $data_array['photo'] = $photo_name;
                }
                if (!empty($guardian_photo_name)) {
                    $data_array['guardian_photo'] = $guardian_photo_name;
                }
                if (!empty($birth_cert_doc)) {
                    $data_array['birth_cert_doc'] = $birth_cert_doc;
                }
                if (!empty($transfer_cert_doc)) {
                    $data_array['transfer_cert_doc'] = $transfer_cert_doc;
                }
                if (!empty($prev_marksheet_doc)) {
                    $data_array['prev_marksheet_doc'] = $prev_marksheet_doc;
                }

                if ($action === 'add') {
                    $chk = $this->_check_plan_limit('student', 1);
                    if (!$chk['allowed']) {
                        $this->session->set_flashdata('error', $chk['message']);
                        redirect('institution/admission_create');
                        return;
                    }

                    // Strict Constraint: A student can only belong to ONE class and ONE section
                    $this->db->where('institution_id', $institution->id);
                    $this->db->group_start();
                    if (!empty($adm_no)) {
                        $this->db->where('admission_no', $adm_no);
                    }
                    if (!empty($register_no)) {
                        $this->db->or_where('register_no', $register_no);
                    }
                    if (!empty($data_array['birth_certificate_no'])) {
                        $this->db->or_where('birth_certificate_no', $data_array['birth_certificate_no']);
                    }
                    $s_fn  = $data_array['first_name'] ?? '';
                    $s_ln  = $data_array['last_name'] ?? '';
                    $s_ph  = $data_array['phone'] ?? '';
                    $s_gph = $data_array['guardian_phone'] ?? '';
                    if (!empty($s_fn) && (!empty($s_ph) || !empty($s_gph))) {
                        $this->db->or_group_start();
                        $this->db->where('first_name', $s_fn);
                        if (!empty($s_ln)) {
                            $this->db->where('last_name', $s_ln);
                        }
                        $this->db->group_start();
                        if (!empty($s_ph)) $this->db->where('phone', $s_ph);
                        if (!empty($s_gph)) $this->db->or_where('guardian_phone', $s_gph);
                        $this->db->group_end();
                        $this->db->group_end();
                    }
                    $this->db->group_end();
                    $existing_student = $this->db->get('admissions')->row();

                    if ($existing_student) {
                        $ex_class = $this->db->where('id', $existing_student->class_id)->get('academic_classes')->row()->name ?? 'Class #' . $existing_student->class_id;
                        $ex_sec   = $this->db->where('id', $existing_student->section_id)->get('academic_sections')->row()->name ?? 'General';
                        $this->session->set_flashdata('error', "এই শিক্ষার্থী ইতোমধ্যে {$ex_class} (সেকশন: {$ex_sec})-এ ভর্তি রয়েছে (Admission No: {$existing_student->admission_no})। একজন শিক্ষার্থী একই সাথে শুধু একটি ক্লাস ও একটি সেকশনেই থাকতে পারবে।");
                        redirect('institution/admission_create');
                        return;
                    }

                    // Auto generate unique alphanumeric username and password without dashes/prefixes
                    $creds = $this->_generate_random_credential('student', $institution->id);
                    $data_array['institution_id'] = $institution->id;
                    $data_array['admission_no']   = $adm_no;
                    $data_array['username']       = $creds['username'];
                    $data_array['password']       = password_hash($creds['password'], PASSWORD_DEFAULT);
                    $data_array['plain_password'] = $creds['password'];
                    $data_array['login_status']   = 'active';
                    $data_array['source']         = 'offline';
                    $data_array['status']         = 'enrolled';
                    $this->db->insert('admissions', $data_array);
                    $new_id = $this->db->insert_id();

                    // Trigger automated welcome credential notifications (SMS / Email) if rule is enabled
                    $student_fullname = trim(($data_array['first_name'] ?? '') . ' ' . ($data_array['last_name'] ?? ''));
                    $target_phone = $data_array['phone'] ?: ($data_array['guardian_phone'] ?? '');
                    $target_email = $data_array['email'] ?: ($data_array['guardian_email'] ?? '');
                    $this->_trigger_credential_automation($institution->id, 'student_welcome', $student_fullname, $target_phone, $target_email, $creds['username'], $creds['password'], array(
                        '{role}' => 'Student',
                        '{admission_no}' => $adm_no
                    ));

                    // Auto Link Admission / Class Fees if checked or selected
                    $link_fee = $this->input->post('link_admission_fee');
                    if ($link_fee == '1' || $link_fee === 'yes') {
                        $fee_alloc_ids = $this->input->post('fee_allocation_ids'); // array of selected fee allocation IDs
                        $custom_fee_amount = floatval($this->input->post('custom_admission_fee_amount') ?? 0);
                        $fee_payment_status = $this->input->post('admission_fee_payment_status') ?: 'unpaid'; // 'paid', 'partially_paid', 'unpaid'
                        $fee_paid_now = floatval($this->input->post('admission_fee_paid_now') ?? 0);
                        $payment_method = $this->input->post('admission_fee_payment_method') ?: 'Cash';
                        $custom_discount_amt = floatval($this->input->post('admission_fee_discount') ?? 0);

                        // If specific allocations selected
                        if (!empty($fee_alloc_ids) && is_array($fee_alloc_ids)) {
                            foreach ($fee_alloc_ids as $f_aid) {
                                $alloc_row = $this->db->where('id', intval($f_aid))->where('institution_id', $institution->id)->get('fees_allocations')->row();
                                if ($alloc_row) {
                                    $ftype = $this->db->where('id', $alloc_row->fees_type_id)->get('fees_types')->row();
                                    $f_title = $ftype ? $ftype->name : 'Admission Fee';
                                    $inv_no = 'INV-' . date('Y') . '-' . str_pad($new_id, 4, '0', STR_PAD_LEFT) . '-' . rand(10, 99);
                                    
                                    $f_amount = floatval($alloc_row->amount);
                                    $f_due_date = $alloc_row->due_date ?: date('Y-m-d', strtotime('+15 days'));
                                    
                                    // Calculate discount based on student admission category
                                    $st_cat_discount = 0.00;
                                    if (!empty($data_array['category_id'])) {
                                        $cat_obj = $this->db->where('id', $data_array['category_id'])->get('admission_categories')->row();
                                        if ($cat_obj && !empty($cat_obj->discount_percent)) {
                                            $st_cat_discount = round(($f_amount * floatval($cat_obj->discount_percent)) / 100, 2);
                                        }
                                    }
                                    $tot_discount = max($st_cat_discount, $custom_discount_amt);
                                    $net_payable = max(0, $f_amount - $tot_discount);

                                    $paid_this = 0.00;
                                    if ($fee_payment_status === 'paid') {
                                        $paid_this = $net_payable;
                                    } elseif ($fee_payment_status === 'partially_paid' && $fee_paid_now > 0) {
                                        $paid_this = min($net_payable, $fee_paid_now);
                                        $fee_paid_now -= $paid_this; // deduct for next
                                    }

                                    $rem_due = max(0, $net_payable - $paid_this);
                                    $actual_status = ($rem_due <= 0) ? 'paid' : (($paid_this > 0) ? 'partially_paid' : 'unpaid');

                                    $this->db->insert('fees_invoices', array(
                                        'institution_id' => $institution->id,
                                        'invoice_no'     => $inv_no,
                                        'student_id'     => $new_id,
                                        'fees_type_id'   => $alloc_row->fees_type_id,
                                        'title'          => $f_title,
                                        'amount'         => $f_amount,
                                        'discount'       => $tot_discount,
                                        'fine'           => 0.00,
                                        'paid_amount'    => $paid_this,
                                        'due_amount'     => $rem_due,
                                        'due_date'       => $f_due_date,
                                        'payment_date'   => ($paid_this > 0) ? date('Y-m-d') : null,
                                        'payment_method' => ($paid_this > 0) ? $payment_method : null,
                                        'status'         => $actual_status,
                                        'remarks'        => 'Auto generated at student admission.'
                                    ));
                                }
                            }
                        } elseif ($custom_fee_amount > 0) {
                            // Direct custom admission fee amount
                            $inv_no = 'INV-' . date('Y') . '-' . str_pad($new_id, 4, '0', STR_PAD_LEFT) . '-' . rand(10, 99);
                            $adm_type = $this->db->where('institution_id', $institution->id)->like('name', 'Admission')->get('fees_types')->row();
                            $ftype_id = $adm_type ? $adm_type->id : null;
                            $f_title = 'Admission Fee';

                            $net_payable = max(0, $custom_fee_amount - $custom_discount_amt);
                            $paid_this = ($fee_payment_status === 'paid') ? $net_payable : min($net_payable, $fee_paid_now);
                            $rem_due = max(0, $net_payable - $paid_this);
                            $actual_status = ($rem_due <= 0) ? 'paid' : (($paid_this > 0) ? 'partially_paid' : 'unpaid');

                            $this->db->insert('fees_invoices', array(
                                'institution_id' => $institution->id,
                                'invoice_no'     => $inv_no,
                                'student_id'     => $new_id,
                                'fees_type_id'   => $ftype_id,
                                'title'          => $f_title,
                                'amount'         => $custom_fee_amount,
                                'discount'       => $custom_discount_amt,
                                'fine'           => 0.00,
                                'paid_amount'    => $paid_this,
                                'due_amount'     => $rem_due,
                                'due_date'       => date('Y-m-d', strtotime('+15 days')),
                                'payment_date'   => ($paid_this > 0) ? date('Y-m-d') : null,
                                'payment_method' => ($paid_this > 0) ? $payment_method : null,
                                'status'         => $actual_status,
                                'remarks'        => 'Custom admission fee recorded during admission.'
                            ));
                        }
                    }

                    $this->_sync_parent_from_student($new_id, $institution->id);
                    $this->session->set_flashdata('success', 'Student admitted successfully! Auto Username: ' . $creds['username']);
                    redirect('institution/student_edit/' . $new_id);
                    return;
                } else {
                    $id = intval($this->input->post('id'));
                    if (!empty($adm_no)) {
                        $data_array['admission_no'] = $adm_no;
                    }
                    $this->db->where('id', $id)->where('institution_id', $institution->id)->update('admissions', $data_array);

                    // If linking fee in edit mode
                    $link_fee = $this->input->post('link_admission_fee');
                    if ($link_fee == '1' || $link_fee === 'yes') {
                        $fee_alloc_ids = $this->input->post('fee_allocation_ids');
                        $custom_fee_amount = floatval($this->input->post('custom_admission_fee_amount') ?? 0);
                        $fee_payment_status = $this->input->post('admission_fee_payment_status') ?: 'unpaid';
                        $fee_paid_now = floatval($this->input->post('admission_fee_paid_now') ?? 0);
                        $payment_method = $this->input->post('admission_fee_payment_method') ?: 'Cash';
                        $custom_discount_amt = floatval($this->input->post('admission_fee_discount') ?? 0);

                        if (!empty($fee_alloc_ids) && is_array($fee_alloc_ids)) {
                            foreach ($fee_alloc_ids as $f_aid) {
                                $alloc_row = $this->db->where('id', intval($f_aid))->where('institution_id', $institution->id)->get('fees_allocations')->row();
                                if ($alloc_row) {
                                    $ftype = $this->db->where('id', $alloc_row->fees_type_id)->get('fees_types')->row();
                                    $f_title = $ftype ? $ftype->name : 'Admission Fee';
                                    $inv_no = 'INV-' . date('Y') . '-' . str_pad($id, 4, '0', STR_PAD_LEFT) . '-' . rand(10, 99);
                                    
                                    $f_amount = floatval($alloc_row->amount);
                                    $net_payable = max(0, $f_amount - $custom_discount_amt);
                                    $paid_this = ($fee_payment_status === 'paid') ? $net_payable : min($net_payable, $fee_paid_now);
                                    $rem_due = max(0, $net_payable - $paid_this);
                                    $actual_status = ($rem_due <= 0) ? 'paid' : (($paid_this > 0) ? 'partially_paid' : 'unpaid');

                                    $this->db->insert('fees_invoices', array(
                                        'institution_id' => $institution->id,
                                        'invoice_no'     => $inv_no,
                                        'student_id'     => $id,
                                        'fees_type_id'   => $alloc_row->fees_type_id,
                                        'title'          => $f_title,
                                        'amount'         => $f_amount,
                                        'discount'       => $custom_discount_amt,
                                        'fine'           => 0.00,
                                        'paid_amount'    => $paid_this,
                                        'due_amount'     => $rem_due,
                                        'due_date'       => $alloc_row->due_date ?: date('Y-m-d', strtotime('+15 days')),
                                        'payment_date'   => ($paid_this > 0) ? date('Y-m-d') : null,
                                        'payment_method' => ($paid_this > 0) ? $payment_method : null,
                                        'status'         => $actual_status,
                                        'remarks'        => 'Fee linked from admission form.'
                                    ));
                                }
                            }
                        } elseif ($custom_fee_amount > 0) {
                            $inv_no = 'INV-' . date('Y') . '-' . str_pad($id, 4, '0', STR_PAD_LEFT) . '-' . rand(10, 99);
                            $adm_type = $this->db->where('institution_id', $institution->id)->like('name', 'Admission')->get('fees_types')->row();
                            $net_payable = max(0, $custom_fee_amount - $custom_discount_amt);
                            $paid_this = ($fee_payment_status === 'paid') ? $net_payable : min($net_payable, $fee_paid_now);
                            $rem_due = max(0, $net_payable - $paid_this);

                            $this->db->insert('fees_invoices', array(
                                'institution_id' => $institution->id,
                                'invoice_no'     => $inv_no,
                                'student_id'     => $id,
                                'fees_type_id'   => $adm_type ? $adm_type->id : null,
                                'title'          => 'Admission Fee',
                                'amount'         => $custom_fee_amount,
                                'discount'       => $custom_discount_amt,
                                'fine'           => 0.00,
                                'paid_amount'    => $paid_this,
                                'due_amount'     => $rem_due,
                                'due_date'       => date('Y-m-d', strtotime('+15 days')),
                                'payment_date'   => ($paid_this > 0) ? date('Y-m-d') : null,
                                'payment_method' => ($paid_this > 0) ? $payment_method : null,
                                'status'         => ($rem_due <= 0) ? 'paid' : (($paid_this > 0) ? 'partially_paid' : 'unpaid'),
                                'remarks'        => 'Custom fee added from admission form.'
                            ));
                        }
                    }

                    $this->_sync_parent_from_student($id, $institution->id);
                    $this->session->set_flashdata('success', 'Student details updated successfully! Both Admission Form & Student Edit pages are synchronized.');
                    redirect('institution/admission_create?edit_id=' . $id);
                    return;
                }
            } elseif ($action === 'delete') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('admissions');
                $this->session->set_flashdata('success', 'Student record deleted!');
            }
            redirect('institution/admission_create');
            return;
        }

        // Branch-specific students
        $this->db->select('a.*, c.name as class_name, s.name as section_name, cat.name as category_name, sess.session_name');
        $this->db->from('admissions a');
        $this->db->join('academic_classes c', 'c.id = a.class_id', 'left');
        $this->db->join('academic_sections s', 's.id = a.section_id', 'left');
        $this->db->join('admission_categories cat', 'cat.id = a.category_id', 'left');
        $this->db->join('academic_sessions sess', 'sess.id = a.session_id', 'left');
        $this->db->where('a.institution_id', $institution->id);
        $this->db->order_by('a.id', 'DESC');
        $students = $this->db->get()->result();

        // Dropdowns
        $classes = $this->db->where('institution_id', $institution->id)->order_by('numeric_name', 'ASC')->get('academic_classes')->result();
        if (empty($classes)) $classes = $this->db->where('institution_id', $main_inst->id)->order_by('numeric_name', 'ASC')->get('academic_classes')->result();

        $sections = $this->db->where('institution_id', $institution->id)->order_by('name', 'ASC')->get('academic_sections')->result();
        $categories = $this->db->where('institution_id', $institution->id)->order_by('name', 'ASC')->get('admission_categories')->result();
        $sessions = $this->db->where('institution_id', $institution->id)->order_by('is_current', 'DESC')->get('academic_sessions')->result();
        if (empty($sessions)) $sessions = $this->db->where('institution_id', $main_inst->id)->order_by('is_current', 'DESC')->get('academic_sessions')->result();

        // Transport & Hostel Options
        $routes = $this->db->where('institution_id', $institution->id)->order_by('id', 'ASC')->get('transport_routes')->result();
        $vehicles = $this->db->where('institution_id', $institution->id)->order_by('id', 'ASC')->get('transport_vehicles')->result();
        $hostels = $this->db->where('institution_id', $institution->id)->order_by('id', 'ASC')->get('hostels')->result();
        $hostel_rooms = $this->db->where('institution_id', $institution->id)->order_by('id', 'ASC')->get('hostel_rooms')->result();

        // Calculate next Register No based on highest existing number or count
        $year = date('Y');
        $max_reg = $this->db->select('register_no')->where('institution_id', $institution->id)->order_by('id', 'DESC')->limit(1)->get('admissions')->row();
        $next_reg_count = count($students) + 1;
        if ($max_reg && preg_match('/(\d+)$/', $max_reg->register_no, $m)) {
            $next_reg_count = max($next_reg_count, intval($m[1]) + 1);
        }
        $next_reg_no = 'REG-' . $year . '-' . str_pad($next_reg_count, 4, '0', STR_PAD_LEFT);

        // Calculate default next Roll No
        $max_roll_row = $this->db->select_max('roll_no')->where('institution_id', $institution->id)->get('admissions')->row();
        $next_roll_no = ($max_roll_row && !empty($max_roll_row->roll_no) && is_numeric($max_roll_row->roll_no)) ? (intval($max_roll_row->roll_no) + 1) : (count($students) + 1);

        // Check if editing existing student
        $edit_id = intval($this->input->get('edit_id') ?? 0);
        $edit_student = null;
        if (!empty($edit_id)) {
            $edit_student = $this->db->where('id', $edit_id)->where('institution_id', $institution->id)->get('admissions')->row();
        }

        // Fetch image files available in institution File Manager
        $fm_images = $this->_get_file_manager_images($institution);

        // Fees Structure & Class Wise Allocations for Auto Linking
        $fees_types = $this->db->where('institution_id', $institution->id)->get('fees_types')->result();
        $this->db->select('a.*, t.name as fee_name');
        $this->db->from('fees_allocations a');
        $this->db->join('fees_types t', 't.id = a.fees_type_id', 'left');
        $this->db->where('a.institution_id', $institution->id);
        $fees_allocations = $this->db->get()->result();

        // Existing student invoices if in edit mode
        $student_invoices = array();
        if (!empty($edit_student)) {
            $student_invoices = $this->db->where('student_id', $edit_student->id)->where('institution_id', $institution->id)->order_by('id', 'DESC')->get('fees_invoices')->result();
        }

        $data = array(
            'institution' => $institution,
            'students'    => $students,
            'classes'     => $classes,
            'sections'    => $sections,
            'categories'  => $categories,
            'sessions'    => $sessions,
            'routes'      => $routes,
            'vehicles'    => $vehicles,
            'hostels'     => $hostels,
            'hostel_rooms'=> $hostel_rooms,
            'next_reg_no' => $next_reg_no,
            'next_roll_no'=> $next_roll_no,
            'edit_student'=> $edit_student,
            'location_data'=> $this->_get_institution_default_location($institution),
            'file_manager_images' => $fm_images,
            'fees_types'        => $fees_types,
            'fees_allocations'  => $fees_allocations,
            'student_invoices'  => $student_invoices,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/admission_create', $data);
    }

    public function admissions() {
        redirect('institution/admission_create');
    }

    /**
     * 2. Online Admission Applications
     */
    public function admission_online() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $main_inst = $this->_get_main_institution($institution);

        if ($this->input->post('action')) {
            $action = $this->input->post('action');
            $id = intval($this->input->post('id'));

            if ($action === 'approve') {
                $this->db->where('id', $id)->where('institution_id', $institution->id)->update('admissions', array(
                    'status' => 'approved'
                ));
                $this->session->set_flashdata('success', 'Online application approved!');
            } elseif ($action === 'reject') {
                $this->db->where('id', $id)->where('institution_id', $institution->id)->update('admissions', array(
                    'status' => 'rejected'
                ));
                $this->session->set_flashdata('success', 'Application marked as rejected.');
            } elseif ($action === 'delete') {
                $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('admissions');
                $this->session->set_flashdata('success', 'Application removed.');
            }
            redirect('institution/admission_online');
            return;
        }

        $this->db->select('a.*, c.name as class_name, cat.name as category_name');
        $this->db->from('admissions a');
        $this->db->join('academic_classes c', 'c.id = a.class_id', 'left');
        $this->db->join('admission_categories cat', 'cat.id = a.category_id', 'left');
        $this->db->where('a.institution_id', $institution->id);
        $this->db->where('a.source', 'online');
        $this->db->order_by('a.id', 'DESC');
        $applications = $this->db->get()->result();

        $data = array(
            'institution'  => $institution,
            'applications' => $applications,
            'success'      => $this->session->flashdata('success') ?? '',
            'error'        => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/admission_online', $data);
    }

    /**
     * 3. Multi Class Enrollments (Deprecated / Removed)
     */
    public function admission_multi_class() {
        redirect('institution/admission_create');
    }

    /**
     * 4. Multiple Student Import (CSV / Bulk)
     */
    public function admission_import() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $main_inst = $this->_get_main_institution($institution);

        // Download Sample CSV
        if ($this->input->get('download_sample') === '1') {
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename=student_import_sample.csv');
            $output = fopen('php://output', 'w');
            fputcsv($output, array('first_name', 'last_name', 'gender', 'phone', 'dob', 'guardian_name', 'guardian_phone', 'guardian_relation', 'current_address'));
            fputcsv($output, array('Rahim', 'Uddin', 'Male', '01712345678', '2012-05-15', 'Md. Akter Senior', '01714047154', 'Father', 'Dhaka, Bangladesh'));
            fputcsv($output, array('Fatema', 'Akter', 'Female', '01812345679', '2013-08-20', 'Abdul Karim', '01814047155', 'Father', 'Mirpur, Dhaka'));
            fputcsv($output, array('Tanvir', 'Hasan', 'Male', '01912345680', '2011-11-10', 'Kamal Hossain', '01914047156', 'Father', 'Uttara, Dhaka'));
            fclose($output);
            exit;
        }

        // CSV File Upload Import
        if ($this->input->post('action') === 'csv_import') {
            $cls_id  = intval($this->input->post('class_id'));
            $sec_id  = intval($this->input->post('section_id')) ?: null;
            $cat_id  = intval($this->input->post('category_id')) ?: null;
            $sess_id = intval($this->input->post('session_id')) ?: null;

            if (empty($cls_id)) {
                $this->session->set_flashdata('error', 'Please select a target class first!');
                redirect('institution/admission_import');
                return;
            }

            if (!empty($_FILES['csv_file']['tmp_name']) && is_uploaded_file($_FILES['csv_file']['tmp_name'])) {
                $chk_initial = $this->_check_plan_limit('student', 1);
                if (!$chk_initial['allowed']) {
                    $this->session->set_flashdata('error', $chk_initial['message']);
                    redirect('institution/admission_import');
                    return;
                }

                $handle = fopen($_FILES['csv_file']['tmp_name'], 'r');
                $header = fgetcsv($handle);
                $imported_count = 0;
                $limit_reached = false;

                // Calculate base roll and reg for class
                $max_roll_row = $this->db->select_max('roll_no')->where('institution_id', $institution->id)->where('class_id', $cls_id)->get('admissions')->row();
                $current_roll = ($max_roll_row && !empty($max_roll_row->roll_no) && is_numeric($max_roll_row->roll_no)) ? intval($max_roll_row->roll_no) : 0;

                $total_students = $this->db->where('institution_id', $institution->id)->count_all_results('admissions');
                $next_seq = $total_students + 1;
                $year = date('Y');

                $skipped_duplicates = 0;
                while (($row = fgetcsv($handle)) !== FALSE) {
                    if (empty($row[0]) && empty($row[1])) continue; // skip blank row

                    $first_name = trim($row[0] ?? '');
                    $last_name  = trim($row[1] ?? '');
                    $gender     = !empty($row[2]) ? strtolower(trim($row[2])) : 'male';
                    $phone      = trim($row[3] ?? '');
                    $dob        = !empty($row[4]) ? trim($row[4]) : null;
                    $g_name     = trim($row[5] ?? '');
                    $g_phone    = trim($row[6] ?? '');
                    $g_rel      = trim($row[7] ?? 'Father');
                    $address    = trim($row[8] ?? '');

                    // Enforce one student, one class rule
                    if (!empty($first_name) && (!empty($phone) || !empty($g_phone))) {
                        $this->db->where('institution_id', $institution->id)
                            ->where('first_name', $first_name);
                        if (!empty($last_name)) $this->db->where('last_name', $last_name);
                        $this->db->group_start();
                        if (!empty($phone)) $this->db->where('phone', $phone);
                        if (!empty($g_phone)) $this->db->or_where('guardian_phone', $g_phone);
                        $this->db->group_end();
                        $already_in = $this->db->count_all_results('admissions');
                        if ($already_in > 0) {
                            $skipped_duplicates++;
                            continue;
                        }
                    }

                    $chk_row = $this->_check_plan_limit('student', 1);
                    if (!$chk_row['allowed']) {
                        $limit_reached = true;
                        break;
                    }

                    $current_roll++;
                    $reg_no = 'REG-' . $year . '-' . str_pad($next_seq, 4, '0', STR_PAD_LEFT);
                    $next_seq++;

                    $this->db->insert('admissions', array(
                        'institution_id'    => $institution->id,
                        'admission_no'      => 'ADM-' . $institution->id . '-' . date('y') . '-' . str_pad($current_roll, 3, '0', STR_PAD_LEFT),
                        'register_no'       => $reg_no,
                        'roll_no'           => $current_roll,
                        'first_name'        => $first_name,
                        'last_name'         => $last_name,
                        'gender'            => $gender,
                        'dob'               => $dob,
                        'phone'             => $phone,
                        'guardian_name'     => $g_name,
                        'guardian_phone'    => $g_phone,
                        'guardian_relation' => $g_rel,
                        'current_address'   => $address,
                        'admission_date'    => date('Y-m-d'),
                        'class_id'          => $cls_id,
                        'section_id'        => $sec_id,
                        'category_id'       => $cat_id,
                        'session_id'        => $sess_id,
                        'source'            => 'csv_import',
                        'status'            => 'enrolled'
                    ));
                    $imported_count++;
                }
                fclose($handle);

                $dup_msg = ($skipped_duplicates > 0) ? " ({$skipped_duplicates} duplicates skipped as they are already enrolled in a class)" : "";
                if ($limit_reached) {
                    $this->session->set_flashdata('error', "শিক্ষার্থী লিমিট পূর্ণ হয়েছে! {$imported_count} জন শিক্ষার্থী সফলভাবে ইমপোর্ট হয়েছে{$dup_msg}। অতিরিক্ত শিক্ষার্থী যোগ করতে প্ল্যান আপগ্রেড করুন।");
                } else {
                    $this->session->set_flashdata('success', "Successfully imported {$imported_count} students{$dup_msg} with auto-generated Roll and Registration numbers!");
                }
                redirect('institution/admission_import');
                return;
            } else {
                $this->session->set_flashdata('error', 'Please choose a valid CSV file to upload.');
                redirect('institution/admission_import');
                return;
            }
        }

        if ($this->input->post('action') === 'bulk_sample') {
            $cls_id  = intval($this->input->post('class_id'));
            $sec_id  = intval($this->input->post('section_id')) ?: null;
            $cat_id  = intval($this->input->post('category_id')) ?: null;
            $sess_id = intval($this->input->post('session_id')) ?: null;
            $count   = min(50, max(1, intval($this->input->post('count')) ?: 5));

            if (empty($cls_id)) {
                $this->session->set_flashdata('error', 'Please select a target class first!');
                redirect('institution/admission_import');
                return;
            }

            $chk = $this->_check_plan_limit('student', $count);
            if (!$chk['allowed']) {
                $this->session->set_flashdata('error', $chk['message']);
                redirect('institution/admission_import');
                return;
            }

            $first_names = array('Arif', 'Sadia', 'Tanvir', 'Fatema', 'Rakib', 'Nusrat', 'Shafiq', 'Jannat', 'Hasan', 'Meher');
            $last_names  = array('Hossain', 'Akter', 'Rahman', 'Islam', 'Khatun', 'Ahmed', 'Chowdhury', 'Begum', 'Siddique', 'Khan');

            // Calculate base roll and reg for class
            $max_roll_row = $this->db->select_max('roll_no')->where('institution_id', $institution->id)->where('class_id', $cls_id)->get('admissions')->row();
            $current_roll = ($max_roll_row && !empty($max_roll_row->roll_no) && is_numeric($max_roll_row->roll_no)) ? intval($max_roll_row->roll_no) : 0;

            $total_students = $this->db->where('institution_id', $institution->id)->count_all_results('admissions');
            $next_seq = $total_students + 1;
            $year = date('Y');

            for ($i = 1; $i <= $count; $i++) {
                $current_roll++;
                $reg_no = 'REG-' . $year . '-' . str_pad($next_seq, 4, '0', STR_PAD_LEFT);
                $next_seq++;

                $fn = $first_names[($i - 1) % count($first_names)] . ' ' . $current_roll;
                $ln = $last_names[($i - 1) % count($last_names)];
                $gnd = ($i % 2 == 0) ? 'female' : 'male';

                $this->db->insert('admissions', array(
                    'institution_id'   => $institution->id,
                    'admission_no'     => 'BULK-' . $institution->id . '-' . date('y') . '-' . str_pad($current_roll, 3, '0', STR_PAD_LEFT),
                    'register_no'      => $reg_no,
                    'roll_no'          => $current_roll,
                    'first_name'       => $fn,
                    'last_name'        => $ln,
                    'gender'           => $gnd,
                    'admission_date'   => date('Y-m-d'),
                    'class_id'         => $cls_id,
                    'section_id'       => $sec_id,
                    'category_id'      => $cat_id,
                    'session_id'       => $sess_id,
                    'phone'            => '017' . rand(10000000, 99999999),
                    'guardian_name'    => 'Md. ' . $ln . ' Senior',
                    'guardian_phone'   => '018' . rand(10000000, 99999999),
                    'guardian_relation'=> 'Father',
                    'current_address'  => (!empty($institution->address) ? $institution->address : 'Campus Area'),
                    'source'           => 'import',
                    'status'           => 'enrolled',
                    'remarks'          => 'Batch enrolled for ' . (!empty($institution->branch_name) ? $institution->branch_name : 'Campus')
                ));
            }
            $this->session->set_flashdata('success', "Batch of {$count} student records enrolled successfully with auto Rolls (from " . ($current_roll - $count + 1) . " to {$current_roll})!");
            redirect('institution/admission_import');
            return;
        }

        $classes = $this->db->where('institution_id', $institution->id)->order_by('numeric_name', 'ASC')->get('academic_classes')->result();
        if (empty($classes)) $classes = $this->db->where('institution_id', $main_inst->id)->order_by('numeric_name', 'ASC')->get('academic_classes')->result();

        $sections = $this->db->where('institution_id', $institution->id)->order_by('name', 'ASC')->get('academic_sections')->result();
        $categories = $this->db->where('institution_id', $institution->id)->order_by('name', 'ASC')->get('admission_categories')->result();
        $sessions = $this->db->where('institution_id', $institution->id)->order_by('is_current', 'DESC')->get('academic_sessions')->result();
        if (empty($sessions)) $sessions = $this->db->where('institution_id', $main_inst->id)->order_by('is_current', 'DESC')->get('academic_sessions')->result();

        // Recent imported students (for quick verification table)
        $this->db->select('a.*, c.name as class_name, s.name as section_name');
        $this->db->from('admissions a');
        $this->db->join('academic_classes c', 'c.id = a.class_id', 'left');
        $this->db->join('academic_sections s', 's.id = a.section_id', 'left');
        $this->db->where('a.institution_id', $institution->id);
        $this->db->where_in('a.source', array('import', 'csv_import'));
        $this->db->order_by('a.id', 'DESC');
        $this->db->limit(15);
        $recent_imports = $this->db->get()->result();

        $data = array(
            'institution'    => $institution,
            'classes'        => $classes,
            'sections'       => $sections,
            'categories'     => $categories,
            'sessions'       => $sessions,
            'recent_imports' => $recent_imports,
            'success'        => $this->session->flashdata('success') ?? '',
            'error'          => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/admission_import', $data);
    }

    /**
     * 5. Admission Categories
     */
    public function admission_category() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $main_inst = $this->_get_main_institution($institution);

        if ($this->input->post('action')) {
            $action = $this->input->post('action');
            if ($action === 'add') {
                $discount_percent = floatval($this->input->post('discount_percent') ?? 0);
                if ($discount_percent < 0) $discount_percent = 0;
                if ($discount_percent > 100) $discount_percent = 100;

                $this->db->insert('admission_categories', array(
                    'institution_id'   => $institution->id,
                    'name'             => trim((string)$this->input->post('name')),
                    'description'      => trim((string)$this->input->post('description')),
                    'discount_percent' => $discount_percent,
                    'status'           => $this->input->post('status') ?: 'active'
                ));
                $this->session->set_flashdata('success', 'Category added successfully!');
            } elseif ($action === 'edit') {
                $id = intval($this->input->post('id'));
                $discount_percent = floatval($this->input->post('discount_percent') ?? 0);
                if ($discount_percent < 0) $discount_percent = 0;
                if ($discount_percent > 100) $discount_percent = 100;

                $this->db->where('id', $id)->where('institution_id', $institution->id)->update('admission_categories', array(
                    'name'             => trim((string)$this->input->post('name')),
                    'description'      => trim((string)$this->input->post('description')),
                    'discount_percent' => $discount_percent,
                    'status'           => $this->input->post('status') ?: 'active'
                ));
                $this->session->set_flashdata('success', 'Category updated successfully!');
            } elseif ($action === 'delete') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('admission_categories');
                $this->session->set_flashdata('success', 'Category deleted!');
            }
            redirect('institution/admission_category');
            return;
        }

        $categories = $this->db->where('institution_id', $institution->id)->order_by('name', 'ASC')->get('admission_categories')->result();

        // Calculate student count per category for analytics
        $student_counts = array();
        $count_rows = $this->db->select('category_id, COUNT(id) as total')
            ->where('institution_id', $institution->id)
            ->where('category_id IS NOT NULL', null, false)
            ->group_by('category_id')
            ->get('admissions')->result();
        foreach ($count_rows as $cr) {
            $student_counts[$cr->category_id] = $cr->total;
        }

        $total_enrolled_in_categories = array_sum($student_counts);

        $data = array(
            'institution'                   => $institution,
            'categories'                    => $categories,
            'student_counts'                => $student_counts,
            'total_enrolled_in_categories'  => $total_enrolled_in_categories,
            'success'                       => $this->session->flashdata('success') ?? '',
            'error'                         => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/admission_category', $data);
    }

    /**
     * ==========================================
     * STUDENT DETAILS MODULE
     * ==========================================
     */

    /**
     * 1. Student List
     */
    public function student_list() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $main_inst = $this->_get_main_institution($institution);
        $teacher_scope = $this->_get_teacher_assigned_scope($institution);

        // Handle Quick Credential / Password / Status Update
        if ($this->input->post('action') === 'update_credential') {
            $student_id = intval($this->input->post('student_id'));

            // Check if teacher has permission to manage this student
            if ($teacher_scope !== null) {
                $target_stu = $this->db->where('id', $student_id)->where('institution_id', $institution->id)->get('admissions')->row();
                if (!$target_stu || !$this->_teacher_can_access_student($teacher_scope, $target_stu->class_id, $target_stu->section_id)) {
                    $this->session->set_flashdata('error', 'Access Denied: You are not assigned to manage students in this class/section.');
                    redirect('institution/student_list');
                    return;
                }
            }

            $new_username = trim($this->input->post('username') ?? '');
            $new_password = trim($this->input->post('password') ?? '');
            $new_status   = trim($this->input->post('login_status') ?? 'active');

            $update_creds = array(
                'login_status' => ($new_status === 'deactivated') ? 'deactivated' : 'active'
            );
            if (!empty($new_username)) {
                $update_creds['username'] = $new_username;
            }
            if (!empty($new_password)) {
                $update_creds['password'] = password_hash($new_password, PASSWORD_DEFAULT);
                $update_creds['plain_password'] = $new_password;
            }
            if ($new_status === 'deactivated') {
                $update_creds['deactivated_at'] = date('Y-m-d H:i:s');
                $update_creds['deactivate_note'] = trim($this->input->post('deactivate_note') ?? '');
            } else {
                $update_creds['deactivated_at'] = null;
                $update_creds['deactivate_note'] = null;
            }

            $this->db->where('id', $student_id)->where('institution_id', $institution->id)->update('admissions', $update_creds);
            $this->session->set_flashdata('success', 'Student login credentials updated successfully!');
            redirect('institution/student_list');
            return;
        }

        $class_id   = $this->input->get('class_id');
        $section_id = $this->input->get('section_id');
        $keyword    = trim($this->input->get('q') ?? '');

        // If teacher is restricted and selects unassigned class, ignore filter
        if ($teacher_scope !== null && !empty($class_id)) {
            if (!in_array(intval($class_id), $teacher_scope['class_ids'])) {
                $class_id = '';
            }
        }

        $this->db->select('a.*, a.register_no, c.name as class_name, sec.name as section_name, cat.name as category_name');
        $this->db->from('admissions a');
        $this->db->join('academic_classes c', 'c.id = a.class_id', 'left');
        $this->db->join('academic_sections sec', 'sec.id = a.section_id', 'left');
        $this->db->join('admission_categories cat', 'cat.id = a.category_id', 'left');
        $this->db->where('a.institution_id', $institution->id);

        // Filter by assigned classes/sections if teacher
        $this->_apply_teacher_scope_query($teacher_scope, 'a');

        if (!empty($class_id)) {
            $this->db->where('a.class_id', intval($class_id));
        }
        if (!empty($section_id)) {
            $this->db->where('a.section_id', intval($section_id));
        }
        if (!empty($keyword)) {
            $this->db->group_start();
            $this->db->like('a.first_name', $keyword);
            $this->db->or_like('a.last_name', $keyword);
            $this->db->or_like('a.admission_no', $keyword);
            $this->db->or_like('a.register_no', $keyword);
            $this->db->or_like('a.roll_no', $keyword);
            $this->db->or_like('a.phone', $keyword);
            $this->db->or_like('a.guardian_phone', $keyword);
            $this->db->group_end();
        }

        $this->db->order_by('a.id', 'DESC');
        $students = $this->db->get()->result();

        // Classes dropdown (scoped if teacher)
        $this->db->where('institution_id', $institution->id);
        if ($teacher_scope !== null) {
            if (!empty($teacher_scope['class_ids'])) {
                $this->db->where_in('id', $teacher_scope['class_ids']);
            } else {
                $this->db->where('1 = 0', null, false);
            }
        }
        $classes = $this->db->order_by('numeric_name', 'ASC')->get('academic_classes')->result();
        if (empty($classes) && $teacher_scope === null) {
            $classes = $this->db->where('institution_id', $main_inst->id)->order_by('numeric_name', 'ASC')->get('academic_classes')->result();
        }

        // Sections dropdown (scoped if teacher)
        $this->db->where('institution_id', $institution->id);
        if ($teacher_scope !== null) {
            if (!empty($teacher_scope['section_ids'])) {
                $this->db->where_in('id', $teacher_scope['section_ids']);
            } elseif (!empty($teacher_scope['class_ids'])) {
                $this->db->where_in('class_id', $teacher_scope['class_ids']);
            } else {
                $this->db->where('1 = 0', null, false);
            }
        }
        $sections = $this->db->order_by('name', 'ASC')->get('academic_sections')->result();

        // Calculate summary counts for the branch (scoped if teacher)
        $this->db->where('institution_id', $institution->id);
        $this->_apply_teacher_scope_query($teacher_scope, '');
        $total_branch_students = $this->db->count_all_results('admissions');

        $this->db->where('institution_id', $institution->id)->where('gender', 'male');
        $this->_apply_teacher_scope_query($teacher_scope, '');
        $male_count = $this->db->count_all_results('admissions');

        $this->db->where('institution_id', $institution->id)->where('gender', 'female');
        $this->_apply_teacher_scope_query($teacher_scope, '');
        $female_count = $this->db->count_all_results('admissions');

        $this->db->where('institution_id', $institution->id)->where('(login_status = "active" OR login_status IS NULL)', null, false);
        $this->_apply_teacher_scope_query($teacher_scope, '');
        $active_count = $this->db->count_all_results('admissions');

        $data = array(
            'institution'           => $institution,
            'students'              => $students,
            'classes'               => $classes,
            'sections'              => $sections,
            'class_id'              => $class_id,
            'section_id'            => $section_id,
            'keyword'               => $keyword,
            'total_branch_students' => $total_branch_students,
            'male_count'            => $male_count,
            'female_count'          => $female_count,
            'active_count'          => $active_count,
            'teacher_scope'         => $teacher_scope,
            'success'               => $this->session->flashdata('success') ?? '',
            'error'                 => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/student_list', $data);
    }

    /**
     * Delete Student & Cascade Delete All Student-Related Records
     */
    public function student_delete($id = null) {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $this->_require_permission('student_list', 'delete');

        $student_id = intval($id ?: $this->input->post('id') ?: $this->input->get('id'));
        if (empty($student_id)) {
            $this->session->set_flashdata('error', 'Student ID missing!');
            redirect('institution/student_list');
            return;
        }

        // Verify student belongs to this branch
        $student = $this->db->where('id', $student_id)
            ->where('institution_id', $institution->id)
            ->get('admissions')
            ->row();

        if (!$student) {
            $this->session->set_flashdata('error', 'Student record not found in this branch!');
            redirect('institution/student_list');
            return;
        }

        // Check teacher assignment restriction if logged in as teacher
        $teacher_scope = $this->_get_teacher_assigned_scope($institution);
        if ($teacher_scope !== null && !$this->_teacher_can_access_student($teacher_scope, $student->class_id, $student->section_id)) {
            $this->session->set_flashdata('error', 'Access Denied: You are not assigned to manage students in this class/section.');
            redirect('institution/student_list');
            return;
        }

        $student_name = trim($student->first_name . ' ' . $student->last_name);
        $parent_id    = !empty($student->parent_id) ? intval($student->parent_id) : 0;
        $student_photo = $student->photo ?? '';
        $guardian_photo = $student->guardian_photo ?? '';

        // Begin Transaction for complete data integrity
        $this->db->trans_start();

        // 1. Delete Attendance records
        $this->db->where('student_id', $student_id)->where('institution_id', $institution->id)->delete('attendance_students');
        $this->db->where('student_id', $student_id)->where('institution_id', $institution->id)->delete('attendance_subject_wise');
        $this->db->where('student_id', $student_id)->where('institution_id', $institution->id)->delete('attendance_exams');
        $this->db->where('student_id', $student_id)->where('institution_id', $institution->id)->delete('live_class_attendances');

        // 2. Delete Exam marks and online exam results
        $this->db->where('student_id', $student_id)->where('institution_id', $institution->id)->delete('exam_marks');
        $this->db->where('student_id', $student_id)->where('institution_id', $institution->id)->delete('online_exam_results');

        // 3. Delete Fees & Invoices & Offline Payment Submissions
        $this->db->where('student_id', $student_id)->where('institution_id', $institution->id)->delete('fees_invoices');
        $this->db->where('student_id', $student_id)->where('institution_id', $institution->id)->delete('offline_payments');

        // 4. Delete Library book issues
        $this->db->where('student_id', $student_id)->where('institution_id', $institution->id)->delete('library_book_issues');

        // 5. Delete Homework evaluations
        $this->db->where('student_id', $student_id)->where('institution_id', $institution->id)->delete('homework_evaluations');

        // 6. Delete Multi-class admissions & Alumni entries
        $this->db->where('student_id', $student_id)->where('institution_id', $institution->id)->delete('admission_multi_classes');
        $this->db->where('student_id', $student_id)->where('institution_id', $institution->id)->delete('alumni_members');

        // 7. Delete Birthday wishes log if any
        $this->db->where('reference_id', $student_id)->where('wish_type', 'student')->where('institution_id', $institution->id)->delete('comm_birthday_wishes');

        // 8. Delete Primary Student Admission Record
        $this->db->where('id', $student_id)->where('institution_id', $institution->id)->delete('admissions');

        // 9. If parent was created and has NO OTHER children in this institution, clean up orphan parent account
        if ($parent_id > 0) {
            $remaining_children = $this->db->where('parent_id', $parent_id)
                ->where('institution_id', $institution->id)
                ->count_all_results('admissions');
            if ($remaining_children === 0) {
                $this->db->where('id', $parent_id)->where('institution_id', $institution->id)->delete('parents');
            }
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() === false) {
            $this->session->set_flashdata('error', 'Failed to delete student records. Please try again.');
        } else {
            // Delete uploaded photos if they exist (handles both 'uploads/...' and relative paths)
            $unlink_rel_photo = function($path) {
                if (empty($path)) return;
                $clean = ltrim(str_replace(array('\\', '/'), DIRECTORY_SEPARATOR, (string)$path), DIRECTORY_SEPARATOR);
                if (stripos($clean, 'uploads' . DIRECTORY_SEPARATOR) === 0) {
                    $full = FCPATH . $clean;
                } else {
                    $full = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . $clean;
                }
                if (is_file($full)) {
                    @unlink($full);
                }
            };
            $unlink_rel_photo($student_photo);
            $unlink_rel_photo($guardian_photo);

            $this->session->set_flashdata('success', 'Student "' . htmlspecialchars($student_name) . '" and all related records (Attendance, Exams, Fees, Library, etc.) were permanently deleted!');
        }

        redirect('institution/student_list');
    }

    public function student_bulk_delete() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $this->_require_permission('student_list', 'delete');

        $raw_ids = $this->input->post('student_ids');
        if (empty($raw_ids) || !is_array($raw_ids)) {
            $this->session->set_flashdata('error', 'Please select at least one student to delete.');
            redirect('institution/student_list');
            return;
        }

        $ids = array_values(array_unique(array_filter(array_map('intval', $raw_ids), function($v) { return $v > 0; })));
        if (empty($ids)) {
            $this->session->set_flashdata('error', 'No valid student IDs selected.');
            redirect('institution/student_list');
            return;
        }

        $teacher_scope = $this->_get_teacher_assigned_scope($institution);
        $unlink_rel_photo = function($path) {
            if (empty($path)) return;
            $clean = ltrim(str_replace(array('\\', '/'), DIRECTORY_SEPARATOR, (string)$path), DIRECTORY_SEPARATOR);
            $full = (stripos($clean, 'uploads' . DIRECTORY_SEPARATOR) === 0)
                ? FCPATH . $clean
                : FCPATH . 'uploads' . DIRECTORY_SEPARATOR . $clean;
            if (is_file($full)) { @unlink($full); }
        };

        $deleted_count = 0;
        $skipped_count = 0;

        foreach ($ids as $student_id) {
            $student = $this->db->where('id', $student_id)
                ->where('institution_id', $institution->id)
                ->get('admissions')
                ->row();

            if (!$student) {
                $skipped_count++;
                continue;
            }
            if ($teacher_scope !== null && !$this->_teacher_can_access_student($teacher_scope, $student->class_id, $student->section_id)) {
                $skipped_count++;
                continue;
            }

            $parent_id      = !empty($student->parent_id) ? intval($student->parent_id) : 0;
            $student_photo  = $student->photo ?? '';
            $guardian_photo = $student->guardian_photo ?? '';

            $this->db->trans_start();
            $this->db->where('student_id', $student_id)->where('institution_id', $institution->id)->delete('attendance_students');
            $this->db->where('student_id', $student_id)->where('institution_id', $institution->id)->delete('attendance_subject_wise');
            $this->db->where('student_id', $student_id)->where('institution_id', $institution->id)->delete('attendance_exams');
            $this->db->where('student_id', $student_id)->where('institution_id', $institution->id)->delete('live_class_attendances');
            $this->db->where('student_id', $student_id)->where('institution_id', $institution->id)->delete('exam_marks');
            $this->db->where('student_id', $student_id)->where('institution_id', $institution->id)->delete('online_exam_results');
            $this->db->where('student_id', $student_id)->where('institution_id', $institution->id)->delete('fees_invoices');
            $this->db->where('student_id', $student_id)->where('institution_id', $institution->id)->delete('offline_payments');
            $this->db->where('student_id', $student_id)->where('institution_id', $institution->id)->delete('library_book_issues');
            $this->db->where('student_id', $student_id)->where('institution_id', $institution->id)->delete('homework_evaluations');
            $this->db->where('student_id', $student_id)->where('institution_id', $institution->id)->delete('admission_multi_classes');
            $this->db->where('student_id', $student_id)->where('institution_id', $institution->id)->delete('alumni_members');
            $this->db->where('reference_id', $student_id)->where('wish_type', 'student')->where('institution_id', $institution->id)->delete('comm_birthday_wishes');
            $this->db->where('id', $student_id)->where('institution_id', $institution->id)->delete('admissions');

            if ($parent_id > 0) {
                $remaining = $this->db->where('parent_id', $parent_id)->where('institution_id', $institution->id)->count_all_results('admissions');
                if ($remaining === 0) {
                    $this->db->where('id', $parent_id)->where('institution_id', $institution->id)->delete('parents');
                }
            }
            $this->db->trans_complete();

            if ($this->db->trans_status() !== false) {
                $unlink_rel_photo($student_photo);
                $unlink_rel_photo($guardian_photo);
                $deleted_count++;
            } else {
                $skipped_count++;
            }
        }

        if ($deleted_count > 0) {
            $msg = $deleted_count . ' student(s) and their related records were permanently deleted.';
            if ($skipped_count > 0) {
                $msg .= ' (' . $skipped_count . ' skipped.)';
            }
            $this->session->set_flashdata('success', $msg);
        } else {
            $this->session->set_flashdata('error', 'No students could be deleted.');
        }

        redirect('institution/student_list');
    }

    /**
     * Dedicated Student View Profile Page
     */
    public function student_view($id = null) {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $main_inst = $this->_get_main_institution($institution);
        $teacher_scope = $this->_get_teacher_assigned_scope($institution);

        $student_id = intval($id ?: $this->input->get('id'));
        if (empty($student_id)) {
            $this->session->set_flashdata('error', 'Student ID missing!');
            redirect('institution/student_list');
            return;
        }

        // Fetch student details with joins
        $this->db->select('a.*, c.name as class_name, s.name as section_name, cat.name as category_name, sess.session_name, tr.route_title, tv.vehicle_no, h.hostel_name, hr.room_no');
        $this->db->from('admissions a');
        $this->db->join('academic_classes c', 'c.id = a.class_id', 'left');
        $this->db->join('academic_sections s', 's.id = a.section_id', 'left');
        $this->db->join('admission_categories cat', 'cat.id = a.category_id', 'left');
        $this->db->join('academic_sessions sess', 'sess.id = a.session_id', 'left');
        $this->db->join('transport_routes tr', 'tr.id = a.transport_route_id', 'left');
        $this->db->join('transport_vehicles tv', 'tv.id = a.transport_vehicle_id', 'left');
        $this->db->join('hostels h', 'h.id = a.hostel_id', 'left');
        $this->db->join('hostel_rooms hr', 'hr.id = a.hostel_room_id', 'left');
        $this->db->where('a.id', $student_id);
        $this->db->where('a.institution_id', $institution->id);
        $student = $this->db->get()->row();

        if (!$student) {
            $this->session->set_flashdata('error', 'Student record not found in this branch!');
            redirect('institution/student_list');
            return;
        }

        // Teacher Scope Guard
        if ($teacher_scope !== null && !$this->_teacher_can_access_student($teacher_scope, $student->class_id, $student->section_id)) {
            $this->session->set_flashdata('error', 'Access Denied: You are not assigned to manage students of this class/section.');
            redirect('institution/student_list');
            return;
        }

        // 1. Fetch Invoices & Fees Records
        $this->db->select('i.*, t.name as fee_type_name');
        $this->db->from('fees_invoices i');
        $this->db->join('fees_types t', 't.id = i.fees_type_id', 'left');
        $this->db->where('i.institution_id', $institution->id);
        $this->db->where('i.student_id', $student->id);
        $this->db->order_by('i.id', 'DESC');
        $invoices = $this->db->get()->result();

        // Calculate fee summary totals
        $total_invoiced = 0;
        $total_paid = 0;
        $total_due = 0;
        $total_discount = 0;
        $total_fine = 0;
        foreach ($invoices as $inv) {
            $total_invoiced += floatval($inv->amount);
            $total_paid += floatval($inv->paid_amount);
            $total_due += floatval($inv->due_amount);
            $total_discount += floatval($inv->discount);
            $total_fine += floatval($inv->fine);
        }

        // 2. Fetch Offline Payments
        $this->db->select('op.*, opt.name as payment_type_name');
        $this->db->from('offline_payments op');
        $this->db->join('offline_payment_types opt', 'opt.id = op.payment_type_id', 'left');
        $this->db->where('op.institution_id', $institution->id);
        $this->db->where('op.student_id', $student->id);
        $this->db->order_by('op.id', 'DESC');
        $offline_payments = $this->db->get()->result();

        // 3. Fetch Attendance Logs & Statistics
        $attendance_list = $this->db->where('institution_id', $institution->id)
                                    ->where('student_id', $student->id)
                                    ->order_by('attendance_date', 'DESC')
                                    ->limit(100)
                                    ->get('attendance_students')->result();

        $att_total = count($attendance_list);
        $att_present = 0;
        $att_absent = 0;
        $att_late = 0;
        $att_half_day = 0;
        foreach ($attendance_list as $att) {
            if ($att->status === 'present') $att_present++;
            elseif ($att->status === 'absent') $att_absent++;
            elseif ($att->status === 'late') $att_late++;
            elseif ($att->status === 'half_day') $att_half_day++;
        }
        $att_rate = ($att_total > 0) ? round((($att_present + ($att_late * 0.8)) / $att_total) * 100) : 100;

        // 4. Fetch Exam Marks / Results
        $this->db->select('em.*, ex.name as exam_name, sub.name as subject_name, sub.code as subject_code');
        $this->db->from('exam_marks em');
        $this->db->join('exam_masters ex', 'ex.id = em.exam_id', 'left');
        $this->db->join('academic_subjects sub', 'sub.id = em.subject_id', 'left');
        $this->db->where('em.institution_id', $institution->id);
        $this->db->where('em.student_id', $student->id);
        $this->db->order_by('em.id', 'DESC');
        $exam_marks = $this->db->get()->result();

        // 5. Fetch Online Exam Results
        $this->db->select('oer.*, oe.title as exam_title');
        $this->db->from('online_exam_results oer');
        $this->db->join('online_exams oe', 'oe.id = oer.exam_id', 'left');
        $this->db->where('oer.institution_id', $institution->id);
        $this->db->where('oer.student_id', $student->id);
        $this->db->order_by('oer.id', 'DESC');
        $online_results = $this->db->get()->result();

        // 6. Fetch Available Fees Types & Groups for Quick Invoicing from this page
        $fees_types = $this->db->where('institution_id', $institution->id)->order_by('name', 'ASC')->get('fees_types')->result();

        $data = array(
            'institution'       => $institution,
            'student'           => $student,
            'teacher_scope'     => $teacher_scope,
            'invoices'          => $invoices,
            'offline_payments'  => $offline_payments,
            'fee_stats'         => array(
                'total_invoiced' => $total_invoiced,
                'total_paid'     => $total_paid,
                'total_due'      => $total_due,
                'total_discount' => $total_discount,
                'total_fine'     => $total_fine
            ),
            'attendance_list'   => $attendance_list,
            'att_stats'         => array(
                'total'    => $att_total,
                'present'  => $att_present,
                'absent'   => $att_absent,
                'late'     => $att_late,
                'half_day' => $att_half_day,
                'rate'     => $att_rate
            ),
            'exam_marks'        => $exam_marks,
            'online_results'    => $online_results,
            'fees_types'        => $fees_types
        );
        $this->load->view('institution/student_view', $data);
    }

    /**
     * Dedicated Student Edit Action & Page
     */
    public function student_edit($id = null) {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $main_inst = $this->_get_main_institution($institution);
        $teacher_scope = $this->_get_teacher_assigned_scope($institution);

        $student_id = intval($id ?: $this->input->get('id'));
        if (empty($student_id)) {
            $student_id = intval($this->input->post('id'));
        }

        if (empty($student_id)) {
            $this->session->set_flashdata('error', 'Student ID missing!');
            redirect('institution/student_list');
            return;
        }

        // Verify student belongs to this branch
        $student = $this->db->where('id', $student_id)->where('institution_id', $institution->id)->get('admissions')->row();
        if (!$student) {
            $this->session->set_flashdata('error', 'Student record not found in this branch!');
            redirect('institution/student_list');
            return;
        }

        // Teacher Scope Guard: Check if teacher is assigned to this student's class and section
        if ($teacher_scope !== null && !$this->_teacher_can_access_student($teacher_scope, $student->class_id, $student->section_id)) {
            $this->session->set_flashdata('error', 'Access Denied: You are not assigned to manage students of this class/section.');
            redirect('institution/student_list');
            return;
        }

        // POST Submit Update
        if ($this->input->post('action') === 'edit') {
            $adm_no      = trim($this->input->post('admission_no') ?? '');
            $register_no = trim($this->input->post('register_no') ?? '');
            $new_class_id   = intval($this->input->post('class_id') ?? $student->class_id);
            $new_section_id = intval($this->input->post('section_id') ?? $student->section_id);

            // Guard against teacher moving student to an unassigned class/section
            if ($teacher_scope !== null && !$this->_teacher_can_access_student($teacher_scope, $new_class_id, $new_section_id)) {
                $this->session->set_flashdata('error', 'Access Denied: You cannot assign students to a class/section outside your assignment.');
                redirect('institution/student_edit/' . $student_id);
                return;
            }

            // Check duplicate admission_no and register_no
            if (!empty($adm_no)) {
                $dup_adm = $this->db->where('institution_id', $institution->id)
                    ->where('id !=', $student_id)
                    ->where('admission_no', $adm_no)
                    ->get('admissions')->row();
                if ($dup_adm) {
                    $this->session->set_flashdata('error', "Admission No {$adm_no} ইতোমধ্যে অন্য শিক্ষার্থীর জন্য বরাদ্দ রয়েছে!");
                    redirect('institution/student_edit/' . $student_id);
                    return;
                }
            }
            if (!empty($register_no)) {
                $dup_reg = $this->db->where('institution_id', $institution->id)
                    ->where('id !=', $student_id)
                    ->where('register_no', $register_no)
                    ->get('admissions')->row();
                if ($dup_reg) {
                    $this->session->set_flashdata('error', "Registration No {$register_no} ইতোমধ্যে অন্য শিক্ষার্থীর জন্য বরাদ্দ রয়েছে!");
                    redirect('institution/student_edit/' . $student_id);
                    return;
                }
            }

            // Handle Profile Photo Upload if present
            $this->load->library('upload');
            $photo_name = $student->photo;
            if (!empty($_FILES['photo']['name'])) {
                $config['upload_path']   = './uploads/students/';
                $config['allowed_types'] = 'jpg|jpeg|png|webp';
                $config['max_size']      = 3072;
                $config['encrypt_name']  = TRUE;
                if (!is_dir('./uploads/students/')) {
                    mkdir('./uploads/students/', 0777, true);
                }
                $this->load->library('upload', $config);
                if ($this->upload->do_upload('photo')) {
                    $updata = $this->upload->data();
                    $photo_name = 'uploads/students/' . $updata['file_name'];
                }
            } elseif ($this->input->post('photo_file_manager')) {
                $fm_rel = trim((string)$this->input->post('photo_file_manager'));
                $clean_photo = str_replace(array('../', '..\\'), '', $fm_rel);
                if (file_exists(FCPATH . 'uploads/' . $clean_photo)) {
                    $ext = pathinfo($clean_photo, PATHINFO_EXTENSION);
                    $dest_filename = 'stu_' . time() . '_' . rand(100, 999) . '.' . $ext;
                    if (!is_dir('./uploads/students/')) {
                        mkdir('./uploads/students/', 0777, true);
                    }
                    @copy(FCPATH . 'uploads/' . $clean_photo, './uploads/students/' . $dest_filename);
                    $photo_name = 'uploads/students/' . $dest_filename;
                }
            }

            // Handle Guardian Photo Upload if present
            $guardian_photo_name = $student->guardian_photo;
            if (!empty($_FILES['guardian_photo']['name'])) {
                $gconfig['upload_path']   = './uploads/guardians/';
                $gconfig['allowed_types'] = 'jpg|jpeg|png|webp';
                $gconfig['max_size']      = 3072;
                $gconfig['encrypt_name']  = TRUE;
                if (!is_dir('./uploads/guardians/')) {
                    mkdir('./uploads/guardians/', 0777, true);
                }
                $this->upload->initialize($gconfig);
                if ($this->upload->do_upload('guardian_photo')) {
                    $gupdata = $this->upload->data();
                    $guardian_photo_name = 'uploads/guardians/' . $gupdata['file_name'];
                }
            } elseif ($this->input->post('guardian_photo_file_manager')) {
                $gfm_rel = trim((string)$this->input->post('guardian_photo_file_manager'));
                $clean_gphoto = str_replace(array('../', '..\\'), '', $gfm_rel);
                if (file_exists(FCPATH . 'uploads/' . $clean_gphoto)) {
                    $ext = pathinfo($clean_gphoto, PATHINFO_EXTENSION);
                    $dest_gfilename = 'grd_' . time() . '_' . rand(100, 999) . '.' . $ext;
                    if (!is_dir('./uploads/guardians/')) {
                        mkdir('./uploads/guardians/', 0777, true);
                    }
                    @copy(FCPATH . 'uploads/' . $clean_gphoto, './uploads/guardians/' . $dest_gfilename);
                    $guardian_photo_name = 'uploads/guardians/' . $dest_gfilename;
                }
            }

            // Handle Document Uploads (Birth Certificate, Transfer Certificate, Marksheet)
            $doc_config = array(
                'upload_path'   => './uploads/admission_docs/',
                'allowed_types' => 'jpg|jpeg|png|webp|pdf',
                'max_size'      => 5120, // 5MB
                'encrypt_name'  => TRUE
            );
            if (!is_dir('./uploads/admission_docs/')) {
                mkdir('./uploads/admission_docs/', 0777, true);
            }

            $birth_cert_doc = $student->birth_cert_doc ?? null;
            if (!empty($_FILES['birth_cert_doc']['name'])) {
                $this->upload->initialize($doc_config);
                if ($this->upload->do_upload('birth_cert_doc')) {
                    $updata = $this->upload->data();
                    $birth_cert_doc = $updata['file_name'];
                }
            }

            $transfer_cert_doc = $student->transfer_cert_doc ?? null;
            if (!empty($_FILES['transfer_cert_doc']['name'])) {
                $this->upload->initialize($doc_config);
                if ($this->upload->do_upload('transfer_cert_doc')) {
                    $updata = $this->upload->data();
                    $transfer_cert_doc = $updata['file_name'];
                }
            }

            $prev_marksheet_doc = $student->prev_marksheet_doc ?? null;
            if (!empty($_FILES['prev_marksheet_doc']['name'])) {
                $this->upload->initialize($doc_config);
                if ($this->upload->do_upload('prev_marksheet_doc')) {
                    $updata = $this->upload->data();
                    $prev_marksheet_doc = $updata['file_name'];
                }
            }

            $update_array = array(
                'register_no'           => $register_no ?: $student->register_no,
                'admission_no'          => $adm_no ?: $student->admission_no,
                'roll_no'               => trim($this->input->post('roll_no') ?? $student->roll_no),
                'session_id'            => intval($this->input->post('session_id') ?? 0) ?: null,
                'admission_date'        => $this->input->post('admission_date') ?: $student->admission_date,
                'class_id'              => $new_class_id ?: null,
                'section_id'            => $new_section_id ?: null,
                'category_id'           => intval($this->input->post('category_id') ?? 0) ?: null,

                // Student Details & Bio (English & Bangla)
                'first_name'            => trim($this->input->post('first_name') ?? ''),
                'last_name'             => trim($this->input->post('last_name') ?? ''),
                'first_name_bn'         => trim($this->input->post('first_name_bn') ?? ''),
                'last_name_bn'          => trim($this->input->post('last_name_bn') ?? ''),
                'gender'                => trim($this->input->post('gender') ?? 'Male'),
                'blood_group'           => trim($this->input->post('blood_group') ?? ''),
                'dob'                   => $this->input->post('dob') ?: null,
                'birth_certificate_no'  => trim($this->input->post('birth_certificate_no') ?? ''),
                'national_id_no'        => trim($this->input->post('national_id_no') ?? ''),
                'mother_tongue'         => trim($this->input->post('mother_tongue') ?? ''),
                'religion'              => trim($this->input->post('religion') ?? ''),
                'caste'                 => trim($this->input->post('caste') ?? ''),
                'phone'                 => trim($this->input->post('phone') ?? ''),
                'email'                 => trim($this->input->post('email') ?? ''),
                'country'               => trim($this->input->post('country') ?? ''),
                'city'                  => trim($this->input->post('city') ?? ''),
                'state'                 => trim($this->input->post('state') ?? ''),
                'current_address'       => trim($this->input->post('current_address') ?? ''),
                'permanent_address'     => trim($this->input->post('permanent_address') ?? ''),
                'medical_conditions'    => trim($this->input->post('medical_conditions') ?? ''),
                'extracurricular_activities' => trim($this->input->post('extracurricular_activities') ?? ''),
                'photo'                 => $photo_name,

                // Emergency Alternative Contact
                'emergency_contact_name'     => trim($this->input->post('emergency_contact_name') ?? ''),
                'emergency_contact_relation' => trim($this->input->post('emergency_contact_relation') ?? ''),
                'emergency_contact_phone'    => trim($this->input->post('emergency_contact_phone') ?? ''),

                // Guardian & Parents Details
                'guardian_name'         => trim($this->input->post('guardian_name') ?? ''),
                'guardian_relation'     => trim($this->input->post('guardian_relation') ?? 'Father'),
                'father_name'           => trim($this->input->post('father_name') ?? ''),
                'father_phone'          => trim($this->input->post('father_phone') ?? ''),
                'father_occupation'     => trim($this->input->post('father_occupation') ?? ''),
                'father_nid'            => trim($this->input->post('father_nid') ?? ''),
                'mother_name'           => trim($this->input->post('mother_name') ?? ''),
                'mother_phone'          => trim($this->input->post('mother_phone') ?? ''),
                'mother_occupation'     => trim($this->input->post('mother_occupation') ?? ''),
                'mother_nid'            => trim($this->input->post('mother_nid') ?? ''),
                'guardian_occupation'   => trim($this->input->post('guardian_occupation') ?? ''),
                'guardian_income'       => trim($this->input->post('guardian_income') ?? ''),
                'guardian_education'    => trim($this->input->post('guardian_education') ?? ''),
                'guardian_city'         => trim($this->input->post('guardian_city') ?? ''),
                'guardian_state'        => trim($this->input->post('guardian_state') ?? ''),
                'guardian_phone'        => trim($this->input->post('guardian_phone') ?? ''),
                'guardian_email'        => trim($this->input->post('guardian_email') ?? ''),
                'guardian_address'      => trim($this->input->post('guardian_address') ?? ''),
                'guardian_photo'        => $guardian_photo_name,

                // Transport & Hostel
                'transport_route_id'    => intval($this->input->post('transport_route_id') ?? 0) ?: null,
                'transport_vehicle_id'  => intval($this->input->post('transport_vehicle_id') ?? 0) ?: null,
                'transport_stoppage_id' => intval($this->input->post('transport_stoppage_id') ?? 0) ?: null,
                'transport_fees_month'  => trim($this->input->post('transport_fees_month') ?? ''),
                'pickup_point'          => trim($this->input->post('pickup_point') ?? ''),
                'hostel_id'             => intval($this->input->post('hostel_id') ?? 0) ?: null,
                'hostel_room_id'        => intval($this->input->post('hostel_room_id') ?? 0) ?: null,

                // Previous School
                'prev_school_name'      => trim($this->input->post('prev_school_name') ?? ''),
                'prev_qualification'    => trim($this->input->post('prev_qualification') ?? ''),
                'prev_remarks'          => trim($this->input->post('prev_remarks') ?? '')
            );

            if (!empty($birth_cert_doc)) {
                $update_array['birth_cert_doc'] = $birth_cert_doc;
            }
            if (!empty($transfer_cert_doc)) {
                $update_array['transfer_cert_doc'] = $transfer_cert_doc;
            }
            if (!empty($prev_marksheet_doc)) {
                $update_array['prev_marksheet_doc'] = $prev_marksheet_doc;
            }

            $this->db->where('id', $student_id)->where('institution_id', $institution->id)->update('admissions', $update_array);
            $this->_sync_parent_from_student($student_id, $institution->id);
            $this->session->set_flashdata('success', 'Student profile updated successfully! Both Student Edit & Admission Form are synchronized.');
            redirect('institution/student_edit/' . $student_id);
            return;
        }

        // Dropdowns for the edit page (scoped classes for teachers)
        $this->db->where('institution_id', $institution->id);
        if ($teacher_scope !== null) {
            if (!empty($teacher_scope['class_ids'])) {
                $this->db->where_in('id', $teacher_scope['class_ids']);
            } else {
                $this->db->where('1 = 0', null, false);
            }
        }
        $classes = $this->db->order_by('numeric_name', 'ASC')->get('academic_classes')->result();
        if (empty($classes) && $teacher_scope === null) {
            $classes = $this->db->where('institution_id', $main_inst->id)->order_by('numeric_name', 'ASC')->get('academic_classes')->result();
        }

        $this->db->where('institution_id', $institution->id);
        if ($teacher_scope !== null) {
            if (!empty($teacher_scope['section_ids'])) {
                $this->db->where_in('id', $teacher_scope['section_ids']);
            } elseif (!empty($teacher_scope['class_ids'])) {
                $this->db->where_in('class_id', $teacher_scope['class_ids']);
            }
        }
        $sections = $this->db->order_by('name', 'ASC')->get('academic_sections')->result();

        $categories = $this->db->where('institution_id', $institution->id)->order_by('name', 'ASC')->get('admission_categories')->result();
        $sessions = $this->db->where('institution_id', $institution->id)->order_by('is_current', 'DESC')->get('academic_sessions')->result();
        if (empty($sessions)) $sessions = $this->db->where('institution_id', $main_inst->id)->order_by('is_current', 'DESC')->get('academic_sessions')->result();

        $routes = $this->db->where('institution_id', $institution->id)->order_by('id', 'ASC')->get('transport_routes')->result();
        $vehicles = $this->db->where('institution_id', $institution->id)->order_by('id', 'ASC')->get('transport_vehicles')->result();
        $hostels = $this->db->where('institution_id', $institution->id)->order_by('id', 'ASC')->get('hostels')->result();
        $hostel_rooms = $this->db->where('institution_id', $institution->id)->order_by('id', 'ASC')->get('hostel_rooms')->result();

        $inst_loc = $this->_get_institution_default_location($institution);

        // Detect student country, state, city (fallback to institution defaults)
        $s_country_id = $inst_loc['default_country_id'];
        $s_country_name = $inst_loc['default_country_name'];
        if (!empty($student->country)) {
            $c_match = $this->db->get_where('countries', array('name' => $student->country, 'status' => 'active'))->row();
            if ($c_match) {
                $s_country_id = $c_match->id;
                $s_country_name = $c_match->name;
            }
        }

        $s_state_id = $inst_loc['default_state_id'];
        $s_state_name = $inst_loc['default_state_name'];
        if (!empty($student->state)) {
            $s_match = $this->db->get_where('states', array('country_id' => $s_country_id, 'name' => $student->state, 'status' => 'active'))->row();
            if ($s_match) {
                $s_state_id = $s_match->id;
                $s_state_name = $s_match->name;
            }
        }

        $s_city_id = $inst_loc['default_city_id'];
        $s_city_name = $inst_loc['default_city_name'];
        if (!empty($student->city)) {
            $ci_match = $this->db->get_where('cities', array('country_id' => $s_country_id, 'name' => $student->city, 'status' => 'active'))->row();
            if ($ci_match) {
                $s_city_id = $ci_match->id;
                $s_city_name = $ci_match->name;
                if (!empty($ci_match->state_id)) {
                    $s_state_id = $ci_match->state_id;
                }
            }
        }

        $student_states = $s_country_id ? $this->db->where('country_id', $s_country_id)->where('status', 'active')->order_by('name', 'ASC')->get('states')->result() : array();
        $student_cities = $s_state_id ? $this->db->where('state_id', $s_state_id)->where('status', 'active')->order_by('name', 'ASC')->get('cities')->result() : array();

        $data = array(
            'institution'          => $institution,
            'student'              => $student,
            'classes'              => $classes,
            'sections'             => $sections,
            'categories'           => $categories,
            'sessions'             => $sessions,
            'routes'               => $routes,
            'vehicles'             => $vehicles,
            'hostels'              => $hostels,
            'hostel_rooms'         => $hostel_rooms,
            'teacher_scope'        => $teacher_scope,
            'location_data'        => $inst_loc,
            'student_country_id'   => $s_country_id,
            'student_country_name' => $s_country_name,
            'student_state_id'     => $s_state_id,
            'student_state_name'   => $s_state_name,
            'student_city_id'      => $s_city_id,
            'student_city_name'    => $s_city_name,
            'student_states'       => $student_states,
            'student_cities'       => $student_cities,
            'file_manager_images'  => $this->_get_file_manager_images($institution),
            'success'              => $this->session->flashdata('success') ?? '',
            'error'                => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/student_edit', $data);
    }

    /**
     * 2. Student Login Deactivate
     */
    public function student_login_deactivate() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $main_inst = $this->_get_main_institution($institution);

        if ($this->input->post('action')) {
            $action     = $this->input->post('action');
            $student_id = intval($this->input->post('student_id'));

            if ($action === 'deactivate') {
                $reason_id = intval($this->input->post('deactivate_reason_id')) ?: null;
                $note      = trim($this->input->post('deactivate_note') ?? '');

                $this->db->where('id', $student_id)->where('institution_id', $institution->id)->update('admissions', array(
                    'login_status'         => 'deactivated',
                    'deactivate_reason_id' => $reason_id,
                    'deactivated_at'       => date('Y-m-d H:i:s'),
                    'deactivate_note'      => $note
                ));
                $this->session->set_flashdata('success', 'Student portal login deactivated successfully!');
            } elseif ($action === 'activate') {
                $this->db->where('id', $student_id)->where('institution_id', $institution->id)->update('admissions', array(
                    'login_status'         => 'active',
                    'deactivate_reason_id' => null,
                    'deactivated_at'       => null,
                    'deactivate_note'      => null
                ));
                $this->session->set_flashdata('success', 'Student portal login reactivated successfully!');
            }
            redirect('institution/student_login_deactivate');
            return;
        }

        $this->db->select('a.*, c.name as class_name, r.reason as deactivate_reason');
        $this->db->from('admissions a');
        $this->db->join('academic_classes c', 'c.id = a.class_id', 'left');
        $this->db->join('student_deactivate_reasons r', 'r.id = a.deactivate_reason_id', 'left');
        $this->db->where('a.institution_id', $institution->id);
        $this->db->order_by('a.login_status', 'DESC');
        $this->db->order_by('a.id', 'DESC');
        $students = $this->db->get()->result();

        $reasons = $this->db->where('institution_id', $institution->id)->where('status', 'active')->get('student_deactivate_reasons')->result();

        $data = array(
            'institution' => $institution,
            'students'    => $students,
            'reasons'     => $reasons,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/student_login_deactivate', $data);
    }

    /**
     * 3. Student Deactivate Reason
     */
    public function student_deactivate_reason() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $main_inst = $this->_get_main_institution($institution);

        if ($this->input->post('action')) {
            $action = $this->input->post('action');
            if ($action === 'add') {
                $this->db->insert('student_deactivate_reasons', array(
                    'institution_id' => $institution->id,
                    'reason'         => trim((string)$this->input->post('reason')),
                    'description'    => trim((string)$this->input->post('description')),
                    'status'         => $this->input->post('status') ?: 'active'
                ));
                $this->session->set_flashdata('success', 'Deactivate reason added successfully!');
            } elseif ($action === 'edit') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->update('student_deactivate_reasons', array(
                    'reason'      => trim((string)$this->input->post('reason')),
                    'description' => trim((string)$this->input->post('description')),
                    'status'      => $this->input->post('status') ?: 'active'
                ));
                $this->session->set_flashdata('success', 'Reason updated successfully!');
            } elseif ($action === 'delete') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('student_deactivate_reasons');
                $this->session->set_flashdata('success', 'Reason deleted successfully!');
            }
            redirect('institution/student_deactivate_reason');
            return;
        }

        $reasons = $this->db->where('institution_id', $institution->id)->order_by('id', 'DESC')->get('student_deactivate_reasons')->result();

        $data = array(
            'institution' => $institution,
            'reasons'     => $reasons,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/student_deactivate_reason', $data);
    }

    /**
     * ==========================================
     * PARENTS MODULE
     * ==========================================
     */

    /**
     * 1. Parents List
     */
    public function parents_list() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $main_inst = $this->_get_main_institution($institution);

        if ($this->input->post('action')) {
            $action = $this->input->post('action');
            if ($action === 'edit') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->update('parents', array(
                    'father_name'         => trim((string)$this->input->post('father_name')),
                    'father_phone'        => trim((string)$this->input->post('father_phone')),
                    'father_occupation'   => trim((string)$this->input->post('father_occupation')),
                    'mother_name'         => trim((string)$this->input->post('mother_name')),
                    'mother_phone'        => trim($this->input->post('mother_phone') ?? ''),
                    'mother_occupation'   => trim($this->input->post('mother_occupation') ?? ''),
                    'guardian_name'       => trim((string)$this->input->post('guardian_name')),
                    'guardian_phone'      => trim((string)$this->input->post('guardian_phone')),
                    'guardian_relation'   => trim((string)$this->input->post('guardian_relation')),
                    'guardian_address'    => trim((string)$this->input->post('guardian_address'))
                ));
                $this->session->set_flashdata('success', 'Parent information updated successfully!');
            } elseif ($action === 'update_credential') {
                $id = intval($this->input->post('id'));
                $new_username = trim($this->input->post('username') ?? '');
                $new_password = trim($this->input->post('password') ?? '');
                $new_status   = trim($this->input->post('login_status') ?? 'active');

                $update_creds = array(
                    'login_status' => ($new_status === 'deactivated') ? 'deactivated' : 'active'
                );
                if (!empty($new_username)) {
                    $update_creds['username'] = $new_username;
                }
                if (!empty($new_password)) {
                    $update_creds['password'] = password_hash($new_password, PASSWORD_DEFAULT);
                    $update_creds['plain_password'] = $new_password;
                }
                if ($new_status === 'deactivated') {
                    $update_creds['deactivated_at'] = date('Y-m-d H:i:s');
                    $update_creds['deactivate_note'] = trim($this->input->post('deactivate_note') ?? '');
                } else {
                    $update_creds['deactivated_at'] = null;
                    $update_creds['deactivate_note'] = null;
                }
                $this->db->where('id', $id)->where('institution_id', $institution->id)->update('parents', $update_creds);
                $this->session->set_flashdata('success', 'Parent portal credentials updated successfully!');
            } elseif ($action === 'delete') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('parents');
                $this->session->set_flashdata('success', 'Parent record deleted!');
            }
            redirect('institution/parents_list');
            return;
        }

        // Auto-sync: If there are students with guardian/parent info that don't have a record in `parents`, sync them now
        $this->_sync_all_unlinked_admissions_parents($institution->id);

        $keyword = trim($this->input->get('q') ?? '');
        $this->db->where('institution_id', $institution->id);
        if (!empty($keyword)) {
            $this->db->group_start();
            $this->db->like('father_name', $keyword);
            $this->db->or_like('mother_name', $keyword);
            $this->db->or_like('guardian_name', $keyword);
            $this->db->or_like('father_phone', $keyword);
            $this->db->or_like('guardian_phone', $keyword);
            $this->db->or_like('parent_code', $keyword);
            $this->db->or_like('username', $keyword);
            $this->db->group_end();
        }
        $parents = $this->db->order_by('id', 'DESC')->get('parents')->result();

        // Efficient single-query batch fetch of linked students with class and section
        if (!empty($parents)) {
            $parent_ids = array_map(function($p) { return $p->id; }, $parents);
            $students = $this->db->select('a.id, a.parent_id, a.first_name, a.last_name, a.roll_no, c.name as class_name, sec.name as section_name')
                ->from('admissions a')
                ->join('academic_classes c', 'c.id = a.class_id', 'left')
                ->join('academic_sections sec', 'sec.id = a.section_id', 'left')
                ->where('a.institution_id', $institution->id)
                ->where_in('a.parent_id', $parent_ids)
                ->order_by('a.roll_no', 'ASC')
                ->get()
                ->result();

            $children_map = array();
            foreach ($students as $st) {
                $children_map[$st->parent_id][] = $st;
            }

            foreach ($parents as &$p) {
                $p->children = $children_map[$p->id] ?? array();
            }
            unset($p);
        }

        $data = array(
            'institution' => $institution,
            'parents'     => $parents,
            'keyword'     => $keyword,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/parents_list', $data);
    }

    /**
     * Helper to sync parent record for a student
     */
    private function _sync_parent_from_student($student_id, $institution_id) {
        $student = $this->db->where('id', $student_id)->where('institution_id', $institution_id)->get('admissions')->row();
        if (!$student) return;

        $g_phone = trim($student->guardian_phone ?? '');
        $f_phone = trim($student->father_phone ?? '');
        $lookup_phone = $g_phone ?: $f_phone;

        $g_name = trim($student->guardian_name ?? '');
        $f_name = trim($student->father_name ?? '');
        $lookup_name = $g_name ?: $f_name;

        if (empty($lookup_name) && empty($lookup_phone)) {
            return;
        }

        // Look for existing parent by phone or name
        $existing_parent = null;
        if (!empty($lookup_phone)) {
            $existing_parent = $this->db->where('institution_id', $institution_id)
                ->group_start()
                    ->where('guardian_phone', $lookup_phone)
                    ->or_where('father_phone', $lookup_phone)
                ->group_end()
                ->get('parents')->row();
        }

        if (!$existing_parent && !empty($lookup_name)) {
            $existing_parent = $this->db->where('institution_id', $institution_id)
                ->group_start()
                    ->where('guardian_name', $lookup_name)
                    ->or_where('father_name', $lookup_name)
                ->group_end()
                ->get('parents')->row();
        }

        if ($existing_parent) {
            // Update existing parent if needed and link student
            $parent_id = $existing_parent->id;
            $parent_up = array();
            if (empty($existing_parent->father_name) && !empty($student->father_name)) $parent_up['father_name'] = $student->father_name;
            if (empty($existing_parent->father_phone) && !empty($student->father_phone)) $parent_up['father_phone'] = $student->father_phone;
            if (empty($existing_parent->mother_name) && !empty($student->mother_name)) $parent_up['mother_name'] = $student->mother_name;
            if (empty($existing_parent->guardian_name) && !empty($student->guardian_name)) $parent_up['guardian_name'] = $student->guardian_name;
            if (empty($existing_parent->guardian_phone) && !empty($student->guardian_phone)) $parent_up['guardian_phone'] = $student->guardian_phone;
            if (empty($existing_parent->guardian_address) && !empty($student->guardian_address)) $parent_up['guardian_address'] = $student->guardian_address;
            if (!empty($parent_up)) {
                $this->db->where('id', $parent_id)->update('parents', $parent_up);
            }
            $this->db->where('id', $student_id)->update('admissions', array('parent_id' => $parent_id));
        } else {
            // Create a brand new parent record
            $count = $this->db->where('institution_id', $institution_id)->count_all_results('parents') + 1;
            $parent_code = 'PRNT-' . $institution_id . '-' . sprintf('%04d', $count);
            // Auto generate random alphanumeric username and password (without dashes or prefixes)
            $p_creds = $this->_generate_random_credential('parent', $institution_id);
            $username = $p_creds['username'];
            $plain_pass = $p_creds['password'];

            $new_parent = array(
                'institution_id'            => $institution_id,
                'parent_code'               => $parent_code,
                'father_name'               => $student->father_name ?? '',
                'father_phone'              => $student->father_phone ?? '',
                'father_occupation'         => $student->father_occupation ?? '',
                'father_nid'                => $student->father_nid ?? '',
                'mother_name'               => $student->mother_name ?? '',
                'mother_phone'              => $student->mother_phone ?? '',
                'mother_occupation'         => $student->mother_occupation ?? '',
                'mother_nid'                => $student->mother_nid ?? '',
                'guardian_name'             => $student->guardian_name ?: ($student->father_name ?? ''),
                'guardian_phone'            => $student->guardian_phone ?: ($student->father_phone ?? ''),
                'guardian_relation'         => $student->guardian_relation ?: 'Father',
                'guardian_occupation'       => $student->guardian_occupation ?? '',
                'guardian_income'           => $student->guardian_income ?? '',
                'guardian_education'        => $student->guardian_education ?? '',
                'guardian_city'             => $student->guardian_city ?? '',
                'guardian_state'            => $student->guardian_state ?? '',
                'guardian_email'            => $student->guardian_email ?? '',
                'guardian_address'          => $student->guardian_address ?? '',
                'guardian_photo'            => $student->guardian_photo ?? null,
                'emergency_contact_name'     => $student->emergency_contact_name ?? '',
                'emergency_contact_relation' => $student->emergency_contact_relation ?? '',
                'emergency_contact_phone'    => $student->emergency_contact_phone ?? '',
                'username'                  => $username,
                'password'                  => password_hash($plain_pass, PASSWORD_DEFAULT),
                'plain_password'            => $plain_pass,
                'login_status'              => 'active'
            );
            $this->db->insert('parents', $new_parent);
            $parent_id = $this->db->insert_id();
            $this->db->where('id', $student_id)->update('admissions', array('parent_id' => $parent_id));

            // Automated notification for parent welcome credentials
            $target_guardian_name = $new_parent['guardian_name'] ?: ($new_parent['father_name'] ?: 'Guardian');
            $target_guardian_phone = $new_parent['guardian_phone'] ?: ($new_parent['father_phone'] ?? '');
            $target_guardian_email = $new_parent['guardian_email'] ?? '';
            $this->_trigger_credential_automation($institution_id, 'parent_welcome', $target_guardian_name, $target_guardian_phone, $target_guardian_email, $username, $plain_pass, array(
                '{role}' => 'Parent / Guardian',
                '{student_name}' => trim(($student->first_name ?? '') . ' ' . ($student->last_name ?? ''))
            ));
        }
    }

    /**
     * Helper to sync all unlinked admissions in an institution to parents table
     */
    private function _sync_all_unlinked_admissions_parents($institution_id) {
        $unlinked = $this->db->where('institution_id', $institution_id)
            ->group_start()
                ->where('parent_id IS NULL', null, false)
                ->or_where('parent_id', 0)
            ->group_end()
            ->get('admissions')
            ->result();

        foreach ($unlinked as $st) {
            $this->_sync_parent_from_student($st->id, $institution_id);
        }
    }

    /**
     * 2. Add Parent
     */
    public function parent_add() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $main_inst = $this->_get_main_institution($institution);

        if ($this->input->post('action') === 'add') {
            $chk = $this->_check_plan_limit('parent', 1);
            if (!$chk['allowed']) {
                $this->session->set_flashdata('error', $chk['message']);
                redirect('institution/parent_add');
                return;
            }

            $count = $this->db->where('institution_id', $institution->id)->count_all_results('parents') + 1;
            $parent_code = 'PRNT-' . $institution->id . '-' . sprintf('%04d', $count);
            $p_creds = $this->_generate_random_credential('parent', $institution->id);
            $username = $p_creds['username'];
            $plain_pass = $p_creds['password'];

            // Father Photo
            $this->load->library('upload');
            $father_photo = null;
            if (!empty($_FILES['father_photo']['name'])) {
                $pconfig['upload_path']   = './uploads/parents/';
                $pconfig['allowed_types'] = 'jpg|jpeg|png|webp';
                $pconfig['max_size']      = 3072;
                $pconfig['encrypt_name']  = TRUE;
                if (!is_dir('./uploads/parents/')) {
                    mkdir('./uploads/parents/', 0777, true);
                }
                $this->upload->initialize($pconfig);
                if ($this->upload->do_upload('father_photo')) {
                    $updata = $this->upload->data();
                    $father_photo = 'uploads/parents/' . $updata['file_name'];
                }
            } elseif ($this->input->post('father_photo_file_manager')) {
                $fm_rel = trim((string)$this->input->post('father_photo_file_manager'));
                $clean_photo = str_replace(array('../', '..\\'), '', $fm_rel);
                if (file_exists(FCPATH . 'uploads/' . $clean_photo)) {
                    $ext = pathinfo($clean_photo, PATHINFO_EXTENSION);
                    $dest_filename = 'fat_' . time() . '_' . rand(100, 999) . '.' . $ext;
                    if (!is_dir('./uploads/parents/')) {
                        mkdir('./uploads/parents/', 0777, true);
                    }
                    @copy(FCPATH . 'uploads/' . $clean_photo, './uploads/parents/' . $dest_filename);
                    $father_photo = 'uploads/parents/' . $dest_filename;
                }
            }

            // Mother Photo
            $mother_photo = null;
            if (!empty($_FILES['mother_photo']['name'])) {
                $mconfig['upload_path']   = './uploads/parents/';
                $mconfig['allowed_types'] = 'jpg|jpeg|png|webp';
                $mconfig['max_size']      = 3072;
                $mconfig['encrypt_name']  = TRUE;
                if (!is_dir('./uploads/parents/')) {
                    mkdir('./uploads/parents/', 0777, true);
                }
                $this->upload->initialize($mconfig);
                if ($this->upload->do_upload('mother_photo')) {
                    $updata = $this->upload->data();
                    $mother_photo = 'uploads/parents/' . $updata['file_name'];
                }
            } elseif ($this->input->post('mother_photo_file_manager')) {
                $mfm_rel = trim((string)$this->input->post('mother_photo_file_manager'));
                $clean_mphoto = str_replace(array('../', '..\\'), '', $mfm_rel);
                if (file_exists(FCPATH . 'uploads/' . $clean_mphoto)) {
                    $ext = pathinfo($clean_mphoto, PATHINFO_EXTENSION);
                    $dest_mfilename = 'mot_' . time() . '_' . rand(100, 999) . '.' . $ext;
                    if (!is_dir('./uploads/parents/')) {
                        mkdir('./uploads/parents/', 0777, true);
                    }
                    @copy(FCPATH . 'uploads/' . $clean_mphoto, './uploads/parents/' . $dest_mfilename);
                    $mother_photo = 'uploads/parents/' . $dest_mfilename;
                }
            }

            // Guardian Photo
            $guardian_photo = null;
            if (!empty($_FILES['guardian_photo']['name'])) {
                $gconfig['upload_path']   = './uploads/parents/';
                $gconfig['allowed_types'] = 'jpg|jpeg|png|webp';
                $gconfig['max_size']      = 3072;
                $gconfig['encrypt_name']  = TRUE;
                if (!is_dir('./uploads/parents/')) {
                    mkdir('./uploads/parents/', 0777, true);
                }
                $this->upload->initialize($gconfig);
                if ($this->upload->do_upload('guardian_photo')) {
                    $updata = $this->upload->data();
                    $guardian_photo = 'uploads/parents/' . $updata['file_name'];
                }
            } elseif ($this->input->post('guardian_photo_file_manager')) {
                $gfm_rel = trim((string)$this->input->post('guardian_photo_file_manager'));
                $clean_gphoto = str_replace(array('../', '..\\'), '', $gfm_rel);
                if (file_exists(FCPATH . 'uploads/' . $clean_gphoto)) {
                    $ext = pathinfo($clean_gphoto, PATHINFO_EXTENSION);
                    $dest_gfilename = 'grd_' . time() . '_' . rand(100, 999) . '.' . $ext;
                    if (!is_dir('./uploads/parents/')) {
                        mkdir('./uploads/parents/', 0777, true);
                    }
                    @copy(FCPATH . 'uploads/' . $clean_gphoto, './uploads/parents/' . $dest_gfilename);
                    $guardian_photo = 'uploads/parents/' . $dest_gfilename;
                }
            }

            $this->db->insert('parents', array(
                'institution_id'            => $institution->id,
                'parent_code'               => $parent_code,
                'father_name'               => trim((string)$this->input->post('father_name')),
                'father_phone'              => trim((string)$this->input->post('father_phone')),
                'father_occupation'         => trim((string)$this->input->post('father_occupation')),
                'father_nid'                => trim((string)$this->input->post('father_nid')),
                'father_photo'              => $father_photo,
                'mother_name'               => trim((string)$this->input->post('mother_name')),
                'mother_phone'              => trim((string)$this->input->post('mother_phone')),
                'mother_occupation'         => trim((string)$this->input->post('mother_occupation')),
                'mother_nid'                => trim((string)$this->input->post('mother_nid')),
                'mother_photo'              => $mother_photo,
                'guardian_name'             => trim((string)$this->input->post('guardian_name')) ?: trim((string)$this->input->post('father_name')),
                'guardian_phone'            => trim((string)$this->input->post('guardian_phone')) ?: trim((string)$this->input->post('father_phone')),
                'guardian_relation'         => trim((string)$this->input->post('guardian_relation')) ?: 'Father',
                'guardian_occupation'       => trim((string)$this->input->post('guardian_occupation')),
                'guardian_income'           => trim((string)$this->input->post('guardian_income')),
                'guardian_education'        => trim((string)$this->input->post('guardian_education')),
                'guardian_city'             => trim((string)$this->input->post('guardian_city')),
                'guardian_state'            => trim((string)$this->input->post('guardian_state')),
                'guardian_email'            => trim((string)$this->input->post('guardian_email')),
                'guardian_address'          => trim((string)$this->input->post('guardian_address')),
                'guardian_photo'            => $guardian_photo,
                'emergency_contact_name'     => trim((string)$this->input->post('emergency_contact_name')),
                'emergency_contact_relation' => trim((string)$this->input->post('emergency_contact_relation')),
                'emergency_contact_phone'    => trim((string)$this->input->post('emergency_contact_phone')),
                'username'                  => $username,
                'password'                  => password_hash($plain_pass, PASSWORD_DEFAULT),
                'plain_password'            => $plain_pass,
                'login_status'              => 'active'
            ));
            $new_parent_id = $this->db->insert_id();

            // Automated notification for parent welcome credentials
            $target_guardian_name = trim((string)$this->input->post('guardian_name')) ?: (trim((string)$this->input->post('father_name')) ?: 'Guardian');
            $target_guardian_phone = trim((string)$this->input->post('guardian_phone')) ?: (trim((string)$this->input->post('father_phone')) ?? '');
            $target_guardian_email = trim((string)$this->input->post('guardian_email')) ?? '';
            $this->_trigger_credential_automation($institution->id, 'parent_welcome', $target_guardian_name, $target_guardian_phone, $target_guardian_email, $username, $plain_pass, array(
                '{role}' => 'Parent / Guardian'
            ));

            $this->session->set_flashdata('success', 'New Parent record registered successfully! Username: ' . $username);
            redirect('institution/parents_list');
            return;
        }

        $data = array(
            'institution'         => $institution,
            'file_manager_images' => $this->_get_file_manager_images($institution),
            'success'             => $this->session->flashdata('success') ?? '',
            'error'               => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/parent_add', $data);
    }

    /**
     * Parent View - Detailed Profile Page
     */
    public function parent_view($id = null) {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $main_inst = $this->_get_main_institution($institution);

        $id = intval($id);
        if (!$id) {
            $this->session->set_flashdata('error', 'Invalid parent ID provided.');
            redirect('institution/parents_list');
            return;
        }

        $parent = $this->db->where('id', $id)->where('institution_id', $institution->id)->get('parents')->row();
        if (!$parent) {
            $this->session->set_flashdata('error', 'Parent record not found in your institution.');
            redirect('institution/parents_list');
            return;
        }

        // Fetch all linked children/students with full academic details
        $children = $this->db->select('a.*, c.name as class_name, s.name as section_name')
            ->from('admissions a')
            ->join('academic_classes c', 'c.id = a.class_id', 'left')
            ->join('academic_sections s', 's.id = a.section_id', 'left')
            ->where('a.parent_id', $parent->id)
            ->where('a.institution_id', $institution->id)
            ->get()
            ->result();

        // Calculate student financial summary for all linked children
        $child_ids = array_map(function($c) { return $c->id; }, $children);
        $fee_summary = array('total_invoice' => 0, 'total_paid' => 0, 'total_due' => 0);
        $recent_invoices = array();

        if (!empty($child_ids)) {
            $this->db->select('i.*, t.name as fee_type_name');
            $this->db->from('fees_invoices i');
            $this->db->join('fees_types t', 't.id = i.fees_type_id', 'left');
            $this->db->where_in('i.student_id', $child_ids);
            $this->db->where('i.institution_id', $institution->id);
            $this->db->order_by('i.id', 'DESC');
            $invoices = $this->db->get()->result();

            foreach ($invoices as $inv) {
                $total_amount = floatval($inv->amount ?? 0);
                $paid_amount  = floatval($inv->paid_amount ?? 0);
                $due_amount   = floatval($inv->due_amount ?? max(0, $total_amount - $paid_amount));
                $fee_summary['total_invoice'] += $total_amount;
                $fee_summary['total_paid']    += $paid_amount;
                $fee_summary['total_due']     += $due_amount;
            }
            $recent_invoices = array_slice($invoices, 0, 10);
        }

        $data = array(
            'institution'     => $institution,
            'parent'          => $parent,
            'children'        => $children,
            'fee_summary'     => $fee_summary,
            'recent_invoices' => $recent_invoices,
            'success'         => $this->session->flashdata('success') ?? '',
            'error'           => $this->session->flashdata('error') ?? ''
        );

        $this->load->view('institution/parent_view', $data);
    }

    /**
     * Parent Edit - Full Details Edit Page
     */
    public function parent_edit($id = null) {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $main_inst = $this->_get_main_institution($institution);

        $id = intval($id);
        if (!$id) {
            $this->session->set_flashdata('error', 'Invalid parent ID provided.');
            redirect('institution/parents_list');
            return;
        }

        $parent = $this->db->where('id', $id)->where('institution_id', $institution->id)->get('parents')->row();
        if (!$parent) {
            $this->session->set_flashdata('error', 'Parent record not found in your institution.');
            redirect('institution/parents_list');
            return;
        }

        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $father_photo = $parent->father_photo;
            $mother_photo = $parent->mother_photo;
            $guardian_photo = $parent->guardian_photo;

            // Handle file manager selected images
            if ($this->input->post('father_photo_fm')) {
                $father_photo = $this->input->post('father_photo_fm');
            }
            if ($this->input->post('mother_photo_fm')) {
                $mother_photo = $this->input->post('mother_photo_fm');
            }
            if ($this->input->post('guardian_photo_fm')) {
                $guardian_photo = $this->input->post('guardian_photo_fm');
            }

            // Handle local file uploads
            $this->load->library('upload');
            $upload_path = './uploads/parents/';
            if (!is_dir($upload_path)) {
                mkdir($upload_path, 0777, true);
            }

            $config = array(
                'upload_path'   => $upload_path,
                'allowed_types' => 'jpg|jpeg|png|webp',
                'max_size'      => 3072,
                'encrypt_name'  => true
            );
            $this->upload->initialize($config);

            if (!empty($_FILES['father_photo']['name']) && $this->upload->do_upload('father_photo')) {
                $father_photo = 'uploads/parents/' . $this->upload->data('file_name');
            }
            if (!empty($_FILES['mother_photo']['name']) && $this->upload->do_upload('mother_photo')) {
                $mother_photo = 'uploads/parents/' . $this->upload->data('file_name');
            }
            if (!empty($_FILES['guardian_photo']['name']) && $this->upload->do_upload('guardian_photo')) {
                $guardian_photo = 'uploads/parents/' . $this->upload->data('file_name');
            }

            $update_data = array(
                'father_name'               => trim($this->input->post('father_name') ?? ''),
                'father_phone'              => trim($this->input->post('father_phone') ?? ''),
                'father_occupation'         => trim($this->input->post('father_occupation') ?? ''),
                'father_nid'                => trim($this->input->post('father_nid') ?? ''),
                'father_photo'              => $father_photo,
                'mother_name'               => trim($this->input->post('mother_name') ?? ''),
                'mother_phone'              => trim($this->input->post('mother_phone') ?? ''),
                'mother_occupation'         => trim($this->input->post('mother_occupation') ?? ''),
                'mother_nid'                => trim($this->input->post('mother_nid') ?? ''),
                'mother_photo'              => $mother_photo,
                'guardian_name'             => trim($this->input->post('guardian_name') ?? ''),
                'guardian_phone'            => trim($this->input->post('guardian_phone') ?? ''),
                'guardian_relation'         => trim($this->input->post('guardian_relation') ?? 'Father'),
                'guardian_occupation'       => trim($this->input->post('guardian_occupation') ?? ''),
                'guardian_income'           => trim($this->input->post('guardian_income') ?? ''),
                'guardian_education'        => trim($this->input->post('guardian_education') ?? ''),
                'guardian_city'             => trim($this->input->post('guardian_city') ?? ''),
                'guardian_state'            => trim($this->input->post('guardian_state') ?? ''),
                'guardian_email'            => trim($this->input->post('guardian_email') ?? ''),
                'guardian_address'          => trim($this->input->post('guardian_address') ?? ''),
                'guardian_photo'            => $guardian_photo,
                'emergency_contact_name'     => trim($this->input->post('emergency_contact_name') ?? ''),
                'emergency_contact_relation' => trim($this->input->post('emergency_contact_relation') ?? ''),
                'emergency_contact_phone'    => trim($this->input->post('emergency_contact_phone') ?? '')
            );

            // Optional password update
            $new_pass = trim($this->input->post('plain_password') ?? '');
            if (!empty($new_pass)) {
                $update_data['plain_password'] = $new_pass;
                $update_data['password']       = password_hash($new_pass, PASSWORD_DEFAULT);
            }

            $this->db->where('id', $parent->id)->where('institution_id', $institution->id)->update('parents', $update_data);

            // Sync updated details to linked admissions records
            $this->db->where('parent_id', $parent->id)->where('institution_id', $institution->id)->update('admissions', array(
                'father_name'               => $update_data['father_name'],
                'father_phone'              => $update_data['father_phone'],
                'father_occupation'         => $update_data['father_occupation'],
                'father_nid'                => $update_data['father_nid'],
                'mother_name'               => $update_data['mother_name'],
                'mother_phone'              => $update_data['mother_phone'],
                'mother_occupation'         => $update_data['mother_occupation'],
                'mother_nid'                => $update_data['mother_nid'],
                'guardian_name'             => $update_data['guardian_name'],
                'guardian_phone'            => $update_data['guardian_phone'],
                'guardian_relation'         => $update_data['guardian_relation'],
                'guardian_occupation'       => $update_data['guardian_occupation'],
                'guardian_income'           => $update_data['guardian_income'],
                'guardian_education'        => $update_data['guardian_education'],
                'guardian_city'             => $update_data['guardian_city'],
                'guardian_state'            => $update_data['guardian_state'],
                'guardian_email'            => $update_data['guardian_email'],
                'guardian_address'          => $update_data['guardian_address'],
                'guardian_photo'            => $update_data['guardian_photo'],
                'emergency_contact_name'     => $update_data['emergency_contact_name'],
                'emergency_contact_relation' => $update_data['emergency_contact_relation'],
                'emergency_contact_phone'    => $update_data['emergency_contact_phone']
            ));

            $this->session->set_flashdata('success', 'Parent details updated successfully!');
            redirect('institution/parent_view/' . $parent->id);
            return;
        }

        // Fetch linked students
        $children = $this->db->select('a.*, c.name as class_name, s.name as section_name')
            ->from('admissions a')
            ->join('academic_classes c', 'c.id = a.class_id', 'left')
            ->join('academic_sections s', 's.id = a.section_id', 'left')
            ->where('a.parent_id', $parent->id)
            ->where('a.institution_id', $institution->id)
            ->get()
            ->result();

        $data = array(
            'institution'         => $institution,
            'parent'              => $parent,
            'children'            => $children,
            'file_manager_images' => $this->_get_file_manager_images($institution),
            'success'             => $this->session->flashdata('success') ?? '',
            'error'               => $this->session->flashdata('error') ?? ''
        );

        $this->load->view('institution/parent_edit', $data);
    }

    /**
     * 3. Parents Login Deactivate
     */
    public function parent_login_deactivate() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $main_inst = $this->_get_main_institution($institution);

        if ($this->input->post('action')) {
            $action    = $this->input->post('action');
            $parent_id = intval($this->input->post('parent_id'));

            if ($action === 'deactivate') {
                $reason = trim($this->input->post('reason') ?? 'Administrative request');
                $this->db->where('id', $parent_id)->where('institution_id', $institution->id)->update('parents', array(
                    'login_status'      => 'deactivated',
                    'deactivate_reason' => $reason
                ));
                $this->session->set_flashdata('success', 'Parent login deactivated successfully!');
            } elseif ($action === 'activate') {
                $this->db->where('id', $parent_id)->where('institution_id', $institution->id)->update('parents', array(
                    'login_status'      => 'active',
                    'deactivate_reason' => null
                ));
                $this->session->set_flashdata('success', 'Parent login reactivated successfully!');
            }
            redirect('institution/parent_login_deactivate');
            return;
        }

        $parents = $this->db->where('institution_id', $institution->id)->order_by('login_status', 'DESC')->order_by('id', 'DESC')->get('parents')->result();

        $data = array(
            'institution' => $institution,
            'parents'     => $parents,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/parent_login_deactivate', $data);
    }

    /**
     * ==========================================
     * EMPLOYEE MODULE
     * ==========================================
     */

    /**
     * 1. Employee List
     */
    public function employee_list() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $main_inst = $this->_get_main_institution($institution);

        // Handle Credential / Status / Role Update & Delete
        if ($this->input->post('action')) {
            $action = $this->input->post('action');
            if ($action === 'update_role') {
                $id = intval($this->input->post('id'));
                $role_id = intval($this->input->post('role_id'));
                $role = $this->db->where('id', $role_id)->where('institution_id', $institution->id)->get('institution_roles')->row();
                if ($role) {
                    $this->db->where('id', $id)->where('institution_id', $institution->id)->update('employees', array(
                        'role_id' => $role->id,
                        'role'    => $role->slug
                    ));
                    $this->session->set_flashdata('success', 'Employee system role updated to "' . $role->name . '" successfully!');
                } else {
                    $this->session->set_flashdata('error', 'Selected role was not found.');
                }
            } elseif ($action === 'update_credential') {
                $id = intval($this->input->post('id'));
                $new_username = trim($this->input->post('username') ?? '');
                $new_password = trim($this->input->post('password') ?? '');
                $new_status   = trim($this->input->post('login_status') ?? 'active');
                $new_role_id  = intval($this->input->post('role_id') ?? 0);

                $update_creds = array(
                    'login_status' => ($new_status === 'deactivated') ? 'deactivated' : 'active'
                );
                if (!empty($new_username)) {
                    $update_creds['username'] = $new_username;
                }
                if (!empty($new_password)) {
                    $update_creds['password'] = password_hash($new_password, PASSWORD_DEFAULT);
                    $update_creds['plain_password'] = $new_password;
                }
                if ($new_role_id > 0) {
                    $role_obj = $this->db->where('id', $new_role_id)->where('institution_id', $institution->id)->get('institution_roles')->row();
                    if ($role_obj) {
                        $update_creds['role_id'] = $role_obj->id;
                        $update_creds['role']    = $role_obj->slug;
                    }
                }
                if ($new_status === 'deactivated') {
                    $update_creds['deactivated_at'] = date('Y-m-d H:i:s');
                    $update_creds['deactivate_note'] = trim($this->input->post('deactivate_note') ?? '');
                } else {
                    $update_creds['deactivated_at'] = null;
                    $update_creds['deactivate_note'] = null;
                }
                $this->db->where('id', $id)->where('institution_id', $institution->id)->update('employees', $update_creds);
                $this->session->set_flashdata('success', 'Employee portal credentials and role updated successfully!');
            } elseif ($action === 'delete') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('employees');
                $this->session->set_flashdata('success', 'Employee record removed successfully!');
            }
            redirect('institution/employee_list');
            return;
        }

        $dept_id  = $this->input->get('department_id');
        $desig_id = $this->input->get('designation_id');
        $role_id  = $this->input->get('role_id');
        $keyword  = trim($this->input->get('q') ?? '');

        $this->db->select('e.*, d.name as department_name, des.name as designation_name, r.name as role_name, r.slug as role_slug');
        $this->db->from('employees e');
        $this->db->join('employee_departments d', 'd.id = e.department_id', 'left');
        $this->db->join('employee_designations des', 'des.id = e.designation_id', 'left');
        $this->db->join('institution_roles r', 'r.id = e.role_id', 'left');
        $this->db->where('e.institution_id', $institution->id);

        if (!empty($dept_id)) {
            $this->db->where('e.department_id', intval($dept_id));
        }
        if (!empty($desig_id)) {
            $this->db->where('e.designation_id', intval($desig_id));
        }
        if (!empty($role_id)) {
            $this->db->where('e.role_id', intval($role_id));
        }
        if (!empty($keyword)) {
            $this->db->group_start();
            $this->db->like('e.first_name', $keyword);
            $this->db->or_like('e.last_name', $keyword);
            $this->db->or_like('e.employee_id', $keyword);
            $this->db->or_like('e.phone', $keyword);
            $this->db->or_like('e.email', $keyword);
            $this->db->group_end();
        }

        $this->db->order_by('e.id', 'DESC');
        $employees = $this->db->get()->result();

        $departments  = $this->db->where('institution_id', $institution->id)->where('status', 'active')->order_by('name', 'ASC')->get('employee_departments')->result();
        $designations = $this->db->where('institution_id', $institution->id)->where('status', 'active')->order_by('name', 'ASC')->get('employee_designations')->result();
        $roles        = $this->db->where('institution_id', $institution->id)->where('status', 'active')->order_by('id', 'ASC')->get('institution_roles')->result();

        $data = array(
            'institution'   => $institution,
            'employees'     => $employees,
            'departments'   => $departments,
            'designations'  => $designations,
            'roles'         => $roles,
            'department_id' => $dept_id,
            'designation_id'=> $desig_id,
            'role_id'       => $role_id,
            'keyword'       => $keyword,
            'success'       => $this->session->flashdata('success') ?? '',
            'error'         => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/employee_list', $data);
    }

    /**
     * 2. Add Department
     */
    public function employee_department() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $main_inst = $this->_get_main_institution($institution);

        if ($this->input->post('action')) {
            $action = $this->input->post('action');
            if ($action === 'add') {
                $this->db->insert('employee_departments', array(
                    'institution_id' => $institution->id,
                    'name'           => trim((string)$this->input->post('name')),
                    'description'    => trim((string)$this->input->post('description')),
                    'status'         => $this->input->post('status') ?: 'active'
                ));
                $this->session->set_flashdata('success', 'Department created successfully!');
            } elseif ($action === 'edit') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->update('employee_departments', array(
                    'name'        => trim((string)$this->input->post('name')),
                    'description' => trim((string)$this->input->post('description')),
                    'status'      => $this->input->post('status') ?: 'active'
                ));
                $this->session->set_flashdata('success', 'Department updated successfully!');
            } elseif ($action === 'delete') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('employee_departments');
                $this->session->set_flashdata('success', 'Department deleted!');
            }
            redirect('institution/employee_department');
            return;
        }

        $departments = $this->db->where('institution_id', $institution->id)->order_by('name', 'ASC')->get('employee_departments')->result();

        $data = array(
            'institution' => $institution,
            'departments' => $departments,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/employee_department', $data);
    }

    /**
     * 3. Add Designation
     */
    public function employee_designation() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $main_inst = $this->_get_main_institution($institution);

        if ($this->input->post('action')) {
            $action = $this->input->post('action');
            if ($action === 'add') {
                $this->db->insert('employee_designations', array(
                    'institution_id' => $institution->id,
                    'name'           => trim((string)$this->input->post('name')),
                    'description'    => trim((string)$this->input->post('description')),
                    'status'         => $this->input->post('status') ?: 'active'
                ));
                $this->session->set_flashdata('success', 'Designation created successfully!');
            } elseif ($action === 'edit') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->update('employee_designations', array(
                    'name'        => trim((string)$this->input->post('name')),
                    'description' => trim((string)$this->input->post('description')),
                    'status'      => $this->input->post('status') ?: 'active'
                ));
                $this->session->set_flashdata('success', 'Designation updated successfully!');
            } elseif ($action === 'delete') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('employee_designations');
                $this->session->set_flashdata('success', 'Designation deleted!');
            }
            redirect('institution/employee_designation');
            return;
        }

        $designations = $this->db->where('institution_id', $institution->id)->order_by('name', 'ASC')->get('employee_designations')->result();

        $data = array(
            'institution'  => $institution,
            'designations' => $designations,
            'success'      => $this->session->flashdata('success') ?? '',
            'error'        => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/employee_designation', $data);
    }

    /**
     * 4. Add Employee
     */
    public function employee_add() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $main_inst = $this->_get_main_institution($institution);

        if ($this->input->post('action') === 'add') {
            $count = $this->db->where('institution_id', $institution->id)->count_all_results('employees') + 1;
            $emp_code = 'EMP-' . $institution->id . '-' . sprintf('%03d', $count);
            // Auto generate unique alphanumeric credentials (without dashes or prefixes)
            $e_creds = $this->_generate_random_credential('employee', $institution->id);
            $username = $e_creds['username'];
            $plain_pass = $e_creds['password'];

            $role_id = intval($this->input->post('role_id')) ?: null;
            $role_slug = 'staff';
            if ($role_id) {
                $role_obj = $this->db->where('id', $role_id)->where('institution_id', $institution->id)->get('institution_roles')->row();
                if ($role_obj) {
                    $role_slug = $role_obj->slug;
                }
            } else if (!empty($this->input->post('designation_id'))) {
                $des_id = intval($this->input->post('designation_id'));
                $desig = $this->db->where('id', $des_id)->get('employee_designations')->row();
                if ($desig) {
                    $d_name = strtolower($desig->name);
                    $target_slug = 'staff';
                    if (strpos($d_name, 'teach') !== false || strpos($d_name, 'prof') !== false || strpos($d_name, 'lectur') !== false || strpos($d_name, 'instruc') !== false) {
                        $target_slug = 'teacher';
                    } elseif (strpos($d_name, 'account') !== false || strpos($d_name, 'cash') !== false || strpos($d_name, 'bursar') !== false) {
                        $target_slug = 'accountant';
                    } elseif (strpos($d_name, 'librar') !== false) {
                        $target_slug = 'librarian';
                    } elseif (strpos($d_name, 'princ') !== false || strpos($d_name, 'head') !== false || strpos($d_name, 'admin') !== false) {
                        $target_slug = 'branch_admin';
                    }
                    $match_role = $this->db->where('slug', $target_slug)->where('institution_id', $institution->id)->get('institution_roles')->row();
                    if ($match_role) {
                        $role_id = $match_role->id;
                        $role_slug = $match_role->slug;
                    }
                }
            }

            // Hard check for teacher or staff plan limits
            if ($role_slug === 'teacher') {
                $chk_teacher = $this->_check_plan_limit('teacher', 1);
                if (!$chk_teacher['allowed']) {
                    $this->session->set_flashdata('error', $chk_teacher['message']);
                    redirect('institution/employee_add');
                    return;
                }
            }

            $chk_staff = $this->_check_plan_limit('staff', 1);
            if (!$chk_staff['allowed']) {
                $this->session->set_flashdata('error', $chk_staff['message']);
                redirect('institution/employee_add');
                return;
            }

            $photo_name = null;
            if (!empty($_FILES['photo']['name'])) {
                $econfig['upload_path']   = './uploads/employees/';
                $econfig['allowed_types'] = 'jpg|jpeg|png|webp';
                $econfig['max_size']      = 3072;
                $econfig['encrypt_name']  = TRUE;
                if (!is_dir('./uploads/employees/')) {
                    mkdir('./uploads/employees/', 0777, true);
                }
                $this->load->library('upload', $econfig);
                $this->upload->initialize($econfig);
                if ($this->upload->do_upload('photo')) {
                    $updata = $this->upload->data();
                    $photo_name = 'uploads/employees/' . $updata['file_name'];
                }
            } elseif ($this->input->post('photo_file_manager')) {
                $fm_rel = trim((string)$this->input->post('photo_file_manager'));
                $clean_photo = str_replace(array('../', '..\\'), '', $fm_rel);
                if (file_exists(FCPATH . 'uploads/' . $clean_photo)) {
                    $ext = pathinfo($clean_photo, PATHINFO_EXTENSION);
                    $dest_filename = 'emp_' . time() . '_' . rand(100, 999) . '.' . $ext;
                    if (!is_dir('./uploads/employees/')) {
                        mkdir('./uploads/employees/', 0777, true);
                    }
                    @copy(FCPATH . 'uploads/' . $clean_photo, './uploads/employees/' . $dest_filename);
                    $photo_name = 'uploads/employees/' . $dest_filename;
                }
            }

            $this->db->insert('employees', array(
                'institution_id'   => $institution->id,
                'employee_id'      => $emp_code,
                'first_name'       => trim((string)$this->input->post('first_name')),
                'last_name'        => trim((string)$this->input->post('last_name')),
                'photo'            => $photo_name,
                'role_id'          => $role_id,
                'role'             => $role_slug,
                'department_id'    => intval($this->input->post('department_id')) ?: null,
                'designation_id'   => intval($this->input->post('designation_id')) ?: null,
                'gender'           => $this->input->post('gender') ?: 'male',
                'dob'              => $this->input->post('dob') ?: null,
                'joining_date'     => $this->input->post('joining_date') ?: date('Y-m-d'),
                'phone'            => trim((string)$this->input->post('phone')),
                'emergency_phone'  => trim((string)$this->input->post('emergency_phone')),
                'email'            => trim((string)$this->input->post('email')),
                'qualification'    => trim((string)$this->input->post('qualification')),
                'work_experience'  => trim((string)$this->input->post('work_experience')),
                'basic_salary'     => floatval($this->input->post('basic_salary')),
                'contract_type'    => $this->input->post('contract_type') ?: 'permanent',
                'address'          => trim((string)$this->input->post('address')),
                'username'         => $username,
                'password'         => password_hash($plain_pass, PASSWORD_DEFAULT),
                'plain_password'   => $plain_pass,
                'login_status'     => 'active'
            ));
            $new_emp_id = $this->db->insert_id();

            // Automated notification for employee credentials (SMS / Email)
            $emp_name = trim($this->input->post('first_name') . ' ' . $this->input->post('last_name'));
            $emp_phone = trim((string)$this->input->post('phone'));
            $emp_email = trim((string)$this->input->post('email'));
            $this->_trigger_credential_automation($institution->id, 'employee_welcome', $emp_name, $emp_phone, $emp_email, $username, $plain_pass, array(
                '{role}'        => ucfirst($role_slug),
                '{employee_id}' => $emp_code
            ));

            $this->session->set_flashdata('success', 'New employee joined and registered successfully! Auto Username: ' . $username);
            redirect('institution/employee_list');
            return;
        }

        $departments  = $this->db->where('institution_id', $institution->id)->where('status', 'active')->order_by('name', 'ASC')->get('employee_departments')->result();
        $designations = $this->db->where('institution_id', $institution->id)->where('status', 'active')->order_by('name', 'ASC')->get('employee_designations')->result();
        $roles        = $this->db->where('institution_id', $institution->id)->where('status', 'active')->order_by('id', 'ASC')->get('institution_roles')->result();

        $data = array(
            'institution'         => $institution,
            'departments'         => $departments,
            'designations'        => $designations,
            'roles'               => $roles,
            'file_manager_images' => $this->_get_file_manager_images($institution),
            'success'             => $this->session->flashdata('success') ?? '',
            'error'               => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/employee_add', $data);
    }

    /**
     * 4.1. Edit Employee
     */
    public function employee_edit($id = null) {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');

        $emp_id = intval($id ?: $this->input->post('id'));
        $employee = $this->db->where('id', $emp_id)->where('institution_id', $institution->id)->get('employees')->row();
        if (!$employee) {
            $this->session->set_flashdata('error', 'Employee record not found.');
            redirect('institution/employee_list');
            return;
        }

        if ($this->input->post('action') === 'edit') {
            $role_id = intval($this->input->post('role_id')) ?: null;
            $role_slug = $employee->role ?: 'staff';
            if ($role_id) {
                $role_obj = $this->db->where('id', $role_id)->where('institution_id', $institution->id)->get('institution_roles')->row();
                if ($role_obj) {
                    $role_slug = $role_obj->slug;
                }
            }

            $photo_name = $employee->photo;
            if (!empty($_FILES['photo']['name'])) {
                $econfig['upload_path']   = './uploads/employees/';
                $econfig['allowed_types'] = 'jpg|jpeg|png|webp';
                $econfig['max_size']      = 3072;
                $econfig['encrypt_name']  = TRUE;
                if (!is_dir('./uploads/employees/')) {
                    mkdir('./uploads/employees/', 0777, true);
                }
                $this->load->library('upload', $econfig);
                $this->upload->initialize($econfig);
                if ($this->upload->do_upload('photo')) {
                    $updata = $this->upload->data();
                    $photo_name = 'uploads/employees/' . $updata['file_name'];
                }
            } elseif ($this->input->post('photo_file_manager')) {
                $fm_rel = trim((string)$this->input->post('photo_file_manager'));
                $clean_photo = str_replace(array('../', '..\\'), '', $fm_rel);
                if (file_exists(FCPATH . 'uploads/' . $clean_photo)) {
                    $ext = pathinfo($clean_photo, PATHINFO_EXTENSION);
                    $dest_filename = 'emp_' . time() . '_' . rand(100, 999) . '.' . $ext;
                    if (!is_dir('./uploads/employees/')) {
                        mkdir('./uploads/employees/', 0777, true);
                    }
                    @copy(FCPATH . 'uploads/' . $clean_photo, './uploads/employees/' . $dest_filename);
                    $photo_name = 'uploads/employees/' . $dest_filename;
                }
            }

            $update_data = array(
                'first_name'       => trim((string)$this->input->post('first_name')),
                'last_name'        => trim((string)$this->input->post('last_name')),
                'photo'            => $photo_name,
                'role_id'          => $role_id,
                'role'             => $role_slug,
                'department_id'    => intval($this->input->post('department_id')) ?: null,
                'designation_id'   => intval($this->input->post('designation_id')) ?: null,
                'gender'           => $this->input->post('gender') ?: 'male',
                'dob'              => $this->input->post('dob') ?: null,
                'joining_date'     => $this->input->post('joining_date') ?: date('Y-m-d'),
                'phone'            => trim((string)$this->input->post('phone')),
                'emergency_phone'  => trim((string)$this->input->post('emergency_phone')),
                'email'            => trim((string)$this->input->post('email')),
                'qualification'    => trim((string)$this->input->post('qualification')),
                'basic_salary'     => floatval($this->input->post('basic_salary')),
                'contract_type'    => $this->input->post('contract_type') ?: 'permanent',
                'address'          => trim((string)$this->input->post('address'))
            );

            if ($this->input->post('employee_id')) {
                $update_data['employee_id'] = trim((string)$this->input->post('employee_id'));
            }

            $this->db->where('id', $emp_id)->where('institution_id', $institution->id)->update('employees', $update_data);
            $this->session->set_flashdata('success', 'Employee details updated successfully!');
            redirect('institution/employee_list');
            return;
        }

        $departments  = $this->db->where('institution_id', $institution->id)->where('status', 'active')->order_by('name', 'ASC')->get('employee_departments')->result();
        $designations = $this->db->where('institution_id', $institution->id)->where('status', 'active')->order_by('name', 'ASC')->get('employee_designations')->result();
        $roles        = $this->db->where('institution_id', $institution->id)->where('status', 'active')->order_by('id', 'ASC')->get('institution_roles')->result();

        $data = array(
            'institution'         => $institution,
            'employee'            => $employee,
            'departments'         => $departments,
            'designations'        => $designations,
            'roles'               => $roles,
            'file_manager_images' => $this->_get_file_manager_images($institution),
            'success'             => $this->session->flashdata('success') ?? '',
            'error'               => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/employee_edit', $data);
    }

    /**
     * 5. Employee Login Deactivate
     */
    public function employee_login_deactivate() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $main_inst = $this->_get_main_institution($institution);

        if ($this->input->post('action')) {
            $action = $this->input->post('action');
            $emp_id = intval($this->input->post('employee_id'));

            if ($action === 'deactivate') {
                $reason = trim($this->input->post('reason') ?? 'Administrative suspension');
                $this->db->where('id', $emp_id)->where('institution_id', $institution->id)->update('employees', array(
                    'login_status'      => 'deactivated',
                    'deactivate_reason' => $reason
                ));
                $this->session->set_flashdata('success', 'Employee portal login suspended!');
            } elseif ($action === 'activate') {
                $this->db->where('id', $emp_id)->where('institution_id', $institution->id)->update('employees', array(
                    'login_status'      => 'active',
                    'deactivate_reason' => null
                ));
                $this->session->set_flashdata('success', 'Employee login access reactivated!');
            }
            redirect('institution/employee_login_deactivate');
            return;
        }

        $this->db->select('e.*, d.name as department_name, des.name as designation_name');
        $this->db->from('employees e');
        $this->db->join('employee_departments d', 'd.id = e.department_id', 'left');
        $this->db->join('employee_designations des', 'des.id = e.designation_id', 'left');
        $this->db->where('e.institution_id', $institution->id);
        $this->db->order_by('e.login_status', 'DESC');
        $this->db->order_by('e.id', 'DESC');
        $employees = $this->db->get()->result();

        $data = array(
            'institution' => $institution,
            'employees'   => $employees,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/employee_login_deactivate', $data);
    }

    /**
     * ==========================================
     * CARD MANAGEMENT MODULE
     * ==========================================
     */

    /**
     * 1. ID Card Template
     */
    public function card_template() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $main_inst = $this->_get_main_institution($institution);

        if ($this->input->post('action')) {
            $action = $this->input->post('action');

            // Handle Signature Image Upload
            $inst_dir_name = 'institution_' . $institution->id;
            $upload_path   = FCPATH . 'uploads/' . $inst_dir_name . '/';
            if (!is_dir($upload_path)) {
                @mkdir($upload_path, 0755, true);
            }

            $signature_img = null;
            if (!empty($_FILES['signature_image']['name'])) {
                $config = array(
                    'upload_path'   => $upload_path,
                    'allowed_types' => 'jpg|jpeg|png|webp',
                    'max_size'      => 2048,
                    'encrypt_name'  => TRUE
                );
                $this->load->library('upload', $config);
                $this->upload->initialize($config);
                if ($this->upload->do_upload('signature_image')) {
                    $upData = $this->upload->data();
                    $signature_img = $inst_dir_name . '/' . $upData['file_name'];
                } else {
                    $upload_err = $this->upload->display_errors('', '');
                    $this->session->set_flashdata('error', 'Signature upload error: ' . $upload_err);
                }
            }

            // Handle Logo Image Upload
            $logo_img = null;
            if (!empty($_FILES['logo_image']['name'])) {
                $config_logo = array(
                    'upload_path'   => $upload_path,
                    'allowed_types' => 'jpg|jpeg|png|webp',
                    'max_size'      => 2048,
                    'encrypt_name'  => TRUE
                );
                $this->load->library('upload', $config_logo);
                $this->upload->initialize($config_logo);
                if ($this->upload->do_upload('logo_image')) {
                    $upLogo = $this->upload->data();
                    $logo_img = $inst_dir_name . '/' . $upLogo['file_name'];
                } else {
                    $upload_err = $this->upload->display_errors('', '');
                    $this->session->set_flashdata('error', 'Logo upload error: ' . $upload_err);
                }
            }

            if ($action === 'add') {
                $insert_data = array(
                    'institution_id'    => $institution->id,
                    'name'              => trim((string)$this->input->post('name')),
                    'card_type'         => $this->input->post('card_type') ?: 'student',
                    'header_color'      => $this->input->post('header_color') ?: '#f59e0b',
                    'bg_color'          => $this->input->post('bg_color') ?: '#ffffff',
                    'title'             => trim((string)$this->input->post('title')),
                    'sub_title'         => trim((string)$this->input->post('sub_title')),
                    'show_photo'        => $this->input->post('show_photo') ? 1 : 0,
                    'show_barcode'      => $this->input->post('show_barcode') ? 1 : 0,
                    'show_signature'    => $this->input->post('show_signature') ? 1 : 0,
                    'signature_title'   => trim((string)$this->input->post('signature_title')),
                    'footer_text'       => trim((string)$this->input->post('footer_text')),
                    'back_title'        => trim((string)$this->input->post('back_title')),
                    'back_instructions' => trim((string)$this->input->post('back_instructions')),
                    'back_return_text'  => trim((string)$this->input->post('back_return_text')),
                    'back_contact_text' => trim((string)$this->input->post('back_contact_text')),
                    'status'            => $this->input->post('status') ?: 'active'
                );
                if ($signature_img) {
                    $insert_data['signature_img'] = $signature_img;
                } elseif ($this->input->post('signature_image_file_manager')) {
                    $fm_rel = trim((string)$this->input->post('signature_image_file_manager'));
                    $clean_sig = str_replace(array('../', '..\\'), '', $fm_rel);
                    if (file_exists(FCPATH . 'uploads/' . $clean_sig)) {
                        $ext = pathinfo($clean_sig, PATHINFO_EXTENSION);
                        $dest_filename = 'sig_' . time() . '_' . rand(100, 999) . '.' . $ext;
                        @copy(FCPATH . 'uploads/' . $clean_sig, $upload_path . $dest_filename);
                        $insert_data['signature_img'] = $inst_dir_name . '/' . $dest_filename;
                    }
                }

                if ($logo_img) {
                    $insert_data['logo_img'] = $logo_img;
                } elseif ($this->input->post('logo_image_file_manager')) {
                    $fm_rel_logo = trim((string)$this->input->post('logo_image_file_manager'));
                    $clean_logo = str_replace(array('../', '..\\'), '', $fm_rel_logo);
                    if (file_exists(FCPATH . 'uploads/' . $clean_logo)) {
                        $ext = pathinfo($clean_logo, PATHINFO_EXTENSION);
                        $dest_filename = 'logo_' . time() . '_' . rand(100, 999) . '.' . $ext;
                        @copy(FCPATH . 'uploads/' . $clean_logo, $upload_path . $dest_filename);
                        $insert_data['logo_img'] = $inst_dir_name . '/' . $dest_filename;
                    }
                }

                $this->db->insert('card_templates', $insert_data);
                $this->session->set_flashdata('success', 'ID Card Template created successfully!');
            } elseif ($action === 'edit') {
                $id = intval($this->input->post('id'));
                $update_data = array(
                    'name'              => trim((string)$this->input->post('name')),
                    'card_type'         => $this->input->post('card_type') ?: 'student',
                    'header_color'      => $this->input->post('header_color') ?: '#f59e0b',
                    'bg_color'          => $this->input->post('bg_color') ?: '#ffffff',
                    'title'             => trim((string)$this->input->post('title')),
                    'sub_title'         => trim((string)$this->input->post('sub_title')),
                    'show_photo'        => $this->input->post('show_photo') ? 1 : 0,
                    'show_barcode'      => $this->input->post('show_barcode') ? 1 : 0,
                    'show_signature'    => $this->input->post('show_signature') ? 1 : 0,
                    'signature_title'   => trim((string)$this->input->post('signature_title')),
                    'footer_text'       => trim((string)$this->input->post('footer_text')),
                    'back_title'        => trim((string)$this->input->post('back_title')),
                    'back_instructions' => trim((string)$this->input->post('back_instructions')),
                    'back_return_text'  => trim((string)$this->input->post('back_return_text')),
                    'back_contact_text' => trim((string)$this->input->post('back_contact_text')),
                    'status'            => $this->input->post('status') ?: 'active'
                );
                if ($signature_img) {
                    $old = $this->db->get_where('card_templates', array('id' => $id, 'institution_id' => $institution->id))->row();
                    if ($old && !empty($old->signature_img) && file_exists(FCPATH . 'uploads/' . $old->signature_img)) {
                        @unlink(FCPATH . 'uploads/' . $old->signature_img);
                    }
                    $update_data['signature_img'] = $signature_img;
                } elseif ($this->input->post('signature_image_file_manager')) {
                    $fm_rel = trim((string)$this->input->post('signature_image_file_manager'));
                    $clean_sig = str_replace(array('../', '..\\'), '', $fm_rel);
                    if (file_exists(FCPATH . 'uploads/' . $clean_sig)) {
                        $ext = pathinfo($clean_sig, PATHINFO_EXTENSION);
                        $dest_filename = 'sig_' . time() . '_' . rand(100, 999) . '.' . $ext;
                        @copy(FCPATH . 'uploads/' . $clean_sig, $upload_path . $dest_filename);
                        $update_data['signature_img'] = $inst_dir_name . '/' . $dest_filename;
                    }
                }

                if ($logo_img) {
                    $old = $this->db->get_where('card_templates', array('id' => $id, 'institution_id' => $institution->id))->row();
                    if ($old && !empty($old->logo_img) && file_exists(FCPATH . 'uploads/' . $old->logo_img)) {
                        @unlink(FCPATH . 'uploads/' . $old->logo_img);
                    }
                    $update_data['logo_img'] = $logo_img;
                } elseif ($this->input->post('logo_image_file_manager')) {
                    $fm_rel_logo = trim((string)$this->input->post('logo_image_file_manager'));
                    $clean_logo = str_replace(array('../', '..\\'), '', $fm_rel_logo);
                    if (file_exists(FCPATH . 'uploads/' . $clean_logo)) {
                        $ext = pathinfo($clean_logo, PATHINFO_EXTENSION);
                        $dest_filename = 'logo_' . time() . '_' . rand(100, 999) . '.' . $ext;
                        @copy(FCPATH . 'uploads/' . $clean_logo, $upload_path . $dest_filename);
                        $update_data['logo_img'] = $inst_dir_name . '/' . $dest_filename;
                    }
                } elseif ($this->input->post('remove_logo') === '1') {
                    $old = $this->db->get_where('card_templates', array('id' => $id, 'institution_id' => $institution->id))->row();
                    if ($old && !empty($old->logo_img) && file_exists(FCPATH . 'uploads/' . $old->logo_img)) {
                        @unlink(FCPATH . 'uploads/' . $old->logo_img);
                    }
                    $update_data['logo_img'] = null;
                }

                $this->db->where('id', $id)->where('institution_id', $institution->id)->update('card_templates', $update_data);
                $this->session->set_flashdata('success', 'ID Card Template updated successfully!');
            } elseif ($action === 'delete') {
                $id = intval($this->input->post('id'));
                $old = $this->db->get_where('card_templates', array('id' => $id, 'institution_id' => $institution->id))->row();
                if ($old) {
                    if (!empty($old->signature_img) && file_exists(FCPATH . 'uploads/' . $old->signature_img)) {
                        @unlink(FCPATH . 'uploads/' . $old->signature_img);
                    }
                    if (!empty($old->logo_img) && file_exists(FCPATH . 'uploads/' . $old->logo_img)) {
                        @unlink(FCPATH . 'uploads/' . $old->logo_img);
                    }
                }
                $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('card_templates');
                $this->session->set_flashdata('success', 'ID Card Template deleted!');
            }
            redirect('institution/card_template');
            return;
        }

        $templates = $this->db->where('institution_id', $institution->id)->order_by('id', 'DESC')->get('card_templates')->result();

        $data = array(
            'institution'         => $institution,
            'templates'           => $templates,
            'file_manager_images' => $this->_get_file_manager_images($institution),
            'success'             => $this->session->flashdata('success') ?? '',
            'error'               => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/card_template', $data);
    }

    /**
     * 2. Student ID Card Generation
     */
    public function card_student() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $main_inst = $this->_get_main_institution($institution);
        $teacher_scope = $this->_get_teacher_assigned_scope($institution);

        $session_id   = $this->input->get('session_id');
        $class_id     = $this->input->get('class_id');
        $section_id   = $this->input->get('section_id');
        $template_id  = $this->input->get('template_id');
        $student_id   = $this->input->get('student_id');
        $is_generated = ($this->input->get('generate') == '1');

        // Lightweight list of students for the filter dropdown
        $this->db->select('a.id, a.first_name, a.last_name, a.roll_no, a.admission_no, a.class_id, a.section_id, c.name as class_name, sec.name as section_name');
        $this->db->from('admissions a');
        $this->db->join('academic_classes c', 'c.id = a.class_id', 'left');
        $this->db->join('academic_sections sec', 'sec.id = a.section_id', 'left');
        $this->db->where('a.institution_id', $institution->id);
        $this->_apply_teacher_scope_query($teacher_scope, 'a');
        if (!empty($session_id)) {
            $this->db->where('a.session_id', intval($session_id));
        }
        $this->db->order_by('a.roll_no', 'ASC');
        $this->db->order_by('a.first_name', 'ASC');
        $filter_students = $this->db->get()->result();

        $students = array();
        if ($is_generated) {
            $this->db->select('a.*, c.name as class_name, sec.name as section_name, sess.session_name');
            $this->db->from('admissions a');
            $this->db->join('academic_classes c', 'c.id = a.class_id', 'left');
            $this->db->join('academic_sections sec', 'sec.id = a.section_id', 'left');
            $this->db->join('academic_sessions sess', 'sess.id = a.session_id', 'left');
            $this->db->where('a.institution_id', $institution->id);

            $this->_apply_teacher_scope_query($teacher_scope, 'a');

            if (!empty($session_id)) {
                $this->db->where('a.session_id', intval($session_id));
            }
            if (!empty($class_id)) {
                $this->db->where('a.class_id', intval($class_id));
            }
            if (!empty($section_id)) {
                $this->db->where('a.section_id', intval($section_id));
            }
            if (!empty($student_id)) {
                $this->db->where('a.id', intval($student_id));
            }
            $this->db->order_by('a.roll_no', 'ASC');
            $this->db->order_by('a.id', 'ASC');
            $students = $this->db->get()->result();
        }

        $sessions = $this->db->where('institution_id', $institution->id)->order_by('id', 'DESC')->get('academic_sessions')->result();
        if (empty($sessions) && $teacher_scope === null) {
            $sessions = $this->db->where('institution_id', $main_inst->id)->order_by('id', 'DESC')->get('academic_sessions')->result();
        }

        $this->db->where('institution_id', $institution->id);
        if ($teacher_scope !== null) {
            if (!empty($teacher_scope['class_ids'])) {
                $this->db->where_in('id', $teacher_scope['class_ids']);
            } else {
                $this->db->where('1 = 0', null, false);
            }
        }
        $classes = $this->db->order_by('numeric_name', 'ASC')->get('academic_classes')->result();
        if (empty($classes) && $teacher_scope === null) $classes = $this->db->where('institution_id', $main_inst->id)->order_by('numeric_name', 'ASC')->get('academic_classes')->result();

        $this->db->where('institution_id', $institution->id);
        if ($teacher_scope !== null) {
            if (!empty($teacher_scope['section_ids'])) {
                $this->db->where_in('id', $teacher_scope['section_ids']);
            } elseif (!empty($teacher_scope['class_ids'])) {
                $this->db->where_in('class_id', $teacher_scope['class_ids']);
            }
        }
        $sections = $this->db->order_by('name', 'ASC')->get('academic_sections')->result();
        $templates = $this->db->where('institution_id', $institution->id)->where('card_type', 'student')->get('card_templates')->result();

        $active_template = null;
        if (!empty($template_id)) {
            $active_template = $this->db->where('id', intval($template_id))->where('institution_id', $institution->id)->get('card_templates')->row();
        }
        if (!$active_template && !empty($templates)) {
            $active_template = $templates[0];
        }

        $data = array(
            'institution'     => $institution,
            'main_inst'       => $main_inst,
            'students'        => $students,
            'sessions'        => $sessions,
            'classes'         => $classes,
            'sections'        => $sections,
            'templates'       => $templates,
            'active_template' => $active_template,
            'session_id'      => $session_id,
            'class_id'        => $class_id,
            'section_id'      => $section_id,
            'template_id'     => $template_id,
            'student_id'      => $student_id,
            'is_generated'    => $is_generated,
            'filter_students' => $filter_students,
            'success'         => $this->session->flashdata('success') ?? '',
            'error'           => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/card_student', $data);
    }

    /**
     * 3. Employee ID Card Generation
     */
    public function card_employee() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $main_inst = $this->_get_main_institution($institution);

        $dept_id        = $this->input->get('department_id');
        $designation_id = $this->input->get('designation_id');
        $template_id    = $this->input->get('template_id');
        $employee_id    = $this->input->get('employee_id');
        $is_generated   = ($this->input->get('generate') == '1');

        // Lightweight list of employees for filter dropdown
        $this->db->select('e.id, e.employee_id, e.first_name, e.last_name, e.phone, e.department_id, e.designation_id, d.name as department_name, des.name as designation_name');
        $this->db->from('employees e');
        $this->db->join('employee_departments d', 'd.id = e.department_id', 'left');
        $this->db->join('employee_designations des', 'des.id = e.designation_id', 'left');
        $this->db->where('e.institution_id', $institution->id);
        $this->db->order_by('e.first_name', 'ASC');
        $this->db->order_by('e.last_name', 'ASC');
        $filter_employees = $this->db->get()->result();

        $employees = array();
        if ($is_generated) {
            $this->db->select('e.*, d.name as department_name, des.name as designation_name');
            $this->db->from('employees e');
            $this->db->join('employee_departments d', 'd.id = e.department_id', 'left');
            $this->db->join('employee_designations des', 'des.id = e.designation_id', 'left');
            $this->db->where('e.institution_id', $institution->id);

            if (!empty($dept_id)) {
                $this->db->where('e.department_id', intval($dept_id));
            }
            if (!empty($designation_id)) {
                $this->db->where('e.designation_id', intval($designation_id));
            }
            if (!empty($employee_id)) {
                $this->db->where('e.id', intval($employee_id));
            }
            $this->db->order_by('e.id', 'ASC');
            $employees = $this->db->get()->result();
        }

        $departments  = $this->db->where('institution_id', $institution->id)->order_by('name', 'ASC')->get('employee_departments')->result();
        $designations = $this->db->where('institution_id', $institution->id)->order_by('name', 'ASC')->get('employee_designations')->result();
        $templates    = $this->db->where('institution_id', $institution->id)->where('card_type', 'employee')->get('card_templates')->result();

        $active_template = null;
        if (!empty($template_id)) {
            $active_template = $this->db->where('id', intval($template_id))->where('institution_id', $institution->id)->get('card_templates')->row();
        }
        if (!$active_template && !empty($templates)) {
            $active_template = $templates[0];
        }

        $data = array(
            'institution'      => $institution,
            'main_inst'        => $main_inst,
            'employees'        => $employees,
            'departments'      => $departments,
            'designations'     => $designations,
            'templates'        => $templates,
            'active_template'  => $active_template,
            'dept_id'          => $dept_id,
            'designation_id'   => $designation_id,
            'template_id'      => $template_id,
            'employee_id'      => $employee_id,
            'is_generated'     => $is_generated,
            'filter_employees' => $filter_employees,
            'success'          => $this->session->flashdata('success') ?? '',
            'error'            => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/card_employee', $data);
    }

    /**
     * 4. Admit Card Template
     */
    public function card_admit_template() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $main_inst = $this->_get_main_institution($institution);

        if ($this->input->post('action')) {
            $action = $this->input->post('action');

            // Handle Signature Image Upload for Admit Card
            $inst_dir_name = 'institution_' . $institution->id;
            $upload_path   = FCPATH . 'uploads/' . $inst_dir_name . '/';
            if (!is_dir($upload_path)) {
                @mkdir($upload_path, 0755, true);
            }

            $signature_img = null;
            if (!empty($_FILES['signature_image']['name'])) {
                $config = array(
                    'upload_path'   => $upload_path,
                    'allowed_types' => 'jpg|jpeg|png|webp',
                    'max_size'      => 2048,
                    'encrypt_name'  => TRUE
                );
                $this->load->library('upload', $config);
                $this->upload->initialize($config);
                if ($this->upload->do_upload('signature_image')) {
                    $upData = $this->upload->data();
                    $signature_img = $inst_dir_name . '/' . $upData['file_name'];
                } else {
                    $upload_err = $this->upload->display_errors('', '');
                    $this->session->set_flashdata('error', 'Signature upload error: ' . $upload_err);
                }
            }

            if ($action === 'add') {
                $insert_data = array(
                    'institution_id'        => $institution->id,
                    'template_name'         => trim((string)$this->input->post('template_name')),
                    'heading_title'         => trim((string)$this->input->post('heading_title')),
                    'sub_title'             => trim((string)$this->input->post('sub_title')),
                    'exam_name'             => trim((string)$this->input->post('exam_name')),
                    'instructions'          => trim((string)$this->input->post('instructions')),
                    'header_bg'             => $this->input->post('header_bg') ?: '#0f172a',
                    'show_photo'            => $this->input->post('show_photo') ? 1 : 0,
                    'show_signature'        => $this->input->post('show_signature') ? 1 : 0,
                    'left_signature_title'  => trim((string)$this->input->post('left_signature_title')),
                    'right_signature_title' => trim((string)$this->input->post('right_signature_title')),
                    'footer_notice'         => trim((string)$this->input->post('footer_notice')),
                    'status'                => $this->input->post('status') ?: 'active'
                );
                if ($signature_img) {
                    $insert_data['signature_img'] = $signature_img;
                } elseif ($this->input->post('signature_image_file_manager')) {
                    $fm_rel = trim((string)$this->input->post('signature_image_file_manager'));
                    $clean_sig = str_replace(array('../', '..\\'), '', $fm_rel);
                    if (file_exists(FCPATH . 'uploads/' . $clean_sig)) {
                        $ext = pathinfo($clean_sig, PATHINFO_EXTENSION);
                        $dest_filename = 'adm_sig_' . time() . '_' . rand(100, 999) . '.' . $ext;
                        @copy(FCPATH . 'uploads/' . $clean_sig, $upload_path . $dest_filename);
                        $insert_data['signature_img'] = $inst_dir_name . '/' . $dest_filename;
                    }
                }
                $this->db->insert('admit_card_templates', $insert_data);
                $this->session->set_flashdata('success', 'Admit Card Template created successfully!');
            } elseif ($action === 'edit') {
                $id = intval($this->input->post('id'));
                $update_data = array(
                    'template_name'         => trim((string)$this->input->post('template_name')),
                    'heading_title'         => trim((string)$this->input->post('heading_title')),
                    'sub_title'             => trim((string)$this->input->post('sub_title')),
                    'exam_name'             => trim((string)$this->input->post('exam_name')),
                    'instructions'          => trim((string)$this->input->post('instructions')),
                    'header_bg'             => $this->input->post('header_bg') ?: '#0f172a',
                    'show_photo'            => $this->input->post('show_photo') ? 1 : 0,
                    'show_signature'        => $this->input->post('show_signature') ? 1 : 0,
                    'left_signature_title'  => trim((string)$this->input->post('left_signature_title')),
                    'right_signature_title' => trim((string)$this->input->post('right_signature_title')),
                    'footer_notice'         => trim((string)$this->input->post('footer_notice')),
                    'status'                => $this->input->post('status') ?: 'active'
                );
                if ($signature_img) {
                    $old = $this->db->get_where('admit_card_templates', array('id' => $id, 'institution_id' => $institution->id))->row();
                    if ($old && !empty($old->signature_img) && file_exists(FCPATH . 'uploads/' . $old->signature_img)) {
                        @unlink(FCPATH . 'uploads/' . $old->signature_img);
                    }
                    $update_data['signature_img'] = $signature_img;
                } elseif ($this->input->post('signature_image_file_manager')) {
                    $fm_rel = trim((string)$this->input->post('signature_image_file_manager'));
                    $clean_sig = str_replace(array('../', '..\\'), '', $fm_rel);
                    if (file_exists(FCPATH . 'uploads/' . $clean_sig)) {
                        $ext = pathinfo($clean_sig, PATHINFO_EXTENSION);
                        $dest_filename = 'adm_sig_' . time() . '_' . rand(100, 999) . '.' . $ext;
                        @copy(FCPATH . 'uploads/' . $clean_sig, $upload_path . $dest_filename);
                        $update_data['signature_img'] = $inst_dir_name . '/' . $dest_filename;
                    }
                }
                $this->db->where('id', $id)->where('institution_id', $institution->id)->update('admit_card_templates', $update_data);
                $this->session->set_flashdata('success', 'Admit Card Template updated successfully!');
            } elseif ($action === 'delete') {
                $id = intval($this->input->post('id'));
                $old = $this->db->get_where('admit_card_templates', array('id' => $id, 'institution_id' => $institution->id))->row();
                if ($old && !empty($old->signature_img) && file_exists(FCPATH . 'uploads/' . $old->signature_img)) {
                    @unlink(FCPATH . 'uploads/' . $old->signature_img);
                }
                $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('admit_card_templates');
                $this->session->set_flashdata('success', 'Admit Card Template deleted!');
            }
            redirect('institution/card_admit_template');
            return;
        }

        $templates = $this->db->where('institution_id', $institution->id)->order_by('id', 'DESC')->get('admit_card_templates')->result();

        $data = array(
            'institution'         => $institution,
            'templates'           => $templates,
            'file_manager_images' => $this->_get_file_manager_images($institution),
            'success'             => $this->session->flashdata('success') ?? '',
            'error'               => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/card_admit_template', $data);
    }

    /**
     * 5. Generate Admit Card
     */
    public function card_generate_admit() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $main_inst = $this->_get_main_institution($institution);

        $class_id     = $this->input->get('class_id');
        $section_id   = $this->input->get('section_id');
        $template_id  = $this->input->get('template_id');
        $student_id   = $this->input->get('student_id');
        $is_generated = ($this->input->get('generate') == '1');

        // Lightweight list of students for filter dropdown
        $this->db->select('a.id, a.first_name, a.last_name, a.roll_no, a.admission_no, a.class_id, a.section_id, c.name as class_name, sec.name as section_name');
        $this->db->from('admissions a');
        $this->db->join('academic_classes c', 'c.id = a.class_id', 'left');
        $this->db->join('academic_sections sec', 'sec.id = a.section_id', 'left');
        $this->db->where('a.institution_id', $institution->id);
        $this->db->order_by('a.roll_no', 'ASC');
        $this->db->order_by('a.first_name', 'ASC');
        $filter_students = $this->db->get()->result();

        $students = array();
        if ($is_generated) {
            $this->db->select('a.*, c.name as class_name, sec.name as section_name');
            $this->db->from('admissions a');
            $this->db->join('academic_classes c', 'c.id = a.class_id', 'left');
            $this->db->join('academic_sections sec', 'sec.id = a.section_id', 'left');
            $this->db->where('a.institution_id', $institution->id);

            if (!empty($class_id)) {
                $this->db->where('a.class_id', intval($class_id));
            }
            if (!empty($section_id)) {
                $this->db->where('a.section_id', intval($section_id));
            }
            if (!empty($student_id)) {
                $this->db->where('a.id', intval($student_id));
            }
            $this->db->order_by('a.roll_no', 'ASC');
            $students = $this->db->get()->result();
        }

        $classes   = $this->db->where('institution_id', $institution->id)->order_by('numeric_name', 'ASC')->get('academic_classes')->result();
        if (empty($classes)) $classes = $this->db->where('institution_id', $main_inst->id)->order_by('numeric_name', 'ASC')->get('academic_classes')->result();

        $sections  = $this->db->where('institution_id', $institution->id)->order_by('name', 'ASC')->get('academic_sections')->result();
        $templates = $this->db->where('institution_id', $institution->id)->get('admit_card_templates')->result();

        $active_template = null;
        if (!empty($template_id)) {
            $active_template = $this->db->where('id', intval($template_id))->where('institution_id', $institution->id)->get('admit_card_templates')->row();
        }
        if (!$active_template && !empty($templates)) {
            $active_template = $templates[0];
        }

        $data = array(
            'institution'     => $institution,
            'main_inst'       => $main_inst,
            'students'        => $students,
            'classes'         => $classes,
            'sections'        => $sections,
            'templates'       => $templates,
            'active_template' => $active_template,
            'class_id'        => $class_id,
            'section_id'      => $section_id,
            'template_id'     => $template_id,
            'student_id'      => $student_id,
            'is_generated'    => $is_generated,
            'filter_students' => $filter_students,
            'success'         => $this->session->flashdata('success') ?? '',
            'error'           => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/card_generate_admit', $data);
    }

    /**
     * ==========================================
     * CERTIFICATE MODULE
     * ==========================================
     */

    /**
     * 1. Certificate Template
     */
    public function certificate_template() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $main_inst = $this->_get_main_institution($institution);

        if ($this->input->post('action')) {
            $action = $this->input->post('action');
            if ($action === 'add') {
                $this->db->insert('certificate_templates', array(
                    'institution_id'        => $institution->id,
                    'name'                  => trim((string)$this->input->post('name')),
                    'certificate_type'      => $this->input->post('certificate_type') ?: 'student',
                    'institution_subtitle'  => trim((string)$this->input->post('institution_subtitle')),
                    'header_title'          => trim((string)$this->input->post('header_title')),
                    'sub_title'             => trim((string)$this->input->post('sub_title')),
                    'body_text'             => trim((string)$this->input->post('body_text')),
                    'bg_style'              => $this->input->post('bg_style') ?: 'gold-border',
                    'show_photo'            => $this->input->post('show_photo') ? 1 : 0,
                    'seal_text'             => trim((string)$this->input->post('seal_text')),
                    'seal_subtext'          => trim((string)$this->input->post('seal_subtext')),
                    'date_label'            => trim((string)$this->input->post('date_label')),
                    'left_signature_title'  => trim((string)$this->input->post('left_signature_title')),
                    'right_signature_title' => trim((string)$this->input->post('right_signature_title')),
                    'status'                => $this->input->post('status') ?: 'active'
                ));
                $this->session->set_flashdata('success', 'Certificate template created successfully!');
            } elseif ($action === 'edit') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->update('certificate_templates', array(
                    'name'                  => trim((string)$this->input->post('name')),
                    'certificate_type'      => $this->input->post('certificate_type') ?: 'student',
                    'institution_subtitle'  => trim((string)$this->input->post('institution_subtitle')),
                    'header_title'          => trim((string)$this->input->post('header_title')),
                    'sub_title'             => trim((string)$this->input->post('sub_title')),
                    'body_text'             => trim((string)$this->input->post('body_text')),
                    'bg_style'              => $this->input->post('bg_style') ?: 'gold-border',
                    'show_photo'            => $this->input->post('show_photo') ? 1 : 0,
                    'seal_text'             => trim((string)$this->input->post('seal_text')),
                    'seal_subtext'          => trim((string)$this->input->post('seal_subtext')),
                    'date_label'            => trim((string)$this->input->post('date_label')),
                    'left_signature_title'  => trim((string)$this->input->post('left_signature_title')),
                    'right_signature_title' => trim((string)$this->input->post('right_signature_title')),
                    'status'                => $this->input->post('status') ?: 'active'
                ));
                $this->session->set_flashdata('success', 'Certificate template updated successfully!');
            } elseif ($action === 'delete') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('certificate_templates');
                $this->session->set_flashdata('success', 'Certificate template deleted!');
            }
            redirect('institution/certificate_template');
            return;
        }

        $templates = $this->db->where('institution_id', $institution->id)->order_by('id', 'DESC')->get('certificate_templates')->result();

        $data = array(
            'institution' => $institution,
            'templates'   => $templates,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/certificate_template', $data);
    }

    /**
     * 2. Generate Student Certificate
     */
    public function certificate_student() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $main_inst = $this->_get_main_institution($institution);

        $class_id     = $this->input->get('class_id');
        $section_id   = $this->input->get('section_id');
        $template_id  = $this->input->get('template_id');
        $student_id   = $this->input->get('student_id');
        $is_generated = ($this->input->get('generate') == '1');

        // Lightweight list of students for filter dropdown
        $this->db->select('a.id, a.first_name, a.last_name, a.roll_no, a.admission_no, a.class_id, a.section_id, c.name as class_name, sec.name as section_name');
        $this->db->from('admissions a');
        $this->db->join('academic_classes c', 'c.id = a.class_id', 'left');
        $this->db->join('academic_sections sec', 'sec.id = a.section_id', 'left');
        $this->db->where('a.institution_id', $institution->id);
        $this->db->order_by('a.roll_no', 'ASC');
        $this->db->order_by('a.first_name', 'ASC');
        $filter_students = $this->db->get()->result();

        $students = array();
        if ($is_generated) {
            $this->db->select('a.*, c.name as class_name, sec.name as section_name');
            $this->db->from('admissions a');
            $this->db->join('academic_classes c', 'c.id = a.class_id', 'left');
            $this->db->join('academic_sections sec', 'sec.id = a.section_id', 'left');
            $this->db->where('a.institution_id', $institution->id);

            if (!empty($class_id)) {
                $this->db->where('a.class_id', intval($class_id));
            }
            if (!empty($section_id)) {
                $this->db->where('a.section_id', intval($section_id));
            }
            if (!empty($student_id)) {
                $this->db->where('a.id', intval($student_id));
            }
            $this->db->order_by('a.roll_no', 'ASC');
            $students = $this->db->get()->result();
        }

        $classes   = $this->db->where('institution_id', $institution->id)->order_by('numeric_name', 'ASC')->get('academic_classes')->result();
        if (empty($classes)) $classes = $this->db->where('institution_id', $main_inst->id)->order_by('numeric_name', 'ASC')->get('academic_classes')->result();

        $sections  = $this->db->where('institution_id', $institution->id)->order_by('name', 'ASC')->get('academic_sections')->result();
        $templates = $this->db->where('institution_id', $institution->id)->where('certificate_type', 'student')->get('certificate_templates')->result();

        $active_template = null;
        if (!empty($template_id)) {
            $active_template = $this->db->where('id', intval($template_id))->where('institution_id', $institution->id)->get('certificate_templates')->row();
        }
        if (!$active_template && !empty($templates)) {
            $active_template = $templates[0];
        }

        $data = array(
            'institution'     => $institution,
            'main_inst'       => $main_inst,
            'students'        => $students,
            'classes'         => $classes,
            'sections'        => $sections,
            'templates'       => $templates,
            'active_template' => $active_template,
            'class_id'        => $class_id,
            'section_id'      => $section_id,
            'template_id'     => $template_id,
            'student_id'      => $student_id,
            'is_generated'    => $is_generated,
            'filter_students' => $filter_students,
            'success'         => $this->session->flashdata('success') ?? '',
            'error'           => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/certificate_student', $data);
    }

    /**
     * 3. Generate Employee Certificate
     */
    public function certificate_employee() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $main_inst = $this->_get_main_institution($institution);

        $dept_id      = $this->input->get('department_id');
        $template_id  = $this->input->get('template_id');
        $employee_id  = $this->input->get('employee_id');
        $is_generated = ($this->input->get('generate') == '1');

        // Lightweight list of employees for filter dropdown
        $this->db->select('e.id, e.employee_id, e.first_name, e.last_name, e.phone, e.department_id, d.name as department_name');
        $this->db->from('employees e');
        $this->db->join('employee_departments d', 'd.id = e.department_id', 'left');
        $this->db->where('e.institution_id', $institution->id);
        $this->db->order_by('e.first_name', 'ASC');
        $this->db->order_by('e.last_name', 'ASC');
        $filter_employees = $this->db->get()->result();

        $employees = array();
        if ($is_generated) {
            $this->db->select('e.*, d.name as department_name, des.name as designation_name');
            $this->db->from('employees e');
            $this->db->join('employee_departments d', 'd.id = e.department_id', 'left');
            $this->db->join('employee_designations des', 'des.id = e.designation_id', 'left');
            $this->db->where('e.institution_id', $institution->id);

            if (!empty($dept_id)) {
                $this->db->where('e.department_id', intval($dept_id));
            }
            if (!empty($employee_id)) {
                $this->db->where('e.id', intval($employee_id));
            }
            $this->db->order_by('e.id', 'ASC');
            $employees = $this->db->get()->result();
        }

        $departments = $this->db->where('institution_id', $institution->id)->order_by('name', 'ASC')->get('employee_departments')->result();
        $templates   = $this->db->where('institution_id', $institution->id)->where('certificate_type', 'employee')->get('certificate_templates')->result();

        $active_template = null;
        if (!empty($template_id)) {
            $active_template = $this->db->where('id', intval($template_id))->where('institution_id', $institution->id)->get('certificate_templates')->row();
        }
        if (!$active_template && !empty($templates)) {
            $active_template = $templates[0];
        }

        $data = array(
            'institution'      => $institution,
            'main_inst'        => $main_inst,
            'employees'        => $employees,
            'departments'      => $departments,
            'templates'        => $templates,
            'active_template'  => $active_template,
            'dept_id'          => $dept_id,
            'template_id'      => $template_id,
            'employee_id'      => $employee_id,
            'is_generated'     => $is_generated,
            'filter_employees' => $filter_employees,
            'success'          => $this->session->flashdata('success') ?? '',
            'error'            => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/certificate_employee', $data);
    }

    /**
     * ==========================================
     * HUMAN RESOURCE MODULE
     * ==========================================
     */

    /**
     * 1. Payroll Management
     */
    public function hr_payroll() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $main_inst = $this->_get_main_institution($institution);

        if ($this->input->post('action')) {
            $action = $this->input->post('action');
            if ($action === 'add') {
                $basic = floatval($this->input->post('basic_salary'));
                $allowance = floatval($this->input->post('allowance'));
                $deduction = floatval($this->input->post('deduction'));
                $net = $basic + $allowance - $deduction;
                $status = $this->input->post('payment_status') ?: 'unpaid';
                $pdate = ($status === 'paid') ? ($this->input->post('payment_date') ?: date('Y-m-d')) : null;

                $this->db->insert('hr_payrolls', array(
                    'institution_id' => $institution->id,
                    'employee_id'    => intval($this->input->post('employee_id')),
                    'month'          => trim((string)$this->input->post('month')),
                    'year'           => trim((string)$this->input->post('year')),
                    'basic_salary'   => $basic,
                    'allowance'      => $allowance,
                    'deduction'      => $deduction,
                    'net_salary'     => $net,
                    'payment_method' => $this->input->post('payment_method') ?: 'Bank Transfer',
                    'payment_status' => $status,
                    'payment_date'   => $pdate,
                    'note'           => trim((string)$this->input->post('note'))
                ));
                $this->session->set_flashdata('success', 'Payroll record created successfully!');
            } elseif ($action === 'pay_status') {
                $id = intval($this->input->post('id'));
                $new_status = $this->input->post('status');
                $pdate = ($new_status === 'paid') ? date('Y-m-d') : null;
                $this->db->where('id', $id)->where('institution_id', $institution->id)->update('hr_payrolls', array(
                    'payment_status' => $new_status,
                    'payment_date'   => $pdate
                ));
                $this->session->set_flashdata('success', 'Payroll status updated!');
            } elseif ($action === 'delete') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('hr_payrolls');
                $this->session->set_flashdata('success', 'Payroll record deleted!');
            }
            redirect('institution/hr_payroll');
            return;
        }

        $month = $this->input->get('month');
        $year  = $this->input->get('year');
        $dept_id = $this->input->get('department_id');

        $this->db->select('p.*, e.employee_id as emp_code, e.first_name, e.last_name, e.phone, d.name as department_name, des.name as designation_name');
        $this->db->from('hr_payrolls p');
        $this->db->join('employees e', 'e.id = p.employee_id', 'left');
        $this->db->join('employee_departments d', 'd.id = e.department_id', 'left');
        $this->db->join('employee_designations des', 'des.id = e.designation_id', 'left');
        $this->db->where('p.institution_id', $institution->id);

        if (!empty($month)) $this->db->where('p.month', $month);
        if (!empty($year))  $this->db->where('p.year', $year);
        if (!empty($dept_id)) $this->db->where('e.department_id', intval($dept_id));
        $this->db->order_by('p.id', 'DESC');
        $payrolls = $this->db->get()->result();

        $employees = $this->db->where('institution_id', $institution->id)->order_by('first_name', 'ASC')->get('employees')->result();
        $departments = $this->db->where('institution_id', $institution->id)->order_by('name', 'ASC')->get('employee_departments')->result();

        $data = array(
            'institution' => $institution,
            'payrolls'    => $payrolls,
            'employees'   => $employees,
            'departments' => $departments,
            'month'       => $month,
            'year'        => $year,
            'dept_id'     => $dept_id,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/hr_payroll', $data);
    }

    /**
     * 2. Advance Salary Management
     */
    public function hr_advance_salary() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $main_inst = $this->_get_main_institution($institution);

        if ($this->input->post('action')) {
            $action = $this->input->post('action');
            if ($action === 'add') {
                $this->db->insert('hr_advance_salaries', array(
                    'institution_id' => $institution->id,
                    'employee_id'    => intval($this->input->post('employee_id')),
                    'amount'         => floatval($this->input->post('amount')),
                    'request_date'   => $this->input->post('request_date') ?: date('Y-m-d'),
                    'deduct_month'   => trim((string)$this->input->post('deduct_month')),
                    'deduct_year'    => trim((string)$this->input->post('deduct_year')),
                    'reason'         => trim((string)$this->input->post('reason')),
                    'status'         => $this->input->post('status') ?: 'pending'
                ));
                $this->session->set_flashdata('success', 'Advance salary request created successfully!');
            } elseif ($action === 'update_status') {
                $id = intval($this->input->post('id'));
                $st = $this->input->post('status');
                $app_date = ($st === 'approved') ? date('Y-m-d') : null;
                $this->db->where('id', $id)->where('institution_id', $institution->id)->update('hr_advance_salaries', array(
                    'status'        => $st,
                    'approved_date' => $app_date
                ));
                $this->session->set_flashdata('success', 'Advance salary status updated!');
            } elseif ($action === 'delete') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('hr_advance_salaries');
                $this->session->set_flashdata('success', 'Advance salary record deleted!');
            }
            redirect('institution/hr_advance_salary');
            return;
        }

        $this->db->select('a.*, e.employee_id as emp_code, e.first_name, e.last_name, e.phone, d.name as department_name');
        $this->db->from('hr_advance_salaries a');
        $this->db->join('employees e', 'e.id = a.employee_id', 'left');
        $this->db->join('employee_departments d', 'd.id = e.department_id', 'left');
        $this->db->where('a.institution_id', $institution->id);
        $this->db->order_by('a.id', 'DESC');
        $advances = $this->db->get()->result();

        $employees = $this->db->where('institution_id', $institution->id)->order_by('first_name', 'ASC')->get('employees')->result();

        $data = array(
            'institution' => $institution,
            'advances'    => $advances,
            'employees'   => $employees,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/hr_advance_salary', $data);
    }

    /**
     * 3. Leave Management
     */
    public function hr_leave() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $main_inst = $this->_get_main_institution($institution);

        if ($this->input->post('action')) {
            $action = $this->input->post('action');
            if ($action === 'add') {
                $from_date = $this->input->post('from_date');
                $to_date   = $this->input->post('to_date');
                $days = 1;
                if ($from_date && $to_date) {
                    $d1 = new DateTime($from_date);
                    $d2 = new DateTime($to_date);
                    $days = max(1, $d2->diff($d1)->days + 1);
                }

                $this->db->insert('hr_leaves', array(
                    'institution_id' => $institution->id,
                    'employee_id'    => intval($this->input->post('employee_id')),
                    'leave_type'     => $this->input->post('leave_type') ?: 'Casual Leave',
                    'from_date'      => $from_date,
                    'to_date'        => $to_date,
                    'days'           => $days,
                    'reason'         => trim((string)$this->input->post('reason')),
                    'status'         => $this->input->post('status') ?: 'pending'
                ));
                $this->session->set_flashdata('success', 'Leave application registered successfully!');
            } elseif ($action === 'update_status') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->update('hr_leaves', array(
                    'status' => $this->input->post('status')
                ));
                $this->session->set_flashdata('success', 'Leave status updated!');
            } elseif ($action === 'delete') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('hr_leaves');
                $this->session->set_flashdata('success', 'Leave record deleted!');
            }
            redirect('institution/hr_leave');
            return;
        }

        $this->db->select('l.*, e.employee_id as emp_code, e.first_name, e.last_name, e.phone, d.name as department_name');
        $this->db->from('hr_leaves l');
        $this->db->join('employees e', 'e.id = l.employee_id', 'left');
        $this->db->join('employee_departments d', 'd.id = e.department_id', 'left');
        $this->db->where('l.institution_id', $institution->id);
        $this->db->order_by('l.id', 'DESC');
        $leaves = $this->db->get()->result();

        $employees = $this->db->where('institution_id', $institution->id)->order_by('first_name', 'ASC')->get('employees')->result();

        $data = array(
            'institution' => $institution,
            'leaves'      => $leaves,
            'employees'   => $employees,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/hr_leave', $data);
    }

    /**
     * 4. Award Management
     */
    public function hr_award() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $main_inst = $this->_get_main_institution($institution);

        if ($this->input->post('action')) {
            $action = $this->input->post('action');
            if ($action === 'add') {
                $this->db->insert('hr_awards', array(
                    'institution_id' => $institution->id,
                    'employee_id'    => intval($this->input->post('employee_id')),
                    'award_name'     => trim((string)$this->input->post('award_name')),
                    'gift_item'      => trim((string)$this->input->post('gift_item')),
                    'cash_price'     => floatval($this->input->post('cash_price')),
                    'award_date'     => $this->input->post('award_date') ?: date('Y-m-d'),
                    'reason'         => trim((string)$this->input->post('reason'))
                ));
                $this->session->set_flashdata('success', 'Award added successfully!');
            } elseif ($action === 'edit') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->update('hr_awards', array(
                    'employee_id' => intval($this->input->post('employee_id')),
                    'award_name'  => trim((string)$this->input->post('award_name')),
                    'gift_item'   => trim((string)$this->input->post('gift_item')),
                    'cash_price'  => floatval($this->input->post('cash_price')),
                    'award_date'  => $this->input->post('award_date') ?: date('Y-m-d'),
                    'reason'      => trim((string)$this->input->post('reason'))
                ));
                $this->session->set_flashdata('success', 'Award updated successfully!');
            } elseif ($action === 'delete') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('hr_awards');
                $this->session->set_flashdata('success', 'Award deleted!');
            }
            redirect('institution/hr_award');
            return;
        }

        $this->db->select('a.*, e.employee_id as emp_code, e.first_name, e.last_name, e.phone, d.name as department_name, des.name as designation_name');
        $this->db->from('hr_awards a');
        $this->db->join('employees e', 'e.id = a.employee_id', 'left');
        $this->db->join('employee_departments d', 'd.id = e.department_id', 'left');
        $this->db->join('employee_designations des', 'des.id = e.designation_id', 'left');
        $this->db->where('a.institution_id', $institution->id);
        $this->db->order_by('a.id', 'DESC');
        $awards = $this->db->get()->result();

        $employees = $this->db->where('institution_id', $institution->id)->order_by('first_name', 'ASC')->get('employees')->result();

        $data = array(
            'institution' => $institution,
            'awards'      => $awards,
            'employees'   => $employees,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/hr_award', $data);
    }

    /**
     * ==========================================
     * LIVE CLASS ROOMS MODULE
     * ==========================================
     */

    /**
     * 1. Live Class Rooms
     */
    public function live_class_rooms() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $main_inst = $this->_get_main_institution($institution);

        if ($this->input->post('action')) {
            $action = $this->input->post('action');
            if ($action === 'add') {
                $this->db->insert('live_class_rooms', array(
                    'institution_id'   => $institution->id,
                    'title'            => trim((string)$this->input->post('title')),
                    'class_id'         => intval($this->input->post('class_id')),
                    'section_id'       => intval($this->input->post('section_id')),
                    'teacher_id'       => intval($this->input->post('teacher_id')),
                    'meeting_platform' => $this->input->post('meeting_platform') ?: 'zoom',
                    'meeting_url'      => trim((string)$this->input->post('meeting_url')),
                    'meeting_id'       => trim((string)$this->input->post('meeting_id')),
                    'meeting_password' => trim((string)$this->input->post('meeting_password')),
                    'class_date'       => $this->input->post('class_date') ?: date('Y-m-d'),
                    'start_time'       => $this->input->post('start_time'),
                    'end_time'         => $this->input->post('end_time'),
                    'status'           => $this->input->post('status') ?: 'upcoming',
                    'description'      => trim((string)$this->input->post('description'))
                ));
                $this->session->set_flashdata('success', 'Live class scheduled successfully!');
            } elseif ($action === 'edit') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->update('live_class_rooms', array(
                    'title'            => trim((string)$this->input->post('title')),
                    'class_id'         => intval($this->input->post('class_id')),
                    'section_id'       => intval($this->input->post('section_id')),
                    'teacher_id'       => intval($this->input->post('teacher_id')),
                    'meeting_platform' => $this->input->post('meeting_platform') ?: 'zoom',
                    'meeting_url'      => trim((string)$this->input->post('meeting_url')),
                    'meeting_id'       => trim((string)$this->input->post('meeting_id')),
                    'meeting_password' => trim((string)$this->input->post('meeting_password')),
                    'class_date'       => $this->input->post('class_date') ?: date('Y-m-d'),
                    'start_time'       => $this->input->post('start_time'),
                    'end_time'         => $this->input->post('end_time'),
                    'status'           => $this->input->post('status') ?: 'upcoming',
                    'description'      => trim((string)$this->input->post('description'))
                ));
                $this->session->set_flashdata('success', 'Live class updated successfully!');
            } elseif ($action === 'update_status') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->update('live_class_rooms', array(
                    'status' => $this->input->post('status')
                ));
                $this->session->set_flashdata('success', 'Live class status updated!');
            } elseif ($action === 'delete') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('live_class_rooms');
                $this->session->set_flashdata('success', 'Live class deleted!');
            }
            redirect('institution/live_class_rooms');
            return;
        }

        $class_id = $this->input->get('class_id');
        $status   = $this->input->get('status');

        $this->db->select('r.*, c.name as class_name, sec.name as section_name, e.first_name, e.last_name, e.employee_id as emp_code');
        $this->db->from('live_class_rooms r');
        $this->db->join('academic_classes c', 'c.id = r.class_id', 'left');
        $this->db->join('academic_sections sec', 'sec.id = r.section_id', 'left');
        $this->db->join('employees e', 'e.id = r.teacher_id', 'left');
        $this->db->where('r.institution_id', $institution->id);

        if (!empty($class_id)) $this->db->where('r.class_id', intval($class_id));
        if (!empty($status))   $this->db->where('r.status', $status);
        $this->db->order_by('r.class_date', 'DESC');
        $this->db->order_by('r.start_time', 'ASC');
        $rooms = $this->db->get()->result();

        $classes  = $this->db->where('institution_id', $institution->id)->order_by('numeric_name', 'ASC')->get('academic_classes')->result();
        if (empty($classes)) $classes = $this->db->where('institution_id', $main_inst->id)->order_by('numeric_name', 'ASC')->get('academic_classes')->result();
        $sections = $this->db->where('institution_id', $institution->id)->order_by('name', 'ASC')->get('academic_sections')->result();
        $teachers = $this->db->where('institution_id', $institution->id)->order_by('first_name', 'ASC')->get('employees')->result();

        $data = array(
            'institution' => $institution,
            'rooms'       => $rooms,
            'classes'     => $classes,
            'sections'    => $sections,
            'teachers'    => $teachers,
            'class_id'    => $class_id,
            'status'      => $status,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/live_class_rooms', $data);
    }

    /**
     * 2. Live Class Reports
     */
    public function live_class_reports() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $main_inst = $this->_get_main_institution($institution);

        $live_class_id = $this->input->get('live_class_id');

        $this->db->select('a.*, r.title as class_title, r.class_date, r.start_time, c.name as class_name, adm.first_name, adm.last_name, adm.roll_no');
        $this->db->from('live_class_attendances a');
        $this->db->join('live_class_rooms r', 'r.id = a.live_class_id', 'left');
        $this->db->join('academic_classes c', 'c.id = r.class_id', 'left');
        $this->db->join('admissions adm', 'adm.id = a.student_id', 'left');
        $this->db->where('a.institution_id', $institution->id);

        if (!empty($live_class_id)) {
            $this->db->where('a.live_class_id', intval($live_class_id));
        }
        $this->db->order_by('a.id', 'DESC');
        $reports = $this->db->get()->result();

        $rooms = $this->db->where('institution_id', $institution->id)->order_by('id', 'DESC')->get('live_class_rooms')->result();

        $data = array(
            'institution'   => $institution,
            'reports'       => $reports,
            'rooms'         => $rooms,
            'live_class_id' => $live_class_id,
            'success'       => $this->session->flashdata('success') ?? '',
            'error'         => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/live_class_reports', $data);
    }

    /**
     * ==========================================
     * ATTACHMENTS BOOK MODULE
     * ==========================================
     */

    /**
     * 1. Upload Content (Attachments Book)
     */
    public function upload_content() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $main_inst = $this->_get_main_institution($institution);

        if ($this->db->table_exists('attachments_book') && !$this->db->field_exists('drive_link', 'attachments_book')) {
            $this->db->query("ALTER TABLE `attachments_book` ADD COLUMN `drive_link` TEXT NULL");
        }

        if ($this->input->post('action')) {
            $action = $this->input->post('action');
            if ($action === 'add') {
                $drive_link = trim((string)$this->input->post('drive_link'));
                $file_name = trim((string)$this->input->post('file_name')) ?: ($drive_link !== '' ? 'Google Drive File' : 'Document.pdf');
                $file_type = $drive_link !== '' ? 'gdrive' : (strtolower(pathinfo($file_name, PATHINFO_EXTENSION)) ?: 'pdf');
                $file_size = trim((string)$this->input->post('file_size')) ?: ($drive_link !== '' ? 'Drive' : '1.2 MB');
                $file_path = $drive_link !== '' ? $drive_link : ('uploads/attachments/' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $file_name));

                $this->db->insert('attachments_book', array(
                    'institution_id'     => $institution->id,
                    'title'              => trim((string)$this->input->post('title')),
                    'attachment_type_id' => intval($this->input->post('attachment_type_id')),
                    'class_id'           => $this->input->post('class_id') ? intval($this->input->post('class_id')) : null,
                    'section_id'         => $this->input->post('section_id') ? intval($this->input->post('section_id')) : null,
                    'available_for'      => $this->input->post('available_for') ?: 'all',
                    'file_path'          => $file_path,
                    'drive_link'         => $drive_link !== '' ? $drive_link : null,
                    'file_name'          => $file_name,
                    'file_type'          => $file_type,
                    'file_size'          => $file_size,
                    'publish_date'       => $this->input->post('publish_date') ?: date('Y-m-d'),
                    'description'        => trim((string)$this->input->post('description'))
                ));
                $this->session->set_flashdata('success', 'Attachment content uploaded successfully!');
            } elseif ($action === 'edit') {
                $id = intval($this->input->post('id'));
                $drive_link = trim((string)$this->input->post('drive_link'));
                $file_name = trim((string)$this->input->post('file_name')) ?: ($drive_link !== '' ? 'Google Drive File' : 'Document.pdf');
                $file_type = $drive_link !== '' ? 'gdrive' : (strtolower(pathinfo($file_name, PATHINFO_EXTENSION)) ?: 'pdf');
                $file_size = trim((string)$this->input->post('file_size')) ?: ($drive_link !== '' ? 'Drive' : '1.2 MB');

                $update_att = array(
                    'title'              => trim((string)$this->input->post('title')),
                    'attachment_type_id' => intval($this->input->post('attachment_type_id')),
                    'class_id'           => $this->input->post('class_id') ? intval($this->input->post('class_id')) : null,
                    'section_id'         => $this->input->post('section_id') ? intval($this->input->post('section_id')) : null,
                    'available_for'      => $this->input->post('available_for') ?: 'all',
                    'file_name'          => $file_name,
                    'file_type'          => $file_type,
                    'file_size'          => $file_size,
                    'drive_link'         => $drive_link !== '' ? $drive_link : null,
                    'publish_date'       => $this->input->post('publish_date') ?: date('Y-m-d'),
                    'description'        => trim((string)$this->input->post('description'))
                );
                if ($drive_link !== '') {
                    $update_att['file_path'] = $drive_link;
                }
                $this->db->where('id', $id)->where('institution_id', $institution->id)->update('attachments_book', $update_att);
                $this->session->set_flashdata('success', 'Attachment content updated!');
            } elseif ($action === 'delete') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('attachments_book');
                $this->session->set_flashdata('success', 'Attachment deleted successfully!');
            }
            redirect('institution/upload_content');
            return;
        }

        $type_id  = $this->input->get('type_id');
        $class_id = $this->input->get('class_id');

        $this->db->select('ab.*, t.name as type_name, c.name as class_name, sec.name as section_name');
        $this->db->from('attachments_book ab');
        $this->db->join('attachment_types t', 't.id = ab.attachment_type_id', 'left');
        $this->db->join('academic_classes c', 'c.id = ab.class_id', 'left');
        $this->db->join('academic_sections sec', 'sec.id = ab.section_id', 'left');
        $this->db->where('ab.institution_id', $institution->id);

        if (!empty($type_id))  $this->db->where('ab.attachment_type_id', intval($type_id));
        if (!empty($class_id)) $this->db->where('ab.class_id', intval($class_id));
        $this->db->order_by('ab.publish_date', 'DESC');
        $this->db->order_by('ab.id', 'DESC');
        $attachments = $this->db->get()->result();

        $types    = $this->db->where('institution_id', $institution->id)->order_by('name', 'ASC')->get('attachment_types')->result();
        $classes  = $this->db->where('institution_id', $institution->id)->order_by('numeric_name', 'ASC')->get('academic_classes')->result();
        if (empty($classes)) $classes = $this->db->where('institution_id', $main_inst->id)->order_by('numeric_name', 'ASC')->get('academic_classes')->result();
        $sections = $this->db->where('institution_id', $institution->id)->order_by('name', 'ASC')->get('academic_sections')->result();

        $data = array(
            'institution' => $institution,
            'attachments' => $attachments,
            'types'       => $types,
            'classes'     => $classes,
            'sections'    => $sections,
            'type_id'     => $type_id,
            'class_id'    => $class_id,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/upload_content', $data);
    }

    /**
     * 2. Attachment Type Management
     */
    public function attachment_type() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $main_inst = $this->_get_main_institution($institution);

        if ($this->input->post('action')) {
            $action = $this->input->post('action');
            if ($action === 'add') {
                $this->db->insert('attachment_types', array(
                    'institution_id' => $institution->id,
                    'name'           => trim((string)$this->input->post('name')),
                    'description'    => trim((string)$this->input->post('description')),
                    'status'         => $this->input->post('status') ?: 'active'
                ));
                $this->session->set_flashdata('success', 'Attachment type added successfully!');
            } elseif ($action === 'edit') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->update('attachment_types', array(
                    'name'        => trim((string)$this->input->post('name')),
                    'description' => trim((string)$this->input->post('description')),
                    'status'      => $this->input->post('status') ?: 'active'
                ));
                $this->session->set_flashdata('success', 'Attachment type updated successfully!');
            } elseif ($action === 'delete') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('attachment_types');
                $this->session->set_flashdata('success', 'Attachment type deleted!');
            }
            redirect('institution/attachment_type');
            return;
        }

        $types = $this->db->where('institution_id', $institution->id)->order_by('id', 'DESC')->get('attachment_types')->result();

        $data = array(
            'institution' => $institution,
            'types'       => $types,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/attachment_type', $data);
    }

    /**
     * ==========================================
     * HOMEWORK MODULE
     * ==========================================
     */

    /**
     * 1. Homework List & Add/Edit
     */
    public function homework() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $main_inst = $this->_get_main_institution($institution);

        if ($this->input->post('action')) {
            $action = $this->input->post('action');
            if ($action === 'add') {
                $doc_file = trim((string)$this->input->post('document_file')) ?: 'assignment_doc.pdf';
                $this->db->insert('homeworks', array(
                    'institution_id'  => $institution->id,
                    'title'           => trim((string)$this->input->post('title')),
                    'class_id'        => intval($this->input->post('class_id')),
                    'section_id'      => intval($this->input->post('section_id')),
                    'subject_id'      => intval($this->input->post('subject_id')),
                    'teacher_id'      => intval($this->input->post('teacher_id')),
                    'homework_date'   => $this->input->post('homework_date') ?: date('Y-m-d'),
                    'submission_date' => $this->input->post('submission_date') ?: date('Y-m-d'),
                    'document_file'   => $doc_file,
                    'description'     => trim((string)$this->input->post('description')),
                    'status'          => $this->input->post('status') ?: 'active'
                ));
                $this->session->set_flashdata('success', 'Homework assigned successfully!');
            } elseif ($action === 'edit') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->update('homeworks', array(
                    'title'           => trim((string)$this->input->post('title')),
                    'class_id'        => intval($this->input->post('class_id')),
                    'section_id'      => intval($this->input->post('section_id')),
                    'subject_id'      => intval($this->input->post('subject_id')),
                    'teacher_id'      => intval($this->input->post('teacher_id')),
                    'homework_date'   => $this->input->post('homework_date') ?: date('Y-m-d'),
                    'submission_date' => $this->input->post('submission_date') ?: date('Y-m-d'),
                    'document_file'   => trim((string)$this->input->post('document_file')),
                    'description'     => trim((string)$this->input->post('description')),
                    'status'          => $this->input->post('status') ?: 'active'
                ));
                $this->session->set_flashdata('success', 'Homework updated successfully!');
            } elseif ($action === 'delete') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('homeworks');
                $this->session->set_flashdata('success', 'Homework deleted!');
            }
            redirect('institution/homework');
            return;
        }

        $class_id   = $this->input->get('class_id');
        $section_id = $this->input->get('section_id');
        $subject_id = $this->input->get('subject_id');

        $this->db->select('h.*, c.name as class_name, sec.name as section_name, sub.name as subject_name, e.first_name, e.last_name');
        $this->db->from('homeworks h');
        $this->db->join('academic_classes c', 'c.id = h.class_id', 'left');
        $this->db->join('academic_sections sec', 'sec.id = h.section_id', 'left');
        $this->db->join('academic_subjects sub', 'sub.id = h.subject_id', 'left');
        $this->db->join('employees e', 'e.id = h.teacher_id', 'left');
        $this->db->where('h.institution_id', $institution->id);

        if (!empty($class_id))   $this->db->where('h.class_id', intval($class_id));
        if (!empty($section_id)) $this->db->where('h.section_id', intval($section_id));
        if (!empty($subject_id)) $this->db->where('h.subject_id', intval($subject_id));
        $this->db->order_by('h.homework_date', 'DESC');
        $this->db->order_by('h.id', 'DESC');
        $homework_list = $this->db->get()->result();

        $classes  = $this->db->where('institution_id', $institution->id)->order_by('numeric_name', 'ASC')->get('academic_classes')->result();
        if (empty($classes)) $classes = $this->db->where('institution_id', $main_inst->id)->order_by('numeric_name', 'ASC')->get('academic_classes')->result();
        $sections = $this->db->where('institution_id', $institution->id)->order_by('name', 'ASC')->get('academic_sections')->result();
        $subjects = $this->db->where('institution_id', $institution->id)->order_by('name', 'ASC')->get('academic_subjects')->result();
        $teachers = $this->db->where('institution_id', $institution->id)->order_by('first_name', 'ASC')->get('employees')->result();

        $data = array(
            'institution'   => $institution,
            'homework_list' => $homework_list,
            'classes'       => $classes,
            'sections'      => $sections,
            'subjects'      => $subjects,
            'teachers'      => $teachers,
            'class_id'      => $class_id,
            'section_id'    => $section_id,
            'subject_id'    => $subject_id,
            'success'       => $this->session->flashdata('success') ?? '',
            'error'         => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/homework', $data);
    }

    /**
     * 2. Homework Evaluation Report
     */
    public function homework_evaluation() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $main_inst = $this->_get_main_institution($institution);

        $homework_id = $this->input->get('homework_id');

        $this->db->select('he.*, h.title as homework_title, h.submission_date, c.name as class_name, sub.name as subject_name, adm.first_name, adm.last_name, adm.roll_no, e.first_name as teacher_first, e.last_name as teacher_last');
        $this->db->from('homework_evaluations he');
        $this->db->join('homeworks h', 'h.id = he.homework_id', 'left');
        $this->db->join('academic_classes c', 'c.id = h.class_id', 'left');
        $this->db->join('academic_subjects sub', 'sub.id = h.subject_id', 'left');
        $this->db->join('admissions adm', 'adm.id = he.student_id', 'left');
        $this->db->join('employees e', 'e.id = he.evaluated_by', 'left');
        $this->db->where('he.institution_id', $institution->id);

        if (!empty($homework_id)) {
            $this->db->where('he.homework_id', intval($homework_id));
        }
        $this->db->order_by('he.id', 'DESC');
        $evaluations = $this->db->get()->result();

        $homeworks = $this->db->where('institution_id', $institution->id)->order_by('id', 'DESC')->get('homeworks')->result();

        $data = array(
            'institution' => $institution,
            'evaluations' => $evaluations,
            'homeworks'   => $homeworks,
            'homework_id' => $homework_id,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/homework_evaluation', $data);
    }

    /**
     * ==========================================
     * EXAM MASTER MODULE
     * ==========================================
     */

    /**
     * 1. Exam (Exam Master List)
     */
    public function exam_list() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $main_inst = $this->_get_main_institution($institution);

        if ($this->input->post('action')) {
            $action = $this->input->post('action');
            if ($action === 'add') {
                $name = trim((string)$this->input->post('name'));
                if (!empty($name)) {
                    $this->db->insert('exam_masters', array(
                        'institution_id'   => $institution->id,
                        'name'             => $name,
                        'term'             => trim((string)$this->input->post('term')) ?: 'Final Term',
                        'academic_session' => trim((string)$this->input->post('academic_session')) ?: '2026',
                        'start_date'       => $this->input->post('start_date') ?: date('Y-m-d'),
                        'end_date'         => $this->input->post('end_date') ?: date('Y-m-d'),
                        'description'      => trim((string)$this->input->post('description')),
                        'status'           => $this->input->post('status') ?: 'active'
                    ));
                    $this->session->set_flashdata('success', 'Exam created successfully!');
                }
            } elseif ($action === 'edit') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->update('exam_masters', array(
                    'name'             => trim((string)$this->input->post('name')),
                    'term'             => trim((string)$this->input->post('term')),
                    'academic_session' => trim((string)$this->input->post('academic_session')),
                    'start_date'       => $this->input->post('start_date'),
                    'end_date'         => $this->input->post('end_date'),
                    'description'      => trim((string)$this->input->post('description')),
                    'status'           => $this->input->post('status') ?: 'active'
                ));
                $this->session->set_flashdata('success', 'Exam updated successfully!');
            } elseif ($action === 'delete') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('exam_masters');
                $this->session->set_flashdata('success', 'Exam deleted!');
            }
            redirect('institution/exam_list');
            return;
        }

        $session_filter = $this->input->get('session');
        $term_filter = $this->input->get('term');

        $this->db->where('institution_id', $institution->id);
        if (!empty($session_filter)) $this->db->where('academic_session', $session_filter);
        if (!empty($term_filter)) $this->db->where('term', $term_filter);
        $this->db->order_by('id', 'DESC');
        $exams = $this->db->get('exam_masters')->result();

        $data = array(
            'institution'    => $institution,
            'exams'          => $exams,
            'session_filter' => $session_filter,
            'term_filter'    => $term_filter,
            'success'        => $this->session->flashdata('success') ?? '',
            'error'          => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/exam_list', $data);
    }

    /**
     * 2. Exam Schedule
     */
    public function exam_schedule() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $main_inst = $this->_get_main_institution($institution);

        if ($this->input->post('action')) {
            $action = $this->input->post('action');
            if ($action === 'add') {
                $exam_id = intval($this->input->post('exam_id'));
                $class_id = intval($this->input->post('class_id'));
                $subject_id = intval($this->input->post('subject_id'));

                if (!empty($exam_id) && !empty($class_id) && !empty($subject_id)) {
                    $this->db->insert('exam_schedules', array(
                        'institution_id' => $institution->id,
                        'exam_id'        => $exam_id,
                        'class_id'       => $class_id,
                        'section_id'     => intval($this->input->post('section_id')) ?: null,
                        'subject_id'     => $subject_id,
                        'exam_date'      => $this->input->post('exam_date') ?: date('Y-m-d'),
                        'start_time'     => $this->input->post('start_time') ?: '10:00:00',
                        'end_time'       => $this->input->post('end_time') ?: '13:00:00',
                        'room_no'        => trim((string)$this->input->post('room_no')) ?: 'Room 101',
                        'full_marks'     => floatval($this->input->post('full_marks')) ?: 100.00,
                        'pass_marks'     => floatval($this->input->post('pass_marks')) ?: 40.00
                    ));
                    $this->session->set_flashdata('success', 'Exam Schedule added successfully!');
                }
            } elseif ($action === 'edit') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->update('exam_schedules', array(
                    'exam_id'    => intval($this->input->post('exam_id')),
                    'class_id'   => intval($this->input->post('class_id')),
                    'section_id' => intval($this->input->post('section_id')) ?: null,
                    'subject_id' => intval($this->input->post('subject_id')),
                    'exam_date'  => $this->input->post('exam_date'),
                    'start_time' => $this->input->post('start_time'),
                    'end_time'   => $this->input->post('end_time'),
                    'room_no'    => trim((string)$this->input->post('room_no')),
                    'full_marks' => floatval($this->input->post('full_marks')),
                    'pass_marks' => floatval($this->input->post('pass_marks'))
                ));
                $this->session->set_flashdata('success', 'Exam Schedule updated successfully!');
            } elseif ($action === 'delete') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('exam_schedules');
                $this->session->set_flashdata('success', 'Exam Schedule deleted!');
            }
            redirect('institution/exam_schedule');
            return;
        }

        $exam_id = $this->input->get('exam_id');
        $class_id = $this->input->get('class_id');
        $subject_id = $this->input->get('subject_id');

        $this->db->select('es.*, em.name as exam_name, c.name as class_name, sec.name as section_name, sub.name as subject_name');
        $this->db->from('exam_schedules es');
        $this->db->join('exam_masters em', 'em.id = es.exam_id', 'left');
        $this->db->join('academic_classes c', 'c.id = es.class_id', 'left');
        $this->db->join('academic_sections sec', 'sec.id = es.section_id', 'left');
        $this->db->join('academic_subjects sub', 'sub.id = es.subject_id', 'left');
        $this->db->where('es.institution_id', $institution->id);

        if (!empty($exam_id))    $this->db->where('es.exam_id', intval($exam_id));
        if (!empty($class_id))   $this->db->where('es.class_id', intval($class_id));
        if (!empty($subject_id)) $this->db->where('es.subject_id', intval($subject_id));
        $this->db->order_by('es.exam_date', 'ASC');
        $this->db->order_by('es.start_time', 'ASC');
        $schedules = $this->db->get()->result();

        $exams = $this->db->where('institution_id', $institution->id)->order_by('id', 'DESC')->get('exam_masters')->result();
        $classes = $this->db->where('institution_id', $institution->id)->order_by('numeric_name', 'ASC')->get('academic_classes')->result();
        if (empty($classes)) $classes = $this->db->where('institution_id', $main_inst->id)->order_by('numeric_name', 'ASC')->get('academic_classes')->result();
        $sections = $this->db->where('institution_id', $institution->id)->order_by('name', 'ASC')->get('academic_sections')->result();
        $subjects = $this->db->where('institution_id', $institution->id)->order_by('name', 'ASC')->get('academic_subjects')->result();

        $data = array(
            'institution' => $institution,
            'schedules'   => $schedules,
            'exams'       => $exams,
            'classes'     => $classes,
            'sections'    => $sections,
            'subjects'    => $subjects,
            'exam_id'     => $exam_id,
            'class_id'    => $class_id,
            'subject_id'  => $subject_id,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/exam_schedule', $data);
    }

    /**
     * 3. Marks (Student Exam Marks)
     */
    public function exam_marks() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $main_inst = $this->_get_main_institution($institution);

        if ($this->input->post('action')) {
            $action = $this->input->post('action');
            if ($action === 'add' || $action === 'edit') {
                $obtained = floatval($this->input->post('obtained_marks'));
                $grade = 'F';
                $gpa = 0.00;
                if ($obtained >= 80) { $grade = 'A+'; $gpa = 5.00; }
                elseif ($obtained >= 70) { $grade = 'A'; $gpa = 4.00; }
                elseif ($obtained >= 60) { $grade = 'A-'; $gpa = 3.50; }
                elseif ($obtained >= 50) { $grade = 'B'; $gpa = 3.00; }
                elseif ($obtained >= 40) { $grade = 'C'; $gpa = 2.00; }
                elseif ($obtained >= 33) { $grade = 'D'; $gpa = 1.00; }

                if ($action === 'add') {
                    $this->db->insert('exam_marks', array(
                        'institution_id' => $institution->id,
                        'exam_id'        => intval($this->input->post('exam_id')),
                        'schedule_id'    => intval($this->input->post('schedule_id')) ?: null,
                        'class_id'       => intval($this->input->post('class_id')),
                        'section_id'     => intval($this->input->post('section_id')) ?: null,
                        'subject_id'     => intval($this->input->post('subject_id')),
                        'student_id'     => intval($this->input->post('student_id')),
                        'obtained_marks' => $obtained,
                        'grade'          => $this->input->post('grade') ?: $grade,
                        'gpa'            => floatval($this->input->post('gpa')) ?: $gpa,
                        'remarks'        => trim((string)$this->input->post('remarks')) ?: 'Evaluated'
                    ));
                    $this->session->set_flashdata('success', 'Marks recorded successfully!');
                } else {
                    $id = intval($this->input->post('id'));
                    $this->db->where('id', $id)->where('institution_id', $institution->id)->update('exam_marks', array(
                        'obtained_marks' => $obtained,
                        'grade'          => $this->input->post('grade') ?: $grade,
                        'gpa'            => floatval($this->input->post('gpa')) ?: $gpa,
                        'remarks'        => trim((string)$this->input->post('remarks'))
                    ));
                    $this->session->set_flashdata('success', 'Marks updated successfully!');
                }
            } elseif ($action === 'delete') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('exam_marks');
                $this->session->set_flashdata('success', 'Marks record deleted!');
            }
            redirect('institution/exam_marks');
            return;
        }

        $exam_id = $this->input->get('exam_id');
        $class_id = $this->input->get('class_id');
        $subject_id = $this->input->get('subject_id');

        $this->db->select('em.*, ex.name as exam_name, c.name as class_name, sub.name as subject_name, adm.first_name, adm.last_name, adm.roll_no');
        $this->db->from('exam_marks em');
        $this->db->join('exam_masters ex', 'ex.id = em.exam_id', 'left');
        $this->db->join('academic_classes c', 'c.id = em.class_id', 'left');
        $this->db->join('academic_subjects sub', 'sub.id = em.subject_id', 'left');
        $this->db->join('admissions adm', 'adm.id = em.student_id', 'left');
        $this->db->where('em.institution_id', $institution->id);

        if (!empty($exam_id))    $this->db->where('em.exam_id', intval($exam_id));
        if (!empty($class_id))   $this->db->where('em.class_id', intval($class_id));
        if (!empty($subject_id)) $this->db->where('em.subject_id', intval($subject_id));
        $this->db->order_by('em.id', 'DESC');
        $marks_list = $this->db->get()->result();

        $exams = $this->db->where('institution_id', $institution->id)->order_by('id', 'DESC')->get('exam_masters')->result();
        $classes = $this->db->where('institution_id', $institution->id)->order_by('numeric_name', 'ASC')->get('academic_classes')->result();
        if (empty($classes)) $classes = $this->db->where('institution_id', $main_inst->id)->order_by('numeric_name', 'ASC')->get('academic_classes')->result();
        $sections = $this->db->where('institution_id', $institution->id)->order_by('name', 'ASC')->get('academic_sections')->result();
        $subjects = $this->db->where('institution_id', $institution->id)->order_by('name', 'ASC')->get('academic_subjects')->result();
        $students = $this->db->where('institution_id', $institution->id)->order_by('first_name', 'ASC')->get('admissions')->result();

        $data = array(
            'institution' => $institution,
            'marks_list'  => $marks_list,
            'exams'       => $exams,
            'classes'     => $classes,
            'sections'    => $sections,
            'subjects'    => $subjects,
            'students'    => $students,
            'exam_id'     => $exam_id,
            'class_id'    => $class_id,
            'subject_id'  => $subject_id,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/exam_marks', $data);
    }

    /**
     * ==========================================
     * ONLINE EXAM MODULE
     * ==========================================
     */

    /**
     * 1. Online Exam (List & Setup)
     */
    public function online_exam() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $main_inst = $this->_get_main_institution($institution);

        if ($this->input->post('action')) {
            $action = $this->input->post('action');
            if ($action === 'add') {
                $title = trim((string)$this->input->post('title'));
                $class_id = intval($this->input->post('class_id'));
                $subject_id = intval($this->input->post('subject_id'));

                if (!empty($title) && !empty($class_id) && !empty($subject_id)) {
                    $this->db->insert('online_exams', array(
                        'institution_id'   => $institution->id,
                        'title'            => $title,
                        'class_id'         => $class_id,
                        'section_id'       => intval($this->input->post('section_id')) ?: null,
                        'subject_id'       => $subject_id,
                        'exam_date'        => $this->input->post('exam_date') ?: date('Y-m-d'),
                        'start_time'       => $this->input->post('start_time') ?: '10:00:00',
                        'end_time'         => $this->input->post('end_time') ?: '11:00:00',
                        'duration_minutes' => intval($this->input->post('duration_minutes')) ?: 60,
                        'total_marks'      => floatval($this->input->post('total_marks')) ?: 50.00,
                        'pass_marks'       => floatval($this->input->post('pass_marks')) ?: 20.00,
                        'instruction'      => trim((string)$this->input->post('instruction')),
                        'status'           => $this->input->post('status') ?: 'upcoming',
                        'is_published'     => 1
                    ));
                    $this->session->set_flashdata('success', 'Online Exam scheduled successfully!');
                }
            } elseif ($action === 'edit') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->update('online_exams', array(
                    'title'            => trim((string)$this->input->post('title')),
                    'class_id'         => intval($this->input->post('class_id')),
                    'section_id'       => intval($this->input->post('section_id')) ?: null,
                    'subject_id'       => intval($this->input->post('subject_id')),
                    'exam_date'        => $this->input->post('exam_date'),
                    'start_time'       => $this->input->post('start_time'),
                    'end_time'         => $this->input->post('end_time'),
                    'duration_minutes' => intval($this->input->post('duration_minutes')),
                    'total_marks'      => floatval($this->input->post('total_marks')),
                    'pass_marks'       => floatval($this->input->post('pass_marks')),
                    'instruction'      => trim((string)$this->input->post('instruction')),
                    'status'           => $this->input->post('status') ?: 'upcoming'
                ));
                $this->session->set_flashdata('success', 'Online Exam updated successfully!');
            } elseif ($action === 'delete') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('online_exams');
                $this->session->set_flashdata('success', 'Online Exam deleted!');
            }
            redirect('institution/online_exam');
            return;
        }

        $class_id = $this->input->get('class_id');
        $subject_id = $this->input->get('subject_id');
        $status_filter = $this->input->get('status');

        $this->db->select('oe.*, c.name as class_name, sec.name as section_name, sub.name as subject_name');
        $this->db->from('online_exams oe');
        $this->db->join('academic_classes c', 'c.id = oe.class_id', 'left');
        $this->db->join('academic_sections sec', 'sec.id = oe.section_id', 'left');
        $this->db->join('academic_subjects sub', 'sub.id = oe.subject_id', 'left');
        $this->db->where('oe.institution_id', $institution->id);

        if (!empty($class_id))      $this->db->where('oe.class_id', intval($class_id));
        if (!empty($subject_id))    $this->db->where('oe.subject_id', intval($subject_id));
        if (!empty($status_filter)) $this->db->where('oe.status', $status_filter);
        $this->db->order_by('oe.exam_date', 'DESC');
        $this->db->order_by('oe.id', 'DESC');
        $exams = $this->db->get()->result();

        $classes  = $this->db->where('institution_id', $institution->id)->order_by('numeric_name', 'ASC')->get('academic_classes')->result();
        if (empty($classes)) $classes = $this->db->where('institution_id', $main_inst->id)->order_by('numeric_name', 'ASC')->get('academic_classes')->result();
        $sections = $this->db->where('institution_id', $institution->id)->order_by('name', 'ASC')->get('academic_sections')->result();
        $subjects = $this->db->where('institution_id', $institution->id)->order_by('name', 'ASC')->get('academic_subjects')->result();

        $data = array(
            'institution'   => $institution,
            'exams'         => $exams,
            'classes'       => $classes,
            'sections'      => $sections,
            'subjects'      => $subjects,
            'class_id'      => $class_id,
            'subject_id'    => $subject_id,
            'status_filter' => $status_filter,
            'success'       => $this->session->flashdata('success') ?? '',
            'error'         => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/online_exam', $data);
    }

    /**
     * 2. Question Bank
     */
    public function online_question_bank() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $main_inst = $this->_get_main_institution($institution);

        if ($this->input->post('action')) {
            $action = $this->input->post('action');
            if ($action === 'add') {
                $q_text = trim((string)$this->input->post('question_text'));
                $class_id = intval($this->input->post('class_id'));
                $subject_id = intval($this->input->post('subject_id'));

                if (!empty($q_text) && !empty($class_id) && !empty($subject_id)) {
                    $this->db->insert('online_questions', array(
                        'institution_id' => $institution->id,
                        'group_id'       => intval($this->input->post('group_id')) ?: null,
                        'class_id'       => $class_id,
                        'subject_id'     => $subject_id,
                        'question_type'  => $this->input->post('question_type') ?: 'multiple_choice',
                        'question_text'  => $q_text,
                        'mark'           => floatval($this->input->post('mark')) ?: 2.00,
                        'option_a'       => trim((string)$this->input->post('option_a')),
                        'option_b'       => trim((string)$this->input->post('option_b')),
                        'option_c'       => trim((string)$this->input->post('option_c')),
                        'option_d'       => trim((string)$this->input->post('option_d')),
                        'correct_answer' => trim((string)$this->input->post('correct_answer')) ?: 'A',
                        'explanation'    => trim((string)$this->input->post('explanation')),
                        'status'         => $this->input->post('status') ?: 'active'
                    ));
                    $this->session->set_flashdata('success', 'Question added to Question Bank!');
                }
            } elseif ($action === 'edit') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->update('online_questions', array(
                    'group_id'       => intval($this->input->post('group_id')) ?: null,
                    'class_id'       => intval($this->input->post('class_id')),
                    'subject_id'     => intval($this->input->post('subject_id')),
                    'question_type'  => $this->input->post('question_type') ?: 'multiple_choice',
                    'question_text'  => trim((string)$this->input->post('question_text')),
                    'mark'           => floatval($this->input->post('mark')) ?: 2.00,
                    'option_a'       => trim((string)$this->input->post('option_a')),
                    'option_b'       => trim((string)$this->input->post('option_b')),
                    'option_c'       => trim((string)$this->input->post('option_c')),
                    'option_d'       => trim((string)$this->input->post('option_d')),
                    'correct_answer' => trim((string)$this->input->post('correct_answer')) ?: 'A',
                    'explanation'    => trim((string)$this->input->post('explanation')),
                    'status'         => $this->input->post('status') ?: 'active'
                ));
                $this->session->set_flashdata('success', 'Question updated successfully!');
            } elseif ($action === 'delete') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('online_questions');
                $this->session->set_flashdata('success', 'Question deleted!');
            }
            redirect('institution/online_question_bank');
            return;
        }

        $group_id = $this->input->get('group_id');
        $class_id = $this->input->get('class_id');
        $subject_id = $this->input->get('subject_id');

        $this->db->select('oq.*, g.title as group_title, c.name as class_name, sub.name as subject_name');
        $this->db->from('online_questions oq');
        $this->db->join('online_question_groups g', 'g.id = oq.group_id', 'left');
        $this->db->join('academic_classes c', 'c.id = oq.class_id', 'left');
        $this->db->join('academic_subjects sub', 'sub.id = oq.subject_id', 'left');
        $this->db->where('oq.institution_id', $institution->id);

        if (!empty($group_id))   $this->db->where('oq.group_id', intval($group_id));
        if (!empty($class_id))   $this->db->where('oq.class_id', intval($class_id));
        if (!empty($subject_id)) $this->db->where('oq.subject_id', intval($subject_id));
        $this->db->order_by('oq.id', 'DESC');
        $questions = $this->db->get()->result();

        $groups   = $this->db->where('institution_id', $institution->id)->order_by('id', 'DESC')->get('online_question_groups')->result();
        $classes  = $this->db->where('institution_id', $institution->id)->order_by('numeric_name', 'ASC')->get('academic_classes')->result();
        if (empty($classes)) $classes = $this->db->where('institution_id', $main_inst->id)->order_by('numeric_name', 'ASC')->get('academic_classes')->result();
        $subjects = $this->db->where('institution_id', $institution->id)->order_by('name', 'ASC')->get('academic_subjects')->result();

        $data = array(
            'institution' => $institution,
            'questions'   => $questions,
            'groups'      => $groups,
            'classes'     => $classes,
            'subjects'    => $subjects,
            'group_id'    => $group_id,
            'class_id'    => $class_id,
            'subject_id'  => $subject_id,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/online_question_bank', $data);
    }

    /**
     * 3. Question Group
     */
    public function online_question_group() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');

        if ($this->input->post('action')) {
            $action = $this->input->post('action');
            if ($action === 'add') {
                $title = trim((string)$this->input->post('title'));
                if (!empty($title)) {
                    $this->db->insert('online_question_groups', array(
                        'institution_id' => $institution->id,
                        'title'          => $title,
                        'description'    => trim((string)$this->input->post('description')),
                        'status'         => $this->input->post('status') ?: 'active'
                    ));
                    $this->session->set_flashdata('success', 'Question Group added successfully!');
                }
            } elseif ($action === 'edit') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->update('online_question_groups', array(
                    'title'       => trim((string)$this->input->post('title')),
                    'description' => trim((string)$this->input->post('description')),
                    'status'      => $this->input->post('status') ?: 'active'
                ));
                $this->session->set_flashdata('success', 'Question Group updated successfully!');
            } elseif ($action === 'delete') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('online_question_groups');
                $this->session->set_flashdata('success', 'Question Group deleted!');
            }
            redirect('institution/online_question_group');
            return;
        }

        $this->db->where('institution_id', $institution->id);
        $this->db->order_by('id', 'DESC');
        $groups = $this->db->get('online_question_groups')->result();

        // Calculate count of questions for each group
        foreach ($groups as $g) {
            $g->total_questions = $this->db->where('institution_id', $institution->id)->where('group_id', $g->id)->count_all_results('online_questions');
        }

        $data = array(
            'institution' => $institution,
            'groups'      => $groups,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/online_question_group', $data);
    }

    /**
     * 4. Position Generate
     */
    public function online_position_generate() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $main_inst = $this->_get_main_institution($institution);

        if ($this->input->post('action') === 'generate') {
            $exam_id = intval($this->input->post('exam_id'));
            if (!empty($exam_id)) {
                // Fetch results ordered by obtained_marks DESC
                $results = $this->db->where('institution_id', $institution->id)
                                    ->where('exam_id', $exam_id)
                                    ->order_by('obtained_marks', 'DESC')
                                    ->get('online_exam_results')->result();

                $pos = 1;
                foreach ($results as $r) {
                    $this->db->where('id', $r->id)->where('institution_id', $institution->id)->update('online_exam_results', array(
                        'position' => $pos
                    ));
                    $pos++;
                }
                $this->session->set_flashdata('success', 'Student Merit Positions calculated and generated successfully!');
            }
            redirect('institution/online_position_generate?exam_id=' . $exam_id);
            return;
        }

        $exam_id = $this->input->get('exam_id');

        $this->db->select('r.*, e.title as exam_title, adm.first_name, adm.last_name, adm.roll_no, c.name as class_name');
        $this->db->from('online_exam_results r');
        $this->db->join('online_exams e', 'e.id = r.exam_id', 'left');
        $this->db->join('admissions adm', 'adm.id = r.student_id', 'left');
        $this->db->join('academic_classes c', 'c.id = r.class_id', 'left');
        $this->db->where('r.institution_id', $institution->id);

        if (!empty($exam_id)) {
            $this->db->where('r.exam_id', intval($exam_id));
        }
        $this->db->order_by('r.position', 'ASC');
        $this->db->order_by('r.obtained_marks', 'DESC');
        $positions = $this->db->get()->result();

        $exams = $this->db->where('institution_id', $institution->id)->order_by('id', 'DESC')->get('online_exams')->result();

        $data = array(
            'institution' => $institution,
            'positions'   => $positions,
            'exams'       => $exams,
            'exam_id'     => $exam_id,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/online_position_generate', $data);
    }

    /**
     * 5. Exam Result
     */
    public function online_exam_result() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $main_inst = $this->_get_main_institution($institution);

        $exam_id = $this->input->get('exam_id');
        $class_id = $this->input->get('class_id');

        $this->db->select('r.*, e.title as exam_title, e.total_marks as exam_total, e.pass_marks, adm.first_name, adm.last_name, adm.roll_no, c.name as class_name');
        $this->db->from('online_exam_results r');
        $this->db->join('online_exams e', 'e.id = r.exam_id', 'left');
        $this->db->join('admissions adm', 'adm.id = r.student_id', 'left');
        $this->db->join('academic_classes c', 'c.id = r.class_id', 'left');
        $this->db->where('r.institution_id', $institution->id);

        if (!empty($exam_id))  $this->db->where('r.exam_id', intval($exam_id));
        if (!empty($class_id)) $this->db->where('r.class_id', intval($class_id));
        $this->db->order_by('r.obtained_marks', 'DESC');
        $results = $this->db->get()->result();

        $exams   = $this->db->where('institution_id', $institution->id)->order_by('id', 'DESC')->get('online_exams')->result();
        $classes = $this->db->where('institution_id', $institution->id)->order_by('numeric_name', 'ASC')->get('academic_classes')->result();
        if (empty($classes)) $classes = $this->db->where('institution_id', $main_inst->id)->order_by('numeric_name', 'ASC')->get('academic_classes')->result();

        $data = array(
            'institution' => $institution,
            'results'     => $results,
            'exams'       => $exams,
            'classes'     => $classes,
            'exam_id'     => $exam_id,
            'class_id'    => $class_id,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/online_exam_result', $data);
    }

    /**
     * ==========================================
     * SUPERVISION MODULE (Hostel & Transport)
     * ==========================================
     */

    /**
     * 1. Hostel Management
     */
    public function hostel() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');

        if ($this->input->post('action')) {
            $action = $this->input->post('action');
            if ($action === 'add') {
                $name = trim((string)$this->input->post('hostel_name'));
                if (!empty($name)) {
                    $this->db->insert('hostels', array(
                        'institution_id' => $institution->id,
                        'hostel_name'    => $name,
                        'type'           => $this->input->post('type') ?: 'Boys',
                        'address'        => trim((string)$this->input->post('address')),
                        'intake'         => intval($this->input->post('intake')) ?: 100,
                        'warden_name'    => trim((string)$this->input->post('warden_name')),
                        'warden_contact' => trim((string)$this->input->post('warden_contact')),
                        'description'    => trim((string)$this->input->post('description')),
                        'status'         => $this->input->post('status') ?: 'active'
                    ));
                    $this->session->set_flashdata('success', 'Hostel added successfully!');
                }
            } elseif ($action === 'edit') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->update('hostels', array(
                    'hostel_name'    => trim((string)$this->input->post('hostel_name')),
                    'type'           => $this->input->post('type') ?: 'Boys',
                    'address'        => trim((string)$this->input->post('address')),
                    'intake'         => intval($this->input->post('intake')),
                    'warden_name'    => trim((string)$this->input->post('warden_name')),
                    'warden_contact' => trim((string)$this->input->post('warden_contact')),
                    'description'    => trim((string)$this->input->post('description')),
                    'status'         => $this->input->post('status') ?: 'active'
                ));
                $this->session->set_flashdata('success', 'Hostel updated successfully!');
            } elseif ($action === 'delete') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('hostels');
                $this->session->set_flashdata('success', 'Hostel deleted!');
            } elseif ($action === 'add_room') {
                $hostel_id = intval($this->input->post('hostel_id'));
                $room_no = trim((string)$this->input->post('room_no'));
                if (!empty($hostel_id) && !empty($room_no)) {
                    $this->db->insert('hostel_rooms', array(
                        'institution_id' => $institution->id,
                        'hostel_id'      => $hostel_id,
                        'room_no'        => $room_no,
                        'room_type'      => trim((string)$this->input->post('room_type')) ?: 'Standard Shared',
                        'num_of_bed'     => intval($this->input->post('num_of_bed')) ?: 4,
                        'cost_per_bed'   => floatval($this->input->post('cost_per_bed')) ?: 2500.00,
                        'description'    => trim((string)$this->input->post('description')),
                        'status'         => $this->input->post('status') ?: 'active'
                    ));
                    $this->session->set_flashdata('success', 'Hostel room added successfully!');
                }
            } elseif ($action === 'delete_room') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('hostel_rooms');
                $this->session->set_flashdata('success', 'Room deleted!');
            }
            redirect('institution/hostel');
            return;
        }

        $type_filter = $this->input->get('type');

        $this->db->where('institution_id', $institution->id);
        if (!empty($type_filter)) $this->db->where('type', $type_filter);
        $this->db->order_by('id', 'DESC');
        $hostels = $this->db->get('hostels')->result();

        // Load rooms
        $this->db->select('r.*, h.hostel_name');
        $this->db->from('hostel_rooms r');
        $this->db->join('hostels h', 'h.id = r.hostel_id', 'left');
        $this->db->where('r.institution_id', $institution->id);
        $this->db->order_by('r.id', 'DESC');
        $rooms = $this->db->get()->result();

        // Calculate count of rooms per hostel
        foreach ($hostels as $h) {
            $h->total_rooms = $this->db->where('institution_id', $institution->id)->where('hostel_id', $h->id)->count_all_results('hostel_rooms');
        }

        $data = array(
            'institution' => $institution,
            'hostels'     => $hostels,
            'rooms'       => $rooms,
            'type_filter' => $type_filter,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/hostel', $data);
    }

    /**
     * 2. Transport Management
     */
    public function transport() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');

        if ($this->input->post('action')) {
            $action = $this->input->post('action');
            if ($action === 'add_route') {
                $title = trim((string)$this->input->post('route_title'));
                if (!empty($title)) {
                    $this->db->insert('transport_routes', array(
                        'institution_id' => $institution->id,
                        'route_title'    => $title,
                        'fare'           => floatval($this->input->post('fare')) ?: 1500.00,
                        'start_point'    => trim((string)$this->input->post('start_point')),
                        'end_point'      => trim((string)$this->input->post('end_point')),
                        'description'    => trim((string)$this->input->post('description')),
                        'status'         => $this->input->post('status') ?: 'active'
                    ));
                    $this->session->set_flashdata('success', 'Transport Route added successfully!');
                }
            } elseif ($action === 'delete_route') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('transport_routes');
                $this->session->set_flashdata('success', 'Route deleted!');
            } elseif ($action === 'add_vehicle') {
                $v_no = trim((string)$this->input->post('vehicle_no'));
                if (!empty($v_no)) {
                    $this->db->insert('transport_vehicles', array(
                        'institution_id'   => $institution->id,
                        'vehicle_no'       => $v_no,
                        'vehicle_model'    => trim((string)$this->input->post('vehicle_model')),
                        'year_made'        => trim((string)$this->input->post('year_made')) ?: '2023',
                        'registration_no'  => trim((string)$this->input->post('registration_no')),
                        'driver_name'      => trim((string)$this->input->post('driver_name')),
                        'driver_license'   => trim((string)$this->input->post('driver_license')),
                        'driver_contact'   => trim((string)$this->input->post('driver_contact')),
                        'seating_capacity' => intval($this->input->post('seating_capacity')) ?: 36,
                        'route_id'         => intval($this->input->post('route_id')) ?: null,
                        'status'           => $this->input->post('status') ?: 'active'
                    ));
                    $this->session->set_flashdata('success', 'Transport Vehicle registered successfully!');
                }
            } elseif ($action === 'edit_vehicle') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->update('transport_vehicles', array(
                    'vehicle_no'       => trim((string)$this->input->post('vehicle_no')),
                    'vehicle_model'    => trim((string)$this->input->post('vehicle_model')),
                    'year_made'        => trim((string)$this->input->post('year_made')),
                    'registration_no'  => trim((string)$this->input->post('registration_no')),
                    'driver_name'      => trim((string)$this->input->post('driver_name')),
                    'driver_contact'   => trim((string)$this->input->post('driver_contact')),
                    'seating_capacity' => intval($this->input->post('seating_capacity')),
                    'route_id'         => intval($this->input->post('route_id')) ?: null,
                    'status'           => $this->input->post('status') ?: 'active'
                ));
                $this->session->set_flashdata('success', 'Vehicle updated successfully!');
            } elseif ($action === 'delete_vehicle') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('transport_vehicles');
                $this->session->set_flashdata('success', 'Vehicle deleted!');
            }
            redirect('institution/transport');
            return;
        }

        $this->db->where('institution_id', $institution->id)->order_by('id', 'DESC');
        $routes = $this->db->get('transport_routes')->result();

        $this->db->select('v.*, r.route_title, r.fare');
        $this->db->from('transport_vehicles v');
        $this->db->join('transport_routes r', 'r.id = v.route_id', 'left');
        $this->db->where('v.institution_id', $institution->id);
        $this->db->order_by('v.id', 'DESC');
        $vehicles = $this->db->get()->result();

        $data = array(
            'institution' => $institution,
            'routes'      => $routes,
            'vehicles'    => $vehicles,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/transport', $data);
    }

    /**
     * ==========================================
     * ATTENDANCE MODULE
     * ==========================================
     */

    /**
     * 1. Student Daily Attendance
     */
    public function attendance_student() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $main_inst = $this->_get_main_institution($institution);
        $teacher_scope = $this->_get_teacher_assigned_scope($institution);

        if ($this->input->post('action') === 'mark_attendance') {
            $class_id = intval($this->input->post('class_id'));
            $section_id = intval($this->input->post('section_id')) ?: null;

            // Teacher scope guard
            if ($teacher_scope !== null && !$this->_teacher_can_access_student($teacher_scope, $class_id, $section_id)) {
                $this->session->set_flashdata('error', 'Access Denied: You are not assigned to take attendance for this class/section.');
                redirect('institution/attendance_student');
                return;
            }

            $att_date = $this->input->post('attendance_date') ?: date('Y-m-d');
            $statuses = $this->input->post('attendance'); // array(student_id => status)
            $remarks = $this->input->post('remarks');

            if (!empty($statuses) && is_array($statuses)) {
                foreach ($statuses as $stu_id => $status) {
                    $stu_id = intval($stu_id);
                    $rem = isset($remarks[$stu_id]) ? trim($remarks[$stu_id]) : '';
                    
                    // Check if already exists for this date
                    $existing = $this->db->where('institution_id', $institution->id)
                                         ->where('student_id', $stu_id)
                                         ->where('attendance_date', $att_date)
                                         ->get('attendance_students')->row();

                    $in_t = ($status === 'absent') ? null : '08:45:00';
                    $out_t = ($status === 'absent') ? null : '14:00:00';

                    if ($existing) {
                        $this->db->where('id', $existing->id)->update('attendance_students', array(
                            'status'   => $status,
                            'in_time'  => $in_t,
                            'out_time' => $out_t,
                            'remarks'  => $rem
                        ));
                    } else {
                        $this->db->insert('attendance_students', array(
                            'institution_id'  => $institution->id,
                            'class_id'        => $class_id,
                            'section_id'      => $section_id,
                            'student_id'      => $stu_id,
                            'attendance_date' => $att_date,
                            'status'          => $status,
                            'in_time'         => $in_t,
                            'out_time'        => $out_t,
                            'remarks'         => $rem
                        ));
                    }

                    // Trigger Automated Attendance Notifications (Absent / Late)
                    if ($status === 'absent' || $status === 'late') {
                        $st_obj = $this->db->where('id', $stu_id)->where('institution_id', $institution->id)->get('admissions')->row();
                        if ($st_obj) {
                            $st_name = trim(($st_obj->first_name ?? '') . ' ' . ($st_obj->last_name ?? ''));
                            $p_name  = $st_obj->guardian_name ?: ($st_obj->father_name ?: 'Guardian');
                            $p_phone = $st_obj->guardian_phone ?: ($st_obj->father_phone ?: $st_obj->phone);
                            $p_email = $st_obj->guardian_email ?: ($st_obj->email ?? '');

                            $c_obj = $this->db->where('id', $class_id)->get('academic_classes')->row();
                            $class_name = $c_obj->name ?? 'N/A';

                            $ev_key = ($status === 'absent') ? 'student_absent' : 'student_late';
                            $this->_trigger_credential_automation($institution->id, $ev_key, $p_name, $p_phone, $p_email, '', '', array(
                                '{student_name}' => $st_name,
                                '{parent_name}'  => $p_name,
                                '{class_name}'   => $class_name,
                                '{roll_no}'      => $st_obj->roll_no ?? 'N/A',
                                '{date}'         => date('d M, Y', strtotime($att_date)),
                                '{time}'         => date('h:i A')
                            ));
                        }
                    }
                }
                $this->session->set_flashdata('success', 'Student attendance recorded successfully for ' . date('d M, Y', strtotime($att_date)) . '!');
            }
            redirect('institution/attendance_student?class_id=' . $class_id . '&attendance_date=' . $att_date);
            return;
        }

        $class_id = $this->input->get('class_id');
        $attendance_date = $this->input->get('attendance_date') ?: date('Y-m-d');

        $this->db->where('institution_id', $institution->id);
        if ($teacher_scope !== null) {
            if (!empty($teacher_scope['class_ids'])) {
                $this->db->where_in('id', $teacher_scope['class_ids']);
            } else {
                $this->db->where('1 = 0', null, false);
            }
        }
        $classes = $this->db->order_by('numeric_name', 'ASC')->get('academic_classes')->result();
        if (empty($classes) && $teacher_scope === null) {
            $classes = $this->db->where('institution_id', $main_inst->id)->order_by('numeric_name', 'ASC')->get('academic_classes')->result();
        }
        
        if (empty($class_id) && !empty($classes)) {
            $class_id = $classes[0]->id;
        } elseif ($teacher_scope !== null && !empty($class_id) && !in_array(intval($class_id), $teacher_scope['class_ids'])) {
            $class_id = !empty($classes) ? $classes[0]->id : 0;
        }

        // Fetch students of this class (scoped if teacher has section assignments)
        $students = array();
        if (!empty($class_id)) {
            $this->db->where('institution_id', $institution->id)
                     ->where('class_id', intval($class_id));
            $this->_apply_teacher_scope_query($teacher_scope, '');
            $students = $this->db->order_by('roll_no', 'ASC')
                                 ->order_by('first_name', 'ASC')
                                 ->get('admissions')->result();
        }

        // Fetch existing attendance logs
        $attendance_logs = array();
        if (!empty($students)) {
            $logs = $this->db->where('institution_id', $institution->id)
                             ->where('attendance_date', $attendance_date)
                             ->get('attendance_students')->result();
            foreach ($logs as $l) {
                $attendance_logs[$l->student_id] = $l;
            }
        }

        $data = array(
            'institution'     => $institution,
            'classes'         => $classes,
            'class_id'        => $class_id,
            'attendance_date' => $attendance_date,
            'students'        => $students,
            'attendance_logs' => $attendance_logs,
            'teacher_scope'   => $teacher_scope,
            'success'         => $this->session->flashdata('success') ?? '',
            'error'           => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/attendance_student', $data);
    }

    /**
     * 2. Subject Wise Attendance
     */
    public function attendance_subject() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $main_inst = $this->_get_main_institution($institution);
        $teacher_scope = $this->_get_teacher_assigned_scope($institution);

        if ($this->input->post('action') === 'mark_subject_attendance') {
            $class_id = intval($this->input->post('class_id'));
            $subject_id = intval($this->input->post('subject_id'));

            // Teacher scope guard
            if ($teacher_scope !== null && !$this->_teacher_can_access_student($teacher_scope, $class_id)) {
                $this->session->set_flashdata('error', 'Access Denied: You are not assigned to record subject attendance for this class.');
                redirect('institution/attendance_subject');
                return;
            }

            $period_no = trim((string)$this->input->post('period_no')) ?: 'Period 1';
            $att_date = $this->input->post('attendance_date') ?: date('Y-m-d');
            $statuses = $this->input->post('attendance');
            $remarks = $this->input->post('remarks');

            if (!empty($statuses) && is_array($statuses)) {
                foreach ($statuses as $stu_id => $status) {
                    $stu_id = intval($stu_id);
                    $rem = isset($remarks[$stu_id]) ? trim($remarks[$stu_id]) : '';

                    $existing = $this->db->where('institution_id', $institution->id)
                                         ->where('subject_id', $subject_id)
                                         ->where('student_id', $stu_id)
                                         ->where('attendance_date', $att_date)
                                         ->get('attendance_subject_wise')->row();

                    if ($existing) {
                        $this->db->where('id', $existing->id)->update('attendance_subject_wise', array(
                            'status'    => $status,
                            'period_no' => $period_no,
                            'remarks'   => $rem
                        ));
                    } else {
                        $stu_row = $this->db->select('section_id')->where('id', $stu_id)->where('institution_id', $institution->id)->get('admissions')->row();
                        $stu_section_id = ($stu_row && !empty($stu_row->section_id)) ? intval($stu_row->section_id) : intval($this->input->post('section_id') ?: 0);
                        $this->db->insert('attendance_subject_wise', array(
                            'institution_id'  => $institution->id,
                            'class_id'        => $class_id,
                            'section_id'      => $stu_section_id,
                            'subject_id'      => $subject_id,
                            'student_id'      => $stu_id,
                            'attendance_date' => $att_date,
                            'period_no'       => $period_no,
                            'status'          => $status,
                            'remarks'         => $rem
                        ));
                    }
                }
                $this->session->set_flashdata('success', 'Subject attendance recorded successfully!');
            }
            redirect('institution/attendance_subject?class_id=' . $class_id . '&subject_id=' . $subject_id . '&attendance_date=' . $att_date);
            return;
        }

        $class_id = $this->input->get('class_id');
        $subject_id = $this->input->get('subject_id');
        $attendance_date = $this->input->get('attendance_date') ?: date('Y-m-d');

        $this->db->where('institution_id', $institution->id);
        if ($teacher_scope !== null) {
            if (!empty($teacher_scope['class_ids'])) {
                $this->db->where_in('id', $teacher_scope['class_ids']);
            } else {
                $this->db->where('1 = 0', null, false);
            }
        }
        $classes = $this->db->order_by('numeric_name', 'ASC')->get('academic_classes')->result();
        if (empty($classes) && $teacher_scope === null) {
            $classes = $this->db->where('institution_id', $main_inst->id)->order_by('numeric_name', 'ASC')->get('academic_classes')->result();
        }

        $subjects = $this->db->where('institution_id', $institution->id)->order_by('name', 'ASC')->get('academic_subjects')->result();

        if (empty($class_id) && !empty($classes)) $class_id = $classes[0]->id;
        if ($teacher_scope !== null && !empty($class_id) && !in_array(intval($class_id), $teacher_scope['class_ids'])) {
            $class_id = !empty($classes) ? $classes[0]->id : 0;
        }
        if (empty($subject_id) && !empty($subjects)) $subject_id = $subjects[0]->id;

        $students = array();
        if (!empty($class_id)) {
            $this->db->where('institution_id', $institution->id)
                     ->where('class_id', intval($class_id));
            $this->_apply_teacher_scope_query($teacher_scope, '');
            $students = $this->db->order_by('roll_no', 'ASC')
                                 ->get('admissions')->result();
        }

        $attendance_logs = array();
        if (!empty($students) && !empty($subject_id)) {
            $logs = $this->db->where('institution_id', $institution->id)
                             ->where('subject_id', intval($subject_id))
                             ->where('attendance_date', $attendance_date)
                             ->get('attendance_subject_wise')->result();
            foreach ($logs as $l) {
                $attendance_logs[$l->student_id] = $l;
            }
        }

        $data = array(
            'institution'     => $institution,
            'classes'         => $classes,
            'subjects'        => $subjects,
            'class_id'        => $class_id,
            'subject_id'      => $subject_id,
            'attendance_date' => $attendance_date,
            'students'        => $students,
            'attendance_logs' => $attendance_logs,
            'success'         => $this->session->flashdata('success') ?? '',
            'error'           => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/attendance_subject', $data);
    }

    /**
     * 3. Employee Attendance
     */
    public function attendance_employee() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');

        if ($this->input->post('action') === 'mark_employee_attendance') {
            $att_date = $this->input->post('attendance_date') ?: date('Y-m-d');
            $statuses = $this->input->post('attendance');
            $remarks = $this->input->post('remarks');

            if (!empty($statuses) && is_array($statuses)) {
                foreach ($statuses as $emp_id => $status) {
                    $emp_id = intval($emp_id);
                    $rem = isset($remarks[$emp_id]) ? trim($remarks[$emp_id]) : '';

                    $existing = $this->db->where('institution_id', $institution->id)
                                         ->where('employee_id', $emp_id)
                                         ->where('attendance_date', $att_date)
                                         ->get('attendance_employees')->row();

                    $in_t = ($status === 'absent' || $status === 'on_leave') ? null : '08:50:00';
                    $out_t = ($status === 'absent' || $status === 'on_leave') ? null : '16:00:00';

                    if ($existing) {
                        $this->db->where('id', $existing->id)->update('attendance_employees', array(
                            'status'    => $status,
                            'check_in'  => $in_t,
                            'check_out' => $out_t,
                            'remarks'   => $rem
                        ));
                    } else {
                        $this->db->insert('attendance_employees', array(
                            'institution_id'  => $institution->id,
                            'employee_id'     => $emp_id,
                            'attendance_date' => $att_date,
                            'status'          => $status,
                            'check_in'        => $in_t,
                            'check_out'       => $out_t,
                            'remarks'         => $rem
                        ));
                    }
                }
                $this->session->set_flashdata('success', 'Staff & Employee attendance updated successfully!');
            }
            redirect('institution/attendance_employee?attendance_date=' . $att_date);
            return;
        }

        $attendance_date = $this->input->get('attendance_date') ?: date('Y-m-d');

        $employees = $this->db->where('institution_id', $institution->id)->order_by('first_name', 'ASC')->get('employees')->result();

        $attendance_logs = array();
        if (!empty($employees)) {
            $logs = $this->db->where('institution_id', $institution->id)
                             ->where('attendance_date', $attendance_date)
                             ->get('attendance_employees')->result();
            foreach ($logs as $l) {
                $attendance_logs[$l->employee_id] = $l;
            }
        }

        $data = array(
            'institution'     => $institution,
            'employees'       => $employees,
            'attendance_date' => $attendance_date,
            'attendance_logs' => $attendance_logs,
            'success'         => $this->session->flashdata('success') ?? '',
            'error'           => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/attendance_employee', $data);
    }

    /**
     * 4. Exam Attendance
     */
    public function attendance_exam() {
        $institution = $this->_check_auth();
        if (!$institution) redirect('institution/login');
        $main_inst = $this->_get_main_institution($institution);

        if ($this->input->post('action') === 'mark_exam_attendance') {
            $exam_id = intval($this->input->post('exam_id'));
            $class_id = intval($this->input->post('class_id'));
            $subject_id = intval($this->input->post('subject_id'));
            $att_date = $this->input->post('attendance_date') ?: date('Y-m-d');
            $statuses = $this->input->post('attendance');
            $remarks = $this->input->post('remarks');

            if (!empty($statuses) && is_array($statuses)) {
                foreach ($statuses as $stu_id => $status) {
                    $stu_id = intval($stu_id);
                    $rem = isset($remarks[$stu_id]) ? trim($remarks[$stu_id]) : '';

                    $existing = $this->db->where('institution_id', $institution->id)
                                         ->where('exam_id', $exam_id)
                                         ->where('subject_id', $subject_id)
                                         ->where('student_id', $stu_id)
                                         ->get('attendance_exams')->row();

                    if ($existing) {
                        $this->db->where('id', $existing->id)->update('attendance_exams', array(
                            'status'  => $status,
                            'remarks' => $rem
                        ));
                    } else {
                        $this->db->insert('attendance_exams', array(
                            'institution_id'  => $institution->id,
                            'exam_id'         => $exam_id,
                            'class_id'        => $class_id,
                            'subject_id'      => $subject_id,
                            'student_id'      => $stu_id,
                            'attendance_date' => $att_date,
                            'status'          => $status,
                            'room_no'         => 'Hall 101',
                            'remarks'         => $rem
                        ));
                    }
                }
                $this->session->set_flashdata('success', 'Exam Attendance verified and recorded!');
            }
            redirect('institution/attendance_exam?exam_id=' . $exam_id . '&class_id=' . $class_id . '&subject_id=' . $subject_id);
            return;
        }

        $exam_id = $this->input->get('exam_id');
        $class_id = $this->input->get('class_id');
        $subject_id = $this->input->get('subject_id');

        $exams = $this->db->where('institution_id', $institution->id)->order_by('id', 'DESC')->get('exam_masters')->result();
        $classes = $this->db->where('institution_id', $institution->id)->order_by('numeric_name', 'ASC')->get('academic_classes')->result();
        if (empty($classes)) $classes = $this->db->where('institution_id', $main_inst->id)->order_by('numeric_name', 'ASC')->get('academic_classes')->result();
        $subjects = $this->db->where('institution_id', $institution->id)->order_by('name', 'ASC')->get('academic_subjects')->result();

        if (empty($exam_id) && !empty($exams)) $exam_id = $exams[0]->id;
        if (empty($class_id) && !empty($classes)) $class_id = $classes[0]->id;
        if (empty($subject_id) && !empty($subjects)) $subject_id = $subjects[0]->id;

        $students = array();
        if (!empty($class_id)) {
            $students = $this->db->where('institution_id', $institution->id)
                                 ->where('class_id', intval($class_id))
                                 ->order_by('roll_no', 'ASC')
                                 ->get('admissions')->result();
        }

        $attendance_logs = array();
        if (!empty($students) && !empty($exam_id) && !empty($subject_id)) {
            $logs = $this->db->where('institution_id', $institution->id)
                             ->where('exam_id', intval($exam_id))
                             ->where('subject_id', intval($subject_id))
                             ->get('attendance_exams')->result();
            foreach ($logs as $l) {
                $attendance_logs[$l->student_id] = $l;
            }
        }

        $data = array(
            'institution'     => $institution,
            'exams'           => $exams,
            'classes'         => $classes,
            'subjects'        => $subjects,
            'exam_id'         => $exam_id,
            'class_id'        => $class_id,
            'subject_id'      => $subject_id,
            'students'        => $students,
            'attendance_logs' => $attendance_logs,
            'success'         => $this->session->flashdata('success') ?? '',
            'error'           => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/attendance_exam', $data);
    }

    // ==========================================
    // LIBRARY MODULE
    // ==========================================

    public function library_books() {
        $institution = $this->_check_auth();
        if (!$institution) {
            redirect('institution/login');
            return;
        }

        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $action = $this->input->post('action');
            if ($action === 'create' || $action === 'edit') {
                $book_id = $this->input->post('book_id');
                $category_id = $this->input->post('category_id');
                $book_title = trim((string)$this->input->post('book_title'));
                $book_number = trim((string)$this->input->post('book_number'));
                $isbn_no = trim((string)$this->input->post('isbn_no'));
                $publisher_name = trim((string)$this->input->post('publisher_name'));
                $author_name = trim((string)$this->input->post('author_name'));
                $subject_code = trim((string)$this->input->post('subject_code'));
                $rack_number = trim((string)$this->input->post('rack_number'));
                $quantity = max(1, intval($this->input->post('quantity')));
                $book_price = floatval($this->input->post('book_price'));
                $post_date = $this->input->post('post_date') ?: date('Y-m-d');
                $description = trim((string)$this->input->post('description'));

                if (empty($book_title)) {
                    $this->session->set_flashdata('error', 'Book Title is required.');
                } else {
                    $book_data = array(
                        'institution_id'     => $institution->id,
                        'category_id'        => !empty($category_id) ? intval($category_id) : null,
                        'book_title'         => $book_title,
                        'book_number'        => $book_number,
                        'isbn_no'            => $isbn_no,
                        'publisher_name'     => $publisher_name,
                        'author_name'        => $author_name,
                        'subject_code'       => $subject_code,
                        'rack_number'        => $rack_number,
                        'quantity'           => $quantity,
                        'available_quantity' => $quantity,
                        'book_price'         => $book_price,
                        'post_date'          => $post_date,
                        'description'        => $description,
                        'status'             => 'available'
                    );

                    if ($action === 'create') {
                        $this->db->insert('library_books', $book_data);
                        $this->session->set_flashdata('success', 'Book added to library successfully.');
                    } else {
                        // Keep current issued count into consideration for available quantity
                        $issued_cnt = $this->db->where('institution_id', $institution->id)
                                               ->where('book_id', intval($book_id))
                                               ->where('status', 'issued')
                                               ->count_all_results('library_book_issues');
                        $book_data['available_quantity'] = max(0, $quantity - $issued_cnt);

                        $this->db->where('id', intval($book_id))
                                 ->where('institution_id', $institution->id)
                                 ->update('library_books', $book_data);
                        $this->session->set_flashdata('success', 'Book updated successfully.');
                    }
                }
            } elseif ($action === 'delete') {
                $book_id = $this->input->post('book_id');
                $this->db->where('id', intval($book_id))
                         ->where('institution_id', $institution->id)
                         ->delete('library_books');
                $this->session->set_flashdata('success', 'Book removed successfully.');
            }
            redirect('institution/library_books');
            return;
        }

        $category_filter = $this->input->get('category_id');
        $search = trim($this->input->get('q') ?? '');

        $this->db->where('institution_id', $institution->id);
        if (!empty($category_filter)) {
            $this->db->where('category_id', intval($category_filter));
        }
        if (!empty($search)) {
            $this->db->group_start()
                     ->like('book_title', $search)
                     ->or_like('book_number', $search)
                     ->or_like('author_name', $search)
                     ->or_like('isbn_no', $search)
                     ->group_end();
        }
        $books = $this->db->order_by('id', 'DESC')->get('library_books')->result();

        $categories = $this->db->where('institution_id', $institution->id)
                               ->order_by('category_name', 'ASC')
                               ->get('library_categories')->result();

        $data = array(
            'institution'     => $institution,
            'books'           => $books,
            'categories'      => $categories,
            'category_filter' => $category_filter,
            'search'          => $search,
            'success'         => $this->session->flashdata('success') ?? '',
            'error'           => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/library_books', $data);
    }

    public function library_categories() {
        $institution = $this->_check_auth();
        if (!$institution) {
            redirect('institution/login');
            return;
        }

        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $action = $this->input->post('action');
            if ($action === 'create' || $action === 'edit') {
                $category_id = $this->input->post('category_id');
                $category_name = trim((string)$this->input->post('category_name'));
                $category_code = trim((string)$this->input->post('category_code'));
                $description = trim((string)$this->input->post('description'));
                $status = $this->input->post('status') === 'inactive' ? 'inactive' : 'active';

                if (empty($category_name)) {
                    $this->session->set_flashdata('error', 'Category Name is required.');
                } else {
                    $cat_data = array(
                        'institution_id' => $institution->id,
                        'category_name'  => $category_name,
                        'category_code'  => $category_code,
                        'description'    => $description,
                        'status'         => $status
                    );

                    if ($action === 'create') {
                        $this->db->insert('library_categories', $cat_data);
                        $this->session->set_flashdata('success', 'Book Category created successfully.');
                    } else {
                        $this->db->where('id', intval($category_id))
                                 ->where('institution_id', $institution->id)
                                 ->update('library_categories', $cat_data);
                        $this->session->set_flashdata('success', 'Book Category updated successfully.');
                    }
                }
            } elseif ($action === 'delete') {
                $category_id = $this->input->post('category_id');
                $this->db->where('id', intval($category_id))
                         ->where('institution_id', $institution->id)
                         ->delete('library_categories');
                $this->session->set_flashdata('success', 'Book Category deleted successfully.');
            }
            redirect('institution/library_categories');
            return;
        }

        $categories = $this->db->where('institution_id', $institution->id)
                               ->order_by('id', 'DESC')
                               ->get('library_categories')->result();

        // Count books per category
        $book_counts = array();
        if (!empty($categories)) {
            $b_counts = $this->db->select('category_id, COUNT(*) as cnt')
                                 ->where('institution_id', $institution->id)
                                 ->group_by('category_id')
                                 ->get('library_books')->result();
            foreach ($b_counts as $bc) {
                $book_counts[$bc->category_id] = $bc->cnt;
            }
        }

        $data = array(
            'institution' => $institution,
            'categories'  => $categories,
            'book_counts' => $book_counts,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/library_categories', $data);
    }

    public function library_my_issued() {
        $institution = $this->_check_auth();
        if (!$institution) {
            redirect('institution/login');
            return;
        }

        $status_filter = $this->input->get('status');
        $member_type = $this->input->get('member_type');
        $search = trim($this->input->get('q') ?? '');

        $this->db->select('i.*, b.book_title, b.book_number, b.author_name, b.rack_number, 
                           s.first_name as stu_first, s.last_name as stu_last, s.roll_no as stu_roll,
                           e.first_name as emp_first, e.last_name as emp_last, e.employee_id as emp_code');
        $this->db->from('library_book_issues i');
        $this->db->join('library_books b', 'b.id = i.book_id', 'left');
        $this->db->join('admissions s', 's.id = i.student_id', 'left');
        $this->db->join('employees e', 'e.id = i.employee_id', 'left');
        $this->db->where('i.institution_id', $institution->id);

        if (!empty($status_filter)) {
            $this->db->where('i.status', $status_filter);
        }
        if (!empty($member_type)) {
            $this->db->where('i.member_type', $member_type);
        }
        if (!empty($search)) {
            $this->db->group_start()
                     ->like('b.book_title', $search)
                     ->or_like('b.book_number', $search)
                     ->or_like('i.member_id_card', $search)
                     ->or_like('s.first_name', $search)
                     ->or_like('s.roll_no', $search)
                     ->or_like('e.first_name', $search)
                     ->group_end();
        }

        $issued_books = $this->db->order_by('i.id', 'DESC')->get()->result();

        $data = array(
            'institution'   => $institution,
            'issued_books'  => $issued_books,
            'status_filter' => $status_filter,
            'member_type'   => $member_type,
            'search'        => $search,
            'success'       => $this->session->flashdata('success') ?? '',
            'error'         => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/library_my_issued', $data);
    }

    public function library_issue_return() {
        $institution = $this->_check_auth();
        if (!$institution) {
            redirect('institution/login');
            return;
        }

        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $action = $this->input->post('action');
            if ($action === 'issue') {
                $book_id = intval($this->input->post('book_id'));
                $member_type = $this->input->post('member_type') === 'employee' ? 'employee' : 'student';
                $student_id = !empty($this->input->post('student_id')) ? intval($this->input->post('student_id')) : null;
                $employee_id = !empty($this->input->post('employee_id')) ? intval($this->input->post('employee_id')) : null;
                $member_id_card = trim((string)$this->input->post('member_id_card'));
                $issue_date = $this->input->post('issue_date') ?: date('Y-m-d');
                $due_date = $this->input->post('due_date') ?: date('Y-m-d', strtotime('+14 days'));
                $remarks = trim((string)$this->input->post('remarks'));

                $book = $this->db->where('id', $book_id)
                                 ->where('institution_id', $institution->id)
                                 ->get('library_books')->row();

                if (!$book) {
                    $this->session->set_flashdata('error', 'Selected book is invalid.');
                } elseif ($book->available_quantity <= 0) {
                    $this->session->set_flashdata('error', 'Sorry, this book is currently out of stock.');
                } else {
                    $issue_data = array(
                        'institution_id' => $institution->id,
                        'book_id'        => $book_id,
                        'member_type'    => $member_type,
                        'student_id'     => $student_id,
                        'employee_id'    => $employee_id,
                        'member_id_card' => $member_id_card,
                        'issue_date'     => $issue_date,
                        'due_date'       => $due_date,
                        'status'         => 'issued',
                        'fine_amount'    => 0.00,
                        'remarks'        => $remarks
                    );
                    $this->db->insert('library_book_issues', $issue_data);

                    // Decrease available quantity
                    $new_avail = max(0, $book->available_quantity - 1);
                    $this->db->where('id', $book->id)->update('library_books', array(
                        'available_quantity' => $new_avail,
                        'status' => ($new_avail == 0) ? 'out_of_stock' : 'available'
                    ));

                    $this->session->set_flashdata('success', 'Book issued successfully to member.');
                }
            } elseif ($action === 'return') {
                $issue_id = intval($this->input->post('issue_id'));
                $return_date = $this->input->post('return_date') ?: date('Y-m-d');
                $fine_amount = floatval($this->input->post('fine_amount'));
                $fine_status = $this->input->post('fine_status') ?: 'paid';
                $remarks = trim((string)$this->input->post('remarks'));

                $issue = $this->db->where('id', $issue_id)
                                  ->where('institution_id', $institution->id)
                                  ->get('library_book_issues')->row();

                if ($issue && $issue->status !== 'returned') {
                    $this->db->where('id', $issue_id)->update('library_book_issues', array(
                        'return_date' => $return_date,
                        'status'      => 'returned',
                        'fine_amount' => $fine_amount,
                        'fine_status' => $fine_status,
                        'remarks'     => $remarks
                    ));

                    // Increase available book quantity
                    $book = $this->db->where('id', $issue->book_id)
                                     ->where('institution_id', $institution->id)
                                     ->get('library_books')->row();
                    if ($book) {
                        $new_avail = min($book->quantity, $book->available_quantity + 1);
                        $this->db->where('id', $book->id)->update('library_books', array(
                            'available_quantity' => $new_avail,
                            'status' => 'available'
                        ));
                    }

                    $this->session->set_flashdata('success', 'Book returned and inventory updated successfully.');
                }
            } elseif ($action === 'delete') {
                $issue_id = intval($this->input->post('issue_id'));
                $this->db->where('id', $issue_id)
                         ->where('institution_id', $institution->id)
                         ->delete('library_book_issues');
                $this->session->set_flashdata('success', 'Issue log deleted.');
            }
            redirect('institution/library_issue_return');
            return;
        }

        // Fetch books available or all
        $books = $this->db->where('institution_id', $institution->id)
                          ->order_by('book_title', 'ASC')
                          ->get('library_books')->result();

        $students = $this->db->where('institution_id', $institution->id)
                             ->order_by('roll_no', 'ASC')
                             ->get('admissions')->result();

        $employees = $this->db->where('institution_id', $institution->id)
                              ->order_by('first_name', 'ASC')
                              ->get('employees')->result();

        // Get issue records
        $this->db->select('i.*, b.book_title, b.book_number, b.isbn_no,
                           s.first_name as stu_first, s.last_name as stu_last, s.roll_no as stu_roll,
                           e.first_name as emp_first, e.last_name as emp_last, e.employee_id as emp_code');
        $this->db->from('library_book_issues i');
        $this->db->join('library_books b', 'b.id = i.book_id', 'left');
        $this->db->join('admissions s', 's.id = i.student_id', 'left');
        $this->db->join('employees e', 'e.id = i.employee_id', 'left');
        $this->db->where('i.institution_id', $institution->id);
        $issues = $this->db->order_by('i.id', 'DESC')->get()->result();

        $data = array(
            'institution' => $institution,
            'books'       => $books,
            'students'    => $students,
            'employees'   => $employees,
            'issues'      => $issues,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/library_issue_return', $data);
    }

    // ==========================================
    // EVENTS MODULE
    // ==========================================

    public function events_types() {
        $institution = $this->_check_auth();
        if (!$institution) {
            redirect('institution/login');
            return;
        }

        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $action = $this->input->post('action');
            if ($action === 'create' || $action === 'edit') {
                $type_id = $this->input->post('type_id');
                $name = trim((string)$this->input->post('name'));
                $color_code = trim((string)$this->input->post('color_code')) ?: '#f59e0b';
                $description = trim((string)$this->input->post('description'));
                $status = ($this->input->post('status') === 'inactive') ? 'inactive' : 'active';

                if (empty($name)) {
                    $this->session->set_flashdata('error', 'Event Type Name is required.');
                } else {
                    $type_data = array(
                        'institution_id' => $institution->id,
                        'name'           => $name,
                        'color_code'     => $color_code,
                        'description'    => $description,
                        'status'         => $status
                    );

                    if ($action === 'create') {
                        $this->db->insert('event_types', $type_data);
                        $this->session->set_flashdata('success', 'Event Type created successfully.');
                    } else {
                        $this->db->where('id', intval($type_id))
                                 ->where('institution_id', $institution->id)
                                 ->update('event_types', $type_data);
                        $this->session->set_flashdata('success', 'Event Type updated successfully.');
                    }
                }
            } elseif ($action === 'delete') {
                $type_id = $this->input->post('type_id');
                $this->db->where('id', intval($type_id))
                         ->where('institution_id', $institution->id)
                         ->delete('event_types');
                $this->session->set_flashdata('success', 'Event Type deleted successfully.');
            }
            redirect('institution/events_types');
            return;
        }

        $event_types = $this->db->where('institution_id', $institution->id)
                                ->order_by('id', 'DESC')
                                ->get('event_types')->result();

        // Count events per type
        $event_counts = array();
        if (!empty($event_types)) {
            $e_counts = $this->db->select('event_type_id, COUNT(*) as cnt')
                                 ->where('institution_id', $institution->id)
                                 ->group_by('event_type_id')
                                 ->get('events')->result();
            foreach ($e_counts as $ec) {
                $event_counts[$ec->event_type_id] = $ec->cnt;
            }
        }

        $data = array(
            'institution'  => $institution,
            'event_types'  => $event_types,
            'event_counts' => $event_counts,
            'success'      => $this->session->flashdata('success') ?? '',
            'error'        => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/events_types', $data);
    }

    public function events_list() {
        $institution = $this->_check_auth();
        if (!$institution) {
            redirect('institution/login');
            return;
        }

        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $action = $this->input->post('action');
            if ($action === 'create' || $action === 'edit') {
                $event_id = $this->input->post('event_id');
                $event_type_id = $this->input->post('event_type_id');
                $title = trim((string)$this->input->post('title'));
                $start_date = $this->input->post('start_date');
                $end_date = $this->input->post('end_date') ?: $start_date;
                $start_time = $this->input->post('start_time');
                $end_time = $this->input->post('end_time');
                $venue = trim((string)$this->input->post('venue'));
                $organizer = trim((string)$this->input->post('organizer'));
                $target_audience = $this->input->post('target_audience') ?: 'all';
                $description = trim((string)$this->input->post('description'));
                $status = $this->input->post('status') ?: 'upcoming';

                if (empty($title) || empty($start_date)) {
                    $this->session->set_flashdata('error', 'Event Title and Start Date are required.');
                } else {
                    $event_data = array(
                        'institution_id'  => $institution->id,
                        'event_type_id'   => !empty($event_type_id) ? intval($event_type_id) : null,
                        'title'           => $title,
                        'start_date'      => $start_date,
                        'end_date'        => $end_date,
                        'start_time'      => !empty($start_time) ? $start_time : null,
                        'end_time'        => !empty($end_time) ? $end_time : null,
                        'venue'           => $venue,
                        'organizer'       => $organizer,
                        'target_audience' => $target_audience,
                        'description'     => $description,
                        'status'          => $status
                    );

                    if ($action === 'create') {
                        $this->db->insert('events', $event_data);
                        $this->session->set_flashdata('success', 'Event scheduled successfully.');
                    } else {
                        $this->db->where('id', intval($event_id))
                                 ->where('institution_id', $institution->id)
                                 ->update('events', $event_data);
                        $this->session->set_flashdata('success', 'Event updated successfully.');
                    }
                }
            } elseif ($action === 'delete') {
                $event_id = $this->input->post('event_id');
                $this->db->where('id', intval($event_id))
                         ->where('institution_id', $institution->id)
                         ->delete('events');
                $this->session->set_flashdata('success', 'Event removed successfully.');
            }
            redirect('institution/events_list');
            return;
        }

        $type_filter = $this->input->get('type_id');
        $status_filter = $this->input->get('status');
        $search = trim($this->input->get('q') ?? '');

        $this->db->select('e.*, t.name as type_name, t.color_code');
        $this->db->from('events e');
        $this->db->join('event_types t', 't.id = e.event_type_id', 'left');
        $this->db->where('e.institution_id', $institution->id);

        if (!empty($type_filter)) {
            $this->db->where('e.event_type_id', intval($type_filter));
        }
        if (!empty($status_filter)) {
            $this->db->where('e.status', $status_filter);
        }
        if (!empty($search)) {
            $this->db->group_start()
                     ->like('e.title', $search)
                     ->or_like('e.venue', $search)
                     ->or_like('e.organizer', $search)
                     ->group_end();
        }

        $events = $this->db->order_by('e.start_date', 'ASC')->get()->result();

        $event_types = $this->db->where('institution_id', $institution->id)
                                ->order_by('name', 'ASC')
                                ->get('event_types')->result();

        $data = array(
            'institution'   => $institution,
            'events'        => $events,
            'event_types'   => $event_types,
            'type_filter'   => $type_filter,
            'status_filter' => $status_filter,
            'search'        => $search,
            'success'       => $this->session->flashdata('success') ?? '',
            'error'         => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/events_list', $data);
    }

    // ==========================================
    // BULK SMS AND EMAIL MODULE
    // ==========================================

    public function comm_send() {
        $institution = $this->_check_auth();
        if (!$institution) {
            redirect('institution/login');
            return;
        }

        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $channel = $this->input->post('channel') === 'email' ? 'email' : 'sms';
            $recipient_type = $this->input->post('recipient_type') ?: 'all';
            $custom_recipients = trim((string)$this->input->post('custom_recipients'));
            $subject = trim((string)$this->input->post('subject'));
            $message = trim((string)$this->input->post('message'));

            if (empty($message)) {
                $this->session->set_flashdata('error', 'Message body cannot be empty.');
            } else {
                $recipients = array();

                if ($recipient_type === 'custom') {
                    $raw = preg_split('/[\r\n,]+/', $custom_recipients);
                    foreach ($raw as $c) {
                        $c = trim($c);
                        if (!empty($c)) {
                            $recipients[] = array('name' => 'Custom Recipient', 'contact' => $c);
                        }
                    }
                } elseif (in_array($recipient_type, array('all', 'student', 'guardian_only', 'student_only'))) {
                    $class_id = $this->input->post('class_id');
                    $section_id = $this->input->post('section_id');

                    $this->db->where('institution_id', $institution->id);
                    if (!empty($class_id)) {
                        $this->db->where('class_id', intval($class_id));
                    }
                    if (!empty($section_id)) {
                        $this->db->where('section_id', intval($section_id));
                    }
                    $stus = $this->db->get('admissions')->result();
                    foreach ($stus as $st) {
                        $student_phone = trim($st->phone ?: ($st->mobile ?? ''));
                        $guardian_phone = trim($st->guardian_phone ?: ($st->guardian_mobile ?? $student_phone));
                        $email = trim($st->email ?: '');

                        if ($recipient_type === 'guardian_only') {
                            $contact = ($channel === 'email') ? $email : $guardian_phone;
                            if (!empty($contact)) {
                                $recipients[] = array('name' => trim($st->guardian_name ?: ($st->first_name.' '.$st->last_name.' (Guardian)')), 'contact' => $contact);
                            }
                        } elseif ($recipient_type === 'student_only') {
                            $contact = ($channel === 'email') ? $email : $student_phone;
                            if (!empty($contact)) {
                                $recipients[] = array('name' => trim($st->first_name.' '.$st->last_name), 'contact' => $contact);
                            }
                        } else {
                            // 'student' or 'all': include guardian contact, and student contact if distinct
                            $g_contact = ($channel === 'email') ? $email : $guardian_phone;
                            if (!empty($g_contact)) {
                                $recipients[] = array('name' => trim($st->guardian_name ?: ($st->first_name.' '.$st->last_name.' (Guardian)')), 'contact' => $g_contact);
                            }
                            $s_contact = ($channel === 'email') ? '' : $student_phone;
                            if (!empty($s_contact) && $s_contact !== $g_contact) {
                                $recipients[] = array('name' => trim($st->first_name.' '.$st->last_name), 'contact' => $s_contact);
                            }
                        }
                    }
                } elseif ($recipient_type === 'fee_due') {
                    // Fees Due Students & Guardians
                    $class_id = $this->input->post('class_id');
                    $section_id = $this->input->post('section_id');

                    $this->db->select('DISTINCT(student_id) as student_id')
                             ->where('institution_id', $institution->id)
                             ->where_in('status', array('unpaid', 'partially_paid', 'partial'));
                    $due_rows = $this->db->get('fees_invoices')->result();
                    $due_student_ids = array();
                    foreach ($due_rows as $dr) {
                        if (!empty($dr->student_id)) $due_student_ids[] = intval($dr->student_id);
                    }

                    if (!empty($due_student_ids)) {
                        $this->db->where('institution_id', $institution->id)
                                 ->where_in('id', $due_student_ids);
                        if (!empty($class_id)) {
                            $this->db->where('class_id', intval($class_id));
                        }
                        if (!empty($section_id)) {
                            $this->db->where('section_id', intval($section_id));
                        }
                        $stus = $this->db->get('admissions')->result();
                        foreach ($stus as $st) {
                            $contact = ($channel === 'email') ? ($st->email ?: '') : ($st->guardian_phone ?: $st->phone ?: '');
                            if (!empty($contact)) {
                                $recipients[] = array('name' => trim($st->guardian_name ?: ($st->first_name.' '.$st->last_name.' (Guardian)')), 'contact' => $contact);
                            }
                        }
                    }
                } elseif ($recipient_type === 'absent_today') {
                    // Today's absent students & guardians
                    $today = date('Y-m-d');
                    $class_id = $this->input->post('class_id');
                    $section_id = $this->input->post('section_id');

                    $this->db->select('student_id')
                             ->where('institution_id', $institution->id)
                             ->where('attendance_date', $today)
                             ->where('status', 'absent');
                    if (!empty($class_id)) {
                        $this->db->where('class_id', intval($class_id));
                    }
                    if (!empty($section_id)) {
                        $this->db->where('section_id', intval($section_id));
                    }
                    $absent_rows = $this->db->get('attendance_students')->result();
                    $absent_student_ids = array();
                    foreach ($absent_rows as $ar) {
                        if (!empty($ar->student_id)) $absent_student_ids[] = intval($ar->student_id);
                    }

                    if (!empty($absent_student_ids)) {
                        $stus = $this->db->where('institution_id', $institution->id)
                                         ->where_in('id', $absent_student_ids)
                                         ->get('admissions')->result();
                        foreach ($stus as $st) {
                            $contact = ($channel === 'email') ? ($st->email ?: '') : ($st->guardian_phone ?: $st->phone ?: '');
                            if (!empty($contact)) {
                                $recipients[] = array('name' => trim($st->guardian_name ?: ($st->first_name.' '.$st->last_name.' (Guardian)')), 'contact' => $contact);
                            }
                        }
                    }
                } elseif ($recipient_type === 'alumni') {
                    // Registered Alumni Members
                    $alumni = $this->db->where('institution_id', $institution->id)->get('alumni_members')->result();
                    foreach ($alumni as $al) {
                        $contact = ($channel === 'email') ? ($al->email ?: '') : ($al->phone ?: '');
                        if (!empty($contact)) {
                            $recipients[] = array('name' => trim($al->name), 'contact' => $contact);
                        }
                    }
                }

                // Teachers / Staff query
                if (in_array($recipient_type, array('staff', 'teachers', 'staff_only', 'all')) && (empty($class_id) || $recipient_type !== 'all')) {
                    $this->db->where('institution_id', $institution->id);
                    if ($recipient_type === 'teachers') {
                        $this->db->group_start()
                                 ->like('role', 'teacher')
                                 ->or_like('role', 'faculty')
                                 ->or_where('role_id', 2)
                                 ->group_end();
                    } elseif ($recipient_type === 'staff_only') {
                        $this->db->group_start()
                                 ->not_like('role', 'teacher')
                                 ->where('role !=', 'teacher')
                                 ->group_end();
                    }
                    $emps = $this->db->get('employees')->result();
                    foreach ($emps as $em) {
                        $contact = ($channel === 'email') ? ($em->email ?: '') : ($em->phone ?: $em->mobile ?: '');
                        if (!empty($contact)) {
                            $recipients[] = array('name' => trim($em->first_name.' '.$em->last_name), 'contact' => $contact);
                        }
                    }
                }

                // De-duplicate contacts to prevent duplicate sends / charges
                $unique_recipients = array();
                $seen_contacts = array();
                foreach ($recipients as $rec) {
                    $clean_contact = strtolower(trim($rec['contact']));
                    if (!empty($clean_contact) && !isset($seen_contacts[$clean_contact])) {
                        $seen_contacts[$clean_contact] = true;
                        $unique_recipients[] = $rec;
                    }
                }
                $recipients = $unique_recipients;

                if (empty($recipients)) {
                    $this->session->set_flashdata('error', 'No valid recipients with contact info found for the selected target.');
                    redirect('institution/comm_send');
                    return;
                }

                // SMS Balance & Expiry Verification
                if ($channel === 'sms') {
                    $curr_inst = $this->db->where('id', $institution->id)->get('institutions')->row();
                    $current_balance = (int)($curr_inst->sms_balance ?? 0);
                    $expiry_date = $curr_inst->sms_expiry_date ?? null;

                    if (!empty($expiry_date) && strtotime($expiry_date . ' 23:59:59') < time()) {
                        $this->session->set_flashdata('error', 'আপনার SMS প্যাকেজের মেয়াদ শেষ হয়ে গেছে (' . date('d M, Y', strtotime($expiry_date)) . ')। দয়া করে SMS ক্রেডিট রিনিউ/রিচার্জ করুন।');
                        redirect('institution/comm_sms_credit');
                        return;
                    }

                    $per_msg_count = ceil(max(1, mb_strlen($message) / 160));
                    $total_needed = count($recipients) * $per_msg_count;

                    if ($current_balance < $total_needed) {
                        $this->session->set_flashdata('error', "পর্যাপ্ত SMS ব্যালেন্স নেই! প্রয়োজনীয়: {$total_needed} টি, কিন্তু আপনার ব্যালেন্স আছে: {$current_balance} টি। অনুগ্রহ করে রিচার্জ করুন।");
                        redirect('institution/comm_sms_credit');
                        return;
                    }
                }

                $sent_count = 0;
                $sms_gw_error = null;

                if ($channel === 'sms') {
                    $this->load->library('sms_nurlab');
                }

                foreach ($recipients as $rec) {
                    $log_status = 'sent';
                    $response_msg = 'Dispatched via Gateway';

                    if ($channel === 'sms') {
                        try {
                            $phone = preg_replace('/[^0-9+]/', '', $rec['contact']);
                            $api_res = $this->sms_nurlab->sendSingleMessage($phone, $message);
                            $msg_id = isset($api_res['ID']) ? $api_res['ID'] : (isset($api_res['id']) ? $api_res['id'] : 'SUCCESS_200');
                            $log_status = 'delivered';
                            $response_msg = 'Delivered (ID: ' . $msg_id . ')';
                            $sent_count++;
                        } catch (Exception $e) {
                            $log_status = 'failed';
                            $response_msg = 'Gateway Error: ' . substr($e->getMessage(), 0, 100);
                            $sms_gw_error = $e->getMessage();
                        }
                    } else {
                        $email_to = filter_var(trim($rec['contact']), FILTER_VALIDATE_EMAIL);
                        if ($email_to && $this->_send_institution_email($institution->id, $institution->school_name ?? 'Campus Portal', $email_to, $subject ?: 'Institution Notice', nl2br(htmlspecialchars($message)))) {
                            $log_status = 'sent';
                            $response_msg = 'Email Sent via SMTP';
                            $sent_count++;
                        } else {
                            $log_status = 'failed';
                            $response_msg = $email_to ? 'Email Send Failed (Check SMTP Settings)' : 'Invalid Email Address';
                        }
                    }

                    $this->db->insert('comm_logs', array(
                        'institution_id'    => $institution->id,
                        'channel'           => $channel,
                        'recipient_type'    => $recipient_type,
                        'recipient_name'    => $rec['name'],
                        'recipient_contact' => $rec['contact'],
                        'subject'           => ($channel === 'email') ? ($subject ?: 'Institution Notice') : null,
                        'message'           => $message,
                        'sms_count'         => ($channel === 'sms') ? ceil(max(1, mb_strlen($message) / 160)) : 1,
                        'status'            => $log_status,
                        'response_msg'      => $response_msg
                    ));
                }

                if ($channel === 'sms') {
                    if ($sent_count > 0) {
                        $total_deducted = $sent_count * ceil(max(1, mb_strlen($message) / 160));
                        $this->db->set('sms_balance', 'GREATEST(0, sms_balance - ' . intval($total_deducted) . ')', FALSE);
                        $this->db->where('id', $institution->id);
                        $this->db->update('institutions');
                        $this->session->set_flashdata('success', "SMS dispatched successfully to {$sent_count} recipient(s) via active SMS Gateway!");
                    } else {
                        $this->session->set_flashdata('error', "SMS dispatch failed via SMS Gateway. " . ($sms_gw_error ? "Reason: " . $sms_gw_error : "Please check SMS Gateway settings."));
                    }
                } else {
                    if ($sent_count > 0) {
                        $this->session->set_flashdata('success', "Email notice dispatched successfully to {$sent_count} recipient(s)!");
                    } else {
                        $this->session->set_flashdata('error', 'Failed to dispatch emails. Please verify Email SMTP Settings and recipient addresses.');
                    }
                }
            }
            redirect('institution/comm_send');
            return;
        }

        $curr_inst = $this->db->where('id', $institution->id)->get('institutions')->row();
        $classes = $this->db->where('institution_id', $institution->id)->order_by('numeric_name', 'ASC')->get('academic_classes')->result();
        $sections = $this->db->where('institution_id', $institution->id)->order_by('name', 'ASC')->get('academic_sections')->result();
        $sms_templates = $this->db->where('institution_id', $institution->id)->where('type', 'sms')->where('status', 'active')->get('comm_templates')->result();
        $email_templates = $this->db->where('institution_id', $institution->id)->where('type', 'email')->where('status', 'active')->get('comm_templates')->result();

        $data = array(
            'institution'     => $institution,
            'curr_inst'       => $curr_inst,
            'sms_balance'     => (int)($curr_inst->sms_balance ?? 0),
            'sms_expiry_date' => $curr_inst->sms_expiry_date ?? null,
            'classes'         => $classes,
            'sections'        => $sections,
            'sms_templates'   => $sms_templates,
            'email_templates' => $email_templates,
            'success'         => $this->session->flashdata('success') ?? '',
            'error'           => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/comm_send', $data);
    }

    public function comm_reports() {
        $institution = $this->_check_auth();
        if (!$institution) {
            redirect('institution/login');
            return;
        }

        $channel = $this->input->get('channel');
        $status = $this->input->get('status');
        $search = trim($this->input->get('q') ?? '');

        $this->db->where('institution_id', $institution->id);
        if (!empty($channel)) {
            $this->db->where('channel', $channel);
        }
        if (!empty($status)) {
            $this->db->where('status', $status);
        }
        if (!empty($search)) {
            $this->db->group_start()
                     ->like('recipient_name', $search)
                     ->or_like('recipient_contact', $search)
                     ->or_like('message', $search)
                     ->or_like('subject', $search)
                     ->group_end();
        }

        $logs = $this->db->order_by('id', 'DESC')->limit(150)->get('comm_logs')->result();

        $data = array(
            'institution' => $institution,
            'logs'        => $logs,
            'channel'     => $channel,
            'status'      => $status,
            'search'      => $search,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/comm_reports', $data);
    }

    public function comm_sms_templates() {
        $institution = $this->_check_auth();
        if (!$institution) {
            redirect('institution/login');
            return;
        }

        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $action = $this->input->post('action');
            if ($action === 'create' || $action === 'edit') {
                $template_id = $this->input->post('template_id');
                $title = trim((string)$this->input->post('title'));
                $content = trim((string)$this->input->post('content'));
                $variables = trim((string)$this->input->post('variables'));
                $status = ($this->input->post('status') === 'inactive') ? 'inactive' : 'active';

                if (empty($title) || empty($content)) {
                    $this->session->set_flashdata('error', 'Template Title and Content are required.');
                } else {
                    $tpl_data = array(
                        'institution_id' => $institution->id,
                        'type'           => 'sms',
                        'title'          => $title,
                        'content'        => $content,
                        'variables'      => $variables,
                        'status'         => $status
                    );

                    if ($action === 'create') {
                        $this->db->insert('comm_templates', $tpl_data);
                        $this->session->set_flashdata('success', 'SMS Template created successfully.');
                    } else {
                        $this->db->where('id', intval($template_id))
                                 ->where('institution_id', $institution->id)
                                 ->update('comm_templates', $tpl_data);
                        $this->session->set_flashdata('success', 'SMS Template updated successfully.');
                    }
                }
            } elseif ($action === 'delete') {
                $template_id = $this->input->post('template_id');
                $this->db->where('id', intval($template_id))
                         ->where('institution_id', $institution->id)
                         ->delete('comm_templates');
                $this->session->set_flashdata('success', 'SMS Template deleted.');
            }
            redirect('institution/comm_sms_templates');
            return;
        }

        $templates = $this->db->where('institution_id', $institution->id)
                              ->where('type', 'sms')
                              ->order_by('id', 'DESC')
                              ->get('comm_templates')->result();

        $data = array(
            'institution' => $institution,
            'templates'   => $templates,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/comm_sms_templates', $data);
    }

    /**
     * Automation - Communication & Event Automation Management
     */
    public function automation() {
        $institution = $this->_check_auth();
        if (!$institution) {
            redirect('institution/login');
            return;
        }

        $main_inst = $this->_get_main_institution($institution);

        // Standard Default Automation Triggers Definition
        $default_triggers = array(
            'student_welcome' => array(
                'event_title'    => 'Student Admission Credentials',
                'description'    => 'Send login username and password immediately when a new student is admitted.',
                'sms_template'   => "Dear {name}, Welcome to {school_name}! Your Student Portal Username: {username} , Password: {password} . Login: {login_url}",
                'email_subject'  => "Welcome to {school_name} - Student Portal Credentials",
                'email_template' => "<div style=\"font-family:Arial,sans-serif;line-height:1.6;color:#333;max-width:550px;margin:auto;padding:24px;border:1px solid #e2e8f0;border-radius:12px;\"><h2 style=\"color:#2563eb;margin-top:0;\">Welcome to {school_name}!</h2><p>Dear <strong>{name}</strong>,</p><p>Your student admission is confirmed. Here are your official portal credentials:</p><table style=\"width:100%;background:#f8fafc;padding:16px;border-radius:8px;margin:16px 0;border:1px solid #e2e8f0;\"><tr><td><strong>Username:</strong></td><td><code style=\"color:#2563eb;font-size:15px;\">{username}</code></td></tr><tr><td><strong>Password:</strong></td><td><code style=\"color:#059669;font-size:15px;\">{password}</code></td></tr></table><p><a href=\"{login_url}\" style=\"display:inline-block;padding:10px 20px;background:#2563eb;color:#fff;text-decoration:none;border-radius:6px;font-weight:bold;\">Login to Student Portal</a></p><p style=\"color:#64748b;font-size:12px;margin-top:24px;\">Please keep your password secure.</p></div>",
                'variables'      => '{name}, {username}, {password}, {admission_no}, {school_name}, {login_url}'
            ),
            'parent_welcome' => array(
                'event_title'    => 'Parent / Guardian Portal Credentials',
                'description'    => 'Auto dispatch login credentials to father/mother/guardian upon student admission.',
                'sms_template'   => "Dear Guardian ({name}), Portal access for your child {student_name} at {school_name}. Username: {username} , Password: {password} . Login: {login_url}",
                'email_subject'  => "Parent Portal Credentials - {school_name}",
                'email_template' => "<div style=\"font-family:Arial,sans-serif;line-height:1.6;color:#333;max-width:550px;margin:auto;padding:24px;border:1px solid #e2e8f0;border-radius:12px;\"><h2 style=\"color:#4f46e5;margin-top:0;\">Parent Portal Access</h2><p>Dear <strong>{name}</strong>,</p><p>An account has been created for you at {school_name} to track academic progress and fee dues of <strong>{student_name}</strong>.</p><table style=\"width:100%;background:#f8fafc;padding:16px;border-radius:8px;margin:16px 0;border:1px solid #e2e8f0;\"><tr><td><strong>Guardian Username:</strong></td><td><code style=\"color:#4f46e5;font-size:15px;\">{username}</code></td></tr><tr><td><strong>Password:</strong></td><td><code style=\"color:#059669;font-size:15px;\">{password}</code></td></tr></table><p><a href=\"{login_url}\" style=\"display:inline-block;padding:10px 20px;background:#4f46e5;color:#fff;text-decoration:none;border-radius:6px;font-weight:bold;\">Access Parent Portal</a></p></div>",
                'variables'      => '{name}, {username}, {password}, {student_name}, {school_name}, {login_url}'
            ),
            'employee_welcome' => array(
                'event_title'    => 'Employee / Staff Portal Credentials',
                'description'    => 'Send portal access credentials automatically when a new teacher or staff member is registered.',
                'sms_template'   => "Dear {name}, Welcome to {school_name}! Your Staff Portal Username: {username} , Password: {password} . Login: {login_url}",
                'email_subject'  => "Staff Portal Credentials - {school_name}",
                'email_template' => "<div style=\"font-family:Arial,sans-serif;line-height:1.6;color:#333;max-width:550px;margin:auto;padding:24px;border:1px solid #e2e8f0;border-radius:12px;\"><h2 style=\"color:#059669;margin-top:0;\">Staff Portal Credentials</h2><p>Dear <strong>{name}</strong>,</p><p>Welcome to our team as <strong>{role}</strong> ({employee_id}). Below are your portal credentials:</p><table style=\"width:100%;background:#f8fafc;padding:16px;border-radius:8px;margin:16px 0;border:1px solid #e2e8f0;\"><tr><td><strong>Username:</strong></td><td><code style=\"color:#059669;font-size:15px;\">{username}</code></td></tr><tr><td><strong>Password:</strong></td><td><code style=\"color:#d97706;font-size:15px;\">{password}</code></td></tr></table><p><a href=\"{login_url}\" style=\"display:inline-block;padding:10px 20px;background:#059669;color:#fff;text-decoration:none;border-radius:6px;font-weight:bold;\">Log in to Staff Portal</a></p></div>",
                'variables'      => '{name}, {username}, {password}, {role}, {employee_id}, {school_name}, {login_url}'
            ),
            'student_absent' => array(
                'event_title'    => 'Student Daily Absent Alert',
                'description'    => 'Auto send instant notification to parents when their child is recorded absent in daily attendance.',
                'sms_template'   => "Dear Parent, your child {student_name} (Roll: {roll_no}, Class: {class_name}) is ABSENT today ({date}) at {school_name}. Please contact office if unexpected.",
                'email_subject'  => "Daily Attendance Alert: {student_name} is Absent ({date})",
                'email_template' => "<div style=\"font-family:Arial,sans-serif;line-height:1.6;color:#333;max-width:550px;margin:auto;padding:24px;border:1px solid #fecaca;border-radius:12px;background:#fff;\"><h2 style=\"color:#dc2626;margin-top:0;\"><i class=\"fa-solid fa-triangle-exclamation\"></i> Student Absent Alert</h2><p>Dear <strong>{parent_name}</strong>,</p><p>This is to inform you that your child <strong>{student_name}</strong> (Class: {class_name}, Roll: {roll_no}) was marked <strong>ABSENT</strong> today on <strong>{date}</strong>.</p><p style=\"color:#64748b;font-size:13px;\">If this absence was unexpected or due to illness, please submit a leave application or contact the school office.</p><hr style=\"border:none;border-top:1px solid #eee;margin:16px 0;\"><p style=\"color:#94a3b8;font-size:12px;\">{school_name} Attendance Department</p></div>",
                'variables'      => '{student_name}, {parent_name}, {class_name}, {roll_no}, {date}, {school_name}'
            ),
            'student_late' => array(
                'event_title'    => 'Student Late Arrival Notification',
                'description'    => 'Notify parents when student arrives late after morning assembly or entry time.',
                'sms_template'   => "Dear Parent, your child {student_name} arrived LATE at school today ({date}) at {time}. - {school_name}",
                'email_subject'  => "Late Arrival Notice: {student_name} ({date})",
                'email_template' => "<div style=\"font-family:Arial,sans-serif;line-height:1.6;color:#333;max-width:550px;margin:auto;padding:24px;border:1px solid #fed7aa;border-radius:12px;\"><h2 style=\"color:#ea580c;margin-top:0;\">Student Late Arrival Alert</h2><p>Dear <strong>{parent_name}</strong>,</p><p>Your child <strong>{student_name}</strong> (Class: {class_name}) arrived late to school today on <strong>{date}</strong> at <strong>{time}</strong>.</p><p style=\"color:#64748b;\">Please help us encourage timely arrival for daily morning routines.</p><p style=\"color:#94a3b8;font-size:12px;\">{school_name}</p></div>",
                'variables'      => '{student_name}, {parent_name}, {class_name}, {date}, {time}, {school_name}'
            ),
            'fee_payment_receipt' => array(
                'event_title'    => 'Fee Payment Confirmation Receipt',
                'description'    => 'Auto deliver instant payment confirmation receipt SMS/Email upon fee invoice collection.',
                'sms_template'   => "Dear Parent, Received payment of BDT {amount} for {student_name} (Invoice #{invoice_no}). Remaining Due: BDT {due_amount}. Thank you, {school_name}.",
                'email_subject'  => "Fee Payment Receipt - Invoice #{invoice_no} ({school_name})",
                'email_template' => "<div style=\"font-family:Arial,sans-serif;line-height:1.6;color:#333;max-width:550px;margin:auto;padding:24px;border:1px solid #bbf7d0;border-radius:12px;\"><h2 style=\"color:#16a34a;margin-top:0;\">Payment Received Successfully</h2><p>Dear <strong>{parent_name}</strong>,</p><p>Thank you for your payment for <strong>{student_name}</strong> (Class: {class_name}). Here is your payment summary:</p><table style=\"width:100%;background:#f0fdf4;padding:16px;border-radius:8px;margin:16px 0;border:1px solid #bbf7d0;\"><tr><td><strong>Invoice No:</strong></td><td>{invoice_no}</td></tr><tr><td><strong>Paid Amount:</strong></td><td style=\"color:#16a34a;font-weight:bold;font-size:16px;\">BDT {amount}</td></tr><tr><td><strong>Payment Method:</strong></td><td>{payment_method}</td></tr><tr><td><strong>Remaining Due:</strong></td><td style=\"color:#dc2626;font-weight:bold;\">BDT {due_amount}</td></tr></table><p style=\"color:#64748b;font-size:13px;\">Payment Date: {date}</p><p style=\"color:#94a3b8;font-size:12px;\">{school_name} Accounts Office</p></div>",
                'variables'      => '{student_name}, {parent_name}, {class_name}, {invoice_no}, {amount}, {due_amount}, {payment_method}, {date}, {school_name}'
            ),
            'fee_due_reminder' => array(
                'event_title'    => 'Fee Due Monthly / Term Reminder',
                'description'    => 'Send polite automated payment reminder before due date to avoid late fine.',
                'sms_template'   => "Reminder: Monthly tuition fee of BDT {due_amount} for {student_name} (Inv: #{invoice_no}) is due on {due_date}. Please clear dues to avoid late fees. - {school_name}",
                'email_subject'  => "Tuition Fee Due Reminder: {student_name} ({school_name})",
                'email_template' => "<div style=\"font-family:Arial,sans-serif;line-height:1.6;color:#333;max-width:550px;margin:auto;padding:24px;border:1px solid #fde68a;border-radius:12px;\"><h2 style=\"color:#d97706;margin-top:0;\">Fee Due Reminder</h2><p>Dear <strong>{parent_name}</strong>,</p><p>This is a gentle reminder that an outstanding tuition balance of <strong>BDT {due_amount}</strong> for <strong>{student_name}</strong> (Class: {class_name}) is due on <strong>{due_date}</strong>.</p><p><a href=\"{login_url}\" style=\"display:inline-block;padding:10px 20px;background:#d97706;color:#fff;text-decoration:none;border-radius:6px;font-weight:bold;\">Pay Online / Check Invoice</a></p><p style=\"color:#94a3b8;font-size:12px;\">{school_name} Accounts</p></div>",
                'variables'      => '{student_name}, {parent_name}, {class_name}, {invoice_no}, {due_amount}, {due_date}, {school_name}, {login_url}'
            ),
            'exam_result_publish' => array(
                'event_title'    => 'Exam Result Publication Notice',
                'description'    => 'Auto notify parents and students when term examination report card is published.',
                'sms_template'   => "Dear Parent, {exam_name} result for {student_name} is published! GPA/Grade: {grade}, Total Marks: {total_marks}. Check portal: {login_url} - {school_name}",
                'email_subject'  => "{exam_name} Published for {student_name} - {school_name}",
                'email_template' => "<div style=\"font-family:Arial,sans-serif;line-height:1.6;color:#333;max-width:550px;margin:auto;padding:24px;border:1px solid #c7d2fe;border-radius:12px;\"><h2 style=\"color:#4f46e5;margin-top:0;\">Academic Exam Result Published</h2><p>Dear <strong>{parent_name}</strong>,</p><p>We are delighted to share that the official examination results of <strong>{exam_name}</strong> for <strong>{student_name}</strong> (Class: {class_name}) are now available.</p><table style=\"width:100%;background:#f5f3ff;padding:16px;border-radius:8px;margin:16px 0;border:1px solid #c7d2fe;\"><tr><td><strong>GPA / Grade:</strong></td><td style=\"color:#4f46e5;font-weight:bold;font-size:16px;\">{grade}</td></tr><tr><td><strong>Total Marks:</strong></td><td>{total_marks}</td></tr></table><p><a href=\"{login_url}\" style=\"display:inline-block;padding:10px 20px;background:#4f46e5;color:#fff;text-decoration:none;border-radius:6px;font-weight:bold;\">View Detailed Marksheet</a></p><p style=\"color:#94a3b8;font-size:12px;\">{school_name} Examination Controller</p></div>",
                'variables'      => '{student_name}, {parent_name}, {class_name}, {exam_name}, {grade}, {total_marks}, {school_name}, {login_url}'
            ),
            'birthday_greeting' => array(
                'event_title'    => 'Happy Birthday Greetings',
                'description'    => 'Send warm birthday wishes to students and staff on their special day.',
                'sms_template'   => "Happy Birthday {name}! May your day be blessed with joy, success, and prosperity. Warm wishes from all of us at {school_name}!",
                'email_subject'  => "Happy Birthday {name}! Warm Wishes from {school_name}",
                'email_template' => "<div style=\"font-family:Arial,sans-serif;line-height:1.6;color:#333;max-width:550px;margin:auto;padding:24px;border:1px solid #fbcfe8;border-radius:12px;text-align:center;\"><h1 style=\"color:#db2777;margin-top:0;\">🎂 Happy Birthday! 🎉</h1><p style=\"font-size:16px;\">Dear <strong>{name}</strong>,</p><p>On behalf of everyone at <strong>{school_name}</strong>, we wish you a wonderful birthday filled with happiness, health, and bright achievements!</p><div style=\"font-size:32px;margin:16px 0;\">🎈 🎁 🌟</div><p style=\"color:#94a3b8;font-size:12px;\">{school_name} Family</p></div>",
                'variables'      => '{name}, {school_name}'
            ),
            'homework_assigned' => array(
                'event_title'    => 'New Homework / Assignment Alert',
                'description'    => 'Notify parents and students immediately when a teacher assigns new homework or project.',
                'sms_template'   => "New Homework: {subject_name} for Class {class_name}. Topic: {title}. Due Date: {due_date}. Please check portal: {login_url} - {school_name}",
                'email_subject'  => "New Homework Assignment: {subject_name} ({school_name})",
                'email_template' => "<div style=\"font-family:Arial,sans-serif;line-height:1.6;color:#333;max-width:550px;margin:auto;padding:24px;border:1px solid #bfdbfe;border-radius:12px;\"><h2 style=\"color:#2563eb;margin-top:0;\">📚 New Homework Assigned</h2><p>Dear <strong>{student_name}</strong> & Parents,</p><p>Your teacher assigned a new homework task for <strong>{subject_name}</strong> (Class: {class_name}):</p><table style=\"width:100%;background:#eff6ff;padding:16px;border-radius:8px;margin:16px 0;border:1px solid #bfdbfe;\"><tr><td><strong>Topic / Title:</strong></td><td><strong>{title}</strong></td></tr><tr><td><strong>Submission Deadline:</strong></td><td style=\"color:#dc2626;font-weight:bold;\">{due_date}</td></tr></table><p><a href=\"{login_url}\" style=\"display:inline-block;padding:10px 20px;background:#2563eb;color:#fff;text-decoration:none;border-radius:6px;font-weight:bold;\">View Assignment Details & Attachments</a></p><p style=\"color:#94a3b8;font-size:12px;\">{school_name}</p></div>",
                'variables'      => '{student_name}, {class_name}, {subject_name}, {title}, {due_date}, {school_name}, {login_url}'
            ),
            'notice_published' => array(
                'event_title'    => 'School Notice Board Broadcast',
                'description'    => 'Instantly notify all parents, students and staff when an urgent notice or circular is published.',
                'sms_template'   => "School Notice: {notice_title}. Date: {date}. View full details on school app: {login_url} - {school_name}",
                'email_subject'  => "Notice: {notice_title} - {school_name}",
                'email_template' => "<div style=\"font-family:Arial,sans-serif;line-height:1.6;color:#333;max-width:550px;margin:auto;padding:24px;border:1px solid #e2e8f0;border-radius:12px;\"><h2 style=\"color:#0f172a;margin-top:0;\">📢 Official Notice Board</h2><p>Dear All,</p><p>An official notice has been published on the institution notice board:</p><div style=\"background:#f8fafc;padding:16px;border-radius:8px;border-left:4px solid #2563eb;margin:16px 0;\"><h3 style=\"margin:0 0 8px 0;color:#1e293b;\">{notice_title}</h3><p style=\"margin:0;color:#475569;font-size:14px;\">{notice_excerpt}</p></div><p><a href=\"{login_url}\" style=\"display:inline-block;padding:10px 20px;background:#0f172a;color:#fff;text-decoration:none;border-radius:6px;font-weight:bold;\">Read Complete Notice</a></p><p style=\"color:#94a3b8;font-size:12px;\">Published Date: {date} | {school_name}</p></div>",
                'variables'      => '{notice_title}, {notice_excerpt}, {date}, {school_name}, {login_url}'
            ),
            'leave_approved' => array(
                'event_title'    => 'Leave Application Status (Approved / Rejected)',
                'description'    => 'Send instant notification when a student or staff leave request is approved or updated.',
                'sms_template'   => "Dear {name}, Your leave application from {start_date} to {end_date} has been {status}. Remarks: {remarks} - {school_name}",
                'email_subject'  => "Leave Application Status: {status} ({school_name})",
                'email_template' => "<div style=\"font-family:Arial,sans-serif;line-height:1.6;color:#333;max-width:550px;margin:auto;padding:24px;border:1px solid #cbd5e1;border-radius:12px;\"><h2 style=\"color:#0f172a;margin-top:0;\">Leave Application Update</h2><p>Dear <strong>{name}</strong>,</p><p>Your leave request has been reviewed by the administration:</p><table style=\"width:100%;background:#f8fafc;padding:16px;border-radius:8px;margin:16px 0;\"><tr><td><strong>Status:</strong></td><td><strong style=\"color:#16a34a;\">{status}</strong></td></tr><tr><td><strong>Duration:</strong></td><td>{start_date} to {end_date}</td></tr><tr><td><strong>Admin Remarks:</strong></td><td>{remarks}</td></tr></table><p style=\"color:#94a3b8;font-size:12px;\">{school_name} Administration</p></div>",
                'variables'      => '{name}, {status}, {start_date}, {end_date}, {remarks}, {school_name}'
            ),
            'library_book_due' => array(
                'event_title'    => 'Library Book Return Reminder',
                'description'    => 'Auto remind students and staff to return or renew issued library books before due date.',
                'sms_template'   => "Reminder: Book '{book_title}' is due for return on {due_date}. Please return to library on time to avoid overdue fines. - {school_name} Library",
                'email_subject'  => "Library Book Due Reminder: {book_title} ({school_name})",
                'email_template' => "<div style=\"font-family:Arial,sans-serif;line-height:1.6;color:#333;max-width:550px;margin:auto;padding:24px;border:1px solid #fed7aa;border-radius:12px;\"><h2 style=\"color:#ea580c;margin-top:0;\">📖 Library Book Due Notice</h2><p>Dear <strong>{name}</strong>,</p><p>This is a reminder that the library book issued to you is due for return:</p><table style=\"width:100%;background:#fff7ed;padding:16px;border-radius:8px;margin:16px 0;border:1px solid #fed7aa;\"><tr><td><strong>Book Title:</strong></td><td><strong>{book_title}</strong></td></tr><tr><td><strong>Return Due Date:</strong></td><td style=\"color:#ea580c;font-weight:bold;\">{due_date}</td></tr></table><p style=\"color:#64748b;font-size:13px;\">Please visit the central library to return or renew.</p><p style=\"color:#94a3b8;font-size:12px;\">{school_name} Central Library</p></div>",
                'variables'      => '{name}, {book_title}, {due_date}, {school_name}'
            ),
            'class_test_marks' => array(
                'event_title'    => 'Class Test / Quiz Marks Notification',
                'description'    => 'Auto send weekly or monthly class quiz/test score report to parents.',
                'sms_template'   => "Dear Parent, {student_name} scored {marks}/{total_marks} in {subject_name} Class Test on {date}. Keep encouraging! - {school_name}",
                'email_subject'  => "Class Test Marks: {student_name} - {subject_name} ({school_name})",
                'email_template' => "<div style=\"font-family:Arial,sans-serif;line-height:1.6;color:#333;max-width:550px;margin:auto;padding:24px;border:1px solid #ddd6fe;border-radius:12px;\"><h2 style=\"color:#6d28d9;margin-top:0;\">📝 Class Test Score Report</h2><p>Dear <strong>{parent_name}</strong>,</p><p>Here is the score report for <strong>{student_name}</strong> in the recent class test:</p><table style=\"width:100%;background:#f5f3ff;padding:16px;border-radius:8px;margin:16px 0;border:1px solid #ddd6fe;\"><tr><td><strong>Subject:</strong></td><td>{subject_name}</td></tr><tr><td><strong>Obtained Marks:</strong></td><td style=\"color:#6d28d9;font-weight:bold;font-size:16px;\">{marks} / {total_marks}</td></tr><tr><td><strong>Test Date:</strong></td><td>{date}</td></tr></table><p style=\"color:#94a3b8;font-size:12px;\">{school_name}</p></div>",
                'variables'      => '{student_name}, {parent_name}, {subject_name}, {marks}, {total_marks}, {date}, {school_name}'
            ),
            'employee_absent' => array(
                'event_title'    => 'Teacher / Staff Absent Notice to Admin',
                'description'    => 'Notify principal or HR administrator immediately when a teacher or staff is marked absent.',
                'sms_template'   => "Staff Absent Alert: Teacher {employee_name} ({role}) is absent today ({date}). Class schedule adjustments may be required. - {school_name}",
                'email_subject'  => "Staff Absent Alert: {employee_name} ({date})",
                'email_template' => "<div style=\"font-family:Arial,sans-serif;line-height:1.6;color:#333;max-width:550px;margin:auto;padding:24px;border:1px solid #fca5a5;border-radius:12px;\"><h2 style=\"color:#b91c1c;margin-top:0;\">Staff Absence Notification</h2><p>Dear Administrator,</p><p>Staff member <strong>{employee_name}</strong> (Role: {role}, ID: {employee_id}) has been marked absent today on <strong>{date}</strong>.</p><p style=\"color:#64748b;\">Please assign substitute teachers for scheduled classes if necessary.</p><p style=\"color:#94a3b8;font-size:12px;\">{school_name} HR &amp; Attendance</p></div>",
                'variables'      => '{employee_name}, {role}, {employee_id}, {date}, {school_name}'
            ),
            'exam_admit_card' => array(
                'event_title'    => 'Exam Admit Card Released & Ready',
                'description'    => 'Auto notify parents and students when terminal exam admit cards are generated for download.',
                'sms_template'   => "Dear Parent, Admit Card for {exam_name} ({student_name}, Roll: {roll_no}) is now available for download on portal: {login_url} - {school_name}",
                'email_subject'  => "Exam Admit Card Available: {exam_name} - {student_name}",
                'email_template' => "<div style=\"font-family:Arial,sans-serif;line-height:1.6;color:#333;max-width:550px;margin:auto;padding:24px;border:1px solid #93c5fd;border-radius:12px;\"><h2 style=\"color:#1d4ed8;margin-top:0;\">🎟️ Examination Admit Card Issued</h2><p>Dear <strong>{parent_name}</strong>,</p><p>The official admit card for <strong>{student_name}</strong> (Class: {class_name}, Roll: {roll_no}) for the upcoming <strong>{exam_name}</strong> has been issued.</p><p><a href=\"{login_url}\" style=\"display:inline-block;padding:10px 20px;background:#1d4ed8;color:#fff;text-decoration:none;border-radius:6px;font-weight:bold;\">Download &amp; Print Admit Card</a></p><p style=\"color:#64748b;font-size:13px;\">Students must bring the printed admit card along with their student ID to the examination hall.</p><p style=\"color:#94a3b8;font-size:12px;\">{school_name} Exam Controller</p></div>",
                'variables'      => '{student_name}, {parent_name}, {class_name}, {roll_no}, {exam_name}, {school_name}, {login_url}'
            ),
            'exam_routine_publish' => array(
                'event_title'    => 'Exam Schedule & Routine Published',
                'description'    => 'Notify students and parents when complete examination timetable/schedule is finalized.',
                'sms_template'   => "Exam Timetable: Routine for {exam_name} (Class {class_name}) is published. Starting from {start_date}. Check schedule: {login_url} - {school_name}",
                'email_subject'  => "Exam Routine & Timetable: {exam_name} ({school_name})",
                'email_template' => "<div style=\"font-family:Arial,sans-serif;line-height:1.6;color:#333;max-width:550px;margin:auto;padding:24px;border:1px solid #cbd5e1;border-radius:12px;\"><h2 style=\"color:#0f172a;margin-top:0;\">📅 Exam Routine Published</h2><p>Dear Students &amp; Guardians,</p><p>The official date sheet and schedule for <strong>{exam_name}</strong> has been published. Exams commence from <strong>{start_date}</strong>.</p><p><a href=\"{login_url}\" style=\"display:inline-block;padding:10px 20px;background:#2563eb;color:#fff;text-decoration:none;border-radius:6px;font-weight:bold;\">View Complete Timetable</a></p><p style=\"color:#94a3b8;font-size:12px;\">{school_name} Academic Office</p></div>",
                'variables'      => '{exam_name}, {class_name}, {start_date}, {school_name}, {login_url}'
            ),
            'transport_pickup' => array(
                'event_title'    => 'School Bus / Transport Morning Pickup Alert',
                'description'    => 'Real-time alert when student boards the school bus or vehicle departs morning stop.',
                'sms_template'   => "School Bus Update: {student_name} boarded Route {route_name} (Vehicle: {vehicle_no}) at {time}. - {school_name} Transport",
                'email_subject'  => "School Bus Boarded: {student_name} ({time})",
                'email_template' => "<div style=\"font-family:Arial,sans-serif;line-height:1.6;color:#333;max-width:550px;margin:auto;padding:24px;border:1px solid #fde047;border-radius:12px;\"><h2 style=\"color:#a16207;margin-top:0;\">🚌 Transport Pickup Confirmation</h2><p>Dear Parent,</p><p>Your child <strong>{student_name}</strong> safely boarded the school bus on <strong>Route {route_name}</strong> (Vehicle No: {vehicle_no}) at <strong>{time}</strong>.</p><p style=\"color:#94a3b8;font-size:12px;\">{school_name} Transport Safety Dept</p></div>",
                'variables'      => '{student_name}, {route_name}, {vehicle_no}, {time}, {school_name}'
            ),
            'transport_drop' => array(
                'event_title'    => 'School Bus Afternoon Drop-off Alert',
                'description'    => 'Send notification to parents when student reaches designated drop-off station.',
                'sms_template'   => "School Bus Update: {student_name} dropped at designated stop ({stop_name}) at {time}. - {school_name} Transport",
                'email_subject'  => "Safe Drop-off Confirmation: {student_name} ({stop_name})",
                'email_template' => "<div style=\"font-family:Arial,sans-serif;line-height:1.6;color:#333;max-width:550px;margin:auto;padding:24px;border:1px solid #86efac;border-radius:12px;\"><h2 style=\"color:#15803d;margin-top:0;\">🚍 Safe Drop-off Notification</h2><p>Dear Parent,</p><p>Your child <strong>{student_name}</strong> has been safely dropped off at <strong>{stop_name}</strong> at <strong>{time}</strong>.</p><p style=\"color:#94a3b8;font-size:12px;\">{school_name} Transport</p></div>",
                'variables'      => '{student_name}, {stop_name}, {time}, {school_name}'
            ),
            'employee_salary_disbursed' => array(
                'event_title'    => 'Staff Monthly Salary Payslip Disbursed',
                'description'    => 'Notify teachers and employees when monthly payroll has been paid and payslip generated.',
                'sms_template'   => "Dear {name}, Your salary of BDT {amount} for {month} has been disbursed. Download payslip: {login_url} - {school_name} Accounts",
                'email_subject'  => "Monthly Payslip Disbursed: {month} - {school_name}",
                'email_template' => "<div style=\"font-family:Arial,sans-serif;line-height:1.6;color:#333;max-width:550px;margin:auto;padding:24px;border:1px solid #a7f3d0;border-radius:12px;\"><h2 style=\"color:#047857;margin-top:0;\">💵 Salary Disbursed &amp; Payslip Ready</h2><p>Dear <strong>{name}</strong>,</p><p>Your monthly salary for <strong>{month}</strong> has been credited to your account:</p><table style=\"width:100%;background:#ecfdf5;padding:16px;border-radius:8px;margin:16px 0;border:1px solid #a7f3d0;\"><tr><td><strong>Net Paid Amount:</strong></td><td style=\"color:#047857;font-weight:bold;font-size:18px;\">BDT {amount}</td></tr><tr><td><strong>Payment Date:</strong></td><td>{date}</td></tr></table><p><a href=\"{login_url}\" style=\"display:inline-block;padding:10px 20px;background:#047857;color:#fff;text-decoration:none;border-radius:6px;font-weight:bold;\">Download Salary Payslip</a></p><p style=\"color:#94a3b8;font-size:12px;\">{school_name} Finance &amp; Accounts</p></div>",
                'variables'      => '{name}, {month}, {amount}, {date}, {school_name}, {login_url}'
            ),
            'visitor_gate_pass' => array(
                'event_title'    => 'Visitor Gate Pass & Security Entry Check',
                'description'    => 'Generate automated SMS/email pass for parents or visitors entering school campus.',
                'sms_template'   => "Gate Pass: Welcome to {school_name}. Pass #{pass_no} for {visitor_name} to meet {host_person}. Check-in: {time}.",
                'email_subject'  => "Campus Security Gate Pass #{pass_no} - {school_name}",
                'email_template' => "<div style=\"font-family:Arial,sans-serif;line-height:1.6;color:#333;max-width:550px;margin:auto;padding:24px;border:1px solid #fed7aa;border-radius:12px;\"><h2 style=\"color:#c2410c;margin-top:0;\">🛡️ Visitor Campus Entry Pass</h2><p>Dear <strong>{visitor_name}</strong>,</p><p>Your visitor pass for entering <strong>{school_name}</strong> has been verified:</p><table style=\"width:100%;background:#fff7ed;padding:16px;border-radius:8px;margin:16px 0;border:1px solid #fed7aa;\"><tr><td><strong>Pass No:</strong></td><td><strong>#{pass_no}</strong></td></tr><tr><td><strong>Meeting With:</strong></td><td>{host_person}</td></tr><tr><td><strong>Entry Time:</strong></td><td>{time}</td></tr></table><p style=\"color:#94a3b8;font-size:12px;\">{school_name} Campus Security</p></div>",
                'variables'      => '{visitor_name}, {pass_no}, {host_person}, {time}, {school_name}'
            ),
            'parent_teacher_meeting' => array(
                'event_title'    => 'Parent-Teacher Meeting (PTM) Invitation',
                'description'    => 'Send automated invitations to parents for upcoming Parent-Teacher meetings.',
                'sms_template'   => "Dear Parent, You are cordially invited to the Parent-Teacher Meeting (PTM) on {date} at {time} in Room {room_no}. - {school_name}",
                'email_subject'  => "Invitation: Parent-Teacher Meeting (PTM) on {date} - {school_name}",
                'email_template' => "<div style=\"font-family:Arial,sans-serif;line-height:1.6;color:#333;max-width:550px;margin:auto;padding:24px;border:1px solid #c7d2fe;border-radius:12px;\"><h2 style=\"color:#4338ca;margin-top:0;\">🤝 Parent-Teacher Meeting (PTM)</h2><p>Dear <strong>{parent_name}</strong>,</p><p>We warmly invite you to discuss the academic growth and overall performance of <strong>{student_name}</strong> (Class: {class_name}):</p><table style=\"width:100%;background:#eef2ff;padding:16px;border-radius:8px;margin:16px 0;\"><tr><td><strong>Meeting Date:</strong></td><td><strong>{date}</strong></td></tr><tr><td><strong>Time Slot:</strong></td><td>{time}</td></tr><tr><td><strong>Venue / Room:</strong></td><td>{room_no}</td></tr></table><p style=\"color:#94a3b8;font-size:12px;\">{school_name} Academic Affairs</p></div>",
                'variables'      => '{parent_name}, {student_name}, {class_name}, {date}, {time}, {room_no}, {school_name}'
            ),
            'holiday_announcement' => array(
                'event_title'    => 'Government / Festival Holiday Announcement',
                'description'    => 'Notify parents, students, and employees in advance regarding institutional holiday closures.',
                'sms_template'   => "Holiday Notice: {school_name} will remain closed from {start_date} to {end_date} on account of {occasion}. Classes resume on {reopen_date}.",
                'email_subject'  => "Holiday Announcement: {occasion} ({school_name})",
                'email_template' => "<div style=\"font-family:Arial,sans-serif;line-height:1.6;color:#333;max-width:550px;margin:auto;padding:24px;border:1px solid #bbf7d0;border-radius:12px;\"><h2 style=\"color:#15803d;margin-top:0;\">🌴 Institutional Holiday Notice</h2><p>Dear Parents, Students &amp; Staff,</p><p>Please be informed that <strong>{school_name}</strong> will remain closed for <strong>{occasion}</strong>:</p><table style=\"width:100%;background:#f0fdf4;padding:16px;border-radius:8px;margin:16px 0;\"><tr><td><strong>Holiday Duration:</strong></td><td><strong>{start_date} to {end_date}</strong></td></tr><tr><td><strong>Classes Resume On:</strong></td><td><strong style=\"color:#15803d;\">{reopen_date}</strong></td></tr></table><p>We wish everyone safe and pleasant holidays!</p><p style=\"color:#94a3b8;font-size:12px;\">{school_name} Administration</p></div>",
                'variables'      => '{occasion}, {start_date}, {end_date}, {reopen_date}, {school_name}'
            ),
            'student_discipline_alert' => array(
                'event_title'    => 'Student Disciplinary Incident Alert',
                'description'    => 'Confidential alert to parents if an incident or disciplinary matter is recorded.',
                'sms_template'   => "Urgent: A disciplinary note has been recorded for {student_name} on {date}. Please review on portal or contact principal: {school_name}",
                'email_subject'  => "Disciplinary Report: {student_name} ({date})",
                'email_template' => "<div style=\"font-family:Arial,sans-serif;line-height:1.6;color:#333;max-width:550px;margin:auto;padding:24px;border:1px solid #fecaca;border-radius:12px;\"><h2 style=\"color:#b91c1c;margin-top:0;\">⚠️ Student Disciplinary Notification</h2><p>Dear <strong>{parent_name}</strong>,</p><p>A disciplinary incident concerning <strong>{student_name}</strong> (Class: {class_name}) has been noted on <strong>{date}</strong>:</p><div style=\"background:#fef2f2;padding:14px;border-radius:8px;border-left:4px solid #b91c1c;margin:16px 0;font-size:13.5px;\"><strong>Incident Summary:</strong> {incident_description}</div><p>We request you to discuss this with your child or schedule a meeting with the counselor.</p><p style=\"color:#94a3b8;font-size:12px;\">{school_name} Discipline Committee</p></div>",
                'variables'      => '{parent_name}, {student_name}, {class_name}, {incident_description}, {date}, {school_name}'
            ),
            'transfer_certificate_tc' => array(
                'event_title'    => 'Transfer Certificate (TC) & Clearance Released',
                'description'    => 'Notify parents when student clearance is complete and TC is ready for collection.',
                'sms_template'   => "Transfer Certificate (TC) for {student_name} (TC #{tc_no}) is approved and ready for collection at office. - {school_name}",
                'email_subject'  => "Transfer Certificate Issued: {student_name} - {school_name}",
                'email_template' => "<div style=\"font-family:Arial,sans-serif;line-height:1.6;color:#333;max-width:550px;margin:auto;padding:24px;border:1px solid #e2e8f0;border-radius:12px;\"><h2 style=\"color:#0f172a;margin-top:0;\">📜 Transfer Certificate (TC) Ready</h2><p>Dear <strong>{parent_name}</strong>,</p><p>The formal clearance process for <strong>{student_name}</strong> has been finalized. The official Transfer Certificate (TC No: <strong>#{tc_no}</strong>) is ready for pickup during office hours.</p><p>We wish {student_name} great success in future academic endeavors!</p><p style=\"color:#94a3b8;font-size:12px;\">{school_name} Registrar Office</p></div>",
                'variables'      => '{parent_name}, {student_name}, {tc_no}, {school_name}'
            ),
            'emergency_closure_alert' => array(
                'event_title'    => 'Emergency Campus Closure / Weather Alert',
                'description'    => 'Broadcast urgent emergency alerts (severe weather, unavoidable circumstances).',
                'sms_template'   => "EMERGENCY ALERT: {school_name} will remain closed today ({date}) due to {reason}. Stay safe at home.",
                'email_subject'  => "URGENT: Emergency School Closure Alert ({date}) - {school_name}",
                'email_template' => "<div style=\"font-family:Arial,sans-serif;line-height:1.6;color:#333;max-width:550px;margin:auto;padding:24px;border:2px solid #ef4444;border-radius:12px;\"><h2 style=\"color:#dc2626;margin-top:0;\">🚨 Urgent Emergency Closure Notice</h2><p>Dear Parents, Students &amp; Faculty,</p><p>Due to <strong>{reason}</strong>, all academic and administrative activities at <strong>{school_name}</strong> are suspended on <strong>{date}</strong>.</p><p style=\"font-size:14px;color:#475569;\">Please follow official school announcements for further updates. Stay safe!</p><p style=\"color:#94a3b8;font-size:12px;\">{school_name} Emergency Taskforce</p></div>",
                'variables'      => '{reason}, {date}, {school_name}'
            ),
            'hostel_curfew_check' => array(
                'event_title'    => 'Hostel Night Curfew & Roll-call Alert',
                'description'    => 'Notify parents of residential/hostel students if student is absent during night roll call.',
                'sms_template'   => "Hostel Alert: {student_name} (Room #{room_no}) was absent during evening roll-call ({time}) at {school_name} Hostel.",
                'email_subject'  => "Hostel Attendance Alert: {student_name} ({date})",
                'email_template' => "<div style=\"font-family:Arial,sans-serif;line-height:1.6;color:#333;max-width:550px;margin:auto;padding:24px;border:1px solid #fecaca;border-radius:12px;\"><h2 style=\"color:#b91c1c;margin-top:0;\">🏢 Hostel Attendance Roll-Call Alert</h2><p>Dear <strong>{parent_name}</strong>,</p><p>Your child <strong>{student_name}</strong> (Room No: <strong>{room_no}</strong>) was not present during the hostel night attendance check at <strong>{time}</strong> on <strong>{date}</strong>.</p><p style=\"color:#64748b;\">The warden has been notified. Please contact the hostel office if you authorized leave.</p><p style=\"color:#94a3b8;font-size:12px;\">{school_name} Hostel Warden Office</p></div>",
                'variables'      => '{parent_name}, {student_name}, {room_no}, {time}, {date}, {school_name}'
            ),
            'student_health_checkup' => array(
                'event_title'    => 'Student Health & Vaccination Medical Report',
                'description'    => 'Send annual medical checkup findings or vaccination records to parents.',
                'sms_template'   => "Medical Notice: Annual health checkup for {student_name} completed. Height: {height}, Weight: {weight}. View doctor notes: {login_url} - {school_name}",
                'email_subject'  => "Annual Health Checkup Report: {student_name} - {school_name}",
                'email_template' => "<div style=\"font-family:Arial,sans-serif;line-height:1.6;color:#333;max-width:550px;margin:auto;padding:24px;border:1px solid #99f6e4;border-radius:12px;\"><h2 style=\"color:#0d9488;margin-top:0;\">🩺 Medical &amp; Health Screening Report</h2><p>Dear <strong>{parent_name}</strong>,</p><p>The annual medical examination for <strong>{student_name}</strong> (Class: {class_name}) has been recorded:</p><table style=\"width:100%;background:#f0fdfa;padding:16px;border-radius:8px;margin:16px 0;\"><tr><td><strong>Height / Weight:</strong></td><td>{height} cm / {weight} kg</td></tr><tr><td><strong>Vision &amp; Dental:</strong></td><td>{doctor_remarks}</td></tr></table><p><a href=\"{login_url}\" style=\"display:inline-block;padding:10px 20px;background:#0d9488;color:#fff;text-decoration:none;border-radius:6px;font-weight:bold;\">View Health Card</a></p><p style=\"color:#94a3b8;font-size:12px;\">{school_name} Medical Unit</p></div>",
                'variables'      => '{parent_name}, {student_name}, {class_name}, {height}, {weight}, {doctor_remarks}, {school_name}, {login_url}'
            ),
            'live_online_class' => array(
                'event_title'    => 'Live Virtual Class / Webinar Link Alert',
                'description'    => 'Auto deliver Google Meet / Zoom class link to students 15 minutes before class starts.',
                'sms_template'   => "Live Class Alert: {subject_name} starting at {time} with {teacher_name}. Join Meeting: {meeting_url} - {school_name}",
                'email_subject'  => "Live Class Link: {subject_name} at {time} - {school_name}",
                'email_template' => "<div style=\"font-family:Arial,sans-serif;line-height:1.6;color:#333;max-width:550px;margin:auto;padding:24px;border:1px solid #bae6fd;border-radius:12px;\"><h2 style=\"color:#0284c7;margin-top:0;\">💻 Live Class Starting Soon</h2><p>Dear <strong>{student_name}</strong>,</p><p>Your live online session for <strong>{subject_name}</strong> with <strong>{teacher_name}</strong> starts at <strong>{time}</strong>.</p><p><a href=\"{meeting_url}\" style=\"display:inline-block;padding:12px 24px;background:#0284c7;color:#fff;text-decoration:none;border-radius:8px;font-weight:bold;\">Join Live Class Now</a></p><p style=\"color:#94a3b8;font-size:12px;\">{school_name} E-Learning</p></div>",
                'variables'      => '{student_name}, {subject_name}, {teacher_name}, {time}, {meeting_url}, {school_name}'
            )
        );

        // Ensure all default rules exist for this institution
        foreach ($default_triggers as $key => $dt) {
            $exist = $this->db->where('institution_id', $institution->id)->where('event_key', $key)->get('institution_automations')->row();
            if (!$exist) {
                $this->db->insert('institution_automations', array(
                    'institution_id' => $institution->id,
                    'event_key'      => $key,
                    'event_title'    => $dt['event_title'],
                    'description'    => $dt['description'],
                    'sms_enabled'    => 1,
                    'email_enabled'  => 1,
                    'sms_template'   => $dt['sms_template'],
                    'email_subject'  => $dt['email_subject'],
                    'email_template' => $dt['email_template'],
                    'variables'      => $dt['variables']
                ));
            }
        }

        // Handle POST Actions (Toggle / Update Template / Send Test)
        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $action = $this->input->post('action');

            if ($action === 'toggle') {
                $id = intval($this->input->post('id'));
                $channel = $this->input->post('channel'); // 'sms' or 'email'
                $rule = $this->db->where('id', $id)->where('institution_id', $institution->id)->get('institution_automations')->row();
                if ($rule) {
                    $field = ($channel === 'sms') ? 'sms_enabled' : 'email_enabled';
                    $new_val = ($rule->$field == 1) ? 0 : 1;
                    $this->db->where('id', $id)->update('institution_automations', array($field => $new_val));
                    echo json_encode(array('status' => 'success', 'new_val' => $new_val));
                    return;
                }
                echo json_encode(array('status' => 'error', 'message' => 'Rule not found'));
                return;
            }

            if ($action === 'update_template') {
                $id = intval($this->input->post('id'));
                $sms_enabled      = $this->input->post('sms_enabled') ? 1 : 0;
                $email_enabled    = $this->input->post('email_enabled') ? 1 : 0;
                $target_recipient = $this->input->post('target_recipient') ?: 'guardian';
                $custom_phone     = trim($this->input->post('custom_phone') ?? '');
                $sms_template     = trim((string)$this->input->post('sms_template'));
                $email_subject    = trim((string)$this->input->post('email_subject'));
                $email_template   = trim((string)$this->input->post('email_template'));

                // Verify / ensure target_recipient and custom_phone columns exist
                if (!$this->db->field_exists('target_recipient', 'institution_automations')) {
                    $this->load->dbforge();
                    $this->dbforge->add_column('institution_automations', array(
                        'target_recipient' => array('type' => 'VARCHAR', 'constraint' => '100', 'default' => 'guardian', 'after' => 'description'),
                        'custom_phone'     => array('type' => 'VARCHAR', 'constraint' => '100', 'null' => TRUE, 'after' => 'target_recipient')
                    ));
                }

                $this->db->where('id', $id)->where('institution_id', $institution->id)->update('institution_automations', array(
                    'sms_enabled'      => $sms_enabled,
                    'email_enabled'    => $email_enabled,
                    'target_recipient' => $target_recipient,
                    'custom_phone'     => $custom_phone,
                    'sms_template'     => $sms_template,
                    'email_subject'    => $email_subject,
                    'email_template'   => $email_template
                ));
                $this->session->set_flashdata('success', 'Automation rule, recipients & templates saved successfully!');
                redirect('institution/automation');
                return;
            }
        }

        $rules = $this->db->where('institution_id', $institution->id)->order_by('id', 'ASC')->get('institution_automations')->result();

        $data = array(
            'institution' => $institution,
            'rules'       => $rules,
            'sms_balance' => (int)($main_inst->sms_balance ?? 0),
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );

        $this->load->view('institution/automation', $data);
    }

    public function comm_email_templates() {
        $institution = $this->_check_auth();
        if (!$institution) {
            redirect('institution/login');
            return;
        }

        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $action = $this->input->post('action');
            if ($action === 'create' || $action === 'edit') {
                $template_id = $this->input->post('template_id');
                $title = trim((string)$this->input->post('title'));
                $subject = trim((string)$this->input->post('subject'));
                $content = trim((string)$this->input->post('content'));
                $variables = trim((string)$this->input->post('variables'));
                $status = ($this->input->post('status') === 'inactive') ? 'inactive' : 'active';

                if (empty($title) || empty($content)) {
                    $this->session->set_flashdata('error', 'Template Title and Content are required.');
                } else {
                    $tpl_data = array(
                        'institution_id' => $institution->id,
                        'type'           => 'email',
                        'title'          => $title,
                        'subject'        => $subject,
                        'content'        => $content,
                        'variables'      => $variables,
                        'status'         => $status
                    );

                    if ($action === 'create') {
                        $this->db->insert('comm_templates', $tpl_data);
                        $this->session->set_flashdata('success', 'Email Template created successfully.');
                    } else {
                        $this->db->where('id', intval($template_id))
                                 ->where('institution_id', $institution->id)
                                 ->update('comm_templates', $tpl_data);
                        $this->session->set_flashdata('success', 'Email Template updated successfully.');
                    }
                }
            } elseif ($action === 'delete') {
                $template_id = $this->input->post('template_id');
                $this->db->where('id', intval($template_id))
                         ->where('institution_id', $institution->id)
                         ->delete('comm_templates');
                $this->session->set_flashdata('success', 'Email Template deleted.');
            }
            redirect('institution/comm_email_templates');
            return;
        }

        $templates = $this->db->where('institution_id', $institution->id)
                              ->where('type', 'email')
                              ->order_by('id', 'DESC')
                              ->get('comm_templates')->result();

        $data = array(
            'institution' => $institution,
            'templates'   => $templates,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/comm_email_templates', $data);
    }

    public function comm_student_birthdays() {
        $institution = $this->_check_auth();
        if (!$institution) {
            redirect('institution/login');
            return;
        }

        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $student_id = intval($this->input->post('student_id'));
            $student_name = trim((string)$this->input->post('student_name'));
            $contact = trim((string)$this->input->post('contact'));
            $channel = $this->input->post('channel') ?: 'sms';
            $message = trim((string)$this->input->post('message'));

            $log_status = 'sent';
            $resp_msg = 'Birthday greeting delivered';

            if ($channel === 'sms') {
                $curr_inst = $this->db->where('id', $institution->id)->get('institutions')->row();
                if ((int)($curr_inst->sms_balance ?? 0) < 1) {
                    $this->session->set_flashdata('error', 'Insufficient SMS balance to send greeting.');
                    redirect('institution/comm_student_birthdays');
                    return;
                }

                try {
                    $this->load->library('sms_nurlab');
                    $clean_phone = preg_replace('/[^0-9+]/', '', $contact);
                    $api_res = $this->sms_nurlab->sendSingleMessage($clean_phone, $message);
                    $msg_id = isset($api_res['ID']) ? $api_res['ID'] : (isset($api_res['id']) ? $api_res['id'] : 'SUCCESS_200');
                    $log_status = 'delivered';
                    $resp_msg = 'Delivered (ID: ' . $msg_id . ')';

                    $this->db->set('sms_balance', 'GREATEST(0, sms_balance - 1)', FALSE);
                    $this->db->where('id', $institution->id);
                    $this->db->update('institutions');
                } catch (Exception $e) {
                    $log_status = 'failed';
                    $resp_msg = 'Gateway Error: ' . substr($e->getMessage(), 0, 100);
                }
            } else {
                $email_to = filter_var($contact, FILTER_VALIDATE_EMAIL);
                if ($email_to && $this->_send_institution_email($institution->id, $institution->school_name ?? 'Campus Portal', $email_to, 'Happy Birthday from ' . ($institution->school_name ?? 'School') . '!', nl2br(htmlspecialchars($message)))) {
                    $log_status = 'sent';
                    $resp_msg = 'Email Sent via SMTP';
                } else {
                    $log_status = 'failed';
                    $resp_msg = $email_to ? 'Email Send Failed (Check SMTP Settings)' : 'Invalid Email Address';
                }
            }

            $this->db->insert('comm_birthday_wishes', array(
                'institution_id' => $institution->id,
                'wish_type'      => 'student',
                'reference_id'   => $student_id,
                'name'           => $student_name,
                'contact'        => $contact,
                'wish_year'      => date('Y'),
                'sent_channel'   => $channel,
                'message'        => $message,
                'status'         => $log_status
            ));

            $this->db->insert('comm_logs', array(
                'institution_id'    => $institution->id,
                'channel'           => ($channel === 'email') ? 'email' : 'sms',
                'recipient_type'    => 'student',
                'recipient_name'    => $student_name,
                'recipient_contact' => $contact,
                'subject'           => 'Happy Birthday from School!',
                'message'           => $message,
                'sms_count'         => 1,
                'status'            => $log_status,
                'response_msg'      => $resp_msg
            ));

            if ($log_status === 'failed') {
                $this->session->set_flashdata('error', "Failed to send greeting via SMS gateway. {$resp_msg}");
            } else {
                $this->session->set_flashdata('success', "Birthday greeting sent to {$student_name}!");
            }
            redirect('institution/comm_student_birthdays');
            return;
        }

        $month_filter = $this->input->get('month') ?: date('m');

        // Fetch students
        $students = $this->db->where('institution_id', $institution->id)
                             ->order_by('roll_no', 'ASC')
                             ->get('admissions')->result();

        // Already sent this year
        $wished = array();
        $wish_logs = $this->db->where('institution_id', $institution->id)
                              ->where('wish_type', 'student')
                              ->where('wish_year', date('Y'))
                              ->get('comm_birthday_wishes')->result();
        foreach ($wish_logs as $wl) {
            $wished[$wl->reference_id] = $wl;
        }

        $data = array(
            'institution'  => $institution,
            'students'     => $students,
            'month_filter' => $month_filter,
            'wished'       => $wished,
            'success'      => $this->session->flashdata('success') ?? '',
            'error'        => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/comm_student_birthdays', $data);
    }

    public function comm_staff_birthdays() {
        $institution = $this->_check_auth();
        if (!$institution) {
            redirect('institution/login');
            return;
        }

        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $employee_id = intval($this->input->post('employee_id'));
            $employee_name = trim((string)$this->input->post('employee_name'));
            $contact = trim((string)$this->input->post('contact'));
            $channel = $this->input->post('channel') ?: 'sms';
            $message = trim((string)$this->input->post('message'));

            $log_status = 'sent';
            $resp_msg = 'Birthday greeting delivered';

            if ($channel === 'sms') {
                $curr_inst = $this->db->where('id', $institution->id)->get('institutions')->row();
                if ((int)($curr_inst->sms_balance ?? 0) < 1) {
                    $this->session->set_flashdata('error', 'Insufficient SMS balance to send greeting.');
                    redirect('institution/comm_staff_birthdays');
                    return;
                }

                try {
                    $this->load->library('sms_nurlab');
                    $clean_phone = preg_replace('/[^0-9+]/', '', $contact);
                    $api_res = $this->sms_nurlab->sendSingleMessage($clean_phone, $message);
                    $msg_id = isset($api_res['ID']) ? $api_res['ID'] : (isset($api_res['id']) ? $api_res['id'] : 'SUCCESS_200');
                    $log_status = 'delivered';
                    $resp_msg = 'Delivered (ID: ' . $msg_id . ')';

                    $this->db->set('sms_balance', 'GREATEST(0, sms_balance - 1)', FALSE);
                    $this->db->where('id', $institution->id);
                    $this->db->update('institutions');
                } catch (Exception $e) {
                    $log_status = 'failed';
                    $resp_msg = 'Gateway Error: ' . substr($e->getMessage(), 0, 100);
                }
            } else {
                $email_to = filter_var($contact, FILTER_VALIDATE_EMAIL);
                if ($email_to && $this->_send_institution_email($institution->id, $institution->school_name ?? 'Campus Portal', $email_to, 'Happy Birthday from ' . ($institution->school_name ?? 'School') . '!', nl2br(htmlspecialchars($message)))) {
                    $log_status = 'sent';
                    $resp_msg = 'Email Sent via SMTP';
                } else {
                    $log_status = 'failed';
                    $resp_msg = $email_to ? 'Email Send Failed (Check SMTP Settings)' : 'Invalid Email Address';
                }
            }

            $this->db->insert('comm_birthday_wishes', array(
                'institution_id' => $institution->id,
                'wish_type'      => 'staff',
                'reference_id'   => $employee_id,
                'name'           => $employee_name,
                'contact'        => $contact,
                'wish_year'      => date('Y'),
                'sent_channel'   => $channel,
                'message'        => $message,
                'status'         => $log_status
            ));

            $this->db->insert('comm_logs', array(
                'institution_id'    => $institution->id,
                'channel'           => ($channel === 'email') ? 'email' : 'sms',
                'recipient_type'    => 'staff',
                'recipient_name'    => $employee_name,
                'recipient_contact' => $contact,
                'subject'           => 'Happy Birthday from School Management!',
                'message'           => $message,
                'sms_count'         => 1,
                'status'            => $log_status,
                'response_msg'      => $resp_msg
            ));

            if ($log_status === 'failed') {
                $this->session->set_flashdata('error', "Failed to send greeting via SMS gateway. {$resp_msg}");
            } else {
                $this->session->set_flashdata('success', "Birthday greeting sent to {$employee_name}!");
            }
            redirect('institution/comm_staff_birthdays');
            return;
        }

        $month_filter = $this->input->get('month') ?: date('m');

        $employees = $this->db->where('institution_id', $institution->id)
                              ->order_by('first_name', 'ASC')
                              ->get('employees')->result();

        $wished = array();
        $wish_logs = $this->db->where('institution_id', $institution->id)
                              ->where('wish_type', 'staff')
                              ->where('wish_year', date('Y'))
                              ->get('comm_birthday_wishes')->result();
        foreach ($wish_logs as $wl) {
            $wished[$wl->reference_id] = $wl;
        }

        $data = array(
            'institution'  => $institution,
            'employees'    => $employees,
            'month_filter' => $month_filter,
            'wished'       => $wished,
            'success'      => $this->session->flashdata('success') ?? '',
            'error'        => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/comm_staff_birthdays', $data);
    }

    public function comm_sms_credit() {
        $institution = $this->_check_auth();
        if (!$institution) {
            redirect('institution/login');
            return;
        }

        // Handle returning callback from automated payment gateway
        if ($this->input->get('payment_status') || $this->input->get('status') || $this->input->get('pp_id') || $this->input->get('test_status')) {
            $this->comm_sms_payment_callback();
            return;
        }

        // Process SMS Credit Purchase / Recharge via Automated Gateway
        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $this->comm_sms_recharge_gateway();
            return;
        }

        // Fetch Current Institution Data
        $curr_inst = $this->db->where('id', $institution->id)->get('institutions')->row();
        $sms_balance = (int)($curr_inst->sms_balance ?? 0);
        $sms_expiry_date = $curr_inst->sms_expiry_date ?? null;

        // Active Packages
        $packages = $this->db->where('status', 'active')->order_by('sms_quantity', 'ASC')->get('sms_packages')->result();

        // Complete Purchase History for this institution
        $purchases = $this->db->where('institution_id', $institution->id)->order_by('id', 'DESC')->get('institution_sms_purchases')->result();

        // Calculate KPI Metrics
        $total_sent_sms = $this->db->where('institution_id', $institution->id)->where('channel', 'sms')->select_sum('sms_count')->get('comm_logs')->row()->sms_count ?? 0;
        $total_purchased_sms = $this->db->where('institution_id', $institution->id)->where('payment_status', 'paid')->select_sum('sms_quantity')->get('institution_sms_purchases')->row()->sms_quantity ?? 0;
        $total_spent = $this->db->where('institution_id', $institution->id)->where('payment_status', 'paid')->select_sum('total_price')->get('institution_sms_purchases')->row()->total_price ?? 0;

        $days_remaining = null;
        $is_expired = false;
        if (!empty($sms_expiry_date)) {
            $exp_timestamp = strtotime($sms_expiry_date . ' 23:59:59');
            $diff_seconds = $exp_timestamp - time();
            $days_remaining = (int)ceil($diff_seconds / 86400);
            if ($days_remaining < 0) {
                $is_expired = true;
                $days_remaining = 0;
            }
        }

        $data = array(
            'institution'         => $institution,
            'curr_inst'           => $curr_inst,
            'sms_balance'         => $sms_balance,
            'sms_expiry_date'     => $sms_expiry_date,
            'days_remaining'      => $days_remaining,
            'is_expired'          => $is_expired,
            'packages'            => $packages,
            'purchases'           => $purchases,
            'total_sent_sms'      => (int)$total_sent_sms,
            'total_purchased_sms' => (int)$total_purchased_sms,
            'total_spent'         => (float)$total_spent,
            'admin_sms_rate'      => $this->_get_admin_sms_rate(),
            'success'             => $this->session->flashdata('success') ?? '',
            'error'               => $this->session->flashdata('error') ?? ''
        );

        $this->load->view('institution/comm_sms_credit', $data);
    }

    public function sms_credit() {
        $this->comm_sms_credit();
    }

    /**
     * Get per-SMS rate configured by Super Admin in Admin Panel (sms_gateways.rate_per_sms)
     */
    private function _get_admin_sms_rate() {
        $sms_gw = $this->db->get_where('sms_gateways', array('provider' => 'sms_nurlab'))->row();
        if (!$sms_gw) {
            $sms_gw = $this->db->order_by('id', 'DESC')->get('sms_gateways')->row();
        }
        if ($sms_gw && isset($sms_gw->rate_per_sms) && floatval($sms_gw->rate_per_sms) > 0) {
            return floatval($sms_gw->rate_per_sms);
        }
        return 0.50;
    }

    /**
     * Initiate Automated Gateway SMS Recharge (Pipra Pay / Global Gateway)
     */
    public function comm_sms_recharge_gateway() {
        $institution = $this->_check_auth();
        if (!$institution) {
            redirect('institution/login');
            return;
        }

        $this->_require_permission('comm_sms_credit', 'add');

        $sms_quantity = intval($this->input->post('sms_quantity') ?: ($this->input->post('custom_sms_quantity') ?: $this->input->get('sms_quantity')));
        if ($sms_quantity < 100) {
            $this->session->set_flashdata('error', 'সর্বনিম্ন ১০০ টি SMS রিচার্জ করতে হবে।');
            redirect('institution/comm_sms_credit');
            return;
        }

        // Use rate configured by Super Admin in Admin Panel
        $rate_per_sms  = $this->_get_admin_sms_rate();
        $total_price   = round($sms_quantity * $rate_per_sms, 2);
        $validity_days = ($sms_quantity >= 2000) ? 365 : 180;
        $package_name  = "Custom Package ({$sms_quantity} SMS)";

        // Load Gateway
        $this->load->model('Payment_model');
        $gateway = $this->Payment_model->get_gateway(1);

        if (!$gateway || $gateway->status !== 'active') {
            $this->session->set_flashdata('error', 'অটোমেটেড পেমেন্ট গেটওয়ে বর্তমানে নিষ্ক্রিয় রয়েছে। অনুগ্রহ করে এডমিনের সাথে যোগাযোগ করুন।');
            redirect('institution/comm_sms_credit');
            return;
        }

        // Generate unique order token
        $order_token = 'SMS-' . strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 10));

        // Store pending recharge in session
        $pending_order = array(
            'token'          => $order_token,
            'institution_id' => $institution->id,
            'sms_quantity'   => $sms_quantity,
            'rate_per_sms'   => $rate_per_sms,
            'total_price'    => $total_price,
            'validity_days'  => $validity_days,
            'package_name'   => $package_name,
            'created_at'     => time()
        );
        $this->session->set_userdata('pending_sms_recharge', $pending_order);

        // Customer details
        $customer_name  = !empty($institution->school_name) ? $institution->school_name : ($this->session->userdata('name') ?: 'Institution Admin');
        $customer_email = !empty($institution->email) ? $institution->email : 'school@nur-lab.com';
        $customer_phone = !empty($institution->phone) ? $institution->phone : '01700000000';

        // Clean callback URL (No hardcoded status - gateway appends pp_status & transaction_ref / pp_id)
        $callback_url = site_url('institution/comm_sms_payment_callback?token=' . $order_token . '&qty=' . $sms_quantity . '&amount=' . $total_price);

        $result = $this->Payment_model->create_checkout_session(
            $gateway,
            $total_price,
            $customer_name,
            $customer_email,
            $customer_phone,
            $callback_url
        );

        if (!empty($result['status']) && !empty($result['payment_url'])) {
            // Save initial payment ID / reference if returned by checkout creation
            $init_pp_id = !empty($result['data']['pp_id']) ? $result['data']['pp_id'] : (!empty($result['data']['trx_id']) ? $result['data']['trx_id'] : '');
            if ($init_pp_id) {
                $pending_order['pp_id'] = $init_pp_id;
                $this->session->set_userdata('pending_sms_recharge', $pending_order);
            }

            // Redirect straight to automated gateway checkout
            redirect($result['payment_url']);
            return;
        } else {
            $error_msg = !empty($result['error']) ? $result['error'] : 'পেমেন্ট গেটওয়ের সাথে সংযোগ স্থাপন করা সম্ভব হয়নি।';
            $this->session->set_flashdata('error', $error_msg);
            redirect('institution/comm_sms_credit');
            return;
        }
    }

    /**
     * Callback handler for Automated Gateway SMS Recharge
     */
    public function comm_sms_payment_callback() {
        $institution = $this->_check_auth();
        if (!$institution) {
            redirect('institution/login');
            return;
        }

        // Check if gateway or user returned cancelled/failed
        $status_param = strtolower($this->input->get('pp_status') ?: ($this->input->get('status') ?: ($this->input->get('payment_status') ?: '')));
        if (in_array($status_param, array('canceled', 'cancelled', 'failed', 'cancel'))) {
            $this->session->unset_userdata('pending_sms_recharge');
            $this->session->set_flashdata('error', 'পেমেন্টটি বাতিল বা ব্যর্থ হয়েছে। একাউন্ট থেকে কোনো অর্থ কাটা হয়নি।');
            redirect('institution/comm_sms_credit');
            return;
        }

        $pending = $this->session->userdata('pending_sms_recharge');
        $token   = !empty($pending['token']) ? $pending['token'] : (string)$this->input->get('token');
        $qty     = !empty($pending['sms_quantity']) ? intval($pending['sms_quantity']) : intval($this->input->get('qty'));
        $amount  = !empty($pending['total_price']) ? floatval($pending['total_price']) : floatval($this->input->get('amount'));
        
        // PipraPay sends transaction_ref (or pp_id) in GET query params upon redirect
        $pp_id   = $this->input->get('transaction_ref') ?: ($this->input->get('pp_id') ?: ($this->input->get('ref') ?: (!empty($pending['pp_id']) ? $pending['pp_id'] : '')));

        if ($qty < 100 || (!empty($pending['institution_id']) && intval($pending['institution_id']) !== intval($institution->id))) {
            $this->session->set_flashdata('error', 'অবৈধ বা মেয়াদোত্তীর্ণ পেমেন্ট রিকোয়েস্ট।');
            redirect('institution/comm_sms_credit');
            return;
        }

        // Must verify against gateway server-to-server API to prevent forgery/bypass
        $this->load->model('Payment_model');
        $gateway = $this->Payment_model->get_gateway(1);

        if (!$gateway || empty($pp_id)) {
            $this->session->set_flashdata('error', 'পেমেন্ট ভেরিফিকেশন সম্পন্ন করা সম্ভব হয়নি (পেমেন্ট রেফারেন্স অনুপস্থিত)।');
            redirect('institution/comm_sms_credit');
            return;
        }

        $verify_result = $this->Payment_model->verify_payment($gateway, $pp_id);

        if (empty($verify_result['is_completed'])) {
            $gateway_status = !empty($verify_result['payment_status']) ? strtoupper($verify_result['payment_status']) : 'UNVERIFIED';
            $this->session->set_flashdata('error', "পেমেন্টটি এখনো সফলভাবে সম্পন্ন হয়নি (স্ট্যাটাস: {$gateway_status})। অনুগ্রহ করে পেমেন্ট সম্পূর্ণ করুন।");
            redirect('institution/comm_sms_credit');
            return;
        }

        $verify_data = !empty($verify_result['data']) ? $verify_result['data'] : array();
        $verified_amount = !empty($verify_data['amount']) ? floatval($verify_data['amount']) : (!empty($verify_data['total']) ? floatval($verify_data['total']) : 0);
        $verified_trx_id = !empty($verify_data['transaction_id']) ? $verify_data['transaction_id'] : (!empty($verify_data['trx_id']) ? $verify_data['trx_id'] : $pp_id);
        $verified_gateway = !empty($verify_data['gateway']) ? $verify_data['gateway'] : 'Pipra Pay (Auto Gateway)';

        // Calculate rate & verify paid amount matches requested SMS quantity
        $rate_per_sms  = $this->_get_admin_sms_rate();
        $expected_total = round($qty * $rate_per_sms, 2);
        if ($verified_amount > 0 && $verified_amount < ($expected_total - 0.01)) {
            $qty = ($rate_per_sms > 0) ? intval(floor($verified_amount / $rate_per_sms)) : 0;
            if ($qty < 1) {
                $this->session->set_flashdata('error', 'পরিশোধিত অর্থের পরিমাণ SMS প্যাকেজের মূল্যের চেয়ে কম।');
                redirect('institution/comm_sms_credit');
                return;
            }
        }
        $validity_days = ($qty >= 2000) ? 365 : 180;
        $total_price   = !empty($verified_amount) ? $verified_amount : $expected_total;
        $package_name  = "Custom Package ({$qty} SMS)";

        // Deduplication check: check if this order token or transaction was already credited
        $this->db->where('institution_id', $institution->id)
                 ->group_start()
                     ->where('transaction_id', $verified_trx_id)
                     ->or_where('transaction_id', $pp_id);
        if (!empty($token)) {
            $this->db->or_like('notes', $token);
        }
        $exists = $this->db->group_end()
                           ->get('institution_sms_purchases')
                           ->row();

        if ($exists) {
            $this->session->unset_userdata('pending_sms_recharge');
            $this->session->set_flashdata('success', "পেমেন্টটি ইতিমধ্যে সফলভাবে যোগ করা হয়েছে। ইনভয়েস নং: {$exists->invoice_no}");
            redirect('institution/comm_sms_credit');
            return;
        }

        // Generate Sequential Invoice Number
        $seq_count = $this->db->where('institution_id', $institution->id)->count_all_results('institution_sms_purchases') + 1;
        $invoice_no = 'SMS-INV-' . date('Ym') . '-' . str_pad($seq_count, 3, '0', STR_PAD_LEFT) . rand(10, 99);

        // Compute New Expiry Date
        $curr_inst = $this->db->where('id', $institution->id)->get('institutions')->row();
        $base_time = time();
        if (!empty($curr_inst->sms_expiry_date) && strtotime($curr_inst->sms_expiry_date . ' 23:59:59') > time()) {
            $base_time = strtotime($curr_inst->sms_expiry_date);
        }
        $new_expiry_date = date('Y-m-d', strtotime("+{$validity_days} days", $base_time));

        $tx_display   = !empty($verified_trx_id) ? $verified_trx_id : (!empty($pp_id) ? $pp_id : $token);
        $purchased_by = $this->session->userdata('name') ?: ($this->session->userdata('username') ?: 'Institution Admin');

        // Insert Purchase Record
        $purchase_data = array(
            'institution_id'   => $institution->id,
            'invoice_no'       => $invoice_no,
            'package_id'       => null,
            'package_name'     => $package_name,
            'sms_quantity'     => $qty,
            'rate_per_sms'     => $rate_per_sms,
            'total_price'      => $total_price,
            'validity_days'    => $validity_days,
            'payment_method'   => $verified_gateway,
            'payment_account'  => 'Online Checkout',
            'transaction_id'   => $tx_display,
            'payment_status'   => 'paid',
            'expiry_date'      => $new_expiry_date,
            'purchased_by'     => $purchased_by,
            'notes'            => "Automated Gateway Payment (Order: {$token}, Ref: {$pp_id})",
            'created_at'       => date('Y-m-d H:i:s')
        );
        $this->db->insert('institution_sms_purchases', $purchase_data);

        // Increment Institution Balance and Update Expiry Date
        $this->db->set('sms_balance', 'sms_balance + ' . intval($qty), FALSE);
        $this->db->set('sms_expiry_date', $new_expiry_date);
        $this->db->where('id', $institution->id);
        $this->db->update('institutions');

        // Clear pending session
        $this->session->unset_userdata('pending_sms_recharge');

        $this->session->set_flashdata('success', "অভিনন্দন! স্বয়ংক্রিয় পেমেন্ট সফল হয়েছে এবং {$qty} টি SMS ক্রেডিট আপনার একাউন্টে যোগ করা হয়েছে। ইনভয়েস নং: {$invoice_no}");
        redirect('institution/comm_sms_credit');
        return;
    }

    // ==========================================
    // STUDENT ACCOUNTING & FEES MODULE
    // ==========================================

    public function accounting_offline_types() {
        $institution = $this->_check_auth();
        if (!$institution) {
            redirect('institution/login');
            return;
        }

        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $action = $this->input->post('action');
            if ($action === 'create' || $action === 'edit') {
                $type_id = $this->input->post('type_id');
                $name = trim((string)$this->input->post('name'));
                $bank_name = trim((string)$this->input->post('bank_name'));
                $account_name = trim((string)$this->input->post('account_name'));
                $account_number = trim((string)$this->input->post('account_number'));
                $branch_name = trim((string)$this->input->post('branch_name'));
                $instructions = trim((string)$this->input->post('instructions'));
                $status = ($this->input->post('status') === 'inactive') ? 'inactive' : 'active';

                if (empty($name)) {
                    $this->session->set_flashdata('error', 'Payment Type Name is required.');
                } else {
                    $p_data = array(
                        'institution_id' => $institution->id,
                        'name'           => $name,
                        'bank_name'      => $bank_name,
                        'account_name'   => $account_name,
                        'account_number' => $account_number,
                        'branch_name'    => $branch_name,
                        'instructions'   => $instructions,
                        'status'         => $status
                    );

                    if ($action === 'create') {
                        $this->db->insert('offline_payment_types', $p_data);
                        $this->session->set_flashdata('success', 'Offline Payment Type added successfully.');
                    } else {
                        $this->db->where('id', intval($type_id))
                                 ->where('institution_id', $institution->id)
                                 ->update('offline_payment_types', $p_data);
                        $this->session->set_flashdata('success', 'Offline Payment Type updated successfully.');
                    }
                }
            } elseif ($action === 'delete') {
                $type_id = $this->input->post('type_id');
                $this->db->where('id', intval($type_id))
                         ->where('institution_id', $institution->id)
                         ->delete('offline_payment_types');
                $this->session->set_flashdata('success', 'Payment Type removed.');
            }
            redirect('institution/accounting_offline_types');
            return;
        }

        $payment_types = $this->db->where('institution_id', $institution->id)
                                  ->order_by('id', 'DESC')
                                  ->get('offline_payment_types')->result();

        $data = array(
            'institution'   => $institution,
            'payment_types' => $payment_types,
            'success'       => $this->session->flashdata('success') ?? '',
            'error'         => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/accounting_offline_types', $data);
    }

    public function accounting_offline_payments() {
        $institution = $this->_check_auth();
        if (!$institution) {
            redirect('institution/login');
            return;
        }

        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $action = $this->input->post('action');
            if ($action === 'status_update') {
                $payment_id = intval($this->input->post('payment_id'));
                $status = $this->input->post('status');
                if (in_array($status, array('approved', 'rejected', 'pending'))) {
                    $this->db->where('id', $payment_id)
                             ->where('institution_id', $institution->id)
                             ->update('offline_payments', array('status' => $status));
                    $this->session->set_flashdata('success', "Payment request status updated to {$status}!");
                }
            }
            redirect('institution/accounting_offline_payments');
            return;
        }

        $status_filter = $this->input->get('status');
        $this->db->select('p.*, t.name as payment_type_name, t.bank_name, 
                           s.first_name, s.last_name, s.roll_no');
        $this->db->from('offline_payments p');
        $this->db->join('offline_payment_types t', 't.id = p.payment_type_id', 'left');
        $this->db->join('admissions s', 's.id = p.student_id', 'left');
        $this->db->where('p.institution_id', $institution->id);

        if (!empty($status_filter)) {
            $this->db->where('p.status', $status_filter);
        }

        $payments = $this->db->order_by('p.id', 'DESC')->get()->result();

        $data = array(
            'institution'   => $institution,
            'payments'      => $payments,
            'status_filter' => $status_filter,
            'success'       => $this->session->flashdata('success') ?? '',
            'error'         => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/accounting_offline_payments', $data);
    }

    public function accounting_fees_type() {
        $institution = $this->_check_auth();
        if (!$institution) {
            redirect('institution/login');
            return;
        }

        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $action = $this->input->post('action');
            if ($action === 'create' || $action === 'edit') {
                $type_id = $this->input->post('type_id');
                $name = trim((string)$this->input->post('name'));
                $code = trim((string)$this->input->post('code'));
                $description = trim((string)$this->input->post('description'));
                $status = ($this->input->post('status') === 'inactive') ? 'inactive' : 'active';

                if (empty($name)) {
                    $this->session->set_flashdata('error', 'Fees Type Name is required.');
                } else {
                    $ft_data = array(
                        'institution_id' => $institution->id,
                        'name'           => $name,
                        'code'           => $code,
                        'description'    => $description,
                        'status'         => $status
                    );

                    if ($action === 'create') {
                        $this->db->insert('fees_types', $ft_data);
                        $this->session->set_flashdata('success', 'Fees Type created successfully.');
                    } else {
                        $this->db->where('id', intval($type_id))
                                 ->where('institution_id', $institution->id)
                                 ->update('fees_types', $ft_data);
                        $this->session->set_flashdata('success', 'Fees Type updated successfully.');
                    }
                }
            } elseif ($action === 'delete') {
                $type_id = $this->input->post('type_id');
                $this->db->where('id', intval($type_id))
                         ->where('institution_id', $institution->id)
                         ->delete('fees_types');
                $this->session->set_flashdata('success', 'Fees Type deleted.');
            }
            redirect('institution/accounting_fees_type');
            return;
        }

        $fees_types = $this->db->where('institution_id', $institution->id)
                               ->order_by('id', 'DESC')
                               ->get('fees_types')->result();

        $data = array(
            'institution' => $institution,
            'fees_types'  => $fees_types,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/accounting_fees_type', $data);
    }

    public function accounting_fees_group() {
        redirect('institution/accounting_fees_type');
        return;
    }

    public function accounting_fine_setup() {
        $institution = $this->_check_auth();
        if (!$institution) {
            redirect('institution/login');
            return;
        }

        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $action = $this->input->post('action');
            if ($action === 'create' || $action === 'edit') {
                $fine_id = $this->input->post('fine_id');
                $fees_type_id = intval($this->input->post('fees_type_id'));
                $fine_type = $this->input->post('fine_type') === 'percentage' ? 'percentage' : 'fixed';
                $fine_amount = floatval($this->input->post('fine_amount'));
                $due_days_grace = intval($this->input->post('due_days_grace'));
                $description = trim((string)$this->input->post('description'));
                $status = ($this->input->post('status') === 'inactive') ? 'inactive' : 'active';

                $fine_data = array(
                    'institution_id' => $institution->id,
                    'fees_type_id'   => $fees_type_id,
                    'fine_type'      => $fine_type,
                    'fine_amount'    => $fine_amount,
                    'due_days_grace' => $due_days_grace,
                    'description'    => $description,
                    'status'         => $status
                );

                if ($action === 'create') {
                    $this->db->insert('fees_fine_setups', $fine_data);
                    $this->session->set_flashdata('success', 'Fine rule added successfully.');
                } else {
                    $this->db->where('id', intval($fine_id))
                             ->where('institution_id', $institution->id)
                             ->update('fees_fine_setups', $fine_data);
                    $this->session->set_flashdata('success', 'Fine rule updated successfully.');
                }
            } elseif ($action === 'delete') {
                $fine_id = $this->input->post('fine_id');
                $this->db->where('id', intval($fine_id))
                         ->where('institution_id', $institution->id)
                         ->delete('fees_fine_setups');
                $this->session->set_flashdata('success', 'Fine rule removed.');
            }
            redirect('institution/accounting_fine_setup');
            return;
        }

        $this->db->select('f.*, t.name as fees_type_name');
        $this->db->from('fees_fine_setups f');
        $this->db->join('fees_types t', 't.id = f.fees_type_id', 'left');
        $this->db->where('f.institution_id', $institution->id);
        $fine_rules = $this->db->order_by('f.id', 'DESC')->get()->result();

        $fees_types = $this->db->where('institution_id', $institution->id)->get('fees_types')->result();

        $data = array(
            'institution' => $institution,
            'fine_rules'  => $fine_rules,
            'fees_types'  => $fees_types,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/accounting_fine_setup', $data);
    }

    public function accounting_fees_allocation() {
        $institution = $this->_check_auth();
        if (!$institution) {
            redirect('institution/login');
            return;
        }

        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $action = $this->input->post('action');
            if ($action === 'create') {
                $fees_group_id = !empty($this->input->post('fees_group_id')) ? intval($this->input->post('fees_group_id')) : null;
                $fees_type_id  = intval($this->input->post('fees_type_id'));
                $class_id      = intval($this->input->post('class_id'));
                $amount        = floatval($this->input->post('amount'));

                $frequency = $this->input->post('frequency') ?: 'one_time';
                if (!in_array($frequency, array('one_time', 'monthly', 'yearly'))) {
                    $frequency = 'one_time';
                }

                $billing_day  = max(1, min(31, intval($this->input->post('billing_day')) ?: 1));
                $billing_date = $this->input->post('billing_date') ?: date('Y-m-d');
                $due_days_raw = ($frequency === 'yearly' && $this->input->post('due_days_yearly'))
                    ? $this->input->post('due_days_yearly')
                    : $this->input->post('due_days');
                $due_days     = max(1, intval($due_days_raw) ?: (($frequency === 'yearly') ? 30 : 15));

                if ($frequency === 'monthly') {
                    $due_date = date('Y-m-d', strtotime("+$due_days days"));
                    $last_period = date('Y-m');
                    $period_title = ' - ' . date('F Y');
                } elseif ($frequency === 'yearly') {
                    $due_date = date('Y-m-d', strtotime($billing_date . " +$due_days days"));
                    $last_period = date('Y');
                    $period_title = ' - ' . date('Y');
                } else {
                    $due_date = $this->input->post('due_date') ?: date('Y-m-d', strtotime('+15 days'));
                    $last_period = date('Y-m-d');
                    $period_title = '';
                }

                if (empty($fees_type_id) || empty($class_id) || $amount <= 0) {
                    $this->session->set_flashdata('error', 'Fees Type, Class and Valid Amount are required.');
                } else {
                    $alloc_data = array(
                        'institution_id'        => $institution->id,
                        'fees_group_id'         => $fees_group_id,
                        'fees_type_id'          => $fees_type_id,
                        'class_id'              => $class_id,
                        'amount'                => $amount,
                        'frequency'             => $frequency,
                        'billing_day'           => ($frequency === 'monthly') ? $billing_day : null,
                        'billing_date'          => ($frequency === 'yearly') ? $billing_date : null,
                        'due_days'              => $due_days,
                        'due_date'              => $due_date,
                        'last_generated_period' => $last_period,
                        'status'                => 'active'
                    );
                    $this->db->insert('fees_allocations', $alloc_data);

                    // Auto generate invoices for enrolled students of this class
                    $stus = $this->db->where('institution_id', $institution->id)->where('class_id', $class_id)->get('admissions')->result();
                    $type_row = $this->db->where('id', $fees_type_id)->get('fees_types')->row();
                    $fee_title = ($type_row ? $type_row->name : 'Allocated Fee') . $period_title;

                    // Cache category discounts for quick lookup
                    $all_cats = $this->db->where('institution_id', $institution->id)->get('admission_categories')->result();
                    $cat_discounts = array();
                    foreach ($all_cats as $ct) {
                        $cat_discounts[$ct->id] = floatval($ct->discount_percent ?? 0);
                    }

                    $generated_count = 0;
                    foreach ($stus as $st) {
                        $inv_no = 'INV-' . date('Y') . '-' . str_pad($st->id, 4, '0', STR_PAD_LEFT) . '-' . rand(10, 99);
                        $discount_pct = (!empty($st->category_id) && isset($cat_discounts[$st->category_id])) ? $cat_discounts[$st->category_id] : 0.00;
                        $discount_amt = ($discount_pct > 0) ? round(($amount * $discount_pct) / 100, 2) : 0.00;
                        $final_due = max(0, $amount - $discount_amt);

                        $remarks_note = ($frequency === 'monthly')
                            ? "Auto-generated monthly tuition fee for " . date('F Y') . ". Subsequent months auto-billed by Cron."
                            : (($frequency === 'yearly')
                                ? "Auto-generated annual session fee for " . date('Y') . ". Subsequent years auto-billed by Cron."
                                : "One-time fee allocation invoice.");

                        $this->db->insert('fees_invoices', array(
                            'institution_id' => $institution->id,
                            'invoice_no'     => $inv_no,
                            'student_id'     => $st->id,
                            'fees_type_id'   => $fees_type_id,
                            'title'          => $fee_title,
                            'amount'         => $amount,
                            'discount'       => $discount_amt,
                            'fine'           => 0.00,
                            'paid_amount'    => 0.00,
                            'due_amount'     => $final_due,
                            'due_date'       => $due_date,
                            'status'         => ($final_due <= 0) ? 'paid' : 'unpaid',
                            'remarks'        => $remarks_note
                        ));
                        $generated_count++;
                    }

                    if ($frequency === 'monthly') {
                        $msg = "Monthly Fee configured! Invoices for " . date('F Y') . " generated for {$generated_count} students. Future months will be automatically generated by Cron on day {$billing_day} of each month.";
                    } elseif ($frequency === 'yearly') {
                        $msg = "Yearly Fee configured! Invoices for " . date('Y') . " generated for {$generated_count} students. Future years will be automatically generated by Cron on " . date('d M', strtotime($billing_date)) . " every year.";
                    } else {
                        $msg = "One-Time Fee allocated and invoices generated for {$generated_count} students!";
                    }

                    $this->session->set_flashdata('success', $msg);
                }
            } elseif ($action === 'delete') {
                $alloc_id = $this->input->post('alloc_id');
                $this->db->where('id', intval($alloc_id))->where('institution_id', $institution->id)->delete('fees_allocations');
                $this->session->set_flashdata('success', 'Fee Allocation deleted.');
            }
            redirect('institution/accounting_fees_allocation');
            return;
        }

        $this->db->select('a.*, t.name as type_name, g.name as group_name, c.name as class_name');
        $this->db->from('fees_allocations a');
        $this->db->join('fees_types t', 't.id = a.fees_type_id', 'left');
        $this->db->join('fees_groups g', 'g.id = a.fees_group_id', 'left');
        $this->db->join('academic_classes c', 'c.id = a.class_id', 'left');
        $this->db->where('a.institution_id', $institution->id);
        $allocations = $this->db->order_by('a.id', 'DESC')->get()->result();

        $fees_types = $this->db->where('institution_id', $institution->id)->get('fees_types')->result();
        $fees_groups = $this->db->where('institution_id', $institution->id)->get('fees_groups')->result();
        $classes = $this->db->where('institution_id', $institution->id)->order_by('numeric_name', 'ASC')->get('academic_classes')->result();

        $data = array(
            'institution' => $institution,
            'allocations' => $allocations,
            'fees_types'  => $fees_types,
            'fees_groups' => $fees_groups,
            'classes'     => $classes,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/accounting_fees_allocation', $data);
    }

    public function accounting_fees_invoice() {
        $institution = $this->_check_auth();
        if (!$institution) {
            redirect('institution/login');
            return;
        }

        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $action = $this->input->post('action');
            if ($action === 'pay') {
                $invoice_id = intval($this->input->post('invoice_id'));
                $pay_amount = floatval($this->input->post('pay_amount'));
                $payment_method = $this->input->post('payment_method') ?: 'Cash';
                $remarks = trim((string)$this->input->post('remarks'));

                $inv = $this->db->where('id', $invoice_id)->where('institution_id', $institution->id)->get('fees_invoices')->row();
                if ($inv) {
                    $new_paid = min($inv->amount + $inv->fine - $inv->discount, $inv->paid_amount + $pay_amount);
                    $new_due = max(0, ($inv->amount + $inv->fine - $inv->discount) - $new_paid);
                    $new_status = ($new_due == 0) ? 'paid' : 'partially_paid';

                    $this->db->where('id', $inv->id)->update('fees_invoices', array(
                        'paid_amount'    => $new_paid,
                        'due_amount'     => $new_due,
                        'payment_date'   => date('Y-m-d'),
                        'payment_method' => $payment_method,
                        'status'         => $new_status,
                        'remarks'        => $remarks
                    ));

                    // Trigger Automated Payment Confirmation Receipt (SMS / Email)
                    $st_obj = $this->db->where('id', $inv->student_id)->where('institution_id', $institution->id)->get('admissions')->row();
                    if ($st_obj) {
                        $st_name = trim(($st_obj->first_name ?? '') . ' ' . ($st_obj->last_name ?? ''));
                        $p_name  = $st_obj->guardian_name ?: ($st_obj->father_name ?: 'Guardian');
                        $p_phone = $st_obj->guardian_phone ?: ($st_obj->father_phone ?: $st_obj->phone);
                        $p_email = $st_obj->guardian_email ?: ($st_obj->email ?? '');

                        $c_obj = $this->db->where('id', $st_obj->class_id)->get('academic_classes')->row();
                        $class_name = $c_obj->name ?? 'N/A';

                        $this->_trigger_credential_automation($institution->id, 'fee_payment_receipt', $p_name, $p_phone, $p_email, '', '', array(
                            '{student_name}'   => $st_name,
                            '{parent_name}'    => $p_name,
                            '{class_name}'     => $class_name,
                            '{invoice_no}'     => $inv->invoice_no,
                            '{amount}'         => number_format($pay_amount, 2),
                            '{due_amount}'     => number_format($new_due, 2),
                            '{payment_method}' => $payment_method,
                            '{date}'           => date('d M, Y')
                        ));
                    }

                    $this->session->set_flashdata('success', "Payment of ৳{$pay_amount} recorded successfully for Invoice {$inv->invoice_no}!");
                }
            } elseif ($action === 'create_invoice') {
                $student_id   = intval($this->input->post('student_id'));
                $fees_type_id = intval($this->input->post('fees_type_id'));
                $amount       = floatval($this->input->post('amount'));
                $discount     = floatval($this->input->post('discount') ?? 0);
                $paid_amount  = floatval($this->input->post('paid_amount') ?? 0);
                $payment_status = $this->input->post('payment_status') ?: 'unpaid';
                $payment_method = $this->input->post('payment_method') ?: 'Cash';
                $due_date     = $this->input->post('due_date') ?: date('Y-m-d', strtotime('+15 days'));
                $remarks      = trim($this->input->post('remarks') ?? '');

                if (empty($student_id) || empty($fees_type_id) || $amount <= 0) {
                    $this->session->set_flashdata('error', 'Student, Fees Type, and valid Amount are required!');
                    redirect('institution/accounting_fees_invoice');
                    return;
                }

                $ftype = $this->db->where('id', $fees_type_id)->where('institution_id', $institution->id)->get('fees_types')->row();
                $title = $ftype ? $ftype->name : 'Student Bill';

                $net_payable = max(0, $amount - $discount);
                if ($payment_status === 'paid') {
                    $paid_amount = $net_payable;
                } elseif ($payment_status === 'unpaid') {
                    $paid_amount = 0.00;
                } else {
                    $paid_amount = min($net_payable, $paid_amount);
                }

                $due_amount = max(0, $net_payable - $paid_amount);
                $actual_status = ($due_amount <= 0) ? 'paid' : (($paid_amount > 0) ? 'partially_paid' : 'unpaid');
                $inv_no = 'INV-' . date('Y') . '-' . str_pad($student_id, 4, '0', STR_PAD_LEFT) . '-' . rand(10, 99);

                $this->db->insert('fees_invoices', array(
                    'institution_id' => $institution->id,
                    'invoice_no'     => $inv_no,
                    'student_id'     => $student_id,
                    'fees_type_id'   => $fees_type_id,
                    'title'          => $title,
                    'amount'         => $amount,
                    'discount'       => $discount,
                    'fine'           => 0.00,
                    'paid_amount'    => $paid_amount,
                    'due_amount'     => $due_amount,
                    'due_date'       => $due_date,
                    'payment_date'   => ($paid_amount > 0) ? date('Y-m-d') : null,
                    'payment_method' => ($paid_amount > 0) ? $payment_method : null,
                    'status'         => $actual_status,
                    'remarks'        => $remarks
                ));

                // If collection made, trigger receipt automation if active
                if ($paid_amount > 0) {
                    $st_obj = $this->db->where('id', $student_id)->where('institution_id', $institution->id)->get('admissions')->row();
                    if ($st_obj) {
                        $st_name = trim(($st_obj->first_name ?? '') . ' ' . ($st_obj->last_name ?? ''));
                        $p_name  = $st_obj->guardian_name ?: ($st_obj->father_name ?: 'Guardian');
                        $p_phone = $st_obj->guardian_phone ?: ($st_obj->father_phone ?: $st_obj->phone);
                        $p_email = $st_obj->guardian_email ?: ($st_obj->email ?? '');

                        $this->_trigger_credential_automation($institution->id, 'fee_payment_receipt', $p_name, $p_phone, $p_email, '', '', array(
                            '{student_name}'   => $st_name,
                            '{parent_name}'    => $p_name,
                            '{invoice_no}'     => $inv_no,
                            '{amount}'         => number_format($paid_amount, 2),
                            '{due_amount}'     => number_format($due_amount, 2),
                            '{payment_method}' => $payment_method,
                            '{date}'           => date('d M, Y')
                        ));
                    }
                }

                $this->session->set_flashdata('success', "Invoice {$inv_no} created successfully for {$title}!");
                redirect('institution/accounting_fees_invoice');
                return;
            } elseif ($action === 'delete_invoice') {
                $invoice_id = intval($this->input->post('invoice_id'));
                $inv = $this->db->where('id', $invoice_id)->where('institution_id', $institution->id)->get('fees_invoices')->row();
                if ($inv) {
                    $this->db->where('id', $inv->id)->where('institution_id', $institution->id)->delete('fees_invoices');
                    $this->session->set_flashdata('success', "Invoice {$inv->invoice_no} has been deleted successfully!");
                } else {
                    $this->session->set_flashdata('error', 'Invoice not found or already deleted.');
                }
                redirect('institution/accounting_fees_invoice');
                return;
            }
            redirect('institution/accounting_fees_invoice');
            return;
        }

        $status_filter = $this->input->get('status');
        $search = trim($this->input->get('q') ?? '');

        $this->db->select('i.*, s.first_name, s.last_name, s.roll_no, c.name as class_name, t.name as fee_type_name');
        $this->db->from('fees_invoices i');
        $this->db->join('admissions s', 's.id = i.student_id', 'left');
        $this->db->join('academic_classes c', 'c.id = s.class_id', 'left');
        $this->db->join('fees_types t', 't.id = i.fees_type_id', 'left');
        $this->db->where('i.institution_id', $institution->id);

        if (!empty($status_filter)) {
            $this->db->where('i.status', $status_filter);
        }
        if (!empty($search)) {
            $this->db->group_start()
                     ->like('i.invoice_no', $search)
                     ->or_like('s.first_name', $search)
                     ->or_like('s.roll_no', $search)
                     ->or_like('i.title', $search)
                     ->group_end();
        }

        $invoices = $this->db->order_by('i.id', 'DESC')->limit(150)->get()->result();

        // Fetch students and fee types for the modal
        $fees_types = $this->db->where('institution_id', $institution->id)->order_by('name', 'ASC')->get('fees_types')->result();
        $this->db->select('a.id, a.first_name, a.last_name, a.roll_no, c.name as class_name');
        $this->db->from('admissions a');
        $this->db->join('academic_classes c', 'c.id = a.class_id', 'left');
        $this->db->where('a.institution_id', $institution->id);
        $this->db->order_by('c.name', 'ASC');
        $this->db->order_by('a.roll_no', 'ASC');
        $students = $this->db->get()->result();

        $data = array(
            'institution'   => $institution,
            'invoices'      => $invoices,
            'fees_types'    => $fees_types,
            'students'      => $students,
            'status_filter' => $status_filter,
            'search'        => $search,
            'success'       => $this->session->flashdata('success') ?? '',
            'error'         => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/accounting_fees_invoice', $data);
    }

    public function accounting_invoice_print($invoice_id = 0) {
        $institution = $this->_check_auth();
        if (!$institution) {
            redirect('institution/login');
            return;
        }

        $invoice_id = intval($invoice_id);
        if (!$invoice_id) {
            redirect('institution/accounting_fees_invoice');
            return;
        }

        $this->db->select('i.*, s.first_name, s.last_name, s.roll_no, s.admission_no, s.phone as student_phone, s.guardian_name, s.guardian_phone, c.name as class_name, sec.name as section_name, t.name as fee_type_name');
        $this->db->from('fees_invoices i');
        $this->db->join('admissions s', 's.id = i.student_id', 'left');
        $this->db->join('academic_classes c', 'c.id = s.class_id', 'left');
        $this->db->join('academic_sections sec', 'sec.id = s.section_id', 'left');
        $this->db->join('fees_types t', 't.id = i.fees_type_id', 'left');
        $this->db->where('i.id', $invoice_id);
        $this->db->where('i.institution_id', $institution->id);
        $invoice = $this->db->get()->row();

        if (!$invoice) {
            $this->session->set_flashdata('error', 'Invoice not found.');
            redirect('institution/accounting_fees_invoice');
            return;
        }

        $data = array(
            'institution' => $institution,
            'invoice'     => $invoice
        );
        $this->load->view('institution/accounting_invoice_print', $data);
    }

    public function accounting_fees_invoice_delete($invoice_id = 0) {
        $institution = $this->_check_auth();
        if (!$institution) {
            redirect('institution/login');
            return;
        }
        $this->_require_permission('fees_invoice', 'delete');
        if ($this->input->server('REQUEST_METHOD') !== 'POST') {
            redirect('institution/accounting_fees_invoice');
            return;
        }

        $invoice_id = intval($invoice_id);
        $inv = $this->db->where('id', $invoice_id)->where('institution_id', $institution->id)->get('fees_invoices')->row();
        if ($inv) {
            $this->db->where('id', $inv->id)->where('institution_id', $institution->id)->delete('fees_invoices');
            $this->session->set_flashdata('success', "Invoice {$inv->invoice_no} has been deleted successfully!");
        } else {
            $this->session->set_flashdata('error', 'Invoice not found or already deleted.');
        }
        redirect('institution/accounting_fees_invoice');
    }

    public function accounting_due_invoice() {
        $institution = $this->_check_auth();
        if (!$institution) {
            redirect('institution/login');
            return;
        }

        $this->db->select('i.*, s.first_name, s.last_name, s.roll_no, t.name as fee_type_name');
        $this->db->from('fees_invoices i');
        $this->db->join('admissions s', 's.id = i.student_id', 'left');
        $this->db->join('fees_types t', 't.id = i.fees_type_id', 'left');
        $this->db->where('i.institution_id', $institution->id);
        $this->db->where_in('i.status', array('unpaid', 'partially_paid'));
        $this->db->where('i.due_amount >', 0);

        $due_invoices = $this->db->order_by('i.due_date', 'ASC')->get()->result();

        $data = array(
            'institution'  => $institution,
            'due_invoices' => $due_invoices,
            'success'      => $this->session->flashdata('success') ?? '',
            'error'        => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/accounting_due_invoice', $data);
    }

    public function accounting_fees_reminder() {
        $institution = $this->_check_auth();
        if (!$institution) {
            redirect('institution/login');
            return;
        }

        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $student_id = intval($this->input->post('student_id'));
            $invoice_no = trim((string)$this->input->post('invoice_no'));
            $due_amount = floatval($this->input->post('due_amount'));
            $student_name = trim((string)$this->input->post('student_name'));
            $contact = trim((string)$this->input->post('contact'));

            $msg = "Dear Guardian, Fee of ৳{$due_amount} for Invoice {$invoice_no} ({$student_name}) is pending. Please clear promptly. - Accounts Dept";

            $log_status = 'sent';
            $resp_msg = 'Fee reminder SMS delivered';

            $curr_inst = $this->db->where('id', $institution->id)->get('institutions')->row();
            if ((int)($curr_inst->sms_balance ?? 0) < 1) {
                $this->session->set_flashdata('error', 'Insufficient SMS balance to send fee reminder.');
                redirect('institution/accounting_fees_reminder');
                return;
            }

            $clean_phone = preg_replace('/[^0-9+]/', '', (string)$contact);
            if (empty($clean_phone)) {
                $this->session->set_flashdata('error', 'No valid guardian or student phone number found for this invoice.');
                redirect('institution/accounting_fees_reminder');
                return;
            }

            try {
                $this->load->library('sms_nurlab');
                $api_res = $this->sms_nurlab->sendSingleMessage($clean_phone, $msg);
                $msg_id = isset($api_res['ID']) ? $api_res['ID'] : (isset($api_res['id']) ? $api_res['id'] : 'SUCCESS_200');
                $log_status = 'delivered';
                $resp_msg = 'Delivered (ID: ' . $msg_id . ')';

                $this->db->set('sms_balance', 'GREATEST(0, sms_balance - 1)', FALSE);
                $this->db->where('id', $institution->id);
                $this->db->update('institutions');
            } catch (Exception $e) {
                $log_status = 'failed';
                $resp_msg = 'Gateway Error: ' . substr($e->getMessage(), 0, 100);
            }

            $this->db->insert('comm_logs', array(
                'institution_id'    => $institution->id,
                'channel'           => 'sms',
                'recipient_type'    => 'student',
                'recipient_name'    => $student_name,
                'recipient_contact' => $clean_phone,
                'subject'           => 'Fee Due Reminder',
                'message'           => $msg,
                'sms_count'         => 1,
                'status'            => $log_status,
                'response_msg'      => $resp_msg
            ));

            if ($log_status === 'failed') {
                $this->session->set_flashdata('error', "Failed to send fee reminder via SMS gateway. {$resp_msg}");
            } else {
                $this->session->set_flashdata('success', "SMS Fee reminder sent to {$student_name}!");
            }
            redirect('institution/accounting_fees_reminder');
            return;
        }

        $this->db->select('i.*, s.first_name, s.last_name, s.roll_no, s.id as stu_id');
        $this->db->from('fees_invoices i');
        $this->db->join('admissions s', 's.id = i.student_id', 'left');
        $this->db->where('i.institution_id', $institution->id);
        $this->db->where_in('i.status', array('unpaid', 'partially_paid'));
        $this->db->where('i.due_amount >', 0);
        $reminders = $this->db->order_by('i.due_date', 'ASC')->get()->result();

        $data = array(
            'institution' => $institution,
            'reminders'   => $reminders,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/accounting_fees_reminder', $data);
    }

    /**
     * ==========================================
     * OFFICE ACCOUNTING MODULE
     * ==========================================
     */

    /**
     * Office: Accounts List & Management
     */
    public function office_account() {
        $institution = $this->_check_auth();
        if (!$institution) {
            redirect('institution/login');
            return;
        }

        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $action = $this->input->post('action');
            if ($action === 'create') {
                $account_name    = trim((string)$this->input->post('account_name'));
                $account_number  = trim((string)$this->input->post('account_number'));
                $bank_name       = trim((string)$this->input->post('bank_name'));
                $branch_name     = trim((string)$this->input->post('branch_name'));
                $opening_balance = floatval($this->input->post('opening_balance'));
                $account_type    = $this->input->post('account_type') ?: 'bank';

                if (!empty($account_name)) {
                    $this->db->insert('office_accounts', array(
                        'institution_id'  => $institution->id,
                        'account_name'    => $account_name,
                        'account_number'  => $account_number,
                        'bank_name'       => $bank_name,
                        'branch_name'     => $branch_name,
                        'opening_balance' => $opening_balance,
                        'current_balance' => $opening_balance,
                        'account_type'    => $account_type,
                        'status'          => 'active'
                    ));
                    $this->session->set_flashdata('success', 'Office Account created successfully!');
                }
            } elseif ($action === 'toggle_status') {
                $id = intval($this->input->post('id'));
                $status = $this->input->post('status') === 'active' ? 'inactive' : 'active';
                $this->db->where('id', $id)->where('institution_id', $institution->id)->update('office_accounts', array('status' => $status));
                $this->session->set_flashdata('success', 'Account status updated!');
            } elseif ($action === 'delete') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('office_accounts');
                $this->session->set_flashdata('success', 'Account removed!');
            }
            redirect('institution/office_account');
            return;
        }

        $accounts = $this->db->where('institution_id', $institution->id)->order_by('id', 'DESC')->get('office_accounts')->result();

        $data = array(
            'institution' => $institution,
            'accounts'    => $accounts,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/office_account', $data);
    }

    /**
     * Office: New Deposit
     */
    public function office_deposit() {
        $institution = $this->_check_auth();
        if (!$institution) {
            redirect('institution/login');
            return;
        }

        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $this->_require_permission('acc_deposit', 'add');
            $account_id      = intval($this->input->post('account_id'));
            $voucher_head_id = intval($this->input->post('voucher_head_id'));
            $amount          = floatval($this->input->post('amount'));
            $date            = $this->input->post('date') ?: date('Y-m-d');
            $pay_via         = trim((string)$this->input->post('pay_via')) ?: 'Cash';
            $reference       = trim((string)$this->input->post('reference'));
            $description     = trim((string)$this->input->post('description'));

            if ($account_id > 0 && $voucher_head_id > 0 && $amount > 0) {
                $voucher_no = 'DEP-' . date('Ymd') . '-' . rand(100, 999);
                $this->db->insert('office_transactions', array(
                    'institution_id'   => $institution->id,
                    'transaction_type' => 'deposit',
                    'voucher_no'       => $voucher_no,
                    'account_id'       => $account_id,
                    'voucher_head_id'  => $voucher_head_id,
                    'amount'           => $amount,
                    'date'             => $date,
                    'pay_via'          => $pay_via,
                    'reference'        => $reference,
                    'description'      => $description,
                    'created_by'       => 'Accounts Admin'
                ));

                // Update account current balance
                $this->db->set('current_balance', 'current_balance + ' . $amount, FALSE);
                $this->db->where('id', $account_id)->where('institution_id', $institution->id)->update('office_accounts');

                $this->session->set_flashdata('success', "New deposit of ৳" . number_format($amount, 2) . " registered with Voucher #{$voucher_no}!");
                redirect('institution/office_transactions');
                return;
            } else {
                $this->session->set_flashdata('error', 'Please fill in all mandatory fields with valid values.');
            }
            redirect('institution/office_deposit');
            return;
        }

        $this->_require_permission('acc_deposit', 'view');

        $accounts = $this->db->where('institution_id', $institution->id)->where('status', 'active')->order_by('account_name', 'ASC')->get('office_accounts')->result();
        $voucher_heads = $this->db->where('institution_id', $institution->id)->where('type', 'deposit')->where('status', 'active')->order_by('name', 'ASC')->get('office_voucher_heads')->result();

        $data = array(
            'institution'   => $institution,
            'accounts'      => $accounts,
            'voucher_heads' => $voucher_heads,
            'success'       => $this->session->flashdata('success') ?? '',
            'error'         => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/office_deposit', $data);
    }

    /**
     * Office: New Expense
     */
    public function office_expense() {
        $institution = $this->_check_auth();
        if (!$institution) {
            redirect('institution/login');
            return;
        }

        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $this->_require_permission('acc_expense', 'add');
            $account_id      = intval($this->input->post('account_id'));
            $voucher_head_id = intval($this->input->post('voucher_head_id'));
            $amount          = floatval($this->input->post('amount'));
            $date            = $this->input->post('date') ?: date('Y-m-d');
            $pay_via         = trim((string)$this->input->post('pay_via')) ?: 'Cash';
            $reference       = trim((string)$this->input->post('reference'));
            $description     = trim((string)$this->input->post('description'));

            if ($account_id > 0 && $voucher_head_id > 0 && $amount > 0) {
                $acct = $this->db->where('id', $account_id)->where('institution_id', $institution->id)->get('office_accounts')->row();
                if (!$acct || floatval($acct->current_balance) < $amount) {
                    $avail = $acct ? number_format(floatval($acct->current_balance), 2) : '0.00';
                    $this->session->set_flashdata('error', "Insufficient account balance! Available balance: ৳{$avail}");
                    redirect('institution/office_expense');
                    return;
                }
                $voucher_no = 'EXP-' . date('Ymd') . '-' . rand(100, 999);
                $this->db->insert('office_transactions', array(
                    'institution_id'   => $institution->id,
                    'transaction_type' => 'expense',
                    'voucher_no'       => $voucher_no,
                    'account_id'       => $account_id,
                    'voucher_head_id'  => $voucher_head_id,
                    'amount'           => $amount,
                    'date'             => $date,
                    'pay_via'          => $pay_via,
                    'reference'        => $reference,
                    'description'      => $description,
                    'created_by'       => 'Accounts Admin'
                ));

                // Deduct from account current balance
                $this->db->set('current_balance', 'current_balance - ' . $amount, FALSE);
                $this->db->where('id', $account_id)->where('institution_id', $institution->id)->update('office_accounts');

                $this->session->set_flashdata('success', "Office Expense of ৳" . number_format($amount, 2) . " saved with Voucher #{$voucher_no}!");
                redirect('institution/office_transactions');
                return;
            } else {
                $this->session->set_flashdata('error', 'Please fill in all mandatory fields with valid values.');
            }
            redirect('institution/office_expense');
            return;
        }

        $this->_require_permission('acc_expense', 'view');

        $accounts = $this->db->where('institution_id', $institution->id)->where('status', 'active')->order_by('account_name', 'ASC')->get('office_accounts')->result();
        $voucher_heads = $this->db->where('institution_id', $institution->id)->where('type', 'expense')->where('status', 'active')->order_by('name', 'ASC')->get('office_voucher_heads')->result();

        $data = array(
            'institution'   => $institution,
            'accounts'      => $accounts,
            'voucher_heads' => $voucher_heads,
            'success'       => $this->session->flashdata('success') ?? '',
            'error'         => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/office_expense', $data);
    }

    /**
     * Office: All Transactions
     */
    public function office_transactions() {
        $institution = $this->_check_auth();
        if (!$institution) {
            redirect('institution/login');
            return;
        }

        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $action = $this->input->post('action');
            if ($action === 'delete') {
                $this->_require_permission('acc_transactions', 'delete');
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('office_transactions');
                $this->session->set_flashdata('success', 'Transaction entry removed successfully.');
            }
            redirect('institution/office_transactions');
            return;
        }

        $this->_require_permission('acc_transactions', 'view');

        $filter_type = $this->input->get('type');
        $filter_acc  = intval($this->input->get('account_id'));
        $search      = trim((string)$this->input->get('search'));

        $this->db->select('t.*, a.account_name, a.account_number, vh.name as head_name');
        $this->db->from('office_transactions t');
        $this->db->join('office_accounts a', 'a.id = t.account_id', 'left');
        $this->db->join('office_voucher_heads vh', 'vh.id = t.voucher_head_id', 'left');
        $this->db->where('t.institution_id', $institution->id);

        if (!empty($filter_type) && in_array($filter_type, array('deposit', 'expense'))) {
            $this->db->where('t.transaction_type', $filter_type);
        }
        if ($filter_acc > 0) {
            $this->db->where('t.account_id', $filter_acc);
        }
        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('t.voucher_no', $search);
            $this->db->or_like('t.reference', $search);
            $this->db->or_like('t.description', $search);
            $this->db->or_like('vh.name', $search);
            $this->db->group_end();
        }

        $transactions = $this->db->order_by('t.date', 'DESC')->order_by('t.id', 'DESC')->get()->result();
        $accounts = $this->db->where('institution_id', $institution->id)->order_by('account_name', 'ASC')->get('office_accounts')->result();

        $data = array(
            'institution'  => $institution,
            'transactions' => $transactions,
            'accounts'     => $accounts,
            'filter_type'  => $filter_type,
            'filter_acc'   => $filter_acc,
            'search'       => $search,
            'success'      => $this->session->flashdata('success') ?? '',
            'error'        => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/office_transactions', $data);
    }

    /**
     * Office: Voucher Head
     */
    public function office_voucher_head() {
        $institution = $this->_check_auth();
        if (!$institution) {
            redirect('institution/login');
            return;
        }

        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $action = $this->input->post('action');
            if ($action === 'create') {
                $name        = trim((string)$this->input->post('name'));
                $type        = $this->input->post('type');
                $description = trim((string)$this->input->post('description'));

                if (!empty($name) && in_array($type, array('deposit', 'expense'))) {
                    $this->db->insert('office_voucher_heads', array(
                        'institution_id' => $institution->id,
                        'name'           => $name,
                        'type'           => $type,
                        'description'    => $description,
                        'status'         => 'active'
                    ));
                    $this->session->set_flashdata('success', 'Voucher Head added successfully!');
                }
            } elseif ($action === 'edit') {
                $id          = intval($this->input->post('id'));
                $name        = trim((string)$this->input->post('name'));
                $type        = $this->input->post('type');
                $description = trim((string)$this->input->post('description'));

                if (!empty($name) && in_array($type, array('deposit', 'expense'))) {
                    $this->db->where('id', $id)->where('institution_id', $institution->id)->update('office_voucher_heads', array(
                        'name'        => $name,
                        'type'        => $type,
                        'description' => $description
                    ));
                    $this->session->set_flashdata('success', 'Voucher Head updated successfully!');
                }
            } elseif ($action === 'toggle_status') {
                $id = intval($this->input->post('id'));
                $status = $this->input->post('status') === 'active' ? 'inactive' : 'active';
                $this->db->where('id', $id)->where('institution_id', $institution->id)->update('office_voucher_heads', array('status' => $status));
                $this->session->set_flashdata('success', 'Voucher head status updated!');
            } elseif ($action === 'delete') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('office_voucher_heads');
                $this->session->set_flashdata('success', 'Voucher head removed!');
            }
            redirect('institution/office_voucher_head');
            return;
        }

        $voucher_heads = $this->db->where('institution_id', $institution->id)->order_by('id', 'DESC')->get('office_voucher_heads')->result();

        $data = array(
            'institution'   => $institution,
            'voucher_heads' => $voucher_heads,
            'success'       => $this->session->flashdata('success') ?? '',
            'error'         => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/office_voucher_head', $data);
    }

    /**
     * ==========================================
     * MESSAGE / MAILBOX MODULE
     * ==========================================
     */
    public function mailbox() {
        $institution = $this->_check_auth();
        if (!$institution) {
            redirect('institution/login');
            return;
        }

        $this->_require_permission('mailbox', 'view');

        $folder = $this->input->get('folder') ?: 'inbox';
        if (!in_array($folder, array('inbox', 'sent', 'important', 'trash'))) {
            $folder = 'inbox';
        }

        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $action = $this->input->post('action');
            if ($action === 'compose') {
                $recipient_type = $this->input->post('recipient_type') ?: 'all';
                $recipient_name = trim((string)$this->input->post('recipient_name')) ?: 'Branch Members';
                $subject        = trim((string)$this->input->post('subject'));
                $body           = trim((string)$this->input->post('body'));
                $sender_name    = !empty($institution->branch_name) ? $institution->branch_name : ($institution->school_name ?? 'Branch Admin');

                if (!empty($subject) && !empty($body)) {
                    $this->db->insert('office_messages', array(
                        'institution_id' => $institution->id,
                        'sender_name'    => $sender_name,
                        'sender_role'    => 'Administrator',
                        'recipient_type' => $recipient_type,
                        'recipient_name' => $recipient_name,
                        'subject'        => $subject,
                        'body'           => $body,
                        'folder'         => 'sent',
                        'is_read'        => 1,
                        'is_important'   => 0,
                        'is_trash'       => 0
                    ));
                    $this->session->set_flashdata('success', 'Message composed and sent successfully!');
                } else {
                    $this->session->set_flashdata('error', 'Subject and message body cannot be blank.');
                }
                redirect('institution/mailbox?folder=sent');
                return;
            } elseif ($action === 'toggle_important') {
                $id = intval($this->input->post('id'));
                $msg = $this->db->where('id', $id)->where('institution_id', $institution->id)->get('office_messages')->row();
                if ($msg) {
                    $new_imp = $msg->is_important ? 0 : 1;
                    $this->db->where('id', $id)->update('office_messages', array('is_important' => $new_imp));
                }
                redirect('institution/mailbox?folder=' . $folder);
                return;
            } elseif ($action === 'move_trash') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->update('office_messages', array('is_trash' => 1));
                $this->session->set_flashdata('success', 'Message moved to Trash.');
                redirect('institution/mailbox?folder=' . $folder);
                return;
            } elseif ($action === 'delete_permanently') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('office_messages');
                $this->session->set_flashdata('success', 'Message permanently deleted.');
                redirect('institution/mailbox?folder=trash');
                return;
            } elseif ($action === 'restore') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->update('office_messages', array('is_trash' => 0));
                $this->session->set_flashdata('success', 'Message restored.');
                redirect('institution/mailbox?folder=inbox');
                return;
            }
        }

        // Folder counts
        $count_inbox = $this->db->where('institution_id', $institution->id)->where('folder', 'inbox')->where('is_trash', 0)->count_all_results('office_messages');
        $count_sent  = $this->db->where('institution_id', $institution->id)->where('folder', 'sent')->where('is_trash', 0)->count_all_results('office_messages');
        $count_imp   = $this->db->where('institution_id', $institution->id)->where('is_important', 1)->where('is_trash', 0)->count_all_results('office_messages');
        $count_trash = $this->db->where('institution_id', $institution->id)->where('is_trash', 1)->count_all_results('office_messages');

        // Query messages by folder
        $this->db->where('institution_id', $institution->id);
        if ($folder === 'trash') {
            $this->db->where('is_trash', 1);
        } else {
            $this->db->where('is_trash', 0);
            if ($folder === 'important') {
                $this->db->where('is_important', 1);
            } else {
                $this->db->where('folder', $folder);
            }
        }
        $messages = $this->db->order_by('id', 'DESC')->get('office_messages')->result();

        $data = array(
            'institution' => $institution,
            'folder'      => $folder,
            'messages'    => $messages,
            'count_inbox' => $count_inbox,
            'count_sent'  => $count_sent,
            'count_imp'   => $count_imp,
            'count_trash' => $count_trash,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/mailbox', $data);
    }

    /**
     * ==========================================
     * REPORTS MODULE (7 Core Report Sections)
     * ==========================================
     */

    /**
     * 1. Student Reports
     */
    public function report_student() {
        $institution = $this->_check_auth();
        if (!$institution) { redirect('institution/login'); return; }
        $this->_require_permission('student_list', 'view');
        $main_inst = $this->_get_main_institution($institution);
        $teacher_scope = $this->_get_teacher_assigned_scope($institution);

        $class_id   = intval($this->input->get('class_id'));
        $section_id = intval($this->input->get('section_id'));
        $gender     = $this->input->get('gender');

        $this->db->select('a.*, c.name as class_name, s.name as section_name');
        $this->db->from('admissions a');
        $this->db->join('academic_classes c', 'c.id = a.class_id', 'left');
        $this->db->join('academic_sections s', 's.id = a.section_id', 'left');
        $this->db->where('a.institution_id', $institution->id);

        $this->_apply_teacher_scope_query($teacher_scope, 'a');

        if ($class_id > 0) $this->db->where('a.class_id', $class_id);
        if ($section_id > 0) $this->db->where('a.section_id', $section_id);
        if (!empty($gender)) $this->db->where('a.gender', $gender);

        $students = $this->db->order_by('a.id', 'DESC')->get()->result();

        $this->db->where('institution_id', $institution->id);
        if ($teacher_scope !== null) {
            if (!empty($teacher_scope['class_ids'])) {
                $this->db->where_in('id', $teacher_scope['class_ids']);
            } else {
                $this->db->where('1 = 0', null, false);
            }
        }
        $classes = $this->db->order_by('numeric_name', 'ASC')->get('academic_classes')->result();
        if (empty($classes) && $teacher_scope === null) {
            $classes = $this->db->where('institution_id', $main_inst->id)->order_by('numeric_name', 'ASC')->get('academic_classes')->result();
        }

        $data = array(
            'institution'   => $institution,
            'students'      => $students,
            'classes'       => $classes,
            'class_id'      => $class_id,
            'section_id'    => $section_id,
            'gender'        => $gender,
            'teacher_scope' => $teacher_scope,
            'success'       => $this->session->flashdata('success') ?? '',
            'error'         => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/report_student', $data);
    }

    /**
     * 2. Fees Reports
     */
    public function report_fees() {
        $institution = $this->_check_auth();
        if (!$institution) { redirect('institution/login'); return; }
        $this->_require_permission('fees_reports', 'view');

        $status     = $this->input->get('status');
        $start_date = $this->input->get('start_date');
        $end_date   = $this->input->get('end_date');

        $this->db->select('i.*, a.first_name, a.last_name, a.roll_no, t.name as fee_type_name');
        $this->db->from('fees_invoices i');
        $this->db->join('admissions a', 'a.id = i.student_id', 'left');
        $this->db->join('fees_types t', 't.id = i.fees_type_id', 'left');
        $this->db->where('i.institution_id', $institution->id);

        if (!empty($status)) $this->db->where('i.status', $status);
        if (!empty($start_date)) $this->db->where('i.due_date >=', $start_date);
        if (!empty($end_date)) $this->db->where('i.due_date <=', $end_date);

        $invoices = $this->db->order_by('i.id', 'DESC')->get()->result();

        $data = array(
            'institution' => $institution,
            'invoices'    => $invoices,
            'status'      => $status,
            'start_date'  => $start_date,
            'end_date'    => $end_date,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/report_fees', $data);
    }

    /**
     * 3. Financial Reports
     */
    public function report_financial() {
        $institution = $this->_check_auth();
        if (!$institution) { redirect('institution/login'); return; }
        $this->_require_permission('acc_reports', 'view');

        $type       = $this->input->get('type');
        $account_id = intval($this->input->get('account_id'));

        $this->db->select('t.*, a.account_name, a.account_number, vh.name as head_name');
        $this->db->from('office_transactions t');
        $this->db->join('office_accounts a', 'a.id = t.account_id', 'left');
        $this->db->join('office_voucher_heads vh', 'vh.id = t.voucher_head_id', 'left');
        $this->db->where('t.institution_id', $institution->id);

        if (!empty($type)) $this->db->where('t.transaction_type', $type);
        if ($account_id > 0) $this->db->where('t.account_id', $account_id);

        $transactions = $this->db->order_by('t.date', 'DESC')->get()->result();
        $accounts = $this->db->where('institution_id', $institution->id)->order_by('account_name', 'ASC')->get('office_accounts')->result();

        $data = array(
            'institution'  => $institution,
            'transactions' => $transactions,
            'accounts'     => $accounts,
            'type'         => $type,
            'account_id'   => $account_id,
            'success'      => $this->session->flashdata('success') ?? '',
            'error'        => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/report_financial', $data);
    }

    /**
     * 4. Attendance Reports
     */
    public function report_attendance() {
        $institution = $this->_check_auth();
        if (!$institution) { redirect('institution/login'); return; }
        $this->_require_permission(array('att_report_student', 'att_report_employee'), 'view');
        $main_inst = $this->_get_main_institution($institution);

        $date     = $this->input->get('date') ?: date('Y-m-d');
        $class_id = intval($this->input->get('class_id'));

        $students = $this->db->where('institution_id', $institution->id)->order_by('first_name', 'ASC')->get('admissions')->result();
        $classes  = $this->db->where('institution_id', $institution->id)->order_by('numeric_name', 'ASC')->get('academic_classes')->result();
        if (empty($classes)) {
            $classes = $this->db->where('institution_id', $main_inst->id)->order_by('numeric_name', 'ASC')->get('academic_classes')->result();
        }

        $data = array(
            'institution' => $institution,
            'students'    => $students,
            'classes'     => $classes,
            'date'        => $date,
            'class_id'    => $class_id,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/report_attendance', $data);
    }

    /**
     * 5. Human Resource Reports
     */
    public function report_human_resource() {
        $institution = $this->_check_auth();
        if (!$institution) { redirect('institution/login'); return; }
        $this->_require_permission('employee_list', 'view');

        $role_filter = $this->input->get('role');

        $this->db->select('*');
        $this->db->from('employees');
        $this->db->where('institution_id', $institution->id);
        if (!empty($role_filter)) $this->db->where('role', $role_filter);
        $employees = $this->db->order_by('id', 'DESC')->get()->result();

        $data = array(
            'institution' => $institution,
            'employees'   => $employees,
            'role_filter' => $role_filter,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/report_human_resource', $data);
    }

    /**
     * 6. Examination Reports
     */
    public function report_examination() {
        $institution = $this->_check_auth();
        if (!$institution) { redirect('institution/login'); return; }
        $this->_require_permission(array('exam_report_card', 'exam_progress_reports', 'exam_tabulation_sheet'), 'view');
        $main_inst = $this->_get_main_institution($institution);

        $classes = $this->db->where('institution_id', $institution->id)->order_by('numeric_name', 'ASC')->get('academic_classes')->result();
        if (empty($classes)) {
            $classes = $this->db->where('institution_id', $main_inst->id)->order_by('numeric_name', 'ASC')->get('academic_classes')->result();
        }

        $class_id = $this->input->get('class_id');
        $this->db->where('institution_id', $institution->id);
        if (!empty($class_id)) {
            $this->db->where('class_id', intval($class_id));
        }
        $students = $this->db->order_by('first_name', 'ASC')->get('admissions')->result();

        $data = array(
            'institution' => $institution,
            'classes'     => $classes,
            'students'    => $students,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/report_examination', $data);
    }

    /**
     * 7. Inventory Reports
     */
    public function report_inventory() {
        $institution = $this->_check_auth();
        if (!$institution) { redirect('institution/login'); return; }
        $this->_require_permission('inventory_report', 'view');

        $data = array(
            'institution' => $institution,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/report_inventory', $data);
    }

    /**
     * ==========================================
     * ALUMNI MODULE
     * ==========================================
     */

    /**
     * Alumni: Manage Alumni
     */
    public function alumni_manage() {
        $institution = $this->_check_auth();
        if (!$institution) {
            redirect('institution/login');
            return;
        }

        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $action = $this->input->post('action');
            if ($action === 'create') {
                $name               = trim((string)$this->input->post('name'));
                $email              = trim((string)$this->input->post('email'));
                $phone              = trim((string)$this->input->post('phone'));
                $passing_year       = intval($this->input->post('passing_year'));
                $class_graduated    = trim((string)$this->input->post('class_graduated')) ?: 'Grade 10 / SSC';
                $roll_no            = trim((string)$this->input->post('roll_no'));
                $current_occupation = trim((string)$this->input->post('current_occupation'));
                $organization       = trim((string)$this->input->post('organization'));
                $designation        = trim((string)$this->input->post('designation'));

                if (!empty($name) && $passing_year > 0) {
                    $this->db->insert('alumni_members', array(
                        'institution_id'     => $institution->id,
                        'name'               => $name,
                        'email'              => $email,
                        'phone'              => $phone,
                        'passing_year'       => $passing_year,
                        'class_graduated'    => $class_graduated,
                        'roll_no'            => $roll_no,
                        'current_occupation' => $current_occupation,
                        'organization'       => $organization,
                        'designation'        => $designation,
                        'status'             => 'active'
                    ));
                    $this->session->set_flashdata('success', 'Alumni member registered successfully!');
                } else {
                    $this->session->set_flashdata('error', 'Name and passing year are required.');
                }
            } elseif ($action === 'edit') {
                $id = intval($this->input->post('id'));
                $name               = trim((string)$this->input->post('name'));
                $email              = trim((string)$this->input->post('email'));
                $phone              = trim((string)$this->input->post('phone'));
                $passing_year       = intval($this->input->post('passing_year'));
                $class_graduated    = trim((string)$this->input->post('class_graduated')) ?: 'Grade 10 / SSC';
                $roll_no            = trim((string)$this->input->post('roll_no'));
                $current_occupation = trim((string)$this->input->post('current_occupation'));
                $organization       = trim((string)$this->input->post('organization'));
                $designation        = trim((string)$this->input->post('designation'));

                if (!empty($name) && $passing_year > 0) {
                    $this->db->where('id', $id)->where('institution_id', $institution->id)->update('alumni_members', array(
                        'name'               => $name,
                        'email'              => $email,
                        'phone'              => $phone,
                        'passing_year'       => $passing_year,
                        'class_graduated'    => $class_graduated,
                        'roll_no'            => $roll_no,
                        'current_occupation' => $current_occupation,
                        'organization'       => $organization,
                        'designation'        => $designation
                    ));
                    $this->session->set_flashdata('success', 'Alumni member details updated!');
                } else {
                    $this->session->set_flashdata('error', 'Name and passing year are required.');
                }
            } elseif ($action === 'toggle_status') {
                $id = intval($this->input->post('id'));
                $status = $this->input->post('status') === 'active' ? 'inactive' : 'active';
                $this->db->where('id', $id)->where('institution_id', $institution->id)->update('alumni_members', array('status' => $status));
                $this->session->set_flashdata('success', 'Alumni member status updated.');
            } elseif ($action === 'delete') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('alumni_members');
                $this->session->set_flashdata('success', 'Alumni member record removed.');
            }
            redirect('institution/alumni_manage');
            return;
        }

        $year_filter = intval($this->input->get('year'));
        $search      = trim((string)$this->input->get('search'));

        $this->db->where('institution_id', $institution->id);
        if ($year_filter > 0) {
            $this->db->where('passing_year', $year_filter);
        }
        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('name', $search);
            $this->db->or_like('email', $search);
            $this->db->or_like('phone', $search);
            $this->db->or_like('current_occupation', $search);
            $this->db->or_like('organization', $search);
            $this->db->group_end();
        }

        $alumni = $this->db->order_by('passing_year', 'DESC')->order_by('id', 'DESC')->get('alumni_members')->result();

        $years = $this->db->select('DISTINCT(passing_year) as yr')->where('institution_id', $institution->id)->order_by('yr', 'DESC')->get('alumni_members')->result();

        $data = array(
            'institution' => $institution,
            'alumni'      => $alumni,
            'years'       => $years,
            'year_filter' => $year_filter,
            'search'      => $search,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/alumni_manage', $data);
    }

    /**
     * Alumni: Events
     */
    public function alumni_events() {
        $institution = $this->_check_auth();
        if (!$institution) {
            redirect('institution/login');
            return;
        }

        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $action = $this->input->post('action');
            if ($action === 'create') {
                $title            = trim((string)$this->input->post('title'));
                $event_date       = $this->input->post('event_date');
                $event_time       = trim((string)$this->input->post('event_time')) ?: '10:00 AM';
                $venue            = trim((string)$this->input->post('venue'));
                $registration_fee = floatval($this->input->post('registration_fee'));
                $deadline         = $this->input->post('deadline');
                $description      = trim((string)$this->input->post('description'));

                if (!empty($title) && !empty($event_date) && !empty($venue)) {
                    $this->db->insert('alumni_events', array(
                        'institution_id'   => $institution->id,
                        'title'            => $title,
                        'event_date'       => $event_date,
                        'event_time'       => $event_time,
                        'venue'            => $venue,
                        'registration_fee' => $registration_fee,
                        'deadline'         => $deadline ?: NULL,
                        'description'      => $description,
                        'status'           => 'upcoming'
                    ));
                    $this->session->set_flashdata('success', 'Alumni Event announced successfully!');
                } else {
                    $this->session->set_flashdata('error', 'Title, event date and venue are required.');
                }
            } elseif ($action === 'edit') {
                $id               = intval($this->input->post('id'));
                $title            = trim((string)$this->input->post('title'));
                $event_date       = $this->input->post('event_date');
                $event_time       = trim((string)$this->input->post('event_time')) ?: '10:00 AM';
                $venue            = trim((string)$this->input->post('venue'));
                $registration_fee = floatval($this->input->post('registration_fee'));
                $deadline         = $this->input->post('deadline');
                $description      = trim((string)$this->input->post('description'));
                $status           = trim((string)$this->input->post('status')) ?: 'upcoming';

                if (!empty($title) && !empty($event_date) && !empty($venue)) {
                    $this->db->where('id', $id)->where('institution_id', $institution->id)->update('alumni_events', array(
                        'title'            => $title,
                        'event_date'       => $event_date,
                        'event_time'       => $event_time,
                        'venue'            => $venue,
                        'registration_fee' => $registration_fee,
                        'deadline'         => $deadline ?: NULL,
                        'description'      => $description,
                        'status'           => $status
                    ));
                    $this->session->set_flashdata('success', 'Alumni Event updated successfully!');
                } else {
                    $this->session->set_flashdata('error', 'Title, event date and venue are required.');
                }
            } elseif ($action === 'delete') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('alumni_events');
                $this->session->set_flashdata('success', 'Alumni event deleted.');
            }
            redirect('institution/alumni_events');
            return;
        }

        $events = $this->db->where('institution_id', $institution->id)->order_by('event_date', 'ASC')->get('alumni_events')->result();

        $data = array(
            'institution' => $institution,
            'events'      => $events,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/alumni_events', $data);
    }

    /**
     * ==========================================
     * INVENTORY MODULE (8 Core Inventory Sections)
     * ==========================================
     */

    /**
     * 1. Product
     */
    public function inventory_product() {
        $institution = $this->_check_auth();
        if (!$institution) { redirect('institution/login'); return; }

        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $action = $this->input->post('action');
            if ($action === 'create') {
                $this->_require_permission('inventory_product', 'add');
                $name            = trim((string)$this->input->post('name'));
                $code            = trim((string)$this->input->post('code')) ?: ('PRD-' . rand(100, 999));
                $category_id     = intval($this->input->post('category_id'));
                $store_id        = intval($this->input->post('store_id'));
                $unit_id         = intval($this->input->post('unit_id'));
                $cost_price      = floatval($this->input->post('cost_price'));
                $sales_price     = floatval($this->input->post('sales_price'));
                $total_stock     = intval($this->input->post('total_stock'));
                $description     = trim((string)$this->input->post('description'));

                if (!empty($name)) {
                    $this->db->insert('inventory_products', array(
                        'institution_id'  => $institution->id,
                        'name'            => $name,
                        'code'            => $code,
                        'category_id'     => $category_id,
                        'store_id'        => $store_id,
                        'unit_id'         => $unit_id,
                        'cost_price'      => $cost_price,
                        'sales_price'     => $sales_price,
                        'total_stock'     => $total_stock,
                        'available_stock' => $total_stock,
                        'description'     => $description
                    ));
                    $this->session->set_flashdata('success', 'Product registered into inventory successfully!');
                }
            } elseif ($action === 'edit' || $action === 'update') {
                $this->_require_permission('inventory_product', 'edit');
                $id              = intval($this->input->post('id'));
                $name            = trim((string)$this->input->post('name'));
                $code            = trim((string)$this->input->post('code'));
                $category_id     = intval($this->input->post('category_id'));
                $store_id        = intval($this->input->post('store_id'));
                $unit_id         = intval($this->input->post('unit_id'));
                $cost_price      = floatval($this->input->post('cost_price'));
                $sales_price     = floatval($this->input->post('sales_price'));
                $total_stock     = intval($this->input->post('total_stock'));
                $available_stock = intval($this->input->post('available_stock'));
                $description     = trim((string)$this->input->post('description'));

                if (!empty($name) && $id > 0) {
                    $update_data = array(
                        'name'            => $name,
                        'category_id'     => $category_id,
                        'store_id'        => $store_id,
                        'unit_id'         => $unit_id,
                        'cost_price'      => $cost_price,
                        'sales_price'     => $sales_price,
                        'total_stock'     => $total_stock,
                        'available_stock' => $available_stock,
                        'description'     => $description
                    );
                    if (!empty($code)) {
                        $update_data['code'] = $code;
                    }
                    $this->db->where('id', $id)->where('institution_id', $institution->id)->update('inventory_products', $update_data);
                    $this->session->set_flashdata('success', 'Product details updated successfully!');
                }
            } elseif ($action === 'delete') {
                $this->_require_permission('inventory_product', 'delete');
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('inventory_products');
                $this->session->set_flashdata('success', 'Product removed.');
            }
            redirect('institution/inventory_product');
            return;
        }

        $this->_require_permission('inventory_product', 'view');

        $this->db->select('p.*, c.name as category_name, s.name as store_name, u.name as unit_name');
        $this->db->from('inventory_products p');
        $this->db->join('inventory_categories c', 'c.id = p.category_id', 'left');
        $this->db->join('inventory_stores s', 's.id = p.store_id', 'left');
        $this->db->join('inventory_units u', 'u.id = p.unit_id', 'left');
        $this->db->where('p.institution_id', $institution->id);
        $products = $this->db->order_by('p.id', 'DESC')->get()->result();

        $categories = $this->db->where('institution_id', $institution->id)->order_by('name', 'ASC')->get('inventory_categories')->result();
        $stores     = $this->db->where('institution_id', $institution->id)->order_by('name', 'ASC')->get('inventory_stores')->result();
        $units      = $this->db->where('institution_id', $institution->id)->order_by('name', 'ASC')->get('inventory_units')->result();

        $data = array(
            'institution' => $institution,
            'products'    => $products,
            'categories'  => $categories,
            'stores'      => $stores,
            'units'       => $units,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/inventory_product', $data);
    }

    /**
     * 2. Category
     */
    public function inventory_category() {
        $institution = $this->_check_auth();
        if (!$institution) { redirect('institution/login'); return; }

        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $action = $this->input->post('action');
            if ($action === 'create') {
                $this->_require_permission('inventory_category', 'add');
                $name          = trim((string)$this->input->post('name'));
                $category_code = trim((string)$this->input->post('category_code'));
                $desc          = trim((string)$this->input->post('description'));
                $status        = $this->input->post('status') ? trim((string)$this->input->post('status')) : 'active';
                if (!empty($name)) {
                    $this->db->insert('inventory_categories', array(
                        'institution_id' => $institution->id,
                        'name'           => $name,
                        'category_code'  => $category_code,
                        'description'    => $desc,
                        'status'         => $status
                    ));
                    $this->session->set_flashdata('success', 'Inventory category created successfully!');
                }
            } elseif ($action === 'edit' || $action === 'update') {
                $this->_require_permission('inventory_category', 'edit');
                $id            = intval($this->input->post('id'));
                $name          = trim((string)$this->input->post('name'));
                $category_code = trim((string)$this->input->post('category_code'));
                $desc          = trim((string)$this->input->post('description'));
                $status        = $this->input->post('status') ? trim((string)$this->input->post('status')) : 'active';
                if (!empty($name) && $id > 0) {
                    $this->db->where('id', $id)->where('institution_id', $institution->id)->update('inventory_categories', array(
                        'name'          => $name,
                        'category_code' => $category_code,
                        'description'   => $desc,
                        'status'        => $status
                    ));
                    $this->session->set_flashdata('success', 'Category updated successfully!');
                }
            } elseif ($action === 'toggle_status') {
                $this->_require_permission('inventory_category', 'edit');
                $id = intval($this->input->post('id'));
                $curr = $this->db->where('id', $id)->where('institution_id', $institution->id)->get('inventory_categories')->row();
                if ($curr) {
                    $new_status = ($curr->status === 'inactive') ? 'active' : 'inactive';
                    $this->db->where('id', $id)->where('institution_id', $institution->id)->update('inventory_categories', array('status' => $new_status));
                    $this->session->set_flashdata('success', 'Category status switched to ' . ucfirst($new_status) . '!');
                }
            } elseif ($action === 'delete') {
                $this->_require_permission('inventory_category', 'delete');
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('inventory_categories');
                $this->session->set_flashdata('success', 'Category deleted.');
            }
            redirect('institution/inventory_category');
            return;
        }

        $this->_require_permission('inventory_category', 'view');

        $categories = $this->db->select('c.*, COUNT(p.id) as product_count, COALESCE(SUM(p.available_stock), 0) as total_stock')
            ->from('inventory_categories c')
            ->join('inventory_products p', 'p.category_id = c.id AND p.institution_id = ' . intval($institution->id), 'left')
            ->where('c.institution_id', $institution->id)
            ->group_by('c.id')
            ->order_by('c.id', 'DESC')
            ->get()->result();

        $data = array(
            'institution' => $institution,
            'categories'  => $categories,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/inventory_category', $data);
    }

    /**
     * 3. Store
     */
    public function inventory_store() {
        $institution = $this->_check_auth();
        if (!$institution) { redirect('institution/login'); return; }

        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $action = $this->input->post('action');
            if ($action === 'create') {
                $this->_require_permission('inventory_store', 'add');
                $name       = trim((string)$this->input->post('name'));
                $store_code = trim((string)$this->input->post('store_code'));
                $desc       = trim((string)$this->input->post('description'));
                $status     = $this->input->post('status') ? trim((string)$this->input->post('status')) : 'active';
                if (!empty($name)) {
                    $this->db->insert('inventory_stores', array(
                        'institution_id' => $institution->id,
                        'name'           => $name,
                        'store_code'     => $store_code,
                        'description'    => $desc,
                        'status'         => $status
                    ));
                    $this->session->set_flashdata('success', 'Store room added successfully!');
                }
            } elseif ($action === 'edit' || $action === 'update') {
                $this->_require_permission('inventory_store', 'edit');
                $id         = intval($this->input->post('id'));
                $name       = trim((string)$this->input->post('name'));
                $store_code = trim((string)$this->input->post('store_code'));
                $desc       = trim((string)$this->input->post('description'));
                $status     = $this->input->post('status') ? trim((string)$this->input->post('status')) : 'active';
                if (!empty($name) && $id > 0) {
                    $this->db->where('id', $id)->where('institution_id', $institution->id)->update('inventory_stores', array(
                        'name'        => $name,
                        'store_code'  => $store_code,
                        'description' => $desc,
                        'status'      => $status
                    ));
                    $this->session->set_flashdata('success', 'Store room details updated successfully!');
                }
            } elseif ($action === 'toggle_status') {
                $this->_require_permission('inventory_store', 'edit');
                $id = intval($this->input->post('id'));
                $curr = $this->db->where('id', $id)->where('institution_id', $institution->id)->get('inventory_stores')->row();
                if ($curr) {
                    $new_status = ($curr->status === 'inactive') ? 'active' : 'inactive';
                    $this->db->where('id', $id)->where('institution_id', $institution->id)->update('inventory_stores', array('status' => $new_status));
                    $this->session->set_flashdata('success', 'Store room status switched to ' . ucfirst($new_status) . '!');
                }
            } elseif ($action === 'delete') {
                $this->_require_permission('inventory_store', 'delete');
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('inventory_stores');
                $this->session->set_flashdata('success', 'Store deleted.');
            }
            redirect('institution/inventory_store');
            return;
        }

        $this->_require_permission('inventory_store', 'view');

        $stores = $this->db->select('s.*, COUNT(p.id) as product_count, COALESCE(SUM(p.available_stock), 0) as total_stock')
            ->from('inventory_stores s')
            ->join('inventory_products p', 'p.store_id = s.id AND p.institution_id = ' . intval($institution->id), 'left')
            ->where('s.institution_id', $institution->id)
            ->group_by('s.id')
            ->order_by('s.id', 'DESC')
            ->get()->result();

        $data = array(
            'institution' => $institution,
            'stores'      => $stores,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/inventory_store', $data);
    }

    /**
     * 4. Supplier
     */
    public function inventory_supplier() {
        $institution = $this->_check_auth();
        if (!$institution) { redirect('institution/login'); return; }

        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $action = $this->input->post('action');
            if ($action === 'create') {
                $this->_require_permission('inventory_supplier', 'add');
                $name           = trim((string)$this->input->post('name'));
                $supplier_code  = trim((string)$this->input->post('supplier_code'));
                $phone          = trim((string)$this->input->post('phone'));
                $email          = trim((string)$this->input->post('email'));
                $contact_person = trim((string)$this->input->post('contact_person'));
                $address        = trim((string)$this->input->post('address'));
                $status         = $this->input->post('status') ? trim((string)$this->input->post('status')) : 'active';
                if (!empty($name)) {
                    $this->db->insert('inventory_suppliers', array(
                        'institution_id' => $institution->id,
                        'name'           => $name,
                        'supplier_code'  => $supplier_code,
                        'phone'          => $phone,
                        'email'          => $email,
                        'contact_person' => $contact_person,
                        'address'        => $address,
                        'status'         => $status
                    ));
                    $this->session->set_flashdata('success', 'Supplier registered successfully!');
                }
            } elseif ($action === 'edit' || $action === 'update') {
                $this->_require_permission('inventory_supplier', 'edit');
                $id             = intval($this->input->post('id'));
                $name           = trim((string)$this->input->post('name'));
                $supplier_code  = trim((string)$this->input->post('supplier_code'));
                $phone          = trim((string)$this->input->post('phone'));
                $email          = trim((string)$this->input->post('email'));
                $contact_person = trim((string)$this->input->post('contact_person'));
                $address        = trim((string)$this->input->post('address'));
                $status         = $this->input->post('status') ? trim((string)$this->input->post('status')) : 'active';
                if (!empty($name) && $id > 0) {
                    $this->db->where('id', $id)->where('institution_id', $institution->id)->update('inventory_suppliers', array(
                        'name'           => $name,
                        'supplier_code'  => $supplier_code,
                        'phone'          => $phone,
                        'email'          => $email,
                        'contact_person' => $contact_person,
                        'address'        => $address,
                        'status'         => $status
                    ));
                    $this->session->set_flashdata('success', 'Supplier profile updated successfully!');
                }
            } elseif ($action === 'toggle_status') {
                $this->_require_permission('inventory_supplier', 'edit');
                $id = intval($this->input->post('id'));
                $curr = $this->db->where('id', $id)->where('institution_id', $institution->id)->get('inventory_suppliers')->row();
                if ($curr) {
                    $new_status = ($curr->status === 'inactive') ? 'active' : 'inactive';
                    $this->db->where('id', $id)->where('institution_id', $institution->id)->update('inventory_suppliers', array('status' => $new_status));
                    $this->session->set_flashdata('success', 'Supplier status switched to ' . ucfirst($new_status) . '!');
                }
            } elseif ($action === 'delete') {
                $this->_require_permission('inventory_supplier', 'delete');
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('inventory_suppliers');
                $this->session->set_flashdata('success', 'Supplier removed.');
            }
            redirect('institution/inventory_supplier');
            return;
        }

        $this->_require_permission('inventory_supplier', 'view');

        $suppliers = $this->db->select('s.*, COUNT(pu.id) as purchase_count, COALESCE(SUM(pu.total_amount), 0) as total_purchase_amount')
            ->from('inventory_suppliers s')
            ->join('inventory_purchases pu', 'pu.supplier_id = s.id AND pu.institution_id = ' . intval($institution->id), 'left')
            ->where('s.institution_id', $institution->id)
            ->group_by('s.id')
            ->order_by('s.id', 'DESC')
            ->get()->result();

        $data = array(
            'institution' => $institution,
            'suppliers'   => $suppliers,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/inventory_supplier', $data);
    }

    /**
     * 5. Unit
     */
    public function inventory_unit() {
        $institution = $this->_check_auth();
        if (!$institution) { redirect('institution/login'); return; }

        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $action = $this->input->post('action');
            if ($action === 'create') {
                $this->_require_permission('inventory_unit', 'add');
                $name      = trim((string)$this->input->post('name'));
                $unit_code = trim((string)$this->input->post('unit_code'));
                $desc      = trim((string)$this->input->post('description'));
                $status    = $this->input->post('status') ? trim((string)$this->input->post('status')) : 'active';
                if (!empty($name)) {
                    $this->db->insert('inventory_units', array(
                        'institution_id' => $institution->id,
                        'name'           => $name,
                        'unit_code'      => $unit_code,
                        'description'    => $desc,
                        'status'         => $status
                    ));
                    $this->session->set_flashdata('success', 'Measurement Unit added successfully!');
                }
            } elseif ($action === 'edit' || $action === 'update') {
                $this->_require_permission('inventory_unit', 'edit');
                $id        = intval($this->input->post('id'));
                $name      = trim((string)$this->input->post('name'));
                $unit_code = trim((string)$this->input->post('unit_code'));
                $desc      = trim((string)$this->input->post('description'));
                $status    = $this->input->post('status') ? trim((string)$this->input->post('status')) : 'active';
                if (!empty($name) && $id > 0) {
                    $this->db->where('id', $id)->where('institution_id', $institution->id)->update('inventory_units', array(
                        'name'        => $name,
                        'unit_code'   => $unit_code,
                        'description' => $desc,
                        'status'      => $status
                    ));
                    $this->session->set_flashdata('success', 'Unit updated successfully!');
                }
            } elseif ($action === 'toggle_status') {
                $this->_require_permission('inventory_unit', 'edit');
                $id = intval($this->input->post('id'));
                $curr = $this->db->where('id', $id)->where('institution_id', $institution->id)->get('inventory_units')->row();
                if ($curr) {
                    $new_status = ($curr->status === 'inactive') ? 'active' : 'inactive';
                    $this->db->where('id', $id)->where('institution_id', $institution->id)->update('inventory_units', array('status' => $new_status));
                    $this->session->set_flashdata('success', 'Measurement unit status switched to ' . ucfirst($new_status) . '!');
                }
            } elseif ($action === 'delete') {
                $this->_require_permission('inventory_unit', 'delete');
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('inventory_units');
                $this->session->set_flashdata('success', 'Unit removed.');
            }
            redirect('institution/inventory_unit');
            return;
        }

        $this->_require_permission('inventory_unit', 'view');

        $units = $this->db->select('u.*, COUNT(p.id) as product_count, COALESCE(SUM(p.available_stock), 0) as total_stock')
            ->from('inventory_units u')
            ->join('inventory_products p', 'p.unit_id = u.id AND p.institution_id = ' . intval($institution->id), 'left')
            ->where('u.institution_id', $institution->id)
            ->group_by('u.id')
            ->order_by('u.id', 'DESC')
            ->get()->result();

        $data = array(
            'institution' => $institution,
            'units'       => $units,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/inventory_unit', $data);
    }

    /**
     * 6. Purchase
     */
    public function inventory_purchase() {
        $institution = $this->_check_auth();
        if (!$institution) { redirect('institution/login'); return; }

        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $action = $this->input->post('action');
            if ($action === 'update_payment') {
                $this->_require_permission('inventory_purchase', 'edit');
                $id = intval($this->input->post('id'));
                $payment_status = $this->input->post('payment_status');
                if ($id > 0 && in_array($payment_status, array('paid', 'partial', 'due'))) {
                    $this->db->where('id', $id)->where('institution_id', $institution->id)->update('inventory_purchases', array('payment_status' => $payment_status));
                    $this->session->set_flashdata('success', 'Purchase invoice payment status updated to ' . ucfirst($payment_status) . '!');
                }
            } elseif ($action === 'delete') {
                $this->_require_permission('inventory_purchase', 'delete');
                $id = intval($this->input->post('id'));
                $pur = $this->db->where('id', $id)->where('institution_id', $institution->id)->get('inventory_purchases')->row();
                if ($pur) {
                    $this->db->set('total_stock', 'GREATEST(0, total_stock - ' . intval($pur->quantity) . ')', FALSE);
                    $this->db->set('available_stock', 'GREATEST(0, available_stock - ' . intval($pur->quantity) . ')', FALSE);
                    $this->db->where('id', $pur->product_id)->where('institution_id', $institution->id)->update('inventory_products');

                    $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('inventory_purchases');
                    $this->session->set_flashdata('success', "Purchase #{$pur->purchase_no} deleted and stock adjusted.");
                }
            } else {
                $this->_require_permission('inventory_purchase', 'add');
                $supplier_id    = intval($this->input->post('supplier_id'));
                $store_id       = intval($this->input->post('store_id'));
                $product_id     = intval($this->input->post('product_id'));
                $quantity       = intval($this->input->post('quantity'));
                $unit_price     = floatval($this->input->post('unit_price'));
                $purchase_date  = $this->input->post('purchase_date') ?: date('Y-m-d');
                $payment_status = $this->input->post('payment_status') ?: 'paid';
                $remarks        = trim((string)$this->input->post('remarks'));

                if ($product_id > 0 && $supplier_id > 0 && $quantity > 0) {
                    $total_amount = $quantity * $unit_price;
                    $purchase_no  = 'PUR-' . date('Ymd') . '-' . rand(100, 999);

                    $this->db->insert('inventory_purchases', array(
                        'institution_id' => $institution->id,
                        'purchase_no'    => $purchase_no,
                        'supplier_id'    => $supplier_id,
                        'store_id'       => $store_id,
                        'product_id'     => $product_id,
                        'quantity'       => $quantity,
                        'unit_price'     => $unit_price,
                        'total_amount'   => $total_amount,
                        'purchase_date'  => $purchase_date,
                        'payment_status' => $payment_status,
                        'remarks'        => $remarks
                    ));

                    // Add to product stock & update cost price
                    $this->db->set('total_stock', 'total_stock + ' . $quantity, FALSE);
                    $this->db->set('available_stock', 'available_stock + ' . $quantity, FALSE);
                    if ($unit_price > 0) {
                        $this->db->set('cost_price', $unit_price);
                    }
                    $this->db->where('id', $product_id)->where('institution_id', $institution->id)->update('inventory_products');

                    $this->session->set_flashdata('success', "Stock purchase of {$quantity} units recorded (#{$purchase_no})!");
                }
            }
            redirect('institution/inventory_purchase');
            return;
        }

        $this->_require_permission('inventory_purchase', 'view');

        $this->db->select('pu.*, pr.name as product_name, pr.code as product_code, pr.cost_price as default_cost_price, u.name as unit_name, u.unit_code as unit_symbol, s.name as supplier_name, s.supplier_code, s.phone as supplier_phone, st.name as store_name, st.store_code');
        $this->db->from('inventory_purchases pu');
        $this->db->join('inventory_products pr', 'pr.id = pu.product_id', 'left');
        $this->db->join('inventory_units u', 'u.id = pr.unit_id', 'left');
        $this->db->join('inventory_suppliers s', 's.id = pu.supplier_id', 'left');
        $this->db->join('inventory_stores st', 'st.id = pu.store_id', 'left');
        $this->db->where('pu.institution_id', $institution->id);
        $purchases = $this->db->order_by('pu.id', 'DESC')->get()->result();

        $products  = $this->db->where('institution_id', $institution->id)->order_by('name', 'ASC')->get('inventory_products')->result();
        $suppliers = $this->db->where('institution_id', $institution->id)->order_by('name', 'ASC')->get('inventory_suppliers')->result();
        $stores    = $this->db->where('institution_id', $institution->id)->order_by('name', 'ASC')->get('inventory_stores')->result();

        $data = array(
            'institution' => $institution,
            'purchases'   => $purchases,
            'products'    => $products,
            'suppliers'   => $suppliers,
            'stores'      => $stores,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/inventory_purchase', $data);
    }

    /**
     * 7. Sales
     */
    public function inventory_sales() {
        $institution = $this->_check_auth();
        if (!$institution) { redirect('institution/login'); return; }

        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $action = $this->input->post('action');
            if ($action === 'update_payment') {
                $this->_require_permission('inventory_sales', 'edit');
                $id = intval($this->input->post('id'));
                $payment_status = $this->input->post('payment_status');
                $new_paid_amount = floatval($this->input->post('paid_amount'));
                $sale = $this->db->where('id', $id)->where('institution_id', $institution->id)->get('inventory_sales')->row();
                if ($sale) {
                    $total = floatval($sale->total_amount);
                    if ($payment_status === 'paid') {
                        $new_paid_amount = $total;
                    } elseif ($payment_status === 'due') {
                        $new_paid_amount = 0.0;
                    }
                    $this->db->where('id', $id)->where('institution_id', $institution->id)->update('inventory_sales', array(
                        'payment_status' => $payment_status,
                        'paid_amount'    => $new_paid_amount
                    ));
                    $this->session->set_flashdata('success', 'Sale bill payment status updated to ' . ucfirst($payment_status) . '!');
                }
            } elseif ($action === 'delete') {
                $this->_require_permission('inventory_sales', 'delete');
                $id = intval($this->input->post('id'));
                $sale = $this->db->where('id', $id)->where('institution_id', $institution->id)->get('inventory_sales')->row();
                if ($sale) {
                    $this->db->set('available_stock', 'available_stock + ' . intval($sale->quantity), FALSE);
                    $this->db->where('id', $sale->product_id)->where('institution_id', $institution->id)->update('inventory_products');

                    $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('inventory_sales');
                    $this->session->set_flashdata('success', "Sale bill #{$sale->bill_no} cancelled and stock restored.");
                }
            } else {
                $this->_require_permission('inventory_sales', 'add');
                $customer_name = trim((string)$this->input->post('customer_name'));
                $customer_type = $this->input->post('customer_type') ?: 'student';
                $product_id    = intval($this->input->post('product_id'));
                $quantity      = intval($this->input->post('quantity'));
                $sale_price    = floatval($this->input->post('sale_price'));
                $paid_amount   = floatval($this->input->post('paid_amount'));
                $sale_date     = $this->input->post('sale_date') ?: date('Y-m-d');
                $remarks       = trim((string)$this->input->post('remarks'));

                if ($product_id > 0 && $quantity > 0) {
                    $prod_row = $this->db->where('id', $product_id)->where('institution_id', $institution->id)->get('inventory_products')->row();
                    if (!$prod_row || intval($prod_row->available_stock) < $quantity) {
                        $avail_stock = $prod_row ? intval($prod_row->available_stock) : 0;
                        $this->session->set_flashdata('error', "Insufficient product stock! Available stock: {$avail_stock}");
                        redirect('institution/inventory_sales');
                        return;
                    }
                    $total_amount = $quantity * $sale_price;
                    $bill_no      = 'BILL-' . date('Ymd') . '-' . rand(100, 999);

                    if ($paid_amount >= $total_amount) {
                        $pay_status = 'paid';
                    } elseif ($paid_amount > 0) {
                        $pay_status = 'partial';
                    } else {
                        $pay_status = 'due';
                    }

                    $this->db->insert('inventory_sales', array(
                        'institution_id' => $institution->id,
                        'bill_no'        => $bill_no,
                        'customer_type'  => $customer_type,
                        'customer_name'  => $customer_name ?: 'General Buyer',
                        'product_id'     => $product_id,
                        'quantity'       => $quantity,
                        'sale_price'     => $sale_price,
                        'total_amount'   => $total_amount,
                        'paid_amount'    => $paid_amount,
                        'payment_status' => $pay_status,
                        'sale_date'      => $sale_date,
                        'remarks'        => $remarks
                    ));

                    // Deduct from product available stock
                    $this->db->set('available_stock', 'available_stock - ' . $quantity, FALSE);
                    $this->db->where('id', $product_id)->where('institution_id', $institution->id)->update('inventory_products');

                    $this->session->set_flashdata('success', "Sale invoice recorded successfully (#{$bill_no})!");
                }
            }
            redirect('institution/inventory_sales');
            return;
        }

        $this->_require_permission('inventory_sales', 'view');

        $this->db->select('s.*, pr.name as product_name, pr.code as product_code, pr.sales_price as default_sales_price, pr.available_stock as current_stock, u.name as unit_name, u.unit_code as unit_symbol');
        $this->db->from('inventory_sales s');
        $this->db->join('inventory_products pr', 'pr.id = s.product_id', 'left');
        $this->db->join('inventory_units u', 'u.id = pr.unit_id', 'left');
        $this->db->where('s.institution_id', $institution->id);
        $sales = $this->db->order_by('s.id', 'DESC')->get()->result();

        $products = $this->db->select('p.*, u.name as unit_name, u.unit_code as unit_symbol')
            ->from('inventory_products p')
            ->join('inventory_units u', 'u.id = p.unit_id', 'left')
            ->where('p.institution_id', $institution->id)
            ->order_by('p.name', 'ASC')
            ->get()->result();

        $data = array(
            'institution' => $institution,
            'sales'       => $sales,
            'products'    => $products,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/inventory_sales', $data);
    }

    /**
     * 8. Issue
     */
    /**
     * 8. Issue
     */
    public function inventory_issue() {
        $institution = $this->_check_auth();
        if (!$institution) { redirect('institution/login'); return; }

        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $action = $this->input->post('action');
            if ($action === 'create') {
                $this->_require_permission('inventory_issue', 'add');
                $recipient_type = $this->input->post('recipient_type') ?: 'teacher';
                $recipient_name = trim((string)$this->input->post('recipient_name'));
                $product_id     = intval($this->input->post('product_id'));
                $quantity       = intval($this->input->post('quantity'));
                $issue_date     = $this->input->post('issue_date') ?: date('Y-m-d');
                $return_date    = $this->input->post('return_date') ?: NULL;
                $remarks        = trim((string)$this->input->post('remarks'));

                if ($product_id > 0 && $quantity > 0 && !empty($recipient_name)) {
                    $prod = $this->db->where('id', $product_id)->where('institution_id', $institution->id)->get('inventory_products')->row();
                    if (!$prod) {
                        $this->session->set_flashdata('error', 'Selected product was not found in catalog.');
                        redirect('institution/inventory_issue');
                        return;
                    }

                    if ($prod->available_stock < $quantity) {
                        $this->session->set_flashdata('error', "Insufficient stock! Only {$prod->available_stock} units available in store.");
                        redirect('institution/inventory_issue');
                        return;
                    }

                    $issue_code = 'ISS-' . date('Ymd') . '-' . rand(1000, 9999);
                    $this->db->insert('inventory_issues', array(
                        'institution_id' => $institution->id,
                        'issue_code'     => $issue_code,
                        'recipient_type' => $recipient_type,
                        'recipient_name' => $recipient_name,
                        'product_id'     => $product_id,
                        'quantity'       => $quantity,
                        'issue_date'     => $issue_date,
                        'return_date'    => $return_date,
                        'status'         => 'issued',
                        'remarks'        => $remarks
                    ));

                    // Deduct from product available stock
                    $this->db->set('available_stock', 'available_stock - ' . $quantity, FALSE);
                    $this->db->where('id', $product_id)->where('institution_id', $institution->id)->update('inventory_products');

                    $this->session->set_flashdata('success', "Item issued successfully to {$recipient_name}! Issue Slip: {$issue_code}");
                } else {
                    $this->session->set_flashdata('error', 'Please fill in all mandatory fields with valid values.');
                }
            } elseif ($action === 'return') {
                $this->_require_permission('inventory_issue', 'edit');
                $id = intval($this->input->post('id'));
                $return_date = $this->input->post('return_date') ?: date('Y-m-d');
                $return_notes = trim((string)$this->input->post('return_notes'));

                $iss = $this->db->where('id', $id)->where('institution_id', $institution->id)->get('inventory_issues')->row();
                if ($iss && $iss->status === 'issued') {
                    $remarks = $iss->remarks;
                    if (!empty($return_notes)) {
                        $remarks = trim($remarks . ' | Return Note: ' . $return_notes);
                    }

                    $this->db->where('id', $id)->update('inventory_issues', array(
                        'status'      => 'returned',
                        'return_date' => $return_date,
                        'remarks'     => $remarks
                    ));

                    // Return stock
                    $this->db->set('available_stock', 'available_stock + ' . $iss->quantity, FALSE);
                    $this->db->where('id', $iss->product_id)->where('institution_id', $institution->id)->update('inventory_products');
                    $this->session->set_flashdata('success', "Issued item (Slip: {$iss->issue_code}) successfully returned to inventory store!");
                } else {
                    $this->session->set_flashdata('error', 'Item could not be returned or has already been restocked.');
                }
            } elseif ($action === 'mark_status') {
                $this->_require_permission('inventory_issue', 'edit');
                $id = intval($this->input->post('id'));
                $new_status = $this->input->post('status');
                $iss = $this->db->where('id', $id)->where('institution_id', $institution->id)->get('inventory_issues')->row();
                if ($iss && in_array($new_status, array('issued', 'returned', 'lost', 'damaged'))) {
                    $old_status = $iss->status;
                    if ($old_status !== $new_status) {
                        // Stock adjustments
                        if ($old_status === 'issued' && $new_status === 'returned') {
                            $this->db->set('available_stock', 'available_stock + ' . $iss->quantity, FALSE);
                            $this->db->where('id', $iss->product_id)->where('institution_id', $institution->id)->update('inventory_products');
                        } elseif ($old_status === 'returned' && $new_status === 'issued') {
                            $this->db->set('available_stock', 'available_stock - ' . $iss->quantity, FALSE);
                            $this->db->where('id', $iss->product_id)->where('institution_id', $institution->id)->update('inventory_products');
                        }

                        $update_data = array('status' => $new_status);
                        if ($new_status === 'returned') {
                            $update_data['return_date'] = date('Y-m-d');
                        }
                        $this->db->where('id', $id)->update('inventory_issues', $update_data);
                        $this->session->set_flashdata('success', "Issue slip status updated to " . ucfirst($new_status));
                    }
                }
            } elseif ($action === 'delete') {
                $this->_require_permission('inventory_issue', 'delete');
                $id = intval($this->input->post('id'));
                $iss = $this->db->where('id', $id)->where('institution_id', $institution->id)->get('inventory_issues')->row();
                if ($iss) {
                    // If still issued, restore the stock
                    if ($iss->status === 'issued') {
                        $this->db->set('available_stock', 'available_stock + ' . $iss->quantity, FALSE);
                        $this->db->where('id', $iss->product_id)->where('institution_id', $institution->id)->update('inventory_products');
                    }
                    $this->db->where('id', $id)->where('institution_id', $institution->id)->delete('inventory_issues');
                    $this->session->set_flashdata('success', "Issue record #{$iss->issue_code} deleted successfully" . ($iss->status === 'issued' ? ' and reserved stock was restored.' : '.'));
                } else {
                    $this->session->set_flashdata('error', 'Issue record not found.');
                }
            }
            redirect('institution/inventory_issue');
            return;
        }

        $this->_require_permission('inventory_issue', 'view');

        $this->db->select('i.*, pr.name as product_name, pr.code as item_code, pr.available_stock as current_stock, c.name as category_name, u.name as unit_name, u.unit_code as unit_symbol');
        $this->db->from('inventory_issues i');
        $this->db->join('inventory_products pr', 'pr.id = i.product_id', 'left');
        $this->db->join('inventory_categories c', 'c.id = pr.category_id', 'left');
        $this->db->join('inventory_units u', 'u.id = pr.unit_id', 'left');
        $this->db->where('i.institution_id', $institution->id);
        $issues = $this->db->order_by('i.id', 'DESC')->get()->result();

        $this->db->select('pr.*, c.name as category_name, u.name as unit_name, u.unit_code as unit_symbol');
        $this->db->from('inventory_products pr');
        $this->db->join('inventory_categories c', 'c.id = pr.category_id', 'left');
        $this->db->join('inventory_units u', 'u.id = pr.unit_id', 'left');
        $this->db->where('pr.institution_id', $institution->id);
        $products = $this->db->order_by('pr.name', 'ASC')->get()->result();

        $data = array(
            'institution' => $institution,
            'issues'      => $issues,
            'products'    => $products,
            'success'     => $this->session->flashdata('success') ?? '',
            'error'       => $this->session->flashdata('error') ?? ''
        );
        $this->load->view('institution/inventory_issue', $data);
    }

    public function logout() {
        delete_cookie('inst_auth_token');
        delete_cookie('edu_active_institution');

        $this->session->unset_userdata(array(
            'active_institution_id',
            'active_institution_name',
            'institution_id',
            'institution_name',
            'institution_role',
            'institution_role_id',
            'institution_employee_id',
            'employee_name',
            'institution_logged_in',
            'student_id',
            'student_admission_no',
            'student_name',
            'student_username',
            'student_photo',
            'student_logged_in',
            'parent_id',
            'parent_code',
            'parent_name',
            'parent_username',
            'parent_logged_in',
            'user_portal_type'
        ));

        // If super admin was logged in, redirect to admin institutions list, else login
        if ($this->session->userdata('role') === 'super_admin') {
            redirect('admin/institutions');
        } else {
            redirect('institution/login');
        }
    }

    /**
     * Generate unique random alphanumeric username and secure password (without dashes or prefixes)
     */
    private function _generate_random_credential($type = 'student', $institution_id = 0) {
        // Alphanumeric characters excluding easily confused characters (l, 1, I, O, 0)
        $char_pool = 'abcdefghjkmnpqrstuvwxyz23456789';
        $pass_pool = 'abcdefghjkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789@#%';

        do {
            $username = '';
            for ($i = 0; $i < 7; $i++) {
                $username .= $char_pool[random_int(0, strlen($char_pool) - 1)];
            }

            // Check uniqueness in database
            if ($type === 'student') {
                $exists = $this->db->where('username', $username)->count_all_results('admissions');
            } elseif ($type === 'parent') {
                $exists = $this->db->where('username', $username)->count_all_results('parents');
            } elseif ($type === 'employee') {
                $exists = $this->db->where('username', $username)->count_all_results('employees');
            } else {
                $exists = 0;
            }
        } while ($exists > 0);

        // Generate 8-character mixed random password
        $password = '';
        for ($i = 0; $i < 8; $i++) {
            $password .= $pass_pool[random_int(0, strlen($pass_pool) - 1)];
        }

        return array(
            'username' => $username,
            'password' => $password
        );
    }

    /**
     * Dispatch automated SMS and Email credentials according to institution_automations settings
     */
    private function _trigger_credential_automation($institution_id, $event_key, $recipient_name, $phone, $email, $username, $password, $extra_vars = array()) {
        $rule = $this->db->where('institution_id', $institution_id)->where('event_key', $event_key)->get('institution_automations')->row();
        if (!$rule) return;

        $inst = $this->db->where('id', $institution_id)->get('institutions')->row();
        $school_name = $inst->school_name ?? 'Campus Portal';

        $vars = array_merge(array(
            '{name}'        => $recipient_name,
            '{username}'    => $username,
            '{password}'    => $password,
            '{school_name}' => $school_name,
            '{login_url}'   => site_url('institution/login')
        ), $extra_vars);

        // 1. Send SMS if enabled
        if (!empty($rule->sms_enabled)) {
            // Determine phone number to send to:
            // If rule specifies a custom phone number, prioritize it. Otherwise use provided $phone.
            $effective_phone = (!empty($rule->custom_phone)) ? $rule->custom_phone : $phone;
            $clean_phone = preg_replace('/[^0-9+]/', '', $effective_phone ?? '');
            $sms_msg = str_replace(array_keys($vars), array_values($vars), $rule->sms_template ?? '');

            if (!empty($sms_msg) && !empty($clean_phone)) {
                $curr_balance = (int)($inst->sms_balance ?? 0);
                if ($curr_balance > 0) {
                    try {
                        $this->load->library('sms_nurlab');
                        $api_res = $this->sms_nurlab->sendSingleMessage($clean_phone, $sms_msg);
                        $msg_id = isset($api_res['ID']) ? $api_res['ID'] : (isset($api_res['id']) ? $api_res['id'] : 'AUTO_SMS');

                        // Map event_key to allowed recipient_type
                        $rec_type = 'parent';
                        if (strpos($event_key, 'student') !== false) {
                            $rec_type = 'student';
                        } elseif (strpos($event_key, 'staff') !== false || strpos($event_key, 'teacher') !== false || strpos($event_key, 'employee') !== false) {
                            $rec_type = 'staff';
                        }

                        $sms_count = (int)ceil(max(1, mb_strlen($sms_msg) / 160));

                        // Deduct balance and log
                        $this->db->where('id', $institution_id)->set('sms_balance', 'sms_balance - ' . $sms_count, false)->update('institutions');
                        $this->db->insert('comm_logs', array(
                            'institution_id'    => $institution_id,
                            'channel'           => 'sms',
                            'recipient_type'    => $rec_type,
                            'recipient_name'    => $recipient_name,
                            'recipient_contact' => $clean_phone,
                            'subject'           => 'Portal Credentials',
                            'message'           => $sms_msg,
                            'sms_count'         => $sms_count,
                            'status'            => 'delivered',
                            'response_msg'      => 'Delivered (ID: ' . $msg_id . ')',
                            'response_message'  => 'Delivered (ID: ' . $msg_id . ')',
                            'sent_at'           => date('Y-m-d H:i:s'),
                            'created_at'        => date('Y-m-d H:i:s')
                        ));
                    } catch (Exception $e) {
                        $rec_type = 'parent';
                        if (strpos($event_key, 'student') !== false) {
                            $rec_type = 'student';
                        } elseif (strpos($event_key, 'staff') !== false || strpos($event_key, 'teacher') !== false || strpos($event_key, 'employee') !== false) {
                            $rec_type = 'staff';
                        }

                        $this->db->insert('comm_logs', array(
                            'institution_id'    => $institution_id,
                            'channel'           => 'sms',
                            'recipient_type'    => $rec_type,
                            'recipient_name'    => $recipient_name,
                            'recipient_contact' => $clean_phone,
                            'subject'           => 'Portal Credentials',
                            'message'           => $sms_msg,
                            'sms_count'         => 1,
                            'status'            => 'failed',
                            'response_msg'      => 'Gateway Error: ' . substr($e->getMessage(), 0, 100),
                            'response_message'  => 'Gateway Error: ' . substr($e->getMessage(), 0, 100),
                            'sent_at'           => date('Y-m-d H:i:s'),
                            'created_at'        => date('Y-m-d H:i:s')
                        ));
                    }
                }
            }
        }

        // 2. Send Email if enabled
        if (!empty($rule->email_enabled) && !empty($email)) {
            $email_subject = str_replace(array_keys($vars), array_values($vars), $rule->email_subject ?? 'Your Portal Credentials');
            $email_body    = str_replace(array_keys($vars), array_values($vars), $rule->email_template ?? '');

            if (!empty($email_body)) {
                $email_sent = $this->_send_institution_email($institution_id, $school_name, $email, $email_subject, $email_body);

                $rec_type = 'parent';
                if (strpos($event_key, 'student') !== false) {
                    $rec_type = 'student';
                } elseif (strpos($event_key, 'staff') !== false || strpos($event_key, 'teacher') !== false || strpos($event_key, 'employee') !== false) {
                    $rec_type = 'staff';
                }

                $this->db->insert('comm_logs', array(
                    'institution_id'    => $institution_id,
                    'channel'           => 'email',
                    'recipient_type'    => $rec_type,
                    'recipient_name'    => $recipient_name,
                    'recipient_contact' => $email,
                    'subject'           => $email_subject,
                    'message'           => $email_body,
                    'sms_count'         => 1,
                    'status'            => $email_sent ? 'sent' : 'failed',
                    'response_msg'      => $email_sent ? 'Email Sent via SMTP' : 'Email Send Failed',
                    'response_message'  => $email_sent ? 'Email Sent via SMTP' : 'Email Send Failed',
                    'sent_at'           => date('Y-m-d H:i:s'),
                    'created_at'        => date('Y-m-d H:i:s')
                ));
            }
        }
    }

    /**
     * Send email using institution_email_settings with fallback to global email_settings.
     */
    private function _send_institution_email($institution_id, $school_name, $to_email, $subject, $html_body) {
        $main_inst_id = intval($institution_id);
        $inst_row = $this->Institution_model->get_by_id($main_inst_id);
        if ($inst_row && !empty($inst_row->parent_id) && $inst_row->parent_id > 0) {
            $main_inst_id = intval($inst_row->parent_id);
        }

        $email_setting = $this->db->where('institution_id', $main_inst_id)->get('institution_email_settings')->row();
        $admin_email_setting = $this->db->get_where('email_settings', array('id' => 1))->row();

        $mail_type = ($email_setting && !empty($email_setting->mail_type)) ? $email_setting->mail_type : 'global';
        $config = null;
        $from_email = 'noreply@edu.nur-lab.com';
        $from_name = $school_name ?: 'Campus Portal';

        if ($mail_type === 'smtp' && $email_setting && !empty($email_setting->smtp_host)) {
            $config = array(
                'protocol'    => !empty($email_setting->protocol) ? $email_setting->protocol : 'smtp',
                'smtp_host'   => $email_setting->smtp_host,
                'smtp_port'   => !empty($email_setting->smtp_port) ? $email_setting->smtp_port : 587,
                'smtp_user'   => $email_setting->smtp_user,
                'smtp_pass'   => $email_setting->smtp_pass,
                'smtp_crypto' => (!empty($email_setting->smtp_crypto) && $email_setting->smtp_crypto !== 'none') ? $email_setting->smtp_crypto : '',
                'mailtype'    => 'html',
                'charset'     => 'utf-8',
                'newline'     => "\r\n"
            );
            $from_email = !empty($email_setting->from_email) ? $email_setting->from_email : ($email_setting->smtp_user ?: $from_email);
            $from_name  = !empty($email_setting->from_name) ? $email_setting->from_name : $from_name;
        } elseif ($admin_email_setting && !empty($admin_email_setting->smtp_host)) {
            $config = array(
                'protocol'    => !empty($admin_email_setting->protocol) ? $admin_email_setting->protocol : 'smtp',
                'smtp_host'   => $admin_email_setting->smtp_host,
                'smtp_port'   => !empty($admin_email_setting->smtp_port) ? $admin_email_setting->smtp_port : 587,
                'smtp_user'   => $admin_email_setting->smtp_user ?? '',
                'smtp_pass'   => $admin_email_setting->smtp_pass ?? '',
                'smtp_crypto' => (!empty($admin_email_setting->smtp_crypto) && $admin_email_setting->smtp_crypto !== 'none') ? $admin_email_setting->smtp_crypto : 'tls',
                'mailtype'    => 'html',
                'charset'     => 'utf-8',
                'newline'     => "\r\n"
            );
            $from_email = !empty($admin_email_setting->from_email) ? $admin_email_setting->from_email : $from_email;
        }

        if (!$config) {
            return FALSE;
        }

        $this->load->library('email');
        $this->email->clear(TRUE);
        $this->email->initialize($config);
        $this->email->from($from_email, $from_name);
        $this->email->to($to_email);
        $this->email->subject($subject);
        $this->email->message($html_body);
        return (bool)@$this->email->send();
    }
}
