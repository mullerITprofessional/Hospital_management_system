<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function hms_csrf_token()
{
    if (empty($_SESSION['hms_csrf_token'])) {
        $_SESSION['hms_csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['hms_csrf_token'];
}

function hms_csrf_field()
{
    echo '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(hms_csrf_token(), ENT_QUOTES, 'UTF-8') . '">';
}

function hms_verify_csrf($provided)
{
    return is_string($provided)
        && isset($_SESSION['hms_csrf_token'])
        && hash_equals($_SESSION['hms_csrf_token'], $provided);
}

