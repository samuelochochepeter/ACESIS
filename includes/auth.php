<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('SESSION_TIMEOUT', 1800);

if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > SESSION_TIMEOUT) {
    session_unset();
    session_destroy();
    header("Location: /ACESIS/login.php?timeout=1");
    exit;
}

$_SESSION['last_activity'] = time();

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function current_user_id() {
    return $_SESSION['user_id'] ?? null;
}

function current_user_role() {
    return $_SESSION['role'] ?? null;
}

function require_login() {
    if (!is_logged_in()) {
        header("Location: /ACESIS/login.php");
        exit;
    }
}

function require_role($roles = []) {
    require_login();

    if (!in_array(current_user_role(), $roles)) {
        header("Location: /ACESIS/unauthorized.php");
        exit;
    }
}

function dashboard_by_role($role) {
    switch ($role) {
        case 'admin':
            return '/ACESIS/dashboard/admin/index.php';
        case 'security_agency':
            return '/ACESIS/dashboard/security/index.php';
        case 'vigilante':
            return '/ACESIS/dashboard/vigilante/index.php';
        case 'village_chief':
            return '/ACESIS/dashboard/chief/index.php';
        case 'citizen':
        default:
            return '/ACESIS/dashboard/citizen/index.php';
    }
}

function can_manage_users() {
    return current_user_role() === 'admin';
}

function can_assign_incidents() {
    return in_array(current_user_role(), ['admin', 'security_agency', 'village_chief']);
}

function can_update_incidents() {
    return in_array(current_user_role(), ['admin', 'security_agency', 'vigilante', 'village_chief']);
}