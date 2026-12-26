<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('app_hmac_secret')) {
    /**
     * Return application HMAC signing secret from environment or config.
     */
    function app_hmac_secret() {
        $ci =& get_instance();
        $env_key = isset($_ENV['ENCRYPTION_KEY']) ? trim((string)$_ENV['ENCRYPTION_KEY']) : '';
        if ($env_key !== '') {
            return $env_key;
        }
        $cfg_key = $ci->config->item('encryption_key');
        return !empty($cfg_key) ? (string)$cfg_key : hash('sha256', FCPATH . 'app_fallback_key');
    }
}

if (!function_exists('app_sign_value')) {
    /**
     * Generate HMAC-SHA256 signature for a string payload.
     */
    function app_sign_value($payload) {
        return hash_hmac('sha256', (string)$payload, app_hmac_secret());
    }
}

if (!function_exists('app_verify_signed_value')) {
    /**
     * Verify HMAC-SHA256 signature using constant-time comparison.
     */
    function app_verify_signed_value($payload, $signature) {
        if (!is_string($signature) || $signature === '') {
            return FALSE;
        }
        $expected = app_sign_value($payload);
        return hash_equals($expected, $signature);
    }
}

if (!function_exists('app_set_secure_cookie')) {
    /**
     * Set an HttpOnly cookie with safe defaults.
     */
    function app_set_secure_cookie($name, $value, $expire = 31536000) {
        $ci =& get_instance();
        $ci->load->helper('cookie');
        $is_secure = (function_exists('is_https') && is_https());
        set_cookie(array(
            'name'     => $name,
            'value'    => $value,
            'expire'   => $expire,
            'path'     => '/',
            'secure'   => $is_secure,
            'httponly' => TRUE,
            'samesite' => 'Lax'
        ));
    }
}

if (!function_exists('app_is_safe_external_url')) {
    /**
     * Validate external URL against SSRF (allow only public HTTP/HTTPS hosts).
     */
    function app_is_safe_external_url($url) {
        $url = trim((string)$url);
        if ($url === '' || !filter_var($url, FILTER_VALIDATE_URL)) {
            return FALSE;
        }

        $parts = parse_url($url);
        $scheme = strtolower($parts['scheme'] ?? '');
        $host = strtolower($parts['host'] ?? '');
        if (!in_array($scheme, array('http', 'https'), TRUE) || $host === '') {
            return FALSE;
        }
        if ($host === 'localhost' || substr($host, -6) === '.local') {
            return FALSE;
        }

        if (filter_var($host, FILTER_VALIDATE_IP)) {
            return (bool)filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE);
        }

        $ips = @gethostbynamel($host);
        if (empty($ips) || !is_array($ips)) {
            return FALSE;
        }
        foreach ($ips as $ip) {
            if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                return FALSE;
            }
        }
        return TRUE;
    }
}

if (!function_exists('app_safe_redirect_url')) {
    /**
     * Restrict redirect destinations to internal paths or same-origin URLs.
     */
    function app_safe_redirect_url($url, $fallback) {
        $url = trim((string)$url);
        if ($url === '' || preg_match('/[\r\n]/', $url)) {
            return $fallback;
        }

        // Allow relative internal paths (not protocol-relative //evil.com)
        if (strpos($url, '/') === 0 && strpos($url, '//') !== 0) {
            return $url;
        }

        $parts = parse_url($url);
        if ($parts === FALSE || empty($parts['host'])) {
            return (!preg_match('/^[a-zA-Z][a-zA-Z0-9+\-.]*:/', $url)) ? $url : $fallback;
        }

        $scheme = strtolower($parts['scheme'] ?? '');
        if (!in_array($scheme, array('http', 'https'), TRUE)) {
            return $fallback;
        }

        $allowed_host = strtolower((string)parse_url(base_url(), PHP_URL_HOST));
        $target_host  = strtolower((string)$parts['host']);
        if ($allowed_host !== '' && $target_host === $allowed_host) {
            return $url;
        }

        return $fallback;
    }
}

if (!function_exists('app_verify_password_compat')) {
    /**
     * Verify password against bcrypt/argon hash or legacy plaintext (constant-time).
     * Returns ['valid' => bool, 'needs_rehash' => bool].
     */
    function app_verify_password_compat($plain, $stored) {
        $plain  = (string)$plain;
        $stored = (string)$stored;
        if ($plain === '' || $stored === '') {
            return array('valid' => FALSE, 'needs_rehash' => FALSE);
        }

        $info = password_get_info($stored);
        if (!empty($info['algo'])) {
            $ok = password_verify($plain, $stored);
            return array('valid' => $ok, 'needs_rehash' => ($ok && password_needs_rehash($stored, PASSWORD_DEFAULT)));
        }

        // Legacy plaintext comparison using constant-time hash_equals
        $ok = hash_equals($stored, $plain);
        return array('valid' => $ok, 'needs_rehash' => $ok);
    }
}
