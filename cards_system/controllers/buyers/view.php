<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';

$user = requireRole(['seller']);
$buyerId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
$buyer = $buyerId ? findBuyerForSeller(db(), $buyerId, (int) $user['id']) : null;
if (!$buyer) {
    http_response_code(404);
    renderHeader('Buyer not found', $user, takeFlash());
    echo '<section class="panel"><h1>Buyer not found</h1><p class="muted">This account is not managed by your store.</p></section>';
    renderFooter();
    exit;
}
$cardsStatement = db()->prepare(
    'SELECT id, device_type, model, serial_number, purchase_date FROM device_cards
     WHERE buyer_id = :buyer_id AND seller_id = :seller_id ORDER BY created_at DESC'
);
$cardsStatement->execute(['buyer_id' => $buyerId, 'seller_id' => $user['id']]);
$cards = $cardsStatement->fetchAll();
renderHeader('Buyer details', $user, takeFlash());
require __DIR__ . '/../../views/buyers/view.php';
renderFooter();