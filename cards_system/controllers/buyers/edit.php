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
$parsedName = splitFullName((string) $buyer['name']);
foreach (['first_name', 'middle_name', 'last_name'] as $namePart) {
    if ($buyer[$namePart] === null) {
        $buyer[$namePart] = $parsedName[$namePart];
    }
}
renderHeader('Edit buyer', $user, takeFlash());
require __DIR__ . '/../../views/buyers/edit.php';
renderFooter();
