<?php
require_once __DIR__ . '/include/auth_guard.php';
require_once __DIR__ . '/include/csrf.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !hms_verify_csrf(isset($_POST['csrf_token']) ? $_POST['csrf_token'] : null)) {
    http_response_code(400);
    exit('Invalid request token. Return to the appointment page and try again.');
}

$role = isset($_SESSION['role']) ? $_SESSION['role'] : '';
$returnTo = $role === 'doctor' ? 'doctor-panel.php' : 'admin-panel.php';
if (!in_array($role, array('patient', 'doctor'), true)) {
    http_response_code(403);
    exit('This action is not available for your account.');
}

$appointmentId = filter_input(INPUT_POST, 'appointment_id', FILTER_VALIDATE_INT);
$action = isset($_POST['action']) ? $_POST['action'] : '';
if (!$appointmentId || !in_array($action, array('accept', 'decline', 'cancel'), true)) {
    header('Location: ' . $returnTo . '?appointment_notice=invalid');
    exit;
}

$con = mysqli_connect('localhost', 'root', '', 'myhmsdb');
if (!$con) {
    http_response_code(503);
    exit('Appointment service is temporarily unavailable.');
}

$stmt = null;
if ($role === 'patient' && $action === 'cancel' && !empty($_SESSION['pid'])) {
    $stmt = $con->prepare("UPDATE appointmenttb SET status='CANCELLED', userStatus=0 WHERE ID=? AND pid=? AND status IN ('REQUESTED','ACCEPTED')");
    if ($stmt) {
        $stmt->bind_param('ii', $appointmentId, $_SESSION['pid']);
    }
} elseif ($role === 'doctor' && isset($_SESSION['dname'])) {
    $doctor = $_SESSION['dname'];
    if ($action === 'accept') {
        $stmt = $con->prepare("UPDATE appointmenttb SET status='ACCEPTED' WHERE ID=? AND doctor=? AND status='REQUESTED'");
    } elseif ($action === 'decline') {
        $stmt = $con->prepare("UPDATE appointmenttb SET status='DECLINED', doctorStatus=0 WHERE ID=? AND doctor=? AND status='REQUESTED'");
    } elseif ($action === 'cancel') {
        $stmt = $con->prepare("UPDATE appointmenttb SET status='CANCELLED', doctorStatus=0 WHERE ID=? AND doctor=? AND status='ACCEPTED'");
    }
    if ($stmt) {
        $stmt->bind_param('is', $appointmentId, $doctor);
    }
}

if (!$stmt) {
    http_response_code(403);
    exit('This action is not available for your account.');
}

$ok = $stmt->execute();
$changed = $stmt->affected_rows;
$stmt->close();
$con->close();
$notice = $ok && $changed === 1 ? 'updated' : 'not-updated';
header('Location: ' . $returnTo . '?appointment_notice=' . $notice . '#list-app');
exit;

