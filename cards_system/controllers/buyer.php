<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

$user = requireRole(['buyer']);
$pdo = db();
$statement = $pdo->prepare(
    'SELECT name, buyer_code, email, customer_type, membership_expires_at FROM users WHERE id = :id AND role = "buyer"'
);
$statement->execute(['id' => $user['id']]);
$buyer = $statement->fetch();
if (!$buyer) {
    $_SESSION = [];
    session_destroy();
    redirect();
}
$user['display_name'] = $buyer['name'];
$user['buyer_code'] = $buyer['buyer_code'];
$user['email'] = $buyer['email'];
$user['customer_type'] = $buyer['customer_type'];
$user['membership_expires_at'] = $buyer['membership_expires_at'];
$cards = getBuyerCards($pdo, (int) $user['id']);
$page = $_GET['page'] ?? 'overview';
if (!is_string($page) || !in_array($page, ['overview', 'verification', 'device-verification'], true)) {
    $page = 'overview';
}
$serialVerificationResult = null;
$membershipCardVerificationResult = null;
if ($page !== 'overview' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $verificationType = $_POST['verification_type'] ?? '';
    if ($page === 'verification' && $verificationType === 'membership_card') {
        $buyerCode = $_POST['buyer_code'] ?? '';
        $buyerCode = is_string($buyerCode) ? strtoupper(trim($buyerCode)) : '';
        if (!preg_match('/^[A-Z0-9-]{3,30}$/', $buyerCode)) {
            setFlash('error', 'Enter a valid Buyer ID with 3-30 letters, numbers, or hyphens.');
            redirect('buyer.php?page=verification');
        }

        $membershipStatement = $pdo->prepare(
            'SELECT buyer_code, name, customer_type, membership_expires_at
             FROM users WHERE buyer_code = :buyer_code AND role = "buyer" LIMIT 1'
        );
        $membershipStatement->execute(['buyer_code' => $buyerCode]);
        $matchedBuyer = $membershipStatement->fetch();
        $verifiedMembership = null;
        if ($matchedBuyer) {
            $membershipExpired = $matchedBuyer['membership_expires_at'] !== null
                && $matchedBuyer['membership_expires_at'] < (new DateTimeImmutable('today'))->format('Y-m-d');
            $verifiedMembership = [
                'buyer_code' => $matchedBuyer['buyer_code'],
                'name' => $matchedBuyer['name'],
                'customer_type' => $matchedBuyer['customer_type'],
                'status' => $membershipExpired ? 'Expired' : 'Active',
                'expiration' => $matchedBuyer['membership_expires_at'] === null
                    ? 'No expiration'
                    : date('F j, Y', strtotime($matchedBuyer['membership_expires_at'])),
            ];
        }
        $_SESSION['buyer_membership_verification_result'] = [
            'buyer_code' => $buyerCode,
            'membership' => $verifiedMembership,
        ];
        recordAuditEvent(
            $pdo,
            'membership_verified',
            'Checked membership status for buyer ID ' . $buyerCode . ($matchedBuyer ? ' (match).' : ' (no match).'),
            'membership'
        );
        redirect('buyer.php?page=verification');
    }

    if ($page !== 'device-verification' || $verificationType !== 'serial_number') {
        http_response_code(400);
        exit('Unknown verification type.');
    }

    $serialNumber = $_POST['serial_number'] ?? '';
    $serialNumber = is_string($serialNumber) ? trim($serialNumber) : '';
    if ($serialNumber === '' || mb_strlen($serialNumber) > 100) {
        setFlash('error', 'Enter a serial number with no more than 100 characters.');
        redirect('buyer.php?page=device-verification');
    }

    $matchedCard = null;
    $matchedCardId = null;
    foreach ($cards as $card) {
        if (strcasecmp((string) $card['serial_number'], $serialNumber) === 0) {
            $matchedCard = $card;
            $matchedCardId = (int) $card['id'];
            break;
        }
    }

    $verifiedCard = $matchedCard === null ? null : [
        'device_type' => $matchedCard['device_type'],
        'model' => $matchedCard['model'],
        'serial_number' => $matchedCard['serial_number'],
        'store_name' => $matchedCard['store_name'] ?: $matchedCard['seller_name'],
        'purchase_date' => $matchedCard['purchase_date'],
    ];
    $_SESSION['buyer_serial_verification_result'] = [
        'serial_number' => $serialNumber,
        'card' => $verifiedCard,
    ];
    recordAuditEvent(
        $pdo,
        'device_verified',
        'Checked a device serial number ' . ($matchedCard ? '(match).' : '(no match).'),
        'device_card',
        $matchedCardId
    );
    redirect('buyer.php?page=device-verification');
}
if ($page === 'verification') {
    $membershipCardVerificationResult = $_SESSION['buyer_membership_verification_result'] ?? null;
    unset($_SESSION['buyer_membership_verification_result']);
    if (!is_array($membershipCardVerificationResult)) {
        $membershipCardVerificationResult = null;
    }
} elseif ($page === 'device-verification') {
    $serialVerificationResult = $_SESSION['buyer_serial_verification_result'] ?? null;
    unset($_SESSION['buyer_serial_verification_result']);
    if (!is_array($serialVerificationResult)) {
        $serialVerificationResult = null;
    }
}
$membershipExpired = $user['membership_expires_at'] !== null
    && $user['membership_expires_at'] < (new DateTimeImmutable('today'))->format('Y-m-d');
$membershipStatus = $membershipExpired ? 'Expired' : 'Active';
$membershipExpirationDisplay = $user['membership_expires_at'] === null
    ? 'No expiration'
    : date('F j, Y', strtotime($user['membership_expires_at']));

if ($page === 'verification') {
    $pageTitle = 'Card verification';
} elseif ($page === 'device-verification') {
    $pageTitle = 'Device verification';
} else {
    $pageTitle = 'Buyer dashboard';
}
renderHeader($pageTitle, $user, takeFlash());
?>
<?php
if ($page === 'verification') {
    require __DIR__ . '/../views/buyer-verification.php';
} elseif ($page === 'device-verification') {
    require __DIR__ . '/../views/buyer-device-verification.php';
} else {
    require __DIR__ . '/../views/buyer-dashboard.php';
}
renderFooter();
