<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#171a16">
    <title><?= h($pageTitle) ?> | HSN Philippines Buyer Card System</title>
    <base href="<?= h(appUrl()) ?>">
    <link rel="stylesheet" href="<?= h(appUrl('assets/css/app.css')) ?>">
</head>
<?php
$dashboardShell = $user !== null;
$dashboardTitle = $pageTitle;
$dashboardNavItems = [];
if ($dashboardShell) {
    $scriptPath = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $scriptName = basename($scriptPath);
    $requestedPage = $_GET['page'] ?? '';
    $requestedPage = is_string($requestedPage) ? $requestedPage : '';
    $activeSection = 'dashboard';

    if ($user['role'] === 'seller') {
        if ($scriptName === 'seller.php') {
            if ($requestedPage === 'buyers') {
                $activeSection = 'buyers';
                $dashboardTitle = 'Buyers';
            } elseif ($requestedPage === 'add-buyer') {
                $activeSection = 'purchase';
                $dashboardTitle = 'Register buyer';
            } elseif ($requestedPage === 'audit-log') {
                $activeSection = 'audit-log';
                $dashboardTitle = 'Audit log';
            } else {
                $dashboardTitle = 'Dashboard';
            }
        } elseif (strpos($scriptPath, '/controllers/buyers/') !== false ||
            strpos($scriptPath, '/controllers/cards/') !== false) {
            $activeSection = 'buyers';
        }

        $dashboardNavItems = [
            ['label' => 'Dashboard', 'href' => appUrl('controllers/seller.php?page=overview'), 'icon' => '▦', 'section' => 'dashboard'],
            ['label' => 'Buyers', 'href' => appUrl('controllers/seller.php?page=buyers'), 'icon' => '♙', 'section' => 'buyers'],
            ['label' => 'Register buyer', 'href' => appUrl('controllers/seller.php?page=add-buyer'), 'icon' => '＋', 'section' => 'purchase'],
            ['label' => 'Audit log', 'href' => appUrl('controllers/seller.php?page=audit-log'), 'icon' => '◷', 'section' => 'audit-log'],
        ];
    } else {
        if ($scriptName === 'buyer.php') {
            if ($requestedPage === 'verification') {
                $activeSection = 'verification';
                $dashboardTitle = 'Card verification';
            } elseif ($requestedPage === 'device-verification') {
                $activeSection = 'device-verification';
                $dashboardTitle = 'Device verification';
            } else {
                $dashboardTitle = 'Dashboard';
            }
        }

        $dashboardNavItems = [
            ['label' => 'My dashboard', 'href' => appUrl('controllers/buyer.php'), 'icon' => '▦', 'section' => 'dashboard'],
            ['label' => 'Card verification', 'href' => appUrl('controllers/buyer.php?page=verification'), 'icon' => '✓', 'section' => 'verification'],
            ['label' => 'Device verification', 'href' => appUrl('controllers/buyer.php?page=device-verification'), 'icon' => '▣', 'section' => 'device-verification'],
        ];
    }
}
?>
<body class="<?= $dashboardShell ? 'dashboard-body' : 'guest-body' ?>">
<?php if ($dashboardShell): ?>
    <div class="app-shell">
        <aside class="app-sidebar">
            <a class="sidebar-brand" href="<?= h(appUrl('index.php')) ?>">
                <img src="<?= h(appUrl('assets/images/hsn-logo.jpg')) ?>" alt="HSN Service Perfection">
            </a>
            <span class="sidebar-section-label">MENU</span>
            <nav class="dashboard-nav" aria-label="<?= h(ucfirst($user['role'])) ?> navigation">
                <?php foreach ($dashboardNavItems as $item): ?>
                    <?php $isActive = $activeSection === $item['section']; ?>
                    <a class="<?= $isActive ? 'active' : '' ?>" href="<?= h($item['href']) ?>"<?= $isActive ? ' aria-current="page"' : '' ?>>
                        <span class="dashboard-nav-icon" aria-hidden="true"><?= h($item['icon']) ?></span>
                        <span><?= h($item['label']) ?></span>
                    </a>
                <?php endforeach; ?>
            </nav>
            <div class="sidebar-footer">
                <strong>HSN Philippines</strong>
                <span>Buyer Card System</span>
            </div>
        </aside>
        <div class="dashboard-main">
            <header class="dashboard-topbar">
                <div class="dashboard-page-heading">
                    <span>HSN PHILIPPINES</span>
                    <strong><?= h($dashboardTitle) ?></strong>
                </div>
                <div class="dashboard-account">
                    <span class="account-avatar" aria-hidden="true"><?= h(mb_strtoupper(mb_substr($user['display_name'], 0, 1))) ?></span>
                    <span class="account-details">
                        <strong><?= h($user['display_name']) ?></strong>
                        <small><?= h(ucfirst($user['role'])) ?></small>
                    </span>
                    <form method="post" action="<?= h(appUrl('controllers/logout.php')) ?>">
                        <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">
                        <button class="signout" type="submit">Sign out</button>
                    </form>
                </div>
            </header>
            <main class="wrap dashboard-content">
<?php else: ?>
    <header class="topbar">
        <a class="brand" href="<?= h(appUrl('index.php')) ?>">
            <span class="brand-mark" aria-hidden="true">HSN</span>
            <span class="brand-copy"><strong>HSN Philippines</strong><small>Buyer Card System</small></span>
        </a>
    </header>
    <main class="login-wrap">
<?php endif; ?>
    <?php if ($flash !== null && $flash['type'] === 'success-popup'): ?>
        <dialog id="action-feedback-dialog" class="purchase-confirm-dialog" aria-labelledby="action-feedback-title" aria-describedby="action-feedback-message">
            <div class="purchase-confirm-card">
                <span class="action-feedback-icon" aria-hidden="true">✓</span>
                <span class="purchase-confirm-eyebrow">ACTION COMPLETE</span>
                <h2 id="action-feedback-title">Action completed</h2>
                <p id="action-feedback-message"><?= h($flash['message']) ?></p>
                <form method="dialog" class="purchase-confirm-actions">
                    <button class="button" type="submit">Okay</button>
                </form>
            </div>
        </dialog>
    <?php elseif ($flash !== null): ?>
        <div class="notice <?= $flash['type'] === 'success' ? 'success' : 'error' ?>" role="status">
            <?= h($flash['message']) ?>
        </div>
    <?php endif; ?>
