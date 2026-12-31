<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Payment_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    /**
     * Get active payment gateway (Pipra Pay)
     */
    public function get_gateway($id = 1) {
        return $this->db->get_where('payment_gateways', array('id' => intval($id)))->row();
    }

    /**
     * Get all gateways
     */
    public function get_all_gateways() {
        return $this->db->get('payment_gateways')->result();
    }

    /**
     * Update gateway configuration
     */
    public function update_gateway($id, $data) {
        $this->db->where('id', intval($id));
        return $this->db->update('payment_gateways', $data);
    }

    /**
     * Create hosted checkout session via Pipra Pay API
     */
    public function create_checkout_session($gateway, $amount, $customer_name, $customer_email, $customer_phone, $redirect_url) {
        if (!$gateway || empty($gateway->api_url) || empty($gateway->api_key)) {
            return array('status' => false, 'error' => 'Gateway configuration is missing');
        }

        $base_url = rtrim($gateway->api_url, '/');
        $endpoint = $base_url . '/checkout/redirect';

        $payload = array(
            'amount'         => floatval($amount),
            'currency'       => 'BDT',
            'customer_name'  => $customer_name,
            'customer_email' => $customer_email,
            'customer_phone' => $customer_phone,
            'redirect_url'   => $redirect_url
        );

        $ch = curl_init($endpoint);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'Authorization: Bearer ' . $gateway->api_key,
            'Content-Type: application/json'
        ));
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 15);

        $response_raw = curl_exec($ch);
        $curl_err = curl_error($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($curl_err) {
            return array('status' => false, 'error' => $curl_err);
        }
        if ($http_code < 200 || $http_code >= 300) {
            return array('status' => false, 'error' => 'Gateway HTTP Error ' . $http_code, 'raw' => $response_raw);
        }

        $res = json_decode($response_raw, true);
        $url = null;
        if (!empty($res['pp_url'])) {
            $url = $res['pp_url'];
        } elseif (!empty($res['data']['payment_url'])) {
            $url = $res['data']['payment_url'];
        } elseif (!empty($res['payment_url'])) {
            $url = $res['payment_url'];
        }

        if ($url) {
            return array('status' => true, 'payment_url' => $url, 'data' => $res);
        }

        $msg = !empty($res['error']['message']) ? $res['error']['message'] : (!empty($res['message']) ? $res['message'] : 'Failed to generate checkout URL');
        return array('status' => false, 'error' => $msg, 'raw' => $response_raw);
    }

    /**
     * Verify payment status via Pipra Pay API
     * Returns array with 'status' (bool), 'payment_status' (completed/pending/failed), 'data' (array)
     */
    public function verify_payment($gateway, $pp_id) {
        if (!$gateway || empty($gateway->api_url) || empty($gateway->api_key)) {
            return array('status' => false, 'error' => 'Gateway configuration is missing');
        }

        if (empty($pp_id)) {
            return array('status' => false, 'error' => 'Payment reference ID is required');
        }

        $base_url = rtrim($gateway->api_url, '/');
        $endpoint = $base_url . '/verify-payment';

        $payload = array(
            'pp_id' => $pp_id
        );

        $ch = curl_init($endpoint);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'Authorization: Bearer ' . $gateway->api_key,
            'Content-Type: application/json'
        ));
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 15);

        $response_raw = curl_exec($ch);
        $curl_err = curl_error($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($curl_err) {
            return array('status' => false, 'error' => $curl_err);
        }

        $res = json_decode($response_raw, true);
        if ($http_code === 200 && is_array($res)) {
            $raw_status = $res['status'] ?? ($res['payment_status'] ?? '');
            $payment_status = is_scalar($raw_status) ? strtolower((string)$raw_status) : '';
            return array(
                'status'         => true,
                'is_completed'   => ($payment_status === 'completed'),
                'payment_status' => $payment_status,
                'data'           => $res
            );
        }

        $msg = !empty($res['error']['message']) ? $res['error']['message'] : (!empty($res['message']) ? $res['message'] : 'Failed to verify payment with gateway');
        return array('status' => false, 'is_completed' => false, 'error' => $msg, 'raw' => $response_raw);
    }

    /**
     * Get active payment gateways configured for an institution (excluding unimplemented gateways).
     */
    public function get_active_institution_gateways($institution_id) {
        $this->load->model('Institution_model');
        $inst = $this->Institution_model->get_by_id($institution_id);
        $target_inst_id = ($inst && !empty($inst->parent_id) && $inst->parent_id > 0) ? $inst->parent_id : $institution_id;

        $gateway_defs = array(
            'global_gateway' => array(
                'name'     => 'Automated Payment Gateway',
                'subtitle' => 'bKash, Nagad, Rocket, Upay, Cards & Net Banking',
                'badge'    => 'Instant Payment',
                'color'    => '#2563eb',
                'icon'     => 'fa-bolt'
            ),
            'uddoktapay' => array(
                'name'     => 'UddoktaPay Gateway',
                'subtitle' => 'Automated bKash, Nagad, Rocket & Cards',
                'badge'    => 'Automated MFS',
                'color'    => '#7c3aed',
                'icon'     => 'fa-wallet'
            ),
            'sslcommerz' => array(
                'name'     => 'SSLCommerz Gateway',
                'subtitle' => 'Cards, Mobile Banking & Internet Banking',
                'badge'    => 'Cards & MFS',
                'color'    => '#0284c7',
                'icon'     => 'fa-credit-card'
            ),
            'aamarpay' => array(
                'name'     => 'AamarPay Gateway',
                'subtitle' => 'Instant bKash, Nagad, Cards & Net Banking',
                'badge'    => 'Instant Payment',
                'color'    => '#ea580c',
                'icon'     => 'fa-shield-halved'
            )
        );

        $saved_rows = $this->db->get_where('institution_payment_gateways', array(
            'institution_id' => $target_inst_id
        ))->result();

        $saved_gateways = array();
        foreach ($saved_rows as $row) {
            $saved_gateways[$row->gateway_slug] = $row;
        }

        $active_gateways = array();

        $global_row = $saved_gateways['global_gateway'] ?? null;
        $global_is_active = (!$global_row || $global_row->status === 'active');
        $admin_gw = $this->get_gateway(1);

        if ($global_is_active && $admin_gw && $admin_gw->status === 'active') {
            $def = $gateway_defs['global_gateway'];
            $def['slug'] = 'global_gateway';
            $def['record'] = $admin_gw;
            $active_gateways['global_gateway'] = (object)$def;
        }

        foreach (array('uddoktapay', 'sslcommerz', 'aamarpay') as $slug) {
            if (isset($saved_gateways[$slug]) && $saved_gateways[$slug]->status === 'active') {
                $def = $gateway_defs[$slug];
                $def['slug'] = $slug;
                $def['record'] = $saved_gateways[$slug];
                $active_gateways[$slug] = (object)$def;
            }
        }

        return $active_gateways;
    }

    /**
     * Initiate hosted checkout redirect for a fee invoice.
     */
    public function initiate_invoice_payment($gateway_slug, $active_gateways, $invoice, $cust_name, $cust_email, $cust_phone, $callback_url, $cancel_url, $meta = array()) {
        $due_amount = floatval($invoice->due_amount);

        if ($gateway_slug === 'global_gateway') {
            $admin_gw = $this->get_gateway(1);
            $res = $this->create_checkout_session($admin_gw, $due_amount, $cust_name, $cust_email, $cust_phone, $callback_url);
            if (!empty($res['status']) && !empty($res['payment_url'])) {
                return array('status' => true, 'payment_url' => $res['payment_url']);
            }
            return array('status' => false, 'error' => !empty($res['error']) ? $res['error'] : 'Failed to connect to Automated Payment Gateway.');
        }

        if ($gateway_slug === 'uddoktapay') {
            $gw_rec = $active_gateways['uddoktapay']->record;
            $api_url = !empty($gw_rec->api_url) ? rtrim($gw_rec->api_url, '/') : 'https://pay.uddoktapay.com/api/checkout-v2';
            $payload = array(
                'full_name'    => $cust_name,
                'email'        => $cust_email,
                'amount'       => $due_amount,
                'metadata'     => array_merge(array('invoice_id' => $invoice->id), $meta),
                'redirect_url' => $callback_url,
                'cancel_url'   => $cancel_url
            );

            $ch = curl_init($api_url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                'RT-UDDOKTAPAY-API-KEY: ' . $gw_rec->api_key,
                'Content-Type: application/json'
            ));
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 15);
            $resp = curl_exec($ch);
            curl_close($ch);
            $res = json_decode((string)$resp, true);

            if (!empty($res['payment_url'])) {
                return array('status' => true, 'payment_url' => $res['payment_url']);
            }
            return array('status' => false, 'error' => 'Failed to connect to UddoktaPay: ' . ($res['message'] ?? 'Error'));
        }

        if ($gateway_slug === 'sslcommerz') {
            $gw_rec = $active_gateways['sslcommerz']->record;
            $is_sandbox = ($gw_rec->mode === 'sandbox');
            $endpoint = $is_sandbox ? 'https://sandbox.sslcommerz.com/gwprocess/v4/api.php' : 'https://securepay.sslcommerz.com/gwprocess/v4/api.php';
            $post_data = array(
                'store_id'         => $gw_rec->store_id,
                'store_passwd'     => $gw_rec->store_password,
                'total_amount'     => $due_amount,
                'currency'         => 'BDT',
                'tran_id'          => 'INV' . $invoice->id . '_' . time(),
                'success_url'      => $callback_url,
                'fail_url'         => $callback_url,
                'cancel_url'       => $cancel_url,
                'cus_name'         => $cust_name,
                'cus_email'        => $cust_email,
                'cus_phone'        => $cust_phone,
                'shipping_method'  => 'NO',
                'product_name'     => 'Student Fee: ' . $invoice->invoice_no,
                'product_category' => 'Education',
                'product_profile'  => 'general'
            );

            $ch = curl_init($endpoint);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $post_data);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 15);
            $content = curl_exec($ch);
            curl_close($ch);
            $sslcz = json_decode((string)$content, true);

            if (!empty($sslcz['GatewayPageURL'])) {
                return array('status' => true, 'payment_url' => $sslcz['GatewayPageURL']);
            }
            return array('status' => false, 'error' => 'Failed to connect to SSLCommerz.');
        }

        if ($gateway_slug === 'aamarpay') {
            $gw_rec = $active_gateways['aamarpay']->record;
            $is_sandbox = ($gw_rec->mode === 'sandbox');
            $url = $is_sandbox ? 'https://sandbox.aamarpay.com/jsonpost.php' : 'https://secure.aamarpay.com/jsonpost.php';
            $fields = array(
                'store_id'      => $gw_rec->store_id,
                'signature_key' => $gw_rec->api_key,
                'cus_name'      => $cust_name,
                'cus_email'     => $cust_email,
                'cus_phone'     => $cust_phone,
                'amount'        => $due_amount,
                'currency'      => 'BDT',
                'tran_id'       => 'INV' . $invoice->id . '_' . time(),
                'desc'          => 'Fee Payment ' . $invoice->invoice_no,
                'success_url'   => $callback_url,
                'fail_url'      => $callback_url,
                'cancel_url'    => $cancel_url,
                'type'          => 'json'
            );

            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 15);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
            $resp = curl_exec($ch);
            curl_close($ch);
            $result = json_decode((string)$resp, true);

            if (!empty($result['payment_url'])) {
                return array('status' => true, 'payment_url' => $result['payment_url']);
            }
            return array('status' => false, 'error' => 'Failed to connect to AamarPay.');
        }

        return array('status' => false, 'error' => 'Unsupported payment method.');
    }

    /**
     * Strictly verify payment callback server-to-server (prevents URL parameter forgery & replay).
     */
    public function verify_invoice_callback($gw, $invoice, $active_gateways) {
        $due_amount = floatval($invoice->due_amount);
        if (($invoice->status ?? '') === 'paid' || $due_amount <= 0) {
            return array('verified' => false, 'error' => 'This invoice is already paid.');
        }
        if (!isset($active_gateways[$gw])) {
            return array('verified' => false, 'error' => 'Selected payment gateway is not active.');
        }

        if ($gw === 'global_gateway') {
            $pp_id = trim((string)($this->input->get('pp_id') ?: ($this->input->post('pp_id') ?: ($this->input->get('transaction_ref') ?: $this->input->get('transaction_id')))));
            $admin_gw = $this->get_gateway(1);
            if ($pp_id === '' || !$admin_gw) {
                return array('verified' => false, 'error' => 'Missing payment verification reference.');
            }
            $ver = $this->verify_payment($admin_gw, $pp_id);
            if (empty($ver['is_completed'])) {
                return array('verified' => false, 'error' => 'Payment could not be verified by Pipra Pay.');
            }
            $paid_amt = floatval($ver['data']['amount'] ?? ($ver['data']['total'] ?? $due_amount));
            if ($paid_amt < ($due_amount - 0.01)) {
                return array('verified' => false, 'error' => 'Verified amount is less than invoice due.');
            }
            $trx_ref = (string)($ver['data']['transaction_id'] ?? $pp_id);
            return array('verified' => true, 'method' => 'Online Gateway (Pipra Pay)', 'trx_id' => $trx_ref, 'amount' => $due_amount);
        }

        if ($gw === 'uddoktapay') {
            $gw_rec = $active_gateways['uddoktapay']->record;
            $up_inv_id = trim((string)($this->input->get('invoice_id') ?: $this->input->post('invoice_id')));
            if ($up_inv_id === '') {
                return array('verified' => false, 'error' => 'Missing UddoktaPay invoice reference.');
            }
            $checkout_url = !empty($gw_rec->api_url) ? rtrim($gw_rec->api_url, '/') : 'https://pay.uddoktapay.com/api/checkout-v2';
            $verify_url = preg_replace('/\/checkout(?:-v2)?$/i', '/verify-payment', $checkout_url);
            if ($verify_url === $checkout_url) {
                $verify_url = rtrim(dirname($checkout_url), '/') . '/verify-payment';
            }

            $ch = curl_init($verify_url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(array('invoice_id' => $up_inv_id)));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                'RT-UDDOKTAPAY-API-KEY: ' . $gw_rec->api_key,
                'Content-Type: application/json'
            ));
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 15);
            $resp = curl_exec($ch);
            $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            $ver = json_decode((string)$resp, true);

            if ($code === 200 && is_array($ver) && strtoupper((string)($ver['status'] ?? '')) === 'COMPLETED') {
                $paid_amt = floatval($ver['amount'] ?? 0);
                if ($paid_amt > 0 && $paid_amt < ($due_amount - 0.01)) {
                    return array('verified' => false, 'error' => 'Paid amount mismatch.');
                }
                $trx_ref = (string)($ver['transaction_id'] ?? $up_inv_id);
                return array('verified' => true, 'method' => 'UddoktaPay', 'trx_id' => $trx_ref, 'amount' => $due_amount);
            }
            return array('verified' => false, 'error' => 'UddoktaPay server verification failed.');
        }

        if ($gw === 'sslcommerz') {
            $gw_rec = $active_gateways['sslcommerz']->record;
            $val_id = trim((string)($this->input->post('val_id') ?: $this->input->get('val_id')));
            if ($val_id === '') {
                return array('verified' => false, 'error' => 'Missing SSLCommerz validation ID.');
            }
            $is_sandbox = ($gw_rec->mode === 'sandbox');
            $base = $is_sandbox ? 'https://sandbox.sslcommerz.com' : 'https://securepay.sslcommerz.com';
            $val_url = $base . '/validator/api/validationserverAPI.php?val_id=' . urlencode($val_id)
                . '&store_id=' . urlencode($gw_rec->store_id)
                . '&store_passwd=' . urlencode($gw_rec->store_password)
                . '&v=1&format=json';

            $ch = curl_init($val_url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 15);
            $resp = curl_exec($ch);
            $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            $ver = json_decode((string)$resp, true);

            $status = strtoupper((string)($ver['status'] ?? ''));
            if ($code === 200 && is_array($ver) && in_array($status, array('VALID', 'VALIDATED'), TRUE)) {
                $paid_amt = floatval($ver['amount'] ?? 0);
                if ($paid_amt < ($due_amount - 0.01)) {
                    return array('verified' => false, 'error' => 'SSLCommerz amount mismatch.');
                }
                $trx_ref = (string)($ver['tran_id'] ?? $val_id);
                return array('verified' => true, 'method' => 'SSLCommerz', 'trx_id' => $trx_ref, 'amount' => $due_amount);
            }
            return array('verified' => false, 'error' => 'SSLCommerz validation failed.');
        }

        if ($gw === 'aamarpay') {
            $gw_rec = $active_gateways['aamarpay']->record;
            $mer_txnid = trim((string)($this->input->post('mer_txnid') ?: $this->input->get('mer_txnid')));
            if ($mer_txnid === '') {
                return array('verified' => false, 'error' => 'Missing AamarPay transaction ID.');
            }
            $is_sandbox = ($gw_rec->mode === 'sandbox');
            $base = $is_sandbox ? 'https://sandbox.aamarpay.com' : 'https://secure.aamarpay.com';
            $check_url = $base . '/api/v1/trxcheck/request.php?request_id=' . urlencode($mer_txnid)
                . '&store_id=' . urlencode($gw_rec->store_id)
                . '&signature_key=' . urlencode($gw_rec->api_key)
                . '&type=json';

            $ch = curl_init($check_url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 15);
            $resp = curl_exec($ch);
            $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            $ver = json_decode((string)$resp, true);

            if ($code === 200 && is_array($ver) && strtolower((string)($ver['pay_status'] ?? '')) === 'successful') {
                $paid_amt = floatval($ver['amount'] ?? 0);
                if ($paid_amt < ($due_amount - 0.01)) {
                    return array('verified' => false, 'error' => 'AamarPay amount mismatch.');
                }
                return array('verified' => true, 'method' => 'AamarPay', 'trx_id' => $mer_txnid, 'amount' => $due_amount);
            }
            return array('verified' => false, 'error' => 'AamarPay verification failed.');
        }

        return array('verified' => false, 'error' => 'Unsupported gateway.');
    }

    /**
     * Atomically mark an invoice as paid and prevent duplicate replay.
     */
    public function mark_invoice_as_paid($inv, $amount, $method_name, $trx_id) {
        $trx_id = trim((string)$trx_id);
        $inst_id = intval($inv->institution_id);
        if ($trx_id !== '') {
            $dup_inv = $this->db->where('institution_id', $inst_id)
                                ->like('remarks', 'Trx ID: ' . $trx_id)
                                ->count_all_results('fees_invoices');
            if ($dup_inv > 0) {
                return false;
            }
            $dup_tx = $this->db->where('institution_id', $inst_id)
                               ->group_start()
                                   ->where('reference', $trx_id)
                                   ->or_like('description', $trx_id)
                               ->group_end()
                               ->count_all_results('office_transactions');
            if ($dup_tx > 0) {
                return false;
            }
        }

        $this->db->trans_start();
        $fresh_inv = $this->db->where('id', $inv->id)->where('institution_id', $inst_id)->get('fees_invoices')->row();
        if (!$fresh_inv || ($fresh_inv->status ?? '') === 'paid' || floatval($fresh_inv->due_amount) <= 0) {
            $this->db->trans_complete();
            return false;
        }

        $amount = floatval($amount);
        $total_payable = floatval($fresh_inv->amount) + floatval($fresh_inv->fine) - floatval($fresh_inv->discount);
        $old_paid = floatval($fresh_inv->paid_amount);
        $new_paid = min($total_payable, $old_paid + $amount);
        $new_due = max(0, $total_payable - $new_paid);
        $new_status = ($new_due <= 0) ? 'paid' : 'partially_paid';

        $this->db->where('id', $fresh_inv->id)->where('institution_id', $inst_id)->update('fees_invoices', array(
            'paid_amount'    => $new_paid,
            'due_amount'     => $new_due,
            'payment_date'   => date('Y-m-d'),
            'payment_method' => $method_name,
            'status'         => $new_status,
            'remarks'        => trim(($fresh_inv->remarks ?? '') . ' | Auto Paid via ' . $method_name . '. Trx ID: ' . $trx_id),
            'updated_at'     => date('Y-m-d H:i:s')
        ));

        // Sync with office_transactions using canonical FEE-{id} reference and update account balance
        if ($new_paid > 0 && $this->db->table_exists('office_transactions') && $this->db->table_exists('office_accounts') && $this->db->table_exists('office_voucher_heads')) {
            $ref_key = 'FEE-' . intval($fresh_inv->id);
            $existing_tx = $this->db->where('institution_id', $inst_id)->where('reference', $ref_key)->get('office_transactions')->row();
            $desc = 'Online fee payment for Invoice #' . $fresh_inv->invoice_no . ($trx_id !== '' ? ' (Trx ID: ' . $trx_id . ')' : '');
            if ($existing_tx) {
                $delta = $new_paid - floatval($existing_tx->amount ?? 0);
                if (abs($delta) > 0.0001 && !empty($existing_tx->account_id)) {
                    $this->db->set('current_balance', 'current_balance + (' . floatval($delta) . ')', FALSE);
                    $this->db->where('id', intval($existing_tx->account_id))->where('institution_id', $inst_id)->update('office_accounts');
                }
                $this->db->where('id', intval($existing_tx->id))->where('institution_id', $inst_id)->update('office_transactions', array(
                    'amount'      => $new_paid,
                    'date'        => date('Y-m-d'),
                    'pay_via'     => $method_name,
                    'description' => $desc
                ));
            } else {
                $acct = $this->db->where('institution_id', $inst_id)->where('status', 'active')->order_by('id', 'ASC')->get('office_accounts')->row();
                if ($acct) {
                    $head = $this->db->where('institution_id', $inst_id)->where('type', 'deposit')->where('name', 'Student Fees')->get('office_voucher_heads')->row();
                    if (!$head) {
                        $this->db->insert('office_voucher_heads', array(
                            'institution_id' => $inst_id,
                            'name'           => 'Student Fees',
                            'type'           => 'deposit',
                            'description'    => 'Auto-created for module sync',
                            'status'         => 'active'
                        ));
                        $head_id = $this->db->insert_id();
                    } else {
                        $head_id = intval($head->id);
                    }
                    $this->db->insert('office_transactions', array(
                        'institution_id'   => $inst_id,
                        'transaction_type' => 'deposit',
                        'voucher_no'       => 'DEP-' . date('Ymd') . '-' . random_int(100, 999),
                        'account_id'       => intval($acct->id),
                        'voucher_head_id'  => $head_id,
                        'amount'           => $new_paid,
                        'date'             => date('Y-m-d'),
                        'pay_via'          => $method_name,
                        'reference'        => $ref_key,
                        'description'      => $desc,
                        'created_by'       => 'Online Gateway',
                        'created_at'       => date('Y-m-d H:i:s')
                    ));
                    $this->db->set('current_balance', 'current_balance + ' . floatval($new_paid), FALSE);
                    $this->db->where('id', intval($acct->id))->where('institution_id', $inst_id)->update('office_accounts');
                }
            }
        }

        $this->db->trans_complete();
        return $this->db->trans_status();
    }
}

