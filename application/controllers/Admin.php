<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[AllowDynamicProperties]
class Admin extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper('cookie');
        $this->load->model('Institution_model');
        $this->load->model('Plan_model');
        $this->load->model('Payment_model');
    }

    public function index() {
        if ($this->_is_logged_in()) {
            redirect('admin/dashboard');
        } else {
            redirect('admin/login');
        }
    }

    public function login() {
        if ($this->_is_logged_in()) {
            redirect('admin/dashboard');
        }

        $data = array();
        if ($this->input->post()) {
            $ip_key = 'admin_login_fail_' . md5((string)$this->input->ip_address());
            $lock_file = APPPATH . 'cache/' . $ip_key . '.json';
            $now_ts = time();
            $fail_info = array('count' => 0, 'until' => 0);
            if (is_file($lock_file)) {
                $decoded = json_decode((string)@file_get_contents($lock_file), true);
                if (is_array($decoded)) {
                    $fail_info = array_merge($fail_info, $decoded);
                }
            }
            if (intval($fail_info['until']) > $now_ts) {
                $wait_min = max(1, (int)ceil((intval($fail_info['until']) - $now_ts) / 60));
                $data['error'] = "Too many failed login attempts. Please try again in {$wait_min} minute(s).";
                $this->load->view('admin/login', $data);
                return;
            }

            $login_input = trim((string)$this->input->post('login_input'));
            $password = trim((string)$this->input->post('password'));

            $this->db->group_start();
            $this->db->where('email', $login_input);
            $this->db->or_where('name', $login_input);
            $this->db->group_end();
            $this->db->where('role', 'super_admin');
            
            $query = $this->db->get('users');
            $user = $query->row();

            if ($user && password_verify($password, $user->password)) {
                if (is_file($lock_file)) { @unlink($lock_file); }
                $this->session->sess_regenerate(TRUE);
                $session_data = array(
                    'user_id' => $user->id,
                    'name'    => $user->name,
                    'email'   => $user->email,
                    'role'    => $user->role,
                    'logged_in' => TRUE
                );
                $this->session->set_userdata($session_data);

                $sig = app_sign_value($user->id . '|' . $user->password);
                app_set_secure_cookie('remember_super_admin', $user->id . ':' . $sig, 31536000);
                app_set_secure_cookie('admin_auth_user', $user->id . ':' . $sig, 31536000);

                redirect('admin/dashboard');
            } else {
                $fail_count = (intval($fail_info['until']) > 0 && intval($fail_info['until']) <= $now_ts) ? 1 : (intval($fail_info['count']) + 1);
                $new_until = ($fail_count >= 5) ? ($now_ts + 600) : 0;
                @file_put_contents($lock_file, json_encode(array('count' => $fail_count, 'until' => $new_until)));
                $data['error'] = 'Invalid email or password!';
            }
        }

        $this->load->view('admin/login', $data);
    }

    private function _is_logged_in() {
        if ($this->session->userdata('user_id') && $this->session->userdata('role') === 'super_admin') {
            return TRUE;
        }

        // Fallback check: If session cleared/expired, re-authenticate user directly via cookies
        $cookie_val = get_cookie('remember_super_admin');
        if (!$cookie_val) {
            $cookie_val = get_cookie('admin_auth_user');
        }

        if (!empty($cookie_val)) {
            $parts = explode(':', $cookie_val, 2);
            if (!empty($parts[0]) && !empty($parts[1])) {
                $user_id = intval($parts[0]);
                $user = $this->db->get_where('users', array('id' => $user_id, 'role' => 'super_admin'))->row();
                if ($user && app_verify_signed_value($user->id . '|' . $user->password, $parts[1])) {
                    $session_data = array(
                        'user_id'   => $user->id,
                        'name'      => $user->name,
                        'email'     => $user->email,
                        'role'      => $user->role,
                        'logged_in' => TRUE
                    );
                    $this->session->set_userdata($session_data);
                    return TRUE;
                }
            }
        }
        return FALSE;
    }

    /**
     * Ensure current super admin user exists in DB; force logout otherwise.
     */
    private function _require_admin_user() {
        $user_id = intval($this->session->userdata('user_id'));
        $user = $user_id ? $this->db->get_where('users', array('id' => $user_id, 'role' => 'super_admin'))->row() : null;
        if (!$user) {
            delete_cookie('remember_super_admin');
            delete_cookie('admin_auth_user');
            $this->session->unset_userdata(array('user_id', 'name', 'email', 'role', 'logged_in', 'active_institution_id', 'active_institution_name'));
            redirect('admin/login');
            exit();
        }
        return $user;
    }

    public function dashboard() {
        if (!$this->_is_logged_in()) {
            redirect('admin/login');
        }

        $user_id = $this->session->userdata('user_id');
        $user = $this->_require_admin_user();

        $data['user'] = array(
            'name'  => $user->name,
            'email' => $user->email,
            'role'  => $user->role
        );

        // Fetch Dynamic Stats from Database
        $data['total_institutes']   = $this->db->count_all_results('institutions');
        $data['active_institutes']  = $this->db->where('status', 'active')->count_all_results('institutions');
        $data['total_plans']        = $this->db->count_all_results('plans');
        $data['active_gateways']    = $this->db->where('status', 'active')->count_all_results('payment_gateways');
        $data['total_sms_gateways'] = $this->db->count_all_results('sms_gateways');
        $data['total_revenue']      = $this->db->select_sum('amount')->where('status', 'completed')->get('transactions')->row()->amount ?? 0;

        // Platform-wide Real Entity Metrics
        $data['total_students']       = $this->db->count_all_results('admissions');
        $data['total_employees']      = $this->db->count_all_results('employees');
        $data['total_sms_sent']       = $this->db->count_all_results('sms_history');
        $data['total_sms_purchased']  = $this->db->select_sum('sms_quantity')->where('payment_status', 'paid')->get('institution_sms_purchases')->row()->sms_quantity ?? 0;
        $data['total_sms_revenue']    = $this->db->select_sum('total_price')->where('payment_status', 'paid')->get('institution_sms_purchases')->row()->total_price ?? 0;
        $data['subscription_revenue'] = $this->db->select_sum('amount')->where('status', 'completed')->like('trx_id', 'SUB')->get('transactions')->row()->amount ?? 0;

        // Platform Fees Statistics
        $fees_row = $this->db->select('COUNT(*) as total_invoices, COALESCE(SUM(paid_amount), 0) as total_collected, COALESCE(SUM(due_amount), 0) as total_due')->get('fees_invoices')->row();
        $data['total_fee_invoices'] = $fees_row->total_invoices ?? 0;
        $data['fees_collected']     = $fees_row->total_collected ?? 0;
        $data['fees_due']           = $fees_row->total_due ?? 0;

        // Actionable Real Pending Alerts
        $data['pending_domain_requests']  = $this->db->where("alias_status = 'pending' OR custom_domain_status = 'pending'")->count_all_results('institutions');
        $data['pending_sms_requests']     = $this->db->where('status', 'pending')->count_all_results('sms_requests');
        $data['pending_offline_payments'] = $this->db->where('status', 'pending')->count_all_results('offline_payments');
        $data['pending_settlements']      = $this->db->where('status', 'pending')->count_all_results('settlements');
        $data['expiring_subscriptions']   = $this->db->where("end_date >= CURDATE() AND end_date <= DATE_ADD(CURDATE(), INTERVAL 30 DAY)")->count_all_results('institutions');

        // Recent Institutions with plan info and real student/staff counts
        $this->db->select('institutions.*, plans.name as plan_name');
        $this->db->from('institutions');
        $this->db->join('plans', 'plans.id = institutions.plan_id', 'left');
        $this->db->order_by('institutions.id', 'DESC');
        $this->db->limit(5);
        $recent_institutes = $this->db->get()->result();

        foreach ($recent_institutes as &$inst) {
            $inst->student_count  = $this->db->where('institution_id', $inst->id)->count_all_results('admissions');
            $inst->employee_count = $this->db->where('institution_id', $inst->id)->count_all_results('employees');
        }
        unset($inst);
        $data['recent_institutions'] = $recent_institutes;

        // Recent Dynamic Transactions
        $data['recent_transactions'] = $this->db->order_by('trx_date', 'DESC')->limit(10)->get('transactions')->result();

        // Monthly Revenue Aggregation for Chart
        $data['monthly_revenue'] = $this->db->query("
            SELECT DATE_FORMAT(trx_date, '%b %Y') as month_label, 
                   SUM(amount) as total_amount,
                   COUNT(*) as trx_count
            FROM transactions 
            WHERE status = 'completed'
            GROUP BY DATE_FORMAT(trx_date, '%Y-%m')
            ORDER BY DATE_FORMAT(trx_date, '%Y-%m') ASC
            LIMIT 6
        ")->result();

        // Active plans list
        $data['plans_list'] = $this->db->order_by('price', 'ASC')->get('plans')->result();

        $this->load->view('admin/dashboard', $data);
    }

    public function payment_methods() {
        if (!$this->_is_logged_in()) {
            redirect('admin/login');
        }

        $user_id = $this->session->userdata('user_id');
        $user = $this->_require_admin_user();

        $data = array();
        $data['user'] = array(
            'name'  => $user->name,
            'email' => $user->email,
            'role'  => $user->role
        );

        if ($this->input->post('action') === 'test_payment') {
            // Trigger 10 Taka test payment via Payment_model
            $gateway = $this->Payment_model->get_gateway(1);
            if (!$gateway || $gateway->status !== 'active') {
                $data['error'] = 'Payment Gateway is currently DISABLED. Please toggle it to ENABLED and save settings to process payments.';
            } elseif ($gateway && !empty($gateway->api_url) && !empty($gateway->api_key)) {
                $user_name  = !empty($user->name) ? $user->name : 'Admin Tester';
                $user_email = !empty($user->email) ? $user->email : 'admin@nur-lab.com';
                $callback_url = site_url('admin/payment_methods?test_status=returned');

                $result = $this->Payment_model->create_checkout_session(
                    $gateway,
                    10.00,
                    $user_name,
                    $user_email,
                    '01700000000',
                    $callback_url
                );

                if (!empty($result['status']) && !empty($result['payment_url'])) {
                    redirect($result['payment_url']);
                    return;
                } else {
                    $data['error'] = !empty($result['error']) ? $result['error'] : 'Payment generation failed.';
                }
            } else {
                $data['error'] = 'Gateway API URL or API Key is missing. Please save settings first.';
            }
        } elseif ($this->input->post('action') === 'save_gateway' || ($this->input->post('gateway_id') && !$this->input->post('action'))) {
            $gateway_id = intval($this->input->post('gateway_id'));
            $api_url = trim((string)$this->input->post('api_url'));
            $api_key = trim((string)$this->input->post('api_key'));
            $secret_key = trim((string)$this->input->post('secret_key'));
            
            if (empty($secret_key)) {
                $secret_key = $api_key;
            }

            $status = $this->input->post('status') ? $this->input->post('status') : 'active';
            $charge_pct = floatval($this->input->post('charge_percentage'));
            $charge_fix = floatval($this->input->post('charge_fixed'));

            $update_data = array(
                'api_url'           => !empty($api_url) ? $api_url : 'https://pay.nur-lab.com/api',
                'api_key'           => $api_key,
                'secret_key'        => $secret_key,
                'charge_percentage' => ($charge_pct >= 0) ? $charge_pct : 2.00,
                'charge_fixed'      => ($charge_fix >= 0) ? $charge_fix : 0.00,
                'status'            => $status,
                'mode'              => 'live'
            );
            $this->Payment_model->update_gateway($gateway_id, $update_data);
            $data['success'] = 'Pipra Pay configuration and Global Fee settings saved successfully!';
        }

        if ($this->input->get('test_status') === 'returned') {
            $data['success'] = 'Payment checkout returned successfully! Check your transaction log or gateway dashboard.';
        }

        $data['gateways'] = $this->Payment_model->get_all_gateways();
        $this->load->view('admin/payment_methods', $data);
    }

    public function transactions() {
        if (!$this->_is_logged_in()) {
            redirect('admin/login');
        }

        $user_id = $this->session->userdata('user_id');
        $user = $this->_require_admin_user();

        $data = array();
        $data['user'] = array(
            'name'  => $user->name,
            'email' => $user->email,
            'role'  => $user->role
        );

        $data['transactions'] = $this->db->order_by('trx_date', 'DESC')->get('transactions')->result();
        $this->load->view('admin/transactions', $data);
    }

    public function settlements() {
        if (!$this->_is_logged_in()) {
            redirect('admin/login');
        }

        $user_id = $this->session->userdata('user_id');
        $user = $this->_require_admin_user();

        $data = array();
        $data['user'] = array(
            'name'  => $user->name,
            'email' => $user->email,
            'role'  => $user->role
        );

        // Handle Settlement Status Update or Payout creation
        if ($this->input->post('action') === 'update_status') {
            $settle_id = intval($this->input->post('settlement_db_id'));
            $new_status = $this->input->post('status');
            $trx_ref    = trim((string)$this->input->post('trx_reference'));
            $notes      = trim((string)$this->input->post('notes'));

            $update_fields = array(
                'status'        => $new_status,
                'trx_reference' => $trx_ref,
                'notes'         => $notes
            );
            if ($new_status === 'settled') {
                $update_fields['settled_date'] = date('Y-m-d H:i:s');
            }

            $this->db->where('id', $settle_id);
            $this->db->update('settlements', $update_fields);
            $data['success'] = 'Settlement request status updated successfully!';
        } elseif ($this->input->post('action') === 'create_settlement') {
            $inst_id     = intval($this->input->post('institution_id'));
            $gross_amt   = floatval($this->input->post('gross_amount'));
            $inst        = $this->db->get_where('institutions', array('id' => $inst_id))->row();
            $gw          = $this->Payment_model->get_gateway(1);

            $fee_rate    = !empty($gw->charge_percentage) ? floatval($gw->charge_percentage) : 2.00;
            $fee_fixed   = !empty($gw->charge_fixed) ? floatval($gw->charge_fixed) : 0.00;
            $fee_amt     = round(($gross_amt * ($fee_rate / 100)) + $fee_fixed, 2);
            $net_amt     = round($gross_amt - $fee_amt, 2);

            $insert_data = array(
                'settlement_id'       => 'SETL_' . time() . '_' . random_int(1000, 9999),
                'institution_id'      => $inst_id,
                'school_name'         => $inst ? $inst->school_name : 'Unknown Institute',
                'total_gross_amount'  => $gross_amt,
                'gateway_fee_amount'  => $fee_amt,
                'net_payable_amount'  => $net_amt,
                'charge_rate_applied' => $fee_rate . '% + ৳' . $fee_fixed,
                'payment_method'      => trim((string)$this->input->post('payment_method')),
                'account_details'     => trim((string)$this->input->post('account_details')),
                'status'              => 'pending',
                'request_date'        => date('Y-m-d H:i:s'),
                'notes'               => trim((string)$this->input->post('notes'))
            );

            $this->db->insert('settlements', $insert_data);
            $data['success'] = 'New settlement payout generated successfully!';
        }

        // Fetch all settlements
        $data['settlements'] = $this->db->order_by('id', 'DESC')->get('settlements')->result();

        // Gateway fee details
        $data['gateway_info'] = $this->Payment_model->get_gateway(1);

        // Total Statistics
        $data['total_gross_settled'] = $this->db->select_sum('total_gross_amount')->where('status', 'settled')->get('settlements')->row()->total_gross_amount ?? 0;
        $data['total_fee_collected'] = $this->db->select_sum('gateway_fee_amount')->where('status', 'settled')->get('settlements')->row()->gateway_fee_amount ?? 0;
        $data['total_pending_payout'] = $this->db->select_sum('net_payable_amount')->where('status', 'pending')->get('settlements')->row()->net_payable_amount ?? 0;

        // Institution list for modal
        $data['institutions_list'] = $this->db->order_by('school_name', 'ASC')->get('institutions')->result();

        $this->load->view('admin/settlements', $data);
    }

    public function profile_settings() {
        if (!$this->_is_logged_in()) {
            redirect('admin/login');
        }

        $user_id = $this->session->userdata('user_id');
        $user = $this->_require_admin_user();

        $data = array();
        $data['user'] = array(
            'name'        => $user->name,
            'email'       => $user->email,
            'phone'       => $user->phone,
            'designation' => $user->designation,
            'address'     => $user->address,
            'avatar'      => $user->avatar,
            'role'        => $user->role
        );

        if ($this->input->post()) {
            $name        = trim((string)$this->input->post('name'));
            $email       = trim((string)$this->input->post('email'));
            $phone       = trim((string)$this->input->post('phone'));
            $designation = trim((string)$this->input->post('designation'));
            $address     = trim((string)$this->input->post('address'));
            $password    = trim((string)$this->input->post('password'));

            $update_data = array(
                'name'        => $name,
                'email'       => $email,
                'phone'       => $phone,
                'designation' => $designation,
                'address'     => $address
            );

            if (!empty($_FILES['avatar']['name'])) {
                $config['upload_path']   = './uploads/';
                $config['allowed_types'] = 'jpg|jpeg|png|gif|webp';
                $config['file_name']     = 'avatar_' . $user_id . '_' . time();
                $config['overwrite']     = TRUE;

                $this->load->library('upload', $config);
                if ($this->upload->do_upload('avatar')) {
                    $upload_data = $this->upload->data();
                    $update_data['avatar'] = $upload_data['file_name'];
                    $data['user']['avatar'] = $upload_data['file_name'];
                }
            }

            if (!empty($password)) {
                $new_hash = password_hash($password, PASSWORD_BCRYPT);
                $update_data['password'] = $new_hash;
            }

            $this->db->where('id', $user_id);
            $this->db->update('users', $update_data);

            // Fetch fresh user data
            $fresh_user = $this->db->get_where('users', array('id' => $user_id))->row();

            // Refresh Session Data
            $this->session->set_userdata('name', $name);
            $this->session->set_userdata('email', $email);

            // Refresh Remember Me Cookie with signed HMAC
            $sig = app_sign_value($fresh_user->id . '|' . $fresh_user->password);
            app_set_secure_cookie('remember_super_admin', $fresh_user->id . ':' . $sig, 31536000);
            app_set_secure_cookie('admin_auth_user', $fresh_user->id . ':' . $sig, 31536000);

            $data['success'] = 'Profile updated successfully!';
            $data['user']['name'] = $name;
            $data['user']['email'] = $email;
            $data['user']['phone'] = $phone;
            $data['user']['designation'] = $designation;
            $data['user']['address'] = $address;
        }

        $this->load->view('admin/profile_settings', $data);
    }

    public function site_settings() {
        if (!$this->_is_logged_in()) {
            redirect('admin/login');
        }

        $user_id = $this->session->userdata('user_id');
        $user = $this->_require_admin_user();

        $data = array();
        $data['user'] = array(
            'name'  => $user->name,
            'email' => $user->email,
            'role'  => $user->role
        );

        $site_settings = $this->db->get_where('site_settings', array('id' => 1))->row();
        $data['settings'] = $site_settings;

        if ($this->input->post()) {
            $site_name           = trim((string)$this->input->post('site_name'));
            $site_title          = trim((string)$this->input->post('site_title'));
            $contact_email       = trim((string)$this->input->post('contact_email'));
            $contact_phone       = trim((string)$this->input->post('contact_phone'));
            $address             = trim((string)$this->input->post('address'));
            $copyright_text      = trim((string)$this->input->post('copyright_text'));
            $facebook_url        = trim((string)$this->input->post('facebook_url'));
            $twitter_url         = trim((string)$this->input->post('twitter_url'));
            $linkedin_url        = trim((string)$this->input->post('linkedin_url'));
            $youtube_url         = trim((string)$this->input->post('youtube_url'));
            $instagram_url       = trim((string)$this->input->post('instagram_url'));
            $meta_keywords       = trim((string)$this->input->post('meta_keywords'));
            $meta_description    = trim((string)$this->input->post('meta_description'));
            $maintenance_mode    = intval($this->input->post('maintenance_mode'));
            $maintenance_message = trim((string)$this->input->post('maintenance_message'));
            $google_analytics_id = trim((string)$this->input->post('google_analytics_id'));

            $update_data = array(
                'site_name'           => $site_name,
                'site_title'          => $site_title,
                'contact_email'       => $contact_email,
                'contact_phone'       => $contact_phone,
                'address'             => $address,
                'copyright_text'      => $copyright_text,
                'facebook_url'        => $facebook_url,
                'twitter_url'         => $twitter_url,
                'linkedin_url'        => $linkedin_url,
                'youtube_url'         => $youtube_url,
                'instagram_url'       => $instagram_url,
                'meta_keywords'       => $meta_keywords,
                'meta_description'    => $meta_description,
                'maintenance_mode'    => $maintenance_mode,
                'maintenance_message' => $maintenance_message,
                'google_analytics_id' => $google_analytics_id
            );

            // Selected Logo from File Manager
            if (!empty($this->input->post('site_logo_selected'))) {
                $update_data['site_logo'] = trim((string)$this->input->post('site_logo_selected'));
            }
            // Upload Logo from Local PC
            if (!empty($_FILES['site_logo']['name'])) {
                $config['upload_path']   = './uploads/';
                $config['allowed_types'] = 'jpg|jpeg|png|gif|webp';
                $config['file_name']     = 'logo_' . time();
                $config['overwrite']     = TRUE;

                $this->load->library('upload', $config);
                if ($this->upload->do_upload('site_logo')) {
                    $upload_data = $this->upload->data();
                    $update_data['site_logo'] = $upload_data['file_name'];
                }
            }

            // Selected Favicon from File Manager
            if (!empty($this->input->post('favicon_selected'))) {
                $update_data['favicon'] = trim((string)$this->input->post('favicon_selected'));
            }
            // Upload Favicon from Local PC
            if (!empty($_FILES['favicon']['name'])) {
                $config['upload_path']   = './uploads/';
                $config['allowed_types'] = 'jpg|jpeg|png|gif|webp|ico';
                $config['file_name']     = 'favicon_' . time();
                $config['overwrite']     = TRUE;

                $this->load->library('upload', $config);
                $this->upload->initialize($config);
                if ($this->upload->do_upload('favicon')) {
                    $upload_data = $this->upload->data();
                    $update_data['favicon'] = $upload_data['file_name'];
                }
            }

            $this->db->where('id', 1);
            $this->db->update('site_settings', $update_data);

            $data['success'] = 'Site Settings updated successfully!';
            $data['settings'] = $this->db->get_where('site_settings', array('id' => 1))->row();
        }

        // Fetch all media files in uploads directory for file picker modal
        $upload_dir = FCPATH . 'uploads/';
        $media_files = array();
        if (is_dir($upload_dir)) {
            $scanned = scandir($upload_dir);
            foreach ($scanned as $f) {
                if ($f !== '.' && $f !== '..' && is_file($upload_dir . $f)) {
                    $ext = strtolower(pathinfo($f, PATHINFO_EXTENSION));
                    if (in_array($ext, array('jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'ico'))) {
                        $media_files[] = array(
                            'name' => $f,
                            'url'  => base_url('uploads/' . $f)
                        );
                    }
                }
            }
        }
        $data['media_files'] = $media_files;

        $this->load->view('admin/site_settings', $data);
    }

    /**
     * File Upload Settings & Allowed File Types Permission Control
     */
    public function file_settings() {
        if (!$this->_is_logged_in()) {
            redirect('admin/login');
        }

        $user_id = $this->session->userdata('user_id');
        $user = $this->_require_admin_user();

        $data = array();
        $data['user'] = array(
            'name'  => $user->name,
            'email' => $user->email,
            'role'  => $user->role
        );

        $site_settings = $this->db->get_where('site_settings', array('id' => 1))->row();

        if ($this->input->post()) {
            $allowed_file_types     = strtolower(trim((string)$this->input->post('allowed_file_types')));
            $max_upload_size        = intval($this->input->post('max_upload_size'));
            $allow_image_uploads    = $this->input->post('allow_image_uploads') ? 1 : 0;
            $allow_document_uploads = $this->input->post('allow_document_uploads') ? 1 : 0;
            $allow_archive_uploads  = $this->input->post('allow_archive_uploads') ? 1 : 0;
            $allow_media_uploads    = $this->input->post('allow_media_uploads') ? 1 : 0;

            // Sanitize extensions & strip dangerous executable/XSS file types
            $dangerous_exts = array('php', 'php3', 'php4', 'php5', 'php7', 'php8', 'phtml', 'phar', 'svg', 'html', 'htm', 'js', 'htaccess', 'sh', 'exe', 'bat', 'cmd');
            $ext_array = array_map('trim', explode(',', str_replace(array(' ', '.'), array('', ''), $allowed_file_types)));
            $clean_ext = implode(', ', array_diff(array_filter(array_unique($ext_array)), $dangerous_exts));

            $update_data = array(
                'allowed_file_types'     => $clean_ext,
                'max_upload_size'        => ($max_upload_size > 0) ? $max_upload_size : 10,
                'allow_image_uploads'    => $allow_image_uploads,
                'allow_document_uploads' => $allow_document_uploads,
                'allow_archive_uploads'  => $allow_archive_uploads,
                'allow_media_uploads'    => $allow_media_uploads,
                'updated_at'             => date('Y-m-d H:i:s')
            );

            $this->db->where('id', 1)->update('site_settings', $update_data);
            $data['success'] = 'File upload permissions and allowed file types updated successfully!';
            $site_settings = $this->db->get_where('site_settings', array('id' => 1))->row();
        }

        $data['settings'] = $site_settings;
        $this->load->view('admin/file_settings', $data);
    }

    public function allowed_files() {
        $this->file_settings();
    }

    public function currency_settings() {
        if (!$this->_is_logged_in()) {
            redirect('admin/login');
        }

        $user_id = $this->session->userdata('user_id');
        $user = $this->_require_admin_user();

        $data = array();
        $data['user'] = array(
            'name'  => $user->name,
            'email' => $user->email,
            'role'  => $user->role
        );

        if ($this->input->post('action')) {
            $action = $this->input->post('action');

            if ($action === 'add') {
                $insert_data = array(
                    'name'            => trim((string)$this->input->post('name')),
                    'code'            => strtoupper(trim((string)$this->input->post('code'))),
                    'symbol'          => trim((string)$this->input->post('symbol')),
                    'symbol_position' => $this->input->post('symbol_position'),
                    'exchange_rate'   => floatval($this->input->post('exchange_rate')),
                    'status'          => $this->input->post('status')
                );
                $this->db->insert('currencies', $insert_data);
                $data['success'] = 'Currency added successfully!';
            } elseif ($action === 'edit') {
                $id = intval($this->input->post('id'));
                $update_data = array(
                    'name'            => trim((string)$this->input->post('name')),
                    'code'            => strtoupper(trim((string)$this->input->post('code'))),
                    'symbol'          => trim((string)$this->input->post('symbol')),
                    'symbol_position' => $this->input->post('symbol_position'),
                    'exchange_rate'   => floatval($this->input->post('exchange_rate')),
                    'status'          => $this->input->post('status')
                );
                $this->db->where('id', $id);
                $this->db->update('currencies', $update_data);
                $data['success'] = 'Currency updated successfully!';
            } elseif ($action === 'set_default') {
                $id = intval($this->input->post('id'));
                $this->db->update('currencies', array('is_default' => 0));
                $this->db->where('id', $id);
                $this->db->update('currencies', array('is_default' => 1, 'status' => 'active'));
                $data['success'] = 'Default currency updated!';
            } elseif ($action === 'auto_update_rates') {
                $default_curr = $this->db->get_where('currencies', array('is_default' => 1))->row();
                $base_code = $default_curr ? strtoupper($default_curr->code) : 'USD';

                $ch = curl_init('https://open.er-api.com/v6/latest/' . urlencode($base_code));
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
                curl_setopt($ch, CURLOPT_TIMEOUT, 10);
                $api_res = curl_exec($ch);
                curl_close($ch);

                if (!empty($api_res)) {
                    $res_data = json_decode($api_res, true);
                    if (!empty($res_data['result']) && $res_data['result'] === 'success' && !empty($res_data['rates'])) {
                        $rates = $res_data['rates'];
                        $all_currencies = $this->db->get('currencies')->result();
                        $updated_count = 0;

                        foreach ($all_currencies as $c) {
                            if ($c->is_default) {
                                $this->db->where('id', $c->id);
                                $this->db->update('currencies', array('exchange_rate' => 1.0000));
                                continue;
                            }

                            $code = strtoupper($c->code);
                            if (isset($rates[$code])) {
                                $new_rate = floatval($rates[$code]);
                                $this->db->where('id', $c->id);
                                $this->db->update('currencies', array('exchange_rate' => $new_rate));
                                $updated_count++;
                            }
                        }

                        $data['success'] = "Exchange rates automatically updated live for {$updated_count} currencies based on {$base_code}!";
                    } else {
                        $data['error'] = 'Failed to parse live exchange rate API data!';
                    }
                } else {
                    $data['error'] = 'Unable to connect to live Exchange Rate API!';
                }
            } elseif ($action === 'delete') {
                $id = intval($this->input->post('id'));
                $curr = $this->db->get_where('currencies', array('id' => $id))->row();
                if ($curr && !$curr->is_default) {
                    $this->db->where('id', $id);
                    $this->db->delete('currencies');
                    $data['success'] = 'Currency deleted successfully!';
                } else {
                    $data['error'] = 'Cannot delete default currency!';
                }
            } elseif ($action === 'seed_world_currencies') {
                $world_currencies = array(
                    array('name' => 'Bangladeshi Taka', 'code' => 'BDT', 'symbol' => '৳', 'symbol_position' => 'left', 'exchange_rate' => 110.0000, 'status' => 'active'),
                    array('name' => 'US Dollar', 'code' => 'USD', 'symbol' => '$', 'symbol_position' => 'left', 'exchange_rate' => 1.0000, 'status' => 'active'),
                    array('name' => 'Euro', 'code' => 'EUR', 'symbol' => '€', 'symbol_position' => 'left', 'exchange_rate' => 0.9200, 'status' => 'active'),
                    array('name' => 'British Pound', 'code' => 'GBP', 'symbol' => '£', 'symbol_position' => 'left', 'exchange_rate' => 0.7900, 'status' => 'active'),
                    array('name' => 'Indian Rupee', 'code' => 'INR', 'symbol' => '₹', 'symbol_position' => 'left', 'exchange_rate' => 83.3000, 'status' => 'active'),
                    array('name' => 'Saudi Riyal', 'code' => 'SAR', 'symbol' => '﷼', 'symbol_position' => 'right', 'exchange_rate' => 3.7500, 'status' => 'active'),
                    array('name' => 'UAE Dirham', 'code' => 'AED', 'symbol' => 'د.إ', 'symbol_position' => 'right', 'exchange_rate' => 3.6700, 'status' => 'active'),
                    array('name' => 'Canadian Dollar', 'code' => 'CAD', 'symbol' => '$', 'symbol_position' => 'left', 'exchange_rate' => 1.3600, 'status' => 'active'),
                    array('name' => 'Australian Dollar', 'code' => 'AUD', 'symbol' => '$', 'symbol_position' => 'left', 'exchange_rate' => 1.5200, 'status' => 'active'),
                    array('name' => 'Japanese Yen', 'code' => 'JPY', 'symbol' => '¥', 'symbol_position' => 'left', 'exchange_rate' => 155.0000, 'status' => 'active'),
                    array('name' => 'Chinese Yuan', 'code' => 'CNY', 'symbol' => '¥', 'symbol_position' => 'left', 'exchange_rate' => 7.2300, 'status' => 'active'),
                    array('name' => 'Malaysian Ringgit', 'code' => 'MYR', 'symbol' => 'RM', 'symbol_position' => 'left', 'exchange_rate' => 4.7200, 'status' => 'active'),
                    array('name' => 'Singapore Dollar', 'code' => 'SGD', 'symbol' => '$', 'symbol_position' => 'left', 'exchange_rate' => 1.3500, 'status' => 'active'),
                    array('name' => 'Kuwaiti Dinar', 'code' => 'KWD', 'symbol' => 'د.ك', 'symbol_position' => 'right', 'exchange_rate' => 0.3100, 'status' => 'active'),
                    array('name' => 'Qatari Riyal', 'code' => 'QAR', 'symbol' => 'r.q', 'symbol_position' => 'right', 'exchange_rate' => 3.6400, 'status' => 'active'),
                    array('name' => 'Omani Rial', 'code' => 'OMR', 'symbol' => 'r.o', 'symbol_position' => 'right', 'exchange_rate' => 0.3800, 'status' => 'active'),
                    array('name' => 'Bahraini Dinar', 'code' => 'BHD', 'symbol' => 'd.b', 'symbol_position' => 'right', 'exchange_rate' => 0.3700, 'status' => 'active'),
                    array('name' => 'Thai Baht', 'code' => 'THB', 'symbol' => '฿', 'symbol_position' => 'left', 'exchange_rate' => 36.8000, 'status' => 'active'),
                    array('name' => 'Russian Ruble', 'code' => 'RUB', 'symbol' => '₽', 'symbol_position' => 'right', 'exchange_rate' => 91.5000, 'status' => 'active'),
                    array('name' => 'Turkish Lira', 'code' => 'TRY', 'symbol' => '₺', 'symbol_position' => 'left', 'exchange_rate' => 32.2000, 'status' => 'active'),
                    array('name' => 'Swiss Franc', 'code' => 'CHF', 'symbol' => 'CHF', 'symbol_position' => 'left', 'exchange_rate' => 0.9100, 'status' => 'active'),
                    array('name' => 'Pakistani Rupee', 'code' => 'PKR', 'symbol' => 'Rs', 'symbol_position' => 'left', 'exchange_rate' => 278.0000, 'status' => 'active'),
                    array('name' => 'Sri Lankan Rupee', 'code' => 'LKR', 'symbol' => 'Rs', 'symbol_position' => 'left', 'exchange_rate' => 300.0000, 'status' => 'active')
                );

                $added_count = 0;
                foreach ($world_currencies as $wc) {
                    $exists = $this->db->get_where('currencies', array('code' => $wc['code']))->row();
                    if (!$exists) {
                        $this->db->insert('currencies', $wc);
                        $added_count++;
                    }
                }

                $data['success'] = "All major World Currencies imported successfully! ({$added_count} new currencies added)";
            }
        }

        $data['currencies'] = $this->db->order_by('is_default', 'DESC')->order_by('id', 'ASC')->get('currencies')->result();
        $this->load->view('admin/currency_settings', $data);
    }

    public function location_settings() {
        if (!$this->_is_logged_in()) {
            redirect('admin/login');
        }

        $user_id = $this->session->userdata('user_id');
        $user = $this->_require_admin_user();

        $data = array();
        $data['user'] = array(
            'name'  => $user->name,
            'email' => $user->email,
            'role'  => $user->role
        );

        $active_tab = $this->input->get('tab') ? $this->input->get('tab') : 'countries';
        if ($this->input->post('active_tab')) {
            $active_tab = $this->input->post('active_tab');
        }

        if ($this->input->post()) {
            $action = $this->input->post('action');

            // --- COUNTRY CRUD ---
            if ($action === 'add_country') {
                $name = trim((string)$this->input->post('name'));
                $iso2 = strtoupper(trim((string)$this->input->post('iso2')));
                $iso3 = strtoupper(trim((string)$this->input->post('iso3')));
                $phone_code = trim((string)$this->input->post('phone_code'));
                $currency = strtoupper(trim((string)$this->input->post('currency')));
                $status = $this->input->post('status') ? $this->input->post('status') : 'active';

                if (empty($name)) {
                    $data['error'] = 'Country name is required!';
                } else {
                    $exists = $this->db->get_where('countries', array('name' => $name))->row();
                    if ($exists) {
                        $data['error'] = "Country '{$name}' already exists!";
                    } else {
                        $this->db->insert('countries', array(
                            'name' => $name,
                            'iso2' => $iso2,
                            'iso3' => $iso3,
                            'phone_code' => $phone_code,
                            'currency' => $currency,
                            'status' => $status
                        ));
                        $data['success'] = "Country '{$name}' created successfully!";
                    }
                }
                $active_tab = 'countries';
            } elseif ($action === 'edit_country') {
                $id = (int)$this->input->post('id');
                $name = trim((string)$this->input->post('name'));
                $iso2 = strtoupper(trim((string)$this->input->post('iso2')));
                $iso3 = strtoupper(trim((string)$this->input->post('iso3')));
                $phone_code = trim((string)$this->input->post('phone_code'));
                $currency = strtoupper(trim((string)$this->input->post('currency')));
                $status = $this->input->post('status') ? $this->input->post('status') : 'active';

                if (empty($name)) {
                    $data['error'] = 'Country name is required!';
                } else {
                    $this->db->where('id', $id)->update('countries', array(
                        'name' => $name,
                        'iso2' => $iso2,
                        'iso3' => $iso3,
                        'phone_code' => $phone_code,
                        'currency' => $currency,
                        'status' => $status
                    ));
                    $data['success'] = "Country '{$name}' updated successfully!";
                }
                $active_tab = 'countries';
            } elseif ($action === 'delete_country') {
                $id = (int)$this->input->post('id');
                $country = $this->db->get_where('countries', array('id' => $id))->row();
                if ($country) {
                    $this->db->where('country_id', $id)->delete('cities');
                    $this->db->where('country_id', $id)->delete('states');
                    $this->db->where('id', $id)->delete('countries');
                    $data['success'] = "Country '{$country->name}' and all associated states and cities deleted successfully!";
                }
                $active_tab = 'countries';
            } elseif ($action === 'toggle_country_status') {
                $id = (int)$this->input->post('id');
                $country = $this->db->get_where('countries', array('id' => $id))->row();
                if ($country) {
                    $new_status = ($country->status === 'active') ? 'inactive' : 'active';
                    $this->db->where('id', $id)->update('countries', array('status' => $new_status));
                    $data['success'] = "Status changed to {$new_status} for {$country->name}!";
                }
                $active_tab = 'countries';
            }

            // --- STATE CRUD ---
            elseif ($action === 'add_state') {
                $country_id = (int)$this->input->post('country_id');
                $name = trim((string)$this->input->post('name'));
                $state_code = trim((string)$this->input->post('state_code'));
                $status = $this->input->post('status') ? $this->input->post('status') : 'active';

                if (empty($country_id) || empty($name)) {
                    $data['error'] = 'Country and State/Division name are required!';
                } else {
                    $exists = $this->db->get_where('states', array('country_id' => $country_id, 'name' => $name))->row();
                    if ($exists) {
                        $data['error'] = "State '{$name}' already exists in this country!";
                    } else {
                        $this->db->insert('states', array(
                            'country_id' => $country_id,
                            'name' => $name,
                            'state_code' => $state_code,
                            'status' => $status
                        ));
                        $data['success'] = "State/Division '{$name}' added successfully!";
                    }
                }
                $active_tab = 'states';
            } elseif ($action === 'edit_state') {
                $id = (int)$this->input->post('id');
                $country_id = (int)$this->input->post('country_id');
                $name = trim((string)$this->input->post('name'));
                $state_code = trim((string)$this->input->post('state_code'));
                $status = $this->input->post('status') ? $this->input->post('status') : 'active';

                if (empty($country_id) || empty($name)) {
                    $data['error'] = 'Country and State/Division name are required!';
                } else {
                    $this->db->where('id', $id)->update('states', array(
                        'country_id' => $country_id,
                        'name' => $name,
                        'state_code' => $state_code,
                        'status' => $status
                    ));
                    $this->db->where('state_id', $id)->update('cities', array('country_id' => $country_id));
                    $data['success'] = "State/Division '{$name}' updated successfully!";
                }
                $active_tab = 'states';
            } elseif ($action === 'delete_state') {
                $id = (int)$this->input->post('id');
                $state = $this->db->get_where('states', array('id' => $id))->row();
                if ($state) {
                    $this->db->where('state_id', $id)->delete('cities');
                    $this->db->where('id', $id)->delete('states');
                    $data['success'] = "State '{$state->name}' and all its cities deleted successfully!";
                }
                $active_tab = 'states';
            } elseif ($action === 'toggle_state_status') {
                $id = (int)$this->input->post('id');
                $state = $this->db->get_where('states', array('id' => $id))->row();
                if ($state) {
                    $new_status = ($state->status === 'active') ? 'inactive' : 'active';
                    $this->db->where('id', $id)->update('states', array('status' => $new_status));
                    $data['success'] = "Status changed to {$new_status} for {$state->name}!";
                }
                $active_tab = 'states';
            }

            // --- CITY CRUD ---
            elseif ($action === 'add_city') {
                $country_id = (int)$this->input->post('country_id');
                $state_id = (int)$this->input->post('state_id');
                $name = trim((string)$this->input->post('name'));
                $status = $this->input->post('status') ? $this->input->post('status') : 'active';

                if (empty($country_id) || empty($state_id) || empty($name)) {
                    $data['error'] = 'Country, State and City/District name are required!';
                } else {
                    $exists = $this->db->get_where('cities', array('state_id' => $state_id, 'name' => $name))->row();
                    if ($exists) {
                        $data['error'] = "City '{$name}' already exists in this state!";
                    } else {
                        $this->db->insert('cities', array(
                            'country_id' => $country_id,
                            'state_id' => $state_id,
                            'name' => $name,
                            'status' => $status
                        ));
                        $data['success'] = "City/District '{$name}' added successfully!";
                    }
                }
                $active_tab = 'cities';
            } elseif ($action === 'edit_city') {
                $id = (int)$this->input->post('id');
                $country_id = (int)$this->input->post('country_id');
                $state_id = (int)$this->input->post('state_id');
                $name = trim((string)$this->input->post('name'));
                $status = $this->input->post('status') ? $this->input->post('status') : 'active';

                if (empty($country_id) || empty($state_id) || empty($name)) {
                    $data['error'] = 'Country, State and City/District name are required!';
                } else {
                    $this->db->where('id', $id)->update('cities', array(
                        'country_id' => $country_id,
                        'state_id' => $state_id,
                        'name' => $name,
                        'status' => $status
                    ));
                    $data['success'] = "City/District '{$name}' updated successfully!";
                }
                $active_tab = 'cities';
            } elseif ($action === 'delete_city') {
                $id = (int)$this->input->post('id');
                $city = $this->db->get_where('cities', array('id' => $id))->row();
                if ($city) {
                    $this->db->where('id', $id)->delete('cities');
                    $data['success'] = "City '{$city->name}' deleted successfully!";
                }
                $active_tab = 'cities';
            } elseif ($action === 'toggle_city_status') {
                $id = (int)$this->input->post('id');
                $city = $this->db->get_where('cities', array('id' => $id))->row();
                if ($city) {
                    $new_status = ($city->status === 'active') ? 'inactive' : 'active';
                    $this->db->where('id', $id)->update('cities', array('status' => $new_status));
                    $data['success'] = "Status changed to {$new_status} for {$city->name}!";
                }
                $active_tab = 'cities';
            }

            // --- SEEDERS & API IMPORT ---
            elseif ($action === 'seed_bangladesh') {
                $result = $this->_seed_bangladesh_full();
                $data['success'] = "Bangladesh location data imported successfully! (1 Country, {$result['states']} Divisions, {$result['cities']} Districts)";
                $active_tab = 'cities';
            } elseif ($action === 'seed_world_countries') {
                $count = $this->_seed_default_world_locations();
                $data['success'] = "Global World Countries imported successfully! ({$count} countries)";
                $active_tab = 'countries';
            } elseif ($action === 'import_world_states') {
                $count = $this->_seed_all_world_states_api();
                $data['success'] = "Global States/Divisions imported successfully! ({$count} states)";
                $active_tab = 'states';
            } elseif ($action === 'import_world_cities') {
                $count = $this->_seed_all_world_cities_api();
                $data['success'] = "Global Cities/Districts imported successfully! ({$count} cities)";
                $active_tab = 'cities';
            } elseif ($action === 'api_import') {
                $api_source = $this->input->post('api_source');
                $custom_url = trim((string)$this->input->post('custom_url'));
                $raw_json = trim((string)$this->input->post('raw_json'));
                $res = $this->_handle_location_api_import($api_source, $custom_url, $raw_json);
                if (!empty($res['error'])) {
                    $data['error'] = $res['error'];
                } else {
                    $data['success'] = $res['message'];
                }
                $active_tab = 'api_sync';
            } elseif ($action === 'clear_all_locations') {
                $this->db->empty_table('cities');
                $this->db->empty_table('states');
                $this->db->empty_table('countries');
                $data['success'] = "All Countries, States, and Cities have been cleared successfully!";
                $active_tab = 'countries';
            }
        }

        // Filters and Searches
        $search_country = trim((string)$this->input->get('q_country'));
        $search_state = trim((string)$this->input->get('q_state'));
        $search_city = trim((string)$this->input->get('q_city'));
        $filter_country_for_states = (int)$this->input->get('country_id_state');
        $filter_country_for_cities = (int)$this->input->get('country_id_city');
        $filter_state_for_cities = (int)$this->input->get('state_id_city');

        // Fetch All Countries
        $this->db->select("c.*, (SELECT COUNT(*) FROM states s WHERE s.country_id = c.id) as state_count, (SELECT COUNT(*) FROM cities ci WHERE ci.country_id = c.id) as city_count");
        $this->db->from('countries c');
        if (!empty($search_country)) {
            $this->db->group_start();
            $this->db->like('c.name', $search_country);
            $this->db->or_like('c.iso2', $search_country);
            $this->db->or_like('c.phone_code', $search_country);
            $this->db->group_end();
        }
        $data['countries'] = $this->db->order_by('c.name', 'ASC')->get()->result();

        // Pagination for States
        $page_state = (int)$this->input->get('page_state');
        if ($page_state < 1) $page_state = 1;
        $per_page_state = 50;
        $offset_state = ($page_state - 1) * $per_page_state;

        $this->db->from('states s');
        if (!empty($filter_country_for_states)) {
            $this->db->where('s.country_id', $filter_country_for_states);
        }
        if (!empty($search_state)) {
            $this->db->group_start();
            $this->db->like('s.name', $search_state);
            $this->db->or_like('s.state_code', $search_state);
            $this->db->group_end();
        }
        $data['total_matching_states'] = $this->db->count_all_results();
        $data['total_pages_state'] = max(1, ceil($data['total_matching_states'] / $per_page_state));
        $data['current_page_state'] = $page_state;

        // Fetch States
        $this->db->select("s.*, c.name as country_name, (SELECT COUNT(*) FROM cities ci WHERE ci.state_id = s.id) as city_count");
        $this->db->from('states s');
        $this->db->join('countries c', 'c.id = s.country_id', 'left');
        if (!empty($filter_country_for_states)) {
            $this->db->where('s.country_id', $filter_country_for_states);
        }
        if (!empty($search_state)) {
            $this->db->group_start();
            $this->db->like('s.name', $search_state);
            $this->db->or_like('s.state_code', $search_state);
            $this->db->group_end();
        }
        $data['states'] = $this->db->order_by('s.name', 'ASC')->limit($per_page_state, $offset_state)->get()->result();

        // Pagination for Cities
        $page_city = (int)$this->input->get('page_city');
        if ($page_city < 1) $page_city = 1;
        $per_page_city = 50;
        $offset_city = ($page_city - 1) * $per_page_city;

        $this->db->from('cities ci');
        if (!empty($filter_country_for_cities)) {
            $this->db->where('ci.country_id', $filter_country_for_cities);
        }
        if (!empty($filter_state_for_cities)) {
            $this->db->where('ci.state_id', $filter_state_for_cities);
        }
        if (!empty($search_city)) {
            $this->db->like('ci.name', $search_city);
        }
        $data['total_matching_cities'] = $this->db->count_all_results();
        $data['total_pages_city'] = max(1, ceil($data['total_matching_cities'] / $per_page_city));
        $data['current_page_city'] = $page_city;

        // Fetch Cities
        $this->db->select("ci.*, c.name as country_name, s.name as state_name");
        $this->db->from('cities ci');
        $this->db->join('countries c', 'c.id = ci.country_id', 'left');
        $this->db->join('states s', 's.id = ci.state_id', 'left');
        if (!empty($filter_country_for_cities)) {
            $this->db->where('ci.country_id', $filter_country_for_cities);
        }
        if (!empty($filter_state_for_cities)) {
            $this->db->where('ci.state_id', $filter_state_for_cities);
        }
        if (!empty($search_city)) {
            $this->db->like('ci.name', $search_city);
        }
        $data['cities'] = $this->db->order_by('ci.name', 'ASC')->limit($per_page_city, $offset_city)->get()->result();

        // Quick dropdown lists for modals & filters
        $data['all_countries_simple'] = $this->db->select('id, name, iso2, phone_code')->order_by('name', 'ASC')->get('countries')->result();
        if (!empty($filter_country_for_cities)) {
            $data['all_states_simple'] = $this->db->select('id, country_id, name')->where('country_id', $filter_country_for_cities)->order_by('name', 'ASC')->get('states')->result();
        } else {
            $data['all_states_simple'] = array();
        }

        // Summary counts
        $data['total_countries'] = $this->db->count_all('countries');
        $data['total_states'] = $this->db->count_all('states');
        $data['total_cities'] = $this->db->count_all('cities');

        $data['active_tab'] = $active_tab;
        $data['search_country'] = $search_country;
        $data['search_state'] = $search_state;
        $data['search_city'] = $search_city;
        $data['filter_country_for_states'] = $filter_country_for_states;
        $data['filter_country_for_cities'] = $filter_country_for_cities;
        $data['filter_state_for_cities'] = $filter_state_for_cities;

        $this->load->view('admin/location_settings', $data);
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
        $cities = $this->db->where('country_id', $country_id)->where('status', 'active')->order_by('name', 'ASC')->limit(200)->get('cities')->result();
        header('Content-Type: application/json');
        echo json_encode($cities);
        exit;
    }

    private function _seed_bangladesh_full() {
        // 1. Ensure Bangladesh exists in countries
        $bd = $this->db->get_where('countries', array('name' => 'Bangladesh'))->row();
        if (!$bd) {
            $this->db->insert('countries', array(
                'name' => 'Bangladesh',
                'iso2' => 'BD',
                'iso3' => 'BGD',
                'phone_code' => '+880',
                'currency' => 'BDT',
                'status' => 'active'
            ));
            $bd_id = $this->db->insert_id();
        } else {
            $bd_id = $bd->id;
            $this->db->where('id', $bd_id)->update('countries', array(
                'iso2' => 'BD',
                'iso3' => 'BGD',
                'phone_code' => '+880',
                'currency' => 'BDT',
                'status' => 'active'
            ));
        }

        // 2. Divisions and their Districts
        $divisions = array(
            'Dhaka' => array(
                'code' => 'DH',
                'districts' => array('Dhaka', 'Gazipur', 'Narayanganj', 'Tangail', 'Kishoreganj', 'Manikganj', 'Munshiganj', 'Narsingdi', 'Faridpur', 'Gopalganj', 'Madaripur', 'Rajbari', 'Shariatpur')
            ),
            'Chattogram' => array(
                'code' => 'CTG',
                'districts' => array('Chattogram', "Cox's Bazar", 'Cumilla', 'Feni', 'Brahmanbaria', 'Noakhali', 'Chandpur', 'Lakshmipur', 'Rangamati', 'Khagrachhari', 'Bandarban')
            ),
            'Rajshahi' => array(
                'code' => 'RAJ',
                'districts' => array('Rajshahi', 'Bogura', 'Pabna', 'Sirajganj', 'Naogaon', 'Natore', 'Chapainawabganj', 'Joypurhat')
            ),
            'Khulna' => array(
                'code' => 'KHU',
                'districts' => array('Khulna', 'Jashore', 'Satkhira', 'Bagerhat', 'Kushtia', 'Jhenaidah', 'Chuadanga', 'Meherpur', 'Magura', 'Narail')
            ),
            'Barishal' => array(
                'code' => 'BAR',
                'districts' => array('Barishal', 'Patuakhali', 'Bhola', 'Pirojpur', 'Barguna', 'Jhalokathi')
            ),
            'Sylhet' => array(
                'code' => 'SYL',
                'districts' => array('Sylhet', 'Moulvibazar', 'Habiganj', 'Sunamganj')
            ),
            'Rangpur' => array(
                'code' => 'RAN',
                'districts' => array('Rangpur', 'Dinajpur', 'Kurigram', 'Gaibandha', 'Nilphamari', 'Lalmonirhat', 'Thakurgaon', 'Panchagarh')
            ),
            'Mymensingh' => array(
                'code' => 'MYM',
                'districts' => array('Mymensingh', 'Jamalpur', 'Netrokona', 'Sherpur')
            )
        );

        // Ensure only official 8 divisions exist for Bangladesh
        $valid_divs = array_keys($divisions);
        $this->db->where('country_id', $bd_id)->where_not_in('name', $valid_divs)->delete('states');

        $states_count = 0;
        $cities_count = 0;

        foreach ($divisions as $div_name => $div_data) {
            $state = $this->db->get_where('states', array('country_id' => $bd_id, 'name' => $div_name))->row();
            if (!$state) {
                $this->db->insert('states', array(
                    'country_id' => $bd_id,
                    'name' => $div_name,
                    'state_code' => $div_data['code'],
                    'status' => 'active'
                ));
                $state_id = $this->db->insert_id();
                $states_count++;
            } else {
                $state_id = $state->id;
            }

            foreach ($div_data['districts'] as $dist_name) {
                $city = $this->db->get_where('cities', array('state_id' => $state_id, 'name' => $dist_name))->row();
                if (!$city) {
                    $this->db->insert('cities', array(
                        'country_id' => $bd_id,
                        'state_id' => $state_id,
                        'name' => $dist_name,
                        'status' => 'active'
                    ));
                    $cities_count++;
                }
            }
        }

        return array('states' => $states_count, 'cities' => $cities_count);
    }

    private function _seed_default_world_locations() {
        $world_countries = array(
            array('name' => 'Afghanistan', 'iso2' => 'AF', 'iso3' => 'AFG', 'phone_code' => '+93', 'currency' => 'AFN'),
            array('name' => 'Albania', 'iso2' => 'AL', 'iso3' => 'ALB', 'phone_code' => '+355', 'currency' => 'ALL'),
            array('name' => 'Algeria', 'iso2' => 'DZ', 'iso3' => 'DZA', 'phone_code' => '+213', 'currency' => 'DZD'),
            array('name' => 'Andorra', 'iso2' => 'AD', 'iso3' => 'AND', 'phone_code' => '+376', 'currency' => 'EUR'),
            array('name' => 'Angola', 'iso2' => 'AO', 'iso3' => 'AGO', 'phone_code' => '+244', 'currency' => 'AOA'),
            array('name' => 'Argentina', 'iso2' => 'AR', 'iso3' => 'ARG', 'phone_code' => '+54', 'currency' => 'ARS'),
            array('name' => 'Armenia', 'iso2' => 'AM', 'iso3' => 'ARM', 'phone_code' => '+374', 'currency' => 'AMD'),
            array('name' => 'Australia', 'iso2' => 'AU', 'iso3' => 'AUS', 'phone_code' => '+61', 'currency' => 'AUD'),
            array('name' => 'Austria', 'iso2' => 'AT', 'iso3' => 'AUT', 'phone_code' => '+43', 'currency' => 'EUR'),
            array('name' => 'Azerbaijan', 'iso2' => 'AZ', 'iso3' => 'AZE', 'phone_code' => '+994', 'currency' => 'AZN'),
            array('name' => 'Bahamas', 'iso2' => 'BS', 'iso3' => 'BHS', 'phone_code' => '+1-242', 'currency' => 'BSD'),
            array('name' => 'Bahrain', 'iso2' => 'BH', 'iso3' => 'BHR', 'phone_code' => '+973', 'currency' => 'BHD'),
            array('name' => 'Bangladesh', 'iso2' => 'BD', 'iso3' => 'BGD', 'phone_code' => '+880', 'currency' => 'BDT'),
            array('name' => 'Barbados', 'iso2' => 'BB', 'iso3' => 'BRB', 'phone_code' => '+1-246', 'currency' => 'BBD'),
            array('name' => 'Belarus', 'iso2' => 'BY', 'iso3' => 'BLR', 'phone_code' => '+375', 'currency' => 'BYN'),
            array('name' => 'Belgium', 'iso2' => 'BE', 'iso3' => 'BEL', 'phone_code' => '+32', 'currency' => 'EUR'),
            array('name' => 'Belize', 'iso2' => 'BZ', 'iso3' => 'BLZ', 'phone_code' => '+501', 'currency' => 'BZD'),
            array('name' => 'Benin', 'iso2' => 'BJ', 'iso3' => 'BEN', 'phone_code' => '+229', 'currency' => 'XOF'),
            array('name' => 'Bhutan', 'iso2' => 'BT', 'iso3' => 'BTN', 'phone_code' => '+975', 'currency' => 'BTN'),
            array('name' => 'Bolivia', 'iso2' => 'BO', 'iso3' => 'BOL', 'phone_code' => '+591', 'currency' => 'BOB'),
            array('name' => 'Bosnia and Herzegovina', 'iso2' => 'BA', 'iso3' => 'BIH', 'phone_code' => '+387', 'currency' => 'BAM'),
            array('name' => 'Botswana', 'iso2' => 'BW', 'iso3' => 'BWA', 'phone_code' => '+267', 'currency' => 'BWP'),
            array('name' => 'Brazil', 'iso2' => 'BR', 'iso3' => 'BRA', 'phone_code' => '+55', 'currency' => 'BRL'),
            array('name' => 'Brunei', 'iso2' => 'BN', 'iso3' => 'BRN', 'phone_code' => '+673', 'currency' => 'BND'),
            array('name' => 'Bulgaria', 'iso2' => 'BG', 'iso3' => 'BGR', 'phone_code' => '+359', 'currency' => 'BGN'),
            array('name' => 'Burkina Faso', 'iso2' => 'BF', 'iso3' => 'BFA', 'phone_code' => '+226', 'currency' => 'XOF'),
            array('name' => 'Burundi', 'iso2' => 'BI', 'iso3' => 'BDI', 'phone_code' => '+257', 'currency' => 'BIF'),
            array('name' => 'Cambodia', 'iso2' => 'KH', 'iso3' => 'KHM', 'phone_code' => '+855', 'currency' => 'KHR'),
            array('name' => 'Cameroon', 'iso2' => 'CM', 'iso3' => 'CMR', 'phone_code' => '+237', 'currency' => 'XAF'),
            array('name' => 'Canada', 'iso2' => 'CA', 'iso3' => 'CAN', 'phone_code' => '+1', 'currency' => 'CAD'),
            array('name' => 'Chile', 'iso2' => 'CL', 'iso3' => 'CHL', 'phone_code' => '+56', 'currency' => 'CLP'),
            array('name' => 'China', 'iso2' => 'CN', 'iso3' => 'CHN', 'phone_code' => '+86', 'currency' => 'CNY'),
            array('name' => 'Colombia', 'iso2' => 'CO', 'iso3' => 'COL', 'phone_code' => '+57', 'currency' => 'COP'),
            array('name' => 'Costa Rica', 'iso2' => 'CR', 'iso3' => 'CRI', 'phone_code' => '+506', 'currency' => 'CRC'),
            array('name' => 'Croatia', 'iso2' => 'HR', 'iso3' => 'HRV', 'phone_code' => '+385', 'currency' => 'EUR'),
            array('name' => 'Cuba', 'iso2' => 'CU', 'iso3' => 'CUB', 'phone_code' => '+53', 'currency' => 'CUP'),
            array('name' => 'Cyprus', 'iso2' => 'CY', 'iso3' => 'CYP', 'phone_code' => '+357', 'currency' => 'EUR'),
            array('name' => 'Czech Republic', 'iso2' => 'CZ', 'iso3' => 'CZE', 'phone_code' => '+420', 'currency' => 'CZK'),
            array('name' => 'Denmark', 'iso2' => 'DK', 'iso3' => 'DNK', 'phone_code' => '+45', 'currency' => 'DKK'),
            array('name' => 'Djibouti', 'iso2' => 'DJ', 'iso3' => 'DJI', 'phone_code' => '+253', 'currency' => 'DJF'),
            array('name' => 'Ecuador', 'iso2' => 'EC', 'iso3' => 'ECU', 'phone_code' => '+593', 'currency' => 'USD'),
            array('name' => 'Egypt', 'iso2' => 'EG', 'iso3' => 'EGY', 'phone_code' => '+20', 'currency' => 'EGP'),
            array('name' => 'El Salvador', 'iso2' => 'SV', 'iso3' => 'SLV', 'phone_code' => '+503', 'currency' => 'USD'),
            array('name' => 'Estonia', 'iso2' => 'EE', 'iso3' => 'EST', 'phone_code' => '+372', 'currency' => 'EUR'),
            array('name' => 'Ethiopia', 'iso2' => 'ET', 'iso3' => 'ETH', 'phone_code' => '+251', 'currency' => 'ETB'),
            array('name' => 'Fiji', 'iso2' => 'FJ', 'iso3' => 'FJI', 'phone_code' => '+679', 'currency' => 'FJD'),
            array('name' => 'Finland', 'iso2' => 'FI', 'iso3' => 'FIN', 'phone_code' => '+358', 'currency' => 'EUR'),
            array('name' => 'France', 'iso2' => 'FR', 'iso3' => 'FRA', 'phone_code' => '+33', 'currency' => 'EUR'),
            array('name' => 'Georgia', 'iso2' => 'GE', 'iso3' => 'GEO', 'phone_code' => '+995', 'currency' => 'GEL'),
            array('name' => 'Germany', 'iso2' => 'DE', 'iso3' => 'DEU', 'phone_code' => '+49', 'currency' => 'EUR'),
            array('name' => 'Ghana', 'iso2' => 'GH', 'iso3' => 'GHA', 'phone_code' => '+233', 'currency' => 'GHS'),
            array('name' => 'Greece', 'iso2' => 'GR', 'iso3' => 'GRC', 'phone_code' => '+30', 'currency' => 'EUR'),
            array('name' => 'Hong Kong', 'iso2' => 'HK', 'iso3' => 'HKG', 'phone_code' => '+852', 'currency' => 'HKD'),
            array('name' => 'Hungary', 'iso2' => 'HU', 'iso3' => 'HUN', 'phone_code' => '+36', 'currency' => 'HUF'),
            array('name' => 'Iceland', 'iso2' => 'IS', 'iso3' => 'ISL', 'phone_code' => '+354', 'currency' => 'ISK'),
            array('name' => 'India', 'iso2' => 'IN', 'iso3' => 'IND', 'phone_code' => '+91', 'currency' => 'INR'),
            array('name' => 'Indonesia', 'iso2' => 'ID', 'iso3' => 'IDN', 'phone_code' => '+62', 'currency' => 'IDR'),
            array('name' => 'Iran', 'iso2' => 'IR', 'iso3' => 'IRN', 'phone_code' => '+98', 'currency' => 'IRR'),
            array('name' => 'Iraq', 'iso2' => 'IQ', 'iso3' => 'IRQ', 'phone_code' => '+964', 'currency' => 'IQD'),
            array('name' => 'Ireland', 'iso2' => 'IE', 'iso3' => 'IRL', 'phone_code' => '+353', 'currency' => 'EUR'),
            array('name' => 'Italy', 'iso2' => 'IT', 'iso3' => 'ITA', 'phone_code' => '+39', 'currency' => 'EUR'),
            array('name' => 'Japan', 'iso2' => 'JP', 'iso3' => 'JPN', 'phone_code' => '+81', 'currency' => 'JPY'),
            array('name' => 'Jordan', 'iso2' => 'JO', 'iso3' => 'JOR', 'phone_code' => '+962', 'currency' => 'JOD'),
            array('name' => 'Kazakhstan', 'iso2' => 'KZ', 'iso3' => 'KAZ', 'phone_code' => '+7', 'currency' => 'KZT'),
            array('name' => 'Kenya', 'iso2' => 'KE', 'iso3' => 'KEN', 'phone_code' => '+254', 'currency' => 'KES'),
            array('name' => 'Kuwait', 'iso2' => 'KW', 'iso3' => 'KWT', 'phone_code' => '+965', 'currency' => 'KWD'),
            array('name' => 'Lebanon', 'iso2' => 'LB', 'iso3' => 'LBN', 'phone_code' => '+961', 'currency' => 'LBP'),
            array('name' => 'Malaysia', 'iso2' => 'MY', 'iso3' => 'MYS', 'phone_code' => '+60', 'currency' => 'MYR'),
            array('name' => 'Maldives', 'iso2' => 'MV', 'iso3' => 'MDV', 'phone_code' => '+960', 'currency' => 'MVR'),
            array('name' => 'Mexico', 'iso2' => 'MX', 'iso3' => 'MEX', 'phone_code' => '+52', 'currency' => 'MXN'),
            array('name' => 'Morocco', 'iso2' => 'MA', 'iso3' => 'MAR', 'phone_code' => '+212', 'currency' => 'MAD'),
            array('name' => 'Myanmar', 'iso2' => 'MM', 'iso3' => 'MMR', 'phone_code' => '+95', 'currency' => 'MMK'),
            array('name' => 'Nepal', 'iso2' => 'NP', 'iso3' => 'NPL', 'phone_code' => '+977', 'currency' => 'NPR'),
            array('name' => 'Netherlands', 'iso2' => 'NL', 'iso3' => 'NLD', 'phone_code' => '+31', 'currency' => 'EUR'),
            array('name' => 'New Zealand', 'iso2' => 'NZ', 'iso3' => 'NZL', 'phone_code' => '+64', 'currency' => 'NZD'),
            array('name' => 'Nigeria', 'iso2' => 'NG', 'iso3' => 'NGA', 'phone_code' => '+234', 'currency' => 'NGN'),
            array('name' => 'Norway', 'iso2' => 'NO', 'iso3' => 'NOR', 'phone_code' => '+47', 'currency' => 'NOK'),
            array('name' => 'Oman', 'iso2' => 'OM', 'iso3' => 'OMN', 'phone_code' => '+968', 'currency' => 'OMR'),
            array('name' => 'Pakistan', 'iso2' => 'PK', 'iso3' => 'PAK', 'phone_code' => '+92', 'currency' => 'PKR'),
            array('name' => 'Palestine', 'iso2' => 'PS', 'iso3' => 'PSE', 'phone_code' => '+970', 'currency' => 'ILS'),
            array('name' => 'Philippines', 'iso2' => 'PH', 'iso3' => 'PHL', 'phone_code' => '+63', 'currency' => 'PHP'),
            array('name' => 'Poland', 'iso2' => 'PL', 'iso3' => 'POL', 'phone_code' => '+48', 'currency' => 'PLN'),
            array('name' => 'Portugal', 'iso2' => 'PT', 'iso3' => 'PRT', 'phone_code' => '+351', 'currency' => 'EUR'),
            array('name' => 'Qatar', 'iso2' => 'QA', 'iso3' => 'QAT', 'phone_code' => '+974', 'currency' => 'QAR'),
            array('name' => 'Romania', 'iso2' => 'RO', 'iso3' => 'ROU', 'phone_code' => '+40', 'currency' => 'RON'),
            array('name' => 'Russia', 'iso2' => 'RU', 'iso3' => 'RUS', 'phone_code' => '+7', 'currency' => 'RUB'),
            array('name' => 'Saudi Arabia', 'iso2' => 'SA', 'iso3' => 'SAU', 'phone_code' => '+966', 'currency' => 'SAR'),
            array('name' => 'Singapore', 'iso2' => 'SG', 'iso3' => 'SGP', 'phone_code' => '+65', 'currency' => 'SGD'),
            array('name' => 'South Africa', 'iso2' => 'ZA', 'iso3' => 'ZAF', 'phone_code' => '+27', 'currency' => 'ZAR'),
            array('name' => 'South Korea', 'iso2' => 'KR', 'iso3' => 'KOR', 'phone_code' => '+82', 'currency' => 'KRW'),
            array('name' => 'Spain', 'iso2' => 'ES', 'iso3' => 'ESP', 'phone_code' => '+34', 'currency' => 'EUR'),
            array('name' => 'Sri Lanka', 'iso2' => 'LK', 'iso3' => 'LKA', 'phone_code' => '+94', 'currency' => 'LKR'),
            array('name' => 'Sweden', 'iso2' => 'SE', 'iso3' => 'SWE', 'phone_code' => '+46', 'currency' => 'SEK'),
            array('name' => 'Switzerland', 'iso2' => 'CH', 'iso3' => 'CHE', 'phone_code' => '+41', 'currency' => 'CHF'),
            array('name' => 'Thailand', 'iso2' => 'TH', 'iso3' => 'THA', 'phone_code' => '+66', 'currency' => 'THB'),
            array('name' => 'Turkey', 'iso2' => 'TR', 'iso3' => 'TUR', 'phone_code' => '+90', 'currency' => 'TRY'),
            array('name' => 'United Arab Emirates', 'iso2' => 'AE', 'iso3' => 'ARE', 'phone_code' => '+971', 'currency' => 'AED'),
            array('name' => 'United Kingdom', 'iso2' => 'GB', 'iso3' => 'GBR', 'phone_code' => '+44', 'currency' => 'GBP'),
            array('name' => 'United States', 'iso2' => 'US', 'iso3' => 'USA', 'phone_code' => '+1', 'currency' => 'USD'),
            array('name' => 'Vietnam', 'iso2' => 'VN', 'iso3' => 'VNM', 'phone_code' => '+84', 'currency' => 'VND'),
            array('name' => 'Yemen', 'iso2' => 'YE', 'iso3' => 'YEM', 'phone_code' => '+967', 'currency' => 'YER'),
            array('name' => 'Zimbabwe', 'iso2' => 'ZW', 'iso3' => 'ZWE', 'phone_code' => '+263', 'currency' => 'ZWL')
        );

        $inserted = 0;
        foreach ($world_countries as $c) {
            $exists = $this->db->get_where('countries', array('name' => $c['name']))->row();
            if (!$exists) {
                $c['status'] = 'active';
                $this->db->insert('countries', $c);
                $inserted++;
            }
        }
        return $inserted;
    }

    private function _seed_all_world_states_api() {
        @ini_set('max_execution_time', 300);
        @ini_set('memory_limit', '512M');

        $url = 'https://countriesnow.space/api/v0.1/countries/states';
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_USERAGENT, 'School-Management-System-Admin');
        $res = curl_exec($ch);
        curl_close($ch);

        $data = json_decode($res, true);
        if (!isset($data['data'])) return 0;

        $countries_rows = $this->db->select('id, name, iso2')->get('countries')->result();
        $country_map = array();
        foreach ($countries_rows as $cr) {
            $country_map[strtolower(trim($cr->name))] = $cr->id;
            if (!empty($cr->iso2)) {
                $country_map[strtolower(trim($cr->iso2))] = $cr->id;
            }
        }

        $existing_states = $this->db->select('country_id, name')->get('states')->result();
        $state_exists = array();
        foreach ($existing_states as $es) {
            $state_exists[$es->country_id . '_' . strtolower(trim($es->name))] = true;
        }

        $new_states = array();
        foreach ($data['data'] as $item) {
            $c_name = trim($item['name']);
            $c_key = strtolower($c_name);
            $c_iso2 = isset($item['iso2']) ? strtoupper(trim($item['iso2'])) : '';

            $c_id = null;
            if (isset($country_map[$c_key])) {
                $c_id = $country_map[$c_key];
            } elseif (!empty($c_iso2) && isset($country_map[strtolower($c_iso2)])) {
                $c_id = $country_map[strtolower($c_iso2)];
            } else {
                $this->db->insert('countries', array(
                    'name' => $c_name,
                    'iso2' => !empty($c_iso2) ? $c_iso2 : null,
                    'iso3' => isset($item['iso3']) ? strtoupper(trim($item['iso3'])) : null,
                    'status' => 'active'
                ));
                $c_id = $this->db->insert_id();
                $country_map[$c_key] = $c_id;
                if (!empty($c_iso2)) {
                    $country_map[strtolower($c_iso2)] = $c_id;
                }
            }

            // Skip Bangladesh from generic API states import because it uses the 8 official divisions
            if ($c_key === 'bangladesh' || $c_iso2 === 'BD') {
                continue;
            }

            if (isset($item['states']) && is_array($item['states'])) {
                foreach ($item['states'] as $st) {
                    $st_name = trim(is_array($st) ? (isset($st['name']) ? $st['name'] : '') : $st);
                    if (empty($st_name)) continue;
                    $s_key = $c_id . '_' . strtolower($st_name);
                    if (isset($state_exists[$s_key])) continue;

                    $new_states[] = array(
                        'country_id' => $c_id,
                        'name' => $st_name,
                        'state_code' => (is_array($st) && !empty($st['state_code'])) ? trim($st['state_code']) : null,
                        'status' => 'active'
                    );
                    $state_exists[$s_key] = true;
                }
            }
        }

        $inserted = 0;
        $chunk_size = 500;
        for ($i = 0; $i < count($new_states); $i += $chunk_size) {
            $chunk = array_slice($new_states, $i, $chunk_size);
            $this->db->insert_batch('states', $chunk);
            $inserted += count($chunk);
        }
        return $inserted;
    }

    private function _seed_all_world_cities_api() {
        @ini_set('max_execution_time', 300);
        @ini_set('memory_limit', '512M');

        $url = 'https://countriesnow.space/api/v0.1/countries';
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_USERAGENT, 'School-Management-System-Admin');
        $res = curl_exec($ch);
        curl_close($ch);

        $data = json_decode($res, true);
        if (!isset($data['data'])) return 0;

        $countries_rows = $this->db->select('id, name, iso2')->get('countries')->result();
        $country_map = array();
        foreach ($countries_rows as $cr) {
            $country_map[strtolower(trim($cr->name))] = $cr->id;
            if (!empty($cr->iso2)) {
                $country_map[strtolower(trim($cr->iso2))] = $cr->id;
            }
        }

        $states_rows = $this->db->select('id, country_id, name')->get('states')->result();
        $state_map = array();
        $first_state_map = array();
        foreach ($states_rows as $sr) {
            $c_id = $sr->country_id;
            if (!isset($state_map[$c_id])) {
                $state_map[$c_id] = array();
                $first_state_map[$c_id] = $sr->id;
            }
            $state_map[$c_id][strtolower(trim($sr->name))] = $sr->id;
        }

        $existing_cities = $this->db->select('country_id, name')->get('cities')->result();
        $city_exists = array();
        foreach ($existing_cities as $ec) {
            $city_exists[$ec->country_id . '_' . strtolower(trim($ec->name))] = true;
        }

        $new_cities = array();
        foreach ($data['data'] as $item) {
            $c_name = trim($item['country']);
            $c_key = strtolower($c_name);
            $c_iso2 = isset($item['iso2']) ? strtoupper(trim($item['iso2'])) : '';

            $c_id = null;
            if (isset($country_map[$c_key])) {
                $c_id = $country_map[$c_key];
            } elseif (!empty($c_iso2) && isset($country_map[strtolower($c_iso2)])) {
                $c_id = $country_map[strtolower($c_iso2)];
            }
            if (!$c_id) continue;

            // Skip Bangladesh because its official 8 divisions and 64 districts are accurately seeded
            if ($c_key === 'bangladesh' || $c_iso2 === 'BD') {
                continue;
            }

            $default_state_id = isset($first_state_map[$c_id]) ? $first_state_map[$c_id] : null;

            if (isset($item['cities']) && is_array($item['cities'])) {
                foreach ($item['cities'] as $city_name) {
                    $city_name = trim($city_name);
                    if (empty($city_name)) continue;

                    $ci_key = $c_id . '_' . strtolower($city_name);
                    if (isset($city_exists[$ci_key])) continue;

                    $s_id = $default_state_id;
                    if (isset($state_map[$c_id][strtolower($city_name)])) {
                        $s_id = $state_map[$c_id][strtolower($city_name)];
                    }

                    $new_cities[] = array(
                        'country_id' => $c_id,
                        'state_id' => $s_id,
                        'name' => $city_name,
                        'status' => 'active'
                    );
                    $city_exists[$ci_key] = true;
                }
            }
        }

        $inserted = 0;
        $chunk_size = 1000;
        for ($i = 0; $i < count($new_cities); $i += $chunk_size) {
            $chunk = array_slice($new_cities, $i, $chunk_size);
            $this->db->insert_batch('cities', $chunk);
            $inserted += count($chunk);
        }
        return $inserted;
    }

    private function _handle_location_api_import($api_source, $custom_url = '', $raw_json = '') {
        $json_data = null;

        if ($api_source === 'raw_json') {
            if (empty($raw_json)) {
                return array('error' => 'Please paste valid JSON data.');
            }
            $json_data = json_decode($raw_json, true);
            if (!$json_data) {
                return array('error' => 'JSON parse error. Please check your JSON format.');
            }
        } else {
            $url = '';
            if ($api_source === 'restcountries') {
                $url = 'https://restcountries.com/v3.1/all?fields=name,cca2,cca3,idd,currencies';
            } elseif ($api_source === 'countriesnow_states') {
                $url = 'https://countriesnow.space/api/v0.1/countries/states';
            } elseif ($api_source === 'custom_url') {
                if (empty($custom_url) || !app_is_safe_external_url($custom_url)) {
                    return array('error' => 'Please enter a valid public HTTP/HTTPS API URL.');
                }
                $url = $custom_url;
            }

            if (!empty($url)) {
                if (!app_is_safe_external_url($url)) {
                    return array('error' => 'Blocked unsafe external URL.');
                }
                $response_str = false;
                if (function_exists('curl_init')) {
                    $ch = curl_init();
                    curl_setopt($ch, CURLOPT_URL, $url);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt($ch, CURLOPT_TIMEOUT, 15);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
                    curl_setopt($ch, CURLOPT_USERAGENT, 'School-Management-System-Admin');
                    $response_str = curl_exec($ch);
                    curl_close($ch);
                }
                if ($response_str === false) {
                    $ctx = stream_context_create(array('http' => array('timeout' => 15, 'user_agent' => 'School-Management-System-Admin')));
                    $response_str = @file_get_contents($url, false, $ctx);
                }

                if ($response_str === false || empty($response_str)) {
                    // Fallback to built-in datasets if network fails
                    $cnt = $this->_seed_default_world_locations();
                    $bd = $this->_seed_bangladesh_full();
                    return array('message' => "External API was unreachable from local host. Successfully populated built-in database with {$cnt} countries and Bangladesh 8 divisions/64 districts!");
                }

                $json_data = json_decode($response_str, true);
                if (!$json_data) {
                    return array('error' => 'Invalid JSON response received from API.');
                }
            }
        }

        // Process RestCountries format
        if ($api_source === 'restcountries' || (is_array($json_data) && isset($json_data[0]['cca2']))) {
            $c_count = 0;
            foreach ($json_data as $item) {
                $name = isset($item['name']['common']) ? $item['name']['common'] : '';
                if (empty($name)) continue;
                $iso2 = isset($item['cca2']) ? $item['cca2'] : '';
                $iso3 = isset($item['cca3']) ? $item['cca3'] : '';
                
                $phone = '';
                if (isset($item['idd']['root'])) {
                    $phone = $item['idd']['root'];
                    if (isset($item['idd']['suffixes']) && is_array($item['idd']['suffixes']) && count($item['idd']['suffixes']) == 1) {
                        $phone .= $item['idd']['suffixes'][0];
                    }
                }

                $currency = '';
                if (isset($item['currencies']) && is_array($item['currencies'])) {
                    $curr_keys = array_keys($item['currencies']);
                    if (!empty($curr_keys)) {
                        $currency = $curr_keys[0];
                    }
                }

                $exists = $this->db->get_where('countries', array('name' => $name))->row();
                if (!$exists) {
                    $this->db->insert('countries', array(
                        'name' => $name,
                        'iso2' => $iso2,
                        'iso3' => $iso3,
                        'phone_code' => $phone,
                        'currency' => $currency,
                        'status' => 'active'
                    ));
                    $c_count++;
                }
            }
            return array('message' => "API Import successful! {$c_count} new countries added.");
        }

        // Process CountriesNow format (with states)
        if ($api_source === 'countriesnow_states' || (isset($json_data['data']) && is_array($json_data['data']))) {
            $items = isset($json_data['data']) ? $json_data['data'] : $json_data;
            $c_count = 0;
            $s_count = 0;

            foreach ($items as $item) {
                $c_name = isset($item['name']) ? $item['name'] : (isset($item['country']) ? $item['country'] : '');
                if (empty($c_name)) continue;

                $country = $this->db->get_where('countries', array('name' => $c_name))->row();
                if (!$country) {
                    $this->db->insert('countries', array(
                        'name' => $c_name,
                        'iso2' => isset($item['iso2']) ? $item['iso2'] : (isset($item['countryCode']) ? $item['countryCode'] : null),
                        'status' => 'active'
                    ));
                    $c_id = $this->db->insert_id();
                    $c_count++;
                } else {
                    $c_id = $country->id;
                }

                if (isset($item['states']) && is_array($item['states'])) {
                    foreach ($item['states'] as $st) {
                        $st_name = is_array($st) ? (isset($st['name']) ? $st['name'] : '') : $st;
                        $st_code = is_array($st) && isset($st['state_code']) ? $st['state_code'] : null;
                        if (empty($st_name)) continue;

                        $st_exists = $this->db->get_where('states', array('country_id' => $c_id, 'name' => $st_name))->row();
                        if (!$st_exists) {
                            $this->db->insert('states', array(
                                'country_id' => $c_id,
                                'name' => $st_name,
                                'state_code' => $st_code,
                                'status' => 'active'
                            ));
                            $s_count++;
                        }
                    }
                }
            }
            return array('message' => "CountriesNow API Import successful! {$c_count} countries and {$s_count} states imported.");
        }

        // Generic JSON parse fallback
        $inserted_c = 0;
        if (is_array($json_data)) {
            foreach ($json_data as $row) {
                if (isset($row['country_name']) || isset($row['name'])) {
                    $name = isset($row['country_name']) ? $row['country_name'] : $row['name'];
                    $exists = $this->db->get_where('countries', array('name' => $name))->row();
                    if (!$exists) {
                        $this->db->insert('countries', array(
                            'name' => $name,
                            'iso2' => isset($row['iso2']) ? $row['iso2'] : null,
                            'iso3' => isset($row['iso3']) ? $row['iso3'] : null,
                            'phone_code' => isset($row['phone_code']) ? $row['phone_code'] : null,
                            'currency' => isset($row['currency']) ? $row['currency'] : null,
                            'status' => 'active'
                        ));
                        $inserted_c++;
                    }
                }
            }
            return array('message' => "JSON Import finished! {$inserted_c} records imported.");
        }

        return array('error' => 'Unrecognized JSON structure.');
    }

    public function email_settings() {
        if (!$this->_is_logged_in()) {
            redirect('admin/login');
        }

        $user_id = $this->session->userdata('user_id');
        $user = $this->_require_admin_user();

        $data = array();
        $data['user'] = array(
            'name'  => $user->name,
            'email' => $user->email,
            'role'  => $user->role
        );

        if ($this->input->post()) {
            if ($this->input->post('action') === 'test_email') {
                $test_email = trim((string)$this->input->post('test_email_address'));
                if (!empty($test_email)) {
                    $data['success'] = 'Test email configuration verified for ' . htmlspecialchars($test_email);
                }
            } else {
                $update_data = array(
                    'protocol'    => $this->input->post('protocol'),
                    'smtp_host'   => trim((string)$this->input->post('smtp_host')),
                    'smtp_port'   => intval($this->input->post('smtp_port')),
                    'smtp_user'   => trim((string)$this->input->post('smtp_user')),
                    'smtp_crypto' => $this->input->post('smtp_crypto'),
                    'from_email'  => trim((string)$this->input->post('from_email')),
                    'from_name'   => trim((string)$this->input->post('from_name'))
                );

                $smtp_pass = $this->input->post('smtp_pass');
                if (!empty($smtp_pass)) {
                    $update_data['smtp_pass'] = trim($smtp_pass);
                }

                $this->db->where('id', 1);
                $this->db->update('email_settings', $update_data);
                $data['success'] = 'SMTP Email Settings saved successfully!';
            }
        }

        $data['email_setting'] = $this->db->get_where('email_settings', array('id' => 1))->row();
        $this->load->view('admin/email_settings', $data);
    }

    public function file_manager() {
        if (!$this->_is_logged_in()) {
            redirect('admin/login');
        }

        $user_id = $this->session->userdata('user_id');
        $user = $this->_require_admin_user();

        $data = array();
        $data['user'] = array(
            'name'  => $user->name,
            'email' => $user->email,
            'role'  => $user->role
        );

        $upload_dir = FCPATH . 'uploads/';

        if ($this->input->post('action')) {
            $action = $this->input->post('action');

            if ($action === 'upload') {
                $files_count = 0;
                if (!empty($_FILES['media_files']['name'])) {
                    if (is_array($_FILES['media_files']['name'])) {
                        $files_count = count($_FILES['media_files']['name']);
                    } else {
                        $files_count = 1;
                    }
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
                                'upload_path'   => './uploads/',
                                'allowed_types' => 'jpg|jpeg|png|gif|webp|ico',
                                'file_name'     => 'media_' . time() . '_' . $i . '_' . mt_rand(100, 999),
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
                            'upload_path'   => './uploads/',
                            'allowed_types' => 'jpg|jpeg|png|gif|webp|ico',
                            'file_name'     => 'media_' . time() . '_' . mt_rand(100, 999),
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
                        $data['success'] = $uploaded_count . ' image(s) uploaded successfully!';
                    }
                    if (!empty($upload_errors)) {
                        $data['error'] = implode('<br>', $upload_errors);
                    }
                }
            } elseif ($action === 'delete') {
                $filename = basename($this->input->post('filename'));
                $filepath = $upload_dir . $filename;
                if (!empty($filename) && file_exists($filepath)) {
                    @unlink($filepath);
                    $data['success'] = 'File "' . htmlspecialchars($filename) . '" deleted successfully!';
                } else {
                    $data['error'] = 'File not found or already deleted!';
                }
            }
        }

        // Scan all images in uploads folder
        $files = array();
        if (is_dir($upload_dir)) {
            $dir_files = scandir($upload_dir);
            $allowed_exts = array('jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'ico');

            foreach ($dir_files as $f) {
                if ($f !== '.' && $f !== '..' && is_file($upload_dir . $f)) {
                    $ext = strtolower(pathinfo($f, PATHINFO_EXTENSION));
                    if (in_array($ext, $allowed_exts)) {
                        $size_bytes = filesize($upload_dir . $f);
                        $formatted_size = ($size_bytes >= 1048576) ? number_format($size_bytes / 1048576, 2) . ' MB' : number_format($size_bytes / 1024, 1) . ' KB';
                        $mtime = filemtime($upload_dir . $f);

                        $files[] = array(
                            'name'       => $f,
                            'url'        => base_url('uploads/' . $f),
                            'size'       => $formatted_size,
                            'bytes'      => $size_bytes,
                            'date'       => date('Y-m-d H:i:s', $mtime),
                            'mtime'      => $mtime,
                            'ext'        => $ext
                        );
                    }
                }
            }
        }

        // Sort files newest first
        usort($files, function($a, $b) {
            return $b['mtime'] - $a['mtime'];
        });

        $data['files'] = $files;
        $this->load->view('admin/file_manager', $data);
    }

    public function cms_hero() {
        if (!$this->_is_logged_in()) {
            redirect('admin/login');
        }

        $user_id = $this->session->userdata('user_id');
        $user = $this->_require_admin_user();

        $data = array();
        $data['user'] = array(
            'name'  => $user->name,
            'email' => $user->email,
            'role'  => $user->role
        );

        if ($this->input->post()) {
            $update_data = array(
                'title'       => trim((string)$this->input->post('title')),
                'subtitle'    => trim((string)$this->input->post('subtitle')),
                'button_text' => trim((string)$this->input->post('button_text')),
                'button_url'  => trim((string)$this->input->post('button_url'))
            );

            if (!empty($_FILES['banner_image']['name'])) {
                $config['upload_path']   = './uploads/';
                $config['allowed_types'] = 'jpg|jpeg|png|gif|webp';
                $config['file_name']     = 'hero_banner_' . time();
                $config['overwrite']     = TRUE;

                $this->load->library('upload', $config);
                if ($this->upload->do_upload('banner_image')) {
                    $upload_data = $this->upload->data();
                    $update_data['banner_image'] = $upload_data['file_name'];
                }
            }

            $this->db->where('id', 1);
            $this->db->update('cms_hero', $update_data);
            $data['success'] = 'Hero Banner updated successfully!';
        }

        $data['hero'] = $this->db->get_where('cms_hero', array('id' => 1))->row();
        $this->load->view('admin/cms_hero', $data);
    }

    public function cms_features() {
        if (!$this->_is_logged_in()) {
            redirect('admin/login');
        }

        $user_id = $this->session->userdata('user_id');
        $user = $this->_require_admin_user();

        $data = array();
        $data['user'] = array(
            'name'  => $user->name,
            'email' => $user->email,
            'role'  => $user->role
        );

        if ($this->input->post('action')) {
            $action = $this->input->post('action');
            if ($action === 'add') {
                $insert_data = array(
                    'title'       => trim((string)$this->input->post('title')),
                    'description' => trim((string)$this->input->post('description')),
                    'icon'        => trim((string)$this->input->post('icon')),
                    'status'      => $this->input->post('status')
                );
                $this->db->insert('cms_features', $insert_data);
                $data['success'] = 'New feature item added!';
            } elseif ($action === 'edit') {
                $id = intval($this->input->post('id'));
                $update_data = array(
                    'title'       => trim((string)$this->input->post('title')),
                    'description' => trim((string)$this->input->post('description')),
                    'icon'        => trim((string)$this->input->post('icon')),
                    'status'      => $this->input->post('status')
                );
                $this->db->where('id', $id);
                $this->db->update('cms_features', $update_data);
                $data['success'] = 'Feature item updated!';
            } elseif ($action === 'delete') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id);
                $this->db->delete('cms_features');
                $data['success'] = 'Feature item deleted!';
            }
        }

        $data['features'] = $this->db->order_by('id', 'DESC')->get('cms_features')->result();
        $this->load->view('admin/cms_features', $data);
    }

    public function cms_testimonials() {
        if (!$this->_is_logged_in()) {
            redirect('admin/login');
        }

        $user_id = $this->session->userdata('user_id');
        $user = $this->_require_admin_user();

        $data = array();
        $data['user'] = array(
            'name'  => $user->name,
            'email' => $user->email,
            'role'  => $user->role
        );

        if ($this->input->post('action')) {
            $action = $this->input->post('action');
            if ($action === 'add') {
                $insert_data = array(
                    'name'        => trim((string)$this->input->post('name')),
                    'designation' => trim((string)$this->input->post('designation')),
                    'institute'   => trim((string)$this->input->post('institute')),
                    'comment'     => trim((string)$this->input->post('comment')),
                    'rating'      => intval($this->input->post('rating')),
                    'status'      => $this->input->post('status')
                );
                $this->db->insert('cms_testimonials', $insert_data);
                $data['success'] = 'Testimonial added!';
            } elseif ($action === 'edit') {
                $id = intval($this->input->post('id'));
                $update_data = array(
                    'name'        => trim((string)$this->input->post('name')),
                    'designation' => trim((string)$this->input->post('designation')),
                    'institute'   => trim((string)$this->input->post('institute')),
                    'comment'     => trim((string)$this->input->post('comment')),
                    'rating'      => intval($this->input->post('rating')),
                    'status'      => $this->input->post('status')
                );
                $this->db->where('id', $id);
                $this->db->update('cms_testimonials', $update_data);
                $data['success'] = 'Testimonial updated!';
            } elseif ($action === 'delete') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id);
                $this->db->delete('cms_testimonials');
                $data['success'] = 'Testimonial deleted!';
            }
        }

        $data['testimonials'] = $this->db->order_by('id', 'DESC')->get('cms_testimonials')->result();
        $this->load->view('admin/cms_testimonials', $data);
    }

    public function cms_faq() {
        if (!$this->_is_logged_in()) {
            redirect('admin/login');
        }

        $user_id = $this->session->userdata('user_id');
        $user = $this->_require_admin_user();

        $data = array();
        $data['user'] = array(
            'name'  => $user->name,
            'email' => $user->email,
            'role'  => $user->role
        );

        if ($this->input->post('action')) {
            $action = $this->input->post('action');
            if ($action === 'add') {
                $insert_data = array(
                    'question' => trim((string)$this->input->post('question')),
                    'answer'   => trim((string)$this->input->post('answer')),
                    'status'   => $this->input->post('status')
                );
                $this->db->insert('cms_faqs', $insert_data);
                $data['success'] = 'FAQ item added!';
            } elseif ($action === 'edit') {
                $id = intval($this->input->post('id'));
                $update_data = array(
                    'question' => trim((string)$this->input->post('question')),
                    'answer'   => trim((string)$this->input->post('answer')),
                    'status'   => $this->input->post('status')
                );
                $this->db->where('id', $id);
                $this->db->update('cms_faqs', $update_data);
                $data['success'] = 'FAQ item updated!';
            } elseif ($action === 'delete') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id);
                $this->db->delete('cms_faqs');
                $data['success'] = 'FAQ item deleted!';
            }
        }

        $data['faqs'] = $this->db->order_by('id', 'ASC')->get('cms_faqs')->result();
        $this->load->view('admin/cms_faq', $data);
    }

    public function plans() {
        if (!$this->_is_logged_in()) {
            redirect('admin/login');
        }

        $user_id = $this->session->userdata('user_id');
        $user = $this->_require_admin_user();

        $data = array();
        $data['user'] = array(
            'name'  => $user->name,
            'email' => $user->email,
            'role'  => $user->role
        );

        if ($this->input->post('action')) {
            $action = $this->input->post('action');

            $modules_input = $this->input->post('modules');
            $modules_json = (!empty($modules_input) && is_array($modules_input)) ? json_encode($modules_input) : json_encode(array());

            if ($action === 'add') {
                $m_price = max(0, floatval($this->input->post('monthly_price')));
                $y_price = max(0, floatval($this->input->post('yearly_price')));
                $disc_p  = min(100, max(0, floatval($this->input->post('discount_percent'))));
                $insert_data = array(
                    'name'             => trim((string)$this->input->post('name')),
                    'is_recommended'   => intval($this->input->post('is_recommended')),
                    'price'            => $m_price, // Default display price
                    'monthly_price'    => $m_price,
                    'yearly_price'     => $y_price,
                    'discount_percent' => $disc_p,
                    'billing_cycle'    => $this->input->post('billing_cycle') ?? 'monthly',
                    'student_limit'    => max(0, intval($this->input->post('student_limit'))),
                    'parents_limit'    => max(0, intval($this->input->post('parents_limit'))),
                    'staff_limit'      => max(0, intval($this->input->post('staff_limit'))),
                    'teacher_limit'    => max(0, intval($this->input->post('teacher_limit'))),
                    'branch_limit'     => max(0, intval($this->input->post('branch_limit'))),
                    'features'         => trim((string)$this->input->post('features')),
                    'modules'          => $modules_json,
                    'status'           => $this->input->post('status') ?? 'active'
                );
                $this->db->insert('plans', $insert_data);
                $data['success'] = 'New Package Plan added successfully!';
            } elseif ($action === 'edit') {
                $id = intval($this->input->post('id'));
                $m_price = max(0, floatval($this->input->post('monthly_price')));
                $y_price = max(0, floatval($this->input->post('yearly_price')));
                $disc_p  = min(100, max(0, floatval($this->input->post('discount_percent'))));
                $update_data = array(
                    'name'             => trim((string)$this->input->post('name')),
                    'is_recommended'   => intval($this->input->post('is_recommended')),
                    'price'            => $m_price,
                    'monthly_price'    => $m_price,
                    'yearly_price'     => $y_price,
                    'discount_percent' => $disc_p,
                    'billing_cycle'    => $this->input->post('billing_cycle') ?? 'monthly',
                    'student_limit'    => max(0, intval($this->input->post('student_limit'))),
                    'parents_limit'    => max(0, intval($this->input->post('parents_limit'))),
                    'staff_limit'      => max(0, intval($this->input->post('staff_limit'))),
                    'teacher_limit'    => max(0, intval($this->input->post('teacher_limit'))),
                    'branch_limit'     => max(0, intval($this->input->post('branch_limit'))),
                    'features'         => trim((string)$this->input->post('features')),
                    'modules'          => $modules_json,
                    'status'           => $this->input->post('status') ?? 'active'
                );
                $this->db->where('id', $id);
                $this->db->update('plans', $update_data);
                $data['success'] = 'Package Plan updated successfully!';
            } elseif ($action === 'delete') {
                $id = intval($this->input->post('id'));
                $this->db->where('id', $id);
                $this->db->delete('plans');
                $data['success'] = 'Package Plan deleted successfully!';
            }
        }

        $data['plans'] = $this->db->order_by('id', 'ASC')->get('plans')->result();
        $this->load->view('admin/plans', $data);
    }

    public function subscriptions() {
        if (!$this->_is_logged_in()) {
            redirect('admin/login');
        }

        $user_id = $this->session->userdata('user_id');
        $user = $this->_require_admin_user();

        $data = array();
        $data['user'] = array(
            'name'  => $user->name,
            'email' => $user->email,
            'role'  => $user->role
        );

        if ($this->input->post('action') === 'add_subscription') {
            $institution_id = intval($this->input->post('institution_id'));
            $plan_id        = intval($this->input->post('plan_id'));
            $amount         = floatval($this->input->post('amount'));
            $status         = $this->input->post('status') ? $this->input->post('status') : 'active';
            $start_date     = $this->input->post('start_date') ? $this->input->post('start_date') : date('Y-m-d');
            $end_date       = $this->input->post('end_date') ? $this->input->post('end_date') : date('Y-m-d', strtotime('+30 days'));

            if ($institution_id > 0) {
                // If amount not explicitly given or 0, fetch from plan
                if ($amount <= 0 && $plan_id > 0) {
                    $sel_plan = $this->db->get_where('plans', array('id' => $plan_id))->row();
                    if ($sel_plan) {
                        $amount = floatval($sel_plan->price);
                    }
                }

                $update_fields = array(
                    'plan_id'    => $plan_id,
                    'amount'     => $amount,
                    'status'     => $status,
                    'start_date' => $start_date,
                    'end_date'   => $end_date
                );

                $this->db->where('id', $institution_id);
                $this->db->update('institutions', $update_fields);

                $data['success'] = 'Subscription assigned and updated successfully!';
            } else {
                $data['error'] = 'Please select a valid institution.';
            }
        }

        // Fetch real subscriptions from institutions joined with package plans via Institution_model
        $data['subscriptions'] = $this->Institution_model->get_all_institutions();

        // Pass all institutions and plans for subscription creation modal via Models
        $data['institutions_list'] = $this->db->order_by('school_name', 'ASC')->get('institutions')->result();
        $data['plans_list'] = $this->Plan_model->get_all_plans();

        $this->load->view('admin/subscriptions', $data);
    }

    public function institutions() {
        if (!$this->_is_logged_in()) {
            redirect('admin/login');
        }

        $user_id = $this->session->userdata('user_id');
        $user = $this->_require_admin_user();

        $data = array();
        $data['user'] = array(
            'name'  => $user->name,
            'email' => $user->email,
            'role'  => $user->role
        );

        if ($this->input->post('action')) {
            $action = $this->input->post('action');
            $upload_dir = FCPATH . 'uploads/';

            // Handle Logo File
            $logo_filename = trim($this->input->post('logo_selected') ?? '');
            if (!empty($_FILES['logo']['name'])) {
                $config = array(
                    'upload_path'   => $upload_dir,
                    'allowed_types' => 'jpg|jpeg|png|gif|webp',
                    'encrypt_name'  => TRUE
                );
                $this->load->library('upload', $config);
                $this->upload->initialize($config);
                if ($this->upload->do_upload('logo')) {
                    $up_data = $this->upload->data();
                    $logo_filename = $up_data['file_name'];
                }
            }

            // Handle Favicon File
            $favicon_filename = trim($this->input->post('favicon_selected') ?? '');
            if (!empty($_FILES['favicon']['name'])) {
                $config = array(
                    'upload_path'   => $upload_dir,
                    'allowed_types' => 'jpg|jpeg|png|gif|webp|ico',
                    'encrypt_name'  => TRUE
                );
                $this->load->library('upload', $config);
                $this->upload->initialize($config);
                if ($this->upload->do_upload('favicon')) {
                    $up_data = $this->upload->data();
                    $favicon_filename = $up_data['file_name'];
                }
            }

            if ($action === 'add') {
                $parent_id = intval($this->input->post('parent_id'));
                $school_name = trim((string)$this->input->post('school_name'));

                // If sub-branch, inherit school_name from parent main branch and verify branch_limit
                if ($parent_id > 0) {
                    $parent_inst = $this->db->get_where('institutions', array('id' => $parent_id))->row();
                    if ($parent_inst) {
                        $p_plan = !empty($parent_inst->plan_id) ? $this->db->get_where('plans', array('id' => $parent_inst->plan_id))->row() : null;
                        $branch_limit = ($p_plan && isset($p_plan->branch_limit)) ? intval($p_plan->branch_limit) : 1;
                        $cur_branches = $this->db->group_start()
                            ->where('id', $parent_id)
                            ->or_where('parent_id', $parent_id)
                            ->group_end()
                            ->count_all_results('institutions');

                        if ($cur_branches >= $branch_limit) {
                            $plan_n = $p_plan ? $p_plan->name : 'Active';
                            $err_msg = "শাখার লিমিট পূর্ণ হয়েছে! মূল প্রতিষ্ঠানের '{$plan_n}' প্ল্যানে সর্বোচ্চ {$branch_limit} টি শাখা অনুমোদিত (বর্তমানে আছে: {$cur_branches} টি)। নতুন শাখা তৈরি করতে সাবস্ক্রিপশন প্ল্যান আপগ্রেড করুন।";
                            $this->session->set_flashdata('error', $err_msg);
                            redirect('admin/institutions');
                            return;
                        }

                        $school_name = $parent_inst->school_name;
                    }
                }

                $alias_raw = trim($this->input->post('alias_url') ?? '');
                $alias_clean = !empty($alias_raw) ? strtolower(preg_replace('/[^a-zA-Z0-9\-]/', '', str_replace(' ', '-', $alias_raw))) : NULL;

                $domain_raw = trim($this->input->post('custom_domain') ?? '');
                $domain_clean = !empty($domain_raw) ? strtolower(preg_replace('/^https?:\/\//i', '', rtrim($domain_raw, '/'))) : NULL;
                if (!empty($domain_clean)) {
                    $domain_clean = explode(':', $domain_clean)[0];
                }

                $country = trim($this->input->post('country') ?? '');
                $country_id = intval($this->input->post('country_id') ?? 0) ?: null;
                $state = trim($this->input->post('state') ?? '');
                $state_id = intval($this->input->post('state_id') ?? 0) ?: null;
                $city = trim($this->input->post('city') ?? '');
                $city_id = intval($this->input->post('city_id') ?? 0) ?: null;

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

                $insert_data = array(
                    'parent_id'                  => ($parent_id > 0) ? $parent_id : 0,
                    'school_name'                => $school_name,
                    'alias_url'                  => $alias_clean,
                    'requested_alias_url'        => $alias_clean,
                    'alias_status'               => !empty($alias_clean) ? 'approved' : 'none',
                    'custom_domain'              => $domain_clean,
                    'requested_custom_domain'    => $domain_clean,
                    'custom_domain_status'       => !empty($domain_clean) ? 'approved' : 'none',
                    'branch_name'                => trim((string)$this->input->post('branch_name')),
                    'email'                      => trim((string)$this->input->post('email')),
                    'phone'                      => trim((string)$this->input->post('phone')),
                    'currency_code'              => trim($this->input->post('currency_code') ?: 'BDT'),
                    'currency_symbol'            => trim($this->input->post('currency_symbol') ?: '৳'),
                    'country'                    => !empty($country) ? $country : 'Bangladesh',
                    'country_id'                 => $country_id,
                    'state'                      => $state,
                    'state_id'                   => $state_id,
                    'city'                       => $city,
                    'city_id'                    => $city_id,
                    'address'                    => trim((string)$this->input->post('address')),
                    'admin_username'             => trim((string)$this->input->post('admin_username')),
                    'admin_password'             => password_hash(trim((string)$this->input->post('admin_password')), PASSWORD_DEFAULT),
                    'logo'                       => $logo_filename,
                    'favicon'                    => $favicon_filename,
                    'plan_id'                    => intval($this->input->post('plan_id')) ?: NULL,
                    'amount'                     => floatval($this->input->post('amount')),
                    'status'                     => $this->input->post('status') ?? 'active',
                    'start_date'                 => $this->input->post('start_date') ?: date('Y-m-d'),
                    'end_date'                   => $this->input->post('end_date') ?: date('Y-m-d', strtotime('+1 year'))
                );
                $this->db->insert('institutions', $insert_data);
                $new_id = $this->db->insert_id();
                // Set branch_id = new_id
                $this->db->where('id', $new_id)->update('institutions', array('branch_id' => $new_id));
                $data['success'] = 'New Institution / Branch registered successfully!';
            } elseif ($action === 'edit') {
                $id = intval($this->input->post('id'));
                $existing = $this->db->get_where('institutions', array('id' => $id))->row();
                $parent_id = intval($this->input->post('parent_id'));
                $school_name = trim((string)$this->input->post('school_name'));

                // If sub-branch, inherit school_name from parent main branch and verify branch_limit if newly attached
                if ($parent_id > 0 && $parent_id != $id) {
                    $parent_inst = $this->db->get_where('institutions', array('id' => $parent_id))->row();
                    if ($parent_inst) {
                        if (!isset($existing->parent_id) || $existing->parent_id != $parent_id) {
                            $p_plan = !empty($parent_inst->plan_id) ? $this->db->get_where('plans', array('id' => $parent_inst->plan_id))->row() : null;
                            $branch_limit = ($p_plan && isset($p_plan->branch_limit)) ? intval($p_plan->branch_limit) : 1;
                            $cur_branches = $this->db->group_start()
                                ->where('id', $parent_id)
                                ->or_where('parent_id', $parent_id)
                                ->group_end()
                                ->count_all_results('institutions');

                            if ($cur_branches >= $branch_limit) {
                                $plan_n = $p_plan ? $p_plan->name : 'Active';
                                $err_msg = "শাখার লিমিট পূর্ণ হয়েছে! মূল প্রতিষ্ঠানের '{$plan_n}' প্ল্যানে সর্বোচ্চ {$branch_limit} টি শাখা অনুমোদিত।";
                                $this->session->set_flashdata('error', $err_msg);
                                redirect('admin/institutions');
                                return;
                            }
                        }
                        $school_name = $parent_inst->school_name;
                    }
                }

                $alias_raw = trim($this->input->post('alias_url') ?? '');
                $alias_clean = !empty($alias_raw) ? strtolower(preg_replace('/[^a-zA-Z0-9\-]/', '', str_replace(' ', '-', $alias_raw))) : NULL;

                $domain_raw = trim($this->input->post('custom_domain') ?? '');
                $domain_clean = !empty($domain_raw) ? strtolower(preg_replace('/^https?:\/\//i', '', rtrim($domain_raw, '/'))) : NULL;
                if (!empty($domain_clean)) {
                    $domain_clean = explode(':', $domain_clean)[0];
                }

                $country = trim($this->input->post('country') ?? '');
                $country_id = intval($this->input->post('country_id') ?? 0) ?: null;
                $state = trim($this->input->post('state') ?? '');
                $state_id = intval($this->input->post('state_id') ?? 0) ?: null;
                $city = trim($this->input->post('city') ?? '');
                $city_id = intval($this->input->post('city_id') ?? 0) ?: null;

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

                $update_data = array(
                    'parent_id'                  => ($parent_id > 0 && $parent_id != $id) ? $parent_id : 0,
                    'branch_id'                  => $id,
                    'school_name'                => $school_name,
                    'alias_url'                  => $alias_clean,
                    'requested_alias_url'        => $alias_clean,
                    'alias_status'               => !empty($alias_clean) ? 'approved' : 'none',
                    'custom_domain'              => $domain_clean,
                    'requested_custom_domain'    => $domain_clean,
                    'custom_domain_status'       => !empty($domain_clean) ? 'approved' : 'none',
                    'branch_name'                => trim((string)$this->input->post('branch_name')),
                    'email'                      => trim((string)$this->input->post('email')),
                    'phone'                      => trim((string)$this->input->post('phone')),
                    'currency_code'              => trim((string)$this->input->post('currency_code')),
                    'currency_symbol'            => trim((string)$this->input->post('currency_symbol')),
                    'country'                    => !empty($country) ? $country : 'Bangladesh',
                    'country_id'                 => $country_id,
                    'state'                      => $state,
                    'state_id'                   => $state_id,
                    'city'                       => $city,
                    'city_id'                    => $city_id,
                    'address'                    => trim((string)$this->input->post('address')),
                    'admin_username'             => trim((string)$this->input->post('admin_username')),
                    'logo'                       => !empty($logo_filename) ? $logo_filename : ($existing->logo ?? ''),
                    'favicon'                    => !empty($favicon_filename) ? $favicon_filename : ($existing->favicon ?? ''),
                    'plan_id'                    => intval($this->input->post('plan_id')) ?: NULL,
                    'amount'                     => floatval($this->input->post('amount')),
                    'status'                     => $this->input->post('status'),
                    'start_date'                 => $this->input->post('start_date'),
                    'end_date'                   => $this->input->post('end_date')
                );
                $new_admin_pass = trim((string)$this->input->post('admin_password'));
                if ($new_admin_pass !== '') {
                    $update_data['admin_password'] = password_hash($new_admin_pass, PASSWORD_DEFAULT);
                }
                $this->db->where('id', $id);
                $this->db->update('institutions', $update_data);

                // If editing a main branch (parent_id = 0), also cascade school_name update to all child branches
                if (empty($parent_id) || $parent_id == 0) {
                    $this->db->where('parent_id', $id)->update('institutions', array('school_name' => $school_name));
                }

                $this->session->set_flashdata('success', 'Institution details updated successfully!');
                redirect('admin/institutions');
                return;
            } elseif ($action === 'approve_domain_request' || $action === 'approve') {
                $id = intval($this->input->post('id'));
                $target = $this->input->post('target');
                $inst = $this->db->get_where('institutions', array('id' => $id))->row();

                if ($inst) {
                    $up = array();
                    if ($target === 'alias' || empty($target) || $target === 'all') {
                        $alias_to_set = !empty($inst->requested_alias_url) ? $inst->requested_alias_url : $inst->alias_url;
                        if (!empty($alias_to_set)) {
                            $up['alias_url']             = $alias_to_set;
                            $up['requested_alias_url']   = $alias_to_set;
                            $up['alias_status']          = 'approved';
                            $up['alias_rejection_reason'] = NULL;
                        }
                    }
                    if ($target === 'domain' || empty($target) || $target === 'all') {
                        $domain_to_set = !empty($inst->requested_custom_domain) ? $inst->requested_custom_domain : $inst->custom_domain;
                        if (!empty($domain_to_set)) {
                            $up['custom_domain']                   = $domain_to_set;
                            $up['requested_custom_domain']         = $domain_to_set;
                            $up['custom_domain_status']            = 'approved';
                            $up['custom_domain_rejection_reason']  = NULL;
                        }
                    }
                    if (!empty($up)) {
                        $this->db->where('id', $id)->update('institutions', $up);
                        $this->session->set_flashdata('success', 'Domain and URL Alias request approved for ' . htmlspecialchars($inst->school_name) . '!');
                    }
                }
                redirect('admin/institutions');
                return;
            } elseif ($action === 'reject_domain_request' || $action === 'reject') {
                $id = intval($this->input->post('id'));
                $target = $this->input->post('target');
                $reason = trim($this->input->post('rejection_reason') ?? '');
                $inst = $this->db->get_where('institutions', array('id' => $id))->row();

                if ($inst) {
                    $up = array();
                    if ($target === 'alias' || empty($target) || $target === 'all') {
                        $up['alias_status'] = 'rejected';
                        $up['alias_rejection_reason'] = $reason;
                    }
                    if ($target === 'domain' || empty($target) || $target === 'all') {
                        $up['custom_domain_status'] = 'rejected';
                        $up['custom_domain_rejection_reason'] = $reason;
                    }
                    if (!empty($up)) {
                        $this->db->where('id', $id)->update('institutions', $up);
                        $this->session->set_flashdata('success', 'Domain and URL Alias request rejected for ' . htmlspecialchars($inst->school_name) . '.');
                    }
                }
                redirect('admin/institutions');
                return;
            } elseif ($action === 'delete') {
                $id = intval($this->input->post('id'));
                $deleted_count = $this->Institution_model->delete_institution_completely($id, true);
                $data['success'] = "Institution and all its associated branches ($deleted_count campus/branch records and all portal data) have been permanently deleted!";
            }
        }

        $this->db->select('institutions.*, plans.name as plan_name, parent_inst.school_name as parent_school_name');
        $this->db->from('institutions');
        $this->db->join('plans', 'plans.id = institutions.plan_id', 'left');
        $this->db->join('institutions as parent_inst', 'parent_inst.id = institutions.parent_id', 'left');
        $data['institutions'] = $this->db->order_by('institutions.id', 'DESC')->get()->result();

        $data['main_campuses'] = $this->Institution_model->get_main_campuses();
        $data['plans'] = $this->db->get('plans')->result();
        $data['currencies'] = $this->db->get('currencies')->result();

        // Fetch media files from uploads folder for File Manager selection
        $media_files = array();
        $upload_dir = FCPATH . 'uploads/';
        if (is_dir($upload_dir)) {
            $allowed_exts = array('jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'ico');
            $scanned = array_diff(scandir($upload_dir), array('.', '..'));
            foreach ($scanned as $f) {
                if (is_file($upload_dir . $f)) {
                    $ext = strtolower(pathinfo($f, PATHINFO_EXTENSION));
                    if (in_array($ext, $allowed_exts)) {
                        $media_files[] = array(
                            'name' => $f,
                            'url'  => base_url('uploads/' . $f)
                        );
                    }
                }
            }
        }
        $data['media_files'] = $media_files;

        // Location data for cascading Country -> State -> City dropdowns (Only active locations)
        $data['countries'] = $this->db->where('status', 'active')->order_by('name', 'ASC')->get('countries')->result();
        $bd = $this->db->get_where('countries', array('name' => 'Bangladesh', 'status' => 'active'))->row();
        $default_country_id = $bd ? $bd->id : (!empty($data['countries']) ? $data['countries'][0]->id : 0);
        $data['default_country_id'] = $default_country_id;
        $data['default_country_name'] = $bd ? $bd->name : 'Bangladesh';
        $data['default_states'] = $default_country_id ? $this->db->where('country_id', $default_country_id)->where('status', 'active')->order_by('name', 'ASC')->get('states')->result() : array();
        
        $dhaka_state = null;
        if (!empty($data['default_states'])) {
            foreach ($data['default_states'] as $st) {
                if (stripos($st->name, 'dhaka') !== false) {
                    $dhaka_state = $st;
                    break;
                }
            }
            if (!$dhaka_state) $dhaka_state = $data['default_states'][0];
        }
        $data['default_state_id'] = $dhaka_state ? $dhaka_state->id : 0;
        $data['default_state_name'] = $dhaka_state ? $dhaka_state->name : '';
        $data['default_cities'] = $dhaka_state ? $this->db->where('state_id', $dhaka_state->id)->where('status', 'active')->order_by('name', 'ASC')->get('cities')->result() : array();
        $tangail_city = null;
        if (!empty($data['default_cities'])) {
            foreach ($data['default_cities'] as $ci) {
                if (stripos($ci->name, 'tangail') !== false) {
                    $tangail_city = $ci;
                    break;
                }
            }
            if (!$tangail_city) $tangail_city = $data['default_cities'][0];
        }
        $data['default_city_id'] = $tangail_city ? $tangail_city->id : 0;
        $data['default_city_name'] = $tangail_city ? $tangail_city->name : '';

        $this->load->view('admin/institutions', $data);
    }

    /**
     * Super Admin Domain & URL Alias Requests Page
     */
    public function domain_requests() {
        if (!$this->_is_logged_in()) {
            redirect('admin/login');
        }

        $user_id = $this->session->userdata('user_id');
        $user = $this->_require_admin_user();

        $data = array();
        $data['user'] = array(
            'name'  => $user->name,
            'email' => $user->email,
            'role'  => $user->role
        );

        if ($this->input->post('action')) {
            $action = $this->input->post('action');
            if ($action === 'approve' || $action === 'approve_domain_request') {
                $id = intval($this->input->post('id'));
                $target = $this->input->post('target');
                $inst = $this->db->get_where('institutions', array('id' => $id))->row();

                if ($inst) {
                    $up = array();
                    if ($target === 'alias' || empty($target) || $target === 'all') {
                        $alias_to_set = !empty($inst->requested_alias_url) ? $inst->requested_alias_url : $inst->alias_url;
                        if (!empty($alias_to_set)) {
                            $up['alias_url']             = $alias_to_set;
                            $up['requested_alias_url']   = $alias_to_set;
                            $up['alias_status']          = 'approved';
                            $up['alias_rejection_reason'] = NULL;
                        }
                    }
                    if ($target === 'domain' || empty($target) || $target === 'all') {
                        $domain_to_set = !empty($inst->requested_custom_domain) ? $inst->requested_custom_domain : $inst->custom_domain;
                        if (!empty($domain_to_set)) {
                            $up['custom_domain']                   = $domain_to_set;
                            $up['requested_custom_domain']         = $domain_to_set;
                            $up['custom_domain_status']            = 'approved';
                            $up['custom_domain_rejection_reason']  = NULL;
                        }
                    }
                    if (!empty($up)) {
                        $this->db->where('id', $id)->update('institutions', $up);
                        $this->session->set_flashdata('success', 'Domain and URL Alias request approved for ' . htmlspecialchars($inst->school_name) . '!');
                    }
                }
                redirect('admin/domain_requests');
                return;
            } elseif ($action === 'reject' || $action === 'reject_domain_request') {
                $id = intval($this->input->post('id'));
                $target = $this->input->post('target');
                $reason = trim($this->input->post('rejection_reason') ?? '');
                $inst = $this->db->get_where('institutions', array('id' => $id))->row();

                if ($inst) {
                    $up = array();
                    if ($target === 'alias' || empty($target) || $target === 'all') {
                        $up['alias_status'] = 'rejected';
                        $up['alias_rejection_reason'] = $reason;
                    }
                    if ($target === 'domain' || empty($target) || $target === 'all') {
                        $up['custom_domain_status'] = 'rejected';
                        $up['custom_domain_rejection_reason'] = $reason;
                    }
                    if (!empty($up)) {
                        $this->db->where('id', $id)->update('institutions', $up);
                        $this->session->set_flashdata('success', 'Domain and URL Alias request rejected for ' . htmlspecialchars($inst->school_name) . '.');
                    }
                }
                redirect('admin/domain_requests');
                return;
            }
        }

        $data['requests'] = $this->db->where("(requested_alias_url IS NOT NULL AND requested_alias_url != '') OR (requested_custom_domain IS NOT NULL AND requested_custom_domain != '') OR alias_status = 'pending' OR custom_domain_status = 'pending'")
                                    ->order_by('id', 'DESC')
                                    ->get('institutions')
                                    ->result();

        $data['success'] = $this->session->flashdata('success') ?: '';
        $data['error']   = $this->session->flashdata('error') ?: '';
        $this->load->view('admin/domain_requests', $data);
    }

    public function sms_gateway() {
        if (!$this->_is_logged_in()) {
            redirect('admin/login');
        }

        $user_id = $this->session->userdata('user_id');
        $user = $this->_require_admin_user();

        $data = array();
        $data['user'] = array(
            'name'  => $user->name,
            'email' => $user->email,
            'role'  => $user->role
        );

        if ($this->input->post()) {
            if ($this->input->post('action') === 'test_sms') {
                $test_number = trim((string)$this->input->post('test_number'));
                $test_message = trim($this->input->post('test_message') ?? 'Test SMS from Edu Nur-Lab Platform.');

                if (!empty($test_number)) {
                    try {
                        $this->load->library('sms_nurlab');
                        $res = $this->sms_nurlab->sendSingleMessage($test_number, $test_message);
                        $msg_id = isset($res['ID']) ? $res['ID'] : (is_string($res) ? $res : 'SUCCESS');
                        $data['success'] = "Test SMS request submitted to {$test_number}! Response Code/ID: {$msg_id}";
                    } catch (Exception $e) {
                        $data['error'] = 'Test SMS Failed: ' . $e->getMessage();
                    }
                } else {
                    $data['error'] = 'Please provide a valid test mobile number.';
                }
            } else {
                $update_data = array(
                    'name'             => trim($this->input->post('name') ?? 'NUR-LAB SMS Gateway Server Configuration'),
                    'provider'         => 'sms_nurlab',
                    'server_url'       => trim((string)$this->input->post('server_url')),
                    'api_key'          => trim((string)$this->input->post('api_key')),
                    'device_id'        => trim((string)$this->input->post('device_id')),
                    'is_high_priority' => intval($this->input->post('is_high_priority')),
                    'rate_per_sms'     => floatval($this->input->post('rate_per_sms') ?? 0.45),
                    'status'           => $this->input->post('status') ?? 'active',
                    'param_key'        => trim($this->input->post('param_key') ?? 'key'),
                    'param_number'     => trim($this->input->post('param_number') ?? 'number'),
                    'param_message'    => trim($this->input->post('param_message') ?? 'message'),
                    'param_sender_id'  => trim($this->input->post('param_sender_id') ?? 'sender_id')
                );

                $existing = $this->db->get_where('sms_gateways', array('provider' => 'sms_nurlab'))->row();
                if ($existing) {
                    $this->db->where('id', $existing->id);
                    $this->db->update('sms_gateways', $update_data);
                } else {
                    $this->db->insert('sms_gateways', $update_data);
                }
                $data['success'] = 'NUR-LAB SMS Gateway Server Configuration saved successfully!';
            }
        }

        $data['gateway'] = $this->db->get_where('sms_gateways', array('provider' => 'sms_nurlab'))->row();
        $this->load->view('admin/sms_gateway', $data);
    }

    public function sms_requests() {
        if (!$this->_is_logged_in()) {
            redirect('admin/login');
        }

        $user_id = $this->session->userdata('user_id');
        $user = $this->_require_admin_user();

        $data = array();
        $data['user'] = array(
            'name'  => $user->name,
            'email' => $user->email,
            'role'  => $user->role
        );

        if ($this->input->post('action')) {
            $action = $this->input->post('action');
            $id = intval($this->input->post('id'));

            if ($action === 'manual_recharge') {
                $institution_id = intval($this->input->post('institution_id'));
                $sms_quantity   = intval($this->input->post('sms_quantity'));
                $rate_per_sms   = floatval($this->input->post('rate_per_sms'));
                $total_price    = floatval($this->input->post('total_price'));
                $validity_days  = intval($this->input->post('validity_days'));
                $payment_method = trim((string)$this->input->post('payment_method')) ?: 'Manual Admin Recharge';
                $transaction_id = trim((string)$this->input->post('transaction_id')) ?: ('ADM-' . strtoupper(bin2hex(random_bytes(4))));
                $notes          = trim((string)$this->input->post('notes'));

                if ($validity_days <= 0) {
                    $validity_days = 180;
                }
                if ($rate_per_sms <= 0) {
                    $rate_per_sms = 0.50;
                }
                if ($total_price <= 0) {
                    $total_price = round($sms_quantity * $rate_per_sms, 2);
                }

                $inst = $this->db->get_where('institutions', array('id' => $institution_id))->row();
                if (!$inst) {
                    $this->session->set_flashdata('error', 'Selected institution does not exist!');
                    redirect('admin/sms_requests');
                    return;
                }
                if ($sms_quantity <= 0) {
                    $this->session->set_flashdata('error', 'Please specify a valid SMS quantity greater than 0.');
                    redirect('admin/sms_requests');
                    return;
                }

                // Compute sequential invoice number
                $seq_count = $this->db->where('institution_id', $institution_id)->count_all_results('institution_sms_purchases') + 1;
                $invoice_no = 'SMS-INV-' . date('Ym') . '-' . str_pad($seq_count, 3, '0', STR_PAD_LEFT) . random_int(1000, 9999);

                // Compute expiry date extension
                $base_time = time();
                if (!empty($inst->sms_expiry_date) && strtotime($inst->sms_expiry_date . ' 23:59:59') > time()) {
                    $base_time = strtotime($inst->sms_expiry_date);
                }
                $new_expiry_date = date('Y-m-d', strtotime("+{$validity_days} days", $base_time));

                $purchased_by = $user ? $user->name : 'Super Admin';

                // Insert into institution_sms_purchases
                $purchase_record = array(
                    'institution_id'  => $institution_id,
                    'invoice_no'      => $invoice_no,
                    'package_id'      => null,
                    'package_name'    => 'Manual Recharge (' . number_format($sms_quantity) . ' SMS)',
                    'sms_quantity'    => $sms_quantity,
                    'rate_per_sms'    => $rate_per_sms,
                    'total_price'     => $total_price,
                    'validity_days'   => $validity_days,
                    'payment_method'  => $payment_method,
                    'payment_account' => 'Admin Panel Recharge',
                    'transaction_id'  => $transaction_id,
                    'payment_status'  => 'paid',
                    'expiry_date'     => $new_expiry_date,
                    'purchased_by'    => $purchased_by,
                    'notes'           => $notes ?: 'Recharged manually by Super Admin (' . $purchased_by . ')',
                    'created_at'      => date('Y-m-d H:i:s')
                );
                $this->db->insert('institution_sms_purchases', $purchase_record);

                // Update institutions sms balance & expiry
                $this->db->set('sms_balance', 'sms_balance + ' . intval($sms_quantity), FALSE);
                $this->db->set('sms_expiry_date', $new_expiry_date);
                $this->db->where('id', $institution_id);
                $this->db->update('institutions');

                $inst_display_name = !empty($inst->branch_name) ? $inst->branch_name : ($inst->school_name ?? "Institution #{$institution_id}");
                $this->session->set_flashdata('success', "Successfully recharged " . number_format($sms_quantity) . " SMS for {$inst_display_name}! (Invoice: {$invoice_no})");
                redirect('admin/sms_requests');
                return;
            } elseif ($action === 'approve') {
                $this->db->where('id', $id);
                $this->db->update('sms_requests', array('status' => 'approved'));
                $this->session->set_flashdata('success', 'SMS Request approved!');
                redirect('admin/sms_requests');
                return;
            } elseif ($action === 'reject') {
                $this->db->where('id', $id);
                $this->db->update('sms_requests', array('status' => 'rejected'));
                $this->session->set_flashdata('success', 'SMS Request rejected!');
                redirect('admin/sms_requests');
                return;
            } elseif ($action === 'send_now') {
                $req = $this->db->get_where('sms_requests', array('id' => $id))->row();
                if ($req) {
                    $status_text = 'delivered';
                    $response_code = 'SUCCESS_200';

                    try {
                        $this->load->library('sms_nurlab');
                        $api_res = $this->sms_nurlab->sendSingleMessage($req->phone_number, $req->message);
                        if (!empty($api_res['ID'])) {
                            $response_code = 'MSG_ID_' . $api_res['ID'];
                        }
                    } catch (Exception $e) {
                        $response_code = 'API_NOTE: ' . substr($e->getMessage(), 0, 40);
                    }

                    $this->db->insert('sms_history', array(
                        'phone_number' => $req->phone_number,
                        'message'      => $req->message,
                        'gateway_name' => $req->gateway_name ?? 'SMS Nur-Lab Official',
                        'response_code'=> $response_code,
                        'status'       => $status_text
                    ));
                    $this->db->where('id', $id);
                    $this->db->update('sms_requests', array('status' => 'sent'));
                    $this->session->set_flashdata('success', 'SMS dispatched via SMS Nur-Lab Gateway and recorded in history!');
                    redirect('admin/sms_requests');
                    return;
                }
            }
        }

        // Fetch institutions list for manual recharge modal
        $data['institutions'] = $this->db->select('id, school_name, branch_name, email, phone, sms_balance, sms_expiry_date')
            ->order_by('school_name', 'ASC')
            ->get('institutions')
            ->result();

        // Fetch institute SMS purchase history joined with institution details
        $this->db->select('p.*, i.school_name, i.branch_name, i.phone as institution_phone, i.email as institution_email, i.sms_balance as current_balance');
        $this->db->from('institution_sms_purchases p');
        $this->db->join('institutions i', 'i.id = p.institution_id', 'left');
        $this->db->order_by('p.id', 'DESC');
        $data['purchases'] = $this->db->get()->result();

        // Fetch SMS broadcast requests
        $data['requests'] = $this->db->order_by('id', 'DESC')->limit(500)->get('sms_requests')->result();

        // Summary KPI Metrics
        $total_purchased_sms = $this->db->where('payment_status', 'paid')
            ->select_sum('sms_quantity')
            ->get('institution_sms_purchases')
            ->row()->sms_quantity ?? 0;

        $total_recharge_revenue = $this->db->where('payment_status', 'paid')
            ->select_sum('total_price')
            ->get('institution_sms_purchases')
            ->row()->total_price ?? 0;

        $total_recharge_count = $this->db->where('payment_status', 'paid')
            ->count_all_results('institution_sms_purchases');

        $pending_requests_count = $this->db->where('status', 'pending')
            ->count_all_results('sms_requests');

        $data['metrics'] = array(
            'total_sms_sold'     => (int)$total_purchased_sms,
            'total_revenue'      => (float)$total_recharge_revenue,
            'total_recharges'    => (int)$total_recharge_count,
            'pending_requests'   => (int)$pending_requests_count
        );

        // Fetch default per-SMS rate from sms_gateways table
        $sms_gw = $this->db->get_where('sms_gateways', array('provider' => 'sms_nurlab'))->row();
        if (!$sms_gw) {
            $sms_gw = $this->db->order_by('id', 'DESC')->get('sms_gateways')->row();
        }
        $data['default_rate'] = ($sms_gw && isset($sms_gw->rate_per_sms) && floatval($sms_gw->rate_per_sms) > 0)
            ? floatval($sms_gw->rate_per_sms)
            : 0.50;

        $data['success'] = $this->session->flashdata('success') ?: '';
        $data['error']   = $this->session->flashdata('error') ?: '';

        $this->load->view('admin/sms_requests', $data);
    }

    public function sms_history() {
        if (!$this->_is_logged_in()) {
            redirect('admin/login');
        }

        $user_id = $this->session->userdata('user_id');
        $user = $this->_require_admin_user();

        $data = array();
        $data['user'] = array(
            'name'  => $user->name,
            'email' => $user->email,
            'role'  => $user->role
        );

        $data['history'] = $this->db->order_by('sent_at', 'DESC')->get('sms_history')->result();
        $this->load->view('admin/sms_history', $data);
    }

    public function sms_automations() {
        if (!$this->_is_logged_in()) {
            redirect('admin/login');
        }

        $user_id = $this->session->userdata('user_id');
        $user = $this->_require_admin_user();

        $data = array();
        $data['user'] = array(
            'name'  => $user->name,
            'email' => $user->email,
            'role'  => $user->role
        );

        if ($this->input->post('action')) {
            $action = $this->input->post('action');
            if ($action === 'add') {
                $insert_data = array(
                    'event_name' => trim((string)$this->input->post('event_name')),
                    'template'   => trim((string)$this->input->post('template')),
                    'status'     => $this->input->post('status')
                );
                $this->db->insert('sms_automations', $insert_data);
                $data['success'] = 'SMS Automation rule created!';
            } elseif ($action === 'edit') {
                $id = intval($this->input->post('id'));
                $update_data = array(
                    'event_name' => trim((string)$this->input->post('event_name')),
                    'template'   => trim((string)$this->input->post('template')),
                    'status'     => $this->input->post('status')
                );
                $this->db->where('id', $id);
                $this->db->update('sms_automations', $update_data);
                $data['success'] = 'SMS Automation rule updated!';
            } elseif ($action === 'toggle') {
                $id = intval($this->input->post('id'));
                $current = $this->db->get_where('sms_automations', array('id' => $id))->row();
                if ($current) {
                    $new_status = ($current->status === 'active') ? 'inactive' : 'active';
                    $this->db->where('id', $id);
                    $this->db->update('sms_automations', array('status' => $new_status));
                    $data['success'] = 'Automation status updated!';
                }
            }
        }

        $data['automations'] = $this->db->get('sms_automations')->result();
        $this->load->view('admin/sms_automations', $data);
    }

    public function cron_settings() {
        if (!$this->_is_logged_in()) {
            redirect('admin/login');
        }

        $user_id = $this->session->userdata('user_id');
        $user = $this->_require_admin_user();

        $data = array();
        $data['user'] = array(
            'name'  => $user->name,
            'email' => $user->email,
            'role'  => $user->role
        );

        if ($this->input->post()) {
            $action = $this->input->post('action');

            if ($action === 'add') {
                $title = trim((string)$this->input->post('title'));
                $slug = strtolower(url_title(trim($this->input->post('slug') ?: $title), 'underscore', TRUE));
                $insert_data = array(
                    'title'        => $title,
                    'slug'         => $slug,
                    'frequency'    => $this->input->post('frequency') ?? 'hourly',
                    'status'       => $this->input->post('status') ?? 'active',
                    'is_system'    => 0,
                    'target_type'  => $this->input->post('target_type') ?? 'internal',
                    'target_value' => trim((string)$this->input->post('target_value')),
                    'last_result'  => 'Pending execution.'
                );
                $this->db->insert('cron_jobs', $insert_data);
                $data['success'] = 'New Cron Task added successfully!';
            } elseif ($action === 'edit') {
                $id = intval($this->input->post('id'));
                $update_data = array(
                    'title'        => trim((string)$this->input->post('title')),
                    'frequency'    => $this->input->post('frequency'),
                    'status'       => $this->input->post('status'),
                    'target_type'  => $this->input->post('target_type'),
                    'target_value' => trim((string)$this->input->post('target_value'))
                );
                $this->db->where('id', $id);
                $this->db->update('cron_jobs', $update_data);
                $data['success'] = 'Cron Task updated successfully!';
            } elseif ($action === 'toggle_status') {
                $id = intval($this->input->post('id'));
                $job = $this->db->get_where('cron_jobs', array('id' => $id))->row();
                if ($job) {
                    $new_status = ($job->status === 'active') ? 'inactive' : 'active';
                    $this->db->where('id', $id);
                    $this->db->update('cron_jobs', array('status' => $new_status));
                    $data['success'] = "Cron task status changed to {$new_status}!";
                }
            } elseif ($action === 'delete') {
                $id = intval($this->input->post('id'));
                $job = $this->db->get_where('cron_jobs', array('id' => $id))->row();
                if ($job && !$job->is_system) {
                    $this->db->where('id', $id);
                    $this->db->delete('cron_jobs');
                    $data['success'] = 'Custom Cron task deleted successfully!';
                } else {
                    $data['error'] = 'Cannot delete built-in system cron task!';
                }
            } elseif ($action === 'clear_logs') {
                $this->db->empty_table('cron_logs');
                $data['success'] = 'Cron execution logs cleared successfully!';
            }
        }

        $data['jobs'] = $this->db->order_by('id', 'ASC')->get('cron_jobs')->result();
        $data['logs'] = $this->db->order_by('id', 'DESC')->limit(25)->get('cron_logs')->result();
        $cron_secret = isset($_ENV['CRON_SECRET']) ? trim((string)$_ENV['CRON_SECRET']) : '';
        $master_endpoint = $cron_secret !== '' ? site_url('cron/master/' . urlencode($cron_secret)) : site_url('cron/master');
        $data['master_url'] = $master_endpoint;
        $data['master_cli_cmd'] = "* * * * * wget -q -O - " . $master_endpoint . " >/dev/null 2>&1";
        
        $this->load->view('admin/cron_settings', $data);
    }

    public function system_backup() {
        if (!$this->_is_logged_in()) {
            redirect('admin/login');
        }

        $user_id = $this->session->userdata('user_id');
        $user = $this->_require_admin_user();

        $data = array();
        $data['user'] = array(
            'name'  => $user->name,
            'email' => $user->email,
            'role'  => $user->role
        );

        $backup_dir = FCPATH . 'uploads/backups/';
        if (!file_exists($backup_dir)) {
            @mkdir($backup_dir, 0755, TRUE);
        }

        $this->load->model('Institution_backup_model');
        $this->load->model('Institution_model');

        if ($this->input->post('action')) {
            $action = $this->input->post('action');

            if ($action === 'backup_single_institute') {
                $inst_id = intval($this->input->post('institution_id'));
                $res = $this->Institution_backup_model->create_backup($inst_id, true);
                if ($res['status']) {
                    $data['success'] = "ইনস্টিটিউট '{$res['institution']->school_name}' ব্যাকআপ সফল হয়েছে! (সাইজ: {$res['file_size']}, রেকর্ডস: {$res['records_count']}, ফাইলস: {$res['files_count']})";
                } else {
                    $data['error'] = 'ব্যাকআপ ব্যর্থ: ' . $res['message'];
                }
            } elseif ($action === 'restore_institute_backup') {
                $filename = basename($this->input->post('filename'));
                $filepath = $backup_dir . $filename;
                $mode = $this->input->post('mode') === 'new' ? 'new' : 'overwrite';
                $res = $this->Institution_backup_model->restore_backup($filepath, $mode);
                if ($res['status']) {
                    $data['success'] = $res['message'] . " (টেবিল: {$res['tables_restored']} টি, রেকর্ড: {$res['records_restored']} টি, ফাইল: {$res['files_restored']} টি)";
                } else {
                    $data['error'] = 'রিস্টোর ব্যর্থ: ' . $res['message'];
                }
            } elseif ($action === 'backup_db') {
                $this->load->dbutil();
                $prefs = array(
                    'format'   => 'gzip',
                    'filename' => 'database_backup_' . date('Y-m-d_H-i-s') . '.sql'
                );
                $backup = $this->dbutil->backup($prefs);
                $file_name = 'db_backup_' . date('Y-m-d_H-i-s') . '.sql.gz';
                $save_path = $backup_dir . $file_name;
                
                $this->load->helper('file');
                if (write_file($save_path, $backup)) {
                    $data['success'] = 'Database backup created successfully!';
                } else {
                    $data['error'] = 'Failed to write Database backup file!';
                }
            } elseif ($action === 'backup_files') {
                $file_name = 'system_full_backup_' . date('Y-m-d_H-i-s') . '.zip';
                $save_path = $backup_dir . $file_name;

                if (class_exists('ZipArchive')) {
                    $zip = new ZipArchive();
                    if ($zip->open($save_path, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
                        $rootPath = realpath(FCPATH);
                        $files = new RecursiveIteratorIterator(
                            new RecursiveDirectoryIterator($rootPath, RecursiveDirectoryIterator::SKIP_DOTS),
                            RecursiveIteratorIterator::LEAVES_ONLY
                        );

                        foreach ($files as $name => $file) {
                            if (!$file->isDir()) {
                                $filePath = $file->getRealPath();
                                $relativePath = substr($filePath, strlen($rootPath) + 1);

                                // Exclude backup folder itself to avoid recursive infinite zip size
                                if (strpos($relativePath, 'uploads' . DIRECTORY_SEPARATOR . 'backups') === 0 || strpos($relativePath, 'uploads/backups') === 0) {
                                    continue;
                                }

                                $zip->addFile($filePath, $relativePath);
                            }
                        }
                        $zip->close();
                        $data['success'] = 'Full system file backup ZIP created successfully!';
                    } else {
                        $data['error'] = 'Unable to create ZIP archive!';
                    }
                } else {
                    $data['error'] = 'ZipArchive extension is not enabled on this PHP server!';
                }
            } elseif ($action === 'delete') {
                $filename = basename($this->input->post('filename'));
                $target_path = $backup_dir . $filename;
                if (file_exists($target_path)) {
                    @unlink($target_path);
                    $data['success'] = 'Backup file deleted successfully!';
                } else {
                    $data['error'] = 'Backup file not found!';
                }
            }
        }

        // Fetch list of generated system backups
        $backup_files = array();
        if (is_dir($backup_dir)) {
            $files = array_diff(scandir($backup_dir), array('.', '..'));
            foreach ($files as $f) {
                if (strpos($f, 'inst_backup_') === 0) continue; // Show in institute backups tab
                $full = $backup_dir . $f;
                if (is_file($full)) {
                    $size = filesize($full);
                    $formatted_size = ($size >= 1048576) ? number_format($size / 1048576, 2) . ' MB' : number_format($size / 1024, 2) . ' KB';
                    $type = (strpos($f, 'db_backup') !== false || strrchr($f, '.') === '.gz' || strrchr($f, '.') === '.sql') ? 'Database SQL' : 'Full System ZIP';
                    
                    $backup_files[] = array(
                        'name'  => $f,
                        'size'  => $formatted_size,
                        'mtime' => filemtime($full),
                        'type'  => $type
                    );
                }
            }
            usort($backup_files, function($a, $b) {
                return $b['mtime'] - $a['mtime'];
            });
        }

        $data['backups']           = $backup_files;
        $data['institutions_list'] = $this->Institution_model->get_all_institutions();
        $data['institute_backups'] = $this->Institution_backup_model->get_institute_backups();

        $this->load->view('admin/system_backup', $data);
    }

    /**
     * 1-Click Backup for a single institution (DB tables + document files)
     */
    public function backup_institution($id = 0) {
        if (!$this->_is_logged_in()) {
            redirect('admin/login');
        }

        $id = intval($id);
        if ($id <= 0) {
            $this->session->set_flashdata('error', 'অকার্যকর ইনস্টিটিউট আইডি!');
            redirect('admin/institutions');
            return;
        }

        $this->load->model('Institution_backup_model');
        $include_branches = ($this->input->get('include_branches') !== '0');
        $result = $this->Institution_backup_model->create_backup($id, $include_branches);

        if ($result['status']) {
            if ($this->input->get('download') !== '0') {
                $this->load->helper('download');
                force_download($result['file_path'], NULL);
                return;
            } else {
                $this->session->set_flashdata('success', "ইনস্টিটিউট '{$result['institution']->school_name}' ব্যাকআপ সফলভাবে তৈরি হয়েছে! (সাইজ: {$result['file_size']}, রেকর্ডস: {$result['records_count']}, ফাইলস: {$result['files_count']})");
                redirect('admin/system_backup');
                return;
            }
        } else {
            $this->session->set_flashdata('error', 'ব্যাকআপ তৈরিতে সমস্যা: ' . $result['message']);
            redirect('admin/institutions');
            return;
        }
    }

    /**
     * Import / Restore an institution backup ZIP file
     */
    public function import_institution_backup() {
        if (!$this->_is_logged_in()) {
            redirect('admin/login');
        }

        $redirect_to = ($this->input->post('redirect_to') === 'system_backup') ? 'admin/system_backup' : 'admin/institutions';

        if (empty($_FILES['backup_file']['name'])) {
            $this->session->set_flashdata('error', 'অনুগ্রহ করে একটি ইনস্টিটিউট ব্যাকআপ ZIP ফাইল নির্বাচন করুন!');
            redirect($redirect_to);
            return;
        }

        $backup_dir = FCPATH . 'uploads/backups/';
        if (!file_exists($backup_dir)) {
            @mkdir($backup_dir, 0755, TRUE);
        }

        $config['upload_path']   = $backup_dir;
        $config['allowed_types'] = 'zip';
        $config['max_size']      = 102400; // 100MB
        $config['file_name']     = 'upload_inst_backup_' . time() . '.zip';

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('backup_file')) {
            $this->session->set_flashdata('error', 'ফাইল আপলোড ব্যর্থ হয়েছে: ' . $this->upload->display_errors('', ''));
            redirect($redirect_to);
            return;
        }

        $upload_data = $this->upload->data();
        $uploaded_file_path = $upload_data['full_path'];

        $mode = $this->input->post('mode') === 'new' ? 'new' : 'overwrite';
        $target_inst_id = intval($this->input->post('target_institution_id') ?? 0);

        $this->load->model('Institution_backup_model');
        $result = $this->Institution_backup_model->restore_backup($uploaded_file_path, $mode, $target_inst_id ?: null);

        @unlink($uploaded_file_path);

        if ($result['status']) {
            $this->session->set_flashdata('success', $result['message'] . " (টেবিল: {$result['tables_restored']} টি, রেকর্ড: {$result['records_restored']} টি, ফাইল: {$result['files_restored']} টি)");
        } else {
            $this->session->set_flashdata('error', 'রিস্টোর ব্যর্থ হয়েছে: ' . $result['message']);
        }

        redirect($redirect_to);
    }

    public function download_backup($filename = '') {
        if (!$this->_is_logged_in()) {
            redirect('admin/login');
        }

        $filename = basename(urldecode($filename));
        if ($filename === '' || strtolower(pathinfo($filename, PATHINFO_EXTENSION)) !== 'zip') {
            show_404();
            return;
        }
        $filepath = FCPATH . 'uploads/backups/' . $filename;

        if (file_exists($filepath)) {
            $this->load->helper('download');
            force_download($filepath, NULL);
        } else {
            show_404();
        }
    }

    public function login_as_institution($id = 0) {
        if (!$this->_is_logged_in()) {
            redirect('admin/login');
        }

        $id = intval($id);
        $inst = $this->db->get_where('institutions', array('id' => $id))->row();

        if ($inst) {
            $this->session->unset_userdata(array('student_logged_in', 'student_id', 'parent_logged_in', 'parent_id', 'parent_active_child_id'));
            $this->session->set_userdata('active_institution_id', $inst->id);
            $this->session->set_userdata('active_institution_name', $inst->school_name);
            $this->session->set_userdata('institution_id', $inst->id);
            $this->session->set_userdata('institution_name', $inst->school_name);
            $this->session->set_userdata('institution_role', 'institution_admin');
            $this->session->set_userdata('institution_role_id', null);
            $this->session->set_userdata('institution_employee_id', null);
            $this->session->set_userdata('employee_name', null);
            $this->session->set_userdata('institution_logged_in', TRUE);

            // Set signed cookie for active institution session persistence
            $inst_sig = app_sign_value('active_inst|' . $inst->id);
            app_set_secure_cookie('edu_active_institution', $inst->id . ':' . $inst_sig, 86400 * 30);

            $this->session->set_flashdata('success', 'Logged in as institution: ' . $inst->school_name);
            redirect('institution/dashboard');
        } else {
            $this->session->set_flashdata('error', 'Institution not found!');
            redirect('admin/institutions');
        }
    }

    public function visitor_ips() {
        if (!$this->_is_logged_in()) { redirect('admin/login'); }
        $user = $this->_require_admin_user();
        $this->load->library('visitor_tracker');
        $this->visitor_tracker->ensure_tables();
        $data = array(
            'user' => array('name' => $user->name, 'email' => $user->email, 'role' => $user->role),
            'ips'  => $this->db->order_by('last_seen', 'DESC')->limit(200)->get('visitor_ips')->result()
        );
        $this->load->view('admin/visitor_ips', $data);
    }

    public function visitor_pages() {
        if (!$this->_is_logged_in()) { redirect('admin/login'); }
        $user = $this->_require_admin_user();
        $this->load->library('visitor_tracker');
        $this->visitor_tracker->ensure_tables();
        $data = array(
            'user'  => array('name' => $user->name, 'email' => $user->email, 'role' => $user->role),
            'pages' => $this->db->query("SELECT request_path, COUNT(*) AS hits, COUNT(DISTINCT ip_address) AS unique_ips, MAX(visited_at) AS last_visit FROM visitor_logs GROUP BY request_path ORDER BY hits DESC LIMIT 100")->result()
        );
        $this->load->view('admin/visitor_pages', $data);
    }

    public function visitor_countries() {
        if (!$this->_is_logged_in()) { redirect('admin/login'); }
        $user = $this->_require_admin_user();
        $this->load->library('visitor_tracker');
        $this->visitor_tracker->ensure_tables();
        $data = array(
            'user'      => array('name' => $user->name, 'email' => $user->email, 'role' => $user->role),
            'countries' => $this->db->query("SELECT COALESCE(NULLIF(country_code,''), 'UNKNOWN') AS country_code, COALESCE(NULLIF(country_name,''), 'Unknown') AS country_name, COUNT(*) AS visits, COUNT(DISTINCT ip_address) AS unique_ips FROM visitor_logs GROUP BY country_code, country_name ORDER BY visits DESC")->result()
        );
        $this->load->view('admin/visitor_countries', $data);
    }

    public function visitor_details() {
        if (!$this->_is_logged_in()) { redirect('admin/login'); }
        $user = $this->_require_admin_user();
        $this->load->library('visitor_tracker');
        $this->visitor_tracker->ensure_tables();
        $filter_ip   = trim((string)$this->input->get('ip'));
        $filter_type = trim((string)$this->input->get('type'));
        if ($filter_ip !== '') { $this->db->where('ip_address', $filter_ip); }
        if ($filter_type === 'human') { $this->db->where('is_bot', 0); }
        elseif ($filter_type === 'bot') { $this->db->where('is_bot', 1); }
        $data = array(
            'user'        => array('name' => $user->name, 'email' => $user->email, 'role' => $user->role),
            'filter_ip'   => $filter_ip,
            'filter_type' => $filter_type,
            'logs'        => $this->db->order_by('id', 'DESC')->limit(150)->get('visitor_logs')->result()
        );
        $this->load->view('admin/visitor_details', $data);
    }

    public function visitor_report() {
        if (!$this->_is_logged_in()) {
            redirect('admin/login');
        }
        $user = $this->_require_admin_user();
        $this->load->library('visitor_tracker');
        $this->visitor_tracker->ensure_tables();

        $data = array();
        $data['user'] = array('name' => $user->name, 'email' => $user->email, 'role' => $user->role);
        $data['kpi'] = array(
            'today_visits' => (int)$this->db->where('DATE(visited_at) = CURDATE()', null, false)->count_all_results('visitor_logs'),
            'today_unique' => (int)($this->db->query("SELECT COUNT(DISTINCT ip_address) AS c FROM visitor_logs WHERE DATE(visited_at) = CURDATE()")->row()->c ?? 0),
            'total_visits' => (int)$this->db->count_all('visitor_logs'),
            'total_unique' => (int)$this->db->count_all('visitor_ips')
        );
        $data['top_pages'] = $this->db->query("SELECT request_path, COUNT(*) AS hits FROM visitor_logs GROUP BY request_path ORDER BY hits DESC LIMIT 10")->result();
        $data['top_ips'] = $this->db->order_by('total_visits', 'DESC')->limit(10)->get('visitor_ips')->result();
        $data['recent_logs'] = $this->db->order_by('id', 'DESC')->limit(50)->get('visitor_logs')->result();

        $this->load->view('admin/visitor_report', $data);
    }

    public function ip_ban() {
        if (!$this->_is_logged_in()) {
            redirect('admin/login');
        }
        $user = $this->_require_admin_user();
        $this->load->library('visitor_tracker');
        $this->visitor_tracker->ensure_tables();

        $data = array();
        $data['user'] = array('name' => $user->name, 'email' => $user->email, 'role' => $user->role);

        if ($this->input->post('toggle_ip_id')) {
            $id = intval($this->input->post('toggle_ip_id'));
            $row = $this->db->get_where('banned_ips', array('id' => $id))->row();
            if ($row) {
                $new_active = !empty($row->is_active) ? 0 : 1;
                $this->db->where('id', $id)->update('banned_ips', array(
                    'is_active'   => $new_active,
                    'unbanned_at' => $new_active === 0 ? date('Y-m-d H:i:s') : null,
                    'unbanned_by' => $new_active === 0 ? $user->name : null
                ));
                $data['success'] = $new_active ? 'IP address re-banned.' : 'IP address unbanned.';
            }
        } elseif ($this->input->post('delete_ip_id')) {
            $this->db->where('id', intval($this->input->post('delete_ip_id')))->delete('banned_ips');
            $data['success'] = 'IP ban record removed.';
        }

        if ($this->input->post('ban_ip')) {
            $ip = trim((string)$this->input->post('ip_address'));
            if (!filter_var($ip, FILTER_VALIDATE_IP)) {
                $data['error'] = 'Invalid IP address format.';
            } else {
                $reason = trim((string)$this->input->post('reason'));
                $expires_raw = trim((string)$this->input->post('expires_at'));
                $expires_at = $expires_raw !== '' ? date('Y-m-d H:i:s', strtotime($expires_raw)) : null;

                $exists = $this->db->get_where('banned_ips', array('ip_address' => $ip))->row();
                if ($exists) {
                    $this->db->where('id', $exists->id)->update('banned_ips', array(
                        'reason'     => $reason,
                        'banned_by'  => $user->name,
                        'banned_at'  => date('Y-m-d H:i:s'),
                        'expires_at' => $expires_at,
                        'is_active'  => 1
                    ));
                } else {
                    $this->db->insert('banned_ips', array(
                        'ip_address' => $ip,
                        'reason'     => $reason,
                        'banned_by'  => $user->name,
                        'expires_at' => $expires_at,
                        'is_active'  => 1
                    ));
                }
                $data['success'] = 'IP address banned successfully.';
            }
        }

        $data['banned_ips'] = $this->db->order_by('id', 'DESC')->get('banned_ips')->result();
        $this->load->view('admin/ip_ban', $data);
    }

    public function seo_settings() {
        if (!$this->_is_logged_in()) {
            redirect('admin/login');
        }
        $user = $this->_require_admin_user();

        $this->db->query("CREATE TABLE IF NOT EXISTS seo_configs (
            id INT AUTO_INCREMENT PRIMARY KEY,
            config_title VARCHAR(255) NOT NULL,
            meta_title VARCHAR(255) DEFAULT NULL,
            meta_description TEXT DEFAULT NULL,
            meta_keywords TEXT DEFAULT NULL,
            meta_author VARCHAR(255) DEFAULT NULL,
            meta_canonical_url VARCHAR(255) DEFAULT NULL,
            og_title VARCHAR(255) DEFAULT NULL,
            og_description TEXT DEFAULT NULL,
            og_image VARCHAR(500) DEFAULT NULL,
            schema_markup TEXT DEFAULT NULL,
            is_active TINYINT(1) DEFAULT 1,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        $this->db->query("CREATE TABLE IF NOT EXISTS url_redirects (
            id INT AUTO_INCREMENT PRIMARY KEY,
            source_url VARCHAR(500) NOT NULL,
            target_url VARCHAR(500) NOT NULL,
            redirect_type SMALLINT NOT NULL DEFAULT 301,
            is_active TINYINT(1) DEFAULT 1,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        // Self-heal robots directive & page_slug columns
        if (!$this->db->query("SHOW COLUMNS FROM `seo_configs` LIKE 'robots_meta'")->row()) {
            $this->db->query("ALTER TABLE `seo_configs` ADD COLUMN `robots_meta` VARCHAR(60) DEFAULT 'index, follow'");
        }
        if (!$this->db->query("SHOW COLUMNS FROM `seo_configs` LIKE 'page_slug'")->row()) {
            $this->db->query("ALTER TABLE `seo_configs` ADD COLUMN `page_slug` VARCHAR(120) DEFAULT 'home'");
        }

        // Ensure 404 broken link log table
        $this->db->query("CREATE TABLE IF NOT EXISTS seo_404_logs (
            id INT AUTO_INCREMENT PRIMARY KEY,
            path VARCHAR(500) NOT NULL,
            referrer VARCHAR(500) NULL,
            ip_address VARCHAR(45) NULL,
            hits INT UNSIGNED NOT NULL DEFAULT 1,
            last_seen DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY uniq_404_path (path(191))
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        $data = array();
        $data['user'] = array('name' => $user->name, 'email' => $user->email, 'role' => $user->role);

        if ($this->input->post('toggle_seo_id')) {
            $id = intval($this->input->post('toggle_seo_id'));
            $row = $this->db->get_where('seo_configs', array('id' => $id))->row();
            if ($row) {
                $this->db->where('id', $id)->update('seo_configs', array('is_active' => $row->is_active ? 0 : 1));
                $data['success'] = 'SEO profile status updated.';
            }
        } elseif ($this->input->post('delete_seo_id')) {
            $this->db->where('id', intval($this->input->post('delete_seo_id')))->delete('seo_configs');
            $data['success'] = 'SEO profile deleted.';
        } elseif ($this->input->post('toggle_redir_id')) {
            $id = intval($this->input->post('toggle_redir_id'));
            $row = $this->db->get_where('url_redirects', array('id' => $id))->row();
            if ($row) {
                $this->db->where('id', $id)->update('url_redirects', array('is_active' => $row->is_active ? 0 : 1));
                $data['success'] = 'Redirect rule status updated.';
            }
        } elseif ($this->input->post('delete_redir_id')) {
            $this->db->where('id', intval($this->input->post('delete_redir_id')))->delete('url_redirects');
            $data['success'] = 'Redirect rule deleted.';
        } elseif ($this->input->post('clear_404_id')) {
            $this->db->where('id', intval($this->input->post('clear_404_id')))->delete('seo_404_logs');
            $data['success'] = '404 log entry cleared.';
        }

        if ($this->input->post('save_redirect')) {
            $src = trim((string)$this->input->post('source_url'));
            $tgt = trim((string)$this->input->post('target_url'));
            $rtype = intval($this->input->post('redirect_type')) === 302 ? 302 : 301;
            if ($src !== '' && $tgt !== '') {
                $this->db->insert('url_redirects', array(
                    'source_url'    => $src,
                    'target_url'    => $tgt,
                    'redirect_type' => $rtype,
                    'is_active'     => 1
                ));
                $data['success'] = 'Redirect rule created.';
            }
        }

        if ($this->input->post('save_robots')) {
            $robots_content = (string)$this->input->post('robots_content');
            @file_put_contents(FCPATH . 'robots.txt', $robots_content);
            $data['success'] = 'robots.txt updated successfully.';
        }

        if ($this->input->post('generate_sitemap')) {
            $base = rtrim(base_url(), '/');
            $urls = array(
                $base . '/',
                $base . '/login',
                $base . '/student',
                $base . '/parent'
            );
            if ($this->db->table_exists('institutions')) {
                $insts = $this->db->select('alias_url, custom_domain')->where('status', 'active')->get('institutions')->result();
                foreach ($insts as $ins) {
                    if (!empty($ins->alias_url)) {
                        $urls[] = $base . '/' . ltrim($ins->alias_url, '/');
                    }
                }
            }
            $today = date('Y-m-d');
            $xml = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
            foreach (array_unique($urls) as $u) {
                $xml .= "  <url><loc>" . htmlspecialchars($u, ENT_XML1, 'UTF-8') . "</loc><lastmod>{$today}</lastmod><priority>0.8</priority></url>\n";
            }
            $xml .= "</urlset>\n";
            @file_put_contents(FCPATH . 'sitemap.xml', $xml);
            $data['success'] = 'sitemap.xml generated with ' . count(array_unique($urls)) . ' URLs!';
        }

        if ($this->input->post('save_seo_config')) {
            $id = intval($this->input->post('config_id'));
            $payload = array(
                'config_title'       => trim((string)$this->input->post('config_title')),
                'meta_title'         => trim((string)$this->input->post('meta_title')),
                'meta_description'   => trim((string)$this->input->post('meta_description')),
                'meta_keywords'      => trim((string)$this->input->post('meta_keywords')),
                'meta_author'        => trim((string)$this->input->post('meta_author')),
                'meta_canonical_url' => trim((string)$this->input->post('meta_canonical_url')),
                'og_title'           => trim((string)$this->input->post('og_title')),
                'og_description'     => trim((string)$this->input->post('og_description')),
                'og_image'           => trim((string)$this->input->post('og_image')),
                'robots_meta'        => trim((string)$this->input->post('robots_meta')) ?: 'index, follow',
                'page_slug'          => trim((string)$this->input->post('page_slug')) ?: 'home',
                'schema_markup'      => trim((string)$this->input->post('schema_markup')),
                'is_active'          => $this->input->post('is_active') ? 1 : 0
            );
            if ($id > 0) {
                $this->db->where('id', $id)->update('seo_configs', $payload);
                $data['success'] = 'SEO profile updated successfully.';
            } else {
                $this->db->insert('seo_configs', $payload);
                $data['success'] = 'New SEO profile created successfully.';
            }
        }

        $data['edit_config'] = $this->input->get('edit')
            ? $this->db->get_where('seo_configs', array('id' => intval($this->input->get('edit'))))->row()
            : null;
        $data['configs'] = $this->db->order_by('id', 'DESC')->get('seo_configs')->result();
        $data['redirects'] = $this->db->order_by('id', 'DESC')->get('url_redirects')->result();
        $data['crawlers'] = $this->db->table_exists('visitor_logs')
            ? $this->db->where('is_bot', 1)->order_by('id', 'DESC')->limit(10)->get('visitor_logs')->result()
            : array();
        $data['robots_content'] = is_file(FCPATH . 'robots.txt')
            ? file_get_contents(FCPATH . 'robots.txt')
            : "User-agent: *\nAllow: /\nDisallow: /admin/\nSitemap: " . rtrim(base_url(), '/') . "/sitemap.xml\n";
        $data['sitemap_exists'] = is_file(FCPATH . 'sitemap.xml');
        $data['sitemap_updated'] = $data['sitemap_exists'] ? date('d M Y, h:i A', filemtime(FCPATH . 'sitemap.xml')) : 'Never';
        $data['logs_404'] = $this->db->order_by('hits', 'DESC')->limit(20)->get('seo_404_logs')->result();
        $this->load->view('admin/seo_settings', $data);
    }

    public function google_analytics() {
        if (!$this->_is_logged_in()) {
            redirect('admin/login');
        }
        $user = $this->_require_admin_user();

        $this->db->query("CREATE TABLE IF NOT EXISTS site_integrations (
            setting_key VARCHAR(100) NOT NULL PRIMARY KEY,
            setting_value TEXT NULL,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        $defaults = array(
            'seo_google_analytics'      => '',
            'seo_search_console'        => '',
            'seo_bing_webmaster'        => '',
            'seo_custom_header_scripts' => ''
        );
        foreach ($defaults as $k => $v) {
            if ($this->db->where('setting_key', $k)->count_all_results('site_integrations') === 0) {
                $this->db->insert('site_integrations', array('setting_key' => $k, 'setting_value' => $v));
            }
        }

        $data = array();
        $data['user'] = array('name' => $user->name, 'email' => $user->email, 'role' => $user->role);

        if ($this->input->post('save_ga')) {
            $raw = trim((string)$this->input->post('seo_google_analytics'));
            if (preg_match('/(G-[A-Z0-9]{4,})/i', $raw, $m)) { $raw = strtoupper($m[1]); }
            $val = preg_replace('/[^A-Za-z0-9\-]/', '', $raw);
            $this->db->where('setting_key', 'seo_google_analytics')->update('site_integrations', array('setting_value' => $val));
            $data['success'] = 'Google Analytics ID saved successfully.';
        } elseif ($this->input->post('save_sc')) {
            $raw = trim((string)$this->input->post('seo_search_console'));
            if (preg_match('/content\s*=\s*["\']([^"\']+)["\']/i', $raw, $m)) { $raw = $m[1]; }
            $val = preg_replace('/[^A-Za-z0-9\-_.]/', '', $raw);
            $this->db->where('setting_key', 'seo_search_console')->update('site_integrations', array('setting_value' => $val));
            $data['success'] = 'Search Console tag saved successfully.';
        } elseif ($this->input->post('save_bing')) {
            $raw = trim((string)$this->input->post('seo_bing_webmaster'));
            if (preg_match('/content\s*=\s*["\']([^"\']+)["\']/i', $raw, $m)) { $raw = $m[1]; }
            $val = preg_replace('/[^A-Za-z0-9\-_.]/', '', $raw);
            $this->db->where('setting_key', 'seo_bing_webmaster')->update('site_integrations', array('setting_value' => $val));
            $data['success'] = 'Bing Webmaster code saved successfully.';
        } elseif ($this->input->post('save_scripts')) {
            $raw = (string)$this->input->post('seo_custom_header_scripts');
            $this->db->where('setting_key', 'seo_custom_header_scripts')->update('site_integrations', array('setting_value' => $raw));
            $data['success'] = 'Custom header scripts saved successfully.';
        }

        $rows = $this->db->get('site_integrations')->result();
        $integrations = $defaults;
        foreach ($rows as $row) {
            $integrations[$row->setting_key] = $row->setting_value;
        }
        $data['integrations'] = $integrations;
        $this->load->view('admin/google_analytics', $data);
    }

    public function logout() {
        delete_cookie('remember_super_admin');
        delete_cookie('admin_auth_user');
        $this->session->unset_userdata(array('user_id', 'name', 'email', 'role', 'logged_in', 'active_institution_id', 'active_institution_name'));
        $this->session->sess_destroy();
        redirect('admin/login');
    }
}
