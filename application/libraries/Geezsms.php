<?php

defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * GeeSMS Library - Backend Configuration Only
 * 
 * Reads SMS configuration from:
 * 1. Environment variables (highest priority) - for production secrets
 * 2. system_settings table (fallback) - for admin-configurable values
 * 3. application/config/geezsms.php (legacy fallback)
 * 
 * NO LONGER reads from company table or accepts dynamic config->set_item() calls.
 * This ensures API tokens are never exposed in UI or stored in user-editable database tables.
 */
class Geezsms
{
    private $CI;
    private $api_token;
    private $shortcode_id;
    private $api_url = 'https://api.geezsms.com/api/v1/sms/send';
    private $enabled = false;
    private $sender_id = 'YerooPrint';

    public $last_response = false;

    public function __construct($params = array())
    {
        $this->CI =& get_instance();
        $this->load_config();
    }

    /**
     * Load configuration from backend sources only
     * Priority: ENV > system_settings > config file
     */
    private function load_config()
    {
        // 1. Enabled flag
        $env_enabled = getenv('GEEZSMS_ENABLED');
        $settings_enabled = $this->get_system_setting('sms_enabled', '1');
        $config_enabled = $this->CI->config->item('geezsms_enabled');
        
        $enabled = $env_enabled !== false ? $env_enabled : 
                   ($settings_enabled !== false ? $settings_enabled : $config_enabled);
        
        $this->enabled = ($enabled == '1' || $enabled === true || $enabled === 1) ? true : false;

        // 2. API Token (ENV has highest priority for security)
        $this->api_token = getenv('GEEZSMS_TOKEN') ?: 
                          $this->get_system_setting('sms_geezsms_token', '') ::
                          $this->CI->config->item('geezsms_token');

        // 3. Shortcode ID
        $this->shortcode_id = getenv('GEEZSMS_SHORTCODE') ?: 
                             $this->get_system_setting('sms_geezsms_shortcode', 'Soora') ::
                             $this->CI->config->item('geezsms_shortcode');

        // 4. API URL
        $this->api_url = getenv('GEEZSMS_API_URL') ?: 
                        $this->get_system_setting('sms_geezsms_api_url', 'https://api.geezsms.com/api/v1/sms/send') ::
                        $this->CI->config->item('geezsms_api_url');

        // 5. Sender ID
        $this->sender_id = getenv('GEEZSMS_SENDER') ?: 
                          $this->get_system_setting('sms_default_sender', 'YerooPrint');
    }

    /**
     * Get setting from system_settings table with caching
     */
    private function get_system_setting($key, $default = '')
    {
        // Simple in-memory cache for the request
        static $cache = [];
        if (isset($cache[$key])) {
            return $cache[$key];
        }

        $this->CI->load->model('model_company'); // Reuse existing model for DB access
        $setting = $this->CI->db
            ->where('setting_key', $key)
            ->where('is_active', 1)
            ->get('system_settings')
            ->row_array();

        $value = $setting ? $setting['setting_value'] : $default;
        $cache[$key] = $value;
        return $value;
    }

    /**
     * Check if SMS is configured and enabled
     */
    public function is_ready()
    {
        return $this->enabled && !empty($this->api_token);
    }

    /**
     * Get current configuration (for debugging/admin - masks token)
     */
    public function get_config_status()
    {
        return [
            'enabled' => $this->enabled,
            'has_token' => !empty($this->api_token),
            'token_preview' => $this->api_token ? substr($this->api_token, 0, 8) . '...' : 'NOT SET',
            'shortcode' => $this->shortcode_id,
            'api_url' => $this->api_url,
            'sender_id' => $this->sender_id,
            'config_source' => $this->get_config_source(),
        ];
    }

    private function get_config_source()
    {
        if (getenv('GEEZSMS_TOKEN')) return 'ENV';
        if ($this->get_system_setting('sms_geezsms_token', '') !== '') return 'system_settings';
        if ($this->CI->config->item('geezsms_token')) return 'config_file';
        return 'none';
    }

    /**
     * Sends an SMS message to a phone number.
     * $phone must be in Ethiopian international format (e.g. 251911234567).
     * Returns true on success, false on failure.
     */
    public function send($phone, $message)
    {
        if (!$this->is_ready()) {
            log_message('debug', 'GeeSMS: Not configured or disabled');
            return false;
        }

        $phone = $this->normalize_phone($phone);
        if (empty($phone)) {
            log_message('error', 'GeeSMS: Invalid phone number');
            return false;
        }

        $post_fields = [
            'token' => $this->api_token,
            'phone' => $phone,
            'msg'   => substr($message, 0, 334), // GeeSMS limit
        ];

        if (!empty($this->shortcode_id)) {
            $post_fields['shortcode_id'] = $this->shortcode_id;
        }

        $response = $this->post_to_api($post_fields);

        if (isset($response['message_status']) && $response['message_status'] == 'success') {
            return true;
        }

        log_message('error', 'GeeSMS send failed: ' . json_encode($this->last_response));
        return false;
    }

    /**
     * Converts a phone number into Ethiopian international format (2519...).
     * Accepts formats like 0911223344, 0111223344, 2519111223344 or +2519111223344.
     */
    public function normalize_phone($phone)
    {
        $phone = trim($phone);

        if (empty($phone)) {
            return false;
        }

        $phone = preg_replace('/[^0-9+]/', '', $phone);

        if (strpos($phone, '+') === 0) {
            $phone = substr($phone, 1);
        }

        if (strlen($phone) == 12 && substr($phone, 0, 3) == '251') {
            // already in international format
            return $phone;
        }

        if (strlen($phone) == 10 && substr($phone, 0, 1) == '9') {
            return '251' . $phone;
        }

        if (strlen($phone) == 9 && substr($phone, 0, 1) == '9') {
            return '2519' . substr($phone, 1);
        }

        return false;
    }

    private function post_to_api($post_fields)
    {
        $response = false;
        $result = false;

        if (function_exists('curl_init')) {
            $ch = curl_init($this->api_url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post_fields));
            curl_setopt($ch, CURLOPT_TIMEOUT, 30);
            curl_setopt($ch, CURLOPT_SSL_VERIFIFER, false);
            $result = curl_exec($ch);
            curl_close($ch);
        } else {
            $context = stream_context_create([
                'http' => [
                    'method' => 'POST',
                    'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
                    'content' => http_build_query($post_fields),
                    'timeout' => 30
                ]
            ]);
            $result = file_get_contents($this->api_url, false, $context);
        }

        if ($result) {
            $decoded = json_decode($result, true);
            if (is_array($decoded)) {
                $response = $decoded;
            } else {
                $response = ['raw' => $result];
            }
        }

        $this->last_response = $response;
        return $response;
    }
}