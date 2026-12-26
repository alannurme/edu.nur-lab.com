<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sms_nurlab {

    private $ci;
    private $server = "https://sms.nur-lab.com";
    private $api_key = "";
    private $device_id = 0;
    private $is_high_priority = 1;
    private $gateway_name = "NUR-LAB SMS Gateway Server Configuration";
    private $param_key = "key";
    private $param_number = "number";
    private $param_message = "message";
    private $param_sender_id = "sender_id";
    private $sender_id = "";
    private $status = "active";

    public function __construct($config = array()) {
        $this->ci =& get_instance();
        $this->api_key = isset($_ENV['SMS_NURLAB_API_KEY']) ? (string)$_ENV['SMS_NURLAB_API_KEY'] : '';
        $this->_load_gateway_settings();

        if (!empty($config['api_key'])) {
            $this->api_key = $config['api_key'];
        }
        if (!empty($config['server'])) {
            $this->server = $config['server'];
        }
    }

    /**
     * Load dynamic active SMS Gateway configuration from database (sms_gateways table)
     */
    private function _load_gateway_settings() {
        if (!isset($this->ci->db)) {
            return;
        }

        // Try getting active nurlab or default active gateway
        $gw = $this->ci->db->get_where('sms_gateways', array('status' => 'active'))->row();
        if (!$gw) {
            $gw = $this->ci->db->order_by('id', 'DESC')->get('sms_gateways')->row();
        }

        if ($gw) {
            if (!empty($gw->server_url)) {
                $this->server = rtrim($gw->server_url, '/');
            }
            if (!empty($gw->api_key)) {
                $this->api_key = $gw->api_key;
            }
            if (isset($gw->device_id)) {
                $this->device_id = $gw->device_id;
            }
            if (isset($gw->is_high_priority)) {
                $this->is_high_priority = (int)$gw->is_high_priority;
            }
            if (!empty($gw->name)) {
                $this->gateway_name = $gw->name;
            }
            if (!empty($gw->param_key)) {
                $this->param_key = $gw->param_key;
            }
            if (!empty($gw->param_number)) {
                $this->param_number = $gw->param_number;
            }
            if (!empty($gw->param_message)) {
                $this->param_message = $gw->param_message;
            }
            if (!empty($gw->param_sender_id)) {
                $this->param_sender_id = $gw->param_sender_id;
            }
            if (!empty($gw->sender_id)) {
                $this->sender_id = $gw->sender_id;
            }
            if (!empty($gw->status)) {
                $this->status = $gw->status;
            }
        }
    }

    /**
     * Send single SMS message using configured SMS Gateway API & automatically record in admin sms_history
     *
     * @param string $number Phone number
     * @param string $message Message text
     * @param int|string|null $device Specific SIM slot or device
     * @param string|null $schedule Scheduled time
     * @param bool $isMMS Is MMS
     * @param mixed $attachments Attachments
     * @param bool|null $prioritize Priority flag
     * @param bool $log_history Whether to record to admin sms_history table (default true)
     * @return array
     */
    public function sendSingleMessage($number, $message, $device = null, $schedule = null, $isMMS = false, $attachments = null, $prioritize = null, $log_history = true) {
        if ($this->status !== 'active') {
            throw new Exception('SMS Gateway is currently inactive.');
        }

        $dev = ($device !== null) ? $device : $this->device_id;
        $prio = ($prioritize !== null) ? ($prioritize ? 1 : 0) : $this->is_high_priority;

        $url = rtrim($this->server, '/') . "/services/send.php";
        $postData = array(
            $this->param_number   => $number,
            $this->param_message  => $message,
            'schedule'            => $schedule,
            $this->param_key      => $this->api_key,
            'devices'             => $dev,
            'type'                => $isMMS ? "mms" : "sms",
            'attachments'         => $attachments,
            'prioritize'          => $prio
        );

        if (!empty($this->sender_id)) {
            $postData[$this->param_sender_id] = $this->sender_id;
        }

        $response_code = 'SUCCESS_200';

        try {
            $res = $this->sendRequest($url, $postData);
            $msg_item = (is_array($res) && isset($res["messages"][0])) ? $res["messages"][0] : $res;
            if (is_array($msg_item)) {
                if (isset($msg_item['ID'])) {
                    $response_code = 'MSG_ID_' . $msg_item['ID'];
                } elseif (isset($msg_item['id'])) {
                    $response_code = 'MSG_ID_' . $msg_item['id'];
                } elseif (isset($msg_item['status'])) {
                    $response_code = 'STATUS_' . strtoupper((string)$msg_item['status']);
                }
            }

            if ($log_history) {
                $this->_record_history($number, $message, $this->gateway_name, $response_code, 'delivered');
            }

            return $msg_item;
        } catch (Exception $e) {
            $response_code = 'ERR: ' . substr((string)$e->getMessage(), 0, 45);

            if ($log_history) {
                $this->_record_history($number, $message, $this->gateway_name, $response_code, 'failed');
            }

            throw $e;
        }
    }

    /**
     * Record SMS log into admin sms_history table
     */
    private function _record_history($phone_number, $message, $gateway_name, $response_code, $status) {
        if (!isset($this->ci->db) || !$this->ci->db->table_exists('sms_history')) {
            return;
        }

        $prev_debug = $this->ci->db->db_debug;
        $this->ci->db->db_debug = FALSE;
        $this->ci->db->insert('sms_history', array(
            'phone_number'  => $phone_number,
            'message'       => $message,
            'gateway_name'  => $gateway_name ?: 'SMS Nur-Lab Official',
            'response_code' => $response_code ?: 'SUCCESS_200',
            'status'        => $status ?: 'delivered',
            'sent_at'       => date('Y-m-d H:i:s')
        ));
        $this->ci->db->db_debug = $prev_debug;
    }

    /**
     * Send bulk SMS messages
     */
    public function sendMessages($messages, $option = 0, $devices = array(), $schedule = null, $useRandomDevice = false) {
        if ($this->status !== 'active') {
            throw new Exception('SMS Gateway is currently inactive.');
        }

        $url = rtrim($this->server, '/') . "/services/send.php";
        $postData = array(
            'messages'        => json_encode($messages),
            'schedule'        => $schedule,
            $this->param_key  => $this->api_key,
            'devices'         => !empty($devices) ? json_encode($devices) : $this->device_id,
            'option'          => $option,
            'useRandomDevice' => $useRandomDevice
        );

        try {
            $res = $this->sendRequest($url, $postData);
            $res_messages = (is_array($res) && isset($res["messages"])) ? $res["messages"] : $res;

            if (is_array($messages)) {
                foreach ($messages as $m) {
                    $phone = $m['number'] ?? ($m['phone'] ?? '');
                    $text  = $m['message'] ?? '';
                    if (!empty($phone)) {
                        $this->_record_history($phone, $text, $this->gateway_name, 'BATCH_OK', 'delivered');
                    }
                }
            }

            return $res_messages;
        } catch (Exception $e) {
            if (is_array($messages)) {
                foreach ($messages as $m) {
                    $phone = $m['number'] ?? ($m['phone'] ?? '');
                    $text  = $m['message'] ?? '';
                    if (!empty($phone)) {
                        $this->_record_history($phone, $text, $this->gateway_name, 'ERR: ' . substr((string)$e->getMessage(), 0, 45), 'failed');
                    }
                }
            }
            throw $e;
        }
    }

    /**
     * Get remaining message credits
     */
    public function getBalance() {
        if ($this->status !== 'active') {
            throw new Exception('SMS Gateway is currently inactive.');
        }
        $url = rtrim($this->server, '/') . "/services/send.php";
        $postData = array(
            $this->param_key => $this->api_key
        );
        $res = $this->sendRequest($url, $postData);
        $credits = (is_array($res) && isset($res["credits"])) ? $res["credits"] : null;
        return is_null($credits) ? "Unlimited" : $credits;
    }

    /**
     * Execute HTTP POST cURL request
     */
    private function sendRequest($url, $postData) {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
        curl_setopt($ch, CURLOPT_TIMEOUT, 15);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        if (curl_errno($ch)) {
            $error_msg = curl_error($ch);
            curl_close($ch);
            throw new Exception("cURL Error: " . $error_msg);
        }
        curl_close($ch);

        if ($httpCode == 200) {
            $json = json_decode((string)$response, true);
            if (!is_array($json)) {
                if (empty($response)) {
                    throw new Exception("Missing data in request from SMS Gateway.");
                } else {
                    throw new Exception((string)$response);
                }
            }
            if (!empty($json["success"])) {
                return isset($json["data"]) ? $json["data"] : $json;
            }
            $err = (isset($json["error"]) && is_array($json["error"]) && isset($json["error"]["message"]))
                ? $json["error"]["message"]
                : (!empty($json["message"]) ? $json["message"] : "Unknown SMS gateway error.");
            throw new Exception((string)$err);
        } else {
            throw new Exception("HTTP Error Code : {$httpCode}");
        }
    }
}
