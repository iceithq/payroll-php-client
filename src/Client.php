<?php

/**
 * OneID
 *
 * Unified Digital Identity Platform for Local Government Units (LGUs)
 *
 * Enables residents to securely access government services, disaster
 * assistance, and municipal information across cities and municipalities.
 */

namespace Payroll;

class Client
{
    var $base_url;
    var $token;
    var $app_debug;
    // HTTP status of the last get()/post_json() call; 0 when the API could not be reached.
    var $last_status = 0;

    function __construct($base_url = null, $app_debug = false)
    {
        $this->base_url = $base_url;
        $this->app_debug = $app_debug;
        $this->init($base_url);
    }

    function init($base_url)
    {
        $this->base_url = $base_url;
    }

    function token($token)
    {
        $this->token = $token;
        return $this;
    }

    function employee()
    {
        return new EmployeeResource($this);
    }

    function get_work_codes()
    {
        return $this->get('/work_codes');
    }

    function get_genders()
    {
        return $this->get('/genders');
    }

    function get_civil_statuses()
    {
        return $this->get('/civil_statuses');
    }

    function get_leave_types()
    {
        return $this->get('/leave_types');
    }

    function login($username, $password)
    {
        return $this->post_json('/auth/login', ['username' => $username, 'password' => $password]);
    }

    // Private functions
    function get($url, $data = [], $headers = [])
    {
        $curl = curl_init();

        // Build query string
        $params = $this->base_url . $url;
        if (!empty($data)) {
            $params .= '?' . http_build_query($data);
        }

        // Default headers
        $default_headers = [
            'Accept: application/json',
            'Content-Type: application/json', // optional for GET
        ];

        // Auto-attach Bearer token if present
        if (!empty($this->token)) {
            $default_headers[] = 'Authorization: Bearer ' . $this->token;
        }

        // Merge custom headers
        $final_headers = !empty($headers) ? array_merge($default_headers, $headers) : $default_headers;
        // print_pre($final_headers);

        // Debug URL
        if ($this->app_debug) {
            echo 'curl -X GET "' . $params . '" ';
            foreach ($final_headers as $h) {
                echo '  -H "' . $h . '" ';
            }
            echo endl();
        }

        // cURL options
        curl_setopt($curl, CURLOPT_URL, $params);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($curl, CURLOPT_HTTPGET, 1);
        curl_setopt($curl, CURLOPT_HTTPHEADER, $final_headers);

        $output = curl_exec($curl);
        $this->last_status = curl_errno($curl) ? 0 : curl_getinfo($curl, CURLINFO_HTTP_CODE);
        if (curl_errno($curl)) {
            $error_msg = curl_error($curl);
            // log_message('error', 'cURL Error: ' . $error_msg);
        }

        curl_close($curl);
        return $output ? json_decode($output) : null;
    }

    function get_binary($url, $data = [], $headers = [])
    {
        $curl = curl_init();

        // Build query string
        $params = $this->base_url . $url;
        if (!empty($data)) {
            $params .= '?' . http_build_query($data);
        }

        // Default headers (NO JSON assumptions)
        $default_headers = [
            'Accept: application/pdf',
        ];

        if (!empty($this->token)) {
            $default_headers[] = 'Authorization: Bearer ' . $this->token;
        }

        $final_headers = !empty($headers)
            ? array_merge($default_headers, $headers)
            : $default_headers;

        curl_setopt_array($curl, [
            CURLOPT_URL            => $params,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPGET        => true,
            CURLOPT_HTTPHEADER     => $final_headers,
            CURLOPT_BINARYTRANSFER => true,
        ]);

        $output = curl_exec($curl);

        if (curl_errno($curl)) {
            // log_message('error', 'cURL Error: ' . curl_error($curl));
        }

        curl_close($curl);

        return $output; // 🔑 raw bytes
    }

    function post($url, $fields, $headers = null, $username = '', $password = '')
    {
        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, $this->base_url . $url);
        curl_setopt($ch, CURLOPT_POST, true);
        $params = http_build_query($fields);
        if ($this->app_debug) {
            print_r($fields);
        }
        curl_setopt($ch, CURLOPT_POSTFIELDS, $params);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        if ($headers) {
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        }
        if ($username && $password) {
            curl_setopt($ch, CURLOPT_USERPWD, $username . ":" . $password);
        }

        $output = curl_exec($ch);
        if (curl_errno($ch)) {
            $error_msg = curl_error($ch);
            // log_message('error', 'cURL Error: ' . $error_msg);
        }

        curl_close($ch);
        return json_decode($output);
    }

    function post_json($url, $fields, $headers = [], $username = '', $password = '')
    {
        $ch = curl_init();

        $json_data = json_encode($fields);

        $default_headers = [
            'Content-Type: application/json',
            'Content-Length: ' . strlen($json_data),
            'Accept: application/json'
        ];

        // Auto-attach Bearer token if present
        if (!empty($this->token)) {
            $default_headers[] = 'Authorization: Bearer ' . $this->token;
        }

        // Merge custom headers if provided
        if (!empty($headers)) {
            $final_headers = array_merge($default_headers, $headers);
        } else {
            $final_headers = $default_headers;
        }

        curl_setopt($ch, CURLOPT_URL, $this->base_url . $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $json_data); // Pass the raw JSON string
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $final_headers);

        // Basic Auth support
        if ($username && $password) {
            curl_setopt($ch, CURLOPT_USERPWD, $username . ":" . $password);
        }

        // Debugging (consistent with your previous style)
        if ($this->app_debug) {
            echo 'curl -X POST "' . $this->base_url . $url . '"';
            // echo ' -H "Content-Type: application/json" ';
            foreach ($final_headers as $h) {
                echo '  -H "' . $h . '" ';
            }
            echo " -d '" . $json_data . "'";
            echo endl();
        }

        $output = curl_exec($ch);

        // Error Handling
        if (curl_errno($ch)) {
            $error_msg = curl_error($ch);
            // log_message('error', 'cURL JSON Error: ' . $error_msg);
            curl_close($ch);
            $this->last_status = 0;
            return null;
        }

        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $this->last_status = $http_code;
        curl_close($ch);

        // Return decoded object or null if response is empty
        return $output ? json_decode($output) : null;
    }
}

if (!function_exists('endl')) {
    function endl()
    {
        return php_sapi_name() === 'cli' ? "\n" : "<br>";
    }
}
