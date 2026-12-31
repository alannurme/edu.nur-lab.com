<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Visitor Tracking & IP Ban Library (ported from nur-lab.com for CodeIgniter 3)
 */
class Visitor_tracker {

    protected $CI;
    protected static $tables_ready = false;

    public function __construct() {
        $this->CI =& get_instance();
    }

    public function ensure_tables() {
        if (self::$tables_ready) {
            return;
        }
        $db = $this->CI->db;

        $db->query("CREATE TABLE IF NOT EXISTS visitor_logs (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            ip_address VARCHAR(45) NOT NULL,
            user_agent TEXT NULL,
            browser VARCHAR(80) NOT NULL DEFAULT 'Unknown',
            os VARCHAR(80) NOT NULL DEFAULT 'Unknown',
            device_type VARCHAR(30) NOT NULL DEFAULT 'Desktop',
            referrer VARCHAR(500) NULL,
            page_url VARCHAR(500) NOT NULL,
            request_path VARCHAR(500) NOT NULL,
            method VARCHAR(10) NOT NULL DEFAULT 'GET',
            session_key VARCHAR(64) NULL,
            is_bot TINYINT(1) NOT NULL DEFAULT 0,
            status_code SMALLINT NOT NULL DEFAULT 200,
            country_code VARCHAR(10) NULL DEFAULT NULL,
            country_name VARCHAR(100) NULL DEFAULT NULL,
            visited_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY idx_vl_ip (ip_address),
            KEY idx_vl_visited (visited_at),
            KEY idx_vl_bot (is_bot)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        $db->query("CREATE TABLE IF NOT EXISTS visitor_ips (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            ip_address VARCHAR(45) NOT NULL,
            total_visits INT UNSIGNED NOT NULL DEFAULT 0,
            first_seen DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            last_seen DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            last_page VARCHAR(500) NULL,
            last_referrer VARCHAR(500) NULL,
            last_user_agent TEXT NULL,
            browser VARCHAR(80) NOT NULL DEFAULT 'Unknown',
            os VARCHAR(80) NOT NULL DEFAULT 'Unknown',
            device_type VARCHAR(30) NOT NULL DEFAULT 'Desktop',
            is_bot TINYINT(1) NOT NULL DEFAULT 0,
            country_code VARCHAR(10) NULL DEFAULT NULL,
            country_name VARCHAR(100) NULL DEFAULT NULL,
            PRIMARY KEY (id),
            UNIQUE KEY uniq_vi_ip (ip_address),
            KEY idx_vi_last_seen (last_seen),
            KEY idx_vi_visits (total_visits)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        // Self-heal country columns on older installs
        foreach (array('visitor_logs', 'visitor_ips') as $tbl) {
            $chk = $db->query("SHOW COLUMNS FROM `$tbl` LIKE 'country_code'")->row();
            if (!$chk) {
                $db->query("ALTER TABLE `$tbl` ADD COLUMN country_code VARCHAR(10) NULL DEFAULT NULL, ADD COLUMN country_name VARCHAR(100) NULL DEFAULT NULL");
            }
        }

        $db->query("CREATE TABLE IF NOT EXISTS banned_ips (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT,
            ip_address VARCHAR(45) NOT NULL,
            reason VARCHAR(500) NULL,
            banned_by VARCHAR(150) NULL,
            banned_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            expires_at DATETIME NULL,
            is_active TINYINT(1) NOT NULL DEFAULT 1,
            unbanned_at DATETIME NULL,
            unbanned_by VARCHAR(150) NULL,
            blocked_attempts INT UNSIGNED NOT NULL DEFAULT 0,
            last_blocked_at DATETIME NULL,
            last_blocked_page VARCHAR(500) NULL,
            PRIMARY KEY (id),
            UNIQUE KEY uniq_bi_ip (ip_address),
            KEY idx_bi_active (is_active, expires_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        self::$tables_ready = true;
    }

    public function client_ip() {
        $ip = isset($_SERVER['REMOTE_ADDR']) ? (string)$_SERVER['REMOTE_ADDR'] : '';
        if (stripos($ip, '::ffff:') === 0) {
            $v4 = substr($ip, 7);
            if (filter_var($v4, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
                $ip = $v4;
            }
        }
        if (strpos($ip, ',') !== false) {
            $parts = explode(',', $ip);
            $ip = trim($parts[0]);
        }
        return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : '0.0.0.0';
    }

    public function parse_user_agent($ua) {
        $ua = trim((string)$ua);
        $botPattern = '/bot|crawl|spider|slurp|bingpreview|facebookexternalhit|mediapartners|adsbot|googlebot|bingbot|yandex|baiduspider|duckduckbot|semrush|ahrefs|mj12|dotbot|petalbot|applebot|gptbot|claudebot|ccbot|headlesschrome|phantomjs|curl\/|wget\/|python-requests|go-http-client|libwww-perl|postmanruntime|insomnia|uptime|pingdom|statuscake|monitor|scrapy|httpclient|okhttp|axios|node-fetch/i';
        $isBot = preg_match($botPattern, $ua) ? 1 : 0;

        if ($ua === '') {
            $browser = 'Unknown';
        } elseif (preg_match('/Edg(?:e|A|iOS)?\//i', $ua)) {
            $browser = 'Microsoft Edge';
        } elseif (preg_match('/OPR\/|Opera/i', $ua)) {
            $browser = 'Opera';
        } elseif (preg_match('/Chrome\//i', $ua)) {
            $browser = 'Chrome';
        } elseif (preg_match('/Firefox\//i', $ua)) {
            $browser = 'Firefox';
        } elseif (preg_match('/Safari\//i', $ua)) {
            $browser = 'Safari';
        } elseif (preg_match('/MSIE |Trident\//i', $ua)) {
            $browser = 'Internet Explorer';
        } else {
            $browser = 'Unknown';
        }

        if ($ua === '') {
            $os = 'Unknown';
        } elseif (preg_match('/Windows NT/i', $ua)) {
            $os = 'Windows';
        } elseif (preg_match('/Android/i', $ua)) {
            $os = 'Android';
        } elseif (preg_match('/iPhone|iPad|iPod/i', $ua)) {
            $os = 'iOS';
        } elseif (preg_match('/Mac OS X|Macintosh/i', $ua)) {
            $os = 'macOS';
        } elseif (preg_match('/CrOS/i', $ua)) {
            $os = 'ChromeOS';
        } elseif (preg_match('/Linux/i', $ua)) {
            $os = 'Linux';
        } else {
            $os = 'Unknown';
        }

        if ($isBot === 1) {
            $device = 'Bot';
        } elseif (preg_match('/iPad|Tablet|PlayBook|Silk/i', $ua)) {
            $device = 'Tablet';
        } elseif (preg_match('/Mobile|iPhone|iPod|Android.*Mobile|Windows Phone|BlackBerry|Opera Mini/i', $ua)) {
            $device = 'Mobile';
        } else {
            $device = 'Desktop';
        }

        return array(
            'browser'     => $browser,
            'os'          => $os,
            'device_type' => $device,
            'is_bot'      => $isBot
        );
    }

    public function handle_request() {
        try {
            $this->ensure_tables();

            $uri = isset($_SERVER['REQUEST_URI']) ? (string)$_SERVER['REQUEST_URI'] : '/';
            $path = (string)(parse_url($uri, PHP_URL_PATH) ?: '/');
            $lower = strtolower($path);

            if (preg_match('#\.(css|js|png|jpe?g|gif|webp|svg|ico|woff2?|ttf|map)$#i', $lower)) {
                return;
            }
            if (strpos($lower, '/admin') !== false || strpos($lower, 'favicon') !== false || strpos($lower, 'robots.txt') !== false || strpos($lower, 'sitemap.xml') !== false) {
                return;
            }

            $ip = $this->client_ip();
            $db = $this->CI->db;

            // Enforce IP ban
            $ban = $db->where('ip_address', $ip)
                ->where('is_active', 1)
                ->group_start()
                    ->where('expires_at IS NULL', null, false)
                    ->or_where('expires_at >', date('Y-m-d H:i:s'))
                ->group_end()
                ->get('banned_ips')
                ->row();

            if ($ban) {
                $db->set('blocked_attempts', 'blocked_attempts + 1', false)
                    ->set('last_blocked_at', date('Y-m-d H:i:s'))
                    ->set('last_blocked_page', substr($path, 0, 500))
                    ->where('id', $ban->id)
                    ->update('banned_ips');

                show_error('Your IP address has been restricted from accessing this site.', 403, 'Access Denied');
                exit;
            }

            $ua = isset($_SERVER['HTTP_USER_AGENT']) ? (string)$_SERVER['HTTP_USER_AGENT'] : '';
            $parsed = $this->parse_user_agent($ua);
            $referrer = isset($_SERVER['HTTP_REFERER']) ? substr((string)$_SERVER['HTTP_REFERER'], 0, 500) : null;
            $method = isset($_SERVER['REQUEST_METHOD']) ? substr(strtoupper((string)$_SERVER['REQUEST_METHOD']), 0, 10) : 'GET';

            $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
                || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443)
                || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');
            $host = isset($_SERVER['HTTP_HOST']) ? (string)$_SERVER['HTTP_HOST'] : 'localhost';
            $full_url = substr(($https ? 'https://' : 'http://') . $host . $uri, 0, 500);
            $now = date('Y-m-d H:i:s');
            $sess_id = isset($this->CI->session) && method_exists($this->CI->session, 'userdata')
                ? substr((string)session_id(), 0, 64)
                : null;

        $country_code = strtoupper(trim((string)($_SERVER['HTTP_CF_IPCOUNTRY'] ?? $_SERVER['GEOIP_COUNTRY_CODE'] ?? '')));
            if ($country_code === '' || strlen($country_code) > 8) {
                $country_code = 'UNKNOWN';
            }
            $country_name = $country_code === 'BD' ? 'Bangladesh' : ($country_code === 'UNKNOWN' ? 'Unknown' : $country_code);

            $db->insert('visitor_logs', array(
                'ip_address'   => $ip,
                'user_agent'   => $ua,
                'browser'      => $parsed['browser'],
                'os'           => $parsed['os'],
                'device_type'  => $parsed['device_type'],
                'referrer'     => $referrer,
                'page_url'     => $full_url,
                'request_path' => substr($path, 0, 500),
                'method'       => $method,
                'session_key'  => $sess_id,
                'is_bot'       => $parsed['is_bot'],
                'status_code'  => 200,
                'country_code' => $country_code,
                'country_name' => $country_name,
                'visited_at'   => $now
            ));

            $existing = $db->get_where('visitor_ips', array('ip_address' => $ip))->row();
            if ($existing) {
                $db->set('total_visits', 'total_visits + 1', false)
                    ->set('last_seen', $now)
                    ->set('last_page', substr($path, 0, 500))
                    ->set('last_referrer', $referrer)
                    ->set('last_user_agent', $ua)
                    ->set('browser', $parsed['browser'])
                    ->set('os', $parsed['os'])
                    ->set('device_type', $parsed['device_type'])
                    ->set('is_bot', $parsed['is_bot'])
                    ->where('id', $existing->id)
                    ->update('visitor_ips');
            } else {
                $db->insert('visitor_ips', array(
                    'ip_address'      => $ip,
                    'total_visits'    => 1,
                    'first_seen'      => $now,
                    'last_seen'       => $now,
                    'last_page'       => substr($path, 0, 500),
                    'last_referrer'   => $referrer,
                    'last_user_agent' => $ua,
                    'browser'         => $parsed['browser'],
                    'os'              => $parsed['os'],
                    'device_type'     => $parsed['device_type'],
                    'is_bot'          => $parsed['is_bot']
                ));
            }
        } catch (Throwable $e) {
            // Never break frontend rendering if logging fails
        }
    }
}
