<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

$user = requireRole(['seller']);
$pdo = db();
$page = $_GET['page'] ?? 'overview';
$pages = ['overview', 'buyers', 'add-buyer', 'audit-log'];
if (!in_array($page, $pages, true)) {
    $page = 'overview';
}
$deviceTypeFilter = null;
$customerTypeFilter = null;
$buyerSearch = '';
if ($page === 'buyers' && array_key_exists('device_type', $_GET)) {
    $requestedDeviceType = $_GET['device_type'];
    if (!is_string($requestedDeviceType) ||
        ($requestedDeviceType !== '' && !in_array($requestedDeviceType, DEVICE_TYPES, true))) {
        http_response_code(400);
        renderHeader('Invalid device type', $user, takeFlash());
        echo '<section class="panel"><h1>Invalid device type</h1><p class="muted">Choose a device type from the seller dashboard.</p></section>';
        renderFooter();
        exit;
    }
    if ($requestedDeviceType !== '') {
        $deviceTypeFilter = $requestedDeviceType;
    }
}
$customerTypeParameter = $_GET['customer_type'] ?? null;
if ($page === 'buyers' && $customerTypeParameter !== null) {
    if (!is_string($customerTypeParameter) ||
        ($customerTypeParameter !== '' && !array_key_exists($customerTypeParameter, CUSTOMER_TYPES))) {
        http_response_code(400);
        renderHeader('Invalid customer level', $user, takeFlash());
        echo '<section class="panel"><h1>Invalid customer level</h1><p class="muted">Choose a customer level from the buyer filters.</p></section>';
        renderFooter();
        exit;
    }
    if ($customerTypeParameter !== '') {
        $customerTypeFilter = $customerTypeParameter;
    }
}
if ($page === 'buyers' && array_key_exists('search', $_GET)) {
    $requestedBuyerSearch = $_GET['search'];
    if (!is_string($requestedBuyerSearch) || mb_strlen($requestedBuyerSearch) > 100) {
        http_response_code(400);
        renderHeader('Invalid buyer search', $user, takeFlash());
        echo '<section class="panel"><h1>Invalid buyer search</h1><p class="muted">Search terms must be 100 characters or fewer.</p></section>';
        renderFooter();
        exit;
    }
    $buyerSearch = trim($requestedBuyerSearch);
}
$buyers = getSellerBuyers($pdo, (int) $user['id'], $deviceTypeFilter, $buyerSearch, $customerTypeFilter);
$totalCards = array_sum(array_map(function (array $buyer): int {
    return (int) $buyer['card_count'];
}, $buyers));
$buyersWithCards = count(array_filter($buyers, function (array $buyer): bool {
    return (int) $buyer['card_count'] > 0;
}));
$chartBuyers = $buyers;
usort($chartBuyers, static function (array $left, array $right): int {
    $countOrder = (int) $right['card_count'] <=> (int) $left['card_count'];
    return $countOrder !== 0 ? $countOrder : strcasecmp($left['name'], $right['name']);
});
$chartBuyers = array_slice($chartBuyers, 0, 5);
$maxCards = $chartBuyers === [] ? 1 : max(1, (int) $chartBuyers[0]['card_count']);
if ($page === 'add-buyer') {
    $buyerCode = getPendingBuyerCode($pdo);
}

if ($page === 'audit-log') {
    $logPage = filter_var($_GET['log_page'] ?? 1, FILTER_VALIDATE_INT);
    $logPage = $logPage && $logPage > 0 ? $logPage : 1;
    $logsPerPageOptions = [10, 25, 50, 100];
    $logsPerPage = 25;
    if (array_key_exists('per_page', $_GET)) {
        $requestedLogsPerPage = filter_var($_GET['per_page'], FILTER_VALIDATE_INT);
        if ($requestedLogsPerPage === false || !in_array($requestedLogsPerPage, $logsPerPageOptions, true)) {
            http_response_code(400);
            renderHeader('Invalid page size', $user, takeFlash());
            echo '<section class="panel"><h1>Invalid page size</h1><p class="muted">Choose 10, 25, 50, or 100 audit entries per page.</p></section>';
            renderFooter();
            exit;
        }
        $logsPerPage = $requestedLogsPerPage;
    }
    $totalAuditLogs = getSellerAuditLogCount($pdo, (int) $user['id']);
    $totalLogPages = max(1, (int) ceil($totalAuditLogs / $logsPerPage));
    $logPage = min($logPage, $totalLogPages);
    $firstLogNumber = $totalAuditLogs === 0 ? 0 : (($logPage - 1) * $logsPerPage) + 1;
    $lastLogNumber = min($totalAuditLogs, $logPage * $logsPerPage);
    $auditLogs = getSellerAuditLogs(
        $pdo,
        (int) $user['id'],
        $logsPerPage,
        ($logPage - 1) * $logsPerPage
    );
}

if ($page === 'overview') {
    $customerLevels = [
        'regular' => ['label' => 'Regular', 'buyers' => 0, 'color' => '#b89a78'],
        'vip' => ['label' => 'VIP', 'buyers' => 0, 'color' => '#d77f3e'],
        'premium_vip' => ['label' => 'Premium VIP', 'buyers' => 0, 'color' => '#e0aa45'],
    ];
    foreach ($buyers as $buyer) {
        $level = $buyer['customer_type'];
        if (isset($customerLevels[$level])) {
            $customerLevels[$level]['buyers']++;
        }
    }

    $monthStart = new DateTimeImmutable('first day of this month');
    $chartStart = $monthStart->modify('-5 months');
    $chartEnd = $monthStart->modify('+1 month');
    $monthlyPurchases = [];
    for ($offset = 0; $offset < 6; $offset++) {
        $month = $chartStart->modify('+' . $offset . ' months');
        $monthlyPurchases[$month->format('Y-m')] = [
            'label' => $month->format('M'),
            'count' => 0,
        ];
    }

    $purchaseTrend = $pdo->prepare(
        'SELECT DATE_FORMAT(purchase_date, "%Y-%m") AS purchase_month, COUNT(*) AS purchase_count
         FROM device_cards
         WHERE seller_id = :seller_id AND purchase_date >= :start_date AND purchase_date < :end_date
         GROUP BY purchase_month'
    );
    $purchaseTrend->execute([
        'seller_id' => $user['id'],
        'start_date' => $chartStart->format('Y-m-d'),
        'end_date' => $chartEnd->format('Y-m-d'),
    ]);
    foreach ($purchaseTrend->fetchAll() as $monthData) {
        if (isset($monthlyPurchases[$monthData['purchase_month']])) {
            $monthlyPurchases[$monthData['purchase_month']]['count'] = (int) $monthData['purchase_count'];
        }
    }
    $maxMonthlyPurchases = max(1, max(array_column($monthlyPurchases, 'count')));

    $deviceTypeIcons = [
        'Smartphone' => '📱',
        'Laptop' => '💻',
        'Tablet' => '▯',
        'Smartwatch' => '⌚',
        'Audio device' => '🎧',
        'Desktop' => '🖥️',
        'Camera' => '📷',
        'Gaming console' => '🎮',
        'Other' => '📦',
    ];
    $deviceTypeCounts = array_fill_keys(DEVICE_TYPES, 0);
    $deviceTypeQuery = $pdo->prepare(
        'SELECT device_type, COUNT(*) AS purchase_count
         FROM device_cards
         WHERE seller_id = :seller_id
         GROUP BY device_type'
    );
    $deviceTypeQuery->execute(['seller_id' => $user['id']]);
    foreach ($deviceTypeQuery->fetchAll() as $deviceTypeRow) {
        $deviceType = in_array($deviceTypeRow['device_type'], DEVICE_TYPES, true)
            ? $deviceTypeRow['device_type']
            : 'Other';
        $deviceTypeCounts[$deviceType] += (int) $deviceTypeRow['purchase_count'];
    }
    $totalDeviceTypePurchases = array_sum($deviceTypeCounts);
    $deviceTypePurchases = [];
    foreach ($deviceTypeCounts as $deviceType => $purchaseCount) {
        $share = $totalDeviceTypePurchases > 0
            ? (int) round($purchaseCount / $totalDeviceTypePurchases * 100)
            : 0;
        $deviceTypePurchases[] = [
            'type' => $deviceType,
            'icon' => $deviceTypeIcons[$deviceType],
            'count' => $purchaseCount,
            'share' => $share,
        ];
    }
    $deviceTypePurchases = array_values(array_filter(
        $deviceTypePurchases,
        static function (array $deviceType): bool {
            return $deviceType['count'] > 0;
        }
    ));
    usort($deviceTypePurchases, static function (array $left, array $right): int {
        $countOrder = $right['count'] <=> $left['count'];
        return $countOrder !== 0 ? $countOrder : strcasecmp($left['type'], $right['type']);
    });
    $deviceTypePurchases = array_slice($deviceTypePurchases, 0, 5);

    $totalLevelBuyers = count($buyers);
    $donutSegments = [];
    $segmentStart = 0;
    if ($totalLevelBuyers > 0) {
        foreach ($customerLevels as $level) {
            if ($level['buyers'] === 0) {
                continue;
            }
            $segmentEnd = $segmentStart + ($level['buyers'] / $totalLevelBuyers * 100);
            $donutSegments[] = $level['color'] . ' ' . round($segmentStart, 2) . '% ' . round($segmentEnd, 2) . '%';
            $segmentStart = $segmentEnd;
        }
        $donutSegments[count($donutSegments) - 1] = preg_replace('/[0-9.]+%$/', '100%', $donutSegments[count($donutSegments) - 1]);
        $donutStyle = 'conic-gradient(' . implode(', ', $donutSegments) . ')';
    } else {
        $donutStyle = '#e8edf5';
    }
}

renderHeader('Seller workspace', $user, takeFlash());
?>
<?php if ($page !== 'overview' && $page !== 'audit-log'): ?>
<section class="intro">
    <span class="eyebrow">Seller workspace</span>
    <h1 class="seller-dashboard-title"><img class="hsn-logo seller-dashboard-logo" src="<?= h(appUrl('assets/images/hsn-logo.jpg')) ?>" alt="HSN Service Perfection logo"></h1>
    <p class="muted"><?= $page === 'audit-log' ? 'Review the recent actions recorded for your store.' : 'Manage buyer records and cards for your store.' ?></p>
</section>
<?php endif; ?>
<?php
if ($page === 'buyers') {
    require __DIR__ . '/../views/seller/buyers.php';
} elseif ($page === 'add-buyer') {
    require __DIR__ . '/../views/seller/add-buyer.php';
} elseif ($page === 'audit-log') {
    require __DIR__ . '/../views/seller/audit-log.php';
} else {
    require __DIR__ . '/../views/seller/overview.php';
}
renderFooter();
