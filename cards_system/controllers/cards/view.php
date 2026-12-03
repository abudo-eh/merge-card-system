<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';

$user = requireRole(['seller', 'buyer']);
$cardId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
$card = null;
if ($cardId) {
    $pdo = db();
    $card = $user['role'] === 'seller'
        ? findCardForSeller($pdo, $cardId, (int) $user['id'])
        : findCardForBuyer($pdo, $cardId, (int) $user['id']);
}
if (!$card) {
    http_response_code(404);
    renderHeader('Buyer card not found', $user, takeFlash());
    echo '<section class="panel"><h1>Buyer card not found</h1><p class="muted">This card is unavailable or is not linked to your account.</p></section>';
    renderFooter();
    exit;
}

renderHeader('Buyer card details', $user, takeFlash());
require __DIR__ . '/../../views/cards/view.php';
renderFooter();
