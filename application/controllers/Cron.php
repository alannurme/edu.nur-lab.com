<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cron extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Master Cron Entry Point
     * Can be invoked via CLI: php index.php cron master
     * Or via HTTP URL: http://localhost/edu.nur-lab.com/cron/master
     */
    public function master($secret = '') {
        if (!is_cli()) {
            $is_super_admin = ($this->session->userdata('role') === 'super_admin' && !empty($this->session->userdata('user_id')));
            $expected_secret = isset($_ENV['CRON_SECRET']) ? trim((string)$_ENV['CRON_SECRET']) : '';
            $supplied_secret = trim((string)($secret !== '' ? $secret : $this->input->get('secret')));
            $valid_secret = ($expected_secret !== '' && $supplied_secret !== '' && hash_equals($expected_secret, $supplied_secret));

            if (!$is_super_admin && !$valid_secret) {
                $this->output->set_status_header(403);
                header('Content-Type: text/plain');
                echo "Forbidden: valid CRON_SECRET or Super Admin session required.\n";
                return;
            }
        }

        $start_time = microtime(true);
        $output_summary = array();
        $executed_jobs_count = 0;

        // Fetch active cron jobs
        $jobs = $this->db->get_where('cron_jobs', array('status' => 'active'))->result();

        foreach ($jobs as $job) {
            // Check if job is due based on frequency & last_run
            if ($this->_is_job_due($job)) {
                $job_start = microtime(true);
                $res = $this->_execute_single_job($job);
                $job_end = microtime(true);

                $duration = number_format($job_end - $job_start, 4);
                $status = ($res['success']) ? 'success' : 'failed';
                $msg = $res['message'];

                // Update job record
                $now_str = date('Y-m-d H:i:s');
                $next_run_str = $this->_calculate_next_run($job->frequency);

                $this->db->where('id', $job->id);
                $this->db->update('cron_jobs', array(
                    'last_run' => $now_str,
                    'next_run' => $next_run_str,
                    'last_result' => "[{$now_str}] " . strtoupper($status) . ": " . $msg
                ));

                // Insert into log history
                $this->db->insert('cron_logs', array(
                    'cron_job_id' => $job->id,
                    'cron_title' => $job->title,
                    'status' => $status,
                    'execution_time_sec' => $duration,
                    'output' => $msg,
                    'executed_at' => $now_str
                ));

                $output_summary[] = "Job #{$job->id} [{$job->title}]: {$status} ({$duration}s) - {$msg}";
                $executed_jobs_count++;
            }
        }

        $total_duration = number_format(microtime(true) - $start_time, 4);
        $final_output = "Master Cron Execution Completed at " . date('Y-m-d H:i:s') . "\n";
        $final_output .= "Executed {$executed_jobs_count} due job(s) in {$total_duration} seconds.\n\n";
        if (!empty($output_summary)) {
            $final_output .= implode("\n", $output_summary);
        } else {
            $final_output .= "No cron jobs were due for execution at this time.";
        }

        if (is_cli()) {
            echo $final_output . "\n";
        } else {
            header('Content-Type: text/plain');
            echo $final_output;
        }
    }

    /**
     * Run a specific single Cron task on demand (e.g. from Admin manual test button)
     */
    public function run_now($job_id) {
        if (!is_cli()) {
            $user_id = $this->session->userdata('user_id');
            $role    = $this->session->userdata('role');
            if (!$user_id || $role !== 'super_admin') {
                redirect('admin/login');
                return;
            }
        }

        $job = $this->db->get_where('cron_jobs', array('id' => intval($job_id)))->row();
        if (!$job) {
            $this->session->set_flashdata('error', 'Cron task not found!');
            redirect('admin/cron_settings');
        }

        $job_start = microtime(true);
        $res = $this->_execute_single_job($job);
        $job_end = microtime(true);

        $duration = number_format($job_end - $job_start, 4);
        $status = ($res['success']) ? 'success' : 'failed';
        $msg = $res['message'];

        $now_str = date('Y-m-d H:i:s');
        $next_run_str = $this->_calculate_next_run($job->frequency);

        $this->db->where('id', $job->id);
        $this->db->update('cron_jobs', array(
            'last_run' => $now_str,
            'next_run' => $next_run_str,
            'last_result' => "[{$now_str}] Manual Test " . strtoupper($status) . ": " . $msg
        ));

        $this->db->insert('cron_logs', array(
            'cron_job_id' => $job->id,
            'cron_title' => $job->title,
            'status' => $status,
            'execution_time_sec' => $duration,
            'output' => "Manual Execution: " . $msg,
            'executed_at' => $now_str
        ));

        if ($res['success']) {
            $this->session->set_flashdata('success', "Cron task '{$job->title}' executed successfully in {$duration}s: {$msg}");
        } else {
            $this->session->set_flashdata('error', "Cron task '{$job->title}' failed: {$msg}");
        }

        redirect('admin/cron_settings');
    }

    private function _is_job_due($job) {
        if (empty($job->last_run)) {
            return true;
        }

        if (!empty($job->next_run) && strtotime($job->next_run) <= time()) {
            return true;
        }

        $last_run_time = strtotime($job->last_run);
        $now = time();
        $diff = $now - $last_run_time;

        switch ($job->frequency) {
            case 'every_minute':
                return $diff >= 60;
            case 'every_5_minutes':
                return $diff >= 300;
            case 'every_15_minutes':
                return $diff >= 900;
            case 'every_30_minutes':
                return $diff >= 1800;
            case 'hourly':
                return $diff >= 3600;
            case 'every_6_hours':
                return $diff >= 21600;
            case 'daily':
                return $diff >= 86400;
            case 'weekly':
                return $diff >= 604800;
            case 'monthly':
                return $diff >= 2592000;
            default:
                return $diff >= 3600;
        }
    }

    private function _calculate_next_run($frequency) {
        $now = time();
        switch ($frequency) {
            case 'every_minute':     $add = 60; break;
            case 'every_5_minutes':  $add = 300; break;
            case 'every_15_minutes': $add = 900; break;
            case 'every_30_minutes': $add = 1800; break;
            case 'hourly':           $add = 3600; break;
            case 'every_6_hours':    $add = 21600; break;
            case 'daily':            $add = 86400; break;
            case 'weekly':           $add = 604800; break;
            case 'monthly':          $add = 2592000; break;
            default:                 $add = 3600; break;
        }
        return date('Y-m-d H:i:s', $now + $add);
    }

    private function _execute_single_job($job) {
        if ($job->target_type === 'url') {
            // External Webhook URL (SSRF-safe validation)
            if (empty($job->target_value) || !app_is_safe_external_url($job->target_value)) {
                return array('success' => false, 'message' => 'Invalid or blocked webhook URL.');
            }
            $ch = curl_init($job->target_value);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, false);
            curl_setopt($ch, CURLOPT_TIMEOUT, 30);
            $res = curl_exec($ch);
            $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $err = curl_error($ch);
            curl_close($ch);

            if ($http_code >= 200 && $http_code < 300) {
                return array('success' => true, 'message' => "Webhook HTTP {$http_code}: " . substr(strip_tags($res), 0, 150));
            } else {
                return array('success' => false, 'message' => "Webhook Failed HTTP {$http_code} " . $err);
            }
        }

        // Internal system tasks
        switch ($job->target_value) {
            case 'sync_currency_rates':
                return $this->_task_sync_currency_rates();

            case 'dispatch_sms_queue':
                return $this->_task_dispatch_sms_queue();

            case 'check_subscriptions':
                return $this->_task_check_subscriptions();

            case 'cleanup_temp_logs':
                return $this->_task_cleanup_temp_logs();

            case 'auto_generate_monthly_fees':
                return $this->_task_auto_generate_monthly_fees();

            case 'calculate_overdue_fines':
                return $this->_task_calculate_overdue_fines();

            case 'send_fee_due_reminders':
                return $this->_task_send_fee_due_reminders();

            case 'send_birthday_wishes':
                return $this->_task_send_birthday_wishes();

            case 'check_library_overdue':
                return $this->_task_check_library_overdue();

            case 'send_daily_absent_alerts':
                return $this->_task_send_daily_absent_alerts();

            case 'auto_database_backup':
                return $this->_task_auto_database_backup();

            default:
                return array('success' => true, 'message' => "Internal task '{$job->target_value}' triggered successfully.");
        }
    }

    private function _task_sync_currency_rates() {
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
                return array('success' => true, 'message' => "Updated live rates for {$updated_count} currencies based on {$base_code}.");
            }
        }
        return array('success' => false, 'message' => "Failed to connect or parse Open Exchange API.");
    }

    private function _task_dispatch_sms_queue() {
        if ($this->db->table_exists('sms_requests')) {
            $pending = $this->db->get_where('sms_requests', array('status' => 'pending'), 10)->result();
            if (!empty($pending)) {
                $this->load->library('sms_nurlab');
                $sent_count = 0;
                foreach ($pending as $req) {
                    try {
                        $phone = !empty($req->phone_number) ? $req->phone_number : ($req->recipient_number ?? '');
                        if (!empty($phone)) {
                            $res = $this->sms_nurlab->sendSingleMessage($phone, $req->message);
                            $this->db->where('id', $req->id);
                            $this->db->update('sms_requests', array('status' => 'sent'));
                            $sent_count++;
                        }
                    } catch (Exception $e) {
                        $this->db->where('id', $req->id);
                        $this->db->update('sms_requests', array('status' => 'failed'));
                    }
                }
                return array('success' => true, 'message' => "Dispatched {$sent_count} pending SMS queue messages.");
            }
        }
        return array('success' => true, 'message' => "No pending SMS messages in queue.");
    }

    private function _task_check_subscriptions() {
        $today = date('Y-m-d');
        $affected = 0;

        if ($this->db->table_exists('tenant_subscriptions')) {
            $this->db->where('end_date <', $today);
            $this->db->where('status', 'active');
            $this->db->update('tenant_subscriptions', array('status' => 'expired'));
            $affected += $this->db->affected_rows();
        }

        if ($this->db->table_exists('institutions')) {
            $this->db->where('end_date <', $today);
            $this->db->where('status', 'active');
            $this->db->where('end_date IS NOT NULL');
            $this->db->update('institutions', array('status' => 'expired'));
            $affected += $this->db->affected_rows();

            // Cascade expiry to active child branches whose parent institution is expired
            if ($this->db->field_exists('parent_institution_id', 'institutions')) {
                $expired_parents = $this->db->select('id')
                    ->where('status', 'expired')
                    ->where('parent_institution_id IS NULL')
                    ->get('institutions')->result();
                $exp_ids = array();
                foreach ($expired_parents as $ep) { $exp_ids[] = intval($ep->id); }
                if (!empty($exp_ids)) {
                    $this->db->where_in('parent_institution_id', $exp_ids)
                             ->where('status', 'active')
                             ->update('institutions', array('status' => 'expired'));
                    $affected += $this->db->affected_rows();
                }
            }
        }

        return array('success' => true, 'message' => "Subscription check complete. Updated {$affected} expired subscription(s).");
    }

    private function _task_cleanup_temp_logs() {
        $thirty_days_ago = date('Y-m-d H:i:s', strtotime('-30 days'));
        $this->db->where('executed_at <', $thirty_days_ago);
        $this->db->delete('cron_logs');
        $deleted = $this->db->affected_rows();
        return array('success' => true, 'message' => "System maintenance complete. Cleaned {$deleted} old cron log records.");
    }

    /**
     * Automated Monthly Fee Invoicing Cron Job
    /**
     * Automated Recurring Fee Invoicing Cron Job (Monthly & Yearly)
     * Automatically triggers on the scheduled billing_day for monthly allocations
     * or billing_date for yearly allocations, generating invoices for enrolled students.
     */
    private function _task_auto_generate_monthly_fees() {
        $today_day = intval(date('j')); // 1 to 31
        $today_date = date('Y-m-d');
        $current_month_key = date('Y-m'); // e.g. "2026-10"
        $current_month_name = date('F Y'); // e.g. "October 2026"
        $current_year_key = date('Y'); // e.g. "2026"
        $current_month_day = date('m-d'); // e.g. "10-14"

        // Fetch all active recurring fee allocations (monthly, yearly, or legacy null)
        $this->db->where('status', 'active');
        $this->db->group_start();
        $this->db->where('frequency', 'monthly');
        $this->db->or_where('frequency', 'yearly');
        $this->db->or_where('frequency IS NULL');
        $this->db->group_end();
        $allocations = $this->db->get('fees_allocations')->result();

        if (empty($allocations)) {
            return array('success' => true, 'message' => "No active recurring fee allocations configured.");
        }

        $generated_invoices_count = 0;
        $skipped_count = 0;

        foreach ($allocations as $alloc) {
            $institution_id = $alloc->institution_id;
            $class_id       = $alloc->class_id;
            $fees_type_id   = $alloc->fees_type_id;
            $amount         = floatval($alloc->amount);
            $frequency      = !empty($alloc->frequency) ? $alloc->frequency : 'monthly';
            $billing_day    = !empty($alloc->billing_day) ? intval($alloc->billing_day) : 1;
            $due_days       = !empty($alloc->due_days) ? intval($alloc->due_days) : 15;

            if ($amount <= 0) continue;

            $should_generate = false;
            $period_label = '';
            $period_key = '';
            $due_date_calc = '';

            if ($frequency === 'monthly') {
                // Trigger if today's day of month is >= the set billing_day
                // and hasn't yet been generated for this month
                if ($today_day >= $billing_day && ($alloc->last_generated_period ?? '') !== $current_month_key) {
                    $should_generate = true;
                    $period_label = $current_month_name;
                    $period_key = $current_month_key;
                    $due_date_calc = date('Y-m-d', strtotime("+$due_days days"));
                }
            } elseif ($frequency === 'yearly') {
                // Trigger if today's date matches or is past the yearly month-day
                $target_month_day = !empty($alloc->billing_date) ? date('m-d', strtotime($alloc->billing_date)) : '01-01';
                if ($current_month_day >= $target_month_day && ($alloc->last_generated_period ?? '') !== $current_year_key) {
                    $should_generate = true;
                    $period_label = $current_year_key;
                    $period_key = $current_year_key;
                    $due_date_calc = date('Y-m-d', strtotime("+$due_days days"));
                }
            }

            if (!$should_generate) {
                continue;
            }

            // Get fee type name
            $ftype = $this->db->where('id', $fees_type_id)->get('fees_types')->row();
            $base_title = $ftype ? $ftype->name : ($frequency === 'monthly' ? 'Monthly Tuition Fee' : 'Annual Session Fee');
            $inv_title  = $base_title . ' - ' . $period_label;

            // Fetch enrolled students in this class
            $students = $this->db->where('institution_id', $institution_id)
                                 ->where('class_id', $class_id)
                                 ->where_in('status', array('enrolled', 'active', ''))
                                 ->get('admissions')
                                 ->result();

            if (empty($students)) {
                $this->db->where('id', $alloc->id)->where('institution_id', $institution_id)->update('fees_allocations', array('last_generated_period' => $period_key));
                continue;
            }

            // Cache category discounts
            $all_cats = $this->db->where('institution_id', $institution_id)->get('admission_categories')->result();
            $cat_discounts = array();
            foreach ($all_cats as $ct) {
                $cat_discounts[$ct->id] = floatval($ct->discount_percent ?? 0);
            }

            foreach ($students as $st) {
                // Check if invoice already exists for this student, fee type, and current period
                $already_billed = $this->db->where('institution_id', $institution_id)
                                           ->where('student_id', $st->id)
                                           ->where('fees_type_id', $fees_type_id)
                                           ->like('title', $period_label)
                                           ->count_all_results('fees_invoices');

                if ($already_billed > 0) {
                    $skipped_count++;
                    continue;
                }

                // Calculate discount
                $discount_pct = (!empty($st->category_id) && isset($cat_discounts[$st->category_id])) ? $cat_discounts[$st->category_id] : 0.00;
                $discount_amt = ($discount_pct > 0) ? round(($amount * $discount_pct) / 100, 2) : 0.00;
                $final_due = max(0, $amount - $discount_amt);
                $inv_no = 'INV-' . date('Y') . '-' . str_pad($st->id, 4, '0', STR_PAD_LEFT) . '-' . random_int(1000, 9999);

                $this->db->insert('fees_invoices', array(
                    'institution_id' => $institution_id,
                    'invoice_no'     => $inv_no,
                    'student_id'     => $st->id,
                    'fees_type_id'   => $fees_type_id,
                    'title'          => $inv_title,
                    'amount'         => $amount,
                    'discount'       => $discount_amt,
                    'fine'           => 0.00,
                    'paid_amount'    => 0.00,
                    'due_amount'     => $final_due,
                    'due_date'       => $due_date_calc,
                    'status'         => ($final_due <= 0) ? 'paid' : 'unpaid',
                    'remarks'        => "Automated {$frequency} recurring fee generated by Cron Engine for {$period_label}."
                ));

                $generated_invoices_count++;
            }

            // Mark allocation as generated for this period
            $this->db->where('id', $alloc->id)->where('institution_id', $institution_id)->update('fees_allocations', array(
                'last_generated_period' => $period_key,
                'due_date'              => $due_date_calc
            ));
        }

        return array(
            'success' => true,
            'message' => "Automated Recurring Billing: {$generated_invoices_count} new student invoice(s) generated ({$skipped_count} existing skipped)."
        );
    }

    /**
     * Automated Late Fee / Penalty Calculation Cron Job
     */
    private function _task_calculate_overdue_fines() {
        $today = date('Y-m-d');
        
        $this->db->select('i.*, t.name as fee_type_name');
        $this->db->from('fees_invoices i');
        $this->db->join('fees_types t', 't.id = i.fees_type_id', 'left');
        $this->db->where('i.status !=', 'paid');
        $this->db->where('i.due_amount >', 0);
        $this->db->where('i.due_date IS NOT NULL');
        $this->db->where('i.due_date <', $today);
        $overdue_invoices = $this->db->get()->result();

        if (empty($overdue_invoices)) {
            return array('success' => true, 'message' => 'No overdue fee invoices pending fine calculation.');
        }

        $fine_setups = $this->db->where('status', 'active')->get('fees_fine_setups')->result();
        $setups_by_inst_type = array();
        foreach ($fine_setups as $fs) {
            $key = $fs->institution_id . '_' . $fs->fees_type_id;
            $setups_by_inst_type[$key] = $fs;
        }

        $applied_count = 0;
        $total_fine_added = 0.00;

        foreach ($overdue_invoices as $inv) {
            if (floatval($inv->fine) > 0) {
                continue;
            }

            $key = $inv->institution_id . '_' . $inv->fees_type_id;
            if (!isset($setups_by_inst_type[$key])) {
                continue;
            }

            $setup = $setups_by_inst_type[$key];
            $grace_days = intval($setup->due_days_grace ?? 0);
            if (empty($inv->due_date) || $inv->due_date <= '1970-01-01') {
                continue;
            }
            $due_ts = strtotime($inv->due_date);
            if ($due_ts === false) {
                continue;
            }
            $days_overdue = (strtotime($today) - $due_ts) / 86400;

            if ($days_overdue > $grace_days) {
                $fine_amt = 0.00;
                if ($setup->fine_type === 'percentage') {
                    $fine_amt = round((floatval($inv->amount) * floatval($setup->fine_amount)) / 100, 2);
                } else {
                    $fine_amt = floatval($setup->fine_amount);
                }

                if ($fine_amt > 0) {
                    $new_due = floatval($inv->due_amount) + $fine_amt;
                    $remark_addon = ' [Late fine of ৳' . $fine_amt . ' applied by Cron on ' . $today . ']';
                    
                    $this->db->where('id', $inv->id)->where('institution_id', $inv->institution_id)->update('fees_invoices', array(
                        'fine'       => $fine_amt,
                        'due_amount' => $new_due,
                        'remarks'    => trim(($inv->remarks ?? '') . $remark_addon),
                        'updated_at' => date('Y-m-d H:i:s')
                    ));

                    $applied_count++;
                    $total_fine_added += $fine_amt;
                }
            }
        }

        return array(
            'success' => true,
            'message' => "Overdue Fine Engine: Applied late fine to {$applied_count} invoice(s) (Total fine added: ৳{$total_fine_added})."
        );
    }

    /**
     * Automated Fee Due & Overdue SMS Reminder Job
     */
    private function _task_send_fee_due_reminders() {
        $today = date('Y-m-d');
        $due_target_upcoming = date('Y-m-d', strtotime('+2 days'));
        $due_target_overdue  = date('Y-m-d', strtotime('-1 day'));

        $this->db->select('i.*, s.first_name, s.last_name, s.phone as student_phone, s.father_phone, s.guardian_phone, inst.school_name');
        $this->db->from('fees_invoices i');
        $this->db->join('admissions s', 's.id = i.student_id', 'left');
        $this->db->join('institutions inst', 'inst.id = i.institution_id', 'left');
        $this->db->where('i.status !=', 'paid');
        $this->db->where('i.due_amount >', 0);
        $this->db->group_start()
                 ->where('i.due_date', $due_target_upcoming)
                 ->or_where('i.due_date', $due_target_overdue)
                 ->group_end();
        $invoices = $this->db->limit(50)->get()->result();

        if (empty($invoices)) {
            return array('success' => true, 'message' => 'No invoices matching reminder criteria for today.');
        }

        $queued_count = 0;
        foreach ($invoices as $inv) {
            $phone = !empty($inv->guardian_phone) ? $inv->guardian_phone : (!empty($inv->father_phone) ? $inv->father_phone : $inv->student_phone);
            if (empty($phone) || strlen(trim($phone)) < 11) {
                continue;
            }

            $phone = trim($phone);
            $student_name = trim(($inv->first_name ?? '') . ' ' . ($inv->last_name ?? '')) ?: 'Student';
            $school_name = $inv->school_name ?: 'Edu Nur-Lab';

            // Check if reminder was already queued for this invoice today
            $already_queued = $this->db->where('phone_number', $phone)
                                       ->like('message', 'Inv #' . $inv->invoice_no)
                                       ->where('created_at >=', date('Y-m-d 00:00:00'))
                                       ->count_all_results('sms_requests');

            if ($already_queued > 0) {
                continue;
            }

            $is_overdue = ($inv->due_date < $today);
            if ($is_overdue) {
                $msg = "Dear Guardian, Fee for {$student_name} (Inv #{$inv->invoice_no}) of ৳" . number_format($inv->due_amount, 2) . " was due on {$inv->due_date}. Please pay promptly via online portal. - {$school_name}";
            } else {
                $msg = "Dear Guardian, Fee for {$student_name} (Inv #{$inv->invoice_no}) of ৳" . number_format($inv->due_amount, 2) . " is due on {$inv->due_date}. Please pay via student/parent portal. - {$school_name}";
            }

            $this->db->insert('sms_requests', array(
                'phone_number' => $phone,
                'message'      => $msg,
                'gateway_name' => 'Auto-Cron',
                'status'       => 'pending',
                'requested_by' => 'System Cron',
                'created_at'   => date('Y-m-d H:i:s')
            ));

            $queued_count++;
        }

        return array(
            'success' => true,
            'message' => "Fee Due Reminders: Queued {$queued_count} SMS reminder notification(s)."
        );
    }

    /**
     * Automated Birthday Greetings Dispatcher for Students & Staff
     */
    private function _task_send_birthday_wishes() {
        $today_md = date('m-d');
        $current_year = date('Y');
        $queued_count = 0;

        // 1. Student Birthdays
        $this->db->select('s.*, inst.school_name');
        $this->db->from('admissions s');
        $this->db->join('institutions inst', 'inst.id = s.institution_id', 'left');
        $this->db->where("DATE_FORMAT(s.dob, '%m-%d') =", $today_md);
        $this->db->where_in('s.status', array('enrolled', 'active', ''));
        $birthday_students = $this->db->get()->result();

        foreach ($birthday_students as $st) {
            $phone = !empty($st->phone) ? $st->phone : (!empty($st->guardian_phone) ? $st->guardian_phone : $st->father_phone);
            if (empty($phone)) continue;
            $phone = trim($phone);

            $exists = $this->db->where('reference_id', $st->id)
                               ->where('wish_type', 'student')
                               ->where('wish_year', $current_year)
                               ->count_all_results('comm_birthday_wishes');

            if ($exists > 0) continue;

            $student_name = trim(($st->first_name ?? '') . ' ' . ($st->last_name ?? '')) ?: 'Student';
            $school_name = $st->school_name ?: 'Institution';
            $msg = "Happy Birthday {$st->first_name}! Wishing you a wonderful day filled with happiness and success. Warm greetings from {$school_name}!";

            $this->db->insert('comm_birthday_wishes', array(
                'institution_id' => $st->institution_id,
                'wish_type'      => 'student',
                'reference_id'   => $st->id,
                'name'           => $student_name,
                'contact'        => $phone,
                'wish_year'      => $current_year,
                'sent_channel'   => 'sms',
                'message'        => $msg,
                'status'         => 'queued',
                'sent_at'        => date('Y-m-d H:i:s')
            ));

            $this->db->insert('sms_requests', array(
                'phone_number' => $phone,
                'message'      => $msg,
                'gateway_name' => 'Auto-Cron',
                'status'       => 'pending',
                'requested_by' => 'System Cron',
                'created_at'   => date('Y-m-d H:i:s')
            ));

            $queued_count++;
        }

        // 2. Staff / Employee Birthdays
        if ($this->db->table_exists('employees')) {
            $this->db->select('e.*, inst.school_name');
            $this->db->from('employees e');
            $this->db->join('institutions inst', 'inst.id = e.institution_id', 'left');
            $this->db->where("DATE_FORMAT(e.dob, '%m-%d') =", $today_md);
            $this->db->where('e.login_status', 'active');
            $birthday_staff = $this->db->get()->result();

            foreach ($birthday_staff as $emp) {
                $phone = !empty($emp->phone) ? trim($emp->phone) : (!empty($emp->emergency_phone) ? trim($emp->emergency_phone) : '');
                if (empty($phone)) continue;

                $exists = $this->db->where('reference_id', $emp->id)
                                   ->where('wish_type', 'staff')
                                   ->where('wish_year', $current_year)
                                   ->count_all_results('comm_birthday_wishes');

                if ($exists > 0) continue;

                $emp_name = trim(($emp->first_name ?? '') . ' ' . ($emp->last_name ?? '')) ?: 'Colleague';
                $school_name = $emp->school_name ?: 'Institution';
                $msg = "Happy Birthday {$emp_name}! Thank you for your dedication to education. Wishing you health and prosperity from {$school_name}!";

                $this->db->insert('comm_birthday_wishes', array(
                    'institution_id' => $emp->institution_id,
                    'wish_type'      => 'staff',
                    'reference_id'   => $emp->id,
                    'name'           => $emp_name,
                    'contact'        => $phone,
                    'wish_year'      => $current_year,
                    'sent_channel'   => 'sms',
                    'message'        => $msg,
                    'status'         => 'queued',
                    'sent_at'        => date('Y-m-d H:i:s')
                ));

                $this->db->insert('sms_requests', array(
                    'phone_number' => $phone,
                    'message'      => $msg,
                    'gateway_name' => 'Auto-Cron',
                    'status'       => 'pending',
                    'requested_by' => 'System Cron',
                    'created_at'   => date('Y-m-d H:i:s')
                ));

                $queued_count++;
            }
        }

        return array(
            'success' => true,
            'message' => "Birthday Greetings: Dispatched {$queued_count} birthday greeting SMS notification(s) for today."
        );
    }

    /**
     * Automated Library Book Overdue & Late Fine Auditing
     */
    private function _task_check_library_overdue() {
        if (!$this->db->table_exists('library_book_issues')) {
            return array('success' => true, 'message' => 'Library module table not found.');
        }

        $today = date('Y-m-d');
        $overdue_issues = $this->db->where('due_date <', $today)
                                   ->where_in('status', array('issued', 'overdue'))
                                   ->where('return_date IS NULL')
                                   ->get('library_book_issues')->result();

        if (empty($overdue_issues)) {
            return array('success' => true, 'message' => 'No overdue library books found.');
        }

        $updated_count = 0;
        foreach ($overdue_issues as $iss) {
            $days = max(1, round((strtotime($today) - strtotime($iss->due_date)) / 86400));
            $fine = $days * 5.00;

            $this->db->where('id', $iss->id)->where('institution_id', $iss->institution_id)->update('library_book_issues', array(
                'status'      => 'overdue',
                'fine_amount' => $fine,
                'fine_status' => (($iss->fine_status ?? '') === 'paid') ? 'paid' : 'unpaid',
                'updated_at'  => date('Y-m-d H:i:s')
            ));
            $updated_count++;
        }

        return array(
            'success' => true,
            'message' => "Library Audit: Updated {$updated_count} overdue book issue(s) with daily late fines."
        );
    }

    /**
     * Automated Daily Absence Alert Dispatcher
     */
    private function _task_send_daily_absent_alerts() {
        $today = date('Y-m-d');
        if (!$this->db->table_exists('attendance_students')) {
            return array('success' => true, 'message' => 'Attendance module table not found.');
        }

        $this->db->select('a.*, s.first_name, s.last_name, s.roll_no, s.guardian_phone, s.father_phone, s.phone as student_phone, c.name as class_name, inst.school_name');
        $this->db->from('attendance_students a');
        $this->db->join('admissions s', 's.id = a.student_id', 'left');
        $this->db->join('academic_classes c', 'c.id = a.class_id', 'left');
        $this->db->join('institutions inst', 'inst.id = a.institution_id', 'left');
        $this->db->where('a.attendance_date', $today);
        $this->db->where('a.status', 'absent');
        $absentees = $this->db->get()->result();

        if (empty($absentees)) {
            return array('success' => true, 'message' => 'No student absence records for today.');
        }

        $queued_count = 0;
        foreach ($absentees as $ab) {
            $phone = !empty($ab->guardian_phone) ? $ab->guardian_phone : (!empty($ab->father_phone) ? $ab->father_phone : $ab->student_phone);
            if (empty($phone) || strlen(trim($phone)) < 11) continue;
            $phone = trim($phone);

            $st_name = trim(($ab->first_name ?? '') . ' ' . ($ab->last_name ?? '')) ?: 'Student';
            $school = $ab->school_name ?: 'Institution';
            $student_marker = "Roll: {$ab->roll_no})";

            $exists = $this->db->where('phone_number', $phone)
                               ->like('message', $st_name)
                               ->like('message', $student_marker)
                               ->like('message', 'was marked ABSENT today')
                               ->where('created_at >=', date('Y-m-d 00:00:00'))
                               ->count_all_results('sms_requests');

            if ($exists > 0) continue;

            $msg = "Dear Guardian, Your child {$st_name} (Class: {$ab->class_name}, Roll: {$ab->roll_no}) was marked ABSENT today (" . date('d M Y') . ") at {$school}. Contact school if unexpected.";

            $this->db->insert('sms_requests', array(
                'phone_number' => $phone,
                'message'      => $msg,
                'gateway_name' => 'Auto-Cron',
                'status'       => 'pending',
                'requested_by' => 'System Cron',
                'created_at'   => date('Y-m-d H:i:s')
            ));

            $queued_count++;
        }

        return array(
            'success' => true,
            'message' => "Daily Absence Alerts: Queued {$queued_count} absence SMS alert(s) for today."
        );
    }

    /**
     * Automated Weekly Database Backup
     */
    private function _task_auto_database_backup() {
        $backup_dir = FCPATH . 'uploads/backups/';
        if (!is_dir($backup_dir)) {
            @mkdir($backup_dir, 0755, true);
        }
        if (is_dir($backup_dir) && !file_exists($backup_dir . '.htaccess')) {
            @file_put_contents($backup_dir . '.htaccess', "<IfModule mod_authz_core.c>\nRequire all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\nOrder allow,deny\nDeny from all\n</IfModule>\nOptions -Indexes\n");
        }

        $this->load->dbutil();
        $prefs = array(
            'format'   => 'zip',
            'filename' => 'edu_backup_' . date('Y_m_d_His') . '.sql'
        );

        $backup = $this->dbutil->backup($prefs);
        $file_name = 'db_backup_' . date('Y_m_d_His') . '.zip';
        $save_path = $backup_dir . $file_name;

        $this->load->helper('file');
        if (write_file($save_path, $backup)) {
            $size_kb = number_format(filesize($save_path) / 1024, 2);

            // Clean up cron DB backups older than 30 days (preserve inst_backup_*.zip)
            $files = glob($backup_dir . 'db_backup_*.zip');
            $now = time();
            if (is_array($files)) {
                foreach ($files as $f) {
                    if (is_file($f) && ($now - filemtime($f) > 30 * 86400)) {
                        @unlink($f);
                    }
                }
            }

            return array(
                'success' => true,
                'message' => "Database Backup created: {$file_name} ({$size_kb} KB). Older backups purged."
            );
        }

        return array('success' => false, 'message' => 'Failed to write database backup file.');
    }
}
