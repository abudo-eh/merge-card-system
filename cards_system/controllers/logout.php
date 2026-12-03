<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Use the sign-out form to end your session.');
}

verifyCsrf();
$user = currentUser();
if ($user !== null) {
    try {
        recordAuditEvent(db(), 'logout', ucfirst((string) $user['role']) . ' signed out.', 'session');
    } catch (PDOException $exception) {
        error_log('Sign-out audit logging failed: ' . $exception->getMessage());
        http_response_code(503);
        exit('Sign-out could not be recorded because the database is unavailable. Please try again.');
    }
}

$_SESSION = [];

if (ini_get('session.use_cookies')) {
    $cookie = session_get_cookie_params();
    setcookie(session_name(), '', [
        'expires' => time() - 42000,
        'path' => $cookie['path'],
        'domain' => $cookie['domain'],
        'secure' => $cookie['secure'],
        'httponly' => $cookie['httponly'],
        'samesite' => 'Lax',
    ]);
}

session_destroy();
redirect('index.php');
