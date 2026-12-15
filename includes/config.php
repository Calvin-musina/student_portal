<?php
// Session management + DB connection + security helpers, loaded by every page
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

$conn = new mysqli('localhost', 'root', '', 'student_portal'); // XAMPP defaults
if ($conn->connect_error) { die('Database connection failed.'); }
$conn->set_charset('utf8mb4');

// Escape output -> prevents XSS
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

// CSRF protection for every POST form
function csrf_token() {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_field() { return '<input type="hidden" name="csrf" value="' . csrf_token() . '">'; }
function csrf_check() {
    if (!isset($_POST['csrf']) || !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'])) die('Invalid request.');
}

// Access control
function require_login() {
    if (empty($_SESSION['student_id'])) { header('Location: login.php'); exit; }
}
function require_admin() {
    require_login();
    if (($_SESSION['role'] ?? '') !== 'admin') { http_response_code(403); die('Access denied.'); }
}