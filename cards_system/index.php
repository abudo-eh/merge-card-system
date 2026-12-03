<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$user = currentUser();
if ($user !== null) {
    redirect($user['role'] === 'seller' ? 'seller.php' : 'buyer.php');
}

if (($_GET['page'] ?? '') === 'register') {
    try {
        $pdo = db();
        $statement = $pdo->query(
            'SELECT id, name, COALESCE(NULLIF(store_name, ""), name) AS store_label
             FROM users WHERE role = "seller" ORDER BY store_name, name'
        );
        $sellers = $statement->fetchAll();
        $buyerCode = getPendingBuyerCode($pdo);
        require __DIR__ . '/views/buyer-register.php';
    } catch (PDOException $exception) {
        error_log('Buyer registration page failed: ' . $exception->getMessage());
        http_response_code(503);
        echo 'The database is unavailable. Check the XAMPP MySQL service and database setup.';
    }
    exit;
}

require __DIR__ . '/views/login.php';
