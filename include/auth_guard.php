<?php

function hms_require_role($role)
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    $allowedRoles = is_array($role) ? $role : array($role);
    if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], $allowedRoles, true)) {
        header('Location: index.php');
        exit;
    }
}
