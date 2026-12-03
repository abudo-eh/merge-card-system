<section class="verification-page">
    <header class="verification-hero">
        <div class="verification-hero-top">
            <div class="verification-heading">
                <span class="verified-seal" aria-hidden="true">&#10003;</span>
                <div>
                    <span class="verification-eyebrow">DEVICE VERIFY</span>
                    <h1>Device verification</h1>
                    <p>Check device serial numbers against purchases registered to your account.</p>
                </div>
            </div>
            <span class="membership-status <?= $membershipExpired ? 'status-expired' : 'status-active' ?>">
                <i aria-hidden="true"></i><?= h($membershipStatus) ?> membership
            </span>
        </div>
        <div class="verification-summary">
            <article class="verification-stat">
                <span>Buyer</span>
                <strong><?= h($user['display_name']) ?></strong>
            </article>
            <article class="verification-stat">
                <span>Buyer ID</span>
                <strong><?= h($user['buyer_code']) ?></strong>
            </article>
            <article class="verification-stat">
                <span>Registered devices</span>
                <strong><?= count($cards) ?> <small><?= count($cards) === 1 ? 'device' : 'devices' ?></small></strong>
            </article>
        </div>
    </header>

    <section class="panel serial-verification-panel">
        <div class="panel-heading">
            <div>
                <h2>Verify a purchased device</h2>
                <p class="muted">Enter a device serial number to confirm its purchase details linked to your account.</p>
            </div>
        </div>
        <form class="serial-verification-form" method="post" action="<?= h(appUrl('controllers/buyer.php?page=device-verification')) ?>">
            <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">
            <input type="hidden" name="verification_type" value="serial_number">
            <div class="field">
                <label for="serial_number">Device serial number</label>
                <input id="serial_number" name="serial_number" type="text" maxlength="100" autocomplete="off" required
                       value="<?= h(is_array($serialVerificationResult) ? ($serialVerificationResult['serial_number'] ?? '') : '') ?>"
                       placeholder="Enter the serial number from your device">
            </div>
            <button class="button" type="submit">Verify serial number</button>
        </form>

        <?php if (is_array($serialVerificationResult)): ?>
            <?php $verifiedCard = $serialVerificationResult['card'] ?? null; ?>
            <?php if (is_array($verifiedCard)): ?>
                <article class="serial-verification-result verified" role="status" aria-live="polite">
                    <div class="serial-verification-result-heading">
                        <span class="serial-verification-result-icon" aria-hidden="true">&#10003;</span>
                        <div>
                            <h3>Purchase verified</h3>
                            <p>This serial number matches a device purchase linked to your account.</p>
                        </div>
                    </div>
                    <dl class="serial-verification-details">
                        <div><dt>Device type</dt><dd><?= h($verifiedCard['device_type']) ?></dd></div>
                        <div><dt>Model</dt><dd><?= h($verifiedCard['model']) ?></dd></div>
                        <div><dt>Serial number</dt><dd class="serial"><?= h($verifiedCard['serial_number']) ?></dd></div>
                        <div><dt>Store</dt><dd><?= h($verifiedCard['store_name']) ?></dd></div>
                        <div><dt>Purchase date</dt><dd><?= h($verifiedCard['purchase_date'] ?? 'Not provided') ?></dd></div>
                    </dl>
                </article>
            <?php else: ?>
                <article class="serial-verification-result not-found" role="status" aria-live="polite">
                    <div class="serial-verification-result-heading">
                        <span class="serial-verification-result-icon" aria-hidden="true">!</span>
                        <div>
                            <h3>No matching device found</h3>
                            <p>This serial number does not match a purchase linked to your account. Check it and try again.</p>
                        </div>
                    </div>
                </article>
            <?php endif; ?>
        <?php endif; ?>
    </section>

    <section class="panel verification-purchases">
        <header class="verification-purchases-heading">
            <div>
                <span class="verification-purchases-eyebrow">YOUR PURCHASE HISTORY</span>
                <h2>Registered devices</h2>
                <p>Products recorded by the store for your account.</p>
            </div>
            <span class="verification-purchases-count"><strong><?= count($cards) ?></strong><?= count($cards) === 1 ? 'purchase' : 'purchases' ?></span>
        </header>
        <?php if ($cards === []): ?>
            <div class="empty">No purchases are linked to your account yet. Contact your store.</div>
        <?php else: ?>
            <div class="verified-device-grid">
                    <?php foreach ($cards as $card): ?>
                        <article class="verified-device-card">
                            <header class="verified-device-card-heading">
                                <span class="verified-device-mark" aria-hidden="true"><?= h(mb_strtoupper(mb_substr($card['device_type'], 0, 1))) ?></span>
                                <div>
                                    <span>STORE</span>
                                    <strong><?= h($card['store_name'] ?: $card['seller_name']) ?></strong>
                                </div>
                                <span class="verified-device-type"><?= h($card['device_type']) ?></span>
                            </header>
                            <div class="verified-device-model">
                                <span>PRODUCT / MODEL</span>
                                <h3><?= h($card['model']) ?></h3>
                            </div>
                            <footer class="verified-device-meta">
                                <div>
                                    <span>SERIAL NUMBER</span>
                                    <strong class="serial"><?= h($card['serial_number']) ?></strong>
                                </div>
                                <div>
                                    <span>PURCHASE DATE</span>
                                    <strong><?= h($card['purchase_date'] ?? 'Not provided') ?></strong>
                                </div>
                            </footer>
                        </article>
                    <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</section>
