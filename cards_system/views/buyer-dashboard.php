<section class="buyer-dashboard">
    <header class="buyer-dashboard-hero">
        <div class="buyer-welcome">
            <img class="hsn-logo buyer-dashboard-logo" src="<?= h(appUrl('assets/images/hsn-logo.jpg')) ?>" alt="HSN Service Perfection">
            <span class="buyer-dashboard-kicker">BUYER PORTAL <span aria-hidden="true">/</span> PURCHASE HISTORY</span>
            <h1>Welcome back, <?= h($user['display_name']) ?></h1>
            <p>Your purchases, device details, and membership information in one place.</p>
            <?php if (isset(CUSTOMER_TYPES[$user['customer_type']])): ?>
                <div class="buyer-welcome-badges">
                    <span class="buyer-tier-badge type-<?= h($user['customer_type']) ?>"><?= h(CUSTOMER_TYPES[$user['customer_type']]) ?></span>
                </div>
            <?php endif; ?>
        </div>

        <aside class="buyer-membership-card">
            <div class="buyer-membership-card-top">
                <span>BUYERCARD MEMBER</span>
                <span class="buyer-card-verified"><i aria-hidden="true"></i> VERIFIED</span>
            </div>
            <div class="buyer-membership-card-type">
                <span>MEMBERSHIP LEVEL</span>
                <strong><?= h(CUSTOMER_TYPES[$user['customer_type']] ?? 'Regular customer') ?></strong>
            </div>
            <div class="buyer-membership-card-footer">
                <div><span>Expires</span><strong><?= h($membershipExpirationDisplay) ?></strong></div>
                <div><span>Buyer ID</span><strong><?= h($user['buyer_code']) ?></strong></div>
            </div>
        </aside>
    </header>

    <section class="buyer-dashboard-stats" aria-label="Buyer account summary">
        <article class="buyer-dashboard-stat">
            <span class="buyer-stat-mark devices" aria-hidden="true">D</span>
            <div><span>Registered devices</span><strong><?= count($cards) ?></strong><small><?= count($cards) === 1 ? 'purchase linked to you' : 'purchases linked to you' ?></small></div>
        </article>
        <article class="buyer-dashboard-stat">
            <span class="buyer-stat-mark identity" aria-hidden="true">ID</span>
            <div><span>Buyer ID</span><strong><?= h($user['buyer_code']) ?></strong><small>Your store account number</small></div>
        </article>
        <article class="buyer-dashboard-stat">
            <span class="buyer-stat-mark contact" aria-hidden="true">@</span>
            <div><span>Email address</span><strong><?= h($user['email'] ?? 'Email not provided') ?></strong><small>Contact on your buyer account</small></div>
        </article>
    </section>

    <section class="buyer-purchase-section">
        <header class="buyer-purchase-heading">
            <div>
                <span class="buyer-purchase-eyebrow">YOUR PURCHASES</span>
                <h2>Registered devices</h2>
                <p>Product and serial details recorded by your store.</p>
            </div>
            <span class="buyer-purchase-count"><strong><?= count($cards) ?></strong><span><?= count($cards) === 1 ? 'device' : 'devices' ?></span></span>
        </header>

        <?php if ($cards === []): ?>
            <div class="buyer-purchases-empty">
                <span aria-hidden="true">D</span>
                <strong>No registered devices yet</strong>
                <p>When your store records a purchase, it will appear here.</p>
            </div>
        <?php else: ?>
            <div class="buyer-purchase-grid">
                <?php foreach ($cards as $card): ?>
                    <article class="buyer-purchase-card">
                        <header class="buyer-purchase-card-heading">
                            <span class="buyer-product-mark" aria-hidden="true"><?= h(mb_strtoupper(mb_substr($card['device_type'], 0, 1))) ?></span>
                            <div class="buyer-purchase-store">
                                <span>STORE</span>
                                <strong><?= h($card['store_name'] ?: $card['seller_name']) ?></strong>
                            </div>
                            <span class="buyer-device-type"><?= h($card['device_type']) ?></span>
                        </header>

                        <div class="buyer-product-model">
                            <span>PRODUCT MODEL</span>
                            <h3><?= h($card['model']) ?></h3>
                        </div>

                        <div class="buyer-serial-detail">
                            <span>Serial number</span>
                            <strong class="serial"><?= h($card['serial_number']) ?></strong>
                        </div>

                        <footer class="buyer-purchase-card-footer">
                            <div class="buyer-purchase-meta">
                                <div><span>Purchase date</span><strong><?= h($card['purchase_date'] ?? 'Not provided') ?></strong></div>
                                <div><span>Membership level</span><strong><?= h(CUSTOMER_TYPES[$card['customer_type']] ?? 'Regular customer') ?></strong></div>
                            </div>
                            <a class="buyer-purchase-details-link" href="<?= h(appUrl('controllers/cards/view.php?id=' . (int) $card['id'])) ?>">View details <span aria-hidden="true">&rarr;</span></a>
                        </footer>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</section>
