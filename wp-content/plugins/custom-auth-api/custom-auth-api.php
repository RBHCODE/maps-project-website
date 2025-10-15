<?php
/**
 * Plugin Name: Custom Auth API
 * Description: Custom Registration + Social Login API with JWT support
 * Version: 1.0
 * Author: Your Name
 */

// 🚀 Register REST API Routes
add_action('rest_api_init', function () {
    register_rest_route('custom/v1', '/register', [
        'methods'  => 'POST',
        'callback' => 'custom_user_register',
        'permission_callback' => '__return_true'
    ]);

    register_rest_route('custom/v1', '/social-login', [
        'methods'  => 'POST',
        'callback' => 'custom_social_login',
        'permission_callback' => '__return_true'
    ]);
});

// 🚀 Normal Registration API
function custom_user_register(WP_REST_Request $request) {
    $username = sanitize_text_field($request->get_param('username'));
    $email    = sanitize_email($request->get_param('email'));
    $password = $request->get_param('password');

    if (empty($username) || empty($email) || empty($password)) {
        return new WP_Error('missing_fields', 'Username, Email and Password are required', ['status' => 400]);
    }

    if (username_exists($username) || email_exists($email)) {
        return new WP_Error('user_exists', 'User already exists', ['status' => 400]);
    }

    $user_id = wp_create_user($username, $password, $email);

    if (is_wp_error($user_id)) {
        return $user_id;
    }

    wp_update_user([
        'ID'           => $user_id,
        'display_name' => $username,
    ]);

    $user = get_user_by('id', $user_id);

    // ✅ JWT Token Generate
    $jwt = function_exists('jwt_auth_generate_token') ? jwt_auth_generate_token($user) : null;

    return [
        'success' => true,
        'message' => 'User registered successfully',
        'user_id' => $user_id,
        'email'   => $email,
        'name'    => $username,
        'token'   => $jwt ? $jwt['token'] : null,
    ];
}

// 🚀 Social Login API
function custom_social_login(WP_REST_Request $request) {
    $email    = sanitize_email($request->get_param('email'));
    $name     = sanitize_text_field($request->get_param('name'));
    $provider = sanitize_text_field($request->get_param('provider'));

    if (empty($email)) {
        return new WP_Error('missing_email', 'Email is required', ['status' => 400]);
    }

    $user = get_user_by('email', $email);

    if (!$user) {
        $username = sanitize_user(current(explode('@', $email)));
        if (username_exists($username)) {
            $username .= '_' . rand(1000, 9999);
        }

        $random_password = wp_generate_password(12, false);
        $user_id = wp_create_user($username, $random_password, $email);

        if (is_wp_error($user_id)) {
            return $user_id;
        }

        wp_update_user([
            'ID'           => $user_id,
            'display_name' => $name ? $name : $username,
        ]);

        $user = get_user_by('id', $user_id);
    }

    // ✅ JWT Token Generate
    $jwt = function_exists('jwt_auth_generate_token') ? jwt_auth_generate_token($user) : null;

    return [
        'success'  => true,
        'message'  => 'User logged in via ' . ucfirst($provider),
        'user_id'  => $user->ID,
        'email'    => $user->user_email,
        'name'     => $user->display_name,
        'provider' => $provider,
        'token'    => $jwt ? $jwt['token'] : null,
    ];
}
