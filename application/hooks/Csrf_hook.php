<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Automatically injects CodeIgniter CSRF hidden input into POST HTML forms
 * when csrf_protection is enabled, without altering AJAX/JSON responses.
 */
function inject_csrf_tokens() {
    $CI =& get_instance();
    if (!isset($CI) || !is_object($CI) || !isset($CI->output)) {
        return;
    }

    $output = $CI->output->get_output();
    if (!is_string($output) || $output === '') {
        $CI->output->_display($output);
        return;
    }

    $content_type = method_exists($CI->output, 'get_content_type') ? (string)$CI->output->get_content_type() : 'text/html';
    $is_html = (stripos($content_type, 'html') !== false || $content_type === '');

    if ($is_html && $CI->config->item('csrf_protection') === TRUE && isset($CI->security) && stripos($output, '<form') !== false) {
        $token_name = $CI->security->get_csrf_token_name();
        $token_hash = $CI->security->get_csrf_hash();
        $hidden_input = '<input type="hidden" name="' . htmlspecialchars($token_name, ENT_QUOTES, 'UTF-8') . '" value="' . htmlspecialchars($token_hash, ENT_QUOTES, 'UTF-8') . '" />';

        $output = preg_replace_callback(
            '/(<form\b[^>]*\bmethod\s*=\s*["\']?post["\']?[^>]*>)(?![\s\S]{0,250}name\s*=\s*["\']' . preg_quote($token_name, '/') . '["\'])/i',
            function ($matches) use ($hidden_input) {
                return $matches[1] . "\n" . $hidden_input;
            },
            $output
        );
    }

    $CI->output->_display($output);
}
