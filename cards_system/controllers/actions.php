<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Use a form to submit this action.');
}

verifyCsrf();

try {
    $pdo = db();
    $action = $_POST['action'] ?? '';
    switch ($action) {
        case 'login':
            handleLogin($pdo);
            break;
        case 'register_buyer':
            handleBuyerRegistration($pdo);
            break;
        case 'create_buyer':
            handleCreateBuyer($pdo, requireRole(['seller']));
            break;
        case 'update_buyer':
            handleUpdateBuyer($pdo, requireRole(['seller']));
            break;
        case 'delete_buyer':
            handleDeleteBuyer($pdo, requireRole(['seller']));
            break;
        case 'create_card':
            handleCreateCard($pdo, requireRole(['seller']));
            break;
        case 'update_card':
            handleUpdateCard($pdo, requireRole(['seller']));
            break;
        case 'delete_card':
            handleDeleteCard($pdo, requireRole(['seller']));
            break;
        default:
            http_response_code(400);
            exit('Unknown form action.');
    }
} catch (PDOException $exception) {
    error_log('Application action failed: ' . $exception->getMessage());
    http_response_code(503);
    echo 'The request could not be completed because the database is unavailable.';
}
