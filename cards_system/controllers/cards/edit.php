<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';

$user = requireRole(['seller']);
$cardId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
$card = $cardId ? findCardForSeller(db(), $cardId, (int) $user['id']) : null;
if (!$card) {
    http_response_code(404);
    renderHeader('Buyer card not found', $user, takeFlash());
    echo '<section class="panel"><h1>Buyer card not found</h1><p class="muted">This card is not managed by your store.</p></section>';
    renderFooter();
    exit;
}
$buyers = getSellerBuyers(db(), (int) $user['id']);
renderHeader('Edit buyer card', $user, takeFlash());
require __DIR__ . '/../../views/cards/edit.php';
renderFooter();
