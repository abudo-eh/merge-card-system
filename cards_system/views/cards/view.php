<?php
$storeName = $card['store_name'] ?: $card['seller_name'];
$buyerName = (string) $card['buyer_name'];
$membershipLevel = CUSTOMER_TYPES[$card['customer_type']] ?? 'Regular customer';
?>
<section class="card-detail-page">
    <header class="card-detail-hero">
        <div class="card-detail-title">
            <span class="card-detail-eyebrow">BUYER CARD <span aria-hidden="true">/</span> PURCHASE RECORD</span>
            <h1><?= h($card['model']) ?></h1>
            <p><?= h($storeName) ?></p>
        </div>
        <div class="card-detail-device-badge">
            <span class="card-detail-device-mark" aria-hidden="true">D</span>
            <span>
                <small>DEVICE TYPE</small>
                <strong><?= h($card['device_type']) ?></strong>
            </span>
        </div>
    </header>

    <section class="card-detail-panel" aria-label="Buyer card information">
        <header class="card-detail-profile">
            <span class="card-detail-avatar" aria-hidden="true"><?= h(mb_strtoupper(mb_substr($buyerName, 0, 1))) ?></span>
            <div class="card-detail-buyer">
                <span>BUYER ACCOUNT</span>
                <strong><?= h($buyerName) ?></strong>
            </div>
            <div class="card-detail-buyer-code">
                <span>BUYER ID</span>
                <strong><?= h($card['buyer_code']) ?></strong>
            </div>
            <div class="card-detail-membership">
                <span>MEMBERSHIP LEVEL</span>
                <strong><?= h($membershipLevel) ?></strong>
            </div>
        </header>

        <div class="card-detail-sections">
            <section class="card-detail-section">
                <div class="card-detail-section-heading">
                    <span class="card-detail-section-index">01</span>
                    <div>
                        <h2>Device and purchase</h2>
                        <p>Product information recorded for this buyer.</p>
                    </div>
                </div>
                <div class="card-detail-grid">
                    <article class="card-detail-item card-detail-item-serial">
                        <span>Serial number</span>
                        <strong class="serial"><?= h($card['serial_number']) ?></strong>
                    </article>
                    <article class="card-detail-item">
                        <span>Device model</span>
                        <strong><?= h($card['model']) ?></strong>
                    </article>
                    <article class="card-detail-item">
                        <span>Purchase date</span>
                        <strong><?= h($card['purchase_date'] ?? 'Not provided') ?></strong>
                    </article>
                    <article class="card-detail-item">
                        <span>Record created</span>
                        <strong><?= h($card['created_at']) ?></strong>
                    </article>
                    <article class="card-detail-item">
                        <span>Membership expires</span>
                        <strong><?= h($card['membership_expires_at'] ?? 'No expiration') ?></strong>
                    </article>
                </div>
            </section>

            <section class="card-detail-section card-detail-contact-section">
                <div class="card-detail-section-heading">
                    <span class="card-detail-section-index contact-index">02</span>
                    <div>
                        <h2>Account details</h2>
                        <p>Buyer and store information linked to this record.</p>
                    </div>
                </div>
                <div class="card-detail-grid">
                    <?php if ($user['role'] === 'buyer'): ?>
                        <article class="card-detail-item">
                            <span>Email address</span>
                            <strong><?= h($card['email'] ?? 'Email not provided') ?></strong>
                        </article>
                        <article class="card-detail-item">
                            <span>Store</span>
                            <strong><?= h($storeName) ?></strong>
                        </article>
                    <?php else: ?>
                        <article class="card-detail-item">
                            <span>Seller</span>
                            <strong><?= h($card['seller_name']) ?></strong>
                        </article>
                    <?php endif; ?>
                </div>
            </section>
        </div>

        <footer class="card-detail-actions">
            <a class="button secondary" href="<?= h(appUrl($user['role'] === 'seller' ? 'controllers/buyers/view.php?id=' . (int) $card['buyer_id'] : 'controllers/buyer.php')) ?>">
                <span aria-hidden="true">&larr;</span> Back
            </a>
            <?php if ($user['role'] === 'seller'): ?>
                <a class="button" href="<?= h(appUrl('controllers/cards/edit.php?id=' . (int) $card['id'])) ?>">Edit card <span aria-hidden="true">&rarr;</span></a>
            <?php endif; ?>
        </footer>
    </section>
</section>
